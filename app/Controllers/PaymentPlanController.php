<?php // app/Controllers/PaymentPlanController.php

namespace App\Controllers;

use App\Models\PaymentPlanModel;
use App\Models\ProjectModel;
use App\Services\PlanScheduleEngine;

/**
 * Admin screen for the payment plan catalogue.
 *
 * PHASE 4 of PAYMENT_PLANS_DESIGN.md. This is the phase that removes the
 * developer from the loop: since Phase 3a a plan change has worked without a
 * code change, but it still meant someone writing SQL.
 *
 * Three rules, all enforced here rather than left to the admin's care.
 *
 * MONEY CHANGES SUPERSEDE. Editing terms inserts a new version and points the
 * old row at it, so what a plan said when earlier purchases were made stays
 * readable. Only presentation -- label, subtitle, order, active flag -- is
 * updated in place, because none of it changes what anyone was charged.
 *
 * A PLAN THAT CANNOT BE PRICED CANNOT BE SAVED. Every submission is run through
 * PlanScheduleEngine before it is written. A plan that throws, or that produces
 * a schedule not summing to its own balance, is rejected with the reason --
 * better than discovering it when a member is mid-purchase.
 *
 * A REFERENCED PLAN IS NEVER DELETED. Deactivation only. The purchase carries
 * its own frozen terms, but the catalogue row is what an admin reads to
 * understand a historical sale.
 */
class PaymentPlanController extends BaseController
{
    private PaymentPlanModel $plans;
    private ProjectModel $projects;

    public function __construct()
    {
        $this->plans    = new PaymentPlanModel();
        $this->projects = new ProjectModel();
    }

    // ── GET settings/paymentplans ────────────────────────────────────────────
    public function index()
    {
        $projects  = $this->projects->orderBy('id', 'ASC')->findAll();
        $projectId = (int) ($this->request->getGet('project') ?: ($projects[0]['id'] ?? 0));

        // A project with no plans at all gets the standard catalogue, so the
        // screen is never an empty "run the SQL" state.
        if ($projectId > 0 && $this->plans->where('project_id', $projectId)->countAllResults() === 0) {
            $this->plans->seedDefaultsForProject($projectId);
        }

        $rows = $projectId > 0
            ? $this->plans->where('project_id', $projectId)->orderBy('display_order', 'ASC')->orderBy('version', 'ASC')->findAll()
            : [];

        // Current versions drive the screen; superseded rows are shown as
        // history beneath the plan they were replaced by.
        $current = [];
        $history = [];
        foreach ($rows as $row) {
            if (empty($row['superseded_by'])) {
                $current[] = $row;
            } else {
                $history[$row['code']][] = $row;
            }
        }

        return view('settings/paymentplans', [
            'title'         => 'Payment Plans',
            'projects'      => $projects,
            'projectId'     => $projectId,
            'plans'         => $current,
            'history'       => $history,
            'genericRender' => (new \App\Services\ProjectSettingService())
                                    ->getBool('plans_generic_renderer', $projectId, false),
            'activeSetting' => 'paymentplans',
        ]);
    }

