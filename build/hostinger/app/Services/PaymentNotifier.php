<?php namespace App\Services;

use App\Models\NotificationModel;
use App\Services\EmailService;

/**
 * Tells the right people, in real time, when a payment changes state.
 *
 * ── WHY THIS EXISTS ──────────────────────────────────────────────────────────
 * The notification system already had everything but the events. There is a
 * `notifications` table, an SSE stream (`notifications/stream`) that the topbar
 * listens to, and a badge — yet the payment flow raised exactly ONE
 * notification in its whole lifecycle (final approval → buyer), and admins
 * received nothing at all: NotificationModel::resolveTargets() strips admin
 * ids from every broadcast on purpose, because those broadcasts are the
 * admin's own campaigns. So a member paid and nobody on staff was told; staff
 * rejected a payment and the member found out by checking, or not.
 *
 * This is the missing half: one method per lifecycle transition, each one
 * deciding WHO hears about it. Every controller path that moves a payment
 * calls the matching method, and the existing stream does the rest — no new
 * transport, no daemon, nothing the shared host cannot run.
 *
 * ── WHO IS TOLD ──────────────────────────────────────────────────────────────
 * The two-stage verification decides the staff audience. A new row waits for
 * Stage A (details), so Admin + AccountsA hear about it; once details are
 * verified it waits for Stage B (bank receipt), so Admin + AccountsB hear
 * about that. The buyer hears about every decision made on their money.
 *
 * ── IDEMPOTENT BY DESIGN ─────────────────────────────────────────────────────
 * Every notification carries a dedup key built from the payment id and the
 * event. The gateway confirms a payment from the browser callback AND the
 * webhook AND, if both are missed, the reconciliation cron — three code paths
 * for one event. The key means the member and staff still see it once.
 *
 * ── NEVER IN THE WAY ─────────────────────────────────────────────────────────
 * Notifying is a side effect of a money movement that has already been
 * recorded. It must not be able to fail that movement, so every method
 * swallows and logs rather than throws.
 */
class PaymentNotifier
{
    public const ROLE_ADMIN      = 1;
    public const ROLE_ACCOUNTS_A = 5;   // Stage A — verifies payment details
    public const ROLE_ACCOUNTS_B = 6;   // Stage B — confirms bank receipt, final approve

    /** Notification kinds, so the feed and the tests can tell events apart. */
    public const KIND_SUBMITTED        = 'payment_submitted';
    public const KIND_DETAILS_VERIFIED = 'payment_details_verified';
    public const KIND_VERIFIED         = 'payment_verified';
    public const KIND_REJECTED         = 'payment_rejected';
    public const KIND_AMOUNT_CORRECTED = 'payment_amount_corrected';
    public const KIND_TOPUP            = 'payment_topup';
    public const KIND_REUPLOADED       = 'payment_reuploaded';
    public const KIND_REOPENED         = 'payment_reopened';

    private NotificationModel $notifications;

    /** @var array<int, list<int>> role id → user ids, resolved once per request */
    private array $staffByRole = [];

    public function __construct(?NotificationModel $notifications = null)
    {
        $this->notifications = $notifications ?? new NotificationModel();
    }

    // ── Lifecycle events ─────────────────────────────────────────────────

