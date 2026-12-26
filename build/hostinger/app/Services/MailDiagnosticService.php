<?php namespace App\Services;

use App\Models\SettingModel;

/**
 * Reports the mail configuration that is ACTUALLY in effect, and where each
 * value came from.
 *
 * Written because "the settings look right" is not the same as "these are the
 * settings being used". Three layers feed \Config\Email, each overriding the
 * one before:
 *
 *     provider preset  >  settings table  >  .env  >  code defaults
 *
 * so a correct value in .env can be silently overridden by a stale row in the
 * settings table, and no screen shows you that. Mail then leaves by a route
 * nobody chose, or does not leave at all, while the send is recorded a success.
 *
 * ── NEVER RETURNS A SECRET ──────────────────────────────────────────────────
 * Passwords and API keys are reported as a LENGTH, never a value. This is read
 * by an admin over the web; a diagnostic that prints the credential it is
 * diagnosing is a credential-disclosure page. Length is enough to tell "unset"
 * from "set" from "truncated", which is all the question ever needs.
 *
 * One implementation, two front ends: `php spark email:diagnose` and
 * Settings → Email → Diagnostics both render what this returns.
 */
class MailDiagnosticService
{
    /** Settings-table key -> Config\Email property. */
    public const SETTING_MAP = [
        'email_protocol'      => 'protocol',
        'email_smtp_host'     => 'SMTPHost',
        'email_smtp_user'     => 'SMTPUser',
        'email_smtp_pass'     => 'SMTPPass',
        'email_smtp_port'     => 'SMTPPort',
        'email_smtp_crypto'   => 'SMTPCrypto',
        'email_from_address'  => 'fromEmail',
        'email_from_name'     => 'fromName',
    ];

    /**
     * @return array{
     *   config: array<string,string>,
     *   protocol_ok: bool,
     *   settings: list<array{key:string,value:string,overridden:bool}>,
     *   provider: ?array{name:string,key_len:int},
     *   has_settings_rows: bool,
     *   logging: array{threshold:int,path:string,exists:bool,writable:bool,files:int}
     * }
     */
    public function report(): array
    {
        $c = config('Email');

        $out = [
            'config' => [
                'protocol'   => (string) $c->protocol,
                'SMTPHost'   => (string) $c->SMTPHost,
                'SMTPUser'   => (string) $c->SMTPUser,
                // Length only — never the credential itself.
                'SMTPPass'   => $c->SMTPPass === '' ? '(EMPTY)' : '(' . strlen($c->SMTPPass) . ' chars)',
                'SMTPPort'   => (string) $c->SMTPPort,
                'SMTPCrypto' => (string) $c->SMTPCrypto,
                'fromEmail'  => (string) $c->fromEmail,
                'fromName'   => (string) $c->fromName,
            ],
            // The value most worth shouting about: everything else can be
            // perfect and mail still never reaches the provider if this is not
            // smtp. mail()/sendmail report success as soon as the LOCAL queue
            // accepts the message, so sends are logged as sent and then dropped
            // downstream for failing SPF/DKIM.
            'protocol_ok'       => $c->protocol === 'smtp',
            'settings'          => [],
            'provider'          => null,
            'has_settings_rows' => false,
            'logging'           => $this->logging(),
            'guard'             => $this->guard(),
        ];

        // EMAIL_USER + EMAIL_PASS win over every settings row (see Config/Email.php), so those rows are not in charge.
        if (trim((string) env('EMAIL_USER')) !== '' && trim((string) (env('EMAIL_PASS') ?? env('EMAIL_PASSWORD'))) !== '') {
            return $out;
        }

        try {
            $m = new SettingModel();

            $provider = trim((string) ($m->getSetting('email_provider') ?? ''));
            if ($provider !== '' && $provider !== 'smtp' && $provider !== 'zeptomail') {
                $out['provider'] = [
                    'name'    => $provider,
                    'key_len' => strlen(trim((string) ($m->getSetting('email_api_key') ?? ''))),
                ];
                $out['has_settings_rows'] = true;
            }

            foreach (self::SETTING_MAP as $key => $prop) {
                $val = $m->getSetting($key);
                if ($val === null || $val === '') {
                    continue;
                }
                $out['has_settings_rows'] = true;

                $isSecret = str_contains($key, 'pass');
                $out['settings'][] = [
                    'key'   => $key,
                    'value' => $isSecret ? '(' . strlen($val) . ' chars)' : $val,
                    // A row that disagrees with the effective value was beaten
                    // by the provider preset; a row that matches is in charge.
                    'overridden' => !$isSecret && (string) $c->{$prop} !== (string) $val,
                ];
            }
        } catch (\Throwable $e) {
            log_message('error', '[MailDiagnostic] settings unreadable: ' . $e->getMessage());
        }

        return $out;
    }

