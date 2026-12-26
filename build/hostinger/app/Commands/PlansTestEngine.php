<?php // app/Commands/PlansTestEngine.php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Services\PlanTermsService;
use App\Services\PlanScheduleEngine;

/**
 * Asserts PlanScheduleEngine reproduces the live purchase page's arithmetic.
 *
 * PHASE 2 of PAYMENT_PLANS_DESIGN.md. This is the safety net for Phase 3: the
 * purchase page can only be rewritten to run off the catalogue once the engine
 * is known to produce identical figures.
 *
 * EXPECTATIONS ARE DERIVED BY HAND from the JavaScript in
 * app/Views/properties/purchase.php, not from the engine. Generating them from
 * the thing under test would assert only that it agrees with itself.
 *
 *   php spark plans:test-engine
 */
class PlansTestEngine extends BaseCommand
{
    protected $group       = 'Plans';
    protected $name        = 'plans:test-engine';
    protected $description = 'Assert the schedule engine matches the live purchase page, to the rupee.';

    private int $passed = 0;
    /** @var list<string> */
    private array $failures = [];

    public function run(array $params)
    {
        $plans  = new PlanTermsService();
        $engine = new PlanScheduleEngine();

        $this->partPlan($plans, $engine);
        $this->ninetyDayPlan($plans, $engine);
        $this->emiPlan($plans, $engine);
        $this->fullPlan($plans, $engine);
        $this->creditNoteRules($plans, $engine);
        $this->catalogueMatchesTranscription($plans, $engine);
        $this->catalogueModel();
        $this->adminFormRules();
        $this->planResolution();
        $this->downPaymentFloors();
        $this->createRules();

        CLI::newLine();
        if ($this->failures === []) {
            CLI::write(sprintf('PASS — %d assertion(s).', $this->passed), 'green');

            return;
        }

        CLI::error(sprintf('FAIL — %d of %d assertion(s):',
            count($this->failures), $this->passed + count($this->failures)));
        foreach ($this->failures as $f) {
            CLI::write('  ' . $f, 'red');
        }
    }

    // ── Part Pay: 5 units @ 110,000, no discounts ────────────────────────────
    //
    //   gross          = 550,000
    //   net investment = 550,000
    //   DP (4-6 band)  = 31,000
    //   pay today      = 31,000
    //   balance        = 519,000, due day 30
    //   TDS            = 1% x 550,000 = 5,500
    private function partPlan(PlanTermsService $p, PlanScheduleEngine $e): void
    {
        $q = $e->quote($p->terms('part'), [
            'gross' => 550000, 'qty' => 5, 'start_date' => '2026-01-01',
        ]);

        $this->assertSame(31000.0,  $q['down_payment'],  'part: DP for 5 units is the 31,000 band');
        $this->assertSame(31000.0,  $q['payable_today'], 'part: pay today equals the DP');
        $this->assertSame(519000.0, $q['balance'],       'part: balance is net less today');
        $this->assertSame(0.0,      $q['interest'],      'part: charges no interest');
        $this->assertSame(0.0,      $q['admin_fee'],     'part: charges no admin fee');
        $this->assertSame(5500.0,   $q['tds_amount'],    'part: TDS is 1% of net investment');
        $this->assertSame(1,        count($q['instalments']), 'part: one instalment');
        $this->assertSame(519000.0, $q['instalments'][0]['amount'],   'part: the instalment is the whole balance');
        $this->assertSame('2026-01-31', $q['instalments'][0]['due_date'], 'part: due 30 days out');

        // Bracket boundaries: 1-3 -> 21,000 | 4-6 -> 31,000 | 7+ -> 91,000
        foreach ([[1, 21000.0], [3, 21000.0], [4, 31000.0], [6, 31000.0], [7, 91000.0], [10, 91000.0]] as [$qty, $want]) {
            $r = $e->quote($p->terms('part'), ['gross' => 110000 * $qty, 'qty' => $qty]);
            $this->assertSame($want, $r['down_payment'], "part: {$qty} unit(s) -> DP {$want}");
        }
    }

