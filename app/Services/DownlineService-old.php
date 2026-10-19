<?php

namespace App\Services;

use App\Models\UserModel;
use App\Models\PaymentModel;
use CodeIgniter\Database\Exceptions\DatabaseException;

/**
 * Service to manage and calculate downline data for users.
 */
class DownlineService
{
    /**
     * @var UserModel
     */
    protected $userModel;
    protected $paymentModel;

    /**
     * @var float
     */
    protected $totalPurchaseValue = 0.0;
    protected $todaysTeamVolume = 0.0;
    protected $lastMonthTeamVolume = 0.0;

    /**
     * @var int
     */
    protected $totalTeamSize = 0;

    /**
     * Constructor to initialize the UserModel.
     */
    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->paymentModel = new PaymentModel();
    }

    /**
     * Calculates the total team purchase value and total team size for a user's entire downline,
     * including the user's own values. It then updates the user's record with these totals.
     *
     * @param int $userId The ID of the user for whom to calculate the downline.
     * @return bool True on success, false on failure.
     */
    public function calculateTeamData(int $userId)
    {
        // Reset properties for each new calculation 
        $this->totalPurchaseValue = 0.0;
        $this->todaysTeamVolume = 0.0;
        $this->lastMonthTeamVolume = 0.0;
        $this->totalTeamSize = 0;

        // Find the user to start the search from
        $user = $this->userModel->find($userId);

        if (!$user || !isset($user['ref_code'])) {
            log_message('error', 'DownlineService: User with ID ' . $userId . ' not found or has no ref_code.');
            return false;
        }

        // Add the current user's own purchase value and count to the totals
        $this->totalPurchaseValue += (float)$user['total_purchase_value'];
        $getTodayPurchase = $this->paymentModel->getUserTotal($user['id']);
        
        $this->todaysTeamVolume += (float)$getTodayPurchase['today_total'];
        $this->totalTeamSize++;

        // var_dump($getTodayPurchase);

        // Start the recursive downline traversal
        $this->getDownlineRecursive($user['ref_code']);
        
        // Update the user's total_team_purchase and total_team_size values in the database.
        // NOTE: The `total_team_purchase` and `total_team_size` columns must exist in your `users` table.
        $data = [
            'total_team_purchase' => $this->totalPurchaseValue,
            'total_team_size' => $this->totalTeamSize,
            'todays_team_volume' => $this->todaysTeamVolume,
        ];
        // var_dump($data);exit();

        try {
            $return = $this->userModel->update($userId, $data);
            $ret = [
                'return' => $return,
                'total_team_purchase' => $this->totalPurchaseValue,
                'total_team_size' => $this->totalTeamSize,
                'todays_team_volume' => $this->todaysTeamVolume,
            ];
            return $ret;
            // return $this->userModel->update($userId, $data);
        } catch (DatabaseException $e) {
            // log_message('error', 'DownlineService: Database update failed for user ID ' . $userId . '. Error: ' . $e->getMessage());
            // return false;
            $return = $this->userModel->update($userId, $data);
            $ret = [
                'return' => false,
                'total_team_purchase' => 0,
                'total_team_size' => 0,
                'todays_team_volume' => 0,
            ];
            return $ret;
        }
    }

    /**
     * Recursively retrieves the entire downline for a given sponsor ID.
     * This is a private helper method that continues until it finds no more downline members.
     * It adds both purchase value and team size to the running totals.
     *
     * @param string $sponsorRefCode The ref_code of the upline user.
     * @return void
     */
    private function getDownlineRecursive(string $sponsorRefCode): void
    {
        // Find all users sponsored by the current user
        $downline = $this->userModel->where('sponsor_id', $sponsorRefCode)->findAll();

        if (empty($downline)) {
            // Base case: If no downline users are found, the recursion stops.
            return;
        }

        // Add the found users' purchase values and count to the totals and recurse for each of them
        foreach ($downline as $user) {
            $getTodayPurchase = $this->paymentModel->getUserTotal($user['id']);
            // $lastMonthPurchase = $this->paymentModel->getUserTotal($user['id']);
            $this->totalPurchaseValue += (float)$user['total_purchase_value'];
            $this->todaysTeamVolume += (float)$getTodayPurchase['today_total'];
            $this->totalTeamSize++;
            // Recursively call for the next level down
            $this->getDownlineRecursive($user['ref_code']);
        }
    }
}
