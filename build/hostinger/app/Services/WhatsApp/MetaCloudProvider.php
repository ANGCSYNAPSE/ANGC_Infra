<?php namespace App\Services\WhatsApp;

use App\Services\ProjectSettingService;

/**
 * Meta WhatsApp Cloud API, talking to Facebook directly.
 *
 *   host        https://graph.facebook.com/<version>
 *   send        POST /{phone_number_id}/messages
 *   auth        Authorization: Bearer <token>
 *   envelope    requires "messaging_product": "whatsapp"
 *
 * The phone-number id is in the PATH here, which is the single biggest
 * structural difference from TTBS — where it does not appear at all.
 *
 * NOT verified against a live account. Unlike the TTBS provider, which was
 * probed against the real gateway, this is written from Meta's published
 * contract. Treat the first live send as the test.
 */
class MetaCloudProvider implements WhatsAppProviderInterface
{
    public const DEFAULT_BASE = 'https://graph.facebook.com/v19.0';

    private ProjectSettingService $settings;

    public function __construct(?ProjectSettingService $settings = null)
    {
        $this->settings = $settings ?? new ProjectSettingService();
    }

    public function key(): string   { return 'meta'; }
    public function label(): string { return 'Meta WhatsApp Cloud API (direct)'; }

    public function requiredSettings(): array
    {
        return [
            'whatsapp_api_url'         => 'Graph API base URL',
            // token is NOT listed: it lives in .env (whatsapp.meta.token), never in settings
            'whatsapp_phone_number_id' => 'Phone number ID',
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
        $fromEnv = trim((string) (env('whatsapp.meta.token') ?: ''));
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
            return 'No Meta access token. Set whatsapp.meta.token in .env.';
        }
        if ($this->setting('whatsapp_phone_number_id') === '') {
            // Worth its own message: this one is in the URL, so without it the
            // request would go to a path that cannot exist.
            return 'No phone number ID is set. Meta puts it in the request URL, so sending cannot work without it.';
        }
        return null;
    }

    public function sendUrl(): string
    {
        return $this->baseUrl() . '/' . $this->setting('whatsapp_phone_number_id') . '/messages';
    }

    public function headers(): array
    {
        return [
            'Authorization' => 'Bearer ' . $this->token(),
            'Content-Type'  => 'application/json',
            'Accept'        => 'application/json',
        ];
    }

    public function buildPayload(string $to, array $template, array $meta = []): array
    {
        // messaging_product is mandatory here and meaningless to TTBS — the one
        // key that must never leak across providers.
        return [
            'messaging_product' => 'whatsapp',
            'to'                => $to,
            'type'              => 'template',
            'template'          => $template,
        ];
    }

    public function extractMessageId(array $response): ?string
    {
        return $response['messages'][0]['id'] ?? null;
    }

    public function extractError(array $response, int $httpCode): ?string
    {
        if ($httpCode >= 200 && $httpCode < 300 && $this->extractMessageId($response) !== null) {
            return null;
        }

        $e = $response['error'] ?? null;
        if (is_array($e)) {
            $msg = $e['message'] ?? 'Unknown error';
            if (!empty($e['error_user_msg'])) {
                $msg .= ' — ' . $e['error_user_msg'];
            }
            // fbtrace_id is what Meta support asks for.
            if (!empty($e['fbtrace_id'])) {
                $msg .= ' [fbtrace ' . $e['fbtrace_id'] . ']';
            }
            return 'HTTP ' . $httpCode . ': ' . $msg;
        }

        return 'HTTP ' . $httpCode . ': ' . ($response['message'] ?? 'Unrecognised response');
    }
}
