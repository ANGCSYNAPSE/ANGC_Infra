<?php

namespace Tests\Unit;

use App\Controllers\PaymentController;
use App\Controllers\PropertyController;
use App\Models\ProjectPlotModel;
use App\Services\PurchaseGatewayService;
use CodeIgniter\Test\CIUnitTestCase;
use ReflectionClass;

/**
 * The guards in PurchaseGuardTest only help if the money paths actually call them,
 * and call them before money moves. These read the real method source, because the
 * failure mode is a later edit that adds an early path around the check.
 */
final class PurchaseGuardWiringTest extends CIUnitTestCase
{
    private static function methodSource(string $class, string $method): string
    {
        $r     = (new ReflectionClass($class))->getMethod($method);
        $lines = file($r->getFileName());

        return implode('', array_slice($lines, $r->getStartLine() - 1, $r->getEndLine() - $r->getStartLine() + 1));
    }

    /** Attacks 1–3: the gateway refuses a bad plan / zero units before it creates a Razorpay order or holds a plot. */
    public function testGatewayRunsTheGuardBeforeAnyOrderOrHold(): void
    {
        $src   = self::methodSource(PaymentController::class, 'initiateGatewayPayment');
        $guard = strpos($src, 'PurchaseGuard::planError(');

        $this->assertNotFalse($guard, 'initiateGatewayPayment must call PurchaseGuard::planError().');
        $this->assertLessThan(strpos($src, "'/orders'"), $guard, 'The guard must run before the Razorpay order is created.');
        $this->assertLessThan(strpos($src, '->holdForSale('), $guard, 'The guard must run before a plot is held.');
    }

    /** Attack 5: the staged plan's first payment is the server's own figure, never the posted amount. */
    public function testGatewayRecomputesTheStagedFirstPayment(): void
    {
        $src = self::methodSource(PaymentController::class, 'initiateGatewayPayment');

        $this->assertStringContainsString("->firstPayment((int) \$projectId, (float) \$netBilled, \$mKind, \$pKind)", $src);
        $this->assertStringContainsString('$amount = $mFirst;', $src);
    }

    /** A plan the admin switched off ("Offered? No") is refused by the server, not only hidden on the page. */
    public function testGatewayRefusesAPlanThatIsNotOffered(): void
    {
        $src     = self::methodSource(PaymentController::class, 'initiateGatewayPayment');
        $offered = strpos($src, "PaymentPlanModel::offeredInSection(\$planRow, \$pKind)");

        $this->assertNotFalse($offered, 'initiateGatewayPayment must refuse an inactive plan.');
        $this->assertLessThan(strpos($src, "'/orders'"), $offered, 'The check must run before the Razorpay order is created.');
    }

    /** The later stages are scheduled for the same kind (plot / house) the gateway charged stage 1 for. */
    public function testScheduleUsesTheGatewaysPurchaseKind(): void
    {
        $src = self::methodSource(\App\Services\MilestonePlanService::class, 'createSchedule');

        $this->assertStringContainsString('PurchaseGuard::purchaseKind(', $src);
    }

    /** Attack 1 (defence in depth): holding a plot with zero units is refused by the model itself. */
    public function testPlotHoldRequiresTheExactBillableUnits(): void
    {
        $src = self::methodSource(ProjectPlotModel::class, 'holdForSale');

        $this->assertStringContainsString("if (self::billableUnits((float) \$plot['size_value']) !== \$units)", $src);
        $this->assertStringNotContainsString('if ($units > 0 && self::billableUnits', $src, 'Zero units must not skip the size check.');
    }

    // ── The mobile app's purchase API (PurchaseGatewayService::price) ─────────

    /** Attack 7: the app posts its own coupon_amount and gets that discount. */
    public function testAppCannotSetItsOwnCreditNoteAmount(): void
    {
        $src = self::methodSource(PurchaseGatewayService::class, 'price');

        $this->assertStringNotContainsString("\$coupon_amount       = (float) (\$in['coupon_amount']", $src);
        $this->assertStringContainsString('$coupon_amount       = 0.0;', $src);
    }

    /** Attacks 1–2 on the app: zero units / unknown plan. */
    public function testAppRunsThePurchaseGuard(): void
    {
        $this->assertStringContainsString('PurchaseGuard::planError(', self::methodSource(PurchaseGatewayService::class, 'price'));
    }

    /** Attack 8: the app sends a token first payment on Part / 90-day / Company Instl. */
    public function testAppChargesTheServersFirstPayment(): void
    {
        $src = self::methodSource(PurchaseGatewayService::class, 'price');

        $this->assertStringContainsString('->minimumFirstPayment($projectId, $plan, $soldUnits, $coupon_amount, $floorKind)', $src);
        $this->assertLessThan(strpos($src, "'amount' => \$amount"), strpos($src, '->minimumFirstPayment('));
    }

    /** Attack 6: a member reading pricing / inventory of a project they may not buy. */
    public static function memberEndpointProvider(): array
    {
        return [['getProject'], ['getPlots'], ['getPlotGrid'], ['getPlotMap']];
    }

    /** @dataProvider memberEndpointProvider */
    public function testMemberEndpointsCheckProjectAccess(string $method): void
    {
        $this->assertStringContainsString('memberProjectDenied(', self::methodSource(PropertyController::class, $method));
    }
}
