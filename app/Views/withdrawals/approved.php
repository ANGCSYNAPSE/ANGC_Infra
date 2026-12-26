<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Approved Withdrawals | Nivara Grand</title>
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
        .wd-hero{padding:32px 32px 80px;position:relative;overflow:hidden;background:linear-gradient(135deg,#064e3b 0%,#1f7a64 55%,#43a88f 100%);}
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
        .wd-stat-icon.green{background:var(--wd-green-soft);color:var(--wd-green);}
        .wd-stat-icon.amber{background:var(--wd-amber-soft);color:var(--wd-amber);}
        .wd-stat-icon.red{background:var(--wd-red-soft);color:var(--wd-red);}
        .wd-stat-icon.blue{background:var(--wd-blue-soft);color:var(--wd-blue);}
        .wd-stat-label{font-size:11px;font-weight:600;color:var(--wd-muted);text-transform:uppercase;letter-spacing:.6px;margin-bottom:3px;}
        .wd-stat-value{font-family:'DM Mono',monospace;font-size:20px;font-weight:500;color:var(--wd-text);line-height:1;}
        .wd-stat-value small{font-size:13px;font-weight:400;color:var(--wd-muted);font-family:'DM Sans',sans-serif;}
        .wd-body{padding:28px 32px 48px;}
        .wd-card{background:var(--wd-card);border-radius:var(--wd-radius);box-shadow:var(--wd-shadow);overflow:hidden;}
        .wd-card-header{padding:20px 24px 16px;border-bottom:1px solid var(--wd-border);display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;}
        .wd-card-title{font-family:'DM Sans',sans-serif;font-size:15px;font-weight:700;color:var(--wd-text);margin:0;display:flex;align-items:center;gap:8px;}
        .wd-card-title i{color:var(--wd-green);}
        #withdrawaltable_wrapper .dataTables_filter input{border:1.5px solid var(--wd-border);border-radius:var(--wd-radius-sm);padding:7px 12px;font-size:13px;font-family:'DM Sans',sans-serif;outline:none;transition:border-color .2s;}
        #withdrawaltable_wrapper .dataTables_filter input:focus{border-color:var(--wd-green);box-shadow:0 0 0 3px rgba(67,168,143,.1);}
        #withdrawaltable_wrapper .dataTables_length select{border:1.5px solid var(--wd-border);border-radius:var(--wd-radius-sm);padding:6px 10px;font-size:13px;font-family:'DM Sans',sans-serif;}
        #withdrawaltable_wrapper .dataTables_info,#withdrawaltable_wrapper .dataTables_length,#withdrawaltable_wrapper .dataTables_filter{font-size:12.5px;color:var(--wd-muted);font-family:'DM Sans',sans-serif;padding:14px 24px;}
        #withdrawaltable_wrapper .dataTables_paginate{padding:12px 24px;}
        #withdrawaltable_wrapper .paginate_button{border-radius:6px!important;font-size:12.5px!important;font-family:'DM Sans',sans-serif!important;}
        #withdrawaltable_wrapper .paginate_button.current,#withdrawaltable_wrapper .paginate_button.current:hover{background:var(--wd-green)!important;border-color:var(--wd-green)!important;color:#fff!important;}
        #withdrawaltable{font-family:'DM Sans',sans-serif;font-size:13px;border-collapse:separate;border-spacing:0;width:100%!important;}
        #withdrawaltable thead tr th{background:#f8f9fc;color:var(--wd-muted);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.6px;padding:12px 16px;border-bottom:1.5px solid var(--wd-border);border-top:none;white-space:nowrap;}
        #withdrawaltable thead tr th.red-head{color:var(--wd-red);}
        #withdrawaltable thead tr th.amber-head{color:var(--wd-amber);}
        #withdrawaltable thead tr th.green-head{color:var(--wd-green);}
        #withdrawaltable tbody tr{transition:background .15s;}
        #withdrawaltable tbody tr:hover{background:#e7f6f1!important;}
        #withdrawaltable tbody td{padding:13px 16px;border-bottom:1px solid var(--wd-border);vertical-align:middle;color:var(--wd-text);}
        #withdrawaltable tbody tr:last-child td{border-bottom:none;}
        .user-name{font-weight:600;color:var(--wd-text);font-size:13px;display:block;}
        .user-email{font-size:11.5px;color:var(--wd-muted);}
        .amt{font-family:'DM Mono',monospace;font-size:13px;font-weight:500;}.amt .sym{font-size:11px;color:var(--wd-muted);margin-right:1px;}
        .amt.red{color:#b23a57;}.amt.amber{color:#8a6414;}.amt.green{color:#1f7a64;}
        .date-text{font-size:12.5px;color:var(--wd-muted);white-space:nowrap;}
        .btn-complete{display:inline-flex;align-items:center;gap:5px;font-size:11.5px;font-weight:600;padding:6px 14px;border-radius:7px;border:1.5px solid #6ee7b7;background:var(--wd-green-soft);color:#1f7a64;cursor:pointer;transition:all .18s;white-space:nowrap;text-decoration:none;}
        .btn-complete:hover{background:var(--wd-green);color:#fff;border-color:var(--wd-green);}
        /* Complete modal */
        #completeWithdrawalModal .modal-content{border:none;border-radius:18px;overflow:hidden;box-shadow:var(--wd-shadow-lg);font-family:'DM Sans',sans-serif;}
        #completeWithdrawalModal .modal-header{background:linear-gradient(135deg,#064e3b,#43a88f);padding:20px 24px;border:none;}
        #completeWithdrawalModal .modal-title{color:#fff;font-size:16px;font-weight:700;display:flex;align-items:center;gap:8px;}
        .breakdown-card{background:#f8f9fc;border:1px solid var(--wd-border);border-radius:10px;padding:16px 18px;margin-bottom:18px;}
        .breakdown-row{display:flex;justify-content:space-between;align-items:center;padding:7px 0;border-bottom:1px solid var(--wd-border);font-size:13px;}
        .breakdown-row:last-child{border-bottom:none;padding-bottom:0;}
        .breakdown-row.total{font-weight:700;font-size:14px;}
        .breakdown-label{color:var(--wd-muted);}
        .breakdown-val{font-family:'DM Mono',monospace;font-weight:600;color:var(--wd-text);}
        .breakdown-val.red{color:var(--wd-red);}.breakdown-val.amber{color:var(--wd-amber);}.breakdown-val.green{color:var(--wd-green);}
        .wd-form-label{font-size:12px;font-weight:700;color:var(--wd-muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px;display:block;}
        .wd-form-control{width:100%;border:1.5px solid var(--wd-border);border-radius:var(--wd-radius-sm);padding:10px 14px;font-size:13.5px;font-family:'DM Sans',sans-serif;color:var(--wd-text);background:#fff;transition:border-color .2s;outline:none;}
        .wd-form-control:focus{border-color:var(--wd-green);box-shadow:0 0 0 3px rgba(67,168,143,.1);}
        select.wd-form-control{appearance:auto;}
        .modal-scroll-body{padding:24px;max-height:65vh;overflow-y:auto;}
        .modal-action-footer{padding:16px 24px;border-top:1px solid var(--wd-border);display:flex;gap:10px;justify-content:flex-end;background:#fff;}
        .btn-modal-close{padding:10px 20px;border-radius:8px;border:1.5px solid var(--wd-border);background:#fff;color:var(--wd-muted);font-size:13.5px;font-weight:600;font-family:'DM Sans',sans-serif;cursor:pointer;transition:all .15s;}
        .btn-modal-close:hover{background:#f1f5f9;}
        .btn-modal-submit-green{padding:10px 24px;border-radius:8px;border:none;font-size:13.5px;font-weight:700;font-family:'DM Sans',sans-serif;cursor:pointer;background:var(--wd-green);color:#fff;transition:all .15s;}
        .btn-modal-submit-green:hover{background:#43a88f;}
        @media(max-width:768px){.wd-hero{padding:24px 16px 72px;}.wd-stats-row{padding:0 16px;}.wd-body{padding:24px 16px 40px;}}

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
                $isAdmin      = (esc(session()->get('role_name')) == 'Admin');
                $totalCount   = count($withdrawals);
                $totalReq     = 0; $totalNet = 0; $totalTds = 0; $totalCn = 0;
                foreach ($withdrawals as $x) {
                    // A row on THIS page is still awaiting the bank transfer —
                    // amount_released is only set once that happens, in
                    // completeWithdrawal(). Using it here (it's 0 for every
                    // still-pending row) made "Net Payable" collapse to
                    // "0 - 0 - adjusted", i.e. a straight negative of the CN
                    // adjustment (-₹60,000 for a ₹60,540 request adjusted
                    // ₹60,000). The amount actually still owed at this stage
                    // is what's left of the REQUESTED amount after the CN
                    // adjustment, not the not-yet-populated released amount.
                    $as         = (float)$x['adjusted_against_creditnote'];
                    $requested  = (float)$x['amount_requested'];
                    $netBeforeTds = max(0, (float) ($x['payable_total'] ?? $requested) - $as);
                    // TDS u/s 194H comes from the controller (CommissionTaxService):
                    // nil unless the commission exceeds the threshold.
                    $tds        = (float) ($x['tds_amount'] ?? 0);
                    $totalReq  += $requested;
                    $totalTds  += $tds;
                    $totalNet  += round($netBeforeTds - $tds, 2);
                    $totalCn   += (float)$x['total_cn_amount'];
                }
            ?>

            <!-- HERO -->
            <div class="wd-hero">
                <div class="wd-hero-content">
                    <div class="wd-breadcrumb">
                        <a href="#">ANGC Infra</a><span>/</span><a href="#">Withdrawals</a><span>/</span><span>Approved</span>
                    </div>
                    <h1 class="wd-hero-title">Approved Withdrawals</h1>
                    <p class="wd-hero-sub">Processing queue — ready for bank transfer</p>
                </div>
            </div>

            <!-- STATS -->
            <div class="wd-stats-row">
                <div class="wd-stat">
                    <div class="wd-stat-icon green"><i class="mdi mdi-check-circle-outline"></i></div>
                    <div>
                        <div class="wd-stat-label">Approved Requests</div>
                        <div class="wd-stat-value"><?= $totalCount ?></div>
                    </div>
                </div>
                <div class="wd-stat">
                    <div class="wd-stat-icon green"><i class="mdi mdi-currency-inr"></i></div>
                    <div>
                        <div class="wd-stat-label">Net Payable</div>
                        <div class="wd-stat-value"><small>₹</small><?= number_format($totalNet, 0) ?></div>
                    </div>
                </div>
                <div class="wd-stat">
                    <div class="wd-stat-icon red"><i class="mdi mdi-percent-outline"></i></div>
                    <div>
                        <div class="wd-stat-label">Total TDS (u/s 194H)</div>
                        <div class="wd-stat-value"><small>₹</small><?= number_format($totalTds, 0) ?></div>
                    </div>
                </div>
                <div class="wd-stat">
                    <div class="wd-stat-icon amber"><i class="mdi mdi-ticket-percent-outline"></i></div>
                    <div>
                        <div class="wd-stat-label">Credit Notes</div>
                        <div class="wd-stat-value"><small>₹</small><?= number_format($totalCn, 0) ?></div>
                    </div>
                </div>
            </div>

            <!-- TABLE -->
            <div class="wd-body">
                <?= csrf_field() ?>
                <div class="wd-card">
                    <div class="wd-card-header">
                        <h5 class="wd-card-title"><i class="mdi mdi-bank-transfer-out"></i> Approved — Awaiting Completion</h5>
                        <span style="font-size:12px;color:var(--wd-muted);font-family:'DM Sans',sans-serif"><?= $totalCount ?> record(s)</span>
                    </div>
                    <div style="overflow-x:auto">
                        <table id="withdrawaltable" style="width:100%">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>User</th>
                                    <th>Date</th>
                                    <th>Requested</th>
                                    <th>Approved (Net)</th>
                                    <th class="red-head">TDS</th>
                                    <th class="amber-head">CN Amount</th>
                                    <th class="amber-head">CN Adjusted</th>
                                    <th class="green-head">CN Balance</th>
                                    <?php if ($isAdmin): ?><th>Actions</th><?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $w = 1; foreach ($withdrawals as $x):
                                    $as         = (float)$x['adjusted_against_creditnote'];
                                    $cnAmount   = (float)$x['total_cn_amount'];
                                    $cnAdjusted = (float)$x['total_cn_adjusted'];
                                    $cnBalance  = max(0, $cnAmount - $cnAdjusted);
                                    $requested  = (float)$x['amount_requested'];
                                    // See the totals block above: the amount still
                                    // owed at this pre-completion stage is what's
                                    // left of the requested sum after the CN
                                    // adjustment, not amount_released (unset until
                                    // the transfer actually happens).
                                    $netBeforeTds = max(0, (float) ($x['payable_total'] ?? $requested) - $as);
                                    $tds        = (float) ($x['tds_amount'] ?? 0);
                                    $tdsRate    = (float) ($x['tds_rate'] ?? 0);
                                    $net        = round($netBeforeTds - $tds, 2);
                                ?>
                                <tr>
                                    <td><span style="font-family:'DM Mono',monospace;font-size:12px;color:var(--wd-muted)"><?= $w++ ?></span></td>
                                    <td>
                                        <span class="user-name"><?= esc($x['first_name']) ?> <?= esc($x['last_name']) ?></span>
                                        <span class="user-email"><?= esc($x['email']) ?></span>
                                    </td>
                                    <td><span class="date-text"><?= esc($x['requested_at']) ?></span></td>
                                    <td><span class="amt"><span class="sym">₹</span><?= number_format((float)$x['amount_requested'],2) ?></span></td>
                                    <td><span class="amt green"><span class="sym" style="color:inherit">₹</span><?= number_format($net,2) ?></span></td>
                                    <td><span class="amt red"><span class="sym" style="color:inherit">₹</span><?= number_format($tds,2) ?></span></td>
                                    <td><span class="amt amber"><span class="sym" style="color:inherit">₹</span><?= number_format($cnAmount,2) ?></span></td>
                                    <td><span class="amt amber"><span class="sym" style="color:inherit">₹</span><?= number_format($as,2) ?></span></td>
                                    <td><span class="amt green"><span class="sym" style="color:inherit">₹</span><?= number_format($cnBalance,2) ?></span></td>
                                    <?php if ($isAdmin): ?>
                                    <td>
                                        <a href="javascript:void(0);" class="btn-complete"
                                           data-id="<?= esc($x['id']) ?>"
                                           data-amount="<?= esc($x['net_payable']) ?>"
                                           data-total="<?= esc($x['amount_requested']) ?>"
                                           data-gross="<?= number_format($netBeforeTds, 2, '.', '') ?>"
                                           data-released="<?= esc($x['amount_released']) ?>"
                                           data-tds="<?= number_format($tds, 2, '.', '') ?>"
                                           data-tds-rate="<?= rtrim(rtrim(number_format($tdsRate, 2, '.', ''), '0'), '.') ?>"
                                           data-adjusted="<?= number_format($as, 2, '.', '') ?>"
                                           data-cn-amount="<?= number_format($cnAmount, 2, '.', '') ?>"
                                           data-cn-adjusted="<?= number_format($cnAdjusted, 2, '.', '') ?>"
                                           data-cn-balance="<?= number_format($cnBalance, 2, '.', '') ?>"
                                           data-user="<?= esc($x['first_name'] . ' ' . $x['last_name']) ?>"
                                           data-bankname="<?= esc($x['user_bank_name'] ?? 'No Default Bank') ?>"
                                           data-bankaccount="<?= esc($x['user_bank_account'] ?? 'N/A') ?>"
                                           onclick="showCompleteModal(this)">
                                            <i class="mdi mdi-check-circle-outline"></i> Complete
                                        </a>
                                    </td>
                                    <?php endif; ?>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- COMPLETE WITHDRAWAL MODAL -->
            <div class="modal fade" id="completeWithdrawalModal" tabindex="-1" aria-labelledby="completeWithdrawalModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content" style="border:none;border-radius:18px;overflow:hidden;box-shadow:0 12px 40px rgba(0,0,0,.12);font-family:'DM Sans',sans-serif;">
                        <div class="modal-header" style="background:linear-gradient(135deg,#064e3b,#43a88f);padding:20px 24px;border:none;">
                            <h5 class="modal-title" style="color:#fff;font-size:16px;font-weight:700;display:flex;align-items:center;gap:8px;" id="completeWithdrawalModalLabel">
                                <i class="mdi mdi-bank-transfer"></i> Complete Withdrawal
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <form id="completeWithdrawalForm" method="POST" action="" enctype="multipart/form-data">
                            <?= csrf_field() ?>
                            <div class="modal-scroll-body">

                                <!-- Breakdown card -->
                                <div class="breakdown-card">
                                    <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:var(--wd-muted);margin-bottom:12px">Payment Breakdown</div>
                                    <div class="breakdown-row"><span class="breakdown-label">Original Requested</span><span class="breakdown-val">₹<span id="cwTotalAmount">0.00</span></span></div>
                                    <div class="breakdown-row"><span class="breakdown-label">Approved / Released</span><span class="breakdown-val">₹<span id="cwReleasedAmount">0.00</span></span></div>
                                    <div class="breakdown-row"><span class="breakdown-label">TDS @ <span id="cwTdsRate">0</span>%</span><span class="breakdown-val red">−₹<span id="cwTdsAmount">0.00</span></span></div>
                                    <div class="breakdown-row"><span class="breakdown-label" style="color:var(--wd-amber)">Credit Note Amount</span><span class="breakdown-val amber">₹<span id="cwCnAmount">0.00</span></span></div>
                                    <div class="breakdown-row"><span class="breakdown-label" style="color:var(--wd-amber)">Credit Note Adjusted</span><span class="breakdown-val amber">−₹<span id="cwAdjustedAmount">0.00</span></span></div>
                                    <div class="breakdown-row"><span class="breakdown-label" style="color:var(--wd-green)">Credit Note Balance</span><span class="breakdown-val green">₹<span id="cwCnBalance">0.00</span></span></div>
                                    <div class="breakdown-row total">
                                        <span class="breakdown-label" style="color:var(--wd-text);font-weight:700">Net Payable (after TDS)</span>
                                        <span class="breakdown-val green" style="font-size:17px">₹<span id="cwRequestedAmount">0.00</span></span>
                                    </div>
                                </div>

                                <!-- User & bank -->
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:18px;background:#e7f6f1;border:1px solid #bfe6da;border-radius:10px;padding:14px 16px;">
                                    <div>
                                        <div style="font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#1f7a64;margin-bottom:3px">User</div>
                                        <div style="font-size:14px;font-weight:700;color:#064e3b;font-family:'DM Mono',monospace" id="cwUserName">—</div>
                                    </div>
                                    <div>
                                        <div style="font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#1f7a64;margin-bottom:3px">Transfer To</div>
                                        <div style="font-size:13px;font-weight:700;color:#064e3b" id="cwBankName">—</div>
                                        <div style="font-size:11.5px;color:#1f7a64">A/c: <strong id="cwBankAccount">—</strong></div>
                                    </div>
                                </div>

                                <!-- Form fields -->
                                <div style="margin-bottom:16px">
                                    <label class="wd-form-label">Amount Released (₹) <span style="color:var(--wd-red)">*</span></label>
                                    <input type="number" step="0.01" class="wd-form-control" id="amount_released" name="amount_released" required placeholder="e.g. 850.50">
                                </div>
                                <div style="margin-bottom:16px">
                                    <label class="wd-form-label" for="payment_method">Payment Method <span style="color:var(--wd-red)">*</span></label>
                                    <select class="wd-form-control" id="payment_method" name="payment_method" required>
                                        <option value="" disabled selected>Select method…</option>
                                        <option value="Bank Transfer">Bank Transfer</option>
                                        <option value="IMPS">IMPS</option>
                                        <option value="NEFT">NEFT</option>
                                        <option value="Cheque">Cheque</option>
                                    </select>
                                </div>
                                <div style="margin-bottom:16px">
                                    <label class="wd-form-label" for="transaction_id">Transaction ID / UTR <span style="color:var(--wd-red)">*</span></label>
                                    <input type="text" class="wd-form-control" id="transaction_id" name="transaction_id" required placeholder="Enter Transaction ID">
                                </div>
                                <div style="margin-bottom:4px">
                                    <label class="wd-form-label" for="screenshot">Payment Screenshot <span style="color:var(--wd-red)">*</span></label>
                                    <div style="border:2px dashed var(--wd-border);border-radius:var(--wd-radius-sm);padding:18px;text-align:center;position:relative;overflow:hidden;transition:border-color .2s;cursor:pointer;" id="screenshotZone"
                                         onmouseover="this.style.borderColor='#43a88f'" onmouseout="this.style.borderColor='var(--wd-border)'">
                                        <input class="wd-form-control" type="file" id="screenshot" name="screenshot" accept="image/png,image/jpeg,image/jpg" required
                                               style="position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%"
                                               onchange="document.getElementById('screenshotLabel').textContent=this.files[0]?this.files[0].name:'Click or drag to upload'">
                                        <div style="font-size:22px;color:var(--wd-muted)"><i class="mdi mdi-image-plus"></i></div>
                                        <div id="screenshotLabel" style="font-size:12.5px;color:var(--wd-muted);font-weight:500">Click or drag to upload</div>
                                        <div style="font-size:10.5px;color:#9ca3af;margin-top:2px">PNG or JPG — max 2 MB</div>
                                    </div>
                                </div>

                            </div><!-- modal-scroll-body -->
                            <div class="modal-action-footer">
                                <button type="button" class="btn-modal-close" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn-modal-submit-green">
                                    <i class="mdi mdi-check-all me-1"></i> Mark as Completed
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
wdAjaxForm('completeWithdrawalForm', 'completeWithdrawalModal', 'Withdrawal marked as completed. The member has been notified.');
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
        },processing:true,responsive:false,
        language:{search:'',searchPlaceholder:'Search approved…',info:'Showing _START_–_END_ of _TOTAL_'},
    });
    withdrawalMobile.addEventListener('change', event => {
        withdrawalTable.page.len(event.matches ? 5 : 10).draw();
    });
});

function showCompleteModal(element) {
    // amount_released on the record itself is 0 until THIS completion step sets
    // it — using it to compute what's still owed always collapsed to "0 - 0 -
    // adjusted", i.e. a straight negative of the CN adjustment. What's actually
    // still owed is the requested total minus what the CN already covered;
    // data-tds is now pre-computed server-side against that correct base.
    let total       = parseFloat(element.getAttribute('data-total'))    || 0;
    let tds         = parseFloat(element.getAttribute('data-tds'))      || 0;
    let adjusted    = parseFloat(element.getAttribute('data-adjusted')) || 0;
    let gross       = parseFloat(element.getAttribute('data-gross'))    || 0;   // the part only, for a part payment
    let netPayable  = Math.max(0, gross - tds);

    document.getElementById('cwTotalAmount').innerText    = total.toFixed(2);
    document.getElementById('cwReleasedAmount').innerText = gross.toFixed(2);
    document.getElementById('cwTdsAmount').innerText      = tds.toFixed(2);
    document.getElementById('cwTdsRate').innerText        = element.getAttribute('data-tds-rate') || '0';
    document.getElementById('cwCnAmount').innerText       = parseFloat(element.getAttribute('data-cn-amount')).toFixed(2);
    document.getElementById('cwAdjustedAmount').innerText = adjusted.toFixed(2);
    document.getElementById('cwCnBalance').innerText      = parseFloat(element.getAttribute('data-cn-balance')).toFixed(2);
    document.getElementById('cwRequestedAmount').innerText= netPayable.toFixed(2);
    document.getElementById('cwUserName').innerText       = element.getAttribute('data-user');
    document.getElementById('cwBankName').innerText       = element.getAttribute('data-bankname');
    document.getElementById('cwBankAccount').innerText    = element.getAttribute('data-bankaccount');
    document.getElementById('amount_released').value      = netPayable.toFixed(2);
    document.getElementById('completeWithdrawalForm').setAttribute('action', '<?= base_url('withdrawals/completeWithdrawal/') ?>' + element.getAttribute('data-id'));
    new bootstrap.Modal(document.getElementById('completeWithdrawalModal')).show();
}

document.addEventListener('DOMContentLoaded', function () {
    const sel   = document.getElementById('payment_method');
    const lbl   = document.querySelector('label[for="transaction_id"]');
    const inp   = document.getElementById('transaction_id');
    if (sel) {
        sel.addEventListener('change', function () {
            if (this.value === 'Cheque') {
                lbl.innerHTML = 'Cheque No <span style="color:var(--wd-red)">*</span>';
                inp.placeholder = 'Enter Cheque Number';
            } else {
                lbl.innerHTML = 'Transaction ID / UTR <span style="color:var(--wd-red)">*</span>';
                inp.placeholder = 'Enter Transaction ID';
            }
        });
    }
});
</script>
</body>
</html>