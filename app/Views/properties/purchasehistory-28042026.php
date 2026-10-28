<?= view('layouts/header'); ?>

    <!-- Plugins CSS -->
    <link href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css')?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/select2/css/select2.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/multiselect/css/multi-select.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
    <script src="<?= base_url('assets/js/config.js?v=20261026');?>"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

    <style>
        /* =============================================
           PURCHASE HISTORY — MODERN REDESIGN
        ============================================= */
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
            --ph-shadow-sm:   0 1px 3px rgba(0,0,0,.06);
            --ph-shadow:      0 4px 16px rgba(0,0,0,.08);
            --ph-shadow-lg:   0 12px 40px rgba(0,0,0,.12);
            --ph-radius:      14px;
            --ph-radius-sm:   8px;
        }

        .content-page { background: var(--ph-bg) !important; }
        .content       { padding: 0 !important; }

        /* ---- Hero ---- */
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

        /* ---- Stat cards ---- */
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

        /* ---- Body / card ---- */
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

        /* ---- DataTable overrides ---- */
        #purchaseHistoryTable_wrapper .dataTables_filter input {
            border: 1.5px solid var(--ph-border); border-radius: var(--ph-radius-sm);
            padding: 7px 12px; font-size: 13px; font-family: 'DM Sans', sans-serif; outline: none; transition: border-color .2s;
        }
        #purchaseHistoryTable_wrapper .dataTables_filter input:focus {
            border-color: var(--ph-accent); box-shadow: 0 0 0 3px rgba(79,70,229,.1);
        }
        #purchaseHistoryTable_wrapper .dataTables_length select {
            border: 1.5px solid var(--ph-border); border-radius: var(--ph-radius-sm); padding: 6px 10px;
            font-size: 13px; font-family: 'DM Sans', sans-serif;
        }
        #purchaseHistoryTable_wrapper .dataTables_info,
        #purchaseHistoryTable_wrapper .dataTables_length,
        #purchaseHistoryTable_wrapper .dataTables_filter {
            font-size: 12.5px; color: var(--ph-muted); font-family: 'DM Sans', sans-serif; padding: 14px 24px;
        }
        #purchaseHistoryTable_wrapper .dataTables_paginate { padding: 12px 24px; }
        #purchaseHistoryTable_wrapper .paginate_button {
            border-radius: 6px !important; font-size: 12.5px !important; font-family: 'DM Sans', sans-serif !important;
        }
        #purchaseHistoryTable_wrapper .paginate_button.current,
        #purchaseHistoryTable_wrapper .paginate_button.current:hover {
            background: var(--ph-accent) !important; border-color: var(--ph-accent) !important; color: #fff !important;
        }

        /* ---- Table ---- */
        #purchaseHistoryTable { font-family: 'DM Sans', sans-serif; font-size: 13px; border-collapse: separate; border-spacing: 0; width: 100% !important; }
        #purchaseHistoryTable thead tr th {
            background: #f8f9fc; color: var(--ph-muted); font-size: 11px; font-weight: 700;
            text-transform: uppercase; letter-spacing: .6px; padding: 12px 16px;
            border-bottom: 1.5px solid var(--ph-border); border-top: none; white-space: nowrap;
        }
        #purchaseHistoryTable tbody tr { transition: background .15s; }
        #purchaseHistoryTable tbody tr:hover { background: #f8f9ff !important; }
        #purchaseHistoryTable tbody td { padding: 13px 16px; border-bottom: 1px solid var(--ph-border); vertical-align: middle; color: var(--ph-text); }
        #purchaseHistoryTable tbody tr:last-child td { border-bottom: none; }

        /* ---- Cell components ---- */
        .sale-chip {
            font-family: 'DM Mono', monospace; font-size: 12px; font-weight: 500;
            background: var(--ph-accent-soft); color: var(--ph-accent);
            padding: 4px 10px; border-radius: 20px; white-space: nowrap; display: inline-block;
        }
        .role-pill { display: inline-flex; align-items: center; gap: 5px; font-size: 11.5px; font-weight: 600; padding: 4px 10px; border-radius: 20px; }
        .role-pill.broker   { background: #f1f5f9; color: #475569; }
        .role-pill.investor { background: var(--ph-blue-soft); color: #1d4ed8; }
        .role-pill i { font-size: 12px; }

        .amt { font-family: 'DM Mono', monospace; font-size: 13px; font-weight: 500; color: var(--ph-text); }
        .amt .sym { font-size: 11px; color: var(--ph-muted); margin-right: 1px; }

        .mode-badge { display: inline-flex; align-items: center; gap: 4px; font-size: 11px; font-weight: 600; padding: 3px 9px; border-radius: 6px; border: 1px solid; }
        .mode-badge.upi    { background:#f0fdf4; color:#166534; border-color:#bbf7d0; }
        .mode-badge.bank   { background:#eff6ff; color:#1e40af; border-color:#bfdbfe; }
        .mode-badge.emi    { background:#fefce8; color:#854d0e; border-color:#fef08a; }
        .mode-badge.coupon { background:#fdf4ff; color:#7e22ce; border-color:#e9d5ff; }

        .st-badge { display: inline-flex; align-items: center; gap: 5px; font-size: 11.5px; font-weight: 600; padding: 5px 11px; border-radius: 20px; }
        .st-badge::before { content:''; width:6px; height:6px; border-radius:50%; flex-shrink:0; }
        .st-badge.verified   { background: var(--ph-green-soft); color: #065f46; }
        .st-badge.verified::before   { background: var(--ph-green); }
        .st-badge.unverified { background: var(--ph-amber-soft); color: #92400e; }
        .st-badge.unverified::before { background: var(--ph-amber); }
        .st-badge.rejected   { background: var(--ph-red-soft);   color: #991b1b; }
        .st-badge.rejected::before   { background: var(--ph-red); }

        .tds-cell { display: flex; flex-direction: column; gap: 5px; align-items: flex-start; }
        .tds-na   { font-size: 11px; color: #9ca3af; font-weight: 500; letter-spacing: .3px; }
        .tds-badge { font-size: 10.5px; font-weight: 700; padding: 3px 8px; border-radius: 20px; text-transform: uppercase; letter-spacing: .4px; }
        .tds-badge.paid    { background: var(--ph-green-soft); color: #065f46; }
        .tds-badge.pending { background: var(--ph-amber-soft); color: #92400e; }

        .btn-tds-submit {
            display: inline-flex; align-items: center; gap: 5px; font-size: 11.5px; font-weight: 600;
            padding: 5px 12px; border-radius: 7px; border: 1.5px solid var(--ph-amber);
            background: var(--ph-amber-soft); color: #92400e; cursor: pointer; transition: all .18s; white-space: nowrap;
        }
        .btn-tds-submit:hover { background: var(--ph-amber); color: #fff; }

        .btn-tds-view {
            display: inline-flex; align-items: center; gap: 5px; font-size: 11.5px; font-weight: 600;
            padding: 5px 12px; border-radius: 7px; border: 1.5px solid #93c5fd;
            background: var(--ph-blue-soft); color: #1e40af; cursor: pointer; transition: all .18s; white-space: nowrap;
        }
        .btn-tds-view:hover { background: var(--ph-blue); color: #fff; border-color: var(--ph-blue); }

        .btn-detail {
            display: inline-flex; align-items: center; gap: 5px; font-size: 11.5px; font-weight: 600;
            padding: 6px 14px; border-radius: 7px; border: 1.5px solid #c7d2fe;
            background: var(--ph-accent-soft); color: var(--ph-accent); cursor: pointer; transition: all .18s; white-space: nowrap;
        }
        .btn-detail:hover { background: var(--ph-accent); color: #fff; border-color: var(--ph-accent); }

        .date-text { font-size: 12.5px; color: var(--ph-muted); white-space: nowrap; }

        /* ---- Payment modal ---- */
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
        @media (max-width: 768px) { .pay-modal-grid { grid-template-columns: 1fr; } }

        .pay-modal-details { padding: 24px; border-right: 1px solid var(--ph-border); }
        .pay-modal-receipt { padding: 24px; }
        .pay-modal-section-title { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .8px; color: var(--ph-muted); margin-bottom: 16px; }

        .pay-detail-row { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid var(--ph-border); gap: 12px; }
        .pay-detail-row:last-child { border-bottom: none; }
        .pay-detail-label { font-size: 12px; color: var(--ph-muted); font-weight: 500; flex-shrink: 0; }
        .pay-detail-value { font-size: 13px; font-weight: 600; color: var(--ph-text); text-align: right; }

        .pay-receipt-frame { border-radius: 10px; overflow: hidden; border: 1.5px solid var(--ph-border); background: #f8f9fc; }
        .pay-receipt-frame img { width: 100%; height: auto; display: block; max-height: 340px; object-fit: contain; }
        .pay-receipt-label { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: .6px; color: var(--ph-muted); padding: 8px 12px; background: #f0f2f8; border-top: 1px solid var(--ph-border); text-align: center; }

        /* ---- TDS modal ---- */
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
            border: 2px dashed var(--ph-border); border-radius: var(--ph-radius-sm); padding: 20px;
            text-align: center; cursor: pointer; transition: border-color .2s, background .2s; position: relative; overflow: hidden;
        }
        .tds-upload-zone:hover { border-color: #10b981; background: #f0fdf4; }
        .tds-upload-zone input[type=file] { position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%; }
        .tds-upload-icon { font-size: 26px; color: var(--ph-muted); margin-bottom: 6px; }
        .tds-upload-text { font-size: 12px; color: var(--ph-muted); font-weight: 500; }
        .tds-upload-hint { font-size: 10.5px; color: #9ca3af; margin-top: 3px; }

        .tds-view-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        @media (max-width: 576px) { .tds-view-grid { grid-template-columns: 1fr; } }

        .tds-info-card { background: #f8f9fc; border: 1px solid var(--ph-border); border-radius: 10px; padding: 14px 16px; }
        .tds-info-key   { font-size: 10.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; color: var(--ph-muted); margin-bottom: 4px; }
        .tds-info-value { font-size: 14px; font-weight: 600; color: var(--ph-text); font-family: 'DM Mono', monospace; }

        .tds-file-link {
            display: flex; align-items: center; gap: 8px; padding: 10px 14px;
            border-radius: 9px; border: 1.5px solid var(--ph-border); background: #fff;
            color: var(--ph-text); text-decoration: none; font-size: 13px; font-weight: 600; transition: all .18s;
        }
        .tds-file-link:hover { border-color: var(--ph-accent); background: var(--ph-accent-soft); color: var(--ph-accent); }
        .tds-file-link i { font-size: 18px; }

        .tds-submit-btn {
            display: inline-flex; align-items: center; gap: 8px; padding: 11px 24px;
            background: #10b981; color: #fff; border: none; border-radius: var(--ph-radius-sm);
            font-size: 14px; font-weight: 600; font-family: 'DM Sans', sans-serif; cursor: pointer; transition: background .2s, transform .15s;
        }
        .tds-submit-btn:hover    { background: #059669; transform: translateY(-1px); }
        .tds-submit-btn:disabled { background: #9ca3af; cursor: not-allowed; transform: none; }

        .tds-prog-wrap { margin-top: 14px; background: #e5e7eb; border-radius: 99px; height: 6px; overflow: hidden; }
        .tds-prog-bar  { height: 6px; border-radius: 99px; background: linear-gradient(90deg, #10b981, #34d399); transition: width .3s; width: 0%; }

        @media (max-width: 768px) {
            .ph-hero   { padding: 24px 16px 72px; }
            .ph-stats-row { padding: 0 16px; }
            .ph-body   { padding: 24px 16px 40px; }
        }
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

                <?php
                    $uv     = esc(session()->get('verified'));
                    $uarray = [2,3,6,7,8,9];
                if (in_array($uv, $uarray)):

                    // Pre-compute summary stats
                    $totalSpend  = 0; $totalUnits = 0; $approvedCnt = 0; $tdsPendingCnt = 0;
                    foreach ($payments as $p) {
                        $totalSpend += (float)($p['amount_paid'] ?? 0);
                        $totalUnits += (int)($p['sold_units']   ?? 0);
                        if (($p['status'] ?? '') === 'Approved') $approvedCnt++;
                        $tA = (float)($p['tds_amount'] ?? 0);
                        $tP = (float)($p['tds_percentage'] ?? 0);
                        if ($tA == 0 && $tP > 0) $tA = round((float)($p['amount_paid'] ?? 0) * $tP / 100, 2);
                        if ($tA > 0 && trim($p['tds_status'] ?? '') !== 'Paid') $tdsPendingCnt++;
                    }
                ?>

                <!-- HERO -->
                <div class="ph-hero">
                    <div class="ph-hero-content">
                        <div class="ph-breadcrumb">
                            <a href="#">GSIPL</a><span>/</span><a href="#">Pages</a><span>/</span><span>My Purchase History</span>
                        </div>
                        <h1 class="ph-hero-title">My Purchase History</h1>
                        <p class="ph-hero-sub">All your investment transactions in one place</p>
                    </div>
                </div>

                <!-- STAT CARDS -->
                <div class="ph-stats-row">
                    <div class="ph-stat">
                        <div class="ph-stat-icon indigo"><i class="mdi mdi-currency-inr"></i></div>
                        <div>
                            <div class="ph-stat-label">Total Invested</div>
                            <div class="ph-stat-value"><small>₹</small><?= number_format($totalSpend, 0) ?></div>
                        </div>
                    </div>
                    <div class="ph-stat">
                        <div class="ph-stat-icon green"><i class="mdi mdi-check-circle-outline"></i></div>
                        <div>
                            <div class="ph-stat-label">Verified Payments</div>
                            <div class="ph-stat-value"><?= $approvedCnt ?> <small>/ <?= count($payments) ?></small></div>
                        </div>
                    </div>
                    <div class="ph-stat">
                        <div class="ph-stat-icon blue"><i class="mdi mdi-home-city-outline"></i></div>
                        <div>
                            <div class="ph-stat-label">Units Purchased</div>
                            <div class="ph-stat-value"><?= $totalUnits ?></div>
                        </div>
                    </div>
                    <div class="ph-stat">
                        <div class="ph-stat-icon amber"><i class="mdi mdi-file-clock-outline"></i></div>
                        <div>
                            <div class="ph-stat-label">TDS Pending</div>
                            <div class="ph-stat-value"><?= $tdsPendingCnt ?> <small>challan(s)</small></div>
                        </div>
                    </div>
                </div>

                <!-- MAIN BODY -->
                <div class="ph-body">
                    <?= csrf_field() ?>

                    <div class="ph-card">
                        <div class="ph-card-header">
                            <h5 class="ph-card-title">
                                <i class="mdi mdi-receipt-text-outline"></i> Payment Transactions
                            </h5>
                            <span style="font-size:12px;color:var(--ph-muted);font-family:'DM Sans',sans-serif"><?= count($payments) ?> record(s)</span>
                        </div>

                        <div style="overflow-x:auto">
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

                                    // Status
                                    switch ($payment['status'] ?? '') {
                                        case 'Approved': $statusHtml = '<span class="st-badge verified">Verified</span>';     break;
                                        case 'Rejected': $statusHtml = '<span class="st-badge rejected">Rejected</span>';     break;
                                        default:         $statusHtml = '<span class="st-badge unverified">Unverified</span>'; break;
                                    }

                                    // Payment mode
                                    $pm        = $payment['payment_method'] ?? '';
                                    $pmLower   = strtolower($pm);
                                    $modeClass = str_contains($pmLower,'upi') ? 'upi' : (str_contains($pmLower,'bank') ? 'bank' : (str_contains($pmLower,'emi') ? 'emi' : 'coupon'));
                                    $modeIcon  = ['upi'=>'mdi-contactless-payment','bank'=>'mdi-bank-outline','emi'=>'mdi-calendar-month-outline','coupon'=>'mdi-ticket-percent-outline'][$modeClass];
                                    $modeHtml  = '<span class="mode-badge '.$modeClass.'"><i class="mdi '.$modeIcon.'"></i>'.esc($pm).'</span>';

                                    // Role
                                    $biLower  = strtolower(trim($payment['broker_investor'] ?? ''));
                                    $roleHtml = $biLower === 'investor'
                                        ? '<span class="role-pill investor"><i class="mdi mdi-trending-up"></i>Investor</span>'
                                        : '<span class="role-pill broker"><i class="mdi mdi-account-tie-outline"></i>Broker</span>';

                                    // TDS
                                    $tdsAmt    = (float)($payment['tds_amount']      ?? 0);
                                    $tdsPct    = (float)($payment['tds_percentage']  ?? 0);
                                    $amtPaid   = (float)($payment['amount_paid']     ?? 0);
                                    if ($tdsAmt == 0 && $tdsPct > 0) $tdsAmt = round($amtPaid * $tdsPct / 100, 2);
                                    $tdsStat   = trim($payment['tds_status']       ?? 'Pending');
                                    $challanNo = $payment['tds_challan_no']         ?? '';
                                    $tdsDate   = $payment['tds_payment_date']       ?? '';
                                    $paymentId = $payment['id'] ?? $payment['payment_id'] ?? 0;

                                    if ($tdsAmt > 0) {
                                        if ($tdsStat === 'Paid') {
                                            $tdsHtml = '<div class="tds-cell">
                                                <span class="tds-badge paid">Paid</span>
                                                <button type="button" class="btn-tds-view tds-btn"
                                                    data-id="'.esc($paymentId).'" data-sale="'.esc($payment['sale_id']).'"
                                                    data-tds-amt="'.esc($tdsAmt).'" data-tds-status="Paid"
                                                    data-challan="'.esc($challanNo).'" data-tds-date="'.esc($tdsDate).'">
                                                    <i class="mdi mdi-eye-outline"></i> View
                                                </button></div>';
                                        } else {
                                            $tdsHtml = '<div class="tds-cell">
                                                <span class="tds-badge pending">Pending</span>
                                                <button type="button" class="btn-tds-submit tds-btn"
                                                    data-id="'.esc($paymentId).'" data-sale="'.esc($payment['sale_id']).'"
                                                    data-tds-amt="'.esc($tdsAmt).'" data-tds-status="Pending"
                                                    data-challan="" data-tds-date="">
                                                    <i class="mdi mdi-upload-outline"></i> Submit
                                                </button></div>';
                                        }
                                    } else {
                                        $tdsHtml = '<span class="tds-na">— N/A —</span>';
                                    }
                                ?>
                                <tr>
                                    <td><span class="sale-chip"><?= esc($payment['sale_id']) ?></span></td>
                                    <td><?= $roleHtml ?></td>
                                    <td style="font-weight:600;text-align:center"><?= esc($payment['sold_units']) ?></td>
                                    <td style="font-weight:500"><?= esc($payment['project_name']) ?></td>
                                    <td><span class="date-text"><?= esc($payment['created_date']) ?></span></td>
                                    <td><span class="amt"><span class="sym">₹</span><?= number_format((float)$payment['amount_billed'], 2) ?></span></td>
                                    <td><span class="amt"><span class="sym">₹</span><?= number_format((float)$payment['amount_paid'],   2) ?></span></td>
                                    <td><?= $modeHtml ?></td>
                                    <td><?= $statusHtml ?></td>
                                    <td><?= $tdsHtml ?></td>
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
                        </div><!-- overflow-x -->
                    </div><!-- ph-card -->
                </div><!-- ph-body -->

                <!-- ============ PAYMENT DETAIL MODAL ============ -->
                <div class="modal fade" id="paymentModel" tabindex="-1" aria-labelledby="paymentModelLabel"
                     data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
                    <div class="modal-dialog modal-xl modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="paymentModelLabel">
                                    <i class="mdi mdi-receipt-text-outline me-2"></i>Payment Details
                                </h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="pay-modal-hero">
                                    <div>
                                        <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:var(--ph-muted);margin-bottom:6px">Payment Type</div>
                                        <span class="pay-modal-role" id="splan">—</span>
                                    </div>
                                    <div style="text-align:right">
                                        <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:var(--ph-muted);margin-bottom:4px">Amount Paid</div>
                                        <div class="pay-modal-amount"><span class="sym">₹</span><span id="samt">—</span></div>
                                    </div>
                                </div>
                                <div class="pay-modal-grid">
                                    <div class="pay-modal-details">
                                        <div class="pay-modal-section-title">Transaction Information</div>
                                        <div class="pay-detail-row"><span class="pay-detail-label">Account Holder</span><span class="pay-detail-value" id="username">—</span></div>
                                        <div class="pay-detail-row"><span class="pay-detail-label">Project</span><span class="pay-detail-value" id="project">—</span></div>
                                        <div class="pay-detail-row"><span class="pay-detail-label">Payment Date</span><span class="pay-detail-value" id="paydate">—</span></div>
                                        <div class="pay-detail-row"><span class="pay-detail-label">Payment Mode</span><span class="pay-detail-value" id="paymode">—</span></div>
                                        <div class="pay-detail-row"><span class="pay-detail-label">Transaction ID</span><span class="pay-detail-value" style="font-family:'DM Mono',monospace;font-size:12px" id="transid">—</span></div>
                                        <div class="pay-detail-row"><span class="pay-detail-label">Notes</span><span class="pay-detail-value" id="notes">—</span></div>
                                    </div>
                                    <div class="pay-modal-receipt">
                                        <div class="pay-modal-section-title">Payment Receipt</div>
                                        <div class="pay-receipt-frame">
                                            <img src="" alt="Payment Receipt" id="paymentpic">
                                            <div class="pay-receipt-label"><i class="mdi mdi-image-check-outline"></i> Uploaded Payment Proof</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ============ TDS CHALLAN MODAL ============ -->
                <div class="modal fade" id="tdsModal" tabindex="-1" aria-labelledby="tdsModalLabel"
                     data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="tdsModalLabel">
                                    <i class="mdi mdi-file-certificate-outline me-2"></i>TDS Challan Details
                                </h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="tds-summary-strip">
                                <div class="tds-summary-item"><span class="tds-summary-label">Sale ID</span><span class="tds-summary-val" id="tds_sale_id_display">—</span></div>
                                <div class="tds-summary-item"><span class="tds-summary-label">TDS Amount Due</span><span class="tds-summary-val">₹ <span id="tds_amount_display">—</span></span></div>
                                <div class="tds-summary-item"><span class="tds-summary-label">Status</span><span id="tds_status_display">—</span></div>
                            </div>
                            <div class="tds-modal-body">

                                <!-- VIEW MODE -->
                                <div id="tds_view_section" class="d-none">
                                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:18px">
                                        <i class="mdi mdi-check-decagram" style="font-size:20px;color:#10b981"></i>
                                        <span style="font-weight:700;color:#065f46;font-family:'DM Sans',sans-serif">TDS Payment Successfully Recorded</span>
                                    </div>
                                    <div class="tds-view-grid" style="margin-bottom:16px">
                                        <div class="tds-info-card"><div class="tds-info-key">Challan No.</div><div class="tds-info-value" id="view_challan_no">—</div></div>
                                        <div class="tds-info-card"><div class="tds-info-key">Payment Date</div><div class="tds-info-value" id="view_tds_date">—</div></div>
                                    </div>
                                    <div style="display:flex;gap:12px;flex-wrap:wrap">
                                        <a id="view_challan_link" href="#" target="_blank" class="tds-file-link">
                                            <i class="mdi mdi-file-pdf-box" style="color:#ef4444"></i> TDS Challan Document
                                        </a>
                                        <a id="view_receipt_link" href="#" target="_blank" class="tds-file-link">
                                            <i class="mdi mdi-receipt" style="color:#3b82f6"></i> Payment Receipt
                                        </a>
                                    </div>
                                </div>

                                <!-- UPLOAD FORM -->
                                <div id="tds_form_section">
                                    <form id="tdsUploadForm" enctype="multipart/form-data">
                                        <?= csrf_field() ?>
                                        <input type="hidden" id="tds_payment_id" name="payment_id" value="">

                                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-bottom:18px">
                                            <div>
                                                <label class="tds-form-label">Challan No. <span style="color:var(--ph-red)">*</span></label>
                                                <input type="text" class="tds-form-control" id="tds_challan_no" name="tds_challan_no" placeholder="e.g. 12345678901" required>
                                                <div style="font-size:11px;color:var(--ph-muted);margin-top:4px">Government TDS challan reference</div>
                                            </div>
                                            <div>
                                                <label class="tds-form-label">TDS Payment Date <span style="color:var(--ph-red)">*</span></label>
                                                <input type="text" class="tds-form-control" id="tds_payment_date" name="tds_payment_date" placeholder="DD-MM-YYYY" required>
                                            </div>
                                        </div>

                                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-bottom:18px">
                                            <div>
                                                <label class="tds-form-label">TDS Challan File <span style="color:var(--ph-red)">*</span></label>
                                                <div class="tds-upload-zone" id="zone_challan">
                                                    <input type="file" id="tds_challan_file" name="tds_challan_file" accept=".pdf,.jpg,.jpeg,.png" required onchange="updateZone('zone_challan',this)">
                                                    <div class="tds-upload-icon"><i class="mdi mdi-file-upload-outline"></i></div>
                                                    <div class="tds-upload-text" id="zone_challan_text">Click or drag to upload</div>
                                                    <div class="tds-upload-hint">PDF, JPG, PNG — max 5 MB</div>
                                                </div>
                                            </div>
                                            <div>
                                                <label class="tds-form-label">Payment Receipt <span style="color:var(--ph-red)">*</span></label>
                                                <div class="tds-upload-zone" id="zone_receipt">
                                                    <input type="file" id="tds_receipt_file" name="tds_receipt_file" accept=".pdf,.jpg,.jpeg,.png" required onchange="updateZone('zone_receipt',this)">
                                                    <div class="tds-upload-icon"><i class="mdi mdi-receipt-outline"></i></div>
                                                    <div class="tds-upload-text" id="zone_receipt_text">Click or drag to upload</div>
                                                    <div class="tds-upload-hint">PDF, JPG, PNG — max 5 MB</div>
                                                </div>
                                            </div>
                                        </div>

                                        <div id="tds_upload_progress" class="d-none" style="margin-bottom:12px">
                                            <div style="display:flex;justify-content:space-between;margin-bottom:6px">
                                                <span style="font-size:12px;color:var(--ph-muted);font-family:'DM Sans',sans-serif">Uploading files…</span>
                                                <span style="font-size:12px;font-weight:600;color:var(--ph-text);font-family:'DM Mono',monospace" id="tds_progress_text">0%</span>
                                            </div>
                                            <div class="tds-prog-wrap"><div class="tds-prog-bar" id="tds_progress_bar"></div></div>
                                        </div>

                                        <div id="tds_result_alert" class="d-none"></div>
                                    </form>
                                </div>

                            </div><!-- /.tds-modal-body -->
                            <div class="modal-footer" style="border-top:1px solid var(--ph-border);padding:16px 24px;gap:10px" id="tds_modal_footer">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="font-family:'DM Sans',sans-serif;font-size:13px;border-radius:8px">Close</button>
                                <button type="button" class="tds-submit-btn" id="tds_submit_btn" onclick="submitTdsChallan()">
                                    <i class="mdi mdi-cloud-upload-outline"></i> Submit TDS Details
                                </button>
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

    <script src="<?= site_url('assets/js/vendor.min.js') ?>"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="<?= base_url('assets/libs/datatables.net/js/jquery.dataTables.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-buttons/js/buttons.html5.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-buttons/js/buttons.print.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-select/js/dataTables.select.min.js') ?>"></script>
    <script src="<?= site_url('assets/libs/select2/js/select2.min.js') ?>"></script>
    <script src="<?= site_url('assets/js/app.js?v=20261026') ?>"></script>

    <script>
    "use strict";

    $('#purchaseHistoryTable').DataTable({
        lengthMenu : [[10, 25, 50, 100, -1],[10, 25, 50, 100,"All"]],
        pageLength : 25,
        processing : true,
        responsive : true,
        language   : {
            search              : '',
            searchPlaceholder   : 'Search transactions…',
            lengthMenu          : 'Show _MENU_ entries',
            info                : 'Showing _START_ – _END_ of _TOTAL_ transactions',
            emptyTable          : 'No transactions found.',
        },
        columnDefs : [{ orderable: false, targets: [9, 10] }],
    });

    function showPayment() {
        const btn = event.target.closest('.action-button');
        if (!btn) return;
        const dataId = btn.getAttribute('data-id');
        const apiUrl = '<?= site_url('payments/getpaydetails') ?>/' + dataId;
        $.ajax({
            url: apiUrl, method: 'GET', dataType: 'json',
            success: function(response) {
                const p = response.response.payments;
                document.getElementById('username').textContent = p.first_name + ' ' + p.last_name;
                document.getElementById('project').textContent  = response.bi.bi === 'Investor' ? p.project_name : 'Broker Registration';
                document.getElementById('paydate').textContent  = p.payment_date;
                document.getElementById('paymode').textContent  = p.payment_method;
                document.getElementById('transid').textContent  = p.transaction_id || '—';
                document.getElementById('splan').textContent    = p.broinv;
                document.getElementById('samt').textContent     = parseFloat(p.amount_paid).toLocaleString('en-IN', {minimumFractionDigits:2});
                document.getElementById('notes').textContent    = p.notes || '—';
                document.getElementById('paymentpic').src       = '<?= site_url() ?>' + p.payment_pic;
                new bootstrap.Modal(document.getElementById('paymentModel'), {backdrop:'static',keyboard:false}).show();
            },
            error: function() { alert('Could not load payment details. Please try again.'); }
        });
    }

    $(document).on('click', '.tds-btn', function () {
        const btn       = $(this);
        const paymentId = btn.data('id');
        const saleId    = btn.data('sale');
        const tdsAmt    = btn.data('tds-amt');
        const tdsStatus = btn.data('tds-status');
        const challanNo = btn.data('challan');
        const tdsDate   = btn.data('tds-date');

        $('#tds_sale_id_display').text(saleId);
        $('#tds_amount_display').text(parseFloat(tdsAmt).toLocaleString('en-IN',{minimumFractionDigits:2}));
        $('#tds_result_alert').addClass('d-none').html('');
        $('#tds_upload_progress').addClass('d-none');
        $('#tdsUploadForm')[0].reset();
        $('#zone_challan_text').text('Click or drag to upload');
        $('#zone_receipt_text').text('Click or drag to upload');
        $('#zone_challan, #zone_receipt').css({borderColor:'',background:''});

        if (tdsStatus === 'Paid') {
            $('#tds_status_display').html('<span class="tds-badge paid">Paid</span>');
            $('#view_challan_no').text(challanNo || '—');
            $('#view_tds_date').text(tdsDate || '—');
            $.getJSON('<?= site_url('payments/gettdsdetails') ?>/' + paymentId, function(res) {
                if (res.success) {
                    $('#view_challan_link').attr('href', '<?= site_url() ?>' + res.challan_file);
                    $('#view_receipt_link').attr('href', '<?= site_url() ?>' + res.receipt_file);
                }
            });
            $('#tds_view_section').removeClass('d-none');
            $('#tds_form_section').addClass('d-none');
            $('#tds_submit_btn').addClass('d-none');
        } else {
            $('#tds_status_display').html('<span class="tds-badge pending">Pending</span>');
            $('#tds_payment_id').val(paymentId);
            $('#tds_view_section').addClass('d-none');
            $('#tds_form_section').removeClass('d-none');
            $('#tds_submit_btn').removeClass('d-none');
        }

        new bootstrap.Modal(document.getElementById('tdsModal'), {backdrop:'static',keyboard:false}).show();
    });

    function updateZone(zoneId, input) {
        if (input.files && input.files[0]) {
            document.getElementById(zoneId + '_text').textContent = input.files[0].name;
            document.getElementById(zoneId).style.borderColor = '#10b981';
            document.getElementById(zoneId).style.background  = '#f0fdf4';
        }
    }

    function submitTdsChallan() {
        const challan  = $('#tds_challan_no').val().trim();
        const date     = $('#tds_payment_date').val().trim();
        const chalFile = $('#tds_challan_file')[0].files.length;
        const recFile  = $('#tds_receipt_file')[0].files.length;

        if (!challan || !date || !chalFile || !recFile) {
            showTdsAlert('danger', '<i class="mdi mdi-alert-circle-outline me-1"></i> Please fill all fields and upload both files.');
            return;
        }

        const formData = new FormData(document.getElementById('tdsUploadForm'));
        const csrfName = '<?= csrf_token() ?>';
        formData.set(csrfName, $('input[name="' + csrfName + '"]').val());

        $('#tds_upload_progress').removeClass('d-none');
        $('#tds_progress_bar').css('width','0%');
        $('#tds_progress_text').text('0%');
        $('#tds_submit_btn').prop('disabled',true).html('<span class="spinner-border spinner-border-sm me-1" style="width:14px;height:14px"></span> Uploading…');

        $.ajax({
            url: '<?= site_url('payments/savetdschallan') ?>',
            method: 'POST', data: formData, contentType: false, processData: false,
            xhr: function() {
                const xhr = new XMLHttpRequest();
                xhr.upload.addEventListener('progress', function(e) {
                    if (e.lengthComputable) {
                        const pct = Math.round((e.loaded / e.total) * 100);
                        $('#tds_progress_bar').css('width', pct + '%');
                        $('#tds_progress_text').text(pct + '%');
                    }
                });
                return xhr;
            },
            success: function(res) {
                $('#tds_upload_progress').addClass('d-none');
                $('#tds_submit_btn').prop('disabled',false).html('<i class="mdi mdi-cloud-upload-outline"></i> Submit TDS Details');
                if (res.success) {
                    showTdsAlert('success','<i class="mdi mdi-check-circle-outline me-1"></i> TDS details saved! Refreshing…');
                    $('#tds_submit_btn').addClass('d-none');
                    setTimeout(() => location.reload(), 2000);
                } else {
                    showTdsAlert('danger','<i class="mdi mdi-alert-circle-outline me-1"></i> ' + (res.message || 'Upload failed. Try again.'));
                }
            },
            error: function() {
                $('#tds_upload_progress').addClass('d-none');
                $('#tds_submit_btn').prop('disabled',false).html('<i class="mdi mdi-cloud-upload-outline"></i> Submit TDS Details');
                showTdsAlert('danger','<i class="mdi mdi-alert-circle-outline me-1"></i> Server error. Please try again later.');
            }
        });
    }

    function showTdsAlert(type, html) {
        const s = type === 'success'
            ? 'background:#f0fdf4;border:1.5px solid #86efac;color:#065f46'
            : 'background:#fef2f2;border:1.5px solid #fca5a5;color:#991b1b';
        $('#tds_result_alert').removeClass('d-none')
            .attr('style', s + ';padding:12px 16px;border-radius:8px;font-size:13px;font-weight:600;font-family:\'DM Sans\',sans-serif')
            .html(html);
    }
    </script>

</body>
</html>