    /**
     * The mail guard — the single most important thing on this page.
     *
     * App\Libraries\GuardedEmail replaces the mailer outside production and, by
     * default, DISCARDS every message while returning true. That is deliberate:
     * staging databases hold real member addresses next to live SMTP
     * credentials, so an unguarded password-reset lands in a real inbox.
     *
     * But it is invisible from every other angle. The configuration reads
     * perfect, the SMTP login succeeds, the send is recorded as sent, and
     * nothing is delivered — because nothing was ever transmitted. Diagnosing
     * that from the outside means ruling out DNS, the provider's suppression
     * list and the provider's activity feed first, all of which look normal
     * because the provider never saw the message.
     *
     * So it is reported here, first and loudest.
     */
    private function guard(): array
    {
        $isProduction = strtolower((string) ENVIRONMENT) === 'production';

        $allowRaw    = (string) (env('email.testAllowlist') ?? '');
        $redirect    = trim((string) (env('email.testRedirectTo') ?? ''));
        $disabledRaw = (string) (env('email.guardDisabled') ?? '');

        try {
            $m = new SettingModel();
            foreach ([
                ['email_test_allowlist', 'allow'],
                ['email_test_redirect_to', 'redirect'],
                ['email_guard_disabled', 'disabled'],
            ] as [$key, $which]) {
                $v = $m->getSetting($key);
                if ($v === null || $v === '') {
                    continue;
                }
                if ($which === 'allow') {
                    $allowRaw = $v;
                } elseif ($which === 'redirect') {
                    $redirect = trim($v);
                } else {
                    $disabledRaw = $v;
                }
            }
        } catch (\Throwable $e) {
            // Settings unavailable — the .env values stand.
        }

        $disabled = in_array(strtolower(trim($disabledRaw)), ['1', 'true', 'yes', 'on'], true);

        $allow = array_values(array_filter(array_map(
            static fn ($a) => strtolower(trim($a)),
            explode(',', $allowRaw)
        )));

        if ($isProduction) {
            $effect = 'delivering';   // guard is inert
        } elseif ($disabled) {
            $effect = 'disabled';     // switched off: real recipients, off production
        } elseif ($redirect !== '') {
            $effect = 'redirecting';  // everything to one inbox
        } elseif ($allow !== []) {
            $effect = 'allowlist';    // listed addresses only
        } else {
            $effect = 'suppressing';  // nothing leaves at all
        }

        return [
            'environment' => (string) ENVIRONMENT,
            'active'      => !$isProduction && !$disabled,
            'allowlist'   => $allow,
            'redirect'    => $redirect,
            'disabled'    => $disabled,
            'effect'      => $effect,
        ];
    }

    /**
     * Logging health. A dead log directory is why "there are no logs to look
     * at" — every log_message() in the mail path is being thrown away, which
     * removes the evidence you would otherwise diagnose from.
     */
    private function logging(): array
    {
        $dir = WRITEPATH . 'logs';

        return [
            'threshold' => (int) config('Logger')->threshold,
            'path'      => $dir,
            'exists'    => is_dir($dir),
            'writable'  => is_dir($dir) && is_writable($dir),
            'files'     => is_dir($dir) ? count(glob($dir . '/log-*.log') ?: []) : 0,
        ];
    }

    /**
     * Send a real test message and report exactly what happened to it.
     *
     * This exists because the two failure modes are indistinguishable from the
     * outside: a suppressed message and a delivered one both return true and
     * both log "Sent". The difference is only visible in the SMTP transcript —
     * a suppressed send never opens a session, so there is nothing in it.
     *
     * So the transcript IS the answer, and it is reported verbatim:
     *
     *   ~12 bytes, no SMTP commands  -> the guard discarded it
     *   a few hundred bytes with a
     *   "queued as" id               -> the provider accepted it, and that id
     *                                   is what to search for in their console
     *
     * Uses a NON-shared mailer so a test cannot inherit or leave behind state
     * belonging to real mail in the same request.
     *
     * @return array{
     *   to:string, ok:bool, delivered:bool, queued_id:?string,
     *   transcript:string, bytes:int
     * }
     */
    public function sendTest(string $to): array
    {
        $email = \Config\Services::email(null, false);
        $email->initialize(config('Email'));

        $email->setFrom(config('Email')->fromEmail, config('Email')->fromName);
        $email->setTo($to);
        $email->setSubject('Test message from ' . (string) ENVIRONMENT . ' — ' . date('Y-m-d H:i:s'));
        $email->setMessage(
            "This is a diagnostic test message from the Nivara Grand application.\n\n"
            . "Environment: " . (string) ENVIRONMENT . "\n"
            . "Sent at:     " . date('Y-m-d H:i:s') . "\n\n"
            . "If you are reading this, mail delivery is working.\n"
        );

        // send(false) so the transcript survives — send() clears its own debug
        // state on success, which is why every "Sent" row in activity_logs
        // recorded an empty <pre></pre>.
        $ok         = $email->send(false);
        $transcript = $email->printDebugger(['headers']);
        $email->clear();

        // A session was actually opened only if SMTP commands were exchanged.
        // The guard returns true without transmitting, so "ok" alone proves
        // nothing.
        $delivered = str_contains($transcript, 'from:') || str_contains($transcript, 'data:');

        $queuedId = null;
        if (preg_match('/queued as ([A-Za-z0-9_\-\.]+)/i', $transcript, $m)) {
            $queuedId = $m[1];
        }

        return [
            'to'         => $to,
            'ok'         => (bool) $ok,
            'delivered'  => $delivered,
            'queued_id'  => $queuedId,
            'transcript' => $transcript,
            'bytes'      => strlen($transcript),
        ];
    }

