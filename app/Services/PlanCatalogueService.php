<?php // app/Services/PlanCatalogueService.php

namespace App\Services;

use App\Models\PaymentPlanModel;

/**
 * Supplies the purchase page with plan rules from the catalogue.
 *
 * PHASE 3a of PAYMENT_PLANS_DESIGN.md.
 *
 * Phase 3 as designed did two things at once: move the numbers into the
 * catalogue, and replace the four hand-written panels with one renderer. Those
 * carry very different risk. The numbers are a contained change to a constants
 * block; the panels are a rewrite of the page that takes money. This is the
 * first half -- the plan rules become data, while the existing calculation
 * paths stay exactly as they are.
 *
 * After this an admin can change an amount, a tenure or an eligibility
 * threshold without a code change, which is the practical need behind the whole
 * effort. Phase 3b then replaces the panels so a NEW plan needs no markup.
 *
 * FALLBACK IS DELIBERATE. When the catalogue is empty -- a database that has
 * not run the Phase 2 seed -- this returns the transcription from
 * PlanTermsService, which is the same values the page hardcodes today. So the
 * page behaves identically whether or not the catalogue exists, and seeding is
 * not a prerequisite for deploying the code.
 */
class PlanCatalogueService
{
    private PaymentPlanModel $plans;
    private PlanTermsService $terms;

    public function __construct()
    {
        $this->plans = new PaymentPlanModel();
        $this->terms = new PlanTermsService();
    }

    /**
     * Plan rules for one project, shaped for the purchase page's JavaScript.
     *
     * Deliberately NOT the raw terms: the page wants the handful of numbers its
     * existing functions need, not the full term structure. Phase 3b, which
     * renders panels from terms, will want the structure instead.
     *
     * @return array<string,mixed>
     */
    public function rulesForProject(int $projectId): array
    {
        $rows = $projectId > 0 ? $this->plans->activeForProject($projectId) : [];

        if ($projectId > 0 && $rows === []
            && $this->plans->where('project_id', $projectId)->countAllResults() === 0) {
            // A project must never sit without plans (new project, or the seed
            // SQL never run).
            if ($this->plans->seedDefaultsForProject($projectId) > 0) {
                $rows = $this->plans->activeForProject($projectId);
            }
        }

        if ($rows === []) {
            return $this->fallbackRules();
        }

        $out = ['source' => 'catalogue', 'plans' => []];

        foreach ($rows as $row) {
            $terms = $this->plans->termsOf($row);
            if ($terms === null) {
                continue;
            }

            $eligibility = json_decode((string) ($row['eligibility'] ?? ''), true);

            $out['plans'][$row['code']] = [
                'code'        => $row['code'],
                'label'       => $row['label'],
                'subtitle'    => $row['subtitle'],
                'order'       => (int) $row['display_order'],
                'min_qty'     => $eligibility['min_qty'] ?? 1,
                'max_qty'     => $eligibility['max_qty'] ?? null,
                'down_payment'=> $terms['down_payment'] ?? null,
                'instalments' => $terms['instalments']  ?? null,
                'interest'    => $terms['interest']     ?? null,
                'admin_fee'   => $terms['admin_fee']    ?? null,
                // Read by PlanEngine. Omitting it would default the browser to
                // 'on_balance', which for 'full' deducts the credit note twice
                // -- once inside the amount and again from today's payment.
                'discount_rule'       => $terms['discount_rule'] ?? 'on_balance',
                'overdue_window_days' => $terms['overdue_window_days'] ?? 30,
                'roi_multiplier'      => $terms['roi_multiplier'] ?? null,
                'plan_id'     => (int) $row['id'],
            ];
        }

        return $out['plans'] === [] ? $this->fallbackRules() : $out;
    }

    /**
     * The transcription, used when the catalogue is empty.
     *
     * Same values the page hardcodes today, so behaviour is unchanged on a
     * database that has not been seeded.
     */
    private function fallbackRules(): array
    {
        $out = ['source' => 'fallback', 'plans' => []];
        $order = ['full' => 0, 'part' => 1, 'emi' => 2, '90day' => 3];

        foreach (array_keys($order) as $code) {
            $terms = $this->terms->terms($code);
            if ($terms === null) {
                continue;
            }

            $out['plans'][$code] = [
                'code'        => $code,
                'label'       => $terms['label'],
                'subtitle'    => null,
                'order'       => $order[$code],
                'min_qty'     => $terms['eligibility']['min_qty'] ?? 1,
                'max_qty'     => $terms['eligibility']['max_qty'] ?? null,
                'down_payment'=> $terms['down_payment'] ?? null,
                'instalments' => $terms['instalments']  ?? null,
                'interest'    => $terms['interest']     ?? null,
                'admin_fee'   => $terms['admin_fee']    ?? null,
                'discount_rule'       => $terms['discount_rule'] ?? 'on_balance',
                'overdue_window_days' => $terms['overdue_window_days'] ?? 30,
                'roi_multiplier'      => $terms['roi_multiplier'] ?? null,
                'plan_id'     => null,
            ];
        }

        return $out;
    }

