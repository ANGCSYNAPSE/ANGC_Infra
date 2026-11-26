<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\ProjectModel;
use App\Models\RoleModel;
use App\Models\RankModel;

/**
 * P1b — "checkout-first, register-later" entry.
 *
 * A buyer starts with just name / email / mobile / referral + a project. Because
 * every payment attaches to a user id, this creates a PROVISIONAL user
 * (verified = 0, email_conf = 0, no usable password) and drops them into the
 * normal purchase flow. They complete PAN/Aadhaar/bank/KYC afterwards.
 *
 * Guards (see MULTI_PROJECT_READINESS.md §12):
 *   - a referral is REQUIRED (every sale stays inside a sponsor's downline)
 *   - email/mobile are UNIQUE → an existing member is sent to login, never duplicated
 *   - the account stays incomplete, so the existing KYC gates keep withdrawals,
 *     credit-note issuance, income-offset and refunds locked.
 */
class CheckoutController extends BaseController
{
    protected $userModel;
    protected $projectModel;
    protected $roleModel;
    protected $rankModel;
    protected $helpers = ['form', 'url'];

    public function __construct()
    {
        $this->userModel    = new UserModel();
        $this->projectModel = new ProjectModel();
        $this->roleModel    = new RoleModel();
        $this->rankModel    = new RankModel();
    }

    /** GET /buy or /buy/{projectId} — the lite form. */
    public function start($projectId = null)
    {
        // Already a member? Skip straight to the normal purchase flow.
        if ($this->session->get('isLoggedIn')) {
            return redirect()->to('properties/purchase' . ($projectId ? '?project=' . (int) $projectId : ''));
        }

        $selected = $projectId ? $this->projectModel->find((int) $projectId) : null;

        return view('checkout/start', [
            'projects' => $this->projectModel->findAll(),
            'selected' => $selected,
            'ref'      => trim((string) ($this->request->getGet('ref') ?? '')),
        ]);
    }

    /** POST /buy/begin — validate, de-duplicate, create the provisional user. */
    public function begin()
    {
        if ($this->session->get('isLoggedIn')) {
            return redirect()->to('properties/purchase');
        }

        $rules = [
            'first_name' => 'required|min_length[2]|max_length[100]',
            'last_name'  => 'permit_empty|max_length[100]',
            'email'      => 'required|valid_email',
            'mobile'     => 'required|min_length[10]|max_length[15]',
            'sponsor'    => 'required|min_length[16]',
            'project_id' => 'required|is_natural_no_zero',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('error', implode(' ', $this->validator->getErrors()));
        }

        $email     = trim((string) $this->request->getPost('email'));
        $mobile    = preg_replace('/\D/', '', (string) $this->request->getPost('mobile'));
        $projectId = (int) $this->request->getPost('project_id');

        // The project must exist (mirrors the P0-1 server guard).
        if (! $this->projectModel->find($projectId)) {
            return redirect()->back()->withInput()->with('error', 'Please select a valid project.');
        }

        // ── Referral is required. The code is <ref_code> optionally suffixed
        // with 'br'/'in' (the existing invite-link format). ──
        $raw        = strtoupper(trim((string) $this->request->getPost('sponsor')));
        $sponsorRef = $raw;
        if (in_array(strtolower(substr($raw, -2)), ['br', 'in'], true)) {
            $sponsorRef = substr($raw, 0, -2);
        }
        if (! $this->userModel->where('ref_code', $sponsorRef)->first()) {
            return redirect()->back()->withInput()
                ->with('error', 'That referral code is not valid. Please check the code with the person who referred you.');
        }

        // ── De-duplicate: email + mobile are UNIQUE. An existing member must log
        // in (never create a second account — that would also 1062 on insert). ──
        $existing = $this->userModel
            ->groupStart()->where('email', $email)->orWhere('mobile', $mobile)->groupEnd()
            ->first();
        if ($existing) {
            return redirect()->to('login')
                ->with('error', 'An account already exists with that email or mobile number. Please log in to continue your purchase.');
        }

        $role = $this->roleModel->where('name', 'User')->first();
        $rank = $this->rankModel->getLowestRank();
        if (! $role || ! $rank) {
            log_message('error', 'P1b: default role or rank missing — cannot create provisional user.');
            return redirect()->back()->withInput()
                ->with('error', 'Sign-up is temporarily unavailable. Please contact support.');
        }

        $userData = [
            'first_name'      => trim((string) $this->request->getPost('first_name')),
            'last_name'       => trim((string) $this->request->getPost('last_name')),
            'email'           => $email,
            'mobile'          => $mobile,
            // Placeholder only — unusable until the buyer sets one via the
            // magic link / OTP in P1b-2. Hashed by the model's beforeInsert hook.
            'password'        => bin2hex(random_bytes(16)) . 'Aa1!',
            'ref_code'        => $this->generateRefCode(16),
            'sponsor_id'      => $sponsorRef,
            'role_id'         => $role['id'],
            'rank_id'         => $rank->rank_id,
            'broker_investor' => 'Investor',
            'status'          => 'active',
            'whatsapp_allow'  => '1',
            'verified'        => 0,   // profile incomplete → KYC gates stay closed
            'email_conf'      => 0,   // verified during profile completion
            'entity_type'     => 'Individual',
            'last_ip'         => $this->request->getIPAddress(),
        ];

        try {
            // Keep the returned id: the registration notification inserts rows too, so a later insertID()
            // can be another row's id and sign the visitor in as that user.
            $userId = $this->userModel->insert($userData, true);
            if (! $userId) {
                throw new \RuntimeException('Insert refused: ' . implode(' ', $this->userModel->errors()));
            }
        } catch (\Throwable $e) {
            $dup = $this->duplicateFieldMessage($e);
            if ($dup === null) {
                log_message('error', 'P1b provisional signup failed: ' . $e->getMessage());
            }
            return redirect()->back()->withInput()
                ->with('error', $dup ?? 'We could not start your purchase. Please try again.');
        }

        $user = $this->userModel->find($userId);

        // Checkout session so the existing purchase flow runs unchanged. The
        // account is provisional: `verified = 0` keeps every money-out gate shut.
        $this->loginUser($user);

        // P1b-2: email a magic link straight away so the buyer can always get
        // back in (they have no password yet). Failure must not break checkout.
        $this->issueAccessLink($user);

        log_message('info', "P1b: provisional investor #{$user['id']} created (sponsor {$sponsorRef}, project {$projectId}).");

        return redirect()->to('properties/purchase?project=' . $projectId);
    }

