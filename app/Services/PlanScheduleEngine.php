<?php // app/Services/PlanScheduleEngine.php

namespace App\Services;

/**
 * Prices a payment plan on one purchase: what is payable today, what is
 * owed, interest, admin fee, and the dated instalment schedule.
 *
 * PHASE 2 of PAYMENT_PLANS_DESIGN.md. The server-side twin of the browser's
 * PlanEngine (app/Views/partials/plan_engine_js.php) — that copy exists only
 * because the purchase page must reprice on every keystroke without a round
 * trip. This one is authoritative: the server validates what is submitted
 * against its own quote, never the browser's. plans:test-engine-js compares
 * the two across a spread of inputs; if they disagree, this one is right.
 *
 * Every rounding decision here is deliberate, including where it looks
 * arbitrary -- it mirrors the browser copy on purpose.
 */
class PlanScheduleEngine
{
    private const TDS_RATE = 0.01;

    /**
     * Price a plan.
     *
     * @param array<string, mixed> $terms decoded plan terms (see PlanTermsService / PaymentPlanModel::termsOf)
     * @param array<string, mixed> $ctx   gross, qty, roi_discount, coupon_discount, member_amount,
     *                                    start_date, tds_exempt, setting_amount
     * @return array<string, mixed>
     */
    public function quote(array $terms, array $ctx = []): array
    {
        $gross  = max(0.0, (float) ($ctx['gross'] ?? 0));
        $qty    = max(0, (int) ($ctx['qty'] ?? 0));
        $roi    = max(0.0, (float) ($ctx['roi_discount'] ?? 0));
        $coupon = max(0.0, (float) ($ctx['coupon_discount'] ?? 0));
        $start  = (string) ($ctx['start_date'] ?? gmdate('Y-m-d'));

        $netInvestment = max(0.0, $gross - $roi - $coupon);

        $dp       = $this->downPayment($terms, $ctx, $qty, $netInvestment);
        $payToday = $this->payableToday($terms, $dp, $coupon);
        $balance  = max(0.0, $netInvestment - $payToday);

        $fee   = $this->adminFee($terms, $qty, $netInvestment);
        $intr  = $this->interest($terms, $balance);

        $financed = $balance + $intr + $fee;
        $rows     = $this->instalments($terms, $financed, $start);

        return [
            'gross'           => $this->round2($gross),
            'roi_discount'    => $this->round2($roi),
            'coupon_discount' => $this->round2($coupon),
            'net_investment'  => $this->round2($netInvestment),
            'down_payment'    => $this->round2($dp),
            'payable_today'   => $this->round2($payToday),
            'balance'         => $this->round2($balance),
            'interest'        => $this->round2($intr),
            'admin_fee'       => $this->round2($fee),
            'total_balance'   => $this->round2($financed),
            'instalments'     => $rows,
            'tds_amount'      => ! empty($ctx['tds_exempt']) ? 0.0 : $this->tds($terms, $payToday, $financed, $netInvestment),
            'plan_code'       => $terms['code'] ?? null,
        ];
    }

    /** Brackets are [upper bound inclusive, amount]; a null bound means "and above". */
    private function bracketAmount(?array $brackets, int $qty): float
    {
        foreach (($brackets ?? []) as $pair) {
            [$upto, $amount] = $pair;
            if ($upto === null || $qty <= (int) $upto) {
                return (float) $amount;
            }
        }

        return 0.0;
    }

    private function downPayment(array $terms, array $ctx, int $qty, float $netInvestment): float
    {
        $dp = $terms['down_payment'] ?? ['type' => 'none'];

        switch ($dp['type'] ?? 'none') {
            case 'fixed':
                return (float) ($dp['amount'] ?? 0);

            case 'bracket':
                return $this->bracketAmount($dp['brackets'] ?? null, $qty);

            case 'member_choice':
                // Clamped to [floor, cap]. The floor drops to the cap when the
                // whole purchase is smaller than it, so a small purchase does
                // not become unpayable.
                $cap   = round($netInvestment);
                $floor = min((float) ($dp['min'] ?? 0), $cap);
                $typed = (float) ($ctx['member_amount'] ?? 0);

                return $typed > 0 ? min(max($typed, $floor), $cap) : $cap;

            case 'setting':
                // Server-side only — the page is given the resolved value.
                return (float) ($ctx['setting_amount'] ?? 0);

            default:
                return 0.0;
        }
    }

    /**
     * A credit note comes off today; an Code discount does not. Under
     * 'on_today' the down payment is already net of both, so subtracting the
     * note again would deduct it twice.
     */
    private function payableToday(array $terms, float $dp, float $coupon): float
    {
        if (($terms['discount_rule'] ?? 'on_balance') === 'on_today') {
            return max(0.0, $dp);
        }

        return max(0.0, $dp - $coupon);
    }

    private function adminFee(array $terms, int $qty, float $netInvestment): float
    {
        $f = $terms['admin_fee'] ?? ['type' => 'none'];

        switch ($f['type'] ?? 'none') {
            case 'flat':
                return (float) ($f['amount'] ?? 0);

            case 'percent':
                return round($netInvestment * (float) ($f['rate'] ?? 0));

            case 'bracket_or_percent':
                $upto = (int) ($f['per_unit_upto']['qty'] ?? 0);
                if ($qty > 0 && $qty <= $upto) {
                    return (float) ($f['per_unit_upto']['amount'] ?? 0) * $qty;
                }

                return round($netInvestment * (float) ($f['percent_above'] ?? 0));

            default:
                return 0.0;
        }
    }

