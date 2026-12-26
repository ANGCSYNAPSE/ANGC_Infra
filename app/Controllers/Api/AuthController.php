<?php // app/Controllers/Api/AuthController.php

namespace App\Controllers\Api;

use App\Models\UserModel;
use App\Models\RoleModel;
use App\Models\RankModel;
use App\Models\ShortUrlModel;
use App\Models\ActivityLogModel;
use App\Models\DeviceTokenModel;
use App\Services\ApiTokenService;
use CodeIgniter\I18n\Time;

/**
 * Mobile API — authentication endpoints (login / register / refresh / logout / me).
 *
 * Reuses the existing UserModel and business rules; it does NOT alter the web
 * AuthController or the session flow. Auth here is stateless Bearer tokens.
 */
class AuthController extends BaseApiController
{
    protected UserModel $users;
    protected RoleModel $roles;
    protected RankModel $ranks;
    protected ShortUrlModel $shortUrls;
    protected ActivityLogModel $activity;
    protected ApiTokenService $tokens;

    public function __construct()
    {
        $this->users     = new UserModel();
        $this->roles     = new RoleModel();
        $this->ranks     = new RankModel();
        $this->shortUrls = new ShortUrlModel();
        $this->activity  = new ActivityLogModel();
        $this->tokens    = new ApiTokenService();
    }

    // ── POST api/v1/auth/login ──────────────────────────────────────────────
    public function login()
    {
        $email    = trim((string) $this->input('email'));
        $password = (string) $this->input('password');

        if ($email === '' || $password === '') {
            return $this->validationError([
                'email'    => $email === '' ? 'Email is required.' : null,
                'password' => $password === '' ? 'Password is required.' : null,
            ]);
        }

        $throttle = new \App\Services\LoginThrottle();
        $ip       = $this->request->getIPAddress();
        $wait     = $throttle->waitSeconds($email, $ip);
        if ($wait > 0) {
            return $this->fail(\App\Services\LoginThrottle::message($wait), 429, null, 'too_many_attempts');
        }

        $user = $this->users->where('email', $email)->first();
        if (!$user || !password_verify($password, $user['password'])) {
            $throttle->failed($email, $ip);
            $this->activity->logActivity('API failed login for: ' . $email, 'api-auth', null, null);
            return $this->fail('Invalid email or password.', 401, null, 'invalid_credentials');
        }

        if ((int) $user['email_conf'] === 0) {
            return $this->fail('Please verify your email address before signing in.', 403, null, 'email_unverified');
        }
        if ((int) ($user['is_blocked_for_cn'] ?? 0) === 1) {
            return $this->fail('Your account is blocked due to an expired credit note. Please contact support.', 403, null, 'account_blocked');
        }
        if (($user['status'] ?? '') === 'inactive') {
            return $this->fail('Your account is inactive. Please contact support.', 403, null, 'account_inactive');
        }

        $throttle->succeeded($email, $ip);

        // Optional FCM device registration on login.
        $this->maybeRegisterDevice((int) $user['id']);

        $tokenSet = $this->tokens->issue((int) $user['id'], $this->tokenMeta());
        $this->activity->logActivity('API login: ' . $user['email'], 'api-auth', $user['id'], $user['id']);

        return $this->ok([
            'user'   => $this->publicProfile($user),
            'tokens' => $tokenSet,
        ], 'Signed in successfully.');
    }

