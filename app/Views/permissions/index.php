<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Manage Permissions<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <h4 class="page-title">Permissions Matrix</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Shreyu</a></li>
                    <li class="breadcrumb-item active">Permissions</li>
                </ol>
            </div>
        </div>
    </div>
</div>     
<!-- end page title --> 

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0 text-white">Permissions Matrix</h4>
            </div>
            <div class="card-body">
                <p class="mb-4">Check/uncheck the boxes to grant or revoke permissions for each role and module. Changes are saved automatically.</p>

                <?php if (empty($roles) || empty($modules)): ?>
                    <div class="alert alert-info" role="alert">
                        Please ensure you have roles and modules created before managing permissions.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm permission-matrix">
                            <thead>
                                <tr>
                                    <th scope="col">Role / Module</th>
                                    <?php foreach ($modules as $module): ?>
                                        <th scope="col" colspan="4"><?= esc($module['display_name']) ?></th>
                                    <?php endforeach; ?>
                                </tr>
                                <tr>
                                    <th scope="col"></th>
                                    <?php foreach ($modules as $module): ?>
                                        <th scope="col">View</th>
                                        <th scope="col">Create</th>
                                        <th scope="col">Edit</th>
                                        <th scope="col">Delete</th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($roles as $role): ?>
                                    <tr>
                                        <th scope="row"><?= esc($role['name']) ?></th>
                                        <?php foreach ($modules as $module): ?>
                                            <?php
                                            $role_module_permissions = $permissions[$role['id']]['modules'][$module['id']] ?? [
                                                'can_view' => false,
                                                'can_create' => false,
                                                'can_edit' => false,
                                                'can_delete' => false,
                                            ];
                                            ?>
                                            <td>
                                                <div class="form-check">
                                                    <input class="form-check-input permission-checkbox" type="checkbox"
                                                        data-role-id="<?= esc($role['id']) ?>"
                                                        data-module-id="<?= esc($module['id']) ?>"
                                                        data-action="can_view"
                                                        <?= $role_module_permissions['can_view'] ? 'checked' : '' ?>>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-check">
                                                    <input class="form-check-input permission-checkbox" type="checkbox"
                                                        data-role-id="<?= esc($role['id']) ?>"
                                                        data-module-id="<?= esc($module['id']) ?>"
                                                        data-action="can_create"
                                                        <?= $role_module_permissions['can_create'] ? 'checked' : '' ?>>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-check">
                                                    <input class="form-check-input permission-checkbox" type="checkbox"
                                                        data-role-id="<?= esc($role['id']) ?>"
                                                        data-module-id="<?= esc($module['id']) ?>"
                                                        data-action="can_edit"
                                                        <?= $role_module_permissions['can_edit'] ? 'checked' : '' ?>>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-check">
                                                    <input class="form-check-input permission-checkbox" type="checkbox"
                                                        data-role-id="<?= esc($role['id']) ?>"
                                                        data-module-id="<?= esc($module['id']) ?>"
                                                        data-action="can_delete"
                                                        <?= $role_module_permissions['can_delete'] ? 'checked' : '' ?>>
                                                </div>
                                            </td>
                                        <?php endforeach; ?>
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

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.permission-checkbox');
    // Get CSRF token from the hidden input field generated by csrf_field()
    const csrfTokenInput = document.querySelector('input[name="csrf_test_name"]');
    let csrfHash = csrfTokenInput ? csrfTokenInput.value : '';

    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const roleId = this.dataset.roleId;
            const moduleId = this.dataset.moduleId;
            const action = this.dataset.action;
            const status = this.checked;

            // Update CSRF hash before each request if it changes
            csrfHash = document.querySelector('input[name="csrf_test_name"]').value;

            fetch('/permissions/update', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest', // Indicate AJAX request
                },
                body: new URLSearchParams({
                    'role_id': roleId,
                    'module_id': moduleId,
                    'action': action,
                    'status': status ? 1 : 0, // Send 1 for true, 0 for false
                    'csrf_test_name': csrfHash // Include CSRF token in body for POST
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    showTemporaryAlert('success', data.message);
                    // Update CSRF token in the input field if it was refreshed by the server
                    if (data.csrf_hash) {
                        document.querySelector('input[name="csrf_test_name"]').value = data.csrf_hash;
                        csrfHash = data.csrf_hash;
                    }
                } else {
                    this.checked = !status; // Revert checkbox state on error
                    showTemporaryAlert('danger', data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                this.checked = !status; // Revert checkbox state on network error
                showTemporaryAlert('danger', 'An error occurred. Please try again.');
            });
        });
    });

    function showTemporaryAlert(type, message) {
        const alertContainer = document.querySelector('.alert-container');
        if (!alertContainer) {
            console.error('Alert container not found.');
            return;
        }

        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
        alertDiv.setAttribute('role', 'alert');
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        `;
        alertContainer.prepend(alertDiv); // Add to the top of the container

        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alertDiv);
            bsAlert.close();
        }, 3000); // Alert disappears after 3 seconds
    }
});
</script>
<?= $this->endSection() ?>