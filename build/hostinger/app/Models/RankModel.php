<?php

namespace App\Models;

use CodeIgniter\Model;

class RankModel extends Model
{
    // The table name this model will work with
    protected $table = 'ranks';
    // The primary key of the table
    protected $primaryKey = 'rank_id';

    // The fields that can be set during inserts and updates
    protected $allowedFields = ['project_id', 'rank_name', 'rank_value', 'rank_inr_value', 'rewards', 'reward_pic', 'weekleg_min_value', 'award_in_inr'];

    // Define the return type as objects
    protected $returnType = 'object';

    // Specify whether timestamps are used (optional, but good practice)
    protected $useTimestamps = false;

    /**
     * There is ONE rank ladder for the whole platform. It is stored against the
     * first (canonical) project's id, and every project — existing or newly
     * created — resolves payouts, thresholds and upgrades from it.
     */
    public function canonicalProjectId(): int
    {
        // The ladder is wherever the rank rows actually are, so deleting or re-creating projects can
        // never hide it. Only an empty ranks table falls back to the first project (for a brand-new ladder).
        $held = $this->db->table('ranks')->select('project_id')->where('project_id >', 0)
            ->orderBy('project_id', 'ASC')->get(1)->getRow();
        if ($held) {
            return (int) $held->project_id;
        }

        return (int) ($this->db->table('projects')
            ->orderBy('id', 'ASC')->get(1)->getRow()->id ?? 0);
    }

    /** The single global ladder, lowest payout % first. */
    public function findAllWithProject() {
        return $this->where('project_id', $this->canonicalProjectId())
                    ->orderBy('rank_value', 'ASC')
                    ->findAll();
    }

    /**
     * Fetches a rank by its ID.
     *
     * @param int $rankId The ID of the rank.
     * @return object|null The rank object or null if not found.
     */
    /**
     * PHASE 2 — resolve a member's rank row for a SPECIFIC project.
     *
     * `ranks.rank_id` is a GLOBAL primary key, so every project owns its own
     * rank_id range and a member's `users.rank_id` points at exactly one
     * project's ladder. Per the decided model (§9.1) the LEVEL is global while
     * the payout % is per project, so we map the member's level into the target
     * project's ladder — by rank NAME first, then by the same POSITION in the
     * ladder if a project renamed its levels.
     */
    public function rowForProject(int $rankId, int $projectId): ?object
    {
        if ($rankId <= 0) {
            return null;
        }

        // One global ladder: whatever project is asked about, resolve against
        // the canonical ladder.
        $projectId = $this->canonicalProjectId();
        if ($projectId <= 0) {
            return null;
        }

        $src = $this->where('rank_id', $rankId)->first();
        if (! $src) {
            return null;
        }
        // Already the right project's row.
        if ((int) $src->project_id === $projectId) {
            return $src;
        }

        // 1. Same level, matched by name.
        $row = $this->where('project_id', $projectId)->where('rank_name', $src->rank_name)->first();
        if ($row) {
            return $row;
        }

        // 2. Fallback — same position in the target project's ladder.
        $srcLadder = $this->where('project_id', (int) $src->project_id)
            ->orderBy('rank_value', 'ASC')->orderBy('rank_id', 'ASC')->findAll();
        $pos = null;
        foreach ($srcLadder as $i => $r) {
            if ((int) $r->rank_id === $rankId) { $pos = $i; break; }
        }
        if ($pos !== null) {
            $tgt = $this->where('project_id', $projectId)
                ->orderBy('rank_value', 'ASC')->orderBy('rank_id', 'ASC')->findAll();
            if (isset($tgt[$pos])) {
                return $tgt[$pos];
            }
        }

        return null;
    }

    /** Payout % for a member's global rank within a given project (0 if unresolvable). */
    public function valueForProject(int $rankId, int $projectId): float
    {
        $row = $this->rowForProject($rankId, $projectId);
        if (! $row) {
            log_message('error', "RankModel::valueForProject — no rank row for rank_id={$rankId} in project {$projectId}");
            return 0.0;
        }

        return (float) $row->rank_value;
    }

    /** Highest payout % configured for a project (the pass-up ceiling). */
    public function maxValueForProject(int $projectId): float
    {
        $row = $this->selectMax('rank_value')->where('project_id', $this->canonicalProjectId())->first();

        return $row ? (float) $row->rank_value : 0.0;
    }

    public function getRankById(int $rankId)
    {
        return $this->where('id', $rankId)->first();
    }

    /**
     * Fetches all ranks, ordered by the income value required.
     * This is useful for finding the correct rank for a user.
     *
     * @return array An array of rank objects or an empty array.
     */
    public function getAllRanksByValue()
    {
        return $this->orderBy('rank_inr_value', 'asc')->findAll();
    }

    /**
     * The lowest rank by commission % (rank_value) — the starting rank assigned
     * to every newly registered user. rank_id is a stable tiebreaker.
     *
     * @return object|null
     */
    public function getLowestRank()
    {
        return $this->orderBy('rank_value', 'ASC')->orderBy('rank_id', 'ASC')->first();
    }

    /**
     * Retrieves all ranks with a rank_id greater than the given ID.
     *
     * @param int $rankId The ID to start from.
     * @return array An array of all matching ranks.
     */
    public function getRanksGreaterThan($rankId)
    {
        // The 'where' method with the '>' operator
        // will find all records where the 'rank_id' is greater than the given value.
        return $this->where('rank_id >', $rankId)->findAll();
    }

