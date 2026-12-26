<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Rejected Withdrawals | Nivara Grand</title>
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
        .date-text{font-size:12.5px;color:var(--wd-muted);white-space:nowrap;}
        .txn-chip{font-family:'DM Mono',monospace;font-size:11.5px;font-weight:500;background:var(--wd-blue-soft);color:#d94a2b;padding:3px 9px;border-radius:6px;}
        .method-badge{display:inline-flex;align-items:center;gap:4px;font-size:11px;font-weight:600;padding:3px 9px;border-radius:6px;border:1px solid;}
        .method-badge.bank{background:#fdeee9;color:#d94a2b;border-color:#fbd5cb;}
        .method-badge.neft{background:#e7f6f1;color:#1f7a64;border-color:#bfe6da;}
        .method-badge.imps{background:#fdf4ff;color:#7e22ce;border-color:#e9d5ff;}
        .method-badge.cheque{background:#fefce8;color:#8a6414;border-color:#fef08a;}
        .bank-cell .bank-name{font-size:13px;font-weight:600;color:var(--wd-text);display:block;}
        .bank-cell .bank-acct{font-size:11.5px;color:var(--wd-muted);}
        .btn-pdf{display:inline-flex;align-items:center;gap:5px;font-size:11.5px;font-weight:600;padding:6px 14px;border-radius:7px;border:1.5px solid #f6c3cf;background:var(--wd-red-soft);color:#b23a57;cursor:pointer;transition:all .18s;white-space:nowrap;text-decoration:none;}
        .btn-pdf:hover{background:var(--wd-red);color:#fff;border-color:var(--wd-red);}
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
                $totalCount  = count($withdrawals);
                $totalAmt    = array_sum(array_column($withdrawals, 'amount_released'));
                $uniqueUsers = count(array_unique(array_column($withdrawals, 'email')));
                $methods     = array_count_values(array_column($withdrawals, 'payment_method'));
                arsort($methods);
                $topMethod   = $methods ? array_key_first($methods) : '—';
            ?>

            <?php
                $rjCount  = count($withdrawals);
                $rjAmount = array_sum(array_map(static fn ($r) => (float) ($r['amount_requested'] ?? 0), $withdrawals));
                $rjUsers  = count(array_unique(array_column($withdrawals, 'user_id')));
                // The reason is appended to comments as "Rejected by Admin. Reason: ..."
                $rjReason = static function (array $r): string {
                    $c = (string) ($r['comments'] ?? '');
                    if (preg_match_all('/Rejected by Admin\. Reason:\s*(.*)/', $c, $m) && !empty($m[1])) {
                        return trim((string) end($m[1]));
                    }
                    return '';
                };
            ?>

            <!-- HERO -->
            <div class="wd-hero" style="background:linear-gradient(135deg,#b23a57 0%,#b23a57 55%,#dd5c7a 100%);">
                <div class="wd-hero-content">
                    <div class="wd-breadcrumb">
                        <a href="#">ANGC Infra</a><span>/</span><a href="#">Withdrawals</a><span>/</span><span>Rejected</span>
                    </div>
                    <h1 class="wd-hero-title">Rejected Withdrawals</h1>
                    <p class="wd-hero-sub">Requests that were declined — the amount was returned to the available balance</p>
                </div>
            </div>

            <!-- STATS -->
            <div class="wd-stats-row">
                <div class="wd-stat">
                    <div class="wd-stat-icon amber"><i class="mdi mdi-close-octagon-outline"></i></div>
                    <div>
                        <div class="wd-stat-label">Rejected</div>
                        <div class="wd-stat-value"><?= $rjCount ?></div>
                    </div>
                </div>
                <div class="wd-stat">
                    <div class="wd-stat-icon green"><i class="mdi mdi-currency-inr"></i></div>
                    <div>
                        <div class="wd-stat-label">Amount Returned</div>
                        <div class="wd-stat-value"><small>₹</small><?= number_format($rjAmount, 0) ?></div>
                    </div>
                </div>
                <div class="wd-stat">
                    <div class="wd-stat-icon indigo"><i class="mdi mdi-account-multiple-outline"></i></div>
                    <div>
                        <div class="wd-stat-label">Members</div>
                        <div class="wd-stat-value"><?= $rjUsers ?></div>
                    </div>
                </div>
                <div class="wd-stat">
                    <div class="wd-stat-icon blue"><i class="mdi mdi-information-outline"></i></div>
                    <div>
                        <div class="wd-stat-label">Next step</div>
                        <div class="wd-stat-value" style="font-size:13px;font-family:'DM Sans',sans-serif">Fix the reason, then request again</div>
                    </div>
                </div>
            </div>

            <!-- TABLE -->
            <div class="wd-body">
                <?= csrf_field() ?>
                <div class="wd-card">
                    <div class="wd-card-header">
                        <h5 class="wd-card-title"><i class="mdi mdi-close-circle-outline"></i> Rejected Withdrawal Records</h5>
                        <span style="font-size:12px;color:var(--wd-muted);font-family:'DM Sans',sans-serif"><?= $rjCount ?> record(s)</span>
                    </div>
                    <style>
                        .rj-reason { display:inline-block; max-width:360px; white-space:normal; color:#b23a57; font-size:12.5px; line-height:1.4; }
                        tr.rj-target td { background:#fdecf0 !important; }
                    </style>
                    <div style="overflow-x:auto">
                        <table id="withdrawaltable" style="width:100%">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>User</th>
                                    <th>Requested On</th>
                                    <th>Amount Requested</th>
                                    <th>Rejected On</th>
                                    <th>Reason</th>
                                    <th>Bank</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $w = 1; foreach ($withdrawals as $x): $reason = $rjReason($x); ?>
                                <tr id="wd-<?= (int) $x['id'] ?>">
                                    <td><span style="font-family:'DM Mono',monospace;font-size:12px;color:var(--wd-muted)"><?= $w++ ?></span></td>
                                    <td>
                                        <span class="user-name"><?= esc($x['first_name']) ?> <?= esc($x['last_name']) ?></span>
                                        <span class="user-email"><?= esc($x['email']) ?></span>
                                    </td>
                                    <td><span class="date-text"><?= esc($x['requested_at']) ?></span></td>
                                    <td><span class="amt"><span class="sym">₹</span><?= number_format((float) $x['amount_requested'], 2) ?></span></td>
                                    <td><span class="date-text"><?= esc($x['serviced_at'] ?? '—') ?></span></td>
                                    <td><span class="rj-reason"><?= $reason !== '' ? esc($reason) : '<span class="text-muted">No reason recorded</span>' ?></span></td>
                                    <td>
                                        <div class="bank-cell">
                                            <span class="bank-name"><?= esc($x['user_bank_name'] ?? '—') ?></span>
                                            <?php if (!empty($x['user_bank_account'])): ?><span class="bank-acct">····<?= esc(substr((string) $x['user_bank_account'], -4)) ?></span><?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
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
<script src="<?= base_url('assets/libs/datatables.net-buttons/js/buttons.flash.min.js') ?>"></script>
<script src="<?= base_url('assets/libs/datatables.net-buttons/js/buttons.print.min.js') ?>"></script>
<script src="<?= base_url('assets/libs/datatables.net-keytable/js/dataTables.keyTable.min.js') ?>"></script>
<script src="<?= base_url('assets/libs/datatables.net-select/js/dataTables.select.min.js') ?>"></script>
<script src="<?= base_url('assets/js/pages/datatables.init.js') ?>"></script>
<script src="<?= base_url('assets/js/app.js?v=20261026') ?>"></script>
<script>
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
        language:{search:'',searchPlaceholder:'Search rejected…',info:'Showing _START_–_END_ of _TOTAL_'},
        order:[[4,'desc']],
    });
    withdrawalMobile.addEventListener('change', event => {
        withdrawalTable.page.len(event.matches ? 5 : 10).draw();
    });
    // Opened from a notification (#wd-<id>): highlight that request.
    var m = /^#wd-(\d+)$/.exec(location.hash);
    var row = m && document.getElementById('wd-' + m[1]);
    if (row) { row.classList.add('rj-target'); row.scrollIntoView({block: 'center'}); }
});
</script>
</body>
</html>