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
    private const MIN_AMOUNT = 500.00;
    private const MAX_PER_MONTH = 2;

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
    // body: amount, reason?
    public function request()
    {
        $userId = (int) $this->currentUser()['id'];

        // Release any refund holds whose documents were never uploaded in time
        // before reading the (lien-adjusted) balance below.
        (new \App\Services\RefundService())->releaseExpiredLocks();

        $user   = $this->users->find($userId);

        // KYC gate: identity KYC (Aadhaar + PAN) verified + a verified bank.
        if (!\App\Services\KycService::isVerified($user)) {
            return $this->fail(\App\Services\KycService::GATE_MESSAGE, 403, null, 'kyc_required');
        }
        if ((int) ($user['bank_verified'] ?? 0) !== 1) {
            return $this->fail(\App\Services\KycService::GATE_BANK_MESSAGE, 403, null, 'bank_unverified');
        }

        // Must have a bank account on file.
        if (empty($this->banks->getUserBankAccounts($userId))) {
            return $this->fail('Please add a bank account before requesting a withdrawal.', 422, null, 'no_bank');
        }

        // Monthly cap.
        $used = $this->countThisMonth($userId);
        if ($used >= self::MAX_PER_MONTH) {
            return $this->fail('Withdrawal limit reached: a maximum of ' . self::MAX_PER_MONTH
                . ' withdrawals per calendar month. The next window opens on '
                . date('d M Y', strtotime('first day of next month')) . '.', 429, null, 'monthly_limit');
        }

        $amount = (float) $this->input('amount');
        $reason = trim((string) ($this->input('reason') ?? ''));

        // Available + lien-adjusted ceiling.
        $available = $this->incomes->where('id_user', $userId)->where('status', 'available')
            ->orderBy('created_at', 'ASC')->findAll();
        $maxAmount = $available ? array_sum(array_column($available, 'income_amount')) : 0.0;
        $lien = (float) ($user['commission_lien_balance'] ?? 0);
        if ($lien > 0) $maxAmount = max(0, $maxAmount - $lien);

        if ($amount < self::MIN_AMOUNT) {
            return $this->validationError(['amount' => 'Minimum withdrawal is ₹' . number_format(self::MIN_AMOUNT, 2) . '.']);
        }
        if ($amount > $maxAmount) {
            return $this->validationError(['amount' => 'Amount exceeds your withdrawable balance of ₹' . number_format($maxAmount, 2) . '.']);
        }

        // Exact income-subset match (same algorithm as the web flow).
        $matched = $this->findExactIncomeMatch($available, $amount);
        if ($matched === false) {
            return $this->fail('The requested amount does not exactly match a combination of your income records. Try a different amount.', 422, null, 'no_exact_match');
        }

        // Sufficient-funds guard.
        $userTotalIncome    = $this->incomes->getUserTotalWOLTI($userId);
        $userWithdrawalDone = round((float) ($user['total_withdrawal_done'] ?? 0), 2);
        if ($amount > ((float) $userTotalIncome - $userWithdrawalDone - $lien)) {
            return $this->fail('Insufficient funds for this withdrawal.'
                . ($lien > 0 ? ' ₹' . number_format($lien, 2) . ' of your commission is locked against a refund.' : ''),
                422, null, 'insufficient_funds');
        }

        $matchedIds = [];
        foreach ($matched as $m) { $arr = (array) $m; $matchedIds[] = $arr['id']; }

        $data = [
            'user_id'          => $userId,
            'amount_available' => ((float) $userTotalIncome - $userWithdrawalDone),
            'amount_requested' => $amount,
            'status'           => 'pending',
            'income_ids'       => json_encode($matchedIds),
            'comments'         => $reason,
            'requested_at'     => date('Y-m-d H:i:s'),
        ];

        $this->withdrawals->db->transStart();
        try {
            $this->withdrawals->insert($data);
            $newId = $this->withdrawals->getInsertID();
            $this->users->decrementTotalIncome($userId, $amount);
            foreach ($matched as $rec) {
                $arr = (array) $rec;
                $this->incomes->update($arr['id'], ['status' => 'onhold']);
            }
            $this->withdrawals->db->transComplete();
            if ($this->withdrawals->db->transStatus() === false) {
                throw new \RuntimeException('Database transaction failed.');
            }
        } catch (\Throwable $e) {
            log_message('error', 'API withdrawal request failed: ' . $e->getMessage());
            return $this->fail('Failed to submit withdrawal request. Please try again.', 500, null, 'request_failed');
        }

        $this->notifications->notifyOnce($userId, [
            'title'    => 'Withdrawal request submitted',
            'body'     => 'Your withdrawal request of ₹' . number_format($amount, 2) . ' has been submitted and is pending review.',
            'kind'     => 'withdrawal',
            'severity' => 'info',
            'link'     => site_url('withdrawals'),
        ], 'withdrawal:' . (int) ($newId ?? 0) . ':submitted');

        $admins = $this->users->select('id')
            ->where('role_id', 1)
            ->where('status', 'active')
            ->findAll();
        $this->notifications->fanOutToUsers(
            array_map(static fn($admin) => (int) $admin['id'], $admins),
            [
                'title'    => 'New withdrawal request',
                'body'     => trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''))
                    . ' requested a withdrawal of ₹' . number_format($amount, 2) . '. Please review it.',
                'kind'     => 'withdrawal',
                'severity' => 'warning',
                'link'     => site_url('withdrawals'),
            ],
            static fn(int $adminId) => 'withdrawal:' . (int) ($newId ?? 0) . ':admin:' . $adminId
        );

        $this->activity->logActivity('API withdrawal requested: ₹' . $amount, 'api-withdrawal', (int) ($newId ?? 0), $userId);
        return $this->ok([
            'withdrawal_id'    => (int) ($newId ?? 0),
            'amount_requested' => $amount,
            'status'           => 'pending',
        ], 'Withdrawal request submitted successfully.', 201);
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
        $data['default']     = '0'; // 0 = this becomes the default account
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

    // Exact income-subset match (cents-based; mirror of WithdrawalController).
    private function findExactIncomeMatch(array $incomes, float $target)
    {
        $targetCents = (int) round($target * 100);
        $items = [];
        foreach ($incomes as $inc) {
            $a = (array) $inc;
            $items[] = ['id' => $a['id'], 'amount' => (int) round((float) $a['income_amount'] * 100), 'original' => $inc];
        }
        usort($items, fn($x, $y) => $y['amount'] <=> $x['amount']);
        $result = [];
        if ($this->subsetSum($items, $targetCents, 0, [], $result)) {
            return array_map(fn($it) => $it['original'], $result);
        }
        return false;
    }

    private function subsetSum(array $items, int $target, int $i, array $path, array &$result): bool
    {
        if ($target === 0) { $result = $path; return true; }
        if ($target < 0 || $i >= count($items)) return false;
        $path[] = $items[$i];
        if ($this->subsetSum($items, $target - $items[$i]['amount'], $i + 1, $path, $result)) return true;
        array_pop($path);
        return $this->subsetSum($items, $target, $i + 1, $path, $result);
    }
}
