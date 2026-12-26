<?php namespace App\Services;

/**
 * Who may see and buy which project.
 *
 * Before this there was no access control at all: `purchasableProjects()`
 * filtered on `status = 'active'` and took no user, so every member saw every
 * active project and could buy any of them.
 *
 * Two modes per project:
 *   all       every member (today's behaviour for the existing projects)
 *   selected  only members with a live row in project_user_access
 *
 * ── ACCESS IS NOT THE SAME AS RECORDS ────────────────────────────────────────
 * This governs seeing and BUYING. It must never be used to filter a member's
 * own history, dues, registry booking, income rows or the Pay Now flow. A
 * member whose access is revoked keeps everything they already bought — and
 * with penalties accruing at 1%/day, a revoked member who still owes money must
 * still be able to pay, or they are charged daily for a debt they cannot settle.
 *
 * ── NOT THE SAME AS ProjectScopeService ──────────────────────────────────────
 * ProjectScopeService::projectsForUser() answers "what does this member HOLD"
 * (derived from their payments) and drives the dashboard switcher. This answers
 * "what may this member BUY". They diverge the moment a member is granted a
 * project they have not purchased yet.
 */
class ProjectAccessService
{
    public const MODE_ALL      = 'all';
    public const MODE_SELECTED = 'selected';

    protected $db;

    /** Per-request memo of allowed project ids, keyed by user id. */
    protected array $allowedCache = [];

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    /**
     * Project ids this member may see and buy.
     *
     * Staff/admin callers should not use this — they see everything. Pass a
     * member id only.
     *
     * @return int[]
     */
    public function allowedProjectIds(int $userId): array
    {
        if ($userId <= 0) {
            return [];
        }
        if (isset($this->allowedCache[$userId])) {
            return $this->allowedCache[$userId];
        }

        $rows = $this->db->query(
            "SELECT p.id
               FROM projects p
              WHERE p.access_mode = 'all'
                 OR EXISTS (
                     SELECT 1 FROM project_user_access a
                      WHERE a.project_id = p.id
                        AND a.user_id    = ?
                        AND a.revoked_at IS NULL)",
            [$userId]
        )->getResultArray();

        return $this->allowedCache[$userId] = array_map(
            static fn($r) => (int) $r['id'],
            $rows
        );
    }

    /** May this member see and buy this project? */
    public function canAccess(int $userId, int $projectId): bool
    {
        if ($userId <= 0 || $projectId <= 0) {
            return false;
        }
        return in_array($projectId, $this->allowedProjectIds($userId), true);
    }

    /**
     * Why a member cannot buy this project, or NULL if they can.
     *
     * A reason string rather than a bare false, so the purchase paths can say
     * something true to the member instead of a generic refusal.
     */
    public function blockReason(int $userId, int $projectId): ?string
    {
        if ($this->canAccess($userId, $projectId)) {
            return null;
        }
        return 'This project is not available to your account. '
             . 'Please contact your relationship manager if you believe this is an error.';
    }

    /** A project's access mode. Unknown project reads as 'selected' (closed). */
    public function modeFor(int $projectId): string
    {
        $row = $this->db->table('projects')->select('access_mode')
            ->where('id', $projectId)->get()->getRowArray();
        return $row['access_mode'] ?? self::MODE_SELECTED;
    }

    /**
     * Opening a project is ONE-WAY.
     *
     * A project starts private (the column defaults to 'selected', and
     * access_mode is not in ProjectModel::$allowedFields so creation cannot set
     * it). The admin may then open it to everyone — but an open project cannot
     * be made private again.
     *
     * The reason is that opening it is a public act: every member has seen it
     * on their purchase page, and some will have planned around it. Withdrawing
     * that is not a settings change, it is retracting something already
     * offered. Making the direction impossible is clearer than making it
     * possible and regrettable.
     */
    public function isLockedOpen(int $projectId): bool
    {
        return $this->modeFor($projectId) === self::MODE_ALL;
    }

    /**
     * Why this mode change is refused, or NULL if it is allowed.
     */
    public function modeChangeBlockReason(int $projectId, string $mode): ?string
    {
        if (!in_array($mode, [self::MODE_ALL, self::MODE_SELECTED], true)) {
            return "Unknown access mode '{$mode}'.";
        }

        $current = $this->modeFor($projectId);
        if ($current === $mode) {
            return null;                       // no-op, harmless
        }
        if ($current === self::MODE_ALL && $mode === self::MODE_SELECTED) {
            return 'This project is already open to every member, and that cannot be undone. '
                 . 'Members have seen it on their purchase page and may have planned around it. '
                 . 'To stop new purchases, set the project status to Disabled instead — '
                 . 'existing buyers keep their records and can still pay off any balance.';
        }
        return null;
    }

    /**
     * Switch a project's access mode. Only ever private -> open; see
     * modeChangeBlockReason() for why the reverse is refused.
     *
     * @throws \RuntimeException when the change is not permitted
     */
    public function setMode(int $projectId, string $mode, int $actorId): bool
    {
        $reason = $this->modeChangeBlockReason($projectId, $mode);
        if ($reason !== null) {
            throw new \RuntimeException($reason);
        }

        $this->allowedCache = [];

        $ok = $this->db->table('projects')->where('id', $projectId)
            ->update(['access_mode' => $mode]);

        if ($ok) {
            log_message('info', "[ProjectAccess] user {$actorId} set project {$projectId} access_mode={$mode}");
        }
        return (bool) $ok;
    }

