<!DOCTYPE html>
<html lang="en">
    
<head>
    <meta charset="utf-8" />
    <title>Pending Payments | Nivara Grand</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured System To Generate Earnings" name="description" />
    <meta content="iMolecule" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <?= view('layouts/_favicon') ?>

    <!-- DataTables CSS -->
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
        /* ── Base Typography & Variables ── */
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

        body, .content-page {
            font-family: 'DM Sans', sans-serif !important;
            background-color: var(--pp-bg) !important;
        }

        /* ── Page Header ── */
        .pp-page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 28px;
            padding: 28px 0 0;
        }

        .pp-page-header .pp-title-group h1 {
            font-size: 1.55rem;
            font-weight: 700;
            color: var(--pp-text-primary);
            letter-spacing: -0.02em;
            margin: 0 0 4px;
            line-height: 1.2;
        }

        .pp-page-header .pp-title-group .pp-breadcrumb {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: .78rem;
            color: var(--pp-text-muted);
        }
        .pp-breadcrumb span { color: var(--pp-text-muted); }
        .pp-breadcrumb a { color: var(--pp-text-secondary); text-decoration: none; }
        .pp-breadcrumb a:hover { color: var(--pp-accent); }
        .pp-breadcrumb .pp-bc-sep { opacity: .5; }

        /* ── Stats Strip ── */
        .pp-stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .pp-stat-card {
            background: var(--pp-surface);
            border-radius: var(--pp-radius);
            border: 1px solid var(--pp-border);
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: var(--pp-shadow-sm);
            transition: box-shadow .2s, transform .2s;
        }
        .pp-stat-card:hover { box-shadow: var(--pp-shadow); transform: translateY(-1px); }

        .pp-stat-icon {
            width: 44px; height: 44px;
            border-radius: var(--pp-radius-sm);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }
        .pp-stat-icon.blue  { background: var(--pp-accent-light); color: var(--pp-accent); }
        .pp-stat-icon.green { background: var(--pp-success-bg); color: var(--pp-success); }
        .pp-stat-icon.amber { background: var(--pp-warning-bg); color: var(--pp-warning); }
        .pp-stat-icon.red   { background: var(--pp-danger-bg); color: var(--pp-danger); }

        .pp-stat-body { min-width: 0; }
        .pp-stat-value {
            font-size: 1.5rem; font-weight: 700;
            color: var(--pp-text-primary); line-height: 1.1;
            font-variant-numeric: tabular-nums;
        }
        .pp-stat-label {
            font-size: .72rem; font-weight: 500;
            color: var(--pp-text-muted);
            text-transform: uppercase; letter-spacing: .05em;
            margin-top: 2px;
        }

        /* ── Main Card ── */
        .pp-card {
            background: var(--pp-surface);
            border-radius: var(--pp-radius);
            border: 1px solid var(--pp-border);
            box-shadow: var(--pp-shadow);
            overflow: hidden;
        }

        .pp-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 24px 16px;
            border-bottom: 1px solid var(--pp-border);
            gap: 12px;
            flex-wrap: wrap;
        }

        .pp-card-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--pp-text-primary);
            display: flex;
            align-items: center;
            gap: 9px;
            letter-spacing: -.01em;
        }
        .pp-card-title .pp-card-title-icon {
            width: 34px; height: 34px;
            border-radius: var(--pp-radius-sm);
            background: var(--pp-accent-light);
            color: var(--pp-accent);
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem;
        }

        .pp-card-body { padding: 0; }

        /* ── Table Styling ── */
        #vusers-table {
            width: 100% !important;
            border-collapse: separate !important;
            border-spacing: 0 !important;
            font-size: .875rem;
        }

        #vusers-table thead tr th {
            background: #f7f8fc !important;
            color: var(--pp-text-secondary) !important;
            font-size: .7rem !important;
            font-weight: 600 !important;
            text-transform: uppercase !important;
            letter-spacing: .07em !important;
            padding: 13px 16px !important;
            border: none !important;
            border-bottom: 2px solid var(--pp-border) !important;
            white-space: nowrap;
        }

        #vusers-table tbody tr {
            transition: background .15s;
        }
        #vusers-table tbody tr:hover td {
            background: #f7f9ff !important;
        }
        #vusers-table tbody tr td {
            padding: 13px 16px !important;
            border: none !important;
            border-bottom: 1px solid var(--pp-border) !important;
            color: var(--pp-text-primary);
            vertical-align: middle;
        }
        #vusers-table tbody tr:last-child td {
            border-bottom: none !important;
        }

        /* User name cell */
        .pp-user-cell { display: flex; align-items: center; gap: 11px; }
        .pp-avatar {
            width: 34px; height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--pp-accent) 0%, #5c7cfa 100%);
            color: #fff;
            font-size: .75rem; font-weight: 700;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            letter-spacing: .03em;
        }
        .pp-user-name { font-weight: 600; color: var(--pp-text-primary); line-height: 1.2; font-size: .875rem; }
        .pp-user-id { font-size: .72rem; color: var(--pp-text-muted); font-family: 'DM Mono', monospace; }

        /* Email cell */
        .pp-email-cell { font-size: .8rem; color: var(--pp-text-secondary); }

        /* Rank badge */
        .pp-rank-badge {
            display: inline-flex; align-items: center;
            background: var(--pp-accent-light);
            color: var(--pp-accent);
            font-size: .7rem; font-weight: 600;
            padding: 3px 9px; border-radius: 20px;
            letter-spacing: .02em;
        }

        /* Type badge */
        .pp-type-badge {
            display: inline-flex; align-items: center; gap: 5px;
            font-size: .75rem; font-weight: 600;
            padding: 3px 10px; border-radius: 20px;
        }
        .pp-type-badge.broker   { background: #fff0e6; color: #c05621; }
        .pp-type-badge.investor { background: var(--pp-info-bg); color: var(--pp-info); }
        .pp-type-badge.other    { background: #f0f0f5; color: #555; }

        /* Sponsor cell */
        .pp-sponsor-name  { font-weight: 500; color: var(--pp-text-primary); font-size: .825rem; }
        .pp-sponsor-phone { font-size: .72rem; color: var(--pp-text-muted); font-family: 'DM Mono', monospace; }

        /* CN Status Badges */
        .pp-cn-badge {
            display: inline-flex; align-items: center; gap: 5px;
            font-size: .72rem; font-weight: 600;
            padding: 4px 10px; border-radius: 20px;
            white-space: nowrap;
        }
        .pp-cn-badge.active   { background: var(--pp-success-bg); color: var(--pp-success); }
        .pp-cn-badge.used     { background: var(--pp-danger-bg);  color: var(--pp-danger); }
        .pp-cn-badge.none     { background: #f0f0f7; color: var(--pp-text-secondary); }
        .pp-cn-badge.reissue  { background: var(--pp-accent-light); color: var(--pp-accent); }

        /* Action Buttons */
        .pp-actions { display: flex; align-items: center; gap: 6px; }

        .pp-btn-action {
            width: 34px; height: 34px;
            border-radius: var(--pp-radius-xs);
            border: 1px solid transparent;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: .9rem;
            cursor: pointer;
            transition: all .15s;
            text-decoration: none;
            position: relative;
        }
        .pp-btn-action:disabled { opacity: .45; cursor: not-allowed; }
        .pp-btn-action:not(:disabled):hover { transform: translateY(-1px); box-shadow: 0 4px 10px rgba(0,0,0,.12); }

        .pp-btn-action.email  { background: var(--pp-accent-light); color: var(--pp-accent); border-color: #c8d5fb; }
        .pp-btn-action.email:hover:not(:disabled)  { background: var(--pp-accent); color: #fff; }

        .pp-btn-action.cn     { background: var(--pp-warning-bg); color: var(--pp-warning); border-color: #fde68a; }
        .pp-btn-action.cn:hover:not(:disabled)     { background: #f59e0b; color: #fff; }
        .pp-btn-action.cn:disabled { background: #f5f5f5; color: #bbb; border-color: #e5e5e5; }

        .pp-btn-action.whatsapp { background: var(--pp-success-bg); color: var(--pp-success); border-color: #b7f0d8; }
        .pp-btn-action.whatsapp:hover:not(:disabled) { background: #25d366; color: #fff; }

        .pp-btn-action.view   { background: var(--pp-info-bg); color: var(--pp-info); border-color: #bee3f8; }
        .pp-btn-action.view:hover:not(:disabled)   { background: var(--pp-info); color: #fff; }

        /* ── DataTables overrides ── */
        .dataTables_wrapper .dataTables_filter input {
            border: 1.5px solid var(--pp-border) !important;
            border-radius: var(--pp-radius-xs) !important;
            padding: 6px 12px 6px 34px !important;
            font-size: .825rem !important;
            font-family: 'DM Sans', sans-serif !important;
            outline: none !important;
            background: #f7f8fc url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%238fa0b8' stroke-width='2.5'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cpath d='m21 21-4.35-4.35'/%3E%3C/svg%3E") no-repeat 10px center !important;
            transition: border-color .2s, box-shadow .2s !important;
        }
        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: var(--pp-accent) !important;
            box-shadow: 0 0 0 3px rgba(59,91,219,.12) !important;
        }
        .dataTables_wrapper .dataTables_filter label { font-size: .825rem; color: var(--pp-text-secondary); }
        .dataTables_wrapper .dataTables_length select {
            border: 1.5px solid var(--pp-border) !important;
            border-radius: var(--pp-radius-xs) !important;
            padding: 5px 28px 5px 10px !important;
            font-size: .825rem !important;
            font-family: 'DM Sans', sans-serif !important;
        }
        .dataTables_wrapper .dataTables_length label { font-size: .825rem; color: var(--pp-text-secondary); }
        .dataTables_wrapper .dataTables_info { font-size: .8rem; color: var(--pp-text-muted); }
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-radius: var(--pp-radius-xs) !important;
            font-size: .8rem !important;
            font-family: 'DM Sans', sans-serif !important;
            color: var(--pp-text-secondary) !important;
            padding: 4px 10px !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: var(--pp-accent) !important;
            border-color: var(--pp-accent) !important;
            color: #fff !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover:not(.current) {
            background: var(--pp-accent-light) !important;
            border-color: transparent !important;
            color: var(--pp-accent) !important;
        }
        div.dt-buttons { margin-bottom: 0; }
        .dt-buttons .dt-button {
            background: var(--pp-surface) !important;
            border: 1.5px solid var(--pp-border) !important;
            border-radius: var(--pp-radius-xs) !important;
            color: var(--pp-text-secondary) !important;
            font-size: .8rem !important;
            font-family: 'DM Sans', sans-serif !important;
            padding: 6px 14px !important;
            box-shadow: none !important;
            transition: all .15s !important;
        }
        .dt-buttons .dt-button:hover {
            background: var(--pp-accent-light) !important;
            border-color: var(--pp-accent) !important;
            color: var(--pp-accent) !important;
        }

        /* ── DataTables toolbar override ── */
        #vusers-table_wrapper {
            border-radius: 0 0 var(--pp-radius) var(--pp-radius);
        }

        /* Top toolbar: buttons left, search right */
        #pp-dt-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 14px 20px;
            border-bottom: 1px solid var(--pp-border);
            background: #fafbfd;
        }
        #pp-dt-toolbar-left  { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        #pp-dt-toolbar-right { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }

        /* Length selector inside toolbar */
        #pp-dt-toolbar .dataTables_length { margin: 0; }
        #pp-dt-toolbar .dataTables_length label {
            display: flex; align-items: center; gap: 6px;
            font-size: .8rem; color: var(--pp-text-secondary); margin: 0; white-space: nowrap;
        }

        /* Search box inside toolbar */
        #pp-dt-toolbar .dataTables_filter { margin: 0; }
        #pp-dt-toolbar .dataTables_filter label {
            display: flex; align-items: center; gap: 6px;
            font-size: .8rem; color: var(--pp-text-secondary); margin: 0;
        }

        /* Bottom footer: info left, pagination right */
        #pp-dt-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 12px 20px;
            border-top: 1px solid var(--pp-border);
            background: #fafbfd;
            border-radius: 0 0 var(--pp-radius) var(--pp-radius);
        }
        #pp-dt-footer .dataTables_info {
            font-size: .8rem; color: var(--pp-text-muted); margin: 0;
        }
        #pp-dt-footer .dataTables_paginate { margin: 0; }

        /* Hide the default DT wrapper row gutters so our custom divs are clean */
        .dataTables_wrapper > .row { display: none !important; }
        #pp-dt-toolbar, #pp-dt-footer { display: flex !important; }

        /* ── Modals ── */
        .pp-modal .modal-content {
            border: none !important;
            border-radius: 16px !important;
            overflow: hidden !important;
            box-shadow: var(--pp-shadow-lg) !important;
            font-family: 'DM Sans', sans-serif !important;
        }
        .pp-modal .modal-header {
            padding: 20px 24px 16px !important;
            border-bottom: 1px solid var(--pp-border) !important;
        }
        .pp-modal .modal-title {
            font-size: .95rem !important;
            font-weight: 700 !important;
            color: var(--pp-text-primary) !important;
            display: flex; align-items: center; gap: 8px;
        }
        .pp-modal .modal-body { padding: 22px 24px !important; }
        .pp-modal .modal-footer {
            padding: 14px 24px 20px !important;
            border-top: 1px solid var(--pp-border) !important;
            gap: 8px !important;
        }

        /* Confirm modal icon circle */
        .pp-modal-icon-circle {
            width: 60px; height: 60px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
            margin: 0 auto 16px;
        }
        .pp-modal-icon-circle.blue   { background: var(--pp-accent-light); color: var(--pp-accent); }
        .pp-modal-icon-circle.green  { background: var(--pp-success-bg); color: var(--pp-success); }
        .pp-modal-icon-circle.amber  { background: var(--pp-warning-bg); color: var(--pp-warning); }
        .pp-modal-confirm-title { font-size: 1.05rem; font-weight: 700; color: var(--pp-text-primary); margin-bottom: 6px; }
        .pp-modal-confirm-sub   { font-size: .83rem; color: var(--pp-text-secondary); margin-bottom: 4px; }
        .pp-modal-confirm-name  { font-size: .95rem; font-weight: 700; color: var(--pp-text-primary); margin-bottom: 2px; }
        .pp-modal-confirm-email { font-size: .78rem; color: var(--pp-text-muted); margin-bottom: 18px; }

        /* Form inputs in modal */
        .pp-modal .form-label {
            font-size: .75rem !important;
            font-weight: 600 !important;
            color: var(--pp-text-secondary) !important;
            text-transform: uppercase !important;
            letter-spacing: .05em !important;
            margin-bottom: 5px !important;
        }
        .pp-modal .form-control,
        .pp-modal .form-select {
            border: 1.5px solid var(--pp-border) !important;
            border-radius: var(--pp-radius-xs) !important;
            font-size: .875rem !important;
            font-family: 'DM Sans', sans-serif !important;
            color: var(--pp-text-primary) !important;
            padding: 8px 12px !important;
            transition: border-color .2s, box-shadow .2s !important;
        }
        .pp-modal .form-control:focus,
        .pp-modal .form-select:focus {
            border-color: var(--pp-accent) !important;
            box-shadow: 0 0 0 3px rgba(59,91,219,.12) !important;
            outline: none !important;
        }
        .pp-modal .form-control[readonly] { background: #f7f8fc !important; color: var(--pp-text-secondary) !important; }
        .pp-modal .form-control.text-primary { color: var(--pp-accent) !important; font-family: 'DM Mono', monospace !important; font-weight: 600 !important; }

        /* Credit note header */
        .pp-cn-modal-header {
            background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
            border-bottom: 1px solid #fde68a !important;
        }
        .pp-cn-modal-header .modal-title { color: #92400e !important; }
        .pp-cn-modal-header .btn-close { filter: none !important; }

        /* Section divider in CN modal */
        .pp-form-section-label {
            font-size: .7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: var(--pp-text-muted);
            margin: 18px 0 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .pp-form-section-label::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--pp-border);
        }

        /* Modal buttons */
        .pp-btn { 
            border-radius: var(--pp-radius-xs) !important;
            font-family: 'DM Sans', sans-serif !important;
            font-weight: 600 !important;
            font-size: .85rem !important;
            padding: 9px 18px !important;
            transition: all .15s !important;
        }
        .pp-btn-ghost   { background: #f0f2f7 !important; border-color: transparent !important; color: var(--pp-text-secondary) !important; }
        .pp-btn-ghost:hover { background: var(--pp-border) !important; }
        .pp-btn-primary { background: var(--pp-accent) !important; border-color: var(--pp-accent) !important; color: #fff !important; }
        .pp-btn-primary:hover { background: var(--pp-accent-hover) !important; border-color: var(--pp-accent-hover) !important; }
        .pp-btn-success { background: var(--pp-success) !important; border-color: var(--pp-success) !important; color: #fff !important; }
        .pp-btn-success:hover { background: #07815a !important; }
        .pp-btn-warning { background: #f59e0b !important; border-color: #f59e0b !important; color: #fff !important; }
        .pp-btn-warning:hover { background: #d97706 !important; }

        /* ── Toast ── */
        .pp-toast {
            display:flex; align-items:flex-start; gap:12px;
            background:#fff; border-radius:12px; padding:14px 16px;
            box-shadow: 0 8px 30px rgba(0,0,0,.12), 0 2px 8px rgba(0,0,0,.06);
            pointer-events:all;
            animation:ppSlideIn .25s cubic-bezier(.21,1.02,.73,1) forwards;
            border-left: 4px solid #ccc;
            min-width: 300px;
        }
        .pp-toast.pp-success { border-color: var(--pp-success); }
        .pp-toast.pp-error   { border-color: var(--pp-danger); }
        .pp-toast.pp-info    { border-color: var(--pp-accent); }
        .pp-toast-icon { font-size:1.2rem; margin-top:2px; flex-shrink:0; }
        .pp-toast.pp-success .pp-toast-icon { color: var(--pp-success); }
        .pp-toast.pp-error   .pp-toast-icon { color: var(--pp-danger); }
        .pp-toast.pp-info    .pp-toast-icon { color: var(--pp-accent); }
        .pp-toast-body  { flex:1; min-width:0; }
        .pp-toast-title { font-weight:700; font-size:.83rem; color: var(--pp-text-primary); margin-bottom:2px; }
        .pp-toast-msg   { font-size:.8rem; color: var(--pp-text-secondary); line-height:1.4; }
        .pp-toast-close { background:none; border:none; cursor:pointer; color: var(--pp-text-muted); font-size:.95rem; padding:0; flex-shrink:0; line-height:1; }
        .pp-toast-close:hover { color: var(--pp-text-primary); }
        @keyframes ppSlideIn { from { opacity:0; transform:translateX(30px) scale(.97); } to { opacity:1; transform:translateX(0) scale(1); } }
        @keyframes ppFadeOut { to   { opacity:0; transform:translateX(20px) scale(.95); } }

        /* ── Misc ── */
        .pp-mobile-mono { font-size: .78rem; color: var(--pp-text-secondary); font-family: 'DM Mono', monospace; }
        .btn-circle { width:50px;height:50px;padding:0;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:1.25rem; }
        .col-auto { flex:0 0 auto; width:auto; }
    </style>
</head>

<body>

<div id="wrapper">

    <!-- Topbar -->
    <?= view('layouts/topbar'); ?>

    <!-- Sidebar -->
    <div class="left-side-menu">
        <div class="h-100" data-simplebar>
            <?= view('layouts/sidemenu'); ?>
            <div class="clearfix"></div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="content-page">
        <div class="content">
            <div class="container-fluid">

                <!-- Page Header -->
                <div class="pp-page-header">
                    <div class="pp-title-group">
                        <h1>Pending Payments</h1>
                        <div class="pp-breadcrumb">
                            <a href="javascript:void(0);">angcINFRA</a>
                            <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                            <a href="javascript:void(0);">Users</a>
                            <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                            <span>Pending Payments</span>
                        </div>
                    </div>
                </div>

                <!-- Stats Strip -->
                <?php
                    $totalCount    = count($userswithpp);
                    $cnActiveCount = 0; $cnNoneCount = 0; $cnUsedCount = 0;
                    foreach ($userswithpp as $u) {
                        $s = (int)($u['active_credit_note'] ?? 2);
                        if ($s === 0) $cnActiveCount++;
                        elseif ($s === 1) $cnUsedCount++;
                        elseif ($s === 2) $cnNoneCount++;
                    }
                ?>
                <div class="pp-stats-row">
                    <div class="pp-stat-card">
                        <div class="pp-stat-icon blue"><i class="bi bi-people-fill"></i></div>
                        <div class="pp-stat-body">
                            <div class="pp-stat-value"><?= $totalCount ?></div>
                            <div class="pp-stat-label">Total Pending</div>
                        </div>
                    </div>
                    <div class="pp-stat-card">
                        <div class="pp-stat-icon red"><i class="bi bi-exclamation-circle-fill"></i></div>
                        <div class="pp-stat-body">
                            <div class="pp-stat-value"><?= $cnNoneCount ?></div>
                            <div class="pp-stat-label">No Credit Note</div>
                        </div>
                    </div>
                    <div class="pp-stat-card">
                        <div class="pp-stat-icon green"><i class="bi bi-ticket-perforated-fill"></i></div>
                        <div class="pp-stat-body">
                            <div class="pp-stat-value"><?= $cnActiveCount ?></div>
                            <div class="pp-stat-label">Active CN</div>
                        </div>
                    </div>
                    <div class="pp-stat-card">
                        <div class="pp-stat-icon amber"><i class="bi bi-clock-history"></i></div>
                        <div class="pp-stat-body">
                            <div class="pp-stat-value"><?= $cnUsedCount ?></div>
                            <div class="pp-stat-label">CN Used – Unpaid</div>
                        </div>
                    </div>
                </div>

                <!-- Main Card -->
                <div class="pp-card">
                    <div class="pp-card-header">
                        <div class="pp-card-title">
                            <div class="pp-card-title-icon">
                                <i class="bi bi-clock-fill"></i>
                            </div>
                            Users With Pending First Payments
                        </div>
                    </div>

                    <div class="pp-card-body">
                        <?= csrf_field() ?>
                        <table id="vusers-table" class="table" width="100%">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>User</th>
                                    <th>Email</th>
                                    <th>Rank</th>
                                    <th>Mobile</th>
                                    <th>Type</th>
                                    <th>Sponsor</th>
                                    <th>CN Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                foreach ($userswithpp as $user):
                                    $waNumber = preg_replace('/[^0-9]/', '', $user['mobile']);
                                    if (strlen($waNumber) == 10) { $waNumber = '91' . $waNumber; }
                                    $waMsg    = urlencode('Hello '.$user['first_name'].', your angcINFRA account is verified and ready. Please complete your first payment to activate your account. Thank you.');
                                    $waUrl    = 'https://wa.me/'.$waNumber.'?text='.$waMsg;
                                    $waTitle  = 'Send WhatsApp Reminder to '.htmlspecialchars($user['first_name'].' '.$user['last_name']);
                                    $viewUrl  = base_url('profile/viewuser/'.$user['id']).'?from=pp';

                                    $cnStatus   = (int)($user['active_credit_note'] ?? 2);
                                    $cnCanIssue = in_array($cnStatus, [2, 3]);
                                    $cnLabels   = [
                                        0 => ['label' => 'Active CN',       'cls' => 'active',  'icon' => 'bi-check-circle-fill',      'tip' => 'A credit note is already active for this user'],
                                        1 => ['label' => 'CN Used – Unpaid','cls' => 'used',    'icon' => 'bi-exclamation-circle-fill', 'tip' => 'Credit note used but payment not completed'],
                                        2 => ['label' => 'Not Issued',      'cls' => 'none',    'icon' => 'bi-dash-circle',            'tip' => 'Generate a new credit note'],
                                        3 => ['label' => 'Paid – Reissue',  'cls' => 'reissue', 'icon' => 'bi-arrow-repeat',           'tip' => 'Previous CN paid – generate a new one'],
                                    ];
                                    $cnInfo = $cnLabels[$cnStatus] ?? $cnLabels[2];

                                    // Avatar initials
                                    $initials = strtoupper(substr($user['first_name'], 0, 1) . substr($user['last_name'], 0, 1));

                                    // Type class
                                    $typeRaw = strtolower($user['broker_investor'] ?? '');
                                    $typeCls = ($typeRaw === 'broker') ? 'broker' : (($typeRaw === 'investor') ? 'investor' : 'other');
                                    $typeIcon = ($typeRaw === 'broker') ? 'bi-briefcase-fill' : (($typeRaw === 'investor') ? 'bi-graph-up-arrow' : 'bi-person-fill');
                                ?>
                                <tr>
                                    <td><span class="pp-mobile-mono"><?= $i ?></span></td>
                                    <td>
                                        <div class="pp-user-cell">
                                            <div class="pp-avatar"><?= $initials ?></div>
                                            <div>
                                                <div class="pp-user-name"><?= htmlspecialchars($user['first_name'].' '.$user['last_name']) ?></div>
                                                <div class="pp-user-id"><?= htmlspecialchars($user['ref_code'] ?? '') ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="pp-email-cell"><?= htmlspecialchars($user['email']) ?></span></td>
                                    <td><span class="pp-rank-badge"><?= htmlspecialchars($user['rank_name']) ?></span></td>
                                    <td><span class="pp-mobile-mono"><?= htmlspecialchars($user['mobile']) ?></span></td>
                                    <td>
                                        <span class="pp-type-badge <?= $typeCls ?>">
                                            <i class="bi <?= $typeIcon ?>"></i>
                                            <?= htmlspecialchars($user['broker_investor']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="pp-sponsor-name"><?= htmlspecialchars($user['sponsor_name']) ?></div>
                                        <div class="pp-sponsor-phone"><?= htmlspecialchars($user['sponsor_mobile']) ?></div>
                                    </td>
                                    <td>
                                        <span class="pp-cn-badge <?= $cnInfo['cls'] ?>"
                                              data-bs-toggle="tooltip" data-bs-placement="top"
                                              title="<?= htmlspecialchars($cnInfo['tip']) ?>">
                                            <i class="bi <?= $cnInfo['icon'] ?>"></i>
                                            <?= $cnInfo['label'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="pp-actions">

                                            <!-- Email Reminder -->
                                            <form action="<?= base_url('users/sendfpreminder') ?>" method="post" class="m-0 p-0">
                                                <button type="submit"
                                                    class="pp-btn-action email"
                                                    data-name="<?= htmlspecialchars($user['first_name'].' '.$user['last_name']) ?>"
                                                    data-email="<?= htmlspecialchars($user['email']) ?>"
                                                    data-bs-toggle="tooltip" data-bs-placement="top"
                                                    title="Send Reminder Email"
                                                    aria-label="Send Reminder Email">
                                                    <i class="bi bi-envelope-arrow-up"></i>
                                                </button>
                                            </form>

                                            <!-- Credit Note -->
                                            <?php if ($cnCanIssue): ?>
                                                <span data-bs-toggle="tooltip" data-bs-placement="top" title="<?= $cnInfo['tip'] ?>">
                                                    <button type="button"
                                                        class="pp-btn-action cn"
                                                        data-bs-toggle="modal" data-bs-target="#creditNoteModal"
                                                        data-uid="<?= $user['id'] ?>"
                                                        data-ref="<?= htmlspecialchars($user['ref_code']) ?>"
                                                        data-desc="<?= htmlspecialchars($user['first_name'].' '.$user['last_name']) ?>"
                                                        data-eml="<?= htmlspecialchars($user['email']) ?>"
                                                        data-type="<?= htmlspecialchars($user['broker_investor']) ?>"
                                                        data-val="8100"
                                                        data-minp="8100"
                                                        aria-label="Generate Credit Note">
                                                        <i class="bi bi-ticket-perforated-fill"></i>
                                                    </button>
                                                </span>
                                            <?php else: ?>
                                                <span data-bs-toggle="tooltip" data-bs-placement="top" title="<?= $cnInfo['tip'] ?>">
                                                    <button type="button" class="pp-btn-action cn" disabled aria-label="<?= $cnInfo['label'] ?>">
                                                        <i class="bi bi-ticket-perforated-fill"></i>
                                                    </button>
                                                </span>
                                            <?php endif; ?>

                                            <!-- WhatsApp -->
                                            <a href="<?= $waUrl ?>" target="_blank"
                                               class="pp-btn-action whatsapp wa-btn"
                                               data-bs-toggle="tooltip" data-bs-placement="top"
                                               title="<?= $waTitle ?>"
                                               data-wa-name="<?= htmlspecialchars($user['first_name'].' '.$user['last_name']) ?>"
                                               data-wa-number="+<?= $waNumber ?>"
                                               aria-label="WhatsApp Reminder">
                                                <i class="bi bi-whatsapp"></i>
                                            </a>

                                            <!-- View Profile -->
                                            <a href="<?= $viewUrl ?>"
                                               class="pp-btn-action view"
                                               data-bs-toggle="tooltip" data-bs-placement="top"
                                               title="View Profile"
                                               aria-label="View User Profile">
                                                <i class="bi bi-person-bounding-box"></i>
                                            </a>

                                        </div>
                                    </td>
                                </tr>
                                <?php $i++; endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- end main card -->

                <!-- ── Email Confirm Modal ── -->
                <div class="modal fade pp-modal" id="emailConfirmModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" style="max-width:400px;">
                        <div class="modal-content">
                            <div class="modal-body text-center pt-4 px-4 pb-2">
                                <div class="pp-modal-icon-circle blue">
                                    <i class="bi bi-envelope-arrow-up"></i>
                                </div>
                                <div class="pp-modal-confirm-title">Send Reminder Email?</div>
                                <p class="pp-modal-confirm-sub">This will send a first-payment reminder to:</p>
                                <p id="ecm-name"  class="pp-modal-confirm-name"></p>
                                <p id="ecm-email" class="pp-modal-confirm-email"></p>
                            </div>
                            <div class="modal-footer border-0 d-flex gap-2 px-4 pb-4 pt-0">
                                <button type="button" class="btn pp-btn pp-btn-ghost flex-fill" data-bs-dismiss="modal">Cancel</button>
                                <button type="button" class="btn pp-btn pp-btn-primary flex-fill" id="ecm-confirm">
                                    <i class="bi bi-send me-1"></i> Yes, Send
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ── WhatsApp Confirm Modal ── -->
                <div class="modal fade pp-modal" id="waConfirmModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" style="max-width:400px;">
                        <div class="modal-content">
                            <div class="modal-body text-center pt-4 px-4 pb-2">
                                <div class="pp-modal-icon-circle green">
                                    <i class="bi bi-whatsapp"></i>
                                </div>
                                <div class="pp-modal-confirm-title">Open WhatsApp?</div>
                                <p class="pp-modal-confirm-sub">This will open WhatsApp to message:</p>
                                <p id="wacm-name"   class="pp-modal-confirm-name"></p>
                                <p id="wacm-number" class="pp-modal-confirm-email"></p>
                            </div>
                            <div class="modal-footer border-0 d-flex gap-2 px-4 pb-4 pt-0">
                                <button type="button" class="btn pp-btn pp-btn-ghost flex-fill" data-bs-dismiss="modal">Cancel</button>
                                <a id="wacm-link" href="#" target="_blank" class="btn pp-btn pp-btn-success flex-fill" data-bs-dismiss="modal">
                                    <i class="bi bi-whatsapp me-1"></i> Open WhatsApp
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ── Credit Note Modal ── -->
                <div class="modal fade pp-modal" id="creditNoteModal" tabindex="-1" aria-labelledby="creditNoteModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header pp-cn-modal-header">
                                <h5 class="modal-title" id="creditNoteModalLabel">
                                    <i class="bi bi-ticket-perforated-fill"></i>
                                    Generate Credit Note
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form id="creditNoteForm" class="needs-validation" novalidate>
                                    <!-- Hidden inputs -->
                                    <input type="hidden" id="cnUserId">
                                    <input type="hidden" id="cnRefCode">
                                    <input type="hidden" id="cnEmail">

                                    <div class="pp-form-section-label">Note Identification</div>

                                    <div class="mb-3">
                                        <label class="form-label">Credit Note Code</label>
                                        <input type="text" class="form-control text-primary" id="cnCodeDisplay" value="Fetching next code…" readonly>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">User / Description</label>
                                            <input type="text" class="form-control" id="cnDesc" readonly>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Ref Code</label>
                                            <input type="text" class="form-control" id="cnRefCodeDisplay" readonly>
                                        </div>
                                    </div>

                                    <div class="pp-form-section-label">Discount Configuration</div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Discount Type</label>
                                            <select class="form-select" id="cnType">
                                                <option value="fixed" selected>Fixed Amount (₹)</option>
                                                <option value="percent">Percentage (%)</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Credit Note Value</label>
                                            <input type="number" step="0.01" class="form-control" id="cnVal" required>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-3 mb-3">
                                            <label class="form-label">Min. Purchase</label>
                                            <input type="number" step="0.01" class="form-control" id="cnMinp" required>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <label class="form-label">Usage Limit</label>
                                            <input type="number" class="form-control" id="cnUsage" value="1" readonly required>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <label class="form-label">Expires At</label>
                                            <input type="date" class="form-control" id="cnExpiry" required>
                                            <div class="invalid-feedback">Please select a valid future date.</div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <label class="form-label">Status</label>
                                            <select class="form-select" id="cnIsActive">
                                                <option value="1" selected>Active</option>
                                                <option value="0">Inactive</option>
                                            </select>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn pp-btn pp-btn-ghost" data-bs-dismiss="modal">Cancel</button>
                                <button type="button" class="btn pp-btn pp-btn-warning" id="btnGenerateCN">
                                    <i class="bi bi-ticket-perforated-fill me-1"></i> Generate & Save
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </div><!-- /container-fluid -->
        </div><!-- /content -->

        <!-- Footer -->
        <?= view('layouts/adminfooter.php') ?>
    </div><!-- /content-page -->
</div><!-- /wrapper -->

<!-- Theme Settings -->
<?= view('layouts/offcanvas.php') ?>

<!-- Vendor JS -->
<script src="<?= base_url('assets/js/vendor.min.js')?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
<script src="<?= base_url('assets/js/pages/datatables.init.js')?>"></script>
<script src="<?= base_url('assets/js/app.js')?>"></script>

<script>
    // ── DataTable Init ──
    // Custom dom: places each component into named divs we control for layout
    var table = $('#vusers-table').DataTable({
        scrollX: true,
        scrollY: '60vh',
        scrollCollapse: true,
        responsive: false,
        lengthMenu: [[25, 50, 100, -1], [25, 50, 100, "All"]],
        pageLength: 100,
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
            {
                extend: 'excel',
                text: '<i class="bi bi-file-earmark-spreadsheet me-1"></i> Excel',
                className: 'dt-button'
            },
            {
                extend: 'print',
                text: '<i class="bi bi-printer me-1"></i> Print',
                className: 'dt-button'
            }
        ]
    });
</script>

<script src="<?= base_url('assets/js/user-admin-actions.js') ?>"></script>
<script>
    UserAdminActions.init('<?= csrf_token() ?>', '<?= csrf_hash() ?>', '<?= site_url('payments/csrf-token') ?>');
    document.addEventListener('DOMContentLoaded', function () {
        const tableEl = document.querySelector('table');

        let csrfName = '<?= csrf_token() ?>';
        let csrfHash = '<?= csrf_hash() ?>';

        let pendingEmailBtn = null;

        // ── Email + WhatsApp intercept ──
        if (tableEl) {
            tableEl.addEventListener('click', function (e) {
                const emailBtn = e.target.closest('button[data-email]');
                if (emailBtn) {
                    e.preventDefault();
                    document.getElementById('ecm-name').textContent  = emailBtn.getAttribute('data-name');
                    document.getElementById('ecm-email').textContent = emailBtn.getAttribute('data-email');
                    pendingEmailBtn = emailBtn;
                    new bootstrap.Modal(document.getElementById('emailConfirmModal')).show();
                }

                const waBtn = e.target.closest('a.wa-btn');
                if (waBtn) {
                    e.preventDefault();
                    document.getElementById('wacm-name').textContent   = waBtn.dataset.waName;
                    document.getElementById('wacm-number').textContent = waBtn.dataset.waNumber;
                    document.getElementById('wacm-link').href          = waBtn.href;
                    new bootstrap.Modal(document.getElementById('waConfirmModal')).show();
                }
            });
        }

        // ── Email Confirm ──
        document.getElementById('ecm-confirm').addEventListener('click', function () {
            if (!pendingEmailBtn) return;
            bootstrap.Modal.getInstance(document.getElementById('emailConfirmModal')).hide();

            const emailBtn      = pendingEmailBtn;
            pendingEmailBtn     = null;
            const name          = emailBtn.getAttribute('data-name');
            const email         = emailBtn.getAttribute('data-email');
            const formActionUrl = emailBtn.closest('form').action;
            const originalIcon  = emailBtn.innerHTML;

            emailBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
            emailBtn.disabled  = true;

            UserAdminActions.post(formActionUrl, { name, email })
            .then(data => {
                if (data.csrf) csrfHash = data.csrf;
                if (data.status === 'success') {
                    ppToast('success', 'Email Sent', data.message);
                } else {
                    ppToast('error', 'Failed', data.message);
                }
            })
            .catch(() => ppToast('error', 'Error', 'A critical error occurred while trying to send the email.'))
            .finally(() => {
                emailBtn.innerHTML = originalIcon;
                emailBtn.disabled  = false;
            });
        });

        // ── Tooltips ──
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        let csrfName = '<?= csrf_token() ?>';
        let csrfHash = '<?= csrf_hash() ?>';

        const creditNoteModal = document.getElementById('creditNoteModal');
        const creditNoteForm  = document.getElementById('creditNoteForm');
        const btnGenerate     = document.getElementById('btnGenerateCN');

        if (creditNoteModal) {
            // ── Populate on show ──
            creditNoteModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;

                document.getElementById('cnUserId').value        = button.getAttribute('data-uid');
                document.getElementById('cnRefCode').value       = button.getAttribute('data-ref');
                document.getElementById('cnRefCodeDisplay').value= button.getAttribute('data-ref');
                document.getElementById('cnDesc').value          = button.getAttribute('data-desc');
                document.getElementById('cnEmail').value         = button.getAttribute('data-eml');

                creditNoteForm.classList.remove('was-validated');

                const today = new Date();
                const todayStr = `${today.getFullYear()}-${String(today.getMonth()+1).padStart(2,'0')}-${String(today.getDate()).padStart(2,'0')}`;
                document.getElementById('cnExpiry').setAttribute('min', todayStr);
                document.getElementById('cnExpiry').value = '';

                const userType = (button.getAttribute('data-type') || '').toLowerCase();
                if (userType === 'broker') {
                    document.getElementById('cnVal').value  = '8100.00';
                    document.getElementById('cnMinp').value = '8100.00';
                } else {
                    document.getElementById('cnVal').value  = button.getAttribute('data-val');
                    document.getElementById('cnMinp').value = button.getAttribute('data-minp');
                }

                const codeDisplay = document.getElementById('cnCodeDisplay');
                codeDisplay.value = "Fetching next code…";

                fetch('<?= base_url('coupons/get_last_code') ?>', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(r => r.json())
                    .then(data => {
                        let nextSequence = 1;
                        let currentYear  = '<?= date('Y') ?>';
                        if (data && data.last_code) {
                            let parts = data.last_code.split('-');
                            if (parts.length === 3) { nextSequence = parseInt(parts[2], 10) + 1; currentYear = parts[1]; }
                        }
                        codeDisplay.value = `DF-${currentYear}-${nextSequence.toString().padStart(4,'0')}`;

                        if (data && data.current_unit_price) {
                            let finalPrice = parseFloat(data.current_unit_price);
                            if (userType === 'broker') finalPrice = finalPrice * 0.10;
                            document.getElementById('cnVal').value  = finalPrice.toFixed(2);
                            document.getElementById('cnMinp').value = finalPrice.toFixed(2);
                        }
                    })
                    .catch(() => { codeDisplay.value = `DF-<?= date('Y') ?>-XXXX`; });
            });

            // ── Generate on click ──
            btnGenerate.addEventListener('click', function (e) {
                e.preventDefault();
                if (!creditNoteForm.reportValidity()) {
                    creditNoteForm.classList.add('was-validated');
                    return;
                }

                const originalText = this.innerHTML;
                this.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Generating…';
                this.disabled  = true;

                let payload = {
                    uid:      document.getElementById('cnUserId').value,
                    ref_code: document.getElementById('cnRefCode').value,
                    email:    document.getElementById('cnEmail').value,
                    desc:     document.getElementById('cnDesc').value,
                    type:     document.getElementById('cnType').value,
                    val:      document.getElementById('cnVal').value,
                    minp:     document.getElementById('cnMinp').value,
                    usage:    document.getElementById('cnUsage').value,
                    expiry:   document.getElementById('cnExpiry').value,
                    is_active:document.getElementById('cnIsActive').value
                };
                csrfHash = UserAdminActions.hash;
                payload[csrfName] = csrfHash;

                fetch('<?= base_url('coupons/generate') ?>', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrfHash },
                    body: JSON.stringify(payload)
                })
                .then(r => r.json())
                .then(data => {
                    if (data.csrf) csrfHash = data.csrf;
                    UserAdminActions.sync(data);
                    if (data.status === 'success') {
                        bootstrap.Modal.getInstance(creditNoteModal).hide();
                        ppToast('success', 'Credit Note Generated', data.message);

                        const uid = document.getElementById('cnUserId').value;
                        document.querySelectorAll(`button[data-uid="${uid}"]`).forEach(btn => {
                            const span = btn.closest('span[data-bs-toggle="tooltip"]');
                            if (span) {
                                const newBtn = document.createElement('span');
                                newBtn.setAttribute('data-bs-toggle','tooltip');
                                newBtn.setAttribute('data-bs-placement','top');
                                newBtn.setAttribute('title','A credit note is already active for this user');
                                newBtn.innerHTML = '<button type="button" class="pp-btn-action cn" disabled><i class="bi bi-ticket-perforated-fill"></i></button>';
                                span.replaceWith(newBtn);
                                new bootstrap.Tooltip(newBtn);
                            }
                        });

                        document.querySelectorAll('#vusers-table tbody tr').forEach(row => {
                            const cnBtn = row.querySelector(`button[data-uid="${uid}"]`);
                            if (cnBtn) {
                                const badge = row.querySelector('td .pp-cn-badge');
                                if (badge) {
                                    badge.className = 'pp-cn-badge active';
                                    badge.innerHTML = '<i class="bi bi-check-circle-fill"></i> Active CN';
                                }
                            }
                        });
                    } else {
                        ppToast('error', 'Generation Failed', data.message);
                    }
                })
                .catch(() => ppToast('error', 'Server Error', 'Failed to communicate with the server.'))
                .finally(() => { this.innerHTML = originalText; this.disabled = false; });
            // ── Send Reminder Email ──
            $(document).on('click', '.pp-btn-action.email', function(e) {
                e.preventDefault();
                const btn = $(this);
                const name = btn.data('name');
                const email = btn.data('email');
                if (!email) {
                    ppToast('error', 'Error', 'No email address provided for this user.');
                    return;
                }
                const origHtml = btn.html();
                btn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>').prop('disabled', true);

                $.ajax({
                    url: "<?= base_url('users/sendfpreminder') ?>",
                    type: "POST",
                    data: {
                        name: name,
                        email: email,
                        "<?= csrf_token() ?>": csrfHash
                    },
                    dataType: "json",
                    success: function(response) {
                        if (response.csrf) csrfHash = response.csrf;
                        if (response.status === 'success') {
                            ppToast('success', 'Reminder Email Sent', response.message);
                        } else {
                            ppToast('error', 'Failed to Send', response.message || 'Could not send reminder email.');
                        }
                    },
                    error: function() {
                        ppToast('error', 'Server Error', 'Failed to communicate with server.');
                    },
                    complete: function() {
                        btn.html(origHtml).prop('disabled', false);
                    }
                });
            });
        }
    });
</script>

<!-- Toast Container -->
<div id="ppToastWrap" style="position:fixed;top:20px;right:20px;z-index:9999;display:flex;flex-direction:column;gap:10px;pointer-events:none;"></div>
<script>
    function ppToast(type, title, message, duration) {
        duration = duration || 4500;
        const icons = { success:'bi-check-circle-fill', error:'bi-x-circle-fill', info:'bi-info-circle-fill' };
        const wrap = document.getElementById('ppToastWrap');
        const t = document.createElement('div');
        t.className = 'pp-toast pp-' + type;
        t.innerHTML = `
            <i class="bi ${icons[type]||icons.info} pp-toast-icon"></i>
            <div class="pp-toast-body">
                <div class="pp-toast-title">${title}</div>
                <div class="pp-toast-msg">${message}</div>
            </div>
            <button class="pp-toast-close" onclick="this.closest('.pp-toast').remove()">&#x2715;</button>`;
        wrap.appendChild(t);
        setTimeout(() => {
            t.style.animation = 'ppFadeOut .3s ease forwards';
            setTimeout(() => t.remove(), 300);
        }, duration);
    }
</script>

</body>
</html>
