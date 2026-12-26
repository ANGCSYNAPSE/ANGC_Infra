<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Model for 'commission_reversals' — one row per commission income clawed back
 * when a sale is refunded / cancelled. Records how much was recovered from the
 * member's available balance and how much was placed under lien (already
 * withdrawn). See CommissionLienModel for the lien ledger.
 */
class CommissionReversalModel extends Model
{
    protected $table      = 'commission_reversals';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'refund_id',
        'sale_id',
        'income_id',
        'payment_id',
        'upline_user_id',
        'source_user_id',
        'income_type',
        'original_amount',
        'recovered_amount',
        'lien_amount',
        'status',            // reversed | partial | lien
        'notes',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
