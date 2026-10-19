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
    <!-- Bootstrap Icons CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Config js -->
    <script src="<?= base_url('assets/js/config.js');?>"></script>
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
                                <h4 class="page-title">My Direct Team</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">GSIPL</a></li>
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                                        <li class="breadcrumb-item active">Direct Team</li>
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
                                            <h4 class="card-title">View All Verified Users</h4>
                                        </div>
                                        <div class="card-body">
                                            <!-- Hidden input field to hold the CSRF token -->
                                            <?= csrf_field() ?>
                                            <table id="directTeamTable" class="table table-responsive" style="width:100%">
                                                <thead>
                                                    <tr class="bg-gray-200">
                                                        <th class="px-4 py-2 border text-left">ID</th>
                                                        <th class="px-4 py-2 border text-left">Name</th>
                                                        <th class="px-4 py-2 border text-left">Options</th>
                                                        <th class="px-4 py-2 border text-left">Email</th>
                                                        <th class="px-4 py-2 border text-left">Phone</th>
                                                        <th class="px-4 py-2 border text-left">Percentage</th>
                                                        <th class="px-4 py-2 border text-left">Rank</th>
                                                        <th class="px-4 py-2 border text-left">Total Investment</th>
                                                        <th class="px-4 py-2 border text-left">Status</th>
                                                        <th class="px-4 py-2 border text-left">Date/Time</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach($users as $user){
                                                        $viewUrl = site_url('profile/viewuser/').$user['id'];
                                                        // $treeUrl = site_url('/network/view/').$user['id'];team/usertreview
                                                        $treeUrl = site_url('/team/usertreview/').$user['id'];
                                                        echo '<tr class="bg-gray-200">
                                                                    <td class="px-4 py-2 border text-left">'.chunk_split($user['ref_code'], 4, ' ').'</td>
                                                                    <td class="px-4 py-2 border text-left">'.$user['first_name'].' '.$user['last_name'].'</tdh>
                                                                    <td>
                                                                        <div class="d-flex gap-2 flex-wrap">
                                                                            <a href='.$viewUrl.' class="btn btn-warning" data-bs-toggle="tooltip" data-bs-placement="top" title="View User" aria-label="View User">
                                                                                <i class="bi bi-person-bounding-box"></i>
                                                                            </a>
                                                                            <a href='.$treeUrl.' class="btn btn-secondary" data-bs-toggle="tooltip" data-bs-placement="top" title="View Tree" aria-label="View Tree">
                                                                                <i class="bi bi-tree-fill"></i>
                                                                            </a>
                                                                            
                                                                        </div>
                                                                    </td>
                                                                    <td class="px-4 py-2 border text-left">'.$user['email'].'</td>
                                                                    <td class="px-4 py-2 border text-left">'.$user['mobile'].'</td>
                                                                    <td class="px-4 py-2 border text-left">'.$user['rankvalue'].'</tdh>
                                                                    <td class="px-4 py-2 border text-left">'.$user['rankname'].'</td>
                                                                    <td class="px-4 py-2 border text-left">'.$user['total'].'</td>
                                                                    <td class="px-4 py-2 border text-left">'.$user['status'].'</td>
                                                                    <td class="px-4 py-2 border text-left">'.$user['created_at'].'</td>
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
    <!-- 2. JSZip BEFORE buttons -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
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
        <script src="<?=site_url("assets/js/app.js")?>"></script>
    <!-- <script src="assets/js/app.js"></script> -->
    
    <script>
        "use strict";

        $('#directTeamTable').DataTable({
                    responsive: true,
                    "lengthMenu": [ [25, 50, 100, -1], [25, 50, 100, "All"] ],
                    "pageLength": 25, // Sets the default to 25 rows per page
                    "processing": true,  // Show a "processing" indicator
                    "responsive":true,
                    "columnDefs": [
                            { "width": "12%", "targets": 2 },
                            // ... define other widths
                        ],
                    dom: 'Bfrtip',   // <-- ADD THIS
                    buttons: ['excel', 'print'],
                    });
        table.buttons().container()
                .appendTo('#directTeamTable_wrapper .col-md-6:eq(0)');
    </script>

</body>


</html>