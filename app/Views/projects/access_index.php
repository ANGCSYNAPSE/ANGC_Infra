<?= view('layouts/header'); ?>
    <link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="<?= base_url('assets/js/config.js');?>"></script>
</head>
<body>
<div id="wrapper">
    <?= view('layouts/topbar'); ?>
    <div class="left-side-menu"><div class="h-100" data-simplebar><?= view('layouts/sidemenu'); ?><div class="clearfix"></div></div></div>

    <div class="content-page"><div class="content"><div class="container-fluid">

        <div class="row"><div class="col-12"><div class="page-title-box">
            <h4 class="page-title">Project Access</h4>
            <p class="text-muted mb-0">Projects start private. You can open one to every member — but that cannot be undone.</p>
        </div></div></div>

        <?php if (session('success')): ?><div class="alert alert-success"><?= esc(session('success')) ?></div><?php endif; ?>
        <?php if (session('error')): ?><div class="alert alert-danger"><?= esc(session('error')) ?></div><?php endif; ?>

        <div class="row">
        <?php foreach ($projects as $p):
            $mode  = $p['access_mode'] ?? 'selected';
            $isAll = $mode === 'all';
            $count = $counts[(int) $p['id']] ?? 0;
        ?>
            <div class="col-md-6 col-xl-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5 class="mb-1"><?= esc($p['project_name']) ?></h5>
                                <div class="text-muted small">
                                    <?= esc($p['project_type']) ?> &middot; <?= esc($p['status']) ?>
                                </div>
                            </div>
                            <span class="badge <?= $isAll ? 'bg-success' : 'bg-warning text-dark' ?>">
                                <?= $isAll ? 'Open to all' : 'Private' ?>
                            </span>
                        </div>

                        <div class="mt-3 mb-3">
                            <?php if ($isAll): ?>
                                <div class="text-muted small">
                                    <i class="bi bi-people me-1"></i>Every member can see and buy this project.
                                    <div class="mt-1"><i class="bi bi-lock me-1"></i>Opening was one-way — this cannot be made private again.</div>
                                </div>
                            <?php else: ?>
                                <div class="<?= $count === 0 ? 'text-danger' : 'text-muted' ?> small">
                                    <i class="bi bi-person-check me-1"></i>
                                    <?php if ($count === 0): ?>
                                        <strong>No members have access</strong> — nobody can see or buy this project.
                                    <?php else: ?>
                                        <strong><?= $count ?></strong> member<?= $count === 1 ? '' : 's' ?> can see and buy this project.
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <a href="<?= site_url('projects/access/' . (int) $p['id']) ?>" class="btn btn-sm btn-primary">
                            <i class="bi bi-sliders me-1"></i>Manage access
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        </div>

    </div></div><?= view('layouts/footer.php') ?></div>
</div>
<?= view('layouts/offcanvas'); ?>
<script src="<?=site_url("assets/js/vendor.min.js")?>"></script>
<script src="<?=site_url("assets/js/app.js")?>"></script>
</body>
</html>
