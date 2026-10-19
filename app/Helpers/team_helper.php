<?php

if (!function_exists('member_has_downline')) {
    /**
     * Whether a member has anyone below them in the network — i.e. they have
     * sponsored at least one member (a user whose sponsor_id is this member's
     * ref_code).
     *
     * The team / income / withdrawal sections of the member UI are meaningless
     * until this is true: with no downline there is no team volume, no
     * network income and nothing to withdraw. Those sidebar entries and
     * dashboard cards stay hidden until a member first adds someone below them.
     *
     * Reads once per (request, user) and caches the result, so it is cheap to
     * call from the sidebar partial on every page and again on the dashboard.
     *
     * @param int|null $userId defaults to the logged-in user.
     */
    function member_has_downline(?int $userId = null): bool
    {
        $userId = $userId ?? (int) session()->get('user_id');
        if ($userId <= 0) {
            return false;
        }

        static $cache = [];
        if (array_key_exists($userId, $cache)) {
            return $cache[$userId];
        }

        try {
            $db  = \Config\Database::connect();
            $ref = $db->table('users')->select('ref_code')->where('id', $userId)
                      ->get()->getRowArray()['ref_code'] ?? '';
            if ($ref === '' || $ref === null) {
                return $cache[$userId] = false;
            }
            $has = $db->table('users')->where('sponsor_id', $ref)->countAllResults() > 0;
        } catch (\Throwable $e) {
            // Never let a lookup error blank the member's menu/dashboard; fail
            // "visible" is wrong here (we would show empty sections), but fail
            // "hidden" would hide a real team — so log and treat as no downline,
            // which only hides zero-value sections.
            log_message('error', 'member_has_downline failed: ' . $e->getMessage());
            $has = false;
        }

        return $cache[$userId] = $has;
    }
}

if (!function_exists('member_shows_network')) {
    /**
     * Whether the current member should see the network sections — My Team,
     * Income, Withdrawals (sidebar) and the Volume / Income / Wallet cards
     * (dashboard).
     *
     * BROKERS always see them (their whole business is the network, so the
     * sections are shown from the start). INVESTORS see them only once they
     * have someone below them, otherwise they are zero-value clutter.
     */
    function member_shows_network(): bool
    {
        if (strtolower((string) session()->get('broker_investor')) === 'broker') {
            return true;
        }
        return member_has_downline();
    }
}