    /**
     * A member has recorded a payment and it is waiting for Stage A.
     *
     * Reached from every path that produces a 'New' row: a bank/UPI/credit-
     * note purchase, a gateway purchase confirmed by callback, webhook or
     * reconciliation. All share one dedup key, so the three gateway paths
     * cannot produce three notices.
     *
     * @param array $payment the payments row (needs id, id_user, sale_id, amount_paid)
     */
    public function submitted(array $payment): void
    {
        $this->guard(function () use ($payment) {
            $id     = (int) ($payment['id'] ?? 0);
            $buyer  = (int) ($payment['id_user'] ?? 0);
            $sale   = (string) ($payment['sale_id'] ?? '');
            $amount = $this->inr((float) ($payment['amount_paid'] ?? 0));
            $method = $this->methodLabel((string) ($payment['payment_method'] ?? ''));
            $who    = $this->buyerName($buyer);

            // Staff: it is in their queue now.
            $this->notifications->fanOutToUsers(
                $this->staff([self::ROLE_ADMIN, self::ROLE_ACCOUNTS_A]),
                [
                    'project_id' => (int) ($payment['project_id'] ?? 0),
                    'title'      => 'New payment to verify — ' . $sale,
                    'body'       => $who . ' paid ' . $amount . ' via ' . $method
                                  . '. Awaiting details verification (Stage A).',
                    'kind'       => self::KIND_SUBMITTED,
                    'severity'   => 'info',
                    'link'       => site_url('payments/received'),
                    'created_by' => $buyer,
                ],
                static fn (int $uid) => 'payment-submitted-' . $id . '-staff'
            );

            // Buyer: confirmation that it landed, and what happens next.
            $this->notifications->notifyOnce($buyer, [
                'project_id' => (int) ($payment['project_id'] ?? 0),
                'title'      => 'Payment received — ' . $sale,
                'body'       => 'We have recorded your payment of ' . $amount . ' via ' . $method
                              . '. Our accounts team will verify it shortly; you will be notified here.',
                'kind'       => self::KIND_SUBMITTED,
                'severity'   => 'success',
                'link'       => NotificationLinkResolver::memberPayment($id),
                'created_by' => 0,
            ], 'payment-submitted-' . $id);
        }, 'submitted', $payment);
    }

    /** Money recorded for a plot another sale has taken since: staff must refund or reassign. */
    public function plotConflict(array $payment): void
    {
        $this->guard(function () use ($payment) {
            $id = (int) ($payment['id'] ?? 0);
            $this->notifications->fanOutToUsers(
                $this->staff([self::ROLE_ADMIN, self::ROLE_ACCOUNTS_A, self::ROLE_ACCOUNTS_B]),
                [
                    'project_id' => (int) ($payment['project_id'] ?? 0),
                    'title'      => 'Plot conflict — ' . ($payment['sale_id'] ?? ''),
                    'body'       => $this->buyerName((int) ($payment['id_user'] ?? 0)) . ' paid '
                                  . $this->inr((float) ($payment['amount_paid'] ?? 0))
                                  . ' but the plot belongs to another sale now. Refund or reassign.',
                    'kind'       => 'payment_plot_conflict',
                    'severity'   => 'warning',
                    'link'       => site_url('payments/received'),
                    'created_by' => 0,
                ],
                static fn (int $uid) => 'payment-plot-conflict-' . $id
            );
        }, 'plotConflict', $payment);
    }

    /**
     * Stage A passed: details verified, now waiting for the bank receipt.
     */
    public function detailsVerified(array $payment, int $byUserId): void
    {
        $this->guard(function () use ($payment, $byUserId) {
            $id    = (int) ($payment['id'] ?? 0);
            $buyer = (int) ($payment['id_user'] ?? 0);
            $sale  = (string) ($payment['sale_id'] ?? '');

            // Stage B's queue.
            $this->notifications->fanOutToUsers(
                $this->staff([self::ROLE_ADMIN, self::ROLE_ACCOUNTS_B]),
                [
                    'project_id' => (int) ($payment['project_id'] ?? 0),
                    'title'      => 'Payment awaiting bank confirmation — ' . $sale,
                    'body'       => $this->buyerName($buyer) . "'s payment of "
                                  . $this->inr((float) ($payment['amount_paid'] ?? 0))
                                  . ' has passed details verification and needs bank receipt confirmation (Stage B).',
                    'kind'       => self::KIND_DETAILS_VERIFIED,
                    'severity'   => 'info',
                    'link'       => site_url('payments/bankconfirm'),
                    'created_by' => $byUserId,
                ],
                static fn (int $uid) => 'payment-details-verified-' . $id . '-staff'
            );

            $this->notifications->notifyOnce($buyer, [
                'project_id' => (int) ($payment['project_id'] ?? 0),
                'title'      => 'Payment details verified — ' . $sale,
                'body'       => 'Your payment details have been checked. Final confirmation against the bank receipt is in progress.',
                'kind'       => self::KIND_DETAILS_VERIFIED,
                'severity'   => 'info',
                'link'       => NotificationLinkResolver::memberPayment($id),
                'created_by' => $byUserId,
            ], 'payment-details-verified-' . $id);
        }, 'detailsVerified', $payment);
    }

