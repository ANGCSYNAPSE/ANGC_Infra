<?= view('layouts/header'); ?>
    <link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
    <script src="<?= base_url('assets/js/config.js?v=20261026');?>"></script>
</head>
<body>
    <div id="wrapper">
        <?= view('layouts/topbar'); ?>
        <div class="left-side-menu">
            <div class="h-100" data-simplebar>
                <?= view('layouts/sidemenu'); ?>
                <div class="clearfix"></div>
            </div>
        </div>

        <div class="content-page">
            <div class="content">
                <?= view('layouts/settingshead', [
                        'heroTitle'     => 'Company Users',
                        'heroSub'       => 'Create operational staff — Accounts, Verifier, Withdrawal, Registry, Company',
                        'activeSetting' => 'companyusers',
                ]) ?>

                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <h4 class="page-title">Create Company User</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">ANGC Infra</a></li>
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Settings</a></li>
                                        <li class="breadcrumb-item active">Company Users</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php if (session('success')): ?>
                        <div class="alert alert-success shadow-sm mb-3 font-weight-semibold"><?= session('success') /* may contain safe esc()'d markup */ ?></div>
                    <?php endif; ?>
                    <?php if (session('error')): ?>
                        <div class="alert alert-danger shadow-sm mb-3 font-weight-semibold"><?= esc(session('error')) ?></div>
                    <?php endif; ?>
                    <?php if (session('errors')): ?>
                        <div class="alert alert-danger shadow-sm mb-3">
                            <ul class="mb-0">
                                <?php foreach ((array) session('errors') as $err): ?>
                                    <li><?= esc($err) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <div class="row">
                        <!-- ── Create form ── -->
                        <div class="col-xl-5">
                            <div class="card shadow-sm border-0 mb-4">
                                <div class="card-header bg-secondary text-white fw-bold py-2">
                                    <i class="uil <?= !empty($editingUser) ? 'uil-pen' : 'uil-user-plus' ?> me-1"></i>
                                    <?= !empty($editingUser) ? 'Edit Company User' : 'New Company User' ?>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted" style="font-size:.82rem;">
                                        Company users are operational staff (like admin): they have <strong>no referral link, no sponsor, no downline and never earn income</strong>. They sign in via the <strong>admin login</strong>.
                                    </p>
                                    <?php $isEditing = !empty($editingUser); ?>
                                    <form action="<?= $isEditing ? site_url('settings/company-users/' . (int) $editingUser['id'] . '/update') : site_url('settings/company-users/create') ?>" method="post" autocomplete="off">
                                        <?= csrf_field() ?>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold">First Name <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="first_name" value="<?= esc(old('first_name') ?: ($editingUser['first_name'] ?? '')) ?>" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold">Last Name</label>
                                                <input type="text" class="form-control" name="last_name" value="<?= esc(old('last_name') ?: ($editingUser['last_name'] ?? '')) ?>">
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                                            <input type="email" class="form-control" name="email" value="<?= esc(old('email') ?: ($editingUser['email'] ?? '')) ?>" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Mobile <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="mobile" value="<?= esc(old('mobile') ?: ($editingUser['mobile'] ?? '')) ?>" maxlength="11" placeholder="10-digit mobile" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Password <?= $isEditing ? '<span class="text-muted">(leave empty to keep current password)</span>' : '<span class="text-danger">*</span>' ?></label>
                                            <input type="password" class="form-control" name="password" minlength="6" placeholder="<?= $isEditing ? 'Leave empty to keep current password' : 'Min 6 characters' ?>" <?= $isEditing ? '' : 'required' ?>>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Company User Type / Role <span class="text-danger">*</span></label>
                                            <select class="form-select" name="user_type" required>
                                                <option value="">— Select a role —</option>
                                                <?php foreach ($staffTypes as $key => $t): ?>
                                                    <?php $selectedType = old('user_type') ?: (($editingUser['role_id'] ?? null) == $t['role_id'] && ($editingUser['verified'] ?? null) == $t['verified'] ? $key : ''); ?>
                                                    <option value="<?= esc($key) ?>" <?= $selectedType === $key ? 'selected' : '' ?>><?= esc($t['label']) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <small class="text-muted">Each user holds exactly one role. Create another account for a second duty.</small>
                                        </div>

                                        <button type="submit" class="btn btn-success btn-sm shadow-sm">
                                            <i class="uil <?= $isEditing ? 'uil-save' : 'uil-user-plus' ?> me-1"></i> <?= $isEditing ? 'Save Changes' : 'Create Company User' ?>
                                        </button>
                                        <?php if ($isEditing): ?>
                                            <a href="<?= site_url('settings/company-users/new') ?>" class="btn btn-light btn-sm ms-1">Cancel</a>
                                        <?php endif; ?>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- ── Existing staff list ── -->
                        <div class="col-xl-7">
                            <div class="card shadow-sm border-0 mb-4">
                                <div class="card-header bg-secondary text-white fw-bold py-2">
                                    <i class="uil uil-users-alt me-1"></i> Existing Company Users
                                    <span class="badge bg-light text-dark float-end"><?= count($staffUsers) ?></span>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover table-sm mb-0 align-middle">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Name</th>
                                                    <th>Email</th>
                                                    <th>Mobile</th>
                                                    <th>Role</th>
                                                    <th>Status</th>
                                                    <th class="text-end">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (empty($staffUsers)): ?>
                                                    <tr><td colspan="7" class="text-center text-muted py-3">No company users yet.</td></tr>
                                                <?php else: foreach ($staffUsers as $u): ?>
                                                    <tr>
                                                        <td><?= (int) $u['id'] ?></td>
                                                        <td><?= esc(trim($u['first_name'] . ' ' . $u['last_name'])) ?></td>
                                                        <td><?= esc($u['email']) ?></td>
                                                        <td><?= esc($u['mobile']) ?></td>
                                                        <td><span class="badge bg-info"><?= esc($u['role_name'] ?? '—') ?></span></td>
                                                        <td>
                                                            <?php if (($u['status'] ?? '') === 'active'): ?>
                                                                <span class="badge bg-success">Active</span>
                                                            <?php else: ?>
                                                                <span class="badge bg-secondary"><?= esc(ucfirst($u['status'] ?? 'inactive')) ?></span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td class="text-end text-nowrap">
                                                            <?php if (strtolower((string) ($u['role_name'] ?? '')) === 'admin'): ?>
                                                                <span class="text-muted small">Protected</span>
                                                            <?php else: ?>
                                                                <a href="<?= site_url('settings/company-users/' . (int) $u['id'] . '/edit') ?>" class="btn btn-outline-primary btn-sm" title="Edit company user">
                                                                    <i class="uil uil-pen"></i> Edit
                                                                </a>
                                                                <form action="<?= site_url('settings/company-users/' . (int) $u['id'] . '/delete') ?>" method="post" class="d-inline" onsubmit="return confirm('Delete this company user? Their account will no longer be able to sign in.');">
                                                                    <?= csrf_field() ?>
                                                                    <button type="submit" class="btn btn-outline-danger btn-sm ms-1" title="Delete company user">
                                                                        <i class="uil uil-trash-alt"></i> Delete
                                                                    </button>
                                                                </form>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                <?= view('layouts/settingsfoot') ?>
            </div>
            <?= view('layouts/footer.php') ?>
        </div>
    </div>

    <!-- Vendor js -->
    <script src="<?=site_url("assets/js/vendor.min.js")?>"></script>
    <script src="<?=site_url("assets/js/app.js?v=20261026")?>"></script>
</body>
</html>
