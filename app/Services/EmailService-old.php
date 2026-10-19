<?php namespace App\Services;

use CodeIgniter\Email\Email;
use App\Models\ActivityLogModel;

class EmailService
{
    protected $activityLogModel;

    public function __construct()
    {
        $this->activityLogModel = new ActivityLogModel();
    }

    public function sendVerificationEmail(string $recipientEmail, string $verificationCode, string $userName): bool
    {
        // $email = service('email');
        $email = \Config\Services::email();
        
        // !!! CRITICAL: UPDATE THIS WITH YOUR VERIFIED SENDER EMAIL !!!
        // $fromEmail = 'contact@dpr.imolecule.in'; 
        // $fromName = 'GSIPL APP'; 
        
        $verificationLink = base_url('verify/email/' . $verificationCode);
        
        $email->setFrom(config('Email')->fromEmail, 'GSIPL App');
        $email->setTo($recipientEmail);
        $email->setSubject('Verify Your Email Address');

        // Load the email view
        $message = view('emails/verification_email', [
            'name' => $userName,
            'verificationLink' => $verificationLink
        ]);
        
        $email->setMessage($message);
        
        return $email->send();
    }

    public function sendUserPendingPaymentReminderEmail(string $recipientEmail, string $userName): bool
    {
        $email = \Config\Services::email();
        
        $loginlink = base_url('login');
        
        $email->setFrom(config('Email')->fromEmail, 'GSIPL App');
        $email->setTo($recipientEmail);
        $email->setSubject('Kindly Proceed With Payment To Activate Account');

        // Load the email view
        $message = view('emails/userfirstpayment', [
            'name' => $userName,
            'loginlink' => $loginlink
        ]);
        
        $email->setMessage($message);
        
        // BUG FIX 3: Return TRUE or FALSE to satisfy the `: bool` return type
        if ($email->send()) {
            // Success: Log it and return true
            $this->activityLogModel->logErrorActivity('Pending Payment Reminder Email Sent!', $email->printDebugger(['headers']), 0,0);
            return true;
        } else {
            // Error: Log it and return false
            $this->activityLogModel->logErrorActivity('Pending Payment Reminder Email Sent Failed!', $email->printDebugger(['headers']), 0,0);
            return false;
        }
    }

    public function sendUserProfileReminderEmail(string $recipientEmail, string $userName): bool
    {
        $email = \Config\Services::email();
        
        $loginlink = base_url('login');
        
        $email->setFrom(config('Email')->fromEmail, 'GSIPL App');
        $email->setTo($recipientEmail);
        $email->setSubject('Kindly Complete Your Prfile To Activate Account');

        // Load the email view
        $message = view('emails/userprofilereminder', [
            'name' => $userName,
            'loginlink' => $loginlink
        ]);
        
        $email->setMessage($message);
        
        // BUG FIX 3: Return TRUE or FALSE to satisfy the `: bool` return type
        if ($email->send()) {
            // Success: Log it and return true
            $this->activityLogModel->logErrorActivity('Complete Profile Reminder Email Sent!', $email->printDebugger(['headers']), 0,0);
            return true;
        } else {
            // Error: Log it and return false
            $this->activityLogModel->logErrorActivity('Complete Profile Reminder Email Sent Failed!', $email->printDebugger(['headers']), 0,0);
            return false;
        }
    }

    public function sendUserCreditNoteEmail(string $recipientEmail, string $userName, string $creditnote): bool
    {
        $email = \Config\Services::email();
        
        $email->setFrom(config('Email')->fromEmail, 'GSIPL App');
        $email->setTo($recipientEmail);
        $email->setSubject('Use Credit Note For Nivara Grand Payment');

        // Load the email view
        $message = view('emails/sendcreditnote', [
            'name' => $userName,
            'creditnote' => $creditnote
        ]);
        
        $email->setMessage($message);
        
        // BUG FIX 3: Return TRUE or FALSE to satisfy the `: bool` return type
        if ($email->send()) {
            // Success: Log it and return true
            $this->activityLogModel->logErrorActivity('Credit Note Via Email Sent Successfully to '. $userName, $email->printDebugger(['headers']), 0,0);
            return true;
        } else {
            // Error: Log it and return false
            $this->activityLogModel->logErrorActivity('Credit Note Via Email Sent Failed to '. $userName, $email->printDebugger(['headers']), 0,0);
            return false;
        }
    }

