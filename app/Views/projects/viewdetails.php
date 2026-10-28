<style>
    .hero-stat-card { border-radius: 1.5rem; padding: 1.5rem; border: 1px solid rgba(0,0,0,0.05); transition: transform 0.2s; }
    .hero-stat-card:hover { transform: translateY(-5px); }
    .icon-box { width: 50px; height: 50px; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 1rem; }
    .table-custom { border-collapse: separate; border-spacing: 0 10px; }
    .table-custom tr { box-shadow: 0 2px 10px rgba(0,0,0,0.02); }
    .table-custom td { background: #fff; padding: 1.25rem !important; vertical-align: middle; border: none; }
    .table-custom td:first-child { border-radius: 1rem 0 0 1rem; }
    .table-custom td:last-child { border-radius: 0 1rem 1rem 0; }
    .gallery-item { height: 250px; border-radius: 1.5rem; overflow: hidden; cursor: zoom-in; }
    .gallery-item img { transition: 0.5s; width: 100%; height: 100%; object-fit: cover; }
    .gallery-item:hover img { transform: scale(1.1); }
</style>

<!-- Top Navigation Header -->
<div class="d-flex align-items-center justify-content-between mb-4 mt-3 bg-white p-4 border rounded-4 shadow-sm">
    <div>
        <h3 class="fw-bold text-dark mb-0"><?= esc($project['project_name']) ?></h3>
        <span class="text-muted"><i class="uil uil-location-pin-alt text-primary"></i> <?= esc($project['city'] ?? 'City Not Set') ?>, <?= esc($project['state'] ?? 'State Not Set') ?></span>
    </div>
    <div class="d-flex gap-2">
        <a href="/projects/update/<?= $project['id'] ?>" class="btn btn-warning rounded-pill px-4 fw-bold shadow-sm"><i class="uil uil-edit me-1"></i> Edit Project</a>
        <a href="/projects/list" class="btn btn-light rounded-pill px-4 border shadow-sm">Back</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <!-- Quick Stats Hero -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="hero-stat-card bg-white shadow-sm border">
                    <div class="icon-box bg-primary-subtle text-primary"><i class="uil uil-chart-growth"></i></div>
                    <small class="text-muted fw-bold d-block">CURRENT VALUATION</small>
                    <h3 class="fw-bold mb-0">₹ <?= $current_value ?? '0.00' ?></h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="hero-stat-card bg-white shadow-sm border">
                    <div class="icon-box bg-info-subtle text-info"><i class="uil uil-layers"></i></div>
                    <small class="text-muted fw-bold d-block">TOTAL CAPACITY</small>
                    <h3 class="fw-bold mb-0"><?= number_format($project['total_units']) ?> Units</h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="hero-stat-card bg-white shadow-sm border">
                    <div class="icon-box bg-success-subtle text-success"><i class="uil uil-check-circle"></i></div>
                    <small class="text-muted fw-bold d-block">TOTAL SALES</small>
                    <h3 class="fw-bold mb-0"><?= number_format($project['units_sold']) ?> Sold</h3>
                </div>
            </div>
        </div>

        <!-- Description -->
        <div class="card border rounded-4 shadow-sm mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold border-bottom pb-3 mb-3 text-primary">Project Overview</h5>
                <?php $desc = (string) ($project['description'] ?? ''); ?>
                <?php /* Plain text from the form keeps its line breaks; older descriptions are rich-text HTML. */ ?>
                <div class="lh-lg text-secondary"><?= $desc !== strip_tags($desc) ? $desc : nl2br(esc($desc)) ?></div>
            </div>
        </div>

        <!-- Interactive Grids (TABS) -->
        <div class="card border rounded-4 shadow-sm overflow-hidden mb-4">
            <ul class="nav nav-pills nav-justified bg-light p-2" id="pills-tab" role="tablist">
                <li class="nav-item"><button class="nav-link active fw-bold py-3" data-bs-toggle="pill" data-bs-target="#tab-khasra"><i class="uil uil-map me-1"></i> Khasra Mapping</button></li>
                <li class="nav-item"><button class="nav-link fw-bold py-3" data-bs-toggle="pill" data-bs-target="#tab-tiers"><i class="uil uil-tag-alt me-1"></i> Pricing Strategy</button></li>
            </ul>
            <div class="card-body p-4">
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="tab-khasra">
                        <table class="table table-custom align-middle">
                            <thead class="text-muted small fw-bold"><tr><th>KHASRA #</th><th class="text-center">CAPACITY</th><th class="text-center">SOLD</th><th>AVAILABILITY</th></tr></thead>
                            <tbody>
                                <?php if(!empty($khasras)): foreach($khasras as $k): 
                                    $avail = $k['total_units'] - $k['units_sold'];
                                ?>
                                <tr>
                                    <td class="fw-bold fs-5 text-dark"><?= esc($k['khasra_no']) ?></td>
                                    <td class="text-center fw-bold text-muted"><?= $k['total_units'] ?></td>
                                    <td class="text-center text-primary fw-bold"><?= $k['units_sold'] ?></td>
                                    <td><span class="badge <?= $avail > 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' ?> rounded-pill px-3 py-2 border"><?= $avail ?> Available</span></td>
                                </tr>
                                <?php endforeach; else: ?>
                                <tr><td colspan="4" class="text-center py-4 text-muted">No Khasra data configured.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="tab-pane fade" id="tab-tiers">
                        <table class="table table-custom align-middle">
                            <thead class="text-muted small fw-bold"><tr><th>VOLUME MILESTONE</th><th class="text-center">APPRECIATION</th><th class="text-center">STATUS</th></tr></thead>
                            <tbody>
                                <?php if(!empty($tiers)): foreach($tiers as $t): 
                                    $active = ($project['units_sold'] >= $t['start_unit'] && $project['units_sold'] <= $t['end_unit']);
                                ?>
                                <tr>
                                    <td class="fw-bold">Units <?= $t['start_unit'] ?> - <?= $t['end_unit'] ?></td>
                                    <td class="text-center text-success fw-bold fs-5">+<?= $t['increase_value'] ?>%</td>
                                    <td class="text-center"><?= $active ? '<span class="badge bg-primary shadow-sm px-3 py-2">CURRENT PHASE</span>' : ($project['units_sold'] > $t['end_unit'] ? '<span class="text-muted small fw-bold">COMPLETED</span>' : '<span class="text-secondary small">UPCOMING</span>') ?></td>
                                </tr>
                                <?php endforeach; else: ?>
                                <tr><td colspan="3" class="text-center py-4 text-muted">No pricing tiers defined.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar Info -->
    <div class="col-lg-4">
        <div class="card border rounded-4 shadow-sm mb-4 overflow-hidden">
            <div class="card-header bg-primary text-white p-3 fw-bold"><i class="uil uil-location-arrow me-1"></i> PHYSICAL LOCATION</div>
            <div class="card-body p-4">
                <p class="text-muted small mb-1 fw-bold">ADDRESS DETAILS</p>
                <!-- FIXED: Explicitly displaying address fields -->
                <div class="text-dark fw-semibold mb-3 fs-5">
                    <?php if(!empty($project['project_address'])): ?>
                        <?= esc($project['project_address']) ?><br>
                        <small class="text-muted"><?= esc($project['city']) ?>, <?= esc($project['state']) ?> - <?= esc($project['pin_code']) ?></small>
                    <?php else: ?>
                        <span class="text-muted italic">No address provided.</span>
                    <?php endif; ?>
                </div>
                <a href="<?= esc($project['location']) ?>" target="_blank" class="btn btn-outline-primary w-100 rounded-pill fw-bold"><i class="uil uil-external-link-alt me-1"></i> GOOGLE MAPS</a>
            </div>
            <div class="ratio ratio-16x9 border-top"><?= $project['map'] ?></div>
        </div>

        <div class="card border rounded-4 shadow-sm p-4">
            <h6 class="fw-bold text-primary mb-3 border-bottom pb-2">INVESTMENT SPECS</h6>
            <div class="d-flex justify-content-between mb-2"><span>Min Withdrawal</span><span class="fw-bold">₹ <?= number_format($project['min_withdrawal_value']) ?></span></div>
            <div class="d-flex justify-content-between mb-2"><span>Shared Profit %</span><span class="fw-bold"><?= $project['project_base_percent'] ?>%</span></div>
            <div class="d-flex justify-content-between"><span>Base Unit Cost</span><span class="fw-bold">₹ <?= number_format($project['unit_base_price']) ?></span></div>
        </div>
    </div>
</div>

<!-- Gallery Section -->
<div class="mt-5 mb-5">
    <h4 class="fw-bold mb-4">Project Gallery</h4>
    <?php 
        $imgs = is_string($project['project_images']) ? json_decode($project['project_images'], true) : $project['project_images'];
        if(!empty($imgs) && is_array($imgs)): 
    ?>
    <div class="row g-4">
        <?php foreach($imgs as $img): ?>
        <div class="col-md-3"><div class="gallery-item shadow-sm border"><img src="<?= esc($img) ?>" alt="Gallery"></div></div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="alert alert-light border text-center p-5 rounded-4"><i class="uil uil-images fa-2x mb-2 d-block"></i> No media uploaded for this project.</div>
    <?php endif; ?>
</div>