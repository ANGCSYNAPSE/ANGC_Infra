<?php
$isEdit = isset($project);
$projectId = $project['id'] ?? null;
$oldPost = session()->get('_ci_old_input')['post'] ?? null;
$project = array_replace($project ?? [], is_array($oldPost) ? $oldPost : []);
if (is_array($oldPost)) {
    $khasras = [];
    foreach ((array) ($oldPost['khasra_no'] ?? []) as $i => $no) {
        $khasras[] = ['khasra_no' => $no, 'total_units' => $oldPost['khasra_units'][$i] ?? 0, 'units_sold' => $oldPost['khasra_sold'][$i] ?? 0];
    }
    $tiers = [];
    foreach ((array) ($oldPost['tier_start'] ?? []) as $i => $start) {
        $tiers[] = ['start_unit' => $start, 'end_unit' => $oldPost['tier_end'][$i] ?? '', 'increase_value' => $oldPost['tier_value'][$i] ?? '', 'increase_step' => $oldPost['tier_step'][$i] ?? ''];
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
            
            <!-- SECTION 1: BASIC INFO -->
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Project Name</label>
                    <input type="hidden" name="total_units" id="totalUnits" value="<?= esc($project['total_units'] ?? '') ?>">
                    <input type="text" name="project_name" class="form-control shadow-sm" value="<?= esc($project['project_name'] ?? '') ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Total Layout Area</label>
                    <div class="input-group">
                        <input type="number" name="project_size" step="0.01" class="form-control" value="<?= esc($project['project_size'] ?? '') ?>" required>
                        <select name="project_size_unit" class="form-select" style="max-width: 110px;">
                            <?php foreach (['Sq. Meters' => 'Sq.M', 'Sq. Feet' => 'Sq.F', 'Sq. Yards' => 'Sq.Yd', 'Acres' => 'Acre'] as $unit => $label): ?>
                            <option value="<?= esc($unit) ?>" <?= ($project['project_size_unit'] ?? 'Sq. Yards') === $unit ? 'selected' : '' ?>><?= esc($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Access</label>
                    <select name="access_mode" class="form-select shadow-sm">
                        <?php $am = $project['access_mode'] ?? 'all'; ?>
                        <option value="all" <?= $am === 'all' ? 'selected' : '' ?>>Open to all members</option>
                        <option value="selected" <?= $am === 'selected' ? 'selected' : '' ?>>Selected members only</option>
                    </select>
                </div>
                <div class="col-md-5">
                    <?php
                        // NULL while the type may still be changed; otherwise the
                        // reason it may not. Only ever set on the edit screen.
                        $typeLocked = !empty($typeLock);
                        $currentType = $project['project_type'] ?? 'plot';
                    ?>
                    <?php
                        $hasPlot    = in_array($currentType, ['plot', 'both'], true);
                        $hasHousing = in_array($currentType, ['housing', 'both'], true);
                    ?>
                    <label class="form-label fw-semibold">Project Type <span class="text-muted fw-normal">(tick one or both)</span></label>
                    <input type="hidden" name="types_present" value="1">
                    <input type="hidden" id="projectType" data-current="<?= esc($currentType) ?>">
                    <div class="d-flex flex-column gap-2">
                        <label class="form-check d-flex align-items-start gap-2 border rounded-3 p-2 ps-3 bg-white shadow-sm mb-0">
                            <input class="form-check-input mt-1 ms-0" type="checkbox" name="type_plot" id="typePlot" value="1" <?= $hasPlot ? 'checked' : '' ?> <?= $typeLocked ? 'disabled' : '' ?>>
                            <span><strong>Plot</strong><br><small class="text-muted">Named plots on a layout map, sold at the project's per-sq.yd rate.</small></span>
                        </label>
                        <label class="form-check d-flex align-items-start gap-2 border rounded-3 p-2 ps-3 bg-white shadow-sm mb-0">
                            <input class="form-check-input mt-1 ms-0" type="checkbox" name="type_housing" id="typeHousing" value="1" <?= $hasHousing ? 'checked' : '' ?> <?= $typeLocked ? 'disabled' : '' ?>>
                            <span><strong>Housing</strong><br><small class="text-muted">Built houses with floor plans, priced as plot cost + building cost.</small></span>
                        </label>
                    </div>
                    <?php if ($typeLocked): ?>
                        <div class="form-text text-warning-emphasis">
                            <i class="fas fa-lock me-1"></i>Locked — <?= esc($typeLock) ?>.
                            Switching now would strand what is already committed.
                        </div>
                    <?php else: ?>
                        <div class="form-text" id="housingTypeHelp" hidden>
                            <strong>Housing</strong>: define the house types below (size, plot cost, building cost, floor plan), then add the houses under Plot Inventory.
                        </div>
                        <div class="form-text" id="plotTypeHelp">
                            <strong>Plot</strong>: needs inventory (Plot Inventory &rarr; import a layout map or CSV) before anything can be bought.
                            Tick both to sell plots and houses from one project. Choose carefully — this is locked once the project has payments or plots.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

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
                                    <div class="form-text">Optional list price before the inaugural discount.</div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Inaugural discount per <span class="size-unit-label">Sq. Yard</span> (₹)</label>
                                    <input type="number" name="launch_discount_per_unit" id="discInput" class="form-control" step="0.01" min="0" value="<?= esc(($project['launch_discount_per_unit'] ?? 0) > 0 ? $project['launch_discount_per_unit'] : '') ?>" placeholder="e.g. 5000">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Offered price per <span class="size-unit-label">Sq. Yard</span> (₹) <span class="text-muted fw-normal">&mdash; base price</span></label>
                                    <input type="number" name="unit_base_price" id="offeredInput" class="form-control" step="0.01" value="<?= esc($project['unit_base_price'] ?? '') ?>" required>
                                    <div class="form-text" id="offeredHelp">Plot price = this rate &times; the plot's size. House types use it as their plot rate.</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Shared % (project base)</label>
                            <input type="number" name="project_base_percent" class="form-control" step="0.01" value="<?= esc($project['project_base_percent'] ?? '0') ?>" required>
                            <div class="form-text">Leave 0 if commission comes only from the rank ladder.</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Min Withdrawal (₹)</label>
                            <input type="number" name="min_withdrawal_value" class="form-control" value="<?= esc($project['min_withdrawal_value'] ?? '500') ?>" required>
                        </div>
                    </div>
                    <?php if (!empty($project['id'])): ?>
                        <!-- The token/booking amount (what "full" and "90-day" plans
                             charge today), instalment brackets, EMI terms etc. all
                             live in Payment Plans, per project — not here, and not
                             duplicated here. Changing money there creates a new
                             version and keeps the old one readable, because past
                             purchases were made under it; a second, unversioned
                             copy of "the token amount" on this screen would fight
                             that system instead of feeding it. -->
                        <div class="mt-3">
                            <a href="<?= site_url('settings/paymentplans?project=' . (int) $project['id']) ?>" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-sliders-h me-1"></i> Manage Payment Plans &amp; Token Amount
                            </a>
                            <small class="text-muted d-block mt-1">Set the initial/token payment, instalment brackets and EMI terms for this project here.</small>
                        </div>
                    <?php else: ?>
                        <div class="mt-3 small text-muted">
                            <i class="fas fa-sliders-h me-1"></i>
                            Token amount, instalments and EMI terms are set per project under
                            <strong>Settings &rarr; Payment Plans</strong> &mdash; available once this project is saved.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- ADDITIONAL CHARGES (plots and houses) -->
            <div class="card mb-4 border-info-subtle bg-info-subtle bg-opacity-10" id="chargesCard">
                <div class="card-body">
                    <h6 class="text-info-emphasis fw-bold mb-1"><i class="fas fa-receipt me-2"></i>ADDITIONAL CHARGES (paid at registry)</h6>
                    <small class="text-muted d-block mb-3">Apply to plots <strong>and</strong> houses. Shown to the buyer with the price and in every payment plan, payable at registry (outside the online payment stages).
                        Enter EDC <strong>per sq.yd</strong> (not the total) &mdash; the preview below shows what a 100 sq.yd plot pays.
                        Sheet example for a 100 sq.yd plot: EDC &#8377;100/sq.yd = &#8377;10,000, maintenance &#8377;20,000 for 2 years, PLC 10% (single) or 15% (double).</small>
                    <?php $newProj = empty($project['id']); ?>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">EDC per <span class="size-unit-label">Sq. Yard</span> (₹)</label>
                            <input type="number" name="edc_per_sqyd" class="form-control" step="0.01" min="0" value="<?= esc($newProj ? '100' : ($project['edc_per_sqyd'] ?? 0)) ?>">
                            <div class="form-text" id="edcPreview">External Development Charges &times; plot size.</div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Maintenance charge (₹)</label>
                            <input type="number" name="maintenance_amount" class="form-control" step="0.01" min="0" value="<?= esc($newProj ? '20000' : ($project['maintenance_amount'] ?? 0)) ?>">
                            <div class="form-text">Fixed amount per plot.</div>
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
                        <div class="col-12 small text-muted">Preferential Location Charges are a % of the plot's basic cost (for a house, of its plot land cost) and apply to plots marked <em>single</em> or <em>double</em> PLC in Plot Inventory.</div>
                    </div>
                </div>
            </div>

            <!-- PLOT PAYMENT PLAN -->
            <div class="card mb-4 border-info-subtle bg-info-subtle bg-opacity-10" id="plotPlanCard">
                <div class="card-header d-flex justify-content-between align-items-center bg-transparent border-0 pt-3">
                    <div>
                        <h6 class="mb-0 text-info-emphasis fw-bold"><i class="fas fa-calendar-check me-2"></i>PLOT PAYMENT PLAN (staged)</h6>
                        <small class="text-muted">Offer buyers a staged plan next to Part Payment, Company Instl. and the others. Each stage is a share of the <strong>basic cost</strong>; the first is paid at checkout and the rest fall due on the days shown. Shares must add up to 100%.</small>
                    </div>
                    <div class="form-check form-switch ms-3">
                        <?php $plotPlanOn = $newProj || !empty($plotStages); ?>
                        <input class="form-check-input" type="checkbox" role="switch" name="plot_staged" id="plotStaged" value="1" <?= $plotPlanOn ? 'checked' : '' ?>>
                        <label class="form-check-label small" for="plotStaged">Offer this plan</label>
                    </div>
                </div>
                <div class="card-body" id="plotPlanBody">
                    <div class="text-end mb-2"><button type="button" class="btn btn-sm btn-info text-white shadow-sm" id="addPStageRow"><i class="fas fa-plus me-1"></i> Add Stage</button></div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm align-middle bg-white shadow-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Stage</th><th style="width:110px;">Share (%)</th><th style="width:130px;">Due after (days)</th><th style="width:190px;">Timeline label</th><th style="width:50px;" class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody id="pstageContainer">
                                <?php foreach ((!empty($plotStages) ? $plotStages : \App\Services\MilestonePlanService::PLOT_DEFAULTS) as $m): ?>
                                <tr>
                                    <td><input type="text" name="pstage_label[]" class="form-control form-control-sm" maxlength="160" value="<?= esc($m['label'] ?? '', 'attr') ?>"></td>
                                    <td><input type="number" name="pstage_percent[]" class="form-control form-control-sm ps-pct" min="0" max="100" step="0.001" value="<?= esc($m['percent'] ?? '', 'attr') ?>"></td>
                                    <td><input type="number" name="pstage_days[]" class="form-control form-control-sm" min="0" step="1" value="<?= esc($m['due_days'] ?? 0, 'attr') ?>"></td>
                                    <td><input type="text" name="pstage_timeline[]" class="form-control form-control-sm" maxlength="60" value="<?= esc($m['timeline_label'] ?? '', 'attr') ?>"></td>
                                    <td class="text-center"><button type="button" class="btn btn-sm btn-danger remove-row shadow-sm"><i class="fas fa-trash-alt"></i></button></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot><tr><td class="text-end fw-semibold">Total</td><td id="pstageTotal" class="fw-bold">0</td><td colspan="3" class="small" id="pstageCheck"></td></tr></tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <!-- HOUSE TYPES (housing projects) -->
            <div class="card mb-4 border-success-subtle bg-success-subtle bg-opacity-10" id="houseTypesCard" hidden>
                <div class="card-header d-flex justify-content-between align-items-center bg-transparent border-0 pt-3">
                    <div>
                        <h6 class="mb-0 text-success-emphasis fw-bold"><i class="fas fa-house me-2"></i>HOUSE TYPES</h6>
                        <small class="text-muted">Each type has a size, a floor plan and two costs; the buyer pays <strong>plot cost + construction cost</strong>.
                            Like the company's plot &amp; construction summary: <strong>plot cost</strong> = plot size &times; rate per sq.yd (e.g. 100 sq.yd &times; &#8377;15,950 = &#8377;15,95,000) and
                            <strong>construction cost</strong> = built-up area &times; rate per sq.ft (e.g. 1,860 sq.ft &times; &#8377;2,100), so it grows with the size.
                            Either can be switched to a fixed amount in the row's <em>Cost breakdown</em>. The total is kept an exact multiple of the size in sq.yd.</small>
                    </div>
                    <button type="button" class="btn btn-sm btn-success shadow-sm" id="addHouseRow"><i class="fas fa-plus me-1"></i> Add House Type</button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm align-middle bg-white shadow-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Name / Plan</th>
                                    <th style="width:110px;">Size (Sq. Yd)</th>
                                    <th>Plot Cost (&#8377;)</th>
                                    <th>Building Cost (&#8377;)</th>
                                    <th>Total (&#8377;)</th>
                                    <th>Floor Plan</th>
                                    <th style="width:50px;" class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody id="houseContainer">
                                <?php $hRows = !empty($houseTypes) ? $houseTypes : [['id' => 0, 'name' => '', 'size_value' => '', 'plot_cost' => '', 'building_cost' => '', 'floor_plan' => '']];
                                foreach ($hRows as $h): ?>
                                <tr>
                                    <td>
                                        <input type="hidden" name="house_id[]" value="<?= (int) ($h['id'] ?? 0) ?>">
                                        <input type="hidden" name="house_plan_existing[]" value="<?= esc($h['floor_plan'] ?? '', 'attr') ?>">
                                        <input type="text" name="house_name[]" class="form-control form-control-sm" maxlength="120" placeholder="e.g. 2 BHK Villa" value="<?= esc($h['name'] ?? '', 'attr') ?>">
                                    </td>
                                    <td><input type="number" name="house_size[]" class="form-control form-control-sm h-size" min="1" step="0.01" value="<?= esc($h['size_value'] ?? '', 'attr') ?>"></td>
                                    <td><input type="number" name="house_plot_cost[]" class="form-control form-control-sm h-plot" min="0" step="1" value="<?= esc($h['plot_cost'] ?? '', 'attr') ?>"></td>
                                    <td><input type="number" name="house_build_cost[]" class="form-control form-control-sm h-build" min="0" step="1" value="<?= esc($h['building_cost'] ?? '', 'attr') ?>"></td>
                                    <td><input type="text" class="form-control form-control-sm h-total bg-light" readonly></td>
                                    <td>
                                        <?php if (!empty($h['floor_plan'])): ?>
                                            <a href="<?= base_url($h['floor_plan']) ?>" target="_blank" class="small d-block mb-1">View current plan</a>
                                        <?php endif; ?>
                                        <input type="file" name="house_plan[]" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp,image/gif">
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-danger remove-row shadow-sm"><i class="fas fa-trash-alt"></i></button>
                                    </td>
                                </tr>
                                <?php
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
                                    <td colspan="7" class="bg-light p-0">
                                      <details class="h-details">
                                        <summary class="px-3 py-2 small fw-semibold text-success-emphasis" style="cursor:pointer;"><i class="fas fa-calculator me-1"></i><span class="h-sum-text">Cost breakdown &amp; house details</span> <span class="text-muted fw-normal">&mdash; click to open</span></summary>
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
                                                       data-auto="<?= (!empty($h['plot_rate']) && abs((float) $h['plot_rate'] - (float) ($project['unit_base_price'] ?? 0)) < 0.005) ? '1' : '0' ?>"></div>
                                            <div class="col-md-3"><label class="form-label mb-0">Construction cost</label>
                                                <select name="house_build_mode[]" class="form-select form-select-sm h-bmode">
                                                    <option value="per_sqft" <?= ($h['building_cost_mode'] ?? 'fixed') === 'per_sqft' ? 'selected' : '' ?>>Built-up area (sq.ft) &times; rate &mdash; grows with size</option>
                                                    <option value="fixed" <?= ($h['building_cost_mode'] ?? 'fixed') !== 'per_sqft' ? 'selected' : '' ?>>Fixed amount</option>
                                                </select></div>
                                            <div class="col-md-2"><label class="form-label mb-0">Rate / sq.ft (&#8377;)</label>
                                                <input type="number" name="house_build_rate[]" class="form-control form-control-sm h-brate" min="0" step="any" value="<?= esc($h['construction_rate'] ?? '', 'attr') ?>"></div>
                                            <div class="col-md-2"><label class="form-label mb-0">Built-up (sq.ft)</label>
                                                <input type="number" name="house_build_sqft[]" class="form-control form-control-sm h-bsqft" min="0" step="0.01" value="<?= esc($h['construction_sqft'] ?? '', 'attr') ?>"
                                                       data-auto="<?= (!empty($h['construction_sqft']) && abs((float) $h['construction_sqft'] - (float) ($h['size_value'] ?? 0) * 18.6) < 0.01) ? '1' : '0' ?>"></div>
                                            <div class="col-md-3"><label class="form-label mb-0">GST on construction (%)</label>
                                                <input type="number" name="house_gst[]" class="form-control form-control-sm h-gst" min="0" max="100" step="any" placeholder="enter GST %" value="<?= esc($h['construction_gst_percent'] ?? '', 'attr') ?>"></div>
                                            <div class="col-md-5"><label class="form-label mb-0">Cost note shown to the buyer</label>
                                                <input type="text" name="house_cost_note[]" class="form-control form-control-sm" maxlength="120" placeholder="e.g. Construction rate + GST" value="<?= esc($h['cost_note'] ?? '', 'attr') ?>"></div>
                                        </div>
                                        <div class="row g-2 small">
                                            <div class="col-md-4"><label class="form-label mb-0">Unit configuration</label>
                                                <input type="text" name="house_unit_config[]" class="form-control form-control-sm" maxlength="255" placeholder="e.g. 8 RK units (4 on GF + 4 on 1F)" value="<?= esc($h['unit_config'] ?? '', 'attr') ?>"></div>
                                            <div class="col-md-4"><label class="form-label mb-0">Construction area</label>
                                                <input type="text" name="house_area[]" class="form-control form-control-sm" maxlength="255" placeholder="e.g. GF 900 + 1F 960 = 1860 sq.ft" value="<?= esc($h['construction_area'] ?? '', 'attr') ?>"></div>
                                            <div class="col-md-4"><label class="form-label mb-0">Plot dimensions</label>
                                                <input type="text" name="house_dims[]" class="form-control form-control-sm" maxlength="60" placeholder="e.g. 20' x 45'" value="<?= esc($h['plot_dimensions'] ?? '', 'attr') ?>"></div>
                                            <div class="col-md-2"><label class="form-label mb-0">Rentable units</label>
                                                <input type="number" name="house_rental_units[]" class="form-control form-control-sm" min="0" step="1" value="<?= esc($h['rental_units'] ?? '', 'attr') ?>"></div>
                                            <div class="col-md-3"><label class="form-label mb-0">Rent / unit / month: min (&#8377;)</label>
                                                <input type="number" name="house_rent_min[]" class="form-control form-control-sm" min="0" step="1" value="<?= esc($h['rent_min'] ?? '', 'attr') ?>"></div>
                                            <div class="col-md-3"><label class="form-label mb-0">Rent / unit / month: max (&#8377;)</label>
                                                <input type="number" name="house_rent_max[]" class="form-control form-control-sm" min="0" step="1" value="<?= esc($h['rent_max'] ?? '', 'attr') ?>"></div>
                                            <div class="col-md-4"><label class="form-label mb-0">Rental ROI note</label>
                                                <input type="text" name="house_roi_note[]" class="form-control form-control-sm" maxlength="255" placeholder="e.g. Up to 1% per month after house completion" value="<?= esc($h['roi_note'] ?? '', 'attr') ?>"></div>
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

            <!-- HOUSING PAYMENT STAGES -->
            <div class="card mb-4 border-success-subtle bg-success-subtle bg-opacity-10" id="milestoneCard" hidden>
                <div class="card-header d-flex justify-content-between align-items-center bg-transparent border-0 pt-3">
                    <div>
                        <h6 class="mb-0 text-success-emphasis fw-bold"><i class="fas fa-list-check me-2"></i>HOUSING PAYMENT STAGES</h6>
                        <small class="text-muted">A buyer of a house pays in stages (or in full). The first stage is paid at checkout; each later stage becomes a dated due on their dashboard.
                            Percentages must add up to 100.</small>
                    </div>
                    <button type="button" class="btn btn-sm btn-success shadow-sm" id="addStageRow"><i class="fas fa-plus me-1"></i> Add Stage</button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm align-middle bg-white shadow-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Stage</th>
                                    <th style="width:110px;">Share (%)</th>
                                    <th style="width:130px;">Due after (days)</th>
                                    <th style="width:190px;">Timeline label</th>
                                    <th style="width:50px;" class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody id="stageContainer">
                                <?php foreach (($milestones ?? \App\Services\MilestonePlanService::DEFAULTS) as $m): ?>
                                <tr>
                                    <td><input type="text" name="stage_label[]" class="form-control form-control-sm" maxlength="160" value="<?= esc($m['label'] ?? '', 'attr') ?>"></td>
                                    <td><input type="number" name="stage_percent[]" class="form-control form-control-sm s-pct" min="0" max="100" step="0.001" value="<?= esc($m['percent'] ?? '', 'attr') ?>"></td>
                                    <td><input type="number" name="stage_days[]" class="form-control form-control-sm" min="0" step="1" value="<?= esc($m['due_days'] ?? 0, 'attr') ?>"></td>
                                    <td><input type="text" name="stage_timeline[]" class="form-control form-control-sm" maxlength="60" value="<?= esc($m['timeline_label'] ?? '', 'attr') ?>"></td>
                                    <td class="text-center"><button type="button" class="btn btn-sm btn-danger remove-row shadow-sm"><i class="fas fa-trash-alt"></i></button></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot><tr><td class="text-end fw-semibold">Total</td><td id="stageTotal" class="fw-bold">0</td><td colspan="3" class="small" id="stageCheck"></td></tr></tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <!-- SECTION 3: KHASRA MAPPING GRID -->
            <div class="card mb-4 border-light-subtle bg-light-subtle">
                <div class="card-header d-flex justify-content-between align-items-center bg-transparent border-0 pt-3">
                    <div>
                        <h6 class="mb-0 text-primary fw-bold">KHASRA MAPPING</h6>
                        <small class="text-muted">Split the layout area across khasras. Plots differ in size, so each khasra holds a total <strong>area</strong> (<span class="size-unit-label">Sq. Yard</span>), not a number of plots.</small>
                    </div>
                    <button type="button" class="btn btn-sm btn-primary shadow-sm" id="addKhasraRow">
                        <i class="fas fa-plus me-1"></i> Add Row
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm align-middle bg-white shadow-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Khasra No.</th>
                                    <th>Total Area (<span class="size-unit-label">Sq. Yard</span>)</th>
                                    <th>Sold Area (<span class="size-unit-label">Sq. Yard</span>)</th>
                                    <th>Available Area</th>
                                    <th style="width: 50px;" class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody id="khasraContainer">
                                <?php 
                                $kRows = $khasras ?? [];
                                foreach ($kRows as $k): ?>
                                <tr>
                                    <td><input type="text" name="khasra_no[]" class="form-control form-control-sm" value="<?= esc($k['khasra_no'] ?? '') ?>" required></td>
                                    <td><input type="number" name="khasra_units[]" class="form-control form-control-sm k-total" min="1" step="1" value="<?= esc($k['total_units'] ?? 0) ?>" required></td>
                                    <td><input type="number" name="khasra_sold[]" class="form-control form-control-sm k-sold bg-light" value="<?= esc($k['units_sold'] ?? 0) ?>" readonly title="Updated automatically as plots are sold"></td>
                                    <td><input type="number" class="form-control form-control-sm k-avail bg-light" value="<?= esc(($k['total_units'] ?? 0) - ($k['units_sold'] ?? 0)) ?>" readonly></td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-danger remove-row shadow-sm">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr class="table-light">
                                    <td class="fw-semibold">Khasra total</td>
                                    <td id="khasraTotal" class="fw-semibold">0</td>
                                    <td colspan="3" id="khasraCheck" class="small text-muted"></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Plots, sizes and release phases are managed in Plot Inventory after saving. -->
            <div class="alert alert-info mb-4">
                <i class="fas fa-info-circle me-1"></i>
                After saving, add plots under <strong>Projects &rarr; Plot Inventory</strong> (bulk generate, CSV or map),
                then create and open a release phase so buyers can book them.
            </div>

            <!-- SECTION 5: ADDRESS & LOCATION -->
            <div class="card mb-4 border-light-subtle shadow-sm">
                <div class="card-body p-4">
                    <h6 class="text-primary fw-bold mb-3"><i class="fas fa-map-marker-alt me-2"></i>ADDRESS & LOCATION</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Physical Address</label>
                            <input type="text" name="project_address" class="form-control" value="<?= esc($project['project_address'] ?? '') ?>" placeholder="Full street address">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">City</label>
                            <input type="text" name="city" class="form-control" value="<?= esc($project['city'] ?? '') ?>" placeholder="City">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">State</label>
                            <input type="text" name="state" class="form-control" value="<?= esc($project['state'] ?? '') ?>" placeholder="State">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Pin Code</label>
                            <input type="text" name="pin_code" class="form-control" value="<?= esc($project['pin_code'] ?? '') ?>" placeholder="Zip/Pin Code">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Country</label>
                            <input type="text" name="country" class="form-control" value="<?= esc($project['country'] ?? 'India') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Google Maps URL</label>
                            <input type="text" name="location" class="form-control" value="<?= esc($project['location'] ?? '') ?>" placeholder="https://maps.google.com/...">
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION 6: DESCRIPTION & MEDIA -->
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <div class="card border border-light-subtle shadow-none">
                        <div class="card-body">
                            <h4 class="header-title mt-0 mb-1">Project Description</h4>
                            <input type="hidden" name="description" id="description" value="<?= esc($project['description'] ?? '') ?>">
                            <!-- Seeded ONLY with a saved description. The old
                                 "<h6>Add details here...</h6>" seed was real
                                 content, not a hint: the cursor landed inside a
                                 heading, it had to be deleted by hand, and when
                                 it was not, it was saved as the description.
                                 The hint is Quill's placeholder option now, and
                                 disappears on the first keystroke as a
                                 placeholder should. -->
                            <div id="proj-description" style="height: 300px;" data-placeholder="Add details here…">
                                <?= $project['description'] ?? '' ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-5">
                    <label class="form-label fw-semibold">3D Map / Embed Code</label>
                    <textarea name="map" class="form-control" rows="5" placeholder="<iframe> embed code..."><?= $project['map'] ?? '' ?></textarea>
                </div>

                <div class="col-md-7">
                    <label class="form-label fw-semibold">Project Images</label>
                    <div class="border rounded-3 p-3 bg-white shadow-sm">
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
                </div>
            </div>

            <div class="text-end pt-3 border-top">
                <a href="<?= base_url('projects/list') ?>" class="btn btn-light px-4 me-2">Cancel</a>
                <button type="submit" class="btn btn-primary px-5 shadow">Save Configuration</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Housing vs plot: show the house-type table, hide the per-sq.yd rate.
    const cbPlot = document.getElementById('typePlot'), cbHousing = document.getElementById('typeHousing'), typeHidden = document.getElementById('projectType');
    function applyType() {
        const cur = typeHidden ? (typeHidden.dataset.current || '') : '';
        const locked = !!(cbPlot && cbPlot.disabled);
        const plot = locked ? (cur === 'plot' || cur === 'both') : !!(cbPlot && cbPlot.checked);
        const housing = locked ? (cur === 'housing' || cur === 'both') : !!(cbHousing && cbHousing.checked);
        const card = document.getElementById('houseTypesCard');
        if (card) {
            card.hidden = !housing;
            card.querySelectorAll('input, button').forEach(f => { f.disabled = !housing; });
        }
        const mcard = document.getElementById('milestoneCard');
        if (mcard) {
            mcard.hidden = !housing;
            mcard.querySelectorAll('input, button').forEach(f => { f.disabled = !housing; });
        }
        // The offered price is needed by every type (a house's plot cost is size x this rate). Charges and the staged
        // plan belong to plots only.
        const cc = document.getElementById('chargesCard');
        if (cc) { cc.hidden = !(plot || housing); cc.querySelectorAll('input, button').forEach(f => { f.disabled = !(plot || housing); }); }
        const pc = document.getElementById('plotPlanCard');
        if (pc) { pc.hidden = !plot; pc.querySelectorAll('input, button').forEach(f => { f.disabled = !plot; }); }
        const body = document.getElementById('plotPlanBody'), sw = document.getElementById('plotStaged');
        if (body && sw) { body.hidden = !sw.checked; body.querySelectorAll('input, button').forEach(f => { f.disabled = !plot || !sw.checked; }); }
        const hh = document.getElementById('housingTypeHelp'), ph = document.getElementById('plotTypeHelp');
        if (hh) hh.hidden = !housing;
        if (ph) ph.hidden = !plot && housing;
    }
    [cbPlot, cbHousing].forEach(c => { if (c) c.addEventListener('change', applyType); });
    const typeSelect = typeHidden;

    // Offered price = BSP - inaugural discount (as on the sheet: 20,950 - 5,000 = 15,950). Without a BSP it is typed directly.
    const bspEl = document.getElementById('bspInput'), discEl = document.getElementById('discInput'), offEl = document.getElementById('offeredInput');
    function syncOffered() {
        if (!bspEl || !offEl) return;
        const bsp = parseFloat(bspEl.value) || 0, disc = parseFloat(discEl.value) || 0;
        const help = document.getElementById('offeredHelp');
        if (bsp > 0) {
            offEl.value = Math.max(0, Math.round((bsp - disc) * 100) / 100).toFixed(2);
            offEl.readOnly = true;
            if (help) help.textContent = 'Worked out: BSP \u2212 inaugural discount. This is the rate every plot and house is priced at.';
        } else {
            offEl.readOnly = false;
            if (help) help.textContent = "Plot price = this rate \u00d7 the plot's size. House types use it as their plot rate.";
        }
        if (typeof houseComputeAll === 'function') houseComputeAll();
    }
    [bspEl, discEl].forEach(el => { if (el) el.addEventListener('input', syncOffered); });
    const edcEl = document.querySelector('input[name="edc_per_sqyd"]');
    function edcPreview() {
        const out = document.getElementById('edcPreview');
        if (!edcEl || !out) return;
        const v = parseFloat(edcEl.value) || 0;
        const f = n => '\u20b9' + n.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        const off = parseFloat((document.getElementById('offeredInput') || {}).value) || 0;
        out.className = 'form-text' + (off > 0 && v >= off * 0.25 ? ' text-danger fw-semibold' : '');
        out.textContent = v > 0
            ? 'A 100 sq.yd plot pays ' + f(v * 100) + ' EDC (' + f(v) + ' \u00d7 100).' + (off > 0 && v >= off * 0.25 ? ' That looks like a total \u2014 enter the rate per sq.yd.' : '')
            : 'External Development Charges \u00d7 plot size.';
    }
    if (edcEl) { edcEl.addEventListener('input', edcPreview); setTimeout(edcPreview, 0); }
    if (offEl) offEl.addEventListener('input', () => { if (typeof houseComputeAll === 'function') houseComputeAll(); });

    // Plot payment plan: switch + stage table
    const psw = document.getElementById('plotStaged');
    if (psw) psw.addEventListener('change', applyType);
    const pstageContainer = document.getElementById('pstageContainer');
    function pstageTotals() {
        const out = document.getElementById('pstageTotal'), note = document.getElementById('pstageCheck');
        if (!out) return;
        let sum = 0;
        document.querySelectorAll('#pstageContainer .ps-pct').forEach(i => { sum += parseFloat(i.value) || 0; });
        sum = Math.round(sum * 1000) / 1000;
        out.textContent = sum + '%';
        if (note) {
            note.className = 'small ' + (sum === 100 ? 'text-success' : 'text-danger');
            note.textContent = sum === 100 ? 'Adds up to 100%.' : 'Must add up to 100% (now ' + sum + '%).';
        }
    }
    const addPStage = document.getElementById('addPStageRow');
    if (addPStage) addPStage.onclick = () => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><input type="text" name="pstage_label[]" class="form-control form-control-sm" maxlength="160"></td>
            <td><input type="number" name="pstage_percent[]" class="form-control form-control-sm ps-pct" min="0" max="100" step="0.001"></td>
            <td><input type="number" name="pstage_days[]" class="form-control form-control-sm" min="0" step="1" value="0"></td>
            <td><input type="text" name="pstage_timeline[]" class="form-control form-control-sm" maxlength="60"></td>
            <td class="text-center"><button type="button" class="btn btn-sm btn-danger remove-row shadow-sm"><i class="fas fa-trash-alt"></i></button></td>`;
        pstageContainer.appendChild(tr);
        pstageTotals();
    };
    document.addEventListener('input', e => { if (e.target.classList && e.target.classList.contains('ps-pct')) pstageTotals(); });
    document.addEventListener('click', e => { if (e.target.closest && e.target.closest('.remove-row')) setTimeout(pstageTotals, 0); });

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
        d.querySelector('.h-brate').readOnly = !bRate; d.querySelector('.h-bsqft').readOnly = !bRate; d.querySelector('.h-gst').readOnly = !bRate;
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
            b += Math.round(b * num(d.querySelector('.h-gst')) / 100);   // GST on the construction cost, entered by the admin
            const u = Math.round(size), rem = u > 0 ? ((num(plot) + b) % u) : 0;
            if (rem > 0) b += u - rem;
            build.value = b;
        }
        // one-line summary shown while the breakdown is folded
        const m2 = n => '\u20b9' + (Number(n) || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        const sumEl = d.querySelector('.h-sum-text');
        if (sumEl) {
            const gst = num(d.querySelector('.h-gst'));
            sumEl.textContent = 'Plot ' + (size || 0) + ' sq.yd' + (pRate ? ' \u00d7 ' + m2(num(pr)) : '') + ' = ' + m2(num(plot)) +
                '  +  Construction ' + (bRate ? num(d.querySelector('.h-bsqft')) + ' sq.ft \u00d7 ' + m2(num(d.querySelector('.h-brate'))) + (gst ? ' + ' + gst + '% GST' : '') + ' = ' : '') + m2(num(build)) +
                '  =  ' + m2(num(plot) + num(build));
        }
    }
    function houseComputeAll() { document.querySelectorAll('#houseContainer tr:not(.h-detail)').forEach(houseCompute); houseTotals(); }
    document.addEventListener('input', e => { if (e.target.classList && e.target.classList.contains('h-bsqft')) e.target.dataset.auto = '0'; });
    document.addEventListener('input', e => { if (e.target.classList && e.target.classList.contains('h-prate')) e.target.dataset.auto = '0'; });
    document.addEventListener('input', e => { if (e.target.closest && e.target.closest('#houseContainer')) { houseCompute(e.target.closest('tr.h-detail') ? e.target.closest('tr').previousElementSibling : e.target.closest('tr')); houseTotals(); } });
    document.addEventListener('change', e => { if (e.target.closest && e.target.closest('#houseContainer')) { houseCompute(e.target.closest('tr.h-detail') ? e.target.closest('tr').previousElementSibling : e.target.closest('tr')); houseTotals(); } });
    setTimeout(() => { syncOffered(); houseComputeAll(); pstageTotals(); }, 0);
    const addHouse = document.getElementById('addHouseRow');
    if (addHouse) addHouse.onclick = () => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><input type="hidden" name="house_id[]" value="0"><input type="hidden" name="house_plan_existing[]" value="">
                <input type="text" name="house_name[]" class="form-control form-control-sm" maxlength="120" placeholder="e.g. 2 BHK Villa"></td>
            <td><input type="number" name="house_size[]" class="form-control form-control-sm h-size" min="1" step="0.01"></td>
            <td><input type="number" name="house_plot_cost[]" class="form-control form-control-sm h-plot" min="0" step="1"></td>
            <td><input type="number" name="house_build_cost[]" class="form-control form-control-sm h-build" min="0" step="1"></td>
            <td><input type="text" class="form-control form-control-sm h-total bg-light" readonly></td>
            <td><input type="file" name="house_plan[]" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp,image/gif"></td>
            <td class="text-center"><button type="button" class="btn btn-sm btn-danger remove-row shadow-sm"><i class="fas fa-trash-alt"></i></button></td>`;
        houseContainer.appendChild(tr);
        const dr = document.createElement('tr');
        dr.className = 'h-detail';
        const baseRateEl = document.getElementById('offeredInput');
        const defPlotRate = (baseRateEl && parseFloat(baseRateEl.value) > 0) ? baseRateEl.value : '';
        dr.innerHTML = `<td colspan="7" class="bg-light p-0"><details class="h-details" open>
        <summary class="px-3 py-2 small fw-semibold text-success-emphasis" style="cursor:pointer;"><i class="fas fa-calculator me-1"></i><span class="h-sum-text">Cost breakdown &amp; house details</span></summary><div class="p-3">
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
            <div class="col-md-3"><label class="form-label mb-0">GST on construction (%)</label>
                <input type="number" name="house_gst[]" class="form-control form-control-sm h-gst" min="0" max="100" step="any" placeholder="enter GST %"></div>
            <div class="col-md-5"><label class="form-label mb-0">Cost note shown to the buyer</label>
                <input type="text" name="house_cost_note[]" class="form-control form-control-sm" maxlength="120" placeholder="e.g. Construction rate + GST" value="Construction rate + GST"></div>
        </div>
        <div class="row g-2 small">
            <div class="col-md-4"><label class="form-label mb-0">Unit configuration</label><input type="text" name="house_unit_config[]" class="form-control form-control-sm" maxlength="255" placeholder="e.g. 8 RK units (4 on GF + 4 on 1F)"></div>
            <div class="col-md-4"><label class="form-label mb-0">Construction area</label><input type="text" name="house_area[]" class="form-control form-control-sm" maxlength="255" placeholder="e.g. GF 900 + 1F 960 = 1860 sq.ft"></div>
            <div class="col-md-4"><label class="form-label mb-0">Plot dimensions</label><input type="text" name="house_dims[]" class="form-control form-control-sm" maxlength="60" placeholder="e.g. 20' x 45'"></div>
            <div class="col-md-2"><label class="form-label mb-0">Rentable units</label><input type="number" name="house_rental_units[]" class="form-control form-control-sm" min="0" step="1"></div>
            <div class="col-md-3"><label class="form-label mb-0">Rent / unit / month: min (&#8377;)</label><input type="number" name="house_rent_min[]" class="form-control form-control-sm" min="0" step="1"></div>
            <div class="col-md-3"><label class="form-label mb-0">Rent / unit / month: max (&#8377;)</label><input type="number" name="house_rent_max[]" class="form-control form-control-sm" min="0" step="1"></div>
            <div class="col-md-4"><label class="form-label mb-0">Rental ROI note</label><input type="text" name="house_roi_note[]" class="form-control form-control-sm" maxlength="255" placeholder="e.g. Up to 1% per month after house completion"></div>
        </div></div></details></td>`;
        houseContainer.appendChild(dr);
        houseCompute(tr);
    };

    // Housing payment stages: add / total
    const stageContainer = document.getElementById('stageContainer');
    const addStage = document.getElementById('addStageRow');
    function stageTotals() {
        const out = document.getElementById('stageTotal'), note = document.getElementById('stageCheck');
        if (!out) return;
        let sum = 0;
        document.querySelectorAll('#stageContainer .s-pct').forEach(i => { sum += parseFloat(i.value) || 0; });
        sum = Math.round(sum * 1000) / 1000;
        out.textContent = sum + '%';
        if (note) {
            note.className = 'small ' + (sum === 100 ? 'text-success' : 'text-danger');
            note.textContent = sum === 100 ? 'Adds up to 100%.' : 'Must add up to 100% (now ' + sum + '%).';
        }
    }
    if (addStage) addStage.onclick = () => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><input type="text" name="stage_label[]" class="form-control form-control-sm" maxlength="160"></td>
            <td><input type="number" name="stage_percent[]" class="form-control form-control-sm s-pct" min="0" max="100" step="0.001"></td>
            <td><input type="number" name="stage_days[]" class="form-control form-control-sm" min="0" step="1" value="0"></td>
            <td><input type="text" name="stage_timeline[]" class="form-control form-control-sm" maxlength="60"></td>
            <td class="text-center"><button type="button" class="btn btn-sm btn-danger remove-row shadow-sm"><i class="fas fa-trash-alt"></i></button></td>`;
        stageContainer.appendChild(tr);
        stageTotals();
    };
    document.addEventListener('input', e => { if (e.target.classList && e.target.classList.contains('s-pct')) stageTotals(); });
    document.addEventListener('click', e => { if (e.target.closest && e.target.closest('.remove-row')) setTimeout(stageTotals, 0); });
    stageTotals();

    const khasraContainer = document.getElementById('khasraContainer');
    const addKhasra = document.getElementById('addKhasraRow');
    if (addKhasra) addKhasra.onclick = () => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><input type="text" name="khasra_no[]" class="form-control form-control-sm" required></td>
            <td><input type="number" name="khasra_units[]" class="form-control form-control-sm k-total" min="1" step="1" required></td>
            <td><input type="number" name="khasra_sold[]" class="form-control form-control-sm k-sold bg-light" value="0" readonly title="Updated automatically as plots are sold"></td>
            <td><input type="number" class="form-control form-control-sm k-avail bg-light" value="0" readonly></td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-danger remove-row shadow-sm"><i class="fas fa-trash-alt"></i></button>
            </td>`;
        khasraContainer.appendChild(tr);
        checkKhasraTotal();
    };

    // Compare the khasra areas with the layout area so a mismatch is obvious.
    function checkKhasraTotal() {
        const out = document.getElementById('khasraTotal'), note = document.getElementById('khasraCheck');
        if (!out || !note) return;
        let sum = 0;
        document.querySelectorAll('#khasraContainer .k-total').forEach(i => { sum += parseFloat(i.value) || 0; });
        out.textContent = sum;
        const layout = parseFloat((document.querySelector('input[name="project_size"]') || {}).value) || 0;
        if (!sum) { note.textContent = ''; return; }
        const diff = Math.round((layout - sum) * 100) / 100;
        note.className = 'small ' + (diff === 0 ? 'text-success' : 'text-warning-emphasis');
        note.textContent = diff === 0 ? 'Matches the layout area.'
            : (diff > 0 ? diff + ' of the layout area is not assigned to a khasra yet.' : (-diff) + ' more than the layout area.');
    }
    document.addEventListener('input', e => {
        if (e.target.classList.contains('k-total') || e.target.name === 'project_size') checkKhasraTotal();
    });
    document.addEventListener('click', e => { if (e.target.closest('.remove-row')) setTimeout(checkKhasraTotal, 0); });
    checkKhasraTotal();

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
