<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Direct Income | Nivara Grand</title>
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

        .pp-page-header { display: flex; align-items: flex-start; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-bottom: 28px; padding: 28px 0 0; }
        .pp-page-header .pp-title-group h1 { font-size: 1.55rem; font-weight: 700; color: var(--pp-text-primary); letter-spacing: -0.02em; margin: 0 0 4px; line-height: 1.2; }
        .pp-breadcrumb { display: flex; align-items: center; gap: 6px; font-size: .78rem; color: var(--pp-text-muted); }
        .pp-breadcrumb a { color: var(--pp-text-secondary); text-decoration: none; }
        .pp-breadcrumb a:hover { color: var(--pp-accent); }
        .pp-breadcrumb .pp-bc-sep { opacity: .5; }

        /* Stats Row */
        .pp-stats-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .pp-stat-card { background: var(--pp-surface); border-radius: var(--pp-radius); border: 1px solid var(--pp-border); padding: 18px 20px; display: flex; align-items: center; gap: 16px; box-shadow: var(--pp-shadow-sm); transition: box-shadow .2s, transform .2s; }
        .pp-stat-card:hover { box-shadow: var(--pp-shadow); transform: translateY(-1px); }
        .pp-stat-icon { width: 44px; height: 44px; border-radius: var(--pp-radius-sm); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0; }
        .pp-stat-icon.green { background: var(--pp-success-bg); color: var(--pp-success); }
        .pp-stat-icon.blue  { background: var(--pp-accent-light); color: var(--pp-accent); }
        .pp-stat-icon.purple{ background: #f3e8ff; color: #7c3aed; }
        .pp-stat-value { font-size: 1.4rem; font-weight: 700; color: var(--pp-text-primary); line-height: 1.1; font-variant-numeric: tabular-nums; }
        .pp-stat-label { font-size: .72rem; font-weight: 500; color: var(--pp-text-muted); text-transform: uppercase; letter-spacing: .05em; margin-top: 2px; }

        .pp-card { background: var(--pp-surface); border-radius: var(--pp-radius); border: 1px solid var(--pp-border); box-shadow: var(--pp-shadow); overflow: hidden; }
        .pp-card-header { display: flex; align-items: center; justify-content: space-between; padding: 20px 24px 16px; border-bottom: 1px solid var(--pp-border); gap: 12px; flex-wrap: wrap; }
        .pp-card-title { font-size: 1rem; font-weight: 700; color: var(--pp-text-primary); display: flex; align-items: center; gap: 9px; letter-spacing: -.01em; }
        .pp-card-title .pp-card-title-icon { width: 34px; height: 34px; border-radius: var(--pp-radius-sm); background: var(--pp-accent-light); color: var(--pp-accent); display: flex; align-items: center; justify-content: center; font-size: 1rem; }
        .pp-card-body { padding: 0; }

        #directTeamTable { width: 100% !important; border-collapse: separate !important; border-spacing: 0 !important; font-size: .875rem; }
        #directTeamTable thead tr th { background: #f7f8fc !important; color: var(--pp-text-secondary) !important; font-size: .7rem !important; font-weight: 600 !important; text-transform: uppercase !important; letter-spacing: .07em !important; padding: 13px 16px !important; border: none !important; border-bottom: 2px solid var(--pp-border) !important; white-space: nowrap; }
        #directTeamTable tbody tr { transition: background .15s; }
        #directTeamTable tbody tr:hover td { background: #f7f9ff !important; }
        #directTeamTable tbody tr td { padding: 13px 16px !important; border: none !important; border-bottom: 1px solid var(--pp-border) !important; color: var(--pp-text-primary); vertical-align: middle; }
        #directTeamTable tbody tr:last-child td { border-bottom: none !important; }

        .pp-user-cell { display: flex; align-items: center; gap: 10px; }
        .pp-avatar { width: 34px; height: 34px; border-radius: 50%; color: #fff; font-size: .72rem; font-weight: 700; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .pp-user-name { font-weight: 600; color: var(--pp-text-primary); font-size: .875rem; }
        
        .pp-mobile-mono { font-size: .82rem; color: var(--pp-text-primary); font-family: 'DM Mono', monospace; font-weight: 500; }
        .pp-doc-mono { font-size: .78rem; color: var(--pp-text-muted); font-family: 'DM Mono', monospace; letter-spacing: .03em; }

        .pp-status-badge { display: inline-flex; align-items: center; gap: 5px; font-size: .72rem; font-weight: 600; padding: 4px 10px; border-radius: 20px; white-space: nowrap; }
        .pp-status-badge.primary  { background: var(--pp-accent-light); color: var(--pp-accent); }
        .pp-status-badge.success  { background: var(--pp-success-bg); color: var(--pp-success); font-family: 'DM Mono', monospace; font-size: .8rem;}

        /* Locked Banner */
        .pp-locked-banner { text-align: center; padding: 60px 20px; background: var(--pp-surface); border: 1px solid var(--pp-border); border-radius: var(--pp-radius); box-shadow: var(--pp-shadow-sm); }
        .pp-locked-banner i { font-size: 3rem; color: var(--pp-text-muted); opacity: .5; margin-bottom: 16px; display: block; }
        .pp-locked-banner h5 { font-size: 1.1rem; font-weight: 700; color: var(--pp-text-primary); margin-bottom: 8px; }
        .pp-locked-banner p { font-size: .85rem; color: var(--pp-text-secondary); margin: 0; }

        /* DataTables overrides */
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

        #directTeamTable_wrapper { border-radius: 0 0 var(--pp-radius) var(--pp-radius); }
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
                    <div class="pp-title-group">
                        <h1>Direct Income</h1>
                        <div class="pp-breadcrumb">
                            <a href="javascript:void(0);">angcINFRA</a>
                            <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                            <a href="javascript:void(0);">Income</a>
                            <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                            <span>Direct Income</span>
                        </div>
                    </div>
                </div>

                <?php
                    $uv     = esc(session()->get('verified'));
                    $uarray = [3, 4, 6, 7];
                    $isAdmin = esc(session()->get('role_name')) === 'Admin';

                    // Pre-calculate stats
                    $totalIncome  = 0;
                    $totalEntries = 0;
                    $uniquePayees = [];
                    if (isset($payees)) {
                        foreach ($payees as $p) {
                            if ($p['income_type'] === 'direct') {
                                $totalIncome  += (float)($p['income_amount'] ?? 0);
                                $totalEntries++;
                                $uniquePayees[$p['ref_code']] = true;
                            }
                        }
                    }
                ?>

                <?php if (in_array($uv, $uarray)): ?>
                    
                    <div class="pp-stats-row">
                        <div class="pp-stat-card">
                            <div class="pp-stat-icon green"><i class="bi bi-currency-rupee"></i></div>
                            <div>
                                <div class="pp-stat-value">₹<?= number_format($totalIncome, 2) ?></div>
                                <div class="pp-stat-label">Total Direct Income</div>
                            </div>
                        </div>
                        <div class="pp-stat-card">
                            <div class="pp-stat-icon blue"><i class="bi bi-receipt-cutoff"></i></div>
                            <div>
                                <div class="pp-stat-value"><?= $totalEntries ?></div>
                                <div class="pp-stat-label">Total Entries</div>
                            </div>
                        </div>
                        <div class="pp-stat-card">
                            <div class="pp-stat-icon purple"><i class="bi bi-people-fill"></i></div>
                            <div>
                                <div class="pp-stat-value"><?= count($uniquePayees) ?></div>
                                <div class="pp-stat-label">Unique Payees</div>
                            </div>
                        </div>
                    </div>

                    <?= csrf_field() ?>

                    <?= view('partials/_project_scope', [
                            'projectScope'     => $projectScope     ?? null,
                            'projectScopeName' => $projectScopeName ?? 'All Projects',
                            'scopeProjects'    => $scopeProjects    ?? [],
                            'scopeIsMulti'     => $scopeIsMulti     ?? false,
                    ]) ?>

                    <div class="pp-card">
                        <div class="pp-card-header">
                            <div class="pp-card-title">
                                <div class="pp-card-title-icon"><i class="bi bi-cash-stack"></i></div>
                                Direct Income Transactions
                            </div>
                        </div>
                        <div class="pp-card-body">
                            
                            <table id="directTeamTable" class="table" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Payee ID</th>
                                        <th>Payee Name</th>
                                        <th>Payee Rank</th>
                                        <th>Project</th>
                                        <th>Amount Paid</th>
                                        <?php if ($isAdmin): ?>
                                            <th>Receiver Name</th>
                                            <th>Receiver ID</th>
                                        <?php endif; ?>
                                        <th>Income Received</th>
                                        <th>Date / Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $sno = 1;
                                    if (isset($payees)){ 
                                        foreach ($payees as $payee){
                                            if ($payee['income_type'] == 'direct') {
                                                
                                                // Payee Avatar Generation
                                                $payeeName = htmlspecialchars($payee['first_name'] . ' ' . $payee['last_name']);
                                                $parts    = explode(' ', trim($payeeName));
                                                $initials = strtoupper(substr($parts[0] ?? '', 0, 1) . substr($parts[1] ?? '', 0, 1));
                                                $palette  = ['#3b5bdb','#7c3aed','#0984e3','#0a9e6e','#d48806'];
                                                $color    = $palette[ord($initials[0] ?? 'A') % count($palette)];
                                                
                                                $userCellHTML = '
                                                    <div class="pp-user-cell">
                                                        <div class="pp-avatar" style="background:linear-gradient(135deg,' . $color . ',' . $color . 'cc);">' . $initials . '</div>
                                                        <span class="pp-user-name">' . $payeeName . '</span>
                                                    </div>';

                                                // Receiver Avatar Generation (For Admins)
                                                if ($isAdmin) {
                                                    $receiverName = htmlspecialchars(($payee['receiver_first_name'] ?? '') . ' ' . ($payee['receiver_last_name'] ?? ''));
                                                    $recParts    = explode(' ', trim($receiverName));
                                                    $recInitials = strtoupper(substr($recParts[0] ?? '', 0, 1) . substr($recParts[1] ?? '', 0, 1));
                                                    $recColor    = $palette[ord($recInitials[0] ?? 'A') % count($palette)];

                                                    $receiverCellHTML = '
                                                        <div class="pp-user-cell">
                                                            <div class="pp-avatar" style="background:linear-gradient(135deg,' . $recColor . ',' . $recColor . 'cc);">' . $recInitials . '</div>
                                                            <span class="pp-user-name">' . $receiverName . '</span>
                                                        </div>';
                                                }

                                                echo '<tr>';
                                                // Serial Number column
                                                echo '<td><span style="font-size:.75rem;color:var(--pp-text-muted);font-family:\'DM Mono\',monospace;">' . $sno . '</span></td>';
                                                echo '<td><span class="pp-doc-mono">' . chunk_split($payee['ref_code'], 4, ' ') . '</span></td>';
                                                echo '<td>' . $userCellHTML . '</td>';
                                                echo '<td><span class="pp-status-badge primary">' . htmlspecialchars($payee['payee_rank_name']) . '</span></td>';
                                                // incomes.project_id was always stamped but never shown,
                                                // so the report merged every project's commission.
                                                echo '<td><span style="font-size:.8rem;color:var(--pp-text-secondary);">' . htmlspecialchars($payee['project_name'] ?? '—') . '</span></td>';
                                                echo '<td><span class="pp-mobile-mono">₹' . number_format((float)$payee['amount_paid'], 2) . '</span></td>';

                                                if ($isAdmin){
                                                    echo '<td>' . $receiverCellHTML . '</td>';
                                                    echo '<td><span class="pp-doc-mono">' . chunk_split($payee['receiver_ref_code'], 4, ' ') . '</span></td>';
                                                }
                                                
                                                echo '<td><span class="pp-status-badge success">+₹' . number_format((float)$payee['income_amount'], 2) . '</span></td>';
                                                echo '<td><span class="pp-doc-mono">' . htmlspecialchars($payee['income_date']) . '</span></td>';
                                                echo '</tr>';
                                                
                                                $sno++; // Increment the counter
                                            }
                                        }
                                    }?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                <?php else: ?>

                    <div class="pp-locked-banner">
                        <i class="bi bi-shield-lock"></i>
                        <h5>Account Not Yet Verified</h5>
                        <p>Direct income details are available once your account has been verified and activated.</p>
                    </div>

                <?php endif; ?>

            </div> </div> <?= view('layouts/adminfooter.php') ?>

    </div> </div> <?= view('layouts/offcanvas.php') ?>

<script src="<?= site_url('assets/js/vendor.min.js') ?>"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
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

<script src="<?= site_url('assets/js/app.js') ?>"></script>

<script>
    "use strict";
    $(document).ready(function () {
        $('#directTeamTable').DataTable({
            scrollX: true,
            scrollY: '60vh',
            scrollCollapse: true,
            lengthMenu: [[25, 50, 100, -1], [25, 50, 100, "All"]],
            pageLength: 25,
            responsive: false,
            processing: true,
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
                // { extend: 'excel', text: '<i class="bi bi-file-earmark-spreadsheet me-1"></i> Excel', className: 'dt-button' },
                <?= ((esc(session()->get('verified')))=='4')?'{ extend: \'excel\', text: \'<i class="bi bi-file-earmark-spreadsheet me-1"></i> Excel\', className: \'dt-button\' }':'';?>,
                { extend: 'print', text: '<i class="bi bi-printer me-1"></i> Print',                  className: 'dt-button' }
            ],
            columnDefs: [
                { "orderable": false, "targets": 0 }  // S.No. not sortable
            ],
            language: {
                emptyTable: "No direct income transactions found.",
                zeroRecords: "No matching records found."
            }
        });
    });
</script>

</body>
</html>