<?php

namespace Tests\Unit;

use App\Controllers\PaymentController;
use CodeIgniter\Test\CIUnitTestCase;
use ReflectionClass;

/**
 * What a member is allowed to pay on the Pay Now screen, per plan.
 *
 * Two families, and they behave differently on purpose:
 *
 *   Part Pay / Full Payment  the member names the amount, anywhere in
 *                            [Rs.100, balance]
 *   90-Day / Company Instl.  the next SCHEDULED instalment, exactly
 *                            (+/-Rs.1 for paise rounding)
 *   Delayed (admin-granted)  the next scheduled instalment, or the exact
 *                            remaining balance so the last one can clear
 */
final class TopupAmountTest extends CIUnitTestCase
{
    private PaymentController $controller;

    protected function setUp(): void
    {
        parent::setUp();
        helper('razorpay');
        $this->controller = (new ReflectionClass(PaymentController::class))
            ->newInstanceWithoutConstructor();
    }

    /** @return int|string the accepted amount, or the refusal message */
    private function validate(array $pending, int $amount)
    {
        $m = (new ReflectionClass(PaymentController::class))->getMethod('_validateTopupAmount');
        $m->setAccessible(true);

        return $m->invokeArgs($this->controller, [$pending, $amount]);
    }

    private static function sale(string $plan, float $balance, array $extra = []): array
    {
        return array_merge(['plan' => $plan, 'balance' => $balance], $extra);
    }

    // -- Universal rules --------------------------------------------------

    public function testZeroAndNegativeAmountsAreRefusedOnEveryPlan(): void
    {
        foreach (['part', 'full', '90day', 'emi', 'delayed'] as $plan) {
            $sale = self::sale($plan, 500000.0);

            $this->assertIsString($this->validate($sale, 0), "{$plan}: zero must be refused");
            $this->assertIsString($this->validate($sale, -1), "{$plan}: negative must be refused");
        }
    }

    public function testNobodyCanOverpayTheirBalance(): void
    {
        foreach (['part', 'full', '90day', 'emi', 'delayed'] as $plan) {
            $sale = self::sale($plan, 200000.0, ['rows' => [[], []]]);
            $msg  = $this->validate($sale, 200001);

            $this->assertIsString($msg, "{$plan}: paying more than the balance must be refused");
            $this->assertStringContainsStringIgnoringCase('balance', $msg);
        }
    }

    public function testClearingTheExactBalanceIsAlwaysAllowed(): void
    {
        // Otherwise a sale can never be closed out.
        $this->assertSame(200000, $this->validate(self::sale('part', 200000.0), 200000));
        $this->assertSame(200000, $this->validate(self::sale('full', 200000.0), 200000));
    }

    // -- Part Pay and Full Payment: the member chooses ---------------------

    public function testPartPayAcceptsAnyAmountFromTheFloorToTheBalance(): void
    {
        $sale = self::sale('part', 500000.0);

        $this->assertSame(100, $this->validate($sale, 100), 'the Rs.100 floor itself');
        $this->assertSame(25000, $this->validate($sale, 25000));
        $this->assertSame(499895, $this->validate($sale, 499895), 'the most that still leaves the minimum remainder');
        $this->assertIsString($this->validate($sale, 499999), 'would strand Rs.1 that could never be paid');
    }

    public function testFullPaymentTopsUpLikePartPayRatherThanDemandingTheWholeBalance(): void
    {
        // 'full' must be handled explicitly. The fallback at the end of the
        // method treats an unknown plan as ONE scheduled instalment equal to
        // the entire balance -- which would tell a Full Payment member they
        // cannot pay off their remainder in tranches.
        $sale = self::sale('full', 800000.0);

        $this->assertSame(50000, $this->validate($sale, 50000));
        $this->assertSame(100, $this->validate($sale, 100));
    }

    public function testAmountsUnderTheHundredRupeeFloorAreRefused(): void
    {
        foreach (['part', 'full'] as $plan) {
            $msg = $this->validate(self::sale($plan, 500000.0), 99);

            $this->assertIsString($msg, "{$plan}: below-floor must be refused");
            $this->assertStringContainsString('100', $msg);
        }
    }

    // -- 90-Day Plan: two scheduled instalments ---------------------------

    public function testNinetyDayPlanSplitsTheBalanceAcrossTwoInstalments(): void
    {
        // Only the down-payment row exists, so Day 45 and Day 90 both remain.
        $sale = self::sale('90day', 800000.0, ['rows' => [['dp']]]);

        $this->assertSame(400000, $this->validate($sale, 400000), 'Day 45 = half the balance');
        $this->assertIsString($this->validate($sale, 800000), 'the whole balance is not this instalment');
        $this->assertIsString($this->validate($sale, 100000));
    }

