<?php
/**
 * Shared <head> for the plot-inventory admin screens (list / form / bulk).
 * Same `--pp-*` design system as ranks/view.php, factored out so the three
 * screens cannot drift apart.
 *
 * @var string $title
 */
?>
<?= view('layouts/header'); ?>

    <link href="<?= base_url('assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />

    <link href="<?= base_url('assets/css/icons.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/app.min.css') ?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap-icons.min.css') ?>">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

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
            --pp-radius: 12px;
            --pp-radius-sm: 8px;
            --pp-radius-xs: 6px;
        }
        body, .content-page { font-family: 'DM Sans', sans-serif !important; background-color: var(--pp-bg) !important; }

        .pp-page-header { display: flex; align-items: flex-start; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-bottom: 24px; padding: 28px 0 0; }
        .pp-page-header .pp-title-group h1 { font-size: 1.55rem; font-weight: 700; color: var(--pp-text-primary); letter-spacing: -0.02em; margin: 0 0 4px; line-height: 1.2; }
        .pp-breadcrumb { display: flex; align-items: center; gap: 6px; font-size: .78rem; color: var(--pp-text-muted); }
        .pp-breadcrumb a { color: var(--pp-text-secondary); text-decoration: none; }
        .pp-breadcrumb a:hover { color: var(--pp-accent); }
        .pp-breadcrumb .pp-bc-sep { opacity: .5; }
        .pp-header-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }

        .pp-card { background: var(--pp-surface); border-radius: var(--pp-radius); border: 1px solid var(--pp-border); box-shadow: var(--pp-shadow); overflow: hidden; margin-bottom: 22px; }
        .pp-card-header { display: flex; align-items: center; justify-content: space-between; padding: 20px 24px 16px; border-bottom: 1px solid var(--pp-border); gap: 12px; flex-wrap: wrap; }
        .pp-card-title { font-size: 1rem; font-weight: 700; color: var(--pp-text-primary); display: flex; align-items: center; gap: 9px; letter-spacing: -.01em; }
        .pp-card-title .pp-card-title-icon { width: 34px; height: 34px; border-radius: var(--pp-radius-sm); background: var(--pp-accent-light); color: var(--pp-accent); display: flex; align-items: center; justify-content: center; font-size: 1rem; }
        .pp-card-body { padding: 22px 24px; }
        .pp-card-body.flush { padding: 0; }
        .pp-card-footer { display: flex; align-items: center; justify-content: flex-end; gap: 10px; padding: 16px 24px; border-top: 1px solid var(--pp-border); background: #fafbfd; }
        .pp-hint { font-size: .78rem; color: var(--pp-text-muted); margin-top: 5px; line-height: 1.5; }

        /* ── Inventory summary tiles ─────────────────────────────────────── */
        .pp-stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 14px; margin-bottom: 22px; }
        .pp-stat { background: var(--pp-surface); border: 1px solid var(--pp-border); border-radius: var(--pp-radius); padding: 16px 18px; box-shadow: var(--pp-shadow-sm); position: relative; overflow: hidden; }
        .pp-stat::before { content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 3px; background: var(--pp-text-muted); }
        .pp-stat.available::before { background: var(--pp-success); }
        .pp-stat.held::before      { background: var(--pp-warning); }
        .pp-stat.booked::before    { background: var(--pp-info); }
        .pp-stat.sold::before      { background: var(--pp-accent); }
        .pp-stat-label { font-size: .68rem; font-weight: 600; text-transform: uppercase; letter-spacing: .08em; color: var(--pp-text-muted); margin-bottom: 6px; }
        .pp-stat-value { font-size: 1.5rem; font-weight: 700; color: var(--pp-text-primary); font-family: 'DM Mono', monospace; line-height: 1.1; }
        .pp-stat-sub { font-size: .74rem; color: var(--pp-text-secondary); margin-top: 4px; font-family: 'DM Mono', monospace; }

        /* ── Filter bar ──────────────────────────────────────────────────── */
        .pp-filters { display: flex; align-items: flex-end; gap: 10px; flex-wrap: wrap; padding: 16px 20px; background: #fafbfd; border-bottom: 1px solid var(--pp-border); }
        .pp-filters .f { display: flex; flex-direction: column; gap: 4px; }
        .pp-filters label { font-size: .68rem; font-weight: 600; text-transform: uppercase; letter-spacing: .07em; color: var(--pp-text-muted); margin: 0; }
        .pp-filters select, .pp-filters input { border: 1.5px solid var(--pp-border); border-radius: var(--pp-radius-xs); padding: 7px 11px; font-size: .83rem; font-family: 'DM Sans', sans-serif; background: #fff; color: var(--pp-text-primary); outline: none; min-width: 130px; }
        .pp-filters select:focus, .pp-filters input:focus { border-color: var(--pp-accent); box-shadow: 0 0 0 3px rgba(244,93,61,.12); }

        /* ── Table ───────────────────────────────────────────────────────── */
        #plotTable { width: 100% !important; border-collapse: separate !important; border-spacing: 0 !important; font-size: .875rem; }
        #plotTable thead tr th { background: #f7f8fc !important; color: var(--pp-text-secondary) !important; font-size: .7rem !important; font-weight: 600 !important; text-transform: uppercase !important; letter-spacing: .07em !important; padding: 13px 16px !important; border: none !important; border-bottom: 2px solid var(--pp-border) !important; white-space: nowrap; }
        #plotTable tbody tr { transition: background .15s; }
        #plotTable tbody tr:hover td { background: #f7f9ff !important; }
        #plotTable tbody tr td { padding: 12px 16px !important; border: none !important; border-bottom: 1px solid var(--pp-border) !important; color: var(--pp-text-primary); vertical-align: middle; }
        #plotTable tbody tr:last-child td { border-bottom: none !important; }

        .pp-user-name { font-weight: 600; color: var(--pp-text-primary); font-size: .875rem; }
        .pp-mobile-mono { font-size: .82rem; color: var(--pp-text-primary); font-family: 'DM Mono', monospace; font-weight: 500; }
        .pp-sub { font-size: .72rem; color: var(--pp-text-muted); }

        .pp-status-badge { display: inline-flex; align-items: center; gap: 5px; font-size: .72rem; font-weight: 600; padding: 5px 12px; border-radius: 20px; white-space: nowrap; }
        .pp-status-badge.primary   { background: var(--pp-accent-light); color: var(--pp-accent); }
        .pp-status-badge.available { background: var(--pp-success-bg); color: var(--pp-success); }
        .pp-status-badge.held      { background: var(--pp-warning-bg); color: var(--pp-warning); }
        .pp-status-badge.booked    { background: var(--pp-info-bg); color: var(--pp-info); }
        .pp-status-badge.sold      { background: var(--pp-accent-light); color: var(--pp-accent); }
        .pp-status-badge.expired   { background: var(--pp-danger-bg); color: var(--pp-danger); }

        .pp-actions { display: flex; align-items: center; gap: 6px; }
        .pp-btn-action { width: 32px; height: 32px; border-radius: var(--pp-radius-xs); border: 1px solid transparent; display: inline-flex; align-items: center; justify-content: center; font-size: .85rem; cursor: pointer; transition: all .15s; text-decoration: none; background: none; }
        .pp-btn-action:hover { transform: translateY(-1px); box-shadow: 0 4px 10px rgba(0,0,0,.12); }
        .pp-btn-action.edit { background: var(--pp-accent-light); color: var(--pp-accent); border-color: #c8d5fb; }
        .pp-btn-action.edit:hover { background: var(--pp-accent); color: #fff; }
        .pp-btn-action.warn { background: var(--pp-warning-bg); color: var(--pp-warning); border-color: #f0dba3; }
        .pp-btn-action.warn:hover { background: var(--pp-warning); color: #fff; }
        .pp-btn-action.danger { background: var(--pp-danger-bg); color: var(--pp-danger); border-color: #f5c6c6; }
        .pp-btn-action.danger:hover { background: var(--pp-danger); color: #fff; }
        .pp-btn-action.disabled { background: #f2f4f8; color: #c2ccdb; border-color: #e6eaf1; pointer-events: none; }

        .pp-btn { border-radius: var(--pp-radius-xs) !important; font-family: 'DM Sans', sans-serif !important; font-weight: 600 !important; font-size: .85rem !important; padding: 9px 18px !important; transition: all .15s !important; display: inline-flex; align-items: center; gap: 6px; border: 1px solid transparent; text-decoration: none; cursor: pointer; }
        .pp-btn-primary { background: var(--pp-accent) !important; border-color: var(--pp-accent) !important; color: #fff !important; }
        .pp-btn-primary:hover { background: var(--pp-accent-hover) !important; border-color: var(--pp-accent-hover) !important; color: #fff !important; }
        .pp-btn-ghost { background: var(--pp-surface) !important; border-color: var(--pp-border) !important; color: var(--pp-text-secondary) !important; }
        .pp-btn-ghost:hover { background: var(--pp-accent-light) !important; border-color: var(--pp-accent) !important; color: var(--pp-accent) !important; }

        .form-label { font-size: .72rem !important; font-weight: 600 !important; text-transform: uppercase; letter-spacing: .06em; color: var(--pp-text-muted) !important; margin-bottom: 6px !important; }
        .form-control, .form-select { border: 1.5px solid var(--pp-border) !important; border-radius: var(--pp-radius-xs) !important; font-size: .9rem !important; font-family: 'DM Sans', sans-serif !important; padding: 9px 12px !important; }
        .form-control:focus, .form-select:focus { border-color: var(--pp-accent) !important; box-shadow: 0 0 0 3px rgba(244,93,61,.12) !important; }
        .form-control:disabled, .form-control[readonly] { background: #f2f4f8 !important; color: var(--pp-text-muted) !important; }

        .pp-locked-note { background: var(--pp-warning-bg); border: 1px solid #f0dba3; color: #6b4a0f; border-radius: var(--pp-radius-sm); padding: 12px 14px; font-size: .82rem; line-height: 1.55; }
        .pp-empty { padding: 48px 24px; text-align: center; color: var(--pp-text-muted); }
        .pp-empty i { font-size: 2.2rem; opacity: .35; display: block; margin-bottom: 10px; }

        /* DataTables overrides */
        .dataTables_wrapper .dataTables_filter input { border: 1.5px solid var(--pp-border) !important; border-radius: var(--pp-radius-xs) !important; padding: 6px 12px 6px 34px !important; font-size: .825rem !important; font-family: 'DM Sans', sans-serif !important; outline: none !important; background: #f7f8fc url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%238fa0b8' stroke-width='2.5'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cpath d='m21 21-4.35-4.35'/%3E%3C/svg%3E") no-repeat 10px center !important; }
        .dataTables_wrapper .dataTables_filter input:focus { border-color: var(--pp-accent) !important; box-shadow: 0 0 0 3px rgba(244,93,61,.12) !important; }
        .dataTables_wrapper .dataTables_length select { border: 1.5px solid var(--pp-border) !important; border-radius: var(--pp-radius-xs) !important; padding: 5px 28px 5px 10px !important; font-size: .825rem !important; font-family: 'DM Sans', sans-serif !important; }
        .dataTables_wrapper .dataTables_info { font-size: .8rem; color: var(--pp-text-muted); }
        .dataTables_wrapper .dataTables_paginate .paginate_button { border-radius: var(--pp-radius-xs) !important; font-size: .8rem !important; font-family: 'DM Sans', sans-serif !important; color: var(--pp-text-secondary) !important; padding: 4px 10px !important; }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover { background: var(--pp-accent) !important; border-color: var(--pp-accent) !important; color: #fff !important; }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover:not(.current) { background: var(--pp-accent-light) !important; border-color: transparent !important; color: var(--pp-accent) !important; }
        #plotTable_wrapper { border-radius: 0 0 var(--pp-radius) var(--pp-radius); }
        #pp-dt-toolbar { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; padding: 14px 20px; border-bottom: 1px solid var(--pp-border); background: #fafbfd; }
        #pp-dt-toolbar-left  { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        #pp-dt-toolbar-right { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
        #pp-dt-toolbar .dataTables_length, #pp-dt-toolbar .dataTables_filter { margin: 0; }
        #pp-dt-toolbar .dataTables_length label, #pp-dt-toolbar .dataTables_filter label { display: flex; align-items: center; gap: 6px; font-size: .8rem; color: var(--pp-text-secondary); margin: 0; white-space: nowrap; }
        #pp-dt-footer { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; padding: 12px 20px; border-top: 1px solid var(--pp-border); background: #fafbfd; border-radius: 0 0 var(--pp-radius) var(--pp-radius); }
        #pp-dt-footer .dataTables_info, #pp-dt-footer .dataTables_paginate { margin: 0; }
        .dataTables_wrapper > .row { display: none !important; }
        #pp-dt-toolbar, #pp-dt-footer { display: flex !important; }

        /* Phones: the note on its own line with both buttons under it; filters in two even columns */
        @media (max-width: 767.98px) {
            .pp-head-actions { width: 100%; flex-wrap: wrap; gap: 8px !important; }
            .pp-head-actions .pp-sub { flex: 0 0 100%; line-height: 1.45; }
            .pp-head-actions .pv-btn { flex: 1 1 0; min-width: 0; justify-content: center; white-space: nowrap; min-height: 40px; padding-inline: 8px; gap: 4px; }
            .pp-head-actions .pp-btn { flex: 0 0 auto; justify-content: center; min-height: 40px; padding-inline: 12px !important; }
            .pp-filters { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); padding: 12px 14px; width: 100%; }
            .pp-filters .f { min-width: 0 !important; }
            .pp-filters .f-wide { grid-column: 1 / -1; }
            .pp-filters .f:has(> #ppFilterCount:empty) { display: none; }
            .pp-filters select, .pp-filters input { min-width: 0; width: 100% !important; }
            .pp-filters .pp-btn { width: 100%; justify-content: center; }
        }
    </style>
</head>
