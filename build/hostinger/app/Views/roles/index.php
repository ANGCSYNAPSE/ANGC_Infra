<!-- app/Views/roles/index.php -->
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Manage Roles<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <h4 class="page-title">Role Management</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Shreyu</a></li>
                    <li class="breadcrumb-item active">Roles</li>
                </ol>
            </div>
        </div>
    </div>
</div>     
<!-- end page title --> 

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                <h4 class="mb-0 text-white">Role List</h4>
                <?php
                $current_role_id = session()->get('role_id');
                $rolePermissionModel = new \App\Models\RolePermissionModel();
                if ($rolePermissionModel->hasPermission($current_role_id, 'roles', 'can_create')): ?>
                    <a href="/roles/create" class="btn btn-light btn-sm">Add New Role</a>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <?php if (empty($roles)): ?>
                    <div class="alert alert-info" role="alert">
                        No roles found.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover dt-responsive nowrap w-100">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($roles as $role): ?>
                                    <tr>
                                        <td><?= esc($role['id']) ?></td>
                                        <td><span class="badge bg-<?= ($role['name'] === 'Admin' ? 'danger' : ($role['name'] === 'Editor' ? 'warning' : 'info')) ?>"><?= esc($role['name']) ?></span></td>
                                        <td><?= esc($role['description']) ?></td>
                                        <td><?= esc($role['created_at']) ?></td>
                                        <td>
                                            <?php if ($rolePermissionModel->hasPermission($current_role_id, 'roles', 'can_edit')): ?>
                                                <a href="/roles/edit/<?= esc($role['id']) ?>" class="btn btn-sm btn-warning me-1">Edit</a>
                                            <?php endif; ?>
                                            <?php if ($rolePermissionModel->hasPermission($current_role_id, 'roles', 'can_delete')): ?>
                                                <form action="/roles/delete/<?= esc($role['id']) ?>" method="post" class="d-inline" data-confirm="Are you sure you want to delete this role? This will fail if users are assigned to it." data-confirm-title="Delete" data-confirm-tone="danger" data-confirm-ok="Delete">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="_method" value="DELETE">
                                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                                </form>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>