<?php namespace App\Services;

use App\Models\SettingModel;

/**
 * Late-payment penalties: 1% per day on overdue principal, for every plan.
 *
 * Before this, "penalty" was only ever a sentence in a notification. The member
 * was told a figure was accruing and that their account would be deactivated by
 * day 15; nothing accrued and nothing was deactivated. This charges it.
 *
 * Three rules shape everything here.
 *
 * 1. A penalty is a SEPARATE PAYABLE. It never touches payments.balance, so it
 *    can never reach calculatePassUpBonus() — which pays the upline a percentage
 *    of amount_paid. A sponsor must not earn commission on a downline's late
 *    fee. It is also excluded from refunds and from "total received".
 *
 * 2. TDS ACCRUES NOTHING. TDS is paid by the member straight to the government,
 *    never to the company. Until it is paid the unit cannot be registered
 *    through the land-registry process, and withdrawals can be held to the
 *    extent of the TDS — those are the levers, not a penalty. So the base is
 *    the outstanding balance MINUS unpaid TDS.
 *
 *    This is not theoretical: 11 sales in the live data carry a balance exactly
 *    equal to their TDS (₹18,630 total, all 'Approved'). Without this rule they
 *    would accrue 1%/day on money nobody owes the company, and on an ₹810
 *    "balance" the penalty would have passed the debt itself inside four months.
 *
 * 3. ONE ROW PER SALE PER DAY, guarded by UNIQUE(sale_id, accrual_date). The
 *    daily job is therefore idempotent — re-running it, or catching up after an
 *    outage, cannot double-charge a day.
 */
class PenaltyService
{
    /**
     * Days from the first payment before a plan is overdue. Must agree with
     * PaymentModel::buildPendingPurchaseForSale(), which drives what the member
     * is shown — if these two disagree, the dashboard promises one deadline and
     * the ledger charges from another.
     */
    public const WINDOW_DAYS = [
        'full'  => 7,
        'part'  => 30,
        '90day' => 90,
        'emi'   => 365,
    ];
    private const DEFAULT_WINDOW = 30;

    protected SettingModel $settings;
    protected $db;

    public function __construct()
    {
        $this->settings = new SettingModel();
        $this->db       = \Config\Database::connect();
    }

    /** Master switch — lets accrual be stopped without a code change. */
    public function isEnabled(): bool
    {
        return (string) ($this->settings->getSetting('penalty_enabled') ?? '1') === '1';
    }

    public function ratePercent(): float
    {
        return (float) ($this->settings->getSetting('penalty_rate_percent') ?? 1.00);
    }

    public function graceDays(): int
    {
        return (int) ($this->settings->getSetting('penalty_grace_days') ?? 0);
    }

    /** GST on the penalty — a service charge, taxed apart from the sale. */
    public function gstPercent(): float
    {
        return (float) ($this->settings->getSetting('penalty_gst_percent') ?? 0.00);
    }

    public function windowDaysFor(?string $plan): int
    {
        $plan = strtolower(trim((string) $plan));
        return self::WINDOW_DAYS[$plan] ?? self::DEFAULT_WINDOW;
    }

    /**
     * The window for one sale, read from the terms it was SOLD UNDER.
     *
     * Prefer this over windowDaysFor(). The constant table above reflects
     * today's plans, so using it charges a sale under a window that may have
     * changed since the member agreed to it. The snapshot on the row does not
     * move. Rows without one fall back to the table, unchanged.
     *
     * @param array<string,mixed> $sale a payments row
     */
    public function windowDaysForSale(array $sale): int
    {
        if (! empty($sale['plan_terms'])) {
            return (new \App\Services\PlanTermsService())->overdueWindowDaysFor($sale);
        }

        return $this->windowDaysFor($sale['plan'] ?? null);
    }