    // ── POST settings/paymentplans/save ──────────────────────────────────────
    public function save()
    {
        $planId = (int) $this->request->getPost('plan_id');
        $plan   = $this->plans->find($planId);

        if (! $plan) {
            return redirect()->back()->with('error', 'That plan no longer exists.');
        }
        if (! empty($plan['superseded_by'])) {
            return redirect()->back()->with('error',
                'That version has been superseded. Edit the current one instead.');
        }

        $terms = self::termsFromPost($plan, (array) $this->request->getPost());
        if (isset($terms['__error'])) {
            return redirect()->back()->withInput()->with('error', $terms['__error']);
        }

        // Refuse anything the engine cannot price.
        $problem = self::priceCheck($terms);
        if ($problem !== null) {
            return redirect()->back()->withInput()->with('error', $problem);
        }

        $eligibility = [
            'min_qty' => max(0, (int) $this->request->getPost('min_qty')),
            'max_qty' => $this->request->getPost('max_qty') === ''
                ? null
                : max(0, (int) $this->request->getPost('max_qty')),
        ];

        $presentation = [
            'label'         => trim((string) $this->request->getPost('label')) ?: $plan['label'],
            'subtitle'      => trim((string) $this->request->getPost('subtitle')) ?: null,
            'display_order' => (int) $this->request->getPost('display_order'),
            'is_active'     => $this->request->getPost('is_active') ? 1 : 0,
        ];

        $newTerms       = json_encode($terms, JSON_UNESCAPED_SLASHES);
        $newEligibility = json_encode($eligibility, JSON_UNESCAPED_SLASHES);

        $moneyChanged = $newTerms !== (string) $plan['terms']
                     || $newEligibility !== (string) $plan['eligibility'];

        if (! $moneyChanged) {
            // Presentation only — nothing anyone was charged depends on it.
            $this->plans->update($planId, $presentation);

            return redirect()->to('settings/paymentplans?project=' . (int) $plan['project_id'])
                ->with('success', $plan['label'] . ' updated.');
        }

        $newId = $this->plans->supersede($planId, $presentation + [
            'terms'       => $newTerms,
            'eligibility' => $newEligibility,
        ], (int) session()->get('user_id'));

        if ($newId === null) {
            return redirect()->back()->withInput()->with('error', 'Could not save the new version.');
        }

        return redirect()->to('settings/paymentplans?project=' . (int) $plan['project_id'])
            ->with('success', sprintf(
                '%s saved as version %d. Version %d is kept, because purchases were made under it.',
                $presentation['label'], (int) $plan['version'] + 1, (int) $plan['version']
            ));
    }

    /**
     * POST settings/paymentplans/create
     *
     * Adds a plan to one project.
     *
     * Worth knowing before using it: a plan under a NEW code only appears on
     * the purchase page for projects set to build panels from plan terms. On a
     * project still using the original hand-written panels there is no markup
     * for it, so members would never see it. The screen says so, and the check
     * below refuses rather than creating something invisible.
     */
    public function create()
    {
        $projectId = (int) $this->request->getPost('project_id');
        $code      = strtolower(trim((string) $this->request->getPost('new_code')));
        $label     = trim((string) $this->request->getPost('label'));

        if ($projectId <= 0) {
            return redirect()->back()->withInput()->with('error', 'Choose a project first.');
        }

        // A code is used in URLs, JSON keys and the `plan` column (16 chars).
        if (! preg_match('/^[a-z0-9][a-z0-9_-]{1,15}$/', $code)) {
            return redirect()->back()->withInput()->with('error',
                'The code must be 2-16 characters: lowercase letters, digits, hyphen or underscore.');
        }

        if ($label === '') {
            return redirect()->back()->withInput()->with('error', 'Give the plan a name members will see.');
        }

        // Unique per project, including superseded rows -- a code is the
        // identity of a plan across its versions, not of one row.
        $clash = $this->plans->where('project_id', $projectId)->where('code', $code)->first();
        if ($clash) {
            return redirect()->back()->withInput()->with('error',
                'This project already has a plan with the code "' . $code . '".');
        }

        $terms = self::termsFromPost(null, (array) $this->request->getPost());
        if (isset($terms['__error'])) {
            return redirect()->back()->withInput()->with('error', $terms['__error']);
        }
        $terms['code']  = $code;
        $terms['label'] = $label;

        $problem = self::priceCheck($terms);
        if ($problem !== null) {
            return redirect()->back()->withInput()->with('error', $problem);
        }

        // Refuse to create something members cannot reach. The original panels
        // exist only for the four codes this site launched with.
        $generic = (new \App\Services\ProjectSettingService())
            ->getBool('plans_generic_renderer', $projectId, false);

        if (! $generic && ! in_array($code, ['full', 'part', 'emi', '90day'], true)) {
            return redirect()->back()->withInput()->with('error',
                'This project still uses the original hand-written panels, which exist only for the four '
                . 'plans it launched with. Switch it to "Built from plan terms" above and the new plan will appear.');
        }

        $eligibility = [
            'min_qty' => max(0, (int) $this->request->getPost('min_qty')),
            'max_qty' => $this->request->getPost('max_qty') === ''
                ? null
                : max(0, (int) $this->request->getPost('max_qty')),
        ];

        $order = $this->plans->where('project_id', $projectId)->selectMax('display_order')->first();

        $this->plans->insert([
            'project_id'    => $projectId,
            'code'          => $code,
            'version'       => 1,
            'label'         => $label,
            'subtitle'      => trim((string) $this->request->getPost('subtitle')) ?: null,
            'terms'         => json_encode($terms, JSON_UNESCAPED_SLASHES),
            'eligibility'   => json_encode($eligibility, JSON_UNESCAPED_SLASHES),
            'display_order' => (int) ($order['display_order'] ?? 0) + 1,
            'is_active'     => $this->request->getPost('is_active') ? 1 : 0,
            'created_by'    => (int) session()->get('user_id'),
        ]);

        return redirect()->to('settings/paymentplans?project=' . $projectId)
            ->with('success', $label . ' created. It is offered to members'
                . ($this->request->getPost('is_active') ? ' now.' : ' once you switch it on.'));
    }