    /**
     * Rules for several projects at once, keyed by project id.
     *
     * The purchase page lets a member switch project without reloading, so it
     * needs every project's rules up front. Sending only the selected one would
     * mean the plan tabs kept the previous project's amounts after a switch --
     * a wrong figure shown at the moment of purchase.
     *
     * @param list<int> $projectIds
     * @return array<int|string, mixed>
     */
    public function rulesForProjects(array $projectIds): array
    {
        $out = [];

        foreach ($projectIds as $id) {
            $id = (int) $id;
            if ($id > 0) {
                $out[$id] = $this->rulesForProject($id);
            }
        }

        // A project with no catalogue rows still needs an entry, or the page
        // would find nothing on switching to it.
        if ($out === []) {
            $out[0] = $this->fallbackRules();
        }

        return $out;
    }

    /**
     * The 'full' plan's minimum first payment for a project.
     *
     * The server enforces this floor independently of the page, in three
     * places. Before Phase 3a all four read the same hardcoded 91,000, so they
     * could not disagree. Now that an admin can change the page's floor through
     * the catalogue, the server has to read the same source or it would reject
     * a payment the page had just accepted.
     *
     * Falls back to the constant when the catalogue has no 'full' plan, so an
     * unseeded database behaves exactly as before.
     */
    public function fullPlanMinFirst(int $projectId, float $default = 91000): float
    {
        $rules = $this->rulesForProject($projectId);
        $min   = $rules['plans']['full']['down_payment']['min'] ?? null;

        return is_numeric($min) ? (float) $min : $default;
    }

    /**
     * Resolve a purchase to a catalogue plan.
     *
     * PHASE 5 of PAYMENT_PLANS_DESIGN.md. Before this, a payment whose `plan`
     * field was empty had its plan guessed by matching the payment-method
     * string against three hardcoded phrases:
     *
     *     if (str_contains($pmRaw, '90 days plan'))  $plan = '90day';
     *
     * That worked while there were exactly four plans with fixed names. It
     * cannot see a fifth plan at all, and it silently answers 'part' for
     * anything it does not recognise -- which assigns Part Pay's 30-day overdue
     * window to a purchase that may have been sold on 365-day terms.
     *
     * The catalogue is now the authority: a submitted code is accepted only if
     * the project actually offers it, and free text is matched against real
     * plan codes and labels rather than three literals.
     *
     * @param  string|null $code     the submitted plan code, if any
     * @param  string|null $freeText payment method / notes, for the fallback
     * @return array{code: string, plan_id: int|null, source: string}
     */
    public function resolveForPurchase(int $projectId, ?string $code, ?string $freeText = null): array
    {
        $rows = $projectId > 0 ? $this->plans->activeForProject($projectId) : [];

        // 1. A submitted code the project actually offers.
        $submitted = strtolower(trim((string) $code));
        if ($submitted !== '') {
            foreach ($rows as $row) {
                if ($row['code'] === $submitted) {
                    return ['code' => $submitted, 'plan_id' => (int) $row['id'], 'source' => 'post'];
                }
            }

            // Offered by no project, but still a plan the code understands --
            // 'broker' has no catalogue row, and an unseeded database has none
            // at all. Accept it without an id rather than overwrite it.
            if ($this->terms->terms($submitted) !== null) {
                return ['code' => $submitted, 'plan_id' => null, 'source' => 'post'];
            }
        }

        // 2. Free text against the catalogue's own codes and labels.
        $hay = strtolower(trim((string) $freeText));
        if ($hay !== '') {
            foreach ($rows as $row) {
                $label = strtolower((string) $row['label']);
                if (($label !== '' && str_contains($hay, $label)) || str_contains($hay, (string) $row['code'])) {
                    return ['code' => $row['code'], 'plan_id' => (int) $row['id'], 'source' => 'text'];
                }
            }

            // The historical phrases, kept because production rows still carry
            // them in `notes` and they must keep resolving the same way.
            $legacy = $this->terms->inferFromText($hay, null);
            if ($legacy['source'] === 'notes') {
                foreach ($rows as $row) {
                    if ($row['code'] === $legacy['code']) {
                        return ['code' => $row['code'], 'plan_id' => (int) $row['id'], 'source' => 'legacy-text'];
                    }
                }

                return ['code' => $legacy['code'], 'plan_id' => null, 'source' => 'legacy-text'];
            }
        }

        // 3. The default, as before. Recorded as such so it stays visible.
        $default = PlanTermsService::DEFAULT_PLAN;
        foreach ($rows as $row) {
            if ($row['code'] === $default) {
                return ['code' => $default, 'plan_id' => (int) $row['id'], 'source' => 'default'];
            }
        }

        return ['code' => $default, 'plan_id' => null, 'source' => 'default'];
    }

