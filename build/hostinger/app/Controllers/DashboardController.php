<?php

namespace App\Controllers;
use CodeIgniter\API\ResponseTrait;

use App\Models\UserModel;
use App\Models\RoleModel;   
use App\Models\PaymentModel;
use App\Models\ProjectModel;
use App\Models\IncomeModel;
use App\Models\BannerModel;
use App\Models\SettingModel;
use App\Models\WithdrawalModel;
use App\Models\RankUpgradeModel;
use App\Models\UserBankModel;
use NumberFormatter;


class DashboardController extends BaseController
{
    use ResponseTrait;
    protected $userModel;
    protected $roleModel;
    protected $paymentModel;
    protected $projectModel;
    protected $incomeModel;
    protected $settingModel;
    protected $withdrawalModel;
    protected $bannerModel;
    protected $rankUpgradeModel;
    protected $userBankModel;

    /** Shared project-scope resolver, lazily built once per request. */
    private ?\App\Services\ProjectScopeService $scopeService = null;

    /**
     * Above this many projects the dashboard's project bar collapses from
     * per-project segments to a single dropdown.
     *
     * A segment needs ~190px, so seven or more wrap onto a second row and push
     * the KPIs down the page. The dropdown is constant height at any count, and
     * the per-project figures move to a list inside it.
     */
    private const PORTFOLIO_BAR_MAX = 6;

    /**
     * Fingerprint of what the member's dashboard shows that other people's actions
     * change: open purchases (admin approvals) and team size / volume (a member
     * joining or buying under them). Used by the dashboard's auto-refresh poll.
     */
    public static function liveSignature(int $userId, ?array $pending = null): string
    {
        $pending = $pending ?? (new PaymentModel())->getUserPendingPurchases($userId);
        $u = (new UserModel())->select('total_team_size, total_team_purchase, total_purchase_value')->find($userId) ?: [];
        return PaymentModel::pendingSignature($pending)
            . '#' . (int) ($u['total_team_size'] ?? 0)
            . ':' . round((float) ($u['total_team_purchase'] ?? 0), 2)
            . ':' . round((float) ($u['total_purchase_value'] ?? 0), 2);
    }

