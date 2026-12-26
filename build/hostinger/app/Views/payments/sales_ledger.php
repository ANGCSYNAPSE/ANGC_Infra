<?= view('layouts/header'); ?>

    <!-- plugins -->
    <link href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css')?>" rel="stylesheet" type="text/css" />
    <!-- Plugins css -->
    <link href="<?= base_url('assets/libs/select2/css/select2.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/multiselect/css/multi-select.css') ?>" rel="stylesheet" type="text/css" />

    <!-- third party css -->
    <link href="<?= base_url('assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/datatables.net-select-bs4/css/select.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />

    <!-- Icons CSS -->
    <link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />

    <!-- App CSS -->
    <link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
    <!-- Bootstrap Icons CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap-icons.min.css') ?>">
    
    <!-- Premium Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Config js -->
    <script src="<?= base_url('assets/js/config.js?v=20261026');?>"></script>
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
        body, .content-page { font-family: 'Plus Jakarta Sans', sans-serif !important; background-color: var(--pp-bg) !important; }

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

        /* Table structural fixes */
        #sales-table { border-collapse: separate !important; border-spacing: 0 !important; font-size: .875rem; }
        #sales-table thead tr th { background: #f7f8fc !important; color: var(--pp-text-secondary) !important; font-size: .7rem !important; font-weight: 700 !important; text-transform: uppercase !important; letter-spacing: .07em !important; padding: 13px 16px !important; border: none !important; border-bottom: 2px solid var(--pp-border) !important; white-space: nowrap; }
        #sales-table tbody tr { transition: background .15s; }
        #sales-table tbody tr:hover td { background: #f7f9ff !important; }
        #sales-table tbody tr td { padding: 13px 16px !important; border: none !important; border-bottom: 1px solid var(--pp-border) !important; color: var(--pp-text-primary); vertical-align: middle; }
        #sales-table tbody tr:last-child td { border-bottom: none !important; }
        #sales-table tbody tr.reversed-row td { background: #fdf7f7 !important; }
        #sales-table tbody tr.reversed-row:hover td { background: #fbeded !important; }

        /* Edge padding to prevent cutoffs */
        #sales-table thead tr th:first-child, #sales-table tbody tr td:first-child { padding-left: 20px !important; }
        #sales-table thead tr th:last-child, #sales-table tbody tr td:last-child { padding-right: 24px !important; }

        /* FIX for Responsive DataTables "+" Button overlap */
        #sales-table.collapsed tbody tr td.dtr-control {
            padding-left: 46px !important;
            position: relative;
        }
        #sales-table.collapsed tbody tr td.dtr-control::before {
            left: 16px !important;
            top: 50% !important;
            transform: translateY(-50%) !important;
            margin-top: 0 !important;
        }

        /* Ledger-specific cells */
        .pp-sno { font-size: .78rem; font-weight: 700; color: var(--pp-text-muted); font-family: 'JetBrains Mono', monospace; }
        .pp-contact-cell { display: flex; flex-direction: column; gap: 2px; line-height: 1.35; }
        .pp-contact-cell .pp-contact-email { font-size: .8rem; color: var(--pp-text-primary); font-weight: 500; }
        .pp-contact-cell .pp-contact-mobile { font-size: .78rem; color: var(--pp-text-secondary); font-family: 'JetBrains Mono', monospace; letter-spacing: .02em; }
        .pp-user-meta { font-size: .7rem; color: var(--pp-text-muted); font-family: 'JetBrains Mono', monospace; letter-spacing: .04em; margin-top: 2px; }
        .pp-amount-pos { font-size: .85rem; color: var(--pp-success); font-weight: 700; font-family: 'JetBrains Mono', monospace; }
        .pp-amount-tds { font-size: .82rem; color: var(--pp-danger); font-weight: 600; font-family: 'JetBrains Mono', monospace; }
        .pp-amount-zero { font-size: .82rem; color: var(--pp-text-muted); font-family: 'JetBrains Mono', monospace; }

        /* View button matching theme */
        .pp-btn-action.view-user { background: var(--pp-info-bg); color: var(--pp-info); border-color: #baddf9; }
        .pp-btn-action.view-user:hover { background: var(--pp-info); color: #fff; }
        .pp-btn-action.reverse { background: var(--pp-danger-bg); color: var(--pp-danger); border-color: #f6c3cf; }
        .pp-btn-action.reverse:hover { background: var(--pp-danger); color: #fff; border-color: var(--pp-danger); }

        /* Summary stat cards */
        .pp-stats-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 22px; }
        .pp-stat-card { background: var(--pp-surface); border: 1px solid var(--pp-border); border-radius: var(--pp-radius); padding: 16px 18px; box-shadow: var(--pp-shadow-sm); display: flex; align-items: center; gap: 14px; }
        .pp-stat-icon { width: 44px; height: 44px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; flex-shrink: 0; }
        .pp-stat-icon.blue   { background: var(--pp-accent-light); color: var(--pp-accent); }
        .pp-stat-icon.green  { background: var(--pp-success-bg);   color: var(--pp-success); }
        .pp-stat-icon.red    { background: var(--pp-danger-bg);    color: var(--pp-danger); }
        .pp-stat-icon.orange { background: var(--pp-warning-bg);   color: var(--pp-warning); }
        .pp-stat-content { display: flex; flex-direction: column; line-height: 1.25; min-width: 0; }
        .pp-stat-label { font-size: .68rem; font-weight: 700; color: var(--pp-text-secondary); text-transform: uppercase; letter-spacing: .07em; margin-bottom: 2px; }
        .pp-stat-value { font-size: 1.1rem; font-weight: 700; color: var(--pp-text-primary); font-family: 'JetBrains Mono', monospace; letter-spacing: -.01em; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        /* Reverse confirmation modal */
        .pp-reverse-warning { background: var(--pp-danger-bg); border: 1px solid #f6c3cf; border-radius: 10px; padding: 14px 16px; display: flex; gap: 12px; align-items: flex-start; margin-bottom: 18px; }
        .pp-reverse-warning .pp-warn-icon { color: var(--pp-danger); font-size: 1.4rem; flex-shrink: 0; margin-top: 1px; }
        .pp-reverse-warning .pp-warn-text { font-size: .82rem; color: #7a1f1f; line-height: 1.5; }
        .pp-reverse-warning .pp-warn-text strong { color: var(--pp-danger); font-weight: 700; }

        .pp-sale-summary { background: #fafbfd; border: 1px solid var(--pp-border); border-radius: 10px; padding: 14px 16px; margin-bottom: 18px; }
        .pp-summary-row { display: flex; justify-content: space-between; align-items: center; padding: 6px 0; font-size: .82rem; }
        .pp-summary-row + .pp-summary-row { border-top: 1px dashed var(--pp-border); }
        .pp-summary-row .pp-summary-label { color: var(--pp-text-secondary); font-weight: 600; }
        .pp-summary-row .pp-summary-value { color: var(--pp-text-primary); font-weight: 700; font-family: 'JetBrains Mono', monospace; }

        .pp-confirm-input { width: 100%; }
        .pp-confirm-hint { font-size: .72rem; color: var(--pp-text-muted); margin-top: 6px; }

        .pp-user-cell { display: flex; align-items: center; gap: 10px; }
        .pp-avatar { width: 34px; height: 34px; border-radius: 50%; color: #fff; font-size: .72rem; font-weight: 700; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .pp-user-name { font-weight: 600; color: var(--pp-text-primary); font-size: .875rem; white-space: nowrap; }
        
        .pp-mobile-mono { font-size: .82rem; color: var(--pp-text-primary); font-family: 'JetBrains Mono', monospace; font-weight: 500; }
        .pp-doc-mono { font-size: .78rem; color: var(--pp-text-muted); font-family: 'JetBrains Mono', monospace; letter-spacing: .03em; white-space: nowrap; }

        .pp-status-badge { display: inline-flex; align-items: center; gap: 5px; font-size: .72rem; font-weight: 600; padding: 4px 10px; border-radius: 20px; white-space: nowrap; }
        .pp-status-badge.primary  { background: var(--pp-accent-light); color: var(--pp-accent); }
        .pp-status-badge.success  { background: var(--pp-success-bg); color: var(--pp-success); }
        .pp-status-badge.warning  { background: var(--pp-warning-bg); color: var(--pp-warning); }
        .pp-status-badge.danger   { background: var(--pp-danger-bg); color: var(--pp-danger); }
        
        .pp-actions { display: flex; align-items: center; gap: 3px; flex-wrap: nowrap; }
        
        .pp-btn-action { width: 26px; height: 26px; border-radius: var(--pp-radius-xs); border: 1px solid transparent; display: inline-flex; align-items: center; justify-content: center; font-size: .75rem; cursor: pointer; transition: all .15s; text-decoration: none; background: none; padding: 0; }
        .pp-btn-action:hover { transform: translateY(-1px); box-shadow: 0 4px 10px rgba(0,0,0,.12); color: #fff; }
        .pp-status-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; margin-left: 2px; display: inline-block; }
        .pp-status-dot.approved { background: var(--pp-success); box-shadow: 0 0 0 2px var(--pp-success-bg); }
        .pp-status-dot.rejected { background: var(--pp-danger);  box-shadow: 0 0 0 2px var(--pp-danger-bg);  }
        
        .pp-btn-action.edit { background: var(--pp-accent-light); color: var(--pp-accent); border-color: #c8d5fb; }
        .pp-btn-action.edit:hover { background: var(--pp-accent); color: #fff; }
        .pp-btn-action.disabled { background: #f0f2f7; color: #aab7c9; cursor: not-allowed; border-color: #e4e8f0; }
        .pp-btn-action.disabled:hover { transform: none; box-shadow: none; color: #aab7c9; }
        .pp-btn-action.tds-btn { background: var(--pp-info-bg); color: var(--pp-info); border-color: #baddf9; }
        .pp-btn-action.tds-btn:hover { background: var(--pp-info); color: #fff; }
        
        .pp-btn-action.view-rejection-btn:hover { background: var(--pp-danger) !important; color: #fff !important; border-color: var(--pp-danger) !important; }

        /* DataTables overrides */
        .dataTables_wrapper .dataTables_filter input { border: 1.5px solid var(--pp-border) !important; border-radius: var(--pp-radius-xs) !important; padding: 6px 12px 6px 34px !important; font-size: .825rem !important; font-family: 'Plus Jakarta Sans', sans-serif !important; outline: none !important; background: #f7f8fc url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%238fa0b8' stroke-width='2.5'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cpath d='m21 21-4.35-4.35'/%3E%3C/svg%3E") no-repeat 10px center !important; transition: border-color .2s, box-shadow .2s !important; }
        .dataTables_wrapper .dataTables_filter input:focus { border-color: var(--pp-accent) !important; box-shadow: 0 0 0 3px rgba(244,93,61,.12) !important; }
        .dataTables_wrapper .dataTables_filter label { font-size: .825rem; color: var(--pp-text-secondary); }
        .dataTables_wrapper .dataTables_length select { border: 1.5px solid var(--pp-border) !important; border-radius: var(--pp-radius-xs) !important; padding: 5px 28px 5px 10px !important; font-size: .825rem !important; font-family: 'Plus Jakarta Sans', sans-serif !important; }
        .dataTables_wrapper .dataTables_length label { font-size: .825rem; color: var(--pp-text-secondary); }
        .dataTables_wrapper .dataTables_info { font-size: .8rem; color: var(--pp-text-muted); }
        .dataTables_wrapper .dataTables_paginate .paginate_button { border-radius: var(--pp-radius-xs) !important; font-size: .8rem !important; font-family: 'Plus Jakarta Sans', sans-serif !important; color: var(--pp-text-secondary) !important; padding: 4px 10px !important; }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover { background: var(--pp-accent) !important; border-color: var(--pp-accent) !important; color: #fff !important; }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover:not(.current) { background: var(--pp-accent-light) !important; border-color: transparent !important; color: var(--pp-accent) !important; }
        div.dt-buttons { margin-bottom: 0; }
        .dt-buttons .dt-button { background: var(--pp-surface) !important; border: 1.5px solid var(--pp-border) !important; border-radius: var(--pp-radius-xs) !important; color: var(--pp-text-secondary) !important; font-size: .8rem !important; font-family: 'Plus Jakarta Sans', sans-serif !important; padding: 6px 14px !important; box-shadow: none !important; transition: all .15s !important; }
        .dt-buttons .dt-button:hover { background: var(--pp-accent-light) !important; border-color: var(--pp-accent) !important; color: var(--pp-accent) !important; }

        #sales-table_wrapper { border-radius: 0 0 var(--pp-radius) var(--pp-radius); }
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
        
        /* ── Modals Redesign ── */
        .pp-modal .modal-content { border: none !important; border-radius: 16px !important; overflow: hidden; box-shadow: var(--pp-shadow-lg) !important; font-family: 'Plus Jakarta Sans', sans-serif !important; }
        .pp-modal .modal-header { padding: 20px 24px 16px !important; border-bottom: 1px solid var(--pp-border) !important; background: #fafbfd; }
        .pp-modal .modal-title { font-size: 1.1rem !important; font-weight: 700 !important; color: var(--pp-text-primary) !important; display: flex; align-items: center; gap: 8px; }
        .pp-modal .modal-body { padding: 24px !important; background: #fff; }
        .pp-modal .modal-footer { padding: 14px 24px 20px !important; border-top: 1px solid var(--pp-border) !important; gap: 8px !important; background: #fafbfd; }

        /* Form Overrides */
        .pp-modal .form-label { font-size: .75rem !important; font-weight: 700 !important; color: var(--pp-text-secondary) !important; text-transform: uppercase !important; letter-spacing: .05em !important; margin-bottom: 6px !important; }
        .pp-modal .form-control { border: 1.5px solid var(--pp-border) !important; border-radius: var(--pp-radius-xs) !important; font-size: .875rem !important; font-family: 'Plus Jakarta Sans', sans-serif !important; color: var(--pp-text-primary) !important; padding: 10px 14px !important; transition: border-color .2s, box-shadow .2s !important; }
        .pp-modal .form-control:focus { border-color: var(--pp-accent) !important; box-shadow: 0 0 0 3px rgba(244,93,61,.12) !important; outline: none !important; }
        
        .pp-btn { border-radius: var(--pp-radius-xs) !important; font-family: 'Plus Jakarta Sans', sans-serif !important; font-weight: 600 !important; font-size: .85rem !important; padding: 9px 18px !important; transition: all .15s !important; display: inline-flex; align-items: center; gap: 6px; border: 1px solid transparent; cursor: pointer; text-decoration: none;}
        .pp-btn-success { background: var(--pp-success) !important; border-color: var(--pp-success) !important; color: #fff !important; }
        .pp-btn-success:hover { background: #08825b !important; transform: translateY(-1px); box-shadow: 0 4px 10px rgba(10, 158, 110, 0.2); }
        .pp-btn-primary { background: var(--pp-accent) !important; color: #fff !important; }
        .pp-btn-primary:hover { background: var(--pp-accent-hover) !important; transform: translateY(-1px); }
        .pp-btn-ghost { background: transparent !important; border-color: var(--pp-border) !important; color: var(--pp-text-secondary) !important; }
        .pp-btn-ghost:hover { background: var(--pp-bg) !important; color: var(--pp-text-primary) !important; }

        /* Custom Inner Table for Incomes Modal */
        #incomesTableContainer .table th { background: #f7f8fc !important; color: var(--pp-text-secondary) !important; font-size: .7rem !important; font-weight: 700 !important; text-transform: uppercase !important; letter-spacing: .07em !important; padding: 12px 14px !important; border-bottom: 2px solid var(--pp-border) !important; }
        #incomesTableContainer .table td { padding: 12px 14px !important; border-bottom: 1px solid var(--pp-border) !important; vertical-align: middle; }

        /* TDS Specific View Classes */
        #tds_view_submitted_data { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 18px; margin-bottom: 20px; }
        .tds-file-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px 16px; display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; transition: border-color 0.2s; }
        .tds-file-card:hover { border-color: var(--pp-accent); }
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
                <?= view('layouts/_alerts') ?>

                <!-- Page Header -->
                <div class="pp-page-header">
                    <div class="pp-title-group">
                        <h1>Approved Sales Ledger</h1>
                        <div class="pp-breadcrumb">
                            <a href="javascript:void(0);">ANGC Infra</a>
                            <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                            <a href="javascript:void(0);">Payments</a>
                            <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                            <span>Sales Ledger</span>
                        </div>
                    </div>
                </div>

                <?php
                    $uv = esc(session()->get('verified'));
                    $uarray = [4,8];
                    if (in_array($uv, $uarray)) {

                        // Pre-compute summary statistics
                        $totalSales       = count($sales);
                        $totalReceivedSum = 0.0;
                        $totalTdsSum      = 0.0;
                        $reversedCount    = 0;
                        foreach ($sales as $s) {
                            $totalReceivedSum += (float)($s['total_received'] ?? 0);
                            $totalTdsSum      += (float)($s['total_tds'] ?? 0);
                            if (($s['sale_status'] ?? '') === 'Reversed') { $reversedCount++; }
                        }
                ?>

                    <!-- Stats Summary Row -->
                    <div class="pp-stats-row">
                        <div class="pp-stat-card">
                            <div class="pp-stat-icon blue"><i class="bi bi-journal-text"></i></div>
                            <div class="pp-stat-content">
                                <span class="pp-stat-label">Total Sales</span>
                                <span class="pp-stat-value"><?= number_format($totalSales) ?></span>
                            </div>
                        </div>
                        <div class="pp-stat-card">
                            <div class="pp-stat-icon green"><i class="bi bi-cash-stack"></i></div>
                            <div class="pp-stat-content">
                                <span class="pp-stat-label">Total Received</span>
                                <span class="pp-stat-value">₹<?= number_format($totalReceivedSum, 2) ?></span>
                            </div>
                        </div>
                        <div class="pp-stat-card">
                            <div class="pp-stat-icon red"><i class="bi bi-receipt-cutoff"></i></div>
                            <div class="pp-stat-content">
                                <span class="pp-stat-label">Total TDS</span>
                                <span class="pp-stat-value">₹<?= number_format($totalTdsSum, 2) ?></span>
                            </div>
                        </div>
                        <div class="pp-stat-card">
                            <div class="pp-stat-icon orange"><i class="bi bi-arrow-counterclockwise"></i></div>
                            <div class="pp-stat-content">
                                <span class="pp-stat-label">Reversed Sales</span>
                                <span class="pp-stat-value"><?= number_format($reversedCount) ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Main Table Card -->
                    <?= view('partials/_project_scope', [
                            'projectScope'     => $projectScope     ?? null,
                            'projectScopeName' => $projectScopeName ?? 'All Projects',
                            'scopeProjects'    => $scopeProjects    ?? [],
                            'scopeIsMulti'     => $scopeIsMulti     ?? false,
                    ]) ?>

                    <div class="pp-card">
                        <div class="pp-card-header">
                            <div class="pp-card-title">
                                <div class="pp-card-title-icon"><i class="bi bi-journal-text"></i></div>
                                View All Approved Sales
                            </div>
                        </div>
                        <div class="pp-card-body">
                            <?= csrf_field() ?>
                            <table class="table dt-responsive nowrap w-100" id="sales-table">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Sale ID</th>
                                        <th>Project</th>
                                        <th>Customer</th>
                                        <th>Contact</th>
                                        <th>Units</th>
                                        <th>Total Received</th>
                                        <th>Total TDS</th>
                                        <th>TDS Status</th>
                                        <th>Sale Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 1; foreach ($sales as $sale):
                                        // Avatar
                                        $fullName = trim(($sale['first_name'] ?? '') . ' ' . ($sale['last_name'] ?? ''));
                                        if ($fullName === '') { $fullName = '— —'; }
                                        $parts    = explode(' ', $fullName);
                                        $initials = strtoupper(substr($parts[0] ?? '', 0, 1) . substr($parts[1] ?? '', 0, 1));
                                        if ($initials === '') { $initials = '?'; }
                                        $palette  = ['#f45d3d','#333333','#555555','#43a88f','#e2b84d'];
                                        $color    = $palette[ord($initials[0]) % count($palette)];

                                        // Status flags
                                        $saleStatus = $sale['sale_status'] ?? '';
                                        $isReversed = ($saleStatus === 'Reversed');

                                        // TDS status interpretation from GROUP_CONCAT list
                                        $tdsRaw   = (string)($sale['tds_statuses'] ?? '');
                                        $tdsList  = array_filter(array_map('trim', explode(',', $tdsRaw)));
                                        $tdsBadge = '<span class="pp-status-badge warning"><i class="bi bi-hourglass-split"></i> Pending</span>';
                                        if (in_array('Reverted', $tdsList, true)) {
                                            $tdsBadge = '<span class="pp-status-badge danger"><i class="bi bi-arrow-counterclockwise"></i> Reverted</span>';
                                        } elseif (in_array('Pending', $tdsList, true)) {
                                            $tdsBadge = '<span class="pp-status-badge warning"><i class="bi bi-hourglass-split"></i> Pending</span>';
                                        } elseif (in_array('Submitted', $tdsList, true)) {
                                            $tdsBadge = '<span class="pp-status-badge primary"><i class="bi bi-file-earmark-check-fill"></i> Submitted</span>';
                                        } elseif (in_array('Paid', $tdsList, true)) {
                                            $tdsBadge = '<span class="pp-status-badge success"><i class="bi bi-patch-check-fill"></i> Paid</span>';
                                        }

                                        // Sale status badge — reflect the real status, never
                                        // blanket-label everything "Approved".
                                        if ($isReversed) {
                                            $saleBadge = '<span class="pp-status-badge danger"><i class="bi bi-x-octagon-fill"></i> Reversed</span>';
                                        } elseif ($saleStatus === 'Part') {
                                            $saleBadge = '<span class="pp-status-badge warning"><i class="bi bi-hourglass-split"></i> Partial</span>';
                                        } elseif ($saleStatus === 'Approved') {
                                            $saleBadge = '<span class="pp-status-badge success"><i class="bi bi-check-circle-fill"></i> Approved</span>';
                                        } else {
                                            $saleBadge = '<span class="pp-status-badge primary">' . esc($saleStatus ?: '—') . '</span>';
                                        }

                                        // Amounts
                                        $rec  = (float)($sale['total_received'] ?? 0);
                                        $tds  = (float)($sale['total_tds'] ?? 0);
                                        $recHtml = $rec == 0
                                            ? '<span class="pp-amount-zero">₹0.00</span>'
                                            : '<span class="pp-amount-pos">₹' . number_format($rec, 2) . '</span>';
                                        $tdsHtml = $tds == 0
                                            ? '<span class="pp-amount-zero">₹0.00</span>'
                                            : '<span class="pp-amount-tds">₹' . number_format($tds, 2) . '</span>';
                                    ?>
                                    <tr class="<?= $isReversed ? 'reversed-row' : '' ?>">
                                        <td><span class="pp-sno"><?= str_pad($i++, 2, '0', STR_PAD_LEFT) ?></span></td>
                                        <td><span class="pp-doc-mono"><?= esc($sale['sale_id']) ?></span>
                                            <?php $agr = $agreements[$sale['sale_id'] . '|' . $sale['id_user']] ?? null; ?>
                                            <div style="font-size:.72rem;margin-top:3px;">
                                                <?php if ($agr): ?>
                                                    <a href="<?= site_url('secure/agreement/' . (int) $agr['id']) ?>" target="_blank" rel="noopener">Agreement <?= esc($agr['agreement_no']) ?></a>
                                                <?php elseif (! $isReversed): ?>
                                                    <span class="text-warning-emphasis">No agreement: 10% limit</span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td><span style="font-size:.82rem;color:var(--pp-text-secondary);"><?= esc($sale['project_name'] ?? '—') ?></span></td>
                                        <td>
                                            <div class="pp-user-cell">
                                                <div class="pp-avatar" style="background:linear-gradient(135deg,<?= $color ?>,<?= $color ?>cc);"><?= esc($initials) ?></div>
                                                <div style="display:flex;flex-direction:column;">
                                                    <span class="pp-user-name"><?= esc($fullName) ?></span>
                                                    <span class="pp-user-meta">REF: <?= esc($sale['ref_code'] ?? '—') ?></span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="pp-contact-cell">
                                                <span class="pp-contact-email"><?= esc($sale['email'] ?? '—') ?></span>
                                                <span class="pp-contact-mobile"><?= esc($sale['mobile'] ?? '—') ?></span>
                                            </div>
                                        </td>
                                        <td><span class="pp-mobile-mono"><?= esc($sale['sold_units'] ?? '0') ?></span></td>
                                        <td data-order="<?= esc($rec) ?>"><?= $recHtml ?></td>
                                        <td data-order="<?= esc($tds) ?>"><?= $tdsHtml ?></td>
                                        <td><?= $tdsBadge ?></td>
                                        <td><?= $saleBadge ?></td>
                                        <td>
                                            <div class="pp-actions">
                                                <a href="<?= site_url('profile/viewuser/' . ($sale['id_user'] ?? '')) ?>"
                                                   class="pp-btn-action view-user"
                                                   data-bs-toggle="tooltip" title="View Customer Profile">
                                                    <i class="bi bi-person-vcard-fill"></i>
                                                </a>
                                                <?php if ($isReversed): ?>
                                                    <button type="button" class="pp-btn-action disabled" disabled
                                                        data-bs-toggle="tooltip" title="Sale already reversed">
                                                        <i class="bi bi-slash-circle"></i>
                                                    </button>
                                                <?php else: ?>
                                                    <button type="button" class="pp-btn-action agreement-btn"
                                                        data-sale-id="<?= esc($sale['sale_id']) ?>"
                                                        data-user-id="<?= (int) $sale['id_user'] ?>"
                                                        data-number="<?= esc($agr['agreement_no'] ?? '') ?>"
                                                        data-date="<?= esc($agr['registered_on'] ?? '') ?>"
                                                        data-bs-toggle="tooltip" title="Agreement for sale" aria-label="Agreement for sale">
                                                        <i class="bi bi-file-earmark-check"></i>
                                                    </button>
                                                    <button type="button" class="pp-btn-action reverse reverse-sale-btn"
                                                        data-sale-id="<?= esc($sale['sale_id']) ?>"
                                                        data-customer="<?= esc($fullName) ?>"
                                                        data-units="<?= esc($sale['sold_units'] ?? '0') ?>"
                                                        data-received="<?= esc(number_format($rec, 2)) ?>"
                                                        data-tds="<?= esc(number_format($tds, 2)) ?>"
                                                        data-bs-toggle="tooltip" title="Reverse Sale">
                                                        <i class="bi bi-arrow-counterclockwise"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- ── Agreement for sale (RERA section 13) ── -->
                    <div class="modal fade pp-modal" id="agreementModal" tabindex="-1" aria-labelledby="agreementModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <form class="modal-content" method="post" action="<?= site_url('payments/agreement') ?>" enctype="multipart/form-data">
                                <input type="hidden" name="sale_id" id="agr_sale_id">
                                <input type="hidden" name="id_user" id="agr_user_id">
                                <?= csrf_field() ?>
                                <div class="modal-header">
                                    <h5 class="modal-title" id="agreementModalLabel">Agreement for sale: <span id="agr_sale_label"></span></h5>
                                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <p class="text-muted small">Record this only after the agreement is signed <strong>and registered</strong>. It lets the buyer pay more than 10% of the price.</p>
                                    <label class="form-label" for="agr_no">Registration number</label>
                                    <input class="form-control mb-3" name="agreement_no" id="agr_no" maxlength="100" required>
                                    <label class="form-label" for="agr_date">Registered on</label>
                                    <input class="form-control mb-3" type="date" name="registered_on" id="agr_date" max="<?= date('Y-m-d') ?>" required>
                                    <label class="form-label" for="agr_file">Copy of the agreement (PDF, JPG or PNG)</label>
                                    <input class="form-control" type="file" name="agreement_file" id="agr_file" accept=".pdf,.jpg,.jpeg,.png">
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="pp-btn pp-btn-ghost" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-dark">Save agreement</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- ── Reverse Sale Confirmation Modal ── -->
                    <div class="modal fade pp-modal" id="reverseSaleModal" tabindex="-1" aria-labelledby="reverseSaleModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header" style="background: linear-gradient(135deg, #b23a57 0%, #b23a57 100%);">
                                    <div>
                                        <div style="font-size:0.7rem;text-transform:uppercase;letter-spacing:0.1em;margin-bottom:2px; color:rgba(255,255,255,0.7);">Destructive Action</div>
                                        <h5 class="modal-title mb-0" id="reverseSaleModalLabel" style="color:#fff;">
                                            <i class="bi bi-exclamation-triangle-fill me-2 opacity-75"></i>Reverse Sale Confirmation
                                        </h5>
                                    </div>
                                    <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="pp-reverse-warning">
                                        <i class="bi bi-exclamation-octagon-fill pp-warn-icon"></i>
                                        <div class="pp-warn-text">
                                            <strong>This action cannot be undone.</strong> Reversing this sale will offset approved payments &amp; TDS, mark commissions as <em>Returned</em>, restore units to project reserve, flag every payment entry as <em>Reversed</em>, and block the customer account.
                                        </div>
                                    </div>

                                    <div class="pp-sale-summary">
                                        <div class="pp-summary-row">
                                            <span class="pp-summary-label">Sale ID</span>
                                            <span class="pp-summary-value" id="rev_sale_id">—</span>
                                        </div>
                                        <div class="pp-summary-row">
                                            <span class="pp-summary-label">Customer</span>
                                            <span class="pp-summary-value" id="rev_customer" style="font-family:'Plus Jakarta Sans',sans-serif;">—</span>
                                        </div>
                                        <div class="pp-summary-row">
                                            <span class="pp-summary-label">Units Sold</span>
                                            <span class="pp-summary-value" id="rev_units">—</span>
                                        </div>
                                        <div class="pp-summary-row">
                                            <span class="pp-summary-label">Total Received</span>
                                            <span class="pp-summary-value" id="rev_received" style="color:var(--pp-success);">—</span>
                                        </div>
                                        <div class="pp-summary-row">
                                            <span class="pp-summary-label">Total TDS</span>
                                            <span class="pp-summary-value" id="rev_tds" style="color:var(--pp-danger);">—</span>
                                        </div>
                                    </div>

                                    <div class="mb-2">
                                        <label class="form-label" for="rev_confirm_input">Type the Sale ID to confirm</label>
                                        <input type="text" class="form-control pp-confirm-input" id="rev_confirm_input" autocomplete="off" placeholder="Enter Sale ID exactly as shown above">
                                        <div class="pp-confirm-hint" id="rev_confirm_hint" aria-live="polite">Enter the exact Sale ID shown above to enable Confirm Reversal.</div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="pp-btn pp-btn-ghost" data-bs-dismiss="modal">
                                        <i class="bi bi-x-lg"></i> Cancel
                                    </button>
                                    <button type="button" class="pp-btn pp-btn-primary" id="rev_confirm_btn" disabled style="background:var(--pp-danger) !important; border-color:var(--pp-danger) !important;">
                                        <i class="bi bi-arrow-counterclockwise"></i> <span id="rev_confirm_label">Confirm Reversal</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php } ?>

                </div> <!-- container -->

            </div> <!-- content -->

            <!-- Footer -->
            <?= view('layouts/adminfooter.php') ?>

        </div>

    </div>
    <!-- END wrapper -->

    <?= view('layouts/offcanvas'); ?>

    <!-- Vendor js -->
    <script src="<?=site_url("assets/js/vendor.min.js")?>"></script>

    <!-- third party js -->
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
    
    <script src="<?=site_url('assets/libs/select2/js/select2.min.js') ?>"></script>
    <script src="<?=site_url('assets/libs/multiselect/js/jquery.multi-select.js') ?>"></script>

    <!-- App js -->
    <script src="<?=site_url("assets/js/app.js?v=20261026")?>"></script>
    
    <script>
        $(document).ready(function() {
            // ── Initialise DataTable matching the reference layout ──
            var table = $('#sales-table').DataTable({
                autoWidth: false,
                lengthMenu: [ [25, 50, 100, -1], [25, 50, 100, "All"] ],
                pageLength: 25,
                processing: true,
                responsive: true,
                order: [],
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
                    { extend: 'excel', text: '<i class="bi bi-file-earmark-spreadsheet me-1"></i> Excel', className: 'dt-button', exportOptions: { columns: ':not(:last-child)' } },
                    { extend: 'print', text: '<i class="bi bi-printer me-1"></i> Print',                  className: 'dt-button', exportOptions: { columns: ':not(:last-child)' } }
                ],
                columnDefs: [
                    // Actions moved 9 -> 10 when the Project column was inserted.
                    { orderable: false, targets: [0, 10] }, // S.No and Actions
                    { searchable: false, targets: [0, 10] }
                ],
                language: {
                    emptyTable:        "No approved sales found.",
                    zeroRecords:       "No matching sales found.",
                    search:            "",
                    searchPlaceholder: "Search by Sale ID, customer, email, mobile…",
                    lengthMenu:        "Show _MENU_",
                    info:              "Showing _START_ to _END_ of _TOTAL_ sales",
                    infoEmpty:         "Showing 0 sales",
                    infoFiltered:      "(filtered from _MAX_ total)"
                }
            });

            // ── Re-initialise tooltips on every redraw (DataTables rebuilds DOM on paging) ──
            function initTooltips(scope) {
                var root = scope || document.body;
                root.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
                    var existing = bootstrap.Tooltip.getInstance(el);
                    if (existing) { existing.dispose(); }
                    new bootstrap.Tooltip(el);
                });
            }
            initTooltips();
            table.on('draw', function () { initTooltips(); });

            // ── Agreement for sale ──
            $(document).on('click', '.agreement-btn', function () {
                var d = this.dataset;
                document.getElementById('agr_sale_id').value = d.saleId;
                document.getElementById('agr_user_id').value = d.userId;
                document.getElementById('agr_sale_label').textContent = d.saleId;
                document.getElementById('agr_no').value = d.number;
                document.getElementById('agr_date').value = d.date;
                document.getElementById('agr_file').required = !d.number;   // a copy is needed the first time
                bootstrap.Modal.getOrCreateInstance(document.getElementById('agreementModal')).show();
            });

            // ── Reverse Sale Modal wiring ──
            var reverseModalEl  = document.getElementById('reverseSaleModal');
            var reverseModal    = new bootstrap.Modal(reverseModalEl);
            var confirmInput    = document.getElementById('rev_confirm_input');
            var confirmBtn      = document.getElementById('rev_confirm_btn');
            var confirmLabel    = document.getElementById('rev_confirm_label');
            var currentSaleId   = null;
            var submitting      = false;
            var confirmHint     = document.getElementById('rev_confirm_hint');
            function updateConfirmation() {
                var matches = !!currentSaleId && confirmInput.value.trim() === currentSaleId;
                confirmBtn.disabled = submitting || !matches;
                confirmBtn.style.opacity = confirmBtn.disabled ? '0.5' : '1';
                confirmBtn.style.cursor = confirmBtn.disabled ? 'not-allowed' : 'pointer';
                confirmHint.textContent = matches ? 'Sale ID confirmed.' : 'Type ' + (currentSaleId || 'the Sale ID') + ' exactly to enable Confirm Reversal.';
                confirmInput.setAttribute('aria-invalid', confirmInput.value !== '' && !matches ? 'true' : 'false');
            }

            $(document).on('click', '.reverse-sale-btn', function () {
                var btn = this;
                currentSaleId = btn.dataset.saleId;

                document.getElementById('rev_sale_id').textContent  = btn.dataset.saleId || '—';
                document.getElementById('rev_customer').textContent = btn.dataset.customer || '—';
                document.getElementById('rev_units').textContent    = btn.dataset.units || '0';
                document.getElementById('rev_received').textContent = '₹' + (btn.dataset.received || '0.00');
                document.getElementById('rev_tds').textContent      = '₹' + (btn.dataset.tds || '0.00');

                // Reset confirmation state
                confirmInput.value      = '';
                confirmBtn.disabled     = true;
                confirmLabel.textContent = 'Confirm Reversal';
                confirmInput.placeholder = currentSaleId;
                updateConfirmation();

                // Hide any lingering bootstrap tooltip on the trigger
                var tip = bootstrap.Tooltip.getInstance(btn);
                if (tip) { tip.hide(); }

                reverseModal.show();
                setTimeout(function () { confirmInput.focus(); }, 250);
            });

            // Enable confirm button only when typed Sale ID matches exactly
            confirmInput.addEventListener('input', function () {
                updateConfirmation();
            });

            // Allow Enter to submit when enabled
            confirmInput.addEventListener('keypress', function (e) {
                if (e.key === 'Enter' && !confirmBtn.disabled) {
                    e.preventDefault();
                    confirmBtn.click();
                }
            });

            // AJAX reversal submission
            confirmBtn.addEventListener('click', function () {
                if (!currentSaleId || submitting || confirmInput.value.trim() !== currentSaleId) { return; }

                // Grab the CSRF token rendered by csrf_field() inside the card body
                var csrfFields = document.querySelectorAll('.pp-card-body input[type="hidden"]');
                var csrfName  = null, csrfValue = null;
                csrfFields.forEach(function (f) {
                    if (f.name && f.value) { csrfName = f.name; csrfValue = f.value; }
                });

                var payload = { confirm_sale_id: confirmInput.value.trim() };
                if (csrfName) { payload[csrfName] = csrfValue; }

                confirmBtn.disabled       = true;
                submitting = true;
                confirmInput.disabled = true;
                confirmLabel.textContent  = 'Reversing…';

                $.ajax({
                    url: '<?= site_url('payments/reverseSale/') ?>' + encodeURIComponent(currentSaleId),
                    type: 'POST',
                    data: payload,
                    dataType: 'json'
                })
                .done(function (res) {
                    if (res && res.csrfName && res.csrfHash) {
                        csrfFields.forEach(function (f) { if (f.name === res.csrfName) { f.value = res.csrfHash; } });
                    }
                    if (res && res.success) {
                        submitting = false;
                        reverseModal.hide();
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Sale Reversed',
                                text: res.message || 'Sale reversed successfully.',
                                confirmButtonColor: '#f45d3d'
                            }).then(function () { window.location.reload(); });
                        } else {
                            alert(res.message || 'Sale reversed successfully.');
                            window.location.reload();
                        }
                    } else {
                        showError((res && res.message) || 'Reversal failed.');
                    }
                })
                .fail(function (xhr) {
                    var msg = 'Server error while processing reversal.';
                    try {
                        var j = xhr.responseJSON || JSON.parse(xhr.responseText || '{}');
                        if (j && j.message) { msg = j.message; }
                    } catch (e) {}
                    showError(msg);
                })
                .always(function () {
                    submitting = false;
                    confirmInput.disabled = false;
                    confirmLabel.textContent = 'Confirm Reversal';
                    // Re-evaluate button state from current input
                    updateConfirmation();
                });
            });

            function showError(msg) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({ icon: 'error', title: 'Reversal Failed', text: msg, confirmButtonColor: '#dd5c7a' });
                } else {
                    alert(msg);
                }
            }

            // Reset on hide
            reverseModalEl.addEventListener('hide.bs.modal', function (event) {
                if (submitting) { event.preventDefault(); }
            });
            reverseModalEl.addEventListener('hidden.bs.modal', function () {
                currentSaleId            = null;
                confirmInput.value       = '';
                confirmBtn.disabled      = true;
                confirmLabel.textContent = 'Confirm Reversal';
            });
        });
    </script>
</body>
</html>
