<?php
/**
 * PLOT-4 — plot inventory list.
 *
 * @var array      $projects  plot-type projects (for the project switcher)
 * @var array|null $project   the project being managed
 * @var array      $plots     rows from ProjectPlotModel::listForAdmin()
 * @var array      $stats     ProjectPlotModel::statsForProject()
 * @var array      $blocks
 * @var array      $sizes
 * @var array      $filters
 */
$unit      = $project['project_size_unit'] ?? 'sq.yd';
$projectId = (int) ($project['id'] ?? 0);
$now       = time();

$qs = static function (array $over) use ($filters, $projectId) {
    $base = [
        'project_id' => $projectId,
        'status'     => $filters['status'] ?? '',
        'block'      => $filters['block']  ?? '',
        'size'       => $filters['size']   ?? '',
        'q'          => $filters['q']      ?? '',
    ];
    return http_build_query(array_filter(array_merge($base, $over), static fn($v) => $v !== '' && $v !== null));
};
?>
<?= view('plots/_head', ['title' => $title ?? 'Plot Inventory']) ?>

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
                            <h1><?= $project ? esc($project['project_name']) : 'Plot Inventory' ?></h1>
                            <div class="pp-breadcrumb">
                                <a href="javascript:void(0);">ANGC Infra</a>
                                <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                                <a href="<?= base_url('projectplots') ?>">Plot Inventory</a>
                                <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                                <span><?= $project ? esc($project['project_name']) : 'Plots' ?></span>
                            </div>
                        </div>
                        <?php if ($project): ?>
                            <div class="pp-header-actions">
                                <a href="<?= base_url('projectplots') ?>" class="pp-btn pp-btn-ghost"
                                   title="Every project keeps its own separate plot inventory">
                                    <i class="bi bi-grid"></i> All Projects
                                </a>
                                <a href="<?= base_url('projectplots/reclaim?project_id=' . $projectId) ?>" class="pp-btn pp-btn-ghost"
                                   title="Free any hold whose 30-minute timer has run out">
                                    <i class="bi bi-arrow-counterclockwise"></i> Reclaim Expired Holds
                                </a>
                                <a href="<?= base_url('projectplots/map?project_id=' . $projectId) ?>" class="pp-btn pp-btn-ghost">
                                    <i class="bi bi-map"></i> Layout Map
                                </a>
                                <a href="<?= base_url('projectplots/phases?project_id=' . $projectId) ?>" class="pp-btn pp-btn-ghost">
                                    <i class="bi bi-flag"></i> Release Phases
                                </a>
                                <a href="<?= base_url('projectplots/mapmanage?project_id=' . $projectId) ?>" class="pp-btn pp-btn-ghost">
                                    <i class="bi bi-bounding-box"></i> Map &amp; Schedule
                                </a>
                                <a href="<?= base_url('projectplots/export?' . $qs([])) ?>" class="pp-btn pp-btn-ghost">
                                    <i class="bi bi-download"></i> Export CSV
                                </a>
                                <a href="<?= base_url('projectplots/bulk?project_id=' . $projectId) ?>" class="pp-btn pp-btn-ghost">
                                    <i class="bi bi-layers"></i> Bulk Add / Import
                                </a>
                                <a href="<?= base_url('projectplots/create?project_id=' . $projectId) ?>" class="pp-btn pp-btn-primary">
                                    <i class="bi bi-plus-lg"></i> Add Plot
                                </a>
                            </div>
                        <?php endif; ?>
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

                    <?php if (empty($projects)): ?>

                        <div class="pp-card">
                            <div class="pp-empty">
                                <i class="bi bi-grid-3x3-gap"></i>
                                <p class="mb-1"><strong>No plot-type projects yet.</strong></p>
                                <p class="mb-3">Plot inventory applies to projects whose type is <em>plot</em>.</p>
                                <p class="text-muted small mb-0">A project administrator can enable plot inventory from the project settings.</p>
                            </div>
                        </div>

                    <?php else: ?>

                        <!-- ── Summary tiles ───────────────────────────────── -->
                        <div class="pp-stat-grid">
                            <?php
                            $tiles = [
                                'available' => ['Available', 'bi-unlock'],
                                'held'      => ['Held (in checkout)', 'bi-hourglass-split'],
                                'booked'    => ['Booked', 'bi-bookmark-check'],
                                'sold'      => ['Sold', 'bi-patch-check'],
                            ];
                            foreach ($tiles as $key => [$label, $icon]):
                                $s = $stats['by_status'][$key] ?? ['plots' => 0, 'area' => 0];
                            ?>
                                <div class="pp-stat <?= $key ?>">
                                    <div class="pp-stat-label"><i class="bi <?= $icon ?>"></i> <?= $label ?></div>
                                    <div class="pp-stat-value"><?= number_format($s['plots']) ?></div>
                                    <div class="pp-stat-sub"><?= number_format($s['area'], 2) ?> <?= esc($unit) ?></div>
                                </div>
                            <?php endforeach; ?>
                            <div class="pp-stat">
                                <div class="pp-stat-label"><i class="bi bi-map"></i> Total Inventory</div>
                                <div class="pp-stat-value"><?= number_format($stats['total_plots']) ?></div>
                                <div class="pp-stat-sub"><?= number_format($stats['total_area'], 2) ?> <?= esc($unit) ?></div>
                            </div>
                        </div>

                        <div class="pp-card">
                            <div class="pp-card-header">
                                <div class="pp-card-title">
                                    <div class="pp-card-title-icon"><i class="bi bi-grid-3x3-gap-fill"></i></div>
                                    <?= esc($project['project_name'] ?? 'Plots') ?>
                                </div>
                                <span class="pp-sub">
                                    Holds expire automatically after <?= \App\Models\ProjectPlotModel::HOLD_MINUTES ?> minutes.
                                </span>
                            </div>

                            <!-- ── Filters ─────────────────────────────────── -->
                            <form method="get" action="<?= base_url('projectplots/inventory') ?>" class="pp-filters">
                                <div class="f">
                                    <label for="project_id">Project</label>
                                    <select name="project_id" id="project_id" onchange="this.form.submit()">
                                        <?php foreach ($projects as $p): ?>
                                            <option value="<?= (int) $p['id'] ?>" <?= $projectId === (int) $p['id'] ? 'selected' : '' ?>>
                                                <?= esc($p['project_name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="f">
                                    <label for="status">Status</label>
                                    <select name="status" id="status">
                                        <option value="">All</option>
                                        <?php foreach (['available', 'held', 'booked', 'sold'] as $s): ?>
                                            <option value="<?= $s ?>" <?= ($filters['status'] ?? '') === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="f">
                                    <label for="block">Block</label>
                                    <select name="block" id="block">
                                        <option value="">All</option>
                                        <?php foreach ($blocks as $b): ?>
                                            <option value="<?= esc($b, 'attr') ?>" <?= ($filters['block'] ?? '') === $b ? 'selected' : '' ?>><?= esc($b) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="f">
                                    <label for="khasra">Khasra</label>
                                    <select name="khasra" id="khasra">
                                        <option value="">All</option>
                                        <?php foreach ($khasras ?? [] as $k): ?>
                                            <option value="<?= esc($k, 'attr') ?>" <?= ($filters['khasra'] ?? '') === $k ? 'selected' : '' ?>><?= esc($k) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="f">
                                    <label for="size">Size</label>
                                    <select name="size" id="size">
                                        <option value="">All</option>
                                        <?php foreach ($sizes as $sz): ?>
                                            <option value="<?= $sz ?>" <?= (string) ($filters['size'] ?? '') === (string) $sz ? 'selected' : '' ?>>
                                                <?= rtrim(rtrim(number_format($sz, 2), '0'), '.') ?> <?= esc($unit) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="f" style="flex:1; min-width:180px;">
                                    <label for="q">Search</label>
                                    <input type="text" name="q" id="q" value="<?= esc($filters['q'] ?? '', 'attr') ?>"
                                           placeholder="Plot no, sale ID, buyer name or ref" style="width:100%;">
                                </div>
                                <div class="f">
                                    <button type="submit" class="pp-btn pp-btn-primary"><i class="bi bi-funnel"></i> Filter</button>
                                </div>
                                <?php if (array_filter([$filters['status'] ?? '', $filters['block'] ?? '', $filters['khasra'] ?? '', $filters['size'] ?? '', $filters['q'] ?? ''], static fn($v) => $v !== '')): ?>
                                    <div class="f">
                                        <a href="<?= base_url('projectplots/inventory?project_id=' . $projectId) ?>" class="pp-btn pp-btn-ghost">Clear</a>
                                    </div>
                                <?php endif; ?>
                            </form>

                            <?php if (!empty($khasras)): ?>
                            <details style="padding:10px 20px; border-bottom:1px solid var(--pp-border, #eee);">
                                <summary style="cursor:pointer; font-weight:600;"><i class="bi bi-diagram-3"></i> Assign Khasra to plots</summary>
                                <div style="display:flex; flex-wrap:wrap; gap:18px; margin-top:12px;">
                                    <form method="post" action="<?= base_url('projectplots/assignkhasra') ?>" class="pp-filters" style="padding:0; border:0; margin:0;">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="project_id" value="<?= (int) $projectId ?>">
                                        <input type="hidden" name="mode" value="range">
                                        <div class="f"><label>Khasra</label>
                                            <select name="khasra_no" required>
                                                <?php foreach ($khasras as $k): ?><option value="<?= esc($k, 'attr') ?>"><?= esc($k) ?></option><?php endforeach; ?>
                                            </select></div>
                                        <div class="f"><label>Block (optional)</label>
                                            <select name="block"><option value="">All</option>
                                                <?php foreach ($blocks as $b): ?><option value="<?= esc($b, 'attr') ?>"><?= esc($b) ?></option><?php endforeach; ?>
                                            </select></div>
                                        <div class="f"><label>From plot no</label><input type="text" name="from_no" placeholder="A-001" style="width:110px;"></div>
                                        <div class="f"><label>To plot no</label><input type="text" name="to_no" placeholder="A-040" style="width:110px;"></div>
                                        <div class="f"><button type="submit" class="pp-btn pp-btn-primary">Assign range</button></div>
                                    </form>
                                    <form method="post" action="<?= base_url('projectplots/assignkhasra') ?>" class="pp-filters" style="padding:0; border:0; margin:0;"
                                          onsubmit="return confirm('Fill every plot that has no khasra into the khasras in order, up to each khasra\'s area?');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="project_id" value="<?= (int) $projectId ?>">
                                        <input type="hidden" name="mode" value="auto">
                                        <div class="f"><button type="submit" class="pp-btn pp-btn-ghost"><i class="bi bi-magic"></i> Auto-fill untagged plots</button></div>
                                    </form>
                                </div>
                                <div class="pp-sub" style="margin-top:8px;">Auto-fill goes in plot order, filling the first khasra up to its mapped area before the next.</div>
                            </details>
                            <?php endif; ?>

                            <div class="pp-card-body flush">
                                <?php if (empty($plots)): ?>
                                    <div class="pp-empty">
                                        <i class="bi bi-inbox"></i>
                                        <p class="mb-1"><strong>No plots match this view.</strong></p>
                                        <p class="mb-0">Adjust the filters, or add inventory with <em>Bulk Add / Import</em>.</p>
                                    </div>
                                <?php else: ?>
                                    <table id="plotTable" class="table" width="100%">
                                        <?php $sh = static fn (string $k): string => esc(\App\Models\ProjectPlotModel::SHEET_COLUMNS[$k][0]); /* headings as on the plot sheet */ ?>
                                        <thead>
                                            <tr>
                                                <th>Sr. No.</th>
                                                <th><?= $sh('block') ?></th>
                                                <th><?= $sh('plot_no') ?></th>
                                                <th><?= $sh('width') ?></th>
                                                <th><?= $sh('length') ?></th>
                                                <th><?= $sh('area_sqm') ?></th>
                                                <th><?= $sh('size_value') ?></th>
                                                <th><?= $sh('facing') ?></th>
                                                <th><?= $sh('front') ?></th>
                                                <th><?= $sh('north') ?></th>
                                                <th><?= $sh('south') ?></th>
                                                <th><?= $sh('back') ?></th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                        $num = static fn ($v): string => ($v === null || $v === '') ? '—' : rtrim(rtrim(number_format((float) $v, 2, '.', ''), '0'), '.');
                                        foreach ($plots as $sr => $p):
                                            $status    = $p['status'];
                                            $committed = in_array($status, \App\Models\ProjectPlotModel::COMMITTED, true);
                                            $heldTs    = $p['held_until'] ? strtotime($p['held_until']) : 0;
                                            $expired   = $status === 'held' && $heldTs > 0 && $heldTs < $now;
                                            $sides     = \App\Models\ProjectPlotModel::sheetSides($p);
                                        ?>
                                            <tr>
                                                <td data-order="<?= $sr ?>"><span class="pp-sub"><?= $sr + 1 ?></span></td>
                                                <td><span class="pp-mobile-mono"><?= esc($p['block'] ?: '—') ?></span></td>
                                                <td data-order="<?= $sr ?>">
                                                    <span class="pp-user-name"><?= esc($p['plot_no']) ?></span>
                                                    <?php if (!empty($p['house_type_name'])): ?><span class="pp-sub d-block"><?= esc($p['house_type_name']) ?></span><?php endif; ?>
                                                    <?php if (!empty($p['khasra_no'])): ?><span class="pp-sub d-block">Khasra <?= esc($p['khasra_no']) ?></span><?php endif; ?>
                                                    <?php if ((int) $p['is_corner'] === 1): ?>
                                                        <span class="pp-status-badge primary" style="margin-left:6px;">Corner</span>
                                                    <?php endif; ?>
                                                    <?php if (in_array($p['plc_type'] ?? 'none', ['single', 'double'], true)): ?>
                                                        <span class="pp-status-badge warning" style="margin-left:6px;"><?= $p['plc_type'] === 'double' ? 'Double PLC' : 'Single PLC' ?></span>
                                                    <?php endif; ?>
                                                </td>
                                                <td data-order="<?= (float) ($p['width_ft'] ?? 0) ?>"><span class="pp-mobile-mono"><?= $num($p['width_ft'] ?? null) ?></span></td>
                                                <td data-order="<?= (float) ($p['length_ft'] ?? 0) ?>"><span class="pp-mobile-mono"><?= $num($p['length_ft'] ?? null) ?></span></td>
                                                <td data-order="<?= (float) $p['size_value'] ?>"><span class="pp-sub"><?= number_format((float) $p['size_value'] * 0.83612736, 2) ?></span></td>
                                                <td data-order="<?= esc($p['size_value'], 'attr') ?>"><span class="pp-mobile-mono"><?= $num($p['size_value']) ?></span></td>
                                                <td><span class="pp-sub"><?= esc($p['facing'] ?: '—') ?></span></td>
                                                <?php foreach (['front', 'north', 'south', 'back'] as $sd): ?>
                                                <td><span class="pp-sub"><?= esc($sides[$sd] ?: '—') ?></span></td>
                                                <?php endforeach; ?>
                                                <td>
                                                    <?php $marked = $status === 'available' ? \App\Models\ProjectPlotModel::remarkStatus($p['remark'] ?? null) : null; ?>
                                                    <?php if ($marked): /* taken outside the app: the sheet's remark is its status */ ?>
                                                        <span class="pp-status-badge <?= $marked ?>" title="From the plot sheet"><?= esc($p['remark']) ?></span>
                                                    <?php else: ?>
                                                    <span class="pp-status-badge <?= $expired ? 'expired' : esc($status, 'attr') ?>">
                                                        <?= $expired ? 'Hold expired' : ucfirst($status) ?>
                                                    </span>
                                                    <?php endif; ?>
                                                    <?php if ($p['sale_id']): ?>
                                                        <span class="pp-sub d-block mt-1"><?= esc($p['sale_id']) ?> · <?= esc(trim((string) $p['holder_name']) ?: 'Unknown') ?><?= $p['holder_ref'] ? ' · ' . esc($p['holder_ref']) : '' ?></span>
                                                    <?php endif; ?>
                                                    <?php if ($status === 'held' && $p['held_until']): ?>
                                                        <span class="pp-sub d-block">until <?= date('d M Y, H:i', $heldTs) ?></span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <div class="pp-actions">
                                                        <a href="<?= base_url('projectplots/edit/' . $p['id']) ?>" class="pp-btn-action edit" title="Edit plot">
                                                            <i class="bi bi-pencil-fill"></i>
                                                        </a>

                                                        <?php if ($status === 'held'): ?>
                                                            <a href="<?= base_url('projectplots/release/' . $p['id']) ?>" class="pp-btn-action warn"
                                                               title="Release this hold back to inventory"
                                                               data-confirm="Plot <?= esc($p['plot_no'], 'attr') ?> will go back into available inventory and can be bought by someone else."
                                                               data-confirm-title="Release this hold?"
                                                               data-confirm-tone="warning"
                                                               data-confirm-ok="Release plot">
                                                                <i class="bi bi-unlock-fill"></i>
                                                            </a>
                                                        <?php elseif ($committed): ?>
                                                            <span class="pp-btn-action disabled" title="<?= ucfirst($status) ?> — unwind through the refund flow">
                                                                <i class="bi bi-lock-fill"></i>
                                                            </span>
                                                        <?php endif; ?>

                                                        <?php if ($status === 'available'): ?>
                                                            <a href="<?= base_url('projectplots/delete/' . $p['id']) ?>" class="pp-btn-action danger" title="Delete plot"
                                                               data-confirm="Plot <?= esc($p['plot_no'], 'attr') ?> will be permanently removed from this project's inventory."
                                                               data-confirm-title="Delete plot"
                                                               data-confirm-detail="This cannot be undone. Project totals will be recalculated."
                                                               data-confirm-tone="danger"
                                                               data-confirm-ok="Delete plot">
                                                                <i class="bi bi-trash-fill"></i>
                                                            </a>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                <?php endif; ?>
                            </div>
                        </div>

                    <?php endif; ?>

                </div>
            </div>
            <?= view('layouts/footer.php') ?>
        </div>
    </div>
    <?= view('layouts/offcanvas.php') ?>

    <script src="<?= site_url('assets/js/vendor.min.js') ?>"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="<?= base_url('assets/libs/datatables.net/js/jquery.dataTables.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') ?>"></script>
    <script src="<?= site_url('assets/js/app.js?v=20261026') ?>"></script>
    <script>
        "use strict";
        $(document).ready(function () {
            if (!$('#plotTable').length) { return; }
            $('#plotTable').DataTable({
                lengthMenu: [[50, 100, 250, -1], [50, 100, 250, "All"]],
                pageLength: 50,
                responsive: true,
                order: [],   // as entered: the plot sheet's sequence (click a heading to sort)
                dom:
                    '<"#pp-dt-toolbar"' + '<"#pp-dt-toolbar-left"l>' + '<"#pp-dt-toolbar-right"f>' + '>' +
                    'rt' +
                    '<"#pp-dt-footer"' + '<"#pp-dt-footer-info"i>' + '<"#pp-dt-footer-paging"p>' + '>',
                columnDefs: [{ orderable: false, targets: [13] }, { responsivePriority: 1, targets: [2, 12, 13] }],
                language: { emptyTable: "No plots found.", zeroRecords: "No matching plots found." }
            });
        });
    </script>

<?= view('partials/confirm_dialog') ?>
</body>
</html>
