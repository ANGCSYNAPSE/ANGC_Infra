<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="utf-8" />
    <title>Projects | Nivara Grand</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured System To Generate Earnings" name="description" />
    <meta content="iMolecule" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <!-- <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests"> -->
    <?= view('layouts/_favicon') ?>

    <!-- plugins -->
    <link href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css')?>" rel="stylesheet" type="text/css" />
    <!-- Icons CSS -->
    <link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />

    <!-- App CSS -->
    <link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />

    <!-- Config js -->
    <script src="<?= base_url('assets/js/config.js?v=20261026');?>"></script>
    <style>
        .project-card { transition: all 0.3s ease; border: none; border-radius: 1.25rem; overflow: hidden; background: #fff; }
        .project-card:hover { transform: translateY(-10px); box-shadow: 0 1rem 3rem rgba(0,0,0,0.12) !important; }
        .img-container { height: 220px; position: relative; background: #f1f3f7; }
        .img-container img { width: 100%; height: 100%; object-fit: cover; }
        .status-badge { position: absolute; top: 1rem; right: 1rem; padding: 0.5rem 1rem; border-radius: 50rem; font-weight: 700; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px; }
        .inventory-bar { height: 8px; border-radius: 10px; background-color: #f0f0f0; overflow: hidden; }
        .price-display { font-size: 1.4rem; font-weight: 800; color: #f45d3d; }
        .btn-edit-action { background: #fbf3dd; color: #e2b84d; border: 1px solid #e2b84d; border-radius: 0.75rem; width: 45px; display: flex; align-items: center; justify-content: center; transition: 0.2s; }
        .btn-edit-action:hover { background: #e2b84d; color: #fff; }
        .btn-delete-action { background: #fdecee; color: #dc3545; border: 1px solid #f1aeb5; border-radius: 0.75rem; width: 45px; height: 100%; display: flex; align-items: center; justify-content: center; transition: 0.2s; }
        .btn-delete-action:hover { background: #dc3545; color: #fff; }

        /* ── Project status control ───────────────────────────────────────── */
        .status-block { border-top: 1px solid #eef1f6; padding: 0.9rem 1rem 1rem; background: #fafbfd; }
        .status-label { font-size: 0.65rem; font-weight: 700; letter-spacing: 0.09em; text-transform: uppercase;
                        color: #94a3b8; margin-bottom: 0.5rem; }
        .status-current { display: flex; align-items: center; gap: 0.5rem; font-size: 0.88rem;
                          font-weight: 700; color: #0f172a; margin-bottom: 0.6rem; }
        .status-dot { width: 10px; height: 10px; border-radius: 50%; flex: 0 0 auto; }
        .s-active   { background: #43a88f; } .s-disabled  { background: #94a3b8; }
        .s-sold_out { background: #dd5c7a; } .s-completed { background: #334155; }
        .status-hint { font-size: 0.72rem; color: #94a3b8; font-weight: 500; }

        /* An unmistakably clickable control — bordered, full width, with a caret */
        .status-toggle { width: 100%; display: flex; align-items: center; justify-content: space-between;
                         gap: 0.5rem; background: #fff; border: 1.5px solid #cbd5e1; border-radius: 0.7rem;
                         padding: 0.6rem 0.85rem; font-size: 0.82rem; font-weight: 700; color: #334155;
                         cursor: pointer; transition: 0.15s; }
        .status-toggle:hover { border-color: #f45d3d; color: #f45d3d; background: #f8f9ff; }
        .status-toggle::after { content: ''; border: solid currentColor; border-width: 0 2px 2px 0;
                                padding: 3px; transform: rotate(45deg); margin-top: -3px; }
        .status-menu { border: none; border-radius: 0.8rem; padding: 0.4rem;
                       box-shadow: 0 12px 34px rgba(15,23,42,0.16); min-width: 268px; }
        .status-item { display: flex; align-items: flex-start; gap: 0.6rem; width: 100%; text-align: left;
                       border: none; background: none; border-radius: 0.55rem; padding: 0.55rem 0.6rem;
                       cursor: pointer; }
        .status-item:hover { background: #f1f5f9; }
        .status-item.is-current { background: #fdeee9; }
        .status-item .ttl { font-size: 0.83rem; font-weight: 700; color: #0f172a; line-height: 1.2; }
        .status-item .sub { font-size: 0.72rem; color: #64748b; line-height: 1.35; }
        .status-item .status-dot { margin-top: 5px; }

        /* Cover image: show a clean placeholder instead of a broken-image icon */
        .img-container { display: flex; align-items: center; justify-content: center; }
        .img-container .img-fallback { color: #b9c2d0; font-size: 2.4rem; }
    </style>
</head>

<body>

    <!-- Begin page -->
    <div id="wrapper">
        <?= view('layouts/topbar'); ?>
        <div class="left-side-menu">
            <div class="h-100" data-simplebar><?= view('layouts/sidemenu'); ?><div class="clearfix"></div></div>
        </div>

        <div class="content-page">
            <div class="content">
                <div class="container-fluid">
                    <div class="row align-items-center mb-4 mt-3">
                        <div class="col-md-6">
                            <h3 class="fw-bold text-dark mb-0">Active Projects</h3>
                            <p class="text-muted">Overview of all land assets and investment portfolios.</p>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <a href="/projects/create" class="btn btn-primary rounded-pill px-4 shadow-sm fw-bold">
                                <i class="uil uil-plus me-1"></i> New Project
                            </a>
                        </div>
                    </div>

                    <?php foreach (['success' => 'success', 'error' => 'danger'] as $fk => $tone): if ($msg = session()->getFlashdata($fk)): ?>
                        <div class="alert alert-<?= $tone ?> alert-dismissible fade show" role="alert"><?= esc($msg) ?><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>
                    <?php endif; endforeach; ?>
                    <div class="row g-4">
                        <?php if(!empty($projects)): foreach($projects as $proj): 
                            $soldPercent = ($proj['total_units'] > 0) ? ($proj['units_sold'] / $proj['total_units']) * 100 : 0;
                            $imgs = is_string($proj['project_images']) ? json_decode($proj['project_images'], true) : $proj['project_images'];
                            $cover = (!empty($imgs) && is_array($imgs)) ? $imgs[0] : '';
                        ?>
                        <div class="col-xl-4 col-lg-6">
                            <div class="project-card shadow-sm border h-100 d-flex flex-column">
                                <div class="img-container">
                                    <?php if (!empty($cover)): ?>
                                        <img src="<?= esc($cover, 'attr') ?>" alt="<?= esc($proj['project_name']) ?>"
                                             onerror="this.remove();this.parentNode.insertAdjacentHTML('afterbegin','<i class=\'uil uil-image-v img-fallback\'></i>');">
                                    <?php else: ?>
                                        <i class="uil uil-image-v img-fallback"></i>
                                    <?php endif; ?>
                                    <?php
                                        // Real lifecycle state — only ACTIVE takes new purchases.
                                        $pStatus = $proj['status'] ?? 'active';
                                        $badge = [
                                            'active'    => ['bg-success', 'Active'],
                                            'disabled'  => ['bg-secondary', 'Disabled'],
                                            'sold_out'  => ['bg-danger',  'Sold Out'],
                                            'completed' => ['bg-dark',    'Completed'],
                                        ][$pStatus] ?? ['bg-secondary', ucfirst($pStatus)];
                                    ?>
                                    <span class="status-badge <?= $badge[0] ?> text-white shadow-sm">
                                        <?= esc($badge[1]) ?>
                                    </span>
                                </div>
                                <div class="card-body p-4 flex-grow-1">
                                    <h5 class="fw-bold text-dark mb-1"><?= esc($proj['project_name']) ?></h5>
                                    <p class="text-muted small mb-3"><i class="uil uil-location-point text-primary me-1"></i> <?php helper('project'); ?><?= esc(project_address($proj)) ?: 'Location TBD' ?></p>
                                    
                                    <div class="mb-4">
                                        <div class="d-flex justify-content-between mb-1">
                                            <span class="text-muted small fw-bold">SALES PROGRESS</span>
                                            <span class="text-dark small fw-bold"><?= round($soldPercent) ?>%</span>
                                        </div>
                                        <div class="inventory-bar"><div class="progress-bar bg-primary h-100" style="width: <?= $soldPercent ?>%"></div></div>
                                    </div>

                                    <div class="row g-2 text-center">
                                        <div class="col-6"><div class="p-2 bg-light rounded-3"><small class="d-block text-muted fw-bold">SIZE</small><span class="fw-bold"><?= $proj['project_size'] ?> <?= $proj['project_size_unit'] ?></span></div></div>
                                        <div class="col-6"><div class="p-2 bg-light rounded-3"><small class="d-block text-muted fw-bold">BASE PRICE</small><span class="fw-bold text-primary">₹<?= number_format($proj['unit_base_price']) ?></span></div></div>
                                    </div>
                                    <button type="button" class="pv-btn w-100 justify-content-center mt-2" data-project-value="<?= (int) $proj['id'] ?>" data-project-name="<?= esc($proj['project_name'], 'attr') ?>">
                                        <i class="bi bi-currency-rupee"></i> Approx. project value
                                    </button>
                                </div>
                                <div class="card-footer bg-white border-top p-3">
                                    <div class="d-flex gap-2">
                                        <a href="/projects/show/<?= $proj['id'] ?>" class="btn btn-primary flex-grow-1 rounded-3 fw-bold">VIEW DETAILS</a>
                                        <a href="/projects/update/<?= $proj['id'] ?>" class="btn-edit-action shadow-sm" title="Edit"><i class="uil uil-edit-alt fs-18"></i></a>
                                        <form method="post" action="<?= site_url('projects/delete/' . (int) $proj['id']) ?>" class="d-flex"
                                              data-confirm="<?= esc($proj['project_name'], 'attr') ?> will be removed everywhere: its plots, houses, price list, payment plans and member access. Only a project with no purchases can be deleted."
                                              data-confirm-title="Delete this project?"
                                              data-confirm-detail="This cannot be undone."
                                              data-confirm-tone="danger"
                                              data-confirm-ok="Delete project">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn-delete-action shadow-sm" title="Delete project" aria-label="Delete <?= esc($proj['project_name'], 'attr') ?>"><i class="uil uil-trash-alt fs-18"></i></button>
                                        </form>
                                    </div>
                                </div>

                                <!-- ── Project status ───────────────────────────────────────────
                                     Only ACTIVE accepts new purchases. Every other state still lets
                                     existing buyers see their property and pay outstanding dues. -->
                                <?php
                                    $stMeta = [
                                        'active'    => ['Active',    'Open for new purchases'],
                                        'disabled'  => ['Disabled',  'New purchases closed by admin'],
                                        'sold_out'  => ['Sold Out',  'No inventory left to sell'],
                                        'completed' => ['Completed', 'Project finished / handed over'],
                                    ];
                                    [$stName, $stDesc] = $stMeta[$pStatus] ?? ['Unknown', ''];
                                ?>
                                <div class="status-block">
                                    <div class="status-label">Project Status</div>

                                    <div class="status-current">
                                        <span class="status-dot s-<?= esc($pStatus, 'attr') ?>"></span>
                                        <span><?= esc($stName) ?></span>
                                        <?php if (!empty($proj['status_locked'])): ?>
                                            <i class="uil uil-lock text-muted" style="font-size:.85rem;"
                                               title="Set by admin — automatic sold-out will not override it"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div class="status-hint mb-2"><?= esc($stDesc) ?></div>

                                    <form method="post" action="<?= site_url('projects/setstatus') ?>"
                                          id="statusForm<?= (int) $proj['id'] ?>">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="project_id" value="<?= (int) $proj['id'] ?>">
                                        <input type="hidden" name="status" value="">

                                        <div class="dropdown">
                                            <button class="status-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                <span><i class="uil uil-exchange me-1"></i>Change status</span>
                                            </button>
                                            <ul class="dropdown-menu status-menu">
                                                <?php foreach ($stMeta as $key => [$name, $desc]): ?>
                                                    <li>
                                                        <button type="button"
                                                                class="status-item <?= $pStatus === $key ? 'is-current' : '' ?>"
                                                                data-form="statusForm<?= (int) $proj['id'] ?>"
                                                                data-status="<?= $key ?>"
                                                                data-name="<?= esc($name, 'attr') ?>"
                                                                <?= $pStatus === $key ? 'disabled' : '' ?>>
                                                            <span class="status-dot s-<?= $key ?>"></span>
                                                            <span>
                                                                <span class="ttl"><?= esc($name) ?><?= $pStatus === $key ? ' (current)' : '' ?></span>
                                                                <span class="sub d-block"><?= esc($desc) ?></span>
                                                            </span>
                                                        </button>
                                                    </li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; else: ?>
                        <div class="col-12 text-center py-5"><div class="card p-5 border-dashed rounded-4"><h4 class="text-muted">No projects found.</h4></div></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?= view('partials/project_value') ?>
            <?= view('layouts/adminfooter.php') ?>
        </div>
    </div>
    <!-- END wrapper -->

    <!-- Theme Settings -->
    <?= view('layouts/offcanvas'); ?>

    <!-- Vendor js -->

    <script src="<?=site_url("assets/js/vendor.min.js")?>"></script>
    <!-- <script src="assets/js/vendor.min.js"></script> -->


    <!-- App js -->
        <script src="<?=site_url("assets/js/app.js?v=20261026")?>"></script>
    <!-- <script src="assets/js/app.js"></script> -->
    



<script>
"use strict";
// Choosing a status from the dropdown fills the hidden field and submits.
// Confirmation spells out the consequence, because this closes/opens sales.
document.querySelectorAll('.status-item').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var form = document.getElementById(btn.dataset.form);
        if (!form) { return; }
        var name = btn.dataset.name;
        var toActive = btn.dataset.status === 'active';
        gsConfirm({
            title:   'Set status to ' + name + '?',
            message: toActive
                ? 'Buyers will be able to make new purchases on this project.'
                : 'New purchases on this project will be closed immediately.',
            detail:  toActive
                ? 'If there is no sellable inventory left, it will return to Sold Out automatically.'
                : 'Existing buyers keep their property and payment history, and can still pay outstanding dues.',
            tone:    toActive ? 'primary' : 'warning',
            okLabel: 'Set ' + name
        }).then(function (ok) {
            if (!ok) { return; }
            form.querySelector('input[name="status"]').value = btn.dataset.status;
            form.submit();
        });
    });
});
</script>

<?= view('partials/confirm_dialog') ?>
</body>


</html>