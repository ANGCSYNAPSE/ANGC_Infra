<?php namespace App\Models;

use CodeIgniter\Model;

class CnAdjustmentModel extends Model
{
    protected $table = 'cn_adjustments';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['credit_note_id', 'payment_id', 'adjusted_amount'];

    protected $useTimestamps = true;
    protected $createdField = 'adjusted_date';
    protected $updatedField = ''; // Not needed for adjustments
}