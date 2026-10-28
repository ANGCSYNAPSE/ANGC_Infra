<?= view('layouts/header'); ?>

    <!-- plugins -->
    <link href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css')?>" rel="stylesheet" type="text/css" />
    <!-- Icons CSS -->
    <link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />

    <!-- App CSS -->
    <link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />

    <!-- Config js -->
    <script src="<?= base_url('assets/js/config.js?v=20261026');?>"></script>
    <style>
        .pricing{border:2px solid #304FFE;background-color:#f2f5ff}.business{font-size:20px;font-weight:500}.plan{color:#aba4a4}.dollar{font-size:26px;color:#6b6b6f}.amount{font-size:30px;font-weight:500}.year{font-size:20px;color:#6b6b6f;margin-top: 19px}.detail{font-size:22px;font-weight:500}.cvv{height: 44px;width: 73px;border: 2px solid #eee}.cvv:focus{box-shadow: none;border: 2px solid #304FFE}.email-text{height: 55px;border: 2px solid #eee}.email-text:focus{box-shadow: none;border: 2px solid #304FFE}.payment-button{height: 70px;font-size: 20px}
    </style>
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

                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <h4 class="page-title">Application Settings</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">GSIPL</a></li>
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                                        <li class="breadcrumb-item active">Applicaion Settings</li>
                                    </ol>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->
                    
                    <?php 
                        $uv = esc(session()->get('verified'));
                        $uarray = [4];
                    if (in_array($uv, $uarray)) { ?>

                        <!-- All Payment History fopr Selectd User -->
                        <div class="row">
                            <div class="col-lg-12">
                                <!-- Requires Bootstrap 5 for UI and icons (bi-toggle-on/off) -->

                                <div class="container py-4">
                                    <div class="d-flex justify-content-between align-items-center mb-4">
                                        <h2 class="h3 text-primary"><?= esc($title) ?></h2>
                                    </div>

                                    <!-- Alerts for success/error messages -->
                                    <?= $alerts ?? '' ?>
                                    <?php if (session('success')): ?>
                                        <div class="alert alert-success d-flex align-items-center" role="alert">
                                            <i class="bi bi-check-circle-fill me-2"></i>
                                            <div><?= esc(session('success')) ?></div>
                                        </div>
                                    <?php endif; ?>
                                    <?php if (session('error')): ?>
                                        <div class="alert alert-danger d-flex align-items-center" role="alert">
                                            <i class="bi bi-x-circle-fill me-2"></i>
                                            <div><?= esc(session('error')) ?></div>
                                        </div>
                                    <?php endif; ?>

                                    <div class="row g-4">
                                        
                                        <!-- Setting Card: Maintenance Mode -->
                                        <?php 
                                            $mode = $settings['maintenance_mode'] ?? 'false';
                                            $isMaintenance = $mode === 'true';
                                            $modeText = $isMaintenance ? 'ON' : 'OFF';
                                            $modeColor = $isMaintenance ? 'warning' : 'success';
                                            $newToggleValue = $isMaintenance ? 'false' : 'true';
                                        ?>
                                        <div class="col-md-6">
                                            <div class="card shadow border-0 h-100">
                                                <div class="card-header bg-<?= $modeColor ?> text-dark fw-bold">
                                                    <i class="bi bi-tools me-2"></i> Maintenance Mode
                                                </div>
                                                <div class="card-body">
                                                    <p class="card-text">
                                                        When **<?= $modeText ?>**, the application displays a maintenance page to all users (except administrators). Use this when deploying updates or performing major changes.
                                                    </p>
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <span class="badge bg-<?= $modeColor ?> fs-5 py-2 px-3">Status: <?= $modeText ?></span>
                                                        
                                                        <!-- Toggle Form -->
                                                        <form action="<?= url_to('SettingController::toggleSetting') ?>" method="post" class="d-inline">
                                                            <?= csrf_field() ?>
                                                            <input type="hidden" name="key" value="maintenance_mode">
                                                            <input type="hidden" name="value" value="<?= $newToggleValue ?>">
                                                            <button type="submit" class="btn btn-outline-<?= $modeColor ?> btn-lg">
                                                                <?php if ($isMaintenance): ?>
                                                                    <i class="bi bi-toggle-on me-2"></i> Turn OFF
                                                                <?php else: ?>
                                                                    <i class="bi bi-toggle-off me-2"></i> Turn ON
                                                                <?php endif; ?>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Setting Card: Application Status -->
                                        <?php 
                                            $status = $settings['app_status'] ?? 'true';
                                            $isAppActive = $status === 'true';
                                            $statusText = $isAppActive ? 'LIVE' : 'DOWN';
                                            $statusColor = $isAppActive ? 'success' : 'danger';
                                            $newToggleValue = $isAppActive ? 'false' : 'true';
                                        ?>
                                        <div class="col-md-6">
                                            <div class="card shadow border-0 h-100">
                                                <div class="card-header bg-<?= $statusColor ?> text-white fw-bold">
                                                    <i class="bi bi-lightning-charge-fill me-2"></i> Application Status
                                                </div>
                                                <div class="card-body">
                                                    <p class="card-text">
                                                        Indicates the overall operational state of the application. Set to **<?= $statusText ?>** to control general system accessibility or alerts.
                                                    </p>
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <span class="badge bg-<?= $statusColor ?> fs-5 py-2 px-3">Status: <?= $statusText ?></span>
                                                        
                                                        <!-- Toggle Form -->
                                                        <form action="<?= url_to('SettingController::toggleSetting') ?>" method="post" class="d-inline">
                                                            <?= csrf_field() ?>
                                                            <input type="hidden" name="key" value="app_status">
                                                            <input type="hidden" name="value" value="<?= $newToggleValue ?>">
                                                            <button type="submit" class="btn btn-outline-<?= $statusColor ?> btn-lg">
                                                                <?php if ($isAppActive): ?>
                                                                    <i class="bi bi-toggle-on me-2"></i> Set to DOWN
                                                                <?php else: ?>
                                                                    <i class="bi bi-toggle-off me-2"></i> Set to LIVE
                                                                <?php endif; ?>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        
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

    <!-- App js -->
        <script src="<?=site_url("assets/js/app.js?v=20261026")?>"></script>
    <!-- <script src="assets/js/app.js"></script> -->
    
    

</body>


</html>