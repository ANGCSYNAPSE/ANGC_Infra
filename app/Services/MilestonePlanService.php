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
    public function quote(array $stages, float $net): array
    {
        $out = [];
        $running = 0.0;
        $n = count($stages);
        foreach ($stages as $i => $s) {
            $amount = ($i === $n - 1)
                ? round($net - $running, 2)
                : (float) round($net * $s['percent'] / 100);
            $running += $amount;
            $out[] = $s + ['amount' => $amount, 'cumulative' => round($running, 2)];
        }

        return $out;
    }

    /** What the buyer pays online at checkout: stage 1 of the plan. */
    public function firstPayment(int $projectId, float $net, string $kind = 'housing'): int
    {
        $q = $this->quote($this->stagesForProject($projectId, $kind), $net);

        return $q === [] ? 0 : (int) round($q[0]['amount']);
    }

    /**
     * Create the dated schedule for the remaining stages of a sale, once.
     * Called with the sale's first (verified) payment row.
     */
    public function ensureSchedule(int $userId, string $saleId, array $firstRow): void
    {
        $model = new PaymentScheduleModel();
        if ($model->hasSchedule($userId, $saleId)) {
            return;
        }
        // A house (the plot carries a house type) follows the housing stages, a plain plot the plot stages.
        $plot = \Config\Database::connect()->table('project_plots')->select('house_type_id')->where('sale_id', $saleId)->get()->getRowArray();
        $kind = ($plot && (int) ($plot['house_type_id'] ?? 0) > 0) ? 'housing' : 'plot';
        $stages = $this->stagesForProject((int) ($firstRow['project_id'] ?? 0), $kind);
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
