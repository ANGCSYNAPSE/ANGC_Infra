<?php

namespace App\Services;

use App\Models\NotificationModel;

class RegistrationNotifier
{
    public function __construct(private ?NotificationModel $notifications = null)
    {
        $this->notifications ??= new NotificationModel();
    }

    public function registered(array $user): void
    {
        if ((int) ($user['id'] ?? 0) <= 0 || !in_array((int) ($user['role_id'] ?? 0), [3, 4], true)) {
            return;
        }
        try {
            $name = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''));
            foreach ($this->adminIds() as $adminId) {
                $this->notifications->notifyOnce((int) $adminId, [
                    'title' => 'New ' . ($user['broker_investor'] ?? 'member') . ' registered',
                    'body' => $name . ' has registered. Review their details in Users.',
                    'kind' => 'user_registered',
                    'severity' => 'info',
                    'link' => '/users/list',
                    'created_by' => (int) $user['id'],
                ], 'user-registered-' . $user['id']);
            }
        } catch (\Throwable $e) {
            log_message('error', 'Registration notification failed for user ' . $user['id'] . ': ' . $e->getMessage());
        }
    }

    protected function adminIds(): array
    {
        return array_column(\Config\Database::connect()->table('users')
            ->select('id')->where('role_id', 1)->where('status', 'active')
            ->get()->getResultArray(), 'id');
    }
}