    /** GET dashboard/duestate — fingerprint polled by the dashboard to refresh itself. */
    public function dueState()
    {
        return $this->response->setJSON(['sig' => self::liveSignature((int) session()->get('user_id'))]);
    }

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->roleModel = new RoleModel();
        $this->paymentModel = new PaymentModel();
        $this->projectModel = new ProjectModel();
        $this->incomeModel = new IncomeModel();
        $this->settingModel = new SettingModel();
        $this->bannerModel = new BannerModel();
        $this->withdrawalModel = new WithdrawalModel();
        $this->rankUpgradeModel = new RankUpgradeModel();
        $this->userBankModel = new UserBankModel();
    }

    public function index()
    {
        $totUsers = 0; $todaysUsers = 0; $totalIncome = 0; $totalCommission = 0;
        $appstatus = $this->settingModel->getAppStatus();
        $totalPayment = 0; $todaysPayment = 0;
        $totalSold = 0; $todaysSold = 0; $totalTeamSold = 0; $pendingKYCUsers = 0;
        $totalUnverifiedRevenue = 0; $totalSoldSelf = 0;
        $totalUnverifiedSale = 0; $totalDirectUser = 0; $totTeamusers = 0; 
        $directIncomeValue = 0; $passUpIncomeValue = 0; $lifeTimeIncomeValue = 0;
        $rewards = 0; $latestReward = '';
        $powerLeg = 0; $weakLegs = 0;  $powerLegFull = 0; $unVerifiedUsers = 0; 
        $totPaidTeamUsers = 0; $todaysTeamVolumeValue = 0; $lastMonthTeamVolume = 0;
        $totalWithdrawalSum = 0; $withdrawalDoneValue = 0; $rawWithdrawalBalance = 0; $withdrawalProcessingValue = 0;
        $minWithdrawalAmount = 0; $selfPurchase = 0; $newUserWithdrawalRequestVal = 0; $newUserWithdrawalRequestCount = 0; $userWithdrawalpending = 0;
        $creditNoteVolume = 0;
        $bankCount = 0;

        $name = '';

        // ── Look the member up by ID, not by email ───────────────────────────
        // The session's email is a COPY taken at login, and email is editable:
        // UserController::update() writes whatever the admin's form posts. An
        // admin correcting a member's address while that member is signed in
        // used to leave the session pointing at an address that no longer
        // existed, so this lookup returned null and the next line died with
        // "Trying to access array offset on value of type null" — a white page,
        // for the member, caused by an edit somebody else made.
        //
        // user_id is assigned once and never changes, so it cannot go stale.
        $user = $this->userModel->find((int) $this->session->get('user_id'));

        // Still nothing? Then the session outlived the account — deleted, or a
        // session carried over from another database (staging restores do this).
        // The auth filter only checks that isLoggedIn is set, not that it still
        // resolves to somebody, so this is the first place that can notice.
        // End the session rather than fataling: being asked to log in again is
        // a comprehensible outcome, an error page is not.
        if (!$user) {
            log_message('warning', '[Dashboard] session user_id '
                . var_export($this->session->get('user_id'), true)
                . ' no longer resolves to a user — session destroyed.');
            $this->session->destroy();
            return redirect()->to('/login')
                ->with('error', 'Your session is no longer valid. Please sign in again.');
        }

        // Roles can be changed by an administrator while a staff member is
        // signed in. Refresh the role-related session values from the database
        // before choosing a dashboard, otherwise the old role continues to
        // drive menus and dashboard logic until that person logs in again.
        $liveRole = $this->roleModel->find((int) ($user['role_id'] ?? 0));
        if (! $liveRole) {
            $this->session->destroy();
            return redirect()->to('/login')
                ->with('error', 'Your account role is no longer available. Please contact an administrator.');
        }
        $liveRoleName = (string) ($liveRole['name'] ?? '');
        $this->session->set([
            'role_id'   => (int) $user['role_id'],
            'role_name' => $liveRoleName,
            'verified'  => $user['verified'],
            'user_kind' => $user['user_kind'] ?? 'user',
            'ref'       => $user['ref_code'],
            'sponsor'   => $user['sponsor_id'],
            'isAdmin'   => strtolower($liveRoleName) === 'admin',
        ]);

        // Company-team AGENTS are non-earning operators — the full earnings/
        // withdrawal dashboard doesn't apply to them. Send them to their light
        // dashboard (My Referrals: their tagged link + sourced customers).
        if (!empty($user['parent_company_id'])) {
            return redirect()->to('company-team/my-referrals');
        }

        // Every staff/sub-admin role is operational, never an investor: these
        // accounts intentionally have no sponsor/referral code. Route each
        // role to its own work queue before any investor dashboard calculation
        // can run. This mapping is also what makes an admin role-change take
        // effect on the staff member's very next dashboard request.
        // EXCEPTION: Company role (sub-admin) gets their own dashboard, not a redirect.
        // Staff roles open their own dashboard (links to their work queues)
        // instead of being redirected away, so the sidebar "Dashboard" link works.
        if (($user['user_kind'] ?? '') === 'staff' && strtolower($liveRoleName) !== 'admin' && strtolower($liveRoleName) !== 'company') {
            return view('dashboard/index', [
                'user'           => $user,
                'staffDashboard' => $this->staffDashboard((int) $user['role_id'], (int) ($user['verified'] ?? 0)),
            ]);
        }

        $sponsor = trim((string) ($user['ref_code'] ?? ''));
        $userid = $user['id'];
        $userType = $user['verified'];

        // Sub-admin specific stats (Company role)
        $subAdminTeamCount = 0;
        $subAdminVerifiedCount = 0;
        $subAdminPendingCount = 0;
        $subAdminTeamSales = 0;
        if (strtolower($liveRoleName) === 'company' && !empty($sponsor)) {
            $subAdminTeamCount = $this->userModel->countTeamMembers($sponsor, 'User');
            $subAdminVerifiedCount = $this->userModel->countTotalSponsoredUnVerifiedRecords($sponsor, 1);
            $subAdminPendingCount = $this->userModel->countTotalSponsoredPendingRecords($sponsor);
            $teamMembers = $this->userModel->getTeamMembers($userid);
            $subAdminTeamSales = $this->paymentModel->getTotalPaidByUsers($teamMembers);
        }

        // ── Project scope ──────────────────────────────────────────────────
        // NULL = every project (the portfolio view, and the default). Anything
        // per-project below reads from THIS scope so the numerator and the
        // denominator of every tile come from the same set of projects.
        // A member's switcher lists only the projects they actually hold
        // something in, and `resolve()` validates against that same set — so a
        // member cannot force a project they have never bought into. Staff are
        // unrestricted.
        $isStaffView = in_array($this->session->get('role_name'), ['Admin'], true)
                    || (string) ($user['user_kind'] ?? '') === 'staff';
        if (! $isStaffView) {
            $this->projectScope()->restrictToUser((int) $user['id']);
        }

        $projectScope    = $this->resolveProjectScope();
        $inventory       = $this->projectModel->inventorySnapshot($projectScope);
        $scopeProjects   = $this->projectScope()->allowedProjects();
        $scopeName       = 'All Projects';
        if ($projectScope !== null) {
            foreach ($scopeProjects as $sp) {
                if ((int) $sp['id'] === $projectScope) {
                    $scopeName = $sp['project_name'];
                    break;
                }
            }
        }

        $this->getTeamEarnings($user['id']);
        // Refresh: getTeamEarnings() writes the team totals back to the row, so
        // re-read it to pick them up. By id for the same reason as the lookup
        // above — an email can change underneath a live session, this cannot.
        $user = $this->userModel->find($userid);

        // Keep the session in sync with the live DB. The dashboard (and its
        // banners) key off session('verified') / session('broker_investor'),
        // which are only written at login and on the user's own payment action.
        // When an ACCOUNTS user later approves this user's payment, the DB moves
        // to verified=3 but the user's existing session still holds the old value
        // (e.g. 2 or 11) — so they keep seeing "Payment Required / Verification
        // Pending" until they re-login. Refreshing here fixes that without a
        // forced logout.
        if ($user) {
            $this->session->set('verified', $user['verified']);
            $this->session->set('broker_investor', $user['broker_investor']);
        }

        $pid = $this->userModel->where('id', $user['powerleg_id'])->first();
        if ($pid) {
            $name = $pid['first_name'].' '.$pid['last_name'];
        }
        $selfPurchase = $this->moneyFormatIndia(round($user['total_purchase_value'],2)); 

        // Units come from user_project_totals, which is derived from the ledger
        // and split per project. users.sold_units is a pooled counter that both
        // adds units to plots and drifts from the ledger — one member currently
        // reads 2 there against 1 real unit.
        $memberUnits   = $this->memberUnits((int) $userid, $projectScope);
        $totalSoldSelf = $memberUnits['own'];

        // Credit notes are payment rows, so their dashboard volume must honour
        // the same project selection as sales and revenue.
        $creditNoteVolume = $this->paymentModel->getTotalCreditNoteVolume($projectScope);

        // Inventory, sell-through denominator and the withdrawal floor all come
        // from the SAME scope — previously inventory was read off the newest
        // project while "sold" was summed across every project, so the tiles
        // showed one project's sales over another project's total.
        $balanceunits        = $inventory['available'];
        $totalProperties     = $inventory['total'];
        $minWithdrawalAmount = $inventory['min_withdrawal_value'];

        // Only earning members have a referral tree. The empty result is
        // intentional for any historical staff record that was not yet tagged
        // with user_kind='staff'.
        $totPaidTeamUsers = $sponsor === '' ? 0 : $this->userModel->countPaidTeamMembers($sponsor);

        $role = $this->session->get('role_name');
        if ($role === 'Admin'){
            $total = $this->getTotalPayment($projectScope);
            $sold = $this->getTotalSold($projectScope);
            $totalUnverifiedRevenue = $total['unverified_total'];
            $totalUnverifiedSale = $sold['unverified_sale'];
            $totalPayment = $total['grand_total'];
            $todaysPayment = $total['today_total'];
            // Derive sold units from verified payments (Approved + Part) — the
            // same source as the Sold Properties page — instead of the
            // denormalized projects.units_sold counter, which can drift when a
            // counted sale is later abandoned/rejected without a decrement.
            // Counted in PLOTS (booked/sold), consistent with the available
            // and total tiles, instead of summing payments.sold_units.
            $totalSold = $inventory['sold'];
            $totalTeamSold = $memberUnits['team'];
            $todaysSold = $this->plotsSoldToday($projectScope);
            // A user profile itself is company-wide, but its purchase is not.
            // The selected-project dashboard therefore reports the distinct
            // members with a verified payment in this scope, rather than the
            // same global user count under every project.
            // All projects: approved member accounts. One project: the members who bought in it.
            $totUsers = $projectScope === null ? $this->userModel->countApprovedMembers() : $this->countPurchasingMembers($projectScope);
            $todaysUsers = $this->userModel->countTodaysRecords();
            $pendingKYCUsers = $this->userModel->countTotalPendingRecords();
            $unVerifiedUsers = $this->userModel->countTotalUnVerifiedRecords();
            $totalDirectUser = $this->userModel->countAllSponsoredUsers($sponsor);
            $totTeamusers = $this->userModel->countTeamMembers($sponsor, 'Admin');

            $nuwr = $this->withdrawalModel->getWithdrawalDetails($userid, $userType);
            $newUserWithdrawalRequestVal = $nuwr['pendingTotal'] + $nuwr['processingtotal'];
            $userWithdrawalpending = $nuwr['pendingTotal'];
            $newUserWithdrawalRequestCount = $nuwr['pendingcount'] + $nuwr['processingcount'];
            $withdrawalDoneValue = round($nuwr['releasedtotal'], 2);
            $withdrawalProcessingValue = round($nuwr['processingtotal'], 2);
            $bankCount = $this->userBankModel->getUserBanks($userid, $userType);

        } else if ($role === 'User'){
            $total = $this->userTotalPayment($userid, $projectScope);
            $sold = $this->userTotalSold($userid, $projectScope);
            $totalUnverifiedRevenue = $total['unverified_total'];
            $totalUnverifiedSale = $sold['unverified_sale'];
            $totalPayment = $total['grand_total'];
            $todaysPayment = $total['today_total'];
            $todaysTeamVolumeValue = $user['todays_team_volume'];
            $totalSold = $sold['total_sold'];
            $totalTeamSold = $memberUnits['team'];
            $todaysSold = $sold['today_sold'];
            $totUsers = $this->userModel->countAllSponsoredUsers($sponsor);
            $todaysUsers = $this->userModel->countTodaysSponsoredRecords($sponsor);
            $pendingKYCUsers = $this->userModel->countTotalSponsoredPendingRecords($sponsor);
            $unVerifiedUsers = $this->userModel->countTotalSponsoredUnVerifiedRecords($sponsor);
            $totalDirectUser = $this->userModel->countAllSponsoredUsers($sponsor);
            $totTeamusers = $this->userModel->countTeamMembers($sponsor, 'User');

            $nuwr = $this->withdrawalModel->getWithdrawalDetails($userid, $userType);
            $newUserWithdrawalRequestVal = $nuwr['pendingTotal'] + $nuwr['processingtotal'];
            $userWithdrawalpending = $nuwr['pendingTotal'];
            $newUserWithdrawalRequestCount = $nuwr['pendingcount'] + $nuwr['processingcount'];
            $withdrawalDoneValue = round($nuwr['releasedtotal'], 2);
            $withdrawalProcessingValue = round($nuwr['processingtotal'], 2);

            $latestReward = $this->rankUpgradeModel->getLatestReward($userid);
            $bc = $this->userBankModel->getUserBanks($userid, $userType);
            $bankCount = $bc['count'] ?? 0;
        }

        // The admin dashboard's volume cards represent verified sale volume.
        // They used users.total_team_purchase, a pooled cached field with no
        // project dimension, which made them unchanged after switching a
        // project. The payment totals above are the source of truth and are
        // already scoped to the chosen project (or all projects).
        $teamVolumeRaw = $role === 'Admin'
            ? (float) $totalPayment
            : (float) ($user['total_team_purchase'] ?? 0);
        if ($role === 'Admin') {
            $todaysTeamVolumeValue = (float) $todaysPayment;
        }

        // A member's own "self purchase" tiles come from the denormalised
        // users.total_purchase_value / sold_units columns, which are global
        // sums with no project dimension. Under an active scope they would
        // contradict every other tile on the page, so they are re-derived from
        // that member's scoped payments instead.
        if (! $isStaffView && $projectScope !== null) {
            $selfPurchase  = $this->moneyFormatIndia(round((float) ($total['grand_total'] ?? 0), 2));
            $totalSoldSelf = $sold['total_sold'] ?? 0;
        }

        // Fetch Income details (Now cumulative based on updated model).
        // These are DISPLAY figures, so they follow the project scope.
        $directIncome = $this->incomeModel->GetDirectIncome($userid, $userType, $projectScope);
        $passUpIncome = $this->incomeModel->GetPassUpIncome($userid, $userType, $projectScope);
        $rankIncome = $this->incomeModel->GetRankIncome($userid, $userType, $projectScope);
        $lifeTimeIncome = $this->incomeModel->GetLifeTimeIncome($userid, $userType, $projectScope);

        $tc = $this->incomeModel->getTotalIncome(($role === 'Admin' ? null : $userid), $projectScope);
        $totalCommission = $this->moneyFormatIndia(round($tc, 2));
        // The same commission, month by month this year, for the Commission tile's bars.
        $commissionMonthly = $this->incomeModel->monthlyCommission(($role === 'Admin' ? null : (int) $userid), (int) date('Y'), $projectScope);

        // Calculate Lifetime Sum of earnings.
        //
        // This one must stay UNSCOPED. Withdrawals draw on a single pooled
        // balance across every project (by design — see MULTI_PROJECT_READINESS
        // §2), and this sum is what the withdrawable balance below is derived
        // from. Scoping it would tell a member they have less to withdraw than
        // they actually do, purely because of which project the admin is
        // looking at. Re-query unscoped only when a scope is active.
        if ($projectScope === null) {
            $poolDirect   = $directIncome;
            $poolPassUp   = $passUpIncome;
            $poolLifeTime = $lifeTimeIncome;
        } else {
            $poolDirect   = $this->incomeModel->GetDirectIncome($userid, $userType);
            $poolPassUp   = $this->incomeModel->GetPassUpIncome($userid, $userType);
            $poolLifeTime = $this->incomeModel->GetLifeTimeIncome($userid, $userType);
        }
        $tw = (float)$poolDirect['grand_total'] + (float)$poolPassUp['grand_total'] + (float)$poolLifeTime['grand_total'];

        $totalWithdrawalSum = $this->moneyFormatIndia($tw);
        
        // Amounts on HOLD are earned but NOT available to withdraw:
        //   • refund/other commission holds  → users.commission_lien_balance
        //   • income parked under review      → incomes.status = 'onhold'
        // Release any lapsed refund holds first, then read the fresh figures.
        (new \App\Services\RefundService())->releaseExpiredLocks();
        (new \App\Models\ProjectPlotModel())->remindBrokerHolds();   // "your plot hold ends soon" (also: plots:remind-holds cron)
        $refundHold   = (float) ($this->userModel->find($user['id'])['commission_lien_balance'] ?? $user['commission_lien_balance'] ?? 0);
        $onholdIncome = (float) (\Config\Database::connect()->table('incomes')
            ->selectSum('income_amount', 'amt')
            ->where('id_user', $userid)->where('status', 'onhold')
            ->get()->getRowArray()['amt'] ?? 0);
        // A withdrawal REQUEST also parks its income as 'onhold', and that same
        // money is already shown under Pending / Processing — so don't show
        // (or subtract) it a second time here.
        $onholdIncome = max(0.0, $onholdIncome - (float) $userWithdrawalpending);
        $onHoldAmount    = round($refundHold + $onholdIncome, 2);
        $onHoldFormatted = $this->moneyFormatIndia($onHoldAmount);

        // Income already spent settling the member's own dues ("Pay with
        // Income", approved). Those rows leave 'onhold' on approval but never
        // produce a `withdrawals` row, so without this they flowed straight
        // back into Available to Withdraw.
        $iaModel = new \App\Models\IncomeAdjustmentModel();
        $incomeUsedForDues = $role === 'User'
            ? $iaModel->approvedTotalForUser((int) $userid)
            : round((float) ($iaModel->selectSum('amount', 'amt')->where('status', 'approved')
                ->get()->getRowArray()['amt'] ?? 0), 2);
        $incomeUsedForDuesFormatted = $this->moneyFormatIndia($incomeUsedForDues);

        // Available to Withdraw = income rows still 'available' − refund lien.
        //
        // This is exactly what WithdrawalController lets a member withdraw.
        // It used to be derived as "lifetime earned − deductions", but lifetime
        // earned also counts income later clawed back by a refund ('returned')
        // and income spent on dues, so the tile could show money that the
        // withdraw form then refused. Reading the live rows keeps the two in
        // step no matter which flow moved the income.
        if ($role === 'User') {
            $availableRows = (float) (\Config\Database::connect()->table('incomes')
                ->selectSum('income_amount', 'amt')
                ->where('id_user', $userid)->where('status', 'available')
                ->get()->getRowArray()['amt'] ?? 0);
            $rawWithdrawalBalance = max(0, round($availableRows - $refundHold, 2));
        } else {
            $rawWithdrawalBalance = max(0, $tw - ($withdrawalDoneValue + $userWithdrawalpending + $withdrawalProcessingValue) - $onHoldAmount - $incomeUsedForDues);
        }
        $withdrawalBalance = $this->moneyFormatIndia($rawWithdrawalBalance);

        $totalIncome = $this->moneyFormatIndia($tw);
        // Month-by-month income for the Total Income tile's bar chart (this calendar year).
        $incomeMonthly = $role === 'User'
            ? $this->incomeModel->monthlyIncome((int) $userid, (int) date('Y'), $projectScope)
            : array_fill(0, 12, 0.0);
        $withdrawnMonthly = $role === 'User'
            ? $this->withdrawalModel->monthlyCompleted((int) $userid, (int) date('Y'))
            : array_fill(0, 12, 0.0);
        $withdrawnRequestedMonthly = $role === 'User'
            ? $this->withdrawalModel->monthlyRequested((int) $userid, (int) date('Y'))
            : array_fill(0, 12, 0.0);
        $activeBanners = $this->bannerModel->getActiveBanners();
        $availableIncomes = $this->incomeModel->getAvailableIncomes($userid);

        $minAmount = !empty($availableIncomes) ? min(array_column($availableIncomes, 'income_amount')) : 0;
        $maxAmount = !empty($availableIncomes) ? array_sum(array_column($availableIncomes, 'income_amount')) : 0;

        // Income available to OFFSET a pending unit payment = withdrawable income
        // (SUM of available rows) minus the commission hold. Drives the "Pay with
        // income" action on the pending-payment widget.
        $iaLien = $refundHold;
        $availableIncomeForOffset = max(0.0, (float) $maxAmount - $iaLien);

        // ── Monthly withdrawal-cap counter ────────────────────────────────
        // Hard cap: 2 withdrawal requests per calendar month, per user.
        // Enforced authoritatively in WithdrawalController. The dashboard
        // surfaces this count so the user sees how many they've used and
        // the Withdraw button is disabled (UX nicety) when the cap is hit.
        //
        // Counts statuses pending + processing + completed (the "sticky"
        // ones); cancelled/rejected do NOT count against the user. The
        // constant 2 is hardcoded here too — if you change it in
        // WithdrawalController::MAX_WITHDRAWALS_PER_MONTH, change it here.
        $withdrawalLimitPerMonth   = 2;
        $monthStart                = date('Y-m-01 00:00:00');
        $withdrawalsUsedThisMonth  = (int) $this->withdrawalModel
            ->where('user_id', $userid)
            ->whereIn('status', ['pending', 'processing', 'completed'])
            ->where('requested_at >=', $monthStart)
            ->countAllResults();

        // Registry Overview — Distribution section is admin-toggleable (default
        // OFF): hidden until there is meaningful data to show.
        $showRegistryChart = ($this->settingModel->getSetting('registry_chart_enabled') ?? 'false') === 'true';

        $data = [
            'title' => 'Dashboard',
            // From the record, not the session's login-time copy — otherwise the
            // dashboard keeps showing the old address after an email change.
            'user_email' => $user['email'] ?? $this->session->get('email'),
            'user_role_name' => $role,
            'user' => $user,
            'totusers' => $totUsers,
            'todaysUsers' => $todaysUsers,
            'pendingKYCUsers' => $pendingKYCUsers,
            'totalRevenue' => $this->moneyFormatIndia(round($totalPayment,2)), 
            'todaysRevenue' => $this->moneyFormatIndia(round($todaysPayment,2)),
            'totalSold' => $totalSold,
            'todaysSold' => $todaysSold,
            'totalUnverifiedRevenue' => $this->moneyFormatIndia(round($totalUnverifiedRevenue,2)),
            'totalUnverifiedsale' => $totalUnverifiedSale,
            'balanceunits' => $balanceunits,
            'totalDirectUser' => $totalDirectUser,
            'unVerifiedUsers' => $unVerifiedUsers,
            'totTeamusers' => $totTeamusers,
            'directIncome' => $this->moneyFormatIndia(round($directIncome['grand_total'],2)),
            'passUpIncome' => $this->moneyFormatIndia(round($passUpIncome['grand_total'],2)),
            'rawDirectIncome' => round($directIncome['grand_total'], 2),
            'rawPassUpIncome' => round($passUpIncome['grand_total'], 2),
            'rankIncome' => $this->moneyFormatIndia(round($rankIncome['grand_total'],2)),
            'rewards' => $rewards,
            'latestReward' => $latestReward,
            'lifeTimeIncome' => $this->moneyFormatIndia(round($lifeTimeIncome['grand_total'],2)),
            'totalProperties' => $totalProperties ?? 0,
            'totPaidTeamUsers' => $totPaidTeamUsers,
            'totalTeamVolume' => $this->moneyFormatIndia(round($teamVolumeRaw, 2)),
            'totalTeamVolumeRaw' => round($teamVolumeRaw, 2),
            'powerLeg' => $this->moneyFormatIndia(round($user['todays_powerleg'], 2)),
            'weakLegs' => $this->moneyFormatIndia(round($user['todays_weaklegs'], 2)),
            'powerLegFull' => $user['todays_powerleg'] > 0 ? round((round($user['todays_powerleg'],0) / 0.70), 2) : 0,
            'totalWithdrawal' => $totalWithdrawalSum,
            'withdrawalDone' => $this->moneyFormatIndia($withdrawalDoneValue),
            'rawWithdrawalDone' => $withdrawalDoneValue,
            'rawWithdrawalPending' => $newUserWithdrawalRequestVal,
            'rawWithdrawalBalance' => $rawWithdrawalBalance,
            'withdrawalBalance' => $withdrawalBalance, 
            'withdrawalBalanceAmt' => round($rawWithdrawalBalance, 2),
            'totalTeamSold' => $totalTeamSold,
            'powerLegName' => $name,
            'todaysTeamVolume' => $this->moneyFormatIndia(round($todaysTeamVolumeValue, 2)),
            'lastMonthTeamVolume' => $lastMonthTeamVolume,
            'minWithdrawalAmount' => $minWithdrawalAmount,
            'selfPurchase' => $selfPurchase,
            'totalSoldSelf' => $totalSoldSelf,
            // A user who has purchased any unit is always an Investor. So when
            // broker_investor is missing/empty, fall back to: has units → Investor.
            'brokerInvestor' => !empty($user['broker_investor'])
                ? $user['broker_investor']
                : (((int)($user['sold_units'] ?? 0) > 0) ? 'Investor' : 'Broker'),
            'newUserWithdrawalRequest' => $this->moneyFormatIndia($newUserWithdrawalRequestVal),
            'newUserWithdrawalRequestCount' => $newUserWithdrawalRequestCount,
            // Monthly withdrawal cap for the dashboard chip + button gating.
            // Authoritative enforcement lives in WithdrawalController.
            'withdrawalsUsedThisMonth' => $withdrawalsUsedThisMonth,
            'withdrawalLimitPerMonth'  => $withdrawalLimitPerMonth,
            'totalIncome' => $totalIncome,
            'incomeMonthly' => $incomeMonthly,
            'withdrawnMonthly' => $withdrawnMonthly,
            'withdrawnInProcess' => $this->moneyFormatIndia(round((float) ($userWithdrawalpending ?? 0) + (float) ($withdrawalProcessingValue ?? 0), 2)),
            'withdrawnInProcessRaw' => round((float) ($userWithdrawalpending ?? 0) + (float) ($withdrawalProcessingValue ?? 0), 2),
            'withdrawnRequestedMonthly' => $withdrawnRequestedMonthly,
            'activeBanners' => $activeBanners,
            'appstatus' => $appstatus['value'] ?? 'false',
            'creditNoteVolume' => $this->moneyFormatIndia(round($creditNoteVolume, 2)),
            'totalCommission' => $totalCommission,
            'commissionMonthly' => $commissionMonthly,
            'bankCount' => $bankCount,
            // For the withdrawal modal: which verified account to pay into
            // (default first), and whether the member has one at all.
            // ALL of the member's accounts, default first — the modal shows every
            // one (so the member can see and choose), and marks which can be paid
            // into (verified) and which cannot yet.
            'withdrawalBanks'  => $this->userBankModel->accountsForWithdrawalChoice((int) $userid),
            'bankVerifiedFlag' => (int) ($this->userModel->find((int) $userid)['bank_verified'] ?? 0),
            'withdrawalBankTotal' => $this->userBankModel->getBankAccountCount((int) $userid),
            'availableIncomes' => $availableIncomes,
            'minAmount' => $minAmount,
            'maxAmount' => $maxAmount,
            // Amount earned but on hold (refund lien + income under review).
            'onHoldAmount' => $onHoldAmount,
            'onHoldFormatted' => $onHoldFormatted,
            'incomeUsedForDues' => $incomeUsedForDues,
            'incomeUsedForDuesFormatted' => $incomeUsedForDuesFormatted,
            // Withdrawable right now = available income rows minus the commission hold.
            'withdrawableNow' => max(0.0, (float) $maxAmount - $refundHold),
            'refundHold' => $refundHold,
            // Income available to offset a pending unit payment (see widget).
            'availableIncomeForOffset' => $availableIncomeForOffset,
            // Admin must enable "Pay with Income" per user (Admin Actions toggle).
            'canPayWithIncome' => (int) ($user['can_pay_with_income'] ?? 0) === 1,
            // Pending purchases (if any) — the pending-payment list on the user
            // dashboard renders one row (with its own Pay Now button) per open
            // purchase. A user can have several part-payments due at once.
            // An empty array means no widget is shown. `pendingPurchase`
            // (singular) is kept for backward-compatibility with any consumer
            // that still expects the most-recent one.
            'pendingPurchases' => $this->paymentModel->getUserPendingPurchases((int) session()->get('user_id')),
            // Penalties accrued per sale, so the pending-payment widget can say
            // what lateness is actually costing. Without this the member reads
            // "please pay immediately" with no consequence attached to ignoring
            // it — the notification promised a penalty and the dashboard, which
            // is where they act, said nothing about one.
            'penaltyBySale'    => $this->penaltiesForUser((int) session()->get('user_id')),
            'pendingPurchase'  => $this->paymentModel->getUserPendingPurchase((int) session()->get('user_id')),
            // Upcoming-payments grid stats (admin dashboard). Initial values
            // are server-rendered; the grid refreshes from getUpcomingPayments()
            // when the page first loads (so totals stay accurate after admin
            // sends a reminder or after a user pays an instalment).
            'upcomingPayments' => (function() use ($projectScope) {
                if (strtolower((string) session()->get('role_name')) !== 'admin') return null;
                try {
                    $rows = $this->paymentModel->getUpcomingInstalments(30, $projectScope);
                    $totals = ['part' => 0.0, '90day' => 0.0, 'emi' => 0.0];
                    foreach ($rows as $r) {
                        $p = $r['plan'] ?? 'part';
                        if (!isset($totals[$p])) $totals[$p] = 0.0;
                        $totals[$p] += (float) $r['amount_due'];
                    }
                    $totals['all'] = $totals['part'] + $totals['90day'] + $totals['emi'];
                    return ['count' => count($rows), 'totals' => $totals];
                } catch (\Throwable $e) {
                    log_message('error', 'upcomingPayments preload error: ' . $e->getMessage());
                    return ['count' => 0, 'totals' => ['part'=>0,'90day'=>0,'emi'=>0,'all'=>0]];
                }
            })(),
            // Admin dashboard "Registry Overview — Distribution": funnel counts
            // for the 9 stage tiles + a monthly throughput series for the chart,
            // all computed from registry_bookings' status + stage timestamps.
            // Gated behind the `registry_chart_enabled` setting (default OFF) so
            // admins can hide it while there is little data to show. Only computed
            // when enabled.
            'showRegistryChart'    => $showRegistryChart,
            'registryDistribution' => $showRegistryChart ? $this->computeRegistryDistribution($projectScope) : null,
            // Project scope — NULL means "All Projects". `scopeProjects` feeds
            // the switcher; `inventoryScope` carries the sold/available figures
            // the scope produced so the view never re-derives them.
            'projectScope'    => $projectScope,
            'projectScopeName'=> $scopeName,
            'scopeProjects'   => $scopeProjects,
            // Below two projects there is nothing to switch between, so the
            // shared partial renders nothing.
            'scopeIsMulti'    => count($scopeProjects) > 1,
            'inventoryScope'  => $inventory,
            // Per-project unit breakdown. `mixed` is true when the member holds
            // different unit types (units vs plots), in which case own/team are
            // NULL and the view shows the breakdown instead of a false total.
            'memberUnits'     => $memberUnits,
            // Portfolio strip (admin only): one card per project with its own
            // inventory and revenue, so the whole estate reads at a glance
            // instead of one project at a time. Rendered ALONGSIDE the scope
            // switcher rather than replacing it.
            'portfolio'       => $role === 'Admin' ? $this->buildPortfolio() : null,
            // Above the threshold the view renders a dropdown instead of
            // segments — same data, constant height.
            'portfolioCompact' => $role === 'Admin'
                && count($this->buildPortfolio()) > self::PORTFOLIO_BAR_MAX,
            // Sub-Admin (Company) dashboard data
            'subAdminTeamCount'   => $subAdminTeamCount,
            'subAdminVerifiedCount' => $subAdminVerifiedCount,
            'subAdminPendingCount'  => $subAdminPendingCount,
            'subAdminTeamSales'     => $this->moneyFormatIndia(round($subAdminTeamSales, 2)),
        ];

        // Member-only "payment submitted / verified" congratulations dialog.
        $data['paymentCelebration'] = strtolower($liveRoleName) === 'user'
            ? (new \App\Services\PaymentCelebration())->forUser((int) $user['id'])
            : null;

        return view('dashboard/index', $data);
    }

    /**
     * Staff (operational) dashboard: the sections the sidebar gives each role,
     * plus a table of only what this person handled themselves.
     *
     * @return array{links: list<array{0:string,1:string,2:string}>, work: array}
     */
    private function staffDashboard(int $roleId, int $verified): array
    {
        $paymentLinks = [
            ['payments/receivedhistory', 'check-circle', 'Approved History'],
            ['payments/rejecthistory',   'crop',         'Rejected / Abandoned'],
            ['payments/upcoming',        'calendar',     'Upcoming Payments'],
        ];

        $links = [];
        if ($roleId === 6) {                                   // AccountsB — Stage B
            $links = array_merge([['payments/bankconfirm', 'pocket', 'Bank Confirm (Stage B)']], $paymentLinks);
        } elseif ($roleId === 5 || $verified === 8) {          // AccountsA (or legacy accounts) — Stage A
            $links = array_merge([['payments/received', 'pocket', 'Verify Details (Stage A)']], $paymentLinks);
        } elseif ($roleId === 7 || $verified === 9) {          // KYC verifier
            $links = [['users/plist', 'user-check', 'Pending KYC'], ['users/vlist', 'users', 'Verified Users'], ['users/rlist', 'user-x', 'Rejected Users']];
        } elseif ($roleId === 8 || $roleId === 9) {            // Withdrawal verification
            $links = [['withdrawals/pending', 'clock', 'Pending Withdrawals'], ['withdrawals/approved', 'check-circle', 'Approved Withdrawals'], ['withdrawals/completed', 'check-square', 'Completed Withdrawals']];
        } elseif ($roleId === 10) {                            // Registry management
            $links = [['registry/calendar', 'calendar', 'Slot Booking'], ['registry/approvedbookings', 'check-circle', 'Approved Slots'], ['registry/processedbookings', 'book-open', 'Processed Reg'], ['registry/missedbookings', 'alert-circle', 'Missed / Overdue']];
        } else {                                               // Configurable roles: by permission
            try {
                $permissions = new \App\Models\RolePermissionModel();
                if ($permissions->hasPermission($roleId, 'project-access', 'can_view')) {
                    $links[] = ['projects/access', 'user-check', 'Project Access'];
                }
                if ($permissions->hasPermission($roleId, 'user-lists', 'can_view')) {
                    $links[] = ['userlists', 'list', 'Member Lists'];
                }
            } catch (\Throwable $e) {
                log_message('error', '[Dashboard] Could not resolve staff role permissions: ' . $e->getMessage());
            }
        }

        // Only what THIS person handled — never the all-members queues an admin
        // sees. Admin-wide pending counts are deliberately not shown here.
        $stage = $roleId === 6 ? 'B' : (($roleId === 5 || $verified === 8) ? 'A' : null);
        $work  = $this->staffOwnWork((int) session()->get('user_id'), $stage, $roleId);

        return ['links' => $links, 'work' => $work];
    }

    /**
     * The staff member's own handled items: summary figures plus a table.
     * Payment stages come from verified_a_by / verified_b_by, withdrawals from
     * serviced_by, everything else from this user's own activity-log entries.
     *
     * @return array{title:string, columns:list<string>, rows:list<list<string>>, stats:list<array{0:string,1:string}>, empty:string}
     */
    private function staffOwnWork(int $me, ?string $stage, int $roleId): array
    {
        $db    = db_connect();
        $today = date('Y-m-d');
        $money = static fn ($n) => '₹' . number_format((float) $n, 2);
        $out   = ['title' => 'My recent activity', 'columns' => [], 'rows' => [], 'stats' => [], 'empty' => 'Nothing handled yet.'];

        try {
            if ($stage !== null) {                                   // AccountsA / AccountsB
                $by = $stage === 'A' ? 'verified_a_by' : 'verified_b_by';
                $at = $stage === 'A' ? 'verified_a_at' : 'verified_b_at';

                $total   = (int) $db->table('payments')->where($by, $me)->countAllResults();
                $sum     = (float) ($db->table('payments')->selectSum('amount_paid')->where($by, $me)->get()->getRow()->amount_paid ?? 0);
                $todayCt = (int) $db->table('payments')->where($by, $me)->where("DATE($at)", $today)->countAllResults();

                $rows = $db->table('payments p')
                    ->select("p.sale_id, CONCAT(u.first_name,' ',u.last_name) AS member, pr.project_name, p.amount_paid, p.payment_method, p.status, p.$at AS handled_at", false)
                    ->join('users u', 'u.id = p.id_user', 'left')
                    ->join('projects pr', 'pr.id = p.project_id', 'left')
                    ->where("p.$by", $me)->orderBy("p.$at", 'DESC')->limit(25)->get()->getResultArray();

                $out['title']   = $stage === 'A' ? 'Payments I verified (Stage A)' : 'Payments I confirmed (Stage B)';
                $out['columns'] = ['Sale ID', 'Member', 'Project', 'Amount', 'Method', 'Status', $stage === 'A' ? 'Verified on' : 'Confirmed on'];
                foreach ($rows as $r) {
                    $out['rows'][] = [(string) $r['sale_id'], trim((string) $r['member']), (string) ($r['project_name'] ?? ''), $money($r['amount_paid']),
                        (string) $r['payment_method'], (string) $r['status'], $r['handled_at'] ? date('d M Y, h:i A', strtotime($r['handled_at'])) : ''];
                }
                $out['stats'] = [['Handled by me', (string) $total], ['Handled today', (string) $todayCt], ['Total amount', $money($sum)]];
                $out['empty'] = 'You have not handled any payments yet.';
            } elseif ($roleId === 8 || $roleId === 9) {              // Withdrawal verification
                $total   = (int) $db->table('withdrawals')->where('serviced_by', $me)->countAllResults();
                $todayCt = (int) $db->table('withdrawals')->where('serviced_by', $me)->where('DATE(serviced_at)', $today)->countAllResults();
                $rows = $db->table('withdrawals w')
                    ->select("CONCAT(u.first_name,' ',u.last_name) AS member, w.amount_requested, w.amount_released, w.status, w.serviced_at", false)
                    ->join('users u', 'u.id = w.user_id', 'left')
                    ->where('w.serviced_by', $me)->orderBy('w.serviced_at', 'DESC')->limit(25)->get()->getResultArray();

                $out['title']   = 'Withdrawals I handled';
                $out['columns'] = ['Member', 'Requested', 'Released', 'Status', 'Handled on'];
                foreach ($rows as $r) {
                    $out['rows'][] = [trim((string) $r['member']), $money($r['amount_requested']), $money($r['amount_released']), (string) $r['status'],
                        $r['serviced_at'] ? date('d M Y, h:i A', strtotime($r['serviced_at'])) : ''];
                }
                $out['stats'] = [['Handled by me', (string) $total], ['Handled today', (string) $todayCt]];
                $out['empty'] = 'You have not handled any withdrawals yet.';
            } else {                                                  // KYC, Registry, configurable roles
                $total   = (int) $db->table('activity_logs')->where('user_id', $me)->where('action NOT LIKE', '%logged in%')->countAllResults();
                $todayCt = (int) $db->table('activity_logs')->where('user_id', $me)->where('action NOT LIKE', '%logged in%')->where('DATE(created_at)', $today)->countAllResults();
                $rows = $db->table('activity_logs')->select('action, module, created_at')
                    ->where('user_id', $me)->where('action NOT LIKE', '%logged in%')
                    ->orderBy('id', 'DESC')->limit(25)->get()->getResultArray();

                $out['columns'] = ['Action', 'Section', 'When'];
                foreach ($rows as $r) {
                    $out['rows'][] = [(string) $r['action'], (string) $r['module'], $r['created_at'] ? date('d M Y, h:i A', strtotime($r['created_at'])) : ''];
                }
                $out['stats'] = [['My actions', (string) $total], ['Today', (string) $todayCt]];
                $out['empty'] = 'No activity recorded yet.';
            }
        } catch (\Throwable $e) {
            log_message('error', '[Dashboard] Could not load staff own work: ' . $e->getMessage());
        }

        return $out;
    }

    /**
     * Per-project cards for the admin portfolio strip.
     *
     * Each project's own inventory and revenue, from the same sources the
     * scoped KPI row uses — inventorySnapshot() for inventory and
     * getTotalReceived()/getTotalSold() for money — so a card and the KPI row
     * agree when that project is selected.
     *
     * @return array<int,array>
     */
    /** @var array|null memo — buildPortfolio() is referenced more than once */
    private ?array $portfolioCache = null;

    private function buildPortfolio(): array
    {
        if ($this->portfolioCache !== null) {
            return $this->portfolioCache;
        }

        $db = $this->projectModel->db;

        // FOUR queries total, whatever the project count. The previous version
        // called inventorySnapshot() + getTotalReceived() + getTotalSold() per
        // project — about 10 round trips each, so 50 projects meant ~500 queries
        // on every dashboard load. Everything below is grouped by project_id
        // instead, which is O(1) in queries and lets the figures stay cheap as
        // the estate grows.
        $verified = "'" . implode("','", PaymentModel::VERIFIED_STATUSES) . "'";

        // 1. Money and units, per project, in one pass.
        $payRows = $db->query(
            "SELECT project_id,
                    SUM(CASE WHEN is_coupon = '0' AND status IN ({$verified}) THEN amount_paid ELSE 0 END) AS revenue,
                    SUM(CASE WHEN status IN ({$verified}) AND DATE(created_at) = CURDATE() THEN amount_paid ELSE 0 END) AS revenue_today,
                    SUM(CASE WHEN status IN ({$verified}) THEN sold_units ELSE 0 END) AS sold,
                    SUM(CASE WHEN status IN ({$verified}) AND DATE(created_at) = CURDATE() THEN sold_units ELSE 0 END) AS sold_today
               FROM payments
              WHERE project_id > 0
              GROUP BY project_id"
        )->getResultArray();

        $pay = [];
        foreach ($payRows as $r) {
            $pay[(int) $r['project_id']] = $r;
        }

        // 2. Plot inventory, per project. Plot projects count PLOTS, not the
        //    nominal total_units figure.
        $plotTotals = [];
        if ($db->tableExists('project_plots')) {
            foreach ($db->query(
                "SELECT project_id, COUNT(*) AS total,
                        SUM(CASE WHEN status IN ('booked','sold') THEN 1 ELSE 0 END) AS sold
                   FROM project_plots GROUP BY project_id"
            )->getResultArray() as $r) {
                $plotTotals[(int) $r['project_id']] = $r;
            }
        }

        // 3. Sellable plots — released in an open phase, area confirmed. Mirrors
        //    ProjectPlotModel::sellableQuery(), grouped.
        $plotSellable = [];
        if ($db->tableExists('project_plots') && $db->tableExists('project_release_phases')) {
            foreach ($db->query(
                "SELECT p.project_id, COUNT(*) AS sellable
                   FROM project_plots p
                   JOIN project_release_phases ph ON ph.id = p.release_phase_id
                  WHERE p.status = 'available' AND p.size_is_provisional = 0 AND ph.is_open = 1
                  GROUP BY p.project_id"
            )->getResultArray() as $r) {
                $plotSellable[(int) $r['project_id']] = (int) $r['sellable'];
            }
        }

        // 4. The projects themselves.
        $cards = [];
        foreach ($this->projectModel->orderBy('id', 'ASC')->findAll() as $p) {
            $id     = (int) $p['id'];
            $isPlot = in_array($p['project_type'] ?? 'unit', ['plot', 'housing', 'both'], true);

            if ($isPlot) {
                $total     = (int) ($plotTotals[$id]['total'] ?? 0);
                $available = (int) ($plotSellable[$id] ?? 0);
            } else {
                $total     = (int) ($p['total_units'] ?? 0);
                $available = max(0, $total - (int) ($p['units_sold'] ?? 0));
            }

            // Units sold come from the ledger, not the denormalised counter,
            // which drifts (projects.units_sold reads 34 against 33 real).
            // Plot projects count PLOTS (booked/sold), not payment sold_units,
            // which can exceed the plot count (190 "sold" of 100 plots).
            $soldUnit = $isPlot
                ? (int) ($plotTotals[$id]['sold'] ?? 0)
                : (int) ($pay[$id]['sold'] ?? 0);

            $cards[] = [
                'id'            => $id,
                'name'          => $p['project_name'],
                'type'          => $p['project_type'] ?? 'unit',
                'status'        => $p['status'] ?? 'active',
                'total'         => $total,
                'sold'          => $soldUnit,
                'available'     => $available,
                // Sell-through against the project's OWN total, never a shared one.
                'pct'           => $total > 0 ? min(100, round(($soldUnit / $total) * 100, 2)) : 0.0,
                'revenue'       => (float) ($pay[$id]['revenue'] ?? 0),
                'revenue_today' => (float) ($pay[$id]['revenue_today'] ?? 0),
                'sold_today'    => (int) ($pay[$id]['sold_today'] ?? 0),
                'unit_label'    => $isPlot ? 'plots' : 'units',
            ];
        }

        return $this->portfolioCache = $cards;
    }

    /**
     * Computes the admin dashboard "Registry Overview — Distribution" data from
     * registry_bookings. Returns the 9 funnel-count tiles plus a monthly
     * throughput series (Request / Received / Uploaded) for the chart.
     *
     * The fulfilment pipeline is linear:
     *   Pending -> Confirmed -> Processed -> Received -> Scanned
     *           -> Uploaded  -> Delivered            (+ Cancelled / Missed)
     * A booking's current `status` is the furthest stage it has reached, so a
     * "reached X or beyond" (funnel) count is the set of statuses at/after X.
     *
     * @return array{tiles: array<string,int>, chart: array{categories: string[], request: int[], received: int[], uploaded: int[]}}
     */
    private function computeRegistryDistribution(?int $projectId = null): array
    {
        $empty = [
            'tiles' => [
                'request_in_process' => 0, 'process_done' => 0, 'process_pending' => 0,
                'process_missed' => 0,
                'registry_done' => 0, 'registry_received' => 0, 'registry_scanned' => 0,
                'registry_uploaded' => 0, 'registry_delivered' => 0, 'delivery_pending' => 0,
            ],
            'chart' => ['categories' => [], 'request' => [], 'received' => [], 'uploaded' => []],
        ];

        try {
            $db = \Config\Database::connect();
            // Table may not exist on a fresh/partial DB — fail soft to zeros.
            if (!$db->tableExists('registry_bookings')) {
                return $empty;
            }
            // A booking still 'Pending' after its date has passed is overdue — it
            // can no longer be approved on that date, so flag it 'Missed' (it then
            // needs rescheduling). Keeps the funnel honest before counting.
            $db->query("UPDATE registry_bookings SET status = 'Missed', updated_at = NOW() WHERE status = 'Pending' AND booking_date < CURDATE()");

            // Every counter follows the dashboard's project scope, so the funnel
            // matches the KPI row above it instead of always showing the company
            // total. NULL = all projects.
            $scoped = static function () use ($db, $projectId) {
                $b = $db->table('registry_bookings');
                if ($projectId !== null) {
                    $b->where('project_id', $projectId);
                }
                return $b;
            };

            $countWhereIn = static function (array $statuses) use ($scoped) {
                return (int) $scoped()->whereIn('status', $statuses)->countAllResults();
            };

            $processedPlus = ['Processed', 'Received', 'Scanned', 'Uploaded', 'Delivered'];
            $receivedPlus  = ['Received', 'Scanned', 'Uploaded', 'Delivered'];
            $scannedPlus   = ['Scanned', 'Uploaded', 'Delivered'];
            $uploadedPlus  = ['Uploaded', 'Delivered'];

            $tiles = [
                // Booked & approved, not yet processed.
                'request_in_process' => (int) $scoped()->where('status', 'Confirmed')->countAllResults(),
                // Processing complete (reached Processed or beyond).
                'process_done'       => $countWhereIn($processedPlus),
                // Awaiting the first admin action.
                'process_pending'    => (int) $scoped()->where('status', 'Pending')->countAllResults(),
                // Booked date passed without action — needs rescheduling.
                'process_missed'     => (int) $scoped()->where('status', 'Missed')->countAllResults(),
                // Registry work done == processing done (same funnel gate).
                'registry_done'      => $countWhereIn($processedPlus),
                'registry_received'  => $countWhereIn($receivedPlus),
                'registry_scanned'   => $countWhereIn($scannedPlus),
                'registry_uploaded'  => $countWhereIn($uploadedPlus),
                'registry_delivered' => (int) $scoped()->where('status', 'Delivered')->countAllResults(),
                // In the pipeline past Processed but not yet Delivered.
                'delivery_pending'   => $countWhereIn(['Processed', 'Received', 'Scanned', 'Uploaded']),
            ];

            // Monthly throughput for the last 10 months (oldest -> newest).
            $categories = $request = $received = $uploaded = [];
            $hasReceivedCol = $db->fieldExists('received_at', 'registry_bookings');
            $hasUploadedCol = $db->fieldExists('uploaded_at', 'registry_bookings');

            for ($i = 9; $i >= 0; $i--) {
                $ts    = strtotime("first day of -{$i} month");
                $ym    = date('Y-m', $ts);
                $categories[] = date('M', $ts);

                $request[] = (int) $scoped()
                    ->where("DATE_FORMAT(created_at, '%Y-%m')", $ym)->countAllResults();

                $received[] = $hasReceivedCol ? (int) $scoped()
                    ->where("DATE_FORMAT(received_at, '%Y-%m')", $ym)->countAllResults() : 0;

                $uploaded[] = $hasUploadedCol ? (int) $scoped()
                    ->where("DATE_FORMAT(uploaded_at, '%Y-%m')", $ym)->countAllResults() : 0;
            }

            return [
                'tiles' => $tiles,
                'chart' => [
                    'categories' => $categories,
                    'request'    => $request,
                    'received'   => $received,
                    'uploaded'   => $uploaded,
                ],
            ];
        } catch (\Throwable $e) {
            log_message('error', 'computeRegistryDistribution error: ' . $e->getMessage());
            return $empty;
        }
    }

    /**
     * A member's units, per project, from user_project_totals.
     *
     * Units are NOT comparable across projects — HYBRID FARMIN sells units out
     * of a 90,000 pool, Nova Grid sells plots — so this never returns a single
     * summed figure unless every project the member holds uses the same unit
     * type. Where they differ, the caller gets the breakdown and shows that
     * instead of an invented total.
     *
     * @return array{own:?int, team:?int, mixed:bool, rows:array}
     */
    private function memberUnits(int $userId, ?int $projectScope): array
    {
        if (!$this->projectModel->db->tableExists('user_project_totals')) {
            return ['own' => 0, 'team' => 0, 'mixed' => false, 'rows' => []];
        }

        $builder = $this->projectModel->db->table('user_project_totals t')
            ->select('t.project_id, t.sold_units, t.team_units, p.project_name')
            ->join('projects p', 'p.id = t.project_id', 'left')
            ->where('t.user_id', $userId);

        if ($this->projectModel->db->fieldExists('project_type', 'projects')) {
            $builder->select('p.project_type');
        }

        if ($projectScope !== null) {
            $builder->where('t.project_id', $projectScope);
        }

        $rows = $builder->orderBy('t.project_id', 'ASC')->get()->getResultArray();

        if (empty($rows)) {
            return ['own' => 0, 'team' => 0, 'mixed' => false, 'rows' => []];
        }

        $types = array_unique(array_map(static fn($r) => $r['project_type'] ?? 'unit', $rows));
        $mixed = count($rows) > 1 && count($types) > 1;

        return [
            // NULL when summing would add units to plots — the view then shows
            // the per-project breakdown rather than a meaningless total.
            'own'   => $mixed ? null : (int) array_sum(array_column($rows, 'sold_units')),
            'team'  => $mixed ? null : (int) array_sum(array_column($rows, 'team_units')),
            'mixed' => $mixed,
            'rows'  => $rows,
        ];
    }

    /**
     * Which project the dashboard is scoped to, or NULL for every project.
     *
     * Precedence: `?project=` on the URL (so a scoped dashboard is linkable)
     * → the last choice held in the session → NULL. An id that no longer
     * resolves falls back to the portfolio view; it must never silently
     * degrade to project 1, which is how the single-project assumptions got
     * baked in originally.
     */
    private function resolveProjectScope(): ?int
    {
        return $this->projectScope()->resolve();
    }

    /** Distinct purchasers with verified money in the selected project scope. */
    private function countPurchasingMembers(?int $projectId): int
    {
        $builder = $this->paymentModel->db->table('payments')
            ->select('COUNT(DISTINCT id_user) AS member_count', false)
            ->whereIn('status', PaymentModel::VERIFIED_STATUSES);
        if ($projectId !== null) {
            $builder->where('project_id', $projectId);
        }
        return (int) ($builder->get()->getRowArray()['member_count'] ?? 0);
    }

    /** Shared scope resolver — one instance per request, memoised. */
    private function projectScope(): \App\Services\ProjectScopeService
    {
        return $this->scopeService ??= new \App\Services\ProjectScopeService($this->projectModel);
    }

    public function getTotalPayment(?int $projectId = null)
    {
        return $this->paymentModel->getTotalReceived($projectId);
    }

    /**
     * Plots whose sale was verified today (distinct plots, not sold_units).
     * NULL scope = every project.
     */
    private function plotsSoldToday(?int $projectId = null): int
    {
        $db = $this->projectModel->db;
        if (! $db->tableExists('project_plots')) {
            return 0;
        }
        $verified = "'" . implode("','", PaymentModel::VERIFIED_STATUSES) . "'";
        $sql = "SELECT COUNT(*) AS c FROM project_plots
                 WHERE status IN ('booked','sold')
                   AND sale_id IN (SELECT sale_id FROM payments
                                    WHERE status IN ({$verified}) AND DATE(created_at) = CURDATE())";
        $binds = [];
        if ($projectId !== null) {
            $sql .= ' AND project_id = ?';
            $binds[] = $projectId;
        }

        return (int) ($db->query($sql, $binds)->getRow()->c ?? 0);
    }

    /** Units sold, from the denormalised counter. NULL = every project. */
    public function getTotalSoldUnits(?int $projectId = null)
    {
        return $this->projectModel->inventorySnapshot($projectId)['sold'];
    }

    public function userTotalPayment($userid = null, ?int $projectId = null)
    {
        return $this->paymentModel->getTotalUserReceived($userid, $projectId);
    }

    public function getTotalSold(?int $projectId = null)
    {
        return $this->paymentModel->getTotalSold($projectId);
    }

    public function userTotalSold($userid = null, ?int $projectId = null)
    {
        return $this->paymentModel->userTotalSold($userid, $projectId);
    }

    public function getTeamEarnings(int $currentUserId)
    {
        $currentUser = $this->userModel->find($currentUserId);
        if (!$currentUser) return [];

        // Staff/sub-admin accounts do not participate in the referral tree and
        // therefore have no ref_code. Do not pass NULL into the strictly typed
        // model method; an empty team is the correct result for those accounts.
        $refCode = trim((string) ($currentUser['ref_code'] ?? ''));
        if ($refCode === '') {
            return [
                'status' => 'success',
                'analysis' => [
                    'highest_team_total' => number_format(0, 2),
                    'highest_team_leader_id' => null,
                    'sum_of_rest_of_teams' => number_format(0, 2),
                ],
                'teams_breakdown' => [],
            ];
        }

        $directDownlines = $this->userModel->getDirectDownlines($refCode);
        $teamTotals = [];
        $teamBreakdown = [];
        $teamProperties = 0;

        foreach ($directDownlines as $downlineUser) {
            $downlineUserId = $downlineUser['id'];
            $teamMembers = $this->userModel->getTeamMembers($downlineUserId);
            $totalPaid = $this->paymentModel->getTotalPaidByUsers($teamMembers);
            $totProperties = $this->userModel->getTotalPropertyByUser($teamMembers);     
            
            $teamTotals[$downlineUserId] = $totalPaid;
            $teamBreakdown[] = [
                'team_leader_id' => $downlineUserId,
                'team_size' => count($teamMembers),
                'total_paid' => $totalPaid,
                'properties' => $totProperties                                  
            ];
            $teamProperties += $totProperties;
        }

        $highestTeamTotal = 0.00;
        $highestTeamId = null;

        if (!empty($teamTotals)) {
            $highestTeamTotal = max($teamTotals);
            $highestTeamId = (string)array_search($highestTeamTotal, $teamTotals);
        }

        $sumOfRest = array_sum($teamTotals) - $highestTeamTotal;

        // total_team_properties is NO LONGER written. It summed units across
        // projects — HYBRID FARMIN units plus Nova Grid plots in one integer —
        // so the number it produced was not an answer to any question. Team
        // units now live per project in user_project_totals.team_units, written
        // by DownlineService.
        //
        // The leg columns are retired too (R3) but still written here for now,
        // so the values stay inspectable while the new rank rule beds in.
        $updateData = [
            'todays_powerleg' => ($highestTeamTotal * 0.70),
            'todays_weaklegs' => $sumOfRest,
            'powerleg_id' => $highestTeamId,
        ];
        
        $this->userModel->update($currentUserId, $updateData);

        return [
            'status' => 'success',
            'analysis' => [
                'highest_team_total' => number_format($highestTeamTotal, 2),
                'highest_team_leader_id' => $highestTeamId,
                'sum_of_rest_of_teams' => number_format($sumOfRest, 2),
            ],
            'teams_breakdown' => $teamBreakdown
        ];
    }

    public function moneyFormatIndia($num) {
        if (!class_exists('NumberFormatter')) {
            return "Rs. " . number_format($num, 2);
        }
        $formatter = new NumberFormatter('en_IN', NumberFormatter::CURRENCY);
        return $formatter->format($num);
    }

    /**
     * AJAX – Return all used credit notes as JSON for the dashboard modal.
     * Route: GET dashboard/getCreditNotes 
     */
    public function getCreditNotes()
    {
        if (!session()->get('email')) {
            return $this->fail('Direct access not allowed.');
        }

        try {
            // Fetch credit notes from the payment model.
            // Expected columns: credit_note_number, user_name, email, amount, applied_at, status
            $notes = $this->paymentModel->getUsedCreditNotes($this->resolveProjectScope());

            if (!is_array($notes)) {
                $notes = [];
            }

            // Calculate total volume (raw numeric sum)
            $rawTotal = array_sum(array_map(function($n) {
                return (float)(isset($n['amount_raw']) ? $n['amount_raw'] : (isset($n['amount']) ? $n['amount'] : 0));
            }, $notes));

            return $this->json([
                'success'      => true,
                'notes'        => $notes,
                'total_count'  => count($notes),
                'total_volume' => $this->moneyFormatIndia(round($rawTotal, 2)),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'getCreditNotes error: ' . $e->getMessage());
            return $this->json([
                'success' => false,
                'message' => 'Unable to fetch credit notes. Please try again.',
            ], 500);
        }
    }

    /**
     * AJAX: return all upcoming instalment payments (Part / 90-Day / Instl.)
     * due within the next N days. Used by the admin dashboard's "Upcoming
     * Payments" grid.
     *
     * Returns: { success, rows[], totals: { part, 90day, emi, all }, count, window_days }
     */
    public function getUpcomingPayments()
    {
        if (!session()->get('email') || strtolower((string) session()->get('role_name')) !== 'admin') {
            return $this->fail('Direct access not allowed.');
        }

        try {
            $days = (int) ($this->request->getGet('days') ?? 30);
            if ($days < 1 || $days > 365) $days = 30;

            // Honour the dashboard's project scope: this endpoint refreshes the
            // grid after page load, so an unscoped result here would silently
            // overwrite the scoped totals rendered with the page.
            $rows = $this->paymentModel->getUpcomingInstalments($days, $this->resolveProjectScope());

            // Per-plan totals (sum of amount_due across each plan's rows)
            $totals = ['part' => 0.0, '90day' => 0.0, 'emi' => 0.0];
            foreach ($rows as $r) {
                $p = $r['plan'] ?? 'part';
                if (!isset($totals[$p])) $totals[$p] = 0.0;
                $totals[$p] += (float) $r['amount_due'];
            }
            $totals['all'] = array_sum([$totals['part'], $totals['90day'], $totals['emi']]);

            // Format totals as Indian-rupee strings for display.
            // moneyFormatIndia() uses NumberFormatter::CURRENCY for en_IN which
            // already includes the ₹ symbol — do NOT prepend another one or
            // the tile shows "₹₹18,630.00".
            $totalsFmt = [
                'part'  => $this->moneyFormatIndia(round($totals['part'],  2)),
                '90day' => $this->moneyFormatIndia(round($totals['90day'], 2)),
                'emi'   => $this->moneyFormatIndia(round($totals['emi'],   2)),
                'all'   => $this->moneyFormatIndia(round($totals['all'],   2)),
            ];

            return $this->json([
                'success'     => true,
                'window_days' => $days,
                'count'       => count($rows),
                'rows'        => $rows,
                'totals'      => $totals,
                'totals_fmt'  => $totalsFmt,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'getUpcomingPayments error: ' . $e->getMessage());
            return $this->json([
                'success' => false,
                'message' => 'Unable to fetch upcoming payments. Please try again.',
            ], 500);
        }
    }

    // /**
    //  * AJAX: send a payment reminder to a specific user for a specific sale_id.
    //  *
    //  * Currently this STUBS the actual send (queue, email service, SMS gateway)
    //  * and just logs the attempt + returns success — wiring the real mailer is
    //  * a separate task. The admin grid still gets useful feedback ("sent" /
    //  * "failed") to mark which reminders have been triggered.
    //  *
    //  * Once you wire the mailer, replace the log_message block with the actual
    //  * sendmail / SES / Twilio call. The body should include the pay-now link
    //  * built below; that's what the user clicks to land on the top-up page.
    //  */
    // public function sendPaymentReminder()
    // {
    //     if (!session()->get('email') || strtolower((string) session()->get('role_name')) !== 'admin') {
    //         return $this->fail('Direct access not allowed.');
    //     }

    //     try {
    //         $post   = $this->request->getPost();
    //         $userId = (int)    ($post['user_id'] ?? 0);
    //         $saleId = trim((string)($post['sale_id'] ?? ''));
    //         $method = strtolower(trim((string)($post['method'] ?? 'email')));  // email|sms|whatsapp
    //         $channels = ['email', 'sms', 'whatsapp'];
    //         if (!in_array($method, $channels, true)) $method = 'email';

    //         // `kind` differentiates the message body: 'instalment' (default,
    //         // routes user to Pay Now page) vs 'tds' (routes user to profile
    //         // TDS-submit section since TDS is paid to the tax authority, not
    //         // to the company).
    //         $kind = strtolower(trim((string)($post['kind'] ?? 'instalment')));
    //         if (!in_array($kind, ['instalment', 'tds'], true)) $kind = 'instalment';

    //         if ($userId <= 0 || $saleId === '') {
    //             return $this->json(['success' => false, 'message' => 'user_id and sale_id are required.'], 422);
    //         }

    //         $user = $this->userModel->find($userId);
    //         if (!$user) {
    //             return $this->json(['success' => false, 'message' => 'User not found.'], 404);
    //         }

    //         // Reminder URL depends on kind:
    //         //   instalment → Pay Now page (user tops up the company)
    //         //   tds        → Profile / TDS-submit anchor (user uploads their
    //         //                challan as proof; nothing is paid to the company)
    //         $actionUrl = ($kind === 'tds')
    //             ? site_url('profile#tds-submit')
    //             : site_url('payments/pay-now/' . rawurlencode($saleId));

    //         // ── Reminder dispatch (STUB) ──────────────────────────────────
    //         // TODO: replace with real mailer / SMS gateway / WhatsApp API
    //         log_message('info', sprintf(
    //             '[REMINDER STUB] kind=%s channel=%s user=%d <%s> sale_id=%s url=%s',
    //             $kind,
    //             $method,
    //             $userId,
    //             $user['email'] ?? '',
    //             $saleId,
    //             $actionUrl
    //         ));

    //         return $this->json([
    //             'success'     => true,
    //             'message'     => ($kind === 'tds' ? 'TDS reminder' : 'Payment reminder') . ' dispatched via ' . $method . '.',
    //             'kind'        => $kind,
    //             'channel'     => $method,
    //             'user_email'  => $user['email'] ?? '',
    //             'user_phone'  => $user['mobile'] ?? '',
    //             'action_url'  => $actionUrl,
    //             // Rotate CSRF hash for the next POST in this session
    //             'csrf_hash'   => csrf_hash(),
    //         ]);
    //     } catch (\Throwable $e) {
    //         log_message('error', 'sendPaymentReminder error: ' . $e->getMessage());
    //         return $this->json([
    //             'success'   => false,
    //             'message'   => 'Unable to send reminder. Please try again.',
    //             'csrf_hash' => csrf_hash(),
    //         ], 500);
    //     }
    // }


    /**
     * AJAX: send a payment reminder to a specific user for a specific sale_id.
     *
     * Generates a fully responsive HTML email layout with a call-to-action button
     * and handles fallback to WhatsApp Web redirect triggers.
     */
    public function sendPaymentReminder()
    {
        if (!session()->get('email') || strtolower((string) session()->get('role_name')) !== 'admin') {
            return $this->fail('Direct access not allowed.');
        }

        try {
            $post     = $this->request->getPost();
            $userId   = (int)    ($post['user_id'] ?? 0);
            $saleId   = trim((string)($post['sale_id'] ?? ''));
            // A dashboard tab opened before the sale-ID prefix changed (GSIPL- → NG-)
            // still posts the old ID; map it so the reminder carries the live one.
            if (strpos($saleId, 'GSIPL-') === 0) {
                $saleId = 'NG-' . substr($saleId, 6);
            }
            $method   = strtolower(trim((string)($post['method'] ?? 'email')));  // email|sms|whatsapp
            $channels = ['email', 'sms', 'whatsapp'];
            if (!in_array($method, $channels, true)) $method = 'email';

            // `kind` differentiates the message body: 'instalment' vs 'tds'
            $kind = strtolower(trim((string)($post['kind'] ?? 'instalment')));
            if (!in_array($kind, ['instalment', 'tds'], true)) $kind = 'instalment';

            if ($userId <= 0 || $saleId === '') {
                return $this->json(['success' => false, 'message' => 'user_id and sale_id are required.'], 422);
            }

            $user = $this->userModel->find($userId);
            if (!$user) {
                return $this->json(['success' => false, 'message' => 'User not found.'], 404);
            }

            // Reminder URL depends on kind
            $actionUrl = ($kind === 'tds')
                ? site_url('profile#tds-submit')
                : site_url('payments/pay-now/' . rawurlencode($saleId));

            $userName = esc($user['name'] ?? 'User');
            $safeSaleId = esc($saleId);

            // ── Dynamic Text & Context Configuration ─────────────────────
            if ($kind === 'tds') {
                $subject = 'Action Required: Submit Your TDS Challan';
                $titleText = 'TDS Document Submission';
                $bodyText = "This is a reminder to upload your TDS challan as proof of tax payment relative to your sale transaction registration (ID: <strong>{$safeSaleId}</strong>). Note that this payment is recorded for tax compliance audits.";
                $buttonText = 'Upload TDS Challan';
                
                // Plain text fallback
                $plainTextMessage = "Dear {$userName},\n\nThis is a reminder to upload your TDS challan as proof of tax payment for sale ID: {$safeSaleId}.\n\nPlease click the link below to upload your documents:\n{$actionUrl}\n\nRegards,\nFinance Team";
            } else {
                $subject = 'Payment Reminder: Upcoming/Overdue Instalment';
                $titleText = 'Upcoming Instalment Due';
                $bodyText = "This is a reminder that an outstanding instalment payment is due for your recorded profile asset under sale ID: <strong>{$safeSaleId}</strong>. Please complete the pending payment top-up securely via our online portal.";
                $buttonText = 'Pay Now';

                // Plain text fallback
                $plainTextMessage = "Dear {$userName},\n\nThis is a reminder that an instalment payment is due for sale ID: {$safeSaleId}.\n\nPlease click the link below to complete your payment:\n{$actionUrl}\n\nRegards,\nFinance Team";
            }

            // ── Clean HTML Email Template with Inline CSS ────────────────
            $htmlMessage = "
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <title>{$subject}</title>
            </head>
            <body style='margin: 0; padding: 0; font-family: \"Segoe UI\", Helvetica, Arial, sans-serif; background-color: #f4f6f9; color: #333333;'>
                <table width='100%' cellpadding='0' cellspacing='0' style='background-color: #f4f6f9; padding: 20px 0;'>
                    <tr>
                        <td align='center'>
                            <table width='100%' max-width='600px' style='max-width: 600px; width: 100%; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border: 1px solid #e1e4e8;' cellpadding='0' cellspacing='0'>
                                <!-- Header Banner -->
                                <tr>
                                    <td style='background-color: #1e293b; padding: 25px; text-align: center;'>
                                        <h2 style='color: #ffffff; margin: 0; font-size: 20px; font-weight: 600; letter-spacing: 0.5px;'>{$titleText}</h2>
                                    </td>
                                </tr>
                                <!-- Main Body -->
                                <tr>
                                    <td style='padding: 30px 25px;'>
                                        <p style='margin-top: 0; margin-bottom: 16px; font-size: 16px; line-height: 24px; color: #1e293b;'>Dear <strong>{$userName}</strong>,</p>
                                        <p style='margin-top: 0; margin-bottom: 24px; font-size: 15px; line-height: 24px; color: #475569;'>{$bodyText}</p>
                                        
                                        <!-- Action Button -->
                                        <table width='100%' cellpadding='0' cellspacing='0' style='margin-bottom: 24px;'>
                                            <tr>
                                                <td align='center'>
                                                    <a href='{$actionUrl}' target='_blank' style='display: inline-block; background-color: #2563eb; color: #ffffff; padding: 12px 28px; font-size: 15px; font-weight: 600; text-decoration: none; border-radius: 6px; box-shadow: 0 2px 4px rgba(37,99,235,0.2);'>{$buttonText}</a>
                                                </td>
                                            </tr>
                                        </table>

                                        <p style='margin-top: 0; margin-bottom: 8px; font-size: 14px; color: #64748b; text-align: center;'>
                                            If the button above does not work, copy and paste the following link into your web browser:
                                        </p>
                                        <p style='margin-top: 0; margin-bottom: 24px; font-size: 13px; color: #2563eb; text-align: center; word-break: break-all;'>
                                            <a href='{$actionUrl}' style='color: #2563eb; text-decoration: underline;'>{$actionUrl}</a>
                                        </p>
                                    </td>
                                </tr>
                                <!-- Footer -->
                                <tr>
                                    <td style='background-color: #f8fafc; padding: 20px; text-align: center; border-top: 1px solid #e2e8f0;'>
                                        <p style='margin: 0 0 4px 0; font-size: 14px; color: #475569; font-weight: 500;'>Regards,</p>
                                        <p style='margin: 0; font-size: 14px; color: #64748b;'>Finance & Operations Team</p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </body>
            </html>";

            $whatsappRedirectUrl = null;

            // ── Reminder dispatch logic ──────────────────────────────────
            if ($method === 'email') {
                $userEmail = $user['email'] ?? '';
                if (empty($userEmail)) {
                    return $this->json(['success' => false, 'message' => 'User does not have a valid email address.'], 400);
                }

                $emailService = \Config\Services::email();
                
                // Set explicitly to HTML mail type
                $emailService->setMailType('html');
                
                $emailService->setTo($userEmail);
                $emailService->setSubject($subject);
                $emailService->setMessage($htmlMessage);
                
                // Attach the alternative clean text message backup
                $emailService->setAltMessage($plainTextMessage);

                if (!$emailService->send()) {
                    log_message('error', 'HTML Email failed to send: ' . $emailService->printDebugger(['headers']));
                    return $this->json(['success' => false, 'message' => 'Failed to send email via SMTP configuration.'], 500);
                }

            } elseif ($method === 'whatsapp') {
                $userPhone = trim((string)($user['mobile'] ?? ''));
                if (empty($userPhone)) {
                    return $this->json(['success' => false, 'message' => 'User does not have a valid mobile number.'], 400);
                }

                $cleanPhone = preg_replace('/[^0-9]/', '', $userPhone);
                // For WhatsApp Web, we keep a readable markdown text string layout format
                $whatsappRedirectUrl = 'https://wa.me/' . $cleanPhone . '?text=' . rawurlencode($plainTextMessage);

            } elseif ($method === 'sms') {
                log_message('info', '[SMS STUB triggered for phone]: ' . ($user['mobile'] ?? ''));
            }

            return $this->json([
                'success'     => true,
                'message'     => ($kind === 'tds' ? 'TDS reminder' : 'Payment reminder') . ' processed via ' . $method . '.',
                'kind'        => $kind,
                'channel'     => $method,
                'user_email'  => $user['email'] ?? '',
                'user_phone'  => $user['mobile'] ?? '',
                'action_url'  => $actionUrl,
                'redirect_url'=> $whatsappRedirectUrl,
                'csrf_hash'   => csrf_hash(),
            ]);

        } catch (\Throwable $e) {
            log_message('error', 'sendPaymentReminder error: ' . $e->getMessage());
            return $this->json([
                'success'   => false,
                'message'   => 'Unable to send reminder. Please try again.',
                'csrf_hash' => csrf_hash(),
            ], 500);
        }
    }

    /**
     * Return a JSON response. Wraps $this->response->setJSON() directly so
     * we don't depend on extending ResourceController.
     */
    private function json(array $body, int $status = 200)
    {
        return $this->response
            ->setStatusCode($status)
            ->setContentType('application/json')
            ->setJSON($body);
    }

    private function fail(string $message = 'Unauthorized.', int $status = 401)
    {
        return $this->json(['success' => false, 'message' => $message], $status);
    }

    /**
     * Penalty position per sale for the member's pending-payment widget.
     *
     * Returns [sale_id => ['accrued','waived','outstanding','days','per_day',
     * 'days_overdue']]. `per_day` is what ANOTHER day of delay costs — the
     * figure that actually changes behaviour, and the one the old notification
     * quoted while charging nothing.
     */
    private function penaltiesForUser(int $userId): array
    {
        if ($userId <= 0) {
            return [];
        }

        $db  = \Config\Database::connect();
        $svc = new \App\Services\PenaltyService();

        if (!$svc->isEnabled()) {
            return [];
        }

        $rows = $db->query(
            "SELECT sale_id,
                    COUNT(*)                        AS days,
                    SUM(penalty_amount)             AS accrued,
                    SUM(waived_amount)              AS waived,
                    SUM(penalty_amount - waived_amount - paid_amount) AS outstanding,
                    MAX(days_overdue)               AS days_overdue,
                    MAX(base_amount)                AS base_amount
               FROM payment_penalties
              WHERE id_user = ?
              GROUP BY sale_id",
            [$userId]
        )->getResultArray();

        $rate = $svc->ratePercent();
        $out  = [];
        foreach ($rows as $r) {
            $outstanding = max(0.0, round((float) $r['outstanding'], 2));
            $out[$r['sale_id']] = [
                'days'         => (int) $r['days'],
                'days_overdue' => (int) $r['days_overdue'],
                'accrued'      => round((float) $r['accrued'], 2),
                'waived'       => round((float) $r['waived'], 2),
                'outstanding'  => $outstanding,
                // Tomorrow's charge, from today's base.
                'per_day'      => round((float) $r['base_amount'] * ($rate / 100), 2),
                'rate'         => $rate,
            ];
        }
        return $out;
    }
}
