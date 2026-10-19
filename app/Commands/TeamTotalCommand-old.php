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

        // --- Log: Cron job started ---
        $this->log(
            action : "CRON START: teamtotal:run triggered at {$startTime}",
            module : 'cron',
            userId : null
        );

        $userModel = new UserModel();
        $users     = $userModel->findAll();

        if (empty($users)) {
            CLI::write('No users found. Exiting.', 'red');

            $this->logError(
                action  : 'CRON WARNING: teamtotal:run — no users found in database.',
                errorMsg: 'Empty users result set returned by UserModel::findAll()',
                module  : 'cron'
            );

            return;
        }

        // --- File log setup ---
        $filename = 'team_data_' . microtime(true) . '.txt';
        $filePath = WRITEPATH . 'logs/' . $filename;

        $successCount = 0;
        $failCount    = 0;

        foreach ($users as $user) {
            $downlineService = new DownlineService();
            $userId          = $user['id'];

            $ret = $downlineService->calculateTeamData($userId);

            if ($ret['return'] == true) {
                $successCount++;

                $logEntry  = "Total Team Members: {$ret['total_team_size']}" . PHP_EOL;
                $logEntry .= "Total Team Revenue: {$ret['total_team_purchase']}" . PHP_EOL;
                $logEntry .= "Team data calculated successfully for User ID: {$userId}" . PHP_EOL;
                $logEntry .= "---------------------------------------" . PHP_EOL;

                CLI::write("User ID {$userId}: OK (Members: {$ret['total_team_size']}, Revenue: {$ret['total_team_purchase']})", 'green');

                // --- Log each success to activity_logs ---
                $this->log(
                    action  : "CRON: Team data calculated for User ID: {$userId} | Members: {$ret['total_team_size']} | Revenue: {$ret['total_team_purchase']}",
                    module  : 'cron',
                    recordId: $userId
                );

            } else {
                $failCount++;

                $logEntry  = "FAILED to calculate team data for User ID: {$userId}" . PHP_EOL;
                $logEntry .= "---------------------------------------" . PHP_EOL;

                CLI::write("User ID {$userId}: FAILED", 'red');

                // --- Log each failure to activity_logs ---
                $this->logError(
                    action  : "CRON FAILED: Team data calculation failed for User ID: {$userId}",
                    errorMsg: "DownlineService::calculateTeamData() returned false for user {$userId}",
                    module  : 'cron',
                    recordId: $userId
                );
            }

            // Append to file log (FILE_APPEND prevents overwriting on each iteration)
            if (file_put_contents($filePath, $logEntry, FILE_APPEND) === false) {
                CLI::write("Error: Failed to write to {$filePath}", 'red');
            }
        }

        // --- Log: Cron job completed with summary ---
        $endTime = date('Y-m-d H:i:s');
        $summary = "CRON COMPLETE: teamtotal:run | Total: " . count($users) . " | Success: {$successCount} | Failed: {$failCount} | Finished at: {$endTime}";

        CLI::write($summary, 'cyan');

        $this->log(
            action : $summary,
            module : 'cron'
        );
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