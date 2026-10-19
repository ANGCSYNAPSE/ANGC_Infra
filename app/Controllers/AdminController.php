<?php namespace App\Controllers;

use App\Models\PaymentModel;
use CodeIgniter\Controller;
use Config\Database;
use App\Models\UserModel;
use App\Models\IncomeModel;
use App\Services\RankService;
use App\Services\PaymentService;
use App\Services\DownlineService;
use CodeIgniter\I18n\Time;

class AdminController extends Controller
{
    public function toggleMaintenance()
    {
        // Get the current status
        $db = Database::connect();
        $builder = $db->table('settings');
        $setting = $builder->where('key', 'maintenance_mode')->get()->getRow();

        // Toggle the value
        $newValue = ($setting->value === 'true') ? 'false' : 'true';

        // Update the database
        $builder->where('key', 'maintenance_mode')->update(['value' => $newValue]);

        return 'Maintenance Mode is now ' . $newValue;
    }

    /**
     * Set App Status
     */
    public function setAppStatus(){
        $db = Database::connect();
        $builder = $db->table('settings');
        $setting = $builder->where('key', 'app_status')->get()->getRow();
        // Toggle the value
        $newValue = ($setting->value === 'true') ? 'false' : 'true';
        // Update the database
        $builder->where('key', 'maintenance_mode')->update(['value' => $newValue]);

        return 'App Available Status is now ' . $newValue;

    }

    

    // /***
    //  * Show screen with button for Upgrade Ranks & Rewards
    //  */
    public function updateRanksView(){

        $data = [
            'title' => 'Update All User\'s Ranks & Rewards',
        ];

        return view('admin/rankandrewards', $data);
    }

    /**
     * Executes the rank update logic for all users and redirects with feedback.
     */
    public function generateTeamTotal()
    {
        // IMPORTANT: Add a check here to ensure only authorized administrators can access this URL.
        // For example:
        // if (!$this->isUserAdmin()) {
        //     return redirect()->to('/')->with('error', 'Unauthorized access.');
        // }

        $userModel = new UserModel();
        $rankService = new RankService();

        // Get all users from the database.
        $users = $userModel->findAll();

        if (empty($users)) {
            // No users to process, set a warning message.
            session()->setFlashdata('warning', 'No users found to process for rank updates.');
            return redirect()->back(); // Redirect back to the previous page (e.g., admin dashboard).
        }
        // var_dump($users); exit();
        // Generate a unique filename using microtime for higher precision.
        // --- NEW FILE LOGGING LOGIC STARTS HERE ---
        $filename = 'team_data_' . microtime(true) . '.txt';

        // Create the full file path. WRITEPATH is a CodeIgniter constant.
        $filePath = WRITEPATH . 'logs/' . $filename;
        // $filePath = WRITEPATH . '/' . $filename;

        foreach($users as $user) {
            $downlineService = new DownlineService();
            $userId = $user['id'];
            // var_dump($userId);
            $ret = $downlineService->calculateTeamData($userId); 

            if ($ret['return'] == true) {
                // Format the data to be written to the file.
                $logEntry = "Total Team Members: {$ret['total_team_size']}" . PHP_EOL;
                $logEntry .= "Total Team Revenue: {$ret['total_team_purchase']}" . PHP_EOL;
                $logEntry .= "Team purchase value calculated and updated successfully for User ID: {$userId}" . PHP_EOL;
                $logEntry .= "---------------------------------------" . PHP_EOL;
                
            } else {
                echo "Failed to calculate or update team purchase value.";
                // Format the data to be written to the file.
                $logEntry = "Failed to calculate or update team purchase value for User ID: {$userId}" . PHP_EOL;
                $logEntry .= "---------------------------------------" . PHP_EOL;
                // if (file_put_contents($filePath, $logEntry) === false) {
                //     // Echo an error message for debugging
                //     echo "Error: Failed to write rank data to " . $filePath;
                //     // Optionally, return false to indicate failure.
                //     return false;
                // }
            }
            if (file_put_contents($filePath, $logEntry) === false) {
                // Echo an error message for debugging
                echo "Error: Failed to write rank data to " . $filePath;
                // Optionally, return false to indicate failure.
                return false;
            }
        }
        // exit();

        $upgradedCount = 0;

        // // Loop through each user and run the rank check/upgrade logic.
        // foreach ($users as $user) {

        //     $upgraded = $rankService->checkAndUpgradeUserRank($user['id']);

        //     // If the user's rank was upgraded, increment the counter.
        //     if ($upgraded) {
        //         $upgradedCount++;
        //     }
        // }
        // exit();

        // Set a success message with a summary of the operation.
        session()->setFlashdata('success', "Rank update process completed. Total ranks upgraded: {$upgradedCount}.");
        
        // Redirect the user back to the admin dashboard or another relevant page.
        return redirect()->back();
    }

    

