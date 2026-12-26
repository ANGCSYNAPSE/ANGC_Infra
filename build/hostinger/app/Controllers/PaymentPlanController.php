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
        // Plots (the original plans), Houses (Full Payment + Milestone for built houses) or Rental (the same for
        // units sold as Commercial Buildings).
        $kind      = self::kindFrom((string) $this->request->getGet('kind'));

        // A project with no plans of this kind gets the standard set, so the
        // screen is never an empty "run the SQL" state.
        if ($projectId > 0 && ! in_array($kind, [PaymentPlanModel::KIND_RENTAL, PaymentPlanModel::KIND_SHOP], true)   // Rental / Shop start empty: none = the house / plot plans
            && $this->plans->where('project_id', $projectId)->where('kind', $kind)->countAllResults() === 0) {
            PaymentPlanModel::isHouseKind($kind)
                ? $this->plans->seedHousingDefaultsForProject($projectId, $kind)
                : $this->plans->seedDefaultsForProject($projectId);
        }

        // Plots: the Staged Plan's card is always there (its stages open from it); off until it has stages.
        if ($projectId > 0 && $kind === PaymentPlanModel::KIND_PLOT) {
            $this->plans->seedPlotStagedForProject($projectId,
                (new \App\Services\MilestonePlanService())->stagesForProject($projectId, 'plot') !== []);
        }

        $rows = $projectId > 0
            ? $this->plans->where('project_id', $projectId)->orderBy('display_order', 'ASC')->orderBy('version', 'ASC')->findAll()
            : [];

        // Current versions drive the screen; superseded rows are shown as
        // history beneath the plan they were replaced by.
        $current = $projectId > 0 ? $this->plans->currentForSection($projectId, $kind) : [];
        $owners = array_column($current, 'kind', 'code');
        $history = [];
        foreach ($rows as $row) {
            if (!empty($row['superseded_by']) && ($owners[$row['code']] ?? null) === $row['kind']) {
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
            'kind'          => $kind,
            // Houses: the construction stages the Milestone plan follows after the booking amount.
            'houseStages'   => ($kind === PaymentPlanModel::KIND_HOUSING && $projectId > 0)
                                    ? (new \App\Services\MilestonePlanService())->stagesForProject($projectId, 'housing') : [],
            // Plots: the Staged Plan's stages (none = not offered).
            'plotStages'    => ($kind === PaymentPlanModel::KIND_PLOT && $projectId > 0)
                                    ? (new \App\Services\MilestonePlanService())->stagesForProject($projectId, 'plot') : [],
            // Custom plans other projects have that this one does not (Reuse a plan).
            'reusable'      => $projectId > 0 ? array_values(array_filter($this->plans->catalogue($kind),
                                    fn ($p) => $p['template_id'] !== null && $this->plans->currentVersion($projectId, $p['code'], $kind) === null)) : [],
            // Standard plans this project deleted, which "Add a plan" can bring back: code => name.
            'planCount'     => $projectId > 0 ? $this->plans->countCurrent($projectId, $kind) : 0,
            'restorable'    => $projectId > 0 ? array_intersect_key(array_column($this->plans->catalogue($kind), 'label', 'code'),
                                    array_flip($this->plans->missingStandard($projectId, $kind))) : [],
        ]);
    }

    /** A plot plan beyond the four the original panels know: draw this project's plans from their terms. */
    private function useGenericPanelsFor(int $projectId, string $code): void
    {
        if (in_array($code, ['full', 'part', 'emi', '90day'], true)) {
            return;
        }
        $settings = new \App\Services\ProjectSettingService();
        if (! $settings->getBool('plans_generic_renderer', $projectId, false)) {
            $settings->setOverride('plans_generic_renderer', $projectId, 'true');
        }
    }

    /** Where to go back to after a change: the same project and the same Plots / Houses / Rental tab. */
    private function backTo(array $plan): string
    {
        $kind = self::kindFrom((string) ($this->request->getPost('view_kind') ?: ($plan['kind'] ?? PaymentPlanModel::KIND_PLOT)));

        return 'settings/paymentplans?project=' . (int) $plan['project_id'] . ($kind !== PaymentPlanModel::KIND_PLOT ? '&kind=' . $kind : '');
    }

    /** The tab asked for: plot (default), housing, rental or shop. */
    private static function kindFrom(string $kind): string
    {
        return in_array($kind, [PaymentPlanModel::KIND_HOUSING, PaymentPlanModel::KIND_SHOP], true) ? $kind : PaymentPlanModel::KIND_PLOT;
    }

    private function sectionProblem(int $projectId, string $code, array $terms, int $ignoreId = 0): ?string
    {
        foreach ($terms['sections'] ?? [] as $section) {
            foreach ($this->plans->currentForSection($projectId, $section) as $row) {
                if ((int) $row['id'] === $ignoreId || $row['code'] !== $code) continue;
                $otherTerms = $this->plans->termsOf($row) ?: [];
                if (isset($otherTerms['sections'])) return 'Another plan with this code already applies to ' . PaymentPlanModel::SECTIONS[$section] . '. Change its sections first.';
            }
            $current = $this->plans->currentForSection($projectId, $section);
            if (!in_array($code, array_column($current, 'code'), true) && count($current) >= PaymentPlanModel::MAX_PLANS) {
                return PaymentPlanModel::SECTIONS[$section] . ' already has the maximum number of plans.';
            }
        }
        return null;
    }

    // ── POST settings/paymentplans/stages ────────────────────────────────────
    /**
     * Payment stages: the house Milestone plan's (Houses tab) or the plot Staged Plan's (Plots tab,
     * with its on / off switch). Shares must add up to 100%; stage 1 is paid at checkout.
     */
    public function stages()
    {
        $projectId = (int) $this->request->getPost('project_id');
        if ($projectId <= 0 || ! $this->projects->find($projectId)) {
            return redirect()->back()->with('error', 'Choose a project first.');
        }
        $plot = $this->request->getPost('kind') === PaymentPlanModel::KIND_PLOT;
        $back = 'settings/paymentplans?project=' . $projectId . ($plot ? '' : '&kind=housing');
        $svc  = new \App\Services\MilestonePlanService();
        $code = \App\Services\MilestonePlanService::CODE;

        if ($plot && ! $this->request->getPost('staged_on')) {
            // Switched off: no stages, and the Staged Plan is no longer offered.
            $svc->saveStages($projectId, 'plot', []);
            $row = $this->plans->currentVersion($projectId, $code, PaymentPlanModel::KIND_PLOT);
            if ($row && (int) $row['is_active'] === 1) {
                $this->plans->update((int) $row['id'], ['is_active' => 0]);
            }

            return redirect()->to($back)->with('success', 'The Staged Plan is no longer offered for plots.');
        }

        $rows = \App\Services\MilestonePlanService::stagesFromInput(
            (array) ($this->request->getPost('stage_label') ?? []),
            (array) ($this->request->getPost('stage_percent') ?? []),
            (array) ($this->request->getPost('stage_days') ?? []),
            (array) ($this->request->getPost('stage_timeline') ?? [])
        );
        if (is_string($rows)) {
            return redirect()->back()->withInput()->with('error', $plot ? str_replace('Housing payment stages', 'Staged Plan stages', $rows) : $rows);
        }

        if ($plot) {
            $svc->saveStages($projectId, 'plot', $rows);
            // The Staged Plan's booking-amount card, offered.
            $this->plans->seedPlotStagedForProject($projectId);
            $row = $this->plans->currentVersion($projectId, $code, PaymentPlanModel::KIND_PLOT);
            if ($row && (int) $row['is_active'] !== 1) {
                $this->plans->update((int) $row['id'], ['is_active' => 1]);
            }

            return redirect()->to($back)->with('success', 'Staged Plan stages saved. Payment schedules already created for earlier sales are not changed.');
        }

        $svc->saveHousingStages($projectId, $rows);

        return redirect()->to($back)
            ->with('success', 'House payment stages saved. Payment schedules already created for earlier sales are not changed.');
    }

    // ── POST settings/paymentplans/reuse ─────────────────────────────────────
    /** Give the project a custom plan another project has (a copy it then edits on its own). */
    public function reuse()
    {
        $projectId = (int) $this->request->getPost('project_id');
        $kind      = self::kindFrom((string) $this->request->getPost('kind'));
        $back      = 'settings/paymentplans?project=' . $projectId . ($kind !== PaymentPlanModel::KIND_PLOT ? '&kind=' . $kind : '');
        if ($projectId <= 0 || ! $this->projects->find($projectId)) {
            return redirect()->back()->with('error', 'Choose a project first.');
        }

        $code = (string) $this->request->getPost('code');
        if ($this->plans->countCurrent($projectId, $kind) >= PaymentPlanModel::MAX_PLANS) {
            return redirect()->to($back)->with('error', 'A project can have at most ' . PaymentPlanModel::MAX_PLANS . ' plans here. Delete one first.');
        }
        if (in_array($kind, [PaymentPlanModel::KIND_PLOT, PaymentPlanModel::KIND_SHOP], true)) {
            $this->useGenericPanelsFor($projectId, $code);
        }

        return $this->plans->copyPlan($projectId, $kind, $code)
            ? redirect()->to($back)->with('success', 'Plan added to this project. Edit its terms below; other projects keep their own copy.')
            : redirect()->to($back)->with('error', 'That plan could not be added (this project may already have it).');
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
        $scopeProblem = $this->sectionProblem((int) $plan['project_id'], $plan['code'], $terms, $planId);
        if ($scopeProblem) return redirect()->back()->withInput()->with('error', $scopeProblem);
        if (array_intersect($terms['sections'] ?? [], ['plot', 'shop'])) $this->useGenericPanelsFor((int) $plan['project_id'], $plan['code']);


        if ($plan['code'] === 'milestone') {
            // The house Milestone plan: a booking amount today, the rest over the construction stages
            // (priced by MilestonePlanService, not the instalment engine). 0 = stage 1's own share.
            $amount = (float) $this->request->getPost('dp_amount');
            if ($amount < 0) {
                return redirect()->back()->withInput()->with('error', 'The booking amount cannot be negative.');
            }
            if ($amount > rzp_max_order_amount()) {
                return redirect()->back()->withInput()->with('error', 'The booking amount (₹' . number_format($amount)
                    . ') is above the payment gateway limit of ₹' . number_format(rzp_max_order_amount()) . ' per transaction.');
            }
            $terms['down_payment'] = ['type' => 'fixed', 'amount' => round($amount, 2)];
            $terms['instalments']  = ['type' => 'none'];
        } else {
            // Full Payment's first payment is taken online in one go, so it must exist and fit the gateway.
            if ($plan['code'] === 'full') {
                $dp       = $terms['down_payment'] ?? [];
                $firstPay = ($dp['type'] ?? '') === 'fixed' ? (float) ($dp['amount'] ?? 0) : (float) ($dp['min'] ?? 0);
                if (in_array($dp['type'] ?? '', ['fixed', 'member_choice'], true) && $firstPay <= 0) {
                    return redirect()->back()->withInput()->with('error', 'Enter the first payment amount (paid online today).');
                }
                helper('razorpay');
                if ($firstPay > rzp_max_order_amount()) {
                    return redirect()->back()->withInput()->with('error', 'The first payment (₹' . number_format($firstPay)
                        . ') is above the payment gateway limit of ₹' . number_format(rzp_max_order_amount()) . ' per transaction.');
                }
            }
            // Refuse anything the engine cannot price.
            $problem = self::priceCheck($terms);
            if ($problem !== null) {
                return redirect()->back()->withInput()->with('error', $problem);
            }
        }

        $eligibility = [
            'min_qty' => max(0, (int) $this->request->getPost('min_qty')),
            'max_qty' => $this->request->getPost('max_qty') === ''
                ? null
                : max(0, (int) $this->request->getPost('max_qty')),
        ];

        $section = self::kindFrom((string) ($this->request->getPost('view_kind') ?: $plan['kind']));
        $terms = PaymentPlanModel::withSectionAvailability($plan, $terms, $section, (bool) $this->request->getPost('is_active'));

        $presentation = [
            'label'         => trim((string) $this->request->getPost('label')) ?: $plan['label'],
            'subtitle'      => trim((string) $this->request->getPost('subtitle')) ?: null,
            'display_order' => (int) $this->request->getPost('display_order'),
            'is_active'     => 1,
        ];

        $newTerms       = json_encode($terms, JSON_UNESCAPED_SLASHES);
        $newEligibility = json_encode($eligibility, JSON_UNESCAPED_SLASHES);

        $moneyChanged = $newTerms !== (string) $plan['terms']
                     || $newEligibility !== (string) $plan['eligibility'];

        if (! $moneyChanged) {
            // Presentation only — nothing anyone was charged depends on it.
            $this->plans->update($planId, $presentation);

            return redirect()->to($this->backTo($plan))
                ->with('success', $plan['label'] . ' updated.');
        }

        $newId = $this->plans->supersede($planId, $presentation + [
            'terms'       => $newTerms,
            'eligibility' => $newEligibility,
        ], (int) session()->get('user_id'));

        if ($newId === null) {
            return redirect()->back()->withInput()->with('error', 'Could not save the new version.');
        }

        return redirect()->to($this->backTo($plan))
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
        $kind      = self::kindFrom((string) $this->request->getPost('kind'));
        $type      = (string) $this->request->getPost('plan_type');
        $label     = trim((string) $this->request->getPost('label'));

        if ($projectId <= 0) {
            return redirect()->back()->withInput()->with('error', 'Choose a project first.');
        }

        if ($this->plans->countCurrent($projectId, $kind) >= PaymentPlanModel::MAX_PLANS) {
            return redirect()->back()->withInput()->with('error', 'A project can have at most ' . PaymentPlanModel::MAX_PLANS . ' plans here. Delete one first.');
        }

        // A standard plan starts from its standard terms; any other is a new plan under the admin's own code.
        $standard = in_array($type, $this->plans->missingStandard($projectId, $kind), true);
        $code     = $standard ? $type : strtolower(trim((string) $this->request->getPost('new_code')));

        // A code is used in URLs, JSON keys and the `plan` column (16 chars).
        if (! $standard && ! preg_match('/^[a-z0-9][a-z0-9_-]{1,15}$/', $code)) {
            return redirect()->back()->withInput()->with('error',
                'The code must be 2-16 characters: lowercase letters, digits, hyphen or underscore.');
        }

        // 'milestone' is the Staged Plan's booking row (its stages come from the project form); a plan
        // added under that code would be hidden from members and read as the booking amount instead.
        if ($code === 'milestone') {
            return redirect()->back()->withInput()->with('error',
                'The code "milestone" is reserved for the Staged Plan. Choose another code.');
        }

        if ($label === '') {
            return redirect()->back()->withInput()->with('error', 'Give the plan a name members will see.');
        }

        // One current plan per code; a deleted plan's code can be used again (its new row takes the next version).
        if ($this->plans->currentVersion($projectId, $code, $kind) !== null) {
            return redirect()->back()->withInput()->with('error',
                'This project already has a plan with the code "' . $code . '".');
        }

        $base  = $standard ? ['code' => $code, 'terms' => json_encode(PaymentPlanModel::standardTerms($kind, $code))] : null;
        $terms = self::termsFromPost($base, array_merge((array) $this->request->getPost(), ['code' => $code]));
        if (isset($terms['__error'])) {
            return redirect()->back()->withInput()->with('error', $terms['__error']);
        }
        $scopeProblem = $this->sectionProblem($projectId, $code, $terms);
        if ($scopeProblem) return redirect()->back()->withInput()->with('error', $scopeProblem);
        if (array_intersect($terms['sections'] ?? [], ['plot', 'shop'])) $this->useGenericPanelsFor($projectId, $code);

        $terms['code']  = $code;
        $terms['label'] = $label;

        $problem = self::priceCheck($terms);
        if ($problem !== null) {
            return redirect()->back()->withInput()->with('error', $problem);
        }

        // The original hand-written panels exist only for the four codes this site launched with, so a
        // project offering any other plan has its panels built from the plan terms.
        if (in_array($kind, [PaymentPlanModel::KIND_PLOT, PaymentPlanModel::KIND_SHOP], true)) {
            $this->useGenericPanelsFor($projectId, $code);
        }

        $eligibility = [
            'min_qty' => max(0, (int) $this->request->getPost('min_qty')),
            'max_qty' => $this->request->getPost('max_qty') === ''
                ? null
                : max(0, (int) $this->request->getPost('max_qty')),
        ];

        $order = $this->plans->where('project_id', $projectId)->where('kind', $kind)->selectMax('display_order')->first();

        $this->plans->insert([
            'project_id'    => $projectId,
            'code'          => $code,
            'kind'          => $kind,
            'version'       => $this->plans->nextVersion($projectId, $kind, $code),
            'label'         => $label,
            'subtitle'      => trim((string) $this->request->getPost('subtitle')) ?: null,
            'terms'         => json_encode($terms, JSON_UNESCAPED_SLASHES),
            'eligibility'   => json_encode($eligibility, JSON_UNESCAPED_SLASHES),
            'display_order' => (int) ($order['display_order'] ?? 0) + 1,
            'is_active'     => $this->request->getPost('is_active') ? 1 : 0,
            'created_by'    => (int) session()->get('user_id'),
        ]);

        return redirect()->to($this->backTo(['project_id' => $projectId, 'kind' => $kind]))
            ->with('success', $label . ' created. It is offered to members'
                . ($this->request->getPost('is_active') ? ' now.' : ' once you switch it on.'));
    }

    // ── POST settings/paymentplans/delete ────────────────────────────────────
    public function delete()
    {
        $plan = $this->plans->find((int) $this->request->getPost('plan_id'));
        if (! $plan || ! empty($plan['superseded_by'])) {
            return redirect()->back()->with('error', 'That plan no longer exists.');
        }
        // The plots' Staged Plan: its row stays (the card sets it up again); deleting clears its stages and stops offering it.
        if ($plan['code'] === 'milestone' && ($plan['kind'] ?? PaymentPlanModel::KIND_PLOT) === PaymentPlanModel::KIND_PLOT) {
            (new \App\Services\MilestonePlanService())->saveStages((int) $plan['project_id'], 'plot', []);
            $this->plans->update((int) $plan['id'], ['is_active' => 0]);

            return redirect()->to($this->backTo($plan))
                ->with('success', 'Staged Plan removed: its stages are cleared and it is no longer offered. Use "View detailed plan" to set it up again.');
        }

        $this->plans->retire($plan);

        return redirect()->to($this->backTo($plan))
            ->with('success', $plan['label'] . ' deleted. Purchases already made under it are not changed; you can add it back with "Add a plan".');
    }

    // ── POST settings/paymentplans/toggle ────────────────────────────────────
    public function toggle()
    {
        $planId = (int) $this->request->getPost('plan_id');
        $plan   = $this->plans->find($planId);

        if (! $plan) {
            return redirect()->back()->with('error', 'That plan no longer exists.');
        }

        $section = self::kindFrom((string) ($this->request->getPost('view_kind') ?: $plan['kind']));
        if (!empty($plan['superseded_by']) || !in_array($section, PaymentPlanModel::sectionsOf($plan), true)) {
            return redirect()->back()->with('error', 'That plan is not available in this section.');
        }
        $now = !PaymentPlanModel::offeredInSection($plan, $section);
        if ($now && $plan['code'] === 'milestone'
            && count((new \App\Services\MilestonePlanService())->stagesForProject((int) $plan['project_id'], $section === 'plot' || $section === 'shop' ? 'plot' : 'housing')) < 2) {
            return redirect()->to($this->backTo($plan))->with('error', 'Set at least two stages first: "View detailed plan" on the Staged Plan card.');
        }
        $terms = PaymentPlanModel::withSectionAvailability($plan, $this->plans->termsOf($plan) ?: [], $section, $now);
        $this->plans->update($planId, ['is_active' => 1, 'terms' => json_encode($terms, JSON_UNESCAPED_SLASHES)]);
        return redirect()->to($this->backTo($plan))->with('success', $plan['label'] . ($now ? ' enabled in ' : ' disabled in ') . PaymentPlanModel::SECTIONS[$section] . '.');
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
            $gross = 15950 * $qty;   // a plot of $qty sq. yd at a typical rate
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

        if (isset($in['share_all_present'])) {
            $section = self::kindFrom((string) ($in['view_kind'] ?? $existing['kind'] ?? 'plot'));
            $terms['sections'] = !empty($in['share_all']) ? array_keys(PaymentPlanModel::SECTIONS) : [$section];
        }

        if (isset($in['sections_present'])) {
            $sections = array_values(array_intersect(array_keys(PaymentPlanModel::SECTIONS), array_filter((array) ($in['sections'] ?? []), 'is_string')));
            if ($sections === []) return ['__error' => 'Select at least one section for this payment plan.'];
            $terms['sections'] = $sections;
        }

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
                $items  = [];
                $pcts   = (array) $get('inst_pct', []);
                $labels = (array) $get('inst_label', []);
                $whens  = (array) $get('inst_when', []);
                if ($pcts !== []) {
                    // The stage editor sends each stage's own share of the balance in %; stored as the running
                    // (cumulative) share like before, so the schedule engines read it unchanged.
                    $run = 0.0;
                    foreach ((array) $get('inst_offset', []) as $i => $offset) {
                        $pct = (float) ($pcts[$i] ?? 0);
                        if ($pct <= 0) {
                            return ['__error' => 'Each stage needs a share above 0%.'];
                        }
                        $run  += $pct;
                        $item  = ['offset_days' => max(0, (int) $offset), 'share' => round($run / 100, 6)];
                        $label = trim((string) ($labels[$i] ?? ''));
                        $when  = trim((string) ($whens[$i] ?? ''));
                        if ($label !== '') { $item['label'] = mb_substr($label, 0, 80); }
                        if ($when !== '')  { $item['timeline_label'] = mb_substr($when, 0, 60); }
                        $items[] = $item;
                    }
                    if ($items !== [] && abs($run - 100) > 0.01) {
                        return ['__error' => 'The stages must add up to 100% of the balance (now ' . round($run, 2) . '%).'];
                    }
                    if ($items !== []) {
                        $items[count($items) - 1]['share'] = 1.0;   // exactly the whole balance, whatever the rounding
                    }
                } else {
                    foreach ((array) $get('inst_offset', []) as $i => $offset) {
                        $share = (float) ((($get('inst_share', [])[$i]) ?? 0));
                        $items[] = ['offset_days' => (int) $offset, 'share' => $share];
                    }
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

        // The plan's own % off the total price (e.g. 2% for paying in full); added to any Discount code / credit note.
        $terms['percent_off'] = round(max(0.0, min(100.0, (float) $get('percent_off'))), 2);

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

        // Sample purchases are plots: size in sq. yd and a price at a typical rate (₹15,950 / sq. yd).
        foreach ([[50, 797500], [100, 1595000], [200, 3190000]] as [$qty, $gross]) {
            try {
                $q = $engine->quote($terms, ['gross' => $gross, 'qty' => $qty, 'start_date' => date('Y-m-d')]);
            } catch (\Throwable $e) {
                return sprintf('Cannot price a %d sq. yd plot: %s', $qty, $e->getMessage());
            }

            if ($q['payable_today'] <= 0 && $q['total_balance'] <= 0) {
                return sprintf('For a %d sq. yd plot this plan charges nothing at all.', $qty);
            }

            // A balance with no instalments is never billed: the member owes it
            // with no due date, so nothing ever falls overdue and no penalty
            // can accrue. 'full' is not caught by this -- it settles the whole
            // total today, leaving no balance behind.
            // Full Payment is the exception: what is left after today's payment (e.g. a fixed ₹91,000 online)
            // is cleared from Pay Now within its overdue window, so a balance without instalments is its design.
            $settlesLater = ($terms['code'] ?? '') === 'full' && (int) ($terms['overdue_window_days'] ?? 0) > 0;
            if ($q['total_balance'] > 0.005 && $q['instalments'] === [] && ! $settlesLater) {
                return sprintf(
                    'For a %d sq. yd plot this leaves %s owing with no due date. Give it instalments,'
                    . ' or make today\'s payment cover the whole amount.',
                    $qty, number_format($q['total_balance'], 2)
                );
            }

            if ($q['instalments'] !== []) {
                $sum = round(array_sum(array_column($q['instalments'], 'amount')), 2);
                if (abs($sum - $q['total_balance']) > 0.05) {
                    return sprintf(
                        'For a %d sq. yd plot the instalments total %s but the balance is %s.',
                        $qty, number_format($sum, 2), number_format($q['total_balance'], 2)
                    );
                }
            }
        }

        return null;
    }
}
