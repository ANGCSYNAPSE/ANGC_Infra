<?php namespace App\Models;

use CodeIgniter\Model;

class CreditNoteModel extends Model
{
    protected $table = 'credit_notes';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'note_number', 'broker_id', 'admin_id', 'amount', 'issue_date', 
        'validity_days', 'status', 'adjusted_amount', 'adjustment_details'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    /**
     * Finds unadjusted/expired credit notes for a user.
     */
    public function getPendingCreditNote(int $brokerId)
    {
        return $this->where('broker_id', $brokerId)
                    ->where('status !=', 'fully_adjusted')
                    ->where('status !=', 'invalid')
                    ->findAll();
    }

    /**
     * Updates the adjusted_amount and status of a Credit Note.
     */
    public function applyAdjustment(int $cnId, float $amountUsed, float $remainingCnAmount): bool
    {
        $newAdjustedAmount = $this->db->escape($amountUsed); // Use escape for safety
        
        // Determine the new status
        $newStatus = ($remainingCnAmount > 0.00) ? 'partially_adjusted' : 'fully_adjusted';
        
        $this->set('adjusted_amount', 'adjusted_amount + ' . $newAdjustedAmount, false)
            ->set('status', $newStatus)
            ->where('id', $cnId)
            ->update();

        return $this->db->affectedRows() > 0;
    }
}