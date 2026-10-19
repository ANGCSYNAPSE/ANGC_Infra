<?php namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CouponModel;

class CouponController extends BaseController
{
    protected $couponModel;

    public function __construct()
    {
        $this->couponModel = new CouponModel();
        // Helpers are loaded by BaseController, but ensure 'form' is available
        helper(['form', 'url', 'html']);
    }

    /**
     * Which project a credit note is priced against, and that project's live
     * unit price.
     *
     * Three screens used to hardcode `projects.id = 1` and then re-implement the
     * price-escalation maths inline. That was wrong twice over: it named the
     * wrong project the moment a second one went live, and the inline maths only
     * knew the LEGACY `price_increase_*` columns — it ignored
     * `project_pricing_tiers` entirely, and counted only Approved sales, not the
     * in-verification ones. So the price quoted on the credit-note screens could
     * differ from what the purchase flow actually charges.
     *
     * ProjectPricingService is the single pricing engine (same one the purchase
     * screen and the API use), so this defers to it rather than duplicating it.
     *
     * Resolution order: an explicit project → the admin's current dashboard
     * scope → the canonical project. Never a hardcoded 1.
     *
     * @return array{project: array|null, project_id: int|null, price: float, projects: array}
     */
    private function pricingContext($projectId = null): array
    {
        $projectModel = new \App\Models\ProjectModel();
        $projects     = $projectModel->orderBy('id', 'ASC')->findAll();

        $projectId = ($projectId !== null && $projectId !== '') ? (int) $projectId : null;

        if ($projectId === null) {
            $projectId = (new \App\Services\ProjectScopeService($projectModel))->resolve();
        }

        // Canonical fallback — the same "default project" every other money path
        // resolves to, rather than the literal 1.
        if ($projectId === null) {
            $projectId = (int) ($projects[0]['id'] ?? 0) ?: null;
        }

        $project = $projectId !== null ? $projectModel->find($projectId) : null;

        $price = 0.0;
        if ($project) {
            try {
                $priced = (new \App\Services\ProjectPricingService())->calculate($project);
                $price  = (float) ($priced['current_value_raw'] ?? $project['unit_base_price'] ?? 0);
            } catch (\Throwable $e) {
                // Never take a credit-note screen down over pricing: fall back to
                // the project's own base price and log it.
                log_message('error', 'CouponController pricing failed for project '
                    . $projectId . ': ' . $e->getMessage());
                $price = (float) ($project['unit_base_price'] ?? 0);
            }
        }

        return [
            'project'    => $project,
            'project_id' => $project ? (int) $project['id'] : null,
            'price'      => $price,
            'projects'   => $projects,
        ];
    }


    /**
     * Normalise a posted project_id.
     *
     * The form's "Any project (no restriction)" option posts an empty string,
     * and the column is `INT NULL` under STRICT_TRANS_TABLES — writing '' would
     * throw "Incorrect integer value". Empty means NULL: valid on any project.
     */
    private function normaliseProjectId($value): ?int
    {
        if ($value === null || $value === '' || (int) $value <= 0) {
            return null;
        }

        return (int) $value;
    }

