<div class="card shadow-lg border-0 rounded-3">
    <div class="card-header bg-info text-white p-4 rounded-top">
        <h2 class="h4 mb-0">Project Details: <?= esc($project['project_name']) ?></h2>
    </div>
    <div class="card-body p-4">
        <div class="row g-4">
            <!-- Left Column: Statistics and Description -->
            <div class="col-md-7">
                <h5 class="text-primary mb-3 border-bottom pb-2">Financial & Unit Statistics</h5>
                <ul class="list-group list-group-flush border rounded-3 overflow-hidden mb-4 shadow-sm">
                    <li class="list-group-item d-flex justify-content-between">
                        <strong>Project ID:</strong> <span><?= $project['id'] ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <strong>Total Project Size:</strong> <span><?= $project['project_size'] ?> <?= $project['project_size_unit'] ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <strong>Inventory Status:</strong> <span><?= $project['units_sold'] ?> / <?= $project['total_units'] ?> Units Sold</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between bg-light">
                        <strong>Current Unit Price:</strong> <span class="fw-bold text-success">₹ <?= $project['current_value'] ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <strong>Min Withdrawal Value:</strong> <span>₹ <?= $project['min_withdrawal_value'] ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <strong>Shared % Per Unit:</strong> <span><?= $project['project_base_percent'] ?>%</span>
                    </li>
                </ul>

                <h5 class="text-primary mb-3 border-bottom pb-2">Description</h5>
                <div class="p-3 border rounded-3 bg-light-subtle mb-4 shadow-none">
                    <!-- Displaying the HTML description accurately -->
                    <?= $project['description'] ?>
                </div>
            </div>
            
            <!-- Right Column: Location and Map -->
            <div class="col-md-5">
                <h5 class="text-primary mb-3 border-bottom pb-2">Location & Map</h5>
                <ul class="list-group list-group-flush border rounded-3 overflow-hidden mb-4 shadow-sm">
                    <li class="list-group-item">
                        <strong>Address:</strong><br>
                        <?= esc($project['project_address']) ?>, <?= esc($project['city']) ?>, <?= esc($project['state']) ?> - <?= esc($project['pin_code']) ?>
                    </li>
                    <li class="list-group-item">
                        <strong>Geo-Location:</strong><br>
                        <a href="<?= esc($project['location']) ?>" target="_blank" class="btn btn-sm btn-outline-primary mt-1">
                            <i class="fas fa-map-marker-alt me-1"></i> Open in Google Maps
                        </a>
                    </li>
                </ul>
                <div class="rounded-3 border overflow-hidden shadow-sm" style="height: 310px;">
                    <!-- Directly rendering the iframe map code -->
                    <?= $project['map'] ?>
                </div>
            </div>
        </div>

        <!-- Section: Khasra Mapping Grid -->
        <h5 class="mt-5 text-primary border-bottom pb-2">Khasra Mapping Grid</h5>
        <div class="table-responsive shadow-sm rounded-3 border">
            <table class="table table-hover table-striped mb-0 align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Khasra No.</th>
                        <th class="text-center">Total Units</th>
                        <th class="text-center">Units Sold</th>
                        <th class="text-center">Available Units</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($khasras) && is_array($khasras)): ?>
                        <?php foreach ($khasras as $k): ?>
                            <tr>
                                <td class="fw-bold"><?= esc($k['khasra_no']) ?></td>
                                <td class="text-center"><?= $k['total_units'] ?></td>
                                <td class="text-center text-danger"><?= $k['units_sold'] ?></td>
                                <td class="text-center text-success fw-bold"><?= $k['units_available'] ?? ($k['total_units'] - $k['units_sold']) ?></td>
                                <td>
                                    <?php if (($k['units_available'] ?? ($k['total_units'] - $k['units_sold'])) > 0): ?>
                                        <span class="badge bg-success">Available</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Sold Out</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">No Khasra mapping data available for this project.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Section: Dynamic Pricing Tiers Grid -->
        <h5 class="mt-5 text-primary border-bottom pb-2">Dynamic Pricing Tiers Logic</h5>
        <div class="table-responsive shadow-sm rounded-3 border">
            <table class="table table-hover table-striped mb-0 align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>Tier Range (Units)</th>
                        <th class="text-center">Increase Percentage</th>
                        <th class="text-center">Step Interval</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($tiers) && is_array($tiers)): ?>
                        <?php foreach ($tiers as $t): ?>
                            <tr>
                                <td>Unit <?= $t['start_unit'] ?> — Unit <?= $t['end_unit'] ?></td>
                                <td class="text-center fw-bold"><?= $t['increase_value'] ?>%</td>
                                <td class="text-center">Every <?= $t['increase_step'] ?> units sold</td>
                                <td>
                                    <?php if ($project['units_sold'] >= $t['start_unit'] && $project['units_sold'] <= $t['end_unit']): ?>
                                        <span class="badge bg-info">Active Stage</span>
                                    <?php elseif ($project['units_sold'] > $t['end_unit']): ?>
                                        <span class="badge bg-secondary">Completed</span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-dark">Upcoming</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">No pricing tiers defined.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Section: Project Images -->
        <h5 class="mt-5 text-primary border-bottom pb-2">Project Media Gallery</h5>
        <?php 
            $imgs = $project['project_images'] ?? [];
            // Robust check: if stored as JSON string, decode it.
            if (is_string($imgs)) {
                $imgs = json_decode($imgs, true) ?? [];
            }
            
            if (!empty($imgs) && is_array($imgs)): 
        ?>
            <div class="row g-3 mt-1">
                <?php foreach ($imgs as $image): ?>
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="card h-100 shadow-sm border-0 gallery-card">
                            <img src="<?= esc($image) ?>" class="card-img-top img-fluid rounded object-fit-cover shadow-sm" style="height: 200px; transition: transform 0.3s;" alt="Project Image">
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-light border text-center py-5 mt-3">
                <i class="fas fa-images fa-3x text-muted mb-3 d-block"></i>
                <p class="text-muted mb-0 italic">No images have been uploaded for this project yet.</p>
                <small class="text-secondary">Try uploading images via the "Edit Project" button below.</small>
            </div>
        <?php endif; ?>

    </div>
    <div class="card-footer p-4 bg-white border-top d-flex justify-content-between">
        <a href="/projects/update/<?= $project['id'] ?>" class="btn btn-warning px-4 shadow-sm fw-bold">
            <i class="fas fa-edit me-1"></i> Edit Project Details
        </a>
        <a href="/projects/list" class="btn btn-secondary px-4 shadow-sm">
            <i class="fas fa-arrow-left me-1"></i> Back to All Projects
        </a>
    </div>
</div>