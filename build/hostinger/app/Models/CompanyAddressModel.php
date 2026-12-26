<?php

namespace App\Models;

use CodeIgniter\Model;

class CompanyAddressModel extends Model
{
    protected $table            = 'company_addresses';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['company_id', 'branch_name', 'address_type', 'address', 'city', 'state', 'zip_code'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
}