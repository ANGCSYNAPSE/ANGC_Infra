<?php

namespace App\Services;

use CodeIgniter\Cache\CacheInterface;

/**
 * Slows password guessing on the website, the admin sign-in and the app. Wrong passwords are counted per
 * account from one address, per address, and per account overall; any limit reached pauses sign-in.
 */
class LoginThrottle
{
    public const WINDOW = 900;               // seconds a count lives
    // The address limit is generous: the live site sits behind a CDN, where many visitors may share one address.
    private const LIMITS = ['pair' => 5, 'address' => 100, 'account' => 20];

    public const MAIL_MESSAGE = 'Too many requests. Please wait a few minutes and try again.';

    private CacheInterface $cache;

    public function __construct(?CacheInterface $cache = null)
    {
        $this->cache = $cache ?? service('cache');
    }

    /** Seconds to wait before another try, or 0 when sign-in may go ahead. */
    public function waitSeconds(string $account, string $ip): int
    {
        $wait = 0;
        foreach (self::keys($account, $ip) as $kind => $key) {
            $entry = $this->cache->get($key);
            if (is_array($entry) && $entry['count'] >= self::LIMITS[$kind]) {
                $wait = max($wait, $entry['until'] - time());
            }
        }

        return max(0, $wait);
    }

    public function failed(string $account, string $ip): void
    {
        foreach (self::keys($account, $ip) as $key) {
            $entry = $this->cache->get($key);
            if (! is_array($entry) || $entry['until'] <= time()) {
                $entry = ['count' => 0, 'until' => time() + self::WINDOW];
            }
            $entry['count']++;
            $this->cache->save($key, $entry, max(1, $entry['until'] - time()));
        }
    }

    /** A correct password clears this person's count (not the address-wide one). */
    public function succeeded(string $account, string $ip): void
    {
        $keys = self::keys($account, $ip);
        $this->cache->delete($keys['pair']);
        $this->cache->delete($keys['account']);
    }

    /**
     * May this form send another mail? Three to one address, then one more every five minutes, whichever
     * browser asks; and a wider limit per network address (the CDN may give many visitors one address).
     */
    public static function mayEmail(string $form, string $email, string $ip): bool
    {
        $throttler = service('throttler');

        return $throttler->check('mail_' . md5($form . '|' . strtolower(trim($email))), 3, self::WINDOW)
            && $throttler->check('mail_ip_' . md5($ip), 30, self::WINDOW);
    }

    public static function message(int $seconds): string
    {
        return 'Too many wrong sign-in attempts. Please try again in ' . max(1, (int) ceil($seconds / 60)) . ' minute(s), or reset your password.';
    }

    /** @return array{pair:string, address:string, account:string} */
    private static function keys(string $account, string $ip): array
    {
        $account = strtolower(trim($account));

        return [
            'pair'    => 'login_p_' . md5($account . '|' . $ip),
            'address' => 'login_i_' . md5($ip),
            'account' => 'login_a_' . md5($account),
        ];
    }
}
