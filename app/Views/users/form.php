<!-- app/Views/users/form.php -->
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?><?= esc($title) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <h4 class="page-title"><?= esc($title) ?></h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">ANGC Infra</a></li>
                    <li class="breadcrumb-item"><a href="/users">Users</a></li>
                    <li class="breadcrumb-item active"><?= esc($title) ?></li>
                </ol>
            </div>
        </div>
    </div>
</div>     
<!-- end page title --> 

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0 text-white"><?= esc($title) ?> Form</h4>
            </div>
            <div class="card-body">
                <?php if (isset($validation)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($validation->getErrors() as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= isset($user) ? '/users/update/' . esc($user['id']) : '/users/store' ?>" method="post">
                    <?= csrf_field() ?>
                    <?php if (isset($user)): ?>
                        <input type="hidden" name="_method" value="PUT"> <!-- For PUT request -->
                    <?php endif; ?>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?= esc(old('email', $user['email'] ?? '', false)) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password <?= isset($user) ? '(Leave blank to keep current password)' : '' ?></label>
                        <input type="password" class="form-control" id="password" name="password" <?= isset($user) ? '' : 'required' ?>>
                    </div>
                    <div class="mb-3">
                        <label for="first_name" class="form-label">First Name</label>
                        <input type="text" class="form-control" id="first_name" name="first_name" value="<?= esc(old('first_name', $user['first_name'] ?? '', false)) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="last_name" class="form-label">Last Name</label>
                        <input type="text" class="form-control" id="last_name" name="last_name" value="<?= esc(old('last_name', $user['last_name'] ?? '', false)) ?>">
                    </div>
                    <div class="mb-3">
                        <label for="mobile" class="form-label">Mobile Number</label>
                        <input type="text" class="form-control" id="mobile" name="mobile" inputmode="numeric" maxlength="11"
                               value="<?= esc(old('mobile', $user['mobile'] ?? '', false)) ?>" required>
                        <small class="text-muted">10–11 digits. Must be unique.</small>
                    </div>
                    <div class="mb-3">
                        <label for="pancard" class="form-label">PAN Card <span class="text-muted">(optional)</span></label>
                        <input type="text" class="form-control text-uppercase" id="pancard" name="pancard" maxlength="10"
                               value="<?= esc(old('pancard', $user['pancard'] ?? '', false)) ?>" placeholder="ABCDE1234F">
                        <small class="text-muted">10 characters. Must be unique. Leave blank to keep the current value.</small>
                    </div>
                    <div class="mb-3">
                        <label for="aadhar" class="form-label">Aadhaar Card <span class="text-muted">(optional)</span></label>
                        <input type="text" class="form-control" id="aadhar" name="aadhar" inputmode="numeric" maxlength="12"
                               value="<?= esc(old('aadhar', $user['aadhar'] ?? '', false)) ?>" placeholder="12-digit number">
                        <small class="text-muted">12 digits. Must be unique. Leave blank to keep the current value.</small>
                    </div>
                    <div class="mb-3">
                        <label for="role_id" class="form-label">Role</label>
                        <select class="form-select" id="role_id" name="role_id" required>
                            <option value="">Select a Role</option>
                            <?php foreach ($roles as $role): ?>
                                <option value="<?= esc($role['id']) ?>" <?= old('role_id', $user['role_id'] ?? '') == $role['id'] ? 'selected' : '' ?>>
                                    <?= esc($role['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="active" <?= old('status', $user['status'] ?? '') == 'active' ? 'selected' : '' ?>>Active</option>
                            <option value="inactive" <?= old('status', $user['status'] ?? '') == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>
                    <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-primary"><?= isset($user) ? 'Update User' : 'Add User' ?></button>
                        <a href="/users" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>

<?php if (isset($user) && strtolower((string) session()->get('role_name')) === 'admin'
          && (int) $user['id'] !== (int) session()->get('user_id')): ?>
                <!-- Outside the form above: nesting forms is invalid HTML and the
                     inner one is silently dropped, so this button would have
                     submitted the edit form to the edit URL. -->
                <hr class="my-4">
                <h6 class="mb-2">Reset password</h6>
                <p class="text-muted small mb-3" style="max-width:640px;">
                    Generates a new password and emails it to
                    <strong><?= esc($user['email'] ?: 'this member') ?></strong>.
                    You will not see it &mdash; nobody but the member can. Their current password
                    keeps working until the email has been sent successfully.
                </p>
                <form method="post" action="<?= site_url('users/send-new-password') ?>" class="m-0"
                      data-confirm="Email a new password to <?= esc($user['email'] ?: 'this member') ?>?"
                      data-confirm-title="Reset password"
                      data-confirm-detail="Their existing password will stop working once the email is sent. The new one is not shown to you."
                      data-confirm-tone="warning"
                      data-confirm-ok="Generate and email">
                    <?= csrf_field() ?>
                    <input type="hidden" name="user_id" value="<?= (int) $user['id'] ?>">
                    <button type="submit" class="btn btn-outline-warning btn-sm"
                            <?= empty($user['email']) ? 'disabled title="This member has no email address on record."' : '' ?>>
                        <i class="fas fa-key me-1"></i>Generate &amp; email new password
                    </button>
                </form>
<?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>