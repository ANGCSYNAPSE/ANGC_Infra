<?php // app/Controllers/Api/WithdrawalController.php

namespace App\Controllers\Api;

use App\Models\UserModel;
use App\Models\IncomeModel;
use App\Models\WithdrawalModel;
use App\Models\UserBankModel;
use App\Models\ActivityLogModel;
use App\Models\NotificationModel;

/**
 * Mobile API — withdrawals + bank accounts.
 *
 * Replicates WithdrawalController::newWithdrawalRequest exactly: ₹500 minimum,
 * 2/month cap, commission-lien deduction, exact income-subset match, and the
 * onhold transition. Reuses IncomeModel / WithdrawalModel / UserBankModel.
 */
class WithdrawalController extends BaseApiController
{
    private const MIN_AMOUNT = \App\Services\WithdrawalService::MIN_AMOUNT;
    private const MAX_PER_MONTH = \App\Services\WithdrawalService::MAX_PER_MONTH;

    protected UserModel $users;
    protected IncomeModel $incomes;
    protected WithdrawalModel $withdrawals;
    protected UserBankModel $banks;
    protected ActivityLogModel $activity;
    protected NotificationModel $notifications;

    public function __construct()
    {
        $this->users       = new UserModel();
        $this->incomes     = new IncomeModel();
        $this->withdrawals = new WithdrawalModel();
        $this->banks       = new UserBankModel();
        $this->activity    = new ActivityLogModel();
        $this->notifications = new NotificationModel();
    }

    // ── GET api/v1/withdrawals/summary ───────────────────────────────────────
    public function summary()
    {
        $userId = (int) $this->currentUser()['id'];
        $user   = $this->users->find($userId);

        $available = $this->incomes->where('id_user', $userId)->where('status', 'available')
            ->orderBy('created_at', 'ASC')->findAll();
        $availableSum = array_sum(array_column($available, 'income_amount'));

        $lien = (float) ($user['commission_lien_balance'] ?? 0);
        $maxWithdrawable = max(0, round($availableSum - $lien, 2));

        $w = $this->withdrawals->getWithdrawalDetails($userId, (int) $user['verified']);
        $usedThisMonth = $this->countThisMonth($userId);

        $bankRows = $this->banks->getUserBankAccounts($userId);

        return $this->ok([
            'available_income'   => round((float) $availableSum, 2),
            'commission_lien'    => round($lien, 2),
            'max_withdrawable'   => $maxWithdrawable,
            'min_withdrawal'     => self::MIN_AMOUNT,
            'completed_total'    => round((float) $w['releasedtotal'], 2),
            'pending_total'      => round((float) $w['pendingTotal'], 2),
            'processing_total'   => round((float) $w['processingtotal'], 2),
            'used_this_month'    => $usedThisMonth,
            'limit_per_month'    => self::MAX_PER_MONTH,
            'can_request'        => $usedThisMonth < self::MAX_PER_MONTH && $maxWithdrawable >= self::MIN_AMOUNT && !empty($bankRows),
            'has_bank'           => !empty($bankRows),
            'banks'              => $this->formatBanks($bankRows),
        ], 'OK');
    }

    // ── GET api/v1/withdrawals ───────────────────────────────────────────────
    public function index()
    {
        $userId = (int) $this->currentUser()['id'];
        $rows = $this->withdrawals->where('user_id', $userId)
            ->orderBy('requested_at', 'DESC')->orderBy('id', 'DESC')->findAll();

        $out = [];
        foreach ($rows as $r) {
            $out[] = [
                'id'               => (int) $r['id'],
                'amount_requested' => (float) ($r['amount_requested'] ?? 0),
                'amount_released'  => (float) ($r['amount_released'] ?? 0),
                'status'           => $r['status'] ?? null,
                'payment_method'   => $r['payment_method'] ?? null,
                'transaction_id'   => $r['transaction_id'] ?? null,
                'bankname'         => $r['bankname'] ?? null,
                'comments'         => $r['comments'] ?? null,
                'requested_at'     => $r['requested_at'] ?? null,
                'serviced_at'      => $r['serviced_at'] ?? null,
            ];
        }
        return $this->ok(['withdrawals' => $out], 'OK');
    }

    // ── POST api/v1/withdrawals/request ──────────────────────────────────────
    // body: amount, bank_id? (0 = default verified account), reason?
    public function request()
    {
        $userId = (int) $this->currentUser()['id'];
        $res    = (new \App\Services\WithdrawalService())->request(
            $userId,
            (float) $this->input('amount'),
            (int) $this->input('bank_id'),
            trim((string) ($this->input('reason') ?? ''))
        );
        if (!$res['ok']) {
            $status = ['kyc_required' => 403, 'bank_unverified' => 403, 'team_member' => 403,
                'monthly_limit' => 429, 'request_failed' => 500][$res['code']] ?? 422;

            return $this->fail($res['message'], $status, null, $res['code']);
        }
        $this->announceRequest($userId, $res['id'], $res['amount']);

        return $this->ok([
            'withdrawal_id'    => $res['id'],
            'amount_requested' => $res['amount'],
            'status'           => 'pending',
        ], $res['message'], 201);
    }

