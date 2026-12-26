<?php // app/Models/RolePermissionModel.php

namespace App\Models;

use CodeIgniter\Model;

class RolePermissionModel extends Model
{
    protected $table = 'role_permissions';
    protected $primaryKey = ['role_id', 'module_id']; // Composite primary key
    protected $useAutoIncrement = false; // No auto-increment on composite key
    protected $allowedFields = ['role_id', 'module_id', 'can_view', 'can_create', 'can_edit', 'can_delete'];
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    /**
     * Fetches permissions for a specific role.
     * @param int $roleId
     * @return array
     */
    public function getPermissionsByRole(int $roleId): array
    {
        return $this->where('role_id', $roleId)->findAll();
    }

    /**
     * Fetches all permissions with role and module names.
     * @return array
     */
    public function getAllPermissionsGroupedByRole(): array
    {
        $permissions = $this->select('rp.*, r.name as role_name, m.name as module_name, m.display_name as module_display_name')
                            ->from('role_permissions rp')
                            ->join('roles r', 'r.id = rp.role_id')
                            ->join('modules m', 'm.id = rp.module_id')
                            ->findAll();

        $groupedPermissions = [];
        foreach ($permissions as $perm) {
            $groupedPermissions[$perm['role_id']]['role_name'] = $perm['role_name'];
            $groupedPermissions[$perm['role_id']]['modules'][$perm['module_id']] = [
                'module_name' => $perm['module_name'],
                'module_display_name' => $perm['module_display_name'],
                'can_view' => (bool)$perm['can_view'],
                'can_create' => (bool)$perm['can_create'],
                'can_edit' => (bool)$perm['can_edit'],
                'can_delete' => (bool)$perm['can_delete'],
            ];
        }
        return $groupedPermissions;
    }

    /**
     * Checks if a specific role has a specific permission for a module.
     * @param int $roleId
     * @param string $moduleName
     * @param string $action 'can_view', 'can_create', 'can_edit', 'can_delete'
     * @return bool
     */
    public function hasPermission(int $roleId, string $moduleName, string $action): bool
    {
        // Asked many times per page (every menu item). The answer only changes when
        // permissions, modules or roles are written, which invalidates this entry.
        return (bool) \App\Libraries\DataCache::remember(
            "perm:{$roleId}:{$moduleName}:{$action}",
            ['role_permissions', 'modules', 'roles'],
            function () use ($roleId, $moduleName, $action): bool {
                $moduleModel = new ModuleModel();
                $module = $moduleModel->where('name', $moduleName)->first();

                if (!$module) {
                    return false; // Module does not exist
                }

                $permission = $this->where([
                    'role_id' => $roleId,
                    'module_id' => $module['id']
                ])->first();

                return (bool) ($permission && isset($permission[$action]) && (bool) $permission[$action] === true);
            }
        );
    }
}
