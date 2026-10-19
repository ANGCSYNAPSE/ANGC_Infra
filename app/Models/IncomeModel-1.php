<?php

namespace App\Models;

use CodeIgniter\Model;

class IncomeModel extends Model
{
    // The name of the database table associated with the model.
    protected $table = 'incomes';

    // The primary key of the table.
    protected $primaryKey = 'id';

    // The type of the primary key.
    protected $returnType = 'object';

    // Whether to use soft deletes. For this table, it's not a common practice, so we set it to false.
    protected $useSoftDeletes = false;

    // An array of field names that are allowed to be set by the Model's insert() or update() methods.
    protected $allowedFields = [
        'id_user',
        'project_id',
        'payment_id',
        'income_type',
        'income_details',
        'income_amount',
        'amount_withdrawn',
        'status',
        'created_at',
        'updated_at'
    ];

    // Dates that should be converted to an instance of a DateTime object.
    protected $useTimestamps = true;

    // The format of the date columns. 'datetime' is the default.
    protected $dateFormat = 'datetime';

    // The name of the `created_at` column in the table.
    protected $createdField = 'created_at';

    // The name of the `updated_at` column in the table.
    protected $updatedField = 'updated_at';

    // Validation rules to be applied to data before insertion/update.
    protected $validationRules = [
        'id_user'       => 'required|integer',
        'project_id'    => 'permit_empty|integer',
        'income_type'   => 'required|in_list[direct,passup,lifetime,reward]',
        'income_details'=> 'permit_empty',
        'income_amount' => 'required|numeric',
        'status'        => 'required|in_list[available,onhold,withdrawn]',
    ];

    protected $skipValidation = false;

    /**
     * Finds income records by user ID.
     */
    public function getIncomesByUser(int $userId)
    {
        return $this->where('id_user', $userId)->findAll();
    }
    
    /**
     * Finds income records with a specific status.
     */
    public function getIncomesByStatus(string $status)
    {
        return $this->where('status', $status)->findAll();
    }

    /**
     * Fetches all Direct Incomes for a user and calculates cumulative totals.
     */
    public function GetDirectIncome(int $id_user, int $usertype): array
    {
        // Removed status filter to get true lifetime cumulative total
        if ($usertype == '4'){
            $grandTotalResult = $this->selectSum('income_amount')
                                ->where('income_type', 'direct')
                                ->get()
                                ->getRow();
        } else {
            $grandTotalResult = $this->selectSum('income_amount')
                                ->where('id_user', $id_user)
                                ->where('income_type', 'direct')
                                ->get()
                                ->getRow();
        }
        
        $grandTotal = $grandTotalResult->income_amount ?? 0;

        // Calculate the total for today's generated income
        $today = date('Y-m-d');
        if ($usertype == '4'){
            $todayTotalResult = $this->selectSum('income_amount')
                                ->where('income_type', 'direct')
                                ->where('DATE(created_at)', $today)
                                ->get()
                                ->getRow();
        } else {
            $todayTotalResult = $this->selectSum('income_amount')
                                ->where('id_user', $id_user)
                                ->where('income_type', 'direct')
                                ->where('DATE(created_at)', $today)
                                ->get()
                                ->getRow();
        }
        
        $todayTotal = $todayTotalResult->income_amount ?? 0;

        return [
            'grand_total' => $grandTotal,
            'today_total' => $todayTotal,
        ];
    }

