<?php namespace App\Models;

use CodeIgniter\Model;

class CouponModel extends Model
{
    protected $table = 'coupons';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        // project_id: NULL = redeemable against any project. Adding it makes a
        // coupon attributable and filterable; it does NOT restrict redemption —
        // coupons are redeemed by code, and gating that is a separate change.
        'code', 'project_id', 'description', 'type', 'value', 'min_purchase',
        'usage_limit', 'times_used', 'expires_at', 'is_active', 'user_id', 'ref_code',
        'is_bulk', 'created_by_user_id',
        'assigned_broker_id', 'assigned_ref_code', 'assigned_at'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Validation Rules for CRUD operations
    protected $validationRules = [
        'code' => 'required|alpha_numeric_punct|max_length[50]|is_unique[coupons.code,id,{id}]',
        'type' => 'required|in_list[fixed,percent]',
        'value' => 'required|numeric|greater_than[0]',
        'min_purchase' => 'permit_empty|numeric|greater_than_equal_to[0]',
        'usage_limit' => 'required|integer|greater_than_equal_to[0]',
        'expires_at' => 'permit_empty|valid_date',
    ];
    
    // Custom messages for validation
    protected $validationMessages = [
        'code' => [
            'is_unique' => 'This coupon code already exists.'
        ]
    ];

    // In app/Models/CouponModel.php

    /**
     * Finds the coupon by code, increments the times_used count, and checks for deactivation.
     *
     * For pre-generated broker-pool coupons (is_bulk = 1) that have not yet
     * been assigned to anyone (user_id = 0), the real redeeming user's
     * details are stamped onto the row at this point — turning the
     * 'BROKER POOL' / 0 placeholders into the actual user, ref_code and
     * name. Regular per-user coupons are left untouched by that logic.
     *
     * @param string     $couponCode The unique code of the coupon (e.g., 'SAVE20').
     * @param array|null $redeemer   Optional ['user_id','ref_code','name'] of the
     *                               broker who is redeeming the coupon right now.
     * @return bool
     */
    /**
     * How many purchases have actually spent this note, read from payments.
     *
     * times_used was only ever moved by incrementUsage(), and the bank / UPI
     * path did not know the code when a note was combined with a real
     * payment, so those uses were never counted and the note stayed
     * Available. Payments recorded since the fix carry "CN:<code>" in their
     * notes; older ones are recognised as the owner's credit-note purchases
     * made after the note was issued for exactly its value.
     * Pending (gateway in flight), Rejected and Abandoned rows do not count.
     */
    /**
     * Business rule: one credit note, one use. A member who needs another is
     * issued a NEW note by admin. usage_limit is kept at 1 on every note; this
     * constant is what the code enforces, so an older row saved with a higher
     * or "unlimited" (0) limit is still single-use.
     */
    public const USES_PER_NOTE = 1;

    /** True once the note has been spent on a purchase. */
    public static function isSpent(array $coupon): bool
    {
        return (int) ($coupon['times_used'] ?? 0) >= self::USES_PER_NOTE;
    }

    public function countRealUses(array $coupon): int
    {
        $code = strtoupper((string) ($coupon['code'] ?? ''));
        if ($code === '') {
            return 0;
        }
        $db = \Config\Database::connect();
        $live = static function ($b) {
            return $b->whereNotIn('status', ['Pending', 'Rejected', 'Abandoned']);
        };

        $tagged = (int) $live($db->table('payments'))
            ->groupStart()
                ->like('notes', 'CN:' . $code)
                ->orWhere('transaction_id', $code)
            ->groupEnd()
            ->countAllResults();

        $legacy = 0;
        $owner  = (int) ($coupon['user_id'] ?? 0);
        if ($owner > 0 && ($coupon['type'] ?? 'fixed') === 'fixed') {
            $b = $live($db->table('payments'))
                ->where('id_user', $owner)
                ->where('is_coupon', 1)
                ->where('ABS(coupon_applied_amount - ' . (float) ($coupon['value'] ?? 0) . ') < 0.01', null, false)
                ->where("(notes IS NULL OR notes NOT LIKE '%CN:%')", null, false)
                ->groupStart()
                    ->where('transaction_id IS NULL', null, false)
                    ->orWhere('transaction_id !=', $code)
                ->groupEnd();
            if (!empty($coupon['created_at'])) {
                $b->where('created_at >=', $coupon['created_at']);
            }
            $legacy = (int) $b->countAllResults();
        }

        return $tagged + $legacy;
    }

