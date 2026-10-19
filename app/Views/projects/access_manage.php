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

    <?php $mode = $project['access_mode'] ?? 'selected'; $isAll = $mode === 'all'; $pid = (int) $project['id']; ?>

        <div class="row"><div class="col-12"><div class="page-title-box d-flex justify-content-between align-items-center">
            <div>
                <h4 class="page-title mb-1"><?= esc($project['project_name']) ?> &mdash; access</h4>
                <p class="text-muted mb-0"><?= esc($project['project_type']) ?> &middot; status <?= esc($project['status']) ?></p>
            </div>
            <a href="<?= site_url('projects/access') ?>" class="btn btn-sm btn-light"><i class="bi bi-arrow-left me-1"></i>All projects</a>
        </div></div></div>

        <?php if (session('success')): ?><div class="alert alert-success"><?= esc(session('success')) ?></div><?php endif; ?>
        <?php if (session('error')): ?><div class="alert alert-danger"><?= esc(session('error')) ?></div><?php endif; ?>

        <!-- Mode -->
        <div class="card"><div class="card-body">
            <h5 class="mb-3">Who can see and buy this project?</h5>

            <?php if ($isAll): ?>
                <!-- Opening a project is one-way, so once it is open there is no
                     control to render — only an explanation of the state and the
                     right lever for stopping sales. Showing a disabled radio the
                     admin can never use would just invite them to try. -->
                <div class="d-flex align-items-start gap-3">
                    <div class="badge bg-success mt-1">Open to all</div>
                    <div>
                        <div class="fw-bold mb-1">Every member can see and buy this project.</div>
                        <div class="text-muted small" style="max-width:640px;">
                            This cannot be reversed. Members have seen the project on their purchase
                            page and may have planned around it, so withdrawing it is not a settings
                            change. To stop <em>new</em> purchases, set the project&rsquo;s status to
                            <strong>Disabled</strong> instead — existing buyers keep their records and
                            can still pay off any balance.
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="d-flex align-items-start gap-3 mb-3">
                    <div class="badge bg-warning text-dark mt-1">Private</div>
                    <div>
                        <div class="fw-bold mb-1">Only the members you list can see and buy this project.</div>
                        <div class="text-muted small">Every project starts private. Nobody else can see it on their purchase page.</div>
                    </div>
                </div>

                <form method="post" action="<?= site_url('projects/access/mode') ?>"
                      data-confirm="Open &ldquo;<?= esc($project['project_name']) ?>&rdquo; to every member?"
                      data-confirm-title="Open this project to everyone"
                      data-confirm-detail="This cannot be undone — an open project cannot be made private again. All 
                                           members will see it on their purchase page and can buy it. To stop new 
                                           purchases later you would have to set the project's status to Disabled."
                      data-confirm-tone="danger"
                      data-confirm-ok="Open to everyone">
                    <?= csrf_field() ?>
                    <input type="hidden" name="project_id" value="<?= $pid ?>">
                    <input type="hidden" name="access_mode" value="all">
                    <button type="submit" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-unlock me-1"></i>Open to every member
                    </button>
                    <span class="text-muted small ms-2">One-way — this cannot be undone.</span>
                </form>

                <?php if (empty($members)): ?>
                    <div class="alert alert-warning mt-3 mb-0">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        <strong>No members have been granted access</strong>, so nobody can see or buy this project yet.
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div></div>

        <?php if ($isAll): ?>
            <!-- Open to everyone: there is nothing to select, so the selection UI is
                 not rendered at all. Offering a member picker whose result is
                 ignored invites the reasonable question of what it is for. -->
            <div class="card"><div class="card-body text-center py-5">
                <i class="bi bi-people" style="font-size:2.2rem;color:#94a3b8;"></i>
                <h5 class="mt-3 mb-2">Open to every member</h5>
                <p class="text-muted mb-3" style="max-width:520px;margin:0 auto;">
                    Every member already sees <strong><?= esc($project['project_name']) ?></strong>
                    on the purchase page and can buy it. Nobody needs to be granted access individually.
                </p>
                <!-- This used to say "set Only selected members above" — a control
                     that does not exist, because opening is one-way. The page
                     contradicted itself and left the admin with nothing to do.
                     Say what CAN be done, and link to it. -->
                <p class="text-muted small mb-3" style="max-width:520px;margin:0 auto;">
                    Opening was one-way, so access cannot be narrowed again. To stop <em>new</em>
                    purchases, set the project&rsquo;s status to <strong>Disabled</strong> &mdash;
                    existing buyers keep their records and can still pay off any balance.
                </p>
                <a href="<?= site_url('projects/update/' . $pid) ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-gear me-1"></i>Open project settings
                </a>
                <?php if (!empty($members)): ?>
                    <p class="text-muted small mt-3 mb-0">
                        <?= count($members) ?> earlier grant<?= count($members) === 1 ? ' is' : 's are' ?> kept on file for the record.
                    </p>
                <?php endif; ?>
            </div></div>
        <?php else: ?>
        <div class="row">
            <!-- Who has access -->
            <div class="col-lg-6">
                <div class="card h-100"><div class="card-body">
                    <h5 class="mb-3">Members with access <span class="badge bg-secondary"><?= count($members) ?></span></h5>

                    <?php if (empty($members)): ?>
                        <p class="text-muted mb-0">Nobody has been granted access yet.</p>
                    <?php else: ?>
                        <div class="table-responsive" style="max-height:460px;overflow-y:auto;">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="table-light"><tr><th>Member</th><th>Granted</th><th></th></tr></thead>
                            <tbody>
                            <?php foreach ($members as $m): ?>
                                <tr>
                                    <td>
                                        <?= esc($m['member'] ?: '—') ?>
                                        <div class="text-muted small"><?= esc($m['email'] ?: $m['mobile'] ?: $m['ref_code']) ?></div>
                                    </td>
                                    <td class="small">
                                        <?= esc(date('d M Y', strtotime($m['granted_at']))) ?>
                                        <?php if (!empty($m['granted_by_name'])): ?>
                                            <div class="text-muted">by <?= esc($m['granted_by_name']) ?></div>
                                        <?php endif; ?>
                                        <?php if (!empty($m['note'])): ?>
                                            <div class="text-muted fst-italic"><?= esc($m['note']) ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <form method="post" action="<?= site_url('projects/access/revoke') ?>" class="m-0"
                                              data-confirm="Remove access for <?= esc($m['member'] ?: 'this member') ?>?"
                                              data-confirm-title="Remove project access"
                                              data-confirm-detail="Anything they already purchased is unaffected and they can still pay off any outstanding balance. They just cannot make a NEW purchase in this project."
                                              data-confirm-tone="danger"
                                              data-confirm-ok="Remove access">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="project_id" value="<?= $pid ?>">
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

                    <!-- Search is live. It used to be a GET form that reloaded the page,
                         which discarded every box already ticked — so building a
                         selection across two searches was impossible and the admin
                         ended up granting one member at a time. The basket below
                         survives typing. -->
                    <?php if (!empty($userLists)): ?>
                    <!-- Apply a saved list. Writes ordinary per-member grants, so a
                         permission never has to be traced back to a list to be
                         understood, and editing the list later changes nothing. -->
                    <form method="post" action="<?= site_url('projects/access/grant-list') ?>" class="mb-3"
                          data-confirm="Grant access to everyone on the selected list?"
                          data-confirm-title="Apply a member list"
                          data-confirm-detail="This grants each member individually. Editing the list afterwards will not change anyone's access."
                          data-confirm-tone="primary"
                          data-confirm-ok="Grant access">
                        <?= csrf_field() ?>
                        <input type="hidden" name="project_id" value="<?= $pid ?>">
                        <label class="form-label small fw-bold text-muted mb-1">Add everyone on a list</label>
                        <div class="input-group input-group-sm">
                            <select class="form-select" name="list_id" required>
                                <option value="">Choose a member list…</option>
                                <?php foreach ($userLists as $ul): ?>
                                    <option value="<?= (int) $ul['id'] ?>">
                                        <?= esc($ul['name']) ?> (<?= (int) $ul['member_count'] ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="btn btn-outline-primary">Apply</button>
                        </div>
                    </form>
                    <hr class="my-3">
                    <?php endif; ?>

                    <div class="input-group input-group-sm mb-2">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control" id="pa_search"
                               placeholder="Start typing a name, email, mobile or referral code"
                               autocomplete="off" value="<?= esc($search) ?>">
                        <button class="btn btn-outline-secondary" type="button" id="pa_clear">Clear</button>
                    </div>
                    <div class="text-muted small mb-2" id="pa_status">&nbsp;</div>

                    <form method="post" action="<?= site_url('projects/access/grant') ?>" id="grantForm">
                        <?= csrf_field() ?>
                        <input type="hidden" name="project_id" value="<?= $pid ?>">
                        <div id="pa_hidden"></div>

                        <div class="table-responsive" style="max-height:320px;overflow-y:auto;">
                        <table class="table table-sm table-hover align-middle mb-0" id="pa_table">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:34px;"><input type="checkbox" class="form-check-input" id="pa_all" title="Select all shown"></th>
                                    <th>Member</th>
                                </tr>
                            </thead>
                            <tbody id="pa_results">
                            <?php foreach ($candidates as $c): ?>
                                <tr data-id="<?= (int) $c['id'] ?>">
                                    <td><input type="checkbox" class="form-check-input pa-chk"
                                               value="<?= (int) $c['id'] ?>"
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

                        <div class="mt-3 p-2 rounded" id="pa_basket_wrap"
                             style="background:#f6f8fc;border:1px solid #e4e8f0;display:none;">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="small fw-bold text-muted">Selected</span>
                                <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none" id="pa_clearsel">Clear all</button>
                            </div>
                            <div id="pa_basket" class="d-flex flex-wrap gap-1"></div>
                        </div>

                        <div class="mt-3">
                            <input type="text" class="form-control form-control-sm mb-2" name="note" maxlength="255"
                                   placeholder="Note (optional) — e.g. approved by sales head, 4 Aug">
                            <button type="submit" class="btn btn-primary btn-sm" id="grantBtn" disabled>
                                <i class="bi bi-person-plus me-1"></i>Grant access to <span id="grantCount">0</span> selected
                            </button>
                        </div>
                    </form>

                    <noscript>
                        <div class="alert alert-warning mt-3 mb-0 small">
                            Live search needs JavaScript.
                        </div>
                    </noscript>
                </div></div>
            </div>
        </div>
        <?php endif; ?>

    </div></div><?= view('layouts/footer.php') ?></div>
</div>
<?= view('layouts/offcanvas'); ?>
<script src="<?=site_url("assets/js/vendor.min.js")?>"></script>
<script src="<?=site_url("assets/js/app.js")?>"></script>
<script>
<?php
    // Shared with the member-list screen — see partials/member_picker_js.
    echo view('partials/member_picker_js', [
        'searchUrl' => site_url('projects/access/search/' . $pid),
        'title'     => 'Grant project access',
        'question'  => 'Give {n} member{s} access to this project?',
        'okLabel'   => 'Grant access',
    ]);
?>
</script>
</body>
</html>
