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
        
        $verificationLink = base_url('verify/email/' . rawurlencode($verificationCode));

        // The verification email uses a text brand header, so no logo image is attached.
        $logoUrl = '';
        
        $mailConfig = config('Email');
        $email->setFrom($mailConfig->fromEmail, $mailConfig->fromName);
        $email->setTo($recipientEmail);
        $email->setSubject('Verify Your Email Address');

        // Load the email view
        $message = view('emails/verification_email', [
            'name' => $userName,
            'verificationLink' => $verificationLink,
            'logoUrl' => $logoUrl,
        ]);
        
        $email->setMessage($message);

        // Log the outcome so a broken mailer (e.g. missing SMTP credentials in
        // .env / Settings) surfaces in activity_logs instead of failing silently
        // during registration. Mirrors the other EmailService methods.
        // userId is NULL (not 0): this runs pre-login during registration and
        // activity_logs.user_id has an FK to users(id) that 0 would violate.
        $email->setMailType('html');
        return $this->sendReminder($email, 'Verification for ' . $userName . ' <' . $recipientEmail . '>');
    }

    /**
     * Emails an admin-generated password to a member.
     *
     * The ONLY place the plaintext legitimately appears. It is written into the
     * message body and nowhere else — in particular the activity-log entry
     * below records that a mail was sent, never what it contained, and
     * printDebugger() is called with ['headers'] so the body is excluded.
     */
    public function sendNewPasswordEmail(string $recipientEmail, string $userName, string $password): bool
    {
        $email = \Config\Services::email();

        $email->setFrom(config('Email')->fromEmail, 'Nivara Grand');
        $email->setTo($recipientEmail);
        $email->setSubject('Your new Nivara Grand password');
        $email->setMailType('html');

        $email->setMessage(view('emails/password_reset', [
            'name'     => $userName,
            'password' => $password,
            'loginUrl' => base_url('login'),
        ]));

        if ($email->send(false)) {
            $this->activityLogModel->logErrorActivity(
                'New password emailed to ' . $userName . ' <' . $recipientEmail . '>',
                $this->debugAndClear($email), 'auth', null, null
            );
            return true;
        }

        $this->activityLogModel->logErrorActivity(
            'New password email FAILED to ' . $userName . ' <' . $recipientEmail . '>',
            $this->debugAndClear($email), 'auth', null, null
        );
        return false;
    }

    public function sendUserPendingPaymentReminderEmail(string $recipientEmail, string $userName, string $projectName = ''): bool
    {
        $email = \Config\Services::email();
        
        $loginlink = base_url('login');
        
        $email->setFrom(config('Email')->fromEmail, 'Nivara Grand');
        $email->setTo($recipientEmail);
        // Name the project when we know it — a member may owe payments on more
        // than one. Blank falls back to the original wording rather than
        // printing an empty project name.
        $email->setSubject('Kindly Proceed With Payment To Activate Account'
            . ($projectName !== '' ? ' — ' . $projectName : ''));

        // Load the email view
        $message = view('emails/userfirstpayment', [
            'name' => $userName,
            'loginlink' => $loginlink,
            'projectName' => $projectName,
        ]);
        
        $email->setMailType('html');
        $email->setMessage($message);
        return $this->sendReminder($email, 'Pending Payment Reminder');
    }

    public function sendUserProfileReminderEmail(string $recipientEmail, string $userName): bool
    {
        $email = \Config\Services::email();
        
        $loginlink = base_url('login');
        
        $email->setFrom(config('Email')->fromEmail, 'Nivara Grand');
        $email->setTo($recipientEmail);
        $email->setSubject('Kindly Complete Your Profile To Activate Account');

        // Load the email view
        $message = view('emails/userprofilereminder', [
            'name' => $userName,
            'loginlink' => $loginlink
        ]);
        
        $email->setMailType('html');
        $email->setMessage($message);
        return $this->sendReminder($email, 'Complete Profile Reminder');
    }

    private function sendReminder(Email $email, string $label): bool
    {
        $sent = false;
        try {
            $sent = $email->send(false);
        } catch (\Throwable $e) {
            log_message('error', $label . ' transport failed: ' . $e->getMessage());
        }
        // Logging must never turn an accepted email into a failed request.
        try {
            $this->activityLogModel->logErrorActivity(
                $label . ($sent ? ' Email Sent' : ' Email FAILED'),
                $this->debugAndClear($email), 'email', null, null
            );
        } catch (\Throwable $e) {
            $email->clear(true);
            log_message('error', $label . ' logging failed: ' . $e->getMessage());
        }
        return $sent;
    }

    public function sendUserCreditNoteEmail(string $recipientEmail, string $userName, string $creditnote): bool
    {
        $email = \Config\Services::email();
        
        $email->setFrom(config('Email')->fromEmail, 'Nivara Grand');
        $email->setTo($recipientEmail);
        $email->setSubject('Use Credit Note For Nivara Grand Payment');

        // Load the email view
        $message = view('emails/sendcreditnote', [
            'name' => $userName,
            'creditnote' => $creditnote
        ]);
        
        $email->setMessage($message);
        
        // BUG FIX 3: Return TRUE or FALSE to satisfy the `: bool` return type
        if ($email->send(false)) {
            // Success: Log it and return true
            $this->activityLogModel->logErrorActivity('Credit Note Via Email Sent Successfully to '. $userName, $this->debugAndClear($email), 0,0);
            return true;
        } else {
            // Error: Log it and return false
            $this->activityLogModel->logErrorActivity('Credit Note Via Email Sent Failed to '. $userName, $this->debugAndClear($email), 0,0);
            return false;
        }
    }

    public function sendPaymentAckEmail(string $recipientEmail, string $transid, string $bamt, string $pamt, string $pmethod, string $userName, string $projectName = ''): bool
    {
        $email = \Config\Services::email();

        $email->setFrom(config('Email')->fromEmail, 'Nivara Grand');
        $email->setTo($recipientEmail);
        // Which project the payment was for. Optional so existing callers keep
        // working; blank keeps the original subject.
        $email->setSubject('Your payment is under varification'
            . ($projectName !== '' ? ' — ' . $projectName : ''));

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
            'projectName' => $projectName,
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
        if ($email->send(false)) {
            // Success: Log it and return true
            $this->activityLogModel->logErrorActivity('Payment Acknowledgement Email Sent Successfully to '. $userName, $this->debugAndClear($email), 0,0);
            return true;
        } else {
            // Error: Log it and return false
            $this->activityLogModel->logErrorActivity('Payment Acknowledgement Email Sent Failed to '. $userName, $this->debugAndClear($email), 0,0);
            return false;
        }
    }

    public function sendVerificationOTPEmail(string $recipientEmail, string $otpCode)
    {
        $email = \Config\Services::email();

        $email->setFrom(config('Email')->fromEmail, 'Nivara Grand');
        $email->setTo($recipientEmail);
        $email->setSubject('Account Verification OTP');
        
        $message = "<h2>Email Verification Code</h2>"
                 . "<p>Thank a you for registering. Please use the following One-Time Password (OTP) to verify your account:</p>"
                 . "<h3 style='color: #007bff;'>{$otpCode}</h3>"
                 . "<p>This code is valid for 5 minutes.</p>"
                 . "<p>If you did not request this, you can ignore this email.</p>";
                 
        $email->setMessage($message);

        if (!$email->send()) {
            // log_message('error', 'Email failed to send: ' . $this->debugAndClear($email));
            // $this->activityLogModel->logActivity('Email sending failed!', 0,0);
            $this->activityLogModel->logErrorActivity('User Registration Email sending failed!', $this->debugAndClear($email), 0,0);
            // Optionally set a session flashdata or handle error
        }
    }

    public function paymentAck(string $recipientEmail, string $projectName, string $userName, string $amount)
    {
        $email = \Config\Services::email();

        $email->setFrom(config('Email')->fromEmail, 'Nivara Grand');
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

        //     $this->activityLogModel->logErrorActivity('Payment-ACK : Email sending failed!', $this->debugAndClear($email), 0,0);
        //     // Optionally set a session flashdata or handle error
        // }
        return $email->send();
    }

    /**
     * @param array|null $receipt [pdf bytes, filename] — the company payment
     *                            receipt (PaymentReceiptService), attached when given
     */
    public function paymentVerified(string $recipientEmail, string $projectName, string $userName, string $amount, ?array $receipt = null)
    {
        $email = \Config\Services::email();

        $email->setFrom(config('Email')->fromEmail, 'Nivara Grand');
        $email->setTo($recipientEmail);
        $email->setSubject('Your Payment is Verified & Approved');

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
            'hasReceipt'  => $receipt !== null,
        ]);
                 
        $email->setMessage($message);
        if ($receipt !== null) {
            [$bytes, $filename] = $receipt;
            $email->attach($bytes, 'attachment', $filename, 'application/pdf');
        }

        // if (!$email->send()) {

        //     $this->activityLogModel->logErrorActivity('Payment-Verified : Email sending failed!', $this->debugAndClear($email), 0,0);
        //     // Optionally set a session flashdata or handle error
        // }
        return $email->send();
    }

    /**
     * Send a generic notification email triggered by the in-app notifications
     * module. Renders the `emails/notification_email` template with the same
     * title + body + severity that appears in-app, plus a CTA button if a
     * link was supplied.
     *
     * @param string $recipientEmail  Recipient's email address
     * @param string $userName        Display name for greeting
     * @param string $title           Notification title (becomes subject prefix)
     * @param string $body            Notification body (plain text or basic HTML)
     * @param string $severity        info | success | warning | danger
     * @param string $link            Optional URL — renders a CTA button
     * @param string $projectName     Project the notice concerns; '' when the
     *                                notice is company-wide (KYC, withdrawals,
     *                                rank, broadcasts), where naming a project
     *                                would be wrong rather than merely absent
     * @return bool                   True if mailer reported success
     */
    public function sendNotificationEmail(
        string $recipientEmail,
        string $userName,
        string $title,
        string $body,
        string $severity = 'info',
        string $link = '',
        string $projectName = ''
    ): bool {
        $email = \Config\Services::email();

        // Subject prefix maps severity → marker so users can triage at a
        // glance in their inbox. Keep these short and not too alarming —
        // an over-decorated subject smells like spam to filters.
        $sevPrefix = [
            'success' => '✓ ',
            'warning' => '⚠ ',
            'danger'  => '⚠ ',
            'info'    => '',
        ][$severity] ?? '';

        $email->setFrom(config('Email')->fromEmail, 'Nivara Grand');
        $email->setTo($recipientEmail);
        // The project rides in the subject so it is visible in the inbox list,
        // not only after opening. Mirrors the chip on the in-app notification.
        $email->setSubject($sevPrefix . $title
            . ($projectName !== '' ? ' — ' . $projectName : ''));

        $message = view('emails/notification_email', [
            'name'     => $userName,
            'title'    => $title,
            'body'     => $body,
            'severity' => $severity,
            'link'     => $link,
            'projectName' => $projectName,
        ]);
        $email->setMessage($message);

        if ($email->send(false)) {
            $this->activityLogModel->logErrorActivity(
                'Notification Email Sent to ' . $userName,
                $this->debugAndClear($email),
                0, 0
            );
            return true;
        }

        $this->activityLogModel->logErrorActivity(
            'Notification Email FAILED to ' . $userName,
            $this->debugAndClear($email),
            0, 0
        );
        return false;
    }

    /**
     * Read the SMTP transcript, then reset the mailer.
     *
     * ── WHY send(false) AND THIS ────────────────────────────────────────────
     * Email::send() defaults to $autoClear = true, and on SUCCESS it calls
     * clear() before returning — which empties debugMessage. Every "Email Sent"
     * row we logged therefore recorded an empty <pre></pre>, while the FAILED
     * rows (send() returns false, so clear() never runs) recorded everything.
     * Exactly backwards: the successful sends are the ones whose transcript you
     * need when a provider accepts a message and it is never delivered.
     *
     * What was being thrown away is the provider's own reply to DATA —
     * "250 Ok: queued as <id>" — the id to search for in SendGrid's Activity
     * Feed. Without it there is no way to connect a row in activity_logs to a
     * message at the provider.
     *
     * So sends now pass send(false) and clear here instead, once the transcript
     * has been read. Clearing is NOT optional: Services::email() is a shared
     * instance, so leftover recipients and headers would carry into the next
     * message sent in the same request.
     */
    private function debugAndClear(\CodeIgniter\Email\Email $email): string
    {
        $debug = $email->printDebugger(['headers']);
        $email->clear();

        return $debug;
    }

}
