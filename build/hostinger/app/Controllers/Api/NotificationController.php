<?php // app/Controllers/Api/NotificationController.php

namespace App\Controllers\Api;

use App\Models\NotificationModel;
use App\Models\DeviceTokenModel;

/**
 * Mobile API — the user's notification feed + read-state, plus FCM/APNs device
 * token registration for push. Reuses NotificationModel; device tokens land in
 * the additive device_tokens table.
 */
class NotificationController extends BaseApiController
{
    protected NotificationModel $notifications;
    protected DeviceTokenModel $devices;

    public function __construct()
    {
        $this->notifications = new NotificationModel();
        $this->devices       = new DeviceTokenModel();
    }

    // ── GET api/v1/notifications?limit=&dropdown= ────────────────────────────
    public function feed()
    {
        $userId   = (int) $this->currentUser()['id'];
        $limit    = (int) ($this->request->getGet('limit') ?? 20);
        if ($limit < 1 || $limit > 100) $limit = 20;
        $page     = max(1, (int) ($this->request->getGet('page') ?? 1));
        $dropdown = (string) ($this->request->getGet('dropdown') ?? '') === '1';
        $total    = $this->notifications->countForUser($userId);

        return $this->ok([
            'feed'         => $this->notifications->feedForUser($userId, $limit, $dropdown, ($page - 1) * $limit),
            'unread_count' => $this->notifications->unreadCount($userId),
            'pagination'   => ['page' => $page, 'per_page' => $limit, 'total' => $total, 'total_pages' => max(1, (int) ceil($total / $limit))],
        ], 'OK');
    }

    // ── GET api/v1/notifications/unread-count ────────────────────────────────
    public function unreadCount()
    {
        $userId = (int) $this->currentUser()['id'];
        return $this->ok(['count' => $this->notifications->unreadCount($userId)], 'OK');
    }

    // ── POST api/v1/notifications/mark-read/{id} ─────────────────────────────
    public function markRead($id = null)
    {
        $userId = (int) $this->currentUser()['id'];
        $ok = $this->notifications->markRead($userId, (int) $id);
        return $this->ok([
            'updated'      => $ok,
            'unread_count' => $this->notifications->unreadCount($userId),
        ], $ok ? 'Marked as read.' : 'Nothing to update.');
    }

    // ── POST api/v1/notifications/mark-all-read ──────────────────────────────
    public function markAllRead()
    {
        $userId = (int) $this->currentUser()['id'];
        $count  = $this->notifications->markAllRead($userId);
        return $this->ok(['updated' => $count, 'unread_count' => 0], 'All notifications marked as read.');
    }

    /** DELETE api/v1/notifications/{id} — dismiss only the caller's own row. */
    public function destroy($id = null)
    {
        $userId = (int) $this->currentUser()['id'];
        $ok = $this->notifications->deleteForUser($userId, (int) $id);
        return $this->ok([
            'deleted'      => $ok,
            'unread_count' => $this->notifications->unreadCount($userId),
        ], $ok ? 'Notification dismissed.' : 'Notification not found.');
    }

    // ── POST api/v1/device-token ─────────────────────────────────────────────
    // body: device_token, platform?, device_name?, app_version?
    public function registerDevice()
    {
        $userId = (int) $this->currentUser()['id'];
        $token  = trim((string) ($this->input('device_token') ?? ''));
        if ($token === '') {
            return $this->validationError(['device_token' => 'device_token is required.']);
        }
        $platform = strtolower((string) ($this->input('platform') ?? 'android'));
        if (!in_array($platform, ['android', 'ios', 'web'], true)) $platform = 'android';

        try {
            $this->devices->registerToken($userId, $token, [
                'platform'    => $platform,
                'device_name' => $this->input('device_name'),
                'app_version' => $this->input('app_version'),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'API device register failed: ' . $e->getMessage());
            return $this->fail('Could not register device token.', 500, null, 'device_register_failed');
        }
        return $this->ok(null, 'Device registered for push notifications.', 201);
    }

    // ── DELETE api/v1/device-token ───────────────────────────────────────────
    // body: device_token  (deactivate on logout)
    public function deleteDevice()
    {
        $userId = (int) $this->currentUser()['id'];
        $token  = trim((string) ($this->input('device_token') ?? ''));
        if ($token === '') {
            return $this->validationError(['device_token' => 'device_token is required.']);
        }
        $this->devices->where('user_id', $userId)->where('device_token', $token)
            ->set(['is_active' => 0, 'updated_at' => date('Y-m-d H:i:s')])->update();
        return $this->ok(null, 'Device deregistered.');
    }
}
