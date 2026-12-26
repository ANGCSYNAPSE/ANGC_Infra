<?php

namespace App\Services;

use App\Models\PaymentScheduleModel;

/**
 * Milestone payment plan for built houses: a few staged payments (a share of the
 * total at each construction milestone) instead of the plot plans' part / 90-day /
 * company-instalment options.
 *
 * Stages live in `project_milestones` and are edited per project. A project with
 * none configured falls back to DEFAULTS, which are the company's standard sheet
 * (10% on agreement, 40% in 30 days, 22.5% at the 1st slab, 22.5% at the 2nd slab,
 * 5% on possession).
 *
 * The first stage is what the buyer pays online at checkout. The rest are turned
 * into a dated schedule (payment_schedules) the first time the sale is read after
 * that payment is verified, which is what the dashboard's "pending payment" card
 * and the Pay Now flow already work from.
 */
class MilestonePlanService
{
    public const CODE = 'milestone';

    /** Used when a project has no stages of its own. */
    public const DEFAULTS = [
        ['label' => 'Initial payment on agreement',               'percent' => 10.0, 'due_days' => 0,   'timeline_label' => 'Day 1'],
        ['label' => 'Registry & construction agreement, DPC start', 'percent' => 40.0, 'due_days' => 30,  'timeline_label' => 'Within 30 days'],
        ['label' => 'On casting of the 1st floor slab',            'percent' => 22.5, 'due_days' => 90,  'timeline_label' => 'Within 90 days'],
        ['label' => 'On casting of the 2nd floor slab',            'percent' => 22.5, 'due_days' => 120, 'timeline_label' => 'Within 120 days'],
        ['label' => 'Full & final payment',                        'percent' => 5.0,  'due_days' => 180, 'timeline_label' => 'On possession'],
    ];

    /** The company's plot payment sheet: 10% earnest, then 30% at 30, 60 and 90 days. Charges are paid at registry. */
    public const PLOT_DEFAULTS = [
        ['label' => 'Earnest payment',    'percent' => 10.0, 'due_days' => 0,  'timeline_label' => 'Day 1'],
        ['label' => 'Payment at 30 days', 'percent' => 30.0, 'due_days' => 30, 'timeline_label' => 'Within 30 days'],
        ['label' => 'Payment at 60 days', 'percent' => 30.0, 'due_days' => 60, 'timeline_label' => 'Within 60 days'],
        ['label' => 'Payment at 90 days', 'percent' => 30.0, 'due_days' => 90, 'timeline_label' => 'Within 90 days'],
    ];

    /**
     * Stages of a project's plan. Houses ('housing') always have a plan (the defaults when none is saved);
     * the plot plan ('plot') exists only when the admin has switched it on, i.e. saved stages for it.
     *
     * @return list<array{stage_no:int,label:string,percent:float,due_days:int,timeline_label:?string}>
     */
    public function stagesForProject(int $projectId, string $kind = 'housing'): array
    {
        $kind = $kind === 'plot' ? 'plot' : 'housing';
        $rows = [];
        $db = \Config\Database::connect();
        if ($projectId > 0 && $db->tableExists('project_milestones')) {
            $b = $db->table('project_milestones')->where('project_id', $projectId);
            if ($db->fieldExists('kind', 'project_milestones')) {
                $b->where('kind', $kind);
            } elseif ($kind === 'plot') {
                return [];
            }
            $rows = $b->orderBy('stage_no', 'ASC')->get()->getResultArray();
        }
        if ($rows === [] && $kind === 'housing') {
            foreach (self::DEFAULTS as $i => $d) {
                $rows[] = $d + ['stage_no' => $i + 1];
            }
        }

        return array_map(static fn (array $r) => [
            'stage_no'       => (int) $r['stage_no'],
            'label'          => (string) $r['label'],
            'percent'        => (float) $r['percent'],
            'due_days'       => (int) $r['due_days'],
            'timeline_label' => $r['timeline_label'] !== null && $r['timeline_label'] !== '' ? (string) $r['timeline_label'] : null,
        ], $rows);
    }

    /**
     * Whole-rupee amount of every stage for a net investment; the last stage
     * absorbs the rounding so the stages add up to the net exactly.
     *
     * @return list<array<string,mixed>> the stages, each with 'amount' and 'cumulative'
     */
    public function quote(array $stages, float $net, ?float $booking = null): array
    {
        $out = [];
        $running = 0.0;
        $n = count($stages);
        // An admin-set booking amount (houses) replaces stage 1's share; the later stages then split what is
        // left in proportion to their own percentages, the last one absorbing the rounding.
        $booking  = ($booking !== null && $booking > 0 && $n > 1) ? min((float) round($booking), $net) : null;
        $restPct  = $booking !== null ? (array_sum(array_column(array_slice($stages, 1), 'percent')) ?: 1.0) : 100.0;
        $restBase = $booking !== null ? $net - $booking : $net;
        foreach ($stages as $i => $s) {
            if ($i === 0 && $booking !== null) {
                $amount = $booking;
            } elseif ($i === $n - 1) {
                $amount = round($net - $running, 2);
            } else {
                $amount = (float) round($restBase * $s['percent'] / $restPct);
            }
            $running += $amount;
            $out[] = $s + ['amount' => $amount, 'cumulative' => round($running, 2)];
        }

        return $out;
    }

    /** What the buyer pays online at checkout: stage 1 of the plan (the admin's booking amount, for houses). */
    public function firstPayment(int $projectId, float $net, string $kind = 'housing', ?string $planKind = null): int
    {
        // stages by purchase kind (a rental unit follows the house construction stages); booking by plan kind
        $q = $this->quote($this->stagesForProject($projectId, $kind), $net, $this->bookingFor($projectId, $planKind ?? $kind));

        return $q === [] ? 0 : (int) round($q[0]['amount']);
    }

