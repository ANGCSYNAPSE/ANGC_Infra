<?php namespace App\Services;

use App\Models\PaymentModel;

/**
 * The next payment every open sale is waiting for — one "slot" per sale.
 *
 * ── WHY THIS EXISTS ──────────────────────────────────────────────────────────
 * Two things need to know what a member pays next and when: the member (their
 * dashboard, the pay-now page, the mobile app) and the company (the admin's
 * upcoming-payments grid, the daily reminder cron, and now an API for anyone
 * who wants to reach members with a payment coming up).
 *
 * They had two different answers. The member's side
 * (PaymentModel::buildPendingPurchaseForSale) understood admin-granted
 * delayed schedules, the plan terms the sale was sold under, the Full Payment
 * 7-day window and TDS residuals. The company's side
 * (the old getUpcomingInstalments) re-derived the schedule from hardcoded
 * 30 / 45 / 90 days and 12 months, had no Full Payment branch, and ignored
 * delayed schedules. So reminders went out for the wrong dates, or not at
 * all, on exactly the sales where the date mattered most.
 *
 * This service takes the member-facing computation and turns it into a flat,
 * uniform slot — the same slot no matter who is asking — and everything
 * company-side reads from here.
 *
 * ── A SLOT ───────────────────────────────────────────────────────────────────
 *   who        user_id, user_name, user_email, user_mobile, broker_investor
 *   what       sale_id, project_id, project_name, plan, plan_label, sold_units
 *   the slot   sequence_label, amount_due, due_date, days_until_due,
 *              status ('upcoming' | 'due_today' | 'overdue'), balance
 *   flags      is_tds_residual, is_admin_schedule
 *   action     pay_now_url
 *
 * Rows for the old consumers keep every key they already read.
 */
class UpcomingPaymentService
{
    public const STATUS_UPCOMING  = 'upcoming';
    public const STATUS_DUE_TODAY = 'due_today';
    public const STATUS_OVERDUE   = 'overdue';

    private const PLAN_LABELS = [
        'part'    => 'Part Payment',
        'full'    => 'Full Payment',
        '90day'   => '90-Day Plan',
        'emi'     => 'Company Instl.',
        'delayed' => 'Delayed Payment',
    ];

    private PaymentModel $payments;

    /**
     * Resolves one (user, sale) to the member-facing pending structure.
     * Injected so the derivation can be tested without a database.
     *
     * @var callable(int,string):?array
     */
    private $pendingResolver;

    /** @var array<int, array> user id → users row, batched per call */
    protected array $userCache = [];

    /** @var array<int, string> project id → name */
    protected array $projectNames = [];

    public function __construct(?PaymentModel $payments = null, ?callable $pendingResolver = null)
    {
        $this->payments        = $payments ?? new PaymentModel();
        $this->pendingResolver = $pendingResolver
            ?? fn (int $userId, string $saleId) => $this->payments->getUserPendingPurchaseBySale($userId, $saleId);
    }

    // ── Queries ──────────────────────────────────────────────────────────

