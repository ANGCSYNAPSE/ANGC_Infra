<?php

namespace App\Services;

use App\Models\PaymentModel;

/**
 * Picks the payment "congratulations" dialog shown on a member's dashboard.
 *
 * Shown ONLY once a payment is fully verified — Stage A (details) and Stage B
 * (bank confirmation) both done. That moment is the 'payment_verified'
 * notification, which PaymentNotifier::verified() sends from the Stage B
 * approval (Stage B only runs on rows Stage A already verified). Submitted,
 * instalment-received and details-verified notices never trigger it.
 *
 *  - The member's latest verified notice is used, so the next verified payment
 *    replaces the message.
 *  - It is shown while that notice is unread, so a member who comes back later
 *    still sees it. "View payment" (or opening it from the bell) marks it read;
 *    closing it is remembered per browser by the dialog itself.
 *  - The payment's current status is re-checked, so a payment that was since
 *    reversed never shows a celebration.
 */
final class PaymentCelebration
{
    /** Ignore older unread notices so the dialog never celebrates stale history. */
    private const MAX_AGE_DAYS = 30;

    /**
     * @return array{id:int, kind:string, eyebrow:string, heading:string, body:string, note:string, sale:string, link:string}|null
     */
    public function forUser(int $userId): ?array
    {
        if ($userId <= 0) {
            return null;
        }

        try {
            $db = db_connect();

            $notice = $db->table('notifications')
                ->select('id, kind, body, dedup_key, read_at, created_at')
                ->where('user_id', $userId)
                ->where('kind', 'payment_verified')
                ->like('dedup_key', 'payment-verified-', 'after')
                ->orderBy('id', 'DESC')
                ->limit(1)
                ->get()->getRowArray();

            if (! $notice || $notice['read_at'] !== null) {
                return null;
            }
            if (strtotime((string) $notice['created_at']) < strtotime('-' . self::MAX_AGE_DAYS . ' days')) {
                return null;
            }
            if (! preg_match('/^payment-verified-([1-9][0-9]*)$/', (string) $notice['dedup_key'], $m)) {
                return null;
            }

            // Both stages done = the row is in a verified status right now.
            $paymentId = (int) $m[1];
            $payment   = $db->table('payments')->select('id, id_user, sale_id, status')
                ->where('id', $paymentId)->get()->getRowArray();
            if (! $payment || (int) $payment['id_user'] !== $userId
                || ! in_array($payment['status'], PaymentModel::VERIFIED_STATUSES, true)) {
                return null;
            }

            // "Your account is active." belongs to the first verified payment only;
            // older notices carry it on every payment, so drop it here as well.
            $body = (string) $notice['body'];
            if (! PaymentNotifier::isFirstVerifiedPayment($userId, $paymentId)) {
                $body = trim(str_replace('Your account is active.', '', $body));
            }

            return [
                'id'      => (int) $notice['id'],
                'kind'    => 'payment_verified',
                'eyebrow' => 'Congratulations!',
                'heading' => 'Your payment is verified',
                'body'    => $body,
                'note'    => 'Your payment has been verified by our accounts team.',
                'sale'    => (string) ($payment['sale_id'] ?? ''),
                'link'    => \App\Services\NotificationLinkResolver::memberPayment($paymentId),
            ];
        } catch (\Throwable $e) {
            // Decorative only — never let it break the dashboard.
            log_message('error', '[PaymentCelebration] ' . $e->getMessage());
            return null;
        }
    }
}
