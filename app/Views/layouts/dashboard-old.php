<!-- Admin Dashboard View -->
<!-- <style>
    /* Modern Admin Dashboard Styles */
    .modern-card {
        border: none;
        border-radius: 1.25rem !important;
        box-shadow: 0 4px 20px rgba(0,0,0,0.04) !important;
        background: #fff;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .modern-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.08) !important;
    }
    .card-header-colored {
        border-bottom: 1px solid rgba(0,0,0,0.05) !important;
        border-top-left-radius: 1.25rem !important;
        border-top-right-radius: 1.25rem !important;
    }
    .card-title-text {
        font-weight: 700 !important;
    }
</style> -->
<style>
    /* Modern Admin Dashboard Styles */
    .modern-card {
        border: none;
        border-radius: 1.25rem !important;
        box-shadow: 0 4px 20px rgba(0,0,0,0.04) !important;
        background: #fff;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .modern-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.08) !important;
    }
    .card-header-colored {
        border-bottom: 1px solid rgba(0,0,0,0.05) !important;
        border-top-left-radius: 1.25rem !important;
        border-top-right-radius: 1.25rem !important;
    }
    .bg-soft-primary { background-color: rgba(13, 110, 253, 0.1); }
    .bg-soft-success { background-color: rgba(25, 135, 84, 0.1); }
    .bg-soft-warning { background-color: rgba(255, 193, 7, 0.1); }
    .bg-soft-danger { background-color: rgba(220, 53, 69, 0.1); }
    .bg-soft-info { background-color: rgba(13, 202, 240, 0.1); }
</style>

<!-- Banner Section -->
<?php if (!empty($activeBanners)): $banner = $activeBanners[0]; ?>
<div class="row mb-4">
    <div class="col-12">
        <div class="banner-container bg-primary rounded-4 overflow-hidden shadow-sm position-relative">
            <img src="<?= isset($banner['image_path']) ? base_url($banner['image_path']) : '' ?>" alt="Main Project Banner" class="img-fluid w-100 opacity-75" style="max-height: 200px; object-fit: cover;">
            <div class="banner-content position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: linear-gradient(90deg, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.3) 100%);">
                <div class="p-4">
                    <h2 class="project-name text-white fw-bold mb-2"><?= esc($banner['heading'] ?? '') ?></h2>
                    <p class="project-description text-white-50 fs-6 mb-3 d-none d-md-block" style="max-width: 600px;"><?= esc($banner['content'] ?? '') ?></p>
                    <?php if (!empty($banner['link_url'])): ?>
                        <a class="btn btn-warning btn-sm px-3 py-2 fw-bold shadow-sm rounded-pill" href="<?= esc($banner['link_url']) ?>">
                            Explore Now <i data-feather="arrow-right" class="icon-sm ms-1"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Top 6 Stat Cards -->
