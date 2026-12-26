<?php  

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\RoleModel; // Needed to assign default role
use App\Models\RankModel; 
use App\Models\ActivityLogModel;
use App\Models\ShortUrlModel;
use CodeIgniter\I18n\Time;

use Config\Services;

class AuthController extends BaseController
{
    protected $activityLogModel;
    protected $userModel;
    protected $roleModel;
    protected $shortUrlModel;
    protected $rankModel;
    protected $helpers = ['form', 'url'];

    public function __construct()
    {
        $this->activityLogModel = new ActivityLogModel();
        $this->userModel = new UserModel();
        $this->roleModel = new RoleModel();
        $this->rankModel = new RankModel();
        $this->shortUrlModel = new ShortUrlModel();
    }

    /**
     * Displays the login form.
     */
    public function login()
    {
        // If already logged in, redirect to dashboard
        if ($this->session->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }
        $data = [];
        return view('auth/login', $data);
    }

    /**
     * Handles the login form submission.
     */
    public function authenticate()
    {
        $rules = [
            'email' => 'required|valid_email',
            'password' => 'required|min_length[6]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()))->with('errors', $this->validator->getErrors());
        }

        $email = $this->request->getVar('email');
        $password = $this->request->getVar('password');

        $throttle = new \App\Services\LoginThrottle();
        $wait     = $throttle->waitSeconds((string) $email, $this->request->getIPAddress());
        if ($wait > 0) {
            return redirect()->back()->withInput()->with('error', \App\Services\LoginThrottle::message($wait));
        }

        $user = $this->userModel->where('email', $email)->first();

        if (!$user || !password_verify($password, $user['password'])) {
            $throttle->failed((string) $email, $this->request->getIPAddress());
            $this->session->setFlashdata('error', 'Invalid Email or Password.');
            // Log failed login attempt
            $this->activityLogModel->logActivity('Failed login attempt for: ' . $email, 'auth', null, null);
            return redirect()->back()->withInput();
        }

        // *** ONE LOGIN FOR EVERYONE ***
        // Administrators / back-office staff (user_kind='staff', incl. the Company
        // Account verified=7, plus the legacy verified codes 4/8/9/10) are signed in
        // through the admin sign-in from this same form: no separate URL to remember.
        $isStaff = ($user['user_kind'] ?? 'member') === 'staff'
            || in_array((int) $user['verified'], [4, 8, 9, 10], true);
        if ($isStaff) {
            return $this->adminAuthenticate();
        }

        // *** EMAIL VERIFICATION CHECK ***
        if ($user['email_conf'] == 0) {
            // Flash the user's email to the session so the required page can access it
            return redirect()->to('/verification/required')->with('pending_email', $user['email']);
        }

        // *** CREDIT NOTE BLOCK CHECK ***
        if ($user['is_blocked_for_cn'] == 1) {
            // Do NOT quote a fixed penalty amount here — the old ₹8,100 figure
            // was the legacy broker registration fee and is no longer accurate
            // (registration is free now). An admin reactivating the account
            // lifts this block.
            return redirect()->to('/login')->with('error',
                'Your account is currently blocked due to an expired credit note. Please contact support to reactivate your account.'
            );
        }

        if ($user['status'] === 'inactive') {
            $this->session->setFlashdata('error', 'Your account is inactive. Please contact support.');
            // Log login attempt for inactive user
            $this->activityLogModel->logActivity('Login attempt for inactive user: ' . $email, 'auth', $user['id'], $user['id']);
            return redirect()->back()->withInput();
        }

        // Get role name and ID for session
        $role = $this->roleModel->find($user['role_id']);
        // A user row can outlive a deleted/incorrect role after an import. Do
        // not dereference a missing role and turn an otherwise recoverable
        // login into a 500 page.
        if (! $role) {
            log_message('error', 'Login blocked because user ' . $user['id']
                . ' references missing role_id ' . var_export($user['role_id'], true));
            return redirect()->to('/login')->with('error', 'Your account setup is incomplete. Please contact support.');
        }
        $utype = false;
        if ($role['name'] == 'Admin'){
            $utype = true;
        }
        // $longurl = site_url("register?ref=").urlencode($user['ref_code']);
        $longurl = "register?ref=".urlencode($user['ref_code']);
        // var_dump($longurl);exit();
        $tinyUrl = '';
        if (($user['verified'] > 2)&& ($user['verified'] != 5)) {
            // Imported/admin-created users may not yet have an auto short URL.
            // Create it before building the Broker/Investor referral buttons so
            // no one receives the invalid bare `/br` or `/in` route.
            $shorturl = $this->shortUrlModel->findOrCreateForLongUrl($longurl);
            if ($user['verified'] != 4) {
                if (!$user['ref_code'] || !$user['sponsor_id']){
                $this->session->setFlashdata('error', 'ERROR A01: Some error with your profile! Kindly contact support at admin@nivaragrand.com');
                $this->activityLogModel->logActivity('ERROR A01 : ' . $email, 'auth', $user['id'], $user['id']);
                    // Redirect to Dashboard with ERROR Message 
                    return redirect()->to('/login');   // not signed in: /dashboard would replace this message with "Please log in"
                }
            }
            
            // Guard: a verified user without a short_urls row (e.g. imported /
            // admin-created accounts) must not 500 the login.
            $tinyUrl = $shorturl ? $shorturl->short_code : '';
        }

        // Set session data
        $sessionData = [
            'user_id' => $user['id'],
            'name' => $user['first_name'].' '.$user['last_name'],
            'email' => $user['email'],
            'mobile' => $user['mobile'],
            'ref' => $user['ref_code'],
            'picture' => $user['picture'],
            'role_id' => $user['role_id'], // Store role_id for permission checks
            'role_name' => $role['name'], // Store role name for display
            'profile_upd' => $user['profile_upd'], // Store role name for display
            'verified' => $user['verified'], // Store role name for display
            'sponsor' => $user['sponsor_id'], // Store role name for display
            'isLoggedIn' => true,
            'isAdmin' => $utype,
            'tinyurl' => $tinyUrl,
            'rank_id' =>$user['rank_id'],
            'broker_investor' => $user['broker_investor'],
            'user_kind' => $user['user_kind'] ?? 'member',
        ];

        $throttle->succeeded((string) $email, $this->request->getIPAddress());
        $this->session->regenerate(true);   // a session ID planted before sign-in is useless afterwards
        $this->session->set($sessionData);
        // A fresh login re-arms the once-per-login dashboard popups (investors):
        // "Verify your profile" and "Complete your KYC".
        $this->session->remove('verify_popup_seen');
        $this->session->remove('kyc_popup_seen');
        // var_dump($sessionData); exit();

        // IF $user['role_id'] == 'Admin', Check if Rank is added, otherwise, add User (5%) Rank to Admin/
        // Create a master account below this, and upgrade it to highest rank. 
        // This way, admin will not receive any income, and the Master account will act as the first account for the team.
        
        if (($user['rank_id'] == NULL) && ($role['name'] == 'Admin')){
            $rank = $this->rankModel->where('rank_name', 'User')->first();
            $data = [
                'rank_id' => $rank->rank_id,
            ];
            $this->userModel->update($user['id'], $data);
        }
        

        
        // Log successful login
        $this->activityLogModel->logActivity('User logged in : '.$user['email'], 'auth', $user['id'], $user['id']);
        if ((strtolower(esc(session()->get('role_name'))) == 'user') && (esc(session()->get('verified')) == '0' )){ 
            $this->session->setFlashdata('success', 'Welcome <b>'.esc($user['first_name'].' '.$user['last_name']).'</b>.<br/>Kindly complete your profile to proceed.');
            return redirect()->to('/profile');
        } else if ((strtolower(esc(session()->get('role_name'))) == 'user') && (esc(session()->get('verified')) == '2' )){ 
            // Brokers land on the dashboard; only investors are sent to the purchase page.
            if (strtolower((string) ($user['broker_investor'] ?? '')) === 'broker') {
                $this->session->setFlashdata('success', ' Welcome '.$user['first_name'].' '.$user['last_name'].'.');
                return redirect()->to('/dashboard');
            }
            $this->session->setFlashdata('success', 'Welcome <b>'.esc($user['first_name'].' '.$user['last_name']).'</b>.<br/>Kindly make payment to proceed.');
            return redirect()->to('/properties/purchase');
        } else if ((strtolower(esc(session()->get('role_name'))) == 'user') && (esc(session()->get('verified')) == '12' )){ 
            $this->session->setFlashdata('error', 'Welcome <b>'.esc($user['first_name'].' '.$user['last_name']).'</b>.<br/>Your recent payment was rejected. Kindly reupload your payment details to proceed.');
            return redirect()->to('/payments/reupload');
        } else {
            $this->session->setFlashdata('success', ' Welcome '.$user['first_name'].' '.$user['last_name'].'.');
            return redirect()->to('/dashboard');
        }

        
    }