    public function sendPaymentAckEmail(string $recipientEmail, string $transid, string $bamt, string $pamt, string $pmethod, string $userName): bool
    {
        $email = \Config\Services::email();

        $email->setFrom(config('Email')->fromEmail, 'GSIPL App');
        $email->setTo($recipientEmail);
        $email->setSubject('Your payment is under varification');

        // ── Pull active bank + company details ────────────────────────────
        // For future payments the user can either pay via the same gateway
        // or via a direct bank transfer. Bank transfers cost neither the
        // user nor the company anything in gateway fees, so we surface the
        // active company bank account in this acknowledgement email so the
        // user can save it in their banking app right away. We fetch the
        // data server-side from the canonical models (not from the caller)
        // so it stays consistent regardless of which payment path emitted
        // the email.
        //
        // Fail-soft: if any of these queries blows up (DB connection issue,
        // missing tables, etc.) we log and continue without the bank block.
        // The acknowledgement email itself is more important than the
        // value-add bank section.
        $bank    = null;
        $company = null;
        try {
            $bankModel    = new \App\Models\CompanyBankModel();
            $companyModel = new \App\Models\CompanySettingModel();

            $bank    = $bankModel->where('is_active', 1)->orderBy('id', 'ASC')->first();
            $company = $companyModel->find(1);
        } catch (\Throwable $e) {
            $this->activityLogModel->logErrorActivity(
                'Payment ACK email: failed to load bank/company details',
                $e->getMessage(), 0, 0
            );
            // $bank / $company stay null; template handles that gracefully.
        }

        // Load the email view
        $message = view('emails/paymentunderverification', [
            'name'      => $userName,
            'transid'   => $transid,
            'bamt'      => $bamt,
            'pamt'      => $pamt,
            'pmethod'   => $pmethod,
            // Extra context for the new "save these bank details for future
            // payments" section. Template should render this block ONLY
            // when $bank is not empty.
            'bank'      => $bank,
            'company'   => $company,
        ]);
        
        $email->setMessage($message);
        
        // BUG FIX 3: Return TRUE or FALSE to satisfy the `: bool` return type
        if ($email->send()) {
            // Success: Log it and return true
            $this->activityLogModel->logErrorActivity('Payment Acknowledgement Email Sent Successfully to '. $userName, $email->printDebugger(['headers']), 0,0);
            return true;
        } else {
            // Error: Log it and return false
            $this->activityLogModel->logErrorActivity('Payment Acknowledgement Email Sent Failed to '. $userName, $email->printDebugger(['headers']), 0,0);
            return false;
        }
    }

    public function sendVerificationOTPEmail(string $recipientEmail, string $otpCode)
    {
        $email = \Config\Services::email();

        $email->setFrom(config('Email')->fromEmail, 'GSIPL App');
        $email->setTo($recipientEmail);
        $email->setSubject('Account Verification OTP');
        
        $message = "<h2>Email Verification Code</h2>"
                 . "<p>Thank a you for registering. Please use the following One-Time Password (OTP) to verify your account:</p>"
                 . "<h3 style='color: #007bff;'>{$otpCode}</h3>"
                 . "<p>This code is valid for 5 minutes.</p>"
                 . "<p>If you did not request this, you can ignore this email.</p>";
                 
        $email->setMessage($message);

        if (!$email->send()) {
            // log_message('error', 'Email failed to send: ' . $email->printDebugger(['headers']));
            // $this->activityLogModel->logActivity('Email sending failed!', 0,0);
            $this->activityLogModel->logErrorActivity('User Registration Email sending failed!', $email->printDebugger(['headers']), 0,0);
            // Optionally set a session flashdata or handle error
        }
    }

    public function paymentAck(string $recipientEmail, string $projectName, string $userName, string $amount)
    {
        $email = \Config\Services::email();

        $email->setFrom(config('Email')->fromEmail, 'GSIPL App');
        $email->setTo($recipientEmail);
        $email->setSubject('Payment Acknowledgement');

        // Fetch active bank + company details so the payment-ack template's
        // optional "save these for future payments" block can render. Same
        // failure mode as sendPaymentAckEmail: never let bank-fetch error
        // block the actual ack email.
        $bank = null; $company = null;
        try {
            $bankModel    = new \App\Models\CompanyBankModel();
            $companyModel = new \App\Models\CompanySettingModel();
            $bank    = $bankModel->where('is_active', 1)->orderBy('id', 'ASC')->first();
            $company = $companyModel->find(1);
        } catch (\Throwable $e) {
            $this->activityLogModel->logErrorActivity(
                'paymentAck: failed to load bank/company details',
                $e->getMessage(), 0, 0
            );
        }

        // Load the email view
        $message = view('emails/payment_ack', [
            'name'        => $userName,
            'projectName' => $projectName,
            'amount'      => $amount,
            'bank'        => $bank,
            'company'     => $company,
        ]);
                 
        $email->setMessage($message);

        // if (!$email->send()) {

        //     $this->activityLogModel->logErrorActivity('Payment-ACK : Email sending failed!', $email->printDebugger(['headers']), 0,0);
        //     // Optionally set a session flashdata or handle error
        // }
        return $email->send();
    }

    public function paymentVerified(string $recipientEmail, string $projectName, string $userName, string $amount)
    {
        $email = \Config\Services::email();

        $email->setFrom(config('Email')->fromEmail, 'GSIPL App');
        $email->setTo($recipientEmail);
        $email->setSubject('Payment Acknowledgement');

        // Fetch active bank + company for the verified-payment email so
        // returning users have the bank details for next-time top-ups
        // even after their initial payment was confirmed.
        $bank = null; $company = null;
        try {
            $bankModel    = new \App\Models\CompanyBankModel();
            $companyModel = new \App\Models\CompanySettingModel();
            $bank    = $bankModel->where('is_active', 1)->orderBy('id', 'ASC')->first();
            $company = $companyModel->find(1);
        } catch (\Throwable $e) {
            $this->activityLogModel->logErrorActivity(
                'paymentVerified: failed to load bank/company details',
                $e->getMessage(), 0, 0
            );
        }

        // Load the email view
        $message = view('emails/payment_verified', [
            'name'        => $userName,
            'projectName' => $projectName,
            'amount'      => $amount,
            'bank'        => $bank,
            'company'     => $company,
        ]);
                 
        $email->setMessage($message);

        // if (!$email->send()) {

        //     $this->activityLogModel->logErrorActivity('Payment-Verified : Email sending failed!', $email->printDebugger(['headers']), 0,0);
        //     // Optionally set a session flashdata or handle error
        // }
        return $email->send();
    }
}