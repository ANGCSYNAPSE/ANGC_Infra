<?php
$isEdit = isset($project);
$projectId = $project['id'] ?? null;
$oldPost = session()->get('_ci_old_input')['post'] ?? null;
$project = array_replace($project ?? [], is_array($oldPost) ? $oldPost : []);
if (is_array($oldPost)) {
    $tiers = [];
    foreach ((array) ($oldPost['tier_start'] ?? []) as $i => $start) {
        $tiers[] = ['start_unit' => $start, 'end_unit' => $oldPost['tier_end'][$i] ?? '', 'increase_value' => $oldPost['tier_value'][$i] ?? '', 'increase_step' => $oldPost['tier_step'][$i] ?? ''];
    }
    if (isset($oldPost['slab_after'])) {
        $priceSlabs = [];
        foreach ((array) $oldPost['slab_after'] as $i => $a) {
            $priceSlabs[] = ['after_sqyd' => $a, 'change_per_sqyd' => $oldPost['slab_change'][$i] ?? ''];
        }
    }
}
?>
<?php if ($error = session()->getFlashdata('error')): ?>
    <div class="alert alert-danger" role="alert"><?= esc($error) ?></div>
<?php endif; ?>
<?php foreach ((array) session()->getFlashdata('errors') as $error): ?>
    <div class="alert alert-danger" role="alert"><?= esc($error) ?></div>