    // R - READ (List)
    public function index()
    {
        // Project scope. A NULL project_id means the code is redeemable against
        // ANY project, so those stay visible under a scoped view.
        $scope     = new \App\Services\ProjectScopeService();
        $projectId = $scope->resolve();

        $couponBuilder = $this->couponModel
            ->select('coupons.*, projects.project_name')
            ->join('projects', 'projects.id = coupons.project_id', 'left')
            ->orderBy('coupons.id', 'DESC');

        if ($projectId !== null) {
            $couponBuilder->groupStart()
                          ->where('coupons.project_id', $projectId)
                          ->orWhere('coupons.project_id', null)
                          ->groupEnd();
        }

        $coupons = $couponBuilder->findAll();
        // Reflect uses recorded in payments (see CouponModel::syncUsage), so a
        // spent note is shown as Used rather than Available.
        foreach ($coupons as &$row) {
            if ((int) ($row['is_active'] ?? 0) === 1) {
                $row = $this->couponModel->syncUsage($row);
            }
        }
        unset($row);

        // ── Attach creator info so admins can verify user-issued notes ──
        // created_by_user_id: 0 => admin-created; >0 => issued by that user.
        $creatorIds = array_filter(array_unique(array_column($coupons, 'created_by_user_id')));
        $creators   = [];
        if (!empty($creatorIds)) {
            $rows = \Config\Database::connect()->table('users')
                        ->select('id, first_name, last_name, ref_code')
                        ->whereIn('id', $creatorIds)
                        ->get()->getResultArray();
            foreach ($rows as $u) {
                $creators[(int) $u['id']] = trim($u['first_name'] . ' ' . $u['last_name'])
                                          . (!empty($u['ref_code']) ? ' (' . $u['ref_code'] . ')' : '');
            }
        }
        // ── Attach assigned-broker info for bulk batches issued to a broker ──
        // assigned_broker_id: 0 => legacy anonymous pool; >0 => owned by broker.
        $brokerIds = array_filter(array_unique(array_column($coupons, 'assigned_broker_id')));
        $brokers   = [];
        if (!empty($brokerIds)) {
            $rows = \Config\Database::connect()->table('users')
                        ->select('id, first_name, last_name, ref_code')
                        ->whereIn('id', $brokerIds)
                        ->get()->getResultArray();
            foreach ($rows as $u) {
                $brokers[(int) $u['id']] = trim($u['first_name'] . ' ' . $u['last_name'])
                                         . (!empty($u['ref_code']) ? ' (' . $u['ref_code'] . ')' : '');
            }
        }
        foreach ($coupons as &$c) {
            $cid = (int) ($c['created_by_user_id'] ?? 0);
            $c['_created_by_name'] = $cid > 0 ? ($creators[$cid] ?? ('User #' . $cid)) : null;
            $bid = (int) ($c['assigned_broker_id'] ?? 0);
            $c['_assigned_broker_name'] = $bid > 0 ? ($brokers[$bid] ?? ('Broker #' . $bid)) : null;
        }
        unset($c);

        $data = array_merge([
            'coupons' => $coupons,
            'title' => 'Credit Notes Management'
        ], $scope->viewData());
        return view('coupons/index', $data);
    }

    // C - CREATE (Display Form)
    public function create()
    {
        $currentYear = date('Y');
        $lastCoupon = $this->couponModel->getLastCouponByYear($currentYear);

        // Assuming $lastCoupon['code'] contains "DF-2026-0030" from the database
        $nextSequence = 1; // Default fallback

        if (!empty($lastCoupon) && !empty($lastCoupon['code'])) {
            $parts = explode('-', $lastCoupon['code']);
            
            // Check if the 3rd part (the number) exists
            if (isset($parts[2])) {
                $nextSequence = (int)$parts[2] + 1; // Becomes 31
            }
        }

        // Format and build the new code
        $currentYear = date('Y'); // Or use $parts[1] to strictly follow the previous code's year
        $formattedSequence = str_pad($nextSequence, 4, '0', STR_PAD_LEFT);

        $newCouponCode = "DF-{$currentYear}-{$formattedSequence}"; 
        // Result: DF-2026-0031

        // Live unit price for the project this credit note applies to. Replaces
        // three copies of an inline calculation pinned to `projects.id = 1` that
        // ignored the per-project pricing tiers — see pricingContext().
        $pricing      = $this->pricingContext($this->request->getGet('project_id'));
        $currentPrice = $pricing['price'];

        $data = [
            'title' => 'Create New Credit Note',
            'last_code' => $newCouponCode,
            'current_unit_price' => round($currentPrice, 2),
            'projects' => $pricing['projects'],
            'selectedProjectId' => $pricing['project_id'],
        ];
        return view('coupons/form', $data);
    }

    // C - CREATE (Store Data)
    // public function store()
    // {
    //     $data = $this->request->getPost();

    //     if (!$this->couponModel->validate($data)) {
    //         return redirect()->back()->withInput()->with('errors', $this->couponModel->errors());
    //     }

