<?php // app/Controllers/UserBankController.php

namespace App\Controllers;

use App\Models\UserBankModel;
use App\Models\ActivityLogModel;

class UserBankController extends BaseController
{
    protected $userBankModel;
    protected $activityLogModel;

    public function __construct()
    {
        $this->userBankModel = new UserBankModel();
        $this->activityLogModel = new ActivityLogModel();
    }

    /**
     * Displays a list of bank accounts for the logged-in user.
     * Admins can see all bank accounts.
     */
    public function index()
    {
        $userId = session()->get('user_id');
        $userRoleName = session()->get('role_name');

        if ($userRoleName === 'Admin') {
            // Admin can see all bank accounts
            $bankAccounts = $this->userBankModel->findAll();
        } else {
            // Regular users can only see their own bank accounts
            $bankAccounts = $this->userBankModel->getUserBankAccounts($userId);
        }

        $data = [
            'title' => 'My Bank Accounts',
            'bankAccounts' => $bankAccounts,
            'userRoleName' => $userRoleName, // Pass role for view logic
        ];
        return view('userbank/index', $data);
    }

    /**
     * Displays the form to add a new bank account.
     */
    public function create()
    {
        $data = [
            'title' => 'Add New Bank Account',
            'validation' => \Config\Services::validation(),
            'bankAccount' => null, // For a blank form
            'create' => '0',
        ];
        return view('userbank/form', $data);
    }

