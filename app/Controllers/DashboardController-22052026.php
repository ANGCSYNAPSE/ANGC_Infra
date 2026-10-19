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
            // Upcoming-payments grid stats (admin dashboard). Initial values
            // are server-rendered; the grid refreshes from getUpcomingPayments()
            // when the page first loads (so totals stay accurate after admin
            // sends a reminder or after a user pays an instalment).
            'upcomingPayments' => (function() {
                if (strtolower((string) session()->get('role_name')) !== 'admin') return null;
                try {
                    $rows = $this->paymentModel->getUpcomingInstalments(30);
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
            return $this->fail('Direct access not allowed.');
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

            $rows = $this->paymentModel->getUpcomingInstalments($days);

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
}