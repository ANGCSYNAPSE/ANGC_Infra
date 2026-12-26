<?php

namespace App\Controllers;

use App\Models\RankModel;
use App\Models\ProjectModel;
use App\Models\UserModel;
use App\Models\IncomeModel;
use App\Models\RankUpgradeModel;
use CodeIgniter\Controller;



class RankController extends Controller
{

    protected $userModel;
    protected $rankModel;
    protected $incomeModel;
    protected $rankUpgradeModel;

    // The constructor initializes the models
    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->rankModel = new RankModel();
        $this->incomeModel = new IncomeModel();
        $this->rankUpgradeModel = new RankUpgradeModel();
    }

    /**
     * Display a list of all ranks.
     */
    public function index()
    {
        $rankModel = new RankModel();
        $projectModel = new ProjectModel();
        $data['projects'] = [];
        $data['ranks'] = $rankModel->findAllWithProject();
        return view('ranks/view', $data); 
    }

    /**
     * Show the form to create a new rank.
     */
    public function create()
    {
        $data['projects'] = [];
        return view('ranks/form', $data);
    }

    /**
     * Save a new rank to the database.
     */
    public function store()
    {
        helper('file');
        helper('form');
        helper('text');

        if (!$this->validate(['rank_name' => 'required|max_length[100]', 'rank_value' => 'required|numeric'])) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }
        $rankModel = new RankModel();
        $data = [
            'project_id' => $this->canonicalProjectId(), // single global ladder
            'rank_name' => $this->request->getPost('rank_name'),
            'rank_value' => $this->request->getPost('rank_value'),
            'rank_inr_value' => $this->request->getPost('rank_inr_value'),
            'weekleg_min_value' => $this->request->getPost('weekleg_min_value'),
            'award_in_inr' => $this->request->getPost('award_in_inr'),
            'rewards' => $this->request->getPost('rewards'),
        ];

        //  If reward_pic is uploaded, process it here
        // save it to public/uploads folder
        // then save the location in the ranks table
        $file = $this->request->getFile('reward_pic');
        if(!empty($file)){
            // $integration = new Integration();
            $allow = ['jpeg','jpg','gif','bmp','png', 'avif', 'webp'];
            $pathRet = '';
            $ext =  $file ? $file->getExtension() : '';
            if (in_array(strtolower($ext), $allow)) {
                if ($file->isValid()) {
                    // Absolute destination, root-relative stored path. The old
                    // relative 'public/uploads/' resolved against the working
                    // directory (FCPATH, itself public/), so the file landed in
                    // public/public/uploads/ under a path no URL could reach.
                    helper('upload');
                    $rename = $file->getRandomName();
                    $file->move(FCPATH . 'uploads', $rename);
                    $pathRet = stored_upload_path($rename);
                }
            }
            if(!empty($pathRet)){
                $data['reward_pic'] = $pathRet;
   
            }
        }

        // var_dump($data);exit();
        $rankModel->insert($data);
        return redirect()->to(base_url('ranks'))->with('success', 'Rank created successfully.');
    }

    /**
     * Show the form to edit an existing rank.
     * @param int $id The ID of the rank to edit.
     */
    public function edit($id = null)
    {
        $rankModel = new RankModel();
        $data['projects'] = [];
        $data['rank'] = $rankModel->find($id);

        if (empty($data['rank'])) {
            // Handle case where rank is not found
            return redirect()->to(base_url('ranks'))->with('error', 'Rank not found.');
        }

        return view('ranks/form', $data);
    }

    /**
     * Update an existing rank in the database.
     * @param int $id The ID of the rank to update.
     */
    public function update($id = null)
    {
        $rankModel = new RankModel();
        $data = [
            'rank_name' => $this->request->getPost('rank_name'),
            'rank_value' => $this->request->getPost('rank_value'),
            'rank_inr_value' => $this->request->getPost('rank_inr_value'),
            'weekleg_min_value' => $this->request->getPost('weekleg_min_value'),
            'award_in_inr' => $this->request->getPost('award_in_inr'),
            'rewards' => $this->request->getPost('rewards'),
        ];

        $file = $this->request->getFile('reward_pic');
        if(!empty($file)){
            // $integration = new Integration();
            $allow = ['jpeg','jpg','gif','bmp','png', 'avif', 'webp'];
            $pathRet = '';
            $ext =  $file ? $file->getExtension() : '';
            if (in_array(strtolower($ext), $allow)) {
                if ($file->isValid()) {
                    // Absolute destination, root-relative stored path. The old
                    // relative 'public/uploads/' resolved against the working
                    // directory (FCPATH, itself public/), so the file landed in
                    // public/public/uploads/ under a path no URL could reach.
                    helper('upload');
                    $rename = $file->getRandomName();
                    $file->move(FCPATH . 'uploads', $rename);
                    $pathRet = stored_upload_path($rename);
                }
            }
            if(!empty($pathRet)){
                $data['reward_pic'] = $pathRet;

                
            }
        }

        $rankModel->update($id, $data);
        return redirect()->to(base_url('ranks'))->with('success', 'Rank updated successfully.');
    }

    /**
     * Delete a rank from the database.
     * @param int $id The ID of the rank to delete.
     */
    public function delete($id = null)
    {
        $model = new RankModel();
        $model->delete($id);
        return redirect()->to(base_url('ranks'))->with('success', 'Rank deleted successfully.');
    }

    /**
     * Handles the manual rank upgrade process for a user.
     * This method assumes you've received the user ID and new rank ID
     * from a form submission or an API request.
     * * @param int $userId The ID of the user to be upgraded.
     * @param int $newRankId The ID of the rank to upgrade to.
     */
    

    /**
     * Handles the manual rank upgrade process for a user.
     * This method assumes you've received the user ID and new rank ID
     * from a form submission or an API request.
     * * @param int $userId The ID of the user to be upgraded.
     * @param int $newRankId The ID of the rank to upgrade to.
     */
    /**
     * The canonical (default) project whose rank ladder drives GLOBAL rank
     * progression. Rank levels are shared across projects; only the payout %
     * differs per project. See MULTI_PROJECT_READINESS.md §9.1.
     */
    private function canonicalProjectId(): int
    {
        return (new RankModel())->canonicalProjectId();   // one ladder for every project
    }

    public function manualRankUpgrade($userId, $newRankId)
    {
        
        // 1. Get the current user data to find their current rank
        $user = $this->userModel->getUserById($userId);
        
        // Check if user exists
        if (!$user) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'User not found.']);
        }

        $previousRankId = $user['rank_id'];
        
        // Check for an existing record with the same rank IDs, regardless of mode
        $existingRecord = $this->rankUpgradeModel
            ->where('user_id', $userId)
            ->where('previous_rank_id', $previousRankId)
            ->where('new_rank_id', $newRankId)
            ->first();

        // If a record exists, skip the process
        if ($existingRecord) {
            return $this->response->setJSON(['status' => 'info', 'message' => 'Rank upgrade rule already exists. No new record created.']);
        }

        // If no record exists, proceed with the upgrade
        // 2. Fetch all ranks, ordered by rank_id to process them sequentially.
        // PHASE 2 (P2-3): scoped to the canonical (default) project's ladder.
        // `ranks` now holds one ladder per project, so an unscoped fetch would
        // treat another project's rank_ids as intermediate levels in the
        // "$rank_id > previous && <= new" sweep below and log bogus upgrades.
        $canonicalProjectId = $this->canonicalProjectId();
        $allRanks = $this->rankModel
            ->where('project_id', $canonicalProjectId)
            ->orderBy('rank_id', 'ASC')
            ->findAll();

        // 3. Find the previous and new rank details
        $previousRank = null;
        $newRank = null;
        $ranksToUpgrade = [];

        foreach ($allRanks as $rank) {
            if ($rank['rank_id'] == $previousRankId) {
                $previousRank = $rank;
            }
            if ($rank['rank_id'] == $newRankId) {
                $newRank = $rank;
            }
            // Collect all ranks to be upgraded, including skipped ones
            if ($rank['rank_id'] > $previousRankId && $rank['rank_id'] <= $newRankId) {
                $ranksToUpgrade[] = $rank;
            }
        }

        // Sanity check
        if (!$newRank) {
             return $this->response->setJSON(['status' => 'error', 'message' => 'New rank not found.']);
        }
        if ($previousRankId >= $newRankId) {
             return $this->response->setJSON(['status' => 'error', 'message' => 'User\'s current rank is already equal to or higher than the new rank.']);
        }

        // 4. Log each rank upgrade into the `rank_upgrades` table
        foreach ($ranksToUpgrade as $rank) {
            $data = [
                'user_id' => $userId,
                'previous_rank_id' => $previousRankId,
                'new_rank_id' => $rank['rank_id'],
                'rewards' => $rank['rewards'],
                'reward_pic' => $rank['reward_pic'],
                'upgraded_by' => 1, // Assuming admin user ID is 1
                'comments' => 'Manual Rank Upgrade',
                'upgrade_mode' => 'Manual' // Setting the new column value
            ];
            $this->rankUpgradeModel->save($data);
        }

        // 5. Update the user's rank in the `users` table
        if ($this->userModel->updateRank($userId, $newRankId)) {
            (new \App\Services\RankNotifier())->upgraded($userId, $newRankId, (int) session()->get('user_id'));
        }
        
        return $this->response->setJSON(['status' => 'success', 'message' => 'Rank Manually upgraded successfully.']);
    }

    /**
     * This function performs the automatic rank upgrade logic.
     * It iterates through users and updates their rank if conditions are met.
     *
     * @return mixed A Array Response response indicating the status and results of the process.
     */
    public function runAutoUpgrade()
    {
        // TODO: Implement a check here to ensure only authorized users (e.g., Admin)
        // can access this function to prevent unauthorized rank modifications.
        // Check for each rank achieved by each user and make it available.
        // IF the rank is already available, No change required, 
        // Else make it available and add entry to income table 
        // Example: if (!in_array($this->session->get('role'), ['admin'])) { return $this->failUnauthorized(); }
        // 
        // if (!in_array($this->session->get('role'), ['admin'])) { return $this->failUnauthorized(); }

        $userModel = new UserModel();
        $rankModel = new RankModel();
        $rankUpgradeModel = new RankUpgradeModel();

        // Order by rank_value (seniority), NOT rank_id — the 'starter' rank has
        // the highest rank_id but the lowest value, so rank_id ordering would push
        // top-rank users into it. rank_value ordering places starter at the bottom.
        // PHASE 2 (P2-3): rank PROGRESSION is global (one INR ladder on volume
        // combined across projects); only the payout % is per project. So the
        // progression ladder is the canonical project's, never all of them.
        $canonicalProjectId = $this->canonicalProjectId();
        $allRanks = $rankModel
            ->where('project_id', $canonicalProjectId)
            ->orderBy('rank_value', 'asc')
            ->findAll();

        if (empty($allRanks)) {
            $returnData = ['message' => 'No ranks found in the database. Aborting.'];
            return $returnData;
            // return $this->fail('No ranks found in the database. Aborting.', 404);
        }

        // Fetch all active users who are not Admin
        $users = $userModel
            ->where('role_id !=', 1)        //Admin by default
            ->where('status', 'active')
            ->where('verified >=', '3')     //User is Paid User
            ->where('verified !=', '5')     //User is not Rejected or Blocked
            ->where('verified !=', '11')     //User is waiting for payment confirmation
            // ->where('id', '4')     //User is waiting for payment confirmation
            ->orderBy('id', 'ASC')
            ->findAll();

        if (empty($users)) {
            $returnData = ['message' => 'No active users to process.'];
            return $returnData;
        }

        $upgradedCount = 0;
        $processedUserIds = [];
        $achievedRankId = 0;
        

        foreach ($users as $user) {
            $userId = $user['id'];
            $currentRankId = $user['rank_id'];
            // Team volume = total sales by this member AND their downline.
            // Same rule as the nightly sweep — see RankModel::qualifiesFor().
            $teamVolume = (float)($user['total_team_purchase'] ?? 0);
            foreach ($allRanks as $all){
                // var_dump($all->weekleg_min_value); printf('<br/>');
                if (\App\Models\RankModel::qualifiesFor($teamVolume, $all)) {
                    // printf('YES :- '.$all->rank_id);
                    // printf('<br/>');
                    $achievedRankId = $all->rank_id;
                } else {
                    break;
                }
            }
            // Find the current rank's index in the sorted ranks array. A member's
            // rank_id may belong to ANY project's ladder (levels are global), so
            // map it onto the canonical ladder first.
            $canonicalRank    = $rankModel->rowForProject((int) $currentRankId, $canonicalProjectId);
            $currentRankIndex = $canonicalRank
                ? array_search((int) $canonicalRank->rank_id, array_column($allRanks, 'rank_id'))
                : false;
            // 
            // If the user's rank is not found, skip them. This could be a new user.
            if ($currentRankIndex === false) {
                log_message('warning', "User ID {$userId} has no valid rank. Skipping.");
                continue;
            }

            // Loop to check for a chain of upgrades (e.g., User -> Marketer -> Leader)
            while (true) {
                $nextRankIndex = $currentRankIndex + 1;
                
                // Check if there is a next rank
                if (!isset($allRanks[$nextRankIndex])) {
                    break;
                }
                
                $nextRank = $allRanks[$nextRankIndex];
                $nextRankINRValue = (int)$nextRank->rank_inr_value;
                $nextRankAwardValue = (int)$nextRank->award_in_inr;


                // Check the core upgrade condition
                // UPGRADE ONLY — never walks a member back down.
                if (\App\Models\RankModel::qualifiesFor($teamVolume, $nextRank)) {
                    
                    $previousRankId = $currentRankId;
                    $newRankId = $nextRank->rank_id;
                    $rewards = $nextRank->rewards;
                    $rewardPic = $nextRank->reward_pic;

                    // Update the user's rank in USER's Table
                    $updateSuccess = $userModel->updateRank($userId, $newRankId);

                    if ($updateSuccess) {
                        (new \App\Services\RankNotifier())->upgraded($userId, $newRankId, $userId);
                        // Check for an existing record for this rank path, regardless of its mode
                        $existingRecord = $this->rankUpgradeModel
                            ->where('user_id', $userId)
                            ->where('previous_rank_id', $previousRankId)
                            ->where('new_rank_id', $newRankId)
                            ->first();

                        if ($existingRecord) {
                            // If a manual record exists, update its mode to 'Auto'.
                            if ($existingRecord['upgrade_mode'] == 'Manual') {                         //IF Rank was earlier Upgraded by Admin Manually
                                $result = $this->rankUpgradeModel->update($existingRecord['id'], ['upgrade_mode' => 'Auto']);
                                if($result){
                                    $incomeData = [
                                        'id_user' => $userId,
                                        'project_id' => $canonicalProjectId, // P2-4: rank rewards are earned on volume combined across projects.
                                        'income_type' => 'reward',
                                        'income_details' => json_encode([
                                                                'reward_id' => $newRankId,
                                                                'source_user_id' => $userId,
                                                                'rank_differential' => $currentRankId
                                                            ]),
                                        'income_amount' => $nextRankAwardValue,
                                        'status' => 'onhold'
                                    ];
                                    $this->incomeModel->save($incomeData);      //Add Reward value to income table for existing (Manually Granted) Reward, on achieving required 70:30 ratio

                                }
                            }
                            // If an 'Auto' record already exists, do nothing (skip logging).
                            log_message('info', "Skipping auto upgrade log for user ID {$userId} to rank {$newRankId}. Record already exists with mode: {$existingRecord['upgrade_mode']}.");
                        } else {
                            // If no record exists, log the upgrade as a new automatic record.
                            $logData = [
                                'user_id' => $userId,
                                'previous_rank_id' => $previousRankId,
                                'new_rank_id' => $newRankId,
                                'rewards' => $rewards,
                                'reward_pic' => $rewardPic,
                                'upgraded_by' => $userId, // User ID is used as the 'upgraded_by' in auto mode
                                'upgrade_mode' => 'Auto',
                                'comments' => "Auto upgrade on team volume: {$teamVolume}"
                            ];
                            $result = $this->rankUpgradeModel->insert($logData);
                            if($result){
                                $incomeData = [
                                    'id_user' => $userId,
                                    'project_id' => $canonicalProjectId, // P2-4: rank rewards are earned on volume combined across projects.
                                    'income_type' => 'reward',
                                    'income_details' => json_encode([
                                                            'reward_id' => $newRankId,
                                                            'source_user_id' => $userId,
                                                            'rank_differential' => $currentRankId
                                                        ]),
                                    'income_amount' => $nextRankAwardValue,
                                    'status' => 'onhold'
                                ];
                                $this->incomeModel->save($incomeData);  //Add Reward value to income table for newely achieved reward

                            }
                        }
                        
                        $upgradedCount++;
                        // Continue checking for the next rank in the while loop
                        $currentRankId = $newRankId;
                        $currentRankIndex = $nextRankIndex;
                    } else {
                        log_message('error', "Failed to update rank for user ID {$userId}");
                        break;
                    }
                } else {
                    // Condition not met for the next rank, so stop for this user
                    break;
                }
            }
            //Check all previous Awards and mark them Auto (If not already marked) and Add income to income table
            //1. Get Last record in  Rank Upgrade Table for the user    
            $existingRecords = $this->rankUpgradeModel
                ->where('user_id', $userId)
                ->orderBy('id', 'DESC')
                ->findAll();
            // var_dump($achievedRankId);exit();
            foreach ($existingRecords as $er) {
                if (((int)$er['new_rank_id'] <= (int)$achievedRankId) && ($er['upgrade_mode'] == 'Manual')) {
                    // Fetch reward data from ranks table
                    $ranks = $rankModel->where('rank_id', $er['new_rank_id'])->first();
                    //Update it to Auto and add record in Income table
                    $result = $this->rankUpgradeModel->update($er['id'], ['upgrade_mode' => 'Auto']);
                    if($result){
                        $incomeData = [
                            'id_user' => $userId,
                            'project_id' => $canonicalProjectId, // P2-4: rank rewards are earned on volume combined across projects.
                            'income_type' => 'reward',
                            'income_details' => json_encode([
                                                    'reward_id' => $ranks->rank_id,
                                                    'source_user_id' => $userId,
                                                    'rank_differential' => $er['new_rank_id']
                                                ]),
                            'income_amount' => $ranks->award_in_inr,
                            'status' => 'onhold'
                        ];
                        $this->incomeModel->save($incomeData);      //Add Reward value to income table for existing (Manually Granted) Reward, on achieving required 70:30 ratio

                    }
                    
                }
            }

            $processedUserIds[] = $userId;
        }
        $returnData = [
            'message' => 'Automatic rank upgrade process completed.',
            'upgraded_users_count' => $upgradedCount,
            'processed_users' => $processedUserIds
        ];

        // return $returnData;
        return view('admin/updateranks');
    }

    /**
     * Handles the manual rank downgrade process for a user.
     * @param int $userId The ID of the user to be downgraded.
     * @param int $newRankId The ID of the rank to downgrade to.
     */
    public function manualRankDowngrade($userId, $newRankId)
    {
        // Get the current user data to find their current rank
        $user = $this->userModel->getUserById($userId);
        
        // Check if user exists
        if (!$user) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'User not found.']);
        }

        $previousRankId = $user['rank_id'];

        // Sanity check: Ensure the new rank is a downgrade
        if ($newRankId >= $previousRankId) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'The new rank must be lower than the user\'s current rank to perform a downgrade.']);
        }

        // Check for an existing record with the same rank IDs.
        $existingRecord = $this->rankUpgradeModel
            ->where('user_id', $userId)
            ->where('previous_rank_id', $previousRankId)
            ->where('new_rank_id', $newRankId)
            ->first();

        // If a record already exists, skip adding a new one.
        if ($existingRecord) {
            return $this->response->setJSON(['status' => 'info', 'message' => 'A rank change record for this transition already exists. No new record created.']);
        }

        // Get the rank details for the new rank
        $newRank = $this->rankModel->find($newRankId);
        if (!$newRank) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'New rank not found.']);
        }

        // Log the rank downgrade into the `rank_upgrades` table
        $data = [
            'user_id' => $userId,
            'previous_rank_id' => $previousRankId,
            'new_rank_id' => $newRankId,
            'rewards' => 'N/A', // Downgrades typically don't have new rewards
            'reward_pic' => 'N/A', // Downgrades typically don't have new rewards
            'upgraded_by' => 1, // Assuming admin user ID is 1
            'comments' => 'Manual Rank Downgrade',
            'upgrade_mode' => 'Manual' // Setting the new column value
        ];
        $this->rankUpgradeModel->save($data);

        // Update the user's rank in the `users` table
        $this->userModel->updateRank($userId, $newRankId);
        
        return $this->response->setJSON(['status' => 'success', 'message' => 'Rank downgrade completed successfully.']);
    }
}
