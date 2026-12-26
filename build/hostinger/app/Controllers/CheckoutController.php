<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\RoleModel;

/**
 * Buying is for registered members only: /buy sends visitors to log in. This controller also finishes the
 * accounts that were started before that rule (emailed link, password, profile checklist).
 */
class CheckoutController extends BaseController
{
    protected $userModel;
    protected $roleModel;
    protected $helpers = ['form', 'url'];

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->roleModel = new RoleModel();
    }

    /** GET /buy or /buy/{projectId}: members go to the purchase page, everyone else logs in first. */
    public function start($projectId = null)
    {
        if ($this->session->get('isLoggedIn')) {
            return redirect()->to('properties/purchase' . ($projectId ? '?project=' . (int) $projectId : ''));
        }

        return redirect()->to('login')->with('error',
            'Please log in to buy a plot. New members join through the invitation link from their referrer.');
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

        $user = $this->userModel->findByLinkToken($token);
        if (! $user) {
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

        if ($email !== '' && ! \App\Services\LoginThrottle::mayEmail('link', $email, $this->request->getIPAddress())) {
            return redirect()->to('complete-profile')->with('error', \App\Services\LoginThrottle::MAIL_MESSAGE);
        }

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
                'token'            => \App\Models\UserModel::linkHash($token),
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

        $this->session->regenerate(true);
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
}
