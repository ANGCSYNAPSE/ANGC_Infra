<?php

namespace App\Models;

use CodeIgniter\Model;

class WithdrawalModel extends Model
{
    /**
     * @var string The name of the database table.
     */
    protected $table = 'withdrawals';

    /**
     * @var string The primary key of the table.
     */
    protected $primaryKey = 'id';

    /**
     * @var bool Whether to use auto-incrementing primary keys.
     */
    protected $useAutoIncrement = true;

    /**
     * @var string The return type of the database results (e.g., 'array' or 'object').
     */
    protected $returnType = 'array';

    /**
     * @var bool Whether to use soft deletes. Set to false since the table has no deleted_at column.
     */
    protected $useSoftDeletes = false;

    /**
     * @var array An array of field names that are allowed to be set by the insert() and update() methods.
     */
    protected $allowedFields = [
        'user_id',
        'amount_available',
        'amount_requested',
        'amount_released',
        'payment_method',
        'status',
        'comments',
        'serviced_by',
        'serviced_at',
        'income_ids',
        'transaction_id',
        'screenshot',
        'adjusted_against_creditnote',
        'bankname', 'bankaccount'
    ];

    /**
     * @var bool Whether to use timestamps.
     */
    protected $useTimestamps = true;

    /**
     * @var string The field name for the 'created at' timestamp.
     */
    protected $createdField = 'requested_at';

    /**
     * @var string The field name for the 'updated at' timestamp.
     */
    protected $updatedField = 'updated_at';

    /**
     * @var array Validation rules for fields (optional).
     */
    protected $validationRules = [];

    /**
     * @var array Custom validation messages (optional).
     */
    protected $validationMessages = [];

    /**
     * @var bool Whether to skip validation during inserts and updates.
     */
    protected $skipValidation = false;

    public function getWithdrawalDetails(int $userId, int $usertype) {
        // $usertype = $this->session->get('role_id');
        if ($usertype == '4'){
            $grandTotalResult = $this->selectSum('amount_requested')
                                    ->where('status', 'pending')
                                    ->get()
                                    ->getRow();
            
            $pendingTotal = $grandTotalResult->amount_requested ?? 0;
            //Get Total Withdrawal Completed and transfered
            $completedWD = $this->selectSum('amount_released')
                                    ->where('status', 'completed')
                                    ->get()
                                    ->getRow();
            $completedWDTotal = $completedWD->amount_released ?? 0;
            //Get Total Withdrawal under Processing and transfered
            $processingWD = $this->selectSum('amount_requested')
                                    ->where('status', 'processing')
                                    ->get()
                                    ->getRow();
            // var_dump($pendingTotal);exit();
            $processingWDTotal = $processingWD->amount_requested ?? 0;
            $gtotal = $pendingTotal + $completedWDTotal + $processingWDTotal;
            $totalRows = $this->where('status', 'processing')
                                ->where('status', 'pending')
                                ->where('status', 'completed')
                                ->countAllResults();
            $processingcount = $this->where('status', 'processing')
                                ->countAllResults();
            $pendingcount = $this->where('status', 'pending')
                                ->countAllResults();
            $completedcount = $this->where('status', 'completed')
                                ->countAllResults();
        } else {
            $grandTotalResult = $this->selectSum('amount_requested')
                                ->where('user_id', $userId)
                                ->where('status', 'pending')
                                ->get()
                                ->getRow();
            // var_dump($grandTotalResult);exit();
            $pendingTotal = $grandTotalResult->amount_requested ?? 0;
            $completedWD = $this->selectSum('amount_released')
                                    ->where('user_id', $userId)
                                    ->where('status', 'completed')
                                    ->get()
                                    ->getRow();
            $completedWDTotal = $completedWD->amount_released ?? 0;
            $processingWD = $this->selectSum('amount_requested')
                                    ->where('status', 'processing')
                                    ->get()
                                    ->getRow();
            $processingWDTotal = $processingWD->amount_requested ?? 0;
            $gtotal = $pendingTotal + $completedWDTotal + $processingWDTotal; 
            $totalRows = $this->where('user_id', $userId)
                                ->where('status', 'processing')
                                ->where('status', 'pending')
                                ->where('status', 'completed')
                                ->countAllResults();
            $processingcount = $this->where('user_id', $userId)
                                ->where('status', 'processing')
                                ->countAllResults();
            $pendingcount = $this->where('user_id', $userId)
                                ->where('status', 'pending')
                                ->countAllResults();
            $completedcount = $this->where('user_id', $userId)
                                ->where('status', 'completed')
                                ->countAllResults();
        }

        $data =  [
            'pendingTotal' => $pendingTotal,
            'gtotal' => $gtotal,
            'releasedtotal' => $completedWDTotal,
            'processingtotal' => $processingWDTotal,
            'count' => $totalRows,
            'pendingcount' => $pendingcount,
            'processingcount' => $processingcount,
            'completedcount' => $completedcount
        ];
        // var_dump($data);exit();
        return $data;
    }
}