    /**
     * Final approval. Units are booked, commission flows.
     *
     * Keeps the dedup key the old inline call used ('payment-verified-{id}'),
     * so rows approved before this class existed are not re-notified.
     */
    public function verified(array $payment, int $byUserId): void
    {
        $this->guard(function () use ($payment, $byUserId) {
            $id    = (int) ($payment['id'] ?? 0);
            $buyer = (int) ($payment['id_user'] ?? 0);
            $sale  = (string) ($payment['sale_id'] ?? '');
            $units = (int) ($payment['sold_units'] ?? 0);

            $this->notifications->notifyOnce($buyer, [
                'project_id' => (int) ($payment['project_id'] ?? 0),
                'title'      => 'Payment verified — ' . $sale,
                'body'       => 'Your payment of ' . $this->inr((float) ($payment['amount_paid'] ?? 0))
                              . ' has been verified'
                              . ($units > 0 ? ' and ' . $units . ' unit' . ($units === 1 ? '' : 's') . ' are now booked in your name' : '')
                              . '.'
                              // Only the member's first verified payment activates the account.
                              . (self::isFirstVerifiedPayment($buyer, $id) ? ' Your account is active.' : ''),
                'kind'       => self::KIND_VERIFIED,
                'severity'   => 'success',
                'link'       => NotificationLinkResolver::memberPayment($id),
                'created_by' => $byUserId,
            ], 'payment-verified-' . $id);
        }, 'verified', $payment);
    }

    /**
     * Rejected. The member needs the reason to be able to act.
     */
    public function rejected(array $payment, string $reason, int $byUserId): void
    {
        $this->guard(function () use ($payment, $reason, $byUserId) {
            $id     = (int) ($payment['id'] ?? 0);
            $buyer  = (int) ($payment['id_user'] ?? 0);
            $sale   = (string) ($payment['sale_id'] ?? '');
            $reason = trim($reason);

            $this->notifications->notifyOnce($buyer, [
                'project_id' => (int) ($payment['project_id'] ?? 0),
                'title'      => 'Payment rejected — ' . $sale,
                'body'       => 'Your payment of ' . $this->inr((float) ($payment['amount_paid'] ?? 0))
                              . ' could not be verified.'
                              . ($reason !== '' ? ' Reason: ' . $reason : '')
                              . ' You can re-upload the correct receipt from your payment history.',
                'kind'       => self::KIND_REJECTED,
                'severity'   => 'danger',
                'link'       => NotificationLinkResolver::memberPayment($id),
                'created_by' => $byUserId,
                // A payment can be rejected, reopened and rejected again; every
                // rejection is news. The minute bucket still collapses a double click.
            ], 'payment-rejected-' . $id . '-' . (int) floor(time() / 60));
        }, 'rejected', $payment);
    }

    /**
     * An administrator recovered a rejected payment and put it back in a
     * verification queue. The member should know it is being reviewed again.
     */
    public function reopened(array $payment, string $queue, int $byUserId): void
    {
        $this->guard(function () use ($payment, $queue, $byUserId) {
            $id    = (int) ($payment['id'] ?? 0);
            $buyer = (int) ($payment['id_user'] ?? 0);
            $sale  = (string) ($payment['sale_id'] ?? '');

            $this->notifications->notifyOnce($buyer, [
                'project_id' => (int) ($payment['project_id'] ?? 0),
                'title'      => 'Payment under review again — ' . $sale,
                'body'       => 'Your payment of ' . $this->inr((float) ($payment['amount_paid'] ?? 0))
                              . ' has been reopened and sent back for verification. No action is needed from you.',
                'kind'       => self::KIND_REOPENED,
                'severity'   => 'info',
                'link'       => NotificationLinkResolver::memberPayment($id),
                'created_by' => $byUserId,
            ], 'payment-reopened-' . $id . '-' . (int) floor(time() / 60));

            $isStageB = $queue === 'AVerified';
            $this->notifications->fanOutToUsers(
                $this->staff([self::ROLE_ADMIN, $isStageB ? self::ROLE_ACCOUNTS_B : self::ROLE_ACCOUNTS_A]),
                [
                    'project_id' => (int) ($payment['project_id'] ?? 0),
                    'title'      => 'Payment reopened — ' . $sale,
                    'body'       => $this->buyerName($buyer) . "'s payment of "
                                  . $this->inr((float) ($payment['amount_paid'] ?? 0))
                                  . ' is back in the ' . ($isStageB ? 'bank confirmation (Stage B)' : 'details verification (Stage A)') . ' queue.',
                    'kind'       => self::KIND_REOPENED,
                    'severity'   => 'info',
                    'link'       => site_url($isStageB ? 'payments/bankconfirm' : 'payments/received'),
                    'created_by' => $byUserId,
                ],
                static fn (int $uid) => 'payment-reopened-' . $id . '-' . (int) floor(time() / 60) . '-staff'
            );
        }, 'reopened', $payment);
    }

