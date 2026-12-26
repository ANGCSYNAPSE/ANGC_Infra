<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\UserModel;
use App\Services\RankService;

class RankUpdate extends BaseCommand
{
    /**
     * The Command's Group.
     *
     * @var string
     */
    protected $group = 'App';

    /**
     * The Command's Name.
     *
     * @var string
     */
    protected $name = 'rank:update';

    /**
     * The Command's Description.
     *
     * @var string
     */
    protected $description = '[DEPRECATED — use rank:auto-upgrade] Checks and upgrades user ranks based on team performance.';

    /**
     * The Command's Usage.
     *
     * @var string
     */
    protected $usage = 'rank:update';

    /**
     * The Command's Arguments.
     *
     * @var array
     */
    protected $arguments = [];

    /**
     * The Command's Options.
     *
     * @var array
     */
    protected $options = [];

    /**
     * Runs the rank update command.
     */
    public function run(array $params)
    {
        // DISABLED: superseded by `rank:auto-upgrade` (App\Commands\AutoUpgradeRankCommand),
        // the canonical rank job invoked by `daily:tasks`. Do not schedule this in cron.
        // Left in place (not deleted); pass --force to run the legacy logic below.
        if (!in_array('--force', $params, true)) {
            CLI::error('rank:update is DEPRECATED and disabled. Use `php spark rank:auto-upgrade` instead (or pass --force to override).');
            return;
        }

        // Print a message to the console to indicate the command has started.
        CLI::write(CLI::color('Starting user rank update process...', 'green'));

        // Instantiate the models and services needed.
        $userModel = new UserModel();
        $rankService = new RankService();

        // Get all active users from the database.
        // It's a good idea to filter by 'active' status to avoid unnecessary checks.
        $users = $userModel->where('status', 'active')->findAll();

        if (empty($users)) {
            CLI::write('No active users found to process.', 'yellow');
            return;
        }

        $processedCount = 0;
        $upgradedCount = 0;

        // Loop through each user and run the rank check/upgrade logic.
        foreach ($users as $user) {
            CLI::write("Processing user ID: {$user['id']} (Name: {$user['first_name']} {$user['last_name']})...", 'light_cyan');
            
            // Call the rank service function for the current user.
            $upgraded = $rankService->checkAndUpgradeUserRank($user['id']);

            // Provide feedback on the result for each user.
            if ($upgraded) {
                CLI::write(CLI::color('✔ Rank upgraded!', 'green'));
                $upgradedCount++;
            } else {
                CLI::write(CLI::color('✖ No rank upgrade needed.', 'yellow'));
            }

            $processedCount++;
        }

        // Output a final summary.
        CLI::newLine();
        CLI::write(CLI::color("Process completed!", 'green'));
        CLI::write("Total users processed: {$processedCount}");
        CLI::write("Total ranks upgraded: {$upgradedCount}");
    }
}