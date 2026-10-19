<!-- app/Views/layouts/main.php -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title><?= $this->renderSection('title') ?><?= (isset($title) ? ' - ' . esc($title) : '') ?> | Nivara Grand</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
    <meta content="Coderthemes" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <?= view('layouts/_favicon') ?>

    <!-- Icons CSS -->
    <link href="<?= base_url('assets/css/icons.min.css') ?>" rel="stylesheet" type="text/css" />
    <?= view('layouts/_icon_fonts') ?>

    <!-- App CSS -->
    <link href="<?= base_url('assets/css/app.min.css') ?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />

    <!-- Config js -->
    <script src="<?= base_url('assets/js/config.js') ?>"></script>

    <?= $this->renderSection('head_extra') ?>

    <style>
        /* Custom styles to override or enhance template for RBAC */
        body {
            font-family: 'Inter', sans-serif; /* Ensure Inter is used if not default */
        }
        .account-pages {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .authentication-bg {
            background-color: #f8f9fa; /* Light background for auth pages */
        }
        .card-header.bg-primary {
            background-color: #007bff !important; /* Ensure primary color for card headers */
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
        /* Adjustments for fixed sidebar and content */
        #wrapper {
            display: flex;
            min-height: 100vh;
        }
        .content-page {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh; /* Ensure content page fills height */
        }
        .content {
            flex-grow: 1;
            padding: 15px; /* Add some padding to the content area */
        }
        .footer {
            padding: 20px;
            text-align: center;
            background-color: #f8f9fa; /* Light background for footer */
            border-top: 1px solid #e9ecef;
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

        <!-- Topbar Start -->
        <div class="navbar-custom">
            <div class="container-fluid">
                <ul class="list-unstyled topnav-menu float-end mb-0">

                    <!-- Search Form (Optional, can be removed if not needed) -->
                    <li class="d-none d-lg-block">
                        <form class="app-search">
                            <div class="app-search-box dropdown">
                                <div class="input-group">
                                    <input type="search" class="form-control" placeholder="Search..." id="top-search">
                                    <button class="btn input-group-text" type="submit">
                                        <i class="uil uil-search"></i>
                                    </button>
                                </div>
                                <div class="dropdown-menu dropdown-lg" id="search-dropdown">
                                    <div class="dropdown-header noti-title">
                                        <h5 class="text-overflow mb-2">Search Results</h5>
                                    </div>
                                    <!-- Example search items, can be removed -->
                                    <a href="javascript:void(0);" class="dropdown-item notify-item">
                                        <i class="uil uil-sliders-v-alt me-1"></i>
                                        <span>User profile settings</span>
                                    </a>
                                    <a href="javascript:void(0);" class="dropdown-item notify-item">
                                        <i class="uil uil-home-alt me-1"></i>
                                        <span>Analytics Report</span>
                                    </a>
                                </div>
                            </div>
                        </form>
                    </li>

                    <!-- Fullscreen Toggle -->
                    <!-- User Dropdown -->
                    <?php if (session()->get('isLoggedIn')): ?>
                    <li class="dropdown notification-list topbar-dropdown">
                        <a class="nav-link dropdown-toggle nav-user me-0" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                            <img src="<?= base_url('assets/img/default-user.png') ?>" alt="user-image" class="rounded-circle">
                            <span class="pro-user-name d-sm-inline d-none ms-1">
                                <?= esc(session()->get('first_name')) ?> <i class="uil uil-angle-down"></i>
                            </span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end profile-dropdown ">
                            <!-- item-->
                            <div class="dropdown-header noti-title">
                                <h6 class="text-overflow m-0">Welcome !</h6>
                            </div>

                            <?php
                            $current_role_id = session()->get('role_id');
                            $rolePermissionModel = new \App\Models\RolePermissionModel();
                            ?>
                            <?php if ($rolePermissionModel->hasPermission($current_role_id, 'profile', 'can_view')): ?>
                                <a href="/profile" class="dropdown-item notify-item">
                                    <i data-feather="user" class="icon-dual icon-xs me-1"></i><span>My Account</span>
                                </a>
                            <?php endif; ?>
                            
                            <div class="dropdown-divider"></div>

                            <a href="/logout" class="dropdown-item notify-item">
                                <i data-feather="log-out" class="icon-dual icon-xs me-1"></i><span>Logout</span>
                            </a>
                        </div>
                    </li>
                    <?php else: ?>
                        <li class="nav-item d-none d-lg-inline-block">
                            <a class="nav-link" href="/login">Login</a>
                        </li>
                        <li class="nav-item d-none d-lg-inline-block">
                            <a class="nav-link" href="/register">Register</a>
                        </li>
                    <?php endif; ?>

                    <!-- Settings Toggle (Optional) -->
                    <li class="dropdown notification-list">
                        <button class="nav-link" data-bs-toggle="offcanvas" data-bs-target="#theme-settings-offcanvas" type="button">
                            <i class="mdi mdi-cog-outline font-22"></i>
                        </button>
                    </li>

                </ul>

                <!-- LOGO -->
                <div class="logo-box">
                    <a href="/" class="logo logo-dark">
                        <span class="logo-sm">
                            <img src="<?= base_url('assets/logo/angc-icon.png') ?>" alt="" height="24">
                        </span>
                        <span class="logo-lg">
                            <img src="<?= base_url('assets/images/logo-dark.png') ?>" alt="" height="24">
                        </span>
                    </a>

                    <a href="/" class="logo logo-light">
                        <span class="logo-sm">
                            <img src="<?= base_url('assets/logo/angc-icon.png') ?>" alt="" height="24">
                        </span>
                        <span class="logo-lg">
                            <img src="<?= base_url('assets/images/logo-light.png') ?>" alt="" height="24">
                        </span>
                    </a>
                </div>

                <ul class="list-unstyled topnav-menu topnav-menu-left m-0">
                    <li>
                        <button class="button-menu-mobile">
                            <i data-feather="menu"></i>
                        </button>
                    </li>
                </ul>
                <div class="clearfix"></div>
            </div>
        </div>
        <!-- end Topbar -->

        <!-- ========== Left Sidebar Start ========== -->
        <div class="left-side-menu">
            <div class="h-100" data-simplebar>
                <!-- User box -->
                <?php if (session()->get('isLoggedIn')): ?>
                <div class="user-box text-center">
                    <img src="<?= base_url('assets/img/default-user.png') ?>" alt="user-img" title="<?= esc(session()->get('first_name')) ?>" class="rounded-circle avatar-md">
                    <div class="dropdown">
                        <a href="javascript: void(0);" class="dropdown-toggle h5 mt-2 mb-1 d-block" data-bs-toggle="dropdown"><?= esc(session()->get('first_name')) ?> <?= esc(session()->get('last_name')) ?></a>
                        <div class="dropdown-menu user-pro-dropdown">
                            <?php if ($rolePermissionModel->hasPermission($current_role_id, 'profile', 'can_view')): ?>
                                <a href="/profile" class="dropdown-item notify-item">
                                    <i data-feather="user" class="icon-dual icon-xs me-1"></i><span>My Account</span>
                                </a>
                            <?php endif; ?>
                            <div class="dropdown-divider"></div>
                            <a href="/logout" class="dropdown-item notify-item">
                                <i data-feather="log-out" class="icon-dual icon-xs me-1"></i><span>Logout</span>
                            </a>
                        </div>
                    </div>
                    <p class="text-muted"><?= esc(session()->get('role_name')) ?></p>
                </div>
                <?php endif; ?>

                <!--- Sidemenu -->
                <div id="sidebar-menu">
                    <ul class="side-menu">
                        <?php if (session()->get('isLoggedIn')): ?>
                            <li>
                                <a href="/dashboard">
                                    <i data-feather="home"></i>
                                    <span> Dashboard </span>
                                </a>
                            </li>
                            <?php if ($rolePermissionModel->hasPermission($current_role_id, 'users', 'can_view')): ?>
                                <li>
                                    <a href="/users">
                                        <i data-feather="users"></i>
                                        <span> Users </span>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <?php if ($rolePermissionModel->hasPermission($current_role_id, 'roles', 'can_view')): ?>
                                <li>
                                    <a href="/roles">
                                        <i data-feather="tool"></i>
                                        <span> Roles </span>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <?php if ($rolePermissionModel->hasPermission($current_role_id, 'permissions', 'can_view')): ?>
                                <li>
                                    <a href="/permissions">
                                        <i data-feather="lock"></i>
                                        <span> Permissions </span>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <?php if ($rolePermissionModel->hasPermission($current_role_id, 'activity_logs', 'can_view')): ?>
                                <li>
                                    <a href="/activity-logs">
                                        <i data-feather="activity"></i>
                                        <span> Activity Logs </span>
                                    </a>
                                </li>
                            <?php endif; ?>
                        <?php else: ?>
                            <li>
                                <a href="/login">
                                    <i data-feather="log-in"></i>
                                    <span> Login </span>
                                </a>
                            </li>
                            <li>
                                <a href="/register">
                                    <i data-feather="user-plus"></i>
                                    <span> Register </span>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
                <!-- End Sidebar -->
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
    <script src="<?= base_url('assets/js/app.js') ?>"></script>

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
