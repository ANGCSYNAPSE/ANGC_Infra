<!DOCTYPE html>
<html lang="en">
    
<head>
        <meta charset="utf-8" />
        <title>Users | Nivara Grand</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content=""A fully featured System To Generate Earnings" name="description" />
        <meta content="iMolecule" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <!-- App favicon -->
        <link rel="shortcut icon" href="<?= base_url('assets/images/favicon.ico') ?>">

        <!-- third party css -->
        <link href="<?= base_url('assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
        <link href="<?= base_url('assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
        <link href="<?= base_url('assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
        <link href="<?= base_url('assets/libs/datatables.net-select-bs4/css/select.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />

		<!-- Icons CSS -->
        <link href="<?= base_url('assets/css/icons.min.css') ?>" rel="stylesheet" type="text/css" />

        <!-- App CSS -->
        <link href="<?= base_url('assets/css/app.min.css') ?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />

        <!-- Config js -->
        <script src="<?= base_url('assets/js/config.js?v=20261026') ?>"></script>

    </head>

    <body>

        <!-- Begin page -->
        <div id="wrapper">

            <!-- Topbar Start -->
            <?= view('layouts/topbar'); ?> 
            <!-- end Topbar -->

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
                                    <h4 class="page-title">Withdrawals</h4>
                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">GSIPL</a></li>
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                                            <li class="breadcrumb-item active">Approved Withdrawals</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">View My Approved WithDrawals</h4>
                                    </div>
                                    <div class="card-body">
                                        <!-- Hidden input field to hold the CSRF token -->
                                        <?= csrf_field() ?>
                                        <table id="withdrawaltable" class="table table-responsive" >
                                            <thead>
                                                <tr class="bg-gray-200">
                                                    <th class="px-4 py-2 border text-left">ID</th>
                                                    <th class="px-4 py-2 border text-left">Name</th>
                                                    <th class="px-4 py-2 border text-left">Email</th>
                                                    <th class="px-4 py-2 border text-left">Withdrawal Date</th>
                                                    <th class="px-4 py-2 border text-left">Requested Amount</th>
                                                    <th class="px-4 py-2 border text-left">Approved Amount (Minus TDS)</th>
                                                    <th class="px-4 py-2 border text-left text-danger">TDS @ 2% (on approved amount)</th>
                                                    <th class="px-4 py-2 border text-left text-warning">CN Amount</th>
                                                    <th class="px-4 py-2 border text-left text-warning">CN Adjusted</th>
                                                    <th class="px-4 py-2 border text-left text-success">CN Balance</th>
                                                    <!-- <th class="px-4 py-2 border text-left">PAN card</th>
                                                    <th class="px-4 py-2 border text-left">GST</th> -->
                                                    <?= (esc(session()->get('role_name')) == 'Admin')? '<th class="px-4 py-2 border text-left">View Details & Verify Withdrawal</th>' : '' ?>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <!-- Data will be loaded here by DataTables -->
                                                <?php $w = 1; 
                                                    foreach ($withdrawals as $x): 
                                                        $as         = (float)esc($x['adjusted_against_creditnote']);
                                                        $cnAmount   = (float)esc($x['total_cn_amount']);
                                                        $cnAdjusted = (float)esc($x['total_cn_adjusted']);
                                                        $cnBalance  = max(0, $cnAmount - $cnAdjusted);
                                                        $released   = (float)esc($x['amount_released']);
                                                        $tds        = round($released * 0.02, 2);
                                                        $net        = round($released - $tds - $as, 2);
                                                         ?>
                                                        <tr>
                                                            <td><?= esc($w) ?></td>
                                                            <td><?= esc($x['first_name']) ?> <?= esc($x['last_name']) ?></td>
                                                            <td><?= esc($x['email']) ?></td>
                                                            <td><?= esc($x['requested_at']) ?></td>
                                                            <td><?= esc($x['amount_requested']) ?></td>
                                                            <td><?= number_format($net, 2) ?></td>
                                                            <td class="text-danger"><?= number_format($tds, 2) ?></td>
                                                            <td class="text-warning"><?= number_format($cnAmount, 2) ?></td>
                                                            <td class="text-warning"><?= number_format($as, 2) ?></td>
                                                            <td class="text-success"><?= number_format($cnBalance, 2) ?></td>
                                                            
                                                            <?= (esc(session()->get('role_name')) == 'Admin') ? '<td class="px-4 py-2 border text-left">
                                                                <a href="javascript:void(0);" 
                                                                    class="btn btn-success btn-sm shadow-sm" 
                                                                    data-id="'. esc($x['id']) .'" 
                                                                    data-amount="'. esc($x['net_payable']) .'" 
                                                                    data-total="'. esc($x['amount_requested']) .'" 
                                                                    data-released="'. esc($x['amount_released']) .'"
                                                                    data-tds="'. number_format($x['amount_released'] * 0.02, 2, '.', '') .'"
                                                                    data-adjusted="'. number_format($as, 2, '.', '') .'"
                                                                    data-cn-amount="'. number_format($cnAmount, 2, '.', '') .'"
                                                                    data-cn-adjusted="'. number_format($cnAdjusted, 2, '.', '') .'"
                                                                    data-cn-balance="'. number_format($cnBalance, 2, '.', '') .'"
                                                                    data-user="'. esc($x['first_name'] . ' ' . $x['last_name']) .'" 
                                                                    data-bankname="'. esc($x['user_bank_name'] ?? 'No Default Bank') .'"
                                                                    data-bankaccount="'. esc($x['user_bank_account'] ?? 'N/A') .'"
                                                                    onclick="showCompleteModal(this)">
                                                                    <i class="bi bi-check-circle"></i> Complete
                                                                </a>
                                                            </td>' : '' ?>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>     
                        <!-- end page title -->  
                        
                    </div> <!-- container -->
                    <!-- Admin Complete Withdrawal Modal -->
                    <div class="modal fade" id="completeWithdrawalModal" tabindex="-1" aria-labelledby="completeWithdrawalModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow-lg rounded-4">
                                
                                <div class="modal-header border-bottom bg-light rounded-top-4 py-3 px-4">
                                    <h5 class="modal-title fw-bold text-dark d-flex align-items-center" id="completeWithdrawalModalLabel">
                                        <i class="bi bi-check-circle text-success me-2 fs-4"></i> Complete Withdrawal
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <!-- Note: enctype="multipart/form-data" is required for file uploads -->
                                <form id="completeWithdrawalForm" method="POST" action="" enctype="multipart/form-data">
                                    <?= csrf_field() ?>
                                    <div class="modal-body p-4 bg-white">
                                        
                                        <!-- <div class="alert alert-info rounded-3 shadow-sm mb-4">
                                            <strong>Requested Amount:</strong> ₹<span id="cwRequestedAmount">0.00</span><br>
                                            <strong>User:</strong> <span id="cwUserName">--</span>
                                        </div> -->
                                        <div class="alert alert-info rounded-3 shadow-sm mb-4">
                                            <strong>Original Requested:</strong> ₹<span id="cwTotalAmount">0.00</span><br>
                                            <strong>Approved / Released:</strong> ₹<span id="cwReleasedAmount">0.00</span><br>
                                            <strong class="text-danger">TDS @ 2%:</strong> <span class="text-danger">-₹<span id="cwTdsAmount">0.00</span></span><br>
                                            <hr class="my-2 border-secondary">
                                            <strong class="text-warning">Credit Note Amount:</strong> <span class="text-warning">₹<span id="cwCnAmount">0.00</span></span><br>
                                            <strong class="text-warning">Credit Note Adjusted:</strong> <span class="text-warning">-₹<span id="cwAdjustedAmount">0.00</span></span><br>
                                            <strong class="text-success">Credit Note Balance:</strong> <span class="text-success">₹<span id="cwCnBalance">0.00</span></span><br>
                                            <hr class="my-2 border-secondary">
                                            <strong>Net Payable (after TDS):</strong> ₹<span id="cwRequestedAmount" class="fs-5 text-success fw-bold">0.00</span><br>
                                            <strong>User:</strong> <span id="cwUserName">--</span><br>
                                            <hr class="my-2 border-secondary">
                                            <strong>Transfer To:</strong> <span id="cwBankName" class="text-primary fw-bold">--</span> 
                                            (A/c: <span id="cwBankAccount" class="fw-bold">--</span>)
                                        </div>

                                        <div class="mb-3">
                                            <label for="amount_released" class="form-label fw-bold text-dark">Amount Released (₹) <span class="text-danger">*</span></label>
                                            <input type="number" step="0.01" class="form-control" id="amount_released" name="amount_released" required placeholder="e.g. 850.50">
                                        </div>

                                        <div class="mb-3">
                                            <label for="payment_method" class="form-label fw-bold text-dark">Payment Method <span class="text-danger">*</span></label>
                                            <select class="form-select" id="payment_method" name="payment_method" required>
                                                <option value="" disabled selected>Select method...</option>
                                                <option value="Bank Transfer">Bank Transfer</option>
                                                <option value="IMPS">IMPS</option>
                                                <option value="NEFT">NEFT</option>
                                                <option value="Cheque">Cheque</option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label for="transaction_id" class="form-label fw-bold text-dark">Transaction ID / UTR <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="transaction_id" name="transaction_id" required placeholder="Enter Transaction ID">
                                        </div>

                                        <div class="mb-3">
                                            <label for="screenshot" class="form-label fw-bold text-dark">Payment Screenshot <span class="text-danger">*</span></label>
                                            <input class="form-control" type="file" id="screenshot" name="screenshot" accept="image/png, image/jpeg, image/jpg" required>
                                            <div class="form-text text-muted">Upload PNG or JPG image only (Max 2MB).</div>
                                        </div>

                                    </div>
                                    
                                    <div class="modal-footer bg-light border-top rounded-bottom-4">
                                        <button type="button" class="btn btn-outline-secondary fw-semibold px-4" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-success fw-semibold px-4 shadow-sm">Mark as Completed</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                </div> <!-- content -->

                <!-- Footer -->
                <?= view('layouts/adminfooter.php') ?>

            </div>

            <!-- ============================================================== -->
            <!-- End Page content -->
            <!-- ============================================================== -->


        </div>
        <!-- END wrapper -->

        <!-- Theme Settings -->
        <?= view('layouts/themesettings'); ?>

        <!-- Vendor js -->
        <script src="<?= base_url('assets/js/vendor.min.js')?>"></script>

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

        <style>
            /* Custom CSS to add padding to all table cells */
            #withdrawaltable th, #withdrawaltable td {
                padding: 12px;
                border: 1px solid #e2e8f0; /* Added a light gray border */
            }
        </style>
        <!-- Datatables init -->
        <script src="<?= base_url('assets/js/pages/datatables.init.js')?>"></script>

        <!-- App js -->
        <script src="<?= base_url('assets/js/app.js?v=20261026')?>"></script>

        <script>
            $(document).ready(function() {

                $('#withdrawaltable').DataTable({
                    "lengthMenu": [ [25, 50, 100, -1], [25, 50, 100, "All"] ],
                    "pageLength": 25, // Sets the default to 25 rows per page
                    "processing": true,  // Show a "processing" indicator
            });
        });
        </script>

        <script>

            function showCompleteModal(element) {
                let withdrawalId   = element.getAttribute('data-id');
                let netAmount      = element.getAttribute('data-amount');
                let totalAmount    = element.getAttribute('data-total');
                let releasedAmt    = element.getAttribute('data-released');
                let tdsAmount      = element.getAttribute('data-tds');
                let adjustedAmount = element.getAttribute('data-adjusted');
                let cnAmount       = element.getAttribute('data-cn-amount');
                let cnAdjusted     = element.getAttribute('data-cn-adjusted');
                let cnBalance      = element.getAttribute('data-cn-balance');
                let userName       = element.getAttribute('data-user');
                let bankName       = element.getAttribute('data-bankname');
                let bankAccount    = element.getAttribute('data-bankaccount');

                let released    = parseFloat(releasedAmt)    || 0;
                let tds         = parseFloat(tdsAmount)       || 0;
                let adjusted    = parseFloat(adjustedAmount)  || 0;
                let netAfterTds = released - tds - adjusted;

                document.getElementById('cwTotalAmount').innerText     = parseFloat(totalAmount).toFixed(2);
                document.getElementById('cwReleasedAmount').innerText  = released.toFixed(2);
                document.getElementById('cwTdsAmount').innerText       = tds.toFixed(2);
                document.getElementById('cwCnAmount').innerText        = parseFloat(cnAmount).toFixed(2);
                document.getElementById('cwAdjustedAmount').innerText  = adjusted.toFixed(2);
                document.getElementById('cwCnBalance').innerText       = parseFloat(cnBalance).toFixed(2);
                document.getElementById('cwRequestedAmount').innerText = netAfterTds.toFixed(2);
                document.getElementById('cwUserName').innerText        = userName;
                document.getElementById('cwBankName').innerText        = bankName;
                document.getElementById('cwBankAccount').innerText     = bankAccount;

                document.getElementById('amount_released').value = netAfterTds.toFixed(2);

                document.getElementById('completeWithdrawalForm').action = '<?= base_url('withdrawals/completeWithdrawal/') ?>' + withdrawalId;

                var cwModal = new bootstrap.Modal(document.getElementById('completeWithdrawalModal'));
                cwModal.show();
            }

            // Add an event listener to the payment method dropdown
            document.addEventListener('DOMContentLoaded', function() {
                const paymentMethodSelect = document.getElementById('payment_method');
                const transactionLabel = document.querySelector('label[for="transaction_id"]');
                const transactionInput = document.getElementById('transaction_id');

                if (paymentMethodSelect) {
                    paymentMethodSelect.addEventListener('change', function() {
                        if (this.value === 'Cheque') {
                            transactionLabel.innerHTML = 'Cheque No <span class="text-danger">*</span>';
                            transactionInput.placeholder = 'Enter Cheque Number';
                        } else {
                            transactionLabel.innerHTML = 'Transaction ID / UTR <span class="text-danger">*</span>';
                            transactionInput.placeholder = 'Enter Transaction ID';
                        }
                    });
                }
            });
        </script>
        
    </body>

</html>