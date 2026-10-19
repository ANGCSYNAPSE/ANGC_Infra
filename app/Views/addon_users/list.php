<?php // app/Views/addon_users/list.php
/**
 * Global Admin List — All Addon Users
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <title>Addon Users | Nivara Grand</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?= view('layouts/_favicon') ?>
    <link href="<?= base_url('assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') ?>" rel="stylesheet"/>
    <link href="<?= base_url('assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') ?>" rel="stylesheet"/>
    <link href="<?= base_url('assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css') ?>" rel="stylesheet"/>
    <link href="<?= base_url('assets/css/icons.min.css') ?>" rel="stylesheet"/>
    <link href="<?= base_url('assets/css/app.min.css') ?>" rel="stylesheet" id="app-default-stylesheet"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="<?= base_url('assets/js/config.js') ?>"></script>
    <style>
        #addon-table th, #addon-table td { padding: 12px; border: 1px solid #e2e8f0; }
        .badge-pending  { background:#fef3c7; color:#92400e; border:1px solid #fcd34d; padding:4px 9px; border-radius:20px; font-size:.72rem; font-weight:700; }
        .badge-approved { background:#d1fae5; color:#065f46; border:1px solid #6ee7b7; padding:4px 9px; border-radius:20px; font-size:.72rem; font-weight:700; }
        .badge-rejected { background:#fee2e2; color:#991b1b; border:1px solid #fca5a5; padding:4px 9px; border-radius:20px; font-size:.72rem; font-weight:700; }
    </style>
</head>
<body>
<div id="wrapper">
    <?= view('layouts/topbar'); ?>
    <div class="left-side-menu">
        <div class="h-100" data-simplebar>
            <?= view('layouts/sidemenu'); ?>
            <div class="clearfix"></div>
        </div>
    </div>
    <div class="content-page">
        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box">
                            <h4 class="page-title">Addon Users</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="#">angcINFRA</a></li>
                                    <li class="breadcrumb-item active">All Addon Users</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">All Addon Users (Associates / Family Members)</h4>
                            </div>
                            <div class="card-body">
                                <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" id="csrf_field">
                                <table id="addon-table" class="table dt-responsive nowrap w-100">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Mobile</th>
                                            <th>Relation</th>
                                            <th>Primary Member</th>
                                            <th>Ref Code</th>
                                            <th>Status</th>
                                            <th>Added On</th>
                                            <th>Options</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?= view('layouts/adminfooter.php') ?>
    </div>
</div>

<!-- Vendor JS -->
<script src="<?= base_url('assets/js/vendor.min.js') ?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="<?= base_url('assets/libs/datatables.net/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
<script src="<?= base_url('assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js') ?>"></script>
<script src="<?= base_url('assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') ?>"></script>
<script src="<?= base_url('assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js') ?>"></script>
<script src="<?= base_url('assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js') ?>"></script>
<script src="<?= base_url('assets/libs/datatables.net-buttons/js/buttons.html5.min.js') ?>"></script>
<script src="<?= base_url('assets/libs/datatables.net-buttons/js/buttons.print.min.js') ?>"></script>
<script src="<?= base_url('assets/js/pages/datatables.init.js') ?>"></script>
<script src="<?= base_url('assets/js/app.js') ?>"></script>
<script>
$(document).ready(function() {
    let csrfName = $('#csrf_field').attr('name');
    let csrfHash = $('#csrf_field').val();
    let csrfData = {}; csrfData[csrfName] = csrfHash;

    const statusBadge = {
        0: '<span class="badge-pending">⏳ Pending</span>',
        1: '<span class="badge-approved">✓ Approved</span>',
        5: '<span class="badge-rejected">✗ Rejected</span>',
    };

    var table = $('#addon-table').DataTable({
        "lengthMenu": [[25, 50, 100, -1],[25, 50, 100, "All"]],
        "pageLength": 25,
        "processing": true,
        "serverSide": true,
        "ajax": {
            "url": "<?= site_url('profile/addon/records') ?>",
            "type": "POST",
            "data": function(d) { Object.assign(d, csrfData); },
            "dataSrc": function(json) {
                if (json.newCsrfHash) { csrfHash = json.newCsrfHash; csrfData[csrfName] = csrfHash; }
                return json.data;
            }
        },
        "columns": [
            { "data": 1 }, // Name
            { "data": 2 }, // Email
            { "data": 3 }, // Mobile
            { "data": 4 }, // Relation
            { "data": 5 }, // Primary Member
            { "data": 6 }, // Ref Code
            { "data": 7, "orderable": false, "render": function(d) { return statusBadge[d] || statusBadge[0]; } },
            { "data": 8 }, // Added on
            { "data": 0, "orderable": false, "render": function(d, t, row) {
                const id = row[0];
                const viewUrl = "<?= site_url('profile/addon/view/') ?>" + id;
                return `<a href="${viewUrl}" class="btn btn-warning btn-sm" title="View Addon User">
                            <i class="bi bi-person-bounding-box"></i>
                        </a>`;
            }}
        ],
        dom: 'Bfrtip',
        buttons: ['excel', 'print']
    });
    table.buttons().container().appendTo('#addon-table_wrapper .col-md-6:eq(0)');
});
</script>
</body>
</html>