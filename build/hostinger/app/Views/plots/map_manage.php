<?php
/**
 * PLOT-MAP — load a layout map and the official plot schedule for a project.
 *
 * Each plot project owns its own map, so this screen is per project.
 *
 * @var array      $project
 * @var int        $projectId
 * @var array|null $map
 * @var array      $stats
 * @var int        $provisional
 * @var array|null $report   result of the last import (dry run or applied)
 */
$unit = $project['project_size_unit'] ?? 'sq.yd';
?>
<?= view('plots/_head', ['title' => $title ?? 'Layout Map & Schedule']) ?>
<style>
    .code { font-family: 'DM Mono', monospace; font-size: .78rem; background: #0f172a; color: #cbd5e1;
            border-radius: var(--pp-radius-sm); padding: 14px 16px; overflow-x: auto; line-height: 1.65;
            white-space: pre; margin: 0; }
    .rep { border: 1px solid var(--pp-border); border-radius: var(--pp-radius-sm); overflow: hidden; }
    .rep .r { display: flex; justify-content: space-between; gap: 12px; padding: 9px 14px; font-size: .84rem;
              border-bottom: 1px solid var(--pp-border); }
    .rep .r:last-child { border-bottom: none; }
    .rep .r span:last-child { font-family: 'DM Mono', monospace; font-weight: 600; }
    .rep .r.warn { background: var(--pp-warning-bg); color: #6b4a0f; }
    .rep .r.bad  { background: var(--pp-danger-bg); color: #8a2020; }
    .chips { display: flex; flex-wrap: wrap; gap: 5px; margin-top: 8px; }
    .chip { font-family: 'DM Mono', monospace; font-size: .72rem; background: #f1f3f7; color: var(--pp-text-secondary);
            border-radius: 4px; padding: 2px 7px; }
</style>

<body>
    <div id="wrapper">
        <?= view('layouts/topbar'); ?>
        <div class="left-side-menu">
            <div class="h-100" data-simplebar><?= view('layouts/sidemenu'); ?><div class="clearfix"></div></div>
        </div>

        <div class="content-page">
            <div class="content">
                <div class="container-fluid">

                    <div class="pp-page-header">
                        <div class="pp-title-group">
                            <h1><?= esc($project['project_name']) ?> — Layout Map &amp; Schedule</h1>
                            <div class="pp-breadcrumb">
                                <a href="javascript:void(0);">ANGC Infra</a>
                                <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                                <a href="<?= base_url('projectplots') ?>">Plot Inventory</a>
                                <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                                <a href="<?= base_url('projectplots/inventory?project_id=' . $projectId) ?>">Inventory</a>
                                <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                                <span>Map &amp; Schedule</span>
                            </div>
                        </div>
                        <div class="pp-header-actions">
                            <?php if ($map): ?>
                                <a href="<?= base_url('projectplots/map?project_id=' . $projectId) ?>" class="pp-btn pp-btn-ghost">
                                    <i class="bi bi-map"></i> View Map
                                </a>
                            <?php endif; ?>
                            <a href="<?= base_url('projectplots/inventory?project_id=' . $projectId) ?>" class="pp-btn pp-btn-ghost">
                                <i class="bi bi-arrow-left"></i> Back to Inventory
                            </a>
                        </div>
                    </div>

                    <?php foreach (['success' => 'check-circle-fill', 'warning' => 'info-circle-fill', 'error' => 'exclamation-triangle-fill'] as $k => $ic):
                        if (!session()->getFlashdata($k)) { continue; }
                        $bg = $k === 'success' ? 'var(--pp-success-bg)' : ($k === 'warning' ? 'var(--pp-warning-bg)' : 'var(--pp-danger-bg)');
                        $fg = $k === 'success' ? 'var(--pp-success)' : ($k === 'warning' ? '#6b4a0f' : 'var(--pp-danger)'); ?>
                        <div class="alert alert-dismissible fade show" role="alert"
                             style="border-radius:var(--pp-radius-sm); border:none; background:<?= $bg ?>; color:<?= $fg ?>;">
                            <i class="bi bi-<?= $ic ?> me-2"></i><?= esc(session()->getFlashdata($k)) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endforeach; ?>

                    <?php if (!empty($testAreas)): ?>
                        <div style="background:#fdf0f0;border:1px solid #f5c6c6;border-left:4px solid var(--pp-danger);
                                    border-radius:var(--pp-radius-sm);padding:14px 16px;margin-bottom:18px;">
                            <div style="font-weight:700;color:#8a2020;font-size:.9rem;">
                                <i class="bi bi-exclamation-octagon-fill me-1"></i> Running on TEST areas
                            </div>
                            <p class="pp-hint" style="margin:6px 0 10px;color:#8a2020;">
                                Plot areas here are measurements taken off the layout drawing, accepted as a stand-in so
                                the sale flow can be tested. They are accurate to roughly &plusmn;0.2% of the drawing —
                                fine for clicking through, <strong>not fine for invoicing a buyer</strong>.
                                Import the official schedule to replace them, or revert to provisional.
                            </p>
                            <?php
                                // Test areas are safe to click through only because the gateway is
                                // in test mode. Say which world payments are actually going to.
                                $gwMode = function_exists('rzp_mode') ? rzp_mode() : 'unknown';
                                $gwWarn = function_exists('rzp_mode_warning') ? rzp_mode_warning() : null;
                            ?>
                            <p class="pp-hint" style="margin:0 0 10px;color:#8a2020;">
                                Payment gateway:
                                <strong><?= $gwMode === 'live' ? 'LIVE — a purchase here charges a real card'
                                        : ($gwMode === 'test' ? 'TEST keys — purchases move no money'
                                        : 'mode unknown') ?></strong>.
                                <?php if ($gwWarn): ?>
                                    <br><i class="bi bi-exclamation-octagon-fill me-1"></i><?= esc($gwWarn) ?>
                                <?php endif; ?>
                            </p>
                            <a class="pp-btn pp-btn-ghost" style="padding:7px 13px !important;font-size:.8rem !important;"
                               href="<?= base_url('projectplots/reverttestareas?project_id=' . $projectId) ?>"
                               data-confirm="Every plot area returns to provisional and all release phases are closed, so nothing can be sold until an official schedule is imported."
                               data-confirm-title="Turn test mode off?"
                               data-confirm-tone="warning"
                               data-confirm-ok="Turn off test mode">
                                <i class="bi bi-arrow-counterclockwise"></i> Turn test mode off
                            </a>
                        </div>
                    <?php endif; ?>

                    <!-- ── last import report ─────────────────────────────── -->
                    <?php if ($report): ?>
                        <div class="pp-card">
                            <div class="pp-card-header">
                                <div class="pp-card-title">
                                    <div class="pp-card-title-icon"><i class="bi bi-clipboard-check"></i></div>
                                    <?= $report['apply'] ? 'Import result' : 'Dry run — nothing was written' ?>
                                </div>
                            </div>
                            <div class="pp-card-body">
                                <div class="rep">
                                <?php if (($report['kind'] ?? '') === 'map'): ?>
                                    <div class="r"><span>Units in the file</span><span><?= number_format($report['total']) ?></span></div>
                                    <div class="r"><span>Plots created</span><span><?= number_format($report['create']) ?></span></div>
                                    <div class="r"><span>Plots whose geometry was refreshed</span><span><?= number_format($report['update']) ?></span></div>
                                    <div class="r"><span>Sizes updated from the drawing</span><span><?= number_format($report['resize']) ?></span></div>
                                    <?php if (!empty($report['locked'])): ?>
                                        <div class="r warn"><span>Sold/held — size left as billed</span><span><?= count($report['locked']) ?></span></div>
                                    <?php endif; ?>
                                    <?php if (!empty($report['orphans'])): ?>
                                        <div class="r bad"><span>In the system but NOT on this plan</span><span><?= count($report['orphans']) ?></span></div>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <div class="r"><span>Sizes confirmed from the schedule</span><span><?= number_format($report['updated']) ?></span></div>
                                    <div class="r"><span>Already correct</span><span><?= number_format($report['unchanged']) ?></span></div>
                                    <?php if (!empty($report['sides'])): ?>
                                        <div class="r"><span>Plots whose sides/frontage were updated</span><span><?= number_format($report['sides']) ?></span></div>
                                    <?php endif; ?>
                                    <?php if (!empty($report['mismatch'])): ?>
                                        <div class="r warn"><span>Differ from the drawing beyond tolerance</span><span><?= count($report['mismatch']) ?></span></div>
                                    <?php endif; ?>
                                    <?php if (!empty($report['locked'])): ?>
                                        <div class="r bad"><span>Sold/held at a different size — NOT changed</span><span><?= count($report['locked']) ?></span></div>
                                    <?php endif; ?>
                                    <?php if (!empty($report['unknown'])): ?>
                                        <div class="r warn"><span>Plot numbers not in this project</span><span><?= count($report['unknown']) ?></span></div>
                                    <?php endif; ?>
                                    <?php if (!empty($report['missing'])): ?>
                                        <div class="r warn"><span>Plots the schedule does not mention</span><span><?= count($report['missing']) ?></span></div>
                                    <?php endif; ?>
                                <?php endif; ?>
                                </div>

                                <?php if (!empty($report['mismatch'])): ?>
                                    <p class="pp-hint mt-3 mb-1"><strong>Schedule vs drawing — worth checking before you rely on these:</strong></p>
                                    <div class="rep">
                                        <?php foreach (array_slice($report['mismatch'], 0, 25) as $m): ?>
                                            <div class="r"><span>Plot <?= esc($m['plot_no']) ?></span>
                                                <span><?= $m['was'] ?> → <?= $m['now'] ?> <?= esc($unit) ?> (<?= $m['diff'] ?>%)</span></div>
                                        <?php endforeach; ?>
                                    </div>
                                    <?php if (count($report['mismatch']) > 25): ?>
                                        <p class="pp-hint">…and <?= count($report['mismatch']) - 25 ?> more.</p>
                                    <?php endif; ?>
                                <?php endif; ?>

                                <?php if (!empty($report['locked'])): ?>
                                    <p class="pp-hint mt-3 mb-1"><strong>Committed plots — size unchanged on purpose:</strong></p>
                                    <div class="chips">
                                        <?php foreach (array_slice($report['locked'], 0, 40) as $l): ?>
                                            <span class="chip"><?= esc(is_array($l) ? $l['plot_no'] : $l) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <?php foreach (['orphans' => 'In the system but not on the imported plan',
                                                'unknown' => 'Not found in this project',
                                                'missing' => 'Not mentioned by the schedule'] as $key => $lbl):
                                    if (empty($report[$key])) { continue; } ?>
                                    <p class="pp-hint mt-3 mb-1"><strong><?= $lbl ?>:</strong></p>
                                    <div class="chips">
                                        <?php foreach (array_slice($report[$key], 0, 40) as $o): ?>
                                            <span class="chip"><?= esc($o) ?></span>
                                        <?php endforeach; ?>
                                        <?php if (count($report[$key]) > 40): ?>
                                            <span class="chip">+<?= count($report[$key]) - 40 ?> more</span>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="row">
                        <!-- ── 1. layout geometry ─────────────────────────── -->
                        <div class="col-xl-7 col-lg-12">
                            <div class="pp-card">
                                <div class="pp-card-header">
                                    <div class="pp-card-title">
                                        <div class="pp-card-title-icon"><i class="bi bi-bounding-box"></i></div>
                                        Layout Map Geometry
                                    </div>
                                    <?php if ($map): ?>
                                        <span class="pp-status-badge available"><i class="bi bi-check-circle-fill"></i> Loaded</span>
                                    <?php else: ?>
                                        <span class="pp-status-badge held">Not loaded</span>
                                    <?php endif; ?>
                                </div>
                                <div class="pp-card-body">
                                    <?php if ($map): ?>
                                        <div class="rep mb-3">
                                            <div class="r"><span>Source</span><span><?= esc($map['source_note'] ?: '—') ?></span></div>
                                            <div class="r"><span>Drawing scale</span><span><?= rtrim(rtrim(number_format((float) $map['ft_per_unit'], 5), '0'), '.') ?> ft/unit</span></div>
                                            <div class="r"><span>Plots with geometry</span><span><?= number_format($stats['total_plots']) ?></span></div>
                                        </div>
                                    <?php endif; ?>

                                    <p class="pp-hint mb-2">
                                        A layout map is produced from the architect's PDF by the tracer script, then
                                        uploaded here. Reading CAD geometry needs a PDF engine, so that step runs
                                        outside the app — once per layout revision:
                                    </p>
                                    <pre class="code">python3 -m venv venv
./venv/bin/pip install pymupdf numpy

./venv/bin/python scripts/trace_layout_pdf.py LAYOUT.pdf \
    -o layout.json \
    --preview check.png \
    --calibrate 1=24.417x55 --calibrate 365=23.333x50</pre>
                                    <p class="pp-hint">
                                        <code>--calibrate PLOT=WIDTHxDEPTH</code> (in feet, from the plan's own printed
                                        dimensions) sets the scale so areas can be measured. Give two or more from
                                        different rows — the script reports how far they disagree. Open the
                                        <code>--preview</code> PNG and check the traced cells sit on the plot outlines
                                        before importing. Areas measured this way are marked <em>provisional</em> until
                                        an official schedule confirms them.
                                    </p>

                                    <form action="<?= base_url('projectplots/mapimport') ?>" method="post" enctype="multipart/form-data" class="mt-4">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="project_id" value="<?= $projectId ?>">

                                        <label class="form-label" for="map_file">Traced geometry file (.json)</label>
                                        <input type="file" class="form-control" id="map_file" name="map_file" accept=".json,application/json" required>

                                        <div class="form-check mt-3">
                                            <input class="form-check-input" type="checkbox" value="1" id="update_sizes" name="update_sizes" checked>
                                            <label class="form-check-label" for="update_sizes" style="text-transform:none; letter-spacing:0; font-size:.88rem; color:var(--pp-text-primary);">
                                                Also set plot sizes from the drawing (marked provisional)
                                            </label>
                                            <div class="pp-hint">Sold and held plots keep the size they were billed at, always.</div>
                                        </div>

                                        <div class="pp-card-footer" style="margin:18px -24px -22px; border-radius:0;">
                                            <button type="submit" class="pp-btn pp-btn-ghost" name="apply" value="0">
                                                <i class="bi bi-eye"></i> Dry run
                                            </button>
                                            <button type="submit" class="pp-btn pp-btn-primary" name="apply" value="1">
                                                <i class="bi bi-upload"></i> Import Map
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- ── 2. official schedule ───────────────────────── -->
                        <div class="col-xl-5 col-lg-12">
                            <div class="pp-card">
                                <div class="pp-card-header">
                                    <div class="pp-card-title">
                                        <div class="pp-card-title-icon"><i class="bi bi-rulers"></i></div>
                                        Official Plot Schedule
                                    </div>
                                    <?php if ($provisional > 0): ?>
                                        <span class="pp-status-badge held"><?= number_format($provisional) ?> provisional</span>
                                    <?php else: ?>
                                        <span class="pp-status-badge available"><i class="bi bi-check-circle-fill"></i> Confirmed</span>
                                    <?php endif; ?>
                                </div>
                                <div class="pp-card-body">
                                    <?php if ($provisional > 0): ?>
                                        <div class="pp-locked-note mb-3">
                                            <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                            <?= number_format($provisional) ?> plot(s) still carry a size measured off the
                                            drawing. Price is area &times; rate, so these must be confirmed against the
                                            official schedule before the project is sold.
                                        </div>
                                    <?php endif; ?>

                                    <p class="pp-hint mb-2">
                                        Upload the authoritative area list. Each row's area is compared with the size
                                        already held, and anything differing by more than the tolerance is listed — that
                                        is how a typo in either the schedule or the drawing gets caught.
                                    </p>

                                    <div style="background:#f7f8fc;border:1px solid var(--pp-border);border-radius:var(--pp-radius-sm);padding:13px 15px;margin-bottom:16px;">
                                        <div style="font-size:.83rem;font-weight:600;color:var(--pp-text-primary);margin-bottom:4px;">
                                            <i class="bi bi-file-earmark-arrow-down me-1"></i> Start from a filled-in template
                                        </div>
                                        <p class="pp-hint mb-2" style="margin-top:0;">
                                            Comes pre-filled with this project's plot numbers and their current
                                            measured area — correct the figures rather than retyping them. Keep the
                                            <code>plot_no</code> and <code>size_value</code> column names; the other
                                            columns are ignored on import.
                                        </p>
                                        <div style="display:flex;gap:8px;flex-wrap:wrap;">
                                            <a class="pp-btn pp-btn-primary" style="padding:7px 13px !important;font-size:.8rem !important;"
                                               href="<?= base_url('projectplots/scheduletemplate?project_id=' . $projectId) ?>">
                                                <i class="bi bi-download"></i> All <?= number_format($stats['total_plots']) ?> plots
                                            </a>
                                            <?php if ($provisional > 0): ?>
                                                <a class="pp-btn pp-btn-ghost" style="padding:7px 13px !important;font-size:.8rem !important;"
                                                   href="<?= base_url('projectplots/scheduletemplate?scope=provisional&project_id=' . $projectId) ?>">
                                                    <i class="bi bi-download"></i> Only the <?= number_format($provisional) ?> unconfirmed
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <?php if (empty($testAreas) && $provisional > 0): ?>
                                        <div style="border:1px dashed #f0dba3;background:#fffdf5;border-radius:var(--pp-radius-sm);
                                                    padding:12px 14px;margin-bottom:16px;">
                                            <div style="font-size:.83rem;font-weight:600;color:#6b4a0f;margin-bottom:3px;">
                                                <i class="bi bi-cone-striped me-1"></i> No schedule yet? Use the measured areas to test
                                            </div>
                                            <p class="pp-hint" style="margin:0 0 9px;">
                                                Accepts the drawing measurements as a stand-in so phases can be opened and
                                                the purchase flow exercised. Clearly flagged everywhere and reversible in
                                                one click. Sold and held plots are not touched.
                                            </p>
                                            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                                                <a class="pp-btn pp-btn-ghost" style="padding:7px 13px !important;font-size:.8rem !important;"
                                                   href="<?= base_url('projectplots/usetestareas?project_id=' . $projectId) ?>"
                                                   data-confirm="Areas measured from the layout drawing will be accepted as confirmed so phases can be opened and the sale flow tested."
                                                   data-confirm-title="Use measured areas for testing?"
                                                   data-confirm-detail="These are drawing measurements (±0.2%), not surveyed figures — do not invoice from them. Reversible at any time."
                                                   data-confirm-tone="warning"
                                                   data-confirm-ok="Use measured areas">
                                                    <i class="bi bi-cone-striped"></i> Use measured areas (testing)
                                                </a>
                                                <a class="pp-btn pp-btn-ghost" style="padding:7px 13px !important;font-size:.8rem !important;"
                                                   href="<?= base_url('projectplots/usetestareas?sides=1&project_id=' . $projectId) ?>"
                                                   data-confirm="As above, and every side not yet described gets a clearly-marked placeholder (front onto a 30 ft road, others boundary wall)."
                                                   data-confirm-title="Use measured areas + placeholder sides?"
                                                   data-confirm-tone="warning"
                                                   data-confirm-ok="Use test data">
                                                    <i class="bi bi-cone-striped"></i> …and placeholder side details
                                                </a>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <form action="<?= base_url('projectplots/scheduleimport') ?>" method="post" enctype="multipart/form-data">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="project_id" value="<?= $projectId ?>">

                                        <label class="form-label" for="schedule_file">Schedule CSV</label>
                                        <input type="file" class="form-control" id="schedule_file" name="schedule_file" accept=".csv" required>
                                        <div class="pp-hint">Required columns: <code>plot_no</code>, <code>size_value</code>.</div>

                                        <label class="form-label mt-3" for="tolerance">Flag differences above</label>
                                        <div class="input-group">
                                            <input type="number" step="0.1" min="0" max="100" class="form-control"
                                                   id="tolerance" name="tolerance" value="2">
                                            <span class="input-group-text">%</span>
                                        </div>

                                        <div class="pp-card-footer" style="margin:18px -24px -22px; border-radius:0;">
                                            <button type="submit" class="pp-btn pp-btn-ghost" name="apply" value="0">
                                                <i class="bi bi-eye"></i> Dry run
                                            </button>
                                            <button type="submit" class="pp-btn pp-btn-primary" name="apply" value="1">
                                                <i class="bi bi-check2-square"></i> Apply Schedule
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <?php if ($map): ?>
                                <div class="pp-card">
                                    <div class="pp-card-header">
                                        <div class="pp-card-title">
                                            <div class="pp-card-title-icon"><i class="bi bi-trash3"></i></div>
                                            Remove Map
                                        </div>
                                    </div>
                                    <div class="pp-card-body">
                                        <p class="pp-hint mb-3">
                                            Hides the layout map for this project. Plot geometry stays on the plots, so
                                            re-importing the same file restores it. Inventory is untouched.
                                        </p>
                                        <a href="<?= base_url('projectplots/mapremove?project_id=' . $projectId) ?>"
                                           class="pp-btn pp-btn-ghost"
                                           data-confirm="The layout map will no longer be shown for this project."
                                           data-confirm-title="Remove layout map?"
                                           data-confirm-detail="Plot geometry is kept, so re-importing the same file restores the map. Inventory is untouched."
                                           data-confirm-tone="danger"
                                           data-confirm-ok="Remove map">
                                            <i class="bi bi-trash3"></i> Remove Layout Map
                                        </a>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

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
