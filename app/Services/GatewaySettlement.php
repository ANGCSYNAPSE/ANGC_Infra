<?php

namespace App\Services;

use App\Models\ProjectPlotModel;

/**
 * The one place a Razorpay payment is recorded: browser callback, webhook, cron sweep, admin reconcile, top-ups
 * and the mobile API all come here.
 *
 * A row whose transaction_id is still the Razorpay order id has never been settled, whatever its status (a late
 * UPI approval lands on an Abandoned row). One conditional UPDATE claims it, and the side effects run only in the
 * request that won, so a callback and a webhook arriving together record it once.
 */
class GatewaySettlement
{
    /** Statuses an unsettled row can be recorded from. */
    public const OPEN = ['Pending', 'Abandoned', 'Rejected'];

    protected $db;

    public function __construct($db = null)
    {
        $this->db = $db ?? \Config\Database::connect();
    }

    /**
     * The payment row for an order. After settlement transaction_id holds the payment id, so that is tried too:
     * pass $paymentId only when it is trusted (signature or webhook signature verified).
     */
    public function findRow(string $orderId, string $paymentId = ''): ?array
    {
        foreach ([[$orderId, false], [$paymentId, true]] as [$ref, $gatewayOnly]) {
            if ($ref === '') {
                continue;
            }
            $q = $this->db->table('payments')->where('transaction_id', $ref);
            if ($gatewayOnly) {
                $q->where('payment_method', 'Payment Gateway');
            }
            $row = $q->orderBy('id', 'DESC')->get(1)->getRowArray();
            if ($row) {
                return $row;
            }
        }

        return null;
    }

    /**
     * Record the money. $rzp is the Razorpay payment entity (webhook body or API fetch).
     *
     * @return string 'settled' | 'already' | 'not_captured' | 'mismatch'
     */
    public function settle(array $row, array $rzp, string $source): string
    {
        $orderId   = (string) ($row['transaction_id'] ?? '');
        $paymentId = (string) ($rzp['id'] ?? '');
        if (! str_starts_with($orderId, 'order_')) {
            return 'already';
        }
        if ($paymentId === '' || ! in_array($rzp['status'] ?? '', ['captured', 'authorized'], true)) {
            return 'not_captured';
        }
        if (($rzp['order_id'] ?? '') !== $orderId
            || (int) ($rzp['amount'] ?? 0) !== (int) round((float) $row['amount_paid'] * 100)
            || ($rzp['currency'] ?? '') !== 'INR') {
            log_message('error', '[Settlement] ' . $source . ': payment ' . $paymentId . ' does not match row ' . $row['id']
                . ' (paise ' . ($rzp['amount'] ?? '?') . ' ' . ($rzp['currency'] ?? '?') . ', expected ' . $row['amount_paid'] . ' INR)');

            return 'mismatch';
        }

        $set = [
            'transaction_id'   => $paymentId,
            'status'           => 'New',   // admin verification is still required
            'payment_pic'      => 'uploads/pg_auto_confirmed.png',
            'rejection_reason' => null,
            'notes'            => 'RZP_SUCCESS|orderId=' . $orderId . '|paymentId=' . $paymentId . '|via=' . $source,
            'updated_at'       => date('Y-m-d H:i:s'),
            // balance is NOT touched: the pending row already holds what remains after this payment.
        ];
        $this->db->table('payments')->where('id', $row['id'])->where('transaction_id', $orderId)
            ->whereIn('status', self::OPEN)->update($set);
        if ($this->db->affectedRows() < 1) {
            return 'already';
        }

        $this->afterSettlement(array_merge($row, $set), $orderId);

        return 'settled';
    }

