<?php // app/Controllers/UserBankController.php

namespace App\Controllers;

use App\Models\UserBankModel;
use App\Models\ActivityLogModel;
use App\Models\UserModel;
use App\Models\BankModel;

class UserBankController extends BaseController
{
    protected $userBankModel;
    protected $activityLogModel;
    protected $userModel;
    protected $bankModel;

    public function __construct()
    {
        $this->userBankModel = new UserBankModel();
        $this->activityLogModel = new ActivityLogModel();
        $this->userModel = new UserModel();
        $this->bankModel = new BankModel();
    }

    /**
     * The bank name comes from a dropdown of known banks; when the user picks
     * "Other" they type it into `bankname_other`. Return the final name and add
     * any new one to the shared list so other users see it too.
     */
    private function resolveBankName(): string
    {
        $name = trim((string) $this->request->getPost('bankname'));
        if ($name === '' || $name === '__other__') {
            $name = trim((string) $this->request->getPost('bankname_other'));
        }
        if ($name !== '') {
            $this->bankModel->remember($name);
        }
        return $name;
    }

    /**
     * Displays a list of bank accounts for the logged-in user.
     * Admins can see all bank accounts.
     */
    /**
     * GET userbank/statuses — live verification state of the bank accounts this
     * page lists (the member's own, or all for an Admin). Polled by the page so
     * "Under verification" flips to "Verified" without a reload.
     */
    public function statuses()
    {
        $userId = (int) session()->get('user_id');
        if (session()->get('role_name') === 'Admin') {
            $rows = $this->userBankModel->select('id_bank, is_verified, is_disabled')->findAll();
        } else {
            $rows = $this->userBankModel->select('id_bank, is_verified, is_disabled')->where('id_user', $userId)->findAll();
        }
        $banks = [];
        foreach ($rows as $r) {
            $banks[(int) $r['id_bank']] = [
                'verified' => (int) ($r['is_verified'] ?? 0) === 1,
                'disabled' => (int) ($r['is_disabled'] ?? 0) === 1,
            ];
        }
        return $this->response->setJSON(['banks' => $banks]);
    }

    public function index()
    {
        $userId = session()->get('user_id');
        $userRoleName = session()->get('role_name');

        if ($userRoleName === 'Admin') {
            // Staff need the complete bank record and its owner details to
            // review a member's disabled account before enabling it again.
            $bankAccounts = $this->userBankModel
                ->select('userbank.*, users.first_name AS owner_first_name, users.last_name AS owner_last_name, users.email AS owner_email, users.mobile AS owner_mobile')
                ->join('users', 'users.id = userbank.id_user', 'left')
                ->orderBy('userbank.id_user', 'ASC')
                ->orderBy('userbank.id_bank', 'DESC')
                ->findAll();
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
            'banks' => $this->bankModel->activeNames(),
        ];
        return view('userbank/form', $data);
    }

