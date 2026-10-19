<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>User Ranks Management | Nivara Grand</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured System To Generate Earnings" name="description" />
    <meta content="Nivara Grand" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <?= view('layouts/_favicon') ?>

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
        body, .content-page { font-family: 'DM Sans', sans-serif !important; background-color: var(--pp-bg) !important; }

        .pp-page-header { display: flex; align-items: flex-start; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-bottom: 28px; padding: 28px 0 0; }
        .pp-page-header .pp-title-group h1 { font-size: 1.55rem; font-weight: 700; color: var(--pp-text-primary); letter-spacing: -0.02em; margin: 0 0 4px; line-height: 1.2; }
        .pp-breadcrumb { display: flex; align-items: center; gap: 6px; font-size: .78rem; color: var(--pp-text-muted); }
        .pp-breadcrumb a { color: var(--pp-text-secondary); text-decoration: none; }
        .pp-breadcrumb a:hover { color: var(--pp-accent); }
        .pp-breadcrumb .pp-bc-sep { opacity: .5; }
        
        .pp-header-actions { display: flex; align-items: center; gap: 10px; }

        .pp-card { background: var(--pp-surface); border-radius: var(--pp-radius); border: 1px solid var(--pp-border); box-shadow: var(--pp-shadow); overflow: hidden; }
        .pp-card-header { display: flex; align-items: center; justify-content: space-between; padding: 20px 24px 16px; border-bottom: 1px solid var(--pp-border); gap: 12px; flex-wrap: wrap; }
        .pp-card-title { font-size: 1rem; font-weight: 700; color: var(--pp-text-primary); display: flex; align-items: center; gap: 9px; letter-spacing: -.01em; }
        .pp-card-title .pp-card-title-icon { width: 34px; height: 34px; border-radius: var(--pp-radius-sm); background: var(--pp-accent-light); color: var(--pp-accent); display: flex; align-items: center; justify-content: center; font-size: 1rem; }
        .pp-card-body { padding: 0; }

        #userRanksTable { width: 100% !important; border-collapse: separate !important; border-spacing: 0 !important; font-size: .875rem; }
        #userRanksTable thead tr th { background: #f7f8fc !important; color: var(--pp-text-secondary) !important; font-size: .7rem !important; font-weight: 600 !important; text-transform: uppercase !important; letter-spacing: .07em !important; padding: 13px 16px !important; border: none !important; border-bottom: 2px solid var(--pp-border) !important; white-space: nowrap; }
        #userRanksTable tbody tr { transition: background .15s; }
        #userRanksTable tbody tr:hover td { background: #f7f9ff !important; }
        #userRanksTable tbody tr td { padding: 13px 16px !important; border: none !important; border-bottom: 1px solid var(--pp-border) !important; color: var(--pp-text-primary); vertical-align: middle; }
        #userRanksTable tbody tr:last-child td { border-bottom: none !important; }

        .pp-user-cell { display: flex; align-items: center; gap: 10px; }
        .pp-avatar { width: 34px; height: 34px; border-radius: 50%; color: #fff; font-size: .72rem; font-weight: 700; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .pp-user-name { font-weight: 600; color: var(--pp-text-primary); font-size: .875rem; }
        .pp-email-cell { font-size: .8rem; color: var(--pp-text-secondary); }

        .pp-status-badge { display: inline-flex; align-items: center; gap: 5px; font-size: .72rem; font-weight: 600; padding: 5px 12px; border-radius: 20px; white-space: nowrap; }
        .pp-status-badge.primary  { background: var(--pp-accent-light); color: var(--pp-accent); }

        .pp-actions { display: flex; align-items: center; gap: 6px; }
        .pp-btn-action { width: 34px; height: 34px; border-radius: var(--pp-radius-xs); border: 1px solid transparent; display: inline-flex; align-items: center; justify-content: center; font-size: .9rem; cursor: pointer; transition: all .15s; text-decoration: none; background: none; }
        .pp-btn-action:hover { transform: translateY(-1px); box-shadow: 0 4px 10px rgba(0,0,0,.12); }
        .pp-btn-action.edit { background: var(--pp-accent-light); color: var(--pp-accent); border-color: #c8d5fb; }
        .pp-btn-action.edit:hover { background: var(--pp-accent); color: #fff; }
        .pp-btn-action.danger { background: var(--pp-danger-bg); color: var(--pp-danger); border-color: #fce4e4; }
        .pp-btn-action.danger:hover { background: var(--pp-danger); color: #fff; }
        .pp-btn-action.update { background: var(--pp-warning-bg); color: var(--pp-warning); border-color: #fcebc4; }
        .pp-btn-action.update:hover { background: var(--pp-warning); color: #fff; }

        .pp-btn { border-radius: var(--pp-radius-xs) !important; font-family: 'DM Sans', sans-serif !important; font-weight: 600 !important; font-size: .85rem !important; padding: 9px 18px !important; transition: all .15s !important; display: inline-flex; align-items: center; gap: 6px; border: 1px solid transparent; }
        .pp-btn-primary { background: var(--pp-accent) !important; border-color: var(--pp-accent) !important; color: #fff !important; }
        .pp-btn-primary:hover { background: var(--pp-accent-hover) !important; border-color: var(--pp-accent-hover) !important; }
        .pp-btn-warning { background: var(--pp-warning) !important; color: #fff !important; }
        .pp-btn-warning:hover { background: #b37305 !important; }
        .pp-btn-ghost { background: #f0f2f7 !important; color: var(--pp-text-secondary) !important; }
        .pp-btn-ghost:hover { background: var(--pp-border) !important; }

        /* DataTables overrides */
        .dataTables_wrapper .dataTables_filter input { border: 1.5px solid var(--pp-border) !important; border-radius: var(--pp-radius-xs) !important; padding: 6px 12px 6px 34px !important; font-size: .825rem !important; font-family: 'DM Sans', sans-serif !important; outline: none !important; background: #f7f8fc url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%238fa0b8' stroke-width='2.5'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cpath d='m21 21-4.35-4.35'/%3E%3C/svg%3E") no-repeat 10px center !important; transition: border-color .2s, box-shadow .2s !important; }
        .dataTables_wrapper .dataTables_filter input:focus { border-color: var(--pp-accent) !important; box-shadow: 0 0 0 3px rgba(59,91,219,.12) !important; }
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

        #userRanksTable_wrapper { border-radius: 0 0 var(--pp-radius) var(--pp-radius); }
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

        /* Modal Overrides */
        .pp-modal .modal-content { border: none !important; border-radius: 16px !important; overflow: hidden; box-shadow: var(--pp-shadow-lg) !important; font-family: 'DM Sans', sans-serif !important; }
        .pp-modal .modal-header { padding: 20px 24px 16px !important; border-bottom: 1px solid var(--pp-border) !important; background: #fafbfd; }
        .pp-modal .modal-title { font-size: 1.1rem !important; font-weight: 700 !important; color: var(--pp-text-primary) !important; display: flex; align-items: center; gap: 8px; }
        .pp-modal .modal-body { padding: 24px !important; }
        .pp-modal .modal-footer { padding: 14px 24px 20px !important; border-top: 1px solid var(--pp-border) !important; gap: 8px !important; background: #fafbfd; }
        
        .pp-modal .form-label { font-size: .75rem !important; font-weight: 600 !important; color: var(--pp-text-secondary) !important; text-transform: uppercase !important; letter-spacing: .05em !important; margin-bottom: 5px !important; }
        .pp-modal .form-select { border: 1.5px solid var(--pp-border) !important; border-radius: var(--pp-radius-xs) !important; font-size: .875rem !important; font-family: 'DM Sans', sans-serif !important; color: var(--pp-text-primary) !important; padding: 8px 12px !important; transition: border-color .2s, box-shadow .2s !important; }
        .pp-modal .form-select:focus { border-color: var(--pp-accent) !important; box-shadow: 0 0 0 3px rgba(59,91,219,.12) !important; outline: none !important; }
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

                <div class="pp-page-header">
                    <div class="pp-title-group">
                        <h1>User Ranks Management</h1>
                        <div class="pp-breadcrumb">
                            <a href="javascript:void(0);">angcINFRA</a>
                            <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                            <a href="javascript:void(0);">Pages</a>
                            <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                            <span>Manage User Ranks</span>
                        </div>
                    </div>
                    <div class="pp-header-actions">
                        <a href="<?= base_url('userranks/create') ?>" class="pp-btn pp-btn-primary">
                            <i class="bi bi-plus-lg"></i> Assign New Rank
                        </a>
                    </div>
                </div>

                <?php if (session('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius:var(--pp-radius-sm); border:none; background:var(--pp-success-bg); color:var(--pp-success);">
                        <i class="bi bi-check-circle-fill me-2"></i><?= esc(session('success')) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                <?php if (session('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius:var(--pp-radius-sm); border:none; background:var(--pp-danger-bg); color:var(--pp-danger);">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session('error')) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="pp-card">
                    <div class="pp-card-header">
                        <div class="pp-card-title">
                            <div class="pp-card-title-icon"><i class="bi bi-person-badge-fill"></i></div>
                            User Ranks
                        </div>
                    </div>
                    <div class="pp-card-body">
                        <table id="userRanksTable" class="table" style="width:100%">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>User Name</th>
                                    <th>User Email</th>
                                    <th>Assigned Rank</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $i = 1;
                                if (!empty($userRanks)): ?>
                                    <?php foreach ($userRanks as $userRank): 
                                        
                                        // Generate Avatar
                                        $fullName = esc($userRank['first_name'] . ' ' . $userRank['last_name']);
                                        $parts    = explode(' ', trim($fullName));
                                        $initials = strtoupper(substr($parts[0] ?? '', 0, 1) . substr($parts[1] ?? '', 0, 1));
                                        $palette  = ['#3b5bdb','#7c3aed','#0984e3','#0a9e6e','#d48806'];
                                        $color    = $palette[ord($initials[0] ?? 'A') % count($palette)];
                                        
                                        $userCellHTML = '
                                            <div class="pp-user-cell">
                                                <div class="pp-avatar" style="background:linear-gradient(135deg,' . $color . ',' . $color . 'cc);">' . $initials . '</div>
                                                <span class="pp-user-name">' . $fullName . '</span>
                                            </div>';
                                    ?>
                                        <tr>
                                            <td><span style="font-size:.75rem;color:var(--pp-text-muted);font-family:'DM Mono',monospace;"><?= $i++ ?></span></td>
                                            <td><?= $userCellHTML ?></td>
                                            <td><span class="pp-email-cell"><?= esc($userRank['email']) ?></span></td>
                                            <td><span class="pp-status-badge primary"><?= esc($userRank['rank_name']) ?></span></td>
                                            <td>
                                                <div class="pp-actions">
                                                    <a href="<?= base_url('userranks/edit/' . $userRank['id']) ?>" class="pp-btn-action edit" title="Edit Rank Assignment">
                                                        <i class="bi bi-pencil-fill"></i>
                                                    </a>
                                                    
                                                    <form action="<?= base_url('userranks/delete/' . $userRank['id']) ?>" method="post" data-confirm="Are you sure you want to delete this rank assignment?" data-confirm-title="Delete" data-confirm-tone="danger" data-confirm-ok="Delete" style="margin:0;">
                                                        <?= csrf_field() ?>
                                                        <button type="submit" class="pp-btn-action danger" title="Delete Rank Assignment">
                                                            <i class="bi bi-trash-fill"></i>
                                                        </button>
                                                    </form>
                                                    
                                                    <button type="button" class="pp-btn-action update" title="Upgrade Rank"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#upgradeModal"
                                                        data-user-id="<?= esc($userRank['user_id']) ?>"
                                                        data-user-name="<?= esc($userRank['first_name'] . ' ' . $userRank['last_name']) ?>"
                                                        data-current-rank="<?= esc($userRank['rank_name']) ?>">
                                                        <i class="bi bi-arrow-up-circle-fill"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div><div class="modal fade pp-modal" id="upgradeModal" tabindex="-1" aria-labelledby="upgradeModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="upgradeModalLabel">
                                <div style="width:30px;height:30px;border-radius:var(--pp-radius-xs);background:var(--pp-warning-bg);color:var(--pp-warning);display:flex;align-items:center;justify-content:center;font-size:1rem;">
                                    <i class="bi bi-arrow-up-circle-fill"></i>
                                </div>
                                Upgrade User Rank
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div style="background:#f7f8fc; border-radius:var(--pp-radius-sm); padding:16px; margin-bottom:20px; border:1px solid var(--pp-border);">
                                <p class="mb-1" style="font-size:.85rem; color:var(--pp-text-secondary);">
                                    You are upgrading the rank for <span id="userName" style="color:var(--pp-text-primary); font-weight:700;"></span>.
                                </p>
                                <p class="mb-0" style="font-size:.85rem; color:var(--pp-text-secondary);">
                                    Their current rank is <span id="currentRank" class="pp-status-badge primary" style="font-size:.7rem; margin-left:4px;"></span>.
                                </p>
                            </div>

                            <form id="upgradeForm" action="<?= base_url('userranks/updateRank') ?>" method="post">
                                <?= csrf_field() ?>
                                <input type="hidden" name="user_id" id="modalUserId">
                                
                                <div class="mb-2">
                                    <label for="newRankId" class="form-label">Select New Rank</label>
                                    <select name="rank_id" id="newRankId" class="form-select" required>
                                        <option value="">-- Choose Rank --</option>
                                        <?php if(isset($ranks)): foreach ($ranks as $rank): ?>
                                            <option value="<?= esc($rank->rank_id) ?>"><?= esc($rank->rank_name) ?></option>
                                        <?php endforeach; endif; ?>
                                    </select>
                                </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="pp-btn pp-btn-ghost" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="pp-btn pp-btn-warning">
                                <i class="bi bi-arrow-up-circle-fill"></i> Upgrade Rank
                            </button>
                        </div>
                        </form>
                    </div>
                </div>
            </div>

        </div> <?= view('layouts/adminfooter.php') ?>

    </div> </div> <?= view('layouts/offcanvas.php') ?>

<script src="<?= site_url('assets/js/vendor.min.js') ?>"></script>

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

<script src="<?= site_url('assets/js/app.js') ?>"></script>

<script>
    "use strict";
    $(document).ready(function () {
        // Initialize DataTable
        $('#userRanksTable').DataTable({
            lengthMenu: [[25, 50, 100, -1], [25, 50, 100, "All"]],
            pageLength: 25,
            responsive: true,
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
                { "orderable": false, "targets": [4] }  // Disable sorting on Actions column
            ],
            language: {
                emptyTable: "No user ranks found.",
                zeroRecords: "No matching records found."
            }
        });

        // Modal Logic
        const upgradeModal = document.getElementById('upgradeModal');
        if(upgradeModal) {
            upgradeModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const userId = button.getAttribute('data-user-id');
                const userName = button.getAttribute('data-user-name');
                const currentRank = button.getAttribute('data-current-rank');

                const modalUserId = upgradeModal.querySelector('#modalUserId');
                const modalUserName = upgradeModal.querySelector('#userName');
                const modalCurrentRank = upgradeModal.querySelector('#currentRank');

                modalUserId.value = userId;
                modalUserName.textContent = userName;
                modalCurrentRank.textContent = currentRank;
            });
        }
    });
</script>
        
</body>
</html>