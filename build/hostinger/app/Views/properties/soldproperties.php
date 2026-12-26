<?= view('layouts/header'); ?>

    <!-- plugins -->
    <link href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css')?>" rel="stylesheet" type="text/css" />
    <!-- Icons CSS -->
    <link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />

    <!-- App CSS -->
    <link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />

    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap-icons.min.css') ?>">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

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
        .pp-stat-icon.green  { background: var(--pp-success-bg); color: var(--pp-success); }
        .pp-stat-icon.blue   { background: var(--pp-accent-light); color: var(--pp-accent); }
        .pp-stat-icon.amber  { background: var(--pp-warning-bg); color: var(--pp-warning); }
        .pp-stat-icon.info   { background: var(--pp-info-bg); color: var(--pp-info); }
        .pp-stat-value { font-size: 1.5rem; font-weight: 700; color: var(--pp-text-primary); line-height: 1.1; font-variant-numeric: tabular-nums; }
        .pp-stat-label { font-size: .72rem; font-weight: 500; color: var(--pp-text-muted); text-transform: uppercase; letter-spacing: .05em; margin-top: 2px; }

        /* ── Main Card ── */
        .pp-card { background: var(--pp-surface); border-radius: var(--pp-radius); border: 1px solid var(--pp-border); box-shadow: var(--pp-shadow); overflow: hidden; }
        .pp-card-header { display: flex; align-items: center; justify-content: space-between; padding: 20px 24px 16px; border-bottom: 1px solid var(--pp-border); gap: 12px; flex-wrap: wrap; }
        .pp-card-title { font-size: 1rem; font-weight: 700; color: var(--pp-text-primary); display: flex; align-items: center; gap: 9px; letter-spacing: -.01em; }
        .pp-card-title .pp-card-title-icon { width: 34px; height: 34px; border-radius: var(--pp-radius-sm); background: var(--pp-accent-light); color: var(--pp-accent); display: flex; align-items: center; justify-content: center; font-size: 1rem; }
        .pp-card-body { padding: 0; }

        /* ── Table Styling ── */
        #purchaseHistoryTable { width: 100% !important; border-collapse: separate !important; border-spacing: 0 !important; font-size: .875rem; }
        #purchaseHistoryTable thead tr th { background: #f7f8fc !important; color: var(--pp-text-secondary) !important; font-size: .7rem !important; font-weight: 600 !important; text-transform: uppercase !important; letter-spacing: .07em !important; padding: 13px 16px !important; border: none !important; border-bottom: 2px solid var(--pp-border) !important; white-space: nowrap; }
        #purchaseHistoryTable tbody tr { transition: background .15s; }
        #purchaseHistoryTable tbody tr:hover td { background: #f7f9ff !important; }
        #purchaseHistoryTable tbody tr td { padding: 13px 16px !important; border: none !important; border-bottom: 1px solid var(--pp-border) !important; color: var(--pp-text-primary); vertical-align: middle; }
        #purchaseHistoryTable tbody tr:last-child td { border-bottom: none !important; }

        /* Cell styles */
        .pp-sale-id     { display: inline-flex; align-items: center; background: var(--pp-accent-light); color: var(--pp-accent); font-size: .72rem; font-weight: 600; padding: 3px 9px; border-radius: 20px; font-family: 'DM Mono', monospace; letter-spacing: .02em; }
        .pp-units-badge { display: inline-flex; align-items: center; gap: 5px; background: var(--pp-info-bg); color: var(--pp-info); font-size: .72rem; font-weight: 600; padding: 3px 9px; border-radius: 20px; }
        .pp-project     { font-weight: 600; color: var(--pp-text-primary); font-size: .85rem; }
        .pp-date-mono   { font-size: .78rem; color: var(--pp-text-secondary); font-family: 'DM Mono', monospace; letter-spacing: .03em; white-space: nowrap; }
        .pp-amount      { font-weight: 700; color: var(--pp-success); font-size: .9rem; font-variant-numeric: tabular-nums; }

        /* Status badges */
        .pp-status-badge { display: inline-flex; align-items: center; gap: 5px; font-size: .72rem; font-weight: 600; padding: 4px 10px; border-radius: 20px; white-space: nowrap; }
        .pp-status-badge.verified { background: var(--pp-success-bg); color: var(--pp-success); }
        .pp-status-badge.pending  { background: var(--pp-warning-bg); color: var(--pp-warning); }
        .pp-status-badge.rejected { background: var(--pp-danger-bg); color: var(--pp-danger); }

        /* Action buttons */
        .pp-btn-action { width: 34px; height: 34px; border-radius: var(--pp-radius-xs); border: 1px solid transparent; display: inline-flex; align-items: center; justify-content: center; font-size: .9rem; cursor: pointer; transition: all .15s; text-decoration: none; }
        .pp-btn-action:not(:disabled):hover { transform: translateY(-1px); box-shadow: 0 4px 10px rgba(0,0,0,.12); }
        .pp-btn-action.view     { background: var(--pp-warning-bg); color: var(--pp-warning); border-color: #f0dba3; }
        .pp-btn-action.view:hover { background: #e2b84d; color: #fff; }

        /* Initiate Refund action */
        .pp-btn-refund {
            display: inline-flex; align-items: center; gap: 6px; white-space: nowrap;
            font-size: .76rem; font-weight: 600; padding: 6px 12px; border-radius: var(--pp-radius-xs);
            border: 1.5px solid #f3b7b7; background: var(--pp-danger-bg); color: var(--pp-danger);
            cursor: pointer; transition: all .15s;
        }
        .pp-btn-refund:hover { background: var(--pp-danger); color: #fff; border-color: var(--pp-danger); }
        .pp-btn-refund:disabled { opacity: .55; cursor: not-allowed; }

        /* Show Commission Distribution action */
        .pp-btn-commission {
            display: inline-flex; align-items: center; gap: 6px; white-space: nowrap;
            font-size: .76rem; font-weight: 600; padding: 6px 12px; border-radius: var(--pp-radius-xs);
            border: 1.5px solid #fbd5cb; background: var(--pp-accent-light); color: var(--pp-accent);
            cursor: pointer; transition: all .15s;
        }
        .pp-btn-commission:hover { background: var(--pp-accent); color: #fff; border-color: var(--pp-accent); }

        /* Commission distribution modal tables */
        .pp-comm-summary { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-bottom: 18px; }
        @media (max-width: 600px){ .pp-comm-summary { grid-template-columns: 1fr; } }
        /* The popup uses nearly the whole width on tablets (Bootstrap would make it only 500-800px wide) */
        #commissionModal .modal-dialog { max-width: min(1140px, 96vw); margin-left: auto; margin-right: auto; }
        .pp-comm-scroll { margin-bottom: 18px; border-radius: var(--pp-radius-sm); }
        .pp-comm-scroll .pp-comm-table { margin-bottom: 0; }
        @media (min-width: 992px) { .pp-comm-table :is(th, td) { white-space: nowrap; } }
        @media (min-width: 768px) and (max-width: 991.98px) { .pp-comm-table :is(thead th, tbody td, tfoot td) { padding: 8px; font-size: .76rem; } #commissionModal .pp-comm-table td:not(.pp-comm-money), #commissionModal .pp-comm-table td:not(.pp-comm-money) * { white-space: normal; } #commissionModal .pp-comm-money { white-space: nowrap; } }
        .pp-comm-stat { background: var(--pp-surface); border: 1px solid var(--pp-border); border-radius: var(--pp-radius-sm); padding: 12px 16px; box-shadow: var(--pp-shadow-sm); }
        .pp-comm-stat .lbl { font-size: .68rem; font-weight: 600; text-transform: uppercase; letter-spacing: .05em; color: var(--pp-text-muted); margin-bottom: 4px; }
        .pp-comm-stat .val { font-size: 1.15rem; font-weight: 700; color: var(--pp-text-primary); font-variant-numeric: tabular-nums; }
        .pp-comm-stat .val.green { color: var(--pp-success); }
        .pp-comm-stat .val.blue  { color: var(--pp-accent); }
        .pp-comm-table { width: 100%; border-collapse: separate; border-spacing: 0; background: var(--pp-surface); border: 1px solid var(--pp-border); border-radius: var(--pp-radius-sm); overflow: hidden; font-size: .82rem; margin-bottom: 18px; }
        .pp-comm-table thead th { background: #eef1fb; color: var(--pp-text-secondary); font-size: .66rem; font-weight: 600; text-transform: uppercase; letter-spacing: .06em; padding: 9px 14px; text-align: left; border-bottom: 1px solid var(--pp-border); white-space: nowrap; }
        .pp-comm-table tbody td { padding: 10px 14px; border-bottom: 1px solid var(--pp-border); vertical-align: middle; color: var(--pp-text-primary); }
        .pp-comm-table tbody tr:last-child td { border-bottom: none; }
        .pp-comm-table tfoot td { padding: 11px 14px; border-top: 2px solid var(--pp-border); font-weight: 700; background: #f7f9ff; }
        .pp-comm-section-title { font-size: .8rem; font-weight: 700; color: var(--pp-text-secondary); text-transform: uppercase; letter-spacing: .06em; margin: 4px 0 12px; display: flex; align-items: center; gap: 8px; }
        .pp-type-badge { display: inline-block; font-size: .66rem; font-weight: 700; padding: 3px 8px; border-radius: 20px; text-transform: capitalize; }
        .pp-type-badge.direct   { background: var(--pp-accent-light); color: var(--pp-accent); }
        .pp-type-badge.passup   { background: #fdeee9; color: #d94a2b; }
        .pp-type-badge.lifetime { background: var(--pp-info-bg); color: var(--pp-info); }
        .pp-type-badge.reward   { background: var(--pp-warning-bg); color: var(--pp-warning); }
        .pp-pay-tag { font-family: 'DM Mono', monospace; font-size: .72rem; font-weight: 600; color: var(--pp-accent); }
        .pp-comm-money { font-family: 'DM Mono', monospace; font-variant-numeric: tabular-nums; }

        /* ── DataTables overrides ── */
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

        /* ── DataTables toolbar ── */
        #purchaseHistoryTable_wrapper { border-radius: 0 0 var(--pp-radius) var(--pp-radius); }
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
        #purchaseHistoryTable_wrapper > .row { display: none !important; }
        #pp-dt-toolbar, #pp-dt-footer { display: flex !important; }

        /* ── Modal (kept compatible with showPayment() IDs) ── */
        .pp-modal .modal-content { border: none !important; border-radius: 16px !important; overflow: hidden !important; box-shadow: var(--pp-shadow-lg) !important; font-family: 'DM Sans', sans-serif !important; }
        .pp-modal .modal-header { background: var(--pp-accent); border: none; padding: 18px 24px; }
        .pp-modal .modal-header .modal-title { color: #fff; font-weight: 700; font-size: 1.05rem; display: flex; align-items: center; gap: 9px; }
        .pp-modal .modal-header .btn-close { filter: brightness(0) invert(1); opacity: .85; }
        .pp-modal .modal-body { background: var(--pp-bg); padding: 24px; }

        /* Amount hero */
        .pp-pay-hero { display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; background: var(--pp-surface); border: 1px solid var(--pp-border); border-radius: var(--pp-radius); box-shadow: var(--pp-shadow-sm); padding: 20px 24px; }
        .pp-pay-hero-label { font-size: .72rem; font-weight: 600; text-transform: uppercase; letter-spacing: .06em; color: var(--pp-text-muted); margin-bottom: 6px; }
        .pp-pay-hero-plan { font-size: 1.15rem; font-weight: 700; color: var(--pp-text-primary); }
        .pp-pay-hero-amount { display: flex; align-items: baseline; gap: 4px; color: var(--pp-success); }
        .pp-pay-hero-amount .pp-rupee { font-size: 1.4rem; font-weight: 600; }
        .pp-pay-hero-amount .pp-amt-val { font-size: 2rem; font-weight: 700; font-variant-numeric: tabular-nums; line-height: 1; }

        /* Detail grid */
        .pp-detail-section-title { font-size: .8rem; font-weight: 700; color: var(--pp-text-secondary); text-transform: uppercase; letter-spacing: .06em; margin: 22px 0 12px; display: flex; align-items: center; gap: 8px; }
        .pp-detail-grid { display: grid; grid-template-columns: 1.1fr .9fr; gap: 16px; }
        @media (max-width: 767px) { .pp-detail-grid { grid-template-columns: 1fr; } }
        .pp-detail-card { background: var(--pp-surface); border: 1px solid var(--pp-border); border-radius: var(--pp-radius); box-shadow: var(--pp-shadow-sm); overflow: hidden; }
        .pp-detail-row { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; padding: 12px 16px; border-bottom: 1px solid var(--pp-border); }
        .pp-detail-row:last-child { border-bottom: none; }
        .pp-detail-key { font-size: .78rem; font-weight: 500; color: var(--pp-text-muted); display: inline-flex; align-items: center; gap: 7px; white-space: nowrap; }
        .pp-detail-key i { color: var(--pp-text-muted); }
        .pp-detail-val { font-size: .85rem; font-weight: 600; color: var(--pp-text-primary); text-align: right; word-break: break-word; }
        .pp-detail-val.mono { font-family: 'DM Mono', monospace; font-weight: 500; }
        .pp-receipt-head { font-size: .78rem; font-weight: 600; color: var(--pp-text-secondary); padding: 12px 16px; border-bottom: 1px solid var(--pp-border); display: flex; align-items: center; gap: 7px; }
        .pp-receipt-body { padding: 12px; }
        .pp-receipt-body img { width: 100%; height: auto; border-radius: var(--pp-radius-sm); border: 1px solid var(--pp-border); display: block; }

        /* ── Parent/Child (consolidated by sale) ── */
        .pp-units-badge.pp-count { background: var(--pp-accent-light); color: var(--pp-accent); font-family: 'DM Mono', monospace; }
        .pp-status-badge.partial { background: var(--pp-info-bg); color: var(--pp-info); }
        .pp-status-badge.refunded { background: #ede9fe; color: #222222; }
        .pp-paid       { font-weight: 600; color: var(--pp-text-primary); font-variant-numeric: tabular-nums; }
        .pp-user-name  { font-weight: 600; color: var(--pp-text-primary); font-size: .82rem; }
        .pp-user-ref   { font-size: .7rem; color: var(--pp-text-muted); font-family: 'DM Mono', monospace; }
        .pp-mode-badge { display: inline-flex; align-items: center; font-size: .72rem; font-weight: 600; padding: 3px 9px; border-radius: 6px; background: #f1f5f9; color: var(--pp-text-secondary); }

        /* Expand/collapse control */
        #purchaseHistoryTable td.dt-control { cursor: pointer; text-align: center; width: 34px; }
        #purchaseHistoryTable td.dt-control::before {
            content: ''; display: inline-block;
            border-left: 6px solid var(--pp-accent);
            border-top: 5px solid transparent; border-bottom: 5px solid transparent;
            transition: transform .2s; vertical-align: middle;
        }
        #purchaseHistoryTable tr.shown td.dt-control::before { transform: rotate(90deg); }
        #purchaseHistoryTable tr.shown td { background: #f3f6ff !important; }

        /* Child detail block */
        .pp-child-wrap  { padding: 8px 12px 16px 44px; background: #f7f9ff; }
        .pp-child-meta  { font-size: .76rem; color: var(--pp-text-muted); margin-bottom: 8px; display: flex; align-items: center; gap: 6px; }
        .pp-child-meta i { color: var(--pp-accent); }
        .pp-child-table { width: 100%; border-collapse: separate; border-spacing: 0; background: var(--pp-surface); border: 1px solid var(--pp-border); border-radius: var(--pp-radius-sm); overflow: hidden; font-size: .82rem; }
        .pp-child-table thead th { background: #eef1fb; color: var(--pp-text-secondary); font-size: .66rem; font-weight: 600; text-transform: uppercase; letter-spacing: .06em; padding: 9px 14px; text-align: left; border-bottom: 1px solid var(--pp-border); white-space: nowrap; }
        .pp-child-table tbody td { padding: 10px 14px; border-bottom: 1px solid var(--pp-border); vertical-align: middle; color: var(--pp-text-primary); }
        .pp-child-table tbody tr:last-child td { border-bottom: none; }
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

                    <!-- Page Header -->
                    <div class="pp-page-header">
                        <div class="pp-title-group">
                            <h1>Sold Properties</h1>
                            <div class="pp-breadcrumb">
                                <a href="javascript:void(0);">ANGC Infra</a>
                                <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                                <a href="javascript:void(0);">Properties</a>
                                <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                                <span>Sold Properties</span>
                            </div>
                        </div>
                        <a href="<?= site_url('properties/refunds') ?>" class="pp-btn-commission" style="text-decoration:none;">
                            <i class="bi bi-receipt"></i> Refunds Dashboard
                        </a>
                    </div>

                    <?php
                        $uv = esc(session()->get('verified'));
                        $uarray = [4];
                    if (in_array($uv, $uarray)) {

                        // ─────────────────────────────────────────────────────
                        // CONSOLIDATE BY SALE ID
                        // One PARENT row per sale_id (consolidated figures) with
                        // an expandable CHILD table listing every payment record.
                        // ─────────────────────────────────────────────────────
                        $verifiedStatuses = ['Approved', 'Part'];
                        $sales = [];
                        foreach ($payments as $p) {
                            $sid = $p['sale_id'] ?? '—';
                            if (!isset($sales[$sid])) {
                                $sales[$sid] = [
                                    'sale_id'      => $sid,
                                    'project_name' => $p['project_name'] ?? '',
                                    'broinv'       => $p['broinv'] ?? ($p['broker_investor'] ?? ''),
                                    'user_name'    => trim(($p['first_name'] ?? '') . ' ' . ($p['last_name'] ?? '')),
                                    'ref_code'     => $p['ref_code'] ?? '',
                                    'units'        => 0,
                                    'billed'       => 0.0,
                                    'paid'         => 0.0,
                                    'first_date'   => null,
                                    'last_date'    => null,
                                    'rows'         => [],
                                ];
                            }
                            $s = &$sales[$sid];
                            $s['rows'][] = $p;
                            // Units / billed: rows repeat the whole-sale figure or
                            // carry 0 (top-ups); MAX gives the true sale figure.
                            $s['units']  = max($s['units'],  (int)($p['sold_units']    ?? 0));
                            $s['billed'] = max($s['billed'], (float)($p['amount_billed'] ?? 0));
                            // Paid: admin-verified money only (excludes Rejected).
                            if (in_array(($p['status'] ?? ''), $verifiedStatuses, true)) {
                                $s['paid'] += (float)($p['amount_paid'] ?? 0);
                            }
                            $d = $p['created_date'] ?? null;
                            if ($d) {
                                if ($s['first_date'] === null || $d < $s['first_date']) $s['first_date'] = $d;
                                if ($s['last_date']  === null || $d > $s['last_date'])  $s['last_date']  = $d;
                            }
                            unset($s);
                        }
                        $salesList = array_values($sales);

                        // Aggregate stats (from consolidated sales)
                        $totalSales   = count($salesList);
                        $totalUnits   = 0;
                        $totalBilled  = 0;
                        $completedCnt = 0;
                        foreach ($salesList as $s) {
                            $totalUnits  += $s['units'];
                            $totalBilled += $s['billed'];
                            if ($s['billed'] > 0 && $s['paid'] >= $s['billed'] - 0.01) $completedCnt++;
                        }
                    ?>

                        <!-- Stats Strip -->
                        <div class="pp-stats-row">
                            <div class="pp-stat-card">
                                <div class="pp-stat-icon blue"><i class="bi bi-building-check"></i></div>
                                <div>
                                    <div class="pp-stat-value"><?= number_format($totalSales) ?></div>
                                    <div class="pp-stat-label">Total Sales</div>
                                </div>
                            </div>
                            <div class="pp-stat-card">
                                <div class="pp-stat-icon info"><i class="bi bi-grid-3x3-gap-fill"></i></div>
                                <div>
                                    <div class="pp-stat-value"><?= number_format($totalUnits) ?></div>
                                    <div class="pp-stat-label">Units Sold</div>
                                </div>
                            </div>
                            <div class="pp-stat-card">
                                <div class="pp-stat-icon green"><i class="bi bi-currency-rupee"></i></div>
                                <div>
                                    <div class="pp-stat-value">₹<?= number_format($totalBilled) ?></div>
                                    <div class="pp-stat-label">Total Billed</div>
                                </div>
                            </div>
                            <div class="pp-stat-card">
                                <div class="pp-stat-icon amber"><i class="bi bi-patch-check-fill"></i></div>
                                <div>
                                    <div class="pp-stat-value"><?= number_format($completedCnt) ?></div>
                                    <div class="pp-stat-label">Completed</div>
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
                                    <div class="pp-card-title-icon"><i class="bi bi-building-check"></i></div>
                                    All Sold Properties
                                </div>
                            </div>
                            <div class="pp-card-body">
                                <!-- Hidden input field to hold the CSRF token -->
                                <?= csrf_field() ?>

                                <table id="purchaseHistoryTable" class="table nowrap w-100" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th>Sale</th>
                                            <th>User</th>
                                            <th>Units</th>
                                            <th>Project</th>
                                            <th>Payments</th>
                                            <th>Total Billed</th>
                                            <th>Total Paid</th>
                                            <th>Balance</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($salesList as $i => $s):
                                            $sBalance    = max(0, $s['billed'] - $s['paid']);
                                            // See purchasehistory.php for why 'Reversed' rows with
                                            // paid/billed at 0 mean fully refunded, not never-paid — a
                                            // refund shrinks sold_units/amount_paid on these same rows
                                            // rather than leaving them untouched.
                                            $hasVerified = $s['paid'] > 0;
                                            $anyReversed = false;
                                            foreach ($s['rows'] as $r) { if (($r['status'] ?? '') === 'Reversed') { $anyReversed = true; break; } }
                                            if ($hasVerified && $sBalance <= 0.01) {
                                                $status = '<span class="pp-status-badge verified"><i class="bi bi-check-circle-fill"></i> Completed</span>';
                                            } elseif ($hasVerified) {
                                                $status = '<span class="pp-status-badge partial"><i class="bi bi-hourglass-split"></i> Partial</span>';
                                            } elseif ($anyReversed) {
                                                $status = '<span class="pp-status-badge refunded"><i class="bi bi-arrow-counterclockwise"></i> Refunded</span>';
                                            } else {
                                                $allRejected = true;
                                                foreach ($s['rows'] as $r) { if (($r['status'] ?? '') !== 'Rejected') { $allRejected = false; break; } }
                                                $status = $allRejected
                                                    ? '<span class="pp-status-badge rejected"><i class="bi bi-x-circle-fill"></i> Rejected</span>'
                                                    : '<span class="pp-status-badge pending"><i class="bi bi-clock-fill"></i> Un-Verified</span>';
                                            }
                                        ?>
                                        <tr data-child="ppchild-<?= $i ?>">
                                            <td class="dt-control"></td>
                                            <td><span class="pp-sale-id">#<?= esc($s['sale_id']) ?></span></td>
                                            <td>
                                                <div class="pp-user-name"><?= esc($s['user_name'] ?: '—') ?></div>
                                                <?php if (!empty($s['ref_code'])): ?><div class="pp-user-ref"><?= esc($s['ref_code']) ?></div><?php endif; ?>
                                            </td>
                                            <td><span class="pp-units-badge"><i class="bi bi-grid-3x3-gap-fill"></i> <?= (int)$s['units'] ?></span></td>
                                            <td><span class="pp-project"><?= esc($s['project_name']) ?></span></td>
                                            <td><span class="pp-units-badge pp-count"><?= count($s['rows']) ?></span></td>
                                            <td><span class="pp-amount">&#8377;<?= number_format((float)$s['billed']) ?></span></td>
                                            <td><span class="pp-paid">&#8377;<?= number_format((float)$s['paid']) ?></span></td>
                                            <td><span class="pp-paid">&#8377;<?= number_format((float)$sBalance) ?></span></td>
                                            <td><?= $status ?></td>
                                            <td>
                                                <div style="display:flex;gap:8px;flex-wrap:wrap;">
                                                    <button type="button" class="pp-btn-commission"
                                                            data-sale="<?= esc($s['sale_id']) ?>"
                                                            data-user="<?= esc($s['user_name'] ?: '—') ?>"
                                                            data-project="<?= esc($s['project_name']) ?>">
                                                        <i class="bi bi-diagram-3"></i> Show Commission Distribution
                                                    </button>
                                                    <?php if (!empty($requestedSales[$s['sale_id']])): ?>
                                                    <button type="button" class="pp-btn-refund"
                                                            data-sale="<?= esc($s['sale_id']) ?>"
                                                            data-user="<?= esc($s['user_name'] ?: '—') ?>"
                                                            data-paid="<?= number_format((float)$s['paid'], 2, '.', '') ?>"
                                                            data-paid-fmt="&#8377;<?= number_format((float)$s['paid']) ?>">
                                                        <i class="bi bi-arrow-counterclockwise"></i> Initiate Refund
                                                    </button>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>

                                <!-- ===========================================================
                                     CHILD DETAIL TEMPLATES (one per sale_id)
                                     Hidden here; injected as a DataTables child row when a
                                     parent sale row is expanded. Lists every payment record
                                     for that sale, with a per-payment View button.
                                ============================================================ -->
                                <div id="ppchild-tpls" style="display:none">
                                <?php foreach ($salesList as $i => $s): ?>
                                    <div id="ppchild-<?= $i ?>">
                                        <div class="pp-child-meta">
                                            <i class="bi bi-list-ul"></i> Payment records for <strong>&nbsp;#<?= esc($s['sale_id']) ?></strong>
                                            <?php if (!empty($s['first_date'])): ?>&nbsp;&middot; <?= esc($s['first_date']) ?><?= (!empty($s['last_date']) && $s['last_date'] !== $s['first_date']) ? ' &rarr; ' . esc($s['last_date']) : '' ?><?php endif; ?>
                                        </div>
                                        <table class="pp-child-table">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Date</th>
                                                    <th>Billed</th>
                                                    <th>Paid</th>
                                                    <th>Mode</th>
                                                    <th>Status</th>
                                                    <th>Detail</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            <?php foreach ($s['rows'] as $n => $payment):
                                                $cst = $payment['status'] ?? '';
                                                switch ($cst) {
                                                    case 'Approved': $cbadge = '<span class="pp-status-badge verified"><i class="bi bi-check-circle-fill"></i> Approved</span>'; break;
                                                    case 'Rejected': $cbadge = '<span class="pp-status-badge rejected"><i class="bi bi-x-circle-fill"></i> Rejected</span>'; break;
                                                    case 'Part':     $cbadge = '<span class="pp-status-badge partial"><i class="bi bi-hourglass-split"></i> Part Payment</span>'; break;
                                                    case 'New':      $cbadge = '<span class="pp-status-badge pending"><i class="bi bi-clock-fill"></i> Un-Verified</span>'; break;
                                                    default:         $cbadge = '<span class="pp-status-badge pending">'.esc($cst ?: '—').'</span>';
                                                }
                                                $cpid = $payment['id'] ?? 0;
                                            ?>
                                                <tr>
                                                    <td style="color:var(--pp-text-muted);"><?= $n + 1 ?></td>
                                                    <td><span class="pp-date-mono"><?= esc($payment['created_date'] ?? '') ?></span></td>
                                                    <td><span class="pp-paid">&#8377;<?= number_format((float)($payment['amount_billed'] ?? 0)) ?></span></td>
                                                    <td><span class="pp-amount">&#8377;<?= number_format((float)($payment['amount_paid'] ?? 0)) ?></span></td>
                                                    <td><span class="pp-mode-badge"><?= esc($payment['payment_method'] ?? '') ?></span></td>
                                                    <td><?= $cbadge ?></td>
                                                    <td><button class="pp-btn-action view action-button" type="button" data-id="<?= (int)$cpid ?>" data-bi="<?= esc($payment['broker_investor'] ?? '') ?>" onclick="showPayment()" title="View Payment Details"><i class="bi bi-eye-fill"></i></button></td>
                                                </tr>
                                            <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        <!-- View Payment Modal -->
                        <div class="modal share fade pp-modal" id="paymentModel" tabindex="-1" aria-labelledby="paymentModelLabel" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="paymentModelLabel"><i class="bi bi-receipt-cutoff"></i> Payment Details</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">

                                        <!-- Amount hero -->
                                        <div class="pp-pay-hero">
                                            <div>
                                                <div class="pp-pay-hero-label">Plan / Type</div>
                                                <div class="pp-pay-hero-plan" id="splan"></div>
                                            </div>
                                            <div>
                                                <div class="pp-pay-hero-label text-end">Amount Paid</div>
                                                <div class="pp-pay-hero-amount">
                                                    <span class="pp-rupee">&#8377;</span>
                                                    <span class="pp-amt-val" id="samt"></span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="pp-detail-section-title"><i class="bi bi-card-list"></i> Transaction Details</div>

                                        <div class="pp-detail-grid">
                                            <!-- Left: key/value details -->
                                            <div class="pp-detail-card">
                                                <div class="pp-detail-row">
                                                    <span class="pp-detail-key"><i class="bi bi-person-fill"></i> User Name (Investor)</span>
                                                    <span class="pp-detail-val" id="username"></span>
                                                </div>
                                                <div class="pp-detail-row">
                                                    <span class="pp-detail-key"><i class="bi bi-building"></i> Project</span>
                                                    <span class="pp-detail-val" id="project"></span>
                                                </div>
                                                <div class="pp-detail-row">
                                                    <span class="pp-detail-key"><i class="bi bi-calendar-event"></i> Payment Date</span>
                                                    <span class="pp-detail-val mono" id="paydate"></span>
                                                </div>
                                                <div class="pp-detail-row">
                                                    <span class="pp-detail-key"><i class="bi bi-credit-card"></i> Payment Mode</span>
                                                    <span class="pp-detail-val" id="paymode"></span>
                                                </div>
                                                <div class="pp-detail-row">
                                                    <span class="pp-detail-key"><i class="bi bi-hash"></i> Transaction ID</span>
                                                    <span class="pp-detail-val mono" id="transid"></span>
                                                </div>
                                                <div class="pp-detail-row">
                                                    <span class="pp-detail-key"><i class="bi bi-sticky"></i> Notes</span>
                                                    <span class="pp-detail-val" id="notes"></span>
                                                </div>
                                            </div>

                                            <!-- Right: receipt image -->
                                            <div class="pp-detail-card">
                                                <div class="pp-receipt-head"><i class="bi bi-image"></i> Payment Slip To Verify</div>
                                                <div class="pp-receipt-body">
                                                    <img src="" alt="Payment-receipt" id="paymentpic">
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Commission Distribution Modal -->
                        <div class="modal fade pp-modal" id="commissionModal" tabindex="-1" aria-labelledby="commissionModalLabel" data-bs-backdrop="static" data-bs-keyboard="true" aria-hidden="true">
                            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="commissionModalLabel"><i class="bi bi-diagram-3"></i> Commission Distribution</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="pp-pay-hero" style="margin-bottom:18px;">
                                            <div>
                                                <div class="pp-pay-hero-label">Sale</div>
                                                <div class="pp-pay-hero-plan"><span id="comm_sale">—</span></div>
                                                <div style="font-size:.8rem;color:var(--pp-text-secondary);margin-top:4px;">
                                                    <span id="comm_user">—</span> &middot; <span id="comm_project">—</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div id="comm_loading" class="text-center py-4" style="color:var(--pp-text-muted);">
                                            <div class="spinner-border text-primary" role="status"></div>
                                            <div style="margin-top:8px;font-size:.85rem;">Loading commission distribution…</div>
                                        </div>

                                        <div id="comm_error" class="d-none" style="background:var(--pp-danger-bg);color:var(--pp-danger);border:1px solid #f3b7b7;border-radius:8px;padding:12px 16px;font-size:.85rem;"></div>

                                        <div id="comm_content" class="d-none">
                                            <div class="pp-comm-summary">
                                                <div class="pp-comm-stat">
                                                    <div class="lbl">Verified Amount Paid</div>
                                                    <div class="val green">&#8377;<span id="comm_paid">0.00</span></div>
                                                </div>
                                                <div class="pp-comm-stat">
                                                    <div class="lbl">Total Commission Distributed</div>
                                                    <div class="val blue">&#8377;<span id="comm_total">0.00</span></div>
                                                </div>
                                                <div class="pp-comm-stat">
                                                    <div class="lbl">Payments</div>
                                                    <div class="val"><span id="comm_paycount">0</span></div>
                                                </div>
                                            </div>

                                            <div class="pp-comm-section-title"><i class="bi bi-receipt"></i> Payments for this Sale</div>
                                            <div class="table-responsive pp-comm-scroll"><table class="pp-comm-table">
                                                <thead>
                                                    <tr>
                                                        <th>Payment&nbsp;#</th>
                                                        <th>Date</th>
                                                        <th>Mode</th>
                                                        <th>Status</th>
                                                        <th style="text-align:right;">Billed</th>
                                                        <th style="text-align:right;">Paid</th>
                                                        <th style="text-align:right;">TDS</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="comm_payments_body"></tbody>
                                            </table></div>

                                            <div class="pp-comm-section-title"><i class="bi bi-people"></i> Commission Distributed</div>
                                            <div class="table-responsive pp-comm-scroll"><table class="pp-comm-table">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>From Payment</th>
                                                        <th>Member</th>
                                                        <th>Reference Code</th>
                                                        <th>Income Type</th>
                                                        <th>%</th>
                                                        <th style="text-align:right;">Amount</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="comm_rows_body"></tbody>
                                                <tfoot>
                                                    <tr>
                                                        <td colspan="6" style="text-align:right;">Total Commission Distributed</td>
                                                        <td style="text-align:right;" class="pp-comm-money">&#8377;<span id="comm_total_foot">0.00</span></td>
                                                    </tr>
                                                </tfoot>
                                            </table></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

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
    <!-- <script src="assets/js/vendor.min.js"></script> -->

    <!-- third party js -->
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

    <script src="<?=site_url('assets/libs/multiselect/js/jquery.multi-select.js') ?>"></script>


    <!-- App js -->
        <script src="<?=site_url("assets/js/app.js?v=20261026")?>"></script>
    <!-- <script src="assets/js/app.js"></script> -->

    <script>
        "use strict";

        var Components = function() {};


        //initializing Custom Select
        Components.prototype.initCustomSelect = function() {
            $('[data-plugin="customselect"]').select2();
        }

        var ppTable = $('#purchaseHistoryTable').DataTable({
            "lengthMenu": [ [25, 50, 100, -1], [25, 50, 100, "All"] ],
            "pageLength": 25, // Sets the default to 25 rows per page
            "processing": true,  // Show a "processing" indicator
            "responsive": false, // manual child rows handle expansion
            "order": [[1, 'asc']],
            "columnDefs": [
                { orderable: false, className: 'dt-control', targets: 0 }, // expand control
                { orderable: false, targets: -1 }                          // actions
            ],
            "dom":
                '<"#pp-dt-toolbar"' +
                    '<"#pp-dt-toolbar-left"Bl>' +
                    '<"#pp-dt-toolbar-right"f>' +
                '>' +
                'rt' +
                '<"#pp-dt-footer"' +
                    '<"#pp-dt-footer-info"i>' +
                    '<"#pp-dt-footer-paging"p>' +
                '>',
            "buttons": [
                { extend: 'excel', text: '<i class="bi bi-file-earmark-spreadsheet me-1"></i> Excel', className: 'dt-button' },
                { extend: 'print', text: '<i class="bi bi-printer me-1"></i> Print',                  className: 'dt-button' }
            ]
        });

        // Expand / collapse a sale row to reveal its individual payment records.
        $('#purchaseHistoryTable tbody').on('click', 'td.dt-control', function () {
            var tr  = $(this).closest('tr');
            var row = ppTable.row(tr);
            if (row.child.isShown()) {
                row.child.hide();
                tr.removeClass('shown');
            } else {
                var tpl  = document.getElementById(tr.data('child'));
                var html = tpl ? tpl.innerHTML : '<div class="p-3 text-muted">No payment details available.</div>';
                row.child($('<div class="pp-child-wrap"></div>').html(html)).show();
                tr.addClass('shown');
            }
        });

        function showPayment(){
            const clickedButton = event.target.closest('.action-button');

            // Check if the clicked element (or its closest parent) is a button we care about
            if (clickedButton) {
                // Read the data-id attribute directly from the button
                const dataId = clickedButton.getAttribute('data-id');
                const dataBi = clickedButton.getAttribute('data-bi');
                console.log(dataId);
                console.log(dataBi);
                const apiUrl = '<?= site_url('payments/getpaydetails') ?>' + '/' + dataId;
                $.ajax({
                    url: apiUrl,
                    method: 'GET', // Using GET to fetch data.
                    dataType: 'json', // Expecting a JSON response from the server.
                    success: function(response) {
                        // $("#projdet").removeClass("d-none");    //Show Project Details
                        console.log(response);
                        if (response.bi.bi == "Investor"){
                            document.getElementById('username').innerHTML = response.response.payments.first_name +' '+response.response.payments.last_name;
                            document.getElementById('project').innerHTML = response.response.payments.project_name;
                            // document.getElementById('sale_id').value = response.response.payments.sale_id;
                            document.getElementById('paydate').innerHTML = response.response.payments.payment_date;
                            document.getElementById('paymode').innerHTML = response.response.payments.payment_method;
                            document.getElementById('transid').innerHTML = response.response.payments.transaction_id;
                            document.getElementById('splan').innerHTML = response.response.payments.broinv;
                            document.getElementById('samt').innerHTML = response.response.payments.amount_paid;
                            document.getElementById('paymentpic').src = response.response.payments.payment_pic_url || ('<?= site_url() ?>' + response.response.payments.payment_pic)
                        } else {
                            document.getElementById('username').innerHTML = response.response.payments.first_name +' '+response.response.payments.last_name;
                            document.getElementById('project').innerHTML = "Broker";                    //Project Name
                            // document.getElementById('sale_id').value = response.response.payments.sale_id;
                            document.getElementById('paydate').innerHTML = response.response.payments.payment_date;
                            document.getElementById('paymode').innerHTML = response.response.payments.payment_method;
                            document.getElementById('transid').innerHTML = response.response.payments.transaction_id;
                            document.getElementById('splan').innerHTML = response.response.payments.broinv;
                            document.getElementById('samt').innerHTML = response.response.payments.amount_paid;
                            document.getElementById('paymentpic').src = response.response.payments.payment_pic_url || ('<?= site_url() ?>' + response.response.payments.payment_pic)
                        }


                        // Create a new Bootstrap Modal instance
                        const modal = new bootstrap.Modal(paymentModel, {
                        backdrop: 'static', // This is the key setting
                            keyboard: false     // This also prevents closing with the ESC key
                        });

                        // Show the modal
                        modal.show();

                    },
                    error: function(xhr, status, error) {
                        // Handle errors
                        console.error(error);
                        alert('Payment Data Error. Try Again Later!')
                    }
                });
            }
        }

        // ── Show Commission Distribution ─────────────────────────────────
        const COMM_BASE = '<?= site_url('properties/sale-commissions') ?>';
        function _commINR(n){
            const v = parseFloat(n);
            return isNaN(v) ? '0.00' : v.toLocaleString('en-IN', {minimumFractionDigits:2, maximumFractionDigits:2});
        }
        function _commStatusBadge(st){
            const verified = (st === 'Approved' || st === 'Part');
            const cls = verified ? 'verified' : (st === 'Rejected' ? 'rejected' : 'pending');
            return '<span class="pp-status-badge '+cls+'">'+(st || '—')+'</span>';
        }
        $('#purchaseHistoryTable').on('click', '.pp-btn-commission', function(){
            const sale    = $(this).data('sale');
            const user    = $(this).data('user');
            const project = $(this).data('project');
            $('#comm_sale').text('#' + sale);
            $('#comm_user').text(user || '—');
            $('#comm_project').text(project || '—');

            // Reset state
            $('#comm_loading').removeClass('d-none');
            $('#comm_content').addClass('d-none');
            $('#comm_error').addClass('d-none').text('');
            $('#comm_payments_body, #comm_rows_body').empty();

            new bootstrap.Modal(document.getElementById('commissionModal')).show();

            $.ajax({
                url: COMM_BASE + '/' + encodeURIComponent(sale),
                method: 'GET',
                dataType: 'json',
                success: function(res){
                    $('#comm_loading').addClass('d-none');
                    if (!res || res.status !== 'success') {
                        $('#comm_error').removeClass('d-none').text((res && res.message) ? res.message : 'Could not load commission distribution.');
                        return;
                    }
                    $('#comm_paid').text(_commINR(res.total_paid));
                    $('#comm_total').text(_commINR(res.total_commission));
                    $('#comm_total_foot').text(_commINR(res.total_commission));
                    $('#comm_paycount').text((res.payments || []).length);

                    // Payments table
                    let pHtml = '';
                    (res.payments || []).forEach(function(p){
                        pHtml += '<tr>'
                            + '<td><span class="pp-pay-tag">Payment #'+p.serial+'</span></td>'
                            + '<td><span class="pp-date-mono">'+(p.date || '')+'</span></td>'
                            + '<td><span class="pp-mode-badge">'+(p.payment_method || '—')+'</span></td>'
                            + '<td>'+_commStatusBadge(p.status)+'</td>'
                            + '<td style="text-align:right;" class="pp-comm-money">&#8377;'+_commINR(p.amount_billed)+'</td>'
                            + '<td style="text-align:right;" class="pp-comm-money">&#8377;'+_commINR(p.amount_paid)+'</td>'
                            + '<td style="text-align:right;" class="pp-comm-money">&#8377;'+_commINR(p.tds_amount)+'</td>'
                            + '</tr>';
                    });
                    if (!pHtml) pHtml = '<tr><td colspan="7" style="text-align:center;color:var(--pp-text-muted);padding:18px;">No payments found.</td></tr>';
                    $('#comm_payments_body').html(pHtml);

                    // Commission table
                    let cHtml = '';
                    (res.commissions || []).forEach(function(c, idx){
                        const payTag = c.pay_serial ? '<span class="pp-pay-tag">Payment #'+c.pay_serial+'</span>' : '<span class="pp-user-ref">—</span>';
                        const type   = (c.income_type || '').toLowerCase();
                        cHtml += '<tr>'
                            + '<td style="color:var(--pp-text-muted);">'+(idx+1)+'</td>'
                            + '<td>'+payTag+'</td>'
                            + '<td class="pp-user-name">'+(c.name || '—')+'</td>'
                            + '<td><span class="pp-user-ref">'+(c.ref_code || '—')+'</span></td>'
                            + '<td><span class="pp-type-badge '+type+'">'+(c.income_type || '')+'</span></td>'
                            + '<td><span class="pp-pay-tag" style="color:var(--pp-text-primary);">'+(c.percent || '—')+'</span></td>'
                            + '<td style="text-align:right;" class="pp-comm-money">&#8377;'+_commINR(c.amount)+'</td>'
                            + '</tr>';
                    });
                    if (!cHtml) cHtml = '<tr><td colspan="7" style="text-align:center;color:var(--pp-text-muted);padding:18px;">No commission has been distributed for this sale.</td></tr>';
                    $('#comm_rows_body').html(cHtml);

                    $('#comm_content').removeClass('d-none');
                },
                error: function(){
                    $('#comm_loading').addClass('d-none');
                    $('#comm_error').removeClass('d-none').text('Request failed. Please try again later.');
                }
            });
        });

        // ── Initiate Refund ──────────────────────────────────────────────
        const REFUND_EXEC_URL = '<?= site_url('properties/execute-refund') ?>';
        let REFUND_CSRF_NAME = '<?= csrf_token() ?>';
        let REFUND_CSRF_HASH = '<?= csrf_hash() ?>';
        $('#purchaseHistoryTable').on('click', '.pp-btn-refund', async function(){
            const $btn = $(this);
            const sale = $btn.data('sale');
            const user = $btn.data('user');
            const paid = $btn.data('paid-fmt') || '';
            if (!await gsConfirm({
                title:   'Initiate refund for sale #' + sale + '?',
                message: user + ' — paid ' + paid + '.',
                detail:  'This reverses the commission, recovers it from the uplines (placing liens where already '
                       + 'withdrawn), releases the units for resale and marks the sale Reversed. This cannot be undone.',
                tone: 'danger', okLabel: 'Initiate refund'
            })) {
                return;
            }
            const orig = $btn.html();
            $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Processing…');

            const data = { sale_id: sale, source: 'refund' };
            data[REFUND_CSRF_NAME] = REFUND_CSRF_HASH;

            $.ajax({
                url: REFUND_EXEC_URL, method: 'POST', data: data, dataType: 'json',
                success: function(res){
                    if (res && res.csrfHash) { REFUND_CSRF_NAME = res.csrfName; REFUND_CSRF_HASH = res.csrfHash; }
                    if (res && res.status === 'success') {
                        gsAlert(res.message || 'Refund processed.', 'success');
                        location.reload();
                    } else {
                        gsAlert((res && res.message) ? res.message : 'Refund could not be processed.', 'danger');
                        $btn.prop('disabled', false).html(orig);
                    }
                },
                error: function(xhr){
                    let m = 'Request failed. Please try again later.';
                    try { const j = JSON.parse(xhr.responseText); if (j && j.message) m = j.message; } catch(e){}
                    gsAlert(m, 'danger');
                    $btn.prop('disabled', false).html(orig);
                }
            });
        });
    </script>

</body>


</html>