    /** Tells the member and the withdrawal staff, as the website does. */
    private function announceRequest(int $userId, int $newId, float $amount): void
    {
        $user = $this->users->find($userId);
        $this->notifications->notifyOnce($userId, [
            'title'    => 'Withdrawal request submitted',
            'body'     => 'Your withdrawal request of ₹' . number_format($amount, 2) . ' has been submitted and is pending review.',
            'kind'     => 'withdrawal',
            'severity' => 'info',
            'link'     => site_url('withdrawals'),
        ], 'withdrawal:' . $newId . ':submitted');

        $staff = $this->users->select('id')->whereIn('role_id', [1, 8])->where('status', 'active')->findAll();
        $this->notifications->fanOutToUsers(
            array_map(static fn($row) => (int) $row['id'], $staff),
            [
                'title'    => 'New withdrawal request',
                'body'     => trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''))
                    . ' requested a withdrawal of ₹' . number_format($amount, 2) . '. Please review it.',
                'kind'     => 'withdrawal',
                'severity' => 'warning',
                'link'     => site_url('withdrawals/pending'),
            ],
            static fn(int $staffId) => 'withdrawal:' . $newId . ':submitted:staff:' . $staffId
        );
        $this->activity->logActivity('API withdrawal requested: ₹' . $amount, 'api-withdrawal', $newId, $userId);
    }

    // ── GET api/v1/withdrawals/banks ─────────────────────────────────────────
    public function banks()
    {
        $userId = (int) $this->currentUser()['id'];
        return $this->ok(['banks' => $this->formatBanks($this->banks->getUserBankAccounts($userId))], 'OK');
    }

    // ── POST api/v1/withdrawals/banks ────────────────────────────────────────
    // body: bankname, bankbranch, bankifsc, accountnumber
    public function addBank()
    {
        $userId = (int) $this->currentUser()['id'];
        $user   = $this->users->find($userId);

        $data = [
            'bankname'      => trim((string) ($this->input('bankname') ?? '')),
            'bankbranch'    => trim((string) ($this->input('bankbranch') ?? '')),
            'bankifsc'      => trim((string) ($this->input('bankifsc') ?? '')),
            'accountnumber' => trim((string) ($this->input('accountnumber') ?? '')),
        ];
        $errors = [];
        if ($data['bankname'] === '')      $errors['bankname'] = 'Bank name is required.';
        if ($data['bankbranch'] === '')    $errors['bankbranch'] = 'Branch is required.';
        if ($data['bankifsc'] === '')      $errors['bankifsc'] = 'IFSC is required.';
        if (!ctype_digit($data['accountnumber'])) $errors['accountnumber'] = 'A valid numeric account number is required.';
        if ($errors) {
            return $this->validationError($errors);
        }

        $data['id_user']     = $userId;
        $data['accountname'] = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')) ?: 'Unknown';
        $data['default']     = '0'; // 0 = default; a payout still needs it to be verified first
        $data['token']       = md5(uniqid((string) random_int(0, PHP_INT_MAX), true));

        if (!$this->banks->save($data)) {
            return $this->fail('Failed to add bank account.', 500, null, 'bank_save_failed');
        }
        $newBankId = (int) $this->banks->getInsertID();
        $this->banks->setDefaultUserBank($newBankId, $userId);
        $this->activity->logActivity('API added bank account: ' . $data['bankname'], 'api-userbank', $newBankId, $userId);

        return $this->ok(['banks' => $this->formatBanks($this->banks->getUserBankAccounts($userId))],
            'Bank account added successfully.', 201);
    }

    // ── POST api/v1/withdrawals/banks/default ────────────────────────────────
    // body: id_bank
    public function setDefaultBank()
    {
        $userId = (int) $this->currentUser()['id'];
        $idBank = (int) ($this->input('id_bank') ?? 0);
        if ($idBank <= 0) {
            return $this->validationError(['id_bank' => 'id_bank is required.']);
        }
        $owned = $this->banks->getBankAccountByIdAndUser($idBank, $userId);
        if (!$owned) {
            return $this->fail('Bank account not found.', 404, null, 'not_found');
        }
        if (!$this->banks->setDefaultUserBank($idBank, $userId)) {
            return $this->fail('Could not set default bank account.', 500, null, 'default_failed');
        }
        return $this->ok(['banks' => $this->formatBanks($this->banks->getUserBankAccounts($userId))],
            'Default bank account updated.');
    }

    // ── helpers ──────────────────────────────────────────────────────────────

    private function countThisMonth(int $userId): int
    {
        return (int) $this->withdrawals
            ->where('user_id', $userId)
            ->whereIn('status', ['pending', 'processing', 'completed'])
            ->where('requested_at >=', date('Y-m-01 00:00:00'))
            ->countAllResults();
    }

    private function formatBanks(array $rows): array
    {
        $out = [];
        foreach ($rows as $b) {
            $acct = (string) ($b['accountnumber'] ?? '');
            $out[] = [
                'id_bank'        => (int) $b['id_bank'],
                'bankname'       => $b['bankname'] ?? null,
                'bankbranch'     => $b['bankbranch'] ?? null,
                'bankifsc'       => $b['bankifsc'] ?? null,
                'accountname'    => $b['accountname'] ?? null,
                'account_masked' => $acct !== '' ? '****' . substr($acct, -4) : null,
                'is_default'     => (int) ($b['default'] ?? 1) === 0,
            ];
        }
        return $out;
    }

}
