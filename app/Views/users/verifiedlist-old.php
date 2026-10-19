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
                                        <h4 class="card-title">View All Verified Users</h4>
                                    </div>
                                    <div class="card-body">
                                        <!-- Hidden input field to hold the CSRF token -->
                                        <?= csrf_field() ?>
                                        <table id="vusers-table" class="table dt-responsive nowrap w-100" style="width:100%">
                                            <thead>
                                                <tr class="bg-gray-200">
                                                    <!-- <th class="px-4 py-2 border text-left">ID</th> -->
                                                    <th class="px-4 py-2 border text-left">Name</th>
                                                    <th class="px-4 py-2 border text-left">Email</th>
                                                    <th class="px-4 py-2 border text-left">Rank</th>
                                                    <th class="px-4 py-2 border text-left">Mobile</th>
                                                    <th class="px-4 py-2 border text-left">Aadhar</th>
                                                    <th class="px-4 py-2 border text-left">PAN card</th>
                                                    <th class="px-4 py-2 border text-left">Status - Broker/Investor</th>
                                                    <th class="px-4 py-2 border text-left">CN Status</th>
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
                        <!-- <div class="card card-icon mb-4">
                            <div class="row g-0">
                                <div class="col-auto card-icon-aside bg-primary"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-alert-triangle me-1 text-white-50"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg></div>
                                <div class="col">
                                    <div class="card-body py-5">
                                        <h5 class="card-title">FAQ & User Documentation Available</h5>
                                        <p class="card-text">Check this link  for FAQs and Official Documentation</p>
                                        <a class="btn btn-primary btn-sm" href="javascript:void(0);" target="_blank">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-external-link me-1"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                                            FAQs and Official Documentation
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div> -->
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
                const csrfName = $('input[type="hidden"]').attr('name');
                const csrfHash = $('input[type="hidden"]').val();

                let csrfData = {};
                if (csrfName && csrfHash) {
                    csrfData[csrfName] = csrfHash;
                }
                // var table = $('#vusers-table').DataTable({
                //     "lengthMenu": [[25, 50, 100, -1], [25, 50, 100, "All"]],
                //     "pageLength": 25,
                //     dom: 'Bfrtip',   // <-- ADD THIS
                //     buttons: ['excel', 'print']
                // });
                
                var table = $('#vusers-table').DataTable({
                    "lengthMenu": [ [25, 50, 100, -1], [25, 50, 100, "All"] ],
                    "pageLength": 25,
                    "processing": true,
                    "serverSide": true,
                    "ajax": {
                        "url": "<?= site_url('users/vrecords') ?>",
                        "type": "POST",
                        "data": function(d) {
                            Object.assign(d, csrfData);
                        }
                    },
                    "columns": [
                        { "data": 1 },  // Name
                        { "data": 2 },  // Email
                        { "data": 11 }, // Rank
                        { "data": 3 },  // Mobile
                        { "data": 4 },  // Aadhar
                        { "data": 5 },  // PAN card
                        {
                            // Status - Broker/Investor
                            "data": null, "orderable": false,
                            "render": function(data, type, row) {
                                const verified = row[9];
                                const bi = row[10];
                                if (verified == "3") {
                                    if (bi == 'Broker')   return `<p>Verified - Broker</p>`;
                                    if (bi == 'Investor') return `<p>Verified - Investor</p>`;
                                    return `<p>Verified - UnCategorised</p>`;
                                }
                                return '';
                            }
                        },
                        {
                            // CN Status column
                            "data": null, "orderable": false,
                            "render": function(data, type, row) {
                                const cnStatus = parseInt(row[12] ?? 2);
                                const cnMap = {
                                    0: { label: 'Active CN Exists', cls: 'bg-success' },
                                    1: { label: 'CN Used – Unpaid',  cls: 'bg-danger'  },
                                    2: { label: 'Not Issued',        cls: 'bg-secondary'},
                                    3: { label: 'Paid – Reissue OK', cls: 'bg-primary'  }
                                };
                                const cn = cnMap[cnStatus] || cnMap[2];
                                return `<span class="badge ${cn.cls}" style="font-size:.75rem;padding:5px 9px;white-space:nowrap;">${cn.label}</span>`;
                            }
                        },
                        {
                            // Options column
                            "data": null, "orderable": false,
                            "render": function(data, type, row) {
                                const userId   = row[0];
                                const verified = row[9];
                                const mobile   = row[3];
                                if (verified != "3") return '';

                                const viewUrl = "<?= site_url('profile/viewuser/') ?>" + userId;
                                const treeUrl = "<?= site_url('/team/usertreview/') ?>" + userId;

                                // Build WhatsApp URL
                                let waNum = mobile.replace(/[^0-9]/g, '');
                                if (waNum.length === 10) waNum = '91' + waNum;
                                const waMsg = encodeURIComponent('Hello, your GSIPL account has been verified. Welcome to the team!');
                                const waUrl = 'https://wa.me/' + waNum + '?text=' + waMsg;

                                return `<div class="d-flex gap-1 flex-wrap">
                                    <a href="${viewUrl}" class="btn btn-warning btn-sm" title="View User">
                                        <i class="bi bi-person-bounding-box"></i>
                                    </a>
                                    <a href="${treeUrl}" class="btn btn-secondary btn-sm" title="View Team Tree">
                                        <i class="bi bi-diagram-3-fill"></i>
                                    </a>
                                    <a href="${waUrl}" target="_blank" class="btn btn-success btn-sm wa-confirm-btn"
                                       data-wa-url="${waUrl}"
                                       data-wa-name="${row[1]}"
                                       data-wa-number="+${waNum}"
                                       title="WhatsApp">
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