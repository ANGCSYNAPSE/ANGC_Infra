<?php

namespace App\Services;

use Config\Database;

/**
 * RefundService
 * -----------------------------------------------------------------------------
 * Refund / cancellation execution + commission clawback + lien handling.
 *
 *  • executeRefund()       — orchestrates a full refund for a sale: creates the
 *    refund record, claws back commission, releases the units for resale and
 *    updates the project counts. Transaction-wrapped & atomic.
 *
 *  • clawbackCommissions() — reverses the Direct + Pass-up income a sale
 *    generated. It recovers INSTANTLY from the upline's available withdrawal
 *    balance (the reversed income itself, and — if that was already withdrawn —
 *    any other available income they hold). Only the part that cannot be covered
 *    by their current balance becomes a LIEN, held back from the buyer's refund
 *    until the member earns enough future commission to clear it. (Lifetime
 *    income is not reversed — it is a pooled bonus not attributable to a sale.)
 *
 *  • applyToLiens()        — called from the live distribution flow whenever a
 *    member earns new Direct/Pass-up; recovers any open lien first and releases
 *    the matching held refund amount.
 *
 * clawbackCommissions() and applyToLiens() are transaction-agnostic; executeRefund()
 * manages its own transaction.
 */
class RefundService
{
    protected $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    private function now(): string
    {
        return date('Y-m-d H:i:s');
    }

    /** The registry stages from which the land is registered (see RegistryController::STAGE_STAMP). */
    public const REGISTRY_DONE = ['Processed', 'Received', 'Scanned', 'Uploaded', 'Delivered'];

    /**
     * Is the registry done for this sale's payment rows? A booking names the member and project, not the sale, so
     * by the owner's rule a done registry of the member blocks refunds of that project (a booking from before
     * bookings carried a project blocks too).
     */
    public static function registryDone(array $rows): bool
    {
        foreach ($rows as $r) {
            if ((int) ($r['registry_status'] ?? 0) === 1) {
                return true;
            }
        }
        $users    = array_values(array_unique(array_filter(array_map('intval', array_column($rows, 'id_user')))));
        $projects = array_values(array_unique(array_filter(array_map('intval', array_column($rows, 'project_id')))));
        if ($users === [] || $projects === []) {
            return false;
        }

        return \Config\Database::connect()->table('registry_bookings')
            ->whereIn('user_id', $users)->whereIn('status', self::REGISTRY_DONE)
            ->groupStart()->whereIn('project_id', $projects)->orWhere('project_id', null)->groupEnd()
            ->countAllResults() > 0;
    }

    /** Used when neither the member, the project nor the company has set a figure. */
    public const DEFAULT_ADMIN_CHARGE_PER_UNIT = 10000.0;

    /** settings key holding an admin-chosen charge for one member. */
    public static function memberChargeKey(int $userId): string
    {
        return 'refund_admin_cost_per_unit:user:' . $userId;
    }

    /** The member's own charge, or NULL when they use the project / company figure. */
    public function memberChargeOverride(int $userId): ?float
    {
        if ($userId <= 0) {
            return null;
        }
        $v = $this->getSetting(self::memberChargeKey($userId));
        return ($v === null || $v === '') ? null : max(0.0, (float) $v);
    }

    /**
     * Refund admin charge per unit — the ONE place this is decided, so the
     * estimate the member sees, the request that is saved and the refund the
     * admin executes always use the same figure. (The estimate read the
     * per-project value while the saved request read only the company value,
     * so the two could disagree.)
     *
     *   member override (Profile → Admin Actions → Request Refund)
     *   -> project override -> company setting -> DEFAULT_ADMIN_CHARGE_PER_UNIT
     */
    public function adminChargePerUnit(int $userId, int $projectId): float
    {
        $own = $this->memberChargeOverride($userId);
        if ($own !== null) {
            return $own;
        }
        return max(0.0, (new ProjectSettingService())->getFloat(
            'refund_admin_cost_per_unit', $projectId > 0 ? $projectId : null, self::DEFAULT_ADMIN_CHARGE_PER_UNIT
        ));
    }

    private function getSetting(string $key, $default = null)
    {
        $r = $this->db->table('settings')->select('value')->where('key', $key)->get()->getRowArray();
        return $r['value'] ?? $default;
    }

    /**
     * Refundable-commission cap % (band above it is retained, not clawed back),
     * resolved for the project the commission was earned in.
     *
     * The cap is measured against that project's own rank ceiling, and ceilings
     * are per project. A single company-wide 14.5 therefore means something
     * different in each ladder the moment they diverge — a cap deliberately set
     * two points below an 18% ceiling becomes a cap two points ABOVE a 12% one,
     * silently protecting nothing.
     *
     * Kept as a typed number rather than derived from the ladder: the owner's
     * decision (2026-08-03) is to set a cap deliberately below the ceiling, which
     * only stays meaningful if it is stated rather than tracked.
     */
    private function refundableCapPct(?int $projectId = null): float
    {
        return $this->projectSettings()
            ->getFloat('commission_refundable_cap_percent', $projectId, 14.5);
    }

    private function projectSettings(): \App\Services\ProjectSettingService
    {
        static $svc = null;
        return $svc ??= new \App\Services\ProjectSettingService();
    }

    /** Current rank_value (%) of a user — the top of their commission band. */
    private function userRankPct(int $userId): float
    {
        static $cache = [];
        if (!array_key_exists($userId, $cache)) {
            $row = $this->db->query(
                "SELECT rk.rank_value v FROM users u JOIN ranks rk ON rk.rank_id = u.rank_id WHERE u.id = ? LIMIT 1",
                [$userId]
            )->getRow();
            $cache[$userId] = (float) ($row->v ?? 0);
        }
        return $cache[$userId];
    }

    /** The differential % recorded on a commission row (e.g. "3.5%" -> 3.5). */
    private function diffPct(?string $details): float
    {
        $d = $details ? json_decode($details, true) : null;
        return (float) str_replace('%', '', (string) (is_array($d) ? ($d['rank_differential'] ?? '') : ''));
    }

    /**
     * The portion of a commission row that sits ABOVE the refundable cap — the
     * protected top band (e.g. 14.5%→18%). This is NOT clawed back on a refund
     * and NOT shown in the distribution. Returns 0 for any recipient whose band
     * top (their rank %) is at or below the cap. A row whose band straddles the
     * cap is split, retaining only the slice above it.
     *
     * @param array $inc commission row with id_user, income_details, income_amount
     */
    public function retainedAboveCap(array $inc): float
    {
        // The income row carries the project the sale belonged to, so the cap is
        // resolved against that project rather than a single global number.
        $cap = $this->refundableCapPct((int) ($inc['project_id'] ?? 0));
        $top = $this->userRankPct((int) ($inc['id_user'] ?? 0));   // band top = recipient rank %
        if ($top <= $cap) {
            return 0.0;
        }
        $diff = $this->diffPct($inc['income_details'] ?? '');
        if ($diff <= 0) {
            return 0.0;
        }
        $bottom      = $top - $diff;
        $excludedPct = $top - max($cap, $bottom);                 // band width above cap in this row
        if ($excludedPct <= 0) {
            return 0.0;
        }
        $amt = (float) ($inc['income_amount'] ?? 0);
        return min($amt, ($excludedPct / $diff) * $amt);
    }

