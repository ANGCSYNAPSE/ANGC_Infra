<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Model for the 'refunds' table — one row per refund payment record.
 *
 * A refund is the financial transaction of returning money to a user for a
 * sale that is being refunded (user requested) or cancelled (admin, for
 * non-payment). The units released by the refund are recorded in `resale_units`
 * (see ResaleUnitModel), which references refunds.id.
 */
class RefundModel extends Model
{
    protected $table      = 'refunds';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'refund_code',
        'sale_id',
        'user_id',
        'project_id',
        'units',
        'source',                 // 'refund' | 'cancellation'
        'amount_paid',
        'commission_recovered',
        'admin_charges',
        'tds_amount',
        'amount_refundable',
        'amount_refunded',
        'user_dues',
        'company_dues',
        'status',                 // pending | processing | completed | rejected | cancelled
        'request_document',       // user-uploaded supporting-docs PDF
        'courier_acknowledged',   // 1 = user will courier hard copies to head office
        'payment_method',
        'transaction_id',
        'proof',
        'notes',
        'initiated_by',
        'processed_by',
        'requested_at',
        'processed_at',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Generates the next sequential refund code, e.g. NG-RF-00001.
     */
    public function nextRefundCode(string $prefix = 'NG-RF-'): string
    {
        $last = $this->select('refund_code')
            ->like('refund_code', $prefix, 'after')
            ->orderBy('id', 'DESC')
            ->first();

        $n = 0;
        if ($last && !empty($last['refund_code'])) {
            $n = (int) preg_replace('/\D/', '', substr($last['refund_code'], strlen($prefix)));
        }
        return $prefix . str_pad((string) ($n + 1), 5, '0', STR_PAD_LEFT);
    }
}
