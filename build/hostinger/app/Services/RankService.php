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
     * Checks and upgrades a user's rank based on their Total Team volume.
     *
     * Upgrade rule: the user's Total Team volume (the combined business volume
     * of their entire downline) is compared against each rank's `rank_inr_value`
     * threshold. Whenever the team volume meets or exceeds the next rank's
     * threshold, the user is promoted to that rank. A single large jump in
     * volume can therefore advance the user through several ranks in one pass.
     *
     * The previous 70/30 power-leg formula has been removed.
     *
     * Rewards are recorded as "NA" so the upgrade never generates reward income.
     *
     * @param int $userId The user ID to check for eligibility.
     * @return bool True if at least one upgrade occurred, false otherwise.
     */
    public function checkAndUpgradeUserRank(int $userId): bool
    {
        // Get the user's current rank details.
        $userCurrentRank = $this->userModel->getUserRank($userId);
        if (!$userCurrentRank) {
            return false; // User not found.
        }

        // Total Team volume = combined business volume of the user's entire
        // downline (recursive sum of all approved downline payments).
        $totalTeamVolume = $this->userModel->getDownlineTeamTotal($userId);

        $upgraded         = false;
        $currentRankId    = (int) $userCurrentRank['rank_id'];
        $currentRankValue = (float) $userCurrentRank['rank_value'];

        // Promote through every rank whose INR threshold the team volume now meets.
        while (true) {
            $nextRank = $this->rankModel->getNextRank($currentRankValue);
            if (!$nextRank) {
                break; // Already at the highest rank.
            }

            // Stop as soon as the team volume is below the next threshold.
            if ($totalTeamVolume < (float) $nextRank['rank_inr_value']) {
                break;
            }

            // Eligible — record the upgrade. Rewards are "NA" by design, so no
            // reward income is created for this upgrade.
            $upgradeData = [
                'user_id'          => $userId,
                'previous_rank_id' => $currentRankId,
                'new_rank_id'      => $nextRank['rank_id'],
                'rewards'          => 'NA',
                'reward_pic'       => null,
                'upgrade_mode'     => 'Auto',
                'comments'         => 'Auto upgrade on Total Team volume of ' . number_format($totalTeamVolume, 2),
            ];

            $this->rankUpgradeModel->insertRankUpgrade($upgradeData);
            $this->userModel->updateRank($userId, $nextRank['rank_id']);

            $upgraded         = true;
            $currentRankId    = (int) $nextRank['rank_id'];
            $currentRankValue = (float) $nextRank['rank_value'];
        }

        return $upgraded;
    }
}
