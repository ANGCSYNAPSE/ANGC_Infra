<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use CodeIgniter\I18n\Time;

class MarkMissedBookings extends BaseCommand
{
    /**
     * The command group (shown in spark list)
     */
    protected $group = 'Registry';

    /**
     * The command name
     */
    protected $name = 'registry:mark-missed';

    /**
     * The command description
     */
    protected $description = 'Marks past pending registry bookings as Missed.';

    /**
     * The command usage
     */
    protected $usage = 'registry:mark-missed [--dry-run]';

    /**
     * Optional flags
     */
    protected $options = [
        '--dry-run' => 'Simulate the process without updating the database.',
    ];

    public function run(array $params)
    {
        $isDryRun = array_key_exists('dry-run', $this->params ?? []) || in_array('--dry-run', $params);

        CLI::write('[' . date('Y-m-d H:i:s') . '] Starting check for missed registry bookings...', 'cyan');

        if ($isDryRun) {
            CLI::write('*** DRY RUN MODE — No data will be written ***', 'yellow');
        }

        $db = \Config\Database::connect();
        $builder = $db->table('registry_bookings');
        
        // Use the same timezone logic defined in your controller
        $today = Time::now('Asia/Kolkata')->toDateString();

        try {
            // Count how many records match the condition before updating
            $pendingCount = $builder->where('status', 'Pending')
                                    ->where('booking_date <', $today)
                                    ->countAllResults(false); // false keeps the query active for the update

            CLI::write("Found {$pendingCount} pending bookings past their scheduled date.", 'white');

            if ($pendingCount === 0) {
                CLI::write('[INFO] No past pending bookings to update.', 'green');
                return;
            }

            if (!$isDryRun) {
                // Perform the actual update
                $builder->update([
                    'status'     => 'Missed',
                    'updated_at' => date('Y-m-d H:i:s')
                ]);

                $affectedRows = $db->affectedRows();
                CLI::write("[SUCCESS] {$affectedRows} bookings successfully marked as Missed.", 'green');
            } else {
                CLI::write("[DRY RUN] Simulation complete. {$pendingCount} bookings would have been updated.", 'yellow');
            }

        } catch (\Exception $e) {
            CLI::error('Exception: ' . $e->getMessage());
            log_message('error', '[MarkMissedBookings] ' . $e->getMessage());
        }
    }
}