    /**
     * Fetches all PassUp Income and calculates cumulative totals.
     */
    public function GetPassUpIncome(int $id_user, int $usertype): array
    {
        // Removed status=available filter to ensure total is cumulative
        if ($usertype == '4'){
            $grandTotalResult = $this->selectSum('income_amount')
                                ->where('income_type', 'passup')
                                ->get()
                                ->getRow();
        } else {
            $grandTotalResult = $this->selectSum('income_amount')
                                ->where('id_user', $id_user)
                                ->where('income_type', 'passup')
                                ->get()
                                ->getRow();
        }
        $grandTotal = $grandTotalResult->income_amount ?? 0;

        $today = date('Y-m-d');
        if ($usertype == '4'){
            $todayTotalResult = $this->selectSum('income_amount')
                                ->where('income_type', 'passup')
                                ->where('DATE(created_at)', $today)
                                ->get()
                                ->getRow();
        } else {
            $todayTotalResult = $this->selectSum('income_amount')
                                ->where('id_user', $id_user)
                                ->where('income_type', 'passup')
                                ->where('DATE(created_at)', $today)
                                ->get()
                                ->getRow();
        }

        $todayTotal = $todayTotalResult->income_amount ?? 0;

        return [
            'grand_total' => $grandTotal,
            'today_total' => $todayTotal,
        ];
    }

    /**
     * Fetches all LifeTime Incomes and calculates cumulative totals.
     */
    public function GetLifeTimeIncome(int $id_user, int $usertype): array       
    {
        // Removed status filter for cumulative accounting
        if ($usertype == '4'){
            $grandTotalResult = $this->selectSum('income_amount')
                                ->where('income_type', 'lifetime')
                                ->get()
                                ->getRow();
        } else {
            $grandTotalResult = $this->selectSum('income_amount')
                                ->where('id_user', $id_user)
                                ->where('income_type', 'lifetime')
                                ->get()
                                ->getRow();
        }
        $grandTotal = $grandTotalResult->income_amount ?? 0;

        $today = date('Y-m-d');
        if ($usertype == '4'){
            $todayTotalResult = $this->selectSum('income_amount')
                                ->where('income_type', 'lifetime')
                                ->where('DATE(created_at)', $today)
                                ->get()
                                ->getRow();
        } else {
            $todayTotalResult = $this->selectSum('income_amount')
                                ->where('id_user', $id_user)
                                ->where('income_type', 'lifetime')
                                ->where('DATE(created_at)', $today)
                                ->get()
                                ->getRow();
        }

        $todayTotal = $todayTotalResult->income_amount ?? 0;

        return [
            'grand_total' => $grandTotal,
            'today_total' => $todayTotal,
        ];
    }

    /**
     * Fetches all Rank Incomes (Rewards) and calculates cumulative totals.
     */
    public function GetRankIncome(int $id_user, int $usertype): array
    {
        // Removed status filter to show total rewards earned historically
        if ($usertype == '4'){
            $grandTotalResult = $this->selectSum('income_amount')
                                ->where('income_type', 'reward')
                                ->get()
                                ->getRow();
        } else {
            $grandTotalResult = $this->selectSum('income_amount')
                                ->where('id_user', $id_user)
                                ->where('income_type', 'reward')
                                ->get()
                                ->getRow();
        }
        $grandTotal = $grandTotalResult->income_amount ?? 0;

        $today = date('Y-m-d');
        if ($usertype == '4'){
            $todayTotalResult = $this->selectSum('income_amount')
                                ->where('income_type', 'reward')
                                ->where('DATE(created_at)', $today)
                                ->get()
                                ->getRow();
        } else {
            $todayTotalResult = $this->selectSum('income_amount')
                                ->where('id_user', $id_user)
                                ->where('income_type', 'reward')
                                ->where('DATE(created_at)', $today)
                                ->get()
                                ->getRow();
        }

        $todayTotal = $todayTotalResult->income_amount ?? 0;

        return [
            'grand_total' => $grandTotal,
            'today_total' => $todayTotal,
        ];
    }

    public function getTotalIncome(?int $userId = null): float
    {
        $builder = $this->builder();
        $builder->selectSum('income_amount', 'total');
        if ($userId !== null) {
            $builder->where('id_user', $userId);
        }
        $query = $builder->get();
        $result = $query->getRow();
        return (float)($result->total ?? 0.0);
    }

    /**
     * Get Total Commission
     */
    public function GetTotalCommission(){
        return  $this->selectSum('income_amount');
    }