    /**
     * Every sale with an open balance, with the numbers accrual needs.
     *
     * Only checked money counts (owner's rule): a payment still waiting for approval, which anyone can enter,
     * must not lower the fee, and a booking nobody has approved yet is not charged. What is owed is the price on
     * the first approved payment less every approved payment, the same sum the member is shown. The stored
     * `balance` of a row is a snapshot that goes wrong when instalments are approved out of order.
     *
     * `penalty_base` (see baseFor) takes unpaid TDS off again, and TDS already paid to the government settles
     * its part of the price here, so TDS is never charged either way.
     *
     * A sale is (sale_id, id_user): live data holds sale IDs shared between members.
     * A property sale is charged only once its agreement for sale is recorded.
     */
    public function openSales(): array
    {
        return $this->db->query(
            "SELECT f.sale_id,
                    f.id_user,
                    f.project_id,
                    COALESCE(NULLIF(f.plan,''),'part') AS plan,
                    /* the terms the sale was made under, so editing a plan cannot move old deadlines */
                    f.plan_terms,
                    f.amount_billed - t.paid - t.paid_tds AS balance,
                    t.unpaid_tds,
                    /* deadlines start with the agreement when that is later (RERA section 13) */
                    CASE WHEN a.created_at > t.first_payment_date THEN a.created_at
                         ELSE t.first_payment_date END AS first_payment_date
               FROM (
                    SELECT sale_id, id_user,
                           SUM(amount_paid) AS paid,
                           SUM(CASE WHEN tds_status = 'Paid' THEN tds_amount ELSE 0 END) AS paid_tds,
                           SUM(CASE WHEN COALESCE(tds_status,'') <> 'Paid' THEN tds_amount ELSE 0 END) AS unpaid_tds,
                           MIN(payment_date) AS first_payment_date
                      FROM payments
                     WHERE status IN ('Part','Approved')
                     GROUP BY sale_id, id_user
               ) AS t
               JOIN payments f ON f.id = (
                    SELECT p.id FROM payments p
                     WHERE p.sale_id = t.sale_id AND p.id_user = t.id_user AND p.status IN ('Part','Approved')
                     ORDER BY p.payment_date ASC, p.id ASC
                     LIMIT 1)
               LEFT JOIN sale_agreements a ON a.sale_id = t.sale_id AND a.id_user = t.id_user
              WHERE f.amount_billed - t.paid - t.paid_tds > 0
                /* a property sale is not charged while its balance cannot be paid, i.e. before the agreement */
                AND (a.id IS NOT NULL OR NOT EXISTS (
                     SELECT 1 FROM payments u WHERE u.sale_id = t.sale_id AND u.id_user = t.id_user AND u.sold_units > 0))"
        )->getResultArray();
    }

    /**
     * The amount a day's penalty is charged on: outstanding principal only.
     *
     * @param float $balance    the sale's outstanding balance
     * @param float $unpaidTds  TDS not yet paid to the government
     */
    public function baseFor(float $balance, float $unpaidTds): float
    {
        return max(0.0, round($balance - $unpaidTds, 2));
    }

    /**
     * How many days past the deadline $onDate is. 0 or less means not overdue.
     */
    public function daysOverdue(string $firstPaymentDate, ?string $plan, string $onDate): int
    {
        return $this->daysOverdueForSale(
            ['plan' => $plan], $firstPaymentDate, $onDate
        );
    }

    /**
     * As daysOverdue(), but reading the window from the sale's own frozen terms
     * rather than from today's constant table.
     *
     * @param array<string,mixed> $sale a payments row (plan_terms, or plan)
     */
    public function daysOverdueForSale(array $sale, string $firstPaymentDate, string $onDate): int
    {
        $start = strtotime($firstPaymentDate);
        $now   = strtotime($onDate);
        if (!$start || !$now) {
            return 0;
        }
        $elapsed = (int) floor(($now - $start) / 86400);
        return max(0, $elapsed - $this->windowDaysForSale($sale) - $this->graceDays());
    }

    /**
     * Charge one day's penalty for one sale, if it is overdue and not already
     * charged for that date.
     *
     * @return array{charged: bool, amount: float, reason: string}
     */
    public function accrueDay(array $sale, string $onDate): array
    {
        if (!$this->isEnabled()) {
            return ['charged' => false, 'amount' => 0.0, 'reason' => 'penalties disabled'];
        }

        $base = $this->baseFor((float) $sale['balance'], (float) $sale['unpaid_tds']);
        if ($base <= 0) {
            // Whole balance is unpaid TDS — owed to the government, not to us.
            return ['charged' => false, 'amount' => 0.0, 'reason' => 'no principal outstanding (TDS only)'];
        }

        $overdue = $this->daysOverdueForSale($sale, (string) $sale['first_payment_date'], $onDate);
        if ($overdue <= 0) {
            return ['charged' => false, 'amount' => 0.0, 'reason' => 'within the plan window'];
        }

        $rate   = $this->ratePercent();
        $amount = round($base * ($rate / 100), 2);
        if ($amount <= 0) {
            return ['charged' => false, 'amount' => 0.0, 'reason' => 'rate is zero'];
        }

        // UNIQUE(sale_id, accrual_date) is the real guard; this check just keeps
        // the common case out of the error path.
        $exists = $this->db->table('payment_penalties')
            ->where('sale_id', $sale['sale_id'])
            ->where('accrual_date', $onDate)
            ->countAllResults();
        if ($exists > 0) {
            return ['charged' => false, 'amount' => 0.0, 'reason' => 'already charged for this date'];
        }

        try {
            $this->db->table('payment_penalties')->insert([
                'sale_id'        => $sale['sale_id'],
                'id_user'        => (int) $sale['id_user'],
                'project_id'     => $sale['project_id'] !== null ? (int) $sale['project_id'] : null,
                'plan'           => $sale['plan'] ?? null,
                'accrual_date'   => $onDate,
                'base_amount'    => $base,
                'rate_percent'   => $rate,
                'penalty_amount' => $amount,
                'days_overdue'   => $overdue,
                'status'         => 'outstanding',
            ]);
        } catch (\Throwable $e) {
            // Lost a race with a concurrent run; the other one charged the day.
            if (str_contains($e->getMessage(), '1062') || stripos($e->getMessage(), 'duplicate') !== false) {
                return ['charged' => false, 'amount' => 0.0, 'reason' => 'already charged for this date'];
            }
            throw $e;
        }

        return ['charged' => true, 'amount' => $amount, 'reason' => 'charged'];
    }

