<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Pending Withdrawals | Nivara Grand</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <?= view('layouts/_favicon') ?>
    <link href="<?= base_url('assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/datatables.net-select-bs4/css/select.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/icons.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/app.min.css') ?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
    <script src="<?= base_url('assets/js/config.js?v=20261026') ?>"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root{--wd-bg:#f0f2f8;--wd-card:#ffffff;--wd-border:#e4e8f0;--wd-text:#1a1f36;--wd-muted:#6b7280;--wd-accent:#333333;--wd-accent-soft:#fdeee9;--wd-green:#43a88f;--wd-green-soft:#e7f6f1;--wd-amber:#e2b84d;--wd-amber-soft:#fbf3dd;--wd-red:#dd5c7a;--wd-red-soft:#fdecf0;--wd-blue:#f45d3d;--wd-blue-soft:#fbd5cb;--wd-shadow:0 4px 16px rgba(0,0,0,.08);--wd-shadow-lg:0 12px 40px rgba(0,0,0,.12);--wd-radius:14px;--wd-radius-sm:8px;}
        .content-page{background:var(--wd-bg)!important;}.content{padding:0!important;}
        .wd-hero{padding:32px 32px 80px;position:relative;overflow:hidden;background:linear-gradient(135deg,#1e1b4b 0%,#312e81 55%,#d94a2b 100%);}
        .wd-hero::before{content:'';position:absolute;inset:0;background:url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/svg%3E");}
        .wd-hero-content{position:relative;z-index:1;}
        .wd-breadcrumb{display:flex;align-items:center;gap:6px;font-size:12px;color:rgba(255,255,255,.5);margin-bottom:12px;font-family:'DM Sans',sans-serif;}
        .wd-breadcrumb a{color:rgba(255,255,255,.65);text-decoration:none;}.wd-breadcrumb a:hover{color:#fff;}
        .wd-hero-title{font-family:'DM Sans',sans-serif;font-size:26px;font-weight:700;color:#fff;margin:0 0 4px;letter-spacing:-.4px;}
        .wd-hero-sub{font-family:'DM Sans',sans-serif;font-size:13px;color:rgba(255,255,255,.55);margin:0;}
        .wd-stats-row{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-top:-52px;position:relative;z-index:10;padding:0 32px;}
        @media(max-width:1100px){.wd-stats-row{grid-template-columns:repeat(2,1fr);}}
        @media(max-width:640px){.wd-stats-row{grid-template-columns:1fr;}}
        .wd-stat{background:var(--wd-card);border-radius:var(--wd-radius);padding:20px 22px;box-shadow:var(--wd-shadow);display:flex;align-items:center;gap:14px;transition:transform .2s,box-shadow .2s;font-family:'DM Sans',sans-serif;}
        .wd-stat:hover{transform:translateY(-2px);box-shadow:var(--wd-shadow-lg);}
        .wd-stat-icon{width:46px;height:46px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;}
        .wd-stat-icon.indigo{background:var(--wd-accent-soft);color:var(--wd-accent);}
        .wd-stat-icon.amber{background:var(--wd-amber-soft);color:var(--wd-amber);}
        .wd-stat-icon.blue{background:var(--wd-blue-soft);color:var(--wd-blue);}
        .wd-stat-icon.green{background:var(--wd-green-soft);color:var(--wd-green);}
        .wd-stat-label{font-size:11px;font-weight:600;color:var(--wd-muted);text-transform:uppercase;letter-spacing:.6px;margin-bottom:3px;}
        .wd-stat-value{font-family:'DM Mono',monospace;font-size:20px;font-weight:500;color:var(--wd-text);line-height:1;}
        .wd-stat-value small{font-size:13px;font-weight:400;color:var(--wd-muted);font-family:'DM Sans',sans-serif;}
        .wd-body{padding:28px 32px 48px;}
        .wd-card{background:var(--wd-card);border-radius:var(--wd-radius);box-shadow:var(--wd-shadow);overflow:hidden;}
        .wd-card-header{padding:20px 24px 16px;border-bottom:1px solid var(--wd-border);display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;}
        .wd-card-title{font-family:'DM Sans',sans-serif;font-size:15px;font-weight:700;color:var(--wd-text);margin:0;display:flex;align-items:center;gap:8px;}
        .wd-card-title i{color:var(--wd-accent);}
        #withdrawaltable_wrapper .dataTables_filter input{border:1.5px solid var(--wd-border);border-radius:var(--wd-radius-sm);padding:7px 12px;font-size:13px;font-family:'DM Sans',sans-serif;outline:none;transition:border-color .2s;}
        #withdrawaltable_wrapper .dataTables_filter input:focus{border-color:var(--wd-accent);box-shadow:0 0 0 3px rgba(51,51,51,.1);}
        #withdrawaltable_wrapper .dataTables_length select{border:1.5px solid var(--wd-border);border-radius:var(--wd-radius-sm);padding:6px 10px;font-size:13px;font-family:'DM Sans',sans-serif;}
        #withdrawaltable_wrapper .dataTables_info,#withdrawaltable_wrapper .dataTables_length,#withdrawaltable_wrapper .dataTables_filter{font-size:12.5px;color:var(--wd-muted);font-family:'DM Sans',sans-serif;padding:14px 24px;}
        #withdrawaltable_wrapper .dataTables_paginate{padding:12px 24px;}
        #withdrawaltable_wrapper .paginate_button{border-radius:6px!important;font-size:12.5px!important;font-family:'DM Sans',sans-serif!important;}
        #withdrawaltable_wrapper .paginate_button.current,#withdrawaltable_wrapper .paginate_button.current:hover{background:var(--wd-accent)!important;border-color:var(--wd-accent)!important;color:#fff!important;}
        #withdrawaltable{font-family:'DM Sans',sans-serif;font-size:13px;border-collapse:separate;border-spacing:0;width:100%!important;}
        #withdrawaltable thead tr th{background:#f8f9fc;color:var(--wd-muted);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.6px;padding:12px 16px;border-bottom:1.5px solid var(--wd-border);border-top:none;white-space:nowrap;}
        #withdrawaltable tbody tr{transition:background .15s;}
        #withdrawaltable tbody tr:hover{background:#f8f9ff!important;}
        #withdrawaltable tbody td{padding:13px 16px;border-bottom:1px solid var(--wd-border);vertical-align:middle;color:var(--wd-text);}
        #withdrawaltable tbody tr:last-child td{border-bottom:none;}
        .user-name{font-weight:600;color:var(--wd-text);font-size:13px;display:block;}
        .user-email{font-size:11.5px;color:var(--wd-muted);}
        .amt{font-family:'DM Mono',monospace;font-size:13px;font-weight:500;}.amt .sym{font-size:11px;color:var(--wd-muted);margin-right:1px;}
        .date-text{font-size:12.5px;color:var(--wd-muted);white-space:nowrap;}
        .actions-cell{display:flex;gap:6px;flex-wrap:wrap;align-items:center;}
        .btn-approve{display:inline-flex;align-items:center;gap:5px;font-size:11.5px;font-weight:600;padding:6px 14px;border-radius:7px;border:1.5px solid #f0dba3;background:var(--wd-amber-soft);color:#8a6414;cursor:pointer;transition:all .18s;white-space:nowrap;text-decoration:none;}
        .btn-approve:hover{background:var(--wd-amber);color:#fff;border-color:var(--wd-amber);}
        .btn-download{display:inline-flex;align-items:center;gap:5px;font-size:11.5px;font-weight:600;padding:6px 14px;border-radius:7px;border:1.5px solid #fbd5cb;background:var(--wd-accent-soft);color:var(--wd-accent);cursor:pointer;transition:all .18s;white-space:nowrap;text-decoration:none;}
        .btn-download:hover{background:var(--wd-accent);color:#fff;border-color:var(--wd-accent);}
        /* Modal */
        #adminProcessModal .modal-content{border:none;border-radius:18px;overflow:hidden;box-shadow:var(--wd-shadow-lg);font-family:'DM Sans',sans-serif;}
        #adminProcessModal .modal-header{background:linear-gradient(135deg,#1e1b4b,#d94a2b);padding:20px 24px;border:none;}
        #adminProcessModal .modal-title{color:#fff;font-size:16px;font-weight:700;display:flex;align-items:center;gap:8px;}
        #adminProcessModal .modal-body{padding:0;}
        .modal-info-strip{display:flex;flex-wrap:wrap;gap:0;border-bottom:1px solid var(--wd-border);}
        .modal-info-cell{flex:1;min-width:140px;padding:16px 20px;border-right:1px solid var(--wd-border);}
        .modal-info-cell:last-child{border-right:none;}
        .modal-info-key{font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:var(--wd-muted);margin-bottom:4px;}
        .modal-info-val{font-size:15px;font-weight:700;color:var(--wd-text);font-family:'DM Mono',monospace;}
        .modal-info-val.accent{color:var(--wd-accent);}
        .modal-info-sub{font-size:11.5px;color:var(--wd-muted);margin-top:2px;}
        .modal-scroll-body{padding:24px;max-height:60vh;overflow-y:auto;}
        .income-item{display:flex;justify-content:space-between;align-items:center;padding:12px 0;border-bottom:1px solid var(--wd-border);gap:12px;}
        .income-item:last-child{border-bottom:none;}
        .income-type-badge{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;background:var(--wd-accent-soft);color:var(--wd-accent);padding:3px 8px;border-radius:20px;}
        .income-user{font-size:13px;font-weight:600;color:var(--wd-text);margin-left:6px;}
        .income-meta{font-size:11.5px;color:var(--wd-muted);margin-top:3px;}
        .income-amt{font-family:'DM Mono',monospace;font-size:14px;font-weight:700;color:#1f7a64;white-space:nowrap;}
        .cn-callout{background:#fbf3dd;border:1.5px solid #f0dba3;border-radius:10px;padding:16px 18px;margin-bottom:18px;}
        .cn-callout-title{font-size:13px;font-weight:700;color:#8a6414;margin-bottom:4px;display:flex;align-items:center;gap:6px;}
        .cn-callout-body{font-size:12px;color:#8a6414;margin-bottom:10px;}
        .wd-form-label{font-size:12px;font-weight:700;color:var(--wd-muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px;display:block;}
        .wd-form-control{width:100%;border:1.5px solid var(--wd-border);border-radius:var(--wd-radius-sm);padding:10px 14px;font-size:13.5px;font-family:'DM Sans',sans-serif;color:var(--wd-text);background:#fff;transition:border-color .2s;outline:none;}
        .wd-form-control:focus{border-color:var(--wd-accent);box-shadow:0 0 0 3px rgba(51,51,51,.1);}
        .wd-form-control.danger:focus{border-color:var(--wd-red);box-shadow:0 0 0 3px rgba(221,92,122,.1);}
        select.wd-form-control{appearance:auto;}
        .section-divider{border:none;border-top:1px solid var(--wd-border);margin:4px 0 18px;}
        .reject-callout{background:#fdecf0;border:1.5px solid #f6c3cf;border-radius:10px;padding:14px 16px;}
        .part-callout{background:#fdeee9;border:1.5px solid #fbd5cb;border-radius:10px;padding:14px 16px;}
        .modal-action-footer{padding:16px 24px;border-top:1px solid var(--wd-border);display:flex;gap:10px;justify-content:flex-end;background:#fff;}
        .btn-modal-close{padding:10px 20px;border-radius:8px;border:1.5px solid var(--wd-border);background:#fff;color:var(--wd-muted);font-size:13.5px;font-weight:600;font-family:'DM Sans',sans-serif;cursor:pointer;transition:all .15s;}
        .btn-modal-close:hover{background:#f1f5f9;}
        .btn-modal-submit{padding:10px 24px;border-radius:8px;border:none;font-size:13.5px;font-weight:700;font-family:'DM Sans',sans-serif;cursor:pointer;transition:all .15s;background:var(--wd-text);color:#fff;}
        .btn-modal-submit:hover{background:#374151;}
        @media(max-width:768px){.wd-hero{padding:24px 16px 72px;}.wd-stats-row{padding:0 16px;}.wd-body{padding:24px 16px 40px;}.modal-info-strip{flex-direction:column;}.modal-info-cell{border-right:none;border-bottom:1px solid var(--wd-border);}}

        html body #withdrawaltable_wrapper .wd-table-toolbar { display:flex; flex-wrap:nowrap; align-items:center; justify-content:space-between; gap:12px; padding:14px 16px; }
        html body #withdrawaltable_wrapper .wd-table-toolbar .dataTables_length,
        html body #withdrawaltable_wrapper .wd-table-toolbar .dataTables_filter { float:none !important; padding:0 !important; margin:0 !important; }
        html body #withdrawaltable_wrapper .wd-table-toolbar .dataTables_length { flex:0 0 auto; }
        html body #withdrawaltable_wrapper .wd-table-toolbar .dataTables_filter { flex:0 1 220px; min-width:0; }
        html body #withdrawaltable_wrapper .wd-table-toolbar label { display:flex !important; align-items:center; gap:6px; margin:0; white-space:nowrap; }
        html body #withdrawaltable_wrapper .wd-table-toolbar .dataTables_filter label { width:100%; }
        html body #withdrawaltable_wrapper .wd-table-toolbar .dataTables_filter input { width:100% !important; min-width:0; max-width:none !important; margin:0 !important; box-sizing:border-box; }
        @media(max-width:480px) {
            html body #withdrawaltable_wrapper .wd-table-toolbar { gap:8px; padding:12px 8px; }
            html body #withdrawaltable_wrapper .wd-table-toolbar label { font-size:11px; gap:4px; }
            html body #withdrawaltable_wrapper .wd-table-toolbar .dataTables_length select { width:48px !important; min-width:48px; padding:6px 4px !important; margin:0; }
            html body #withdrawaltable_wrapper .wd-table-toolbar .dataTables_filter input { padding:7px 8px; font-size:11px; }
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
                $isAdmin     = (esc(session()->get('role_name')) == 'Admin');
                $totalCount  = count($withdrawals);
                $totalAmt    = array_sum(array_column($withdrawals, 'amount_requested'));
                $totalAvail  = array_sum(array_column($withdrawals, 'amount_available'));
            ?>

            <!-- HERO -->
            <div class="wd-hero">
                <div class="wd-hero-content">
                    <div class="wd-breadcrumb">
                        <a href="#">ANGC Infra</a><span>/</span><a href="#">Withdrawals</a><span>/</span><span>Pending</span>
                    </div>
                    <h1 class="wd-hero-title">Pending Withdrawals</h1>
                    <p class="wd-hero-sub">Requests awaiting review and approval</p>
                </div>
            </div>

            <!-- STATS -->
            <div class="wd-stats-row">
                <div class="wd-stat">
                    <div class="wd-stat-icon indigo"><i class="mdi mdi-clock-outline"></i></div>
                    <div>
                        <div class="wd-stat-label">Pending Requests</div>
                        <div class="wd-stat-value"><?= $totalCount ?></div>
                    </div>
                </div>
                <div class="wd-stat">
                    <div class="wd-stat-icon amber"><i class="mdi mdi-currency-inr"></i></div>
                    <div>
                        <div class="wd-stat-label">Total Requested</div>
                        <div class="wd-stat-value"><small>₹</small><?= number_format($totalAmt, 0) ?></div>
                    </div>
                </div>
                <div class="wd-stat">
                    <div class="wd-stat-icon green"><i class="mdi mdi-wallet-outline"></i></div>
                    <div>
                        <div class="wd-stat-label">Total Available</div>
                        <div class="wd-stat-value"><small>₹</small><?= number_format($totalAvail, 0) ?></div>
                    </div>
                </div>
                <div class="wd-stat">
                    <div class="wd-stat-icon blue"><i class="mdi mdi-account-group-outline"></i></div>
                    <div>
                        <div class="wd-stat-label">Unique Users</div>
                        <div class="wd-stat-value"><?= count(array_unique(array_column($withdrawals, 'email'))) ?></div>
                    </div>
                </div>
            </div>

            <!-- TABLE -->
            <div class="wd-body">
                <?= csrf_field() ?>
                <div class="wd-card">
                    <div class="wd-card-header">
                        <h5 class="wd-card-title"><i class="mdi mdi-clock-alert-outline"></i> Pending Withdrawal Requests</h5>
                        <span style="font-size:12px;color:var(--wd-muted);font-family:'DM Sans',sans-serif"><?= $totalCount ?> record(s)</span>
                    </div>
                    <div style="overflow-x:auto">
                        <table id="withdrawaltable" style="width:100%">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>User</th>
                                    <th>Available On Date</th>
                                    <th>Request Date</th>
                                    <th>Requested Amount</th>
                                    <?php if ($isAdmin): ?><th>Actions</th><?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $w = 1; foreach ($withdrawals as $x): ?>
                                <tr>
                                    <td><span style="font-family:'DM Mono',monospace;font-size:12px;color:var(--wd-muted)"><?= $w++ ?></span></td>
                                    <td>
                                        <span class="user-name"><?= esc($x['first_name']) ?> <?= esc($x['last_name']) ?></span>
                                        <span class="user-email"><?= esc($x['email']) ?></span>
                                    </td>
                                    <td><span class="amt"><span class="sym">₹</span><?= number_format((float)$x['amount_available'], 2) ?></span></td>
                                    <td><span class="date-text"><?= esc($x['requested_at']) ?></span></td>
                                    <td><span class="amt"><span class="sym">₹</span><?= number_format((float)$x['amount_requested'], 2) ?></span></td>
                                    <?php if ($isAdmin): ?>
                                    <td>
                                        <div class="actions-cell">
                                            <a href="javascript:void(0);" class="btn-approve action-button"
                                               data-id="<?= $x['id'] ?>" data-bi="<?= $x['amount_requested'] ?>"
                                               onclick="showPayment(this)">
                                                <i class="mdi mdi-eye-outline"></i> View &amp; Approve
                                            </a>
                                            <a href="javascript:void(0);" class="btn-download download-button"
                                               data-id="<?= $x['id'] ?>" data-bi="<?= $x['amount_requested'] ?>">
                                                <i class="mdi mdi-file-download-outline"></i> Invoice
                                            </a>
                                        </div>
                                    </td>
                                    <?php endif; ?>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- PROCESS WITHDRAWAL MODAL -->
            <div class="modal fade" id="adminProcessModal" tabindex="-1" aria-labelledby="adminProcessModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content" style="border:none;border-radius:18px;overflow:hidden;box-shadow:0 12px 40px rgba(0,0,0,.12);font-family:'DM Sans',sans-serif;">
                        <div class="modal-header" style="background:linear-gradient(135deg,#1e1b4b,#d94a2b);padding:20px 24px;border:none;">
                            <h5 class="modal-title" style="color:#fff;font-size:16px;font-weight:700;display:flex;align-items:center;gap:8px;" id="adminProcessModalLabel">
                                <i class="mdi mdi-shield-check-outline"></i> Process Withdrawal Request
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <!-- Summary strip -->
                        <div class="modal-info-strip">
                            <div class="modal-info-cell">
                                <div class="modal-info-key">Requested By</div>
                                <div class="modal-info-val accent" id="adminWithdrawalUser" style="font-size:14px">—</div>
                                <div class="modal-info-sub" id="adminWithdrawalEmail">—</div>
                            </div>
                            <div class="modal-info-cell">
                                <div class="modal-info-key">Transfer To Bank</div>
                                <div class="modal-info-val" style="font-size:13px" id="adminWithdrawalBank">—</div>
                                <div class="modal-info-sub">A/c: <strong id="adminWithdrawalAccount">—</strong> &nbsp;|&nbsp; IFSC: <strong id="adminWithdrawalIfsc">—</strong></div>
                            </div>
                            <div class="modal-info-cell" style="background:#fdeee9;">
                                <div class="modal-info-key" style="color:var(--wd-accent)">Amount Requested</div>
                                <div class="modal-info-val accent" style="font-size:22px">₹<span id="adminWithdrawalAmount">0.00</span></div>
                            </div>
                        </div>

                        <form id="adminProcessForm" method="POST" action="">
                            <?= csrf_field() ?>
                            <div class="modal-scroll-body">

                                <!-- Income records -->
                                <div style="margin-bottom:20px">
                                    <div class="wd-form-label" style="margin-bottom:10px">Income Records On-Hold</div>
                                    <div style="border:1px solid var(--wd-border);border-radius:10px;overflow:hidden;max-height:200px;overflow-y:auto;" id="adminIncomeList">
                                        <div style="padding:16px;text-align:center;color:var(--wd-muted);font-size:13px">Loading…</div>
                                    </div>
                                </div>

                                <!-- User comments -->
                                <div style="margin-bottom:18px">
                                    <label class="wd-form-label">User Comments</label>
                                    <textarea class="wd-form-control" id="adminUserComments" rows="2" readonly disabled style="background:#f8f9fc;resize:none;color:var(--wd-muted)"></textarea>
                                </div>

                                <hr class="section-divider">

                                <!-- Credit note adjustment -->
                                <div id="creditNoteDiv" style="display:none;margin-bottom:18px">
                                    <div class="cn-callout">
                                        <div class="cn-callout-title">
                                            <i class="mdi mdi-ticket-percent-outline" style="font-size:18px;color:var(--wd-amber)"></i>
                                            Active Credit Note Balance: <span style="color:var(--wd-red);font-family:'DM Mono',monospace">₹<span id="adminCreditBalance">0.00</span></span>
                                        </div>
                                        <div class="cn-callout-body">You can adjust part or all of the requested withdrawal against the user's outstanding credit notes.</div>
                                        <label class="wd-form-label">Adjust Amount (₹)</label>
                                        <input type="number" step="0.01" min="0" class="wd-form-control" id="adjust_amount" name="adjust_amount" placeholder="0.00" style="border-color:#f0dba3;">
                                    </div>
                                </div>

                                <!-- Action select -->
                                <div style="margin-bottom:16px">
                                    <label class="wd-form-label" for="adminAction">Action <span style="color:var(--wd-red)">*</span></label>
                                    <select class="wd-form-control" id="adminAction" name="action" required onchange="toggleRejectReason()">
                                        <option value="" disabled selected>Select an action…</option>
                                        <option value="approve">Approve Request (Send to Processing)</option>
                                        <option value="part_payment">Part Payment (Send to Processing)</option>
                                        <option value="reject">Reject Request &amp; Refund User</option>
                                    </select>
                                </div>

                                <!-- Reject reason -->
                                <div id="rejectReasonDiv" style="display:none;margin-bottom:16px">
                                    <div class="reject-callout">
                                        <label class="wd-form-label" style="color:var(--wd-red)">Rejection Reason <span>*</span></label>
                                        <textarea class="wd-form-control danger" id="adminComment" name="admin_comment" rows="3" placeholder="Explain why this request is being rejected…" style="border-color:#f6c3cf"></textarea>
                                    </div>
                                </div>

                                <!-- Part payment -->
                                <div id="partPaymentDiv" style="display:none;margin-bottom:16px">
                                    <div class="part-callout">
                                        <div style="font-size:13px;font-weight:700;color:#d94a2b;margin-bottom:4px;display:flex;align-items:center;gap:6px;">
                                            <i class="mdi mdi-cash-multiple" style="font-size:17px;color:var(--wd-blue)"></i> Part Payment Amount
                                        </div>
                                        <p style="font-size:12px;color:#d94a2b;margin-bottom:10px">Enter the amount being partially released. Status moves to <strong>Processing</strong> and income records are marked <strong>Part Payment</strong>.</p>
                                        <label class="wd-form-label">Amount to Release Now (₹) <span style="color:var(--wd-red)">*</span></label>
                                        <input type="number" step="0.01" min="0.01" class="wd-form-control" id="part_payment_amount" name="part_payment_amount" placeholder="0.00" style="border-color:#fbd5cb">
                                        <div style="font-size:11px;color:var(--wd-muted);margin-top:4px">Must be greater than 0 and less than the total requested amount.</div>
                                    </div>
                                </div>

                            </div><!-- modal-scroll-body -->

                            <div class="modal-action-footer">
                                <button type="button" class="btn-modal-close" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn-modal-submit">
                                    <i class="mdi mdi-check-circle-outline me-1"></i> Submit Process
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div><!-- content -->
        <?= view('layouts/adminfooter.php') ?>
    </div><!-- content-page -->
</div><!-- wrapper -->

<?= view('layouts/themesettings'); ?>
<script src="<?= base_url('assets/js/vendor.min.js') ?>"></script>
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
<script src="<?= base_url('assets/js/pages/datatables.init.js') ?>"></script>
<script src="<?= base_url('assets/js/app.js?v=20261026') ?>"></script>
<script>window.WD_FLASH = <?= json_encode(['success' => session()->getFlashdata('success'), 'error' => session()->getFlashdata('error'), 'errors' => array_values((array) (session()->getFlashdata('errors') ?? []))], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;</script>
<script src="<?= base_url('assets/js/wd-submit.js') ?>"></script>
<script>
wdAjaxForm('adminProcessForm', 'adminProcessModal', function (form) {
    // Toast colour follows the decision: a rejection is red.
    var action = (form.querySelector('[name="action"]') || {}).value;
    if (action === 'reject')       return {text: 'Withdrawal request rejected. The member has been notified and the funds restored to their balance.', type: 'danger'};
    if (action === 'part_payment') return {text: 'Part payment processed and moved to Approved Withdrawals.', type: 'success'};
    return {text: 'Withdrawal request approved and moved to Approved Withdrawals.', type: 'success'};
});
$(document).ready(function(){
    const withdrawalMobile = window.matchMedia('(max-width: 767.98px)');
    const withdrawalTable = $('#withdrawaltable').DataTable({
        dom:'<"wd-table-toolbar"lf>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        autoWidth: false,
        lengthMenu:[[5,10,25,50,100,-1],[5,10,25,50,100,"All"]],
        pageLength:withdrawalMobile.matches ? 5 : 10,
        drawCallback:function(){
            const api = this.api();
            const pagination = api.table().container().querySelector('.dataTables_paginate');
            if (pagination) pagination.classList.toggle('wd-pagination-hidden', api.page.info().pages <= 1);
        }, processing:true, responsive:false,
        language:{search:'',searchPlaceholder:'Search requests…',info:'Showing _START_–_END_ of _TOTAL_'},
    });
    withdrawalMobile.addEventListener('change', event => {
        withdrawalTable.page.len(event.matches ? 5 : 10).draw();
    });
    $(document).on('click','.download-button',function(){
        window.location.href='<?= base_url('withdrawals/generateInvoicePdf/') ?>'+$(this).data('id');
    });
});

function showPayment(element) {
    let withdrawalId = element.getAttribute('data-id');
    document.getElementById('adminIncomeList').innerHTML = '<div style="padding:16px;text-align:center;color:var(--wd-muted);font-size:13px"><span class="spinner-border spinner-border-sm me-2"></span>Loading records…</div>';
    document.getElementById('adminAction').value = '';
    toggleRejectReason();

    fetch('<?= base_url('withdrawals/getDetails/') ?>' + withdrawalId)
        .then(r => r.json())
        .then(data => {
            if (data.status === 'success') {
                document.getElementById('adminWithdrawalAmount').innerText  = parseFloat(data.withdrawal.amount_requested).toFixed(2);
                document.getElementById('adminWithdrawalUser').innerText    = data.withdrawal.first_name + ' ' + data.withdrawal.last_name;
                document.getElementById('adminWithdrawalEmail').innerText   = data.withdrawal.email;
                document.getElementById('adminWithdrawalBank').innerText    = data.withdrawal.bankname;
                document.getElementById('adminWithdrawalAccount').innerText = data.withdrawal.accountnumber;
                document.getElementById('adminWithdrawalIfsc').innerText    = data.withdrawal.bankifsc;

                let creditBalance  = parseFloat(data.withdrawal.credit_note_balance || 0);
                let withdrawalAmt  = parseFloat(data.withdrawal.amount_requested    || 0);
                let creditNoteDiv  = document.getElementById('creditNoteDiv');
                let adjustInput    = document.getElementById('adjust_amount');
                if (creditBalance > 0) {
                    creditNoteDiv.style.display = 'block';
                    document.getElementById('adminCreditBalance').innerText = creditBalance.toFixed(2);
                    adjustInput.max   = Math.min(creditBalance, withdrawalAmt).toFixed(2);
                    adjustInput.value = '';
                } else {
                    creditNoteDiv.style.display = 'none';
                    adjustInput.value = '';
                }

                document.getElementById('adminUserComments').value = data.withdrawal.comments || 'No comments provided.';

                let incomeHtml = '';
                if (data.incomes.length > 0) {
                    data.incomes.forEach(inc => {
                        let payingUser   = inc.gen_first_name ? `${inc.gen_first_name} ${inc.gen_last_name}` : 'System / Direct';
                        let paymentInfo  = '';
                        if (inc.payment_id && inc.payment_id !== '0') {
                            let pDate   = inc.payment_date ? new Date(inc.payment_date).toLocaleDateString() : 'N/A';
                            paymentInfo = `Pymt ID: <strong>${inc.payment_id}</strong> &nbsp;|&nbsp; Date: <strong>${pDate}</strong>`;
                        } else {
                            paymentInfo = `Earned on: <strong>${new Date(inc.created_at).toLocaleDateString()}</strong>`;
                        }
                        incomeHtml += `<div class="income-item" style="padding:12px 16px;">
                            <div>
                                <div style="display:flex;align-items:center;gap:0;margin-bottom:4px">
                                    <span class="income-type-badge">${inc.income_type}</span>
                                    <span class="income-user">${payingUser}</span>
                                </div>
                                <div class="income-meta"><i class="mdi mdi-information-outline me-1"></i>${paymentInfo}</div>
                            </div>
                            <span class="income-amt">+₹${parseFloat(inc.income_amount).toFixed(2)}</span>
                        </div>`;
                    });
                } else {
                    incomeHtml = '<div style="padding:16px;text-align:center;color:var(--wd-muted);font-size:13px">No specific records attached.</div>';
                }
                document.getElementById('adminIncomeList').innerHTML = incomeHtml;

                document.getElementById('adminProcessForm').setAttribute('action', '<?= base_url('withdrawals/processRequest/') ?>' + withdrawalId);   // setAttribute: a field named "action" shadows form.action
                new bootstrap.Modal(document.getElementById('adminProcessModal')).show();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(err => { console.error(err); alert('Failed to fetch withdrawal details.'); });
}

function toggleRejectReason() {
    let action          = document.getElementById('adminAction').value;
    let reasonDiv       = document.getElementById('rejectReasonDiv');
    let reasonInput     = document.getElementById('adminComment');
    let partDiv         = document.getElementById('partPaymentDiv');
    let partInput       = document.getElementById('part_payment_amount');
    let withdrawalAmt   = parseFloat(document.getElementById('adminWithdrawalAmount').innerText || 0);

    reasonDiv.style.display = 'none'; reasonInput.removeAttribute('required');
    partDiv.style.display   = 'none'; partInput.removeAttribute('required');

    if (action === 'reject') {
        reasonDiv.style.display = 'block'; reasonInput.setAttribute('required','required');
    } else if (action === 'part_payment') {
        partDiv.style.display   = 'block'; partInput.setAttribute('required','required');
        if (withdrawalAmt > 0) partInput.max = (withdrawalAmt - 0.01).toFixed(2);
    }
}
</script>
</body>
</html>