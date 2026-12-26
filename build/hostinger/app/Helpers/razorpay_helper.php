<?php

if (!function_exists('rzp_conf')) {
    /**
     * Resolve the effective Razorpay credentials with precedence:
     *
     *     DB settings (Settings → Integrations)  >  .env  >  safe defaults
     *
     * The key_id / key_secret PAIR is resolved ALL-OR-NOTHING: the DB pair is
     * used only when BOTH are present, so order creation and callback signature
     * verification can never mix a DB key id with an .env secret (which would
     * break every payment). api_base and webhook_secret fall back individually.
     *
     * Result is cached per-request so every read point in a request is
     * guaranteed to see the same credentials.
     *
     * @return array{key_id:string,key_secret:string,api_base:string,webhook_secret:string,source:string}
     */
    function rzp_conf(): array
    {
        static $cached = null;
        if ($cached !== null) {
            return $cached;
        }

        $db = ['key_id' => '', 'key_secret' => '', 'api_base' => '', 'webhook_secret' => ''];
        try {
            $m = new \App\Models\SettingModel();
            $db['key_id']         = trim((string) ($m->getSetting('razorpay_key_id') ?? ''));
            $db['key_secret']     = trim((string) ($m->getSetting('razorpay_key_secret') ?? ''));
            $db['api_base']       = trim((string) ($m->getSetting('razorpay_api_base') ?? ''));
            $db['webhook_secret'] = trim((string) ($m->getSetting('razorpay_webhook_secret') ?? ''));
        } catch (\Throwable $e) {
            // Settings table / DB unavailable (CLI/setup) — fall back to .env.
            log_message('warning', '[rzp_conf] DB settings unavailable: ' . $e->getMessage());
        }

        // The signing pair must come from ONE source.
        $usePairFromDb = $db['key_id'] !== '' && $db['key_secret'] !== '';

        $cached = [
            'key_id'         => $usePairFromDb ? $db['key_id']     : (string) (env('RAZORPAY_KEY_ID') ?: ''),
            'key_secret'     => $usePairFromDb ? $db['key_secret'] : (string) (env('RAZORPAY_KEY_SECRET') ?: ''),
            'api_base'       => $db['api_base'] !== ''       ? $db['api_base']       : (string) (env('RAZORPAY_API_BASE') ?: 'https://api.razorpay.com/v1'),
            'webhook_secret' => $db['webhook_secret'] !== '' ? $db['webhook_secret'] : (string) (env('RAZORPAY_WEBHOOK_SECRET') ?: ''),
            'source'         => $usePairFromDb ? 'db' : 'env',
        ];

        return $cached;
    }
}

if (!function_exists('rzp_mode')) {
    /**
     * Which Razorpay world the app is currently talking to.
     *
     * Razorpay key ids are self-describing: `rzp_test_…` moves no money,
     * `rzp_live_…` does. Staging should therefore run on test credentials —
     * that, rather than disabling the gateway, is what makes it safe to click
     * all the way through a purchase on a non-production box.
     *
     * @return string 'test' | 'live' | 'unknown'
     */
    function rzp_mode(): string
    {
        $id = (string) (rzp_conf()['key_id'] ?? '');
        if (str_starts_with($id, 'rzp_test_')) {
            return 'test';
        }
        if (str_starts_with($id, 'rzp_live_')) {
            return 'live';
        }

        return 'unknown';
    }
}

if (!function_exists('rzp_mode_warning')) {
    /**
     * A mismatch between the environment and the gateway mode, if there is one.
     *
     * Two ways to get hurt, so both are reported:
     *   • LIVE keys on a non-production box — a test purchase takes real money.
     *   • TEST keys in production — a real purchase takes no money at all.
     *
     * @return string|null human-readable warning, or null when they agree
     */
    function rzp_mode_warning(): ?string
    {
        $mode = rzp_mode();
        $env  = strtolower((string) (defined('ENVIRONMENT') ? ENVIRONMENT : 'production'));
        $isProd = $env === 'production';

        if ($mode === 'live' && ! $isProd) {
            return 'LIVE Razorpay keys are active on a "' . $env . '" environment — a test purchase here '
                 . 'would charge a real card. Switch to rzp_test_ credentials for staging.';
        }
        if ($mode === 'test' && $isProd) {
            return 'TEST Razorpay keys are active in production — real purchases will not take any money.';
        }
        $keyId = (string) (rzp_conf()['key_id'] ?? '');
        if ($mode === 'unknown' && $keyId !== '') {
            return 'The Razorpay key id does not look like a Razorpay key (expected rzp_test_… or rzp_live_…).';
        }

        return null;
    }
}

if (!function_exists('rzp_max_order_amount')) {
    /**
     * The largest single order, in whole rupees, that Razorpay will accept.
     *
     * ── WHY THIS EXISTS ──────────────────────────────────────────────────────
     * Razorpay caps the amount of one order. Go over it and /orders returns
     * 400 BAD_REQUEST_ERROR "Amount exceeds maximum amount allowed." — which
     * used to reach the buyer verbatim, wrapped in the raw JSON error body.
     *
     * It is hit by real purchases, not just by tampering: the Full Payment
     * plan defaults today's charge to the WHOLE total, so any basket above
     * the cap (9 units × ₹1,10,000 = ₹9,90,000, for instance) failed at the
     * gateway every time, with no way for the member to tell what was wrong.
     *
     * The ceiling is per-ACCOUNT, not universal — Razorpay raises it on
     * request — so it is configurable and NOT hardcoded at the call sites:
     *
     *     Settings → Integrations  `razorpay_max_txn_amount`   (preferred)
     *     .env                     RAZORPAY_MAX_ORDER_AMOUNT
     *     default                  ₹5,00,000
     *
     * Set it to whatever the account is actually approved for. A value of 0
     * or less is treated as "not configured" and falls through to the default
     * rather than disabling the gateway outright.
     *
     * @return int maximum order amount in RUPEES (not paise)
     */
    function rzp_max_order_amount(): int
    {
        static $cached = null;
        if ($cached !== null) {
            return $cached;
        }

        $DEFAULT = 500000;
        $value   = 0;

        try {
            $m     = new \App\Models\SettingModel();
            $value = (int) round((float) ($m->getSetting('razorpay_max_txn_amount') ?? 0));
        } catch (\Throwable $e) {
            // Settings table / DB unavailable (CLI/setup) — fall back to .env.
            log_message('warning', '[rzp_max_order_amount] DB settings unavailable: ' . $e->getMessage());
        }

        if ($value <= 0) {
            $value = (int) round((float) (env('RAZORPAY_MAX_ORDER_AMOUNT') ?: 0));
        }

        $cached = $value > 0 ? $value : $DEFAULT;

        return $cached;
    }
}

if (!function_exists('rzp_amount_exceeds_cap')) {
    /**
     * True when `$amount` rupees cannot be charged in a single online payment.
     *
     * Checked BEFORE the /orders call so the member gets a sentence they can
     * act on instead of a gateway rejection.
     */
    function rzp_amount_exceeds_cap(float $amount): bool
    {
        return $amount > rzp_max_order_amount();
    }
}
