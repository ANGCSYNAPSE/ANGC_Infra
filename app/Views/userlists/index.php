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
            <h4 class="page-title">Member Lists</h4>
            <p class="text-muted mb-0">
                Save a group of members once and reuse it — to grant project access, and
                for emails and offers as those are built. Being on a list grants nothing by itself.
            </p>
        </div></div></div>

        <?php if (session('success')): ?><div class="alert alert-success"><?= esc(session('success')) ?></div><?php endif; ?>
        <?php if (session('error')): ?><div class="alert alert-danger"><?= esc(session('error')) ?></div><?php endif; ?>

        <div class="row">
            <div class="col-lg-4">
                <div class="card"><div class="card-body">
                    <h5 class="mb-3">New list</h5>
                    <form method="post" action="<?= site_url('userlists/create') ?>">
                        <?= csrf_field() ?>
                        <div class="mb-2">
                            <label class="form-label" for="nl_name">Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nl_name" name="name" maxlength="120" required
                                   placeholder="e.g. Early access — Nova Grid">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="nl_desc">Description</label>
                            <input type="text" class="form-control" id="nl_desc" name="description" maxlength="255"
                                   placeholder="What this group is for">
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Create list</button>
                    </form>
                </div></div>
            </div>

            <div class="col-lg-8">
                <div class="card"><div class="card-body">
                    <h5 class="mb-3">Your lists</h5>
                    <?php if (empty($lists)): ?>
                        <p class="text-muted mb-0">No lists yet. Create one on the left.</p>
                    <?php else: ?>
                    <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light"><tr><th>List</th><th class="text-center">Members</th><th>Created</th><th></th></tr></thead>
                        <tbody>
                        <?php foreach ($lists as $l): $archived = (int) $l['is_archived'] === 1; ?>
                            <tr class="<?= $archived ? 'opacity-50' : '' ?>">
                                <td>
                                    <a href="<?= site_url('userlists/' . (int) $l['id']) ?>" class="fw-bold text-decoration-none">
                                        <?= esc($l['name']) ?>
                                    </a>
                                    <?php if ($archived): ?><span class="badge bg-secondary ms-1">Archived</span><?php endif; ?>
                                    <?php if (!empty($l['description'])): ?>
                                        <div class="text-muted small"><?= esc($l['description']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center"><span class="badge bg-primary"><?= (int) $l['member_count'] ?></span></td>
                                <td class="small text-muted">
                                    <?= esc(date('d M Y', strtotime($l['created_at']))) ?>
                                    <?php if (!empty($l['created_by_name'])): ?>
                                        <div>by <?= esc($l['created_by_name']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <a href="<?= site_url('userlists/' . (int) $l['id']) ?>" class="btn btn-sm btn-outline-primary">Open</a>
                                    <form method="post" action="<?= site_url('userlists/' . (int) $l['id'] . '/archive') ?>" class="d-inline m-0">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="archive" value="<?= $archived ? '0' : '1' ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-secondary">
                                            <?= $archived ? 'Restore' : 'Archive' ?>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                    </div>
                    <?php endif; ?>
                </div></div>
            </div>
        </div>

    </div></div><?= view('layouts/footer.php') ?></div>
</div>
<?= view('layouts/offcanvas'); ?>
<script src="<?=site_url("assets/js/vendor.min.js")?>"></script>
<script src="<?=site_url("assets/js/app.js")?>"></script>
</body>
</html>
