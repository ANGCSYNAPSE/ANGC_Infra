<?php

namespace App\Services;

use App\Models\UserModel;
use App\Models\PaymentModel;
use CodeIgniter\Database\Exceptions\DatabaseException;

/**
 * Service to manage and calculate downline data for users.
 */
class DownlineService
{
    protected UserModel    $userModel;
    protected PaymentModel $paymentModel;

    /** @var array<int,float> project_id => team volume in that project */
    protected array $projectVolumes = [];
    /** @var array<int,int> project_id => team members who bought in that project */
    protected array $projectTeamSize = [];
    /** @var array<int,int> project_id => units/plots the team bought there */
    protected array $projectUnits = [];

    protected float $totalPurchaseValue = 0.0;
    protected float $todaysTeamVolume   = 0.0;
    protected int   $totalTeamSize      = 0;

    /**
     * Visited ref_codes — guards against circular-reference infinite recursion.
     * @var array<string, true>
     */
    protected array $visited = [];

    /**
     * In-memory maps built once per calculateTeamData() call.
     *
     * $allUsers       : id => user row
     * $approvedTotals : id => SUM(amount_billed) for ALL Approved payments
     * $todayTotals    : id => SUM(amount_billed) for Approved payments today
     * $childMap       : sponsor_ref_code => [user rows]
     */
    protected array $allUsers       = [];
    protected array $approvedTotals = [];
    /** @var array<int,array<int,float>> user_id => [project_id => verified total] */
    protected array $approvedByProject = [];
    /** @var array<int,array<int,int>> user_id => [project_id => units bought] */
    protected array $unitsByProject = [];
    protected array $todayTotals    = [];
    protected array $childMap       = [];

    public function __construct()
    {
        $this->userModel    = new UserModel();
        $this->paymentModel = new PaymentModel();
    }

    /**
     * Calculates the total team purchase value, team size, and today's team
     * volume for a user's entire downline (including the user themselves),
     * then persists those totals back to the users table.
     *
     * @param  int        $userId
     * @return array|false
     */
    public function calculateTeamData(int $userId)
    {
        // Reset per-call accumulators. The command instantiates this service
        // ONCE and loops every member through it, so anything not reset here
        // bleeds one member's totals into the next.
        $this->totalPurchaseValue = 0.0;
        $this->todaysTeamVolume   = 0.0;
        $this->totalTeamSize      = 0;
        $this->visited            = [];
        $this->projectVolumes     = [];
        $this->projectTeamSize    = [];
        $this->projectUnits       = [];

        $user = $this->userModel->find($userId);

        if (!$user || !isset($user['ref_code'])) {
            log_message('error', "DownlineService: User ID {$userId} not found or has no ref_code.");
            return false;
        }

        // Build all lookup maps in 3 queries
        $this->buildMaps();

        // Accumulate root user — team volume counts the member's OWN sales as
        // well as their downline's.
        $this->totalPurchaseValue += $this->approvedTotals[$userId] ?? 0.0;
        $this->todaysTeamVolume   += $this->todayTotals[$userId]    ?? 0.0;
        $this->totalTeamSize++;
        $this->accumulateProjects($userId);

        // Traverse entire downline (zero additional DB queries)
        $this->traverseDownline($user['ref_code']);

        $data = [
            'total_team_purchase' => $this->totalPurchaseValue,
            'total_team_size'     => $this->totalTeamSize,
            'todays_team_volume'  => $this->todaysTeamVolume,
        ];

        try {
            $success = $this->userModel->update($userId, $data);
            $this->writeProjectTotals($userId);

            return [
                'return'              => $success,
                'total_team_purchase' => $this->totalPurchaseValue,
                'total_team_size'     => $this->totalTeamSize,
                'todays_team_volume'  => $this->todaysTeamVolume,
            ];

        } catch (DatabaseException $e) {
            log_message('error', "DownlineService: DB update failed for user ID {$userId}. Error: " . $e->getMessage());

            return [
                'return'              => false,
                'total_team_purchase' => 0,
                'total_team_size'     => 0,
                'todays_team_volume'  => 0,
            ];
        }
    }

    // ─────────────────────────────────────────────────────────────────────────

