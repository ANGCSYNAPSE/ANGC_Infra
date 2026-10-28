<?php // app/Models/DeviceTokenModel.php

namespace App\Models;

use CodeIgniter\Model;

/**
 * FCM/APNs push registration tokens, one row per installed device per user.
 * Used by the mobile API to target push notifications. Additive — no web flow
 * depends on it.
 */
class DeviceTokenModel extends Model
{
    protected $table          = 'device_tokens';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';

    protected $allowedFields = [
        'user_id', 'device_token', 'platform', 'device_name',
        'app_version', 'is_active', 'last_seen_at',
    ];

    /**
     * Register (or refresh) a device token for a user. A given device_token is
     * globally unique, so if it already exists we re-point it to this user and
     * reactivate it.
     */
    public function registerToken(int $userId, string $token, array $meta = []): void
    {
        $now      = date('Y-m-d H:i:s');
        $existing = $this->where('device_token', $token)->first();

        $row = [
            'user_id'      => $userId,
            'device_token' => $token,
            'platform'     => $meta['platform']    ?? 'android',
            'device_name'  => $meta['device_name'] ?? null,
            'app_version'  => $meta['app_version'] ?? null,
            'is_active'    => 1,
            'last_seen_at' => $now,
        ];

        if ($existing) {
            $this->update($existing['id'], $row);
        } else {
            $this->insert($row);
        }
    }
}
