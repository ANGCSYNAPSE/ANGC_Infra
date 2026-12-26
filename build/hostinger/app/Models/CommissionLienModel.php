<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Model for 'commission_liens' — per-member open liens for already-withdrawn
 * commission that was reversed on a refund. A lien must be recovered from the
 * member's FUTURE commission before any further payout. Stays 'open' until
 * recovered_amount reaches lien_amount, then 'cleared'.
 *
 * The fast-lookup running total is users.commission_lien_balance.
 */
class CommissionLienModel extends Model
{
    protected $table      = 'commission_liens';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'user_id',
        'refund_id',
        'reversal_id',
        'sale_id',
        'income_type',
        'lien_amount',
        'recovered_amount',
        'status',          // open | cleared | cancelled
        'placed_date',
        'cleared_date',
        'notes',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /** Total open lien balance for a user. */
    public function openBalanceForUser(int $userId): float
    {
        $row = $this->selectSum('lien_amount', 'la')
            ->selectSum('recovered_amount', 'ra')
            ->where('user_id', $userId)
            ->where('status', 'open')
            ->first();
        return (float) (($row['la'] ?? 0) - ($row['ra'] ?? 0));
    }
}
