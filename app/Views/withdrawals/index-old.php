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
                                            <li class="breadcrumb-item active">New Withdrawals</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">View My Pending WithDrawals</h4>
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
                                                    <th class="px-4 py-2 border text-left">Amount Availalbe On Date</th>
                                                    <th class="px-4 py-2 border text-left">Withdrawal Request Date</th>
                                                    <th class="px-4 py-2 border text-left">Requested Amount</th>
                                                    <?= (esc(session()->get('role_name')) == 'Admin')? '<th class="px-4 py-2 border text-left">Actions</th>' : '' ?>
                                                    <!-- <th class="px-4 py-2 border text-left">View Details & Verify Withdrawal</th> -->
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <!-- Data will be loaded here by DataTables -->
                                                <?php $w = 1; 
                                                    foreach ($withdrawals as $x): ?>
                                                        <tr>
                                                            <td><?= esc($w) ?></td>
                                                            <td><?= esc($x['first_name']) ?> <?= esc($x['last_name']) ?></td>
                                                            <td><?= esc($x['email']) ?></td>
                                                            <td><?= esc($x['amount_available']) ?></td>
                                                            <td><?= esc($x['requested_at']) ?></td>
                                                            <td><?= esc($x['amount_requested']) ?></td>
                                                            <?= (esc(session()->get('role_name')) == 'Admin')? '<td class="px-4 py-2 border text-left">' : '' ?>
                                                                <?= (esc(session()->get('role_name')) == 'Admin')? '<a href="javascript:void(0);" class="btn btn-warning action-button" data-id="'.$x['id'].'" data-bi="'.$x['amount_requested'].'" onclick="showPayment(this)">View &amp; Approve</a>' : '' ?> 
                                                                <?= (esc(session()->get('role_name')) == 'Admin')? '<a href="javascript:void(0);" class="btn btn-secondary download-button" data-id="'.$x['id'].'" data-bi="'.$x['amount_requested'].'">Download Invoice</a>' : '' ?>
                                                            <?= (esc(session()->get('role_name')) == 'Admin')? '</td>' : '' ?>
                                                            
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

                </div> <!-- content -->
                <!-- Admin Process Withdrawal Modal -->
                <div class="modal fade" id="adminProcessModal" tabindex="-1" aria-labelledby="adminProcessModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content border-0 shadow-lg rounded-4">
                            
                            <div class="modal-header border-bottom bg-light rounded-top-4 py-3 px-4">
                                <h5 class="modal-title fw-bold text-dark d-flex align-items-center" id="adminProcessModalLabel">
                                    <i class="bi bi-shield-check text-primary me-2 fs-4"></i> Process Withdrawal Request
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>

                            <form id="adminProcessForm" method="POST" action="">
                                <?= csrf_field() ?>
                                <div class="modal-body p-4 bg-white">
                                    
                                    <div class="row mb-4 text-center g-3">
                                        <div class="col-4">
                                            <div class="p-3 bg-light rounded-3 border h-100 d-flex flex-column justify-content-center">
                                                <span class="text-muted small text-uppercase fw-bold">Requested By</span>
                                                <h6 class="mb-0 fw-bold mt-1" id="adminWithdrawalUser">--</h6>
                                                <small class="text-muted" id="adminWithdrawalEmail">--</small>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="p-3 bg-light rounded-3 border h-100 d-flex flex-column justify-content-center">
                                                <span class="text-muted small text-uppercase fw-bold">Transfer To</span>
                                                <h6 class="mb-0 fw-bold mt-1 text-primary" id="adminWithdrawalBank">--</h6>
                                                <small class="text-muted">A/c: <span id="adminWithdrawalAccount" class="fw-bold">--</span></small>
                                                <small class="text-muted">IFSC: <span id="adminWithdrawalIfsc" class="fw-bold">--</span></small> <!-- NEW IFSC LINE -->
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="p-3 bg-primary bg-opacity-10 border border-primary border-opacity-25 rounded-3 h-100 d-flex flex-column justify-content-center">
                                                <span class="text-primary small text-uppercase fw-bold">Amount</span>
                                                <h4 class="mb-0 fw-bold text-primary mt-1">₹<span id="adminWithdrawalAmount">0.00</span></h4>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label fw-bold text-dark">Income Records Used (Currently On-Hold)</label>
                                        <ul class="list-group list-group-flush border rounded-3" id="adminIncomeList" style="max-height: 200px; overflow-y: auto;">
                                            <!-- Incomes will be populated here via JS -->
                                        </ul>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label fw-bold text-dark">User Comments</label>
                                        <textarea class="form-control bg-light" id="adminUserComments" rows="2" readonly disabled></textarea>
                                    </div>

                                    <hr>
                                    <div class="mb-4" id="creditNoteDiv" style="display: none;">
                                        <div class="alert alert-warning border-warning shadow-sm">
                                            <h6 class="fw-bold text-dark mb-1 d-flex align-items-center">
                                                <i class="bi bi-ticket-detailed-fill text-warning fs-5 me-2"></i> Active Credit Note Balance: <span class="ms-1 text-danger">₹<span id="adminCreditBalance">0.00</span></span>
                                            </h6>
                                            <p class="small mb-2 text-dark">You can adjust part or all of the requested withdrawal against the user's outstanding credit notes.</p>
                                            
                                            <label class="form-label fw-bold text-dark small">Adjust Amount (₹)</label>
                                            <input type="number" step="0.01" min="0" class="form-control border-warning bg-white" id="adjust_amount" name="adjust_amount" placeholder="0.00">
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="adminAction" class="form-label fw-bold text-dark">Action</label>
                                        <select class="form-select border-secondary" id="adminAction" name="action" required onchange="toggleRejectReason()">
                                            <option value="" disabled selected>Select an action...</option>
                                            <option value="approve">Approve Request (Send to Processing)</option>
                                            <option value="part_payment">Part Payment (Send to Processing)</option>
                                            <option value="reject">Reject Request & Refund User</option>
                                        </select>
                                    </div>

                                    <div class="mb-3" id="rejectReasonDiv" style="display: none;">
                                        <label for="adminComment" class="form-label fw-bold text-danger">Rejection Reason (Required)</label>
                                        <textarea class="form-control border-danger" id="adminComment" name="admin_comment" rows="3" placeholder="Explain why this request is being rejected..."></textarea>
                                    </div>

                                    <div class="mb-3" id="partPaymentDiv" style="display: none;">
                                        <div class="alert alert-info border-info shadow-sm mb-0">
                                            <h6 class="fw-bold text-dark mb-1 d-flex align-items-center">
                                                <i class="bi bi-cash-coin text-info fs-5 me-2"></i> Part Payment Amount
                                            </h6>
                                            <p class="small mb-2 text-dark">Enter the amount being partially released now. The withdrawal status will move to <strong>Processing</strong> and all linked income records will be marked as <strong>Part Payment</strong>.</p>
                                            <label class="form-label fw-bold text-dark small">Amount to Release Now (₹) <span class="text-danger">*</span></label>
                                            <input type="number" step="0.01" min="0.01" class="form-control border-info bg-white" id="part_payment_amount" name="part_payment_amount" placeholder="0.00">
                                            <div class="form-text text-muted">Must be greater than 0 and less than the total requested amount.</div>
                                        </div>
                                    </div>

                                </div>
                                
                                <div class="modal-footer bg-light border-top rounded-bottom-4">
                                    <button type="button" class="btn btn-outline-secondary fw-semibold px-4" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-dark fw-semibold px-4">Submit Process</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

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

                $(document).on('click', '.download-button', function() {
                    var withdrawalId = $(this).data('id');
                    window.location.href = '<?= base_url('withdrawals/generateInvoicePdf/') ?>' + withdrawalId;
                });

            });


        function showPayment(element) {
            let withdrawalId = element.getAttribute('data-id');
            
            // Clear previous data
            document.getElementById('adminIncomeList').innerHTML = '<li class="list-group-item text-center text-muted"><div class="spinner-border spinner-border-sm me-2"></div> Loading records...</li>';
            document.getElementById('adminAction').value = '';
            toggleRejectReason();

            // Fetch details via AJAX
            fetch('<?= base_url('withdrawals/getDetails/') ?>' + withdrawalId)
                .then(response => response.json())
                .then(data => {
                    if(data.status === 'success') {
                        // Populate Modal details
                        document.getElementById('adminWithdrawalAmount').innerText = parseFloat(data.withdrawal.amount_requested).toFixed(2);
                        document.getElementById('adminWithdrawalUser').innerText = data.withdrawal.first_name + ' ' + data.withdrawal.last_name;
                        document.getElementById('adminWithdrawalEmail').innerText = data.withdrawal.email;
                        // NEW: Populate Bank Details
                        document.getElementById('adminWithdrawalBank').innerText = data.withdrawal.bankname;
                        document.getElementById('adminWithdrawalAccount').innerText = data.withdrawal.accountnumber;
                        document.getElementById('adminWithdrawalIfsc').innerText = data.withdrawal.bankifsc;

                        // NEW: Credit Note Logic
                        let creditBalance = parseFloat(data.withdrawal.credit_note_balance || 0);
                        let withdrawalAmt = parseFloat(data.withdrawal.amount_requested || 0);
                        let creditNoteDiv = document.getElementById('creditNoteDiv');
                        let adjustInput = document.getElementById('adjust_amount');

                        if (creditBalance > 0) {
                            creditNoteDiv.style.display = 'block';
                            document.getElementById('adminCreditBalance').innerText = creditBalance.toFixed(2);
                            
                            // The maximum adjustment allowed is the lesser of the Credit Balance or the Withdrawal Requested
                            adjustInput.max = Math.min(creditBalance, withdrawalAmt).toFixed(2);
                            adjustInput.value = ''; // clear any previous inputs
                        } else {
                            creditNoteDiv.style.display = 'none';
                            adjustInput.value = ''; 
                        }

                        document.getElementById('adminUserComments').value = data.withdrawal.comments || 'No comments provided.';
                        
                        // Populate Income Records
                        let incomeHtml = '';
                        if (data.incomes.length > 0) {
                            data.incomes.forEach(inc => {
                                // Check if a paying user exists, otherwise default to System
                                let payingUser = (inc.gen_first_name) ? `${inc.gen_first_name} ${inc.gen_last_name}` : 'System / Direct';
                                
                                // Format the Payment details
                                let paymentInfo = '';
                                if (inc.payment_id && inc.payment_id !== '0') {
                                    let pDate = inc.payment_date ? new Date(inc.payment_date).toLocaleDateString() : 'N/A';
                                    paymentInfo = `Pymt ID: <strong>${inc.payment_id}</strong> &nbsp;|&nbsp; Date: <strong>${pDate}</strong>`;
                                } else {
                                    paymentInfo = `Earned on: <strong>${new Date(inc.created_at).toLocaleDateString()}</strong>`;
                                }

                                incomeHtml += `
                                <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                    <div>
                                        <div class="mb-1">
                                            <span class="badge bg-secondary text-uppercase me-2" style="font-size: 0.65rem;">${inc.income_type}</span>
                                            <span class="fw-bold text-dark"><i class="bi bi-person-fill text-muted me-1"></i>${payingUser}</span>
                                        </div>
                                        <div class="text-muted" style="font-size: 0.85rem;">
                                            <i class="bi bi-info-circle me-1"></i>${paymentInfo}
                                        </div>
                                    </div>
                                    <span class="fw-bold text-success fs-6">+₹${parseFloat(inc.income_amount).toFixed(2)}</span>
                                </li>`;
                            });
                        } else {
                            incomeHtml = '<li class="list-group-item text-muted text-center py-3">No specific records attached.</li>';
                        }
                        document.getElementById('adminIncomeList').innerHTML = incomeHtml;

                        // Set Form Action Route dynamically
                        document.getElementById('adminProcessForm').action = '<?= base_url('withdrawals/processRequest/') ?>' + withdrawalId;

                        // Show the modal
                        var processModal = new bootstrap.Modal(document.getElementById('adminProcessModal'));
                        processModal.show();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Failed to fetch withdrawal details.');
                });
        }

        function toggleRejectReason() {
            let actionSelect = document.getElementById('adminAction').value;
            let reasonDiv = document.getElementById('rejectReasonDiv');
            let reasonInput = document.getElementById('adminComment');
            let partPaymentDiv = document.getElementById('partPaymentDiv');
            let partPaymentInput = document.getElementById('part_payment_amount');
            let withdrawalAmt = parseFloat(document.getElementById('adminWithdrawalAmount').innerText || 0);
            
            // Hide all conditional divs first
            reasonDiv.style.display = 'none';
            reasonInput.removeAttribute('required');
            partPaymentDiv.style.display = 'none';
            partPaymentInput.removeAttribute('required');

            if (actionSelect === 'reject') {
                reasonDiv.style.display = 'block';
                reasonInput.setAttribute('required', 'required');
            } else if (actionSelect === 'part_payment') {
                partPaymentDiv.style.display = 'block';
                partPaymentInput.setAttribute('required', 'required');
                if (withdrawalAmt > 0) {
                    partPaymentInput.max = (withdrawalAmt - 0.01).toFixed(2);
                }
            }
        }


        </script>
        
    </body>

</html>