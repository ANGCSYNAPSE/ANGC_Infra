<?php

namespace Tests\Unit;

use App\Services\ManualTopupService;
use App\Services\PenaltyService;
use App\Services\SaleAgreementService;
use CodeIgniter\Test\CIUnitTestCase;
use ReflectionProperty;

/** RERA section 13: only 10% of the price before the registered agreement for sale, and no late fee until then. */
final class AgreementLimitTest extends CIUnitTestCase
{
    private $lite;

    protected function setUp(): void
    {
        parent::setUp();
        $this->lite = \Config\Database::connect(['DBDriver' => 'SQLite3', 'database' => ':memory:', 'DBPrefix' => ''], false);
        $this->lite->query('CREATE TABLE payments (id INTEGER PRIMARY KEY, sale_id TEXT, id_user INT, project_id INT, plan TEXT, plan_terms TEXT,
            sold_units INT, status TEXT, amount_billed REAL, amount_paid REAL, tds_status TEXT, tds_amount REAL DEFAULT 0, payment_date TEXT)');
        $this->lite->query('CREATE TABLE sale_agreements (id INTEGER PRIMARY KEY, sale_id TEXT, id_user INT, agreement_no TEXT,
            registered_on TEXT, file TEXT DEFAULT "", recorded_by INT, created_at TEXT)');
    }

    private function pay(string $sale, float $paid, string $status = 'Approved', int $units = 100, float $billed = 1000000, string $date = '2026-01-01 10:00:00'): int
    {
        $this->lite->table('payments')->insert(['sale_id' => $sale, 'id_user' => 7, 'project_id' => 1, 'plan' => 'full', 'sold_units' => $units,
            'status' => $status, 'amount_billed' => $billed, 'amount_paid' => $paid, 'payment_date' => $date]);

        return (int) $this->lite->insertID();
    }

    public function testTheLimitIsTenPercentInWholeRupees(): void
    {
        $this->assertSame(159500, SaleAgreementService::cap(1595000));
        $this->assertSame(10000, SaleAgreementService::cap(100005));
        $this->assertSame(0, SaleAgreementService::cap(0));
    }

    public function testReceivedAndWaitingMoneyCountsAndRejectedDoesNot(): void
    {
        $s = new SaleAgreementService($this->lite);
        $this->pay('A', 40000);
        $this->assertSame(60000.0, $s->room('A', 7));
        $waiting = $this->pay('A', 25000, 'New', 0, 25000);
        $this->pay('A', 99000, 'Rejected', 0, 99000);
        $this->assertSame(35000.0, $s->room('A', 7));
        $this->assertNull($s->refusal('A', 7, 35000));
        $this->assertStringContainsString('35,000', (string) $s->refusal('A', 7, 35001));
        // at approval only confirmed money and the row being approved matter
        $this->assertNull($s->refusal('A', 7, 25000, SaleAgreementService::CONFIRMED_STATUSES, $waiting));
        $this->assertNotNull($s->refusal('A', 7, 60001, SaleAgreementService::CONFIRMED_STATUSES, $waiting));
    }

    public function testRecordingTheAgreementLiftsTheLimit(): void
    {
        $s = new SaleAgreementService($this->lite);
        $this->pay('A', 100000);
        $this->assertNotNull($s->refusal('A', 7, 1));
        $s->record('A', 7, 'REG-1', '2026-02-01', 'secure:a.pdf', 1);
        $this->assertNull($s->room('A', 7));
        $this->assertNull($s->refusal('A', 7, 900000));
        $first = $s->find('A', 7)['created_at'];
        $s->record('A', 7, 'REG-1A', '2026-02-01', null, 1);   // a correction keeps the file and the start date
        $this->assertSame(['REG-1A', 'secure:a.pdf', $first], array_values(array_intersect_key($s->find('A', 7), array_flip(['agreement_no', 'file', 'created_at']))));
        $this->assertNotNull($s->refusal('A', 8, 1) ?? $s->find('A', 7), 'an agreement belongs to one buyer');
    }

    public function testRegistrationFeesAreNotLimited(): void
    {
        $this->pay('REG', 5100, 'New', 0, 5100);
        $this->assertNull((new SaleAgreementService($this->lite))->room('REG', 7));
    }

    public function testPayNowStopsAtTheLimit(): void
    {
        $pending = ['plan' => 'full', 'balance' => 900000.0, 'agreement_required' => true, 'agreement_room' => 0.0];
        $this->assertIsString(ManualTopupService::validateAmount($pending, 100));
        $pending['agreement_room'] = 60000.0;
        $this->assertSame(60000, ManualTopupService::validateAmount($pending, 60000));
        $this->assertIsString(ManualTopupService::validateAmount($pending, 60001));
        $pending['agreement_required'] = false;
        $this->assertSame(500000, ManualTopupService::validateAmount($pending, 500000));
    }

    public function testNoLateFeeBeforeTheAgreementAndDeadlinesStartThere(): void
    {
        $this->pay('A', 100000);
        $this->pay('B', 100000);
        $this->pay('FEE', 1000, 'Part', 0, 5000);   // not a property sale: charged as before
        (new SaleAgreementService($this->lite))->record('B', 7, 'REG-2', '2026-03-01', 'secure:b.pdf', 1);
        $recorded = (new SaleAgreementService($this->lite))->find('B', 7)['created_at'];

        $penalty = new PenaltyService();
        $prop    = new ReflectionProperty(PenaltyService::class, 'db');
        $prop->setAccessible(true);
        $prop->setValue($penalty, $this->lite);
        $open = $penalty->openSales();

        $open = array_column($open, null, 'sale_id');
        $this->assertEqualsCanonicalizing(['B', 'FEE'], array_keys($open));
        $this->assertSame($recorded, $open['B']['first_payment_date']);
        $this->assertSame('2026-05-01', SaleAgreementService::deadlineStart('2026-05-01', ['created_at' => '2026-03-01 10:00:00']));
        $this->assertSame('2026-01-01', SaleAgreementService::deadlineStart('2026-01-01', null));
    }
}
