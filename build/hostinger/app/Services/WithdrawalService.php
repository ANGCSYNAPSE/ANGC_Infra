<?php

namespace App\Services;

use App\Models\IncomeModel;
use App\Models\UserBankModel;
use App\Models\UserGstModel;
use App\Models\UserModel;
use App\Models\WithdrawalModel;
use CodeIgniter\Database\BaseConnection;

/**
 * The one place a withdrawal request is accepted: the website and the mobile app both come through here,
 * so they apply the same rules, and money is read and written under a lock on the member's row.
 */
class WithdrawalService
{
    public const MIN_AMOUNT = 500.00;
    public const MAX_PER_MONTH = 2;

    private BaseConnection $db;

    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? db_connect();
    }

    /**
     * @param int $bankId the member's chosen account; 0 = their default verified account
     *
     * @return array{ok:bool, code:string, message:string, id?:int, amount?:float}
     */
    public function request(int $userId, float $amount, int $bankId, string $comments): array
    {
        // Release any refund holds whose signed documents never arrived, before reading the balance.
        (new RefundService())->releaseExpiredLocks();

        $users = new UserModel();
        $me    = $users->find($userId);
        if (! $me) {
            return $this->refuse('user_not_found', 'User not found.');
        }
        // Team agents never withdraw: the owning company account manages all payouts.
        if (! empty($me['parent_company_id'])) {
            return $this->refuse('team_member', 'Team members cannot request withdrawals. Your company account manages all payouts.');
        }
        if (! KycService::isVerified($me)) {
            return $this->refuse('kyc_required', KycService::GATE_MESSAGE);
        }
        if ((int) ($me['bank_verified'] ?? 0) !== 1) {
            return $this->refuse('bank_unverified', KycService::GATE_BANK_MESSAGE);
        }
        // A GST-registered company needs complete GST details so a valid tax invoice can be issued.
        if (($me['entity_type'] ?? 'Individual') === 'Company' && (int) ($me['is_gst_registered'] ?? 0) === 1) {
            $gst             = (new UserGstModel())->getByUser($userId);
            $needsCompanyPan = $gst && in_array($gst['company_type'] ?? '', ['LLC', 'Private Limited', 'Public Limited'], true);
            $panOk           = $needsCompanyPan ? ! empty($gst['company_pan']) : ! empty($me['pancard']);
            if (empty($gst['legal_name']) || empty($gst['gst_number']) || ! $panOk) {
                return $this->refuse('gst_required', 'Please complete your Company GST details (legal name, GSTIN and PAN) in your Profile before requesting a withdrawal, so a valid GST tax invoice can be issued.');
            }
        }
        if ($amount < self::MIN_AMOUNT) {
            return $this->refuse('amount', 'Minimum withdrawal is ₹' . number_format(self::MIN_AMOUNT, 2) . '.');
        }

        // The payout goes to a verified account the member chose, recorded on the request,
        // never to whatever their default is on the day it is processed.
        $verifiedBanks = (new UserBankModel())->verifiedAccountsFor((int) $userId);
        if ($verifiedBanks === []) {
            return $this->refuse('bank_unverified', KycService::GATE_BANK_MESSAGE);
        }
        $bank = $bankId > 0 ? null : $verifiedBanks[0];
        foreach ($verifiedBanks as $b) {
            if ((int) $b['id_bank'] === $bankId) {
                $bank = $b;
                break;
            }
        }
        if ($bank === null) {
            return $this->refuse('bank_not_verified', 'The bank account you selected is not a verified account on your profile. Please choose another.');
        }

        $this->db->transBegin();
        try {
            // Two requests of one member queue here, so the same income cannot be withdrawn twice.
            self::lockRow($this->db, 'users', 'id', $userId);

            if (self::countThisMonth($userId, $this->db) >= self::MAX_PER_MONTH) {
                return $this->abort('monthly_limit', 'Withdrawal limit reached. You can request a maximum of ' . self::MAX_PER_MONTH
                    . ' withdrawals per calendar month. The next withdrawal window opens on '
                    . date('d M Y', strtotime('first day of next month')) . '.');
            }

            $available = $this->db->table('incomes')->where('id_user', $userId)->where('status', 'available')
                ->orderBy('created_at', 'ASC')->get()->getResultArray();
            $fresh = $this->db->table('users')->select('commission_lien_balance, total_withdrawal_done')
                ->where('id', $userId)->get()->getRowArray();
            $lien = (float) ($fresh['commission_lien_balance'] ?? 0);
            $max  = max(0, array_sum(array_column($available, 'income_amount')) - $lien);
            $held = $lien > 0 ? ' ₹' . number_format($lien, 2) . ' of your commission is currently locked against a refund.' : '';

            if ($amount > $max + 0.001) {
                return $this->abort('amount', 'Amount exceeds your withdrawable balance of ₹' . number_format($max, 2) . '.' . $held);
            }
            $matched = self::findExactIncomeMatch($available, $amount);
            if ($matched === false) {
                return $this->abort('no_exact_match', 'Invalid amount. The requested amount does not perfectly match your existing income records.');
            }
            $total = (float) (new IncomeModel())->getUserTotalWOLTI($userId);
            $done  = round((float) ($fresh['total_withdrawal_done'] ?? 0), 2);
            if ($amount > $total - $done - $lien + 0.001) {
                return $this->abort('insufficient_funds', 'Insufficient funds for this withdrawal.' . $held);
            }

            $ids = array_map(static fn ($row) => (int) $row['id'], $matched);
            $this->db->table('incomes')->whereIn('id', $ids)->where('status', 'available')
                ->update(['status' => 'onhold', 'updated_at' => date('Y-m-d H:i:s')]);
            if ($this->db->affectedRows() !== count($ids)) {
                return $this->abort('request_failed', 'Your balance changed while this was being saved. Please try again.');
            }

            $withdrawals = new WithdrawalModel();
            $id          = $withdrawals->insert([
                'user_id'          => $userId,
                'bank_id'     => (int) $bank['id_bank'],
                'bankname'    => (string) $bank['bankname'],
                'bankaccount' => (string) $bank['accountnumber'],
                'amount_available' => $total - $done,
                'amount_requested' => $amount,
                'status'           => 'pending',
                'income_ids'       => json_encode($ids),
                // the two phrases that mark a part payment are the app's, not something a member may type
                'comments'         => preg_replace('/part payment of|returned to balance/i', '-', $comments),
                'requested_at'     => date('Y-m-d H:i:s'),
            ], true);
            if (! $id) {
                return $this->abort('request_failed', 'Failed to submit withdrawal request. Please try again.');
            }
            $users->decrementTotalIncome($userId, $amount);

            if ($this->db->transStatus() === false) {
                return $this->abort('request_failed', 'Failed to submit withdrawal request. Please try again.');
            }
            $this->db->transCommit();

            return ['ok' => true, 'code' => 'submitted', 'message' => 'Withdrawal request submitted successfully.',
                'id' => (int) $id, 'amount' => $amount];
        } catch (\Throwable $e) {
            $this->db->transRollback();
            log_message('error', 'Withdrawal request failed for user ' . $userId . ': ' . $e->getMessage());

            return $this->refuse('request_failed', 'Failed to submit withdrawal request. Please try again.');
        }
    }

    /** A part payment approved but not yet recorded as sent: only that part is being paid. */
    public static function isOpenPartPayment(array $w): bool
    {
        return ($w['status'] ?? '') === 'processing' && (float) ($w['amount_released'] ?? 0) > 0
            && stripos((string) ($w['comments'] ?? ''), 'Part payment of') !== false;
    }

    /** The commission this payout settles (before tax): the whole request, or the approved part plus any set-off. */
    public static function payableTotal(array $w): float
    {
        return self::isOpenPartPayment($w)
            ? round((float) $w['amount_released'] + (float) ($w['adjusted_against_creditnote'] ?? 0), 2)
            : (float) ($w['amount_requested'] ?? 0);
    }

    /**
     * Inside the caller's transaction: the settled part of the request's income becomes 'withdrawn' and the rest
     * is the member's again. A row that is only partly paid is split in two, so income earned stays the same.
     * If a refund took some of this income back while the payment was open, it charged the member for all of it;
     * the share that was never paid is given back against that charge first.
     *
     * @return float the amount returned to the member
     */
    public function settlePartPayment(array $withdrawal, float $settled): float
    {
        $ids       = array_map('intval', (array) json_decode((string) ($withdrawal['income_ids'] ?? ''), true));
        $remainder = (int) round(((float) $withdrawal['amount_requested'] - $settled) * 100);
        if ($ids === []) {
            return 0.0;
        }
        $rows = $this->db->table('incomes')->whereIn('id', $ids)->orderBy('income_amount', 'ASC')->orderBy('id', 'ASC')->get()->getResultArray();
        $now  = date('Y-m-d H:i:s');
        $set  = fn (int $id, array $data) => $this->db->table('incomes')->where('id', $id)->update($data + ['updated_at' => $now]);
        $give = function (array $like, int $cents) use ($now): int {
            unset($like['id']);
            $this->db->table('incomes')->insert(['income_amount' => $cents / 100, 'amount_withdrawn' => 0, 'status' => 'available', 'updated_at' => $now] + $like);

            return (int) $this->db->insertID();
        };

        $toSettle = (int) round($settled * 100);
        $returned = 0;
        foreach ($rows as $row) {
            if ($row['status'] !== 'part_payment') {
                continue;   // taken back by a refund
            }
            $cents = (int) round((float) $row['income_amount'] * 100);
            $paid  = min($cents, $toSettle);
            $rest  = $cents - $paid;
            $toSettle -= $paid;
            if ($paid > 0) {
                $set((int) $row['id'], ['income_amount' => $paid / 100, 'amount_withdrawn' => $paid / 100, 'status' => 'withdrawn']);
                if ($rest > 0) {
                    $give($row, $rest);
                }
            } else {
                $set((int) $row['id'], ['status' => 'available', 'amount_withdrawn' => 0]);
            }
            $returned += $rest;
        }

        $users   = new UserModel();
        $userId  = (int) $withdrawal['user_id'];
        $missing = $remainder - $returned;   // never paid, but already charged to the member by a refund
        if ($returned > 0) {
            $users->incrementTotalIncome($userId, $returned / 100);
        }
        if ($missing > 0) {
            $users->incrementTotalIncome($userId, $missing / 100);
            (new RefundService())->applyToLiens($userId, $give($rows[0], $missing), $missing / 100, (string) $rows[0]['income_type']);
        }

        return max(0, $remainder) / 100;
    }

    /** Requests this calendar month that count against the limit (rejected ones do not). */
    public static function countThisMonth(int $userId, ?BaseConnection $db = null): int
    {
        return (int) ($db ?? db_connect())->table('withdrawals')
            ->where('user_id', $userId)
            ->whereIn('status', ['pending', 'processing', 'completed'])
            ->where('requested_at >=', date('Y-m-01 00:00:00'))
            ->countAllResults();
    }

    /**
     * Inside a transaction: locks one row until commit/rollback and returns it as it is now.
     * Callers decide on this copy, never on one read before the transaction.
     */
    public static function lockRow(BaseConnection $db, string $table, string $key, int $id): ?array
    {
        $sql = 'SELECT * FROM ' . $db->protectIdentifiers($db->prefixTable($table)) . ' WHERE '
            . $db->protectIdentifiers($key) . ' = ?' . ($db->DBDriver === 'MySQLi' ? ' FOR UPDATE' : '');

        return $db->query($sql, [$id])->getRowArray() ?: null;
    }

    /** Credit-note money this member still owes: the most an admin may set off against a payout. */
    public static function outstandingCreditNote(int $userId, ?BaseConnection $db = null): float
    {
        $row = ($db ?? db_connect())->table('payments')
            ->select('COALESCE(SUM(coupon_applied_amount - coupon_adjusted_amount), 0) AS due', false)
            ->where('id_user', $userId)->where('is_coupon', 1)
            ->where('coupon_applied_amount > coupon_adjusted_amount', null, false)
            ->get()->getRowArray();

        return round((float) ($row['due'] ?? 0), 2);
    }

    /**
     * A combination of income rows that adds up exactly to the amount (worked in paise), or false.
     *
     * @return array<int, mixed>|false
     */
    public static function findExactIncomeMatch(array $incomes, float $targetAmount)
    {
        $items = [];
        foreach ($incomes as $inc) {
            $row     = (array) $inc;
            $items[] = ['amount' => (int) round((float) $row['income_amount'] * 100), 'original' => $inc];
        }
        // largest first finds a combination faster
        usort($items, static fn ($a, $b) => $b['amount'] <=> $a['amount']);

        $result = [];

        return self::subsetSum($items, (int) round($targetAmount * 100), 0, [], $result)
            ? array_column($result, 'original') : false;
    }

    private static function subsetSum(array $items, int $target, int $index, array $path, array &$result): bool
    {
        if ($target === 0) {
            $result = $path;

            return true;
        }
        if ($target < 0 || $index >= count($items)) {
            return false;
        }
        $path[] = $items[$index];
        if (self::subsetSum($items, $target - $items[$index]['amount'], $index + 1, $path, $result)) {
            return true;
        }
        array_pop($path);

        return self::subsetSum($items, $target, $index + 1, $path, $result);
    }

    private function refuse(string $code, string $message): array
    {
        return ['ok' => false, 'code' => $code, 'message' => $message];
    }

    private function abort(string $code, string $message): array
    {
        $this->db->transRollback();

        return $this->refuse($code, $message);
    }
}
