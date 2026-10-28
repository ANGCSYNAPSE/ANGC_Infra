<?php

namespace App\Services;

/** Resolve durable notification targets, including previously saved links. */
final class NotificationLinkResolver
{
    public static function memberPayment(int $paymentId): string
    {
        // Members' "Payments" page is retired; their payment notifications and the
        // verified-payment celebration now open the Purchase History (Order
        // History), where the sale, its ledger and the receipt/invoice all live.
        return site_url('properties/purchasehistory') . ($paymentId > 0 ? '#payment-' . $paymentId : '');
    }

    /** The withdrawals list a request sits in after $event, anchored at it. */
    public static function withdrawal(int $withdrawalId, string $event): string
    {
        $page = [
            'submitted'  => 'withdrawals/pending',
            'processing' => 'withdrawals/approved',
            'approved'   => 'withdrawals/approved',
            'completed'  => 'withdrawals/completed',
            'rejected'   => 'withdrawals/rejected',
        ][$event] ?? 'withdrawals/pending';

        return site_url($page) . ($withdrawalId > 0 ? '#wd-' . $withdrawalId : '');
    }

    public static function resolve(array $notification): ?string
    {
        // Withdrawal notices used to link to the bare /withdrawals page. The
        // dedup key records which request and event it was, so older rows are
        // sent to the right list too.
        if (($notification['kind'] ?? '') === 'withdrawal'
            && preg_match('/^withdrawal:([1-9][0-9]*):(submitted|processing|approved|completed|rejected)(?::|$)/',
                (string) ($notification['dedup_key'] ?? ''), $w)) {
            // Staff copies ("…:staff:<id>") keep the queue they were sent to.
            if (strpos((string) $notification['dedup_key'], ':staff:') === false
                && strpos((string) $notification['dedup_key'], ':admin:') === false) {
                return self::withdrawal((int) $w[1], $w[2]);
            }
        }

        $events = [
            'payment_submitted' => 'submitted',
            'payment_details_verified' => 'details-verified',
            'payment_verified' => 'verified',
            'payment_rejected' => 'rejected',
            'payment_amount_corrected' => 'corrected',
            'payment_topup' => 'topup',
        ];
        $event = $events[$notification['kind'] ?? ''] ?? null;
        $key = (string) ($notification['dedup_key'] ?? '');

        // Staff notices end in -staff and keep their action queue.
        // Sale titles cannot identify an individual instalment.
        if ($event !== null && preg_match(
            '/^payment-' . $event . '-([1-9][0-9]*)' . ($event === 'corrected' ? '-[0-9]+' : '') . '$/',
            $key,
            $match
        )) {
            return self::memberPayment((int) $match[1]);
        }
        return $notification['link'] ?? null;
    }
}