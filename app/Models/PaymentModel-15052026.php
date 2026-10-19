<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table = 'payments';
    protected $primaryKey = 'id';
    protected $allowedFields = [
            'id_user', 
            'sale_id', 
            'project_id', 
            'broker_investor', 
            'sold_units',
            'payment_date', 
            'amount_billed', 
            'amount_paid', 
            'payment_method', 
            'payment_pic',
            'balance', 
            'transaction_id', 
            'sponsor_id',
            'status',
            'notes', 'coupon_applied_amount', 'is_coupon', 'coupon_adjusted_amount',
            'tds_percentage', 
            'tds_amount', 'tds_status', 'tds_challan_no', 'tds_payment_date', 'rejection_reason',
            'tds_challan_file', 'tds_receipt_file',
        ];

    // Automatically set created_at and updated_at timestamps
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';


    /**
     * Fetches all Data to check if Investor or Broker Payment.
     *
     * @param int $sale_id The Sales ID
     * @return array An array containing An array containing broker or investor.
     */
    public function getBrokerInvestor(string $sale_id): array
    {
        // Get all payments for the specified user
        $payments = $this->where('sale_id', $sale_id)
                        ->first();

        // Return all the data in a single array
        return [
            'bi' => $payments['broker_investor']
        ];
    }

    /**
     * Find All Approved Payments - Fetched by Admin
     * Excludes:
     *   - 'New'      → these are still in the verification queue
     *   - 'Pending'  → these are in-flight gateway rows (Razorpay) that
     *                  the user hasn't completed yet; not real payments
     */
    public function findAllPayments(){
        // Get all payments for the specified user
        $payments = $this->select('payments.*, users.first_name, users.last_name, users.ref_code, users.email, users.broker_investor as broinv, projects.project_name, projects.id as pid')
                        ->join('users', 'payments.id_user = users.id')
                        ->join('projects', 'payments.project_id = projects.id')
                        ->where('payments.status !=', 'New')
                        ->where('payments.status !=', 'Pending')
                        ->findAll();
        // $lastQuery = $this->getLastQuery();
        // var_dump($lastQuery); exit();
        return $payments;
    }

    /**
     * Find All Approved Payments - Fetched by Admin
     */
    public function findAllRejectPayments(){
        // Get all payments for the specified user
        $payments = $this->select('payments.*, users.first_name, users.last_name, users.ref_code, users.broker_investor as broinv, projects.project_name, projects.id as pid')
                        ->join('users', 'payments.id_user = users.id')
                        ->join('projects', 'payments.project_id = projects.id')
                        ->where('payments.status', 'Rejected')
                        ->findAll();
        return $payments;
    }

    /**
     * Find All Part Payments - Fetched by Admin
     */
    public function findAllPartPayments(){
        // Get all payments for the specified user
        $payments = $this->select('payments.*, users.first_name, users.last_name, users.ref_code, users.broker_investor as broinv, projects.project_name, projects.id as pid')
                        ->join('users', 'payments.id_user = users.id')
                        ->join('projects', 'payments.project_id = projects.id')
                        ->where('payments.status', 'Part')
                        ->findAll();
        return $payments;
    }

    /**
     * Find All New Payments - Fetched by Admin
     */
    public function findAllNewPayments(){
        // Get all payments for the specified user
        $payments = $this->select('payments.*, users.first_name, users.last_name, users.ref_code, users.broker_investor as broinv, projects.project_name, projects.id as pid')
                        ->join('users', 'payments.id_user = users.id')
                        ->join('projects', 'payments.project_id = projects.id')
                        ->where('payments.status', 'New')
                        ->findAll();
        return $payments;
    }

    /**
     * Find All Payments - Fetched by User
     * Excludes 'Pending' (in-flight gateway rows that haven't been completed).
     */
    public function findAllUserPayments($userid = null){
        // Get all payments for the specified user
        $payments = $this->select('payments.*, CAST(payments.created_at AS DATE) as created_date, users.first_name, users.last_name, users.ref_code, users.broker_investor as broinv, projects.project_name, projects.id as pid')
                        ->join('users', 'payments.id_user = users.id')
                        ->join('projects', 'payments.project_id = projects.id')
                        ->where('id_user', $userid)
                        ->where('payments.status !=', 'Pending')
                        ->findAll();
        
        return $payments; 
    }

    /**
     * Fild All payemnts
     */
    public function findAllSoldProperties() {
        //get all payemnts for selected project
        $payments = $this->select('payments.*, CAST(payments.created_at AS DATE) as created_date, users.first_name, users.last_name, users.ref_code, users.broker_investor as broinv, projects.project_name, projects.id as pid')
                        ->join('users', 'payments.id_user = users.id')
                        ->join('projects', 'payments.project_id = projects.id')
                        ->where('payments.is_coupon', 0)
                        ->where('payments.sold_units > 0')
                        ->where('payments.status', 'Approved')
                        ->findAll();
        
        return $payments; 
    }

    /**
     * Fetches all Data for single Investor Payment.
     *
     * @param int $sale_id The Sales ID
     * @return array An array containing payments, grand total, and today's total.
     */
    public function getInvestorSalesData(string $sale_id): array
    {
        // Get all payments for the specified user
        $payments = $this->select('payments.*,
                                   users.first_name, users.last_name, users.email, users.mobile,
                                   users.ref_code, users.sponsor_id, users.aadhar, users.pancard,
                                   users.address, users.city, users.state, users.pincode, users.country,
                                   users.broker_investor as broinv,
                                   projects.project_name, projects.id as pid')
                        ->join('users',    'payments.id_user = users.id')
                        ->join('projects', 'payments.project_id = projects.id')
                        ->where('sale_id', $sale_id)
                        ->first();

        return [
            'payments' => $payments
        ];
    }

    /**
     * Fetches all Data for single Broker Payment.
     *
     * @param int $sale_id The Sales ID
     * @return array An array containing payments, grand total, and today's total.
     */
    public function getBrokerSalesData(string $sale_id): array
    {
        // Get all payments for the specified user
        $payments = $this->select('payments.*,
                                   users.first_name, users.last_name, users.email, users.mobile,
                                   users.ref_code, users.sponsor_id, users.aadhar, users.pancard,
                                   users.address, users.city, users.state, users.pincode, users.country,
                                   users.broker_investor as broinv,
                                   projects.project_name, projects.id as pid')
                        ->join('users',    'payments.id_user = users.id')
                        ->join('projects', 'payments.project_id = projects.id')
                        ->where('sale_id', $sale_id)
                        ->first();

        return [
            'payments' => $payments
        ];
    }

    /**
     * Fetches all payments for a user and calculates totals.
     *
     * @param int $id_user The user's ID.
     * @return array An array containing payments, grand total, and today's total.
     */
    public function getUserPaymentsAndTotals(int $id_user): array
    {
        // Get all payments for the specified user
        $payments = $this->where('id_user', $id_user)
                         ->findAll();

        // Calculate the grand total for the user
        $grandTotalResult = $this->selectSum('amount_paid')
                                ->where('id_user', $id_user)
                                ->get()
                                ->getRow();
        $grandTotal = $grandTotalResult->amount ?? 0;

        // Calculate the total for today's payments using the database date function
        $today = date('Y-m-d');
        $todayTotalResult = $this->selectSum('amount_paid')
                                ->where('id_user', $id_user)
                                ->where('DATE(created_at)', $today)
                                ->get()
                                ->getRow();
        $todayTotal = $todayTotalResult->amount ?? 0;

        // Return all the data in a single array
        return [
            'payments' => $payments,
            'grand_total' => $grandTotal,
            'today_total' => $todayTotal
        ];
    }

    /**
     * Fetches all payments for a user and calculates totals.
     *
     * @param int $id_user The user's ID.
     * @return array An array containing payments, grand total, and today's total.
     */
    public function getUserTotal(int $id_user): array
    {

        // Calculate the grand total for the user
        $grandTotalResult = $this->selectSum('amount_paid')
                                ->where('id_user', $id_user)
                                ->where('status', 'approved')
                                ->get()
                                ->getRow();
        $grandTotal = $grandTotalResult->amount_paid ?? 0;

        // Calculate the total for today's payments using the database date function
        $today = date('Y-m-d');
        $todayTotalResult = $this->selectSum('amount_paid')
                                ->where('id_user', $id_user)
                                ->where('DATE(created_at)', $today)
                                ->where('status', 'approved')
                                ->get()
                                ->getRow();
        $todayTotal = $todayTotalResult->amount_paid ?? 0;

        // Return all the data in a single array
        return [
            'grand_total' => $grandTotal,
            'today_total' => $todayTotal
        ];
    }

    /**
     * Fetches all payments for a user and calculates totals.
     *
     * @param 
     * @return array An array containing payments, grand total, and today's total.
     */
    public function getTotalReceived(): array
    {

        // Calculate the grand total for verified payment for all users
        $grandTotalResult = $this->selectSum('amount_paid')
                                ->where('is_coupon', '0')
                                ->where('status', 'Approved')
                                ->orWhere('status', 'Part')
                                ->get()
                                ->getRow();
        
        // $lastQuery = $this->db->getLastQuery();
        // // You can cast it to string to get the SQL
        // var_dump($lastQuery); exit();


        $grandTotal = $grandTotalResult->amount_paid ?? 0;

        // Calculate the grand total for unverified for all users
        $grandTotalUnVfResult = $this->selectSum('amount_paid')
                                // ->where('is_coupon', '0')
                                ->where('status', 'New')
                                ->get()
                                ->getRow();
        // var_dump($grandTotalResult);exit();
        $grandTotalUnVf = $grandTotalUnVfResult->amount_paid ?? 0;

        // Calculate the total for today's payments using the database date function
        $today = date('Y-m-d');
        $todayTotalResult = $this->selectSum('amount_paid')
                                ->where('DATE(created_at)', $today)
                                // ->where('is_coupon', '0')
                                ->where('status', 'Approved')
                                ->orwhere('status', 'Part')
                                ->get()
                                ->getRow();
        $todayTotal = $todayTotalResult->amount_paid ?? 0;
        // // Get the last executed query
        // $lastQuery = $this->db->getLastQuery();
        // // You can cast it to string to get the SQL
        // echo (string) $lastQuery;
        // var_dump($todayTotal);exit();

        // Return all the data in a single array
        return [
            'grand_total' => $grandTotal,
            'today_total' => $todayTotal,
            'unverified_total' =>  $grandTotalUnVf
        ];
    }

    /**
     * Fetches all payments for a user and calculates totals.
     *
     * @param int $unserid
     * @return array An array containing payments, grand total, and today's total.
     */
    public function getTotalUserReceived(int $id_user): array
    {

        // Calculate the grand total for selected users
        $grandTotalResult = $this->selectSum('amount_paid')
                                ->where('id_user', $id_user)
                                ->where('status', 'Approved')
                                ->get()
                                ->getRow();
        // var_dump($grandTotalResult);exit();
        $grandTotal = $grandTotalResult->amount_paid ?? 0;

        // Calculate the grand total for unverified for selected users
        $grandTotalUnVfResult = $this->selectSum('amount_paid')
                                ->where('status', 'New')
                                ->where('id_user', $id_user)
                                ->get()
                                ->getRow();
        // var_dump($grandTotalResult);exit();
        $grandTotalUnVf = $grandTotalUnVfResult->amount_paid ?? 0;

        // Calculate the total for today's payments using the database date function
        $today = date('Y-m-d');
        $todayTotalResult = $this->selectSum('amount_paid')
                                ->where('id_user', $id_user)
                                ->where('status', 'Approved')
                                ->where('DATE(created_at)', $today)
                                ->get()
                                ->getRow();
        $todayTotal = $todayTotalResult->amount_paid ?? 0;

        // Return all the data in a single array
        return [
            'grand_total' => $grandTotal,
            'today_total' => $todayTotal,
            'unverified_total' =>  $grandTotalUnVf
        ];
    }

    /**
     * Fetches all payments for a user and calculates totals.
     *
     * @param 
     * @return array An array containing total Sold & Today Sold units.
     */
    public function getTotalSold(): array
    {

        // Calculate the grand total for all users
        $grandTotalResult = $this->selectSum('sold_units')
                                ->where('status', 'Approved')
                                ->get()
                                ->getRow();
        
        $grandTotal = $grandTotalResult->sold_units ?? 0;

        // Calculate the grand total for unverified for selected users
        $grandTotalUnVfResult = $this->selectSum('sold_units')
                                ->where('status', 'New')
                                ->get()
                                ->getRow();
        $grandTotalUnVf = $grandTotalUnVfResult->sold_units ?? 0;

        // Calculate the total for today's payments using the database date function
        $today = date('Y-m-d');
        $todayTotalResult = $this->selectSum('sold_units')
                                ->where('DATE(created_at)', $today)
                                ->where('status', 'Approved')
                                ->where('status', 'Approved')
                                ->get()
                                ->getRow();
        $todayTotal = $todayTotalResult->sold_units ?? 0;

        // Return all the data in a single array
        $data = [
            'total_sold' => $grandTotal,
            'today_sold' => $todayTotal,
            'unverified_sale' =>  $grandTotalUnVf
        ];
        // var_dump($data);exit();
        return $data;
    }

    /**
     * Fetches all Units Sold for a user 
     *
     * @param 
     * @return array An array containing total Sold & Today Sold units.
     */
    public function userTotalSold(int $id_user): array
    {

        // Calculate the grand total for all users
        $grandTotalResult = $this->selectSum('sold_units')
                                ->where('id_user', $id_user)
                                ->where('status', 'Approved')
                                ->get()
                                ->getRow();
        // var_dump($grandTotalResult);exit();
        $grandTotal = $grandTotalResult->sold_units ?? 0;

         // Calculate the grand total for unverified for selected users
        $grandTotalUnVfResult = $this->selectSum('sold_units')
                                ->where('status', 'New')
                                ->where('id_user', $id_user)
                                ->get()
                                ->getRow();
        $grandTotalUnVf = $grandTotalUnVfResult->sold_units ?? 0;

        // Calculate the total for today's payments using the database date function
        $today = date('Y-m-d');
        $todayTotalResult = $this->selectSum('sold_units')
                                ->where('id_user', $id_user)
                                ->where('DATE(created_at)', $today)
                                ->where('status', 'Approved')
                                ->get()
                                ->getRow();
        $todayTotal = $todayTotalResult->sold_units ?? 0;

        // Return all the data in a single array
        return [
            'total_sold' => $grandTotal,
            'today_sold' => $todayTotal,
            'unverified_sale' =>  $grandTotalUnVf
        ];
    }

    /**
     * Gets the total amount paid with an 'Approved' status by a user today.
     *
     * @param int $userId The ID of the user.
     * @return float The total amount paid today. Returns 0 if no payments are found.
     */
    public function getTotalPaidToday(int $userId): float
    {
        // Use the Query Builder to construct the query.
        $total = $this->builder()
                      // Select the sum of the 'amount_paid' column
                      ->selectSum('amount_paid')
                      // Filter by the user ID, which is 'id_user' in your table
                      ->where('id_user', $userId)
                      // Only count payments with an 'Approved' status
                      ->where('status', 'Approved')
                      // Ensure the payment's date matches the current date.
                      // DATE(created_at) extracts just the date part.
                      // CURDATE() returns the current date.
                      ->where("DATE(created_at) = CURDATE()")
                      // Get the single row result as an array
                      ->get()
                      ->getRowArray();

        // The query returns a single row with a key like 'amount_paid'.
        // If no records are found, the sum will be null.
        // The ?? 0 operator handles this, ensuring a float is always returned.
        return (float)($total['amount_paid'] ?? 0);
    }


    /**
     * Calculates and distributes a multi-level pass-up bonus based on a rank differential
     * up the sponsorship chain. The bonus for a user is paid based on the difference between
     * their rank percentage and the last downline user who was paid a bonus.
     *
     * @param int $paymentId The ID of the payment from the `payments` table.
     * @return bool Returns true on successful bonus distribution, false otherwise.
     */
    public function calculatePassUpBonus(int $paymentId): bool 
    {
        // Start a database transaction to ensure all bonus payments are atomic.
        $this->db->transBegin();

        try {
            // 1. Get the details of the payment.
            $payment = $this->db->table('payments')
                               ->where('id', $paymentId)
                               ->get()
                               ->getRow();

            if (!$payment) {
                log_message('error', "Payment with ID {$paymentId} not found.");
                $this->db->transRollback();
                return false;
            }

            // 2. Get the paying user's details to start the upline chain.
            $payingUser = $this->db->table('users')
                                   ->where('id', $payment->id_user)
                                   ->get()
                                   ->getRow();

            if (!$payingUser) {
                log_message('error', "User with ID {$payment->id_user} not found.");
                $this->db->transRollback();
                return false;
            }

            // 3. Skip the immediate direct upline (the paying user's sponsor).
            $firstUplineUser = $this->db->table('users')
                                        ->where('ref_code', $payingUser->sponsor_id)
                                        ->get()
                                        ->getRow();
            // var_dump($firstUplineUser); exit();
            if (!$firstUplineUser) {
                // If there is no sponsor, there is no upline to pay, so we exit.
                $this->db->transCommit();
                return true;
            }

            // 4. Initialize the baseline rank value with the *first upline's* rank.
            // This is the percentage the next upline must exceed to get a bonus.
            $lastBonusRecipientRankValue = $this->getRankValueForUser($firstUplineUser->id);
            $downlineSponsorId = $firstUplineUser->sponsor_id;

            // Loop up the sponsorship chain starting from the second upline.
            while ($downlineSponsorId) {
                // Get the current upline user based on the downline's sponsor_id.
                $uplineUser = $this->db->table('users')
                                       ->where('ref_code', $downlineSponsorId)
                                       ->get()
                                       ->getRow();

                if (!$uplineUser) {
                    // No more upline users, so we can stop.
                    break;
                }
                
                // Get the rank value for the current upline user.
                $uplineRankValue = $this->getRankValueForUser($uplineUser->id);
                
                // Check if the current upline user has a higher rank than the last bonus recipient.
                // The bonus chain only continues when a bonus is successfully paid out.
                if ($uplineRankValue > $lastBonusRecipientRankValue) {
                    // 5. Calculate the bonus amount based on the rank differential.
                    $bonusPercentage = ($uplineRankValue - $lastBonusRecipientRankValue) / 100;
                    $bonusAmount = (float)$payment->amount_paid * (float)$bonusPercentage;

                    // 6. Update the upline user's Total Income in the `users` table.
                    $this->db->table('users')
                             ->where('id', $uplineUser->id)
                             ->set('total_income', 'total_income + ' . (float)$bonusAmount, false)
                             ->update();

                    // 7. Log the bonus transaction into the `incomes` table.
                    $this->db->table('incomes')->insert([
                        'id_user'        => $uplineUser->id,
                        'payment_id'        => $payment->id,
                        'project_id'     => $payment->project_id,
                        'income_type'    => 'passup',
                        'income_amount'  => (float)$bonusAmount,
                        'income_details' => json_encode([
                            'payment_id'        => $payment->id,
                            'source_user_id'    => $payment->id_user,
                            'rank_differential' => $bonusPercentage * 100 . '%'
                        ])
                    ]);

                    // 8. A bonus was paid, so we now set this user's rank as the
                    // new baseline for the next comparison.
                    $lastBonusRecipientRankValue = $uplineRankValue;
                }

                // Move to the next upline user regardless of whether a bonus was paid.
                $downlineSponsorId = $uplineUser->sponsor_id;
            }

            // If everything was successful, commit the transaction.
            $this->db->transCommit();
            return true;

        } catch (\Exception $e) {
            // If any operation failed, rollback the transaction and log the error.
            $this->db->transRollback();
            log_message('error', 'Bonus calculation transaction failed: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Fetches the rank_value for a given user from the `ranks` table.
     * @param int $userId The ID of the user.
     * @return float The rank value percentage.
     */
    protected function getRankValueForUser(int $userId): float
    {
        // First, get the user's rank ID from the `users` table.
        $user = $this->db->table('users')
                         ->where('id', $userId)
                         ->get()
                         ->getRow();

        if (!$user) {
            return 0.00; // Return 0 if user not found.
        }

        // Now, get the rank_value from the `ranks` table using the rank ID.
        // Assuming your `ranks` table has a primary key of `id` and a column `rank_value`.
        $rank = $this->db->table('ranks')
                         ->where('rank_id', $user->rank_id) // Corrected from 'rank_id' to 'id' for a typical setup
                         ->get()
                         ->getRow();

        // Return the rank_value, or 0 if not found.
        return (float)($rank->rank_value ?? 0.00);
    }



    /**
     * Calculates the total amount paid by a list of users for today's data with 'Approved' status.
     *
     * @param array $userIds An array of user IDs.
     * @return float The total amount paid today by all users in the array.
     */
    public function getTotalPaidByUsers(array $userIds): float
    {
        if (empty($userIds)) {
            return 0.00;
        }

        // $total = $this->builder()
        //               ->selectSum('amount_paid')
        //               ->whereIn('id_user', $userIds)
        //               ->where('status', 'Approved')
        //               ->where("DATE(created_at) = CURDATE()") // Filter for today's data only
        //               ->get()
        //               ->getRowArray();

        $total = $this->builder()
                      ->selectSum('amount_paid')
                      ->whereIn('id_user', $userIds)
                      ->where('status', 'Approved')
                      ->get()
                      ->getRowArray();

        return (float)($total['amount_paid'] ?? 0);
    }

    /**
     * Get Credit Note Volume for Admin
     * 
     */
    public function getTotalCreditNoteVolume(){
        $total = $this->builder()
                    ->selectSum('amount_paid')
                    ->where('payment_method', 'CouponCode')
                    ->orWhere('payment_method', 'CreditNote')
                    ->get()
                    ->getRowArray();
                    
        return (float)($total['amount_paid'] ?? 0);
    }

    /**
     * Get all individual credit note / coupon payments for the dashboard modal.
     * Returns each payment row joined with the paying user's name and email.
     *
     * @return array
     */
    public function getUsedCreditNotes(): array
    {
        return $this->db->table('payments')
            ->select([
                'payments.id',
                'payments.transaction_id  AS credit_note_number',
                'payments.amount_paid     AS amount',
                'payments.amount_paid     AS amount_raw',
                "IF(coupons.is_active = 1, 'Available', 'Used') AS status",
                'payments.created_at      AS applied_at',
                'CONCAT(users.first_name, " ", users.last_name) AS user_name',
                'users.email',
            ])
            ->join('users', 'payments.id_user = users.id', 'left')
            ->join('coupons', 'coupons.code = payments.transaction_id', 'left')
            ->whereIn('payments.payment_method', ['CouponCode', 'CreditNote'])
            ->orderBy('payments.created_at', 'DESC')
            ->get()
            ->getResultArray();
    }

    /**
     * Get the total sum of 'amount_paid' for approved payments since a specific date.
     * * @param string $datetime format Y-m-d H:i:s
     * @return float
     */
    public function getSumSince(string $datetime)
    {
        $result = $this->selectSum('amount_paid')
                       ->where('created_at >=', $datetime)
                       ->where('status', 'Approved') // Ensure we only calculate valid payments
                       ->first();

        return (float) ($result['amount_paid'] ?? 0);
    }

    /**
     * Find Razorpay gateway rows still stuck in 'Pending' beyond the given
     * window. Used by the admin cleanup tool / cron to identify abandoned
     * checkouts so they can be reconciled or marked Rejected.
     *
     * @param int $minutesOld   Only return rows older than this many minutes (default 60).
     * @return array
     */
    public function findStalePendingGateway(int $minutesOld = 60): array
    {
        return $this->select('payments.*, users.first_name, users.last_name, users.email, users.mobile, projects.project_name')
                    ->join('users',    'payments.id_user = users.id', 'left')
                    ->join('projects', 'payments.project_id = projects.id', 'left')
                    ->where('payments.status', 'Pending')
                    ->where('payments.payment_method', 'Payment Gateway')
                    ->where("payments.created_at < DATE_SUB(NOW(), INTERVAL {$minutesOld} MINUTE)")
                    ->orderBy('payments.created_at', 'ASC')
                    ->findAll();
    }

    /**
     * Sum of `sold_units` from payments that are in the verification queue
     * (status='New') for a given project.
     *
     * Used by the tier-aware pricing logic so payments that have arrived but
     * haven't been admin-approved yet still count toward "effective sold" —
     * which means pricing reacts the moment a payment lands in the queue,
     * not only after manual verification. Pending and Rejected rows are
     * excluded.
     *
     * @param int $projectId
     * @return int
     */
    public function getCommittedNewUnits(int $projectId): int
    {
        $row = $this->selectSum('sold_units', 'committed')
                    ->where('project_id', $projectId)
                    ->where('status', 'New')
                    ->first();
        return (int) ($row['committed'] ?? 0);
    }

    /**
     * Effective sold count for pricing purposes — Approved (already in
     * `projects.units_sold`) + New (still waiting for verification).
     *
     * @param int   $projectId
     * @param int   $projectsUnitsSold  the value of `projects.units_sold`
     * @return int
     */
    public function getEffectiveUnitsSold(int $projectId, int $projectsUnitsSold): int
    {
        return $projectsUnitsSold + $this->getCommittedNewUnits($projectId);
    }
}