    /**
     * House stages from a form (stage_label[], stage_percent[], stage_days[], stage_timeline[]), checked:
     * each needs a name and a share in (0, 100]; at least two stages adding up to exactly 100%.
     * Shared by the project form and Settings > Payment Plans > Houses.
     *
     * @return list<array{label:string,percent:float,due_days:int,timeline_label:?string}>|string rows, or the error to show
     */
    public static function stagesFromInput(array $labels, array $percents, array $days, array $timelines)
    {
        $rows = [];
        foreach ($labels as $si => $sl) {
            $sl  = trim((string) $sl);
            $pct = (float) ($percents[$si] ?? 0);
            if ($sl === '' && $pct <= 0) {
                continue;
            }
            if ($sl === '' || strlen($sl) > 160 || $pct <= 0 || $pct > 100) {
                return 'Each payment stage needs a name and a share between 0 and 100%.';
            }
            $rows[] = [
                'label'          => $sl,
                'percent'        => $pct,
                'due_days'       => max(0, (int) ($days[$si] ?? 0)),
                'timeline_label' => mb_substr(trim((string) ($timelines[$si] ?? '')), 0, 60) ?: null,
            ];
        }
        if (count($rows) < 2 || abs(array_sum(array_column($rows, 'percent')) - 100) > 0.001) {
            return 'Housing payment stages need at least two stages that add up to exactly 100%.';
        }

        return $rows;
    }

    /** Replace a project's house stages (stage 1 is paid at checkout). */
    public function saveHousingStages(int $projectId, array $rows): void
    {
        $this->saveStages($projectId, 'housing', $rows);
    }

    /** Replace a project's stages of one kind ('housing' / 'plot'); no rows removes them (a plot Staged Plan switched off). */
    public function saveStages(int $projectId, string $kind, array $rows): void
    {
        $kind = $kind === 'plot' ? 'plot' : 'housing';
        $db = \Config\Database::connect();
        $db->transStart();
        $db->table('project_milestones')->where('project_id', $projectId)->where('kind', $kind)->delete();
        foreach (array_values($rows) as $si => $sr) {
            $db->table('project_milestones')->insert($sr + ['project_id' => $projectId, 'kind' => $kind, 'stage_no' => $si + 1]);
        }
        $db->transComplete();
    }

    /** The booking amount of the house Milestone / plot Staged plan (Settings > Payment Plans), or null for stage 1's own share. */
    public function bookingFor(int $projectId, string $kind): ?float
    {
        // a shop plot pays the plots' Staged Plan (the Shop set has no staged plan of its own)
        $kind = $kind === 'shop' ? 'plot' : $kind;
        return (new PlanCatalogueService())->milestoneBooking($projectId, in_array($kind, ['plot', 'rental'], true) ? $kind : 'housing');
    }

    /**
     * Create the dated schedule for the remaining stages of a sale, once.
     * Called with the sale's first (verified) payment row.
     */
    public function ensureSchedule(int $userId, string $saleId, array $firstRow): void
    {
        // This runs from page reads (the dashboard and the pending-payment AJAX can arrive together),
        // so two requests must not both see "no schedule" and both write one: serialise per sale.
        $db   = \Config\Database::connect();
        $lock = 'ng_ms_' . md5($saleId);
        $got  = (int) ($db->query('SELECT GET_LOCK(?, 5) AS l', [$lock])->getRow()->l ?? 0);
        if ($got !== 1) {
            return;   // another request is creating it right now
        }
        try {
            $this->createSchedule($userId, $saleId, $firstRow);
        } finally {
            $db->query('SELECT RELEASE_LOCK(?)', [$lock]);
        }
    }

    private function createSchedule(int $userId, string $saleId, array $firstRow): void
    {
        $model = new PaymentScheduleModel();
        if ($model->hasSchedule($userId, $saleId)) {
            return;
        }
        // House or plot stages, decided exactly as the gateway decided what to charge at checkout.
        $db        = \Config\Database::connect();
        $projectId = (int) ($firstRow['project_id'] ?? 0);
        $plot      = $db->table('project_plots')->select('house_type_id')->where('sale_id', $saleId)->get()->getRowArray();
        $project   = $db->table('projects')->select('project_type')->where('id', $projectId)->get()->getRowArray() ?? [];
        $kind      = PurchaseGuard::purchaseKind($project, $plot, 0);
        $stages    = $this->stagesForProject($projectId, $kind);
        if (count($stages) < 2) {
            return;
        }

        $net       = (float) ($firstRow['amount_billed'] ?? 0);
        $paid      = (float) ($firstRow['amount_paid'] ?? 0);
        $remaining = round($net - $paid, 2);
        if ($remaining <= 0) {
            return;
        }

        // The remaining stages share the remaining balance in proportion to their percentages.
        $rest      = array_slice($stages, 1);
        $restShare = array_sum(array_column($rest, 'percent')) ?: 1.0;
        $start     = strtotime((string) ($firstRow['payment_date'] ?: $firstRow['created_at'])) ?: time();

        $rows = [];
        $running = 0.0;
        $n = count($rest);
        foreach ($rest as $i => $s) {
            $amount = ($i === $n - 1)
                ? round($remaining - $running, 2)
                : (float) round($remaining * $s['percent'] / $restShare);
            $running += $amount;
            $rows[] = [
                'user_id'       => $userId,
                'sale_id'       => $saleId,
                'instalment_no' => $i + 1,
                'due_date'      => date('Y-m-d', strtotime('+' . $s['due_days'] . ' days', $start)),
                'amount'        => number_format($amount, 2, '.', ''),
                'note'          => $s['label'],
                'granted_by'    => null,
            ];
        }
        $model->insertBatch($rows);
    }
}
