<?php // app/Models/UserGstModel.php

namespace App\Models;

use CodeIgniter\Model;

class UserGstModel extends Model
{
    protected $table      = 'user_gst';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'user_id',
        'legal_name',
        'company_type',
        'gst_number',
        'company_pan',
        'cin_no',
        'registered_address',
        'state_code',
        'company_pan_image',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Returns the GST record for a given user, or null if not GST registered.
     */
    public function getByUser(int $userId): ?array
    {
        return $this->where('user_id', $userId)->first();
    }

    /**
     * Returns true if the company type requires a separate company PAN.
     */
    public static function requiresCompanyPan(string $companyType): bool
    {
        return in_array($companyType, ['LLC', 'Private Limited', 'Public Limited']);
    }
}