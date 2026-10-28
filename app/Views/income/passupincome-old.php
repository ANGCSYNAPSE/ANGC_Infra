<?= view('layouts/header'); ?>

    <!-- plugins -->
    <link href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css')?>" rel="stylesheet" type="text/css" />
    <!-- Plugins css -->

    <!-- third party css -->
    <link href="<?= base_url('assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/datatables.net-select-bs4/css/select.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />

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
                                <h4 class="page-title">My Pass Up Income</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">GSIPL</a></li>
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                                        <li class="breadcrumb-item active">Pass UP Income</li>
                                    </ol>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->
                    
                    <?php 
                        $uv = esc(session()->get('verified'));
                        $uarray = [3,4,6,7];
                    if (in_array($uv, $uarray)) { ?>
                        <div class="row">
                                <div class="col-lg-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4 class="card-title">View All PassUp Incomes</h4>
                                        </div>
                                        <div class="card-body">
                                            
                                            <table id="directTeamTable" class="table table-responsive" style="width:100%">
                                                <thead>
                                                    <tr class="bg-gray-200">
                                                        <th class="px-4 py-2 border text-left">Payee ID</th>
                                                        <th class="px-4 py-2 border text-left">Payee Name</th>
                                                        <th class="px-4 py-2 border text-left">Payee Rank</th>
                                                        <th class="px-4 py-2 border text-left">Amount Paid</th>
                                                        <?php if (esc(session()->get('role_name')) == 'Admin'){
                                                            echo '<th class="px-4 py-2 border text-left">Receiver Name</th>
                                                        <th class="px-4 py-2 border text-left">Receiver ID</th>';
                                                        } ?>
                                                        <th class="px-4 py-2 border text-left">PassUp Income Received</th>
                                                        <th class="px-4 py-2 border text-left">Date/Time</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php if (isset($payees) ){ 
                                                        foreach($payees as $payee){
                                                            if ($payee['income_type'] == 'passup') {
                                                                if (esc(session()->get('role_name')) == 'User'){
                                                                    echo '<tr class="bg-gray-200">
                                                                        <td class="px-4 py-2 border text-left">'.chunk_split($payee['ref_code'], 4, ' ').'</td>
                                                                        <td class="px-4 py-2 border text-left">'.$payee['first_name'].' '.$payee['last_name'].'</tdh>
                                                                        <td class="px-4 py-2 border text-left">'.$payee['payee_rank_name'].'</td>
                                                                        <td class="px-4 py-2 border text-left">'.$payee['amount_paid'].'</td>
                                                                        <td class="px-4 py-2 border text-left">'.$payee['income_amount'].'</tdh>
                                                                        <td class="px-4 py-2 border text-left">'.$payee['income_date'].'</td>
                                                                    </tr>';

                                                                } else if (esc(session()->get('role_name')) == 'Admin'){
                                                                    echo '<tr class="bg-gray-200">
                                                                        <td class="px-4 py-2 border text-left">'.chunk_split($payee['ref_code'], 4, ' ').'</td>
                                                                        <td class="px-4 py-2 border text-left">'.$payee['first_name'].' '.$payee['last_name'].'</tdh>
                                                                        <td class="px-4 py-2 border text-left">'.$payee['payee_rank_name'].'</td>
                                                                        <td class="px-4 py-2 border text-left">'.$payee['amount_paid'].'</td>
                                                                        <td class="px-4 py-2 border text-left">'.$payee['receiver_first_name'].' '.$payee['receiver_last_name'].'</tdh>
                                                                        <td class="px-4 py-2 border text-left">'.$payee['receiver_ref_code'].'</tdh>
                                                                        <td class="px-4 py-2 border text-left">'.$payee['income_amount'].'</tdh>
                                                                        <td class="px-4 py-2 border text-left">'.$payee['income_date'].'</td>
                                                                    </tr>';
                                                                    
                                                                }
                                                            }

                                                        }
                                                    }?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                                                    <!-- array(2) {
                                                                ["title"]=>
                                                                string(12) "Manage Users"
                                                                ["payees"]=>
                                                                array(1) {
                                                                    [0]=>
                                                                    array(9) {
                                                                    ["user_id"]=>
                                                                    string(2) "82"
                                                                    ["income_type"]=>
                                                                    string(6) "direct"
                                                                    ["income_amount"]=>
                                                                    string(6) "405.00"
                                                                    ["income_date"]=>
                                                                    string(19) "2025-08-26 11:20:36"
                                                                    ["payee_user_id"]=>
                                                                    string(2) "83"
                                                                    ["first_name"]=>
                                                                    string(6) "Ajay06"
                                                                    ["last_name"]=>
                                                                    string(6) "Sharma"
                                                                    ["payee_rank_name"]=>
                                                                    string(4) "User"
                                                                    ["amount_paid"]=>
                                                                    string(7) "8100.00"
                                                                    }
                                                                }
                                                                } -->

                        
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
    
    <!-- third party js -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="<?= base_url('assets/libs/datatables.net/js/jquery.dataTables.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-buttons/js/buttons.html5.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-buttons/js/buttons.flash.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-buttons/js/buttons.print.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-keytable/js/dataTables.keyTable.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-select/js/dataTables.select.min.js') ?>"></script>
    <!-- third party js ends -->

    <!-- App js -->
        <script src="<?=site_url("assets/js/app.js?v=20261026")?>"></script>
    <!-- <script src="assets/js/app.js"></script> -->
    
    <script>
        "use strict";

        $('#directTeamTable').DataTable({
                    responsive: true,
                    "lengthMenu": [ [25, 50, 100, -1], [25, 50, 100, "All"] ],
                    "pageLength": 25, // Sets the default to 25 rows per page
                    "processing": true,  // Show a "processing" indicator
                    "responsive":true,
                    });
    </script>

</body>


</html>