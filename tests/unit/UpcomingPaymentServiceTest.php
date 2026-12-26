<?php

namespace Tests\Unit;

use App\Models\PaymentModel;
use App\Services\UpcomingPaymentService;
use CodeIgniter\Test\CIUnitTestCase;
use ReflectionClass;

/**
 * The upcoming payment slot: what a member pays next, how much, by when.
 *
 * ── WHAT THIS PINS ───────────────────────────────────────────────────────────
 * One derivation, read by the member's app, the admin grid, the reminder
 * cron and the API. The old company-side copy had no Full Payment branch and
 * ignored admin-granted schedules, so it reminded members on the wrong dates
 * or not at all. Every case that used to diverge is a test here.
 *
 * Runs on an injected resolver and a fixed user roster: no database.
 */
final class UpcomingPaymentServiceTest extends CIUnitTestCase
{
    /** A fixed "today", so due-date arithmetic is deterministic. */
    private int $today;

    protected function setUp(): void
    {
        parent::setUp();
        $this->today = strtotime('2026-09-11');
    }

    /**
     * A service whose (user, sale) lookups answer from the given map and
     * whose user roster is fixed — nothing touches the database.
     *
     * @param array<string, array|null> $pendingBySale  "user|sale" => pending structure
     * @param list<array>               $pairs          what openSalePairs() would return
     */
    private function service(array $pendingBySale, array $pairs = []): UpcomingPaymentService
    {
        $model = new class($pairs) extends PaymentModel {
            public function __construct(private array $pairs) { /* no DB */ }
            public function openSalePairs(?int $projectId = null): array
            {
                return $projectId === null
                    ? $this->pairs
                    : array_values(array_filter($this->pairs, fn ($p) => $p['project_id'] === $projectId));
            }
        };

        $resolver = static fn (int $u, string $s) => $pendingBySale["{$u}|{$s}"] ?? null;

        return new class($model, $resolver) extends UpcomingPaymentService {
            protected function primeUsers(array $ids): void
            {
                $roster = [
                    900 => ['id' => 900, 'first_name' => 'Asha', 'last_name' => 'Rao', 'email' => 'asha@x.test', 'mobile' => '9000000001', 'broker_investor' => 'Investor', 'ref_code' => 'R900'],
                    901 => ['id' => 901, 'first_name' => 'Bala', 'last_name' => 'K',   'email' => 'bala@x.test', 'mobile' => '9000000002', 'broker_investor' => 'Broker',   'ref_code' => 'R901'],
                ];
                foreach ($ids as $id) {
                    if (isset($roster[$id])) $this->userCache[$id] = $roster[$id];
                }
            }
            protected function loadUser(int $id): ?array { $this->primeUsers([$id]); return $this->userCache[$id] ?? null; }
            protected function primeProjects(array $ids): void { $this->projectNames[1] = 'Hybrid Farming'; }
        };
    }

    /** A pending structure as buildPendingPurchaseForSale() returns it. */
    private static function pending(array $o = []): array
    {
        return $o + [
            'plan'               => 'part',
            'project_id'         => 1,
            'sold_units'         => 2,
            'amount_billed'      => 220000.0,
            'total_paid_so_far'  => 21000.0,
            'balance'            => 199000.0,
            'first_payment_date' => '2026-09-01 10:00:00',
            'due_within_days'    => 30,
            'next_instalment'    => null,
            'is_tds_residual'    => false,
            'tds_amount_due'     => 0.0,
        ];
    }

    // ── Derivation per plan ──────────────────────────────────────────────

    public function testPartPayOwesTheWholeBalanceAtTheEndOfItsWindow(): void
    {
        $svc  = $this->service(['900|S1' => self::pending()]);
        $slot = $svc->slotFor(900, 'S1', $this->today);

        $this->assertSame(199000.0, $slot['amount_due']);
        $this->assertSame('2026-10-01', $slot['due_date'], 'first payment + 30 days');
        $this->assertSame('30-day window', $slot['sequence_label']);
        $this->assertSame(20, $slot['days_until_due']);
        $this->assertSame('upcoming', $slot['status']);
    }

    /**
     * THE bug: Full Payment has a 7-day window and a 1%/day penalty, and the
     * old company-side code had no branch for it — so the tightest plan of
     * all was never reminded. The slot comes straight from the member's
     * window now.
     */
    public function testFullPaymentIsDueSevenDaysAfterTheFirstPayment(): void
    {
        $svc  = $this->service(['900|S1' => self::pending(['plan' => 'full', 'due_within_days' => 7])]);
        $slot = $svc->slotFor(900, 'S1', $this->today);

        $this->assertNotNull($slot, 'a Full Payment balance must produce a slot');
        $this->assertSame('2026-09-08', $slot['due_date']);
        $this->assertSame('7-day window', $slot['sequence_label']);
        $this->assertSame('overdue', $slot['status'], 'three days past on 11 Sep');
        $this->assertSame(-3, $slot['days_until_due']);
        $this->assertSame('Full Payment', $slot['plan_label']);
    }

