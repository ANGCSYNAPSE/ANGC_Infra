<?php // app/Models/ActivityLogModel.php

namespace App\Models;

use CodeIgniter\Model;

class ActivityLogModel extends Model
{
    protected $table = 'activity_logs';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields = ['user_id', 'action', 'error_msg', 'module', 'record_id', 'ip_address', 'user_agent'];
    protected $returnType = 'array';
    protected $useTimestamps = true; // Only created_at is used in DB
    protected $createdField = 'created_at';
    protected $updatedField = false; // No updated_at in this table

    /**
     * Logs an activity.
     * @param string $action Description of the action.
     * @param string $module The module related to the action.
     * @param int|null $recordId ID of the affected record (optional).
     * @param int|null $userId ID of the user performing the action (optional, defaults to session user).
     */
    public function logActivity(string $action, string $module, ?int $recordId = null, ?int $userId = null)
    {
        $request = \Config\Services::request();
        $session = \Config\Services::session();

        // Use logged-in user ID if not provided
        $userId = $userId ?? $session->get('user_id');
        
        $data = [
            'user_id' => $userId,
            'action' => $action,
            'module' => $module,
            'record_id' => $recordId,
            'ip_address' => $request->getIPAddress(),
            'user_agent' => $request->getUserAgent()->getAgentString(),
        ];

        $this->db->table('activity_logs')->insert($data);


    }

    public function logErrorActivity(string $action, string $error_msg, string $module, ?int $recordId = null, ?int $userId = null)
    {
        $request = \Config\Services::request();
        $session = \Config\Services::session();

        // Use logged-in user ID if not provided
        $userId = $userId ?? $session->get('user_id');
        
        $data = [
            'user_id' => $userId,
            'action' => $action,
            'error_msg' => $error_msg,
            'module' => $module,
            'record_id' => $recordId,
            'ip_address' => $request->getIPAddress(),
            'user_agent' => $request->getUserAgent()->getAgentString(),
        ];

        $this->db->table('activity_logs')->insert($data);

    }

    /**
     * Fetches activity logs with associated user email.
     * @return array
     */
    public function getLogsWithUserEmail(): array
    {
        return $this->select('activity_logs.*, users.email as user_email')
                    ->join('users', 'users.id = activity_logs.user_id', 'left') // Use left join as user_id can be NULL
                    ->orderBy('activity_logs.created_at', 'DESC')
                    ->findAll();
    }
}