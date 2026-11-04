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
     * BROKERS and SUB-BROKERS always see them. Plain INVESTORS never do: they
     * cannot recruit (see is_plain_investor). Anyone else (NA) once they have a
     * downline.
     */
    function member_shows_network(): bool
    {
        if (strtolower((string) session()->get('broker_investor')) === 'broker' || session()->get('is_sub_broker')) {
            return true;
        }
        if (is_plain_investor()) {
            return false;
        }
        return member_has_downline();
    }
}

if (!function_exists('is_plain_investor')) {
    /**
     * An investor who is not a sub-broker: cannot add anyone below them, and has no
     * rank, team, income, withdrawals or referral codes. Pass a users row to check
     * someone else; defaults to the logged-in member (session).
     */
    function is_plain_investor(?array $user = null): bool
    {
        $type = $user === null ? session()->get('broker_investor') : ($user['broker_investor'] ?? '');
        $sub  = $user === null ? session()->get('is_sub_broker') : ($user['is_sub_broker'] ?? 0);
        return strtolower((string) $type) === 'investor' && (int) $sub !== 1;
    }
}

