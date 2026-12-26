<?php
/**
 * Project Form View
 * This template handles both Creating and Editing projects.
 * It expects:
 * - $project (array) : The main project details
 * - $khasras (array) : Khasra details from project_khasra_details table
 * - $tiers   (array) : Pricing tiers from project_pricing_tiers table
 */
?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white py-3">
        <h5 class="mb-0 fw-bold"><?= isset($project) ? 'Edit Project: ' . esc($project['project_name']) : 'Create New Project' ?></h5>
    </div>
    <div class="card-body p-4">
        <!-- enctype="multipart/form-data" is required for image uploads -->
        <form action="<?= base_url('projects/store' . (isset($project) ? '/' . $project['id'] : '')) ?>" method="post" enctype="multipart/form-data">
            
            <!-- SECTION 1: BASIC INFORMATION -->
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Project Name</label>
                    <input type="text" name="project_name" class="form-control" value="<?= esc($project['project_name'] ?? '') ?>" required>
                    <small class="text-muted">Enter the official name of the real estate project.</small>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Project Size</label>
                    <div class="input-group">
                        <input type="number" name="project_size" step="0.01" class="form-control" value="<?= $project['project_size'] ?? '' ?>" required>
                        <select name="project_size_unit" class="form-select" style="max-width: 120px;">
                            <option value="Sq. Meters" <?= (isset($project) && $project['project_size_unit'] == 'Sq. Meters') ? 'selected' : '' ?>>Sq. Mtr</option>
                            <option value="Sq. Feet" <?= (isset($project) && $project['project_size_unit'] == 'Sq. Feet') ? 'selected' : '' ?>>Sq. Ft</option>
                            <option value="Acres" <?= (isset($project) && $project['project_size_unit'] == 'Acres') ? 'selected' : '' ?>>Acres</option>
                        </select>
                    </div>
                    <small class="text-muted">Total project size (e.g., Sq. Meters).</small>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Total Units</label>
                    <input type="number" name="total_units" class="form-control" value="<?= $project['total_units'] ?? '75000' ?>" required>
                    <small class="text-muted">Total number of units available in this project.</small>
                </div>
                <div class="col-md-5">
                    <?php
                        // NULL while the type may still be changed; otherwise the
                        // reason it may not. Only ever set on the edit screen.
                        $typeLocked = !empty($typeLock);
                        $currentType = $project['project_type'] ?? 'plot';
                    ?>
                    <label class="form-label fw-semibold">Project Type</label>
                    <select name="project_type" class="form-select shadow-sm"
                            <?= $typeLocked ? 'disabled' : '' ?>>
                        <?php if ($currentType === 'unit'): ?>
                        <option value="unit" <?= $currentType === 'unit' ? 'selected' : '' ?>>Unit — sold by quantity</option>
                        <?php endif; ?>
                        <option value="plot" <?= $currentType === 'plot' ? 'selected' : '' ?>>Plot — named plots on a layout map</option>
                        <option value="housing" <?= $currentType === 'housing' ? 'selected' : '' ?>>Housing — named houses on a layout map</option>
                    </select>
                    <?php if ($typeLocked): ?>
                        <div class="form-text text-warning-emphasis">
                            <i class="fas fa-lock me-1"></i>Locked — <?= esc($typeLock) ?>.
                            Switching now would strand what is already committed.
                        </div>
                    <?php else: ?>
                        <div class="form-text">
                            <strong>Plot</strong> and <strong>Housing</strong> projects sell named plots / houses and need inventory
                            (Plot Inventory &rarr; import a layout map or CSV) before anything
                            can be bought. Choose carefully — this is locked once the project
                            has payments or plots.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- SECTION 2: FINANCIAL & PAYMENT SETTINGS -->
            <div class="card mb-4 border-warning-subtle bg-warning-subtle bg-opacity-10">
                <div class="card-body">
                    <h6 class="text-warning-emphasis fw-bold mb-3"><i class="fas fa-wallet me-2"></i>FINANCIAL SETTINGS</h6>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Unit Base Price (₹)</label>
                            <input type="number" name="unit_base_price" class="form-control" step="0.01" value="<?= $project['unit_base_price'] ?? '' ?>" required>
                            <small class="text-muted">Initial price per unit.</small>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Token Amount (₹)</label>
                            <input type="number" name="token_amount" class="form-control" step="0.01" min="0"
                                   value="<?= $project['token_amount'] ?? '' ?>" placeholder="Default (₹91,000)">
                            <small class="text-muted">Minimum first/booking payment for this project. Leave blank to use the app default.</small>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Project Base Percent (%)</label>
                            <input type="number" name="project_base_percent" class="form-control" step="0.01" value="<?= $project['project_base_percent'] ?? '' ?>" required>
                            <small class="text-muted">Base percentage for calculations.</small>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Min Withdrawal Value</label>
                            <input type="number" name="min_withdrawal_value" class="form-control" value="<?= $project['min_withdrawal_value'] ?? '' ?>" required>
                            <small class="text-muted">Minimum value allowed for withdrawal.</small>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Processing Payment?</label>
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="is_processing_payment" value="1" id="procPay" <?= (isset($project) && $project['is_processing_payment']) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="procPay">Active</label>
                            </div>
                            <small class="text-muted">Toggle payment processing state.</small>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Units Already Sold</label>
                            <input type="number" name="units_sold" class="form-control" value="<?= $project['units_sold'] ?? '0' ?>">
                            <small class="text-muted">Used as the offset for pricing logic.</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION 3: LAND MAPPING (KHASRA) -->
            <div class="card mb-4 border-light-subtle bg-light-subtle">
                <div class="card-header d-flex justify-content-between align-items-center bg-transparent border-0 pt-3">
                    <h6 class="mb-0 text-primary fw-bold">KHASRA MAPPING</h6>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="addKhasraRow">
                        <i class="fas fa-plus me-1"></i> Add Khasra
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm align-middle bg-white">
                            <thead class="table-light">
                                <tr>
                                    <th>Khasra No.</th>
                                    <th>Total Units</th>
                                    <th>Units Sold</th>
                                    <th>Available</th>
                                    <th style="width: 50px;"></th>
                                </tr>
                            </thead>
                            <tbody id="khasraContainer">
                                <?php 
                                // Use relational $khasras array passed from controller, or default empty row
                                $kRows = $khasras ?? [['khasra_no'=>'','total_units'=>0,'units_sold'=>0,'units_available'=>0]];
                                foreach ($kRows as $k): ?>
                                <tr>
                                    <td><input type="text" name="khasra_no[]" class="form-control form-control-sm" value="<?= esc($k['khasra_no'] ?? '') ?>" required></td>
                                    <td><input type="number" name="khasra_units[]" class="form-control form-control-sm k-total" value="<?= $k['total_units'] ?? 0 ?>" required></td>
                                    <td><input type="number" name="khasra_sold[]" class="form-control form-control-sm k-sold" value="<?= $k['units_sold'] ?? 0 ?>"></td>
                                    <td><input type="number" class="form-control form-control-sm k-avail bg-light" value="<?= $k['units_available'] ?? 0 ?>" readonly></td>
                                    <td class="text-center"><button type="button" class="btn btn-sm btn-link text-danger remove-row"><i class="fas fa-trash"></i></button></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <small class="text-muted mt-2 d-block">Map individual Khasra numbers to unit counts for granular tracking.</small>
                </div>
            </div>

            <!-- SECTION 4: PRICING LOGIC -->
            <div class="card mb-4 border-info-subtle bg-info-subtle">
                <div class="card-header d-flex justify-content-between align-items-center bg-transparent border-0 pt-3">
                    <h6 class="mb-0 text-info-emphasis fw-bold">DYNAMIC PRICING TIERS</h6>
                    <button type="button" class="btn btn-sm btn-outline-info" id="addTierRow">
                        <i class="fas fa-plus me-1"></i> Add Tier
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm align-middle bg-white">
                            <thead class="table-light">
                                <tr>
                                    <th>Start Unit</th>
                                    <th>End Unit</th>
                                    <th>Increase (%)</th>
                                    <th>Step (Units)</th>
                                    <th style="width: 50px;"></th>
                                </tr>
                            </thead>
                            <tbody id="tierContainer">
                                <?php 
                                // Use relational $tiers array passed from controller, or default logic
                                $tRows = $tiers ?? [
                                    ['start_unit'=>1, 'end_unit'=>25000, 'increase_value'=>0.5, 'increase_step'=>500],
                                    ['start_unit'=>25001, 'end_unit'=>75000, 'increase_value'=>0.25, 'increase_step'=>500]
                                ];
                                foreach ($tRows as $t): ?>
                                <tr>
                                    <td><input type="number" name="tier_start[]" class="form-control form-control-sm" value="<?= $t['start_unit'] ?>"></td>
                                    <td><input type="number" name="tier_end[]" class="form-control form-control-sm" value="<?= $t['end_unit'] ?>"></td>
                                    <td><input type="number" name="tier_value[]" class="form-control form-control-sm" step="0.0001" value="<?= $t['increase_value'] ?>"></td>
                                    <td><input type="number" name="tier_step[]" class="form-control form-control-sm" value="<?= $t['increase_step'] ?>"></td>
                                    <td class="text-center"><button type="button" class="btn btn-sm btn-link text-danger remove-row"><i class="fas fa-trash"></i></button></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <small class="text-muted mt-2 d-block">Define unit intervals where the price increases (e.g., every 500 units sold).</small>
                </div>
            </div>

            <!-- SECTION 5: LOCATION & ADDRESS -->
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <label class="form-label fw-semibold">Description</label>
                    <textarea name="description" class="form-control" rows="4"><?= esc($project['description'] ?? '') ?></textarea>
                    <small class="text-muted">HTML description of the project for the front-end display.</small>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Full Address</label>
                    <input type="text" name="project_address" class="form-control" value="<?= esc($project['project_address'] ?? '') ?>">
                    <small class="text-muted">Complete physical address of the project site.</small>
                </div>
                <div class="col-md-3">
                    <label class="form-label">City</label>
                    <input type="text" name="city" class="form-control" value="<?= esc($project['city'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">State</label>
                    <input type="text" name="state" class="form-control" value="<?= esc($project['state'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Pin Code</label>
                    <input type="text" name="pin_code" class="form-control" value="<?= $project['pin_code'] ?? '' ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Country</label>
                    <input type="text" name="country" class="form-control" value="<?= $project['country'] ?? 'India' ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Location (Google Maps URL)</label>
                    <input type="text" name="location" class="form-control" value="<?= $project['location'] ?? '' ?>" placeholder="https://maps.app.goo.gl/...">
                    <small class="text-muted">Direct link to Google Maps or coordinates.</small>
                </div>
            </div>

            <!-- SECTION 6: MEDIA & EMBEDS -->
            <div class="row g-3 mb-4">
                <div class="col-md-5">
                    <label class="form-label fw-semibold">3D Map / Embed Code</label>
                    <textarea name="map" class="form-control" rows="5" placeholder="<iframe..."><?= $project['map'] ?? '' ?></textarea>
                    <small class="text-muted">3D map URL or iframe embed code for visualization.</small>
                </div>
                <div class="col-md-7">
                    <label class="form-label fw-semibold">Project Images Upload</label>
                    <div class="border rounded-3 p-3 bg-white">
                        <input type="file" name="project_images_upload[]" id="imgUpload" class="form-control" multiple accept="image/*">
                        <small class="text-muted d-block mt-1">Select multiple image files to upload. These will be stored as a JSON array of URLs.</small>
                        
                        <!-- Preview Section for Existing Images -->
                        <?php if (isset($project['project_images'])): ?>
                            <div class="mt-3">
                                <p class="fw-bold mb-2 small">Existing Images:</p>
                                <div class="d-flex flex-wrap gap-2" id="existingImages">
                                    <?php 
                                        $imgs = json_decode($project['project_images'], true);
                                        if (is_array($imgs)):
                                            foreach ($imgs as $index => $url): 
                                    ?>
                                        <div class="position-relative border rounded p-1 shadow-sm bg-light" style="width: 80px; height: 80px;">
                                            <img src="<?= $url ?>" class="w-100 h-100 object-fit-cover rounded" alt="Project Image">
                                            <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 p-0 rounded-circle delete-img" style="width: 20px; height: 20px; font-size: 10px;" data-url="<?= $url ?>">
                                                <i class="fas fa-times"></i>
                                            </button>
                                            <input type="hidden" name="existing_project_images[]" value="<?= $url ?>">
                                        </div>
                                    <?php 
                                            endforeach;
                                        endif; 
                                    ?>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <div id="newImagePreview" class="mt-3 d-flex flex-wrap gap-2"></div>
                    </div>
                </div>
            </div>

            <div class="text-end pt-3 border-top">
                <a href="<?= base_url('projects/list') ?>" class="btn btn-light px-4 me-2">Cancel</a>
                <button type="submit" class="btn btn-primary px-5">Save Project Configuration</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const khasraContainer = document.getElementById('khasraContainer');
    const tierContainer = document.getElementById('tierContainer');

    // Khasra Row Logic
    document.getElementById('addKhasraRow').onclick = () => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><input type="text" name="khasra_no[]" class="form-control form-control-sm" required></td>
            <td><input type="number" name="khasra_units[]" class="form-control form-control-sm k-total" required></td>
            <td><input type="number" name="khasra_sold[]" class="form-control form-control-sm k-sold" value="0"></td>
            <td><input type="number" class="form-control form-control-sm k-avail bg-light" readonly></td>
            <td class="text-center"><button type="button" class="btn btn-sm btn-link text-danger remove-row"><i class="fas fa-trash"></i></button></td>
        `;
        khasraContainer.appendChild(tr);
    };

    // Tier Row Logic
    document.getElementById('addTierRow').onclick = () => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><input type="number" name="tier_start[]" class="form-control form-control-sm" required></td>
            <td><input type="number" name="tier_end[]" class="form-control form-control-sm" required></td>
            <td><input type="number" name="tier_value[]" class="form-control form-control-sm" step="0.0001" required></td>
            <td><input type="number" name="tier_step[]" class="form-control form-control-sm" value="500" required></td>
            <td class="text-center"><button type="button" class="btn btn-sm btn-link text-danger remove-row"><i class="fas fa-trash"></i></button></td>
        `;
        tierContainer.appendChild(tr);
    };

    // Row Removal
    document.addEventListener('click', e => {
        if (e.target.closest('.remove-row')) {
            const tbody = e.target.closest('tbody');
            if (tbody.rows.length > 1) {
                e.target.closest('tr').remove();
            } else {
                alert("At least one row is required.");
            }
        }
        
        if (e.target.closest('.delete-img')) {
            var _imgRow = e.target.closest('.position-relative');
            gsConfirm({ title: 'Remove image?', message: 'This image will be removed from the project.',
                        tone: 'danger', okLabel: 'Remove image' })
                .then(function (ok) { if (ok && _imgRow) { _imgRow.remove(); } });
        }
    });

    // Auto-calculate availability
    document.addEventListener('input', e => {
        if (e.target.classList.contains('k-total') || e.target.classList.contains('k-sold')) {
            const row = e.target.closest('tr');
            const total = parseInt(row.querySelector('.k-total').value) || 0;
            const sold = parseInt(row.querySelector('.k-sold').value) || 0;
            row.querySelector('.k-avail').value = total - sold;
        }
    });

    // Preview Selection
    const imgUpload = document.getElementById('imgUpload');
    const newPreview = document.getElementById('newImagePreview');

    if(imgUpload) {
        imgUpload.addEventListener('change', function() {
            newPreview.innerHTML = '';
            if (this.files) {
                [...this.files].forEach(file => {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const div = document.createElement('div');
                        div.className = 'border rounded p-1 shadow-sm bg-white';
                        div.style.width = '80px';
                        div.style.height = '80px';
                        div.innerHTML = `<img src="${e.target.result}" class="w-100 h-100 object-fit-cover rounded" alt="Preview">`;
                        newPreview.appendChild(div);
                    }
                    reader.readAsDataURL(file);
                });
            }
        });
    }
});
</script>