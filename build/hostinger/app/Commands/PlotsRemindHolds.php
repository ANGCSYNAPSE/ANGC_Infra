<?php

namespace App\Commands;

use App\Models\ProjectPlotModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/**
 * php spark plots:remind-holds
 *
 * Broker holds: frees holds past their 48 hours and reminds brokers whose hold ends within 3 hours (once per hold).
 * Page loads do the same, so this only makes it timely when nobody is on the site. Hourly cron:
 *
 *   0 * * * *  /usr/bin/php /home/u123456789/public_html/spark plots:remind-holds > /dev/null 2>&1
 */
class PlotsRemindHolds extends BaseCommand
{
    protected $group       = 'Plots';
    protected $name        = 'plots:remind-holds';
    protected $description = 'Release expired broker holds and remind brokers 3 hours before a hold ends.';

    public function run(array $params)
    {
        $plots    = new ProjectPlotModel();
        $released = $plots->reclaimExpiredHolds();
        $reminded = $plots->remindBrokerHolds();
        CLI::write("Released {$released} expired hold(s); sent {$reminded} reminder(s).");
    }
}
