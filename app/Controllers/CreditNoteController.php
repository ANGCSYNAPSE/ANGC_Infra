<?php namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CreditNoteModel;
use App\Models\UserModel; // Assuming your UserModel handles broker roles

class CreditNoteController extends BaseController
{
    protected $creditNoteModel;
    protected $userModel;
    protected $session;

    public function __construct()
    {
        $this->creditNoteModel = new CreditNoteModel();
        $this->userModel = new UserModel();
        $this->session = \Config\Services::session();
    }

    /**
     * Display form to create a new Credit Note (Admin View).
     * Filter: Must be 'auth' and 'permission:credit_note:create'
     */
    public function new()
    {
        // Fetch all brokers (users with role_id = X, assuming X is your broker role ID)
        $brokers = $this->userModel->where('role_id', 2)->findAll(); // Adjust role_id as needed
        return view('admin/credit_notes/create', ['brokers' => $brokers]);
    }

    /**
     * Process the creation of a Credit Note (Admin action).
     */
    public function create()
    {
        // 1. Validation (Admin check done via Route Filter)
        $rules = [
            'broker_id' => 'required|is_natural_no_zero|is_broker_role', // Custom validation rule for role
            'amount' => 'required|numeric|greater_than[0]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // 2. Data Preparation
        $brokerId = $this->request->getPost('broker_id');
        $amount = $this->request->getPost('amount');
        $adminId = $this->session->get('user_id'); // Assuming admin ID is in session

        $data = [
            'note_number' => 'CN-' . time() . '-' . rand(100, 999),
            'broker_id' => $brokerId,
            'admin_id' => $adminId,
            'amount' => $amount,
            'issue_date' => date('Y-m-d H:i:s'),
            'validity_days' => 30, 
            'status' => 'unadjusted'
        ];

        // 3. Save
        if ($this->creditNoteModel->save($data)) {
            return redirect()->to('/admin/credit-notes')->with('success', 'Credit Note issued successfully.');
        } else {
            return redirect()->back()->with('error', 'Failed to issue Credit Note.');
        }
    }
    
    // --- SCHEDULER/CRON METHOD (Run daily) ---
    /**
     * Cron Job function to check expired notes and apply blocks/penalties.
     * This method should be called daily via a cron job setup on your server.
     */
    public function processExpiredNotes()
    {
        // Find notes that are expired and still 'unadjusted' or 'partially_adjusted'
        $expiredNotes = $this->creditNoteModel
                            ->where('expiry_date <', date('Y-m-d H:i:s'))
                            ->whereIn('status', ['unadjusted', 'partially_adjusted'])
                            ->findAll();

        $penaltyAmount = 8100.00;
        $blockedBrokers = [];

        foreach ($expiredNotes as $note) {
            $unadjustedAmount = $note['amount'] - $note['adjusted_amount'];

            // Condition Check: If unadjusted amount > 0 AND the penalty is applicable
            if ($unadjustedAmount > 0) {
                // Update note status to 'expired'
                $this->creditNoteModel->update($note['id'], ['status' => 'expired']);

                // Block the user and record the penalty (8100/-)
                $this->userModel->update($note['broker_id'], [
                    'is_blocked_for_cn' => 1,
                    'status' => 'inactive', // Optional: Set status to inactive
                ]);
                
                $blockedBrokers[] = $note['broker_id'];

                // OPTIONAL: Log a pending payment for the 8100/- penalty
                // You would typically insert a record into a 'penalties' or 'dues' table here.
            }
        }

        log_message('info', 'Credit Note Expiration Check: ' . count($blockedBrokers) . ' brokers blocked.');
        // Return a response suitable for a cron job (e.g., plain text or JSON)
        return $this->response->setJSON(['status' => 'success', 'blocked_count' => count($blockedBrokers)]);
    }
}