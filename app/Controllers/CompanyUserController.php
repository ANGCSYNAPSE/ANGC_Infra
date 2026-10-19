<?php namespace App\Controllers;

use App\Models\UserModel;
use App\Models\ActivityLogModel;

/**
 * Admin → Settings → Create Company User.
 *
 * Creates operational STAFF users (Accounts A/B, User Verifier, Company) that
 * behave like admin: no referral code, no sponsor, no downline, no rank and they
 * never earn income. They live in the same `users` table for now, tagged with
 * user_kind='staff' (see add_company_users_feature.sql) so they are cleanly
 * separated from earning members and easy to migrate to a dedicated table later.
 */
class CompanyUserController extends BaseController
{
    protected $userModel;
    protected $activityLogModel;

    /**
     * Staff type -> the (role_id, verified) identity it maps to.
     *   verified 7 = Company, 8 = Accounts, 9 = Verifier — these keep the user
     *   in the admin-login group [4,8,9,10] and drive the sidemenu.
     */
    const STAFF_TYPES = [
        'accounts_a'   => ['label' => 'Accounts A — Verify Payment Details',            'role_id' => 5,  'verified' => 8],
        'accounts_b'   => ['label' => 'Accounts B — Confirm Bank Receipt',              'role_id' => 6,  'verified' => 8],
        'verifier'     => ['label' => 'User Verifier — Verify Registered Users / KYC',  'role_id' => 7,  'verified' => 9],
        'withdrawal_a' => ['label' => 'Withdrawal Verification (1st)',                  'role_id' => 8,  'verified' => 13],
        'withdrawal_b' => ['label' => 'Withdrawal 2nd Verification',                    'role_id' => 9,  'verified' => 14],
        'registry'     => ['label' => 'Registry Management',                            'role_id' => 10, 'verified' => 15],
        'company'      => ['label' => 'Company Account — General Back-office',           'role_id' => 4,  'verified' => 7],
    ];

    public function __construct()
    {
        $this->userModel        = new UserModel();
        $this->activityLogModel = new ActivityLogModel();
    }

    /** Only a full Admin may create/see company users. */
    private function ensureAdmin()
    {
        $isAdmin = session()->get('isAdmin')
            || strtolower((string) session()->get('role_name')) === 'admin'
            || (int) session()->get('verified') === 4;
        return $isAdmin ? null : redirect()->to('/dashboard')
            ->with('error', 'Only administrators can manage company users.');
    }

    /** Build the common page data for create and edit modes. */
    private function pageData(?array $editingUser = null): array
    {
        return [
            'title'       => $editingUser ? 'Edit Company User' : 'Create Company User',
            'staffTypes'  => self::STAFF_TYPES,
            'editingUser' => $editingUser,
            'staffUsers'  => $this->userModel
                ->select('users.id, users.first_name, users.last_name, users.email, users.mobile, users.role_id, users.verified, users.status, users.created_at, roles.name as role_name')
                ->join('roles', 'roles.id = users.role_id', 'left')
                ->where('users.user_kind', 'staff')
                ->orderBy('users.id', 'DESC')
                ->findAll(),
        ];
    }

    /**
     * Show the create-company-user form plus the list of existing staff users.
     */
    public function new()
    {
        if ($deny = $this->ensureAdmin()) return $deny;
        return view('settings/companyusers', $this->pageData());
    }

    /** Return a non-admin staff account that this administrator may manage. */
    private function manageableStaff(int $userId): ?array
    {
        $user = $this->userModel->find($userId);
        if (! $user || ($user['user_kind'] ?? '') !== 'staff') {
            return null;
        }

        // Never permit removing or downgrading an Admin account, including the
        // currently signed-in administrator. Staff accounts are safe to manage.
        $role = (new \App\Models\RoleModel())->find((int) ($user['role_id'] ?? 0)) ?: [];
        $roleName = strtolower((string) ($role['name'] ?? ''));
        if ($roleName === 'admin' || $userId === (int) session()->get('user_id')) {
            return null;
        }

        return $user;
    }

    /** Open the same form in edit mode for an existing Company/staff user. */
    public function edit(int $userId)
    {
        if ($deny = $this->ensureAdmin()) return $deny;
        $user = $this->manageableStaff($userId);
        if (! $user) {
            return redirect()->to('settings/company-users/new')
                ->with('error', 'That account cannot be edited from Company Users.');
        }
        return view('settings/companyusers', $this->pageData($user));
    }

