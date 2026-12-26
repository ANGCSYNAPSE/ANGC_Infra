<?php

namespace App\Services;

use App\Models\NotificationModel;
use App\Models\RankModel;

/** Sends the member-facing event for a completed rank promotion. */
final class RankNotifier
{
    public function upgraded(int $userId, int $rankId, int $byUserId = 0): void
    {
        if ($userId <= 0 || $rankId <= 0) {
            return;
        }

        try {
            $rank = (new RankModel())->find($rankId);
            $name = trim((string) (is_array($rank)
                ? ($rank['rank_name'] ?? '')
                : (is_object($rank) ? ($rank->rank_name ?? '') : '')));
            if ($name === '') {
                $name = 'new';
            }

            // A member can legitimately regain the same rank after a later
            // downgrade. Each completed promotion is therefore its own event
            // instead of being permanently deduplicated by rank id.
            (new NotificationModel())->notifyOnce($userId, [
                'title'      => 'Rank upgraded — ' . $name,
                'body'       => 'Congratulations! You have been upgraded to the ' . $name . ' rank.',
                'kind'       => 'rank_upgraded',
                'severity'   => 'success',
                'link'       => site_url('dashboard'),
                'created_by' => $byUserId,
            ]);
        } catch (\Throwable $e) {
            // A notification must never undo a completed rank change.
            log_message('error', '[RankNotifier] ' . $e->getMessage());
        }
    }
}
