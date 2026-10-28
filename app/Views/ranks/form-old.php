<!DOCTYPE html>
<html lang="en">
    
<head>
        <meta charset="utf-8" />
        <title>Starter | Nivara Grand - Responsive Admin Dashboard Template</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="A fully featured System To Generate Earnings" name="description" />
        <meta content="Nivara Grand" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <!-- App favicon -->
        <link rel="shortcut icon" href="assets/images/favicon.ico">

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
                                    <h4 class="page-title">Ranks Management</h4>
                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">GSIPL</a></li>
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                                            <li class="breadcrumb-item active">Manage Project Ranks</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>     
                        <!-- end page title -->  
                         <div class="row">
                            <div class="col-lg-6 col-md-12">
                                <?php $is_edit = isset($rank); ?>
                                <h1 class="mb-4"><?= $is_edit ? 'Edit Rank' : 'Create New Rank' ?></h1>

                                <form action="<?= base_url($is_edit ? 'ranks/update/'.$rank->rank_id : 'ranks/store') ?>" method="post" enctype="multipart/form-data">
                                    <?= csrf_field() ?>

                                    <!-- Hidden input for method spoofing for PUT/DELETE -->
                                    <?php if($is_edit): ?>
                                        <input type="hidden" name="_method" value="PUT">
                                    <?php endif; ?>
                                    <?php if($projects): ?>
                                        <div class="mb-3" style="z-index: 99999;">
                                            <label class="form-label">Select Project</label>
                                            <select data-plugin="customselect" class="form-select" id="project_id" name="project_id">
                                                <?php foreach ($projects as $project): ?>
                                                    <option <?= (($is_edit) && ($project['id'] == $rank->project_id))? 'selected' : '' ?> value="<?= $project['id']?>"><?= $project['project_name']?></option>
                                                <?php endforeach ?>
                                            </select>
                                        </div>
                                    <?php endif; ?>
                                    <div class="mb-3">
                                        <label for="rank_name" class="form-label">Rank Name</label>
                                        <input type="text" class="form-control" id="rank_name" name="rank_name" value="<?= $is_edit ? esc($rank->rank_name) : '' ?>" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="rank_value" class="form-label">Rank Value (in %)</label>
                                        <input type="number" class="form-control" id="rank_value" name="rank_value" step="0.01" placeholder="e.g., 10.50" value="<?= $is_edit ? esc($rank->rank_value) : '' ?>" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="rank_inr_value" class="form-label">Rank Value (in INR)</label>
                                        <input type="text" class="form-control" id="rank_inr_value" name="rank_inr_value" placeholder="e.g., 270000" value="<?= $is_edit ? esc($rank->rank_inr_value) : '' ?>" required onkeypress="return isNumberKey(event)">
                                    </div>

                                    <div class="mb-3">
                                        <label for="weekleg_min_value" class="form-label">30% Min Value (in INR)</label>
                                        <input type="text" class="form-control" id="weekleg_min_value" name="weekleg_min_value" placeholder="e.g., 270000" value="<?= $is_edit ? esc($rank->weekleg_min_value) : '' ?>" required onkeypress="return isNumberKey(event)">
                                    </div>

                                    <div class="mb-3">
                                        <label for="rewards" class="form-label">Reward Description</label>
                                        <input type="text" class="form-control" id="rewards" name="rewards" placeholder="e.g., Dubai Trip, Villa etc." value="<?= $is_edit ? esc($rank->rewards) : '' ?>" required >
                                    </div>

                                    <div class="mb-3">
                                        <label for="award_in_inr" class="form-label">Award Value in INR</label>
                                        <input type="text" class="form-control" id="award_in_inr" name="award_in_inr" placeholder="e.g., 270000" value="<?= $is_edit ? esc($rank->award_in_inr) : '' ?>" required onkeypress="return isNumberKey(event)">
                                    </div>

                                    <div class="mb-3 row">
                                        <label class="col-lg-2 col-form-label" for="reward_pic">Reward Image</label>
                                        <input type="file" class="form-control" id="reward_pic" name="reward_pic">
                                    </div>

                                    <button type="submit" class="btn btn-primary"><?= $is_edit ? 'Update Rank' : 'Save Rank' ?></button>
                                    <a href="<?= base_url('ranks') ?>" class="btn btn-secondary">Cancel</a>
                                </form>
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
        
    </body>

</html>