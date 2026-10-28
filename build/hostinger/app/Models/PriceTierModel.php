<?php

namespace App\Models;

use CodeIgniter\Model;

class PriceTierModel extends Model
{
    protected $table = 'price_tiers';
    protected $primaryKey = 'id';
    protected $allowedFields = ['project_id', 'tier_start_unit', 'tier_end_unit', 'unit_price'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = null; // No updated_at field for this table
}