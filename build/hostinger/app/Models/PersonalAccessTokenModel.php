<?php // app/Models/PersonalAccessTokenModel.php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Backs the isolated mobile API Bearer-token auth. Each row is one device
 * session holding a hashed access token + hashed refresh token. The web/session
 * flow never touches this table.
 */
class PersonalAccessTokenModel extends Model
{
    protected $table          = 'personal_access_tokens';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';

    protected $allowedFields = [
        'user_id', 'name', 'abilities',
        'access_token', 'refresh_token',
        'access_expires_at', 'refresh_expires_at',
        'last_used_at', 'last_ip', 'user_agent', 'revoked',
    ];

    /** Find a live (not revoked, not expired) token row by its hashed access token. */
    public function findByAccessHash(string $hash): ?array
    {
        return $this->where('access_token', $hash)
                    ->where('revoked', 0)
                    ->where('access_expires_at >', date('Y-m-d H:i:s'))
                    ->first();
    }

    /** Find a live (not revoked, not expired) token row by its hashed refresh token. */
    public function findByRefreshHash(string $hash): ?array
    {
        return $this->where('refresh_token', $hash)
                    ->where('revoked', 0)
                    ->where('refresh_expires_at >', date('Y-m-d H:i:s'))
                    ->first();
    }
}
