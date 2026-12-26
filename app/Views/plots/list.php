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
$broker    = !empty($broker);   // brokers' read-only view: no admin tools, no buyer names
$listUrl   = base_url($broker ? 'properties/inventory' : 'projectplots/inventory');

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
<?= view('plots/_head', ['title' => $title ?? 'Inventory']) ?>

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
                            <h1><?= $project ? esc($project['project_name']) : 'Inventory' ?></h1>
                            <div class="pp-breadcrumb">
                                <a href="javascript:void(0);">ANGC Infra</a>
                                <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                                <a href="<?= base_url($broker ? 'properties/inventory' : 'projectplots') ?>">Inventory</a>
                                <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                                <span><?= $project ? esc($project['project_name']) : 'Plots' ?></span>
                            </div>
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

                    <?php if (empty($projects)): ?>

                        <div class="pp-card">
                            <div class="pp-empty">
                                <i class="bi bi-grid-3x3-gap"></i>
                                <p class="mb-1"><strong><?= $broker ? 'No projects to show yet.' : 'No plot-type projects yet.' ?></strong></p>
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
                                'held'      => ['On Hold', 'bi-hourglass-split'],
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
                                <div class="d-flex align-items-center gap-3 pp-head-actions">
                                    <span class="pp-sub">
                                        Checkout holds end after <?= \App\Models\ProjectPlotModel::HOLD_MINUTES ?> minutes, broker holds after <?= \App\Models\ProjectPlotModel::BROKER_HOLD_HOURS ?> hours.
                                    </span>
                                    <?php if (!$broker): ?>
                                    <button type="button" class="pv-btn" data-project-value="<?= (int) $projectId ?>" data-project-name="<?= esc($project['project_name'] ?? '', 'attr') ?>">
                                        <i class="bi bi-currency-rupee"></i> Approx. project value
                                    </button>
                                    <?php endif; ?>
                                    <button type="button" class="pp-btn pp-btn-ghost" id="printInventory" title="Print the inventory sheet (every plot matching the filters)">
                                        <i class="bi bi-printer"></i> Print
                                    </button>
                                </div>
                            </div>

                            <!-- ── Filters ─────────────────────────────────── -->
                            <form method="get" action="<?= $listUrl ?>" class="pp-filters">
                                <div class="f">
                                    <label for="project_id">Project</label>
                                    <select name="project_id" id="project_id" onchange="location.href = '<?= $listUrl ?>?project_id=' + this.value">
                                        <?php foreach ($projects as $p): ?>
                                            <option value="<?= (int) $p['id'] ?>" <?= $projectId === (int) $p['id'] ? 'selected' : '' ?>>
                                                <?= esc($p['project_name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="f">
                                    <label for="plot_status">Status</label>
                                    <select name="status" id="plot_status"><?php /* not id="status": the theme's app.js fades #status out (page loader) */ ?>
                                        <option value="">All</option>
                                        <?php foreach (['available', 'held', 'booked', 'sold'] as $s): ?>
                                            <option value="<?= $s ?>" <?= ($filters['status'] ?? '') === $s ? 'selected' : '' ?>><?= $s === 'held' ? 'On Hold' : ucfirst($s) ?></option>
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
                                <?php if (!empty($khasras)): ?>
                                <div class="f">
                                    <label for="khasra">Khasra</label>
                                    <select name="khasra" id="khasra">
                                        <option value="">All</option>
                                        <?php foreach ($khasras ?? [] as $k): ?>
                                            <option value="<?= esc($k, 'attr') ?>" <?= ($filters['khasra'] ?? '') === $k ? 'selected' : '' ?>><?= esc($k) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <?php endif; ?>
                                <div class="f<?= empty($khasras) ? '' : ' f-wide' ?>">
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
                                <div class="f f-wide" style="flex:1; min-width:180px;">
                                    <label for="q">Search</label>
                                    <input type="text" name="q" id="q" value="<?= esc($filters['q'] ?? '', 'attr') ?>"
                                           placeholder="<?= $broker ? 'Plot no' : 'Plot no, sale ID, buyer name or ref' ?>" style="width:100%;">
                                </div>
                                <div class="f f-wide" id="ppFilterClear" style="display:none;">
                                    <button type="button" class="pp-btn pp-btn-ghost"><i class="bi bi-x-lg"></i> Clear</button>
                                </div>
                                <div class="f f-wide" style="align-self:center;">
                                    <span class="pp-sub" id="ppFilterCount"></span>
                                </div>
                            </form>

                            <?php if (!empty($khasras) && !$broker): ?>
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
                                        <div class="f f-wide"><button type="submit" class="pp-btn pp-btn-primary">Assign range</button></div>
                                    </form>
                                    <form method="post" action="<?= base_url('projectplots/assignkhasra') ?>" class="pp-filters" style="padding:0; border:0; margin:0;"
                                          onsubmit="return confirm('Fill every plot that has no khasra into the khasras in order, up to each khasra\'s area?');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="project_id" value="<?= (int) $projectId ?>">
                                        <input type="hidden" name="mode" value="auto">
                                        <div class="f f-wide"><button type="submit" class="pp-btn pp-btn-ghost"><i class="bi bi-magic"></i> Auto-fill untagged plots</button></div>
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
                                        <p class="mb-0">Adjust the filters<?= $broker ? '' : ', or add plots on <em>Edit Project &rsaquo; Inventory</em>' ?>.</p>
                                    </div>
                                <?php else: ?>
                                    <style>
                                        /* one line per plot: values never wrap, columns share the width evenly */
                                        .plot-sheet-table th, .plot-sheet-table td { white-space: nowrap; padding: 12px 14px !important; vertical-align: middle; }
                                        .plot-sheet-table td { font-size: .86rem; color: #1e293b; }
                                        .plot-sheet-table td .pp-sub { font-size: .84rem; color: #475569; }
                                        .plot-sheet-table td:nth-child(n+4):nth-child(-n+7) { text-align: right; }
                                        .plot-sheet-table th:nth-child(n+4):nth-child(-n+7) { text-align: right; }
                                        #pp-dt-footer { padding: 12px 16px; }
                                        .plot-sheet-table td:last-child { white-space: nowrap; }
                                        .pp-quick-status { height: 34px; padding: 0 8px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: .82rem; background: #fff; }
                                        .plot-sheet-table .pp-buyer { display: inline-block; max-width: 160px; margin-left: 6px; overflow: hidden; text-overflow: ellipsis; vertical-align: middle; }
                                    </style>
                                    <table id="plotTable" class="table plot-sheet-table" width="100%">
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
                                                <th class="pp-act">Action</th>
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
                                            <?php
                                                $shown = ($status === 'available' ? \App\Models\ProjectPlotModel::remarkStatus($p['remark'] ?? null) : null) ?? $status;   // the status the badge shows
                                                $find  = mb_strtolower($broker ? (string) $p['plot_no'] : implode(' ', [$p['plot_no'], $p['sale_id'] ?? '', $p['holder_name'] ?? '', $p['holder_ref'] ?? '']));
                                            ?>
                                            <tr data-status="<?= esc($shown, 'attr') ?>" data-block="<?= esc((string) $p['block'], 'attr') ?>" data-khasra="<?= esc((string) ($p['khasra_no'] ?? ''), 'attr') ?>"
                                                data-size="<?= esc((string) (float) $p['size_value'], 'attr') ?>" data-find="<?= esc($find, 'attr') ?>">
                                                <td data-order="<?= $sr ?>"><span class="pp-sub"><?= $sr + 1 ?></span></td>
                                                <td><span class="pp-mobile-mono"><?= esc($p['block'] ?: '—') ?></span></td>
                                                <td data-order="<?= $sr ?>">
                                                    <span class="pp-user-name"><?= esc($p['plot_no']) ?></span>
                                                    <?php if (!empty($p['house_type_name'])): ?><span class="pp-sub d-block"><?= esc($p['house_type_name']) ?></span><?php endif; ?>
                                                    <?php if (!empty($p['khasra_no'])): ?><span class="pp-sub d-block">Khasra <?= esc($p['khasra_no']) ?></span><?php endif; ?>
                                                    <?php if ((int) $p['is_corner'] === 1): ?>
                                                        <span class="pp-status-badge primary" style="margin-left:6px;">Corner</span>
                                                    <?php endif; ?>
                                                    <?php if (in_array($p['plc_type'] ?? 'none', \App\Models\ProjectPlotModel::PLC_TYPES, true)): ?>
                                                        <span class="pp-status-badge warning" style="margin-left:6px;"><?= ucfirst($p['plc_type']) ?> PLC</span>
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
                                                        <span class="pp-status-badge pp-st <?= $marked ?>" title="From the plot sheet"><?= esc($p['remark']) ?></span>
                                                    <?php else: ?>
                                                    <span class="pp-status-badge<?= $status === 'available' ? ' pp-st' : '' ?> <?= $expired ? 'expired' : esc($status, 'attr') ?>">
                                                        <?= $expired ? 'Hold expired' : ($status === 'held' ? (\App\Models\ProjectPlotModel::isBrokerHold($p) ? 'On Hold · Broker' : 'On Hold') : ucfirst($status)) ?>
                                                    </span>
                                                    <?php endif; ?>
                                                    <?php if ($p['sale_id'] && !$broker): $buyer = $p['sale_id'] . ' · ' . (trim((string) $p['holder_name']) ?: 'Unknown') . ($p['holder_ref'] ? ' · ' . $p['holder_ref'] : ''); ?>
                                                        <span class="pp-sub pp-buyer" title="<?= esc($buyer, 'attr') ?>"><?= esc(trim((string) $p['holder_name']) ?: $p['sale_id']) ?></span>
                                                    <?php endif; ?>
                                                    <?php if ($status === 'held' && $p['held_until']): ?>
                                                        <span class="pp-sub d-block">until <?= date('d M Y, H:i', $heldTs) ?></span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="pp-act">
                                                    <?php if (!$broker): ?>
                                                        <div class="d-flex align-items-center gap-2">
                                                        <?php if ($status === 'available'): /* not sold / held in the app: its status is the sheet remark */ ?>
                                                            <select class="pp-quick-status" data-id="<?= (int) $p['id'] ?>" data-no="<?= esc($p['plot_no'], 'attr') ?>" data-was="<?= esc($shown, 'attr') ?>" aria-label="Status of plot <?= esc($p['plot_no'], 'attr') ?>">
                                                                <?php foreach (['available' => 'Available', 'booked' => 'Booked', 'sold' => 'Sold'] as $sv => $sl): ?>
                                                                    <option value="<?= $sv ?>" <?= $shown === $sv ? 'selected' : '' ?>><?= $sl ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        <?php endif; ?>
                                                        <a class="pp-btn pp-btn-ghost" href="<?= base_url('projectplots/edit/' . (int) $p['id']) ?>"><i class="bi bi-pencil"></i> Edit</a>
                                                        </div>
                                                    <?php elseif ($shown === 'available' && empty($p['house_type_id'])): /* house plots are sold from the house picker */ ?>
                                                        <a class="pp-btn pp-btn-primary" href="<?= site_url('properties/purchase?' . http_build_query([
                                                            'project' => $projectId, 'cat' => ($p['plot_kind'] ?? '') === 'shop' ? 'shop' : 'plot', 'plot' => (int) $p['id'],
                                                            'size' => \App\Models\ProjectPlotModel::billableUnits((float) $p['size_value']), 'pick' => 1,
                                                        ])) ?>"><i class="bi bi-cart"></i> Buy</a>
                                                    <?php else: ?><span class="pp-sub">—</span><?php endif; ?>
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
            <?= $broker ? '' : view('partials/project_value') ?>
            <?= view('layouts/footer.php') ?>
        </div>
    </div>
    <?= view('layouts/offcanvas.php') ?>

    <script src="<?= site_url('assets/js/vendor.min.js') ?>"></script>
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
                responsive: false,   // every column shown; the table scrolls sideways on narrow screens
                columnDefs: [{ targets: -1, orderable: false }],
                order: [],   // as entered: the plot sheet's sequence (click a heading to sort)
                // no "Show N entries" / search bar: the filters above the table do that
                dom:
                    '<"table-responsive"t>' +
                    '<"#pp-dt-footer"' + '<"#pp-dt-footer-info"i>' + '<"#pp-dt-footer-paging"p>' + '>',
                autoWidth: false,
                language: { emptyTable: "No plots found.", zeroRecords: "No matching plots found." }
            });

            // Filters apply instantly, together, without reloading: a dropdown as soon as it changes, the search as
            // you type (and on Enter). Each row carries what the filters compare (data-status is the status its badge
            // shows, so plots the sheet marks taken count as sold / booked). The address keeps the filters, so a
            // refresh or a shared link opens the same view.
            (function () {
                const form  = document.querySelector('.pp-filters');
                const dt    = $('#plotTable').DataTable();
                const field = name => form.querySelector('[name="' + name + '"]');
                const NAMES = ['status', 'block', 'khasra', 'size', 'q'];
                const val   = name => (field(name)?.value || '').trim();

                $.fn.dataTable.ext.search.push(function (settings, data, idx) {
                    if (settings.nTable.id !== 'plotTable') return true;
                    const tr = settings.aoData[idx].nTr;
                    const s = val('status'), b = val('block'), k = val('khasra'), z = val('size'), q = val('q').toLowerCase();
                    if (s && tr.dataset.status !== s) return false;
                    if (b && tr.dataset.block !== b) return false;
                    if (k && tr.dataset.khasra !== k) return false;
                    if (z && Math.abs(parseFloat(tr.dataset.size) - parseFloat(z)) > 0.001) return false;
                    if (q && !q.split(/\s+/).every(w => tr.dataset.find.includes(w))) return false;
                    return true;
                });

                function apply() {
                    dt.draw();
                    const on = NAMES.some(n => val(n) !== '');
                    document.getElementById('ppFilterClear').style.display = on ? '' : 'none';
                    const shown = dt.rows({ search: 'applied' }).count(), all = dt.rows().count();
                    document.getElementById('ppFilterCount').textContent = on ? shown + ' of ' + all + ' plots' : '';
                    const url = new URL(window.location.href);
                    NAMES.forEach(n => { if (val(n)) url.searchParams.set(n, val(n)); else url.searchParams.delete(n); });
                    history.replaceState(history.state, '', url);
                }

                NAMES.filter(n => n !== 'q').forEach(n => field(n)?.addEventListener('change', apply));
                let typing = null;
                field('q')?.addEventListener('input', () => { clearTimeout(typing); typing = setTimeout(apply, 200); });
                form.addEventListener('submit', e => { e.preventDefault(); clearTimeout(typing); apply(); });   // Enter: apply, no reload
                document.querySelector('#ppFilterClear button').addEventListener('click', () => {
                    NAMES.forEach(n => { if (field(n)) field(n).value = ''; });
                    apply();
                });
                apply();   // the filters in the address when the page opened
            })();

            // Quick status (admin): a plot sold outside the app is marked Booked / Sold (its sheet remark) or freed again.
            let csrf = { name: <?= json_encode(csrf_token()) ?>, hash: <?= json_encode(csrf_hash()) ?> };
            $('#plotTable').on('change', '.pp-quick-status', async function () {
                const sel = this, want = sel.value, label = sel.options[sel.selectedIndex].text;
                const ok = await window.gsConfirm({ title: 'Change plot ' + sel.dataset.no + ' to ' + label + '?',
                    message: want === 'available' ? 'It becomes available to buy in the app again.' : 'It will show as ' + label + ' everywhere and can no longer be bought in the app.',
                    okLabel: 'Yes, change', tone: want === 'available' ? '' : 'danger' });
                if (!ok) { sel.value = sel.dataset.was; return; }
                sel.disabled = true;
                const body = new URLSearchParams({ plot_id: sel.dataset.id, status: want, [csrf.name]: csrf.hash });
                let r = null;
                try { r = await (await fetch(<?= json_encode(base_url('projectplots/setstatus')) ?>, { method: 'POST', body, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } })).json(); } catch (e) {}
                sel.disabled = false;
                if (r && r.csrf) csrf = r.csrf;
                if (!r || !r.ok) {
                    sel.value = sel.dataset.was;
                    window.gsConfirm({ title: 'Not changed', message: (r && r.message) || 'Could not save. Please try again.', okLabel: 'OK', hideCancel: true });
                    return;
                }
                sel.dataset.was = want;
                const tr = sel.closest('tr'), badge = tr.querySelector('.pp-st');
                tr.dataset.status = want;
                if (badge) { badge.className = 'pp-status-badge pp-st ' + want; badge.textContent = r.remark || 'Available'; badge.title = r.remark ? 'From the plot sheet' : ''; }
                $('#plotTable').DataTable().row(tr).invalidate('dom');
            });

            // Print the whole sheet: every plot the filters matched, not only the page on screen.
            $('#printInventory').on('click', function () {
                const dt = $('#plotTable').DataTable();
                const head = $('#plotTable thead').clone();
                head.find('th.pp-act').remove();
                head.find('th').removeAttr('class style aria-sort aria-label tabindex');
                const rows = dt.rows({ search: 'applied', order: 'applied' }).nodes().toArray()
                    .map(tr => { const c = tr.cloneNode(true); c.querySelectorAll('td.pp-act').forEach(td => td.remove()); c.querySelectorAll('.pp-buyer').forEach(b => b.textContent = b.title); return c.outerHTML; }).join('');
                const title = <?= json_encode(($project['project_name'] ?? 'Plots') . ' — Inventory') ?>;
                const filters = $('.pp-filters').first().find('select, input[name="q"]').toArray()
                    .filter(el => el.name !== 'project_id' && el.value)
                    .map(el => $('label[for="' + el.id + '"]').text().trim() + ': ' + (el.tagName === 'SELECT' ? el.options[el.selectedIndex].text.trim() : el.value)).join(' · ');
                const w = window.open('', '_blank');
                if (!w) { alert('Please allow pop-ups to print the inventory.'); return; }
                const esc = t => String(t).replace(/[&<>"]/g, ch => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;'}[ch]));
                w.document.write('<!doctype html><html><head><meta charset="utf-8"><title>' + esc(title) + '</title><style>' +
                    'body{font-family:Arial,sans-serif;margin:16px;color:#111}h1{font-size:18px;margin:0 0 4px}.meta{font-size:11px;color:#555;margin-bottom:10px}' +
                    'table{width:100%;border-collapse:collapse;font-size:10.5px}th,td{border:1px solid #bbb;padding:4px 6px;text-align:left;vertical-align:top}' +
                    'th{background:#f1f1f1;text-transform:uppercase;font-size:9.5px}tr{page-break-inside:avoid}thead{display:table-header-group}' +
                    '.pp-status-badge{font-weight:700}.pp-sub,.pp-buyer{margin-left:4px;color:#444}.d-block{display:block}' +
                    '@page{size:A4 landscape;margin:10mm}</style></head><body>' +
                    '<h1>' + esc(title) + '</h1><div class="meta">' + dt.rows({ search: 'applied' }).count() + ' plots' + (filters ? ' · ' + esc(filters) : '') +
                    ' · printed ' + new Date().toLocaleString('en-IN') + '</div>' +
                    '<table><thead>' + head.html() + '</thead><tbody>' + rows + '</tbody></table></body></html>');
                w.document.close();
                w.focus();
                setTimeout(() => w.print(), 300);
            });
        });
    </script>

<?= view('partials/confirm_dialog') ?>
</body>
</html>