    /**
     * Staff changed the figure to what actually arrived. Both stages re-run,
     * so the member should know the amount on record changed and why.
     */
    public function amountCorrected(array $payment, float $old, float $new, string $reason, int $byUserId): void
    {
        $this->guard(function () use ($payment, $old, $new, $reason, $byUserId) {
            $id    = (int) ($payment['id'] ?? 0);
            $buyer = (int) ($payment['id_user'] ?? 0);
            $sale  = (string) ($payment['sale_id'] ?? '');

            $this->notifications->notifyOnce($buyer, [
                'project_id' => (int) ($payment['project_id'] ?? 0),
                'title'      => 'Payment amount corrected — ' . $sale,
                'body'       => 'The amount recorded for this payment was changed from ' . $this->inr($old)
                              . ' to ' . $this->inr($new) . ' to match what was received.'
                              . (trim($reason) !== '' ? ' Reason: ' . trim($reason) : '')
                              . ' It will be verified again.',
                'kind'       => self::KIND_AMOUNT_CORRECTED,
                'severity'   => 'warning',
                'link'       => NotificationLinkResolver::memberPayment($id),
                'created_by' => $byUserId,
                // Same payment can be corrected more than once; each is news.
            ], 'payment-corrected-' . $id . '-' . (int) round($new));
        }, 'amountCorrected', $payment);
    }

    /**
     * An instalment against an existing sale. Staff need to verify it; the
     * buyer gets the same confirmation a first payment does.
     */
    public function topupReceived(array $payment): void
    {
        $this->guard(function () use ($payment) {
            $id     = (int) ($payment['id'] ?? 0);
            $buyer  = (int) ($payment['id_user'] ?? 0);
            $sale   = (string) ($payment['sale_id'] ?? '');
            $amount = $this->inr((float) ($payment['amount_paid'] ?? 0));
            $method = $this->methodLabel((string) ($payment['payment_method'] ?? ''));

            $this->notifications->fanOutToUsers(
                $this->staff([self::ROLE_ADMIN, self::ROLE_ACCOUNTS_A]),
                [
                    'project_id' => (int) ($payment['project_id'] ?? 0),
                    'title'      => 'Instalment to verify — ' . $sale,
                    'body'       => $this->buyerName($buyer) . ' paid an instalment of ' . $amount
                                  . ' via ' . $method . '. Awaiting verification.',
                    'kind'       => self::KIND_TOPUP,
                    'severity'   => 'info',
                    'link'       => site_url('payments/received'),
                    'created_by' => $buyer,
                ],
                static fn (int $uid) => 'payment-topup-' . $id . '-staff'
            );

            $this->notifications->notifyOnce($buyer, [
                'project_id' => (int) ($payment['project_id'] ?? 0),
                'title'      => 'Instalment received — ' . $sale,
                'body'       => 'We have recorded your instalment of ' . $amount . ' via ' . $method
                              . '. Remaining balance: ' . $this->inr((float) ($payment['balance'] ?? 0))
                              . '. It will be verified shortly.',
                'kind'       => self::KIND_TOPUP,
                'severity'   => 'success',
                'link'       => NotificationLinkResolver::memberPayment($id),
                'created_by' => 0,
            ], 'payment-topup-' . $id);
        }, 'topupReceived', $payment);
    }

