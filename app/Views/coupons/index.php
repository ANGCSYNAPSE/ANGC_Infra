<?= view('layouts/header'); ?>

<!-- plugins -->
<link href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css')?>" rel="stylesheet" type="text/css" />

<!-- DataTables CSS -->
<link href="<?= base_url('assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
<link href="<?= base_url('assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
<link href="<?= base_url('assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<!-- Icons CSS -->
<link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />

<!-- App CSS -->
<link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />

<!-- Config js -->
<script src="<?= base_url('assets/js/config.js');?>"></script>
<style>
    #coupons-table th, #coupons-table td { padding: 11px 13px; vertical-align: middle; }
    #coupons-table thead th { white-space: nowrap; }
    #coupons-table td:nth-child(2) { min-width: 160px; white-space: nowrap; } /* Code column */
    .badge { font-size: .75rem; padding: 5px 9px; }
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
                    <?php 
                        $uv = esc(session()->get('verified'));
                        $uarray = [4,9];
                    if (in_array($uv, $uarray)) { ?>
                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box">
                                    <h4 class="page-title">Credit Note Management</h4>
                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">angcINFRA</a></li>
                                            <li class="breadcrumb-item active">Manage Credit Notes</li>
                                        </ol>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="container mt-5">
                                    <div class="d-flex justify-content-between align-items-center mb-4">
                                        <h2><?= esc($title) ?></h2>
                                        <div class="d-flex gap-2">
                                            <a href="<?= base_url('coupons/bulk') ?>" class="btn btn-outline-primary">
                                                <i class="bi bi-collection me-1"></i> Bulk Broker Notes
                                            </a>
                                            <a href="<?= base_url('coupons/new') ?>" class="btn btn-success">
                                                <i class="bi bi-plus-circle me-1"></i> Add New Credit Note
                                            </a>
                                        </div>
                                    </div>

                                    <?= view('layouts/_alerts') ?>

                                    <?= view('partials/_project_scope', [
                                            'projectScope'     => $projectScope     ?? null,
                                            'projectScopeName' => $projectScopeName ?? 'All Projects',
                                            'scopeProjects'    => $scopeProjects    ?? [],
                                            'scopeIsMulti'     => $scopeIsMulti     ?? false,
                                    ]) ?>

                                    <div class="table-responsive">
                                        <table id="coupons-table" class="table table-striped table-hover align-middle w-100">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Code</th>
                                                    <th>Project</th>
                                                    <th>User Name</th>
                                                    <th>Ref Code</th>
                                                    <th>Type</th>
                                                    <th>Value</th>
                                                    <th>Limit/Used</th>
                                                    <th>Expires</th>
                                                    <th>Created By</th>
                                                    <th>Assigned To</th>
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $i = 1; foreach ($coupons as $coupon): ?>
                                                <tr>
                                                    <td><?= $i++ ?></td>
                                                    <td>
                                                        <strong><?= esc($coupon['code']) ?></strong>
                                                        <?php if (!empty($coupon['is_bulk'])): ?>
                                                            <span class="badge bg-primary ms-1" title="Pre-generated broker pool coupon">Broker Pool</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?= esc($coupon['project_name'] ?? 'Any project') ?></td>
                                                    <td><?= esc($coupon['description'] ?? '—') ?></td>
                                                    <td>
                                                        <?php if (!empty($coupon['ref_code'])): ?>
                                                            <code><?= esc($coupon['ref_code']) ?></code>
                                                        <?php else: ?>
                                                            <span class="text-muted">—</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?= esc(ucfirst($coupon['type'])) ?></td>
                                                    <td>
                                                        <?php if ($coupon['type'] == 'percent'): ?>
                                                            <?= number_format($coupon['value'], 0) ?>%
                                                        <?php else: ?>
                                                            ₹<?= number_format($coupon['value'], 2) ?>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?= (int) $coupon['times_used'] >= 1 ? '1 / 1' : '0 / 1' ?>
                                                    </td>
                                                    <td>
                                                        <?= $coupon['expires_at'] ? date('d M Y', strtotime($coupon['expires_at'])) : '<span class="text-muted">N/A</span>' ?>
                                                    </td>
                                                    <td>
                                                        <?php if (!empty($coupon['_created_by_name'])): ?>
                                                            <span class="badge bg-warning text-dark" title="Issued by a user">User</span>
                                                            <span class="d-block small text-muted"><?= esc($coupon['_created_by_name']) ?></span>
                                                        <?php else: ?>
                                                            <span class="badge bg-secondary">Admin</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if (!empty($coupon['_assigned_broker_name'])): ?>
                                                            <span class="small"><i class="bi bi-person-badge me-1"></i><?= esc($coupon['_assigned_broker_name']) ?></span>
                                                        <?php else: ?>
                                                            <span class="text-muted">—</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                            $limitHit = (int) $coupon['times_used'] >= 1;   // single use
                                                        ?>
                                                        <?php if ($coupon['is_active'] && !$limitHit): ?>
                                                            <span class="badge bg-success">Available</span>
                                                        <?php elseif ($limitHit): ?>
                                                            <span class="badge bg-danger">Used</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-secondary">Inactive</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                            $isUsed = $coupon['times_used'] >= 1;
                                                            // One note, one use: a spent note is closed. Issue a new one instead.
                                                            $editClass = $isUsed ? 'btn-secondary disabled' : 'btn-info text-white';
                                                            $editTitle = $isUsed ? 'Used — issue a new credit note for another purchase' : 'Edit';
                                                        ?>
                                                        <a href="<?= base_url('coupons/edit/' . $coupon['id']) ?>"
                                                           class="btn btn-sm <?= $editClass ?>"
                                                           title="<?= $editTitle ?>"
                                                           <?= $isUsed ? 'aria-disabled="true" tabindex="-1"' : '' ?>>
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end page title -->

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

    <!-- DataTables JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="<?= base_url('assets/libs/datatables.net/js/jquery.dataTables.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js') ?>"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="<?= base_url('assets/libs/datatables.net-buttons/js/buttons.html5.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-buttons/js/buttons.print.min.js') ?>"></script>

    <!-- App js -->
    <script src="<?=site_url("assets/js/app.js")?>"></script>

    <script>
    "use strict";
    $(document).ready(function () {
        var table = $('#coupons-table').DataTable({
            responsive: true,
            lengthMenu: [[25, 50, 100, -1], [25, 50, 100, "All"]],
            pageLength: 25,
            order: [[0, 'desc']],
            dom: '<"row align-items-center mb-3"<"col-md-6"B><"col-md-6 d-flex justify-content-end"f>>rtip',
            buttons: [
                {
                    extend: 'excel',
                    text: '<i class="bi bi-file-earmark-excel me-1"></i> Export Excel',
                    className: 'btn btn-sm btn-success',
                    exportOptions: { columns: [0,1,2,3,4,5,6,7,8,9] } // exclude Actions column
                },
                {
                    extend: 'print',
                    text: '<i class="bi bi-printer me-1"></i> Print',
                    className: 'btn btn-sm btn-secondary',
                    exportOptions: { columns: [0,1,2,3,4,5,6,7,8,9] }
                }
            ],
            language: {
                search: '',
                searchPlaceholder: '🔍  Search by code, user, ref code, status…',
                lengthMenu: 'Show _MENU_ entries',
                info: 'Showing _START_ to _END_ of _TOTAL_ credit notes',
                emptyTable: 'No credit notes found.',
                zeroRecords: 'No matching credit notes found.'
            },
            columnDefs: [
                { orderable: false, targets: [-1] },  // Disable sort on Actions column
                { responsivePriority: 1, targets: 1 }, // Code always visible
                { responsivePriority: 2, targets: 2 }, // User Name second priority
                { responsivePriority: 3, targets: 9 }  // Status third
            ]
        });

        // Move DataTables search box to look nicer
        $('#coupons-table_filter input').addClass('form-control form-control-sm').css('min-width', '260px');
    });
    </script>


</body>


</html>