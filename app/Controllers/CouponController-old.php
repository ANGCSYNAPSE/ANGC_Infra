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

    // R - READ (List)
    public function index()
    {
        $data = [
            'coupons' => $this->couponModel->orderBy('id', 'DESC')->findAll(),
            'title' => 'Coupon Management'
        ];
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

        // Fetch single Project to calculate dynamic pricing
        $db = \Config\Database::connect();
        $project = $db->table('projects')->where('id', 1)->get()->getRowArray();
        
        $currentPrice = 81000.00; // Fallback to base price

        if ($project) {
            $basePrice = (float) $project['unit_base_price'];
            $unitsSold = (int) $project['units_sold'];
            $threshold = (int) $project['price_increase_threshold'];
            $incValue = (float) $project['price_increase_value'];
            $incType = $project['price_increase_unit']; // e.g. 'percentage'

            // Floor division to find how many times the threshold has been crossed
            $steps = $threshold > 0 ? floor($unitsSold / $threshold) : 0;
            $currentPrice = $basePrice;

            if ($steps > 0) {
                // Compounding logic: increase by % for each step threshold crossed
                if ($incType === 'percentage') {
                    for ($i = 0; $i < $steps; $i++) {
                        $currentPrice += $currentPrice * ($incValue / 100);
                    }
                } else {
                    $currentPrice += ($incValue * $steps);
                }
            }
        }

        $data = [
            'title' => 'Create New Coupon',
            'last_code' => $newCouponCode,
            'current_unit_price' => round($currentPrice, 2)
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
        
        // --- ADDED GUARD CLAUSE ---
        if ($coupon['times_used'] >= 1) {
            return redirect()->to('/coupons')->with('warning', 'Coupon cannot be edited after it has been used.');
        }
        // --------------------------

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

        // Fetch single Project to calculate dynamic pricing
        $db = \Config\Database::connect();
        $project = $db->table('projects')->where('id', 1)->get()->getRowArray();
        
        $currentPrice = 81000.00; // Fallback to base price

        if ($project) {
            $basePrice = (float) $project['unit_base_price'];
            $unitsSold = (int) $project['units_sold'];
            $threshold = (int) $project['price_increase_threshold'];
            $incValue = (float) $project['price_increase_value'];
            $incType = $project['price_increase_unit']; // e.g. 'percentage'

            // Floor division to find how many times the threshold has been crossed
            $steps = $threshold > 0 ? floor($unitsSold / $threshold) : 0;
            $currentPrice = $basePrice;

            if ($steps > 0) {
                // Compounding logic: increase by % for each step threshold crossed
                if ($incType === 'percentage') {
                    for ($i = 0; $i < $steps; $i++) {
                        $currentPrice += $currentPrice * ($incValue / 100);
                    }
                } else {
                    $currentPrice += ($incValue * $steps);
                }
            }
        }

        $data = [
            'coupon' => $coupon,
            'title' => 'Edit Credit Note: ' . $coupon['code'],
            'last_code' => $newCouponCode,
            'current_unit_price' => round($currentPrice, 2)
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

        // --- ADDED GUARD CLAUSE ---
        if ($coupon['times_used'] >= 1) {
            return redirect()->to('/coupons')->with('warning', 'Coupon cannot be updated after it has been used.');
        }
        // --------------------------
        
        $data = $this->request->getPost();
        // var_dump($data);exit();
        // Remove the 'code' key and its value
        unset($data['code']);
        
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

        // Fetch single Project to calculate dynamic pricing
        $db = \Config\Database::connect();
        $project = $db->table('projects')->where('id', 1)->get()->getRowArray();
        
        $currentPrice = 81000.00; // Fallback to base price

        if ($project) {
            $basePrice = (float) $project['unit_base_price'];
            $unitsSold = (int) $project['units_sold'];
            $threshold = (int) $project['price_increase_threshold'];
            $incValue = (float) $project['price_increase_value'];
            $incType = $project['price_increase_unit']; // e.g. 'percentage'

            // Floor division to find how many times the threshold has been crossed
            $steps = $threshold > 0 ? floor($unitsSold / $threshold) : 0;
            $currentPrice = $basePrice;

            if ($steps > 0) {
                // Compounding logic: increase by % for each step threshold crossed
                if ($incType === 'percentage') {
                    for ($i = 0; $i < $steps; $i++) {
                        $currentPrice += $currentPrice * ($incValue / 100);
                    }
                } else {
                    $currentPrice += ($incValue * $steps);
                }
            }
        }

        return $response->setJSON([
            'last_code' => $lastCoupon['code'] ?? null,
            'current_unit_price' => round($currentPrice, 2)
        ]);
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
            'usage_limit'  => $data->usage ?? 1, 
            'times_used'   => 0,
            'expires_at'   => $data->expiry . ' 23:59:59', // Now guaranteed to exist based on validation
            'is_active'    => $data->is_active ?? 1, 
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
}