<?php

namespace App\Models;

use CodeIgniter\Model;

class WithdrawalModel extends Model
{
    protected $table = 'withdrawals';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'user_id',
        'bank_id',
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
        'bankname', 
        'bankaccount'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'requested_at';
    protected $updatedField = 'updated_at';

    // public function getWithdrawalDetails(int $userId, int $usertype) { 
    //     if ($usertype == '4'){ // Admin
    //         // Sum total requested for all pending withdrawals
    //         $pendingResult = $this->selectSum('amount_requested')
    //                                 ->where('status', 'pending')
    //                                 ->get()
    //                                 ->getRow();
    //         $pendingTotal = $pendingResult->amount_requested ?? 0;

    //         // Sum total requested for all completed withdrawals (Full value deducted from system)
    //         $completedResult = $this->selectSum('amount_requested')
    //                                 ->where('status', 'completed')
    //                                 ->get()
    //                                 ->getRow();
    //         $completedTotalValue = $completedResult->amount_requested ?? 0;

    //         // Sum total requested for withdrawals under processing
    //         $processingResult = $this->selectSum('amount_requested')
    //                                 ->where('status', 'processing')
    //                                 ->get()
    //                                 ->getRow();
    //         $processingTotal = $processingResult->amount_requested ?? 0;

    //         $gtotal = $pendingTotal + $completedTotalValue + $processingTotal;
            
    //         $totalRows = $this->whereIn('status', ['processing', 'pending', 'completed'])->countAllResults();
    //         $processingcount = $this->where('status', 'processing')->countAllResults();
    //         $pendingcount = $this->where('status', 'pending')->countAllResults();
    //         $completedcount = $this->where('status', 'completed')->countAllResults();

    //     } else { // User
    //         $pendingResult = $this->selectSum('amount_requested')
    //                             ->where('user_id', $userId)
    //                             ->where('status', 'pending')
    //                             ->get()
    //                             ->getRow();
    //         $pendingTotal = $pendingResult->amount_requested ?? 0;

    //         $completedResult = $this->selectSum('amount_requested')
    //                                 ->where('user_id', $userId)
    //                                 ->where('status', 'completed')
    //                                 ->get()
    //                                 ->getRow();
    //         $completedTotalValue = $completedResult->amount_requested ?? 0;

    //         $processingResult = $this->selectSum('amount_requested')
    //                                 ->where('user_id', $userId)
    //                                 ->where('status', 'processing')
    //                                 ->get()
    //                                 ->getRow();
    //         $processingTotal = $processingResult->amount_requested ?? 0;

    //         $gtotal = $pendingTotal + $completedTotalValue + $processingTotal; 

    //         $totalRows = $this->where('user_id', $userId)->whereIn('status', ['processing', 'pending', 'completed'])->countAllResults();
    //         $processingcount = $this->where('user_id', $userId)->where('status', 'processing')->countAllResults();
    //         $pendingcount = $this->where('user_id', $userId)->where('status', 'pending')->countAllResults();
    //         $completedcount = $this->where('user_id', $userId)->where('status', 'completed')->countAllResults();
    //     }

    //     return [
    //         'pendingTotal' => $pendingTotal,
    //         'gtotal' => $gtotal,
    //         'releasedtotal' => $completedTotalValue, // Renamed logic-wise to represent value removed from balance
    //         'processingtotal' => $processingTotal,
    //         'count' => $totalRows,
    //         'pendingcount' => $pendingcount,
    //         'processingcount' => $processingcount,
    //         'completedcount' => $completedcount
    //     ];
    // }

    /**
     * Money a member has actually had paid out, per calendar month (Jan..Dec), by the month the
     * withdrawal was completed. Same amount rule as the dashboard's Withdrawn tile.
     *
     * @return float[] 12 amounts, index 0 = January
     */
    public function monthlyCompleted(int $userId, int $year): array
    {
        $rows = $this->db->table($this->table)
            ->select('MONTH(COALESCE(serviced_at, updated_at, requested_at)) AS m, '
                . 'SUM(CASE WHEN comments LIKE "%Part payment of%" AND comments NOT LIKE "%returned to balance%" THEN COALESCE(amount_released, 0) + COALESCE(adjusted_against_creditnote, 0) ELSE COALESCE(amount_requested, 0) END) AS amt', false)
            ->where('user_id', $userId)
            ->where('status', 'completed')
            ->where('YEAR(COALESCE(serviced_at, updated_at, requested_at))', $year, false)
            ->groupBy('MONTH(COALESCE(serviced_at, updated_at, requested_at))', false)
            ->get()->getResultArray();
        $out = array_fill(0, 12, 0.0);
        foreach ($rows as $r) {
            $out[max(0, min(11, (int) $r['m'] - 1))] = round((float) $r['amt'], 2);
        }

        return $out;
    }

