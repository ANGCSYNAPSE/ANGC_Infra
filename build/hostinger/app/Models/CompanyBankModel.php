<?php

namespace App\Models;

use CodeIgniter\Model;

class CompanyBankModel extends Model
{
    protected $table            = 'company_bank_accounts';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['bank_name', 'branch_address', 'account_no', 'ifsc_code', 'is_active'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    /**
     * Activates a single bank account and deactivates all others.
     */
    public function setActiveAccount(int $bankId)
    {
        $this->db->transStart();
        
        // Step 1: Set all accounts to inactive
        $this->builder()->update(['is_active' => 0]);
        
        // Step 2: Set target account to active
        $this->update($bankId, ['is_active' => 1]);
        
        $this->db->transComplete();
        return $this->db->transStatus();
    }
}