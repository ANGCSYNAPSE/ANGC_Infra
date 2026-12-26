<?php namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CouponModel;
use App\Models\UserModel;
use App\Models\ActivityLogModel;
use App\Services\WithdrawalBalanceService;

/**
 * User-issued Credit Notes.
 *
 * A VERIFIED user whom an admin has granted the `can_create_creditnote`
 * permission can issue a SINGLE credit note (coupon) to one of their own team
 * members. The note's value is capped at the user's pure withdrawal balance
 * (less any notes they've already issued). Bulk creation is not available here.
 *
 * Every note issued through this flow is stamped with created_by_user_id = the
 * issuing user, so admins can review and verify user-issued notes later.
 */
class UserCreditNoteController extends BaseController
{
    protected $couponModel;
    protected $userModel;
    protected $activityLogModel;
    protected $balanceService;

    public function __construct()
    {
        $this->couponModel      = new CouponModel();
        $this->userModel        = new UserModel();
        $this->activityLogModel = new ActivityLogModel();
        $this->balanceService   = new WithdrawalBalanceService();
        helper(['form', 'url']);
    }

    /** Verified states that may hold this capability (mirror profile/viewuser). */
    private const VERIFIED_STATES = ['3', '4', '6', '7', '8', '9', '10', '11'];

    /**
     * Resolves and authorises the current user. Returns the user row on
     * success, or null after setting a redirect/flash when not allowed.
     */
    private function authorisedUser()
    {
        $userId = (int) session()->get('user_id');
        if ($userId <= 0) {
            return null;
        }

        $user = $this->userModel->find($userId);
        if (!$user) {
            return null;
        }

        if ((int) ($user['can_create_creditnote'] ?? 0) !== 1
            || !in_array((string) ($user['verified'] ?? '0'), self::VERIFIED_STATES, true)) {
            return null;
        }

        return $user;
    }

    /**
     * List of credit notes this user has issued (their audit trail).
     */
    public function index()
    {
        $user = $this->authorisedUser();
        if (!$user) {
            return redirect()->to('/dashboard')->with('error', 'You are not allowed to issue credit notes.');
        }

        $data = [
            'title'        => 'My Credit Notes',
            'coupons'      => $this->couponModel
                                    ->where('created_by_user_id', (int) $user['id'])
                                    ->orderBy('id', 'DESC')
                                    ->findAll(),
            'available'    => $this->balanceService->availableForCreditNote((int) $user['id']),
            'pureBalance'  => $this->balanceService->pureWithdrawalBalance((int) $user['id']),
            'issuedTotal'  => $this->balanceService->issuedCreditNoteTotal((int) $user['id']),
        ];

        return view('usercreditnotes/index', $data);
    }

    /**
     * Displays the create form.
     */
    public function create()
    {
        $user = $this->authorisedUser();
        if (!$user) {
            return redirect()->to('/dashboard')->with('error', 'You are not allowed to issue credit notes.');
        }
        if (!\App\Services\KycService::isVerified($user)) {
            return redirect()->to('/usercreditnotes')->with('error', \App\Services\KycService::GATE_MESSAGE);
        }

        $currentYear   = date('Y');
        $nextSequence  = $this->couponModel->getNextSequence($currentYear);
        $nextCode      = "DF-{$currentYear}-" . str_pad($nextSequence, 4, '0', STR_PAD_LEFT);

        $data = [
            'title'      => 'Create Credit Note',
            'next_code'  => $nextCode,
            'available'  => $this->balanceService->availableForCreditNote((int) $user['id']),
            'default_expiry' => date('Y-m-d', strtotime('+1 year')),
        ];

        return view('usercreditnotes/form', $data);
    }

    /**
     * AJAX: search this user's own team members for the recipient picker.
     */
    public function searchTeam()
    {
        $response = service('response');
        if (!$this->request->isAJAX()) {
            return $response->setStatusCode(403)->setBody('Direct access forbidden.');
        }

        $user = $this->authorisedUser();
        if (!$user) {
            return $response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Not authorised.']);
        }

        $query = trim((string) $this->request->getGet('q'));
        if (strlen($query) < 2) {
            return $response->setJSON(['status' => 'error', 'message' => 'Enter at least 2 characters.', 'csrf' => csrf_hash()]);
        }

        // Team member ids (excluding the user themselves).
        $teamIds = array_values(array_diff(
            $this->userModel->getTeamMembers((int) $user['id']),
            [(int) $user['id']]
        ));

        if (empty($teamIds)) {
            return $response->setJSON(['status' => 'empty', 'message' => 'You have no team members yet.', 'csrf' => csrf_hash()]);
        }

        $db      = \Config\Database::connect();
        $results = $db->table('users')
            ->select('id, first_name, last_name, email, ref_code, active_credit_note')
            ->whereIn('id', $teamIds)
            ->groupStart()
                ->like('first_name', $query)
                ->orLike('last_name', $query)
                ->orLike('email', $query)
                ->orLike('ref_code', $query)
                ->orLike("CONCAT(first_name, ' ', last_name)", $query)
            ->groupEnd()
            ->limit(10)
            ->get()
            ->getResultArray();

        if (empty($results)) {
            return $response->setJSON(['status' => 'empty', 'message' => 'No matching team members.', 'csrf' => csrf_hash()]);
        }

        $cnLabels = [
            0 => ['label' => 'Active CN Exists', 'eligible' => false],
            1 => ['label' => 'CN Used – Unpaid', 'eligible' => false],
            2 => ['label' => 'Not Issued',        'eligible' => true],
            3 => ['label' => 'Paid – Reissue OK', 'eligible' => true],
        ];

        $members = [];
        foreach ($results as $m) {
            $cnStatus = (int) ($m['active_credit_note'] ?? 2);
            $cnInfo   = $cnLabels[$cnStatus] ?? $cnLabels[2];
            // Only show members who can actually receive a note — members who
            // already have an active/unpaid credit note are omitted entirely so
            // they can't be selected.
            if (empty($cnInfo['eligible'])) {
                continue;
            }
            $members[] = [
                'id'          => (int) $m['id'],
                'name'        => trim($m['first_name'] . ' ' . $m['last_name']),
                'email'       => $m['email'],
                'ref_code'    => $m['ref_code'],
                'cn_label'    => $cnInfo['label'],
                'cn_eligible' => true,
            ];
        }

        if (empty($members)) {
            return $response->setJSON(['status' => 'empty', 'message' => 'No eligible team members found (matching members already have an active credit note).', 'csrf' => csrf_hash()]);
        }

        return $response->setJSON(['status' => 'success', 'members' => $members, 'csrf' => csrf_hash()]);
    }