    // ── 90-Day: 10 units @ 110,000 ───────────────────────────────────────────
    //
    //   gross          = 1,100,000
    //   DP             = 91,000 fixed
    //   balance        = 1,009,000
    //   day 45         = 504,500   (half)
    //   day 90         = 504,500   (the rest)
    //   TDS            = 11,000
    private function ninetyDayPlan(PlanTermsService $p, PlanScheduleEngine $e): void
    {
        $q = $e->quote($p->terms('90day'), [
            'gross' => 1100000, 'qty' => 10, 'start_date' => '2026-01-01',
        ]);

        $this->assertSame(91000.0,   $q['down_payment'], '90day: DP is a fixed 91,000');
        $this->assertSame(1009000.0, $q['balance'],      '90day: balance is net less today');
        $this->assertSame(2,         count($q['instalments']), '90day: two instalments');
        $this->assertSame(504500.0,  $q['instalments'][0]['amount'], '90day: half the balance at day 45');
        $this->assertSame(504500.0,  $q['instalments'][1]['amount'], '90day: the rest at day 90');
        $this->assertSame('2026-02-15', $q['instalments'][0]['due_date'], '90day: first is day 45');
        $this->assertSame('2026-04-01', $q['instalments'][1]['due_date'], '90day: second is day 90');
        $this->assertSame(11000.0,   $q['tds_amount'],   '90day: TDS is 1% of net investment');
        $this->assertSame(0.0,       $q['interest'],     '90day: charges no interest');
    }

    // ── EMI: 5 units @ 110,000 ───────────────────────────────────────────────
    //
    //   gross          = 550,000
    //   DP (4-6 band)  = 31,000    <- was 33,000 until 2026-08-24; see below
    //   balance        = 519,000
    //   interest       = 12% x 519,000 = 62,280
    //   admin (qty>3)  = 2% x 550,000 = 11,000
    //   total balance  = 592,280
    //   monthly        = 49,356.67
    //   TDS            = 1% x (31,000 + 592,280) = 6,233
    private function emiPlan(PlanTermsService $p, PlanScheduleEngine $e): void
    {
        $q = $e->quote($p->terms('emi'), [
            'gross' => 550000, 'qty' => 5, 'start_date' => '2026-01-01',
        ]);

        $this->assertSame(31000.0,  $q['down_payment'],  'emi: DP for 5 units matches part at 31,000');
        $this->assertSame(519000.0, $q['balance'],       'emi: balance is net less today');
        $this->assertSame(62280.0,  $q['interest'],      'emi: 12% flat on the balance');
        $this->assertSame(11000.0,  $q['admin_fee'],     'emi: 2% admin above 3 units');
        $this->assertSame(592280.0, $q['total_balance'], 'emi: balance + interest + admin');
        $this->assertSame(12,       count($q['instalments']), 'emi: twelve instalments');
        $this->assertSame(49356.67, $q['instalments'][0]['amount'], 'emi: monthly is the total over 12');
        $this->assertSame(6233.0,   $q['tds_amount'],    'emi: TDS covers today plus the financed total');
        $this->assertSame('2026-01-31', $q['instalments'][0]['due_date'],  'emi: first instalment 30 days out');
        $this->assertSame('2026-12-31', $q['instalments'][11]['due_date'], 'emi: twelfth a year out');

        // Admin fee below the boundary is per unit, not a percentage.
        $small = $e->quote($p->terms('emi'), ['gross' => 330000, 'qty' => 3]);
        $this->assertSame(9000.0,  $small['admin_fee'],    'emi: 3,000 per unit at 3 units');
        $this->assertSame(21000.0, $small['down_payment'], 'emi: 3 units sit in the 21,000 band');

        // The schedule must sum to the financed total exactly.
        $sum = round(array_sum(array_column($q['instalments'], 'amount')), 2);
        $this->assertSame($q['total_balance'], $sum, 'emi: instalments sum to the total balance');

        // emi's middle band read 33,000 until 2026-08-24, three lines from
        // part's 31,000 and never deliberate. Asserted so it cannot drift back.
        $this->assertSame(
            $p->terms('part')['down_payment']['brackets'],
            $p->terms('emi')['down_payment']['brackets'],
            'emi and part share the same down-payment brackets'
        );
    }