    /**
     * A rejected payment came back with a new receipt. It re-enters Stage A,
     * so staff should see it again — distinct from the original submission.
     */
    public function reuploaded(array $payment): void
    {
        $this->guard(function () use ($payment) {
            $id    = (int) ($payment['id'] ?? 0);
            $buyer = (int) ($payment['id_user'] ?? 0);
            $sale  = (string) ($payment['sale_id'] ?? '');
            $recheckNote = trim((string) ($payment['recheck_note'] ?? ''));
            $detail = $recheckNote === '' ? '' : ' Member message: ' . $recheckNote;

            $this->notifications->fanOutToUsers(
                $this->staff([self::ROLE_ADMIN, self::ROLE_ACCOUNTS_A]),
                [
                    'project_id' => (int) ($payment['project_id'] ?? 0),
                    'title'      => 'Receipt re-uploaded — ' . $sale,
                    'body'       => $this->buyerName($buyer) . ' has re-uploaded the receipt for a rejected payment of '
                                  . $this->inr((float) ($payment['amount_paid'] ?? 0)) . '. It is back in the verification queue.' . $detail,
                    'kind'       => self::KIND_REUPLOADED,
                    'severity'   => 'info',
                    'link'       => site_url('payments/received'),
                    'created_by' => $buyer,
                ],
                // A member may re-upload more than once; each round is news.
                static fn (int $uid) => 'payment-reuploaded-' . $id . '-' . time() . '-staff'
            );
        }, 'reuploaded', $payment);
    }

    /**
     * A staff-sent reminder for one upcoming payment slot.
     *
     * The daily cron reminds on its own schedule (15/10/5/2/1/0 days and
     * overdue). This is the manual counterpart from the Upcoming Payments
     * page: an admin looking at a slot and choosing to nudge now. Deduped
     * per slot per day, so a double-click is one reminder, but tomorrow's
     * nudge is a new one.
     *
     * Two channels: the in-app notification (which the live stream pushes at
     * once) AND an email, because a member who is not logged in sees only
     * the second. The email goes only when the in-app notice was new — the
     * daily dedup protects the inbox as well as the bell.
     *
     * @param array $slot a slot from UpcomingPaymentService
     * @return array{notified:bool, emailed:bool, email:string}
     *   notified  an in-app notice was created (false = already sent today, or failed)
     *   emailed   the mail was accepted for delivery
     *   email     the address it went to ('' if the member has none)
     */
    public function reminder(array $slot, int $byUserId): array
    {
        $result = ['notified' => false, 'emailed' => false, 'email' => (string) ($slot['user_email'] ?? '')];
        $this->guard(function () use ($slot, $byUserId, &$result) {
            $buyer  = (int) ($slot['user_id'] ?? 0);
            $sale   = (string) ($slot['sale_id'] ?? '');
            $amount = $this->inr((float) ($slot['amount_due'] ?? 0));
            $due    = date('d M Y', strtotime((string) ($slot['due_date'] ?? 'today')));
            $days   = (int) ($slot['days_until_due'] ?? 0);
            $label  = (string) ($slot['sequence_label'] ?? 'Next payment');

            if ($days < 0) {
                $when     = 'was due on ' . $due . ' and is ' . abs($days) . ' day' . (abs($days) === 1 ? '' : 's') . ' overdue';
                $severity = 'danger';
                $title    = 'Payment overdue — ' . $sale;
            } elseif ($days === 0) {
                $when     = 'is due today (' . $due . ')';
                $severity = 'danger';
                $title    = 'Payment due today — ' . $sale;
            } else {
                $when     = 'is due on ' . $due . ' (in ' . $days . ' day' . ($days === 1 ? '' : 's') . ')';
                $severity = $days <= 5 ? 'warning' : 'info';
                $title    = 'Payment reminder — ' . $sale;
            }

            $body = 'Your ' . $label . ' of ' . $amount . ' on ' . $sale . ' ' . $when
                  . '. Please pay to keep your purchase on track.';
            $link = (string) ($slot['pay_now_url'] ?? site_url('payments/pay-now/' . rawurlencode($sale)));

            $id = $this->notifications->notifyOnce($buyer, [
                'project_id' => (int) ($slot['project_id'] ?? 0),
                'title'      => $title,
                'body'       => $body,
                'kind'       => 'payment_reminder',
                'severity'   => $severity,
                'link'       => $link,
                'created_by' => $byUserId,
            ], 'remind-manual:' . $sale . ':' . $buyer . ':' . date('Y-m-d'));

            $result['notified'] = $id !== false;
            if (!$result['notified']) {
                return;   // already reminded today — no second email either
            }

            // Email. Best-effort and separate from the in-app notice: a mail
            // failure must not undo the bell, and its outcome is reported
            // rather than swallowed, so the admin knows which channel worked.
            $email = trim((string) ($slot['user_email'] ?? ''));
            if ($email === '') {
                $email = $this->buyerEmail($buyer);
                $result['email'] = $email;
            }
            if ($email !== '') {
                try {
                    $result['emailed'] = (new EmailService())->sendNotificationEmail(
                        $email,
                        (string) ($slot['user_name'] ?? 'Member'),
                        $title,
                        $body,
                        $severity,
                        $link,
                        (string) ($slot['project_name'] ?? '')
                    );
                } catch (\Throwable $e) {
                    log_message('error', '[PaymentNotifier] reminder email to ' . $email . ' threw: ' . $e->getMessage());
                }
            }
        }, 'reminder', $slot);

        return $result;
    }

