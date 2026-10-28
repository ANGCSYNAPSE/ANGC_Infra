<?php // app/Commands/PlansBackfillTerms.php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Services\PlanTermsService;

/**
 * Backfills `payments`.`plan_terms` for rows made before the snapshot existed.
 *
 * PHASE 1 of PAYMENT_PLANS_DESIGN.md.
 *
 * The plan for a historical row is resolved in this order:
 *
 *   1. `plan` column, when set          -> source 'column'
 *   2. another row of the SAME SALE      -> source 'sale'
 *      (a follow-on instalment inherits the plan of the purchase it belongs to)
 *   3. free text in `notes` / method     -> source 'notes'
 *   4. otherwise the default, 'part'     -> source 'default'
 *
 * Step 4 is not a guess dressed up as a fact. It is what the code already does
 * with a plan-less row (`$r['plan'] ?? 'part'` in DashboardController, and
 * PaymentController's fallback chain), so freezing it keeps behaviour identical.
 * Every snapshot records which of the four it used, and carries
 * "backfilled": true, so a reconstruction is never mistaken for a record made
 * at the time.
 *
 * Idempotent: rows that already carry a snapshot are skipped, so it is safe to
 * re-run after a partial pass or a later import.
 */
class PlansBackfillTerms extends BaseCommand
{
    protected $group       = 'Plans';
    protected $name        = 'plans:backfill-terms';
    protected $description = 'Freeze payment plan terms onto historical payments rows.';
    protected $usage       = 'plans:backfill-terms [--dry-run] [--refresh] [--sql=FILE]';
    protected $options     = [
        '--dry-run' => 'Report what would change; write nothing.',
        '--refresh' => 'Also rewrite BACKFILLED snapshots written by an older TERMS_VERSION.',
        '--sql'     => 'Write UPDATE statements to FILE instead of the database.',
    ];

