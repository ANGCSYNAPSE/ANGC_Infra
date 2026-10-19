<?php // app/Controllers/UserController.php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\UserDataTableModel;
use App\Models\RoleModel;
use App\Models\RankModel;
use App\Models\RankUpgradeModel;
use App\Models\ActivityLogModel;
use App\Services\RankService;

class UserController extends BaseController
{

    /**
     * @var RankService The service to handle rank updates.
     */
    protected $rankService;
    protected $userModel;
    protected $userDataModel;
    protected $roleModel;
    protected $rankModel;
    protected $rankUpgradeModel;
    protected $activityLogModel;



    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->userDataModel = new UserDataTableModel();
        $this->roleModel = new RoleModel();
        $this->rankService = new RankService();
        $this->rankModel = new RankModel();
        $this->rankUpgradeModel = new RankUpgradeModel();
        $this->activityLogModel = new activityLogModel();
    }

    /**
     * Lists all users.
     */
    public function index()
    {
        $data = [
            'title' => 'Manage Users',
            'users' => $this->userModel->getUsersWithRoles(),
        ];
        return view('users/index', $data);
    }

    /**
     * Displays the form to create a new user.
     */
    public function create()
    {
        $data = [
            'title' => 'Add New User',
            'roles' => $this->roleModel->findAll(),
            'validation' => \Config\Services::validation(),
            'user' => null // For a blank form
        ];
        return view('users/form', $data);
    }

    /**
     * Stores a new user in the database.
     */
    public function store()
    {
        $rules = [
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'first_name' => 'required|min_length[2]|max_length[100]',
            'last_name' => 'permit_empty|max_length[100]',
            'role_id' => 'required|integer|is_not_unique[roles.id]',
            'status' => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $this->userModel->save([
            'email' => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'first_name' => $this->request->getPost('first_name'),
            'last_name' => $this->request->getPost('last_name'),
            'role_id' => $this->request->getPost('role_id'),
            'status' => $this->request->getPost('status'),
        ]);

        $this->session->setFlashdata('success', 'User added successfully.');
        return redirect()->to('/users');
    }

    /**
     * Displays the form to edit an existing user.
     * @param int $id User ID
     */
    public function edit(int $id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            $this->session->setFlashdata('error', 'User not found.');
            return redirect()->to('/users');
        }

        $data = [
            'title' => 'Edit User',
            'user' => $user,
            'roles' => $this->roleModel->findAll(),
            'validation' => \Config\Services::validation()
        ];
        return view('users/form', $data);
    }

    /**
     * Updates an existing user in the database.
     * @param int $id User ID
     */
    public function update(int $id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            $this->session->setFlashdata('error', 'User not found.');
            return redirect()->to('/users');
        }

        // Rules for update, email unique check needs to exclude current user's ID
        $rules = [
            'email' => "required|valid_email|is_unique[users.email,id,{$id}]",
            'password' => 'permit_empty|min_length[6]', // Password optional on update
            'first_name' => 'required|min_length[2]|max_length[100]',
            'last_name' => 'permit_empty|max_length[100]',
            'role_id' => 'required|integer|is_not_unique[roles.id]',
            'status' => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $userData = [
            'email' => $this->request->getPost('email'),
            'first_name' => $this->request->getPost('first_name'),
            'last_name' => $this->request->getPost('last_name'),
            'role_id' => $this->request->getPost('role_id'),
            'status' => $this->request->getPost('status'),
        ];

        // Only update password if provided
        if (!empty($this->request->getPost('password'))) {
            $userData['password'] = $this->request->getPost('password');
        }

        $this->userModel->update($id, $userData);

        $this->session->setFlashdata('success', 'User updated successfully.');
        return redirect()->to('/users');
    }

    /**
     * Deletes a user from the database.
     * @param int $id User ID
     */
    public function delete(int $id)
    {
        // Prevent deleting the currently logged-in user
        if ($id == $this->session->get('user_id')) {
            $this->session->setFlashdata('error', 'You cannot delete your own account.');
            return redirect()->to('/users');
        }

        $user = $this->userModel->find($id);
        if (!$user) {
            $this->session->setFlashdata('error', 'User not found.');
            return redirect()->to('/users');
        }

        $this->userModel->delete($id);
        $this->session->setFlashdata('success', 'User deleted successfully.');
        return redirect()->to('/users');
    }

    /**
     * List All Users in a Datatable
     */
    public function list(){
        $userData = $this->userModel->findAll();
        
        // Pass CSRF token and hash to the view
        $data = [
            'csrf_token' => csrf_token(),
            'csrf_hash'  => csrf_hash(),
            'userswithpp' => $userData
        ];
        return view('users/list', $data);

    }

    /**
     * List All Verified Users in a Datatable
     */
    public function vlist(){
        // Pass CSRF token and hash to the view
        $data = [
            'csrf_token' => csrf_token(),
            'csrf_hash'  => csrf_hash()
        ];
        return view('users/verifiedlist', $data);

    }

    /**
     * List All Verified Users in a Datatable
     */
    public function pplistOld(){
        // Pass CSRF token and hash to the view
        $data = [
            'csrf_token' => csrf_token(),
            'csrf_hash'  => csrf_hash()
        ];
        return view('users/pendingpayments', $data);

    }

    /**
     * List All Verified Users with pending payment in a Datatable
     */
    public function pplist(){
        // $userData = $this->userModel
        //                 ->select('users.*, ranks.rank_name')
        //                 ->where('users.verified', '2')
        //                 ->where('users.status', 'active')
        //                 ->where('users.is_blocked_for_cn', 0)
        //                 ->join('ranks', 'users.rank_id = ranks.rank_id')
        //                 ->orderBy('users.updated_at', 'DESC')->findAll();

        $userData = $this->userModel
                    ->select('users.*, ranks.rank_name, TRIM(CONCAT_WS(" ", s.first_name, s.last_name)) AS sponsor_name, s.mobile AS sponsor_mobile')
                    ->join('ranks', 'users.rank_id = ranks.rank_id', 'left') 
                    ->join('users s', 'users.sponsor_id = s.ref_code', 'left')
                    ->where('users.verified', '2')
                    ->where('users.status', 'active')
                    ->where('users.is_blocked_for_cn', 0)
                    ->orderBy('users.updated_at', 'DESC')
                    ->findAll();
        
        // Pass CSRF token and hash to the view
        $data = [
            'csrf_token' => csrf_token(),
            'csrf_hash'  => csrf_hash(),
            'userswithpp' => $userData
        ];
        return view('users/pendingpayments', $data);

    }

    /**
     * List All Rejected Users in a Datatable
     */
    public function rlist(){
        // Pass CSRF token and hash to the view
        $data = [
            'csrf_token' => csrf_token(),
            'csrf_hash'  => csrf_hash()
        ];
        return view('users/rejectedlist', $data);

    }

    /**
     * List All Pending KYC Users in a Datatable
     */
    public function plist(){
        // Pass CSRF token and hash to the view
        $data = [
            'csrf_token' => csrf_token(),
            'csrf_hash'  => csrf_hash()
        ];
        return view('users/pendingkyclist', $data);

    }

    /**
     * List All Pending KYC Users in a Datatable
     */
    public function clist(){
        // Pass CSRF token and hash to the view
        $data = [
            'csrf_token' => csrf_token(),
            'csrf_hash'  => csrf_hash()
        ];
        return view('users/companylist', $data);

    }

    /**
     * Handles the AJAX request from DataTables.
     * Fetches and formats the data for the table.
     */
    public function getRecords()
    {
        // Use the model which is now configured for the 'users' table
        $userModel = new UserDataTableModel();
        
        // Get the total number of records
        $recordsTotal = $userModel->count_all();
        
        // Get the filtered records based on DataTables' request
        $recordsFiltered = $userModel->count_filtered();
        
        // Get the data to display on the current page
        $records = $userModel->get_datatables();
        
        // Prepare the output array in the format DataTables expects
        $data = [];
        foreach ($records as $record) {
            $row = [];
            $row[] = esc($record->id);
            // Combine first_name and last_name for a single 'Name' column
            $row[] = esc($record->first_name . ' ' . $record->last_name);
            $row[] = esc($record->email);
            $row[] = esc($record->mobile);
            $row[] = esc($record->aadhar);
            $row[] = esc($record->pancard);
            $row[] = esc($record->aadharfimage);
            $row[] = esc($record->aadharbimage);
            $row[] = esc($record->panimage);
            // Format the status for display
            // $row[] = ucfirst(esc($record->status));
            $row[] = esc($record->verified);
            
            $data[] = $row;
        }

        $security = \Config\Services::security();
        $csrfHash = $security->getHash();
        $csrfTokenName = $security->getTokenName();

        $output = [
            'draw'            => intval($this->request->getPost('draw')),
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data,
            'newCsrfHash'     => $csrfHash, // Moved to the root level
            'csrfTokenName'   => $csrfTokenName, // Moved to the root level
        ];

        // // Final JSON response for DataTables
        // $output = [
        //     "draw"            => $this->request->getPost('draw'),
        //     "recordsTotal"    => $recordsTotal,
        //     "recordsFiltered" => $recordsFiltered,
        //     "data"            => $data,
        // ];

        return $this->response->setJSON($output);
    }

    /**
     * Handles the AJAX request from DataTables.
     * for Verified User.
     */
    public function getVRecords()
    {
        // Use the model which is now configured for the 'users' table
        $userModel = new UserDataTableModel();
        
        // Get the total number of records
        $recordsTotal = $userModel->count_vall();
        
        // Get the filtered records based on DataTables' request
        $recordsFiltered = $userModel->count_vfiltered();
        
        // Get the data to display on the current page
        $records = $userModel->get_vdatatables(); 
        // var_dump($records);exit();
        // Prepare the output array in the format DataTables expects
        $data = [];
        foreach ($records as $record) {
            if (esc($record->role_id) != 1 ){
                $row = [];
                $row[] = esc($record->id);
                // Combine first_name and last_name for a single 'Name' column
                $row[] = esc($record->first_name . ' ' . $record->last_name);
                $row[] = esc($record->email);
                $row[] = esc($record->mobile);
                $row[] = chunk_split(esc($record->aadhar), 4, ' ');
                $row[] = esc($record->pancard);
                $row[] = esc($record->aadharfimage);
                $row[] = esc($record->aadharbimage);
                $row[] = esc($record->panimage);
                // Format the status for display
                // $row[] = ucfirst(esc($record->status));
                $row[] = esc($record->verified);
                $row[] = esc($record->broker_investor);
                $row[] = esc($record->rank_name);
                
                $data[] = $row;
            }
            
        }

        

        $security = \Config\Services::security();
        $csrfHash = $security->getHash();
        $csrfTokenName = $security->getTokenName();

        $output = [
            'draw'            => intval($this->request->getPost('draw')),
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data,
            'newCsrfHash'     => $csrfHash, // Moved to the root level
            'csrfTokenName'   => $csrfTokenName, // Moved to the root level
        ];

        // var_dump(($output));exit();

        return $this->response->setJSON($output);
    }

    /**
     * Handles the AJAX request from DataTables.
     * for Verified User.
     */
    public function getPendingPaymentUsers()
    {
        // Use the model which is now configured for the 'users' table
        $userModel = new UserDataTableModel();
        
        // Get the total number of records
        $recordsTotal = $userModel->pp_count_all();
        
        // Get the filtered records based on DataTables' request
        $recordsFiltered = $userModel->pp_count_filtered();
        
        // Get the data to display on the current page
        $records = $userModel->pp_get_datatables(); 
        // var_dump($records);exit();
        // Prepare the output array in the format DataTables expects
        $data = [];
        foreach ($records as $record) {
            if (esc($record->role_id) != 1 ){
                $row = [];
                $row[] = esc($record->id);
                // Combine first_name and last_name for a single 'Name' column
                $row[] = esc($record->first_name . ' ' . $record->last_name);
                $row[] = esc($record->email);
                $row[] = esc($record->mobile);
                $row[] = chunk_split(esc($record->aadhar), 4, ' ');
                $row[] = esc($record->pancard);
                $row[] = esc($record->aadharfimage);
                $row[] = esc($record->aadharbimage);
                $row[] = esc($record->panimage);
                // Format the status for display
                // $row[] = ucfirst(esc($record->status));
                $row[] = esc($record->verified);
                $row[] = esc($record->broker_investor);
                $row[] = esc($record->rank_name);
                
                $data[] = $row;
            }
            
        }

        

        $security = \Config\Services::security();
        $csrfHash = $security->getHash();
        $csrfTokenName = $security->getTokenName();

        $output = [
            'draw'            => intval($this->request->getPost('draw')),
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data,
            'newCsrfHash'     => $csrfHash, // Moved to the root level
            'csrfTokenName'   => $csrfTokenName, // Moved to the root level
        ];

        // var_dump(($output));exit();

        return $this->response->setJSON($output);
    }

    /**
     * Handles the AJAX request from DataTables.
     * For Rejected Users.
     */
    public function getRejRecords()
    {
        $userModel = new UserDataTableModel();

        // Counts still use model (keeps filtering logic intact)
        $recordsTotal    = $userModel->count_rall();
        $recordsFiltered = $userModel->count_rfiltered();

        // Re-fetch with sponsor JOIN so we get sponsor name/email/mobile
        $db      = \Config\Database::connect();
        $builder = $db->table('users u');
        $builder->select('u.id, u.first_name, u.last_name, u.email, u.mobile,
                          u.aadhar, u.pancard, u.aadharfimage, u.aadharbimage, u.panimage,
                          u.verified, u.broker_investor,
                          TRIM(CONCAT_WS(\' \', s.first_name, s.last_name)) AS sponsor_name,
                          s.email  AS sponsor_email,
                          s.mobile AS sponsor_mobile');
        $builder->join('users s', 'u.sponsor_id = s.ref_code', 'left');
        $builder->where('u.verified', 5);
        $records = $builder->get()->getResultObject();

        $data = [];
        foreach ($records as $record) {
            $row   = [];
            $row[] = esc($record->id);                                       // 0
            $row[] = esc($record->first_name . ' ' . $record->last_name);  // 1  user name
            $row[] = esc($record->email);                                    // 2  user email
            $row[] = esc($record->mobile);                                   // 3  user mobile
            $row[] = chunk_split(esc($record->aadhar), 4, ' ');             // 4
            $row[] = esc($record->pancard);                                  // 5
            $row[] = esc($record->aadharfimage);                             // 6
            $row[] = esc($record->aadharbimage);                             // 7
            $row[] = esc($record->panimage);                                 // 8
            $row[] = esc($record->verified);                                 // 9
            $row[] = esc($record->broker_investor);                          // 10
            $row[] = esc($record->sponsor_name   ?? '');                    // 11 sponsor name
            $row[] = esc($record->sponsor_email  ?? '');                    // 12 sponsor email
            $row[] = esc($record->sponsor_mobile ?? '');                    // 13 sponsor mobile
            $data[] = $row;
        }

        $security      = \Config\Services::security();
        $csrfHash      = $security->getHash();
        $csrfTokenName = $security->getTokenName();

        $output = [
            'draw'            => intval($this->request->getPost('draw')),
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data,
            'newCsrfHash'     => $csrfHash,
            'csrfTokenName'   => $csrfTokenName,
        ];

        return $this->response->setJSON($output);
    }

    public function getPenRecords()
    {
        // Use the model which is now configured for the 'users' table
        $userModel = new UserDataTableModel();
        
        // Get the total number of records
        $recordsTotal = $userModel->count_pall();
        
        // Get the filtered records based on DataTables' request
        $recordsFiltered = $userModel->count_pfiltered();
        
        // Get the data to display on the current page
        $records = $userModel->get_pdatatables();
        
        // Prepare the output array in the format DataTables expects
        $data = [];
        foreach ($records as $record) {
            $row = [];
            $row[] = esc($record->id);
            // Combine first_name and last_name for a single 'Name' column
            $row[] = esc($record->first_name . ' ' . $record->last_name);
            $row[] = esc($record->email);
            $row[] = esc($record->mobile);
            if(esc($record->aadhar)== NULL){$row[] = "Not Provided";} else {$row[] = chunk_split(esc($record->aadhar), 4, ' ');};
            if(esc($record->pancard)== NULL){$row[] = "Not Provided";} else {$row[] = esc($record->pancard);};
            if(esc($record->aadharfimage)== NULL){$row[] = "Not Provided";} else {$row[] = esc($record->aadharfimage);};
            if(esc($record->aadharbimage)== NULL){$row[] = "Not Provided";} else {$row[] = esc($record->aadharbimage);};
            if(esc($record->panimage)== NULL){$row[] = "Not Provided";} else {$row[] = esc($record->panimage);};
            $row[] = esc($record->verified);
            
            $data[] = $row;
        }

        
        $security = \Config\Services::security();
        $csrfHash = $security->getHash();
        $csrfTokenName = $security->getTokenName();

        $output = [
            'draw'            => intval($this->request->getPost('draw')),
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data,
            'newCsrfHash'     => $csrfHash, // Moved to the root level
            'csrfTokenName'   => $csrfTokenName, // Moved to the root level
        ];

        // var_dump($output); exit();

        return $this->response->setJSON($output);
    }

    /**
     * Handles the AJAX request from DataTables.
     * For Pending KYC Users.
     */
    public function getCompanyRecords()
    {
        // Use the model which is now configured for the 'users' table
        $userModel = new UserDataTableModel();
        
        // Get the total number of records
        $recordsTotal = $userModel->count_call();
        
        // Get the filtered records based on DataTables' request
        $recordsFiltered = $userModel->count_cfiltered();
        
        // Get the data to display on the current page
        $records = $userModel->get_cdatatables();
        
        // Prepare the output array in the format DataTables expects
        $data = [];
        foreach ($records as $record) {
            $row = [];
            $row[] = esc($record->id);
            // Combine first_name and last_name for a single 'Name' column
            $row[] = esc($record->first_name . ' ' . $record->last_name);
            $row[] = esc($record->email);
            $row[] = esc($record->mobile);
            $row[] = chunk_split(esc($record->aadhar), 4, ' ');
            $row[] = esc($record->pancard);
            $row[] = esc($record->aadharfimage);
            $row[] = esc($record->aadharbimage);
            $row[] = esc($record->panimage);
            // Format the status for display
            // $row[] = ucfirst(esc($record->status));
            $row[] = esc($record->verified);
            $row[] = esc($record->broker_investor);
            
            $data[] = $row;
        }

        $security = \Config\Services::security();
        $csrfHash = $security->getHash();
        $csrfTokenName = $security->getTokenName();

        $output = [
            'draw'            => intval($this->request->getPost('draw')),
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data,
            'newCsrfHash'     => $csrfHash, // Moved to the root level
            'csrfTokenName'   => $csrfTokenName, // Moved to the root level
        ];

        // // Final JSON response for DataTables
        // $output = [
        //     "draw"            => $this->request->getPost('draw'),
        //     "recordsTotal"    => $recordsTotal,
        //     "recordsFiltered" => $recordsFiltered,
        //     "data"            => $data,
        // ];

        return $this->response->setJSON($output);
    }

    /**
     * NEW: Rejects a user and saves the reason.
     */
    public function rejectUser()
    {
        // Set validation rule for the rejection reason
        $rules = [
            'user_id' => 'required|integer',
            'rejection_reason' => 'required|min_length[10]'
        ];

        if (!$this->validate($rules)) {
            // Return to the user list with validation errors
            return redirect()->back()->with('validation', $this->validator);
        }

        $userId = $this->request->getPost('user_id');
        $rejectionReason = $this->request->getPost('rejection_reason');
        
        $userData = [
            'rejection_reason' => $this->request->getPost('rejection_reason'),
            'verified' => 5, // '5' corresponds to 'Rejected' based on the schema comments
        ];

        $this->userModel->update($userId, $userData);

        // Update the user's status to 'rejected' (5) and save the reason
        $this->userModel->update($userId, [
            'verified' => 5, // '5' corresponds to 'Rejected' based on the schema comments
            'rejection_reason' => $rejectionReason
        ]);

        $this->session->setFlashdata('success', 'User has been rejected successfully.');
        return redirect()->to(base_url('users/rlist'));
    }

    /**
     * An example method to trigger the rank update.
     * Replace '123' with the actual user ID you want to check.
     */
    public function updateRank($userId)
    {
        // $userId = 123; // Example user ID

        // Call the service to perform the check and update
        $rankUpdated = $this->rankService->checkAndUpgradeUserRank($userId);

        if ($rankUpdated) {
            return true;
            // return "User with ID {$userId} has had their rank successfully updated!";
        } else {
            return false;
            // return "No rank update was needed for user with ID {$userId}.";
        }
    }

    /**
     * Handles User profile Verification by Admin
     */
    public function upgradeUserRank()
    {

        $userId = $this->request->getPost('updId');
        $updRank = $this->request->getPost('updrank');
        $user = $this->userModel->find($userId);

        if (!$user) {
            session()->setFlashdata('error', 'Your user profile could not be found.');
            return redirect()->to('/logout');
        }

        $userData = [
            'rank_id' => $updRank,
        ];
        $this->manualRankUpgrade($userId, $updRank);
        // var_dump($userData);exit();
        if ($this->userModel->update($userId, $userData)){
            $this->session->setFlashdata('success', 'User Rank Updated Successfully.');
            $this->activityLogModel->logActivity('User:  '.$userId.'. Rank Manually Updated to '.$updRank.' Successfully', 'profile', $userId);
        }
       

        return redirect()->to('/users/vlist');
        // return json_encode($data);
    }

    /**
     * Handles the manual rank upgrade process for a user.
     * This method assumes you've received the user ID and new rank ID
     * from a form submission or an API request.
     * * @param int $userId The ID of the user to be upgraded.
     * @param int $newRankId The ID of the rank to upgrade to.
     */
    public function manualRankUpgrade($userId, $newRankId)
    {
        
        // 1. Get the current user data to find their current rank
        $user = $this->userModel->getUserById($userId);
        
        // Check if user exists
        if (!$user) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'User not found.']);
        }

        $previousRankId = $user['rank_id'];

        // 2. Fetch all ranks, ordered by rank_id to process them sequentially
        $allRanks = $this->rankModel->orderBy('rank_id', 'ASC')->findAll();

        // 3. Find the previous and new rank details
        $previousRank = null;
        $newRank = null;
        $ranksToUpgrade = [];

        foreach ($allRanks as $rank) {
            if ($rank->rank_id == $previousRankId) {
                $previousRank = $rank;
            }
            if ($rank->rank_id == $newRankId) {
                $newRank = $rank;
            }
            // Collect all ranks to be upgraded, including skipped ones
            if ($rank->rank_id > $previousRankId && $rank->rank_id <= $newRankId) {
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
        $upgraded_by = esc(session()->get('user_id'));
        foreach ($ranksToUpgrade as $rank) {
            $data = [
                'user_id' => $userId,
                'previous_rank_id' => $previousRankId,
                'new_rank_id' => $rank->rank_id,
                'rewards' => $rank->rewards,
                'reward_pic' => $rank->reward_pic,
                'upgraded_by' => $upgraded_by,       //1, // Assuming admin user ID is 1
                'comments' => 'Manual Rank Upgrade',
                'upgrade_mode' => 'Manual', // Setting the new column value
            ];
            $this->rankUpgradeModel->save($data);
        }

        // 5. Update the user's rank in the `users` table
        $this->userModel->updateRank($userId, $newRankId);
        
        return $this->response->setJSON(['status' => 'success', 'message' => 'Rank upgrade completed successfully.']);
    }

    /**
     * Send First Payment reminder emails
     */
    public function sendFirstPaymentReminderEmail()
    {
        // Get JSON data sent from the JavaScript fetch request
        $requestData = service('request')->getJSON();
        
        $recipientName = $requestData->name ?? 'User';
        $recipientEmail = $requestData->email ?? '';

        // Validate that we actually received an email
        if (empty($recipientEmail)) {
            return service('response')->setJSON([
                'status' => 'error', 
                'message' => 'No email address provided.',
                'csrf' => csrf_hash() // Send new token back
            ]);
        }

        $emailService = new \App\Services\EmailService();
        
        // Call the service with correctly ordered parameters
        $isSent = $emailService->sendUserPendingPaymentReminderEmail(
            $recipientEmail, 
            $recipientName
        ); 
        
        // Return JSON response along with the newly generated CSRF token
        if ($isSent) {
            return service('response')->setJSON([
                'status' => 'success', 
                'message' => 'Email successfully sent to ' . $recipientEmail,
                'csrf' => csrf_hash() // Send new token back for the next click
            ]);
        } else {
            return service('response')->setJSON([
                'status' => 'error', 
                'message' => 'Could not send email. Please check the system logs for details.',
                'csrf' => csrf_hash() // Send new token back even on error
            ]);
        }
    }

    /**
     * Send First Payment reminder emails
     */
    public function sendProfileReminder()
    {
        // Get JSON data sent from the JavaScript fetch request
        $requestData = service('request')->getJSON();
        
        $recipientName = $requestData->name ?? 'User';
        $recipientEmail = $requestData->email ?? '';

        // Validate that we actually received an email
        if (empty($recipientEmail)) {
            return service('response')->setJSON([
                'status' => 'error', 
                'message' => 'No email address provided.',
                'csrf' => csrf_hash() // Send new token back
            ]);
        }

        $emailService = new \App\Services\EmailService();
        
        // Call the service with correctly ordered parameters
        $isSent = $emailService->sendUserProfileReminderEmail(
            $recipientEmail, 
            $recipientName
        ); 
        
        // Return JSON response along with the newly generated CSRF token
        if ($isSent) {
            return service('response')->setJSON([
                'status' => 'success', 
                'message' => 'Email successfully sent to ' . $recipientEmail,
                'csrf' => csrf_hash() // Send new token back for the next click
            ]);
        } else {
            return service('response')->setJSON([
                'status' => 'error', 
                'message' => 'Could not send email. Please check the system logs for details.',
                'csrf' => csrf_hash() // Send new token back even on error
            ]);
        }
    }

    // Fetch a single user's data for the edit modal
    public function getUser($id)
    {
        $user = $this->userModel->find($id);
        if ($user) {
            return $this->response->setJSON(['status' => 'success', 'data' => $user]);
        }
        return $this->response->setJSON(['status' => 'error', 'message' => 'User not found']);
    }

    public function getUserByEmail($email)
    {
        $user = $this->userModel->where('email', urldecode($email))->first();
        if ($user) {
            return $this->response->setJSON(['status' => 'success', 'data' => $user]);
        }
        return $this->response->setJSON(['status' => 'error', 'message' => 'User not found']);
    }

    // Update user data including file uploads
    public function updateUser()
    {
        $id = $this->request->getPost('user_id');

        // Text Data
        $updateData = [
            'date_birth'       => $this->request->getPost('date_birth'),
            'aadhar'           => $this->request->getPost('aadhar'),
            'pancard'          => $this->request->getPost('pancard'),
            'address'          => $this->request->getPost('address'),
            'city'             => $this->request->getPost('city'),
            'state'            => $this->request->getPost('state'),
            'pincode'          => $this->request->getPost('pincode'),
            'country'          => $this->request->getPost('country'),
            'status'           => $this->request->getPost('status'),
            'is_gst_registered'=> (int)($this->request->getPost('is_gst_registered') === '1'),
        ];

        // File Upload Processing
        $fileFields = ['aadharfimage', 'aadharbimage', 'panimage', 'picture'];
        
        foreach ($fileFields as $field) {
            $file = $this->request->getFile($field);
            
            // Check if file is uploaded and valid
            if ($file && $file->isValid() && !$file->hasMoved()) {
                // Generate a random name to prevent conflicts
                $newName = $file->getRandomName();
                // Move the file to public/uploads/
                $file->move(FCPATH . 'uploads/', $newName);
                // Save the path to database
                $updateData[$field] = 'uploads/' . $newName;
            }
        }

        // Perform the update
        if ($this->userModel->update($id, $updateData)) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'User updated successfully!']);
        }

        return $this->response->setJSON(['status' => 'error', 'message' => 'Failed to update user.']);
    }
}