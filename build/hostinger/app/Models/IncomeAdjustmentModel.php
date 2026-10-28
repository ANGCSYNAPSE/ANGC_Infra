<?php namespace App\Models;

use CodeIgniter\Model;

/**
 * Ledger for "apply available income to settle a pending unit payment".
 * One row per adjustment request; see add_income_adjustment_feature.sql.
 */
class IncomeAdjustmentModel extends Model
{
    protected $table      = 'income_adjustments';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'user_id', 'sale_id', 'project_id', 'payment_id', 'amount', 'income_ids',
        'status', 'source', 'requested_by', 'approved_by', 'notes',
        'requested_at', 'processed_at',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Income a member has already SPENT settling their own dues.
     *
     * Approval flips the consumed income rows to 'withdrawn', but every
     * balance formula subtracts only the `withdrawals` table, which never
     * gets a row for this. Without subtracting this too, approved amounts
     * reappeared as withdrawable (and as credit-note headroom).
     */
    public function approvedTotalForUser(int $userId): float
    {
        $row = $this->selectSum('amount', 'amt')
            ->where('user_id', $userId)
            ->where('status', 'approved')
            ->get()->getRowArray();

        return round((float) ($row['amt'] ?? 0), 2);
    }

    /** Approved adjustments for a member, oldest first — for the account ledger. */
    public function approvedForUser(int $userId): array
    {
        return $this->where('user_id', $userId)
            ->where('status', 'approved')
            ->orderBy('processed_at', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();
    }
}
