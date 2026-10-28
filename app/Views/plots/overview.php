<?php
/**
 * PLOT-4 — plot inventory OVERVIEW.
 *
 * Inventory is owned per project: each plot-type project has its own plots,
 * its own numbering and its own layout map. This screen lists them all so a
 * multi-project operator sees every stock position before drilling into one.
 *
 * @var array $rows  [ ['project'=>..,'stats'=>..,'has_map'=>bool,'provisional'=>int], ... ]
 */
?>
<?= view('plots/_head', ['title' => $title ?? 'Plot Inventory']) ?>
<style>
    .proj-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(380px, 100%), 1fr)); gap: 20px; }
    .proj-card { background: var(--pp-surface); border: 1px solid var(--pp-border); border-radius: var(--pp-radius);
                 box-shadow: var(--pp-shadow); overflow: hidden; display: flex; flex-direction: column; }
    .proj-head { padding: 18px 22px 14px; border-bottom: 1px solid var(--pp-border); }
    .proj-head h3 { font-size: 1.05rem; font-weight: 700; color: var(--pp-text-primary); margin: 0 0 3px; letter-spacing: -.01em; }
    .proj-head .meta { font-size: .78rem; color: var(--pp-text-muted); display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
    .proj-body { padding: 18px 22px; flex: 1; }

    /* stock bar — one glance at how much of the project is still sellable */
    .bar { display: flex; height: 9px; border-radius: 100px; overflow: hidden; background: #eef1f6; margin-bottom: 14px; }
    .bar i { display: block; height: 100%; }
    .bar .av { background: #b6bfcc; } .bar .hd { background: #e2b84d; }
    .bar .bk { background: #555555; } .bar .sd { background: #e0453e; }

    .mini { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; }
    .mini div { text-align: center; }
    .mini .n { font-family: 'DM Mono', monospace; font-weight: 600; font-size: 1.05rem; color: var(--pp-text-primary); }
    .mini .l { font-size: .66rem; text-transform: uppercase; letter-spacing: .07em; color: var(--pp-text-muted); margin-top: 2px; }
    .mini .n.av { color: #5a6a85; } .mini .n.hd { color: var(--pp-warning); }
    .mini .n.bk { color: var(--pp-info); } .mini .n.sd { color: var(--pp-danger); }

    .proj-foot { padding: 14px 22px; background: #fafbfd; border-top: 1px solid var(--pp-border);
                 display: flex; gap: 8px; flex-wrap: wrap; }
    .tag { display: inline-flex; align-items: center; gap: 5px; font-size: .68rem; font-weight: 600;
           padding: 3px 9px; border-radius: 100px; }
    .tag.map  { background: var(--pp-success-bg); color: var(--pp-success); }
    .tag.nomap{ background: #f1f3f7; color: var(--pp-text-muted); }
    .tag.prov { background: var(--pp-warning-bg); color: var(--pp-warning); }
</style>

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

                    <div class="pp-page-header">
                        <div class="pp-title-group">
                            <h1>Plot Inventory</h1>
                            <div class="pp-breadcrumb">
                                <a href="javascript:void(0);">ANGC Infra</a>
                                <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                                <a href="<?= base_url('projects/list') ?>">Projects</a>
                                <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                                <span>All Plot Projects</span>
                            </div>
                        </div>
                        <div class="pp-header-actions">
                            <a href="<?= base_url('projects/create') ?>" class="pp-btn pp-btn-ghost">
                                <i class="bi bi-plus-lg"></i> New Project
                            </a>
                        </div>
                    </div>

                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius:var(--pp-radius-sm); border:none; background:var(--pp-success-bg); color:var(--pp-success);">
                            <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius:var(--pp-radius-sm); border:none; background:var(--pp-danger-bg); color:var(--pp-danger);">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (empty($rows)): ?>
                        <div class="pp-card">
                            <div class="pp-empty">
                                <i class="bi bi-grid-3x3-gap"></i>
                                <p class="mb-1"><strong>No plot-type projects yet.</strong></p>
                                <p class="mb-3">Set a project's type to <em>plot</em> to give it its own plot inventory.</p>
                                <p class="text-muted small mb-0">A project administrator can enable plot inventory from the project settings.</p>
                            </div>
                        </div>
                    <?php else: ?>

                        <div class="proj-grid">
                            <?php foreach ($rows as $r):
                                $p    = $r['project'];
                                $s    = $r['stats'];
                                $pid  = (int) $p['id'];
                                $unit = $p['project_size_unit'] ?? 'sq.yd';
                                $tot  = max(1, (int) $s['total_plots']);
                                $g    = static fn($k) => (int) ($s['by_status'][$k]['plots'] ?? 0);
                                $pct  = static fn($k) => round($g($k) / $tot * 100, 2);
                            ?>
                                <div class="proj-card">
                                    <div class="proj-head">
                                        <h3><?= esc($p['project_name']) ?></h3>
                                        <div class="meta">
                                            <span><i class="bi bi-hash"></i> Project <?= $pid ?></span>
                                            <span>·</span>
                                            <span><?= number_format($s['total_area'], 2) ?> <?= esc($unit) ?></span>
                                            <?php if ($r['has_map']): ?>
                                                <span class="tag map"><i class="bi bi-map-fill"></i> Map loaded</span>
                                            <?php else: ?>
                                                <span class="tag nomap"><i class="bi bi-map"></i> No map</span>
                                            <?php endif; ?>
                                            <?php if ($r['provisional'] > 0): ?>
                                                <span class="tag prov"><i class="bi bi-exclamation-triangle-fill"></i>
                                                    <?= number_format($r['provisional']) ?> provisional sizes</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <div class="proj-body">
                                        <?php if ($s['total_plots'] > 0): ?>
                                            <div class="bar" title="Stock position">
                                                <i class="av" style="width:<?= $pct('available') ?>%"></i>
                                                <i class="hd" style="width:<?= $pct('held') ?>%"></i>
                                                <i class="bk" style="width:<?= $pct('booked') ?>%"></i>
                                                <i class="sd" style="width:<?= $pct('sold') ?>%"></i>
                                            </div>
                                            <div class="mini">
                                                <div><div class="n av"><?= number_format($g('available')) ?></div><div class="l">Available</div></div>
                                                <div><div class="n hd"><?= number_format($g('held')) ?></div><div class="l">Held</div></div>
                                                <div><div class="n bk"><?= number_format($g('booked')) ?></div><div class="l">Booked</div></div>
                                                <div><div class="n sd"><?= number_format($g('sold')) ?></div><div class="l">Sold</div></div>
                                            </div>
                                        <?php else: ?>
                                            <p class="pp-sub mb-0" style="padding:8px 0;">
                                                <i class="bi bi-inbox"></i> No plots loaded yet — use
                                                <strong>Bulk Add / Import</strong> to create this project's inventory.
                                            </p>
                                        <?php endif; ?>
                                    </div>

                                    <div class="proj-foot">
                                        <a href="<?= base_url('projectplots/inventory?project_id=' . $pid) ?>" class="pp-btn pp-btn-primary">
                                            <i class="bi bi-list-ul"></i> Inventory
                                        </a>
                                        <?php if ($r['has_map']): ?>
                                            <a href="<?= base_url('projectplots/map?project_id=' . $pid) ?>" class="pp-btn pp-btn-ghost">
                                                <i class="bi bi-map"></i> Layout Map
                                            </a>
                                        <?php endif; ?>
                                        <a href="<?= base_url('projectplots/bulk?project_id=' . $pid) ?>" class="pp-btn pp-btn-ghost">
                                            <i class="bi bi-layers"></i> Bulk Add / Import
                                        </a>
                                        <a href="<?= base_url('projectplots/phases?project_id=' . $pid) ?>" class="pp-btn pp-btn-ghost">
                                            <i class="bi bi-flag"></i> Phases
                                        </a>
                                        <a href="<?= base_url('projectplots/mapmanage?project_id=' . $pid) ?>" class="pp-btn pp-btn-ghost">
                                            <i class="bi bi-bounding-box"></i> Map &amp; Schedule
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                    <?php endif; ?>

                </div>
            </div>
            <?= view('layouts/footer.php') ?>
        </div>
    </div>
    <?= view('layouts/offcanvas.php') ?>

    <script src="<?= site_url('assets/js/vendor.min.js') ?>"></script>
    <script src="<?= site_url('assets/js/app.js?v=20261026') ?>"></script>

<?= view('partials/confirm_dialog') ?>
</body>
</html>
