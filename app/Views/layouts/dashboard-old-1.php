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
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted text-uppercase fw-semibold mb-1" style="font-size: 0.75rem;">Credit Note Volume</h6>
                                <h5 class="mb-0 fw-bold text-dark"><?= $creditNoteVolume ?></h5>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3"
                                data-bs-toggle="modal" data-bs-target="#creditNotesModal"
                                title="View all used credit notes">
                                <i data-feather="list" style="width:14px;height:14px;" class="me-1"></i> Details
                            </button>
                        </div>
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

<!-- ===================== Credit Notes Modal ===================== -->
<div class="modal fade" id="creditNotesModal" tabindex="-1" aria-labelledby="creditNotesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">

            <!-- Header -->
            <div class="modal-header border-0 px-4 py-3" style="background: linear-gradient(135deg, #0d6efd 0%, #6610f2 100%);">
                <div class="d-flex align-items-center gap-2">
                    <div class="bg-white bg-opacity-25 rounded-3 p-2 d-flex align-items-center justify-content-center">
                        <i data-feather="file-minus" class="text-white" style="width:20px;height:20px;"></i>
                    </div>
                    <div>
                        <h5 class="modal-title text-white fw-bold mb-0" id="creditNotesModalLabel">Used Credit Notes</h5>
                        <small class="text-white-50">All credit notes applied against payments</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Stats Strip -->
            <div class="px-4 py-3 border-bottom bg-light d-flex flex-wrap gap-3 align-items-center justify-content-between">
                <div class="d-flex gap-3 flex-wrap">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-primary bg-opacity-10 text-primary fw-semibold px-3 py-2 rounded-pill" id="cn-count-badge">
                            <i data-feather="hash" style="width:13px;height:13px;" class="me-1"></i>
                            <span id="cn-total-count">—</span> Notes
                        </span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-success bg-opacity-10 text-success fw-semibold px-3 py-2 rounded-pill">
                            Total Volume: <span id="cn-total-volume" class="ms-1">—</span>
                        </span>
                    </div>
                </div>
                <!-- Search -->
                <div class="input-group" style="max-width: 280px;">
                    <span class="input-group-text bg-white border-end-0">
                        <i data-feather="search" style="width:15px;height:15px;" class="text-muted"></i>
                    </span>
                    <input type="text" id="cn-search" class="form-control border-start-0 ps-0" placeholder="Search by user, note #…" style="font-size:0.85rem;">
                </div>
            </div>

            <!-- Body -->
            <div class="modal-body p-0">
                <!-- Loading state -->
                <div id="cn-loading" class="d-flex flex-column align-items-center justify-content-center py-5">
                    <div class="spinner-border text-primary mb-3" role="status" style="width:2.5rem;height:2.5rem;"></div>
                    <p class="text-muted fw-semibold mb-0">Loading credit notes…</p>
                </div>

                <!-- Error state -->
                <div id="cn-error" class="d-none px-4 py-5 text-center">
                    <div class="bg-danger bg-opacity-10 rounded-3 d-inline-flex p-3 mb-3">
                        <i data-feather="alert-triangle" class="text-danger" style="width:28px;height:28px;"></i>
                    </div>
                    <p class="text-danger fw-semibold mb-1">Failed to load credit notes</p>
                    <small class="text-muted" id="cn-error-msg"></small>
                    <div class="mt-3">
                        <button class="btn btn-sm btn-outline-danger rounded-pill px-3" id="cn-retry-btn">
                            <i data-feather="refresh-cw" style="width:13px;height:13px;" class="me-1"></i> Retry
                        </button>
                    </div>
                </div>

                <!-- Empty state -->
                <div id="cn-empty" class="d-none px-4 py-5 text-center">
                    <div class="bg-secondary bg-opacity-10 rounded-3 d-inline-flex p-3 mb-3">
                        <i data-feather="inbox" class="text-secondary" style="width:28px;height:28px;"></i>
                    </div>
                    <p class="text-muted fw-semibold mb-0">No credit notes found</p>
                </div>

                <!-- Table -->
                <div id="cn-table-wrap" class="d-none">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size:0.875rem;">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th class="ps-4 fw-semibold text-muted text-uppercase" style="font-size:0.75rem; width:50px;">#</th>
                                    <th class="fw-semibold text-muted text-uppercase" style="font-size:0.75rem;">Credit Note #</th>
                                    <th class="fw-semibold text-muted text-uppercase" style="font-size:0.75rem;">User</th>
                                    <th class="fw-semibold text-muted text-uppercase" style="font-size:0.75rem;">Email</th>
                                    <th class="fw-semibold text-muted text-uppercase" style="font-size:0.75rem;">Amount</th>
                                    <th class="fw-semibold text-muted text-uppercase" style="font-size:0.75rem;">Applied On</th>
                                    <th class="fw-semibold text-muted text-uppercase pe-4" style="font-size:0.75rem;">Status</th>
                                </tr>
                            </thead>
                            <tbody id="cn-tbody"></tbody>
                        </table>
                    </div>
                    <!-- Pagination -->
                    <div class="d-flex align-items-center justify-content-between px-4 py-3 border-top bg-light">
                        <small class="text-muted" id="cn-page-info"></small>
                        <nav>
                            <ul class="pagination pagination-sm mb-0 gap-1" id="cn-pagination"></ul>
                        </nav>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="modal-footer border-0 bg-light px-4 py-3">
                <small class="text-muted me-auto">
                    <i data-feather="info" style="width:13px;height:13px;" class="me-1"></i>
                    Showing all credit notes applied against confirmed payments.
                </small>
                <button type="button" class="btn btn-secondary btn-sm rounded-pill px-4" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- ==================== End Credit Notes Modal =================== -->

