<?= view('layouts/header'); ?>

<!-- plugins -->
<link href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css')?>" rel="stylesheet" type="text/css" />
<!-- Plugins css -->

<!-- Icons CSS -->
<link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />

<!-- App CSS -->
<link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />

<!-- Config js -->
<script src="<?= base_url('assets/js/config.js?v=20261026');?>"></script>
</head>

<body>

    <!-- Begin page -->
    <div id="wrapper">

        <?= view('layouts/topbar'); ?>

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
                    <?php 
                        $uv = esc(session()->get('verified'));
                        $uarray = [4,9];
                    if (in_array($uv, $uarray)) { ?>
                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <h4 class="page-title">Project Banners</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">ANGC Infra</a></li>
                                        <li class="breadcrumb-item active">Manage Project Banners</li>
                                    </ol>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <!-- Requires Bootstrap 5 and icons for proper display -->
                            <div class="container py-4">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <h2 class="h3 text-primary">Banner Management</h2>
                                    <a href="<?= url_to('BannerController::create') ?>" class="btn btn-primary shadow-sm">
                                        <i class="bi bi-plus-circle me-2"></i> Add New Banner
                                    </a>
                                </div>

                                <?= $alerts ?? '' ?>

                                <?php if (empty($banners)): ?>
                                    <div class="alert alert-info text-center">
                                        No banners found. Click "Add New Banner" to get started.
                                    </div>
                                <?php else: ?>
                                    <div class="list-group shadow-sm">
                                        <?php foreach ($banners as $banner): ?>
                                            <div class="list-group-item list-group-item-action d-flex justify-content-between align-items-center p-3">
                                                
                                                <div class="d-flex align-items-center flex-grow-1 me-3">
                                                    <div class="me-3 position-relative">
                                                        <img src="<?= base_url($banner['image_path']) ?>" alt="<?= esc($banner['title']) ?>" class="rounded object-fit-cover" style="width: 80px; height: 50px;">
                                                        <span class="badge rounded-pill position-absolute top-0 start-100 translate-middle 
                                                            <?= $banner['is_active'] ? 'bg-success' : 'bg-danger' ?>" 
                                                            style="font-size: 0.6rem;">
                                                            <?= $banner['is_active'] ? 'Active' : 'Inactive' ?>
                                                        </span>
                                                    </div>
                                                    
                                                    <div>
                                                        <h5 class="mb-0 fs-6"><?= esc($banner['title']) ?></h5>
                                                        <p class="mb-0 text-muted small">
                                                            Order: <?= esc($banner['display_order']) ?> | 
                                                            Heading: <?= esc($banner['heading'] ?? 'N/A') ?>
                                                        </p>
                                                    </div>
                                                </div>

                                                <div class="d-flex flex-shrink-0">
                                                    <a href="<?= url_to('BannerController::edit', $banner['id']) ?>" class="btn btn-sm btn-outline-secondary me-2" title="Edit">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <a href="<?= url_to('BannerController::delete', $banner['id']) ?>" 
                                                    data-confirm="Are you sure you want to delete this banner? This cannot be undone." data-confirm-title="Delete" data-confirm-tone="danger" data-confirm-ok="Delete" 
                                                    class="btn btn-sm btn-outline-danger" title="Delete">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->
                    <?php }?>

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
    <?= view('layouts/offcanvas'); ?>

    <!-- Vendor js -->

    <script src="<?=site_url("assets/js/vendor.min.js")?>"></script>
    <!-- <script src="assets/js/vendor.min.js"></script> -->


    <!-- App js -->
    <script src="<?=site_url("assets/js/app.js?v=20261026")?>"></script>
    <!-- <script src="assets/js/app.js"></script> -->

    <script>
    "use strict";
    </script>

</body>


</html>