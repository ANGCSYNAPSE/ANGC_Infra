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
    private const MAX_WITHDRAWALS_PER_MONTH = \App\Services\WithdrawalService::MAX_PER_MONTH;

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
            $requested = \App\Services\WithdrawalService::payableTotal($w);   // an open part payment pays only the part
            $w['payable_total'] = $requested;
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
            $requested = \App\Services\WithdrawalService::payableTotal($w);   // an open part payment pays only the part
            $w['payable_total'] = $requested;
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

    /** The dashboard's withdrawal form. Every rule lives in WithdrawalService, shared with the mobile app. */
    public function newWithdrawalRequest()
    {
        if (!$this->request->is('post')) {
            return redirect()->to('/dashboard');
        }
        $userId = (int) $this->session->get('user_id');
        $amount = $this->request->getPost('withdrawalAmount');
        if (!is_numeric($amount)) {
            return redirect()->back()->withInput()->with('error', 'Enter the amount to withdraw.');
        }

        $res = (new \App\Services\WithdrawalService())->request(
            $userId,
            (float) $amount,
            (int) $this->request->getPost('bank_id'),
            trim((string) $this->request->getPost('withdrawalReason'))
        );
        if (!$res['ok']) {
            return redirect()->back()->withInput()->with('error', $res['message']);
        }

        $this->notifyWithdrawal($userId, $res['id'], 'submitted',
            'Withdrawal request submitted',
            'Your withdrawal request of ₹' . number_format($res['amount'], 2) . ' has been submitted and is pending review.',
            'info');
        $this->notifyWithdrawalAdmins($userId, $res['id'], $res['amount']);

        // wd_submitted drives the confirmation dialog on the dashboard.
        return redirect()->to('/dashboard')
            ->with('success', $res['message'])
            ->with('wd_submitted', ['amount' => $res['amount'], 'id' => $res['id']]);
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

        $this->withdrawalModel->db->transBegin();

        try {
            // Two staff members (or a double click) queue on this row; the second one finds it already processed.
            $withdrawal = \App\Services\WithdrawalService::lockRow($this->withdrawalModel->db, 'withdrawals', 'id', (int) $id);
            if (!$withdrawal || $withdrawal['status'] !== 'pending') {
                throw new \Exception('This request has already been processed.');
            }
            // A set-off can be neither negative, nor more than the request, nor more than the member owes.
            $maxAdjust = min((float) $withdrawal['amount_requested'],
                \App\Services\WithdrawalService::outstandingCreditNote((int) $withdrawal['user_id'], $this->withdrawalModel->db));
            if ($adjustAmount < 0 || $adjustAmount > $maxAdjust + 0.01) {
                throw new \Exception('The credit note adjustment must be between ₹0 and ₹' . number_format($maxAdjust, 2) . '.');
            }
            if ($action === 'part_payment' && $partPaymentAmount + $adjustAmount > (float) $withdrawal['amount_requested'] + 0.01) {
                throw new \Exception('Part payment plus adjustment cannot exceed the requested amount.');
            }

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
                $partNote = "Part payment of ₹" . number_format($partPaymentAmount, 2) . " released by admin. Remaining ₹" . number_format(max(0, (float)$withdrawal['amount_requested'] - $partPaymentAmount - $adjustAmount), 2) . " goes back to the member's balance when this payment is completed.";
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

            if ($this->withdrawalModel->db->transStatus() === false) {
                throw new \Exception("Database transaction failed.");
            }
            $this->withdrawalModel->db->transCommit();

            if (in_array($action, ['approve', 'part_payment'], true) && ($newStatus ?? 'processing') !== 'completed') {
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
        } catch (\Throwable $e) {
            $this->withdrawalModel->db->transRollback();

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

        $released = (float) $this->request->getPost('amount_released');
        $maxRelease = \App\Services\WithdrawalService::payableTotal($withdrawal) - (float) ($withdrawal['adjusted_against_creditnote'] ?? 0);
        if ($released <= 0 || $released > $maxRelease + 0.01) {
            return redirect()->back()->withInput()->with('error',
                'The released amount must be more than ₹0 and at most ₹' . number_format($maxRelease, 2) . '.');
        }

        // Handle File Upload
        $file = $this->request->getFile('screenshot');
        $fileName = '';

        if (!$file->isValid() || $file->hasMoved()) {
            return redirect()->back()->with('error', 'Failed to upload the screenshot.');
        }
        // A payment proof shows account details: it is kept outside the web folder.
        helper('upload');
        $fileName = store_private_upload($file);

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

        // Only one completion can move the request out of "processing".
        $db = $this->withdrawalModel->db;
        $db->transBegin();
        $locked = \App\Services\WithdrawalService::lockRow($db, 'withdrawals', 'id', (int) $id);
        if (!$locked || $locked['status'] !== 'processing' || !$this->withdrawalModel->update($id, $data)) {
            $db->transRollback();

            return redirect()->back()->with('error', 'This request has already been processed.');
        }

        // Re-fetch withdrawaldirectly to guarantee all columns including
        // income_ids and adjusted_against_creditnote are available as a plain array
        $withdrawalFull = $this->withdrawalModel->find($id);

        // --- UPDATE INCOME RECORDS ---
        // A full payout settles every income record of the request (tax held back is part of what they settled).
        // A part payment settles the approved part and returns the rest to the member.
        $returned = 0.0;
        if (\App\Services\WithdrawalService::isOpenPartPayment($locked)) {
            $settled  = \App\Services\WithdrawalService::payableTotal($locked);
            $returned = (new \App\Services\WithdrawalService($db))->settlePartPayment($locked, $settled);
            $this->withdrawalModel->update($id, [
                'amount_requested' => $settled,
                'comments'         => trim((string) $locked['comments']) . "\n\nPart payment settled: ₹" . number_format($returned, 2)
                    . ' of the ₹' . number_format((float) $locked['amount_requested'], 2) . ' requested was returned to balance.',
            ]);
        } else {
            $incomeIds = !empty($withdrawalFull['income_ids']) ? json_decode($withdrawalFull['income_ids'], true) : [];

            if (!empty($incomeIds)) {
                $rawIncomes = $this->incomeModel->whereIn('id', $incomeIds)->findAll();

                // Normalise to arrays and sort ascending by income_amount (smallest first)
                $incomes = array_map(fn($row) => (array) $row, $rawIncomes);
                usort($incomes, fn($a, $b) => $a['income_amount'] <=> $b['income_amount']);

                // Work in integer cents to avoid floating-point precision issues.
                // TDS withheld is part of what the income settled, so a full payout settles the whole requested amount.
                $totalSettledCents = (int) round((float) $withdrawalFull['amount_requested'] * 100);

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
        }

        if ($db->transStatus() === false) {
            $db->transRollback();

            return redirect()->back()->with('error', 'Failed to complete the request. Nothing was changed.');
        }
        $db->transCommit();

        $this->notifyWithdrawal((int) $withdrawal['user_id'], (int) $id, 'completed',
            'Withdrawal completed',
            'Your withdrawal of ₹' . number_format((float) $data['amount_released'], 2) . ' has been transferred successfully. Transaction ID: ' . $data['transaction_id'] . '.'
                . ($returned > 0 ? ' ₹' . number_format($returned, 2) . ' that was not paid is back in your balance.' : ''),
            'success');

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
        if ($returned > 0) {
            $message .= "- Returned to your balance: ₹" . number_format($returned, 2) . "\n";
        }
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
        $withdrawal['amount_requested'] = \App\Services\WithdrawalService::payableTotal($withdrawal);   // an open part payment is invoiced for the part
        $commissionBase = (float) $withdrawal['amount_requested'] - (float) ($withdrawal['adjusted_against_creditnote'] ?? 0);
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

    /** Requests this calendar month that count against the limit. */
    public function countWithdrawalsThisMonth(int $userId): int
    {
        return \App\Services\WithdrawalService::countThisMonth($userId);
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
