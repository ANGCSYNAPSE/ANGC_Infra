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
        
        return view('profile/index', $data);
    }

    /**
     * Handles updating the logged-in user's profile.
     */
    public function update()
    {
        $userId = session()->get('user_id');
        $email = session()->get('email');
        $user = $this->userModel->find($userId);

        if (!$user) {
            session()->setFlashdata('error', 'Your user profile could not be found.');
            return redirect()->to('/logout');
        }

        //Validation rules for profile update
        $rules = [
            'pancard' => 'min_length[10]|max_length[12]|is_unique[users.pancard]', 
            'aadhar' => 'min_length[12]|max_length[12]|is_unique[users.aadhar]', 
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        // The below User DAta is when USer Verification is active. 

        // $userData = [
        //     'date_birth' => $this->request->getPost('date_birth'),
        //     'aadhar' => $this->request->getPost('aadhar'),
        //     'pancard' => $this->request->getPost('pancard'),
        //     'address' => $this->request->getPost('address'),
        //     'city' => $this->request->getPost('city'),
        //     'state' => $this->request->getPost('state'),
        //     'pincode' => $this->request->getPost('pincode'),
        //     'broker_investor' => $this->request->getPost('broker_investor'),
        //     'profile_upd' => '1',
        //     'verified' => '0'
            
        // ];

        // The below User DAta is when USer Verification is disabled. 

        $userData = [
            'date_birth' => $this->request->getPost('date_birth'),
            'aadhar' => $this->request->getPost('aadhar'),
            'pancard' => $this->request->getPost('pancard'),
            'address' => $this->request->getPost('address'),
            'city' => $this->request->getPost('city'),
            'state' => $this->request->getPost('state'),
            'pincode' => $this->request->getPost('pincode'),
            'broker_investor' => $this->request->getPost('broker_investor'),
            'is_gst_registered' => (int)($this->request->getPost('is_gst_registered') === '1'),
            'profile_upd' => '1',
            'verified' => '2'
            
        ];

        // Only update password if provided and not empty
        // if (!empty($this->request->getPost('password'))) {
        //     $userData['password'] = $this->request->getPost('password');
        // }

        if ($this->userModel->update($userId, $userData)){
            // Update Profile_UPD  if changed
            // Generate Short URL
            $longurl = "register?ref=".urlencode($user['ref_code']);
            $ref = $this->shorten($longurl);

                session()->set('profile_upd', '1');

                // The below User DAta is when USer Verification is active. 
                // session()->set('verified', '0');

                // The below User DAta is when USer Verification is active. 
                session()->set('verified', '2');
        

            $this->session->setFlashdata('success', 'Your profile has been updated successfully.<bg/>Make Payment to proceed.');
            $this->activityLogModel->logActivity('Updated own profile : '.$email, 'profile', $userId);
            return redirect()->to('/properties/purchase');
        }else {
            $this->session->setFlashdata('error', 'Error while updatin Profile. Try Again Later!');
            $this->activityLogModel->logActivity('FAIL - Updated own profile : '.$email, 'profile', $userId);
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
        // $userId = session()->get('user_id');
        $user = $this->userModel->find($id);
        $allRanks = $this->rankModel->findAll();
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

        $rank = $this->rankModel->where('rank_id',$user['rank_id'])->first();

        //check if user account is verified, then only show the referral link & code
        if ($user['profile_upd'] == "1"){
            $longurl = "register?ref=".urlencode($user['ref_code']); 
            $data = [
                'title' => 'User Profile',
                'user' => $user,
                'rankname' => $rank->rank_name,
                'allranks' => $allRanks,
                'ref' => $this->shorten($longurl),
                'validation' => \Config\Services::validation(), // For validation errors
                'gstRecord' => $gstRecord,
                'total_income' => $totalIncome,
                'is_gst_registered' => (int)($user['is_gst_registered'] ?? 0)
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