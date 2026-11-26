<?php

namespace Tests\Unit;

use App\Models\ProjectPlotModel;
use App\Services\GatewaySettlement;
use App\Services\KycService;
use CodeIgniter\Test\CIUnitTestCase;
use Config\Database;

/**
 * Real queries against the in-memory SQLite "tests" database — never the app's own data.
 * Run with: php -d extension=sqlite3 vendor/bin/phpunit --filter GatewaySettlement
 */
final class GatewaySettlementTest extends CIUnitTestCase
{
    protected $db;

    protected function setUp(): void
    {
        parent::setUp();
        if (! extension_loaded('sqlite3')) {
            $this->markTestSkipped('Needs the sqlite3 extension: php -d extension=sqlite3 vendor/bin/phpunit');
        }
        $this->db = Database::connect('tests');
        $this->assertSame('SQLite3', $this->db->DBDriver);
        $tables = [
            'payments' => 'id integer primary key, id_user int, sale_id text, project_id int, transaction_id text, status text,
                amount_paid real, amount_billed real, payment_pic text, payment_method text, notes text, rejection_reason text,
                updated_at text, plan text, is_coupon int, roi_code text, plot_id int, plot_house_type_id int',
            'project_plots' => 'id integer primary key, project_id int, status text, sale_id text, user_id int, held_until text,
                house_type_id int, house_type_by_sale int default 0, remark text',
            'users' => 'id integer primary key, verified int, broker_investor text, upgraded_from_broker int, email text,
                first_name text, last_name text, ref_code text',
        ];
        foreach ($tables as $name => $columns) {
            $this->db->query('DROP TABLE IF EXISTS ' . $this->db->prefixTable($name));
            $this->db->query('CREATE TABLE ' . $this->db->prefixTable($name) . " ({$columns})");
        }
        $this->db->resetDataCache();
        $this->db->table('users')->insert(['id' => 7, 'verified' => 0]);
        $this->db->table('users')->insert(['id' => 8, 'verified' => 3]);
    }

    private function service(): GatewaySettlement
    {
        return new class ($this->db) extends GatewaySettlement {
            public array $log = [];

            protected function orderNotes(string $orderId): array
            {
                return ['coupon_code' => 'CN1'];
            }

            protected function announce(array $row, bool $isTopup): void
            {
                $this->log[] = 'mail';
            }

            protected function redeemCoupon(string $code, int $userId): void
            {
                $this->log[] = 'coupon';
            }

            protected function notifyConflict(array $row): void
            {
                $this->log[] = 'conflict';
            }
        };
    }

    private function payment(array $set = []): array
    {
        $this->db->table('payments')->insert($set + [
            'id_user' => 7, 'sale_id' => 'S1', 'project_id' => 1, 'transaction_id' => 'order_A', 'status' => 'Pending',
            'amount_paid' => 21000, 'amount_billed' => 500000, 'payment_method' => 'Payment Gateway', 'plan' => 'part',
            'is_coupon' => 1, 'plot_id' => 1,
        ]);

        return $this->row($this->db->insertID());
    }

    private function plot(array $set = []): void
    {
        $this->db->table('project_plots')->insert($set + [
            'id' => 1, 'project_id' => 1, 'status' => 'held', 'sale_id' => 'S1', 'user_id' => 7,
            'held_until' => date('Y-m-d H:i:s', time() + 600),
        ]);
    }

    private function row(int $id): array
    {
        return $this->db->table('payments')->where('id', $id)->get()->getRowArray();
    }

    private function plotRow(): array
    {
        return $this->db->table('project_plots')->where('id', 1)->get()->getRowArray();
    }

    private function captured(array $set = []): array
    {
        return $set + ['id' => 'pay_1', 'order_id' => 'order_A', 'status' => 'captured', 'amount' => 2100000, 'currency' => 'INR'];
    }

    public function testCallbackAndWebhookTogetherRecordOnce(): void
    {
        $this->plot();
        $row = $this->payment();
        $s   = $this->service();

        $this->assertSame('settled', $s->settle($row, $this->captured(), 'callback'));
        $this->assertSame('already', $s->settle($row, $this->captured(), 'webhook'));
        $this->assertSame(['mail', 'coupon'], $s->log);
        $this->assertSame('New', $this->row(1)['status']);
        $this->assertSame('pay_1', $this->row(1)['transaction_id']);
        $this->assertSame('booked', $this->plotRow()['status']);
        $this->assertNull($this->plotRow()['held_until']);
        $this->assertSame(11, (int) $this->db->table('users')->where('id', 7)->get()->getRow()->verified);
        // found again by payment id, as the callback does after the webhook won
        $this->assertSame(1, (int) $s->findRow('order_A', 'pay_1')['id']);
    }

