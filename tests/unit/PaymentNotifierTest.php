<?php

namespace Tests\Unit;

use App\Models\NotificationModel;
use App\Services\PaymentNotifier;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * Who is told what, when a payment changes state.
 *
 * Runs against a capturing fake of NotificationModel and a fixed staff
 * roster, so it needs no database and tests the DECISIONS — audience, dedup
 * key, wording — rather than the insert.
 */
final class PaymentNotifierTest extends CIUnitTestCase
{
    private CapturingNotifications $sent;
    private PaymentNotifier $notifier;

    /** A fixed roster: admin 1, AccountsA 5 and 55, AccountsB 6. */
    private const STAFF = [
        PaymentNotifier::ROLE_ADMIN      => [1],
        PaymentNotifier::ROLE_ACCOUNTS_A => [5, 55],
        PaymentNotifier::ROLE_ACCOUNTS_B => [6],
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->sent     = new CapturingNotifications();
        $this->notifier = new class($this->sent, self::STAFF) extends PaymentNotifier {
            public function __construct(NotificationModel $m, private array $roster)
            {
                parent::__construct($m);
            }

            public function staff(array $roleIds): array
            {
                $ids = [];
                foreach ($roleIds as $r) {
                    $ids = array_merge($ids, $this->roster[$r] ?? []);
                }

                return array_values(array_unique($ids));
            }
        };
    }

    private static function payment(array $overrides = []): array
    {
        return $overrides + [
            'id'             => 42,
            'id_user'        => 900,
            'sale_id'        => 'GSIPL-A00042',
            'project_id'     => 1,
            'amount_paid'    => 21000,
            'balance'        => 89000,
            'sold_units'     => 1,
            'payment_method' => 'UPI',
        ];
    }

    // ── submitted ────────────────────────────────────────────────────────

    public function testASubmittedPaymentReachesStageAStaffAndTheBuyer(): void
    {
        $this->notifier->submitted(self::payment());

        // Stage A queue: Admin + AccountsA. NOT AccountsB — it is not theirs yet.
        $this->assertSame([1, 5, 55, 900], $this->sent->recipients());
        $this->assertNotContains(6, $this->sent->recipients());
    }

    public function testTheBuyerAndStaffGetDifferentMessagesForTheSameEvent(): void
    {
        $this->notifier->submitted(self::payment());

        $staff = $this->sent->to(5);
        $buyer = $this->sent->to(900);

        $this->assertStringContainsString('verify', strtolower($staff['title']), 'staff are asked to act');
        $this->assertStringContainsString('received', strtolower($buyer['title']), 'the buyer is reassured');
        $this->assertStringContainsString('₹21,000', $buyer['body'], 'the amount, in Indian grouping');
        $this->assertStringContainsString('UPI', $buyer['body']);
        $this->assertSame('payments/received', self::path($staff['link']), 'staff land on their queue');
        $this->assertSame('properties/purchasehistory', self::path($buyer['link']), 'the buyer lands on THEIR Purchase History, not the admin list');
    }

    /**
     * The gateway confirms one payment from up to three code paths: browser
     * callback, webhook, and reconciliation cron. Same payment id → same
     * key → the second and third are no-ops at the unique index.
     */
    public function testTheThreeGatewayPathsShareOneDedupKey(): void
    {
        $p = self::payment(['payment_method' => 'Payment Gateway']);

        $this->notifier->submitted($p);   // callback
        $first = array_column($this->sent->all, 'dedup', 'user');

        $this->sent->all = [];
        $this->notifier->submitted($p);   // webhook
        $second = array_column($this->sent->all, 'dedup', 'user');

        $this->sent->all = [];
        $this->notifier->submitted($p);   // cron reconcile
        $third = array_column($this->sent->all, 'dedup', 'user');

        $this->assertSame($first, $second, 'the webhook must produce the SAME (user, key) pairs as the callback');
        $this->assertSame($first, $third, 'and so must the reconciliation cron');
        $this->assertNotNull($first[900] ?? null, 'the buyer row must carry a key, or nothing collapses');
        $this->assertSame('payment-submitted-42', $first[900]);
    }

    // ── detailsVerified ──────────────────────────────────────────────────

