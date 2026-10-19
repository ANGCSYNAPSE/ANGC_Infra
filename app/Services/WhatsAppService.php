<?php namespace App\Services;

use App\Services\WhatsApp\WhatsAppProviderInterface;
use App\Services\WhatsApp\TtbsProvider;
use App\Services\WhatsApp\MetaCloudProvider;

/**
 * Sends WhatsApp template messages through whichever provider is switched on.
 *
 * The providers differ only in envelope — host, path, auth header, and one or
 * two top-level keys. Everything with real complexity lives here, once:
 * template building, phone normalisation, the send log, timeouts and the
 * enabled/config gates. Duplicating those per provider would mean getting them
 * right twice and wrong once.
 *
 * ── NOTHING SENDS UNLESS DELIBERATELY SWITCHED ON ───────────────────────────
 * `whatsapp_enabled` defaults to 0. A migration must never make a system start
 * messaging members, and a half-configured provider must fail loudly at the
 * point of sending rather than silently doing nothing.
 */
class WhatsAppService
{
    private ProjectSettingService $settings;
    private $db;

    public function __construct()
    {
        $this->settings = new ProjectSettingService();
        $this->db       = \Config\Database::connect();
    }

    /** @return array<string,WhatsAppProviderInterface> */
    public function availableProviders(): array
    {
        $out = [];
        foreach ([new TtbsProvider($this->settings), new MetaCloudProvider($this->settings)] as $p) {
            $out[$p->key()] = $p;
        }
        return $out;
    }

    /** The provider the `whatsapp_provider` setting selects. */
    public function provider(): WhatsAppProviderInterface
    {
        $key  = strtolower(trim((string) ($this->settings->get('whatsapp_provider', null, 'ttbs') ?? 'ttbs')));
        $all  = $this->availableProviders();
        // An unknown value falls back rather than fataling — a typo in settings
        // should not take messaging down with a class-not-found.
        return $all[$key] ?? $all['ttbs'];
    }

    public function isEnabled(): bool
    {
        return (string) ($this->settings->get('whatsapp_enabled', null, '0') ?? '0') === '1';
    }

    /** Why sending is unavailable, or NULL when it is ready. */
    public function readyError(): ?string
    {
        if (!$this->isEnabled()) {
            return 'WhatsApp messaging is switched off. Settings → Integrations → WhatsApp.';
        }
        return $this->provider()->configError();
    }

    /**
     * Normalise a number to what both providers want: digits only, in
     * international format.
     *
     * Members are stored with all sorts — "+91 98765 43210", "098765 43210",
     * "9876543210". A 10-digit Indian mobile gets 91 prefixed; anything already
     * carrying a country code is left alone.
     */
    public function normaliseNumber(string $raw, string $defaultCc = '91'): ?string
    {
        $d = preg_replace('/\D+/', '', $raw) ?? '';

        // A single leading 0 is a domestic trunk prefix, not part of the number.
        $d = preg_replace('/^0+/', '', $d) ?? '';

        if ($d === '') {
            return null;
        }
        if (strlen($d) === 10) {
            $d = $defaultCc . $d;
        }

        // Shorter than a country code plus a subscriber number cannot be real.
        return strlen($d) >= 11 && strlen($d) <= 15 ? $d : null;
    }

    /**
     * Build the `template` object both providers share verbatim.
     *
     * @param string[] $bodyParams positional {{1}}, {{2}} … substitutions
     */
    public function buildTemplate(string $name, string $languageCode, array $bodyParams = []): array
    {
        $template = [
            'name'       => $name,
            'language'   => ['code' => $languageCode],
            // Required by TTBS even when empty; harmless to Meta.
            'components' => [],
        ];

        if ($bodyParams !== []) {
            $template['components'][] = [
                'type'       => 'body',
                'parameters' => array_map(
                    static fn($p) => ['type' => 'text', 'text' => (string) $p],
                    array_values($bodyParams)
                ),
            ];
        }

        return $template;
    }

