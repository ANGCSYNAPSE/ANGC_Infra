<?php

namespace App\Services;

use App\Models\PaymentModel;

/**
 * Decides whether an INVESTOR should be reminded, on the dashboard, to complete
 * their KYC.
 *
 * Shown when the investor has a verified purchase payment (Approved / Part —
 * Stage A and Stage B both done) and their KYC is not complete yet
 * (kyc_status other than 'verified', i.e. Aadhaar + PAN not both verified).
 * Brokers are never prompted by this. How often it appears (once per login) is
 * decided by the dashboard view, not here.
 *
 * The rule itself is a pure function (decide()), so it can be unit-tested
 * without a database; forUser() only gathers the two facts it needs.
 */
final class KycReminder
{
    /**
     * @param array<string,mixed> $user                 users row (needs broker_investor, kyc_status, online_kyc_enabled)
     * @param bool                $hasVerifiedPurchase  at least one payment in a verified status
     * @return array{online:bool, url:string}|null      null = do not prompt
     */
    public static function decide(array $user, bool $hasVerifiedPurchase): ?array
    {
        if (strtolower((string) ($user['broker_investor'] ?? '')) !== 'investor') {
            return null;                                            // investors only
        }
        if (! $hasVerifiedPurchase) {
            return null;                                            // nothing purchased and verified yet
        }
        if (($user['kyc_status'] ?? '') === 'verified') {
            return null;                                            // KYC already complete
        }

        // Members checked by documents (admin switched online KYC off) have no
        // Online KYC card; send them to the KYC Documents tab instead.
        $online = (int) ($user['online_kyc_enabled'] ?? 1) === 1;

        return [
            'online' => $online,
            'url'    => site_url('profile') . ($online ? '#online-kyc' : '#kyc'),
        ];
    }

    /** @return array{online:bool, url:string}|null */
    public function forUser(int $userId): ?array
    {
        if ($userId <= 0) {
            return null;
        }

        try {
            $db   = db_connect();
            $user = $db->table('users')
                ->select('broker_investor, kyc_status, online_kyc_enabled')
                ->where('id', $userId)->get()->getRowArray();
            if (! $user) {
                return null;
            }

            $paid = $db->table('payments')
                ->where('id_user', $userId)
                ->whereIn('status', PaymentModel::VERIFIED_STATUSES)
                ->countAllResults() > 0;

            return self::decide($user, $paid);
        } catch (\Throwable $e) {
            // A reminder must never break the dashboard.
            log_message('error', '[KycReminder] ' . $e->getMessage());
            return null;
        }
    }
}