    public function testDetailsVerifiedMovesTheStaffAudienceToStageB(): void
    {
        $this->notifier->detailsVerified(self::payment(), 5);

        $this->assertSame([1, 6, 900], $this->sent->recipients());
        $this->assertNotContains(55, $this->sent->recipients(), 'Stage A is done with it');
        $this->assertSame('payments/bankconfirm', self::path($this->sent->to(6)['link']));
    }

    // ── verified ─────────────────────────────────────────────────────────

    public function testFinalApprovalTellsOnlyTheBuyer(): void
    {
        $this->notifier->verified(self::payment(['sold_units' => 3]), 6);

        $this->assertSame([900], $this->sent->recipients());
        $n = $this->sent->to(900);
        $this->assertSame('success', $n['payload']['severity']);
        $this->assertSame('properties/purchasehistory', self::path($n['link']));
        $this->assertSame('payment-42', parse_url($n['link'], PHP_URL_FRAGMENT));
        $this->assertStringContainsString('3 units', $n['body']);
    }

    /** Rows approved before this class existed must not be re-notified. */
    public function testVerifiedKeepsTheHistoricalDedupKey(): void
    {
        $this->notifier->verified(self::payment(), 6);

        $this->assertSame('payment-verified-42', $this->sent->to(900)['dedup']);
    }

    // ── rejected ─────────────────────────────────────────────────────────

    public function testARejectionCarriesTheReasonAndAWayForward(): void
    {
        $this->notifier->rejected(self::payment(), 'UTR does not match the bank statement', 5);

        $this->assertSame([900], $this->sent->recipients());
        $n = $this->sent->to(900);
        $this->assertSame('danger', $n['payload']['severity']);
        $this->assertStringContainsString('UTR does not match the bank statement', $n['body']);
        $this->assertStringContainsString('re-upload', $n['body'], 'the member is told what to do next');
    }

    public function testARejectionWithNoReasonStillReadsCleanly(): void
    {
        $this->notifier->rejected(self::payment(), '   ', 5);

        $this->assertStringNotContainsString('Reason:', $this->sent->to(900)['body']);
    }

    // ── amountCorrected ──────────────────────────────────────────────────

    public function testACorrectionNamesBothFiguresAndWarnsOfReverification(): void
    {
        $this->notifier->amountCorrected(self::payment(), 21000.0, 20500.0, 'bank charges deducted', 6);

        $n = $this->sent->to(900);
        $this->assertSame('warning', $n['payload']['severity']);
        $this->assertStringContainsString('₹21,000', $n['body']);
        $this->assertStringContainsString('₹20,500', $n['body']);
        $this->assertStringContainsString('bank charges deducted', $n['body']);
        $this->assertStringContainsString('verified again', $n['body']);
    }

    /** A second correction on the same row is news; it must not be deduped away. */
    public function testEachCorrectionIsItsOwnNotification(): void
    {
        $this->notifier->amountCorrected(self::payment(), 21000.0, 20500.0, '', 6);
        $this->notifier->amountCorrected(self::payment(), 20500.0, 20000.0, '', 6);

        $keys = array_column($this->sent->all, 'dedup');
        $this->assertCount(2, array_unique($keys));
    }

    // ── topupReceived ────────────────────────────────────────────────────

    public function testAnInstalmentReachesStageAStaffAndTheBuyerWithTheRemainingBalance(): void
    {
        $this->notifier->topupReceived(self::payment(['amount_paid' => 50000, 'balance' => 39000]));

        $this->assertSame([1, 5, 55, 900], $this->sent->recipients());
        $this->assertStringContainsString('₹39,000', $this->sent->to(900)['body']);
        $this->assertStringContainsString('instalment', strtolower($this->sent->to(5)['title']));
    }

    // ── reuploaded ───────────────────────────────────────────────────────

    public function testAReuploadTellsStageAStaffOnly(): void
    {
        $this->notifier->reuploaded(self::payment());

        $this->assertSame([1, 5, 55], $this->sent->recipients(), 'the member did it; they do not need telling');
    }

    // ── never in the way ─────────────────────────────────────────────────

    /**
     * A notification is a side effect of money that is already recorded. If
     * the insert blows up, the payment must still succeed.
     */
    // ── manual reminder ──────────────────────────────────────────────────

