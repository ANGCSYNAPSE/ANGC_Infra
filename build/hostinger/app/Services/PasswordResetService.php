<?php namespace App\Services;

use App\Models\UserModel;
use App\Models\ActivityLogModel;

/**
 * Admin-initiated password reset: generate a new password and email it to the
 * member. The admin never sees it.
 *
 * ── THE ADMIN NEVER LEARNS THE PASSWORD ─────────────────────────────────────
 * The generated string exists in one local variable, goes into one email, and
 * is never returned to the caller, put in a flash message, written to a log, or
 * included in any response. reset() returns only whether it worked. That is the
 * whole point: an admin who can read a member's password can act as them, and
 * nothing in the audit trail would distinguish the two.
 *
 * It is sent only to the address already on the member's record. An
 * admin-supplied destination would make this an account-takeover tool.
 *
 * ── EMAIL FIRST, THEN SAVE ──────────────────────────────────────────────────
 * The order matters more than it looks. If the password were saved first and
 * the mail then failed — bad SMTP credentials, a bounce, a typo'd address — the
 * member would be locked out of an account whose new password nobody knows, and
 * the admin would have no way to recover it because they cannot see it either.
 *
 * So the mail is sent first and the hash is written ONLY if it was accepted for
 * delivery. A failure leaves the old password working, which is always the
 * safer end state.
 */
class PasswordResetService
{
    /**
     * Length of the generated password. Long enough that the character set
     * hardly matters; short enough to be retyped from an email by hand.
     */
    private const LENGTH = 14;

    protected UserModel $users;
    protected ActivityLogModel $activityLog;

    public function __construct()
    {
        $this->users       = new UserModel();
        $this->activityLog = new ActivityLogModel();
    }

    /**
     * Generate a password that is strong and still transcribable.
     *
     * Deliberately excludes the characters people mistake for each other when
     * copying from an email — O/0, l/1/I — because the whole delivery mechanism
     * here is "read it and type it in".
     *
     * random_int() is the CSPRNG; rand()/mt_rand() would be predictable enough
     * to matter for something that grants account access.
     */
    public function generate(int $length = self::LENGTH): string
    {
        $upper   = 'ABCDEFGHJKMNPQRSTUVWXYZ';     // no I, L, O
        $lower   = 'abcdefghijkmnopqrstuvwxyz';   // no l
        $digits  = '23456789';                    // no 0, 1
        $symbols = '@#$%&*!?';

        $all = $upper . $lower . $digits . $symbols;

        // Guarantee one of each class, so the result always satisfies a policy
        // that requires them, then fill the rest at random.
        $out = [
            $upper[random_int(0, strlen($upper) - 1)],
            $lower[random_int(0, strlen($lower) - 1)],
            $digits[random_int(0, strlen($digits) - 1)],
            $symbols[random_int(0, strlen($symbols) - 1)],
        ];
        for ($i = count($out); $i < $length; $i++) {
            $out[] = $all[random_int(0, strlen($all) - 1)];
        }

        // Fisher-Yates with random_int: without a shuffle the first four
        // positions would always be upper/lower/digit/symbol in that order.
        for ($i = count($out) - 1; $i > 0; $i--) {
            $j = random_int(0, $i);
            [$out[$i], $out[$j]] = [$out[$j], $out[$i]];
        }

        return implode('', $out);
    }

    /**
     * Reset a member's password and email it to them.
     *
     * @return array{ok: bool, message: string}
     *         The message is safe to show an admin — it never contains the
     *         password.
     */
    public function reset(int $userId, int $actorId): array
    {
        // Every attempt is recorded, including the ones that go nowhere. An
        // admin repeatedly trying to reset an account would otherwise leave no
        // trace at all, which is exactly the pattern worth being able to see.
        $user = $this->users->find($userId);
        if (!$user) {
            $this->log($actorId, $userId,
                'Password reset ATTEMPTED for user id ' . $userId . ' — no such member');
            return ['ok' => false, 'message' => 'That member no longer exists.'];
        }

        $name  = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')) ?: 'Member';
        $email = trim((string) ($user['email'] ?? ''));
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            // Nothing is changed: a password nobody can be told is a lockout.
            $this->log($actorId, $userId,
                'Password reset REFUSED for ' . $name . ' — no valid email on record, password unchanged');
            return ['ok' => false, 'message' =>
                'This member has no valid email address on record, so a new password cannot be sent. '
                . 'Their current password is unchanged.'];
        }

