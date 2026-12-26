<?php // app/Models/AddonUserModel.php

namespace App\Models;

use CodeIgniter\Model;

class AddonUserModel extends Model
{
    /**
     * Identity documents are private: screens get the guarded address (relative to the site root) instead of
     * the stored name. It still ends in the file type, which the screens use to choose picture or link.
     */
    public static function withDocLinks(array $addon): array
    {
        foreach (['aadharfimage' => 'aadhar-front', 'aadharbimage' => 'aadhar-back', 'panimage' => 'pan'] as $field => $kind) {
            $stored = (string) ($addon[$field] ?? '');
            if ($stored !== '' && ! preg_match('#^https?://#i', $stored)) {
                $addon[$field] = 'secure/addon-doc/' . (int) $addon['id'] . '/' . $kind
                    . '?file=.' . strtolower(pathinfo($stored, PATHINFO_EXTENSION));
            }
        }

        return $addon;
    }

    protected $table         = 'addon_users';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useSoftDeletes = false;
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';

    protected $allowedFields = [
        'main_user_id', 'sponsor_id', 'relation',
        'first_name', 'last_name', 'email', 'mobile', 'date_birth', 'gender',
        'address', 'city', 'state', 'pincode', 'country',
        'aadhar', 'pancard',
        'picture', 'aadharfimage', 'aadharbimage', 'panimage',
        'verified', 'rejection_reason', 'notes',
    ];

    protected $validationRules = [
        'main_user_id' => 'required|is_natural_no_zero',
        'relation'     => 'required|max_length[50]',
        'first_name'   => 'required|max_length[80]',
        'last_name'    => 'required|max_length[80]',
        'email'        => 'required|valid_email|max_length[180]',
        'mobile'       => 'required|min_length[10]|max_length[15]',
        'aadhar'       => 'required|exact_length[12]|is_natural',
        'pancard'      => 'required|min_length[10]|max_length[10]',
    ];

    protected $validationMessages = [
        'aadhar'  => ['exact_length' => 'Aadhaar must be exactly 12 digits.'],
        'pancard' => ['min_length'   => 'PAN Card must be exactly 10 characters.'],
    ];

    // ──────────────────────────────────────────────────────────
    //  Queries
    // ──────────────────────────────────────────────────────────

    /**
     * Get all addon users for a given main user, joined with sponsor name.
     */
    public function getByMainUser(int $mainUserId): array
    {
        return $this->db->table('addon_users a')
            ->select('a.*, TRIM(CONCAT_WS(" ", s.first_name, s.last_name)) AS sponsor_name')
            ->join('users s', 'a.sponsor_id = s.ref_code', 'left')
            ->where('a.main_user_id', $mainUserId)
            ->orderBy('a.created_at', 'DESC')
            ->get()->getResultArray();
    }

    /**
     * Get a single addon user with main user and sponsor details.
     */
    public function getDetailById(int $id): ?array
    {
        $row = $this->db->table('addon_users a')
            ->select('a.*,
                      TRIM(CONCAT_WS(" ", u.first_name, u.last_name)) AS main_user_name,
                      u.email   AS main_user_email,
                      u.mobile  AS main_user_mobile,
                      u.ref_code AS main_user_ref,
                      TRIM(CONCAT_WS(" ", s.first_name, s.last_name)) AS sponsor_name,
                      s.mobile  AS sponsor_mobile')
            ->join('users u', 'a.main_user_id = u.id',       'left')
            ->join('users s', 'a.sponsor_id   = s.ref_code', 'left')
            ->where('a.id', $id)
            ->get()->getRowArray();
        return $row ?: null;
    }

    /**
     * DataTables server-side: all addon users (admin list).
     */
    public function getDatatables(): array
    {
        $request = service('request');
        $limit   = (int)($request->getPost('length') ?? 25);
        $offset  = (int)($request->getPost('start')  ?? 0);
        $search  = $request->getPost('search')['value'] ?? '';

        $builder = $this->db->table('addon_users a')
            ->select('a.id, a.first_name, a.last_name, a.email, a.mobile,
                      a.aadhar, a.pancard, a.relation, a.verified, a.created_at,
                      TRIM(CONCAT_WS(" ", u.first_name, u.last_name)) AS main_user_name,
                      u.ref_code AS main_user_ref')
            ->join('users u', 'a.main_user_id = u.id', 'left');

        if (!empty($search)) {
            $builder->groupStart()
                ->like('a.first_name', $search)
                ->orLike('a.last_name', $search)
                ->orLike('a.email', $search)
                ->orLike('a.mobile', $search)
                ->orLike('a.aadhar', $search)
                ->orLike('a.pancard', $search)
                ->orLike('u.first_name', $search)
                ->groupEnd();
        }

        return $builder->limit($limit, $offset)->orderBy('a.created_at', 'DESC')->get()->getResultArray();
    }

    public function countAll(): int
    {
        return $this->countAllResults();
    }

    public function countFiltered(): int
    {
        $search = service('request')->getPost('search')['value'] ?? '';
        if (empty($search)) return $this->countAll();

        return $this->db->table('addon_users a')
            ->join('users u', 'a.main_user_id = u.id', 'left')
            ->groupStart()
                ->like('a.first_name', $search)
                ->orLike('a.last_name', $search)
                ->orLike('a.email', $search)
                ->orLike('a.mobile', $search)
                ->orLike('a.aadhar', $search)
                ->orLike('u.first_name', $search)
            ->groupEnd()
            ->countAllResults();
    }
}