<?php

namespace Tests\Unit;

use App\Models\ProjectPlotModel;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * Broker holds (Property › Hold Properties): a broker keeps an available plot for 48 hours, up to 2 at a time,
 * can release it, is reminded 3 hours before it ends, and it frees itself when the 48 hours are up.
 *
 * Runs against the MySQL database (the plot queries use MySQL syntax) on its own throwaway project, release
 * phase and plots, inside a transaction that is rolled back: no real data is read or changed.
 *
 * @internal
 */
final class BrokerHoldTest extends CIUnitTestCase
{
    private const PROJECT = 990001;   // no such project: the fixture rows below are the only ones under it
    private const BROKER  = 990101;
    private const OTHER   = 990102;   // a second broker
    private const BUYER   = 990103;   // a member who is not the holder

    private $conn;
    private ProjectPlotModel $plots;
    private array $ids = [];

    protected function setUp(): void
    {
        parent::setUp();
        $cfg = config('Database');
        $cfg->tests = $cfg->default;   // the real MySQL connection; every change is rolled back in tearDown()
        try {
            // the shared connection: the model under test must run inside this same transaction
            $this->conn = \Config\Database::connect();
            $this->conn->initialize();
        } catch (\Throwable $e) {
            $this->markTestSkipped('MySQL is not available: ' . $e->getMessage());
        }
        if (! $this->conn->fieldExists('held_until', 'project_plots')) {
            $this->markTestSkipped('project_plots has no hold columns (migrations not run).');
        }
        $this->conn->transBegin();

        $this->conn->table('project_release_phases')->insert(['project_id' => self::PROJECT, 'name' => 'Test phase', 'is_open' => 1]);
        $open = (int) $this->conn->insertID();
        $this->conn->table('project_release_phases')->insert(['project_id' => self::PROJECT, 'name' => 'Closed phase', 'is_open' => 0]);
        $closed = (int) $this->conn->insertID();

        $plot = fn (string $no, array $extra = []) => $this->conn->table('project_plots')->insert($extra + [
            'project_id' => self::PROJECT, 'plot_no' => $no, 'size_value' => 100.4, 'status' => 'available',
            'release_phase_id' => $open, 'size_is_provisional' => 0,
        ]) ? (int) $this->conn->insertID() : 0;
        foreach (['A', 'B', 'C', 'D'] as $no) {
            $this->ids[$no] = $plot('T-' . $no);
        }
        $this->ids['sold']        = $plot('T-SOLD', ['status' => 'sold']);
        $this->ids['unreleased']  = $plot('T-UNREL', ['release_phase_id' => $closed]);
        $this->ids['provisional'] = $plot('T-PROV', ['size_is_provisional' => 1]);
        if ($this->conn->fieldExists('remark', 'project_plots')) {
            $this->ids['remarked'] = $plot('T-REM', ['remark' => 'Registry']);
        }

        $this->plots = new ProjectPlotModel();
    }

    protected function tearDown(): void
    {
        if ($this->conn) {
            $this->conn->transRollback();
        }
        parent::tearDown();
    }

    private function row(string $key): array
    {
        return $this->plots->find($this->ids[$key]);
    }

    private function hold(string $key, int $user = self::BROKER): array
    {
        return $this->plots->brokerHold(self::PROJECT, $this->ids[$key], $user);
    }

    public function testHoldingAnAvailablePlotKeepsItFor48Hours(): void
    {
        $r = $this->hold('A');

        $this->assertTrue($r['ok'], (string) $r['error']);
        $p = $this->row('A');
        $this->assertSame('held', $p['status']);
        $this->assertSame(self::BROKER, (int) $p['user_id']);
        $this->assertSame('BH-' . $this->ids['A'], $p['sale_id']);
        $this->assertTrue(ProjectPlotModel::isBrokerHold($p));
        $hours = (strtotime($p['held_until']) - time()) / 3600;
        $this->assertEqualsWithDelta(48, $hours, 0.05);
    }

    public function testABrokerCanHoldAtMostTwo(): void
    {
        $this->assertTrue($this->hold('A')['ok']);
        $this->assertTrue($this->hold('B')['ok']);

        $third = $this->hold('C');
        $this->assertFalse($third['ok']);
        $this->assertStringContainsString('at most 2', (string) $third['error']);
        $this->assertSame('available', $this->row('C')['status']);
        $this->assertCount(2, $this->plots->brokerHolds(self::BROKER));
    }

    public function testReleasingFreesASlotForAnotherHold(): void
    {
        $this->hold('A');
        $this->hold('B');
        $this->assertTrue($this->plots->brokerRelease($this->ids['A'], self::BROKER));

        $this->assertTrue($this->hold('C')['ok']);
    }

    public function testAPlotOnHoldCannotBeHeldByAnotherBroker(): void
    {
        $this->hold('A');

        $r = $this->hold('A', self::OTHER);
        $this->assertFalse($r['ok']);
        $this->assertSame(self::BROKER, (int) $this->row('A')['user_id']);
    }

    public function testOnlyPlotsThatAreForSaleCanBeHeld(): void
    {
        foreach (['sold', 'unreleased', 'provisional', 'remarked'] as $key) {
            if (! isset($this->ids[$key])) {
                continue;
            }
            $before = $this->row($key)['status'];
            $this->assertFalse($this->hold($key)['ok'], $key . ' must not be holdable');
            $this->assertSame($before, $this->row($key)['status'], $key . ' unchanged');
        }
        $this->assertFalse($this->plots->brokerHold(self::PROJECT, 0, self::BROKER)['ok'], 'no plot');
        $this->assertFalse($this->plots->brokerHold(990999, $this->ids['A'], self::BROKER)['ok'], 'plot of another project');
    }

