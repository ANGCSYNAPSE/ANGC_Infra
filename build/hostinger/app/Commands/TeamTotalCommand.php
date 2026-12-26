<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\UserModel;
use App\Models\ActivityLogModel;
use App\Services\DownlineService;

class TeamTotalCommand extends BaseCommand
{
    protected $group       = 'App';
    protected $name        = 'teamtotal:run';
    protected $description = 'Calculates team totals for all users (run via cron hourly).';

    protected ActivityLogModel $activityLog;

    public function run(array $params)
    {
        $this->activityLog = new ActivityLogModel();

        $startTime = date('Y-m-d H:i:s');
        CLI::write("[{$startTime}] Starting team total generation...", 'yellow');

        // NOTE: this command writes exactly ONE activity_logs row per run.
        // It used to write a START row, one row per user, and a COMPLETE row —
        // 76 rows per hourly run on 74 members, ~1,800 rows/day, which buried
        // every human action in the log. Per-user detail now goes to the
        // console and the run's file log; failures are carried into the single
        // summary row's error_msg so nothing diagnostic is lost.
        $userModel = new UserModel();

        // Bug fix: use countAllResults() before iterating so we can detect empty table
        // without loading all rows into memory upfront (findAll() on large tables risks
        // hitting PHP memory limits mid-run, which silently truncates the user list).
        $totalUsers = $userModel->countAllResults();

        if ($totalUsers === 0) {
            CLI::write('No users found. Exiting.', 'red');

            $this->logError(
                action  : 'CRON WARNING: teamtotal:run — no users found in database.',
                errorMsg: 'countAllResults() returned 0 from users table.',
                module  : 'cron'
            );

            return;
        }

        // --- File log setup ---
        $filename = 'team_data_' . microtime(true) . '.txt';
        $filePath = WRITEPATH . 'logs/' . $filename;

        $successCount = 0;
        $failCount    = 0;
        $failedUsers  = [];   // ids of failed users — folded into the summary row

        // Bug fix: instantiate DownlineService ONCE outside the loop.
        // Instantiating inside the loop resets any internal state (caches, accumulated
        // totals) on every iteration, causing incorrect team totals for each user.
        $downlineService = new DownlineService();

        // Process users in chunks of 100 to avoid loading the entire table into memory.
        $chunkSize = 100;
        $offset    = 0;

        while (true) {
            $users = $userModel->orderBy('id', 'ASC')->findAll($chunkSize, $offset);
            if (empty($users)) {
                break; // No more users
            }

            foreach ($users as $user) {
                $userId = $user['id'];

                $ret = $downlineService->calculateTeamData($userId);

                // Bug fix: use strict === true comparison.
                // Loose == true would pass for any truthy value and mask misformed returns.
                if (isset($ret['return']) && $ret['return'] === true) {
                    $successCount++;

                    // Bug fix: cast numeric return values to float/int before logging
                    // to avoid formatted strings with commas corrupting any downstream use.
                    $teamSize    = (int)$ret['total_team_size'];
                    $teamRevenue = (float)str_replace(',', '', $ret['total_team_purchase']);

                    $logEntry  = "Total Team Members: {$teamSize}" . PHP_EOL;
                    $logEntry .= "Total Team Revenue: {$teamRevenue}" . PHP_EOL;
                    $logEntry .= "Team data calculated successfully for User ID: {$userId}" . PHP_EOL;
                    $logEntry .= "---------------------------------------" . PHP_EOL;

                    CLI::write("User ID {$userId}: OK (Members: {$teamSize}, Revenue: {$teamRevenue})", 'green');

                } else {
                    $failCount++;
                    $failedUsers[] = $userId;

                    $logEntry  = "FAILED to calculate team data for User ID: {$userId}" . PHP_EOL;
                    $logEntry .= "---------------------------------------" . PHP_EOL;

                    CLI::write("User ID {$userId}: FAILED", 'red');
                }

                // Append to file log (FILE_APPEND prevents overwriting on each iteration)
                if (file_put_contents($filePath, $logEntry, FILE_APPEND) === false) {
                    CLI::write("Error: Failed to write to {$filePath}", 'red');
                }
            } // end foreach chunk

            $offset += $chunkSize;
        } // end while chunks

        // --- The ONE activity_logs row for this run ---------------------------
        $endTime = date('Y-m-d H:i:s');
        $summary = "CRON COMPLETE: teamtotal:run | Total: {$totalUsers}"
                 . " | Success: {$successCount} | Failed: {$failCount}"
                 . " | Started: {$startTime} | Finished: {$endTime}";

        CLI::write($summary, 'cyan');

        // action is varchar(255) — MySQL in STRICT mode rejects an overflow
        // rather than truncating, which would lose the whole summary row.
        $summary = mb_substr($summary, 0, 255);

        if ($failCount > 0) {
            // Failures still need to be actionable, so the user ids ride in
            // error_msg (TEXT) instead of spawning a row each.
            $this->logError(
                action  : $summary,
                errorMsg: "DownlineService::calculateTeamData() returned false for {$failCount} user(s). "
                          . 'Failed user ids: ' . implode(', ', $failedUsers),
                module  : 'cron'
            );
        } else {
            $this->log(
                action : $summary,
                module : 'cron'
            );
        }
    }

    // -------------------------------------------------------------------------
    // Private Helpers — wrap ActivityLogModel to avoid session dependency
    // -------------------------------------------------------------------------

    /**
     * Log a success/info activity.
     * Bypasses session lookup since cron runs without an HTTP session.
     */
    private function log(string $action, string $module, ?int $recordId = null, ?int $userId = null): void
    {
        $this->activityLog->db->table('activity_logs')->insert([
            'user_id'    => $userId,       // NULL = system/cron action
            'action'     => $action,
            'error_msg'  => null,
            'module'     => $module,
            'record_id'  => $recordId,
            'ip_address' => 'CRON',        // Distinguishable from real IPs
            'user_agent' => 'CLI/Cron',
        ]);
    }

    /**
     * Log an error/failure activity.
     */
    private function logError(string $action, string $errorMsg, string $module, ?int $recordId = null, ?int $userId = null): void
    {
        $this->activityLog->db->table('activity_logs')->insert([
            'user_id'    => $userId,
            'action'     => $action,
            'error_msg'  => $errorMsg,
            'module'     => $module,
            'record_id'  => $recordId,
            'ip_address' => 'CRON',
            'user_agent' => 'CLI/Cron',
        ]);
    }
}