    private function afterSettlement(array $row, string $orderId): void
    {
        $userId = (int) $row['id_user'];
        // a later row of an existing sale is a due payment, not a new purchase
        $isTopup = $this->db->table('payments')->where('sale_id', $row['sale_id'])->where('id <', $row['id'])->countAllResults() > 0;
        $isBroker = strtolower((string) ($row['plan'] ?? '')) === 'broker';
        $notes = ((int) ($row['is_coupon'] ?? 0) === 1 || $isBroker || ! $isTopup) ? $this->orderNotes($orderId) : [];

        if ($isBroker) {
            // the member-facing summary, e.g. "Broker Registration with Applied discount of Rs. X"
            $this->db->table('payments')->where('id', $row['id'])->update([
                'notes' => ($notes['humanNotes'] ?? 'Broker Registration') . ' | RZP=' . $row['transaction_id'],
            ]);
        }

        if (! $isTopup) {
            $this->safely('plot booking', function () use ($row) {
                if ((new ProjectPlotModel($this->db))->bookForSale((string) $row['sale_id']) === 'conflict') {
                    $this->flagPlotConflict($row);
                }
            });
            $this->safely('member status', function () use ($userId, $notes) {
                $user = $this->db->table('users')->select('verified')->where('id', $userId)->get()->getRowArray();
                // already verified (3) or awaiting first verification (11) stays; a first payment moves to 11
                $set = ['verified' => in_array((string) ($user['verified'] ?? ''), ['3', '11'], true) ? $user['verified'] : 11];
                if (($notes['upgradeToInvestor'] ?? '0') === '1') {
                    $set += ['broker_investor' => 'Investor', 'upgraded_from_broker' => 1];
                }
                $this->db->table('users')->where('id', $userId)->update($set);
            });
        }

        $this->safely('announcement', fn () => $this->announce($row, $isTopup));

        if ((int) ($row['is_coupon'] ?? 0) === 1 && ($notes['coupon_code'] ?? '') !== '') {
            $this->safely('coupon', fn () => $this->redeemCoupon((string) $notes['coupon_code'], $userId));
        }
        if (! empty($row['roi_code'])) {
            $this->safely('RoI code', fn () => $this->redeemRoiCode((string) $row['roi_code'], $userId, (int) $row['id']));
        }
    }

    /** The money is recorded either way: one failing side effect must not stop the rest. */
    private function safely(string $what, callable $fn): void
    {
        try {
            $fn();
        } catch (\Throwable $e) {
            log_message('error', '[Settlement] ' . $what . ' failed: ' . $e->getMessage());
        }
    }

    public function flagPlotConflict(array $row): void
    {
        log_message('critical', '[Settlement] PLOT CONFLICT: payment ' . $row['id'] . ' sale ' . $row['sale_id'] . ' — the plot belongs to another sale now.');
        $this->db->table('payments')->where('id', $row['id'])->update([
            'notes' => trim(($this->db->table('payments')->select('notes')->where('id', $row['id'])->get()->getRowArray()['notes'] ?? '')
                . "\nPLOT CONFLICT: the plot was taken by another sale. Refund or reassign."),
        ]);
        $this->notifyConflict($row);
    }

    protected function notifyConflict(array $row): void
    {
        (new PaymentNotifier())->plotConflict($row);
    }

    /** Real-time notice and acknowledgement email. */
    protected function announce(array $row, bool $isTopup): void
    {
        $notifier = new PaymentNotifier();
        $isTopup ? $notifier->topupReceived($row) : $notifier->submitted($row);   // keyed by payment id

        $user = $this->db->table('users')->select('email, first_name, last_name')->where('id', $row['id_user'])->get()->getRowArray();
        if (empty($user['email'])) {
            return;
        }
        $project = empty($row['project_id']) ? null
            : $this->db->table('projects')->select('project_name')->where('id', $row['project_id'])->get()->getRowArray();
        (new EmailService())->sendPaymentAckEmail(
            (string) $user['email'], (string) $row['transaction_id'], (string) $row['amount_billed'], (string) $row['amount_paid'],
            'Payment Gateway (Razorpay)', trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')),
            (string) ($project['project_name'] ?? '')
        );
    }

    /** Context stored on the Razorpay order (coupon code, broker note). */
    protected function orderNotes(string $orderId): array
    {
        return (array) ((new RazorpayService())->fetchOrder($orderId)['notes'] ?? []);
    }

    protected function redeemCoupon(string $code, int $userId): void
    {
        $user = $this->db->table('users')->where('id', $userId)->get()->getRowArray() ?? [];
        (new \App\Models\CouponModel())->incrementUsage(strtoupper(trim($code)), [
            'user_id'  => $userId,
            'ref_code' => $user['ref_code'] ?? '',
            'name'     => trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')),
        ]);
    }

    protected function redeemRoiCode(string $code, int $userId, int $paymentId): void
    {
        $code = strtoupper(trim($code));
        (new \App\Models\RoiCodeModel())->incrementUsage($code);
        (new \App\Models\ActivityLogModel())->logActivity(
            'RoI code "' . $code . '" redeemed | buyer user_id=' . $userId . ' | payment_id=' . $paymentId, 'payment', $userId
        );
    }
}