    /**
     * Send a template message.
     *
     * Always writes a log row — including when it never reaches the network, so
     * a refusal is as visible as a failure.
     *
     * @param array $opts id_user, project_id, sent_by, callback_data
     * @return array{ok: bool, message_id: ?string, error: ?string, log_id: ?int}
     */
    public function sendTemplate(
        string $to,
        string $templateName,
        string $languageCode = 'en',
        array $bodyParams = [],
        array $opts = []
    ): array {
        $provider = $this->provider();

        $number = $this->normaliseNumber($to);
        if ($number === null) {
            return $this->fail($provider, $to, $templateName, $languageCode, $opts,
                'Not a usable phone number: ' . $to);
        }

        $ready = $this->readyError();
        if ($ready !== null) {
            return $this->fail($provider, $number, $templateName, $languageCode, $opts, $ready);
        }

        $template = $this->buildTemplate($templateName, $languageCode, $bodyParams);

        // Correlates the status webhook back to this exact row.
        $callback = $opts['callback_data'] ?? bin2hex(random_bytes(8));
        $payload  = $provider->buildPayload($number, $template, ['callback_data' => $callback]);

        $logId = $this->logAttempt($provider, $number, $templateName, $languageCode, $payload, $callback, $opts);

        try {
            $client = \Config\Services::curlrequest([
                // Without these a slow gateway holds a web request open until
                // PHP's own limit. A third-party call in a request cycle must
                // always have a ceiling.
                'timeout'         => (int) ($this->settings->get('whatsapp_timeout_seconds', null, '15') ?? 15),
                'connect_timeout' => 5,
                'http_errors'     => false,   // read 4xx/5xx bodies instead of throwing
            ]);

            $res  = $client->request('POST', $provider->sendUrl(), [
                'headers' => $provider->headers(),
                'json'    => $payload,
            ]);

            $code = $res->getStatusCode();
            $body = json_decode((string) $res->getBody(), true) ?: [];
        } catch (\Throwable $e) {
            $this->completeLog($logId, 'failed', null, 0, 'Transport error: ' . $e->getMessage(), null);
            return ['ok' => false, 'message_id' => null, 'log_id' => $logId,
                    'error' => 'Could not reach the WhatsApp provider: ' . $e->getMessage()];
        }

        $error = $provider->extractError($body, $code);
        $msgId = $provider->extractMessageId($body);

        $this->completeLog($logId, $error === null ? 'sent' : 'failed', $msgId, $code, $error,
            json_encode($body, JSON_UNESCAPED_SLASHES));

        return ['ok' => $error === null, 'message_id' => $msgId, 'error' => $error, 'log_id' => $logId];
    }

    /** Refusals that never reach the network still get a row. */
    private function fail(WhatsAppProviderInterface $p, string $to, string $tpl, string $lang,
                          array $opts, string $error): array
    {
        $logId = $this->logAttempt($p, $to, $tpl, $lang, [], null, $opts);
        $this->completeLog($logId, 'failed', null, null, $error, null);
        return ['ok' => false, 'message_id' => null, 'error' => $error, 'log_id' => $logId];
    }

    private function logAttempt(WhatsAppProviderInterface $p, string $to, string $tpl, string $lang,
                                array $payload, ?string $callback, array $opts): ?int
    {
        try {
            $this->db->table('whatsapp_messages')->insert([
                'provider'      => $p->key(),
                'id_user'       => $opts['id_user']    ?? null,
                'project_id'    => $opts['project_id'] ?? null,
                'to_number'     => mb_substr($to, 0, 20),
                'template_name' => mb_substr($tpl, 0, 128),
                'language_code' => mb_substr($lang, 0, 12),
                'payload'       => $payload ? json_encode($payload, JSON_UNESCAPED_SLASHES) : null,
                'callback_data' => $callback,
                'sent_by'       => $opts['sent_by'] ?? null,
                'status'        => 'queued',
            ]);
            return (int) $this->db->insertID();
        } catch (\Throwable $e) {
            // A logging failure must not stop the message; it is recorded and
            // the send continues.
            log_message('error', '[WhatsApp] could not write send log: ' . $e->getMessage());
            return null;
        }
    }

    private function completeLog(?int $logId, string $status, ?string $msgId,
                                 ?int $code, ?string $error, ?string $response): void
    {
        if ($logId === null) {
            return;
        }
        try {
            $this->db->table('whatsapp_messages')->where('id', $logId)->update([
                'status'          => $status,
                'provider_msg_id' => $msgId,
                'http_code'       => $code,
                'error'           => $error !== null ? mb_substr($error, 0, 500) : null,
                'response'        => $response,
                'sent_at'         => $status === 'sent' ? date('Y-m-d H:i:s') : null,
            ]);
        } catch (\Throwable $e) {
            log_message('error', '[WhatsApp] could not update send log ' . $logId . ': ' . $e->getMessage());
        }
    }
}
