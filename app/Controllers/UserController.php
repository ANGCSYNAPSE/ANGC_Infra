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
            'email'      => 'required|valid_email|is_unique[users.email]',
            'password'   => 'required|min_length[6]',
            'first_name' => 'required|min_length[2]|max_length[100]',
            'last_name'  => 'permit_empty|max_length[100]',
            'mobile'     => 'required|numeric|min_length[10]|max_length[11]|is_unique[users.mobile]',
            'pancard'    => 'permit_empty|alpha_numeric|exact_length[10]|is_unique[users.pancard]',
            'aadhar'     => 'permit_empty|numeric|exact_length[12]|is_unique[users.aadhar]',
            'role_id'    => 'required|integer|is_not_unique[roles.id]',
            'status'     => 'required|in_list[active,inactive]',
        ];
        $messages = [
            'email'   => ['is_unique' => 'That email is already used by another user.'],
            'mobile'  => ['is_unique' => 'That mobile number is already used by another user.'],
            'pancard' => ['is_unique' => 'That PAN is already used by another user.'],
            'aadhar'  => ['is_unique' => 'That Aadhaar number is already used by another user.'],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()))->with('errors', $this->validator->getErrors());
        }

        $pan    = strtoupper(trim((string) $this->request->getPost('pancard')));
        $aadhar = trim((string) $this->request->getPost('aadhar'));

        try {
            $this->userModel->save([
                'email'      => $this->request->getPost('email'),
                'password'   => $this->request->getPost('password'),
                'first_name' => $this->request->getPost('first_name'),
                'last_name'  => $this->request->getPost('last_name'),
                'mobile'     => trim((string) $this->request->getPost('mobile')),
                'pancard'    => $pan !== ''    ? $pan    : null,
                'aadhar'     => $aadhar !== '' ? $aadhar : null,
                'role_id'    => $this->request->getPost('role_id'),
                'status'     => $this->request->getPost('status'),
            ]);
        } catch (\Throwable $e) {
            $dup = $this->duplicateFieldMessage($e);
            if ($dup === null) { log_message('error', 'user create failed: ' . $e->getMessage()); }
            return redirect()->back()->withInput()->with('error', $dup ?? 'Could not add the user. Please try again.');
        }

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

        // Rules for update. Uniqueness (email / mobile / PAN / Aadhaar) is enforced
        // here in the app — there are no DB unique constraints — and each rule
        // excludes THIS user's own id so re-saving an unchanged value is allowed.
        // PAN / Aadhaar are optional (permit_empty skips the checks when blank).
        $rules = [
            'email'      => "required|valid_email|is_unique[users.email,id,{$id}]",
            'password'   => 'permit_empty|min_length[6]', // Password optional on update
            'first_name' => 'required|min_length[2]|max_length[100]',
            'last_name'  => 'permit_empty|max_length[100]',
            'mobile'     => "required|numeric|min_length[10]|max_length[11]|is_unique[users.mobile,id,{$id}]",
            'pancard'    => "permit_empty|alpha_numeric|exact_length[10]|is_unique[users.pancard,id,{$id}]",
            'aadhar'     => "permit_empty|numeric|exact_length[12]|is_unique[users.aadhar,id,{$id}]",
            'role_id'    => 'required|integer|is_not_unique[roles.id]',
            'status'     => 'required|in_list[active,inactive]',
        ];
        $messages = [
            'email'   => ['is_unique' => 'That email is already used by another user.'],
            'mobile'  => ['is_unique' => 'That mobile number is already used by another user.'],
            'pancard' => ['is_unique' => 'That PAN is already used by another user.'],
            'aadhar'  => ['is_unique' => 'That Aadhaar number is already used by another user.'],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()))->with('errors', $this->validator->getErrors());
        }

        $userData = [
            'email'      => $this->request->getPost('email'),
            'first_name' => $this->request->getPost('first_name'),
            'last_name'  => $this->request->getPost('last_name'),
            'mobile'     => trim((string) $this->request->getPost('mobile')),
            'role_id'    => $this->request->getPost('role_id'),
            'status'     => $this->request->getPost('status'),
        ];

        // PAN / Aadhaar: only overwrite when a value is actually entered. A blank
        // field means "leave the existing value as-is" (like the password field)
        // — it must NOT wipe the stored PAN/Aadhaar.
        $pan    = strtoupper(trim((string) $this->request->getPost('pancard')));
        $aadhar = trim((string) $this->request->getPost('aadhar'));
        if ($pan !== '')    { $userData['pancard'] = $pan; }
        if ($aadhar !== '') { $userData['aadhar']  = $aadhar; }

        // Only update password if provided
        if (!empty($this->request->getPost('password'))) {
            $userData['password'] = $this->request->getPost('password');
        }

        try {
            $this->userModel->update($id, $userData);
        } catch (\Throwable $e) {
            $dup = $this->duplicateFieldMessage($e);
            if ($dup === null) { log_message('error', 'user update failed: ' . $e->getMessage()); }
            return redirect()->back()->withInput()->with('error', $dup ?? 'Could not update the user. Please try again.');
        }

        $this->session->setFlashdata('success', 'User updated successfully.');
        return redirect()->to('/users');
    }

    /**
     * Deletes a user from the database.
     * @param int $id User ID
     */
    /**
     * Generate a new password for a member and email it to them.
     *
     * The admin never sees it — see PasswordResetService for why, and for why
     * the mail is sent before the hash is written.
     *
     * Full admin only. Being able to reset any member's password is effectively
     * being able to sign in as them, so it does not belong with the general
     * user-editing permission.
     */
    public function sendNewPassword()
    {
        if (!$this->request->is('post')) {
            return redirect()->back()->with('error', 'Invalid request method.');
        }

        $roleName = strtolower((string) session()->get('role_name'));
        if ($roleName !== 'admin') {
            return redirect()->back()->with('error',
                'Only a full administrator can reset a member\'s password.');
        }

        $userId = (int) $this->request->getPost('user_id');
        if ($userId <= 0) {
            return redirect()->back()->with('error', 'Choose a member first.');
        }

        // An admin resetting their own password here would be odd — they have
        // the normal change-password flow, and this one mails a password they
        // then cannot see in the response.
        if ($userId === (int) session()->get('user_id')) {
            return redirect()->back()->with('error',
                'Use your own profile to change your password.');
        }

        $res = (new \App\Services\PasswordResetService())
            ->reset($userId, (int) session()->get('user_id'));

        return $res['ok']
            ? redirect()->back()->with('success', $res['message'])
            : redirect()->back()->with('error', $res['message']);
    }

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
     * The ancestor chain above $refCode (nearest first), walking sponsor_id →
     * ref_code up to the root. Used both to populate the "who should this
     * archived member's commission go to" picker and to validate that a
     * chosen target is genuinely upline — never an arbitrary/unrelated user.
     *
     * @return list<array{id:int, name:string, ref_code:string}>
     */
    private function ancestorChain(string $refCode): array
    {
        $chain = [];
        $seen  = [];
        $current = $this->userModel->where('ref_code', $refCode)->first();

        for ($depth = 0; $current && $depth < 60; $depth++) {
            $sponsorRef = trim((string) ($current['sponsor_id'] ?? ''));
            if ($sponsorRef === '' || isset($seen[$sponsorRef])) {
                break;
            }
            $seen[$sponsorRef] = true;
            $sponsor = $this->userModel->where('ref_code', $sponsorRef)->first();
            if (!$sponsor) {
                break;
            }
            $chain[] = [
                'id'       => (int) $sponsor['id'],
                'name'     => trim($sponsor['first_name'] . ' ' . $sponsor['last_name']),
                'ref_code' => $sponsor['ref_code'],
            ];
            $current = $sponsor;
        }

        return $chain;
    }

    /**
     * Every id reachable DOWNWARD from $refCode via sponsor_id (the member's
     * own downline, at any depth). Used to stop an archived member's
     * commission being redirected into their own subtree, which would leave
     * the sponsor chain pointing in a circle. Capped, like the upward walk,
     * against a corrupt/cyclic sponsor graph.
     *
     * @return list<int>
     */
    private function descendantIds(string $refCode, int $cap = 5000): array
    {
        $ids = [];
        $frontier = [$refCode];
        $seen = [$refCode => true];

        while ($frontier && count($ids) < $cap) {
            $children = $this->userModel->select('id, ref_code')
                ->whereIn('sponsor_id', $frontier)->findAll();
            $frontier = [];
            foreach ($children as $c) {
                if (isset($seen[$c['ref_code']])) continue;
                $seen[$c['ref_code']] = true;
                $ids[] = (int) $c['id'];
                $frontier[] = $c['ref_code'];
            }
        }

        return $ids;
    }

    /**
     * AJAX: candidates for the archive-reassignment picker — the upline
     * chain above the member (shown first, as suggestions), every existing
     * ledger-only account, and the configured company/main account pinned as
     * a first choice. The admin isn't limited to this list — the frontend's
     * search box can pick ANY active member via searchActive() — this just
     * supplies sensible defaults without a round trip.
     *
     * Route: GET users/ancestors/(:num)
     */
    public function ancestors(int $id)
    {
        if (strtolower((string) session()->get('role_name')) !== 'admin') {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Only an administrator can view this.']);
        }
        $user = $this->userModel->withDeleted()->find($id);
        if (!$user) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'Member not found.']);
        }

        $companyUserId = (int) ((new \App\Models\SettingModel())->getSetting('company_account_user_id') ?? '1');
        $company = $this->userModel->find($companyUserId);

        $chain = $this->ancestorChain($user['ref_code']);
        // The company account may already be in the chain (root sponsor) —
        // avoid listing it twice.
        $chain = array_values(array_filter($chain, fn($a) => $a['id'] !== $companyUserId));

        $hasDownline = $this->userModel->where('sponsor_id', $user['ref_code'])->countAllResults() > 0;

        return $this->response->setJSON([
            'status'       => 'success',
            'has_downline' => $hasDownline,
            'company'      => $company ? [
                'id'   => (int) $company['id'],
                'name' => trim($company['first_name'] . ' ' . $company['last_name']) . ' (Main Account)',
            ] : null,
            'ancestors'    => $chain,
        ]);
    }

    public function archive(int $id)
    {
        if (strtolower((string) session()->get('role_name')) !== 'admin') {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Only an administrator can archive a user.']);
        }
        if ($id === (int) session()->get('user_id')) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'message' => 'You cannot archive your own account.']);
        }
        $user = $this->userModel->withDeleted()->find($id);
        if (! $user || ! in_array((int) $user['role_id'], self::MEMBER_ROLE_IDS, true)) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'Member not found.']);
        }

        // A member with an active downline needs an explicit choice of where
        // their future commission goes — the admin picks either the main
        // account or a specific upline member (validated below, must be
        // genuinely upline). A leaf member (no downline) has nothing to
        // redirect, so the field is optional and the splice is a no-op,
        // exactly as before this feature existed.
        $hasDownline = $this->userModel->where('sponsor_id', $user['ref_code'])->countAllResults() > 0;
        // The frontend (UserAdminActions.post) sends a JSON body, not a form
        // post — getPost() would never see this field.
        $reassignToId = (int) ($this->jsonBody(true)['reassign_to'] ?? 0);
        // Default target ref_code: the archived member's OWN sponsor — the
        // long-standing behaviour, unchanged when no explicit choice is made.
        $spliceTargetRefCode = $user['sponsor_id'];

        if ($hasDownline) {
            if ($reassignToId <= 0) {
                return $this->response->setStatusCode(422)->setJSON([
                    'status'  => 'error',
                    'message' => 'This member has an active downline. Choose where their commission should go before archiving.',
                ]);
            }
            // The admin may redirect commission to ANY existing member or
            // ledger account — not just this member's own upline — so the
            // only real guard left is against pointing the splice back into
            // the archived member's OWN subtree, which would leave the
            // sponsor chain pointing in a circle.
            $target = $this->userModel->find($reassignToId);
            if ($reassignToId === $id) {
                $target = null;
            } elseif (in_array($reassignToId, $this->descendantIds($user['ref_code']), true)) {
                $target = null;
            }
            if (!$target) {
                return $this->response->setStatusCode(422)->setJSON([
                    'status'  => 'error',
                    'message' => 'The chosen commission destination must be an existing account, and cannot be the member being archived or anyone in their own downline.',
                ]);
            }
            $spliceTargetRefCode = $target['ref_code'];
        } else {
            $reassignToId = 0; // nothing to record — no downline was redirected
        }

        $db = \Config\Database::connect();
        $db->transStart();
        // Keep the history/documents for the archive, but revoke access and
        // attach direct downline members to the chosen commission destination
        // (the archived member's own sponsor by default, matching the
        // long-standing behaviour; an admin-chosen upline member or the main
        // account when the admin picked one).
        $db->table('users')->where('sponsor_id', $user['ref_code'])->update(['sponsor_id' => $spliceTargetRefCode]);
        $this->userModel->update($id, [
            'password' => bin2hex(random_bytes(32)), 'token' => null,
            'email_code' => null, 'sms_code' => null, 'email_otp_expires_at' => null,
            'status' => 'inactive', 'deleted_by' => (int) session()->get('user_id'),
            'commission_reassign_to' => $reassignToId ?: null,
        ]);
        $this->userModel->delete($id);
        $db->transComplete();
        if (! $db->transStatus()) {
            return $this->response->setStatusCode(500)->setJSON(['status' => 'error', 'message' => 'Could not archive the user.']);
        }
        $this->activityLogModel->logActivity(
            'Admin archived user: ' . $user['email']
            . ($reassignToId ? '. Commission redirected to user #' . $reassignToId . '.' : ''),
            'users', $id
        );

        // Tell the receiving account, after the archive has already
        // committed — a notification failure must never roll back or block
        // the archive itself, only be missed (and it's still visible on the
        // network tree / Deleted Users trace either way).
        if ($reassignToId) {
            try {
                $archivedName = trim($user['first_name'] . ' ' . $user['last_name']);
                (new \App\Models\NotificationModel())->notifyOnce($reassignToId, [
                    'title'    => 'Commission reassigned to your account',
                    'body'     => 'Future commission from ' . $archivedName . '\'s team has been redirected to your account following an admin action.',
                    'kind'     => 'system',
                    'severity' => 'info',
                    'link'     => site_url('network/view/' . $reassignToId),
                    'created_by' => (int) session()->get('user_id'),
                ], 'commission-reassign-' . $id . '-' . $reassignToId);
            } catch (\Throwable $e) {
                log_message('error', 'Commission-reassign notification failed for user ' . $reassignToId . ': ' . $e->getMessage());
            }
        }

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'User archived and removed from active lists. The record stays visible (greyed out) in the network tree for tracing.',
            'csrf'    => csrf_hash(),
        ]);
    }

    public function setStatus(int $id)
    {
        if (strtolower((string) session()->get('role_name')) !== 'admin') {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Only an administrator can change account status.']);
        }
        $status = strtolower((string) ($this->jsonBody(true)['status'] ?? ''));
        $user = $this->userModel->find($id);
        if (! $user || ! in_array($status, ['active', 'inactive'], true)) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'message' => 'Invalid user or status.']);
        }
        $upd = ['status' => $status];
        // Reactivating an account must also lift a credit-note block, otherwise
        // the member is set "active" but the login still refuses them (the
        // login checks is_blocked_for_cn independently of status).
        if ($status === 'active') {
            $upd['is_blocked_for_cn'] = 0;
        }
        $this->userModel->update($id, $upd);
        return $this->response->setJSON(['status' => 'success', 'message' => 'Status updated.', 'csrf' => csrf_hash()]);
    }

    /**
     * List All Users in a Datatable
     */
    /** Role ids that are MEMBERS — brokers, investors and company brokers. */
    private const MEMBER_ROLE_IDS = [3, 4];   // 3 = User, 4 = Company

    /**
     * List All Unverified Users (the default) in a Datatable.
     */
    public function list(){
        return $this->renderUserList(false);
    }

    /**
     * List ALL member users, verified and unverified alike, with edit access.
     *
     * A separate URL on purpose — this and list() used to be the SAME url
     * (/users/list, with ?scope=all distinguishing "All Users" from
     * "Unverified Users"), but the sidebar's active-link highlighter
     * (initLeftSidebar() in assets/js/app.js) compares link hrefs to the
     * current URL with its OWN query string stripped, while leaving each
     * candidate link's query string intact — so a bare /users/list link
     * always "wins" the match and a /users/list?scope=all link never does.
     * Giving this its own path sidesteps that without touching the shared
     * menu script every sidebar link across the app relies on.
     */
    public function listAll(){
        return $this->renderUserList(true);
    }

    public function deleted(){
        $users = $this->userModel->onlyDeleted()->whereIn('role_id', self::MEMBER_ROLE_IDS)
            ->where('is_ledger_account', 0)->orderBy('deleted_at', 'DESC')->findAll();

        // Resolve each archived member's chosen commission destination by
        // name, so it's traceable here too, not only on the network tree.
        $reassignIds = array_values(array_unique(array_filter(
            array_map(static fn($u) => (int) ($u['commission_reassign_to'] ?? 0), $users)
        )));
        if (!empty($reassignIds)) {
            $names = [];
            foreach ($this->userModel->withDeleted()->select('id, first_name, last_name')
                        ->whereIn('id', $reassignIds)->findAll() as $r) {
                $names[(int) $r['id']] = trim($r['first_name'] . ' ' . $r['last_name']);
            }
            foreach ($users as &$u) {
                $u['commission_reassign_to_name'] = !empty($u['commission_reassign_to'])
                    ? ($names[(int) $u['commission_reassign_to']] ?? null)
                    : null;
            }
            unset($u);
        }

        return view('users/list', ['csrf_token' => csrf_token(), 'csrf_hash' => csrf_hash(), 'userswithpp' => $users, 'showAll' => true, 'archived' => true, 'pageTitle' => 'Deleted Users']);
    }

    private function renderUserList(bool $showAll){
        // Ledger accounts (see add_is_ledger_account_users.sql) are
        // deliberately not real members. They must never leak into the
        // member lists: this is also what was making a brand-new,
        // not-yet-email-verified ledger account
        // show a green "Verified" badge here (this page reads the KYC-stage
        // `verified` field, which is set to 3 on a ledger account on purpose
        // to skip the member KYC/payment gate — that's an unrelated meaning
        // from "has confirmed their email", which is what actually matters
        // for one of these).
        $query = $this->userModel
            ->whereIn('role_id', self::MEMBER_ROLE_IDS)
            ->where('is_ledger_account', 0)
            ->orderBy('id', 'DESC');
        if (!$showAll) {
            $query->where('verified !=', 3);
        }
        $userData = $query->findAll();

        // Pass CSRF token and hash to the view
        $data = [
            'csrf_token'  => csrf_token(),
            'csrf_hash'   => csrf_hash(),
            'userswithpp' => $userData,
            'showAll'     => $showAll,
            'pageTitle'   => $showAll ? 'All Users' : 'Unverified Users',
        ];
        return view('users/list', $data);

    }

    /**
     * List All Verified Users in a Datatable
     */
    public function verifyProfile()
    {
        $json = fn (array $data) => $this->response->setJSON($data + ['csrf' => csrf_hash()]);
        if (strtolower((string) session()->get('role_name')) !== 'admin') {
            return $json(['status' => 'error', 'message' => 'Only an administrator can verify a member.']);
        }
        $id = (int) ($this->jsonBody(true)['user_id'] ?? 0);
        $user = $id > 0 ? $this->userModel->find($id) : null;
        if (!$user || !in_array((int) $user['role_id'], self::MEMBER_ROLE_IDS, true)) {
            return $json(['status' => 'error', 'message' => 'Member not found.']);
        }
        if (!in_array((int) $user['verified'], [0, 1, 2, 6], true)) {
            return $json(['status' => 'error', 'message' => 'This account is not awaiting profile verification.']);
        }
        // Profile approval is separate from email confirmation. Broker
        // registration is free, so this action must not imply a payment step.
        if (!$this->userModel->update($id, ['verified' => 2, 'profile_upd' => 1])) {
            return $json(['status' => 'error', 'message' => 'Could not verify this profile.']);
        }
        try {
            $this->activityLogModel->logActivity('Admin approved member profile', 'users', $id);
        } catch (\Throwable $e) {
            log_message('error', 'Profile approval audit failed for user ' . $id . ': ' . $e->getMessage());
        }
        return $json(['status' => 'success', 'message' => 'Profile verified. The member can continue with KYC completion.']);
    }

    public function vlist(?string $typeSegment = null){
        // investor | broker narrows the list to one member type; anything
        // else (or nothing) is the combined list. The same view and the same
        // DataTable endpoint serve all three — the type just travels along
        // with every AJAX request the table makes.
        //
        // Accepts the type as a path segment (/vlist/investor) — the sidebar
        // link uses this form so it can be told apart from plain /vlist by
        // the shared active-link highlighter (see Routes.php). The old
        // ?type= query form still works for anything else that links here.
        $type = strtolower(trim((string) ($typeSegment ?? $this->request->getGet('type'))));
        if (!in_array($type, ['investor', 'broker', 'subbroker'], true)) {
            $type = '';
        }

        // Pass CSRF token and hash to the view
        $data = [
            'csrf_token' => csrf_token(),
            'csrf_hash'  => csrf_hash(),
            'listType'   => $type,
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
        // 'Part' is NOT a pending status — it means a partial instalment has
        // already been admin-verified (money received); see
        // PaymentModel::VERIFIED_STATUSES. Including it here made every member
        // who ever paid in instalments (i.e. almost everyone) show up as having
        // a pending payment forever, even once fully paid. Only 'Pending' (not
        // yet gateway-confirmed), 'New' and 'AVerified' (both stages of the
        // maker-checker flow not yet complete) are genuinely unverified.
        $pendingPaymentUsers = \Config\Database::connect()->table('payments')
            ->select('id_user')
            ->whereIn('status', ['Pending', 'New', 'AVerified'])
            ->where('id_user IS NOT NULL', null, false);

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
                    ->groupStart()
                        ->where('users.verified', 2)
                        ->orWhereIn('users.id', $pendingPaymentUsers)
                    ->groupEnd()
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
                $row[] = esc($record->broker_investor === 'Investor' && (int) ($record->is_sub_broker ?? 0) === 1 ? 'Sub-Broker' : $record->broker_investor);
                $row[] = esc($record->rank_name);
                $row[] = esc($record->active_credit_note ?? 2);         // index 12
                $row[] = esc($record->is_partial_pay_allowed ?? 0);     // index 13: team partial pay
                $row[] = esc($record->set_partial_payment ?? 0);        // index 14: user partial pay
                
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
            // Headline counts over ALL verified members — not just this page
            // of them — so the stat cards stay right under search and paging.
            'stats'           => $userModel->verified_stats(),
            'type'            => $userModel->verifiedTypeFilter(),
        ];

        // var_dump(($output));exit();

        return $this->response->setJSON($output);
    }


    /**
     * Toggle set_partial_payment for a user.
     * POST users/setPartialPayment
     */
    public function setPartialPayment()
    {
        $id    = (int) $this->request->getPost('user_id');
        $value = (int) $this->request->getPost('value');

        if (!$id || !in_array($value, [0, 1])) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid request.', 'csrf' => csrf_hash()]);
        }

        $user = $this->userModel->find($id);
        if (!$user) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'User not found.', 'csrf' => csrf_hash()]);
        }

        // $this->userModel->update($id, ['is_partial_payment_allowed' => $value]);
        $this->userModel->update($id, ['is_partial_pay_allowed' => $value]);
        // $this->userModel->update($id, ['set_partial_payment' => $value]);
        $label = $value ? 'enabled' : 'disabled';
        return $this->response->setJSON([
            'status'  => 'success',
            'message' => "Partial payment {$label} for user #{$id}.",
            'csrf'    => csrf_hash(),
        ]);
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
        $sponsorCount = \Config\Database::connect()->table('users')
            ->select('COUNT(DISTINCT sponsor_id) AS total', false)
            ->where('verified', 5)->where('status', 'active')
            ->where('sponsor_id IS NOT NULL', null, false)
            ->where('sponsor_id !=', '')
            ->get()->getRow('total');

        // Apply the same status, search and paging rules to rows and counts.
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
        $builder->where('u.status', 'active');
        $search = trim((string) ($this->request->getPost('search')['value'] ?? ''));
        if ($search !== '') {
            $builder->groupStart();
            foreach (['u.first_name', 'u.last_name', 'u.email', 'u.mobile', 'u.aadhar', 'u.pancard'] as $column) {
                $builder->orLike($column, $search);
            }
            $builder->groupEnd();
        }
        $builder->orderBy('u.id', 'DESC');
        $length = (int) $this->request->getPost('length');
        if ($length !== -1) {
            $builder->limit(max(1, $length), max(0, (int) $this->request->getPost('start')));
        }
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
            'stats'           => ['sponsors' => $sponsorCount],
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
            $row[] = esc($record->broker_investor ?? '');
            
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
            'stats'           => [
                'pending_kyc' => $recordsTotal,
            ],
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
            'stats'           => $userModel->company_stats(),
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
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()))->with('errors', $this->validator->getErrors());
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

    // ─────────────────────────────────────────────────────────────────────────
    // Admin account fixes — project-independent (touch only `users` + email).
    // ─────────────────────────────────────────────────────────────────────────

    /** True once the user has ANY payment on record (so type must not change). */
    private function userHasPayments(int $userId): bool
    {
        return (int) \Config\Database::connect()
            ->table('payments')->where('id_user', $userId)->countAllResults() > 0;
    }

    /**
     * Switch an Investor to Broker before their first payment.
     *
     * A Broker classification is permanent: buying units must never convert a
     * broker into an Investor, and neither an admin form nor a crafted request
     * may perform that conversion. Existing Investor accounts may still be
     * corrected to Broker before their first payment.
     */
    public function switchType()
    {
        if (!$this->validate(['user_id' => 'required|integer'])) {
            return redirect()->back()->with('error', 'Invalid request.');
        }
        $userId = (int) $this->request->getPost('user_id');
        $user   = $this->userModel->find($userId);
        if (!$user) {
            return redirect()->back()->with('error', 'User not found.');
        }

        $current = (string) ($user['broker_investor'] ?? '');
        if (!in_array($current, ['Broker', 'Investor'], true)) {
            return redirect()->back()->with('error', 'This account has no Broker/Investor type set, so it cannot be switched.');
        }

        if ($current === 'Broker') {
            return redirect()->back()->with('error', 'Broker accounts are permanent and cannot be changed to Investor.');
        }

        // The guard: money already in play means the flow is locked.
        if ($this->userHasPayments($userId)) {
            return redirect()->back()->with('error',
                'This account already has a payment on record, so its type can no longer be changed. '
                . 'Type can only be switched before the first payment.');
        }

        $target = 'Broker';
        $this->userModel->update($userId, ['broker_investor' => $target]);

        $this->activityLogModel->logActivity(
            "Changed account type {$current} → {$target} for {$user['email']} (pre-payment)",
            'users', $userId, (int) session()->get('user_id')
        );

        return redirect()->back()->with('success',
            esc($user['first_name'] . ' ' . $user['last_name']) . " is now a {$target}.");
    }

    /**
     * Reset a user's password to a fresh auto-generated one and email it to them.
     *
     * The admin never types or sees the password in normal flow — it is generated
     * to the app's complexity rule and sent to the member's email. If the mail
     * cannot be sent, the temporary password is shown to the admin once as a
     * fallback so it can be conveyed another way. Project-independent.
     */
    public function resetPassword()
    {
        if (!$this->validate(['user_id' => 'required|integer'])) {
            return redirect()->back()->with('error', 'Invalid request.');
        }
        $userId = (int) $this->request->getPost('user_id');
        $user   = $this->userModel->find($userId);
        if (!$user) {
            return redirect()->back()->with('error', 'User not found.');
        }
        if (empty($user['email'])) {
            return redirect()->back()->with('error', 'This account has no email address on file, so a reset cannot be emailed.');
        }

        $newPassword = $this->generateStrongPassword();

        // UserModel::hashPassword hashes 'password' on update automatically.
        $this->userModel->update($userId, ['password' => $newPassword]);

        $this->activityLogModel->logActivity(
            "Admin reset password for {$user['email']}",
            'users', $userId, (int) session()->get('user_id')
        );

        // Email it.
        $sent = false;
        try {
            $mail = \Config\Services::email();
            $mail->setFrom(config('Email')->fromEmail, config('Email')->fromName ?: 'Nivara Grand');
            $mail->setTo($user['email']);
            $mail->setSubject('Your Nivara Grand password has been reset');
            $mail->setMailType('html');
            $mail->setMessage(view('emails/password_reset_email', [
                'name'        => trim($user['first_name'] . ' ' . $user['last_name']),
                'email'       => $user['email'],
                'newPassword' => $newPassword,
                'loginUrl'    => site_url('login'),
            ]));
            $sent = (bool) $mail->send();
            if (!$sent) {
                log_message('error', 'Password reset email failed for ' . $user['email'] . ': ' . $mail->printDebugger(['headers']));
            }
        } catch (\Throwable $e) {
            log_message('error', 'Password reset email exception for ' . $user['email'] . ': ' . $e->getMessage());
        }

        if ($sent) {
            return redirect()->back()->with('success',
                'A new password has been generated and emailed to ' . esc($user['email']) . '.');
        }

        // Fallback: mail failed — surface the password to the admin ONCE so the
        // reset is not lost. It is already saved on the account.
        return redirect()->back()->with('warning',
            'Password was reset, but the email could not be sent. Give this temporary password to the member securely: '
            . esc($newPassword));
    }

    /**
     * A random password meeting the app's rule: 8+ chars with an upper, a lower,
     * a digit and a special from !@#$%^&*. Built by guaranteeing one of each,
     * then filling and shuffling, so it always validates.
     */
    private function generateStrongPassword(int $length = 12): string
    {
        $upper   = 'ABCDEFGHJKLMNPQRSTUVWXYZ';   // no I/O — avoids look-alikes
        $lower   = 'abcdefghijkmnpqrstuvwxyz';   // no l
        $digit   = '23456789';                   // no 0/1
        $special = '!@#$%^&*';
        $all     = $upper . $lower . $digit . $special;

        $pick = static fn(string $set) => $set[random_int(0, strlen($set) - 1)];

        $chars = [$pick($upper), $pick($lower), $pick($digit), $pick($special)];
        for ($i = count($chars); $i < max(8, $length); $i++) {
            $chars[] = $pick($all);
        }
        // Fisher–Yates shuffle so the guaranteed chars are not in fixed positions.
        for ($i = count($chars) - 1; $i > 0; $i--) {
            $j = random_int(0, $i);
            [$chars[$i], $chars[$j]] = [$chars[$j], $chars[$i]];
        }

        return implode('', $chars);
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

        $userId = (int) $this->request->getPost('updId');
        $updRank = (int) $this->request->getPost('updrank');
        $user = $userId > 0 && $updRank > 0 ? $this->userModel->find($userId) : null;

        if (!$user) {
            session()->setFlashdata('error', 'Your user profile could not be found.');
            return redirect()->to('/logout');
        }

        // Guard: the company/master account's rank is locked. It never earns
        // commission (its share falls to the Company pool regardless of rank),
        // and letting it sit above members is confusing/risky. Configurable id.
        $companyUserId = (int) ((new \App\Models\SettingModel())->getSetting('company_account_user_id') ?? '1');
        if ((int) $userId === $companyUserId) {
            $this->session->setFlashdata('error', 'The company/master account rank is locked and cannot be changed.');
            return redirect()->to('/users/vlist');
        }

        $previousRankId = (int) ($user['rank_id'] ?? 0);
        $this->manualRankUpgrade($userId, $updRank);
        $updatedUser = $this->userModel->find($userId);
        if ($previousRankId !== (int) $updRank
            && (int) ($updatedUser['rank_id'] ?? 0) === (int) $updRank) {
            (new \App\Services\RankNotifier())->upgraded(
                (int) $userId,
                (int) $updRank,
                (int) session()->get('user_id')
            );
            $this->session->setFlashdata('success', 'User Rank Updated Successfully.');
            $this->activityLogModel->logActivity('User:  '.$userId.'. Rank Manually Updated to '.$updRank.' Successfully', 'profile', $userId);
        } else {
            $this->session->setFlashdata('error', 'The selected rank must be higher than the user\'s current rank.');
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

        // 2. Fetch all ranks ordered by rank_value (seniority), NOT rank_id. The
        //    'starter' rank has the highest rank_id (21) but the LOWEST value
        //    (3.00), so rank_id comparisons mis-order it — e.g. they would refuse
        //    to upgrade a starter user to User because 21 >= 1. Compare by value.
        $allRanks = $this->rankModel->orderBy('rank_value', 'ASC')->findAll();

        // 3. Find the previous and new rank details first (need their rank_value).
        $previousRank = null;
        $newRank = null;
        foreach ($allRanks as $rank) {
            if ($rank->rank_id == $previousRankId) { $previousRank = $rank; }
            if ($rank->rank_id == $newRankId)      { $newRank = $rank; }
        }

        // Sanity check
        if (!$newRank) {
             return $this->response->setJSON(['status' => 'error', 'message' => 'New rank not found.']);
        }
        if (!$previousRank) {
             return $this->response->setJSON(['status' => 'error', 'message' => 'User\'s current rank not found.']);
        }
        $previousRankValue = (float) $previousRank->rank_value;
        $newRankValue      = (float) $newRank->rank_value;
        if ($previousRankValue >= $newRankValue) {
             return $this->response->setJSON(['status' => 'error', 'message' => 'User\'s current rank is already equal to or higher than the new rank.']);
        }

        // Collect every rank strictly between the current and target BY VALUE.
        $ranksToUpgrade = [];
        foreach ($allRanks as $rank) {
            if ((float) $rank->rank_value > $previousRankValue && (float) $rank->rank_value <= $newRankValue) {
                $ranksToUpgrade[] = $rank;
            }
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
     * Admin action: downgrade a user's rank to a lower rank.
     *
     * A downgrade reverses the reward records created during upgrades: every
     * `rank_upgrades` row for a rank ABOVE the new (lower) rank is removed
     * (the user no longer qualifies for those rewards). A single audit record
     * is then inserted to capture who downgraded the user and why, and the
     * user's `rank_id` is moved down.
     */
    public function downgradeUserRank()
    {
        $userId    = (int) $this->request->getPost('updId');
        $newRankId = (int) $this->request->getPost('downrank');
        $reason    = trim((string) $this->request->getPost('downgrade_reason'));

        $user = $this->userModel->find($userId);
        if (!$user) {
            $this->session->setFlashdata('error', 'The user profile could not be found.');
            return redirect()->to('/users/vlist');
        }

        // A reason is mandatory for any downgrade.
        if ($reason === '') {
            $this->session->setFlashdata('error', 'A reason is required to downgrade a user\'s rank.');
            return redirect()->back();
        }

        $previousRankId = (int) $user['rank_id'];

        // The target rank must exist and must be strictly lower BY VALUE (not by
        // rank_id) than the current rank. rank_id order != value order — the
        // 'starter' rank has the highest rank_id but the lowest value.
        $newRank      = $this->rankModel->find($newRankId);
        $previousRank = $this->rankModel->find($previousRankId);
        if (!$newRank) {
            $this->session->setFlashdata('error', 'The selected rank could not be found.');
            return redirect()->back();
        }
        $newRankValue      = (float) $newRank->rank_value;
        $previousRankValue = $previousRank ? (float) $previousRank->rank_value : $newRankValue;
        if ($newRankValue >= $previousRankValue) {
            $this->session->setFlashdata('error', 'The selected rank is not lower than the user\'s current rank.');
            return redirect()->back();
        }

        // 1. Remove the reward records for every rank ABOVE the new rank BY VALUE —
        //    the user no longer holds those ranks, so those incentive rows must go.
        $higherRankIds = array_column(
            $this->rankModel->where('rank_value >', $newRankValue)->findAll(),
            'rank_id'
        );
        if (!empty($higherRankIds)) {
            $this->rankUpgradeModel
                ->where('user_id', $userId)
                ->whereIn('new_rank_id', $higherRankIds)
                ->delete();
        }

        // 2. Insert a single audit record capturing the downgrade and its reason.
        $downgradedBy = esc(session()->get('user_id'));
        $this->rankUpgradeModel->save([
            'user_id'          => $userId,
            'previous_rank_id' => $previousRankId,
            'new_rank_id'      => $newRankId,
            'rewards'          => 'NA',
            'reward_pic'       => $newRank->reward_pic ?? null,
            'upgraded_by'      => $downgradedBy,
            'upgrade_mode'     => 'Manual',
            'comments'         => 'DOWNGRADE: ' . $reason,
        ]);

        // 3. Move the user's rank down.
        $this->userModel->updateRank($userId, $newRankId);

        $this->session->setFlashdata('success', 'User Rank Downgraded Successfully.');
        $this->activityLogModel->logActivity(
            'User: ' . $userId . '. Rank Manually Downgraded from ' . $previousRankId . ' to ' . $newRankId . '. Reason: ' . $reason,
            'profile',
            $userId
        );

        return redirect()->to('/users/vlist');
    }

    /**
     * Send First Payment reminder emails
     */
    public function sendFirstPaymentReminderEmail()
    {
        // Get JSON data sent from the JavaScript fetch request or POST data
        $requestData = $this->jsonBody();
        
        $recipientName = $requestData->name ?? $this->request->getPost('name') ?? 'User';
        $recipientEmail = $requestData->email ?? $this->request->getPost('email') ?? '';

        // Validate that we actually received an email
        if (!filter_var($recipientEmail, FILTER_VALIDATE_EMAIL)) {
            return service('response')->setJSON([
                'status' => 'error', 
                'message' => 'No email address provided.',
                'csrf' => csrf_hash() // Send new token back
            ]);
        }

        $emailService = new \App\Services\EmailService();
        
        $reminderProjectName = '';
        $u = null;
        try {
            $u = $this->userModel->where('email', $recipientEmail)->first();
            if ($u) {
                $pend = \Config\Database::connect()->table('payments')
                    ->select('project_id')
                    ->where('id_user', (int) $u['id'])
                    ->where('project_id >', 0)
                    ->whereIn('status', ['Pending', 'New', 'AVerified', 'Part'])
                    ->orderBy('id', 'DESC')->limit(1)
                    ->get()->getRowArray();
                if ($pend) {
                    $reminderProjectName = (string) ((new \App\Models\ProjectModel())
                        ->find((int) $pend['project_id'])['project_name'] ?? '');
                }
            }
        } catch (\Throwable $e) {
            log_message('error', 'reminder project lookup failed: ' . $e->getMessage());
        }

        if (!$u) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Member not found.', 'csrf' => csrf_hash()]);
        }
        $recipientName = trim($u['first_name'] . ' ' . ($u['last_name'] ?? ''));
        $isSent = empty($u['email_conf'])
            ? $emailService->sendVerificationEmail($u['email'], $this->userModel->setVerificationCode((int) $u['id']), $recipientName)
            : $emailService->sendUserPendingPaymentReminderEmail($u['email'], $recipientName, $reminderProjectName);
        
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
        // Get JSON data sent from the JavaScript fetch request or POST data
        $requestData = $this->jsonBody();
        
        $recipientName = $requestData->name ?? $this->request->getPost('name') ?? 'User';
        $recipientEmail = $requestData->email ?? $this->request->getPost('email') ?? '';

        // Validate that we actually received an email
        if (empty($recipientEmail)) {
            return service('response')->setJSON([
                'status' => 'error', 
                'message' => 'No email address provided.',
                'csrf' => csrf_hash() // Send new token back
            ]);
        }

        $emailService = new \App\Services\EmailService();
        
        $user = $this->userModel->where('email', $recipientEmail)->first();
        if (!$user) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Member not found.', 'csrf' => csrf_hash()]);
        }
        $recipientName = trim($user['first_name'] . ' ' . ($user['last_name'] ?? ''));
        $isSent = empty($user['email_conf'])
            ? $emailService->sendVerificationEmail($user['email'], $this->userModel->setVerificationCode((int) $user['id']), $recipientName)
            : $emailService->sendUserProfileReminderEmail($user['email'], $recipientName);
        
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
     * AJAX endpoint to mark a user verified directly by Admin
     */
    public function verifyUser()
    {
        $userId = (int) $this->request->getPost('user_id');
        if ($userId <= 0) {
            return service('response')->setJSON([
                'status' => 'error',
                'message' => 'Invalid user ID.',
                'csrf' => csrf_hash()
            ]);
        }

        $user = $this->userModel->find($userId);
        if (!$user) {
            return service('response')->setJSON([
                'status' => 'error',
                'message' => 'User not found.',
                'csrf' => csrf_hash()
            ]);
        }

        // Set user verified (verified = 3 is Verified) and status active.
        // Also lift any credit-note block so the reactivated account can log in.
        $this->userModel->update($userId, [
            'verified'          => 3,
            'status'            => 'active',
            'is_blocked_for_cn' => 0,
        ]);

        $this->activityLogModel->logActivity('User #' . $userId . ' verified by Admin', 'users', $userId);

        return service('response')->setJSON([
            'status' => 'success',
            'message' => 'User verified successfully.',
            'csrf' => csrf_hash()
        ]);
    }

    // Fetch a single user's data for the edit modal
    public function getUser($id)
    {
        if (strtolower((string) session()->get('role_name')) !== 'admin'
            && (int) $id !== (int) session()->get('user_id')) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Access denied.']);
        }
        $user = $this->userModel->withDeleted()->find($id);
        if ($user) {
            unset($user['password'], $user['token'], $user['email_code'], $user['sms_code']);

            // Identity documents (and, since the storage fix, sometimes the
            // profile picture too) are saved as 'secure:<name>' and served
            // only through SecureFileController — base_url() + the raw
            // stored value is not a URL at all for those, which is why the
            // Edit User preview showed nothing for anyone whose docs went
            // through the newer private-upload path.
            helper('upload');
            $user['picture_url']       = secure_doc_url($user['picture']       ?? null, (int) $id, 'photo');
            $user['panimage_url']      = secure_doc_url($user['panimage']      ?? null, (int) $id, 'pan');
            $user['aadharfimage_url']  = secure_doc_url($user['aadharfimage']  ?? null, (int) $id, 'aadhar-front');
            $user['aadharbimage_url']  = secure_doc_url($user['aadharbimage']  ?? null, (int) $id, 'aadhar-back');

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

    /**
     * AJAX live uniqueness check for the edit-user modal. Confirms a value for a
     * unique field (email / mobile / PAN / Aadhaar) isn't already held by
     * ANOTHER user, excluding the user being edited.
     *
     * Route: GET /users/checkUnique?field=&value=&user_id=
     * Returns: { status, unique: bool, message }
     */
    public function checkUnique()
    {
        $field  = (string) $this->request->getGet('field');
        $value  = trim((string) $this->request->getGet('value'));
        $userId = (int) $this->request->getGet('user_id');

        // Whitelist the column — never interpolate an arbitrary field name.
        $labels = [
            'email'   => 'email',
            'mobile'  => 'mobile number',
            'pancard' => 'PAN',
            'aadhar'  => 'Aadhaar number',
        ];
        if (!isset($labels[$field])) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid field.']);
        }

        // Empty is treated as "nothing to clash with" (PAN/Aadhaar are optional;
        // required fields are still enforced on submit).
        if ($value === '') {
            return $this->response->setJSON(['status' => 'success', 'unique' => true, 'message' => '']);
        }

        if ($field === 'pancard') {
            $value = strtoupper($value);
        }

        $builder = $this->userModel->where($field, $value);
        if ($userId > 0) {
            $builder->where('id !=', $userId);
        }
        $exists = $builder->countAllResults() > 0;

        return $this->response->setJSON([
            'status'  => 'success',
            'unique'  => !$exists,
            'message' => $exists
                ? 'That ' . $labels[$field] . ' is already used by another user.'
                : 'Available.',
        ]);
    }

    // Update user data including file uploads
    public function updateUser()
    {
        $json = function (array $payload) {
            return $this->response->setJSON($payload + ['csrfName' => csrf_token(), 'csrfHash' => csrf_hash()]);
        };
        $id = (int) $this->request->getPost('user_id');
        if ($id <= 0) {
            return $json(['status' => 'error', 'message' => 'Invalid user.']);
        }

        if (!$this->userModel->find($id)) {
            return $json(['status' => 'error', 'message' => 'User not found.']);
        }
        // Validate every upload before moving files or updating user details.
        $uploads = [];
        $imageTypes = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
        foreach (['picture', 'panimage', 'aadharfimage', 'aadharbimage'] as $field) {
            $file = $this->request->getFile($field);
            if (!$file || $file->getError() === UPLOAD_ERR_NO_FILE) continue;
            if (!$file->isValid()) {
                return $json(['status' => 'error', 'message' => 'Upload failed for ' . $field . ': ' . $file->getErrorString()]);
            }
            if (!isset($imageTypes[$file->getMimeType()]) || @getimagesize($file->getTempName()) === false) {
                return $json(['status' => 'error', 'message' => 'Please select a valid JPG, PNG, WebP or GIF image for ' . $field . '.']);
            }
            $uploads[$field] = $file;
        }

        // Two callers share this endpoint:
        //   • the admin's Edit dialog (users/list) — every field incl. identity
        //     and account status;
        //   • a member's own profile page — the locked profile's "Edit Profile"
        //     dialog, which carries only address / DOB / profile picture.
        // A member may only ever touch their OWN row, and only those fields: name, email, mobile,
        // PAN / Aadhaar (numbers and images), GST status and account status were verified once
        // and change only through an administrator — whatever else the request carries is ignored.
        $isAdmin = strtolower((string) session()->get('role_name')) === 'admin';
        if (!$isAdmin && $id !== (int) session()->get('user_id')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'You can only update your own profile.', 'csrf' => csrf_hash()]);
        }
        if (!$isAdmin) {
            $uploads = array_intersect_key($uploads, ['picture' => true]);
        }

        // Validate the editable identity fields — only those the caller SENT.
        // A dialog that does not carry a field leaves it as it is; it must not
        // be reported missing, nor blanked. Uniqueness (email / mobile / PAN /
        // Aadhaar) is enforced here — there are no DB unique constraints —
        // each excluding THIS user's id so re-saving unchanged values is fine.
        $identityRules = [
            'first_name' => 'required|min_length[2]|max_length[100]',
            'last_name'  => 'permit_empty|max_length[100]',
            'email'      => "required|valid_email|is_unique[users.email,id,{$id}]",
            'mobile'     => "required|numeric|min_length[10]|max_length[11]|is_unique[users.mobile,id,{$id}]",
        ];
        $rules = $isAdmin ? [
            'pancard'    => "permit_empty|alpha_numeric|exact_length[10]|is_unique[users.pancard,id,{$id}]",
            'aadhar'     => "permit_empty|numeric|exact_length[12]|is_unique[users.aadhar,id,{$id}]",
        ] : [];
        if ($isAdmin) {
            $rules['password'] = 'permit_empty|min_length[6]|max_length[72]';
        } elseif ((string) $this->request->getPost('password') !== '') {
            return $json(['status' => 'error', 'message' => 'Only an administrator can set a password here.']);
        }
        $sentIdentity = [];
        foreach ($isAdmin ? $identityRules : [] as $field => $rule) {
            if ($this->request->getPost($field) !== null) {
                $rules[$field]        = $rule;
                $sentIdentity[$field] = trim((string) $this->request->getPost($field));
            }
        }
        $messages = [
            'email'   => ['is_unique' => 'That email is already used by another user.'],
            'mobile'  => ['is_unique' => 'That mobile number is already used by another user.'],
            'pancard' => ['is_unique' => 'That PAN is already used by another user.'],
            'aadhar'  => ['is_unique' => 'That Aadhaar number is already used by another user.'],
        ];
        if ($rules !== [] && !$this->validate($rules, $messages)) {   // validate() fails on an empty rule set (a member's dialog)
            return $json([
                'status'  => 'error',
                'message' => implode(' ', $this->validator->getErrors()),
                'csrf'    => csrf_hash(),
            ]);
        }

        // Text Data
        $updateData = $sentIdentity + [
            // Feeds the model's is_unique[users.email,id,{id}] placeholder so the
            // row being edited is excluded from its own uniqueness check. Not an
            // allowed field, so it is stripped before the write.
            'id' => $id,
        ];
        foreach (['date_birth', 'address', 'city', 'state', 'pincode', 'country'] as $field) {
            if ($this->request->getPost($field) !== null) {
                $updateData[$field] = $this->request->getPost($field);
            }
        }
        if ($this->request->getPost('password') !== null && trim((string) $this->request->getPost('password')) !== '') {
            $updateData['password'] = (string) $this->request->getPost('password');
        }
        if ($isAdmin && $this->request->getPost('is_gst_registered') !== null) {
            $updateData['is_gst_registered'] = (int) ($this->request->getPost('is_gst_registered') === '1');
        }
        // Account status is the admin's to set; a member's own dialog carries
        // the field too, but it is ignored for them.
        if ($isAdmin && in_array($this->request->getPost('status'), ['active', 'inactive'], true)) {
            $updateData['status'] = $this->request->getPost('status');
            // Reactivating from the edit modal must also lift a credit-note
            // block, so the member is not left "active but cannot log in".
            if ($this->request->getPost('status') === 'active') {
                $updateData['is_blocked_for_cn'] = 0;
            }
        }
        if ($isAdmin && (string) $this->request->getPost('password') !== '') {
            $updateData['password'] = (string) $this->request->getPost('password');
        }

        // PAN / Aadhaar: only overwrite when a value is entered; a blank field
        // keeps the existing stored value (never wipes it).
        $pan    = $isAdmin ? strtoupper(trim((string) $this->request->getPost('pancard'))) : '';
        $aadhar = $isAdmin ? trim((string) $this->request->getPost('aadhar')) : '';
        if ($pan !== '')    { $updateData['pancard'] = $pan; }
        if ($aadhar !== '') { $updateData['aadhar']  = $aadhar; }

        // Perform the update. Catch a DB unique-constraint race (email / mobile /
        // PAN / Aadhaar) and surface a friendly message instead of a 500.
        $movedFiles = [];
        try {
            helper('upload');
            foreach ($uploads as $field => $file) {
                $newName = bin2hex(random_bytes(16)) . '.' . $imageTypes[$file->getMimeType()];
                if ($field === 'picture') {   // the photo is shown across team pages
                    $file->move(FCPATH . 'uploads/', $newName);
                    $updateData[$field] = 'uploads/' . $newName;
                    $movedFiles[]       = FCPATH . 'uploads/' . $newName;
                } else {                      // identity documents stay outside the web folder
                    $updateData[$field] = store_private_upload($file, $newName);
                    $movedFiles[]       = private_upload_path($updateData[$field]);
                }
            }
            // Model validation also needs the current ID when re-saving the same email.
            $this->userModel->setValidationRule('email', "required|valid_email|is_unique[users.email,id,{$id}]");
            $ok = $this->userModel->update($id, $updateData);
        } catch (\Throwable $e) {
            $dup = $this->duplicateFieldMessage($e);
            if ($dup === null) {
                log_message('error', 'updateUser failed: ' . $e->getMessage());
            }
            foreach ($movedFiles as $path) { if (is_file($path)) unlink($path); }
            return $json(['status' => 'error', 'message' => $dup ?? 'Failed to update user.']);
        }

        if ($ok) {
            return $json(['status' => 'success', 'message' => 'User updated successfully!']);
        }
        foreach ($movedFiles as $path) { if (is_file($path)) unlink($path); }
        return $json(['status' => 'error', 'message' => implode(' ', $this->userModel->errors()) ?: 'Failed to update user.']);
    }

    /**
     * AJAX: search active users by name or email. Used by the admin
     * Notifications composer's "Single User" target picker.
     *
     * Route: GET /users/searchActive?q=<query>
     * Returns: JSON array [{id, first_name, last_name, email}, …]
     */
    public function searchActive()
    {
        // Admin-only: only admins compose notifications.
        if (strtolower((string) session()->get('role_name')) !== 'admin') {
            return $this->response
                ->setStatusCode(401)
                ->setContentType('application/json')
                ->setJSON(['error' => 'Unauthorized']);
        }
    
        $q = trim((string) $this->request->getGet('q'));
        if (mb_strlen($q) < 2) {
            return $this->response
                ->setContentType('application/json')
                ->setJSON([]);
        }
    
        $userModel = $this->userModel
            ->select('id, first_name, last_name, email')
            ->groupStart()
                ->like('first_name', $q)
                ->orLike('last_name', $q)
                ->orLike('email', $q);
        // Also match by exact user id — useful once you already know a
        // record's id (e.g. from the archive commission-destination picker)
        // and just want to confirm/select it rather than search by name.
        if (ctype_digit($q)) {
            $userModel->orWhere('id', (int) $q);
        }
        $rows = $userModel->groupEnd()
            ->where('status', 'active')
            ->orderBy('first_name', 'ASC')
            ->limit(20)
            ->findAll();
    
        return $this->response
            ->setContentType('application/json')
            ->setJSON($rows);
    }

    /** Members who refer or earn commission, with their RERA agent number: the ones without it come first. */
    public function reraAgents()
    {
        $db   = db_connect();
        $rows = $db->table('users u')
            ->select('u.id, u.first_name, u.last_name, u.email, u.mobile, u.broker_investor, u.is_sub_broker, u.rera_agent_no')
            ->groupStart()
                ->where('u.broker_investor', 'Broker')
                ->orWhere('u.id IN (SELECT DISTINCT id_user FROM incomes)', null, false)
                ->orWhere("u.rera_agent_no <>", '')
            ->groupEnd()
            ->orderBy("u.rera_agent_no <> ''", 'ASC', false)->orderBy('u.first_name', 'ASC')
            ->get()->getResultArray();

        return view('users/rera_agents', ['title' => 'RERA agent numbers', 'rows' => $rows]);
    }
}
