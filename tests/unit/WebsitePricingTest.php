<?php

namespace Tests\Unit;

use App\Services\PlanCatalogueService;
use App\Services\ProjectPricingService;
use CodeIgniter\Test\CIUnitTestCase;

/** The website's two pricing rules: 10% books a plot; the pre-launch rate ends after the first 25 plots. */
final class WebsitePricingTest extends CIUnitTestCase
{
    public function testBookingIsTenPercentOfThePlotPriceAsOnTheWebsite(): void
    {
        foreach ([100 => 159500, 120 => 191400, 160 => 255200, 186 => 296670] as $sqyd => $booking) {
            $this->assertSame($booking, PlanCatalogueService::bookingShare(10, $sqyd * 15950));
        }
        $this->assertNull(PlanCatalogueService::bookingShare(0, 1595000), 'no setting: the plans decide');
    }

    public function testACreditNoteCountsTowardsTheBookingAndNothingAboveTheTotalIsCharged(): void
    {
        $this->assertSame(109500, PlanCatalogueService::bookingToday(159500, 50000, 1600000));
        $this->assertSame(0, PlanCatalogueService::bookingToday(159500, 200000, 1600000));
        $this->assertSame(100000, PlanCatalogueService::bookingToday(159500, 0, 100000));
    }

    public function testTheLaunchPriceStartsOnlyAfterTheTwentyFifthPlot(): void
    {
        $this->assertFalse(ProjectPricingService::launchPriceApplies(24, 25, 25000, 15950));
        $this->assertTrue(ProjectPricingService::launchPriceApplies(25, 25, 25000, 15950));
        $this->assertFalse(ProjectPricingService::launchPriceApplies(40, 0, 25000, 15950), 'no setting: no change');
        $this->assertFalse(ProjectPricingService::launchPriceApplies(25, 25, 0, 15950), 'no launch price entered');
    }
}
