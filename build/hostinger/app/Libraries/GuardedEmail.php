<?php

namespace App\Libraries;

use CodeIgniter\Email\Email;

/**
 * Email that cannot reach a real inbox outside production.
 *
 * WHY: on dev/staging the database often holds real member addresses, and the
 * SMTP credentials are live. A stray password-reset or notification would then
 * land in a real person's inbox. This subclass intercepts every send() and, when
 * the environment is NOT production, refuses to deliver to any address that is
 * not explicitly allow-listed.
 *
 * Behaviour by environment (ENVIRONMENT from index.php / .env `CI_ENVIRONMENT`):
 *
 *   production   → send normally.
 *   anything else:
 *     - recipients on the allow-list pass through unchanged;
 *     - if a safe "redirect" address is configured, ALL mail is rewritten to
 *       that single inbox so developers can still see it;
 *     - otherwise the send is SUPPRESSED: logged, not delivered, and reported
 *       as FAILED. It returns false because false is the truth, and at least
 *       one caller (PasswordResetService) makes an irreversible decision from
 *       the answer. See the comment on that branch.
 *
 * Configure via .env (or Settings), all optional:
 *   email.testAllowlist = "me@example.com, qa@example.com"
 *   email.testRedirectTo = "devinbox@example.com"
 *
 * With neither set, nothing leaves a non-production box — the safe default.
 */
class GuardedEmail extends Email
{
    /** Apply Windows trust to the actual STARTTLS socket; fsockopen ignores the default context. */
    protected function sendCommand($cmd, $data = '')
    {
        $bundle = ROOTPATH . '.tools/php/certs/windows-roots.pem';
        if ($cmd === 'starttls' && PHP_OS_FAMILY === 'Windows'
            && !ini_get('openssl.cafile') && !ini_get('openssl.capath')
            && is_readable($bundle) && is_resource($this->SMTPConnect)) {
            stream_context_set_option($this->SMTPConnect, 'ssl', 'cafile', $bundle);
            stream_context_set_option($this->SMTPConnect, 'ssl', 'peer_name', $this->SMTPHost);
        }
        return parent::sendCommand($cmd, $data);
    }

    public function send($autoClear = true): bool
    {
        // Production behaves exactly like the stock mailer.
        if (strtolower((string) ENVIRONMENT) === 'production') {
            return parent::send($autoClear);
        }

        // ── Explicit opt-out ────────────────────────────────────────────────
        // Turns the guard off on a non-production box, so mail goes to whatever
        // address it was addressed to. One switch instead of a list nobody
        // wants to maintain.
        //
        // It is deliberately a separate flag rather than "just set
        // CI_ENVIRONMENT=production", because that would also switch off debug
        // output, change the log threshold and hide errors — a lot of unrelated
        // behaviour to change in order to send an email.
        //
        // THE RISK IT REINSTATES: this codebase is regularly tested against
        // restored production dumps, which carry ~91 real members with real
        // addresses. With the guard off, one registration sweep or password
        // reset on such a copy mails real people from a test box. Turn it off
        // on a database of synthetic accounts, not on a copy of production.
        //
        // email.testRedirectTo achieves the same "no list to maintain" result
        // with none of that exposure, and is the better default for staging.
        if ($this->guardDisabled()) {
            log_message('warning', '[MailGuard] DISABLED (email.guardDisabled) — '
                . 'delivering to real recipients from a non-production environment.');

            return parent::send($autoClear);
        }

        $allow    = $this->guardAllowlist();
        $redirect = $this->guardRedirectTo();

        $to  = $this->flatten($this->recipients);
        $cc  = $this->flatten($this->CCArray);
        $bcc = $this->flatten($this->BCCArray);
        $all = array_merge($to, $cc, $bcc);

        // Every recipient already safe (allow-listed) → let it through.
        $unsafe = array_filter($all, fn ($addr) => !in_array(strtolower($addr), $allow, true));
        if (empty($unsafe)) {
            return parent::send($autoClear);
        }

        // A dev catch-all is configured → rewrite ALL recipients to it, so the
        // mail is still visible but only ever reaches the safe inbox.
        if ($redirect !== '') {
            $subject = $this->subject ?? '';
            $this->setTo($redirect);
            $this->CCArray  = [];
            $this->BCCArray = [];
            // Make it obvious in the inbox that recipients were rewritten.
            $this->setSubject('[' . strtoupper((string) ENVIRONMENT) . ' → ' . implode(',', $all) . '] ' . $subject);
            log_message('info', '[MailGuard] redirected email for ' . implode(',', $all) . ' to ' . $redirect);

            return parent::send($autoClear);
        }

        // Default: do not deliver.
        //
        // ── WHY THIS RETURNS FALSE ──────────────────────────────────────────
        // It used to return TRUE, so that callers treating false as an error
        // would not show a failure UI. That is a lie with consequences: the
        // message was not sent, and some callers act on the answer.
        //
        // PasswordResetService is the one that matters. It deliberately emails
        // the new password BEFORE saving it, so that a mail failure leaves the
        // old password working — because a password nobody can be told is a
        // permanent lockout, the admin included, by design. A mailer reporting
        // success it did not achieve walked it straight into exactly that: the
        // password was changed, the email was binned, and the account became
        // unreachable. It happened to a real test member.
        //
        // Reporting the truth costs only an honest "could not send" message on
        // a non-production box, which is accurate — nothing was sent. No caller
        // does anything destructive with false; several become more truthful.
        log_message('warning', '[MailGuard] SUPPRESSED email to ' . implode(',', $all)
            . ' (non-production, no allow-list/redirect). Subject: ' . ($this->subject ?? ''));

        if ($autoClear) {
            $this->clear();
        }

        return false;
    }

