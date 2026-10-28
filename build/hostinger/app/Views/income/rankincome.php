<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>My Rank Income | Nivara Grand</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured System To Generate Earnings" name="description" />
    <meta content="iMolecule" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <?= view('layouts/_favicon') ?>

    <link href="<?= base_url('assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/datatables.net-select-bs4/css/select.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/select2/css/select2.min.css') ?>" rel="stylesheet" type="text/css" />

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

        #rankIncomeTable { width: 100% !important; border-collapse: separate !important; border-spacing: 0 !important; font-size: .875rem; }
        #rankIncomeTable thead tr th { background: #f7f8fc !important; color: var(--pp-text-secondary) !important; font-size: .7rem !important; font-weight: 600 !important; text-transform: uppercase !important; letter-spacing: .07em !important; padding: 13px 16px !important; border: none !important; border-bottom: 2px solid var(--pp-border) !important; white-space: nowrap; }
        #rankIncomeTable tbody tr { transition: background .15s; }
        #rankIncomeTable tbody tr:hover td { background: #f7f9ff !important; }
        #rankIncomeTable tbody tr td { padding: 13px 16px !important; border: none !important; border-bottom: 1px solid var(--pp-border) !important; color: var(--pp-text-primary); vertical-align: middle; }
        #rankIncomeTable tbody tr:last-child td { border-bottom: none !important; }
        
        /* Highlighting for Qualified rows */
        #rankIncomeTable tbody tr.row-qualified td { background: #fafcff; }
        #rankIncomeTable tbody tr.row-qualified:hover td { background: #f0f6ff !important; }
        /* The member's current rank */
        #rankIncomeTable tbody tr.row-current td { background: #fdeee9 !important; font-weight: 700; }
        #rankIncomeTable tbody tr.row-current td:first-child { box-shadow: inset 4px 0 0 #333333; }

        .pp-user-name { font-weight: 700; color: var(--pp-text-primary); font-size: .9rem; }
        .pp-mobile-mono { font-size: .82rem; color: var(--pp-text-primary); font-family: 'DM Mono', monospace; font-weight: 500; }
        
        .pp-reward-img { height: 44px; width: auto; max-width: 120px; border-radius: var(--pp-radius-xs); border: 1px solid var(--pp-border); background: #fff; padding: 2px; object-fit: contain; }

        /* Project segmented control — sits in the card header, one project per segment */
        .pp-seg { display: inline-flex; align-items: center; gap: 2px; background: var(--pp-bg); border: 1px solid var(--pp-border); border-radius: var(--pp-radius-sm); padding: 3px; flex-wrap: wrap; }
        .pp-seg-btn { display: inline-flex; align-items: center; gap: 7px; font-family: 'DM Sans', sans-serif; font-size: .78rem; font-weight: 600; line-height: 1; color: var(--pp-text-secondary); background: transparent; border: 0; border-radius: var(--pp-radius-xs); padding: 8px 13px; cursor: pointer; transition: color .15s, background .15s, box-shadow .15s; white-space: nowrap; }
        .pp-seg-btn:hover { color: var(--pp-text-primary); }
        .pp-seg-btn.is-active { background: var(--pp-surface); color: var(--pp-accent); box-shadow: var(--pp-shadow-sm); }
        .pp-seg-count { font-family: 'DM Mono', monospace; font-size: .68rem; font-weight: 500; color: var(--pp-text-muted); }
        .pp-seg-btn.is-active .pp-seg-count { color: var(--pp-accent); opacity: .75; }
        .pp-seg-btn:focus-visible { outline: 2px solid var(--pp-accent); outline-offset: 1px; }
        @media (max-width: 575.98px) { .pp-seg { width: 100%; } .pp-seg-btn { flex: 1; justify-content: center; } }

        .pp-status-badge { display: inline-flex; align-items: center; gap: 5px; font-size: .72rem; font-weight: 600; padding: 5px 12px; border-radius: 20px; white-space: nowrap; }
        .pp-status-badge.success  { background: var(--pp-success-bg); color: var(--pp-success); }
        .pp-status-badge.warning  { background: var(--pp-warning-bg); color: var(--pp-warning); }
        
        /* Locked Banner */
        .pp-locked-banner { text-align: center; padding: 60px 20px; background: var(--pp-surface); border: 1px solid var(--pp-border); border-radius: var(--pp-radius); box-shadow: var(--pp-shadow-sm); }
        .pp-locked-banner i { font-size: 3rem; color: var(--pp-text-muted); opacity: .5; margin-bottom: 16px; display: block; }
        .pp-locked-banner h5 { font-size: 1.1rem; font-weight: 700; color: var(--pp-text-primary); margin-bottom: 8px; }
        .pp-locked-banner p { font-size: .85rem; color: var(--pp-text-secondary); margin: 0; }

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

        #rankIncomeTable_wrapper { border-radius: 0 0 var(--pp-radius) var(--pp-radius); }
        /* Admin rank table — same styling as user table */
        #adminRankTable { width: 100% !important; border-collapse: separate !important; border-spacing: 0 !important; font-size: .875rem; }
        #adminRankTable thead tr th { background: #f7f8fc !important; color: var(--pp-text-secondary) !important; font-size: .7rem !important; font-weight: 600 !important; text-transform: uppercase !important; letter-spacing: .07em !important; padding: 13px 16px !important; border: none !important; border-bottom: 2px solid var(--pp-border) !important; white-space: nowrap; }
        #adminRankTable tbody tr { transition: background .15s; }
        #adminRankTable tbody tr:hover td { background: #f7f9ff !important; }
        #adminRankTable tbody tr td { padding: 13px 16px !important; border: none !important; border-bottom: 1px solid var(--pp-border) !important; color: var(--pp-text-primary); vertical-align: middle; }
        #adminRankTable tbody tr:last-child td { border-bottom: none !important; }
        #adminRankTable tbody tr.row-qualified td { background: #fafcff; }
        #adminRankTable tbody tr.row-qualified:hover td { background: #f0f6ff !important; }
        #adminRankTable_wrapper { border-radius: 0 0 var(--pp-radius) var(--pp-radius); }
        .pp-dt-toolbar,
        .pp-dt-toolbar-admin { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; padding: 14px 20px; border-bottom: 1px solid var(--pp-border); background: #fafbfd; }
        .pp-dt-toolbar-left, .pp-dt-toolbar-admin-left  { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .pp-dt-toolbar-right, .pp-dt-toolbar-admin-right { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
        .pp-dt-toolbar .dataTables_length,
        .pp-dt-toolbar-admin .dataTables_length { margin: 0; }
        .pp-dt-toolbar .dataTables_length label,
        .pp-dt-toolbar-admin .dataTables_length label { display: flex; align-items: center; gap: 6px; font-size: .8rem; color: var(--pp-text-secondary); margin: 0; white-space: nowrap; }
        .pp-dt-toolbar .dataTables_filter,
        .pp-dt-toolbar-admin .dataTables_filter { margin: 0; }
        .pp-dt-toolbar .dataTables_filter label,
        .pp-dt-toolbar-admin .dataTables_filter label { display: flex; align-items: center; gap: 6px; font-size: .8rem; color: var(--pp-text-secondary); margin: 0; }
        .pp-dt-footer,
        .pp-dt-footer-admin { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; padding: 12px 20px; border-top: 1px solid var(--pp-border); background: #fafbfd; border-radius: 0 0 var(--pp-radius) var(--pp-radius); }
        .pp-dt-footer .dataTables_info,
        .pp-dt-footer-admin .dataTables_info { font-size: .8rem; color: var(--pp-text-muted); margin: 0; }
        .pp-dt-footer .dataTables_paginate,
        .pp-dt-footer-admin .dataTables_paginate { margin: 0; }
        .dataTables_wrapper > .row { display: none !important; }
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
                        <h1>My Rank Income</h1>
                        <div class="pp-breadcrumb">
                            <a href="javascript:void(0);">ANGC Infra</a>
                            <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                            <a href="javascript:void(0);">Pages</a>
                            <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                            <span>Rank Income</span>
                        </div>
                    </div>
                </div>
                
                <?php 
                    $uv = esc(session()->get('verified'));
                    $uarray = [3,6,7,8,9];
                    
                    if (in_array($uv, $uarray)) { ?>
                        
                        <div class="pp-card">
                            <div class="pp-card-header">
                                <div class="pp-card-title">
                                    <div class="pp-card-title-icon"><i class="bi bi-star-fill"></i></div>
                                    Rank Progression
                                </div>
                                <div style="font-size:.8rem; color:var(--pp-text-muted);">
                                    Your current rank is highlighted below.
                                    <?php if (!empty($ladderName)): ?>
                                        Ladder shown: <strong><?= esc($ladderName) ?></strong>.
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="pp-card-body">
                                <?= csrf_field() ?>
                                <table id="rankIncomeTable" class="table table-responsive" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Rank ID</th>
                                            <th>Rank Name</th>
                                            <th>Rank %</th>
                                            <th>Rank INR Value</th>
                                            <!-- <th>Rewards</th>
                                            <th>Pic</th> -->
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $volume = session()->get('total_volume');

                                        // Logged-in user's currently achieved rank percentage — decides
                                        // whether ranks above 14.5% are visible to them.
                                        // Current rank LEVEL (a percentage) read from the database by the controller.
                                        // Levels are global across projects, so progress is judged by percentage, not by
                                        // which project's rank row an upgrade happened to be filed against.
                                        $userRankValue = (float) ($currentRankValue ?? 0);
                                        if ($userRankValue <= 0 && isset($ranks)) {                 // fallback: login-time rank
                                            $userRankId = (int) session()->get('rank_id');
                                            foreach ($ranks as $r) {
                                                if ((int) $r->rank_id === $userRankId) { $userRankValue = (float) $r->rank_value; break; }
                                            }
                                        }
                                        $userAbove145 = ($userRankValue > 14.5);

                                        // Sort the rank ladder by rank percentage (rank_value), ascending.
                                        $sortedRanks = isset($ranks) ? (is_array($ranks) ? $ranks : (array) $ranks) : [];
                                        usort($sortedRanks, fn($a, $b) => (float) $a->rank_value <=> (float) $b->rank_value);

                                        $sno = 0;   // generated Rank ID (serial), 1 … N over visible rows
                                        foreach ($sortedRanks as $rank) {
                                            $pct = (float) $rank->rank_value;

                                            // Hide ranks above 14.5% unless the user has achieved a rank
                                            // above that threshold.
                                            if ($pct > 14.5 && !$userAbove145) {
                                                continue;
                                            }

                                            $sno++;

                                            // Status Logic — by rank level: the member's current level is "Current rank",
                                            // every level below it is "Qualified", the rest are "Up-Coming".
                                            $isCurrent   = $userRankValue > 0 && abs($pct - $userRankValue) < 0.0001;
                                            $isQualified = $isCurrent
                                                || ($userRankValue > 0 && $pct < $userRankValue)
                                                || ($rank->upgrade_mode == 'Auto' || $rank->rank_id == '1');
                                            $rowClass   = $isCurrent ? 'row-qualified row-current' : ($isQualified ? 'row-qualified' : '');
                                            $statusText = $isCurrent ? 'Current rank' : ($isQualified ? 'Qualified' : 'Up-Coming');
                                            $badgeClass = $isQualified ? 'success' : 'warning';
                                            $icon       = $isQualified ? '<i class="bi bi-check-circle-fill"></i> ' : '<i class="bi bi-hourglass-split"></i> ';

                                            echo '<tr class="' . $rowClass . '">';

                                            // Rank ID = generated serial number (1 … N), in percentage order
                                            echo '<td data-order="' . $sno . '"><span style="font-size:.75rem;color:var(--pp-text-muted);font-family:\'DM Mono\',monospace;">#' . $sno . '</span></td>';

                                            echo '<td><span class="pp-user-name">' . htmlspecialchars($rank->rank_name) . '</span></td>';

                                            // Rank percentage
                                            echo '<td data-order="' . htmlspecialchars($rank->rank_value) . '"><span class="pp-mobile-mono">' . number_format($pct, 2) . '%</span></td>';

                                            // Rank INR Value (threshold in ₹)
                                            // A rank already reached shows its status instead of the target amount (sorting still uses the amount).
                                            echo '<td data-order="' . htmlspecialchars((string)($rank->rank_inr_value ?? 0)) . '">'
                                                . ($isQualified
                                                    ? '<span class="pp-status-badge success"><i class="bi bi-check-circle-fill"></i> ' . $statusText . '</span>'
                                                    : '<span class="pp-mobile-mono">&#8377; ' . number_format((float)($rank->rank_inr_value ?? 0)) . '</span>')
                                                . '</td>';

                                            //echo '<td><span style="font-size:.85rem; color:var(--pp-text-secondary);">' . htmlspecialchars($rank->rewards) . '</span></td>';
                                            //echo '<td><img src="' . site_url(htmlspecialchars($rank->reward_pic)) . '" alt="Reward Image" class="pp-reward-img"></td>';
                                            echo '<td><span class="pp-status-badge ' . $badgeClass . '">' . $icon . $statusText . '</span></td>';
                                            echo '</tr>';
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                <?php } else if ($uv == 4) { ?>

                        <?php
                            // Rank upgrades span every project's ladder, and the ladders are
                            // near-identical — "Consultant 6%" exists in both. Segment by
                            // project so a run of upgrades reads unambiguously.
                            $adminProjects = $projectList ?? [];
                            $adminCounts   = [];
                            foreach ($ranks ?? [] as $r) {
                                $pid = (int) ($r->project_id ?? 0);
                                $adminCounts[$pid] = ($adminCounts[$pid] ?? 0) + 1;
                            }
                        ?>
                        <div class="pp-card">
                            <div class="pp-card-header">
                                <div>
                                    <div class="pp-card-title">
                                        <div class="pp-card-title-icon"><i class="bi bi-trophy-fill"></i></div>
                                        All Users — Rank Achievements
                                    </div>
                                    <div style="font-size:.8rem; color:var(--pp-text-muted); margin-top:4px;">
                                        Complete history of rank upgrades across all members.
                                    </div>
                                </div>
                                <?php if (count($adminProjects) > 1): ?>
                                <div class="pp-seg" role="tablist" aria-label="Filter rank upgrades by project">
                                    <button type="button" class="pp-seg-btn is-active" data-project="all" role="tab" aria-selected="true">
                                        All <span class="pp-seg-count"><?= count($ranks ?? []) ?></span>
                                    </button>
                                    <?php foreach ($adminProjects as $p): ?>
                                        <button type="button" class="pp-seg-btn" data-project="<?= (int) $p['id'] ?>" role="tab" aria-selected="false">
                                            <?= esc($p['project_name']) ?>
                                            <span class="pp-seg-count"><?= (int) ($adminCounts[(int) $p['id']] ?? 0) ?></span>
                                        </button>
                                    <?php endforeach; ?>
                                </div>
                                <?php endif; ?>
                            </div>
                            <div class="pp-card-body">
                                <?= csrf_field() ?>
                                <table id="adminRankTable" class="table table-responsive" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>User</th>
                                            <th>Project</th>
                                            <th>Rank ID</th>
                                            <th>Rank Name</th>
                                            <th>Rank Value</th>
                                            <th>Rank INR Value</th>
                                            <!-- <th>Rewards</th>
                                            <th>Pic</th> -->
                                            <th>Mode</th>
                                            <th>Upgraded On</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (isset($ranks) && !empty($ranks)) {
                                            $sno = 1;
                                            foreach ($ranks as $rank) {
                                                $isQualified = ($rank->upgrade_mode == 'Auto' || $rank->rank_id == '1');
                                                $rowClass    = $isQualified ? 'row-qualified' : '';
                                                $statusText  = $isQualified ? 'Qualified' : 'Up-Coming';
                                                $badgeClass  = $isQualified ? 'success' : 'warning';
                                                $icon        = $isQualified
                                                    ? '<i class="bi bi-check-circle-fill"></i> '
                                                    : '<i class="bi bi-hourglass-split"></i> ';

                                                $modeClass = $rank->upgrade_mode == 'Auto'
                                                    ? 'background:#e8faf4;color:#43a88f;'
                                                    : 'background:#eef1fd;color:#f45d3d;';

                                                $upgradedAt = !empty($rank->upgraded_at)
                                                    ? date('d M Y', strtotime($rank->upgraded_at))
                                                    : '—';

                                                echo '<tr class="' . $rowClass . '" data-project-id="' . (int) ($rank->project_id ?? 0) . '">';
                                                echo '<td><span style="font-size:.75rem;color:var(--pp-text-muted);font-family:monospace;">' . $sno++ . '</span></td>';
                                                echo '<td>';
                                                echo   '<span class="pp-user-name">' . htmlspecialchars($rank->first_name . ' ' . $rank->last_name) . '</span>';
                                                echo   '<br><span style="font-size:.75rem;color:var(--pp-text-muted);">ID #' . htmlspecialchars($rank->user_id) . '</span>';
                                                echo '</td>';
                                                echo '<td><span style="font-size:.82rem;color:var(--pp-text-secondary);">' . htmlspecialchars($rank->project_name ?? '—') . '</span></td>';
                                                echo '<td data-order="' . htmlspecialchars($rank->rank_id) . '"><span style="font-size:.75rem;color:var(--pp-text-muted);font-family:monospace;">#' . htmlspecialchars($rank->rank_id) . '</span></td>';
                                                echo '<td><span class="pp-user-name">' . htmlspecialchars($rank->rank_name) . '</span></td>';
                                                echo '<td data-order="' . htmlspecialchars($rank->rank_value) . '"><span class="pp-mobile-mono">' . htmlspecialchars($rank->rank_value) . '</span></td>';
                                                echo '<td data-order="' . htmlspecialchars((string)($rank->rank_inr_value ?? 0)) . '"><span class="pp-mobile-mono">&#8377; ' . number_format((float)($rank->rank_inr_value ?? 0)) . '</span></td>';
                                                // echo '<td><span style="font-size:.85rem;color:var(--pp-text-secondary);">' . htmlspecialchars($rank->rewards) . '</span></td>';
                                                // echo '<td><img src="' . site_url(htmlspecialchars($rank->reward_pic)) . '" alt="Reward" class="pp-reward-img"></td>';
                                                echo '<td><span style="font-size:.72rem;font-weight:600;padding:4px 10px;border-radius:20px;' . $modeClass . '">' . htmlspecialchars($rank->upgrade_mode) . '</span></td>';
                                                echo '<td data-order="' . htmlspecialchars($rank->upgraded_at ?? '') . '"><span style="font-size:.82rem;color:var(--pp-text-secondary);">' . $upgradedAt . '</span></td>';
                                                echo '<td><span class="pp-status-badge ' . $badgeClass . '">' . $icon . $statusText . '</span></td>';
                                                echo '</tr>';
                                            } 
                                        } else {
                                            echo '<tr><td colspan="10" style="text-align:center;padding:40px;color:var(--pp-text-muted);">No rank upgrade records found.</td></tr>';
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                <?php } else { ?>
                    
                    <div class="pp-locked-banner">
                        <i class="bi bi-shield-lock"></i>
                        <h5>Account Not Yet Verified</h5>
                        <p>Rank income details are available once your account has been verified and activated.</p>
                    </div>

                <?php } ?> 

            </div> </div> <?= view('layouts/footer.php') ?>

    </div> </div> <?= view('layouts/offcanvas.php') ?>

<script src="<?= site_url('assets/js/vendor.min.js') ?>"></script>

<script src="<?= site_url('assets/libs/select2/js/select2.min.js') ?>"></script>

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

<script src="<?= site_url('assets/js/app.js?v=20261026') ?>"></script>

<script>
    "use strict";

    // Which project's upgrades are on screen; "all" shows every project.
    var adminRankProject = 'all';

    $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
        if (settings.nTable.id !== 'adminRankTable' || adminRankProject === 'all') {
            return true;
        }
        var row = settings.aoData[dataIndex].nTr;
        return row && String(row.getAttribute('data-project-id')) === String(adminRankProject);
    });

    $(document).ready(function () {

        // User rank table (uv in [3,6,7,8,9])
        if ($('#rankIncomeTable').length) {
            $('#rankIncomeTable').DataTable({
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
                pageLength: 25,
                responsive: true,
                processing: true,
                order: [[2, 'asc']],   // sort by Rank %
                dom: '<"pp-dt-toolbar"<"pp-dt-toolbar-left"Bl><"pp-dt-toolbar-right"f>>rt<"pp-dt-footer"<"pp-dt-footer-info"i><"pp-dt-footer-paging"p>>',
                buttons: [
                    { extend: 'print', text: '<i class="bi bi-printer me-1"></i> Print', className: 'dt-button' }
                ],
                columnDefs: [{ orderable: false, targets: [4] }],
                language: {
                    emptyTable: "No rank progression data available.",
                    zeroRecords: "No matching ranks found."
                }
            });
        }

        // Admin — all users rank table (uv == 4)
        if ($('#adminRankTable').length) {
            var adminRankTable = $('#adminRankTable').DataTable({
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
                pageLength: 25,
                responsive: true,
                processing: true,
                // Column 8 = Upgraded On. Indices are +1 from the original layout
                // because the Project column was inserted at index 2.
                order: [[8, 'desc']],
                dom: '<"pp-dt-toolbar-admin"<"pp-dt-toolbar-admin-left"Bl><"pp-dt-toolbar-admin-right"f>>rt<"pp-dt-footer-admin"<"pp-dt-footer-admin-info"i><"pp-dt-footer-admin-paging"p>>',
                buttons: [
                    { extend: 'excel', text: '<i class="bi bi-file-earmark-spreadsheet me-1"></i> Excel', className: 'dt-button' },
                    { extend: 'print', text: '<i class="bi bi-printer me-1"></i> Print', className: 'dt-button' }
                ],
                columnDefs: [{ orderable: false, targets: [9] }],  // Status
                language: {
                    emptyTable: "No rank upgrade records found.",
                    zeroRecords: "No matching records found."
                }
            });

            // Project segments. Filters on the project id stamped on each <tr>
            // rather than the column text, so projects sharing a word in their
            // name cannot false-match. Selecting one project hides the now
            // redundant Project column.
            $('.pp-seg-btn').on('click', function () {
                var $tab = $(this);
                adminRankProject = String($tab.data('project'));

                $('.pp-seg-btn').removeClass('is-active').attr('aria-selected', 'false');
                $tab.addClass('is-active').attr('aria-selected', 'true');

                adminRankTable.column(2).visible(adminRankProject === 'all', false);
                adminRankTable.draw();
            });
        }

        // Initialize Custom Select plugin
        $('[data-plugin="customselect"]').select2();
    });
</script>

</body>
</html>