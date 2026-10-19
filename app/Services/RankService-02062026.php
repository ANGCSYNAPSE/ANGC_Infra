<?php

namespace App\Services;

use App\Models\RankModel;
use App\Models\UserModel;
use App\Models\RankUpgradeModel;

/**
 * Class RankService
 * Contains the business logic for calculating rank eligibility.
 */
class RankService
{
    protected $rankModel;
    protected $userModel;
    protected $rankUpgradeModel;

    public function __construct()
    {
        $this->rankModel = new RankModel();
        $this->userModel = new UserModel();
        $this->rankUpgradeModel = new RankUpgradeModel();
    }

    /**
     * Checks and upgrades a user's rank based on downline performance.
     * This method implements the 70/100 calculation rule.
     *
     * @param int $userId The user ID to check for eligibility.
     * @return bool True if an upgrade occurred, false otherwise.
     */
    public function checkAndUpgradeUserRank(int $userId): bool
    {
        // Get the user's current rank details.
        $userCurrentRank = $this->userModel->getUserRank($userId);
        if (!$userCurrentRank) {
            return false; // User not found.
        }
        // var_dump(($userCurrentRank)); exit();

        // Get the next rank's details.
        $nextRank = $this->rankModel->getNextRank($userCurrentRank['rank_value']);
        // var_dump(($nextRank)); exit();
        if (!$nextRank) {
            return false; // User is already at the highest rank.
        }

        // Get the direct downline members.
        $downlineMembers = $this->userModel->getDirectDownlineMembers($userId);
        var_dump(($downlineMembers)); 
        if (empty($downlineMembers)) {
            return false; // No downline, no upgrade.
        }

        // Calculate the total business value for each downline team.
        $teamTotals = [];
        $totalSumOfAllTeams = 0;
        foreach ($downlineMembers as $member) {
            // Note: We use your existing getDownlineTeamTotal method.
            $teamTotal = $this->userModel->getDownlineTeamTotal($member['id']);
            $teamTotals[] = $teamTotal;
            $totalSumOfAllTeams += $teamTotal;
        }

        // Apply the 70/100 rule.
        $highestTeamTotal = !empty($teamTotals) ? max($teamTotals) : 0;
        $totalOfOtherTeams = $totalSumOfAllTeams - $highestTeamTotal;
        $calculatedTotal = (0.70 * $highestTeamTotal) + $totalOfOtherTeams;

        // --- NEW FILE LOGGING LOGIC STARTS HERE ---

        // Generate a unique filename using microtime for higher precision.
        $filename = 'rank_data_' . microtime(true) . '.txt';

        // Create the full file path. WRITEPATH is a CodeIgniter constant.
        $filePath = WRITEPATH . 'logs/' . $filename;
        // $filePath = WRITEPATH . '/' . $filename;

        // Format the data to be written to the file.
        $logEntry = "User ID: {$userId}" . PHP_EOL;
        $logEntry .= "  Highest Team Total: $" . number_format($highestTeamTotal, 2) . PHP_EOL;
        $logEntry .= "  Other Teams Total: $" . number_format($totalOfOtherTeams, 2) . PHP_EOL;
        $logEntry .= "---------------------------------------" . PHP_EOL;
        // Use file_put_contents to write the data.
        if (file_put_contents($filePath, $logEntry) === false) {
            // Echo an error message for debugging
            echo "Error: Failed to write rank data to " . $filePath;
            // Optionally, return false to indicate failure.
            return false;
        }

        // Check if the calculated total is sufficient for the next rank.
        if ($calculatedTotal >= $nextRank['rank_inr_value']) {
            // User is eligible, perform the upgrade.
            $upgradeData = [
                'user_id' => $userId,
                'previous_rank_id' => $userCurrentRank['rank_id'],
                'new_rank_id' => $nextRank['rank_id'],
                'rewards' => $nextRank['rewards'],
                'reward_pic' => $nextRank['reward_pic'],
            ];

            // Insert upgrade log and update user's rank.
            $upgradeSuccess = $this->rankUpgradeModel->insertRankUpgrade($upgradeData);
            $updateSuccess = $this->userModel->updateRank($userId, $nextRank['rank_id']);
            
            return $upgradeSuccess && $updateSuccess;
        }

        return false; // Not eligible for upgrade.
    }
}
