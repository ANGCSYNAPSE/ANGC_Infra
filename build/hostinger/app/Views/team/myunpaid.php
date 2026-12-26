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

        /* Partial Payment button */
        .pp-btn-action.partial-pay-on  { background: var(--pp-success-bg); color: var(--pp-success); border-color: #b7f0d8; }
        .pp-btn-action.partial-pay-on:hover  { background: var(--pp-success); color: #fff; }
        .pp-btn-action.partial-pay-off { background: var(--pp-danger-bg); color: var(--pp-danger); border-color: #f6c3cf; }
        .pp-btn-action.partial-pay-off:hover { background: var(--pp-danger); color: #fff; }

        /* Partial Payment Modal */
        .ppm-modal .modal-content { border: none !important; border-radius: 16px !important; overflow: hidden !important; box-shadow: var(--pp-shadow-lg) !important; font-family: 'DM Sans', sans-serif !important; }
        .ppm-icon-circle { width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin: 0 auto 16px; background: var(--pp-accent-light); color: var(--pp-accent); }
        .ppm-title  { font-size: 1.05rem; font-weight: 700; color: var(--pp-text-primary); text-align: center; margin-bottom: 6px; }
        .ppm-sub    { font-size: .83rem; color: var(--pp-text-secondary); text-align: center; margin-bottom: 4px; }
        .ppm-name   { font-size: .95rem; font-weight: 700; color: var(--pp-text-primary); text-align: center; margin-bottom: 0; }
        .ppm-toggle-row { display: flex; align-items: center; justify-content: space-between; background: #f7f8fc; border-radius: 10px; padding: 12px 16px; margin: 14px 0 10px; }
        .ppm-toggle-label { font-size: .85rem; font-weight: 600; color: var(--pp-text-primary); }
        .ppm-toggle-sub   { font-size: .75rem; color: var(--pp-text-muted); margin-top: 2px; }
        .form-check-input:checked { background-color: var(--pp-accent) !important; border-color: var(--pp-accent) !important; }
        .ppm-btn { border-radius: var(--pp-radius-xs) !important; font-family: 'DM Sans', sans-serif !important; font-weight: 600 !important; font-size: .85rem !important; padding: 9px 18px !important; transition: all .15s !important; }
        .ppm-btn-ghost   { background: #f0f2f7 !important; border-color: transparent !important; color: var(--pp-text-secondary) !important; }
        .ppm-btn-ghost:hover { background: var(--pp-border) !important; }
        .ppm-btn-success { background: var(--pp-success) !important; border-color: var(--pp-success) !important; color: #fff !important; }
        .ppm-btn-success:hover { background: #07815a !important; }
        .ppm-btn-danger  { background: var(--pp-danger) !important; border-color: var(--pp-danger) !important; color: #fff !important; }
        .ppm-btn-danger:hover { background: #b02020 !important; }
        /* Toast */
        .pp-toast { display:flex; align-items:flex-start; gap:12px; background:#fff; border-radius:12px; padding:14px 16px; box-shadow:0 8px 30px rgba(0,0,0,.12); pointer-events:all; animation:ppSlideIn .25s cubic-bezier(.21,1.02,.73,1) forwards; border-left:4px solid #ccc; min-width:280px; }
        .pp-toast.pp-success { border-color: var(--pp-success); }
        .pp-toast.pp-error   { border-color: var(--pp-danger); }
        .pp-toast-icon { font-size:1.1rem; margin-top:2px; flex-shrink:0; }
        .pp-toast.pp-success .pp-toast-icon { color: var(--pp-success); }
        .pp-toast.pp-error   .pp-toast-icon { color: var(--pp-danger); }
        .pp-toast-body { flex:1; }
        .pp-toast-title { font-weight:700; font-size:.82rem; color: var(--pp-text-primary); margin-bottom:2px; }
        .pp-toast-msg   { font-size:.78rem; color: var(--pp-text-secondary); line-height:1.4; }
        .pp-toast-close { background:none; border:none; cursor:pointer; color: var(--pp-text-muted); font-size:.9rem; padding:0; flex-shrink:0; }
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
                            </div>
                            <div class="pp-card-body">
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
                                            
                                            // Options Actions
                                            $ppAllowed = (int)($user['set_partial_payment'] ?? 0);
                                            $ppClass   = $ppAllowed ? 'partial-pay-on' : 'partial-pay-off';
                                            $ppTitle   = $ppAllowed ? 'Partial Payment: Enabled' : 'Partial Payment: Disabled';
                                            echo '<td>
                                                    <div class="pp-actions">
                                                        <a href="' . $viewUrl . '" class="pp-btn-action view" data-bs-toggle="tooltip" data-bs-placement="top" title="View User">
                                                            <i class="bi bi-person-bounding-box"></i>
                                                        </a>
                                                        <button class="pp-btn-action ' . $ppClass . ' pp-partial-pay-btn"
                                                                data-uid="' . $user['id'] . '"
                                                                data-name="' . $fullName . '"
                                                                data-current="' . $ppAllowed . '"
                                                                data-bs-toggle="tooltip" data-bs-placement="top" title="' . $ppTitle . '">
                                                            <i class="bi bi-wallet2"></i>
                                                        </button>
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
    $(document).ready(function () {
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
                emptyTable: "No UnPaid team members found.",
                zeroRecords: "No matching records found."
            }
        });
    });
</script>

<!-- ══════════ PARTIAL PAYMENT MODAL ══════════ -->
<div class="modal fade ppm-modal" id="partialPayModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content">
            <div class="modal-body pt-4 px-4 pb-2">
                <div class="ppm-icon-circle"><i class="bi bi-credit-card-2-front-fill"></i></div>
                <div class="ppm-title">Set Partial Payment</div>
                <p class="ppm-sub">Manage partial payment access for:</p>
                <p id="ppm-name" class="ppm-name"></p>
                <input type="hidden" id="ppm-uid" value="">

                <div id="ppm-current-status" style="text-align:center;font-size:.82rem;margin:8px 0 0;"></div>

                <div class="ppm-toggle-row">
                    <div>
                        <div class="ppm-toggle-label">Allow Partial Payment</div>
                        <div class="ppm-toggle-sub">Toggle to enable or disable</div>
                    </div>
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" role="switch" id="ppm-toggle" style="width:2.5em;height:1.3em;cursor:pointer;">
                    </div>
                </div>

                <p class="text-muted" style="font-size:.75rem;padding:0 4px;">
                    <i class="bi bi-info-circle me-1"></i>
                    Enabling this will allow the user to make partial payments on their transactions.
                </p>
            </div>
            <div class="modal-footer border-0 d-flex gap-2 px-4 pb-4 pt-0">
                <button type="button" class="btn ppm-btn ppm-btn-ghost flex-fill" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="ppm-save-btn" class="btn ppm-btn ppm-btn-success flex-fill">Save Changes</button>
            </div>
        </div>
    </div>
</div>

<!-- Toast Container -->
<div id="ppToastWrap" style="position:fixed;top:20px;right:20px;z-index:9999;display:flex;flex-direction:column;gap:10px;pointer-events:none;"></div>

<script>
/* ── Toast helper ── */
function ppToast(type, title, message, duration) {
    duration = duration || 4500;
    const icons = { success:'bi-check-circle-fill', error:'bi-x-circle-fill' };
    const wrap = document.getElementById('ppToastWrap');

    // Build entirely with DOM — no innerHTML quoting issues
    const t    = document.createElement('div');
    t.className = 'pp-toast pp-' + type;

    const icon = document.createElement('i');
    icon.className = 'bi ' + (icons[type] || 'bi-info-circle-fill') + ' pp-toast-icon';
    t.appendChild(icon);

    const body  = document.createElement('div');
    body.className = 'pp-toast-body';
    const ttl = document.createElement('div');
    ttl.className = 'pp-toast-title';
    ttl.textContent = title;
    const msg = document.createElement('div');
    msg.className = 'pp-toast-msg';
    msg.textContent = message;
    body.appendChild(ttl);
    body.appendChild(msg);
    t.appendChild(body);

    const closeBtn = document.createElement('button');
    closeBtn.className = 'pp-toast-close';
    closeBtn.textContent = '✕';
    closeBtn.addEventListener('click', function() { t.remove(); });
    t.appendChild(closeBtn);

    wrap.appendChild(t);
    setTimeout(function() {
        t.style.animation = 'ppFadeOut .3s ease forwards';
        setTimeout(function() { t.remove(); }, 300);
    }, duration);
}

/* ── Partial Payment modal logic ── */
function updatePartialPayModalState(toggleOn) {
    if (toggleOn) {
        document.getElementById('ppm-save-btn').innerHTML = '<i class="bi bi-check-circle-fill me-1"></i> Enable Partial Payment';
        document.getElementById('ppm-save-btn').className = 'btn ppm-btn ppm-btn-success flex-fill';
    } else {
        document.getElementById('ppm-save-btn').innerHTML = '<i class="bi bi-x-circle-fill me-1"></i> Disable Partial Payment';
        document.getElementById('ppm-save-btn').className = 'btn ppm-btn ppm-btn-danger flex-fill';
    }
}

$(document).ready(function() {
    const csrfName = $('input[name][type="hidden"]').attr('name');
    const csrfHash = $('input[name][type="hidden"]').val();
    let csrfData   = {};
    if (csrfName && csrfHash) csrfData[csrfName] = csrfHash;

    /* Open modal on button click */
    $(document).on('click', '.pp-partial-pay-btn', function() {
        const btn     = $(this);
        const uid     = btn.data('uid');
        const name    = btn.data('name');
        const current = parseInt(btn.data('current'));

        $('#ppm-name').text(name);
        $('#ppm-uid').val(uid);
        $('#ppm-toggle').prop('checked', current === 1);

        const statusEl = document.getElementById('ppm-current-status');
        if (current === 1) {
            statusEl.innerHTML = '<i class="bi bi-check-circle-fill me-1" style="color:var(--pp-success);"></i>Currently: <strong style="color:var(--pp-success);">Enabled</strong>';
        } else {
            statusEl.innerHTML = '<i class="bi bi-x-circle-fill me-1" style="color:var(--pp-danger);"></i>Currently: <strong style="color:var(--pp-danger);">Disabled</strong>';
        }
        updatePartialPayModalState(current === 1);
        new bootstrap.Modal(document.getElementById('partialPayModal')).show();
    });

    /* Toggle change */
    $('#ppm-toggle').on('change', function() {
        updatePartialPayModalState($(this).is(':checked'));
    });

    /* Save */
    $('#ppm-save-btn').on('click', function() {
        const userId = $('#ppm-uid').val();
        const value  = $('#ppm-toggle').is(':checked') ? 1 : 0;
        const btn    = $(this);
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Saving…');

        $.ajax({
            url:      "<?= site_url('users/setPartialPayment') ?>",
            type:     'POST',
            dataType: 'json',
            data:     Object.assign({ user_id: userId, value: value }, csrfData),
            success: function(res) {
                if (res.status === 'success') {
                    ppToast('success', 'Saved!', res.message);
                    if (res.csrf) csrfData[csrfName] = res.csrf;
                    bootstrap.Modal.getInstance(document.getElementById('partialPayModal')).hide();
                    // Update the button state in the row without full reload
                    const rowBtn = $('.pp-partial-pay-btn[data-uid="' + userId + '"]');
                    rowBtn.data('current', value);
                    rowBtn.attr('data-current', value);
                    if (value === 1) {
                        rowBtn.removeClass('partial-pay-off').addClass('partial-pay-on');
                        rowBtn.attr('title', 'Partial Payment: Enabled');
                    } else {
                        rowBtn.removeClass('partial-pay-on').addClass('partial-pay-off');
                        rowBtn.attr('title', 'Partial Payment: Disabled');
                    }
                    // Re-init tooltip
                    rowBtn.tooltip('dispose').tooltip();
                } else {
                    ppToast('error', 'Error', res.message || 'Something went wrong.');
                }
            },
            error: function(xhr) {
                let msg = 'Request failed.';
                if (xhr.status === 404)      msg = 'Route not found (404). Check Routes.php.';
                else if (xhr.status === 403) msg = 'CSRF mismatch (403). Please refresh the page.';
                else if (xhr.status === 500) msg = 'Server error (500). Check CI4 logs.';
                else if (xhr.status === 0)   msg = 'Network error — server unreachable.';
                else                         msg = 'HTTP ' + xhr.status + ': ' + (xhr.statusText || 'Unknown');
                ppToast('error', 'Error', msg);
                console.error('[setPartialPayment] ' + xhr.status, xhr.responseText);
            },
            complete: function() {
                btn.prop('disabled', false);
                updatePartialPayModalState($('#ppm-toggle').is(':checked'));
            }
        });
    });
});
</script>

</body>
</html>