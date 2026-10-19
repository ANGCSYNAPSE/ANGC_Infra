<!DOCTYPE html>
<html lang="en">
    
<head>
        <meta charset="utf-8" />
        <title>Pending KYC Users | Nivara Grand</title>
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
                                    <h4 class="page-title">Starter</h4>
                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">GSIPL</a></li>
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                                            <li class="breadcrumb-item active">Verified Users</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">View All Pending KYC Users</h4>
                                    </div>
                                    <div class="card-body">
                                        <!-- Hidden input field to hold the CSRF token -->
                                        <?//= csrf_field() ?>
                                        <!-- This hidden input field must be rendered by your CodeIgniter view -->
                                        <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" id="csrf_token_field">
                                        <table id="vusers-table" class="min-w-full table-auto border-collapse" style="width:100%">
                                            <thead>
                                                <tr class="bg-gray-200">
                                                    <!-- <th class="px-4 py-2 border text-left">ID</th> -->
                                                    <th class="px-4 py-2 border text-left">Name</th>
                                                    <th class="px-4 py-2 border text-left">Email</th>
                                                    <th class="px-4 py-2 border text-left">Mobile</th>
                                                    <th class="px-4 py-2 border text-left">Aadhar</th>
                                                    <th class="px-4 py-2 border text-left">PAN card</th>
                                                    <th class="px-4 py-2 border text-left">Status</th>
                                                    <th class="px-4 py-2 border text-left">Options</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <!-- Data will be loaded here by DataTables -->
                                            </tbody>
                                        </table>
                                    </div>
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
        <div class="offcanvas offcanvas-end" tabindex="-1" id="theme-settings-offcanvas" style="width: 260px;">
            <div class="px-3 m-0 py-2 text-uppercase bg-light offcanvas-header">
                <h6 class="fw-medium d-block mb-0">Theme Settings</h6>

                <button type="button" class="btn-close fs-14" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>

            <div class="offcanvas-body" data-simplebar style="height: calc(100% - 50px);">

                <div class="alert alert-warning" role="alert">
                    <strong>Customize </strong> the overall color scheme, sidebar menu, etc.
                </div>

                <h6 class="fw-medium mt-4 mb-2 pb-1">Color Scheme</h6>
                <div class="form-switch d-flex align-items-center gap-1 mb-1">
                    <input type="checkbox" class="form-check-input mt-0" name="color-scheme-mode" value="light" id="light-mode-check" checked />
                    <label class="form-check-label" for="light-mode-check">Light Mode</label>
                </div>

                <div class="form-switch d-flex align-items-center gap-1 mb-1">
                    <input type="checkbox" class="form-check-input mt-0" name="color-scheme-mode" value="dark" id="dark-mode-check" />
                    <label class="form-check-label" for="dark-mode-check">Dark Mode</label>
                </div>

                <!-- Width -->
                <h6 class="fw-medium mt-4 mb-2 pb-1">Width</h6>
                <div class="form-switch d-flex align-items-center gap-1 mb-1">
                    <input type="checkbox" class="form-check-input mt-0" name="layout-width" value="fluid" id="fluid-check" checked />
                    <label class="form-check-label" for="fluid-check">Fluid</label>
                </div>
                <div class="form-switch d-flex align-items-center gap-1 mb-1">
                    <input type="checkbox" class="form-check-input mt-0" name="layout-width" value="boxed" id="boxed-check" />
                    <label class="form-check-label" for="boxed-check">Boxed</label>
                </div>

                <!-- Menu positions -->
                <h6 class="fw-medium mt-4 mb-2 pb-1">Menu Position</h6>

                <div class="form-switch d-flex align-items-center gap-1 mb-1">
                    <input type="checkbox" class="form-check-input mt-0" name="menu-position" value="fixed" id="fixed-check" checked />
                    <label class="form-check-label" for="fixed-check">Fixed</label>
                </div>

                <div class="form-switch d-flex align-items-center gap-1 mb-1">
                    <input type="checkbox" class="form-check-input mt-0" name="menu-position" value="scrollable" id="scrollable-check" />
                    <label class="form-check-label" for="scrollable-check">Scrollable</label>
                </div>

                <!-- Left Sidebar-->
                <h6 class="fw-medium mt-4 mb-2 pb-1">Menu Color</h6>

                <div class="form-switch d-flex align-items-center gap-1 mb-1">
                    <input type="checkbox" class="form-check-input mt-0" name="menu-color" value="light" id="light-check" checked />
                    <label class="form-check-label" for="light-check">Light</label>
                </div>

                <div class="form-switch d-flex align-items-center gap-1 mb-1">
                    <input type="checkbox" class="form-check-input mt-0" name="menu-color" value="dark" id="dark-check" />
                    <label class="form-check-label" for="dark-check">Dark</label>
                </div>

                <!-- <div class="form-switch d-flex align-items-center gap-1 mb-1">
                    <input type="checkbox" class="form-check-input mt-0" name="menu-color" value="brand" id="brand-check" />
                    <label class="form-check-label" for="brand-check">Brand</label>
                </div> -->

                <!-- size -->
                <div id="sidebarSize">
                    <h6 class="fw-medium mt-4 mb-2 pb-1">Left Sidebar Size</h6>

                    <div class="form-switch d-flex align-items-center gap-1 mb-1">
                        <input type="checkbox" class="form-check-input mt-0" name="leftsidebar-size" value="default" id="default-size-check" checked />
                        <label class="form-check-label" for="default-size-check">Default</label>
                    </div>

                    <div class="form-switch d-flex align-items-center gap-1 mb-1">
                        <input type="checkbox" class="form-check-input mt-0" name="leftsidebar-size" value="condensed" id="condensed-check" />
                        <label class="form-check-label" for="condensed-check">Condensed <small>(Extra Small size)</small></label>
                    </div>

                    <div class="form-switch d-flex align-items-center gap-1 mb-1">
                        <input type="checkbox" class="form-check-input mt-0" name="leftsidebar-size" value="compact" id="compact-check" />
                        <label class="form-check-label" for="compact-check">Compact <small>(Small size)</small></label>
                    </div>
                </div>

                <!-- User info -->
                <div id="sidebarUser">
                    <h6 class="fw-medium mt-4 mb-2 pb-1">Sidebar User Info</h6>

                    <div class="form-switch d-flex align-items-center gap-1 mb-1">
                        <input type="checkbox" class="form-check-input mt-0" name="leftsidebar-user" value="fixed" id="sidebaruser-check" />
                        <label class="form-check-label" for="sidebaruser-check">Enable</label>
                    </div>
                </div>


                <!-- Topbar -->
                <h6 class="fw-medium mt-4 mb-2 pb-1">Topbar</h6>

                <div class="form-switch d-flex align-items-center gap-1 mb-1">
                    <input type="checkbox" class="form-check-input mt-0" name="topbar-color" value="dark" id="darktopbar-check" checked />
                    <label class="form-check-label" for="darktopbar-check">Dark</label>
                </div>

                <div class="form-switch d-flex align-items-center gap-1 mb-1">
                    <input type="checkbox" class="form-check-input mt-0" name="topbar-color" value="light" id="lighttopbar-check" />
                    <label class="form-check-label" for="lighttopbar-check">Light</label>
                </div>

                <div class="form-switch d-flex align-items-center gap-1 mb-1">
                    <input type="checkbox" class="form-check-input mt-0" name="topbar-color" value="brand" id="brandtopbar-check" />
                    <label class="form-check-label" for="brandtopbar-check">Brand</label>
                </div>
            </div>


            <div class="d-flex flex-column gap-2 px-3 py-2 offcanvas-header border-top border-dashed">

                <button class="btn btn-primary w-100" id="resetBtn">Reset to Default</button>

                <a href="https://1.envato.market/GSIPL_admin" class="btn btn-danger w-100" target="_blank">
                    <i class="mdi mdi-basket me-1"></i> Purchase Now
                </a>
            </div>

        </div>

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
            $(document).ready(function() {
                // Get the name and value of the CSRF token from the hidden input field
                // const csrfName = $('input[type="hidden"]').attr('name');
                // const csrfHash = $('input[type="hidden"]').val();
                let csrfTokenName = $('#csrf_token_field').attr('name');
                let csrfHash = $('#csrf_token_field').val();

                let csrfData = {};
                if (csrfTokenName && csrfHash) {
                    csrfData[csrfTokenName] = csrfHash;
                }

                var table = $('#vusers-table').DataTable({
                    "lengthMenu": [ [25, 50, 100, -1], [25, 50, 100, "All"] ],
                    "pageLength": 25,
                    "processing": true,
                    "serverSide": true,
                    "ajax": {
                        "url": "<?= base_url('users/pendingrecords') ?>",
                        "type": "POST",
                        "dataType": "json",
                        "data": function(d) {
                            Object.assign(d, csrfData);
                        },
                        "error": function(xhr, error, code) {
                            console.error("DataTables AJAX Error:", xhr.responseText);
                        }
                    },
                    "columns": [
                        { "data": 1 }, // Name
                        { "data": 2 }, // Email
                        { "data": 3 }, // Mobile
                        { "data": 4 }, // Aadhar
                        { "data": 5 }, // PAN card
                        {
                            // Status
                            "data": 0, "orderable": false,
                            "render": function(data, type, row) {
                                const verified = row[9];
                                if (verified == "0") return `<span class="badge bg-warning text-dark">Incomplete Registration</span>`;
                                return '';
                            }
                        },
                        {
                            // Options
                            "data": 0, "orderable": false,
                            "render": function(data, type, row) {
                                const userId  = row[0];
                                const mobile  = row[3];
                                const name    = row[1];
                                const email   = row[2];
                                const verified = row[9];
                                if (verified != "0") return '';

                                const viewUrl  = "<?= site_url('profile/viewuser/') ?>" + userId;
                                const emailUrl = "<?= base_url('users/sendprofilereminder') ?>";

                                // WhatsApp
                                let waNum = mobile.replace(/[^0-9]/g, '');
                                if (waNum.length === 10) waNum = '91' + waNum;
                                const waMsg = encodeURIComponent('Hello ' + name + ', please complete your GSIPL profile registration. Your account is waiting for KYC verification. Thank you.');
                                const waUrl = 'https://wa.me/' + waNum + '?text=' + waMsg;

                                return `<div class="d-flex gap-1 flex-wrap">
                                    <button type="button" class="btn btn-primary btn-sm send-profile-reminder"
                                        data-name="${name}" data-email="${email}" data-url="${emailUrl}"
                                        title="Send Profile Reminder Email">
                                        <i class="bi bi-envelope-arrow-up"></i>
                                    </button>
                                    <a href="${viewUrl}" class="btn btn-warning btn-sm" title="View User">
                                        <i class="bi bi-person-bounding-box"></i>
                                    </a>
                                    <a href="${waUrl}" target="_blank" class="btn btn-success btn-sm wa-confirm-btn"
                                       data-wa-url="${waUrl}"
                                       data-wa-name="${name}"
                                       data-wa-number="+${waNum}"
                                       title="WhatsApp Reminder">
                                        <i class="bi bi-whatsapp"></i>
                                    </a>
                                </div>`;
                            }
                        }
                    ],
                    dom: 'Bfrtip',
                    buttons: ['excel', 'print']
                });
                table.buttons().container()
                .appendTo('#vusers-table_wrapper .col-md-6:eq(0)');

                // WhatsApp confirm intercept
                $('#vusers-table').on('click', '.wa-confirm-btn', function(e) {
                    e.preventDefault();
                    const btn = $(this);
                    $('#wacm-name').text(btn.data('wa-name'));
                    $('#wacm-number').text(btn.data('wa-number'));
                    $('#wacm-link').attr('href', btn.data('wa-url'));
                    new bootstrap.Modal(document.getElementById('waConfirmModal')).show();
                });

                // Profile reminder email send
                let csrfName2 = csrfTokenName;
                let csrfHash2 = csrfHash;
                $('#vusers-table').on('click', '.send-profile-reminder', function() {
                    const btn    = $(this);
                    const name   = btn.data('name');
                    const email  = btn.data('email');
                    const url    = btn.data('url');
                    const orig   = btn.html();
                    btn.html('<span class="spinner-border spinner-border-sm"></span>').prop('disabled', true);
                    let payload  = { name, email };
                    payload[csrfName2] = csrfHash2;
                    fetch(url, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        body: JSON.stringify(payload)
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.csrf) csrfHash2 = data.csrf;
                        if (data.status === 'success') ppToast('success', 'Email Sent', data.message);
                        else ppToast('error', 'Failed', data.message);
                    })
                    .catch(() => ppToast('error', 'Error', 'Could not send reminder email.'))
                    .finally(() => btn.html(orig).prop('disabled', false));
                });
            });
        </script>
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

        <!-- Toast Notification -->
        <div id="ppToastWrap" style="position:fixed;top:20px;right:20px;z-index:9999;display:flex;flex-direction:column;gap:10px;min-width:300px;max-width:420px;pointer-events:none;"></div>
        <style>
            .pp-toast { display:flex;align-items:flex-start;gap:12px;background:#fff;border-radius:10px;padding:14px 16px;box-shadow:0 8px 30px rgba(0,0,0,.15);pointer-events:all;animation:ppSlideIn .25s ease;border-left:4px solid #ccc; }
            .pp-toast.pp-success { border-color:#059669; }
            .pp-toast.pp-error   { border-color:#dc2626; }
            .pp-toast-icon { font-size:1.3rem;margin-top:1px;flex-shrink:0; }
            .pp-toast.pp-success .pp-toast-icon { color:#059669; }
            .pp-toast.pp-error   .pp-toast-icon { color:#dc2626; }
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
                t.innerHTML = `<i class="bi ${icons[type]||icons.info} pp-toast-icon"></i><div class="pp-toast-body"><div class="pp-toast-title">${title}</div><div class="pp-toast-msg">${message}</div></div><button class="pp-toast-close" onclick="this.closest('.pp-toast').remove()">&#x2715;</button>`;
                wrap.appendChild(t);
                setTimeout(() => { t.style.animation='ppFadeOut .3s ease forwards'; setTimeout(()=>t.remove(),300); }, duration);
            }
        </script>
        
    </body>

</html>