    /**
     * Opens the SMTP session and authenticates, then quits.
     *
     * Deliberately stops before DATA: this answers "are these credentials
     * accepted" without mailing anybody. Every step is reported so a failure
     * says WHICH step failed — connect, TLS, or auth are three different
     * problems with three different fixes.
     *
     * @return array{ok:bool, steps:list<array{step:string,detail:string,ok:bool}>}
     */
    public function connect(int $timeout = 15): array
    {
        $c     = config('Email');
        $steps = [];
        $add   = static function (string $s, string $d, bool $ok) use (&$steps) {
            $steps[] = ['step' => $s, 'detail' => $d, 'ok' => $ok];
        };

        if ($c->protocol !== 'smtp') {
            $add('protocol', 'Skipped — protocol is "' . $c->protocol . '", there is no SMTP server to test.', false);
            return ['ok' => false, 'steps' => $steps];
        }

        $fp = @stream_socket_client("tcp://{$c->SMTPHost}:{$c->SMTPPort}", $errNo, $errStr, $timeout);
        if (!$fp) {
            $add('connect', "FAILED to {$c->SMTPHost}:{$c->SMTPPort} — {$errStr}. "
                . 'Usually outbound SMTP blocked by the host, or a wrong hostname/port.', false);
            return ['ok' => false, 'steps' => $steps];
        }
        stream_set_timeout($fp, $timeout);

        $read = static function () use ($fp): string {
            $line = '';
            while (($l = fgets($fp, 1024)) !== false) {
                $line .= $l;
                if (strlen($l) < 4 || $l[3] !== '-') {
                    break;
                }
            }
            return trim($line);
        };

        $add('connect', "{$c->SMTPHost}:{$c->SMTPPort} open", true);
        $add('banner', $read(), true);

        fwrite($fp, "EHLO diagnose.local\r\n");
        $read();

        if ($c->SMTPCrypto === 'tls') {
            fwrite($fp, "STARTTLS\r\n");
            $add('starttls', $read(), true);

            // PHP on Windows does not always inherit the Windows certificate
            // store. Use the same generated CA bundle as GuardedEmail so the
            // diagnostic measures the application's real SMTP path instead of
            // failing locally before authentication.
            $bundle = ROOTPATH . '.tools/php/certs/windows-roots.pem';
            if (PHP_OS_FAMILY === 'Windows'
                && !ini_get('openssl.cafile') && !ini_get('openssl.capath')
                && is_readable($bundle)) {
                stream_context_set_option($fp, 'ssl', 'cafile', $bundle);
                stream_context_set_option($fp, 'ssl', 'peer_name', $c->SMTPHost);
            }
            if (!stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                $add('tls', 'Negotiation FAILED', false);
                fclose($fp);
                return ['ok' => false, 'steps' => $steps];
            }
            $add('tls', 'ok', true);
            fwrite($fp, "EHLO diagnose.local\r\n");
            $read();
        }

        if ($c->SMTPUser === '' || $c->SMTPPass === '') {
            $add('auth', 'No credentials configured — cannot authenticate.', false);
            fwrite($fp, "QUIT\r\n");
            fclose($fp);
            return ['ok' => false, 'steps' => $steps];
        }

        fwrite($fp, "AUTH LOGIN\r\n");
        $read();
        fwrite($fp, base64_encode($c->SMTPUser) . "\r\n");
        $read();
        fwrite($fp, base64_encode($c->SMTPPass) . "\r\n");
        $auth = $read();

        $ok = str_starts_with($auth, '235');
        $add('auth', $ok ? 'ACCEPTED' : 'REJECTED — ' . $auth
            . ' (the username/key in use is not valid for this server)', $ok);

        if ($ok) {
            fwrite($fp, "MAIL FROM:<{$c->fromEmail}>\r\n");
            $from = $read();
            $sOk  = str_starts_with($from, '250');
            $add('sender', $sOk ? 'ACCEPTED (' . $c->fromEmail . ')' : 'REJECTED — ' . $from, $sOk);
            $ok = $sOk;
        }

        fwrite($fp, "QUIT\r\n");
        fclose($fp);

        return ['ok' => $ok, 'steps' => $steps];
    }
}