    /**
     * Finds the next potential rank based on the current rank's value.
     *
     * @param float $currentRankValue The rank_value of the user's current rank.
     * @return array|null The next rank's data or null if the user is at the highest rank.
     */
    public function getNextRank(float $currentRankValue): ?array
    {
        $builder = $this->db->table('ranks');
        $builder->where('rank_value >', $currentRankValue);
        $builder->orderBy('rank_value', 'ASC');
        $builder->limit(1);
        $query = $builder->get();

        return $query->getRowArray();
    }

    /**
     * Retrieves all ranks and joins them with all matching rank upgrade records for a given user.
     *
     * @param int $userId The ID of the user to query.
     * @return array An array of combined rank and upgrade records.
     */
    public function getRanksWithUpgradesForUser(int $userId, ?int $projectId = null): array
    {
        $builder = $this->select('ranks.*, rank_upgrades.id AS upgrade_id, rank_upgrades.previous_rank_id, rank_upgrades.new_rank_id, rank_upgrades.rewards AS upgrade_rewards, rank_upgrades.reward_pic AS upgrade_reward_pic, rank_upgrades.upgrade_mode, rank_upgrades.comments, rank_upgrades.upgraded_at')
                    // ->where('upgrade_mode', 'Auto')
                    ->join('rank_upgrades', 'ranks.rank_id = rank_upgrades.new_rank_id AND rank_upgrades.user_id = ' . $this->db->escape($userId), 'left');

        // A member holds ONE rank on ONE project's ladder, so an unscoped call
        // returned every project's ladder stacked together — duplicate rank
        // names, duplicate percentages, and steps the member can never climb.
        $builder->where('ranks.project_id', $this->canonicalProjectId());

        return $builder->orderBy('ranks.rank_id', 'ASC')->findAll();
    }

    /**
     * Which project (if any) qualifies a member for the given rank LEVEL.
     *
     * Rank levels are global but thresholds are per project: Leader needs
     * ₹55,00,000 on HYBRID FARMIN but ₹65,00,000 on Nova Grid. A member
     * qualifies by clearing ANY ONE project's threshold using THAT project's
     * team volume alone — pooled volume does not count, so ₹30 lakh on each of
     * two projects qualifies for neither.
     *
     * The upgrade that results is global: the member holds the level
     * everywhere, and earns each project's own percentage for it.
     *
     * @param array<int,float> $projectVolumes project_id => team volume there
     * @param float            $rankValue      the level being tested, e.g. 7.00
     * @return array|null  ['project_id','threshold','volume'] or NULL
     */
    public function qualifyingProjectFor(array $projectVolumes, float $rankValue): ?array
    {
        if (empty($projectVolumes)) {
            return null;
        }

        // One global ladder, so one threshold applies to every project.
        $row = $this->where('project_id', $this->canonicalProjectId())
                    ->where('rank_value', $rankValue)
                    ->first();
        if (! $row) {
            return null;
        }

        foreach ($projectVolumes as $pid => $volume) {
            if (self::qualifiesFor((float) $volume, $row)) {
                return [
                    'project_id' => (int) $pid,
                    'threshold'  => (float) $row->rank_inr_value,
                    'volume'     => (float) $volume,
                ];
            }
        }

        return null;
    }

    /**
     * Does this team volume qualify a member for the given rank?
     *
     * THE rank rule, in one place. Both the nightly sweep
     * (AutoUpgradeRankCommand) and the admin path (RankController) call this —
     * they previously carried duplicate copies of the condition, which is how
     * they would drift apart.
     *
     * Team volume = total sales by the member AND their downline
     * (users.total_team_purchase, maintained by DownlineService), measured
     * against the rank's own rank_inr_value threshold.
     *
     * Replaces the former leg-based rule, which required
     *     (strongest_leg x 0.70) + other_legs >= rank_inr_value
     *     AND other_legs >= weekleg_min_value
     * The leg system is retired: those columns were maintained for only 8 of
     * 74 members, so the old condition qualified almost nobody.
     *
     * @param float        $teamVolume users.total_team_purchase
     * @param object|array $rank       a ranks row
     */
    public static function qualifiesFor(float $teamVolume, $rank): bool
    {
        $threshold = (float) (is_array($rank)
            ? ($rank['rank_inr_value'] ?? 0)
            : ($rank->rank_inr_value ?? 0));

        return $teamVolume >= $threshold;
    }

    /**
     * The project whose ladder a given rank_id belongs to.
     *
     * `users.rank_id` is a single global value that may point at any project's
     * ladder, so this is how you find which ladder a member is actually on.
     * Falls back to the first project when the rank is unset or unknown.
     */
    public function projectOfRank(int $rankId): ?int
    {
        if ($rankId > 0) {
            $row = $this->find($rankId);
            if ($row && (int) $row->project_id > 0) {
                return (int) $row->project_id;
            }
        }

        $first = (new \App\Models\ProjectModel())->orderBy('id', 'ASC')->first();
        $pid   = (int) ($first['id'] ?? 0);

        return $pid > 0 ? $pid : null;
    }

    /**
     * Fetches all ranks and their upgrade status for a specific user.
     * Uses a LEFT JOIN to ensure all ranks are returned, regardless of upgrade status.
     *
     * @param int $userId The ID of the user to filter the upgrades by.
     * @return array An array of combined rank and upgrade data.
     */
    public function getRanksWithUpgradeStatus(int $userId)
    {
        // Use the model's built-in query builder by calling join() directly on $this.
        return $this->join('rank_upgrades', 'rank_upgrades.new_rank_id = ranks.rank_id AND rank_upgrades.user_id = ' . $this->db->escape($userId), 'left')
            // Select all columns from both tables
            ->select('ranks.*, rank_upgrades.upgraded_mode, rank_upgrades.upgraded_at, rank_upgrades.comments')
            ->get()
            ->getResultArray();
    }
}