    // ── POST api/v1/auth/register ───────────────────────────────────────────
    public function register()
    {
        $rules = [
            'first_name' => 'required|min_length[2]|max_length[100]',
            'last_name'  => 'permit_empty|max_length[100]',
            'mobile'     => 'required|min_length[10]|is_unique[users.mobile]',
            'email'      => 'required|valid_email|is_unique[users.email]',
            'password'   => 'required|min_length[10]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z\d]).{10,}$/]',
            'sponsor'    => 'required|min_length[18]|max_length[18]',
        ];
        $messages = [
            'mobile'   => ['is_unique' => 'That mobile number is already registered.'],
            'email'    => ['is_unique' => 'That email is already registered.'],
            'password' => ['regex_match' => 'Password needs upper & lower case, a number, and at least one special character.'],
            'sponsor'  => ['required' => 'A sponsor referral code is required.'],
        ];

        // Validate against the JSON/form body explicitly (stateless request).
        $data = [
            'first_name' => $this->input('first_name'),
            'last_name'  => $this->input('last_name'),
            'mobile'     => $this->input('mobile'),
            'email'      => $this->input('email'),
            'password'   => $this->input('password'),
            'sponsor'    => $this->input('sponsor'),
        ];

        $validation = \Config\Services::validation();
        $validation->setRules($rules, $messages);
        if (!$validation->run($data)) {
            return $this->validationError($validation->getErrors());
        }

        // Parse sponsor code: 16-digit ref + 2-char type suffix (br|in).
        $fullSponsor = (string) $data['sponsor'];
        $sponsorRef  = substr($fullSponsor, 0, -2);
        $suffix      = strtolower(substr($fullSponsor, -2));
        $type        = $suffix === 'br' ? 'Broker' : ($suffix === 'in' ? 'Investor' : '');

        if ($type === '') {
            return $this->validationError(['sponsor' => 'Invalid referral code format.']);
        }
        $sponsor = $this->users->where('ref_code', $sponsorRef)->first();
        if (!$sponsor) {
            return $this->validationError(['sponsor' => 'The referral code does not match any member.']);
        }
        // As on the website: a member's link works only once that member is verified.
        $sponsorRole = strtolower((string) ($this->roles->find($sponsor['role_id'])['name'] ?? ''));
        if ($sponsorRole === 'user' && in_array((string) ($sponsor['verified'] ?? '0'), ['0', '1', '2', '5'], true)) {
            return $this->validationError(['sponsor' => 'This referral link is not active yet. The referrer needs to verify their account first. Please use a valid referral link.']);
        }
        helper('team');
        if (is_plain_investor($sponsor)) {   // plain investors cannot add anyone below them
            return $this->validationError(['sponsor' => 'This referral code cannot be used to register. Please ask your broker for a valid referral link.']);
        }

        $defaultRole = $this->roles->where('name', 'User')->first();
        $defaultRank = $this->ranks->getLowestRank();   // everyone starts at the bottom of the ladder, as on the website
        if (!$defaultRole || !$defaultRank) {
            return $this->fail('Registration is temporarily unavailable. Please contact support.', 500, null, 'config_error');
        }

        $ref          = $this->generateUniqueRefCode();
        $smsOtpCode   = mt_rand(100000, 999999);
        $otpExpiresAt = Time::now()->addMinutes(5)->toDateTimeString();

        $userData = [
            'first_name'      => $data['first_name'],
            'last_name'       => $data['last_name'],
            'mobile'          => $data['mobile'],
            'email'           => $data['email'],
            'password'        => $data['password'], // hashed by UserModel beforeInsert
            'ref_code'        => $ref,
            'sponsor_id'      => $sponsorRef,
            'role_id'         => $defaultRole['id'],
            'sms_code'        => $smsOtpCode,
            'sms_otp_expires_at' => $otpExpiresAt,
            'broker_investor' => $type,
            'status'          => 'active',
            'whatsapp_allow'  => '1',
            'rank_id'         => $defaultRank->rank_id ?? ($defaultRank['rank_id'] ?? null),
            'last_ip'         => $this->request->getIPAddress(),
        ];

        try {
            // Keep the ID returned by the user insert. An afterInsert
            // notification can create other rows, making a later insertID()
            // point to the wrong record.
            $userId = $this->users->insert($userData, true);
            if ($userId === false) {
                throw new \RuntimeException('Registration insert did not return a user ID.');
            }
        } catch (\Throwable $e) {
            $dup = $this->duplicateFieldMessage($e);
            if ($dup === null) { log_message('error', 'API registration failed: ' . $e->getMessage()); return $this->fail('Registration failed.', 500); }
            return $this->fail($dup, 409, null, 'duplicate');
        }
        $userId = (int) $userId;

        // Mirror web: create the member's referral short URL.
        $this->createShortUrl("register?ref=" . urlencode($ref));

        // Email verification (same as web).
        try {
            $code = $this->users->setVerificationCode($userId);
            (new \App\Services\EmailService())->sendVerificationEmail($userData['email'], $code, $userData['first_name']);
        } catch (\Throwable $e) {
            log_message('error', 'API register: verification email failed: ' . $e->getMessage());
        }

        $this->activity->logActivity('API new registration: ' . $userData['email'], 'api-auth', $userId, $userId);

        return $this->ok([
            'user_id'            => $userId,
            'email'              => $userData['email'],
            'verification_sent'  => true,
        ], 'Registration successful. Please verify your email to sign in.', 201);
    }

