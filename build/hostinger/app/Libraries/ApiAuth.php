<?php // app/Libraries/ApiAuth.php

namespace App\Libraries;

/**
 * Request-scoped holder for the API-authenticated user.
 *
 * The ApiAuthFilter validates the Bearer token and stashes the resolved user
 * here; API controllers read it back. Scoped to a single request lifecycle — it
 * is wholly independent of the web CodeIgniter session.
 */
class ApiAuth
{
    protected static ?array $user = null;
    protected static ?int   $tokenId = null;

    public static function setUser(?array $user, ?int $tokenId = null): void
    {
        self::$user    = $user;
        self::$tokenId = $tokenId;
    }

    public static function user(): ?array
    {
        return self::$user;
    }

    public static function id(): ?int
    {
        return isset(self::$user['id']) ? (int) self::$user['id'] : null;
    }

    public static function tokenId(): ?int
    {
        return self::$tokenId;
    }

    public static function check(): bool
    {
        return self::$user !== null;
    }

    /** Reset (mainly for tests). */
    public static function reset(): void
    {
        self::$user    = null;
        self::$tokenId = null;
    }
}
