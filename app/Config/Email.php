<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Email extends BaseConfig
{
    public string $fromEmail  = 'angcinfra@gmail.com';
    public string $fromName   = 'Nivara Grand';
    public string $recipients = '';

    /**
     * The "user agent"
     */
    public string $userAgent = 'CodeIgniter';

    /**
     * The mail sending protocol: mail, sendmail, smtp
     */
    public string $protocol = 'smtp';

    /**
     * The server path to Sendmail.
     */
    public string $mailPath = '/usr/sbin/sendmail';

    /**
     * SMTP Server Hostname
     */
    public string $SMTPHost = 'smtp.gmail.com';

    /**
     * SMTP Username
     */
    public string $SMTPUser = 'angcinfra@gmail.com';

    /**
     * SMTP Password.
     * No secret in code — supplied by .env as EMAIL_PASS (see the constructor below).
     */
    public string $SMTPPass = '';

    /**
     * SMTP Port
     */
    public int $SMTPPort = 587;

    /**
     * SMTP Timeout (in seconds)
     */
    public int $SMTPTimeout = 15;

    /**
     * Enable persistent SMTP connections
     */
    public bool $SMTPKeepAlive = false;

    /**
     * SMTP Encryption.
     *
     * @var string '', 'tls' or 'ssl'. 'tls' will issue a STARTTLS command
     *             to the server. 'ssl' means implicit SSL. Connection on port
     *             465 should set this to ''.
     */
    public string $SMTPCrypto = 'tls';

    /**
     * Enable word-wrap
     */
    public bool $wordWrap = true;

    /**
     * Character count to wrap at
     */
    public int $wrapChars = 76;

    /**
     * Type of mail, either 'text' or 'html'
     */
    public string $mailType = 'html';

    /**
     * Character set (utf-8, iso-8859-1, etc.)
     */
    public string $charset = 'UTF-8';

    /**
     * Whether to validate the email address
     */
    public bool $validate = false;

    /**
     * Email Priority. 1 = highest. 5 = lowest. 3 = normal
     */
    public int $priority = 3;

    /**
     * Newline character. (Use “\r\n” to comply with RFC 822)
     */
    public string $CRLF = "\r\n";

    /**
     * Newline character. (Use “\r\n” to comply with RFC 822)
     */
    public string $newline = "\r\n";

    /**
     * Enable BCC Batch Mode.
     */
    public bool $BCCBatchMode = false;

    /**
     * Number of emails in each BCC batch
     */
    public int $BCCBatchSize = 200;

    /**
     * Enable notify message from server
     */
    public bool $DSN = false;

    /**
     * Provider presets.
     *
     * SendGrid exposes ordinary SMTP, where the username is a
     * fixed literal and the PASSWORD is the API key. That is the whole reason
     * this is a preset table rather than a second sending implementation:
     * choosing a provider is choosing a host and a username, so every existing
     * caller of \Config\Services::email() keeps working untouched, and HTML,
     * attachments and encoding stay CodeIgniter's problem rather than ours.
     *
     * The username is a literal string, not an address — 'apikey' really is the
     * SendGrid username.
     */
    private const PROVIDER_PRESETS = [
        'sendgrid' => [
            'host'   => 'smtp.sendgrid.net',
            'user'   => 'apikey',
            'port'   => 587,
            'crypto' => 'tls',
        ],
    ];

    /**
     * Resolve the effective SMTP configuration with the precedence:
     *
     *     EMAIL_USER + EMAIL_PASS in .env (Gmail)  >  provider preset
     *     >  DB settings (Settings → Email)  >  email.* in .env  >  defaults
     *
     * parent::__construct() first applies any `email.*` overrides from .env on
     * top of the code defaults above. This constructor then layers the
     * admin-managed DB settings on top, so the mailsettings page is
     * authoritative for every `\Config\Services::email()` call. Only non-empty
     * DB values override; if the settings table/DB is unavailable (CLI/setup)
     * the .env / code values are kept so mail still works.
     *
     * Gmail's SMTP only accepts mail from the account it logs in with, so the
     * sender is that account too unless EMAIL_FROM names a verified alias of it.
     */
    public function __construct()
    {
        parent::__construct();

        // Every mail in the app goes out through this one Gmail account, whatever
        // the settings table says. Credentials live only in the untracked .env.
        // Google shows App Passwords in groups ("abcd efgh ..."); the spaces are
        // not part of the password.
        $localSmtpUser = trim((string) (env('EMAIL_USER') ?? ''));
        $localSmtpPass = str_replace(' ', '', (string) (env('EMAIL_PASS') ?? env('EMAIL_PASSWORD') ?? ''));
        if ($localSmtpUser !== '' && $localSmtpPass !== '') {
            $this->protocol   = 'smtp';
            $this->SMTPHost   = trim((string) (env('SMTP_HOST') ?? '')) ?: 'smtp.gmail.com';
            $this->SMTPUser   = $localSmtpUser;
            $this->SMTPPass   = $localSmtpPass;
            $this->SMTPPort   = (int) (env('SMTP_PORT') ?? 587);
            $this->SMTPCrypto = trim((string) (env('SMTP_CRYPTO') ?? '')) ?: 'tls';
            $this->SMTPTimeout = 15;
            $this->fromEmail  = trim((string) (env('EMAIL_FROM') ?? '')) ?: $localSmtpUser;
            $this->fromName   = trim((string) (env('EMAIL_FROM_NAME') ?? '')) ?: 'Nivara Grand';

            return;
        }

        try {
            $m   = new \App\Models\SettingModel();
            $set = static function (?string $v): bool { return $v !== null && $v !== ''; };

            if ($set($v = $m->getSetting('email_protocol')))      { $this->protocol   = $v; }
            if ($set($v = $m->getSetting('email_smtp_host')))     { $this->SMTPHost   = $v; }
            if ($set($v = $m->getSetting('email_smtp_user')))     { $this->SMTPUser   = $v; }
            if ($set($v = $m->getSetting('email_smtp_pass')))     { $this->SMTPPass   = $v; }
            if ($set($v = $m->getSetting('email_smtp_port')))     { $this->SMTPPort   = (int) $v; }
            if ($set($v = $m->getSetting('email_smtp_crypto')))   { $this->SMTPCrypto = $v; }
            if ($set($v = $m->getSetting('email_from_address')))  { $this->fromEmail  = $v; }
            if ($set($v = $m->getSetting('email_from_name')))     { $this->fromName   = $v; }

            // ── Provider preset, applied last ───────────────────────────────
            $provider = strtolower(trim((string) ($m->getSetting('email_provider') ?? '')));

            if (isset(self::PROVIDER_PRESETS[$provider])) {
                $preset = self::PROVIDER_PRESETS[$provider];
                $apiKey = trim((string) ($m->getSetting('email_api_key') ?? ''));

                // An empty key would authenticate as nobody and every send would
                // fail with a credentials error that looks like a wrong key
                // rather than a missing one. Keep the previous SMTP config and
                // say so — mail carries on working while it is sorted out.
                if ($apiKey === '') {
                    log_message('error', '[Config\\Email] Provider "' . $provider
                        . '" is selected but email_api_key is empty — falling back to the '
                        . 'stored SMTP settings. Set the key in Settings → Email.');
                } else {
                    // settings.value is VARCHAR(255): a truncated credential fails like a revoked one.
                    if (strlen($apiKey) >= 255) {
                        log_message('error', '[Config\\Email] email_api_key is ' . strlen($apiKey)
                            . ' chars and may have been TRUNCATED by settings.value (VARCHAR(255)). '
                            . 'If authentication fails, put the key in .env as email.SMTPPass instead.');
                    }

                    $this->protocol   = 'smtp';
                    $this->SMTPHost   = $this->smtpHostOverride($m) ?: $preset['host'];
                    $this->SMTPUser   = $preset['user'];
                    $this->SMTPPass   = $apiKey;
                    $this->SMTPPort   = $preset['port'];
                    $this->SMTPCrypto = $preset['crypto'];
                }
            }
        } catch (\Throwable $e) {
            // DB / settings table not available — keep the hardcoded defaults.
            log_message('warning', '[Config\\Email] Could not load DB email settings: ' . $e->getMessage());
        }

        if ($this->protocol === 'smtp' && $this->SMTPPass === '') {
            log_message('error', '[Config\\Email] No SMTP password, so every mail will fail (Gmail: "530 Authentication Required"). '
                . 'Put EMAIL_USER and EMAIL_PASS (the Gmail App Password, no spaces) in the .env file.');
        }
    }

    /**
     * Optional SMTP host override, read from `email_api_url`.
     *
     * That field is free text and admins reasonably paste whatever their
     * provider's docs showed them — a bare host, or a full API URL such as
     * "https://api.example.com/v1/mail". Accept both: take the host part
     * and drop scheme, path and any port suffix; api.* becomes smtp.*.
     */
    private function smtpHostOverride(\App\Models\SettingModel $m): ?string
    {
        $raw = trim((string) ($m->getSetting('email_api_url') ?? ''));
        if ($raw === '') {
            return null;
        }

        // parse_url needs a scheme to treat the value as a host rather than a path.
        $host = parse_url(str_contains($raw, '://') ? $raw : 'https://' . $raw, PHP_URL_HOST);
        if (!is_string($host) || $host === '') {
            return null;
        }

        return preg_replace('/^api\./i', 'smtp.', $host);
    }
}