    /**
     * Get all available income records for a user
     */
    public function getAvailableIncomes(int $userId): array
    {
        return $this->where('id_user', $userId)
                    ->where('status', 'available')
                    ->orderBy('created_at', 'ASC')
                    ->findAll();
    }

    /**
     * Generate LifeTime Incomes for selected users.
     * 
     * @return Rows based on the outcome of the query.
     */
    public function getLifeTimeIncomeUser(int $id_user){
        $grandTotalResult = $this->where('income_type', 'lifetime')
                                ->where('id_user', 'available')
                                ->where('status', $id_user)
                                ->get();
    }

    /**
     * Get user IDs that have already received lifetime income today.
     * Used to prevent duplicate distributions.
     *
     * @param string $date Format: 'Y-m-d'
     * @return array Array of user IDs already paid today
     */
    public function getTodayLifetimeUserIds(string $date): array
    {
        $results = $this->where('income_type', 'lifetime')
                        ->where('DATE(created_at)', $date)
                        ->findAll();

        return array_column($results, 'id_user');
    }

    /**
     * Retrieves the JSON details from the `income_details` column and returns them as an array.
     *
     * @param int $incomeId The ID of the income record to retrieve.
     * @return array|null The decoded array of details if found, otherwise null.
     */
    public function getIncomeDetailsAsArray(int $incomeId): ?array
    {
        // Use the Query Builder to select only the 'income_details' column
        // for the specified income ID.
        $result = $this->select('income_details')
                       ->where('id', $incomeId)
                       ->first();

        // Check if a record was found.
        if (empty($result)) {
            return null;
        }

        // The income_details column contains a JSON string.
        // We use json_decode with `true` to convert it into an associative PHP array.
        $incomeDetails = json_decode($result['income_details'], true);

        // Check if the JSON decoding was successful.
        if (json_last_error() !== JSON_ERROR_NONE) {
            log_message('error', 'Failed to decode income_details JSON for income ID: ' . $incomeId);
            return null;
        }
        
        // Return the full array of details.
        return $incomeDetails;
    }

    /**
     * Batch insert multiple income records at once.
     *
     * @param array $data Array of income record arrays
     * @return bool
     */
    public function addIncomeBatch(array $data): bool
    {
        return $this->insertBatch($data);
    }

    /**
     * Fetches a detailed income report for a given user by joining multiple tables,
     * including using data from a JSON column for the joins.
     *
     * @param int $userId The ID of the user for whom to fetch the report.
     * @return array An array of records containing the report data.
     */
    public function getIncomeReport(int $userId): array
    {
        // Get the query builder instance.
        $builder = $this->db->table($this->table);

        // Select the necessary columns.
        $builder->select('incomes.id_user as user_id');
        $builder->select('incomes.income_type');
        $builder->select('incomes.income_amount');
        $builder->select('incomes.created_at as income_date');

        // Extract the payee_user_id from the JSON string.
        // We use REPLACE to remove any extra double quotes around the number
        // before casting it to an unsigned integer. This is the core fix.
        $builder->select("CAST(REPLACE(JSON_EXTRACT(incomes.income_details, '$.source_user_id'), '\"', '') AS UNSIGNED) as payee_user_id");

        // Select payee details from the `users` table.
        $builder->select('payee.first_name, payee.last_name, payee.ref_code');

        // Select payee's rank name from the `ranks` table.
        $builder->select('ranks.rank_name as payee_rank_name');

        // Select amount paid from the `payments` table.
        $builder->select('payments.amount_paid');

        // Join with the `users` table. The join condition now correctly handles the
        // cleaned payee ID.
        $builder->join('users as payee', "payee.id = CAST(REPLACE(JSON_EXTRACT(incomes.income_details, '$.source_user_id'), '\"', '') AS UNSIGNED)", 'left');

        // Join with the `ranks` table.
        $builder->join('ranks', 'ranks.rank_id = payee.rank_id', 'left');

        // Join with the `payments` table.
        $builder->join('payments', "payments.id = CAST(REPLACE(JSON_EXTRACT(incomes.income_details, '$.payment_id'), '\"', '') AS UNSIGNED)", 'left');
        
        // Filter by the user ID.
        $builder->where('incomes.id_user', $userId);
        
        // Execute the query and return the results.
        return $builder->get()->getResultArray();
    }