<?php endforeach; ?>
<div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white py-3">
        <h5 class="mb-0 fw-bold text-white"><?= $isEdit ? 'Edit Project: ' . esc($project['project_name']) : 'Create New Project' ?></h5>
    </div>
    <div class="card-body p-4">
        <form id="projectForm" action="<?= base_url('projects/store' . ($isEdit ? '/' . $projectId : '')) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            
            <!-- Four tabs, one form: every tab's fields are saved together by "Save Configuration". -->
            <ul class="nav nav-tabs proj-tabs mb-4" role="tablist">
                <li class="nav-item" role="presentation"><button class="nav-link active" id="pt-details-tab" data-bs-toggle="tab" data-bs-target="#pt-details" type="button" role="tab" aria-controls="pt-details" aria-selected="true"><i class="fas fa-info-circle me-1"></i>Project Details</button></li>
                <li class="nav-item" role="presentation"><button class="nav-link" id="pt-inventory-tab" data-bs-toggle="tab" data-bs-target="#pt-inventory" type="button" role="tab" aria-controls="pt-inventory" aria-selected="false"><i class="fas fa-layer-group me-1"></i>Inventory</button></li>
                <li class="nav-item" role="presentation"><button class="nav-link" id="pt-price-tab" data-bs-toggle="tab" data-bs-target="#pt-price" type="button" role="tab" aria-controls="pt-price" aria-selected="false"><i class="fas fa-tag me-1"></i>Price List</button></li>
                <?php /* Commission tab hidden; its fields still submit saved values.
                <li class="nav-item" role="presentation"><button class="nav-link" id="pt-commission-tab" data-bs-toggle="tab" data-bs-target="#pt-commission" type="button" role="tab" aria-controls="pt-commission" aria-selected="false"><i class="fas fa-coins me-1"></i>Commission</button></li>
                */ ?>
            </ul>
            <div class="tab-content">
            <div class="tab-pane fade show active" id="pt-details" role="tabpanel" aria-labelledby="pt-details-tab">
            <!-- PROJECT DETAILS: label on the left, field on the right, two pairs per row. -->
            <?php
                // NULL while the type may still be changed; otherwise the reason it may not (edit screen only).
                $typeLocked  = !empty($typeLock);
                $currentType = $project['project_type'] ?? 'plot';
                $hasPlot     = in_array($currentType, ['plot', 'both'], true);
                $hasHousing  = in_array($currentType, ['housing', 'both'], true);
                $propOptions = \App\Models\ProjectModel::PROPERTY_TYPES;
                $propSel     = $project['property_types'] ?? null;
                $propSel     = is_array($propSel) ? $propSel : array_filter(explode(',', (string) $propSel));
                if ($propSel === [] && $isEdit) {
                    // Saved before the dropdown existed: residential plot / house, from the project type.
                    $propSel = array_merge($hasPlot ? ['res_plot'] : [], $hasHousing ? ['res_house'] : []);
                }
                $propSel   = array_values(array_intersect(array_keys($propOptions), $propSel));
                $selPlot   = (bool) array_intersect($propSel, ['res_plot', 'com_plot']);
                $selHouse  = (bool) array_intersect($propSel, ['res_house', 'com_building']);
            ?>
            <div class="pd-form mb-4">
                <div class="row g-3 align-items-start">
                    <label class="col-md-2 col-form-label" for="pdName">Project Name:</label>
                    <div class="col-md-4">
                        <input type="hidden" name="total_units" id="totalUnits" value="<?= esc($project['total_units'] ?? '') ?>">
                        <?php /* the layout area is the plots' total (set on save) and is measured in sq. yd */ ?>
                        <input type="hidden" name="project_size_unit" value="<?= esc($project['project_size_unit'] ?? 'Sq. Yards') ?>">
                        <input type="text" name="project_name" id="pdName" class="form-control" placeholder="Enter project name" value="<?= esc($project['project_name'] ?? '') ?>" required>
                    </div>
                    <label class="col-md-2 col-form-label">Project Type:</label>
                    <div class="col-md-4">
                        <input type="hidden" name="types_present" value="1">
                        <input type="hidden" id="projectType" data-current="<?= esc($currentType) ?>">
                        <?php /* What the controller reads (plot / housing); kept in step with the dropdown by the script below. */ ?>
                        <input class="d-none" type="checkbox" name="type_plot" id="typePlot" value="1" <?= $selPlot ? 'checked' : '' ?> <?= $typeLocked ? 'disabled' : '' ?>>
                        <input class="d-none" type="checkbox" name="type_housing" id="typeHousing" value="1" <?= $selHouse ? 'checked' : '' ?> <?= $typeLocked ? 'disabled' : '' ?>>
                        <div class="dropdown pd-type">
                            <button class="form-select text-start text-truncate" type="button" id="pdTypeBtn" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" data-placeholder="Select type of property">
                                <?= $propSel ? esc(implode(', ', array_map(static fn ($c) => $propOptions[$c], $propSel))) : 'Select type of property' ?>
                            </button>
                            <div class="dropdown-menu w-100 p-1" aria-labelledby="pdTypeBtn">
                                <?php foreach ($propOptions as $code => $label):
                                    $isPlotKind = in_array($code, ['res_plot', 'com_plot'], true);
                                    // A locked project keeps its plot / housing split; residential <-> commercial may change.
                                    $offLocked  = $typeLocked && !($isPlotKind ? $hasPlot : $hasHousing); ?>
                                <label class="dropdown-item d-flex align-items-center gap-2 rounded-2 mb-0<?= $offLocked ? ' text-muted' : '' ?>">
                                    <input class="form-check-input m-0 pd-type-opt" type="checkbox" name="property_types[]" value="<?= esc($code) ?>" data-kind="<?= $isPlotKind ? 'plot' : 'housing' ?>" data-label="<?= esc($label) ?>" <?= in_array($code, $propSel, true) ? 'checked' : '' ?> <?= $offLocked ? 'disabled' : '' ?>>
                                    <?= esc($label) ?>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php if ($typeLocked): ?>
                            <div class="form-text text-warning-emphasis">
                                <i class="fas fa-lock me-1"></i>Plot / house locked &mdash; <?= esc($typeLock) ?>.
                            </div>
                        <?php endif; ?>
                    </div>
                    <label class="col-md-2 col-form-label" for="pdRera">RERA No.:</label>
                    <div class="col-md-4"><input type="text" name="rera_numbers" id="pdRera" class="form-control" maxlength="255" value="<?= esc($project['rera_numbers'] ?? '') ?>" placeholder="RAJ/P/2019/1085, 1086"></div>

                    <label class="col-md-2 col-form-label" for="pdAddr">Address:</label>
                    <div class="col-md-4"><input type="text" name="project_address" id="pdAddr" class="form-control" value="<?= esc($project['project_address'] ?? '') ?>" placeholder="Full street address"></div>
                    <label class="col-md-2 col-form-label" for="pdCity">City:</label>
                    <div class="col-md-4"><input type="text" name="city" id="pdCity" class="form-control" value="<?= esc($project['city'] ?? '') ?>" placeholder="Enter city"></div>

                    <label class="col-md-2 col-form-label" for="pdState">State:</label>
                    <div class="col-md-4"><input type="text" name="state" id="pdState" class="form-control" value="<?= esc($project['state'] ?? '') ?>" placeholder="Enter state"></div>
                    <label class="col-md-2 col-form-label" for="pdPin">Pin Code:</label>
                    <div class="col-md-4"><input type="text" name="pin_code" id="pdPin" class="form-control" value="<?= esc($project['pin_code'] ?? '') ?>" placeholder="Enter pin code"></div>

                    <label class="col-md-2 col-form-label" for="pdCountry">Country:</label>
                    <div class="col-md-4"><input type="text" name="country" id="pdCountry" class="form-control" value="<?= esc($project['country'] ?? 'India') ?>"></div>
                    <label class="col-md-2 col-form-label" for="pdMaps">Google Maps URL:</label>
                    <div class="col-md-4"><input type="text" name="location" id="pdMaps" class="form-control" value="<?= esc($project['location'] ?? '') ?>" placeholder="https://maps.google.com/..."></div>

                    <label class="col-md-2 col-form-label" for="description">Description:</label>
                    <div class="col-md-10">
                        <?php
                            // A plain text box. Descriptions saved by the old rich-text editor are HTML:
                            // shown here as their text, one paragraph / line per line.
                            $descText = (string) ($project['description'] ?? '');
                            if ($descText !== strip_tags($descText)) {
                                $descText = html_entity_decode(strip_tags(preg_replace('#<br\s*/?>|</(p|div|li|h[1-6])>#i', "\n", $descText)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                                $descText = trim(preg_replace("/\n{3,}/", "\n\n", $descText));
                            }
                        ?>
                        <textarea name="description" id="description" class="form-control pd-desc" rows="1" placeholder="Short description of the project"><?= esc($descText) ?></textarea>
                    </div>

                    <label class="col-md-2 col-form-label" for="imgUpload">Project Images:</label>
                    <div class="col-md-4">
                        <input type="file" name="project_images_upload[]" id="imgUpload" class="form-control" multiple accept="image/*">
                    </div>
                    <!-- the images sit to the right of the upload box -->
                    <div class="col-md-6 d-flex flex-wrap align-items-center gap-2">
                        <?php
                        $imgs = $project['project_images'] ?? [];
                        if (is_string($imgs)) $imgs = json_decode($imgs, true) ?? [];
                        if (!empty($imgs)): ?>
                                <div class="d-flex flex-wrap gap-2">
                                    <?php foreach ($imgs as $url): ?>
                                        <div class="position-relative border rounded p-1 bg-light" style="width: 80px; height: 80px;">
                                            <img src="<?= esc($url) ?>" class="w-100 h-100 object-fit-cover rounded" alt="Project Image">
                                            <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 p-0 rounded-circle delete-img" style="width: 20px; height: 20px; font-size: 10px;">
                                                <i class="fas fa-times"></i>
                                            </button>
                                            <input type="hidden" name="existing_project_images[]" value="<?= esc($url) ?>">
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                        <?php endif; ?>
                        <div id="newImagePreview" class="d-flex flex-wrap gap-2"></div>
                    </div>
                    <?php /* 3D Map / Embed: hidden for now; the saved code is kept (hidden field below) so saving does not wipe it.
                    <label class="col-md-2 col-form-label" for="pdMap">3D Map / Embed:</label>
                    <div class="col-md-4"><textarea name="map" id="pdMap" class="form-control pd-desc" rows="1" placeholder="&lt;iframe&gt; embed code"><?= $project['map'] ?? '' ?></textarea></div>
                    */ ?>
                    <input type="hidden" name="map" value="<?= esc($project['map'] ?? '', 'attr') ?>">

                </div>
            </div>

            </div>
            <div class="tab-pane fade" id="pt-inventory" role="tabpanel" aria-labelledby="pt-inventory-tab">
            <!-- PLOTS & HOUSES: created with the project on the final Save (ProjectController 3d). -->
            <?php
                $oldRuns = is_array($oldPost) ? (array) ($oldPost['run_numbers'] ?? []) : [];
                $runRows = $oldRuns !== [] ? array_keys($oldRuns) : [0];
                $runVal  = static fn (string $f, $i) => is_array($oldPost) ? (string) (($oldPost[$f] ?? [])[$i] ?? '') : '';
            ?>
            <div class="card mb-4 border-light-subtle shadow-sm" id="plotRunsCard">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-1">
                        <h6 class="text-primary fw-bold mb-0"><i class="fas fa-th me-2"></i>PLOTS &amp; HOUSES</h6>
                        <button type="button" class="btn btn-sm btn-primary" id="addRunBtn"><i class="fas fa-plus me-1"></i>Add Row</button>
                    </div>
                    <p class="small text-muted mt-2">Enter the plot or house numbers, for example: <strong>1-10, 13, 18, 19-25</strong>. Enter their size. Use a new row for a different size or type. The count is automatic.</p>
                    <div id="inventoryGroupSummary" class="alert alert-light border small" aria-live="polite"></div>
                    <div>
                        <table class="table table-sm align-middle mb-2 stack-table" id="plotRunsTable">
                            <thead class="table-light">
                                <?php $sh = static fn (string $k): string => esc(\App\Models\ProjectPlotModel::SHEET_COLUMNS[$k][0]); /* headings as on the plot sheet */ ?>
                                <tr class="text-nowrap">
                                    <th style="min-width:75px;"><?= $sh('block') ?></th>
                                    <th style="min-width:190px;"><?= $sh('plot_no') ?></th>
                                    <th style="min-width:70px;"><?= $sh('plot_count') ?></th>
                                    <th style="min-width:85px;"><?= $sh('width') ?></th>
                                    <th style="min-width:85px;"><?= $sh('length') ?></th>
                                    <th style="min-width:100px;"><?= $sh('size_value') ?></th>
                                    <th style="min-width:150px;">Type</th>
                                    <th style="min-width:110px;"><?= $sh('facing') ?></th>
                                    <th style="min-width:110px;"><?= $sh('front') ?></th>
                                    <th style="min-width:100px;"><?= $sh('north') ?></th>
                                    <th style="min-width:100px;"><?= $sh('south') ?></th>
                                    <th style="min-width:100px;"><?= $sh('back') ?></th>
                                    <th style="min-width:95px;">PLC</th>
                                    <th style="min-width:80px;">Corner</th>
                                    <th style="min-width:100px;">Khasra No.</th>
                                    <th style="min-width:120px;"><?= $sh('remark') ?></th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($runRows as $ri): ?>
                                <tr class="run-row">
                                    <td><input type="text" name="run_block[]" class="form-control form-control-sm" maxlength="20" placeholder="A" value="<?= esc($runVal('run_block', $ri)) ?>"></td>
                                    <td><input type="text" name="run_numbers[]" class="form-control form-control-sm" placeholder="1-10, 13, 18, 19-25" aria-label="Plot or house numbers" value="<?= esc($runVal('run_numbers', $ri)) ?>"><div class="small text-danger run-error" aria-live="polite"></div></td>
                                    <td><input type="number" name="run_count[]" class="form-control form-control-sm bg-light" readonly tabindex="-1" aria-label="Number of plots or houses" value="0"></td>
                                    <td><input type="number" name="run_width[]" class="form-control form-control-sm" min="0" step="0.01" placeholder="ft" aria-label="Width (ft)" value="<?= esc($runVal('run_width', $ri)) ?>"></td>
                                    <td><input type="number" name="run_length[]" class="form-control form-control-sm" min="0" step="0.01" placeholder="ft" aria-label="Length (ft)" value="<?= esc($runVal('run_length', $ri)) ?>"></td>
                                    <td><input type="number" name="run_sizes[]" class="form-control form-control-sm run-sizes" min="0.01" step="0.01" placeholder="100" aria-label="Area (sq. yd)" value="<?= esc($runVal('run_sizes', $ri)) ?>"></td>
                                    <td>
                                        <?php /* plot = residential plot, shop = commercial plot, house:<name> = a house type */ ?>
                                        <select name="run_type[]" class="form-select form-select-sm run-house" data-value="<?= esc($runVal('run_type', $ri)) ?>">
                                            <option value="plot">Residential Plot</option>
                                        </select>
                                    </td>
                                    <td>
                                        <select name="run_facing[]" class="form-select form-select-sm">
                                            <?php foreach (['' => '—', 'East' => 'East', 'West' => 'West', 'North' => 'North', 'South' => 'South', 'North-East' => 'North-East', 'North-West' => 'North-West', 'South-East' => 'South-East', 'South-West' => 'South-West'] as $fv => $fl): ?>
                                            <option value="<?= esc($fv) ?>" <?= $runVal('run_facing', $ri) === $fv ? 'selected' : '' ?>><?= esc($fl) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <?php foreach (['run_front' => 'Road 30 Ft', 'run_north' => '', 'run_south' => '', 'run_back' => ''] as $sf => $ph): ?>
                                    <td><input type="text" name="<?= $sf ?>[]" class="form-control form-control-sm" maxlength="100" placeholder="<?= esc($ph) ?>" aria-label="<?= esc(ucfirst(substr($sf, 4))) ?> side" value="<?= esc($runVal($sf, $ri)) ?>"></td>
                                    <?php endforeach; ?>
                                    <td>
                                        <select name="run_plc[]" class="form-select form-select-sm">
                                            <?php foreach (['none' => 'None', 'single' => 'Single', 'double' => 'Double'] as $pv => $pl): ?>
                                            <option value="<?= $pv ?>" <?= $runVal('run_plc', $ri) === $pv ? 'selected' : '' ?>><?= $pl ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td><select name="run_corner[]" class="form-select form-select-sm"><option value="0">No</option><option value="1" <?= $runVal('run_corner', $ri) === '1' ? 'selected' : '' ?>>Yes</option></select></td>
                                    <td><input type="text" name="run_khasra[]" class="form-control form-control-sm" maxlength="100" aria-label="Khasra no." value="<?= esc($runVal('run_khasra', $ri)) ?>"></td>
                                    <td><input type="text" name="run_remark[]" class="form-control form-control-sm" maxlength="255" aria-label="Remark" value="<?= esc($runVal('run_remark', $ri)) ?>"></td>
                                    <td class="cell-del"><button type="button" class="btn btn-sm btn-outline-danger run-del" title="Remove this run"><i class="fas fa-trash-alt"></i></button></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="row g-3 align-items-center mt-1">
                        <label class="col-md-2 col-form-label fw-semibold" for="plotsCsv">Plot sheet (.xlsx / CSV):</label>
                        <div class="col-md-6">
                            <div class="input-group">
                                <input type="file" id="plotsCsv" class="form-control" accept=".csv,.xlsx" aria-describedby="csvReviewMessage">
                                <button type="button" class="btn btn-primary" id="loadSheetBtn"><i class="fas fa-table me-1"></i>Load plots</button>
                            </div>
                        </div>
                        <div class="col-md-4 small">
                            <a href="<?= site_url('projectplots/template?review=1') ?>"><i class="fas fa-file-download me-1"></i>Download the sheet template</a>
                        </div>
                    </div>
                    <p class="small text-muted mt-2 mb-1">One plot per row, with the plot sheet's headings: <?= esc(implode(', ', array_column(\App\Models\ProjectPlotModel::SHEET_COLUMNS, 0))) ?>. Plot No. and AREA (SQYDS) are needed; columns can be in any order. Load the sheet, correct any plot below, then save the project. Plot numbers already saved are skipped.</p>
                    <div id="csvReviewMessage" class="small" role="status" aria-live="polite"></div>
                    <?php
                        // the list: what was posted (a refused save), else on Edit the project's saved plots, in sheet order
                        $sheetSaved = is_array($oldPost) ? (string) ($oldPost['sheet_json'] ?? '')
                            : ($isEdit ? (($r = (new \App\Models\ProjectPlotModel())->sheetRowsForProject((int) $projectId)) ? json_encode($r) : '') : '');
                    ?>
                    <input type="hidden" name="sheet_json" id="sheetJson" value="<?= esc($sheetSaved, 'attr') ?>">
                    <div id="sheetReview" class="mt-3" hidden>
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                            <strong id="sheetCount"></strong>
                            <input type="search" id="sheetFind" class="form-control form-control-sm" style="max-width:200px;" placeholder="Find plot no." aria-label="Find plot number">
                            <button type="button" class="btn btn-sm btn-outline-primary ms-auto" id="sheetAdd"><i class="fas fa-plus me-1"></i>Add plot</button>
                            <button type="button" class="btn btn-sm btn-outline-danger" id="sheetClear"><i class="fas fa-times me-1"></i>Remove all</button>
                        </div>
                        <?php /* wide screens show every column; narrower ones scroll sideways */ ?>
                        <div class="table-responsive border rounded">
                            <table class="table table-sm table-hover align-middle mb-0 sheet-table">
                                <thead class="table-light"><tr id="sheetHead"></tr></thead>
                                <tbody id="sheetBody"></tbody>
                            </table>
                        </div>
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-2">
                            <span class="small text-muted" id="sheetPageInfo" aria-live="polite"></span>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <nav aria-label="Pages of the plot list"><ul class="pagination pagination-sm mb-0 sheet-pages" id="sheetPager"></ul></nav>
                                <select class="form-select form-select-sm" id="sheetPageSize" style="width:auto;" aria-label="Plots per page">
                                    <?php foreach ([10, 25, 50, 100] as $ps): ?><option value="<?= $ps ?>"><?= $ps ?> / page</option><?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- HOUSE DETAILS: per house type, same order as House Types on the Price List. -->
            <?php $hInv = !empty($houseTypes) ? $houseTypes : [['id' => 0, 'name' => '', 'size_value' => '']]; ?>
            <div class="card mb-4 border-light-subtle shadow-sm" id="houseInvCard">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="text-primary fw-bold mb-0"><i class="fas fa-house me-2"></i>HOUSE TYPES</h6>
                        <button type="button" class="btn btn-sm btn-success shadow-sm" id="addHouseRow"><i class="fas fa-plus me-1"></i> Add House Type</button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="min-width:150px;">Name / plan</th>
                                    <th style="min-width:100px;">Size (sq. yd)</th>
                                    <th style="min-width:190px;">Floor plan</th>
                                    <th style="min-width:180px;">Unit configuration</th>
                                    <th style="min-width:180px;">Construction area</th>
                                    <th style="min-width:110px;">Plot dimensions</th>
                                    <th style="min-width:90px;">Rentable units</th>
                                    <th style="min-width:180px;">Rental note</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="houseInvContainer">
                                <?php foreach ($hInv as $hi => $h): ?>
                                <tr>
                                    <td><input type="text" name="house_name[]" class="form-control form-control-sm hinv-name" maxlength="120" placeholder="e.g. 2 BHK Villa" value="<?= esc($h['name'] ?? '', 'attr') ?>"></td>
                                    <td><select name="house_size[]" class="form-select form-select-sm hinv-size" aria-label="Size (sq. yd)"><?php if (($h['size_value'] ?? '') !== ''): $hs = rtrim(rtrim(number_format((float) $h['size_value'], 2, '.', ''), '0'), '.'); ?><option value="<?= esc($hs, 'attr') ?>" selected><?= esc($hs) ?></option><?php else: ?><option value="">Select area</option><?php endif; ?></select></td>
                                    <td>
                                        <input type="hidden" name="house_plan_existing[]" value="<?= esc($h['floor_plan'] ?? '', 'attr') ?>">
                                        <?php if (!empty($h['floor_plan'])): ?>
                                            <a href="<?= base_url($h['floor_plan']) ?>" target="_blank" class="small d-block mb-1">View current plan</a>
                                        <?php endif; ?>
                                        <input type="file" name="house_plan[]" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp,image/gif">
                                    </td>
                                    <td><input type="text" name="house_unit_config[]" class="form-control form-control-sm" maxlength="255" placeholder="e.g. 8 RK units" value="<?= esc($h['unit_config'] ?? '', 'attr') ?>"></td>
                                    <td><input type="text" name="house_area[]" class="form-control form-control-sm" maxlength="255" placeholder="e.g. GF 900 + 1F 960 sq.ft" value="<?= esc($h['construction_area'] ?? '', 'attr') ?>"></td>
                                    <td><input type="text" name="house_dims[]" class="form-control form-control-sm" maxlength="60" placeholder="e.g. 20' x 45'" value="<?= esc($h['plot_dimensions'] ?? '', 'attr') ?>"></td>
                                    <td><input type="number" name="house_rental_units[]" class="form-control form-control-sm" min="0" step="1" value="<?= esc($h['rental_units'] ?? '', 'attr') ?>"></td>
                                    <td><input type="text" name="house_roi_note[]" class="form-control form-control-sm" maxlength="255" value="<?= esc($h['roi_note'] ?? '', 'attr') ?>"></td>
                                    <td><button type="button" class="btn btn-sm btn-outline-danger remove-house" title="Remove this house type"><i class="fas fa-trash-alt"></i></button></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- SHOP PLOTS (commercial land): added like plot rows (type "shop"), with their own rate -->
            <?php
                $shopSaved = $isEdit ? (new \App\Models\ProjectPlotModel())->select('size_value, COUNT(*) AS n', false)
                    ->where('project_id', (int) $projectId)->where('plot_kind', 'shop')->where('(house_type_id IS NULL OR house_type_id = 0)', null, false)
                    ->groupBy('size_value')->orderBy('size_value')->findAll() : [];
            ?>
            <div class="card mb-4 border-warning-subtle shadow-sm" id="shopPlotsCard">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <h6 class="fw-bold mb-0" style="color:#b45309;"><svg class="ic-store me-2" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l1.6-5h14.8L21 9"/><path d="M3 9h18v1.2a3 3 0 0 1-6 0 3 3 0 0 1-6 0 3 3 0 0 1-6 0z"/><path d="M5 12.5V20h14v-7.5"/><path d="M10 20v-5h4v5"/></svg>SHOP PLOTS <span class="fw-normal text-muted small">(commercial land)</span></h6>
                        <button type="button" class="btn btn-sm btn-warning text-white" id="addShopRow"><i class="fas fa-plus me-1"></i>Add Shops</button>
                    </div>
                    <div class="row g-3 align-items-end mb-2">
                        <div class="col-12 small text-muted">
                            Their price is on the <strong>Price List</strong> tab (Shop Plots).
                            <?php if ($shopSaved): ?>
                                Saved: <?= esc(implode(' · ', array_map(static fn ($r) => (int) $r['n'] . ' × ' . rtrim(rtrim(number_format((float) $r['size_value'], 2), '0'), '.') . ' sq. yd', $shopSaved))) ?>
                                (<?= array_sum(array_column($shopSaved, 'n')) ?> shop plots — see Inventory).
                            <?php else: ?>
                                No shop plots yet. Use <strong>Add Shops</strong>: a block (e.g. <strong>S</strong>), the shop numbers (e.g. <strong>1-10</strong>) and their size — saved as S-001 … S-010.
                            <?php endif; ?>
                        </div>
                    </div>
                    <table class="table table-sm align-middle mb-0" id="shopRunsTable">
                        <thead class="table-light">
                            <tr class="text-nowrap small">
                                <th style="min-width:80px;">Block</th>
                                <th style="min-width:190px;">Shop numbers</th>
                                <th style="min-width:110px;">Area (sq. yd)</th>
                                <th style="min-width:90px;">Width (ft)</th>
                                <th style="min-width:90px;">Length (ft)</th>
                                <th style="min-width:120px;">Facing</th>
                                <th style="min-width:130px;">Front</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>

            </div>
            <div class="tab-pane fade" id="pt-price" role="tabpanel" aria-labelledby="pt-price-tab">
            <div class="row g-3 mb-4 price-cards">
            <!-- SECTION 2: FINANCIAL SETTINGS -->
            <div class="col-xl-4 col-lg-6">
            <div class="card h-100 mb-0 border-warning-subtle bg-warning-subtle bg-opacity-10">
                <div class="card-body">
                    <h6 class="text-warning-emphasis fw-bold mb-3"><i class="fas fa-wallet me-2"></i>FINANCIAL SETTINGS</h6>
                    <div class="row g-3">
                        <div class="col-12" id="basePriceCol">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">Basic selling price (BSP) per <span class="size-unit-label">Sq. Yard</span> (₹)</label>
                                    <input type="number" name="list_unit_price" id="bspInput" class="form-control" step="0.01" min="0" value="<?= esc($project['list_unit_price'] ?? '') ?>" placeholder="e.g. 20950">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Inaugural discount per <span class="size-unit-label">Sq. Yard</span> (₹)</label>
                                    <input type="number" name="launch_discount_per_unit" id="discInput" class="form-control" step="0.01" min="0" value="<?= esc(($project['launch_discount_per_unit'] ?? 0) > 0 ? $project['launch_discount_per_unit'] : '') ?>" placeholder="e.g. 5000">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Offered price per <span class="size-unit-label">Sq. Yard</span> (₹) <span class="text-muted fw-normal">&mdash; base price</span></label>
                                    <input type="number" name="unit_base_price" id="offeredInput" class="form-control" step="0.01" value="<?= esc($project['unit_base_price'] ?? '') ?>" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>

            <!-- PRICE STEPS BY AREA SOLD (plots) -->
            <div class="col-xl-4 col-lg-6">
            <div class="card h-100 mb-0 border-success-subtle bg-success-subtle bg-opacity-10" id="slabCard">
                <div class="card-body">
                    <h6 class="text-success-emphasis fw-bold mb-3"><i class="fas fa-chart-line me-2"></i>PRICE STEPS <span class="fw-normal text-muted small">(by area sold)</span></h6>
                    <input type="hidden" name="slab_present" value="1">
                    <?php /* one box per step, labelled fields like the other two cards (built by slabRowHtml in the script too) */ ?>
                    <div id="slabBody">
                        <?php foreach (($priceSlabs ?? []) as $s): ?>
                        <div class="slab-row">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="slab-title">Step</span>
                                <button type="button" class="btn btn-sm btn-outline-danger sl-del" aria-label="Remove step"><i class="fas fa-trash"></i></button>
                            </div>
                            <div class="row g-2">
                                <div class="col-6"><label class="form-label">After sold (sq. yd)</label>
                                    <input type="number" name="slab_after[]" class="form-control sl-after" min="1" step="any" placeholder="e.g. 10000" value="<?= esc(is_numeric($s['after_sqyd']) ? (float) $s['after_sqyd'] : $s['after_sqyd'], 'attr') ?>"></div>
                                <div class="col-6"><label class="form-label">Change (&#8377; / sq. yd)</label>
                                    <input type="number" name="slab_change[]" class="form-control sl-change" step="any" placeholder="e.g. 500 or -500" value="<?= esc(is_numeric($s['change_per_sqyd']) ? (float) $s['change_per_sqyd'] : $s['change_per_sqyd'], 'attr') ?>"></div>
                                <div class="col-12"><label class="form-label">New price (&#8377; / sq. yd)</label>
                                    <input type="text" class="form-control sl-rate" readonly tabindex="-1"></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <p class="small text-muted mb-2" id="slabEmpty">No price steps: every plot sells at the offered price.</p>
                    <div class="small text-muted mb-2">Use a minus change to lower the price.</div>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="addSlab"><i class="fas fa-plus me-1"></i>Add price step</button>
                </div>
            </div>
            </div>

            <!-- ADDITIONAL CHARGES (plots and houses): third card beside Price List and Price Steps -->
            <div class="col-xl-4 col-lg-12">
            <div class="card h-100 mb-0 border-info-subtle bg-info-subtle bg-opacity-10" id="chargesCard">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="text-info-emphasis fw-bold mb-0"><i class="fas fa-receipt me-2"></i>ADDITIONAL CHARGES <span class="fw-normal text-muted small">(paid at registry)</span></h6>
                        <button type="button" class="btn btn-sm btn-info text-white" id="addChargeBtn" title="Add a charge"><i class="fas fa-plus me-1"></i>Add</button>
                    </div>
                    <?php // saved as "plot,house,shop"; a refused save brings the switches back as a list
                          $chargesFor = is_array($project['charges_for'] ?? null) ? $project['charges_for'] : explode(',', (string) ($project['charges_for'] ?? 'plot,house,shop')); ?>
                    <!-- which purchases show these charges (off = no additional charges for that purchase) -->
                    <div class="d-flex flex-wrap gap-3 mb-3 cc-for" role="group" aria-label="Charges apply to">
                        <?php foreach (['plot' => 'Plot', 'house' => 'House', 'shop' => 'Shop'] as $ck => $cl): ?>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" role="switch" name="charges_for[]" value="<?= $ck ?>" id="chFor_<?= $ck ?>" <?= in_array($ck, $chargesFor, true) ? 'checked' : '' ?>>
                            <label class="form-check-label small fw-semibold" for="chFor_<?= $ck ?>"><?= $cl ?></label>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php $newProj = empty($project['id']); ?>
                    <!-- three small fields per row: registry charges, then PLC -->
                    <div class="row g-2 cc-grid">
                        <div class="col-4">
                            <label class="form-label" title="EDC per sq. yard (₹)">EDC / <span class="size-unit-label">Sq. Yard</span> (₹)</label>
                            <input type="number" name="edc_per_sqyd" class="form-control form-control-sm" step="0.01" min="0" value="<?= esc($newProj ? '100' : ($project['edc_per_sqyd'] ?? 0)) ?>">
                        </div>
                        <div class="col-4">
                            <label class="form-label" title="Maintenance, a fixed amount per plot (₹)">Maintenance (₹)</label>
                            <input type="number" name="maintenance_amount" class="form-control form-control-sm" step="0.01" min="0" value="<?= esc($newProj ? '20000' : ($project['maintenance_amount'] ?? 0)) ?>">
                        </div>
                        <div class="col-4">
                            <label class="form-label" title="Maintenance per sq. yard, added to the fixed amount (₹)">Maint. / <span class="size-unit-label">Sq. Yard</span> (₹)</label>
                            <input type="number" name="maintenance_per_sqyd" class="form-control form-control-sm" step="0.01" min="0" value="<?= esc($newProj ? '0' : ($project['maintenance_per_sqyd'] ?? 0)) ?>">
                        </div>
                        <div class="col-4">
                            <label class="form-label" title="Maintenance period (years)">Period (years)</label>
                            <input type="text" name="maintenance_label" class="form-control form-control-sm" maxlength="60" value="<?= esc($newProj ? '2' : ($project['maintenance_label'] ?? '')) ?>" placeholder="e.g. 2">
                        </div>
                        <div class="col-8"><div class="form-text mt-0 cc-edc" id="edcPreview"></div></div>
                        <div class="col-4">
                            <label class="form-label" title="PLC single: 1 condition">PLC single (%)</label>
                            <input type="number" name="plc_single_percent" class="form-control form-control-sm" step="0.01" min="0" max="100" value="<?= esc($newProj ? '10' : ($project['plc_single_percent'] ?? 0)) ?>" title="1 condition">
                        </div>
                        <div class="col-4">
                            <label class="form-label" title="PLC double: 2 conditions">PLC double (%)</label>
                            <input type="number" name="plc_double_percent" class="form-control form-control-sm" step="0.01" min="0" max="100" value="<?= esc($newProj ? '15' : ($project['plc_double_percent'] ?? 0)) ?>" title="2 conditions">
                        </div>
                        <div class="col-4">
                            <label class="form-label" title="PLC triple: 3 or more conditions">PLC triple (%)</label>
                            <input type="number" name="plc_triple_percent" class="form-control form-control-sm" step="0.01" min="0" max="100" value="<?= esc($newProj ? '0' : ($project['plc_triple_percent'] ?? 0)) ?>" title="3 or more conditions">
                        </div>
                        <div class="col-12"><div class="form-text mt-0">PLC: single = 1, double = 2, triple = 3+ of corner, park facing, road over 30 ft, east facing.</div></div>
                    </div>
                    <!-- the admin's own charges ("Add"), saved with the project; same inputs as the fields above -->
                    <?php $extra = json_decode((string) ($project['extra_charges'] ?? ''), true) ?: [];
                          if (is_array($oldPost) && isset($oldPost['extra_name'])) {   // a refused save: the charges as they were typed
                              $extra = [];
                              foreach ((array) $oldPost['extra_name'] as $i => $n) {
                                  $extra[] = ['name' => (string) $n, 'basis' => (string) ($oldPost['extra_basis'][$i] ?? 'fixed'),
                                              'amount' => (string) ($oldPost['extra_amount'][$i] ?? ''), 'for' => array_filter(explode(',', (string) ($oldPost['extra_for'][$i] ?? 'plot,house,shop')))];
                              }
                          } $basisUnit = ['fixed' => '₹', 'per_sqyd' => '₹ / sq. yd', 'percent' => '%'];
                          $forLabel = static fn (array $f): string => implode(' · ', array_map('ucfirst', $f)); ?>
                    <div class="row g-2 cc-grid mt-1" id="extraList">
                        <?php foreach ($extra as $c): ?>
                        <div class="col-4 extra-item">
                            <?php $cFor = (array) ($c['for'] ?? ['plot', 'house', 'shop']); ?>
                            <label class="form-label text-truncate d-block" title="<?= esc($c['name'] . ' — ' . $forLabel($cFor), 'attr') ?>"><?= esc($c['name']) ?> (<?= esc($basisUnit[$c['basis']] ?? '') ?>) <span class="cc-hint"><?= esc($forLabel($cFor)) ?></span></label>
                            <div class="input-group input-group-sm">
                                <input type="number" name="extra_amount[]" class="form-control" step="0.01" min="0.01" <?= $c['basis'] === 'percent' ? 'max="100"' : '' ?> required value="<?= esc((string) $c['amount'], 'attr') ?>">
                                <button type="button" class="btn btn-outline-danger ec-del" title="Delete this charge" aria-label="Delete <?= esc($c['name'], 'attr') ?>"><i class="fas fa-trash-alt"></i></button>
                            </div>
                            <input type="hidden" name="extra_name[]" value="<?= esc($c['name'], 'attr') ?>">
                            <input type="hidden" name="extra_basis[]" value="<?= esc($c['basis'], 'attr') ?>">
                            <input type="hidden" name="extra_for[]" value="<?= esc(implode(',', $cFor), 'attr') ?>">
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            </div>
            </div>

            <?= view('projects/_house_builder', ['project' => $project ?? null]) ?>

            <!-- HOUSE TYPES (housing projects): off for now — houses are designed by the buyer (House builder above) -->
            <div class="card mb-4 border-success-subtle bg-success-subtle bg-opacity-10" id="houseTypesCard" hidden>
                <div class="card-header d-flex justify-content-between align-items-center bg-transparent border-0 pt-3">
                    <div>
                        <h6 class="mb-0 text-success-emphasis fw-bold"><i class="fas fa-house me-2"></i>HOUSE TYPES</h6>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0 house-price-table">
                            <thead>
                                <tr>
                                    <th style="width:14%;">Size (sq. yd)</th>
                                    <th>Plot (&#8377;)</th>
                                    <th>Building (&#8377;)</th>
                                    <th style="width:14%;">GST (%)</th>
                                    <th>Total (&#8377;)</th>
                                </tr>
                            </thead>
                            <tbody id="houseContainer">
                                <?php $hRows = !empty($houseTypes) ? $houseTypes : [['id' => 0, 'name' => '', 'size_value' => '', 'plot_cost' => '', 'building_cost' => '', 'floor_plan' => '']];
                                foreach ($hRows as $h): ?>
                                <tr>
                                    <td>
                                        <input type="hidden" name="house_id[]" value="<?= (int) ($h['id'] ?? 0) ?>">
                                        <?php /* the size is entered under Inventory; this copy follows it */ ?>
                                        <input type="number" class="form-control form-control-sm bg-light h-size" readonly tabindex="-1" value="<?= esc($h['size_value'] ?? '', 'attr') ?>">
                                    </td>
                                    <td><input type="number" name="house_plot_cost[]" class="form-control form-control-sm h-plot" min="0" step="1" value="<?= esc($h['plot_cost'] ?? '', 'attr') ?>"></td>
                                    <td><input type="number" name="house_build_cost[]" class="form-control form-control-sm h-build" min="0" step="1" value="<?= esc($h['building_cost'] ?? '', 'attr') ?>"></td>
                                    <td><input type="number" name="house_gst[]" class="form-control form-control-sm h-gst" min="0" max="100" step="any" placeholder="GST %" value="<?= esc($h['construction_gst_percent'] ?? '', 'attr') ?>"></td>
                                    <td><input type="text" class="form-control form-control-sm h-total fw-bold" readonly tabindex="-1"></td>
                                </tr>
                                <?php
                                    // A house type not saved yet is priced without typing: plot cost = size x the offered price
                                    // per sq.yd, construction = built-up area x the sheet's ₹2,100 per sq.ft.
                                    if (empty($h['id']) && empty($h['plot_cost_mode'])) {
                                        $h['plot_cost_mode'] = 'rate';
                                    }
                                    if (empty($h['id']) && empty($h['building_cost_mode'])) {
                                        $h['building_cost_mode'] = 'per_sqft';
                                        $h['construction_rate']  = $h['construction_rate'] ?? 2100;
                                    }
                                    // House types saved before the cost modes existed: show the plot cost as size x rate, the rate
                                    // worked out from the saved price, so entering a size now recalculates it without changing today's price.
                                    if (empty($h['plot_rate']) && ($h['plot_cost_mode'] ?? 'fixed') !== 'rate' && (float) ($h['size_value'] ?? 0) > 0 && (float) ($h['plot_cost'] ?? 0) > 0) {
                                        $h['plot_cost_mode'] = 'rate';
                                        // the project's own offered price: a house's plot rate is never a different number by accident
                                        $h['plot_rate'] = (float) ($project['unit_base_price'] ?? 0) > 0
                                            ? (float) $project['unit_base_price']
                                            : round((float) $h['plot_cost'] / (float) $h['size_value'], 4);
                                    }
                                    // Same for the construction cost: built-up area follows the size (18.6 sq.ft per sq.yd, as on the sheet)
                                    // and the rate is worked out from the saved price, so today's price is unchanged until the size changes.
                                    if (empty($h['construction_rate']) && ($h['building_cost_mode'] ?? 'fixed') !== 'per_sqft' && (float) ($h['size_value'] ?? 0) > 0 && (float) ($h['building_cost'] ?? 0) > 0) {
                                        $legacySqft = round((float) $h['size_value'] * 18.6, 2);
                                        $h['building_cost_mode'] = 'per_sqft';
                                        $h['construction_sqft'] = $legacySqft;
                                        $h['construction_rate'] = 2100;   // the company sheet's construction rate (+ GST, entered below)
                                    }
                                ?>
                                <tr class="h-detail">
                                    <td colspan="5" class="bg-light p-0">
                                      <details class="h-details">
                                        <summary class="h-sum"><i class="fas fa-chevron-right h-chev"></i><span class="h-sum-text">Cost details</span><span class="h-sum-hint">Edit rates</span></summary>
                                        <div class="h-detail-body">
                                        <div class="row g-2">
                                            <div class="col-md-3"><label class="form-label">Plot cost by</label>
                                                <select name="house_plot_mode[]" class="form-select form-select-sm h-pmode">
                                                    <option value="rate" <?= ($h['plot_cost_mode'] ?? 'fixed') === 'rate' ? 'selected' : '' ?>>Size &times; rate</option>
                                                    <option value="fixed" <?= ($h['plot_cost_mode'] ?? 'fixed') !== 'rate' ? 'selected' : '' ?>>Fixed amount</option>
                                                </select></div>
                                            <div class="col-md-3"><label class="form-label">Plot rate (&#8377;/sq.yd)</label>
                                                <input type="number" name="house_plot_rate[]" class="form-control form-control-sm h-prate" min="0" step="any" value="<?= esc($h['plot_rate'] ?? '', 'attr') ?>"
                                                       data-auto="<?= (empty($h['plot_rate']) || abs((float) $h['plot_rate'] - (float) ($project['unit_base_price'] ?? 0)) < 0.005) ? '1' : '0' ?>"></div>
                                            <div class="col-md-3"><label class="form-label">Building cost by</label>
                                                <select name="house_build_mode[]" class="form-select form-select-sm h-bmode">
                                                    <option value="per_sqft" <?= ($h['building_cost_mode'] ?? 'fixed') === 'per_sqft' ? 'selected' : '' ?>>Built-up &times; rate</option>
                                                    <option value="fixed" <?= ($h['building_cost_mode'] ?? 'fixed') !== 'per_sqft' ? 'selected' : '' ?>>Fixed amount</option>
                                                </select></div>
                                            <div class="col-md-3"><label class="form-label">Build rate (&#8377;/sq.ft)</label>
                                                <input type="number" name="house_build_rate[]" class="form-control form-control-sm h-brate" min="0" step="any" value="<?= esc($h['construction_rate'] ?? '', 'attr') ?>"></div>
                                            <div class="col-md-3"><label class="form-label">Built-up (sq.ft)</label>
                                                <input type="number" name="house_build_sqft[]" class="form-control form-control-sm h-bsqft" min="0" step="0.01" value="<?= esc($h['construction_sqft'] ?? '', 'attr') ?>"
                                                       data-auto="<?= (empty($h['construction_sqft']) || abs((float) $h['construction_sqft'] - (float) ($h['size_value'] ?? 0) * 18.6) < 0.01) ? '1' : '0' ?>"></div>
                                            <div class="col-md-3"><label class="form-label">Note for buyer</label>
                                                <input type="text" name="house_cost_note[]" class="form-control form-control-sm h-note" maxlength="120" placeholder="e.g. Construction rate + GST" value="<?= esc(($h['cost_note'] ?? '') !== '' ? $h['cost_note'] : 'Construction rate + GST', 'attr') ?>"
                                                       data-auto="<?= preg_match('/^(Construction rate \+ ([\d.]+% )?GST)?$/', (string) ($h['cost_note'] ?? '')) ? '1' : '0' ?>"></div>
                                            <div class="col-md-3"><label class="form-label">Rent min (&#8377;/month)</label>
                                                <input type="number" name="house_rent_min[]" class="form-control form-control-sm" min="0" step="1" value="<?= esc($h['rent_min'] ?? '', 'attr') ?>"></div>
                                            <div class="col-md-3"><label class="form-label">Rent max (&#8377;/month)</label>
                                                <input type="number" name="house_rent_max[]" class="form-control form-control-sm" min="0" step="1" value="<?= esc($h['rent_max'] ?? '', 'attr') ?>"></div>
                                        </div>
                                        </div>
                                      </details>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- SHOP PLOTS: the price of commercial land (the shops themselves are added on the Inventory tab) -->
            <div class="card mb-4 border-warning-subtle bg-warning-subtle bg-opacity-10" id="shopPriceCard">
                <div class="card-body">
                    <h6 class="fw-bold mb-3" style="color:#b45309;"><svg class="ic-store me-2" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l1.6-5h14.8L21 9"/><path d="M3 9h18v1.2a3 3 0 0 1-6 0 3 3 0 0 1-6 0 3 3 0 0 1-6 0z"/><path d="M5 12.5V20h14v-7.5"/><path d="M10 20v-5h4v5"/></svg>SHOP PLOTS <span class="fw-normal text-muted small">(commercial land)</span></h6>
                    <div class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label">Shop rate per <span class="size-unit-label">Sq. Yard</span> (₹)</label>
                            <input type="number" name="shop_rate_per_sqyd" class="form-control" min="0" step="0.01" value="<?= esc((string) ((float) ($project['shop_rate_per_sqyd'] ?? 0) ?: ''), 'attr') ?>" placeholder="blank = same BSP as plots">
                        </div>
                        <div class="col-md-8 small text-muted">Buyers see a <strong>Shop</strong> option beside Plot and Housing; shop plots are priced at this rate (PLC and additional charges still apply).</div>
                    </div>
                </div>
            </div>

            </div>
            <div class="tab-pane fade" id="pt-commission" role="tabpanel" aria-labelledby="pt-commission-tab">
            <div class="card mb-4 border-light-subtle shadow-sm">
                <div class="card-body p-4">
                    <h6 class="text-primary fw-bold mb-3"><i class="fas fa-coins me-2"></i>COMMISSION</h6>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Shared % (project base)</label>
                            <input type="number" name="project_base_percent" class="form-control" step="0.01" value="<?= esc($project['project_base_percent'] ?? '0') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Min Withdrawal (₹)</label>
                            <input type="number" name="min_withdrawal_value" class="form-control" value="<?= esc($project['min_withdrawal_value'] ?? '500') ?>">
                        </div>
                    </div>
                </div>
            </div>
            </div>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2 pt-3 border-top">
                <button type="button" class="btn btn-outline-secondary px-4" id="projTabBack"><i class="fas fa-arrow-left me-1"></i>Back</button>
                <div class="ms-auto d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-light px-4" id="projCancel">Cancel</button>
                    <button type="button" class="btn btn-primary px-5 shadow" id="projTabNext">Next<i class="fas fa-arrow-right ms-1"></i></button>
                    <?php /* Shown on the last tab only: every tab is saved to the database in this one request. */ ?>
                    <button type="submit" class="btn btn-primary px-5 shadow" id="projSave" style="display:none">Save Configuration</button>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
.proj-tabs { border-bottom: 1px solid #eceef2; gap: 6px; flex-wrap: nowrap; overflow-x: auto; scrollbar-width: none; }
.proj-tabs::-webkit-scrollbar { display: none; }
.proj-tabs .nav-link { border: 0; border-bottom: 3px solid transparent; color: #6b7280; font-weight: 600; padding: 10px 16px; white-space: nowrap; background: none; }
.proj-tabs .nav-link:hover { color: #1d1d1f; }
.proj-tabs .nav-link.active { color: #f45d3d; border-bottom-color: #f45d3d; background: none; }
.pd-form .col-form-label { font-weight: 600; color: #374151; font-size: .9rem; padding-top: .55rem; padding-bottom: 0; }
/* the description and embed boxes start one line tall, like the other fields, and grow when dragged */
.pd-form .pd-desc { min-height: calc(1.5em + .75rem + 2px); resize: vertical; }
.pd-form .form-control, .pd-form .form-select { background-color: #f6f7f9; border-color: #e3e6eb; }
.pd-form .form-control:focus, .pd-form .form-select:focus { background-color: #fff; }
.pd-type .dropdown-item { cursor: pointer; padding: 8px 10px; }
.pd-type .dropdown-item:active { background: #fdeee9; color: inherit; }
/* Plot rows: each row is a card of labelled fields that wrap, so no column is out of sight (labels come from the
   table head, copied into data-label by the script). The loaded-plot list does the same below 1200px. */
.price-cards > div:has(> .card[hidden]) { display: none; }
/* House types: one block per house, the totals row on top, the rates folded under it */
.house-price-table { border-collapse: separate; border-spacing: 0; }
.house-price-table tbody tr:not(.h-detail) td { position: relative; }
.house-price-table thead th { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: .03em; color: #6b7280; border: 0; padding: 0 6px 6px; }
.house-price-table tbody tr:not(.h-detail) td { background: #fff; border: 0; border-top: 1px solid #e5e7eb; padding: 10px 6px 6px; }
.house-price-table tbody tr:not(.h-detail) td:first-child { border-left: 1px solid #e5e7eb; border-top-left-radius: 12px; }
.house-price-table tbody tr:not(.h-detail) td:last-child { border-right: 1px solid #e5e7eb; border-top-right-radius: 12px; }
.house-price-table tr.h-detail > td { background: #fff !important; border: 1px solid #e5e7eb; border-top: 0; border-radius: 0 0 12px 12px; padding: 0 !important; }
.house-price-table .h-total { background: #ecfdf3; border-color: #bbf7d0; color: #166534; }
/* one card per house type: the row's fields get their own labels, so it reads on a phone too */
.house-price-table, .house-price-table tbody { display: block; width: 100%; counter-reset: htype; }
.house-price-table thead { display: none; }
.house-price-table tbody tr:not(.h-detail) { counter-increment: htype; display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 10px 12px;
    background: #fff; border: 1px solid #e5e7eb; border-bottom: 0; border-radius: 14px 14px 0 0; padding: 12px 14px 10px; margin-top: 12px; }
.house-price-table tbody tr:not(.h-detail)::before { content: 'House type ' counter(htype); grid-column: 1 / -1; font-weight: 700; font-size: .85rem; color: #166534; }
.house-price-table tbody tr:not(.h-detail) td { display: block; padding: 0 !important; border: 0 !important; background: none !important; border-radius: 0 !important; }
.house-price-table tbody tr:not(.h-detail) td::before { display: block; font-size: 10.5px; font-weight: 600; text-transform: uppercase; letter-spacing: .03em; color: #6b7280; margin-bottom: 4px; }
.house-price-table tbody tr:not(.h-detail) td:nth-child(1)::before { content: 'Size (sq. yd)'; }
.house-price-table tbody tr:not(.h-detail) td:nth-child(2)::before { content: 'Plot (₹)'; }
.house-price-table tbody tr:not(.h-detail) td:nth-child(3)::before { content: 'Building (₹)'; }
.house-price-table tbody tr:not(.h-detail) td:nth-child(4)::before { content: 'GST (%)'; }
.house-price-table tbody tr:not(.h-detail) td:nth-child(5)::before { content: 'Total (₹)'; }
.house-price-table tr.h-detail { display: block; }
.house-price-table tr.h-detail > td { display: block; border-top: 1px dashed #e5e7eb !important; }
@media (max-width: 767.98px) {
    .house-price-table tbody tr:not(.h-detail) { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .house-price-table tbody tr:not(.h-detail) td:nth-child(5) { grid-column: 1 / -1; }
}
.h-sum { display: flex; align-items: center; gap: 8px; padding: 8px 12px; font-size: 13px; color: #374151; cursor: pointer; list-style: none; border-top: 1px dashed #e5e7eb; }
.h-sum::-webkit-details-marker { display: none; }
.h-sum .h-chev { font-size: 10px; color: #16a34a; transition: transform .15s; }
details[open] > .h-sum .h-chev { transform: rotate(90deg); }
.h-sum .h-sum-text { flex: 1; font-weight: 600; }
.h-sum .h-sum-hint { font-size: 12px; color: #16a34a; }
.h-detail-body { padding: 4px 12px 12px; }
.h-detail-body .form-label { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: .03em; color: #6b7280; margin-bottom: 3px; }
.price-cards .form-label { font-size: .85rem; margin-bottom: .25rem; }
.ic-store { width: 1.35em; height: 1.35em; vertical-align: -.3em; }   /* the shop icon, drawn inline (the theme's icon font has none) */
/* additional charges: the admin's own ones, and the "Add charge" popup */
/* additional charges card: compact labels and inputs */
#chargesCard .cc-grid .form-label { font-size: .7rem; margin-bottom: .15rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: block; }
#chargesCard .cc-grid .form-control, #chargesCard .cc-grid .input-group-sm > .form-control, #chargesCard .cc-grid .input-group-sm > .btn {
    height: 32px !important; min-height: 32px !important; padding: 3px 10px !important; font-size: .82rem !important; border-radius: 9px; }
#chargesCard .cc-grid .input-group-sm > .form-control { border-top-right-radius: 0; border-bottom-right-radius: 0; }
#chargesCard .cc-grid .input-group-sm > .btn { padding: 3px 9px !important; border-top-left-radius: 0; border-bottom-left-radius: 0; }
#chargesCard .cc-grid { --bs-gutter-y: .5rem; }
#chargesCard .cc-edc:empty { display: none; }
#chargesCard .cc-hint { font-weight: 400; color: #6c757d; }
#chargesCard .form-text { font-size: .7rem; }
.ec-card { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 10px 12px; border-radius: 12px; background: #fff; border: 1px solid #cfe8f3; height: 100%; }
.ec-card strong { display: block; font-size: .9rem; color: #0f172a; }
.ec-card small { color: #64748b; font-size: .76rem; }
.ec-back { position: fixed; inset: 0; z-index: 2000; background: rgba(17, 24, 39, .45); display: flex; align-items: center; justify-content: center; padding: 16px; }
.ec-back[hidden] { display: none; }
.ec-box { background: #fff; border-radius: 16px; max-width: 440px; width: 100%; padding: 24px; box-shadow: 0 20px 50px rgba(0, 0, 0, .2); }
.ec-box h5 { font-weight: 700; margin-bottom: 4px; }
/* Cancel: the "discard what you entered?" popup */
.pc-back { position: fixed; inset: 0; z-index: 2000; background: rgba(17, 24, 39, .45); display: none; align-items: center; justify-content: center; padding: 16px; }
.pc-back.open { display: flex; }
.pc-box { background: #fff; border-radius: 16px; max-width: 420px; width: 100%; padding: 26px 24px 20px; text-align: center; box-shadow: 0 20px 50px rgba(0, 0, 0, .2); }
.pc-icon { width: 54px; height: 54px; border-radius: 50%; background: #fdecea; color: #e8552f; display: inline-flex; align-items: center; justify-content: center; font-size: 22px; margin-bottom: 12px; }
.pc-box h5 { font-weight: 700; margin-bottom: 6px; }
.pc-box p { color: #6b7280; font-size: .9rem; margin-bottom: 20px; }
.pc-actions { display: flex; gap: 10px; justify-content: center; }
.pc-actions .btn { min-width: 130px; border-radius: 10px; font-weight: 600; }
/* price steps: one light box per step, labelled fields like the other two cards */
.slab-row { background: rgba(255, 255, 255, .7); border: 1px solid #d1e7dd; border-radius: 12px; padding: 10px 12px 12px; margin-bottom: 10px; }
.slab-row .slab-title { font-size: .8rem; font-weight: 700; color: #0f5132; text-transform: uppercase; letter-spacing: .04em; }
.slab-row .sl-rate { background: #f6f7f9; font-weight: 600; }
.stack-table, .stack-table tbody { display: block; counter-reset: runrow; }
.stack-table thead { display: none; }
/* equal columns, so every field lines up with the one above it: 8 per line (2 lines) on wide screens */
.stack-table tr { counter-increment: runrow; position: relative; display: grid; grid-template-columns: repeat(8, minmax(0, 1fr)); gap: 10px 12px; padding: 46px 16px 14px; margin-bottom: 12px; border: 1px solid #e9ecef; border-radius: 12px; background: #fff; }
.stack-table td { display: block; padding: 0; border: 0; min-width: 0; }
.stack-table td::before { content: attr(data-label); display: block; margin-bottom: 4px; font-size: 11px; font-weight: 600; letter-spacing: .03em; text-transform: uppercase; color: #6b7280; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
/* the card's top bar: "Row n" on the left, delete in the top-right corner */
.stack-table td.cell-del { position: absolute; top: 10px; left: 16px; right: 12px; display: flex; align-items: center; justify-content: space-between; }
.stack-table td.cell-del::before { content: "Row " counter(runrow); margin: 0; font-size: 12px; color: #374151; }
.stack-table .form-control, .stack-table .form-select { width: 100%; }
.sheet-pages .page-link { min-width: 34px; text-align: center; border-radius: 8px !important; margin: 0 2px; color: #374151; }
.sheet-pages .page-item.active .page-link { background: #f45d3d; border-color: #f45d3d; color: #fff; }
.sheet-pages .page-item.disabled .page-link { color: #c0c4cc; }
@media (max-width: 1199.98px) { .stack-table tr { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
@media (max-width: 575.98px) {
    .stack-table tr, .sheet-table tr { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (min-width: 1200px) {
    /* the loaded-plot list: every column fits the width, headings may wrap, compact fields */
    .sheet-table { table-layout: fixed; width: 100%; }
    .sheet-table th { white-space: normal; font-size: 11px; line-height: 1.2; vertical-align: bottom; padding: 6px 4px; }
    .sheet-table td { padding: 4px; }
    .sheet-table .form-control, .sheet-table .form-select { width: 100%; min-width: 0; padding: .2rem .4rem; font-size: .8rem; border-radius: 8px; }
    .sheet-table .form-select { padding-right: 1.3rem; background-position: right .3rem center; }
    /* a narrow field opens wider and a little larger while pointed at or typed in, so its whole value reads */
    .sheet-table td { position: relative; }
    .sheet-table .form-control:hover, .sheet-table .form-control:focus { position: relative; z-index: 3; width: max(100%, 190px); font-size: .9rem; box-shadow: 0 6px 18px rgba(16, 24, 40, .16); background: #fff; transition: width .12s ease; }
}
@media (max-width: 1199.98px) {
    .sheet-table, .sheet-table tbody { display: block; }
    .sheet-table thead { display: none; }
    .sheet-table tr { display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 8px 10px; padding: 10px 12px; margin-bottom: 8px; border: 1px solid #e9ecef; border-radius: 12px; }
    .sheet-table td { display: block; padding: 0; border: 0; min-width: 0; }
    .sheet-table td::before { content: attr(data-label); display: block; margin-bottom: 3px; font-size: 11px; font-weight: 600; text-transform: uppercase; color: #6b7280; }
    .sheet-table td.cell-del { display: flex; align-items: flex-end; justify-content: flex-end; }
    .sheet-table td.cell-del::before { content: none; }
}
</style>
<script src="<?= base_url('assets/js/inventory-csv.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/inventory-csv.js') ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // A required field on a hidden tab blocks the save without a visible message: open its tab first.
    const projForm = document.getElementById('projectForm');
    // Back / Next step through the tabs in order; Save appears on the last tab only.
    const tabBtns = [...document.querySelectorAll('.proj-tabs [data-bs-toggle="tab"]')];
    const backBtn = document.getElementById('projTabBack'), nextBtn = document.getElementById('projTabNext'), saveBtn = document.getElementById('projSave');
    function tabIndex() { return tabBtns.findIndex(function (b) { return b.classList.contains('active'); }); }
    function syncTabNav() {
        const i = tabIndex(), last = i === tabBtns.length - 1;
        if (backBtn) backBtn.style.visibility = i > 0 ? 'visible' : 'hidden';
        if (nextBtn) nextBtn.style.display = last ? 'none' : '';
        if (saveBtn) saveBtn.style.display = last ? '' : 'none';
    }
    // Enter in a field moves on instead of saving early (the form still submits only from the last tab's Save).
    if (projForm) projForm.addEventListener('keydown', function (e) {
        if (e.key !== 'Enter' || e.target.tagName === 'TEXTAREA' || e.target.isContentEditable || e.target.type === 'submit') return;
        if (tabIndex() < tabBtns.length - 1) { e.preventDefault(); goTab(1); }
    });

    // Draft in the browser (localStorage) until the final save: every tab's entries survive Back / Next,
    // a reload or leaving the page. Restored on the next visit, cleared when the form is submitted.
    // shortcut: rows added with "+" (house types, stages, khasras) are restored only up to the rows the page
    // already shows; upgrade by re-creating the rows from the draft if long drafts with added rows are common.
    const draftKey = 'ng_project_draft_<?= $isEdit ? (int) $projectId : 'new' ?>';
    // Cancel: throw away everything entered (and the browser draft) and start again on this page —
    // a fresh form for a new project, the saved values for an existing one.
    const cancelBtn = document.getElementById('projCancel');
    if (cancelBtn) {
        const pop = document.createElement('div');
        pop.className = 'pc-back';
        pop.setAttribute('role', 'dialog');
        pop.setAttribute('aria-modal', 'true');
        pop.setAttribute('aria-labelledby', 'pcTitle');
        pop.innerHTML = '<div class="pc-box"><div class="pc-icon"><i class="fas fa-exclamation-triangle"></i></div>'
            + '<h5 id="pcTitle">Discard this <?= $isEdit ? 'edit' : 'project' ?>?</h5>'
            + '<p><?= $isEdit ? 'Your changes will be lost and the saved details shown again.' : 'Everything you entered in this form will be cleared.' ?></p>'
            + '<div class="pc-actions"><button type="button" class="btn btn-light" data-pc="keep">Keep editing</button>'
            + '<button type="button" class="btn btn-danger" data-pc="discard">Yes, discard</button></div></div>';
        document.body.appendChild(pop);
        const close = () => { pop.classList.remove('open'); cancelBtn.focus(); };
        pop.addEventListener('click', e => {
            const act = e.target.closest('[data-pc]')?.dataset.pc;
            if (e.target === pop || act === 'keep') return close();
            if (act !== 'discard') return;
            try { localStorage.removeItem(draftKey); sessionStorage.setItem(draftKey + '_cancelled', '1'); } catch (e) {}
            location.replace('<?= site_url($isEdit ? 'projects/update/' . (int) $projectId : 'projects/create') ?>');
        });
        document.addEventListener('keydown', e => { if (e.key === 'Escape' && pop.classList.contains('open')) close(); });
        cancelBtn.addEventListener('click', function () {
            pop.classList.add('open');
            pop.querySelector('[data-pc="keep"]').focus();
        });
    }
    const draftFields = () => [...projForm.elements].filter(el => el.name && el.type !== 'file' && el.type !== 'submit' && el.type !== 'button' && el.name !== '<?= csrf_token() ?>' && el.name !== 'types_present');
    function formValues() {
        const fields = {};
        draftFields().forEach(el => {
            (fields[el.name] = fields[el.name] || []).push(el.type === 'checkbox' || el.type === 'radio' ? el.checked : el.value);
        });
        return fields;
    }
    let pristine = null;   // the form as it opened; a form that still matches it leaves no draft
    function saveDraft() {
        if (!projForm || pristine === null) return;
        const fields = formValues();
        try {
            if (JSON.stringify(fields) === pristine) { localStorage.removeItem(draftKey); return; }
            localStorage.setItem(draftKey, JSON.stringify({ at: Date.now(), tab: tabIndex(), fields: fields }));
        } catch (e) {}
    }
    function restoreDraft() {
        let data = null;
        try { data = JSON.parse(localStorage.getItem(draftKey) || 'null'); } catch (e) {}
        if (!data || !data.fields) return false;
        // rows added in the draft (price steps) are re-created before the values go back in
        const slabB = document.getElementById('slabBody');
        if (slabB && typeof addSlabRow === 'function') {
            while (slabB.querySelectorAll('.slab-row').length < (data.fields['slab_after[]'] || []).length) addSlabRow();
        }
        const seen = {};
        draftFields().forEach(el => {
            const vals = data.fields[el.name]; if (!vals) return;
            const v = vals[seen[el.name] = (seen[el.name] ?? -1) + 1];
            if (v === undefined || el.disabled) return;
            if (el.type === 'checkbox' || el.type === 'radio') el.checked = !!v; else el.value = v;
            if (el.tagName === 'SELECT' && v && el.value !== v) { el.add(new Option(v, v)); el.value = v; }
        });
        // let the page's own listeners (type dropdown, price calculators) catch up with the restored values
        projForm.querySelectorAll('.pd-type-opt, #bspInput, #discInput').forEach(el => el.dispatchEvent(new Event(el.type === 'checkbox' ? 'change' : 'input', { bubbles: true })));
        if (typeof syncHouseSizes === 'function') { syncHouseSizes(); houseComputeAll(); }
        if (typeof slabRates === 'function') slabRates();
        if (window.renderPlotSheet) window.renderPlotSheet();
        if (tabBtns[data.tab] && window.bootstrap) bootstrap.Tab.getOrCreateInstance(tabBtns[data.tab]).show();
        return true;
    }
    if (projForm) {
        // A page re-shown after a refused save already carries the posted values; those are newer than the draft.
        const fromServer = <?= is_array($oldPost) ? 'true' : 'false' ?>;
        // Right after the page's own first calculations (setTimeout 0 above), not on window 'load',
        // which a slow server can hold back for seconds while the form is already being used.
        setTimeout(function () {
            pristine = JSON.stringify(formValues());
            // Just cancelled: start clean, whatever a late event may have stored on the way out.
            let cancelled = false;
            try { cancelled = sessionStorage.getItem(draftKey + '_cancelled') === '1'; sessionStorage.removeItem(draftKey + '_cancelled'); } catch (e) {}
            if (cancelled) { try { localStorage.removeItem(draftKey); } catch (e) {} }
            if (!fromServer && !cancelled && restoreDraft()) {
                const note = document.createElement('div');
                note.className = 'alert alert-info d-flex align-items-center gap-2 py-2';
                note.innerHTML = '<span class="flex-grow-1">Your unsaved entries from last time are filled in.</span>'
                    + '<button type="button" class="btn btn-sm btn-outline-secondary">Discard them</button>';
                note.querySelector('button').addEventListener('click', function () {
                    try { localStorage.removeItem(draftKey); } catch (e) {}
                    location.reload();
                });
                projForm.prepend(note);
            }
            projForm.addEventListener('input', saveDraft);
            projForm.addEventListener('change', saveDraft);
            tabBtns.forEach(b => b.addEventListener('shown.bs.tab', saveDraft));   // keeps the tab, only for a real draft
        }, 50);
        projForm.addEventListener('submit', function () {
            try { localStorage.removeItem(draftKey); } catch (e) {}
        });
    }
    function goTab(step) {
        const b = tabBtns[tabIndex() + step];
        if (!b || !window.bootstrap) return;
        bootstrap.Tab.getOrCreateInstance(b).show();
        document.querySelector('.proj-tabs').scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
    if (backBtn) backBtn.addEventListener('click', function () { goTab(-1); });
    if (nextBtn) nextBtn.addEventListener('click', function () { goTab(1); });
    tabBtns.forEach(function (b) { b.addEventListener('shown.bs.tab', syncTabNav); });
    syncTabNav();

    let tabJump = false;
    if (projForm) projForm.addEventListener('invalid', function (e) {
        const pane = e.target.closest('.tab-pane');
        if (tabJump || !pane || pane.classList.contains('active')) return;
        const btn = document.querySelector('[data-bs-target="#' + pane.id + '"]');
        if (!btn || !window.bootstrap) return;
        tabJump = true;   // only the first invalid field moves the tab
        bootstrap.Tab.getOrCreateInstance(btn).show();
        setTimeout(function () { tabJump = false; e.target.focus(); e.target.reportValidity(); }, 250);
    }, true);
    // Housing vs plot: show the house-type table, hide the per-sq.yd rate.
    const cbPlot = document.getElementById('typePlot'), cbHousing = document.getElementById('typeHousing'), typeHidden = document.getElementById('projectType');
    function applyType() {
        const cur = typeHidden ? (typeHidden.dataset.current || '') : '';
        const locked = !!(cbPlot && cbPlot.disabled);
        let plot = locked ? (cur === 'plot' || cur === 'both') : !!(cbPlot && cbPlot.checked);
        let housing = locked ? (cur === 'housing' || cur === 'both') : !!(cbHousing && cbHousing.checked);
        // No type picked yet (new project): the Price List shows every plot and house section.
        if (!plot && !housing) { plot = true; housing = true; }
        // Ready-made house types are off for now (never shown or posted); the House builder takes their place.
        ['houseTypesCard', 'houseInvCard'].forEach(id => {
            const card = document.getElementById(id);
            if (card) {
                card.hidden = true;
                card.querySelectorAll('input, button, select, textarea').forEach(f => { f.disabled = true; });
            }
        });
        const hbc = document.getElementById('houseBuilderCard');
        if (hbc) {
            hbc.hidden = !housing;
            hbc.querySelectorAll('input, button').forEach(f => { f.disabled = !housing; });
        }
        // The offered price is needed by every type (a house's plot cost is size x this rate). Charges and the staged
        // plan belong to plots only.
        const sc = document.getElementById('slabCard');
        if (sc) { sc.hidden = !plot; sc.querySelectorAll('input, button').forEach(f => { f.disabled = !plot; }); }
        const cc = document.getElementById('chargesCard');
        if (cc) { cc.hidden = !(plot || housing); cc.querySelectorAll('input, button').forEach(f => { f.disabled = !(plot || housing); }); }
        const hh = document.getElementById('housingTypeHelp'), ph = document.getElementById('plotTypeHelp');
        if (hh) hh.hidden = !housing;
        if (ph) ph.hidden = !plot && housing;
    }
    [cbPlot, cbHousing].forEach(c => { if (c) c.addEventListener('change', applyType); });
    // Inventory tab: plot / house runs.
    const runBody = document.querySelector('#plotRunsTable tbody');
    // each field of a plot row shows its column name (the rows are cards: see .stack-table); added rows are copies
    if (runBody) {
        const runHeads = [...document.querySelectorAll('#plotRunsTable thead th')].map(th => th.textContent.trim());
        runBody.querySelectorAll('.run-row').forEach(tr => [...tr.children].forEach((td, i) => { if (runHeads[i]) td.dataset.label = runHeads[i]; }));
    }
    const savedInventoryNumbers = <?= json_encode($isEdit ? array_column((new \App\Models\ProjectPlotModel())->select('plot_no')->where('project_id', (int) $projectId)->findAll(), 'plot_no') : [], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    function houseNames() {
        return [...document.querySelectorAll('input[name="house_name[]"]')].filter(i => !i.disabled).map(i => i.value.trim()).filter(Boolean);
    }
    function syncRunHouses() {
        // The choices follow Project Type: the plot kinds ticked, and the house types when houses / buildings are
        // ticked (nothing ticked yet: everything).
        const picked = [...document.querySelectorAll('.pd-type-opt')].filter(o => o.checked).map(o => o.value);
        const any = picked.length === 0;
        const houses = houseNames();
        // [value, label, group]: plot = residential plot, shop = commercial plot,
        // house:<type> = residential house, bld:<type> = commercial building (both priced by their house type)
        const opts = [];
        if (any || picked.includes('res_plot')) opts.push(['plot', 'Residential Plot', '']);
        if (any || picked.includes('com_plot')) opts.push(['shop', 'Commercial Plot', '']);
        if (any || picked.includes('res_house')) houses.forEach(n => opts.push(['house:' + n, n, 'Residential House']));
        if (any || picked.includes('com_building')) houses.forEach(n => opts.push(['bld:' + n, n, 'Commercial Building']));
        if (!opts.length) opts.push(['plot', 'Residential Plot', '']);
        const needTypes = !houses.length && (picked.includes('res_house') || picked.includes('com_building'));
        document.querySelectorAll('.run-house').forEach(sel => {
            const keep = sel.dataset.value || sel.value || '';
            sel.innerHTML = '';
            const groups = {};
            opts.forEach(([v, t, g]) => {
                const o = document.createElement('option');
                o.value = v; o.textContent = t;
                if (!g) { sel.appendChild(o); return; }
                if (!groups[g]) { groups[g] = document.createElement('optgroup'); groups[g].label = g; sel.appendChild(groups[g]); }
                groups[g].appendChild(o);
            });
            if (needTypes) {
                const o = document.createElement('option');
                o.disabled = true; o.textContent = 'Houses: add a house type on the Price List tab';
                sel.appendChild(o);
            }
            sel.value = opts.some(([v]) => v === keep) ? keep : opts[0][0];
            sel.dataset.value = '';
            const isHouse = /^(house|bld):/.test(sel.value);
            const sizes = sel.closest('tr').querySelector('.run-sizes');
            // read-only, not disabled: a disabled field is not posted and would shift the other run_* columns
            sizes.readOnly = isHouse;
            if (isHouse) {
                const name = sel.value.replace(/^(house|bld):/, '');
                const input = [...document.querySelectorAll('input[name="house_name[]"]')].find(i => i.value.trim() === name);
                sizes.value = input ? input.closest('tr').querySelector('[name="house_size[]"]').value : '';
            }
            sizes.placeholder = isHouse ? 'from the house type' : '100';
        });
        updateInventorySummary();
    }
    function updateInventorySummary() {
        const summary = document.getElementById('inventoryGroupSummary');
        if (!summary || !runBody) return;
        const blocks = new Map();
        const used = new Set(savedInventoryNumbers.map(InventoryCsv.key));
        let total = 0, area = 0;
        runBody.querySelectorAll('.run-row').forEach(row => {
            const input = row.querySelector('[name="run_numbers[]"]');
            const parsed = input.value.trim() ? InventoryCsv.numbers(input.value) : {numbers: [], error: ''};   // ranges like 1-10 count every number
            const numbers = parsed.numbers;
            const blockKey = row.querySelector('[name="run_block[]"]').value.trim().toLowerCase();
            let error = parsed.error;
            numbers.forEach(n => {
                const key = InventoryCsv.key(blockKey ? `${blockKey}-${n}` : String(n));
                if (used.has(key)) error = `Number ${n} is already saved or entered in this block.`;
                used.add(key);
            });
            input.setCustomValidity(error);
            row.querySelector('.run-error').textContent = error;
            const count = error ? 0 : numbers.length;
            row.querySelector('[name="run_count[]"]').value = count;
            const size = Number(row.querySelector('.run-sizes').value) || 0;
            const block = row.querySelector('[name="run_block[]"]').value.trim() || 'No block';
            const type = row.querySelector('.run-house').selectedOptions[0]?.textContent || 'Property';
            if (count <= 0) return;
            total += count; area += count * size;
            if (!blocks.has(block)) blocks.set(block, { count: 0, groups: [] });
            const entry = blocks.get(block);
            entry.count += count;
            entry.groups.push(`${count} × ${size || '?'} sq. yd (${type})`);
        });
        summary.replaceChildren();
        const heading = document.createElement('strong');
        heading.textContent = `Total: ${total} plots / houses · ${area.toLocaleString(undefined, {maximumFractionDigits: 2})} sq. yd`;
        summary.appendChild(heading);
        blocks.forEach((entry, block) => {
            const line = document.createElement('div');
            line.textContent = `${block === 'No block' ? block : 'Block ' + block}: ${entry.groups.join('; ')}`;
            summary.appendChild(line);
        });
    }
    if (runBody) {
        const csvInput = document.getElementById('plotsCsv');
        const csvMessage = document.getElementById('csvReviewMessage');
        let csvLoading = false;
        csvInput.closest('form').addEventListener('submit', e => {
            if (csvLoading) {
                e.preventDefault();
                csvMessage.textContent = 'Please wait for the CSV rows to load before saving.';
            }
        });
        // Plot sheet: the server reads it (xlsx or CSV), the plots show below to be checked and corrected,
        // and the table goes with the project as one JSON field (a field per cell would pass PHP's input limit).
        const sheetJson = document.getElementById('sheetJson'), sheetBody = document.getElementById('sheetBody');
        // the plot sheet's columns, in its order: [key, heading, text | num | facing | auto] (ProjectPlotModel::SHEET_COLUMNS)
        const sheetDef = <?= json_encode(array_map(static fn ($k, $c) => [$k, $c[0], $c[2]], array_keys(\App\Models\ProjectPlotModel::SHEET_COLUMNS), \App\Models\ProjectPlotModel::SHEET_COLUMNS), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        const sheetCols = sheetDef.filter(d => d[2] !== 'auto').map(d => d[0]);
        const sheetAuto = (k, r, i) => k === 'sr_no' ? i + 1 : k === 'plot_count' ? 1
            : (parseFloat(r.size_value) > 0 ? (parseFloat(r.size_value) * 0.83612736).toFixed(2) : '');   // AREA (SQM) from sq. yd
        let sheetRows = [];
        try { sheetRows = JSON.parse(sheetJson.value || '[]'); } catch (e) { sheetRows = []; }
        const escA = v => String(v ?? '').replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;');
        // a saved plot's status as Plot Inventory shows it: the sheet's remark (Registry..., Full Payment, a name)
        // marks an otherwise available plot sold / booked (ProjectPlotModel::remarkStatus)
        function plotStatusBadge(r) {
            let st = r.status || 'available';
            const remark = String(r.remark || '').trim();
            if (st === 'available' && remark) st = /^regist/i.test(remark) ? 'sold' : 'booked';
            const tone = {available: 'success', sold: 'danger', booked: 'primary', held: 'warning'}[st] || 'secondary';
            return '<span class="badge rounded-pill plot-status bg-' + tone + '-subtle text-' + tone + '-emphasis border border-' + tone + '-subtle" title="Saved plot: delete it in Inventory">'
                + st.charAt(0).toUpperCase() + st.slice(1) + '</span>';
        }
        function sheetStore() {
            sheetJson.value = sheetRows.length ? JSON.stringify(sheetRows) : '';
            const savedN = sheetRows.filter(r => r.id).length;
            document.getElementById('sheetCount').textContent = sheetRows.length + ' plots' + (savedN ? ' (' + savedN + ' saved, ' + (sheetRows.length - savedN) + ' new)' : '') + ' · '
                + sheetRows.reduce((t, r) => t + (parseFloat(r.size_value) || 0), 0).toLocaleString('en-IN', {maximumFractionDigits: 2}) + ' sq. yd';
            document.getElementById('sheetReview').hidden = !sheetRows.length;
            if (window.refreshHouseSizes) window.refreshHouseSizes();
        }
        // The list shows the serial, then Block, then the rest (the block's plot range is not shown: the plot numbers hold it).
        // (NO. OF PLOT is always 1, so it is not shown either; the serial reads "Sr. No.")
        const sheetView = [['sr_no', 'Sr. No.', 'auto'], ...sheetDef.filter(d => d[0] === 'block'),
            ...sheetDef.filter(d => !['sr_no', 'block', 'block_range', 'plot_count'].includes(d[0]))];
        // share of the width per column (table-layout: fixed), so the whole row is visible without scrolling
        const sheetWidth = (k, kind) => ({sr_no: 4, plot_count: 4, block: 5, plot_no: 6, width: 6, length: 6, area_sqm: 6, size_value: 7, facing: 8, remark: 9, front: 9})[k] || 7;
        document.getElementById('sheetHead').innerHTML = sheetView.map(([k, head, kind]) =>
            '<th style="width:' + sheetWidth(k, kind) + '%">' + escA(head) + '</th>').join('') + '<th style="width:4%"></th>';
        let SHEET_PAGE = 10;
        let sheetPage = 0;
        function renderSheet() {
            try { sheetRows = JSON.parse(sheetJson.value || '[]'); } catch (e) { sheetRows = []; }
            const q = document.getElementById('sheetFind').value.trim().toLowerCase();
            const shown = sheetRows.map((r, i) => i).filter(i => q === '' || String(sheetRows[i].plot_no || '').toLowerCase().includes(q));
            const pages = Math.max(1, Math.ceil(shown.length / SHEET_PAGE));
            sheetPage = Math.min(Math.max(0, sheetPage), pages - 1);
            sheetBody.innerHTML = shown.slice(sheetPage * SHEET_PAGE, (sheetPage + 1) * SHEET_PAGE).map(i => {
                const r = sheetRows[i];
                return '<tr data-i="' + i + '">' + sheetView.map(([k, head, kind]) => kind === 'auto'
                    ? '<td class="text-muted small text-nowrap" data-label="' + escA(head) + '" data-auto="' + k + '">' + sheetAuto(k, r, i) + '</td>'
                    : kind === 'facing'
                    ? '<td data-label="' + escA(head) + '"><select class="form-select form-select-sm" data-k="facing" aria-label="' + escA(head) + '">'
                        + ['', 'East', 'West', 'North', 'South'].map(f => '<option value="' + f + '"' + (f.toLowerCase() === String(r.facing || '').trim().toLowerCase() ? ' selected' : '') + '>' + (f || '—') + '</option>').join('') + '</select></td>'
                    : '<td data-label="' + escA(head) + '"><input class="form-control form-control-sm" data-k="' + k + '" aria-label="' + escA(head) + '" title="' + escA(r[k]) + '" value="' + escA(r[k]) + '"'
                        + ((r.id && k === 'plot_no') || (r.id && k === 'size_value' && r.status && r.status !== 'available') ? ' readonly' : '') + '"'
                        + (kind === 'num' ? ' type="number" step="0.01" min="0"' : '') + '></td>').join('')
                    + '<td class="cell-del">' + (r.id
                        ? plotStatusBadge(r)
                        : '<button type="button" class="btn btn-sm btn-outline-danger sheet-del" aria-label="Remove plot ' + escA(r.plot_no) + '"><i class="fas fa-trash-alt"></i></button>') + '</td></tr>';
            }).join('') || '<tr><td colspan="' + (sheetView.length + 1) + '" class="text-muted small text-center py-3">No plot matches.</td></tr>';
            document.getElementById('sheetPageInfo').textContent = 'Plots ' + (shown.length ? sheetPage * SHEET_PAGE + 1 : 0) + '–'
                + Math.min(shown.length, (sheetPage + 1) * SHEET_PAGE) + ' of ' + shown.length;
            // ‹ 1 … 4 5 6 … 53 ›: the first, the last and the pages around the current one, each a click away
            const nums = [...new Set([0, sheetPage - 1, sheetPage, sheetPage + 1, pages - 1].filter(p => p >= 0 && p < pages))].sort((a, b) => a - b);
            const item = (p, label, opts = {}) => '<li class="page-item' + (opts.active ? ' active' : '') + (opts.disabled ? ' disabled' : '') + '">'
                + '<button type="button" class="page-link" data-page="' + p + '"' + (opts.active ? ' aria-current="page"' : '') + (opts.disabled ? ' disabled' : '')
                + (opts.aria ? ' aria-label="' + opts.aria + '"' : '') + '>' + label + '</button></li>';
            let links = item(sheetPage - 1, '&lsaquo;', {disabled: sheetPage === 0, aria: 'Previous page'});
            nums.forEach((p, n) => {
                if (n && p - nums[n - 1] > 1) links += '<li class="page-item disabled"><span class="page-link">&hellip;</span></li>';
                links += item(p, p + 1, {active: p === sheetPage, aria: 'Page ' + (p + 1)});
            });
            links += item(sheetPage + 1, '&rsaquo;', {disabled: sheetPage >= pages - 1, aria: 'Next page'});
            document.getElementById('sheetPager').innerHTML = pages > 1 ? links : '';
            sheetStore();
        }
        document.getElementById('sheetPager').addEventListener('click', e => {
            const b = e.target.closest('[data-page]');
            if (b && !b.disabled) { sheetPage = Number(b.dataset.page); renderSheet(); }
        });
        document.getElementById('sheetPageSize').addEventListener('change', e => {
            const first = sheetPage * SHEET_PAGE;   // keep the plot at the top of the page in view
            SHEET_PAGE = Number(e.target.value) || 10;
            sheetPage = Math.floor(first / SHEET_PAGE);
            renderSheet();
        });
        sheetBody.addEventListener('input', e => {
            const k = e.target.dataset.k, tr = e.target.closest('tr');
            if (k && tr) {
                sheetRows[tr.dataset.i][k] = e.target.value; sheetStore();
                if (e.target.tagName === 'INPUT') e.target.title = e.target.value;
                const sqm = tr.querySelector('[data-auto="area_sqm"]');
                if (sqm && k === 'size_value') sqm.textContent = sheetAuto('area_sqm', sheetRows[tr.dataset.i]);
                const badge = tr.querySelector('.plot-status');
                if (badge && k === 'remark') badge.outerHTML = plotStatusBadge(sheetRows[tr.dataset.i]);
            }
        });
        sheetBody.addEventListener('click', e => {
            const b = e.target.closest('.sheet-del');
            if (b) { sheetRows.splice(b.closest('tr').dataset.i, 1); sheetJson.value = JSON.stringify(sheetRows); renderSheet(); }
        });
        document.getElementById('sheetAdd').addEventListener('click', () => {
            const last = sheetRows[sheetRows.length - 1] || {};
            sheetRows.push(Object.fromEntries(sheetCols.map(k => [k, k === 'block' ? (last.block || '') : ''])));
            sheetJson.value = JSON.stringify(sheetRows);
            document.getElementById('sheetFind').value = '';
            sheetPage = Math.ceil(sheetRows.length / SHEET_PAGE) - 1;   // the new plot's page
            renderSheet();
            sheetBody.lastElementChild.querySelector('[data-k="plot_no"]').focus();
        });
        document.getElementById('sheetClear').addEventListener('click', () => {
            if (!confirm('Remove the plots not saved yet from this list? Saved plots stay.')) return;
            sheetJson.value = JSON.stringify(sheetRows.filter(r => r.id)); renderSheet(); csvMessage.textContent = '';
        });
        document.getElementById('sheetFind').addEventListener('input', () => { sheetPage = 0; renderSheet(); });
        window.renderPlotSheet = renderSheet;   // the draft restore re-draws the list
        renderSheet();

        document.getElementById('loadSheetBtn').addEventListener('click', async () => {
            const file = csvInput.files[0];
            if (!file) { csvMessage.className = 'small text-danger'; csvMessage.textContent = 'Choose the plot sheet first.'; return; }
            csvLoading = true; csvInput.disabled = true;
            csvMessage.className = 'small text-muted';
            csvMessage.textContent = 'Reading the sheet…';
            try {
                if (!/\.(csv|xlsx)$/i.test(file.name) || file.size > 5 * 1024 * 1024) throw new Error('Choose an .xlsx or CSV file smaller than 5 MB.');
                const text = /\.xlsx$/i.test(file.name) ? '' : await file.text();
                if (!text || /plot no/i.test(text.split(/\r?\n/, 1)[0])) {
                    const tokenEl = projForm.querySelector('input[name="<?= csrf_token() ?>"]');
                    const fd = new FormData();
                    fd.append('sheet', file);
                    fd.append('<?= csrf_token() ?>', tokenEl ? tokenEl.value : '');
                    const res = await fetch('<?= site_url('projectplots/readsheet') ?>', {method: 'POST', body: fd, headers: {'X-Requested-With': 'XMLHttpRequest'}});
                    const data = await res.json().catch(() => ({}));
                    if (data.csrf && tokenEl) tokenEl.value = data.csrf;
                    if (!res.ok || data.error || !Array.isArray(data.rows)) throw new Error(data.error || 'Could not read the sheet.');
                    const unsaved = sheetRows.filter(r => !r.id).length;
                    if (unsaved && !confirm('Replace the ' + unsaved + ' new plots in the list with this sheet? Saved plots stay.')) { csvMessage.textContent = ''; return; }
                    const keyOf = v => InventoryCsv.key(String(v || '').replace(/^(\d+)\s+([A-Za-z])$/, '$1$2'));
                    const savedRows = sheetRows.filter(r => r.id), byNo = new Map(savedRows.map(r => [keyOf(r.plot_no), r]));
                    const added = [];
                    data.rows.forEach(r => {
                        const row = Object.fromEntries(sheetCols.map(k => [k, r[k] ?? '']));
                        const old = byNo.get(keyOf(row.plot_no));
                        if (old) Object.assign(old, row, {id: old.id, status: old.status, plot_no: old.plot_no}); else added.push(row);
                    });
                    sheetJson.value = JSON.stringify([...savedRows, ...added]);
                    sheetPage = 0;
                    renderSheet();
                    csvMessage.className = 'small text-success';
                    csvMessage.textContent = `${data.rows.length} plots loaded from ${file.name}. Check them below, then save the project.`;
                    return;
                }
                syncRunHouses();
                const existing = [...savedInventoryNumbers];
                runBody.querySelectorAll('.run-row').forEach(row => {
                    const input = row.querySelector('[name="run_numbers[]"]');
                    if (!input.checkValidity()) throw new Error('Fix the marked plot numbers in the table first.');
                    const block = row.querySelector('[name="run_block[]"]').value.trim();
                    InventoryCsv.numbers(input.value).numbers.forEach(n => existing.push(block ? block + '-' + n : String(n)));
                });
                const types = [...runBody.querySelector('.run-house').options].filter(o => !o.disabled).map(o => {
                    const name = o.value.replace(/^(house|bld):/, '');
                    const house = [...document.querySelectorAll('[name="house_name[]"]')].find(i => i.value.trim() === name);
                    return {value: o.value, size: house?.closest('tr').querySelector('[name="house_size[]"]').value};
                });
                const groups = InventoryCsv.groups(text, types, existing);
                const fragment = document.createDocumentFragment();
                groups.forEach(g => {
                    const row = runBody.querySelector('.run-row').cloneNode(true);
                    const values = {run_block: g.block, run_numbers: g.numbers.join(', '), run_count: g.numbers.length, run_sizes: g.size, run_type: g.type, run_facing: g.facing, run_plc: g.plc, run_corner: g.corner, run_khasra: g.khasra,
                        run_width: '', run_length: '', run_front: '', run_north: '', run_south: '', run_back: '', run_remark: ''};
                    Object.entries(values).forEach(([name, value]) => {
                        const el = row.querySelector(`[name="${name}[]"]`);
                        el.value = value; el.setCustomValidity('');
                    });
                    row.querySelector('.run-house').dataset.value = g.type;
                    fragment.appendChild(row);
                });
                // Only remove completely unused starter rows after the whole file passes validation.
                runBody.querySelectorAll('.run-row').forEach(row => {
                    if (['run_numbers', 'run_block', 'run_sizes', 'run_khasra'].every(n => !row.querySelector(`[name="${n}[]"]`).value.trim())) row.remove();
                });
                runBody.appendChild(fragment);
                syncRunHouses();
                csvMessage.className = 'small text-success';
                csvMessage.textContent = `${groups.reduce((sum, g) => sum + g.numbers.length, 0)} plots / houses added to the table. Check the rows, then save the project.`;
            } catch (error) {
                csvMessage.className = 'small text-danger';
                csvMessage.textContent = `${error.message} No CSV rows were added.`;
            } finally {
                csvLoading = false; csvInput.disabled = false; csvInput.value = '';
            }
        });
        document.getElementById('addRunBtn').addEventListener('click', function () {
            const row = runBody.querySelector('.run-row').cloneNode(true);
            const last = runBody.lastElementChild;
            row.querySelectorAll('input').forEach(i => { i.value = ''; i.readOnly = i.name === 'run_count[]'; i.setCustomValidity(''); });
            row.querySelectorAll('select').forEach(sel => { sel.selectedIndex = 0; sel.dataset.value = ''; });
            row.querySelector('[name="run_block[]"]').value = last.querySelector('[name="run_block[]"]').value;
            row.querySelector('.run-house').value = last.querySelector('.run-house').value;
            runBody.appendChild(row);
            syncRunHouses();
        });
        runBody.addEventListener('click', function (e) {
            const del = e.target.closest('.run-del');
            if (!del) return;
            const rows = runBody.querySelectorAll('.run-row');
            if (rows.length > 1) del.closest('tr').remove();
            else rows[0].querySelectorAll('input, select').forEach(f => { f.value = ''; if (f.tagName === 'SELECT') f.selectedIndex = 0; });
            syncRunHouses();
        });
        runBody.addEventListener('change', function (e) { if (e.target.classList.contains('run-house')) syncRunHouses(); });
        runBody.addEventListener('input', updateInventorySummary);
        document.querySelectorAll('.pd-type-opt').forEach(o => o.addEventListener('change', syncRunHouses));
        // house types are named on the Price List tab: refresh the choices whenever that tab changes
        // (house names now change under Inventory; the house-row listener refreshes the run choices)
        document.getElementById('pt-inventory-tab').addEventListener('shown.bs.tab', syncRunHouses);
        [cbPlot, cbHousing].forEach(c => { if (c) c.addEventListener('change', syncRunHouses); });
        syncRunHouses();
    }
    const typeOpts = [...document.querySelectorAll('.pd-type-opt')], typeBtn = document.getElementById('pdTypeBtn');
    function syncTypeOpts() {
        const on = typeOpts.filter(o => o.checked);
        if (typeBtn) typeBtn.textContent = on.length ? on.map(o => o.dataset.label).join(', ') : typeBtn.dataset.placeholder;
        if (cbPlot && !cbPlot.disabled) cbPlot.checked = on.some(o => o.dataset.kind === 'plot');
        if (cbHousing && !cbHousing.disabled) cbHousing.checked = on.some(o => o.dataset.kind === 'housing');
        applyType();
        if (typeof syncRunHouses === 'function') syncRunHouses();
    }
    typeOpts.forEach(o => o.addEventListener('change', syncTypeOpts));
    const typeSelect = typeHidden;

    // Offered price = BSP - inaugural discount (as on the sheet: 20,950 - 5,000 = 15,950). Without a BSP it is typed directly.
    const bspEl = document.getElementById('bspInput'), discEl = document.getElementById('discInput'), offEl = document.getElementById('offeredInput');
    function syncOffered() {
        if (!bspEl || !offEl) return;
        const bsp = parseFloat(bspEl.value) || 0, disc = parseFloat(discEl.value) || 0;
        if (bsp > 0) {
            offEl.value = Math.max(0, Math.round((bsp - disc) * 100) / 100).toFixed(2);
            offEl.readOnly = true;

        } else {
            offEl.readOnly = false;

        }
        if (typeof houseComputeAll === 'function') houseComputeAll();
    }
    [bspEl, discEl].forEach(el => { if (el) el.addEventListener('input', syncOffered); });

    // Price steps by area sold: each row shows the price once that much is sold (steps add up, lowest first).
    // A plot is priced at the step's price when the total sold plus that plot goes above the step's area.
    const slabBody = document.getElementById('slabBody');
    function slabRates() {
        if (!slabBody) return;
        const rows = [...slabBody.querySelectorAll('.slab-row')];
        rows.forEach((row, i) => { row.querySelector('.slab-title').textContent = 'Step ' + (i + 1); });
        document.getElementById('slabEmpty').hidden = rows.length > 0;
        const sorted = rows.map(tr => ({ tr, a: parseFloat(tr.querySelector('.sl-after').value), c: parseFloat(tr.querySelector('.sl-change').value) || 0 }))
            .sort((x, y) => (isNaN(x.a) ? Infinity : x.a) - (isNaN(y.a) ? Infinity : y.a));
        let rate = parseFloat((offEl || {}).value) || 0;
        sorted.forEach(r => {
            const out = r.tr.querySelector('.sl-rate');
            if (isNaN(r.a)) { out.value = ''; return; }
            rate += r.c;
            out.value = Math.round(rate * 100) / 100;
            out.classList.toggle('text-danger', rate <= 0);
        });
    }
    function addSlabRow() {
        const row = document.createElement('div');
        row.className = 'slab-row';
        row.innerHTML = `<div class="d-flex justify-content-between align-items-center mb-2">
                <span class="slab-title">Step</span>
                <button type="button" class="btn btn-sm btn-outline-danger sl-del" aria-label="Remove step"><i class="fas fa-trash"></i></button>
            </div>
            <div class="row g-2">
                <div class="col-6"><label class="form-label">After sold (sq. yd)</label>
                    <input type="number" name="slab_after[]" class="form-control sl-after" min="1" step="any" placeholder="e.g. 10000"></div>
                <div class="col-6"><label class="form-label">Change (&#8377; / sq. yd)</label>
                    <input type="number" name="slab_change[]" class="form-control sl-change" step="any" placeholder="e.g. 500 or -500"></div>
                <div class="col-12"><label class="form-label">New price (&#8377; / sq. yd)</label>
                    <input type="text" class="form-control sl-rate" readonly tabindex="-1"></div>
            </div>`;
        slabBody.appendChild(row);
        slabRates();
        return row;
    }
    if (slabBody) {
        document.getElementById('addSlab').addEventListener('click', () => { addSlabRow().querySelector('.sl-after').focus(); });
        slabBody.addEventListener('click', e => { const b = e.target.closest('.sl-del'); if (b) { b.closest('.slab-row').remove(); slabRates(); } });
        slabBody.addEventListener('input', slabRates);
        [bspEl, discEl, offEl].forEach(el => { if (el) el.addEventListener('input', () => setTimeout(slabRates)); });
        slabRates();
    }
    const edcEl = document.querySelector('input[name="edc_per_sqyd"]');
    function edcPreview() {
        const out = document.getElementById('edcPreview');
        if (!edcEl || !out) return;
        const v = parseFloat(edcEl.value) || 0;
        const f = n => '\u20b9' + n.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        const off = parseFloat((document.getElementById('offeredInput') || {}).value) || 0;
        out.className = 'form-text' + (off > 0 && v >= off * 0.25 ? ' text-danger fw-semibold' : '');
        // only a warning: an EDC this close to the plot rate is almost certainly a total, not per sq.yd
        out.textContent = off > 0 && v >= off * 0.25 ? 'That looks like a total \u2014 enter the EDC per sq.yd (a 100 sq.yd plot would pay ' + f(v * 100) + ').' : '';
    }
    if (edcEl) { edcEl.addEventListener('input', edcPreview); setTimeout(edcPreview, 0); }
    if (offEl) offEl.addEventListener('input', () => { if (typeof houseComputeAll === 'function') houseComputeAll(); });

    // House types: plot / construction cost from the size and rates, totals, Add House Type.
    const houseContainer = document.getElementById('houseContainer');
    function houseTotals() {
        document.querySelectorAll('#houseContainer tr').forEach(tr => {
            const sz = Math.round(parseFloat(tr.querySelector('.h-size')?.value) || 0);
            const tot = (parseFloat(tr.querySelector('.h-plot')?.value) || 0) + (parseFloat(tr.querySelector('.h-build')?.value) || 0);
            const out = tr.querySelector('.h-total');
            if (!out) return;
            out.value = tot ? tot.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + (sz && tot % sz !== 0 ? '  (not divisible by size)' : '') : '';
            out.classList.toggle('text-danger', !!(sz && tot && tot % sz !== 0));
        });
    }
    // Plot cost = size x rate and construction cost = sq.ft x rate when those modes are chosen; otherwise the
    // fields are typed by hand. The total is kept an exact multiple of the size, like the server does.
    function houseCompute(tr) {
        const d = tr && tr.nextElementSibling;
        if (!tr || !d || !d.classList.contains('h-detail')) return;
        const num = (el) => parseFloat(el && el.value) || 0;
        const size = num(tr.querySelector('.h-size')), plot = tr.querySelector('.h-plot'), build = tr.querySelector('.h-build');
        const pRate = d.querySelector('.h-pmode').value === 'rate', bRate = d.querySelector('.h-bmode').value === 'per_sqft';
        plot.readOnly = pRate; build.readOnly = bRate;
        // readOnly, not disabled: a disabled field is not posted, which would shift the row order of the arrays
        d.querySelector('.h-prate').readOnly = !pRate;
        d.querySelector('.h-brate').readOnly = !bRate; d.querySelector('.h-bsqft').readOnly = !bRate; tr.querySelector('.h-gst').readOnly = !bRate;
        // The plot rate is the project's offered price unless the admin types another one for this house type.
        const pr = d.querySelector('.h-prate'), offered = document.getElementById('offeredInput');
        if (pRate && pr.dataset.auto !== '0' && offered && num(offered) > 0) { pr.value = offered.value; pr.dataset.auto = '1'; }
        if (pRate && size > 0 && num(pr) > 0) plot.value = Math.round(size * num(pr));
        // Built-up area follows the plot size (the sheet's G+1 house: 1,860 sq.ft on 100 sq.yd = 18.6 sq.ft per sq.yd)
        // until the admin types an area of their own.
        const sq = d.querySelector('.h-bsqft');
        if (bRate && size > 0 && (sq.dataset.auto === '1' || (!sq.value && sq.dataset.auto !== '0'))) {
            sq.value = Math.round(size * 18.6 * 100) / 100; sq.dataset.auto = '1';
        }
        if (bRate && num(d.querySelector('.h-brate')) > 0 && num(d.querySelector('.h-bsqft')) > 0) {
            let b = Math.round(num(d.querySelector('.h-brate')) * num(d.querySelector('.h-bsqft')));
            b += Math.round(b * num(tr.querySelector('.h-gst')) / 100);   // GST on the construction cost, entered by the admin
            const u = Math.round(size), rem = u > 0 ? ((num(plot) + b) % u) : 0;
            if (rem > 0) b += u - rem;
            build.value = b;
        }
        // one-line summary shown while the breakdown is folded
        const m2 = n => '\u20b9' + (Number(n) || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        const note = d.querySelector('.h-note');
        if (note && note.dataset.auto !== '0') {
            const g = num(tr.querySelector('.h-gst'));
            note.value = 'Construction rate + ' + (g > 0 ? g + '% ' : '') + 'GST';
        }
        const sumEl = d.querySelector('.h-sum-text');
        if (sumEl) {
            const gst = num(tr.querySelector('.h-gst'));
            const lakh = n => { n = Number(n) || 0; return '\u20b9' + (n >= 1e7 ? (n / 1e7).toFixed(2) + ' Cr' : n >= 1e5 ? (n / 1e5).toFixed(2) + ' L' : n.toLocaleString('en-IN')); };
            sumEl.textContent = (size || 0) + ' sq.yd  \u00b7  Plot ' + lakh(num(plot)) + '  +  Building ' + lakh(num(build)) + (gst ? ' (incl. ' + gst + '% GST)' : '')
                + '  =  ' + lakh(num(plot) + num(build));
            sumEl.title = 'Plot ' + (size || 0) + ' sq.yd' + (pRate ? ' \u00d7 ' + m2(num(pr)) : '') + ' = ' + m2(num(plot)) + '; Building ' + (bRate ? num(d.querySelector('.h-bsqft')) + ' sq.ft \u00d7 ' + m2(num(d.querySelector('.h-brate'))) : '') + ' = ' + m2(num(build));
        }
    }
    function houseComputeAll() { document.querySelectorAll('#houseContainer tr:not(.h-detail)').forEach(houseCompute); houseTotals(); }
    // A typed built-up area is kept; clearing the box hands it back to size x 18.6.
    document.addEventListener('input', e => {
        if (!e.target.classList || !e.target.classList.contains('h-bsqft')) return;
        e.target.dataset.auto = e.target.value === '' ? '1' : '0';
        if (e.target.value === '') { houseCompute(e.target.closest('tr').previousElementSibling); houseTotals(); }
    });
    document.addEventListener('input', e => { if (e.target.classList && e.target.classList.contains('h-prate')) e.target.dataset.auto = '0'; });
    // A typed cost note is kept; clearing it goes back to following the GST.
    document.addEventListener('input', e => {
        if (!e.target.classList || !e.target.classList.contains('h-note')) return;
        e.target.dataset.auto = e.target.value === '' ? '1' : '0';
        if (e.target.value === '') houseCompute(e.target.closest('tr.h-detail').previousElementSibling);
    });
    document.addEventListener('input', e => { if (e.target.closest && e.target.closest('#houseContainer')) { houseCompute(e.target.closest('tr.h-detail') ? e.target.closest('tr').previousElementSibling : e.target.closest('tr')); houseTotals(); } });
    document.addEventListener('change', e => { if (e.target.closest && e.target.closest('#houseContainer')) { houseCompute(e.target.closest('tr.h-detail') ? e.target.closest('tr').previousElementSibling : e.target.closest('tr')); houseTotals(); } });
    function syncHouseSizes() {
        document.querySelectorAll('#houseInvContainer > tr').forEach((ir, i) => {
            const tr = document.querySelectorAll('#houseContainer > tr:not(.h-detail)')[i], sz = ir.querySelector('.hinv-size');
            if (tr && sz) tr.querySelector('.h-size').value = sz.value;
        });
    }
    // House type sizes: the plot areas of the plot sheet (and the plot rows' sizes); an area another house type
    // already uses is not offered again. Each list keeps its own pick.
    function refreshHouseSizes() {
        const fmt = n => String(Math.round(n * 100) / 100);
        const areas = new Set();
        try { JSON.parse(document.getElementById('sheetJson')?.value || '[]').forEach(r => { const n = parseFloat(r.size_value); if (n > 0) areas.add(fmt(n)); }); } catch (e) {}
        document.querySelectorAll('[name="run_sizes[]"]').forEach(i => { const n = parseFloat(i.value); if (n > 0) areas.add(fmt(n)); });
        const sorted = [...areas].sort((a, b) => a - b);
        const sels = [...document.querySelectorAll('#houseInvContainer .hinv-size')];
        sels.forEach(sel => {
            const own = sel.value;
            const taken = new Set(sels.filter(o => o !== sel).map(o => o.value).filter(Boolean));
            const list = sorted.filter(a => !taken.has(a));
            if (own && !list.includes(own)) list.unshift(own);
            sel.innerHTML = '<option value="">' + (sorted.length ? 'Select area' : 'Load the plot sheet first') + '</option>'
                + list.map(a => '<option value="' + a + '"' + (a === own ? ' selected' : '') + '>' + a + ' sq. yd</option>').join('');
        });
    }
    window.refreshHouseSizes = refreshHouseSizes;
    document.addEventListener('change', e => { if (e.target.classList && (e.target.classList.contains('hinv-size') || e.target.name === 'run_sizes[]')) refreshHouseSizes(); });
    setTimeout(() => { syncOffered(); syncHouseSizes(); houseComputeAll(); refreshHouseSizes(); }, 0);
    const addHouse = document.getElementById('addHouseRow');
    if (addHouse) addHouse.onclick = () => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><input type="hidden" name="house_id[]" value="0">
                <input type="number" class="form-control form-control-sm bg-light h-size" readonly tabindex="-1"></td>
            <td><input type="number" name="house_plot_cost[]" class="form-control form-control-sm h-plot" min="0" step="1"></td>
            <td><input type="number" name="house_build_cost[]" class="form-control form-control-sm h-build" min="0" step="1"></td>
            <td><input type="number" name="house_gst[]" class="form-control form-control-sm h-gst" min="0" max="100" step="any" placeholder="GST %"></td>
            <td><input type="text" class="form-control form-control-sm h-total fw-bold" readonly tabindex="-1"></td>`;
        houseContainer.appendChild(tr);
        const dr = document.createElement('tr');
        dr.className = 'h-detail';
        const baseRateEl = document.getElementById('offeredInput');
        const defPlotRate = (baseRateEl && parseFloat(baseRateEl.value) > 0) ? baseRateEl.value : '';
        dr.innerHTML = `<td colspan="5" class="bg-light p-0"><details class="h-details">
        <summary class="h-sum"><i class="fas fa-chevron-right h-chev"></i><span class="h-sum-text">Cost details</span><span class="h-sum-hint">Edit rates</span></summary><div class="h-detail-body">
        <div class="row g-2">
            <div class="col-md-3"><label class="form-label">Plot cost by</label>
                <select name="house_plot_mode[]" class="form-select form-select-sm h-pmode"><option value="rate" selected>Size &times; rate</option><option value="fixed">Fixed amount</option></select></div>
            <div class="col-md-3"><label class="form-label">Plot rate (&#8377;/sq.yd)</label>
                <input type="number" name="house_plot_rate[]" class="form-control form-control-sm h-prate" min="0" step="any" value="${defPlotRate}" data-auto="1"></div>
            <div class="col-md-3"><label class="form-label">Building cost by</label>
                <select name="house_build_mode[]" class="form-select form-select-sm h-bmode"><option value="per_sqft" selected>Built-up &times; rate</option><option value="fixed">Fixed amount</option></select></div>
            <div class="col-md-3"><label class="form-label">Build rate (&#8377;/sq.ft)</label>
                <input type="number" name="house_build_rate[]" class="form-control form-control-sm h-brate" min="0" step="any" value="2100"></div>
            <div class="col-md-3"><label class="form-label">Built-up (sq.ft)</label>
                <input type="number" name="house_build_sqft[]" class="form-control form-control-sm h-bsqft" min="0" step="0.01" data-auto="1"></div>
            <div class="col-md-3"><label class="form-label">Note for buyer</label>
                <input type="text" name="house_cost_note[]" class="form-control form-control-sm h-note" maxlength="120" placeholder="e.g. Construction rate + GST" value="Construction rate + GST" data-auto="1"></div>
            <div class="col-md-3"><label class="form-label">Rent min (&#8377;/month)</label>
                <input type="number" name="house_rent_min[]" class="form-control form-control-sm" min="0" step="1"></div>
            <div class="col-md-3"><label class="form-label">Rent max (&#8377;/month)</label>
                <input type="number" name="house_rent_max[]" class="form-control form-control-sm" min="0" step="1"></div>
        </div>
        </div></details></td>`;
        houseContainer.appendChild(dr);
        houseCompute(tr);
        // its row in Inventory > House details
        const inv = document.getElementById('houseInvContainer');
        if (inv) {
            const ir = document.createElement('tr');
            ir.innerHTML = `<td><input type="text" name="house_name[]" class="form-control form-control-sm hinv-name" maxlength="120" placeholder="e.g. 2 BHK Villa"></td>
            <td><select name="house_size[]" class="form-select form-select-sm hinv-size" aria-label="Size (sq. yd)"><option value="">Select area</option></select></td>
            <td><input type="hidden" name="house_plan_existing[]" value=""><input type="file" name="house_plan[]" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp,image/gif"></td>
            <td><input type="text" name="house_unit_config[]" class="form-control form-control-sm" maxlength="255" placeholder="e.g. 8 RK units"></td>
            <td><input type="text" name="house_area[]" class="form-control form-control-sm" maxlength="255" placeholder="e.g. GF 900 + 1F 960 sq.ft"></td>
            <td><input type="text" name="house_dims[]" class="form-control form-control-sm" maxlength="60" placeholder="e.g. 20' x 45'"></td>
            <td><input type="number" name="house_rental_units[]" class="form-control form-control-sm" min="0" step="1"></td>
            <td><input type="text" name="house_roi_note[]" class="form-control form-control-sm" maxlength="255"></td>
            <td><button type="button" class="btn btn-sm btn-outline-danger remove-house" title="Remove this house type"><i class="fas fa-trash-alt"></i></button></td>`;
            setTimeout(refreshHouseSizes);
            inv.appendChild(ir);
            ir.querySelector('.hinv-name').focus();
        }
    };
    // House types are entered under Inventory; the Price List rows (same position) copy the name and size and price them.
    const priceRow = i => document.querySelectorAll('#houseContainer > tr:not(.h-detail)')[i];
    const invIndex = el => [...document.querySelectorAll('#houseInvContainer > tr')].indexOf(el.closest('tr'));
    document.addEventListener('input', e => {
        if (!e.target.classList || !(e.target.classList.contains('hinv-name') || e.target.classList.contains('hinv-size'))) return;
        const tr = priceRow(invIndex(e.target));
        if (!tr) return;
        if (e.target.classList.contains('hinv-size')) tr.querySelector('.h-size').value = e.target.value;
        houseCompute(tr); houseTotals();
        if (typeof syncRunHouses === 'function') syncRunHouses();
    });
    document.addEventListener('click', e => {
        const btn = e.target.closest('.remove-house');
        if (!btn) return;
        const i = invIndex(btn), tr = priceRow(i);
        if (tr) { if (tr.nextElementSibling && tr.nextElementSibling.classList.contains('h-detail')) tr.nextElementSibling.remove(); tr.remove(); }
        btn.closest('tr').remove();
        if (typeof syncRunHouses === 'function') syncRunHouses();
        refreshHouseSizes();   // its area is free for the other house types again
    });


    const sizeInput = document.querySelector('input[name="project_size"]');
    const unitSelect = document.querySelector('select[name="project_size_unit"]');
    const totalUnits = document.getElementById('totalUnits');
    const singular = {'Sq. Meters':'Sq. Meter','Sq. Feet':'Sq. Foot','Sq. Yards':'Sq. Yard','Acres':'Acre'};
    function syncPlotFields() {
        if (totalUnits && sizeInput) totalUnits.value = Math.max(1, Math.ceil(parseFloat(sizeInput.value) || 0));
        document.querySelectorAll('.size-unit-label').forEach(el => el.textContent = singular[unitSelect.value] || unitSelect.value);
    }
    applyType();
    houseTotals();
    if (sizeInput && unitSelect) {
        sizeInput.addEventListener('input', syncPlotFields);
        unitSelect.addEventListener('change', syncPlotFields);
        syncPlotFields();
    }

    /**
     * DELEGATED REMOVAL LOGIC
     */
    document.addEventListener('click', e => {
        const removeBtn = e.target.closest('.remove-row');
        if (removeBtn) {
            const row = removeBtn.closest('tr');
            const tbody = row.closest('tbody');
            const detail = row.nextElementSibling;
            if (detail && detail.classList.contains('h-detail')) detail.remove();
            row.remove();
        }

        if (e.target.closest('.delete-img')) {
            var _imgRow = e.target.closest('.position-relative');
            gsConfirm({ title: 'Remove image?', message: 'This image will be removed from the project.',
                        tone: 'danger', okLabel: 'Remove image' })
                .then(function (ok) { if (ok && _imgRow) { _imgRow.remove(); } });
        }
    });

    document.addEventListener('input', e => {
        if (e.target.classList.contains('k-total') || e.target.classList.contains('k-sold')) {
            const row = e.target.closest('tr');
            const total = parseInt(row.querySelector('.k-total').value) || 0;
            const sold = parseInt(row.querySelector('.k-sold').value) || 0;
            row.querySelector('.k-avail').value = total - sold;
        }
    });

    const imgUpload = document.getElementById('imgUpload');
    if(imgUpload) {
        imgUpload.onchange = function() {
            const preview = document.getElementById('newImagePreview');
            preview.innerHTML = '';
            [...this.files].forEach(file => {
                const reader = new FileReader();
                reader.onload = e => {
                    const div = document.createElement('div');
                    div.className = 'border rounded p-1 shadow-sm bg-white';
                    div.style.width = '80px'; div.style.height = '80px';
                    div.innerHTML = `<img src="${e.target.result}" class="w-100 h-100 object-fit-cover rounded">`;
                    preview.appendChild(div);
                };
                reader.readAsDataURL(file);
            });
        };
    }
});

// ── Additional charges: "Add charge" popup (every field required) and delete ──
(function () {
    const add = document.getElementById('addChargeBtn'), list = document.getElementById('extraList'), empty = document.getElementById('extraEmpty');
    if (!add || !list) return;
    const LBL = { fixed: 'Fixed (₹ per plot)', per_sqyd: '₹ per sq. yd', percent: '% of basic cost' };
    const esc = t => String(t).replace(/[&<>"]/g, c => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;'}[c]));
    const sync = () => { if (empty) empty.hidden = list.children.length > 0; };
    list.addEventListener('click', e => { const b = e.target.closest('.ec-del'); if (b) { b.closest('.extra-item').remove(); sync(); } });

    const pop = document.createElement('div');
    pop.className = 'ec-back';
    pop.hidden = true;
    pop.innerHTML = '<form class="ec-box" role="dialog" aria-modal="true" aria-labelledby="ecTitle" novalidate>'
        + '<h5 id="ecTitle">Add a charge</h5><p class="text-muted small mb-3">Paid at registry, shown to the buyer under Additional charges.</p>'
        + '<label class="form-label" for="ecName">Charge name</label><input class="form-control mb-3" id="ecName" maxlength="60" required placeholder="e.g. Club membership">'
        + '<label class="form-label" for="ecBasis">How it is charged</label><select class="form-select mb-3" id="ecBasis" required><option value="">Choose…</option>'
        + Object.keys(LBL).map(k => '<option value="' + k + '">' + LBL[k] + '</option>').join('') + '</select>'
        + '<label class="form-label" for="ecAmount">Amount</label><input class="form-control mb-1" id="ecAmount" type="number" min="0.01" step="0.01" required placeholder="e.g. 5000">'
        + '<div class="form-text mb-3" id="ecHint">₹ for fixed or per sq. yd, % for a share of the basic cost.</div>'
        + '<div class="form-label mb-1">Applies to</div><div class="d-flex gap-3 mb-1" id="ecFor">'
        + [['plot', 'Plot'], ['house', 'House'], ['shop', 'Shop']].map(([v, l]) => '<div class="form-check form-switch mb-0"><input class="form-check-input" type="checkbox" role="switch" id="ecFor_' + v + '" value="' + v + '" checked><label class="form-check-label" for="ecFor_' + v + '">' + l + '</label></div>').join('')
        + '</div><div class="form-text text-danger mb-3" id="ecForErr" hidden>Choose at least one.</div>'
        + '<div class="d-flex justify-content-end gap-2"><button type="button" class="btn btn-light" data-ec="cancel">Cancel</button><button type="submit" class="btn btn-info text-white">Add charge</button></div></form>';
    document.body.appendChild(pop);
    const form = pop.querySelector('form');
    const close = () => { pop.hidden = true; add.focus(); };
    pop.addEventListener('click', e => { if (e.target === pop || e.target.closest('[data-ec="cancel"]')) close(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && !pop.hidden) close(); });
    pop.querySelector('#ecBasis').addEventListener('change', e => { pop.querySelector('#ecAmount').max = e.target.value === 'percent' ? '100' : ''; });
    add.addEventListener('click', () => { form.reset(); pop.querySelector('#ecForErr').hidden = true; pop.hidden = false; pop.querySelector('#ecName').focus(); });
    form.addEventListener('submit', e => {
        e.preventDefault();
        if (!form.reportValidity()) return;   // name, basis and amount are all required
        const name = pop.querySelector('#ecName').value.trim(), basis = pop.querySelector('#ecBasis').value, amount = pop.querySelector('#ecAmount').value;
        if (!name) { pop.querySelector('#ecName').focus(); return; }
        const fors = [...pop.querySelectorAll('#ecFor input:checked')].map(i => i.value);
        pop.querySelector('#ecForErr').hidden = fors.length > 0;
        if (!fors.length) return;   // a charge for nobody is not a charge
        const forLbl = fors.map(f => f.charAt(0).toUpperCase() + f.slice(1)).join(' · ');
        const col = document.createElement('div');
        col.className = 'col-4 extra-item';
        const UNIT = { fixed: '₹', per_sqyd: '₹ / sq. yd', percent: '%' };
        col.innerHTML = '<label class="form-label text-truncate d-block" title="' + esc(name + ' — ' + forLbl) + '">' + esc(name) + ' (' + UNIT[basis] + ') <span class="cc-hint">' + forLbl + '</span></label>'
            + '<div class="input-group input-group-sm"><input type="number" name="extra_amount[]" class="form-control" step="0.01" min="0.01"'
            + (basis === 'percent' ? ' max="100"' : '') + ' required value="' + esc(amount) + '">'
            + '<button type="button" class="btn btn-outline-danger ec-del" title="Delete this charge"><i class="fas fa-trash-alt"></i></button></div>'
            + '<input type="hidden" name="extra_name[]" value="' + esc(name) + '"><input type="hidden" name="extra_basis[]" value="' + basis + '">'
            + '<input type="hidden" name="extra_for[]" value="' + fors.join(',') + '">';
        list.appendChild(col);
        sync();
        close();
    });
})();

// ── Shop plots: each row posts the same fields as a plot row (type "shop"), so the save adds them like any run ──
(function () {
    const add = document.getElementById('addShopRow'), body = document.querySelector('#shopRunsTable tbody');
    if (!add || !body) return;
    const FACING = ['', 'East', 'West', 'North', 'South', 'North-East', 'North-West', 'South-East', 'South-West'];
    const hidden = (n, v) => '<input type="hidden" name="' + n + '[]" value="' + v + '">';
    add.addEventListener('click', () => {
        const tr = document.createElement('tr');
        tr.className = 'shop-row';
        tr.innerHTML =
            // the block keeps shop numbers apart from plots: block S, shops 1-10 = S-001 … S-010
            '<td><input type="text" name="run_block[]" class="form-control form-control-sm" maxlength="20" value="S" required aria-label="Block"></td>'
            + '<td><input type="text" name="run_numbers[]" class="form-control form-control-sm" placeholder="1-10, 12" required aria-label="Shop numbers"></td>'
            + '<td><input type="number" name="run_sizes[]" class="form-control form-control-sm" min="0.01" step="0.01" placeholder="50" required aria-label="Area (sq. yd)"></td>'
            + '<td><input type="number" name="run_width[]" class="form-control form-control-sm" min="0" step="0.01" placeholder="ft" aria-label="Width (ft)"></td>'
            + '<td><input type="number" name="run_length[]" class="form-control form-control-sm" min="0" step="0.01" placeholder="ft" aria-label="Length (ft)"></td>'
            + '<td><select name="run_facing[]" class="form-select form-select-sm">' + FACING.map(f => '<option value="' + f + '">' + (f || '—') + '</option>').join('') + '</select></td>'
            + '<td><input type="text" name="run_front[]" class="form-control form-control-sm" maxlength="100" placeholder="Road 30 Ft" aria-label="Front"></td>'
            + '<td><button type="button" class="btn btn-sm btn-outline-danger shop-del" title="Remove these shops"><i class="fas fa-trash-alt"></i></button>'
            // the plot-row fields this table does not show, so every row posts the same set (the save reads them by position)
            + hidden('run_type', 'shop') + hidden('run_count', '0') + hidden('run_north', '') + hidden('run_south', '') + hidden('run_back', '')
            + hidden('run_plc', 'none') + hidden('run_corner', '0') + hidden('run_khasra', '') + hidden('run_remark', '') + '</td>';
        body.appendChild(tr);
        tr.querySelector('input').focus();
    });
    body.addEventListener('click', e => { const b = e.target.closest('.shop-del'); if (b) b.closest('tr').remove(); });
})();

// Keep the form's CSRF token current: a save in another tab replaces it (single-use tokens), and the save here would be
// refused with "The action you requested is not allowed". Refreshed when you come back to the tab and every minute.
(function () {
    const tok = document.querySelector('#projectForm input[name="<?= csrf_token() ?>"]');
    if (!tok) return;
    const refresh = () => fetch('<?= site_url('csrf-token') ?>', { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(r => r.ok ? r.json() : null).then(d => { if (d && d.hash) tok.value = d.hash; }).catch(() => {});
    document.addEventListener('visibilitychange', () => { if (!document.hidden) refresh(); });
    window.addEventListener('focus', refresh);
    setInterval(refresh, 60000);
})();
</script>
