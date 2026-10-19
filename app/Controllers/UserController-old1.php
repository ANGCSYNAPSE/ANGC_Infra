<?php // app/Controllers/UserController.php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\UserDataTableModel;
use App\Models\RoleModel;

class UserController extends BaseController
{

    protected $userModel;
    protected $userDataModel;
    protected $roleModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->userDataModel = new UserDataTableModel();
        $this->roleModel = new RoleModel();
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
        // Pass CSRF token and hash to the view
        $data = [
            'csrf_token' => csrf_token(),
            'csrf_hash'  => csrf_hash()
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

        // var_dump($row); exit();

        // Final JSON response for DataTables
        $output = [
            "draw"            => $this->request->getPost('draw'),
            "recordsTotal"    => $recordsTotal,
            "recordsFiltered" => $recordsFiltered,
            "data"            => $data,
        ];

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
            
        }

        // --- CORRECTED CSRF TOKEN HANDLING ---
        // 1. Get a reference to the CodeIgniter Security service.
        $security = \Config\Services::security();

        // 2. Use the correct methods to get the token name and hash.
        //    'getTokenName()' gets the name (e.g., 'csrf_test_name').
        //    'getHash()' gets the new token value.
        $csrfTokenName = $security->getTokenName();
        $csrfHash = $security->getHash();

        // 3. Add the new token hash to the data array with a specific key.
        //    This is the key that the JavaScript on the client side will look for.
        $data['newCsrfHash'] = $csrfHash;
        
        // You can optionally also send the token name, although the JavaScript
        // is already configured to read the name from the existing hidden input.
        $data['csrfTokenName'] = $csrfTokenName;

        // var_dump($row); exit();

        // Final JSON response for DataTables
        $output = [
            "draw"            => $this->request->getPost('draw'),
            "recordsTotal"    => $recordsTotal,
            "recordsFiltered" => $recordsFiltered,
            "data"            => $data,
        ];

        return $this->response->setJSON($output);
    }

    /**
     * Handles the AJAX request from DataTables.
     * For Rejected Users.
     */
    public function getRejRecords()
    {
        // Use the model which is now configured for the 'users' table
        $userModel = new UserDataTableModel();
        
        // Get the total number of records
        $recordsTotal = $userModel->count_rall();
        
        // Get the filtered records based on DataTables' request
        $recordsFiltered = $userModel->count_rfiltered();
        
        // Get the data to display on the current page
        $records = $userModel->get_rdatatables();
        // var_dump($records); exit();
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

        

        // Final JSON response for DataTables
        $output = [
            "draw"            => $this->request->getPost('draw'),
            "recordsTotal"    => $recordsTotal,
            "recordsFiltered" => $recordsFiltered,
            "data"            => $data,
        ];

        return $this->response->setJSON($output);
    }

    /**
     * Handles the AJAX request from DataTables.
     * For Pending KYC Users.
     */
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
            if(esc($record->aadhar)== NULL){$row[] = "Not Provided";} else {$row[] = esc($record->aadhar);};
            if(esc($record->pancard)== NULL){$row[] = "Not Provided";} else {$row[] = esc($record->pancard);};
            if(esc($record->aadharfimage)== NULL){$row[] = "Not Provided";} else {$row[] = esc($record->aadharfimage);};
            if(esc($record->aadharbimage)== NULL){$row[] = "Not Provided";} else {$row[] = esc($record->aadharbimage);};
            if(esc($record->panimage)== NULL){$row[] = "Not Provided";} else {$row[] = esc($record->panimage);};
            $row[] = esc($record->verified);
            
            $data[] = $row;
        }

        

        // Final JSON response for DataTables
        // $output = [
        //     "draw"            => $this->request->getPost('draw'),
        //     "recordsTotal"    => $recordsTotal,
        //     "recordsFiltered" => $recordsFiltered,
        //     "data"            => $data,
        // ];
        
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

        // var_dump($records); exit();

        // Final JSON response for DataTables
        $output = [
            "draw"            => $this->request->getPost('draw'),
            "recordsTotal"    => $recordsTotal,
            "recordsFiltered" => $recordsFiltered,
            "data"            => $data,
        ];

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

}
