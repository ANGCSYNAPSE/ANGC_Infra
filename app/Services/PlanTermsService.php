<?php // app/Services/PlanTermsService.php

namespace App\Services;

/**
 * The canonical terms of each payment plan, as data.
 *
 * PHASE 1 of PAYMENT_PLANS_DESIGN.md. This class does one job: describe what a
 * plan MEANS, so those terms can be frozen onto a purchase at the moment it is
 * made (`payments.plan_terms`).
 *
 * WHY THIS EXISTS
 * ---------------
 * `payments.plan` is a VARCHAR(16) code. A purchase made under "EMI, 12% flat
 * over 12 months, 21,000 down" records the string 'emi' and nothing else. Every
 * consumer -- PenaltyService, the instalment schedule, ROI discounting, the
 * dashboard totals -- re-derives the terms from whatever the constants say
 * TODAY. So changing EMI to 14% silently reinterprets every EMI purchase ever
 * made, under terms the buyer never agreed to: due dates move, penalties
 * recompute, reported balances shift.
 *
 * Snapshotting the terms at purchase time ends that. After this, a plan can be
 * edited freely and completed sales are untouched.
 *
 * IMPORTANT -- THIS IS A TRANSCRIPTION, NOT A REDESIGN
 * ----------------------------------------------------
 * Every number here is copied from the JavaScript constants in
 * app/Views/properties/purchase.php (~lines 1770-1855), which remain the live
 * source of truth until Phase 3 moves the purchase page onto this data. If the
 * two ever disagree, purchase.php is right and this file is a bug.
 *
 * The overdue window (`overdue_window_days`) is transcribed from a THIRD copy:
 * PenaltyService::WINDOW_DAYS and a duplicated ternary in
 * PaymentModel::buildPendingPurchaseForSale, which a comment asks future
 * readers to keep in agreement by hand. It drives penalties, so a plan edit
 * changing it today would recompute charges on sales already made.
 *
 * Note two pairs that look like duplicates and are not:
 *   - part's down-payment bracket is 21,000 / 31,000 / 91,000
 *   - emi's  down-payment bracket is 21,000 / 33,000 / 91,000   (33 not 31)
 * and only emi carries an admin fee. Collapsing them would change quoted money.
 *
 * Phase 2 replaces this class with rows in a `payment_plans` table. The shape
 * returned here is deliberately the shape that table will store, so the
 * changeover is a source swap and not a rewrite.
 */
class PlanTermsService
{
    /** Bumped when any terms below change, so a snapshot says which vintage it froze. */
    public const TERMS_VERSION = 2;   // 2: added overdue_window_days

    public const PLANS = ['full', 'part', '90day', 'emi', 'broker', 'milestone'];

    /**
     * The plan assumed when a row carries none.
     *
     * Not a guess: it is what the code already does today, in
     * DashboardController (`$p = $r['plan'] ?? 'part'`) and PaymentController's
     * fallback chain. Phase 1 must freeze current behaviour exactly, including
     * where that behaviour rests on a default -- correcting it here would make
     * the snapshot a change rather than a record.
     */
    public const DEFAULT_PLAN = 'part';

    /**
     * Full terms for a plan code, or null if the code is unknown.
     *
     * @return array<string,mixed>|null
     */
    public function terms(string $code): ?array
    {
        $code = strtolower(trim($code));

        return match ($code) {
            'full'   => $this->full(),
            'part'   => $this->part(),
            '90day'  => $this->ninetyDay(),
            'emi'    => $this->emi(),
            'broker' => $this->broker(),
            'milestone' => $this->milestone(),
            default  => null,
        };
    }

    // ── the four plans, transcribed ──────────────────────────────────────────

    /**
     * Full Payment. The one plan where the member names today's amount, and the
     * only one where BOTH discounts come off today rather than off the balance
     * -- when today's payment can be the whole total, the discount has to be
     * inside it or the member is asked for more than they owe.
     */
    private function full(): array
    {
        return [
            'code'          => 'full',
            'label'         => 'Full Payment',
            'down_payment'  => [
                'type' => 'member_choice',
                'min'  => 91000,        // FULL_MIN_FIRST; or the total when that is less
                'max'  => 'total_payable',
            ],
            'instalments'   => ['type' => 'none'],
            'interest'      => ['type' => 'none'],
            'admin_fee'     => ['type' => 'none'],
            'discount_rule' => 'on_today',
            'roi_multiplier' => null,   // n/a: the discount is taken today
            'overdue_window_days' => 7,
            'eligibility'   => ['min_qty' => 1, 'max_qty' => null],
        ];
    }