    public function testScheduledPlansUseTheNextUnpaidInstalment(): void
    {
        $svc = $this->service(['900|S1' => self::pending([
            'plan'            => '90day',
            'balance'         => 89500.0,
            'next_instalment' => ['label' => 'Day 45 Instalment', 'due_date' => '2026-10-16', 'amount' => 44750.0, 'status' => 'due'],
        ])]);
        $slot = $svc->slotFor(900, 'S1', $this->today);

        $this->assertSame('Day 45 Instalment', $slot['sequence_label']);
        $this->assertSame(44750.0, $slot['amount_due']);
        $this->assertSame('2026-10-16', $slot['due_date']);
    }

    /**
     * The other half of the bug: an admin grants a bespoke schedule to a
     * member who cannot meet the plan's dates. The old code reminded them on
     * the ORIGINAL dates — the ones the admin had just replaced.
     */
    public function testAnAdminGrantedScheduleDrivesTheSlotNotThePlan(): void
    {
        $svc = $this->service(['900|S1' => self::pending([
            'plan'            => 'delayed',
            'due_within_days' => 30,                       // the plan's window — must be ignored
            'next_instalment' => ['label' => 'Instalment 2 of 6', 'due_date' => '2026-11-30', 'amount' => 33000.0, 'status' => 'due'],
        ])]);
        $slot = $svc->slotFor(900, 'S1', $this->today);

        $this->assertSame('2026-11-30', $slot['due_date'], 'the admin\'s date, not first payment + 30');
        $this->assertSame(33000.0, $slot['amount_due']);
        $this->assertTrue($slot['is_admin_schedule']);
        $this->assertSame('Delayed Payment', $slot['plan_label']);
    }

    public function testATdsResidualIsItsOwnKindOfSlot(): void
    {
        $svc = $this->service(['900|S1' => self::pending([
            'balance'         => 2200.0,
            'is_tds_residual' => true,
            'tds_amount_due'  => 2200.0,
        ])]);
        $slot = $svc->slotFor(900, 'S1', $this->today);

        $this->assertTrue($slot['is_tds_residual']);
        $this->assertStringContainsString('TDS', $slot['sequence_label']);
        $this->assertSame(2200.0, $slot['amount_due']);
    }

    // ── Guards ───────────────────────────────────────────────────────────

    public function testNothingOwedMeansNoSlot(): void
    {
        $svc = $this->service([
            '900|PAID' => self::pending(['balance' => 0.0]),
            '900|GONE' => null,
        ]);

        $this->assertNull($svc->slotFor(900, 'PAID', $this->today));
        $this->assertNull($svc->slotFor(900, 'GONE', $this->today));
    }

    /** An instalment can never ask for more than is actually left. */
    public function testAScheduledAmountIsCappedAtTheBalance(): void
    {
        $svc = $this->service(['900|S1' => self::pending([
            'plan'            => 'emi',
            'balance'         => 5000.0,
            'next_instalment' => ['label' => 'Instalment 12 of 12', 'due_date' => '2026-12-01', 'amount' => 8000.0],
        ])]);

        $this->assertSame(5000.0, $svc->slotFor(900, 'S1', $this->today)['amount_due']);
    }

    // ── Status ───────────────────────────────────────────────────────────

    public function testStatusFollowsTheCalendar(): void
    {
        $mk = fn (string $due) => $this->service(['900|S1' => self::pending([
            'plan' => 'emi', 'next_instalment' => ['label' => 'x', 'due_date' => $due, 'amount' => 100.0],
        ])])->slotFor(900, 'S1', $this->today)['status'];

        $this->assertSame('overdue',   $mk('2026-09-10'));
        $this->assertSame('due_today', $mk('2026-09-11'));
        $this->assertSame('upcoming',  $mk('2026-09-12'));
    }

    // ── Filters ──────────────────────────────────────────────────────────

    private function twoMembers(): UpcomingPaymentService
    {
        return $this->service(
            [
                '900|INV' => self::pending(['plan' => 'part', 'balance' => 1000.0, 'first_payment_date' => date('Y-m-d', strtotime('today -10 days'))]),   // upcoming
                '901|BRK' => self::pending(['plan' => 'full', 'balance' => 2000.0, 'first_payment_date' => date('Y-m-d', strtotime('today -41 days')), 'due_within_days' => 7]), // overdue
            ],
            [
                ['id_user' => 900, 'sale_id' => 'INV', 'project_id' => 1, 'balance' => 1000.0, 'latest_id' => 1],
                ['id_user' => 901, 'sale_id' => 'BRK', 'project_id' => 2, 'balance' => 2000.0, 'latest_id' => 2],
            ]
        );
    }

