<?php

namespace Tests\Unit;

use App\Models\ProjectPlotModel;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * The company's area sheet: plot numbers, sides of the plot and the road width read as the import stores them.
 *
 * @internal
 */
final class PlotSheetImportTest extends CIUnitTestCase
{
    public function testSideCells(): void
    {
        $this->assertSame(['road', null, 30.0], ProjectPlotModel::sideCell('Road 30 Ft'));
        $this->assertSame(['boundary_wall', null, null], ProjectPlotModel::sideCell('Boundry Wall'));
        $this->assertSame(['plot', '181B', null], ProjectPlotModel::sideCell('181 B'));
        $this->assertSame(['plot', '16', null], ProjectPlotModel::sideCell('16'));
        $this->assertSame([null, null, null], ProjectPlotModel::sideCell(' '));
    }

    public function testReviewedListBecomesPlots(): void
    {
        $m = (new \ReflectionClass(SheetModelWithoutDb::class))->newInstanceWithoutConstructor();
        $res = $m->plotsFromTable(0, [
            ['plot_no' => '1', 'block' => '1', 'size_value' => '149.21', 'facing' => 'East', 'front' => 'Road 30 Ft', 'north' => '2', 'south' => 'Boundry Wall', 'back' => '16'],
            ['plot_no' => '112 A', 'block' => '5', 'size_value' => '97.15', 'facing' => 'West', 'front' => 'Road 30 Ft', 'north' => 'Road 30 Ft', 'south' => '112 B', 'back' => '113 A'],
            ['plot_no' => '112A', 'block' => '5', 'size_value' => '97', 'facing' => 'West'],
            ['plot_no' => '7', 'block' => '1', 'size_value' => ''],
        ]);
        $this->assertCount(2, $res['rows']);
        $this->assertCount(2, $res['errors']);   // 112A twice, plot 7 without an area
        [$a, $b] = $res['rows'];
        $this->assertSame(['road', 30.0, 'plot', '2', 'boundary_wall'], [$a['side_front_type'], $a['side_front_width_ft'], $a['side_right_type'], $a['side_right_ref'], $a['side_left_type']]);
        $this->assertSame(['112A', 'road', 'plot', '112B', '113A'], [$b['plot_no'], $b['side_left_type'], $b['side_right_type'], $b['side_right_ref'], $b['side_rear_ref']]);
    }

    public function testSidesReadBackAsTheSheetWritesThem(): void
    {
        $p = ['facing' => 'East'] + ProjectPlotModel::sideColumns('East', 'Road 30 Ft', '2', 'Boundry Wall', '16');
        $this->assertSame(['front' => 'Road 30 Ft', 'north' => '2', 'south' => 'Boundary Wall', 'back' => '16'], ProjectPlotModel::sheetSides($p));
    }

    public function testSavedPlotsAreUpdatedNotAddedAgain(): void
    {
        $m = (new \ReflectionClass(SheetModelWithSavedPlot::class))->newInstanceWithoutConstructor();
        $res = $m->plotsFromTable(7, [
            ['id' => 5, 'plot_no' => 'changed', 'block' => '2', 'size_value' => '149.21', 'facing' => 'East', 'remark' => 'Registry', 'front' => '', 'north' => '', 'south' => '', 'back' => ''],
            ['id' => 6, 'plot_no' => '2', 'block' => '1', 'size_value' => '120', 'facing' => '', 'front' => '', 'north' => '', 'south' => '', 'back' => ''],
        ]);
        $this->assertSame([], $res['rows']);
        $this->assertSame(['block' => '2', 'remark' => 'Registry', 'facing' => 'East'], array_intersect_key($res['updates'][5], array_flip(['block', 'remark', 'facing'])));
        $this->assertArrayNotHasKey('plot_no', $res['updates'][5]);   // a saved plot keeps its number
        $this->assertStringContainsString('sold', $res['errors'][0]);  // a sold plot's area cannot change
    }

    public function testASheetRemarkMeansTheBuyerAlreadyHasIt(): void
    {
        $this->assertSame('sold', ProjectPlotModel::remarkStatus('Registry P C'));
        $this->assertSame('booked', ProjectPlotModel::remarkStatus('Full Payment-1'));
        $this->assertSame('booked', ProjectPlotModel::remarkStatus('Alok'));
        $this->assertNull(ProjectPlotModel::remarkStatus('  '));
    }

    public function testPlotNumbersWithAndWithoutTheSpaceMatch(): void
    {
        $this->assertSame('112A', ProjectPlotModel::plotKey('112 A'));
        $this->assertSame('113D', ProjectPlotModel::plotKey('113D'));
        $this->assertSame('204-214 A', ProjectPlotModel::plotKey('204-214 A'));
    }
}

/** No database in unit tests: a project with no saved plots. */
class SheetModelWithoutDb extends ProjectPlotModel
{
    public function __call(string $name, array $params)
    {
        return new class () {
            public function where(...$a)
            {
                return $this;
            }

            public function findAll()
            {
                return [];
            }
        };
    }
}

/** Two saved plots of project 7: plot 1 (available) and plot 2 (sold). */
class SheetModelWithSavedPlot extends ProjectPlotModel
{
    public function __call(string $name, array $params)
    {
        return new class () {
            public function where(...$a)
            {
                return $this;
            }

            public function findAll()
            {
                return [
                    ['id' => 5, 'plot_no' => '1', 'block' => '1', 'status' => 'available', 'size_value' => '149.21', 'facing' => null, 'remark' => null, 'width_ft' => null, 'length_ft' => null],
                    ['id' => 6, 'plot_no' => '2', 'block' => '1', 'status' => 'sold', 'size_value' => '149.21', 'facing' => null, 'remark' => null, 'width_ft' => null, 'length_ft' => null],
                ];
            }
        };
    }

    public function defaultPhaseId(int $projectId): int
    {
        return 1;
    }
}
