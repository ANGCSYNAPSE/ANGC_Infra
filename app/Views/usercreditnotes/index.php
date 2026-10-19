<?= view('layouts/header'); ?>
<link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />
<link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<script src="<?= base_url('assets/js/config.js');?>"></script>
<style>
    .ucn-stat { border:1px solid #e2e8f0; border-radius:10px; padding:14px 16px; background:#fff; }
    .ucn-stat .lbl { font-size:.66rem; text-transform:uppercase; letter-spacing:.5px; color:#94a3b8; }
    .ucn-stat .val { font-size:1.2rem; font-weight:800; color:#0f172a; }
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

                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box">
                            <h4 class="page-title">My Credit Notes</h4>
                            <div class="page-title-right">
                                <a href="<?= site_url('usercreditnotes/new') ?>" class="btn btn-sm btn-success">
                                    <i class="bi bi-plus-circle me-1"></i> Create Credit Note
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <?= view('layouts/_alerts') ?>

                <div class="row g-3 mb-2">
                    <div class="col-md-4"><div class="ucn-stat"><div class="lbl">Available to Issue</div><div class="val text-success">₹ <?= number_format((float) $available, 2) ?></div></div></div>
                    <div class="col-md-4"><div class="ucn-stat"><div class="lbl">Pure Withdrawal Balance</div><div class="val">₹ <?= number_format((float) $pureBalance, 2) ?></div></div></div>
                    <div class="col-md-4"><div class="ucn-stat"><div class="lbl">Already Issued (notes)</div><div class="val">₹ <?= number_format((float) $issuedTotal, 2) ?></div></div></div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Code</th>
                                        <th>Issued To</th>
                                        <th>Ref Code</th>
                                        <th>Value</th>
                                        <th>Used</th>
                                        <th>Expires</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($coupons)): ?>
                                        <tr><td colspan="8" class="text-center text-muted py-4">You have not issued any credit notes yet.</td></tr>
                                    <?php else: $i = 1; foreach ($coupons as $c): ?>
                                        <tr>
                                            <td><?= $i++ ?></td>
                                            <td><strong><?= esc($c['code']) ?></strong></td>
                                            <td><?= esc($c['description'] ?? '—') ?></td>
                                            <td><?php if (!empty($c['ref_code'])): ?><code><?= esc($c['ref_code']) ?></code><?php else: ?><span class="text-muted">—</span><?php endif; ?></td>
                                            <td>₹<?= number_format($c['value'], 2) ?></td>
                                            <td><?= esc($c['times_used']) ?> / <?= esc($c['usage_limit']) ?></td>
                                            <td><?= $c['expires_at'] ? date('d M Y', strtotime($c['expires_at'])) : '<span class="text-muted">N/A</span>' ?></td>
                                            <td>
                                                <?php if ($c['is_active'] && $c['times_used'] < 1): ?>
                                                    <span class="badge bg-success">Active</span>
                                                <?php elseif ($c['times_used'] >= 1): ?>
                                                    <span class="badge bg-secondary">Redeemed</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger">Inactive</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <?= view('layouts/footer.php') ?>
    </div>
</div>

<?= view('layouts/offcanvas'); ?>
<script src="<?=site_url("assets/js/vendor.min.js")?>"></script>
<script src="<?=site_url("assets/js/app.js")?>"></script>
</body>
</html>