    /**
     * Slots across the company, filtered.
     *
     * Options (all optional):
     *   days         int     window ahead of today; overdue slots are ALWAYS
     *                        included regardless (default 30)
     *   project_id   int     one project only
     *   user_id      int     one member only
     *   type         string  'Broker' | 'Investor'
     *   plan         string  'part' | 'full' | '90day' | 'emi' | 'delayed'
     *   status       string  'upcoming' | 'due_today' | 'overdue'
     *   include_tds  bool    keep TDS-residual slots (default true)
     *
     * @return list<array>
     */
    public function slots(array $opts = []): array
    {
        $days       = max(0, min(730, (int) ($opts['days'] ?? 30)));
        $projectId  = isset($opts['project_id']) && (int) $opts['project_id'] > 0 ? (int) $opts['project_id'] : null;
        $userId     = isset($opts['user_id']) && (int) $opts['user_id'] > 0 ? (int) $opts['user_id'] : null;
        $type       = $this->normaliseType((string) ($opts['type'] ?? ''));
        $plan       = strtolower(trim((string) ($opts['plan'] ?? '')));
        $status     = strtolower(trim((string) ($opts['status'] ?? '')));
        $includeTds = array_key_exists('include_tds', $opts) ? (bool) $opts['include_tds'] : true;

        $pairs = $this->payments->openSalePairs($projectId);
        if ($userId !== null) {
            $pairs = array_values(array_filter($pairs, static fn ($p) => $p['id_user'] === $userId));
        }
        if (empty($pairs)) {
            return [];
        }

        $this->primeUsers(array_column($pairs, 'id_user'));
        $this->primeProjects(array_column($pairs, 'project_id'));

        $today  = strtotime('today');
        $cutoff = $today + $days * 86400;
        $out    = [];

        foreach ($pairs as $pair) {
            $user = $this->userCache[$pair['id_user']] ?? null;
            if (!$user) {
                continue;   // orphaned payment row; nobody to remind
            }
            if ($type !== null && (string) ($user['broker_investor'] ?? '') !== $type) {
                continue;
            }

            $slot = $this->slotFor($pair['id_user'], $pair['sale_id'], $today);
            if ($slot === null) {
                continue;
            }
            if (!$includeTds && $slot['is_tds_residual']) {
                continue;
            }
            if ($plan !== '' && $slot['plan'] !== $plan) {
                continue;
            }
            if ($status !== '' && $slot['status'] !== $status) {
                continue;
            }
            // The window bounds the future only. Overdue is always news.
            if ($slot['days_until_due'] > 0 && strtotime($slot['due_date']) > $cutoff) {
                continue;
            }

            $out[] = $slot;
        }

        // Most urgent first: overdue (negative) rises to the top.
        usort($out, static fn ($a, $b) => $a['days_until_due'] <=> $b['days_until_due']
            ?: strcmp($a['sale_id'], $b['sale_id']));

        return $out;
    }

    /**
     * One member's own slots — every open sale, no window.
     *
     * @return list<array>
     */
    public function slotsForUser(int $userId): array
    {
        return $this->slots(['user_id' => $userId, 'days' => 730]);
    }

    /**
     * Headline numbers for a set of slots.
     *
     * @param list<array> $slots
     * @return array{count:int, members:int, amount_due:float, by_status:array<string,int>, by_plan:array<string,array{count:int,amount_due:float}>}
     */
    public function summary(array $slots): array
    {
        $byStatus = [self::STATUS_OVERDUE => 0, self::STATUS_DUE_TODAY => 0, self::STATUS_UPCOMING => 0];
        $byPlan   = [];
        $members  = [];
        $total    = 0.0;

        foreach ($slots as $s) {
            $byStatus[$s['status']] = ($byStatus[$s['status']] ?? 0) + 1;
            $byPlan[$s['plan']] ??= ['count' => 0, 'amount_due' => 0.0];
            $byPlan[$s['plan']]['count']++;
            $byPlan[$s['plan']]['amount_due'] += (float) $s['amount_due'];
            $members[$s['user_id']] = true;
            $total += (float) $s['amount_due'];
        }

        foreach ($byPlan as &$p) {
            $p['amount_due'] = round($p['amount_due'], 2);
        }

        return [
            'count'      => count($slots),
            'members'    => count($members),
            'amount_due' => round($total, 2),
            'by_status'  => $byStatus,
            'by_plan'    => $byPlan,
        ];
    }

    // ── Derivation ───────────────────────────────────────────────────────