        $password = $this->generate();

        // ── Send BEFORE saving ──────────────────────────────────────────────
        // If this fails after the hash was written, the member is locked out of
        // an account whose password nobody — including the admin — can recover.
        //
        // Wrapped because PHP puts function ARGUMENTS in exception backtraces.
        // An exception thrown anywhere inside the mailer would carry the
        // plaintext in its trace, and in a non-production environment CI4
        // renders that trace to the screen — handing the admin the very
        // password this whole class exists to keep from them. Catching here
        // means the password's stack frame never reaches a renderer.
        //
        // Belt and braces: set zend.exception_ignore_args=1 in php.ini so no
        // trace anywhere records arguments.
        try {
            $sent = (new EmailService())->sendNewPasswordEmail($email, $name, $password);
        } catch (\Throwable $e) {
            // Deliberately does NOT include $e->getTraceAsString() — that is the
            // thing carrying the password.
            log_message('error', '[PasswordReset] mailer threw for user ' . $userId
                . ': ' . $e->getMessage());
            $sent = false;
        }

        if (!$sent) {
            $this->log($actorId, $userId,
                'Password reset FAILED (email not accepted) for ' . $name . ' — password unchanged');
            return ['ok' => false, 'message' =>
                'The email could not be sent, so the password was NOT changed and the member can '
                . 'still sign in as before. Check the mail settings and try again.'];
        }

        // Plaintext in; UserModel::hashPassword() hashes it on beforeUpdate.
        $saved = $this->users->update($userId, ['password' => $password]);

        // Overwrite the local copy as soon as it is no longer needed. Modest,
        // but it keeps the plaintext out of anything that dumps memory or the
        // request context from here on.
        $password = str_repeat('*', self::LENGTH);
        unset($password);

        if (!$saved) {
            $this->log($actorId, $userId,
                'Password reset FAILED (database) for ' . $name . ' — email already sent');
            return ['ok' => false, 'message' =>
                'The new password was emailed but could not be saved, so the member should keep '
                . 'using their old one. Please try again.'];
        }

        $this->log($actorId, $userId, 'Password reset and emailed to ' . $name . ' <' . $email . '>');

        return ['ok' => true, 'message' =>
            'A new password has been emailed to ' . esc($name) . ' at ' . esc($email) . '. '
            . 'It is not shown here — nobody but the member can see it.'];
    }

    /**
     * Audit row. Records who did it, to whom, and when — never the password.
     *
     * ActivityLogModel::logActivity() reads the session and the user agent, so
     * it only works inside a web request. This is normally called from one, but
     * an audit trail that silently vanishes in any other context is worse than
     * useless — so a failure falls back to writing the row directly, the same
     * way the cron commands do.
     */
    private function log(int $actorId, int $targetUserId, string $action): void
    {
        try {
            $this->activityLog->logActivity($action, 'auth', $targetUserId, $actorId ?: null);
        } catch (\Throwable $e) {
            // Fall back to a direct insert rather than losing the record.
            try {
                $this->activityLog->db->table('activity_logs')->insert([
                    'user_id'    => $actorId ?: null,
                    'action'     => mb_substr($action, 0, 255),
                    'error_msg'  => null,
                    'module'     => 'auth',
                    'record_id'  => $targetUserId,
                    'ip_address' => 'SYSTEM',
                    'user_agent' => 'PasswordResetService',
                ]);
            } catch (\Throwable $inner) {
                // An audit failure must not swallow the outcome of the reset.
                log_message('error', '[PasswordReset] audit write failed: ' . $inner->getMessage());
            }
        }
    }
}
