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
    <?php $lid = (int) $list['id']; ?>

        <div class="row"><div class="col-12"><div class="page-title-box d-flex justify-content-between align-items-center">
            <div>
                <h4 class="page-title mb-1"><?= esc($list['name']) ?></h4>
                <p class="text-muted mb-0">
                    <?= count($members) ?> member<?= count($members) === 1 ? '' : 's' ?>
                    <?php if (!empty($list['description'])): ?> &middot; <?= esc($list['description']) ?><?php endif; ?>
                </p>
            </div>
            <a href="<?= site_url('userlists') ?>" class="btn btn-sm btn-light"><i class="bi bi-arrow-left me-1"></i>All lists</a>
        </div></div></div>

        <?php if (session('success')): ?><div class="alert alert-success"><?= esc(session('success')) ?></div><?php endif; ?>
        <?php if (session('error')): ?><div class="alert alert-danger"><?= esc(session('error')) ?></div><?php endif; ?>

        <div class="alert alert-light border">
            <i class="bi bi-info-circle me-1"></i>
            Being on this list grants nothing on its own. Applying it — to project access, for
            instance — writes a separate permission per member, so editing the list afterwards
            does not change anyone's access.
        </div>

        <div class="row">
            <!-- Members -->
            <div class="col-lg-6">
                <div class="card h-100"><div class="card-body">
                    <h5 class="mb-3">Members <span class="badge bg-secondary"><?= count($members) ?></span></h5>
                    <?php if (empty($members)): ?>
                        <p class="text-muted mb-0">Nobody on this list yet.</p>
                    <?php else: ?>
                        <div class="table-responsive" style="max-height:460px;overflow-y:auto;">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="table-light"><tr><th>Member</th><th>Added</th><th></th></tr></thead>
                            <tbody>
                            <?php foreach ($members as $m): ?>
                                <tr>
                                    <td>
                                        <?= esc($m['member'] ?: '—') ?>
                                        <div class="text-muted small"><?= esc($m['email'] ?: $m['mobile'] ?: $m['ref_code']) ?></div>
                                    </td>
                                    <td class="small">
                                        <?= esc(date('d M Y', strtotime($m['added_at']))) ?>
                                        <?php if (!empty($m['added_by_name'])): ?>
                                            <div class="text-muted">by <?= esc($m['added_by_name']) ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <form method="post" action="<?= site_url('userlists/members/remove') ?>" class="m-0"
                                              data-confirm="Remove <?= esc($m['member'] ?: 'this member') ?> from “<?= esc($list['name']) ?>”?"
                                              data-confirm-title="Remove from list"
                                              data-confirm-detail="Anything this list was already used for — project access, for instance — is unchanged."
                                              data-confirm-tone="warning"
                                              data-confirm-ok="Remove">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="list_id" value="<?= $lid ?>">
                                            <input type="hidden" name="user_id" value="<?= (int) $m['user_id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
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

            <!-- Add members -->
            <div class="col-lg-6">
                <div class="card h-100"><div class="card-body">
                    <h5 class="mb-3">Add members</h5>

                    <div class="input-group input-group-sm mb-2">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control" id="pa_search"
                               placeholder="Start typing a name, email, mobile or referral code" autocomplete="off">
                        <button class="btn btn-outline-secondary" type="button" id="pa_clear">Clear</button>
                    </div>
                    <div class="text-muted small mb-2" id="pa_status">&nbsp;</div>

                    <form method="post" action="<?= site_url('userlists/members/add') ?>" id="grantForm">
                        <?= csrf_field() ?>
                        <input type="hidden" name="list_id" value="<?= $lid ?>">
                        <div id="pa_hidden"></div>

                        <div class="table-responsive" style="max-height:320px;overflow-y:auto;">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr><th style="width:34px;"><input type="checkbox" class="form-check-input" id="pa_all" title="Select all shown"></th><th>Member</th></tr>
                            </thead>
                            <tbody id="pa_results">
                            <?php foreach ($candidates as $c): ?>
                                <tr data-id="<?= (int) $c['id'] ?>">
                                    <td><input type="checkbox" class="form-check-input pa-chk" value="<?= (int) $c['id'] ?>"
                                               data-name="<?= esc($c['member'] ?: ('Member #' . $c['id'])) ?>"></td>
                                    <td>
                                        <?= esc($c['member'] ?: '—') ?>
                                        <div class="text-muted small"><?= esc($c['email'] ?: $c['mobile'] ?: $c['ref_code']) ?></div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                        </div>

                        <div class="mt-3 p-2 rounded" id="pa_basket_wrap" style="background:#f6f8fc;border:1px solid #e4e8f0;display:none;">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="small fw-bold text-muted">Selected</span>
                                <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none" id="pa_clearsel">Clear all</button>
                            </div>
                            <div id="pa_basket" class="d-flex flex-wrap gap-1"></div>
                        </div>

                        <div class="mt-3">
                            <input type="text" class="form-control form-control-sm mb-2" name="note" maxlength="255"
                                   placeholder="Note (optional)">
                            <button type="submit" class="btn btn-primary btn-sm" id="grantBtn" disabled>
                                <i class="bi bi-person-plus me-1"></i>Add <span id="grantCount">0</span> to this list
                            </button>
                        </div>
                    </form>
                </div></div>
            </div>
        </div>

        <!-- Rename / delete -->
        <div class="card"><div class="card-body">
            <h5 class="mb-3">List details</h5>
            <form method="post" action="<?= site_url('userlists/' . $lid . '/update') ?>" class="row g-2 align-items-end">
                <?= csrf_field() ?>
                <div class="col-md-4">
                    <label class="form-label" for="ed_name">Name</label>
                    <input type="text" class="form-control form-control-sm" id="ed_name" name="name"
                           maxlength="120" value="<?= esc($list['name']) ?>" required>
                </div>
                <div class="col-md-5">
                    <label class="form-label" for="ed_desc">Description</label>
                    <input type="text" class="form-control form-control-sm" id="ed_desc" name="description"
                           maxlength="255" value="<?= esc($list['description'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-sm btn-primary">Save</button>
                    <!-- Delete lives OUTSIDE this form: nesting forms is invalid HTML and
                         the inner one is silently dropped by the parser, so this button
                         would otherwise have submitted the RENAME form to the rename URL. -->
                    <button type="submit" form="deleteListForm" class="btn btn-sm btn-outline-danger">Delete</button>
                </div>
            </form>

            <form method="post" id="deleteListForm" action="<?= site_url('userlists/' . $lid . '/delete') ?>" class="d-none"
                  data-confirm="Delete the list “<?= esc($list['name']) ?>”?"
                  data-confirm-title="Delete list"
                  data-confirm-detail="Project access already granted through this list is unaffected — the list is only a saved selection."
                  data-confirm-tone="danger"
                  data-confirm-ok="Delete list">
                <?= csrf_field() ?>
            </form>
        </div></div>

    </div></div><?= view('layouts/footer.php') ?></div>
</div>
<?= view('layouts/offcanvas'); ?>
<script src="<?=site_url("assets/js/vendor.min.js")?>"></script>
<script src="<?=site_url("assets/js/app.js")?>"></script>
<script>
<?php
    // Same picker as project access: live search with a basket that survives
    // typing. Rendered from a shared partial so the two screens cannot drift.
    echo view('partials/member_picker_js', [
        'searchUrl' => site_url('userlists/search/' . $lid),
        'verb'      => 'Add',
        'title'     => 'Add to list',
        'question'  => 'Add {n} member{s} to this list?',
        'okLabel'   => 'Add to list',
    ]);
?>
</script>
</body>
</html>
