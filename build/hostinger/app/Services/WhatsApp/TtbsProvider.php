<?php namespace App\Services\WhatsApp;

use App\Services\ProjectSettingService;

/**
 * Tata Tele Business Services (Smartflo Omni).
 *
 * Verified against their OpenAPI spec at
 * https://help.omni.tatatelebusiness.com/openapi/openapi.json and by live
 * probing on 2026-08-05:
 *
 *   host        https://wb.omni.tatatelebusiness.com
 *   send        POST /whatsapp-cloud/messages
 *   auth        Authorization: <token>        (apiKey in header, NOT Bearer)
 *   envelope    adds "source": "external", optional "metaData"
 *   absent      messaging_product, and the phone-number id entirely
 *
 * Two things the spec gets wrong, both confirmed by probing:
 *
 *  1. The send operation declares `security: None`, but the global scheme is
 *     ApiKeyAuth and auth IS enforced — an unauthenticated call returns 401.
 *     Do not trust the per-operation field over observed behaviour.
 *
 *  2. It documents a raw token. `Bearer <token>` was also accepted in testing,
 *     so they appear to strip the prefix. We send it raw, as documented.
 */
class TtbsProvider implements WhatsAppProviderInterface
{
    public const DEFAULT_BASE = 'https://wb.omni.tatatelebusiness.com';

    private ProjectSettingService $settings;

    public function __construct(?ProjectSettingService $settings = null)
    {
        $this->settings = $settings ?? new ProjectSettingService();
    }

    public function key(): string   { return 'ttbs'; }
    public function label(): string { return 'Tata Tele Business Services (Smartflo Omni)'; }

    public function requiredSettings(): array
    {
        return [
            'whatsapp_api_url'   => 'API base URL',
            // token is NOT listed: it lives in .env (whatsapp.ttbs.token), never in settings
        ];
    }

    private function setting(string $key, string $default = ''): string
    {
        return trim((string) ($this->settings->get($key, null, $default) ?? $default));
    }

    /**
     * The access token, from .env first.
     *
     * NOT from `settings`: that table's `value` column is varchar(255) and this
     * token is 847 characters, so storing it there truncates it silently. The
     * truncated value is still a well-formed-looking string, so the only
     * symptom is a 401 that looks like a bad credential rather than a bad
     * column width — which is exactly how long that took to find.
     *
     * A secret belongs in .env regardless: it stays out of database dumps, out
     * of the settings screen, and out of anything that reads config rows.
     */
    private function token(): string
    {
        $fromEnv = trim((string) (env('whatsapp.ttbs.token') ?: ''));
        if ($fromEnv !== '') {
            return $fromEnv;
        }

        // Fallback for short tokens only. Anything at the column limit is
        // almost certainly truncated, so refuse it rather than send a broken
        // credential and report an auth failure.
        $stored = $this->setting('whatsapp_api_token');
        return strlen($stored) >= 255 ? '' : $stored;
    }

    private function baseUrl(): string
    {
        return rtrim($this->setting('whatsapp_api_url', self::DEFAULT_BASE) ?: self::DEFAULT_BASE, '/');
    }

    public function configError(): ?string
    {
        if ($this->token() === '') {
            return 'No TTBS access token. Set whatsapp.ttbs.token in .env — it is 847 characters and will not fit the settings table.';
        }
        return null;
    }

    public function sendUrl(): string
    {
        return $this->baseUrl() . '/whatsapp-cloud/messages';
    }

    public function headers(): array
    {
        return [
            // apiKey in header — the spec's scheme is named "Authorization" but
            // the value is the bare token, with no Bearer prefix.
            'Authorization' => $this->token(),
            'Content-Type'  => 'application/json',
            'Accept'        => 'application/json',
        ];
    }

    public function buildPayload(string $to, array $template, array $meta = []): array
    {
        $payload = [
            'to'       => $to,
            'type'     => 'template',
            // TTBS-specific: marks the message as originating outside their
            // flow builder. Omitting it is not documented as valid.
            'source'   => 'external',
            'template' => $template,
        ];

        // Round-trips to the status webhook, which is how a delivery report is
        // matched back to the row that sent it.
        if (!empty($meta['callback_data'])) {
            $payload['metaData'] = ['custom_callback_data' => (string) $meta['callback_data']];
        }

        return $payload;
    }

    public function extractMessageId(array $response): ?string
    {
        // TTBS passes Meta's response through on success.
        return $response['messages'][0]['id']
            ?? $response['messageId']
            ?? $response['id']
            ?? null;
    }

    public function extractError(array $response, int $httpCode): ?string
    {
        if ($httpCode >= 200 && $httpCode < 300 && $this->extractMessageId($response) !== null) {
            return null;
        }

        // Their documented 401 shape, and the Bad Request shape seen live:
        //   {"status":"ERROR","error":"UNAUTHORIZED","description":"JWT - Auth-Token not valid"}
        //   {"message":"Bad Request Exception","details":[...],"traceId":"…"}
        $parts = array_filter([
            $response['description'] ?? null,
            $response['error']       ?? null,
            $response['message']     ?? null,
            isset($response['details']) && is_array($response['details'])
                ? implode('; ', $response['details']) : null,
        ]);

        $msg = $parts ? implode(' — ', array_unique($parts)) : 'Unrecognised response';

        // The traceId is what TTBS support will ask for.
        if (!empty($response['traceId'])) {
            $msg .= ' [traceId ' . $response['traceId'] . ']';
        }

        return 'HTTP ' . $httpCode . ': ' . $msg;
    }
}
