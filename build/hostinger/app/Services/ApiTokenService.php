<?php // app/Services/ApiTokenService.php

namespace App\Services;

use App\Models\PersonalAccessTokenModel;
use App\Models\UserModel;

/**
 * Issues, resolves, refreshes and revokes mobile-API access/refresh token pairs.
 *
 * Tokens are opaque random strings; only their SHA-256 hashes are stored, so a
 * DB leak never exposes a usable token. This service is the single gatekeeper
 * for the isolated api/v1 surface and does NOT touch the web session auth.
 */
class ApiTokenService
{
    protected PersonalAccessTokenModel $tokens;
    protected UserModel $users;

    /** Access-token lifetime in minutes (default 24h). Override via .env API_ACCESS_TTL. */
    protected int $accessTtl;
    /** Refresh-token lifetime in minutes (default 30d). Override via .env API_REFRESH_TTL. */
    protected int $refreshTtl;

    public function __construct()
    {
        $this->tokens     = new PersonalAccessTokenModel();
        $this->users      = new UserModel();
        $this->accessTtl  = (int) (env('API_ACCESS_TTL')  ?: 1440);   // 24 hours
        $this->refreshTtl = (int) (env('API_REFRESH_TTL') ?: 43200);  // 30 days
    }

    private function now(): \DateTimeImmutable
    {
        return new \DateTimeImmutable();
    }

    private function hash(string $plain): string
    {
        return hash('sha256', $plain);
    }

    private function randomToken(): string
    {
        return bin2hex(random_bytes(40)); // 80 hex chars
    }

    /**
     * Issue a fresh access+refresh pair for a user (one device session).
     *
     * @return array{access_token:string,refresh_token:string,token_type:string,expires_in:int,access_expires_at:string,refresh_expires_at:string,token_id:int}
     */
    public function issue(int $userId, array $meta = []): array
    {
        $now        = $this->now();
        $accessPlain  = $this->randomToken();
        $refreshPlain = $this->randomToken();

        $accessExp  = $now->modify("+{$this->accessTtl} minutes")->format('Y-m-d H:i:s');
        $refreshExp = $now->modify("+{$this->refreshTtl} minutes")->format('Y-m-d H:i:s');

        $id = $this->tokens->insert([
            'user_id'            => $userId,
            'name'               => $meta['name'] ?? 'mobile',
            'abilities'          => '*',
            'access_token'       => $this->hash($accessPlain),
            'refresh_token'      => $this->hash($refreshPlain),
            'access_expires_at'  => $accessExp,
            'refresh_expires_at' => $refreshExp,
            'last_used_at'       => $now->format('Y-m-d H:i:s'),
            'last_ip'            => $meta['ip'] ?? null,
            'user_agent'         => isset($meta['user_agent']) ? substr((string) $meta['user_agent'], 0, 255) : null,
            'revoked'            => 0,
        ], true);

        return [
            'token_id'           => (int) $id,
            'token_type'         => 'Bearer',
            'access_token'       => $accessPlain,
            'refresh_token'      => $refreshPlain,
            'expires_in'         => $this->accessTtl * 60, // seconds
            'access_expires_at'  => $accessExp,
            'refresh_expires_at' => $refreshExp,
        ];
    }

    /**
     * Resolve a plaintext access token to its user. Returns null when the token
     * is unknown, revoked or expired. Touches last_used_at on success.
     *
     * @return array{user:array,token_id:int}|null
     */
    public function resolveAccessToken(string $plain): ?array
    {
        $row = $this->tokens->findByAccessHash($this->hash($plain));
        if (!$row) {
            return null;
        }

        $user = $this->users->find((int) $row['user_id']);
        if (!$user || ($user['status'] ?? '') === 'inactive') {
            return null;
        }

        // Best-effort last-used touch (do not fail the request if it errors).
        try {
            $this->tokens->update((int) $row['id'], ['last_used_at' => date('Y-m-d H:i:s')]);
        } catch (\Throwable $e) {
            log_message('warning', 'ApiTokenService: last_used_at update failed: ' . $e->getMessage());
        }

        return ['user' => $user, 'token_id' => (int) $row['id']];
    }

    /**
     * Rotate a refresh token: validate it, mint a brand-new access+refresh pair
     * on the SAME row, and invalidate the old pair. Returns null when invalid.
     */
    public function refresh(string $refreshPlain, array $meta = []): ?array
    {
        $row = $this->tokens->findByRefreshHash($this->hash($refreshPlain));
        if (!$row) {
            return null;
        }

        $user = $this->users->find((int) $row['user_id']);
        if (!$user || ($user['status'] ?? '') === 'inactive') {
            return null;
        }

        $now          = $this->now();
        $accessPlain  = $this->randomToken();
        $newRefresh   = $this->randomToken();
        $accessExp    = $now->modify("+{$this->accessTtl} minutes")->format('Y-m-d H:i:s');
        $refreshExp   = $now->modify("+{$this->refreshTtl} minutes")->format('Y-m-d H:i:s');

        $this->tokens->update((int) $row['id'], [
            'access_token'       => $this->hash($accessPlain),
            'refresh_token'      => $this->hash($newRefresh),
            'access_expires_at'  => $accessExp,
            'refresh_expires_at' => $refreshExp,
            'last_used_at'       => $now->format('Y-m-d H:i:s'),
            'last_ip'            => $meta['ip'] ?? $row['last_ip'],
        ]);

        return [
            'token_id'           => (int) $row['id'],
            'token_type'         => 'Bearer',
            'access_token'       => $accessPlain,
            'refresh_token'      => $newRefresh,
            'expires_in'         => $this->accessTtl * 60,
            'access_expires_at'  => $accessExp,
            'refresh_expires_at' => $refreshExp,
        ];
    }

    /** Revoke a single token row (e.g. on logout of one device). */
    public function revoke(int $tokenId): void
    {
        $this->tokens->update($tokenId, ['revoked' => 1]);
    }

    /** Revoke every active token for a user (e.g. "log out everywhere"). */
    public function revokeAllForUser(int $userId): void
    {
        $this->tokens->where('user_id', $userId)->where('revoked', 0)
                     ->set('revoked', 1)->update();
    }
}
