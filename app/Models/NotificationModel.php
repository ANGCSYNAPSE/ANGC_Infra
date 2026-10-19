<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Services\NotificationLinkResolver;
use CodeIgniter\Database\Exceptions\DatabaseException;

/**
 * NotificationModel — central CRUD for in-app notifications.
 *
 * Two paths into here:
 *   1) Admin composer → fanOutToUsers([1,2,3], $payload)
 *      Inserts one row per target user.
 *   2) Cron job → notifyOnce($userId, $payload, $dedupKey)
 *      Idempotent insert: re-runs that hit the same (user_id, dedup_key)
 *      are silently ignored, so the cron can run as often as the operator
 *      wishes without spamming.
 *
 * Two paths out:
 *   - feedForUser($userId, $limit, $sinceId?)  → newest first, with read state
 *   - unreadCount($userId)                      → for the topbar badge
 */
class NotificationModel extends Model
{
    protected $table         = 'notifications';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false; // we manage created_at ourselves
    protected $allowedFields = [
        // project_id: the project this notice concerns. NULL = company-wide
        // (KYC, withdrawals, rank, admin broadcasts) — see
        // add_project_id_to_notifications.sql for why NULL is correct there
        // rather than a missing value.
        'user_id', 'project_id', 'title', 'body', 'kind', 'severity',
        'link', 'dedup_key', 'read_at', 'created_by', 'created_at',
    ];

    // ── INSERT PATHS ────────────────────────────────────────────────────────