    /**
     * READ-ONLY estimate of a refund's commission recovery. Mirrors
     * clawbackCommissions() without writing anything: of the (capped) commission
     * distributed for a sale, how much can be recovered instantly from members'
     * balances, and how much would become an un-recoverable lien that is
     * adjusted against the buyer's refund.
     *
     * @return array{commission: float, recoverable: float, lien: float}
     */
    public function estimateRecovery(string $saleId, float $fraction = 1.0): array
    {
        $fraction = max(0.0, min(1.0, $fraction));
        $out = ['commission' => 0.0, 'recoverable' => 0.0, 'lien' => 0.0];

        $payRows = $this->db->table('payments')->select('id')->where('sale_id', $saleId)->get()->getResultArray();
        $ids = array_map(static fn($r) => (int) $r['id'], $payRows);
        if (empty($ids)) {
            return $out;
        }
        $in = implode(',', $ids);

        $saleIncomes = $this->db->query(
            "SELECT i.* FROM incomes i
             WHERE i.payment_id IN($in) AND i.income_type IN('direct','passup')
               AND i.status NOT IN('returned','duplicate')"
        )->getResultArray();
        if (empty($saleIncomes)) {
            return $out;
        }

        $saleIncomeIds = array_map(static fn($r) => (int) $r['id'], $saleIncomes);
        $excl = implode(',', $saleIncomeIds) ?: '0';

        // Per-member pool of OTHER available income (a working copy — no writes).
        $pool = [];
        foreach (array_unique(array_map(static fn($r) => (int) $r['id_user'], $saleIncomes)) as $uid) {
            $rows = $this->db->query(
                "SELECT income_amount FROM incomes
                 WHERE id_user = ? AND status = 'available' AND id NOT IN ($excl)",
                [$uid]
            )->getResultArray();
            $pool[$uid] = array_map(static fn($r) => (float) $r['income_amount'], $rows);
        }

        foreach ($saleIncomes as $inc) {
            $uid = (int) $inc['id_user'];
            $amt = (float) $inc['income_amount'];

            // The protected top band above the cap is never recovered (see clawback).
            $retained     = max(0, min($this->retainedAboveCap($inc), $amt));
            $clawableFull = $amt - $retained;
            if ($clawableFull <= 0.001) {
                continue;
            }
            $clawable = round($clawableFull * $fraction, 2);
            if ($clawable <= 0.001) {
                continue;
            }

            // Only income still in 'available' status is recoverable directly
            // (available for lien). Withdrawn / on-hold income is not.
            $rowAvailable   = (($inc['status'] ?? '') === 'available');
            $withdrawnOnRow = $rowAvailable ? min(max((float) ($inc['amount_withdrawn'] ?? 0), 0), $amt) : $amt;
            $availOnRow     = max(0, $amt - $withdrawnOnRow - $retained);

            $recovered = min($clawable, $availOnRow);      // recovered directly from available income
            $shortfall = $clawable - $recovered;           // withdrawn / on-hold → pool then lien

            if ($shortfall > 0.001 && !empty($pool[$uid])) {
                foreach ($pool[$uid] as $k => $poolAmt) {
                    if ($shortfall <= 0.001) break;
                    if ($poolAmt <= 0.001) continue;
                    $take = min($shortfall, $poolAmt);
                    $pool[$uid][$k] = $poolAmt - $take;
                    $recovered += $take;
                    $shortfall -= $take;
                }
            }

            $out['commission']  += $clawable;
            $out['recoverable'] += $recovered;
            $out['lien']        += max(0, $shortfall);
        }

        return $out;
    }

    /** Recompute team totals for a member and every sponsor above them (mirrors PaymentController). */
    private function refreshTeamTotalsUpChain(int $userId): void
    {
        try {
            $service = new \App\Services\DownlineService();
            $seen    = [];
            $current = $this->db->table('users')->select('id, sponsor_id')->where('id', $userId)->get()->getRowArray();
            for ($depth = 0; $current && $depth < 60; $depth++) {
                $id = (int) $current['id'];
                if (isset($seen[$id])) {
                    break;   // sponsor cycle
                }
                $seen[$id] = true;
                $service->calculateTeamData($id);
                $ref = trim((string) ($current['sponsor_id'] ?? ''));
                if ($ref === '') {
                    break;
                }
                $current = $this->db->table('users')->select('id, sponsor_id')->where('ref_code', $ref)->get()->getRowArray();
            }
        } catch (\Throwable $e) {
            log_message('error', 'RefundService team-total refresh failed: ' . $e->getMessage());
        }
    }

    private function nextRefundCode(string $prefix = 'NG-RF-'): string
    {
        $last = $this->db->table('refunds')->select('refund_code')
            ->like('refund_code', $prefix, 'after')->orderBy('id', 'DESC')->get()->getRowArray();
        $n = 0;
        if ($last && !empty($last['refund_code'])) {
            $n = (int) preg_replace('/\D/', '', substr($last['refund_code'], strlen($prefix)));
        }
        return $prefix . str_pad((string) ($n + 1), 5, '0', STR_PAD_LEFT);
    }

    /** Recompute a single user's income totals from the incomes table. */
    private function recomputeUserTotals(int $userId): void
    {
        $this->db->query(
            "UPDATE users u
             LEFT JOIN (
                SELECT id_user,
                       SUM(income_amount) AS ti,
                       SUM(CASE WHEN income_type='direct' THEN income_amount ELSE 0 END) AS td,
                       SUM(CASE WHEN income_type='passup' THEN income_amount ELSE 0 END) AS tp
                FROM incomes
                WHERE status NOT IN('duplicate','returned') AND id_user = ?
                GROUP BY id_user
             ) s ON s.id_user = u.id
             SET u.total_income        = COALESCE(s.ti, 0),
                 u.total_direct_income = COALESCE(s.td, 0),
                 u.total_passup_income = COALESCE(s.tp, 0)
             WHERE u.id = ?",
            [$userId, $userId]
        );
    }

    // =========================================================================
    //  REFUND REQUEST  (user-initiated)
    // =========================================================================

    /**
     * Create a PENDING refund request for a sale (no clawback yet). This is what
     * the user raises from the Refund Process page; an admin later runs
     * executeRefund() to action it.
     *
     * @param array $opts ['user_id'=>int (owner, required), 'notes'=>string]
     * @return int  refund id
     * @throws \RuntimeException on validation failure
     */
    /** Fewest units a single refund request may cover (1: a one-unit holding must be refundable). */
    public const MIN_REFUND_UNITS = 1;   // any number of units, including a single unit

