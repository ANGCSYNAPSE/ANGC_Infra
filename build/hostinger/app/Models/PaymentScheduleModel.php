<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * PaymentScheduleModel — bespoke, admin-granted instalment schedules that let a
 * user clear an outstanding balance on a purchase (sale_id) over time.
 *
 * The paid/due state of each instalment is NOT stored; it is derived from the
 * live "total paid so far" for the sale (see PaymentModel::buildPendingPurchaseForSale),
 * so this model only persists the plan (due date + amount per instalment).
 */
class PaymentScheduleModel extends Model
{
    protected $table         = 'payment_schedules';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $allowedFields = [
        'user_id', 'sale_id', 'instalment_no', 'due_date', 'amount', 'note', 'granted_by',
    ];

    /** All instalments of the active schedule for a sale, in order. */
    public function getForSale(int $userId, string $saleId): array
    {
        return $this->where('user_id', $userId)
            ->where('sale_id', $saleId)
            ->orderBy('instalment_no', 'ASC')
            ->findAll();
    }

    /** True when the sale has an admin-granted delayed schedule. */
    public function hasSchedule(int $userId, string $saleId): bool
    {
        return $this->where('user_id', $userId)->where('sale_id', $saleId)->countAllResults() > 0;
    }

    /** Remove any existing schedule for a sale (used before re-granting / on revoke). */
    public function clearForSale(int $userId, string $saleId): void
    {
        $this->where('user_id', $userId)->where('sale_id', $saleId)->delete();
    }

    /**
     * Generate N equal instalments that sum EXACTLY to $balance, spaced by
     * $frequency starting on $startDate, and persist them (replacing any
     * existing schedule for the sale). The final instalment absorbs the
     * rounding remainder so the total is exact.
     *
     * @param string $frequency 'weekly' | 'fortnightly' | 'monthly'
     * @return array the generated instalment rows (as stored)
     */
    public function generate(
        int $userId,
        string $saleId,
        float $balance,
        int $count,
        string $frequency,
        string $startDate,
        ?int $grantedBy = null,
        ?string $note = null
    ): array {
        $count   = max(1, (int) $count);
        $balance = round((float) $balance, 2);

        // Base (rounded down to paise) for every instalment except the last.
        $base = floor(($balance / $count) * 100) / 100;

        // Interval between instalments, as a (unit, multiplier) so instalment i
        // falls on start + (i-1)·interval.
        $freqMap = [
            'weekly'      => ['unit' => 'week',  'mult' => 1],
            'fortnightly' => ['unit' => 'week',  'mult' => 2],
            'monthly'     => ['unit' => 'month', 'mult' => 1],
        ];
        $f = $freqMap[$frequency] ?? $freqMap['monthly'];

        $startTs = strtotime($startDate) ?: time();
        $rows    = [];
        $running = 0.0;
        for ($i = 1; $i <= $count; $i++) {
            $amount = ($i < $count) ? $base : round($balance - $running, 2); // last absorbs remainder
            $running += $amount;
            // Instalment i is due (i-1) intervals after the start date.
            $offset = ($i - 1) * $f['mult'];
            $dueTs  = strtotime('+' . $offset . ' ' . $f['unit'], $startTs) ?: $startTs;
            $rows[] = [
                'user_id'       => $userId,
                'sale_id'       => $saleId,
                'instalment_no' => $i,
                'due_date'      => date('Y-m-d', $dueTs ?: $startTs),
                'amount'        => number_format($amount, 2, '.', ''),
                'note'          => $note,
                'granted_by'    => $grantedBy,
            ];
        }

        $this->clearForSale($userId, $saleId);
        $this->insertBatch($rows);

        return $this->getForSale($userId, $saleId);
    }
}
