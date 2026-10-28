
 <!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="utf-8" />
    <title>Dashboard | Nivara Grand</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured System To Generate Earnings" name="description" />
    <meta content="iMolecule" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <?= view('layouts/_favicon') ?>

    <!-- plugins -->
     <link href="<?=site_url("assets/libs/flatpickr/flatpickr.min.css")?>" rel="stylesheet" type="text/css">
    <!-- <link href="assets/libs/flatpickr/flatpickr.min.css" rel="stylesheet" type="text/css" /> -->

    <!-- Icons CSS -->
     <link href="<?=site_url("assets/css/icons.min.css")?>" rel="stylesheet" type="text/css">
    <!-- <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css" /> -->

    <!-- App CSS -->
     <link href="<?=site_url("assets/css/app.min.css")?>" rel="stylesheet" type="text/css">
    <!-- <link href="assets/css/app.min.css" rel="stylesheet" type="text/css" id="app-default-stylesheet" /> -->

    <!-- Config js -->
     <!-- <link href="<?=site_url("assets/css/app.min.css")?>" rel="stylesheet" type="text/css"> -->
    <script src="<?=site_url("assets/js/config.js?v=20261026")?>"></script>
</head>

<body>

    <!-- Begin page -->
    <div id="wrapper">

        <!-- Topbar Start -->
        <?= view('layouts/topbar'); ?>
        <!-- end Topbar -->

            <!-- ========== Left Sidebar Start ========== -->
            <div class="left-side-menu">

                <div class="h-100" data-simplebar>

                    
                    <!--- Sidemenu -->
                    <?= view('layouts/sidemenu'); ?>

                    <div class="clearfix"></div>

                </div>
                <!-- Sidebar -left -->

            </div>
            <!-- Left Sidebar End -->

            <!-- ============================================================== -->
            <!-- Start Page Content here -->
            <!-- ============================================================== -->

            <div class="content-page">
                <div class="content">

                    <!-- Start Content-->
                    <div class="container-fluid">
                        
                        <!-- start page title -->
                        <style>
                            /* Phones: smaller page title, and the card header keeps title + button on one line at every width */
                            @media (max-width: 575.98px) {
                                html body .page-title-box .page-title { font-size: 1.45rem !important; }
                                html body .bank-list-head { flex-wrap: nowrap !important; gap: 8px; padding: 12px 14px !important; }
                                html body .bank-list-head h4 { font-size: clamp(.84rem, 4.1vw, 1.02rem) !important; white-space: nowrap; margin: 0; min-width: 0; }
                                html body .bank-list-head .btn { white-space: nowrap; flex: 0 0 auto; font-size: clamp(.6rem, 2.9vw, .72rem) !important; padding: 7px 11px !important; }
                            }
                        </style>
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box">
                                    <h4 class="page-title">User Banks</h4>
                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">ANGC Infra</a></li>
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                                            <li class="breadcrumb-item active">Bank Accounts</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>     
                        <!-- end page title -->  
                        <!-- Start Bank Data -->

                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white bank-list-head">
                                            <h4 class="mb-0 text-white">Bank Account List</h4>
                                            <?php
                                            $current_role_id = session()->get('role_id');
                                            $rolePermissionModel = new \App\Models\RolePermissionModel();
                                            if ($rolePermissionModel->hasPermission($current_role_id, 'userbank', 'can_create')): ?>
                                                <a href="<?=site_url("/userbank/create")?>" class="btn btn-light btn-sm">Add New Bank Account</a>
                                            <?php endif; ?>
                                        </div>
                                        <div class="card-body">
                                            <?php if (empty($bankAccounts)): ?>
                                                <div class="alert alert-info" role="alert">
                                                    No bank accounts found for your profile.
                                                </div>
                                            <?php else: ?>
                                                <style>
                                                    /* Phones: each account is a card listing every field with its label (labels come from the header row). */
                                                    @media (max-width: 767.98px) {
                                                        .bank-cards-wrap { overflow: visible !important; }
                                                        table.bank-cards thead { display: none; }
                                                        table.bank-cards, table.bank-cards tbody, table.bank-cards tr, table.bank-cards td { display: block; width: 100%; }
                                                        table.bank-cards { background: transparent !important; --bs-table-bg: transparent; --bs-table-striped-bg: transparent; --bs-table-accent-bg: transparent; --bs-table-hover-bg: transparent; }
                                                        table.bank-cards tr, table.bank-cards tbody tr:nth-of-type(odd), table.bank-cards tbody tr:hover { border: 1px solid #e5e7eb; border-radius: 14px; padding: 8px 14px; margin-bottom: 12px; background: #fff !important; }
                                                        table.bank-cards td { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 7px 0 !important; border: 0 !important; border-bottom: 1px dashed #eef0f3 !important; white-space: normal !important; text-align: right; box-shadow: none !important; background: transparent !important; word-break: break-word; }
                                                        table.bank-cards td:last-child { border-bottom: 0 !important; flex-wrap: wrap; row-gap: 6px; }
                                                        table.bank-cards td::before { content: attr(data-label); flex: 0 0 auto; text-align: left; font-size: .74rem; font-weight: 600; color: #64748b; }
                                                    }
                                                </style>
                                                <div class="table-responsive bank-cards-wrap">
                                                    <table class="table table-striped table-hover nowrap w-100 bank-cards">
                                                        <thead>
                                                            <tr>
                                                                <th>ID</th>
                                                                <?php if ($userRoleName === 'Admin'): ?>
                                                                <th>Account Owner</th>
                                                                <th>Owner Contact</th>
                                                                <?php endif; ?>
                                                                <th>Bank Name</th>
                                                                <th>Branch</th>
                                                                <th>IFSC</th>
                                                                <th>Account Name</th>
                                                                <th>Account Number</th>
                                                                <th>Default</th>
                                                                <th>Status</th>
                                                                <th>Verification</th>
                                                                <th>Actions</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach ($bankAccounts as $account): ?>
                                                                <?php
                                                                    $isAdmin = $userRoleName === 'Admin';
                                                                    $isOwner = (int) $account['id_user'] === (int) session()->get('user_id');
                                                                    $isDisabled = (int) ($account['is_disabled'] ?? 0) === 1;
                                                                    $isBankVerified = (int) ($account['is_verified'] ?? 0) === 1;
                                                                ?>
                                                                <tr>
                                                                    <td><?= esc($account['id_bank']) ?></td>
                                                                    <?php if ($userRoleName === 'Admin'): ?>
                                                                    <td>
                                                                        <strong><?= esc(trim(($account['owner_first_name'] ?? '') . ' ' . ($account['owner_last_name'] ?? ''))) ?></strong>
                                                                        <div class="text-muted small">User #<?= esc($account['id_user']) ?></div>
                                                                    </td>
                                                                    <td>
                                                                        <div><?= esc($account['owner_email'] ?? '—') ?></div>
                                                                        <div class="text-muted small"><?= esc($account['owner_mobile'] ?? '—') ?></div>
                                                                    </td>
                                                                    <?php endif; ?>
                                                                    <td><?= esc($account['bankname']) ?></td>
                                                                    <td><?= esc($account['bankbranch']) ?></td>
                                                                    <td><?= esc($account['bankifsc']) ?></td>
                                                                    <td><?= esc($account['accountname']) ?></td>
                                                                    <td><?= esc($account['accountnumber']) ?></td>
                                                                    <td>
                                                                        <span class="badge bg-<?= (!$isDisabled && $account['default'] == 0 ? 'success' : 'secondary') ?>">
                                                                            <?= (!$isDisabled && $account['default'] == 0 ? 'Default' : 'Other') ?>
                                                                        </span>
                                                                    </td>
                                                                    <td>
                                                                        <span class="badge bg-<?= $isDisabled ? 'warning text-dark' : 'success' ?>">
                                                                            <?= $isDisabled ? 'Disabled' : 'Active' ?>
                                                                        </span>
                                                                    </td>
                                                                    <td class="js-bank-verif" data-bank-id="<?= (int) $account['id_bank'] ?>" data-key="<?= $isDisabled ? 'd' : ($isBankVerified ? 'v' : 'u') ?>">
                                                                        <?php if ($isDisabled): ?>
                                                                            <span class="badge bg-secondary">Not available</span>
                                                                        <?php elseif ($isBankVerified): ?>
                                                                            <span class="badge bg-success">Verified</span>
                                                                        <?php else: ?>
                                                                            <span class="badge bg-warning text-dark">Under verification</span>
                                                                        <?php endif; ?>
                                                                    </td>
                                                                    <td>
                                                                        <?php if (! $isDisabled && $rolePermissionModel->hasPermission($current_role_id, 'userbank', 'can_edit')): ?>
                                                                            <?php if (esc($account['default']) == '0'): ?>
                                                                                <button href="javascript:void(0);" class="btn btn-sm btn-success me-1" disabled>Default</button>
                                                                            <?php else: ?>  
                                                                                <form action="/userbank/updbankdefault/<?= esc($account['id_bank']) ?>" method="post" class="d-inline" data-confirm="Are you sure you want to change default bank account?" data-confirm-title="Change default" data-confirm-tone="warning" data-confirm-ok="Set default">
                                                                                    <?= csrf_field() ?>
                                                                                    <input type="hidden" name="_method" value="PUT">
                                                                                    <input type="hidden" name="bank" value="<?= esc($account['bankname']) ?>">
                                                                                    <input type="hidden" name="default" id="default-<?= esc($account['id_bank']) ?>" value="<?= esc($account['id_bank']) ?>">
                                                                                    <button type="submit" class="btn btn-sm btn-info">Set As Default</button>
                                                                                </form>
                                                                                <!--a href="/userbank/update/<?= esc($account['id_bank']) ?>" data-id="<?= esc($account['id_bank']) ?>" class="btn btn-sm btn-info me-1">Set As Default</a-->
                                                                            <?php endif; ?>  
                                                                        <?php endif; ?>
                                                                        <?php if ($isAdmin && $isDisabled): ?>
                                                                            <form action="<?= site_url('userbank/enable/' . $account['id_bank']) ?>" method="post" class="d-inline" data-confirm="Enable <?= esc($account['bankname']) ?> (A/C ****<?= esc(substr((string) $account['accountnumber'], -4)) ?>) for this member?" data-confirm-title="Enable bank account" data-confirm-tone="warning" data-confirm-ok="Enable">
                                                                                <?= csrf_field() ?>
                                                                                <input type="hidden" name="_method" value="PUT">
                                                                                <button type="submit" class="btn btn-sm btn-success">Enable</button>
                                                                            </form>
                                                                        <?php elseif ($isOwner && ! $isDisabled): ?>
                                                                            <form action="<?= site_url('userbank/disable/' . $account['id_bank']) ?>" method="post" class="d-inline" data-confirm="Disable <?= esc($account['bankname']) ?> (A/C ****<?= esc(substr((string) $account['accountnumber'], -4)) ?>)? It will remain on file and only an administrator can enable it again." data-confirm-title="Disable bank account" data-confirm-tone="warning" data-confirm-ok="Disable">
                                                                                <?= csrf_field() ?>
                                                                                <input type="hidden" name="_method" value="PUT">
                                                                                <button type="submit" class="btn btn-sm btn-warning">Disable</button>
                                                                            </form>
                                                                        <?php elseif ($isDisabled): ?>
                                                                            <span class="text-muted small">Admin approval required</span>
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

                        <!-- End Bank Data -->
                        
                    </div> <!-- container -->

                </div> <!-- content -->

                <!-- Footer -->
                <?= view('layouts/footer.php') ?>

            </div>

            <!-- ============================================================== -->
            <!-- End Page content -->
            <!-- ============================================================== -->


        </div>
        <!-- END wrapper -->

        <!--  Settings -->
        <div class="offcanvas offcanvas-end" tabindex="-1" id="-settings-offcanvas" style="width: 260px;">
            <div class="px-3 m-0 py-2 text-uppercase bg-light offcanvas-header">
                <h6 class="fw-medium d-block mb-0"> Settings</h6>

                <button type="button" class="btn-close fs-14" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>

            <div class="offcanvas-body" data-simplebar style="height: calc(100% - 50px);">

                <div class="alert alert-warning" role="alert">
                    <strong>Customize </strong> the overall color scheme, sidebar menu, etc.
                </div>

                <h6 class="fw-medium mt-4 mb-2 pb-1">Color Scheme</h6>
                <div class="form-switch d-flex align-items-center gap-1 mb-1">
                    <input type="checkbox" class="form-check-input mt-0" name="color-scheme-mode" value="light" id="light-mode-check" checked />
                    <label class="form-check-label" for="light-mode-check">Light Mode</label>
                </div>

                <div class="form-switch d-flex align-items-center gap-1 mb-1">
                    <input type="checkbox" class="form-check-input mt-0" name="color-scheme-mode" value="dark" id="dark-mode-check" />
                    <label class="form-check-label" for="dark-mode-check">Dark Mode</label>
                </div>

                <!-- Width -->
                <h6 class="fw-medium mt-4 mb-2 pb-1">Width</h6>
                <div class="form-switch d-flex align-items-center gap-1 mb-1">
                    <input type="checkbox" class="form-check-input mt-0" name="layout-width" value="fluid" id="fluid-check" checked />
                    <label class="form-check-label" for="fluid-check">Fluid</label>
                </div>
                <div class="form-switch d-flex align-items-center gap-1 mb-1">
                    <input type="checkbox" class="form-check-input mt-0" name="layout-width" value="boxed" id="boxed-check" />
                    <label class="form-check-label" for="boxed-check">Boxed</label>
                </div>

                <!-- Menu positions -->
                <h6 class="fw-medium mt-4 mb-2 pb-1">Menu Position</h6>

                <div class="form-switch d-flex align-items-center gap-1 mb-1">
                    <input type="checkbox" class="form-check-input mt-0" name="menu-position" value="fixed" id="fixed-check" checked />
                    <label class="form-check-label" for="fixed-check">Fixed</label>
                </div>

                <div class="form-switch d-flex align-items-center gap-1 mb-1">
                    <input type="checkbox" class="form-check-input mt-0" name="menu-position" value="scrollable" id="scrollable-check" />
                    <label class="form-check-label" for="scrollable-check">Scrollable</label>
                </div>

                <!-- Left Sidebar-->
                <h6 class="fw-medium mt-4 mb-2 pb-1">Menu Color</h6>

                <div class="form-switch d-flex align-items-center gap-1 mb-1">
                    <input type="checkbox" class="form-check-input mt-0" name="menu-color" value="light" id="light-check" checked />
                    <label class="form-check-label" for="light-check">Light</label>
                </div>

                <div class="form-switch d-flex align-items-center gap-1 mb-1">
                    <input type="checkbox" class="form-check-input mt-0" name="menu-color" value="dark" id="dark-check" />
                    <label class="form-check-label" for="dark-check">Dark</label>
                </div>

                <!-- <div class="form-switch d-flex align-items-center gap-1 mb-1">
                    <input type="checkbox" class="form-check-input mt-0" name="menu-color" value="brand" id="brand-check" />
                    <label class="form-check-label" for="brand-check">Brand</label>
                </div> -->

                <!-- size -->
                <div id="sidebarSize">
                    <h6 class="fw-medium mt-4 mb-2 pb-1">Left Sidebar Size</h6>

                    <div class="form-switch d-flex align-items-center gap-1 mb-1">
                        <input type="checkbox" class="form-check-input mt-0" name="leftsidebar-size" value="default" id="default-size-check" checked />
                        <label class="form-check-label" for="default-size-check">Default</label>
                    </div>

                    <div class="form-switch d-flex align-items-center gap-1 mb-1">
                        <input type="checkbox" class="form-check-input mt-0" name="leftsidebar-size" value="condensed" id="condensed-check" />
                        <label class="form-check-label" for="condensed-check">Condensed <small>(Extra Small size)</small></label>
                    </div>

                    <div class="form-switch d-flex align-items-center gap-1 mb-1">
                        <input type="checkbox" class="form-check-input mt-0" name="leftsidebar-size" value="compact" id="compact-check" />
                        <label class="form-check-label" for="compact-check">Compact <small>(Small size)</small></label>
                    </div>
                </div>

                <!-- User info -->
                <div id="sidebarUser">
                    <h6 class="fw-medium mt-4 mb-2 pb-1">Sidebar User Info</h6>

                    <div class="form-switch d-flex align-items-center gap-1 mb-1">
                        <input type="checkbox" class="form-check-input mt-0" name="leftsidebar-user" value="fixed" id="sidebaruser-check" />
                        <label class="form-check-label" for="sidebaruser-check">Enable</label>
                    </div>
                </div>


                <!-- Topbar -->
                <h6 class="fw-medium mt-4 mb-2 pb-1">Topbar</h6>

                <div class="form-switch d-flex align-items-center gap-1 mb-1">
                    <input type="checkbox" class="form-check-input mt-0" name="topbar-color" value="dark" id="darktopbar-check" checked />
                    <label class="form-check-label" for="darktopbar-check">Dark</label>
                </div>

                <div class="form-switch d-flex align-items-center gap-1 mb-1">
                    <input type="checkbox" class="form-check-input mt-0" name="topbar-color" value="light" id="lighttopbar-check" />
                    <label class="form-check-label" for="lighttopbar-check">Light</label>
                </div>

                <div class="form-switch d-flex align-items-center gap-1 mb-1">
                    <input type="checkbox" class="form-check-input mt-0" name="topbar-color" value="brand" id="brandtopbar-check" />
                    <label class="form-check-label" for="brandtopbar-check">Brand</label>
                </div>
            </div>


            

        </div>

        <!-- Vendor js -->

        <script src="<?=site_url("assets/js/vendor.min.js")?>"></script>
        <!-- <script src="assets/js/vendor.min.js"></script> -->

        <!-- App js -->
         <script src="<?=site_url("assets/js/app.js?v=20261026")?>"></script>
        <script>
        // Card view on phones labels each value with its column name.
        document.querySelectorAll('table.bank-cards').forEach(function (t) {
            var heads = Array.prototype.map.call(t.querySelectorAll('thead th'), function (th) { return th.textContent.trim(); });
            t.querySelectorAll('tbody tr').forEach(function (tr) {
                Array.prototype.forEach.call(tr.children, function (td, i) { td.setAttribute('data-label', heads[i] || ''); });
            });
        });
        // Keep each account's Verification badge current without a page reload.
        (function () {
            var cells = document.querySelectorAll('.js-bank-verif');
            if (!cells.length) return;
            var url = '<?= site_url('userbank/statuses') ?>';
            var busy = false;
            function badge(d) {
                if (d.disabled) return '<span class="badge bg-secondary">Not available</span>';
                if (d.verified) return '<span class="badge bg-success">Verified</span>';
                return '<span class="badge bg-warning text-dark">Under verification</span>';
            }
            function check() {
                if (busy || document.hidden) return;
                busy = true;
                fetch(url, { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } })
                    .then(function (r) { return r.ok ? r.json() : null; })
                    .then(function (j) {
                        if (!j || !j.banks) return;
                        var reload = false;
                        cells.forEach(function (td) {
                            var d = j.banks[td.getAttribute('data-bank-id')];
                            if (!d) return;
                            var key = d.disabled ? 'd' : (d.verified ? 'v' : 'u');
                            var was = td.getAttribute('data-key');
                            if (key === was) return;
                            // Enabling/disabling also changes the action buttons, so reload for that.
                            if (key === 'd' || was === 'd') { reload = true; return; }
                            td.innerHTML = badge(d);
                            td.setAttribute('data-key', key);
                        });
                        if (reload) location.reload();
                    })
                    .catch(function () {})
                    .finally(function () { busy = false; });
            }
            setInterval(check, 8000);
            document.addEventListener('visibilitychange', function () { if (!document.hidden) check(); });
            window.addEventListener('focus', check);
        })();
        </script>

        <!-- <script src="assets/js/app.js"></script> -->
        
    </body>

</html>