    /**
     * P1b-2 — magic link. GET /complete-profile/{token}
     * Validates the one-time token, signs the buyer in and sends them to the
     * profile page (where `verified = 0` users are already asked to finish).
     */
    public function resume($token = null)
    {
        if (! $token) {
            return redirect()->to('complete-profile');
        }

        $user = $this->userModel->where('token', $token)->first();
        if (! $user || empty($user['token_expires_at']) || strtotime($user['token_expires_at']) < time()) {
            return redirect()->to('complete-profile')
                ->with('error', 'That link is invalid or has expired. Enter your email below and we will send you a fresh one.');
        }

        // One-time use — burn the token immediately. Clicking the link proves the
        // buyer controls that mailbox, so mark the email confirmed; otherwise a
        // later normal login would be bounced to /verification/required.
        $this->userModel->update($user['id'], [
            'token'            => null,
            'token_expires_at' => null,
            'email_conf'       => 1,
        ]);
        $user['email_conf'] = 1;

        $this->loginUser($user);

        if ((int) $user['verified'] >= 3) {
            return redirect()->to('/dashboard')->with('success', 'Welcome back.');
        }

        return redirect()->to('complete-profile/setup')
            ->with('success', 'Welcome back — a few steps left to activate your account.');
    }

    /**
     * P1b-3 — the guided "finish your account" checklist.
     * GET /complete-profile/setup
     */
    public function setup()
    {
        if (! $this->session->get('isLoggedIn')) {
            return redirect()->to('complete-profile')
                ->with('error', 'Please use your secure link to continue.');
        }

        $user = $this->userModel->find($this->session->get('user_id'));
        if (! $user) {
            return redirect()->to('/logout');
        }

        $db = \Config\Database::connect();

        return view('checkout/setup', [
            'user'        => $user,
            'passwordSet' => (bool) $this->session->get('password_set'),
            'canSetPass'  => (bool) $this->session->get('can_set_password'),
            'hasPan'      => ! empty($user['pancard']),
            'hasAadhaar'  => ! empty($user['aadhar']),
            // NOTE: the userbank table keys on `id_user` (not user_id).
            'hasBank'      => $db->table('userbank')->where('id_user', $user['id'])->countAllResults() > 0,
            'bankVerified' => $db->table('userbank')->where('id_user', $user['id'])->where('is_verified', 1)->countAllResults() > 0,
        ]);
    }