    /**
     * Bring times_used / is_active in line with the payments that really used
     * the note. Never lowers times_used (the gateway path counts on success).
     * Returns the possibly-updated row.
     */
    public function syncUsage(array $coupon): array
    {
        try {
            $real = $this->countRealUses($coupon);
        } catch (\Throwable $e) {
            log_message('error', 'Coupon usage sync failed for ' . ($coupon['code'] ?? '?') . ': ' . $e->getMessage());
            return $coupon;
        }
        $before = (int) ($coupon['times_used'] ?? 0);
        $used   = max($before, $real);
        $limit  = self::USES_PER_NOTE;   // single use, whatever the row says
        $update = [];
        if ($used !== $before) {
            $update['times_used'] = $used;
        }
        if ($limit > 0 && $used >= $limit && (int) ($coupon['is_active'] ?? 0) === 1) {
            $update['is_active'] = 0;
        }
        if ($update && !empty($coupon['id'])) {
            $this->skipValidation(true)->update((int) $coupon['id'], $update);
            $this->skipValidation(false);
            $coupon = array_merge($coupon, $update);
        }
        return $coupon;
    }

    public function incrementUsage(string $couponCode, ?array $redeemer = null): bool
    {
        // 1. Find the coupon using the unique code
        $coupon = $this->where('code', strtoupper($couponCode))->first();

        if (!$coupon) {
            return false; // Coupon not found
        }

        // Idempotency guard: a fully-used coupon is never incremented again.
        // Two success handlers (gatewayCallback + gatewayWebhook) can both fire
        // for one payment; this keeps times_used from exceeding usage_limit and
        // makes the second call a harmless no-op.
        if (self::isSpent($coupon)) {
            return true;   // already spent: single use
        }

        $couponId = $coupon['id'];
        $newTimesUsed = $coupon['times_used'] + 1;
        $updateData = [
            'times_used' => $newTimesUsed
        ];

        // 2. Check if the usage limit has been reached
        if ($newTimesUsed >= self::USES_PER_NOTE) {   // single use: spent now
            $updateData['is_active'] = 0; // Deactivate the coupon
        }

        // 2b. Stamp the real user onto an as-yet-unassigned bulk coupon.
        //     Only fires for broker-pool coupons that still carry the
        //     placeholder (user_id = 0) — so a coupon is stamped once, by
        //     the first broker who actually redeems it.
        if (!empty($coupon['is_bulk']) && (int) $coupon['user_id'] === 0 && !empty($redeemer)) {
            if (!empty($redeemer['user_id'])) {
                $updateData['user_id'] = (int) $redeemer['user_id'];
            }
            if (!empty($redeemer['ref_code'])) {
                $updateData['ref_code'] = $redeemer['ref_code'];
            }
            if (!empty($redeemer['name'])) {
                $updateData['description'] = $redeemer['name'];
            }
        }

        // 3. Update the record by ID
        return $this->update($couponId, $updateData);
    }

    /**
     * Computes the next sequential credit-note code for a given year
     * (e.g. "DF-2026-0034"), based on the highest existing code.
     * Shared by the single-coupon and bulk-coupon generators.
     *
     * @param string $year  Four-digit year.
     * @return int           The next sequence number (1-based).
     */
    public function getNextSequence(string $year): int
    {
        $lastCoupon = $this->getLastCouponByYear($year);

        $nextSequence = 1;
        if (!empty($lastCoupon) && !empty($lastCoupon['code'])) {
            $parts = explode('-', $lastCoupon['code']);
            if (isset($parts[2])) {
                $nextSequence = (int) $parts[2] + 1;
            }
        }

        return $nextSequence;
    }

    /**
     * Finds the most recently created coupon for a specific year
     * so we can increment the sequence correctly.
     */
    public function getLastCouponByYear(string $year)
    {
        // It searches the 'code' column for anything starting with 'DF-YYYY-'
        // and orders it by the highest ID first to get the latest one.
        return $this->where('code LIKE', "DF-$year-%")
                    ->orderBy('id', 'DESC')
                    ->first();
    }
}