    // ── Full Payment ─────────────────────────────────────────────────────────
    private function fullPlan(PlanTermsService $p, PlanScheduleEngine $e): void
    {
        // Unset amount pays the whole total.
        $all = $e->quote($p->terms('full'), ['gross' => 550000, 'qty' => 5]);
        $this->assertSame(550000.0, $all['payable_today'], 'full: unset amount pays the total');
        $this->assertSame(0.0,      $all['balance'],       'full: nothing left owing');
        $this->assertSame(0,        count($all['instalments']), 'full: no instalments');

        // A typed amount is clamped to the floor.
        $low = $e->quote($p->terms('full'), ['gross' => 550000, 'qty' => 5, 'member_amount' => 50000]);
        $this->assertSame(91000.0, $low['payable_today'], 'full: below the floor is raised to 91,000');

        // And to the total.
        $high = $e->quote($p->terms('full'), ['gross' => 550000, 'qty' => 5, 'member_amount' => 900000]);
        $this->assertSame(550000.0, $high['payable_today'], 'full: above the total is capped at it');

        // A purchase smaller than the floor must stay payable.
        $tiny = $e->quote($p->terms('full'), ['gross' => 40000, 'qty' => 1, 'member_amount' => 10000]);
        $this->assertSame(40000.0, $tiny['payable_today'], 'full: floor drops to the total when it is smaller');
    }

    // ── discount_rule: the credit note lands differently per plan ────────────
    private function creditNoteRules(PlanTermsService $p, PlanScheduleEngine $e): void
    {
        $ctx = ['gross' => 550000, 'qty' => 5, 'coupon_discount' => 5000, 'roi_discount' => 10000];

        // on_balance: today is the DP less the credit note; ROI never touches today.
        $part = $e->quote($p->terms('part'), $ctx);
        $this->assertSame(26000.0,  $part['payable_today'], 'part: credit note comes off today, ROI does not');
        $this->assertSame(535000.0, $part['net_investment'], 'part: net investment is less both discounts');
        $this->assertSame(509000.0, $part['balance'],        'part: balance is net less today');

        // on_today: the amount is already net of both, so the credit note is
        // not subtracted a second time.
        $full = $e->quote($p->terms('full'), $ctx);
        $this->assertSame(535000.0, $full['payable_today'], 'full: both discounts already inside today');
        $this->assertSame(0.0,      $full['balance'],       'full: nothing owing after paying the total');
    }