    /**
     * Give a member access. Re-granting someone previously revoked reuses the
     * same row (UNIQUE project+user) and clears the revocation.
     */
    public function grant(int $projectId, int $userId, int $actorId, string $note = ''): bool
    {
        if ($projectId <= 0 || $userId <= 0) {
            return false;
        }
        $this->allowedCache = [];

        $existing = $this->db->table('project_user_access')
            ->where('project_id', $projectId)->where('user_id', $userId)
            ->get()->getRowArray();

        if ($existing) {
            return (bool) $this->db->table('project_user_access')
                ->where('id', $existing['id'])
                ->update([
                    'granted_by' => $actorId,
                    'granted_at' => date('Y-m-d H:i:s'),
                    'revoked_by' => null,
                    'revoked_at' => null,
                    'note'       => $note !== '' ? mb_substr($note, 0, 255) : null,
                ]);
        }

        return (bool) $this->db->table('project_user_access')->insert([
            'project_id' => $projectId,
            'user_id'    => $userId,
            'granted_by' => $actorId,
            'note'       => $note !== '' ? mb_substr($note, 0, 255) : null,
        ]);
    }

    /**
     * Take access away. A soft revoke — the row stays so the history of who
     * admitted whom, and who removed them, survives.
     *
     * Does NOT touch anything the member already bought.
     */
    public function revoke(int $projectId, int $userId, int $actorId): bool
    {
        $this->allowedCache = [];
        return (bool) $this->db->table('project_user_access')
            ->where('project_id', $projectId)
            ->where('user_id', $userId)
            ->where('revoked_at', null)
            ->update([
                'revoked_by' => $actorId,
                'revoked_at' => date('Y-m-d H:i:s'),
            ]);
    }

    /**
     * Grant to many members at once.
     *
     * The caller is expected to show the count before confirming — a bulk grant
     * whose size is invisible at the moment of granting is the one that gets
     * regretted.
     *
     * @param int[] $userIds
     * @return int number granted
     */
    public function grantMany(int $projectId, array $userIds, int $actorId, string $note = ''): int
    {
        $n = 0;
        foreach (array_unique(array_map('intval', $userIds)) as $uid) {
            if ($uid > 0 && $this->grant($projectId, $uid, $actorId, $note)) {
                $n++;
            }
        }
        return $n;
    }

    /** Members with live access to a project, for the admin screen. */
    public function membersFor(int $projectId): array
    {
        return $this->db->query(
            "SELECT a.id, a.user_id, a.granted_at, a.note,
                    TRIM(CONCAT(COALESCE(u.first_name,''),' ',COALESCE(u.last_name,''))) AS member,
                    u.email, u.mobile, u.ref_code,
                    TRIM(CONCAT(COALESCE(g.first_name,''),' ',COALESCE(g.last_name,''))) AS granted_by_name
               FROM project_user_access a
               JOIN users u ON u.id = a.user_id
          LEFT JOIN users g ON g.id = a.granted_by
              WHERE a.project_id = ? AND a.revoked_at IS NULL
              ORDER BY a.granted_at DESC",
            [$projectId]
        )->getResultArray();
    }

    /** How many members hold live access, per project — for the list screen. */
    public function grantCounts(): array
    {
        $rows = $this->db->query(
            "SELECT project_id, COUNT(*) AS c
               FROM project_user_access
              WHERE revoked_at IS NULL
              GROUP BY project_id"
        )->getResultArray();

        $out = [];
        foreach ($rows as $r) {
            $out[(int) $r['project_id']] = (int) $r['c'];
        }
        return $out;
    }

    /**
     * Members who do NOT currently have access — the pick list for granting.
     *
     * Excludes staff/admin accounts: they are not buyers, and listing them
     * invites granting "access" to someone who bypasses it anyway.
     */
    public function candidatesFor(int $projectId, string $search = '', int $limit = 50): array
    {
        $sql = "SELECT u.id,
                       TRIM(CONCAT(COALESCE(u.first_name,''),' ',COALESCE(u.last_name,''))) AS member,
                       u.email, u.mobile, u.ref_code
                  FROM users u
                 WHERE u.role_id = 3
                   AND NOT EXISTS (
                        SELECT 1 FROM project_user_access a
                         WHERE a.project_id = ? AND a.user_id = u.id
                           AND a.revoked_at IS NULL)";
        $params = [$projectId];

        if ($search !== '') {
            $sql .= " AND (u.first_name LIKE ? OR u.last_name LIKE ?
                           OR u.email LIKE ? OR u.mobile LIKE ? OR u.ref_code LIKE ?)";
            $like = '%' . $search . '%';
            array_push($params, $like, $like, $like, $like, $like);
        }

        $sql .= " ORDER BY u.id DESC LIMIT " . max(1, min(500, $limit));
        return $this->db->query($sql, $params)->getResultArray();
    }
}