    /**
     * P1b-3 — set the first password. No "current password" is required because
     * the buyer never had one: they arrived either from their own checkout
     * session or through a one-time emailed link. Only offered while the
     * account is still provisional (verified < 3).
     * POST /complete-profile/password
     */
    public function savePassword()
    {
        if (! $this->session->get('isLoggedIn') || ! $this->session->get('can_set_password')) {
            return redirect()->to('complete-profile')
                ->with('error', 'Please use your secure link to set a password.');
        }

        $rules = [
            'password' => [
                'label' => 'Password',
                'rules' => 'required|min_length[8]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*])[A-Za-z\d!@#$%^&*]{8,}$/]',
                'errors' => [
                    'min_length'  => 'Your password must be at least 8 characters long.',
                    'regex_match' => 'Use at least one uppercase letter, one lowercase letter, a number and a special character (!@#$%^&*).',
                ],
            ],
            'password_confirm' => 'required|matches[password]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->to('complete-profile/setup')
                ->with('error', implode(' ', $this->validator->getErrors()));
        }

        $userId = (int) $this->session->get('user_id');
        // UserModel::hashPassword runs on beforeUpdate, so pass the plain value.
        $this->userModel->update($userId, ['password' => $this->request->getPost('password')]);

        $this->session->set(['password_set' => true, 'can_set_password' => false]);
        log_message('info', "P1b-3: password set for user #{$userId}.");

        return redirect()->to('complete-profile/setup')
            ->with('success', 'Password saved. You can now log in with your email and password.');
    }

    /** GET /complete-profile — ask for the email to re-send the link. */
    public function resendForm()
    {
        return view('checkout/resume');
    }

    /**
     * POST /complete-profile/send — re-issue the magic link.
     * Always reports the same message so the form cannot be used to discover
     * which emails have accounts.
     */
    public function resendLink()
    {
        $email  = trim((string) $this->request->getPost('email'));
        $generic = 'If a matching account was found, we have sent a secure link to that email address.';

        if ($email !== '') {
            $user = $this->userModel->where('email', $email)->first();
            if ($user) {
                $this->issueAccessLink($user);
            }
        }

        return redirect()->to('complete-profile')->with('success', $generic);
    }

    /**
     * Generate a one-time token (7 days) and email the "complete your profile"
     * link. Mirrors the existing password-reset token mechanism.
     */
    private function issueAccessLink(array $user): bool
    {
        try {
            $token = bin2hex(random_bytes(32));
            $this->userModel->update($user['id'], [
                'token'            => $token,
                'token_expires_at' => date('Y-m-d H:i:s', strtotime('+7 days')),
            ]);

            $mail = \Config\Services::email();
            $mail->setFrom(config('Email')->fromEmail, config('Email')->fromName ?: 'Nivara Grand');
            $mail->setTo($user['email']);
            $mail->setSubject('Complete your Nivara Grand profile');
            $mail->setMailType('html');
            $mail->setMessage(view('emails/complete_profile_email', [
                'name' => trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')),
                'link' => base_url('complete-profile/' . $token),
            ]));

            return (bool) $mail->send();
        } catch (\Throwable $e) {
            log_message('error', 'P1b: complete-profile link failed for user ' . ($user['id'] ?? '?') . ': ' . $e->getMessage());
            return false;
        }
    }

    /** Sign a member in (shared by the lite checkout and the magic link). */
    private function loginUser(array $user): void
    {
        $role = $this->roleModel->find($user['role_id']);

        $this->session->set([
            'user_id'         => $user['id'],
            'name'            => trim($user['first_name'] . ' ' . $user['last_name']),
            'email'           => $user['email'],
            'mobile'          => $user['mobile'],
            'ref'             => $user['ref_code'],
            'picture'         => $user['picture'] ?? null,
            'role_id'         => $user['role_id'],
            'role_name'       => $role['name'] ?? 'User',
            'profile_upd'     => $user['profile_upd'] ?? '0',
            'verified'        => $user['verified'],
            'sponsor'         => $user['sponsor_id'],
            'isLoggedIn'      => true,
            'isAdmin'         => false,
            'rank_id'         => $user['rank_id'],
            'broker_investor' => $user['broker_investor'],
            'user_kind'       => $user['user_kind'] ?? 'member',
            'provisional'     => ((int) $user['verified'] < 3),
            // P1b-3: a provisional buyer never chose a password, so allow them to
            // set a first one in this session (no "current password" to supply).
            'can_set_password' => ((int) $user['verified'] < 3),
        ]);
    }

    /** A unique 16-digit referral code for the new member (mirrors registration). */
    private function generateRefCode(int $length = 16): string
    {
        do {
            $ref = '';
            for ($i = 0; $i < $length; $i++) {
                $ref .= random_int(0, 9);
            }
        } while ($this->userModel->where('ref_code', $ref)->first());

        return $ref;
    }
}
