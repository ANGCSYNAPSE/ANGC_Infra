<?= view('layouts/header'); ?>

    <!-- 
        =========================================================================
        PLUGINS & ASSETS
        =========================================================================
    -->
    <link href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css')?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/select2/css/select2.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/multiselect/css/multi-select.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
    <script src="<?= base_url('assets/js/config.js?v=20261026');?>"></script>

    <!-- Google Fonts for Modern Redesign -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

    <style>
        /* =========================================================================
           MODERN REDESIGN THEME (Indigo/Indigo-Dark)
           =========================================================================
        */
        :root {
            --ph-bg:          #f0f2f8;
            --ph-card:        #ffffff;
            --ph-border:      #e4e8f0;
            --ph-text:        #1a1f36;
            --ph-muted:       #6b7280;
            --ph-accent:      #4f46e5;
            --ph-accent-soft: #eef2ff;
            --ph-green:       #10b981;
            --ph-green-soft:  #d1fae5;
            --ph-amber:       #f59e0b;
            --ph-amber-soft:  #fef3c7;
            --ph-red:         #ef4444;
            --ph-red-soft:    #fee2e2;
            --ph-blue:        #3b82f6;
            --ph-blue-soft:   #dbeafe;
            --ph-indigo:      #6366f1;
            --ph-indigo-soft: #e0e7ff;
            --ph-shadow-sm:   0 1px 3px rgba(0,0,0,.06);
            --ph-shadow:      0 4px 16px rgba(0,0,0,.08);
            --ph-shadow-lg:   0 12px 40px rgba(0,0,0,.12);
            --ph-radius:      14px;
            --ph-radius-sm:   8px;
        }

        .content-page { background: var(--ph-bg) !important; }
        .content       { padding: 0 !important; }

        /* ---- Hero Section Styles ---- */
        .ph-hero {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 55%, #4338ca 100%);
            padding: 32px 32px 80px;
            position: relative;
            overflow: hidden;
        }
        .ph-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/svg%3E");
        }
        .ph-hero-content { position: relative; z-index: 1; }
        .ph-breadcrumb {
            display: flex; align-items: center; gap: 6px;
            font-size: 12px; color: rgba(255,255,255,.5);
            margin-bottom: 12px; font-family: 'DM Sans', sans-serif;
        }
        .ph-breadcrumb a { color: rgba(255,255,255,.65); text-decoration: none; }
        .ph-breadcrumb a:hover { color: #fff; }
        .ph-hero-title {
            font-family: 'DM Sans', sans-serif;
            font-size: 26px; font-weight: 700; color: #fff;
            margin: 0 0 4px; letter-spacing: -.4px;
        }
        .ph-hero-sub { font-family: 'DM Sans', sans-serif; font-size: 13px; color: rgba(255,255,255,.55); margin: 0; }

        /* ---- Stat Card Styles ---- */
        .ph-stats-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-top: -52px;
            position: relative; z-index: 10;
            padding: 0 32px;
        }
        @media (max-width: 1100px) { .ph-stats-row { grid-template-columns: repeat(2,1fr); } }
        @media (max-width: 640px)  { .ph-stats-row { grid-template-columns: 1fr; } }

        .ph-stat {
            background: var(--ph-card);
            border-radius: var(--ph-radius);
            padding: 20px 22px;
            box-shadow: var(--ph-shadow);
            display: flex; align-items: center; gap: 14px;
            transition: transform .2s, box-shadow .2s;
            font-family: 'DM Sans', sans-serif;
        }
        .ph-stat:hover { transform: translateY(-2px); box-shadow: var(--ph-shadow-lg); }
        .ph-stat-icon {
            width: 46px; height: 46px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; flex-shrink: 0;
        }
        .ph-stat-icon.indigo { background: var(--ph-accent-soft); color: var(--ph-accent); }
        .ph-stat-icon.green  { background: var(--ph-green-soft);  color: var(--ph-green); }
        .ph-stat-icon.blue   { background: var(--ph-blue-soft);   color: var(--ph-blue); }
        .ph-stat-icon.amber  { background: var(--ph-amber-soft);  color: var(--ph-amber); }
        .ph-stat-label { font-size: 11px; font-weight: 600; color: var(--ph-muted); text-transform: uppercase; letter-spacing: .6px; margin-bottom: 3px; }
        .ph-stat-value { font-family: 'DM Mono', monospace; font-size: 20px; font-weight: 500; color: var(--ph-text); line-height: 1; }
        .ph-stat-value small { font-size: 13px; font-weight: 400; color: var(--ph-muted); font-family: 'DM Sans', sans-serif; }

        /* ---- Main Content Area ---- */
        .ph-body { padding: 28px 32px 48px; }
        .ph-card { background: var(--ph-card); border-radius: var(--ph-radius); box-shadow: var(--ph-shadow); overflow: hidden; }
        .ph-card-header {
            padding: 20px 24px 16px; border-bottom: 1px solid var(--ph-border);
            display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;
        }
        .ph-card-title {
            font-family: 'DM Sans', sans-serif;
            font-size: 15px; font-weight: 700; color: var(--ph-text); margin: 0;
            display: flex; align-items: center; gap: 8px;
        }
        .ph-card-title i { color: var(--ph-accent); }

        /* ---- Custom Table Styling ---- */
        #purchaseHistoryTable { font-family: 'DM Sans', sans-serif; font-size: 13.5px; border-collapse: separate; border-spacing: 0; width: 100% !important; }
        #purchaseHistoryTable thead tr th {
            background: #f8f9fc; color: var(--ph-muted); font-size: 11px; font-weight: 700;
            text-transform: uppercase; letter-spacing: .6px; padding: 12px 16px;
            border-bottom: 1.5px solid var(--ph-border); border-top: none; white-space: nowrap;
        }
        #purchaseHistoryTable tbody tr:hover { background: #f8f9ff !important; }
        #purchaseHistoryTable tbody td { padding: 14px 16px; border-bottom: 1px solid var(--ph-border); vertical-align: middle; color: var(--ph-text); }
        #purchaseHistoryTable tbody tr:last-child td { border-bottom: none; }

        /* ---- Chip & Badge Components ---- */
        .sale-chip {
            font-family: 'DM Mono', monospace; font-size: 12px; font-weight: 500;
            background: var(--ph-accent-soft); color: var(--ph-accent);
            padding: 4px 10px; border-radius: 20px; white-space: nowrap; display: inline-block;
        }
        .role-pill { display: inline-flex; align-items: center; gap: 5px; font-size: 11.5px; font-weight: 600; padding: 4px 10px; border-radius: 20px; }
        .role-pill.broker   { background: #f1f5f9; color: #475569; }
        .role-pill.investor { background: var(--ph-blue-soft); color: #1d4ed8; }

        .amt { font-family: 'DM Mono', monospace; font-size: 13.5px; font-weight: 500; color: var(--ph-text); }
        .amt .sym { font-size: 11px; color: var(--ph-muted); margin-right: 1px; }

        .mode-badge { display: inline-flex; align-items: center; gap: 4px; font-size: 11px; font-weight: 600; padding: 3px 9px; border-radius: 6px; border: 1px solid; background: #fff; }
        
        .st-badge { display: inline-flex; align-items: center; gap: 5px; font-size: 11.5px; font-weight: 600; padding: 5px 11px; border-radius: 20px; }
        .st-badge::before { content:''; width:6px; height:6px; border-radius:50%; flex-shrink:0; }
        .st-badge.verified   { background: var(--ph-green-soft); color: #065f46; }
        .st-badge.verified::before   { background: var(--ph-green); }
        .st-badge.unverified { background: var(--ph-amber-soft); color: #92400e; }
        .st-badge.unverified::before { background: var(--ph-amber); }
        .st-badge.rejected   { background: var(--ph-red-soft);   color: #991b1b; }
        .st-badge.rejected::before   { background: var(--ph-red); }

        .tds-cell { display: flex; flex-direction: column; gap: 5px; align-items: flex-start; }
        .tds-badge { font-size: 10.5px; font-weight: 700; padding: 3px 8px; border-radius: 20px; text-transform: uppercase; letter-spacing: .4px; }
        .tds-badge.paid    { background: var(--ph-green-soft); color: #065f46; }
        .tds-badge.pending { background: var(--ph-amber-soft); color: #92400e; }
        .tds-badge.submitted { background: var(--ph-indigo-soft); color: #4338ca; }

        .btn-tds-submit, .btn-tds-view, .btn-detail {
            display: inline-flex; align-items: center; gap: 5px; font-size: 11.5px; font-weight: 600;
            padding: 5px 12px; border-radius: 7px; transition: all .18s; white-space: nowrap; cursor: pointer;
        }
        .btn-tds-submit { border: 1.5px solid var(--ph-amber); background: var(--ph-amber-soft); color: #92400e; }
        .btn-tds-submit:hover { background: var(--ph-amber); color: #fff; }
        .btn-tds-view { border: 1.5px solid #93c5fd; background: var(--ph-blue-soft); color: #1e40af; }
        .btn-tds-view:hover { background: var(--ph-blue); color: #fff; border-color: var(--ph-blue); }
        .btn-detail { border: 1.5px solid #c7d2fe; background: var(--ph-accent-soft); color: var(--ph-accent); padding: 6px 14px; }
        .btn-detail:hover { background: var(--ph-accent); color: #fff; border-color: var(--ph-accent); }

        .date-text { font-size: 12.5px; color: var(--ph-muted); white-space: nowrap; }

        /* =========================================================================
           MODAL STYLING (General & TDS)
           =========================================================================
        */
        #paymentModel .modal-content { border: none; border-radius: 18px; overflow: hidden; box-shadow: var(--ph-shadow-lg); font-family: 'DM Sans', sans-serif; }
        #paymentModel .modal-header  { background: linear-gradient(135deg, #1e1b4b, #4338ca); padding: 20px 24px; border: none; }
        #paymentModel .modal-title   { color: #fff; font-size: 16px; font-weight: 700; }
        #paymentModel .modal-body    { padding: 0; }

        .pay-modal-hero {
            background: linear-gradient(135deg, #f8f9ff, #eef2ff); padding: 24px;
            display: flex; align-items: center; justify-content: space-between;
            border-bottom: 1px solid var(--ph-border); gap: 16px; flex-wrap: wrap;
        }
        .pay-modal-role   { font-size: 13px; font-weight: 600; color: var(--ph-accent); background: var(--ph-accent-soft); padding: 6px 14px; border-radius: 20px; }
        .pay-modal-amount { font-family: 'DM Mono', monospace; font-size: 28px; font-weight: 600; color: var(--ph-text); }
        .pay-modal-amount .sym { font-size: 18px; color: var(--ph-muted); margin-right: 2px; }

        .pay-modal-grid { display: grid; grid-template-columns: 1fr 1fr; }
        @media (max-width: 991px) { .pay-modal-grid { grid-template-columns: 1fr; } }

        .pay-modal-details { padding: 24px; border-right: 1px solid var(--ph-border); }
        .pay-modal-receipt { padding: 24px; }
        .pay-modal-section-title { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .8px; color: var(--ph-muted); margin-bottom: 16px; }

        .pay-detail-row { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid var(--ph-border); gap: 12px; }
        .pay-detail-row:last-child { border-bottom: none; }
        .pay-detail-label { font-size: 12.5px; color: var(--ph-muted); font-weight: 500; flex-shrink: 0; }
        .pay-detail-value { font-size: 13.5px; font-weight: 600; color: var(--ph-text); text-align: right; }

        .pay-receipt-frame { border-radius: 12px; overflow: hidden; border: 1.5px solid var(--ph-border); background: #f8f9fc; position: relative; cursor: pointer; transition: transform 0.2s; }
        .pay-receipt-frame:hover { transform: scale(1.01); }
        .pay-receipt-frame img { width: 100%; height: auto; display: block; max-height: 450px; object-fit: contain; }
        .pay-receipt-hint { position: absolute; bottom: 8px; left: 0; right: 0; text-align: center; font-size: 10px; color: var(--ph-muted); background: rgba(255,255,255,0.8); padding: 4px; }

        /* TDS MODAL SPECIFICS */
        #tdsModal .modal-content { border: none; border-radius: 18px; overflow: hidden; box-shadow: var(--ph-shadow-lg); font-family: 'DM Sans', sans-serif; }
        #tdsModal .modal-header  { background: linear-gradient(135deg, #064e3b, #059669); padding: 20px 24px; border: none; }
        #tdsModal .modal-title   { color: #fff; font-size: 16px; font-weight: 700; }

        .tds-summary-strip { background: #f0fdf4; border-bottom: 1px solid #a7f3d0; padding: 16px 24px; display: flex; gap: 24px; flex-wrap: wrap; align-items: center; }
        .tds-summary-item  { display: flex; flex-direction: column; gap: 2px; }
        .tds-summary-label { font-size: 10.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .6px; color: #065f46; }
        .tds-summary-val   { font-size: 15px; font-weight: 700; color: #064e3b; font-family: 'DM Mono', monospace; }

        .tds-modal-body { padding: 24px; }
        .tds-form-label { font-size: 12px; font-weight: 600; color: var(--ph-muted); text-transform: uppercase; letter-spacing: .5px; margin-bottom: 6px; display: block; }
        .tds-form-control {
            width: 100%; border: 1.5px solid var(--ph-border); border-radius: var(--ph-radius-sm);
            padding: 10px 14px; font-size: 13.5px; font-family: 'DM Sans', sans-serif;
            color: var(--ph-text); background: #fff; transition: border-color .2s, box-shadow .2s; outline: none;
        }
        .tds-form-control:focus { border-color: #10b981; box-shadow: 0 0 0 3px rgba(16,185,129,.12); }

        .tds-upload-zone {
            border: 2px dashed var(--ph-border); border-radius: var(--ph-radius-sm); padding: 22px;
            text-align: center; cursor: pointer; transition: border-color .2s, background .2s; position: relative; overflow: hidden;
        }
        .tds-upload-zone:hover { border-color: #10b981; background: #f0fdf4; }
        .tds-upload-zone input[type=file] { position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%; }

        .tds-file-link {
            display: flex; align-items: center; gap: 8px; padding: 11px 16px;
            border-radius: 9px; border: 1.5px solid var(--ph-border); background: #fff;
            color: var(--ph-text); text-decoration: none; font-size: 13.5px; font-weight: 600; transition: all .18s; cursor: pointer;
        }
        .tds-file-link:hover { border-color: var(--ph-accent); background: var(--ph-accent-soft); color: var(--ph-accent); }
        .tds-file-link.disabled { pointer-events: none; opacity: 0.5; background: #f3f4f6; }

        /* Preview Modal Overlay */
        #tdsFilePreviewModal .modal-content { border-radius: 20px; overflow: hidden; border: none; box-shadow: var(--ph-shadow-lg); }
        #tdsFilePreviewModal .modal-header  { background: #1a1f36; padding: 16px 24px; border: none; }
        #tdsFilePreviewModal .modal-body    { padding: 0; background: #f0f2f8; display: flex; align-items: center; justify-content: center; min-height: 500px; position: relative; }
        #preview_container { width: 100%; height: 80vh; border: none; }
        #preview_image { max-width: 100%; max-height: 80vh; object-fit: contain; box-shadow: var(--ph-shadow); }

        .tds-prog-wrap { margin-top: 14px; background: #e5e7eb; border-radius: 99px; height: 7px; overflow: hidden; }
        .tds-prog-bar  { height: 7px; border-radius: 99px; background: linear-gradient(90deg, #10b981, #34d399); transition: width .3s; width: 0%; }

        @media (max-width: 768px) {
            .ph-hero { padding: 24px 16px 72px; }
            .ph-stats-row { padding: 0 16px; }
            .ph-body { padding: 24px 16px 40px; }
        }
    </style>
</head>

<body>
    <div id="wrapper">
        <!-- TOPBAR -->
        <?= view('layouts/topbar'); ?>

        <!-- LEFT SIDE MENU -->
        <div class="left-side-menu">
            <div class="h-100" data-simplebar>
                <?= view('layouts/sidemenu'); ?>
                <div class="clearfix"></div>
            </div>
        </div>

        <div class="content-page">
            <div class="content">

                <?php
                    // Retrieve verification status from session
                    $uv     = esc(session()->get('verified'));
                    // Allowed roles for this page view
                    $uarray = [2,3,6,7,8,9];

                if (in_array($uv, $uarray)):

                    /**
                     * =========================================================
                     * SUMMARY CALCULATIONS (DYNAMIC STATS)
                     * =========================================================
                     */
                    $totalSpend     = 0; 
                    $totalUnits     = 0; 
                    $approvedCnt    = 0; 
                    $tdsPendingCnt  = 0;

                    foreach ($payments as $p) {
                        $totalSpend += (float)($p['amount_paid'] ?? 0);
                        $totalUnits += (int)($p['sold_units']   ?? 0);
                        if (($p['status'] ?? '') === 'Approved') {
                            $approvedCnt++;
                        }
                        
                        $tA = (float)($p['tds_amount'] ?? 0);
                        // Case where status isn't 'Paid' and amount exists
                        if ($tA > 0 && trim($p['tds_status'] ?? '') !== 'Paid') {
                            $tdsPendingCnt++;
                        }
                    }
                ?>

                <!-- HERO SECTION -->
                <div class="ph-hero">
                    <div class="ph-hero-content">
                        <div class="ph-breadcrumb">
                            <a href="#">GSIPL</a><span>/</span><a href="#">Purchases</a><span>/</span><span>History</span>
                        </div>
                        <h1 class="ph-hero-title">Transaction History</h1>
                        <p class="ph-hero-sub">Monitor your investments and unit acquisition records</p>
                    </div>
                </div>

                <!-- DASHBOARD KPI CARDS -->
                <div class="ph-stats-row">
                    <div class="ph-stat">
                        <div class="ph-stat-icon indigo"><i class="mdi mdi-currency-inr"></i></div>
                        <div>
                            <div class="ph-stat-label">Invested Capital</div>
                            <div class="ph-stat-value"><small>₹</small><?= number_format($totalSpend, 0) ?></div>
                        </div>
                    </div>
                    <div class="ph-stat">
                        <div class="ph-stat-icon green"><i class="mdi mdi-check-circle-outline"></i></div>
                        <div>
                            <div class="ph-stat-label">Verified Orders</div>
                            <div class="ph-stat-value"><?= $approvedCnt ?> <small>/ <?= count($payments) ?></small></div>
                        </div>
                    </div>
                    <div class="ph-stat">
                        <div class="ph-stat-icon blue"><i class="mdi mdi-home-city-outline"></i></div>
                        <div>
                            <div class="ph-stat-label">Units Acquired</div>
                            <div class="ph-stat-value"><?= $totalUnits ?></div>
                        </div>
                    </div>
                    <div class="ph-stat">
                        <div class="ph-stat-icon amber"><i class="mdi mdi-file-clock-outline"></i></div>
                        <div>
                            <div class="ph-stat-label">TDS Action Items</div>
                            <div class="ph-stat-value"><?= $tdsPendingCnt ?> <small>Pending</small></div>
                        </div>
                    </div>
                </div>

                <!-- MAIN TRANSACTIONS TABLE -->
                <div class="ph-body">
                    <?= csrf_field() ?>
                    <div class="ph-card">
                        <div class="ph-card-header">
                            <h5 class="ph-card-title"><i class="mdi mdi-receipt-text-outline"></i> Order History</h5>
                            <span style="font-size:12px;color:var(--ph-muted);font-family:'DM Sans',sans-serif">Showing all <?= count($payments) ?> transactions</span>
                        </div>

                        <div style="overflow-x:auto; padding: 14px;">
                            <table id="purchaseHistoryTable" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Sale ID</th>
                                        <th>Role</th>
                                        <th>Units</th>
                                        <th>Project</th>
                                        <th>Date</th>
                                        <th>Billed</th>
                                        <th>Paid</th>
                                        <th>Mode</th>
                                        <th>Status</th>
                                        <th>TDS</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($payments as $payment):
                                    $tdsAmt    = (float)($payment['tds_amount'] ?? 0);
                                    $tdsStat   = trim($payment['tds_status'] ?? 'Pending');
                                    $paymentId = $payment['id'] ?? $payment['payment_id'] ?? 0;
                                    
                                    // Status Badge Selection
                                    $stClass = ($payment['status'] === 'Approved' ? 'verified' : ($payment['status'] === 'Rejected' ? 'rejected' : 'unverified'));
                                    $stText  = ($payment['status'] === 'Approved' ? 'Approved' : ($payment['status'] === 'Rejected' ? 'Rejected' : 'Under Review'));

                                    // TDS Badge Selection
                                    $tdsBadgeClass = strtolower($tdsStat) === 'paid' ? 'paid' : (strtolower($tdsStat) === 'submitted' ? 'submitted' : 'pending');
                                ?>
                                <tr>
                                    <td><span class="sale-chip"><?= esc($payment['sale_id']) ?></span></td>
                                    <td>
                                        <?= strtolower($payment['broker_investor'] ?? '') === 'investor' 
                                            ? '<span class="role-pill investor"><i class="mdi mdi-trending-up"></i>Investor</span>' 
                                            : '<span class="role-pill broker"><i class="mdi mdi-account-tie"></i>Broker</span>' 
                                        ?>
                                    </td>
                                    <td style="text-align:center; font-weight:700;"><?= esc($payment['sold_units']) ?></td>
                                    <td style="font-weight:500;"><?= esc($payment['project_name'] ?: 'N/A') ?></td>
                                    <td><span class="date-text"><?= esc($payment['created_date']) ?></span></td>
                                    <td><span class="amt"><span class="sym">₹</span><?= number_format((float)$payment['amount_billed'], 2) ?></span></td>
                                    <td><span class="amt"><span class="sym">₹</span><?= number_format((float)$payment['amount_paid'], 2) ?></span></td>
                                    <td><span class="mode-badge"><?= esc($payment['payment_method']) ?></span></td>
                                    <td><span class="st-badge <?= $stClass ?>"><?= $stText ?></span></td>
                                    <td>
                                        <?php if ($tdsAmt > 0): ?>
                                            <div class="tds-cell">
                                                <span class="tds-badge <?= $tdsBadgeClass ?>"><?= $tdsStat ?></span>
                                                <button type="button" class="tds-btn btn-tds-<?= (in_array($tdsStat, ['Paid', 'Submitted']) ? 'view' : 'submit') ?>"
                                                    data-id="<?= $paymentId ?>" 
                                                    data-sale="<?= $payment['sale_id'] ?>"
                                                    data-tds-amt="<?= $tdsAmt ?>" 
                                                    data-tds-status="<?= $tdsStat ?>"
                                                    data-challan="<?= $payment['tds_challan_no'] ?? '' ?>"
                                                    data-tds-date="<?= $payment['tds_payment_date'] ?? '' ?>">
                                                    <i class="mdi mdi-<?= (in_array($tdsStat, ['Paid', 'Submitted']) ? 'eye-outline' : 'upload-outline') ?>"></i> 
                                                    <?= (in_array($tdsStat, ['Paid', 'Submitted']) ? 'View' : 'Submit') ?>
                                                </button>
                                            </div>
                                        <?php else: ?>
                                            <span style="font-size:11px;color:#9ca3af;font-weight:500;letter-spacing:0.3px;">— N/A —</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <button type="button" class="btn-detail action-button" 
                                                data-id="<?= esc($payment['sale_id']) ?>" 
                                                data-bi="<?= esc($payment['broker_investor']) ?>"
                                                onclick="showPayment()">
                                            <i class="mdi mdi-open-in-new"></i> View
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- 
                     =========================================================
                     PAYMENT DETAIL MODAL (RESTORED ORIGINAL COMPLEX LOGIC)
                     =========================================================
                -->
                <div class="modal fade" id="paymentModel" tabindex="-1" data-bs-backdrop="static" aria-hidden="true">
                    <div class="modal-dialog modal-xl modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title"><i class="mdi mdi-receipt-text-outline me-2"></i>Order Specification</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="pay-modal-hero">
                                    <div>
                                        <div style="font-size:11px;font-weight:700;text-transform:uppercase;color:var(--ph-muted);margin-bottom:6px">Membership / Role</div>
                                        <span class="pay-modal-role" id="splan">—</span>
                                    </div>
                                    <div style="text-align:right">
                                        <div style="font-size:11px;font-weight:700;text-transform:uppercase;color:var(--ph-muted);margin-bottom:4px">Disbursed Amount</div>
                                        <div class="pay-modal-amount"><span class="sym">₹</span><span id="samt">—</span></div>
                                    </div>
                                </div>
                                <div class="pay-modal-grid">
                                    <div class="pay-modal-details">
                                        <div class="pay-modal-section-title">Transaction Information</div>
                                        <div class="pay-detail-row"><span class="pay-detail-label">Investor/Account</span><span class="pay-detail-value" id="username">—</span></div>
                                        <div class="pay-detail-row"><span class="pay-detail-label">Project Scope</span><span class="pay-detail-value" id="project">—</span></div>
                                        <div class="pay-detail-row"><span class="pay-detail-label">Submission Date</span><span class="pay-detail-value" id="paydate">—</span></div>
                                        <div class="pay-detail-row"><span class="pay-detail-label">Payment Gateway/Mode</span><span class="pay-detail-value" id="paymode">—</span></div>
                                        <div class="pay-detail-row"><span class="pay-detail-label">Reference (UTR/TXN)</span><span class="pay-detail-value" id="transid" style="font-family:'DM Mono'; letter-spacing:0.5px;">—</span></div>
                                        <div class="pay-detail-row" style="border-bottom:none;"><span class="pay-detail-label">Accounts Note</span><span class="pay-detail-value" id="notes">—</span></div>
                                    </div>
                                    <div class="pay-modal-receipt">
                                        <div class="pay-modal-section-title">Verified Documentation</div>
                                        <div class="pay-receipt-frame" id="paymentpic_frame">
                                            <img src="" alt="Payment Receipt" id="paymentpic" onerror="this.src='https://placehold.co/600x400?text=Receipt+Image+Unavailable'">
                                            <div class="pay-receipt-hint"><i class="mdi mdi-magnify-plus-outline"></i> Click image to view full screen</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 
                     =========================================================
                     TDS DOCUMENTATION MODAL
                     =========================================================
                -->
                <div class="modal fade" id="tdsModal" tabindex="-1" data-bs-backdrop="static" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title"><i class="mdi mdi-file-certificate-outline me-2"></i>Compliance Documentation</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="tds-summary-strip">
                                <div class="tds-summary-item"><span class="tds-summary-label">Account Sale ID</span><span class="tds-summary-val" id="tds_sale_id_display">—</span></div>
                                <div class="tds-summary-item"><span class="tds-summary-label">Net TDS Liability</span><span class="tds-summary-val">₹<span id="tds_amount_display">—</span></span></div>
                                <div class="tds-summary-item"><span class="tds-summary-label">Govt. Verification</span><span id="tds_status_display">—</span></div>
                            </div>
                            <div class="modal-body p-4">
                                <!-- PREVIEW MODE -->
                                <div id="tds_view_section" class="d-none">
                                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px">
                                        <div style="background:#f8f9fc;padding:16px;border-radius:14px;border:1.5px solid #e4e8f0">
                                            <div style="font-size:10px;font-weight:700;color:#6b7280;text-transform:uppercase;margin-bottom:4px;">Challan Reference</div>
                                            <div style="font-weight:600; font-size:15.5px; font-family:'DM Mono';" id="view_challan_no">—</div>
                                        </div>
                                        <div style="background:#f8f9fc;padding:16px;border-radius:14px;border:1.5px solid #e4e8f0">
                                            <div style="font-size:10px;font-weight:700;color:#6b7280;text-transform:uppercase;margin-bottom:4px;">Payment Cleared On</div>
                                            <div style="font-weight:600; font-size:15.5px;" id="view_tds_date">—</div>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-wrap gap-3">
                                        <a id="view_challan_link" class="tds-file-link disabled" onclick="previewFile('challan')">
                                            <i class="mdi mdi-file-pdf-box text-danger" style="font-size:20px;"></i> View Challan PDF
                                        </a>
                                        <a id="view_receipt_link" class="tds-file-link disabled" onclick="previewFile('receipt')">
                                            <i class="mdi mdi-receipt text-primary" style="font-size:20px;"></i> View Bank Receipt
                                        </a>
                                    </div>
                                </div>

                                <!-- DATA ENTRY / SUBMISSION MODE -->
                                <div id="tds_form_section">
                                    <form id="tdsUploadForm" enctype="multipart/form-data">
                                        <?= csrf_field() ?>
                                        <input type="hidden" id="tds_payment_id" name="payment_id">
                                        <div class="row g-4">
                                            <div class="col-md-6">
                                                <label class="tds-form-label">TIN/Challan Serial No. <span class="text-danger">*</span></label>
                                                <input type="text" class="tds-form-control" name="tds_challan_no" id="tds_challan_no" placeholder="Enter Reference" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="tds-form-label">Remittance Date <span class="text-danger">*</span></label>
                                                <input type="text" class="tds-form-control" name="tds_payment_date" id="tds_payment_date" placeholder="DD-MM-YYYY" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="tds-form-label">Scan of Challan <span class="text-danger">*</span></label>
                                                <div class="tds-upload-zone">
                                                    <input type="file" name="tds_challan_file" id="tds_challan_file" accept=".pdf,.jpg,.jpeg,.png" required onchange="updateZoneText('zone_challan_text', this)">
                                                    <div id="zone_challan_text" class="tds-upload-text">Upload Govt PDF/Image</div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="tds-form-label">Payment Proof <span class="text-danger">*</span></label>
                                                <div class="tds-upload-zone">
                                                    <input type="file" name="tds_receipt_file" id="tds_receipt_file" accept=".pdf,.jpg,.jpeg,.png" required onchange="updateZoneText('zone_receipt_text', this)">
                                                    <div id="zone_receipt_text" class="tds-upload-text">Upload Bank Receipt</div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- PROGRESS TRACKER -->
                                        <div id="tds_upload_progress" class="d-none mt-4">
                                            <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:6px">
                                                <span class="text-muted font-weight-600">Encrypting & Uploading...</span>
                                                <span id="tds_progress_text" class="text-indigo font-weight-700">0%</span>
                                            </div>
                                            <div class="tds-prog-wrap"><div id="tds_progress_bar" class="tds-prog-bar"></div></div>
                                        </div>
                                        <div id="tds_result_alert" class="mt-3 d-none"></div>
                                    </form>
                                </div>
                            </div>
                            <div class="modal-footer" style="padding: 16px 24px;">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius:10px;">Close</button>
                                <button type="button" class="btn-tds-submit" id="tds_submit_btn" onclick="submitTdsChallan()" style="padding:12px 30px; font-size:14px;">
                                    <i class="mdi mdi-cloud-upload-outline me-2"></i> Commit Documentation
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 
                     =========================================================
                     FILE PREVIEW OVERLAY (DYNAMIC IFRAME/IMAGE VIEWER)
                     =========================================================
                -->
                <div class="modal fade" id="tdsFilePreviewModal" tabindex="-1" aria-hidden="true" style="background: rgba(0,0,0,0.5);">
                    <div class="modal-dialog modal-xl modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title text-white" id="preview_title">Verified Document Viewer</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div id="preview_body_content" class="w-100 h-100" style="background:#fff; border-radius:4px;">
                                    <!-- Injected via JavaScript -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            <?php endif; ?>
            </div><!-- /.content -->
            <?= view('layouts/footer.php') ?>
        </div><!-- /.content-page -->
    </div><!-- /#wrapper -->

    <?= view('layouts/offcanvas'); ?>

    <!-- 
        =========================================================================
        SCRIPTS & LOGIC
        =========================================================================
    -->
    <script src="<?= site_url('assets/js/vendor.min.js') ?>"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="<?= base_url('assets/libs/datatables.net/js/jquery.dataTables.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
    <script src="<?= site_url('assets/libs/flatpickr/flatpickr.min.js') ?>"></script>
    <script src="<?= site_url('assets/js/app.js?v=20261026') ?>"></script>

    <script>
    /**
     * =========================================================
     * INITIALIZATION & GLOBAL STATE
     * =========================================================
     */
    "use strict";
    let currentChallanUrl = '';
    let currentReceiptUrl = '';
    let currentOrderProofUrl = '';

    $(document).ready(function() {
        // DataTable Initialization with original configuration
        $('#purchaseHistoryTable').DataTable({
            lengthMenu : [[10, 25, 50, 100, -1],[10, 25, 50, 100,"All"]],
            pageLength : 25,
            processing : true,
            responsive : true,
            language: {
                search: "",
                searchPlaceholder: "Search Records...",
                info: "Showing _START_ to _END_ of _TOTAL_ transactions",
            }
        });

        // Date Picker for Compliance (Flatpickr)
        flatpickr("#tds_payment_date", {
            dateFormat: "d-m-Y",
            maxDate: "today",
            allowInput: true,
            disableMobile: "true"
        });
    });

    /**
     * RESTORED ORIGINAL: showPayment AJAX
     */
    function showPayment() {
        const btn = event.target.closest('.action-button');
        if (!btn) return;
        const dataId = btn.getAttribute('data-id');
        const apiUrl = '<?= site_url('payments/getpaydetails') ?>/' + dataId;
        
        $.ajax({
            url: apiUrl, 
            method: 'GET', 
            dataType: 'json',
            success: function(response) {
                const p = response.response.payments;
                const b = response.bi;
                
                $('#splan').text(p.broinv || 'General Unit Purchase');
                $('#samt').text(parseFloat(p.amount_paid).toLocaleString('en-IN', {
                    minimumFractionDigits:2,
                    maximumFractionDigits:2
                }));
                
                $('#username').text(p.first_name + ' ' + p.last_name);
                $('#project').text(b.bi === 'Investor' ? p.project_name : 'Broker Management Registration');
                $('#paydate').text(p.payment_date);
                $('#paymode').text(p.payment_method);
                $('#transid').text(p.transaction_id || 'Pending System Sync');
                $('#notes').text(p.notes || 'No administrative notes attached.');
                
                // RESOLVE IMAGE PATH (Double public folder logic for this server)
                let imgSrc = p.payment_pic;
                if (!imgSrc.startsWith('http')) {
                    const cleanPath = imgSrc.replace(/^\//, '');
                    // Correct structure for your server: site/public/public/uploads/...
                    imgSrc = '<?= base_url('public') ?>/' + cleanPath;
                }
                
                currentOrderProofUrl = imgSrc;
                $('#paymentpic').attr('src', imgSrc);
                
                $('#paymentpic_frame').off('click').on('click', function() {
                    openOverlayPreview(currentOrderProofUrl, 'Verified Documentation');
                });
                
                new bootstrap.Modal(document.getElementById('paymentModel')).show();
            },
            error: function(xhr) { 
                alert('Request failed. Infrastructure error: ' + xhr.statusText); 
            }
        });
    }

    /**
     * TDS / COMPLIANCE ACTION LOGIC
     */
    $(document).on('click', '.tds-btn', function () {
        const d = $(this).data();
        $('#tds_sale_id_display').text(d.sale);
        $('#tds_amount_display').text(parseFloat(d.tdsAmt).toLocaleString('en-IN', {minimumFractionDigits:2}));
        $('#tds_payment_id').val(d.id);
        
        $('#tds_result_alert').addClass('d-none').html('');
        $('#tds_upload_progress').addClass('d-none');
        $('#tdsUploadForm')[0].reset();
        $('#zone_challan_text').text('Upload Govt PDF/Image').parent().css('background', '');
        $('#zone_receipt_text').text('Upload Bank Receipt').parent().css('background', '');

        if (d.tdsStatus === 'Paid' || d.tdsStatus === 'Submitted') {
            const statusClass = d.tdsStatus === 'Paid' ? 'paid' : 'submitted';
            $('#tds_status_display').html('<span class="tds-badge '+statusClass+'">'+d.tdsStatus+'</span>');
            $('#view_challan_no').text(d.challan || 'NA');
            $('#view_tds_date').text(d.tdsDate || 'NA');
            
            $('#view_challan_link, #view_receipt_link').addClass('disabled').text('Retrieving records...');
            $.getJSON('<?= site_url('payments/gettdsdetails') ?>/' + d.id, function(res) {
                if (res.success) {
                    // RESOLVE TDS IMAGE PATHS (Ensuring site/public/public/ structure)
                    currentChallanUrl = '<?= base_url('public') ?>/' + res.challan_file;
                    currentReceiptUrl = '<?= base_url('public') ?>/' + res.receipt_file;
                    $('#view_challan_link').removeClass('disabled').html('<i class="mdi mdi-file-pdf-box text-danger"></i> Open TDS Challan');
                    $('#view_receipt_link').removeClass('disabled').html('<i class="mdi mdi-receipt text-primary"></i> Open Payment Receipt');
                } else {
                    $('#view_challan_link, #view_receipt_link').text('Files Missing in System');
                }
            });

            $('#tds_view_section').removeClass('d-none');
            $('#tds_form_section, #tds_submit_btn').addClass('d-none');
        } else {
            $('#tds_status_display').html('<span class="tds-badge pending">Outstanding</span>');
            $('#tds_view_section').addClass('d-none');
            $('#tds_form_section, #tds_submit_btn').removeClass('d-none');
        }
        new bootstrap.Modal(document.getElementById('tdsModal')).show();
    });

    /**
     * DYNAMIC FILE PREVIEW HELPER (OVERLAY - NO NEW PAGE)
     */
    function openOverlayPreview(url, title) {
        if (!url) return;
        const ext = url.split('.').pop().toLowerCase();
        const content = $('#preview_body_content');
        $('#preview_title').text(title);
        content.html('<div class="p-5 text-center"><div class="spinner-border text-indigo" role="status"></div></div>');
        if (ext === 'pdf') {
            content.html(`<iframe src="${url}#toolbar=0&navpanes=0" id="preview_container" style="width:100%; height:80vh;"></iframe>`);
        } else {
            content.html(`<div class="p-3 text-center"><img src="${url}" id="preview_image" class="img-fluid" onerror="this.src='https://placehold.co/800x600?text=Preview+Generation+Failed'"></div>`);
        }
        new bootstrap.Modal(document.getElementById('tdsFilePreviewModal')).show();
    }

    function previewFile(type) {
        const url = type === 'challan' ? currentChallanUrl : currentReceiptUrl;
        const title = type === 'challan' ? 'Compliance: TDS Challan' : 'Compliance: Payment Receipt';
        openOverlayPreview(url, title);
    }

    function updateZoneText(id, input) {
        if (input.files[0]) {
            $('#' + id).text(input.files[0].name).parent().css({'background': '#f0fdf4','border-style': 'solid','border-color': '#10b981'});
        }
    }

    /**
     * AJAX SUBMISSION
     */
    function submitTdsChallan() {
        const form = $('#tdsUploadForm')[0];
        if(!form.checkValidity()) { form.reportValidity(); return; }
        const fd = new FormData(form);
        $('#tds_upload_progress').removeClass('d-none');
        $('#tds_submit_btn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span> Transmitting...');

        $.ajax({
            url: '<?= site_url('payments/savetdschallan') ?>',
            type: 'POST', data: fd, processData: false, contentType: false,
            xhr: function() {
                const xhr = new XMLHttpRequest();
                xhr.upload.addEventListener("progress", e => {
                    if(e.lengthComputable) {
                        const pct = Math.round((e.loaded / e.total) * 100);
                        $('#tds_progress_bar').css('width', pct + '%');
                        $('#tds_progress_text').text(pct + '%');
                    }
                });
                return xhr;
            },
            success: function(res) {
                if(res.success) {
                    $('#tds_result_alert').removeClass('d-none alert-danger').addClass('alert alert-success').html('<strong>Documentation Submitted!</strong> Records updated.');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    alert('Error: ' + res.message);
                    $('#tds_submit_btn').prop('disabled', false).html('Submit Documentation');
                    $('#tds_upload_progress').addClass('d-none');
                }
            }
        });
    }
    </script>
</body>
</html>