<?php // app/Controllers/Api/DashboardController.php

namespace App\Controllers\Api;

use App\Models\UserModel;
use App\Models\IncomeModel;
use App\Models\ProjectModel;
use App\Models\WithdrawalModel;
use App\Models\RankUpgradeModel;
use App\Models\PaymentModel;

/**
 * Mobile API — user dashboard summary.
 *
 * Reuses the existing IncomeModel / WithdrawalModel / ProjectModel etc. to
 * return the same figures the web dashboard renders, as clean JSON (raw
 * numbers; the app formats them). Read-only — no recompute side effects.
 */
class DashboardController extends BaseApiController
{
    protected UserModel $users;
    protected IncomeModel $incomes;
    protected ProjectModel $projects;
    protected WithdrawalModel $withdrawals;
    protected RankUpgradeModel $rankUpgrades;
    protected PaymentModel $payments;

    public function __construct()
    {
        $this->users        = new UserModel();
        $this->incomes      = new IncomeModel();
        $this->projects     = new ProjectModel();
        $this->withdrawals  = new WithdrawalModel();
        $this->rankUpgrades = new RankUpgradeModel();
        $this->payments     = new PaymentModel();
    }

    // ── GET api/v1/dashboard ─────────────────────────────────────────────────
    public function index()
    {
        $auth = $this->currentUser();
        if (!$auth) {
            return $this->fail('Not authenticated.', 401, null, 'unauthenticated');
        }

        $user     = $this->users->find((int) $auth['id']);
        $userId   = (int) $user['id'];
        $sponsor  = $user['ref_code'];
        $userType = (int) $user['verified'];

        // ── Income (cumulative lifetime totals) ──────────────────────────
        $direct   = $this->incomes->GetDirectIncome($userId, $userType);
        $passup   = $this->incomes->GetPassUpIncome($userId, $userType);
        $rank     = $this->incomes->GetRankIncome($userId, $userType);
        $lifetime = $this->incomes->GetLifeTimeIncome($userId, $userType);

        $lifetimeSum = (float) $direct['grand_total']
                     + (float) $passup['grand_total']
                     + (float) $lifetime['grand_total'];

        // ── Withdrawals ──────────────────────────────────────────────────
        $w               = $this->withdrawals->getWithdrawalDetails($userId, $userType);
        $withdrawalDone  = round((float) $w['releasedtotal'], 2);
        $withdrawalPend  = round((float) $w['pendingTotal'], 2);
        $withdrawalProc  = round((float) $w['processingtotal'], 2);
        // Same rule as the web dashboard and the withdraw form: income rows
        // still 'available' minus the refund lien. A lifetime-minus-withdrawals
        // derivation over-states it once income is spent on dues ("Pay with
        // Income") or clawed back by a refund — neither makes a withdrawals row.
        $availableRows = (float) (\Config\Database::connect()->table('incomes')
            ->selectSum('income_amount', 'amt')
            ->where('id_user', $userId)->where('status', 'available')
            ->get()->getRowArray()['amt'] ?? 0);
        $availableBalance = max(0, round($availableRows - (float) ($user['commission_lien_balance'] ?? 0), 2));

        // Monthly withdrawal cap (2/calendar month — authoritative in WithdrawalController).
        $monthStart = date('Y-m-01 00:00:00');
        $usedThisMonth = (int) $this->withdrawals
            ->where('user_id', $userId)
            ->whereIn('status', ['pending', 'processing', 'completed'])
            ->where('requested_at >=', $monthStart)
            ->countAllResults();

        // ── Project context ──────────────────────────────────────────────
        // Portfolio-wide, not "whichever project was created last": the app
        // shows one inventory figure and one withdrawal floor, and reading
        // them off the newest project made both wrong the moment a second
        // project existed. Mirrors the web dashboard's unscoped view.
        $inventory     = $this->projects->inventorySnapshot();
        $balanceUnits  = $inventory['available'];
        $minWithdrawal = $inventory['min_withdrawal_value'];

        // ── Team (denormalised counters kept fresh by the web flow) ──────
        $teamDirectCount = $this->users->countAllSponsoredUsers($sponsor);
        $teamTotalCount  = $this->users->countTeamMembers($sponsor, 'User');

        // ── Reward + pending purchases ───────────────────────────────────
        $latestReward = $this->rankUpgrades->getLatestReward($userId);
        $pendingPurchases = $this->payments->getUserPendingPurchases($userId);

        // Per-project units, from the ledger-derived table rather than the
        // pooled counters on `users`.
        $unitRows = [];
        if ($this->projects->db->tableExists('user_project_totals')) {
            $unitBuilder = $this->projects->db->table('user_project_totals t')
                ->select('t.project_id, t.sold_units, t.team_units, p.project_name')
                ->join('projects p', 'p.id = t.project_id', 'left')
                ->where('t.user_id', $userId)
                ->orderBy('t.project_id', 'ASC');

            if ($this->projects->db->fieldExists('project_type', 'projects')) {
                $unitBuilder->select('p.project_type');
            }

            $unitRows = $unitBuilder->get()->getResultArray();
        }

        $unitTypes  = array_unique(array_map(static fn($r) => $r['project_type'] ?? 'unit', $unitRows));
        $unitsMixed = count($unitRows) > 1 && count($unitTypes) > 1;

        $unitTotals = [
            'own'  => $unitsMixed ? null : (int) array_sum(array_column($unitRows, 'sold_units')),
            'team' => $unitsMixed ? null : (int) array_sum(array_column($unitRows, 'team_units')),
            'by_project' => array_map(static fn($r) => [
                'project_id'   => (int) $r['project_id'],
                'project_name' => $r['project_name'],
                'unit_label'   => in_array($r['project_type'] ?? 'unit', ['plot', 'housing', 'both'], true) ? 'plots' : 'units',
                'sold_units'   => (int) $r['sold_units'],
                'team_units'   => (int) $r['team_units'],
            ], $unitRows),
        ];

        $brokerInvestor = !empty($user['broker_investor'])
            ? $user['broker_investor']
            : (((int) ($user['sold_units'] ?? 0) > 0) ? 'Investor' : 'Broker');

        return $this->ok([
            'income' => [
                'direct'        => round((float) $direct['grand_total'], 2),
                'direct_today'  => round((float) $direct['today_total'], 2),
                'passup'        => round((float) $passup['grand_total'], 2),
                'rank'          => round((float) $rank['grand_total'], 2),
                'lifetime'      => round((float) $lifetime['grand_total'], 2),
                'total_earned'  => round($lifetimeSum, 2),
            ],
            'withdrawal' => [
                'completed'           => $withdrawalDone,
                'pending'             => $withdrawalPend,
                'processing'          => $withdrawalProc,
                'available_balance'   => max(0, $availableBalance),
                'min_withdrawal'      => $minWithdrawal,
                'used_this_month'     => $usedThisMonth,
                'limit_per_month'     => 2,
            ],
            'self' => [
                'purchase_value' => round((float) ($user['total_purchase_value'] ?? 0), 2),
                // Units are per project and NOT additive across them — HYBRID
                // FARMIN sells units, Nova Grid sells plots. `by_project` is the
                // real answer; `sold_units` is kept only for older clients and
                // is NULL when the member holds more than one unit type, rather
                // than reporting a total that adds units to plots.
                'sold_units'     => $unitTotals['own'],
                'units_by_project' => $unitTotals['by_project'],
                'broker_investor' => $brokerInvestor,
                'rank_id'        => (int) ($user['rank_id'] ?? 0),
            ],
            'team' => [
                'direct_members'  => $teamDirectCount,
                'total_members'   => $teamTotalCount,
                'team_volume'     => round((float) ($user['total_team_purchase'] ?? 0), 2),
                'today_volume'    => round((float) ($user['todays_team_volume'] ?? 0), 2),
                'team_properties' => $unitTotals['team'],
                'units_by_project' => $unitTotals['by_project'],
            ],
            'project' => [
                'name'          => $project['project_name'] ?? null,
                'balance_units' => $balanceUnits,
            ],
            'latest_reward'     => $latestReward,
            'pending_purchases' => $pendingPurchases,
        ], 'OK');
    }
}
