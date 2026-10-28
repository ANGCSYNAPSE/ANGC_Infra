<?php namespace App\Services;

use App\Models\IncomeModel;
use App\Models\WithdrawalModel;
use App\Models\CouponModel;

/**
 * Computes a user's "pure" withdrawal balance and how much of it is still
 * available to issue as a credit note.
 *
 * "Pure withdrawal balance" mirrors the figure shown on the user dashboard
 * (DashboardController): lifetime earned income (direct + passup + lifetime)
 * MINUS every withdrawal that has already left the balance — i.e. raised
 * invoices (pending), under-verification (processing) and completed
 * withdrawals. Rejected/cancelled withdrawals do not count.
 *
 * On top of that, the "available for credit note" figure also subtracts the
 * face value of credit notes the user has already issued, so a user can never
 * issue more notes than the cash they actually have behind them.
 */
class WithdrawalBalanceService
{
    protected $incomeModel;
    protected $withdrawalModel;
    protected $couponModel;

    public function __construct()
    {
        $this->incomeModel     = new IncomeModel();
        $this->withdrawalModel = new WithdrawalModel();
        $this->couponModel     = new CouponModel();
    }

    /**
     * Pure withdrawal balance for a single user (never the admin-global figure).
     *
     * @param int $userId
     * @return float  Always >= 0.
     */
    public function pureWithdrawalBalance(int $userId): float
    {
        // usertype 0 (anything other than '4') forces the per-user branch in
        // both models, so we always scope to this single user.
        $directIncome   = $this->incomeModel->GetDirectIncome($userId, 0);
        $passUpIncome   = $this->incomeModel->GetPassUpIncome($userId, 0);
        $lifeTimeIncome = $this->incomeModel->GetLifeTimeIncome($userId, 0);

        $lifetimeEarned = (float) $directIncome['grand_total']
                        + (float) $passUpIncome['grand_total']
                        + (float) $lifeTimeIncome['grand_total'];

        $wd = $this->withdrawalModel->getWithdrawalDetails($userId, 0);

        // pending = raised invoice, processing = under verification,
        // released = completed — all already committed against the balance.
        $committedWithdrawals = (float) $wd['pendingTotal']
                              + (float) $wd['processingtotal']
                              + (float) $wd['releasedtotal'];

        // Income already spent on the member's own dues (approved "Pay with
        // Income") left the balance too, but produced no withdrawals row —
        // it would otherwise be re-issuable as a credit note.
        $usedForDues = (new \App\Models\IncomeAdjustmentModel())->approvedTotalForUser($userId);
        $derived     = $lifetimeEarned - $committedWithdrawals - $usedForDues;

        // Never above what is genuinely still unspent (income rows 'available'
        // minus the refund lien) — the derived figure also counts income a
        // refund clawed back, which must not back a new credit note.
        $db = \Config\Database::connect();
        $availableRows = (float) ($db->table('incomes')->selectSum('income_amount', 'amt')
            ->where('id_user', $userId)->where('status', 'available')
            ->get()->getRowArray()['amt'] ?? 0);
        $lien = (float) ($db->table('users')->select('commission_lien_balance')
            ->where('id', $userId)->get()->getRowArray()['commission_lien_balance'] ?? 0);

        return max(0.0, round(min($derived, $availableRows - $lien), 2));
    }

    /**
     * Face value of all credit notes this user has already issued. Every
     * issued note is treated as committed money regardless of whether it has
     * been redeemed yet, so the balance can't be double-spent.
     *
     * @param int $userId
     * @return float
     */
    public function issuedCreditNoteTotal(int $userId): float
    {
        $row = $this->couponModel
            ->selectSum('value')
            ->where('created_by_user_id', $userId)
            ->get()
            ->getRowArray();

        return (float) ($row['value'] ?? 0);
    }

    /**
     * How much of the pure withdrawal balance is still available to issue as a
     * new credit note (pure balance minus already-issued notes).
     *
     * @param int $userId
     * @return float  Always >= 0.
     */
    public function availableForCreditNote(int $userId): float
    {
        return max(0.0, round(
            $this->pureWithdrawalBalance($userId) - $this->issuedCreditNoteTotal($userId),
            2
        ));
    }
}