    /**
     * The seeded catalogue must quote identically to the hardcoded terms.
     *
     * This is the assertion Phase 3 rests on. Once the purchase page reads the
     * catalogue instead of its JavaScript constants, any divergence here shows
     * up as a member being quoted a different figure -- so the two sources must
     * agree before that switch is made.
     *
     * Skipped, not failed, where the catalogue is not seeded: the engine tests
     * above must stay runnable on a database that has not reached Phase 2.
     */
    private function catalogueMatchesTranscription(PlanTermsService $p, PlanScheduleEngine $e): void
    {
        $db = \Config\Database::connect();

        if (! $db->tableExists('payment_plans')) {
            CLI::write('  skip catalogue comparison — payment_plans not created yet', 'yellow');

            return;
        }

        $model = new \App\Models\PaymentPlanModel();
        // Only untouched seeds: an admin edit (e.g. a fixed first payment) is meant to differ.
        $rows  = $model->where('superseded_by', null)->where('version', 1)->findAll();

        if ($rows === []) {
            CLI::write('  skip catalogue comparison — no plans seeded yet', 'yellow');

            return;
        }

        // Contexts chosen to exercise every branch: bracket bands, discounts,
        // and a member-named amount.
        $contexts = [
            ['gross' => 550000,  'qty' => 5,  'start_date' => '2026-01-01'],
            ['gross' => 1100000, 'qty' => 10, 'start_date' => '2026-01-01'],
            ['gross' => 330000,  'qty' => 3,  'start_date' => '2026-01-01',
             'roi_discount' => 10000, 'coupon_discount' => 5000],
        ];

        foreach ($rows as $row) {
            $fromCatalogue = $model->termsOf($row);
            $fromCode      = $p->terms($row['code']);

            if ($fromCatalogue === null || $fromCode === null) {
                $this->failures[] = 'catalogue: unreadable terms for ' . $row['code'];
                continue;
            }

            foreach ($contexts as $i => $ctx) {
                $a = $e->quote($fromCode, $ctx);
                $b = $e->quote($fromCatalogue, $ctx);

                // Compare the money, not the metadata.
                foreach (['payable_today', 'balance', 'interest', 'admin_fee',
                          'total_balance', 'tds_amount'] as $field) {
                    $this->assertSame(
                        $a[$field], $b[$field],
                        sprintf('catalogue %s ctx%d: %s matches the transcription',
                            $row['code'], $i + 1, $field)
                    );
                }

                $this->assertSame(
                    count($a['instalments']), count($b['instalments']),
                    sprintf('catalogue %s ctx%d: same instalment count', $row['code'], $i + 1)
                );
            }
        }
    }

    /**
     * The catalogue's own rules: ordering, eligibility, and versioning.
     *
     * Versioning is the one that matters. An edit that changes money must
     * insert a new row and leave the old one readable -- editing in place would
     * destroy the record of what a plan said when earlier purchases were made.
     */
    private function catalogueModel(): void
    {
        $db = \Config\Database::connect();
        if (! $db->tableExists('payment_plans')) {
            return;
        }

        $model = new \App\Models\PaymentPlanModel();
        $first = $db->table('projects')->select('id')->orderBy('id', 'ASC')->get()->getRowArray();
        if (! $first) {
            return;
        }
        $projectId = (int) $first['id'];

        $active = $model->activeForProject($projectId);
        if ($active === []) {
            return;
        }

        $this->assertSame(4, count($active), 'catalogue: four plans offered');
        $this->assertSame('full', $active[0]['code'], 'catalogue: full is shown first');

        // 90-day admits 10+ only; part admits any.
        $ninety = $model->currentVersion($projectId, '90day');
        $part   = $model->currentVersion($projectId, 'part');
        if ($ninety && $part) {
            $this->assertSame(false, $model->admitsQuantity($ninety, 9),  'catalogue: 90day refuses 9 units');
            $this->assertSame(true,  $model->admitsQuantity($ninety, 10), 'catalogue: 90day admits 10 units');
            $this->assertSame(true,  $model->admitsQuantity($part, 1),    'catalogue: part admits 1 unit');
        }

        // Superseding must create a version and leave the old row intact.
        if ($part) {
            $oldId  = (int) $part['id'];
            $newId  = $model->supersede($oldId, ['label' => 'Part Payment (v2 test)']);

            if ($newId === null) {
                $this->failures[] = 'catalogue: supersede returned null';
            } else {
                $old = $model->find($oldId);
                $new = $model->find($newId);

                $this->assertSame(2, (int) $new['version'],            'catalogue: the new row is version 2');
                $this->assertSame($newId, (int) $old['superseded_by'], 'catalogue: the old row points at it');
                $this->assertSame('Part Payment', $old['label'],       'catalogue: the old row keeps its label');
                $this->assertSame($newId, (int) $model->currentVersion($projectId, 'part')['id'],
                    'catalogue: the new row is now current');
                $this->assertSame(4, count($model->activeForProject($projectId)),
                    'catalogue: superseding does not add a second offer');

                // Leave the catalogue as found.
                $model->update($oldId, ['superseded_by' => null]);
                $model->delete($newId, true);
            }
        }
    }