    /**
     * Fetches a detailed income report for a given user by joining multiple tables,
     * including using data from a JSON column for the joins.
     *
     * @param int $userId The ID of the user for whom to fetch the report.
     * @return array An array of records containing the report data.
     */
    public function getAllIncomeReport($type = null): array
    {
        // Get the query builder instance.
        $builder = $this->db->table($this->table);

        // Select the necessary columns.
        $builder->select('incomes.id as income_id');
        $builder->select('incomes.id_user as user_id');
        $builder->select('incomes.income_type');
        $builder->select('incomes.income_amount');
        $builder->select('incomes.status');
        $builder->select('incomes.created_at as income_date');
        $builder->select('users.id, users.first_name as receiver_first_name, users.last_name as receiver_last_name, users.ref_code as receiver_ref_code');

        // Extract the payee_user_id from the JSON string.
        // We use REPLACE to remove any extra double quotes around the number
        // before casting it to an unsigned integer. This is the core fix.
        $builder->select("CAST(REPLACE(JSON_EXTRACT(incomes.income_details, '$.source_user_id'), '\"', '') AS UNSIGNED) as payee_user_id");

        // Select payee details from the `users` table.
        $builder->select('payee.first_name, payee.last_name, payee.ref_code');

        // Select payee's rank name from the `ranks` table.
        $builder->select('ranks.rank_name as payee_rank_name');

        // Select amount paid from the `payments` table.
        $builder->select('payments.amount_paid');

        //Where the income type is $type
        $builder->where('income_type', $type);

        // Join with `users` table to fetch user details
        $builder->join('users', 'users.id = incomes.id_user', 'left');
        // Join with the `users` table. The join condition now correctly handles the
        // cleaned payee ID.
        $builder->join('users as payee', "payee.id = CAST(REPLACE(JSON_EXTRACT(incomes.income_details, '$.source_user_id'), '\"', '') AS UNSIGNED)", 'left');

        // Join with the `ranks` table.
        $builder->join('ranks', 'ranks.rank_id = payee.rank_id', 'left');

        // Join with the `payments` table.
        $builder->join('payments', "payments.id = CAST(REPLACE(JSON_EXTRACT(incomes.income_details, '$.payment_id'), '\"', '') AS UNSIGNED)", 'left');
        
        // Filter by the user ID.
        // $builder->where('incomes.id_user', $userId);
        
        // Execute the query and return the results.
        return $builder->get()->getResultArray();
    }

    /**
     * Get Total USer Income Without Lifetime Income
     */
    public function getUserTotalWOLTI(int $userId){
        $grandTotalResult = $this->selectSum('income_amount')
                                ->where('id_user', $userId)
                                ->where('income_type !=', 'reward')
                                ->where('status', 'available')
                                ->get()
                                ->getRow();
        // var_dump($grandTotalResult);exit();
        $grandTotal = $grandTotalResult->income_amount ?? 0;
        return $grandTotal;
    }

    /**
     * Get the Minimum and Maximum withdrawal limits for a specific user
     */
    public function getWithdrawalLimits(int $userId): array
    {
        $builder = $this->builder();
        $builder->select('MIN(income_amount) as min_amount, SUM(income_amount) as max_amount');
        $builder->where('id_user', $userId);
        $builder->where('status', 'available');
        
        $result = $builder->get()->getRowArray();

        return [
            'min_amount' => $result['min_amount'] ? (float) $result['min_amount'] : 0.00,
            'max_amount' => $result['max_amount'] ? (float) $result['max_amount'] : 0.00,
        ];
    }


}