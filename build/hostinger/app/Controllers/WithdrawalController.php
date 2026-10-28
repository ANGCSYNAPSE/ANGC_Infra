<?php

namespace App\Controllers;

use App\Models\WithdrawalModel;
use App\Models\UserModel;
use App\Models\IncomeModel;
use App\Models\NotificationModel;
use CodeIgniter\Controller;

class WithdrawalController extends BaseController
{
    /**
     * Hard cap on withdrawal requests per calendar month, per user.
     * Enforced server-side in newWithdrawalRequest(). Counts statuses
     * IN (pending, processing, completed) — cancelled/rejected don't
     * count against the user.
     *
     * Bump this constant to change the policy; nothing else needs to
     * change since both the controller's guard and any view-side
     * indicator read from countWithdrawalsThisMonth().
     */
    private const MAX_WITHDRAWALS_PER_MONTH = 2;

    /**
     * @var WithdrawalModel
     */
    protected $withdrawalModel;

    /**
     * @var UserModel
     */
    protected $userModel;

    /**
     * @var IncomeModel
     */
    protected $incomeModel;
    protected $notificationModel;

    /**
     * @var \CodeIgniter\Session\Session
     */
    protected $session;

    public function __construct()
    {
        $this->withdrawalModel = new WithdrawalModel();
        $this->userModel = new UserModel();
        $this->incomeModel = new IncomeModel();
        $this->notificationModel = new NotificationModel();
        $this->session = \Config\Services::session();
    }

    /**
     * True for staff (full admin + back-office roles). Same role-id set used
     * the same way in PaymentController and PaymentNotifier.
     */
    private function isStaffViewer(): bool
    {
        return in_array((int) (session()->get('role_id') ?? 0), [1, 5, 6, 7, 8, 9, 10], true);
    }

    /**
     * Displays a list of all withdrawal requests in a datatable.
     *
     * /withdrawals/pending is reached both from the admin queue AND from a
     * member's own "Withdrawals" menu — same URL, same controller method, no
     * route-level way to tell them apart. Un-scoped, EVERY member's request
     * (name, email, amount, bank account) was visible to every other member
     * on this page. Staff still see the full queue; a member sees only their
     * own requests.
     */
    public function index()
    {
        $builder = $this->withdrawalModel
            ->select('withdrawals.*, users.first_name, users.last_name, users.email')
            ->where('withdrawals.status', 'pending')
            ->join('users', 'users.id = withdrawals.user_id');
        if (!$this->isStaffViewer()) {
            $builder->where('withdrawals.user_id', (int) session()->get('user_id'));
        }
        $data['withdrawals'] = $builder->findAll();
        if (!$this->isStaffViewer()) {
            $this->clearUnread('withdrawal');
        }

        return view('withdrawals/index', $data);
    }

    /**
     * Displays a list of all withdrawal requests in a datatable.
     * See index() — same member-vs-staff scoping applies here.
     */
    public function approvedWithdrawal()
    {
        $builder = $this->withdrawalModel
            ->select('withdrawals.*, (withdrawals.amount_requested - COALESCE(withdrawals.adjusted_against_creditnote, 0)) AS net_payable, users.first_name, users.last_name, users.email, userbank.bankname AS user_bank_name, userbank.accountnumber AS user_bank_account')
            ->join('users', 'users.id = withdrawals.user_id')
            // The account recorded ON the request; the member's default only
            // for requests made before accounts were recorded.
            ->join('userbank', 'userbank.id_bank = COALESCE(withdrawals.bank_id, (SELECT ub.id_bank FROM userbank ub WHERE ub.id_user = withdrawals.user_id AND ub.`default` = 0 LIMIT 1))', 'left')
            ->where('withdrawals.status', 'processing');
        if (!$this->isStaffViewer()) {
            $builder->where('withdrawals.user_id', (int) session()->get('user_id'));
        }
        $withdrawals = $builder->findAll();

        $taxService = new \App\Services\CommissionTaxService();

        // Fetch CN stats per user — same pattern as getDetails()
        foreach ($withdrawals as &$w) {
            $couponStats = $this->withdrawalModel->db->table('payments')
                              ->selectSum('coupon_applied_amount')
                              ->selectSum('coupon_adjusted_amount')
                              ->where('id_user', $w['user_id'])
                              ->where('is_coupon', 1)
                              ->get()
                              ->getRowArray();

            $w['total_cn_amount']   = $couponStats ? (float)$couponStats['coupon_applied_amount']  : 0;
            $w['total_cn_adjusted'] = $couponStats ? (float)$couponStats['coupon_adjusted_amount'] : 0;

            // Same engine as the invoice, so popup, table and PDF always agree.
            $requested = (float) $w['amount_requested'];
            $base      = max(0.0, $requested - (float) ($w['adjusted_against_creditnote'] ?? 0));
            $tax       = $taxService->computeForUser($base, (int) $w['user_id'], $requested);
            $w['tds_amount'] = $tax['tds_amount'];
            $w['tds_rate']   = $tax['tds_rate'];
            $w['net_after_tds'] = $tax['net_payable'];
        }
        unset($w);

        $data['withdrawals'] = $withdrawals;
        if (!$this->isStaffViewer()) {
            $this->clearUnread('withdrawal');
        }

        return view('withdrawals/approved', $data);
    }

    /**
     * Displays a list of all withdrawal requests in a datatable.
     * See index() — same member-vs-staff scoping applies here.
     */
    public function completedWithdrawal()
    {
        $builder = $this->withdrawalModel
            ->select('withdrawals.*, users.first_name, users.last_name, users.email')
            ->where('withdrawals.status', 'completed')
            ->join('users', 'users.id = withdrawals.user_id');
        if (!$this->isStaffViewer()) {
            $builder->where('withdrawals.user_id', (int) session()->get('user_id'));
        }
        $data['withdrawals'] = $builder->findAll();
        if (!$this->isStaffViewer()) {
            $this->clearUnread('withdrawal');
        }

        return view('withdrawals/completed', $data);
    }

    /**
     * Rejected requests, with the reason. Members see only their own; staff see
     * all (same scoping as the other three lists). Notification links for a
     * rejection open here.
     */
    public function rejectedWithdrawal()
    {
        $builder = $this->withdrawalModel
            ->select('withdrawals.*, users.first_name, users.last_name, users.email, userbank.bankname AS user_bank_name, userbank.accountnumber AS user_bank_account')
            ->join('users', 'users.id = withdrawals.user_id')
            ->join('userbank', 'userbank.id_bank = withdrawals.bank_id', 'left')
            ->where('withdrawals.status', 'rejected')
            ->orderBy('withdrawals.serviced_at', 'DESC');
        if (!$this->isStaffViewer()) {
            $builder->where('withdrawals.user_id', (int) session()->get('user_id'));
        }
        $data['withdrawals'] = $builder->findAll();
        if (!$this->isStaffViewer()) {
            $this->clearUnread('withdrawal');
        }

        return view('withdrawals/rejected', $data);
    }