    /**
     * Is the guard switched off entirely?
     *
     * Accepts the usual spellings of "yes" so that `= true`, `= 1` and `= on`
     * all work — a guard that silently ignores an admin's attempt to disable it
     * is its own kind of trap.
     */
    private function guardDisabled(): bool
    {
        $raw = (string) (env('email.guardDisabled') ?? '');

        try {
            $s = (new \App\Models\SettingModel())->getSetting('email_guard_disabled');
            if ($s !== null && $s !== '') {
                $raw = $s;
            }
        } catch (\Throwable $e) {
            // settings unavailable — env value stands
        }

        return in_array(strtolower(trim($raw)), ['1', 'true', 'yes', 'on'], true);
    }

    /** Lower-cased allow-list of addresses that may receive mail off-production. */
    private function guardAllowlist(): array
    {
        $raw = (string) (env('email.testAllowlist') ?? '');
        try {
            $s = (new \App\Models\SettingModel())->getSetting('email_test_allowlist');
            if ($s !== null && $s !== '') {
                $raw = $s;
            }
        } catch (\Throwable $e) {
            // settings unavailable — env value stands
        }

        return array_values(array_filter(array_map(
            static fn ($a) => strtolower(trim($a)),
            preg_split('/[,;\s]+/', $raw) ?: []
        )));
    }

    /** A single safe inbox that all off-production mail is rewritten to, if set. */
    private function guardRedirectTo(): string
    {
        $raw = (string) (env('email.testRedirectTo') ?? '');
        try {
            $s = (new \App\Models\SettingModel())->getSetting('email_test_redirect_to');
            if ($s !== null && $s !== '') {
                $raw = $s;
            }
        } catch (\Throwable $e) {
            // settings unavailable — env value stands
        }

        return strtolower(trim($raw));
    }

    /** Normalise CI's recipient arrays (which may be name<addr> strings) to bare addresses. */
    private function flatten($list): array
    {
        $out = [];
        foreach ((array) $list as $entry) {
            if (preg_match('/<([^>]+)>/', (string) $entry, $m)) {
                $out[] = strtolower(trim($m[1]));
            } elseif (trim((string) $entry) !== '') {
                $out[] = strtolower(trim((string) $entry));
            }
        }

        return $out;
    }
}
