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
        $payees = $this->incomeModel->getIncomeReport($userId);
        $data = [
            'title' => 'Direct Income',
            'payees' => $payees,
        ];
        // var_dump($data);exit();
        return view('income/directincome', $data);
    }

    /**
     * Lists all users.
     */
    public function passUpIncome()
    {
        $userId = esc(session()->get('user_id'));
        $payees = $this->incomeModel->getIncomeReport($userId);
        $data = [
            'title' => 'PassUp Income',
            'payees' => $payees,
        ];
        
        return view('income/passupincome', $data);
    }

    /**
     * Lists all users.
     */
    public function rankIncome()
    {
        $userRank = esc(session()->get('rank_id'));
        $userId = esc(session()->get('user_id'));
        // $current_user_rank = $this->rankModel->where('rank_id', $userRank)->first();
        // // $upgraded_rank = $this->rankUpgradeModel->select('new_rank_id')->where('user_id', $userId)->findAll();
        // $upgraded_rank = $this->rankUpgradeModel->where('user_id', $userId)->findAll();
        $upgraded_rank = $this->rankModel->getRanksWithUpgradesForUser($userId);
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
            'ranks' => $upgraded_rank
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
        $payees = $this->incomeModel->getAllIncomeReport('direct');
        $data = [
            'title' => 'Direct Income',
            'payees' => $payees,
        ];
        // var_dump($data);exit();
        return view('income/directincome', $data);
    }

    /**
     * Lists all users.
     */
    public function adminPassUpIncome()
    {
        $userId = esc(session()->get('user_id'));
        $payees = $this->incomeModel->getAllIncomeReport('passup');
        $data = [
            'title' => 'PassUp Income',
            'payees' => $payees,
        ];
        
        return view('income/passupincome', $data);
    }

    /**
     * Lists all users.
     */
    public function adminRankIncome()
    {
        $data = [
            'title' => 'Manage Users',
            'ranks' => $this->rankModel->findAll(),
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