    /**
     * Displays the dedicated ADMIN login form.
     */
    public function adminLogin()
    {
        if ($this->session->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/admin_login');
    }

    /**
     * Handles the ADMIN login submission. Only administrators / back-office
     * staff (verified 4=Admin, 8=Verifier, 9=Accounts A, 10=Accounts B) may
     * sign in here; everyone else is rejected and pointed at the member login.
     */
    public function adminAuthenticate()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]'
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()))->with('errors', $this->validator->getErrors());
        }

        $email    = $this->request->getVar('email');
        $password = $this->request->getVar('password');

        $throttle = new \App\Services\LoginThrottle();
        $wait     = $throttle->waitSeconds((string) $email, $this->request->getIPAddress());
        if ($wait > 0) {
            return redirect()->to('/admin/login')->with('error', \App\Services\LoginThrottle::message($wait))->withInput();
        }

        $user     = $this->userModel->where('email', $email)->first();

        if (!$user || !password_verify($password, $user['password'])) {
            $throttle->failed((string) $email, $this->request->getIPAddress());
            $this->activityLogModel->logActivity('Admin failed login for: ' . $email, 'auth', null, null);
            return redirect()->to('/admin/login')->with('error', 'Invalid Email or Password.')->withInput();
        }

        // *** ADMIN-ONLY GATE ***
        // Admit any company/staff user (user_kind='staff', incl. Company Account
        // verified=7) plus the legacy back-office verified codes 4/8/9/10.
        $isStaff = ($user['user_kind'] ?? 'member') === 'staff'
            || in_array((int) $user['verified'], [4, 8, 9, 10], true);
        if (!$isStaff) {
            $this->activityLogModel->logActivity('Non-admin attempted admin login: ' . $email, 'auth', $user['id'], $user['id']);
            return redirect()->to('/admin/login')->with('error', 'This login is for administrators only. Please use the member login.');
        }

        if ($user['email_conf'] == 0) {
            return redirect()->back()->with('error', 'Please verify your email address first.');
        }
        if ($user['status'] === 'inactive') {
            $this->activityLogModel->logActivity('Admin login for inactive account: ' . $email, 'auth', $user['id'], $user['id']);
            return redirect()->back()->with('error', 'Your account is inactive. Please contact support.');
        }

        // Build the session (mirrors authenticate()).
        $role  = $this->roleModel->find($user['role_id']);
        if (! $role) {
            log_message('error', 'Admin login blocked because user ' . $user['id']
                . ' references missing role_id ' . var_export($user['role_id'], true));
            return redirect()->back()->with('error', 'Your account setup is incomplete. Please contact support.');
        }
        $utype = ($role['name'] === 'Admin');
        $throttle->succeeded((string) $email, $this->request->getIPAddress());
        $this->session->regenerate(true);   // a session ID planted before sign-in is useless afterwards

        $tinyUrl = '';
        if (($user['verified'] > 2) && ((int) $user['verified'] !== 4) && ($user['verified'] != 5)) {
            $longurl  = "register?ref=" . urlencode($user['ref_code']);
            $shorturl = $this->shortUrlModel->where('long_url', $longurl)->first();
            if ($shorturl) {
                $tinyUrl = $shorturl->short_code;
            }
        }

        $this->session->set([
            'user_id'         => $user['id'],
            'name'            => $user['first_name'] . ' ' . $user['last_name'],
            'email'           => $user['email'],
            'mobile'          => $user['mobile'],
            'ref'             => $user['ref_code'],
            'picture'         => $user['picture'],
            'role_id'         => $user['role_id'],
            'role_name'       => $role['name'],
            'profile_upd'     => $user['profile_upd'],
            'verified'        => $user['verified'],
            'sponsor'         => $user['sponsor_id'],
            'isLoggedIn'      => true,
            'isAdmin'         => $utype,
            'tinyurl'         => $tinyUrl,
            'rank_id'         => $user['rank_id'],
            'broker_investor' => $user['broker_investor'],
            'user_kind'       => $user['user_kind'] ?? 'staff',
        ]);

        $this->activityLogModel->logActivity('Admin logged in : ' . $user['email'], 'auth', $user['id'], $user['id']);
        $this->session->setFlashdata('success', 'Welcome ' . $user['first_name'] . ' ' . $user['last_name'] . '.');
        return redirect()->to('/dashboard');
    }

    /**
     * Logs out the current user.
     */
    public function logout()
    {
        $userId = $this->session->get('user_id');
        $email = $this->session->get('email');
        $this->session->destroy();
        // Log logout
        $this->activityLogModel->logActivity('User logged out : '.$email, 'auth', $userId, $userId);
        // everyone signs in on /login (staff are recognised there)
        return redirect()->to('/login')->with('success', 'You have been logged out.');
    }

    /**
     * Displays the registration form and handles new user registration.
     */
    public function register()
    {
        $ref = $this->request->getGet('ref');

        // If already logged in, redirect to dashboard
        if ($this->session->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        // Optional team-agent tag (?t=<memberId>) — the agent whose tagged link
        // brought the customer in. Carried into the form as a hidden field.
        $t = $this->request->getGet('t');

        $data = [];
        if (isset($ref)){
            if(strlen($ref)==18 ){
                $data = [
                    'sponsor' => $ref,
                ];
                if ($t !== null && ctype_digit((string) $t)) {
                    $data['source_member'] = (int) $t;
                }
            }else{
                $data = [
                    'ref_error' => 'This referral link is not valid.',
                ];
                return view('auth/register', $data);
            }
            
        }else{
            $data = [
                    'ref_error' => 'Accounts are opened with a referral link.',
                ];
            return view('auth/register', $data);
        }

        // Load the registration view
        return view('auth/register', $data);
    }

    

    public function verify($code)
    {
        $user = $this->userModel->where('verification_code', $code)->first();

        if ($user) {
            $this->userModel->update($user['id'], ['is_verified' => 1, 'verification_code' => null]);
            // $this->userModel->update($user['id'], ['is_verified' => 1, 'verified' => 2, 'verification_code' => null]);
            session()->setFlashdata('success', 'Account verified successfully! You can now log in.');
        } else {
            session()->setFlashdata('error', 'Invalid or expired verification link.');
        }

        return redirect()->to(base_url('login'));
    }


    /**
     * Displays the registration form and handles new user registration
     * with Referral Code link provided by Sponsor
     */
    /**
     * Hand the registration form a currently-valid CSRF token.
     *
     * CodeIgniter rotates the hash on every accepted POST. The form reads the
     * new one out of each reply, but a reply that never arrives (dropped
     * connection, an error page instead of JSON) leaves it holding a spent
     * token — and every later attempt would fail on CSRF rather than on
     * anything the applicant did, with no way out but a reload that empties
     * the form. This is how it recovers.
     *
     * GET, so reading the token never rotates what it reports. Session-scoped:
     * it returns this visitor's own token and confers nothing on anyone else.
     *
     * Route (GET): /register-csrf
     */
    public function registerCsrf()
    {
        return $this->response->setJSON([
            'success' => true,
            'csrf'    => [
                'csrf_token_name' => csrf_token(),
                'csrf_hash'       => csrf_hash(),
            ],
        ]);
    }

    public function registerref()
    {

        // If already logged in, redirect to dashboard
        if ($this->session->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        $data = [];
       
        if ($this->request->getPost()) {
            // Define validation rules for registration
            $rules = [
                'first_name' => 'required|min_length[2]|max_length[100]',
                'last_name' => 'permit_empty|max_length[100]',
                'mobile' => 'required|min_length[10]|is_unique[users.mobile]',
                'email' => 'required|valid_email|is_unique[users.email]',
                'password' => [
                    'label'  => 'Password',
                    'rules'  => 'required|min_length[10]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z\d]).{10,}$/]',
                    'errors' => [
                        'min_length'  => 'Your password must be at least 10 characters long.',
                        'regex_match' => 'Your password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.'
                    ]
                ],
                'confirm_password' => 'required|matches[password]',
                'sponsor' => 'required|min_length[18]',
                // Optional, broker code links only; same format the profile accepts.
                // regex_match only keeps a pattern as-is when it starts with '/', so '/' delimiters and an escaped slash.
                'rera_agent_no' => 'permit_empty|min_length[4]|max_length[60]|regex_match[/^[A-Za-z0-9][A-Za-z0-9\/. _-]+$/]',
            ];

            $messages = [ // Optional: Custom error messages
                'first_name' => [
                    'required' => 'First Name is required.'
                ],
                'last_name' => [
                    'required' => 'First Name is required.'
                ],
                
                'mobile' => [
                    'required' => 'Mobile Number is required.',
                    'min_length' => 'Mobile Number must be 10 numbers long',
                    'is_unique' => 'Sorry, that mobile number is already registered.'
                ],
                'email' => [
                    'is_unique' => 'Sorry, that email is already taken.'
                ],
                'password' => [
                    'required' => 'Password is required.',
                    'min_length' => 'Password must be 8 character long'
                ],
                'sponsor' => [
                    'required' => 'Sponsor Code is required.'
                ],
                'rera_agent_no' => [
                    'regex_match' => 'Enter the RERA agent number as printed on your certificate (letters, digits, / . - only), or leave it empty.',
                    'min_length'  => 'The RERA agent number looks too short. Check it, or leave it empty.',
                    'max_length'  => 'The RERA agent number can be at most 60 characters.',
                ],
            ];

            // ── Company-Broker capture — only when the feature is ENABLED and the
            //    user ticked "Register as Company". Fields are validated
            //    conditionally so individual signups are completely unaffected. ──
            $companyEnabled = ((new \App\Models\SettingModel())->getSetting('company_broker_enabled') ?? 'false') === 'true';
            $asCompany      = $companyEnabled && ($this->request->getPost('register_as_company') === '1');
            $companyGst     = $asCompany && ($this->request->getPost('company_is_gst') === '1');
            $companyType    = (string) $this->request->getPost('company_type');
            if ($asCompany) {
                $rules['company_type']  = 'required|in_list[Proprietorship,LLC,Private Limited,Public Limited]';
                $rules['legal_name']    = 'required|min_length[2]|max_length[255]';
                $rules['company_state'] = 'required|exact_length[2]';
                if ($companyGst) {
                    // GSTIN format: 2 state digits + 10-char PAN + entity + 'Z' + checksum.
                    $rules['gst_number'] = 'required|regex_match[/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/]';
                    if (in_array($companyType, ['LLC', 'Private Limited', 'Public Limited'], true)) {
                        $rules['company_pan'] = 'required|exact_length[10]';
                    }
                }
            }

            if ($this->validate($rules, $messages)) {
                // Find the default 'User' role ID
                $defaultRole = $this->roleModel->where('name', 'User')->first();
                // Every new user starts at the LOWEST rank by commission % (not a
                // hard-coded 'User' rank), so the ladder always begins at the bottom.
                $defaultRank = $this->rankModel->getLowestRank();
                // Misconfiguration, not the applicant's mistake. Nothing they can
                // retype fixes it, so the form is kept intact and the message
                // simply says to contact us — rather than emptying the form for
                // a problem that is entirely ours.
                $configError = null;
                if (!$defaultRole)      $configError = 'Default user role not found. Please contact administrator.';
                elseif (!$defaultRank)  $configError = 'No ranks are configured. Please contact administrator.';

                if ($configError !== null) {
                    if ($this->request->isAJAX()) {
                        return $this->response->setJSON([
                            'success' => false,
                            'errors'  => ['_general' => $configError],
                            'csrf'    => [
                                'csrf_token_name' => csrf_token(),
                                'csrf_hash'       => csrf_hash(),
                            ],
                        ]);
                    }

                    $this->session->setFlashdata('error', $configError);
                    return redirect()->back()->withInput();
                }

                $request = \Config\Services::request();
                $last_ip = $request->getIPAddress();
                $fullsponsor =  $this->request->getVar('sponsor');
                $sponsor = substr($fullsponsor, 0, -2);
                $type = '';
                $lastTwoChars = substr($fullsponsor, -2);
                if ($lastTwoChars === "br") {
                    $type = 'Broker';
                } else if ( $lastTwoChars === "in") {
                    $type = 'Investor';
                }
                $ref = $this->generateUniqueRandomNumericString(16);

                // Referral links are inactive until the referrer verifies their
                // account. Block a signup made under an UNVERIFIED member sponsor
                // (a broker/investor at verified 0/1/2/5). Admin / company
                // sponsors (verified 4) and system codes are unaffected.
                $sponsorRow = $this->userModel->where('ref_code', $sponsor)->first();
                if ($sponsorRow
                    && strtolower((string) ($this->roleModel->find($sponsorRow['role_id'])['name'] ?? '')) === 'user'
                    && in_array((string) ($sponsorRow['verified'] ?? '0'), ['0', '1', '2', '5'], true)) {
                    $msg = 'This referral link is not active yet. The referrer needs to verify their account first. Please use a valid referral link.';
                    if ($this->request->isAJAX()) {
                        return $this->response->setJSON([
                            'success' => false,
                            'errors'  => ['_general' => $msg],
                            'csrf'    => ['csrf_token_name' => csrf_token(), 'csrf_hash' => csrf_hash()],
                        ]);
                    }
                    return redirect()->back()->withInput()->with('error', $msg);
                }

                // Plain investors (not sub-brokers) cannot add anyone below them.
                helper('team');
                if ($sponsorRow && is_plain_investor($sponsorRow)) {
                    $msg = 'This referral link cannot be used to register. Please ask your broker for a valid referral link.';
                    if ($this->request->isAJAX()) {
                        return $this->response->setJSON([
                            'success' => false,
                            'errors'  => ['_general' => $msg],
                            'csrf'    => ['csrf_token_name' => csrf_token(), 'csrf_hash' => csrf_hash()],
                        ]);
                    }
                    return redirect()->back()->withInput()->with('error', $msg);
                }

                // Company teams: resolve the ?t=<memberId> attribution tag. It is
                // only honoured when the tagged user is an AGENT belonging to the
                // sponsoring company; otherwise ignored. The customer is still
                // sponsored by the company (so commission accrues to the company).
                $sourcedByMember = null;
                $sourceMemberIn  = $this->request->getPost('source_member');
                if ($sourceMemberIn !== null && ctype_digit((string) $sourceMemberIn)) {
                    $agent       = $this->userModel->find((int) $sourceMemberIn);
                    $sponsorUser = $this->userModel->where('ref_code', $sponsor)->first();
                    if ($agent && $sponsorUser && (int) ($agent['parent_company_id'] ?? 0) === (int) $sponsorUser['id']) {
                        $sourcedByMember = (int) $sourceMemberIn;
                    }
                }

                $email = $this->request->getPost('email');
                // $emailOtpCode = mt_rand(100000, 999999);
                $smsOtpCode = mt_rand(100000, 999999);
                $otpExpiresAt = Time::now()->addMinutes(5)->toDateTimeString();
                

                // Create the user
                $userData = [
                    'first_name' => $this->request->getVar('first_name'),
                    'last_name' => $this->request->getVar('last_name'),
                    'mobile' => $this->request->getVar('mobile'),
                    'email' => $this->request->getVar('email'),
                    'password' => $this->request->getVar('password'), // Password will be hashed by UserModel's beforeInsert/Update hook
                    'ref_code' => $ref,
                    'sponsor_id' => $sponsor,
                    'role_id' => $defaultRole['id'], // Assign default 'User' role
                    // 'email_code'  => $emailOtpCode,
                    'sms_code'  => $smsOtpCode,                    
                    // 'email_otp_expires_at' => $otpExpiresAt,
                    'sms_otp_expires_at' => $otpExpiresAt,
                    'broker_investor' => $type,
                    'status' => 'active',
                    'whatsapp_allow' => '1',
                    'rank_id' => $defaultRank->rank_id,
                    'last_ip' => $last_ip,
                    'entity_type' => $asCompany ? 'Company' : 'Individual',
                    'sourced_by_member' => $sourcedByMember,
                ];
                if ($asCompany && $companyGst) {
                    $userData['is_gst_registered'] = 1;
                }
                $reraNo = strtoupper(trim((string) $this->request->getPost('rera_agent_no')));
                if ($type === 'Broker' && $reraNo !== '') {
                    $userData['rera_agent_no'] = $reraNo;
                }
                // var_dump($userData); exit();        //Remove this line
                try {
                    // Capture the ID returned by this insert. Calling insertID()
                    // afterwards is unsafe because UserModel's afterInsert
                    // notification performs other database inserts first.
                    $userId = $this->userModel->insert($userData, true);
                    if ($userId === false) {
                        throw new \RuntimeException('Registration insert did not return a user ID.');
                    }
                } catch (\Throwable $e) {
                    $dup = $this->duplicateFieldMessage($e);
                    if ($dup === null) { log_message('error', 'registration save failed: ' . $e->getMessage()); }
                    $saveError = $dup ?? 'Registration could not be completed. Please try again.';

                    // A race the is_unique rules cannot close: two signups with
                    // the same email land together and the database rejects the
                    // second. Same treatment as a validation failure — the form
                    // stays put, and the message names the field where it can.
                    if ($this->request->isAJAX()) {
                        return $this->response->setJSON([
                            'success' => false,
                            'errors'  => $this->duplicateFieldErrors($e, $saveError),
                            'csrf'    => [
                                'csrf_token_name' => csrf_token(),
                                'csrf_hash'       => csrf_hash(),
                            ],
                        ]);
                    }

                    return redirect()->back()->withInput()->with('error', $saveError);
                }
                $userId = (int) $userId;
  
                // Persist the company/GST details for a company registration.
                if ($asCompany) {
                    $stateCode = $companyGst
                        ? substr(strtoupper(trim((string) $this->request->getPost('gst_number'))), 0, 2)
                        : (string) $this->request->getPost('company_state');
                    (new \App\Models\UserGstModel())->insert([
                        'user_id'            => $userId,
                        'legal_name'         => trim((string) $this->request->getPost('legal_name')),
                        'company_type'       => $companyType,
                        'gst_number'         => $companyGst ? strtoupper(trim((string) $this->request->getPost('gst_number'))) : null,
                        'company_pan'        => ($companyGst && in_array($companyType, ['LLC', 'Private Limited', 'Public Limited'], true))
                                                 ? strtoupper(trim((string) $this->request->getPost('company_pan'))) : null,
                        'cin_no'             => trim((string) $this->request->getPost('company_cin')) ?: null,
                        'registered_address' => trim((string) $this->request->getPost('company_address')) ?: null,
                        'state_code'         => $stateCode,
                    ]);
                }

                //Create Short URL for the New User
                $longurl = "register?ref=" . urlencode($ref);
                $this->shorten($longurl);

                // Refresh team size for everyone above the new member right away,
                // so their dashboard / My Team reflect the join without waiting
                // for the scheduled rebuild. A failure here must not fail signup.
                try {
                    $downline = new \App\Services\DownlineService();
                    $upRef    = trim((string) $sponsor);
                    $seen     = [];
                    for ($depth = 0; $upRef !== '' && $depth < 60; $depth++) {
                        $up = $this->userModel->where('ref_code', $upRef)->first();
                        if (! $up || isset($seen[(int) $up['id']])) {
                            break;
                        }
                        $seen[(int) $up['id']] = true;
                        $downline->calculateTeamData((int) $up['id']);
                        $upRef = trim((string) ($up['sponsor_id'] ?? ''));
                    }
                } catch (\Throwable $e) {
                    log_message('error', 'Team totals refresh after registration failed: ' . $e->getMessage());
                }

                // Log new user registration

                // Send OTP email
                // $this->sendVerificationEmail($email, $emailOtpCode);     //ACTIVATE on production

                // 1. Generate and save the verification code
                $verificationCode = $this->userModel->setVerificationCode($userId);

                // Send the verification email. The user is already created, so
                // a mailer failure (bad/missing SMTP creds, unverified sender, etc.)
                // must NOT break registration — it is logged (in EmailService and
                // here) so the admin can resend, rather than 500-ing the signup.
                $sent = false;
                try {
                    $emailService = new \App\Services\EmailService();
                    $sent = $emailService->sendVerificationEmail(
                        $userData['email'],
                        $verificationCode,
                        $userData['first_name']
                    );
                    if (!$sent) {
                        log_message('error', 'Verification email not sent to ' . $userData['email'] . ' — check SMTP credentials (.env email.* / Settings → Email).');
                    }
                } catch (\Throwable $e) {
                    log_message('error', 'Verification email threw for ' . $userData['email'] . ': ' . $e->getMessage());
                    // Use the real new user id (not 0) — activity_logs.user_id has an
                    // FK to users(id), so 0 would violate it during registration.
                    $this->activityLogModel->logErrorActivity('Verification Email exception for ' . $userData['email'], $e->getMessage(), 'auth', $userId, $userId);
                }

                // Never claim that a message was sent when the SMTP provider
                // rejected it. The account still exists, and the user can use
                // the resend flow after an administrator repairs mail settings.
                $registrationMessage = $sent
                    ? 'Registration successful! Kindly verify your email-id by clicking on the link sent to you via email.'
                    : 'Registration completed, but we could not send the verification email. Please use “resend verification link” after contacting support.';
                $this->session->setFlashdata($sent ? 'success' : 'error', $registrationMessage);

                $this->activityLogModel->logActivity('New user registered: ' . $userData['email'], 'auth', $userId, $userId);

                // Notify all admin users about the new registration
                try {
                    $db = \Config\Database::connect();
                    $adminRows = $db->table('users')->select('id')->where('role_id', 1)->get()->getResultArray();
                    $adminIds = array_map(fn($r) => (int)$r['id'], $adminRows);
                    if (!empty($adminIds)) {
                        $notificationModel = new \App\Models\NotificationModel();
                        $brokerText = ($type === 'Broker') ? 'Broker' : 'User';
                        $notificationModel->fanOutToUsers($adminIds, [
                            'title'    => 'New ' . $brokerText . ' Registered',
                            'body'     => 'New ' . strtolower($brokerText) . ' ' . $userData['first_name'] . ' ' . $userData['last_name'] . ' (' . $userData['email'] . ') registered and is pending verification.',
                            'kind'     => 'user_registration',
                            'severity' => 'info',
                            'link'     => site_url('users/list'),
                        ]);
                    }
                } catch (\Throwable $e) {
                    log_message('error', 'Admin notification on registration failed: ' . $e->getMessage());
                }

                // The success flash is left in the session for /login to render.
                if ($this->request->isAJAX()) {
                    return $this->response->setJSON([
                        'success'  => true,
                        'email_sent' => $sent,
                        'message' => $registrationMessage,
                        'redirect' => site_url('login'),
                    ]);
                }

                return redirect()->to('/login');
            } else {
                $errors = $this->validator->getErrors();

                // The page submits over AJAX so a rejected registration does not
                // cost the applicant everything they typed. Errors go back keyed
                // BY FIELD, so each one can be shown against the input it is
                // about instead of as a list at the top of a blank form.
                if ($this->request->isAJAX()) {
                    return $this->response->setJSON([
                        'success' => false,
                        'errors'  => $errors,
                        'csrf'    => [
                            'csrf_token_name' => csrf_token(),
                            'csrf_hash'       => csrf_hash(),
                        ],
                    ]);
                }

                // Non-AJAX fallback (no JS). Re-render rather than redirect, and
                // hand the view back what was submitted so the form is not blank.
                //
                // NOT setFlashdata: this render IS the response, so a flashed
                // message would be shown here AND again on whatever the
                // applicant opened next.
                $data['validation'] = $this->validator;
            }
        }

        // The sponsor code arrives as ?ref= on the GET, but this POST goes to
        // /registerref with no query string — so on a re-render the hidden field
        // had nothing to render and came back empty. That produced the
        // "Sponsor Code is required" on a form the applicant had filled in
        // correctly, and left them unable to submit under that code at all:
        // the referral was silently dropped, and with it the sponsor's
        // commission. Carry it (and the team-agent tag) back from the POST.
        if ($this->request->getPost()) {
            $postedSponsor = (string) ($this->request->getPost('sponsor') ?? '');
            if ($postedSponsor !== '' && !isset($data['sponsor'])) {
                $data['sponsor'] = $postedSponsor;
            }

            $postedAgent = $this->request->getPost('source_member');
            if ($postedAgent !== null && ctype_digit((string) $postedAgent) && !isset($data['source_member'])) {
                $data['source_member'] = (int) $postedAgent;
            }
        }

        // Load the registration view
        return view('auth/register', $data);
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

    // private function generateUniqueNumericString($length = 16) 
    // {
    //     $numbers = '0123456789';
    //     $numericString = '';

    //     // Generate a random string of digits
    //     for ($i = 0; $i < $length; $i++) {
    //         $numericString .= $numbers[random_int(0, strlen($numbers) - 1)];
    //     }

    //     // For added uniqueness (though not strictly necessary for random numbers),
    //     // you could prepend a timestamp or part of a unique ID if desired.
    //     // However, for a truly random 16-digit number, the above loop is sufficient.

    //     return $numericString;
    // }

    /**
     * Generates a cryptographically secure, random 16-digit numeric string
     * and checks the database recursively to ensure global uniqueness.
     * * @param int $length The desired length of the string (default 16).
     * @return string The unique 16-digit string.
     */
    private function generateUniqueRandomNumericString($length = 16)
    {
        // $userModel = new \App\Models\UserModel();
        $numericString = '';

        // 1. Generate a purely random numeric string of the required length
        for ($i = 0; $i < $length; $i++) {
            // Use random_int() for cryptographically secure randomness
            $numericString .= random_int(0, 9);
        }
        
        // 2. Check the 'ref_code' column in the database for the generated code
        $is_used = $this->userModel->where('ref_code', $numericString)->countAllResults();

        if ($is_used > 0) {
            // 3. If the code is found (collision), regenerate and re-check recursively
            return $this->generateUniqueRandomNumericString($length);
        }

        // 4. Code is guaranteed to be unique
        return $numericString;
    }

    /**
    * Validates a password's strength based on several criteria.
    * This function mirrors the logic of the provided JavaScript code.
    *
    * @param string $password The password to validate.
    * @return array An associative array with 'success' and 'message' keys.
    */
    function validatePasswordStrength(string $password): array
    {
        $feedback = [];
        $strength = 0;

        // Criteria 1: Length (at least 8 characters)
        if (strlen($password) >= 8) {
            $strength++;
            $feedback[] = 'Length: OK.';
        } else {
            $feedback[] = 'Length: Must be at least 8 characters.';
        }

        // Criteria 2: Uppercase letters
        if (preg_match('/[A-Z]/', $password)) {
            $strength++;
            $feedback[] = 'Uppercase: OK.';
        } else {
            $feedback[] = 'Uppercase: Missing.';
        }

        // Criteria 3: Lowercase letters
        if (preg_match('/[a-z]/', $password)) {
            $strength++;
            $feedback[] = 'Lowercase: OK.';
        } else {
            $feedback[] = 'Lowercase: Missing.';
        }

        // Criteria 4: Numbers
        if (preg_match('/[0-9]/', $password)) {
            $strength++;
            $feedback[] = 'Numbers: OK.';
        } else {
            $feedback[] = 'Numbers: Missing.';
        }

        // Criteria 5: Special characters
        if (preg_match('/[^A-Za-z0-9]/', $password)) {
            $strength++;
            $feedback[] = 'Special Characters: OK.';
        } else {
            $feedback[] = 'Special Characters: Missing.';
        }

        // Prepare the final response message
        $strengthText = '';
        if ($strength <= 0) {
            $strengthText = 'Very Weak';
        } else if ($strength <= 2) {
            $strengthText = 'Weak';
        } else if ($strength <= 4) {
            $strengthText = 'Medium';
        } else {
            $strengthText = 'Strong';
        }

        $message = $strengthText . ' (' . implode(' ', $feedback) . ')';

        return [
            'success' => $strength >= 5, // You can adjust this to a different threshold if needed
            'message' => $message,
        ];
    }

    // --- FORGOT PASSWORD FUNCTIONALITY ---

    /**
     * Displays the forgot password form.
     */
    public function forgotPassword()
    {
        return view('auth/forgot_password');
    }

    /**
     * Processes the forgot password request.
     */
    public function processForgotPassword()
    {
        $email = trim((string) $this->request->getPost('email'));
        // asked before the account is looked up, so the answer does not say whether it exists
        if ($email !== '' && ! \App\Services\LoginThrottle::mayEmail('reset', $email, $this->request->getIPAddress())) {
            return redirect()->to('/forgot-password')->with('error', \App\Services\LoginThrottle::MAIL_MESSAGE);
        }
        $user = $email !== '' ? $this->userModel->findByEmail($email) : null;

        if (!$user) {
            // To prevent user enumeration, we return a generic success message
            // even if the email doesn't exist.
            return redirect()->to('/forgot-password')->with('success', 'If a matching account was found, a password reset link has been sent to your email address.');
        }

        // Generate a secure token
        $token = bin2hex(random_bytes(32));
        $tokenExpiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));

        // Save the token and its expiration to the user record
        $this->userModel->update($user['id'], [
            'token' => UserModel::linkHash($token),
            'token_expires_at' => $tokenExpiresAt,
        ]);

        // Create the reset link
        $resetLink = base_url('/reset-password/' . $token);

        // Send the email
        $email = \Config\Services::email();
        $email->setFrom(config('Email')->fromEmail, 'Nivara Grand');
        $email->setTo($user['email']);
        $email->setSubject('Password Reset Request');
        // Load the email view
        $message = view('emails/forgot_password_email', [
            'resetLink' => $resetLink
        ]);
        // $message = "Hello,\n\nYou have requested a password reset for your account. \nPlease click the following link to reset your password:\n\n" . $resetLink . "\n\nThis link will expire in one hour.\n\nIf you did not request a password reset, please ignore this email.";
        $email->setMessage($message);
        
        if ($email->send()) {
            return redirect()->to('/forgot-password')->with('success', 'If a matching account was found, a password reset link has been sent to your email address.');
        } else {
            return redirect()->to('/forgot-password')->with('error', 'Unable to send password reset email. Please try again later.');
        }
    }

    /**
     * Displays the password reset form.
     */
    public function resetPassword($token = null)
    {
        if (!$token) {
            return redirect()->to('/forgot-password')->with('error', 'This password reset link is invalid or has expired.');
        }
        
        $user = $this->userModel->findByLinkToken($token);

        if (!$user) {
            return redirect()->to('/forgot-password')->with('error', 'This password reset link is invalid or has expired.');
        }

        // Token is valid, show the reset form
        return view('auth/reset_password', ['token' => $token]);
    }

    /**
     * Processes the new password submission.
     */
    public function updatePassword()
    {
        $validationRules = [
            'token' => 'required',
            'password' => [
                    'label'  => 'Password',
                    'rules'  => 'required|min_length[8]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*])[A-Za-z\d!@#$%^&*]{8,}$/]',
                    'errors' => [
                        'min_length'  => 'Your password must be at least 8 characters long.',
                        'regex_match' => 'Your password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.'
                    ]
                ],
                'password_confirm' => 'required|matches[password]'
            ]; 

        $messages = [ 
            'password' => [
                'required' => 'Password is required.',
                'min_length' => 'Password must be 8 character long'
            ]
        ];


        if ($this->validate($validationRules, $messages)) {

            $token = $this->request->getPost('token');
            $newPassword = $this->request->getPost('password');

            $user = $this->userModel->findByLinkToken($token);

            if (!$user) {
                return redirect()->to('/forgot-password')->with('error', 'This password reset link is invalid or has expired.');
            }

            // Update the password and clear the token/expiration fields
            $this->userModel->update($user['id'], [
                'password' => $newPassword,     //Password will be hashed by before_insert hook
                'token' => null,
                'token_expires_at' => null,
            ]);

            // the pause after wrong guesses promises that a reset helps
            (new \App\Services\LoginThrottle())->succeeded((string) $user['email'], $this->request->getIPAddress());

            return redirect()->to('/login')->with('success', 'Your password has been reset successfully. You can now log in with your new password.');
        } else {
            // If validation fails, pass validation errors to the view
            $data['validation'] = $this->validator;
            $this->session->setFlashdata('error', \Config\Services::validation()->getErrors());
            return redirect()->back();
            
            
            // return redirect()->back()->withInput()->with('errors', \Config\Services::validation()->getErrors());
        }
    }
}