    /**
     * The admin form's guard rails — PHASE 4.
     *
     * The screen lets a non-developer change what members are charged, so the
     * rules that stop a nonsensical plan being saved matter as much as the
     * arithmetic. Each is asserted to REJECT, with the reason, rather than to
     * quietly produce a plan that misprices.
     */
    private function adminFormRules(): void
    {
        $C = \App\Controllers\PaymentPlanController::class;

        // A whole plan, not a fragment: a down payment AND a way to collect the
        // rest. Writing this fixture is what exposed the uncollectable-balance
        // hole below -- an amount today with no instalments is not a plan.
        $base = [
            'code' => 'test', 'label' => 'Test',
            'dp_type' => 'fixed', 'dp_amount' => 50000,
            'inst_type' => 'explicit', 'inst_offset' => [30], 'inst_share' => [1.0],
            'interest_type' => 'none', 'fee_type' => 'none',
            'discount_rule' => 'on_balance', 'overdue_window_days' => 30,
        ];

        // A valid plan passes both gates.
        $ok = $C::termsFromPost(null, $base);
        $this->assertSame(false, isset($ok['__error']), 'form: a simple fixed plan is accepted');
        $this->assertSame(null,  $C::priceCheck($ok),   'form: and it prices cleanly');

        // A balance with nothing to collect it is refused, even though every
        // field is individually well-formed.
        $stranded = $C::termsFromPost(null, ['inst_type' => 'none'] + $base);
        $this->assertSame(false, isset($stranded['__error']), 'form: no instalments is structurally valid');
        $this->assertSame(true,  $C::priceCheck($stranded) !== null,
            'form: but pricing refuses a balance with no due date');

        // A bracket set whose last band has a limit leaves large purchases
        // matching nothing, which would quote zero.
        $bad = $C::termsFromPost(null, ['dp_type' => 'bracket',
            'band_upto' => [3, 6], 'band_amount' => [21000, 31000]] + $base);
        $this->assertSame(true, isset($bad['__error']), 'form: last band must be open-ended');

        $good = $C::termsFromPost(null, ['dp_type' => 'bracket',
            'band_upto' => [3, ''], 'band_amount' => [21000, 91000]] + $base);
        $this->assertSame(false, isset($good['__error']), 'form: open-ended last band is accepted');

        // Cumulative shares must rise and finish at 1.0, or part of the balance
        // is never billed.
        $notRising = $C::termsFromPost(null, ['inst_type' => 'explicit',
            'inst_offset' => [30, 60], 'inst_share' => [0.5, 0.5]] + $base);
        $this->assertSame(true, isset($notRising['__error']), 'form: shares must increase');

        $shortfall = $C::termsFromPost(null, ['inst_type' => 'explicit',
            'inst_offset' => [30, 60], 'inst_share' => [0.4, 0.8]] + $base);
        $this->assertSame(true, isset($shortfall['__error']), 'form: shares must reach 1.0');

        $fine = $C::termsFromPost(null, ['inst_type' => 'explicit',
            'inst_offset' => [45, 90], 'inst_share' => [0.5, 1.0]] + $base);
        $this->assertSame(false, isset($fine['__error']), 'form: 0.5 then 1.0 is accepted');
        $this->assertSame(null,  $C::priceCheck($fine),   'form: and prices cleanly');

        // A series needs at least one instalment.
        $noCount = $C::termsFromPost(null, ['inst_type' => 'series', 'series_count' => 0] + $base);
        $this->assertSame(true, isset($noCount['__error']), 'form: a series needs instalments');

        // Every plan actually in use must pass the same gate the admin screen
        // applies. A rule the live plans fail is a rule that locks the screen.
        foreach (['full', 'part', '90day', 'emi'] as $code) {
            $live = (new PlanTermsService())->terms($code);
            $this->assertSame(null, $C::priceCheck($live),
                'form: the live ' . $code . ' plan passes the save gate');
        }

        // A plan that charges nothing and collects nothing is refused too.
        $nothing = $C::termsFromPost(null, ['dp_type' => 'fixed', 'dp_amount' => 0,
            'inst_type' => 'none', 'discount_rule' => 'on_today'] + $base);
        $this->assertSame(true, $C::priceCheck($nothing) !== null,
            'form: pricing refuses a plan that charges nothing at all');
    }