    /**
     * Stores a new bank account in the database.
     */
    public function store()
    {
        $userId = session()->get('user_id');
        $postData = $this->request->getPost();
        // var_dump($postData);
        // exit();

        // Validation rules are defined in the model, but we can add controller-specific rules if needed
        $rules = [
            'bankname' => 'required|max_length[150]',
            'bankbranch' => 'required|max_length[200]',
            'bankifsc' => 'required|max_length[15]',
            'accountname' => 'required|max_length[100]',
            'accountnumber' => 'required|max_length[20]|numeric',
            'default' => 'required|in_list[0,1,"on"]',
        ];

        if (!$this->validate($rules)) {
            
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $postData = $this->request->getPost();
        $postData['id_user'] = $userId; // Assign the logged-in user's ID

        if ($this->userBankModel->save($postData)) {
            $newBankId = $this->userBankModel->insertID();
            $this->session->setFlashdata('success', 'Bank account added successfully.');
            $this->activityLogModel->logActivity('Added bank account: ' . $postData['bankname'], 'userbank', $newBankId, $userId);
        } else {
            $this->session->setFlashdata('error', 'Failed to add bank account.');
        }
        return redirect()->to('/userbank');
    }

    /**
     * Stores a new bank account in the database.
     */
    public function makedefault()
    {
        $userId = session()->get('user_id');
        $postData = $this->request->getPost();
        // var_dump($postData);
        // exit();

        $postData = $this->request->getPost();
        $postData['id_user'] = $userId; // Assign the logged-in user's ID

        if ($this->userBankModel->save($postData)) {
            $newBankId = $this->userBankModel->insertID();
            $this->session->setFlashdata('success', 'Bank account added successfully.');
            $this->activityLogModel->logActivity('Added bank account: ' . $postData['bankname'], 'userbank', $newBankId, $userId);
        } else {
            $this->session->setFlashdata('error', 'Failed to add bank account.');
        }
        return redirect()->to('/userbank');
    }

    /**
     * Displays the form to edit an existing bank account.
     * Ensures the user can only edit their own accounts (unless Admin).
     * @param int $id_bank Bank account ID
     */
    public function edit(int $id_bank)
    {
        $userId = session()->get('user_id');
        $userRoleName = session()->get('role_name');

        if ($userRoleName === 'Admin') {
            $bankAccount = $this->userBankModel->find($id_bank);
        } else {
            $bankAccount = $this->userBankModel->getBankAccountByIdAndUser($id_bank, $userId);
        }

        if (!$bankAccount) {
            $this->session->setFlashdata('error', 'Bank account not found or you do not have permission to edit it.');
            return redirect()->to('/userbank');
        }

        $data = [
            'title' => 'Edit Bank Account',
            'bankAccount' => $bankAccount,
            'validation' => \Config\Services::validation(),
        ];
        return view('userbank/form', $data);
    }

    /**
     * Updates an existing bank account in the database.
     * Ensures the user can only update their own accounts (unless Admin).
     * @param int $id_bank Bank account ID
     */
    public function update(int $id_bank)
    {
        $userId = session()->get('user_id');
        $userRoleName = session()->get('role_name');

        if ($userRoleName === 'Admin') {
            $existingBankAccount = $this->userBankModel->find($id_bank);
        } else {
            $existingBankAccount = $this->userBankModel->getBankAccountByIdAndUser($id_bank, $userId);
        }

        if (!$existingBankAccount) {
            $this->session->setFlashdata('error', 'Bank account not found or you do not have permission to update it.');
            return redirect()->to('/userbank');
        }

        $rules = [
            'bankname' => 'required|max_length[150]',
            'bankbranch' => 'required|max_length[200]',
            'bankifsc' => 'required|max_length[15]',
            'accountname' => 'required|max_length[100]',
            'accountnumber' => 'required|max_length[20]|numeric',
            'default' => 'required|in_list[0,1]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $postData = $this->request->getPost();
        $postData['id_user'] = $existingBankAccount['id_user']; // Ensure user ID is not changed on update

        if ($this->userBankModel->update($id_bank, $postData)) {
            $this->session->setFlashdata('success', 'Bank account updated successfully.');
            $this->activityLogModel->logActivity('Updated bank account: ' . $postData['bankname'], 'userbank', $id_bank, $userId);
        } else {
            $this->session->setFlashdata('error', 'Failed to update bank account.');
        }
        return redirect()->to('/userbank');
    }
    
    /**
     * Sets a specific user bank as the default bank (0) and unsets all others (1) for the current user.
     * This method handles the logic for the "Set Default" button.
     *
     * @param int $idBank The ID of the user bank to set as default.
     */
    public function updbankdefault(int $id_bank){
        $userId = session()->get('user_id');
        $userRoleName = session()->get('role_name');

        if ($userRoleName === 'Admin') {
            $existingBankAccount = $this->userBankModel->find($id_bank);
        } else {
            $existingBankAccount = $this->userBankModel->getBankAccountByIdAndUser($id_bank, $userId);
        }

        if (!$existingBankAccount) {
            $this->session->setFlashdata('error', 'Bank account not found or you do not have permission to update it.');
            return redirect()->to('/userbank');
        }

        $postData = $this->request->getPost();
        
        $data['id_bank'] = $id_bank;
        $data['id_user'] = $existingBankAccount['id_user']; // Ensure user ID is not changed on update
        $data['default'] = '0';

        // var_dump($postData);
        // exit();

        // if ($this->userBankModel->update($id_bank, $data)) {
        if ($this->userBankModel->setDefaultUserBank($id_bank, $userId)) {
            $this->session->setFlashdata('success', 'Bank account updated successfully.');
            $this->activityLogModel->logActivity('Updated default bank account: ' . $postData['bank'], 'userbank', $id_bank, $userId);
        } else {
            $this->session->setFlashdata('error', 'Failed to update default bank account.');
        }
        return redirect()->to('/userbank');
    }

    

    /**
     * Deletes a bank account from the database.
     * Ensures the user can only delete their own accounts (unless Admin).
     * @param int $id_bank Bank account ID
     */
    public function delete(int $id_bank)
    {
        $userId = session()->get('user_id');
        $userRoleName = session()->get('role_name');

        if ($userRoleName === 'Admin') {
            $bankAccount = $this->userBankModel->find($id_bank);
        } else {
            $bankAccount = $this->userBankModel->getBankAccountByIdAndUser($id_bank, $userId);
        }

        if (!$bankAccount) {
            $this->session->setFlashdata('error', 'Bank account not found or you do not have permission to delete it.');
            return redirect()->to('/userbank');
        }

        if ($this->userBankModel->delete($id_bank)) {
            $this->session->setFlashdata('success', 'Bank account deleted successfully.');
            $this->activityLogModel->logActivity('Deleted bank account: ' . $bankAccount['bankname'], 'userbank', $id_bank, $userId);
        } else {
            $this->session->setFlashdata('error', 'Failed to delete bank account.');
        }
        return redirect()->to('/userbank');
    }
}