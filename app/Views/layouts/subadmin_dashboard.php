<!-- Sub-Admin Dashboard Overview -->
<div class="row">
    <!-- Welcome Card -->
    <div class="col-12">
        <div class="modern-card card border-0 bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title text-white mb-2">Welcome back!</h5>
                        <p class="mb-0 opacity-90">You are logged in as <strong><?= esc(session()->get('role_name')) ?></strong></p>
                    </div>
                    <div>
                        <svg data-feather="briefcase" class="icon-lg text-white opacity-50"></svg>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <!-- Team Members Assigned -->
    <div class="col-xl-3 col-md-6">
        <div class="modern-card card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <span class="badge badge-soft-primary">Team</span>
                    </div>
                    <div class="icon-shape bg-primary-soft">
                        <svg data-feather="users" class="text-primary"></svg>
                    </div>
                </div>
                <h6 class="text-muted text-uppercase fs-12 fw-semibold">Team Members</h6>
                <h3 class="fw-bold mt-2"><?= (int) $subAdminTeamCount ?></h3>
                <p class="text-muted small mb-0 mt-2">
                    <i data-feather="trending-up" class="icon-xs text-success"></i>
                    Your team network
                </p>
            </div>
        </div>
    </div>

    <!-- Verified Members -->
    <div class="col-xl-3 col-md-6">
        <div class="modern-card card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <span class="badge badge-soft-success">Verified</span>
                    </div>
                    <div class="icon-shape bg-success-soft">
                        <svg data-feather="check-circle" class="text-success"></svg>
                    </div>
                </div>
                <h6 class="text-muted text-uppercase fs-12 fw-semibold">Verified Members</h6>
                <h3 class="fw-bold mt-2"><?= (int) $subAdminVerifiedCount ?></h3>
                <p class="text-muted small mb-0 mt-2">
                    <i data-feather="check" class="icon-xs text-success"></i>
                    Active verified members
                </p>
            </div>
        </div>
    </div>

    <!-- Pending Verification -->
    <div class="col-xl-3 col-md-6">
        <div class="modern-card card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <span class="badge badge-soft-warning">Pending</span>
                    </div>
                    <div class="icon-shape bg-warning-soft">
                        <svg data-feather="clock" class="text-warning"></svg>
                    </div>
                </div>
                <h6 class="text-muted text-uppercase fs-12 fw-semibold">Pending KYC</h6>
                <h3 class="fw-bold mt-2"><?= (int) $subAdminPendingCount ?></h3>
                <p class="text-muted small mb-0 mt-2">
                    <i data-feather="alert-circle" class="icon-xs text-warning"></i>
                    Awaiting verification
                </p>
            </div>
        </div>
    </div>

    <!-- Total Sales Value -->
    <div class="col-xl-3 col-md-6">
        <div class="modern-card card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <span class="badge badge-soft-info">Revenue</span>
                    </div>
                    <div class="icon-shape bg-info-soft">
                        <svg data-feather="trending-up" class="text-info"></svg>
                    </div>
                </div>
                <h6 class="text-muted text-uppercase fs-12 fw-semibold">Team Sales</h6>
                <h3 class="fw-bold mt-2"><?= $subAdminTeamSales ?></h3>
                <p class="text-muted small mb-0 mt-2">
                    <i data-feather="trending-up" class="icon-xs text-info"></i>
                    Team purchase volume
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Sub-Admin Specific Features -->
<div class="row mt-4">
    <!-- Quick Actions -->
    <div class="col-12">
        <div class="modern-card card">
            <div class="card-body">
                <h5 class="card-title mb-4">Quick Actions</h5>
                <?php
                    // Show only the sections this role may open. The routes are
                    // permission-filtered (always enforced for Company), so a button
                    // for a module the role lacks would only lead to a 403 page.
                    // Same source of truth as the sidebar: Settings -> Role Permissions.
                    $quickActions = [
                        ['user-lists',     'userlists',           'list',        'Member Lists'],
                        ['project-access', 'projects/access',     'user-check',  'Project Access'],
                        ['team-manage',    'team/direct',         'users',       'View Team'],
                        ['income-manage',  'income/directincome', 'trending-up', 'Income Details'],
                    ];
                    $allowedActions = [];
                    try {
                        $quickPermissions = new \App\Models\RolePermissionModel();
                        $quickRoleId      = (int) session()->get('role_id');
                        foreach ($quickActions as $action) {
                            if ($quickPermissions->hasPermission($quickRoleId, $action[0], 'can_view')) {
                                $allowedActions[] = $action;
                            }
                        }
                    } catch (\Throwable $e) {
                        log_message('error', '[SubAdminDashboard] Could not resolve role permissions: ' . $e->getMessage());
                    }
                ?>
                <?php if ($allowedActions === []): ?>
                    <p class="text-muted mb-0">No sections are assigned to your role yet. Please ask an administrator to assign them in Role Permissions.</p>
                <?php else: ?>
                    <div class="row g-3">
                        <?php foreach ($allowedActions as [$module, $route, $icon, $label]): ?>
                            <div class="col-md-6 col-lg-3">
                                <a href="<?= site_url($route) ?>" class="btn btn-outline-primary btn-sm w-100">
                                    <i data-feather="<?= esc($icon, 'attr') ?>" class="icon-sm me-2"></i>
                                    <?= esc($label) ?>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity (Optional) -->
<div class="row mt-4">
    <div class="col-12">
        <div class="modern-card card">
            <div class="card-body">
                <h5 class="card-title mb-4">Dashboard Information</h5>
                <div class="alert alert-info border-0" role="alert">
                    <i data-feather="info" class="icon-sm me-2"></i>
                    <strong>Sub-Admin Portal:</strong> You have restricted access to manage your assigned projects and member lists. Use the quick actions above to navigate to your specific modules.
                </div>
            </div>
        </div>
    </div>
</div>
