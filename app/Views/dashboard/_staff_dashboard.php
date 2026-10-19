<?php
/**
 * Staff (AccountsA/B, KYC, Withdrawal, Registry, configurable roles) dashboard.
 * Data: DashboardController::staffDashboard(). Shows only what this staff
 * member handled themselves — never the all-members queues an admin sees.
 */
$sd   = $staffDashboard ?? ['links' => [], 'work' => []];
$work = $sd['work'] ?? ['title' => '', 'columns' => [], 'rows' => [], 'stats' => [], 'empty' => ''];
?>
<div class="row">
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

<?php if (! empty($work['stats'])): ?>
<div class="row mt-4">
    <?php foreach ($work['stats'] as [$label, $value]): ?>
        <div class="col-xl-3 col-md-4 col-sm-6">
            <div class="modern-card card">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase fs-12 fw-semibold mb-1"><?= esc($label) ?></h6>
                    <h3 class="fw-bold mb-0"><?= esc($value) ?></h3>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<div class="row mt-4">
    <div class="col-12">
        <div class="modern-card card">
            <div class="card-body">
                <h5 class="card-title mb-4">Quick Actions</h5>
                <?php if (empty($sd['links'])): ?>
                    <p class="text-muted mb-0">No sections are assigned to your role yet. Please ask an administrator to assign them in Role Permissions.</p>
                <?php else: ?>
                    <div class="row g-3">
                        <?php foreach ($sd['links'] as [$route, $icon, $label]): ?>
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

<?php if (! empty($work['columns'])): ?>
<div class="row mt-4">
    <div class="col-12">
        <div class="modern-card card">
            <div class="card-body">
                <h5 class="card-title mb-1"><?= esc($work['title']) ?></h5>
                <p class="text-muted small mb-3">Your most recent 25. Only items you handled are listed here.</p>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <?php foreach ($work['columns'] as $col): ?>
                                    <th class="text-nowrap"><?= esc($col) ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($work['rows'])): ?>
                                <tr><td colspan="<?= count($work['columns']) ?>" class="text-center text-muted py-4"><?= esc($work['empty']) ?></td></tr>
                            <?php else: foreach ($work['rows'] as $row): ?>
                                <tr>
                                    <?php foreach ($row as $cell): ?>
                                        <td><?= esc($cell) ?></td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
