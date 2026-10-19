<?php // app/Commands/PlansTestEngineJs.php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Services\PlanTermsService;
use App\Services\PlanScheduleEngine;

/**
 * Proves the JavaScript engine agrees with the PHP one, to the paisa.
 *
 * PHASE 3b of PAYMENT_PLANS_DESIGN.md.
 *
 * The purchase page reprices on every keystroke, so the quote is computed in
 * the browser rather than fetched. That means two implementations of the same
 * arithmetic, and two implementations drift. This runs both over a spread of
 * plans and purchases and compares every figure, including each instalment's
 * amount and due date.
 *
 * The PHP engine is the reference. Where they disagree, the JavaScript is
 * wrong -- the server is what actually validates a payment.
 *
 * Needs node on PATH. Skips with a notice rather than failing where there is
 * none, so it does not break a machine that cannot run it.
 *
 *   php spark plans:test-engine-js
 */
class PlansTestEngineJs extends BaseCommand
{
    protected $group       = 'Plans';
    protected $name        = 'plans:test-engine-js';
    protected $description = 'Assert the browser engine matches the PHP engine on every figure.';

    public function run(array $params)
    {
        $node = trim((string) @shell_exec('command -v node 2>/dev/null'));
        if ($node === '') {
            CLI::write('node is not on PATH — skipping. The browser engine is unverified on this machine.', 'yellow');

            return;
        }

        $partial = APPPATH . 'Views/partials/plan_engine_js.php';
        if (! is_file($partial)) {
            CLI::error('Cannot find ' . $partial);

            return;
        }

        // Strip the <script> wrapper so node can run the file.
        $js = (string) file_get_contents($partial);
        $js = preg_replace('#</?script[^>]*>#i', '', $js);
        $js = "var window = {};\n" . $js . "\nvar PlanEngine = window.PlanEngine;\n";

        $plans = new PlanTermsService();
        $php   = new PlanScheduleEngine();

        // A spread wide enough to reach every branch: each plan, quantities
        // across every bracket boundary, with and without each discount, and a
        // member-named amount for 'full'.
        $cases = [];
        foreach (['full', 'part', '90day', 'emi'] as $code) {
            foreach ([1, 3, 4, 6, 7, 10] as $qty) {
                foreach ([[0, 0], [10000, 0], [0, 5000], [10000, 5000]] as [$roi, $coupon]) {
                    $cases[] = [
                        'code' => $code,
                        'ctx'  => [
                            'gross'           => 110000 * $qty,
                            'qty'             => $qty,
                            'roi_discount'    => $roi,
                            'coupon_discount' => $coupon,
                            'start_date'      => '2026-03-15',
                        ],
                    ];
                }
            }
        }
        foreach ([50000, 91000, 200000, 900000] as $typed) {
            $cases[] = [
                'code' => 'full',
                'ctx'  => ['gross' => 550000, 'qty' => 5, 'member_amount' => $typed, 'start_date' => '2026-03-15'],
            ];
        }

        // Feed both engines the same terms and inputs.
        $payload = [];
        foreach ($cases as $i => $case) {
            $payload[] = ['terms' => $plans->terms($case['code']), 'ctx' => $case['ctx']];
        }

        $tmp = sys_get_temp_dir() . '/plan_engine_check_' . getmypid();
        file_put_contents($tmp . '.js', $js . "\n"
            . 'const cases = ' . json_encode($payload, JSON_UNESCAPED_SLASHES) . ";\n"
            . "console.log(JSON.stringify(cases.map(c => PlanEngine.quote(c.terms, c.ctx))));\n");

        $out = (string) @shell_exec('node ' . escapeshellarg($tmp . '.js') . ' 2>&1');
        @unlink($tmp . '.js');

        $jsResults = json_decode($out, true);
        if (! is_array($jsResults)) {
            CLI::error('The browser engine did not run:');
            CLI::write('  ' . trim($out), 'red');

            return;
        }

        $checked = 0;
        $bad     = [];

        // ── The payload must carry every term the engine reads ───────────────
        // The page feeds PlanEngine from window.PLAN_RULES, not from the raw
        // terms, so a field the engine reads but the payload omits silently
        // takes the engine's default. discount_rule was missing exactly this
        // way: absent, the browser would have defaulted 'full' to 'on_balance'
        // and deducted the credit note twice.
        preg_match_all('/terms\.([a-z_]+)/', $js, $m);
        $needed = array_values(array_unique($m[1]));

        $svc  = new \App\Services\PlanCatalogueService();
        $fall = $svc->rulesForProject(0);                 // the fallback branch
        $sent = array_keys($fall['plans']['full'] ?? []);

        foreach ($needed as $field) {
            $checked++;
            if ($field !== 'code' && ! in_array($field, $sent, true)) {
                $bad[] = sprintf('PLAN_RULES omits "%s", which the engine reads', $field);
            }
        }

        // rulesForProject() has two branches -- catalogue rows and the
        // transcription fallback -- and they are built separately, so they can
        // drift apart. Checking only one is how the first version of this guard
        // missed a field removed from the other. Assert the shapes match.
        $db = \Config\Database::connect();
        if ($db->tableExists('payment_plans')) {
            $seeded = $db->table('payment_plans')->select('project_id')
                ->where('superseded_by', null)->get()->getRowArray();

            if ($seeded) {
                $cat = $svc->rulesForProject((int) $seeded['project_id']);
                if (($cat['source'] ?? '') === 'catalogue' && isset($cat['plans']['full'])) {
                    $catKeys = array_keys($cat['plans']['full']);
                    sort($catKeys);
                    $fallKeys = $sent;
                    sort($fallKeys);

                    $checked++;
                    if ($catKeys !== $fallKeys) {
                        $bad[] = sprintf(
                            'the catalogue and fallback payloads differ: catalogue-only [%s], fallback-only [%s]',
                            implode(', ', array_diff($catKeys, $fallKeys)) ?: '-',
                            implode(', ', array_diff($fallKeys, $catKeys)) ?: '-'
                        );
                    }
                }
            }
        }

        foreach ($cases as $i => $case) {
            $a = $php->quote($plans->terms($case['code']), $case['ctx']);
            $b = $jsResults[$i] ?? null;

            if ($b === null) {
                $bad[] = sprintf('%s qty=%d: the browser engine returned nothing',
                    $case['code'], $case['ctx']['qty']);
                continue;
            }

            $label = sprintf('%s qty=%d roi=%s cn=%s%s',
                $case['code'], $case['ctx']['qty'],
                $case['ctx']['roi_discount'] ?? 0, $case['ctx']['coupon_discount'] ?? 0,
                isset($case['ctx']['member_amount']) ? ' typed=' . $case['ctx']['member_amount'] : '');

            foreach (['payable_today', 'balance', 'interest', 'admin_fee',
                      'total_balance', 'tds_amount', 'net_investment', 'down_payment'] as $field) {
                $checked++;
                if (abs((float) $a[$field] - (float) $b[$field]) > 0.005) {
                    $bad[] = sprintf('%s → %s: php %s, js %s', $label, $field, $a[$field], $b[$field]);
                }
            }

            $checked++;
            if (count($a['instalments']) !== count($b['instalments'])) {
                $bad[] = sprintf('%s → instalment count: php %d, js %d',
                    $label, count($a['instalments']), count($b['instalments']));
                continue;
            }

            foreach ($a['instalments'] as $n => $inst) {
                $checked += 2;
                if (abs((float) $inst['amount'] - (float) $b['instalments'][$n]['amount']) > 0.005) {
                    $bad[] = sprintf('%s → instalment %d amount: php %s, js %s',
                        $label, $n + 1, $inst['amount'], $b['instalments'][$n]['amount']);
                }
                if ($inst['due_date'] !== $b['instalments'][$n]['due_date']) {
                    $bad[] = sprintf('%s → instalment %d date: php %s, js %s',
                        $label, $n + 1, $inst['due_date'], $b['instalments'][$n]['due_date']);
                }
            }
        }

        CLI::newLine();
        CLI::write(sprintf('%d case(s), %d comparison(s).', count($cases), $checked));

        if ($bad === []) {
            CLI::newLine();
            CLI::write('PASS — the browser engine matches the PHP engine everywhere.', 'green');

            return;
        }

        CLI::newLine();
        CLI::error(sprintf('FAIL — %d disagreement(s):', count($bad)));
        foreach (array_slice($bad, 0, 25) as $line) {
            CLI::write('  ' . $line, 'red');
        }
        if (count($bad) > 25) {
            CLI::write(sprintf('  … and %d more', count($bad) - 25), 'red');
        }
    }
}
