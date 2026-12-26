<?= view('layouts/header'); ?>

<!-- DataTables CSS -->
<link href="<?= base_url('assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
<link href="<?= base_url('assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />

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
        </div>
        <!-- Left Sidebar End -->

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->

        <div class="content-page">
            <div class="content">

                <!-- Start Content-->
                <div class="container-fluid">
                    <?php 
                        $uv = esc(session()->get('verified'));
                        $uarray = [4,9];
                    if (in_array($uv, $uarray)) { ?>
                    
                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <h4 class="page-title">Approved Registry Bookings</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">ANGC Infra</a></li>
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Registry</a></li>
                                        <li class="breadcrumb-item active">Approved Bookings</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->

                    <div class="row">
                        <div class="col-12">
                            <?= view('partials/_project_scope', [
                                    'projectScope'     => $projectScope     ?? null,
                                    'projectScopeName' => $projectScopeName ?? 'All Projects',
                                    'scopeProjects'    => $scopeProjects    ?? [],
                                    'scopeIsMulti'     => $scopeIsMulti     ?? false,
                            ]) ?>

                            <div class="card shadow-sm border-0">
                                <div class="card-header bg-white border-bottom pt-4 pb-3">
                                    <h4 class="card-title fs-4 text-success mb-0">
                                        <i class="bi bi-check-circle-fill me-2"></i> Approved Slots
                                    </h4>
                                    <p class="text-muted small mb-0 mt-1">List of all users whose registry slots have been successfully approved.</p>
                                </div>
                                <div class="card-body">
                                    
                                    <div class="table-responsive">
                                        <table id="approvedBookingsTable" class="table table-bordered table-striped table-hover dt-responsive nowrap w-100">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th>Slot Date & Time</th>
                                                    <th>Customer Name</th>
                                                    <th>Project</th>
                                                    <th>Email ID</th>
                                                    <th>Mobile</th>
                                                    <th>Ref Code</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (isset($approvedBookings) && !empty($approvedBookings)): ?>
                                                    <?php foreach ($approvedBookings as $booking): ?>
                                                        <?php 
                                                            $fullName = esc(trim(($booking['first_name'] ?? '') . ' ' . ($booking['last_name'] ?? '')));
                                                            $formattedDate = date('d M Y', strtotime($booking['booking_date']));
                                                        ?>
                                                        <tr>
                                                            <td class="align-middle">
                                                                <strong class="text-dark"><?= $formattedDate ?></strong><br>
                                                                <span class="badge bg-primary mt-1"><i class="bi bi-clock me-1"></i><?= esc($booking['booking_time']) ?></span>
                                                            </td>
                                                            <td class="align-middle fw-semibold">
                                                                <?= $fullName ?>
                                                            </td>
                                                            <td class="align-middle"><?= esc($booking['project_name'] ?? '—') ?></td>
                                                            <td class="align-middle"><?= esc($booking['email'] ?? 'N/A') ?></td>
                                                            <td class="align-middle"><?= esc($booking['mobile'] ?? 'N/A') ?></td>
                                                            <td class="align-middle text-primary fw-bold"><?= esc($booking['ref_code'] ?? 'N/A') ?></td>
                                                            <td class="align-middle">
                                                                <span class="badge bg-success fs-6"><i class="bi bi-check-lg me-1"></i> Approved</span>
                                                            </td>
                                                            <td class="align-middle text-center">
                                                                <!-- View Details Button with Data Attributes -->
                                                                <button type="button" class="btn btn-sm btn-outline-secondary view-details-btn shadow-sm"
                                                                        title="View Details"
                                                                        data-name="<?= $fullName ?>"
                                                                        data-email="<?= esc($booking['email'] ?? 'N/A') ?>"
                                                                        data-mobile="<?= esc($booking['mobile'] ?? 'N/A') ?>"
                                                                        data-ref="<?= esc($booking['ref_code'] ?? 'N/A') ?>"
                                                                        data-date="<?= $formattedDate ?>"
                                                                        data-time="<?= esc($booking['booking_time']) ?>"
                                                                        data-created="<?= date('d M Y h:i A', strtotime($booking['created_at'] ?? 'now')) ?>">
                                                                    <i class="bi bi-eye"></i> View
                                                                </button>
                                                                <!-- Advance fulfilment stage (Confirmed -> Processed -> ... -> Delivered) -->
                                                                <form action="<?= base_url('registry/updatestatus') ?>" method="post" class="d-inline-flex align-items-center gap-1 mt-1">
                                                                    <?= csrf_field() ?>
                                                                    <input type="hidden" name="id" value="<?= esc($booking['id']) ?>">
                                                                    <select name="status" class="form-select form-select-sm" style="width:auto" required>
                                                                        <option value="" selected disabled>Advance to…</option>
                                                                        <option value="Processed">Processed</option>
                                                                        <option value="Received">Registry Received</option>
                                                                        <option value="Scanned">Registry Scanned</option>
                                                                        <option value="Uploaded">Registry Uploaded</option>
                                                                        <option value="Delivered">Delivered</option>
                                                                    </select>
                                                                    <button type="submit" class="btn btn-sm btn-primary" title="Update stage"><i class="bi bi-arrow-right-circle"></i></button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ============================================================== -->
                    <!-- View Details Modal -->
                    <!-- ============================================================== -->
                    <div class="modal fade" id="viewDetailsModal" tabindex="-1" aria-labelledby="viewDetailsModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow">
                                <div class="modal-header bg-light border-bottom">
                                    <h5 class="modal-title text-primary" id="viewDetailsModalLabel">
                                        <i class="bi bi-person-vcard me-2"></i>Booking Details
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body p-0">
                                    <table class="table table-bordered mb-0">
                                        <tbody>
                                            <tr>
                                                <th class="bg-light w-40 ps-3 align-middle text-muted">Customer Name</th>
                                                <td id="modal-detail-name" class="fw-bold text-dark ps-3"></td>
                                            </tr>
                                            <tr>
                                                <th class="bg-light ps-3 align-middle text-muted">Email ID</th>
                                                <td id="modal-detail-email" class="ps-3"></td>
                                            </tr>
                                            <tr>
                                                <th class="bg-light ps-3 align-middle text-muted">Mobile Number</th>
                                                <td id="modal-detail-mobile" class="ps-3"></td>
                                            </tr>
                                            <tr>
                                                <th class="bg-light ps-3 align-middle text-muted">Ref Code</th>
                                                <td class="ps-3"><span id="modal-detail-ref" class="text-primary fw-bold"></span></td>
                                            </tr>
                                            <tr>
                                                <th class="bg-light ps-3 align-middle text-muted">Registry Date</th>
                                                <td class="ps-3"><strong id="modal-detail-date" class="text-dark"></strong></td>
                                            </tr>
                                            <tr>
                                                <th class="bg-light ps-3 align-middle text-muted">Registry Time</th>
                                                <td class="ps-3"><span id="modal-detail-time" class="badge bg-primary fs-6"></span></td>
                                            </tr>
                                            <tr>
                                                <th class="bg-light ps-3 align-middle text-muted">Booking Created</th>
                                                <td id="modal-detail-created" class="ps-3 text-muted small"></td>
                                            </tr>
                                            <tr>
                                                <th class="bg-light ps-3 align-middle text-muted">Current Status</th>
                                                <td class="ps-3"><span class="badge bg-success fs-6"><i class="bi bi-check-lg me-1"></i>Approved</span></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="modal-footer bg-light">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close Window</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- ============================================================== -->

                    <?php } else { ?>
                        <div class="alert alert-danger mt-4" role="alert">
                            You do not have permission to view this page.
                        </div>
                    <?php } ?>

                </div> <!-- container -->

            </div> <!-- content -->

            <!-- Footer -->
            <?= view('layouts/adminfooter.php') ?>

        </div>
        <!-- End Page content -->

    </div>
    <!-- END wrapper -->

    <!-- Theme Settings -->
    <?= view('layouts/offcanvas'); ?>

    <!-- Vendor js -->
    <script src="<?=site_url("assets/js/vendor.min.js")?>"></script>

    <!-- DataTables js -->
    <script src="<?= base_url('assets/libs/datatables.net/js/jquery.dataTables.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') ?>"></script>

    <!-- App js -->
    <script src="<?=site_url("assets/js/app.js?v=20261026")?>"></script>

    <script>
        $(document).ready(function() {
            // Initialize DataTable
            var table = $('#approvedBookingsTable').DataTable({
                "order": [[0, "desc"]], // Order by Date descending initially
                "language": {
                    "emptyTable": "No approved bookings found."
                },
                "pageLength": 25,
                "responsive": true
            });

            // Handle View Details Modal Trigger using event delegation 
            // (important so it works on all paginated rows in DataTables)
            $('#approvedBookingsTable tbody').on('click', '.view-details-btn', function () {
                var btn = $(this);
                
                // Populate Modal Data
                $('#modal-detail-name').text(btn.data('name'));
                $('#modal-detail-email').text(btn.data('email'));
                $('#modal-detail-mobile').text(btn.data('mobile'));
                $('#modal-detail-ref').text(btn.data('ref'));
                $('#modal-detail-date').text(btn.data('date'));
                $('#modal-detail-time').text(btn.data('time'));
                $('#modal-detail-created').text(btn.data('created'));
                
                // Show the modal
                var detailsModal = new bootstrap.Modal(document.getElementById('viewDetailsModal'));
                detailsModal.show();
            });
        });
    </script>

</body>
</html>