<div class="row g-3 mb-4">
    <!-- Units Available -->
    <div class="col-xl-2 col-lg-4 col-md-6">
        <div class="card modern-card border-0 shadow-sm h-100 p-2">
            <div class="card-body p-3 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <p class="text-muted fw-bold mb-0 text-uppercase" style="font-size: 0.75rem;">Units Available</p>
                    <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-circle" style="width: 42px; height: 42px;">
                        <i data-feather="box" style="width: 20px; height: 20px;"></i>
                    </div>
                </div>
                <h3 class="fw-bold text-dark mb-0 fs-3"><?= $balanceunits ?></h3>
            </div>
        </div>
    </div>

    <!-- Units Sold -->
    <div class="col-xl-2 col-lg-4 col-md-6">
        <div class="card modern-card border-0 shadow-sm h-100 p-2">
            <div class="card-body p-3 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <p class="text-muted fw-bold mb-0 text-uppercase" style="font-size: 0.75rem;">Units Sold</p>
                    <div class="d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success rounded-circle" style="width: 42px; height: 42px;">
                        <i data-feather="shopping-cart" style="width: 20px; height: 20px;"></i>
                    </div>
                </div>
                <div>
                    <h3 class="fw-bold text-dark mb-1 fs-3"><?= $totalSold ?></h3>
                    <div class="badge bg-success bg-opacity-10 text-success fw-bold" style="font-size: 1rem;">Today: <?= $todaysSold ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Commission -->
    <div class="col-xl-2 col-lg-4 col-md-6">
        <div class="card modern-card border-0 shadow-sm h-100 p-2">
            <div class="card-body p-3 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <p class="text-muted fw-bold mb-0 text-uppercase" style="font-size: 0.75rem;">Commission</p>
                    <div class="d-inline-flex align-items-center justify-content-center bg-warning bg-opacity-10 text-warning-emphasis rounded-circle" style="width: 42px; height: 42px;">
                        <span style="font-size: 20px; font-weight: 700;">₹</span>
                    </div>
                </div>
                <div>
                    <h3 class="fw-bold text-dark mb-1 fs-4"><?= $totalCommission ?></h3>
                    <div class="badge bg-danger bg-opacity-10 text-success fw-bold" style="font-size: 1rem;">EARNED</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Withdrawal Done -->
    <div class="col-xl-2 col-lg-4 col-md-6">
        <div class="card modern-card border-0 shadow-sm h-100 p-2">
            <div class="card-body p-3 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <p class="text-muted fw-bold mb-0 text-uppercase" style="font-size: 0.75rem;">Withdrawals</p>
                    <div class="d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger rounded-circle" style="width: 42px; height: 42px;">
                        <i data-feather="arrow-down" style="width: 20px; height: 20px;"></i>
                    </div>
                </div>
                <div>
                    <h3 class="fw-bold text-dark mb-1 fs-4"><?= $withdrawalDone ?></h3>
                    <div class="badge bg-danger bg-opacity-10 text-danger fw-bold" style="font-size: 1rem;">DONE</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Team Volume -->
    <div class="col-xl-2 col-lg-4 col-md-6">
        <div class="card modern-card border-0 shadow-sm h-100 p-2">
            <div class="card-body p-3 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <p class="text-muted fw-bold mb-0 text-uppercase" style="font-size: 0.75rem;">Team Volume</p>
                    <div class="d-inline-flex align-items-center justify-content-center bg-info bg-opacity-10 text-info-emphasis rounded-circle" style="width: 42px; height: 42px;">
                        <i data-feather="bar-chart-2" style="width: 20px; height: 20px;"></i>
                    </div>
                </div>
                <h3 class="fw-bold text-dark mb-0 fs-4"><?= $totalTeamVolume ?></h3>
            </div>
        </div>
    </div>

    <!-- Total Verified Members -->
    <div class="col-xl-2 col-lg-4 col-md-6">
        <div class="card modern-card border-0 shadow-sm h-100 p-2">
            <div class="card-body p-3 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <p class="text-muted fw-bold mb-0 text-uppercase" style="font-size: 0.75rem;">Members</p>
                    <div class="d-inline-flex align-items-center justify-content-center bg-secondary bg-opacity-10 text-secondary-emphasis rounded-circle" style="width: 42px; height: 42px;">
                        <i data-feather="users" style="width: 20px; height: 20px;"></i>
                    </div>
                </div>
                <h3 class="fw-bold text-dark mb-0 fs-3"><?= $totusers ?></h3>
            </div>
        </div>
    </div>
</div>

