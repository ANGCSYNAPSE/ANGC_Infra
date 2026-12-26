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
            --ph-accent:      #333333;
            --ph-accent-soft: #dbeafe;
            --ph-green:       #1d4ed8;
            --ph-green-soft:  #eff6ff;
            --ph-amber:       #60a5fa;
            --ph-amber-soft:  #dbeafe;
            --ph-red:         #dd5c7a;
            --ph-red-soft:    #fdecf0;
            --ph-blue:        #2563eb;
            --ph-blue-soft:   #bfdbfe;
            --ph-indigo:      #333333;
            --ph-indigo-soft: #dbeafe;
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
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 55%, #1d4ed8 100%);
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
        #purchaseHistoryTable tbody tr:hover { background: #f5f9ff !important; }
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
        .st-badge.verified   { background: var(--ph-green-soft); color: #1e40af; }
        .st-badge.verified::before   { background: var(--ph-green); }
        .st-badge.unverified { background: var(--ph-amber-soft); color: #1e40af; }
        .st-badge.unverified::before { background: var(--ph-amber); }
        .st-badge.rejected   { background: var(--ph-red-soft);   color: #b23a57; }
        .st-badge.rejected::before   { background: var(--ph-red); }

        .tds-cell { display: flex; flex-direction: column; gap: 5px; align-items: flex-start; }
        .tds-badge { font-size: 10.5px; font-weight: 700; padding: 3px 8px; border-radius: 20px; text-transform: uppercase; letter-spacing: .4px; }
        .tds-badge.paid    { background: var(--ph-green-soft); color: #1e40af; }
        .tds-badge.pending { background: var(--ph-amber-soft); color: #1e40af; }
        .tds-badge.submitted { background: var(--ph-indigo-soft); color: #1d4ed8; }

        .btn-tds-submit, .btn-tds-view, .btn-detail {
            display: inline-flex; align-items: center; gap: 5px; font-size: 11.5px; font-weight: 600;
            padding: 5px 12px; border-radius: 7px; transition: all .18s; white-space: nowrap; cursor: pointer;
        }
        .btn-tds-submit { border: 1.5px solid var(--ph-amber); background: var(--ph-amber-soft); color: #1e40af; }
        .btn-tds-submit:hover { background: var(--ph-amber); color: #fff; }
        .btn-tds-view { border: 1.5px solid #93c5fd; background: var(--ph-blue-soft); color: #1d4ed8; }
        .btn-tds-view:hover { background: var(--ph-blue); color: #fff; border-color: var(--ph-blue); }
        .btn-detail { border: 1.5px solid #bfdbfe; background: var(--ph-accent-soft); color: var(--ph-accent); padding: 6px 14px; }
        .btn-detail:hover { background: var(--ph-accent); color: #fff; border-color: var(--ph-accent); }
        .btn-detail.btn-receipt { border-color: #bfdbfe; background: #eff6ff; color: #1e40af; }
        .btn-detail.btn-receipt:hover { background: #1d4ed8; color: #fff; border-color: #1d4ed8; }

        .ph-refund-btn {
            display: inline-flex; align-items: center; gap: 5px; white-space: nowrap;
            font-size: 11.5px; font-weight: 600; padding: 6px 12px; border-radius: 7px; cursor: pointer;
            border: 1.5px solid #f6c3cf; background: var(--ph-red-soft); color: #b23a57; transition: all .18s;
        }
        .ph-refund-btn:hover { background: var(--ph-red); color: #fff; border-color: var(--ph-red); }
        .ph-registered {
            display: inline-flex; align-items: center; gap: 5px; white-space: nowrap;
            font-size: 11px; font-weight: 600; padding: 5px 10px; border-radius: 7px;
            background: var(--ph-green-soft); color: #1e40af;
        }
        .ph-na {
            display: inline-flex; align-items: center; gap: 5px; white-space: nowrap;
            font-size: 11px; font-weight: 500; padding: 5px 10px; border-radius: 7px;
            background: #f3f4f6; color: #9ca3af;
        }
        .ph-requested {
            display: inline-flex; align-items: center; gap: 5px; white-space: nowrap;
            font-size: 11px; font-weight: 600; padding: 5px 10px; border-radius: 7px;
            background: var(--ph-amber-soft); color: #1e40af;
        }
        .ph-rejected-refund {
            display: inline-flex; align-items: center; gap: 5px; white-space: nowrap;
            font-size: 11px; font-weight: 600; padding: 5px 10px; border-radius: 7px;
            background: var(--ph-red-soft); color: #b23a57;
        }
        .ph-refund-actions { display: inline-flex; flex-direction: column; align-items: flex-start; gap: 5px; }
        .ph-doc-btn {
            display: inline-flex; align-items: center; gap: 5px; white-space: nowrap; cursor: pointer;
            font-size: 11px; font-weight: 600; padding: 5px 10px; border-radius: 7px; transition: all .18s;
        }
        .ph-upload-btn { border: 1.5px solid #93c5fd; background: #dbeafe; color: #1d4ed8; }
        .ph-upload-btn:hover { background: #1d4ed8; color: #fff; border-color: #1d4ed8; }
        .ph-cancel-btn { border: 1.5px solid #e5e7eb; background: #fff; color: #6b7280; }
        .ph-cancel-btn:hover { background: #dd5c7a; color: #fff; border-color: #dd5c7a; }
        .ph-reapply-btn { border: 1.5px solid #f6c3cf; background: #fff; color: #b23a57; }
        .ph-reapply-btn:hover { background: #b23a57; color: #fff; border-color: #b23a57; }
        .ph-doc-ok {
            display: inline-flex; align-items: center; gap: 5px; white-space: nowrap;
            font-size: 11px; font-weight: 600; padding: 5px 10px; border-radius: 7px;
            background: var(--ph-green-soft); color: #1e40af;
        }
        .ph-flash {
            margin: 0 0 4px; padding: 12px 16px; border-radius: 10px; font-size: 13px;
            display: flex; align-items: center; gap: 9px; font-family: 'DM Sans', sans-serif;
        }
        .ph-flash.ok  { background: var(--ph-green-soft); color: #1e40af; }
        .ph-flash.err { background: var(--ph-red-soft);   color: #b23a57; }

        .date-text { font-size: 12.5px; color: var(--ph-muted); white-space: nowrap; }

        /* ---- Parent/Child (consolidated by sale) ---- */
        .st-badge.partial   { background: var(--ph-blue-soft); color: #1d4ed8; }
        .st-badge.partial::before { background: var(--ph-blue); }
        .st-badge.refunded  { background: #ede9fe; color: #222222; }
        .st-badge.refunded::before { background: #333333; }

        .pay-count {
            display: inline-block; min-width: 24px; padding: 3px 9px; border-radius: 20px;
            background: var(--ph-indigo-soft); color: #1d4ed8; font-weight: 700; font-size: 11.5px;
            font-family: 'DM Mono', monospace;
        }

        /* Expand/collapse control column */
        #purchaseHistoryTable td.dt-control { cursor: pointer; text-align: center; width: 36px; }
        #purchaseHistoryTable td.dt-control::before {
            content: ''; display: inline-block;
            border-left: 6px solid var(--ph-accent);
            border-top: 5px solid transparent; border-bottom: 5px solid transparent;
            transition: transform .2s; vertical-align: middle;
        }
        #purchaseHistoryTable tr.shown td.dt-control::before { transform: rotate(90deg); }
        #purchaseHistoryTable tr.shown { background: #dbeafe; }
        /* The payment a link/notification pointed at (purchasehistory#payment-ID) */
        .ph-child-table tr.ph-hl > td { animation: ph-hl 5s ease-out 1; }
        @keyframes ph-hl { 0%, 55% { background: #dbeafe; box-shadow: inset 0 0 0 9999px rgba(255,243,191,.0); } 100% { background: transparent; } }
        .ph-child-table tr.ph-hl > td:first-child { box-shadow: inset 4px 0 0 #60a5fa; }

        /* Child detail block injected into the expanded row */
        .ph-child-wrap { padding: 8px 12px 16px 46px; background: #fafbff; }
        .ph-child-meta {
            font-size: 11.5px; color: var(--ph-muted); font-family: 'DM Sans', sans-serif;
            margin-bottom: 8px; display: flex; align-items: center; gap: 6px;
        }
        .ph-child-meta i { color: var(--ph-accent); }
        .ph-child-table {
            width: 100%; border-collapse: separate; border-spacing: 0;
            font-family: 'DM Sans', sans-serif; font-size: 12.5px; background: #fff;
            border: 1px solid var(--ph-border); border-radius: 10px; overflow: hidden;
        }
        .ph-child-table thead th {
            background: #eef1fb; color: var(--ph-muted); font-size: 10px; font-weight: 700;
            text-transform: uppercase; letter-spacing: .5px; padding: 9px 12px; text-align: left;
            border-bottom: 1px solid var(--ph-border); white-space: nowrap;
        }
        .ph-child-table tbody td { padding: 10px 12px; border-bottom: 1px solid var(--ph-border); vertical-align: middle; color: var(--ph-text); }
        .ph-child-table tbody tr:last-child td { border-bottom: none; }

        /* =========================================================================
           MODAL STYLING (General & TDS)
           =========================================================================
        */
        #paymentModel .modal-content { border: none; border-radius: 18px; overflow: hidden; box-shadow: var(--ph-shadow-lg); font-family: 'DM Sans', sans-serif; }
        #paymentModel .modal-header  { background: linear-gradient(135deg, #1e1b4b, #1d4ed8); padding: 20px 24px; border: none; }
        #paymentModel .modal-title   { color: #fff; font-size: 16px; font-weight: 700; }
        #paymentModel .modal-body    { padding: 0; }

        .pay-modal-hero {
            background: linear-gradient(135deg, #f5f9ff, #dbeafe); padding: 24px;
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

        /* ── User Details card (NEW) ─────────────────────────────────────── */
        .pay-modal-user-card {
            margin: 0 24px 0;
            padding: 18px 22px;
            background: #dbeafe;
            border: 1px solid var(--ph-border);
            border-radius: 12px;
        }
        .user-details-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px 22px;
        }
        @media (max-width: 768px) {
            .user-details-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 480px) {
            .user-details-grid { grid-template-columns: 1fr; }
        }
        .user-detail-cell {
            display: flex;
            flex-direction: column;
            min-width: 0;     /* allow children to shrink so wrapping works */
        }
        .user-detail-cell.user-detail-wide { grid-column: 1 / -1; }
        .user-detail-label {
            font-size: 10.5px;
            font-weight: 700;
            color: var(--ph-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 4px;
        }
        .user-detail-value {
            font-size: 13px;
            font-weight: 600;
            color: var(--ph-text);
            line-height: 1.45;
            word-break: break-word;
            overflow-wrap: anywhere;
        }
        .user-detail-value.mono {
            font-family: 'DM Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 12.5px;
            letter-spacing: 0.3px;
        }

        .pay-detail-row { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid var(--ph-border); gap: 12px; }
        .pay-detail-row:last-child { border-bottom: none; }
        .pay-detail-label { font-size: 12.5px; color: var(--ph-muted); font-weight: 500; flex-shrink: 0; }
        .pay-detail-value { font-size: 13.5px; font-weight: 600; color: var(--ph-text); text-align: right; }

        /* Stacked variant — for long values that have no natural break points
           and would overflow horizontally. Prose notes get a clean text style;
           machine-generated tokens get a monospaced code-block treatment. */
        .pay-detail-row.is-stacked {
            flex-direction: column;
            align-items: flex-start;
            gap: 4px;
        }
        .pay-detail-row.is-stacked .pay-detail-label { font-size: 11.5px; text-transform: uppercase; letter-spacing: 0.04em; }
        .pay-detail-row.is-stacked .pay-detail-value {
            text-align: left;
            width: 100%;
            font-weight: 500;
            font-size: 13px;
            color: var(--ph-text);
            line-height: 1.55;
            word-break: break-word;        /* break long words at any char */
            overflow-wrap: anywhere;        /* extra safety for unbreakable tokens */
            white-space: pre-wrap;           /* preserve any newlines, allow wrap */
        }
        /* Code-block treatment kicks in when JS adds .is-codeblock to the value */
        .pay-detail-row.is-stacked .pay-detail-value.is-codeblock {
            font-family: 'DM Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 12px;
            background: #f8f9fc;
            border: 1px solid var(--ph-border);
            border-radius: 6px;
            padding: 8px 10px;
            color: #4a5568;
            word-break: break-all;          /* aggressive — breaks inside tokens */
            max-height: 140px;
            overflow-y: auto;
        }

        .pay-receipt-frame { border-radius: 12px; overflow: hidden; border: 1.5px solid var(--ph-border); background: #f8f9fc; position: relative; cursor: pointer; transition: transform 0.2s; }
        .pay-receipt-frame:hover { transform: scale(1.01); }
        .pay-receipt-frame img { width: 100%; height: auto; display: block; max-height: 450px; object-fit: contain; }
        .pay-receipt-hint { position: absolute; bottom: 8px; left: 0; right: 0; text-align: center; font-size: 10px; color: var(--ph-muted); background: rgba(255,255,255,0.8); padding: 4px; }

        /* TDS MODAL SPECIFICS */
        #tdsModal .modal-content { border: none; border-radius: 18px; overflow: hidden; box-shadow: var(--ph-shadow-lg); font-family: 'DM Sans', sans-serif; }
        #tdsModal .modal-header  { background: linear-gradient(135deg, #1e40af, #1d4ed8); padding: 20px 24px; border: none; }
        #tdsModal .modal-title   { color: #fff; font-size: 16px; font-weight: 700; }

        .tds-summary-strip { background: #eff6ff; border-bottom: 1px solid #bfdbfe; padding: 16px 24px; display: flex; gap: 24px; flex-wrap: wrap; align-items: center; }
        .tds-summary-item  { display: flex; flex-direction: column; gap: 2px; }
        .tds-summary-label { font-size: 10.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .6px; color: #1e40af; }
        .tds-summary-val   { font-size: 15px; font-weight: 700; color: #1e40af; font-family: 'DM Mono', monospace; }

        .tds-modal-body { padding: 24px; }
        .tds-form-label { font-size: 12px; font-weight: 600; color: var(--ph-muted); text-transform: uppercase; letter-spacing: .5px; margin-bottom: 6px; display: block; }
        .tds-form-control {
            width: 100%; border: 1.5px solid var(--ph-border); border-radius: var(--ph-radius-sm);
            padding: 10px 14px; font-size: 13.5px; font-family: 'DM Sans', sans-serif;
            color: var(--ph-text); background: #fff; transition: border-color .2s, box-shadow .2s; outline: none;
        }
        .tds-form-control:focus { border-color: #1d4ed8; box-shadow: 0 0 0 3px rgba(67,168,143,.12); }

        .tds-upload-zone {
            border: 2px dashed var(--ph-border); border-radius: var(--ph-radius-sm); padding: 22px;
            text-align: center; cursor: pointer; transition: border-color .2s, background .2s; position: relative; overflow: hidden;
        }
        .tds-upload-zone:hover { border-color: #1d4ed8; background: #eff6ff; }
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
        .tds-prog-bar  { height: 7px; border-radius: 99px; background: linear-gradient(90deg, #1d4ed8, #3b82f6); transition: width .3s; width: 0%; }

        @media (max-width: 768px) {
            .ph-hero { padding: 20px 12px 64px; }
            .ph-stats-row { padding: 0; gap: 10px; }
            .ph-stat { padding: 14px 16px; }
            .ph-body { padding: 16px 0 32px; }
        }
    
        /* Sorting remains available by heading; hide decorative arrows that escape folded columns. */
        html body #purchaseHistoryTable.dataTable > thead > tr > th::before,
        html body #purchaseHistoryTable.dataTable > thead > tr > th::after { display:none !important; content:none !important; }
        html body #purchaseHistoryTable_wrapper .ph-table-toolbar { display:flex; flex-wrap:nowrap; align-items:center; justify-content:space-between; gap:12px; margin-bottom:12px; }
        html body #purchaseHistoryTable_wrapper .ph-table-toolbar .dataTables_length,
        html body #purchaseHistoryTable_wrapper .ph-table-toolbar .dataTables_filter { float:none !important; margin:0 !important; padding:0 !important; }
        html body #purchaseHistoryTable_wrapper .ph-table-toolbar .dataTables_length { flex:0 0 auto; }
        html body #purchaseHistoryTable_wrapper .ph-table-toolbar .dataTables_filter { flex:0 1 220px; min-width:0; }
        html body #purchaseHistoryTable_wrapper .ph-table-toolbar label { display:flex !important; align-items:center; gap:6px; margin:0; white-space:nowrap; }
        html body #purchaseHistoryTable_wrapper .ph-table-toolbar .dataTables_filter label { width:100%; }
        html body #purchaseHistoryTable_wrapper .ph-table-toolbar .dataTables_filter input { width:100% !important; min-width:0; max-width:none !important; margin:0 !important; box-sizing:border-box; }
        html body #purchaseHistoryTable_wrapper .ph-table-footer { display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:16px; margin-top:16px; }
        html body #purchaseHistoryTable_wrapper .ph-table-footer .dataTables_info,
        html body #purchaseHistoryTable_wrapper .ph-table-footer .dataTables_paginate { margin:0 !important; padding:0 !important; }
        html body #purchaseHistoryTable_wrapper .pagination { display:flex; flex-wrap:wrap; gap:8px; margin:0 !important; }
        html body #purchaseHistoryTable_wrapper .page-link { margin:0 !important; }
        html body #purchaseHistoryTable_wrapper .ph-pagination-hidden { display:none !important; }
        @media(max-width:767.98px) {
            html body #purchaseHistoryTable_wrapper .ph-table-toolbar { gap:8px; }
            html body #purchaseHistoryTable_wrapper .ph-table-toolbar label { font-size:11px; gap:4px; }
            html body #purchaseHistoryTable_wrapper .ph-table-toolbar .dataTables_length select { width:48px !important; min-width:48px; padding:6px 4px !important; margin:0; }
            html body #purchaseHistoryTable_wrapper .ph-table-toolbar .dataTables_filter input { padding:7px 8px; font-size:11px; }
        }

        #phSaleDetailsDialog { width:min(760px,96vw); max-height:90dvh; padding:0; border:0; border-radius:16px; color:var(--ph-text); background:#fff; box-shadow:0 20px 60px #0004; }
        #phSaleDetailsDialog::backdrop { background:#0f172a88; }
        #phSaleDetailsDialog .ph-details-head { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:16px; border-bottom:1px solid var(--ph-border); }
        #phSaleDetailsDialog h5 { margin:0; font-size:17px; }
        #phSaleDetailsBody { padding:16px; }
        #phSaleDetailsDialog .ph-sale-summary { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; margin-bottom:20px; }
        #phSaleDetailsDialog .ph-summary-field { min-width:0; display:flex; flex-direction:column; gap:5px; overflow-wrap:anywhere; font-size:13px; }
        #phSaleDetailsDialog .ph-summary-field > small { color:var(--ph-muted); font-size:10px; text-transform:uppercase; }
        #phSaleDetailsDialog .ph-child-meta { flex-wrap:wrap; line-height:1.5; }
        #phSaleDetailsDialog .ph-child-table, #phSaleDetailsDialog .ph-child-table tbody { display:block; width:100%; border:0; overflow:visible; }
        #phSaleDetailsDialog .ph-child-table thead { position:absolute; width:1px; height:1px; overflow:hidden; clip-path:inset(50%); }
        #phSaleDetailsDialog .ph-child-table tbody tr { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; padding:14px; margin-bottom:12px; border:1px solid var(--ph-border); border-radius:12px; }
        #phSaleDetailsDialog .ph-child-table tbody td { display:flex; flex-direction:column; gap:6px; min-width:0; padding:0; border:0; text-align:left !important; white-space:normal; overflow-wrap:anywhere; }
        #phSaleDetailsDialog .ph-child-table tbody td::before { content:attr(data-label); color:var(--ph-muted); font-size:10px; text-transform:uppercase; }
        #phSaleDetailsDialog .ph-child-table tbody td:last-child { grid-column:1 / -1; }
        #phSaleDetailsDialog .ph-child-table .btn-detail { min-height:36px; }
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
                     * CONSOLIDATION BY SALE ID  +  SUMMARY CALCULATIONS
                     * =========================================================
                     * The grid shows one PARENT row per sale_id (consolidated
                     * figures) and an expandable CHILD table listing every
                     * individual payment record for that sale. We group the flat
                     * payment rows returned by the model into one entry per
                     * sale_id here.
                     */
                    // Only verified payments represent real invested capital.
                    // Rejected, New (under review), Pending and the like must not
                    // be counted toward the "paid" total.
                    $verifiedStatuses = ['Approved', 'Part'];

                    $sales = [];   // sale_id => consolidated entry (with 'rows')
                    foreach ($payments as $p) {
                        $sid = $p['sale_id'] ?? '—';
                        if (!isset($sales[$sid])) {
                            $sales[$sid] = [
                                'sale_id'         => $sid,
                                'broker_investor' => $p['broker_investor'] ?? '',
                                'project_name'    => $p['project_name'] ?? '',
                                'units'           => 0,
                                'billed'          => 0.0,   // whole-sale net investment
                                'paid'            => 0.0,   // sum of verified amount_paid
                                'first_date'      => null,
                                'last_date'       => null,
                                'tds_total'       => 0.0,
                                'tds_pending'     => 0,
                                'registry_done'   => false,
                                'rows'            => [],
                            ];
                        }
                        $s = &$sales[$sid];
                        $s['rows'][] = $p;

                        // Registry done for the sale if ANY row is flagged (all
                        // rows of a sale_id share the same registry_status).
                        if ((int) ($p['registry_status'] ?? 0) === 1) {
                            $s['registry_done'] = true;
                        }

                        // Units / billed: a sale's instalment & top-up rows either
                        // repeat the whole-sale figure or carry 0 (top-ups). Taking
                        // the MAX yields the true sale figure; summing multiplies it.
                        $s['units']  = max($s['units'],  (int)($p['sold_units']    ?? 0));
                        $s['billed'] = max($s['billed'], (float)($p['amount_billed'] ?? 0));

                        // Paid: only admin-verified money (excludes Rejected/under-review).
                        if (in_array(($p['status'] ?? ''), $verifiedStatuses, true)) {
                            $s['paid'] += (float)($p['amount_paid'] ?? 0);
                        }

                        // Date span across the sale's rows.
                        $d = $p['created_date'] ?? ($p['created_at'] ?? null);
                        if ($d) {
                            if ($s['first_date'] === null || $d < $s['first_date']) $s['first_date'] = $d;
                            if ($s['last_date']  === null || $d > $s['last_date'])  $s['last_date']  = $d;
                        }

                        // TDS rollup (TDS is only actionable on Approved rows).
                        $tA = (float)($p['tds_amount'] ?? 0);
                        if ($tA > 0 && ($p['status'] ?? '') === 'Approved') {
                            $s['tds_total'] += $tA;
                            if (!in_array(trim($p['tds_status'] ?? ''), ['Paid', 'Submitted'], true)) {
                                $s['tds_pending']++;
                            }
                        }
                        unset($s);
                    }
                    foreach ($sales as &$done) {
                        $done['registry_done'] = $done['registry_done'] || \App\Services\RefundService::registryDone($done['rows']);
                    }
                    unset($done);
                    $salesList = array_values($sales);

                    // Headline stats, now derived from the consolidated sales.
                    $totalSpend    = 0;
                    $totalBilled   = 0;
                    $totalDue      = 0;
                    $totalUnits    = 0;
                    $completedCnt  = 0;   // fully-paid sales
                    $tdsPendingCnt = 0;
                    foreach ($salesList as $s) {
                        $totalSpend += $s['paid'];
                        $totalBilled += $s['billed'];
                        $totalDue += max(0, $s['billed'] - $s['paid']);
                        $totalUnits += $s['units'];
                        if ($s['billed'] > 0 && $s['paid'] >= $s['billed'] - 0.01) $completedCnt++;
                        $tdsPendingCnt += $s['tds_pending'];
                    }
                ?>

                <!-- HERO SECTION -->
                <div class="ph-hero">
                    <div class="ph-hero-content">
                        <div class="ph-breadcrumb">
                            <a href="#">ANGC Infra</a><span>/</span><a href="#">Purchases</a><span>/</span><span>History</span>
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
                            <div class="ph-stat-label">Total Amount Billed</div>
                            <div class="ph-stat-value"><small>₹</small><?= number_format($totalBilled, 0) ?></div>
                        </div>
                    </div>
                    <div class="ph-stat">
                        <div class="ph-stat-icon blue"><i class="mdi mdi-home-city-outline"></i></div>
                        <div>
                            <div class="ph-stat-label">Balance Due</div>
                            <div class="ph-stat-value"><small>₹</small><?= number_format($totalDue, 0) ?></div>
                        </div>
                    </div>
                    <div class="ph-stat">
                        <div class="ph-stat-icon amber"><i class="mdi mdi-file-clock-outline"></i></div>
                        <div>
                            <div class="ph-stat-label">Completed Sales</div>
                            <div class="ph-stat-value"><?= $completedCnt ?> <small>/ <?= count($salesList) ?></small></div>
                        </div>
                    </div>
                </div>

                <!-- MAIN TRANSACTIONS TABLE -->
                <div class="ph-body">
                    <?= csrf_field() ?>
                    <?php if (session('success')): ?>
                        <div class="ph-flash ok"><i class="mdi mdi-check-circle-outline"></i><?= esc(session('success')) ?></div>
                    <?php endif; ?>
                    <?php if (session('error')): ?>
                        <div class="ph-flash err"><i class="mdi mdi-alert-circle-outline"></i><?= esc(session('error')) ?></div>
                    <?php endif; ?>
                    <?= view('partials/_project_scope', [
                            'projectScope'     => $projectScope     ?? null,
                            'projectScopeName' => $projectScopeName ?? 'All Projects',
                            'scopeProjects'    => $scopeProjects    ?? [],
                            'scopeIsMulti'     => $scopeIsMulti     ?? false,
                    ]) ?>

                    <div class="ph-card">
                        <div class="ph-card-header">
                            <h5 class="ph-card-title"><i class="mdi mdi-receipt-text-outline"></i> Order History</h5>
                            <span style="font-size:12px;color:var(--ph-muted);font-family:'DM Sans',sans-serif">Showing all <?= count($salesList) ?> sales &middot; click a row to expand its payments</span>
                        </div>

                        <div style="overflow-x:auto; padding: 14px;">
                            <table id="purchaseHistoryTable" style="width:100%">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>Sale ID</th>
                                        <th>Role</th>
                                        <th>Units</th>
                                        <th>Project</th>
                                        <th>Payments</th>
                                        <th>Total Billed</th>
                                        <th>Total Paid</th>
                                        <th>Balance</th>
                                        <th>Status</th>
                                        <?php if ($refundRequestEnabled ?? false): ?><th>Actions</th><?php endif; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($salesList as $i => $s):
                                    $role     = strtolower($s['broker_investor'] ?? '');
                                    $sBalance = max(0, $s['billed'] - $s['paid']);

                                    // Consolidated sale status:
                                    //   Completed    — fully paid (balance cleared)
                                    //   Partial      — some verified money received, balance remains
                                    //   Refunded     — every unit has been refunded (rows Reversed)
                                    //   Rejected     — every record was rejected (no money in)
                                    //   Under Review — records pending verification
                                    //
                                    // A refund executes by shrinking sold_units/amount_paid on the
                                    // sale's own rows (see RefundService::executeRefund()) and only
                                    // flips a row to 'Reversed' once nothing is left — so paid/billed
                                    // dropping to 0 with Reversed rows means fully refunded, not
                                    // "never paid". A PARTIAL refund needs no special case here: paid/
                                    // billed just shrink and this block already reports the remainder
                                    // correctly (Completed/Partial for what's still owned).
                                    $hasVerified = $s['paid'] > 0;
                                    $anyReversed = false;
                                    foreach ($s['rows'] as $r) {
                                        if (($r['status'] ?? '') === 'Reversed') { $anyReversed = true; break; }
                                    }
                                    if ($hasVerified && $sBalance <= 0.01) {
                                        $sCls = 'verified'; $sTxt = 'Completed';
                                    } elseif ($hasVerified) {
                                        $sCls = 'partial';  $sTxt = 'Partial';
                                    } elseif ($anyReversed) {
                                        $sCls = 'refunded'; $sTxt = 'Refunded';
                                    } else {
                                        $allRejected = true;
                                        foreach ($s['rows'] as $r) {
                                            if (($r['status'] ?? '') !== 'Rejected') { $allRejected = false; break; }
                                        }
                                        $sCls = $allRejected ? 'rejected'    : 'unverified';
                                        $sTxt = $allRejected ? 'Rejected'     : 'Under Review';
                                    }
                                ?>
                                <tr data-child="phchild-<?= $i ?>">
                                    <td class="dt-control"></td>
                                    <td><span class="sale-chip"><?= esc($s['sale_id']) ?></span>
                                        <?php $agr = ($agreements ?? [])[$s['sale_id']] ?? null; ?>
                                        <?php if ($agr): ?>
                                            <div style="font-size:.72rem;margin-top:3px;"><a href="<?= site_url('secure/agreement/' . (int) $agr['id']) ?>" target="_blank" rel="noopener">Agreement <?= esc($agr['agreement_no']) ?></a></div>
                                        <?php elseif ($hasVerified && $sBalance > 0.01): ?>
                                            <div style="font-size:.72rem;margin-top:3px;color:#92400e;">Agreement for sale pending</div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?= $role === 'investor'
                                            ? '<span class="role-pill investor"><i class="mdi mdi-trending-up"></i>Investor</span>'
                                            : '<span class="role-pill broker"><i class="mdi mdi-account-tie"></i>Broker</span>'
                                        ?>
                                    </td>
                                    <td style="text-align:center; font-weight:700;"><?= (int)$s['units'] ?></td>
                                    <td style="font-weight:500;"><?= esc($s['project_name'] ?: 'N/A') ?></td>
                                    <td style="text-align:center;"><span class="pay-count"><?= count($s['rows']) ?></span></td>
                                    <td><span class="amt"><span class="sym">₹</span><?= number_format((float)$s['billed'], 2) ?></span></td>
                                    <td><span class="amt"><span class="sym">₹</span><?= number_format((float)$s['paid'], 2) ?></span></td>
                                    <td><span class="amt"><span class="sym">₹</span><?= number_format((float)$sBalance, 2) ?></span></td>
                                    <td><span class="st-badge <?= $sCls ?>"><?= $sTxt ?></span></td>
                                    <?php if ($refundRequestEnabled ?? false): ?>
                                    <td>
                                        <?php if ($sTxt === 'Refunded'): ?>
                                            <span class="ph-na" title="Every unit on this sale has already been refunded">
                                                <i class="mdi mdi-check-decagram"></i> Fully refunded
                                            </span>
                                        <?php elseif ((int) ($s['units'] ?? 0) <= 0): ?>
                                            <span class="ph-na" title="Not a unit-linked purchase (e.g. broker registration) — not refundable">
                                                <i class="mdi mdi-cancel"></i> Not applicable
                                            </span>
                                        <?php elseif (!empty($requestedSales[$s['sale_id']])): $rq = $requestedSales[$s['sale_id']]; ?>
                                            <?php if (($rq['status'] ?? '') === 'pending'): ?>
                                                <div class="ph-refund-actions">
                                                    <span class="ph-requested" title="Refund <?= esc($rq['code'] ?? '') ?> — pending">
                                                        <i class="mdi mdi-progress-clock"></i> Refund Pending
                                                    </span>
                                                    <?php if (empty($rq['has_doc'])): ?>
                                                        <button type="button" class="ph-doc-btn ph-upload-btn" data-sale="<?= esc($s['sale_id']) ?>" data-code="<?= esc($rq['code'] ?? '') ?>" title="Upload your signed &amp; scanned documents">
                                                            <i class="mdi mdi-file-upload-outline"></i> Upload Document
                                                        </button>
                                                    <?php else: ?>
                                                        <span class="ph-doc-ok" title="Signed documents received"><i class="mdi mdi-check-circle-outline"></i> Docs received</span>
                                                    <?php endif; ?>
                                                    <button type="button" class="ph-doc-btn ph-cancel-btn" data-sale="<?= esc($s['sale_id']) ?>" title="Cancel this refund request and release the commission hold">
                                                        <i class="mdi mdi-close-circle-outline"></i> Cancel Refund
                                                    </button>
                                                </div>
                                            <?php elseif (($rq['status'] ?? '') === 'rejected'): ?>
                                                <div class="ph-refund-actions">
                                                    <span class="ph-rejected-refund" title="Refund <?= esc($rq['code'] ?? '') ?> was rejected">
                                                        <i class="mdi mdi-alert-circle-outline"></i> Refund Rejected
                                                    </span>
                                                    <button type="button" class="ph-doc-btn ph-reapply-btn"
                                                            data-sale="<?= esc($s['sale_id']) ?>"
                                                            data-units="<?= (int) $s['units'] ?>"
                                                            data-code="<?= esc($rq['code'] ?? '') ?>"
                                                            data-notes="<?= esc($rq['notes'] ?? '', 'attr') ?>">
                                                        <i class="mdi mdi-file-document-edit-outline"></i> Fix &amp; Reapply
                                                    </button>
                                                </div>
                                            <?php else: ?>
                                                <span class="ph-requested" title="Refund <?= esc($rq['code'] ?? '') ?>">
                                                    <i class="mdi mdi-progress-clock"></i> Refund <?= esc(ucfirst($rq['status'] ?? '')) ?>
                                                </span>
                                            <?php endif; ?>
                                        <?php elseif (!empty($s['registry_done'])): ?>
                                            <span class="ph-registered" title="Registry completed — refund not available">
                                                <i class="mdi mdi-check-decagram"></i> Registered
                                            </span>
                                        <?php elseif ($sTxt !== 'Completed'): ?>
                                            <span class="ph-na" title="A refund can be requested only after the payment is completed (fully paid &amp; verified).">
                                                <i class="mdi mdi-timer-sand"></i> Not available
                                            </span>
                                        <?php else: ?>
                                            <button type="button" class="ph-refund-btn"
                                                    data-sale="<?= esc($s['sale_id']) ?>"
                                                    data-units="<?= (int)$s['units'] ?>"
                                                    data-paid="<?= number_format((float)$s['paid'], 2, '.', '') ?>">
                                                <i class="mdi mdi-cash-refund"></i> Request Refund
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                    <?php endif; ?>
                                </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>

                            <!-- ===========================================================
                                 CHILD DETAIL TEMPLATES (one per sale_id)
                                 Hidden here; injected as a DataTables child row when the
                                 user expands a parent sale row. Lists every individual
                                 payment record for that sale (the original flat view).
                            ============================================================ -->
                            <div id="phchild-tpls" style="display:none">
                            <?php foreach ($salesList as $i => $s): ?>
                                <div id="phchild-<?= $i ?>">
                                    <div class="ph-child-meta">
                                        <i class="mdi mdi-information-outline"></i>
                                        Payment records for <strong><?= esc($s['sale_id']) ?></strong>
                                        <?php if (!empty($s['first_date'])): ?>
                                            &middot; <?= esc($s['first_date']) ?><?= (!empty($s['last_date']) && $s['last_date'] !== $s['first_date']) ? ' &rarr; ' . esc($s['last_date']) : '' ?>
                                        <?php endif; ?>
                                    </div>
                                    <table class="ph-child-table">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Date</th>
                                                <th>Billed</th>
                                                <th>Paid</th>
                                                <th>Mode</th>
                                                <th>Status</th>
                                                <th>TDS</th>
                                                <th>Detail</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php foreach ($s['rows'] as $n => $payment):
                                            $tdsAmt    = (float)($payment['tds_amount'] ?? 0);
                                            $tdsStat   = trim($payment['tds_status'] ?? 'Pending');
                                            $paymentId = $payment['id'] ?? $payment['payment_id'] ?? 0;
                                            $cst       = $payment['status'] ?? '';

                                            // Per-payment status badge
                                            if ($cst === 'Approved')      { $cCls = 'verified';   $cTxt = 'Approved'; }
                                            elseif ($cst === 'Rejected')  { $cCls = 'rejected';   $cTxt = 'Rejected'; }
                                            elseif ($cst === 'Part')      { $cCls = 'partial';    $cTxt = 'Part Payment'; }
                                            elseif ($cst === 'AVerified') { $cCls = 'unverified'; $cTxt = 'Stage A complete — bank confirmation'; }
                                            elseif ($cst === 'New')       { $cCls = 'unverified'; $cTxt = 'Under review — Stage A'; }
                                            elseif ($cst === 'Pending')   { $cCls = 'unverified'; $cTxt = 'Gateway payment processing'; }
                                            else                          { $cCls = 'unverified'; $cTxt = 'Under Review'; }

                                            $tdsBadgeClass = strtolower($tdsStat) === 'paid' ? 'paid' : (strtolower($tdsStat) === 'submitted' ? 'submitted' : 'pending');
                                            $isApproved    = ($cst === 'Approved');
                                            // A receipt confirms an Accounts-verified payment;
                                            // an invoice remains separate and appears only after
                                            // Accounts has sent it to this member.
                                            $receiptAvailable = in_array($cst, ['Approved', 'Part'], true);
                                            $invoiceIssued    = !empty($payment['invoice_sent_at']);
                                            $tdsDone       = in_array($tdsStat, ['Paid', 'Submitted'], true);
                                        ?>
                                            <tr data-payment-id="<?= (int) $paymentId ?>">
                                                <td style="text-align:center;color:var(--ph-muted);"><?= $n + 1 ?></td>
                                                <td><span class="date-text"><?= esc($payment['created_date'] ?? '') ?></span></td>
                                                <td><span class="amt"><span class="sym">₹</span><?= number_format((float)($payment['amount_billed'] ?? 0), 2) ?></span></td>
                                                <td><span class="amt"><span class="sym">₹</span><?= number_format((float)($payment['amount_paid'] ?? 0), 2) ?></span></td>
                                                <td><span class="mode-badge"><?= esc($payment['payment_method'] ?? '') ?></span></td>
                                                <td><span class="st-badge <?= $cCls ?>"><?= $cTxt ?></span></td>
                                                <td>
                                                    <?php if ($tdsAmt > 0): ?>
                                                        <div class="tds-cell">
                                                            <span class="tds-badge <?= $tdsBadgeClass ?>"><?= $tdsStat ?></span>
                                                            <?php if ($tdsDone): ?>
                                                                <button type="button" class="tds-btn btn-tds-view"
                                                                    data-id="<?= $paymentId ?>"
                                                                    data-sale="<?= esc($payment['sale_id'] ?? '') ?>"
                                                                    data-tds-amt="<?= $tdsAmt ?>"
                                                                    data-tds-status="<?= esc($tdsStat) ?>"
                                                                    data-challan="<?= esc($payment['tds_challan_no'] ?? '') ?>"
                                                                    data-tds-date="<?= esc($payment['tds_payment_date'] ?? '') ?>">
                                                                    <i class="mdi mdi-eye-outline"></i> View
                                                                </button>
                                                            <?php elseif ($isApproved): ?>
                                                                <button type="button" class="tds-btn btn-tds-submit"
                                                                    data-id="<?= $paymentId ?>"
                                                                    data-sale="<?= esc($payment['sale_id'] ?? '') ?>"
                                                                    data-tds-amt="<?= $tdsAmt ?>"
                                                                    data-tds-status="<?= esc($tdsStat) ?>"
                                                                    data-challan="<?= esc($payment['tds_challan_no'] ?? '') ?>"
                                                                    data-tds-date="<?= esc($payment['tds_payment_date'] ?? '') ?>">
                                                                    <i class="mdi mdi-upload-outline"></i> Submit
                                                                </button>
                                                            <?php else: ?>
                                                                <span style="font-size:11px;color:var(--ph-muted);font-weight:500;display:inline-flex;align-items:center;gap:4px;">
                                                                    <i class="mdi mdi-lock-clock"></i> After approval
                                                                </span>
                                                            <?php endif; ?>
                                                        </div>
                                                    <?php else: ?>
                                                        <span style="font-size:11px;color:#9ca3af;font-weight:500;letter-spacing:0.3px;">— N/A —</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                                        <button type="button" class="btn-detail action-button"
                                                                data-id="<?= (int)$paymentId ?>"
                                                                data-bi="<?= esc($payment['broker_investor'] ?? '') ?>"
                                                                onclick="showPayment()">
                                                            <i class="mdi mdi-open-in-new"></i> View
                                                        </button>
                                                        <?php if ($receiptAvailable): ?>
                                                            <button type="button" class="btn-detail btn-receipt"
                                                                    onclick="downloadReceiptFor(<?= (int)$paymentId ?>)"
                                                                    title="Download payment receipt (PDF)">
                                                                <i class="mdi mdi-download"></i> Receipt
                                                            </button>
                                                        <?php endif; ?>
                                                        <?php if ($invoiceIssued): ?>
                                                            <button type="button" class="btn-detail btn-receipt"
                                                                    onclick="downloadInvoiceFor(<?= (int)$paymentId ?>)"
                                                                    title="Download official invoice (PDF)">
                                                                <i class="mdi mdi-file-document-outline"></i> Invoice
                                                            </button>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                    <?php $saleRefunds = $refundHistory[$s['sale_id']] ?? []; if ($saleRefunds): ?>
                                    <div class="ph-child-meta" style="margin-top:14px;">
                                        <i class="mdi mdi-cash-refund"></i> Refund records for <strong><?= esc($s['sale_id']) ?></strong>
                                    </div>
                                    <table class="ph-child-table">
                                        <thead>
                                            <tr>
                                                <th>Refund ID</th><th>Requested</th><th>Units</th><th>Paid</th>
                                                <th>Deductions</th><th>Refund Amount</th><th>Status</th><th>Details</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php foreach ($saleRefunds as $rf):
                                            $rst   = strtolower($rf['status'] ?? '');
                                            $rCls  = $rst === 'completed' ? 'verified' : ($rst === 'rejected' || $rst === 'cancelled' ? 'rejected' : 'unverified');
                                            $ded   = (float)($rf['commission_recovered'] ?? 0) + (float)($rf['admin_charges'] ?? 0) + (float)($rf['tds_amount'] ?? 0);
                                            $final = $rst === 'completed' ? (float)($rf['amount_refunded'] ?? 0) : (float)($rf['amount_refundable'] ?? 0);
                                        ?>
                                            <tr>
                                                <td><span class="sale-chip"><?= esc($rf['refund_code'] ?? '') ?></span></td>
                                                <td><span class="date-text"><?= esc(substr((string)($rf['requested_at'] ?? $rf['created_at'] ?? ''), 0, 10)) ?></span></td>
                                                <td style="text-align:center;"><?= (int)($rf['units'] ?? 0) ?></td>
                                                <td><span class="amt"><span class="sym">₹</span><?= number_format((float)($rf['amount_paid'] ?? 0), 2) ?></span></td>
                                                <td><span class="amt"><span class="sym">₹</span><?= number_format($ded, 2) ?></span></td>
                                                <td><span class="amt"><span class="sym">₹</span><?= number_format($final, 2) ?></span><?= $rst === 'completed' ? '' : ' <small style="color:var(--ph-muted);">(estimate)</small>' ?></td>
                                                <td><span class="st-badge <?= $rCls ?>"><?= esc(ucfirst($rst)) ?></span></td>
                                                <td style="font-size:11px;color:var(--ph-muted);">
                                                    <?php if ($rst === 'completed'): ?>
                                                        <?= esc($rf['payment_method'] ?? '') ?><?= !empty($rf['transaction_id']) ? ' &middot; Ref ' . esc($rf['transaction_id']) : '' ?>
                                                        <?= !empty($rf['processed_at']) ? '<br>Paid on ' . esc(substr((string)$rf['processed_at'], 0, 10)) : '' ?>
                                                    <?php elseif ($rst === 'rejected' && !empty($rf['notes'])): ?>
                                                        <?= esc($rf['notes']) ?>
                                                    <?php else: ?>&mdash;<?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                            </div>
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
                            <div class="modal-body" id="paymentModalBody">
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

                                <!-- ── USER DETAILS SECTION (NEW) ────────────────────────── -->
                                <div class="pay-modal-user-card">
                                    <div class="pay-modal-section-title" style="margin-top:0;">Customer Details</div>
                                    <div class="user-details-grid">
                                        <div class="user-detail-cell">
                                            <span class="user-detail-label">Full Name</span>
                                            <span class="user-detail-value" id="u_fullname">—</span>
                                        </div>
                                        <div class="user-detail-cell">
                                            <span class="user-detail-label">Reference Code</span>
                                            <span class="user-detail-value mono" id="u_refcode">—</span>
                                        </div>
                                        <div class="user-detail-cell">
                                            <span class="user-detail-label">Sponsor Code</span>
                                            <span class="user-detail-value mono" id="u_sponsor">—</span>
                                        </div>
                                        <div class="user-detail-cell">
                                            <span class="user-detail-label">Email</span>
                                            <span class="user-detail-value" id="u_email">—</span>
                                        </div>
                                        <div class="user-detail-cell">
                                            <span class="user-detail-label">Mobile</span>
                                            <span class="user-detail-value mono" id="u_mobile">—</span>
                                        </div>
                                        <div class="user-detail-cell">
                                            <span class="user-detail-label">PAN</span>
                                            <span class="user-detail-value mono" id="u_pan">—</span>
                                        </div>
                                        <div class="user-detail-cell user-detail-wide">
                                            <span class="user-detail-label">Address</span>
                                            <span class="user-detail-value" id="u_address">—</span>
                                        </div>
                                    </div>
                                </div>
                                <!-- ── /USER DETAILS SECTION ─────────────────────────────── -->

                                <div class="pay-modal-grid">
                                    <div class="pay-modal-details">
                                        <div class="pay-modal-section-title">Transaction Information</div>
                                        <div class="pay-detail-row"><span class="pay-detail-label">Investor/Account</span><span class="pay-detail-value" id="username">—</span></div>
                                        <div class="pay-detail-row"><span class="pay-detail-label">Project Scope</span><span class="pay-detail-value" id="project">—</span></div>
                                        <div class="pay-detail-row"><span class="pay-detail-label">Submission Date</span><span class="pay-detail-value" id="paydate">—</span></div>
                                        <div class="pay-detail-row"><span class="pay-detail-label">Payment Gateway/Mode</span><span class="pay-detail-value" id="paymode">—</span></div>
                                        <div class="pay-detail-row"><span class="pay-detail-label">Reference (UTR/TXN)</span><span class="pay-detail-value" id="transid" style="font-family:'DM Mono'; letter-spacing:0.5px;">—</span></div>
                                        <div class="pay-detail-row is-stacked" style="border-bottom:none;"><span class="pay-detail-label">Accounts Note</span><span class="pay-detail-value" id="notes">—</span></div>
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
                            <!-- ── MODAL FOOTER WITH DOWNLOAD PDF (NEW) ───────────────── -->
                            <div class="modal-footer" style="border-top:1px solid var(--ph-border);background:#f8f9fc;padding:14px 20px;">
                                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">
                                    <i class="mdi mdi-close me-1"></i>Close
                                </button>
                            </div>
                            <!-- ── /MODAL FOOTER ──────────────────────────────────────── -->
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

                <!--
                     =========================================================
                     REJECTED REFUND — FIX & REAPPLY MODAL
                     Shows the exact instruction recorded by the administrator
                     before the member begins a new refund request.
                     =========================================================
                -->
                <div class="modal fade" id="refundReapplyModal" tabindex="-1" data-bs-backdrop="static" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content" style="border:none;border-radius:18px;overflow:hidden;box-shadow:var(--ph-shadow-lg);font-family:'DM Sans',sans-serif;">
                            <div class="modal-header" style="background:linear-gradient(135deg,#b23a57,#b23a57);padding:19px 22px;border:none;">
                                <h5 class="modal-title" style="color:#fff;font-size:16px;font-weight:700;">
                                    <i class="mdi mdi-alert-circle-outline me-2"></i>Refund Rejected — Action Needed
                                </h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body" style="padding:22px;">
                                <p style="margin:0 0 14px;color:var(--ph-muted);font-size:13px;line-height:1.6;">
                                    Your earlier refund request <strong id="rre_code" style="color:var(--ph-text);">—</strong> was not approved. Please correct the issue below before applying again.
                                </p>
                                <div style="border:1px solid #f6c3cf;background:#fdecf0;border-radius:10px;padding:14px 15px;">
                                    <div style="font-size:10.5px;font-weight:700;letter-spacing:.55px;text-transform:uppercase;color:#b23a57;margin-bottom:7px;">Administrator's instructions</div>
                                    <div id="rre_notes" style="white-space:pre-wrap;color:#b23a57;font-size:13px;line-height:1.55;">—</div>
                                </div>
                                <div style="display:flex;gap:9px;margin-top:15px;padding:11px 12px;border-radius:9px;background:#dbeafe;color:#1d4ed8;font-size:12px;line-height:1.5;">
                                    <i class="mdi mdi-information-outline" style="font-size:17px;line-height:18px;"></i>
                                    <span>When the issue is fixed, continue to choose the units and submit a new refund request. The previous rejected request will remain in your records.</span>
                                </div>
                            </div>
                            <div class="modal-footer" style="border-top:1px solid var(--ph-border);background:#f8f9fc;padding:14px 22px;">
                                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal"><i class="mdi mdi-close me-1"></i>Close</button>
                                <button type="button" id="rre_continue_btn" class="btn btn-danger btn-sm" style="font-weight:600;">
                                    <i class="mdi mdi-arrow-right-circle-outline me-1"></i>I've Fixed It — Reapply
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!--
                     =========================================================
                     REFUND TERMS & CONDITIONS MODAL
                     Shown when the user clicks "Request Refund". The user must
                     read and Accept before being taken to the Refund Process
                     page. They may cancel at any time at this stage.
                     =========================================================
                -->
                <div class="modal fade" id="refundTncModal" tabindex="-1" data-bs-backdrop="static" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content" style="border:none;border-radius:18px;overflow:hidden;box-shadow:var(--ph-shadow-lg);font-family:'DM Sans',sans-serif;">
                            <div class="modal-header" style="background:linear-gradient(135deg,#b23a57,#b23a57);padding:20px 24px;border:none;">
                                <h5 class="modal-title" style="color:#fff;font-size:16px;font-weight:700;">
                                    <i class="mdi mdi-cash-refund me-2"></i>Refund Terms &amp; Conditions
                                </h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body" style="padding:0;">
                                <div style="background:linear-gradient(135deg,#fdecf0,#fdecf0);padding:16px 24px;border-bottom:1px solid var(--ph-border);display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
                                    <div>
                                        <div style="font-size:11px;font-weight:700;text-transform:uppercase;color:#b23a57;letter-spacing:.5px;">Refund Requested For</div>
                                        <div style="font-family:'DM Mono',monospace;font-size:18px;font-weight:600;color:#b23a57;" id="rtnc_sale">—</div>
                                    </div>
                                    <div style="text-align:right;">
                                        <div style="font-size:11px;font-weight:700;text-transform:uppercase;color:#b23a57;letter-spacing:.5px;">Units Available</div>
                                        <div style="font-family:'DM Mono',monospace;font-size:18px;font-weight:600;color:#b23a57;" id="rtnc_units">—</div>
                                    </div>
                                </div>
                                <div style="padding:16px 26px 0;">
                                    <label style="font-size:12px;font-weight:700;color:var(--ph-text);">Units to refund</label>
                                    <div style="display:flex;align-items:center;gap:10px;margin-top:6px;">
                                        <input type="number" id="rtnc_units_input" style="width:110px;padding:8px 10px;border:1.5px solid var(--ph-border);border-radius:8px;font-family:'DM Mono',monospace;font-size:15px;font-weight:600;">
                                        <span style="font-size:12px;color:var(--ph-muted);" id="rtnc_units_hint">of <span id="rtnc_units_max">—</span> available &middot; choose any number from 1 to <span id="rtnc_units_max2">—</span></span>
                                    </div>
                                </div>
                                <div style="padding:22px 26px;font-size:13.5px;color:var(--ph-text);line-height:1.7;">
                                    <p style="margin-top:0;color:var(--ph-muted);">Please read the following terms carefully before proceeding with your refund request.</p>
                                    <ol style="padding-left:18px;margin-bottom:0;">
                                        <li style="margin-bottom:10px;">The refund is applicable only on the <strong>verified amount actually paid</strong> by you for this sale. Unverified, rejected or pending amounts are not considered.</li>
                                        <li style="margin-bottom:10px;">All <strong>commissions/incomes distributed</strong> across the network on account of this purchase will be <strong>recovered</strong> from the respective members before the refund is settled. The full distribution is shown on the next page.</li>
                                        <li style="margin-bottom:10px;">A <strong>Refund Admin Charge</strong> is levied on a <strong>per-unit</strong> basis and will be deducted from the refundable amount.</li>
                                        <li style="margin-bottom:10px;">Any <strong>TDS already deducted/deposited</strong> with the authorities is governed by applicable tax rules and may not be refundable by the company.</li>
                                        <li style="margin-bottom:10px;">A refund cannot be requested once the <strong>registry of the purchased units is completed</strong>.</li>
                                        <li style="margin-bottom:10px;">The final refund amount shown is an <strong>approximate estimate</strong>, computed assuming full recovery of distributed commission, and is subject to verification and approval by the company.</li>
                                        <li style="margin-bottom:0;">Refunds, once processed, are <strong>final and irreversible</strong>, and the corresponding units will be released back to inventory.</li>
                                    </ol>
                                </div>
                            </div>
                            <div class="modal-footer" style="border-top:1px solid var(--ph-border);background:#f8f9fc;padding:14px 22px;">
                                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">
                                    <i class="mdi mdi-close me-1"></i>Cancel
                                </button>
                                <a href="#" id="rtnc_proceed_btn" class="btn btn-danger btn-sm" style="font-weight:600;">
                                    <i class="mdi mdi-check-circle-outline me-1"></i>Accept &amp; Proceed with Refund Process
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!--
                     =========================================================
                     UPLOAD SIGNED DOCUMENTS MODAL  (later stage)
                     For a pending refund that has no documents yet. Posts to
                     properties/refund-document with the sale_id set by JS.
                     =========================================================
                -->
                <div class="modal fade" id="refundUploadModal" tabindex="-1" data-bs-backdrop="static" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content" style="border:none;border-radius:16px;overflow:hidden;box-shadow:var(--ph-shadow-lg);font-family:'DM Sans',sans-serif;">
                            <div class="modal-header" style="background:linear-gradient(135deg,#1e3a8a,#2563eb);padding:18px 22px;border:none;">
                                <h5 class="modal-title" style="color:#fff;font-size:15px;font-weight:700;">
                                    <i class="mdi mdi-file-upload-outline me-2"></i>Upload Signed Refund Documents
                                </h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <form action="<?= site_url('properties/refund-document') ?>" method="post" enctype="multipart/form-data" onsubmit="return phValidateUpload();">
                                <?= csrf_field() ?>
                                <input type="hidden" name="sale_id" id="phup_sale">
                                <div class="modal-body" style="padding:20px 22px;font-size:13px;color:var(--ph-text);">
                                    <div style="font-size:12.5px;color:var(--ph-muted);margin-bottom:12px;">
                                        Refund <strong id="phup_code">—</strong>. Scan your <strong>filled &amp; signed</strong> forms into a <strong>single PDF</strong> (max 10&nbsp;MB) and upload it below.
                                    </div>
                                    <label class="form-label" style="font-size:12px;font-weight:600;">Signed &amp; scanned forms (PDF) <span style="color:var(--ph-red);">*</span></label>
                                    <input type="file" id="phup_file" name="refund_document" accept="application/pdf" required
                                           style="display:block;width:100%;border:1.5px solid var(--ph-border);border-radius:9px;padding:9px 11px;font-size:13px;background:#fff;">
                                    <label style="display:flex;align-items:flex-start;gap:8px;margin-top:12px;font-size:12.5px;cursor:pointer;">
                                        <input type="checkbox" id="phup_courier" name="courier_ack" value="1" required style="margin-top:2px;">
                                        <span>I confirm the PDF contains all required documents, and I will courier the physical copies to the Head Office, ANGC Infra.</span>
                                    </label>
                                </div>
                                <div class="modal-footer" style="border-top:1px solid var(--ph-border);background:#f8f9fc;padding:12px 20px;">
                                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal"><i class="mdi mdi-close me-1"></i>Close</button>
                                    <button type="submit" class="btn btn-primary btn-sm" style="font-weight:600;"><i class="mdi mdi-upload me-1"></i>Upload Documents</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Hidden form: user cancels their own pending refund. -->
                <form action="<?= site_url('properties/refund-cancel') ?>" method="post" id="refundCancelForm" style="display:none;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="sale_id" id="phcancel_sale">
                </form>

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
    <script src="<?= base_url('assets/libs/datatables.net/js/jquery.dataTables.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
    <script src="<?= site_url('assets/libs/flatpickr/flatpickr.min.js') ?>"></script>
    <script src="<?= site_url('assets/js/app.js?v=20261026') ?>"></script>

    <?= view('users/upload_limits') ?>
    <script>
    /**
     * =========================================================
     * INITIALIZATION & GLOBAL STATE
     * =========================================================
     */
    "use strict";
    let currentChallanUrl     = '';
    let currentReceiptUrl     = '';
    let currentOrderProofUrl  = '';
    let currentPaymentData    = null;   // currently selected payment

    // Flash messages (refund request submitted, cancelled, document uploaded,
    // etc. — set server-side after a redirect) surface as a toast, not just
    // the static banner above the table, so they're visible even if the
    // banner is scrolled past.
    (function () {
        var ok  = <?= json_encode((string) (session('success') ?? ''), JSON_UNESCAPED_UNICODE) ?>;
        var err = <?= json_encode((string) (session('error')   ?? ''), JSON_UNESCAPED_UNICODE) ?>;
        if (ok && window.gsAlert)  gsAlert(ok, 'success');
        if (err && window.gsAlert) gsAlert(err, 'danger');
    })();

    function phOpenSaleDetails(row) {
        const tr = $(row.node());
        const template = document.getElementById(tr.data('child'));
        const html = template ? template.innerHTML : '<p>No payment details available.</p>';
        if (!window.matchMedia('(max-width: 1199.98px)').matches) {
            if (!row.child.isShown()) {
                row.child($('<div class="ph-child-wrap"></div>').html(html)).show();
                tr.addClass('shown');
            }
            return row.child();
        }
        let dialog = document.getElementById('phSaleDetailsDialog');
        if (!dialog) {
            dialog = document.createElement('dialog');
            dialog.id = 'phSaleDetailsDialog';
            dialog.setAttribute('aria-labelledby', 'phSaleDetailsTitle');
            dialog.innerHTML = '<div class="ph-details-head"><h5 id="phSaleDetailsTitle">Sale details</h5><button type="button" class="btn-close" data-ph-details-close aria-label="Close"></button></div><div id="phSaleDetailsBody"></div>';
            document.body.appendChild(dialog);
            dialog.addEventListener('click', event => {
                if (event.target === dialog || event.target.closest('[data-ph-details-close]')) dialog.close();
            });
            // Leave the top layer before existing View/TDS/refund actions open their own modal.
            dialog.addEventListener('click', event => {
                if (event.target.closest('.action-button, .tds-btn, .ph-refund-btn, .ph-reapply-btn, .ph-upload-btn, .ph-cancel-btn')) dialog.close();
            }, true);
        }
        const body = dialog.querySelector('#phSaleDetailsBody');
        body.innerHTML = '<div class="ph-sale-summary"></div>' + html;
        const summary = body.querySelector('.ph-sale-summary');
        Array.from(row.node().cells).forEach((cell, index) => {
            if (!index) return;
            const field = document.createElement('div');
            field.className = 'ph-summary-field';
            const label = document.createElement('small');
            label.textContent = phTable.column(index).header().textContent.trim();
            field.appendChild(label);
            const value = document.createElement('div');
            Array.from(cell.childNodes).forEach(node => value.appendChild(node.cloneNode(true)));
            field.appendChild(value);
            summary.appendChild(field);
        });
        body.querySelectorAll('.ph-child-table').forEach(table => {
            const labels = Array.from(table.querySelectorAll('thead th'), th => th.textContent.trim());
            table.querySelectorAll('tbody tr').forEach(record => {
                Array.from(record.cells).forEach((cell, index) => cell.dataset.label = labels[index] || 'Details');
            });
        });
        if (!dialog.open) dialog.showModal();
        body.scrollTop = 0;
        return $(body);
    }

    let phTable = null;
    $(document).ready(function() {
        // DataTable Initialization — one row per sale_id, expandable child rows.
        const phMobileScreen = window.matchMedia('(max-width: 767.98px)');
        phTable = $('#purchaseHistoryTable').DataTable({
            dom: '<"ph-table-toolbar"lf>rt<"ph-table-footer"ip>',
            lengthMenu : [[5, 10, 25, 50, 100, -1],[5, 10, 25, 50, 100,"All"]],
            pageLength : phMobileScreen.matches ? 5 : 10,
            drawCallback: function () {
                const api = this.api();
                const pagination = api.table().container().querySelector('.dataTables_paginate');
                if (pagination) pagination.classList.toggle('ph-pagination-hidden', api.page.info().pages <= 1);
            },
            processing : true,
            order      : [[1, 'asc']],                       // by Sale ID
            columnDefs : [
                { orderable: false, className: 'dt-control', targets: 0 }     // expand control
                <?php if ($refundRequestEnabled ?? false): ?>,
                { orderable: false, targets: -1 }                            // actions
                <?php endif; ?>
            ],
            language: {
                search: "",
                searchPlaceholder: "Search Sales...",
                info: "Showing _START_ to _END_ of _TOTAL_ sales",
            }
        });

        phMobileScreen.addEventListener('change', event => {
            phTable.page.len(event.matches ? 5 : 10).draw();
        });

        // Capture the responsive plus before DataTables opens its own folded-column row.
        document.getElementById('purchaseHistoryTable').addEventListener('click', event => {
            if (!window.matchMedia('(max-width: 1199.98px)').matches) return;
            const cell = event.target.closest('td.dt-control, td.dtr-control');
            if (!cell || event.target.closest('a, button, input, select')) return;
            event.preventDefault();
            event.stopImmediatePropagation();
            phOpenSaleDetails(phTable.row(cell.closest('tr')));
        }, true);

        // Expand / collapse a sale row to reveal its individual payment records.
        $('#purchaseHistoryTable tbody').on('click', 'td.dt-control', function () {
            const tr  = $(this).closest('tr');
            const row = phTable.row(tr);
            if (!window.matchMedia('(max-width: 1199.98px)').matches && row.child.isShown()) {
                row.child.hide();
                tr.removeClass('shown');
            } else {
                phOpenSaleDetails(row);
            }
        });

        // ── Deep link: purchasehistory#payment-123 ───────────────────────────
        // "View payment" (celebration dialog), the notification bell/list and the
        // emails link here. Find the sale that holds that payment, open the right
        // page of the table, expand the sale, scroll to the payment and highlight it.
        function phFocusPaymentFromHash() {
            const m = /^#payment-(\d+)$/.exec(window.location.hash || '');
            if (!m) return;
            const pid = m[1];

            const tplRow = document.querySelector('#phchild-tpls tr[data-payment-id="' + pid + '"]');
            const tpl    = tplRow ? tplRow.closest('[id^="phchild-"]') : null;
            if (!tpl) return;                       // not in this member's list (e.g. another project's scope)

            let target = null;
            phTable.rows().every(function () {
                if (!target && $(this.node()).data('child') === tpl.id) target = this;
            });
            if (!target) return;

            // Move to the page of the table that contains the sale (when paged).
            const len = phTable.page.len();
            if (len > 0) {
                const pos = phTable.rows({ order: 'applied', search: 'applied' }).indexes().toArray().indexOf(target.index());
                if (pos >= 0) phTable.page(Math.floor(pos / len)).draw(false);
            }

            const details = phOpenSaleDetails(target);
            const hit = details.find('tr[data-payment-id="' + pid + '"]').first();
            if (!hit.length) return;
            setTimeout(function () {
                hit[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
                hit.removeClass('ph-hl'); void hit[0].offsetWidth; hit.addClass('ph-hl');
                setTimeout(function () { hit.removeClass('ph-hl'); }, 5000);
            }, 150);
        }
        phFocusPaymentFromHash();
        window.addEventListener('hashchange', phFocusPaymentFromHash);

        // Keep the member's screen stable. The former 30-second full-page
        // reload interrupted forms, downloads and refund actions. Statuses
        // update after the member's own action or the next normal visit.

        // Date Picker for Compliance (Flatpickr)
        flatpickr("#tds_payment_date", {
            dateFormat: "d-m-Y",
            maxDate: "today",
            allowInput: true,
            disableMobile: "true"
        });

        // ── Request Refund → show Terms & Conditions modal ───────────────
        const REFUND_PROCESS_BASE = '<?= site_url('properties/refund-process') ?>';
        const REFUND_MIN_UNITS    = <?= (int) \App\Services\RefundService::MIN_REFUND_UNITS ?>;
        const openRefundTerms = (sale, units) => {
            $('#rtnc_sale').text(sale);
            $('#rtnc_units').text(units);
            $('#rtnc_units_max').text(units);
            $('#rtnc_units_max2').text(units);
            // Default to the whole sale — one click keeps today's full-refund
            // behaviour; the field is there for a member who wants fewer.
            const $unitsInput = $('#rtnc_units_input');
            const minUnits = units >= REFUND_MIN_UNITS ? REFUND_MIN_UNITS : units;
            $unitsInput.attr('min', minUnits).attr('max', units).val(units);

            // `commit` is true only on blur/change — that's the only time the
            // field's own value gets rewritten. Doing it on every 'input'
            // keystroke as well meant clearing the field to type a new number
            // (empty → parseInt NaN → falls back to `units`) immediately wrote
            // the fallback straight back in, so nothing typed ever stuck.
            const updateProceedHref = (commit) => {
                const raw = $unitsInput.val();
                let n = parseInt(raw, 10);
                if (isNaN(n)) n = commit ? units : (raw === '' ? units : n);
                let clamped = false;
                if (n > units) { n = units; clamped = true; }
                if (n < minUnits) { n = minUnits; clamped = true; }
                if (commit) {
                    $unitsInput.val(n);
                    if (clamped && window.gsAlert) {
                        gsAlert('Choose between ' + minUnits + ' and ' + units + ' unit(s) to refund.', 'warning');
                    }
                }
                $('#rtnc_proceed_btn').attr('href',
                    REFUND_PROCESS_BASE + '/' + encodeURIComponent(sale) + '?units=' + n);
            };
            $unitsInput.off('input.rtnc change.rtnc').on('change.rtnc', () => updateProceedHref(true))
                                                       .on('input.rtnc', () => updateProceedHref(false));
            updateProceedHref(true);
            bootstrap.Modal.getOrCreateInstance(document.getElementById('refundTncModal')).show();
        };

        $(document).on('click', '.ph-refund-btn', function () {
            openRefundTerms($(this).data('sale'), parseInt($(this).data('units'), 10) || 0);
        });

        // A rejected request is not silently turned back into a generic request.
        // The member must see the recorded administrator instruction before they
        // can start the normal, fresh refund-request flow.
        $(document).on('click', '.ph-reapply-btn', function () {
            const $button = $(this);
            $('#rre_code').text($button.data('code') || '—');
            $('#rre_notes').text($button.data('notes') || 'Please contact support for the reason this request was rejected.');
            $('#rre_continue_btn')
                .data('sale', $button.data('sale'))
                .data('units', parseInt($button.data('units'), 10) || 0);
            bootstrap.Modal.getOrCreateInstance(document.getElementById('refundReapplyModal')).show();
        });

        $('#rre_continue_btn').on('click', function () {
            const sale = $(this).data('sale');
            const units = parseInt($(this).data('units'), 10) || 0;
            const modalElement = document.getElementById('refundReapplyModal');
            $(modalElement).one('hidden.bs.modal', () => openRefundTerms(sale, units));
            bootstrap.Modal.getInstance(modalElement).hide();
        });

        // ── Upload Document (later stage) → open upload modal for this sale ──
        $(document).on('click', '.ph-upload-btn', function () {
            $('#phup_sale').val($(this).data('sale'));
            $('#phup_code').text($(this).data('code') || '');
            $('#phup_file').val('');
            $('#phup_courier').prop('checked', false);
            new bootstrap.Modal(document.getElementById('refundUploadModal')).show();
        });

        // ── Cancel Refund → confirm, then submit the hidden cancel form ──────
        $(document).on('click', '.ph-cancel-btn', async function () {
            const sale = $(this).data('sale');
            if (await gsConfirm({
                title:   'Cancel refund request?',
                message: 'The refund request for ' + sale + ' will be cancelled.',
                detail:  'The commission hold placed on your network will be released. You can start a new request later if needed.',
                tone: 'warning', okLabel: 'Cancel request' })) {
                $('#phcancel_sale').val(sale);
                $('#refundCancelForm').trigger('submit');
            }
        });
    });

    function phValidateUpload() {
        const f = document.getElementById('phup_file');
        if (!f || !f.files.length) { alert('Please choose your signed, scanned PDF.'); return false; }
        const nm = (f.files[0].name || '').toLowerCase();
        if (!nm.endsWith('.pdf')) { alert('Only a PDF file is allowed. Please combine all pages into one PDF.'); return false; }
        if (f.files[0].size > 10 * 1024 * 1024) { alert('The PDF must be 10 MB or smaller.'); return false; }
        if (!document.getElementById('phup_courier').checked) { alert('Please confirm the courier acknowledgement to proceed.'); return false; }
        return true;
    }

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

                // Cache for PDF download
                currentPaymentData = { p: p, b: b };

                // ── Customer Details (NEW) ──────────────────────────────
                const fullName = ((p.first_name || '') + ' ' + (p.last_name || '')).trim() || '—';
                $('#u_fullname').text(fullName);
                $('#u_refcode').text(p.ref_code  || '—');
                $('#u_sponsor').text(p.sponsor_id || '—');
                $('#u_email').text(p.email     || '—');
                $('#u_mobile').text(p.mobile    || '—');
                $('#u_pan').text((p.pancard || '—').toUpperCase());

                // Build address from parts, skipping empties
                const addrParts = [
                    p.address, p.city, p.state, p.pincode, p.country
                ].filter(x => x && String(x).trim().length);
                $('#u_address').text(addrParts.length ? addrParts.join(', ') : '—');

                // ── Existing Transaction Information ───────────────────
                $('#splan').text(p.broinv || 'General Unit Purchase');
                $('#samt').text(parseFloat(p.amount_paid).toLocaleString('en-IN', {
                    minimumFractionDigits:2,
                    maximumFractionDigits:2
                }));

                $('#username').text(fullName);
                $('#project').text(b.bi === 'Investor' ? p.project_name : 'Broker Management Registration');
                $('#paydate').text(p.payment_date);
                $('#paymode').text(p.payment_method);
                $('#transid').text(p.transaction_id || 'Pending System Sync');

                // Notes: short admin prose vs long machine-generated tokens
                // (e.g. RZP_SUCCESS|orderId=…|paymentId=…|signature=…) get
                // different visual treatment for readability.
                const noteVal = (p.notes || '').toString();
                const $notes  = $('#notes');
                if (!noteVal.trim()) {
                    $notes.text('No administrative notes attached.');
                    $notes.removeClass('is-codeblock');
                } else {
                    const looksMachine = /^[A-Z][A-Z0-9_]+\|/.test(noteVal) || noteVal.length > 80;
                    $notes.text(noteVal);
                    $notes.toggleClass('is-codeblock', looksMachine);
                }
                
                // ── Receipt ─────────────────────────────────────────────────
                // Use the URL the server resolved (payment_pic_url). Receipts
                // uploaded since the privacy fix are stored as "secure:<file>"
                // outside the web root and served by /secure/receipt/<id>; the
                // old code glued "public/" onto the stored value, which can never
                // work for those, so every bank / UPI receipt showed as missing.
                const stored   = String(p.payment_pic || '');
                const frame    = document.getElementById('paymentpic_frame');
                const esc      = v => String(v ?? '—').replace(/[&<>"]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
                const isGateway = p.payment_pic_placeholder || /(^|\/)pg_(pending|auto_confirmed)\.(png|jpg|jpeg)$/i.test(stored);
                const isNoteOnly = (p.payment_method === 'CouponCode') || /(^|\/)receipt_123\.jpg$/i.test(stored);
                let proofUrl = p.payment_pic_url || '';
                if (!proofUrl && stored && !stored.startsWith('secure:')) {
                    proofUrl = /^https?:\/\//i.test(stored) ? stored : '<?= base_url() ?>' + stored.replace(/^\/+/, '');
                }
                const proofIsPdf = /\.pdf$/i.test(stored);
                currentOrderProofUrl = proofUrl;

                const infoCard = (title, body) => `
                    <div class="p-3 text-start" style="background:linear-gradient(135deg,#eff6ff,#dbeafe);border-radius:10px;min-height:180px;">
                        <div class="fw-bold text-success mb-2"><i class="mdi mdi-check-decagram me-1"></i>${title}</div>
                        <div class="small text-muted">${body}</div>
                    </div>`;

                $('#paymentpic_frame').off('click');
                if (isGateway) {
                    frame.innerHTML = infoCard('Paid online — gateway confirmed',
                        'Transaction <strong>' + esc(p.transaction_id) + '</strong> · ₹' +
                        Number(p.amount_paid || 0).toLocaleString('en-IN', {minimumFractionDigits: 2}) +
                        '<br>No upload is needed for an online payment. Your official receipt can be downloaded once Accounts verify the payment.');
                } else if (isNoteOnly) {
                    frame.innerHTML = infoCard('Paid by credit note',
                        'This payment was covered entirely by a credit note, so there is no bank or UPI receipt.');
                } else if (!proofUrl) {
                    frame.innerHTML = '<div class="p-4 text-center text-muted small">No receipt was uploaded with this payment.</div>';
                } else if (proofIsPdf) {
                    frame.innerHTML = `<iframe src="${proofUrl}" style="width:100%;height:260px;border:0;border-radius:8px;"></iframe>
                        <div class="pay-receipt-hint"><a href="${proofUrl}" target="_blank" rel="noopener"><i class="mdi mdi-open-in-new"></i> Open PDF</a></div>`;
                } else {
                    frame.innerHTML = `<img src="${proofUrl}" alt="Payment Receipt" id="paymentpic">
                        <div class="pay-receipt-hint"><i class="mdi mdi-magnify-plus-outline"></i> Click image to view full screen</div>`;
                    frame.querySelector('img').addEventListener('error', function () {
                        frame.innerHTML = '<div class="p-4 text-center text-muted small">The receipt file could not be loaded. Please re-upload it from your payment history, or contact support.</div>';
                    });
                    $('#paymentpic_frame').on('click', function() {
                        openOverlayPreview(currentOrderProofUrl, 'Verified Documentation', 'image');
                    });
                }
                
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
        
        $('#tds_result_alert').addClass('d-none').html('');
        $('#tds_upload_progress').addClass('d-none');
        $('#tdsUploadForm')[0].reset();
        $('#tds_payment_id').val(d.id);
        $('#tds_submit_btn').prop('disabled', false).html('Submit Documentation');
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
                    // Serve compliance files through the authenticated file endpoint.
                    currentChallanUrl = '<?= site_url('secure/payment-doc') ?>/' + d.id + '/challan';
                    currentReceiptUrl = '<?= site_url('secure/payment-doc') ?>/' + d.id + '/receipt';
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
    function openOverlayPreview(url, title, kind) {
        if (!url) return;
        // Secure URLs (/secure/receipt/123) have no extension; callers say what it is.
        const ext = kind === 'image' ? 'img' : (kind === 'pdf' ? 'pdf' : url.split('.').pop().toLowerCase());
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
            $('#' + id).text(input.files[0].name).parent().css({'background': '#eff6ff','border-style': 'solid','border-color': '#1d4ed8'});
        }
    }

    /**
     * AJAX SUBMISSION
     */
    async function submitTdsChallan() {
        if ($('#tds_submit_btn').prop('disabled')) return;
        const form = $('#tdsUploadForm')[0];
        if(!form.checkValidity()) { form.reportValidity(); return; }
        $('#tds_upload_progress').removeClass('d-none');
        $('#tds_submit_btn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span> Transmitting...');
        function uploadError(message) {
            $('#tds_result_alert').removeClass('d-none alert-success').addClass('alert alert-danger').text(message);
            $('#tds_submit_btn').prop('disabled', false).html('Submit Documentation');
            $('#tds_upload_progress').addClass('d-none');
        }
        $('#tds_result_alert').addClass('d-none');
        let fd;
        try {
            fd = await AdminUserUpload.prepare(form, {
                file: Math.min(window.adminUserUploadLimits.file || Infinity, 5 * 1024 * 1024),
                post: window.adminUserUploadLimits.post
            });
        } catch (error) { uploadError(error.message); return; }

        $.ajax({
            url: '<?= site_url('payments/savetdschallan') ?>',
            type: 'POST', data: fd, processData: false, contentType: false, dataType: 'json',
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
                AdminUserUpload.refresh(res);
                if(res.success) {
                    $('#tds_result_alert').removeClass('d-none alert-danger').addClass('alert alert-success').html('<strong>Documentation Submitted!</strong> Records updated.');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    uploadError(res.message || 'Unable to submit documentation.');
                }
            },
            error: function(xhr) { uploadError(AdminUserUpload.error(xhr)); }
        });
    }

    /* =========================================================
     * LEGACY LOCAL PDF HELPER
     * =========================================================
     * This is retained for backwards compatibility only. User-facing invoice
     * downloads use the server-issued, access-controlled PDF below.
     */
    let _jsPdfLoad = null;
    function loadJsPDF() {
        if (_jsPdfLoad) return _jsPdfLoad;
        _jsPdfLoad = new Promise((resolve, reject) => {
            if (window.jspdf && window.jspdf.jsPDF) { resolve(); return; }
            const s = document.createElement('script');
            s.src = 'https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js';
            s.onload  = () => resolve();
            s.onerror = () => { _jsPdfLoad = null; reject(new Error('Failed to load jsPDF')); };
            document.head.appendChild(s);
        });
        return _jsPdfLoad;
    }

    function _fmtINR(n) {
        const v = parseFloat(n);
        if (isNaN(v)) return '0.00';
        return v.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    // Builds and saves the payment-receipt PDF for one payment. Shared by the
    // modal's "Download Receipt" button and the per-row "Receipt" button, so
    // both produce the identical document. The caller owns the spinner.
    async function buildReceiptPdf(p, b, docType) {
            docType = docType || 'Receipt';   // 'Receipt' (row button) or 'Invoice' (modal button)
            const _isInvoice = (docType === 'Invoice');   // bill (billed/due) vs proof-of-payment (paid)
            await loadJsPDF();
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF({ unit: 'pt', format: 'a4' });   // 595 x 842 pt

            // Faint GS watermark, drawn FIRST so every later element sits on top
            // of it. The JPEG is already baked faint on white, so its box is
            // invisible except the light logo.
            try {
                const wmUrl = '<?= base_url('assets/images/gs-watermark.jpg') ?>';
                const wmData = await fetch(wmUrl).then(r => r.blob()).then(bl => new Promise(res => {
                    const fr = new FileReader(); fr.onload = () => res(fr.result); fr.readAsDataURL(bl);
                }));
                const pw = doc.internal.pageSize.getWidth();
                const ph = doc.internal.pageSize.getHeight();
                const wm = Math.min(pw, ph) * 0.6;
                doc.addImage(wmData, 'JPEG', (pw - wm) / 2, (ph - wm) / 2, wm, wm);
            } catch (e) { /* watermark is optional — never block the receipt */ }

            const pageW    = doc.internal.pageSize.getWidth();
            const margin   = 40;
            const contentW = pageW - margin * 2;
            let y          = margin;

            // ─── Header band ───────────────────────────────────────────
            doc.setFillColor(48, 79, 254);   // primary blue
            doc.rect(0, 0, pageW, 90, 'F');

            doc.setTextColor(255);
            doc.setFont('helvetica', 'bold');
            doc.setFontSize(20);
            doc.text('ANGC Infra', margin, 38);

            doc.setFont('helvetica', 'normal');
            doc.setFontSize(10);
            doc.text(_isInvoice ? 'Tax Invoice' : 'Payment Receipt', margin, 56);

            // Top-right: Sale ID
            doc.setFontSize(9);
            const saleLabel = 'SALE ID';
            doc.text(saleLabel, pageW - margin, 38, { align: 'right' });
            doc.setFont('helvetica', 'bold');
            doc.setFontSize(12);
            doc.text(String(p.sale_id || '—'), pageW - margin, 56, { align: 'right' });

            y = 110;

            // ─── Amount Highlight ──────────────────────────────────────
            doc.setFillColor(238, 241, 255);
            doc.rect(margin, y, contentW, 60, 'F');

            doc.setTextColor(85, 85, 85);
            doc.setFont('helvetica', 'normal');
            doc.setFontSize(9);
            doc.text(_isInvoice ? 'TOTAL BILLED' : 'AMOUNT PAID', margin + 14, y + 22);

            if (_isInvoice) { doc.setTextColor(48, 79, 254); } else { doc.setTextColor(13, 155, 108); }
            doc.setFont('helvetica', 'bold');
            doc.setFontSize(22);
            const _highlightAmt = _isInvoice
                ? (p.amount_billed != null ? p.amount_billed : p.amount_paid)
                : p.amount_paid;
            doc.text('INR ' + _fmtINR(_highlightAmt), margin + 14, y + 48);

            // Right side of highlight: status + role
            doc.setTextColor(85, 85, 85);
            doc.setFont('helvetica', 'normal');
            doc.setFontSize(9);
            doc.text('STATUS', pageW - margin - 14, y + 22, { align: 'right' });

            const status = p.status || 'New';
            const statusLabel = status === 'New' ? 'Under Verification' : status;
            const statusColor = status === 'Approved' ? [13, 155, 108] : [217, 119, 6];
            doc.setTextColor(...statusColor);
            doc.setFont('helvetica', 'bold');
            doc.setFontSize(13);
            doc.text(statusLabel.toUpperCase(), pageW - margin - 14, y + 42, { align: 'right' });

            doc.setTextColor(85, 85, 85);
            doc.setFont('helvetica', 'normal');
            doc.setFontSize(9);
            doc.text((p.broinv || 'Investor') + ' - ' + (b.bi === 'Investor' ? (p.project_name || '') : 'Broker Registration'),
                     pageW - margin - 14, y + 56, { align: 'right' });

            y += 80;

            // ─── Helper to draw a labeled section ──────────────────────
            const drawSectionHeader = (label) => {
                doc.setTextColor(110, 110, 130);
                doc.setFont('helvetica', 'bold');
                doc.setFontSize(9);
                doc.text(label.toUpperCase(), margin, y);
                doc.setDrawColor(225, 228, 234);
                doc.setLineWidth(0.5);
                doc.line(margin, y + 4, pageW - margin, y + 4);
                y += 16;
            };
            // 2-column row
            const drawKVRow = (k1, v1, k2, v2) => {
                const col1X = margin;
                const col2X = margin + contentW / 2 + 10;
                const colW  = contentW / 2 - 10;

                doc.setFont('helvetica', 'normal');
                doc.setFontSize(8);
                doc.setTextColor(130, 130, 145);
                doc.text(k1.toUpperCase(), col1X, y);
                if (k2) doc.text(k2.toUpperCase(), col2X, y);

                doc.setFont('helvetica', 'bold');
                doc.setFontSize(10);
                doc.setTextColor(30, 30, 50);
                const lines1 = doc.splitTextToSize(String(v1 || '—'), colW);
                doc.text(lines1, col1X, y + 13);
                let h1 = lines1.length * 12;

                let h2 = 0;
                if (k2) {
                    const lines2 = doc.splitTextToSize(String(v2 || '—'), colW);
                    doc.text(lines2, col2X, y + 13);
                    h2 = lines2.length * 12;
                }
                y += Math.max(h1, h2) + 12;
            };
            // single full-width row for long content (notes, address)
            const drawWideRow = (k, v) => {
                doc.setFont('helvetica', 'normal');
                doc.setFontSize(8);
                doc.setTextColor(130, 130, 145);
                doc.text(k.toUpperCase(), margin, y);

                doc.setFont('helvetica', 'normal');
                doc.setFontSize(9);
                doc.setTextColor(60, 60, 80);
                const lines = doc.splitTextToSize(String(v || '—'), contentW);
                doc.text(lines, margin, y + 13);
                y += 13 + lines.length * 11 + 8;
            };

            const checkPageBreak = (extraNeeded) => {
                if (y + extraNeeded > 800) {
                    doc.addPage();
                    y = margin;
                }
            };

            // ─── Customer Details ──────────────────────────────────────
            drawSectionHeader('Customer Details');
            const fullName = ((p.first_name || '') + ' ' + (p.last_name || '')).trim() || '—';
            drawKVRow('Full Name', fullName, 'Reference Code', p.ref_code);
            checkPageBreak(60);
            drawKVRow('Email',     p.email,    'Mobile',         p.mobile);
            checkPageBreak(60);
            drawKVRow('PAN',       (p.pancard || '—').toString().toUpperCase(),
                      'Sponsor Code', p.sponsor_id);
            checkPageBreak(60);

            const addrParts = [p.address, p.city, p.state, p.pincode, p.country]
                              .filter(x => x && String(x).trim().length);
            drawWideRow('Address', addrParts.length ? addrParts.join(', ') : '—');
            y += 6;

            // ─── Transaction Information ───────────────────────────────
            checkPageBreak(40);
            drawSectionHeader(_isInvoice ? 'Bill Details' : 'Transaction Information');
            drawKVRow('Sale ID',        p.sale_id,
                      'Submission Date', p.payment_date);
            checkPageBreak(60);
            drawKVRow('Project Scope',  b.bi === 'Investor' ? (p.project_name || '—') : 'Broker Registration',
                      'Units',           p.sold_units || '0');
            checkPageBreak(60);
            drawKVRow('Payment Mode',   p.payment_method,
                      'Reference (UTR/TXN)', p.transaction_id || 'Pending System Sync');
            checkPageBreak(60);

            // Amount breakdown (if billing fields are present)
            if (p.amount_billed != null) {
                drawKVRow('Amount Billed', 'INR ' + _fmtINR(p.amount_billed),
                          'TDS Deducted',  'INR ' + _fmtINR(p.tds_amount || 0));
                checkPageBreak(60);
                drawKVRow('Amount Paid',   'INR ' + _fmtINR(p.amount_paid),
                          _isInvoice ? 'Balance Due' : 'Balance', 'INR ' + _fmtINR(p.balance || 0));
                checkPageBreak(60);
            }

            // Discount info if any
            if ((parseFloat(p.coupon_applied_amount) || 0) > 0) {
                drawKVRow('Credit Note Applied', 'INR ' + _fmtINR(p.coupon_applied_amount),
                          'Code Discount',        p.roi_code ? (p.roi_code + ' (' + (p.roi_percent || 0) + '%)') : '—');
                checkPageBreak(60);
            }

            // ─── Notes ──────────────────────────────────────────────────
            const noteVal = (p.notes || '').toString().trim();
            if (noteVal) {
                checkPageBreak(40);
                drawSectionHeader('Accounts Note');
                drawWideRow('', noteVal);
            }

            // ─── Footer ─────────────────────────────────────────────────
            const footY = 815;
            doc.setDrawColor(225, 228, 234);
            doc.line(margin, footY - 12, pageW - margin, footY - 12);
            doc.setFont('helvetica', 'normal');
            doc.setFontSize(8);
            doc.setTextColor(140, 140, 155);
            doc.text('This is a system-generated ' + (_isInvoice ? 'tax invoice' : 'receipt') + '. Generated on ' +
                     new Date().toLocaleString('en-IN', {
                         day: '2-digit', month: 'short', year: 'numeric',
                         hour: '2-digit', minute: '2-digit'
                     }),
                     margin, footY);
            doc.text('ANGC Infra  |  nivaragrand.com',
                     pageW - margin, footY, { align: 'right' });

            // ─── Save ───────────────────────────────────────────────────
            const filename = docType + '_' + (p.sale_id || 'ANGC Infra') + '.pdf';
            doc.save(filename);
    }

    // The receipt becomes available once a payment is Accounts-verified. The
    // invoice remains separately gated until Accounts has sent it to the member.
    const paymentReceiptBaseUrl = '<?= site_url('secure/payment-receipt') ?>';
    const paymentInvoiceBaseUrl = '<?= site_url('secure/payment-invoice') ?>';

    function downloadPaymentDocument(baseUrl, paymentId) {
        if (!Number.isInteger(Number(paymentId)) || Number(paymentId) <= 0) return;
        const link = document.createElement('a');
        link.href = baseUrl + '/' + encodeURIComponent(paymentId);
        link.target = '_blank';
        link.rel = 'noopener';
        document.body.appendChild(link);
        link.click();
        link.remove();
    }

    // Per-row receipt: available after final Accounts verification.
    function downloadReceiptFor(id) {
        downloadPaymentDocument(paymentReceiptBaseUrl, id);
    }

    // Per-row invoice: available only after the invoice email is sent.
    function downloadInvoiceFor(id) {
        downloadPaymentDocument(paymentInvoiceBaseUrl, id);
    }
    </script>
    <script>
    // Refresh this page on its own when something it shows changes elsewhere
    // (an admin enabling refunds, a refund status change, a payment approval).
    (function () {
        var current = <?= json_encode($historySig ?? '') ?>;
        if (!current) return;
        var url = '<?= site_url('properties/historystate') ?>';
        var busy = false;
        function check() {
            if (busy || document.hidden) return;
            busy = true;
            fetch(url, { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } })
                .then(function (r) { return r.ok ? r.json() : null; })
                .then(function (j) { if (j && typeof j.sig === 'string' && j.sig !== current) { location.reload(); } })
                .catch(function () {})
                .finally(function () { busy = false; });
        }
        setInterval(check, 10000);
        document.addEventListener('visibilitychange', function () { if (!document.hidden) check(); });
        window.addEventListener('focus', check);
    })();
    </script>
</body>
</html>