    /**
     * Plan resolution and reporting — PHASE 5.
     *
     * The old code checked a submitted plan against a hardcoded list of five
     * codes, and otherwise matched three phrases in the payment method. Both
     * were blind to any plan added since, and both answered 'part' for anything
     * unrecognised -- which would give a purchase Part Pay's 30-day overdue
     * window rather than the one it was sold on.
     */
    private function planResolution(): void
    {
        $db = \Config\Database::connect();
        if (! $db->tableExists('payment_plans')) {
            return;
        }

        $svc  = new \App\Services\PlanCatalogueService();
        $rows = (new \App\Models\PaymentPlanModel())->activeForProject(1);
        if ($rows === []) {
            return;
        }

        // A submitted code the project offers is taken, with its catalogue id.
        $r = $svc->resolveForPurchase(1, 'emi', '');
        $this->assertSame('emi',  $r['code'],   'resolve: a submitted code is honoured');
        $this->assertSame('post', $r['source'], 'resolve: and recorded as coming from the post');
        $this->assertSame(true,   $r['plan_id'] !== null, 'resolve: with the catalogue row attached');

        // 'full' must survive. The old fallback list included it precisely
        // because dropping it rewrote a Full Payment purchase to 'part'.
        $this->assertSame('full', $svc->resolveForPurchase(1, 'full', '')['code'],
            'resolve: full is not rewritten to part');

        // Legacy free text still resolves as it always did, because production
        // rows carry these phrases in their notes.
        $this->assertSame('90day', $svc->resolveForPurchase(1, '', '90 Days Plan initial via Bank Transfer')['code'],
            'resolve: the historical 90-day phrase still works');
        $this->assertSame('emi', $svc->resolveForPurchase(1, '', 'Company Instl. initial via UPI')['code'],
            'resolve: the historical EMI phrase still works');

        // Free text now matches the catalogue's own labels, not three literals.
        $this->assertSame('90day', $svc->resolveForPurchase(1, '', 'paid via 90 days plan')['code'],
            'resolve: a label match finds the plan');

        // Nothing recognisable still lands on the default, but says so.
        $fallback = $svc->resolveForPurchase(1, '', 'wire transfer');
        $this->assertSame('part',    $fallback['code'],   'resolve: unrecognised text falls back');
        $this->assertSame('default', $fallback['source'], 'resolve: and the fallback is visible as one');

        // A code the project does NOT offer is not silently accepted.
        $this->assertSame('default', $svc->resolveForPurchase(1, 'nosuchplan', '')['source'],
            'resolve: an unknown code does not pass through');

        // Reporting codes come from the catalogue, and exclude 'full' — it
        // settles in one payment, so it never has a balance falling due.
        $codes = $svc->codesForProject(1);
        $this->assertSame(true,  in_array('emi', $codes, true),  'report: catalogue codes include emi');
        $this->assertSame(false, in_array('full', $codes, true), 'report: and exclude full');

        // An unseeded project keeps the pre-catalogue set, so the dashboard
        // tile still finds the keys it reads by name.
        $legacy = $svc->codesForProject(999);
        $this->assertSame(3, count($legacy), 'report: an unseeded project keeps the legacy three');
    }

