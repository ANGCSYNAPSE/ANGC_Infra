<?php

namespace Tests\Unit;

use App\Models\ProjectPlotModel;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * Single PLC = a plot with roads on two or more sides (set automatically after plots are saved / imported);
 * Double PLC (park-facing) is the admin's choice and never changed. Throwaway rows in a rolled-back transaction.
 *
 * @internal
 */
final class PlotPlcTest extends CIUnitTestCase
{
    private const PROJECT = 990002;

    private $conn;

    protected function setUp(): void
    {
        parent::setUp();
        $cfg = config('Database');
        $cfg->tests = $cfg->default;
        try {
            $this->conn = \Config\Database::connect();
            $this->conn->initialize();
        } catch (\Throwable $e) {
            $this->markTestSkipped('MySQL is not available: ' . $e->getMessage());
        }
        if (! $this->conn->fieldExists('side_front_type', 'project_plots')) {
            $this->markTestSkipped('project_plots has no side columns.');
        }
        $this->conn->transBegin();
    }

    protected function tearDown(): void
    {
        if ($this->conn) {
            $this->conn->transRollback();
        }
        parent::tearDown();
    }

    private function plot(string $no, array $sides, string $plc = 'none'): int
    {
        $row = ['project_id' => self::PROJECT, 'plot_no' => $no, 'size_value' => 100, 'status' => 'available', 'plc_type' => $plc];
        foreach (['front', 'rear', 'left', 'right'] as $i => $sd) {
            $row["side_{$sd}_type"] = $sides[$i] ?? null;
        }
        $this->conn->table('project_plots')->insert($row);

        return (int) $this->conn->insertID();
    }

    private function plc(int $id): string
    {
        return (string) $this->conn->table('project_plots')->select('plc_type')->where('id', $id)->get()->getRow()->plc_type;
    }

    public function testTwoRoadsMeanSinglePlcAndOtherPlotsStayAsTheyAre(): void
    {
        $corner   = $this->plot('C1', ['road', 'plot', 'road', 'plot']);            // road in front and on one side
        $both     = $this->plot('C2', ['road', 'road', 'boundary_wall', 'plot']);   // roads front and back
        $three    = $this->plot('C3', ['road', 'road', 'road', 'plot']);
        $oneRoad  = $this->plot('R1', ['road', 'plot', 'plot', 'boundary_wall']);
        $noSides  = $this->plot('N1', []);
        $park     = $this->plot('P1', ['road', 'plot', 'road', 'park'], 'double');   // the admin's Double PLC stays

        $changed = (new ProjectPlotModel())->derivePlc(self::PROJECT);

        $this->assertSame(3, $changed);
        $this->assertSame('single', $this->plc($corner));
        $this->assertSame('single', $this->plc($both));
        $this->assertSame('single', $this->plc($three));
        $this->assertSame('none', $this->plc($oneRoad));
        $this->assertSame('none', $this->plc($noSides));
        $this->assertSame('double', $this->plc($park));
        $this->assertSame(0, (new ProjectPlotModel())->derivePlc(self::PROJECT), 'running again changes nothing');
    }

    public function testItRunsWhenAProjectsPlotsAreSaved(): void
    {
        $corner = $this->plot('C9', ['road', 'plot', 'plot', 'road']);

        (new ProjectPlotModel())->syncProjectTotals(self::PROJECT);

        $this->assertSame('single', $this->plc($corner));
    }
}