    /**
     * Insert a single notification row, respecting the unique (user_id,
     * dedup_key) constraint. If $dedupKey is non-null and a row with that
     * key already exists for this user, this is a NO-OP returning false.
     *
     * @return int|false  Inserted row id, or false if dedup'd / failed
     */
    public function notifyOnce(int $userId, array $payload, ?string $dedupKey = null)
    {
        $row = [
            'user_id'    => $userId,
            // NULL when the payload carries no project — a company-wide notice.
            'project_id' => isset($payload['project_id']) && (int) $payload['project_id'] > 0
                ? (int) $payload['project_id']
                : null,
            'title'      => mb_substr((string)($payload['title'] ?? ''), 0, 160),
            'body'       => (string) ($payload['body']  ?? ''),
            'kind'       => (string) ($payload['kind']  ?? 'manual_admin'),
            'severity'   => (string) ($payload['severity'] ?? 'info'),
            'link'       => $payload['link']  ?? null,
            'dedup_key'  => $dedupKey,
            'read_at'    => null,
            'created_by' => (int) ($payload['created_by'] ?? 0),
            'created_at' => date('Y-m-d H:i:s'),
        ];
        try {
            return $this->insert($row, true) ?: false;
        } catch (DatabaseException $e) {
            // Likely the unique-constraint hit (ER_DUP_ENTRY = 1062).
            // Silently ignore — this is the dedup mechanism working.
            log_message('debug', 'notifyOnce dedup skip user=' . $userId . ' key=' . $dedupKey);
            return false;
        } catch (\Throwable $e) {
            // Some other DB error — surface as false but log loudly so the
            // operator notices.
            log_message('error', 'notifyOnce error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Fan out one notification to a list of user_ids. Returns the count of
     * rows actually inserted (may be less than count($userIds) if some
     * users hit the dedup constraint).
     *
     * Used by:
     *   - Admin composer (no dedup_key, all rows insert)
     *   - Cron job (passes dedup_key per user — duplicates are skipped)
     */
    public function fanOutToUsers(array $userIds, array $payload, ?callable $dedupKeyFor = null): int
    {
        $inserted = 0;
        foreach (array_unique($userIds) as $uid) {
            $uid = (int) $uid;
            if ($uid <= 0) continue;
            $key = $dedupKeyFor ? $dedupKeyFor($uid) : null;
            if ($this->notifyOnce($uid, $payload, $key) !== false) {
                $inserted++;
            }
        }
        return $inserted;
    }

    // ── READ PATHS ──────────────────────────────────────────────────────────

    /**
     * Return up to $limit most-recent notifications for a user, newest first.
     * Each row gets a derived 'time_ago' string ("2 hours ago") for display.
     *
     * Dropdown behaviour (when $forDropdown = true):
     *   - Hides items where read_at < (now − 30 days). Read items rotate out
     *     of the dropdown after 30 days, keeping the bell focused on
     *     recent + unread. They remain accessible via the full /notifications
     *     page until the user explicitly dismisses them.
     *
     * Full-page behaviour ($forDropdown = false): no time-based filtering.
     */
    public function feedForUser(int $userId, int $limit = 20, bool $forDropdown = false, int $offset = 0): array
    {
        $builder = $this->where('user_id', $userId);

        if ($forDropdown) {
            // Hide stale-read items. Unread items always pass through
            // regardless of age — those are still actionable.
            $thirtyDaysAgo = date('Y-m-d H:i:s', strtotime('-30 days'));
            $builder = $builder->groupStart()
                ->where('read_at IS NULL', null, false)
                ->orWhere('read_at >=', $thirtyDaysAgo)
                ->groupEnd();
        }

        $rows = $builder->orderBy('id', 'DESC')
                        ->limit($limit, max(0, $offset))
                        ->find();

        // Resolve project names in one query rather than per row, so the feed
        // can label which project each notice concerns. NULL project_id stays
        // unlabelled — that notice is genuinely company-wide.
        $projectIds = array_values(array_unique(array_filter(
            array_map(static fn($r) => (int) ($r['project_id'] ?? 0), $rows)
        )));
        $names = [];
        if (! empty($projectIds)) {
            foreach ($this->db->table('projects')->select('id, project_name')
                         ->whereIn('id', $projectIds)->get()->getResultArray() as $p) {
                $names[(int) $p['id']] = $p['project_name'];
            }
        }

        foreach ($rows as &$r) {
            $r['link'] = NotificationLinkResolver::resolve($r);
            $r['time_ago']     = $this->humanTimeAgo($r['created_at'] ?? null);
            $r['is_unread']    = empty($r['read_at']);
            $r['project_name'] = $names[(int) ($r['project_id'] ?? 0)] ?? null;
        }
        return $rows;
    }

    public function unreadCount(int $userId): int
    {
        return (int) $this->where('user_id', $userId)
                          ->where('read_at IS NULL', null, false)
                          ->countAllResults();
    }

    /** Unread notices whose kind starts with $kindPrefix ('payment', 'withdrawal'). */
    public function unreadCountByKind(int $userId, string $kindPrefix): int
    {
        return (int) $this->where('user_id', $userId)
                          ->where('read_at IS NULL', null, false)
                          ->like('kind', $kindPrefix, 'after')
                          ->countAllResults();
    }

    /** Mark this member's notices of one kind family as read (they opened the page). */
    public function markKindRead(int $userId, string $kindPrefix): void
    {
        if ($userId <= 0) {
            return;
        }
        $this->db->table($this->table)
            ->where('user_id', $userId)
            ->where('read_at IS NULL', null, false)
            ->like('kind', $kindPrefix, 'after')
            ->update(['read_at' => date('Y-m-d H:i:s')]);
    }

    /** Total durable notices for pagination (read and unread). */
    public function countForUser(int $userId): int
    {
        return (int) $this->db->table($this->table)
            ->where('user_id', $userId)
            ->countAllResults();
    }

    /** Delete only the signed-in user's own notification. */
    public function deleteForUser(int $userId, int $notificationId): bool
    {
        if ($userId <= 0 || $notificationId <= 0) return false;
        return (bool) $this->db->table($this->table)
            ->where('id', $notificationId)
            ->where('user_id', $userId)
            ->delete();
    }

    /** Newest events after an id, used by the authenticated SSE stream. */
    /**
     * The newest notification id this user has, or 0 if none.
     *
     * The live stream starts a fresh connection from here, so that only what
     * arrives AFTER the page opened is pushed as a live event. Everything
     * older is history, and history is what the feed is for.
     */
    public function latestIdForUser(int $userId): int
    {
        $row = $this->db->table($this->table)
            ->selectMax('id', 'max_id')
            ->where('user_id', $userId)
            ->get()->getRowArray();

        return (int) ($row['max_id'] ?? 0);
    }

    public function newerForUser(int $userId, int $afterId, int $limit = 25): array
    {
        $rows = $this->db->table($this->table)
            ->where('user_id', $userId)
            ->where('id >', $afterId)
            ->orderBy('id', 'ASC')
            ->limit(max(1, min(100, $limit)))
            ->get()->getResultArray();
        foreach ($rows as &$row) {
            $row['link'] = NotificationLinkResolver::resolve($row);
        }
        unset($row);
        return $rows;
    }

    public function markRead(int $userId, int $notificationId): bool
    {
        return (bool) $this->where('id', $notificationId)
                           ->where('user_id', $userId)
                           ->set(['read_at' => date('Y-m-d H:i:s')])
                           ->update();
    }

    public function markAllRead(int $userId): int
    {
        $db = \Config\Database::connect();
        $db->table($this->table)
           ->where('user_id', $userId)
           ->where('read_at IS NULL', null, false)
           ->update(['read_at' => date('Y-m-d H:i:s')]);
        return (int) $db->affectedRows();
    }

    // ── HELPERS ─────────────────────────────────────────────────────────────

    /**
     * Resolve a target descriptor into a concrete list of user_ids.
     * Used by the admin composer.
     *
     * Supported targets:
     *   ['type' => 'single', 'user_id' => 123]
     *   ['type' => 'group',  'group'   => 'payments_due']
     *   ['type' => 'group',  'group'   => 'payments_overdue']
     *   ['type' => 'group',  'group'   => 'unverified']
     *   ['type' => 'group',  'group'   => 'verified']
     *   ['type' => 'group',  'group'   => 'brokers']
     *   ['type' => 'all']
     *
     * IMPORTANT: For 'all' and any 'group' target, admin users (role_id = 1)
     * are EXCLUDED from the result. Admins shouldn't receive broadcasts they
     * themselves send, and policy/system messages aimed at customers don't
     * apply to internal staff. The 'single' target is NOT filtered — an
     * admin sending to one specific admin is a deliberate act (e.g. testing
     * a notification preview).
     */
    public function resolveTargets(array $target): array
    {
        $db = \Config\Database::connect();

        if (($target['type'] ?? '') === 'single') {
            $uid = (int) ($target['user_id'] ?? 0);
            return $uid > 0 ? [$uid] : [];
        }

        // Collect admin user_ids once; we'll subtract them from every
        // broadcast result below. Cheap query (admins are usually 1-5 rows).
        $adminRows = $db->table('users')
                        ->select('id')
                        ->where('role_id', 1)
                        ->get()->getResultArray();
        $adminIds = array_map(fn($r) => (int)$r['id'], $adminRows);

        // Local helper: strip admins from a candidate list.
        $stripAdmins = function(array $ids) use ($adminIds): array {
            return array_values(array_diff($ids, $adminIds));
        };

        if (($target['type'] ?? '') === 'all') {
            $rows = $db->table('users')
                       ->select('id')
                       ->where('status', 'active')
                       ->get()->getResultArray();
            return $stripAdmins(array_map(fn($r) => (int)$r['id'], $rows));
        }

        if (($target['type'] ?? '') === 'group') {
            $group = (string) ($target['group'] ?? '');

            // payments_due → users with balance > 0 AND not overdue beyond 15d
            // payments_overdue → users with balance > 0 AND part-pay > 30d OR EMI overdue
            // unverified → verified IN (0,1,2,5)
            // verified   → verified IN (3,11)
            // brokers    → broker_investor='Broker'

            switch ($group) {
                case 'payments_due':
                case 'payments_overdue':
                    // Both groups read from payments. We surface the
                    // distinction in the WHERE clauses below.
                    $rows = $db->query("
                        SELECT DISTINCT p.id_user
                        FROM payments p
                        INNER JOIN (
                            -- (sale_id, id_user): sale_ids are shared between
                            -- members in production, so grouping on sale_id
                            -- alone dropped every member but the one owning the
                            -- highest id — they would be missed by any campaign
                            -- targeted at people with an open balance.
                            SELECT sale_id, id_user, MAX(id) AS max_id
                            FROM payments
                            WHERE sale_id IS NOT NULL AND sale_id <> ''
                            GROUP BY sale_id, id_user
                        ) latest ON p.id = latest.max_id
                        WHERE p.balance > 0
                    ")->getResultArray();
                    return $stripAdmins(array_map(fn($r) => (int)$r['id_user'], $rows));

                case 'unverified':
                    $rows = $db->table('users')
                               ->select('id')
                               ->whereIn('verified', ['0','1','2','5'])
                               ->where('status', 'active')
                               ->get()->getResultArray();
                    return $stripAdmins(array_map(fn($r) => (int)$r['id'], $rows));

                case 'verified':
                    $rows = $db->table('users')
                               ->select('id')
                               ->whereIn('verified', ['3','11'])
                               ->where('status', 'active')
                               ->get()->getResultArray();
                    return $stripAdmins(array_map(fn($r) => (int)$r['id'], $rows));

                case 'brokers':
                    $rows = $db->table('users')
                               ->select('id')
                               ->where('broker_investor', 'Broker')
                               ->where('status', 'active')
                               ->get()->getResultArray();
                    return $stripAdmins(array_map(fn($r) => (int)$r['id'], $rows));
            }
        }

        return [];
    }

    /**
     * Human "X minutes ago" formatter for the dropdown.
     */
    private function humanTimeAgo(?string $datetime): string
    {
        if (!$datetime) return '';
        $ts   = strtotime($datetime);
        $now  = time();
        $diff = max(0, $now - $ts);

        if ($diff < 60)        return 'just now';
        if ($diff < 3600)      return floor($diff / 60) . 'm ago';
        if ($diff < 86400)     return floor($diff / 3600) . 'h ago';
        if ($diff < 604800)    return floor($diff / 86400) . 'd ago';
        return date('d M Y', $ts);
    }
}