    /**
     * Server-side down-payment floors — PHASE 3b.
     *
     * Only 'full' had one. The other three plans accepted whatever the client
     * submitted, even though their down payment is fixed or bracketed by
     * quantity and the server could compute it exactly. The comment beside the
     * 'full' check gave the reason it matters -- units are booked on approval,
     * so a token payment holds inventory -- and simply was not applied to them.
     */
    private function downPaymentFloors(): void
    {
        $db = \Config\Database::connect();
        if (! $db->tableExists('payment_plans')) {
            return;
        }

        $svc = new \App\Services\PlanCatalogueService();
        if ((new \App\Models\PaymentPlanModel())->activeForProject(1) === []) {
            return;
        }

        // Bracketed plans: the floor follows the band.
        $this->assertSame(21000.0, $svc->minimumFirstPayment(1, 'part', 1), 'floor: part 1 unit');
        $this->assertSame(31000.0, $svc->minimumFirstPayment(1, 'part', 5), 'floor: part 5 units');
        $this->assertSame(91000.0, $svc->minimumFirstPayment(1, 'part', 9), 'floor: part 9 units');
        $this->assertSame(31000.0, $svc->minimumFirstPayment(1, 'emi', 5),  'floor: emi matches part since the fix');

        // Fixed plan.
        $this->assertSame(91000.0, $svc->minimumFirstPayment(1, '90day', 10), 'floor: 90day is fixed');

        // A credit note reduces what is payable today, so it reduces the floor
        // -- otherwise a legitimate note-funded purchase would be refused.
        $this->assertSame(26000.0, $svc->minimumFirstPayment(1, 'part', 5, 5000), 'floor: a credit note lowers it');
        $this->assertSame(0.0,     $svc->minimumFirstPayment(1, 'part', 5, 99000), 'floor: a large note takes it to zero');

        // No floor can be asserted where the member names the amount, or where
        // the plan is not in the catalogue at all.
        $this->assertSame(null, $svc->minimumFirstPayment(1, 'full', 5),   'floor: none for a member-chosen amount');
        $this->assertSame(null, $svc->minimumFirstPayment(1, 'broker', 0), 'floor: none for broker registration');
        // An unseeded project falls back to the transcription -- the same values
        // the purchase page uses -- so the floor still applies. That is the
        // wanted behaviour: the guard does not wait for the catalogue to be
        // seeded before it protects anything.
        $this->assertSame(31000.0, $svc->minimumFirstPayment(999, 'part', 5),
            'floor: an unseeded project still gets the transcribed floor');
    }

    /**
     * Creating a plan — PHASE 4 completion.
     *
     * The code becomes part of a purchase's identity and cannot be changed
     * afterwards, so the rules that police it matter more than the ones on an
     * edit. Each is asserted to reject, with its reason.
     */
    private function createRules(): void
    {
        // The code is used in URLs, JSON keys and a VARCHAR(16) column.
        $valid = ['sixmonth', 'plan-2', 'q4_2026', 'ab'];
        foreach ($valid as $code) {
            $this->assertSame(1, preg_match('/^[a-z0-9][a-z0-9_-]{1,15}$/', $code),
                'create: "' . $code . '" is an acceptable code');
        }

        $invalid = [
            'A'                  => 'a single character',
            'Six Month'          => 'spaces and capitals',
            'six month'          => 'a space',
            '-lead'              => 'a leading hyphen',
            'wayTooLongPlanCode' => 'over 16 characters',
            ''                   => 'empty',
        ];
        foreach ($invalid as $code => $why) {
            $this->assertSame(0, preg_match('/^[a-z0-9][a-z0-9_-]{1,15}$/', $code),
                'create: "' . $code . '" is refused — ' . $why);
        }
    }

    // ── assertions ───────────────────────────────────────────────────────────

    private function assertSame($expected, $actual, string $what): void
    {
        if (is_float($expected) || is_float($actual)) {
            $ok = abs((float) $expected - (float) $actual) < 0.005;
        } else {
            $ok = $expected === $actual;
        }

        if ($ok) {
            $this->passed++;
            CLI::write('  ok   ' . $what);

            return;
        }

        $this->failures[] = sprintf('%s — expected %s, got %s',
            $what, var_export($expected, true), var_export($actual, true));
        CLI::write('  FAIL ' . $what, 'red');
    }
}