    private function tenureYears(array $terms): float
    {
        $inst = $terms['instalments'] ?? [];
        if (($inst['type'] ?? '') !== 'series') {
            return 1.0;
        }

        $count = max(1, (int) ($inst['count'] ?? 1));
        $per   = match ($inst['every'] ?? 'month') {
            'week'  => 52,
            'year'  => 1,
            default => 12,
        };

        return $count / $per;
    }

    private function interest(array $terms, float $balance): float
    {
        $i = $terms['interest'] ?? ['type' => 'none'];
        if (($i['type'] ?? 'none') !== 'flat_annual') {
            return 0.0;
        }

        return round($balance * (float) ($i['rate'] ?? 0) * $this->tenureYears($terms));
    }

    // ── dates ────────────────────────────────────────────────────────────────
    // Kept in UTC throughout, so a server in any timezone dates a schedule the
    // same way the browser copy does.

    private function addDays(string $iso, int $days): string
    {
        return (new \DateTimeImmutable($iso, new \DateTimeZone('UTC')))
            ->modify($days . ' days')
            ->format('Y-m-d');
    }

    private function addPeriods(string $iso, string $every, int $n): string
    {
        $unit = match ($every) {
            'week'  => 'weeks',
            'year'  => 'years',
            default => 'months',
        };

        return (new \DateTimeImmutable($iso, new \DateTimeZone('UTC')))
            ->modify($n . ' ' . $unit)
            ->format('Y-m-d');
    }

    private function round2(float $n): float
    {
        return round($n, 2);
    }

    /**
     * The last instalment absorbs the rounding difference, so the schedule
     * sums to the financed total exactly.
     *
     * @param list<array<string, mixed>> $rows
     * @return list<array<string, mixed>>
     */
    private function absorbRemainder(array $rows, float $target): array
    {
        if ($rows === []) {
            return $rows;
        }

        $sum  = array_sum(array_column($rows, 'amount'));
        $diff = $this->round2($target - $sum);

        if (abs($diff) >= 0.01) {
            $last = count($rows) - 1;
            $rows[$last]['amount'] = $this->round2($rows[$last]['amount'] + $diff);
        }

        return $rows;
    }

    /** @return list<array<string, mixed>> */
    private function instalments(array $terms, float $financed, string $start): array
    {
        $inst = $terms['instalments'] ?? ['type' => 'none'];
        if (($inst['type'] ?? 'none') === 'none' || $financed <= 0) {
            return [];
        }

        if ($inst['type'] === 'explicit') {
            $paidSoFar = 0.0;
            $n         = 0;
            $out       = [];

            foreach (($inst['items'] ?? []) as $item) {
                $offset = (int) ($item['offset_days'] ?? 0);
                $share  = min(1.0, max(0.0, (float) ($item['share'] ?? 0)));
                // Shares are cumulative: 0.5 then 1.0 means half by the first
                // date and the rest by the second.
                $cumulative = $financed * $share;
                $amount     = $cumulative - $paidSoFar;
                $paidSoFar  = $cumulative;
                $n++;

                $row = [
                    'no'          => $n,
                    'due_date'    => $this->addDays($start, $offset),
                    'amount'      => $this->round2($amount),
                    'offset_days' => $offset,
                ];
                // a stage's own name and "when" (Payment Plans › In stages), only when the admin gave them
                if (($item['label'] ?? '') !== '')          { $row['label'] = (string) $item['label']; }
                if (($item['timeline_label'] ?? '') !== '') { $row['when']  = (string) $item['timeline_label']; }
                $out[] = $row;
            }

            return $this->absorbRemainder($out, $financed);
        }

        if ($inst['type'] === 'series') {
            $count = max(1, (int) ($inst['count'] ?? 1));
            $every = (string) ($inst['every'] ?? 'month');
            $first = (int) ($inst['first_offset_days'] ?? 30);
            $each  = $financed / $count;
            $firstDate = $this->addDays($start, $first);
            $out = [];

            for ($i = 0; $i < $count; $i++) {
                $due = $i === 0 ? $firstDate : $this->addPeriods($firstDate, $every, $i);
                $out[] = [
                    'no'          => $i + 1,
                    'due_date'    => $due,
                    'amount'      => $this->round2($each),
                    'offset_days' => (int) round(
                        ((new \DateTimeImmutable($due, new \DateTimeZone('UTC')))->getTimestamp()
                         - (new \DateTimeImmutable($start, new \DateTimeZone('UTC')))->getTimestamp()) / 86400
                    ),
                ];
            }

            return $this->absorbRemainder($out, $financed);
        }

        return [];
    }

    /** TDS is informational everywhere: quoted so the member knows the figure, never deducted or added. */
    private function tds(array $terms, float $payToday, float $financed, float $netInvestment): float
    {
        $finances = ($terms['interest']['type'] ?? 'none') !== 'none';

        return $finances
            ? round(($payToday + $financed) * self::TDS_RATE)
            : round($netInvestment * self::TDS_RATE);
    }
}
