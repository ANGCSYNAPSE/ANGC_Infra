<!DOCTYPE html>
<html lang="en">
    
<head>
        <meta charset="utf-8" />
        <title>Starter | Nivara Grand - Responsive Admin Dashboard Template</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="A fully featured System To Generate Earnings" name="description" />
        <meta content="Nivara Grand" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <?= view('layouts/_favicon') ?>

		<!-- Icons CSS -->
		<link href="<?=site_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />
        <!-- Plugins css -->
        <link href="<?= base_url('assets/libs/select2/css/select2.min.css') ?>" rel="stylesheet" type="text/css" />
        
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

		<!-- App CSS -->
		<link href="<?=site_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />

		<!-- Config js -->
		<script src="<?=site_url('assets/js/config.js?v=20261026')?>"></script>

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
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box">
                                    <h4 class="page-title"> Credit Note Management</h4>
                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">ANGC Infra</a></li>
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                                            <li class="breadcrumb-item active">Manage Project  Credit Notes</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>     
                        <!-- end page title -->  
                            <?php 
                                $coupon = $coupon ?? [];
                                $isEdit = isset($coupon['id']);
                                // echo $isEdit;
                                $formAction = $isEdit ? 'coupons/update/' . $coupon['id'] : 'coupons/store';
                                $readonly = $isEdit ? 'readonly' : '';
                                $isReissue = $isEdit && (int) ($coupon['times_used'] ?? 0) > 0;
                            ?>

                            <div class="container mt-5">
                                <div class="card shadow-lg">
                                    <div class="card-header bg-primary text-white">
                                        <h3 class="mb-0"><?= esc($title) ?></h3>
                                    </div>
                                    <div class="card-body">
                                        
                                        <?= view('layouts/_alerts') ?> <form action="<?= base_url($formAction) ?>" method="post">
                                            <?= csrf_field() ?>

                                            <?php $isEdit = isset($coupon['id']); ?>

                                            <?php if (!$isEdit): ?>
                                            <!-- ── LIVE USER SEARCH (Create mode only) ── -->
                                            <div class="row mb-3">
                                                <div class="col-12">
                                                    <label class="form-label fw-bold">Search User <span class="text-danger">*</span></label>
                                                    <div class="input-group">
                                                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                                                        <input type="text" class="form-control" id="userSearchInput"
                                                            placeholder="Type name, email or user code…" autocomplete="off">
                                                        <button type="button" class="btn btn-outline-secondary" id="userSearchClear" title="Clear selection" style="display:none;">
                                                            <i class="bi bi-x-lg"></i>
                                                        </button>
                                                    </div>
                                                    <!-- Dropdown results -->
                                                    <div id="userSearchResults" class="list-group shadow-sm mt-1" style="display:none;position:absolute;z-index:1050;width:calc(100% - 30px);max-height:260px;overflow-y:auto;"></div>
                                                    <!-- Eligibility alert -->
                                                    <div id="userEligibilityAlert" class="mt-2" style="display:none;"></div>
                                                    <small class="text-muted">Start typing to search — ref_code and name will auto-fill below.</small>
                                                </div>
                                            </div>
                                            <!-- Hidden user_id sent to backend -->
                                            <input type="hidden" id="user_id" name="user_id" value="<?= set_value('user_id', $coupon['user_id'] ?? 0) ?>">
                                            <?php else: ?>
                                            <input type="hidden" id="user_id" name="user_id" value="<?= esc($coupon['user_id'] ?? 0) ?>">
                                            <?php endif; ?>

                                            <?php
                                                // A credit note may be tied to one project or left open to all.
                                                // The unit value quoted below is the LIVE price of the chosen
                                                // project, so changing this re-prices the note.
                                                $projects          = $projects          ?? [];
                                                $selectedProjectId = $selectedProjectId ?? null;
                                            ?>
                                            <?php if (count($projects) > 1): ?>
                                            <div class="row mb-3">
                                                <div class="col-md-4">
                                                    <label for="project_id" class="form-label">Project</label>
                                                    <select class="form-select" id="project_id" name="project_id" <?php echo $readonly; ?>>
                                                        <option value="">Any project (no restriction)</option>
                                                        <?php foreach ($projects as $prj): ?>
                                                            <option value="<?= (int) $prj['id'] ?>"
                                                                <?= (string) set_value('project_id', (string) ($coupon['project_id'] ?? $selectedProjectId)) === (string) $prj['id'] ? 'selected' : '' ?>>
                                                                <?= esc($prj['project_name']) ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                    <small>Used to attribute and filter the note. Redemption is still by code.</small>
                                                </div>
                                            </div>
                                            <?php else: ?>
                                                <input type="hidden" name="project_id" value="<?= esc((string) ($coupon['project_id'] ?? $selectedProjectId ?? '')) ?>">
                                            <?php endif; ?>

                                            <div class="row mb-3">
                                                <div class="col-md-4">
                                                    <label for="code" class="form-label"> Credit Note Code <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" id="code" name="code" 
                                                        value="<?= set_value('code', $coupon['code'] ?? $last_code) ?>" minlength=12 maxlength=12 required <?php echo $readonly; ?>>
                                                    <?php if (session('errors.code')): ?><div class="text-danger small"><?= session('errors.code') ?></div><?php endif; ?>
                                                    <small>Must be 12 Characters Long. (suggest to use user's name)</small>
                                                </div>
                                                <div class="col-md-4">
                                                    <label for="ref_code" class="form-label">User Code</label>
                                                    <input type="text" class="form-control" id="ref_code" name="ref_code" minlength=16 maxlength=16 required
                                                        value="<?= set_value('ref_code', $coupon['ref_code'] ?? '') ?>"
                                                        onkeypress="return isNumberKey(event)"
                                                        <?php echo $readonly; ?>
                                                        <?= !$isEdit ? 'readonly' : '' ?>>
                                                    <?php if (session('errors.ref_code')): ?><div class="text-danger small"><?= session('errors.ref_code') ?></div><?php endif; ?>
                                                    <small>Auto-filled from user search. Must be 16 digits.</small>
                                                </div>
                                                <div class="col-md-4">
                                                    <label for="description" class="form-label">User Name</label>
                                                    <input type="text" class="form-control" id="description" name="description" minlength=3 maxlength=100
                                                        value="<?= set_value('description', $coupon['description'] ?? '') ?>"
                                                        <?= !$isEdit ? 'readonly' : '' ?>>
                                                    <small class="text-muted">Auto-filled from user search.</small>
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col-md-4">
                                                    <label for="type" class="form-label">Discount Type <span class="text-danger">*</span></label>
                                                    <select class="form-select" id="type" name="type" required>
                                                        <?php $type = set_value('type', $coupon['type'] ?? ''); ?>
                                                        <option value="fixed" <?= $type == 'fixed' ? 'selected' : '' ?>>Fixed Amount (₹)</option>
                                                        <!-- <option value="percent" <?= $type == 'percent' ? 'selected' : '' ?>>Percentage (%)</option> -->
                                                    </select>
                                                    <?php if (session('errors.type')): ?><div class="text-danger small"><?= session('errors.type') ?></div><?php endif; ?>
                                                </div>
                                                <div class="col-md-4">
                                                    <label for="value" class="form-label">Value <span class="text-danger">*</span></label>
                                                    <input type="number" step="0.01" min="1" class="form-control" id="value" name="value"
                                                        value="<?= set_value('value', $coupon['value'] ?? '') ?>" required <?= $isReissue ? 'readonly' : '' ?>>
                                                    <?php if (session('errors.value')): ?><div class="text-danger small"><?= session('errors.value') ?></div><?php endif; ?>
                                                        <small>Current Unit Value is Rs. <?= $current_unit_price; ?></small>
                                                </div>
                                                <div class="col-md-4">
                                                    <label for="min_purchase" class="form-label">Min. Purchase (₹)</label>
                                                    <input type="number" step="0.01" min="0" class="form-control" id="min_purchase" name="min_purchase"
                                                        value="<?= set_value('min_purchase', $coupon['min_purchase'] ?? 0.00) ?>" <?= $isReissue ? 'readonly' : '' ?>>
                                                    <?php if (session('errors.min_purchase')): ?><div class="text-danger small"><?= session('errors.min_purchase') ?></div><?php endif; ?>
                                                </div>
                                            </div>

                                            <div class="row mb-4">
                                                <div class="col-md-4">
                                                    <label for="usage_limit" class="form-label">Usage</label>
                                                    <input type="text" class="form-control" id="usage_limit_display" value="1 — single use" readonly>
                                                    <input type="hidden" name="usage_limit" value="1">
                                                    <small class="text-muted">A credit note can be used for one purchase only. For another purchase, issue a new credit note.</small>
                                                    <?php if (session('errors.usage_limit')): ?><div class="text-danger small"><?= session('errors.usage_limit') ?></div><?php endif; ?>
                                                </div>
                                                <div class="col-md-4">
                                                    <label for="expires_at" class="form-label">Expiry Date (Optional)</label>
                                                    <?php 
                                                        // 1. Safely retrieve the date, defaulting to null if key doesn't exist
                                                        $expiry_date_val = $coupon['expires_at'] ?? null;
                                                        
                                                        // 2. Format the date only if it exists
                                                        $formatted_date = $expiry_date_val ? date('Y-m-d\TH:i', strtotime($expiry_date_val)) : '';
                                                    ?>
                                                    <input type="datetime-local" class="form-control" id="expires_at" name="expires_at" 
                                                        value="<?= set_value('expires_at', $formatted_date) ?>">
                                                    <?php if (session('errors.expires_at')): ?><div class="text-danger small"><?= session('errors.expires_at') ?></div><?php endif; ?>
                                                </div>
                                                <div class="col-md-4 d-flex align-items-center pt-4">
                                                    <div class="form-check form-switch">
                                                        <?php $isActive = set_value('is_active', $coupon['is_active'] ?? 1); ?>
                                                        <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" <?= $isActive ? 'checked' : '' ?>>
                                                        <label class="form-check-label" for="is_active"> Credit Note is Active</label>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="d-flex justify-content-between">
                                                <a href="<?= base_url('coupons') ?>" class="btn btn-secondary">
                                                    <i class="bi bi-arrow-left"></i> Back to List
                                                </a>
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="bi bi-floppy"></i> <?= $isEdit ? 'Update Credit Note' : 'Create Credit Note' ?>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        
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

        <!-- Theme Settings -->
        <div class="offcanvas offcanvas-end" tabindex="-1" id="theme-settings-offcanvas" style="width: 260px;">
            <div class="px-3 m-0 py-2 text-uppercase bg-light offcanvas-header">
                <h6 class="fw-medium d-block mb-0">Theme Settings</h6>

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


            <div class="d-flex flex-column gap-2 px-3 py-2 offcanvas-header border-top border-dashed">

                <button class="btn btn-primary w-100" id="resetBtn">Reset to Default</button>

                <a href="https://1.envato.market/GSIPL_admin" class="btn btn-danger w-100" target="_blank">
                    <i class="mdi mdi-basket me-1"></i> Purchase Now
                </a>
            </div>

        </div>

        <!-- Vendor js -->
        <script src="<?=site_url('assets/js/vendor.min.js')?>"></script>
        <script src="<?=site_url('assets/libs/select2/js/select2.min.js') ?>"></script>

        <!-- App js -->
        <script src="<?=site_url('assets/js/app.js?v=20261026')?>"></script>
        <script>
            "use strict";
            $('#projects').select2({
                theme: "bootstrap-5"
            });

            function isNumberKey(evt) {
            var charCode = (evt.which) ? evt.which : evt.keyCode;
            if (charCode > 31 && (charCode < 48 || charCode > 57)) {   
                return false; // Prevent non-numeric characters
            }
            return true; // Allow numeric characters
        }
        </script>

        <!-- ── LIVE USER SEARCH SCRIPT (Create mode only) ── -->
        <?php if (!isset($coupon['id'])): ?>
        <script>
        "use strict";
        (function () {
            const searchInput  = document.getElementById('userSearchInput');
            if (!searchInput) return;

            const resultsBox   = document.getElementById('userSearchResults');
            const eligAlert    = document.getElementById('userEligibilityAlert');
            const clearBtn     = document.getElementById('userSearchClear');
            const userIdInput  = document.getElementById('user_id');
            const refCodeInput = document.getElementById('ref_code');
            const descInput    = document.getElementById('description');
            const submitBtn    = document.querySelector('button[type="submit"]');

            let debounceTimer  = null;
            let selectedUserId = null;

            // Disable submit until a valid user is picked
            submitBtn.disabled = true;
            submitBtn.title    = 'Please search and select a user first.';

            function clearSelection(resetInput) {
                selectedUserId           = null;
                userIdInput.value        = 0;
                refCodeInput.value       = '';
                descInput.value          = '';
                eligAlert.style.display  = 'none';
                eligAlert.innerHTML      = '';
                resultsBox.style.display = 'none';
                clearBtn.style.display   = 'none';
                submitBtn.disabled       = true;
                if (resetInput) searchInput.value = '';
            }

            function renderEligibility(user) {
                var colorMap = { success: '#43a88f', danger: '#dd5c7a', warning: '#e2b84d' };
                var color    = colorMap[user.cn_badge] || '#6c757d';
                var eligible = user.cn_eligible
                    ? '<span class="text-muted ms-2 small">\u2014 Eligible for new credit note \u2713</span>'
                    : '<span class="text-danger ms-2 small">\u2014 Cannot issue a new credit note</span>';
                eligAlert.innerHTML =
                    '<div class="d-flex align-items-center gap-2 p-2 rounded border" style="border-color:' + color + '20;background:' + color + '18;">' +
                    '<i class="bi bi-ticket-perforated-fill" style="color:' + color + ';font-size:1.1rem;"></i>' +
                    '<div><strong style="color:' + color + ';">' + user.cn_label + '</strong>' + eligible + '</div></div>';
                eligAlert.style.display = 'block';
            }

            function selectUser(user) {
                selectedUserId         = user.id;
                userIdInput.value      = user.id;
                refCodeInput.value     = user.ref_code;
                descInput.value        = user.name;
                searchInput.value      = user.name + ' (' + user.email + ')';
                resultsBox.style.display = 'none';
                clearBtn.style.display   = 'inline-flex';
                renderEligibility(user);
                if (user.cn_eligible) {
                    submitBtn.disabled = false;
                    submitBtn.title    = '';
                } else {
                    submitBtn.disabled = true;
                    submitBtn.title    = 'This user is not eligible for a new credit note.';
                }
            }

            function renderResults(users) {
                resultsBox.innerHTML = '';
                if (!users || users.length === 0) {
                    resultsBox.innerHTML = '<div class="list-group-item text-muted small py-2">No users found.</div>';
                    resultsBox.style.display = 'block';
                    return;
                }
                users.forEach(function(user) {
                    var item       = document.createElement('button');
                    item.type      = 'button';
                    item.className = 'list-group-item list-group-item-action d-flex justify-content-between align-items-center py-2 px-3';
                    const h = v => String(v ?? '').replace(/[&<>"']/g, c => '&#' + c.charCodeAt(0) + ';');   // member text, not HTML
                    item.innerHTML =
                        '<div>' +
                            '<strong>' + h(user.name) + '</strong>' +
                            '<small class="text-muted ms-2">' + h(user.email) + '</small><br>' +
                            '<small class="text-secondary">Code: ' + h(user.ref_code) + '</small>' +
                        '</div>' +
                        '<span class="badge bg-' + user.cn_badge + ' ms-2" style="font-size:.72rem;white-space:nowrap;">' + user.cn_label + '</span>';
                    item.addEventListener('click', function () { selectUser(user); });
                    resultsBox.appendChild(item);
                });
                resultsBox.style.display = 'block';
            }

            searchInput.addEventListener('input', function () {
                var q = this.value.trim();
                clearSelection(false);
                if (q.length < 2) { resultsBox.style.display = 'none'; return; }
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(function () {
                    fetch('<?= base_url('coupons/search-user') ?>?q=' + encodeURIComponent(q), {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    })
                    .then(function(r) { return r.json(); })
                    .then(function(data) {
                        renderResults(data.status === 'success' ? data.users : []);
                    })
                    .catch(function() { renderResults([]); });
                }, 300);
            });

            clearBtn.addEventListener('click', function () { clearSelection(true); });

            document.addEventListener('click', function (e) {
                if (!searchInput.contains(e.target) && !resultsBox.contains(e.target)) {
                    resultsBox.style.display = 'none';
                }
            });

            searchInput.closest('form').addEventListener('submit', function (e) {
                if (!selectedUserId) {
                    e.preventDefault();
                    searchInput.focus();
                    searchInput.classList.add('is-invalid');
                    alert('Please search for and select a user before submitting.');
                }
            });
        })();
        </script>
        <?php endif; ?>
        
    </body>

</html>