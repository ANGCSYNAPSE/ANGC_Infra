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
        <style>

            .card { border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border: none; }
            .modal-content { border-radius: 12px; border: none; }
            .modal-header { background-color: #f1f3f5; border-bottom: 1px solid #e9ecef; border-radius: 12px 12px 0 0; }
            .form-label { font-weight: 600; font-size: 0.9rem; color: #495057; }
            .current-img-preview { 
                width: 100%; 
                height: 140px; 
                object-fit: contain; 
                background-color: #f8f9fa; 
                border: 1px solid #dee2e6; 
                border-radius: 0.375rem; 
                padding: 0.25rem; 
                margin-top: 10px; 
            }
            table.dataTable tbody tr { vertical-align: middle; }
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
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">GSIPL</a></li>
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                                            <li class="breadcrumb-item active">UnVerified Users</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">View All UnVerified Users</h4>
                                    </div>
                                    <div class="card-body">
                                        <!-- Hidden input field to hold the CSRF token -->
                                        <?= csrf_field() ?>
                                        <table id="usersTable" class="min-w-full table-auto border-collapse" style="width:100%">
                                            <thead>
                                                <tr class="bg-gray-200">
                                                    <th class="px-4 py-2 border text-left">ID</th>
                                                    <th class="px-4 py-2 border text-left">Name</th>
                                                    <th class="px-4 py-2 border text-left">Status</th>
                                                    <th class="px-4 py-2 border text-left">Email</th>
                                                    <th class="px-4 py-2 border text-left">Mobile</th>
                                                    <th class="px-4 py-2 border text-left">Aadhar</th>
                                                    <th class="px-4 py-2 border text-left">PAN card</th>
                                                    <th class="px-4 py-2 border text-left">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    $i = 1;
                                                    if(!empty($userswithpp)) {
                                                        foreach($userswithpp as $user){
                                                            echo '<tr>';
                                                            echo '<td>'.$i.'</td>';
                                                            echo '<td>'.$user['first_name'].' '.$user['last_name'].'</td>';
                                                            echo '<td>
                                                                        <span class="badge bg-'. ($user['status'] == 'active' ? 'success' : 'danger') .'">
                                                                            '. ucfirst($user['status']) .'
                                                                        </span>
                                                                    </td>';
                                                            echo '<td>'.$user['email'].'</td>';
                                                            echo '<td>'.$user['mobile'].'</td>';
                                                            echo '<td>'.$user['aadhar'].'</td>';
                                                            echo '<td>'.$user['pancard'].'</td>';
                                                            echo '<td>
                                                                    <div class="d-flex gap-2 flex-wrap">
                                                                        
                                                                        <button type="button" class="btn btn-sm btn-warning edit-user-btn" data-id="'. $user['id'] .'" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit User" aria-label="Edit User">
                                                                            <i class="bi bi-pencil-fill"></i>
                                                                        </button>
                                                                        
                                                                    </div>
                                                                    </td>';
                                                            echo '</tr>';
                                                            $i++;
                                                        }
                                                    }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>     
                        <!-- end page title -->  
                        
                    </div> <!-- container -->

                    <!-- Edit User Modal -->
                    <div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-scrollable">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="editUserModalLabel">Edit User Details</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form id="editUserForm" enctype="multipart/form-data">
                                        <!-- Add CSRF Security Token -->
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="user_id" id="modal_user_id">
                                        <!-- Hidden inputs so the data is still submitted with the form -->
                                        <input type="hidden" name="aadhar" id="modal_aadhar">
                                        <input type="hidden" name="pancard" id="modal_pancard">
                                        
                                        <div class="row g-3">
                                            <!-- User Summary (Read-Only text block to save space) -->
                                            <div class="col-12">
                                                <div class="p-3 bg-light border rounded">
                                                    <div class="row">
                                                        <div class="col-md-4 mb-2">
                                                            <small class="text-muted d-block">Name</small>
                                                            <span id="text_name" class="fw-bold"></span>
                                                        </div>
                                                        <div class="col-md-4 mb-2">
                                                            <small class="text-muted d-block">Email</small>
                                                            <span id="text_email" class="fw-bold text-break"></span>
                                                        </div>
                                                        <div class="col-md-4 mb-2">
                                                            <small class="text-muted d-block">Mobile</small>
                                                            <span id="text_mobile" class="fw-bold"></span>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <small class="text-muted d-block">Aadhar Number</small>
                                                            <span id="text_aadhar" class="fw-bold"></span>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <small class="text-muted d-block">PAN Card Number</small>
                                                            <span id="text_pancard" class="fw-bold"></span>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <small class="text-muted d-block">Referral Code</small>
                                                            <span id="text_ref_code" class="fw-bold"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Personal Info -->
                                            <h6 class="border-bottom pb-2 mb-2 mt-4 text-primary">Personal Information</h6>
                                            <div class="col-md-6">
                                                <label class="form-label">Status</label>
                                                <select class="form-select" name="status" id="modal_status">
                                                    <option value="active">Active</option>
                                                    <option value="inactive">Inactive</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Date of Birth</label>
                                                <input type="date" class="form-control" name="date_birth" id="modal_date_birth">
                                            </div>

                                            <!-- Address -->
                                            <h6 class="border-bottom pb-2 mb-2 mt-4 text-primary">Location Details</h6>
                                            <div class="col-12">
                                                <label class="form-label">Address</label>
                                                <input type="text" class="form-control" name="address" id="modal_address">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">City</label>
                                                <input type="text" class="form-control" name="city" id="modal_city">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">State</label>
                                                <input type="text" class="form-control" name="state" id="modal_state">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Pincode</label>
                                                <input type="number" class="form-control" name="pincode" id="modal_pincode">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Country</label>
                                                <input type="text" class="form-control" name="country" id="modal_country" value="IN">
                                            </div>

                                            <!-- Images / Documents -->
                                            <h6 class="border-bottom pb-2 mb-2 mt-4 text-primary">Document Uploads (Leave empty to keep existing)</h6>
                                            <div class="col-md-6">
                                                <label class="form-label">Profile Picture</label>
                                                <input type="file" class="form-control" name="picture" accept="image/*">
                                                <img id="preview_picture" class="current-img-preview d-none" alt="Picture">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">PAN Card Image</label>
                                                <input type="file" class="form-control" name="panimage" accept="image/*">
                                                <img id="preview_panimage" class="current-img-preview d-none" alt="PAN">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Aadhar Front Image</label>
                                                <input type="file" class="form-control" name="aadharfimage" accept="image/*">
                                                <img id="preview_aadharfimage" class="current-img-preview d-none" alt="Aadhar Front">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Aadhar Back Image</label>
                                                <input type="file" class="form-control" name="aadharbimage" accept="image/*">
                                                <img id="preview_aadharbimage" class="current-img-preview d-none" alt="Aadhar Back">
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-primary" id="saveUserBtn">Save Changes</button>
                                </div>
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
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <!-- third party js ends -->

        <style>
            /* Custom CSS to add padding to all table cells */
            #usersTable th, #usersTable td {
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
                // Initialize Bootstrap Tooltips
                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
                var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl)
                });

                // Initialize DataTable
                var table = $('#usersTable').DataTable({
                    "lengthMenu": [[25, 50, 100, -1], [25, 50, 100, "All"]],
                    "pageLength": 25,
                    responsive: true,
                    dom: 'Bfrtip',   // <-- ADD THIS
                    buttons: ['excel', 'print']
                });
                table.buttons().container()
                .appendTo('#usersTable_wrapper .col-md-6:eq(0)');

                // Bootstrap Modal Instance
                const editModal = new bootstrap.Modal(document.getElementById('editUserModal'));

                // Handle file input change to instantly preview newly selected local files
                $('#editUserForm input[type="file"]').on('change', function() {
                    const file = this.files[0];
                    const fieldName = $(this).attr('name');
                    const previewImg = $('#preview_' + fieldName);

                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            // Update the src to the local file data URL and make it visible
                            previewImg.attr('src', e.target.result).removeClass('d-none');
                        }
                        reader.readAsDataURL(file);
                    }
                });

                // Handle Edit Button Click (Delegated to handle Datatable pagination correctly)
                $('#usersTable tbody').on('click', '.edit-user-btn', function() {
                    const userId = $(this).data('id');
                    
                    // Show Loading state
                    Swal.fire({ title: 'Loading...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

                    // Fetch user data via AJAX
                    $.ajax({
                        url: "<?= site_url('users/getUser/') ?>" + userId,
                        type: "GET",
                        dataType: "json",
                        success: function(response) {
                            Swal.close();
                            if(response.status === 'success') {
                                const user = response.data;
                                
                                // Populate Inputs
                                $('#modal_user_id').val(user.id);
                                
                                // Populate Text Summary
                                $('#text_name').text((user.first_name || '') + ' ' + (user.last_name || ''));
                                $('#text_email').text(user.email || 'N/A');
                                $('#text_mobile').text(user.mobile || 'N/A');
                                $('#text_aadhar').text(user.aadhar || 'N/A');
                                $('#text_pancard').text(user.pancard || 'N/A');
                                $('#text_ref_code').text(user.ref_code || 'N/A');

                                // Keep Aadhar and Pancard in hidden inputs for form submission
                                $('#modal_aadhar').val(user.aadhar);
                                $('#modal_pancard').val(user.pancard);

                                // Populate Editable Fields
                                $('#modal_status').val(user.status);
                                $('#modal_date_birth').val(user.date_birth);
                                $('#modal_address').val(user.address);
                                $('#modal_city').val(user.city);
                                $('#modal_state').val(user.state);
                                $('#modal_pincode').val(user.pincode);
                                $('#modal_country').val(user.country);

                                // Handle Image Previews (Keep using base_url for assets)
                                const baseUrl = "<?= base_url() ?>";
                                const imgFields = ['picture', 'panimage', 'aadharfimage', 'aadharbimage'];
                                
                                imgFields.forEach(function(field) {
                                    if(user[field] && user[field] !== '') {
                                        // If it's a URL starting with http, use it directly, else prepend base_url
                                        const imgSrc = user[field].startsWith('http') ? user[field] : baseUrl + user[field];
                                        $(`#preview_${field}`).attr('src', imgSrc).removeClass('d-none');
                                    } else {
                                        $(`#preview_${field}`).addClass('d-none');
                                    }
                                });

                                // Clear file inputs
                                $('#editUserForm input[type="file"]').val('');

                                // Show the Modal
                                editModal.show();
                            } else {
                                Swal.fire('Error', response.message, 'error');
                            }
                        },
                        error: function(xhr, status, error) {
                            Swal.close();
                            console.error(xhr.responseText);
                            Swal.fire('Error', 'Failed to fetch user data. Check console for 404 details.', 'error');
                        }
                    });
                });

                // Handle Save Button Click
                $('#saveUserBtn').on('click', function() {
                    // Validation: Check if images exist or are being uploaded
                    let missingFiles = [];
                    
                    if ($('input[name="picture"]').get(0).files.length === 0 && $('#preview_picture').hasClass('d-none')) {
                        missingFiles.push('Profile Picture');
                    }
                    if ($('input[name="panimage"]').get(0).files.length === 0 && $('#preview_panimage').hasClass('d-none')) {
                        missingFiles.push('PAN Card Image');
                    }
                    if ($('input[name="aadharfimage"]').get(0).files.length === 0 && $('#preview_aadharfimage').hasClass('d-none')) {
                        missingFiles.push('Aadhar Front Image');
                    }
                    if ($('input[name="aadharbimage"]').get(0).files.length === 0 && $('#preview_aadharbimage').hasClass('d-none')) {
                        missingFiles.push('Aadhar Back Image');
                    }

                    if (missingFiles.length > 0) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Missing Documents',
                            html: 'Please upload the following documents before saving:<br><b>' + missingFiles.join('<br>') + '</b>'
                        });
                        return; // Stop execution here
                    }

                    const form = document.getElementById('editUserForm');
                    const formData = new FormData(form);

                    // Disable button & show loading state
                    const btn = $(this);
                    const originalText = btn.html();
                    btn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...').prop('disabled', true);

                    $.ajax({
                        url: "<?= site_url('users/updateUser') ?>",
                        type: "POST",
                        data: formData,
                        processData: false, // Important for FormData
                        contentType: false, // Important for FormData
                        dataType: "json",
                        success: function(response) {
                            btn.html(originalText).prop('disabled', false);
                            
                            if(response.status === 'success') {
                                editModal.hide();
                                Swal.fire('Success!', response.message, 'success').then(() => {
                                    location.reload(); // Reload to refresh the datatable, or you can update the row dynamically
                                });
                            } else {
                                Swal.fire('Error', response.message, 'error');
                            }
                        },
                        error: function() {
                            btn.html(originalText).prop('disabled', false);
                            Swal.fire('Error', 'An error occurred while saving', 'error');
                        }
                    });
                });
            });
        </script>

        
        
    </body>

</html>