<?= view('layouts/header'); ?>
<link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />
<link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<script src="<?= base_url('assets/js/config.js');?>"></script>
<style>
    .brk-code { font-family:ui-monospace,SFMono-Regular,Menlo,monospace; }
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
                            <h4 class="page-title">Rank Upgrades</h4>
                            <div class="page-title-right">
                                <?php if (!empty($brokerRank)): ?>
                                    <span class="badge bg-primary">Your rank: <?= esc($brokerRank['rank_name']) ?> (<?= number_format($brokerRank['rank_value'], 2) ?>%)</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <?= view('layouts/_alerts') ?>

                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-1"></i>
                    You can upgrade the rank of members in <strong>your own downline</strong> — upward only, and only
                    <strong>up to one rank below your own</strong> (<?= !empty($brokerRank) ? esc($brokerRank['rank_name']) : '—' ?>).
                    Members already at or above that ceiling have no upgrade options.
                    <?php if (!empty($ladderName)): ?>
                        <br>Ranks shown are the <strong><?= esc($ladderName) ?></strong> ladder.
                    <?php endif; ?>
                </div>

                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Member</th>
                                        <th>Ref Code</th>
                                        <th>Type</th>
                                        <th>Current Rank</th>
                                        <th>Upgrade To</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($members)): ?>
                                        <tr><td colspan="7" class="text-center text-muted py-4">You have no downline members to upgrade yet.</td></tr>
                                    <?php else: $i = 1; foreach ($members as $m): ?>
                                        <tr>
                                            <td><?= $i++ ?></td>
                                            <td><?= esc($m['name']) ?></td>
                                            <td><code class="brk-code"><?= esc($m['ref_code']) ?></code></td>
                                            <td><span class="badge bg-light text-dark"><?= esc($m['type']) ?></span></td>
                                            <td><?= esc($m['rank_name']) ?></td>
                                            <?php if (empty($m['targets'])): ?>
                                                <td colspan="2" class="text-muted small">No upgrade available</td>
                                            <?php else: ?>
                                                <td colspan="2">
                                                    <form method="post" action="<?= site_url('brokerrank/upgrade') ?>" class="d-flex gap-2 align-items-center justify-content-end m-0">
                                                        <?= csrf_field() ?>
                                                        <input type="hidden" name="user_id" value="<?= (int) $m['id'] ?>">
                                                        <select name="rank_id" class="form-select form-select-sm" required style="min-width:180px;">
                                                            <?php foreach ($m['targets'] as $t): ?>
                                                                <option value="<?= (int) $t['rank_id'] ?>"><?= esc($t['rank_name']) ?> (<?= number_format($t['rank_value'], 2) ?>%)</option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                        <button type="submit" class="btn btn-sm btn-success"
                                                                data-confirm="Upgrade <?= esc($m['name'], 'attr') ?> to the selected rank? This cannot be self-reversed." data-confirm-title="Upgrade rank" data-confirm-tone="warning" data-confirm-ok="Upgrade">
                                                            <i class="bi bi-arrow-up-circle me-1"></i>Upgrade
                                                        </button>
                                                    </form>
                                                </td>
                                            <?php endif; ?>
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
