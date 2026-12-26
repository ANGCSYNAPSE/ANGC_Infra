<?php

namespace App\Services;

/**
 * Server-side rules a purchase request must pass before any money moves.
 *
 * Kept free of the database and the request so every rule can be unit-tested
 * (tests/unit/PurchaseGuardTest.php). PaymentController::initiateGatewayPayment()
 * feeds it the posted values plus what the server itself looked up.
 */
class PurchaseGuard
{
    /**
     * A plan the admin switched off or deleted is refused, not just hidden.
     * No catalogue row at all keeps an unseeded project selling.
     */
    public static function offeredPlanError(int $projectId, string $plan, string $kind): ?string
    {
        $model = new \App\Models\PaymentPlanModel();
        $row   = $model->currentVersion($projectId, $plan, $kind);
        $gone  = $row === null && $model->where('project_id', $projectId)->where('code', $plan)->countAllResults() > 0;

        return $gone || ($row && ! \App\Models\PaymentPlanModel::offeredInSection($row, $kind))
            ? 'This payment plan is not offered for this purchase. Please choose another plan.' : null;
    }

    /** Plans a member may name on a unit / plot / house purchase. */
    public const PURCHASE_PLANS = ['part', '90day', 'emi', 'full', 'milestone'];

    /**
     * Why this request must be refused, or null when it may go on.
     *
     * @param list<array<string,mixed>> $milestoneStages the stages that apply to this purchase (plot or house kind)
     * @param bool                      $customOffered   the plan is the admin's own and switched on for this purchase
     */
    public static function planError(string $plan, bool $isRegistration, int $soldUnits, array $milestoneStages = [], bool $customOffered = false): ?string
    {
        if ($isRegistration) {
            return null;   // broker registration is a fixed fee with its own checks
        }

        // Without units the server has nothing to price, and the client's amount would be taken as the gross.
        if ($soldUnits < 1) {
            return 'Please choose your plot before paying.';
        }

        // An unknown plan skips every pay-today rule, so a token amount could book a plot.
        if (! in_array($plan, self::PURCHASE_PLANS, true) && ! $customOffered) {
            return 'Please choose a payment plan.';
        }

        // The staged plan is only open where the project actually offers stages for this kind of purchase.
        if ($plan === 'milestone' && count($milestoneStages) < 2) {
            return 'The staged payment plan is not available for this purchase. Please choose another plan.';
        }

        return null;
    }

    /** The line the buyer sees in the payment window. */
    public static function description(string $kind, ?array $plot, string $projectName, int $units): string
    {
        $what = $kind === 'housing' ? 'House' : (($plot['plot_kind'] ?? '') === 'shop' ? 'Shop plot' : ($plot ? 'Plot' : 'Unit'));

        return $what . ' booking at ' . ($projectName !== '' ? $projectName : 'our project') . ' (' . $units . ' unit' . ($units === 1 ? '' : 's') . ')';
    }

    /** A project that sells numbered plots (or houses on them) cannot be bought without naming one. */
    public static function plotError(array $project, ?array $plot): ?string
    {
        return in_array($project['project_type'] ?? '', ['plot', 'housing', 'both'], true) && ! $plot
            ? 'Please choose your plot before paying.' : null;
    }

    /**
     * A unit purchase recorded without money: only a credit note that leaves nothing to pay today.
     *
     * @param float|null $dueToday the plan's first payment after discounts; null when it cannot come to zero
     */
    public static function creditNoteOnlyError(float $couponAmount, float $paidToday, float $netBilled, ?float $dueToday): ?string
    {
        if ($couponAmount <= 0) {
            return 'A credit-note purchase needs a valid credit note.';
        }
        if ($paidToday > 0.009 || ($netBilled > 0.5 && ($dueToday === null || $dueToday > 0.5))) {
            return 'Your credit note does not cover today\'s payment. Please choose Pay Online.';
        }

        return null;
    }

    /**
     * The plan set a purchase uses: a house sold as a Commercial Building (plot_kind 'shop') takes the project's
     * Rental plans when it offers any, a shop plot (land) the project's Shop plans when it offers any; otherwise the
     * purchase kind's own ('housing' / 'plot').
     */
    public static function planKind(string $purchaseKind, ?array $plot, int $projectId): string
    {
        // A shop plot (land, no building) takes the project's Shop plans when it offers any; otherwise the plot plans.
        if ($purchaseKind === 'plot' && ($plot['plot_kind'] ?? '') === 'shop' && $projectId > 0) {
            return (new \App\Models\PaymentPlanModel())->currentForSection($projectId, \App\Models\PaymentPlanModel::KIND_SHOP) !== []
                ? \App\Models\PaymentPlanModel::KIND_SHOP : $purchaseKind;
        }
        if ($purchaseKind !== 'housing' || ($plot['plot_kind'] ?? '') !== 'shop' || $projectId <= 0) {
            return $purchaseKind;
        }

        // Any offered rental plan selects the rental catalogue, including shared plans.
        $codes = array_column((new \App\Models\PaymentPlanModel())->currentForSection($projectId, \App\Models\PaymentPlanModel::KIND_RENTAL), 'code');

        return $codes !== [] ? \App\Models\PaymentPlanModel::KIND_RENTAL : $purchaseKind;
    }

    /**
     * Whether this purchase is a house or a plain plot, decided by the server, never by the
     * request alone: a house is a plot that carries a house type, a plot of a housing-only
     * project, or (in a project that sells both) a plot the buyer is buying with a house type.
     *
     * @param array<string,mixed>      $project the project row
     * @param array<string,mixed>|null $plot    the plot row being bought, if any
     */
    public static function purchaseKind(array $project, ?array $plot, int $postedHouseTypeId): string
    {
        if ($plot && (int) ($plot['house_type_id'] ?? 0) > 0) {
            return 'housing';
        }
        $type = (string) ($project['project_type'] ?? '');
        if ($type === 'housing') {
            return 'housing';
        }
        // a project selling both: a house when the buyer picked a house type, or designed one (House builder)
        $req = \Config\Services::request();
        $designed = method_exists($req, 'getPost') && trim((string) ($req->getPost('house_config') ?? '')) !== '';
        if ($type === 'both' && ($postedHouseTypeId > 0 || $designed)) {
            return 'housing';
        }

        return 'plot';
    }
}
