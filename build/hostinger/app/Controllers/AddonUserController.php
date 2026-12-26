<?php // app/Controllers/AddonUserController.php

namespace App\Controllers;

use App\Models\AddonUserModel;
use App\Models\UserModel;

class AddonUserController extends BaseController
{
    protected AddonUserModel $addonModel;
    protected UserModel      $userModel;

    // Relations list — used in views and validation
    public const RELATIONS = [
        'Spouse', 'Son', 'Daughter', 'Father', 'Mother',
        'Brother', 'Sister', 'Grand Father', 'Grand Mother',
        'Uncle', 'Aunt', 'Other',
    ];

    // Upload config
    private const UPLOAD_PATH  = FCPATH . 'uploads/addon_users/';
    private const MAX_SIZE_KB  = 2048; // 2 MB per file
    private const ALLOWED_MIME = ['image/jpeg', 'image/png', 'image/webp'];

    public function __construct()
    {
        $this->addonModel = new AddonUserModel();
        $this->userModel  = new UserModel();
    }

    // ══════════════════════════════════════════════════════════
    //  ADD — Show form
    //  GET  profile/addon/add/{main_user_id}
    // ══════════════════════════════════════════════════════════
    public function add(int $mainUserId): string|\CodeIgniter\HTTP\RedirectResponse
    {
        $mainUser = $this->userModel->find($mainUserId);
        if (!$mainUser) {
            return redirect()->to(site_url('users/list'))
                             ->with('error', 'User not found.');
        }

        $data = [
            'main_user'  => $mainUser,
            'relations'  => self::RELATIONS,
            'csrf_token' => csrf_token(),
            'csrf_hash'  => csrf_hash(),
        ];

        return view('addon_users/add', $data);
    }

    // ══════════════════════════════════════════════════════════
    //  STORE — Process form
    //  POST profile/addon/store
    // ══════════════════════════════════════════════════════════
    public function store(): \CodeIgniter\HTTP\RedirectResponse
    {
        $mainUserId = (int)$this->request->getPost('main_user_id');
        $mainUser   = $this->userModel->find($mainUserId);

        if (!$mainUser) {
            return redirect()->back()->with('error', 'Invalid main user.');
        }

        // ── Basic validation ──────────────────────────────────
        $rules = [
            'relation'   => 'required|in_list[' . implode(',', self::RELATIONS) . ']',
            'first_name' => 'required|min_length[2]|max_length[80]',
            'last_name'  => 'required|min_length[2]|max_length[80]',
            'email'      => 'required|valid_email',
            'mobile'     => 'required|min_length[10]|max_length[15]',
            'date_birth' => 'permit_empty|valid_date',
            'gender'     => 'permit_empty|in_list[Male,Female,Other,]',
            'aadhar'     => 'required|exact_length[12]|is_natural',
            'pancard'    => 'required|min_length[10]|max_length[10]',
            'address'    => 'required|max_length[255]',
            'city'       => 'required|max_length[80]',
            'state'      => 'required|max_length[10]',
            'pincode'    => 'required|min_length[6]|max_length[10]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                             ->withInput()
                             ->with('errors', $this->validator->getErrors());
        }

        // ── Uniqueness: an add-on user is a real person, so email / mobile /
        //    PAN / Aadhaar must be unique across the WHOLE system — not held by
        //    any main user (users) NOR any other add-on user (addon_users).
        //    Normalise to the stored form before comparing.
        $normEmail  = strtolower(trim((string) $this->request->getPost('email')));
        $normMobile = trim((string) $this->request->getPost('mobile'));
        $normPan    = strtoupper(trim((string) $this->request->getPost('pancard')));
        $normAadhar = preg_replace('/\D/', '', (string) $this->request->getPost('aadhar'));

        $conflicts = $this->identityConflicts($normEmail, $normMobile, $normPan, $normAadhar);
        if (!empty($conflicts)) {
            return redirect()->back()->withInput()->with('errors', $conflicts);
        }

        // ── Handle file uploads ───────────────────────────────
        $uploadDir = self::UPLOAD_PATH;
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileFields  = ['picture', 'aadharfimage', 'aadharbimage', 'panimage'];
        $uploadedPaths = [];
        $uploadErrors  = [];

        foreach ($fileFields as $field) {
            $file = $this->request->getFile($field);
            if ($file && $file->isValid() && !$file->hasMoved()) {
                // Validate type & size
                if (!in_array($file->getMimeType(), self::ALLOWED_MIME)) {
                    $uploadErrors[] = ucfirst($field) . ': Only JPG, PNG, WEBP allowed.';
                    continue;
                }
                if ($file->getSizeByUnit('kb') > self::MAX_SIZE_KB) {
                    $uploadErrors[] = ucfirst($field) . ': File must be under 2 MB.';
                    continue;
                }
                if ($field === 'picture') {
                    $newName = $file->getRandomName();
                    $file->move($uploadDir, $newName);
                    $uploadedPaths[$field] = 'uploads/addon_users/' . $newName;
                } else {   // identity documents stay outside the web folder
                    helper('upload');
                    $uploadedPaths[$field] = store_private_upload($file);
                }
            } else {
                // Required documents
                if (in_array($field, ['aadharfimage', 'aadharbimage', 'panimage'])) {
                    $uploadErrors[] = ucfirst($field) . ' is required.';
                }
            }
        }

        if (!empty($uploadErrors)) {
            // Clean up any already-moved files
            helper('upload');
            foreach ($uploadedPaths as $path) {
                delete_stored_upload($path);
            }
            return redirect()->back()
                             ->withInput()
                             ->with('errors', $uploadErrors);
        }

        // ── Insert ────────────────────────────────────────────
        $addonData = [
            'main_user_id' => $mainUserId,
            'sponsor_id'   => $mainUser['sponsor_id'] ?? '',  // same sponsor as main user
            'relation'     => $this->request->getPost('relation'),
            'first_name'   => esc($this->request->getPost('first_name')),
            'last_name'    => esc($this->request->getPost('last_name')),
            'email'        => strtolower(trim($this->request->getPost('email'))),
            'mobile'       => trim($this->request->getPost('mobile')),
            'date_birth'   => $this->request->getPost('date_birth') ?: null,
            'gender'       => $this->request->getPost('gender') ?: '',
            'address'      => esc($this->request->getPost('address')),
            'city'         => esc($this->request->getPost('city')),
            'state'        => esc($this->request->getPost('state')),
            'pincode'      => esc($this->request->getPost('pincode')),
            'country'      => esc($this->request->getPost('country') ?: 'IN'),
            'aadhar'       => preg_replace('/\D/', '', $this->request->getPost('aadhar')),
            'pancard'      => strtoupper(trim($this->request->getPost('pancard'))),
            'notes'        => esc($this->request->getPost('notes') ?: ''),
            'verified'     => 0,  // pending
        ] + $uploadedPaths;

        try {
            $this->addonModel->insert($addonData);
        } catch (\Throwable $e) {
            $dup = $this->duplicateFieldMessage($e);
            if ($dup === null) { log_message('error', 'addon user insert failed: ' . $e->getMessage()); }
            helper('upload');
            foreach ($uploadedPaths as $path) { delete_stored_upload($path); }  // don't orphan uploads
            return redirect()->back()->withInput()->with('error', $dup ?? 'Could not add the add-on user. Please try again.');
        }

        // Redirect based on where the request came from
        if ($this->request->getPost('from') === 'profile') {
            return redirect()->to(site_url('profile/?tab=addon'))
                             ->with('success', 'Family member submitted successfully and is pending review.');
        }

        return redirect()->to(site_url('profile/viewuser/' . $mainUserId . '?tab=addon'))
                         ->with('success', 'Addon user added successfully and pending review.');
    }

