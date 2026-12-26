<?php // app/Services/RazorpayService.php

namespace App\Services;

/**
 * Thin Razorpay REST wrapper shared by the mobile API (and reusable by web).
 *
 * Encapsulates credentials, order creation, the HMAC-SHA256 callback signature
 * check, and order fetch. Reads the same .env keys the web gateway uses, so a
 * single set of credentials drives both surfaces. Purely additive — no web code
 * is changed.
 */
class RazorpayService
{
    private string $keyId;
    private string $keySecret;
    private string $apiBase;

    public const PAUSED_MESSAGE = 'Online payment is being set up and is not available yet. No money has been taken. Please try again soon.';

    /**
     * Online payment is paused until `payments.onlineEnabled = true` is in the settings file. Only new payments are
     * stopped: callbacks, the webhook and the sweep still record money for orders that already exist.
     */
    public static function onlineEnabled(): bool
    {
        return filter_var(env('payments.onlineEnabled'), FILTER_VALIDATE_BOOLEAN);
    }

    public function __construct()
    {
        // Effective credentials: DB (Settings → Integrations) > .env > default.
        $c = rzp_conf();
        $this->keyId     = $c['key_id'];
        $this->keySecret = $c['key_secret'];
        $this->apiBase   = $c['api_base'];
    }

    /** True only when real (non-placeholder) credentials are present. */
    public function isConfigured(): bool
    {
        return $this->keyId !== ''
            && $this->keySecret !== ''
            && stripos($this->keyId, 'XXXX') === false
            && stripos($this->keySecret, 'YOUR_') === false;
    }

    /** The public key id the mobile SDK needs to open Checkout. */
    public function keyId(): string
    {
        return $this->keyId;
    }

    /**
     * Create a Razorpay order.
     *
     * @param int    $amountPaise amount in paise (₹1 = 100)
     * @param string $receipt     your receipt reference
     * @param array  $notes       arbitrary key/value context stored on the order
     * @return array{ok:bool,order:array|null,http:int,error:string}
     */
    public function createOrder(int $amountPaise, string $receipt, array $notes = []): array
    {
        if (! self::onlineEnabled()) {
            return ['ok' => false, 'order' => null, 'http' => 503, 'error' => self::PAUSED_MESSAGE];
        }

        $payload = [
            'amount'          => $amountPaise,
            'currency'        => 'INR',
            'receipt'         => $receipt,
            'payment_capture' => 1,
            'notes'           => $notes,
        ];

        $ch = curl_init($this->apiBase . '/orders');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_USERPWD        => $this->keyId . ':' . $this->keySecret,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_TIMEOUT        => 30,
        ]);
        \App\Services\GatewayTls::configure($ch);
        $resp = curl_exec($ch);
        $http = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err  = curl_error($ch);
        curl_close($ch);

        if ($http !== 200) {
            log_message('error', '[Razorpay] createOrder HTTP=' . $http . ' err=' . $err . ' resp=' . (string) $resp);
            return ['ok' => false, 'order' => null, 'http' => $http, 'error' => $err ?: ('HTTP ' . $http)];
        }

        $order = json_decode((string) $resp, true);
        if (!is_array($order) || empty($order['id'])) {
            return ['ok' => false, 'order' => null, 'http' => $http, 'error' => 'Malformed order response'];
        }
        return ['ok' => true, 'order' => $order, 'http' => $http, 'error' => ''];
    }

    /**
     * Verify the post-payment callback signature.
     * Razorpay signs `order_id|payment_id` with the key secret (HMAC-SHA256).
     */
    public function verifySignature(string $orderId, string $paymentId, string $signature): bool
    {
        if ($orderId === '' || $paymentId === '' || $signature === '') {
            return false;
        }
        $expected = hash_hmac('sha256', $orderId . '|' . $paymentId, $this->keySecret);
        return hash_equals($expected, $signature);
    }

    /** Fetch an order from Razorpay (e.g. to read back its notes). Null on failure. */
    public function fetchOrder(string $orderId): ?array
    {
        return $this->fetchEntity('/orders/' . rawurlencode($orderId));
    }

    /**
     * Fetch a payment from Razorpay to confirm it actually captured.
     * A valid signature proves the (order,payment) pair is genuine, but only
     * the payment object's status ('captured'/'authorized') proves money moved.
     */
    public function fetchPayment(string $paymentId): ?array
    {
        if ($paymentId === '') {
            return null;
        }
        return $this->fetchEntity('/payments/' . rawurlencode($paymentId));
    }

    private function fetchEntity(string $path): ?array
    {
        $ch = curl_init($this->apiBase . $path);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPGET        => true,
            CURLOPT_USERPWD        => $this->keyId . ':' . $this->keySecret,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_TIMEOUT        => 20,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);
        \App\Services\GatewayTls::configure($ch);
        $resp = curl_exec($ch);
        $http = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($http !== 200 || $resp === false) {
            return null;
        }
        $decoded = json_decode((string) $resp, true);
        return is_array($decoded) ? $decoded : null;
    }
}
