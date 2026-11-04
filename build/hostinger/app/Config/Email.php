<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Email extends BaseConfig
{
    public string $fromEmail  = 'accounts@gsiplgroup.com';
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
    public string $SMTPHost = 'smtp.sendgrid.net';

    /**
     * SMTP Username
     */
    public string $SMTPUser = 'apikey';

    /**
     * SMTP Password.
     * No secret in code — supplied by .env (email.SMTPPass) or, taking
     * precedence, the DB email settings (see the constructor below).
     */
    public string $SMTPPass = '';

    /**
     * SMTP Port
     */
    public int $SMTPPort = 587;

    /**
     * SMTP Timeout (in seconds)
     */
    public int $SMTPTimeout = 5;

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
     * SendGrid and Zeptomail both expose ordinary SMTP, where the username is a
     * fixed literal and the PASSWORD is the API key. That is the whole reason
     * this is a preset table rather than a second sending implementation:
     * choosing a provider is choosing a host and a username, so every existing
     * caller of \Config\Services::email() keeps working untouched, and HTML,
     * attachments and encoding stay CodeIgniter's problem rather than ours.
     *
     * The usernames are literal strings, not addresses — 'apikey' really is the
     * SendGrid username, and 'emailapikey' really is Zeptomail's. Neither is a
     * placeholder to substitute the account's email address into.
     *
     * Zeptomail runs regional data centres and the host must match the one the
     * account was created in — a token from the India DC is rejected by the US
     * host. `email_api_url` overrides the host for exactly that reason; see
     * smtpHostOverride() below.
     */
    private const PROVIDER_PRESETS = [
        'sendgrid' => [
            'host'   => 'smtp.sendgrid.net',
            'user'   => 'apikey',
            'port'   => 587,
            'crypto' => 'tls',
        ],
        'zeptomail' => [
            // .in is the India data centre. Others: smtp.zeptomail.com (US),
            // smtp.zeptomail.eu, smtp.zeptomail.com.au, smtp.zeptomail.jp.
            'host'   => 'smtp.zeptomail.in',
            'user'   => 'emailapikey',
            'port'   => 587,
            'crypto' => 'tls',
        ],
    ];

    /**
     * Resolve the effective SMTP configuration with the precedence:
     *
     *     provider preset  >  DB settings (Settings → Email)  >  .env  >  defaults
     *
     * parent::__construct() first applies any `email.*` overrides from .env on
     * top of the code defaults above. This constructor then layers the
     * admin-managed DB settings on top, so the mailsettings page is
     * authoritative for every `\Config\Services::email()` call. Only non-empty
     * DB values override; if the settings table/DB is unavailable (CLI/setup)
     * the .env / code values are kept so mail still works.
     *
     * ── WHY THE PRESET WINS ─────────────────────────────────────────────────
     * `email_provider` existed on the settings screen, with an API-key field
     * beside it, but NOTHING read either one. An admin could select Zeptomail,
     * paste a token, be told "updated successfully" — and every message would
     * still leave through whatever SMTP host was configured before, i.e.
     * SendGrid. A switch that silently does nothing is worse than no switch,
     * because it is believed.
     *
     * So when a provider is chosen it is applied LAST and wins outright. The
     * stale SMTP rows underneath are left alone rather than overwritten, so
     * switching back to "SMTP (generic)" restores the previous setup intact.
     */
    public function __construct()
    {
        parent::__construct();

        // A local developer can opt into a standard SMTP account without
        // changing shared database settings. This is intentionally checked
        // before the database/provider configuration below: otherwise a
        // previous SendGrid/Zepto setting silently replaces the local SMTP
        // account and verification emails appear to be "sent" but never leave
        // the expected mailbox.
        //
        // Keep credentials in the ignored .env file only. EMAIL_* is used here
        // as a friendly alias for local setup; the existing email.* CI keys
        // remain supported by BaseConfig for deployed environments.
        $localSmtpUser = trim((string) (env('EMAIL_USER') ?? ''));
        $localSmtpPass = trim((string) (env('EMAIL_PASSWORD') ?? ''));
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

                // Zeptomail's REST docs show the credential as
                // "Zoho-enczapikey <token>", and that whole string gets pasted in
                // often enough to be worth handling. Over SMTP the scheme prefix
                // is not part of the password and authentication just fails, so
                // strip it rather than let a plausible-looking value 535.
                $apiKey = preg_replace('/^Zoho-enczapikey\s+/i', '', $apiKey);

                // An empty key would authenticate as nobody and every send would
                // fail with a credentials error that looks like a wrong key
                // rather than a missing one. Keep the previous SMTP config and
                // say so — mail carries on working while it is sorted out.
                if ($apiKey === '') {
                    log_message('error', '[Config\\Email] Provider "' . $provider
                        . '" is selected but email_api_key is empty — falling back to the '
                        . 'stored SMTP settings. Set the key in Settings → Email.');
                } else {
                    // settings.value is VARCHAR(255). SendGrid keys are ~69
                    // chars and Zeptomail tokens ~150, so both fit — but a
                    // silently truncated credential fails as a 535 that reads
                    // exactly like a revoked one, which cost real time on the
                    // WhatsApp integration. Say it plainly instead.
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

            // Local operator override for generic SMTP credentials. This is
            // deliberately separate from provider API-key mode: ZeptoMail's
            // SMTP username/password pair is not interchangeable with its REST
            // API key. The secret lives only in the untracked .env file.
            $smtpOverridePass = preg_replace('/^Zoho-enczapikey\s+/i', '', trim((string) env('mail.zeptoSmtpPassword')));   // same label strip as the Settings key above
            if ($smtpOverridePass !== '') {
                $this->protocol   = 'smtp';
                $this->SMTPHost   = trim((string) env('mail.zeptoSmtpHost')) ?: 'smtp.zeptomail.com';
                $this->SMTPUser   = trim((string) env('mail.zeptoSmtpUser'));
                $this->SMTPPass   = $smtpOverridePass;
                $this->SMTPPort   = (int) (env('mail.zeptoSmtpPort') ?: 587);
                $this->SMTPCrypto = trim((string) env('mail.zeptoSmtpCrypto')) ?: 'tls';
            }
        } catch (\Throwable $e) {
            // DB / settings table not available — keep the hardcoded defaults.
            log_message('warning', '[Config\\Email] Could not load DB email settings: ' . $e->getMessage());
        }
    }

    /**
     * Optional SMTP host override, read from `email_api_url`.
     *
     * That field is free text and admins reasonably paste whatever their
     * provider's docs showed them — a bare host, or a full API URL such as
     * "https://api.zeptomail.in/v1.1/email". Accept both: take the host part
     * and drop scheme, path and any port suffix.
     *
     * The one transformation applied is api.* -> smtp.*, because a Zeptomail
     * admin selecting the India DC is far more likely to paste the API URL from
     * the docs than to know the SMTP hostname, and "api.zeptomail.in" as an SMTP
     * host fails with a connection error that explains nothing.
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
