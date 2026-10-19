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
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $email = $this->request->getVar('email');
        $password = $this->request->getVar('password');

        $user = $this->userModel->where('email', $email)->first();

        if (!$user || !password_verify($password, $user['password'])) {
            $this->session->setFlashdata('error', 'Invalid Email or Password.');
            // Log failed login attempt
            $this->activityLogModel->logActivity('Failed login attempt for: ' . $email, 'auth', null, null);
            return redirect()->back()->withInput();
        }

        // *** EMAIL VERIFICATION CHECK ***
        if ($user['email_conf'] == 0) {
            // Flash the user's email to the session so the required page can access it
            return redirect()->to('/verification/required')->with('pending_email', $user['email']);
        }

        // *** CREDIT NOTE BLOCK CHECK ***
        if ($user['is_blocked_for_cn'] == 1) {
            // Check if they have made the required payment (this requires checking your payment/dues table)
            // For simplicity, we just block them and tell them the amount due.
            return redirect()->to('/login')->with('error', 
                'Your account is currently blocked due to an expired credit note. 
                Please contact support and pay the penalty amount of ₹8100 to reactivate.'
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
        $utype = false;
        if ($role['name'] == 'Admin'){
            $utype = true;
        }
        // $longurl = site_url("register?ref=").urlencode($user['ref_code']);
        $longurl = "register?ref=".urlencode($user['ref_code']);
        $tinyUrl = '';
        if (($user['verified'] > 2)&& ($user['verified'] != 5)) {
            $shorturl = $this->shortUrlModel->where('long_url', $longurl)->first();
            if ($user['verified'] != 4) {
                if (!$user['ref_code'] || !$user['sponsor_id']){
                $this->session->setFlashdata('error', 'ERROR A01: Some error with your profile!<br>Kindly contact support at <b>support@gsiplgroup.com</b>');
                $this->activityLogModel->logActivity('ERROR A01 : ' . $email, 'auth', $user['id'], $user['id']);
                    // Redirect to Dashboard with ERROR Message 
                    return redirect()->to('/dashboard');
                }
            }
            
            $tinyUrl = $shorturl->short_code; 
               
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
            'broker_investor' => $user['broker_investor']
        ];
        
        $this->session->set($sessionData);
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
            $this->session->setFlashdata('success', 'Welcome <b>'.$user['first_name'].' '.$user['last_name'].'</b>.<br/>Kindly complete your profile to proceed.');
            return redirect()->to('/profile');
        } else if ((strtolower(esc(session()->get('role_name'))) == 'user') && (esc(session()->get('verified')) == '2' )){ 
            $this->session->setFlashdata('success', 'Welcome <b>'.$user['first_name'].' '.$user['last_name'].'</b>.<br/>Kindly make payment to proceed.');
            return redirect()->to('/properties/purchase');
        } else if ((strtolower(esc(session()->get('role_name'))) == 'user') && (esc(session()->get('verified')) == '12' )){ 
            $this->session->setFlashdata('error', 'Welcome <b>'.$user['first_name'].' '.$user['last_name'].'</b>.<br/>Your recent payment was rejected. Kindly reupload your payment details to proceed.');
            return redirect()->to('/payments/reupload');
        } else {
            $this->session->setFlashdata('success', ' Welcome '.$user['first_name'].' '.$user['last_name'].'.');
            return redirect()->to('/dashboard');
        }

        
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

        $data = [];
        if (isset($ref)){
            if(strlen($ref)==18 ){
                $data = [
                    'sponsor' => $ref,
                ];
            }else{
                $data = [
                    'ref_error' => '1',
                ];
                $this->session->setFlashdata('error', 'This Registration Link is Invalid!');
                return view('auth/register', $data);
            }
            
        }else{
            $data = [
                    'ref_error' => '1',
                ];
            $this->session->setFlashdata('error', 'Direct Registration not allowed!');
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
                    'rules'  => 'required|min_length[8]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*])[A-Za-z\d!@#$%^&*]{8,}$/]',
                    'errors' => [
                        'min_length'  => 'Your password must be at least 8 characters long.',
                        'regex_match' => 'Your password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.'
                    ]
                ],
                'confirm_password' => 'required|matches[password]',
                'sponsor' => 'required|min_length[18]'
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
            ];


            if ($this->validate($rules, $messages)) {
                // Find the default 'User' role ID
                $defaultRole = $this->roleModel->where('name', 'User')->first();
                $defaultRank = $this->rankModel->where('rank_name', 'User')->first();
                // var_dump($defaultRank);exit();
                if (!$defaultRole) {
                    $this->session->setFlashdata('error', 'Default user role not found. Please contact administrator.');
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
                    'last_ip' => $last_ip
                ];
                // var_dump($userData); exit();        //Remove this line
                $this->userModel->save($userData);
                $userId = $this->userModel->insertID();

                $this->session->setFlashdata('success', 'Registration successful! Kindly verify your email-id by clicking on the link sent to you via email.');
                // Log new user registration

                // Send OTP email
                // $this->sendVerificationEmail($email, $emailOtpCode);     //ACTIVATE on production

                // 1. Generate and save the verification code
                $verificationCode = $this->userModel->setVerificationCode($userId);

                // 2. Send the verification email
                $emailService = new \App\Services\EmailService();
                $emailService->sendVerificationEmail(
                    $userData['email'], 
                    $verificationCode, 
                    $userData['first_name']
                ); 

                $this->activityLogModel->logActivity('New user registered: ' . $userData['email'], 'auth', $userId, $userId);
                return redirect()->to('/login');
            } else {
                // If validation fails, pass validation errors to the view
                $data['validation'] = $this->validator;
                $this->session->setFlashdata('error', \Config\Services::validation()->getErrors());
                // return redirect()->back()->withInput()->with('errors', \Config\Services::validation()->getErrors());
            }
        }
        // Load the registration view
        return view('auth/register', $data);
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
        $email = $this->request->getPost('email');
        $user = $this->userModel->findByEmail($email);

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
            'token' => $token,
            'token_expires_at' => $tokenExpiresAt,
        ]);

        // Create the reset link
        $resetLink = base_url('/reset-password/' . $token);

        // Send the email
        $email = \Config\Services::email();
        $email->setFrom(config('Email')->fromEmail, 'GSIPL App');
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
        
        $user = $this->userModel->where('token', $token)->first();

        if (!$user || strtotime($user['token_expires_at']) < time()) {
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

            $user = $this->userModel->where('token', $token)->first();

            if (!$user || strtotime($user['token_expires_at']) < time()) {
                return redirect()->to('/forgot-password')->with('error', 'This password reset link is invalid or has expired.');
            }

            // Update the password and clear the token/expiration fields
            $this->userModel->update($user['id'], [
                'password' => $newPassword,     //Password will be hashed by before_insert hook
                'token' => null,
                'token_expires_at' => null,
            ]);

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