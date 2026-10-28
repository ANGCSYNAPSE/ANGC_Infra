<?php

namespace Tests\Unit;

use App\Services\MilestonePlanService;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * House Milestone plan with an admin-set booking amount (Settings > Payment Plans > Houses):
 * the booking is paid online today, the later stages split the rest in proportion to their own
 * percentages. The page's msQuote() mirrors this rule; both must always add up to the price.
 */
final class MilestoneBookingTest extends CIUnitTestCase
{
    private function stages(): array
    {
        return array_map(static fn ($d, $i) => $d + ['stage_no' => $i + 1], MilestonePlanService::DEFAULTS, array_keys(MilestonePlanService::DEFAULTS));
    }

    public function testWithoutABookingNothingChanges(): void
    {
        $q = (new MilestonePlanService())->quote($this->stages(), 5501000.0);

        $this->assertSame([550100.0, 2200400.0, 1237725.0, 1237725.0, 275050.0], array_column($q, 'amount'));
    }

    public function testTheBookingIsStageOneAndTheRestSharesTheBalance(): void
    {
        $q = (new MilestonePlanService())->quote($this->stages(), 5501000.0, 500000.0);
        $amounts = array_column($q, 'amount');

        $this->assertSame(500000.0, $amounts[0]);
        $this->assertEqualsWithDelta(5501000.0, array_sum($amounts), 0.001, 'Stages add up to the price.');
        // 40 : 22.5 : 22.5 : 5 of the remaining 50,01,000
        $this->assertSame(2222667.0, $amounts[1]);
        $this->assertSame(1250250.0, $amounts[2]);
        $this->assertSame(1250250.0, $amounts[3]);
    }

    public function testTheBookingNeverExceedsThePrice(): void
    {
        $q = (new MilestonePlanService())->quote($this->stages(), 300000.0, 500000.0);

        $this->assertSame(300000.0, $q[0]['amount']);
        $this->assertEqualsWithDelta(300000.0, array_sum(array_column($q, 'amount')), 0.001);
    }

    public function testAZeroOrNegativeBookingMeansStageOnesOwnShare(): void
    {
        $svc = new MilestonePlanService();

        $this->assertSame($svc->quote($this->stages(), 1000000.0), $svc->quote($this->stages(), 1000000.0, 0.0));
        $this->assertSame($svc->quote($this->stages(), 1000000.0), $svc->quote($this->stages(), 1000000.0, -5.0));
    }

    public function testStageInputIsChecked(): void
    {
        $this->assertIsString(MilestonePlanService::stagesFromInput(['A'], [100], [0], ['']), 'one stage is not a plan');
        $this->assertIsString(MilestonePlanService::stagesFromInput(['A', 'B'], [50, 40], [0, 30], ['', '']), 'must total 100%');
        $this->assertIsString(MilestonePlanService::stagesFromInput(['A', ''], [50, 50], [0, 30], ['', '']), 'every stage needs a name');

        $rows = MilestonePlanService::stagesFromInput(['A', 'B', ''], [10, 90, ''], [0, 30, ''], ['Day 1', '', '']);
        $this->assertCount(2, $rows, 'a blank row is skipped');
        $this->assertSame(['label' => 'B', 'percent' => 90.0, 'due_days' => 30, 'timeline_label' => null], $rows[1]);
    }
}
