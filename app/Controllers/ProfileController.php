<?php // app/Controllers/ProfileController.php (NO CHANGES)

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\ActivityLogModel;
use App\Models\ShortUrlModel;
use App\Models\RankModel;
use App\Models\RankUpgradeModel;
use App\Models\UserGstModel;
use App\Models\IncomeModel;

class ProfileController extends BaseController
{
    protected $userModel;
    protected $activityLogModel;
    protected $shortUrlModel;
    protected $rankModel;
    protected $rankUpgradeModel;
    protected $userGstModel;
    protected $incomeModel;
    private $id;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->activityLogModel = new ActivityLogModel();
        $this->shortUrlModel = new ShortUrlModel();
        $this->rankModel = new RankModel();
        $this->rankUpgradeModel = new RankUpgradeModel();
        $this->userGstModel = new UserGstModel();
        $this->incomeModel  = new IncomeModel();
        $this->id = session()->get('user_id');
        helper(['form', 'url']);
    }

    /**
     * Displays the logged-in user's profile. 
     */
    public function index()
    {
        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);
        // var_dump($user);exit();
        
        
        if (!$user) {
            // This should ideally not happen if session is valid
            session()->setFlashdata('error', 'Your user profile could not be found.');
            return redirect()->to('/logout');
        }

        $rankd = $user['rank_id'];     //Check if Admin

        if ($rankd == '0'){
            $rank       = 'Admin';
            $rankValue  = null;
        }else{
            $r          = $this->rankModel->where('rank_id',$user['rank_id'])->first();
            // Guard against a missing rank row so the profile never 500s.
            $rank       = $r ? $r->rank_name  : 'User';
            $rankValue  = $r ? $r->rank_value : null;  // percentage e.g. 5.00
        }

        // Fetch GST record for the profile view
        $gstRecord = $this->userGstModel->getByUser($userId);

        // Calculate total income from the incomes table
        $db = \Config\Database::connect();
        $totalIncomeRow = $db->table('incomes')
            ->selectSum('income_amount', 'total_income')
            ->where('id_user', $userId)
            ->get()->getRowArray();
        $totalIncome = max(0, $totalIncomeRow['total_income'] ?? 0);

        $longurl = "register?ref=".urlencode($user['ref_code']);
        // Safe default so EVERY user state renders. The specific branches below
        // override this; states that match no branch (e.g. verified=2 with an
        // incomplete profile) fall back to it instead of leaving $data empty,
        // which 500s the view with "Undefined variable $user".
        $data = [
            'title'             => 'My Profile',
            'user'              => $user,
            'rankname'          => $rank,
            'rank_value'        => $rankValue,
            'ref'               => '',
            'validation'        => \Config\Services::validation(),
            'gstRecord'         => $gstRecord,
            'total_income'      => $totalIncome,
            'is_gst_registered' => (int) ($user['is_gst_registered'] ?? 0),
        ];
        // var_dump($longurl);exit();

        //check if user account is verified, then only show the referral link & code
        if ((($user['profile_upd'] == "1")&&($user['verified'] == '3'))|| ($user['verified'] == '4')&&($user['status'] == 'active')){          //Check if User is Verified or User is Admin

            $data = [
                'title' => 'My Profile',
                'user' => $user,
                'rankname' => $rank,
                'rank_value' => $rankValue,
                'ref' => $this->shorten($longurl),
                'validation' => \Config\Services::validation(), // For validation errors
                'gstRecord' => $gstRecord,
                'total_income' => $totalIncome,
                'is_gst_registered' => (int)($user['is_gst_registered'] ?? 0)
            ];
        }else if (($user['profile_upd'] == "0")&&($user['verified'] == '0')&&($user['status'] == 'active')){    //Un Verified User with incomplete profile
            $data = [
                'title' => 'My Profile',
                'user' => $user,
                'rankname' => $rank,
                'rank_value' => $rankValue,
                'ref' => '',
                'validation' => \Config\Services::validation(), // For validation errors
                'gstRecord' => $gstRecord,
                'total_income' => $totalIncome,
                'is_gst_registered' => (int)($user['is_gst_registered'] ?? 0)
            ];
        }else if (($user['profile_upd'] == "0")&&($user['verified'] == '3')&&($user['status'] == 'active')){    //Verified User with incomplete profile
            $data = [
                'title' => 'My Profile',
                'user' => $user,
                'rankname' => $rank,
                'rank_value' => $rankValue,
                'ref' => '',
                'validation' => \Config\Services::validation(), // For validation errors
                'gstRecord' => $gstRecord,
                'total_income' => $totalIncome,
                'is_gst_registered' => (int)($user['is_gst_registered'] ?? 0)
            ];
        }else if (($user['profile_upd'] == "1")&&($user['verified'] == '0')&&($user['status'] == 'active')){    //Profile complete, but not submitted for Verification
            $data = [
                'title' => 'My Profile',
                'user' => $user,
                'rankname' => $rank,
                'rank_value' => $rankValue,
                'ref' => '',
                'validation' => \Config\Services::validation(), // For validation errors
                'gstRecord' => $gstRecord,
                'total_income' => $totalIncome,
                'is_gst_registered' => (int)($user['is_gst_registered'] ?? 0)
            ];
        }else if (($user['profile_upd'] == "1")&&($user['verified'] == '1')&&($user['status'] == 'active')){    //NO MORE IN USE Profile Complete and Submitted for Verification 
            $data = [
                'title' => 'My Profile',
                'user' => $user,
                'rankname' => $rank,
                'rank_value' => $rankValue,
                'ref' => '',
                'validation' => \Config\Services::validation(), // For validation errors
                'gstRecord' => $gstRecord,
                'total_income' => $totalIncome,
                'is_gst_registered' => (int)($user['is_gst_registered'] ?? 0)
            ];
        }else if (($user['profile_upd'] == "1")&&($user['verified'] == '2')&&($user['status'] == 'active')){    //Profile Complete and Submitted for Verification

            $data = [
                'title' => 'My Profile',
                'user' => $user,
                'rankname' => $rank,
                'rank_value' => $rankValue,
                'ref' => '',
                'validation' => \Config\Services::validation(), // For validation errors
                'gstRecord' => $gstRecord,
                'total_income' => $totalIncome,
                'is_gst_registered' => (int)($user['is_gst_registered'] ?? 0)
            ];
        }else if (($user['profile_upd'] == "1")&&($user['verified'] == '11')&&($user['status'] == 'active')){    //Profile Complete and Active for Payment

            $data = [
                'title' => 'My Profile',
                'user' => $user,
                'rankname' => $rank,
                'rank_value' => $rankValue,
                'ref' => $this->shorten($longurl),
                'validation' => \Config\Services::validation(), // For validation errors
                'gstRecord' => $gstRecord,
                'total_income' => $totalIncome,
                'is_gst_registered' => (int)($user['is_gst_registered'] ?? 0)
            ];
        }else if (($user['profile_upd'] == "0")&&($user['verified'] == '11')&&($user['status'] == 'active')){    //Profile Complete and Active for Payment

            $data = [
                'title' => 'My Profile',
                'user' => $user,
                'rankname' => $rank,
                'rank_value' => $rankValue,
                'ref' => $this->shorten($longurl),
                'validation' => \Config\Services::validation(), // For validation errors
                'gstRecord' => $gstRecord,
                'total_income' => $totalIncome,
                'is_gst_registered' => (int)($user['is_gst_registered'] ?? 0)
            ];
        }else if (($user['profile_upd'] == "1")&&($user['verified'] == '5')&&($user['status'] == 'active')){     //Rejected during User Verification
            $data = [
                'title' => 'My Profile',
                'user' => $user,
                'rankname' => $rank,
                'rank_value' => $rankValue,
                'ref' => '',
                'validation' => \Config\Services::validation(), // For validation errors
                'gstRecord' => $gstRecord,
                'total_income' => $totalIncome,
                'is_gst_registered' => (int)($user['is_gst_registered'] ?? 0)
            ];
        } else if (($user['profile_upd'] == "1")&&($user['verified'] == '6')&&($user['status'] == 'active')){   //Profile Complete Pending KYC

            $data = [
                'title' => 'My Profile',
                'user' => $user,
                'rankname' => $rank,
                'rank_value' => $rankValue,
                'ref' => $this->shorten($longurl),
                'validation' => \Config\Services::validation(), // For validation errors
                'gstRecord' => $gstRecord,
                'total_income' => $totalIncome,
                'is_gst_registered' => (int)($user['is_gst_registered'] ?? 0)
            ];
        } else if (($user['profile_upd'] == "1")&&($user['verified'] == '7')&&($user['status'] == 'active')){   //Profile Complete & Company User

            $data = [
                'title' => 'My Profile',
                'user' => $user,
                'rankname' => $rank,
                'rank_value' => $rankValue,
                'ref' => $this->shorten($longurl),
                'validation' => \Config\Services::validation(), // For validation errors
                'gstRecord' => $gstRecord,
                'total_income' => $totalIncome,
                'is_gst_registered' => (int)($user['is_gst_registered'] ?? 0)
            ];
        } else if (($user['profile_upd'] == "1")&&($user['verified'] == '8')&&($user['status'] == 'active')){   // Profile Update & User Verifier

            $data = [
                'title' => 'My Profile',
                'user' => $user,
                'rankname' => $rank,
                'rank_value' => $rankValue,
                'ref' => $this->shorten($longurl),
                'validation' => \Config\Services::validation(), // For validation errors
                'gstRecord' => $gstRecord,
                'total_income' => $totalIncome,
                'is_gst_registered' => (int)($user['is_gst_registered'] ?? 0)
            ];
        } else if (($user['profile_upd'] == "1")&&($user['verified'] == '9')&&($user['status'] == 'active')){   // Profile Complete & Account A User

            $data = [
                'title' => 'My Profile',
                'user' => $user,
                'rankname' => $rank,
                'rank_value' => $rankValue,
                'ref' => $this->shorten($longurl),
                'validation' => \Config\Services::validation(), // For validation errors
                'gstRecord' => $gstRecord,
                'total_income' => $totalIncome,
                'is_gst_registered' => (int)($user['is_gst_registered'] ?? 0)
            ];
        } else if (($user['profile_upd'] == "1")&&($user['verified'] == '10')&&($user['status'] == 'active')){  // Profile Complete & Account B User

            $data = [
                'title' => 'My Profile',
                'user' => $user,
                'rankname' => $rank,
                'rank_value' => $rankValue,
                'ref' => $this->shorten($longurl),
                'validation' => \Config\Services::validation(), // For validation errors
                'gstRecord' => $gstRecord,
                'total_income' => $totalIncome,
                'is_gst_registered' => (int)($user['is_gst_registered'] ?? 0)
            ];
        }
        // var_dump($data);exit();

        // ── Payment & Withdrawal Ledger ───────────────────────────────────
        // Build a unified chronological ledger of:
        //   - all payments rows for this user (debits — money paid in)
        //   - all withdrawals rows for this user (credits — money paid out)
        // Each row carries a 'kind' field so the view can render badges
        // and pick the right column meanings.
        $data['ledger'] = $this->buildLedger($userId);

        // ── Custom Short URLs panel data ──────────────────────────────────
        // The view's "My Referral & Custom Short URLs" panel needs five
        // variables: $myLongUrl, $myShortCode (auto-generated), $myBrokerInvestor,
        // $myCustomShortUrls (user-created rows), and $shortUrlPrefixBroker /
        // shortUrlPrefixInvestor (the route prefixes /a/ and /b/).
        //
        // Only populated if the user has a ref_code AND the panel is gated
        // by !empty($ref) in the view, so eligibility matches index()'s own
        // referral-link logic.
        if (!empty($user['ref_code'])) {
            $longurlPanel = "register?ref=" . urlencode($user['ref_code']);
            $data['myLongUrl']        = $longurlPanel;
            $data['myBrokerInvestor'] = (string) ($user['broker_investor'] ?? 'NA');
            // Admin-controlled flag: when set, an Investor may also use the
            // Broker referral URL (see ProfileController::toggleBrokerUrl).
            $data['myBrokerUrlEnabled'] = (int) ($user['broker_url_enabled'] ?? 0) === 1;
            $data['shortUrlPrefixBroker']   = 'a';
            $data['shortUrlPrefixInvestor'] = 'b';

            // Auto-generated short code: the FIRST row matching this user's
            // long_url that wasn't user-customised. We define "non-custom" as
            // either custom_name IS NULL AND short_code is short (≤8 chars
            // matches the auto-generator's output length of 6) OR custom_name
            // equals short_code (the explicit flag).
            // The query picks the oldest row to keep the auto-generated
            // referral link stable for the user across logins.
            $autoRow = $this->shortUrlModel
                            ->where('long_url', $longurlPanel)
                            ->where('custom_name', null)
                            ->orderBy('created_at', 'ASC')
                            ->first();
            // Repair legacy/imported accounts as soon as their profile is
            // opened. This keeps generated referral buttons valid even before
            // the member logs out and back in.
            if (! $autoRow) {
                $autoRow = $this->shortUrlModel->findOrCreateForLongUrl($longurlPanel);
            }
            $data['myShortCode'] = $autoRow ? (is_object($autoRow) ? ($autoRow->short_code ?? '') : ($autoRow['short_code'] ?? '')) : '';

            // User-created custom short URLs for this user. A row qualifies
            // as a custom URL when EITHER:
            //   (a) `custom_name` is populated (the column meant for this), OR
            //   (b) `custom_name` is NULL but `short_code` doesn't match the
            //       auto-generator's 6-char pattern. (b) is a fallback for
            //       legacy rows where the insert silently dropped custom_name
            //       (e.g. when ShortUrlModel.$allowedFields didn't include
            //       'custom_name'). Either condition signals a user-created row.
            $data['myCustomShortUrls'] = $this->shortUrlModel
                ->where('long_url', $longurlPanel)
                ->groupStart()
                    ->where('custom_name IS NOT NULL', null, false)
                    ->orWhere('LENGTH(short_code) >', 8)
                    ->orWhere('short_code LIKE', '%-%')
                    ->orWhere('short_code LIKE', '%\_%')
                ->groupEnd()
                ->orderBy('created_at', 'DESC')
                ->findAll();
        } else {
            $data['myLongUrl']              = '';
            $data['myShortCode']            = '';
            $data['myBrokerInvestor']       = 'NA';
            $data['myBrokerUrlEnabled']     = false;
            $data['myCustomShortUrls']      = [];
            $data['shortUrlPrefixBroker']   = 'a';
            $data['shortUrlPrefixInvestor'] = 'b';
        }

        return view('profile/index', $data);
    }

    /**
     * Builds a standard double-entry (T-account) ledger for a user's account,
     * expressed in terms of Income and Withdrawal.
     *
     * Convention (the user's own earnings account, treated as an asset/wallet):
     *   DEBIT  (left  side) = Income earned  (increases the balance)
     *   CREDIT (right side) = Withdrawals    (decreases the balance)
     *   Closing balance = Total Income − Total Withdrawals (a debit balance =
     *   funds still available to the user).
     *
     * Each entry carries the four primary ledger columns:
     *   date / date_human, particulars, reference (folio), amount.
     *
     * @param  int $userId
     * @return array{debit: array, credit: array, debit_total: float, credit_total: float, balance: float}
     */
    private function buildLedger(int $userId): array
    {
        $db = \Config\Database::connect();

        // ── DEBIT side: Income earned by the user ───────────────────────────
        // Exclude 'duplicate' postings (never real income), mirroring the
        // admin income ledger. Chronological (oldest first) like a real ledger.
        $incomes = $db->table('incomes')
            ->where('id_user', $userId)
            ->where('status !=', 'duplicate')
            ->orderBy('created_at', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()->getResultArray();

        // Resolve source-user names + sale_ids referenced in income_details JSON
        // so the Particulars column can name where each income came from.
        $srcUserIds = [];
        $payIds     = [];
        foreach ($incomes as $inc) {
            if (!empty($inc['income_details'])) {
                $d = json_decode($inc['income_details'], true);
                if (is_array($d)) {
                    if (!empty($d['source_user_id'])) $srcUserIds[] = (int) $d['source_user_id'];
                    if (!empty($d['payment_id']))     $payIds[]     = (int) $d['payment_id'];
                }
            }
        }
        $srcUsers = [];
        if ($srcUserIds) {
            foreach ($db->table('users')->select('id, first_name, last_name')
                        ->whereIn('id', array_unique($srcUserIds))->get()->getResultArray() as $u) {
                $srcUsers[(int) $u['id']] = trim($u['first_name'] . ' ' . $u['last_name']);
            }
        }
        $saleMap = [];
        if ($payIds) {
            foreach ($db->table('payments')->select('id, sale_id')
                        ->whereIn('id', array_unique($payIds))->get()->getResultArray() as $p) {
                $saleMap[(int) $p['id']] = $p['sale_id'];
            }
        }

        $typeLabels = [
            'direct'   => 'Direct Income',
            'passup'   => 'Pass-up Income',
            'lifetime' => 'Lifetime Income',
            'reward'   => 'Reward Income',
        ];

        $debit      = [];
        $debitTotal = 0.0;
        foreach ($incomes as $inc) {
            $when = $inc['created_at'];
            $type = $typeLabels[$inc['income_type']] ?? (ucfirst((string) $inc['income_type']) . ' Income');

            $src = null; $sale = null;
            if (!empty($inc['income_details'])) {
                $d = json_decode($inc['income_details'], true);
                if (is_array($d)) {
                    $sid  = isset($d['source_user_id']) ? (int) $d['source_user_id'] : 0;
                    $pid  = isset($d['payment_id'])     ? (int) $d['payment_id']     : 0;
                    $src  = $sid ? ($srcUsers[$sid] ?? null) : null;
                    $sale = $pid ? ($saleMap[$pid]  ?? null) : null;
                }
            }
            // Ledger narration: debit-side entries read "To <account>".
            $particulars = 'To ' . $type;
            if ($src) $particulars .= ' — from ' . $src;

            $amt = (float) $inc['income_amount'];
            $debitTotal += $amt;
            $debit[] = [
                'date'        => $when,
                'date_human'  => $this->fmtDate($when),
                'particulars' => $particulars,
                'reference'   => $sale ?: ('INC-' . str_pad((string) $inc['id'], 5, '0', STR_PAD_LEFT)),
                'amount'      => $amt,
                'status'      => $inc['status'],
            ];
        }

        // ── CREDIT side: Withdrawals (money paid out to the user) ────────────
        // Rejected requests never posted to the account, so they're excluded.
        $withdrawals = $db->table('withdrawals')
            ->select('id, amount_requested, amount_released, adjusted_against_creditnote, payment_method, status, transaction_id, bankname, bankaccount, requested_at, serviced_at')
            ->where('user_id', $userId)
            ->where('status !=', 'rejected')
            ->orderBy('requested_at', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()->getResultArray();

        $credit      = [];
        $creditTotal = 0.0;
        foreach ($withdrawals as $w) {
            $statusRaw = $w['status'];
            // A completed payout can be settled partly (or wholly) against a
            // credit note — amount_released alone only covers the bank-transfer
            // portion. Using it by itself under-counted every CN-adjusted
            // withdrawal by exactly the adjusted amount, so a member's ledger
            // showed less withdrawn than actually left their balance (and the
            // closing balance looked correspondingly too high). The true
            // settled total is release + adjustment, matching how
            // WithdrawalController::completeWithdrawal() itself reconciles the
            // income records. Still-pending/processing requests keep showing
            // the full requested amount — those funds were already put on
            // hold against the account the moment the request was made.
            // ...and release + adjustment always equals amount_requested on a
            // clean row, while some completed rows carry a 0 or negative
            // amount_released. The income consumed is exactly amount_requested
            // either way (the request must match income records exactly).
            $amt = (float) $w['amount_requested'];

            $bank = trim((string) ($w['bankname'] ?? ''));
            $dest = $bank
                ? $bank . (!empty($w['bankaccount']) ? ' A/C ****' . substr((string) $w['bankaccount'], -4) : '')
                : (string) ($w['payment_method'] ?? '');
            // Credit-side entries read "By <account>".
            $particulars = 'By Withdrawal' . ($dest !== '' ? ' — ' . $dest : '');
            // A CN-adjusted withdrawal otherwise reads as one opaque number —
            // the member has no way to tell from the ledger alone how much of
            // it was a Credit Note adjustment vs an actual bank transfer.
            $cnAdj = (float) ($w['adjusted_against_creditnote'] ?? 0);
            if ($cnAdj > 0) {
                $particulars .= ' (₹' . number_format($cnAdj, 2) . ' via Credit Note'
                    . ($statusRaw === 'completed'
                        ? ' + ₹' . number_format((float) $w['amount_released'], 2) . ' transferred'
                        : ', ₹' . number_format(max(0, (float) $w['amount_requested'] - $cnAdj), 2) . ' transfer pending')
                    . ')';
            }

            $creditTotal += $amt;
            $credit[] = [
                'date'         => $w['requested_at'],
                'date_human'   => $this->fmtDate($w['requested_at']),
                'particulars'  => $particulars,
                'reference'    => $w['transaction_id'] ?: ('WDR-' . str_pad((string) $w['id'], 5, '0', STR_PAD_LEFT)),
                'amount'       => $amt,
                'status'       => $statusRaw,
                'status_label' => $this->labelForWithdrawalStatus($statusRaw),
            ];
        }

        // Income spent on the member's own dues ("Pay with Income", approved)
        // leaves the balance like a withdrawal but has no withdrawals row —
        // mirrors AccountLedgerService::build().
        foreach ((new \App\Models\IncomeAdjustmentModel())->approvedForUser($userId) as $ia) {
            $amt  = (float) $ia['amount'];
            $when = $ia['processed_at'] ?: $ia['requested_at'];
            $creditTotal += $amt;
            $credit[] = [
                'date'         => $when,
                'date_human'   => $this->fmtDate($when),
                'particulars'  => 'By Income Adjustment — applied to pending payment of ' . $ia['sale_id'],
                'reference'    => $ia['sale_id'] ?: ('IADJ-' . str_pad((string) $ia['id'], 5, '0', STR_PAD_LEFT)),
                'amount'       => $amt,
                'status'       => 'approved',
                'status_label' => 'Adjusted',
            ];
        }

        // Commission clawed back by a refund — only the unspent part (see
        // AccountLedgerService::build()).
        foreach (\Config\Database::connect()->table('incomes')
                    ->select('id, income_amount, amount_withdrawn, updated_at')
                    ->where('id_user', $userId)->where('status', 'returned')
                    ->get()->getResultArray() as $rt) {
            $amt = round((float) $rt['income_amount'] - (float) ($rt['amount_withdrawn'] ?? 0), 2);
            if ($amt <= 0.004) continue;
            $creditTotal += $amt;
            $credit[] = [
                'date'         => $rt['updated_at'],
                'date_human'   => $this->fmtDate($rt['updated_at']),
                'particulars'  => 'By Commission Reversal — recovered on a refund',
                'reference'    => 'INC-' . str_pad((string) $rt['id'], 5, '0', STR_PAD_LEFT),
                'amount'       => $amt,
                'status'       => 'reversed',
                'status_label' => 'Reversed',
            ];
        }
        usort($credit, static fn($a, $b) => strcmp((string) $a['date'], (string) $b['date']));

        // Purchase payments belong to this member across all projects. Keep
        // them separate from earnings: income adjustments are already credits.
        $purchases = (new \App\Models\PaymentModel())->findAllUserPayments($userId);
        usort($purchases, static function (array $a, array $b): int {
            return strcmp((string) ($a['payment_date'] ?: $a['created_at']),
                          (string) ($b['payment_date'] ?: $b['created_at']))
                ?: ((int) $a['id'] <=> (int) $b['id']);
        });
        foreach ($purchases as &$purchase) {
            $purchase['date_human'] = $this->fmtDate($purchase['payment_date'] ?: $purchase['created_at']);
            $purchase['status_label'] = $this->labelForPaymentStatus((string) $purchase['status']);
        }
        unset($purchase);

        return [
            'purchases'    => $purchases,
            'debit'        => $debit,
            'credit'       => $credit,
            'debit_total'  => $debitTotal,
            'credit_total' => $creditTotal,
            'balance'      => round($debitTotal - $creditTotal, 2) + 0.0,   // + 0.0 turns -0.0 into 0.0
        ];
    }

    /** Friendly date formatter for ledger rows */
    private function fmtDate($iso): string
    {
        if (!$iso) return '—';
        $t = strtotime($iso);
        if (!$t) return (string) $iso;
        return date('d M Y, h:i a', $t);
    }

    /** Capitalised label for payments.status */
    private function labelForPaymentStatus(string $s): string
    {
        $map = [
            'New'      => 'Submitted',
            'AVerified' => 'Details verified - awaiting bank confirmation',
            'Pending'  => 'Pending Verification',
            'Approved' => 'Approved',
            'Part'     => 'Partial — Balance Due',
            'Rejected' => 'Rejected',
        ];
        return $map[$s] ?? $s;
    }

    /** Capitalised label for withdrawals.status */
    private function labelForWithdrawalStatus(string $s): string
    {
        $map = [
            'pending'    => 'Requested',
            'processing' => 'Processing',
            'completed'  => 'Completed',
            'rejected'   => 'Rejected',
        ];
        return $map[$s] ?? ucfirst($s);
    }

    /**
     * Whether broker registration is currently free (fee setting is 0).
     * A missing / non-numeric setting is treated as NOT free (legacy default),
     * so this only returns true when an admin has explicitly set the fee to 0.
     */
    private function brokerRegistrationIsFree(): bool
    {
        try {
            $val = (new \App\Models\SettingModel())->getSetting('broker_registration_fee');
        } catch (\Throwable $e) {
            return false;
        }
        return is_numeric($val) && (int) $val === 0;
    }

    /**
     * Handles updating the logged-in user's profile.
     */
    public function update()
    {
        $userId = session()->get('user_id');
        $email  = session()->get('email');
        $user   = $this->userModel->find($userId);

        if (!$user) {
            session()->setFlashdata('error', 'Your user profile could not be found.');
            return redirect()->to('/logout');
        }

        // $rules = [
        //     'pancard' => 'min_length[10]|max_length[10]|is_unique[users.pancard]', 
        //     'aadhar' => 'min_length[12]|max_length[12]|is_unique[users.aadhar]', 
        // ];

        $rules = [
            'pancard' => "permit_empty|min_length[10]|max_length[10]|is_unique[users.pancard,id,{$userId}]",
            'aadhar'  => "permit_empty|min_length[12]|max_length[12]|is_unique[users.aadhar,id,{$userId}]",
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()))->with('errors', $this->validator->getErrors());
        }

        $fields = [
            'date_birth', 'aadhar', 'pancard', 'address',
            'city', 'state', 'pincode', 'broker_investor', 'is_gst_registered'
        ];

        $userData = [];
        foreach ($fields as $field) {
            $value = $this->request->getPost($field);
            if ($value !== null && $value !== '') {
                $userData[$field] = ($field === 'is_gst_registered')
                    ? (int)($value === '1')
                    : $value;
            }
        }

        // Free broker registration: when the broker registration fee is 0 a
        // Broker has nothing to pay, so completing the profile activates them
        // straight away (verified = 3) instead of parking them at "payment
        // pending" (verified = 2). Investors are unaffected — they pay for units.
        $isBroker  = strtolower((string) ($user['broker_investor'] ?? '')) === 'broker';
        $regIsFree = $isBroker && $this->brokerRegistrationIsFree();

        $userData['profile_upd'] = '1';
        unset($userData['broker_investor']);
        $newType = \App\Models\UserModel::profileTypeChange($user['broker_investor'] ?? null, $this->request->getPost('broker_investor'));
        if ($newType !== null) {
            $userData['broker_investor'] = $newType;
        }
        $newStatus = \App\Models\UserModel::statusAfterProfileSave((int) $user['verified'], $regIsFree);
        if ($newStatus !== null) {
            $userData['verified'] = (string) $newStatus;
        }
        

        try {
            $profileSaved = $this->userModel->update($userId, $userData);
        } catch (\Throwable $e) {
            $dup = $this->duplicateFieldMessage($e);
            if ($dup === null) { log_message('error', 'profile update failed: ' . $e->getMessage()); }
            return redirect()->back()->withInput()->with('error', $dup ?? 'Error updating profile. Try again later.');
        }

        if ($profileSaved) {
            $longurl = "register?ref=" . urlencode($user['ref_code']);
            $this->shorten($longurl);

            // A member who is active after this save (a free broker, or someone whose payment
            // was pending) gets their Broker / Investor code buttons straight away. Those read
            // the short URL from the session, which login sets — so without this they would
            // stay blank (or point to a bare /br route) until the next login.
            if ((string) ($userData['verified'] ?? $user['verified']) === '3') {
                try {
                    $shortRow = $this->shortUrlModel->findOrCreateForLongUrl($longurl);
                    if ($shortRow) {
                        session()->set('tinyurl', $shortRow->short_code);
                    }
                } catch (\Throwable $e) {
                    log_message('error', 'profile update: could not refresh short URL for user ' . $userId . ': ' . $e->getMessage());
                }
            }

            // ── Session `verified` sync after profile save ────────────────────
            // We must NOT clobber the user's post-payment status. Verified
            // states in this app:
            //   '0'  → profile incomplete
            //   '1'  → profile under admin review
            //   '2'  → profile approved, payment pending
            //   '3'  → fully verified (paid + approved)
            //   '5'  → profile rejected
            //   '11' → payment submitted, under verification (post-paid)
            // For users who have already paid (verified ∈ {3, 11}) we keep
            // their existing status — saving profile changes should NOT push
            // them back to a "Pay Now" state. For pre-payment users we set
            // verified='2' so the dashboard alert prompts them to pay.
            session()->set('profile_upd', '1');
            $statusNow = (string) ($userData['verified'] ?? $user['verified']);
            session()->set('verified', $statusNow);

            $this->session->setFlashdata('success', 'Your profile has been updated successfully.');
            $this->activityLogModel->logActivity('Updated own profile : ' . $email, 'profile', $userId);

            // ── Post-save redirect ────────────────────────────────────────────
            // - Pre-payment users → /properties/purchase (the "Make Payment" flow)
            // - Brokers / Investors who have already paid → back to /profile
            //   (they don't need to pay again; the original behaviour wrongly
            //   sent everyone to /properties/purchase regardless of status)
            // only an account that is ready to pay is sent on to the purchase page
            return redirect()->to($statusNow === '2' ? '/properties/purchase' : '/profile');
        } else {
            $this->session->setFlashdata('error', 'Error updating profile. Try again later.');
            $this->activityLogModel->logActivity('FAIL - Updated own profile : ' . $email, 'profile', $userId);
            return redirect()->to('/profile');
        }
    }

    /** A member's RERA agent registration number: needed to earn commission on plot sales (RERA section 9). */
    public function saveReraNumber()
    {
        $userId = (int) session()->get('user_id');
        $number = strtoupper(trim((string) $this->request->getPost('rera_agent_no')));
        if (! $this->request->is('post') || $userId < 1) {
            return redirect()->to('profile');
        }
        if ($number !== '' && ! preg_match('#^[A-Z0-9][A-Z0-9/\\. _-]{3,59}$#', $number)) {
            return redirect()->to('profile')->with('error', 'Enter the RERA agent number as printed on your certificate (letters, digits, / . - only).');
        }
        $this->userModel->update($userId, ['rera_agent_no' => $number]);
        $this->activityLogModel->logActivity('Saved RERA agent number : ' . ($number ?: '(removed)'), 'profile', $userId);

        return redirect()->to('profile')->with('success', $number === '' ? 'RERA agent number removed.' : 'RERA agent number saved.');
    }

    /**
     * Handles the URL shortening request.
     * Generates a short code and saves the URL.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function shorten(string $longUrl): \CodeIgniter\HTTP\RedirectResponse|string
    {
        $defaultShortURL = 'auth/register';

        // Check if the URL already exists to avoid duplicate short codes for the same long URL
        $existingUrl = $this->shortUrlModel->where('long_url', $longUrl)->first();

        if ($existingUrl) {
            // If it exists, return the existing short URL
            $shortUrl = site_url($existingUrl->short_code);
            return $shortUrl;
        }

        // Generate a unique short code
        $shortCode = $this->shortUrlModel->generateUniqueShortCode();

        $data = [
            'long_url'   => $longUrl,
            'short_code' => $shortCode,
            'hits'       => 0,
        ];

        // Save the URL and short code to the database
        if ($this->shortUrlModel->insert($data)) {
            $shortUrl = site_url($shortCode);
            return $shortUrl;
            
        } else {
            // Handle database insertion failure and return default url for the register page
            return $defaultShortURL;
            // return redirect()->back()->withInput()->with('error', 'Failed to shorten URL. Please try again.');
        }
    }

    /**
     * Redirects to the long URL based on the short code.
     * Also increments the hit counter.
     *
     * @param string $shortCode The short code to redirect from.
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function redirect(string $shortCode): \CodeIgniter\HTTP\RedirectResponse
    {
        $lastTwoChars = substr($shortCode, -2); // Extract the last two characters 
        $type = '';
        if ($lastTwoChars === "br") {
            $type = 'br';
        } else if ( $lastTwoChars === "in") {
            $type = 'in';
        }
        $scode = substr($shortCode, 0, -2);
        // Find the URL record by short code
        $urlRecord = $this->shortUrlModel->where('short_code', $scode)->first();

        if ($urlRecord) {
            // Increment the hit counter
            $this->shortUrlModel->update($urlRecord->id, ['hits' => $urlRecord->hits + 1]);

            // Redirect to the original long URL
            // site_url("register?ref=").urlencode($user['ref_code']);
            $url = site_url($urlRecord->long_url).$type;
            return redirect()->to($url);
        } else {
            // If short code not found, redirect to homepage or a 404 page
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
    }

    /**
     * Resolves the "typed" referral links — /a/<slug> (Broker) and
     * /b/<slug> (Investor) — routed here from Routes.php:
     *   $routes->get('a/(:segment)', 'ProfileController::redirectTyped/a/$1');
     *   $routes->get('b/(:segment)', 'ProfileController::redirectTyped/b/$1');
     *
     * The type is carried by the URL PREFIX (a → 'br', b → 'in'), so the slug
     * is looked up as-is (no suffix stripping, unlike redirect()). It then
     * redirects to the same target redirect() produces —
     * site_url('register?ref=XXXX') . 'br'|'in' — so the registration form's
     * sponsor field receives the right value and registerref() reads the type
     * from the last two chars exactly as with the /<slug>br style links.
     *
     * NOTE: this method was previously dropped during a controller refactor,
     * which 404'd every /a/* and /b/* link even though the slugs still existed.
     */
    public function redirectTyped(string $prefix, string $shortCode): \CodeIgniter\HTTP\RedirectResponse
    {
        $type = '';
        if ($prefix === 'a') {
            $type = 'br';
        } elseif ($prefix === 'b') {
            $type = 'in';
        } else {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $urlRecord = $this->shortUrlModel->where('short_code', $shortCode)->first();
        if (!$urlRecord) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Increment the hit counter.
        $this->shortUrlModel->update($urlRecord->id, ['hits' => $urlRecord->hits + 1]);

        $url = site_url($urlRecord->long_url) . $type;
        return redirect()->to($url);
    }

    /**
     * Moves an uploaded image into public/uploads and returns the path to
     * store, or null when there is nothing valid to move.
     *
     * The destination must be absolute. The previous code passed a relative
     * 'public/uploads/', which resolves against the working directory -- and
     * for a web request CodeIgniter chdir()s that to FCPATH, which IS public/.
     * So every upload landed in public/public/uploads/ and was recorded as
     * 'public/public/uploads/x.jpg', a path no URL could reach. The upload
     * reported success and the image never changed.
     */
    private function moveUploadedImage(?\CodeIgniter\HTTP\Files\UploadedFile $file, bool $private = false): ?string
    {
        if ($file === null || ! $file->isValid()) {
            return null;
        }

        if (! in_array(strtolower($file->getExtension()), \App\Services\KycService::DOC_EXTENSIONS, true)) {
            return null;
        }

        helper('upload');

        // Identity documents go outside the document root; they are served only
        // through SecureFileController, after an ownership check.
        if ($private) {
            return store_private_upload($file);
        }

        // A profile picture stays public: it is rendered across team and network
        // pages for every signed-in user. Root-relative, because the views put
        // it straight into src="" beside /assets/img/default-user.png -- and the
        // prefix is computed, not assumed, since FCPATH is the docroot locally
        // but sits below it on the live host.
        $newName = $file->getRandomName();
        $file->move(FCPATH . 'uploads', $newName);

        return stored_upload_path($newName);
    }

    /**
     * Shared by the four upload endpoints, which were four copies of the same
     * code differing only in these two names.
     */
    /** What each document is called when we talk to the member about it. */
    private const DOC_LABELS = [
        'picture'      => 'Profile photo',
        'aadharfimage' => 'Aadhaar front',
        'aadharbimage' => 'Aadhaar back',
        'panimage'     => 'PAN card',
    ];

    private function handleImageUpload(string $inputName, string $field)
    {
        $label = self::DOC_LABELS[$field] ?? 'Document';
        $back  = $field === 'picture' ? '/profile' : '/profile#kyc';

        $file      = $this->request->getFile($inputName);
        $hasUpload = $file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE;

        // Everything except the profile picture is an identity document.
        $private = $field !== 'picture';

        // Every outcome now says something. This used to redirect in silence
        // whatever happened -- a member who picked no file, or a .heic, or a
        // 20 MB scan, saw the page reload unchanged and had no way to tell
        // whether it had worked.
        if (! $hasUpload) {
            // only a real file is accepted: a typed path could point a record at someone else's document
            return redirect()->to($back)->with('error', 'Choose a file to upload first.');
        } else {
            if (! $file->isValid()) {
                return redirect()->to($back)->with('error',
                    $label . ' could not be uploaded: ' . $file->getErrorString());
            }

            $ext = strtolower((string) $file->getExtension());
            if (! in_array($ext, \App\Services\KycService::DOC_EXTENSIONS, true)) {
                return redirect()->to($back)->with('error',
                    $label . ' must be an image or a PDF. You chose a .' . ($ext ?: 'file') . '.');
            }

            // Photographs of documents, not archival scans. A phone camera will
            // sail past this without being told, so the message says what to do
            // rather than only refusing.
            if ($file->getSize() > \App\Services\KycService::DOC_MAX_BYTES) {
                return redirect()->to($back)->with('error', sprintf(
                    '%s must be %s or smaller — yours is %s. Reduce the image quality, or photograph the document rather than scanning it.',
                    $label,
                    \App\Services\KycService::docMaxLabel(),
                    number_format($file->getSize() / 1024, 0) . ' KB'
                ));
            }

            try {
                $stored = $this->moveUploadedImage($file, $private);
            } catch (\Throwable $e) {
                log_message('error', 'Document upload failed for user ' . $this->id . ': ' . $e->getMessage());

                return redirect()->to($back)->with('error',
                    $label . ' could not be saved. Please try again, or contact support if it keeps happening.');
            }

            if (empty($stored)) {
                return redirect()->to($back)->with('error', $label . ' could not be saved. Please try again.');
            }
        }

        if (! $this->userModel->update($this->id, [$field => $stored])) {
            return redirect()->to($back)->with('error', $label . ' was uploaded but could not be recorded.');
        }
        session()->set($field, $stored);

        return redirect()->to($back)->with('success', $label . ' uploaded.');
    }

    public function aadharfupload()
    {
        return $this->handleImageUpload('aadharffile', 'aadharfimage');
    }

    public function aadharbupload()
    {
        return $this->handleImageUpload('aadharbfile', 'aadharbimage');
    }

    public function panupload()
    {
        return $this->handleImageUpload('panfile', 'panimage');
    }

    public function picupload()
    {
        return $this->handleImageUpload('picfile', 'picture');
    }

    /**
     * Displays the form to Verify an existing user.
     * @param int $id User ID
     */
    public function verify(int $id)
    {
        $user = $this->userModel->find($id);
        // var_dump($user); exit();
        $data = ['title' => 'User Profile',
                'user' => $user,];
        if (!$user) {
            // This should ideally not happen if session is valid
            session()->setFlashdata('error', 'User profile could not be found.');
            return redirect()->to('/logout');
        }

        // Fetch GST record and total income for the view
        $gstRecord = $this->userGstModel->getByUser($id);

        $db = \Config\Database::connect();
        $totalIncomeRow = $db->table('incomes')
            ->selectSum('income_amount', 'total_income')
            ->where('id_user', $id)
            ->get()->getRowArray();
        $totalIncome = max(0, $totalIncomeRow['total_income'] ?? 0);

        //check if user account is verified, then only show the referral link & code
        if ($user['profile_upd'] == "1"){

            $longurl = "register?ref=".urlencode($user['ref_code']);
            $data = [
                'title' => 'User Profile',
                'user' => $user,
                'ref' => $this->shorten($longurl),
                'validation' => \Config\Services::validation(), // For validation errors
                'gstRecord' => $gstRecord,
                'total_income' => $totalIncome,
                'is_gst_registered' => (int)($user['is_gst_registered'] ?? 0)
            ];
        }
        
        return view('profile/verify', $data);
    }

    /**
     * Displays the form to View an existing user.
     * @param int $id User ID
     */
    public function viewuser(int $id)
    {
        // Administrators may review archived members from Deleted Users. The
        // account stays excluded from login and active lists by soft deletes.
        $user = $this->userModel->withDeleted()->find($id);
        // Order by rank_value (ascending % value) so the admin rank dropdowns list
        // ranks by seniority — the 'starter' rank (3%) sorts first, Crown (18%) last.
        $allRanks = $this->rankModel->orderBy('rank_value', 'ASC')->findAll();
        $data = ['title' => 'User Profile', 'user' => $user];

        if (!$user) {
            session()->setFlashdata('error', 'User profile could not be found.');
            return redirect()->to('/users/list-all');
        }
        if (!empty($user['deleted_at']) && strtolower((string) session()->get('role_name')) !== 'admin') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        // A member looking at someone in their team gets contact and rank only: no ID documents, bank or income.
        if (! \App\Filters\AccessFilter::isStaffSession() && $id !== (int) session()->get('user_id')) {
            return view('profile/team_member', [
                'member'   => $user,
                'rankName' => $this->rankModel->where('rank_id', $user['rank_id'])->first()->rank_name ?? '-',
            ]);
        }

        // Fetch GST record
        $gstRecord = $this->userGstModel->getByUser($id);

        $db = \Config\Database::connect();

        // Bank details belong beside the KYC controls on the Admin Actions tab.
        // They are intentionally fetched server-side for this specific member;
        // an administrator must never have to guess which account a KYC result
        // refers to when a member has added more than one account.
        $kycBankAccounts = $db->table('userbank')
            ->where('id_user', $id)
            ->orderBy('`default`', 'ASC') // 0 means default in this schema
            ->orderBy('id_bank', 'DESC')
            ->get()
            ->getResultArray();

        // ── Total income sum ──
        $totalIncomeRow = $db->table('incomes')
            ->selectSum('income_amount', 'total_income')
            ->where('id_user', $id)
            ->get()->getRowArray();
        $totalIncome = max(0, $totalIncomeRow['total_income'] ?? 0);

        // ── Ledger: all income rows for this user (exclude duplicates) ──
        $rawIncomes = $db->table('incomes')
            ->where('id_user', $id)
            ->where('status !=', 'duplicate')
            ->orderBy('created_at', 'DESC')
            ->get()->getResultArray();

        // ── Step 1: collect unique source_user_ids and payment_ids from JSON ──
        $sourceUserIds = [];
        $paymentIds    = [];
        foreach ($rawIncomes as $inc) {
            if (!empty($inc['income_details'])) {
                $d = json_decode($inc['income_details'], true);
                if (is_array($d)) {
                    if (!empty($d['source_user_id'])) $sourceUserIds[] = (int)$d['source_user_id'];
                    if (!empty($d['payment_id']))      $paymentIds[]    = (int)$d['payment_id'];
                }
            }
        }
        $sourceUserIds = array_unique($sourceUserIds);
        $paymentIds    = array_unique($paymentIds);

        // ── Step 2: batch-fetch user names ──
        $sourceUsers = [];
        if (!empty($sourceUserIds)) {
            $rows = $db->table('users')
                ->select('id, first_name, last_name')
                ->whereIn('id', $sourceUserIds)
                ->get()->getResultArray();
            foreach ($rows as $u) {
                $sourceUsers[(int)$u['id']] = trim($u['first_name'] . ' ' . $u['last_name']);
            }
        }

        // ── Step 3: batch-fetch sale_ids from payments ──
        $saleIds = [];
        if (!empty($paymentIds)) {
            $rows = $db->table('payments')
                ->select('id, sale_id')
                ->whereIn('id', $paymentIds)
                ->get()->getResultArray();
            foreach ($rows as $p) {
                $saleIds[(int)$p['id']] = $p['sale_id'];
            }
        }

        // ── Step 4: enrich each income row ──
        $ledgerIncomes = [];
        foreach ($rawIncomes as $inc) {
            $inc['_source_user_name'] = null;
            $inc['_sale_id']          = null;
            $inc['_rank_diff']        = null;

            if (!empty($inc['income_details'])) {
                $d = json_decode($inc['income_details'], true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($d)) {
                    $sid = isset($d['source_user_id']) ? (int)$d['source_user_id'] : null;
                    $pid = isset($d['payment_id'])     ? (int)$d['payment_id']     : null;

                    $inc['_source_user_name'] = $sid ? ($sourceUsers[$sid] ?? null) : null;
                    $inc['_sale_id']          = $pid ? ($saleIds[$pid]     ?? null) : null;

                    // Normalise rank differential — ensure it ends with %
                    if (isset($d['rank_differential'])) {
                        $rd = trim((string)$d['rank_differential']);
                        $inc['_rank_diff'] = (strpos($rd, '%') === false) ? $rd . '%' : $rd;
                    }
                } else {
                    // Plain text (e.g. lifetime income description) — no structured fields
                }
            }
            $ledgerIncomes[] = $inc;
        }

        // ── Ledger: all withdrawal rows for this user ──
        $ledgerWithdrawals = $db->table('withdrawals')
            ->where('user_id', $id)
            ->orderBy('requested_at', 'DESC')
            ->get()->getResultArray();

        // ── Ledger summary stats ──
        $totalWithdrawn = array_sum(array_column(
            array_filter($ledgerWithdrawals, fn($w) => in_array($w['status'], ['completed','processing'])),
            'amount_released'
        ));
        $totalPending = array_sum(array_column(
            array_filter($ledgerWithdrawals, fn($w) => $w['status'] === 'pending'),
            'amount_requested'
        ));

        $rank = $this->rankModel->where('rank_id', $user['rank_id'])->first();

        // Rank Management dropdown data must reach the view for EVERY user, not
        // just those with profile_upd == "1". The rich $data block below only
        // builds on that condition, so seeded / imported / admin-created users
        // (profile_upd = 0) would otherwise get an empty rank dropdown and a
        // "Current rank: —". Set these on the base $data now; the profile_upd
        // branch re-sets the same keys, so there is no conflict either way.
        $data['allranks']   = $allRanks;
        $data['rankname']   = $rank->rank_name  ?? '—';
        $data['rank_value'] = $rank->rank_value ?? null;

        if ($user['profile_upd'] == "1") {
            $longurl = "register?ref=" . urlencode($user['ref_code']);
            // Resolve (and create if absent) the generic short URL for this user.
            $refShort = $this->shorten($longurl);

            // Auto-generated short code for this user — the oldest non-custom
            // row matching their long_url (shorten() above guarantees one
            // exists). Used to build the prefixed Broker (/a/<code>) and
            // Investor (/b/<code>) referral URLs, mirroring the user's own
            // profile page so the admin sees the same links.
            $autoRow = $this->shortUrlModel
                            ->where('long_url', $longurl)
                            ->where('custom_name', null)
                            ->orderBy('created_at', 'ASC')
                            ->first();
            $autoShortCode = $autoRow ? (is_object($autoRow) ? ($autoRow->short_code ?? '') : ($autoRow['short_code'] ?? '')) : '';

            $data = [
                'title'              => 'User Profile',
                'user'               => $user,
                'rankname'           => $rank->rank_name ?? '—',
                'rank_value'         => $rank->rank_value ?? null,
                'allranks'           => $allRanks,
                'ref'                => $refShort,
                'validation'         => \Config\Services::validation(),
                'gstRecord'          => $gstRecord,
                'total_income'       => $totalIncome,
                'is_gst_registered'  => (int)($user['is_gst_registered'] ?? 0),
                // Broker / Investor referral URLs (see profile/index for the
                // canonical logic). Broker URL shows only for Broker users;
                // Investor URL shows for both Broker and Investor users.
                'myShortCode'            => $autoShortCode,
                'myBrokerInvestor'       => (string) ($user['broker_investor'] ?? 'NA'),
                'shortUrlPrefixBroker'   => 'a',
                'shortUrlPrefixInvestor' => 'b',
                // Ledger data
                'ledger_incomes'     => $ledgerIncomes,
                'ledger_withdrawals' => $ledgerWithdrawals,
                'ledger_withdrawn'   => $totalWithdrawn,
                'ledger_pending'     => $totalPending,
                // Credit-note issuance: how much of this user's pure withdrawal
                // balance is still available to issue as a credit note. Shown
                // next to the "allow credit note creation" toggle.
                'cn_available_balance' => (new \App\Services\WithdrawalBalanceService())
                                            ->availableForCreditNote((int) $user['id']),
            ];
        }

        // Account Ledger — same data and partial as the member's own profile.
        // Set AFTER the profile_upd branch, which rebuilds $data from scratch,
        // so every member's ledger reaches the admin view.
        $data['ledger'] = $this->buildLedger((int) $id);

        // ── Delayed payment schedules ─────────────────────────────────────
        // This user's still-outstanding purchases, plus any admin-granted
        // instalment schedule already attached to each, for the panel that lets
        // an admin grant a delayed payment schedule to clear a balance.
        $pendingPurchases  = (new \App\Models\PaymentModel())->getUserPendingPurchases((int) $id);
        $scheduleModel     = new \App\Models\PaymentScheduleModel();
        $paymentSchedules  = [];
        foreach ($pendingPurchases as $pp) {
            $paymentSchedules[$pp['sale_id']] = $scheduleModel->getForSale((int) $id, (string) $pp['sale_id']);
        }
        $data['pendingPurchases'] = $pendingPurchases;
        $data['paymentSchedules'] = $paymentSchedules;

        // Account type (Investor/Broker) may only be switched before any payment
        // exists — surface that flag so the admin UI shows the option only when
        // it is actually allowed.
        $data['userHasPayments'] = (int) \Config\Database::connect()
            ->table('payments')->where('id_user', $id)->countAllResults() > 0;

        // Keep these keys after the profile_upd branch above rebuilds $data.
        // The Admin Actions tab is available for every member type, including
        // imported users whose profile is not marked as updated.
        $data['kycBankAccounts'] = $kycBankAccounts;
        $data['kycBankDriver']   = (new \App\Services\KycService())->driverName();

        return view('profile/viewuser', $data);
    }

    /**
     * Grant (or re-grant) a delayed payment schedule so a user can clear an
     * outstanding balance on a purchase over several instalments. The admin
     * supplies the instalment count, frequency and start date; the system
     * generates equal instalments that sum exactly to the outstanding balance.
     */
    public function grantPaymentSchedule()
    {
        $response = service('response')->setContentType('application/json');
        $jsonOut = function (int $status, array $body) use ($response) {
            try {
                $security = service('security');
                $body['csrf_name'] = $security->getTokenName();
                $body['csrf_hash'] = $security->getHash();
            } catch (\Throwable $e) { /* skip */ }
            return $response->setStatusCode($status)->setJSON($body);
        };

        // Admin / back-office roles only.
        $sessionVerified = (string) (session()->get('verified') ?? '0');
        if (!in_array($sessionVerified, ['4', '8', '9', '10'], true)) {
            return $jsonOut(403, ['ok' => false, 'message' => 'You are not authorised to perform this action.']);
        }

        $targetId  = (int) $this->request->getPost('selectedId');
        $saleId    = trim((string) $this->request->getPost('sale_id'));
        $count     = (int) $this->request->getPost('instalments');
        $frequency = (string) $this->request->getPost('frequency');
        $startDate = trim((string) $this->request->getPost('start_date'));

        if ($targetId <= 0 || !$this->userModel->find($targetId)) {
            return $jsonOut(404, ['ok' => false, 'message' => 'User not found.']);
        }
        if ($saleId === '') {
            return $jsonOut(400, ['ok' => false, 'message' => 'No purchase (sale) was selected.']);
        }
        if ($count < 2 || $count > 60) {
            return $jsonOut(422, ['ok' => false, 'message' => 'Choose between 2 and 60 instalments.']);
        }
        if (!in_array($frequency, ['weekly', 'fortnightly', 'monthly'], true)) {
            return $jsonOut(422, ['ok' => false, 'message' => 'Choose a valid frequency.']);
        }
        $startTs = strtotime($startDate);
        if (!$startTs) {
            return $jsonOut(422, ['ok' => false, 'message' => 'Choose a valid start date.']);
        }

        // Resolve the live outstanding balance for this sale — the schedule must
        // sum to exactly what is still owed.
        $pending = (new \App\Models\PaymentModel())->getUserPendingPurchaseBySale($targetId, $saleId);
        if (empty($pending) || (float) ($pending['balance'] ?? 0) <= 0) {
            return $jsonOut(422, ['ok' => false, 'message' => 'That purchase has no outstanding balance to schedule.']);
        }
        $balance = (float) $pending['balance'];

        $rows = (new \App\Models\PaymentScheduleModel())->generate(
            $targetId, $saleId, $balance, $count, $frequency, date('Y-m-d', $startTs),
            (int) (session()->get('user_id') ?? 0),
            'Delayed payment granted by admin'
        );

        $this->activityLogModel->logActivity(
            'Delayed payment schedule granted for user #' . $targetId . ' on ' . $saleId
                . ' — ' . $count . ' ' . $frequency . ' instalments for ' . number_format($balance, 2),
            'profile',
            $targetId
        );

        return $jsonOut(200, [
            'ok'        => true,
            'sale_id'   => $saleId,
            'balance'   => $balance,
            'schedule'  => $rows,
            'message'   => 'Delayed payment schedule granted — the user can now clear this balance in ' . $count . ' instalments.',
        ]);
    }

    /** Remove a delayed payment schedule from a purchase. */
    public function revokePaymentSchedule()
    {
        $response = service('response')->setContentType('application/json');
        $jsonOut = function (int $status, array $body) use ($response) {
            try {
                $security = service('security');
                $body['csrf_name'] = $security->getTokenName();
                $body['csrf_hash'] = $security->getHash();
            } catch (\Throwable $e) { /* skip */ }
            return $response->setStatusCode($status)->setJSON($body);
        };

        $sessionVerified = (string) (session()->get('verified') ?? '0');
        if (!in_array($sessionVerified, ['4', '8', '9', '10'], true)) {
            return $jsonOut(403, ['ok' => false, 'message' => 'You are not authorised to perform this action.']);
        }

        $targetId = (int) $this->request->getPost('selectedId');
        $saleId   = trim((string) $this->request->getPost('sale_id'));
        if ($targetId <= 0 || $saleId === '') {
            return $jsonOut(400, ['ok' => false, 'message' => 'Invalid request.']);
        }

        (new \App\Models\PaymentScheduleModel())->clearForSale($targetId, $saleId);
        $this->activityLogModel->logActivity(
            'Delayed payment schedule revoked for user #' . $targetId . ' on ' . $saleId,
            'profile',
            $targetId
        );

        return $jsonOut(200, ['ok' => true, 'message' => 'Delayed payment schedule removed.']);
    }

    /**
     * Admin-only AJAX endpoint to grant or revoke an Investor's access to the
     * Broker referral URL. Brokers always have both URLs; this flag only
     * affects Investor users. When enabled, the Broker URL becomes visible on
     * both this admin view and the investor's own profile page.
     *
     * Accepts POST: selectedId (target user id), enabled (1|0).
     * Responds with JSON: { ok: bool, message: string, enabled?: int, csrf_* }.
     *
     * @return \CodeIgniter\HTTP\ResponseInterface
     */
    public function toggleBrokerUrl()
    {
        $response = service('response')->setContentType('application/json');

        // Always echo back the (possibly regenerated) CSRF token so the next
        // toggle from the same page still succeeds.
        $jsonOut = function (int $status, array $body) use ($response) {
            try {
                $security = service('security');
                $body['csrf_name'] = $security->getTokenName();
                $body['csrf_hash'] = $security->getHash();
            } catch (\Throwable $e) {
                // Security service unavailable — skip silently.
            }
            return $response->setStatusCode($status)->setJSON($body);
        };

        // Defence in depth: the route filter already gates profile:edit, but
        // this action grants a capability, so confirm the caller is an admin
        // role (Admin / Accounts / Verifier / Accounts B) server-side too.
        $sessionVerified = (string) (session()->get('verified') ?? '0');
        if (!in_array($sessionVerified, ['4', '8', '9', '10'], true)) {
            return $jsonOut(403, ['ok' => false, 'message' => 'You are not authorised to perform this action.']);
        }

        $targetId = (int) $this->request->getPost('selectedId');
        $enabled  = (int) $this->request->getPost('enabled') === 1 ? 1 : 0;
        if ($targetId <= 0) {
            return $jsonOut(400, ['ok' => false, 'message' => 'Invalid user.']);
        }

        $target = $this->userModel->find($targetId);
        if (!$target) {
            return $jsonOut(404, ['ok' => false, 'message' => 'User not found.']);
        }

        // This toggle only makes sense for Investor users — Brokers already
        // see both URLs unconditionally.
        if (strtolower((string) ($target['broker_investor'] ?? '')) !== 'investor') {
            return $jsonOut(422, ['ok' => false, 'message' => 'The Broker URL toggle applies only to Investor users.']);
        }

        if (!$this->userModel->update($targetId, ['broker_url_enabled' => $enabled])) {
            return $jsonOut(500, ['ok' => false, 'message' => 'Could not save the change. Please try again.']);
        }

        $this->activityLogModel->logActivity(
            'Broker URL ' . ($enabled ? 'enabled' : 'disabled') . ' for Investor #' . $targetId,
            'profile',
            $targetId
        );

        return $jsonOut(200, [
            'ok'      => true,
            'enabled' => $enabled,
            'message' => $enabled
                ? 'Broker referral URL is now visible to this investor.'
                : 'Broker referral URL is now hidden from this investor.',
        ]);
    }

    /**
     * Admin-only AJAX endpoint to grant or revoke a VERIFIED user's permission
     * to issue credit notes (coupons) to their own team members. When enabled,
     * the user sees a "Create Credit Note" item in their sidebar and can issue
     * single notes capped at their pure withdrawal balance.
     *
     * Accepts POST: selectedId (target user id), enabled (1|0).
     * Responds with JSON: { ok: bool, message: string, enabled?: int, csrf_* }.
     *
     * @return \CodeIgniter\HTTP\ResponseInterface
     */
    public function toggleCreditNotePermission()
    {
        $response = service('response')->setContentType('application/json');

        // Always echo back the (possibly regenerated) CSRF token so the next
        // toggle from the same page still succeeds.
        $jsonOut = function (int $status, array $body) use ($response) {
            try {
                $security = service('security');
                $body['csrf_name'] = $security->getTokenName();
                $body['csrf_hash'] = $security->getHash();
            } catch (\Throwable $e) {
                // Security service unavailable — skip silently.
            }
            return $response->setStatusCode($status)->setJSON($body);
        };

        // Defence in depth: the route filter already gates profile:edit, but
        // this action grants a capability, so confirm the caller is an admin
        // role (Admin / Accounts / Verifier / Accounts B) server-side too.
        $sessionVerified = (string) (session()->get('verified') ?? '0');
        if (!in_array($sessionVerified, ['4', '8', '9', '10'], true)) {
            return $jsonOut(403, ['ok' => false, 'message' => 'You are not authorised to perform this action.']);
        }

        $targetId = (int) $this->request->getPost('selectedId');
        $enabled  = (int) $this->request->getPost('enabled') === 1 ? 1 : 0;
        if ($targetId <= 0) {
            return $jsonOut(400, ['ok' => false, 'message' => 'Invalid user.']);
        }

        $target = $this->userModel->find($targetId);
        if (!$target) {
            return $jsonOut(404, ['ok' => false, 'message' => 'User not found.']);
        }

        // Only verified members may be granted this capability. Verified states
        // mirror $isVerified in the view (3,4,6,7,8,9,10,11).
        if (!in_array((string) ($target['verified'] ?? '0'), ['3', '4', '6', '7', '8', '9', '10', '11'], true)) {
            return $jsonOut(422, ['ok' => false, 'message' => 'Only a verified user can be allowed to create credit notes.']);
        }

        if (!$this->userModel->update($targetId, ['can_create_creditnote' => $enabled])) {
            return $jsonOut(500, ['ok' => false, 'message' => 'Could not save the change. Please try again.']);
        }

        $this->activityLogModel->logActivity(
            'Credit note creation ' . ($enabled ? 'enabled' : 'disabled') . ' for user #' . $targetId,
            'profile',
            $targetId
        );

        return $jsonOut(200, [
            'ok'      => true,
            'enabled' => $enabled,
            'message' => $enabled
                ? 'This user can now issue credit notes to their team members.'
                : 'Credit note creation has been disabled for this user.',
        ]);
    }

    /**
     * Admin toggle: allow / disallow this user to upgrade the RANK of members
     * in their own downline. When ON, the user gets a "Rank Upgrades" page where
     * they can promote any downline member UPWARD, capped at one rank below
     * their own rank. Authorization is re-enforced in BrokerRankController.
     * Mirrors toggleCreditNotePermission().
     */
    public function toggleRankUpgradePermission()
    {
        $response = service('response')->setContentType('application/json');

        $jsonOut = function (int $status, array $body) use ($response) {
            try {
                $security = service('security');
                $body['csrf_name'] = $security->getTokenName();
                $body['csrf_hash'] = $security->getHash();
            } catch (\Throwable $e) {
                // Security service unavailable — skip silently.
            }
            return $response->setStatusCode($status)->setJSON($body);
        };

        // Defence in depth: the route filter gates profile:edit, but this grants
        // a capability, so confirm an admin role (Admin/Accounts/Verifier/AccB).
        $sessionVerified = (string) (session()->get('verified') ?? '0');
        if (!in_array($sessionVerified, ['4', '8', '9', '10'], true)) {
            return $jsonOut(403, ['ok' => false, 'message' => 'You are not authorised to perform this action.']);
        }

        $targetId = (int) $this->request->getPost('selectedId');
        $enabled  = (int) $this->request->getPost('enabled') === 1 ? 1 : 0;
        if ($targetId <= 0) {
            return $jsonOut(400, ['ok' => false, 'message' => 'Invalid user.']);
        }

        $target = $this->userModel->find($targetId);
        if (!$target) {
            return $jsonOut(404, ['ok' => false, 'message' => 'User not found.']);
        }

        // Only verified members may be granted this capability.
        if (!in_array((string) ($target['verified'] ?? '0'), ['3', '4', '6', '7', '8', '9', '10', '11'], true)) {
            return $jsonOut(422, ['ok' => false, 'message' => 'Only a verified user can be granted rank-upgrade rights.']);
        }

        if (!$this->userModel->update($targetId, ['can_upgrade_rank' => $enabled])) {
            return $jsonOut(500, ['ok' => false, 'message' => 'Could not save the change. Please try again.']);
        }

        $this->activityLogModel->logActivity(
            'Rank-upgrade capability ' . ($enabled ? 'enabled' : 'disabled') . ' for user #' . $targetId,
            'profile',
            $targetId
        );

        return $jsonOut(200, [
            'ok'      => true,
            'enabled' => $enabled,
            'message' => $enabled
                ? 'This user can now upgrade the rank of their downline members.'
                : 'Rank-upgrade capability has been disabled for this user.',
        ]);
    }

    /**
     * Admin toggle for the sub-broker model: on a BROKER, the power to promote his
     * direct investors (can_promote_sub_broker, off by default); on an INVESTOR,
     * whether he is a sub-broker (is_sub_broker; the only way to undo a promotion).
     */
    public function toggleSubBroker()
    {
        $out = function (int $status, array $body) {
            $security = service('security');
            $body['csrf_name'] = $security->getTokenName();
            $body['csrf_hash'] = $security->getHash();
            return service('response')->setStatusCode($status)->setJSON($body);
        };

        // Defence in depth: the route filter gates profile:edit; confirm an admin role too.
        if (!in_array((string) (session()->get('verified') ?? '0'), ['4', '8', '9', '10'], true)) {
            return $out(403, ['ok' => false, 'message' => 'You are not authorised to perform this action.']);
        }

        $targetId = (int) $this->request->getPost('selectedId');
        $field    = (string) $this->request->getPost('field');
        $enabled  = (int) $this->request->getPost('enabled') === 1 ? 1 : 0;
        $target   = $targetId > 0 ? $this->userModel->find($targetId) : null;
        if (!$target) {
            return $out(404, ['ok' => false, 'message' => 'User not found.']);
        }
        $expected = ['Broker' => 'can_promote_sub_broker', 'Investor' => 'is_sub_broker'][$target['broker_investor'] ?? ''] ?? null;
        if ($expected === null || $field !== $expected) {
            return $out(422, ['ok' => false, 'message' => 'This setting does not apply to this user.']);
        }
        // A sub-broker who already has members below him stays a sub-broker: his team would be left
        // under a plain investor, who cannot have one.
        if ($field === 'is_sub_broker' && $enabled === 0 && (int) ($target['is_sub_broker'] ?? 0) === 1
            && $this->userModel->where('sponsor_id', $target['ref_code'])->countAllResults() > 0) {
            return $out(422, ['ok' => false, 'message' => 'This sub-broker has members below him, so he cannot be made an investor again.']);
        }

        // Making someone a sub-broker starts his rank; every other change is just the flag.
        $promoting = $field === 'is_sub_broker' && $enabled === 1 && (int) ($target['is_sub_broker'] ?? 0) !== 1;
        if (!($promoting ? $this->userModel->startSubBroker($target) : $this->userModel->update($targetId, [$field => $enabled]))) {
            return $out(500, ['ok' => false, 'message' => 'Could not save the change. Please try again.']);
        }
        $this->activityLogModel->logActivity(
            $field . ' ' . ($enabled ? 'enabled' : 'disabled') . ' for user #' . $targetId,
            'profile',
            $targetId
        );

        $messages = [
            'can_promote_sub_broker' => ['This broker can no longer make sub-brokers.', 'This broker can now make his investors sub-brokers.'],
            'is_sub_broker'          => ['This user is a plain investor again.', 'This user is now a sub-broker.'],
        ];
        return $out(200, ['ok' => true, 'enabled' => $enabled, 'message' => $messages[$field][$enabled]]);
    }

    /**
     * Admin toggle: allow / disallow this user to settle a pending purchase
     * from their own income ("Pay with Income"). Re-enforced server-side in
     * PaymentController::incomeAdjustAvailable / incomeAdjustRequest.
     */
    public function togglePayWithIncomePermission()
    {
        $response = service('response')->setContentType('application/json');

        $jsonOut = function (int $status, array $body) use ($response) {
            try {
                $security = service('security');
                $body['csrf_name'] = $security->getTokenName();
                $body['csrf_hash'] = $security->getHash();
            } catch (\Throwable $e) {
                // Security service unavailable — skip silently.
            }
            return $response->setStatusCode($status)->setJSON($body);
        };

        // Defence in depth: the route filter gates profile:edit, but this grants
        // a capability, so confirm an admin role (Admin/Accounts/Verifier/AccB).
        $sessionVerified = (string) (session()->get('verified') ?? '0');
        if (!in_array($sessionVerified, ['4', '8', '9', '10'], true)) {
            return $jsonOut(403, ['ok' => false, 'message' => 'You are not authorised to perform this action.']);
        }

        $targetId = (int) $this->request->getPost('selectedId');
        $enabled  = (int) $this->request->getPost('enabled') === 1 ? 1 : 0;
        if ($targetId <= 0) {
            return $jsonOut(400, ['ok' => false, 'message' => 'Invalid user.']);
        }

        $target = $this->userModel->find($targetId);
        if (!$target) {
            return $jsonOut(404, ['ok' => false, 'message' => 'User not found.']);
        }

        // Only verified members may be granted this capability.
        if (!in_array((string) ($target['verified'] ?? '0'), ['3', '4', '6', '7', '8', '9', '10', '11'], true)) {
            return $jsonOut(422, ['ok' => false, 'message' => 'Only a verified user can be granted pay-with-income rights.']);
        }

        if (!$this->userModel->update($targetId, ['can_pay_with_income' => $enabled])) {
            return $jsonOut(500, ['ok' => false, 'message' => 'Could not save the change. Please try again.']);
        }

        $this->activityLogModel->logActivity(
            'Pay-with-income capability ' . ($enabled ? 'enabled' : 'disabled') . ' for user #' . $targetId,
            'profile',
            $targetId
        );

        return $jsonOut(200, [
            'ok'      => true,
            'enabled' => $enabled,
            'message' => $enabled
                ? 'This user can now pay pending purchases with their income.'
                : 'Pay with Income has been disabled for this user.',
        ]);
    }

    /**
     * Admin toggle: allow / disallow this user to request refunds from their
     * own Purchase History page. When ON, a "Request Refund" action button is
     * shown to the user on properties/purchasehistory.
     *
     * Route (POST AJAX): profile/toggleRefundRequest
     */
    /**
     * POST profile/toggleOnlineKyc
     *
     * Switches a member between Online KYC and documents for the purpose of
     * the refund gate.
     *
     * Online KYC clears most members, but not all -- a name that does not
     * match the Aadhaar record, an Aadhaar with no linked mobile, a PAN the API
     * will not resolve. Those members could never request a refund, with
     * nothing they could do about it. Turning this off lets an admin accept
     * the three scanned documents plus a bank account instead.
     *
     * It does NOT lower the bar: the same four things are still required, just
     * evidenced differently and checked by a person rather than an API.
     */
    public function toggleOnlineKyc()
    {
        $response = service('response')->setContentType('application/json');
        $jsonOut  = fn (int $status, array $body) => $response->setStatusCode($status)->setJSON($body);

        if (strtolower((string) session()->get('role_name')) !== 'admin') {
            return $jsonOut(403, ['ok' => false, 'message' => 'You are not authorised to perform this action.']);
        }

        $targetId = (int) $this->request->getPost('selectedId');
        $enabled  = (int) $this->request->getPost('enabled') === 1 ? 1 : 0;

        if ($targetId <= 0) {
            return $jsonOut(400, ['ok' => false, 'message' => 'Invalid user.']);
        }

        $target = $this->userModel->find($targetId);
        if (! $target) {
            return $jsonOut(404, ['ok' => false, 'message' => 'User not found.']);
        }

        if (! $this->userModel->update($targetId, ['online_kyc_enabled' => $enabled])) {
            return $jsonOut(500, ['ok' => false, 'message' => 'Could not save the change. Please try again.']);
        }

        $this->activityLogModel->logActivity(
            'Online KYC ' . ($enabled ? 'enabled' : 'disabled — documents accepted instead')
                . ' for user #' . $targetId,
            'profile',
            $targetId
        );

        // Say what is now outstanding under whichever route is in force, so the
        // admin is not left to work it out and the member is not sent to a
        // screen that cannot help them.
        $fresh   = $this->userModel->find($targetId);
        $pending = \App\Services\KycService::pendingChecks($fresh);

        return $jsonOut(200, [
            'ok'      => true,
            'enabled' => $enabled,
            'pending' => $pending,
            'message' => $enabled
                ? 'Online KYC is required for this member.'
                : ('Documents accepted instead of Online KYC.'
                   . ($pending ? ' Still outstanding: ' . implode(', ', $pending) . '.' : ' Nothing outstanding.')),
        ]);
    }

    /**
     * Admin: set (or clear) this member's refund admin charge per unit.
     * Blank = use the project / company figure. Stored in settings under
     * RefundService::memberChargeKey(), so no schema change is needed.
     */
    public function saveRefundAdminCharge()
    {
        $response = service('response')->setContentType('application/json');
        $out = function (int $status, array $body) use ($response) {
            try {
                $security = service('security');
                $body['csrf_name'] = $security->getTokenName();
                $body['csrf_hash'] = $security->getHash();
            } catch (\Throwable $e) {}
            return $response->setStatusCode($status)->setJSON($body);
        };
        if (!in_array((string) (session()->get('verified') ?? '0'), ['4', '8', '9', '10'], true)) {
            return $out(403, ['ok' => false, 'message' => 'You are not authorised to perform this action.']);
        }
        $targetId = (int) $this->request->getPost('selectedId');
        if ($targetId <= 0 || !$this->userModel->find($targetId)) {
            return $out(404, ['ok' => false, 'message' => 'User not found.']);
        }
        $raw = trim((string) $this->request->getPost('amount'));
        $db  = \Config\Database::connect();
        $key = \App\Services\RefundService::memberChargeKey($targetId);

        if ($raw === '') {
            $db->table('settings')->where('key', $key)->delete();
            $effective = (new \App\Services\RefundService())->adminChargePerUnit($targetId, 0);
            $this->activityLogModel->logActivity('Refund admin charge reset to default for user #' . $targetId, 'profile', $targetId);
            return $out(200, ['ok' => true, 'message' => 'Using the standard charge of ₹' . number_format($effective, 2) . ' per unit.']);
        }
        if (!is_numeric($raw) || (float) $raw < 0 || (float) $raw > 10000000) {
            return $out(422, ['ok' => false, 'message' => 'Enter a valid amount (0 or more), or leave it blank for the standard charge.']);
        }
        $amount = round((float) $raw, 2);
        if ($db->table('settings')->where('key', $key)->countAllResults() > 0) {
            $db->table('settings')->where('key', $key)->update(['value' => (string) $amount]);
        } else {
            $db->table('settings')->insert(['key' => $key, 'value' => (string) $amount]);
        }
        $this->activityLogModel->logActivity('Refund admin charge set to ' . $amount . ' per unit for user #' . $targetId, 'profile', $targetId);
        return $out(200, ['ok' => true, 'message' => 'Saved: ₹' . number_format($amount, 2) . ' per unit will be deducted on this member\'s refunds.']);
    }

    public function toggleRefundRequest()
    {
        $response = service('response')->setContentType('application/json');

        $jsonOut = function (int $status, array $body) use ($response) {
            try {
                $security = service('security');
                $body['csrf_name'] = $security->getTokenName();
                $body['csrf_hash'] = $security->getHash();
            } catch (\Throwable $e) {
                // Security service unavailable — skip silently.
            }
            return $response->setStatusCode($status)->setJSON($body);
        };

        // Admin roles only (Admin / Accounts / Verifier / Accounts B).
        $sessionVerified = (string) (session()->get('verified') ?? '0');
        if (!in_array($sessionVerified, ['4', '8', '9', '10'], true)) {
            return $jsonOut(403, ['ok' => false, 'message' => 'You are not authorised to perform this action.']);
        }

        $targetId = (int) $this->request->getPost('selectedId');
        $enabled  = (int) $this->request->getPost('enabled') === 1 ? 1 : 0;
        if ($targetId <= 0) {
            return $jsonOut(400, ['ok' => false, 'message' => 'Invalid user.']);
        }

        $target = $this->userModel->find($targetId);
        if (!$target) {
            return $jsonOut(404, ['ok' => false, 'message' => 'User not found.']);
        }

        // Only verified members can be allowed to request refunds.
        if (!in_array((string) ($target['verified'] ?? '0'), ['3', '4', '6', '7', '8', '9', '10', '11'], true)) {
            return $jsonOut(422, ['ok' => false, 'message' => 'Only a verified user can be allowed to request refunds.']);
        }

        if (!$this->userModel->update($targetId, ['refund_request_enabled' => $enabled])) {
            return $jsonOut(500, ['ok' => false, 'message' => 'Could not save the change. Please try again.']);
        }

        $this->activityLogModel->logActivity(
            'Refund request ' . ($enabled ? 'enabled' : 'disabled') . ' for user #' . $targetId,
            'profile',
            $targetId
        );

        // ── Tell the member, and tell them what is still outstanding ────────
        // Enabling refunds used to be silent. The member found out only by
        // trying, and if their KYC was incomplete they hit a refusal at that
        // point — a wasted trip, and one that reads as a fault rather than a
        // prerequisite. Since a refund pays out to a verified bank account,
        // there is almost always something left to do, so the moment the
        // capability is granted is exactly when to say so.
        //
        // Only on ENABLE. Disabling needs no action from them, and a
        // notification about something being taken away invites a support call
        // that the admin who did it is better placed to make.
        $notified = ['inapp' => false, 'email' => false];

        if ($enabled === 1) {
            $pending  = \App\Services\KycService::pendingChecks($target);
            $name     = trim(($target['first_name'] ?? '') . ' ' . ($target['last_name'] ?? '')) ?: 'there';

            $body = $pending === []
                ? 'Refund requests are now enabled on your account. You can raise one from '
                  . 'Purchase History against any completed purchase.'
                : 'Refund requests are now enabled on your account. Before you can raise one, '
                  . 'complete your KYC — still outstanding: ' . implode(', ', $pending) . '. '
                  . \App\Services\KycService::howToComplete($target, $pending)
                  . ' A refund is paid to a bank account you have on file, which is why the '
                  . 'checks come first.';

            // In-app first: it survives a bounced mailbox, and the member sees
            // it next time they log in whether or not the email arrives.
            try {
                (new \App\Models\NotificationModel())->notifyOnce($targetId, [
                    'title'      => 'Refund requests enabled'
                                    . ($pending === [] ? '' : ' — KYC still needed'),
                    'body'       => $body,
                    'kind'       => 'refund_enabled',
                    'severity'   => $pending === [] ? 'success' : 'warning',
                    'link'       => $pending === [] ? '/properties/purchasehistory' : '/profile',
                    'created_by' => (int) session()->get('user_id'),
                    // Dedup key includes the DATE. Keyed on the user alone it
                    // would fire once ever, so a genuine re-enable months after
                    // a disable would be silently swallowed — notifyOnce treats
                    // an existing (user_id, dedup_key) as a permanent no-op.
                    // Per-day still absorbs an accidental double-toggle.
                ], 'refund-enabled-' . $targetId . '-' . date('Y-m-d'));
                $notified['inapp'] = true;
            } catch (\Throwable $e) {
                log_message('error', '[toggleRefundRequest] in-app notify failed for user '
                    . $targetId . ': ' . $e->getMessage());
            }

            // Email second, and never fatal: the permission has already been
            // granted and saved. A mailer problem must not undo that or report
            // the whole action as failed.
            $email = trim((string) ($target['email'] ?? ''));
            if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                try {
                    $notified['email'] = (new \App\Services\EmailService())->sendNotificationEmail(
                        $email,
                        $name,
                        'Refund requests enabled on your account',
                        $body,
                        $pending === [] ? 'success' : 'warning',
                        base_url($pending === [] ? 'properties/purchasehistory' : 'profile')
                    );
                } catch (\Throwable $e) {
                    log_message('error', '[toggleRefundRequest] email failed for user '
                        . $targetId . ': ' . $e->getMessage());
                }
            }
        }

        // Say what the member was actually told, so the admin knows whether to
        // follow up by hand rather than assuming a message went out.
        $message = 'Refund requests have been disabled for this user.';
        if ($enabled === 1) {
            $pending = \App\Services\KycService::pendingChecks($target);
            $message = 'This user can now request refunds from their Purchase History.';
            if ($pending !== []) {
                $message .= ' Their KYC is incomplete (' . implode(', ', $pending)
                          . '), so a refund will be refused until that is done.';
            }
            $message .= $notified['email']
                ? ' They have been notified in-app and by email.'
                : ' They have been notified in-app'
                  . ($notified['inapp'] ? '' : ' (failed)')
                  . ', but the email could not be sent.';
        }

        return $jsonOut(200, [
            'ok'       => true,
            'enabled'  => $enabled,
            'pending_kyc' => $enabled === 1 ? \App\Services\KycService::pendingChecks($target) : [],
            'notified' => $notified,
            'message'  => $message,
        ]);
    }

    /**
     * Handles User profile Verification by Admin
     */
    public function userVerified()
    {

        $userId = (int) $this->request->getPost('selectedId');
        $user = $userId > 0 ? $this->userModel->find($userId) : null;   // find() with no id returns every row

        if (!$user) {
            session()->setFlashdata('error', 'Your user profile could not be found.');
            return redirect()->to('/logout');
        }

        
        // $id = $this->request->getPost('id');

        $userData = [
            'verified' => "2",
        ];
        // printf($userId); exit();

        $this->userModel->update($userId, $userData);
        //Get Admin's Id to put in rank_upgrade table
        $admin = $this->userModel->where('role_id', '1')->first();
        $rank = $this->rankModel->where('rank_name', 'User')->first();

            session()->set('profile_upd', '1');
            session()->set('verified', '2');
        //Add Record to rank_upgrade table for new user. Set the rank to User and Value to 5%, Put NEW User in Comments and upgraded_by 1 (Admin)
        $data = [
            'user_id' => $userId,
            'previous_rank_id' => $rank->rank_id,
            'new_rank_id' => $rank->rank_id,
            'rewards' => 'NIL',
            'reward_pic' => 'public/uploads/dummy-image-gray.png',
            'upgraded_by' => $admin['id'],
            'upgraded_mode' => 'Manual',
            'comments' => 'NEW USER',
        ];
        // var_dump($data); exit();
        $this->rankUpgradeModel->save($data);

        //         $lastQuery = $this->rankModel->db->getLastQuery();
        // // You can cast it to string to get the SQL
        // echo (string) $lastQuery;
        // exit();

        $this->session->setFlashdata('success', 'The profile has been Verified successfully.');
        $this->activityLogModel->logActivity('Profile Verified by Admin', 'profile', $userId);
        $data = [
            'result' => '1'];
        return redirect()->to('/users/list');       //  Return to Unverified User List
        // return json_encode($data);
    }

    /**
     * Handles User profile Verification by Admin
     */
    public function userRejected()
    {
        // $userId = session()->get('user_id');
        $userId = (int) $this->request->getPost('selectedId');
        $user = $userId > 0 ? $this->userModel->find($userId) : null;   // find() with no id returns every row

        if (!$user) {
            session()->setFlashdata('error', 'Your user profile could not be found.');
            return redirect()->to('/logout');
        }

        
        // $id = $this->request->getPost('id');

        $userData = [
            'verified' => "5",
        ];
        // printf($userId); exit();

        $this->userModel->update($userId, $userData);

            session()->set('profile_upd', '1');
            session()->set('verified', '2');
       

        $this->session->setFlashdata('success', 'The profile has been Rejected successfully.');
        $this->activityLogModel->logActivity('Profile Rejected by Admin', 'profile', $userId);
        // $data = [
        //     'result' => '1'];
        return redirect()->to('/users/rlist');
        // return json_encode($data);
    }

    /**
     * Handles User profile MArked for Verification by User
     */
    public function userSubmitVerify()
    {
        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);

        if (!$user) {
            session()->setFlashdata('error', 'Your user profile could not be found.');
            return redirect()->to('/logout');
        }

        

        $userData = [
            'verified' => '1',
        ];

        $this->userModel->update($userId, $userData);

            session()->set('profile_upd', '1');
            session()->set('verified', '1');
       

        $this->session->setFlashdata('success', 'The profile has been Marked for Verification by Admin.');
        $this->activityLogModel->logActivity('Profile Marked for Verification by User', 'profile', $userId);
        $data = [
            'result' => '1'];
        // return redirect()->to('/users/list');
        return json_encode($data);
    }

    /**
     * Handles User profile Verification by Admin
     */
    public function markCompanyUser()
    {

        $userId = (int) $this->request->getPost('selectedId');
        $user = $userId > 0 ? $this->userModel->find($userId) : null;   // find() with no id returns every row

        if (!$user) {
            session()->setFlashdata('error', 'Your user profile could not be found.');
            return redirect()->to('/logout');
        }

        $userData = [
            'verified'  => "7",
            'user_kind' => 'staff',
        ];

        $this->userModel->update($userId, $userData);

            session()->set('profile_upd', '1');
            session()->set('verified', '2');


        $this->session->setFlashdata('success', 'Profile Marked as Company User successfully.');
        $this->activityLogModel->logActivity('Profile Marked as Company User', 'profile', $userId);
        // $data = [
        //     'result' => '1'];
        return redirect()->to('/users/clist');
        // return json_encode($data);
    }

    /**
     * MArk User as Accounts User by Admin
     */
    public function markAccountsUser()
    {

        $userId = (int) $this->request->getPost('accId');
        $user = $userId > 0 ? $this->userModel->find($userId) : null;   // find() with no id returns every row

        if (!$user) {
            session()->setFlashdata('error', 'Your user profile could not be found.');
            return redirect()->to('/logout');
        }

        // Two-stage verification needs the two accounts approvers to be
        // distinguishable: AccountsA (role_id 5) verifies payment details,
        // AccountsB (role_id 6) confirms the bank receipt. 'verified'=8 marks
        // them both as back-office accounts staff (for the admin-login gate).
        $accountsRole = strtoupper((string) $this->request->getPost('accounts_role'));
        $roleId       = ($accountsRole === 'B') ? 6 : 5;   // default to AccountsA

        $userData = [
            'verified'  => "8",
            'role_id'   => $roleId,
            'user_kind' => 'staff',
        ];

        $this->userModel->update($userId, $userData);

            session()->set('profile_upd', '1');
            session()->set('verified', '2');


        $roleLabel = ($roleId === 6) ? 'Accounts B (Bank Receipt Confirmation)' : 'Accounts A (Payment Details Verification)';
        $this->session->setFlashdata('success', 'Profile Marked as ' . $roleLabel . ' successfully.');
        $this->activityLogModel->logActivity('Profile Marked as Accounts User', 'profile', $userId);
        // $data = [
        //     'result' => '1'];
        return redirect()->to('/users/clist');
        // return json_encode($data);
    }

    /**
     * Mark User as Verifier User by Admin
     */
    public function markVerifier()
    {

        $userId = (int) $this->request->getPost('veriId');
        $user = $userId > 0 ? $this->userModel->find($userId) : null;   // find() with no id returns every row

        if (!$user) {
            session()->setFlashdata('error', 'Your user profile could not be found.');
            return redirect()->to('/logout');
        }

        $userData = [
            'verified'  => "9",
            'user_kind' => 'staff',
        ];

        $this->userModel->update($userId, $userData);

            session()->set('profile_upd', '1');
            session()->set('verified', '2');


        $this->session->setFlashdata('success', 'Profile Marked as Verifier User successfully.');
        $this->activityLogModel->logActivity('Profile Marked as Verifier User', 'profile', $userId);
        
        return redirect()->to('/users/clist');
        // return json_encode($data);
    }

    /**
     * Handles User profile Verification by Admin
     */
    public function blackListUser()
    {

        $userId = (int) $this->request->getPost('bklistId');
        $user = $userId > 0 ? $this->userModel->find($userId) : null;   // find() with no id returns every row

        if (!$user) {
            session()->setFlashdata('error', 'Your user profile could not be found.');
            return redirect()->to('/logout');
        }

        $userData = [
            'status' => "inactive",
        ];

        $this->userModel->update($userId, $userData);

            session()->set('profile_upd', '0'); //Set Profile Unfinished
            session()->set('verified', '0');    //Set Verification Status as Un-Verified
       

        $this->session->setFlashdata('success', 'User Blacklisted successfully.');
        $this->activityLogModel->logActivity('Blacklisted User', 'profile', $userId);
        // $data = [
        //     'result' => '1'];
        return redirect()->to('/users/vlist');
        // return json_encode($data); 
    }

    /**
     * Saves (insert or update) the user's GST registration details.
     * POST: company_type, gst_number, company_pan (optional), company_pan_image (file, optional)
     */
    public function saveGst()
    {
        $userId = session()->get('user_id');

        // Gated by the Company-Broker feature flag.
        if (((new \App\Models\SettingModel())->getSetting('company_broker_enabled') ?? 'false') !== 'true') {
            return redirect()->back()->with('error', 'The company registration feature is not currently enabled.');
        }

        $companyType = (string) $this->request->getPost('company_type');
        $gstNumber   = strtoupper(trim($this->request->getPost('gst_number')));

        // Base validation — GSTIN now format-validated (state + PAN + entity + Z + checksum).
        $rules = [
            'company_type' => 'required|in_list[Proprietorship,LLC,Private Limited,Public Limited]',
            'legal_name'   => 'required|min_length[2]|max_length[255]',
            'gst_number'   => 'required|regex_match[/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/]',
        ];

        // Company PAN required for non-Proprietorship types
        if (UserGstModel::requiresCompanyPan($companyType)) {
            $rules['company_pan'] = 'required|min_length[10]|max_length[10]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('gst_errors', $this->validator->getErrors());
        }

        $existing = $this->userGstModel->getByUser($userId);

        // Handle company PAN image upload (image or PDF)
        $panImagePath = $existing['company_pan_image'] ?? null;
        $file = $this->request->getFile('company_pan_image');

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $allowedExt = ['jpg', 'jpeg', 'png', 'pdf'];
            $ext = strtolower($file->getExtension());

            if (!in_array($ext, $allowedExt)) {
                return redirect()->back()->withInput()
                    ->with('gst_errors', ['company_pan_image' => 'Only JPG, PNG, or PDF files are allowed.']);
            }

            if ($file->getSize() > 2 * 1024 * 1024) {
                return redirect()->back()->withInput()
                    ->with('gst_errors', ['company_pan_image' => 'File size must not exceed 2MB.']);
            }

            // Absolute destination, and a root-relative path to store -- see
            // moveUploadedImage() for why the relative form silently failed.
            helper('upload');
            $panImagePath = store_private_upload($file);
        }

        $gstData = [
            'user_id'            => $userId,
            'legal_name'         => trim((string) $this->request->getPost('legal_name')),
            'company_type'       => $companyType,
            'gst_number'         => $gstNumber,
            // State code drives CGST+SGST vs IGST — derive from the GSTIN prefix.
            'state_code'         => substr($gstNumber, 0, 2),
            'cin_no'             => trim((string) $this->request->getPost('company_cin')) ?: null,
            'registered_address' => trim((string) $this->request->getPost('company_address')) ?: null,
            'company_pan'        => UserGstModel::requiresCompanyPan($companyType)
                                    ? strtoupper(trim($this->request->getPost('company_pan')))
                                    : null,
            'company_pan_image' => UserGstModel::requiresCompanyPan($companyType)
                                    ? $panImagePath
                                    : null,
        ];

        if ($existing) {
            $this->userGstModel->update($existing['id'], $gstData);
        } else {
            $this->userGstModel->insert($gstData);
        }

        // Convert the user to a Company entity (idempotent). Stamp converted_at
        // only on the first conversion so the cutover date is preserved. Existing
        // company / individual treatment for PAST payouts is unaffected — the tax
        // engine keys off entity_type at payout time, not this flag.
        $me = $this->userModel->find($userId);
        $userUpdate = ['is_gst_registered' => 1, 'entity_type' => 'Company'];
        if (($me['entity_type'] ?? 'Individual') !== 'Company' && empty($me['converted_at'])) {
            $userUpdate['converted_at'] = date('Y-m-d H:i:s');
        }
        $this->userModel->update($userId, $userUpdate);

        $this->activityLogModel->logActivity('Company/GST details saved (converted to Company)', 'profile', $userId);
        $this->session->setFlashdata('success', 'Company & GST details saved. Your account is now registered as a Company.');
        return redirect()->to('/profile');
    }

    /**
     * Removes the user's GST registration record.
     * POST (CSRF protected).
     */
    public function removeGst()
    {
        $userId  = session()->get('user_id');
        $existing = $this->userGstModel->getByUser($userId);

        if ($existing) {
            $this->userGstModel->delete($existing['id']);
            $this->activityLogModel->logActivity('GST details removed', 'profile', $userId);
            $this->session->setFlashdata('success', 'GST registration removed successfully.');
        }

        return redirect()->to('/profile');
    }

    /**
     * Canonical list of reserved short-URL slugs. Names in this list are
     * rejected by BOTH `checkCustomShortUrlName()` (live UX hint) and
     * `createCustomShortUrl()` (the actual create endpoint) so a malicious
     * client can't bypass the check by POSTing directly.
     *
     * @return string[]
     */
    private function reservedShortUrlSlugs(): array
    {
        return [
            // Auth + admin
            'admin', 'login', 'logout', 'register', 'auth',
            // App routes
            'profile', 'users', 'user', 'dashboard', 'home', 'index',
            'api', 'assets', 'public', 'app',
            // Module routes
            'properties', 'payments', 'withdrawals', 'kyc', 'gst',
            'addon', 'ledger', 'rank', 'incomes',
            // Short-URL infra itself
            'short', 'shorten', 'shorturl', 'short-url', 'short_url', 'redirect',
        ];
    }

    /**
     * AJAX: check if a custom short URL name is available.
     *
     * Returns JSON quickly without inserting anything — used by the live
     * "Looks good / Already taken" hint under the Custom Name input on the
     * profile "My Short URLs" tab.
     *
     * Uniqueness rule: `short_urls.short_code` is UNIQUE, and the custom
     * URL is stored with `short_code = customName` directly (the broker /
     * investor variants are differentiated at lookup time via /a/ vs /b/
     * URL prefixes, NOT via `<name>br` / `<name>in` suffixes in the DB).
     *
     * Even with a clean check here, the actual `createCustomShortUrl`
     * insert is still the final authority — two users could see "available"
     * simultaneously and race to claim it. That handler wraps the insert
     * in a try/catch and reports the duplicate-key error as a friendly
     * "already taken" message.
     *
     * Route: GET /profile/shorturl/checkName?name=jaisharma
     * Response shape:
     *   { "available": true,  "name": "jaisharma" }
     *   { "available": false, "reason": "Already taken",   "name": "jaisharma" }
     *   { "available": false, "reason": "Invalid format",  "name": "jais" }
     */
    public function checkCustomShortUrlName()
    {
        if (!session()->get('email')) {
            return $this->response->setStatusCode(401)->setJSON([
                'available' => false, 'reason' => 'Not authenticated.',
            ]);
        }

        $name = trim((string) ($this->request->getGet('name') ?? ''));

        // Mirror the client-side validator + createCustomShortUrl rules so the
        // hint stays accurate even if someone bypasses the input event
        // (paste, autofill, etc.) — and so the UX hint matches what the
        // create endpoint will actually accept.
        if ($name === '') {
            return $this->response->setJSON([
                'available' => false, 'name' => '', 'reason' => 'Please enter a custom name.',
            ]);
        }
        if (!preg_match('/^[A-Za-z0-9_-]{4,32}$/', $name)) {
            return $this->response->setJSON([
                'available' => false, 'name' => $name,
                'reason' => 'Use 4–32 characters: letters, numbers, hyphen or underscore only.',
            ]);
        }
        $last2 = strtolower(substr($name, -2));
        if ($last2 === 'br' || $last2 === 'in') {
            return $this->response->setJSON([
                'available' => false, 'name' => $name,
                'reason' => 'Custom name cannot end with "br" or "in" (reserved suffixes).',
            ]);
        }
        if (in_array(strtolower($name), $this->reservedShortUrlSlugs(), true)) {
            return $this->response->setJSON([
                'available' => false, 'name' => $name,
                'reason' => 'This name is reserved. Please pick another.',
            ]);
        }

        // Real availability check: does this exact short_code already exist?
        // (Single row per custom name — the /a/ vs /b/ prefixes are routed
        // at the URL level, not stored as separate `<name>br`/`<name>in` rows.)
        $taken = $this->shortUrlModel->where('short_code', $name)->first();
        if ($taken) {
            return $this->response->setJSON([
                'available' => false, 'name' => $name,
                'reason' => 'This name is already taken. Try another.',
            ]);
        }

        return $this->response->setJSON([
            'available' => true, 'name' => $name,
        ]);
    }

    /**
     * Creates a CUSTOM (user-named) short URL for the logged-in user's
     * referral link. The custom slug is stored in `short_code` (which is
     * already UNIQUE in the DB) so the existing redirect() logic continues
     * to work without any modification. `custom_name` is also populated
     * to flag this row as user-defined (vs an auto-generated short code).
     *
     * Accepts JSON or form-encoded POST with field: `custom_name`.
     * Responds with JSON: { ok: bool, message: string, short_url?: string, short_code?: string }
     *
     * @return \CodeIgniter\HTTP\ResponseInterface
     */
    public function createCustomShortUrl()
    {
        $response = service('response')->setContentType('application/json');

        // Helper: build a JSON response that always includes the current
        // CSRF token name/hash. CodeIgniter 4 regenerates the token on
        // each request by default — without echoing the new token back,
        // a second create attempt from the same page would fail with
        // "The action you requested is not allowed."
        $jsonOut = function (int $status, array $body) use ($response) {
            try {
                $security = service('security');
                $body['csrf_name'] = $security->getTokenName();
                $body['csrf_hash'] = $security->getHash();
            } catch (\Throwable $e) {
                // Security service not available — skip silently
            }
            return $response->setStatusCode($status)->setJSON($body);
        };

        $userId = session()->get('user_id');
        if (!$userId) {
            return $jsonOut(401, [
                'ok'      => false,
                'message' => 'Not authenticated.',
            ]);
        }

        // Fetch the user to verify eligibility and build their long URL.
        $user = $this->userModel->find($userId);
        if (!$user) {
            return $jsonOut(404, [
                'ok'      => false,
                'message' => 'User not found.',
            ]);
        }

        // Mirror the eligibility logic from index(): only verified/active
        // users are allowed to share / generate referral short URLs.
        $eligible = (
            (($user['profile_upd'] == "1") && ($user['verified'] == '3') && ($user['status'] == 'active'))
            || (($user['verified'] == '4') && ($user['status'] == 'active'))
            || (($user['profile_upd'] == "1") && ($user['verified'] == '11') && ($user['status'] == 'active'))
            || (($user['profile_upd'] == "0") && ($user['verified'] == '11') && ($user['status'] == 'active'))
            || (($user['profile_upd'] == "1") && ($user['verified'] == '6') && ($user['status'] == 'active'))
        );
        if (!$eligible) {
            return $jsonOut(403, [
                'ok'      => false,
                'message' => 'Your account is not eligible to generate referral short URLs yet.',
            ]);
        }

        // Get the requested custom slug (accept JSON or form POST).
        $customName = trim((string) $this->request->getPost('custom_name'));
        if ($customName === '') {
            $json = $this->jsonBody(true);
            if (is_array($json) && isset($json['custom_name'])) {
                $customName = trim((string) $json['custom_name']);
            }
        }

        // ── Validation ─────────────────────────────────────────────────
        // - Letters, digits, hyphen, underscore only
        // - Length 4–32 chars
        // - The existing redirect() controller strips the last 2 chars
        //   looking for a 'br' / 'in' suffix. So we MUST disallow slugs
        //   that themselves end in 'br' or 'in' — otherwise the lookup
        //   would chop a real part of the user's chosen name.
        // - Reserve common app routes so users can't shadow them.
        if ($customName === '') {
            return $jsonOut(422, [
                'ok'      => false,
                'message' => 'Please enter a custom name.',
            ]);
        }
        if (!preg_match('/^[A-Za-z0-9_-]{4,32}$/', $customName)) {
            return $jsonOut(422, [
                'ok'      => false,
                'message' => 'Use 4–32 characters: letters, numbers, hyphen or underscore only.',
            ]);
        }
        $lower = strtolower($customName);
        if (substr($lower, -2) === 'br' || substr($lower, -2) === 'in') {
            return $jsonOut(422, [
                'ok'      => false,
                'message' => 'Custom name cannot end with "br" or "in" (reserved suffixes).',
            ]);
        }
        if (in_array($lower, $this->reservedShortUrlSlugs(), true)) {
            return $jsonOut(422, [
                'ok'      => false,
                'message' => 'That name is reserved. Please choose another.',
            ]);
        }

        // Uniqueness pre-check (gives a friendlier error than waiting on
        // the SQL constraint violation). The actual race-safety is the
        // try/catch around the insert below — two users could both pass
        // this pre-check simultaneously, and the loser will hit the
        // duplicate-key exception which we convert to a clean "already
        // taken" response.
        $existing = $this->shortUrlModel->where('short_code', $customName)->first();
        if ($existing) {
            return $jsonOut(409, [
                'ok'      => false,
                'message' => 'That custom name is already taken. Please try another.',
            ]);
        }

        // Build the long URL exactly the same way index() does, so the
        // existing redirect() resolver works unchanged.
        $longUrl = "register?ref=" . urlencode($user['ref_code']);

        $insertData = [
            'long_url'    => $longUrl,
            'short_code'  => $customName,
            'custom_name' => $customName, // flag: this row is user-defined
            'hits'        => 0,
        ];

        try {
            if (!$this->shortUrlModel->insert($insertData)) {
                return $jsonOut(500, [
                    'ok'      => false,
                    'message' => 'Could not save your custom short URL. Please try again.',
                ]);
            }

            // Safety net: if the model's $allowedFields doesn't include
            // 'custom_name', the insert above will silently drop it and
            // leave the column NULL. The myCustomShortUrls listing relies
            // on custom_name being set, so do an explicit UPDATE here to
            // guarantee it lands.
            //
            // This is a no-op when $allowedFields already covers custom_name
            // (the column was set correctly during insert). It only does
            // useful work when $allowedFields is misconfigured upstream.
            //
            // TODO: confirm ShortUrlModel::$allowedFields includes
            // 'custom_name' and remove this UPDATE if so.
            $db = \Config\Database::connect();
            $db->table('short_urls')
                ->where('short_code', $customName)
                ->update(['custom_name' => $customName]);
        } catch (\Throwable $e) {
            // Race condition on the unique index, or other DB error.
            // We collapse all such cases to "already taken" because
            // (a) it's the overwhelmingly likely cause given the
            // pre-check above passed, and (b) leaking DB exception
            // details to the client is unsafe.
            return $jsonOut(409, [
                'ok'      => false,
                'message' => 'That custom name is already taken. Please try another.',
            ]);
        }

        $this->activityLogModel->logActivity('Custom short URL created: ' . $customName, 'profile', $userId);

        // Build prefixed URLs for the response. The view decides which to
        // show based on the user's broker_investor type:
        //   broker_url   → /a/<slug>  (resolves to Broker registration)
        //   investor_url → /b/<slug>  (resolves to Investor registration)
        $brokerInvestor = strtolower((string) ($user['broker_investor'] ?? ''));
        return $jsonOut(200, [
            'ok'              => true,
            'message'         => 'Custom short URL created.',
            'short_code'      => $customName,
            'long_url'        => $longUrl,
            'broker_url'      => site_url('a/' . $customName),
            'investor_url'    => site_url('b/' . $customName),
            'broker_investor' => $brokerInvestor, // 'broker' | 'investor' | ''
        ]);
    }
}
