!-- app/Views/users/index.php -->
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Manage Users<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <h4 class="page-title">User Management</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">ANGC Infra</a></li>
                    <li class="breadcrumb-item active">Users</li>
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
                <h4 class="mb-0 text-white">User List</h4>
                <?php
                $current_role_id = session()->get('role_id');
                $rolePermissionModel = new \App\Models\RolePermissionModel();
                if ($rolePermissionModel->hasPermission($current_role_id, 'users', 'can_create')): ?>
                    <a href="/users/create" class="btn btn-light btn-sm">Add New User</a>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <?php if (empty($users)): ?>
                    <div class="alert alert-info" role="alert">
                        No users found.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover dt-responsive nowrap w-100">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Email</th>
                                    <th>Name</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td><?= esc($user['id']) ?></td>
                                        <td><?= esc($user['email']) ?></td>
                                        <td><?= esc($user['first_name']) ?> <?= esc($user['last_name']) ?></td>
                                        <td><span class="badge bg-<?= ($user['role_name'] === 'Admin' ? 'danger' : ($user['role_name'] === 'Editor' ? 'warning' : 'info')) ?>"><?= esc($user['role_name']) ?></span></td>
                                        <td><span class="badge bg-<?= ($user['status'] === 'active' ? 'success' : 'secondary') ?>"><?= esc($user['status']) ?></span></td>
                                        <td><?= esc($user['created_at']) ?></td>
                                        <td>
                                            <?php if ($rolePermissionModel->hasPermission($current_role_id, 'users', 'can_edit')): ?>
                                                <a href="/users/edit/<?= esc($user['id']) ?>" class="btn btn-sm btn-warning me-1">Edit</a>
                                            <?php endif; ?>
                                            <?php if ($rolePermissionModel->hasPermission($current_role_id, 'users', 'can_delete')): ?>
                                                <?php if ($user['id'] !== session()->get('user_id')): ?>
                                                    <form action="/users/delete/<?= esc($user['id']) ?>" method="post" class="d-inline" data-confirm="Are you sure you want to delete this user?" data-confirm-title="Delete" data-confirm-tone="danger" data-confirm-ok="Delete">
                                                        <?= csrf_field() ?>
                                                        <input type="hidden" name="_method" value="DELETE">
                                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                                    </form>
                                                <?php else: ?>
                                                    <button class="btn btn-sm btn-secondary" disabled>Cannot Delete Self</button>
                                                <?php endif; ?>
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