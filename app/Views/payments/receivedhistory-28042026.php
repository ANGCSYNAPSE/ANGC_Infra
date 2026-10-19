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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Premium Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Config js -->
    <script src="<?= base_url('assets/js/config.js');?>"></script>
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
        .dataTables_wrapper .dataTables_filter input:focus { border-color: var(--pp-accent) !important; box-shadow: 0 0 0 3px rgba(59,91,219,.12) !important; }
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
        .pp-modal .form-control:focus { border-color: var(--pp-accent) !important; box-shadow: 0 0 0 3px rgba(59,91,219,.12) !important; outline: none !important; }
        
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
                        <h1>All Received Payment Details</h1>
                        <div class="pp-breadcrumb">
                            <a href="javascript:void(0);">GSIPL</a>
                            <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                            <a href="javascript:void(0);">Pages</a>
                            <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                            <span>All Payment Received</span>
                        </div>
                    </div>
                </div>
                
                <?php 
                    $uv = esc(session()->get('verified'));
                    $uarray = [4,8];
                    if (in_array($uv, $uarray)) { ?>

                        <!-- Main Table Card -->
                        <div class="pp-card">
                            <div class="pp-card-header">
                                <div class="pp-card-title">
                                    <div class="pp-card-title-icon"><i class="bi bi-receipt"></i></div>
                                    View All Received Payments
                                </div>
                            </div>
                            <div class="pp-card-body">
                                <?= csrf_field() ?>
                                <table id="receivedTable" class="table dt-responsive nowrap w-100">
                                    <thead>
                                        <tr>
                                            <th>Sale ID</th>
                                            <th>Options</th>
                                            <th>Broker / Investor</th>
                                            <th>Name</th>
                                            <th>Units Sold</th>
                                            <th>Date</th>
                                            <th>Amount Billed</th>
                                            <th>TDS (%)</th>
                                            <th>Paid</th>
                                            <th>Balance</th>
                                            <th>Method</th>
                                            <th>Trans Id / Credit Note</th>
                                            <th>User ID Code</th>
                                            <th>User Email</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($payments as $payment){
                                            
                                            // Avatar Generation
                                            $fullName = htmlspecialchars($payment['first_name'].' '.$payment['last_name']);
                                            $parts    = explode(' ', trim($fullName));
                                            $initials = strtoupper(substr($parts[0] ?? '', 0, 1) . substr($parts[1] ?? '', 0, 1));
                                            $palette  = ['#3b5bdb','#7c3aed','#0984e3','#0a9e6e','#d48806'];
                                            $color    = $palette[ord($initials[0] ?? 'A') % count($palette)];
                                            
                                            $userCellHTML = '
                                                <div class="pp-user-cell">
                                                    <div class="pp-avatar" style="background:linear-gradient(135deg,' . $color . ',' . $color . 'cc);">' . $initials . '</div>
                                                    <span class="pp-user-name">' . $fullName . '</span>
                                                </div>';

                                            // Options Actions Logic
                                            if ($payment['status'] == 'Rejected') {
                                                $statusDot = '<span class="pp-status-dot rejected" title="Rejected"></span>';
                                                $primaryActionBtn = '<button class="pp-btn-action view-rejection-btn" style="background:var(--pp-danger-bg); color:var(--pp-danger); border-color:#fca5a5;" data-reason="'.htmlspecialchars($payment['notes'] ?? 'No rejection reason provided.').'" data-payment-id="'.esc($payment['id']).'" data-bs-toggle="tooltip" title="View Rejection Reason"><i class="bi bi-info-circle-fill"></i></button>';
                                            } else {
                                                $statusDot = '<span class="pp-status-dot approved" title="Approved"></span>';
                                                $primaryActionBtn = '<button class="pp-btn-action edit view-incomes-btn" data-payment-id="'.$payment['id'].'" data-sale-id="'.esc($payment['sale_id']).'" data-bs-toggle="tooltip" title="View Commission Details"><i class="bi bi-view-list"></i></button>';
                                            }

                                            // Normalise stored path — strip any leading public/ prefix(es)
                                            // so base_url() works on both local (/public/ in URL) and live environments.
                                            $rawPath  = $payment['payment_pic'] ?? '';
                                            $normPath = preg_replace('#^(public/)+#', '', $rawPath);
                                            $publicPath = 'public/' . ltrim($normPath, '/');

                                            $isCoupon      = ($payment['is_coupon'] ?? '0') == '1';
                                            $isPlaceholder = ($normPath === 'uploads/receipt_123.jpg' || empty($normPath));

                                            if ($isCoupon || $isPlaceholder) {
                                                $receiptBtn = '<button type="button" class="pp-btn-action view-receipt-btn"
                                                    style="color:#00b894;border-color:#b2dfdb;background:#e8f8f5;"
                                                    data-receipt-type="coupon"
                                                    data-sale-id="'       . esc($payment['sale_id'])                               . '"
                                                    data-coupon-code="'   . esc($payment['transaction_id'])                        . '"
                                                    data-amount-billed="' . esc($payment['amount_billed'])                         . '"
                                                    data-coupon-amount="' . esc($payment['coupon_applied_amount'] ?? '0')          . '"
                                                    data-tds-amount="'    . esc($payment['tds_amount'] ?? '0')                     . '"
                                                    data-tds-pct="'       . esc($payment['tds_percentage'] ?? '0')                 . '"
                                                    data-balance="'       . esc($payment['balance'])                               . '"
                                                    data-name="'          . esc($payment['first_name'].' '.$payment['last_name'])  . '"
                                                    data-date="'          . esc(date('d M Y', strtotime($payment['payment_date']))). '"
                                                    data-bi="'            . esc($payment['broker_investor'])                       . '"
                                                    data-bs-toggle="tooltip" title="View Credit Note">
                                                    <i class="bi bi-ticket-perforated-fill"></i>
                                                </button>';
                                            } elseif (!empty($rawPath)) {
                                                $receiptUrl   = base_url($rawPath);
                                                $fallbackUrl  = base_url($normPath);
                                                $publicUrl    = base_url($publicPath);
                                                
                                                $isPdf        = strtolower(pathinfo($rawPath, PATHINFO_EXTENSION)) === 'pdf';
                                                $receiptIcon  = $isPdf ? 'bi-file-earmark-pdf-fill' : 'bi-image-fill';
                                                $receiptStyle = $isPdf ? 'color:#e17055;border-color:#fbd3c8;background:#fff5f3;' : 'color:#6c5ce7;border-color:#d9d3f9;background:#f5f3ff;';
                                                $receiptBtn   = '<button type="button" class="pp-btn-action view-receipt-btn" style="'.$receiptStyle.'"
                                                    data-receipt-type="file"
                                                    data-receipt-url="'.esc($receiptUrl).'"
                                                    data-fallback-url="'.esc($fallbackUrl).'"
                                                    data-public-url="'.esc($publicUrl).'"
                                                    data-is-pdf="'.($isPdf?'1':'0').'"
                                                    data-sale-id="'.esc($payment['sale_id']).'"
                                                    data-bs-toggle="tooltip" title="View Receipt">
                                                    <i class="bi '.$receiptIcon.'"></i>
                                                </button>';
                                            } else {
                                                $receiptBtn = '<button type="button" class="pp-btn-action disabled" style="color:#aab7c9;border-color:#e4e8f0;background:#f0f2f7;" disabled data-bs-toggle="tooltip" title="No receipt"><i class="bi bi-image"></i></button>';
                                            }

                                            if (($payment['tds_status'] ?? 'Pending') === 'Paid') {
                                                $tdsBtn = '<button type="button" class="pp-btn-action tds-paid-view-btn"
                                                    style="background:#e8faf4; color:var(--pp-success); border-color:#a7f3d0;"
                                                    data-sale-id="'.htmlspecialchars($payment['sale_id']).'"
                                                    data-tds-amount="'.htmlspecialchars($payment['tds_amount'] ?? '0').'"
                                                    data-tds-percentage="'.htmlspecialchars($payment['tds_percentage'] ?? '0').'"
                                                    data-challan-no="'.htmlspecialchars($payment['tds_challan_no'] ?? '').'"
                                                    data-payment-date="'.htmlspecialchars($payment['tds_payment_date'] ?? '').'"
                                                    data-bs-toggle="tooltip" title="TDS Paid — View Details">
                                                    <i class="bi bi-patch-check-fill"></i>
                                                </button>';
                                            } else {
                                                $tdsBtn = '<button type="button" class="pp-btn-action tds-btn" onclick="showTdsModal(\''.htmlspecialchars($payment['sale_id']).'\')" data-bs-toggle="tooltip" title="Mark TDS Paid"><i class="bi bi-receipt-cutoff"></i></button>';
                                            }

                                            $options = '<div class="pp-actions">' . $primaryActionBtn . $receiptBtn . $tdsBtn . $statusDot . '</div>';

                                            // Broker/Investor Logic
                                            $biHtml = '<span style="font-weight:600; color:var(--pp-text-primary);">' . htmlspecialchars($payment['broker_investor']) . '</span>';
                                            if ($payment['broker_investor'] === 'Broker' && $payment['sold_units'] > 0) {
                                                $biHtml .= '<br><span class="pp-status-badge warning mt-1" style="font-size:.65rem; padding:2px 6px;" title="Broker paying for unit purchase — reg fee of ₹8,100 adjusted in balance"><i class="bi bi-arrow-up-circle-fill"></i> Upgrade to Inv.</span>';
                                            }

                                            // Balance Logic
                                            $balHtml = '<span class="pp-mobile-mono">₹' . htmlspecialchars($payment['balance']) . '</span>';

                                            // Paid Logic
                                            $basePaid = (float) $payment['amount_paid'];
                                            $displayPaid = $basePaid;
                                            $paidAddon = '';
                                            if ($payment['broker_investor'] === 'Broker' && $payment['sold_units'] > 0) {
                                                $displayPaid = $basePaid + 8100;
                                                $paidAddon = '<br><small style="color:var(--pp-warning); font-weight:700; font-size:.7rem;">Incl. ₹8,100 reg. credit</small>';
                                            }
                                            $paidHtml = '<span class="pp-mobile-mono" style="color:var(--pp-success); font-weight:700;">₹' . number_format($displayPaid, 2, '.', '') . '</span>' . $paidAddon;

                                            // TDS Logic (Matches original receivedhistory logic: amount + percentage)
                                            $tdsHtml = '<span class="pp-mobile-mono" style="color:var(--pp-danger);">- ₹' . htmlspecialchars($payment['tds_amount'] ?? '0') . ' (' . htmlspecialchars($payment['tds_percentage'] ?? '1') . '%)</span>';

                                            echo '<tr>';
                                            echo '<td><span class="pp-doc-mono">' . htmlspecialchars($payment['sale_id']) . '</span></td>';
                                            echo '<td>' . $options . '</td>';
                                            echo '<td>' . $biHtml . '</td>';
                                            echo '<td>' . $userCellHTML . '</td>';
                                            echo '<td><span class="pp-mobile-mono">' . htmlspecialchars($payment['sold_units']) . '</span></td>';
                                            echo '<td><span class="pp-doc-mono">' . date('d-m-Y', strtotime($payment['payment_date'])) . '</span></td>';
                                            echo '<td data-order="' . htmlspecialchars($payment['amount_billed']) . '"><span class="pp-mobile-mono">₹' . htmlspecialchars($payment['amount_billed']) . '</span></td>';
                                            echo '<td>' . $tdsHtml . '</td>';
                                            echo '<td data-order="' . $displayPaid . '">' . $paidHtml . '</td>';
                                            echo '<td data-order="' . htmlspecialchars($payment['balance']) . '">' . $balHtml . '</td>';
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

                        <!-- ── Rejection Reason Modal ── -->
                        <div class="modal fade pp-modal modal-reject" id="rejectionReasonModal" tabindex="-1" aria-labelledby="rejectionReasonModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header" style="background: linear-gradient(135deg, #7f1d1d 0%, #b91c1c 100%);">
                                        <div>
                                            <div class="modal-title-sub" style="font-size:0.7rem;text-transform:uppercase;letter-spacing:0.1em;margin-bottom:2px; color:rgba(255,255,255,0.7);">Payment Rejected</div>
                                            <h5 class="modal-title mb-0" id="rejectionReasonModalLabel" style="color:#fff;">
                                                <i class="bi bi-exclamation-triangle-fill me-2 opacity-75"></i>Rejection Details
                                            </h5>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="filter: invert(1); opacity:0.8;"></button>
                                    </div>
                                    <div class="modal-body" style="background:var(--pp-bg);">
                                        <div style="font-size: .8rem; font-weight: 700; color: #7f1d1d; text-transform: uppercase; letter-spacing: .06em; margin-bottom: 6px; display: flex; align-items: center; gap: 6px;">
                                            <i class="bi bi-card-text"></i> Reason for Rejection
                                        </div>
                                        <div id="rejectionReasonText" style="background: #fff; border: 1px solid #fca5a5; border-radius: var(--pp-radius-sm); padding: 14px 16px; font-size: .95rem; color: var(--pp-text-primary); min-height: 80px; white-space: pre-wrap; box-shadow: var(--pp-shadow-sm);">
                                            <!-- Reason injected here -->
                                        </div>
                                    </div>
                                    <div class="modal-footer justify-content-between" style="background:var(--pp-bg);">
                                        <button type="button" class="pp-btn pp-btn-primary" id="btnSendReminder" data-payment-id="">
                                            <i class="bi bi-envelope-paper-fill"></i> Send Reminder
                                        </button>
                                        <button type="button" class="pp-btn pp-btn-ghost" data-bs-dismiss="modal" style="background:#fff !important; border:1px solid var(--pp-border) !important;">
                                            Close
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ── Incomes Modal ── -->
                        <div class="modal fade pp-modal" id="incomesModal" tabindex="-1" aria-labelledby="incomesModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="incomesModalLabel">
                                            <i class="bi bi-wallet2 me-2" style="color:var(--pp-accent);"></i> Incomes for Sale ID: <span id="modalSaleId" style="font-family:'JetBrains Mono', monospace; color:var(--pp-text-muted);"></span>
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body p-0">
                                        
                                        <!-- Loading Spinner -->
                                        <div id="loadingSpinner" class="text-center py-5 d-none">
                                            <div class="spinner-border text-primary" role="status">
                                                <span class="visually-hidden">Loading...</span>
                                            </div>
                                            <p class="mt-2 text-muted" style="font-weight:500;">Fetching associated incomes...</p>
                                        </div>

                                        <!-- Incomes Table -->
                                        <div class="table-responsive p-0" id="incomesTableContainer">
                                            <table class="table mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>Income ID</th>
                                                        <th>Receiver Name</th>
                                                        <th>Ref Code</th>
                                                        <th>Type</th>
                                                        <th>Amount</th>
                                                        <th>Status</th>
                                                        <th>Created At</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="incomesTableBody">
                                                    <!-- Data injected via AJAX -->
                                                </tbody>
                                            </table>
                                        </div>
                                        
                                        <!-- Empty State -->
                                        <div id="noIncomesMessage" class="text-center py-5 d-none">
                                            <i class="bi bi-inbox text-muted" style="font-size: 3rem; opacity:0.5;"></i>
                                            <h6 class="mt-3 text-muted">No incomes generated for this payment yet.</h6>
                                        </div>

                                    </div>
                                    <div class="modal-footer justify-content-end">
                                        <button type="button" class="pp-btn pp-btn-ghost" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ── TDS Modal ── -->
                        <div class="modal fade pp-modal" id="tdsModal" tabindex="-1" aria-labelledby="tdsModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="<?= base_url('payments/markTdsPaid') ?>" method="post">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="sale_id" id="tds_sale_id" value="">

                                        <div class="modal-header">
                                            <div>
                                                <div style="font-size:0.7rem;text-transform:uppercase;letter-spacing:0.1em;margin-bottom:2px;color:var(--pp-text-muted);">Tax Deducted at Source</div>
                                                <h5 class="modal-title mb-0" id="tdsModalLabel">
                                                    <i class="bi bi-file-earmark-text me-2" style="color:var(--pp-info);"></i>Mark TDS as Paid
                                                </h5>
                                            </div>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>

                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">TDS Challan Number</label>
                                                <input type="text" class="form-control" name="tds_challan_no" placeholder="Enter Challan Number" required>
                                            </div>
                                            <div class="mb-0">
                                                <label class="form-label">TDS Payment Date</label>
                                                <input type="date" class="form-control" name="tds_payment_date" required>
                                            </div>
                                        </div>

                                        <div class="modal-footer justify-content-between">
                                            <button type="button" class="pp-btn pp-btn-ghost" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="pp-btn pp-btn-primary">Save TDS Details</button>
                                        </div>

                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- ── View TDS Details Modal (read-only, for tds_status = Paid) ── -->
                        <div class="modal fade pp-modal" id="tdsDetailsModal" tabindex="-1" aria-labelledby="tdsDetailsModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header" style="background: linear-gradient(135deg, #065f46 0%, #0a9e6e 100%);">
                                        <div>
                                            <div style="font-size:0.7rem;text-transform:uppercase;letter-spacing:0.1em;margin-bottom:2px;color:rgba(255,255,255,0.7);">Tax Deducted at Source</div>
                                            <h5 class="modal-title mb-0" id="tdsDetailsModalLabel" style="color:#fff;">
                                                <i class="bi bi-patch-check-fill me-2 opacity-90"></i>TDS Payment Details
                                            </h5>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="filter: invert(1); opacity:0.8;"></button>
                                    </div>
                                    <div class="modal-body" style="background:var(--pp-bg); padding: 24px !important;">

                                        <!-- Paid Badge -->
                                        <div class="d-flex align-items-center justify-content-center mb-4">
                                            <span style="display:inline-flex; align-items:center; gap:8px; background:#e8faf4; color:var(--pp-success); border:1px solid #a7f3d0; border-radius:20px; padding:7px 18px; font-size:.82rem; font-weight:700;">
                                                <i class="bi bi-patch-check-fill"></i> TDS Deposited &amp; Verified
                                            </span>
                                        </div>

                                        <!-- Details Grid -->
                                        <div style="background:#fff; border:1px solid var(--pp-border); border-radius:var(--pp-radius-sm); overflow:hidden; box-shadow:var(--pp-shadow-sm);">

                                            <div style="display:flex; align-items:center; padding:14px 18px; border-bottom:1px solid var(--pp-border); gap:14px;">
                                                <div style="width:34px;height:34px;border-radius:8px;background:var(--pp-accent-light);color:var(--pp-accent);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                                    <i class="bi bi-tag-fill" style="font-size:.9rem;"></i>
                                                </div>
                                                <div style="flex:1;">
                                                    <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--pp-text-muted);margin-bottom:2px;">Sale ID</div>
                                                    <div id="tdsd_sale_id" style="font-family:'JetBrains Mono',monospace;font-size:.9rem;font-weight:600;color:var(--pp-text-primary);"></div>
                                                </div>
                                            </div>

                                            <div style="display:flex; align-items:center; padding:14px 18px; border-bottom:1px solid var(--pp-border); gap:14px;">
                                                <div style="width:34px;height:34px;border-radius:8px;background:#fdf0f0;color:var(--pp-danger);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                                    <i class="bi bi-percent" style="font-size:.9rem;"></i>
                                                </div>
                                                <div style="flex:1;">
                                                    <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--pp-text-muted);margin-bottom:2px;">TDS Rate &amp; Amount Deducted</div>
                                                    <div style="display:flex; align-items:center; gap:10px;">
                                                        <span id="tdsd_percentage" style="font-family:'JetBrains Mono',monospace;font-size:.85rem;font-weight:600;color:var(--pp-danger);background:#fdf0f0;padding:2px 8px;border-radius:5px;"></span>
                                                        <span style="color:var(--pp-text-muted); font-size:.8rem;">→</span>
                                                        <span id="tdsd_amount" style="font-family:'JetBrains Mono',monospace;font-size:.9rem;font-weight:700;color:var(--pp-danger);"></span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div style="display:flex; align-items:center; padding:14px 18px; border-bottom:1px solid var(--pp-border); gap:14px;">
                                                <div style="width:34px;height:34px;border-radius:8px;background:var(--pp-info-bg);color:var(--pp-info);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                                    <i class="bi bi-receipt-cutoff" style="font-size:.9rem;"></i>
                                                </div>
                                                <div style="flex:1;">
                                                    <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--pp-text-muted);margin-bottom:2px;">Challan Number</div>
                                                    <div id="tdsd_challan" style="font-family:'JetBrains Mono',monospace;font-size:.9rem;font-weight:600;color:var(--pp-text-primary);"></div>
                                                </div>
                                            </div>

                                            <div style="display:flex; align-items:center; padding:14px 18px; gap:14px;">
                                                <div style="width:34px;height:34px;border-radius:8px;background:var(--pp-success-bg);color:var(--pp-success);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                                    <i class="bi bi-calendar2-check-fill" style="font-size:.9rem;"></i>
                                                </div>
                                                <div style="flex:1;">
                                                    <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--pp-text-muted);margin-bottom:2px;">TDS Payment Date</div>
                                                    <div id="tdsd_payment_date" style="font-family:'JetBrains Mono',monospace;font-size:.9rem;font-weight:600;color:var(--pp-text-primary);"></div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="modal-footer justify-content-end" style="background:var(--pp-bg);">
                                        <button type="button" class="pp-btn pp-btn-ghost" data-bs-dismiss="modal" style="background:#fff !important; border:1px solid var(--pp-border) !important;">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ── Payment Receipt / Credit Note Modal ── -->
                        <div class="modal fade pp-modal" id="receiptModal" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                                <div class="modal-content">
                                    <div class="modal-header" id="receiptModalHeader" style="background: linear-gradient(135deg, #4a0e8f 0%, #6c5ce7 100%);">
                                        <div>
                                            <div id="receiptModalSubtitle" style="font-size:.7rem;text-transform:uppercase;letter-spacing:.1em;margin-bottom:2px;color:rgba(255,255,255,.7);">Payment Verification</div>
                                            <h5 class="modal-title mb-0" style="color:#fff;">
                                                <i id="receiptModalIcon" class="bi bi-receipt me-2 opacity-90"></i><span id="receiptModalTitle">Payment Receipt</span> — <span id="receiptSaleId" style="font-family:'JetBrains Mono',monospace;font-size:.9rem;opacity:.85;"></span>
                                            </h5>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="filter:invert(1);opacity:.8;"></button>
                                    </div>
                                    <div class="modal-body" style="background:var(--pp-bg);padding:20px !important;min-height:300px;display:flex;flex-direction:column;align-items:center;justify-content:center;">
                                        <div id="receiptLoader" class="text-center py-4">
                                            <div class="spinner-border" role="status" style="color:var(--pp-accent);width:2rem;height:2rem;"></div>
                                            <p class="mt-2 text-muted" style="font-size:.85rem;font-weight:500;">Loading...</p>
                                        </div>
                                        <div id="receiptImageContainer" class="d-none w-100 text-center">
                                            <img id="receiptImage" src="" alt="Payment Receipt"
                                                style="max-width:100%;max-height:75vh;border-radius:var(--pp-radius-sm);box-shadow:var(--pp-shadow-lg);border:1px solid var(--pp-border);">
                                        </div>
                                        <div id="receiptPdfContainer" class="d-none w-100">
                                            <iframe id="receiptPdf" src="" style="width:100%;height:70vh;border:none;border-radius:var(--pp-radius-sm);box-shadow:var(--pp-shadow);"></iframe>
                                        </div>
                                        <div id="receiptCouponContainer" class="d-none w-100"></div>
                                        <div id="receiptError" class="d-none text-center py-4">
                                            <i class="bi bi-exclamation-triangle-fill" style="font-size:2.5rem;color:var(--pp-warning);"></i>
                                            <p class="mt-2" style="font-size:.9rem;color:var(--pp-text-secondary);font-weight:500;">Unable to load receipt. The file may have been moved or deleted.</p>
                                        </div>
                                    </div>
                                    <div class="modal-footer justify-content-between" style="background:var(--pp-bg);">
                                        <a id="receiptDownloadLink" href="#" target="_blank" class="pp-btn pp-btn-primary d-none">
                                            <i class="bi bi-download"></i> Open / Download Receipt
                                        </a>
                                        <button type="button" class="pp-btn pp-btn-ghost" data-bs-dismiss="modal" style="background:#fff !important;border:1px solid var(--pp-border) !important;">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    <?php }?> 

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
    
    <script src="<?=site_url('assets/libs/select2/js/select2.min.js') ?>"></script>
    <script src="<?=site_url('assets/libs/multiselect/js/jquery.multi-select.js') ?>"></script>

    <!-- App js -->
    <script src="<?=site_url("assets/js/app.js")?>"></script>
    
    <script>
        "use strict";

        let tdsModalInstance;
        let tdsDetailsModalInstance;
        let rejectionReasonModalInstance;

        document.addEventListener('DOMContentLoaded', function() {
            tdsModalInstance = new bootstrap.Modal(document.getElementById('tdsModal'));
            tdsDetailsModalInstance = new bootstrap.Modal(document.getElementById('tdsDetailsModal'));
            rejectionReasonModalInstance = new bootstrap.Modal(document.getElementById('rejectionReasonModal'));
            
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
                emptyTable: "No payment history found.",
                zeroRecords: "No matching records found."
            }
        });

        // Action for TDS Modal
        function showTdsModal(saleId) {
            document.getElementById('tds_sale_id').value = saleId;
            tdsModalInstance.show();
        }

        // View TDS Details for already-paid records
        $('#receivedTable').on('click', '.tds-paid-view-btn', function() {
            const $btn = $(this);
            const saleId      = $btn.data('sale-id');
            const amount      = parseFloat($btn.data('tds-amount') || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            const percentage  = $btn.data('tds-percentage');
            const challan     = $btn.data('challan-no') || '—';
            const payDate     = $btn.data('payment-date');

            // Format payment date nicely if available
            let formattedDate = '—';
            if (payDate) {
                const d = new Date(payDate);
                if (!isNaN(d)) {
                    formattedDate = d.toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' });
                }
            }

            document.getElementById('tdsd_sale_id').textContent    = saleId;
            document.getElementById('tdsd_percentage').textContent  = percentage + '%';
            document.getElementById('tdsd_amount').textContent      = '₹' + amount;
            document.getElementById('tdsd_challan').textContent     = challan;
            document.getElementById('tdsd_payment_date').textContent = formattedDate;

            tdsDetailsModalInstance.show();
        });

        // Action for Rejection Reason Modal
        $('#receivedTable').on('click', '.view-rejection-btn', function() {
            const reason = $(this).data('reason');
            const paymentId = $(this).data('payment-id');
            $('#rejectionReasonText').text(reason);
            $('#btnSendReminder').data('payment-id', paymentId);
            rejectionReasonModalInstance.show();
        });

        // Action for Sending Reminder Email
        $('#btnSendReminder').on('click', function() {
            const paymentId = $(this).data('payment-id');
            const $btn = $(this);
            const originalText = $btn.html();
            
            $btn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Sending...').prop('disabled', true);
            
            $.ajax({
                url: '<?= site_url('payments/sendRejectionReminder/') ?>' + paymentId,
                type: 'POST',
                data: {
                    <?= csrf_token() ?>: '<?= csrf_hash() ?>'
                },
                dataType: 'json',
                success: function(response) {
                    if(response.status === 'success') {
                        alert('Reminder email sent successfully!');
                    } else {
                        alert('Failed to send reminder: ' + (response.message || 'Unknown error'));
                    }
                },
                error: function() {
                    alert('An error occurred while sending the email.');
                },
                complete: function() {
                    $btn.html(originalText).prop('disabled', false);
                }
            });
        });

        // Setup base URL for CodeIgniter AJAX requests
        const siteUrl = "<?= site_url('payments/getincomes/') ?>";

        // Handle 'View Incomes' button click
        $('#receivedTable').on('click', '.view-incomes-btn', function() {
            const paymentId = $(this).data('payment-id');
            const saleId = $(this).data('sale-id');
            
            // Update modal title
            $('#modalSaleId').text(saleId);
            
            // Show modal and loading state
            const incomesModal = new bootstrap.Modal(document.getElementById('incomesModal'));
            incomesModal.show();
            
            $('#incomesTableContainer').addClass('d-none');
            $('#noIncomesMessage').addClass('d-none');
            $('#loadingSpinner').removeClass('d-none');
            $('#incomesTableBody').empty();

            // Fetch Data via AJAX
            $.ajax({
                url: siteUrl + paymentId,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    $('#loadingSpinner').addClass('d-none');
                    
                    if (response.status === 'success' && response.data.length > 0) {
                        let rowsHtml = '';
                        
                        response.data.forEach(function(income) {
                            // Format Amount
                            const amount = parseFloat(income.income_amount).toLocaleString('en-IN', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            });
                            
                            // Determine Status Badge Class
                            let badgeClass = 'primary';
                            if (income.status === 'withdrawn') badgeClass = 'success';
                            if (income.status === 'onhold') badgeClass = 'warning';
                            
                            // Format Date
                            const dateObj = new Date(income.created_at);
                            const formattedDate = dateObj.toLocaleDateString('en-IN', { 
                                day: '2-digit', month: 'short', year: 'numeric', 
                                hour: '2-digit', minute:'2-digit' 
                            });

                            rowsHtml += `
                                <tr>
                                    <td class="pp-doc-mono">#${income.id}</td>
                                    <td class="pp-user-name">${income.user_name || 'N/A'}</td>
                                    <td class="pp-doc-mono">${income.ref_code || 'N/A'}</td>
                                    <td style="text-transform:capitalize; font-size:.8rem;">${income.income_type}</td>
                                    <td class="pp-mobile-mono" style="color:var(--pp-success); font-weight:700;">₹${amount}</td>
                                    <td><span class="pp-status-badge ${badgeClass}">${income.status.toUpperCase()}</span></td>
                                    <td class="pp-doc-mono">${formattedDate}</td>
                                </tr>
                            `;
                        });
                        
                        $('#incomesTableBody').html(rowsHtml);
                        $('#incomesTableContainer').removeClass('d-none');
                    } else {
                        // Show empty state
                        $('#noIncomesMessage').removeClass('d-none');
                    }
                },
                error: function() {
                    $('#loadingSpinner').addClass('d-none');
                    alert('Failed to load incomes. Please try again later.');
                }
            });
        });

        // ── Receipt / Credit Note Modal ──
        (function () {
            'use strict';

            const IDS = {
                modal:        'receiptModal',
                header:       'receiptModalHeader',
                subtitle:     'receiptModalSubtitle',
                icon:         'receiptModalIcon',
                title:        'receiptModalTitle',
                saleId:       'receiptSaleId',
                loader:       'receiptLoader',
                imgWrap:      'receiptImageContainer',
                img:          'receiptImage',
                pdfWrap:      'receiptPdfContainer',
                pdf:          'receiptPdf',
                coupon:       'receiptCouponContainer',
                error:        'receiptError',
                download:     'receiptDownloadLink',
            };

            const el = id => document.getElementById(id);
            const hide = id => el(id).classList.add('d-none');
            const show = id => el(id).classList.remove('d-none');

            const PANELS = ['loader','imgWrap','pdfWrap','coupon','error'];

            function resetPanels() {
                PANELS.forEach(k => hide(IDS[k]));
            }

            function setHeader(bg, subtitle, title, iconClass) {
                el(IDS.header).style.background   = bg;
                el(IDS.subtitle).textContent       = subtitle;
                el(IDS.title).textContent          = title;
                el(IDS.icon).className             = iconClass;
            }

            function resetModal() {
                resetPanels();
                show(IDS.loader);
                el(IDS.coupon).innerHTML    = '';
                el(IDS.img).src             = '';
                el(IDS.pdf).src             = '';
                el(IDS.saleId).textContent  = '';
                hide(IDS.download);
                el(IDS.download).href       = '#';
                setHeader(
                    'linear-gradient(135deg, #4a0e8f 0%, #6c5ce7 100%)',
                    'Payment Verification', 'Payment Receipt',
                    'bi bi-receipt me-2 opacity-90'
                );
            }

            // Wire img load/error via JS — never use inline onload/onerror
            el(IDS.img).addEventListener('load', function () {
                hide(IDS.loader);
                show(IDS.imgWrap);
            });
            el(IDS.img).addEventListener('error', function () {
                hide(IDS.loader);
                hide(IDS.imgWrap);
                show(IDS.error);
            });

            // Wire iframe load via JS
            el(IDS.pdf).addEventListener('load', function () {
                if (el(IDS.pdf).src && el(IDS.pdf).src !== window.location.href) {
                    hide(IDS.loader);
                    show(IDS.pdfWrap);
                }
            });

            let receiptModalInstance;
            document.addEventListener('DOMContentLoaded', function () {
                receiptModalInstance = new bootstrap.Modal(el(IDS.modal));
                el(IDS.modal).addEventListener('hidden.bs.modal', resetModal);
            });

            function buildCouponCard(d) {
                const fmt = n => '₹' + parseFloat(n || 0).toLocaleString('en-IN', {minimumFractionDigits:2, maximumFractionDigits:2});
                const billed  = parseFloat(d.amountBilled  || 0);
                const coupon  = parseFloat(d.couponAmount  || 0);
                const tds     = parseFloat(d.tdsAmount     || 0);
                const balance = parseFloat(d.balance       || 0);
                const row = (label, value, color) => `
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px dashed #e0e7ff;">
                        <span style="font-size:.78rem;color:#5a6a85;font-weight:600;text-transform:uppercase;letter-spacing:.04em;">${label}</span>
                        <span style="font-size:.88rem;font-weight:700;font-family:'JetBrains Mono',monospace;color:${color||'#0d1b2a'};">${value}</span>
                    </div>`;
                return `
                <div style="max-width:460px;margin:0 auto;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 8px 32px rgba(0,0,0,.12);font-family:'Plus Jakarta Sans',sans-serif;">
                    <div style="background:linear-gradient(135deg,#00b894,#00cec9);padding:22px 26px 18px;">
                        <div style="font-size:.68rem;text-transform:uppercase;letter-spacing:.12em;color:rgba(255,255,255,.75);margin-bottom:4px;">Credit Note Settlement</div>
                        <div style="font-size:1.25rem;font-weight:800;color:#fff;letter-spacing:-.02em;">Payment via Credit Note</div>
                        <div style="font-size:.82rem;color:rgba(255,255,255,.85);margin-top:4px;">${d.name} &nbsp;·&nbsp; ${d.bi}</div>
                    </div>
                    <div style="display:flex;align-items:center;margin:0 20px;">
                        <div style="width:18px;height:18px;border-radius:50%;background:#f0f2f7;margin-left:-29px;flex-shrink:0;"></div>
                        <div style="flex:1;border-top:2px dashed #e0e7ff;margin:0 4px;"></div>
                        <div style="width:18px;height:18px;border-radius:50%;background:#f0f2f7;margin-right:-29px;flex-shrink:0;"></div>
                    </div>
                    <div style="padding:6px 26px 22px;">
                        <div style="text-align:center;margin:14px 0 18px;">
                            <span style="display:inline-flex;align-items:center;gap:8px;background:#e8f8f5;color:#00b894;border:1.5px solid #b2dfdb;border-radius:20px;padding:5px 16px;font-size:.78rem;font-weight:700;">
                                <i class="bi bi-ticket-perforated-fill"></i> Credit Note: <span style="font-family:'JetBrains Mono',monospace;letter-spacing:.05em;">${d.couponCode}</span>
                            </span>
                        </div>
                        ${row('Sale ID',             d.saleId,         '#3b5bdb')}
                        ${row('Payment Date',        d.date,           '#0d1b2a')}
                        ${row('Amount Billed',       fmt(billed),      '#0d1b2a')}
                        ${row('Credit Note Applied', '− '+fmt(coupon), '#00b894')}
                        ${tds > 0 ? row('TDS ('+d.tdsPct+'%)', '− '+fmt(tds), '#d63031') : ''}
                        ${row('Balance Due',         fmt(balance),     balance > 0 ? '#d48806' : '#0a9e6e')}
                        <div style="display:flex;justify-content:space-between;align-items:center;padding:13px 15px;margin-top:12px;background:linear-gradient(135deg,#e8f8f5,#f0fdfb);border-radius:10px;border:1.5px solid #b2dfdb;">
                            <span style="font-size:.78rem;font-weight:700;color:#00b894;text-transform:uppercase;letter-spacing:.04em;">Settled via Credit Note</span>
                            <span style="font-size:1.05rem;font-weight:800;color:#00b894;font-family:'JetBrains Mono',monospace;">${fmt(coupon)}</span>
                        </div>
                    </div>
                    <div style="background:#f7f8fc;padding:10px 26px;text-align:center;border-top:1px solid #e4e8f0;">
                        <span style="font-size:.7rem;color:#8fa0b8;">System-generated credit note record · GSIPL</span>
                    </div>
                </div>`;
            }

            // Delegate click on the DataTable wrapper (handles dynamically rendered rows)
            document.addEventListener('click', function (e) {
                const btn = e.target.closest('.view-receipt-btn');
                if (!btn) return;

                const type   = btn.dataset.receiptType;
                const saleId = btn.dataset.saleId;

                resetPanels();
                show(IDS.loader);
                hide(IDS.download);
                el(IDS.saleId).textContent = saleId;

                if (type === 'coupon') {
                    setHeader(
                        'linear-gradient(135deg, #00695c 0%, #00b894 100%)',
                        'Credit Note Settlement', 'Credit Note Receipt',
                        'bi bi-ticket-perforated-fill me-2 opacity-90'
                    );
                    el(IDS.coupon).innerHTML = buildCouponCard({
                        saleId:       saleId,
                        couponCode:   btn.dataset.couponCode,
                        amountBilled: btn.dataset.amountBilled,
                        couponAmount: btn.dataset.couponAmount,
                        tdsAmount:    btn.dataset.tdsAmount,
                        tdsPct:       btn.dataset.tdsPct,
                        balance:      btn.dataset.balance,
                        name:         btn.dataset.name,
                        date:         btn.dataset.date,
                        bi:           btn.dataset.bi,
                    });
                    hide(IDS.loader);
                    show(IDS.coupon);

                } else {
                    setHeader(
                        'linear-gradient(135deg, #4a0e8f 0%, #6c5ce7 100%)',
                        'Payment Verification', 'Payment Receipt',
                        'bi bi-receipt me-2 opacity-90'
                    );
                    
                    const url         = btn.dataset.receiptUrl;
                    const fallbackUrl = btn.dataset.fallbackUrl;
                    const publicUrl   = btn.dataset.publicUrl;
                    const isPdf       = btn.dataset.isPdf === '1';
                    
                    // Temporarily show the primary link while we dynamically check validity
                    el(IDS.download).href = url;
                    show(IDS.download);

                    const loadMedia = (finalUrl, isPdfElement) => {
                        el(IDS.download).href = finalUrl;
                        if (isPdfElement) {
                            el(IDS.pdf).src = finalUrl;
                        } else {
                            el(IDS.img).src = finalUrl;
                        }
                    };

                    const checkAndLoad = async (urlsToTry, isPdfElement) => {
                        for (let currentUrl of urlsToTry) {
                            if (!currentUrl) continue;
                            try {
                                // Background check to see if the file exists at this specific URL
                                const response = await fetch(currentUrl, { method: 'HEAD', cache: 'no-cache' });
                                if (response.ok) {
                                    loadMedia(currentUrl, isPdfElement);
                                    return; // Found a working URL, stop checking
                                }
                            } catch (error) {
                                // Ignore CORS or Network errors and keep trying the next URL fallback
                            }
                        }
                        
                        // Fallback: If all checks fail (or are blocked), attempt to load the first URL anyway
                        // This allows standard HTML image 'error' events to trigger gracefully
                        loadMedia(urlsToTry[0], isPdfElement);
                    };

                    // Compile a unique list of URLs to test: primary, stripped fallback, and explicit public fallback
                    const uniqueUrls = [...new Set([url, fallbackUrl, publicUrl])];
                    
                    // Kick off the URL resolution
                    checkAndLoad(uniqueUrls, isPdf);
                }

                receiptModalInstance.show();
            });

        })();

    </script>

</body>
</html>