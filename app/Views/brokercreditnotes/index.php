<?= view('layouts/header'); ?>
<link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />
<link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<script src="<?= base_url('assets/js/config.js');?>"></script>
<style>
    .bcn-stat { border:1px solid #e2e8f0; border-radius:10px; padding:14px 16px; background:#fff; height:100%; }
    .bcn-stat .lbl { font-size:.66rem; text-transform:uppercase; letter-spacing:.5px; color:#94a3b8; }
    .bcn-stat .val { font-size:1.35rem; font-weight:800; color:#0f172a; }
    .bcn-code { font-family:ui-monospace,SFMono-Regular,Menlo,monospace; font-weight:700; }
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
                                <?php if (!empty($notes)): ?>
                                    <a href="<?= site_url('brokercreditnotes/download/pdf') ?>" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-file-earmark-pdf me-1"></i> PDF
                                    </a>
                                    <a href="<?= site_url('brokercreditnotes/download/csv') ?>" class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-file-earmark-spreadsheet me-1"></i> CSV
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <?= view('layouts/_alerts') ?>

                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-1"></i>
                    These credit notes were issued to you. Share a code with any broker <strong>in your team
                    (your downline)</strong> &mdash; when they register, the note covers
                    ₹<?= number_format((float) $summary['value_each'], 0) ?> of the registration fee, so they pay only
                    the small balance. Redeemed notes show who used them below.
                </div>

                <div class="row g-3 mb-2">
                    <div class="col-6 col-md-3"><div class="bcn-stat"><div class="lbl">Total Issued</div><div class="val"><?= (int) $summary['total'] ?></div></div></div>
                    <div class="col-6 col-md-3"><div class="bcn-stat"><div class="lbl">Available</div><div class="val text-success"><?= (int) $summary['unused'] ?></div></div></div>
                    <div class="col-6 col-md-3"><div class="bcn-stat"><div class="lbl">Redeemed</div><div class="val text-primary"><?= (int) $summary['used'] ?></div></div></div>
                    <div class="col-6 col-md-3"><div class="bcn-stat"><div class="lbl">Expired</div><div class="val text-muted"><?= (int) $summary['expired'] ?></div></div></div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Code</th>
                                        <th>Value</th>
                                        <th>Status</th>
                                        <th>Redeemed By</th>
                                        <th>Redeemed On</th>
                                        <th>Expires</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($notes)): ?>
                                        <tr><td colspan="7" class="text-center text-muted py-4">No credit notes have been issued to you yet.</td></tr>
                                    <?php else: $i = 1; foreach ($notes as $n): ?>
                                        <tr>
                                            <td><?= $i++ ?></td>
                                            <td><span class="bcn-code"><?= esc($n['code']) ?></span></td>
                                            <td>₹<?= number_format($n['value'], 2) ?></td>
                                            <td>
                                                <?php
                                                    $badge = ['Available' => 'success', 'Redeemed' => 'primary', 'Expired' => 'secondary', 'Inactive' => 'danger'][$n['status']] ?? 'secondary';
                                                ?>
                                                <span class="badge bg-<?= $badge ?>"><?= esc($n['status']) ?></span>
                                            </td>
                                            <td>
                                                <?php if ($n['redeemed']): ?>
                                                    <?= esc($n['redeemer_name'] ?: '—') ?>
                                                    <?php if (!empty($n['redeemer_ref'])): ?><br><code class="small"><?= esc($n['redeemer_ref']) ?></code><?php endif; ?>
                                                <?php else: ?>
                                                    <span class="text-muted">—</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= $n['redeemed_at'] ? date('d M Y, H:i', strtotime($n['redeemed_at'])) : '<span class="text-muted">—</span>' ?></td>
                                            <td><?= $n['expires_at'] ? date('d M Y', strtotime($n['expires_at'])) : '<span class="text-muted">N/A</span>' ?></td>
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