    /**
     * Stores a new single credit note issued by this user.
     */
    public function store()
    {
        $user = $this->authorisedUser();
        if (!$user) {
            return redirect()->to('/dashboard')->with('error', 'You are not allowed to issue credit notes.');
        }
        // KYC gate: issuing a credit note hands income to a team member, so it's
        // blocked until identity KYC is verified (same lock as withdrawals).
        if (!\App\Services\KycService::isVerified($user)) {
            return redirect()->to('/usercreditnotes')->with('error', \App\Services\KycService::GATE_MESSAGE);
        }

        $recipientId = (int) $this->request->getPost('recipient_id');
        $value       = (float) $this->request->getPost('value');
        $expiry      = trim((string) $this->request->getPost('expiry'));

        // ── Recipient must be a real member of THIS user's team ──
        $teamIds = array_diff($this->userModel->getTeamMembers((int) $user['id']), [(int) $user['id']]);
        if ($recipientId <= 0 || !in_array($recipientId, $teamIds, true)) {
            return redirect()->back()->withInput()->with('error', 'Please select a valid member from your team.');
        }

        $recipient = $this->userModel->find($recipientId);
        if (!$recipient) {
            return redirect()->back()->withInput()->with('error', 'Selected team member could not be found.');
        }

        // ── Recipient eligibility (one active credit note at a time) ──
        $cnStatus = (int) ($recipient['active_credit_note'] ?? 2);
        if ($cnStatus < 2) {
            $reason = $cnStatus === 0
                ? 'this member already has an active credit note'
                : 'this member has a used credit note pending payment';
            return redirect()->back()->withInput()->with('error', "Cannot issue a credit note: {$reason}.");
        }

        // ── Value within the available withdrawal balance ──
        if ($value <= 0) {
            return redirect()->back()->withInput()->with('error', 'Enter a credit note amount greater than zero.');
        }
        $available = $this->balanceService->availableForCreditNote((int) $user['id']);
        if ($value > $available) {
            return redirect()->back()->withInput()->with(
                'error',
                'Amount exceeds your available withdrawal balance of ₹' . number_format($available, 2) . '.'
            );
        }

        // ── Expiry: required, valid, not in the past ──
        if ($expiry === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $expiry)) {
            return redirect()->back()->withInput()->with('error', 'Please choose a valid expiry date.');
        }
        if ($expiry < date('Y-m-d')) {
            return redirect()->back()->withInput()->with('error', 'The expiry date cannot be in the past.');
        }

        // ── Generate the next sequential code ──
        $currentYear  = date('Y');
        $nextSequence = $this->couponModel->getNextSequence($currentYear);
        $newCode      = "DF-{$currentYear}-" . str_pad($nextSequence, 4, '0', STR_PAD_LEFT);

        $insertData = [
            'code'               => $newCode,
            'user_id'            => $recipientId,
            'ref_code'           => $recipient['ref_code'] ?? '',
            'description'        => trim($recipient['first_name'] . ' ' . $recipient['last_name']),
            'type'               => 'fixed',
            'value'              => $value,
            'min_purchase'       => 0,
            'usage_limit'        => 1,         // single note — never bulk
            'times_used'         => 0,
            'expires_at'         => $expiry . ' 23:59:59',
            'is_active'          => 1,
            'is_bulk'            => 0,         // user notes are never bulk
            'created_by_user_id' => (int) $user['id'],
        ];

        try {
            if (!$this->couponModel->insert($insertData)) {
                return redirect()->back()->withInput()->with('error', 'Could not save the credit note. Please try again.');
            }
        } catch (\Throwable $e) {
            log_message('error', 'User credit note insert failed: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Could not save the credit note. Please try again.');
        }

        // Mark the recipient as having an active credit note (mirrors admin flow).
        $this->userModel->update($recipientId, ['active_credit_note' => 0]);

        $this->activityLogModel->logActivity(
            'User #' . (int) $user['id'] . ' issued credit note ' . $newCode
                . ' (₹' . number_format($value, 2) . ') to team member #' . $recipientId,
            'creditnote',
            (int) $user['id']
        );

        return redirect()->to('/usercreditnotes')->with(
            'success',
            "Credit Note {$newCode} for ₹" . number_format($value, 2) . ' issued successfully.'
        );
    }
}
