<?php // app/Controllers/AuthController.php 

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\RoleModel; // Needed to assign default role
use App\Models\RankModel; 
use App\Models\ActivityLogModel;
use App\Models\ShortUrlModel;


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
        if (($user['verified'] >= 2)&& ($user['verified'] != 5)) {
            $shorturl = $this->shortUrlModel->where('long_url', $longurl)->first();
            // // Get the last executed query
            // $lastQuery = $this->shortUrlModel->db->getLastQuery();
            // var_dump($lastQuery); exit();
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
            'rank_id' =>$user['rank_id']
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
        

        $this->session->setFlashdata('success', 'Login successful! Welcome.');
        // Log successful login
        $this->activityLogModel->logActivity('User logged in', 'auth', $user['id'], $user['id']);
        return redirect()->to('/dashboard');
    }

    /**
     * Logs out the current user.
     */
    public function logout()
    {
        $userId = $this->session->get('user_id');
        $this->session->destroy();
        // Log logout
        $this->activityLogModel->logActivity('User logged out', 'auth', $userId, $userId);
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
            $data = [
                'sponsor' => $ref,
            ];
        }else{
            $this->session->setFlashdata('error', 'Direct Registration not allowed!');
            return view('auth/register');
        }

        
        // if ($this->request->getPost()) {
        //     // Define validation rules for registration
        //     $rules = [
        //         'first_name' => 'required|min_length[2]|max_length[100]',
        //         'last_name' => 'permit_empty|max_length[100]',
        //         'mobile' => 'required|min_length[10]',
        //         'email' => 'required|valid_email|is_unique[users.email]',
        //         'password' => 'required|min_length[6]',
        //         'confirm_password' => 'required|matches[password]'
        //     ]; 

        //     $messages = [ // Optional: Custom error messages
        //         'first_name' => [
        //             'required' => 'First Name is required.'
        //         ],
        //         'password' => [
        //             'required' => 'Mobile Number is required.',
        //             'min_length' => 'Mobile Number must be 10 numbers long'
        //         ],
        //         'email' => [
        //             'is_unique' => 'Sorry, that email is already taken.'
        //         ],
        //         'password' => [
        //             'required' => 'Password is required.',
        //             'min_length' => 'Password must be 8 character long'
        //         ]
        //     ];

        //     if ($this->validate($rules, $messages)) {
        //         // Find the default 'User' role ID
        //         $defaultRole = $this->roleModel->where('name', 'User')->first();
        //         if (!$defaultRole) {
        //             $this->session->setFlashdata('error', 'Default user role not found. Please contact administrator.');
        //             return redirect()->back()->withInput();
        //         }

        //         $request = \Config\Services::request();
        //         $last_ip = $request->getIPAddress();

        //         $ref = $this->generateUniqueNumericString(16);

        //         // Create the user
        //         $userData = [
        //             'first_name' => $this->request->getVar('first_name'),
        //             'last_name' => $this->request->getVar('last_name'),
        //             'mobile' => $this->request->getVar('mobile'),
        //             'email' => $this->request->getVar('email'),
        //             'password' => $this->request->getVar('password'), // Password will be hashed by UserModel's beforeInsert/Update hook
        //             'ref_code' => $ref,
        //             'role_id' => $defaultRole['id'], // Assign default 'User' role
        //             'status' => 'active',
        //             'whatsapp_allow' => '1', 
        //             'last_ip' => $last_ip
        //         ];
        //         $this->userModel->save($userData);
        //         $userId = $this->userModel->insertID();

        //         // Send verification email
        //         // $this->sendVerificationEmail($data['email'], $data['verification_code']);

        //         $this->session->setFlashdata('success', 'Registration successful! You can now log in.');
        //         // Log new user registration
        //         // printf('New user registered: ' . $userData['email'].' :');
        //         // printf($userId);
        //         // exit();
        //         $this->activityLogModel->logActivity('New user registered: ' . $userData['email'], 'auth', $userId, $userId);
        //         return redirect()->to('/login');
        //     } else {
        //         // If validation fails, pass validation errors to the view
        //         $data['validation'] = $this->validator;
        //         $this->session->setFlashdata('error', \Config\Services::validation()->getErrors());
        //         // return redirect()->back()->withInput()->with('errors', \Config\Services::validation()->getErrors());
        //     }
        // }
        // Load the registration view
        return view('auth/register', $data);
    }

    private function sendVerificationEmail($email, $code)
    {
        $emailService = \Config\Services::email();
        $emailService->setTo($email);
        $emailService->setFrom('your-email@example.com', 'Your App Name');
        $emailService->setSubject('Account Verification');
        
        $verificationLink = base_url('register/verify/' . $code);
        $message = "Please click the following link to verify your account: " . $verificationLink;
        
        $emailService->setMessage($message);
        
        if ($emailService->send()) {
            return true;
        } else {
            // Log or handle email sending error
            return false;
        }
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
                'mobile' => 'required|min_length[10]',
                'email' => 'required|valid_email|is_unique[users.email]',
                'password' => [
                    'label'  => 'Password',
                    'rules'  => 'required|min_length[8]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*])[A-Za-z\d!@#$%^&*]{8,}$/]',
                    'errors' => [
                        'min_length'  => 'Your password must be at least 8 characters long.',
                        'regex_match' => 'Your password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.'
                    ]
                ],
                'confirm_password' => 'required|matches[password]'
            ]; 

            $messages = [ // Optional: Custom error messages
                'first_name' => [
                    'required' => 'First Name is required.'
                ],
                'password' => [
                    'required' => 'Mobile Number is required.',
                    'min_length' => 'Mobile Number must be 10 numbers long'
                ],
                'email' => [
                    'is_unique' => 'Sorry, that email is already taken.'
                ],
                'password' => [
                    'required' => 'Password is required.',
                    'min_length' => 'Password must be 6 character long'
                ]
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

                $ref = $this->generateUniqueNumericString(16);

                // Create the user
                $userData = [
                    'first_name' => $this->request->getVar('first_name'),
                    'last_name' => $this->request->getVar('last_name'),
                    'mobile' => $this->request->getVar('mobile'),
                    'email' => $this->request->getVar('email'),
                    'password' => $this->request->getVar('password'), // Password will be hashed by UserModel's beforeInsert/Update hook
                    'ref_code' => $ref,
                    'sponsor_id' => $this->request->getVar('sponsor'),
                    'role_id' => $defaultRole['id'], // Assign default 'User' role
                    'status' => 'active',
                    'whatsapp_allow' => '1', 
                    'rank_id' => $defaultRank->rank_id,
                    'last_ip' => $last_ip
                ];
                $this->userModel->save($userData);
                $userId = $this->userModel->insertID();

                $this->session->setFlashdata('success', 'Registration successful! You can now log in.');
                // Log new user registration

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

    private function generateUniqueNumericString($length = 16) 
    {
        $numbers = '0123456789';
        $numericString = '';

        // Generate a random string of digits
        for ($i = 0; $i < $length; $i++) {
            $numericString .= $numbers[random_int(0, strlen($numbers) - 1)];
        }

        // For added uniqueness (though not strictly necessary for random numbers),
        // you could prepend a timestamp or part of a unique ID if desired.
        // However, for a truly random 16-digit number, the above loop is sufficient.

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
}