    /**
     * The slot for one (user, sale), or null when nothing is due.
     *
     * Everything about WHEN and HOW MUCH comes from the member-facing pending
     * structure — this only reads it. That is the point: the company can never
     * again chase a member for a date the member was not shown.
     */
    public function slotFor(int $userId, string $saleId, ?int $today = null): ?array
    {
        $today ??= strtotime('today');

        $pending = ($this->pendingResolver)($userId, $saleId);
        // Before the agreement for sale nothing is due, so there is nothing to remind about (RERA section 13).
        if ($pending === null || (float) ($pending['balance'] ?? 0) <= 0 || ! empty($pending['agreement_required'])) {
            return null;
        }

        $plan     = (string) ($pending['plan'] ?? 'part');
        $balance  = round((float) $pending['balance'], 2);
        $firstTs  = strtotime((string) ($pending['first_payment_date'] ?: 'now')) ?: $today;
        $window   = (int) ($pending['due_within_days'] ?? 30);
        $next     = $pending['next_instalment'] ?? null;

        if (!empty($pending['is_tds_residual'])) {
            // Fully paid; what remains is the 1% TDS self-assessment. Due at
            // the end of the plan window, like the balance would have been.
            $label  = 'TDS submission (1% self-assessment)';
            $amount = round((float) ($pending['tds_amount_due'] ?: $balance), 2);
            $dueTs  = $firstTs + $window * 86400;
        } elseif (is_array($next) && !empty($next['due_date'])) {
            // 90-day, Company Instl., admin-granted: a scheduled instalment.
            $label  = (string) ($next['label'] ?? 'Next instalment');
            $amount = round(min((float) $next['amount'], $balance), 2);
            $dueTs  = strtotime((string) $next['due_date']) ?: $today;
        } else {
            // Part Pay / Full Payment: the whole balance, by the end of the
            // window the sale was sold under (30 days; 7 for Full Payment).
            $label  = $window . '-day window';
            $amount = $balance;
            $dueTs  = $firstTs + $window * 86400;
        }

        if ($amount <= 0) {
            return null;
        }

        $dueDay    = strtotime(date('Y-m-d', $dueTs));
        $daysUntil = (int) floor(($dueDay - $today) / 86400);
        $status    = $daysUntil < 0 ? self::STATUS_OVERDUE
                   : ($daysUntil === 0 ? self::STATUS_DUE_TODAY : self::STATUS_UPCOMING);

        $user      = $this->userCache[$userId] ?? $this->loadUser($userId);
        $projectId = (int) ($pending['project_id'] ?? 0);

        return [
            // who
            'user_id'         => $userId,
            'user_name'       => trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')) ?: '—',
            'user_email'      => (string) ($user['email'] ?? ''),
            'user_mobile'     => (string) ($user['mobile'] ?? ''),
            'broker_investor' => (string) ($user['broker_investor'] ?? ''),
            'ref_code'        => (string) ($user['ref_code'] ?? ''),
            // what
            'sale_id'         => $saleId,
            'project_id'      => $projectId,
            'project_name'    => $this->projectNames[$projectId] ?? '',
            'plan'            => $plan,
            'plan_label'      => self::PLAN_LABELS[$plan] ?? ucfirst($plan),
            'sold_units'      => (int) ($pending['sold_units'] ?? 0),
            // the slot
            'sequence_label'  => $label,
            'amount_due'      => $amount,
            'due_date'        => date('Y-m-d', $dueDay),
            'days_until_due'  => $daysUntil,
            'status'          => $status,
            'balance'         => $balance,
            'total_paid'      => round((float) ($pending['total_paid_so_far'] ?? 0), 2),
            'amount_billed'   => round((float) ($pending['amount_billed'] ?? 0), 2),
            // flags
            'is_tds_residual'   => !empty($pending['is_tds_residual']),
            'is_admin_schedule' => $plan === 'delayed',
            // action
            'pay_now_url'     => site_url('payments/pay-now/' . rawurlencode($saleId)),
        ];
    }

    // ── Helpers ──────────────────────────────────────────────────────────

    private function normaliseType(string $type): ?string
    {
        return match (strtolower(trim($type))) {
            'broker', 'brokers'     => 'Broker',
            'investor', 'investors' => 'Investor',
            default                 => null,
        };
    }

    /** @param list<int> $ids */
    protected function primeUsers(array $ids): void
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids))));
        $ids = array_diff($ids, array_keys($this->userCache));
        if (empty($ids)) {
            return;
        }
        $rows = \Config\Database::connect()->table('users')
            ->select('id, first_name, last_name, email, mobile, broker_investor, ref_code')
            ->whereIn('id', array_values($ids))
            ->get()->getResultArray();
        foreach ($rows as $u) {
            $this->userCache[(int) $u['id']] = $u;
        }
    }

    protected function loadUser(int $id): ?array
    {
        $this->primeUsers([$id]);

        return $this->userCache[$id] ?? null;
    }

    /** @param list<int> $ids */
    protected function primeProjects(array $ids): void
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids))));
        $ids = array_diff($ids, array_keys($this->projectNames));
        if (empty($ids)) {
            return;
        }
        try {
            $rows = \Config\Database::connect()->table('projects')
                ->select('id, project_name')
                ->whereIn('id', array_values($ids))
                ->get()->getResultArray();
            foreach ($rows as $p) {
                $this->projectNames[(int) $p['id']] = (string) $p['project_name'];
            }
        } catch (\Throwable $e) {
            // A name is decoration; a missing one must not fail the slot.
        }
    }
}