    // ── Audience ─────────────────────────────────────────────────────────

    /**
     * User ids holding any of the given roles.
     *
     * Deliberately NOT NotificationModel::resolveTargets(): that method
     * strips admins from every result, which is right for a campaign and
     * wrong here — the admin is exactly who needs to know.
     *
     * @param  list<int> $roleIds
     * @return list<int>
     */
    public function staff(array $roleIds): array
    {
        $ids = [];
        foreach ($roleIds as $role) {
            $role = (int) $role;
            if (!isset($this->staffByRole[$role])) {
                $rows = \Config\Database::connect()->table('users')
                    ->select('id')
                    ->where('role_id', $role)
                    ->get()->getResultArray();
                $this->staffByRole[$role] = array_map(static fn ($r) => (int) $r['id'], $rows);
            }
            $ids = array_merge($ids, $this->staffByRole[$role]);
        }

        return array_values(array_unique($ids));
    }

    // ── Helpers ──────────────────────────────────────────────────────────

    /**
     * Runs one event, and makes sure it can never take the payment down
     * with it: a notification is a side effect of money already recorded.
     */
    /**
     * True when no EARLIER payment of this member is verified, i.e. this is the
     * payment that activated their account. Later instalments/top-ups are not.
     * On any lookup failure it answers false, so the notice is still sent.
     */
    public static function isFirstVerifiedPayment(int $userId, int $paymentId): bool
    {
        if ($userId <= 0 || $paymentId <= 0) {
            return false;
        }
        try {
            return db_connect()->table('payments')
                ->where('id_user', $userId)
                ->where('id <', $paymentId)
                ->whereIn('status', \App\Models\PaymentModel::VERIFIED_STATUSES)
                ->countAllResults() === 0;
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function guard(callable $fn, string $event, array $payment): void
    {
        try {
            $fn();
        } catch (\Throwable $e) {
            log_message('error', '[PaymentNotifier] ' . $event . ' failed for payment '
                . (int) ($payment['id'] ?? 0) . ': ' . $e->getMessage());
        }
    }

    private function buyerEmail(int $userId): string
    {
        if ($userId <= 0) {
            return '';
        }
        try {
            $row = \Config\Database::connect()->table('users')->select('email')->where('id', $userId)->get()->getRowArray();
        } catch (\Throwable $e) {
            $row = null;
        }

        return trim((string) ($row['email'] ?? ''));
    }

    private function buyerName(int $userId): string
    {
        if ($userId <= 0) {
            return 'A member';
        }
        try {
            $row = \Config\Database::connect()->table('users')
                ->select('first_name, last_name, ref_code')
                ->where('id', $userId)
                ->get()->getRowArray();
        } catch (\Throwable $e) {
            $row = null;
        }
        if (!$row) {
            return 'Member #' . $userId;
        }
        $name = trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? ''));
        $code = trim((string) ($row['ref_code'] ?? ''));

        return ($name !== '' ? $name : 'Member #' . $userId) . ($code !== '' ? ' (' . $code . ')' : '');
    }

    private function methodLabel(string $method): string
    {
        return match ($method) {
            'Payment Gateway' => 'online payment',
            'Bank Transfer'   => 'bank transfer',
            'UPI'             => 'UPI',
            'CouponCode'      => 'credit note',
            ''                => 'payment',
            default           => strtolower($method),
        };
    }

    /** Indian grouping, matching every other figure the member sees. */
    private function inr(float $amount): string
    {
        $digits    = (string) (int) round(abs($amount));
        $lastThree = substr($digits, -3);
        $rest      = substr($digits, 0, -3);
        if ($rest === '') {
            return '₹' . $lastThree;
        }

        return '₹' . preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest) . ',' . $lastThree;
    }
}