    /**
     * A member's own Withdrawal History — every request they have made, across
     * all four statuses, in one place, with the Invoice (always) and the
     * Receipt (completed only) to download. Staff viewers see the whole table
     * (same scoping rule as the four status lists), so the page doubles as an
     * all-status ledger for them.
     */
    public function history()
    {
        $builder = $this->withdrawalModel
            ->select('withdrawals.*,
                      (withdrawals.amount_requested - COALESCE(withdrawals.adjusted_against_creditnote, 0)) AS net_payable,
                      users.first_name, users.last_name, users.email,
                      userbank.bankname AS user_bank_name, userbank.accountnumber AS user_bank_account')
            ->join('users', 'users.id = withdrawals.user_id')
            // The account recorded ON the request; fall back to the member's
            // default only for legacy requests made before accounts were stored.
            ->join('userbank', 'userbank.id_bank = COALESCE(withdrawals.bank_id, (SELECT ub.id_bank FROM userbank ub WHERE ub.id_user = withdrawals.user_id AND ub.`default` = 0 LIMIT 1))', 'left')
            ->orderBy('withdrawals.requested_at', 'DESC')
            ->orderBy('withdrawals.id', 'DESC');
        if (!$this->isStaffViewer()) {
            $builder->where('withdrawals.user_id', (int) session()->get('user_id'));
        }
        $withdrawals = $builder->findAll();

        // Per-row TDS / net, from the same engine as the invoice and the
        // approval popup, so the history, the PDF and the queue always agree.
        $taxService = new \App\Services\CommissionTaxService();
        foreach ($withdrawals as &$w) {
            $requested = (float) $w['amount_requested'];
            $base      = max(0.0, $requested - (float) ($w['adjusted_against_creditnote'] ?? 0));
            $tax       = $taxService->computeForUser($base, (int) $w['user_id'], $requested);
            $w['tds_amount']    = $tax['tds_amount'];
            $w['tds_rate']      = $tax['tds_rate'];
            $w['net_after_tds'] = $tax['net_payable'];
        }
        unset($w);

        if (!$this->isStaffViewer()) {
            $this->clearUnread('withdrawal');
        }

        return view('withdrawals/history', ['withdrawals' => $withdrawals]);
    }

    /**
     * A member may only ever reach their OWN withdrawal's invoice/receipt;
     * staff (the roles in isStaffViewer) may reach any. The PDF endpoints are
     * on a shared route with the permission filter off, so without this a
     * member could read another member's payout document by guessing its id.
     */
    private function assertCanAccessWithdrawal(array $withdrawal): bool
    {
        if ($this->isStaffViewer()) {
            return true;
        }
        return (int) ($withdrawal['user_id'] ?? 0) === (int) session()->get('user_id');
    }

    /**
     * Handles the creation of a new withdrawal request.
     */
    public function newWithdrawalRequest()
    {
        $userId = $this->session->get('user_id');

        // Fetch available incomes
        $availableIncomes = $this->incomeModel->where('id_user', $userId)
                                              ->where('status', 'available')
                                              ->orderBy('created_at', 'ASC')
                                              ->findAll();

        // Enforce the hard minimum of 500
        $minAmount = 500.00; 
        $maxAmount = 0.00;
        
        if (!empty($availableIncomes)) {
            $maxAmount = array_sum(array_column($availableIncomes, 'income_amount'));
        }

        // Release any refund holds whose signed documents were never uploaded in
        // time, so a lapsed request doesn't keep this user's commission frozen.
        (new \App\Services\RefundService())->releaseExpiredLocks();

        // Commission under lien — a provisional lock while a refund request is
        // under review, or a real post-refund lien — is NOT withdrawable.
        $lienBalance = (float) ($this->userModel->find($userId)['commission_lien_balance'] ?? 0);
        if ($lienBalance > 0) {
            $maxAmount = max(0, $maxAmount - $lienBalance);
        }

        // Check if the request is a POST submission.
        if ($this->request->getPost()) {
            // ─────────────────────────────────────────────────────────────
            // Company-broker payout gate: a GST-registered COMPANY must have
            // complete GST KYC (legal name + GSTIN + PAN) before it can withdraw,
            // otherwise a compliant GST tax invoice can't be produced. Applies to
            // any such company regardless of the feature flag (existing residents).
            // ─────────────────────────────────────────────────────────────
            $me = $this->userModel->find((int) $userId);
            // Team agents never withdraw — the owning company account manages all payouts.
            if (!empty($me['parent_company_id'])) {
                return redirect()->back()->with('error', 'Team members cannot request withdrawals. Your company account manages all payouts.');
            }

            // ── KYC gate ──────────────────────────────────────────────────
            // Withdrawals are locked until identity KYC (Aadhaar + PAN) is
            // verified, and a bank account has passed online (penny-drop)
            // verification for the payout.
            if (!\App\Services\KycService::isVerified($me)) {
                return redirect()->back()->with('error', \App\Services\KycService::GATE_MESSAGE);
            }
            if ((int) ($me['bank_verified'] ?? 0) !== 1) {
                return redirect()->back()->with('error', \App\Services\KycService::GATE_BANK_MESSAGE);
            }

            if (($me['entity_type'] ?? 'Individual') === 'Company' && (int) ($me['is_gst_registered'] ?? 0) === 1) {
                $gst = (new \App\Models\UserGstModel())->getByUser((int) $userId);
                $needsCompanyPan = $gst && in_array($gst['company_type'] ?? '', ['LLC', 'Private Limited', 'Public Limited'], true);
                $panOk = $needsCompanyPan ? !empty($gst['company_pan']) : !empty($me['pancard']);
                if (empty($gst['legal_name']) || empty($gst['gst_number']) || !$panOk) {
                    return redirect()->back()->with('error',
                        'Please complete your Company GST details (legal name, GSTIN and PAN) in your Profile before requesting a withdrawal, so a valid GST tax invoice can be issued.');
                }
            }

            // ─────────────────────────────────────────────────────────────
            // Enforce monthly withdrawal-request cap (MAX_WITHDRAWALS_PER_MONTH)
            // BEFORE any other validation or DB work. Cheap query, fail fast.
            //
            // Counts rows in the CURRENT calendar month whose status is in
            // {pending, processing, completed}. Cancelled/rejected do NOT
            // count against the user — those weren't honoured anyway.
            // ─────────────────────────────────────────────────────────────
            $usedThisMonth = $this->countWithdrawalsThisMonth((int) $userId);
            if ($usedThisMonth >= self::MAX_WITHDRAWALS_PER_MONTH) {
                $monthName = date('F Y');
                return redirect()->back()->withInput()->with(
                    'error',
                    "Withdrawal limit reached. You can request a maximum of "
                    . self::MAX_WITHDRAWALS_PER_MONTH . " withdrawals per calendar month, "
                    . "and you have already made {$usedThisMonth} request"
                    . ($usedThisMonth === 1 ? '' : 's')
                    . " in {$monthName}. The next withdrawal window opens on "
                    . date('d M Y', strtotime('first day of next month'))
                    . "."
                );
            }

            $amount = $this->request->getPost('withdrawalAmount');
            $comments = $this->request->getPost('withdrawalReason');

            // Validation Rules enforcing Minimum 500
            $validationRules = [
                'withdrawalAmount' => "required|numeric|greater_than_equal_to[{$minAmount}]|less_than_equal_to[{$maxAmount}]",
            ];

            // Run the validation.
            if (!$this->validate($validationRules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            // 1. EXACT COMBINATION MATCH LOGIC
            $matchingRecords = $this->findExactIncomeMatch($availableIncomes, (float) $amount);

            if ($matchingRecords === false) {
                return redirect()->back()->withInput()->with('error', 'Invalid amount. The requested amount does not perfectly match your existing income records.');
            }

            // Get the user's current total income to check for sufficient funds.
            $user = $this->userModel->getUserById($userId);
            if (!$user) {
                return redirect()->back()->with('error', 'User not found.');
            }
            
            $userTotalIncome = $this->incomeModel->getUserTotalWOLTI($userId);
            $userWithdrawalDone = round((float)$user['total_withdrawal_done'], 2);
            
            if ((float)$amount > ((float)$userTotalIncome - $userWithdrawalDone - $lienBalance)) {
                return redirect()->back()->with('error', 'Insufficient funds for this withdrawal.'
                    . ($lienBalance > 0 ? ' ₹' . number_format($lienBalance, 2) . ' of your commission is currently locked against a refund.' : ''));
            }

            // Extract the IDs of the matched income records to save as JSON
            $matchedIncomeIds = [];
            foreach ($matchingRecords as $matched) {
                $matchedArr = (array) $matched;
                $matchedIncomeIds[] = $matchedArr['id'];
            }

            // ── Which account to pay into ────────────────────────────────
            // Chosen on the form; must be one of the member's VERIFIED
            // accounts. Absent (older form, or the field removed), the default
            // verified account is used. Recorded on the request, so payout
            // goes where the member asked — not to whatever their default is
            // on the day the admin processes it.
            $userBankModel = new \App\Models\UserBankModel();
            $verifiedBanks = $userBankModel->verifiedAccountsFor((int) $userId);
            if ($verifiedBanks === []) {
                return redirect()->back()->with('error', \App\Services\KycService::GATE_BANK_MESSAGE);
            }
            $chosenBankId = (int) $this->request->getPost('bank_id');
            $bank = null;
            foreach ($verifiedBanks as $b) {
                if ((int) $b['id_bank'] === $chosenBankId) { $bank = $b; break; }
            }
            if ($bank === null) {
                if ($chosenBankId > 0) {
                    // Posted an account that is not theirs, or not verified.
                    return redirect()->back()->withInput()->with('error',
                        'The bank account you selected is not a verified account on your profile. Please choose another.');
                }
                $bank = $verifiedBanks[0];   // default verified account
            }

            // Prepare the data to be inserted into the database.
            $data = [
                'user_id' => $userId,
                'bank_id'     => (int) $bank['id_bank'],
                'bankname'    => (string) $bank['bankname'],
                'bankaccount' => (string) $bank['accountnumber'],
                'amount_available' => ((float)$userTotalIncome - $userWithdrawalDone),
                'amount_requested' => $amount,
                'status' => 'pending', 
                'income_ids' => json_encode($matchedIncomeIds), // Saving the tracked IDs
                'comments' =>  $comments,
                'requested_at' => date('Y-m-d H:i:s'),
            ];
            
            // Use a transaction to ensure both operations succeed or fail together.
            $this->withdrawalModel->db->transStart();
            
            try {
                // Save the new withdrawal request.
                $this->withdrawalModel->insert($data);

                // Atomically update the user's total income (if still applicable in your logic)
                $this->userModel->decrementTotalIncome($userId, $amount);
                
                // Update the specific matched income records to 'onhold' instead of 'withdrawn'
                foreach ($matchingRecords as $record) {
                    $recordArr = (array) $record;
                    $this->incomeModel->update($recordArr['id'], ['status' => 'onhold']);
                }

                $this->withdrawalModel->db->transComplete();

                if ($this->withdrawalModel->db->transStatus() === false) {
                    throw new \Exception("Database transaction failed.");
                }

                $withdrawalId = (int) $this->withdrawalModel->getInsertID();
                $this->notifyWithdrawal($userId, $withdrawalId, 'submitted',
                    'Withdrawal request submitted',
                    'Your withdrawal request of ₹' . number_format((float) $amount, 2) . ' has been submitted and is pending review.',
                    'info');
                $this->notifyWithdrawalAdmins($userId, $withdrawalId, (float) $amount);

                // wd_submitted drives the confirmation dialog on the dashboard;
                // the plain success flash only rendered inside the (closed) modal.
                return redirect()->to('/dashboard')
                    ->with('success', 'Withdrawal request submitted successfully.')
                    ->with('wd_submitted', ['amount' => (float) $amount, 'id' => (int) ($withdrawalId ?? 0)]);
            } catch (\Exception $e) {
                // Swallowed silently before, so a schema drift (e.g. a column the
                // code writes that a migration never added on this environment)
                // showed only as this generic message with no trace anywhere.
                log_message('error', 'Withdrawal request insert failed for user ' . $userId . ': ' . $e->getMessage());
                return redirect()->back()->with('error', 'Failed to submit withdrawal request. Please try again.');
            }
        }

        // For a GET request
        $data = [
            'minAmount' => $minAmount,
            'maxAmount' => $maxAmount,
            'availableIncomes' => $availableIncomes
        ];
        
        return view('withdrawals/create', $data);
    }

    /**
     * Handles the editing of an existing withdrawal request.
     * @param int $id The ID of the withdrawal request to edit.
     */
    public function edit(int $id)
    {
        $userId = $this->session->get('user_id');

        // Check if the request is a POST submission.
        if ($this->request->getMethod() === 'post') {
            $amount = $this->request->getPost('amount');

            $validationRules = [
                'amount' => 'required|numeric|greater_than[499]',
            ];

            if (!$this->validate($validationRules)) {
                // Set flash errors.
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            // Fetch the existing withdrawal record and verify ownership and status.
            $withdrawal = $this->withdrawalModel->find($id);
            if (!$withdrawal || $withdrawal['user_id'] != $userId || $withdrawal['status'] != 'pending') {
                // Set a flash error message if the user cannot edit the request.
                return redirect()->to('/dashboard')->with('error', 'You cannot edit this withdrawal request.');
            }

            // Update the withdrawal record.
            $data = [
                'amount' => $amount,
            ];
            
            $this->withdrawalModel->update($id, $data);

            // Set a success flash message for a successful update.
            return redirect()->to('/dashboard')->with('success', 'Withdrawal request updated successfully.');
        }

        // For a GET request, fetch the withdrawal and load the view.
        $withdrawal = $this->withdrawalModel->find($id);
        
        if (!$withdrawal || $withdrawal['user_id'] != $userId) {
            // Set a flash error message if the withdrawal is not found.
            return redirect()->to('/dashboard')->with('error', 'Withdrawal not found.');
        }

        return view('withdrawals/edit', ['withdrawal' => $withdrawal]);
    }

    /**
     * Loads the payment model and fetches the data for a specific Sale.
     *
     * @param int $id The ID of the withdrawal.
     */
    public function ma($id)
    {
        $rdata=[];

        $withID = $this->withdrawalModel->where('id', $id)->first();
        // var_dump($withID);exit();
        
        if ($withID){
            $data = [
                'status' => 'processing',
            ];
            $this->withdrawalModel->update($id, $data);
            $rdata['status'] = 'approved';
            $rdata['withID'] = $withID;
        }else{
            $rdata['status'] = 'pending';
            $rdata['withID'] = $withID;
        }
        

        // return data as json
        return json_encode($rdata);
    }

    /**
     * Fetches details of a withdrawal request and its associated incomes via AJAX for the Admin Modal.
     */
    public function getDetails($id)
    {
        $withdrawal = $this->withdrawalModel
            ->select('withdrawals.*, users.first_name, users.last_name, users.email')
            ->join('users', 'users.id = withdrawals.user_id')
            ->where('withdrawals.id', $id)
            ->first();

        if (!$withdrawal) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Withdrawal not found.']);
        }

        // The account THIS request asked for (recorded at submission); the
        // member's current default only for requests made before that.
        $userBankModel = new \App\Models\UserBankModel();
        $defaultBank = $userBankModel->accountForWithdrawal($withdrawal);

        // Append bank details to the withdrawal object
        $withdrawal['bankname'] = $defaultBank ? $defaultBank['bankname'] : 'No Default Bank';
        $withdrawal['accountnumber'] = $defaultBank ? $defaultBank['accountnumber'] : 'N/A';
        $withdrawal['bankifsc'] = $defaultBank ? $defaultBank['bankifsc'] : 'N/A';

        // Fetch Credit Note (Coupon) Balance
        $couponStats = $this->withdrawalModel->db->table('payments')
                          ->selectSum('coupon_applied_amount')
                          ->selectSum('coupon_adjusted_amount')
                          ->where('id_user', $withdrawal['user_id'])
                          ->where('is_coupon', 1)
                          ->get()
                          ->getRowArray();
                          
        $creditNoteBalance = 0;
        if ($couponStats) {
            $creditNoteBalance = (float)$couponStats['coupon_applied_amount'] - (float)$couponStats['coupon_adjusted_amount'];
        }
        $withdrawal['credit_note_balance'] = max(0, $creditNoteBalance);

        $incomes = [];
        if (!empty($withdrawal['income_ids'])) {
            $incomeIds = json_decode($withdrawal['income_ids'], true);
            if (is_array($incomeIds) && count($incomeIds) > 0) {
                // Join payments and users to get the generating user's details
                $rawIncomes = $this->incomeModel
                    ->select('incomes.*, payments.payment_date, payments.sale_id, payments.sold_units, payments.amount_billed, payments.broker_investor, users.first_name AS gen_first_name, users.last_name AS gen_last_name, users.email AS gen_email, users.ref_code AS gen_ref_code')
                    ->join('payments', 'payments.id = incomes.payment_id', 'left')
                    ->join('users', 'users.id = payments.id_user', 'left')
                    ->whereIn('incomes.id', $incomeIds)
                    ->findAll();
                    
                foreach ($rawIncomes as $inc) {
                    $incArr = (array) $inc; // Safely cast stdClass to array
                    
                    // Replace payment_id with sale_id so the frontend displays the Sale ID naturally
                    if (!empty($incArr['sale_id'])) {
                        $incArr['payment_id'] = $incArr['sale_id'];
                    }

                    $incomes[] = $incArr; 
                }
            }
        }

        return $this->response->setJSON([
            'status' => 'success',
            'withdrawal' => $withdrawal,
            'incomes' => $incomes
        ]);
    }

    /**
     * Processes the Admin action (Approve or Reject) for a withdrawal request.
     */
    public function processRequest($id)
    {
        $adminId = $this->session->get('user_id'); // Ensure your admin ID is retrieved correctly from session
        $action = $this->request->getPost('action');
        $adminComment = $this->request->getPost('admin_comment');
        $adjustAmount = (float) $this->request->getPost('adjust_amount');
        $partPaymentAmount = (float) $this->request->getPost('part_payment_amount');

        $withdrawal = $this->withdrawalModel->find($id);

        if (!$withdrawal || $withdrawal['status'] !== 'pending') {
            return redirect()->back()->with('error', 'Invalid withdrawal request or it has already been processed.');
        }

        $incomeIds = !empty($withdrawal['income_ids']) ? json_decode($withdrawal['income_ids'], true) : [];

        $this->withdrawalModel->db->transStart();

        try {
            if ($action === 'approve') {
                
                // Calculate if there is any balance left to transfer after adjustment
                $netPayable = (float)$withdrawal['amount_requested'] - $adjustAmount;
                
                // If fully adjusted against credit note, bypass 'processing' entirely and mark completed
                $newStatus = ($netPayable <= 0) ? 'completed' : 'processing';

                $updateData = [
                    'status' => $newStatus,
                    'serviced_by' => $adminId,
                    'serviced_at' => date('Y-m-d H:i:s'),
                    'adjusted_against_creditnote' => $adjustAmount
                ];

                // If no transfer is needed, automatically fill in the completion details
                if ($newStatus === 'completed') {
                    $updateData['amount_released'] = 0;
                    $updateData['payment_method']  = 'Credit Note';
                    $updateData['transaction_id']  = 'FULL-ADJUSTMENT';
                }

                // 1. Update withdrawal status and save adjusted amount
                $this->withdrawalModel->update($id, $updateData);

                // 2. Mark associated incomes as 'withdrawn'
                if (!empty($incomeIds)) {
                    foreach ($incomeIds as $incId) {
                        $this->incomeModel->update($incId, ['status' => 'withdrawn']);
                    }
                }
                
                // 3. Handle Credit Note Adjustment (FIFO - clears oldest debts first)
                if ($adjustAmount > 0) {
                    $payments = $this->withdrawalModel->db->table('payments')
                                   ->where('id_user', $withdrawal['user_id'])
                                   ->where('is_coupon', 1)
                                   ->where('coupon_applied_amount > coupon_adjusted_amount')
                                   ->orderBy('id', 'ASC')
                                   ->get()
                                   ->getResultArray();
                                   
                    $remainingToAdjust = $adjustAmount;
                    foreach ($payments as $payment) {
                        if ($remainingToAdjust <= 0) break;
                        
                        $available = (float)$payment['coupon_applied_amount'] - (float)$payment['coupon_adjusted_amount'];
                        if ($available > 0) {
                            $adjustNow = min($available, $remainingToAdjust);
                            $this->withdrawalModel->db->table('payments')
                               ->where('id', $payment['id'])
                               ->set('coupon_adjusted_amount', 'coupon_adjusted_amount + ' . $adjustNow, false)
                               ->update();
                            $remainingToAdjust -= $adjustNow;
                        }
                    }
                    
                    // Add adjustment note to comments
                    $adjNote = "₹" . number_format($adjustAmount, 2) . " adjusted against active Credit Notes.";
                    
                    if ($newStatus === 'completed') {
                        $adjNote .= " Request fully adjusted. No bank transfer required.";
                    }

                    // Re-fetch the withdrawal data in case it was just modified
                    $freshWithdrawal = $this->withdrawalModel->find($id);
                    $existingComments = !empty($freshWithdrawal['comments']) ? $freshWithdrawal['comments'] . "\n\n" : "";
                    $this->withdrawalModel->update($id, ['comments' => $existingComments . $adjNote]);
                }
                
                $message = ($newStatus === 'completed') 
                    ? 'Withdrawal request fully adjusted against Credit Notes and marked as completed.'
                    : 'Withdrawal request approved and moved to processing.';

            } elseif ($action === 'part_payment') {
                // Validate the part payment amount
                if ($partPaymentAmount <= 0 || $partPaymentAmount >= (float)$withdrawal['amount_requested']) {
                    throw new \Exception("Part payment amount must be greater than 0 and less than the total requested amount.");
                }

                // 1. Update withdrawal to 'processing' with the part payment amount as amount_released
                $this->withdrawalModel->update($id, [
                    'status'                       => 'processing',
                    'amount_released'              => $partPaymentAmount,
                    'adjusted_against_creditnote'  => $adjustAmount,
                    'serviced_by'                  => $adminId,
                    'serviced_at'                  => date('Y-m-d H:i:s'),
                ]);

                // 2. Mark all associated income records as 'part_payment' and record amount_withdrawn
                if (!empty($incomeIds)) {
                    // Distribute the part payment amount proportionally across income records
                    $rawIncomes = $this->incomeModel->whereIn('id', $incomeIds)->findAll();

                    // Normalise to plain arrays regardless of whether the model returns objects or arrays
                    $incomes = array_map(fn($row) => (array) $row, $rawIncomes);

                    $totalIncomeAmt = array_sum(array_column($incomes, 'income_amount'));

                    foreach ($incomes as $inc) {
                        $proportion = ($totalIncomeAmt > 0)
                            ? ((float)$inc['income_amount'] / $totalIncomeAmt)
                            : (1 / count($incomes));
                        $amtWithdrawn = round($partPaymentAmount * $proportion, 2);

                        $this->withdrawalModel->db->table('incomes')
                            ->where('id', $inc['id'])
                            ->set('status', 'part_payment')
                            ->set('amount_withdrawn', $amtWithdrawn)
                            ->update();
                    }
                }

                // 3. Handle Credit Note Adjustment (FIFO - same logic as full approve)
                if ($adjustAmount > 0) {
                    $payments = $this->withdrawalModel->db->table('payments')
                                   ->where('id_user', $withdrawal['user_id'])
                                   ->where('is_coupon', 1)
                                   ->where('coupon_applied_amount > coupon_adjusted_amount')
                                   ->orderBy('id', 'ASC')
                                   ->get()
                                   ->getResultArray();

                    $remainingToAdjust = $adjustAmount;
                    foreach ($payments as $payment) {
                        if ($remainingToAdjust <= 0) break;
                        $available = (float)$payment['coupon_applied_amount'] - (float)$payment['coupon_adjusted_amount'];
                        if ($available > 0) {
                            $adjustNow = min($available, $remainingToAdjust);
                            $this->withdrawalModel->db->table('payments')
                               ->where('id', $payment['id'])
                               ->set('coupon_adjusted_amount', 'coupon_adjusted_amount + ' . $adjustNow, false)
                               ->update();
                            $remainingToAdjust -= $adjustNow;
                        }
                    }
                }

                // 4. Append a note to comments
                $partNote = "Part payment of ₹" . number_format($partPaymentAmount, 2) . " released by admin. Remaining ₹" . number_format((float)$withdrawal['amount_requested'] - $partPaymentAmount, 2) . " pending.";
                if ($adjustAmount > 0) {
                    $partNote .= " ₹" . number_format($adjustAmount, 2) . " adjusted against active Credit Notes.";
                }
                $existingComments = !empty($withdrawal['comments']) ? $withdrawal['comments'] . "\n\n" : "";
                $this->withdrawalModel->update($id, ['comments' => $existingComments . $partNote]);

                $message = 'Part payment of ₹' . number_format($partPaymentAmount, 2) . ' recorded. Withdrawal moved to processing.';

            } elseif ($action === 'reject') {

                // 1. Append rejection reason to existing comments
                $newComment = "Rejected by Admin. Reason: " . $adminComment;
                if (!empty($withdrawal['comments'])) {
                    $newComment = $withdrawal['comments'] . "\n\n" . $newComment;
                }

                // 2. Update withdrawal status to rejected
                $this->withdrawalModel->update($id, [
                    'status' => 'rejected',
                    'comments' => $newComment,
                    'serviced_by' => $adminId,
                    'serviced_at' => date('Y-m-d H:i:s')
                ]);

                // 3. Revert associated incomes back to 'available'
                if (!empty($incomeIds)) {
                    foreach ($incomeIds as $incId) {
                        $this->incomeModel->update($incId, ['status' => 'available']);
                    }
                }

                // 4. Refund user total income
                if (method_exists($this->userModel, 'incrementTotalIncome')) {
                    $this->userModel->incrementTotalIncome($withdrawal['user_id'], $withdrawal['amount_requested']);
                }

                $message = 'Withdrawal request rejected and funds restored to user.';
            } else {
                throw new \Exception("Invalid action selected.");
            }

            $this->withdrawalModel->db->transComplete();

            if ($this->withdrawalModel->db->transStatus() === false) {
                throw new \Exception("Database transaction failed.");
            }

            if (in_array($action, ['approve', 'part_payment'], true) && $newStatus !== 'completed') {
                $this->notifyWithdrawalAdmins((int) $withdrawal['user_id'], (int) $id, (float) $withdrawal['amount_requested'], 'approved', [1, 9]);
            }
            if ($action === 'approve') {
                $this->notifyWithdrawal((int) $withdrawal['user_id'], (int) $id,
                    $newStatus === 'completed' ? 'completed' : 'processing',
                    $newStatus === 'completed' ? 'Withdrawal completed' : 'Withdrawal approved',
                    $newStatus === 'completed'
                        ? 'Your withdrawal request of ₹' . number_format((float) $withdrawal['amount_requested'], 2) . ' was completed.'
                        : 'Your withdrawal request of ₹' . number_format((float) $withdrawal['amount_requested'], 2) . ' was approved and is being processed.',
                    'success');
            } elseif ($action === 'part_payment') {
                $this->notifyWithdrawal((int) $withdrawal['user_id'], (int) $id, 'processing',
                    'Withdrawal part payment processed',
                    'A part payment of ₹' . number_format($partPaymentAmount, 2) . ' was processed for your withdrawal request.',
                    'success');
            } elseif ($action === 'reject') {
                $this->notifyWithdrawal((int) $withdrawal['user_id'], (int) $id, 'rejected',
                    'Withdrawal request rejected',
                    'Your withdrawal request of ₹' . number_format((float) $withdrawal['amount_requested'], 2) . ' was rejected. ' . trim((string) $adminComment),
                    'danger');
            }

            return redirect()->back()->with('success', $message);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to process request: ' . $e->getMessage());
        }
    }

    /**
     * Marks a processing withdrawal as completed, saves transaction details & screenshot, and sends an email.
     */
    public function completeWithdrawal($id)
    {
        $adminId = $this->session->get('user_id');

        // Check if the request is a POST submission
        if (!$this->request->is('post')) {
            return redirect()->back()->with('error', 'Invalid request method.');
        }

        // Set validation rules
        $validationRules = [
            'amount_released' => 'required|numeric',
            'payment_method'  => 'required|in_list[Bank Transfer,IMPS,NEFT,Cheque,CC EMI]',
            'transaction_id'  => 'required',
            'screenshot'      => 'uploaded[screenshot]|is_image[screenshot]|max_size[screenshot,2048]|ext_in[screenshot,png,jpg,jpeg]'
        ];

        if (!$this->validate($validationRules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Fetch the withdrawal record with user info
        $withdrawal = $this->withdrawalModel
            ->select('withdrawals.*, users.email, users.first_name, users.last_name')
            ->join('users', 'users.id = withdrawals.user_id')
            ->find($id);

        if (!$withdrawal || $withdrawal['status'] !== 'processing') {
            return redirect()->back()->with('error', 'Invalid withdrawal request or it is not in processing state.');
        }

        // Pay into the account the member chose on the request — never a
        // default that may have changed since.
        $userBankModel = new \App\Models\UserBankModel();
        $defaultBank = $userBankModel->accountForWithdrawal($withdrawal);

        $bankName = $defaultBank ? $defaultBank['bankname'] : 'Unknown Bank';
        $bankAccount = $defaultBank ? $defaultBank['accountnumber'] : 'Unknown Account';

        // Handle File Upload
        $file = $this->request->getFile('screenshot');
        $fileName = '';

        if ($file->isValid() && !$file->hasMoved()) {
            $fileName = $file->getRandomName();
            // Move file to public/uploads/withdrawals
            // Ensure this folder exists and is writable in your project directory
            $file->move(FCPATH . 'uploads/withdrawals', $fileName);
        } else {
            return redirect()->back()->with('error', 'Failed to upload the screenshot.');
        }

        // Prepare data to update
        $data = [
            'amount_released' => $this->request->getPost('amount_released'),
            'payment_method'  => $this->request->getPost('payment_method'),
            'transaction_id'  => $this->request->getPost('transaction_id'),
            'screenshot'      => $fileName,
            'bankname'        => $bankName,
            'bankaccount'     => $bankAccount,
            'status'          => 'completed',
            'serviced_by'     => $adminId,
            'serviced_at'     => date('Y-m-d H:i:s')
        ];

        // Update the withdrawal record
        $this->withdrawalModel->update($id, $data);

        $this->notifyWithdrawal((int) $withdrawal['user_id'], (int) $id, 'completed',
            'Withdrawal completed',
            'Your withdrawal of ₹' . number_format((float) $data['amount_released'], 2) . ' has been transferred successfully. Transaction ID: ' . $data['transaction_id'] . '.',
            'success');

        // Re-fetch withdrawal directly to guarantee all columns including
        // income_ids and adjusted_against_creditnote are available as a plain array
        $withdrawalFull = $this->withdrawalModel->find($id);

        // --- UPDATE INCOME RECORDS ---
        // The total settled amount = cash released + any CN adjustment.
        // Distribute smallest-first: fully covered records → 'withdrawn',
        // the first partially-covered record → 'part_payment' with amount_withdrawn set,
        // records not reached → left as-is (onhold).
        $incomeIds = !empty($withdrawalFull['income_ids']) ? json_decode($withdrawalFull['income_ids'], true) : [];

        if (!empty($incomeIds)) {
            $rawIncomes = $this->incomeModel->whereIn('id', $incomeIds)->findAll();

            // Normalise to arrays and sort ascending by income_amount (smallest first)
            $incomes = array_map(fn($row) => (array) $row, $rawIncomes);
            usort($incomes, fn($a, $b) => $a['income_amount'] <=> $b['income_amount']);

            // Work in integer cents to avoid floating-point precision issues
            // Total settled = bank transfer + CN adjustment
            // TDS withheld is part of what the income settled, so a full
            // approval settles the whole requested amount; a part payment only
            // what was actually released + adjusted.
            $isPartPayment = stripos((string) ($withdrawalFull['comments'] ?? ''), 'Part payment of') !== false;
            $totalSettledCents = (int) round(
                ($isPartPayment
                    ? (float) $withdrawalFull['amount_released'] + (float) ($withdrawalFull['adjusted_against_creditnote'] ?? 0)
                    : (float) $withdrawalFull['amount_requested']) * 100
            );

            $remainingCents = $totalSettledCents;

            foreach ($incomes as $inc) {
                $incCents = (int) round((float) $inc['income_amount'] * 100);

                if ($remainingCents >= $incCents) {
                    // Fully covers this record
                    $this->withdrawalModel->db->table('incomes')
                        ->where('id', $inc['id'])
                        ->set('status', 'withdrawn')
                        ->set('amount_withdrawn', $inc['income_amount'])
                        ->update();
                    $remainingCents -= $incCents;

                } elseif ($remainingCents > 0) {
                    // Partially covers this record — mark part_payment with exact remainder
                    $this->withdrawalModel->db->table('incomes')
                        ->where('id', $inc['id'])
                        ->set('status', 'part_payment')
                        ->set('amount_withdrawn', round($remainingCents / 100, 2))
                        ->update();
                    $remainingCents = 0;

                }
                // remainingCents === 0 → leave record as onhold, no update needed
            }
        }

        // --- ENHANCED EMAIL LOGIC ---
        $email = \Config\Services::email();
        $email->setTo($withdrawal['email']);
        $email->setSubject('Your Withdrawal Request has been Completed');
        
        $adjustedAmount = (float)($withdrawal['adjusted_against_creditnote'] ?? 0);
        
        $message = "Dear " . esc($withdrawal['first_name']) . ",\n\n";
        $message .= "Great news! Your withdrawal request has been successfully processed.\n\n";
        $message .= "Transaction Summary:\n";
        $message .= "- Requested Amount: ₹" . number_format($withdrawal['amount_requested'], 2) . "\n";
        
        // Show Credit Note adjustments if any
        if ($adjustedAmount > 0) {
            $message .= "- Adjusted against Credit Notes: ₹" . number_format($adjustedAmount, 2) . "\n";
        }
        
        $message .= "- Amount Transferred: ₹" . number_format($data['amount_released'], 2) . "\n";
        $message .= "- Transfer To: " . esc($data['bankname']) . " (A/c: " . esc($data['bankaccount']) . ")\n";
        $message .= "- Payment Method: " . esc($data['payment_method']) . "\n";
        
        if ($data['payment_method'] === 'Cheque') {
            $message .= "- Cheque No: " . esc($data['transaction_id']) . "\n\n";
        } else {
            $message .= "- Transaction ID / UTR: " . esc($data['transaction_id']) . "\n\n";
        }
        
        $message .= "The payment has been transferred to your account successfully. If you have any questions, please contact our support team.\n\n";
        $message .= "Thank you!";

        $email->setMessage($message);

        // Attempt to send the email (non-blocking if it fails, but logs could be useful)
        if (!$email->send()) {
            log_message('error', 'Failed to send completion email to ' . $withdrawal['email']);
            return redirect()->back()->with('success', 'Withdrawal completed, but there was an issue sending the notification email.');
        }

        return redirect()->back()->with('success', 'Withdrawal marked as completed and user has been notified successfully.');
    }

    /**
     * Downloads a PDF receipt containing all details of a completed withdrawal
     * @param int $id The withdrawal ID
     */
    public function downloadPdf($id)
    {
        // 1. Fetch withdrawal with user details
        $withdrawal = $this->withdrawalModel
            ->select('withdrawals.*, users.first_name, users.last_name, users.email')
            ->join('users', 'users.id = withdrawals.user_id')
            ->find($id);

        if (!$withdrawal || $withdrawal['status'] !== 'completed') {
            return redirect()->back()->with('error', 'Completed withdrawal record not found.');
        }
        if (!$this->assertCanAccessWithdrawal($withdrawal)) {
            return redirect()->back()->with('error', 'That withdrawal is not yours.');
        }

        // 2. Fetch associated incomes securely casted to arrays, with generating user details
        $incomes = [];
        if (!empty($withdrawal['income_ids'])) {
            $incomeIds = json_decode($withdrawal['income_ids'], true);
            if (is_array($incomeIds) && count($incomeIds) > 0) {
                // Join payments and users to get the generating user's details
                $rawIncomes = $this->incomeModel
                    ->select('incomes.*, payments.payment_date, payments.sale_id, payments.sold_units, payments.amount_billed, payments.broker_investor, users.first_name AS gen_first_name, users.last_name AS gen_last_name, users.email AS gen_email, users.ref_code AS gen_ref_code')
                    ->join('payments', 'payments.id = incomes.payment_id', 'left')
                    ->join('users', 'users.id = payments.id_user', 'left')
                    ->whereIn('incomes.id', $incomeIds)
                    ->findAll();
                    
                foreach ($rawIncomes as $inc) {
                    $incArr = (array) $inc; // Safely cast stdClass to array
                    
                    // Replace payment_id with sale_id so it displays correctly anywhere it's used
                    if (!empty($incArr['sale_id'])) {
                        $incArr['payment_id'] = $incArr['sale_id'];
                    }

                    $incomes[] = $incArr;
                }
            }
        }

        // Section label and threshold for the TDS line, from the same service as
        // the approval popup and the invoice.
        $tax = (new \App\Services\CommissionTaxService())->computeForUser(
            max(0.0, (float) $withdrawal['amount_requested'] - (float) ($withdrawal['adjusted_against_creditnote'] ?? 0)),
            (int) $withdrawal['user_id'],
            (float) $withdrawal['amount_requested']
        );

        $data = [
            'withdrawal'   => $withdrawal,
            'incomes'      => $incomes,
            // The authoritative tax breakdown — the SAME engine and figures the
            // invoice uses, so the receipt's TDS line matches it exactly instead
            // of being back-derived from amount_released (which produced a
            // nonsense rate like 600% when that column held bad data).
            'tax'          => $tax,
            'tdsSection'   => $tax['tds_section'] ?? '194H',
            'tdsThreshold' => $tax['tds_threshold'] ?? 20000,
        ];

        // 3. Generate PDF using Dompdf
        // IMPORTANT: Ensure 'dompdf/dompdf' is installed via Composer
        if (!class_exists('\Dompdf\Dompdf')) {
            return redirect()->back()->with('error', 'PDF library (Dompdf) is not installed. Please run: composer require dompdf/dompdf');
        }

        $dompdf = new \Dompdf\Dompdf();
        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans'); // <-- Changed this to DejaVu Sans
        $dompdf->setOptions($options);

        // Load HTML template
        $html = view('withdrawals/pdf_receipt', $data);
        $dompdf->loadHtml($html);
        
        // Setup paper size and orientation
        $dompdf->setPaper('A4', 'portrait');
        
        // Render the HTML as PDF
        $dompdf->render();
        
        // Output the generated PDF to Browser
        $fileName = 'Withdrawal_Receipt_WTH-' . str_pad($withdrawal['id'], 6, '0', STR_PAD_LEFT) . '.pdf';
        $dompdf->stream($fileName, ['Attachment' => true]);
    }

    /**
     * Generates and streams a PDF invoice for any withdrawal request (pending/processing/completed).
     * Used by the "Download Invoice" button on the pending withdrawals list.
     *
     * @param int $id The withdrawal ID
     */
    public function generateInvoicePdf($id)
    {
        // 1. Fetch withdrawal with user details — no status restriction
        $withdrawal = $this->withdrawalModel
            ->select('withdrawals.*, users.first_name, users.last_name, users.email, users.ref_code, users.mobile AS user_mobile, users.pancard AS user_pancard, users.address AS user_address, users.city AS user_city, users.state AS user_state, users.pincode AS user_pincode')
            ->join('users', 'users.id = withdrawals.user_id')
            ->where('withdrawals.id', $id)
            ->first();

        if (!$withdrawal) {
            return redirect()->back()->with('error', 'Withdrawal record not found.');
        }
        if (!$this->assertCanAccessWithdrawal($withdrawal)) {
            return redirect()->back()->with('error', 'That withdrawal is not yours.');
        }

        // 2. Compute per-user invoice sequence number.
        //    Count how many withdrawals this user has with an ID <= current one,
        //    giving each user their own 0001-based series.
        $userInvoiceSeq = $this->withdrawalModel
            ->where('user_id', $withdrawal['user_id'])
            ->where('id <=', $id)
            ->countAllResults();

        $invoiceNumber = $withdrawal['ref_code'] . '-' . str_pad($userInvoiceSeq, 4, '0', STR_PAD_LEFT);

        // 3. The account this request was paid into
        $userBankModel = new \App\Models\UserBankModel();
        $defaultBank = $userBankModel->accountForWithdrawal($withdrawal);

        $bankName          = $defaultBank ? $defaultBank['bankname']      : null;
        $accountNumber     = $defaultBank ? $defaultBank['accountnumber'] : null;
        $bankIfsc          = $defaultBank ? $defaultBank['bankifsc']      : null;
        $accountHolderName = $defaultBank ? $defaultBank['accountname']   : null;

        // 4. Fetch user's GST registration details (null if not GST registered)
        $userGstModel = new \App\Models\UserGstModel();
        $gstRecord    = $userGstModel->getByUser($withdrawal['user_id']);

        // 5. Fetch associated income records
        $incomes = [];
        if (!empty($withdrawal['income_ids'])) {
            $incomeIds = json_decode($withdrawal['income_ids'], true);
            if (is_array($incomeIds) && count($incomeIds) > 0) {
                $rawIncomes = $this->incomeModel
                    ->select('incomes.*, payments.payment_date, payments.sale_id, payments.sold_units, payments.amount_billed, payments.broker_investor, users.first_name AS gen_first_name, users.last_name AS gen_last_name, users.email AS gen_email, users.ref_code AS gen_ref_code')
                    ->join('payments', 'payments.id = incomes.payment_id', 'left')
                    ->join('users',    'users.id = payments.id_user',      'left')
                    ->whereIn('incomes.id', $incomeIds)
                    ->findAll();

                foreach ($rawIncomes as $inc) {
                    $incArr = (array) $inc;
                    if (!empty($incArr['sale_id'])) {
                        $incArr['payment_id'] = $incArr['sale_id'];
                    }
                    $incomes[] = $incArr;
                }
            }
        }

        // 6. Check Dompdf is available
        if (!class_exists('\Dompdf\Dompdf')) {
            return redirect()->back()->with('error', 'PDF library (Dompdf) is not installed. Please run: composer require dompdf/dompdf');
        }

        // 6b. Commission tax breakdown — single source of truth (CommissionTaxService):
        //     GST-inclusive back-calc for GST-registered companies, TDS from the
        //     settings-menu tds_payable rate for everyone (no more hardcoded 10%).
        $commissionBase = (float) ($withdrawal['amount_requested'] ?? 0)
                        - (float) ($withdrawal['adjusted_against_creditnote'] ?? 0);
        $tax = (new \App\Services\CommissionTaxService())
            ->computeForUser(max(0.0, $commissionBase), (int) $withdrawal['user_id'], (float) ($withdrawal['amount_requested'] ?? 0));

        // 7. Render HTML view
        $html = view('withdrawals/pdfreceipt', [
            'withdrawal'        => $withdrawal,
            'incomes'           => $incomes,
            'bankName'          => $bankName,
            'accountNumber'     => $accountNumber,
            'bankIfsc'          => $bankIfsc,
            'accountHolderName' => $accountHolderName,
            'invoiceNumber'     => $invoiceNumber,
            'gstRecord'         => $gstRecord,   // null if user is not GST registered
            'tax'               => $tax,
        ]);

        // 8. Generate PDF with Dompdf
        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new \Dompdf\Dompdf();
        $dompdf->setOptions($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $fileName = 'Invoice_' . $invoiceNumber . '.pdf';
        $dompdf->stream($fileName, ['Attachment' => true]);
    }

    /**
     * Find a combination of income records that exactly sums up to the requested amount.
     * Uses cents (integer) to prevent floating-point calculation errors.
     */
    private function findExactIncomeMatch(array $incomes, float $targetAmount)
    {
        $targetInCents = (int) round($targetAmount * 100);
        $items = [];
        
        foreach ($incomes as $inc) {
            $incArr = (array) $inc; // Safely cast stdClass to array
            $items[] = [
                'id'       => $incArr['id'],
                'amount'   => (int) round((float) $incArr['income_amount'] * 100),
                'original' => $inc
            ];
        }

        // Sort descending to optimize the backtracking algorithm (finds combinations faster)
        usort($items, function($a, $b) {
            return $b['amount'] <=> $a['amount'];
        });

        $result = [];
        if ($this->subsetSum($items, $targetInCents, 0, [], $result)) {
            $matchedRecords = [];
            foreach ($result as $item) {
                $matchedRecords[] = $item['original'];
            }
            return $matchedRecords;
        }

        return false;
    }

    private function subsetSum(array $items, int $target, int $currentIndex, array $currentPath, array &$result): bool
    {
        if ($target === 0) {
            $result = $currentPath;
            return true;
        }
        if ($target < 0 || $currentIndex >= count($items)) {
            return false;
        }

        $currentPath[] = $items[$currentIndex];
        if ($this->subsetSum($items, $target - $items[$currentIndex]['amount'], $currentIndex + 1, $currentPath, $result)) {
            return true;
        }

        array_pop($currentPath);
        if ($this->subsetSum($items, $target, $currentIndex + 1, $currentPath, $result)) {
            return true;
        }

        return false;
    }

    /**
     * Count how many withdrawal requests the given user has made in the
     * current calendar month (1st of current month → now), counting only
     * statuses that "stick" — pending, processing, completed.
     *
     * Cancelled/rejected requests are excluded so a user isn't penalised
     * for an admin reversing a request.
     *
     * Used by:
     *   - newWithdrawalRequest()'s hard cap guard
     *   - Optionally, the user dashboard to show "X of N used this month"
     *
     * @param int $userId
     * @return int  Count in [0, ∞). Compare against
     *              self::MAX_WITHDRAWALS_PER_MONTH for the cap.
     */
    public function countWithdrawalsThisMonth(int $userId): int
    {
        $monthStart = date('Y-m-01 00:00:00');
        return (int) $this->withdrawalModel
            ->where('user_id', $userId)
            ->whereIn('status', ['pending', 'processing', 'completed'])
            ->where('requested_at >=', $monthStart)
            ->countAllResults();
    }

    /** The member has opened the page these notices point to — clear the sidebar count. */
    private function clearUnread(string $kindPrefix): void
    {
        try {
            $this->notificationModel->markKindRead((int) session()->get('user_id'), $kindPrefix);
        } catch (\Throwable $e) {
            log_message('error', 'clearUnread failed: ' . $e->getMessage());
        }
    }

    private function notifyWithdrawal(int $userId, int $withdrawalId, string $event, string $title, string $body, string $severity): void
    {
        if ($userId <= 0 || $withdrawalId <= 0) {
            return;
        }

        $this->notificationModel->notifyOnce($userId, [
            'title'    => $title,
            'body'     => $body,
            'kind'     => 'withdrawal',
            'severity' => $severity,
            // Open the list the request is now in, at that request.
            'link'     => \App\Services\NotificationLinkResolver::withdrawal($withdrawalId, $event),
        ], 'withdrawal:' . $withdrawalId . ':' . $event);
    }

    /**
     * Tell the staff who work the queue. $roleIds: 1 admin, 8 first verifier,
     * 9 second verifier. Each event is deduped per withdrawal and user.
     */
    private function notifyWithdrawalAdmins(int $userId, int $withdrawalId, float $amount, string $event = 'submitted', array $roleIds = [1, 8]): void
    {
        $staff = $this->userModel->select('id')
            ->whereIn('role_id', $roleIds)
            ->where('status', 'active')
            ->findAll();
        $requester = $this->userModel->select('first_name, last_name')->find($userId);
        $name = trim(($requester['first_name'] ?? '') . ' ' . ($requester['last_name'] ?? '')) ?: 'A user';
        $approved = $event === 'approved';

        $this->notificationModel->fanOutToUsers(
            array_map(static fn($row) => (int) $row['id'], $staff),
            [
                'title'    => $approved ? 'Withdrawal awaiting completion' : 'New withdrawal request',
                'body'     => $approved
                    ? $name . "'s withdrawal of ₹" . number_format($amount, 2) . ' was approved and is ready to be completed.'
                    : $name . ' requested a withdrawal of ₹' . number_format($amount, 2) . '. Please review it.',
                'kind'     => 'withdrawal',
                'severity' => 'warning',
                'link'     => site_url($approved ? 'withdrawals/approved' : 'withdrawals/pending'),
            ],
            static fn(int $staffId) => 'withdrawal:' . $withdrawalId . ':' . $event . ':staff:' . $staffId
        );
    }
}