    /**
     * Build all in-memory lookup maps using exactly 3 DB queries.
     *
     * ROOT CAUSE FIX — why we read from payments, not users.total_purchase_value:
     *
     * users.total_purchase_value is a denormalized cache updated by
     * PaymentController::verifyPayment(). Analysis of the actual data shows:
     *
     *   • The correct value is SUM(amount_billed) across ALL approved payments
     *     for a user — including both registration fees and unit purchases.
     *     Every user from id 2–44 matches this exactly.
     *
     *   • Users 51 and 56 have amount_paid stored instead of amount_billed —
     *     a bug introduced when PaymentController switched from $bamt to
     *     $pay['amount_paid'] on line 758 without updating all call-sites.
     *
     *   • User 53 has exactly 2× the correct value — verifyPayment() ran
     *     twice for that payment, accumulating the value twice.
     *
     *   • User 61 has amount_paid × 0.01 stored — the tds_amount variable
     *     was accidentally passed instead of the purchase amount.
     *
     * Reading directly from the payments table bypasses all of this corruption
     * and will remain correct regardless of future bugs in the verify flow.
     */
    private function buildMaps(): void
    {
        $db = \Config\Database::connect();

        // 1. All users keyed by id
        $this->allUsers = [];
        foreach ($this->userModel->findAll() as $row) {
            $this->allUsers[(int)$row['id']] = $row;
        }

        // A sale counts once it is VERIFIED — Approved (fully paid) or Part
        // (partially paid). This used to be 'Approved' only, which meant a
        // part-paid sale contributed nothing to its upline's team volume while
        // counting as a real sale in revenue, sold units, the sales ledger and
        // every dashboard figure. That inconsistency now decides promotions,
        // because team volume is the rank qualification input.
        $verified = "'" . implode("','", \App\Models\PaymentModel::VERIFIED_STATUSES) . "'";

        // 2. Lifetime verified totals per user — ALL payment types included.
        //    amount_billed is the gross amount before TDS, which is the
        //    canonical purchase value (confirmed by matching all clean records).
        // Grouped by PROJECT as well as user: rank upgrades qualify on a
        // project's own team volume against that project's own threshold, so a
        // single pooled figure per user cannot answer the question.
        $rows = $db->query("
            SELECT   id_user, project_id,
                     COALESCE(SUM(amount_billed), 0) AS total_billed, COALESCE(SUM(amount_paid), 0) AS total_paid, COALESCE(SUM(tds_amount), 0) AS total_tds,
                     COALESCE(SUM(sold_units), 0) AS units
            FROM     payments
            WHERE    status IN ({$verified})
            GROUP BY id_user, project_id
        ")->getResultArray();

        // ALL three must be cleared: buildMaps() runs once per member and the
        // service is reused across the whole run, so anything left behind is
        // added again on the next pass. Missing one here inflated units by the
        // number of members processed.
        $this->approvedTotals    = [];
        $this->approvedByProject = [];
        $this->unitsByProject    = [];
        foreach ($rows as $row) {
            // $this->approvedTotals[(int)$row['id_user']] = (float)$row['total_billed'];
            // $this->approvedTotals[(int)$row['id_user']] = (float)$row['total_paid'] + (float)$row['total_tds'];  // total_paid + TDS _amount . Include TDS in Calculating Total
            $uid = (int) $row['id_user'];
            $pid = (int) $row['project_id'];
            $amt = (float) $row['total_paid'];   // Exclude TDS in calculating Total

            // Pooled per user (unchanged behaviour for users.total_team_purchase)
            $this->approvedTotals[$uid] = ($this->approvedTotals[$uid] ?? 0.0) + $amt;
            // …and split per project, for the rank rule and reporting.
            if ($pid > 0) {
                $this->approvedByProject[$uid][$pid] = ($this->approvedByProject[$uid][$pid] ?? 0.0) + $amt;
                $this->unitsByProject[$uid][$pid]    = ($this->unitsByProject[$uid][$pid] ?? 0) + (int) $row['units'];
            }
        }

        // 3. Today's verified totals per user — same status set as above.
        $rows = $db->query("
            SELECT   id_user,
                     COALESCE(SUM(amount_billed), 0) AS today_billed, COALESCE(SUM(amount_paid), 0) AS today_paid, COALESCE(SUM(tds_amount), 0) AS today_tds
            FROM     payments
            WHERE    status IN ({$verified})
              AND    DATE(payment_date) = CURDATE()
            GROUP BY id_user
        ")->getResultArray();

        $this->todayTotals = [];
        foreach ($rows as $row) {
            // $this->todayTotals[(int)$row['id_user']] = (float)$row['today_billed'];
            // $this->todayTotals[(int)$row['id_user']] = (float)$row['today_paid'] + (float)$row['today_tds'];     // Include TDS in Calculating Total
            $this->todayTotals[(int)$row['id_user']] = (float)$row['today_paid'];       // Exclude TDS in calculatinf Total
        }

        // 4. Child map: sponsor_ref_code => [child user rows]
        $this->childMap = [];
        foreach ($this->allUsers as $row) {
            if (!empty($row['sponsor_id'])) {
                $this->childMap[$row['sponsor_id']][] = $row;
            }
        }
    }

    /**
     * Iteratively traverse the downline tree using an explicit stack.
     * Uses iteration (not recursion) to avoid stack overflow on deep trees
     * and to handle circular sponsor_id references safely.
     */
    /**
     * Fold one member's per-project totals into the running team figures.
     *
     * team_size counts members who actually bought in that project, so a
     * project's team size is the people contributing to its volume — not the
     * whole downline, most of whom may have nothing in it.
     */
    private function accumulateProjects(int $memberId): void
    {
        foreach ($this->approvedByProject[$memberId] ?? [] as $projectId => $amount) {
            $this->projectVolumes[$projectId]  = ($this->projectVolumes[$projectId] ?? 0.0) + $amount;
            $this->projectTeamSize[$projectId] = ($this->projectTeamSize[$projectId] ?? 0) + 1;
            $this->projectUnits[$projectId]    = ($this->projectUnits[$projectId] ?? 0)
                                               + (int) ($this->unitsByProject[$memberId][$projectId] ?? 0);
        }
    }

    /**
     * Persist this member's per-project team totals.
     *
     * Rows are written for every project the team has volume in, and stale rows
     * for projects it no longer does are cleared — otherwise a reversed sale
     * would leave a phantom qualifying volume behind.
     */
    private function writeProjectTotals(int $userId): void
    {
        $db  = $this->userModel->db;
        $now = date('Y-m-d H:i:s');

        foreach ($this->projectVolumes as $projectId => $volume) {
            $own = $this->approvedByProject[$userId][$projectId] ?? 0.0;

            $db->table('user_project_totals')->replace([
                'user_id'        => $userId,
                'project_id'     => (int) $projectId,
                'team_purchase'  => round($volume, 2),
                'team_size'      => (int) ($this->projectTeamSize[$projectId] ?? 0),
                'team_units'     => (int) ($this->projectUnits[$projectId] ?? 0),
                'sold_units'     => (int) ($this->unitsByProject[$userId][$projectId] ?? 0),
                'purchase_value' => round($own, 2),
                'updated_at'     => $now,
            ]);
        }

        $keep = array_map('intval', array_keys($this->projectVolumes));
        $stale = $db->table('user_project_totals')->where('user_id', $userId);
        if (! empty($keep)) {
            $stale->whereNotIn('project_id', $keep);
        }
        $stale->delete();
    }

    private function traverseDownline(string $sponsorRefCode): void
    {
        $stack = [$sponsorRefCode];

        while (!empty($stack)) {
            $currentRef = array_pop($stack);

            if (isset($this->visited[$currentRef])) {
                log_message('warning', "DownlineService: Circular reference at ref_code '{$currentRef}'. Skipping.");
                continue;
            }
            $this->visited[$currentRef] = true;

            foreach ($this->childMap[$currentRef] ?? [] as $child) {
                $childId = (int)$child['id'];

                $this->totalPurchaseValue += $this->approvedTotals[$childId] ?? 0.0;
                $this->todaysTeamVolume   += $this->todayTotals[$childId]    ?? 0.0;
                $this->totalTeamSize++;
                $this->accumulateProjects($childId);

                if (!empty($child['ref_code'])) {
                    $stack[] = $child['ref_code'];
                }
            }
        }
    }
}