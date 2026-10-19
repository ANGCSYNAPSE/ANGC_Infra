<?php // app/Controllers/ProfileController.php (NO CHANGES)

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\ActivityLogModel;
use App\Models\ShortUrlModel;
use App\Models\RankModel;
use App\Models\RankUpgradeModel;
use App\Models\UserGstModel;
use App\Models\IncomeModel;

class ProfileController extends BaseController
{
    protected $userModel;
    protected $activityLogModel;
    protected $shortUrlModel;
    protected $rankModel;
    protected $rankUpgradeModel;
    protected $userGstModel;
    protected $incomeModel;
    private $id;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->activityLogModel = new ActivityLogModel();
        $this->shortUrlModel = new ShortUrlModel();
        $this->rankModel = new RankModel();
        $this->rankUpgradeModel = new RankUpgradeModel();
        $this->userGstModel = new UserGstModel();
        $this->incomeModel  = new IncomeModel();
        $this->id = session()->get('user_id');
        helper(['form', 'url']);
    }

    /**
     * Displays the logged-in user's profile. 
     */
    public function index()
    {
        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);
        // var_dump($user);exit();
        
        
        if (!$user) {
            // This should ideally not happen if session is valid
            session()->setFlashdata('error', 'Your user profile could not be found.');
            return redirect()->to('/logout');
        }

        $rankd = $user['rank_id'];     //Check if Admin

        if ($rankd == '0'){
            $rank       = 'Admin';
            $rankValue  = null;
        }else{
            $r          = $this->rankModel->where('rank_id',$user['rank_id'])->first();
            $rank       = $r->rank_name;
            $rankValue  = $r->rank_value;  // percentage e.g. 5.00
        }

        // Fetch GST record for the profile view
        $gstRecord = $this->userGstModel->getByUser($userId);

        // Calculate total income from the incomes table
        $db = \Config\Database::connect();
        $totalIncomeRow = $db->table('incomes')
            ->selectSum('income_amount', 'total_income')
            ->where('id_user', $userId)
            ->get()->getRowArray();
        $totalIncome = max(0, $totalIncomeRow['total_income'] ?? 0);

        $data= [];
        $longurl = "register?ref=".urlencode($user['ref_code']);
        // var_dump($longurl);exit();

        //check if user account is verified, then only show the referral link & code
        if ((($user['profile_upd'] == "1")&&($user['verified'] == '3'))|| ($user['verified'] == '4')&&($user['status'] == 'active')){          //Check if User is Verified or User is Admin

            $data = [
                'title' => 'My Profile',
                'user' => $user,
                'rankname' => $rank,
                'rank_value' => $rankValue,
                'ref' => $this->shorten($longurl),
                'validation' => \Config\Services::validation(), // For validation errors
                'gstRecord' => $gstRecord,
                'total_income' => $totalIncome,
                'is_gst_registered' => (int)($user['is_gst_registered'] ?? 0)
            ];
        }else if (($user['profile_upd'] == "0")&&($user['verified'] == '0')&&($user['status'] == 'active')){    //Un Verified User with incomplete profile
            $data = [
                'title' => 'My Profile',
                'user' => $user,
                'rankname' => $rank,
                'rank_value' => $rankValue,
                'ref' => '',
                'validation' => \Config\Services::validation(), // For validation errors
                'gstRecord' => $gstRecord,
                'total_income' => $totalIncome,
                'is_gst_registered' => (int)($user['is_gst_registered'] ?? 0)
            ];
        }else if (($user['profile_upd'] == "0")&&($user['verified'] == '3')&&($user['status'] == 'active')){    //Verified User with incomplete profile
            $data = [
                'title' => 'My Profile',
                'user' => $user,
                'rankname' => $rank,
                'rank_value' => $rankValue,
                'ref' => '',
                'validation' => \Config\Services::validation(), // For validation errors
                'gstRecord' => $gstRecord,
                'total_income' => $totalIncome,
                'is_gst_registered' => (int)($user['is_gst_registered'] ?? 0)
            ];
        }else if (($user['profile_upd'] == "1")&&($user['verified'] == '0')&&($user['status'] == 'active')){    //Profile complete, but not submitted for Verification
            $data = [
                'title' => 'My Profile',
                'user' => $user,
                'rankname' => $rank,
                'rank_value' => $rankValue,
                'ref' => '',
                'validation' => \Config\Services::validation(), // For validation errors
                'gstRecord' => $gstRecord,
                'total_income' => $totalIncome,
                'is_gst_registered' => (int)($user['is_gst_registered'] ?? 0)
            ];
        }else if (($user['profile_upd'] == "1")&&($user['verified'] == '1')&&($user['status'] == 'active')){    //NO MORE IN USE Profile Complete and Submitted for Verification 
            $data = [
                'title' => 'My Profile',
                'user' => $user,
                'rankname' => $rank,
                'rank_value' => $rankValue,
                'ref' => '',
                'validation' => \Config\Services::validation(), // For validation errors
                'gstRecord' => $gstRecord,
                'total_income' => $totalIncome,
                'is_gst_registered' => (int)($user['is_gst_registered'] ?? 0)
            ];
        }else if (($user['profile_upd'] == "1")&&($user['verified'] == '2')&&($user['status'] == 'active')){    //Profile Complete and Submitted for Verification

            $data = [
                'title' => 'My Profile',
                'user' => $user,
                'rankname' => $rank,
                'rank_value' => $rankValue,
                'ref' => '',
                'validation' => \Config\Services::validation(), // For validation errors
                'gstRecord' => $gstRecord,
                'total_income' => $totalIncome,
                'is_gst_registered' => (int)($user['is_gst_registered'] ?? 0)
            ];
        }else if (($user['profile_upd'] == "1")&&($user['verified'] == '11')&&($user['status'] == 'active')){    //Profile Complete and Active for Payment

            $data = [
                'title' => 'My Profile',
                'user' => $user,
                'rankname' => $rank,
                'rank_value' => $rankValue,
                'ref' => $this->shorten($longurl),
                'validation' => \Config\Services::validation(), // For validation errors
                'gstRecord' => $gstRecord,
                'total_income' => $totalIncome,
                'is_gst_registered' => (int)($user['is_gst_registered'] ?? 0)
            ];
        }else if (($user['profile_upd'] == "0")&&($user['verified'] == '11')&&($user['status'] == 'active')){    //Profile Complete and Active for Payment

            $data = [
                'title' => 'My Profile',
                'user' => $user,
                'rankname' => $rank,
                'rank_value' => $rankValue,
                'ref' => $this->shorten($longurl),
                'validation' => \Config\Services::validation(), // For validation errors
                'gstRecord' => $gstRecord,
                'total_income' => $totalIncome,
                'is_gst_registered' => (int)($user['is_gst_registered'] ?? 0)
            ];
        }else if (($user['profile_upd'] == "1")&&($user['verified'] == '5')&&($user['status'] == 'active')){     //Rejected during User Verification
            $data = [
                'title' => 'My Profile',
                'user' => $user,
                'rankname' => $rank,
                'rank_value' => $rankValue,
                'ref' => '',
                'validation' => \Config\Services::validation(), // For validation errors
                'gstRecord' => $gstRecord,
                'total_income' => $totalIncome,
                'is_gst_registered' => (int)($user['is_gst_registered'] ?? 0)
            ];
        } else if (($user['profile_upd'] == "1")&&($user['verified'] == '6')&&($user['status'] == 'active')){   //Profile Complete Pending KYC

            $data = [
                'title' => 'My Profile',
                'user' => $user,
                'rankname' => $rank,
                'rank_value' => $rankValue,
                'ref' => $this->shorten($longurl),
                'validation' => \Config\Services::validation(), // For validation errors
                'gstRecord' => $gstRecord,
                'total_income' => $totalIncome,
                'is_gst_registered' => (int)($user['is_gst_registered'] ?? 0)
            ];
        } else if (($user['profile_upd'] == "1")&&($user['verified'] == '7')&&($user['status'] == 'active')){   //Profile Complete & Company User

            $data = [
                'title' => 'My Profile',
                'user' => $user,
                'rankname' => $rank,
                'rank_value' => $rankValue,
                'ref' => $this->shorten($longurl),
                'validation' => \Config\Services::validation(), // For validation errors
                'gstRecord' => $gstRecord,
                'total_income' => $totalIncome,
                'is_gst_registered' => (int)($user['is_gst_registered'] ?? 0)
            ];
        } else if (($user['profile_upd'] == "1")&&($user['verified'] == '8')&&($user['status'] == 'active')){   // Profile Update & User Verifier

            $data = [
                'title' => 'My Profile',
                'user' => $user,
                'rankname' => $rank,
                'rank_value' => $rankValue,
                'ref' => $this->shorten($longurl),
                'validation' => \Config\Services::validation(), // For validation errors
                'gstRecord' => $gstRecord,
                'total_income' => $totalIncome,
                'is_gst_registered' => (int)($user['is_gst_registered'] ?? 0)
            ];
        } else if (($user['profile_upd'] == "1")&&($user['verified'] == '9')&&($user['status'] == 'active')){   // Profile Complete & Account A User

            $data = [
                'title' => 'My Profile',
                'user' => $user,
                'rankname' => $rank,
                'rank_value' => $rankValue,
                'ref' => $this->shorten($longurl),
                'validation' => \Config\Services::validation(), // For validation errors
                'gstRecord' => $gstRecord,
                'total_income' => $totalIncome,
                'is_gst_registered' => (int)($user['is_gst_registered'] ?? 0)
            ];
        } else if (($user['profile_upd'] == "1")&&($user['verified'] == '10')&&($user['status'] == 'active')){  // Profile Complete & Account B User

            $data = [
                'title' => 'My Profile',
                'user' => $user,
                'rankname' => $rank,
                'rank_value' => $rankValue,
                'ref' => $this->shorten($longurl),
                'validation' => \Config\Services::validation(), // For validation errors
                'gstRecord' => $gstRecord,
                'total_income' => $totalIncome,
                'is_gst_registered' => (int)($user['is_gst_registered'] ?? 0)
            ];
        }
        // var_dump($data);exit();

        // ── Payment & Withdrawal Ledger ───────────────────────────────────
        // Build a unified chronological ledger of:
        //   - all payments rows for this user (debits — money paid in)
        //   - all withdrawals rows for this user (credits — money paid out)
        // Each row carries a 'kind' field so the view can render badges
        // and pick the right column meanings.
        $data['ledger'] = $this->buildLedger($userId);

        return view('profile/index', $data);
    }

    /**
     * Builds a unified Payment + Withdrawal ledger for a user.
     * Used by the Profile page's "Payment & Withdrawal Ledger" tab.
     *
     * Returns an array of rows, newest first. Each row is keyed:
     *   date         — ISO datetime (sort key)
     *   date_human   — '12 May 2026, 03:14 pm' style
     *   kind         — 'payment' | 'withdrawal'
     *   reference    — sale_id (payments) | withdrawal id (withdrawals)
     *   amount       — decimal (positive for both; the kind tells direction)
     *   status       — raw status string from the source table
     *   status_label — human-friendly capitalised label
     *   method       — payment_method (payments) | payment_method (withdrawals)
     *   notes        — context line for the ledger row
     *   transaction_id — txn / UTR reference (may be NULL)
     *   raw_id       — primary key in source table (for drill-down)
     *
     * @param  int $userId
     * @return array
     */
    private function buildLedger(int $userId): array
    {
        $db = \Config\Database::connect();
        $rows = [];

        // Payments (debits)
        $payments = $db->table('payments')
            ->select('id, sale_id, project_id, sold_units, payment_date, amount_paid, balance, plan, payment_method, status, transaction_id, notes, payment_pic, created_at')
            ->where('id_user', $userId)
            ->orderBy('payment_date', 'DESC')
            ->get()->getResultArray();

        foreach ($payments as $p) {
            $when      = $p['payment_date'] ?: $p['created_at'];
            $statusRaw = $p['status'];
            $rows[] = [
                'date'           => $when,
                'date_human'     => $this->fmtDate($when),
                'kind'           => 'payment',
                'reference'      => $p['sale_id'] ?: ('#' . $p['id']),
                'amount'         => (float) $p['amount_paid'],
                'balance'        => (float) $p['balance'],
                'units'          => (int)   $p['sold_units'],
                'status'         => $statusRaw,
                'status_label'   => $this->labelForPaymentStatus($statusRaw),
                'plan'           => $p['plan'],
                'method'         => $p['payment_method'],
                'transaction_id' => $p['transaction_id'],
                'notes'          => $p['notes'],
                'raw_id'         => (int) $p['id'],
                'receipt_file'   => $p['payment_pic'] ?? '',
            ];
        }

        // Withdrawals (credits)
        $withdrawals = $db->table('withdrawals')
            ->select('id, amount_requested, amount_available, amount_released, payment_method, status, transaction_id, bankname, bankaccount, screenshot, comments, requested_at, serviced_at')
            ->where('user_id', $userId)
            ->orderBy('requested_at', 'DESC')
            ->get()->getResultArray();

        foreach ($withdrawals as $w) {
            $statusRaw = $w['status'];
            // For released withdrawals show the released amount; for pending /
            // rejected fall back to amount_requested.
            $effectiveAmount = ($statusRaw === 'completed' && (float)$w['amount_released'] > 0)
                ? (float) $w['amount_released']
                : (float) $w['amount_requested'];
            $bankBlurb = $w['bankname']
                ? trim($w['bankname']) . ($w['bankaccount'] ? ' · A/C ****' . substr($w['bankaccount'], -4) : '')
                : '';
            $rows[] = [
                'date'           => $w['requested_at'],
                'date_human'     => $this->fmtDate($w['requested_at']),
                'kind'           => 'withdrawal',
                'reference'      => 'WDR-' . str_pad((string)$w['id'], 5, '0', STR_PAD_LEFT),
                'amount'         => $effectiveAmount,
                'amount_requested' => (float) $w['amount_requested'],
                'amount_released'  => (float) $w['amount_released'],
                'status'         => $statusRaw,
                'status_label'   => $this->labelForWithdrawalStatus($statusRaw),
                'method'         => $w['payment_method'],
                'transaction_id' => $w['transaction_id'],
                'notes'          => $w['comments'],
                'raw_id'         => (int) $w['id'],
                'bank_blurb'     => $bankBlurb,
                'serviced_at'    => $w['serviced_at'],
                'serviced_at_human' => $w['serviced_at'] ? $this->fmtDate($w['serviced_at']) : '',
                'receipt_file'   => $w['screenshot'] ?? '',
            ];
        }

        // Sort by date desc — newest first
        usort($rows, function ($a, $b) {
            return strcmp($b['date'] ?? '', $a['date'] ?? '');
        });

        return $rows;
    }

    /** Friendly date formatter for ledger rows */
    private function fmtDate($iso): string
    {
        if (!$iso) return '—';
        $t = strtotime($iso);
        if (!$t) return (string) $iso;
        return date('d M Y, h:i a', $t);
    }

    /** Capitalised label for payments.status */
    private function labelForPaymentStatus(string $s): string
    {
        $map = [
            'New'      => 'Submitted',
            'Pending'  => 'Pending Verification',
            'Approved' => 'Approved',
            'Part'     => 'Partial — Balance Due',
            'Rejected' => 'Rejected',
        ];
        return $map[$s] ?? $s;
    }

    /** Capitalised label for withdrawals.status */
    private function labelForWithdrawalStatus(string $s): string
    {
        $map = [
            'pending'    => 'Requested',
            'processing' => 'Processing',
            'completed'  => 'Completed',
            'rejected'   => 'Rejected',
        ];
        return $map[$s] ?? ucfirst($s);
    }

    /**
     * Handles updating the logged-in user's profile.
     */
    public function update()
    {
        $userId = session()->get('user_id');
        $email  = session()->get('email');
        $user   = $this->userModel->find($userId);

        if (!$user) {
            session()->setFlashdata('error', 'Your user profile could not be found.');
            return redirect()->to('/logout');
        }

        // $rules = [
        //     'pancard' => 'min_length[10]|max_length[10]|is_unique[users.pancard]', 
        //     'aadhar' => 'min_length[12]|max_length[12]|is_unique[users.aadhar]', 
        // ];

        $rules = [
            'pancard' => "permit_empty|min_length[10]|max_length[10]|is_unique[users.pancard,id,{$userId}]",
            'aadhar'  => "permit_empty|min_length[12]|max_length[12]|is_unique[users.aadhar,id,{$userId}]",
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $fields = [
            'date_birth', 'aadhar', 'pancard', 'address',
            'city', 'state', 'pincode', 'broker_investor', 'is_gst_registered'
        ];

        $userData = [];
        foreach ($fields as $field) {
            $value = $this->request->getPost($field);
            if ($value !== null && $value !== '') {
                $userData[$field] = ($field === 'is_gst_registered')
                    ? (int)($value === '1')
                    : $value;
            }
        }

        $userData['profile_upd'] = '1';
        if ($user['verified'] == 3) {       // Check if User is already Verified(Paid User)
            //No Change Required. Keep it 3
        }else if ($user['verified'] == 11)  {
            $userData['verified']    = '3';
        } else {
            $userData['verified']    = '2';
        }
        

        if ($this->userModel->update($userId, $userData)) {
            $longurl = "register?ref=" . urlencode($user['ref_code']);
            $this->shorten($longurl);
            if ($user['verified'] == 3) {       // Check if User is already Verified(Paid User)
                session()->set('profile_upd', '1');
                session()->set('verified', '3');
            }else {
                session()->set('profile_upd', '1');
                session()->set('verified', '2');
            }
            
            $this->session->setFlashdata('success', 'Your profile has been updated successfully.');
            $this->activityLogModel->logActivity('Updated own profile : ' . $email, 'profile', $userId);
            return redirect()->to('/properties/purchase');
        } else {
            $this->session->setFlashdata('error', 'Error updating profile. Try again later.');
            $this->activityLogModel->logActivity('FAIL - Updated own profile : ' . $email, 'profile', $userId);
            return redirect()->to('/profile');
        }
    }

    /**
     * Handles the URL shortening request.
     * Generates a short code and saves the URL.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function shorten(string $longUrl): \CodeIgniter\HTTP\RedirectResponse|string
    {
        $defaultShortURL = 'auth/register';

        // Check if the URL already exists to avoid duplicate short codes for the same long URL
        $existingUrl = $this->shortUrlModel->where('long_url', $longUrl)->first();

        if ($existingUrl) {
            // If it exists, return the existing short URL
            $shortUrl = site_url($existingUrl->short_code);
            return $shortUrl;
        }

        // Generate a unique short code
        $shortCode = $this->shortUrlModel->generateUniqueShortCode();

        $data = [
            'long_url'   => $longUrl,
            'short_code' => $shortCode,
            'hits'       => 0,
        ];

        // Save the URL and short code to the database
        if ($this->shortUrlModel->insert($data)) {
            $shortUrl = site_url($shortCode);
            return $shortUrl;
            
        } else {
            // Handle database insertion failure and return default url for the register page
            return $defaultShortURL;
            // return redirect()->back()->withInput()->with('error', 'Failed to shorten URL. Please try again.');
        }
    }

    /**
     * Redirects to the long URL based on the short code.
     * Also increments the hit counter.
     *
     * @param string $shortCode The short code to redirect from.
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function redirect(string $shortCode): \CodeIgniter\HTTP\RedirectResponse
    {
        $lastTwoChars = substr($shortCode, -2); // Extract the last two characters 
        $type = '';
        if ($lastTwoChars === "br") {
            $type = 'br';
        } else if ( $lastTwoChars === "in") {
            $type = 'in';
        }
        $scode = substr($shortCode, 0, -2);
        // Find the URL record by short code
        $urlRecord = $this->shortUrlModel->where('short_code', $scode)->first();

        if ($urlRecord) {
            // Increment the hit counter
            $this->shortUrlModel->update($urlRecord->id, ['hits' => $urlRecord->hits + 1]);

            // Redirect to the original long URL
            // site_url("register?ref=").urlencode($user['ref_code']);
            $url = site_url($urlRecord->long_url).$type;
            return redirect()->to($url);
        } else {
            // If short code not found, redirect to homepage or a 404 page
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
    }

    public function aadharfupload()
    {
        helper('file');
        helper('form');
        helper('text');

        $session = session();

        // $data['user'] = $this->userModel->where('id',$this->id)->first();

        $file = $this->request->getFile('aadharffile');
        if(!empty($file)){
            // $integration = new Integration();
            $allow = ['jpeg','jpg','gif','bmp','png'];
            $path = 'public/uploads/';
            $pathRet = '';
            $ext =  $file ? $file->getExtension() : '';
            if (in_array(strtolower($ext), $allow)) {
                if(strtolower(PHP_OS) == 'linux'){
                    $pathServer = $path;
                }else{
                    $pathServer = str_replace('/','\\',$path);
                }
                if ($file->isValid()) {
                    $name = $file->getName();
                    $rename = $file->getRandomName();
                    $file->move($pathServer,$rename);
                    $pathRet =  'public/'.$path.$rename;     //For Online
                    // $pathRet =  $path.$rename;                  //For Offline
                }
            }
            if(!empty($pathRet)){
                $userData = [
                    'id' => $this->id,
                    'aadharfimage' => $pathRet
                ];

                $this->userModel->update($this->id, $userData);
                // $data['user']['aadharfimage'] = $pathRet;
                $session->set('aadharfimage',$pathRet);
            }
        }else{
            if(!empty($this->request->getPost())){
                $post = $this->request->getPost();
                $image = '';
                foreach ($post as $key=>$value){
                    if(strpos($key, 'image') !== false){
                        $image = $value;
                    }
                }
                if(!empty($image)){
                    $userData = [
                    'id' => $this->id,
                    'aadharfimage' => $image
                    ];
                    $this->userModel->update($this->id, $userData);

                    $session->set('aadharfimage',$image);
                }
            }
        }
        // Register Access Log
        // $integration = new \App\Controllers\Integration;
        // $integration->setLog('information','Aadhar-update'); 

        return redirect()->to('/profile');
    }

    public function aadharbupload()
    {
        helper('file');
        helper('form');
        helper('text');

        $session = session();

        $file = $this->request->getFile('aadharbfile');
        if(!empty($file)){
            $allow = ['jpeg','jpg','gif','bmp','png'];
            $path = 'public/uploads/';
            $pathRet = '';
            $ext =  $file ? $file->getExtension() : '';
            if (in_array(strtolower($ext), $allow)) {
                if(strtolower(PHP_OS) == 'linux'){
                    $pathServer = $path;
                }else{
                    $pathServer = str_replace('/','\\',$path);
                }
                if ($file->isValid()) {
                    $name = $file->getName();
                    $rename = $file->getRandomName();
                    $file->move($pathServer,$rename);
                    $pathRet =  'public/'.$path.$rename;     //For Online
                    // $pathRet =  $path.$rename;                  //For Offline
                }
            }
            if(!empty($pathRet)){
                $userData = [
                    'id' => $this->id,
                    'aadharbimage' => $pathRet
                ];

                $this->userModel->update($this->id, $userData);
                $session->set('aadharbimage',$pathRet);
            }
        }else{
            if(!empty($this->request->getPost())){
                $post = $this->request->getPost();
                $image = '';
                foreach ($post as $key=>$value){
                    if(strpos($key, 'image') !== false){
                        $image = $value;
                    }
                }
                if(!empty($image)){
                    $userData = [
                    'id' => $this->id,
                    'aadharbimage' => $image
                    ];
                    $this->userModel->update($this->id, $userData);
                    $session->set('aadharbimage',$image);
                }
            }
        }
        // Register Access Log
        // $integration = new \App\Controllers\Integration;
        // $integration->setLog('information','Aadhar-update'); 

        // echo view(getenv('theme.backend.path').'form/profile/index', $data);
        return redirect()->to('/profile');
    }

    public function panupload()
    {
        helper('file');
        helper('form');
        helper('text');

        $session = session();

        $file = $this->request->getFile('panfile');
        if(!empty($file)){
            $allow = ['jpeg','jpg','gif','bmp','png'];
            $path = 'public/uploads/';
            $pathRet = '';
            $ext =  $file ? $file->getExtension() : '';
            if (in_array(strtolower($ext), $allow)) {
                if(strtolower(PHP_OS) == 'linux'){
                    $pathServer = $path;
                }else{
                    $pathServer = str_replace('/','\\',$path);
                }
                if ($file->isValid()) {
                    $name = $file->getName();
                    $rename = $file->getRandomName();
                    $file->move($pathServer,$rename);
                    $pathRet =  'public/'.$path.$rename;     //For Online
                    // $pathRet =  $path.$rename;                  //For Offline
                }
            }
            if(!empty($pathRet)){
                $userData = [
                    'id' => $this->id,
                    'panimage' => $pathRet
                ];

                $this->userModel->update($this->id, $userData);
                $session->set('panimage',$pathRet);
            }
        }else{
            if(!empty($this->request->getPost())){
                $post = $this->request->getPost();
                $image = '';
                foreach ($post as $key=>$value){
                    if(strpos($key, 'image') !== false){
                        $image = $value;
                    }
                }
                if(!empty($image)){
                    $userData = [
                    'id' => $this->id,
                    'panimage' => $image
                    ];
                    $this->userModel->update($this->id, $userData);
                    $session->set('panimage',$image);
                }
            }
        }
        // Register Access Log
        // $integration = new \App\Controllers\Integration;
        // $integration->setLog('information','PAN-update'); 

        return redirect()->to('/profile');
    }

    public function picupload()
    {
        helper('file');
        helper('form');
        helper('text');

        $session = session();

        $file = $this->request->getFile('picfile');
        if(!empty($file)){
            $allow = ['jpeg','jpg','gif','bmp','png'];
            $path = 'public/uploads/';
            $pathRet = '';
            $ext =  $file ? $file->getExtension() : '';
            if (in_array(strtolower($ext), $allow)) {
                if(strtolower(PHP_OS) == 'linux'){
                    $pathServer = $path;
                }else{
                    $pathServer = str_replace('/','\\',$path);
                }
                if ($file->isValid()) {
                    $name = $file->getName();
                    $rename = $file->getRandomName();
                    $file->move($pathServer,$rename);
                    $pathRet =  'public/'.$path.$rename;     //For Online
                    // $pathRet =  $path.$rename;                  //For Offline
                }
            }
            if(!empty($pathRet)){
                $userData = [
                    'id' => $this->id,
                    'picture' => $pathRet
                ];

                $this->userModel->update($this->id, $userData);
                $session->set('picture',$pathRet);
            }
        }else{
            if(!empty($this->request->getPost())){
                $post = $this->request->getPost();
                $image = '';
                foreach ($post as $key=>$value){
                    if(strpos($key, 'image') !== false){
                        $image = $value;
                    }
                }
                if(!empty($image)){
                    $userData = [
                    'id' => $this->id,
                    'picture' => $image
                    ];
                    $this->userModel->update($this->id, $userData);
                    $session->set('picture',$image);
                }
            }
        }
        // Register Access Log
        // $integration = new \App\Controllers\Integration;
        // $integration->setLog('information','PAN-update'); 

        return redirect()->to('/profile');
    }

    /**
     * Displays the form to Verify an existing user.
     * @param int $id User ID
     */
    public function verify(int $id)
    {
        $user = $this->userModel->find($id);
        // var_dump($user); exit();
        $data = ['title' => 'User Profile',
                'user' => $user,];
        if (!$user) {
            // This should ideally not happen if session is valid
            session()->setFlashdata('error', 'User profile could not be found.');
            return redirect()->to('/logout');
        }

        // Fetch GST record and total income for the view
        $gstRecord = $this->userGstModel->getByUser($id);

        $db = \Config\Database::connect();
        $totalIncomeRow = $db->table('incomes')
            ->selectSum('income_amount', 'total_income')
            ->where('id_user', $id)
            ->get()->getRowArray();
        $totalIncome = max(0, $totalIncomeRow['total_income'] ?? 0);

        //check if user account is verified, then only show the referral link & code
        if ($user['profile_upd'] == "1"){

            $longurl = "register?ref=".urlencode($user['ref_code']);
            $data = [
                'title' => 'User Profile',
                'user' => $user,
                'ref' => $this->shorten($longurl),
                'validation' => \Config\Services::validation(), // For validation errors
                'gstRecord' => $gstRecord,
                'total_income' => $totalIncome,
                'is_gst_registered' => (int)($user['is_gst_registered'] ?? 0)
            ];
        }
        
        return view('profile/verify', $data);
    }

    /**
     * Displays the form to View an existing user.
     * @param int $id User ID
     */
    public function viewuser(int $id)
    {
        $user = $this->userModel->find($id);
        $allRanks = $this->rankModel->findAll();
        $data = ['title' => 'User Profile', 'user' => $user];

        if (!$user) {
            session()->setFlashdata('error', 'User profile could not be found.');
            return redirect()->to('/logout');
        }

        // Fetch GST record
        $gstRecord = $this->userGstModel->getByUser($id);

        $db = \Config\Database::connect();

        // ── Total income sum ──
        $totalIncomeRow = $db->table('incomes')
            ->selectSum('income_amount', 'total_income')
            ->where('id_user', $id)
            ->get()->getRowArray();
        $totalIncome = max(0, $totalIncomeRow['total_income'] ?? 0);

        // ── Ledger: all income rows for this user (exclude duplicates) ──
        $rawIncomes = $db->table('incomes')
            ->where('id_user', $id)
            ->where('status !=', 'duplicate')
            ->orderBy('created_at', 'DESC')
            ->get()->getResultArray();

        // ── Step 1: collect unique source_user_ids and payment_ids from JSON ──
        $sourceUserIds = [];
        $paymentIds    = [];
        foreach ($rawIncomes as $inc) {
            if (!empty($inc['income_details'])) {
                $d = json_decode($inc['income_details'], true);
                if (is_array($d)) {
                    if (!empty($d['source_user_id'])) $sourceUserIds[] = (int)$d['source_user_id'];
                    if (!empty($d['payment_id']))      $paymentIds[]    = (int)$d['payment_id'];
                }
            }
        }
        $sourceUserIds = array_unique($sourceUserIds);
        $paymentIds    = array_unique($paymentIds);

        // ── Step 2: batch-fetch user names ──
        $sourceUsers = [];
        if (!empty($sourceUserIds)) {
            $rows = $db->table('users')
                ->select('id, first_name, last_name')
                ->whereIn('id', $sourceUserIds)
                ->get()->getResultArray();
            foreach ($rows as $u) {
                $sourceUsers[(int)$u['id']] = trim($u['first_name'] . ' ' . $u['last_name']);
            }
        }

        // ── Step 3: batch-fetch sale_ids from payments ──
        $saleIds = [];
        if (!empty($paymentIds)) {
            $rows = $db->table('payments')
                ->select('id, sale_id')
                ->whereIn('id', $paymentIds)
                ->get()->getResultArray();
            foreach ($rows as $p) {
                $saleIds[(int)$p['id']] = $p['sale_id'];
            }
        }

        // ── Step 4: enrich each income row ──
        $ledgerIncomes = [];
        foreach ($rawIncomes as $inc) {
            $inc['_source_user_name'] = null;
            $inc['_sale_id']          = null;
            $inc['_rank_diff']        = null;

            if (!empty($inc['income_details'])) {
                $d = json_decode($inc['income_details'], true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($d)) {
                    $sid = isset($d['source_user_id']) ? (int)$d['source_user_id'] : null;
                    $pid = isset($d['payment_id'])     ? (int)$d['payment_id']     : null;

                    $inc['_source_user_name'] = $sid ? ($sourceUsers[$sid] ?? null) : null;
                    $inc['_sale_id']          = $pid ? ($saleIds[$pid]     ?? null) : null;

                    // Normalise rank differential — ensure it ends with %
                    if (isset($d['rank_differential'])) {
                        $rd = trim((string)$d['rank_differential']);
                        $inc['_rank_diff'] = (strpos($rd, '%') === false) ? $rd . '%' : $rd;
                    }
                } else {
                    // Plain text (e.g. lifetime income description) — no structured fields
                }
            }
            $ledgerIncomes[] = $inc;
        }

        // ── Ledger: all withdrawal rows for this user ──
        $ledgerWithdrawals = $db->table('withdrawals')
            ->where('user_id', $id)
            ->orderBy('requested_at', 'DESC')
            ->get()->getResultArray();

        // ── Ledger summary stats ──
        $totalWithdrawn = array_sum(array_column(
            array_filter($ledgerWithdrawals, fn($w) => in_array($w['status'], ['completed','processing'])),
            'amount_released'
        ));
        $totalPending = array_sum(array_column(
            array_filter($ledgerWithdrawals, fn($w) => $w['status'] === 'pending'),
            'amount_requested'
        ));

        $rank = $this->rankModel->where('rank_id', $user['rank_id'])->first();

        if ($user['profile_upd'] == "1") {
            $longurl = "register?ref=" . urlencode($user['ref_code']);
            $data = [
                'title'              => 'User Profile',
                'user'               => $user,
                'rankname'           => $rank->rank_name,
                'allranks'           => $allRanks,
                'ref'                => $this->shorten($longurl),
                'validation'         => \Config\Services::validation(),
                'gstRecord'          => $gstRecord,
                'total_income'       => $totalIncome,
                'is_gst_registered'  => (int)($user['is_gst_registered'] ?? 0),
                // Ledger data
                'ledger_incomes'     => $ledgerIncomes,
                'ledger_withdrawals' => $ledgerWithdrawals,
                'ledger_withdrawn'   => $totalWithdrawn,
                'ledger_pending'     => $totalPending,
            ];
        }

        return view('profile/viewuser', $data);
    }

    /**
     * Handles User profile Verification by Admin
     */
    public function userVerified()
    {

        $userId = $this->request->getPost('selectedId');
        $user = $this->userModel->find($userId);

        if (!$user) {
            session()->setFlashdata('error', 'Your user profile could not be found.');
            return redirect()->to('/logout');
        }

        
        // $id = $this->request->getPost('id');

        $userData = [
            'verified' => "2",
        ];
        // printf($userId); exit();

        $this->userModel->update($userId, $userData);
        //Get Admin's Id to put in rank_upgrade table
        $admin = $this->userModel->where('role_id', '1')->first();
        $rank = $this->rankModel->where('rank_name', 'User')->first();

            session()->set('profile_upd', '1');
            session()->set('verified', '2');
        //Add Record to rank_upgrade table for new user. Set the rank to User and Value to 5%, Put NEW User in Comments and upgraded_by 1 (Admin)
        $data = [
            'user_id' => $userId,
            'previous_rank_id' => $rank->rank_id,
            'new_rank_id' => $rank->rank_id,
            'rewards' => 'NIL',
            'reward_pic' => 'public/uploads/dummy-image-gray.png',
            'upgraded_by' => $admin['id'],
            'upgraded_mode' => 'Manual',
            'comments' => 'NEW USER',
        ];
        // var_dump($data); exit();
        $this->rankUpgradeModel->save($data);

        //         $lastQuery = $this->rankModel->db->getLastQuery();
        // // You can cast it to string to get the SQL
        // echo (string) $lastQuery;
        // exit();

        $this->session->setFlashdata('success', 'The profile has been Verified successfully.');
        $this->activityLogModel->logActivity('Profile Verified by Admin', 'profile', $userId);
        $data = [
            'result' => '1'];
        return redirect()->to('/users/list');       //  Return to Unverified User List
        // return json_encode($data);
    }

    /**
     * Handles User profile Verification by Admin
     */
    public function userRejected()
    {
        // $userId = session()->get('user_id');
        $userId = $this->request->getPost('selectedId');
        $user = $this->userModel->find($userId);

        if (!$user) {
            session()->setFlashdata('error', 'Your user profile could not be found.');
            return redirect()->to('/logout');
        }

        
        // $id = $this->request->getPost('id');

        $userData = [
            'verified' => "5",
        ];
        // printf($userId); exit();

        $this->userModel->update($userId, $userData);

            session()->set('profile_upd', '1');
            session()->set('verified', '2');
       

        $this->session->setFlashdata('success', 'The profile has been Rejected successfully.');
        $this->activityLogModel->logActivity('Profile Rejected by Admin', 'profile', $userId);
        // $data = [
        //     'result' => '1'];
        return redirect()->to('/users/rlist');
        // return json_encode($data);
    }

    /**
     * Handles User profile MArked for Verification by User
     */
    public function userSubmitVerify()
    {
        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);

        if (!$user) {
            session()->setFlashdata('error', 'Your user profile could not be found.');
            return redirect()->to('/logout');
        }

        

        $userData = [
            'verified' => '1',
        ];

        $this->userModel->update($userId, $userData);

            session()->set('profile_upd', '1');
            session()->set('verified', '1');
       

        $this->session->setFlashdata('success', 'The profile has been Marked for Verification by Admin.');
        $this->activityLogModel->logActivity('Profile Marked for Verification by User', 'profile', $userId);
        $data = [
            'result' => '1'];
        // return redirect()->to('/users/list');
        return json_encode($data);
    }

    /**
     * Handles User profile Verification by Admin
     */
    public function markCompanyUser()
    {

        $userId = $this->request->getPost('selectedId');
        $user = $this->userModel->find($userId);

        if (!$user) {
            session()->setFlashdata('error', 'Your user profile could not be found.');
            return redirect()->to('/logout');
        }

        $userData = [
            'verified' => "7",
        ];

        $this->userModel->update($userId, $userData);

            session()->set('profile_upd', '1');
            session()->set('verified', '2');
       

        $this->session->setFlashdata('success', 'Profile Marked as Company User successfully.');
        $this->activityLogModel->logActivity('Profile Marked as Company User', 'profile', $userId);
        // $data = [
        //     'result' => '1'];
        return redirect()->to('/users/clist');
        // return json_encode($data);
    }

    /**
     * MArk User as Accounts User by Admin
     */
    public function markAccountsUser()
    {

        $userId = $this->request->getPost('accId');
        $user = $this->userModel->find($userId);

        if (!$user) {
            session()->setFlashdata('error', 'Your user profile could not be found.');
            return redirect()->to('/logout');
        }

        $userData = [
            'verified' => "8",
        ];

        $this->userModel->update($userId, $userData);

            session()->set('profile_upd', '1');
            session()->set('verified', '2');
       

        $this->session->setFlashdata('success', 'Profile Marked as Accounts User successfully.');
        $this->activityLogModel->logActivity('Profile Marked as Accounts User', 'profile', $userId);
        // $data = [
        //     'result' => '1'];
        return redirect()->to('/users/clist');
        // return json_encode($data);
    }

    /**
     * Mark User as Verifier User by Admin
     */
    public function markVerifier()
    {

        $userId = $this->request->getPost('veriId');
        $user = $this->userModel->find($userId);

        if (!$user) {
            session()->setFlashdata('error', 'Your user profile could not be found.');
            return redirect()->to('/logout');
        }

        $userData = [
            'verified' => "9",
        ];

        $this->userModel->update($userId, $userData);

            session()->set('profile_upd', '1');
            session()->set('verified', '2');
       

        $this->session->setFlashdata('success', 'Profile Marked as Verifier User successfully.');
        $this->activityLogModel->logActivity('Profile Marked as Verifier User', 'profile', $userId);
        
        return redirect()->to('/users/clist');
        // return json_encode($data);
    }

    /**
     * Handles User profile Verification by Admin
     */
    public function blackListUser()
    {

        $userId = $this->request->getPost('bklistId');
        $user = $this->userModel->find($userId);

        if (!$user) {
            session()->setFlashdata('error', 'Your user profile could not be found.');
            return redirect()->to('/logout');
        }

        $userData = [
            'status' => "inactive",
        ];

        $this->userModel->update($userId, $userData);

            session()->set('profile_upd', '0'); //Set Profile Unfinished
            session()->set('verified', '0');    //Set Verification Status as Un-Verified
       

        $this->session->setFlashdata('success', 'User Blacklisted successfully.');
        $this->activityLogModel->logActivity('Blacklisted User', 'profile', $userId);
        // $data = [
        //     'result' => '1'];
        return redirect()->to('/users/vlist');
        // return json_encode($data);
    }

    /**
     * Saves (insert or update) the user's GST registration details.
     * POST: company_type, gst_number, company_pan (optional), company_pan_image (file, optional)
     */
    public function saveGst()
    {
        $userId = session()->get('user_id');

        $companyType = $this->request->getPost('company_type');
        $gstNumber   = strtoupper(trim($this->request->getPost('gst_number')));

        // Base validation
        $rules = [
            'company_type' => 'required|in_list[Proprietorship,LLC,Private Limited,Public Limited]',
            'gst_number'   => 'required|min_length[15]|max_length[15]',
        ];

        // Company PAN required for non-Proprietorship types
        if (UserGstModel::requiresCompanyPan($companyType)) {
            $rules['company_pan'] = 'required|min_length[10]|max_length[10]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('gst_errors', $this->validator->getErrors());
        }

        $existing = $this->userGstModel->getByUser($userId);

        // Handle company PAN image upload (image or PDF)
        $panImagePath = $existing['company_pan_image'] ?? null;
        $file = $this->request->getFile('company_pan_image');

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $allowedExt = ['jpg', 'jpeg', 'png', 'pdf'];
            $ext = strtolower($file->getExtension());

            if (!in_array($ext, $allowedExt)) {
                return redirect()->back()->withInput()
                    ->with('gst_errors', ['company_pan_image' => 'Only JPG, PNG, or PDF files are allowed.']);
            }

            if ($file->getSize() > 2 * 1024 * 1024) {
                return redirect()->back()->withInput()
                    ->with('gst_errors', ['company_pan_image' => 'File size must not exceed 2MB.']);
            }

            $path = 'public/uploads/';
            if (strtolower(PHP_OS) !== 'linux') {
                $path = str_replace('/', '\\', $path);
            }

            $rename = $file->getRandomName();
            $file->move($path, $rename);
            $panImagePath = 'public/' . 'public/uploads/' . $rename;
        }

        $gstData = [
            'user_id'           => $userId,
            'company_type'      => $companyType,
            'gst_number'        => $gstNumber,
            'company_pan'       => UserGstModel::requiresCompanyPan($companyType)
                                    ? strtoupper(trim($this->request->getPost('company_pan')))
                                    : null,
            'company_pan_image' => UserGstModel::requiresCompanyPan($companyType)
                                    ? $panImagePath
                                    : null,
        ];

        if ($existing) {
            $this->userGstModel->update($existing['id'], $gstData);
        } else {
            $this->userGstModel->insert($gstData);
        }

        $this->activityLogModel->logActivity('GST details saved', 'profile', $userId);
        $this->session->setFlashdata('success', 'GST details saved successfully.');
        return redirect()->to('/profile');
    }

    /**
     * Removes the user's GST registration record.
     * POST (CSRF protected).
     */
    public function removeGst()
    {
        $userId  = session()->get('user_id');
        $existing = $this->userGstModel->getByUser($userId);

        if ($existing) {
            $this->userGstModel->delete($existing['id']);
            $this->activityLogModel->logActivity('GST details removed', 'profile', $userId);
            $this->session->setFlashdata('success', 'GST registration removed successfully.');
        }

        return redirect()->to('/profile');
    }
}