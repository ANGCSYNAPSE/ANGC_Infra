<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Pending KYC Users | Nivara Grand</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured System To Generate Earnings" name="description" />
    <meta content="iMolecule" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <?= view('layouts/_favicon') ?>

    <link href="<?= base_url('assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/datatables.net-select-bs4/css/select.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/icons.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/app.min.css') ?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

    <script src="<?= base_url('assets/js/config.js') ?>"></script>

    <style>
        :root {
            --pp-bg: #f0f2f7;
            --pp-surface: #ffffff;
            --pp-border: #e4e8f0;
            --pp-text-primary: #0d1b2a;
            --pp-text-secondary: #5a6a85;
            --pp-text-muted: #8fa0b8;
            --pp-accent: #3b5bdb;
            --pp-accent-light: #eef1fd;
            --pp-accent-hover: #2f4ac2;
            --pp-success: #0a9e6e;
            --pp-success-bg: #e8faf4;
            --pp-warning: #d48806;
            --pp-warning-bg: #fff8e6;
            --pp-danger: #d63031;
            --pp-danger-bg: #fdf0f0;
            --pp-info: #0984e3;
            --pp-info-bg: #e8f4fd;
            --pp-shadow-sm: 0 1px 3px rgba(13,27,42,.06), 0 1px 2px rgba(13,27,42,.04);
            --pp-shadow: 0 4px 16px rgba(13,27,42,.08), 0 1px 4px rgba(13,27,42,.05);
            --pp-shadow-lg: 0 12px 40px rgba(13,27,42,.12), 0 4px 12px rgba(13,27,42,.07);
            --pp-radius: 12px;
            --pp-radius-sm: 8px;
            --pp-radius-xs: 6px;
        }
        body, .content-page { font-family: 'DM Sans', sans-serif !important; background-color: var(--pp-bg) !important; }

        /* ── Page Header ── */
        .pp-page-header { display: flex; align-items: flex-start; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-bottom: 28px; padding: 28px 0 0; }
        .pp-page-header .pp-title-group h1 { font-size: 1.55rem; font-weight: 700; color: var(--pp-text-primary); letter-spacing: -0.02em; margin: 0 0 4px; line-height: 1.2; }
        .pp-page-header .pp-title-group .pp-breadcrumb { display: flex; align-items: center; gap: 6px; font-size: .78rem; color: var(--pp-text-muted); }
        .pp-breadcrumb a { color: var(--pp-text-secondary); text-decoration: none; }
        .pp-breadcrumb a:hover { color: var(--pp-accent); }
        .pp-breadcrumb .pp-bc-sep { opacity: .5; }

        /* ── Stats Strip ── */
        .pp-stats-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .pp-stat-card { background: var(--pp-surface); border-radius: var(--pp-radius); border: 1px solid var(--pp-border); padding: 18px 20px; display: flex; align-items: center; gap: 16px; box-shadow: var(--pp-shadow-sm); transition: box-shadow .2s, transform .2s; }
        .pp-stat-card:hover { box-shadow: var(--pp-shadow); transform: translateY(-1px); }
        .pp-stat-icon { width: 44px; height: 44px; border-radius: var(--pp-radius-sm); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0; }
        .pp-stat-icon.blue  { background: var(--pp-accent-light); color: var(--pp-accent); }
        .pp-stat-icon.amber { background: var(--pp-warning-bg); color: var(--pp-warning); }
        .pp-stat-icon.red   { background: var(--pp-danger-bg); color: var(--pp-danger); }
        .pp-stat-icon.purple { background: #f3e8ff; color: #7c3aed; }
        .pp-stat-value { font-size: 1.5rem; font-weight: 700; color: var(--pp-text-primary); line-height: 1.1; font-variant-numeric: tabular-nums; }
        .pp-stat-label { font-size: .72rem; font-weight: 500; color: var(--pp-text-muted); text-transform: uppercase; letter-spacing: .05em; margin-top: 2px; }

        /* ── Main Card ── */
        .pp-card { background: var(--pp-surface); border-radius: var(--pp-radius); border: 1px solid var(--pp-border); box-shadow: var(--pp-shadow); overflow: hidden; }
        .pp-card-header { display: flex; align-items: center; justify-content: space-between; padding: 20px 24px 16px; border-bottom: 1px solid var(--pp-border); gap: 12px; flex-wrap: wrap; }
        .pp-card-title { font-size: 1rem; font-weight: 700; color: var(--pp-text-primary); display: flex; align-items: center; gap: 9px; letter-spacing: -.01em; }
        .pp-card-title .pp-card-title-icon { width: 34px; height: 34px; border-radius: var(--pp-radius-sm); background: var(--pp-warning-bg); color: var(--pp-warning); display: flex; align-items: center; justify-content: center; font-size: 1rem; }
        .pp-card-body { padding: 0; }

        /* ── Table Styling ── */
        #vusers-table { width: 100% !important; border-collapse: separate !important; border-spacing: 0 !important; font-size: .875rem; }
        #vusers-table thead tr th { background: #f7f8fc !important; color: var(--pp-text-secondary) !important; font-size: .7rem !important; font-weight: 600 !important; text-transform: uppercase !important; letter-spacing: .07em !important; padding: 13px 16px !important; border: none !important; border-bottom: 2px solid var(--pp-border) !important; white-space: nowrap; }
        #vusers-table tbody tr { transition: background .15s; }
        #vusers-table tbody tr:hover td { background: #f7f9ff !important; }
        #vusers-table tbody tr td { padding: 13px 16px !important; border: none !important; border-bottom: 1px solid var(--pp-border) !important; color: var(--pp-text-primary); vertical-align: middle; }
        #vusers-table tbody tr:last-child td { border-bottom: none !important; }

        /* Cell styles — rendered via JS */
        .pp-user-name { font-weight: 600; color: var(--pp-text-primary); line-height: 1.2; font-size: .875rem; }
        .pp-email-cell { font-size: .8rem; color: var(--pp-text-secondary); }
        .pp-mobile-mono { font-size: .78rem; color: var(--pp-text-secondary); font-family: 'DM Mono', monospace; }
        .pp-doc-mono { font-size: .78rem; color: var(--pp-text-muted); font-family: 'DM Mono', monospace; letter-spacing: .03em; }

        /* Status badge */
        .pp-status-badge { display: inline-flex; align-items: center; gap: 5px; font-size: .72rem; font-weight: 600; padding: 4px 10px; border-radius: 20px; white-space: nowrap; }
        .pp-status-badge.incomplete { background: var(--pp-warning-bg); color: var(--pp-warning); }

        /* Action buttons */
        .pp-actions { display: flex; align-items: center; gap: 6px; }
        .pp-btn-action { width: 34px; height: 34px; border-radius: var(--pp-radius-xs); border: 1px solid transparent; display: inline-flex; align-items: center; justify-content: center; font-size: .9rem; cursor: pointer; transition: all .15s; text-decoration: none; }
        .pp-btn-action:not(:disabled):hover { transform: translateY(-1px); box-shadow: 0 4px 10px rgba(0,0,0,.12); }
        .pp-btn-action.email    { background: var(--pp-accent-light); color: var(--pp-accent); border-color: #c8d5fb; }
        .pp-btn-action.email:hover { background: var(--pp-accent); color: #fff; }
        .pp-btn-action.view     { background: var(--pp-warning-bg); color: var(--pp-warning); border-color: #fde68a; }
        .pp-btn-action.view:hover { background: #f59e0b; color: #fff; }
        .pp-btn-action.whatsapp { background: var(--pp-success-bg); color: var(--pp-success); border-color: #b7f0d8; }
        .pp-btn-action.whatsapp:hover { background: #25d366; color: #fff; }

        /* ── DataTables overrides ── */
        .dataTables_wrapper .dataTables_filter input { border: 1.5px solid var(--pp-border) !important; border-radius: var(--pp-radius-xs) !important; padding: 6px 12px 6px 34px !important; font-size: .825rem !important; font-family: 'DM Sans', sans-serif !important; outline: none !important; background: #f7f8fc url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%238fa0b8' stroke-width='2.5'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cpath d='m21 21-4.35-4.35'/%3E%3C/svg%3E") no-repeat 10px center !important; transition: border-color .2s, box-shadow .2s !important; }
        .dataTables_wrapper .dataTables_filter input:focus { border-color: var(--pp-accent) !important; box-shadow: 0 0 0 3px rgba(59,91,219,.12) !important; }
        .dataTables_wrapper .dataTables_filter label { font-size: .825rem; color: var(--pp-text-secondary); }
        .dataTables_wrapper .dataTables_length select { border: 1.5px solid var(--pp-border) !important; border-radius: var(--pp-radius-xs) !important; padding: 5px 28px 5px 10px !important; font-size: .825rem !important; font-family: 'DM Sans', sans-serif !important; }
        .dataTables_wrapper .dataTables_length label { font-size: .825rem; color: var(--pp-text-secondary); }
        .dataTables_wrapper .dataTables_info { font-size: .8rem; color: var(--pp-text-muted); }
        .dataTables_wrapper .dataTables_paginate .paginate_button { border-radius: var(--pp-radius-xs) !important; font-size: .8rem !important; font-family: 'DM Sans', sans-serif !important; color: var(--pp-text-secondary) !important; padding: 4px 10px !important; }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover { background: var(--pp-accent) !important; border-color: var(--pp-accent) !important; color: #fff !important; }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover:not(.current) { background: var(--pp-accent-light) !important; border-color: transparent !important; color: var(--pp-accent) !important; }
        div.dt-buttons { margin-bottom: 0; }
        .dt-buttons .dt-button { background: var(--pp-surface) !important; border: 1.5px solid var(--pp-border) !important; border-radius: var(--pp-radius-xs) !important; color: var(--pp-text-secondary) !important; font-size: .8rem !important; font-family: 'DM Sans', sans-serif !important; padding: 6px 14px !important; box-shadow: none !important; transition: all .15s !important; }
        .dt-buttons .dt-button:hover { background: var(--pp-accent-light) !important; border-color: var(--pp-accent) !important; color: var(--pp-accent) !important; }

        /* ── DataTables toolbar ── */
        #vusers-table_wrapper { border-radius: 0 0 var(--pp-radius) var(--pp-radius); }
        #pp-dt-toolbar { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; padding: 14px 20px; border-bottom: 1px solid var(--pp-border); background: #fafbfd; }
        #pp-dt-toolbar-left  { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        #pp-dt-toolbar-right { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
        #pp-dt-toolbar .dataTables_length { margin: 0; }
        #pp-dt-toolbar .dataTables_length label { display: flex; align-items: center; gap: 6px; font-size: .8rem; color: var(--pp-text-secondary); margin: 0; white-space: nowrap; }
        #pp-dt-toolbar .dataTables_filter { margin: 0; }
        #pp-dt-toolbar .dataTables_filter label { display: flex; align-items: center; gap: 6px; font-size: .8rem; color: var(--pp-text-secondary); margin: 0; }
        #pp-dt-footer { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; padding: 12px 20px; border-top: 1px solid var(--pp-border); background: #fafbfd; border-radius: 0 0 var(--pp-radius) var(--pp-radius); }
        #pp-dt-footer .dataTables_info { font-size: .8rem; color: var(--pp-text-muted); margin: 0; }
        #pp-dt-footer .dataTables_paginate { margin: 0; }
        .dataTables_wrapper > .row { display: none !important; }
        #pp-dt-toolbar, #pp-dt-footer { display: flex !important; }

        /* ── WhatsApp Modal ── */
        .pp-modal .modal-content { border: none !important; border-radius: 16px !important; overflow: hidden !important; box-shadow: var(--pp-shadow-lg) !important; font-family: 'DM Sans', sans-serif !important; }
        .pp-modal-icon-circle { width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin: 0 auto 16px; }
        .pp-modal-icon-circle.green { background: var(--pp-success-bg); color: var(--pp-success); }
        .pp-modal-confirm-title { font-size: 1.05rem; font-weight: 700; color: var(--pp-text-primary); margin-bottom: 6px; }
        .pp-modal-confirm-sub   { font-size: .83rem; color: var(--pp-text-secondary); margin-bottom: 4px; }
        .pp-modal-confirm-name  { font-size: .95rem; font-weight: 700; color: var(--pp-text-primary); margin-bottom: 2px; }
        .pp-modal-confirm-email { font-size: .78rem; color: var(--pp-text-muted); margin-bottom: 18px; }
        .pp-btn { border-radius: var(--pp-radius-xs) !important; font-family: 'DM Sans', sans-serif !important; font-weight: 600 !important; font-size: .85rem !important; padding: 9px 18px !important; transition: all .15s !important; }
        .pp-btn-ghost   { background: #f0f2f7 !important; border-color: transparent !important; color: var(--pp-text-secondary) !important; }
        .pp-btn-ghost:hover { background: var(--pp-border) !important; }
        .pp-btn-success { background: var(--pp-success) !important; border-color: var(--pp-success) !important; color: #fff !important; }
        .pp-btn-success:hover { background: #07815a !important; }

        /* ── Toast ── */
        .pp-toast { display:flex; align-items:flex-start; gap:12px; background:#fff; border-radius:12px; padding:14px 16px; box-shadow: 0 8px 30px rgba(0,0,0,.12); pointer-events:all; animation:ppSlideIn .25s cubic-bezier(.21,1.02,.73,1) forwards; border-left:4px solid #ccc; min-width:300px; }
        .pp-toast.pp-success { border-color: var(--pp-success); }
        .pp-toast.pp-error   { border-color: var(--pp-danger); }
        .pp-toast-icon { font-size:1.2rem; margin-top:2px; flex-shrink:0; }
        .pp-toast.pp-success .pp-toast-icon { color: var(--pp-success); }
        .pp-toast.pp-error   .pp-toast-icon { color: var(--pp-danger); }
        .pp-toast-body { flex:1; min-width:0; }
        .pp-toast-title { font-weight:700; font-size:.83rem; color: var(--pp-text-primary); margin-bottom:2px; }
        .pp-toast-msg   { font-size:.8rem; color: var(--pp-text-secondary); line-height:1.4; }
        .pp-toast-close { background:none; border:none; cursor:pointer; color: var(--pp-text-muted); font-size:.95rem; padding:0; flex-shrink:0; }
        .pp-toast-close:hover { color: var(--pp-text-primary); }
        @keyframes ppSlideIn { from { opacity:0; transform:translateX(30px) scale(.97); } to { opacity:1; transform:translateX(0) scale(1); } }
        @keyframes ppFadeOut { to { opacity:0; transform:translateX(20px) scale(.95); } }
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

                <!-- Page Header -->
                <div class="pp-page-header">
                    <div class="pp-title-group">
                        <h1>Pending KYC</h1>
                        <div class="pp-breadcrumb">
                            <a href="javascript:void(0);">angcINFRA</a>
                            <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                            <a href="javascript:void(0);">Users</a>
                            <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                            <span>Pending KYC</span>
                        </div>
                    </div>
                </div>

                <!-- Stats Strip (populated by JS after table load) -->
                <div class="pp-stats-row" id="pp-stats-row">
                    <div class="pp-stat-card">
                        <div class="pp-stat-icon amber"><i class="bi bi-hourglass-split"></i></div>
                        <div>
                            <div class="pp-stat-value" id="stat-total">—</div>
                            <div class="pp-stat-label">Total Pending KYC</div>
                        </div>
                    </div>
                    <div class="pp-stat-card">
                        <div class="pp-stat-icon red"><i class="bi bi-person-x-fill"></i></div>
                        <div>
                            <div class="pp-stat-value" id="stat-incomplete">—</div>
                            <div class="pp-stat-label">KYC Missing</div>
                        </div>
                    </div>
                    <div class="pp-stat-card">
                        <div class="pp-stat-icon blue"><i class="bi bi-envelope-fill"></i></div>
                        <div>
                            <div class="pp-stat-value" id="stat-reminded">0</div>
                            <div class="pp-stat-label">Reminders Sent</div>
                        </div>
                    </div>
                </div>

                <!-- Main Table Card -->
                <div class="pp-card">
                    <div class="pp-card-header">
                        <div class="pp-card-title">
                            <div class="pp-card-title-icon"><i class="bi bi-shield-exclamation"></i></div>
                            Users With Pending KYC Verification
                        </div>
                    </div>
                    <div class="pp-card-body">
                        <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" id="csrf_token_field">
                        <table id="vusers-table" class="table" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Mobile</th>
                                    <th>Aadhar</th>
                                    <th>PAN Card</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>

            </div><!-- /container-fluid -->
        </div><!-- /content -->
        <?= view('layouts/adminfooter.php') ?>
    </div><!-- /content-page -->
</div><!-- /wrapper -->

<?= view('layouts/offcanvas.php') ?>

<!-- Vendor JS -->
<script src="<?= base_url('assets/js/vendor.min.js')?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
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
<script src="<?= base_url('assets/js/pages/datatables.init.js')?>"></script>
<script src="<?= base_url('assets/js/app.js')?>"></script>
<script src="<?= base_url('assets/js/user-admin-actions.js') ?>"></script>

<script>
    $(document).ready(function () {
        let csrfTokenName = $('#csrf_token_field').attr('name');
        let csrfHash      = $('#csrf_token_field').val();
        let csrfData      = {};
        if (csrfTokenName && csrfHash) csrfData[csrfTokenName] = csrfHash;

        let remindedCount = 0;

        var table = $('#vusers-table').DataTable({
            scrollX: true,
            scrollY: '60vh',
            scrollCollapse: true,
            responsive: false,
            lengthMenu: [[25, 50, 100, -1], [25, 50, 100, "All"]],
            pageLength: 100,
            processing: true,
            serverSide: true,
            order: [], // let the server's own default (newest first) stand — the frontend column indices don't line up with the backend's sortable column list
            ajax: {
                url:      "<?= base_url('users/pendingrecords') ?>",
                type:     "POST",
                dataType: "json",
                data:     function(d) { Object.assign(d, csrfData); },
                error:    function(xhr) { console.error("DataTables AJAX Error:", xhr.responseText); },
                dataSrc:  function(json) {
                    // Update stat cards after data loads
                    const total      = json.recordsFiltered || 0;
                    const incomplete = json.data ? json.data.filter(r => r[9] == "0").length : 0;
                    document.getElementById('stat-total').textContent      = total;
                    document.getElementById('stat-incomplete').textContent = incomplete;
                    return json.data;
                }
            },
            dom:
                '<"#pp-dt-toolbar"' +
                    '<"#pp-dt-toolbar-left"Bl>' +
                    '<"#pp-dt-toolbar-right"f>' +
                '>' +
                'rt' +
                '<"#pp-dt-footer"' +
                    '<"#pp-dt-footer-info"i>' +
                    '<"#pp-dt-footer-paging"p>' +
                '>',
            buttons: [
                { extend: 'excel', text: '<i class="bi bi-file-earmark-spreadsheet me-1"></i> Excel', className: 'dt-button' },
                { extend: 'print', text: '<i class="bi bi-printer me-1"></i> Print',                  className: 'dt-button' }
            ],
            columns: [
                {
                    // Name
                    data: 1,
                    render: function(data) {
                        const parts = (data || '').trim().split(' ');
                        const initials = parts.map(p => p[0] || '').join('').toUpperCase().slice(0, 2);
                        const colors = ['#3b5bdb','#7c3aed','#0984e3','#0a9e6e','#d48806'];
                        const color  = colors[initials.charCodeAt(0) % colors.length];
                        return `<div style="display:flex;align-items:center;gap:10px;">
                                    <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,${color},${color}cc);color:#fff;font-size:.72rem;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;">${initials}</div>
                                    <span class="pp-user-name">${data}</span>
                                </div>`;
                    }
                },
                { data: 2, render: d => `<span class="pp-email-cell">${d}</span>` },
                { data: 3, render: d => `<span class="pp-mobile-mono">${d}</span>` },
                { data: 4, render: d => `<span class="pp-doc-mono">${d || '—'}</span>` },
                { data: 5, render: d => `<span class="pp-doc-mono">${d || '—'}</span>` },
                {
                    data: 0, orderable: false,
                    render: function(data, type, row) {
                        const verified = parseInt(row[9]) || 0;

                        // Broker registration is free. Legacy values 1, 2, 3 and 11
                        // used to include payment stages, but the admin list must now
                        // communicate only the member's KYC state.
                        if ([0, 1, 2, 3, 11].includes(verified)) {
                            return `<span class="pp-status-badge incomplete" style="background:#fff0f6;color:#c2185b;"><i class="bi bi-file-earmark-x"></i> KYC Missing</span>`;
                        }
                        if (verified == 6) return `<span class="pp-status-badge incomplete"><i class="bi bi-shield-exclamation"></i> Pending KYC</span>`;
                        return `<span class="pp-status-badge incomplete">KYC Missing</span>`;
                    }
                },
                {
                    data: 0, orderable: false,
                    render: function(data, type, row) {
                        const userId = row[0];
                        const mobile = row[3];
                        const name   = row[1];
                        const email  = row[2];
                        const verified = parseInt(row[9]) || 0;

                        const viewUrl  = "<?= site_url('profile/viewuser/') ?>" + userId;
                        const emailUrl = "<?= base_url('users/sendprofilereminder') ?>";

                        let waNum = mobile.replace(/[^0-9]/g, '');
                        if (waNum.length === 10) waNum = '91' + waNum;
                        const waMsg = encodeURIComponent('Hello ' + name + ', your angcINFRA KYC verification is pending. Please review your profile and submit any missing documents. Thank you.');
                        const waUrl = 'https://wa.me/' + waNum + '?text=' + waMsg;

                        return `<div class="pp-actions">
                            <button type="button" class="pp-btn-action email send-profile-reminder"
                                data-name="${name}" data-email="${email}" data-url="${emailUrl}"
                                title="Send Profile Reminder Email">
                                <i class="bi bi-envelope-arrow-up"></i>
                            </button>
                            <a href="${viewUrl}" class="pp-btn-action view" title="View User">
                                <i class="bi bi-person-bounding-box"></i>
                            </a>
                            <a href="${waUrl}" target="_blank" class="pp-btn-action whatsapp wa-confirm-btn"
                               data-wa-url="${waUrl}" data-wa-name="${name}" data-wa-number="+${waNum}"
                               title="WhatsApp Reminder">
                                <i class="bi bi-whatsapp"></i>
                            </a>
                        </div>`;
                    }
                }
            ]
        });

        // WhatsApp confirm intercept
        $('#vusers-table').on('click', '.wa-confirm-btn', function(e) {
            e.preventDefault();
            const btn = $(this);
            $('#wacm-name').text(btn.data('wa-name'));
            $('#wacm-number').text(btn.data('wa-number'));
            $('#wacm-link').attr('href', btn.data('wa-url'));
            new bootstrap.Modal(document.getElementById('waConfirmModal')).show();
        });

        // Profile reminder email
        UserAdminActions.init(csrfTokenName, csrfHash, '<?= site_url('payments/csrf-token') ?>');

        $('#vusers-table').on('click', '.send-profile-reminder', function() {
            const btn  = $(this);
            const name = btn.data('name');
            const email = btn.data('email');
            const url  = btn.data('url');
            const orig = btn.html();
            btn.html('<span class="spinner-border spinner-border-sm"></span>').prop('disabled', true);
            UserAdminActions.post(url, { name, email })
            .then(data => {
                if (data.csrf) csrfHash = data.csrf;
                if (data.status === 'success') {
                    remindedCount++;
                    document.getElementById('stat-reminded').textContent = remindedCount;
                    ppToast('success', 'Email Sent', data.message);
                } else {
                    ppToast('error', 'Failed', data.message);
                }
            })
            .catch(() => ppToast('error', 'Error', 'Could not send reminder email.'))
            .finally(() => btn.html(orig).prop('disabled', false));
        });
    });
</script>

<!-- WhatsApp Confirm Modal -->
<div class="modal fade pp-modal" id="waConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:400px;">
        <div class="modal-content">
            <div class="modal-body text-center pt-4 px-4 pb-2">
                <div class="pp-modal-icon-circle green"><i class="bi bi-whatsapp"></i></div>
                <div class="pp-modal-confirm-title">Open WhatsApp?</div>
                <p class="pp-modal-confirm-sub">This will open WhatsApp to message:</p>
                <p id="wacm-name"   class="pp-modal-confirm-name"></p>
                <p id="wacm-number" class="pp-modal-confirm-email"></p>
            </div>
            <div class="modal-footer border-0 d-flex gap-2 px-4 pb-4 pt-0">
                <button type="button" class="btn pp-btn pp-btn-ghost flex-fill" data-bs-dismiss="modal">Cancel</button>
                <a id="wacm-link" href="#" target="_blank" class="btn pp-btn pp-btn-success flex-fill" data-bs-dismiss="modal">
                    <i class="bi bi-whatsapp me-1"></i> Open WhatsApp
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Toast Container -->
<div id="ppToastWrap" style="position:fixed;top:20px;right:20px;z-index:9999;display:flex;flex-direction:column;gap:10px;pointer-events:none;"></div>
<script>
    function ppToast(type, title, message, duration) {
        duration = duration || 4500;
        const icons = { success:'bi-check-circle-fill', error:'bi-x-circle-fill', info:'bi-info-circle-fill' };
        const wrap = document.getElementById('ppToastWrap');
        const t = document.createElement('div');
        t.className = 'pp-toast pp-' + type;
        t.innerHTML = `<i class="bi ${icons[type]||icons.info} pp-toast-icon"></i><div class="pp-toast-body"><div class="pp-toast-title">${title}</div><div class="pp-toast-msg">${message}</div></div><button class="pp-toast-close" onclick="this.closest('.pp-toast').remove()">&#x2715;</button>`;
        wrap.appendChild(t);
        setTimeout(() => { t.style.animation = 'ppFadeOut .3s ease forwards'; setTimeout(() => t.remove(), 300); }, duration);
    }
</script>

</body>
</html>
