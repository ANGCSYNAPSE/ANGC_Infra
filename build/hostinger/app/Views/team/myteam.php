<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>My Direct Team | Nivara Grand</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured System To Generate Earnings" name="description" />
    <meta content="Nivara Grand" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <?= view('layouts/_favicon') ?>

    <link href="<?= base_url('assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/datatables.net-select-bs4/css/select.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />

    <link href="<?= base_url('assets/css/icons.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/app.min.css') ?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
    <link rel="preload" href="<?= base_url('assets/fonts/bootstrap-icons-1.11.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap-icons.min.css') ?>">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

    <script src="<?= base_url('assets/js/config.js?v=20261026') ?>"></script>

    <style>
        :root {
            --pp-bg: #f0f2f7;
            --pp-surface: #ffffff;
            --pp-border: #e4e8f0;
            --pp-text-primary: #0d1b2a;
            --pp-text-secondary: #5a6a85;
            --pp-text-muted: #8fa0b8;
            --pp-accent: #f45d3d;
            --pp-accent-light: #eef1fd;
            --pp-accent-hover: #2f4ac2;
            --pp-success: #43a88f;
            --pp-success-bg: #e8faf4;
            --pp-warning: #e2b84d;
            --pp-warning-bg: #fbf3dd;
            --pp-danger: #dd5c7a;
            --pp-danger-bg: #fdf0f0;
            --pp-info: #555555;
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

        /* Keep the disclosure control, avatar and name aligned at every responsive breakpoint. */
        html body #directTeamTable.dataTable:not(#ng-x) > tbody > tr:not(.child) > td:nth-child(3) { padding-left:16px !important; }
        html body #directTeamTable.dataTable:not(#ng-x) > thead > tr > th:nth-child(3) { padding-left:60px !important; }
        html body #directTeamTable.dataTable:not(#ng-x).dtr-inline.collapsed > tbody > tr > td.dtr-control { position:relative; padding-left:48px !important; }
        html body #directTeamTable.dataTable:not(#ng-x).dtr-inline.collapsed > tbody > tr > td.dtr-control::before {
            left:16px !important; top:50% !important; transform:translateY(-50%) !important; margin:0 !important;
            width:18px !important; height:18px !important;
            background:linear-gradient(#fff,#fff) center / 8px 2px no-repeat, linear-gradient(#fff,#fff) center / 2px 8px no-repeat, #141416 !important;
        }
        html body #directTeamTable.dataTable:not(#ng-x).dtr-inline.collapsed > tbody > tr.parent > td.dtr-control::before {
            background:linear-gradient(#fff,#fff) center / 8px 2px no-repeat, #8e8e93 !important;
        }
        html body #directTeamTable.dataTable:not(#ng-x).collapsed:has(> tbody > tr > td:nth-child(3).dtr-control) > thead > tr > th:nth-child(3) { padding-left:92px !important; }
        html body #directTeamTable.dataTable:not(#ng-x).collapsed:has(> tbody > tr > td:first-child.dtr-control) > thead > tr > th:first-child { padding-left:48px !important; }

        .pp-user-cell { display: flex; align-items: center; gap: 10px; }
        .pp-avatar { width: 34px; height: 34px; border-radius: 50%; color: #fff; font-size: .72rem; font-weight: 700; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .pp-user-name { font-weight: 600; color: var(--pp-text-primary); font-size: .875rem; white-space: nowrap; }
        
        .pp-mobile-mono { font-size: .82rem; color: var(--pp-text-primary); font-family: 'DM Mono', monospace; font-weight: 500; }
        .pp-doc-mono { font-size: .78rem; color: var(--pp-text-muted); font-family: 'DM Mono', monospace; letter-spacing: .03em; white-space: nowrap; }

        .pp-status-badge { display: inline-flex; align-items: center; gap: 5px; font-size: .72rem; font-weight: 600; padding: 4px 10px; border-radius: 20px; white-space: nowrap; }
        .pp-status-badge.primary  { background: var(--pp-accent-light); color: var(--pp-accent); }
        .pp-status-badge.success  { background: var(--pp-success-bg); color: var(--pp-success); }
        .pp-status-badge.danger   { background: var(--pp-danger-bg); color: var(--pp-danger); }

        /* Action Buttons */
        .pp-actions { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
        .pp-btn-action { width: 32px; height: 32px; border-radius: var(--pp-radius-xs); border: 1px solid transparent; display: inline-flex; align-items: center; justify-content: center; font-size: .9rem; cursor: pointer; transition: all .15s; text-decoration: none; background: none; }
        .pp-btn-action:hover { transform: translateY(-1px); box-shadow: 0 4px 10px rgba(0,0,0,.12); color: #fff; }
        .pp-btn-action.view { background: var(--pp-warning-bg); color: var(--pp-warning); border-color: #f0dba3; }
        .pp-btn-action.view:hover { background: var(--pp-warning); color: #fff; }
        .pp-btn-action.tree { background: var(--pp-accent-light); color: var(--pp-accent); border-color: #c8d5fb; }
        .pp-btn-action.tree:hover { background: var(--pp-accent); color: #fff; }
        .pp-btn-action.promote { background: #e6f4ef; color: #2f8a72; border-color: #bfe6da; }
        .pp-btn-action.promote:hover { background: #2f8a72; color: #fff; }

        /* DataTables overrides */
        .dataTables_wrapper .dataTables_filter input { border: 1.5px solid var(--pp-border) !important; border-radius: var(--pp-radius-xs) !important; padding: 6px 12px 6px 34px !important; font-size: .825rem !important; font-family: 'DM Sans', sans-serif !important; outline: none !important; background: #f7f8fc url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%238fa0b8' stroke-width='2.5'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cpath d='m21 21-4.35-4.35'/%3E%3C/svg%3E") no-repeat 10px center !important; transition: border-color .2s, box-shadow .2s !important; }
        .dataTables_wrapper .dataTables_filter input:focus { border-color: var(--pp-accent) !important; box-shadow: 0 0 0 3px rgba(244,93,61,.12) !important; }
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
        .tooltip-inner { font-family: 'DM Sans', sans-serif; font-size: .75rem; }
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
                        <h1>My Direct Team</h1>
                        <div class="pp-breadcrumb">
                            <a href="javascript:void(0);">ANGC Infra</a>
                            <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                            <a href="javascript:void(0);">Pages</a>
                            <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                            <span>Direct Team</span>
                        </div>
                    </div>
                </div>
                
                <?php 
                    $uv = esc(session()->get('verified'));
                    $uarray = [3,4,6,7];
                    if (in_array($uv, $uarray)) { ?>

                        <div class="pp-card">
                            <div class="pp-card-header">
                                <div class="pp-card-title">
                                    <div class="pp-card-title-icon"><i class="bi bi-people-fill"></i></div>
                                    View All Verified Users
                                </div>
                                <?php
                                    // Admin: share his broker link to add brokers below him (same link rule as the topbar's Broker Code).
                                    if (session()->get('isAdmin')):
                                        $adShort = trim((string) session()->get('tinyurl'));
                                        $adRef   = trim((string) session()->get('ref'));
                                        $adBrUrl = preg_match('/^[A-Za-z0-9_-]{1,64}$/', $adShort) ? site_url('a/' . rawurlencode($adShort))
                                                 : ($adRef !== '' ? site_url('register?ref=' . rawurlencode($adRef . 'br')) : '');
                                        if ($adBrUrl !== ''):
                                ?>
                                    <button type="button" class="topbar-btn topbar-btn-warning ms-auto" id="copyBr3Button" data-id="<?= esc($adBrUrl, 'attr') ?>" title="Share your broker link to add brokers below you">
                                        <i class="bi bi-briefcase-fill me-1"></i> Broker Code
                                    </button>
                                <?php endif; endif; ?>
                            </div>
                            <div class="pp-card-body" data-live="team-direct">
                                <?= csrf_field() ?>
                                <table id="directTeamTable" class="table table-responsive" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Percentage</th>
                                            <th>Rank</th>
                                            <th>Total Investment</th>
                                            <th>Status</th>
                                            <th>Date/Time</th>
                                            <th>Options</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $i = 1;
                                        foreach($users as $user){
                                            $viewUrl = site_url('profile/viewuser/').$user['id'];
                                            $treeUrl = site_url('/team/usertreview/').$user['id'];

                                            // Avatar Generation logic for User
                                            $fullName = htmlspecialchars($user['first_name'].' '.$user['last_name']);
                                            $parts    = explode(' ', trim($fullName));
                                            $initials = strtoupper(substr($parts[0] ?? '', 0, 1) . substr($parts[1] ?? '', 0, 1));
                                            $palette  = ['#f45d3d','#333333','#555555','#43a88f','#e2b84d'];
                                            $color    = $palette[ord($initials[0] ?? 'A') % count($palette)];
                                            
                                            $userCellHTML = '
                                                <div class="pp-user-cell">
                                                    <div class="pp-avatar" style="background:linear-gradient(135deg,' . $color . ',' . $color . 'cc);">' . $initials . '</div>
                                                    <span class="pp-user-name">' . $fullName . '</span>
                                                </div>';

                                            // Status format: Stripping HTML tags coming from backend
                                            $cleanStatus = strip_tags($user['status']); 
                                            $statusLower = strtolower(trim($cleanStatus));
                                            $statusClass = ($statusLower === 'active' || $statusLower === 'paid' || $statusLower === 'verified') ? 'success' : 'danger';

                                            echo '<tr>';
                                            echo '<td><span style="font-size:.75rem;color:var(--pp-text-muted);font-family:\'DM Mono\',monospace;">' . $i . '</span></td>';
                                            echo '<td><span class="pp-doc-mono">' . chunk_split($user['ref_code'], 4, ' ') . '</span></td>';
                                            echo '<td>' . $userCellHTML . '</td>';
                                            echo '<td><span style="font-size:.8rem;color:var(--pp-text-secondary);">' . htmlspecialchars($user['email']) . '</span></td>';
                                            echo '<td><span class="pp-mobile-mono">' . htmlspecialchars($user['mobile']) . '</span></td>';
                                            echo '<td data-order="' . htmlspecialchars($user['rankvalue']) . '"><span class="pp-mobile-mono">' . htmlspecialchars($user['rankvalue']) . '%</span></td>';
                                            echo '<td><span class="pp-status-badge primary">' . htmlspecialchars($user['rankname']) . '</span></td>';
                                            echo '<td data-order="' . htmlspecialchars($user['total']) . '"><span class="pp-mobile-mono">₹' . htmlspecialchars($user['total']) . '</span></td>';
                                            
                                            // Render Cleaned Status Badge
                                            echo '<td><span class="pp-status-badge ' . $statusClass . '">' . htmlspecialchars(ucfirst($cleanStatus)) . '</span></td>';
                                            
                                            echo '<td><span class="pp-doc-mono">' . htmlspecialchars($user['created_at']) . '</span></td>';
                                            
                                            // Sub-broker: badge once promoted; a "make" button for brokers the admin allowed
                                            $subBrokerHtml = '';
                                            if (($user['broker_investor'] ?? '') === 'Investor') {
                                                if ((int) ($user['is_sub_broker'] ?? 0) === 1) {
                                                    $subBrokerHtml = '<span class="pp-status-badge success" title="Sub-broker">Sub-broker</span>';
                                                } elseif ((int) session()->get('can_promote_sub_broker') === 1 && session()->get('broker_investor') === 'Broker') {
                                                    $subBrokerHtml = '<form method="post" action="' . site_url('team/make-sub-broker') . '" style="display:contents"'
                                                        . ' data-confirm="' . esc($fullName . ' will be able to add investors below him and will get rank, team, income and withdrawals. Only the admin can undo this.', 'attr') . '"'
                                                        . ' data-confirm-title="Make sub-broker" data-confirm-tone="warning" data-confirm-ok="Make sub-broker">'
                                                        . csrf_field() . '<input type="hidden" name="user_id" value="' . (int) $user['id'] . '">'
                                                        . '<button type="submit" class="pp-btn-action promote" data-bs-toggle="tooltip" data-bs-placement="top" title="Make Sub-Broker"><i class="bi bi-person-badge-fill" data-keep-icon></i></button></form>';
                                                }
                                            }

                                            // Options Actions
                                            echo '<td>
                                                    <div class="pp-actions">
                                                        <a href="' . $viewUrl . '" class="pp-btn-action view" data-bs-toggle="tooltip" data-bs-placement="top" title="View User">
                                                            <i class="bi bi-person-bounding-box" data-keep-icon></i>
                                                        </a>
                                                        <a href="' . $treeUrl . '" class="pp-btn-action tree" data-bs-toggle="tooltip" data-bs-placement="top" title="View Tree">
                                                            <i class="bi bi-diagram-3-fill" data-keep-icon></i>
                                                        </a>
                                                        ' . $subBrokerHtml . '
                                                    </div>
                                                  </td>';
                                            echo '</tr>';

                                            $i++;
                                        }?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                <?php } ?> 

            </div> </div> <?= view('layouts/footer.php') ?>

    </div> </div> <?= view('layouts/offcanvas.php') ?>

<script src="<?= site_url('assets/js/vendor.min.js') ?>"></script>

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

<script src="<?= site_url('assets/js/app.js?v=20261026') ?>"></script>

<script>
    "use strict";
    // Also run again when the topbar swaps in a fresh team table (a member was promoted, joined or paid).
    function initDirectTeam() {
        if ($.fn.dataTable.isDataTable('#directTeamTable')) return;   // table not swapped this time
        // Initialize tooltips for the action buttons
        $('[data-bs-toggle="tooltip"]').tooltip();

        $('#directTeamTable').DataTable({
            lengthMenu: [[25, 50, 100, -1], [25, 50, 100, "All"]],
            pageLength: 25,
            responsive: true,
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
                <?= ((esc(session()->get('verified')))=='4')?'{ extend: \'excel\', text: \'<i class="bi bi-file-earmark-spreadsheet me-1"></i> Excel\', className: \'dt-button\' }':'';?>,
                { extend: 'print', text: '<i class="bi bi-printer me-1"></i> Print',                  className: 'dt-button' }
            ],
            columnDefs: [
                { "orderable": false, "targets": [0, 10] } // Disable sorting on S.No and Options
            ],
            language: {
                emptyTable: "No direct team members found.",
                zeroRecords: "No matching records found."
            }
        });
    }
    $(document).ready(initDirectTeam);
    document.addEventListener('gs:live-swapped', initDirectTeam);
</script>

</body>
</html>