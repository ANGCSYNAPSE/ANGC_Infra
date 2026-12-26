<?php namespace App\Services\WhatsApp;

/**
 * One WhatsApp Business API provider.
 *
 * TTBS and Meta's Cloud API agree on the interesting part — `to`, `type` and
 * the whole `template` object are byte-identical between them. They differ only
 * in envelope: the host, the path, whether the phone-number id is in the URL,
 * the auth header format, and a couple of provider-specific top-level keys.
 *
 * So an implementation owns the envelope and nothing else. Template building,
 * phone normalisation, logging, opt-in checks and timeouts all live in
 * WhatsAppService, shared, because getting those right twice would mean getting
 * them wrong once.
 */
interface WhatsAppProviderInterface
{
    /** Machine name, matching the `whatsapp_provider` setting value. */
    public function key(): string;

    /** Human name for the settings screen. */
    public function label(): string;

    /**
     * Settings keys this provider actually uses. The settings screen renders
     * only these, so an admin is never asked for a phone-number id by a
     * provider that has no concept of one.
     *
     * @return array<string,string> setting key => label
     */
    public function requiredSettings(): array;

    /** Why this provider is not usable yet, or NULL when it is configured. */
    public function configError(): ?string;

    /** Absolute URL for the send-template call. */
    public function sendUrl(): string;

    /** Headers for the send call, including auth. */
    public function headers(): array;

    /**
     * Wrap an already-built template object in this provider's envelope.
     *
     * @param string $to       recipient in international format, digits only
     * @param array  $template ['name'=>…, 'language'=>['code'=>…], 'components'=>[…]]
     * @param array  $meta     optional provider-specific extras (e.g. callback data)
     */
    public function buildPayload(string $to, array $template, array $meta = []): array;

    /**
     * Pull the provider's message id out of a successful response, or NULL if
     * the response does not look like a success. Each provider reports this
     * differently, and the id is what webhook status updates key on.
     */
    public function extractMessageId(array $response): ?string;

    /**
     * A human-readable error from a failed response, or NULL if it looks fine.
     */
    public function extractError(array $response, int $httpCode): ?string;
}
