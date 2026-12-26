<?php
// Which list this is. Set by UserController::vlist() from ?type=; the same
// page serves all three, and the DataTable posts $listType back with every
// request so the server filters accordingly.
$listType  = $listType ?? '';
$listTitle = ['investor' => 'Verified Investors', 'broker' => 'Verified Brokers', 'subbroker' => 'Verified Sub-Brokers'][$listType] ?? 'All Verified Users';
$listIcon  = ['investor' => 'bi-graph-up-arrow', 'broker' => 'bi-briefcase-fill', 'subbroker' => 'bi-person-badge-fill'][$listType] ?? 'bi-patch-check-fill';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title><?= esc($listTitle) ?> | Nivara Grand</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured System To Generate Earnings" name="description" />
    <meta content="iMolecule" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <?= view('layouts/_favicon') ?>

    <link href="<?= base_url('assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/datatables.net-select-bs4/css/select.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/icons.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/app.min.css') ?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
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
        .pp-card-title .pp-card-title-icon { width: 34px; height: 34px; border-radius: var(--pp-radius-sm); background: var(--pp-success-bg); color: var(--pp-success); display: flex; align-items: center; justify-content: center; font-size: 1rem; }
        .pp-card-body { padding: 0; }

        /* ── Table Styling ── */
        #vusers-table { width: 100% !important; border-collapse: separate !important; border-spacing: 0 !important; font-size: .875rem; }
        #vusers-table thead tr th { background: #f7f8fc !important; color: var(--pp-text-secondary) !important; font-size: .7rem !important; font-weight: 600 !important; text-transform: uppercase !important; letter-spacing: .07em !important; padding: 13px 16px !important; border: none !important; border-bottom: 2px solid var(--pp-border) !important; white-space: nowrap; }
        #vusers-table tbody tr { transition: background .15s; }
        #vusers-table tbody tr:hover td { background: #f7f9ff !important; }
        #vusers-table tbody tr td { padding: 13px 16px !important; border: none !important; border-bottom: 1px solid var(--pp-border) !important; color: var(--pp-text-primary); vertical-align: middle; }
        #vusers-table tbody tr:last-child td { border-bottom: none !important; }

        /* Cell styles */
        .pp-user-name { font-weight: 600; color: var(--pp-text-primary); line-height: 1.2; font-size: .875rem; }

        /* Stat cards that are links keep the card look; the one for the list
           being viewed gets a ring so the page says where you are. */
        a.pp-stat-link { color: inherit; text-decoration: none; cursor: pointer; }
        a.pp-stat-link:hover { transform: translateY(-2px); box-shadow: var(--pp-shadow); }
        a.pp-stat-link.is-active { border-color: var(--pp-accent); box-shadow: 0 0 0 3px rgba(244,93,61,.12); }
        /* One card on the investor / broker pages: sized like a card, not
           stretched across the whole strip. */
        .pp-stats-row--single { grid-template-columns: minmax(200px, 320px); }

        /* A row opens the member's profile — the same page the removed
           first action button went to. Buttons inside the row still do their
           own thing; the row handler ignores clicks that land on them. */
        #vusers-table tbody tr { cursor: pointer; }
        .pp-email-cell { font-size: .8rem; color: var(--pp-text-secondary); }
        .pp-mobile-mono { font-size: .78rem; color: var(--pp-text-secondary); font-family: 'DM Mono', monospace; }
        .pp-doc-mono { font-size: .78rem; color: var(--pp-text-muted); font-family: 'DM Mono', monospace; letter-spacing: .03em; }
        .pp-rank-badge { display: inline-flex; align-items: center; background: var(--pp-accent-light); color: var(--pp-accent); font-size: .7rem; font-weight: 600; padding: 3px 9px; border-radius: 20px; letter-spacing: .02em; }

        /* Verified type badge */
        .pp-verified-badge { display: inline-flex; align-items: center; gap: 5px; font-size: .72rem; font-weight: 600; padding: 4px 10px; border-radius: 20px; white-space: nowrap; }
        .pp-verified-badge.broker   { background: #fbf3dd; color: #8a6414; }
        .pp-verified-badge.investor { background: var(--pp-info-bg); color: var(--pp-info); }
        .pp-verified-badge.subbroker { background: #e6f4ef; color: #2f8a72; }
        .pp-verified-badge.other    { background: var(--pp-success-bg); color: var(--pp-success); }

        /* CN Status badges */
        .pp-cn-badge { display: inline-flex; align-items: center; gap: 5px; font-size: .72rem; font-weight: 600; padding: 4px 10px; border-radius: 20px; white-space: nowrap; }
        .pp-cn-badge.active  { background: var(--pp-success-bg); color: var(--pp-success); }
        .pp-cn-badge.used    { background: var(--pp-danger-bg); color: var(--pp-danger); }
        .pp-cn-badge.none    { background: #f0f0f7; color: var(--pp-text-secondary); }
        .pp-cn-badge.reissue { background: var(--pp-accent-light); color: var(--pp-accent); }

        /* Action buttons */
        .pp-actions { display: flex; align-items: center; gap: 6px; }
        .pp-btn-action { width: 34px; height: 34px; border-radius: var(--pp-radius-xs); border: 1px solid transparent; display: inline-flex; align-items: center; justify-content: center; font-size: .9rem; cursor: pointer; transition: all .15s; text-decoration: none; }
        .pp-btn-action:not(:disabled):hover { transform: translateY(-1px); box-shadow: 0 4px 10px rgba(0,0,0,.12); }
        .pp-btn-action.view     { background: var(--pp-warning-bg); color: var(--pp-warning); border-color: #f0dba3; }
        .pp-btn-action.view:hover { background: #e2b84d; color: #fff; }
        .pp-btn-action.tree     { background: #f3e8ff; color: #333333; border-color: #ddd6fe; }
        .pp-btn-action.tree:hover { background: #333333; color: #fff; }
        .pp-btn-action.whatsapp { background: var(--pp-success-bg); color: var(--pp-success); border-color: #b7f0d8; }
        .pp-btn-action.whatsapp:hover { background: #25d366; color: #fff; }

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
        #vusers-table_wrapper { border-radius: 0 0 var(--pp-radius) var(--pp-radius); }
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

        /* ── Modal ── */
        .pp-modal .modal-content { border: none !important; border-radius: 16px !important; overflow: hidden !important; box-shadow: var(--pp-shadow-lg) !important; font-family: 'DM Sans', sans-serif !important; }
        .pp-modal-icon-circle { width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin: 0 auto 16px; }
        .pp-modal-icon-circle.green { background: var(--pp-success-bg); color: var(--pp-success); }
        .pp-modal-confirm-title { font-size: 1.05rem; font-weight: 700; color: var(--pp-text-primary); margin-bottom: 6px; }
        .pp-modal-confirm-sub   { font-size: .83rem; color: var(--pp-text-secondary); margin-bottom: 4px; }
        .pp-modal-confirm-name  { font-size: .95rem; font-weight: 700; color: var(--pp-text-primary); margin-bottom: 2px; }
        .pp-modal-confirm-email { font-size: .78rem; color: var(--pp-text-muted); margin-bottom: 18px; }
        .pp-btn { border-radius: var(--pp-radius-xs) !important; font-family: 'DM Sans', sans-serif !important; font-weight: 600 !important; font-size: .85rem !important; padding: 9px 18px !important; transition: all .15s !important; }
        .pp-btn-ghost   { background: #f0f2f7 !important; border-color: transparent !important; color: var(--pp-text-secondary) !important; }
        .pp-btn-ghost:hover { background: var(--pp-border) !important; }
        .pp-btn-success { background: var(--pp-success) !important; border-color: var(--pp-success) !important; color: #fff !important; }
        .pp-btn-success:hover { background: #07815a !important; }

        /* ── Toast ── */
        .pp-toast { display:flex; align-items:flex-start; gap:12px; background:#fff; border-radius:12px; padding:14px 16px; box-shadow: 0 8px 30px rgba(0,0,0,.12); pointer-events:all; animation:ppSlideIn .25s cubic-bezier(.21,1.02,.73,1) forwards; border-left:4px solid #ccc; min-width:300px; }
        .pp-toast.pp-success { border-color: var(--pp-success); }
        .pp-toast.pp-error   { border-color: var(--pp-danger); }
        .pp-toast-icon { font-size:1.2rem; margin-top:2px; flex-shrink:0; }
        .pp-toast.pp-success .pp-toast-icon { color: var(--pp-success); }
        .pp-toast.pp-error   .pp-toast-icon { color: var(--pp-danger); }
        .pp-toast-body { flex:1; min-width:0; }
        .pp-toast-title { font-weight:700; font-size:.83rem; color: var(--pp-text-primary); margin-bottom:2px; }
        .pp-toast-msg   { font-size:.8rem; color: var(--pp-text-secondary); line-height:1.4; }
        .pp-toast-close { background:none; border:none; cursor:pointer; color: var(--pp-text-muted); font-size:.95rem; padding:0; flex-shrink:0; }
        .pp-toast-close:hover { color: var(--pp-text-primary); }
        @keyframes ppSlideIn { from { opacity:0; transform:translateX(30px) scale(.97); } to { opacity:1; transform:translateX(0) scale(1); } }
        @keyframes ppFadeOut { to { opacity:0; transform:translateX(20px) scale(.95); } }
        /* ── Partial Payment ── */
        .pp-btn-action.partial-pay-on  { background: #e8faf4; color: #43a88f; border-color: #b7f0d8; }
        .pp-btn-action.partial-pay-on:hover  { background: #43a88f; color: #fff; }
        .pp-btn-action.partial-pay-off { background: #fdf0f0; color: #dd5c7a; border-color: #f6c3cf; }
        .pp-btn-action.partial-pay-off:hover { background: #dd5c7a; color: #fff; }
        .pp-pp-badge { display:inline-flex; align-items:center; gap:5px; font-size:.72rem; font-weight:600; padding:4px 10px; border-radius:20px; white-space:nowrap; }
        .pp-pp-badge.allowed  { background:#e8faf4; color:#43a88f; }
        .pp-pp-badge.blocked  { background:#fdf0f0; color:#dd5c7a; }
        .pp-pp-badge.none     { background:#f0f0f7; color:#8fa0b8; }

        /* ── Partial Pay Modal extras ── */
        .pp-modal-icon-circle.blue  { background: var(--pp-accent-light); color: var(--pp-accent); }
        .pp-btn-danger { background: var(--pp-danger) !important; border-color: var(--pp-danger) !important; color: #fff !important; }
        .pp-btn-danger:hover { background: #b02020 !important; }
        .pp-toggle-row { display:flex; align-items:center; justify-content:space-between; background:#f7f8fc; border-radius:10px; padding:12px 16px; margin-bottom:10px; }
        .pp-toggle-label { font-size:.85rem; font-weight:600; color: var(--pp-text-primary); }
        .pp-toggle-sub   { font-size:.75rem; color: var(--pp-text-muted); margin-top:2px; }
        .form-check-input:checked { background-color: var(--pp-accent) !important; border-color: var(--pp-accent) !important; }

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
                        <h1><?= esc($listType === '' ? 'Verified Users' : $listTitle) ?></h1>
                        <div class="pp-breadcrumb">
                            <a href="javascript:void(0);">ANGC Infra</a>
                            <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                            <a href="javascript:void(0);">Users</a>
                            <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                            <?php if ($listType === ''): ?>
                                <span>Verified Users</span>
                            <?php else: ?>
                                <a href="<?= site_url('users/vlist') ?>">Verified Users</a>
                                <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                                <span><?= esc(['investor' => 'Investors', 'broker' => 'Brokers', 'subbroker' => 'Sub-Brokers'][$listType]) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Stats Strip (populated by JS after table load) -->
                <!-- The member-type cards are links: the number IS the way into
                     that list. The all-users page carries the full strip; the
                     investor and broker pages carry only their own count —
                     "Total Verified", "Active Credit Notes" and "Partial Pay
                     Enabled" describe the whole membership, and belong there. -->
                <div class="pp-stats-row">
                    <?php if ($listType === ''): ?>
                    <a href="<?= site_url('users/vlist') ?>" class="pp-stat-card pp-stat-link is-active" title="All verified members">
                        <div class="pp-stat-icon green"><i class="bi bi-patch-check-fill"></i></div>
                        <div>
                            <div class="pp-stat-value" id="stat-total">—</div>
                            <div class="pp-stat-label">Total Verified</div>
                        </div>
                    </a>
                    <?php endif; ?>

                    <?php if ($listType === '' || $listType === 'investor'): ?>
                    <a href="<?= site_url('users/vlist/investor') ?>" class="pp-stat-card pp-stat-link <?= $listType === 'investor' ? 'is-active' : '' ?>" title="Show verified investors only">
                        <div class="pp-stat-icon info"><i class="bi bi-graph-up-arrow"></i></div>
                        <div>
                            <div class="pp-stat-value" id="stat-investors">—</div>
                            <div class="pp-stat-label">Investors</div>
                        </div>
                    </a>
                    <?php endif; ?>

                    <?php if ($listType === '' || $listType === 'subbroker'): ?>
                    <a href="<?= site_url('users/vlist/subbroker') ?>" class="pp-stat-card pp-stat-link <?= $listType === 'subbroker' ? 'is-active' : '' ?>" title="Show verified sub-brokers only">
                        <div class="pp-stat-icon info"><i class="bi bi-person-badge-fill"></i></div>
                        <div>
                            <div class="pp-stat-value" id="stat-sub-brokers">—</div>
                            <div class="pp-stat-label">Sub-Brokers</div>
                        </div>
                    </a>
                    <?php endif; ?>

                    <?php if ($listType === '' || $listType === 'broker'): ?>
                    <a href="<?= site_url('users/vlist/broker') ?>" class="pp-stat-card pp-stat-link <?= $listType === 'broker' ? 'is-active' : '' ?>" title="Show verified brokers only">
                        <div class="pp-stat-icon amber"><i class="bi bi-briefcase-fill"></i></div>
                        <div>
                            <div class="pp-stat-value" id="stat-brokers">—</div>
                            <div class="pp-stat-label">Brokers</div>
                        </div>
                    </a>
                    <?php endif; ?>

                    <!-- On the investor / broker pages these two count only
                         that type (the server scopes them to the posted type). -->
                    <div class="pp-stat-card">
                        <div class="pp-stat-icon blue"><i class="bi bi-ticket-perforated-fill"></i></div>
                        <div>
                            <div class="pp-stat-value" id="stat-active-cn">—</div>
                            <div class="pp-stat-label">Active Credit Notes</div>
                        </div>
                    </div>
                    <div class="pp-stat-card">
                        <div class="pp-stat-icon green"><i class="bi bi-credit-card-2-front-fill"></i></div>
                        <div>
                            <div class="pp-stat-value" id="stat-partial-pay">—</div>
                            <div class="pp-stat-label">Partial Pay Enabled</div>
                        </div>
                    </div>
                </div>

                <!-- Main Table Card -->
                <div class="pp-card">
                    <div class="pp-card-header">
                        <div class="pp-card-title">
                            <div class="pp-card-title-icon"><i class="bi <?= $listIcon ?>"></i></div>
                            <?= esc($listTitle) ?>
                        </div>
                    </div>
                    <div class="pp-card-body">
                        <?= csrf_field() ?>
                        <table id="vusers-table" class="table dt-responsive nowrap w-100" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Actions</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Rank</th>
                                    <th>Mobile</th>
                                    <th>Aadhar</th>
                                    <th>PAN Card</th>
                                    <th>Type</th>
                                    <th>CN Status</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>

            </div><!-- /container-fluid -->
        </div><!-- /content -->
        <?= view('layouts/adminfooter.php') ?>
    </div><!-- /content-page -->
</div><!-- /wrapper -->

<?= view('layouts/offcanvas.php') ?>

<!-- Vendor JS -->
<script src="<?= base_url('assets/js/vendor.min.js')?>"></script>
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
<script src="<?= base_url('assets/js/pages/datatables.init.js')?>"></script>
<script src="<?= base_url('assets/js/app.js?v=20261026')?>"></script>

<script>
    $(document).ready(function () {
        const csrfName = $('input[type="hidden"]').attr('name');
        const csrfHash = $('input[type="hidden"]').val();
        let csrfData   = {};
        if (csrfName && csrfHash) csrfData[csrfName] = csrfHash;

        // '' (everyone) | 'investor' | 'broker' — from ?type= via the controller.
        const LIST_TYPE   = <?= json_encode($listType) ?>;
        const PROFILE_URL = "<?= site_url('profile/viewuser/') ?>";

        // CN badge helper
        function cnBadge(cnStatus) {
            const map = {
                0: { cls: 'active',  icon: 'bi-check-circle-fill',      label: 'Active CN'        },
                1: { cls: 'used',    icon: 'bi-exclamation-circle-fill', label: 'CN Used – Unpaid' },
                2: { cls: 'none',    icon: 'bi-dash-circle',             label: 'Not Issued'       },
                3: { cls: 'reissue', icon: 'bi-arrow-repeat',            label: 'Paid – Reissue'   }
            };
            const cn = map[cnStatus] || map[2];
            return `<span class="pp-cn-badge ${cn.cls}"><i class="bi ${cn.icon}"></i>${cn.label}</span>`;
        }

        var table = $('#vusers-table').DataTable({
            scrollX: true,
            scrollY: '60vh',
            scrollCollapse: true,
            responsive: false,
            lengthMenu: [[25, 50, 100, -1], [25, 50, 100, "All"]],
            pageLength: 100,
            processing: true,
            serverSide: true,
            order: [], // let the server's own default (newest first) stand
            ajax: {
                url:  "<?= site_url('users/vrecords') ?>",
                type: "POST",
                // The type travels with every request the table makes, so
                // search, paging and sorting all stay inside the chosen list.
                data: function(d) { Object.assign(d, csrfData); d.type = LIST_TYPE; },
                dataSrc: function(json) {

                    // ---> FIX: Update CSRF token on every DataTables AJAX load <---
                    if (json.newCsrfHash) {
                        const tokenName = json.csrfTokenName || csrfName;
                        csrfData[tokenName] = json.newCsrfHash;
                        $('input[name="' + tokenName + '"]').val(json.newCsrfHash);
                    }

                    // Stat cards from the server's headline counts — over ALL
                    // verified members, not the rows on this page. Counting the
                    // page used to make "Investors: 4" read "1" after a search.
                    const rows = json.data || [];
                    const s    = json.stats || {};
                    const put  = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = (v ?? '—'); };
                    put('stat-total',       s.total);
                    put('stat-investors',   s.investors);
                    put('stat-brokers',     s.brokers);
                    put('stat-sub-brokers', s.sub_brokers);
                    put('stat-active-cn',   s.active_cn);
                    put('stat-partial-pay', s.partial_pay);
                    return rows;
                }
            },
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
            columns: [
                {
                    // Actions — first column, includes Partial Payment button
                    data: null, orderable: false,
                    render: function(data, type, row) {
                        const userId   = row[0];
                        const verified = row[9];
                        const mobile   = row[3];
                        const name     = row[1];
                        if (verified != "3") return '';

                        const treeUrl = "<?= site_url('/team/usertreview/') ?>" + userId;

                        let waNum = mobile.replace(/[^0-9]/g, '');
                        if (waNum.length === 10) waNum = '91' + waNum;
                        const waMsg = encodeURIComponent('Hello, your ANGC Infra account has been verified. Welcome to the team!');
                        const waUrl = 'https://wa.me/' + waNum + '?text=' + waMsg;

                        const ppVal = parseInt(row[13] ?? 0);
                        const ppBtn = ppVal === 1
                            ? `<button class="pp-btn-action partial-pay-on pp-partial-pay-btn"
                                   data-uid="${userId}" data-name="${name}" data-current="1"
                                   title="Partial Payment: Enabled — click to change">
                                   <i class="bi bi-wallet2"></i>
                               </button>`
                            : `<button class="pp-btn-action partial-pay-off pp-partial-pay-btn"
                                   data-uid="${userId}" data-name="${name}" data-current="0"
                                   title="Partial Payment: Disabled — click to change">
                                   <i class="bi bi-wallet2"></i>
                               </button>`;

                        // No separate "view profile" button: the whole row is
                        // the link to the profile (see the row click handler
                        // below), so that button only duplicated a click that
                        // is now available everywhere on the row.
                        return `<div class="pp-actions">
                            <a href="${treeUrl}" class="pp-btn-action tree" title="View Team Tree">
                                <i class="bi bi-diagram-3-fill"></i>
                            </a>
                            <a href="${waUrl}" target="_blank" class="pp-btn-action whatsapp wa-confirm-btn"
                               data-wa-url="${waUrl}" data-wa-name="${name}" data-wa-number="+${waNum}"
                               title="WhatsApp">
                                <i class="bi bi-whatsapp"></i>
                            </a>
                            ${ppBtn}
                        </div>`;
                    }
                },
                {
                    // Name with avatar
                    data: 1,
                    render: function(data) {
                        const parts    = (data || '').trim().split(' ');
                        const initials = parts.map(p => p[0] || '').join('').toUpperCase().slice(0, 2);
                        const palette  = ['#f45d3d','#333333','#555555','#43a88f','#e2b84d'];
                        const color    = palette[initials.charCodeAt(0) % palette.length];
                        return `<div style="display:flex;align-items:center;gap:10px;">
                                    <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,${color},${color}cc);color:#fff;font-size:.72rem;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;">${initials}</div>
                                    <span class="pp-user-name">${data}</span>
                                </div>`;
                    }
                },
                { data: 2,  render: d => `<span class="pp-email-cell">${d}</span>` },
                { data: 11, render: d => `<span class="pp-rank-badge">${d || '—'}</span>` },
                { data: 3,  render: d => `<span class="pp-mobile-mono">${d}</span>` },
                { data: 4,  render: d => `<span class="pp-doc-mono">${d || '—'}</span>` },
                { data: 5,  render: d => `<span class="pp-doc-mono">${d || '—'}</span>` },
                {
                    // Type — Verified Broker / Investor
                    data: null, orderable: false,
                    render: function(data, type, row) {
                        const verified = row[9];
                        const bi       = row[10];
                        if (verified != "3") return '';
                        if (bi === 'Broker')   return `<span class="pp-verified-badge broker"><i class="bi bi-briefcase-fill"></i> Broker</span>`;
                        if (bi === 'Investor') return `<span class="pp-verified-badge investor"><i class="bi bi-graph-up-arrow"></i> Investor</span>`;
                        if (bi === 'Sub-Broker') return `<span class="pp-verified-badge subbroker"><i class="bi bi-person-badge-fill"></i> Sub-Broker</span>`;
                        return `<span class="pp-verified-badge other"><i class="bi bi-patch-check-fill"></i> Verified</span>`;
                    }
                },
                {
                    // CN Status
                    data: null, orderable: false,
                    render: function(data, type, row) { return cnBadge(parseInt(row[12] ?? 2)); }
                }
            ]
        });

        // ── Row click → member profile ──────────────────────────────────
        // Replaces the first action button, which only did this. Anything
        // interactive inside the row (tree, WhatsApp, partial-pay toggle, the
        // confirm modals they open) keeps its own click — the row handler
        // steps aside for those. Ctrl/Cmd/middle-click opens a new tab, as a
        // real link would, so the list is not lost while checking a profile.
        $('#vusers-table tbody').on('click', 'tr', function (e) {
            if ($(e.target).closest('a, button, input, label, .pp-actions, td.dtr-control').length) return;

            const row = table.row(this).data();
            if (!row || !row[0]) return;

            const url = PROFILE_URL + row[0];
            if (e.ctrlKey || e.metaKey || e.which === 2) { window.open(url, '_blank'); return; }
            window.location.href = url;
        });
        $('#vusers-table tbody').on('auxclick', 'tr', function (e) {
            if (e.which !== 2) return;
            if ($(e.target).closest('a, button, input, label, .pp-actions, td.dtr-control').length) return;
            const row = table.row(this).data();
            if (row && row[0]) window.open(PROFILE_URL + row[0], '_blank');
        });

        // Partial Payment button click
        $('#vusers-table').on('click', '.pp-partial-pay-btn', function(e) {
            e.preventDefault();
            const btn = $(this);
            $('#ppm-name').text(btn.data('name'));
            $('#ppm-uid').val(btn.data('uid'));
            const current = parseInt(btn.data('current'));
            // Show current DB state as static info
            if (current === 1) {
                $('#ppm-current-status').html('<i class="bi bi-check-circle-fill me-1"></i> Currently: <strong>Enabled</strong>')
                    .removeClass('text-danger').addClass('text-success');
            } else {
                $('#ppm-current-status').html('<i class="bi bi-x-circle-fill me-1"></i> Currently: <strong>Disabled</strong>')
                    .removeClass('text-success').addClass('text-danger');
            }
            // Set toggle to current state, then drive button from toggle
            $('#ppm-toggle').prop('checked', current === 1);
            updatePartialPayModalState(current === 1);
            new bootstrap.Modal(document.getElementById('partialPayModal')).show();
        });

        function updatePartialPayModalState(toggleOn) {
            // toggleOn = what the toggle is set to = what will be saved
            if (toggleOn) {
                $('#ppm-save-btn')
                    .html('<i class="bi bi-check-circle-fill me-1"></i> Enable Partial Payment')
                    .removeClass('pp-btn-danger').addClass('pp-btn-success');
            } else {
                $('#ppm-save-btn')
                    .html('<i class="bi bi-x-circle-fill me-1"></i> Disable Partial Payment')
                    .removeClass('pp-btn-success').addClass('pp-btn-danger');
            }
        }

        $('#ppm-toggle').on('change', function() {
            updatePartialPayModalState($(this).is(':checked'));
        });

        // Save partial payment setting
        $('#ppm-save-btn').on('click', function() {
            const userId = $('#ppm-uid').val();
            const value  = $('#ppm-toggle').is(':checked') ? 1 : 0;
            const btn    = $(this);
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Saving…');

            $.ajax({
                url:  "<?= site_url('users/setPartialPayment') ?>",
                type: 'POST',
                data: Object.assign({ user_id: userId, value: value }, csrfData),
                success: function(res) {
                    // ---> FIX: Update CSRF token from the save response <---
                    if (res.csrf) {
                        csrfData[csrfName] = res.csrf;
                        $('input[name="' + csrfName + '"]').val(res.csrf);
                    }

                    if (res.status === 'success') {
                        ppToast('success', 'Saved!', res.message);
                        bootstrap.Modal.getInstance(document.getElementById('partialPayModal')).hide();
                        table.ajax.reload(null, false); // This triggers DataTables to reload using the updated token
                    } else {
                        ppToast('error', 'Error', res.message || 'Something went wrong.');
                    }
                },
                error: function() { 
                    ppToast('error', 'Error', 'Request failed.'); 
                },
                complete: function() { btn.prop('disabled', false).text('Save Changes'); }
            });
        });

        // WhatsApp confirm intercept
        $('#vusers-table').on('click', '.wa-confirm-btn', function(e) {
            e.preventDefault();
            const btn = $(this);
            $('#wacm-name').text(btn.data('wa-name'));
            $('#wacm-number').text(btn.data('wa-number'));
            $('#wacm-link').attr('href', btn.data('wa-url'));
            new bootstrap.Modal(document.getElementById('waConfirmModal')).show();
        });
    });
</script>

<!-- Partial Payment Modal -->
<div class="modal fade pp-modal" id="partialPayModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content">
            <div class="modal-body pt-4 px-4 pb-2">
                <div class="pp-modal-icon-circle blue" style="margin-bottom:12px;"><i class="bi bi-credit-card-2-front-fill"></i></div>
                <div class="pp-modal-confirm-title text-center">Set Partial Payment</div>
                <p class="pp-modal-confirm-sub text-center">Manage partial payment access for:</p>
                <p id="ppm-name" class="pp-modal-confirm-name text-center"></p>
                <input type="hidden" id="ppm-uid" value="">

                <div class="text-center mb-3" id="ppm-current-status" style="font-size:.82rem;"></div>

                <div class="pp-toggle-row mt-2">
                    <div>
                        <div class="pp-toggle-label">Allow Partial Payment</div>
                        <div class="pp-toggle-sub">Toggle to enable or disable</div>
                    </div>
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" role="switch" id="ppm-toggle" style="width:2.5em;height:1.3em;cursor:pointer;">
                    </div>
                </div>

                <p class="text-muted" style="font-size:.75rem;padding:0 4px;">
                    <i class="bi bi-info-circle me-1"></i>
                    Enabling this will allow the user to make partial payments on their transactions.
                    Their team members are controlled by the <strong>Team Partial Pay</strong> column separately.
                </p>
            </div>
            <div class="modal-footer border-0 d-flex gap-2 px-4 pb-4 pt-0">
                <button type="button" class="btn pp-btn pp-btn-ghost flex-fill" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="ppm-save-btn" class="btn pp-btn pp-btn-success flex-fill">
                    Save Changes
                </button>
            </div>
        </div>
    </div>
</div>

<!-- WhatsApp Confirm Modal -->
<div class="modal fade pp-modal" id="waConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:400px;">
        <div class="modal-content">
            <div class="modal-body text-center pt-4 px-4 pb-2">
                <div class="pp-modal-icon-circle green"><i class="bi bi-whatsapp"></i></div>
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

<!-- Toast Container -->
<div id="ppToastWrap" style="position:fixed;top:20px;right:20px;z-index:9999;display:flex;flex-direction:column;gap:10px;pointer-events:none;"></div>
<script>
    function ppToast(type, title, message, duration) {
        duration = duration || 4500;
        const icons = { success:'bi-check-circle-fill', error:'bi-x-circle-fill', info:'bi-info-circle-fill' };
        const wrap = document.getElementById('ppToastWrap');
        const t = document.createElement('div');
        t.className = 'pp-toast pp-' + type;
        t.innerHTML = `<i class="bi ${icons[type]||icons.info} pp-toast-icon"></i><div class="pp-toast-body"><div class="pp-toast-title">${title}</div><div class="pp-toast-msg">${message}</div></div><button class="pp-toast-close" onclick="this.closest('.pp-toast').remove()">&#x2715;</button>`;
        wrap.appendChild(t);
        setTimeout(() => { t.style.animation = 'ppFadeOut .3s ease forwards'; setTimeout(() => t.remove(), 300); }, duration);
    }
</script>

</body>
</html>