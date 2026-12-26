<?php // app/Controllers/RoleController.php

namespace App\Controllers;

use App\Models\RoleModel;

class RoleController extends BaseController
{
    protected $roleModel;

    public function __construct()
    {
        $this->roleModel = new RoleModel();
    }

    /**
     * Lists all roles.
     */
    public function index()
    {
        $data = [
            'title' => 'Manage Roles',
            'roles' => $this->roleModel->findAll(),
        ];
        return view('roles/index', $data);
    }

    /**
     * Displays the form to create a new role.
     */
    public function create()
    {
        $data = [
            'title' => 'Add New Role',
            'validation' => \Config\Services::validation(),
            'role' => null // For a blank form
        ];
        return view('roles/form', $data);
    }

    /**
     * Stores a new role in the database.
     */
    public function store()
    {
        $rules = [
            'name' => 'required|min_length[3]|max_length[50]|is_unique[roles.name]',
            'description' => 'permit_empty',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()))->with('errors', $this->validator->getErrors());
        }

        $this->roleModel->save([
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
        ]);

        $this->session->setFlashdata('success', 'Role added successfully.');
        return redirect()->to('/roles');
    }

    /**
     * Displays the form to edit an existing role.
     * @param int $id Role ID
     */
    public function edit(int $id)
    {
        $role = $this->roleModel->find($id);
        if (!$role) {
            $this->session->setFlashdata('error', 'Role not found.');
            return redirect()->to('/roles');
        }

        $data = [
            'title' => 'Edit Role',
            'role' => $role,
            'validation' => \Config\Services::validation()
        ];
        return view('roles/form', $data);
    }

    /**
     * Updates an existing role in the database.
     * @param int $id Role ID
     */
    public function update(int $id)
    {
        $role = $this->roleModel->find($id);
        if (!$role) {
            $this->session->setFlashdata('error', 'Role not found.');
            return redirect()->to('/roles');
        }

        // Rules for update, name unique check needs to exclude current role's ID
        $rules = [
            'name' => "required|min_length[3]|max_length[50]|is_unique[roles.name,id,{$id}]",
            'description' => 'permit_empty',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()))->with('errors', $this->validator->getErrors());
        }

        $this->roleModel->update($id, [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
        ]);

        $this->session->setFlashdata('success', 'Role updated successfully.');
        return redirect()->to('/roles');
    }

    /**
     * Deletes a role from the database.
     * @param int $id Role ID
     */
    public function delete(int $id)
    {
        $role = $this->roleModel->find($id);
        if (!$role) {
            $this->session->setFlashdata('error', 'Role not found.');
            return redirect()->to('/roles');
        }

        // Check if any users are assigned to this role before deleting
        $userModel = new \App\Models\UserModel();
        $usersWithRole = $userModel->where('role_id', $id)->countAllResults();

        if ($usersWithRole > 0) {
            $this->session->setFlashdata('error', 'Cannot delete role. There are ' . $usersWithRole . ' users assigned to this role.');
            return redirect()->to('/roles');
        }

        $this->roleModel->delete($id);
        $this->session->setFlashdata('success', 'Role deleted successfully.');
        return redirect()->to('/roles');
    }
}