    /**
     * What a member still owes in penalties on a sale, net of waivers and
     * anything already paid.
     */
    public function outstandingFor(string $saleId): float
    {
        $row = $this->db->query(
            "SELECT COALESCE(SUM(penalty_amount - waived_amount - paid_amount), 0) AS due
               FROM payment_penalties
              WHERE sale_id = ? AND status <> 'waived'",
            [$saleId]
        )->getRowArray();
        return max(0.0, round((float) ($row['due'] ?? 0), 2));
    }

    /** Same, for every sale a member holds. */
    public function outstandingForUser(int $userId): float
    {
        $row = $this->db->query(
            "SELECT COALESCE(SUM(penalty_amount - waived_amount - paid_amount), 0) AS due
               FROM payment_penalties
              WHERE id_user = ? AND status <> 'waived'",
            [$userId]
        )->getRowArray();
        return max(0.0, round((float) ($row['due'] ?? 0), 2));
    }

    /** A sale's penalty rows, newest first, for the member and admin views. */
    public function ledgerFor(string $saleId): array
    {
        return $this->db->table('payment_penalties')
            ->where('sale_id', $saleId)
            ->orderBy('accrual_date', 'DESC')
            ->get()->getResultArray();
    }

    /**
     * Waive penalties on a sale — all of them, or part.
     *
     * The owner's rule: the admin may forgive some or all of it when the member
     * settles. Waivers are applied oldest-first so a partial waiver clears the
     * longest-standing charges, and every row keeps who waived it, when and why.
     * Nothing is deleted — the charge and its forgiveness stay as separate facts.
     *
     * @param float|null $amount NULL waives everything outstanding
     * @return array{waived: float, rows: int}
     */
    public function waive(string $saleId, int $adminUserId, ?float $amount = null, string $reason = ''): array
    {
        $rows = $this->db->table('payment_penalties')
            ->where('sale_id', $saleId)
            ->where('status', 'outstanding')
            ->orderBy('accrual_date', 'ASC')
            ->get()->getResultArray();

        $remaining = $amount === null ? PHP_FLOAT_MAX : max(0.0, $amount);
        $waived    = 0.0;
        $touched   = 0;
        $now       = date('Y-m-d H:i:s');

        foreach ($rows as $r) {
            if ($remaining <= 0) {
                break;
            }
            $due = round((float) $r['penalty_amount'] - (float) $r['waived_amount'] - (float) $r['paid_amount'], 2);
            if ($due <= 0) {
                continue;
            }

            $take = min($due, $remaining);
            $newWaived = round((float) $r['waived_amount'] + $take, 2);
            // Only fully-forgiven rows become 'waived'; a part-waived row stays
            // outstanding for the remainder, so it keeps showing up as owed.
            $fully = ($newWaived + (float) $r['paid_amount']) >= ((float) $r['penalty_amount'] - 0.01);

            $this->db->table('payment_penalties')->where('id', $r['id'])->update([
                'waived_amount' => $newWaived,
                'status'        => $fully ? 'waived' : 'outstanding',
                'waived_by'     => $adminUserId,
                'waived_at'     => $now,
                'waive_reason'  => $reason !== '' ? mb_substr($reason, 0, 255) : null,
            ]);

            $waived    = round($waived + $take, 2);
            $remaining = round($remaining - $take, 2);
            $touched++;
        }

        return ['waived' => $waived, 'rows' => $touched];
    }
}
