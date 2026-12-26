<?php // app/Commands/PlansVerifyTerms.php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Services\PlanTermsService;
use App\Services\PenaltyService;
use App\Models\PaymentModel;

/**
 * Proves the snapshot changes nothing.
 *
 * PHASE 1 of PAYMENT_PLANS_DESIGN.md is a freeze, not a correction: after it,
 * every figure the system produces must be identical to before. This walks
 * every payments row and asserts that the overdue window derived from the
 * frozen snapshot equals the one the old hardcoded tables would have given.
 *
 * Any mismatch is a bug in the snapshot, not a finding about the data -- the
 * terms were transcribed from those same tables.
 *
 *   php spark plans:verify-terms
 */
class PlansVerifyTerms extends BaseCommand
{
    protected $group       = 'Plans';
    protected $name        = 'plans:verify-terms';
    protected $description = 'Assert frozen plan terms reproduce the old hardcoded behaviour exactly.';

    /** The tables as they stood before the snapshot, duplicated here on purpose. */
    private const OLD_WINDOW = ['full' => 7, 'part' => 30, '90day' => 90, 'emi' => 365];
    private const OLD_DEFAULT = 30;

    public function run(array $params)
    {
        $db      = \Config\Database::connect();
        $plans   = new PlanTermsService();
        $payment = new PaymentModel();

        $rows = $db->table('payments')
            ->select('id, plan, plan_terms, notes, payment_method')
            ->orderBy('id', 'ASC')->get()->getResultArray();

        if ($rows === []) {
            CLI::write('No payments to check.', 'yellow');

            return;
        }

        $checked = 0;
        $missing = 0;
        $bad     = [];

        foreach ($rows as $row) {
            if (empty($row['plan_terms'])) {
                $missing++;
                continue;
            }

            // What the old code would have said, via the same detectPlan() the
            // live path used to reach the ternary.
            $oldPlan   = $payment->detectPlan($row);
            $oldWindow = self::OLD_WINDOW[$oldPlan] ?? self::OLD_DEFAULT;

            $newWindow = $plans->overdueWindowDaysFor($row);

            $checked++;
            if ($oldWindow !== $newWindow) {
                $bad[] = sprintf(
                    'payment %s: plan=%s old=%d new=%d snapshot_code=%s source=%s',
                    $row['id'],
                    $oldPlan,
                    $oldWindow,
                    $newWindow,
                    json_decode((string) $row['plan_terms'], true)['code']   ?? '?',
                    json_decode((string) $row['plan_terms'], true)['source'] ?? '?'
                );
            }
        }

        CLI::newLine();
        CLI::write(sprintf('Checked  %d row(s) with a snapshot.', $checked));
        if ($missing > 0) {
            CLI::write(sprintf('Skipped  %d row(s) with no snapshot (run plans:backfill-terms).', $missing), 'yellow');
        }

        if ($bad === []) {
            CLI::newLine();
            CLI::write('PASS — the snapshot reproduces the old window on every row.', 'green');

            return;
        }

        CLI::newLine();
        CLI::error(sprintf('FAIL — %d row(s) disagree:', count($bad)));
        foreach (array_slice($bad, 0, 20) as $line) {
            CLI::write('  ' . $line, 'red');
        }
        if (count($bad) > 20) {
            CLI::write(sprintf('  … and %d more', count($bad) - 20), 'red');
        }
    }
}
