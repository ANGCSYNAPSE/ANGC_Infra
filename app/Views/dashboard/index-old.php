<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="utf-8" />
    <title>Dashboard | Nivara Grand</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured System To Generate Earnings" name="description" />
    <meta content="iMolecule" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <!-- <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests"> -->
    <!-- App favicon -->
    <link rel="shortcut icon" href="<?= base_url('assets/images/favicon.png') ?>">

    <!-- plugins -->
    <link href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css')?>" rel="stylesheet" type="text/css" />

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

                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <h4 class="page-title">Dashboard</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">GSIPL</a></li>
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                                        <li class="breadcrumb-item active">Dashboard</li>
                                    </ol>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->
                    <?php
                        if ((strtolower(esc(session()->get('role_name'))) == 'user') && (esc(session()->get('verified')) == '0' )){ 
                            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert"><b> To Proceed, Kindly <a href="'.site_url('profile') .'">Update Your Profile</a> from Top-Right User Menu (Clicking on your name) -> My Account -> Submit For Verification!</b></div>';
                        } ?>
                    <?php
                        if ((strtolower(esc(session()->get('role_name'))) == 'user') && (esc(session()->get('verified')) == '2' )){ 
                            echo '<div class="alert alert-warning alert-dismissible fade show" role="alert"><b> To Proceed, Kindly <a href="'.site_url('properties/purchase') .'">Make the Payment</a> by Clicking on -> Property -> Purchase</b></div>';
                        } ?>
                    <?php
                        if ((strtolower(esc(session()->get('role_name'))) == 'user') && (esc(session()->get('verified')) == '11' )){ 
                            echo '<div class="alert alert-warning alert-dismissible fade show" role="alert"><b> Your payment is under verification.<br/>Wait till the verification process is completed.</b></div>';
                        } ?>
                    <?php
                        if ((strtolower(esc(session()->get('role_name'))) == 'user') && (esc(session()->get('verified')) == '1' )){ 
                            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert"><b> Your Profile is under verification!</b></div>';
                        } ?>
                    <?php 
                        if ((strtolower(esc(session()->get('role_name'))) == 'user') && (esc(session()->get('verified')) == '5' )){ 
                            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert"> Profile is Rejected By ADMIN.<br><b>Reason Given : '.$user['rejection_reason'].'<br>
                                    Correct the required Details in your Profile and Submit again for VERIFICATION!</b></div>';
                        } ?>
                    <?php 
                        $uv = esc(session()->get('verified'));
                        $uarray = [3,6,7]; $payuser= [2];
                    if (strtolower(esc(session()->get('role_name'))) == 'admin') {
                        echo view('layouts/dashboard');
                    }else if ((strtolower(esc(session()->get('role_name'))) == 'user') && (in_array($uv, $uarray))){ 
                        echo view('layouts/user_dashboard'); 
                    } ?>

                </div> <!-- container -->

            </div> <!-- content -->

            <!-- Footer -->
            <?php 
            if (strtolower(esc(session()->get('role_name'))) == 'admin') {
                echo view('layouts/adminfooter');
            }else if (strtolower(esc(session()->get('role_name'))) == 'user'){ 
                echo view('layouts/footer'); 
            } ?>
            


        </div>

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->


    </div>
    <!-- END wrapper -->

    <!-- Theme Settings -->
    <?= view('layouts/offcanvas'); ?>

    <!-- Vendor js -->
    <script src="assets/js/vendor.min.js"></script>

    <!-- optional plugins -->
    <script src="<?= base_url('assets/libs/moment/min/moment.min.js')?>"></script>
    <script src="<?= base_url('assets/libs/apexcharts/apexcharts.min.js')?>"></script>
    <script src="<?= base_url('assets/libs/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.min.js')?>"></script>
    <script src="<?= base_url('assets/libs/admin-resources/jquery.vectormap/maps/jquery-jvectormap-world-mill-en.js')?>"></script>
    <script src="<?= base_url('assets/libs/admin-resources/jquery.vectormap/maps/jquery-jvectormap-us-merc-en.js')?>"></script>
    <script src="<?= base_url('assets/libs/admin-resources/jquery.vectormap/maps/jquery-jvectormap-in-mill-en.js')?>"></script>
    <script src="<?= base_url('assets/libs/admin-resources/jquery.vectormap/maps/jquery-jvectormap-au-mill-en.js')?>"></script>
    <script src="<?= base_url('assets/libs/admin-resources/jquery.vectormap/maps/jquery-jvectormap-us-il-chicago-mill-en.js')?>"></script>
    <script src="<?= base_url('assets/libs/admin-resources/jquery.vectormap/maps/jquery-jvectormap-uk-mill-en.js')?>"></script>
    <script src="<?= base_url('assets/libs/admin-resources/jquery.vectormap/maps/jquery-jvectormap-ca-lcc-en.js')?>"></script>
    <script src="<?= base_url('assets/libs/admin-resources/jquery.vectormap/maps/jquery-jvectormap-europe-mill-en.js')?>"></script>
    <script src="<?= base_url('assets/libs/admin-resources/jquery.vectormap/maps/jquery-jvectormap-fr-merc-en.js')?>"></script>
    <script src="<?= base_url('assets/libs/admin-resources/jquery.vectormap/maps/jquery-jvectormap-es-merc.js')?>"></script>
    <script src="<?= base_url('assets/libs/admin-resources/jquery.vectormap/maps/jquery-jvectormap-es-mill.js')?>"></script>
    <script src="<?= base_url('assets/libs/flatpickr/flatpickr.min.js')?>"></script>

    <!-- page js -->
    <!-- <script src="<?= base_url('assets/js/pages/dashboard.init.js')?>"></script> -->
    <script src="<?= base_url('assets/js/pages/dashboard-analytics.init.js')?>"></script>

    <!-- App js -->
    <script src="<?= base_url('assets/js/app.js?v=20261026')?>"></script>

</body>


</html>