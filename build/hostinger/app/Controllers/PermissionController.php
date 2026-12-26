<?php // app/Controllers/PermissionController.php

namespace App\Controllers;

use App\Models\RoleModel;
use App\Models\ModuleModel;
use App\Models\RolePermissionModel;

class PermissionController extends BaseController
{
    protected $roleModel;
    protected $moduleModel;
    protected $rolePermissionModel;

    public function __construct()
    {
        $this->roleModel = new RoleModel();
        $this->moduleModel = new ModuleModel();
        $this->rolePermissionModel = new RolePermissionModel();
    }

    /**
     * Displays the permission matrix for all roles and modules.
     */
    public function index()
    {
        $roles = $this->roleModel->findAll();
        $modules = $this->moduleModel->findAll();
        $permissions = $this->rolePermissionModel->getAllPermissionsGroupedByRole();

        $data = [
            'title' => 'Manage Permissions',
            'roles' => $roles,
            'modules' => $modules,
            'permissions' => $permissions,
        ];
        return view('permissions/index', $data);
    }

    /**
     * Handles AJAX requests to update a single permission.
     */
    public function updatePermission()
    {
        // Ensure this is an AJAX POST request
        if (!$this->request->isAJAX() || $this->request->getMethod() !== 'post') {
            return $this->response->setStatusCode(405)->setJSON(['status' => 'error', 'message' => 'Method Not Allowed or Not an AJAX request.']);
        }

        // Get data from the AJAX request
        $roleId = $this->request->getPost('role_id');
        $moduleId = $this->request->getPost('module_id');
        $action = $this->request->getPost('action'); // e.g., 'can_view', 'can_create'
        $status = (bool)$this->request->getPost('status'); // true or false

        // Validate input
        if (empty($roleId) || empty($moduleId) || empty($action) || !in_array($action, ['can_view', 'can_create', 'can_edit', 'can_delete'])) {
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => 'Invalid input data.']);
        }

        // Check if the permission record exists
        $existingPermission = $this->rolePermissionModel->where([
            'role_id' => $roleId,
            'module_id' => $moduleId
        ])->first();

        $dataToSave = [
            'role_id' => $roleId,
            'module_id' => $moduleId,
            $action => $status // Set the specific action's status
        ];

        if ($existingPermission) {
            // Update existing record
            $dataToSave['can_view'] = $existingPermission['can_view'];
            $dataToSave['can_create'] = $existingPermission['can_create'];
            $dataToSave['can_edit'] = $existingPermission['can_edit'];
            $dataToSave['can_delete'] = $existingPermission['can_delete'];
            $dataToSave[$action] = $status; // Override the specific action

            $this->rolePermissionModel->update(['role_id' => $roleId, 'module_id' => $moduleId], $dataToSave);
        } else {
            // Create new record
            // Ensure other permissions are false by default if creating new
            if (!isset($dataToSave['can_view'])) $dataToSave['can_view'] = false;
            if (!isset($dataToSave['can_create'])) $dataToSave['can_create'] = false;
            if (!isset($dataToSave['can_edit'])) $dataToSave['can_edit'] = false;
            if (!isset($dataToSave['can_delete'])) $dataToSave['can_delete'] = false;
            
            $dataToSave[$action] = $status; // Set the specific action

            $this->rolePermissionModel->insert($dataToSave);
        }

        return $this->response->setJSON(['status' => 'success', 'message' => 'Permission updated.']);
    }
}