    /**
     * Returns a field=>message map for any identity value (email/mobile/PAN/
     * Aadhaar) already held by a MAIN user (users) or ANOTHER add-on user
     * (addon_users). Empty array = all clear. $excludeAddonId skips a row when
     * re-checking an existing add-on user.
     */
    private function identityConflicts(string $email, string $mobile, string $pan, string $aadhar, ?int $excludeAddonId = null): array
    {
        $db     = \Config\Database::connect();
        $errors = [];
        $checks = [
            'email'   => ['val' => $email,  'label' => 'email address'],
            'mobile'  => ['val' => $mobile, 'label' => 'mobile number'],
            'pancard' => ['val' => $pan,    'label' => 'PAN'],
            'aadhar'  => ['val' => $aadhar, 'label' => 'Aadhaar number'],
        ];
        foreach ($checks as $col => $c) {
            if ($c['val'] === '') {
                continue;
            }
            $inUsers = $db->table('users')->where($col, $c['val'])->countAllResults() > 0;

            $ab = $db->table('addon_users')->where($col, $c['val']);
            if ($excludeAddonId) {
                $ab->where('id !=', $excludeAddonId);
            }
            $inAddon = $ab->countAllResults() > 0;

            if ($inUsers || $inAddon) {
                $errors[$col] = 'That ' . $c['label'] . ' is already registered (by a main user or another add-on user).';
            }
        }
        return $errors;
    }

