<?php // app/Controllers/UserController.php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\UserDataTableModel;
use App\Models\RoleModel;
use App\Models\RankModel;
use App\Models\RankUpgradeModel;
use App\Models\IncomeModel;
use CodeIgniter\I18n\Time;

class IncomeController extends BaseController
{


    protected $userModel;
    protected $userDataModel;
    protected $roleModel;
    protected $rankModel;
    protected $rankUpgradeModel;
    protected $incomeModel;


    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->userDataModel = new UserDataTableModel();
        $this->roleModel = new RoleModel();
        $this->rankModel = new RankModel();
        $this->rankUpgradeModel = new RankUpgradeModel();
        $this->incomeModel = new IncomeModel();
    }

    /**
     * Lists all users.
     */
    public function index()
    {
        $data = [
            'title' => 'Manage Users',
            'users' => $this->userModel->getUsersWithRoles(),
        ];
        return view('users/index', $data);
    }

    /**
     * Lists all users.
     */
    public function directIncome()
    {
        $userId = esc(session()->get('user_id'));
        $scope  = new \App\Services\ProjectScopeService();
        $payees = $this->incomeModel->getIncomeReport($userId, $scope->resolve());
        $data = array_merge([
            'title' => 'Direct Income',
            'payees' => $payees,
        ], $scope->viewData());
        // var_dump($data);exit();
        return view('income/directincome', $data);
    }

    /**
     * Lists all users.
     */
    public function passUpIncome()
    {
        $userId = esc(session()->get('user_id'));
        $scope  = new \App\Services\ProjectScopeService();
        $payees = $this->incomeModel->getIncomeReport($userId, $scope->resolve());
        $data = array_merge([
            'title' => 'PassUp Income',
            'payees' => $payees,
        ], $scope->viewData());

        return view('income/passupincome', $data);
    }

    /**
     * Lists all users.
     */
    public function rankIncome()
    {
        // This is a member's own rank ladder; the admin has a separate report.
        if (strtolower((string) session()->get('role_name')) === 'admin') {
            return redirect()->to('/income/adminrankincome');
        }
        $userId = esc(session()->get('user_id'));
        // The member's CURRENT rank comes from the database. session('rank_id') is only
        // what the member had at login, so a rank upgraded since (automatically after a
        // sale, or by an admin) never showed here until they logged out and in again.
        $freshRank = $this->userModel->select('rank_id')->find((int) $userId);
        $userRank  = (int) ($freshRank['rank_id'] ?? session()->get('rank_id'));
        if ($userRank > 0) {
            session()->set('rank_id', $userRank);          // keep the session in step
        }
        $currentRankRow   = $userRank > 0 ? $this->rankModel->find($userRank) : null;
        $currentRankValue = $currentRankRow ? (float) $currentRankRow->rank_value : 0.0;
        // $current_user_rank = $this->rankModel->where('rank_id', $userRank)->first();
        // // $upgraded_rank = $this->rankUpgradeModel->select('new_rank_id')->where('user_id', $userId)->findAll();
        // $upgraded_rank = $this->rankUpgradeModel->where('user_id', $userId)->findAll();
        // Scope the ladder to the project the member's own rank sits on. Without
        // this the member saw every project's ladder in one list — ~41 steps with
        // duplicate names and percentages, and no way to tell them apart.
        $ladderProjectId = $this->rankModel->projectOfRank((int) $userRank);
        $upgraded_rank   = $this->rankModel->getRanksWithUpgradesForUser($userId, $ladderProjectId);
        // var_dump($upgraded_rank); exit();
        // $current_user_upgraded_rank = array(); 
        // // $current_user_upgraded_rank = array();
        // $i=0;
        // foreach ($upgraded_rank as $rank){
        //     $current_user_upgraded_rank[$i] = $rank['new_rank_id'];
        //     $i++;
        // }
        
        // $data = [
        //     'title' => 'Manage Users',
        //     'ranks' => $this->rankModel->findAll(),
        //     'current_user_rank_id' => $current_user_rank->rank_id,
        //     'current_user_upgraded_rank' => $current_user_upgraded_rank
        // ];
        $data = [
            'title' => 'Manage Users',
            'ranks' => $upgraded_rank,
            // Rank LEVELS are global (a member holds the level on every project), so the ladder
            // marks progress by percentage, not by which project's rank row an upgrade was filed on.
            'currentRankValue' => $currentRankValue,
            'ladderName' => $ladderProjectId
                ? ((new \App\Models\ProjectModel())->find($ladderProjectId)['project_name'] ?? null)
                : null,
        ];
        return view('income/rankincome', $data);
    }

    /**
     * Generate Lifetime Income
     */
    public function generateLTI(){
        return $this->incomeModel->generateLifeTimeIncome();
    }

    /**
     * Lists all users.
     */
    public function lifetimeIncome()
    {
        $userId = esc(session()->get('user_id'));
        $roleId = esc(session()->get('role_id'));
        $result = $this->incomeModel->where('income_type', 'lifetime')
                                ->where('status', 'available')
                                ->where('id_user', $userId)
                                ->findAll();
        $incomeData = []; $x = 0; $monthsTotal= 0;
        foreach( $result as $r){
            $dateString = $r->created_at;

            // 1. Parse the string into a Time object
            $time = Time::parse($dateString);

            // --- Option A: Get Numeric Values ---
            $day   = $time->getDay();   // Output: 11
            $month = $time->getMonth(); // Output: 12

            // --- Option B: Get Textual Names (English/Localized) ---
            $monthName = $time->toLocalizedString('MMMM'); // Output: December
            $shortMonth = $time->toLocalizedString('MMM');  // Output: Dec

            // --- Option C: Get Full Date Only ---
            $justDate = $time->toDateString();
            $monthsTotal = (float)$r->income_amount * 100;
            $incomeData[$x] = [
                'sno' => ($x+1),
                'qualified_month' => '',
                'totalMonthly' => $monthsTotal,
                'onepercent' => $r->income_amount,
                'date' => $justDate,
                'status' => $r->status
            ];
            $x++;
        }
        $data = [
            'title' => 'User LifeTime Income',
            'incomeData' => $incomeData,
        ];
        // var_dump($incomeData);exit();
        return view('income/lifetimeincome', $data);
    }

    /**
     * Lists all users.
     */
    public function adminDirectIncome()
    {
        $userId = esc(session()->get('user_id'));
        $scope  = new \App\Services\ProjectScopeService();
        $payees = $this->incomeModel->getAllIncomeReport('direct', $scope->resolve());
        $data = array_merge([
            'title' => 'Direct Income',
            'payees' => $payees,
        ], $scope->viewData());
        // var_dump($data);exit();
        return view('income/directincome', $data);
    }

    /**
     * Lists all users.
     */
    public function adminPassUpIncome()
    {
        $userId = esc(session()->get('user_id'));
        $scope  = new \App\Services\ProjectScopeService();
        $payees = $this->incomeModel->getAllIncomeReport('passup', $scope->resolve());
        $data = array_merge([
            'title' => 'PassUp Income',
            'payees' => $payees,
        ], $scope->viewData());

        return view('income/passupincome', $data);
    }

    /**
     * Admin view — all users' achieved ranks with user info and upgrade details.
     */
    public function adminRankIncome()
    {
        $db = \Config\Database::connect();

        $ranks = $db->table('rank_upgrades ru')
            ->select('
                ru.user_id,
                u.first_name,
                u.last_name,
                r.rank_id,
                r.rank_name,
                r.rank_value,
                r.rank_inr_value,
                r.project_id,
                p.project_name,
                ru.rewards,
                ru.reward_pic,
                ru.upgrade_mode,
                ru.comments,
                ru.upgraded_at
            ')
            ->join('users u',       'u.id = ru.user_id',       'left')
            ->join('ranks r',       'r.rank_id = ru.new_rank_id', 'left')
            // Each rank belongs to exactly one project's ladder, so an upgrade
            // history spanning projects needs the project named — "Consultant
            // 6%" is otherwise ambiguous across near-identical ladders.
            ->join('projects p',    'p.id = r.project_id',     'left')
            ->where('ru.upgrade_mode', 'Auto')
            ->orderBy('ru.upgraded_at', 'DESC')
            ->get()
            ->getResult();

        // Projects that actually appear in the history — drives the segmented
        // filter. Built from the rows so an empty project never gets a segment.
        $projectList = [];
        foreach ($ranks as $r) {
            $pid = (int) ($r->project_id ?? 0);
            if ($pid > 0 && !isset($projectList[$pid])) {
                $projectList[$pid] = ['id' => $pid, 'project_name' => $r->project_name ?? ('Project #' . $pid)];
            }
        }

        $data = [
            'title'       => 'All Rank Achievements',
            'ranks'       => $ranks,
            'projectList' => array_values($projectList),
        ];
        return view('income/rankincome', $data);
    }

    /**
     * Lists all users.
     */
    public function adminLifetimeIncome()
    {
        $result = $this->incomeModel->getAllIncomeReport('lifetime');
        // var_dump($result); exit();
        $incomeData = []; $x = 0; $monthsTotal= 0;
        foreach( $result as $r){
            $dateString = $r['income_date'];

            // 1. Parse the string into a Time object
            $time = Time::parse($dateString);

            // --- Option A: Get Numeric Values ---
            $day   = $time->getDay();   // Output: 11
            $month = $time->getMonth(); // Output: 12

            // --- Option B: Get Textual Names (English/Localized) ---
            $monthName = $time->toLocalizedString('MMMM'); // Output: December
            $shortMonth = $time->toLocalizedString('MMM');  // Output: Dec

            // --- Option C: Get Full Date Only ---
            $justDate = $time->toDateString();
            $monthsTotal = (float)$r['income_amount'] * 100;
            $incomeData[$x] = [
                'income_id' => $r['income_id'],
                'sno' => ($x+1),
                'qualified_month' => '',
                'totalMonthly' => $monthsTotal,
                'onepercent' => $r['income_amount'],
                'date' => $justDate,
                'status' => $r['status']
            ];
            $x++;
        }
        $data = [
            'title' => 'Manage Users',
            'incomeData' => $incomeData,
        ];
        return view('income/adminlti', $data);
    }

    /***
     * Update Income status from Available to 
     */
    public function updInc(int $id){
        $result = $this->incomeModel->where('id', $id)->first();
        $data = ['title' => 'Update Income Status',
                'user' => $result,
            ];
        return view('income/updinc', $data);
    }
}