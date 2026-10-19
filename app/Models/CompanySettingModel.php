<?php

namespace App\Models;

use CodeIgniter\Model;

class CompanySettingModel extends Model
{
    protected $table            = 'company_settings';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['company_name', 'cin_no', 'gst_no'];
    protected $useTimestamps    = false;
}