    /**
     * Validate + create a company/staff user. All member-only attributes
     * (ref_code, sponsor_id, rank_id) are forced NULL so the user can never
     * accrue a downline or earn commission.
     */
    public function create()
    {
        if ($deny = $this->ensureAdmin()) return $deny;

        $rules = [
            'first_name' => 'required|min_length[2]|max_length[100]',
            'last_name'  => 'permit_empty|max_length[100]',
            'email'      => 'required|valid_email|is_unique[users.email]',
            'mobile'     => 'required|numeric|min_length[10]|max_length[11]|is_unique[users.mobile]',
            // Password is mandatory here (the model rule is permit_empty because
            // it is shared with profile updates).
            'password'   => 'required|min_length[6]',
            'user_type'  => 'required|in_list[' . implode(',', array_keys(self::STAFF_TYPES)) . ']',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $type = self::STAFF_TYPES[$this->request->getPost('user_type')];

        $insert = [
            'first_name'      => trim((string) $this->request->getPost('first_name')),
            'last_name'       => trim((string) $this->request->getPost('last_name')),
            'email'           => trim((string) $this->request->getPost('email')),
            'mobile'          => trim((string) $this->request->getPost('mobile')),
            'password'        => $this->request->getPost('password'), // hashed by UserModel hook
            'role_id'         => $type['role_id'],
            'verified'        => $type['verified'],
            'user_kind'       => 'staff',
            'status'          => 'active',
            'email_conf'      => 1,      // admin-created — skip email verification
            'profile_upd'     => 1,      // staff have no member profile/KYC to complete
            'broker_investor' => 'NA',
            // Explicitly no member identity — cannot be a sponsor or earn income.
            'ref_code'        => null,
            'sponsor_id'      => null,
            'rank_id'         => null,
        ];

        try {
            $inserted = $this->userModel->insert($insert);
        } catch (\Throwable $e) {
            $dup = $this->duplicateFieldMessage($e);
            if ($dup === null) { log_message('error', 'company user create failed: ' . $e->getMessage()); }
            return redirect()->back()->withInput()
                ->with('errors', ['create' => $dup ?? 'Could not create the company user. Please try again.']);
        }
        if (!$inserted) {
            return redirect()->back()->withInput()
                ->with('errors', $this->userModel->errors() ?: ['create' => 'Could not create the company user. Please try again.']);
        }

        $newId = $this->userModel->getInsertID();
        $this->activityLogModel->logActivity(
            'Created company user (' . $type['label'] . '): ' . $insert['email'],
            'users',
            $newId,
            (int) session()->get('user_id')
        );

        return redirect()->to('settings/company-users/new')
            ->with('success', 'Company user created: ' . esc($insert['first_name']) . ' — ' . esc($type['label']) . '.');
    }

    /** Update an existing staff account, including its single assigned role. */
    public function update(int $userId)
    {
        if ($deny = $this->ensureAdmin()) return $deny;
        if (! $this->manageableStaff($userId)) {
            return redirect()->to('settings/company-users/new')
                ->with('error', 'That account cannot be updated from Company Users.');
        }

        $rules = [
            'first_name' => 'required|min_length[2]|max_length[100]',
            'last_name'  => 'permit_empty|max_length[100]',
            'email'      => 'required|valid_email|is_unique[users.email,id,' . $userId . ']',
            'mobile'     => 'required|numeric|min_length[10]|max_length[11]|is_unique[users.mobile,id,' . $userId . ']',
            'password'   => 'permit_empty|min_length[6]',
            'user_type'  => 'required|in_list[' . implode(',', array_keys(self::STAFF_TYPES)) . ']',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $type = self::STAFF_TYPES[$this->request->getPost('user_type')];
        $changes = [
            'id'         => $userId,
            'first_name' => trim((string) $this->request->getPost('first_name')),
            'last_name'  => trim((string) $this->request->getPost('last_name')),
            'email'      => trim((string) $this->request->getPost('email')),
            'mobile'     => trim((string) $this->request->getPost('mobile')),
            'role_id'    => $type['role_id'],
            'verified'   => $type['verified'],
            // Keep the account a non-earning staff account when its role moves.
            'user_kind'  => 'staff',
            'ref_code'   => null,
            'sponsor_id' => null,
            'rank_id'    => null,
        ];
        $password = (string) $this->request->getPost('password');
        if ($password !== '') {
            $changes['password'] = $password;
        }

        if (! $this->userModel->update($userId, $changes)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->userModel->errors() ?: ['update' => 'Could not update the company user.']);
        }

        $this->activityLogModel->logActivity(
            'Updated company user #' . $userId . ' — role: ' . $type['label'],
            'users', $userId, (int) session()->get('user_id')
        );
        return redirect()->to('settings/company-users/new')->with('success', 'Company user updated successfully.');
    }

    /** Soft-delete a staff account so its audit/history stays intact. */
    public function delete(int $userId)
    {
        if ($deny = $this->ensureAdmin()) return $deny;
        $user = $this->manageableStaff($userId);
        if (! $user) {
            return redirect()->to('settings/company-users/new')
                ->with('error', 'That account cannot be deleted from Company Users.');
        }
        if (! $this->userModel->delete($userId)) {
            return redirect()->to('settings/company-users/new')
                ->with('error', 'Could not delete the company user. Please try again.');
        }
        $this->activityLogModel->logActivity(
            'Deleted company user: ' . $user['email'],
            'users', $userId, (int) session()->get('user_id')
        );
        return redirect()->to('settings/company-users/new')->with('success', 'Company user deleted successfully.');
    }
}