    public function createRequest(string $saleId, array $opts = []): int
    {
        $now    = $this->now();
        $userId = (int) ($opts['user_id'] ?? 0);

        $q = $this->db->table('payments')->where('sale_id', $saleId);
        if ($userId) $q->where('id_user', $userId);
        $rows = $q->get()->getResultArray();
        if (empty($rows)) {
            throw new \RuntimeException('Sale not found or it does not belong to your account.');
        }

        $saleUnits = 0;
        foreach ($rows as $r) {
            $saleUnits = max($saleUnits, (int) ($r['sold_units'] ?? 0));
        }
        // Only UNIT-LINKED purchases are refundable. A broker registration
        // payment carries no units and is never refunded here; once a broker is
        // upgraded to Investor their adjusted purchase carries units and so
        // becomes refundable.
        if (self::registryDone($rows)) {
            throw new \RuntimeException('Registry is already completed for this sale — refund not available.');
        }
        if ($saleUnits <= 0) {
            $everRefunded = $this->db->table('refunds')->where('sale_id', $saleId)
                ->where('status', 'completed')->countAllResults() > 0;
            throw new \RuntimeException($everRefunded
                ? 'This sale has already been fully refunded — nothing left to refund.'
                : 'Only unit-linked purchases can be refunded. Broker registration payments are not refundable.');
        }
        // A sale can be refunded in more than one tranche (partial, then the
        // rest later) — only an already-in-flight request blocks a new one, a
        // PAST completed tranche does not. `sold_units`/`amount_paid` are
        // reduced at execution time (see executeRefund()), so what remains
        // here always reflects units not yet claimed by any tranche.
        $exists = $this->db->table('refunds')->where('sale_id', $saleId)
            ->whereIn('status', ['pending', 'processing'])->countAllResults();
        if ($exists > 0) {
            throw new \RuntimeException('A refund request is already in progress for this sale.');
        }

        $verified = ['Approved', 'Part'];
        $units = 0; $paid = 0.0; $tds = 0.0; $billed = 0.0; $projectId = 0; $ownerId = 0;
        foreach ($rows as $p) {
            $units  = max($units,  (int) ($p['sold_units'] ?? 0));
            $billed = max($billed, (float) ($p['amount_billed'] ?? 0));
            if (in_array(($p['status'] ?? ''), $verified, true)) {
                $paid += (float) ($p['amount_paid'] ?? 0);
                // TDS is paid separately to the tax authority and is NOT part of
                // amount_paid. It counts as a real, non-refundable amount only
                // once the user has actually paid it (tds_status = 'Paid'); a
                // still-'Pending' TDS is ignored during the refund.
                if (strcasecmp((string) ($p['tds_status'] ?? ''), 'Paid') === 0) {
                    $tds += (float) ($p['tds_amount'] ?? 0);
                }
            }
            $projectId = $projectId ?: (int) ($p['project_id'] ?? 0);
            $ownerId   = $ownerId   ?: (int) ($p['id_user'] ?? 0);
        }
        // Must be a COMPLETED sale — fully paid & verified — to mirror the UI
        // gate (Request Refund only shows on 'Completed' sales) and stop a
        // crafted request from starting a refund on an unpaid / partial /
        // under-review sale. Applies to both web and mobile-API callers.
        // TDS the member has paid to the government settles that part of the price.
        if ($paid <= 0 || ($billed - $paid - $tds) > 0.01) {
            throw new \RuntimeException('A refund can be requested only after the payment is completed (fully paid and verified).');
        }

        // How many of the REMAINING units this request covers. Defaults to the
        // whole remaining sale (unchanged behaviour for a caller that sends
        // none), otherwise must be at least MIN_REFUND_UNITS and no more than
        // what is left.
        $unitsToRefund = array_key_exists('units', $opts) ? (int) $opts['units'] : $units;
        if ($unitsToRefund <= 0 || $unitsToRefund > $units) {
            throw new \RuntimeException('Choose between ' . self::MIN_REFUND_UNITS . ' and ' . $units . ' units.');
        }
        if ($unitsToRefund < self::MIN_REFUND_UNITS && $unitsToRefund !== $units) {
            throw new \RuntimeException('A refund request must cover at least ' . self::MIN_REFUND_UNITS . ' units.');
        }

        // Scale money to the units actually being requested. Using the SALE'S
        // OWN current paid/units ratio (not the project's list price) keeps the
        // payout tied to what was genuinely paid — any RoI/discount-code
        // benefit is already baked into that ratio equally per unit, so a
        // partial request is never inflated above the actual price paid.
        $fraction = $unitsToRefund / max(1, $units);
        $paid   = round($paid   * $fraction, 2);
        $tds    = round($tds    * $fraction, 2);
        $units  = $unitsToRefund;

        // ── KYC, enforced HERE rather than only in the controllers ──────────
        // A refund pays money out to a bank account, so the account has to be a
        // verified one belonging to a verified person. The web controller
        // checked this; the mobile API controller did not, and both reach this
        // same method — so an app user could raise a refund with no Aadhaar, no
        // PAN and no verified bank account, and it landed in the queue looking
        // exactly like a checked one.
        //
        // Putting it on the service closes that gap for every caller that
        // exists now and every one added later. The controllers keep their own
        // check because they can say it more helpfully (naming the outstanding
        // items, offering the Profile link); this is the backstop that cannot
        // be forgotten.
        //
        // Checked against the sale's OWNER, not the caller: the refund is paid
        // to whoever owns the sale, and staff can act on a member's behalf.
        $owner = $this->db->table('users')
            // Must carry everything KycService reads. It selected only the five
            // online flags, so once the document route existed this row had no
            // online_kyc_enabled, defaulted to "online", and ignored the switch
            // entirely -- the one place that actually authorises a refund.
            ->select('id, entity_type, aadhaar_verified, pan_verified, bank_verified, gst_verified,'
                   . ' online_kyc_enabled, panimage, aadharfimage, aadharbimage')
            ->where('id', $ownerId)->get()->getRowArray();

        if (!\App\Services\KycService::isFullyVerified($owner)) {
            $pending = \App\Services\KycService::pendingChecks($owner);
            throw new \RuntimeException(
                'KYC must be complete before a refund can be requested. Outstanding: '
                . implode(', ', $pending) . '. '
                . \App\Services\KycService::howToComplete($owner, $pending)
            );
        }

        $perUnit = $this->adminChargePerUnit((int) $ownerId, (int) $projectId);
        $admin   = round($perUnit * $units, 2);
        $netDue  = max(0, $paid - $admin);

        $this->db->transBegin();
        try {
            $this->db->table('refunds')->insert([
                'refund_code'          => $this->nextRefundCode(),
                'sale_id'              => $saleId,
                'user_id'              => $ownerId,
                'project_id'           => $projectId,
                'units'                => $units,
                'source'               => 'refund',
                'amount_paid'          => $paid,
                'commission_recovered' => 0,
                'admin_charges'        => $admin,
                'tds_amount'           => $tds,
                'amount_refundable'    => 0,
                'amount_refunded'      => 0,
                'user_dues'            => $netDue,
                'company_dues'         => 0,
                'status'               => 'pending',
                'notes'                => $opts['notes'] ?? null,
                'request_document'     => $opts['request_document'] ?? null,
                'courier_acknowledged' => !empty($opts['courier_ack']) ? 1 : 0,
                'requested_at'         => $now,
                'created_at'           => $now,
                'updated_at'           => $now,
            ]);
            $refundId = (int) $this->db->insertID();

            // Lock the uplines' matching commission immediately so it can't be
            // withdrawn while the request is under review. Only the SHARE of
            // commission proportionate to the units being refunded — a 2-of-10
            // request must not freeze the other 8 units' worth of upline income.
            $this->lockCommissionsForRequest($saleId, $refundId, $fraction);

            if ($this->db->transStatus() === false) {
                $this->db->transRollback();
                throw new \RuntimeException('Could not save the refund request.');
            }
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
        $this->notifyRequested($refundId, $saleId, (int) $ownerId, (int) $projectId, (int) $unitsToRefund);
        return $refundId;
    }

    /**
     * Tell the member what just happened to their refund (real-time toast via
     * the notification stream, plus the bell). $event: processing | paid |
     * completed | rejected. Never throws — the refund step is already saved.
     */
    public function notifyMember(int $refundId, string $event, array $extra = []): void
    {
        try {
            $rf = $this->db->table('refunds')->where('id', $refundId)->get()->getRowArray();
            if (!$rf || (int) ($rf['user_id'] ?? 0) <= 0) {
                return;
            }
            $code  = (string) ($rf['refund_code'] ?? ('#' . $refundId));
            $sale  = (string) ($rf['sale_id'] ?? '');
            $inr   = static fn ($n) => '₹' . number_format((float) $n, 2);
            $map = [
                'processing' => ['Refund initiated — ' . $code,
                    'Your refund for ' . $sale . ' is now being processed. Refundable amount: '
                    . $inr($extra['amount_refundable'] ?? $rf['amount_refundable'] ?? 0) . '. You will be notified when the payment is sent.', 'info'],
                'paid'       => ['Refund payment sent — ' . $code,
                    $inr($extra['amount'] ?? 0) . ' of your refund for ' . $sale . ' has been paid'
                    . (!empty($extra['method']) ? ' by ' . $extra['method'] : '') . '. Balance still due: ' . $inr($extra['due'] ?? 0) . '.', 'success'],
                'completed'  => ['Refund completed — ' . $code,
                    'Your refund for ' . $sale . ' has been paid in full (' . $inr($extra['amount'] ?? $rf['amount_refunded'] ?? 0)
                    . (!empty($extra['method']) ? ', ' . $extra['method'] : '') . ').', 'success'],
                'rejected'   => ['Refund request rejected — ' . $code,
                    'Your refund request for ' . $sale . ' was rejected.'
                    . (!empty($extra['reason']) ? ' Reason: ' . $extra['reason'] : '') . ' Your units remain as they were.', 'danger'],
            ];
            if (!isset($map[$event])) {
                return;
            }
            [$title, $body, $sev] = $map[$event];
            (new \App\Models\NotificationModel())->notifyOnce((int) $rf['user_id'], [
                'project_id' => (int) ($rf['project_id'] ?? 0),
                'title'      => $title,
                'body'       => $body,
                'kind'       => 'refund',
                'severity'   => $sev,
                'link'       => site_url('properties/purchasehistory'),
                'created_by' => (int) (session()->get('user_id') ?? 0),
            ], 'refund-' . $event . '-' . $refundId . '-' . time());
        } catch (\Throwable $e) {
            log_message('error', '[RefundService] notifyMember(' . $event . ') failed for refund ' . $refundId . ': ' . $e->getMessage());
        }
    }

    /**
     * A new refund request: admins see it in their queue (toast + the Sold
     * Property → Refunds badge), the member gets a receipt of the request.
     * Notifying must never undo a request that has been recorded.
     */
    private function notifyRequested(int $refundId, string $saleId, int $ownerId, int $projectId, int $units): void
    {
        try {
            $ntf   = new \App\Models\NotificationModel();
            $admins = (new \App\Services\PaymentNotifier())->staff([1]);
            $who   = $this->db->table('users')->select('first_name, last_name')->where('id', $ownerId)->get()->getRowArray();
            $name  = trim((string) ($who['first_name'] ?? '') . ' ' . (string) ($who['last_name'] ?? '')) ?: 'A member';
            $ntf->fanOutToUsers($admins, [
                'project_id' => $projectId,
                'title'      => 'New refund request — ' . $saleId,
                'body'       => $name . ' has requested a refund of ' . $units . ' unit' . ($units === 1 ? '' : 's') . ' on ' . $saleId . '. Please review it.',
                'kind'       => 'refund',
                'severity'   => 'warning',
                'link'       => site_url('properties/refunds'),
                'created_by' => $ownerId,
            ], static fn (int $uid) => 'refund-requested-' . $refundId . '-staff');
            if ($ownerId > 0) {
                $ntf->notifyOnce($ownerId, [
                    'project_id' => $projectId,
                    'title'      => 'Refund request received — ' . $saleId,
                    'body'       => 'Your refund request for ' . $units . ' unit' . ($units === 1 ? '' : 's') . ' has been received and will be reviewed by our team.',
                    'kind'       => 'refund',
                    'severity'   => 'info',
                    'link'       => site_url('properties/purchasehistory'),
                    'created_by' => $ownerId,
                ], 'refund-requested-' . $refundId);
            }
        } catch (\Throwable $e) {
            log_message('error', '[RefundService] notifyRequested failed for refund ' . $refundId . ': ' . $e->getMessage());
        }
    }

    /**
     * Place a PROVISIONAL ('locked') lien on each upline for the full commission
     * they earned from this sale, and bump commission_lien_balance so the
     * withdrawal flow blocks that amount. Reversible — released on rejection or
     * superseded on execution.
     */
    public function lockCommissionsForRequest(string $saleId, int $refundId, float $fraction = 1.0): float
    {
        $now = $this->now();
        $ids = array_map(static fn($r) => (int) $r['id'],
            $this->db->table('payments')->select('id')->where('sale_id', $saleId)->get()->getResultArray());
        if (empty($ids)) return 0.0;
        $in = implode(',', $ids);

        // Total live Direct + Pass-up commission per upline for this sale.
        $rows = $this->db->query(
            "SELECT id_user, SUM(income_amount) amt
             FROM incomes
             WHERE payment_id IN($in) AND income_type IN('direct','passup')
               AND status NOT IN('returned','duplicate')
             GROUP BY id_user"
        )->getResultArray();

        $total = 0.0;
        foreach ($rows as $r) {
            $uid = (int) $r['id_user'];
            $amt = round((float) $r['amt'] * max(0.0, min(1.0, $fraction)), 2);
            if ($amt <= 0) continue;
            $this->db->table('commission_liens')->insert([
                'user_id'          => $uid,
                'refund_id'        => $refundId,
                'reversal_id'      => null,
                'sale_id'          => $saleId,
                'income_type'      => null,
                'lien_amount'      => $amt,
                'recovered_amount' => 0,
                'status'           => 'locked',
                'placed_date'      => $now,
                'created_at'       => $now,
                'updated_at'       => $now,
            ]);
            $this->db->table('users')->where('id', $uid)
                ->set('commission_lien_balance', 'commission_lien_balance + ' . $amt, false)->update();
            $total += $amt;
        }
        return $total;
    }

    /**
     * Release the provisional 'locked' liens for a refund (on rejection, or just
     * before the real clawback on execution). Decrements commission_lien_balance
     * by the outstanding locked amount and marks the locks cancelled.
     */
    public function releaseRequestLocks(int $refundId, string $note = ''): float
    {
        $now = $this->now();
        $locks = $this->db->table('commission_liens')
            ->where('refund_id', $refundId)->where('status', 'locked')->get()->getResultArray();
        $total = 0.0;
        foreach ($locks as $ln) {
            $outstanding = (float) $ln['lien_amount'] - (float) $ln['recovered_amount'];
            if ($outstanding > 0) {
                $this->db->table('users')->where('id', (int) $ln['user_id'])
                    ->set('commission_lien_balance', 'GREATEST(0, commission_lien_balance - ' . $outstanding . ')', false)
                    ->update();
                $total += $outstanding;
            }
            $this->db->table('commission_liens')->where('id', $ln['id'])->update([
                'status'       => 'cancelled',
                'cleared_date' => $now,
                'updated_at'   => $now,
                'notes'        => $note !== '' ? $note : ($ln['notes'] ?? null),
            ]);
        }
        return $total;
    }

    /**
     * Days a user has to upload the signed documents after submitting a refund
     * request, before the request expires and the commission hold is released.
     */
    public function documentUploadDays(): int
    {
        $d = (int) ($this->getSetting('refund_document_upload_days', 30) ?: 30);
        return $d > 0 ? $d : 30;
    }

    /**
     * Auto-cancel refund requests whose signed documents were never uploaded
     * within the allowed window, releasing the commission hold so uplines are
     * not frozen indefinitely. Called lazily before any withdrawable balance is
     * computed, so it needs no cron.
     *
     * Only touches PENDING requests that still have NO document — once the
     * document is uploaded the request stands and awaits the admin.
     *
     * @return int number of requests expired
     */
    public function releaseExpiredLocks(): int
    {
        if (!$this->db->tableExists('refunds')) {
            return 0;
        }

        $days   = $this->documentUploadDays();
        $cutoff = date('Y-m-d H:i:s', strtotime('-' . $days . ' days'));

        $stale = $this->db->table('refunds')
            ->where('status', 'pending')
            ->groupStart()
                ->where('request_document', null)->orWhere('request_document', '')
            ->groupEnd()
            ->where('requested_at <', $cutoff)
            ->where('requested_at IS NOT NULL')
            ->get()->getResultArray();

        $n = 0;
        foreach ($stale as $r) {
            $this->db->transBegin();
            try {
                $this->releaseRequestLocks((int) $r['id'], 'Auto-cancelled: signed documents not uploaded within ' . $days . ' days.');
                $this->db->table('refunds')->where('id', (int) $r['id'])->update([
                    'status'     => 'cancelled',
                    'notes'      => trim(((string) ($r['notes'] ?? '')) . ' [Auto-cancelled: documents not uploaded within ' . $days . ' days.]'),
                    'updated_at' => $this->now(),
                ]);
                if ($this->db->transStatus() === false) { $this->db->transRollback(); continue; }
                $this->db->transCommit();
                $n++;
            } catch (\Throwable $e) {
                $this->db->transRollback();
                log_message('error', 'releaseExpiredLocks failed for refund ' . $r['id'] . ': ' . $e->getMessage());
            }
        }
        return $n;
    }

    /**
     * Cancel a still-pending refund request at the USER's own initiative and
     * release the commission holds so the uplines can withdraw again. Only a
     * pending request (not yet actioned by the admin) can be cancelled.
     */
    public function cancelByUser(int $refundId, string $note = 'Cancelled by the user.'): void
    {
        $refund = $this->db->table('refunds')->where('id', $refundId)->get()->getRowArray();
        if (!$refund) throw new \RuntimeException('Refund not found.');
        if (($refund['status'] ?? '') !== 'pending') {
            throw new \RuntimeException('Only a pending refund request can be cancelled.');
        }
        $now = $this->now();
        $this->db->transBegin();
        try {
            $this->releaseRequestLocks($refundId, $note);
            $this->db->table('refunds')->where('id', $refundId)->update([
                'status'     => 'cancelled',
                'notes'      => trim(((string) ($refund['notes'] ?? '')) . ' [' . $note . ']'),
                'updated_at' => $now,
            ]);
            if ($this->db->transStatus() === false) { $this->db->transRollback(); throw new \RuntimeException('Cancel failed.'); }
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    /**
     * Reject a pending refund request — releases the provisional locks so the
     * uplines can withdraw their commission again.
     */
    public function rejectRequest(int $refundId, array $opts = []): void
    {
        $refund = $this->db->table('refunds')->where('id', $refundId)->get()->getRowArray();
        if (!$refund) throw new \RuntimeException('Refund not found.');
        if ($refund['status'] !== 'pending') {
            throw new \RuntimeException('Only a pending refund request can be rejected.');
        }
        $now = $this->now();
        $this->db->transBegin();
        try {
            $this->releaseRequestLocks($refundId, 'Refund request rejected — lock released.');
            $this->db->table('refunds')->where('id', $refundId)->update([
                'status'       => 'rejected',
                'notes'        => $opts['notes'] ?? $refund['notes'],
                'processed_by' => $opts['processed_by'] ?? null,
                'processed_at' => $now,
                'updated_at'   => $now,
            ]);
            if ($this->db->transStatus() === false) { $this->db->transRollback(); throw new \RuntimeException('Reject failed.'); }
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    // =========================================================================
    //  EXECUTE REFUND
    // =========================================================================

    /**
     * Execute a full refund / cancellation for a sale.
     *
     * @param string $saleId
     * @param array  $opts  ['source'=>'refund'|'cancellation', 'initiated_by'=>int, 'notes'=>string]
     * @return array        summary (refund_id, refund_code, amounts, liens)
     * @throws \RuntimeException on validation failure
     */
    public function executeRefund(string $saleId, array $opts = []): array
    {
        $now    = $this->now();
        $source = ($opts['source'] ?? 'refund') === 'cancellation' ? 'cancellation' : 'refund';

        $rows = $this->db->table('payments')->where('sale_id', $saleId)->get()->getResultArray();
        if (empty($rows)) {
            throw new \RuntimeException('Sale not found.');
        }

        // Guards: only unit-linked purchases are refundable (a broker
        // registration carries no units; an upgraded broker's adjusted purchase
        // does); registry-done blocks it; and a sale can only be refunded once.
        $saleUnits = 0;
        foreach ($rows as $r) {
            $saleUnits = max($saleUnits, (int) ($r['sold_units'] ?? 0));
        }
        if (self::registryDone($rows)) {
            throw new \RuntimeException('Registry is already completed for this sale — refund not available.');
        }
        if ($saleUnits <= 0) {
            $everRefunded = $this->db->table('refunds')->where('sale_id', $saleId)
                ->where('status', 'completed')->countAllResults() > 0;
            throw new \RuntimeException($everRefunded
                ? 'This sale has already been fully refunded — nothing left to refund.'
                : 'Only unit-linked purchases can be refunded. Broker registration payments are not refundable.');
        }
        // A sale can be refunded across more than one tranche — a PAST
        // completed tranche does not block a new request on the units that are
        // still left; only a tranche already mid-flight does.
        $done = $this->db->table('refunds')->where('sale_id', $saleId)
            ->where('status', 'processing')->countAllResults();
        if ($done > 0) {
            throw new \RuntimeException('A refund for this sale is already being processed.');
        }
        $pending = $this->db->table('refunds')->where('sale_id', $saleId)
            ->where('status', 'pending')->orderBy('id', 'DESC')->get()->getRowArray();

        // Consolidate the sale as it CURRENTLY stands — sold_units/amount_paid
        // are reduced by each executed tranche (see step 6 below), so this is
        // always "what's left", never the original sale total.
        $verified = ['Approved', 'Part'];
        $units = 0; $paid = 0.0; $tds = 0.0; $billed = 0.0; $projectId = 0; $ownerId = 0;
        foreach ($rows as $p) {
            $units  = max($units,  (int) ($p['sold_units'] ?? 0));
            $billed = max($billed, (float) ($p['amount_billed'] ?? 0));
            if (in_array(($p['status'] ?? ''), $verified, true)) {
                $paid += (float) ($p['amount_paid'] ?? 0);
                // TDS is paid separately to the tax authority and is NOT part of
                // amount_paid. It counts as a real, non-refundable amount only
                // once the user has actually paid it (tds_status = 'Paid'); a
                // still-'Pending' TDS is ignored during the refund.
                if (strcasecmp((string) ($p['tds_status'] ?? ''), 'Paid') === 0) {
                    $tds += (float) ($p['tds_amount'] ?? 0);
                }
            }
            $projectId = $projectId ?: (int) ($p['project_id'] ?? 0);
            $ownerId   = $ownerId   ?: (int) ($p['id_user'] ?? 0);
        }

        // Units for THIS tranche: a pending member request already carries its
        // own (validated, proportioned) units/amount_paid/tds — reuse those
        // rather than re-deriving, so what the member saw at request time is
        // exactly what gets executed. No pending request = an admin-initiated
        // cancellation, which always covers everything still remaining.
        if ($pending) {
            $unitsToRefund = (int) $pending['units'];
            if ($unitsToRefund <= 0 || $unitsToRefund > $units) {
                throw new \RuntimeException('The pending request no longer matches this sale\'s remaining units — ask the member to re-submit.');
            }
            $paid = (float) $pending['amount_paid'];
            $tds  = (float) $pending['tds_amount'];
        } else {
            $unitsToRefund = $units;
        }
        $fraction = $unitsToRefund / max(1, $units);
        $remainingUnits = $units - $unitsToRefund;
        // Cancelling the whole sale would strand an instalment nobody has checked: it could still be approved
        // afterwards, or the member's money would drop out of sight.
        if ($remainingUnits <= 0 && array_intersect(array_column($rows, 'status'), ['New', 'AVerified']) !== []) {
            throw new \RuntimeException('An instalment for this sale is still waiting to be checked. Verify or reject it first, then process the refund.');
        }

        $perUnit      = $this->adminChargePerUnit((int) $ownerId, (int) $projectId);
        // A request already carries the charge the member was shown and agreed to.
        $adminCharges = $pending ? (float) $pending['admin_charges'] : round($perUnit * $unitsToRefund, 2);
        $netDue       = max(0, $paid - $adminCharges);          // total the buyer should eventually get
        $code         = $this->nextRefundCode();

        $this->db->transBegin();
        try {
            // 0. Release any provisional request-time locks for this sale — the
            //    real clawback below recovers the actual money / places real liens.
            if ($pending) {
                $this->releaseRequestLocks((int) $pending['id'], 'Superseded by refund execution.');
            }

            // 1. Create the refund record — or reuse the user's pending request.
            $fields = [
                'project_id'           => $projectId,
                'units'                => $unitsToRefund,
                'source'               => $source,
                'amount_paid'          => $paid,
                'commission_recovered' => 0,
                'admin_charges'        => $adminCharges,
                'tds_amount'           => $tds,
                'amount_refundable'    => 0,
                'amount_refunded'      => 0,
                'user_dues'            => $netDue,
                'company_dues'         => 0,
                'status'               => 'processing',
                'initiated_by'         => $opts['initiated_by'] ?? null,
                'updated_at'           => $now,
            ];
            if ($pending) {
                $refundId = (int) $pending['id'];
                $code     = $pending['refund_code'];
                if (!empty($opts['notes'])) $fields['notes'] = $opts['notes'];
                $this->db->table('refunds')->where('id', $refundId)->update($fields);
            } else {
                $this->db->table('refunds')->insert(array_merge($fields, [
                    'refund_code' => $code,
                    'sale_id'     => $saleId,
                    'user_id'     => $ownerId,
                    'notes'       => $opts['notes'] ?? null,
                    'requested_at'=> $now,
                    'created_at'  => $now,
                ]));
                $refundId = (int) $this->db->insertID();
            }

            // 2. Claw back commission (recovers from balances; places liens for
            //    shortfall) — only the SHARE proportionate to this tranche's units.
            $cb = $this->clawbackCommissions($saleId, $refundId, $fraction);
            $held = (float) $cb['lien'];                          // amount under lien (held from refund)

            // 2b. The company's own share of the sale (income_type 'company',
            //     id_user 0) shrinks by the same fraction. clawbackCommissions()
            //     only reverses member commission, so a refunded sale kept the
            //     company's full share booked — e.g. 3 of 5 units refunded left
            //     ₹44,000 where ₹17,600 belonged. Whole refund → returned.
            $saleIds = array_map(static fn($r) => (int) $r['id'], $rows);
            if ($saleIds) {
                $companyRows = $this->db->table('incomes')
                    ->whereIn('payment_id', $saleIds)
                    ->where('income_type', 'company')
                    ->where('status', 'available')
                    ->get()->getResultArray();
                foreach ($companyRows as $cr) {
                    $upd = $remainingUnits <= 0
                        ? ['status' => 'returned', 'updated_at' => $now]
                        : ['income_amount' => round((float) $cr['income_amount'] * (1 - $fraction), 2), 'updated_at' => $now];
                    $this->db->table('incomes')->where('id', (int) $cr['id'])->update($upd);
                }
            }

            // 3. amount payable to the buyer now = net due minus the held (lien) part.
            $amountRefundable = max(0, $netDue - $held);
            $this->db->table('refunds')->where('id', $refundId)->update([
                'amount_refundable' => $amountRefundable,
                'updated_at'        => $now,
            ]);

            // 4. Release the units for resale.
            $this->db->table('resale_units')->insert([
                'refund_id'         => $refundId,
                'sale_id'           => $saleId,
                'project_id'        => $projectId,
                'original_owner_id' => $ownerId,
                'units'             => $unitsToRefund,
                'amount_paid'       => $paid,
                'amount_refunded'   => 0,
                'user_dues'         => $netDue,
                'company_dues'      => $held,
                'source'            => $source,
                'status'            => 'available',
                'released_date'     => $now,
                'created_at'        => $now,
                'updated_at'        => $now,
            ]);

            // 5. Update project counts: units leave 'sold' and enter the resale pool.
            if ($unitsToRefund > 0 && $projectId) {
                $this->db->table('projects')->where('id', $projectId)
                    ->set('resale_units', 'resale_units + ' . $unitsToRefund, false)
                    ->set('units_sold', 'GREATEST(0, units_sold - ' . $unitsToRefund . ')', false)
                    ->set('updated_at', $now)
                    ->update();
            }
            // Owner no longer holds these units.
            if ($unitsToRefund > 0 && $ownerId) {
                $this->db->table('users')->where('id', $ownerId)
                    ->set('sold_units', 'GREATEST(0, sold_units - ' . $unitsToRefund . ')', false)
                    ->update();
            }

            // 6. Shrink the sale's own payment rows by this tranche's share, so
            //    every figure that reads `payments` directly (dashboards, the
            //    ledger, DataTables) reflects the refund with no separate fix
            //    needed. `sold_units`/`amount_billed` are the SALE's total,
            //    repeated on every row (mirrors how they were always written),
            //    so every row gets the same new total. `amount_paid`/`tds_amount`
            //    are genuinely PER ROW (one real payment each) and are scaled
            //    down individually so their sum still matches the new total.
            //    Only when nothing is left does a verified row become 'Reversed'
            //    — a partial refund leaves the sale exactly as paid/verified as
            //    it was, just smaller.
            foreach ($rows as $r) {
                // amount_billed is the sale-wide total repeated per row (like
                // sold_units) rather than a per-row split, so it takes the same
                // proportional reduction as the total, not a per-row fraction.
                $upd = [
                    'sold_units'    => $remainingUnits,
                    'amount_billed' => max(0, round((float) ($r['amount_billed'] ?? 0) * (1 - $fraction), 2)),
                    'updated_at'    => $now,
                ];
                if (in_array(($r['status'] ?? ''), $verified, true)) {
                    $rowPaid = round((float) ($r['amount_paid'] ?? 0) * (1 - $fraction), 2);
                    $rowTds  = round((float) ($r['tds_amount']  ?? 0) * (1 - $fraction), 2);
                    $upd['amount_paid'] = $rowPaid;
                    $upd['tds_amount']  = $rowTds;
                    if ($remainingUnits <= 0) {
                        $upd['status'] = 'Reversed';
                    }
                }
                $this->db->table('payments')->where('id', (int) $r['id'])->update($upd);
            }

            // 7. Inventory: the parcels get the units back; a sale with nothing left gives up its plot.
            if ($unitsToRefund > 0 && $projectId) {
                $projects = new \App\Models\ProjectModel();
                $projects->releaseKhasraUnits($projectId, $unitsToRefund);
                if ($remainingUnits <= 0) {
                    (new \App\Models\ProjectPlotModel())->releaseForSale($saleId);
                }
                $projects->syncSoldOut($projectId);
            }

            if ($this->db->transStatus() === false) {
                $this->db->transRollback();
                throw new \RuntimeException('Refund failed and was rolled back.');
            }
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
        $units = $unitsToRefund;   // for the summary returned below

        // The refunded money leaves the owner's and every upline's team volume
        // (which drives rank). Without this the totals stayed inflated until the
        // hourly teamtotal job. Best-effort: the refund itself is already final.
        $this->refreshTeamTotalsUpChain($ownerId);

        return [
            'refund_id'            => $refundId,
            'refund_code'          => $code,
            'sale_id'              => $saleId,
            'units'                => $units,
            'amount_paid'          => $paid,
            'admin_charges'        => $adminCharges,
            'tds_amount'           => $tds,
            'commission_reversed'  => (float) $cb['reversed'],
            'commission_recovered' => (float) $cb['recovered'],
            'lien_held'            => $held,
            'amount_refundable'    => $amountRefundable,
            'net_due'              => $netDue,
            'liens'                => $cb['liens'],
        ];
    }

    // =========================================================================
    //  CLAWBACK
    // =========================================================================

    /**
     * Reverse Direct + Pass-up commission for a sale, recovering instantly from
     * each upline's available withdrawal balance and placing liens only for what
     * cannot be covered.
     *
     * @return array {reversed, recovered, lien, liens[], rows[]}
     */
    public function clawbackCommissions(string $saleId, ?int $refundId = null, float $fraction = 1.0, bool $keepTopBand = true): array
    {
        $fraction = max(0.0, min(1.0, $fraction));
        $now = $this->now();
        $out = ['reversed' => 0.0, 'recovered' => 0.0, 'lien' => 0.0, 'liens' => [], 'rows' => []];

        $payRows = $this->db->table('payments')->select('id')->where('sale_id', $saleId)->get()->getResultArray();
        $ids = array_map(static fn($r) => (int) $r['id'], $payRows);
        if (empty($ids)) {
            return $out;
        }
        $in = implode(',', $ids);

        $saleIncomes = $this->db->query(
            "SELECT i.*, TRIM(CONCAT(COALESCE(u.first_name,''),' ',COALESCE(u.last_name,''))) AS name, u.ref_code
             FROM incomes i LEFT JOIN users u ON u.id = i.id_user
             WHERE i.payment_id IN($in)
               AND i.income_type IN('direct','passup')
               AND i.status NOT IN('returned','duplicate')"
        )->getResultArray();
        if (empty($saleIncomes)) {
            return $out;
        }

        $saleIncomeIds = array_map(static fn($r) => (int) $r['id'], $saleIncomes);
        $excl = implode(',', $saleIncomeIds) ?: '0';

        // Per-upline pool of OTHER available income (their withdrawal balance not
        // belonging to this sale), used to recover already-withdrawn shortfalls.
        $pool = [];
        foreach (array_unique(array_map(static fn($r) => (int) $r['id_user'], $saleIncomes)) as $uid) {
            $rows = $this->db->query(
                "SELECT id, income_amount FROM incomes
                 WHERE id_user = ? AND status = 'available' AND id NOT IN ($excl)
                 ORDER BY created_at ASC, id ASC",
                [$uid]
            )->getResultArray();
            $pool[$uid] = array_map(static fn($r) => ['id' => (int) $r['id'], 'amt' => (float) $r['income_amount']], $rows);
        }

        $affected = [];
        $lienByUser = [];

        foreach ($saleIncomes as $inc) {
            $uid = (int) $inc['id_user'];
            $amt = (float) $inc['income_amount'];

            // Protect the top band above the refundable cap (e.g. 14.5%→18%):
            // the recipient KEEPS it, so only the rest is clawed back.
            $retained     = $keepTopBand ? min($amt, $this->retainedAboveCap($inc)) : 0;   // a reversal keeps nothing
            $clawableFull = $amt - $retained;
            if ($clawableFull <= 0.001) {
                // Whole row is protected (above the cap) — nothing to reverse and
                // nothing to show on the refund distribution. Leave it untouched.
                continue;
            }
            // A partial refund (fraction < 1) only touches that SHARE of the
            // row — e.g. 2 of 10 units refunded claws back 20% of the
            // commission this row paid, leaving the other 80% exactly as it was.
            $clawable = round($clawableFull * $fraction, 2);
            if ($clawable <= 0.001) {
                continue;
            }

            // Only income still in 'available' status is recoverable directly
            // (available for lien). Withdrawn / on-hold income is NOT — its
            // clawable is recovered from the member's OTHER available balance,
            // else placed under lien.
            $rowAvailable   = (($inc['status'] ?? '') === 'available');
            $withdrawnOnRow = $rowAvailable ? min(max((float) ($inc['amount_withdrawn'] ?? 0), 0), $amt) : $amt;
            $availOnRow     = max(0, $amt - $withdrawnOnRow - $retained);

            // Reduce the row by just the clawable share; a full refund
            // (fraction 1.0, clawable === clawableFull) leaves nothing beyond
            // the retained band, same as before.
            $remaining = round($amt - $clawable, 2);
            if ($remaining <= 0.001) {
                $this->db->table('incomes')->where('id', $inc['id'])
                    ->update(['status' => 'returned', 'updated_at' => $now]);
            } else {
                $this->db->table('incomes')->where('id', $inc['id'])
                    ->update(['income_amount' => $remaining, 'updated_at' => $now]);
            }

            $recovered = min($clawable, $availOnRow);   // recovered directly from available income
            $shortfall = $clawable - $recovered;        // withdrawn / on-hold → pool then lien

            // Recover the withdrawn shortfall INSTANTLY from the member's other
            // available balance, oldest income first.
            if ($shortfall > 0.001 && !empty($pool[$uid])) {
                foreach ($pool[$uid] as &$pr) {
                    if ($shortfall <= 0.001) break;
                    if ($pr['amt'] <= 0.001) continue;
                    $take = min($shortfall, $pr['amt']);
                    if ($take >= $pr['amt'] - 0.001) {
                        $this->db->table('incomes')->where('id', $pr['id'])
                            ->update(['status' => 'returned', 'updated_at' => $now]);
                        $pr['amt'] = 0.0;
                    } else {
                        $this->db->table('incomes')->where('id', $pr['id'])
                            ->set('income_amount', 'income_amount - ' . $take, false)
                            ->set('updated_at', $now)->update();
                        $pr['amt'] -= $take;
                    }
                    $recovered += $take;
                    $shortfall -= $take;
                }
                unset($pr);
            }

            $lien = $shortfall;   // whatever could not be recovered from any balance

            $src = null;
            if (!empty($inc['income_details'])) {
                $d = json_decode($inc['income_details'], true);
                if (is_array($d) && isset($d['source_user_id'])) $src = (int) $d['source_user_id'];
            }
            $status = $lien <= 0 ? 'reversed' : ($recovered > 0 ? 'partial' : 'lien');

            $this->db->table('commission_reversals')->insert([
                'refund_id'        => $refundId,
                'sale_id'          => $saleId,
                'income_id'        => (int) $inc['id'],
                'payment_id'       => (int) $inc['payment_id'],
                'upline_user_id'   => $uid,
                'source_user_id'   => $src,
                'income_type'      => $inc['income_type'],
                'original_amount'  => $clawable,
                'recovered_amount' => $recovered,
                'lien_amount'      => $lien,
                'status'           => $status,
                'created_at'       => $now,
                'updated_at'       => $now,
            ]);
            $revId = (int) $this->db->insertID();

            if ($lien > 0) {
                $this->db->table('commission_liens')->insert([
                    'user_id'          => $uid,
                    'refund_id'        => $refundId,
                    'reversal_id'      => $revId,
                    'sale_id'          => $saleId,
                    'income_type'      => $inc['income_type'],
                    'lien_amount'      => $lien,
                    'recovered_amount' => 0,
                    'status'           => 'open',
                    'placed_date'      => $now,
                    'created_at'       => $now,
                    'updated_at'       => $now,
                ]);
                $lienByUser[$uid] = ($lienByUser[$uid] ?? 0) + $lien;

                $out['liens'][] = [
                    'user_id'     => $uid,
                    'name'        => $inc['name'] ?: ('User #' . $uid),
                    'ref_code'    => $inc['ref_code'] ?? '',
                    'income_type' => $inc['income_type'],
                    'amount'      => $lien,
                ];
            }

            $out['reversed']  += $clawable;
            $out['recovered'] += $recovered;
            $out['lien']      += $lien;
            $out['rows'][] = [
                'income_id' => (int) $inc['id'], 'user_id' => $uid, 'name' => $inc['name'],
                'income_type' => $inc['income_type'], 'amount' => $clawable,
                'recovered' => $recovered, 'lien' => $lien,
            ];
            $affected[$uid] = true;
        }

        // Apply accumulated lien balances and recompute affected members' totals.
        foreach ($lienByUser as $uid => $amtLien) {
            $this->db->table('users')->where('id', $uid)
                ->set('commission_lien_balance', 'commission_lien_balance + ' . $amtLien, false)
                ->update();
        }
        foreach (array_keys($affected) as $uid) {
            $this->recomputeUserTotals($uid);
        }

        if ($refundId) {
            $this->db->table('refunds')->where('id', $refundId)
                ->set('commission_recovered', 'commission_recovered + ' . $out['recovered'], false)
                ->set('company_dues', 'company_dues + ' . $out['lien'], false)
                ->set('updated_at', $now)
                ->update();
        }

        return $out;
    }

    // =========================================================================
    //  LIEN RECOVERY (called from the live distribution flow)
    // =========================================================================

    /**
     * Apply newly-earned commission against a member's open liens BEFORE it
     * becomes withdrawable. The seized portion is removed from the freshly-created
     * income, totals are reduced, liens recovered oldest-first, and the matching
     * held refund amount released.
     *
     * @return float amount seized to recover liens (0 if none)
     */
    public function applyToLiens(int $userId, int $incomeId, float $amount, string $type): float
    {
        if ($amount <= 0) return 0.0;

        $u = $this->db->table('users')->select('commission_lien_balance')->where('id', $userId)->get()->getRowArray();
        if ((float) ($u['commission_lien_balance'] ?? 0) <= 0) return 0.0;   // fast no-op

        // Only REAL ('open') liens are recovered from future earnings — provisional
        // 'locked' holds (refund under review) are not seized here.
        $openRow = $this->db->table('commission_liens')
            ->selectSum('lien_amount', 'la')->selectSum('recovered_amount', 'ra')
            ->where('user_id', $userId)->where('status', 'open')->get()->getRowArray();
        $openTotal = (float) (($openRow['la'] ?? 0) - ($openRow['ra'] ?? 0));
        if ($openTotal <= 0) return 0.0;

        $seize = min($amount, $openTotal);
        if ($seize <= 0) return 0.0;
        $now = $this->now();

        if ($seize >= $amount - 0.001) {
            $this->db->table('incomes')->where('id', $incomeId)
                ->update(['status' => 'returned', 'updated_at' => $now]);
        } else {
            $this->db->table('incomes')->where('id', $incomeId)
                ->set('income_amount', 'income_amount - ' . $seize, false)
                ->set('updated_at', $now)->update();
        }

        $col = $type === 'direct' ? 'total_direct_income' : 'total_passup_income';
        $this->db->table('users')->where('id', $userId)
            ->set('total_income', 'GREATEST(0, total_income - ' . $seize . ')', false)
            ->set($col, 'GREATEST(0, ' . $col . ' - ' . $seize . ')', false)
            ->set('commission_lien_balance', 'GREATEST(0, commission_lien_balance - ' . $seize . ')', false)
            ->update();

        $remaining = $seize;
        $liens = $this->db->table('commission_liens')
            ->where('user_id', $userId)->where('status', 'open')
            ->orderBy('id', 'ASC')->get()->getResultArray();

        foreach ($liens as $ln) {
            if ($remaining <= 0.001) break;
            $need = (float) $ln['lien_amount'] - (float) $ln['recovered_amount'];
            if ($need <= 0) continue;
            $take = min($need, $remaining);

            $newRec = (float) $ln['recovered_amount'] + $take;
            $upd = ['recovered_amount' => $newRec, 'updated_at' => $now];
            if ($newRec >= (float) $ln['lien_amount'] - 0.001) {
                $upd['status'] = 'cleared';
                $upd['cleared_date'] = $now;
            }
            $this->db->table('commission_liens')->where('id', $ln['id'])->update($upd);

            if (!empty($ln['refund_id'])) {
                $this->db->table('refunds')->where('id', $ln['refund_id'])
                    ->set('company_dues', 'GREATEST(0, company_dues - ' . $take . ')', false)
                    ->set('amount_refundable', 'amount_refundable + ' . $take, false)
                    ->set('updated_at', $now)
                    ->update();
            }
            $remaining -= $take;
        }

        return $seize;
    }
}
