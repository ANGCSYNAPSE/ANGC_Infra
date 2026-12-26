<?php
$hasNo   = static fn (array $r): bool => trim((string) $r['rera_agent_no']) !== '';
$total   = count($rows);
$filled  = count(array_filter($rows, $hasNo));
$missing = $total - $filled;
$typeOf  = static function (array $r): array {
    if ((int) ($r['is_sub_broker'] ?? 0) === 1) {
        return ['subbroker', 'Sub-Broker'];
    }
    $t = strtolower((string) $r['broker_investor']);
    return $t === 'broker' ? ['broker', 'Broker'] : ($t === 'investor' ? ['investor', 'Investor'] : ['other', 'Member']);
};
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>RERA Agent Numbers | Nivara Grand</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <?= view('layouts/_favicon') ?>

    <link href="<?= base_url('assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/icons.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/app.min.css') ?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap-icons.min.css') ?>">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

    <script src="<?= base_url('assets/js/config.js?v=20261026') ?>"></script>

    <!-- Same look as the Verified Users pages (users/verifiedlist.php). -->
    <style>
        :root {
            --pp-bg: #f0f2f7; --pp-surface: #ffffff; --pp-border: #e4e8f0;
            --pp-text-primary: #0d1b2a; --pp-text-secondary: #5a6a85; --pp-text-muted: #8fa0b8;
            --pp-accent: #f45d3d; --pp-accent-light: #eef1fd;
            --pp-success: #43a88f; --pp-success-bg: #e8faf4;
            --pp-warning: #e2b84d; --pp-warning-bg: #fbf3dd;
            --pp-danger: #dd5c7a; --pp-danger-bg: #fdf0f0;
            --pp-info: #555555; --pp-info-bg: #e8f4fd;
            --pp-shadow-sm: 0 1px 3px rgba(13,27,42,.06), 0 1px 2px rgba(13,27,42,.04);
            --pp-shadow: 0 4px 16px rgba(13,27,42,.08), 0 1px 4px rgba(13,27,42,.05);
            --pp-radius: 12px; --pp-radius-sm: 8px; --pp-radius-xs: 6px;
        }
        body, .content-page { font-family: 'DM Sans', sans-serif !important; background-color: var(--pp-bg) !important; }

        .pp-page-header { display: flex; align-items: flex-start; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-bottom: 28px; padding: 28px 0 0; }
        .pp-page-header h1 { font-size: 1.55rem; font-weight: 700; color: var(--pp-text-primary); letter-spacing: -0.02em; margin: 0 0 4px; line-height: 1.2; }
        .pp-breadcrumb { display: flex; align-items: center; gap: 6px; font-size: .78rem; color: var(--pp-text-muted); }
        .pp-breadcrumb a { color: var(--pp-text-secondary); text-decoration: none; }
        .pp-breadcrumb a:hover { color: var(--pp-accent); }
        .pp-breadcrumb .pp-bc-sep { opacity: .5; }

        .pp-stats-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .pp-stat-card { background: var(--pp-surface); border-radius: var(--pp-radius); border: 1px solid var(--pp-border); padding: 18px 20px; display: flex; align-items: center; gap: 16px; box-shadow: var(--pp-shadow-sm); }
        .pp-stat-icon { width: 44px; height: 44px; border-radius: var(--pp-radius-sm); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0; }
        .pp-stat-icon.green { background: var(--pp-success-bg); color: var(--pp-success); }
        .pp-stat-icon.amber { background: var(--pp-warning-bg); color: var(--pp-warning); }
        .pp-stat-icon.info  { background: var(--pp-info-bg); color: var(--pp-info); }
        .pp-stat-value { font-size: 1.5rem; font-weight: 700; color: var(--pp-text-primary); line-height: 1.1; font-variant-numeric: tabular-nums; }
        .pp-stat-label { font-size: .72rem; font-weight: 500; color: var(--pp-text-muted); text-transform: uppercase; letter-spacing: .05em; margin-top: 2px; }

        .pp-card { background: var(--pp-surface); border-radius: var(--pp-radius); border: 1px solid var(--pp-border); box-shadow: var(--pp-shadow); overflow: hidden; }
        .pp-card-header { display: flex; align-items: center; justify-content: space-between; padding: 20px 24px 16px; border-bottom: 1px solid var(--pp-border); gap: 12px; flex-wrap: wrap; }
        .pp-card-title { font-size: 1rem; font-weight: 700; color: var(--pp-text-primary); display: flex; align-items: center; gap: 9px; letter-spacing: -.01em; }
        .pp-card-title-icon { width: 34px; height: 34px; border-radius: var(--pp-radius-sm); background: var(--pp-success-bg); color: var(--pp-success); display: flex; align-items: center; justify-content: center; font-size: 1rem; }

        #rera-table { width: 100% !important; border-collapse: separate !important; border-spacing: 0 !important; font-size: .875rem; margin: 0 !important; }
        #rera-table thead tr th, .dataTables_scrollHead thead tr th { background: #f7f8fc !important; color: var(--pp-text-secondary) !important; font-size: .7rem !important; font-weight: 600 !important; text-transform: uppercase !important; letter-spacing: .06em !important; padding: 12px 16px !important; border: none !important; border-bottom: 1px solid var(--pp-border) !important; white-space: nowrap; }
        #rera-table tbody tr { cursor: pointer; transition: background .15s; }
        #rera-table tbody tr:hover td { background: #f7f9ff !important; }
        #rera-table tbody tr td { padding: 13px 16px !important; border: none !important; border-bottom: 1px solid var(--pp-border) !important; color: var(--pp-text-primary); vertical-align: middle; }
        #rera-table tbody tr:last-child td { border-bottom: none !important; }

        .pp-user-name { font-weight: 600; line-height: 1.2; }
        .pp-email-cell { font-size: .8rem; color: var(--pp-text-secondary); }
        .pp-mobile-mono { font-size: .78rem; color: var(--pp-text-secondary); font-family: 'DM Mono', monospace; }
        .pp-rera-no { font-family: 'DM Mono', monospace; font-size: .82rem; letter-spacing: .03em; }
        .pp-badge { display: inline-flex; align-items: center; gap: 5px; font-size: .72rem; font-weight: 600; padding: 4px 10px; border-radius: 20px; white-space: nowrap; }
        .pp-badge.broker    { background: #fbf3dd; color: #8a6414; }
        .pp-badge.investor  { background: var(--pp-info-bg); color: var(--pp-info); }
        .pp-badge.subbroker { background: #e6f4ef; color: #2f8a72; }
        .pp-badge.other     { background: #f0f0f7; color: var(--pp-text-secondary); }
        .pp-badge.ok        { background: var(--pp-success-bg); color: var(--pp-success); }
        .pp-badge.missing   { background: var(--pp-danger-bg); color: var(--pp-danger); }

        /* DataTables toolbar / footer, as on the Verified Users page */
        .dataTables_wrapper > .row { display: none !important; }
        #pp-dt-toolbar, #pp-dt-footer { display: flex !important; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; padding: 14px 20px; background: #fafbfd; }
        #pp-dt-toolbar { border-bottom: 1px solid var(--pp-border); }
        #pp-dt-footer  { border-top: 1px solid var(--pp-border); padding: 12px 20px; }
        #pp-dt-toolbar-left, #pp-dt-toolbar-right { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        #pp-dt-toolbar .dataTables_length, #pp-dt-toolbar .dataTables_filter, #pp-dt-footer .dataTables_info, #pp-dt-footer .dataTables_paginate { margin: 0; padding: 0; }
        #pp-dt-toolbar label { display: flex; align-items: center; gap: 6px; font-size: .8rem; color: var(--pp-text-secondary); margin: 0; white-space: nowrap; }
        .dataTables_wrapper .dataTables_filter input, .dataTables_wrapper .dataTables_length select { border: 1.5px solid var(--pp-border) !important; border-radius: var(--pp-radius-xs) !important; padding: 5px 10px !important; font-size: .825rem !important; }
        .dataTables_wrapper .dataTables_filter input:focus { border-color: var(--pp-accent) !important; box-shadow: 0 0 0 3px rgba(244,93,61,.12) !important; outline: none; }
        .dataTables_wrapper .dataTables_info { font-size: .8rem; color: var(--pp-text-muted); }
        .dataTables_wrapper .dataTables_paginate .paginate_button { border-radius: var(--pp-radius-xs) !important; font-size: .8rem !important; margin-left: 6px !important; }
        .dataTables_wrapper .dataTables_paginate .paginate_button:first-child { margin-left: 0 !important; }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover { background: var(--pp-accent) !important; border-color: var(--pp-accent) !important; color: #fff !important; }
        .dt-buttons .dt-button { background: var(--pp-surface) !important; border: 1.5px solid var(--pp-border) !important; border-radius: var(--pp-radius-xs) !important; color: var(--pp-text-secondary) !important; font-size: .8rem !important; font-weight: 600 !important; padding: 5px 12px !important; }
        .dt-buttons .dt-button:hover { background: var(--pp-accent-light) !important; border-color: var(--pp-accent) !important; color: var(--pp-accent) !important; }
        .pp-empty { padding: 48px 20px; text-align: center; color: var(--pp-text-muted); font-size: .9rem; }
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

                <div class="pp-page-header">
                    <div>
                        <h1>RERA Agent Numbers</h1>
                        <div class="pp-breadcrumb">
                            <a href="javascript:void(0);">ANGC Infra</a>
                            <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                            <a href="javascript:void(0);">Users</a>
                            <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                            <span>RERA Agent Numbers</span>
                        </div>
                    </div>
                </div>

                <div class="pp-stats-row">
                    <div class="pp-stat-card">
                        <div class="pp-stat-icon info"><i class="bi bi-people-fill"></i></div>
                        <div><div class="pp-stat-value"><?= $total ?></div><div class="pp-stat-label">Agents to track</div></div>
                    </div>
                    <div class="pp-stat-card">
                        <div class="pp-stat-icon green"><i class="bi bi-patch-check-fill"></i></div>
                        <div><div class="pp-stat-value"><?= $filled ?></div><div class="pp-stat-label">Number entered</div></div>
                    </div>
                    <div class="pp-stat-card">
                        <div class="pp-stat-icon amber"><i class="bi bi-exclamation-triangle-fill"></i></div>
                        <div><div class="pp-stat-value"><?= $missing ?></div><div class="pp-stat-label">Number missing</div></div>
                    </div>
                </div>

                <div class="pp-card">
                    <div class="pp-card-header">
                        <div class="pp-card-title">
                            <div class="pp-card-title-icon"><i class="bi bi-award-fill"></i></div>
                            RERA Agent Numbers
                        </div>
                    </div>
                    <?php if ($rows === []): ?>
                        <div class="pp-empty">No brokers or commission earners yet.</div>
                    <?php else: ?>
                    <table id="rera-table" class="table nowrap w-100">
                        <thead>
                            <tr><th>Name</th><th>Type</th><th>Email</th><th>Mobile</th><th>RERA Agent Number</th></tr>
                        </thead>
                        <tbody>
                        <?php foreach ($rows as $r): [$tCls, $tLabel] = $typeOf($r); ?>
                            <tr data-href="<?= site_url('profile/viewuser/' . (int) $r['id']) ?>">
                                <td><span class="pp-user-name"><?= esc(trim($r['first_name'] . ' ' . $r['last_name'])) ?></span></td>
                                <td><span class="pp-badge <?= $tCls ?>"><?= $tLabel ?></span></td>
                                <td class="pp-email-cell"><?= esc($r['email']) ?></td>
                                <td class="pp-mobile-mono"><?= esc($r['mobile']) ?></td>
                                <td data-order="<?= $hasNo($r) ? 1 : 0 ?>">
                                    <?php if ($hasNo($r)): ?>
                                        <span class="pp-rera-no"><?= esc($r['rera_agent_no']) ?></span>
                                    <?php else: ?>
                                        <span class="pp-badge missing">Missing</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php endif; ?>
                </div>

            </div>
        </div>
        <?= view('layouts/adminfooter.php') ?>
    </div>
</div>

<?= view('layouts/offcanvas'); ?>

<script src="<?= base_url('assets/js/vendor.min.js') ?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="<?= base_url('assets/libs/datatables.net/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
<script src="<?= base_url('assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js') ?>"></script>
<script src="<?= base_url('assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js') ?>"></script>
<script src="<?= base_url('assets/libs/datatables.net-buttons/js/buttons.html5.min.js') ?>"></script>
<script src="<?= base_url('assets/libs/datatables.net-buttons/js/buttons.print.min.js') ?>"></script>
<script src="<?= base_url('assets/js/app.js?v=20261026') ?>"></script>
<script>
$(function () {
    if (!document.getElementById('rera-table')) return;
    $('#rera-table').DataTable({
        // Same as Verified Users: the table scrolls sideways inside the card on small screens.
        scrollX: true,
        scrollY: '60vh',
        scrollCollapse: true,
        responsive: false,
        pageLength: 25,
        lengthMenu: [[25, 50, 100, -1], [25, 50, 100, 'All']],
        order: [[4, 'asc'], [0, 'asc']],   // missing numbers first, then by name
        // Phones/tablets (folded mode, angc-dt-mobile.js): only Name + RERA number on the row;
        // Type, Email, Mobile always go inside the "+" details ('none' = Responsive's "details only").
        columnDefs: [
            { targets: 0, responsivePriority: 1 },
            { targets: 4, responsivePriority: 2 },
            { targets: [1, 2, 3], className: 'none' }
        ],
        dom: '<"#pp-dt-toolbar"<"#pp-dt-toolbar-left"Bl><"#pp-dt-toolbar-right"f>>rt<"#pp-dt-footer"ip>',
        buttons: [
            { extend: 'excel', text: '<i class="bi bi-file-earmark-spreadsheet me-1"></i> Excel', className: 'dt-button', title: 'RERA agent numbers' },
            { extend: 'print', text: '<i class="bi bi-printer me-1"></i> Print', className: 'dt-button', title: 'RERA agent numbers' }
        ],
        language: { search: '', searchPlaceholder: 'Search name, email, number…', emptyTable: 'No brokers or commission earners yet.' }
    });
    // A row opens the member's profile, like the Verified Users list.
    // On phones the first cell holds the "+" that unfolds hidden columns, so it does not navigate.
    $('#rera-table tbody').on('click', 'tr[data-href]', function (e) {
        if ($(e.target).closest('td.dtr-control').length) return;
        window.location = this.dataset.href;
    });
});
</script>
</body>
</html>
