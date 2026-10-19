<?php

namespace App\Controllers;

use App\Models\WithdrawalModel;
use App\Models\UserModel;
use App\Models\IncomeModel;
use CodeIgniter\Controller;

class WithdrawalController extends BaseController
{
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

    /**
     * @var \CodeIgniter\Session\Session
     */
    protected $session;

    public function __construct()
    {
        $this->withdrawalModel = new WithdrawalModel();
        $this->userModel = new UserModel();
        $this->incomeModel = new IncomeModel();
        $this->session = \Config\Services::session();
    }

    /**
     * Displays a list of all withdrawal requests in a datatable.
     */
    public function index()
    {
        $data['withdrawals'] = $this->withdrawalModel
            ->select('withdrawals.*, users.first_name, users.last_name, users.email')
            ->where('withdrawals.status', 'pending')
            ->join('users', 'users.id = withdrawals.user_id')
            ->findAll();

        return view('withdrawals/index', $data);
    }

    /**
     * Displays a list of all withdrawal requests in a datatable.
     */
    public function approvedWithdrawal()
    {
        $withdrawals = $this->withdrawalModel
            ->select('withdrawals.*, (withdrawals.amount_requested - COALESCE(withdrawals.adjusted_against_creditnote, 0)) AS net_payable, users.first_name, users.last_name, users.email, userbank.bankname AS user_bank_name, userbank.accountnumber AS user_bank_account')
            ->join('users', 'users.id = withdrawals.user_id')
            ->join('userbank', 'userbank.id_user = withdrawals.user_id AND userbank.default = 0', 'left')
            ->where('withdrawals.status', 'processing')
            ->findAll();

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
        }
        unset($w);

        $data['withdrawals'] = $withdrawals;

        return view('withdrawals/approved', $data);
    }

    /**
     * Displays a list of all withdrawal requests in a datatable.
     */
    public function completedWithdrawal()
    {
        $data['withdrawals'] = $this->withdrawalModel
            ->select('withdrawals.*, users.first_name, users.last_name, users.email')
            ->where('withdrawals.status', 'completed')
            ->join('users', 'users.id = withdrawals.user_id')
            ->findAll();

        return view('withdrawals/completed', $data);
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

        // Check if the request is a POST submission.
        if ($this->request->getPost()) {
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
            
            if ((float)$amount > ((float)$userTotalIncome - $userWithdrawalDone)) {
                return redirect()->back()->with('error', 'Insufficient funds for this withdrawal.');
            }

            // Extract the IDs of the matched income records to save as JSON
            $matchedIncomeIds = [];
            foreach ($matchingRecords as $matched) {
                $matchedArr = (array) $matched;
                $matchedIncomeIds[] = $matchedArr['id'];
            }

            // Prepare the data to be inserted into the database.
            $data = [
                'user_id' => $userId,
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

                return redirect()->to('/dashboard')->with('success', 'Withdrawal request submitted successfully.');
            } catch (\Exception $e) {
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

        // Fetch user's default bank account securely
        $userBankModel = new \App\Models\UserBankModel();
        $defaultBank = $userBankModel->where('id_user', $withdrawal['user_id'])
                                     ->where('default', '0')
                                     ->first();
                                     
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

        // Fetch user's default bank account securely from backend
        $userBankModel = new \App\Models\UserBankModel();
        $defaultBank = $userBankModel->where('id_user', $withdrawal['user_id'])
                                     ->where('default', '0')
                                     ->first();
                                     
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
            $totalSettledCents = (int) round(
                ((float) $withdrawalFull['amount_released']
                + (float) ($withdrawalFull['adjusted_against_creditnote'] ?? 0)) * 100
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

        $data = [
            'withdrawal' => $withdrawal,
            'incomes' => $incomes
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

        // 2. Compute per-user invoice sequence number.
        //    Count how many withdrawals this user has with an ID <= current one,
        //    giving each user their own 0001-based series.
        $userInvoiceSeq = $this->withdrawalModel
            ->where('user_id', $withdrawal['user_id'])
            ->where('id <=', $id)
            ->countAllResults();

        $invoiceNumber = $withdrawal['ref_code'] . '-' . str_pad($userInvoiceSeq, 4, '0', STR_PAD_LEFT);

        // 3. Fetch user's default bank account
        $userBankModel = new \App\Models\UserBankModel();
        $defaultBank = $userBankModel->where('id_user', $withdrawal['user_id'])
                                     ->where('default', '0')
                                     ->first();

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
}