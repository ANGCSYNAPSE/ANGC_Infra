<?php

namespace Tests\Unit;

use App\Models\ProjectPlotModel;
use CodeIgniter\Test\CIUnitTestCase;

/** @internal temporary: broker holds against the local DB, inside a transaction that is rolled back */
final class TmpBrokerHoldTest extends CIUnitTestCase
{
    public function testHoldLimitReleaseAndBuy(): void
    {
        $cfg = config('Database'); $cfg->tests = $cfg->default;
        $db = \Config\Database::connect();
        $db->transBegin();
        try {
            $m = new ProjectPlotModel();
            $free = $m->sellableQuery(50)->select('p.id, p.size_value')->limit(3)->get()->getResultArray();
            $this->assertCount(3, $free, 'need 3 sellable plots in project 50');
            $broker = 999999;   // no such user: nothing real is touched, and the transaction is rolled back

            $a = $m->brokerHold(50, (int) $free[0]['id'], $broker);
            $b = $m->brokerHold(50, (int) $free[1]['id'], $broker);
            $c = $m->brokerHold(50, (int) $free[2]['id'], $broker);
            $this->assertTrue($a['ok'] && $b['ok'], 'first two holds');
            $this->assertFalse($c['ok'], 'third refused (limit 2)');
            $this->assertCount(2, $m->brokerHolds($broker));
            $this->assertFalse($m->brokerHold(50, (int) $free[0]['id'], 123456)['ok'], 'someone else cannot hold it');

            // in the broker's own plot list, not in anyone else's
            $mine = array_column($m->sellableQuery(50, $broker)->select('p.id')->get()->getResultArray(), 'id');
            $all  = array_column($m->sellableQuery(50)->select('p.id')->get()->getResultArray(), 'id');
            $this->assertContains($free[0]['id'], $mine);
            $this->assertNotContains($free[0]['id'], $all);

            // the broker buys their held plot: checkout takes it over
            $units = ProjectPlotModel::billableUnits((float) $free[0]['size_value']);
            $buy = $m->holdForSale(50, (int) $free[0]['id'], 'TESTSALE1', $broker, $units);
            $this->assertTrue($buy['ok'], (string) $buy['error']);
            // another member cannot take the broker's other hold
            $steal = $m->holdForSale(50, (int) $free[1]['id'], 'TESTSALE2', 123456, ProjectPlotModel::billableUnits((float) $free[1]['size_value']));
            $this->assertFalse($steal['ok']);

            // release: available again
            $this->assertTrue($m->brokerRelease((int) $free[1]['id'], $broker));
            $this->assertSame('available', $m->find((int) $free[1]['id'])['status']);

            // reminder: a hold 2 hours from its end is reminded once
            $db->table('project_plots')->where('id', (int) $free[2]['id'])
                ->update(['status' => 'held', 'sale_id' => 'BH-' . $free[2]['id'], 'user_id' => $broker, 'held_until' => date('Y-m-d H:i:s', time() + 7200)]);
            $this->assertSame(1, $m->remindBrokerHolds());
            $this->assertSame(0, $m->remindBrokerHolds(), 'only once');
        } finally {
            $db->transRollback();
        }
    }
}