<script>
(function () {
    'use strict';

    const ENDPOINT = '<?= site_url('dashboard/getCreditNotes') ?>';
    const PER_PAGE = 15;

    let allRows   = [];
    let filtered  = [];
    let currentPage = 1;

    /* ---- DOM shortcuts ---- */
    const $loading   = document.getElementById('cn-loading');
    const $error     = document.getElementById('cn-error');
    const $errorMsg  = document.getElementById('cn-error-msg');
    const $empty     = document.getElementById('cn-empty');
    const $tableWrap = document.getElementById('cn-table-wrap');
    const $tbody     = document.getElementById('cn-tbody');
    const $search    = document.getElementById('cn-search');
    const $pageInfo  = document.getElementById('cn-page-info');
    const $paginatn  = document.getElementById('cn-pagination');
    const $count     = document.getElementById('cn-total-count');
    const $volume    = document.getElementById('cn-total-volume');
    const $retryBtn  = document.getElementById('cn-retry-btn');

    function show(el)  { el.classList.remove('d-none'); }
    function hide(el)  { el.classList.add('d-none'); }

    function setState(state) {
        hide($loading); hide($error); hide($empty); hide($tableWrap);
        if (state === 'loading') show($loading);
        else if (state === 'error')  show($error);
        else if (state === 'empty')  show($empty);
        else if (state === 'table')  show($tableWrap);
    }

    /* ---- Fetch ---- */
    function fetchCreditNotes() {
        setState('loading');
        fetch(ENDPOINT, {
            method: 'GET',
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        })
        .then(r => r.ok ? r.json() : Promise.reject(r.statusText))
        .then(data => {
            if (!data.success) throw new Error(data.message || 'Server error');
            allRows = data.notes || [];
            filtered = [...allRows];
            updateSummary(data);
            currentPage = 1;
            render();
            // Re-init feather icons inside modal
            if (typeof feather !== 'undefined') feather.replace();
        })
        .catch(err => {
            $errorMsg.textContent = err;
            setState('error');
            if (typeof feather !== 'undefined') feather.replace();
        });
    }

    /* ---- Summary strip ---- */
    function updateSummary(data) {
        $count.textContent  = data.total_count  ?? allRows.length;
        $volume.textContent = data.total_volume ?? '—';
    }

    /* ---- Render table for current page ---- */
    function render() {
        if (filtered.length === 0) { setState('empty'); return; }
        setState('table');

        const totalPages = Math.ceil(filtered.length / PER_PAGE);
        const start = (currentPage - 1) * PER_PAGE;
        const pageRows = filtered.slice(start, start + PER_PAGE);

        $tbody.innerHTML = pageRows.map((row, idx) => {
            const statusClass = {
                'used':      'bg-success bg-opacity-10 text-success',
                'applied':   'bg-primary bg-opacity-10 text-primary',
                'cancelled': 'bg-danger  bg-opacity-10 text-danger',
                'pending':   'bg-warning bg-opacity-10 text-warning-emphasis',
            }[String(row.status).toLowerCase()] ?? 'bg-secondary bg-opacity-10 text-secondary';

            const statusLabel = row.status
                ? String(row.status).charAt(0).toUpperCase() + String(row.status).slice(1).toLowerCase()
                : 'N/A';

            return `<tr>
                <td class="ps-4 text-muted">${start + idx + 1}</td>
                <td class="fw-semibold text-primary">${esc(row.credit_note_number ?? row.note_number ?? '—')}</td>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center fw-bold"
                             style="width:32px;height:32px;font-size:0.75rem;">
                            ${initials(row.user_name)}
                        </div>
                        <span>${esc(row.user_name ?? '—')}</span>
                    </div>
                </td>
                <td class="text-muted">${esc(row.email ?? '—')}</td>
                <td class="fw-bold">${esc(row.amount ?? '—')}</td>
                <td class="text-muted">${formatDate(row.applied_at ?? row.created_at)}</td>
                <td class="pe-4"><span class="badge ${statusClass} fw-semibold px-3 py-2 rounded-pill">${statusLabel}</span></td>
            </tr>`;
        }).join('');

        renderPagination(totalPages);
        $pageInfo.textContent = `Showing ${start + 1}–${Math.min(start + PER_PAGE, filtered.length)} of ${filtered.length} records`;
        if (typeof feather !== 'undefined') feather.replace();
    }

    /* ---- Pagination ---- */
    function renderPagination(totalPages) {
        if (totalPages <= 1) { $paginatn.innerHTML = ''; return; }

        let html = '';

        // Prev
        html += `<li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
            <a class="page-link rounded-3" href="#" data-page="${currentPage - 1}">‹</a></li>`;

        // Pages (show window of 5)
        const start = Math.max(1, currentPage - 2);
        const end   = Math.min(totalPages, currentPage + 2);

        if (start > 1)         html += `<li class="page-item disabled"><span class="page-link">…</span></li>`;
        for (let p = start; p <= end; p++) {
            html += `<li class="page-item ${p === currentPage ? 'active' : ''}">
                <a class="page-link rounded-3" href="#" data-page="${p}">${p}</a></li>`;
        }
        if (end < totalPages)  html += `<li class="page-item disabled"><span class="page-link">…</span></li>`;

        // Next
        html += `<li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
            <a class="page-link rounded-3" href="#" data-page="${currentPage + 1}">›</a></li>`;

        $paginatn.innerHTML = html;
    }

    /* ---- Helpers ---- */
    function esc(str) {
        const d = document.createElement('div');
        d.textContent = str;
        return d.innerHTML;
    }

    function initials(name) {
        if (!name) return '?';
        return name.trim().split(/\s+/).map(w => w[0]).slice(0, 2).join('').toUpperCase();
    }

    function formatDate(dateStr) {
        if (!dateStr) return '—';
        try {
            return new Date(dateStr).toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' });
        } catch (e) { return dateStr; }
    }

    /* ---- Event listeners ---- */

    // Open modal → fetch once
    const modal = document.getElementById('creditNotesModal');
    let fetched = false;
    modal.addEventListener('show.bs.modal', function () {
        if (!fetched) { fetched = true; fetchCreditNotes(); }
    });
    modal.addEventListener('shown.bs.modal', function () {
        if (typeof feather !== 'undefined') feather.replace();
    });

    // Retry
    $retryBtn.addEventListener('click', function () { fetched = false; fetchCreditNotes(); fetched = true; });

    // Pagination click
    $paginatn.addEventListener('click', function (e) {
        e.preventDefault();
        const a = e.target.closest('a[data-page]');
        if (!a) return;
        const p = parseInt(a.dataset.page, 10);
        const totalPages = Math.ceil(filtered.length / PER_PAGE);
        if (p < 1 || p > totalPages) return;
        currentPage = p;
        render();
        modal.querySelector('.modal-body').scrollTop = 0;
    });

    // Live search
    let searchTimer;
    $search.addEventListener('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
            const q = this.value.trim().toLowerCase();
            filtered = q
                ? allRows.filter(r =>
                    (r.user_name         || '').toLowerCase().includes(q) ||
                    (r.email             || '').toLowerCase().includes(q) ||
                    (r.credit_note_number || r.note_number || '').toLowerCase().includes(q)
                  )
                : [...allRows];
            currentPage = 1;
            render();
        }, 280);
    });

})();
</script>