    public function testNinetyDayFinalInstalmentIsTheWholeRemainingBalance(): void
    {
        // DP + Day 45 already paid, so only Day 90 is left.
        $sale = self::sale('90day', 400000.0, ['rows' => [['dp'], ['day45']]]);

        $this->assertSame(400000, $this->validate($sale, 400000));
    }

    public function testScheduledInstalmentsToleratePaiseRounding(): void
    {
        $sale  = self::sale('90day', 800001.0, ['rows' => [['dp']]]);
        $exact = (int) round(800001.0 / 2);

        $this->assertIsInt($this->validate($sale, $exact));
        $this->assertIsInt($this->validate($sale, $exact - 1), 'a rupee either way must be tolerated');
        $this->assertIsInt($this->validate($sale, $exact + 1), 'a rupee either way must be tolerated');
        $this->assertIsString($this->validate($sale, $exact + 2));
    }

    // -- Company Instl.: twelve scheduled instalments ---------------------

    public function testCompanyInstalmentPlanDividesTheBalanceByInstalmentsRemaining(): void
    {
        $sale = self::sale('emi', 1200000.0, ['rows' => [['dp']]]);   // 12 left

        $this->assertSame(100000, $this->validate($sale, 100000));
        $this->assertIsString($this->validate($sale, 50000), 'a half instalment is not the scheduled amount');
    }

    public function testCompanyInstalmentAmountRisesAsInstalmentsArePaid(): void
    {
        // DP + 6 instalments paid -> 6 of 12 remain, against a halved balance.
        $sale = self::sale('emi', 600000.0, [
            'rows' => array_fill(0, 7, ['paid']),
        ]);

        $this->assertSame(100000, $this->validate($sale, 100000));
    }

    public function testCompanyInstalmentRefusalNamesTheAmountToPay(): void
    {
        $msg = $this->validate(self::sale('emi', 1200000.0, ['rows' => [['dp']]]), 50000);

        $this->assertIsString($msg);
        $this->assertStringContainsString('1,00,000', $msg, 'the member must be told what to pay');
    }

    // -- Delayed: bespoke admin-granted schedule ---------------------------

    public function testDelayedScheduleAcceptsTheNextInstalmentOrTheWholeBalance(): void
    {
        $sale = self::sale('delayed', 300000.0, [
            'next_instalment' => ['amount' => 75000.0],
        ]);

        $this->assertSame(75000, $this->validate($sale, 75000), 'the scheduled instalment');
        $this->assertSame(300000, $this->validate($sale, 300000), 'settling the lot must stay possible');
        $this->assertIsString($this->validate($sale, 60000));
    }

    public function testDelayedScheduleWithoutAnInstalmentFallsBackToTheBalance(): void
    {
        $sale = self::sale('delayed', 300000.0);

        $this->assertSame(300000, $this->validate($sale, 300000));
    }

    // -- The reported bug, at the boundary --------------------------------

    /**
     * A member-chosen top-up may legitimately be larger than the gateway will
     * take in one go. _validateTopupAmount must still ACCEPT it -- bank
     * transfer and UPI have no such limit -- and the cap is applied
     * separately, only on the online route. Refusing it here would block a
     * valid bank payment.
     */
    public function testAmountsOverTheOnlineCapRemainValidForBankTransfer(): void
    {
        $overCap = rzp_max_order_amount() + 50000;
        $sale    = self::sale('part', (float) ($overCap + 100000));

        $this->assertSame($overCap, $this->validate($sale, $overCap));
    }

    /** A short payment used to count as a whole instalment, and the next one could then not be paid. */
    public function testAPartlyPaidInstalmentAsksForWhatIsLeft(): void
    {
        $sale = self::sale('90day', 55000.0, ['rows' => [['dp'], ['part']], 'next_instalment' => ['amount' => 25000.0],
            'schedule' => [['status' => 'paid'], ['status' => 'due'], ['status' => 'due']]]);
        $this->assertSame(25000, $this->validate($sale, 25000));
        $this->assertIsString($this->validate($sale, 55000));

        $last = ['schedule' => [['status' => 'paid'], ['status' => 'paid'], ['status' => 'due']], 'next_instalment' => ['amount' => 30000.0]];
        $this->assertSame(30000, $this->validate(self::sale('90day', 30000.0, $last), 30000));
    }
}
