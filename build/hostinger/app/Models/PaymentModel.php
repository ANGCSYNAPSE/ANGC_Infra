<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table = 'payments';
    protected $primaryKey = 'id';
    protected $allowedFields = [
            'id_user', 
            'sale_id', 
            'project_id', 
            'broker_investor', 
            'sold_units',
            'payment_date', 
            'amount_billed', 
            'amount_paid', 
            'payment_method',
            'plan',                 // 'part' | '90day' | 'emi' (post-migration)
            'plan_id',              // catalogue row, from Phase 2 onwards
            'plan_terms',           // frozen terms — see snapshotPlanTerms()
            'house_config',         // House builder: the house the buyer designed and its price, line by line
            'payment_pic',
            'balance', 
            'transaction_id', 
            'sponsor_id',
            'status',
            'registry_status',   // 0 = registry not done, 1 = done (same across a sale_id's rows)
            'notes', 'coupon_applied_amount', 'is_coupon', 'coupon_adjusted_amount',
            'tds_percentage', 
            'tds_amount', 'tds_status', 'tds_challan_no', 'tds_payment_date', 'rejection_reason',
            'tds_challan_file', 'tds_receipt_file',
            'roi_code', 'roi_percent', 'roi_discount_amount',
            // Two-stage verification (maker-checker) audit + bank reconciliation.
            'verified_a_by', 'verified_a_at', 'verified_b_by', 'verified_b_at', 'bank_account_id',
            // Set only after the official invoice/receipt email is accepted by
            // the mailer. Member downloads are gated by this audit timestamp.
            'invoice_sent_at',
            // Company teams: the team agent who sourced this sale (company still earns).
            'sourced_by',
            // One-time idempotency key from the purchase form. UNIQUE in the DB,
            // so a resubmitted purchase fails the insert instead of recording a
            // second payment (and a second commission set) for the same money.
            'request_token',
            // the plot bought, so a late-captured payment can claim it again
            'plot_id', 'plot_house_type_id',
        ];

    // Automatically set created_at and updated_at timestamps
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Company teams: every payment is auto-attributed to the team agent who
    // sourced the buyer, so payments.sourced_by is populated per sale.
    protected $beforeInsert = ['stampSourcedBy', 'snapshotPlanTerms'];

    /**
     * ── PROJECT-INDEPENDENT PAYMENTS ─────────────────────────────────────────
     *
     * Not every payment belongs to a project. A broker registration fee is paid
     * to the company before any project is chosen, and PaymentController states
     * it outright: "registration is project-independent". Those rows carry
     * project_id = 0, which is not a real project id — `projects` has no row 0.
     *
     * That broke two things at once, and this constant plus leftJoinProject()
     * exist so the fix stays in one place:
     *
     *   1. The listing queries INNER JOINed `projects`, so a row with no
     *      matching project was silently DELETED from the result. The sidebar
     *      badge counts payments with no join at all, so it read 1 while the
     *      queue it linked to rendered empty — a payment that appears to exist
     *      and cannot be opened. Every listing now LEFT JOINs: project_name
     *      simply comes back NULL, which is the truth.
     *
     *   2. Scoping to a project excluded them again, since 0 never equals the
     *      selected id. See scopeToProject() for which screens include them.
     */
    public const PROJECT_INDEPENDENT = 0;

    /**
     * Apply the project scope filter to a listing.
     *
     * $includeProjectIndependent decides what a registration fee does when the
     * admin has one project selected, and the two answers are both deliberate:
     *
     *   TRUE  — action queues and a member's own history. A registration fee
     *           has to be verifiable and visible no matter which project is
     *           selected, or it can never be approved and the broker is stuck
     *           unable to upgrade to Investor. There is no project to switch to
     *           that would reveal it, because it belongs to none.
     *
     *   FALSE — per-project reporting. A company-level fee is not part of any
     *           project's receipts, and folding it in would overstate them.
     *           It still shows under "All projects", which is the honest place
     *           for a payment that belongs to the company rather than a project.
     */
    private function scopeToProject($builder, ?int $projectId, bool $includeProjectIndependent = false)
    {
        // NULL = every project, the historic behaviour and still the default.
        if ($projectId === null) {
            return $builder;
        }

        if ($includeProjectIndependent) {
            return $builder->groupStart()
                           ->where('payments.project_id', $projectId)
                           ->orWhere('payments.project_id', self::PROJECT_INDEPENDENT)
                           ->groupEnd();
        }

        return $builder->where('payments.project_id', $projectId);
    }

    /**
     * Copy the buyer's sourced_by_member (the team agent whose tagged referral
     * link brought them in) onto payments.sourced_by. The company still earns —
     * this only records WHO sourced the sale. No-op for normal buyers (no source)
     * or when the caller already set sourced_by. Covers every model-based insert.
     */
    protected function stampSourcedBy(array $data)
    {
        if (!empty($data['data']['sourced_by'])) {
            return $data;
        }
        $uid = (int) ($data['data']['id_user'] ?? 0);
        if ($uid <= 0) {
            return $data;
        }
        try {
            $row = $this->db->table('users')->select('sourced_by_member')
                ->where('id', $uid)->get()->getRowArray();
            if (!empty($row['sourced_by_member'])) {
                $data['data']['sourced_by'] = (int) $row['sourced_by_member'];
            }
        } catch (\Throwable $e) {
            // Leave sourced_by unset on any lookup error — never block a payment.
        }
        return $data;
    }

    /**
     * Freeze the payment plan's terms onto the row as it is inserted.
     *
     * PHASE 1 of PAYMENT_PLANS_DESIGN.md. `plan` is a VARCHAR(16) code, not a
     * contract: without this, every consumer re-derives the terms from whatever
     * the constants say today, so editing a plan silently reinterprets
     * purchases already made -- moving due dates, recomputing penalties,
     * shifting reported balances.
     *
     * Done as a model callback rather than at the ~20 call sites that build a
     * payment row. Those live in three controllers and two services, and a
     * snapshot missed at one of them is invisible until someone edits a plan
     * months later. The model is the one place every insert passes through.
     *
     * Never blocks a payment: any failure leaves plan_terms NULL, and the
     * consumers fall back to deriving terms exactly as they do today.
     */
    protected function snapshotPlanTerms(array $data)
    {
        if (! empty($data['data']['plan_terms'])) {
            return $data;   // caller supplied one deliberately
        }

        try {
            $plans = new \App\Services\PlanTermsService();
            $code  = strtolower(trim((string) ($data['data']['plan'] ?? '')));
            $source = 'post';

            // Freeze the project's OWN plan as the admin set it (name, % off, "rest due within" days, …), built-in
            // codes included — the built-in defaults only fill fields the row lacks. The plan set (plots / houses /
            // rental / shops) follows what was bought, as at checkout; a row from another set is the last resort.
            $pid = (int) ($data['data']['project_id'] ?? 0);
            if ($code !== '' && $pid > 0) {
                $db      = \Config\Database::connect();
                $plot    = ! empty($data['data']['plot_no'])
                    ? $db->table('project_plots')->select('id, house_type_id, plot_kind')->where('project_id', $pid)->where('plot_no', (string) $data['data']['plot_no'])->get()->getRowArray()
                    : null;
                $project = $db->table('projects')->where('id', $pid)->get()->getRowArray() ?? [];
                $kind    = \App\Services\PurchaseGuard::planKind(\App\Services\PurchaseGuard::purchaseKind($project, $plot ?: null, 0), $plot ?: null, $pid);
                $planM   = new \App\Models\PaymentPlanModel();
                $given   = ! empty($data['data']['plan_id']) ? $planM->find((int) $data['data']['plan_id']) : null;   // checkout's own row, when it sent one
                $row     = ($given && $given['code'] === $code && (int) $given['project_id'] === $pid ? $given : null)
                    ?? $planM->currentVersion($pid, $code, $kind)
                    ?? $planM->where('project_id', $pid)->where('code', $code)->where('superseded_by', null)->orderBy('is_active', 'DESC')->first();
                $t = $row ? json_decode((string) $row['terms'], true) : null;
                if (is_array($t)) {
                    $t += $plans->terms($code) ?? [];   // built-in defaults fill only what the row lacks
                    // the snapshot's own fields first, so the plan's name (e.g. "DPA") wins over the default's
                    $data['data']['plan_terms'] = json_encode(['code' => $code, 'label' => $row['label'], 'terms_version' => \App\Services\PlanTermsService::TERMS_VERSION,
                        'source' => 'catalogue', 'backfilled' => false, 'captured_at' => date('c')] + $t, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                    $data['data']['plan_id'] ??= (int) $row['id'];

                    return $data;
                }
            }

            if ($code === '' || $plans->terms($code) === null) {
                $guess  = $plans->inferFromText(
                    $data['data']['notes'] ?? null,
                    $data['data']['payment_method'] ?? null
                );
                $code   = $guess['code'];
                $source = $guess['source'];
            }

            $data['data']['plan_terms'] = $plans->snapshotJson($code, $source, false);
        } catch (\Throwable $e) {
            log_message('error', 'Plan terms snapshot failed: ' . $e->getMessage());
        }

        return $data;
    }

    /**
     * Sale ids are "highest + 1", so two buyers in the same instant would read the same one. Take this lock before
     * reading it and release it once the row is inserted (MySQL also frees it when the request ends).
     */
    public function lockSaleIds(): bool
    {
        return $this->saleIdLock('GET_LOCK(?, 15)');
    }

    public function unlockSaleIds(): void
    {
        $this->saleIdLock('RELEASE_LOCK(?)');
    }

    /**
     * The next free sale ID. The website and the mobile app both take it from here, with the lock held
     * until the caller has inserted the row (unlockSaleIds), so no two purchases can read the same number.
     */
    public function nextSaleId(): string
    {
        if (! $this->lockSaleIds()) {
            throw new \RuntimeException('Another purchase is being recorded. Please try again.');
        }

        $row = $this->db->table('payments')
            ->select('sale_id')
            ->where("sale_id REGEXP '^NG-[A-Z][0-9]{5}$'", null, false)
            ->orderBy('sale_id', 'DESC')
            ->limit(1)
            ->get()->getRowArray();

        if (! $row || empty($row['sale_id'])) {
            return 'NG-A00001';
        }

        $letter  = substr($row['sale_id'], 3, 1);
        $numeric = (int) substr($row['sale_id'], 4);

        for ($i = 0; $i < 1000; $i++) {
            if ($numeric >= 99999) {
                $letter  = chr(ord($letter) + 1);
                $numeric = 0;
            }
            $numeric++;
            $candidate = sprintf('NG-%s%05d', $letter, $numeric);

            if ($this->db->table('payments')->where('sale_id', $candidate)->countAllResults() === 0) {
                return $candidate;
            }
            log_message('warning', '[nextSaleId] ' . $candidate . ' already exists — stepping past it.');
        }

        return 'NG-X' . substr((string) time(), -5);
    }

    private function saleIdLock(string $call): bool
    {
        if ($this->db->DBDriver !== 'MySQLi') {
            return true;
        }
        $row = $this->db->query('SELECT ' . $call . ' AS l', [$this->db->getDatabase() . '-saleid'])->getRowArray();

        return (int) ($row['l'] ?? 0) === 1;
    }

    /**
     * Find the payment already recorded under this one-time purchase token,
     * if any. A non-null result means the submission has ALREADY been recorded
     * — the user refreshed, hit back, opened a second tab, or double-clicked —
     * and the caller must not insert again.
     *
     * This is the friendly pre-check only. The authoritative guard is the
     * UNIQUE index on payments.request_token, which closes the race window
     * between this SELECT and the caller's INSERT.
     */
    public function findByRequestToken(string $token): ?array
    {
        $token = trim($token);
        if ($token === '') {
            return null;
        }
        return $this->where('request_token', $token)->first();
    }

    /**
     * True when a database error is MySQL's duplicate-key violation (1062).
     * Lets a caller tell "this purchase was already recorded" apart from a
     * genuine failure, so the user gets their existing sale instead of an error.
     */
    public static function isDuplicateKeyError(\Throwable $e): bool
    {
        return str_contains($e->getMessage(), '1062')
            || stripos($e->getMessage(), 'duplicate entry') !== false;
    }

    /**
     * Statuses that represent admin-verified, "money is in the account"
     * payments. Used by every monetary tally (total received, total paid,
     * sums-by-user, daily/monthly aggregates, etc.).
     *
     * Why both Approved AND Part:
     *   - 'Approved' = admin verified AND balance is now zero (one-shot or
     *     final-instalment payment).
     *   - 'Part'     = admin verified AND balance is still > 0 (an instalment
     *     for a multi-payment plan). The CASH IS STILL RECEIVED — only the
     *     property isn't fully paid off yet.
     *
     * Excluded:
     *   - 'New'       — money confirmed by gateway but not bank-reconciled yet
     *   - 'Pending'   — gateway order created, payment not yet confirmed
     *   - 'Rejected'  — payment failed / admin rejected
     *   - 'Abandoned' — superseded orphan
     *
     * If you ever add a new "verified" status (e.g. 'Held', 'Adjusted'),
     * add it here in ONE place and every dashboard tally picks it up.
     */
    public const VERIFIED_STATUSES = ['Approved', 'Part'];

    /**
     * Payment methods that earn commission when Accounts gives final approval
     * (PaymentController::markVerifiedPayment, and the commission:backfill repair).
     * ONE list, so a new channel cannot be added to the payment screens and forgotten here
     * — that is how RTGS payments once paid their sponsor nothing. A test
     * (CommissionMethodsTest) fails if a Pay Now channel is missing from this list.
     *
     * Deliberately NOT in it:
     *   - 'Income Adjustment'  pays its own commission (PaymentController::iaMintCommission);
     *                          listing it here would pay twice.
     *   - 'Company EMI - …', '90 Days Plan - …', '11000 Plan'  retired plan-specific methods
     *                          that were commission-free by business rule.
     */
    public const COMMISSION_METHODS = [
        'Bank Transfer', 'UPI', 'CouponCode', 'Payment Gateway',
        'Cheque', 'NEFT', 'RTGS', 'IMPS',
    ];

    /**
     * Statuses for money that has been reported/committed but is NOT yet finally
     * verified (bank-confirmed). Both stages of the maker-checker flow live here:
     *   - 'New'       — awaiting Stage A (payment details verification)
     *   - 'AVerified' — details verified, awaiting Stage B (bank receipt + approve)
     *
     * Used by "unverified / pending" tallies and committed-inventory / open-
     * purchase lookups, so an in-flight payment is treated identically whether
     * it is pre- or post-Stage-A (it must not vanish from dashboards the moment
     * Stage A signs off but before Stage B finalises it).
     */
    public const PENDING_VERIFICATION_STATUSES = ['New', 'AVerified'];


    /**
     * Fetches all Data to check if Investor or Broker Payment.
     *
     * @param int $sale_id The Sales ID
     * @return array An array containing An array containing broker or investor.
     */
    public function getBrokerInvestor(string $sale_id): array
    {
        // Get all payments for the specified user
        $payments = $this->where('sale_id', $sale_id)
                        ->first();

        // Return all the data in a single array
        return [
            'bi' => $payments['broker_investor']
        ];
    }

    /**
     * Find All Approved Payments - Fetched by Admin
     */
    public function findAllPayments(?int $projectId = null){
        // Get all payments for the specified user
        $builder = $this->select('payments.*, users.first_name, users.last_name, users.ref_code, users.email, users.broker_investor as broinv, projects.project_name, projects.id as pid')
                        ->join('users', 'payments.id_user = users.id')
                        ->join('projects', 'payments.project_id = projects.id', 'left')
                        ->where('payments.status != "New"');

        $this->scopeToProject($builder, $projectId);

        $payments = $builder->findAll();
        // $lastQuery = $this->getLastQuery();
        // var_dump($lastQuery); exit();
        return $payments;
    }

    /**
     * Find All Received-History Payments - Fetched by Admin.
     * Only verified money-in rows: 'Approved' (fully paid) and 'Part' (partial).
     * Excludes New / Rejected / Abandoned — those have their own screens.
     */
    public function findAllReceivedHistory(?int $projectId = null, ?string $fromDate = null, ?string $toDateExclusive = null){
        $builder = $this->select('payments.*, users.first_name, users.last_name, users.ref_code, users.email, users.broker_investor as broinv, projects.project_name, projects.id as pid')
                        ->join('users', 'payments.id_user = users.id')
                        ->join('projects', 'payments.project_id = projects.id', 'left')
                        ->whereIn('payments.status', self::VERIFIED_STATUSES); // ['Approved','Part']

        // Per-project reporting: a company-level fee is not this project's money.
        $this->scopeToProject($builder, $projectId);

        // Use the payment date shown in the ledger, rather than the record creation
        // time, so a selected calendar day always matches what the admin sees.
        if ($fromDate !== null) {
            $builder->where('payments.payment_date >=', $fromDate);
        }

        // The end date is exclusive (the day after the date selected in the UI),
        // which includes every payment made on the selected final day.
        if ($toDateExclusive !== null) {
            $builder->where('payments.payment_date <', $toDateExclusive);
        }

        return $builder
            ->orderBy('payments.payment_date', 'DESC')
            ->orderBy('payments.id', 'DESC')
            ->findAll();
    }

    /**
     * Find All Rejected & Abandoned Payments - Fetched by Admin.
     * Powers the "Rejected / Abandoned" screen (the non-received outcomes).
     */
    public function findAllRejectPayments(?int $projectId = null){
        // Get all payments for the specified user
        $builder = $this->select('payments.*, users.first_name, users.last_name, users.ref_code, users.email, users.broker_investor as broinv, projects.project_name, projects.id as pid')
                        ->join('users', 'payments.id_user = users.id')
                        ->join('projects', 'payments.project_id = projects.id', 'left')
                        ->whereIn('payments.status', ['Rejected', 'Abandoned']);

        // Per-project reporting: a company-level fee is not this project's money.
        $this->scopeToProject($builder, $projectId);

        return $builder->findAll();
    }

    /**
     * Find All Part Payments - Fetched by Admin
     */
    public function findAllPartPayments(){
        // Get all payments for the specified user
        $payments = $this->select('payments.*, users.first_name, users.last_name, users.ref_code, users.broker_investor as broinv, projects.project_name, projects.id as pid')
                        ->join('users', 'payments.id_user = users.id')
                        ->join('projects', 'payments.project_id = projects.id')
                        ->where('payments.status', 'Part')
                        ->findAll();
        return $payments;
    }

    /**
     * Find All New Payments - Fetched by Admin
     */
    public function findAllNewPayments(?int $projectId = null){
        // Get all payments for the specified user
        $builder = $this->select('payments.*, users.first_name, users.last_name, users.ref_code, users.broker_investor as broinv, projects.project_name, projects.id as pid')
                        ->join('users', 'payments.id_user = users.id')
                        ->join('projects', 'payments.project_id = projects.id', 'left')
                        ->where('payments.status', 'New');

        // Action queue: registration fees must be verifiable in every scope.
        $this->scopeToProject($builder, $projectId, true);

        return $builder->findAll();
    }

    /**
     * Stage B queue: payments that passed Stage A (details verified) and are
     * now awaiting AccountsB bank-receipt confirmation + final approval.
     * Joins the AccountsA verifier's name so the checker can see who did Stage A
     * (and so the "checker != maker" rule is transparent in the UI).
     */
    public function findAllStageBPending(?int $projectId = null){
        $builder = $this->select('payments.*, users.first_name, users.last_name, users.ref_code, users.email, users.broker_investor as broinv, projects.project_name, projects.id as pid, CONCAT(va.first_name, " ", va.last_name) as verified_a_name')
                        ->join('users', 'payments.id_user = users.id')
                        ->join('projects', 'payments.project_id = projects.id', 'left')
                        ->join('users va', 'payments.verified_a_by = va.id', 'left')
                        ->where('payments.status', 'AVerified');

        // Action queue: registration fees must be verifiable in every scope.
        $this->scopeToProject($builder, $projectId, true);

        return $builder->findAll();
    }

    /**
     * Find All Payments - Fetched by User
     */
    public function findAllUserPayments($userid = null, ?int $projectId = null){
        // Get all payments for the specified user
        $payments = $this->select('payments.*, CAST(payments.created_at AS DATE) as created_date, users.first_name, users.last_name, users.ref_code, users.broker_investor as broinv, projects.project_name, projects.id as pid')
                        ->join('users', 'payments.id_user = users.id')
                        ->join('projects', 'payments.project_id = projects.id', 'left')
                        ->where('id_user', $userid)
                        // Abandoned = checkout dismissed / stale-sweep'd. These are
                        // not real purchases, so they must not appear in the user's
                        // purchase history grid.
                        ->where('payments.status !=', 'Abandoned');

        // A member's own money: their registration fee is theirs to see whatever
        // project happens to be selected.
        $this->scopeToProject($payments, $projectId, true);

        return $payments->findAll();
    }

    /**
     * Fild All payemnts
     */
    public function findAllSoldProperties() {
        // Verified sale rows only (Approved/Part). Abandoned, Rejected, New,
        // Pending are never real sales and must not appear or be counted.
        $rows = $this->select('payments.*, CAST(payments.created_at AS DATE) as created_date, users.first_name, users.last_name, users.ref_code, users.broker_investor as broinv, projects.project_name, projects.id as pid')
                        ->join('users', 'payments.id_user = users.id')
                        ->join('projects', 'payments.project_id = projects.id')
                        // ->where('payments.is_coupon', 0)
                        ->where('payments.sold_units > 0')
                        ->whereIn('payments.status', self::VERIFIED_STATUSES)
                        // Approved rows first, then most recent, so the row we keep
                        // per sale is the canonical fully-paid one when present.
                        ->orderBy("FIELD(payments.status, 'Approved', 'Part')", 'ASC', false)
                        ->orderBy('payments.id', 'DESC')
                        ->findAll();

        // Collapse to ONE row per sale_id. A sale can have several verified
        // instalment rows, each carrying the SAME sold_units / amount_billed for
        // the whole sale — listing or summing every row would multiply the
        // sale's units and value. Keep the first (canonical) row per sale.
        $bySale = [];
        foreach ($rows as $r) {
            $sid = $r['sale_id'] ?? null;
            if ($sid === null) { $bySale[] = $r; continue; }
            if (!isset($bySale[$sid])) {
                $bySale[$sid] = $r;
            }
        }

        return array_values($bySale);
    }

    /**
     * Every payment ROW for sales that represent a real sold property, across
     * all users — used by the admin Sold Properties grid which renders one
     * consolidated PARENT row per sale_id with an expandable CHILD table of all
     * the individual payment records.
     *
     * A "sold property" sale = a sale_id that has at least one verified row
     * which actually sold units (sold_units > 0, status Approved/Part). For
     * each such sale we return ALL of its non-Abandoned rows (the original
     * purchase, instalments/top-ups, and any rejected attempts) so the child
     * table can list the full payment trail.
     *
     * @return array
     */
    public function findAllSoldPropertyPayments(?int $projectId = null): array
    {
        $db = \Config\Database::connect();

        // sale_ids that represent a real sold property. The project filter has to
        // be applied HERE as well as on the outer fetch — scoping only the outer
        // query would still walk every project's sale_ids to get here.
        $soldSales = $db->table('payments')
            ->select('sale_id')
            ->where('sold_units >', 0)
            ->whereIn('status', self::VERIFIED_STATUSES);

        if ($projectId !== null) {
            $soldSales->where('project_id', $projectId);
        }

        $soldSaleRows = $soldSales->groupBy('sale_id')->get()->getResultArray();

        $saleIds = array_values(array_filter(array_column($soldSaleRows, 'sale_id')));
        if (empty($saleIds)) {
            return [];
        }

        // All non-Abandoned rows for those sales, grouped naturally by sale_id
        // then chronological so the view can consolidate + list them in order.
        $builder = $this->select('payments.*, CAST(payments.created_at AS DATE) as created_date, users.first_name, users.last_name, users.ref_code, users.broker_investor as broinv, projects.project_name, projects.id as pid')
                    ->join('users', 'payments.id_user = users.id')
                    ->join('projects', 'payments.project_id = projects.id')
                    ->whereIn('payments.sale_id', $saleIds)
                    ->where('payments.status !=', 'Abandoned')
                    ->orderBy('payments.sale_id', 'ASC')
                    ->orderBy('payments.id', 'ASC');

        if ($projectId !== null) {
            $builder->where('payments.project_id', $projectId);
        }

        return $builder->findAll();
    }

    /**
     * Fetches all Data for single Investor Payment.
     *
     * @param int $sale_id The Sales ID
     * @return array An array containing payments, grand total, and today's total.
     */
    public function getInvestorSalesData(string $sale_id): array
    {
        // Prefer the verified row for this sale (Approved first, then Part),
        // so the detail modal never shows an Abandoned/Rejected attempt's value.
        $payments = $this->select('payments.*, users.first_name, users.last_name, users.broker_investor as broinv, users.ref_code, users.email, users.mobile, users.pancard, users.address, users.city, users.state, users.pincode, users.country, projects.project_name, projects.id as pid')
                        ->join('users', 'payments.id_user = users.id')
                        // LEFT: registration fees carry no project (see
                        // PROJECT_INDEPENDENT); an inner join returned no row.
                        ->join('projects', 'payments.project_id = projects.id', 'left')
                        ->where('sale_id', $sale_id)
                        ->whereIn('payments.status', self::VERIFIED_STATUSES)
                        ->orderBy("FIELD(payments.status, 'Approved', 'Part')", 'ASC', false)
                        ->orderBy('payments.id', 'DESC')
                        ->first();


        // // Get the last executed query
        // $lastQuery = $this->db->getLastQuery();
        // // You can cast it to string to get the SQL
        // echo (string) $lastQuery;
        // // Or use the getQuery() method
        // echo $lastQuery->getQuery();;
        // exit();
        // Return all the data in a single array
        return [
            'payments' => $payments
        ];
    }

    /**
     * Fetches all Data for single Broker Payment.
     *
     * @param int $sale_id The Sales ID
     * @return array An array containing payments, grand total, and today's total.
     */
    public function getBrokerSalesData(string $sale_id): array
    {
        // Prefer the verified row for this sale (Approved first, then Part),
        // so the detail modal never shows an Abandoned/Rejected attempt's value.
        $payments = $this->select('payments.*, users.first_name, users.last_name, users.broker_investor as broinv, users.ref_code, users.email, users.mobile, users.pancard, users.address, users.city, users.state, users.pincode, users.country, projects.project_name, projects.id as pid')
                        ->join('users', 'payments.id_user = users.id')
                        // LEFT: registration fees carry no project (see
                        // PROJECT_INDEPENDENT); an inner join returned no row.
                        ->join('projects', 'payments.project_id = projects.id', 'left')
                        ->where('sale_id', $sale_id)
                        ->whereIn('payments.status', self::VERIFIED_STATUSES)
                        ->orderBy("FIELD(payments.status, 'Approved', 'Part')", 'ASC', false)
                        ->orderBy('payments.id', 'DESC')
                        ->first();


        // // Get the last executed query
        // $lastQuery = $this->db->getLastQuery();
        // // You can cast it to string to get the SQL
        // echo (string) $lastQuery;
        // // Or use the getQuery() method
        // echo $lastQuery->getQuery();;
        // exit();
        // Return all the data in a single array
        return [
            'payments' => $payments
        ];
    }

    /**
     * Fetches all payments for a user and calculates totals.
     *
     * @param int $id_user The user's ID.
     * @return array An array containing payments, grand total, and today's total.
     */
    public function getUserPaymentsAndTotals(int $id_user): array
    {
        // Get all payments for the specified user
        $payments = $this->where('id_user', $id_user)
                         ->findAll();

        // Calculate the grand total for the user
        $grandTotalResult = $this->selectSum('amount_paid')
                                ->where('id_user', $id_user)
                                ->get()
                                ->getRow();
        $grandTotal = $grandTotalResult->amount ?? 0;

        // Calculate the total for today's payments using the database date function
        $today = date('Y-m-d');
        $todayTotalResult = $this->selectSum('amount_paid')
                                ->where('id_user', $id_user)
                                ->where('DATE(created_at)', $today)
                                ->get()
                                ->getRow();
        $todayTotal = $todayTotalResult->amount ?? 0;

        // Return all the data in a single array
        return [
            'payments' => $payments,
            'grand_total' => $grandTotal,
            'today_total' => $todayTotal
        ];
    }

    /**
     * Fetches all payments for a user and calculates totals.
     *
     * @param int $id_user The user's ID.
     * @return array An array containing payments, grand total, and today's total.
     */
    public function getUserTotal(int $id_user): array
    {

        // Calculate the grand total for the user
        $grandTotalResult = $this->selectSum('amount_paid')
                                ->where('id_user', $id_user)
                                ->where('status', 'approved')
                                ->get()
                                ->getRow();
        $grandTotal = $grandTotalResult->amount_paid ?? 0;

        // Calculate the total for today's payments using the database date function
        $today = date('Y-m-d');
        $todayTotalResult = $this->selectSum('amount_paid')
                                ->where('id_user', $id_user)
                                ->where('DATE(created_at)', $today)
                                ->where('status', 'approved')
                                ->get()
                                ->getRow();
        $todayTotal = $todayTotalResult->amount_paid ?? 0;

        // Return all the data in a single array
        return [
            'grand_total' => $grandTotal,
            'today_total' => $todayTotal
        ];
    }

    /**
     * Fetches all payments for a user and calculates totals.
     *
     * @param 
     * @return array An array containing payments, grand total, and today's total.
     */
    public function getTotalReceived(?int $projectId = null): array
    {
        // Optional project scope. NULL = every project (the portfolio total),
        // which is the historic behaviour and stays the default.
        $scope = fn($b) => $projectId !== null ? $b->where('project_id', $projectId) : $b;

        // Calculate the grand total for verified payment for all users
        $grandTotalResult = $scope($this->selectSum('amount_paid')
                                ->where('is_coupon', '0')
                                ->whereIn('status', self::VERIFIED_STATUSES))
                                ->get()
                                ->getRow();

        // $lastQuery = $this->db->getLastQuery();
        // // You can cast it to string to get the SQL
        // var_dump($lastQuery); exit();


        $grandTotal = $grandTotalResult->amount_paid ?? 0;

        // Calculate the grand total for unverified for all users
        $grandTotalUnVfResult = $scope($this->selectSum('amount_paid')
                                // ->where('is_coupon', '0')
                                ->whereIn('status', self::PENDING_VERIFICATION_STATUSES))
                                ->get()
                                ->getRow();
        // var_dump($grandTotalResult);exit();
        $grandTotalUnVf = $grandTotalUnVfResult->amount_paid ?? 0;

        // Calculate the total for today's payments using the database date function
        $today = date('Y-m-d');
        $todayTotalResult = $scope($this->selectSum('amount_paid')
                                ->where('DATE(created_at)', $today)
                                // ->where('is_coupon', '0')
                                ->whereIn('status', self::VERIFIED_STATUSES))
                                ->get()
                                ->getRow();
        $todayTotal = $todayTotalResult->amount_paid ?? 0;
        // // Get the last executed query
        // $lastQuery = $this->db->getLastQuery();
        // // You can cast it to string to get the SQL
        // echo (string) $lastQuery;
        // var_dump($todayTotal);exit();

        // Return all the data in a single array
        return [
            'grand_total' => $grandTotal,
            'today_total' => $todayTotal,
            'unverified_total' =>  $grandTotalUnVf
        ];
    }

    /**
     * Fetches all payments for a user and calculates totals.
     *
     * @param int $unserid
     * @return array An array containing payments, grand total, and today's total.
     */
    public function getTotalUserReceived(int $id_user, ?int $projectId = null): array
    {
        // Optional project scope. NULL = every project, which is what a member
        // with holdings in one project sees anyway.
        $scope = fn($b) => $projectId !== null ? $b->where('project_id', $projectId) : $b;

        // Calculate the grand total for selected users
        $grandTotalResult = $scope($this->selectSum('amount_paid')
                                ->where('id_user', $id_user)
                                ->whereIn('status', self::VERIFIED_STATUSES))
                                ->get()
                                ->getRow();
        // var_dump($grandTotalResult);exit();
        $grandTotal = $grandTotalResult->amount_paid ?? 0;

        // Calculate the grand total for unverified for selected users
        $grandTotalUnVfResult = $scope($this->selectSum('amount_paid')
                                ->whereIn('status', self::PENDING_VERIFICATION_STATUSES)
                                ->where('id_user', $id_user))
                                ->get()
                                ->getRow();
        // var_dump($grandTotalResult);exit();
        $grandTotalUnVf = $grandTotalUnVfResult->amount_paid ?? 0;

        // Calculate the total for today's payments using the database date function
        $today = date('Y-m-d');
        $todayTotalResult = $scope($this->selectSum('amount_paid')
                                ->where('id_user', $id_user)
                                ->whereIn('status', self::VERIFIED_STATUSES)
                                ->where('DATE(created_at)', $today))
                                ->get()
                                ->getRow();
        $todayTotal = $todayTotalResult->amount_paid ?? 0;

        // Return all the data in a single array
        return [
            'grand_total' => $grandTotal,
            'today_total' => $todayTotal,
            'unverified_total' =>  $grandTotalUnVf
        ];
    }

    /**
     * Fetches all payments for a user and calculates totals.
     *
     * @param 
     * @return array An array containing total Sold & Today Sold units.
     */
    public function getTotalSold(?int $projectId = null): array
    {
        // Optional project scope. NULL = every project (the portfolio total),
        // which is the historic behaviour and stays the default.
        $scope = fn($b) => $projectId !== null ? $b->where('project_id', $projectId) : $b;

        // Calculate the grand total for all users.
        // Counts Approved + Part: a partially-paid property is still SOLD
        // (the inventory is allocated to the buyer regardless of remaining
        // balance). Only Pending / New / Rejected / Abandoned are excluded.
        $grandTotalResult = $scope($this->selectSum('sold_units')
                                ->whereIn('status', self::VERIFIED_STATUSES))
                                ->get()
                                ->getRow();

        $grandTotal = $grandTotalResult->sold_units ?? 0;

        // Calculate the grand total for unverified for selected users
        $grandTotalUnVfResult = $scope($this->selectSum('sold_units')
                                ->whereIn('status', self::PENDING_VERIFICATION_STATUSES))
                                ->get()
                                ->getRow();
        $grandTotalUnVf = $grandTotalUnVfResult->sold_units ?? 0;

        // Calculate the total for today's payments using the database date function
        $today = date('Y-m-d');
        $todayTotalResult = $scope($this->selectSum('sold_units')
                                ->where('DATE(created_at)', $today)
                                ->whereIn('status', self::VERIFIED_STATUSES))
                                ->get()
                                ->getRow();
        $todayTotal = $todayTotalResult->sold_units ?? 0;

        // Return all the data in a single array
        $data = [
            'total_sold' => $grandTotal,
            'today_sold' => $todayTotal,
            'unverified_sale' =>  $grandTotalUnVf
        ];
        // var_dump($data);exit();
        return $data;
    }

    /**
     * Fetches all Units Sold for a user 
     *
     * @param 
     * @return array An array containing total Sold & Today Sold units.
     */
    public function userTotalSold(int $id_user, ?int $projectId = null): array
    {
        // Optional project scope — see getTotalUserReceived().
        $scope = fn($b) => $projectId !== null ? $b->where('project_id', $projectId) : $b;

        // Calculate the grand total for all users. See getTotalSold() for
        // why Part counts as sold.
        $grandTotalResult = $scope($this->selectSum('sold_units')
                                ->where('id_user', $id_user)
                                ->whereIn('status', self::VERIFIED_STATUSES))
                                ->get()
                                ->getRow();
        // var_dump($grandTotalResult);exit();
        $grandTotal = $grandTotalResult->sold_units ?? 0;

         // Calculate the grand total for unverified for selected users
        $grandTotalUnVfResult = $scope($this->selectSum('sold_units')
                                ->whereIn('status', self::PENDING_VERIFICATION_STATUSES)
                                ->where('id_user', $id_user))
                                ->get()
                                ->getRow();
        $grandTotalUnVf = $grandTotalUnVfResult->sold_units ?? 0;

        // Calculate the total for today's payments using the database date function
        $today = date('Y-m-d');
        $todayTotalResult = $scope($this->selectSum('sold_units')
                                ->where('id_user', $id_user)
                                ->where('DATE(created_at)', $today)
                                ->whereIn('status', self::VERIFIED_STATUSES))
                                ->get()
                                ->getRow();
        $todayTotal = $todayTotalResult->sold_units ?? 0;

        // Return all the data in a single array
        return [
            'total_sold' => $grandTotal,
            'today_sold' => $todayTotal,
            'unverified_sale' =>  $grandTotalUnVf
        ];
    }

    /**
     * Gets the total amount paid with an 'Approved' status by a user today.
     *
     * @param int $userId The ID of the user.
     * @return float The total amount paid today. Returns 0 if no payments are found.
     */
    public function getTotalPaidToday(int $userId): float
    {
        // Use the Query Builder to construct the query.
        $total = $this->builder()
                      // Select the sum of the 'amount_paid' column
                      ->selectSum('amount_paid')
                      // Filter by the user ID, which is 'id_user' in your table
                      ->where('id_user', $userId)
                      // Only count payments with verified statuses (Approved + Part)
                      ->whereIn('status', self::VERIFIED_STATUSES)
                      // Ensure the payment's date matches the current date.
                      // DATE(created_at) extracts just the date part.
                      // CURDATE() returns the current date.
                      ->where("DATE(created_at) = CURDATE()")
                      // Get the single row result as an array
                      ->get()
                      ->getRowArray();

        // The query returns a single row with a key like 'amount_paid'.
        // If no records are found, the sum will be null.
        // The ?? 0 operator handles this, ensuring a float is always returned.
        return (float)($total['amount_paid'] ?? 0);
    }


    /**
     * Calculates and distributes a multi-level pass-up bonus based on a rank differential
     * up the sponsorship chain. The bonus for a user is paid based on the difference between
     * their rank percentage and the last downline user who was paid a bonus.
     *
     * @param int $paymentId The ID of the payment from the `payments` table.
     * @return bool Returns true on successful bonus distribution, false otherwise.
     */
    public function calculatePassUpBonus(int $paymentId): bool 
    {
        // Start a database transaction to ensure all bonus payments are atomic.
        $this->db->transBegin();

        // The company/master account never earns pass-up. Configurable; default id 1.
        $companyUserId = (int) ((new \App\Models\SettingModel())->getSetting('company_account_user_id') ?? '1');

        try {
            // 1. Get the details of the payment.
            $payment = $this->db->table('payments')
                               ->where('id', $paymentId)
                               ->get()
                               ->getRow();

            if (!$payment) {
                log_message('error', "Payment with ID {$paymentId} not found.");
                $this->db->transRollback();
                return false;
            }

            // ── PHASE 2 (P2-2): every % in this chain resolves against the SALE's
            // project. Broker registration is project-independent (project_id = 0),
            // so it falls back to the default (first) project's ladder — matching
            // PaymentController::getSponsorValue.
            $projectId = (int) ($payment->project_id ?? 0);
            if ($projectId <= 0) {
                $defProj = $this->db->table('projects')->orderBy('id', 'ASC')->get(1)->getRow();
                $projectId = $defProj ? (int) $defProj->id : 0;
            }

            // The ceiling every sale distributes (this project's top rank %, e.g. 18).
            // Whatever isn't paid to members up to this ceiling becomes Company income,
            // so the sale totals exactly the ceiling — mirrors the Rebuild button.
            $maxRate = (new \App\Models\RankModel())->maxValueForProject($projectId);

            // 2. Get the paying user's details to start the upline chain.
            $payingUser = $this->db->table('users')
                                   ->where('id', $payment->id_user)
                                   ->get()
                                   ->getRow();

            if (!$payingUser) {
                log_message('error', "User with ID {$payment->id_user} not found.");
                $this->db->transRollback();
                return false;
            }

            // 3. Skip the immediate direct upline (the paying user's sponsor).
            $firstUplineUser = $this->db->table('users')
                                        ->where('ref_code', $payingUser->sponsor_id)
                                        ->get()
                                        ->getRow();
            // var_dump($firstUplineUser); exit();
            if (!$firstUplineUser) {
                // No sponsor/upline at all — the entire ceiling is Company income.
                $this->insertCompanyRemainder($payment, $maxRate, 'sponsor not found');
                $this->db->transCommit();
                return true;
            }

            // 4. Initialize the baseline rank value with the *first upline's* rank.
            // This is the percentage the next upline must exceed to get a bonus.
            // If the first upline is the company account it earns nothing and must
            // not raise the baseline, so treat its rank as 0.
            $lastBonusRecipientRankValue = ((int) $firstUplineUser->id === $companyUserId)
                ? 0.0
                : $this->getRankValueForUser($firstUplineUser->id, $projectId);
            $downlineSponsorId = $firstUplineUser->sponsor_id;

            // Loop up the sponsorship chain starting from the second upline.
            while ($downlineSponsorId) {
                // Get the current upline user based on the downline's sponsor_id.
                $uplineUser = $this->db->table('users')
                                       ->where('ref_code', $downlineSponsorId)
                                       ->get()
                                       ->getRow();

                if (!$uplineUser) {
                    // No more upline users, so we can stop.
                    break;
                }

                // The company/master account never earns — skip it without
                // touching the baseline, then continue up the chain.
                if ((int) $uplineUser->id === $companyUserId) {
                    $downlineSponsorId = $uplineUser->sponsor_id;
                    continue;
                }

                // Get the rank value for the current upline user.
                $uplineRankValue = $this->getRankValueForUser($uplineUser->id, $projectId);
                
                // Check if the current upline user has a higher rank than the last bonus recipient.
                // The bonus chain only continues when a bonus is successfully paid out.
                if ($uplineRankValue > $lastBonusRecipientRankValue) {
                    // 5. Calculate the bonus amount based on the rank differential.
                    $bonusPercentage = ($uplineRankValue - $lastBonusRecipientRankValue) / 100;
                    $bonusAmount = (float)$payment->amount_paid * (float)$bonusPercentage;

                    // 6. Update the upline user's Total Income in the `users` table.
                    $this->db->table('users')
                             ->where('id', $uplineUser->id)
                             ->set('total_income', 'total_income + ' . (float)$bonusAmount, false)
                             ->update();

                    // 7. Log the bonus transaction into the `incomes` table.
                    $this->db->table('incomes')->insert([
                        'id_user'        => $uplineUser->id,
                        'payment_id'        => $payment->id,
                        'project_id'     => $payment->project_id,
                        'income_type'    => 'passup',
                        // Pass-up pays the DIFFERENTIAL between this upline's
                        // rank and the last recipient's — that differential is
                        // the effective rate for this row, not the upline's
                        // headline rank %.
                        'commission_percent' => round($bonusPercentage * 100, 2),
                        'rank_id'            => (int) ($uplineUser->rank_id ?? 0) ?: null,
                        'income_amount'  => (float)$bonusAmount,
                        'income_details' => json_encode([
                            'payment_id'        => $payment->id,
                            'source_user_id'    => $payment->id_user,
                            'rank_differential' => $bonusPercentage * 100 . '%'
                        ])
                    ]);

                    // 7b. If this upline has an open commission lien (from a prior
                    // refund clawback of already-withdrawn commission), recover it
                    // FIRST from this newly-earned pass-up before it becomes
                    // withdrawable. No-op for members without a lien. Shares this
                    // method's open transaction (same DB connection).
                    $passupIncomeId = (int) $this->db->insertID();
                    (new \App\Services\RefundService())
                        ->applyToLiens((int) $uplineUser->id, $passupIncomeId, (float) $bonusAmount, 'passup');

                    // 8. A bonus was paid, so we now set this user's rank as the
                    // new baseline for the next comparison.
                    $lastBonusRecipientRankValue = $uplineRankValue;
                }

                // Move to the next upline user regardless of whether a bonus was paid.
                $downlineSponsorId = $uplineUser->sponsor_id;
            }

            // Company remainder — book the undistributed part of the ceiling so
            // this sale totals exactly the ceiling (mirrors the Rebuild button).
            $distributedRate = min((float) $lastBonusRecipientRankValue, $maxRate);
            $this->insertCompanyRemainder($payment, $maxRate - $distributedRate, 'chain below ceiling');

            // If everything was successful, commit the transaction.
            $this->db->transCommit();
            return true;

        } catch (\Exception $e) {
            // If any operation failed, rollback the transaction and log the error.
            $this->db->transRollback();
            log_message('error', 'Bonus calculation transaction failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Book the undistributed slice of a sale (the part of the ceiling that no
     * member earned) as Company income on id_user = 0 — available for later
     * distribution, never a member's or the admin's earning. No-op if <= 0.
     * Shares the caller's open transaction (same DB connection).
     */
    private function insertCompanyRemainder($payment, float $rate, string $reason): void
    {
        if ($rate <= 0.00001) {
            return;
        }
        $now = date('Y-m-d H:i:s');
        $this->db->table('incomes')->insert([
            'id_user'        => 0,
            'payment_id'     => $payment->id,
            'project_id'     => $payment->project_id,
            'income_type'    => 'company',
            // Retained remainder. It has a rate but belongs to no rank, so
            // rank_id stays NULL.
            'commission_percent' => round((float) $rate, 2),
            'income_amount'  => (float) $payment->amount_paid * $rate / 100,
            'income_details' => json_encode([
                'payment_id'     => $payment->id,
                'source_user_id' => $payment->id_user,
                'company_rate'   => rtrim(rtrim(number_format($rate, 4, '.', ''), '0'), '.') . '%',
                'reason'         => $reason,
            ]),
            'status'         => 'available',
            'created_at'     => $now,
            'updated_at'     => $now,
        ]);
    }

    /**
     * The payout % a user earns INSIDE a given project.
     *
     * PHASE 2 (P2-2): a member's rank LEVEL is global (`users.rank_id`) but the
     * payout % is configured per project, and `ranks.rank_id` is a global PK, so
     * the level must be mapped into the sale project's own ladder rather than
     * read straight off the row the user's rank_id happens to point at.
     *
     * @param int $userId    The ID of the user.
     * @param int $projectId The project the sale belongs to.
     * @return float The rank value percentage in that project.
     */
    protected function getRankValueForUser(int $userId, int $projectId): float
    {
        // First, get the user's rank ID from the `users` table.
        $user = $this->db->table('users')
                         ->where('id', $userId)
                         ->get()
                         ->getRow();

        if (!$user) {
            return 0.00; // Return 0 if user not found.
        }

        // A plain investor earns no commission and never raises the pass-up baseline.
        helper('team');
        if (is_plain_investor((array) $user)) {
            return 0.00;
        }

        return (new \App\Models\RankModel())->valueForProject((int) $user->rank_id, $projectId);
    }



    /**
     * Calculates the total amount paid by a list of users for today's data with 'Approved' status.
     *
     * @param array $userIds An array of user IDs.
     * @return float The total amount paid today by all users in the array.
     */
    public function getTotalPaidByUsers(array $userIds): float
    {
        if (empty($userIds)) {
            return 0.00;
        }

        // $total = $this->builder()
        //               ->selectSum('amount_paid')
        //               ->whereIn('id_user', $userIds)
        //               ->where('status', 'Approved')
        //               ->where("DATE(created_at) = CURDATE()") // Filter for today's data only
        //               ->get()
        //               ->getRowArray();

        $total = $this->builder()
                      ->selectSum('amount_paid')
                      ->whereIn('id_user', $userIds)
                      ->whereIn('status', self::VERIFIED_STATUSES)
                      ->get()
                      ->getRowArray();

        return (float)($total['amount_paid'] ?? 0);
    }

    /**
     * Get Credit Note Volume for Admin
     * 
     */
    public function getTotalCreditNoteVolume(?int $projectId = null){
        $builder = $this->builder()
            ->selectSum('amount_paid')
            ->groupStart()
                ->where('payment_method', 'CouponCode')
                ->orWhere('payment_method', 'CreditNote')
            ->groupEnd();
        if ($projectId !== null) {
            $builder->where('project_id', $projectId);
        }
        $total = $builder->get()->getRowArray();
                    
        return (float)($total['amount_paid'] ?? 0);
    }

    /**
     * Get all individual credit note / coupon payments for the dashboard modal.
     * Returns each payment row joined with the paying user's name and email.
     *
     * @return array
     */
    public function getUsedCreditNotes(?int $projectId = null): array
    {
        $builder = $this->db->table('payments')
            ->select([
                'payments.id',
                'payments.transaction_id  AS credit_note_number',
                'payments.amount_paid     AS amount',
                'payments.amount_paid     AS amount_raw',
                "IF(coupons.is_active = 1, 'Available', 'Used') AS status",
                'payments.created_at      AS applied_at',
                'CONCAT(users.first_name, " ", users.last_name) AS user_name',
                'users.email',
            ])
            ->join('users', 'payments.id_user = users.id', 'left')
            ->join('coupons', 'coupons.code = payments.transaction_id', 'left')
            ->whereIn('payments.payment_method', ['CouponCode', 'CreditNote']);
        if ($projectId !== null) {
            $builder->where('payments.project_id', $projectId);
        }
        return $builder->orderBy('payments.created_at', 'DESC')->get()->getResultArray();
    }

    /**
     * Get the total sum of 'amount_paid' for approved payments since a specific date.
     * * @param string $datetime format Y-m-d H:i:s
     * @return float
     */
    public function getSumSince(string $datetime)
    {
        $result = $this->selectSum('amount_paid')
                       ->where('created_at >=', $datetime)
                       ->whereIn('status', self::VERIFIED_STATUSES) // Approved + Part — both are valid received payments
                       ->first();

        return (float) ($result['amount_paid'] ?? 0);
    }

    /**
     * Get the user's pending purchase, if any.
     *
     * Business rule: a user can only have ONE pending purchase at a time
     * (across all sale_ids). The pending purchase is the most recent row
     * with balance > 0 for this user, joined with all rows sharing the same
     * sale_id so we can derive the plan + total paid so far.
     *
     * Returns:
     *   - null if no pending purchase
     *   - assoc array with keys:
     *       sale_id, project_id, sold_units, plan ('part'|'90day'|'emi'|'unknown'),
     *       amount_billed (gross), original_initial, total_paid_so_far,
     *       balance, first_payment_date, days_since_first, due_within_days,
     *       latest_payment_id, rows (all rows for this sale_id), notes
     *
     * @param  int  $userId
     * @return array|null
     */
    public function getUserPendingPurchase(int $userId, ?int $projectId = null): ?array
    {
        $db = \Config\Database::connect();

        // Find the latest row for the user with balance > 0. This identifies
        // the user's MOST-RECENT open purchase. A user can carry more than one
        // open purchase at a time — see getUserPendingPurchases() for the full
        // list the dashboard renders.
        //
        // $projectId scopes the search to one project. The purchase-blocking
        // rule needs that: dues are confined to the project they arose in, so
        // arrears on HYBRID FARMIN must not stop a Nova Grid purchase (owner's
        // decision, 2026-08-03). Passing null keeps the original cross-project
        // behaviour for callers that genuinely want "any open purchase", such as
        // the dashboard's pending-payment widget.
        $q = $db->table('payments')
            ->where('id_user', $userId)
            ->where('balance >', 0)
            ->whereIn('status', ['New', 'AVerified', 'Part', 'Approved']);  // exclude Rejected & Pending (gateway not-yet-confirmed)

        if ($projectId !== null && $projectId > 0) {
            $q->where('project_id', $projectId);
        }

        $latest = $q
            ->orderBy('payment_date', 'DESC')
            ->orderBy('id', 'DESC')
            ->limit(1)
            ->get()->getRowArray();

        if (!$latest) return null;

        return $this->buildPendingPurchaseForSale($userId, (string) $latest['sale_id']);
    }

    /**
     * Return EVERY open purchase (each distinct sale_id that still carries an
     * outstanding balance) for a user — most-urgent first. A user can have
     * multiple part-payments due at once, so the dashboard lists them all,
     * each with its own "Pay Now" action.
     *
     * Every element has the identical shape returned by
     * getUserPendingPurchase().
     *
     * @param  int  $userId
     * @return array  list of pending-purchase detail arrays (empty if none)
     */
    public function getUserPendingPurchases(int $userId): array
    {
        $db = \Config\Database::connect();

        // Distinct sale_ids that still carry a balance, latest activity first.
        $sales = $db->table('payments')
            ->select('sale_id, MAX(payment_date) AS last_date, MAX(id) AS last_id')
            ->where('id_user', $userId)
            ->where('balance >', 0)
            ->whereIn('status', ['New', 'AVerified', 'Part', 'Approved'])
            ->groupBy('sale_id')
            ->orderBy('last_date', 'DESC')
            ->orderBy('last_id', 'DESC')
            ->get()->getResultArray();

        $out = [];
        foreach ($sales as $s) {
            $detail = $this->buildPendingPurchaseForSale($userId, (string) $s['sale_id']);
            // Keep only sales whose LIVE balance (billed − verified paid, with
            // rejected rows excluded) is still > 0. The per-row `balance > 0`
            // snapshot filter above can surface a sale that is actually settled
            // once a previously-counted row was later Rejected.
            if ($detail !== null && (float) ($detail['balance'] ?? 0) > 0) {
                $out[] = $detail;
            }
        }

        // Most-urgent first: fewest days remaining (overdue == 0) floats to top.
        usort($out, static function ($a, $b) {
            return ((int) ($a['days_remaining'] ?? PHP_INT_MAX))
                 <=> ((int) ($b['days_remaining'] ?? PHP_INT_MAX));
        });

        return $out;
    }

    /**
     * Compact fingerprint of a member's open purchases (sale, balance, paid).
     * The dashboard polls this so a due-payment card disappears on its own
     * once an admin approves the payment, instead of waiting for a reload.
     */
    public static function pendingSignature(array $pendingPurchases): string
    {
        $parts = [];
        foreach ($pendingPurchases as $p) {
            $parts[] = ($p['sale_id'] ?? '') . ':' . round((float) ($p['balance'] ?? 0), 2)
                     . ':' . round((float) ($p['total_paid_so_far'] ?? 0), 2);
        }
        sort($parts);
        return implode('|', $parts);
    }

    /**
     * Resolve a single open purchase by its sale_id for a given user.
     *
     * Used by the Pay Now flow so a user with MULTIPLE pending payments can
     * pay any one of them (not only the most-recent). Returns null when the
     * sale_id does not belong to the user or no longer carries a balance.
     *
     * @param  int     $userId
     * @param  string  $saleId
     * @return array|null
     */
    public function getUserPendingPurchaseBySale(int $userId, string $saleId): ?array
    {
        $saleId = trim($saleId);
        if ($saleId === '') return null;

        $detail = $this->buildPendingPurchaseForSale($userId, $saleId);
        if ($detail === null || (float) ($detail['balance'] ?? 0) <= 0) {
            return null;
        }
        return $detail;
    }

    /**
     * Build the full pending-purchase detail structure for one (user, sale_id).
     *
     * Extracted from getUserPendingPurchase() so the single-purchase,
     * all-purchases and pay-by-sale lookups share one implementation.
     *
     * @param  int     $userId
     * @param  string  $saleId
     * @return array|null  null when the sale has no verified rows for this user
     */
    private function buildPendingPurchaseForSale(int $userId, string $saleId): ?array
    {
        $db = \Config\Database::connect();

        // Most-recent still-outstanding row for this sale (stable reference id).
        $latest = $db->table('payments')
            ->where('id_user', $userId)
            ->where('sale_id', $saleId)
            ->where('balance >', 0)
            ->whereIn('status', ['New', 'AVerified', 'Part', 'Approved'])
            ->orderBy('payment_date', 'DESC')
            ->orderBy('id', 'DESC')
            ->limit(1)
            ->get()->getRowArray();

        // Pull every row for this sale_id (chronological) so we can compute
        // total paid so far and identify the original purchase row.
        // Includes both 'Approved' (fully-paid rows) AND 'Part' (partial
        // payments that have been admin-verified — money IS received).
        // Excluding 'Part' would under-count the user's payments toward
        // their pending purchase and make the displayed balance wrong.
        $rows = $db->table('payments')
            ->where('sale_id', $saleId)
            ->whereIn('status', self::VERIFIED_STATUSES)
            ->where('id_user', $userId)
            ->orderBy('payment_date', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()->getResultArray();

        if (empty($rows)) return null;

        $firstRow = $rows[0];

        // Total paid so far = sum of amount_paid across non-rejected rows
        $totalPaidSoFar = 0.0;
        foreach ($rows as $r) {
            if ($r['status'] !== 'Rejected') {
                $totalPaidSoFar += (float) $r['amount_paid'];
            }
        }

        // Derive plan from notes (primary) or payment_method (fallback).
        // notes typically starts with one of:
        //   "Part Payment ..."   "Company EMI ..." / "Company Instl. ..."
        //   "90 Days Plan ..."
        $plan = $this->detectPlan($firstRow);

        // RERA section 13: no more than 10% before the registered agreement for sale; no deadline runs until then.
        $agreements    = new \App\Services\SaleAgreementService($db);
        $agreement     = $agreements->find($saleId, $userId);
        $agreementRoom = $agreements->room($saleId, $userId);
        $startDate     = \App\Services\SaleAgreementService::deadlineStart(
            $firstRow['payment_date'] ?: $firstRow['created_at'], $agreement);
        $datedRow      = ['payment_date' => $startDate] + $firstRow;

        // Admin-granted delayed schedule (bespoke instalments) — when present it
        // overrides the plan; its own due dates/amounts drive the widget below.
        $customSchedule = (new \App\Models\PaymentScheduleModel())->getForSale($userId, $saleId);
        if ($agreementRoom !== null) {
            // dated instalments are made once the agreement is recorded
        } elseif (empty($customSchedule) && $plan === \App\Services\MilestonePlanService::CODE) {
            // Built-house milestone plan: the stages after the first payment become a dated schedule
            // the first time the verified sale is read.
            (new \App\Services\MilestonePlanService())->ensureSchedule($userId, (string) $saleId, $datedRow);
            $customSchedule = (new \App\Models\PaymentScheduleModel())->getForSale($userId, $saleId);
        } elseif (empty($customSchedule) && \App\Services\CustomPlanSchedule::isCustom($firstRow)) {
            // The admin's own plan: its instalments become a dated schedule the first time the verified sale is read.
            (new \App\Services\CustomPlanSchedule())->ensure($userId, (string) $saleId, $datedRow);
            $customSchedule = (new \App\Models\PaymentScheduleModel())->getForSale($userId, $saleId);
        }
        if (!empty($customSchedule)) {
            $plan = 'delayed';
        }

        // Days since the deadlines started (the first payment, or the later agreement)
        $firstDate = $firstRow['payment_date'] ?: $firstRow['created_at'];
        $daysSinceFirst = 0;
        if ($startDate) {
            $t = strtotime($startDate);
            if ($t) {
                $daysSinceFirst = (int) floor((time() - $t) / 86400);
            }
        }

        // Plan deadline window (days from first payment), taken from the terms
        // the sale was SOLD UNDER, so editing a plan cannot move a deadline the
        // member has already been given. 'full' is the tightest at 7 days.
        //
        // The ternary below is the pre-snapshot behaviour, kept verbatim for
        // rows the backfill has not reached. A bespoke admin schedule still
        // overrides everything, as before: its own dates drive the widget.
        if ($plan !== 'delayed' && ! empty($firstRow['plan_terms'])) {
            $dueWithinDays = (new \App\Services\PlanTermsService())
                ->overdueWindowDaysFor($firstRow);
        } else {
            $dueWithinDays = ($plan === 'part')  ? 30
                           : (($plan === '90day') ? 90
                           : (($plan === 'emi')   ? 365
                           : (($plan === 'full')  ? 7 : 30)));
        }

        // ── Schedule + next-due computation (plan-aware) ──────────────────
        // For 90-Day Plan and Company Instl., compute the full payment
        // schedule and pick the next-due instalment so the dashboard widget
        // can show the user exactly what to pay next and when.
        //
        // Top-up payments share the same sale_id, so we count the non-Rejected
        // rows beyond the first one to know how many instalments are paid.
        $topupCount = 0;
        foreach ($rows as $i => $r) {
            if ($i === 0) continue;                      // skip the original DP row
            if (($r['status'] ?? '') === 'Rejected') continue;
            $topupCount++;
        }

        $schedule       = [];
        $nextInstalment = null;
        $firstTs        = strtotime($startDate ?: 'now');

        if ($plan === 'delayed' && !empty($customSchedule)) {
            // Bespoke admin-granted schedule: one row per instalment. The
            // schedule only covers the balance that was OUTSTANDING when it was
            // granted (its instalments sum to that outstanding), so paid-state
            // must be measured against payments made TOWARD the schedule — not
            // the total paid on the whole sale (which includes the original
            // payment made before the schedule existed).
            //   paid_at_grant     = netBilled − scheduleTotal
            //   paid_toward_sched = total_paid_so_far − paid_at_grant
            $n = count($customSchedule);
            $scheduleTotal = 0.0;
            foreach ($customSchedule as $ins) { $scheduleTotal += (float) $ins['amount']; }
            $netBilledSched     = (float) $firstRow['amount_billed'];
            $paidTowardSchedule = max(0.0, $totalPaidSoFar - ($netBilledSched - $scheduleTotal));
            $cumulative = 0.0;
            foreach ($customSchedule as $ins) {
                $cumulative += (float) $ins['amount'];
                $isPaid = ($paidTowardSchedule + 1.0) >= $cumulative;
                $schedule[] = [
                    // Milestone-plan stages (no admin grantor) carry their own name.
                    'label'    => (empty($ins['granted_by']) && !empty($ins['note']))
                        ? (string) $ins['note']
                        : 'Instalment ' . (int) $ins['instalment_no'] . ' of ' . $n,
                    'due_date' => $ins['due_date'],
                    'amount'   => (float) $ins['amount'],
                    'status'   => $isPaid ? 'paid' : 'due',
                ];
            }
            // Paid-instalment count for the "instalments paid: X of N" line.
            $topupCount = 0;
            foreach ($schedule as $s) { if (($s['status'] ?? '') === 'paid') $topupCount++; }
        } elseif ($plan === '90day') {
            // 90-Day Plan: Day 0 (DP), Day 45, Day 90.
            // Day 0 was the original initial; Day 45 + Day 90 each = balance/2
            // at the time of the original purchase (i.e. (netBilled - DP) / 2).
            $netBilled       = (float) $firstRow['amount_billed'];   // post-discount net
            $originalInitial = (float) $firstRow['amount_paid'];
            $remainingAfterDP = max(0, $netBilled - $originalInitial);
            $eachInstalment   = round($remainingAfterDP / 2, 2);

            $schedule[] = [
                'label'    => 'Initial Payment',
                'due_date' => date('Y-m-d', $firstTs),
                'amount'   => $originalInitial,
                'status'   => 'paid',
            ];
            $schedule[] = [
                'label'    => 'Day 45 Instalment',
                'due_date' => date('Y-m-d', $firstTs + 45 * 86400),
                'amount'   => $eachInstalment,
                'status'   => $topupCount >= 1 ? 'paid' : 'due',
            ];
            $schedule[] = [
                'label'    => 'Day 90 Instalment',
                'due_date' => date('Y-m-d', $firstTs + 90 * 86400),
                'amount'   => $eachInstalment,
                'status'   => $topupCount >= 2 ? 'paid' : 'due',
            ];
        } elseif ($plan === 'emi') {
            // Company Instl.: DP (Day 0) + 12 monthly instalments.
            // Each instalment = (netBilled - DP) / 12 — same formula the
            // server uses when validating top-up amount.
            $netBilled       = (float) $firstRow['amount_billed'];
            $originalInitial = (float) $firstRow['amount_paid'];
            $remainingAfterDP = max(0, $netBilled - $originalInitial);
            $monthly          = round($remainingAfterDP / 12, 2);

            $schedule[] = [
                'label'    => 'Down Payment',
                'due_date' => date('Y-m-d', $firstTs),
                'amount'   => $originalInitial,
                'status'   => 'paid',
            ];
            for ($i = 1; $i <= 12; $i++) {
                $schedule[] = [
                    'label'    => 'Instalment ' . $i . ' of 12',
                    'due_date' => date('Y-m-d', strtotime('+' . $i . ' months', $firstTs)),
                    'amount'   => $monthly,
                    'status'   => $topupCount >= $i ? 'paid' : 'due',
                ];
            }
        }

        // 90-day and monthly plans: an instalment is paid when the money covers it, not because "a payment" arrived.
        // A short one (Pay with Income, a corrected amount) leaves the rest of that instalment due.
        if (in_array($plan, ['90day', 'emi'], true) && $schedule !== []) {
            $covered    = $totalPaidSoFar - (float) $schedule[0]['amount'];   // beyond the down payment
            $needed     = 0.0;
            $topupCount = 0;
            for ($i = 1; $i < count($schedule); $i++) {
                $needed += (float) $schedule[$i]['amount'];
                if ($covered + 1.0 >= $needed) {
                    $schedule[$i]['status'] = 'paid';
                    $topupCount++;
                } else {
                    $schedule[$i]['status'] = 'due';
                    $schedule[$i]['amount'] = round(min((float) $schedule[$i]['amount'], $needed - $covered), 2);
                }
            }
        }

        // The next-due instalment is the first non-paid one in the schedule.
        foreach ($schedule as $row) {
            if (($row['status'] ?? '') === 'due') {
                $nextInstalment = $row;
                break;
            }
        }

        // Days-remaining / overdue. By default derived from the plan window; for
        // a bespoke delayed schedule it follows the NEXT instalment's due date.
        $daysRemaining = max(0, $dueWithinDays - $daysSinceFirst);
        $isOverdue     = false;
        if ($plan === 'delayed') {
            if ($nextInstalment) {
                $rawDays       = (int) ceil((strtotime($nextInstalment['due_date']) - time()) / 86400);
                $daysRemaining = max(0, $rawDays);
                $isOverdue     = $rawDays < 0;
            } else {
                $daysRemaining = 0;
            }
        }

        if ($agreementRoom !== null) {
            $daysRemaining = $dueWithinDays;
            $isOverdue     = false;
        }

        // ── TDS-residual detection ──────────────────────────────────────────
        // If the user has paid their full Net Investment but a small balance
        // remains that's ≈ 1% of total paid, it's the unpaid TDS the user was
        // supposed to submit separately as a self-assessment (we never deduct
        // TDS from any payment under the unified convention). Flag it so the
        // dashboards can show "TDS pending submission" rather than "pending
        // payment" — different action (submit TDS challan) than topping up.
        $netBilled       = (float) $firstRow['amount_billed'];

        // Compute the live balance from the invariant
        //     balance = amount_billed − total_paid_so_far
        // instead of trusting $latest['balance']. The stored `balance` on
        // each row is a SNAPSHOT taken at insert time and assumes every
        // earlier row would settle. If a previous attempt was later moved
        // to 'Rejected' (e.g. failed gateway payment, admin reversal), the
        // stored balance on subsequent rows becomes stale — it still
        // reflects the world where the rejected payment "counted".
        //
        // $totalPaidSoFar already correctly excludes Rejected rows
        // (computed above with `if ($r['status'] !== 'Rejected')`), so
        // (billed − paid) is always self-consistent with the running tally
        // shown to the user as "Paid so far: X of Y".
        //
        // Floored at 0 so any rounding noise doesn't produce a negative
        // outstanding number. Capped at $netBilled so an over-paid case
        // (which shouldn't happen, but defensively) doesn't go negative
        // either.
        $balanceVal      = max(0.0, $netBilled - $totalPaidSoFar);

        $expectedTds     = round($totalPaidSoFar * 0.01, 2);
        $tolerance       = 50.0;  // ±₹50 to absorb rounding across instalments
        $essentiallyPaid = ($netBilled > 0) && ($totalPaidSoFar >= 0.99 * $netBilled);
        $balanceLooksLikeTds = ($balanceVal > 0)
            && (abs($balanceVal - $expectedTds) <= $tolerance);
        $isTdsResidual = $essentiallyPaid && $balanceLooksLikeTds;

        return [
            'sale_id'            => $saleId,
            'project_id'         => (int) $firstRow['project_id'],
            'sold_units'         => (int) $firstRow['sold_units'],
            'plan'               => $plan,
            'amount_billed'      => $netBilled,
            'original_initial'   => (float) $firstRow['amount_paid'],
            'total_paid_so_far'  => $totalPaidSoFar,
            'balance'            => $balanceVal,
            'first_payment_date' => $firstDate,
            'days_since_first'   => $daysSinceFirst,
            'due_within_days'    => $dueWithinDays,
            'days_remaining'     => $daysRemaining,
            'is_overdue'         => $isOverdue,
            'latest_payment_id'  => (int) ($latest['id'] ?? 0),
            // agreement_room: what may still be paid before the agreement (RERA section 13)
            'agreement_required' => $agreementRoom !== null,
            'agreement_room'     => $agreementRoom,
            'agreement'          => $agreement,
            'roi_discount_total' => (float) ($firstRow['roi_discount_amount'] ?? 0),
            'coupon_total'       => (float) ($firstRow['coupon_adjusted_amount'] ?? 0),
            'rows'               => $rows,
            'notes'              => $firstRow['notes'] ?? '',
            // Plan-specific schedule + next-due (empty array for Part Pay)
            'schedule'           => $schedule,
            'next_instalment'    => $nextInstalment,
            'topup_count'        => $topupCount,
            // TDS-residual flag: this isn't a payment, it's an outstanding TDS
            // self-assessment that the user needs to submit separately.
            'is_tds_residual'    => $isTdsResidual,
            'tds_amount_due'     => $isTdsResidual ? $balanceVal : 0.0,
        ];
    }

    /**
     * Return all upcoming instalment payments due within the next N days,
     * across all users and all plan types.
     *
     * Used by the admin dashboard's "Upcoming Payments" grid so the team
     * can see who's about to be due and send reminders / pay-now links.
     *
     * Returns an array of rows shaped like:
     *   [
     *     'user_id'        => int,
     *     'user_name'      => string,   // first + last
     *     'user_email'     => string,
     *     'user_mobile'    => string,
     *     'sale_id'        => string,
     *     'plan'           => 'part' | '90day' | 'emi',
     *     'plan_label'     => string,   // human readable
     *     'sold_units'     => int,
     *     'amount_due'     => float,    // exact amount of next instalment
     *     'due_date'       => 'Y-m-d',  // when it's due
     *     'days_until_due' => int,      // negative if overdue
     *     'balance'        => float,    // total remaining balance
     *     'sequence_label' => string,   // 'Instalment 3 of 12' / 'Day 45' / '30-day window'
     *   ]
     *
     * Sorted by due_date ascending (most imminent first).
     */
    public function getUpcomingInstalments(int $days = 30, ?int $projectId = null): array
    {
        // ── Delegated to UpcomingPaymentService ──────────────────────────
        // This method used to carry its OWN copy of the instalment schedule:
        // hardcoded 30 / 45 / 90 days and 12 months, no Full Payment branch at
        // all, and no knowledge of admin-granted delayed schedules or of the
        // plan terms a sale was actually sold under. The member's own view
        // (buildPendingPurchaseForSale) knew all of those. So the reminder
        // cron and the admin grid — both fed from HERE — disagreed with what
        // the member was shown: Full Payment sales were never reminded, and a
        // member on an admin schedule was chased on the dates the admin had
        // replaced.
        //
        // The service derives every slot from the member-facing computation,
        // so there is one answer to "what does this member pay next". The row
        // shape below is preserved for the grid and the cron; new keys are
        // additive.
        return (new \App\Services\UpcomingPaymentService($this))->slots([
            'days'       => $days,
            'project_id' => $projectId,
        ]);
    }

    /**
     * Every (member, sale) pair that still carries a balance.
     *
     * The latest row per pair holds the current outstanding. Status filter
     * keeps only real open purchases the member is paying toward — a gateway
     * order that was never confirmed (Pending/Abandoned) or a rejected
     * payment must not read as money owed.
     *
     * Grouped on (sale_id, id_user), not sale_id alone: production has sale
     * ids shared between members, and grouping on the id by itself collapsed
     * them into one row — whoever held the highest id got the reminder, the
     * others vanished from the grid entirely.
     *
     * @return list<array{id_user:int, sale_id:string, project_id:int, balance:float, latest_id:int}>
     */
    public function openSalePairs(?int $projectId = null): array
    {
        $db = \Config\Database::connect();

        $projectFilter = $projectId !== null
            ? ' AND p1.project_id = ' . (int) $projectId
            : '';

        $rows = $db->query("
            SELECT p1.id AS latest_id, p1.id_user, p1.sale_id, p1.project_id, p1.balance
            FROM payments p1
            INNER JOIN (
                SELECT sale_id, id_user, MAX(id) AS max_id
                FROM payments
                WHERE sale_id IS NOT NULL AND sale_id <> ''
                  AND status IN ('New', 'AVerified', 'Approved', 'Part')
                GROUP BY sale_id, id_user
            ) p2 ON p1.id = p2.max_id
            WHERE p1.balance > 0
              AND p1.status IN ('New', 'AVerified', 'Approved', 'Part')
              {$projectFilter}
        ")->getResultArray();

        return array_map(static fn ($r) => [
            'id_user'    => (int) $r['id_user'],
            'sale_id'    => (string) $r['sale_id'],
            'project_id' => (int) $r['project_id'],
            'balance'    => (float) $r['balance'],
            'latest_id'  => (int) $r['latest_id'],
        ], $rows);
    }

    /**
     * The former in-line implementation, kept only until the service has been
     * exercised in production for a release. Not called by anything.
     *
     * @deprecated use getUpcomingInstalments() (which delegates to UpcomingPaymentService)
     */
    public function getUpcomingInstalmentsLegacy(int $days = 30, ?int $projectId = null): array
    {
        $db = \Config\Database::connect();

        // Optional project scope (NULL = every project). Applied to the OUTER
        // row only: the inner "latest row per sale" subquery must still see the
        // whole sale, or a sale whose latest row belongs to another project
        // would resolve to a stale balance.
        $projectFilter = $projectId !== null
            ? ' AND p1.project_id = ' . (int) $projectId
            : '';

        // Find every sale_id with a positive balance — those are open purchases.
        // For each sale_id, find the most recent (latest) row; that's the row
        // whose `balance` is the current outstanding for that sale.
        //
        // Status filter: only count rows in {New, Approved, Part} — i.e. real
        // open purchases the user is paying toward.
        //   - 'New'      = payment confirmed by gateway, awaiting admin verify
        //   - 'Approved' = verified, fully paid (balance should be 0 — guarded
        //                  by the WHERE clause anyway)
        //   - 'Part'     = verified, partially paid (legitimate "upcoming")
        // Excluded:
        //   - 'Pending'  = gateway order created but payment never confirmed
        //   - 'Abandoned'= user dismissed checkout / stale-sweep'd
        //   - 'Rejected' = payment failed / admin rejected
        // Without this filter, an abandoned purchase with balance > 0 would
        // appear in the admin's Upcoming Payments grid as if the user owed
        // money — even though they never actually bought anything.
        $latestRows = $db->query("
            SELECT p1.*
            FROM payments p1
            INNER JOIN (
                -- (sale_id, id_user), not sale_id alone. Production has five
                -- sale_ids shared between two and four different members;
                -- grouping on sale_id by itself collapsed them into one row, so
                -- the reminder went to whoever happened to own the highest id
                -- while the other members' open balances vanished entirely —
                -- never reminded, and absent from the admin's upcoming grid.
                SELECT sale_id, id_user, MAX(id) AS max_id
                FROM payments
                WHERE sale_id IS NOT NULL AND sale_id <> ''
                  AND status IN ('New', 'AVerified', 'Approved', 'Part')
                GROUP BY sale_id, id_user
            ) p2 ON p1.id = p2.max_id
            WHERE p1.balance > 0
              AND p1.status IN ('New', 'AVerified', 'Approved', 'Part')
              {$projectFilter}
        ")->getResultArray();

        if (empty($latestRows)) {
            return [];
        }

        // Collect user details in one batched query
        $userIds = array_unique(array_map(fn($r) => (int)$r['id_user'], $latestRows));
        $users   = [];
        if (!empty($userIds)) {
            $rows = $db->table('users')
                ->select('id, first_name, last_name, email, mobile')
                ->whereIn('id', $userIds)
                ->get()->getResultArray();
            foreach ($rows as $u) {
                $users[(int)$u['id']] = $u;
            }
        }

        $today      = strtotime('today');
        $cutoff     = $today + ($days * 86400);
        $upcoming   = [];

        foreach ($latestRows as $latest) {
            $saleId = (string) $latest['sale_id'];
            $userId = (int) $latest['id_user'];
            $user   = $users[$userId] ?? null;
            if (!$user) continue;

            // Fetch the user's full sale_id history (in chrono order) to
            // recompute the same per-sale view getUserPendingPurchase() does,
            // but for ALL users (not just session user). We need plan +
            // schedule + next-due here.
            // Scoped to the MEMBER as well as the sale. sale_id is not unique
            // across members in production, and $rows[0] anchors everything
            // below: the plan, the billed amount, the units, the running total
            // paid, and $firstTs — from which the instalment schedule and every
            // due date are derived.
            //
            // Without id_user, a member whose sale_id happened to collide with
            // an older sale inherited THAT sale's first payment date. One member
            // purchased on 21 Aug, collided with a June sale, and was told the
            // same day that their instalment was 15+ days overdue.
            $rows = $db->table($this->table)
                ->where('sale_id', $saleId)
                ->where('id_user', $userId)
                ->orderBy('id', 'ASC')
                ->get()->getResultArray();

            if (empty($rows)) continue;
            $firstRow = $rows[0];
            $plan = $this->detectPlan($firstRow);
            // The project this sale belongs to, so reminders can name it — a
            // member may owe instalments on more than one project at once.
            $saleProjectId = (int) ($firstRow['project_id'] ?? 0);

            // Count non-rejected top-up rows beyond the first (= instalments paid)
            $topupCount     = 0;
            $totalPaidSoFar = 0.0;
            foreach ($rows as $i => $r) {
                if (($r['status'] ?? '') === 'Rejected') continue;
                $totalPaidSoFar += (float) $r['amount_paid'];
                if ($i === 0) continue;
                $topupCount++;
            }

            $firstTs       = strtotime((string)($firstRow['payment_date'] ?? 'now'));
            $netBilled     = (float) $firstRow['amount_billed'];
            $origInitial   = (float) $firstRow['amount_paid'];
            $balance       = (float) $latest['balance'];
            $unitsSold     = (int)   $firstRow['sold_units'];

            // TDS-residual detection (same rule as getUserPendingPurchase).
            // If user is essentially fully paid (≥99% of Net Investment) and
            // the residual balance is ≈ 1% of total paid (±₹50 tolerance),
            // the row represents an outstanding TDS submission rather than
            // a regular instalment.
            $expectedTds     = round($totalPaidSoFar * 0.01, 2);
            $tolerance       = 50.0;
            $essentiallyPaid = ($netBilled > 0) && ($totalPaidSoFar >= 0.99 * $netBilled);
            $isTdsResidual   = ($balance > 0)
                && $essentiallyPaid
                && (abs($balance - $expectedTds) <= $tolerance);

            $userName  = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''));
            $userEmail = (string) ($user['email']  ?? '');
            $userPhone = (string) ($user['mobile'] ?? '');

            // Helper to push a candidate upcoming instalment row.
            // Only push if its due date is within [today, cutoff], OR overdue
            // (negative days_until_due) — the admin grid wants to see overdue
            // payments too so they can chase them.
            $pushCandidate = function(string $sequenceLabel, float $amountDue, int $dueTs, bool $tdsResidual = false)
                use (&$upcoming, $userId, $userName, $userEmail, $userPhone,
                     $saleId, $plan, $unitsSold, $balance, $today, $cutoff,
                     $saleProjectId) {

                if ($dueTs > $cutoff) return;            // beyond window
                if ($amountDue <= 0)  return;            // nothing to pay
                $planLabels = ['part' => 'Part Payment', '90day' => '90-Day Plan', 'emi' => 'Company Instl.'];
                $upcoming[] = [
                    'user_id'         => $userId,
                    'user_name'       => $userName ?: '—',
                    'user_email'      => $userEmail,
                    'user_mobile'     => $userPhone,
                    'sale_id'         => $saleId,
                    'project_id'      => $saleProjectId,
                    'plan'            => $plan,
                    'plan_label'      => $planLabels[$plan] ?? ucfirst($plan),
                    'sold_units'      => $unitsSold,
                    'amount_due'      => round($amountDue, 2),
                    'due_date'        => date('Y-m-d', $dueTs),
                    'days_until_due'  => (int) floor(($dueTs - $today) / 86400),
                    'balance'         => round($balance, 2),
                    'sequence_label'  => $sequenceLabel,
                    'is_tds_residual' => $tdsResidual,
                ];
            };

            // ── TDS-residual short-circuit ────────────────────────────────
            // If this purchase is essentially fully paid and what's left looks
            // like TDS, surface it as a TDS row immediately and skip the
            // plan-specific schedule (those instalments are all paid). Due
            // date for TDS submission is the same as the plan deadline window
            // (30/90/365 days from first payment), or "today" if overdue.
            if ($isTdsResidual) {
                $planWindow = ($plan === 'part') ? 30 : (($plan === '90day') ? 90 : 365);
                $dueTs      = $firstTs + ($planWindow * 86400);
                $pushCandidate('TDS submission (1% self-assessment)', $balance, $dueTs, true);
                continue;
            }

            if ($plan === 'part') {
                // Part Pay: the full outstanding balance is due within the
                // 30-day window from first payment. We surface a single row
                // with the END of that 30-day window as due_date.
                $dueTs = $firstTs + (30 * 86400);
                $pushCandidate('30-day window', $balance, $dueTs);

            } elseif ($plan === '90day') {
                // 90-Day Plan: Day 0 (DP, already paid), Day 45, Day 90.
                // Each remaining instalment = (netBilled − origInitial) / 2.
                $each = round(max(0, $netBilled - $origInitial) / 2, 2);
                $schedule = [
                    ['Day 45',  $firstTs + 45 * 86400],
                    ['Day 90',  $firstTs + 90 * 86400],
                ];
                $nextIdx = $topupCount; // 0 = next is Day 45, 1 = next is Day 90
                if (isset($schedule[$nextIdx])) {
                    [$label, $dueTs] = $schedule[$nextIdx];
                    $pushCandidate($label . ' instalment', $each, $dueTs);
                }

            } elseif ($plan === 'emi') {
                // Company Instl.: DP (Day 0) + 12 monthly instalments.
                // Each instalment = (netBilled − origInitial) / 12.
                $each = round(max(0, $netBilled - $origInitial) / 12, 2);
                $nextInstNum = $topupCount + 1;  // 1..12
                if ($nextInstNum >= 1 && $nextInstNum <= 12) {
                    $dueTs = strtotime('+' . $nextInstNum . ' months', $firstTs);
                    $pushCandidate('Instalment ' . $nextInstNum . ' of 12', $each, $dueTs);
                }
            }
        }

        // Sort by due_date ascending (most imminent first; overdue at the top
        // since their days_until_due is negative).
        usort($upcoming, fn($a, $b) => $a['days_until_due'] <=> $b['days_until_due']);

        return $upcoming;
    }

    /**
     * Detect which plan a payment row belongs to.
     *
     * Priority order:
     *   1. `plan` column (post-migration: 'part' | '90day' | 'emi') — primary
     *   2. `notes` field — back-compat for rows that predate the column
     *   3. `payment_method` enum prefix — last-resort fallback
     *
     * Returns 'part' as a safe default when nothing is identifiable.
     */
    public function detectPlan(array $row): string
    {
        // 1. New dedicated column (primary source of truth)
        $planCol = strtolower(trim((string)($row['plan'] ?? '')));
        if (in_array($planCol, ['part', '90day', 'emi', 'full', 'milestone'], true)) {
            return $planCol;
        }

        // 2. Notes prefix
        $notes  = strtolower((string)($row['notes'] ?? ''));
        if (str_contains($notes, 'part payment') || str_contains($notes, 'part pay')) {
            return 'part';
        }
        if (str_contains($notes, '90 days plan') || str_contains($notes, '90-day') || str_contains($notes, '90 day')) {
            return '90day';
        }
        if (str_contains($notes, 'company emi') || str_contains($notes, 'company instl') || str_contains($notes, 'instalment')) {
            return 'emi';
        }

        // 3. Payment method fallback
        $method = strtolower((string)($row['payment_method'] ?? ''));
        if (str_contains($method, '90 days plan')) return '90day';
        if (str_contains($method, 'company emi') || str_contains($method, 'company instl')) return 'emi';

        // Default to part — generic UPI / Bank Transfer / Payment Gateway is most often Part Pay
        return 'part';
    }

    /**
     * Stranded Razorpay 'Pending' rows older than the given window.
     * Restored: used by PaymentController::gatewayPendingList() (admin
     * reconciliation tool, route GET payments/gateway-pending). The method
     * had been dropped from the model while the controller still called it,
     * which fataled that route.
     *
     * @param int $minutesOld minimum age in minutes (caller clamps 5..43200)
     * @return array
     */
    public function findStalePendingGateway(int $minutesOld = 60, ?int $projectId = null): array
    {
        $builder = $this->select('payments.*, users.first_name, users.last_name, users.email, users.mobile, projects.project_name')
                    ->join('users',    'payments.id_user = users.id', 'left')
                    ->join('projects', 'payments.project_id = projects.id', 'left')
                    ->where('payments.status', 'Pending')
                    ->where('payments.payment_method', 'Payment Gateway')
                    ->where("payments.created_at < DATE_SUB(NOW(), INTERVAL {$minutesOld} MINUTE)")
                    ->orderBy('payments.created_at', 'ASC');

        // NULL = every project, the historic behaviour and still the default.
        if ($projectId !== null) {
            $builder->where('payments.project_id', $projectId);
        }

        return $builder->findAll();
    }

}
