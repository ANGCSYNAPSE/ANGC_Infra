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
        <h5 class="mb-0 fw-bold"><?= $isEdit ? 'Edit Project: ' . esc($project['project_name']) : 'Create New Project' ?></h5>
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
                    <label class="form-label fw-semibold">Project Type</label>
                    <select name="project_type" class="form-select shadow-sm"
                            <?= $typeLocked ? 'disabled' : '' ?>>
                        <option value="plot" <?= $currentType === 'plot' ? 'selected' : '' ?>>Plot — named plots on a layout map</option>
                    </select>
                    <?php if ($typeLocked): ?>
                        <div class="form-text text-warning-emphasis">
                            <i class="fas fa-lock me-1"></i>Locked — <?= esc($typeLock) ?>.
                            Switching now would strand what is already committed.
                        </div>
                    <?php else: ?>
                        <div class="form-text">
                            <strong>Plot</strong> projects sell named plots and need inventory
                            (Plot Inventory &rarr; import a layout map or CSV) before anything
                            can be bought. Choose carefully — this is locked once the project
                            has payments or plots.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- SECTION 2: FINANCIAL SETTINGS -->
            <div class="card mb-4 border-warning-subtle bg-warning-subtle bg-opacity-10">
                <div class="card-body">
                    <h6 class="text-warning-emphasis fw-bold mb-3"><i class="fas fa-wallet me-2"></i>FINANCIAL SETTINGS</h6>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Base Price per <span class="size-unit-label">Sq. Yard</span> (₹)</label>
                            <input type="number" name="unit_base_price" class="form-control" step="0.01" value="<?= esc($project['unit_base_price'] ?? '') ?>" required>
                            <div class="form-text">Plot price = this rate &times; the plot's size.</div>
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
    const sizeInput = document.querySelector('input[name="project_size"]');
    const unitSelect = document.querySelector('select[name="project_size_unit"]');
    const totalUnits = document.getElementById('totalUnits');
    const singular = {'Sq. Meters':'Sq. Meter','Sq. Feet':'Sq. Foot','Sq. Yards':'Sq. Yard','Acres':'Acre'};
    function syncPlotFields() {
        if (totalUnits && sizeInput) totalUnits.value = Math.max(1, Math.ceil(parseFloat(sizeInput.value) || 0));
        document.querySelectorAll('.size-unit-label').forEach(el => el.textContent = singular[unitSelect.value] || unitSelect.value);
    }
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
