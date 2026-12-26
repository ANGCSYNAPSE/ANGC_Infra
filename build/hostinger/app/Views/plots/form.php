<?php
/**
 * PLOT-4 — add / edit a single plot.
 *
 * @var array      $projects
 * @var int        $projectId
 * @var array|null $plot       null when adding
 */
$isEdit    = !empty($plot);
$status    = $isEdit ? $plot['status'] : 'available';
$locked    = $isEdit && $status !== 'available';   // plot_no + size are billed facts
$committed = $isEdit && in_array($status, \App\Models\ProjectPlotModel::COMMITTED, true);

$curProject = null;
foreach ($projects as $p) {
    if ((int) $p['id'] === (int) $projectId) { $curProject = $p; break; }
}
$unit = $curProject['project_size_unit'] ?? 'sq.yd';

$old = static fn($k, $d = '') => old($k, $d);
?>
<?= view('plots/_head', ['title' => $title ?? 'Plot']) ?>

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
                            <h1><?= $isEdit ? 'Edit Plot' : 'Add Plot' ?></h1>
                            <div class="pp-breadcrumb">
                                <a href="javascript:void(0);">ANGC Infra</a>
                                <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                                <a href="<?= base_url('projectplots/inventory?project_id=' . $projectId) ?>">Inventory</a>
                                <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                                <span><?= $isEdit ? esc($plot['plot_no']) : 'New Plot' ?></span>
                            </div>
                        </div>
                    </div>

                    <?php if (session('errors')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius:var(--pp-radius-sm); border:none; background:var(--pp-danger-bg); color:var(--pp-danger);">
                            <ul class="mb-0">
                                <?php foreach (session('errors') as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?>
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius:var(--pp-radius-sm); border:none; background:var(--pp-danger-bg); color:var(--pp-danger);">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-xl-8 col-lg-10">
                            <div class="pp-card">
                                <div class="pp-card-header">
                                    <div class="pp-card-title">
                                        <div class="pp-card-title-icon"><i class="bi bi-pin-map-fill"></i></div>
                                        Plot Details
                                    </div>
                                    <?php if ($isEdit): ?>
                                        <span class="pp-status-badge <?= esc($status, 'attr') ?>"><?= ucfirst($status) ?></span>
                                    <?php endif; ?>
                                </div>

                                <form action="<?= base_url('projectplots/store' . ($isEdit ? '/' . $plot['id'] : '')) ?>" method="post">
                                    <?= csrf_field() ?>

                                    <div class="pp-card-body">

                                        <?php if ($locked): ?>
                                            <div class="pp-locked-note mb-4">
                                                <i class="bi bi-lock-fill me-1"></i>
                                                This plot is <strong><?= esc($status) ?></strong><?= $plot['sale_id'] ? ' against sale <strong>' . esc($plot['sale_id']) . '</strong>' : '' ?>.
                                                The plot number and size are what the buyer was billed for, so they are locked here.
                                                <?php if ($committed): ?>
                                                    Unwind the sale through the refund flow to change them.
                                                <?php else: ?>
                                                    Release the hold from the inventory list to edit them.
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>

                                        <div class="row g-4">

                                            <div class="col-md-6">
                                                <label class="form-label" for="project_id">Project</label>
                                                <select class="form-select" id="project_id" name="project_id" <?= $locked ? 'disabled' : '' ?> required>
                                                    <?php foreach ($projects as $p): ?>
                                                        <option value="<?= (int) $p['id'] ?>" <?= (int) $old('project_id', $projectId) === (int) $p['id'] ? 'selected' : '' ?>>
                                                            <?= esc($p['project_name']) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <?php if ($locked): ?>
                                                    <input type="hidden" name="project_id" value="<?= (int) $projectId ?>">
                                                <?php endif; ?>
                                                <div class="pp-hint">Only projects of type <em>plot</em> are listed.</div>
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label" for="plot_no">Plot Number</label>
                                                <input type="text" class="form-control" id="plot_no" name="plot_no" maxlength="50"
                                                       placeholder="e.g. A-001" required
                                                       value="<?= esc($old('plot_no', $isEdit ? $plot['plot_no'] : ''), 'attr') ?>"
                                                       <?= $locked ? 'readonly' : '' ?>>
                                                <div class="pp-hint">Must be unique within the project.</div>
                                            </div>

                                            <?php if (!empty($houseTypes)): ?>
                                            <div class="col-md-12">
                                                <label class="form-label" for="house_type_id">House Type</label>
                                                <select class="form-select" id="house_type_id" name="house_type_id" <?= empty($housingOptional) ? 'required' : '' ?> <?= $locked ? 'disabled' : '' ?>
                                                        onchange="var o=this.options[this.selectedIndex]; var s=document.getElementById('size_value'); if(o.getAttribute('data-size')){s.value=o.getAttribute('data-size');}">
                                                    <?php $curType = (int) $old('house_type_id', $isEdit ? (int) ($plot['house_type_id'] ?? 0) : 0); ?>
                                                    <?php if (!empty($housingOptional)): ?><option value="" data-size="">Plain plot (no house) &mdash; sold at the project's plot rate</option><?php endif; ?>
                                                    <?php foreach ($houseTypes as $ht): ?>
                                                        <option value="<?= (int) $ht['id'] ?>" data-size="<?= esc((float) $ht['size_value'], 'attr') ?>" <?= $curType === (int) $ht['id'] ? 'selected' : '' ?>>
                                                            <?= esc($ht['name']) ?> &middot; <?= esc((float) $ht['size_value']) ?> sq.yd &middot; &#8377;<?= number_format($ht['total_cost']) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <?php if ($locked): ?><input type="hidden" name="house_type_id" value="<?= $curType ?>"><?php endif; ?>
                                                <div class="pp-hint">The size and price (plot + building cost) come from the house type.</div>
                                            </div>
                                            <?php endif; ?>

                                            <div class="col-md-4">
                                                <label class="form-label" for="size_value">Size (<?= esc($unit) ?>)</label>
                                                <input type="number" step="0.01" min="0.01" class="form-control" id="size_value" name="size_value"
                                                       placeholder="e.g. 120" required
                                                       value="<?= esc($old('size_value', $isEdit ? $plot['size_value'] : ''), 'attr') ?>"
                                                       <?= $locked ? 'readonly' : '' ?>>
                                                <div class="pp-hint">This is what the buyer is billed for — one unit per <?= esc($unit) ?>.</div>
                                            </div>

                                            <div class="col-md-4">
                                                <label class="form-label" for="block">Block</label>
                                                <input type="text" class="form-control" id="block" name="block" maxlength="20" placeholder="e.g. A"
                                                       value="<?= esc($old('block', $isEdit ? (string) $plot['block'] : ''), 'attr') ?>">
                                            </div>

                                            <div class="col-md-4">
                                                <label class="form-label" for="khasra_no">Khasra No.</label>
                                                <input type="text" class="form-control" id="khasra_no" name="khasra_no" maxlength="100" list="khasraList"
                                                       placeholder="e.g. 748"
                                                       value="<?= esc($old('khasra_no', $isEdit ? (string) ($plot['khasra_no'] ?? '') : ''), 'attr') ?>">
                                                <datalist id="khasraList">
                                                    <?php foreach ($khasras ?? [] as $k): ?><option value="<?= esc($k, 'attr') ?>"><?php endforeach; ?>
                                                </datalist>
                                                <div class="pp-hint">Pick one from the project's Khasra Mapping, or type it.</div>
                                            </div>

                                            <div class="col-md-4">
                                                <label class="form-label" for="facing">Facing</label>
                                                <input type="text" class="form-control" id="facing" name="facing" maxlength="30" placeholder="e.g. East"
                                                       value="<?= esc($old('facing', $isEdit ? (string) $plot['facing'] : ''), 'attr') ?>">
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label" for="plc_type">PLC (Preferential Location Charges)</label>
                                                <?php $curPlc = (string) $old('plc_type', $isEdit ? (string) ($plot['plc_type'] ?? 'none') : 'none'); ?>
                                                <select class="form-select" id="plc_type" name="plc_type">
                                                    <option value="none" <?= $curPlc === 'none' ? 'selected' : '' ?>>None</option>
                                                    <option value="single" <?= $curPlc === 'single' ? 'selected' : '' ?>>Single PLC</option>
                                                    <option value="double" <?= $curPlc === 'double' ? 'selected' : '' ?>>Double PLC</option>
                                                    <option value="triple" <?= $curPlc === 'triple' ? 'selected' : '' ?>>Triple PLC</option>
                                                </select>
                                                <div class="pp-hint">Charged as a % of the basic cost at registry, per the project's PLC rates.</div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" id="is_corner" name="is_corner"
                                                        <?= $old('is_corner', $isEdit ? (int) $plot['is_corner'] : 0) ? 'checked' : '' ?>>
                                                    <label class="form-check-label" for="is_corner" style="text-transform:none; letter-spacing:0; font-size:.9rem; color:var(--pp-text-primary);">
                                                        Corner plot
                                                    </label>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <!-- ── What each side abuts ──────────────────────────────── -->
                                    <div class="pp-card-header" style="border-top:1px solid var(--pp-border);">
                                        <div class="pp-card-title">
                                            <div class="pp-card-title-icon"><i class="bi bi-compass"></i></div>
                                            Sides &amp; Frontage
                                        </div>
                                        <?php if ($isEdit && !empty($plot['sides_source'])): ?>
                                            <span class="pp-status-badge <?= $plot['sides_source'] === 'derived' ? 'booked' : 'primary' ?>">
                                                <?= $plot['sides_source'] === 'derived' ? 'Derived from the layout' : 'Edited by hand' ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="pp-card-body">
                                        <p class="pp-hint mb-3" style="margin-top:0;">
                                            Sides are named from the road looking into the plot. Adjoining plot numbers
                                            are worked out from the layout drawing by
                                            <code>php spark plots:derive-sides</code> — normally you only describe the
                                            <strong>open</strong> sides (road, park, boundary wall). Saving here marks
                                            this plot as hand-edited so a re-derivation will not overwrite it.
                                        </p>

                                        <?php
                                        $sideLabels = [
                                            'front' => ['Front', 'The side you arrive on'],
                                            'rear'  => ['Rear',  'Opposite the front'],
                                            'left'  => ['Left',  'Standing on the road, looking in'],
                                            'right' => ['Right', 'Standing on the road, looking in'],
                                        ];
                                        $types = \App\Models\ProjectPlotModel::SIDE_TYPES;
                                        foreach ($sideLabels as $sk => [$sLabel, $sHint]):
                                            $tVal = $old("side_{$sk}_type",  $isEdit ? (string) $plot["side_{$sk}_type"] : '');
                                            $rVal = $old("side_{$sk}_ref",   $isEdit ? (string) $plot["side_{$sk}_ref"] : '');
                                            $wVal = $old("side_{$sk}_width_ft", $isEdit ? (string) $plot["side_{$sk}_width_ft"] : '');
                                        ?>
                                            <div class="row g-3 align-items-end mb-3">
                                                <div class="col-md-3">
                                                    <label class="form-label" for="side_<?= $sk ?>_type"><?= $sLabel ?></label>
                                                    <select class="form-select side-type" id="side_<?= $sk ?>_type" name="side_<?= $sk ?>_type" data-side="<?= $sk ?>">
                                                        <option value="">— not described —</option>
                                                        <?php foreach ($types as $tk => $tLabel): ?>
                                                            <option value="<?= $tk ?>" <?= $tVal === $tk ? 'selected' : '' ?>><?= esc($tLabel) ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                    <div class="pp-hint"><?= esc($sHint) ?></div>
                                                </div>
                                                <div class="col-md-5">
                                                    <label class="form-label" for="side_<?= $sk ?>_ref">Plot number / name</label>
                                                    <input type="text" class="form-control" id="side_<?= $sk ?>_ref" name="side_<?= $sk ?>_ref"
                                                           maxlength="100" placeholder="e.g. 214, or Central Park"
                                                           value="<?= esc($rVal, 'attr') ?>">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label" for="side_<?= $sk ?>_width_ft">Road width (ft)</label>
                                                    <input type="number" step="0.5" min="0" class="form-control side-width"
                                                           id="side_<?= $sk ?>_width_ft" name="side_<?= $sk ?>_width_ft"
                                                           data-side="<?= $sk ?>" placeholder="e.g. 30"
                                                           value="<?= esc($wVal, 'attr') ?>">
                                                    <div class="pp-hint">Only for roads.</div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>

                                    <div class="pp-card-footer">
                                        <a href="<?= base_url('projectplots/inventory?project_id=' . $projectId) ?>" class="pp-btn pp-btn-ghost">Cancel</a>
                                        <button type="submit" class="pp-btn pp-btn-primary">
                                            <i class="bi bi-floppy-fill"></i> <?= $isEdit ? 'Update Plot' : 'Save Plot' ?>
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
    <script>
    "use strict";
    // A width only means something for a road, so grey it out otherwise.
    (function () {
        function sync(sel) {
            var w = document.getElementById('side_' + sel.dataset.side + '_width_ft');
            if (!w) { return; }
            var isRoad = sel.value === 'road';
            w.disabled = !isRoad;
            w.style.opacity = isRoad ? '1' : '.5';
            if (!isRoad) { w.value = ''; }
        }
        document.querySelectorAll('.side-type').forEach(function (sel) {
            sync(sel);
            sel.addEventListener('change', function () { sync(sel); });
        });
    })();
    </script>

<?= view('partials/confirm_dialog') ?>
</body>
</html>
