<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\UserModel;
use App\Models\RankModel;
use App\Models\RankUpgradeModel;

/**
 * CLI command to automatically upgrade user ranks based on business logic.
 *
 * This command iterates through all active users and checks if their
 * combined `todays_powerleg` and `todays_weaklegs` value is greater than
 * the INR value of their next available rank. If the condition is met,
 * the user's rank is upgraded, and a record is logged in the rank_upgrades table.
 * The process continues until the user reaches a rank where the condition is no longer met.
 *
 * This command is designed to be run as a daily scheduled task (e.g., via a cron job).
 */
class AutoRankUpgrade extends BaseCommand
{
    /**
     * The Command's Group
     *
     * @var string
     */
    protected $group = 'App';

    /**
     * The Command's Name
     *
     * @var string
     */
    protected $name = 'app:auto-rank-upgrade';

    /**
     * The Command's Description
     *
     * @var string
     */
    protected $description = '[DEPRECATED — use rank:auto-upgrade] Automatically upgrades user ranks based on team purchase values.';

    /**
     * The Command's Usage
     *
     * @var string
     */
    protected $usage = 'app:auto-rank-upgrade';

    /**
     * The Command's Arguments
     *
     * @var array
     */
    protected $arguments = [];

    /**
     * The Command's Options
     *
     * @var array
     */
    protected $options = [];

    /**
     * Actually execute the command.
     *
     * @param array $params
     */
    public function run(array $params)
    {
        // DISABLED: superseded by `rank:auto-upgrade` (App\Commands\AutoUpgradeRankCommand),
        // which is the canonical rank job invoked by `daily:tasks`. Do not schedule
        // this in cron. Left in place (not deleted) so it can be revived if needed;
        // pass --force to run the legacy logic below intentionally.
        if (!in_array('--force', $params, true)) {
            CLI::error('app:auto-rank-upgrade is DEPRECATED and disabled. Use `php spark rank:auto-upgrade` instead (or pass --force to override).');
            return;
        }

        CLI::write(CLI::color('Starting automatic rank upgrade process...', 'yellow'));

        // Initialize models
        $userModel = new UserModel();
        $rankModel = new RankModel();
        $rankUpgradeModel = new RankUpgradeModel();

        // Order by rank_value (seniority), NOT rank_id — the 'starter' rank has
        // the highest rank_id but the lowest value, so rank_id ordering would
        // push top-rank users into it. (This command is DEPRECATED; kept correct.)
        $allRanks = $rankModel->orderBy('rank_value', 'asc')->findAll();

        if (empty($allRanks)) {
            CLI::write(CLI::color('Error: No ranks found in the database. Aborting.', 'red'));
            return;
        }

        // Fetch all users who are not Admin (role_id != 1) and are active
        $users = $userModel
            ->where('role_id !=', 1)
            ->where('status', 'active')
            ->findAll();

        if (empty($users)) {
            CLI::write('No active users to process. Exiting.');
            return;
        }

        $upgradedCount = 0;

        foreach ($users as $user) {
            $userId = $user['id'];
            $currentRankId = $user['rank_id'];
            $totalToday = $user['todays_powerleg'] + $user['todays_weaklegs'];
            $upgradedInThisRun = false;

            CLI::write("Processing user ID: {$userId} with total value: {$totalToday}", 'cyan');

            // Find the current rank's index in the sorted ranks array
            $currentRankIndex = array_search($currentRankId, array_column($allRanks, 'rank_id'));

            // If the user's rank is not found, skip them. This could be a new user.
            if ($currentRankIndex === false) {
                CLI::write("User ID {$userId} has no valid rank. Skipping.", 'red');
                continue;
            }

            // Loop to check for subsequent rank upgrades
            while (true) {
                $nextRankIndex = $currentRankIndex + 1;

                // Check if there is a next rank
                if (!isset($allRanks[$nextRankIndex])) {
                    break;
                }

                $nextRank = $allRanks[$nextRankIndex];
                $nextRankINRValue = (int)$nextRank['rank_inr_value'];

                // Check the upgrade condition
                if ($totalToday >= $nextRankINRValue) {
                    // Condition met, perform the upgrade
                    $previousRankId = $currentRankId;
                    $newRankId = $nextRank['rank_id'];
                    $rewards = $nextRank['rewards'];
                    $rewardPic = $nextRank['reward_pic'];

                    // Update the user's rank in the database
                    $updateSuccess = $userModel->updateRank($userId, $newRankId);

                    if ($updateSuccess) {
                        // Log the upgrade in the rank_upgrades table
                        $logData = [
                            'user_id' => $userId,
                            'previous_rank_id' => $previousRankId,
                            'new_rank_id' => $newRankId,
                            'rewards' => $rewards,
                            'reward_pic' => $rewardPic,
                            'upgraded_by' => $userId, // Upgraded by the user themselves in auto mode
                            'upgrade_mode' => 'Auto',
                            'comments' => "Auto upgrade based on total today's value: {$totalToday}"
                        ];
                        $rankUpgradeModel->insert($logData);

                        CLI::write(CLI::color("Rank upgraded for user ID {$userId}: {$allRanks[$currentRankIndex]['rank_name']} -> {$nextRank['rank_name']}", 'green'));
                        $upgradedCount++;
                        $upgradedInThisRun = true;

                        // Continue checking for the next rank
                        $currentRankId = $newRankId;
                        $currentRankIndex = $nextRankIndex;
                    } else {
                        CLI::write(CLI::color("Failed to update rank for user ID {$userId}", 'red'));
                        break;
                    }
                } else {
                    // The condition is not met, stop checking for this user
                    break;
                }
            }

            if (!$upgradedInThisRun) {
                CLI::write("User ID {$userId} did not meet the criteria for an upgrade.", 'blue');
            }
        }

        CLI::write(CLI::color("Rank upgrade process complete. Total users upgraded: {$upgradedCount}", 'green'));
    }
}
