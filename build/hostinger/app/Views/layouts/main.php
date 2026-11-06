<!-- app/Views/layouts/main.php -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title><?= $this->renderSection('title') ?><?= (isset($title) ? ' - ' . esc($title) : '') ?> | ANGC Infra</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="format-detection" content="telephone=no">
    <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
    <meta content="Coderthemes" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <?= view('layouts/_favicon') ?>

    <!-- Icons CSS -->
    <link href="<?= base_url('assets/css/icons.min.css') ?>" rel="stylesheet" type="text/css" />
    <!-- App CSS -->
    <link href="<?= base_url('assets/css/app.min.css') ?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />

    <!-- Config js -->
    <script src="<?= base_url('assets/js/config.js?v=20261026') ?>"></script>

    <?= $this->renderSection('head_extra') ?>

    <style>
        /* Custom styles to override or enhance template for RBAC */
        .account-pages {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .authentication-bg {
            background-color: #f8f9fa; /* Light background for auth pages */
        }
        .permission-matrix th, .permission-matrix td {
            text-align: center;
            vertical-align: middle;
            padding: 0.5rem;
        }
        .permission-matrix th:first-child, .permission-matrix td:first-child {
            text-align: left;
        }
        .permission-matrix .form-check-input {
            margin-top: 0;
        }
        .table-responsive {
            overflow-x: auto;
        }
        /* Flash message styling */
        .alert-container {
            position: fixed;
            top: 70px; /* Below topbar */
            right: 20px;
            z-index: 1050;
            width: 300px;
        }
        .alert-container .alert {
            margin-bottom: 10px;
            box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,.075);
        }
    </style>
</head>

<body class="loading">
    <!-- Begin page -->
    <div id="wrapper">

        <?= view('layouts/topbar'); ?>
        <div class="left-side-menu">
            <div class="h-100" data-simplebar>
                <?= view('layouts/sidemenu'); ?>
                <div class="clearfix"></div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->

        <div class="content-page">
            <div class="content">
                <!-- Start Content-->
                <div class="container-fluid">
                    <!-- Flash messages container -->
                    <div class="alert-container">
                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <?= session()->getFlashdata('success') ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>
                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?= session()->getFlashdata('error') ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>
                        <?php if (session()->getFlashdata('info')): ?>
                            <div class="alert alert-info alert-dismissible fade show" role="alert">
                                <?= session()->getFlashdata('info') ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?= $this->renderSection('content') ?>

                </div> <!-- container-fluid -->
            </div> <!-- content -->

            <!-- Footer Start -->
            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-6">
                            <?= date('Y') ?> &copy; Nivara Grand.
                        </div>
                        <div class="col-md-6">
                            <div class="text-md-end footer-links d-none d-sm-block">
                                <a href="javascript:void(0);">About Us</a>
                                <a href="javascript:void(0);">Help</a>
                                <a href="javascript:void(0);">Contact Us</a>
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
            <!-- end Footer -->

        </div>
        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->

    </div>
    <!-- END wrapper -->

    <!-- Vendor js -->
    <script src="<?= base_url('assets/js/vendor.min.js') ?>"></script>
    <!-- App js -->
    <script src="<?= base_url('assets/js/app.js?v=20261026') ?>"></script>

    <!-- Feather Icons -->
    <script>
        feather.replace()
    </script>
    <?= $this->renderSection('scripts') ?>

<!-- Shared confirm dialog + toasts (replaces native confirm()/alert()).
     This layout is self-contained and does not include layouts/topbar, so the
     partial has to be pulled in here as well. -->
<?= view('partials/confirm_dialog') ?>
</body>
</html>