    /**
     * Everything a member has asked to take out, per calendar month of the REQUEST (completed + processing
     * + pending). Together with monthlyCompleted() it shows money already paid and money on its way.
     *
     * @return float[] 12 amounts, index 0 = January
     */
    public function monthlyRequested(int $userId, int $year): array
    {
        $rows = $this->db->table($this->table)
            ->select('MONTH(requested_at) AS m, SUM(COALESCE(amount_requested, 0)) AS amt', false)
            ->where('user_id', $userId)
            ->whereIn('status', ['completed', 'processing', 'pending'])
            ->where('YEAR(requested_at)', $year, false)
            ->groupBy('MONTH(requested_at)', false)
            ->get()->getResultArray();
        $out = array_fill(0, 12, 0.0);
        foreach ($rows as $r) {
            $out[max(0, min(11, (int) $r['m'] - 1))] = round((float) $r['amt'], 2);
        }

        return $out;
    }

    public function getWithdrawalDetails(int $userId, int $usertype) { 
        if ($usertype == '4'){ // Admin
            // Sum total requested for all pending withdrawals
            // $pendingResult = $this->select('SUM(CASE WHEN comments LIKE "%Part payment of%" THEN COALESCE(amount_released, 0) + COALESCE(adjusted_against_creditnote, 0) ELSE COALESCE(amount_requested, 0) END) as total_amount', false)
            //           ->where('status', 'pending')
            //           ->get()
            //           ->getRow();

            // $pendingTotal = $pendingResult->total_amount ?? 0;
            $pendingResult = $this->selectSum('amount_requested')
                                    ->where('status', 'pending')
                                    ->get()
                                    ->getRow();
            $pendingTotal = $pendingResult->amount_requested ?? 0;

            // Completed withdrawals: the wallet is debited the full requested amount
            // (cash released + credit-note adjustment + TDS withheld). Summing only
            // released + adjusted under-reported it by the TDS. Part payments keep
            // the released + adjusted figure.
            $completedResult = $this->select('SUM(CASE WHEN comments LIKE "%Part payment of%" AND comments NOT LIKE "%returned to balance%" THEN COALESCE(amount_released, 0) + COALESCE(adjusted_against_creditnote, 0) ELSE COALESCE(amount_requested, 0) END) as total_amount', false)
                      ->where('status', 'completed')
                      ->get()
                      ->getRow();
            $completedTotalValue = $completedResult->total_amount ?? 0;

            // Processing withdrawals are still in-flight — the full requested
            // amount stays held until they complete, so use amount_requested.
            $processingResult = $this->selectSum('amount_requested')
                      ->where('status', 'processing')
                      ->get()
                      ->getRow();
            $processingTotal = $processingResult->amount_requested ?? 0;

            $gtotal = $pendingTotal + $completedTotalValue + $processingTotal;
            
            $totalRows = $this->whereIn('status', ['processing', 'pending', 'completed'])->countAllResults();
            $processingcount = $this->where('status', 'processing')->countAllResults();
            $pendingcount = $this->where('status', 'pending')->countAllResults();
            $completedcount = $this->where('status', 'completed')->countAllResults();

        } else { // User
            // Pending & processing withdrawals have not released any money yet,
            // but their full requested amount is HELD (reserved) against the
            // user's balance, so use amount_requested — not amount_released
            // (which is 0 until the withdrawal completes).
            $pendingResult = $this->selectSum('amount_requested')
                        ->where('user_id', $userId)
                        ->where('status', 'pending')
                        ->get()
                        ->getRow();
            $pendingTotal = $pendingResult->amount_requested ?? 0;
            $completedResult = $this->select('SUM(CASE WHEN comments LIKE "%Part payment of%" AND comments NOT LIKE "%returned to balance%" THEN COALESCE(amount_released, 0) + COALESCE(adjusted_against_creditnote, 0) ELSE COALESCE(amount_requested, 0) END) as total_amount', false)
                        ->where('user_id', $userId)
                        ->where('status', 'completed')
                        ->get()
                        ->getRow();
            $completedTotalValue = $completedResult->total_amount ?? 0;

            $processingResult = $this->selectSum('amount_requested')
                        ->where('user_id', $userId)
                        ->where('status', 'processing')
                        ->get()
                        ->getRow();
            $processingTotal = $processingResult->amount_requested ?? 0;

            $gtotal = $pendingTotal + $completedTotalValue + $processingTotal; 

            $totalRows = $this->where('user_id', $userId)->whereIn('status', ['processing', 'pending', 'completed'])->countAllResults();
            $processingcount = $this->where('user_id', $userId)->where('status', 'processing')->countAllResults();
            $pendingcount = $this->where('user_id', $userId)->where('status', 'pending')->countAllResults();
            $completedcount = $this->where('user_id', $userId)->where('status', 'completed')->countAllResults();
        }

        return [
            'pendingTotal' => $pendingTotal,
            'gtotal' => $gtotal,
            'releasedtotal' => $completedTotalValue, // Renamed logic-wise to represent value removed from balance
            'processingtotal' => $processingTotal,
            'count' => $totalRows,
            'pendingcount' => $pendingcount,
            'processingcount' => $processingcount,
            'completedcount' => $completedcount
        ];
    }
}