    public function testTheHoldListShowsOnlyTheBrokersOwnCurrentHolds(): void
    {
        $this->hold('A');
        $this->hold('B', self::OTHER);

        $mine = array_column($this->plots->brokerHolds(self::BROKER), 'id');
        $this->assertSame([(string) $this->ids['A']], array_map('strval', $mine));
        $this->assertSame([], $this->plots->brokerHolds(self::BUYER));
    }

    public function testAPlotOnHoldIsOfferedToItsHolderOnly(): void
    {
        $this->hold('A');

        $forHolder = array_map('intval', array_column($this->plots->sellableQuery(self::PROJECT, self::BROKER)->select('p.id')->get()->getResultArray(), 'id'));
        $forOthers = array_map('intval', array_column($this->plots->sellableQuery(self::PROJECT)->select('p.id')->get()->getResultArray(), 'id'));
        $forOtherBroker = array_map('intval', array_column($this->plots->sellableQuery(self::PROJECT, self::OTHER)->select('p.id')->get()->getResultArray(), 'id'));

        $this->assertContains($this->ids['A'], $forHolder);
        $this->assertNotContains($this->ids['A'], $forOthers);
        $this->assertNotContains($this->ids['A'], $forOtherBroker);
        $this->assertContains($this->ids['B'], $forOthers, 'free plots stay on sale');
    }

    public function testTheHolderCanBuyTheirPlotAndNobodyElseCan(): void
    {
        $this->hold('A');
        $units = ProjectPlotModel::billableUnits(100.4);

        $other = $this->plots->holdForSale(self::PROJECT, $this->ids['A'], 'TSALE-1', self::BUYER, $units);
        $this->assertFalse($other['ok'], 'another member cannot start buying it');

        $own = $this->plots->holdForSale(self::PROJECT, $this->ids['A'], 'TSALE-2', self::BROKER, $units);
        $this->assertTrue($own['ok'], (string) $own['error']);
        $p = $this->row('A');
        $this->assertSame('TSALE-2', $p['sale_id'], 'the checkout takes the plot over');
        $this->assertFalse(ProjectPlotModel::isBrokerHold($p));
        $this->assertSame([], $this->plots->brokerHolds(self::BROKER), 'no longer listed as a hold');
    }

    public function testOnlyTheHolderCanRelease(): void
    {
        $this->hold('A');

        $this->assertFalse($this->plots->brokerRelease($this->ids['A'], self::OTHER));
        $this->assertSame('held', $this->row('A')['status']);

        $this->assertTrue($this->plots->brokerRelease($this->ids['A'], self::BROKER));
        $p = $this->row('A');
        $this->assertSame('available', $p['status']);
        $this->assertNull($p['sale_id']);
        $this->assertNull($p['user_id']);
        $this->assertNull($p['held_until']);
        $this->assertFalse($this->plots->brokerRelease($this->ids['A'], self::BROKER), 'nothing left to release');
    }

    public function testReleaseNeverTouchesACheckoutOrSoldPlot(): void
    {
        $this->plots->holdForSale(self::PROJECT, $this->ids['B'], 'TSALE-3', self::BROKER, ProjectPlotModel::billableUnits(100.4));

        $this->assertFalse($this->plots->brokerRelease($this->ids['B'], self::BROKER), 'a checkout hold is not a broker hold');
        $this->assertFalse($this->plots->brokerRelease($this->ids['sold'], self::BROKER));
        $this->assertSame('held', $this->row('B')['status']);
        $this->assertSame('sold', $this->row('sold')['status']);
    }

    public function testAHoldEndsAfter48HoursAndThePlotIsForSaleAgain(): void
    {
        $this->hold('A');
        $this->conn->table('project_plots')->where('id', $this->ids['A'])->update(['held_until' => date('Y-m-d H:i:s', time() - 60)]);

        $this->assertSame([], $this->plots->brokerHolds(self::BROKER), 'an ended hold is not listed (and is freed)');
        $this->assertSame('available', $this->row('A')['status']);
        $this->assertTrue($this->hold('A', self::OTHER)['ok'], 'anyone may hold it again');
    }

    public function testTheBrokerIsRemindedOnce3HoursBeforeTheHoldEnds(): void
    {
        $this->hold('A');
        $this->hold('B');
        $before = $this->conn->table('notifications')->where('user_id', self::BROKER)->countAllResults();

        $this->assertSame(0, $this->plots->remindBrokerHolds(), 'nothing to remind with 48 hours left');

        // A is now 2 hours from its end (more than 45 hours old)
        $this->conn->table('project_plots')->where('id', $this->ids['A'])->update(['held_until' => date('Y-m-d H:i:s', time() + 7200)]);
        $this->assertSame(1, $this->plots->remindBrokerHolds());
        $this->assertSame(0, $this->plots->remindBrokerHolds(), 'reminded only once');

        $note = $this->conn->table('notifications')->where('user_id', self::BROKER)->orderBy('id', 'DESC')->get()->getRowArray();
        $this->assertSame($before + 1, $this->conn->table('notifications')->where('user_id', self::BROKER)->countAllResults());
        $this->assertStringContainsString('T-A', $note['title']);
        $this->assertSame('/properties/held', $note['link']);
    }

    public function testTheReminderWindowIs3HoursBeforeTheEnd(): void
    {
        $this->assertSame(48, ProjectPlotModel::BROKER_HOLD_HOURS);
        $this->assertSame(45, ProjectPlotModel::BROKER_HOLD_REMIND);
        $this->assertSame(2, ProjectPlotModel::BROKER_HOLD_MAX);
    }
}
