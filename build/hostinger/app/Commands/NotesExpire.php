<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\CreditNoteModel;
use App\Models\UserModel;

/**
 * Expire overdue credit notes and block the responsible brokers.
 *
 * Replaces the previously-broken HTTP cron route
 * `cron/process-expired-notes/(:any)` (it pointed at
 * App\Controllers\Admin\CreditNoteController, which is unreachable due to a
 * PSR-4 namespace/path mismatch). Running this as a Spark command keeps credit
 * note expiry alongside the other CLI cron jobs and removes the routing/token
 * fragility.
 *
 * Behaviour mirrors CreditNoteController::processExpiredNotes():
 *   - A note past its expiry_date that is still 'unadjusted' or
 *     'partially_adjusted' AND still carries an unadjusted balance is marked
 *     'expired', and its broker is blocked for credit notes + set inactive.
 */
class NotesExpire extends BaseCommand
{
    protected $group       = 'App';
    protected $name        = 'notes:expire';
    protected $description = 'Expire overdue credit notes and block the responsible brokers (idempotent).';
    protected $usage       = 'notes:expire [--dry-run]';
    protected $options     = [
        '--dry-run' => 'Report what would change without writing to the database.',
    ];

    public function run(array $params)
    {
        $isDryRun = array_key_exists('dry-run', $this->params ?? []) || in_array('--dry-run', $params, true);

        CLI::write('[' . date('Y-m-d H:i:s') . '] Credit Note expiry check started...', 'cyan');
        if ($isDryRun) {
            CLI::write('*** DRY RUN — no data will be written ***', 'yellow');
        }

        $creditNoteModel = new CreditNoteModel();
        $userModel       = new UserModel();

        try {
            // Expired notes that still have life left (money not fully adjusted).
            $expiredNotes = $creditNoteModel
                ->where('expiry_date <', date('Y-m-d H:i:s'))
                ->whereIn('status', ['unadjusted', 'partially_adjusted'])
                ->findAll();

            CLI::write('Found ' . count($expiredNotes) . ' expired note(s) to evaluate.', 'white');

            $blockedBrokers = [];
            foreach ($expiredNotes as $note) {
                $unadjustedAmount = (float) $note['amount'] - (float) $note['adjusted_amount'];

                // Only act on notes that still carry an unadjusted balance.
                if ($unadjustedAmount > 0) {
                    if (!$isDryRun) {
                        // Mark the note expired and block/deactivate the broker.
                        $creditNoteModel->update($note['id'], ['status' => 'expired']);
                        $userModel->update($note['broker_id'], [
                            'is_blocked_for_cn' => 1,
                            'status'            => 'inactive',
                        ]);
                    }
                    $blockedBrokers[] = $note['broker_id'];
                    CLI::write(
                        ($isDryRun ? '[DRY RUN] would expire' : '[EXPIRED]')
                        . " note #{$note['id']} (broker {$note['broker_id']}, unadjusted ₹" . number_format($unadjustedAmount, 2) . ')',
                        $isDryRun ? 'yellow' : 'green'
                    );
                }
            }

            $count = count(array_unique($blockedBrokers));
            log_message('info', 'Credit Note Expiration Check: ' . $count . ' brokers blocked.');
            CLI::write(
                ($isDryRun ? '[DRY RUN] ' : '[DONE] ') . $count . ' broker(s) '
                . ($isDryRun ? 'would be' : '') . ' blocked.',
                'green'
            );
        } catch (\Throwable $e) {
            CLI::error('Exception: ' . $e->getMessage());
            log_message('error', '[NotesExpire] ' . $e->getMessage());
        }
    }
}