    // ── POST settings/paymentplans/toggle ────────────────────────────────────
    public function toggle()
    {
        $planId = (int) $this->request->getPost('plan_id');
        $plan   = $this->plans->find($planId);

        if (! $plan) {
            return redirect()->back()->with('error', 'That plan no longer exists.');
        }

        $now = ((int) $plan['is_active']) === 1 ? 0 : 1;
        $this->plans->update($planId, ['is_active' => $now]);

        return redirect()->to('settings/paymentplans?project=' . (int) $plan['project_id'])
            ->with('success', $plan['label'] . ($now ? ' is now offered.' : ' is no longer offered.'));
    }

    /**
     * POST settings/paymentplans/render-mode
     *
     * Switches one project between the four hand-written plan panels and the
     * generic renderer that builds a panel from the plan's terms.
     *
     * Per project on purpose: it is how the new renderer is compared against
     * the old one on a single project before the hand-written panels are
     * deleted. Nothing about a plan changes -- only how it is drawn.
     */
    public function renderMode()
    {
        $projectId = (int) $this->request->getPost('project_id');
        $on        = $this->request->getPost('generic') === '1';

        if ($projectId <= 0) {
            return redirect()->back()->with('error', 'Choose a project first.');
        }

        (new \App\Services\ProjectSettingService())
            ->setOverride('plans_generic_renderer', $projectId, $on ? 'true' : 'false');

        return redirect()->to('settings/paymentplans?project=' . $projectId)
            ->with('success', $on
                ? 'This project now builds its plan panels from the plan terms.'
                : 'This project is back on the original plan panels.');
    }

    // ── POST settings/paymentplans/preview (AJAX) ────────────────────────────
    /**
     * Price a plan as the admin is editing it, on a sample purchase.
     *
     * The same call gates saving, so what the admin sees here is exactly what
     * decides whether the plan is accepted.
     */
    public function preview()
    {
        // The form's own hidden token is spent by THIS request (regenerate =
        // true rotates it on every valid submission), so every reply -- ok or
        // not -- hands back the rotated hash. Without this, editing a plan
        // fires 'preview' on each field change; the second one already carries
        // a dead token and 403s, and Save inherits the same dead token next.
        $security = \Config\Services::security();
        $csrf     = ['csrf_token_name' => $security->getTokenName(), 'csrf_hash' => $security->getHash()];

        $terms = self::termsFromPost(null, (array) $this->request->getPost());
        if (isset($terms['__error'])) {
            return $this->response->setJSON(['ok' => false, 'error' => $terms['__error'], 'csrf' => $csrf]);
        }

        $gross = max(0, (float) $this->request->getPost('sample_gross'));
        $qty   = max(1, (int) $this->request->getPost('sample_qty'));

        if ($gross <= 0) {
            $gross = 110000 * $qty;
        }

        try {
            $quote = (new PlanScheduleEngine())->quote($terms, [
                'gross'      => $gross,
                'qty'        => $qty,
                'start_date' => date('Y-m-d'),
            ]);
        } catch (\Throwable $e) {
            return $this->response->setJSON(['ok' => false, 'error' => 'Could not price: ' . $e->getMessage(), 'csrf' => $csrf]);
        }

        return $this->response->setJSON([
            'ok'      => true,
            'quote'   => $quote,
            'problem' => self::priceCheck($terms),
            'csrf'    => $csrf,
        ]);
    }

