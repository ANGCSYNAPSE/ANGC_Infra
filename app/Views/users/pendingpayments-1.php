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
        <!-- Bootstrap Icons CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

        <!-- Config js -->
        <script src="<?= base_url('assets/js/config.js') ?>"></script>
        <style>
            .col-auto {
                flex: 0 0 auto;
                width: auto;
            }
            .card-icon {
                overflow: hidden;
            }
            .card-icon .card-icon-aside {
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 3rem;
                padding: 2rem;
            }
            .card-icon .card-icon-aside i,
            .card-icon .card-icon-aside svg,
            .card-icon .card-icon-aside .feather {
                height: 3rem;
                width: 3rem;
            }
            .btn-circle {
                width: 50px;
                height: 50px;
                padding: 0;
                border-radius: 50%;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 1.25rem;
            }
        </style>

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
                                    <h4 class="page-title">Users</h4>
                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">angcINFRA</a></li>
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                                            <li class="breadcrumb-item active">Users With Pending Payments</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">View All Users With Pending Payments</h4>
                                    </div>
                                    <div class="card-body">
                                        <!-- Hidden input field to hold the CSRF token -->
                                        <?= csrf_field() ?>
                                        <table id="vusers-table" class="table table-responsive" width="100%">
                                            <thead>
                                                <tr class="bg-gray-200">
                                                    <th class="px-4 py-2 border text-left">ID</th>
                                                    <th class="px-4 py-2 border text-left">Name</th>
                                                    <th class="px-4 py-2 border text-left">Email</th>
                                                    <th class="px-4 py-2 border text-left">Rank</th>
                                                    <th class="px-4 py-2 border text-left">Mobile</th>
                                                    <th class="px-4 py-2 border text-left">Broker / Investor</th>
                                                    <th class="px-4 py-2 border text-left">Sponsor</th>
                                                    <th class="px-4 py-2 border text-left">Sponsor Mobile</th>
                                                    <th class="px-4 py-2 border text-left">CN Status</th>
                                                    <th class="px-4 py-2 border text-left">Actions</th>
                                                    <!-- <th class="px-4 py-2 border text-left">Options</th> -->
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $i = 1;
                                                foreach ($userswithpp as $user):
                                                    $waNumber = preg_replace('/[^0-9]/', '', $user['mobile']);
                                                    if (strlen($waNumber) == 10) { $waNumber = '91' . $waNumber; }
                                                    $waMsg    = urlencode('Hello '.$user['first_name'].', your angcINFRA account is verified and ready. Please complete your first payment to activate your account. Thank you.');
                                                    $waUrl    = 'https://wa.me/'.$waNumber.'?text='.$waMsg;
                                                    $waTitle  = 'Send WhatsApp Reminder to '.htmlspecialchars($user['first_name'].' '.$user['last_name']);
                                                    $viewUrl  = base_url('profile/viewuser/'.$user['id']).'?from=pp';

                                                    // Credit Note status logic
                                                    // 0 = Available (generated, not yet used)
                                                    // 1 = Used (generated, used, not yet paid in full)
                                                    // 2 = Not Issued  ← can generate
                                                    // 3 = Paid        ← can generate
                                                    $cnStatus   = (int)($user['active_credit_note'] ?? 2);
                                                    $cnCanIssue = in_array($cnStatus, [2, 3]);
                                                    $cnLabels   = [
                                                        0 => ['label' => 'Active CN Exists',    'badge' => 'bg-success', 'icon' => 'bi-ticket-perforated-fill', 'tip' => 'A credit note is already active for this user'],
                                                        1 => ['label' => 'CN Used – Unpaid',    'badge' => 'bg-danger',  'icon' => 'bi-ticket-perforated-fill', 'tip' => 'Credit note used but payment not completed'],
                                                        2 => ['label' => 'Not Issued',          'badge' => 'bg-secondary','icon' => 'bi-ticket-perforated-fill','tip' => 'Generate a new credit note'],
                                                        3 => ['label' => 'Paid – Reissue OK',   'badge' => 'bg-primary', 'icon' => 'bi-ticket-perforated-fill', 'tip' => 'Previous CN paid – generate a new one'],
                                                    ];
                                                    $cnInfo = $cnLabels[$cnStatus] ?? $cnLabels[2];
                                                ?>
                                                <tr>
                                                    <td><?= $i ?></td>
                                                    <td><?= htmlspecialchars($user['first_name'].' '.$user['last_name']) ?></td>
                                                    <td><?= htmlspecialchars($user['email']) ?></td>
                                                    <td><?= htmlspecialchars($user['rank_name']) ?></td>
                                                    <td><?= htmlspecialchars($user['mobile']) ?></td>
                                                    <td><?= htmlspecialchars($user['broker_investor']) ?></td>
                                                    <td><?= htmlspecialchars($user['sponsor_name']) ?></td>
                                                    <td><?= htmlspecialchars($user['sponsor_mobile']) ?></td>
                                                    <td>
                                                        <span class="badge <?= $cnInfo['badge'] ?>" style="font-size:.75rem;padding:5px 9px;">
                                                            <?= $cnInfo['label'] ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex gap-2 flex-wrap">

                                                            <!-- Email Reminder Button -->
                                                            <form action="<?= base_url('users/sendfpreminder') ?>" method="post" class="m-0 p-0">
                                                                <button type="submit" class="btn btn-primary"
                                                                    data-name="<?= htmlspecialchars($user['first_name'].' '.$user['last_name']) ?>"
                                                                    data-email="<?= htmlspecialchars($user['email']) ?>"
                                                                    data-bs-toggle="tooltip" data-bs-placement="top"
                                                                    title="Send Reminder Email" aria-label="Send Reminder Email">
                                                                    <i class="bi bi-envelope-arrow-up"></i>
                                                                </button>
                                                            </form>

                                                            <!-- Credit Note Button — state-aware -->
                                                            <?php if ($cnCanIssue): ?>
                                                                <span data-bs-toggle="tooltip" data-bs-placement="top" title="<?= $cnInfo['tip'] ?>">
                                                                    <button type="button" class="btn btn-warning"
                                                                        data-bs-toggle="modal" data-bs-target="#creditNoteModal"
                                                                        data-uid="<?= $user['id'] ?>"
                                                                        data-ref="<?= htmlspecialchars($user['ref_code']) ?>"
                                                                        data-desc="<?= htmlspecialchars($user['first_name'].' '.$user['last_name']) ?>"
                                                                        data-eml="<?= htmlspecialchars($user['email']) ?>"
                                                                        data-type="<?= htmlspecialchars($user['broker_investor']) ?>"
                                                                        data-val="8100"
                                                                        data-minp="8100"
                                                                        aria-label="Generate Credit Note">
                                                                        <i class="bi <?= $cnInfo['icon'] ?>"></i>
                                                                    </button>
                                                                </span>
                                                            <?php else: ?>
                                                                <span data-bs-toggle="tooltip" data-bs-placement="top" title="<?= $cnInfo['tip'] ?>">
                                                                    <button type="button" class="btn btn-secondary" disabled aria-label="<?= $cnInfo['label'] ?>">
                                                                        <i class="bi bi-ticket-perforated-fill"></i>
                                                                    </button>
                                                                </span>
                                                            <?php endif; ?>

                                                            <!-- WhatsApp Button -->
                                                            <a href="<?= $waUrl ?>" target="_blank"
                                                               class="btn btn-success wa-btn"
                                                               data-bs-toggle="tooltip" data-bs-placement="top"
                                                               title="<?= $waTitle ?>"
                                                               data-wa-name="<?= htmlspecialchars($user['first_name'].' '.$user['last_name']) ?>"
                                                               data-wa-number="+<?= $waNumber ?>"
                                                               aria-label="WhatsApp Reminder">
                                                                <i class="bi bi-whatsapp"></i>
                                                            </a>

                                                            <!-- View User Profile Button -->
                                                            <a href="<?= $viewUrl ?>"
                                                               class="btn btn-info text-white"
                                                               data-bs-toggle="tooltip" data-bs-placement="top"
                                                               title="View Profile"
                                                               aria-label="View User Profile">
                                                                <i class="bi bi-person-bounding-box"></i>
                                                            </a>

                                                        </div>
                                                    </td>
                                                </tr>
                                                <?php $i++; endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div> 
                        <!-- Email Confirm Modal -->
                        <div class="modal fade" id="emailConfirmModal" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" style="max-width:400px;">
                                <div class="modal-content" style="border-radius:16px;overflow:hidden;border:none;box-shadow:0 24px 60px rgba(10,14,26,.25);">
                                    <div class="modal-body text-center p-4">
                                        <div style="width:64px;height:64px;border-radius:50%;background:#dbeafe;color:#2563eb;display:flex;align-items:center;justify-content:center;font-size:1.6rem;margin:0 auto 16px;">
                                            <i class="bi bi-envelope-arrow-up"></i>
                                        </div>
                                        <h5 style="font-weight:700;color:#0f172a;margin-bottom:8px;">Send Reminder Email?</h5>
                                        <p class="text-muted" style="font-size:.88rem;margin-bottom:4px;">This will send a first-payment reminder to:</p>
                                        <p id="ecm-name" style="font-weight:700;color:#0f172a;margin-bottom:2px;font-size:.95rem;"></p>
                                        <p id="ecm-email" style="font-size:.8rem;color:#64748b;margin-bottom:20px;"></p>
                                    </div>
                                    <div class="modal-footer border-0 d-flex gap-2 px-4 pb-4 pt-0">
                                        <button type="button" class="btn btn-light flex-fill" data-bs-dismiss="modal">Cancel</button>
                                        <button type="button" class="btn btn-primary flex-fill" id="ecm-confirm">
                                            <i class="bi bi-send"></i> Yes, Send
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- WhatsApp Confirm Modal -->
                        <div class="modal fade" id="waConfirmModal" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" style="max-width:400px;">
                                <div class="modal-content" style="border-radius:16px;overflow:hidden;border:none;box-shadow:0 24px 60px rgba(10,14,26,.25);">
                                    <div class="modal-body text-center p-4">
                                        <div style="width:64px;height:64px;border-radius:50%;background:#dcfce7;color:#16a34a;display:flex;align-items:center;justify-content:center;font-size:1.6rem;margin:0 auto 16px;">
                                            <i class="bi bi-whatsapp"></i>
                                        </div>
                                        <h5 style="font-weight:700;color:#0f172a;margin-bottom:8px;">Open WhatsApp?</h5>
                                        <p class="text-muted" style="font-size:.88rem;margin-bottom:4px;">This will open WhatsApp to message:</p>
                                        <p id="wacm-name" style="font-weight:700;color:#0f172a;margin-bottom:2px;font-size:.95rem;"></p>
                                        <p id="wacm-number" style="font-size:.8rem;color:#64748b;margin-bottom:20px;"></p>
                                    </div>
                                    <div class="modal-footer border-0 d-flex gap-2 px-4 pb-4 pt-0">
                                        <button type="button" class="btn btn-light flex-fill" data-bs-dismiss="modal">Cancel</button>
                                        <a id="wacm-link" href="#" target="_blank" class="btn btn-success flex-fill" data-bs-dismiss="modal">
                                            <i class="bi bi-whatsapp"></i> Open WhatsApp
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Credit Note Generation Modal -->
                        <div class="modal fade" id="creditNoteModal" tabindex="-1" aria-labelledby="creditNoteModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header bg-warning text-dark">
                                <h5 class="modal-title" id="creditNoteModalLabel"><i class="bi bi-ticket-perforated-fill me-2"></i>Generate New Credit Note</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                <form id="creditNoteForm" class="needs-validation" novalidate>
                                    <!-- Hidden inputs for backend processing -->
                                    <input type="hidden" id="cnUserId">
                                    <input type="hidden" id="cnRefCode">
                                    <input type="hidden" id="cnEmail">
                                    
                                    <div class="mb-3">
                                    <label class="form-label fw-bold text-primary">Credit Note Code</label>
                                    <input type="text" class="form-control bg-light text-primary fw-bold" id="cnCodeDisplay" value="Fetching next code..." readonly>
                                    </div>

                                    <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">User / Description</label>
                                        <input type="text" class="form-control bg-light" id="cnDesc" readonly>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Ref Code</label>
                                        <input type="text" class="form-control bg-light" id="cnRefCodeDisplay" readonly>
                                    </div>
                                    </div>
                                    
                                    <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Discount Type</label>
                                        <select class="form-select" id="cnType">
                                        <option value="fixed" selected>Fixed Amount (₹)</option>
                                        <option value="percent">Percentage (%)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Credit Note Value</label>
                                        <input type="number" step="0.01" class="form-control" id="cnVal" required>
                                    </div>
                                    </div>
                                    
                                    <div class="row">
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label fw-bold">Min. Purchase</label>
                                        <input type="number" step="0.01" class="form-control" id="cnMinp" required>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label fw-bold">Usage Limit</label>
                                        <input type="number" class="form-control bg-light" id="cnUsage" value="1" readonly required>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label fw-bold">Expires At</label>
                                        <input type="date" class="form-control" id="cnExpiry" required>
                                        <div class="invalid-feedback">Please select a valid future date.</div>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label fw-bold">Status</label>
                                        <select class="form-select" id="cnIsActive">
                                        <option value="1" selected>Active</option>
                                        <option value="0">Inactive</option>
                                        </select>
                                    </div>
                                    </div>
                                
                                </div>
                                <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="button" class="btn btn-warning" id="btnGenerateCN">Generate & Save</button>
                                </div>
                                </form>
                            </div>
                            </div>
                        </div>
                        
                        <!-- end page title -->  
                        
                    </div> <!-- container -->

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
        <?= view('layouts/offcanvas.php') ?>

        <!-- Vendor js -->
        <script src="<?= base_url('assets/js/vendor.min.js')?>"></script>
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

        <style>
            /* Custom CSS to add padding to all table cells */
            #vusers-table th, #vusers-table td {
                padding: 12px;
                border: 1px solid #e2e8f0; /* Added a light gray border */
            }
        </style>
        <!-- Datatables init -->
        <script src="<?= base_url('assets/js/pages/datatables.init.js')?>"></script>

        <!-- App js -->
        <script src="<?= base_url('assets/js/app.js')?>"></script>

        <script>
            // var table = $('#vusers-table').DataTable({
            //         "lengthMenu": [ [25, 50, 100, -1], [25, 50, 100, "All"] ],
            //         "pageLength": 25, // Sets the default to 25 rows per page
            //         buttons: ['excel','print'],
            // });
            var table = $('#vusers-table').DataTable({
                "lengthMenu": [[25, 50, 100, -1], [25, 50, 100, "All"]],
                "pageLength": 25,
                dom: 'Bfrtip',   // <-- ADD THIS
                buttons: ['excel', 'print']
            });
            table.buttons().container()
            .appendTo('#vusers-table_wrapper .col-md-6:eq(0)');

        </script>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const table = document.querySelector('table'); 
                
                // Store the initial token values globally so they can be updated after every request
                let csrfName = '<?= csrf_token() ?>';
                let csrfHash = '<?= csrf_hash() ?>';

                // ── PENDING EMAIL SEND STATE ──
                let pendingEmailBtn = null;

                // ── EMAIL CONFIRM MODAL WIRING ──
                if (table) {
                    table.addEventListener('click', function(e) {
                        const emailBtn = e.target.closest('button[data-email]');

                        if (emailBtn) {
                            e.preventDefault();

                            // Populate and open the styled confirm modal instead of browser confirm()
                            document.getElementById('ecm-name').textContent  = emailBtn.getAttribute('data-name');
                            document.getElementById('ecm-email').textContent = emailBtn.getAttribute('data-email');
                            pendingEmailBtn = emailBtn;

                            const ecModal = new bootstrap.Modal(document.getElementById('emailConfirmModal'));
                            ecModal.show();
                        }

                        // ── WHATSAPP BUTTON INTERCEPT ──
                        const waBtn = e.target.closest('a.wa-btn');
                        if (waBtn) {
                            e.preventDefault();
                            document.getElementById('wacm-name').textContent   = waBtn.dataset.waName;
                            document.getElementById('wacm-number').textContent = waBtn.dataset.waNumber;
                            document.getElementById('wacm-link').href          = waBtn.href;
                            new bootstrap.Modal(document.getElementById('waConfirmModal')).show();
                        }
                    });
                }

                // ── FIRE EMAIL SEND ON MODAL CONFIRM ──
                document.getElementById('ecm-confirm').addEventListener('click', function() {
                    if (!pendingEmailBtn) return;

                    bootstrap.Modal.getInstance(document.getElementById('emailConfirmModal')).hide();

                    const emailBtn     = pendingEmailBtn;
                    pendingEmailBtn    = null;
                    const name         = emailBtn.getAttribute('data-name');
                    const email        = emailBtn.getAttribute('data-email');
                    const formActionUrl = emailBtn.closest('form').action;

                    const originalIcon = emailBtn.innerHTML;
                    emailBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
                    emailBtn.disabled  = true;
                    emailBtn.classList.add('disabled', 'opacity-75');

                    let fetchHeaders = {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    };
                    fetchHeaders[csrfName] = csrfHash;

                    let payload = { name, email };
                    payload[csrfName] = csrfHash;

                    fetch(formActionUrl, {
                        method: 'POST',
                        headers: fetchHeaders,
                        body: JSON.stringify(payload)
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.csrf) csrfHash = data.csrf;
                        if (data.status === 'success') {
                            ppToast('success', 'Email Sent', data.message);
                        } else {
                            ppToast('error', 'Failed', data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Fetch Error:', error);
                        ppToast('error', 'Error', 'A critical error occurred while trying to send the email.');
                    })
                    .finally(() => {
                        emailBtn.innerHTML = originalIcon;
                        emailBtn.disabled  = false;
                        emailBtn.classList.remove('disabled', 'opacity-75');
                    });
                });

                // ── TOOLTIPS ──
                var tooltipEls = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                tooltipEls.forEach(function(el) { new bootstrap.Tooltip(el); });
            });
        </script>
        <!-- Initialize Tooltips & Handle Credit Note Generation -->
        <script>
            document.addEventListener("DOMContentLoaded", function() {
            // CSRF Configuration
            let csrfName = '<?= csrf_token() ?>';
            let csrfHash = '<?= csrf_hash() ?>';

            const creditNoteModal = document.getElementById('creditNoteModal');
            const creditNoteForm = document.getElementById('creditNoteForm');
            const btnGenerate = document.getElementById('btnGenerateCN');

            if (creditNoteModal) {
                // 1. Populate Modal on Show
                creditNoteModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget; 
                
                document.getElementById('cnUserId').value = button.getAttribute('data-uid');
                document.getElementById('cnRefCode').value = button.getAttribute('data-ref');
                document.getElementById('cnRefCodeDisplay').value = button.getAttribute('data-ref');
                document.getElementById('cnDesc').value = button.getAttribute('data-desc');
                document.getElementById('cnEmail').value = button.getAttribute('data-eml'); 
                
                // Clear previous validation styling when the modal reopens
                creditNoteForm.classList.remove('was-validated');
                
                // Natively disable past dates in the calendar picker!
                const today = new Date();
                const yyyy = today.getFullYear();
                const mm = String(today.getMonth() + 1).padStart(2, '0');
                const dd = String(today.getDate()).padStart(2, '0');
                const todayStr = `${yyyy}-${mm}-${dd}`;
                document.getElementById('cnExpiry').setAttribute('min', todayStr);
                document.getElementById('cnExpiry').value = ''; // Reset on open
                
                // Initial fallback populate from data attributes
                const userType = (button.getAttribute('data-type') || '').toLowerCase();
                
                if (userType === 'broker') {
                    document.getElementById('cnVal').value = '8100.00';
                    document.getElementById('cnMinp').value = '8100.00';
                } else {
                    document.getElementById('cnVal').value = button.getAttribute('data-val');
                    document.getElementById('cnMinp').value = button.getAttribute('data-minp');
                }

                // Fetch the last generated code and the dynamically calculated unit price
                const codeDisplay = document.getElementById('cnCodeDisplay');
                codeDisplay.value = "Fetching next code...";
                
                fetch('<?= base_url('coupons/get_last_code') ?>', {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(response => response.json())
                .then(data => {
                    // 1. Process Sequence Code
                    let nextSequence = 1;
                    let currentYear = '<?= date('Y') ?>'; 
                    
                    if (data && data.last_code) {
                        let parts = data.last_code.split('-');
                        if (parts.length === 3) {
                            nextSequence = parseInt(parts[2], 10) + 1;
                            currentYear = parts[1]; 
                        }
                    }
                    
                    let paddedSeq = nextSequence.toString().padStart(4, '0');
                    codeDisplay.value = `DF-${currentYear}-${paddedSeq}`;
                    
                    // 2. Process Dynamic Unit Price Override
                    if (data && data.current_unit_price) {
                        let finalPrice = parseFloat(data.current_unit_price);
                        
                        if (userType === 'broker') {
                            finalPrice = finalPrice * 0.10;
                        }
                        
                        document.getElementById('cnVal').value = finalPrice.toFixed(2);
                        document.getElementById('cnMinp').value = finalPrice.toFixed(2);
                    }
                })
                .catch(error => {
                    codeDisplay.value = `DF-<?= date('Y') ?>-XXXX`;
                });
                });

                // 2. Handle Form Submission directly on the Button Click
                btnGenerate.addEventListener('click', function(e) {
                e.preventDefault(); // Prevent page reload

                // Use reportValidity()! If any field is invalid (even invisible math bugs), 
                // the browser will forcefully point to the field and tell you what's wrong.
                if (!creditNoteForm.reportValidity()) {
                    creditNoteForm.classList.add('was-validated'); // Show Bootstrap red borders & text
                    return; // Stop execution, don't send to server
                }

                const originalText = this.innerHTML;
                this.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Generating...';
                this.disabled = true;

                // Updated payload to include email
                let payload = {
                    uid: document.getElementById('cnUserId').value,
                    ref_code: document.getElementById('cnRefCode').value,
                    email: document.getElementById('cnEmail').value,
                    desc: document.getElementById('cnDesc').value,
                    type: document.getElementById('cnType').value,
                    val: document.getElementById('cnVal').value,
                    minp: document.getElementById('cnMinp').value,
                    usage: document.getElementById('cnUsage').value,
                    expiry: document.getElementById('cnExpiry').value,
                    is_active: document.getElementById('cnIsActive').value
                };
                payload[csrfName] = csrfHash; 

                fetch('<?= base_url('coupons/generate') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfHash 
                    },
                    body: JSON.stringify(payload)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.csrf) csrfHash = data.csrf; 

                    if (data.status === 'success') {
                        bootstrap.Modal.getInstance(creditNoteModal).hide();
                        ppToast('success', 'Credit Note Generated', data.message);
                        // Update the row's CN status badge and disable the button without reload
                        const uid = document.getElementById('cnUserId').value;
                        document.querySelectorAll(`button[data-uid="${uid}"]`).forEach(btn => {
                            const span = btn.closest('span[data-bs-toggle="tooltip"]');
                            if (span) {
                                const newBtn = document.createElement('span');
                                newBtn.setAttribute('data-bs-toggle','tooltip');
                                newBtn.setAttribute('data-bs-placement','top');
                                newBtn.setAttribute('title','A credit note is already active for this user');
                                newBtn.innerHTML = '<button type="button" class="btn btn-secondary" disabled><i class="bi bi-ticket-perforated-fill"></i></button>';
                                span.replaceWith(newBtn);
                                new bootstrap.Tooltip(newBtn);
                            }
                        });
                        // Update the CN Status badge in the same row
                        const allRows = document.querySelectorAll('#vusers-table tbody tr');
                        allRows.forEach(row => {
                            const cnBtn = row.querySelector(`button[data-uid="${uid}"]`);
                            if (cnBtn) {
                                const badge = row.querySelector('td .badge');
                                if (badge) {
                                    badge.className = 'badge bg-success';
                                    badge.style.cssText = 'font-size:.75rem;padding:5px 9px;';
                                    badge.textContent = 'Active CN Exists';
                                }
                            }
                        });
                    } else {
                        ppToast('error', 'Generation Failed', data.message);
                    }
                })
                .catch(error => ppToast('error', 'Server Error', 'Failed to communicate with the server.'))
                .finally(() => {
                    this.innerHTML = originalText;
                    this.disabled = false;
                });
                });
            }
            });
        </script>
        <!-- Toast Notification -->
        <div id="ppToastWrap" style="position:fixed;top:20px;right:20px;z-index:9999;display:flex;flex-direction:column;gap:10px;min-width:300px;max-width:420px;pointer-events:none;"></div>
        <style>
            .pp-toast {
                display:flex;align-items:flex-start;gap:12px;
                background:#fff;border-radius:10px;padding:14px 16px;
                box-shadow:0 8px 30px rgba(0,0,0,.15);
                pointer-events:all;
                animation:ppSlideIn .25s ease;
                border-left:4px solid #ccc;
            }
            .pp-toast.pp-success { border-color:#059669; }
            .pp-toast.pp-error   { border-color:#dc2626; }
            .pp-toast.pp-info    { border-color:#4f46e5; }
            .pp-toast-icon { font-size:1.3rem;margin-top:1px;flex-shrink:0; }
            .pp-toast.pp-success .pp-toast-icon { color:#059669; }
            .pp-toast.pp-error   .pp-toast-icon { color:#dc2626; }
            .pp-toast.pp-info    .pp-toast-icon { color:#4f46e5; }
            .pp-toast-body { flex:1;min-width:0; }
            .pp-toast-title { font-weight:700;font-size:.85rem;color:#0f172a;margin-bottom:2px; }
            .pp-toast-msg   { font-size:.82rem;color:#475569;line-height:1.4; }
            .pp-toast-close { background:none;border:none;cursor:pointer;color:#94a3b8;font-size:1rem;padding:0;flex-shrink:0;line-height:1; }
            .pp-toast-close:hover { color:#0f172a; }
            @keyframes ppSlideIn { from{opacity:0;transform:translateX(40px)} to{opacity:1;transform:translateX(0)} }
            @keyframes ppFadeOut { to{opacity:0;transform:translateX(40px)} }
        </style>
        <script>
            function ppToast(type, title, message, duration) {
                duration = duration || 4500;
                const icons = { success:'bi-check-circle-fill', error:'bi-x-circle-fill', info:'bi-info-circle-fill' };
                const wrap = document.getElementById('ppToastWrap');
                const t = document.createElement('div');
                t.className = 'pp-toast pp-' + type;
                t.innerHTML = `
                    <i class="bi ${icons[type] || icons.info} pp-toast-icon"></i>
                    <div class="pp-toast-body">
                        <div class="pp-toast-title">${title}</div>
                        <div class="pp-toast-msg">${message}</div>
                    </div>
                    <button class="pp-toast-close" onclick="this.closest('.pp-toast').remove()">&#x2715;</button>`;
                wrap.appendChild(t);
                setTimeout(() => {
                    t.style.animation = 'ppFadeOut .3s ease forwards';
                    setTimeout(() => t.remove(), 300);
                }, duration);
            }
        </script>
        
    </body>

</html>