<!-- Detailed Metrics Sections (Adjusted Row Height & Comfortable Padding) -->
<div class="row g-3 mb-4">
    <!-- Volume Column -->
    <div class="col-xl-4">
        <div class="card modern-card h-100">
            <div class="card-header bg-warning-subtle text-warning-emphasis card-header-colored p-3">
                <h6 class="card-title mb-0 d-flex align-items-center card-title-text" style="font-size: 0.95rem;">
                    <i data-feather="bar-chart-2" class="me-2 text-warning" style="width: 20px; height: 20px;"></i> Volume Analytics
                </h6>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush rounded-bottom-4">
                    <div class="list-group-item p-3 border-0 border-bottom">
                        <h6 class="text-muted text-uppercase fw-semibold mb-1" style="font-size: 0.75rem;">Total Team Volume</h6>
                        <h5 class="mb-0 fw-bold text-dark"><?= $totalTeamVolume ?></h5>
                    </div>
                    <div class="list-group-item p-3 border-0 border-bottom">
                        <h6 class="text-muted text-uppercase fw-semibold mb-1" style="font-size: 0.75rem;">Team Volume Today</h6>
                        <h5 class="mb-0 fw-bold text-dark"><?= $todaysTeamVolume; ?></h5>
                    </div>
                    <div class="list-group-item p-3 border-0 border-bottom bg-danger-subtle text-danger-emphasis">
                        <h6 class="text-danger text-uppercase fw-semibold mb-1" style="font-size: 0.75rem;">Unverified Revenue</h6>
                        <h5 class="mb-0 fw-bold text-danger"><?= $totalUnverifiedRevenue ?></h5>
                    </div>
                    <div class="list-group-item p-3 border-0">
                        <h6 class="text-muted text-uppercase fw-semibold mb-1" style="font-size: 0.75rem;">Credit Note Volume</h6>
                        <h5 class="mb-0 fw-bold text-dark"><?= $creditNoteVolume ?></h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Income Column -->
    <div class="col-xl-4">
        <div class="card modern-card h-100">
            <div class="card-header bg-success-subtle text-success-emphasis card-header-colored p-3">
                <h6 class="card-title mb-0 d-flex align-items-center card-title-text" style="font-size: 0.95rem;">
                    <i data-feather="pie-chart" class="me-2 text-success" style="width: 20px; height: 20px;"></i> Income Distribution
                </h6>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush rounded-bottom-4">
                    <div class="list-group-item p-3 border-0 border-bottom">
                        <h6 class="text-muted text-uppercase fw-semibold mb-1" style="font-size: 0.75rem;">Direct Income (Till Date)</h6>
                        <h5 class="mb-0 fw-bold text-dark"><?= $directIncome ?></h5>
                    </div>
                    <div class="list-group-item p-3 border-0 border-bottom">
                        <h6 class="text-muted text-uppercase fw-semibold mb-1" style="font-size: 0.75rem;">Passup Income</h6>
                        <h5 class="mb-0 fw-bold text-dark"><?= $passUpIncome ?></h5>
                    </div>
                    <div class="list-group-item p-3 border-0 border-bottom">
                        <h6 class="text-muted text-uppercase fw-semibold mb-1" style="font-size: 0.75rem;">Rank Income / Rewards</h6>
                        <h5 class="mb-0 fw-bold text-dark"><?= $rankIncome ?></h5>
                    </div>
                    <div class="list-group-item p-3 border-0">
                        <h6 class="text-muted text-uppercase fw-semibold mb-1" style="font-size: 0.75rem;">Total Royalty Income</h6>
                        <h5 class="mb-0 fw-bold text-dark"><?= $lifeTimeIncome ?></h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Withdrawal Column -->
    <div class="col-xl-4">
        <div class="card modern-card h-100">
            <div class="card-header bg-danger-subtle text-danger-emphasis card-header-colored p-3">
                <h6 class="card-title mb-0 d-flex align-items-center card-title-text" style="font-size: 0.95rem;">
                    <i data-feather="credit-card" class="me-2 text-danger" style="width: 20px; height: 20px;"></i> Withdrawal Status
                </h6>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush rounded-bottom-4">
                    <div class="list-group-item p-3 border-0 border-bottom">
                        <h6 class="text-muted text-uppercase fw-semibold mb-1" style="font-size: 0.75rem;">Combined Withdrawal Amount</h6>
                        <h5 class="mb-0 fw-bold text-dark"><?= $totalWithdrawal; ?></h5>
                    </div>
                    <div class="list-group-item p-3 border-0 border-bottom bg-success-subtle">
                        <h6 class="text-success text-uppercase fw-semibold mb-1" style="font-size: 0.75rem;">Combined Withdrawal Done</h6>
                        <h5 class="mb-0 fw-bold text-success"><?= $withdrawalDone ?></h5>
                    </div>
                    <div class="list-group-item p-3 border-0 border-bottom bg-light">
                        <h6 class="text-muted text-uppercase fw-semibold mb-1" style="font-size: 0.75rem;">Amount Available</h6>
                        <h5 class="mb-0 fw-bold text-primary"><?= $withdrawalBalance ?></h5>
                    </div>
                    <div class="list-group-item p-3 border-0">
                        <h6 class="text-muted text-uppercase fw-semibold mb-1" style="font-size: 0.75rem;">Pending / Processing</h6>
                        <div class="d-flex align-items-baseline">
                            <h5 class="mb-0 fw-bold text-danger me-2"><?= $newUserWithdrawalRequestCount ?></h5>
                            <span class="text-muted fw-semibold" style="font-size: 0.85rem;">(<?= $newUserWithdrawalRequest ?>)</span> 
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Registry Details Overview (Comfortable Space Configuration) -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card modern-card">
            <div class="card-header bg-white border-bottom p-4" style="border-top-left-radius: 1.25rem; border-top-right-radius: 1.25rem;">
                <h5 class="card-title mb-0 d-flex align-items-center card-title-text" style="font-size: 1rem;"><i data-feather="file-text" class="text-info me-2" style="width: 20px; height: 20px;"></i> Registry Details Overview</h5>
            </div>
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col-md-3 text-center border-end">
                        <div id="session-os" class="apex-charts" data-colors="#5369f8,#43d39e,#f3f4f7"></div>
                        <p class="text-muted mt-2 fw-semibold" style="font-size: 0.85rem;">Distribution Chart</p>
                    </div>
                    <div class="col-md-3 p-4 border-end">
                        <div class="mb-3 pb-3 border-bottom">
                            <h6 class="text-muted text-uppercase fw-semibold mb-2" style="font-size: 0.75rem;">Request in Process</h6>
                            <h4 class="fw-bold text-dark mb-0">0</h4>
                        </div>
                        <div class="mb-3 pb-3 border-bottom">
                            <h6 class="text-muted text-uppercase fw-semibold mb-2" style="font-size: 0.75rem;">Process Done</h6>
                            <h4 class="fw-bold text-dark mb-0">0</h4>
                        </div>
                        <div>
                            <h6 class="text-muted text-uppercase fw-semibold mb-2" style="font-size: 0.75rem;">Process Pending</h6>
                            <h4 class="fw-bold text-dark mb-0">0</h4>
                        </div>
                    </div>
                    <div class="col-md-3 p-4 border-end">
                        <div class="mb-3 pb-3 border-bottom">
                            <h6 class="text-muted text-uppercase fw-semibold mb-2" style="font-size: 0.75rem;">Registry Done</h6>
                            <h4 class="fw-bold text-dark mb-0">0</h4>
                        </div>
                        <div class="mb-3 pb-3 border-bottom">
                            <h6 class="text-muted text-uppercase fw-semibold mb-2" style="font-size: 0.75rem;">Registry Received</h6>
                            <h4 class="fw-bold text-dark mb-0">0</h4>
                        </div>
                        <div>
                            <h6 class="text-muted text-uppercase fw-semibold mb-2" style="font-size: 0.75rem;">Registry Scanned</h6>
                            <h4 class="fw-bold text-dark mb-0">0</h4>
                        </div>
                    </div>
                    <div class="col-md-3 p-4">
                        <div class="mb-3 pb-3 border-bottom">
                            <h6 class="text-muted text-uppercase fw-semibold mb-2" style="font-size: 0.75rem;">Registry Uploaded</h6>
                            <h4 class="fw-bold text-dark mb-0">0</h4>
                        </div>
                        <div class="mb-3 pb-3 border-bottom">
                            <h6 class="text-muted text-uppercase fw-semibold mb-2" style="font-size: 0.75rem;">Registry Delivered</h6>
                            <h4 class="fw-bold text-dark mb-0">0</h4>
                        </div>
                        <div>
                            <h6 class="text-muted text-uppercase fw-semibold mb-2" style="font-size: 0.75rem;">Delivery Pending</h6>
                            <h4 class="fw-bold text-dark mb-0">0</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Registry Details Overview Card -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card modern-card overflow-hidden">
            <div class="card-header bg-white py-3 border-bottom">
                <div class="d-flex align-items-center">
                    <div class="bg-soft-info p-2 rounded-3 me-3">
                        <i class="bi bi-journal-text text-info fs-4"></i>
                    </div>
                    <h5 class="card-title mb-0 fw-bold">Registry Details Overview</h5>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="row g-0">
                    <!-- Column 1: Verification Stats -->
                    <div class="col-md-4 p-4 border-end">
                        <div class="mb-3 pb-3 border-bottom">
                            <h6 class="text-muted text-uppercase fw-semibold mb-2" style="font-size: 0.75rem;">Total Registry</h6>
                            <h4 class="fw-bold text-dark mb-0"><?= $registryStats['total'] ?? 0 ?></h4>
                        </div>
                        <div class="mb-3 pb-3 border-bottom">
                            <h6 class="text-muted text-uppercase fw-semibold mb-2" style="font-size: 0.75rem;">Verified Registry</h6>
                            <h4 class="fw-bold text-dark mb-0"><?= $registryStats['verified'] ?? 0 ?></h4>
                        </div>
                        <div>
                            <h6 class="text-muted text-uppercase fw-semibold mb-2" style="font-size: 0.75rem;">Pending Verification</h6>
                            <h4 class="fw-bold text-dark mb-0"><?= $registryStats['pending_verif'] ?? 0 ?></h4>
                        </div>
                    </div>
                    
                    <!-- Column 2: Scheduling Stats -->
                    <div class="col-md-4 p-4 border-end">
                        <div class="mb-3 pb-3 border-bottom">
                            <h6 class="text-muted text-uppercase fw-semibold mb-2" style="font-size: 0.75rem;">Registry Scheduled</h6>
                            <h4 class="fw-bold text-dark mb-0"><?= $registryStats['scheduled'] ?? 0 ?></h4>
                        </div>
                        <div class="mb-3 pb-3 border-bottom">
                            <h6 class="text-muted text-uppercase fw-semibold mb-2" style="font-size: 0.75rem;">Registry Rescheduled</h6>
                            <h4 class="fw-bold text-dark mb-0"><?= $registryStats['rescheduled'] ?? 0 ?></h4>
                        </div>
                        <div>
                            <h6 class="text-muted text-uppercase fw-semibold mb-2" style="font-size: 0.75rem;">Registry Cancelled</h6>
                            <h4 class="fw-bold text-dark mb-0"><?= $registryStats['cancelled'] ?? 0 ?></h4>
                        </div>
                    </div>
                    
                    <!-- Column 3: Delivery Stats -->
                    <div class="col-md-4 p-4">
                        <div class="mb-3 pb-3 border-bottom">
                            <h6 class="text-muted text-uppercase fw-semibold mb-2" style="font-size: 0.75rem;">Registry Received</h6>
                            <h4 class="fw-bold text-dark mb-0"><?= $registryStats['received'] ?? 0 ?></h4>
                        </div>
                        <div class="mb-3 pb-3 border-bottom">
                            <h6 class="text-muted text-uppercase fw-semibold mb-2" style="font-size: 0.75rem;">Registry Delivered</h6>
                            <h4 class="fw-bold text-dark mb-0"><?= $registryStats['delivered'] ?? 0 ?></h4>
                        </div>
                        <div>
                            <h6 class="text-muted text-uppercase fw-semibold mb-2" style="font-size: 0.75rem;">Delivery Pending</h6>
                            <h4 class="fw-bold text-dark mb-0"><?= $registryStats['delivery_pending'] ?? 0 ?></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>