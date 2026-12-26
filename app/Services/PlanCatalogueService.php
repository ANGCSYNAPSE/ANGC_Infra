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
    public function rulesForProject(int $projectId, string $kind = PaymentPlanModel::KIND_PLOT): array
    {
        $housing = PaymentPlanModel::isHouseKind($kind);
        $rows    = $projectId > 0 ? $this->plans->activeForProject($projectId, $kind) : [];

        // Rental and Shop plans are never made here: a project has them only once the admin adds them (Payment Plans >
        // Rental / Shops), and until then its buildings keep the house plans and its shop plots the plot plans.
        $ownSetOnly = in_array($kind, [PaymentPlanModel::KIND_RENTAL, PaymentPlanModel::KIND_SHOP], true);
        if ($projectId > 0 && $rows === [] && ! $ownSetOnly
            && $this->plans->where('project_id', $projectId)->where('kind', $kind)->countAllResults() === 0) {
            // A project must never sit without plans (new project, or the seed
            // SQL never run).
            $seeded = $housing ? $this->plans->seedHousingDefaultsForProject($projectId, $kind)
                               : $this->plans->seedDefaultsForProject($projectId);
            if ($seeded > 0) {
                $rows = $this->plans->activeForProject($projectId, $kind);
            }
        }

        if ($rows === []) {
            // Houses have no hand-written fallback panels beyond Full Payment + Milestone; an empty set
            // simply means the admin switched both off.
            return ($housing || $ownSetOnly || ($projectId > 0 && $this->plans->where('project_id', $projectId)->countAllResults() > 0)) ? ['source' => 'catalogue', 'plans' => [], 'configured' => $projectId > 0 && $this->plans->currentForSection($projectId, $kind) !== [], 'milestone_offered' => false] : $this->fallbackRules();
        }

        $out = ['source' => 'catalogue', 'plans' => [], 'configured' => true, 'milestone_offered' => in_array('milestone', array_column($rows, 'code'), true)];

        foreach ($rows as $row) {
            // Each plan's own % off the total price, by code (the plot Staged Plan included), for the plan tabs' badge
            // and the totals. The server takes the same figure from purchasePercentOff(), never from the page.
            $pctOff = (float) ($this->plans->termsOf($row)['percent_off'] ?? 0);
            if ($pctOff > 0) {
                $out['percent_off'][$row['code']] = min(100.0, $pctOff);
            }
            // Plots' Staged Plan row only carries its booking amount (milestoneBooking()); its stages come from
            // the project form and its tab from the page, so it is not one of the plot plans listed here.
            if (! $housing && $row['code'] === 'milestone') {
                continue;
            }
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

        return $out;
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
    public function rulesForProjects(array $projectIds, string $kind = PaymentPlanModel::KIND_PLOT): array
    {
        $out = [];

        foreach ($projectIds as $id) {
            $id = (int) $id;
            if ($id > 0) {
                $out[$id] = $this->rulesForProject($id, $kind);
            }
        }

        // A project with no catalogue rows still needs an entry, or the page
        // would find nothing on switching to it.
        if ($out === [] && $kind === PaymentPlanModel::KIND_PLOT) {
            $out[0] = $this->fallbackRules();
        }

        return $out;
    }

    /**
     * The house Milestone plan's booking amount: what the member pays online at checkout, the rest
     * being shared over the remaining construction stages. Null when the plan has none (0 / unset),
     * in which case stage 1 keeps its own percentage share, as before.
     */
    public function housingMilestoneBooking(int $projectId): ?float
    {
        return $this->milestoneBooking($projectId, PaymentPlanModel::KIND_HOUSING);
    }

    /**
     * The staged / milestone plan's booking amount for houses or plots: what is paid online at checkout,
     * the later stages sharing the rest. Null when unset (0): stage 1 keeps its own percentage share.
     * Plots keep this row out of their plan list (the stages come from the project form), so it is read
     * directly here.
     */
    public function milestoneBooking(int $projectId, string $kind): ?float
    {
        $row = $projectId > 0 ? $this->plans->currentVersion($projectId, 'milestone', $kind) : null;
        if (! $row || !PaymentPlanModel::offeredInSection($row, $kind)) {
            return null;
        }
        $dp     = $this->plans->termsOf($row)['down_payment'] ?? [];
        $amount = (($dp['type'] ?? '') === 'fixed') ? (float) ($dp['amount'] ?? 0) : 0.0;

        return $amount > 0 ? $amount : null;
    }

    /** Booking amounts of the plots' Staged Plan, keyed by project, for the purchase page. */
    public function plotStagedBookings(array $projectIds): array
    {
        $out = [];
        foreach ($projectIds as $id) {
            $b = $this->milestoneBooking((int) $id, PaymentPlanModel::KIND_PLOT);
            if ($b !== null) {
                $out[(int) $id] = $b;
            }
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
    public function fullPlanMinFirst(int $projectId, float $default = 91000, string $kind = PaymentPlanModel::KIND_PLOT): float
    {
        $rules = $this->rulesForProject($projectId, $kind);
        $dp    = $rules['plans']['full']['down_payment'] ?? [];
        // "A fixed amount" is both the floor and today's whole online payment (see fullPlanFixedFirst).
        $min   = ($dp['type'] ?? '') === 'fixed' ? ($dp['amount'] ?? null) : ($dp['min'] ?? null);

        return is_numeric($min) && (float) $min > 0 ? (float) $min : $default;
    }

    /**
     * Full Payment set to "A fixed amount": exactly this is paid online today (capped at the total by the
     * caller), the rest is cleared later from Pay Now. Null when the member chooses the amount.
     */
    public function fullPlanFixedFirst(int $projectId, string $kind = PaymentPlanModel::KIND_PLOT): ?float
    {
        $dp = $this->rulesForProject($projectId, $kind)['plans']['full']['down_payment'] ?? [];

        return (($dp['type'] ?? '') === 'fixed' && (float) ($dp['amount'] ?? 0) > 0) ? (float) $dp['amount'] : null;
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
     * The plan set a purchase uses — plot, housing, rental or shop — from what is being bought, as the purchase
     * page picks it (PurchaseGuard::purchaseKind + planKind).
     */
    public function planKindForPurchase(int $projectId, int $plotId = 0, int $houseTypeId = 0): string
    {
        $db      = db_connect();
        $project = $db->table('projects')->where('id', $projectId)->get()->getRowArray() ?? [];
        $plot    = $plotId > 0
            ? $db->table('project_plots')->select('id, house_type_id, plot_kind')->where('id', $plotId)->where('project_id', $projectId)->get()->getRowArray()
            : null;

        return PurchaseGuard::planKind(PurchaseGuard::purchaseKind($project, $plot ?: null, $houseTypeId), $plot ?: null, $projectId);
    }

    /**
     * The chosen plan's own % off the total price (Payment Plans › "% off"), 0 when it has none.
     *
     * Worked out from what is being bought, the same way the purchase page picks its plan set (plot, house
     * or rental plans), so the server never takes the discount from the page.
     */
    public function purchasePercentOff(int $projectId, string $code, int $plotId = 0, int $houseTypeId = 0): float
    {
        $code = strtolower(trim($code));
        if ($projectId <= 0 || $code === '') {
            return 0.0;
        }
        $kind = $this->planKindForPurchase($projectId, $plotId, $houseTypeId);

        foreach ($this->plans->activeForProject($projectId, $kind) as $row) {
            if ($row['code'] === $code) {
                return max(0.0, min(100.0, (float) ($this->plans->termsOf($row)['percent_off'] ?? 0)));
            }
        }
        return 0.0;
    }

    /**
     * A plan's own ROI multiplier, used where roi_codes has no column for it.
     *
     * Returns null when the plan does not take an Code discount at all, which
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
    public function minimumFirstPayment(int $projectId, string $code, int $qty, float $couponDiscount = 0.0, string $kind = PaymentPlanModel::KIND_PLOT): ?float
    {
        $rules = $this->rulesForProject($projectId, $kind);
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

    /**
     * What a plan still asks for today once the Code discount and credit note are applied. Null when it cannot come
     * to zero unless nothing is owed at all (Full Payment, staged plan) or the plan cannot be priced.
     */
    public function dueToday(int $projectId, string $code, int $qty, float $gross, float $roi, float $coupon, string $kind = PaymentPlanModel::KIND_PLOT): ?float
    {
        if (in_array($code, ['full', 'milestone'], true)) {
            return null;
        }
        if (in_array($code, ['part', '90day', 'emi'], true)) {
            $min = $this->memberChoiceMin($projectId, $code, $kind);

            return $min !== null ? max(0.0, min($min, $gross - $roi) - $coupon)
                : $this->minimumFirstPayment($projectId, $code, $qty, $coupon, $kind);
        }
        // the admin's own plan: today's payment as the gateway quotes it from the plan's terms
        $row = (new PaymentPlanModel())->currentVersion($projectId, $code, $kind);
        if (! $row) {
            return null;
        }

        return (float) (new PlanScheduleEngine())->quote((array) json_decode((string) $row['terms'], true), [
            'gross' => $gross, 'qty' => $qty, 'roi_discount' => $roi, 'coupon_discount' => $coupon, 'member_amount' => 0.0,
        ])['payable_today'];
    }

    /** The least a member may pay today on a plan set to "the member chooses"; null for any other plan. */
    public function memberChoiceMin(int $projectId, string $code, string $kind = PaymentPlanModel::KIND_PLOT): ?float
    {
        $dp = ($this->rulesForProject($projectId, $kind)['plans'][strtolower(trim($code))] ?? [])['down_payment'] ?? null;

        return (is_array($dp) && ($dp['type'] ?? '') === 'member_choice') ? (float) ($dp['min'] ?? 0) : null;
    }

    /**
     * Project setting `booking_percent`: a residential plot is booked with that share of its basic price (size x rate),
     * whichever plan is chosen. Null (unset, or not a residential plot): the plan's own first-payment amounts apply.
     */
    public function plotBooking(int $projectId, string $kind, float $basicPrice): ?int
    {
        if ($kind !== PaymentPlanModel::KIND_PLOT) {
            return null;
        }

        return self::bookingShare((float) ProjectPricingService::setting(db_connect(), $projectId, 'booking_percent'), $basicPrice);
    }

    public static function bookingShare(float $percent, float $basicPrice): ?int
    {
        return $percent > 0 && $basicPrice > 0 ? (int) round($basicPrice * min($percent, 100) / 100) : null;
    }

    /** What is paid today towards the booking: a credit note counts towards it, and it never exceeds what is owed. */
    public static function bookingToday(int $booking, float $coupon, float $netBilled): int
    {
        return (int) round(max(0.0, min($booking - max(0.0, $coupon), $netBilled)));
    }

    /** Booking percentages keyed by project, for the purchase page. */
    public function bookingPercents(array $projectIds): array
    {
        $out = [];
        foreach ($projectIds as $id) {
            $pct = (float) ProjectPricingService::setting(db_connect(), (int) $id, 'booking_percent');
            if ($pct > 0) {
                $out[(int) $id] = $pct;
            }
        }

        return $out;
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
