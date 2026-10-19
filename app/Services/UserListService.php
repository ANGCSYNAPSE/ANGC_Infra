<?php namespace App\Services;

/**
 * Named, reusable sets of members.
 *
 * An admin keeps the same groups in their head — the people who get early
 * access, the brokers in one city, the members who asked about plots — and
 * currently re-assembles each one by hand every time it is needed. This makes
 * the list the thing: build it once, use it wherever a set of members is
 * wanted.
 *
 * ── A LIST GRANTS NOTHING ────────────────────────────────────────────────────
 * Membership is a saved selection, not a permission. Applying a list to project
 * access writes ordinary rows into project_user_access, so each grant is
 * auditable per member exactly as if it had been picked by hand — and taking
 * someone off the list afterwards does NOT revoke what was already granted.
 *
 * That is deliberate. A list that silently rewrote permissions whenever it was
 * edited would make it impossible to answer "why can this member see this
 * project". Applying a list is an action with a moment and an actor, not a
 * live link.
 *
 * First consumer is project access. Email exists and can use these; WhatsApp
 * does not exist at all yet (DEFERRED_WORK §1.4).
 */
class UserListService
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    /** All lists, with their member counts, newest first. */
    public function all(bool $includeArchived = false): array
    {
        $sql = "SELECT l.*,
                       (SELECT COUNT(*) FROM user_list_members m WHERE m.list_id = l.id) AS member_count,
                       TRIM(CONCAT(COALESCE(u.first_name,''),' ',COALESCE(u.last_name,''))) AS created_by_name
                  FROM user_lists l
             LEFT JOIN users u ON u.id = l.created_by";
        if (!$includeArchived) {
            $sql .= " WHERE l.is_archived = 0";
        }
        $sql .= " ORDER BY l.id DESC";

        return $this->db->query($sql)->getResultArray();
    }

    public function find(int $listId): ?array
    {
        return $this->db->table('user_lists')->where('id', $listId)->get()->getRowArray() ?: null;
    }

    /**
     * Create a list.
     *
     * @return array{ok: bool, id: ?int, error: ?string}
     */
    public function create(string $name, string $description, int $actorId): array
    {
        $name = trim($name);
        if ($name === '') {
            return ['ok' => false, 'id' => null, 'error' => 'Give the list a name.'];
        }
        if ($this->nameExists($name)) {
            return ['ok' => false, 'id' => null,
                    'error' => 'A list called “' . $name . '” already exists.'];
        }

        $this->db->table('user_lists')->insert([
            'name'        => mb_substr($name, 0, 120),
            'description' => $description !== '' ? mb_substr($description, 0, 255) : null,
            'created_by'  => $actorId,
        ]);

        return ['ok' => true, 'id' => (int) $this->db->insertID(), 'error' => null];
    }

    public function rename(int $listId, string $name, string $description): array
    {
        $name = trim($name);
        if ($name === '') {
            return ['ok' => false, 'error' => 'Give the list a name.'];
        }
        if ($this->nameExists($name, $listId)) {
            return ['ok' => false, 'error' => 'Another list is already called “' . $name . '”.'];
        }

        $this->db->table('user_lists')->where('id', $listId)->update([
            'name'        => mb_substr($name, 0, 120),
            'description' => $description !== '' ? mb_substr($description, 0, 255) : null,
        ]);
        return ['ok' => true, 'error' => null];
    }

    private function nameExists(string $name, int $exceptId = 0): bool
    {
        $q = $this->db->table('user_lists')->where('name', $name);
        if ($exceptId > 0) {
            $q->where('id !=', $exceptId);
        }
        return $q->countAllResults() > 0;
    }

    /**
     * Delete a list. Safe precisely because a list grants nothing — anything it
     * was used FOR was written separately and survives. Membership rows go with
     * it via ON DELETE CASCADE.
     */
    public function delete(int $listId): bool
    {
        return (bool) $this->db->table('user_lists')->where('id', $listId)->delete();
    }

    /** Hide a list from pickers without destroying it. */
    public function setArchived(int $listId, bool $archived): bool
    {
        return (bool) $this->db->table('user_lists')->where('id', $listId)
            ->update(['is_archived' => $archived ? 1 : 0]);
    }

    /** Members of a list, for the detail screen. */
    public function members(int $listId): array
    {
        return $this->db->query(
            "SELECT m.id, m.user_id, m.added_at, m.note,
                    TRIM(CONCAT(COALESCE(u.first_name,''),' ',COALESCE(u.last_name,''))) AS member,
                    u.email, u.mobile, u.ref_code,
                    TRIM(CONCAT(COALESCE(a.first_name,''),' ',COALESCE(a.last_name,''))) AS added_by_name
               FROM user_list_members m
               JOIN users u ON u.id = m.user_id
          LEFT JOIN users a ON a.id = m.added_by
              WHERE m.list_id = ?
              ORDER BY m.added_at DESC",
            [$listId]
        )->getResultArray();
    }

    /** Just the ids — what consumers actually apply. @return int[] */
    public function memberIds(int $listId): array
    {
        $rows = $this->db->table('user_list_members')->select('user_id')
            ->where('list_id', $listId)->get()->getResultArray();
        return array_map(static fn($r) => (int) $r['user_id'], $rows);
    }

    /**
     * Members NOT on this list — the pick list for adding.
     *
     * Staff accounts are excluded: lists are for members, and offering an admin
     * account invites adding someone to an audience they were never meant to be
     * in.
     */
    public function candidates(int $listId, string $search = '', int $limit = 50): array
    {
        $sql = "SELECT u.id,
                       TRIM(CONCAT(COALESCE(u.first_name,''),' ',COALESCE(u.last_name,''))) AS member,
                       u.email, u.mobile, u.ref_code
                  FROM users u
                 WHERE u.role_id = 3
                   AND NOT EXISTS (
                        SELECT 1 FROM user_list_members m
                         WHERE m.list_id = ? AND m.user_id = u.id)";
        $params = [$listId];

        if ($search !== '') {
            $sql .= " AND (u.first_name LIKE ? OR u.last_name LIKE ?
                           OR u.email LIKE ? OR u.mobile LIKE ? OR u.ref_code LIKE ?)";
            $like = '%' . $search . '%';
            array_push($params, $like, $like, $like, $like, $like);
        }

        $sql .= " ORDER BY u.id DESC LIMIT " . max(1, min(500, $limit));
        return $this->db->query($sql, $params)->getResultArray();
    }

    /**
     * Add members. Already-present members are skipped rather than erroring, so
     * re-applying a selection is harmless.
     *
     * @param int[] $userIds
     * @return int number actually added
     */
    public function addMembers(int $listId, array $userIds, int $actorId, string $note = ''): int
    {
        $n = 0;
        foreach (array_unique(array_map('intval', $userIds)) as $uid) {
            if ($uid <= 0) {
                continue;
            }
            $exists = $this->db->table('user_list_members')
                ->where('list_id', $listId)->where('user_id', $uid)->countAllResults();
            if ($exists > 0) {
                continue;
            }
            $this->db->table('user_list_members')->insert([
                'list_id'  => $listId,
                'user_id'  => $uid,
                'added_by' => $actorId,
                'note'     => $note !== '' ? mb_substr($note, 0, 255) : null,
            ]);
            $n++;
        }
        return $n;
    }

    public function removeMember(int $listId, int $userId): bool
    {
        return (bool) $this->db->table('user_list_members')
            ->where('list_id', $listId)->where('user_id', $userId)->delete();
    }

    /** Lists a given member belongs to — shown on their profile. */
    public function listsForUser(int $userId): array
    {
        return $this->db->query(
            "SELECT l.id, l.name
               FROM user_list_members m
               JOIN user_lists l ON l.id = m.list_id
              WHERE m.user_id = ? AND l.is_archived = 0
              ORDER BY l.name",
            [$userId]
        )->getResultArray();
    }
}
