<?php
    // ── Two-stage verification: this queue view serves both stages ──
    //   Stage 'A' (default): 'New' rows -> details verification (markdetailsverified)
    //   Stage 'B'          : 'AVerified' rows -> bank receipt + final approve (markverified)
    $stage        = $stage ?? 'A';
    $isStageB     = ($stage === 'B');
    $actionStatus = $isStageB ? 'AVerified' : 'New';
    $formAction   = $isStageB ? 'payments/markverified' : 'payments/markdetailsverified';
    $actionLabel  = $isStageB ? 'Confirm Receipt' : 'Verify Details';
    $bankAccounts = $bankAccounts ?? [];
?>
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
        #receivedTable { border-collapse: separate !important; border-spacing: 0 !important; font-size: .875rem; }
        #receivedTable thead tr th { background: #f7f8fc !important; color: var(--pp-text-secondary) !important; font-size: .7rem !important; font-weight: 700 !important; text-transform: uppercase !important; letter-spacing: .07em !important; padding: 13px 16px !important; border: none !important; border-bottom: 2px solid var(--pp-border) !important; white-space: nowrap; }
        #receivedTable tbody tr { transition: background .15s; }
        #receivedTable tbody tr:hover td { background: #f7f9ff !important; }
        #receivedTable tbody tr td { padding: 13px 16px !important; border: none !important; border-bottom: 1px solid var(--pp-border) !important; color: var(--pp-text-primary); vertical-align: middle; }
        #receivedTable tbody tr:last-child td { border-bottom: none !important; }

        /* Edge padding to prevent cutoffs */
        #receivedTable thead tr th:first-child, #receivedTable tbody tr td:first-child { padding-left: 20px !important; }
        #receivedTable thead tr th:last-child, #receivedTable tbody tr td:last-child { padding-right: 24px !important; }

        /* FIX for Responsive DataTables "+" Button overlap */
        #receivedTable.collapsed tbody tr td.dtr-control {
            padding-left: 46px !important; 
            position: relative;
        }
        #receivedTable.collapsed tbody tr td.dtr-control::before {
            left: 16px !important;
            top: 50% !important;
            transform: translateY(-50%) !important;
            margin-top: 0 !important;
        }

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
        
        .pp-actions { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
        
        /* Verify Action CTA */
        .btn-verify-cta { background: linear-gradient(135deg, var(--pp-accent), var(--pp-accent-hover)); color: #fff; border: none; border-radius: var(--pp-radius-xs); padding: 6px 14px; font-size: .8rem; font-weight: 600; font-family: 'Plus Jakarta Sans', sans-serif; display: inline-flex; align-items: center; gap: 6px; transition: all .2s; box-shadow: 0 2px 6px rgba(244,93,61,.25); white-space: nowrap; cursor: pointer; }
        .btn-verify-cta:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(244,93,61,.35); color: #fff; }
        .btn-verified-done { background: #f0f2f7; color: #aab7c9; border: 1px solid var(--pp-border); border-radius: var(--pp-radius-xs); padding: 5px 12px; font-size: .8rem; font-weight: 600; font-family: 'Plus Jakarta Sans', sans-serif; display: inline-flex; align-items: center; gap: 6px; cursor: not-allowed; white-space: nowrap; }

        /* General Icon Button */
        .pp-btn-icon { width: 30px; height: 30px; border-radius: var(--pp-radius-xs); border: 1px solid transparent; display: inline-flex; align-items: center; justify-content: center; font-size: .85rem; cursor: pointer; transition: all .15s; background: #fff; }
        .pp-btn-icon:hover { transform: translateY(-1px); box-shadow: 0 4px 10px rgba(0,0,0,.08); }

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

        #receivedTable_wrapper { border-radius: 0 0 var(--pp-radius) var(--pp-radius); }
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
        .pp-btn-outline-danger { background: transparent !important; border-color: var(--pp-danger) !important; color: var(--pp-danger) !important; }
        .pp-btn-outline-danger:hover { background: var(--pp-danger) !important; color: #fff !important; transform: translateY(-1px); }

        #paymentSlipContainer img { width: 100%; border-radius: var(--pp-radius-sm); border: 1px solid var(--pp-border); background: #f7f8fc; padding: 4px; }
        #paymentSlipContainer iframe { width: 100%; height: 420px; border-radius: var(--pp-radius-sm); border: 1px solid var(--pp-border); }

        /* Payment Verify Modal specific */
        .modal-verify .modal-header { background: linear-gradient(135deg, #1f2937, #374151); }
        .modal-verify .modal-header .modal-title, .modal-verify .modal-header .modal-title-sub { color: #fff !important; }
        .modal-verify .btn-close { filter: invert(1) brightness(2); opacity: 0.8; }

        .upgrade-banner { background: var(--pp-warning-bg); border-left: 4px solid var(--pp-warning); border-radius: var(--pp-radius-sm); padding: 16px 20px; margin-bottom: 20px; }
        .upgrade-banner .banner-title { font-weight: 700; color: #8a6414; font-size: .95rem; margin-bottom: 8px; }
        .upgrade-banner .breakdown-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 6px 24px; font-size: .85rem; }
        .upgrade-banner .row-label { color: var(--pp-text-secondary); }
        .upgrade-banner .row-value { font-weight: 600; text-align: right; color: var(--pp-text-primary); font-family: 'JetBrains Mono', monospace; }
        .upgrade-banner .total-row .row-label, .upgrade-banner .total-row .row-value { color: var(--pp-success); font-weight: 700; font-size: .9rem; }

        .pay-summary-card { background: #fff; border: 1px solid var(--pp-border); border-radius: var(--pp-radius); padding: 20px 24px; box-shadow: var(--pp-shadow-sm); margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; gap: 16px; }
        .pay-summary-card .plan-label { font-size: .75rem; text-transform: uppercase; letter-spacing: .08em; color: var(--pp-text-muted); margin-bottom: 4px; font-weight: 700; }
        .pay-summary-card .plan-name { font-size: 1.1rem; font-weight: 700; color: var(--pp-text-primary); }
        .pay-summary-card .amount-block { text-align: right; }
        .pay-summary-card .amount-block .label { font-size: .72rem; text-transform: uppercase; letter-spacing: .06em; color: var(--pp-text-muted); font-weight: 700; }
        .pay-summary-card .amount-block .amount { font-size: 2rem; font-weight: 800; color: var(--pp-success); line-height: 1; font-family: 'JetBrains Mono', monospace; }
        .pay-summary-card .amount-block .currency { font-size: 1.1rem; font-weight: 600; vertical-align: super; color: var(--pp-success); }

        .details-card, .receipt-card { background: #fff; border: 1px solid var(--pp-border); border-radius: var(--pp-radius); padding: 20px; box-shadow: var(--pp-shadow-sm); height: 100%; }
        .section-title { font-size: .7rem; text-transform: uppercase; letter-spacing: .1em; color: var(--pp-text-muted); font-weight: 700; margin-bottom: 16px; padding-bottom: 8px; border-bottom: 1px solid var(--pp-border); }
        .detail-row { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px; gap: 16px; }
        .detail-row:last-child { margin-bottom: 0; }
        .detail-row .d-key { font-size: .8rem; color: var(--pp-text-secondary); white-space: nowrap; font-weight: 500; }
        .detail-row .d-val { font-size: .85rem; font-weight: 600; color: var(--pp-text-primary); text-align: right; word-break: break-all; }

        .action-bar { background: #fafbfd; border: 1px solid var(--pp-border); border-radius: var(--pp-radius); padding: 16px 24px; margin-top: 20px; display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
        .warning-note { flex: 1; font-size: .8rem; color: var(--pp-danger); font-weight: 500; display: flex; align-items: center; gap: 8px; }
        
        /* Rejection Modal */
        .modal-reject .modal-header { background: linear-gradient(135deg, #b23a57, var(--pp-danger)); }
        .modal-reject .modal-header .modal-title, .modal-reject .modal-header .modal-title-sub { color: #fff !important; }
        .modal-reject .btn-close { filter: invert(1) brightness(2); opacity: 0.8; }
        .modal-reject .modal-body { background: var(--pp-danger-bg); }
        .modal-reject .modal-footer { background: var(--pp-danger-bg); border-top: 1px solid #f6c3cf; }

        .reject-context-card { background: #fff; border-radius: var(--pp-radius-sm); border-left: 4px solid var(--pp-danger); padding: 16px 20px; margin-bottom: 20px; box-shadow: var(--pp-shadow-sm); }
        .reject-context-card .rc-label { font-size: .68rem; text-transform: uppercase; letter-spacing: .1em; color: var(--pp-text-muted); margin-bottom: 10px; font-weight: 700; }
        .reject-context-card .rc-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px 24px; }
        .reject-context-card .rc-item { display: flex; flex-direction: column; }
        .reject-context-card .rc-item .rc-key { font-size: .72rem; color: var(--pp-text-muted); font-weight: 600;}
        .reject-context-card .rc-item .rc-val { font-size: .88rem; font-weight: 600; color: var(--pp-text-primary); }

        .reject-textarea { border: 2px solid #f6c3cf; border-radius: var(--pp-radius-sm); background: #fff; font-size: .9rem; padding: 14px 16px; resize: vertical; transition: all 0.2s; width: 100%; font-family: 'Plus Jakarta Sans', sans-serif; outline: none;}
        .reject-textarea:focus { border-color: var(--pp-danger); box-shadow: 0 0 0 3px rgba(214, 48, 49, 0.1); }

        /* Shown while a verification decision is being saved, preventing a
           second click on slower connections. */
        .payment-processing-overlay { position: fixed; inset: 0; z-index: 2000; display: none; align-items: center; justify-content: center; background: rgba(13,27,42,.52); padding: 20px; }
        .payment-processing-overlay.is-visible { display: flex; }
        .payment-processing-card { width: min(360px, 100%); background: #fff; border-radius: 14px; padding: 28px 24px; text-align: center; box-shadow: 0 16px 48px rgba(0,0,0,.25); color: var(--pp-text-primary); }
        .payment-processing-card .spinner-border { width: 2.4rem; height: 2.4rem; color: var(--pp-accent); margin-bottom: 14px; }
        .payment-processing-title { font-size: 1rem; font-weight: 700; margin-bottom: 5px; }
        .payment-processing-copy { font-size: .82rem; color: var(--pp-text-secondary); }
    </style>
</head>

<body>
<div class="payment-processing-overlay" id="paymentProcessingOverlay" role="status" aria-live="assertive" aria-hidden="true">
    <div class="payment-processing-card">
        <div class="spinner-border" role="presentation"></div>
        <div class="payment-processing-title" id="paymentProcessingTitle">Processing payment…</div>
        <div class="payment-processing-copy">Please wait. Do not refresh the page or submit again.</div>
    </div>
</div>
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

                <!-- Flash messages (e.g. a blocked Stage B / maker-checker error).
                     Previously these were set but never rendered here, so a failed
                     verification looked like "nothing happened". -->
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show mt-2" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i>
                        <?= esc(session()->getFlashdata('error')) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
                        <i class="bi bi-check-circle-fill me-1"></i>
                        <?= esc(session()->getFlashdata('success')) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <!-- Page Header -->
                <div class="pp-page-header">
                    <div class="pp-title-group">
                        <h1>User Received Payments</h1>
                        <div class="pp-breadcrumb">
                            <a href="javascript:void(0);">ANGC Infra</a>
                            <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                            <a href="javascript:void(0);">Pages</a>
                            <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                            <span>New Payments Received</span>
                        </div>
                    </div>
                </div>
                
                <?php 
                    $uv = esc(session()->get('verified'));
                    $uarray = [4,8];
                    if (in_array($uv, $uarray)) { ?>

                        <?php // No project picker here, on purpose. Both stages
                              // of this queue list EVERY pending payment across
                              // every project (see PaymentController::
                              // paymentReceived). Leaving a picker on a page it
                              // does not filter would be worse than the bug it
                              // replaced — a control that visibly does nothing.
                              // The PROJECT column below names each row's
                              // project instead. ?>
                        <div class="alert alert-light border d-flex align-items-center gap-2 py-2 px-3 mb-3"
                             style="font-size:.85rem;">
                            <i class="bi bi-info-circle"></i>
                            <span>Showing payments awaiting action across
                                  <strong>all projects</strong> — this queue is not
                                  filtered by the project selector.</span>
                        </div>

                        <!-- Main Table Card -->
                        <div class="pp-card">
                            <div class="pp-card-header">
                                <div class="pp-card-title">
                                    <div class="pp-card-title-icon"><i class="bi bi-cash-coin"></i></div>
                                    <?= $isStageB ? 'Stage B — Awaiting Bank Receipt Confirmation' : 'Stage A — Awaiting Payment Details Verification' ?>
                                </div>
                            </div>
                            <div class="pp-card-body">
                                <?= csrf_field() ?>
                                <!-- Changed class to 'dt-responsive nowrap w-100' and removed 'table-responsive' -->
                                <table id="receivedTable" class="table dt-responsive nowrap w-100">
                                    <thead>
                                        <tr>
                                            <th>Sale ID</th>
                                            <th>Options</th>
                                            <th>Broker / Investor</th>
                                            <th>Name</th>
                                            <th>Project</th>
                                            <th>Units Sold</th>
                                            <th>Date</th>
                                            <th>Amount Billed</th>
                                            <th>TDS (%)</th>
                                            <th>Paid</th>
                                            <th>Balance</th>
                                            <th>Plan</th>
                                            <th>Method</th>
                                            <th>Trans Id / Credit Note</th>
                                            <th>User ID Code</th>
                                            <th>User Email</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($payments as $payment){
                                            
                                            // Avatar Generation logic for User Name
                                            $fullName = htmlspecialchars($payment['first_name'].' '.$payment['last_name']);
                                            $parts    = explode(' ', trim($fullName));
                                            $initials = strtoupper(substr($parts[0] ?? '', 0, 1) . substr($parts[1] ?? '', 0, 1));
                                            $palette  = ['#f45d3d','#333333','#555555','#43a88f','#e2b84d'];
                                            $color    = $palette[ord($initials[0] ?? 'A') % count($palette)];
                                            
                                            $userCellHTML = '
                                                <div class="pp-user-cell">
                                                    <div class="pp-avatar" style="background:linear-gradient(135deg,' . $color . ',' . $color . 'cc);">' . $initials . '</div>
                                                    <span class="pp-user-name">' . $fullName . '</span>
                                                </div>';

                                            // Options Button Logic (stage-aware). Each stage only lists
                                            // its actionable rows (A: 'New', B: 'AVerified'), but we still
                                            // guard on the row status. Stage B carries the Stage-A sign-off
                                            // (who/when) so the checker sees the maker in the modal.
                                            if ($payment['status'] == $actionStatus) {
                                                $option = '<button class="btn-verify-cta action-button" type="button" data-id="'.$payment['id'].'" data-sale-id="'.$payment['sale_id'].'" data-bi="'.$payment['broker_investor'].'" data-va-name="'.esc($payment['verified_a_name'] ?? '', 'attr').'" data-va-at="'.esc($payment['verified_a_at'] ?? '', 'attr').'" data-credit-note="'.((($payment['payment_method'] ?? '') === 'CouponCode' || (string)($payment['is_coupon'] ?? '0') === '1') ? '1' : '0').'" onclick="showPayment()" title="'.$actionLabel.'"><i class="bi bi-shield-check"></i> '.$actionLabel.'</button>';
                                            } else {
                                                $option = '<button class="btn-verified-done" disabled title="Done"><i class="bi bi-check2-all"></i> Done</button>';
                                            }

                                            // A broker remains a broker after purchasing units.
                                            $biHtml = '<span style="font-weight:600; color:var(--pp-text-primary);">' . htmlspecialchars($payment['broker_investor']) . '</span>';

                                            // Paid Logic
                                            $paidAmount = (float) $payment['amount_paid'];
                                            $paidHtml = '<span class="pp-mobile-mono" style="color:var(--pp-success); font-weight:700;">₹' . number_format($paidAmount, 2, '.', '') . '</span>';

                                            // Balance Logic (Fix: Use original balance directly without subtracting 8100 again)
                                            $baseBalance = (float) $payment['balance'];
                                            $balHtml = '<span class="pp-mobile-mono">₹' . number_format($baseBalance, 2, '.', '') . '</span>';

                                            // TDS Logic
                                            $tdsVal = ($payment['broker_investor'] === 'Broker' && (int)$payment['sold_units'] === 0) ? '—' : '- ₹'.number_format((float)$payment['amount_billed'] * 0.01, 2);
                                            $tdsHtml = '<span class="pp-mobile-mono" style="color:var(--pp-danger);">' . $tdsVal . '</span>';

                                            echo '<tr>';
                                            echo '<td><span class="pp-doc-mono">' . htmlspecialchars($payment['sale_id']) . '</span></td>';
                                            echo '<td><div class="pp-actions">' . $option . '</div></td>';
                                            echo '<td>' . $biHtml . '</td>';
                                            echo '<td>' . $userCellHTML . '</td>';
                                            // Which project this payment belongs to. Approving allocates
                                            // that project's inventory, so the approver must see it in
                                            // the queue rather than only after opening the row.
                                            echo '<td><span style="font-size:.8rem;color:var(--pp-text-secondary);">' . htmlspecialchars($payment['project_name'] ?? '—') . '</span></td>';
                                            echo '<td><span class="pp-mobile-mono">' . htmlspecialchars($payment['sold_units']) . '</span></td>';
                                            echo '<td><span class="pp-doc-mono">' . date('d-m-Y', strtotime($payment['payment_date'])) . '</span></td>';
                                            echo '<td data-order="' . htmlspecialchars($payment['amount_billed']) . '"><span class="pp-mobile-mono">₹' . htmlspecialchars($payment['amount_billed']) . '</span></td>';
                                            echo '<td>' . $tdsHtml . '</td>';
                                            echo '<td data-order="' . $paidAmount . '">' . $paidHtml . '</td>';
                                            echo '<td data-order="' . $baseBalance . '">' . $balHtml . '</td>';
                                            echo '<td><span style="font-size:.8rem; color:var(--pp-text-secondary);">' . htmlspecialchars($payment['plan']) . '</span></td>';
                                            echo '<td><span style="font-size:.8rem; color:var(--pp-text-secondary);">' . htmlspecialchars($payment['payment_method']) . '</span></td>';
                                            echo '<td><span class="pp-doc-mono">' . strtoupper(htmlspecialchars($payment['transaction_id'])) . '</span></td>';
                                            echo '<td><span class="pp-doc-mono">' . chunk_split($payment['ref_code'], 4, ' ') . '</span></td>';
                                            echo '<td><span style="font-size:.8rem;color:var(--pp-text-secondary);">' . htmlspecialchars($payment['email'] ?? '') . '</span></td>';
                                            echo '</tr>';
                                        }?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- ── Verify Payment Modal ── -->
                        <div class="modal fade pp-modal modal-verify" id="paymentModel" tabindex="-1" aria-labelledby="paymentModelLabel" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
                            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                                <div class="modal-content">

                                    <div class="modal-header">
                                        <div>
                                            <div class="modal-title-sub" style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.1em;margin-bottom:2px;">Payment Review</div>
                                            <h5 class="modal-title mb-0" id="paymentModelLabel"><i class="bi bi-shield-check me-2"></i> Verify Payment</h5>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>

                                    <div class="modal-body" style="background:var(--pp-bg);">

                                        <!-- Payment Summary Hero -->
                                        <div class="pay-summary-card">
                                            <div>
                                                <div class="plan-label">Payment Plan</div>
                                                <div class="plan-name" id="splan"></div>
                                                <div style="font-size:0.8rem;color:var(--pp-text-secondary);margin-top:6px;">User: <strong style="color:var(--pp-text-primary);" id="username"></strong></div>
                                            </div>
                                            <div class="amount-block">
                                                <div class="label">Amount Paid</div>
                                                <div class="amount"><span class="currency">₹</span><span id="samt"></span></div>
                                            </div>
                                        </div>

                                        <!-- Details + Receipt -->
                                        <div class="row g-3">
                                            <div class="col-lg-4">
                                                <div class="details-card">
                                                    <div class="section-title">Transaction Details</div>
                                                    <div class="detail-row">
                                                        <span class="d-key"><i class="bi bi-diagram-3-fill me-2" style="color:var(--pp-accent);"></i>Project</span>
                                                        <span class="d-val" id="project"></span>
                                                    </div>
                                                    <div class="detail-row">
                                                        <span class="d-key"><i class="bi bi-calendar-check-fill me-2" style="color:var(--pp-accent);"></i>Payment Date</span>
                                                        <span class="d-val" id="paydate"></span>
                                                    </div>
                                                    <div class="detail-row">
                                                        <span class="d-key"><i class="bi bi-credit-card-2-front-fill me-2" style="color:var(--pp-accent);"></i>Payment Mode</span>
                                                        <span class="d-val" id="paymode"></span>
                                                    </div>
                                                    <div class="detail-row">
                                                        <span class="d-key"><i class="bi bi-hash me-2" style="color:var(--pp-accent);"></i>Transaction ID</span>
                                                        <span class="d-val" id="transid"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-8">
                                                <div class="receipt-card">
                                                    <div class="section-title">Payment Receipt / Slip</div>
                                                    <div id="paymentSlipContainer"></div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Credit note used on this payment: shown only when one was applied -->
                                        <div id="cnCheckPanel" class="details-card mt-3" style="display:none;">
                                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                                <div class="section-title mb-0"><i class="bi bi-ticket-perforated me-1"></i> Credit Note Applied</div>
                                                <div class="d-flex align-items-center gap-2">
                                                    <span id="cnCheckBadge" class="badge rounded-pill text-bg-secondary">Not verified yet</span>
                                                    <button type="button" id="cnVerifyBtn" class="pp-btn pp-btn-ghost" style="border:1px solid var(--pp-border) !important;">
                                                        <i class="bi bi-shield-check"></i> Verify credit note
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="row g-2 small" id="cnCheckRows"></div>
                                            <div id="cnCheckResult" class="mt-2" style="font-size:.82rem;"></div>
                                            <label id="cnManualWrap" class="mt-2 small" style="display:none;cursor:pointer;">
                                                <input type="checkbox" id="cnManualOk" class="form-check-input me-1">
                                                I have checked this credit note manually and it is valid.
                                            </label>
                                        </div>

                                        <!-- Action Bar -->
                                        <div class="action-bar">
                                            <div class="warning-note">
                                                <i class="bi bi-exclamation-triangle-fill"></i>
                                                Double-check all details before verifying. This action cannot be undone.
                                            </div>

                                            <!-- Hidden forms for submission -->
                                            <form method="post" id="payform" action="<?=site_url($formAction)?>" enctype="multipart/form-data" class="<?= $isStageB ? 'w-100' : 'd-inline' ?>" data-payment-processing="<?= $isStageB ? 'Confirming receipt and approving payment…' : 'Verifying payment details…' ?>">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="id" id="id" value="">
                                                <input type="hidden" name="sale_id" id="sale_id" value="">
                                                <input type="hidden" name="prid" id="prid" value="">
                                                <input type="hidden" name="units" id="units" value="">
                                                <?php if ($isStageB): ?>
                                                <!-- Credit-note payments have no bank receipt; shown instead of the picker -->
                                                <div id="creditNoteNote" style="display:none; width:100%; background:#fdeee9; border:1px solid #fbd5cb; color:#d94a2b; border-radius:var(--pp-radius-sm); padding:12px 14px; margin-bottom:12px; font-size:.82rem;">
                                                    <i class="bi bi-ticket-perforated me-1"></i> This is a <strong>credit-note (coupon) payment</strong> — there is no bank receipt to confirm. Approve to finalise it.
                                                </div>
                                                <!-- Stage B: maker-checker recap + bank reconciliation picker -->
                                                <div id="bankPickerBlock" style="width:100%; background:#fff; border:1px solid var(--pp-border); border-radius:var(--pp-radius-sm); padding:12px 14px; margin-bottom:12px;">
                                                    <div style="font-size:.72rem; text-transform:uppercase; letter-spacing:.06em; font-weight:700; color:var(--pp-text-secondary); margin-bottom:8px;">
                                                        <i class="bi bi-diagram-2 me-1"></i> Maker–Checker
                                                    </div>
                                                    <div style="font-size:.82rem; margin-bottom:12px;">
                                                        Details verified by <strong id="va-name">—</strong> on <strong id="va-at">—</strong>.
                                                        Confirm the money was received in the company bank account below to finalise this payment.
                                                    </div>
                                                    <label for="bank_account_id" style="font-size:.8rem; font-weight:600; display:block; margin-bottom:4px;">
                                                        Company Bank Account (money received in) <span style="color:var(--pp-danger);">*</span>
                                                    </label>
                                                    <?php if (empty($bankAccounts)): ?>
                                                    <div class="alert alert-warning" role="alert">
                                                        No company bank accounts have been added yet.
                                                        <?php if (strtolower((string) session()->get('role_name')) === 'admin'): ?>
                                                            <a href="<?= site_url('settings/companysettings#company-bank-accounts') ?>" class="alert-link">Add a company bank account</a>,
                                                        <?php else: ?>
                                                            Ask the admin to add a company bank account,
                                                        <?php endif; ?>
                                                        then return here and refresh this page to confirm receipt.
                                                    </div>
                                                    <?php endif; ?>
                                                    <select name="bank_account_id" id="bank_account_id" class="form-select" required <?= empty($bankAccounts) ? 'disabled' : '' ?>>
                                                        <option value="">— Select bank account —</option>
                                                        <?php foreach ($bankAccounts as $ba): ?>
                                                            <option value="<?= (int) $ba['id'] ?>"><?= esc($ba['bank_name'] . ' — A/C ' . $ba['account_no'] . ($ba['is_active'] ? '  (Active)' : '')) ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <?php endif; ?>
                                                <button type="submit" id="confirmPaymentButton" class="pp-btn pp-btn-success" <?= $isStageB && empty($bankAccounts) ? 'disabled' : '' ?>>
                                                    <i class="bi bi-check-circle-fill"></i> <?= $isStageB ? 'Confirm Receipt & Approve' : 'Verify Details' ?>
                                                </button>
                                            </form>

                                            <form method="post" id="partpayform" action="<?=site_url("payments/markpartpayment")?>" enctype="multipart/form-data" class="d-inline">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="pid" id="pid" value="">
                                                <input type="hidden" name="amount" id="amount" value="">
                                                <input type="hidden" name="unit" id="unit" value="">
                                                <input type="hidden" name="proid" id="proid" value="">
                                                <input type="hidden" name="partpic" id="partpic" value="">
                                            </form>

                                            <input type="hidden" name="pypic" id="pypic" value="">
                                            <button type="button" class="pp-btn pp-btn-outline-danger" id="openRejectionModal">
                                                <i class="bi bi-x-circle-fill"></i> Reject Payment
                                            </button>
                                            <button type="button" class="pp-btn pp-btn-ghost" id="openCorrectAmount"
                                                    style="border:1px solid var(--pp-border) !important;">
                                                <i class="bi bi-pencil-square"></i> Amount received differs
                                            </button>
                                        </div>

                                        <!-- ── Correct the amount actually received ──────────────────
                                             The row carries what the member DECLARED on the purchase
                                             form. Only the bank knows what arrived, and it differs in
                                             both directions — an underpayment, or several transfers
                                             adding up to more than the declared figure. Correcting it
                                             here, before approval, is what keeps the commission chain
                                             paying on money that exists. -->
                                        <div id="correctAmountPanel" class="d-none" style="margin-top:14px;">
                                            <form method="post" action="<?= site_url('payments/correctamount') ?>"
                                                  enctype="multipart/form-data" data-payment-processing="Saving the corrected payment amount…">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="pyid" id="correct_pyid" value="">

                                                <div class="alert alert-warning" style="font-size:.85rem;">
                                                    <strong>Record what actually reached the bank.</strong>
                                                    The payment returns to Stage A afterwards, so both checks run
                                                    against the corrected figure. Only possible before final approval —
                                                    once approved, the commission chain has already paid out on it.
                                                </div>

                                                <div class="row g-2">
                                                    <div class="col-md-4">
                                                        <label class="form-label" style="font-size:.8rem;font-weight:600;">
                                                            Amount actually received <span class="text-danger">*</span>
                                                        </label>
                                                        <input type="number" step="0.01" min="0.01" name="actual_amount"
                                                               id="correct_amount" class="form-control" required>
                                                        <div class="form-text" id="correct_declared"></div>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <label class="form-label" style="font-size:.8rem;font-weight:600;">
                                                            Reason <span class="text-danger">*</span>
                                                        </label>
                                                        <input type="text" name="correction_reason" class="form-control"
                                                               maxlength="255" required
                                                               placeholder="e.g. paid in two transfers, 50,000 + 50,000 — combined slip attached">
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="form-label" style="font-size:.8rem;font-weight:600;">
                                                            Replacement receipt <span class="text-muted">(optional)</span>
                                                        </label>
                                                        <input type="file" name="receipt_file" class="form-control"
                                                               accept="image/*,application/pdf">
                                                        <div class="form-text">
                                                            One file covering every transfer. It replaces the receipt on
                                                            this payment; the previous one is not kept, so combine them
                                                            before uploading.
                                                        </div>
                                                    </div>
                                                    <div class="col-12 mt-2">
                                                        <button type="submit" class="pp-btn pp-btn-primary">
                                                            <i class="bi bi-check2-circle"></i> Save corrected amount
                                                        </button>
                                                        <button type="button" class="pp-btn pp-btn-ghost" id="cancelCorrectAmount"
                                                                style="border:1px solid var(--pp-border) !important;">Cancel</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>

                                    </div><!-- /modal-body -->
                                </div>
                            </div>
                        </div>
                        
                    <?php }?> 

                </div> <!-- container -->

            </div> <!-- content -->

            <!-- Footer -->
            <?= view('layouts/adminfooter.php') ?>

        </div>

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->
        
        <!-- ── Rejection Modal ── -->
        <div class="modal fade pp-modal modal-reject" id="rejectionModal" tabindex="-1" aria-labelledby="rejectionModalLabel" aria-hidden="true" style="z-index: 1062 !important;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form id="rejection-form" action="<?= base_url('payments/markbogus') ?>" method="post" data-payment-processing="Recording payment rejection…">
                        <?= csrf_field() ?>
                        <input type="hidden" name="pyid" id="pyid" value="">
                        <input type="hidden" name="pypic_reject" id="pypic_reject" value="">

                        <div class="modal-header">
                            <div>
                                <div class="modal-title-sub" style="font-size:0.7rem;text-transform:uppercase;letter-spacing:0.1em;margin-bottom:2px;">Payment Action</div>
                                <h5 class="modal-title mb-0" id="rejectionModalLabel">
                                    <i class="bi bi-x-circle-fill me-2 opacity-75"></i>Reject Payment
                                </h5>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body">

                            <!-- Payment Context Summary -->
                            <div class="reject-context-card">
                                <div class="rc-label"><i class="bi bi-receipt me-1"></i>Payment Being Rejected</div>
                                <div class="rc-grid">
                                    <div class="rc-item">
                                        <span class="rc-key">User</span>
                                        <span class="rc-val" id="rej-username">—</span>
                                    </div>
                                    <div class="rc-item">
                                        <span class="rc-key">Amount Paid</span>
                                        <span class="rc-val" style="color:var(--pp-danger);" id="rej-amount">—</span>
                                    </div>
                                    <div class="rc-item">
                                        <span class="rc-key">Payment Mode</span>
                                        <span class="rc-val" id="rej-mode">—</span>
                                    </div>
                                    <div class="rc-item">
                                        <span class="rc-key">Transaction ID</span>
                                        <span class="rc-val" id="rej-transid">—</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Reason Input (Connects with your DB column!) -->
                            <div style="font-size: .8rem; font-weight: 700; color: #b23a57; text-transform: uppercase; letter-spacing: .06em; margin-bottom: 6px; display: flex; align-items: center; gap: 6px;">
                                <i class="bi bi-pencil-square"></i> Reason for Rejection
                            </div>
                            <textarea
                                required
                                class="reject-textarea"
                                id="rejection_reason"
                                name="rejection_reason"
                                placeholder="Describe why this payment is being rejected (e.g. incorrect amount, fake receipt, wrong transaction ID...)"
                                rows="4"
                            ></textarea>
                            <div style="font-size:0.75rem;color:var(--pp-text-muted);margin-top:6px;">
                                <i class="bi bi-info-circle-fill me-1"></i>This reason will be recorded and may be communicated to the user.
                            </div>

                        </div>

                        <div class="modal-footer justify-content-between">
                            <button type="button" class="pp-btn pp-btn-ghost" data-bs-dismiss="modal" style="background:#fff !important; border:1px solid var(--pp-border) !important;">
                                <i class="bi bi-arrow-left"></i> Go Back
                            </button>
                            <button type="submit" class="pp-btn pp-btn-outline-danger" style="background:var(--pp-danger) !important; color:#fff !important;">
                                <i class="bi bi-x-circle-fill"></i> Confirm Rejection
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>

    </div>
    <!-- END wrapper -->

    <?= view('layouts/offcanvas'); ?>

    <!-- Vendor js -->
    <script src="<?=site_url("assets/js/vendor.min.js")?>"></script>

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
    
    <script src="<?=site_url('assets/libs/select2/js/select2.min.js') ?>"></script>
    <script src="<?=site_url('assets/libs/multiselect/js/jquery.multi-select.js') ?>"></script>

    <!-- App js -->
    <script src="<?=site_url("assets/js/app.js?v=20261026")?>"></script>
    
    <script>
        "use strict";
        
        let paymentModelInstance;
        let rejectionModalInstance;

        document.addEventListener('DOMContentLoaded', function() {
            paymentModelInstance = new bootstrap.Modal(document.getElementById('paymentModel'), {
                backdrop: 'static',
                keyboard: false
            });
            rejectionModalInstance = new bootstrap.Modal(document.getElementById('rejectionModal'));

            document.getElementById('openRejectionModal').addEventListener('click', function() {
                rejectionModalInstance.show();
            });
            
            // Tooltips
            const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
            const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl))
        });

        var table = $('#receivedTable').DataTable({
            "autoWidth": false,
            "lengthMenu": [ [25, 50, 100, -1], [25, 50, 100, "All"] ],
            "pageLength": 25,
            "processing": true,
            "responsive": true,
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
            columnDefs: [
                { "orderable": false, "targets": 1 } // Options column
            ],
            language: {
                emptyTable: "No new payments received.",
                zeroRecords: "No matching records found."
            }
        });

        // Do not force a full-page reload while Accounts is working. A reload
        // every 20 seconds was closing active work and interrupting approval
        // forms. The queue updates normally after an Accounts action or when
        // the user chooses to navigate/refresh it.

        function showPayment(){
            const clickedButton = event.target.closest('.action-button');

            if (clickedButton) {
                const dataId = clickedButton.getAttribute('data-id');
                const dataBi = clickedButton.getAttribute('data-bi');

                // Stage B only: show who/when did the Stage A details verification.
                const vaNameEl = document.getElementById('va-name');
                const vaAtEl   = document.getElementById('va-at');
                if (vaNameEl) vaNameEl.textContent = clickedButton.getAttribute('data-va-name') || '—';
                if (vaAtEl)   vaAtEl.textContent   = clickedButton.getAttribute('data-va-at') || '—';

                // Stage B: a credit-note (coupon) payment has no bank receipt —
                // hide the bank picker and drop its 'required' so it can be approved.
                const isCreditNote = clickedButton.getAttribute('data-credit-note') === '1';
                const bankBlock  = document.getElementById('bankPickerBlock');
                const bankSelect = document.getElementById('bank_account_id');
                const cnNote     = document.getElementById('creditNoteNote');
                if (bankBlock)  bankBlock.style.display  = isCreditNote ? 'none' : '';
                if (cnNote)     cnNote.style.display     = isCreditNote ? '' : 'none';
                if (bankSelect) { bankSelect.required = !isCreditNote; if (isCreditNote) bankSelect.value = ''; }
                const confirmButton = document.getElementById('confirmPaymentButton');
                if (confirmButton && bankSelect) {
                    const noBankAccounts = bankSelect.options.length <= 1;
                    bankSelect.disabled = isCreditNote || noBankAccounts;
                    confirmButton.disabled = !isCreditNote && noBankAccounts;
                }

                const apiUrl = '<?= site_url('payments/getpaydetails') ?>' + '/' + dataId;
                
                $.ajax({
                    url: apiUrl,
                    method: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        // A broker registration fee belongs to NO project, so
                        // project_name comes back null. Printing it raw put the
                        // literal text "null" (or "Broker null") in the modal
                        // header of the very payment this queue exists to verify.
                        var projectName = response.response.payments.project_name
                            || 'Registration — no project';

                        if (response.bi.bi == "Investor"){
                            document.getElementById('username').innerHTML = response.response.payments.first_name +' '+response.response.payments.last_name;
                            document.getElementById('project').innerHTML = projectName;
                        } else {
                            document.getElementById('username').innerHTML = response.response.payments.first_name +' '+response.response.payments.last_name;
                            document.getElementById('project').innerHTML = "Broker " + projectName;
                        }
                        
                        document.getElementById('id').value = response.response.payments.id; 
                        document.getElementById('pid').value = response.response.payments.id;
                        document.getElementById('pyid').value = response.response.payments.id;
                        document.getElementById('units').value = response.response.payments.sold_units;
                        document.getElementById('unit').value = response.response.payments.sold_units;
                        document.getElementById('prid').value = response.response.payments.project_id;
                        document.getElementById('sale_id').value = response.response.payments.sale_id;
                        document.getElementById('paydate').innerHTML = response.response.payments.payment_date;
                        document.getElementById('paymode').innerHTML = response.response.payments.payment_method;
                        document.getElementById('transid').innerHTML = response.response.payments.transaction_id;
                        document.getElementById('splan').innerHTML = response.response.payments.broinv;
                        
                        // Populate rejection modal context card
                        document.getElementById('rej-username').textContent  = response.response.payments.first_name + ' ' + response.response.payments.last_name;
                        document.getElementById('rej-amount').textContent    = '₹' + parseFloat(response.response.payments.amount_paid).toLocaleString('en-IN', {minimumFractionDigits: 2});
                        document.getElementById('rej-mode').textContent      = response.response.payments.payment_method;
                        document.getElementById('rej-transid').textContent   = response.response.payments.transaction_id;
                        
                        // The server resolves this: payment_pic has been written
                        // in three different shapes over time, and one of them
                        // was ambiguous about where the file actually landed.
                        // receiptUrl() checks the disk and returns a URL that
                        // works, plus whether the file is really there — the
                        // browser can only ever report "broken image".
                        const picUrl = response.response.payments.payment_pic_url
                            || ('<?= base_url() ?>' + (response.response.payments.payment_pic || ''));

                        document.getElementById('pypic').value = picUrl;
                        renderCreditNoteCheck(response.response.payments);

                        // Prime the correction panel from the row on screen, so
                        // the verifier can see the declared figure they are
                        // overriding rather than typing blind.
                        const cAmt = document.getElementById('correct_amount');
                        const cId  = document.getElementById('correct_pyid');
                        const cDec = document.getElementById('correct_declared');
                        if (cId)  { cId.value  = response.response.payments.id; }
                        if (cAmt) { cAmt.value = response.response.payments.amount_paid; }
                        if (cDec) {
                            cDec.textContent = 'Declared on the form: ₹'
                                + parseFloat(response.response.payments.amount_paid)
                                    .toLocaleString('en-IN', {minimumFractionDigits: 2})
                                + '  ·  billed ₹'
                                + parseFloat(response.response.payments.amount_billed)
                                    .toLocaleString('en-IN', {minimumFractionDigits: 2});
                        }
                        const cPanel = document.getElementById('correctAmountPanel');
                        if (cPanel) { cPanel.classList.add('d-none'); }
                        document.getElementById('pypic_reject').value = picUrl; // for rejection form

                        // Render image or PDF based on file extension
                        // Secure receipts intentionally use a URL such as
                        // /secure/receipt/123, which has no .pdf suffix. Use
                        // the stored filename to decide how to render it.
                        const storedReceipt = response.response.payments.payment_pic || picUrl || '';
                        const ext = storedReceipt.split('.').pop().toLowerCase();
                        const slipContainer = document.getElementById('paymentSlipContainer');
                        // Shown only if the browser cannot actually fetch the file.
                        // picExists is the server's opinion and it is NOT the
                        // decider: PHP's view of the filesystem is not always the
                        // web server's, and a server "missing" has been observed
                        // for a file the browser fetched without trouble. So the
                        // image is always attempted, and this replaces it only on
                        // a real load failure.
                        const gatewayPlaceholder = response.response.payments.payment_pic_placeholder
                            || /(^|\/)pg_(pending|auto_confirmed)\.(png|jpg|jpeg)$/i.test(response.response.payments.payment_pic || '');
                        // Gateway payments (including UPI selected inside Razorpay)
                        // do not have a customer-uploaded bank slip. The old UI
                        // rendered that as a missing receipt, even though we do
                        // have the authoritative gateway transaction record. Show
                        // a generated receipt instead, so Accounts can review the
                        // payment without mistaking a gateway payment for an
                        // incomplete bank-transfer submission.
                        const receiptValue = (value) => String(value ?? '—')
                            .replace(/&/g, '&amp;').replace(/</g, '&lt;')
                            .replace(/>/g, '&gt;').replace(/"/g, '&quot;');
                        const paidAmount = Number(response.response.payments.amount_paid || 0)
                            .toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                        const gatewayReceiptHtml = `
                            <div class="border rounded-3 p-3" style="background:linear-gradient(135deg,#f0fdf8,#fdeee9);border-color:#bfe6da !important;">
                                <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-3">
                                    <strong class="text-success"><i class="bi bi-patch-check-fill me-1"></i> Gateway Payment Receipt</strong>
                                    <span class="badge text-bg-success">Transaction recorded</span>
                                </div>
                                <div class="small text-muted mb-2">This receipt is generated from the confirmed online-gateway transaction. No manual upload is required for this payment method.</div>
                                <div class="row g-2 small">
                                    <div class="col-6 text-muted">Transaction ID</div><div class="col-6 text-end fw-semibold text-break">${receiptValue(response.response.payments.transaction_id)}</div>
                                    <div class="col-6 text-muted">Payment mode</div><div class="col-6 text-end fw-semibold">${receiptValue(response.response.payments.payment_method)}</div>
                                    <div class="col-6 text-muted">Payment date</div><div class="col-6 text-end fw-semibold">${receiptValue(response.response.payments.payment_date)}</div>
                                    <div class="col-6 text-muted">Amount received</div><div class="col-6 text-end fw-bold text-success">₹${paidAmount}</div>
                                    <div class="col-6 text-muted">Sale ID</div><div class="col-6 text-end fw-semibold">${receiptValue(response.response.payments.sale_id)}</div>
                                </div>
                            </div>`;
                        const missingHtml = `
                            <div class="alert alert-warning mb-0">
                                <strong><i class="bi bi-exclamation-triangle me-1"></i>${gatewayPlaceholder ? 'No uploaded receipt for this gateway payment.' : 'Receipt file could not be loaded.'}</strong>
                                <div class="mt-1" style="font-size:.8rem;">
                                    ${gatewayPlaceholder
                                        ? 'This payment was completed through the online gateway. Verify the gateway transaction ID and payment status.'
                                        : 'The payment record points at <code>' + (response.response.payments.payment_pic || '(nothing)') + '</code>, but it could not be retrieved. Ask the member to re-upload the receipt.'}
                                </div>
                            </div>`;

                        if (gatewayPlaceholder) {
                            slipContainer.innerHTML = gatewayReceiptHtml;
                        } else if (!picUrl || picUrl.slice(-1) === '/') {
                            // Nothing was ever stored — no request worth making.
                            slipContainer.innerHTML = missingHtml;
                        } else if (ext === 'pdf') {
                            slipContainer.innerHTML = `
                                <iframe src="${picUrl}"></iframe>
                                <div class="mt-2 text-end">
                                    <a href="${picUrl}" target="_blank" class="pp-btn pp-btn-ghost" style="border:1px solid var(--pp-border) !important;">
                                        <i class="bi bi-box-arrow-up-right me-1"></i> Open PDF
                                    </a>
                                </div>`;
                        } else {
                            slipContainer.innerHTML = `<img src="${picUrl}" alt="Payment receipt">`;
                            // The browser decides. If the fetch fails, swap the
                            // broken-image icon for something that says what is
                            // wrong and what to do about it.
                            const slipImg = slipContainer.querySelector('img');
                            if (slipImg) {
                                slipImg.addEventListener('error', function () {
                                    slipContainer.innerHTML = missingHtml;
                                });
                            }
                        }

                        const originalPaid = parseFloat(response.response.payments.amount_paid) || 0;
                        // A unit purchase never changes a Broker into an
                        // Investor, so show only the amount actually paid.
                        document.getElementById('samt').innerHTML = originalPaid.toLocaleString('en-IN', {minimumFractionDigits: 2});

                        paymentModelInstance.show();

                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                        alert('Payment Data Error. Try Again Later!')
                    }
                });
            }
        }

        // ── Credit note check ────────────────────────────────────────────────
        // A payment that used a credit note cannot be verified until the note
        // has been checked against Credit Notes (the coupons admin issued).
        function cnEsc(v){ return String(v == null ? '—' : v).replace(/[&<>"]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c])); }
        function cnINR(n){ return '₹' + Number(n || 0).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2}); }
        function cnSetLock(locked){
            const btn = document.getElementById('confirmPaymentButton');
            if (!btn) return;
            if (locked) {
                if (btn.dataset.cnBase === undefined) btn.dataset.cnBase = btn.disabled ? '1' : '0';
                btn.disabled = true;
                btn.dataset.cnLocked = '1';
                btn.title = 'Verify the credit note first';
            } else {
                btn.dataset.cnLocked = '0';
                btn.disabled = btn.dataset.cnBase === '1';
                btn.title = '';
                delete btn.dataset.cnBase;
            }
        }
        function cnPaint(c){
            const rows = document.getElementById('cnCheckRows');
            const kv = (k, v) => '<div class="col-6 col-md-3 text-muted">' + k + '</div><div class="col-6 col-md-3 fw-semibold text-break">' + v + '</div>';
            rows.innerHTML = kv('Code', cnEsc(c.code || '—'))
                + kv('Issued to', cnEsc(c.owner || '—'))
                + kv('Note value', c.found ? cnINR(c.value) : '—')
                + kv('Applied on this payment', cnINR(c.applied))
                + kv('Valid for', cnEsc(c.project || '—'))
                + kv('Usage', cnEsc(c.used || '—'))
                + kv('Expires', cnEsc(c.expires_at ? String(c.expires_at).slice(0, 10) : 'No expiry'))
                + kv('Identified', cnEsc(c.matched_by || '—'));
        }
        function renderCreditNoteCheck(p){
            const panel = document.getElementById('cnCheckPanel');
            const badge = document.getElementById('cnCheckBadge');
            const res   = document.getElementById('cnCheckResult');
            const manW  = document.getElementById('cnManualWrap');
            const manC  = document.getElementById('cnManualOk');
            const vbtn  = document.getElementById('cnVerifyBtn');
            if (!panel) return;
            const c = p && p.credit_note;
            if (!c) { panel.style.display = 'none'; cnSetLock(false); return; }
            panel.style.display = '';
            cnPaint(c);
            badge.className = 'badge rounded-pill text-bg-secondary'; badge.textContent = 'Not verified yet';
            res.innerHTML = ''; manW.style.display = 'none'; manC.checked = false;
            cnSetLock(true);
            manC.onchange = function(){ cnSetLock(!manC.checked); };
            vbtn.onclick = function(){
                vbtn.disabled = true;
                const orig = vbtn.innerHTML;
                vbtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Checking…';
                fetch('<?= site_url('payments/verifycreditnote') ?>/' + encodeURIComponent(p.id), {credentials: 'same-origin', headers: {'X-Requested-With': 'XMLHttpRequest'}})
                    .then(r => r.json())
                    .then(d => {
                        const chk = d && d.check;
                        if (!chk) { res.innerHTML = '<span class="text-danger">' + cnEsc((d && d.message) || 'Could not check the credit note.') + '</span>'; return; }
                        cnPaint(chk);
                        if (chk.ok) {
                            badge.className = 'badge rounded-pill text-bg-success'; badge.textContent = 'Verified — valid';
                            res.innerHTML = '<span class="text-success"><i class="bi bi-check-circle-fill"></i> Credit note ' + cnEsc(chk.code) + ' matches Credit Notes: issued to this member, correct amount, within its limits.</span>';
                            manW.style.display = 'none';
                            cnSetLock(false);
                            if (window.gsAlert) gsAlert('Credit note ' + chk.code + ' verified.', 'success');
                        } else {
                            badge.className = 'badge rounded-pill text-bg-danger'; badge.textContent = 'Problem found';
                            res.innerHTML = '<div class="text-danger"><i class="bi bi-exclamation-octagon-fill"></i> ' + chk.issues.map(cnEsc).join('<br>') + '</div>'
                                + '<div class="text-muted mt-1">Reject the payment, use “Amount received differs”, or confirm manually below if you have checked it.</div>';
                            manW.style.display = '';
                            cnSetLock(true);
                            if (window.gsAlert) gsAlert('Credit note check found a problem.', 'danger');
                        }
                    })
                    .catch(() => { res.innerHTML = '<span class="text-danger">Network error. Try again.</span>'; })
                    .finally(() => { vbtn.disabled = false; vbtn.innerHTML = orig; });
            };
        }
        // Belt and braces: never submit a credit-note payment that is still locked.
        document.addEventListener('submit', function (e) {
            if (e.target && e.target.id === 'payform') {
                const btn = document.getElementById('confirmPaymentButton');
                if (btn && btn.dataset.cnLocked === '1') {
                    e.preventDefault(); e.stopImmediatePropagation();
                    if (window.gsAlert) gsAlert('Verify the credit note before verifying this payment.', 'warning');
                }
            }
        }, true);

    </script>

<script>
// Correction panel toggle. Delegated from document because the modal contents
// are re-rendered on every open — a listener bound to the button itself would
// work exactly once.
document.addEventListener('click', function (e) {
    const open   = e.target.closest('#openCorrectAmount');
    const cancel = e.target.closest('#cancelCorrectAmount');
    const panel  = document.getElementById('correctAmountPanel');
    if (!panel) return;

    if (open)   { panel.classList.remove('d-none'); panel.scrollIntoView({behavior:'smooth', block:'nearest'}); }
    if (cancel) { panel.classList.add('d-none'); }
});
</script>
<script>
// Payment actions can take a few seconds while the receipt, ledger and income
// records are updated. Make that work visible and prevent duplicate submits.
document.addEventListener('submit', function (event) {
    const form = event.target.closest('form[data-payment-processing]');
    if (!form || !form.checkValidity()) return;

    const overlay = document.getElementById('paymentProcessingOverlay');
    const title = document.getElementById('paymentProcessingTitle');
    if (!overlay || overlay.classList.contains('is-visible')) return;

    title.textContent = form.dataset.paymentProcessing || 'Processing payment…';
    overlay.classList.add('is-visible');
    overlay.setAttribute('aria-hidden', 'false');
    form.querySelectorAll('button[type="submit"]').forEach(function (button) {
        button.disabled = true;
        button.innerHTML = '<span class="spinner-border spinner-border-sm" role="presentation"></span> Processing…';
    });
});
</script>
</body>
</html>
