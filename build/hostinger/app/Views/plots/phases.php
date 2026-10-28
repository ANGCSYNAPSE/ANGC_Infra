<?php
/**
 * MAP step 3 — release phases.
 *
 * A plot only reaches a buyer when it sits in an OPEN phase and its area is
 * confirmed. Everything else stays visible on the map but unselectable.
 *
 * @var array $project
 * @var int   $projectId
 * @var array $phases      phasesForProject()
 * @var int   $unassigned
 * @var array $stats
 * @var int   $provisional
 */
$unit = $project['project_size_unit'] ?? 'sq.yd';
?>
<?= view('plots/_head', ['title' => $title ?? 'Release Phases']) ?>
<style>
    .ph { border: 1px solid var(--pp-border); border-radius: var(--pp-radius); background: var(--pp-surface);
          box-shadow: var(--pp-shadow-sm); margin-bottom: 14px; overflow: hidden; }
    .ph-head { display: flex; align-items: center; gap: 12px; padding: 16px 20px; flex-wrap: wrap; }
    .ph-head h3 { font-size: 1rem; font-weight: 700; margin: 0; color: var(--pp-text-primary); }
    .ph-head .grow { flex: 1; }
    .ph-body { padding: 0 20px 16px; }
    .ph-counts { display: flex; gap: 18px; flex-wrap: wrap; font-size: .8rem; color: var(--pp-text-secondary); }
    .ph-counts b { font-family: 'DM Mono', monospace; color: var(--pp-text-primary); }
    .dot { width: 9px; height: 9px; border-radius: 50%; display: inline-block; margin-right: 5px; }
    .dot.av { background: #b6bfcc; } .dot.hd { background: #e2b84d; }
    .dot.bk { background: #555555; } .dot.sd { background: #e0453e; }
    .sw-open  { background: var(--pp-success-bg); color: var(--pp-success); }
    .sw-shut  { background: #f1f3f7; color: var(--pp-text-muted); }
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
                            <h1><?= esc($project['project_name']) ?> — Release Phases</h1>
                            <div class="pp-breadcrumb">
                                <a href="javascript:void(0);">ANGC Infra</a>
                                <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                                <a href="<?= base_url('projectplots') ?>">Plot Inventory</a>
                                <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                                <a href="<?= base_url('projectplots/inventory?project_id=' . $projectId) ?>">Inventory</a>
                                <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                                <span>Release Phases</span>
                            </div>
                        </div>
                        <div class="pp-header-actions">
                            <a href="<?= base_url('projectplots/map?project_id=' . $projectId) ?>" class="pp-btn pp-btn-ghost">
                                <i class="bi bi-map"></i> Layout Map
                            </a>
                            <a href="<?= base_url('projectplots/inventory?project_id=' . $projectId) ?>" class="pp-btn pp-btn-ghost">
                                <i class="bi bi-arrow-left"></i> Back to Inventory
                            </a>
                        </div>
                    </div>

                    <?php foreach (['success' => 'check-circle-fill', 'error' => 'exclamation-triangle-fill'] as $k => $ic):
                        if (!session()->getFlashdata($k)) { continue; }
                        $bg = $k === 'success' ? 'var(--pp-success-bg)' : 'var(--pp-danger-bg)';
                        $fg = $k === 'success' ? 'var(--pp-success)' : 'var(--pp-danger)'; ?>
                        <div class="alert alert-dismissible fade show" role="alert"
                             style="border-radius:var(--pp-radius-sm); border:none; background:<?= $bg ?>; color:<?= $fg ?>;">
                            <i class="bi bi-<?= $ic ?> me-2"></i><?= esc(session()->getFlashdata($k)) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endforeach; ?>

                    <?php if (!empty($testAreas)): ?>
                        <div style="background:#fdf0f0;border:1px solid #f5c6c6;border-left:4px solid var(--pp-danger);
                                    border-radius:var(--pp-radius-sm);padding:13px 16px;margin-bottom:18px;color:#8a2020;font-size:.85rem;">
                            <strong><i class="bi bi-exclamation-octagon-fill me-1"></i> Running on TEST areas.</strong>
                            Phases can be opened, but these areas came off the drawing, not a survey — do not invoice from them.
                            <a href="<?= base_url('projectplots/mapmanage?project_id=' . $projectId) ?>" style="color:#8a2020;text-decoration:underline;">Manage</a>
                        </div>
                    <?php endif; ?>

                    <?php if ($provisional > 0): ?>
                        <div class="pp-locked-note mb-4">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i>
                            <strong><?= number_format($provisional) ?> plot(s) still have a provisional area.</strong>
                            A phase containing any of them cannot be opened — price is area &times; rate, so an
                            unconfirmed area must never reach a buyer.
                            <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:10px;">
                                <a class="pp-btn pp-btn-primary" style="padding:7px 13px !important;font-size:.8rem !important;"
                                   href="<?= base_url('projectplots/scheduletemplate?scope=provisional&project_id=' . $projectId) ?>">
                                    <i class="bi bi-download"></i> Download schedule template
                                </a>
                                <a class="pp-btn pp-btn-ghost" style="padding:7px 13px !important;font-size:.8rem !important;"
                                   href="<?= base_url('projectplots/mapmanage?project_id=' . $projectId) ?>">
                                    <i class="bi bi-upload"></i> Upload the filled schedule
                                </a>
                            </div>
                            <div class="pp-hint" style="margin-top:8px;">
                                The template already lists every plot number with its measured area — correct the
                                <code>size_value</code> column and upload it back.
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-xl-8 col-lg-12">

                            <div class="pp-card">
                                <div class="pp-card-header">
                                    <div class="pp-card-title">
                                        <div class="pp-card-title-icon"><i class="bi bi-flag-fill"></i></div>
                                        Phases
                                    </div>
                                    <span class="pp-sub">
                                        <?= number_format($unassigned) ?> of <?= number_format($stats['total_plots']) ?>
                                        plot(s) not in any phase — withheld from sale
                                    </span>
                                </div>
                                <div class="pp-card-body">

                                    <?php if (empty($phases)): ?>
                                        <div class="pp-empty" style="padding:30px 10px;">
                                            <i class="bi bi-flag"></i>
                                            <p class="mb-1"><strong>No phases yet.</strong></p>
                                            <p class="mb-0">Nothing in this project can be bought until a phase is created and opened.</p>
                                        </div>
                                    <?php else: ?>
                                        <?php foreach ($phases as $ph): ?>
                                            <div class="ph">
                                                <div class="ph-head">
                                                    <h3><?= esc($ph['name']) ?></h3>
                                                    <span class="pp-status-badge <?= $ph['is_open'] ? 'sw-open' : 'sw-shut' ?>">
                                                        <?= $ph['is_open'] ? 'Open — on sale' : 'Closed' ?>
                                                    </span>
                                                    <?php if ($ph['provisional'] > 0): ?>
                                                        <span class="pp-status-badge held" title="Cannot be opened until areas are confirmed">
                                                            <?= number_format($ph['provisional']) ?> provisional
                                                        </span>
                                                        <a class="pp-btn pp-btn-ghost" style="padding:5px 11px !important;font-size:.76rem !important;"
                                                           title="Schedule template for just this phase's plots"
                                                           href="<?= base_url('projectplots/scheduletemplate?project_id=' . $projectId . '&phase_id=' . $ph['id']) ?>">
                                                            <i class="bi bi-download"></i> Schedule CSV
                                                        </a>
                                                    <?php endif; ?>
                                                    <span class="grow"></span>
                                                    <?php if ($ph['is_open']): ?>
                                                        <a class="pp-btn pp-btn-ghost"
                                                           href="<?= base_url('projectplots/phasetoggle/' . $ph['id'] . '?project_id=' . $projectId . '&open=0') ?>"
                                                           data-confirm="Plots in “<?= esc($ph['name'], 'attr') ?>” will stop being selectable by buyers."
                                                           data-confirm-title="Close this phase?"
                                                           data-confirm-detail="Existing holds and sales are unaffected. You can reopen it at any time."
                                                           data-confirm-tone="warning"
                                                           data-confirm-ok="Close phase">
                                                            <i class="bi bi-pause-circle"></i> Close
                                                        </a>
                                                    <?php else: ?>
                                                        <a class="pp-btn pp-btn-primary"
                                                           href="<?= base_url('projectplots/phasetoggle/' . $ph['id'] . '?project_id=' . $projectId . '&open=1') ?>">
                                                            <i class="bi bi-play-circle"></i> Open for sale
                                                        </a>
                                                    <?php endif; ?>
                                                    <a class="pp-btn-action danger"
                                                       href="<?= base_url('projectplots/phasedelete/' . $ph['id'] . '?project_id=' . $projectId) ?>"
                                                       title="Delete phase"
                                                       data-confirm="“<?= esc($ph['name'], 'attr') ?>” will be deleted and its plots returned to inventory, withheld from sale."
                                                       data-confirm-title="Delete this phase?"
                                                       data-confirm-tone="danger"
                                                       data-confirm-ok="Delete phase">
                                                        <i class="bi bi-trash-fill"></i>
                                                    </a>
                                                </div>
                                                <div class="ph-body">
                                                    <?php if ($ph['notes']): ?>
                                                        <p class="pp-sub mb-2"><?= esc($ph['notes']) ?></p>
                                                    <?php endif; ?>
                                                    <div class="ph-counts">
                                                        <span><b><?= number_format($ph['plots']) ?></b> plots</span>
                                                        <span><b><?= number_format($ph['area'], 2) ?></b> <?= esc($unit) ?></span>
                                                        <span><span class="dot av"></span><b><?= $ph['by_status']['available'] ?></b> available</span>
                                                        <span><span class="dot hd"></span><b><?= $ph['by_status']['held'] ?></b> held</span>
                                                        <span><span class="dot bk"></span><b><?= $ph['by_status']['booked'] ?></b> booked</span>
                                                        <span><span class="dot sd"></span><b><?= $ph['by_status']['sold'] ?></b> sold</span>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-4 col-lg-12">
                            <!-- create -->
                            <div class="pp-card">
                                <div class="pp-card-header">
                                    <div class="pp-card-title">
                                        <div class="pp-card-title-icon"><i class="bi bi-plus-lg"></i></div>
                                        New Phase
                                    </div>
                                </div>
                                <form action="<?= base_url('projectplots/phasecreate') ?>" method="post">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="project_id" value="<?= $projectId ?>">
                                    <div class="pp-card-body">
                                        <label class="form-label" for="name">Phase name</label>
                                        <input type="text" class="form-control" id="name" name="name" maxlength="100"
                                               placeholder="e.g. Launch — Block A" required>
                                        <label class="form-label mt-3" for="notes">Notes (optional)</label>
                                        <input type="text" class="form-control" id="notes" name="notes" maxlength="255"
                                               placeholder="e.g. 120 plots, launch pricing">
                                        <div class="pp-hint mt-2">New phases start closed.</div>
                                    </div>
                                    <div class="pp-card-footer">
                                        <button type="submit" class="pp-btn pp-btn-primary">
                                            <i class="bi bi-flag-fill"></i> Create Phase
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <!-- assign -->
                            <div class="pp-card">
                                <div class="pp-card-header">
                                    <div class="pp-card-title">
                                        <div class="pp-card-title-icon"><i class="bi bi-box-arrow-in-right"></i></div>
                                        Move Plots
                                    </div>
                                </div>
                                <form action="<?= base_url('projectplots/phaseassign') ?>" method="post">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="project_id" value="<?= $projectId ?>">
                                    <div class="pp-card-body">
                                        <label class="form-label" for="phase_id">Move into</label>
                                        <select class="form-select" id="phase_id" name="phase_id">
                                            <?php foreach ($phases as $ph): ?>
                                                <option value="<?= (int) $ph['id'] ?>"><?= esc($ph['name']) ?></option>
                                            <?php endforeach; ?>
                                            <option value="0">— Withhold from sale —</option>
                                        </select>

                                        <label class="form-label mt-3" for="selector">Plots</label>
                                        <textarea class="form-control" id="selector" name="selector" rows="3"
                                                  placeholder="1-120, 214, 113-A, S-01" required></textarea>
                                        <div class="pp-hint">
                                            Comma-separated. <code>1-120</code> is a range of plain numbers; lettered
                                            sub-plots (<code>113-A</code>) and shops (<code>S-01</code>) must be named
                                            individually, so a range can never release them by accident.
                                            Sold and held plots are never moved.
                                        </div>
                                    </div>
                                    <div class="pp-card-footer">
                                        <button type="submit" class="pp-btn pp-btn-primary">
                                            <i class="bi bi-arrow-right-circle"></i> Move Plots
                                        </button>
                                    </div>
                                </form>
                            </div>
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
