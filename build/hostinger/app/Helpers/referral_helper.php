<?php

use App\Models\UserModel;
use App\Models\SettingModel;

if (!function_exists('referral_share_enabled')) {
    /**
     * Whether the referral QR-code + share-sheet is enabled platform-wide.
     * Controlled by the admin `referral_share_enabled` setting. Default ON:
     * it's active unless an admin has explicitly switched it off ('false').
     * Cached once per request.
     */
    function referral_share_enabled(): bool
    {
        static $cached = null;
        if ($cached !== null) {
            return $cached;
        }
        $val = (new SettingModel())->getSetting('referral_share_enabled');
        return $cached = ($val !== 'false'); // absent or 'true' => enabled
    }
}

if (!function_exists('investor_broker_url_enabled')) {
    /**
     * Whether the currently logged-in Investor has been granted access to the
     * Broker referral URL by an admin (users.broker_url_enabled = 1).
     *
     * Reads fresh from the DB once per request (statically cached) so an admin
     * toggle on the View User page reflects on the user's NEXT page load
     * without requiring them to log in again — matching how the user's profile
     * page already behaves.
     *
     * Brokers always have both URLs, so callers should still gate on the user
     * type; this only answers the "investor was granted the broker URL" case.
     */
    function investor_broker_url_enabled(): bool
    {
        static $cached = null;
        if ($cached !== null) {
            return $cached;
        }

        $uid = session()->get('user_id');
        if (!$uid) {
            return $cached = false;
        }

        $row = (new UserModel())->select('broker_url_enabled')->find($uid);
        $cached = $row ? ((int) ($row['broker_url_enabled'] ?? 0) === 1) : false;

        return $cached;
    }
}
