<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Model for the 'resale_units' table — record of unit batches freed for resale
 * because a sale was refunded or cancelled (admin, for non-payment).
 *
 * Each row references the refund that released it (refund_id -> refunds.id) and
 * tracks the original owner, the money involved, and the resale lifecycle of the
 * units (available -> reserved -> resold). The project-level running count lives
 * in projects.resale_units.
 */
class ResaleUnitModel extends Model
{
    protected $table      = 'resale_units';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'refund_id',
        'sale_id',
        'project_id',
        'original_owner_id',
        'units',
        'amount_paid',
        'amount_refunded',
        'user_dues',
        'company_dues',
        'source',            // 'refund' | 'cancellation'
        'status',            // available | reserved | resold
        'resold_to',
        'resold_sale_id',
        'released_date',
        'notes',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
