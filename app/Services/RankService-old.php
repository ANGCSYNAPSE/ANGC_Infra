<?php

namespace App\Services;

use App\Models\UserModel;
use App\Models\RankModel;

/**
 * A service class to handle the core logic of checking and upgrading a user's rank.
 * This keeps the controller clean and the business logic reusable.
 */
class RankService
{
    /**
     * @var Users_model The user model instance.
     */
    protected $usersModel;

    /**
     * @var Ranks_model The ranks model instance.
     */
    protected $ranksModel;

    /**
     * Constructor to inject the required models.
     */
    public function __construct()
    {
        $this->usersModel = new UserModel();
        $this->ranksModel = new RankModel();
    }

    /**
     * Calculates and performs a rank upgrade for a given user if they are eligible.
     * Ranks can only be upgraded, never downgraded.
     *
     * @param int $userId The ID of the user to check for rank eligibility.
     * @return bool Returns true on a successful upgrade, false otherwise.
     */
    public function calculateRankUpgrade(int $userId): bool
    {
        // 1. Fetch the user's current data, including their rank.
        $currentUser = $this->usersModel->find($userId);
        if (!$currentUser) {
            log_message('error', "User ID not found: $userId");
            return false;
        }

        // 2. Determine the next possible rank based on the current rank.
        // Assuming your 'ranks' table has an 'order' column or similar for sequencing.
        $currentRankOrder = $currentUser->rank_order; // Assuming this column exists
        $nextRank = $this->ranksModel
                         ->where('rank_order >', $currentRankOrder)
                         ->orderBy('rank_order', 'asc')
                         ->first();

        // If there is no higher rank, the user is already at the top.
        if (!$nextRank) {
            log_message('info', "User ID: $userId is already at the highest rank.");
            return false;
        }
        
        // 3. Find all direct downlines for the current user.
        $downlines = $this->usersModel
                          ->where('parent_id', $userId)
                          ->findAll();

        // If no downlines exist, no rank upgrade is possible.
        if (empty($downlines)) {
            return false;
        }

        $downlineTotals = [];
        $highestGrossing = 0;

        // 4. Calculate the team total for each direct downline.
        // NOTE: This assumes a method like `getDownlineTeamTotal` exists in your usersModel.
        // This method should recursively or efficiently sum the business volume of an entire team.
        foreach ($downlines as $downline) {
            // $total = $this->usersModel->getDownlineTeamTotal($downline->id);
            $total = $this->usersModel->getUserDownlineTotal($downline->id);
            $downlineTotals[$downline->id] = $total;
            
            // Keep track of the highest grossing downline total.
            if ($total > $highestGrossing) {
                $highestGrossing = $total;
            }
        }

        // 5. Take 70% of the highest grossing downline's total.
        $seventyPercentHighest = $highestGrossing * 0.70;

        // 6. Sum the totals of all other downlines.
        $sumOfOthers = 0;
        foreach ($downlineTotals as $downlineId => $total) {
            // Find the highest grossing downline's ID to exclude it from the sum.
            if ($total < $highestGrossing || ($total === $highestGrossing && count(array_keys($downlineTotals, $highestGrossing, true)) > 1)) {
                $sumOfOthers += $total;
            }
        }
        
        // 7. Add the values from step 5 and 6 to get the final eligibility score.
        $eligibilityTotal = $seventyPercentHighest + $sumOfOthers;

        // 8. Check if the user is eligible for the upgrade.
        // Compare the calculated total against the 'rank_inr_value' of the next rank.
        if ($eligibilityTotal >= $nextRank->rank_inr_value) {
            // 9. If eligible, upgrade the user's rank.
            $data = [
                'rank_id' => $nextRank->id,
                'rank_order' => $nextRank->rank_order,
                'rank_updated_at' => date('Y-m-d H:i:s'),
            ];
            
            $this->usersModel->update($userId, $data);
            log_message('info', "User ID: $userId upgraded to Rank: {$nextRank->rank_name}");
            return true;
        }

        // No upgrade possible, return false.
        log_message('info', "User ID: $userId not eligible for rank upgrade. Eligibility total: $eligibilityTotal");
        return false;
    }
}