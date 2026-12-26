<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * kyc_verifications — audit trail of every KYC provider call (aadhaar / pan /
 * bank / gst), for any entity (user | addon | userbank). Write-mostly; read for
 * the admin KYC detail view.
 */
class KycModel extends Model
{
    protected $table         = 'kyc_verifications';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false; // created_at has a DB default
    protected $allowedFields = [
        'entity_type', 'entity_id', 'check_type', 'status', 'driver',
        'request_ref', 'message', 'response_json', 'created_by', 'created_at',
    ];

    /** Records one verification attempt; returns the inserted row id. */
    public function record(string $entityType, int $entityId, string $checkType, array $data): int
    {
        $row = [
            'entity_type'   => $entityType,
            'entity_id'     => $entityId,
            'check_type'    => $checkType,
            'status'        => $data['status']  ?? 'pending',
            'driver'        => $data['driver']  ?? null,
            'request_ref'   => $data['ref']     ?? null,
            'message'       => isset($data['message']) ? mb_substr((string) $data['message'], 0, 255) : null,
            'response_json' => isset($data['raw']) ? json_encode($data['raw']) : null,
            'created_by'    => (int) (session()->get('user_id') ?? 0),
            'created_at'    => date('Y-m-d H:i:s'),
        ];
        return (int) $this->insert($row, true);
    }

    /** Latest verification rows for an entity (for the admin KYC detail panel). */
    public function forEntity(string $entityType, int $entityId, int $limit = 20): array
    {
        return $this->where('entity_type', $entityType)
                    ->where('entity_id', $entityId)
                    ->orderBy('id', 'DESC')
                    ->findAll($limit);
    }
}
