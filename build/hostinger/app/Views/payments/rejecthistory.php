<?= view('layouts/header'); ?>

    <!-- plugins -->
    <link href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css')?>" rel="stylesheet" type="text/css" />
    <!-- Plugins css -->
    <link href="<?= base_url('assets/libs/select2/css/select2.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/multiselect/css/multi-select.css') ?>" rel="stylesheet" type="text/css" />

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
    <style>
        .pricing{border:2px solid #f45d3d;background-color:#f2f5ff}.business{font-size:20px;font-weight:500}.plan{color:#aba4a4}.dollar{font-size:26px;color:#6b6b6f}.amount{font-size:30px;font-weight:500}.year{font-size:20px;color:#6b6b6f;margin-top: 19px}.detail{font-size:22px;font-weight:500}.cvv{height: 44px;width: 73px;border: 2px solid #eee}.cvv:focus{box-shadow: none;border: 2px solid #f45d3d}.email-text{height: 55px;border: 2px solid #eee}.email-text:focus{box-shadow: none;border: 2px solid #f45d3d}.payment-button{height: 70px;font-size: 20px}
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
                                <h4 class="page-title">User Received Payment Details</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">ANGC Infra</a></li>
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                                        <li class="breadcrumb-item active">All Payment Received From User</li>
                                    </ol>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->
                    
                    <?php 
                        $uv = esc(session()->get('verified'));
                        $uarray = [4,8];
                    if (in_array($uv, $uarray)) { ?>

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">View All Received Payments</h4>
                                    </div>
                                    <div class="card-body">
                                        <!-- Hidden input field to hold the CSRF token -->
                                        <?= csrf_field() ?>
                                        <table id="receivedTable" class="table table-responsive" style="width:100%">
                                            <thead>
                                                <tr class="bg-gray-200">
                                                    <th class="px-4 py-2 border text-left">Sale ID</th>
                                                    <th class="px-4 py-2 border text-left">Options</th>
                                                    <th class="px-4 py-2 border text-left">Status</th>
                                                    <th class="px-4 py-2 border text-left">Broker - Investor</th>
                                                    <th class="px-4 py-2 border text-left">Name</th>
                                                    <th class="px-4 py-2 border text-left">Units Sold</th>
                                                    <th class="px-4 py-2 border text-left">Date</th>
                                                    <th class="px-4 py-2 border text-left">Amount Billed</th>
                                                    <th class="px-4 py-2 border text-left">Paid</th>
                                                    <th class="px-4 py-2 border text-left">Balance</th>
                                                    <th class="px-4 py-2 border text-left">Method</th>
                                                    <th class="px-4 py-2 border text-left">Trans Id</th>
                                                    
                                                    <!--th class="px-4 py-2 border text-left">Notes</th-->
                                                    
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach($payments as $payment){
                                                    $option = '<button class="btn btn-success" disabled>Verified</button>';
                                                    if ($payment['status'] == 'Rejected'){
                                                        // $option = '<button class="btn btn-warning" data-id="'.$payment['sale_id'].'">Verify Payment</button>';
                                                        $option = '<button class="btn btn-danger action-button" type="button" data-id="'.$payment['sale_id'].'" data-bi="'.$payment['broker_investor'].'" onclick="showPayment()" >Rejected Payment</button>';
                                                    }
                                                    echo '<tr class="bg-gray-200">
                                                                <td class="px-4 py-2 border text-left">'.$payment['sale_id'].'</td>
                                                                <td class="px-4 py-2 border text-left">'.$option.'</td>
                                                                <td class="px-4 py-2 border text-left">'.$payment['status'].'</td>
                                                                <td class="px-4 py-2 border text-left">'.$payment['broker_investor'].'</tdh>
                                                                <td class="px-4 py-2 border text-left">'.esc($payment['first_name']).' '.esc($payment['last_name']).'</tdh>
                                                                <td class="px-4 py-2 border text-left">'.$payment['sold_units'].'</td>
                                                                <td class="px-4 py-2 border text-left">'.$payment['payment_date'].'</td>
                                                                <td class="px-4 py-2 border text-left">'.$payment['amount_billed'].'</tdh>
                                                                <td class="px-4 py-2 border text-left">'.$payment['amount_paid'].'</td>
                                                                <td class="px-4 py-2 border text-left">'.$payment['balance'].'</td>
                                                                <td class="px-4 py-2 border text-left">'.esc($payment['payment_method']).'</td>
                                                                <td class="px-4 py-2 border text-left">'.esc($payment['transaction_id']).'</td>
                                                                
                                                                <!--td class="px-4 py-2 border text-left">'.esc($payment['notes']).'</td-->
                                                                
                                                            </tr>';

                                                }?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Verify Payment Modal -->
                        <div class="modal share fade" id="paymentModel" tabindex="-1" aria-labelledby="paymentModelLabel" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-xl">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="paymentModelLabel">Verify Payment</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="card p-3"> 
                                            <div> 
                                                <h4 class="heading">Rejected Payment details</h4> 
                                            </div> 
                                            <div class="pricing p-3 rounded mt-2 d-flex justify-content-between"> 
                                                <div class="images d-flex flex-row align-items-center"> 
                                                    <div class="d-flex flex-column ml-4"> 
                                                        <span class="business" id="splan"></span> 
                                                    </div> 
                                                </div> 
                                                <!--pricing table--> 
                                                <div class="d-flex flex-row align-items-center"> 
                                                    <sup class="dollar font-weight-bold">&#8377</sup> 
                                                    <span class="amount ml-1 mr-1" id="samt"></span>  
                                                </div> 
                                                <!-- /pricing table--> 
                                            </div> 
                                            <span class="detail mt-2">Bank Account details</span> 
                                            <div class="row credit rounded mt-2 d-flex justify-content-between align-items-center"> 
                                                <div class="d-flex flex-row align-items-center"> 
                                                    <div class="d-flex flex-column ml-3"> 
                                                         
                                                        <table class="table table-bordered">
                                                            <tr>
                                                                <td>User Name - (Investor)</td>
                                                                <td><span class="business" id="username"</span></td>
                                                            </tr>
                                                            <tr>
                                                                
                                                            </tr>
                                                            <tr>
                                                                <td>Project Name Number</td>
                                                                <td><span id="project"</span></td>
                                                            </tr>
                                                            <tr>
                                                                
                                                            </tr>
                                                            <tr>
                                                                <td>Payemnt Date</td>
                                                                <td><span id="paydate"</span></td>
                                                            </tr>
                                                            <tr>
                                                                
                                                            </tr>
                                                            <tr>
                                                                <td>Payment Mode</td>
                                                                <td><span id="paymode"</span></td>
                                                            </tr>
                                                            <tr>
                                                                
                                                            </tr>
                                                            <tr>
                                                                <td>Transaction ID</td>
                                                                <td><span id="transid"</span></td>
                                                            </tr>
                                                            <tr>
                                                                
                                                            </tr>
                                                        </table>   
                                                    </div> 
                                                    <div class="d-flex flex-column ml-3"> 
                                                         
                                                        <table class="table table-bordered">
                                                            <tr>
                                                                <td>Payment Slip To Verify</td>
                                                            
                                                            </tr>
                                                            <tr>
                                                                <td><img src="" alt="Payment-receipt" class="" width=600 id="paymentpic"></td>
                                                            </tr>
                                                            
                                                        </table>   
                                                    </div> 
                                                </div> 
                                                
                                            </div> 
                                            <h6 class="detail mt-2 text-primary">Provide Payment Transaction ID</h6>
                                            
                                            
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
    <!-- <script src="assets/js/vendor.min.js"></script> -->

    <!-- third party js -->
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
        var table = $('#receivedTable').DataTable({
            "lengthMenu": [ [25, 50, 100, -1], [25, 50, 100, "All"] ],
            "pageLength": 25, // Sets the default to 25 rows per page
            "processing": true,  // Show a "processing" indicator
            "responsive":true,
        });

        function showPayment(){
            const clickedButton = event.target.closest('.action-button');

            // Check if the clicked element (or its closest parent) is a button we care about
            if (clickedButton) {
                // Read the data-id attribute directly from the button
                const dataId = clickedButton.getAttribute('data-id');
                const dataBi = clickedButton.getAttribute('data-bi');
                console.log(dataId);
                console.log(dataBi);
                const apiUrl = '<?= site_url('payments/getpaydetails') ?>' + '/' + dataId;
                $.ajax({
                    url: apiUrl,
                    method: 'GET', // Using GET to fetch data.
                    dataType: 'json', // Expecting a JSON response from the server.
                    success: function(response) {
                        // $("#projdet").removeClass("d-none");    //Show Project Details
                        console.log(response);
                        if (response.bi.bi == "Investor"){
                            document.getElementById('username').innerHTML = response.response.payments.first_name +' '+response.response.payments.last_name;
                            document.getElementById('project').innerHTML = response.response.payments.project_name;

                        } else {
                            document.getElementById('username').innerHTML = response.response.payments.first_name +' '+response.response.payments.last_name;
                            document.getElementById('project').innerHTML = "Broker "+response.response.payments.project_name ;                    //Project Name

                        }
                        document.getElementById('id').value = response.response.payments.id;
                            document.getElementById('pid').value = response.response.payments.id;
                            document.getElementById('pyid').value = response.response.payments.id;
                            document.getElementById('units').value = response.response.payments.sold_units;
                            document.getElementById('unit').value = response.response.payments.sold_units;
                            document.getElementById('prid').value = response.response.payments.project_id;
                            document.getElementById('sale_id').value = response.response.payments.sale_id;
                            document.getElementById('paydate').innerHTML = response.response.payments.payment_date;
                            document.getElementById('paymode').innerHTML = response.response.payments.payment_method;
                            document.getElementById('transid').innerHTML = response.response.payments.transaction_id;
                            document.getElementById('splan').innerHTML = response.response.payments.broinv;
                            document.getElementById('samt').innerHTML = response.response.payments.amount_paid;
                            document.getElementById('paymentpic').src = response.response.payments.payment_pic_url || ('<?= site_url() ?>' + response.response.payments.payment_pic)
                        

                        // Create a new Bootstrap Modal instance
                        const modal = new bootstrap.Modal(paymentModel, {
                        backdrop: 'static', // This is the key setting
                            keyboard: false     // This also prevents closing with the ESC key
                        });

                        // Show the modal
                        modal.show();

                        


                    },
                    error: function(xhr, status, error) {
                        // Handle errors
                        console.error(error);
                        alert('Payment Data Error. Try Again Later!')
                    }
                });
            }
            
            // $('#paymentMethod').select2({
            //                 dropdownParent: $('#paymentModel  .modal-content') 
            //             });

            
        }
    </script>

</body>


</html>