    //     if ($this->couponModel->save($data)) {
    //         return redirect()->to('/coupons')->with('success', 'Coupon created successfully.');
    //     } else {
    //         return redirect()->back()->withInput()->with('error', 'Failed to save coupon.');
    //     }
    // }
    public function store()
    {
        $data = $this->request->getPost();
        $data['project_id'] = $this->normaliseProjectId($data['project_id'] ?? null);
        $data['usage_limit'] = \App\Models\CouponModel::USES_PER_NOTE;   // one note, one use
        $data['times_used']  = 0;

        if (!$this->couponModel->validate($data)) {
            return redirect()->back()->withInput()->with('errors', $this->couponModel->errors());
        }

        if ($this->couponModel->save($data)) {
            // --- UPDATE USER CREDIT NOTE STATUS ---
            if (!empty($data['user_id'])) {
                $userModel = new \App\Models\UserModel();
                $userModel->update($data['user_id'], ['active_credit_note' => 0]);
            }
            // --------------------------------------

            return redirect()->to('/coupons')->with('success', 'Coupon created successfully.');
        } else {
            return redirect()->back()->withInput()->with('error', 'Failed to save coupon.');
        }
    }

    // U - UPDATE (Display Form)
    public function edit($id = null)
    {
        $coupon = $this->couponModel->find($id);

        if (!$coupon) {
            return redirect()->to('/coupons')->with('error', 'Coupon not found.');
        }
        
        // One note, one use: once spent it is closed. Another use means a NEW
        // note for the member, issued from Credit Notes → Add.
        if (\App\Models\CouponModel::isSpent($coupon)) {
            return redirect()->to('/coupons')->with('warning',
                'Credit note ' . $coupon['code'] . ' has already been used and cannot be changed. Issue a new credit note for this member instead.');
        }

        $currentYear = date('Y');
        $lastCoupon = $this->couponModel->getLastCouponByYear($currentYear);

        // Assuming $lastCoupon['code'] contains "DF-2026-0030" from the database
        $nextSequence = 1; // Default fallback

        if (!empty($lastCoupon) && !empty($lastCoupon['code'])) {
            $parts = explode('-', $lastCoupon['code']);
            
            // Check if the 3rd part (the number) exists
            if (isset($parts[2])) {
                $nextSequence = (int)$parts[2] + 1; // Becomes 31
            }
        }

        // Format and build the new code
        $currentYear = date('Y'); // Or use $parts[1] to strictly follow the previous code's year
        $formattedSequence = str_pad($nextSequence, 4, '0', STR_PAD_LEFT);

        $newCouponCode = "DF-{$currentYear}-{$formattedSequence}"; 
        // Result: DF-2026-0031

        // Live unit price for the project this credit note applies to. Replaces
        // three copies of an inline calculation pinned to `projects.id = 1` that
        // ignored the per-project pricing tiers — see pricingContext().
        // An existing note is priced against ITS OWN project, not whatever the
        // admin happens to be scoped to — otherwise editing a project-1 note
        // while scoped to project 2 would quote the wrong unit value.
        $pricing      = $this->pricingContext($coupon['project_id'] ?? null);
        $currentPrice = $pricing['price'];

        $data = [
            'coupon' => $coupon,
            'title' => 'Edit Credit Note: ' . $coupon['code'],
            'last_code' => $newCouponCode,
            'current_unit_price' => round($currentPrice, 2),
            'projects' => $pricing['projects'],
            'selectedProjectId' => $coupon['project_id'] !== null
                ? (int) $coupon['project_id']
                : null,
        ];

        // $data = [
        //     'coupon' => $coupon,
        //     'title' => 'Edit Credit Note: ' . $coupon['code']
        // ];
        return view('coupons/form', $data);
    }

    // U - UPDATE (Update Data)
    public function update($id)
    {
        // Fetch the original coupon data
        $coupon = $this->couponModel->find($id);

        if (!$coupon) {
            return redirect()->to('/coupons')->with('error', 'Coupon not found for update.');
        }

        $post        = $this->request->getPost();
        $wantsActive = !empty($post['is_active']);

        // One note, one use: a spent note is closed for good.
        if (\App\Models\CouponModel::isSpent($coupon)) {
            return redirect()->to('/coupons')->with('warning',
                'Credit note ' . $coupon['code'] . ' has already been used and cannot be changed. Issue a new credit note for this member instead.');
        }

        $data = $post;
        // Unchecked switch posts nothing; without this an unticked note stayed active.
        $data['is_active'] = $wantsActive ? 1 : 0;
        // var_dump($data);exit();
        // The code never changes on edit, but validation requires it and the
        // unique rule needs the row id. Removing it made every edit of an
        // unused note fail validation, so e.g. switching it Inactive never saved.
        $data['code'] = $coupon['code'];
        $data['id']   = $id;
        $data['usage_limit'] = \App\Models\CouponModel::USES_PER_NOTE;   // never more than one use
        $data['project_id'] = $this->normaliseProjectId($data['project_id'] ?? null);
        
        // Pass the ID to the model's validation to ignore the current record's unique code
        if (!$this->couponModel->validate($data)) {
            return redirect()->back()->withInput()->with('errors', $this->couponModel->errors());
        }

        if ($this->couponModel->update($id, $data)) {
            return redirect()->to('/coupons')->with('success', 'Coupon updated successfully.');
        } else {
            return redirect()->back()->withInput()->with('error', 'Failed to update coupon.');
        }
    }