    /** Milestone plan (built houses): stages are per project (project_milestones); the first is paid at checkout. */
    private function milestone(): array
    {
        return [
            'code'          => 'milestone',
            'label'         => 'Milestone Plan',
            'down_payment'  => ['type' => 'setting'],   // stage 1, a share of the net — priced by MilestonePlanService
            'instalments'   => ['type' => 'none'],      // the dated stages live in payment_schedules
            'interest'      => ['type' => 'none'],
            'admin_fee'     => ['type' => 'none'],
            'discount_rule' => 'on_balance',
            'roi_multiplier' => 1.0,
            'overdue_window_days' => 30,
            'eligibility'   => ['min_qty' => 1, 'max_qty' => null],
        ];
    }

    /** Part Payment: bracketed initial, balance within 30 days. */
    private function part(): array
    {
        return [
            'code'          => 'part',
            'label'         => 'Part Payment',
            'down_payment'  => [
                'type'     => 'bracket',
                'by'       => 'qty',
                // [upper bound inclusive, amount]; null bound = "and above"
                'brackets' => [[3, 21000], [6, 31000], [null, 91000]],
            ],
            'instalments'   => [
                'type'  => 'explicit',
                // share = fraction OF THE BALANCE due by that offset, cumulative
                'items' => [['offset_days' => 30, 'share' => 1.0]],
            ],
            'interest'      => ['type' => 'none'],
            'admin_fee'     => ['type' => 'none'],
            'discount_rule' => 'on_balance',
            'roi_multiplier' => 1.0,
            'overdue_window_days' => 30,
            'eligibility'   => ['min_qty' => 1, 'max_qty' => null],
        ];
    }

    /** 90 Days Plan: fixed initial, then half the balance at day 45, rest at day 90. */
    private function ninetyDay(): array
    {
        return [
            'code'          => '90day',
            'label'         => '90 Days Plan',
            'down_payment'  => ['type' => 'fixed', 'amount' => 91000],
            'instalments'   => [
                'type'  => 'explicit',
                'items' => [
                    ['offset_days' => 45, 'share' => 0.5],
                    ['offset_days' => 90, 'share' => 1.0],
                ],
            ],
            'interest'      => ['type' => 'none'],
            'admin_fee'     => ['type' => 'none'],
            'discount_rule' => 'on_balance',
            'roi_multiplier' => 1.0,
            'overdue_window_days' => 90,
            // 10+, confirmed 2026-08-24. The comment in purchase.php said 4+ for
            // some time while the code enforced 10; the code was right.
            'eligibility'   => ['min_qty' => 10, 'max_qty' => null],
        ];
    }

    /** Company Instalments: bracketed down payment, 12 monthly, 12% flat, admin fee. */
    private function emi(): array
    {
        return [
            'code'          => 'emi',
            'label'         => 'Company Instalments',
            'down_payment'  => [
                'type'     => 'bracket',
                'by'       => 'qty',
                // Same bands as part. The middle band read 33,000 until
                // 2026-08-24, which was a typo (see purchase.php's live JS).
                'brackets' => [[3, 21000], [6, 31000], [null, 91000]],
            ],
            'instalments'   => [
                'type'              => 'series',
                'count'             => 12,
                'every'             => 'month',
                'first_offset_days' => 30,
            ],
            // "12% flat per annum", applied once because the tenure is exactly
            // one year. Stored as flat_annual so a future tenure change cannot
            // silently keep charging a single year's interest.
            'interest'      => ['type' => 'flat_annual', 'rate' => 0.12],
            'admin_fee'     => [
                'type'          => 'bracket_or_percent',
                'per_unit_upto' => ['qty' => 3, 'amount' => 3000],  // 3,000 x qty for 1-3
                'percent_above'  => 0.02,                           // else 2% of net investment
            ],
            'discount_rule' => 'on_balance',
            'roi_multiplier' => 0.6667,   // RoiCodeModel::DEFAULT_MULTIPLIERS['emi']
            'overdue_window_days' => 365,
            'eligibility'   => ['min_qty' => 1, 'max_qty' => null],
        ];
    }

    /**
     * Broker registration. Not a purchase plan -- a one-off fee -- but it shares
     * the `plan` column, so it needs terms or its rows snapshot as unknown.
     */
    private function broker(): array
    {
        return [
            'code'          => 'broker',
            'label'         => 'Broker Registration',
            'down_payment'  => ['type' => 'setting', 'key' => 'broker_registration_fee'],
            'instalments'   => ['type' => 'none'],
            'interest'      => ['type' => 'none'],
            'admin_fee'     => ['type' => 'none'],
            'discount_rule' => 'on_today',
            'roi_multiplier' => null,
            'overdue_window_days' => 30,
            'eligibility'   => ['min_qty' => 0, 'max_qty' => 0],
        ];
    }

    // ── reading terms back ───────────────────────────────────────────────────

