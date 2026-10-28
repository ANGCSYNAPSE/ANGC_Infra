<?php

namespace Tests\Unit;

use App\Services\MilestonePlanService;
use App\Services\PurchaseGuard;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * Ways a member could try to get a plot or house for less than it costs, and the
 * rule that stops each one. Every test names the attack it covers.
 *
 * No database: the guard and the stage arithmetic are pure.
 */
final class PurchaseGuardTest extends CIUnitTestCase
{
    private function stages(int $n): array
    {
        return array_slice(MilestonePlanService::PLOT_DEFAULTS, 0, $n);
    }

    // ── Attack 1: send sold_units = 0, so the server takes the client's amount as the gross ──

    public function testZeroUnitsIsRefused(): void
    {
        $this->assertNotNull(PurchaseGuard::planError('part', false, 0));
    }

    public function testNegativeUnitsIsRefused(): void
    {
        $this->assertNotNull(PurchaseGuard::planError('full', false, -100));
    }

    public function testBrokerRegistrationNeedsNoUnits(): void
    {
        $this->assertNull(PurchaseGuard::planError('broker', true, 0), 'Registration is a fixed fee with its own checks.');
    }

    // ── Attack 2: name a plan the server does not know, so no pay-today rule applies ──

    public static function unknownPlanProvider(): array
    {
        return [
            'empty'          => [''],
            'made up'        => ['free'],
            'typo'           => ['parts'],
            'sql-ish'        => ["part' OR '1'='1"],
            'other casing'   => ['PART'],     // the controller lower-cases first; the guard itself is strict
            'registration'   => ['broker'],   // only valid when is_registration is set
        ];
    }

    /** @dataProvider unknownPlanProvider */
    public function testUnknownPlanIsRefused(string $plan): void
    {
        $this->assertNotNull(PurchaseGuard::planError($plan, false, 100));
    }

    public static function knownPlanProvider(): array
    {
        return [['part'], ['90day'], ['emi'], ['full']];
    }

    /** @dataProvider knownPlanProvider */
    public function testEveryRealPlanIsAllowed(string $plan): void
    {
        $this->assertNull(PurchaseGuard::planError($plan, false, 100));
    }

    // ── Attack 3: pick the staged plan where the project does not offer it (first payment would be the client's) ──

    public function testStagedPlanWithoutStagesIsRefused(): void
    {
        $this->assertNotNull(PurchaseGuard::planError('milestone', false, 100, []));
    }

    public function testStagedPlanWithASingleStageIsRefused(): void
    {
        $this->assertNotNull(PurchaseGuard::planError('milestone', false, 100, $this->stages(1)));
    }

    public function testStagedPlanWithRealStagesIsAllowed(): void
    {
        $this->assertNull(PurchaseGuard::planError('milestone', false, 100, $this->stages(4)));
    }

    // ── Attack 4: claim a plain plot is a house (or the reverse) to pick the other set of stages ──

    public function testAPlotWithAHouseTypeIsAHouse(): void
    {
        $this->assertSame('housing', PurchaseGuard::purchaseKind(['project_type' => 'both'], ['house_type_id' => 3], 0));
    }

    public function testAHousingOnlyProjectIsAlwaysAHouse(): void
    {
        $this->assertSame('housing', PurchaseGuard::purchaseKind(['project_type' => 'housing'], ['house_type_id' => 0], 0));
    }

    public function testPostingAHouseTypeOnAPlotOnlyProjectDoesNotMakeItAHouse(): void
    {
        $this->assertSame('plot', PurchaseGuard::purchaseKind(['project_type' => 'plot'], ['house_type_id' => 0], 7));
    }

    public function testInABothProjectTheHouseTypeDecides(): void
    {
        $this->assertSame('housing', PurchaseGuard::purchaseKind(['project_type' => 'both'], ['house_type_id' => null], 7));
        $this->assertSame('plot', PurchaseGuard::purchaseKind(['project_type' => 'both'], ['house_type_id' => null], 0));
    }

    // ── Attack 5: send a smaller first payment than the stage says (server recomputes it) ──

    public function testFirstStageIsTheServersFigureForTheSheetsPlot(): void
    {
        // Company plot sheet: 100 sq.yd at ₹15,950 = ₹15,95,000; 10% earnest then 30% at 30 / 60 / 90 days.
        $q = (new MilestonePlanService())->quote($this->stages(4), 1595000);

        $this->assertSame([159500.0, 478500.0, 478500.0, 478500.0], array_column($q, 'amount'));
    }

    public function testHouseStagesMatchTheSheet(): void
    {
        $stages = [];
        foreach (MilestonePlanService::DEFAULTS as $i => $d) {
            $stages[] = $d + ['stage_no' => $i + 1];
        }
        $q = (new MilestonePlanService())->quote($stages, 5500000);

        $this->assertSame([550000.0, 2200000.0, 1237500.0, 1237500.0, 275000.0], array_column($q, 'amount'));
    }

    public static function awkwardNetProvider(): array
    {
        return [[1595001], [5501000], [1234567.89], [999], [100]];
    }

    /**
     * Rounding must never leave money unbilled or overbilled: the stages always add
     * up to the net exactly, and every stage but the last is whole rupees.
     *
     * @dataProvider awkwardNetProvider
     */
    public function testStagesAlwaysAddUpToTheNet(float $net): void
    {
        $q = (new MilestonePlanService())->quote($this->stages(4), $net);

        $this->assertEqualsWithDelta($net, array_sum(array_column($q, 'amount')), 0.001);
        foreach (array_slice($q, 0, -1) as $s) {
            $this->assertSame(round($s['amount']), $s['amount']);
        }
    }
}
