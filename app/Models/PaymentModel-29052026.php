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
            'plan',                 // 'part' | '90day' | 'emi' (post-migration)
            'payment_pic',
            'balance', 
            'transaction_id', 
            'sponsor_id',
            'status',
            'notes', 'coupon_applied_amount', 'is_coupon', 'coupon_adjusted_amount',
            'tds_percentage', 
            'tds_amount', 'tds_status', 'tds_challan_no', 'tds_payment_date', 'rejection_reason',
            'tds_challan_file', 'tds_receipt_file',
            'roi_code', 'roi_percent', 'roi_discount_amount',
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
     */
    public function findAllPayments(){
        // Get all payments for the specified user
        $payments = $this->select('payments.*, users.first_name, users.last_name, users.ref_code, users.email, users.broker_investor as broinv, projects.project_name, projects.id as pid')
                        ->join('users', 'payments.id_user = users.id')
                        ->join('projects', 'payments.project_id = projects.id')
                        ->where('payments.status != "New"')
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
     */
    public function findAllUserPayments($userid = null){
        // Get all payments for the specified user
        $payments = $this->select('payments.*, CAST(payments.created_at AS DATE) as created_date, users.first_name, users.last_name, users.ref_code, users.broker_investor as broinv, projects.project_name, projects.id as pid')
                        ->join('users', 'payments.id_user = users.id')
                        ->join('projects', 'payments.project_id = projects.id')
                        ->where('id_user', $userid)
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
        $payments = $this->select('payments.*, users.first_name, users.last_name, users.broker_investor as broinv, projects.project_name, projects.id as pid')
                        ->join('users', 'payments.id_user = users.id')
                        ->join('projects', 'payments.project_id = projects.id')
                        ->where('sale_id', $sale_id)
                        ->first();


        // // Get the last executed query
        // $lastQuery = $this->db->getLastQuery();
        // // You can cast it to string to get the SQL
        // echo (string) $lastQuery;
        // // Or use the getQuery() method
        // echo $lastQuery->getQuery();;
        // exit();
        // Return all the data in a single array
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
        $payments = $this->select('payments.*, users.first_name, users.last_name, users.broker_investor as broinv, projects.project_name, projects.id as pid')
                        ->join('users', 'payments.id_user = users.id')
                        ->join('projects', 'payments.project_id = projects.id')
                        ->where('sale_id', $sale_id)
                        ->first();


        // // Get the last executed query
        // $lastQuery = $this->db->getLastQuery();
        // // You can cast it to string to get the SQL
        // echo (string) $lastQuery;
        // // Or use the getQuery() method
        // echo $lastQuery->getQuery();;
        // exit();
        // Return all the data in a single array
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
     * Get the user's pending purchase, if any.
     *
     * Business rule: a user can only have ONE pending purchase at a time
     * (across all sale_ids). The pending purchase is the most recent row
     * with balance > 0 for this user, joined with all rows sharing the same
     * sale_id so we can derive the plan + total paid so far.
     *
     * Returns:
     *   - null if no pending purchase
     *   - assoc array with keys:
     *       sale_id, project_id, sold_units, plan ('part'|'90day'|'emi'|'unknown'),
     *       amount_billed (gross), original_initial, total_paid_so_far,
     *       balance, first_payment_date, days_since_first, due_within_days,
     *       latest_payment_id, rows (all rows for this sale_id), notes
     *
     * @param  int  $userId
     * @return array|null
     */
    public function getUserPendingPurchase(int $userId): ?array
    {
        $db = \Config\Database::connect();

        // Find the latest row for the user with balance > 0. A user is only
        // allowed one pending purchase at a time, so this single row uniquely
        // identifies their open purchase.
        $latest = $db->table('payments')
            ->where('id_user', $userId)
            ->where('balance >', 0)
            ->whereIn('status', ['New', 'Part', 'Approved'])   // exclude Rejected & Pending (gateway not-yet-confirmed)
            ->orderBy('payment_date', 'DESC')
            ->orderBy('id', 'DESC')
            ->limit(1)
            ->get()->getRowArray();

        if (!$latest) return null;

        $saleId = $latest['sale_id'];

        // Pull every row for this sale_id (chronological) so we can compute
        // total paid so far and identify the original purchase row.
        $rows = $db->table('payments')
            ->where('sale_id', $saleId)
            ->where('status', 'Approved')
            ->where('id_user', $userId)
            ->orderBy('payment_date', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()->getResultArray();

        if (empty($rows)) return null;

        $firstRow = $rows[0];

        // Total paid so far = sum of amount_paid across non-rejected rows
        $totalPaidSoFar = 0.0;
        foreach ($rows as $r) {
            if ($r['status'] !== 'Rejected') {
                $totalPaidSoFar += (float) $r['amount_paid'];
            }
        }

        // Derive plan from notes (primary) or payment_method (fallback).
        // notes typically starts with one of:
        //   "Part Payment ..."   "Company EMI ..." / "Company Instl. ..."
        //   "90 Days Plan ..."
        $plan = $this->detectPlan($firstRow);

        // Days since the first payment was made
        $firstDate = $firstRow['payment_date'] ?: $firstRow['created_at'];
        $daysSinceFirst = 0;
        if ($firstDate) {
            $t = strtotime($firstDate);
            if ($t) {
                $daysSinceFirst = (int) floor((time() - $t) / 86400);
            }
        }

        // Plan deadline window (days from first payment)
        $dueWithinDays = ($plan === 'part')  ? 30
                       : (($plan === '90day') ? 90
                       : (($plan === 'emi')   ? 365 : 30));

        // ── Schedule + next-due computation (plan-aware) ──────────────────
        // For 90-Day Plan and Company Instl., compute the full payment
        // schedule and pick the next-due instalment so the dashboard widget
        // can show the user exactly what to pay next and when.
        //
        // Top-up payments share the same sale_id, so we count the non-Rejected
        // rows beyond the first one to know how many instalments are paid.
        $topupCount = 0;
        foreach ($rows as $i => $r) {
            if ($i === 0) continue;                      // skip the original DP row
            if (($r['status'] ?? '') === 'Rejected') continue;
            $topupCount++;
        }

        $schedule       = [];
        $nextInstalment = null;
        $firstTs        = strtotime($firstDate ?: 'now');

        if ($plan === '90day') {
            // 90-Day Plan: Day 0 (DP), Day 45, Day 90.
            // Day 0 was the original initial; Day 45 + Day 90 each = balance/2
            // at the time of the original purchase (i.e. (netBilled - DP) / 2).
            $netBilled       = (float) $firstRow['amount_billed'];   // post-discount net
            $originalInitial = (float) $firstRow['amount_paid'];
            $remainingAfterDP = max(0, $netBilled - $originalInitial);
            $eachInstalment   = round($remainingAfterDP / 2, 2);

            $schedule[] = [
                'label'    => 'Initial Payment',
                'due_date' => date('Y-m-d', $firstTs),
                'amount'   => $originalInitial,
                'status'   => 'paid',
            ];
            $schedule[] = [
                'label'    => 'Day 45 Instalment',
                'due_date' => date('Y-m-d', $firstTs + 45 * 86400),
                'amount'   => $eachInstalment,
                'status'   => $topupCount >= 1 ? 'paid' : 'due',
            ];
            $schedule[] = [
                'label'    => 'Day 90 Instalment',
                'due_date' => date('Y-m-d', $firstTs + 90 * 86400),
                'amount'   => $eachInstalment,
                'status'   => $topupCount >= 2 ? 'paid' : 'due',
            ];
        } elseif ($plan === 'emi') {
            // Company Instl.: DP (Day 0) + 12 monthly instalments.
            // Each instalment = (netBilled - DP) / 12 — same formula the
            // server uses when validating top-up amount.
            $netBilled       = (float) $firstRow['amount_billed'];
            $originalInitial = (float) $firstRow['amount_paid'];
            $remainingAfterDP = max(0, $netBilled - $originalInitial);
            $monthly          = round($remainingAfterDP / 12, 2);

            $schedule[] = [
                'label'    => 'Down Payment',
                'due_date' => date('Y-m-d', $firstTs),
                'amount'   => $originalInitial,
                'status'   => 'paid',
            ];
            for ($i = 1; $i <= 12; $i++) {
                $schedule[] = [
                    'label'    => 'Instalment ' . $i . ' of 12',
                    'due_date' => date('Y-m-d', strtotime('+' . $i . ' months', $firstTs)),
                    'amount'   => $monthly,
                    'status'   => $topupCount >= $i ? 'paid' : 'due',
                ];
            }
        }

        // The next-due instalment is the first non-paid one in the schedule.
        foreach ($schedule as $row) {
            if (($row['status'] ?? '') === 'due') {
                $nextInstalment = $row;
                break;
            }
        }

        // ── TDS-residual detection ──────────────────────────────────────────
        // If the user has paid their full Net Investment but a small balance
        // remains that's ≈ 1% of total paid, it's the unpaid TDS the user was
        // supposed to submit separately as a self-assessment (we never deduct
        // TDS from any payment under the unified convention). Flag it so the
        // dashboards can show "TDS pending submission" rather than "pending
        // payment" — different action (submit TDS challan) than topping up.
        $netBilled       = (float) $firstRow['amount_billed'];
        $balanceVal      = (float) $latest['balance'];
        $expectedTds     = round($totalPaidSoFar * 0.01, 2);
        $tolerance       = 50.0;  // ±₹50 to absorb rounding across instalments
        $essentiallyPaid = ($netBilled > 0) && ($totalPaidSoFar >= 0.99 * $netBilled);
        $balanceLooksLikeTds = ($balanceVal > 0)
            && (abs($balanceVal - $expectedTds) <= $tolerance);
        $isTdsResidual = $essentiallyPaid && $balanceLooksLikeTds;

        return [
            'sale_id'            => $saleId,
            'project_id'         => (int) $firstRow['project_id'],
            'sold_units'         => (int) $firstRow['sold_units'],
            'plan'               => $plan,
            'amount_billed'      => $netBilled,
            'original_initial'   => (float) $firstRow['amount_paid'],
            'total_paid_so_far'  => $totalPaidSoFar,
            'balance'            => $balanceVal,
            'first_payment_date' => $firstDate,
            'days_since_first'   => $daysSinceFirst,
            'due_within_days'    => $dueWithinDays,
            'days_remaining'     => max(0, $dueWithinDays - $daysSinceFirst),
            'latest_payment_id'  => (int) $latest['id'],
            'roi_discount_total' => (float) ($firstRow['roi_discount_amount'] ?? 0),
            'coupon_total'       => (float) ($firstRow['coupon_adjusted_amount'] ?? 0),
            'rows'               => $rows,
            'notes'              => $firstRow['notes'] ?? '',
            // Plan-specific schedule + next-due (empty array for Part Pay)
            'schedule'           => $schedule,
            'next_instalment'    => $nextInstalment,
            'topup_count'        => $topupCount,
            // TDS-residual flag: this isn't a payment, it's an outstanding TDS
            // self-assessment that the user needs to submit separately.
            'is_tds_residual'    => $isTdsResidual,
            'tds_amount_due'     => $isTdsResidual ? $balanceVal : 0.0,
        ];
    }

    /**
     * Return all upcoming instalment payments due within the next N days,
     * across all users and all plan types.
     *
     * Used by the admin dashboard's "Upcoming Payments" grid so the team
     * can see who's about to be due and send reminders / pay-now links.
     *
     * Returns an array of rows shaped like:
     *   [
     *     'user_id'        => int,
     *     'user_name'      => string,   // first + last
     *     'user_email'     => string,
     *     'user_mobile'    => string,
     *     'sale_id'        => string,
     *     'plan'           => 'part' | '90day' | 'emi',
     *     'plan_label'     => string,   // human readable
     *     'sold_units'     => int,
     *     'amount_due'     => float,    // exact amount of next instalment
     *     'due_date'       => 'Y-m-d',  // when it's due
     *     'days_until_due' => int,      // negative if overdue
     *     'balance'        => float,    // total remaining balance
     *     'sequence_label' => string,   // 'Instalment 3 of 12' / 'Day 45' / '30-day window'
     *   ]
     *
     * Sorted by due_date ascending (most imminent first).
     */
    public function getUpcomingInstalments(int $days = 30): array
    {
        $db = \Config\Database::connect();

        // Find every sale_id with a positive balance — those are open purchases.
        // For each sale_id, find the most recent (latest) row; that's the row
        // whose `balance` is the current outstanding for that sale.
        $latestRows = $db->query("
            SELECT p1.*
            FROM payments p1
            INNER JOIN (
                SELECT sale_id, MAX(id) AS max_id
                FROM payments
                WHERE sale_id IS NOT NULL AND sale_id <> ''
                GROUP BY sale_id
            ) p2 ON p1.id = p2.max_id
            WHERE p1.balance > 0
        ")->getResultArray();

        if (empty($latestRows)) {
            return [];
        }

        // Collect user details in one batched query
        $userIds = array_unique(array_map(fn($r) => (int)$r['id_user'], $latestRows));
        $users   = [];
        if (!empty($userIds)) {
            $rows = $db->table('users')
                ->select('id, first_name, last_name, email, mobile')
                ->whereIn('id', $userIds)
                ->get()->getResultArray();
            foreach ($rows as $u) {
                $users[(int)$u['id']] = $u;
            }
        }

        $today      = strtotime('today');
        $cutoff     = $today + ($days * 86400);
        $upcoming   = [];

        foreach ($latestRows as $latest) {
            $saleId = (string) $latest['sale_id'];
            $userId = (int) $latest['id_user'];
            $user   = $users[$userId] ?? null;
            if (!$user) continue;

            // Fetch the user's full sale_id history (in chrono order) to
            // recompute the same per-sale view getUserPendingPurchase() does,
            // but for ALL users (not just session user). We need plan +
            // schedule + next-due here.
            $rows = $db->table($this->table)
                ->where('sale_id', $saleId)
                ->orderBy('id', 'ASC')
                ->get()->getResultArray();

            if (empty($rows)) continue;
            $firstRow = $rows[0];
            $plan = $this->detectPlan($firstRow);

            // Count non-rejected top-up rows beyond the first (= instalments paid)
            $topupCount     = 0;
            $totalPaidSoFar = 0.0;
            foreach ($rows as $i => $r) {
                if (($r['status'] ?? '') === 'Rejected') continue;
                $totalPaidSoFar += (float) $r['amount_paid'];
                if ($i === 0) continue;
                $topupCount++;
            }

            $firstTs       = strtotime((string)($firstRow['payment_date'] ?? 'now'));
            $netBilled     = (float) $firstRow['amount_billed'];
            $origInitial   = (float) $firstRow['amount_paid'];
            $balance       = (float) $latest['balance'];
            $unitsSold     = (int)   $firstRow['sold_units'];

            // TDS-residual detection (same rule as getUserPendingPurchase).
            // If user is essentially fully paid (≥99% of Net Investment) and
            // the residual balance is ≈ 1% of total paid (±₹50 tolerance),
            // the row represents an outstanding TDS submission rather than
            // a regular instalment.
            $expectedTds     = round($totalPaidSoFar * 0.01, 2);
            $tolerance       = 50.0;
            $essentiallyPaid = ($netBilled > 0) && ($totalPaidSoFar >= 0.99 * $netBilled);
            $isTdsResidual   = ($balance > 0)
                && $essentiallyPaid
                && (abs($balance - $expectedTds) <= $tolerance);

            $userName  = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''));
            $userEmail = (string) ($user['email']  ?? '');
            $userPhone = (string) ($user['mobile'] ?? '');

            // Helper to push a candidate upcoming instalment row.
            // Only push if its due date is within [today, cutoff], OR overdue
            // (negative days_until_due) — the admin grid wants to see overdue
            // payments too so they can chase them.
            $pushCandidate = function(string $sequenceLabel, float $amountDue, int $dueTs, bool $tdsResidual = false)
                use (&$upcoming, $userId, $userName, $userEmail, $userPhone,
                     $saleId, $plan, $unitsSold, $balance, $today, $cutoff) {

                if ($dueTs > $cutoff) return;            // beyond window
                if ($amountDue <= 0)  return;            // nothing to pay
                $planLabels = ['part' => 'Part Payment', '90day' => '90-Day Plan', 'emi' => 'Company Instl.'];
                $upcoming[] = [
                    'user_id'         => $userId,
                    'user_name'       => $userName ?: '—',
                    'user_email'      => $userEmail,
                    'user_mobile'     => $userPhone,
                    'sale_id'         => $saleId,
                    'plan'            => $plan,
                    'plan_label'      => $planLabels[$plan] ?? ucfirst($plan),
                    'sold_units'      => $unitsSold,
                    'amount_due'      => round($amountDue, 2),
                    'due_date'        => date('Y-m-d', $dueTs),
                    'days_until_due'  => (int) floor(($dueTs - $today) / 86400),
                    'balance'         => round($balance, 2),
                    'sequence_label'  => $sequenceLabel,
                    'is_tds_residual' => $tdsResidual,
                ];
            };

            // ── TDS-residual short-circuit ────────────────────────────────
            // If this purchase is essentially fully paid and what's left looks
            // like TDS, surface it as a TDS row immediately and skip the
            // plan-specific schedule (those instalments are all paid). Due
            // date for TDS submission is the same as the plan deadline window
            // (30/90/365 days from first payment), or "today" if overdue.
            if ($isTdsResidual) {
                $planWindow = ($plan === 'part') ? 30 : (($plan === '90day') ? 90 : 365);
                $dueTs      = $firstTs + ($planWindow * 86400);
                $pushCandidate('TDS submission (1% self-assessment)', $balance, $dueTs, true);
                continue;
            }

            if ($plan === 'part') {
                // Part Pay: the full outstanding balance is due within the
                // 30-day window from first payment. We surface a single row
                // with the END of that 30-day window as due_date.
                $dueTs = $firstTs + (30 * 86400);
                $pushCandidate('30-day window', $balance, $dueTs);

            } elseif ($plan === '90day') {
                // 90-Day Plan: Day 0 (DP, already paid), Day 45, Day 90.
                // Each remaining instalment = (netBilled − origInitial) / 2.
                $each = round(max(0, $netBilled - $origInitial) / 2, 2);
                $schedule = [
                    ['Day 45',  $firstTs + 45 * 86400],
                    ['Day 90',  $firstTs + 90 * 86400],
                ];
                $nextIdx = $topupCount; // 0 = next is Day 45, 1 = next is Day 90
                if (isset($schedule[$nextIdx])) {
                    [$label, $dueTs] = $schedule[$nextIdx];
                    $pushCandidate($label . ' instalment', $each, $dueTs);
                }

            } elseif ($plan === 'emi') {
                // Company Instl.: DP (Day 0) + 12 monthly instalments.
                // Each instalment = (netBilled − origInitial) / 12.
                $each = round(max(0, $netBilled - $origInitial) / 12, 2);
                $nextInstNum = $topupCount + 1;  // 1..12
                if ($nextInstNum >= 1 && $nextInstNum <= 12) {
                    $dueTs = strtotime('+' . $nextInstNum . ' months', $firstTs);
                    $pushCandidate('Instalment ' . $nextInstNum . ' of 12', $each, $dueTs);
                }
            }
        }

        // Sort by due_date ascending (most imminent first; overdue at the top
        // since their days_until_due is negative).
        usort($upcoming, fn($a, $b) => $a['days_until_due'] <=> $b['days_until_due']);

        return $upcoming;
    }

    /**
     * Detect which plan a payment row belongs to.
     *
     * Priority order:
     *   1. `plan` column (post-migration: 'part' | '90day' | 'emi') — primary
     *   2. `notes` field — back-compat for rows that predate the column
     *   3. `payment_method` enum prefix — last-resort fallback
     *
     * Returns 'part' as a safe default when nothing is identifiable.
     */
    public function detectPlan(array $row): string
    {
        // 1. New dedicated column (primary source of truth)
        $planCol = strtolower(trim((string)($row['plan'] ?? '')));
        if (in_array($planCol, ['part', '90day', 'emi'], true)) {
            return $planCol;
        }

        // 2. Notes prefix
        $notes  = strtolower((string)($row['notes'] ?? ''));
        if (str_contains($notes, 'part payment') || str_contains($notes, 'part pay')) {
            return 'part';
        }
        if (str_contains($notes, '90 days plan') || str_contains($notes, '90-day') || str_contains($notes, '90 day')) {
            return '90day';
        }
        if (str_contains($notes, 'company emi') || str_contains($notes, 'company instl') || str_contains($notes, 'instalment')) {
            return 'emi';
        }

        // 3. Payment method fallback
        $method = strtolower((string)($row['payment_method'] ?? ''));
        if (str_contains($method, '90 days plan')) return '90day';
        if (str_contains($method, 'company emi') || str_contains($method, 'company instl')) return 'emi';

        // Default to part — generic UPI / Bank Transfer / Payment Gateway is most often Part Pay
        return 'part';
    }

}