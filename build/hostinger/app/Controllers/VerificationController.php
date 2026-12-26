<?php namespace App\Controllers;

use App\Models\UserModel;
use App\Services\EmailService;
use CodeIgniter\Controller;

class VerificationController extends Controller
{
    /**
     * Handles the link clicked in the email.
     */
    public function verifyEmail(string $code)
    {
        // Verification codes are hexadecimal. Normalising the route segment
        // protects against whitespace/case changes introduced by mail clients.
        $code = strtolower(trim(rawurldecode($code)));
        if (! preg_match('/^[a-f0-9]{32}$/', $code)) {
            return redirect()->to('/login')->with('error', 'This verification link is not valid. Please request a new one.');
        }

        $model = new UserModel();
        $user = $model->getUserByVerificationCode($code);

        if (!$user) {
            return redirect()->to('/login')->with('error', 'Invalid or expired verification link.');
        }

        // Verification success
        $model->markEmailAsConfirmed($user['id']);

        return redirect()->to('/login')->with('success', 'Email successfully verified! You can now log in.');
    }

    /**
     * Handles the request to resend the verification link from the login/required screen.
     */
    public function resendLink()
    {
        $email = strtolower(trim((string) $this->request->getPost('email')));
        if ($email === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
             return redirect()->back()->with('error', 'Please provide a valid email address.');
        }

        // The button cooldown is only a visual convenience. Enforce it on the
        // server as well so the endpoint cannot be used to repeatedly mail an
        // address by bypassing the browser.
        $lastRequest = (int) session()->get('verification_resend_last_at');
        if ($lastRequest > 0 && (time() - $lastRequest) < 60) {
            return redirect()->back()->with('error', 'Please wait one minute before requesting another verification link.');
        }
        session()->setFlashdata('pending_email', $email);
        if (! \App\Services\LoginThrottle::mayEmail('verify', $email, $this->request->getIPAddress())) {
            return redirect()->back()->with('error', \App\Services\LoginThrottle::MAIL_MESSAGE);
        }

        $model = new UserModel();
        $user = $model->getUserByEmail($email);
        $emailService = new EmailService();

        if (!$user) {
            return redirect()->back()->with('error', 'No account found with that email.');
        }

        if ($user['email_conf'] == 1) {
            return redirect()->to('/login')->with('info', 'Your email is already verified. Please try logging in.');
        }

        // Generate a new code and update the database only for a valid,
        // unverified account. A verified account is never allowed through to
        // the mailer.
        $verificationCode = $model->setVerificationCode($user['id']);
        
        // Resend the email
        $success = $emailService->sendVerificationEmail(
            $user['email'], 
            $verificationCode, 
            $user['first_name'] ?? 'User'
        );

        if ($success) {
            session()->set('verification_resend_last_at', time());
        }

        $message = $success
            ? 'A new verification link has been sent to ' . esc($email) . '.'
            : 'Could not send the verification email. Please try again later.';
            
        return redirect()->back()->with($success ? 'success' : 'error', $message);
    }
    
    /**
     * Displays the "verification required" page.
     */
    public function verificationRequired()
    {
        // Get the email that was stored as flashdata during failed login
        $email = session()->getFlashdata('pending_email');
        session()->keepFlashdata('pending_email');

        if (empty($email)) {
            return redirect()->to('/login');
        }

        return view('auth/verification_required', ['email' => $email]);
    }
}