    public function testOverdueIsAlwaysIncludedEvenOutsideTheWindow(): void
    {
        // A one-day window: the 1 Oct slot is beyond it, the overdue one is not "beyond" anything.
        $slots = $this->twoMembers()->slots(['days' => 1]);

        $this->assertSame(['BRK'], array_column($slots, 'sale_id'));
    }

    public function testTheWindowAdmitsUpcomingSlots(): void
    {
        $slots = $this->twoMembers()->slots(['days' => 60]);

        $this->assertSame(['BRK', 'INV'], array_column($slots, 'sale_id'), 'most urgent first');
    }

    public function testFiltersByMemberType(): void
    {
        $this->assertSame(['INV'], array_column($this->twoMembers()->slots(['days' => 60, 'type' => 'investor']), 'sale_id'));
        $this->assertSame(['BRK'], array_column($this->twoMembers()->slots(['days' => 60, 'type' => 'Brokers']), 'sale_id'));
    }

    public function testFiltersByPlanStatusProjectAndUser(): void
    {
        $svc = $this->twoMembers();

        $this->assertSame(['BRK'], array_column($svc->slots(['days' => 60, 'plan' => 'full']), 'sale_id'));
        $this->assertSame(['BRK'], array_column($svc->slots(['days' => 60, 'status' => 'overdue']), 'sale_id'));
        $this->assertSame(['INV'], array_column($svc->slots(['days' => 60, 'project_id' => 1]), 'sale_id'));
        $this->assertSame(['INV'], array_column($svc->slots(['days' => 60, 'user_id' => 900]), 'sale_id'));
    }

    public function testAMembersOwnSlotsIgnoreTheWindow(): void
    {
        $this->assertCount(1, $this->twoMembers()->slotsForUser(900));
    }

    // ── Summary ──────────────────────────────────────────────────────────

    public function testSummaryCountsMembersStatusesAndPlans(): void
    {
        $s = $this->twoMembers()->summary($this->twoMembers()->slots(['days' => 60]));

        $this->assertSame(2, $s['count']);
        $this->assertSame(2, $s['members']);
        $this->assertSame(3000.0, $s['amount_due']);
        $this->assertSame(1, $s['by_status']['overdue']);
        $this->assertSame(1, $s['by_status']['upcoming']);
        $this->assertSame(0, $s['by_status']['due_today']);
        $this->assertSame(2000.0, $s['by_plan']['full']['amount_due']);
    }

    // ── One source of truth ──────────────────────────────────────────────

    /**
     * The admin grid and the reminder cron both read getUpcomingInstalments.
     * It must delegate here, not carry its own schedule again.
     */
    public function testTheLegacyEntryPointDelegatesToTheService(): void
    {
        $r     = (new ReflectionClass(PaymentModel::class))->getMethod('getUpcomingInstalments');
        $lines = file($r->getFileName());
        $src   = implode('', array_slice($lines, $r->getStartLine() - 1, $r->getEndLine() - $r->getStartLine() + 1));

        $this->assertStringContainsString('UpcomingPaymentService', $src);
        $this->assertStringNotContainsString(
            "strtotime('+' . \$nextInstNum . ' months'",
            $src,
            'the hardcoded schedule must not come back'
        );
    }

    /** Every key the grid and cron read is still on the slot. */
    public function testTheSlotKeepsEveryKeyTheOldConsumersRead(): void
    {
        $slot = $this->service(['900|S1' => self::pending()])->slotFor(900, 'S1', $this->today);

        foreach (['user_id', 'user_name', 'user_email', 'user_mobile', 'sale_id', 'project_id', 'plan',
                  'plan_label', 'sold_units', 'amount_due', 'due_date', 'days_until_due', 'balance',
                  'sequence_label', 'is_tds_residual'] as $k) {
            $this->assertArrayHasKey($k, $slot, "consumers read '{$k}'");
        }
    }

    /** The API's member view strips what the member already knows about themselves. */
    public function testTheApiRoutesExist(): void
    {
        $routes = file_get_contents(APPPATH . 'Config/Routes.php');

        $this->assertMatchesRegularExpression("/'payments\/upcoming',\s*'PaymentController::upcoming',\s*\['filter' => 'apiauth'\]/", $routes);
        $this->assertMatchesRegularExpression("/'payments\/upcoming\/all',\s*'PaymentController::upcomingAll',\s*\['filter' => 'api_guard'\]/", $routes,
            'the company-wide feed must sit behind the server-to-server key, never a member token');
    }
}
