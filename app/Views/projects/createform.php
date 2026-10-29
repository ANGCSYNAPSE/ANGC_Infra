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
                <li class="nav-item" role="presentation"><button class="nav-link" id="pt-commission-tab" data-bs-toggle="tab" data-bs-target="#pt-commission" type="button" role="tab" aria-controls="pt-commission" aria-selected="false"><i class="fas fa-coins me-1"></i>Commission</button></li>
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
                <div class="row g-3 align-items-center">
                    <label class="col-md-2 col-form-label" for="pdName">Project Name:</label>
                    <div class="col-md-4">
                        <input type="hidden" name="total_units" id="totalUnits" value="<?= esc($project['total_units'] ?? '') ?>">
                        <input type="text" name="project_name" id="pdName" class="form-control" placeholder="Enter project name" value="<?= esc($project['project_name'] ?? '') ?>" required>
                    </div>
                    <label class="col-md-2 col-form-label" for="pdSize">Total Layout Area:</label>
                    <div class="col-md-4">
                        <div class="input-group">
                            <input type="number" name="project_size" id="pdSize" step="0.01" class="form-control" placeholder="Enter layout area" value="<?= esc($project['project_size'] ?? '') ?>" required>
                            <select name="project_size_unit" class="form-select" style="max-width: 110px;">
                                <?php foreach (['Sq. Meters' => 'Sq.M', 'Sq. Feet' => 'Sq.F', 'Sq. Yards' => 'Sq.Yd', 'Acres' => 'Acre'] as $unit => $label): ?>
                                <option value="<?= esc($unit) ?>" <?= ($project['project_size_unit'] ?? 'Sq. Yards') === $unit ? 'selected' : '' ?>><?= esc($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <label class="col-md-2 col-form-label align-self-start" for="description">Description:</label>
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
                        <textarea name="description" id="description" class="form-control" rows="2" placeholder="Enter description"><?= esc($descText) ?></textarea>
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
                    <label class="col-md-2 col-form-label" for="pdAccess">Access:</label>
                    <div class="col-md-4">
                        <?php $am = $project['access_mode'] ?? 'all'; ?>
                        <select name="access_mode" id="pdAccess" class="form-select">
                            <option value="all" <?= $am === 'all' ? 'selected' : '' ?>>Open to all members</option>
                            <option value="selected" <?= $am === 'selected' ? 'selected' : '' ?>>Selected members only</option>
                        </select>
                    </div>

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

                    <label class="col-md-2 col-form-label align-self-start" for="imgUpload">Project Images:</label>
                    <div class="col-md-4">
                        <input type="file" name="project_images_upload[]" id="imgUpload" class="form-control" multiple accept="image/*">
                        
                        <?php 
                        $imgs = $project['project_images'] ?? [];
                        if (is_string($imgs)) $imgs = json_decode($imgs, true) ?? [];
                        if (!empty($imgs)): ?>
                            <div class="mt-3">
                                <p class="fw-bold mb-2 small">Existing Images:</p>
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
                            </div>
                        <?php endif; ?>
                        <div id="newImagePreview" class="mt-3 d-flex flex-wrap gap-2"></div>
                    </div>
                    <label class="col-md-2 col-form-label align-self-start" for="pdMap">3D Map / Embed:</label>
                    <div class="col-md-4"><textarea name="map" id="pdMap" class="form-control" rows="3" placeholder="&lt;iframe&gt; embed code..."><?= $project['map'] ?? '' ?></textarea></div>

                </div>
            </div>

            </div>
            <div class="tab-pane fade" id="pt-inventory" role="tabpanel" aria-labelledby="pt-inventory-tab">
            <!-- PLOTS & HOUSES: created with the project on the final Save (ProjectController 3d). -->
            <?php
                $oldRuns = is_array($oldPost) ? (array) ($oldPost['run_numbers'] ?? []) : [];
                $runRows = $oldRuns !== [] ? array_keys($oldRuns) : [0];
                $runVal  = static fn (string $f, $i) => is_array($oldPost) ? (string) (($oldPost[$f] ?? [])[$i] ?? '') : '';
                $invStats = $isEdit ? (new \App\Models\ProjectPlotModel())->statsForProject((int) $projectId) : null;
            ?>
            <div class="card mb-4 border-light-subtle shadow-sm" id="plotRunsCard">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-1">
                        <h6 class="text-primary fw-bold mb-0"><i class="fas fa-th me-2"></i>PLOTS &amp; HOUSES</h6>
                        <button type="button" class="btn btn-sm btn-primary" id="addRunBtn"><i class="fas fa-plus me-1"></i>Add Row</button>
                    </div>
                    <?php if ($invStats && $invStats['total_plots'] > 0): ?>
                        <div class="alert alert-light border small py-2 mb-3">
                            This project already has <strong><?= (int) $invStats['total_plots'] ?></strong> plot(s)
                            (<?php $bits = []; foreach ($invStats['by_status'] as $st => $v) { if ($v['plots'] > 0) { $bits[] = $v['plots'] . ' ' . $st; } } echo esc(implode(', ', $bits)); ?>).
                            New plots and houses will be added to this list.
                            <?= view('partials/inventory_groups', ['groups' => (new \App\Models\ProjectPlotModel())->inventoryGroups((int) $projectId)]) ?>
                        </div>
                    <?php endif; ?>
                    <p class="small text-muted mt-2">Enter the plot or house numbers, for example: <strong>1, 4, 2, 6, 7</strong>. Enter their size. Use a new row for a different size or type. The count is automatic.</p>
                    <div id="inventoryGroupSummary" class="alert alert-light border small" aria-live="polite"></div>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-2" id="plotRunsTable">
                            <thead class="table-light">
                                <tr>
                                    <th style="min-width:80px;">Block</th>
                                    <th style="min-width:220px;">Plot / House Nos.</th>
                                    <th style="min-width:75px;">Count</th>
                                    <th style="min-width:130px;">Size (sq. yd)</th>
                                    <th style="min-width:170px;">Type</th>
                                    <th style="min-width:110px;">Facing</th>
                                    <th style="min-width:110px;">PLC</th>
                                    <th style="min-width:90px;">Corner</th>
                                    <th style="min-width:110px;">Khasra No.</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($runRows as $ri): ?>
                                <tr class="run-row">
                                    <td><input type="text" name="run_block[]" class="form-control form-control-sm" maxlength="20" placeholder="A" value="<?= esc($runVal('run_block', $ri)) ?>"></td>
                                    <td><input type="text" name="run_numbers[]" class="form-control form-control-sm" placeholder="1, 4, 2, 6, 7" aria-label="Plot or house numbers" value="<?= esc($runVal('run_numbers', $ri)) ?>"><div class="small text-danger run-error" aria-live="polite"></div></td>
                                    <td><input type="number" name="run_count[]" class="form-control form-control-sm bg-light" readonly tabindex="-1" aria-label="Number of plots or houses" value="0"></td>
                                    <td><input type="number" name="run_sizes[]" class="form-control form-control-sm run-sizes" min="0.01" step="0.01" placeholder="100" value="<?= esc($runVal('run_sizes', $ri)) ?>"></td>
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
                                    <td>
                                        <select name="run_plc[]" class="form-select form-select-sm">
                                            <?php foreach (['none' => 'None', 'single' => 'Single', 'double' => 'Double'] as $pv => $pl): ?>
                                            <option value="<?= $pv ?>" <?= $runVal('run_plc', $ri) === $pv ? 'selected' : '' ?>><?= $pl ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td><select name="run_corner[]" class="form-select form-select-sm"><option value="0">No</option><option value="1" <?= $runVal('run_corner', $ri) === '1' ? 'selected' : '' ?>>Yes</option></select></td>
                                    <td><input type="text" name="run_khasra[]" class="form-control form-control-sm" maxlength="100" value="<?= esc($runVal('run_khasra', $ri)) ?>"></td>
                                    <td><button type="button" class="btn btn-sm btn-outline-danger run-del" title="Remove this run"><i class="fas fa-trash-alt"></i></button></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="row g-3 align-items-center mt-1">
                        <label class="col-md-2 col-form-label fw-semibold" for="plotsCsv">Fill from CSV:</label>
                        <div class="col-md-6">
                            <input type="file" id="plotsCsv" class="form-control" accept=".csv" aria-describedby="csvReviewMessage">
                        </div>
                        <div class="col-md-4 small">
                            <a href="<?= site_url('projectplots/template?review=1') ?>"><i class="fas fa-file-download me-1"></i>Download the CSV template</a>
                        </div>
                    </div>
                    <p class="small text-muted mt-2 mb-1">Upload → check the rows above → save the project. Existing rows stay. Nothing is saved until you save the project.</p>
                    <p class="small text-muted mb-1">Use one property per CSV row. Type: plot or shop. For houses: house or bld, plus the house_type name already added below.</p>
                    <div id="csvReviewMessage" class="small" role="status" aria-live="polite"></div>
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
                                    <th style="min-width:180px;">Rental ROI note</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="houseInvContainer">
                                <?php foreach ($hInv as $hi => $h): ?>
                                <tr>
                                    <td><input type="text" name="house_name[]" class="form-control form-control-sm hinv-name" maxlength="120" placeholder="e.g. 2 BHK Villa" value="<?= esc($h['name'] ?? '', 'attr') ?>"></td>
                                    <td><input type="number" name="house_size[]" class="form-control form-control-sm hinv-size" min="1" step="0.01" value="<?= esc($h['size_value'] ?? '', 'attr') ?>"></td>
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

            </div>
            <div class="tab-pane fade" id="pt-price" role="tabpanel" aria-labelledby="pt-price-tab">
            <!-- SECTION 2: FINANCIAL SETTINGS -->
            <div class="card mb-4 border-warning-subtle bg-warning-subtle bg-opacity-10">
                <div class="card-body">
                    <h6 class="text-warning-emphasis fw-bold mb-3"><i class="fas fa-wallet me-2"></i>FINANCIAL SETTINGS</h6>
                    <div class="row g-3">
                        <div class="col-12" id="basePriceCol">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Basic selling price (BSP) per <span class="size-unit-label">Sq. Yard</span> (₹)</label>
                                    <input type="number" name="list_unit_price" id="bspInput" class="form-control" step="0.01" min="0" value="<?= esc($project['list_unit_price'] ?? '') ?>" placeholder="e.g. 20950">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Inaugural discount per <span class="size-unit-label">Sq. Yard</span> (₹)</label>
                                    <input type="number" name="launch_discount_per_unit" id="discInput" class="form-control" step="0.01" min="0" value="<?= esc(($project['launch_discount_per_unit'] ?? 0) > 0 ? $project['launch_discount_per_unit'] : '') ?>" placeholder="e.g. 5000">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Offered price per <span class="size-unit-label">Sq. Yard</span> (₹) <span class="text-muted fw-normal">&mdash; base price</span></label>
                                    <input type="number" name="unit_base_price" id="offeredInput" class="form-control" step="0.01" value="<?= esc($project['unit_base_price'] ?? '') ?>" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PRICE STEPS BY AREA SOLD (plots) -->
            <div class="card mb-4 border-light-subtle shadow-sm" id="slabCard">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="fas fa-stairs me-2"></i>PRICE STEPS BY AREA SOLD</h6>
                    <input type="hidden" name="slab_present" value="1">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm align-middle bg-white mb-2">
                            <thead class="table-light">
                                <tr>
                                    <th>After total sold (Sq. Yd)</th>
                                    <th>Price change per Sq. Yd (&#8377;, &minus; to decrease)</th>
                                    <th>New price per Sq. Yd (&#8377;)</th>
                                    <th style="width:44px;"></th>
                                </tr>
                            </thead>
                            <tbody id="slabBody">
                                <?php foreach (($priceSlabs ?? []) as $s): ?>
                                <tr>
                                    <td><input type="number" name="slab_after[]" class="form-control form-control-sm sl-after" min="1" step="any" value="<?= esc(is_numeric($s['after_sqyd']) ? (float) $s['after_sqyd'] : $s['after_sqyd'], 'attr') ?>"></td>
                                    <td><input type="number" name="slab_change[]" class="form-control form-control-sm sl-change" step="any" value="<?= esc(is_numeric($s['change_per_sqyd']) ? (float) $s['change_per_sqyd'] : $s['change_per_sqyd'], 'attr') ?>"></td>
                                    <td><input type="text" class="form-control form-control-sm bg-light sl-rate" readonly tabindex="-1"></td>
                                    <td><button type="button" class="btn btn-sm btn-outline-danger sl-del" aria-label="Remove step"><i class="fas fa-trash"></i></button></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="addSlab"><i class="fas fa-plus me-1"></i>Add price step</button>
                </div>
            </div>

            <!-- ADDITIONAL CHARGES (plots and houses) -->
            <div class="card mb-4 border-info-subtle bg-info-subtle bg-opacity-10" id="chargesCard">
                <div class="card-body">
                    <h6 class="text-info-emphasis fw-bold mb-1"><i class="fas fa-receipt me-2"></i>ADDITIONAL CHARGES (paid at registry)</h6>
                    <?php $newProj = empty($project['id']); ?>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">EDC per <span class="size-unit-label">Sq. Yard</span> (₹)</label>
                            <input type="number" name="edc_per_sqyd" class="form-control" step="0.01" min="0" value="<?= esc($newProj ? '100' : ($project['edc_per_sqyd'] ?? 0)) ?>">
                            <div class="form-text" id="edcPreview"></div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Maintenance charge (₹)</label>
                            <input type="number" name="maintenance_amount" class="form-control" step="0.01" min="0" value="<?= esc($newProj ? '20000' : ($project['maintenance_amount'] ?? 0)) ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Maintenance period (years)</label>
                            <input type="text" name="maintenance_label" class="form-control" maxlength="60" value="<?= esc($newProj ? '2' : ($project['maintenance_label'] ?? '')) ?>" placeholder="e.g. 2">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">PLC &mdash; single (%)</label>
                            <input type="number" name="plc_single_percent" class="form-control" step="0.01" min="0" max="100" value="<?= esc($newProj ? '10' : ($project['plc_single_percent'] ?? 0)) ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">PLC &mdash; double (%)</label>
                            <input type="number" name="plc_double_percent" class="form-control" step="0.01" min="0" max="100" value="<?= esc($newProj ? '15' : ($project['plc_double_percent'] ?? 0)) ?>">
                        </div>
                    </div>
                </div>
            </div>

            <!-- HOUSE TYPES (housing projects) -->
            <div class="card mb-4 border-success-subtle bg-success-subtle bg-opacity-10" id="houseTypesCard" hidden>
                <div class="card-header d-flex justify-content-between align-items-center bg-transparent border-0 pt-3">
                    <div>
                        <h6 class="mb-0 text-success-emphasis fw-bold"><i class="fas fa-house me-2"></i>HOUSE TYPES</h6>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm align-middle bg-white shadow-sm">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:110px;">Size (Sq. Yd)</th>
                                    <th>Plot Cost (&#8377;)</th>
                                    <th>Building Cost (&#8377;)</th>
                                    <th style="white-space:nowrap;min-width:190px;">GST on construction (%)</th>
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
                                    <td><input type="text" class="form-control form-control-sm h-total bg-light" readonly></td>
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
                                        <summary class="px-3 py-2 small fw-semibold text-success-emphasis" style="cursor:pointer;"><i class="fas fa-calculator me-1"></i><span class="h-sum-text">Cost breakdown</span> <span class="text-muted fw-normal">&mdash; click to open</span></summary>
                                        <div class="p-3">
                                        <div class="row g-2 small mb-2 pb-2 border-bottom">
                                            <div class="col-md-12 fw-semibold text-success-emphasis">Cost breakdown <span class="text-muted fw-normal">(defaults follow the company's plot &amp; construction summary sheet)</span></div>
                                            <div class="col-md-3"><label class="form-label mb-0">Plot cost</label>
                                                <select name="house_plot_mode[]" class="form-select form-select-sm h-pmode">
                                                    <option value="rate" <?= ($h['plot_cost_mode'] ?? 'fixed') === 'rate' ? 'selected' : '' ?>>Plot size &times; rate per sq.yd</option>
                                                    <option value="fixed" <?= ($h['plot_cost_mode'] ?? 'fixed') !== 'rate' ? 'selected' : '' ?>>Fixed amount</option>
                                                </select></div>
                                            <div class="col-md-2"><label class="form-label mb-0">Plot rate / sq.yd (&#8377;)</label>
                                                <input type="number" name="house_plot_rate[]" class="form-control form-control-sm h-prate" min="0" step="any" value="<?= esc($h['plot_rate'] ?? '', 'attr') ?>"
                                                       data-auto="<?= (empty($h['plot_rate']) || abs((float) $h['plot_rate'] - (float) ($project['unit_base_price'] ?? 0)) < 0.005) ? '1' : '0' ?>"></div>
                                            <div class="col-md-3"><label class="form-label mb-0">Construction cost</label>
                                                <select name="house_build_mode[]" class="form-select form-select-sm h-bmode">
                                                    <option value="per_sqft" <?= ($h['building_cost_mode'] ?? 'fixed') === 'per_sqft' ? 'selected' : '' ?>>Built-up area (sq.ft) &times; rate &mdash; grows with size</option>
                                                    <option value="fixed" <?= ($h['building_cost_mode'] ?? 'fixed') !== 'per_sqft' ? 'selected' : '' ?>>Fixed amount</option>
                                                </select></div>
                                            <div class="col-md-2"><label class="form-label mb-0">Rate / sq.ft (&#8377;)</label>
                                                <input type="number" name="house_build_rate[]" class="form-control form-control-sm h-brate" min="0" step="any" value="<?= esc($h['construction_rate'] ?? '', 'attr') ?>"></div>
                                            <div class="col-md-2"><label class="form-label mb-0">Built-up (sq.ft)</label>
                                                <input type="number" name="house_build_sqft[]" class="form-control form-control-sm h-bsqft" min="0" step="0.01" value="<?= esc($h['construction_sqft'] ?? '', 'attr') ?>"
                                                       data-auto="<?= (empty($h['construction_sqft']) || abs((float) $h['construction_sqft'] - (float) ($h['size_value'] ?? 0) * 18.6) < 0.01) ? '1' : '0' ?>"></div>
                                            <div class="col-md-5"><label class="form-label mb-0">Cost note shown to the buyer</label>
                                                <input type="text" name="house_cost_note[]" class="form-control form-control-sm h-note" maxlength="120" placeholder="e.g. Construction rate + GST" value="<?= esc(($h['cost_note'] ?? '') !== '' ? $h['cost_note'] : 'Construction rate + GST', 'attr') ?>"
                                                       data-auto="<?= preg_match('/^(Construction rate \+ ([\d.]+% )?GST)?$/', (string) ($h['cost_note'] ?? '')) ? '1' : '0' ?>"></div>
                                            <div class="col-md-2"><label class="form-label mb-0">Rent / unit / month: min (&#8377;)</label>
                                                <input type="number" name="house_rent_min[]" class="form-control form-control-sm" min="0" step="1" value="<?= esc($h['rent_min'] ?? '', 'attr') ?>"></div>
                                            <div class="col-md-2"><label class="form-label mb-0">Rent / unit / month: max (&#8377;)</label>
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

            </div>
            <div class="tab-pane fade" id="pt-commission" role="tabpanel" aria-labelledby="pt-commission-tab">
            <div class="card mb-4 border-light-subtle shadow-sm">
                <div class="card-body p-4">
                    <h6 class="text-primary fw-bold mb-3"><i class="fas fa-coins me-2"></i>COMMISSION</h6>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Shared % (project base)</label>
                            <input type="number" name="project_base_percent" class="form-control" step="0.01" value="<?= esc($project['project_base_percent'] ?? '0') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Min Withdrawal (₹)</label>
                            <input type="number" name="min_withdrawal_value" class="form-control" value="<?= esc($project['min_withdrawal_value'] ?? '500') ?>" required>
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
.pd-form .col-form-label { font-weight: 600; color: #374151; font-size: .9rem; padding-top: 0; padding-bottom: 0; }
.pd-form .form-control, .pd-form .form-select { background-color: #f6f7f9; border-color: #e3e6eb; }
.pd-form .form-control:focus, .pd-form .form-select:focus { background-color: #fff; }
.pd-type .dropdown-item { cursor: pointer; padding: 8px 10px; }
.pd-type .dropdown-item:active { background: #fdeee9; color: inherit; }
</style>
<script src="<?= base_url('assets/js/inventory-csv.js') ?>"></script>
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
    if (cancelBtn) cancelBtn.addEventListener('click', function () {
        if (!confirm('Discard everything entered in this form?')) return;
        try { localStorage.removeItem(draftKey); sessionStorage.setItem(draftKey + '_cancelled', '1'); } catch (e) {}
        location.replace('<?= site_url($isEdit ? 'projects/update/' . (int) $projectId : 'projects/create') ?>');
    });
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
            while (slabB.rows.length < (data.fields['slab_after[]'] || []).length) addSlabRow();
        }
        const seen = {};
        draftFields().forEach(el => {
            const vals = data.fields[el.name]; if (!vals) return;
            const v = vals[seen[el.name] = (seen[el.name] ?? -1) + 1];
            if (v === undefined || el.disabled) return;
            if (el.type === 'checkbox' || el.type === 'radio') el.checked = !!v; else el.value = v;
        });
        // let the page's own listeners (type dropdown, price calculators) catch up with the restored values
        projForm.querySelectorAll('.pd-type-opt, #bspInput, #discInput').forEach(el => el.dispatchEvent(new Event(el.type === 'checkbox' ? 'change' : 'input', { bubbles: true })));
        if (typeof syncHouseSizes === 'function') { syncHouseSizes(); houseComputeAll(); }
        if (typeof slabRates === 'function') slabRates();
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
        ['houseTypesCard', 'houseInvCard'].forEach(id => {
            const card = document.getElementById(id);
            if (card) {
                card.hidden = !housing;
                card.querySelectorAll('input, button').forEach(f => { f.disabled = !housing; });
            }
        });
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
            const parts = input.value.trim().split(/[,\s]+/).filter(Boolean);
            const valid = parts.every(n => /^\d+$/.test(n) && Number(n) >= 1 && Number(n) <= 999999999);
            const numbers = valid ? parts.map(Number) : [];
            const blockKey = row.querySelector('[name="run_block[]"]').value.trim().toLowerCase();
            let error = !valid ? 'Use numbers separated by commas.' : parts.length > 2000 ? 'Use up to 2,000 numbers per row.' : '';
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
        csvInput.addEventListener('change', async () => {
            const file = csvInput.files[0];
            if (!file) return;
            csvLoading = true; csvInput.disabled = true;
            csvMessage.className = 'small text-muted';
            csvMessage.textContent = 'Checking the CSV…';
            try {
                if (!/\.csv$/i.test(file.name) || file.size > 2 * 1024 * 1024) throw new Error('Choose a CSV file smaller than 2 MB.');
                const text = await file.text();
                syncRunHouses();
                const existing = [...savedInventoryNumbers];
                runBody.querySelectorAll('.run-row').forEach(row => {
                    const input = row.querySelector('[name="run_numbers[]"]');
                    if (!input.checkValidity()) throw new Error('Fix the marked plot numbers in the table first.');
                    const block = row.querySelector('[name="run_block[]"]').value.trim();
                    input.value.split(/[,\s]+/).filter(Boolean).forEach(n => existing.push(block ? block + '-' + Number(n) : String(Number(n))));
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
                    const values = {run_block: g.block, run_numbers: g.numbers.join(', '), run_count: g.numbers.length, run_sizes: g.size, run_type: g.type, run_facing: g.facing, run_plc: g.plc, run_corner: g.corner, run_khasra: g.khasra};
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
        const rows = [...slabBody.querySelectorAll('tr')];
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
        const tr = document.createElement('tr');
        tr.innerHTML = `<td><input type="number" name="slab_after[]" class="form-control form-control-sm sl-after" min="1" step="any" placeholder="e.g. 10000"></td>
            <td><input type="number" name="slab_change[]" class="form-control form-control-sm sl-change" step="any" placeholder="e.g. 500 or -500"></td>
            <td><input type="text" class="form-control form-control-sm bg-light sl-rate" readonly tabindex="-1"></td>
            <td><button type="button" class="btn btn-sm btn-outline-danger sl-del" aria-label="Remove step"><i class="fas fa-trash"></i></button></td>`;
        slabBody.appendChild(tr);
        return tr;
    }
    if (slabBody) {
        document.getElementById('addSlab').addEventListener('click', () => { addSlabRow().querySelector('.sl-after').focus(); });
        slabBody.addEventListener('click', e => { const b = e.target.closest('.sl-del'); if (b) { b.closest('tr').remove(); slabRates(); } });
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
            sumEl.textContent = 'Plot ' + (size || 0) + ' sq.yd' + (pRate ? ' \u00d7 ' + m2(num(pr)) : '') + ' = ' + m2(num(plot)) +
                '  +  Construction ' + (bRate ? num(d.querySelector('.h-bsqft')) + ' sq.ft \u00d7 ' + m2(num(d.querySelector('.h-brate'))) + (gst ? ' + ' + gst + '% GST' : '') + ' = ' : '') + m2(num(build)) +
                '  =  ' + m2(num(plot) + num(build));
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
    setTimeout(() => { syncOffered(); syncHouseSizes(); houseComputeAll(); }, 0);
    const addHouse = document.getElementById('addHouseRow');
    if (addHouse) addHouse.onclick = () => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><input type="hidden" name="house_id[]" value="0">
                <input type="number" class="form-control form-control-sm bg-light h-size" readonly tabindex="-1"></td>
            <td><input type="number" name="house_plot_cost[]" class="form-control form-control-sm h-plot" min="0" step="1"></td>
            <td><input type="number" name="house_build_cost[]" class="form-control form-control-sm h-build" min="0" step="1"></td>
            <td><input type="number" name="house_gst[]" class="form-control form-control-sm h-gst" min="0" max="100" step="any" placeholder="GST %"></td>
            <td><input type="text" class="form-control form-control-sm h-total bg-light" readonly></td>`;
        houseContainer.appendChild(tr);
        const dr = document.createElement('tr');
        dr.className = 'h-detail';
        const baseRateEl = document.getElementById('offeredInput');
        const defPlotRate = (baseRateEl && parseFloat(baseRateEl.value) > 0) ? baseRateEl.value : '';
        dr.innerHTML = `<td colspan="5" class="bg-light p-0"><details class="h-details">
        <summary class="px-3 py-2 small fw-semibold text-success-emphasis" style="cursor:pointer;"><i class="fas fa-calculator me-1"></i><span class="h-sum-text">Cost breakdown</span></summary><div class="p-3">
        <div class="row g-2 small mb-2 pb-2 border-bottom">
            <div class="col-md-12 fw-semibold text-success-emphasis">Cost breakdown <span class="text-muted fw-normal">(defaults follow the company's plot &amp; construction summary sheet)</span></div>
            <div class="col-md-3"><label class="form-label mb-0">Plot cost</label>
                <select name="house_plot_mode[]" class="form-select form-select-sm h-pmode"><option value="rate" selected>Plot size &times; rate per sq.yd</option><option value="fixed">Fixed amount</option></select></div>
            <div class="col-md-2"><label class="form-label mb-0">Plot rate / sq.yd (&#8377;)</label>
                <input type="number" name="house_plot_rate[]" class="form-control form-control-sm h-prate" min="0" step="any" value="${defPlotRate}" data-auto="1"></div>
            <div class="col-md-3"><label class="form-label mb-0">Construction cost</label>
                <select name="house_build_mode[]" class="form-select form-select-sm h-bmode"><option value="per_sqft" selected>Built-up area (sq.ft) &times; rate &mdash; grows with size</option><option value="fixed">Fixed amount</option></select></div>
            <div class="col-md-2"><label class="form-label mb-0">Rate / sq.ft (&#8377;)</label>
                <input type="number" name="house_build_rate[]" class="form-control form-control-sm h-brate" min="0" step="any" value="2100"></div>
            <div class="col-md-2"><label class="form-label mb-0">Built-up (sq.ft)</label>
                <input type="number" name="house_build_sqft[]" class="form-control form-control-sm h-bsqft" min="0" step="0.01" data-auto="1"></div>
            <div class="col-md-5"><label class="form-label mb-0">Cost note shown to the buyer</label>
                <input type="text" name="house_cost_note[]" class="form-control form-control-sm h-note" maxlength="120" placeholder="e.g. Construction rate + GST" value="Construction rate + GST" data-auto="1"></div>
            <div class="col-md-2"><label class="form-label mb-0">Rent / unit / month: min (&#8377;)</label>
                <input type="number" name="house_rent_min[]" class="form-control form-control-sm" min="0" step="1"></div>
            <div class="col-md-2"><label class="form-label mb-0">Rent / unit / month: max (&#8377;)</label>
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
            <td><input type="number" name="house_size[]" class="form-control form-control-sm hinv-size" min="1" step="0.01"></td>
            <td><input type="hidden" name="house_plan_existing[]" value=""><input type="file" name="house_plan[]" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp,image/gif"></td>
            <td><input type="text" name="house_unit_config[]" class="form-control form-control-sm" maxlength="255" placeholder="e.g. 8 RK units"></td>
            <td><input type="text" name="house_area[]" class="form-control form-control-sm" maxlength="255" placeholder="e.g. GF 900 + 1F 960 sq.ft"></td>
            <td><input type="text" name="house_dims[]" class="form-control form-control-sm" maxlength="60" placeholder="e.g. 20' x 45'"></td>
            <td><input type="number" name="house_rental_units[]" class="form-control form-control-sm" min="0" step="1"></td>
            <td><input type="text" name="house_roi_note[]" class="form-control form-control-sm" maxlength="255"></td>
            <td><button type="button" class="btn btn-sm btn-outline-danger remove-house" title="Remove this house type"><i class="fas fa-trash-alt"></i></button></td>`;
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
</script>
