<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/**
 * One-time reconciliation: redistribute each project's lumpsum units_sold
 * across its Khasra parcels so that
 *
 *     SUM(project_khasra_details.units_sold) == projects.units_sold
 *
 * `projects.units_sold` is treated as the source of truth (it is the
 * authoritative count incremented per approved payment). For every project the
 * Khasras are reset and refilled in `id ASC` order — the lowest-id Khasra is
 * filled to capacity first, then the overflow spills into the next, mirroring
 * PaymentController::allocateUnitsToKhasras().
 *
 * Usage:
 *   php spark khasra:backfill          # apply changes
 *   php spark khasra:backfill --dry    # report only, write nothing
 */
class BackfillKhasraUnitsSold extends BaseCommand
{
    protected $group       = 'App';
    protected $name        = 'khasra:backfill';
    protected $description = 'Redistribute each project\'s lumpsum units_sold across its Khasra parcels (id ASC order).';
    protected $usage       = 'khasra:backfill [--dry]';

    public function run(array $params)
    {
        $dryRun = in_array('--dry', $params, true) || array_key_exists('dry', CLI::getOptions());

        $db = \Config\Database::connect();

        $projects = $db->table('projects')
            ->select('id, project_name, units_sold')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        if (empty($projects)) {
            CLI::write('No projects found. Nothing to do.', 'yellow');
            return;
        }

        CLI::write(($dryRun ? '[DRY RUN] ' : '') . 'Reconciling ' . count($projects) . ' project(s)...', 'cyan');

        $changed   = 0;
        $oversold  = 0;

        foreach ($projects as $project) {
            $projectId  = (int) $project['id'];
            $lumpsum    = (int) $project['units_sold'];

            $khasras = $db->table('project_khasra_details')
                ->select('id, khasra_no, total_units, units_sold')
                ->where('project_id', $projectId)
                ->orderBy('id', 'ASC')
                ->get()
                ->getResultArray();

            if (empty($khasras)) {
                if ($lumpsum > 0) {
                    CLI::write("  Project #{$projectId} ({$project['project_name']}): {$lumpsum} sold but NO Khasras configured. Skipped.", 'red');
                    $oversold++;
                }
                continue;
            }

            // Compute the target distribution by filling in id order.
            $remaining = $lumpsum;
            $updates   = [];          // khasra id => new units_sold
            foreach ($khasras as $k) {
                $capacity = (int) $k['total_units'];
                $alloc    = max(0, min($capacity, $remaining));
                $updates[(int) $k['id']] = $alloc;
                $remaining -= $alloc;
            }

            if ($remaining > 0) {
                CLI::write("  Project #{$projectId} ({$project['project_name']}): OVERSOLD — {$remaining} unit(s) exceed total Khasra capacity. Filled all parcels to max.", 'red');
                $oversold++;
            }

            // Apply only where the value actually differs.
            $projectChanged = false;
            foreach ($khasras as $k) {
                $id      = (int) $k['id'];
                $current = (int) $k['units_sold'];
                $target  = $updates[$id];

                if ($current !== $target) {
                    $projectChanged = true;
                    if (!$dryRun) {
                        $db->table('project_khasra_details')
                            ->where('id', $id)
                            ->update(['units_sold' => $target]);
                    }
                    CLI::write("    Khasra #{$id} ({$k['khasra_no']}): {$current} -> {$target}", 'green');
                }
            }

            if ($projectChanged) {
                $changed++;
                CLI::write("  Project #{$projectId} ({$project['project_name']}): reconciled (lumpsum {$lumpsum}).", 'white');
            }
        }

        $verb = $dryRun ? 'would be reconciled' : 'reconciled';
        CLI::write('Done. ' . $changed . " project(s) {$verb}; " . $oversold . ' oversold/unconfigured.', 'cyan');

        if ($dryRun) {
            CLI::write('No changes were written (dry run). Re-run without --dry to apply.', 'yellow');
        }
    }
}
