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
        $totUsers = 0; $totalIncome = 0; $totalCommission = 0;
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
        $email = $this->session->get('email');
        $user = $this->userModel->where('email', $email)->first();
        $sponsor = $user['ref_code'];
        $userid = $user['id'];
        $userType = $user['verified'];
        $project = $this->projectModel->orderBy('id', 'DESC')->first();
        
        $this->getTeamEarnings($user['id']);
        $user = $this->userModel->where('email', $email)->first(); // Refresh User Data
        
        $pid = $this->userModel->where('id', $user['powerleg_id'])->first();
        if ($pid) {
            $name = $pid['first_name'].' '.$pid['last_name'];
        }
        $selfPurchase = $this->moneyFormatIndia(round($user['total_purchase_value'],2)); 
        $totalSoldSelf = $user['sold_units'];

        $creditNoteVolume = $this->paymentModel->getTotalCreditNoteVolume();

        if (!$project){
            $balanceunits = 0;
            $role = $this->session->get('role_name');
            $withdrawalBalance = 0;
        } else {
            $balanceunits = $project['total_units'] - $project['units_sold'];
            $totalProperties = $project['total_units'];
            $totPaidTeamUsers = $this->userModel->countPaidTeamMembers($sponsor);
            $minWithdrawalAmount = (int)$project['min_withdrawal_value'];
            
            $role = $this->session->get('role_name');
            if ($role === 'Admin'){
                $total = $this->getTotalPayment();
                $sold = $this->getTotalSold();
                $totalUnverifiedRevenue = $total['unverified_total'];
                $totalUnverifiedSale = $sold['unverified_sale']; 
                $totalPayment = $total['grand_total'];
                $todaysPayment = $total['today_total'];
                $totalSold = $this->getTotalSoldUnits();
                $totalTeamSold = $user['total_team_properties'];
                $todaysSold = $sold['today_sold'];
                $totUsers = $this->userModel->countAllVerifiedUsers();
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
                $total = $this->userTotalPayment($userid);
                $sold = $this->userTotalSold($userid);
                $totalUnverifiedRevenue = $total['unverified_total'];
                $totalUnverifiedSale = $sold['unverified_sale'];
                $totalPayment = $total['grand_total'];
                $todaysPayment = $total['today_total'];
                $todaysTeamVolumeValue = $user['todays_team_volume'];
                $totalSold = $sold['total_sold'];
                $totalTeamSold = $user['total_team_properties'];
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
        }
        
        // Fetch Income details (Now cumulative based on updated model)
        $directIncome = $this->incomeModel->GetDirectIncome($userid, $userType);  
        $passUpIncome = $this->incomeModel->GetPassUpIncome($userid, $userType);
        $rankIncome = $this->incomeModel->GetRankIncome($userid, $userType);
        $lifeTimeIncome = $this->incomeModel->GetLifeTimeIncome($userid, $userType);
        
        $tc = $this->incomeModel->getTotalIncome(($role === 'Admin' ? null : $userid));
        $totalCommission = $this->moneyFormatIndia(round($tc, 2));

        // Calculate Lifetime Sum of earnings
        $tw = (float)$directIncome['grand_total'] + (float)$passUpIncome['grand_total'] + (float)$lifeTimeIncome['grand_total'];
        
        $totalWithdrawalSum = $this->moneyFormatIndia($tw);
        
        // Available to Withdraw = Lifetime Sum - (Total Completed + Total Pending + Total Processing)
        $rawWithdrawalBalance = $tw - ($withdrawalDoneValue + $userWithdrawalpending + $withdrawalProcessingValue);
        $withdrawalBalance = $this->moneyFormatIndia($rawWithdrawalBalance);
        
        $totalIncome = $this->moneyFormatIndia($tw);
        $activeBanners = $this->bannerModel->getActiveBanners();
        $availableIncomes = $this->incomeModel->getAvailableIncomes($userid);

        $minAmount = !empty($availableIncomes) ? min(array_column($availableIncomes, 'income_amount')) : 0;
        $maxAmount = !empty($availableIncomes) ? array_sum(array_column($availableIncomes, 'income_amount')) : 0;

        $data = [
            'title' => 'Dashboard',
            'user_email' => $this->session->get('email'),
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
            'totalTeamVolume' => $this->moneyFormatIndia(round($user['total_team_purchase'], 2)),
            'totalTeamVolumeRaw' => round($user['total_team_purchase'], 2),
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
            'newUserWithdrawalRequest' => $this->moneyFormatIndia($newUserWithdrawalRequestVal),
            'newUserWithdrawalRequestCount' => $newUserWithdrawalRequestCount,
            'totalIncome' => $totalIncome,
            'activeBanners' => $activeBanners,
            'appstatus' => $appstatus['value'] ?? 'false',
            'creditNoteVolume' => $this->moneyFormatIndia(round($creditNoteVolume, 2)),
            'totalCommission' => $totalCommission,
            'bankCount' => $bankCount,
            'availableIncomes' => $availableIncomes,
            'minAmount' => $minAmount,
            'maxAmount' => $maxAmount,
            // Pending purchase (if any) — pending-payment widget on user dashboard
            // reads this. NULL means no widget is shown.
            'pendingPurchase' => $this->paymentModel->getUserPendingPurchase((int) session()->get('user_id')),
        ];

        return view('dashboard/index', $data); 
    }

    public function getTotalPayment()
    {
        return $this->paymentModel->getTotalReceived();
    }

    public function getTotalSoldUnits()
    {
        $data = $this->projectModel->where('id', '1')->first();
        return $data['units_sold'] ?? 0;
    }

    public function userTotalPayment($userid = null)
    {
        return $this->paymentModel->getTotalUserReceived($userid);
    }

    public function getTotalSold()
    {
        return $this->paymentModel->getTotalSold();
    }

    public function userTotalSold($userid = null)
    {
        return $this->paymentModel->userTotalSold($userid);
    }

    public function getTeamEarnings(int $currentUserId)
    {
        $currentUser = $this->userModel->find($currentUserId);
        if (!$currentUser) return [];

        $directDownlines = $this->userModel->getDirectDownlines($currentUser['ref_code']);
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

        $updateData = [
            'todays_powerleg' => ($highestTeamTotal * 0.70),
            'todays_weaklegs' => $sumOfRest,
            'powerleg_id' => $highestTeamId,
            'total_team_properties' => $teamProperties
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
            return $this->failUnauthorized('Direct access not allowed.');
        }

        try {
            // Fetch credit notes from the payment model.
            // Expected columns: credit_note_number, user_name, email, amount, applied_at, status
            $notes = $this->paymentModel->getUsedCreditNotes();

            if (!is_array($notes)) {
                $notes = [];
            }

            // Calculate total volume (raw numeric sum)
            $rawTotal = array_sum(array_map(function($n) {
                return (float)(isset($n['amount_raw']) ? $n['amount_raw'] : (isset($n['amount']) ? $n['amount'] : 0));
            }, $notes));

            return $this->respond([
                'success'      => true,
                'notes'        => $notes,
                'total_count'  => count($notes),
                'total_volume' => $this->moneyFormatIndia(round($rawTotal, 2)),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'getCreditNotes error: ' . $e->getMessage());
            return $this->respond([
                'success' => false,
                'message' => 'Unable to fetch credit notes. Please try again.',
            ], 500);
        }
    }
}