    // D - DELETE (Delete Record)
    public function delete($id)
    {
        if ($this->couponModel->delete($id)) {
            return redirect()->to('/coupons')->with('success', 'Coupon deleted successfully.');
        } else {
            return redirect()->to('/coupons')->with('error', 'Failed to delete coupon.');
        }
    }

    /**
     * Endpoint to fetch the last generated credit note code 
     * so the frontend can display the next sequence number.
     */
    public function get_last_code()
    {
        $request = service('request');
        $response = service('response');
        
        if (!$request->isAJAX()) {
            return $response->setStatusCode(403)->setBody('Direct access forbidden.');
        }

        $couponModel = new CouponModel();
        $currentYear = date('Y');
        $lastCoupon = $couponModel->getLastCouponByYear($currentYear);

        // Live unit price for the project this credit note applies to. Replaces
        // three copies of an inline calculation pinned to `projects.id = 1` that
        // ignored the per-project pricing tiers — see pricingContext().
        $pricing      = $this->pricingContext($this->request->getGet('project_id'));
        $currentPrice = $pricing['price'];

        return $response->setJSON([
            'last_code' => $lastCoupon['code'] ?? null,
            'current_unit_price' => round($currentPrice, 2),
            // Say WHICH project the quoted price belongs to, so the form can
            // show it and re-request when the project selector changes.
            'project_id' => $pricing['project_id'],
            'project_name' => $pricing['project']['project_name'] ?? null,
        ]);
    }

    /**
     * AJAX: Search users by name, email, or ref_code.
     * Also checks if the user is eligible for a new credit note.
     * Returns user details + eligibility status.
     */
    public function searchUser()
    {
        $request  = service('request');
        $response = service('response');

        if (!$request->isAJAX()) {
            return $response->setStatusCode(403)->setBody('Direct access forbidden.');
        }

        $query = trim($request->getGet('q') ?? '');

        if (strlen($query) < 2) {
            return $response->setJSON(['status' => 'error', 'message' => 'Enter at least 2 characters.', 'csrf' => csrf_hash()]);
        }

        $db      = \Config\Database::connect();
        $builder = $db->table('users');

        $results = $builder
            ->select('id, first_name, last_name, email, ref_code, active_credit_note')
            ->groupStart()
                ->like('first_name', $query)
                ->orLike('last_name', $query)
                ->orLike('email', $query)
                ->orLike('ref_code', $query)
                ->orLike(
                    "CONCAT(first_name, ' ', last_name)", $query
                )
            ->groupEnd()
            ->limit(10)
            ->get()
            ->getResultArray();

        if (empty($results)) {
            return $response->setJSON(['status' => 'empty', 'message' => 'No users found.', 'csrf' => csrf_hash()]);
        }

        // Credit note eligibility labels (mirrors pendingpayments.php)
        $cnLabels = [
            0 => ['label' => 'Active CN Exists',  'eligible' => false, 'badge' => 'danger'],
            1 => ['label' => 'CN Used – Unpaid',  'eligible' => false, 'badge' => 'warning'],
            2 => ['label' => 'Not Issued',         'eligible' => true,  'badge' => 'success'],
            3 => ['label' => 'Paid – Reissue OK',  'eligible' => true,  'badge' => 'success'],
        ];

        $users = [];
        foreach ($results as $user) {
            $cnStatus = (int)($user['active_credit_note'] ?? 2);
            $cnInfo   = $cnLabels[$cnStatus] ?? $cnLabels[2];
            $users[]  = [
                'id'                  => $user['id'],
                'name'                => $user['first_name'] . ' ' . $user['last_name'],
                'email'               => $user['email'],
                'ref_code'            => $user['ref_code'],
                'active_credit_note'  => $cnStatus,
                'cn_label'            => $cnInfo['label'],
                'cn_eligible'         => $cnInfo['eligible'],
                'cn_badge'            => $cnInfo['badge'],
            ];
        }

        return $response->setJSON(['status' => 'success', 'users' => $users, 'csrf' => csrf_hash()]);
    }

