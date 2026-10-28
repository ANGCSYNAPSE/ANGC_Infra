<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class DailyTasksCommand extends BaseCommand
{
    protected $group       = 'App';
    protected $name        = 'daily:tasks';
    protected $description = 'Runs Team Total followed by Rank Auto Upgrade sequentially.';

    public function run(array $params)
    {
        $startTime = date('Y-m-d H:i:s');
        CLI::write("[{$startTime}] ===== DAILY TASKS STARTED =====", 'yellow');

        // --- STEP 1: Team Total ---
        CLI::write("\n[STEP 1] Running Team Total...", 'cyan');
        command('teamtotal:run');
        CLI::write("[STEP 1] Team Total DONE.", 'green');

        // --- STEP 2: Rank Auto Upgrade ---
        CLI::write("\n[STEP 2] Running Rank Auto Upgrade...", 'cyan');
        command('rank:auto-upgrade');
        CLI::write("[STEP 2] Rank Auto Upgrade DONE.", 'green');

        $endTime = date('Y-m-d H:i:s');
        CLI::write("\n[{$endTime}] ===== DAILY TASKS COMPLETE =====", 'yellow');
    }
}