    /**
     * Creates a database backup and forces a download.
     */
    public function backup()
    {
        // Get the database connection using the helper function.
        $db = Database::connect();

        // Get the database utility class from the connection.
        // It's a public property, not a method, so we use $db->utility without parentheses.
        $util = $db->utility;

        // Backup the database as a SQL string.
        $backup = $util->backup([
            'add_drop'   => TRUE,  // Adds a DROP TABLE statement to the SQL
            'add_insert' => TRUE,  // Adds INSERT data to the SQL
            'foreign_key_checks' => FALSE, // Disable foreign key checks for easier restoration
        ]);

        // Get the current date and time to create a unique filename.
        $timestamp = date('Y-m-d_H-i-s');
        $fileName = "db_backup_{$timestamp}.sql";

        // Load the CodeIgniter Download Helper
        helper('download');

        // Force the download to the user's browser.
        return $this->response->download($fileName, $backup);
    }

    public function generatePassUpBonus(){

        $paymentModel = new PaymentModel();
        $payment = $paymentModel->findAll();
        foreach ($payment as $pay) {
            $paymentModel->calculatePassUpBonus($pay['id']);
        }
        
    }

    public function distributeLifetimeIncome()
    {
        // ── DISABLED ──────────────────────────────────────────────────────────
        // Lifetime income generation has been permanently stopped. This endpoint
        // is intentionally neutered so any stale cron, re-added schedule, or
        // direct POST fails safely without creating new lifetime income. The
        // original logic is preserved below for reference/audit.
        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'Lifetime income distribution has been disabled.',
        ]);

        // 1. Load Models
        $paymentModel = new PaymentModel();
        $userModel    = new UserModel();
        $incomeModel  = new IncomeModel();

        // 2. Start Transaction (Ensures data integrity across all steps)
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // --- STEP A: Get Total Payments (Last 24 Hours) ---
            $oneDayAgo = Time::now()->subDays(1)->toDateTimeString();
            $totalAmountPaid = $paymentModel->getSumSince($oneDayAgo);
            $todayDate = Time::now()->toDateString(); // Returns today's Date

            if ($totalAmountPaid <= 0) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'No payments found in the last 24 hours.']);
            }

            // --- STEP B: Calculate the 1% Pool ---
            $distributableAmount = $totalAmountPaid * 0.01;

            // --- STEP C: Get Eligible Users ---
            $eligibleUsers = $userModel->getVerifiedLifetimeUsers();
            $userCount = count($eligibleUsers);

            if ($userCount === 0) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'No eligible users found (verified=11).']);
            }

            // --- STEP D: Calculate Share Per User ---
            // Round down to 2 decimals to ensure we don't over-distribute
            $perUserShare = floor(($distributableAmount / $userCount) * 100) / 100;

            if ($perUserShare <= 0) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Share amount too low to distribute.']);
            }

            $alreadyPaidUsers = $incomeModel->getTodayLifetimeUserIds($todayDate);

            // Optimization: Flip array to make lookups faster (O(1)) for large user lists
            $alreadyPaidMap = array_flip($alreadyPaidUsers);

            // --- STEP E: Prepare Data for Batch Insert ---
            $defaultProjectId = (int) (db_connect()->table('projects')
                ->orderBy('id', 'ASC')->get(1)->getRow()->id ?? 0);

            $incomeDataBatch = [];
            $currentTime = Time::now()->toDateTimeString();
            $details = "Lifetime Income: 1% of total sales ($totalAmountPaid) from last 24h.";

            foreach ($eligibleUsers as $user) {
    
                // 3. CHECK: If user ID exists in the 'already paid' map, SKIP them.
                if (isset($alreadyPaidMap[$user['id']])) {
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
                    'updated_at'     => $currentTime
                ];
            }
            // Only run batch insert if we actually have new records to add
            if (!empty($incomeDataBatch)) {
                $incomeModel->addIncomeBatch($incomeDataBatch);
                $recordsAdded = count($incomeDataBatch); // Optional: Track how many added
            } else {
                $recordsAdded = 0; // All users were already paid today
            }
            // foreach ($eligibleUsers as $user) {
            //     $incomeDataBatch[] = [
            //         'id_user'        => $user['id'],
            //         'project_id'     => '1',                //Default Project ID to 1
            //         'income_type'    => 'lifetime',
            //         'income_details' => $details,
            //         'income_amount'  => $perUserShare,
            //         'status'         => 'available',
            //         'created_at'     => $currentTime,
            //         'updated_at'     => $currentTime
            //     ];
            // }

            // --- STEP F: Save to Database ---
            // if (!empty($incomeDataBatch)) {
            //     $incomeModel->addIncomeBatch($incomeDataBatch);
            // }

            // Commit Transaction
            $db->transComplete();

            if ($db->transStatus() === false) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Database transaction failed.']);
            }

            // return $this->response->setJSON([
            //     'status' => 'success',
            //     'message' => 'Income distributed successfully.',
            //     'data' => [
            //         'total_collected' => $totalAmountPaid,
            //         'distributed_pool'=> $distributableAmount,
            //         'users_count'     => $userCount,
            //         'amount_each'     => $perUserShare
            //     ]
            // ]);
            // Inside your method, when returning JSON:

            $response = [
                'status'  => 'success', // or 'error'
                'message' => 'Income distributed successfully.',
                'data' => [
                    'total_collected' => $totalAmountPaid,
                    'distributed_pool'=> $distributableAmount,
                    'users_count'     => $userCount,
                    'amount_each'     => $perUserShare
                ],
                'token'   => csrf_hash() // <--- CRITICAL: Add this line
            ];

            return $this->response->setJSON($response);

        } catch (\Exception $e) {
            return $this->response->setJSON(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }
}