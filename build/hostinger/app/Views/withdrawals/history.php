<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Withdrawal History | Nivara Grand</title>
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
        .wd-hero{padding:32px 32px 80px;position:relative;overflow:hidden;background:linear-gradient(135deg,#1e3a5f 0%,#d94a2b 55%,#f45d3d 100%);}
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
        .wd-stat-icon.blue{background:var(--wd-blue-soft);color:var(--wd-blue);}
        .wd-stat-icon.green{background:var(--wd-green-soft);color:var(--wd-green);}
        .wd-stat-icon.amber{background:var(--wd-amber-soft);color:var(--wd-amber);}
        .wd-stat-icon.indigo{background:var(--wd-accent-soft);color:var(--wd-accent);}
        .wd-stat-label{font-size:11px;font-weight:600;color:var(--wd-muted);text-transform:uppercase;letter-spacing:.6px;margin-bottom:3px;}
        .wd-stat-value{font-family:'DM Mono',monospace;font-size:20px;font-weight:500;color:var(--wd-text);line-height:1;}
        .wd-stat-value small{font-size:13px;font-weight:400;color:var(--wd-muted);font-family:'DM Sans',sans-serif;}
        .wd-body{padding:28px 32px 48px;}
        .wd-card{background:var(--wd-card);border-radius:var(--wd-radius);box-shadow:var(--wd-shadow);overflow:hidden;}
        .wd-card-header{padding:20px 24px 16px;border-bottom:1px solid var(--wd-border);display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;}
        .wd-card-title{font-family:'DM Sans',sans-serif;font-size:15px;font-weight:700;color:var(--wd-text);margin:0;display:flex;align-items:center;gap:8px;}
        .wd-card-title i{color:var(--wd-blue);}
        #withdrawaltable_wrapper .dataTables_filter input{border:1.5px solid var(--wd-border);border-radius:var(--wd-radius-sm);padding:7px 12px;font-size:13px;font-family:'DM Sans',sans-serif;outline:none;transition:border-color .2s;}
        #withdrawaltable_wrapper .dataTables_filter input:focus{border-color:var(--wd-blue);box-shadow:0 0 0 3px rgba(244,93,61,.1);}
        #withdrawaltable_wrapper .dataTables_length select{border:1.5px solid var(--wd-border);border-radius:var(--wd-radius-sm);padding:6px 10px;font-size:13px;font-family:'DM Sans',sans-serif;}
        #withdrawaltable_wrapper .dataTables_info,#withdrawaltable_wrapper .dataTables_length,#withdrawaltable_wrapper .dataTables_filter{font-size:12.5px;color:var(--wd-muted);font-family:'DM Sans',sans-serif;padding:14px 24px;}
        #withdrawaltable_wrapper .dataTables_paginate{padding:12px 24px;}
        #withdrawaltable_wrapper .paginate_button{border-radius:6px!important;font-size:12.5px!important;font-family:'DM Sans',sans-serif!important;}
        #withdrawaltable_wrapper .paginate_button.current,#withdrawaltable_wrapper .paginate_button.current:hover{background:var(--wd-blue)!important;border-color:var(--wd-blue)!important;color:#fff!important;}
        #withdrawaltable{font-family:'DM Sans',sans-serif;font-size:13px;border-collapse:separate;border-spacing:0;width:100%!important;}
        #withdrawaltable thead tr th{background:#f8f9fc;color:var(--wd-muted);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.6px;padding:12px 16px;border-bottom:1.5px solid var(--wd-border);border-top:none;white-space:nowrap;}
        #withdrawaltable tbody tr{transition:background .15s;}
        #withdrawaltable tbody tr:hover{background:#fdeee9!important;}
        #withdrawaltable tbody td{padding:13px 16px;border-bottom:1px solid var(--wd-border);vertical-align:middle;color:var(--wd-text);}
        #withdrawaltable tbody tr:last-child td{border-bottom:none;}
        .user-name{font-weight:600;color:var(--wd-text);font-size:13px;display:block;}
        .user-email{font-size:11.5px;color:var(--wd-muted);}
        .amt{font-family:'DM Mono',monospace;font-size:13px;font-weight:500;}.amt .sym{font-size:11px;color:var(--wd-muted);margin-right:1px;}
        .amt.muted{color:var(--wd-muted);}
        .date-text{font-size:12.5px;color:var(--wd-muted);white-space:nowrap;}
        .txn-chip{font-family:'DM Mono',monospace;font-size:11.5px;font-weight:500;background:var(--wd-blue-soft);color:#d94a2b;padding:3px 9px;border-radius:6px;}
        .bank-cell .bank-name{font-size:13px;font-weight:600;color:var(--wd-text);display:block;}
        .bank-cell .bank-acct{font-size:11.5px;color:var(--wd-muted);}
        .st-badge{display:inline-flex;align-items:center;gap:5px;font-size:11px;font-weight:700;padding:4px 10px;border-radius:20px;text-transform:capitalize;border:1px solid;}
        .st-badge.pending{background:var(--wd-amber-soft);color:#8a6414;border-color:#f0dba3;}
        .st-badge.processing{background:var(--wd-blue-soft);color:#d94a2b;border-color:#fbd5cb;}
        .st-badge.completed{background:var(--wd-green-soft);color:#1f7a64;border-color:#bfe6da;}
        .st-badge.rejected{background:var(--wd-red-soft);color:#b23a57;border-color:#f6c3cf;}
        .st-badge .dot{width:6px;height:6px;border-radius:50%;background:currentColor;}
        .doc-actions{display:flex;gap:7px;flex-wrap:wrap;}
        .btn-doc{display:inline-flex;align-items:center;gap:5px;font-size:11.5px;font-weight:600;padding:6px 12px;border-radius:7px;border:1.5px solid;cursor:pointer;transition:all .18s;white-space:nowrap;text-decoration:none;}
        .btn-doc.invoice{border-color:#fbd5cb;background:var(--wd-blue-soft);color:#d94a2b;}
        .btn-doc.invoice:hover{background:var(--wd-blue);color:#fff;border-color:var(--wd-blue);}
        .btn-doc.receipt{border-color:#f6c3cf;background:var(--wd-red-soft);color:#b23a57;}
        .btn-doc.receipt:hover{background:var(--wd-red);color:#fff;border-color:var(--wd-red);}
        .doc-na{font-size:11px;color:var(--wd-muted);font-style:italic;}
        .wd-empty{padding:56px 24px;text-align:center;color:var(--wd-muted);font-family:'DM Sans',sans-serif;}
        .wd-empty i{font-size:40px;color:#cbd5e1;display:block;margin-bottom:10px;}
        @media(max-width:768px){.wd-hero{padding:24px 16px 72px;}.wd-stats-row{padding:0 16px;}.wd-body{padding:24px 16px 40px;}}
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
                $isStaff = in_array((int) (session()->get('role_id') ?? 0), [1, 5, 6, 7, 8, 9, 10], true);

                $totalCount  = count($withdrawals);
                $byStatus    = ['pending' => 0, 'processing' => 0, 'completed' => 0, 'rejected' => 0];
                $totalReceived = 0.0;   // net actually transferred (completed)
                $totalTds      = 0.0;
                foreach ($withdrawals as $x) {
                    $s = $x['status'] ?? 'pending';
                    if (isset($byStatus[$s])) { $byStatus[$s]++; }
                    if ($s === 'completed') { $totalReceived += (float) $x['amount_released']; }
                    $totalTds += (float) ($x['tds_amount'] ?? 0);
                }
                $inProgress = $byStatus['pending'] + $byStatus['processing'];
            ?>

            <!-- HERO -->
            <div class="wd-hero">
                <div class="wd-hero-content">
                    <div class="wd-breadcrumb">
                        <a href="#">ANGC Infra</a><span>/</span><a href="#">Withdrawals</a><span>/</span><span>History</span>
                    </div>
                    <h1 class="wd-hero-title">Withdrawal History</h1>
                    <p class="wd-hero-sub"><?= $isStaff ? 'Every withdrawal request across all members and statuses' : 'Every withdrawal you have requested — download the invoice or payout receipt' ?></p>
                </div>
            </div>

            <!-- STATS -->
            <div class="wd-stats-row">
                <div class="wd-stat">
                    <div class="wd-stat-icon indigo"><i class="mdi mdi-format-list-bulleted"></i></div>
                    <div>
                        <div class="wd-stat-label">Total Requests</div>
                        <div class="wd-stat-value"><?= $totalCount ?></div>
                    </div>
                </div>
                <div class="wd-stat">
                    <div class="wd-stat-icon green"><i class="mdi mdi-currency-inr"></i></div>
                    <div>
                        <div class="wd-stat-label">Total Received</div>
                        <div class="wd-stat-value"><small>₹</small><?= number_format($totalReceived, 0) ?></div>
                    </div>
                </div>
                <div class="wd-stat">
                    <div class="wd-stat-icon amber"><i class="mdi mdi-progress-clock"></i></div>
                    <div>
                        <div class="wd-stat-label">In Progress</div>
                        <div class="wd-stat-value"><?= $inProgress ?></div>
                    </div>
                </div>
                <div class="wd-stat">
                    <div class="wd-stat-icon blue"><i class="mdi mdi-percent-outline"></i></div>
                    <div>
                        <div class="wd-stat-label">Total TDS</div>
                        <div class="wd-stat-value"><small>₹</small><?= number_format($totalTds, 0) ?></div>
                    </div>
                </div>
            </div>

            <!-- TABLE -->
            <div class="wd-body">
                <div class="wd-card">
                    <div class="wd-card-header">
                        <h5 class="wd-card-title"><i class="mdi mdi-history"></i> All Withdrawal Records</h5>
                        <span style="font-size:12px;color:var(--wd-muted);font-family:'DM Sans',sans-serif"><?= $totalCount ?> record(s)</span>
                    </div>

                    <?php if ($totalCount === 0): ?>
                        <div class="wd-empty">
                            <i class="mdi mdi-cash-remove"></i>
                            You have not made any withdrawal requests yet.
                        </div>
                    <?php else: ?>
                    <div style="overflow-x:auto">
                        <table id="withdrawaltable" style="width:100%">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <?php if ($isStaff): ?><th>User</th><?php endif; ?>
                                    <th>Requested On</th>
                                    <th>Amount</th>
                                    <th>TDS</th>
                                    <th>Net Payable</th>
                                    <th>Status</th>
                                    <th>Bank</th>
                                    <th>Transaction ID</th>
                                    <th>Documents</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $w = 1; foreach ($withdrawals as $x):
                                    $status   = $x['status'] ?? 'pending';
                                    $bankName = $x['bankname'] ?: ($x['user_bank_name'] ?? '');
                                    $bankAcct = $x['bankaccount'] ?: ($x['user_bank_account'] ?? '');
                                    $acctTail = $bankAcct ? substr((string) $bankAcct, -4) : '';
                                ?>
                                <tr>
                                    <td><span style="font-family:'DM Mono',monospace;font-size:12px;color:var(--wd-muted)">WTH-<?= str_pad((string) $x['id'], 4, '0', STR_PAD_LEFT) ?></span></td>
                                    <?php if ($isStaff): ?>
                                    <td>
                                        <span class="user-name"><?= esc($x['first_name']) ?> <?= esc($x['last_name']) ?></span>
                                        <span class="user-email"><?= esc($x['email']) ?></span>
                                    </td>
                                    <?php endif; ?>
                                    <td><span class="date-text"><?= esc(date('d M Y, h:i A', strtotime((string) $x['requested_at']))) ?></span></td>
                                    <td><span class="amt"><span class="sym">₹</span><?= number_format((float) $x['amount_requested'], 2) ?></span></td>
                                    <td><span class="amt muted"><span class="sym">₹</span><?= number_format((float) ($x['tds_amount'] ?? 0), 2) ?></span></td>
                                    <td>
                                        <span class="amt">
                                            <span class="sym">₹</span><?= number_format($status === 'completed' ? (float) $x['amount_released'] : (float) ($x['net_after_tds'] ?? $x['net_payable'] ?? 0), 2) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="st-badge <?= esc($status) ?>"><span class="dot"></span><?= esc($status === 'processing' ? 'approved' : $status) ?></span>
                                    </td>
                                    <td>
                                        <?php if ($bankName): ?>
                                            <div class="bank-cell">
                                                <span class="bank-name"><?= esc($bankName) ?></span>
                                                <?php if ($acctTail): ?><span class="bank-acct">····<?= esc($acctTail) ?></span><?php endif; ?>
                                            </div>
                                        <?php else: ?>
                                            <span class="doc-na">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($x['transaction_id'])): ?>
                                            <span class="txn-chip"><?= esc($x['transaction_id']) ?></span>
                                        <?php else: ?>
                                            <span class="doc-na">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td data-order="<?= $status === 'completed' ? 2 : 1 ?>">
                                        <div class="doc-actions">
                                            <a href="<?= base_url('withdrawals/generateInvoicePdf/' . esc($x['id'])) ?>" class="btn-doc invoice" target="_blank" rel="noopener">
                                                <i class="mdi mdi-file-document-outline"></i> Invoice
                                            </a>
                                            <?php if ($status === 'completed'): ?>
                                                <a href="<?= base_url('withdrawals/downloadPdf/' . esc($x['id'])) ?>" class="btn-doc receipt" target="_blank" rel="noopener">
                                                    <i class="mdi mdi-file-pdf-box"></i> Receipt
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

        </div><!-- content -->
        <?= view('layouts/footer.php') ?>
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
<script src="<?= base_url('assets/libs/datatables.net-buttons/js/buttons.print.min.js') ?>"></script>
<script src="<?= base_url('assets/libs/datatables.net-keytable/js/dataTables.keyTable.min.js') ?>"></script>
<script src="<?= base_url('assets/libs/datatables.net-select/js/dataTables.select.min.js') ?>"></script>
<script src="<?= base_url('assets/js/pages/datatables.init.js') ?>"></script>
<script src="<?= base_url('assets/js/app.js?v=20261026') ?>"></script>
<script>
$(document).ready(function(){
    <?php if ($totalCount > 0): ?>
    const withdrawalMobile = window.matchMedia('(max-width: 767.98px)');
    const withdrawalTable = $('#withdrawaltable').DataTable({
        autoWidth: false,
        lengthMenu:[[5,10,25,50,100,-1],[5,10,25,50,100,"All"]],
        pageLength:withdrawalMobile.matches ? 5 : 10,
        drawCallback:function(){
            const api = this.api();
            const pagination = api.table().container().querySelector('.dataTables_paginate');
            if (pagination) pagination.classList.toggle('wd-pagination-hidden', api.page.info().pages <= 1);
        }, processing:true, responsive:false,
        language:{search:'', searchPlaceholder:'Search history…', info:'Showing _START_–_END_ of _TOTAL_'},
        order:[[<?= $isStaff ? 2 : 1 ?>,'desc']],
    });
    withdrawalMobile.addEventListener('change', event => {
        withdrawalTable.page.len(event.matches ? 5 : 10).draw();
    });
    <?php endif; ?>
});
</script>
</body>
</html>
