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
                                <h4 class="page-title">My Leader Board</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">GSIPL</a></li>
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                                        <li class="breadcrumb-item active">Leader Board</li>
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
                                            <table id="leaderboardTable" class="table table-responsive" >
                                                <thead>
                                                    <tr class="bg-gray-200">
                                                        <th class="px-4 py-2 border text-left">ID</th>
                                                        <th class="px-4 py-2 border text-left">Name</th>
                                                        <th class="px-4 py-2 border text-left">Email</th>
                                                        <th class="px-4 py-2 border text-left">Phone</th>
                                                        <th class="px-4 py-2 border text-left">Sponsor ID</th>
                                                        <th class="px-4 py-2 border text-left">Sponsor Name</th>
                                                        <th class="px-4 py-2 border text-left">Sponsor Phone</th>
                                                        <?= (esc(session()->get('role_name')) == 'Admin')? '<th class="px-4 py-2 border text-left">Rank Value</th>':'<th class="px-4 py-2 border text-left">% Rank</th>' ?>
                                                        <th class="px-4 py-2 border text-left">Rank</th>
                                                        <th class="px-4 py-2 border text-left">Team Size</th>
                                                        <th class="px-4 py-2 border text-left">Total Team Investment</th>
                                                        <th class="px-4 py-2 border text-left">Ref Code</th>
                                                        <th class="px-4 py-2 border text-left">Status</th>
                                                        <th class="px-4 py-2 border text-left">Date/Time</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                    <?php $i = 1; $j = 1; ?>
                                                    <?php foreach($users as $user){
                                                        $status = '<span class="badge bg-success">Paid</span>';
                                                        $purchase_value = $user['purchase_value'];
                                                        if ($purchase_value <= 0) {
                                                            $status = '<span class="badge bg-danger">Un-Paid</span>';
                                                        }
                                                        if (esc(session()->get('role_name')) == 'Admin') {
                                                            echo '<tr class="bg-gray-200">
                                                                    <td class="px-4 py-2 border text-left">'.$i.'</td>
                                                                    <td class="px-4 py-2 border text-left">'.$user['user_fname'].' '.$user['user_sname'].'</tdh>
                                                                    <td class="px-4 py-2 border text-left">'.$user['user_email'].'</td>
                                                                    <td class="px-4 py-2 border text-left">'.$user['user_mobile'].'</td>
                                                                    <td class="px-4 py-2 border text-left">'.chunk_split($user['sponsor_id'], 4, ' ').'</td>
                                                                    <td class="px-4 py-2 border text-left">'.$user['sponsor_fname'].' '.$user['sponsor_lname'].'</td>
                                                                    <td class="px-4 py-2 border text-left">'.$user['sponsor_mobile'].'</td>
                                                                    <td class="px-4 py-2 border text-left">'.$user['rank_value'].'</tdh>
                                                                    <td class="px-4 py-2 border text-left">'.$user['rank_name'].'</td>
                                                                    <td class="px-4 py-2 border text-left">'.$user['team_size'].'</td>
                                                                    <td class="px-4 py-2 border text-left">'.$user['team_volume'].'</td>
                                                                    <td class="px-4 py-2 border text-left">'.chunk_split($user['user_refcode'], 4, ' ').'</td>
                                                                    <td class="px-4 py-2 border text-left">'.$status.'</td>
                                                                    <td class="px-4 py-2 border text-left">'.$user['join_date'].'</td>
                                                                </tr>';
                                                        } else {
                                                            if ($j > 1){
                                                                echo '<tr class="bg-gray-200">
                                                                    <td class="px-4 py-2 border text-left">'.$i.'</td>
                                                                    <td class="px-4 py-2 border text-left">'.$user['user_fname'].' '.$user['user_sname'].'</tdh>
                                                                    <td class="px-4 py-2 border text-left">'.$user['user_email'].'</td>
                                                                    <td class="px-4 py-2 border text-left">'.$user['user_mobile'].'</td>
                                                                    <td class="px-4 py-2 border text-left">'.chunk_split($user['sponsor_id'], 4, ' ').'</td>
                                                                    <td class="px-4 py-2 border text-left">'.$user['sponsor_fname'].' '.$user['sponsor_lname'].'</td>
                                                                    <td class="px-4 py-2 border text-left">'.$user['sponsor_mobile'].'</td>
                                                                    <td class="px-4 py-2 border text-left">'.$user['rank_value'].'</tdh>
                                                                    <td class="px-4 py-2 border text-left">'.$user['rank_name'].'</td>
                                                                    <td class="px-4 py-2 border text-left">'.$user['team_size'].'</td>
                                                                    <td class="px-4 py-2 border text-left">'.$user['team_volume'].'</td>
                                                                    <td class="px-4 py-2 border text-left">'.chunk_split($user['user_refcode'], 4, ' ').'</td>
                                                                    <td class="px-4 py-2 border text-left">'.$status.'</td>
                                                                    <td class="px-4 py-2 border text-left">'.$user['join_date'].'</td>
                                                                </tr>';
                                                            }
                                                            
                                                        }
                                                        
                                                        $i++; $j++;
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
    



    <!-- App js -->
        <script src="<?=site_url("assets/js/app.js?v=20261026")?>"></script>
    <!-- <script src="assets/js/app.js"></script> -->
    
    <script>
        "use strict";

        var Components = function() {};


        $('#leaderboardTable').DataTable({
            "lengthMenu": [ [25, 50, 100, -1], [25, 50, 100, "All"] ],
            "pageLength": 25, // Sets the default to 25 rows per page
            "processing": true,  // Show a "processing" indicator
            "responsive":true,
        });
    </script>

</body>


</html>