    private static function slot(array $o = []): array
    {
        return $o + [
            'user_id' => 900, 'user_name' => 'Asha Rao', 'user_email' => '', 'sale_id' => 'S1',
            'project_id' => 1, 'project_name' => 'Hybrid', 'amount_due' => 21000.0,
            'due_date' => date('Y-m-d', strtotime('+5 days')), 'days_until_due' => 5,
            'sequence_label' => '30-day window', 'pay_now_url' => 'http://x/pay',
        ];
    }

    public function testAReminderReportsBothChannelsSeparately(): void
    {
        // No email on file → the in-app notice goes, the email honestly does not.
        $r = $this->notifier->reminder(self::slot(), 1);

        $this->assertSame(['notified' => true, 'emailed' => false, 'email' => ''], $r);
        $this->assertSame([900], $this->sent->recipients());
        $this->assertSame('payment_reminder', $this->sent->to(900)['payload']['kind']);
    }

    public function testAReminderNamesTheSlotAmountAndDate(): void
    {
        $this->notifier->reminder(self::slot(), 1);
        $n = $this->sent->to(900);

        $this->assertStringContainsString('₹21,000', $n['body']);
        $this->assertStringContainsString('in 5 days', $n['body']);
        $this->assertSame('http://x/pay', $n['link'], 'the link must go straight to Pay Now');
    }

    public function testAnOverdueReminderSaysSoAndIsMarkedDanger(): void
    {
        $this->notifier->reminder(self::slot(['days_until_due' => -3, 'due_date' => date('Y-m-d', strtotime('-3 days'))]), 1);
        $n = $this->sent->to(900);

        $this->assertStringContainsString('overdue', strtolower($n['title']));
        $this->assertStringContainsString('3 days overdue', $n['body']);
        $this->assertSame('danger', $n['payload']['severity']);
    }

    /** One reminder per slot per day, whatever the button is clicked. */
    public function testRemindersAreDedupedPerSlotPerDay(): void
    {
        $this->notifier->reminder(self::slot(), 1);
        $this->notifier->reminder(self::slot(), 1);

        $keys = array_column($this->sent->all, 'dedup');
        $this->assertCount(2, $keys);
        $this->assertSame($keys[0], $keys[1], 'same key → the unique index collapses the second');
        $this->assertStringContainsString(date('Y-m-d'), $keys[0], 'tomorrow is a new key');
    }

    public function testAFailingInsertNeverEscapes(): void
    {
        $this->sent->explode = true;

        $this->notifier->submitted(self::payment());
        $this->notifier->verified(self::payment(), 1);
        $this->notifier->rejected(self::payment(), 'x', 1);

        $this->addToAssertionCount(1);   // reaching here IS the assertion
    }

    private static function path(?string $url): string
    {
        return trim((string) parse_url((string) $url, PHP_URL_PATH), '/');
    }
}

/**
 * Records every notification instead of inserting it.
 */
final class CapturingNotifications extends NotificationModel
{
    /** @var list<array{user:int,payload:array,dedup:?string,title:string,body:string,link:?string}> */
    public array $all = [];

    public bool $explode = false;

    public function __construct()
    {
        // Skip Model::__construct — no DB connection wanted.
    }

    public function notifyOnce(int $userId, array $payload, ?string $dedupKey = null)
    {
        if ($this->explode) {
            throw new \RuntimeException('simulated DB failure');
        }
        $this->all[] = [
            'user'    => $userId,
            'payload' => $payload,
            'dedup'   => $dedupKey,
            'title'   => (string) ($payload['title'] ?? ''),
            'body'    => (string) ($payload['body'] ?? ''),
            'link'    => $payload['link'] ?? null,
        ];

        return count($this->all);
    }

    public function fanOutToUsers(array $userIds, array $payload, ?callable $dedupKeyFor = null): int
    {
        $n = 0;
        foreach (array_unique($userIds) as $uid) {
            $this->notifyOnce((int) $uid, $payload, $dedupKeyFor ? $dedupKeyFor((int) $uid) : null);
            $n++;
        }

        return $n;
    }

    /** Distinct recipient ids, sorted. */
    public function recipients(): array
    {
        $ids = array_values(array_unique(array_column($this->all, 'user')));
        sort($ids);

        return $ids;
    }

    /** The notification sent to one user (the first, if several). */
    public function to(int $userId): array
    {
        foreach ($this->all as $n) {
            if ($n['user'] === $userId) {
                return $n;
            }
        }
        throw new \RuntimeException("nothing was sent to user {$userId}");
    }
}