    /**
     * AJAX: Search BROKERS (broker_investor = 'Broker') by name / email /
     * ref_code, for the bulk-assign picker. Only brokers with a ref_code are
     * returned, since the ref_code is what gates redemption to their recruits.
     */
    public function searchBroker()
    {
        $request  = service('request');
        $response = service('response');

        if (!$request->isAJAX()) {
            return $response->setStatusCode(403)->setBody('Direct access forbidden.');
        }

        $query = trim($request->getGet('q') ?? '');
        if (strlen($query) < 2) {
            return $response->setJSON(['status' => 'error', 'message' => 'Enter at least 2 characters.', 'csrf' => csrf_hash()]);
        }

        $results = (new \App\Models\UserModel())
            ->select('id, first_name, last_name, email, ref_code')
            ->where('broker_investor', 'Broker')
            ->where('ref_code !=', '')
            ->groupStart()
                ->like('first_name', $query)
                ->orLike('last_name', $query)
                ->orLike('email', $query)
                ->orLike('ref_code', $query)
                ->orLike("CONCAT(first_name, ' ', last_name)", $query)
            ->groupEnd()
            ->limit(10)
            ->find();

        if (empty($results)) {
            return $response->setJSON(['status' => 'empty', 'message' => 'No matching brokers found.', 'csrf' => csrf_hash()]);
        }

        $brokers = array_map(static function ($u) {
            return [
                'id'       => (int) $u['id'],
                'name'     => trim($u['first_name'] . ' ' . $u['last_name']),
                'email'    => $u['email'],
                'ref_code' => $u['ref_code'],
            ];
        }, $results);

        return $response->setJSON(['status' => 'success', 'brokers' => $brokers, 'csrf' => csrf_hash()]);
    }