    // ── POST api/v1/auth/resolve-referral ────────────────────────────────────
    // Public. Accepts a referral link OR code and resolves it to the sponsor.
    // Enforces the "referral-only registration" rule: registration requires a
    // valid sponsor + member type, both derived here.
    //   body: referral (e.g. "https://site/register?ref=...br", "/a/<code>",
    //          "/b/<code>", an 18-char code, or a short code with a/b prefix)
    public function resolveReferral()
    {
        $raw = trim((string) ($this->input('referral') ?? ''));
        if ($raw === '') {
            return $this->validationError(['referral' => 'Enter a referral link or code.']);
        }

        [$ref16, $type] = $this->parseReferral($raw);
        if ($ref16 === null) {
            return $this->fail('Could not read a referral code from that. Please paste the full referral link.',
                422, null, 'referral_unreadable');
        }
        if ($type === null) {
            return $this->fail('This referral link is incomplete. Please use the full referral link shared with you.',
                422, null, 'referral_type_unknown');
        }

        $sponsor = $this->users->where('ref_code', $ref16)->first();
        if (!$sponsor) {
            return $this->fail('This referral code does not match any member.', 422, null, 'referral_invalid');
        }
        helper('team');
        if (is_plain_investor($sponsor)) {
            return $this->fail('This referral link cannot be used to register. Please ask your broker for a valid referral link.', 422, null, 'referral_invalid');
        }

        return $this->ok([
            'sponsor_code' => $ref16 . ($type === 'Broker' ? 'br' : 'in'), // 18-char, for register
            'sponsor_ref'  => $ref16,
            'sponsor_name' => trim(($sponsor['first_name'] ?? '') . ' ' . ($sponsor['last_name'] ?? '')),
            'type'         => $type, // Broker | Investor (the new member's type)
        ], 'Referral verified.');
    }

    // ── POST api/v1/auth/refresh ────────────────────────────────────────────
    public function refresh()
    {
        $refresh = trim((string) $this->input('refresh_token'));
        if ($refresh === '') {
            return $this->validationError(['refresh_token' => 'A refresh token is required.']);
        }

        $tokenSet = $this->tokens->refresh($refresh, $this->tokenMeta());
        if ($tokenSet === null) {
            return $this->fail('Refresh token is invalid or expired. Please sign in again.', 401, null, 'refresh_invalid');
        }

        return $this->ok(['tokens' => $tokenSet], 'Token refreshed.');
    }

    // ── POST api/v1/auth/logout  (protected) ────────────────────────────────
    public function logout()
    {
        $tokenId = \App\Libraries\ApiAuth::tokenId();
        if ($tokenId !== null) {
            $this->tokens->revoke($tokenId);
        }
        return $this->ok(null, 'Signed out.');
    }

    // ── GET api/v1/auth/me  (protected) ─────────────────────────────────────
    public function me()
    {
        $user = $this->currentUser();
        if (!$user) {
            return $this->fail('Not authenticated.', 401, null, 'unauthenticated');
        }
        // Re-read fresh so the profile reflects latest balances/rank.
        $fresh = $this->users->find((int) $user['id']) ?? $user;
        return $this->ok(['user' => $this->publicProfile($fresh)], 'OK');
    }

    // ── helpers ─────────────────────────────────────────────────────────────

    /** A safe, client-facing subset of the user record. */
    private function publicProfile(array $u): array
    {
        return [
            'id'              => (int) $u['id'],
            'ref_code'        => $u['ref_code'] ?? null,
            'sponsor_id'      => $u['sponsor_id'] ?? null,
            'first_name'      => $u['first_name'] ?? null,
            'last_name'       => $u['last_name'] ?? null,
            'email'           => $u['email'] ?? null,
            'mobile'          => $u['mobile'] ?? null,
            'picture'         => $u['picture'] ?? null,
            'role_id'         => isset($u['role_id']) ? (int) $u['role_id'] : null,
            'verified'        => isset($u['verified']) ? (int) $u['verified'] : null,
            'broker_investor' => $u['broker_investor'] ?? null,
            'rank_id'         => isset($u['rank_id']) ? (int) $u['rank_id'] : null,
            'profile_upd'     => $u['profile_upd'] ?? null,
            'total_income'    => isset($u['total_income']) ? (float) $u['total_income'] : 0.0,
            'sold_units'      => isset($u['sold_units']) ? (int) $u['sold_units'] : 0,
            'email_conf'      => isset($u['email_conf']) ? (int) $u['email_conf'] : 0,
            // Per-user gate for the Part Payment plan on the purchase screen.
            'is_partial_pay_allowed' => (int) ($u['set_partial_payment'] ?? 0),
        ];
    }

    /** Metadata attached to issued tokens for auditing. */
    private function tokenMeta(): array
    {
        return [
            'name'       => substr((string) ($this->input('device_name') ?? 'mobile'), 0, 120),
            'ip'         => $this->request->getIPAddress(),
            'user_agent' => $this->request->getHeaderLine('User-Agent'),
        ];
    }

