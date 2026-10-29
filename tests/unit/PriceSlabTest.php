<?php

namespace Tests\Unit;

use App\Services\ProjectPricingService;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * Price steps by area sold: a plot gets the new price only when the total sold plus that plot goes above the step.
 *
 * @internal
 */
final class PriceSlabTest extends CIUnitTestCase
{
    private const SLABS = [['after_sqyd' => '10000.00', 'change_per_sqyd' => '500.00']];

    public function testPlotThatEndsExactlyOnTheStepKeepsTheOldPrice(): void
    {
        $this->assertSame(15950.0, ProjectPricingService::slabRate(15950, self::SLABS, 9900, 100));
    }

    public function testPlotThatCrossesTheStepGetsTheNewPrice(): void
    {
        $this->assertSame(16450.0, ProjectPricingService::slabRate(15950, self::SLABS, 9915, 100));
        $this->assertSame(16450.0, ProjectPricingService::slabRate(15950, self::SLABS, 9999, 2));
        $this->assertSame(16450.0, ProjectPricingService::slabRate(15950, self::SLABS, 10000, 120));
    }

    public function testMixedSizesUnderTheStepKeepTheOldPrice(): void
    {
        $sold = 0;
        foreach ([100, 120, 160, 186] as $size) {
            $this->assertSame(15950.0, ProjectPricingService::slabRate(15950, self::SLABS, $sold, $size));
            $sold += $size;
        }
    }

    public function testStepsAddUpAndCanDecrease(): void
    {
        $slabs = [['after_sqyd' => 10000, 'change_per_sqyd' => 500], ['after_sqyd' => 20000, 'change_per_sqyd' => -200]];
        $this->assertSame(16250.0, ProjectPricingService::slabRate(15950, $slabs, 19950, 100));
        $this->assertSame(16450.0, ProjectPricingService::slabRate(15950, $slabs, 19900, 100));
    }

    public function testNoPlotChosenUsesTheNextSqYd(): void
    {
        $this->assertSame(15950.0, ProjectPricingService::slabRate(15950, self::SLABS, 9999, 0));
        $this->assertSame(16450.0, ProjectPricingService::slabRate(15950, self::SLABS, 10000, 0));
    }
}
