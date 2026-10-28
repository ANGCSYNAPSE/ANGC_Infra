<?= view('layouts/header'); ?>

    <!-- plugins -->
    <link href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css')?>" rel="stylesheet" type="text/css" />
    <!-- Plugins css -->
     <link href="<?= base_url('assets/libs/select2/css/select2.min.css') ?>" rel="stylesheet" type="text/css" />
        <link href="<?= base_url('assets/libs/multiselect/css/multi-select.css') ?>" rel="stylesheet" type="text/css" />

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
                                <h4 class="page-title">User Payment History</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">ANGC Infra</a></li>
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                                        <li class="breadcrumb-item active">Payment History</li>
                                    </ol>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->
                    
                    <?php 
                        $uv = esc(session()->get('verified'));
                        $uarray = [2,4,6,7,9];
                        if (in_array($uv, $uarray)) { ?>

                            <!-- All Payment History fopr Selectd User -->
                            <div class="row">
                                <div class="col-lg-12">
                                    <?= view('partials/_project_scope', [
                                            'projectScope'     => $projectScope     ?? null,
                                            'projectScopeName' => $projectScopeName ?? 'All Projects',
                                            'scopeProjects'    => $scopeProjects    ?? [],
                                            'scopeIsMulti'     => $scopeIsMulti     ?? false,
                                    ]) ?>

                                    <div class="card">
                                        <div class="card-header">
                                            <h4 class="card-title">My Payment History</h4>
                                        </div>
                                        <div class="card-body">
                                            <!-- Hidden input field to hold the CSRF token -->
                                            <?= csrf_field() ?>
                                            
                                            <table id="purchaseHistoryTable" class="table table-responsive" style="width:100%">
                                                <thead>
                                                    <tr class="bg-gray-200">
                                                        <th class="px-4 py-2 border text-left">User ID</th> 
                                                        <th class="px-4 py-2 border text-left">User Name</th> 
                                                        <th class="px-4 py-2 border text-left">Project</th> 
                                                        <th class="px-4 py-2 border text-left">Transaction ID</th>
                                                        <th class="px-4 py-2 border text-left">Date</th>
                                                        <th class="px-4 py-2 border text-left">Amount Billed</th>
                                                        <th class="px-4 py-2 border text-left">Amount Paid</th>
                                                        <th class="px-4 py-2 border text-left">Transaction Slip</th>
                                                        <th class="px-4 py-2 border text-left">Status</th>
                                                        <th class="px-4 py-2 border text-left">Notes</th>


                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach($payments as $payment){
                                                        echo '<tr class="bg-gray-200">
                                                                    <td class="px-4 py-2 border text-left">'.chunk_split($payment['ref_code'], 4, ' ').'</td>
                                                                    <td class="px-4 py-2 border text-left">'.$payment['first_name'].' '.$payment['last_name'].'</td>
                                                                    <td class="px-4 py-2 border text-left">'.$payment['project_name'].'</td>
                                                                    <td class="px-4 py-2 border text-left">'.$payment['transaction_id'].'</tdh>
                                                                    <td class="px-4 py-2 border text-left">'.$payment['created_at'].'</td>
                                                                    <td class="px-4 py-2 border text-left">'.$payment['amount_billed'].'</td>
                                                                    <td class="px-4 py-2 border text-left">'.$payment['amount_paid'].'</tdh>
                                                                    <td class="px-4 py-2 border text-left">View </td>
                                                                    <td class="px-4 py-2 border text-left">'.$payment['status'].'</td>
                                                                    <td class="px-4 py-2 border text-left">'.$payment['notes'].'</td>
                                                                </tr>';

                                                    }?>
                                                </tbody>
                                            </table>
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
    
    <script src="<?=site_url('assets/libs/select2/js/select2.min.js') ?>"></script>
    <script src="<?=site_url('assets/libs/multiselect/js/jquery.multi-select.js') ?>"></script>


    <!-- App js -->
        <script src="<?=site_url("assets/js/app.js?v=20261026")?>"></script>
    <!-- <script src="assets/js/app.js"></script> -->
    
    <script>
        "use strict";

        var Components = function() {};


        //initializing Custom Select
        Components.prototype.initCustomSelect = function() {
            $('[data-plugin="customselect"]').select2();
        }

        $('#purchaseHistoryTable').DataTable({
            "lengthMenu": [ [25, 50, 100, -1], [25, 50, 100, "All"] ],
            "pageLength": 25, // Sets the default to 25 rows per page
            "processing": true,  // Show a "processing" indicator
            "responsive":true,
        });
    </script>

</body>


</html>