    public function run(array $params)
    {
        $dry     = in_array('--dry-run', $params, true) || CLI::getOption('dry-run');
        $refresh = in_array('--refresh', $params, true) || CLI::getOption('refresh');
        // Hosts without shell access cannot run spark. Emitting the same
        // statements to a file lets the backfill be applied through phpMyAdmin,
        // with the inference still done here rather than duplicated in SQL.
        $sqlOut  = CLI::getOption('sql');
        $db      = \Config\Database::connect();
        $sqlLines = [];

        if (! $db->fieldExists('plan_terms', 'payments')) {
            CLI::error('payments.plan_terms is missing — run migration_production_CURRENT.sql first.');

            return;
        }

        $plans = new PlanTermsService();

        $q = $db->table('payments')
            ->select('id, sale_id, id_user, plan, notes, payment_method, plan_terms')
            ->orderBy('id', 'ASC');

        if (! $refresh) {
            $q->groupStart()->where('plan_terms IS NULL')->orWhere('plan_terms', '')->groupEnd();
        }

        $rows = $q->get()->getResultArray();

        if ($refresh) {
            // Only ever rewrite snapshots THIS command wrote. A snapshot taken
            // at purchase time is the contract the member agreed to; refreshing
            // it would defeat the entire point of freezing it.
            $rows = array_values(array_filter($rows, static function (array $r): bool {
                if (empty($r['plan_terms'])) {
                    return true;
                }
                $t = json_decode((string) $r['plan_terms'], true);
                return is_array($t)
                    && ($t['backfilled'] ?? false) === true
                    && (int) ($t['terms_version'] ?? 0) < PlanTermsService::TERMS_VERSION;
            }));
        }

        if ($rows === []) {
            CLI::write($refresh
                ? 'Nothing to do: no backfilled snapshot is out of date.'
                : 'Nothing to do: every row already carries a snapshot.', 'green');

            return;
        }

        CLI::write(sprintf('%d row(s) without a snapshot.%s', count($rows), $dry ? '  [DRY RUN]' : ''), 'yellow');

        // Plan per (sale_id, id_user), for step 2. Built once rather than
        // queried per row.
        $bySale = [];
        foreach ($db->table('payments')
                    ->select('sale_id, id_user, plan')
                    ->where('plan IS NOT NULL')->where('plan !=', '')
                    ->get()->getResultArray() as $r) {
            $bySale[$r['sale_id'] . '|' . $r['id_user']] ??= $r['plan'];
        }

        $counts  = ['column' => 0, 'sale' => 0, 'notes' => 0, 'default' => 0];
        $written = 0;

        foreach ($rows as $row) {
            [$code, $source] = $this->resolve($row, $bySale, $plans);
            $counts[$source] = ($counts[$source] ?? 0) + 1;

            $json = $plans->snapshotJson($code, $source, true);

            if ($dry) {
                continue;
            }

            if ($sqlOut) {
                // Guarded so re-running the file is harmless, and so it cannot
                // overwrite a genuine snapshot taken at purchase time.
                // Doubling the single quote is the portable escape. The
                // driver's escape() also backslashes double quotes, which a
                // server running NO_BACKSLASH_ESCAPES would store literally and
                // corrupt the JSON. The payload has no single quotes of its own.
                $sqlLines[] = sprintf(
                    "UPDATE `payments` SET `plan_terms` = '%s' WHERE `id` = %d AND (`plan_terms` IS NULL OR `plan_terms` = '');",
                    str_replace("'", "''", $json),
                    (int) $row['id']
                );
                $written++;
                continue;
            }

            $db->table('payments')
               ->where('id', (int) $row['id'])
               ->update(['plan_terms' => $json]);
            $written++;
        }

        CLI::newLine();
        CLI::write('Resolved by:', 'white');
        foreach ($counts as $source => $n) {
            if ($n > 0) {
                CLI::write(sprintf('  %-8s %d', $source, $n));
            }
        }

        if ($counts['default'] > 0) {
            CLI::newLine();
            CLI::write(sprintf(
                '%d row(s) had no plan recoverable from the column, the sale, or the notes.',
                $counts['default']
            ), 'yellow');
            CLI::write('They are snapshotted as \'part\' — what the code already assumes for them —', 'yellow');
            CLI::write('and marked "source":"default" so the assumption stays visible.', 'yellow');
        }

        if ($sqlOut && ! $dry) {
            $header = "-- Payment plan terms backfill — PHASE 1 of PAYMENT_PLANS_DESIGN.md.\n"
                . '-- Generated ' . date('Y-m-d H:i') . ' from ' . $db->getDatabase() . ".\n"
                . '-- ' . count($sqlLines) . " row(s).\n"
                . "--\n"
                . "-- Each statement is guarded on plan_terms being empty, so re-running is\n"
                . "-- harmless and a snapshot taken at purchase time is never overwritten.\n"
                . "-- Run AFTER migration_production_CURRENT.sql has added the column.\n\n";

            // Relative paths resolve against ROOTPATH, not spark's working
            // directory, so `--sql app/Database/x.sql` lands where it reads.
            $target = (str_starts_with($sqlOut, DIRECTORY_SEPARATOR) || preg_match('#^[A-Za-z]:#', $sqlOut))
                ? $sqlOut
                : rtrim(ROOTPATH, '/\\') . DIRECTORY_SEPARATOR . ltrim($sqlOut, '/\\');

            $dir = dirname($target);
            if (! is_dir($dir)) {
                mkdir($dir, 0775, true);
            }

            file_put_contents($target, $header . implode("\n", $sqlLines) . "\n");
            $sqlOut = $target;
            CLI::newLine();
            CLI::write('Wrote ' . $written . ' statement(s) to ' . $sqlOut, 'green');
            CLI::write('Nothing was written to the database.', 'yellow');

            return;
        }

        CLI::newLine();
        CLI::write($dry ? 'Dry run — nothing written.' : sprintf('Wrote %d snapshot(s).', $written), 'green');
    }

    /**
     * @return array{0: string, 1: string} [plan code, source]
     */
    private function resolve(array $row, array $bySale, PlanTermsService $plans): array
    {
        $own = strtolower(trim((string) ($row['plan'] ?? '')));
        if ($own !== '' && $plans->terms($own) !== null) {
            return [$own, 'column'];
        }

        $key = $row['sale_id'] . '|' . $row['id_user'];
        if (! empty($bySale[$key])) {
            return [strtolower(trim($bySale[$key])), 'sale'];
        }

        $guess = $plans->inferFromText($row['notes'] ?? null, $row['payment_method'] ?? null);

        return [$guess['code'], $guess['source']];
    }
}
