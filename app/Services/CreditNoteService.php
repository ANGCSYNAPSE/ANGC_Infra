<?php namespace App\Libraries;

use App\Models\CreditNoteModel;
use App\Models\CnAdjustmentModel;
use CodeIgniter\I18n\Time;

class CreditNoteService
{
    protected $cnModel;
    protected $cnAdjustmentModel;

    public function __construct()
    {
        $this->cnModel = new CreditNoteModel();
        $this->cnAdjustmentModel = new CnAdjustmentModel();
    }

    /**
    * Attempts to adjust a payment using available, unexpired credit notes for the broker.
    *
    * @param int $brokerId The user making the payment (id_user).
    * @param float $amountBilled The total amount the user is being charged (amount_billed).
    * @param int $paymentId The ID of the current payment record.
    * @return array Returns ['total_credit_applied', 'amount_due_cash']
    */
    public function adjustPayment(int $brokerId, float $amountBilled, int $paymentId): array
    {
        $remainingPaymentAmount = $amountBilled;
        $totalCreditApplied = 0.00;

        // 1. Get all unexpired and unadjusted/partially adjusted notes
        $notes = $this->cnModel
            ->where('broker_id', $brokerId)
            ->whereIn('status', ['unadjusted', 'partially_adjusted'])
            ->where('expiry_date >=', Time::now())
            ->orderBy('expiry_date', 'ASC') 
            ->findAll();

        foreach ($notes as $note) {
            if ($remainingPaymentAmount <= 0) {
                break; 
            }
            
            $cnRemaining = $note['amount'] - $note['adjusted_amount'];

            // 2. Calculate the usable amount (don't use more credit than remaining due or available)
            $adjustmentAmount = min($cnRemaining, $remainingPaymentAmount);

            if ($adjustmentAmount > 0) {
                // 3. Record the specific adjustment in cn_adjustments
                $this->cnAdjustmentModel->insert([
                    'credit_note_id' => $note['id'],
                    'payment_id' => $paymentId,
                    'adjusted_amount' => $adjustmentAmount,
                ]);

                // 4. Update the Credit Note's total adjusted amount and status
                $this->cnModel->applyAdjustment($note['id'], $adjustmentAmount, $cnRemaining - $adjustmentAmount);

                // 5. Update running totals
                $totalCreditApplied += $adjustmentAmount;
                $remainingPaymentAmount -= $adjustmentAmount;
            }
        }

        // Return the results
        return [
            'total_credit_applied' => $totalCreditApplied,
            'amount_due_cash' => max(0.00, $remainingPaymentAmount)
        ];
    }
}