    /**
     * The terms that govern one payment row.
     *
     * The frozen snapshot wins. Only when a row has none -- a pre-Phase-1 row
     * that the backfill has not reached -- does this fall back to deriving the
     * terms the way the code always has, so behaviour is unchanged either way.
     *
     * This is the method every consumer should call. Reading `plan` directly
     * and branching on the code is what made a plan edit reach backwards into
     * completed sales.
     *
     * @param array<string,mixed> $row a payments row (needs plan_terms, or plan/notes)
     * @return array<string,mixed>
     */
    public function forRow(array $row): array
    {
        $raw = $row['plan_terms'] ?? null;
        if (! empty($raw)) {
            $decoded = json_decode((string) $raw, true);
            if (is_array($decoded) && isset($decoded['code'])) {
                return $decoded;
            }
            // Unreadable snapshot: fall through rather than fail. Worth knowing
            // about, since it should not happen.
            log_message('error', 'Unreadable plan_terms on payment ' . ($row['id'] ?? '?'));
        }

        $code = strtolower(trim((string) ($row['plan'] ?? '')));
        if ($code === '' || $this->terms($code) === null) {
            $code = $this->inferFromText($row['notes'] ?? null, $row['payment_method'] ?? null)['code'];
        }

        return $this->terms($code) ?? $this->terms(self::DEFAULT_PLAN);
    }

    /**
     * Days from the first payment before the sale is overdue, per the terms
     * that row was sold under.
     */
    public function overdueWindowDaysFor(array $row): int
    {
        return (int) $this->term($row, 'overdue_window_days', 30);
    }

    /**
     * One field from a row's terms, with a two-step fallback.
     *
     * A snapshot written by an older TERMS_VERSION can be missing a field added
     * since. Falling straight to a literal default would be wrong in a way that
     * looks right: a 90-day sale would silently become a 30-day one. So a
     * missing field is resolved from the CANONICAL terms for the snapshot's own
     * plan code, and only a genuinely unknown plan reaches $default.
     *
     * @param  array<string,mixed> $row
     * @return mixed
     */
    public function term(array $row, string $key, $default = null)
    {
        $terms = $this->forRow($row);

        if (array_key_exists($key, $terms)) {
            return $terms[$key];
        }

        $canonical = $this->terms((string) ($terms['code'] ?? ''));
        if ($canonical !== null && array_key_exists($key, $canonical)) {
            return $canonical[$key];
        }

        return $default;
    }

    // ── snapshot construction ────────────────────────────────────────────────

    /**
     * The value to store in `payments.plan_terms`.
     *
     * @param string $code    plan code, possibly empty
     * @param string $source  how the code was determined:
     *                        'column' | 'post' | 'notes' | 'default' | 'unknown'
     * @param bool   $backfilled true when reconstructed after the fact, so a
     *                        snapshot is never mistaken for a contemporaneous record
     */
    public function snapshot(string $code, string $source = 'post', bool $backfilled = false): array
    {
        $resolved = strtolower(trim($code));
        $terms    = $this->terms($resolved);

        if ($terms === null) {
            // Unknown code: freeze what the system currently BELIEVES about the
            // row rather than inventing terms, and say so plainly.
            $resolved = self::DEFAULT_PLAN;
            $terms    = $this->terms($resolved);
            $source   = 'default';
        }

        return $terms + [
            'terms_version' => self::TERMS_VERSION,
            'source'        => $source,
            'backfilled'    => $backfilled,
            'captured_at'   => date('c'),
        ];
    }

    /** JSON ready for the column. */
    public function snapshotJson(string $code, string $source = 'post', bool $backfilled = false): string
    {
        return json_encode(
            $this->snapshot($code, $source, $backfilled),
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
        );
    }

    /**
     * Best-effort plan code for a row that has none, from its notes or payment
     * method -- the same free-text matching PaymentController does today, kept
     * identical on purpose so the backfill agrees with live behaviour.
     *
     * @return array{code: string, source: string}
     */
    public function inferFromText(?string $notes, ?string $paymentMethod = null): array
    {
        $hay = strtolower(trim((string) $notes . ' ' . (string) $paymentMethod));

        // Patterns kept in step with PaymentModel::detectPlan(), which is what
        // live code uses. If the two disagree, a backfilled snapshot says one
        // thing while the running system believes another.
        if ($hay !== '') {
            if (str_contains($hay, 'part payment') || str_contains($hay, 'part pay')) {
                return ['code' => 'part', 'source' => 'notes'];
            }
            if (str_contains($hay, '90 days plan') || str_contains($hay, '90-day')
                || str_contains($hay, '90 day')) {
                return ['code' => '90day', 'source' => 'notes'];
            }
            if (str_contains($hay, 'company emi') || str_contains($hay, 'company instl')
                || str_contains($hay, 'instalment')) {
                return ['code' => 'emi', 'source' => 'notes'];
            }
            if (str_contains($hay, 'broker')) {
                return ['code' => 'broker', 'source' => 'notes'];
            }
        }

        return ['code' => self::DEFAULT_PLAN, 'source' => 'default'];
    }
}