    /**
     * Every plan code a project offers, for reporting that must not hardcode
     * the four that existed in 2026.
     *
     * @return list<string>
     */
    public function codesForProject(int $projectId): array
    {
        $rows = $projectId > 0 ? $this->plans->activeForProject($projectId) : [];

        if ($rows === []) {
            return ['part', '90day', 'emi'];   // the pre-catalogue set
        }

        return array_values(array_filter(
            array_column($rows, 'code'),
            static fn (string $c): bool => $c !== 'full'   // 'full' leaves no balance to fall due
        ));
    }

    /**
     * A plan's own ROI multiplier, used where roi_codes has no column for it.
     *
     * Returns null when the plan does not take an ROI discount at all, which
     * leaves the caller's existing behaviour untouched.
     */
    public function planRoiMultiplier(int $projectId, string $code): ?float
    {
        $rules = $this->rulesForProject($projectId);
        $plan  = $rules['plans'][strtolower(trim($code))] ?? null;

        if ($plan === null || $plan['plan_id'] === null) {
            // No catalogue row: let the caller keep its own default.
            return null;
        }

        $terms = $this->plans->termsOf($this->plans->find($plan['plan_id']) ?? []);
        $mult  = $terms['roi_multiplier'] ?? null;

        return is_numeric($mult) ? (float) $mult : null;
    }

    /**
     * The least a first payment may be, for any plan.
     *
     * PHASE 3b of PAYMENT_PLANS_DESIGN.md.
     *
     * Until now only 'full' had a server-side floor. The other three plans
     * accepted whatever the client submitted -- yet their down payment is
     * fixed or bracketed by quantity, so the server can compute it exactly and
     * never needed to trust the page. The comment beside the 'full' check
     * already gave the reason it matters ("a crafted POST could hold a whole
     * project's inventory for a token amount"); it simply was not applied to
     * the other three.
     *
     * Returns null where no floor can be asserted:
     *   - the plan lets the MEMBER choose (that is 'full', which has its own
     *     floor via fullPlanMinFirst)
     *   - the amount comes from a setting (broker registration)
     *   - the project has no catalogue, so there are no terms to compute from
     *
     * A credit note reduces what is payable today, so it is subtracted here
     * too; otherwise a legitimate part-paid-by-note purchase would be refused.
     *
     * @param float $couponDiscount credit note applied to today's payment
     */
    public function minimumFirstPayment(int $projectId, string $code, int $qty, float $couponDiscount = 0.0): ?float
    {
        $rules = $this->rulesForProject($projectId);
        $plan  = $rules['plans'][strtolower(trim($code))] ?? null;

        if ($plan === null) {
            return null;
        }

        $dp = $plan['down_payment'] ?? null;
        if (! is_array($dp)) {
            return null;
        }

        $expected = null;

        if (($dp['type'] ?? '') === 'fixed') {
            $expected = (float) ($dp['amount'] ?? 0);
        } elseif (($dp['type'] ?? '') === 'bracket') {
            foreach (($dp['brackets'] ?? []) as $band) {
                [$upto, $amount] = $band;
                if ($upto === null || $qty <= (int) $upto) {
                    $expected = (float) $amount;
                    break;
                }
            }
        }

        if ($expected === null) {
            return null;   // member_choice, setting, or an unrecognised shape
        }

        return max(0.0, $expected - max(0.0, $couponDiscount));
    }

    /** JSON for embedding in the page. */
    public function rulesJson(int $projectId): string
    {
        return json_encode(
            $this->rulesForProject($projectId),
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
        );
    }

    /** JSON map of every project's rules, for embedding in the page. */
    public function rulesMapJson(array $projectIds): string
    {
        return json_encode(
            $this->rulesForProjects($projectIds),
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
        );
    }
}