    public function generate()
    {
        $request = service('request');
        $response = service('response');
        
        if (!$request->isAJAX()) {
            return $response->setStatusCode(403)->setBody('Direct access forbidden.');
        }

        $data = $request->getJSON();
        if (empty($data)) {
            return $response->setJSON(['status' => 'error', 'message' => 'Invalid payload.', 'csrf' => csrf_hash()]);
        }

        // --- CREDIT NOTE ELIGIBILITY CHECK (Backend guard) ---
        if (!empty($data->uid)) {
            $userModel  = new \App\Models\UserModel();
            $targetUser = $userModel->find($data->uid);
            if ($targetUser) {
                $cnStatus = (int)($targetUser['active_credit_note'] ?? 2);
                if ($cnStatus < 2) {
                    $cnLabel = $cnStatus === 0 ? 'an active credit note already exists' : 'the credit note is used but payment is not yet complete';
                    return $response->setJSON([
                        'status'  => 'error',
                        'message' => "Cannot issue a credit note: {$cnLabel} for this user.",
                        'csrf'    => csrf_hash()
                    ]);
                }
            }
        }
        // ------------------------------------------------------

        // Backend Date Validation using strict Y-m-d string comparison
        if (empty($data->expiry)) {
            return $response->setJSON([
                'status' => 'error', 
                'message' => 'Expiration date is required.', 
                'csrf' => csrf_hash()
            ]);
        }

        // Validate the incoming format is strictly YYYY-MM-DD to safely compare strings
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $data->expiry)) {
            return $response->setJSON([
                'status' => 'error', 
                'message' => 'Invalid date format received.', 
                'csrf' => csrf_hash()
            ]);
        }

        $todayStr = date('Y-m-d');
        
        // Lexicographical string comparison (e.g., "2026-02-24" < "2026-02-25")
        if ($data->expiry < $todayStr) {
            return $response->setJSON([
                'status' => 'error', 
                'message' => 'The expiration date cannot be in the past.', 
                'csrf' => csrf_hash()
            ]);
        }

        $couponModel = new CouponModel();
        
        $currentYear = date('Y');
        $lastCoupon = $couponModel->getLastCouponByYear($currentYear);
        
        $nextSequence = 1; 
        if (!empty($lastCoupon) && !empty($lastCoupon['code'])) {
            $parts = explode('-', $lastCoupon['code']);
            if (isset($parts[2])) {
                $nextSequence = (int)$parts[2] + 1;
            }
        }

        $formattedSequence = str_pad($nextSequence, 4, '0', STR_PAD_LEFT);
        $newCouponCode = "DF-{$currentYear}-{$formattedSequence}";

        $insertData = [
            'code'         => $newCouponCode,
            'user_id'      => $data->uid ?? 0,
            'ref_code'     => $data->ref_code ?? '', // Updated mapping to securely save ref_code
            'description'  => $data->desc ?? 'Auto-generated',
            'type'         => $data->type ?? 'fixed',
            'value'        => $data->val ?? 0,
            'min_purchase' => $data->minp ?? 0,
            'usage_limit'  => \App\Models\CouponModel::USES_PER_NOTE,   // one note, one use 
            'times_used'   => 0,
            'expires_at'   => $data->expiry . ' 23:59:59', // Now guaranteed to exist based on validation
            'is_active'    => $data->is_active ?? 1, 
            // NULL when not specified = redeemable against any project.
            'project_id'   => $this->normaliseProjectId($data->project_id ?? null),
        ];

        if ($couponModel->insert($insertData)) {

            // --- UPDATE USER CREDIT NOTE STATUS ---
            if (!empty($data->uid)) {
                $userModel = new \App\Models\UserModel();
                $userModel->update($data->uid, ['active_credit_note' => 0]);
            }
            
            // --- SEND EMAIL NOTIFICATION ---
            if (!empty($data->email)) {
                // $emailService = \Config\Services::email();
                
                // // You can replace the message below with a view if you have an email template: 
                // // $message = view('emails/credit_note', ['code' => $newCouponCode, 'value' => $data->val]);
                
                // $emailService->setFrom(config('Email')->fromEmail ?? 'no-reply@yourdomain.com', 'System Admin');
                // $emailService->setTo($data->email);
                // $emailService->setSubject('Your New Credit Note: ' . $newCouponCode);
                // $emailService->setMessage("Hello {$data->desc},\n\nA new Credit Note ({$newCouponCode}) worth ₹{$data->val} has been generated for your account.\n\nThank you!");
                
                // $emailService->send();

                $recipientName = $data->desc ?? 'User';
                $recipientEmail = $data->email ?? '';
                $creditnote = $newCouponCode ?? '';

                $emailService = new \App\Services\EmailService();
                
                // Call the service with correctly ordered parameters
                $isSent = $emailService->sendUserCreditNoteEmail(
                    $recipientEmail, 
                    $recipientName,
                    $creditnote
                ); 
            }
            // -------------------------------

            return $response->setJSON([
                'status' => 'success',
                'message' => "Credit Note $newCouponCode successfully generated and sent via Email to User.",
                'coupon_code' => $newCouponCode,
                'csrf' => csrf_hash()
            ]);
        } else {
            return $response->setJSON(['status' => 'error', 'message' => 'Failed to save.', 'csrf' => csrf_hash()]);
        }
    }

    // =====================================================================
    // BULK BROKER COUPONS
    // ---------------------------------------------------------------------
    // A completely separate flow from create()/store()/generate() above.
    // It pre-generates N (50 / 100) unassigned credit notes for brokers,
    // carrying placeholder identity (user_id = 0, ref_code = '', name =
    // 'BROKER POOL') and is_bulk = 1. The real broker is stamped onto the
    // row automatically when the coupon is redeemed on a payment.
    //
    // Nothing here touches the single-coupon flow, so both run in parallel.
    // =====================================================================

    /**
     * Amount (₹) the broker still has to pay out of pocket. The bulk
     * coupon discounts (broker_registration_fee − this) so that, after
     * the credit note is applied, exactly this much remains payable.
     */
    private const BROKER_OUT_OF_POCKET = 100.00;

    /** Name shown on an unassigned bulk coupon until a broker redeems it. */
    private const BULK_PLACEHOLDER_NAME = 'BROKER POOL';

    /**
     * Reads the broker registration fee from the `settings` table.
     * This is the minimum cart value a broker must reach before a bulk
     * coupon can be applied. Never hardcoded — admins change it from the
     * settings screen. Falls back to 5100 if the row is missing.
     */
    private function getBrokerRegFee(): float
    {
        $settingModel = new \App\Models\SettingModel();
        $val = $settingModel->getSetting('broker_registration_fee');

        return (is_numeric($val) && (float) $val > 0) ? (float) $val : 5100.00;
    }

    /**
     * Face value of a bulk broker coupon = registration fee − the fixed
     * ₹100 the broker pays. Derived live from the setting so that if the
     * registration fee changes, the coupon value tracks it automatically
     * and the broker always pays exactly ₹100.
     */
    private function getBulkCouponValue(): float
    {
        return max(0.0, $this->getBrokerRegFee() - self::BROKER_OUT_OF_POCKET);
    }

    // C - BULK CREATE (Display Form)
    public function bulkCreate()
    {
        $currentYear  = date('Y');
        $nextSequence = $this->couponModel->getNextSequence($currentYear);
        $formattedSeq = str_pad($nextSequence, 4, '0', STR_PAD_LEFT);

        $data = [
            'title'         => 'Generate Bulk Broker Credit Notes',
            'next_code'     => "DF-{$currentYear}-{$formattedSeq}",
            'bulk_value'    => $this->getBulkCouponValue(),
            'min_purchase'  => $this->getBrokerRegFee(),
            'out_of_pocket' => self::BROKER_OUT_OF_POCKET,
        ];

        return view('coupons/bulk', $data);
    }

    // C - BULK CREATE (Store Data)
    public function bulkStore()
    {
        $request  = service('request');
        $response = service('response');

        if (!$request->isAJAX()) {
            return $response->setStatusCode(403)->setBody('Direct access forbidden.');
        }

        $data = $request->getJSON();
        if (empty($data)) {
            return $response->setJSON(['status' => 'error', 'message' => 'Invalid payload.', 'csrf' => csrf_hash()]);
        }

        // Project this batch belongs to. NULL = redeemable against any project,
        // which is the safe default for a broker pool issued before the project
        // is known.
        $bulkProjectId = $this->normaliseProjectId($data->project_id ?? null);

        // --- Quantity: only 50 or 100 are allowed ---
        $quantity = (int) ($data->quantity ?? 0);
        if (!in_array($quantity, [50, 100], true)) {
            return $response->setJSON([
                'status'  => 'error',
                'message' => 'Quantity must be either 50 or 100.',
                'csrf'    => csrf_hash()
            ]);
        }

        // --- Broker: the batch is issued FOR this specific broker. Their id +
        //     ref_code are stamped on every row so (a) the notes show on that
        //     broker's dashboard and (b) redemption is gated to registrants
        //     whose sponsor_id equals this ref_code (the broker's own recruits).
        $brokerId = (int) ($data->broker_id ?? 0);
        if ($brokerId <= 0) {
            return $response->setJSON([
                'status'  => 'error',
                'message' => 'Please select the broker these credit notes are for.',
                'csrf'    => csrf_hash()
            ]);
        }
        $broker = (new \App\Models\UserModel())
            ->select('id, first_name, last_name, ref_code, broker_investor, verified')
            ->find($brokerId);
        if (!$broker) {
            return $response->setJSON([
                'status'  => 'error',
                'message' => 'Selected broker was not found. Please pick the broker again.',
                'csrf'    => csrf_hash()
            ]);
        }
        if (strtolower((string) $broker['broker_investor']) !== 'broker') {
            return $response->setJSON([
                'status'  => 'error',
                'message' => 'The selected user is not a Broker. Bulk credit notes can only be issued to brokers.',
                'csrf'    => csrf_hash()
            ]);
        }
        if (empty($broker['ref_code'])) {
            return $response->setJSON([
                'status'  => 'error',
                'message' => 'The selected broker has no referral code yet, so redemption cannot be gated. Please try another broker.',
                'csrf'    => csrf_hash()
            ]);
        }
        $brokerName    = trim($broker['first_name'] . ' ' . $broker['last_name']);
        $brokerRefCode = $broker['ref_code'];

        // --- Expiry: required, strict Y-m-d, not in the past ---
        if (empty($data->expiry) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $data->expiry)) {
            return $response->setJSON([
                'status'  => 'error',
                'message' => 'A valid expiration date (YYYY-MM-DD) is required.',
                'csrf'    => csrf_hash()
            ]);
        }
        if ($data->expiry < date('Y-m-d')) {
            return $response->setJSON([
                'status'  => 'error',
                'message' => 'The expiration date cannot be in the past.',
                'csrf'    => csrf_hash()
            ]);
        }

        $currentYear  = date('Y');
        $minPurchase  = $this->getBrokerRegFee();           // = full registration fee
        $couponValue  = $this->getBulkCouponValue();        // = reg fee − ₹100 out-of-pocket

        // Guard: registration fee must exceed the broker's out-of-pocket
        // amount, otherwise the coupon value would be zero/negative.
        if ($couponValue <= 0) {
            return $response->setJSON([
                'status'  => 'error',
                'message' => 'Broker registration fee is too low to issue a coupon. Check the settings.',
                'csrf'    => csrf_hash()
            ]);
        }

        $expiresAt    = $data->expiry . ' 23:59:59';
        // Sequence advanced locally so the whole batch is contiguous and
        // we don't re-query the DB for every single row.
        $nextSequence = $this->couponModel->getNextSequence($currentYear);

        $created = [];
        $failed  = 0;

        for ($i = 0; $i < $quantity; $i++) {
            $code = "DF-{$currentYear}-" . str_pad($nextSequence, 4, '0', STR_PAD_LEFT);

            $insertData = [
                'code'               => $code,
                'user_id'            => 0,                          // REDEEMER — stamped at redemption
                'ref_code'           => '',                         // REDEEMER — stamped at redemption
                'description'        => self::BULK_PLACEHOLDER_NAME, // 'BROKER POOL' (redeemer name later)
                'type'               => 'fixed',
                'value'              => $couponValue,               // reg fee − ₹100
                'min_purchase'       => $minPurchase,               // broker_registration_fee
                'usage_limit'        => 1,
                'times_used'         => 0,
                'expires_at'         => $expiresAt,
                'is_active'          => 1,
                'is_bulk'            => 1,                           // marks the broker pool
                'assigned_broker_id' => $brokerId,                  // OWNER broker (this batch's owner)
                'assigned_ref_code'  => $brokerRefCode,             // OWNER ref_code — the redemption gate
                'assigned_at'        => date('Y-m-d H:i:s'),
                'project_id'         => $bulkProjectId,             // NULL = any project
            ];

            // The unique index on `code` is the safety net: if a parallel
            // run grabbed this number, skip it and move on without aborting
            // the whole batch.
            try {
                if ($this->couponModel->insert($insertData)) {
                    $created[] = $code;
                } else {
                    $failed++;
                }
            } catch (\Throwable $e) {
                log_message('error', 'bulkStore insert failed for ' . $code . ': ' . $e->getMessage());
                $failed++;
            }

            $nextSequence++;
        }

        if (empty($created)) {
            return $response->setJSON([
                'status'  => 'error',
                'message' => 'No coupons were generated. Please try again.',
                'csrf'    => csrf_hash()
            ]);
        }

        // Notify the broker that a batch was issued to them (in-app; a fresh
        // dedup_key each time so repeat batches each raise their own alert).
        try {
            (new \App\Models\NotificationModel())->notifyOnce($brokerId, [
                'title'      => count($created) . ' credit note(s) issued to you',
                'body'       => 'A batch of ' . count($created) . ' broker credit note(s) worth ₹'
                                . number_format($couponValue, 0) . ' each (codes ' . $created[0] . ' → '
                                . end($created) . ') has been issued to you. Share them with brokers you '
                                . 'refer — each lets them register for just ₹' . number_format(self::BROKER_OUT_OF_POCKET, 0)
                                . '. View the full list and usage under "My Credit Notes".',
                'kind'       => 'creditnote_batch',
                'severity'   => 'success',
                'link'       => '/brokercreditnotes',
                'created_by' => (int) session()->get('user_id'),
            ], 'cn-batch-' . $created[0]);
        } catch (\Throwable $e) {
            log_message('error', 'bulkStore notify failed: ' . $e->getMessage());
        }

        return $response->setJSON([
            'status'      => 'success',
            'message'     => count($created) . " credit note(s) issued to " . esc($brokerName) . " successfully"
                             . ($failed ? " ({$failed} skipped)." : "."),
            'count'       => count($created),
            'first_code'  => $created[0],
            'last_code'   => end($created),
            'codes'       => $created,
            'broker_name' => $brokerName,
            'csrf'        => csrf_hash()
        ]);
    }
}