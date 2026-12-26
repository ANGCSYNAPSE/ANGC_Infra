<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\PaymentModel;
use App\Models\UserModel;
use App\Models\IncomeModel;
use App\Models\SettingModel;
use CodeIgniter\I18n\Time;

class DistributeLifetimeIncome extends BaseCommand
{
    /**
     * The command group (shown in spark list)
     */
    protected $group = 'Income';

    /**
     * The command name
     */
    protected $name = 'income:distribute-lifetime';

    /**
     * The command description
     */
    protected $description = 'Distributes the configured % (Settings: lifetime_income_rate; 0 = off) of daily sales to all verified lifetime users.';

    /**
     * The command usage
     */
    protected $usage = 'income:distribute-lifetime [--dry-run]';

    /**
     * Optional flags
     */
    protected $options = [
        '--dry-run' => 'Simulate the distribution without writing to the database.',
    ];

    /**
     * Lifetime income is permanently stopped.
     *
     * AdminController::distributeLifetimeIncome() was neutered for this reason,
     * but THIS command was left live — so a stale crontab entry or a manual
     * `spark income:distribute-lifetime` would still have created income. It was
     * only ever switched off by `lifetime_income_rate` = 0, and that setting has
     * now been retired (its admin control implied a lever over a dead feature).
     *
     * Retiring the setting without stopping this command would have RE-ENABLED
     * lifetime income at the historical 1% default, with no way to switch it off
     * from the UI. The two changes belong together.
     *
     * The original logic is preserved below, unreached, for audit.
     */
    private const DISTRIBUTION_ENABLED = false;

    public function run(array $params)
    {
        if (! self::DISTRIBUTION_ENABLED) {
            CLI::write('Lifetime income distribution has been permanently disabled. Nothing was written.', 'yellow');
            return;
        }

        $isDryRun = array_key_exists('dry-run', $this->params ?? []) || in_array('--dry-run', $params);

        CLI::write('[' . date('Y-m-d H:i:s') . '] Starting lifetime income distribution...', 'cyan');

        if ($isDryRun) {
            CLI::write('*** DRY RUN MODE — No data will be written ***', 'yellow');
        }

        $paymentModel = new PaymentModel();
        $userModel    = new UserModel();
        $incomeModel  = new IncomeModel();

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // --- STEP 0: Honor the admin on/off switch (Settings) ---
            // 'lifetime_income_rate' is a percent configured in App Settings.
            // 0 disables lifetime income entirely — no rows are created — without
            // any code change. Defaults to 1 (the historical 1%) when unset.
            $rate = (float) ((new SettingModel())->getSetting('lifetime_income_rate') ?? '1');
            if ($rate <= 0) {
                CLI::write('Lifetime income is disabled in Settings (rate = 0). Nothing to distribute.', 'yellow');
                $db->transRollback();
                return;
            }

            // --- STEP A: Get Total Payments (Last 24 Hours) ---
            $oneDayAgo       = Time::now()->subDays(1)->toDateTimeString();
            $totalAmountPaid = $paymentModel->getSumSince($oneDayAgo);
            $todayDate       = Time::now()->toDateString();

            CLI::write("Total payments in last 24h: {$totalAmountPaid}", 'white');

            if ($totalAmountPaid <= 0) {
                CLI::error('No payments found in the last 24 hours. Aborting.');
                $db->transRollback();
                return;
            }

            // --- STEP B: Calculate the pool at the configured rate ---
            $distributableAmount = $totalAmountPaid * ($rate / 100);
            CLI::write("Distributable pool ({$rate}%): {$distributableAmount}", 'white');

            // --- STEP C: Get Eligible Users ---
            $eligibleUsers = $userModel->getVerifiedLifetimeUsers();
            $userCount     = count($eligibleUsers);

            if ($userCount === 0) {
                CLI::error('No eligible lifetime users found (verified=11). Aborting.');
                $db->transRollback();
                return;
            }

            CLI::write("Eligible users found: {$userCount}", 'white');

            // --- STEP D: Calculate Share Per User ---
            $perUserShare = floor(($distributableAmount / $userCount) * 100) / 100;

            if ($perUserShare <= 0) {
                CLI::error('Share amount too low to distribute. Aborting.');
                $db->transRollback();
                return;
            }

            CLI::write("Share per user: {$perUserShare}", 'white');

            // --- STEP E: Skip Already-Paid Users ---
            $alreadyPaidUsers = $incomeModel->getTodayLifetimeUserIds($todayDate);
            $alreadyPaidMap   = array_flip($alreadyPaidUsers);
            $skippedCount     = 0;

            $defaultProjectId = (int) (db_connect()->table('projects')
                ->orderBy('id', 'ASC')->get(1)->getRow()->id ?? 0);

            $incomeDataBatch = [];
            $currentTime     = Time::now()->toDateTimeString();
            $details         = "Lifetime Income: {$rate}% of total sales ({$totalAmountPaid}) from last 24h.";

            foreach ($eligibleUsers as $user) {
                if (isset($alreadyPaidMap[$user['id']])) {
                    $skippedCount++;
                    continue;
                }

                $incomeDataBatch[] = [
                    'id_user'        => $user['id'],
                    // P2-4: lifetime income is a pool of ALL sales in the window, so it
                    // is not attributable to one project. Booked against the canonical
                    // (default) project; splitting the pool per project is Phase 4.
                    'project_id'     => $defaultProjectId,
                    'income_type'    => 'lifetime',
                    'income_details' => $details,
                    'income_amount'  => $perUserShare,
                    'status'         => 'available',
                    'created_at'     => $currentTime,
                    'updated_at'     => $currentTime,
                ];
            }

            $recordsAdded = count($incomeDataBatch);
            CLI::write("Users skipped (already paid today): {$skippedCount}", 'yellow');
            CLI::write("New records to insert: {$recordsAdded}", 'green');

            // --- STEP F: Save to Database (skip if dry run) ---
            if (!$isDryRun && !empty($incomeDataBatch)) {
                $incomeModel->addIncomeBatch($incomeDataBatch);
                $db->transComplete();

                if ($db->transStatus() === false) {
                    CLI::error('Database transaction failed.');
                    return;
                }

                CLI::write("[SUCCESS] {$recordsAdded} income records inserted.", 'green');
            } elseif ($isDryRun) {
                $db->transRollback();
                CLI::write('[DRY RUN] No records written. Simulation complete.', 'yellow');
            } else {
                $db->transComplete();
                CLI::write('[INFO] No new records to insert. All users were already paid today.', 'cyan');
            }

        } catch (\Exception $e) {
            $db->transRollback();
            CLI::error('Exception: ' . $e->getMessage());
            log_message('error', '[DistributeLifetimeIncome] ' . $e->getMessage());
        }
    }
}