    // ── internals ────────────────────────────────────────────────────────────

    /**
     * Build a terms array from the submitted form.
     *
     * Returns ['__error' => reason] rather than throwing, so the caller can put
     * the reason in front of the admin.
     *
     * Takes the submitted values as an array rather than reading the request,
     * so the rules below can be exercised without a browser -- see
     * plans:test-engine, which asserts each rejection.
     *
     * @param array<string,mixed>|null $existing the plan being edited, for values not on the form
     * @param array<string,mixed>      $in       submitted values
     * @return array<string,mixed>
     */
    public static function termsFromPost(?array $existing, array $in): array
    {
        $get  = static fn (string $k, $d = null) => $in[$k] ?? $d;
        $code = (string) ($get('code') ?: ($existing['code'] ?? ''));

        $base = [];
        if ($existing !== null) {
            $decoded = json_decode((string) $existing['terms'], true);
            if (is_array($decoded)) {
                $base = $decoded;
            }
        }

        $terms = $base;
        $terms['code']  = $code;
        $terms['label'] = trim((string) $get('label')) ?: ($base['label'] ?? $code);

        // ── down payment ────────────────────────────────────────────────
        switch ((string) $get('dp_type')) {
            case 'fixed':
                $terms['down_payment'] = ['type' => 'fixed', 'amount' => (float) $get('dp_amount')];
                break;

            case 'bracket':
                $bands = [];
                foreach ((array) $get('band_upto', []) as $i => $upto) {
                    $amount = (float) ((($get('band_amount', [])[$i]) ?? 0));
                    $upto   = trim((string) $upto);
                    $bands[] = [$upto === '' ? null : (int) $upto, $amount];
                }
                if ($bands === []) {
                    return ['__error' => 'A bracketed down payment needs at least one band.'];
                }
                // The last band must be open-ended, or a large purchase falls
                // through every band and is quoted zero.
                if ($bands[count($bands) - 1][0] !== null) {
                    return ['__error' => 'The last band must have no upper limit, or large purchases match no band.'];
                }
                $terms['down_payment'] = ['type' => 'bracket', 'by' => 'qty', 'brackets' => $bands];
                break;

            case 'member_choice':
                $terms['down_payment'] = [
                    'type' => 'member_choice',
                    'min'  => (float) $get('dp_min'),
                    'max'  => 'total_payable',
                ];
                break;

            case 'setting':
                $terms['down_payment'] = ['type' => 'setting', 'key' => (string) $get('dp_setting_key')];
                break;

            default:
                $terms['down_payment'] = ['type' => 'none'];
        }

        // ── instalments ─────────────────────────────────────────────────
        switch ((string) $get('inst_type')) {
            case 'explicit':
                $items = [];
                foreach ((array) $get('inst_offset', []) as $i => $offset) {
                    $share = (float) ((($get('inst_share', [])[$i]) ?? 0));
                    $items[] = ['offset_days' => (int) $offset, 'share' => $share];
                }
                if ($items === []) {
                    return ['__error' => 'An explicit schedule needs at least one instalment.'];
                }
                // Shares are cumulative, so they must rise and finish at 1.0 —
                // otherwise part of the balance is never billed.
                $prev = 0.0;
                foreach ($items as $item) {
                    if ($item['share'] <= $prev) {
                        return ['__error' => 'Each instalment share must be larger than the one before it (they are cumulative).'];
                    }
                    $prev = $item['share'];
                }
                if (abs($prev - 1.0) > 0.0001) {
                    return ['__error' => 'The last instalment share must be 1.0, or part of the balance is never billed.'];
                }
                $terms['instalments'] = ['type' => 'explicit', 'items' => $items];
                break;

            case 'series':
                $count = (int) $get('series_count');
                if ($count < 1) {
                    return ['__error' => 'A series needs at least one instalment.'];
                }
                $terms['instalments'] = [
                    'type'              => 'series',
                    'count'             => $count,
                    'every'             => (string) ($get('series_every') ?: 'month'),
                    'first_offset_days' => (int) $get('series_first_offset'),
                ];
                break;

            default:
                $terms['instalments'] = ['type' => 'none'];
        }

        // ── interest ────────────────────────────────────────────────────
        if ((string) $get('interest_type') === 'flat_annual') {
            $terms['interest'] = ['type' => 'flat_annual', 'rate' => (float) $get('interest_rate')];
        } else {
            $terms['interest'] = ['type' => 'none'];
        }

        // ── admin fee ───────────────────────────────────────────────────
        switch ((string) $get('fee_type')) {
            case 'flat':
                $terms['admin_fee'] = ['type' => 'flat', 'amount' => (float) $get('fee_amount')];
                break;
            case 'percent':
                $terms['admin_fee'] = ['type' => 'percent', 'rate' => (float) $get('fee_rate')];
                break;
            case 'bracket_or_percent':
                $terms['admin_fee'] = [
                    'type'          => 'bracket_or_percent',
                    'per_unit_upto' => [
                        'qty'    => (int) $get('fee_upto_qty'),
                        'amount' => (float) $get('fee_per_unit'),
                    ],
                    'percent_above' => (float) $get('fee_percent_above'),
                ];
                break;
            default:
                $terms['admin_fee'] = ['type' => 'none'];
        }

        $terms['discount_rule']       = (string) ($get('discount_rule') ?: 'on_balance');
        $terms['overdue_window_days'] = max(0, (int) $get('overdue_window_days'));

        $roi = $get('roi_multiplier');
        $terms['roi_multiplier'] = ($roi === '' || $roi === null) ? null : (float) $roi;

        return $terms;
    }

