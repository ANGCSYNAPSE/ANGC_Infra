<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title><?= esc($pageTitle ?? 'All Users') ?> | Nivara Grand</title>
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
        .pp-card-title .pp-card-title-icon { width: 34px; height: 34px; border-radius: var(--pp-radius-sm); background: var(--pp-accent-light); color: var(--pp-accent); display: flex; align-items: center; justify-content: center; font-size: 1rem; }
        .pp-card-body { padding: 0; }

        #usersTable { width: 100% !important; border-collapse: separate !important; border-spacing: 0 !important; font-size: .875rem; }
        #usersTable thead tr th { background: #f7f8fc !important; color: var(--pp-text-secondary) !important; font-size: .7rem !important; font-weight: 600 !important; text-transform: uppercase !important; letter-spacing: .07em !important; padding: 13px 16px !important; border: none !important; border-bottom: 2px solid var(--pp-border) !important; white-space: nowrap; }
        #usersTable tbody tr { transition: background .15s; }
        #usersTable tbody tr:hover td { background: #f7f9ff !important; }
        #usersTable tbody tr { cursor: pointer; }
        #usersTable tbody tr td { padding: 13px 16px !important; border: none !important; border-bottom: 1px solid var(--pp-border) !important; color: var(--pp-text-primary); vertical-align: middle; }
        #usersTable tbody tr:last-child td { border-bottom: none !important; }

        .pp-user-cell { display: flex; align-items: center; gap: 10px; }
        .pp-avatar { width: 34px; height: 34px; border-radius: 50%; color: #fff; font-size: .72rem; font-weight: 700; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .pp-user-name { font-weight: 600; color: var(--pp-text-primary); font-size: .875rem; }
        .pp-email-cell { font-size: .8rem; color: var(--pp-text-secondary); }
        .pp-mobile-mono { font-size: .78rem; color: var(--pp-text-secondary); font-family: 'DM Mono', monospace; }
        .pp-doc-mono { font-size: .78rem; color: var(--pp-text-muted); font-family: 'DM Mono', monospace; letter-spacing: .03em; }

        .pp-status-badge { display: inline-flex; align-items: center; gap: 5px; font-size: .72rem; font-weight: 600; padding: 4px 10px; border-radius: 20px; white-space: nowrap; }
        .pp-status-badge.active   { background: var(--pp-success-bg); color: var(--pp-success); }
        .pp-status-badge.inactive { background: var(--pp-danger-bg); color: var(--pp-danger); }

        .pp-actions { display: flex; align-items: center; gap: 6px; }
        .pp-btn-action { width: 34px; height: 34px; border-radius: var(--pp-radius-xs); border: 1px solid transparent; display: inline-flex; align-items: center; justify-content: center; font-size: .9rem; cursor: pointer; transition: all .15s; text-decoration: none; background: none; }
        .pp-btn-action:hover { transform: translateY(-1px); box-shadow: 0 4px 10px rgba(0,0,0,.12); }
        .pp-btn-action.edit { background: var(--pp-accent-light); color: var(--pp-accent); border-color: #c8d5fb; }
        .pp-btn-action.edit:hover { background: var(--pp-accent); color: #fff; }

        /* DataTables overrides */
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

        #usersTable_wrapper { border-radius: 0 0 var(--pp-radius) var(--pp-radius); }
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

        /* Edit User Modal */
        .pp-modal .modal-content { border: none !important; border-radius: 16px !important; overflow: hidden; box-shadow: var(--pp-shadow-lg) !important; font-family: 'DM Sans', sans-serif !important; }
        .pp-modal .modal-header { padding: 20px 24px 16px !important; border-bottom: 1px solid var(--pp-border) !important; background: #fafbfd; }
        .pp-modal .modal-title { font-size: 1rem !important; font-weight: 700 !important; color: var(--pp-text-primary) !important; display: flex; align-items: center; gap: 8px; }
        .pp-modal .modal-body { padding: 24px !important; }
        .pp-modal .modal-footer { padding: 14px 24px 20px !important; border-top: 1px solid var(--pp-border) !important; gap: 8px !important; background: #fafbfd; }

        .pp-user-summary { background: var(--pp-accent-light); border: 1px solid #c8d5fb; border-radius: var(--pp-radius-sm); padding: 16px 20px; margin-bottom: 4px; }
        .pp-user-summary .pp-summary-item small { font-size: .68rem; font-weight: 600; text-transform: uppercase; letter-spacing: .05em; color: var(--pp-text-muted); display: block; margin-bottom: 3px; }
        .pp-user-summary .pp-summary-item span { font-size: .875rem; font-weight: 600; color: var(--pp-text-primary); word-break: break-all; }
        .pp-user-summary .pp-summary-item span.mono { font-family: 'DM Mono', monospace; font-weight: 500; color: var(--pp-accent); }

        .pp-form-section-label { font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: var(--pp-text-muted); margin: 20px 0 12px; display: flex; align-items: center; gap: 8px; }
        .pp-form-section-label::after { content: ''; flex: 1; height: 1px; background: var(--pp-border); }

        .pp-modal .form-label { font-size: .75rem !important; font-weight: 600 !important; color: var(--pp-text-secondary) !important; text-transform: uppercase !important; letter-spacing: .05em !important; margin-bottom: 5px !important; }
        .pp-modal .form-control,
        .pp-modal .form-select { border: 1.5px solid var(--pp-border) !important; border-radius: var(--pp-radius-xs) !important; font-size: .875rem !important; font-family: 'DM Sans', sans-serif !important; color: var(--pp-text-primary) !important; padding: 8px 12px !important; transition: border-color .2s, box-shadow .2s !important; }
        .pp-modal .form-control:focus,
        .pp-modal .form-select:focus { border-color: var(--pp-accent) !important; box-shadow: 0 0 0 3px rgba(244,93,61,.12) !important; outline: none !important; }

        .pp-doc-label { font-size: .65rem; font-weight: 600; text-transform: uppercase; letter-spacing: .05em; color: var(--pp-text-muted); margin-bottom: 4px; }
        .pp-doc-preview-wrap { margin-top: 8px; }
        .pp-doc-preview-wrap img { width: 100%; height: 130px; object-fit: contain; background: #f7f8fc; border: 1.5px solid var(--pp-border); border-radius: var(--pp-radius-xs); padding: 4px; }

        .pp-btn { border-radius: var(--pp-radius-xs) !important; font-family: 'DM Sans', sans-serif !important; font-weight: 600 !important; font-size: .85rem !important; padding: 9px 18px !important; transition: all .15s !important; }
        .pp-btn-ghost   { background: #f0f2f7 !important; border-color: transparent !important; color: var(--pp-text-secondary) !important; }
        .pp-btn-ghost:hover { background: var(--pp-border) !important; }
        .pp-btn-primary { background: var(--pp-accent) !important; border-color: var(--pp-accent) !important; color: #fff !important; }
        .pp-btn-primary:hover { background: var(--pp-accent-hover) !important; border-color: var(--pp-accent-hover) !important; }

        /* ── Archive: commission-destination picker (SweetAlert2 popup) ── */
        .pp-swal { border-radius: var(--pp-radius) !important; font-family: 'DM Sans', sans-serif !important; max-width: 460px !important; padding-bottom: 22px !important; }
        .pp-swal .swal2-title { font-size: 1.15rem !important; color: var(--pp-text-primary) !important; padding-top: 22px !important; }
        .pp-swal .swal2-html-container { margin: 8px 20px 0 !important; text-align: left !important; }
        .pp-swal .swal2-actions { margin-top: 14px !important; }
        .pp-swal .swal2-confirm { border-radius: var(--pp-radius-xs) !important; font-weight: 600 !important; font-size: .85rem !important; padding: 9px 20px !important; box-shadow: none !important; }
        .pp-swal .swal2-cancel { border-radius: var(--pp-radius-xs) !important; font-weight: 600 !important; font-size: .85rem !important; padding: 9px 20px !important; background: #f0f2f7 !important; color: var(--pp-text-secondary) !important; box-shadow: none !important; }
        .pp-swal .swal2-validation-message { border-radius: var(--pp-radius-xs) !important; font-size: .78rem !important; }

        .pp-reassign-intro { font-size: .82rem; color: var(--pp-text-secondary); line-height: 1.5; margin: 0 0 12px; }
        .pp-reassign-search { width: 100%; border: 1.5px solid var(--pp-border); border-radius: var(--pp-radius-xs); font-size: .85rem; font-family: 'DM Sans', sans-serif; color: var(--pp-text-primary); padding: 9px 12px; margin-bottom: 10px; outline: none; box-sizing: border-box; transition: border-color .2s, box-shadow .2s; }
        .pp-reassign-search:focus { border-color: var(--pp-accent); box-shadow: 0 0 0 3px rgba(244,93,61,.12); }
        .pp-reassign-list { max-height: 220px; overflow-y: auto; border: 1.5px solid var(--pp-border); border-radius: var(--pp-radius-xs); background: var(--pp-surface); }
        .pp-reassign-group { font-size: .68rem; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: var(--pp-text-muted); padding: 9px 12px 4px; background: #f7f8fc; }
        .pp-reassign-row { display: flex; align-items: center; gap: 9px; padding: 9px 12px; font-size: .84rem; color: var(--pp-text-primary); cursor: pointer; border-top: 1px solid var(--pp-border); transition: background .12s; }
        .pp-reassign-row:hover { background: #f7f9ff; }
        .pp-reassign-row.is-selected { background: var(--pp-accent-light); }
        .pp-reassign-dot { width: 15px; height: 15px; border-radius: 50%; border: 1.5px solid var(--pp-border); flex-shrink: 0; box-sizing: border-box; position: relative; }
        .pp-reassign-row.is-selected .pp-reassign-dot { border-color: var(--pp-accent); background: var(--pp-accent); }
        .pp-reassign-row.is-selected .pp-reassign-dot::after { content: ''; position: absolute; inset: 3px; border-radius: 50%; background: #fff; }
        .pp-reassign-name { text-align: left; }
        .pp-reassign-empty { padding: 16px 12px; text-align: center; font-size: .8rem; color: var(--pp-text-muted); }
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
                        <h1><?= esc($pageTitle ?? 'All Users') ?></h1>
                        <div class="pp-breadcrumb">
                            <a href="javascript:void(0);">ANGC Infra</a>
                            <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                            <a href="javascript:void(0);">Users</a>
                            <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                            <span><?= esc($pageTitle ?? 'All Users') ?></span>
                        </div>
                    </div>
                </div>

                <!-- Stats Strip (computed from PHP $userswithpp) -->
                <?php
                    $totalUsers      = !empty($userswithpp) ? count($userswithpp) : 0;
                    $verifiedUsers   = !empty($userswithpp) ? count(array_filter($userswithpp, fn($u) => (int)($u['verified'] ?? 0) === 3)) : 0;
                    $unverifiedUsers = $totalUsers - $verifiedUsers;
                    $activeUsers     = !empty($userswithpp) ? count(array_filter($userswithpp, fn($u) => ($u['status'] ?? '') === 'active')) : 0;
                ?>
                <div class="pp-stats-row">
                    <div class="pp-stat-card">
                        <div class="pp-stat-icon blue"><i class="bi bi-people-fill"></i></div>
                        <div>
                            <div class="pp-stat-value"><?= $totalUsers ?></div>
                            <div class="pp-stat-label">Total Users</div>
                        </div>
                    </div>
                    <div class="pp-stat-card">
                        <div class="pp-stat-icon green"><i class="bi bi-patch-check-fill"></i></div>
                        <div>
                            <div class="pp-stat-value"><?= $verifiedUsers ?></div>
                            <div class="pp-stat-label">Verified Users</div>
                        </div>
                    </div>
                    <div class="pp-stat-card">
                        <div class="pp-stat-icon amber"><i class="bi bi-clock-history"></i></div>
                        <div>
                            <div class="pp-stat-value"><?= $unverifiedUsers ?></div>
                            <div class="pp-stat-label">Unverified Users</div>
                        </div>
                    </div>
                    <div class="pp-stat-card">
                        <div class="pp-stat-icon info"><i class="bi bi-person-check-fill"></i></div>
                        <div>
                            <div class="pp-stat-value"><?= $activeUsers ?></div>
                            <div class="pp-stat-label">Active Users</div>
                        </div>
                    </div>
                </div>

                <!-- Main Table Card -->
                <div class="pp-card">
                    <div class="pp-card-header">
                        <div class="pp-card-title">
                            <div class="pp-card-title-icon"><i class="bi bi-person-gear"></i></div>
                            <?= !empty($showAll) ? 'All Users (Verified & Unverified)' : 'Unverified Users' ?>
                        </div>
                    </div>
                    <div class="pp-card-body">
                        <?= csrf_field() ?>
                        <table id="usersTable" class="table" style="width:100%">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Status</th>
                                    <th>Verification</th>
                                    <th>Email</th>
                                    <th>Mobile</th>
                                    <th>Aadhar</th>
                                    <th>PAN Card</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $i = 1;
                                    if (!empty($userswithpp)) {
                                        foreach ($userswithpp as $user) {
                                            $fullName = htmlspecialchars($user['first_name'] . ' ' . $user['last_name']);
                                            $parts    = explode(' ', trim($fullName));
                                            $initials = strtoupper(
                                                substr($parts[0] ?? '', 0, 1) .
                                                substr($parts[1] ?? '', 0, 1)
                                            );
                                            $palette  = ['#f45d3d','#333333','#555555','#43a88f','#e2b84d'];
                                            $color    = $palette[ord($initials[0] ?? 'A') % count($palette)];
                                            $isActive = ($user['status'] === 'active');
                                            $isVerified = ((int) ($user['verified'] ?? 0) === 3);
                                            $verificationLabel = $isVerified ? 'Verified' : 'Unverified';

                                            echo '<tr>';
                                            echo '<td><span style="font-size:.75rem;color:var(--pp-text-muted);font-family:\'DM Mono\',monospace;">' . $i . '</span></td>';
                                            echo '<td>
                                                    <div class="pp-user-cell">
                                                        <div class="pp-avatar" style="background:linear-gradient(135deg,' . $color . ',' . $color . 'cc);">' . $initials . '</div>
                                                        <span class="pp-user-name">' . $fullName . '<small class="d-block text-muted">' . esc($verificationLabel) . '</small>';
                                            if (!empty($archived) && !empty($user['commission_reassign_to_name'])) {
                                                echo '<small class="d-block" style="color:#dd5c7a;">Commission &rarr; ' . esc($user['commission_reassign_to_name']) . '</small>';
                                            }
                                            echo '</span>
                                                    </div>
                                                  </td>';
                                            echo '<td>
                                                    <span class="pp-status-badge ' . ($isActive ? 'active' : 'inactive') . '">
                                                        <i class="bi bi-' . ($isActive ? 'check-circle-fill' : 'x-circle-fill') . '"></i>
                                                        ' . ucfirst($user['status']) . '
                                                    </span>
                                                  </td>';
                                            echo '<td>';
                                            if ($isVerified) {
                                                echo '<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1"><i class="bi bi-patch-check-fill me-1"></i>Verified</span>';
                                            } else {
                                                echo '<span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1"><i class="bi bi-clock-history me-1"></i>Unverified</span>';
                                            }
                                            echo '</td>';
                                            echo '<td><span class="pp-email-cell">'  . htmlspecialchars($user['email'])             . '</span></td>';
                                            echo '<td><span class="pp-mobile-mono">' . htmlspecialchars($user['mobile'])            . '</span></td>';
                                            echo '<td><span class="pp-doc-mono">'    . htmlspecialchars($user['aadhar']  ?: '—')   . '</span></td>';
                                            echo '<td><span class="pp-doc-mono">'    . htmlspecialchars($user['pancard'] ?: '—')   . '</span></td>';
                                            echo '<td><div class="pp-actions">';
                                            if (empty($archived) && strtolower((string) session()->get('role_name')) === 'admin') {
                                                echo '<button type="button" class="pp-btn-action status-user-btn" data-bs-toggle="tooltip" data-bs-placement="top" data-id="' . (int) $user['id'] . '" data-status="' . ($isActive ? 'inactive' : 'active') . '" title="' . ($isActive ? 'Deactivate user' : 'Activate user') . '"><i class="bi bi-power text-' . ($isActive ? 'warning' : 'success') . '"></i></button>';
                                                echo '<button type="button" class="pp-btn-action archive-user-btn" data-bs-toggle="tooltip" data-bs-placement="top" data-id="' . (int) $user['id'] . '" data-name="' . esc(trim($user['first_name'] . ' ' . $user['last_name'])) . '" title="Archive user"><i class="bi bi-archive-fill text-danger"></i></button>';
                                            }
                                            if (strtolower((string) session()->get('role_name')) === 'admin'
                                                && in_array((int) $user['verified'], [0, 1, 2, 6], true)) {
                                                echo '<button type="button" class="pp-btn-action verify-user-btn" data-bs-toggle="tooltip" data-bs-placement="top" data-id="' . (int) $user['id'] . '" title="Verify profile" aria-label="Verify profile"><i class="bi bi-check-circle-fill text-success"></i></button>';
                                            }
                                            echo '<button type="button" class="pp-btn-action edit edit-user-btn" data-bs-toggle="tooltip" data-bs-placement="top" data-id="' . $user['id'] . '" data-archived="' . (!empty($archived) ? '1' : '0') . '" title="' . (!empty($archived) ? 'View archived profile' : 'Edit user') . '"><i class="bi bi-' . (!empty($archived) ? 'eye-fill' : 'pencil-fill') . '"></i></button></div></td>';
                                            echo '</tr>';
                                            $i++;
                                        }
                                    }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div><!-- /container-fluid -->

            <!-- ── Edit User Modal ── -->
            <div class="modal fade pp-modal" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editUserModalLabel">
                                <div style="width:30px;height:30px;border-radius:var(--pp-radius-xs);background:var(--pp-accent-light);color:var(--pp-accent);display:flex;align-items:center;justify-content:center;font-size:.9rem;">
                                    <i class="bi bi-pencil-fill"></i>
                                </div>
                                Edit User Details
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form id="editUserForm" enctype="multipart/form-data">
                                <?= csrf_field() ?>
                                <input type="hidden" name="user_id" id="modal_user_id">

                                <!-- Identity (editable). Email / Mobile / PAN / Aadhaar must be
                                     unique — validated server-side. PAN/Aadhaar blank = keep existing. -->
                                <div class="pp-form-section-label"><i class="bi bi-person-vcard"></i> Identity</div>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">First Name</label>
                                        <input type="text" class="form-control" name="first_name" id="modal_first_name" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Last Name</label>
                                        <input type="text" class="form-control" name="last_name" id="modal_last_name">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" name="email" id="modal_email" required>
                                        <div class="uniq-fb small mt-1" id="feedback_email"></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Mobile</label>
                                        <input type="text" class="form-control mono" name="mobile" id="modal_mobile" inputmode="numeric" maxlength="11" required>
                                        <div class="uniq-fb small mt-1" id="feedback_mobile"></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Aadhaar Number <span class="text-muted" style="font-weight:400;">(optional)</span></label>
                                        <input type="text" class="form-control mono" name="aadhar" id="modal_aadhar" inputmode="numeric" maxlength="12" placeholder="12-digit number">
                                        <div class="uniq-fb small mt-1" id="feedback_aadhar"></div>
                                        <small class="text-muted">Leave blank to keep the current value.</small>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">PAN Card Number <span class="text-muted" style="font-weight:400;">(optional)</span></label>
                                        <input type="text" class="form-control mono text-uppercase" name="pancard" id="modal_pancard" maxlength="10" placeholder="ABCDE1234F">
                                        <div class="uniq-fb small mt-1" id="feedback_pancard"></div>
                                        <small class="text-muted">Leave blank to keep the current value.</small>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Password <span class="text-muted" style="font-weight:400;">(optional)</span></label>
                                        <input type="password" class="form-control" name="password" id="modal_password" placeholder="New Password (leave blank to keep current)">
                                        <small class="text-muted">Enter a new password to update user password.</small>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Referral Code</label>
                                        <input type="text" class="form-control mono" id="text_ref_code" readonly disabled>
                                    </div>
                                    <?php if (strtolower((string) session()->get('role_name')) === 'admin'): ?>
                                    <div class="col-md-6">
                                        <label class="form-label" for="modal_password">New Password</label>
                                        <input type="password" class="form-control" name="password" id="modal_password" autocomplete="new-password" minlength="6" maxlength="72">
                                        <small class="text-muted">Leave blank to keep the current password.</small>
                                    </div>
                                    <?php endif; ?>
                                </div>

                                <!-- Personal Information -->
                                <div class="pp-form-section-label"><i class="bi bi-person-fill"></i> Personal Information</div>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Status</label>
                                        <select class="form-select" name="status" id="modal_status">
                                            <option value="active">Active</option>
                                            <option value="inactive">Inactive</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Date of Birth</label>
                                        <input type="date" class="form-control" name="date_birth" id="modal_date_birth">
                                    </div>
                                </div>

                                <!-- Location Details -->
                                <div class="pp-form-section-label"><i class="bi bi-geo-alt-fill"></i> Location Details</div>
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label">Address</label>
                                        <input type="text" class="form-control" name="address" id="modal_address">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">City</label>
                                        <input type="text" class="form-control" name="city" id="modal_city">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">State</label>
                                        <input type="text" class="form-control" name="state" id="modal_state">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Pincode</label>
                                        <input type="number" class="form-control" name="pincode" id="modal_pincode">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Country</label>
                                        <input type="text" class="form-control" name="country" id="modal_country" value="IN">
                                    </div>
                                </div>

                                <!-- Document Uploads -->
                                <div class="pp-form-section-label">
                                    <i class="bi bi-file-earmark-image-fill"></i> Document Uploads
                                    <span style="font-weight:400;text-transform:none;letter-spacing:0;font-size:.7rem;color:var(--pp-text-muted);">(Leave empty to keep existing)</span>
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="pp-doc-label">Profile Picture</div>
                                        <input type="file" class="form-control" name="picture" accept="image/*">
                                        <div class="pp-doc-preview-wrap">
                                            <a id="preview_link_picture" href="#" target="_blank" rel="noopener" class="d-none" title="View full size">
                                                <img id="preview_picture" alt="Profile Picture">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="pp-doc-label">PAN Card Image</div>
                                        <input type="file" class="form-control" name="panimage" accept="image/*">
                                        <div class="pp-doc-preview-wrap">
                                            <a id="preview_link_panimage" href="#" target="_blank" rel="noopener" class="d-none" title="View full size">
                                                <img id="preview_panimage" alt="PAN Card">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="pp-doc-label">Aadhar Front Image</div>
                                        <input type="file" class="form-control" name="aadharfimage" accept="image/*">
                                        <div class="pp-doc-preview-wrap">
                                            <a id="preview_link_aadharfimage" href="#" target="_blank" rel="noopener" class="d-none" title="View full size">
                                                <img id="preview_aadharfimage" alt="Aadhar Front">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="pp-doc-label">Aadhar Back Image</div>
                                        <input type="file" class="form-control" name="aadharbimage" accept="image/*">
                                        <div class="pp-doc-preview-wrap">
                                            <a id="preview_link_aadharbimage" href="#" target="_blank" rel="noopener" class="d-none" title="View full size">
                                                <img id="preview_aadharbimage" alt="Aadhar Back">
                                            </a>
                                        </div>
                                    </div>
                                </div>

                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn pp-btn pp-btn-ghost" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn pp-btn pp-btn-primary" id="saveUserBtn">
                                <i class="bi bi-floppy-fill me-1"></i> Save Changes
                            </button>
                        </div>
                    </div>
                </div>
            </div>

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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= base_url('assets/js/pages/datatables.init.js')?>"></script>
<script src="<?= base_url('assets/js/app.js?v=20261026')?>"></script>
<script src="<?= base_url('assets/js/user-admin-actions.js') ?>"></script>

<?= view('users/upload_limits') ?>
<script>
    $(document).ready(function () {
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (element) {
            new bootstrap.Tooltip(element);
        });

        // ── DataTable ──
        const usersTable = $('#usersTable').DataTable({
            scrollX: true,
            scrollY: '60vh',
            scrollCollapse: true,
            lengthMenu: [[25, 50, 100, -1], [25, 50, 100, "All"]],
            pageLength: 100,
            responsive: false,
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
            ]
        });

        UserAdminActions.init('<?= csrf_token() ?>', '<?= csrf_hash() ?>', '<?= site_url('payments/csrf-token') ?>');
        const PROFILE_URL = "<?= site_url('profile/viewuser/') ?>";
        $('#usersTable tbody').on('click', 'tr', function (e) {
            if ($(e.target).closest('a, button, input, label, .pp-actions, td.dtr-control').length) return;
            const row = usersTable.row(this).data();
            if (!row) return;
            const userId = $(this).find('.edit-user-btn').data('id');
            if (!userId) return;
            const url = PROFILE_URL + userId;
            if (e.ctrlKey || e.metaKey || e.which === 2) { window.open(url, '_blank'); return; }
            window.location.href = url;
        });
        $('#usersTable tbody').on('auxclick', 'tr', function (e) {
            if (e.which !== 2 || $(e.target).closest('a, button, input, label, .pp-actions, td.dtr-control').length) return;
            const userId = $(this).find('.edit-user-btn').data('id');
            if (userId) window.open(PROFILE_URL + userId, '_blank');
        });
        $('#usersTable tbody').on('click', '.verify-user-btn', async function () {
            const answer = await Swal.fire({
                title: 'Verify this profile?',
                text: 'Registration payment will still be required to activate the account.',
                icon: 'question', showCancelButton: true, confirmButtonText: 'Verify profile'
            });
            if (!answer.isConfirmed) return;
            this.disabled = true;
            try {
                const result = await UserAdminActions.post('<?= site_url('users/verify-profile') ?>', { user_id: this.dataset.id });
                await Swal.fire(result.status === 'success' ? 'Verified' : 'Unable to verify', result.message, result.status === 'success' ? 'success' : 'error');
                if (result.status === 'success') location.reload();
            } catch (error) {
                Swal.fire('Unable to verify', error.message, 'error');
            } finally {
                this.disabled = false;
            }
        });

        // ── Modal ──
        $('#usersTable tbody').on('click', '.status-user-btn', async function () {
            const button = this, next = button.dataset.status;
            const confirm = await Swal.fire({ title: next === 'active' ? 'Activate this user?' : 'Deactivate this user?', icon: 'question', showCancelButton: true, confirmButtonText: 'Yes, ' + next });
            if (!confirm.isConfirmed) return;
            button.disabled = true;
            try {
                const result = await UserAdminActions.post('<?= site_url('users/status/') ?>' + button.dataset.id, { status: next });
                if (result.status !== 'success') throw new Error(result.message);
                location.reload();
            } catch (error) { Swal.fire('Unable to update status', error.message, 'error'); button.disabled = false; }
        });

        // Renders one selectable row in the commission-destination picker.
        function reassignRowHtml(o) {
            const escaped = $('<div>').text(o.name).html().replace(/"/g, '&quot;');   // it also goes into an attribute
            return '<div class="pp-reassign-row" data-id="' + o.id + '" data-name="' + escaped + '">'
                 + '<span class="pp-reassign-dot"></span><span class="pp-reassign-name">' + escaped + '</span></div>';
        }

        $('#usersTable tbody').on('click', '.archive-user-btn', async function () {
            const button = this, name = button.dataset.name, userId = button.dataset.id;
            const first = await Swal.fire({ title: 'Archive ' + name + '?', text: 'The user will lose access and be removed from active users. The record stays visible (greyed out) in the network tree.', icon: 'warning', showCancelButton: true, confirmButtonColor: '#dd5c7a', confirmButtonText: 'Continue' });
            if (!first.isConfirmed) return;

            // A member with an active downline needs an explicit choice of
            // where their future commission goes before archiving can proceed.
            let reassignTo = '';
            try {
                const info = await $.get("<?= site_url('users/ancestors/') ?>" + userId);
                if (info.status === 'success' && info.has_downline) {
                    let selectedId = null, selectedName = '';

                    const reassign = await Swal.fire({
                        title: 'Where should ' + name + '\'s commission go?',
                        customClass: { popup: 'pp-swal' },
                        html:
                            '<p class="pp-reassign-intro">This member has active downline members. Choose where their future commission should be redirected — search the whole platform (by name, email or ID), or pick a suggestion below.</p>'
                            + '<input type="text" id="reassignSearch" class="pp-reassign-search" placeholder="Search by name, email or ID...">'
                            + '<div id="reassignList" class="pp-reassign-list"></div>',
                        showCancelButton: true,
                        confirmButtonText: 'Continue',
                        confirmButtonColor: '#f45d3d',
                        didOpen: () => {
                            const listEl = document.getElementById('reassignList');
                            const searchEl = document.getElementById('reassignSearch');

                            function selectRow(id, name) {
                                selectedId = id; selectedName = name;
                                listEl.querySelectorAll('.pp-reassign-row').forEach(r => {
                                    r.classList.toggle('is-selected', String(r.dataset.id) === String(id));
                                });
                            }

                            function renderRows(groups) {
                                // groups: [{label, items:[{id,name}]}]
                                listEl.innerHTML = groups
                                    .filter(g => g.items.length)
                                    .map(g => '<div class="pp-reassign-group">' + g.label + '</div>'
                                        + g.items.map(o => reassignRowHtml(o)).join(''))
                                    .join('') || '<div class="pp-reassign-empty">No matches.</div>';
                                listEl.querySelectorAll('.pp-reassign-row').forEach(row => {
                                    row.addEventListener('click', () => selectRow(row.dataset.id, row.dataset.name));
                                    if (String(row.dataset.id) === String(selectedId)) row.classList.add('is-selected');
                                });
                            }

                            const suggested = [];
                            if (info.company) suggested.push({ label: 'Main account', items: [info.company] });
                            if ((info.ancestors || []).length) suggested.push({ label: 'Upline of this member', items: info.ancestors });
                            renderRows(suggested);
                            // Default to the main account so Continue always has a valid choice.
                            if (info.company) selectRow(info.company.id, info.company.name);

                            let searchTimer = null;
                            searchEl.addEventListener('input', () => {
                                const q = searchEl.value.trim();
                                clearTimeout(searchTimer);
                                if (q.length < 2) { renderRows(suggested); return; }
                                searchTimer = setTimeout(() => {
                                    $.get("<?= site_url('users/searchActive') ?>", { q: q }, (rows) => {
                                        const items = (rows || []).map(u => ({ id: u.id, name: (u.first_name + ' ' + u.last_name).trim() + ' — ' + u.email }));
                                        renderRows([{ label: 'Search results', items }]);
                                    }, 'json');
                                }, 250);
                            });
                        },
                        preConfirm: () => {
                            if (!selectedId) { Swal.showValidationMessage('Choose a commission destination first.'); return false; }
                            return selectedId;
                        },
                    });
                    if (!reassign.isConfirmed) return;
                    reassignTo = reassign.value;
                }
            } catch (error) {
                await Swal.fire('Unable to archive user', 'Could not check this member\'s downline. Please try again.', 'error');
                return;
            }

            const second = await Swal.fire({ title: 'Final confirmation', html: 'Type <strong>DELETE</strong> to archive this account.', input: 'text', inputValidator: value => value === 'DELETE' ? undefined : 'Type DELETE exactly to continue.', showCancelButton: true, confirmButtonColor: '#dd5c7a', confirmButtonText: 'Archive user' });
            if (!second.isConfirmed) return;
            button.disabled = true;
            try {
                const payload = reassignTo ? { reassign_to: reassignTo } : {};
                const result = await UserAdminActions.post('<?= site_url('users/archive/') ?>' + userId, payload);
                if (result.status !== 'success') throw new Error(result.message);
                await Swal.fire('Archived', result.message, 'success'); location.reload();
            } catch (error) { Swal.fire('Unable to archive user', error.message, 'error'); button.disabled = false; }
        });

        const editModal = new bootstrap.Modal(document.getElementById('editUserModal'));

        // ── Live file preview ──
        $('#editUserForm input[type="file"]').on('change', function () {
            const file    = this.files[0];
            const name    = $(this).attr('name');
            const preview = $('#preview_' + name);
            const link    = $('#preview_link_' + name);
            if (file) {
                const reader  = new FileReader();
                reader.onload = e => {
                    preview.attr('src', e.target.result);
                    link.attr('href', e.target.result).removeClass('d-none');
                };
                reader.readAsDataURL(file);
            }
        });

        // ── Edit button ──
        $('#usersTable tbody').on('click', '.edit-user-btn', function () {
            const userId = $(this).data('id');
            const archived = String($(this).data('archived')) === '1';

            Swal.fire({ title: 'Loading...', allowOutsideClick: false, background: '#fff', didOpen: () => Swal.showLoading() });

            $.ajax({
                url: "<?= site_url('users/getUser/') ?>" + userId,
                type: "GET",
                dataType: "json",
                success: function (response) {
                    Swal.close();
                    if (response.status === 'success') {
                        const u = response.data;

                        $('#modal_user_id').val(u.id);
                        $('#modal_password').val('');
                        $('#modal_first_name').val(u.first_name || '');
                        $('#modal_last_name').val(u.last_name || '');
                        $('#modal_email').val(u.email || '');
                        $('#modal_mobile').val(u.mobile || '');
                        $('#modal_aadhar').val(u.aadhar || '');
                        $('#modal_pancard').val(u.pancard || '');
                        $('#modal_password').val('');
                        $('#text_ref_code').val(u.ref_code || '');
                        $('#modal_status').val(u.status);
                        $('#modal_date_birth').val(u.date_birth);
                        $('#modal_address').val(u.address);
                        $('#modal_city').val(u.city);
                        $('#modal_state').val(u.state);
                        $('#modal_pincode').val(u.pincode);
                        $('#modal_country').val(u.country);

                        // Documents are served through SecureFileController, not as a
                        // plain path under base_url() — the server resolves the right
                        // URL for whichever storage format this record used (legacy
                        // public path or the newer private 'secure:' upload) and hands
                        // it back as <field>_url.
                        const fields   = ['picture', 'panimage', 'aadharfimage', 'aadharbimage'];
                        fields.forEach(f => {
                            const src = u[f + '_url'];
                            if (src) {
                                $('#preview_' + f).attr('src', src);
                                $('#preview_link_' + f).attr('href', src).removeClass('d-none');
                            } else {
                                $('#preview_link_' + f).addClass('d-none');
                            }
                        });

                        $('#editUserForm input[type="file"]').val('');
                        $('#editUserModalLabel').contents().last()[0].textContent = archived ? ' Archived User Profile' : ' Edit User Details';
                        $('#editUserForm :input').prop('disabled', archived);
                        $('#saveUserBtn').toggle(!archived);
                        editModal.show();
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                },
                error: function (xhr) {
                    Swal.close();
                    console.error(xhr.responseText);
                    Swal.fire('Error', 'Failed to fetch user data.', 'error');
                }
            });
        });

        // ── Save button ──
        $('#saveUserBtn').on('click', async function () {
            if (!document.getElementById('editUserForm').reportValidity()) return;

            const btn  = $(this);
            const orig = btn.html();
            btn.html('<span class="spinner-border spinner-border-sm me-1"></span> Saving...').prop('disabled', true);
            let data;
            try {
                data = await AdminUserUpload.prepare(document.getElementById('editUserForm'), window.adminUserUploadLimits);
            } catch (error) {
                btn.html(orig).prop('disabled', false);
                Swal.fire('Upload Error', error.message, 'error');
                return;
            }

            $.ajax({
                url: "<?= site_url('users/updateUser') ?>",
                type: "POST",
                data: data,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function (response) {
                    AdminUserUpload.refresh(response);
                    UserAdminActions.sync(response);
                    btn.html(orig).prop('disabled', false);
                    if (response.status === 'success') {
                        editModal.hide();
                        Swal.fire('Saved!', response.message, 'success').then(() => location.reload());
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                },
                error: function (xhr) {
                    btn.html(orig).prop('disabled', false);
                    Swal.fire('Error', AdminUserUpload.error(xhr), 'error');
                }
            });
        });

        // ── Live uniqueness check (email / mobile / PAN / Aadhaar) ──
        // As the admin edits a unique field, verify on the fly that the value
        // isn't already held by another user. Shows the message below the field
        // and blocks Save until every flagged field is resolved.
        const uniqBad = new Set();
        function setUniq(field, ok, msg, inputSel, fbSel) {
            const $i = $(inputSel), $f = $(fbSel);
            $i.removeClass('is-invalid is-valid');
            $f.removeClass('text-danger text-success').text('');
            if (msg !== '') {
                if (ok) { $i.addClass('is-valid');   $f.addClass('text-success').text(msg); uniqBad.delete(field); }
                else    { $i.addClass('is-invalid'); $f.addClass('text-danger').text(msg);  uniqBad.add(field); }
            } else {
                uniqBad.delete(field);
            }
            $('#saveUserBtn').prop('disabled', uniqBad.size > 0);
        }
        function checkUniq(field, inputSel, fbSel) {
            const val = ($(inputSel).val() || '').trim();
            const uid = $('#modal_user_id').val();
            if (val === '') { setUniq(field, true, '', inputSel, fbSel); return; }
            $.getJSON("<?= site_url('users/checkUnique') ?>", { field: field, value: val, user_id: uid })
                .done(function (r) {
                    if (r && r.status === 'success') {
                        setUniq(field, !!r.unique, r.message || '', inputSel, fbSel);
                    }
                })
                .fail(function () { /* leave server-side validation as the backstop */ });
        }
        function debounce(fn, ms) { let t; return function () { const a = arguments, c = this; clearTimeout(t); t = setTimeout(function () { fn.apply(c, a); }, ms); }; }

        [
            ['email',   '#modal_email',   '#feedback_email'],
            ['mobile',  '#modal_mobile',  '#feedback_mobile'],
            ['aadhar',  '#modal_aadhar',  '#feedback_aadhar'],
            ['pancard', '#modal_pancard', '#feedback_pancard'],
        ].forEach(function (row) {
            const field = row[0], inp = row[1], fb = row[2];
            $(document).on('input', inp, debounce(function () { checkUniq(field, inp, fb); }, 400));
        });

        // Clear all feedback + re-enable Save whenever the modal is (re)opened.
        $('#editUserModal').on('show.bs.modal', function () {
            uniqBad.clear();
            $('#editUserForm :input').prop('disabled', false);
            $('#saveUserBtn').show();
            $('.uniq-fb').removeClass('text-danger text-success').text('');
            $('#modal_email, #modal_mobile, #modal_aadhar, #modal_pancard').removeClass('is-invalid is-valid');
            $('#saveUserBtn').prop('disabled', false);
        });
    });
</script>

</body>
</html>
