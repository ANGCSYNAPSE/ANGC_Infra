<?php

namespace App\Services;

use App\Models\PaymentScheduleModel;

/**
 * The balance of a sale made under an admin's own plan (Settings > Payment Plans > "New plan"), as dated rows in
 * payment_schedules -- the same rows a bespoke admin schedule and the house Milestone plan use, so the dashboard,
 * Pay Now and the ledger already know how to show and collect them.
 *
 * Priced from the terms frozen on the sale (payments.plan_terms), never the plan as it is today.
 */
class CustomPlanSchedule
{
    /** Whether a payments row was sold under a plan that is not one of the built-in ones. */
    public static function isCustom(array $firstRow): bool
    {
        $code = strtolower(trim((string) ($firstRow['plan'] ?? '')));

        return $code !== '' && $code !== 'broker' && $code !== 'delayed'
            && ! in_array($code, PurchaseGuard::PURCHASE_PLANS, true)
            && ! empty($firstRow['plan_terms']);
    }

    /**
     * The rows for a balance: the plan's instalments over what is still owed (plus its interest and admin fee),
     * or one row at the plan's overdue window for a plan without instalments.
     *
     * @return list<array{instalment_no:int, due_date:string, amount:float}>
     */
    public static function rowsFor(array $terms, float $net, float $paid, string $startDate): array
    {
        $remaining = round($net - $paid, 2);
        if ($remaining <= 0) {
            return [];
        }
        // Today's payment is what was actually paid, so the instalments cover exactly the rest.
        $terms['down_payment']  = ['type' => 'fixed', 'amount' => $paid];
        $terms['discount_rule'] = 'on_today';
        $q = (new PlanScheduleEngine())->quote($terms, ['gross' => $net, 'qty' => 1, 'start_date' => $startDate, 'tds_exempt' => true]);

        $rows = array_map(static fn ($i) => ['instalment_no' => (int) $i['no'], 'due_date' => (string) $i['due_date'], 'amount' => (float) $i['amount']], $q['instalments']);
        if ($rows === []) {
            $days = (int) ($terms['overdue_window_days'] ?? 30);
            $rows = [['instalment_no' => 1, 'due_date' => date('Y-m-d', strtotime($startDate . ' +' . $days . ' days')), 'amount' => $remaining]];
        }

        return $rows;
    }

    /** Write the schedule once per sale (page reads can arrive together, so serialised like the Milestone plan's). */
    public function ensure(int $userId, string $saleId, array $firstRow): void
    {
        $terms = json_decode((string) ($firstRow['plan_terms'] ?? ''), true);
        if (! is_array($terms)) {
            return;
        }
        $db   = \Config\Database::connect();
        $lock = 'ng_cp_' . md5($saleId);
        if ((int) ($db->query('SELECT GET_LOCK(?, 5) AS l', [$lock])->getRow()->l ?? 0) !== 1) {
            return;
        }
        try {
            $model = new PaymentScheduleModel();
            if ($model->hasSchedule($userId, $saleId)) {
                return;
            }
            $start = date('Y-m-d', strtotime((string) ($firstRow['payment_date'] ?: $firstRow['created_at'])) ?: time());
            $label = (string) ($terms['label'] ?? $firstRow['plan']);
            $rows  = self::rowsFor($terms, (float) ($firstRow['amount_billed'] ?? 0), (float) ($firstRow['amount_paid'] ?? 0), $start);
            foreach ($rows as $r) {
                $model->insert([
                    'user_id'       => $userId,
                    'sale_id'       => $saleId,
                    'instalment_no' => $r['instalment_no'],
                    'due_date'      => $r['due_date'],
                    'amount'        => number_format($r['amount'], 2, '.', ''),
                    'note'          => $label . ' · instalment ' . $r['instalment_no'] . ' of ' . count($rows),
                    'granted_by'    => null,
                ]);
            }
        } finally {
            $db->query('SELECT RELEASE_LOCK(?)', [$lock]);
        }
    }
}