    /** Register an FCM token if the client supplied one at login. */
    private function maybeRegisterDevice(int $userId): void
    {
        $token = trim((string) ($this->input('fcm_token') ?? ''));
        if ($token === '') {
            return;
        }
        try {
            (new DeviceTokenModel())->registerToken($userId, $token, [
                'platform'    => (string) ($this->input('platform') ?? 'android'),
                'device_name' => $this->input('device_name'),
                'app_version' => $this->input('app_version'),
            ]);
        } catch (\Throwable $e) {
            log_message('warning', 'API device token register failed: ' . $e->getMessage());
        }
    }

    /**
     * Parse a referral link or code into [16-digit sponsor ref, member type].
     * Either element may be null when it can't be determined.
     */
    private function parseReferral(string $raw): array
    {
        $raw = trim($raw);
        $path = '';
        $query = [];

        if (preg_match('#^https?://#i', $raw)) {
            $u = parse_url($raw);
            $path = trim($u['path'] ?? '', '/');
            parse_str($u['query'] ?? '', $query);
        } elseif (strpos($raw, '?') !== false) {
            [$p, $qs] = explode('?', $raw, 2);
            $path = trim($p, '/');
            parse_str($qs, $query);
        } else {
            $path = trim($raw, '/');
        }

        // 1) ?ref=<code>
        if (!empty($query['ref'])) {
            return $this->splitCandidate((string) $query['ref']);
        }

        $segs = $path === '' ? [] : explode('/', $path);

        // 2) /a/<code> (Broker) or /b/<code> (Investor)
        if (count($segs) >= 2 && in_array(strtolower($segs[0]), ['a', 'b'], true)) {
            $type = strtolower($segs[0]) === 'a' ? 'Broker' : 'Investor';
            $ref  = $this->resolveShortCode($segs[count($segs) - 1]);
            return [$ref, $ref ? $type : null];
        }

        // 3) A bare candidate (18-char code, 16-digit ref, or a short code)
        if ($segs) {
            $cand = $segs[count($segs) - 1];
            [$ref, $type] = $this->splitCandidate($cand);
            if ($ref !== null) {
                return [$ref, $type];
            }
            // last resort: a short code without an a/b prefix → ref known, type unknown
            return [$this->resolveShortCode($cand), null];
        }

        return [null, null];
    }

    /** Split a raw candidate into [ref16, type] — handles 18-char and 16-digit. */
    private function splitCandidate(string $c): array
    {
        $c = trim($c);
        if (preg_match('/^(\d{16})(br|in)$/i', $c, $m)) {
            return [$m[1], strtolower($m[2]) === 'br' ? 'Broker' : 'Investor'];
        }
        if (preg_match('/^\d{16}$/', $c)) {
            return [$c, null]; // ref known, type unknown
        }
        return [null, null];
    }

    /** Resolve a short_code → the sponsor's 16-digit ref via short_urls.long_url. */
    private function resolveShortCode(string $code): ?string
    {
        $code = trim($code);
        if ($code === '') return null;
        $row = $this->shortUrls->where('short_code', $code)->first();
        $long = $row ? (is_object($row) ? ($row->long_url ?? '') : ($row['long_url'] ?? '')) : '';
        if ($long === '') return null;
        if (strpos($long, '?') !== false) {
            parse_str(explode('?', $long, 2)[1], $q);
            if (!empty($q['ref']) && preg_match('/^\d{16}/', (string) $q['ref'], $m)) {
                return $m[0];
            }
        }
        return null;
    }

    /** Cryptographically-random 16-digit ref_code, unique in users. */
    private function generateUniqueRefCode(int $length = 16): string
    {
        do {
            $code = '';
            for ($i = 0; $i < $length; $i++) {
                $code .= random_int(0, 9);
            }
        } while ($this->users->where('ref_code', $code)->countAllResults() > 0);

        return $code;
    }

    /** Mirror of AuthController::shorten — create the referral short URL row. */
    private function createShortUrl(string $longUrl): void
    {
        try {
            if ($this->shortUrls->where('long_url', $longUrl)->first()) {
                return;
            }
            $this->shortUrls->insert([
                'long_url'   => $longUrl,
                'short_code' => $this->shortUrls->generateUniqueShortCode(),
                'hits'       => 0,
            ]);
        } catch (\Throwable $e) {
            log_message('warning', 'API createShortUrl failed: ' . $e->getMessage());
        }
    }
}
