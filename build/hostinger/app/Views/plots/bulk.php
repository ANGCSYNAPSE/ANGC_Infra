<?php
/**
 * PLOT-4 — bulk inventory: generate a numbered run, or import a CSV.
 *
 * @var array $projects
 * @var int   $projectId
 * @var array $stats
 */
$curProject = null;
foreach ($projects as $p) {
    if ((int) $p['id'] === (int) $projectId) { $curProject = $p; break; }
}
$unit = $curProject['project_size_unit'] ?? 'sq.yd';
?>
<?= view('plots/_head', ['title' => $title ?? 'Bulk Add Plots']) ?>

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
                            <h1>Bulk Add Plots</h1>
                            <div class="pp-breadcrumb">
                                <a href="javascript:void(0);">ANGC Infra</a>
                                <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                                <a href="<?= base_url('projectplots/inventory?project_id=' . $projectId) ?>">Inventory</a>
                                <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                                <span>Bulk Add</span>
                            </div>
                        </div>
                        <div class="pp-header-actions">
                            <a href="<?= base_url('projectplots/inventory?project_id=' . $projectId) ?>" class="pp-btn pp-btn-ghost">
                                <i class="bi bi-arrow-left"></i> Back to Inventory
                            </a>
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

                    <div class="pp-stat-grid">
                        <div class="pp-stat">
                            <div class="pp-stat-label"><i class="bi bi-map"></i> Current Inventory</div>
                            <div class="pp-stat-value"><?= number_format($stats['total_plots']) ?></div>
                            <div class="pp-stat-sub"><?= number_format($stats['total_area'], 2) ?> <?= esc($unit) ?></div>
                        </div>
                        <div class="pp-stat available">
                            <div class="pp-stat-label"><i class="bi bi-unlock"></i> Available</div>
                            <div class="pp-stat-value"><?= number_format($stats['by_status']['available']['plots'] ?? 0) ?></div>
                            <div class="pp-stat-sub"><?= number_format($stats['by_status']['available']['area'] ?? 0, 2) ?> <?= esc($unit) ?></div>
                        </div>
                    </div>

                    <div class="row">

                        <!-- ── Generate a numbered run ─────────────────────── -->
                        <div class="col-xl-7 col-lg-12">
                            <div class="pp-card">
                                <div class="pp-card-header">
                                    <div class="pp-card-title">
                                        <div class="pp-card-title-icon"><i class="bi bi-123"></i></div>
                                        Generate a Numbered Run
                                    </div>
                                </div>

                                <form action="<?= base_url('projectplots/generate') ?>" method="post">
                                    <?= csrf_field() ?>
                                    <div class="pp-card-body">

                                        <div class="row g-4">
                                            <div class="col-md-12">
                                                <label class="form-label" for="gen_project">Project</label>
                                                <select class="form-select" id="gen_project" name="project_id" required>
                                                    <?php foreach ($projects as $p): ?>
                                                        <option value="<?= (int) $p['id'] ?>" <?= (int) $projectId === (int) $p['id'] ? 'selected' : '' ?>>
                                                            <?= esc($p['project_name']) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>

                                            <div class="col-md-4">
                                                <label class="form-label" for="block">Block</label>
                                                <input type="text" class="form-control" id="block" name="block" maxlength="20"
                                                       placeholder="A" value="<?= esc(old('block', 'A'), 'attr') ?>">
                                                <div class="pp-hint">Leave blank for unblocked numbering.</div>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label" for="khasra_no">Khasra No.</label>
                                                <input type="text" class="form-control" id="khasra_no" name="khasra_no" maxlength="100" list="khasraList"
                                                       placeholder="e.g. 748" value="<?= esc(old('khasra_no', ''), 'attr') ?>">
                                                <datalist id="khasraList">
                                                    <?php foreach ($khasras ?? [] as $k): ?><option value="<?= esc($k, 'attr') ?>"><?php endforeach; ?>
                                                </datalist>
                                                <div class="pp-hint">Optional. Every plot in this run gets this khasra.</div>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label" for="start_no">Start Number</label>
                                                <input type="number" min="1" class="form-control" id="start_no" name="start_no"
                                                       value="<?= esc(old('start_no', '1'), 'attr') ?>" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label" for="count">How Many</label>
                                                <input type="number" min="1" max="2000" class="form-control" id="count" name="count"
                                                       value="<?= esc(old('count', '100'), 'attr') ?>" required>
                                                <div class="pp-hint">Up to 2,000 per run.</div>
                                            </div>

                                            <?php if (!empty($houseTypes) && !empty($housingOptional)): ?>
                                            <div class="col-md-12">
                                                <label class="form-label" for="house_type_id">House Type</label>
                                                <select class="form-select" id="house_type_id" name="house_type_id"
                                                        onchange="var o=this.options[this.selectedIndex], s=document.getElementById('sizes'); if(o.value){s.value=o.getAttribute('data-size');s.readOnly=true;}else{s.readOnly=false;}">
                                                    <option value="" data-size="">Plain plots (no house) &mdash; sold at the project's plot rate</option>
                                                    <?php foreach ($houseTypes as $ht): ?>
                                                        <option value="<?= (int) $ht['id'] ?>" data-size="<?= esc((float) $ht['size_value'], 'attr') ?>">
                                                            <?= esc($ht['name']) ?> &middot; <?= esc((float) $ht['size_value']) ?> sq.yd &middot; &#8377;<?= number_format($ht['total_cost']) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <div class="pp-hint">Leave on "Plain plots" for land, or pick a house type to add houses of that type.</div>
                                            </div>
                                            <?php endif; ?>
                                            <?php if (!empty($houseTypes) && empty($housingOptional)): ?>
                                            <div class="col-md-8">
                                                <label class="form-label" for="house_type_id">House Type</label>
                                                <select class="form-select" id="house_type_id" name="house_type_id" required
                                                        onchange="var o=this.options[this.selectedIndex]; document.getElementById('sizes').value=o.getAttribute('data-size')||''; document.getElementById('sizes').dispatchEvent(new Event('input',{bubbles:true}));">
                                                    <?php foreach ($houseTypes as $ht): ?>
                                                        <option value="<?= (int) $ht['id'] ?>" data-size="<?= esc((float) $ht['size_value'], 'attr') ?>">
                                                            <?= esc($ht['name']) ?> &middot; <?= esc((float) $ht['size_value']) ?> sq.yd &middot; &#8377;<?= number_format($ht['total_cost']) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <input type="hidden" id="sizes" name="sizes" value="<?= esc((float) $houseTypes[0]['size_value'], 'attr') ?>">
                                                <div class="pp-hint">Every house in this run is of this type: its size and price (plot + building cost) come from the project's House Types.</div>
                                            </div>
                                            <?php else: ?>
                                            <div class="col-md-8">
                                                <label class="form-label" for="sizes">Size of each property (<?= esc($unit) ?>)</label>
                                                <input type="number" min="0.01" step="0.01" class="form-control" id="sizes" name="sizes"
                                                       value="<?= esc(old('sizes', ''), 'attr') ?>" required>
                                                <div class="pp-hint">
                                                    Every property in this group has this size. Add a separate group for each different size and quantity, or use the project's Inventory tab to add several groups together.
                                                </div>
                                            </div>
                                            <?php endif; ?>
                                            <div class="col-md-4">
                                                <label class="form-label" for="pad">Number Padding</label>
                                                <input type="number" min="0" max="6" class="form-control" id="pad" name="pad"
                                                       value="<?= esc(old('pad', '3'), 'attr') ?>">
                                                <div class="pp-hint">3 → <code>A-001</code>. 0 → <code>A-1</code>.</div>
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label" for="gen_plc">PLC for every plot in this run</label>
                                                <select class="form-select mb-3" id="gen_plc" name="plc_type">
                                                    <option value="none">None</option>
                                                    <option value="single">Single PLC</option>
                                                    <option value="double">Double PLC</option>
                                                    <option value="triple">Triple PLC</option>
                                                </select>
                                                <label class="form-label" for="gen_facing">Facing (optional)</label>
                                                <input type="text" class="form-control" id="gen_facing" name="facing" maxlength="30"
                                                       placeholder="e.g. East" value="<?= esc(old('facing'), 'attr') ?>">
                                            </div>

                                            <div class="col-md-12">
                                                <div class="alert mb-0" style="background:var(--pp-info-bg); color:#075985; border:1px solid #bae6fd; border-radius:var(--pp-radius-sm); font-size:.83rem;">
                                                    <i class="bi bi-info-circle-fill me-1"></i>
                                                    Preview: <strong id="genPreview">—</strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="pp-card-footer">
                                        <button type="submit" class="pp-btn pp-btn-primary">
                                            <i class="bi bi-plus-square-fill"></i> Generate Plots
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- ── CSV import ──────────────────────────────────── -->
                        <div class="col-xl-5 col-lg-12">
                            <div class="pp-card">
                                <div class="pp-card-header">
                                    <div class="pp-card-title">
                                        <div class="pp-card-title-icon"><i class="bi bi-filetype-csv"></i></div>
                                        Import from CSV
                                    </div>
                                </div>

                                <form action="<?= base_url('projectplots/import') ?>" method="post" enctype="multipart/form-data">
                                    <?= csrf_field() ?>
                                    <div class="pp-card-body">

                                        <label class="form-label" for="imp_project">Project</label>
                                        <select class="form-select mb-3" id="imp_project" name="project_id" required>
                                            <?php foreach ($projects as $p): ?>
                                                <option value="<?= (int) $p['id'] ?>" <?= (int) $projectId === (int) $p['id'] ? 'selected' : '' ?>>
                                                    <?= esc($p['project_name']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>

                                        <label class="form-label" for="csv_file">CSV File</label>
                                        <input type="file" class="form-control" id="csv_file" name="csv_file" accept=".csv" required>

                                        <div class="pp-hint mt-3">
                                            Required columns: <code>plot_no</code>, <code>size_value</code>.<br>
                                            Optional: <code>block</code>, <code>khasra_no</code>, <code>facing</code>, <code>is_corner</code>, <code>plc_type</code> (none / single / double).<br>
                                            Column order does not matter. Rows whose plot number already exists are
                                            skipped, and invalid rows are reported — the rest still import.
                                        </div>

                                        <a href="<?= base_url('projectplots/template') ?>" class="pp-btn pp-btn-ghost mt-3">
                                            <i class="bi bi-download"></i> Download Template
                                        </a>
                                    </div>

                                    <div class="pp-card-footer">
                                        <button type="submit" class="pp-btn pp-btn-primary">
                                            <i class="bi bi-upload"></i> Import CSV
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
        (function () {
            var ids = ['block', 'start_no', 'count', 'sizes', 'pad'];
            var out = document.getElementById('genPreview');
            if (!out) { return; }

            function pad(n, width) {
                var s = String(n);
                while (width > 0 && s.length < width) { s = '0' + s; }
                return s;
            }

            function render() {
                var block = (document.getElementById('block').value || '').trim();
                var start = parseInt(document.getElementById('start_no').value, 10) || 1;
                var count = parseInt(document.getElementById('count').value, 10) || 0;
                var width = parseInt(document.getElementById('pad').value, 10);
                if (isNaN(width)) { width = 3; }

                var sizes = (document.getElementById('sizes').value || '')
                    .split(',').map(function (s) { return parseFloat(s); })
                    .filter(function (n) { return !isNaN(n) && n > 0; });

                if (count < 1 || !sizes.length) { out.textContent = '—'; return; }

                function name(n) { return block ? block + '-' + pad(n, width) : pad(n, width); }

                var total = 0;
                for (var i = 0; i < count; i++) { total += sizes[i % sizes.length]; }

                var first = name(start) + ' (' + sizes[0] + ')';
                var last  = name(start + count - 1) + ' (' + sizes[(count - 1) % sizes.length] + ')';

                out.textContent = count + ' plots — ' + first + ' … ' + last
                    + ', totalling ' + total.toLocaleString('en-IN') + ' <?= esc($unit, 'js') ?>';
            }

            ids.forEach(function (id) {
                var el = document.getElementById(id);
                if (el) { el.addEventListener('input', render); }
            });
            render();
        })();
    </script>

<?= view('partials/confirm_dialog') ?>
</body>
</html>