    /**
     * Stores a new bank account in the database.
     */
    public function store()
    {
        $userId = session()->get('user_id');

        // The bank name may come from the dropdown or the "Other" text box.
        $bankName = $this->resolveBankName();
        if ($bankName === '') {
            return redirect()->back()->withInput()->with('error', 'Please select your bank, or enter its name if it is not listed.');
        }

        // Removed 'accountname' from validation since we set it automatically and securely from the DB
        $rules = [
            'bankbranch' => 'required|max_length[200]',
            'bankifsc' => 'required|max_length[15]',
            'accountnumber' => 'required|max_length[20]|numeric',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $postData = $this->request->getPost();
        unset($postData['bankname_other']);

        // Securely fetch and force the user's exact name to prevent HTML manipulation
        $user = $this->userModel->where('id', $userId)->first();
        $userFullName = $user ? trim($user['first_name'] . ' ' . $user['last_name']) : 'Unknown';

        $postData['bankname'] = $bankName; // Resolved (dropdown or "Other")
        $postData['id_user'] = $userId; // Assign the logged-in user's ID
        $postData['accountname'] = $userFullName; // Forced secure name
        $postData['default'] = '0'; // Automatically make this the default bank account
        $postData['token'] = md5(uniqid(rand(), true)); // Required by DB structure

        if ($this->userBankModel->save($postData)) {
            $newBankId = $this->userBankModel->insertID();

            // Unset default status for any other bank accounts this user might have
            $this->userBankModel->setDefaultUserBank($newBankId, $userId);

            // Adding an account never approves it. It remains pending until a
            // bank-verification result is explicitly recorded, and therefore
            // cannot be used for a withdrawal yet.
            $this->session->setFlashdata('success', 'Bank account added and sent for verification. You can request a withdrawal after it is verified.');
            $this->activityLogModel->logActivity('Added bank account: ' . $postData['bankname'], 'userbank', $newBankId, $userId);
        } else {
            $this->session->setFlashdata('error', 'Failed to add bank account.');
        }
        return redirect()->to('/userbank');
    }

    /**
     * Stores a new bank account specifically from the Withdrawal Modal popup
     * and redirects the user back to the page they were on.
     */
    public function storeFromModal()
    {
        $userId = session()->get('user_id');
        
        // The bank name may come from the dropdown or the "Other" text box.
        $bankName = $this->resolveBankName();
        if ($bankName === '') {
            return redirect()->back()->withInput()->with('error', 'Please select your bank, or enter its name if it is not listed.');
        }

        // Removed 'accountname' from validation since we securely force it
        $rules = [
            'bankbranch' => 'required|max_length[200]',
            'bankifsc' => 'required|max_length[15]',
            'accountnumber' => 'required|max_length[20]|numeric',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $postData = $this->request->getPost();
        unset($postData['bankname_other']);

        // Securely fetch and force the user's exact name
        $user = $this->userModel->where('id', $userId)->first();
        $userFullName = $user ? trim($user['first_name'] . ' ' . $user['last_name']) : 'Unknown';

        $postData['bankname'] = $bankName; // Resolved (dropdown or "Other")
        $postData['id_user'] = $userId;
        $postData['accountname'] = $userFullName; // Forced secure name
        $postData['default'] = '0'; // Automatically make this the default bank account
        $postData['token'] = md5(uniqid(rand(), true)); // Required by DB structure
        
        if ($this->userBankModel->save($postData)) {
            $newBankId = $this->userBankModel->insertID();

            // Unset default status for any other bank accounts this user might have
            $this->userBankModel->setDefaultUserBank($newBankId, $userId);

            $this->session->setFlashdata('success', 'Bank account added and sent for verification. You can request a withdrawal after it is verified.');
            $this->activityLogModel->logActivity('Added bank account from modal: ' . $postData['bankname'], 'userbank', $newBankId, $userId);
        } else {
            $this->session->setFlashdata('error', 'Failed to add bank account.');
        }
        
        // Redirect back to the dashboard/withdrawal page instead of the bank accounts list
        return redirect()->back(); 
    }

    /**
     * Sets a new bank account in the database. (Appears to be a duplicate/alias of default logic)
     */
    public function makedefault()
    {
        $userId = session()->get('user_id');

        $postData = $this->request->getPost();
        $postData['id_user'] = $userId; // Assign the logged-in user's ID
        $postData['default'] = '0'; // Enforce default
        $postData['token'] = md5(uniqid(rand(), true)); // Generate required token if this inserts new

        if ($this->userBankModel->save($postData)) {
            $newBankId = $this->userBankModel->insertID();
            
            $this->userBankModel->setDefaultUserBank($newBankId, $userId);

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
            'banks' => $this->bankModel->activeNames(),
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

        // The bank name may come from the dropdown or the "Other" text box.
        $bankName = $this->resolveBankName();
        if ($bankName === '') {
            return redirect()->back()->withInput()->with('error', 'Please select your bank, or enter its name if it is not listed.');
        }

        $rules = [
            'bankbranch' => 'required|max_length[200]',
            'bankifsc' => 'required|max_length[15]',
            'accountnumber' => 'required|max_length[20]|numeric',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $postData = $this->request->getPost();
        unset($postData['bankname_other']);
        $postData['bankname'] = $bankName; // Resolved (dropdown or "Other")
        $postData['id_user'] = $existingBankAccount['id_user']; // Ensure user ID is not changed on update

        // Securely force account name back to the owner's exact name
        $owner = $this->userModel->where('id', $existingBankAccount['id_user'])->first();
        $ownerFullName = $owner ? trim($owner['first_name'] . ' ' . $owner['last_name']) : 'Unknown';
        $postData['accountname'] = $ownerFullName;

        $detailsChanged = trim((string) $postData['accountnumber']) !== trim((string) $existingBankAccount['accountnumber'])
                       || strtoupper(trim((string) $postData['bankifsc'])) !== strtoupper(trim((string) $existingBankAccount['bankifsc']));

        if ($this->userBankModel->update($id_bank, $postData)) {
            if ($detailsChanged) {
                // A verification applies only to the submitted number and IFSC.
                // Any change returns the account to the pending-review state.
                $kyc = new \App\Services\KycService();
                $kyc->invalidateBank((int) $id_bank, (int) $existingBankAccount['id_user']);
            }
            $this->session->setFlashdata('success', $detailsChanged
                ? 'Bank account updated and sent for verification. It cannot be used for withdrawals until verified.'
                : 'Bank account updated successfully.');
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

        // if ($this->userBankModel->update($id_bank, $data)) {
        if (! empty($existingBankAccount['is_disabled'])) {
            $this->session->setFlashdata('error', 'A disabled bank account cannot be made the default.');
            return redirect()->to('/userbank');
        }

        if ($this->userBankModel->setDefaultUserBank($id_bank, (int) $existingBankAccount['id_user'])) {
            $this->session->setFlashdata('success', 'Bank account updated successfully.');
            $this->activityLogModel->logActivity('Updated default bank account: ' . $existingBankAccount['bankname'], 'userbank', $id_bank, $userId);
        } else {
            $this->session->setFlashdata('error', 'Failed to update default bank account.');
        }
        return redirect()->to('/userbank');
    }

    /**
     * A member may disable their own bank account, but it is never removed.
     * Full data stays available to administrators and for payout audit trails.
     */
    public function disable(int $id_bank)
    {
        $userId = session()->get('user_id');
        $bankAccount = $this->userBankModel->getBankAccountByIdAndUser($id_bank, (int) $userId);

        if (!$bankAccount) {
            $this->session->setFlashdata('error', 'Bank account not found or you do not have permission to disable it.');
            return redirect()->to('/userbank');
        }
        $db = \Config\Database::connect();
        if (! empty($bankAccount['is_disabled'])) {
            $this->session->setFlashdata('error', 'This bank account is already disabled.');
            return redirect()->to('/userbank');
        }

        $ownerId      = (int) $bankAccount['id_user'];
        $wasDefault   = (string) $bankAccount['default'] === '0';

        $db->transStart();
        $disabled = $db->table('userbank')
            ->where('id_bank', $id_bank)
            ->where('id_user', $ownerId)
            ->update([
                'is_disabled' => 1,
                // A disabled account must never remain the default payout choice.
                'default'     => 1,
                'updated_at'  => date('Y-m-d H:i:s'),
            ]);
        if ($disabled && $wasDefault) {
            $next = $db->table('userbank')->where('id_user', $ownerId)
                ->where('is_disabled', 0)
                ->orderBy('is_verified', 'DESC')->orderBy('id_bank', 'ASC')
                ->get()->getRowArray();
            if ($next) {
                $nextId = (int) $next['id_bank'];
                $db->table('userbank')
                    ->where('id_user', $ownerId)
                    ->where('id_bank !=', $nextId)
                    ->update(['default' => 1]);
                $db->table('userbank')
                    ->where('id_bank', $nextId)
                    ->where('id_user', $ownerId)
                    ->update(['default' => 0]);
            }
        }
        $db->transComplete();

        if ($disabled && $db->transStatus()) {
            // KYC is valid only while there is an active verified account.
            (new \App\Services\KycService())->recomputeBankFlag($ownerId);
            $this->session->setFlashdata('success', 'Bank account disabled. Only an administrator can enable it again.');
            $this->activityLogModel->logActivity('Disabled bank account: ' . $bankAccount['bankname'], 'userbank', $id_bank, (int) $userId);
        } else {
            $this->session->setFlashdata('error', 'Failed to disable bank account.');
        }
        return redirect()->to('/userbank');
    }

    /** Administrators alone may re-enable a member's retained bank account. */
    public function enable(int $id_bank)
    {
        // An enable action can be opened from the admin's user-profile review.
        // Only accept that known internal return path; never trust an arbitrary
        // URL supplied in a form post.
        $returnTo = ltrim(trim((string) $this->request->getPost('return_to')), '/');
        $redirectTo = preg_match('#^profile/viewuser/[1-9][0-9]*$#', $returnTo)
            ? '/' . $returnTo
            : '/userbank';

        if (session()->get('role_name') !== 'Admin') {
            return redirect()->to($redirectTo)->with('error', 'Only an administrator can enable a bank account.');
        }

        $bankAccount = $this->userBankModel->find($id_bank);
        if (! $bankAccount) {
            return redirect()->to($redirectTo)->with('error', 'Bank account not found.');
        }
        if (empty($bankAccount['is_disabled'])) {
            return redirect()->to($redirectTo)->with('error', 'This bank account is already active.');
        }

        $enabled = \Config\Database::connect()->table('userbank')
            ->where('id_bank', $id_bank)
            ->where('id_user', (int) $bankAccount['id_user'])
            ->update([
                'is_disabled' => 0,
                'updated_at'  => date('Y-m-d H:i:s'),
            ]);
        if ($enabled) {
            (new \App\Services\KycService())->recomputeBankFlag((int) $bankAccount['id_user']);
            $this->activityLogModel->logActivity('Enabled bank account: ' . $bankAccount['bankname'], 'userbank', $id_bank, (int) session()->get('user_id'));
            return redirect()->to($redirectTo)->with('success', 'Bank account enabled. The member may set it as default when needed.');
        }

        return redirect()->to($redirectTo)->with('error', 'Failed to enable bank account.');
    }
}