    // ══════════════════════════════════════════════════════════
    //  VIEW — Single addon user detail (admin page OR JSON for modal)
    //  GET  profile/addon/view/{id}
    //  GET  profile/addon/view/{id}?json=1   → returns JSON for modal
    // ══════════════════════════════════════════════════════════
    public function view(int $id)
    {
        $addon = $this->addonModel->getDetailById($id);
        if (!$addon) {
            if ($this->request->getGet('json') == '1') {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Not found.']);
            }
            return redirect()->to(site_url('users/list'))
                             ->with('error', 'Addon user not found.');
        }

        // JSON mode — used by profile/index.php modal
        $addon = \App\Models\AddonUserModel::withDocLinks($addon);
        if ($this->request->getGet('json') == '1') {
            return $this->response->setJSON([
                'status' => 'success',
                'data'   => $addon,
            ]);
        }

        $data = [
            'addon'      => $addon,
            'relations'  => self::RELATIONS,
            'csrf_token' => csrf_token(),
            'csrf_hash'  => csrf_hash(),
        ];

        return view('addon_users/view', $data);
    }

    // ══════════════════════════════════════════════════════════
    //  APPROVE — Admin approves an addon user
    //  POST profile/addon/approve  (AJAX)
    // ══════════════════════════════════════════════════════════
    public function approve(): \CodeIgniter\HTTP\ResponseInterface
    {
        $id = (int)$this->request->getPost('id');
        $addon = $this->addonModel->find($id);

        if (!$addon) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Not found.']);
        }

        $this->addonModel->update($id, ['verified' => 1, 'rejection_reason' => null]);

        $security = \Config\Services::security();
        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Addon user approved.',
            'csrf'    => $security->getHash(),
        ]);
    }

    // ══════════════════════════════════════════════════════════
    //  REJECT — Admin rejects with reason
    //  POST profile/addon/reject  (AJAX)
    // ══════════════════════════════════════════════════════════
    public function reject(): \CodeIgniter\HTTP\ResponseInterface
    {
        $id     = (int)$this->request->getPost('id');
        $reason = trim($this->request->getPost('reason') ?? '');
        $addon  = $this->addonModel->find($id);

        if (!$addon) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Not found.']);
        }
        if (empty($reason)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Rejection reason is required.']);
        }

        $this->addonModel->update($id, ['verified' => 5, 'rejection_reason' => $reason]);

        $security = \Config\Services::security();
        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Addon user rejected.',
            'csrf'    => $security->getHash(),
        ]);
    }

    // ══════════════════════════════════════════════════════════
    //  DELETE — Remove an addon user (soft: set verified = 9)
    //  POST profile/addon/delete  (AJAX)
    // ══════════════════════════════════════════════════════════
    public function delete(): \CodeIgniter\HTTP\ResponseInterface
    {
        $id    = (int)$this->request->getPost('id');
        $addon = $this->addonModel->find($id);

        if (!$addon) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Not found.']);
        }

        $this->addonModel->delete($id);

        $security = \Config\Services::security();
        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Addon user removed.',
            'csrf'    => $security->getHash(),
        ]);
    }

    // ══════════════════════════════════════════════════════════
    //  RECORDS — DataTables AJAX (admin global list)
    //  POST  profile/addon/records
    // ══════════════════════════════════════════════════════════
    public function records(): \CodeIgniter\HTTP\ResponseInterface
    {
        $records  = $this->addonModel->getDatatables();
        $total    = $this->addonModel->countAll();
        $filtered = $this->addonModel->countFiltered();

        $data = [];
        foreach ($records as $r) {
            $data[] = [
                $r['id'],
                esc($r['first_name'] . ' ' . $r['last_name']),
                esc($r['email']),
                esc($r['mobile']),
                esc($r['relation']),
                esc($r['main_user_name'] ?? '—'),
                esc($r['main_user_ref']  ?? '—'),
                (int)$r['verified'],
                esc($r['created_at']),
            ];
        }

        $security = \Config\Services::security();
        return $this->response->setJSON([
            'draw'            => intval($this->request->getPost('draw')),
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data'            => $data,
            'newCsrfHash'     => $security->getHash(),
            'csrfTokenName'   => $security->getTokenName(),
        ]);
    }

    // ══════════════════════════════════════════════════════════
    //  GLOBAL LIST — Admin page showing all addon users
    //  GET  profile/addon/list
    // ══════════════════════════════════════════════════════════
    public function list(): string
    {
        $data = [
            'csrf_token' => csrf_token(),
            'csrf_hash'  => csrf_hash(),
        ];
        return view('addon_users/list', $data);
    }

    // ══════════════════════════════════════════════════════════
    //  GET ADDON JSON — For inline panel in viewuser.php
    //  GET  profile/addon/foruser/{main_user_id}  (AJAX)
    // ══════════════════════════════════════════════════════════
    public function forUser(int $mainUserId): \CodeIgniter\HTTP\ResponseInterface
    {
        $addons = array_map([\App\Models\AddonUserModel::class, 'withDocLinks'], $this->addonModel->getByMainUser($mainUserId));
        return $this->response->setJSON([
            'status' => 'success',
            'data'   => $addons,
        ]);
    }
}