    /**
     * Price the plan on a few sample purchases and report the first problem.
     *
     * Cheap insurance: it catches a schedule that does not sum to its balance,
     * or a bracket set that quotes nothing, before a member ever sees it.
     */
    public static function priceCheck(array $terms): ?string
    {
        $engine = new PlanScheduleEngine();

        foreach ([[1, 110000], [5, 550000], [10, 1100000]] as [$qty, $gross]) {
            try {
                $q = $engine->quote($terms, ['gross' => $gross, 'qty' => $qty, 'start_date' => date('Y-m-d')]);
            } catch (\Throwable $e) {
                return sprintf('Cannot price %d unit(s): %s', $qty, $e->getMessage());
            }

            if ($q['payable_today'] <= 0 && $q['total_balance'] <= 0) {
                return sprintf('At %d unit(s) this plan charges nothing at all.', $qty);
            }

            // A balance with no instalments is never billed: the member owes it
            // with no due date, so nothing ever falls overdue and no penalty
            // can accrue. 'full' is not caught by this -- it settles the whole
            // total today, leaving no balance behind.
            if ($q['total_balance'] > 0.005 && $q['instalments'] === []) {
                return sprintf(
                    'At %d unit(s) this leaves %s owing with no due date. Give it instalments,'
                    . ' or make today\'s payment cover the whole amount.',
                    $qty, number_format($q['total_balance'], 2)
                );
            }

            if ($q['instalments'] !== []) {
                $sum = round(array_sum(array_column($q['instalments'], 'amount')), 2);
                if (abs($sum - $q['total_balance']) > 0.05) {
                    return sprintf(
                        'At %d unit(s) the instalments total %s but the balance is %s.',
                        $qty, number_format($sum, 2), number_format($q['total_balance'], 2)
                    );
                }
            }
        }

        return null;
    }
}