    public function testLateCaptureOnAnAbandonedRowIsRecorded(): void
    {
        $this->plot(['status' => 'available', 'sale_id' => null, 'user_id' => null, 'held_until' => null]);
        $s = $this->service();

        $this->assertSame('settled', $s->settle($this->payment(['status' => 'Abandoned']), $this->captured(), 'cron'));
        $this->assertSame('booked', $this->plotRow()['status']);
        $this->assertSame('S1', $this->plotRow()['sale_id']);
    }

    public function testLateCaptureWhenThePlotWasTakenIsRecordedAndFlagged(): void
    {
        $this->plot(['status' => 'booked', 'sale_id' => 'S2', 'user_id' => 8, 'held_until' => null]);
        $s = $this->service();

        $this->assertSame('settled', $s->settle($this->payment(['status' => 'Rejected']), $this->captured(), 'webhook'));
        $this->assertContains('conflict', $s->log);
        $this->assertSame('S2', $this->plotRow()['sale_id']);
        $this->assertStringContainsString('PLOT CONFLICT', $this->row(1)['notes']);
    }

    public function testAWrongAmountOrCurrencyIsNotRecorded(): void
    {
        $row = $this->payment();
        $s   = $this->service();

        $this->assertSame('mismatch', $s->settle($row, $this->captured(['amount' => 100]), 'webhook'));
        $this->assertSame('mismatch', $s->settle($row, $this->captured(['currency' => 'USD']), 'webhook'));
        $this->assertSame('mismatch', $s->settle($row, $this->captured(['order_id' => 'order_B']), 'webhook'));
        $this->assertSame('not_captured', $s->settle($row, $this->captured(['status' => 'failed']), 'webhook'));
        $this->assertSame('Pending', $this->row(1)['status']);
        $this->assertSame([], $s->log);
    }

    public function testARowRejectedAfterSettlementIsNeverRevived(): void
    {
        $row = $this->payment(['transaction_id' => 'pay_1', 'status' => 'Rejected']);

        $this->assertSame('already', $this->service()->settle($row, $this->captured(), 'webhook'));
        $this->assertSame('Rejected', $this->row(1)['status']);
    }

    public function testAPaidPlotStaysTakenAfterTheHoldTimeAndRejectionFreesIt(): void
    {
        $this->plot(['held_until' => date('Y-m-d H:i:s', time() - 60)]);
        $this->payment(['status' => 'New']);
        $plots = new ProjectPlotModel($this->db);

        $this->assertSame(0, $plots->reclaimExpiredHolds(1));
        $this->assertSame('booked', $this->plotRow()['status']);
        $this->assertSame(0, $plots->releaseUnpaid('S1'), 'a recorded payment keeps the plot');

        $this->db->table('payments')->update(['status' => 'Rejected'], ['id' => 1]);
        $this->assertSame(1, $plots->releaseUnpaid('S1'));
        $this->assertSame('available', $this->plotRow()['status']);

        // reopened or re-uploaded: booked again
        $this->db->table('payments')->update(['status' => 'New'], ['id' => 1]);
        $this->assertSame('booked', $plots->bookForSale('S1'));
    }

    public function testAnUnpaidExpiredHoldIsStillReleased(): void
    {
        $this->plot(['held_until' => date('Y-m-d H:i:s', time() - 60)]);
        $this->payment();

        $this->assertSame(1, (new ProjectPlotModel($this->db))->reclaimExpiredHolds(1));
    }

    public function testANewAttemptReleasesOnlyTheBuyersOwnUnpaidCheckoutHold(): void
    {
        $later = date('Y-m-d H:i:s', time() + 600);
        $this->plot();
        $this->plot(['id' => 2, 'sale_id' => 'BH-2']);                        // broker hold
        $this->plot(['id' => 3, 'sale_id' => 'S3', 'user_id' => 8]);          // someone else
        $this->plot(['id' => 4, 'sale_id' => 'S4', 'held_until' => $later]);  // paid
        $this->payment();
        $this->payment(['sale_id' => 'S4', 'status' => 'New', 'transaction_id' => 'pay_4']);

        $this->assertSame(1, (new ProjectPlotModel($this->db))->releaseOwnCheckoutHolds(7, 1));
        $this->assertSame('available', $this->plotRow()['status']);
        $this->assertSame(3, $this->db->table('project_plots')->where('status', 'held')->countAllResults());
    }

    public function testTheMockKycNeverRunsInProduction(): void
    {
        $this->assertSame('unavailable', KycService::resolveDriver('production')->name());
        $this->assertFalse(KycService::resolveDriver('production')->verifyAadhaarOtp('x', '123456')['success']);
        $this->assertSame('mock', KycService::resolveDriver('testing')->name());
    }
}
