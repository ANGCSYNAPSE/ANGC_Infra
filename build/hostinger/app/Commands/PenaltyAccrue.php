<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\ActivityLogModel;
use App\Services\PenaltyService;

/**
 * Charges one day of late-payment penalty to every overdue sale.
 *
 * Run daily. Idempotent: UNIQUE(sale_id, accrual_date) means a second run on
 * the same date charges nothing, so a retry after a failure is safe and a
 * missed day can be caught up by passing --date.
 *
 *   php spark penalty:accrue                     today
 *   php spark penalty:accrue --date 2026-08-01   a specific day (catch-up)
 *   php spark penalty:accrue --dry-run           report only, write nothing
 *
 * Writes exactly ONE activity_logs row per run. The team-total cron used to
 * write one per member — 76 rows an hour — which buried every human action in
 * the log; the same mistake is not repeated here.
 */
class PenaltyAccrue extends BaseCommand
{
    protected $group       = 'App';
    protected $name        = 'penalty:accrue';
    protected $description = 'Charges one day of 1%/day late-payment penalty to every overdue sale.';
    protected $usage       = 'penalty:accrue [--date YYYY-MM-DD] [--dry-run]';
    protected $options     = [
        '--date'    => 'Accrual date to charge for. Defaults to today.',
        '--dry-run' => 'Show what would be charged without writing anything.',
    ];

    public function run(array $params)
    {
        // CLI::getOption() is the only reliable source here. Checking
        // $this->params / $params for the literal '--dry-run' — the pattern
        // DistributeLifetimeIncome uses — does NOT work: CI4 strips options out
        // of $params before the command sees them, so the flag reads as absent
        // and a "dry run" silently writes. That is exactly what happened on the
        // first run of this command, charging Rs.7,227.50 for real.
        $isDryRun = CLI::getOption('dry-run') !== null;

        // CI4 parses "--date 2026-08-01" but NOT "--date=2026-08-01" — the
        // latter reads as null and the run silently targets today instead. A
        // backfill would then look like it worked while charging nothing for
        // the intended day, so accept both spellings.
        $onDate = (string) (CLI::getOption('date') ?: '');
        if ($onDate === '') {
            // CI4 strips "--date=..." from both getOption() and $params, so the
            // raw argv is the only place it survives. Without this, a backfill
            // written with an "=" silently targets today: it looks like it ran,
            // charges nothing for the intended day, and the operator has no
            // reason to suspect it.
            foreach (($_SERVER['argv'] ?? []) as $arg) {
                if (str_starts_with((string) $arg, '--date=')) {
                    $onDate = substr((string) $arg, 7);
                    break;
                }
            }
        }
        if ($onDate === '') {
            $onDate = date('Y-m-d');
        }

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $onDate) || strtotime($onDate) === false) {
            CLI::error("Invalid --date '{$onDate}'. Use YYYY-MM-DD.");
            return;
        }

        $svc = new PenaltyService();
        CLI::write("[" . date('Y-m-d H:i:s') . "] Penalty accrual for {$onDate}"
            . ($isDryRun ? ' (DRY RUN)' : ''), 'yellow');

        if (!$svc->isEnabled()) {
            CLI::write('Penalties are disabled in Settings (penalty_enabled = 0). Nothing to do.', 'yellow');
            $this->log("CRON: penalty:accrue skipped for {$onDate} — penalties disabled in Settings", 'cron');
            return;
        }

        $sales      = $svc->openSales();
        $charged    = 0;
        $chargedSum = 0.0;
        $skipped    = 0;
        $tdsOnly    = 0;
        $withinWin  = 0;

        foreach ($sales as $sale) {
            $base    = $svc->baseFor((float) $sale['balance'], (float) $sale['unpaid_tds']);
            $overdue = $svc->daysOverdue((string) $sale['first_payment_date'], $sale['plan'] ?? null, $onDate);

            if ($base <= 0) {
                // The whole balance is unpaid TDS — owed to the government, and
                // explicitly not penalised.
                $tdsOnly++;
                CLI::write("  {$sale['sale_id']}: skipped — balance is unpaid TDS only", 'dark_gray');
                continue;
            }
            if ($overdue <= 0) {
                $withinWin++;
                continue;
            }

            if ($isDryRun) {
                $amt = round($base * ($svc->ratePercent() / 100), 2);
                CLI::write(sprintf('  %s: WOULD charge Rs.%s (base Rs.%s, %d day%s overdue, plan %s)',
                    $sale['sale_id'], number_format($amt, 2), number_format($base, 2),
                    $overdue, $overdue === 1 ? '' : 's', $sale['plan']), 'cyan');
                $charged++;
                $chargedSum += $amt;
                continue;
            }

            $res = $svc->accrueDay($sale, $onDate);
            if ($res['charged']) {
                $charged++;
                $chargedSum += $res['amount'];
                CLI::write(sprintf('  %s: charged Rs.%s (%d day%s overdue)',
                    $sale['sale_id'], number_format($res['amount'], 2),
                    $overdue, $overdue === 1 ? '' : 's'), 'green');
            } else {
                $skipped++;
                CLI::write("  {$sale['sale_id']}: skipped — {$res['reason']}", 'dark_gray');
            }
        }

        $summary = sprintf(
            'CRON %s: penalty:accrue %s | sales open: %d | charged: %d (Rs.%s) | within window: %d | TDS-only: %d | already charged/other: %d',
            $isDryRun ? 'DRY RUN' : 'COMPLETE', $onDate, count($sales),
            $charged, number_format($chargedSum, 2), $withinWin, $tdsOnly, $skipped
        );
        CLI::write($summary, 'cyan');

        if (!$isDryRun) {
            $this->log(mb_substr($summary, 0, 255), 'cron');
        }
    }

    /** Cron has no session, so write the row directly. */
    private function log(string $action, string $module): void
    {
        (new ActivityLogModel())->db->table('activity_logs')->insert([
            'user_id'    => null,
            'action'     => $action,
            'error_msg'  => null,
            'module'     => $module,
            'record_id'  => null,
            'ip_address' => 'CRON',
            'user_agent' => 'CLI/Cron',
        ]);
    }
}
