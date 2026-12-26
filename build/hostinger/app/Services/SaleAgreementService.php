<?php

namespace App\Services;

/**
 * RERA section 13(1): until a written agreement for sale is signed and registered, no more than ten per cent of the
 * price is taken. An admin records that agreement against the sale; until then every way of paying stops at 10%,
 * and no deadline or late fee runs.
 *
 * "Price" is the net amount billed on the sale's first unit row. Registration fees (no units) are not limited.
 */
class SaleAgreementService
{
    public const CAP_PERCENT = 10;

    /** Money received or still waiting for verification: all of it counts towards the limit. */
    public const OPEN_STATUSES = ['New', 'AVerified', 'Part', 'Approved'];

    /** Money accounts have confirmed. */
    public const CONFIRMED_STATUSES = ['Part', 'Approved'];

    private $db;

    public function __construct($db = null)
    {
        $this->db = $db ?? \Config\Database::connect();
    }

    /** The most that may be received on a sale of this price before its agreement, in whole rupees. */
    public static function cap(float $price): int
    {
        return (int) floor(round($price * self::CAP_PERCENT / 100, 2));
    }

    public static function message(float $room): string
    {
        $rule = 'Until your registered agreement for sale is recorded, only ' . self::CAP_PERCENT
            . '% of the price can be paid (RERA section 13).';

        return $room >= 1
            ? $rule . ' You can pay up to ₹' . number_format(floor($room), 0) . ' now.'
            : $rule . ' That amount is already received or waiting for verification.';
    }

    public function find(string $saleId, int $userId): ?array
    {
        return $this->db->table('sale_agreements')->where('sale_id', $saleId)->where('id_user', $userId)
            ->get()->getRowArray() ?: null;
    }

    /**
     * How much more may be received before the agreement. Null when there is no limit: the agreement is recorded,
     * or this is not a property sale.
     */
    public function room(string $saleId, int $userId, array $statuses = self::OPEN_STATUSES, int $exceptPaymentId = 0): ?float
    {
        if ($this->find($saleId, $userId) !== null) {
            return null;
        }
        $first = $this->db->table('payments')->select('amount_billed')
            ->where('sale_id', $saleId)->where('id_user', $userId)->where('sold_units >', 0)->where('status !=', 'Rejected')
            ->orderBy('id', 'ASC')->limit(1)->get()->getRowArray();
        if (! $first) {
            return null;
        }
        $got = $this->db->table('payments')->selectSum('amount_paid', 'total')
            ->where('sale_id', $saleId)->where('id_user', $userId)->where('id !=', $exceptPaymentId)
            ->whereIn('status', $statuses)->get()->getRowArray();

        return max(0.0, self::cap((float) $first['amount_billed']) - (float) ($got['total'] ?? 0));
    }

    /** Why this amount cannot be taken on the sale yet, or null when it can. */
    public function refusal(string $saleId, int $userId, float $amount, array $statuses = self::OPEN_STATUSES, int $exceptPaymentId = 0): ?string
    {
        $room = $this->room($saleId, $userId, $statuses, $exceptPaymentId);

        return $room === null || $amount <= $room + 0.01 ? null : self::message($room);
    }

    /** When the payment deadlines start: the first payment, or the day the agreement was recorded if that is later. */
    public static function deadlineStart(?string $firstPaymentDate, ?array $agreement): ?string
    {
        $recorded = $agreement['created_at'] ?? null;

        return $recorded !== null && strtotime($recorded) > strtotime((string) $firstPaymentDate) ? $recorded : $firstPaymentDate;
    }

    /** Records the agreement, or corrects it. The first recording date stays: deadlines started then. */
    public function record(string $saleId, int $userId, string $number, string $registeredOn, ?string $storedFile, int $adminId): void
    {
        $row = ['agreement_no' => $number, 'registered_on' => $registeredOn, 'recorded_by' => $adminId];
        if ($storedFile !== null) {
            $row['file'] = $storedFile;
        }
        $old = $this->find($saleId, $userId);
        if ($old !== null) {
            $this->db->table('sale_agreements')->where('id', $old['id'])->update($row);

            return;
        }
        $this->db->table('sale_agreements')->insert($row + [
            'sale_id' => $saleId, 'id_user' => $userId, 'created_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
