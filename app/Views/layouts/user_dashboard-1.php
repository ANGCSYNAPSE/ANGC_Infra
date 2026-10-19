<!-- Modals CSS & Custom Dashboard Styles -->
<style>
    .modal-backdrop { opacity: 1 !important; background-color: rgba(20, 165, 248, 0.9) !important; }
    .custom-checkbox { width: 1.5rem; height: 1.5rem; border: 2px solid #adb5bd !important; cursor: pointer; border-radius: 0.3rem; }
    .custom-checkbox:checked { background-color: #0d6efd; border-color: #0d6efd !important; }
    .income-list-item { cursor: pointer; transition: all 0.2s ease-in-out; border-left: 4px solid transparent !important; }
    .income-list-item:hover { background-color: #f8f9fa !important; border-left-color: #dee2e6 !important; }
    .income-list-item:has(input:checked) { background-color: #f0f7ff !important; border-left-color: #0d6efd !important; }
    .list-group::-webkit-scrollbar { width: 6px; }
    .list-group::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 4px; }
    .list-group::-webkit-scrollbar-thumb { background: #c1c1c1; border-radius: 4px; }
    .list-group::-webkit-scrollbar-thumb:hover { background: #a8a8a8; }
    
    /* Modern Dashboard Redesign Styles matching Screenshot */
    .welcome-card-bg {
        background-color: #5b6af8;
        border-radius: 1rem !important;
        box-shadow: 0 8px 25px rgba(91, 106, 248, 0.2) !important;
    }
    .welcome-badge {
        color: #5b6af8 !important;
        border-radius: 20px !important;
        font-weight: 700;
        padding: 0.35rem 1rem !important;
        font-size: 0.75rem;
    }
    .modern-card {
        border: none;
        border-radius: 1rem !important;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03) !important;
        background: #fff;
    }
    .trend-icon-yellow {
        color: #ffbe0b !important;
        stroke-width: 3px;
    }
    .card-header-colored {
        border-bottom: 1px solid rgba(0,0,0,0.05) !important;
        border-top-left-radius: 1rem !important;
        border-top-right-radius: 1rem !important;
    }
    .card-title-text {
        font-weight: 700 !important;
        font-size: 1rem;
    }
    .compact-list-item {
        padding: 0.75rem 1rem !important; /* Tighter padding for list items */
    }
</style>

<!-- Banner Section -->
<?php if (!empty($activeBanners)): $banner = $activeBanners[0]; ?>
<div class="row mb-3">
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

<!-- App Promo Section (Conditional) -->
<?php if (isset($appstatus) && $appstatus !== 'false'): ?>
<div class="row mb-3">
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card modern-card bg-primary-subtle border-0 shadow-sm">
            <div class="card-body d-flex align-items-center p-3">
                <div class="me-3 bg-white p-2 rounded-3 shadow-sm">
                    <img alt="App QR" loading="lazy" width="50" height="50" src="https://i.imgur.com/8t34Fvj.jpg" class="rounded">
                </div>
                <div>
                    <h6 class="fw-bold text-primary mb-1">Download the App</h6>
                    <p class="text-muted small mb-0" style="font-size: 0.75rem;">Scan the QR code to get the app on your mobile device instantly.</p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Top Stat Cards (5 Cards in a Single Row) -->
<div class="row g-3 mb-4">
    
    <!-- Welcome Card (Spans 4 columns) -->
    <div class="col-xl-4 col-lg-12 col-md-12">
        <div class="card welcome-card-bg text-white position-relative overflow-hidden h-100 d-flex flex-column">
            <div class="card-body position-relative z-1 p-4 d-flex flex-column justify-content-between flex-grow-1">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h4 class="text-white fw-bold mb-0 text-truncate pe-2"><?= esc(session()->get('name')); ?></h4>
                    <span class="badge bg-white welcome-badge shadow-sm" style="font-size: 0.65rem; padding: 0.25rem 0.6rem !important;">Welcome! 🎉</span>
                </div>
                
                <div>
                    <h3 class="text-white fw-bold mb-1" style="font-size: 1.6rem;"><?= $totalTeamVolume; ?></h3>
                    <p class="text-white-50 mb-0" style="font-size: 0.85rem;">Team volume (24h)</p>
                </div>
                
                <div class="d-flex align-items-center mt-3">
                    <?php if($totalTeamVolumeRaw > 0): ?>
                        <i data-feather="trending-up" class="icon-sm trend-icon-yellow me-2"></i>
                        <p class="mb-0 fw-medium" style="color: rgba(255,255,255,0.85); font-size: 0.85rem;">Great increase! 🚀</p>
                    <?php else: ?>
                        <i data-feather="target" class="icon-sm trend-icon-yellow me-2"></i>
                        <p class="mb-0 fw-medium" style="color: rgba(255,255,255,0.85); font-size: 0.85rem;">Push for growth! 🚀</p>
                    <?php endif; ?>
                </div>
            </div>
            <!-- Decorative Trophy Image -->
            <img src="<?= base_url('assets/images/trophy.png') ?>" class="position-absolute bottom-0 end-0 me-2 mb-2" height="110" style="z-index: 0; filter: drop-shadow(0px 8px 12px rgba(0,0,0,0.25)); opacity: 0.85;" alt="Trophy" />
        </div>
    </div>

    <!-- Total Income Card (Spans 2 columns) -->
    <div class="col-xl-2 col-lg-3 col-md-6">
        <div class="card modern-card border-0 shadow-sm h-100">
            <div class="card-body p-3 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-inline-flex align-items-center justify-content-center border border-primary text-primary rounded-3 mb-3" style="width: 36px; height: 36px; border-width: 2px !important;">
                        <i data-feather="plus" style="stroke-width: 3px; width: 18px; height: 18px;"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-1" style="font-size: 1.35rem;"><?= $totalIncome ?></h3>
                    <p class="text-muted mb-0 fw-bold" style="font-size: 0.75rem; text-transform: uppercase;">Total Income</p>
                </div>
                <div class="mt-3">
                    <span class="badge bg-success text-white rounded px-2 py-1 fw-bold" style="font-size: 0.65rem; letter-spacing: 0.5px;">EARNED</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Withdrawan Amount Card (Spans 2 columns) -->
    <div class="col-xl-2 col-lg-3 col-md-6">
        <div class="card modern-card border-0 shadow-sm h-100">
            <div class="card-body p-3 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-inline-flex align-items-center justify-content-center border border-danger text-danger rounded-3 mb-3" style="width: 36px; height: 36px; border-width: 2px !important;">
                        <i data-feather="minus" style="stroke-width: 3px; width: 18px; height: 18px;"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-1" style="font-size: 1.35rem;"><?= $withdrawalDone ?></h3>
                    <p class="text-muted mb-0 fw-bold" style="font-size: 0.75rem; text-transform: uppercase;">Withdrawan Amount</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Team Volume Card (Restored - Spans 2 columns) -->
    <div class="col-xl-2 col-lg-3 col-md-6">
        <div class="card modern-card border-0 shadow-sm h-100">
            <div class="card-body p-3 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-inline-flex align-items-center justify-content-center border border-info text-info rounded-3 mb-3" style="width: 36px; height: 36px; border-width: 2px !important;">
                        <i data-feather="bar-chart-2" style="stroke-width: 3px; width: 18px; height: 18px;"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-1" style="font-size: 1.35rem;"><?= $totalTeamVolume ?></h3>
                    <p class="text-muted mb-0 fw-bold" style="font-size: 0.75rem; text-transform: uppercase;">Total Team Volume</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Verified Members Card (Spans 2 columns) -->
    <div class="col-xl-2 col-lg-3 col-md-6">
        <div class="card modern-card border-0 shadow-sm h-100">
            <div class="card-body p-3 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-inline-flex align-items-center justify-content-center border border-success text-success rounded-3 mb-3" style="width: 36px; height: 36px; border-width: 2px !important;">
                        <i data-feather="users" style="stroke-width: 3px; width: 18px; height: 18px;"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-1" style="font-size: 1.35rem;"><?= $totTeamusers ?></h3>
                    <p class="text-muted mb-0 fw-bold" style="font-size: 0.75rem; text-transform: uppercase;">Verified Members</p>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Detailed Metrics Sections (Tighter Paddings) -->
<div class="row g-3 mb-4">
    <!-- Volume Column -->
    <div class="col-xl-4">
        <div class="card modern-card h-100">
            <div class="card-header bg-warning-subtle text-warning-emphasis card-header-colored p-3">
                <h6 class="card-title mb-0 d-flex align-items-center card-title-text fs-6">
                    <i data-feather="bar-chart-2" class="me-2 text-warning icon-sm"></i> My Volume
                </h6>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush rounded-bottom-4">
                    <div class="list-group-item p-3 border-0 border-bottom">
                        <h6 class="text-muted text-uppercase fw-semibold mb-1" style="font-size: 0.70rem;">Total Team Volume</h6>
                        <h4 class="mb-0 fw-bold text-dark"><?= $totalTeamVolume ?></h4>
                    </div>
                    <div class="list-group-item p-3 border-0 border-bottom">
                        <h6 class="text-muted text-uppercase fw-semibold mb-1" style="font-size: 0.70rem;">Team Volume Today</h6>
                        <h4 class="mb-0 fw-bold text-dark"><?= $todaysTeamVolume; ?></h4>
                    </div>
                    <div class="list-group-item p-3 border-0 border-bottom bg-danger-subtle text-danger-emphasis">
                        <h6 class="text-danger text-uppercase fw-semibold mb-1" style="font-size: 0.70rem;">Unverified Revenue</h6>
                        <h4 class="mb-0 fw-bold text-danger"><?= $totalUnverifiedRevenue ?></h4>
                    </div>
                    <div class="list-group-item p-3 border-0">
                        <h6 class="text-muted text-uppercase fw-semibold mb-1" style="font-size: 0.70rem;">Self Purchase</h6>
                        <h4 class="mb-0 fw-bold text-dark"><?= $selfPurchase ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Income Column -->
    <div class="col-xl-4">
        <div class="card modern-card h-100">
            <div class="card-header bg-success-subtle text-success-emphasis card-header-colored p-3">
                <h6 class="card-title mb-0 d-flex align-items-center card-title-text fs-6">
                    <i data-feather="pie-chart" class="me-2 text-success icon-sm"></i> Income Portfolio
                </h6>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush rounded-bottom-4">
                    <div class="list-group-item p-3 border-0 border-bottom">
                        <h6 class="text-muted text-uppercase fw-semibold mb-1" style="font-size: 0.70rem;">Direct Income (Till Date)</h6>
                        <h4 class="mb-0 fw-bold text-dark"><?= $directIncome ?></h4>
                    </div>
                    <div class="list-group-item p-3 border-0 border-bottom">
                        <h6 class="text-muted text-uppercase fw-semibold mb-1" style="font-size: 0.70rem;">Passup Income</h6>
                        <h4 class="mb-0 fw-bold text-dark"><?= $passUpIncome ?></h4>
                    </div>
                    <div class="list-group-item p-3 border-0 border-bottom">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted text-uppercase fw-semibold mb-1" style="font-size: 0.70rem;">Latest Rewards</h6>
                                <h4 class="mb-0 fw-bold text-dark"><?= $latestReward ?></h4>
                            </div>
                            <?php if ($latestReward != 'Rewards Upcoming!'): ?>
                                <a href="/income/rankincome" class="btn btn-sm btn-outline-warning shadow-sm rounded-pill fw-bold" style="padding: 0.3rem 0.8rem;">View All</a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="list-group-item p-3 border-0">
                        <h6 class="text-muted text-uppercase fw-semibold mb-1" style="font-size: 0.70rem;">Total Royalty Earned</h6>
                        <h4 class="mb-0 fw-bold text-dark"><?= $lifeTimeIncome ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Withdrawal Column -->
    <div class="col-xl-4">
        <div class="card modern-card h-100">
            <div class="card-header bg-danger-subtle text-danger-emphasis card-header-colored p-3">
                <h6 class="card-title mb-0 d-flex align-items-center card-title-text fs-6">
                    <i data-feather="credit-card" class="me-2 text-danger icon-sm"></i> Wallet & Withdrawals
                </h6>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush rounded-bottom-4">
                    <div class="list-group-item p-3 border-0 border-bottom">
                        <h6 class="text-muted text-uppercase fw-semibold mb-1" style="font-size: 0.70rem;">Total Withdrawal Amount</h6>
                        <h4 class="mb-0 fw-bold text-dark"><?= $totalWithdrawal; ?></h4>
                    </div>
                    <div class="list-group-item p-3 border-0 border-bottom bg-success-subtle">
                        <h6 class="text-success text-uppercase fw-semibold mb-1" style="font-size: 0.70rem;">Total Withdrawal Done</h6>
                        <h4 class="mb-0 fw-bold text-success"><?= $withdrawalDone ?></h4>
                    </div>
                    <div class="list-group-item p-3 border-0 border-bottom bg-light">
                        <h6 class="text-muted text-uppercase fw-semibold mb-1" style="font-size: 0.70rem;">Available to Withdraw</h6>
                        <div class="d-flex align-items-center justify-content-between">
                            <h4 class="mb-0 fw-bold text-primary"><?= $withdrawalBalance ?></h4>
                            <?php if ($rawWithdrawalBalance > 500): ?>
                                <?php if ($bankCount >= 1): ?>
                                    <button class="btn btn-primary btn-sm shadow-sm fw-bold rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#withdrawalModal" data-user-id="<?= $user['id'] ?>">
                                        Withdraw <i data-feather="chevron-right" class="icon-sm" style="width: 14px;"></i>
                                    </button>
                                <?php else: ?>
                                    <button class="btn btn-warning btn-sm shadow-sm fw-bold rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#addBankModal">
                                        Add Bank <i data-feather="plus" class="icon-sm" style="width: 14px;"></i>
                                    </button>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="list-group-item p-3 border-0">
                        <h6 class="text-muted text-uppercase fw-semibold mb-1" style="font-size: 0.70rem;">Pending / Processing</h6>
                        <div class="d-flex align-items-baseline">
                            <h4 class="mb-0 fw-bold text-danger me-2"><?= $newUserWithdrawalRequestCount ?></h4>
                            <span class="text-muted fw-semibold fs-6">(<?= $newUserWithdrawalRequest; ?>)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Team Volume Details -->
<?php  if(esc(session()->get('role_name')) == 'User'): ?>
<div class="mb-4">
    <h6 class="fw-bold text-dark mb-3 fs-6"><i data-feather="git-merge" class="text-secondary icon-sm me-1"></i> Teams & Volumes Breakdown</h6>
    <div class="row g-3">
        <div class="col-md-6 col-xl-4">
            <a href="<?= (($unVerifiedUsers > 0) && (esc(session()->get('role_name')) == 'User'))? site_url('users/Team70percent'): 'javascript:void(0);' ?>" class="text-decoration-none">
                <div class="card modern-card bg-primary-subtle border-0 shadow-sm h-100">
                    <div class="card-body p-3">
                        <span class="badge bg-primary rounded-pill mb-2 px-2 py-1 shadow-sm" style="font-size: 0.65rem;">Power Leg (70%)</span>
                        <h4 class="mb-2 fw-bold text-dark"><?= $powerLeg; ?></h4>
                        <p class="text-muted mb-1" style="font-size: 0.8rem;"><i data-feather="activity" class="text-primary me-1" style="width: 14px;"></i> 100% Vol: <span class="fw-semibold text-dark"><?= $powerLegFull; ?></span></p>
                        <p class="text-muted mb-0" style="font-size: 0.8rem;"><i data-feather="user" class="text-primary me-1" style="width: 14px;"></i> User: <span class="fw-semibold text-dark"><?= $powerLegName; ?></span></p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xl-4">
            <a href="<?= (($unVerifiedUsers > 0) && (esc(session()->get('role_name')) == 'User'))? site_url('users/Team100percent'): 'javascript:void(0);' ?>" class="text-decoration-none">
                <div class="card modern-card bg-info-subtle border-0 shadow-sm h-100">
                    <div class="card-body p-3">
                        <span class="badge bg-info rounded-pill mb-2 px-2 py-1 text-dark shadow-sm" style="font-size: 0.65rem;">Other Members</span>
                        <h4 class="mb-2 fw-bold text-dark"><?= $weakLegs; ?></h4>
                        <p class="text-muted mb-0 mt-3" style="font-size: 0.8rem;"><i data-feather="users" class="text-info me-1" style="width: 14px;"></i> All Other Teams Combined</p>
                    </div>
                </div>
            </a>
        </div>    
    </div>
</div>
<?php endif; ?>

<!-- Add Bank Account Modal -->
<div class="modal fade" id="addBankModal" tabindex="-1" aria-labelledby="addBankModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom bg-light rounded-top-4 py-3 px-4">
                <h5 class="modal-title fw-bold text-dark d-flex align-items-center" id="addBankModalLabel">
                    <i class="bi bi-bank text-primary me-2 fs-4"></i> Add Bank Account
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="<?= base_url('userbank/storeFromModal') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-body p-4 bg-white">
                    <div class="alert alert-warning rounded-3 shadow-sm mb-4 border-0">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <strong>Action Required:</strong> You must add a receiving bank account before you can request a withdrawal.
                    </div>

                    <div class="mb-3">
                        <label for="accountname" class="form-label fw-bold text-dark">Account Holder Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control bg-light" id="accountname" name="accountname" value="<?= esc($user['first_name'] . ' ' . $user['last_name']) ?>" readonly required>
                        <div class="form-text text-muted"><i class="bi bi-info-circle"></i> Bank account name must match your registered profile name.</div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="bankname" class="form-label fw-bold text-dark">Bank Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="bankname" name="bankname" required placeholder="e.g. HDFC Bank">
                        </div>
                        <div class="col-md-6">
                            <label for="bankifsc" class="form-label fw-bold text-dark">IFSC Code <span class="text-danger">*</span></label>
                            <input type="text" class="form-control text-uppercase" id="bankifsc" name="bankifsc" required placeholder="e.g. HDFC0001234">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="accountnumber" class="form-label fw-bold text-dark">Account Number <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="accountnumber" name="accountnumber" required placeholder="Enter Account Number">
                    </div>

                    <div class="mb-2">
                        <label for="bankbranch" class="form-label fw-bold text-dark">Branch Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="bankbranch" name="bankbranch" required placeholder="e.g. New Delhi Main Branch">
                    </div>
                </div>
                
                <div class="modal-footer bg-light border-top rounded-bottom-4">
                    <button type="button" class="btn btn-outline-secondary fw-semibold px-4 rounded-pill" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-semibold px-4 shadow-sm rounded-pill">Save Bank Account</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- NEW: Withdrawal Modal -->
<div class="modal fade" id="withdrawalModal" tabindex="-1" aria-labelledby="withdrawalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4">
            
            <div class="modal-header border-bottom bg-light rounded-top-4 py-3 px-4">
                <h5 class="modal-title fw-bold text-dark d-flex align-items-center" id="withdrawalModalLabel">
                    <i class="bi bi-wallet2 text-primary me-2 fs-4"></i> Request Withdrawal
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4 bg-white">
                
                <!-- Flash Messages -->
                <?php if(session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm border-0" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i><?= session()->getFlashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if(session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm border-0" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= session()->getFlashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if(session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm border-0" role="alert">
                        <ul class="mb-0">
                            <?php foreach(session()->getFlashdata('errors') as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <!-- Clean Limits Indicator Cards -->
                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <div class="p-3 bg-light rounded-3 border border-light-subtle d-flex flex-column justify-content-center h-100 shadow-sm">
                            <span class="text-muted text-uppercase fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Minimum Limit</span>
                            <h3 class="mb-0 fw-bold text-dark">₹500<span class="fs-5 text-muted">.00</span></h3>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 bg-primary bg-opacity-10 rounded-3 border border-primary border-opacity-25 d-flex flex-column justify-content-center h-100 shadow-sm">
                            <span class="text-primary text-uppercase fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Maximum Balance</span>
                            <h3 class="mb-0 fw-bold text-primary">₹<?= number_format($maxAmount ?? 0, 2) ?></h3>
                        </div>
                    </div>
                </div>

                <?php if(empty($availableIncomes)): ?>
                    <div class="text-center py-5 bg-light rounded-4 border border-dashed">
                        <i class="bi bi-inbox fs-1 text-muted opacity-50"></i>
                        <h5 class="mt-3 text-muted fw-semibold">No available funds to withdraw.</h5>
                        <p class="text-muted small mb-0">Your approved incomes will appear here.</p>
                    </div>
                <?php else: ?>

                    <form action="<?= base_url('withdrawals/newWithdrawalRequest') ?>" method="POST" id="withdrawalForm">
                        <?= csrf_field() ?>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-dark mb-1">Select Incomes to Withdraw</label>
                            <p class="text-muted small mb-3">Select the exact income records you wish to cash out. The system requires exact record matching.</p>
                            
                            <div class="border border-light-subtle rounded-3 shadow-sm bg-white">
                                <ul class="list-group list-group-flush rounded-3" style="max-height: 280px; overflow-y: auto;">
                                    <?php foreach($availableIncomes as $incomeObj): ?>
                                        <?php $income = (array) $incomeObj; ?>
                                        <label class="list-group-item income-list-item d-flex justify-content-between align-items-center p-3 border-light-subtle">
                                            <div class="d-flex align-items-center">
                                                <input class="form-check-input me-3 custom-checkbox" type="checkbox" name="selected_incomes[]" value="<?= esc($income['income_amount']) ?>" onchange="calculateTotal()">
                                                <div>
                                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary-subtle mb-1 rounded-pill px-2 py-1"><?= esc(ucfirst($income['income_type'])) ?> Income</span><br>
                                                    <small class="text-muted">Earned: <?= date('M d, Y', strtotime($income['created_at'])) ?></small>
                                                </div>
                                            </div>
                                            <div class="fw-bold fs-6 text-success">
                                                +₹<?= number_format($income['income_amount'], 2) ?>
                                            </div>
                                        </label>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>

                        <div class="mb-4 p-3 bg-light rounded-3 border border-light-subtle" id="calculationWrapper">
                            <label for="withdrawalAmount" class="form-label fw-semibold text-dark">Calculated Amount</label>
                            <div class="input-group input-group-lg shadow-sm rounded-2 overflow-hidden">
                                <span class="input-group-text bg-white border-end-0 text-muted">₹</span>
                                <input type="number" step="0.01" class="form-control border-start-0 bg-white fw-bold text-success" style="font-size: 1.25rem;" id="withdrawalAmount" name="withdrawalAmount" value="<?= old('withdrawalAmount') ?>" readonly required placeholder="0.00">
                            </div>
                            <div class="form-text text-muted mt-2"><i class="bi bi-info-circle text-primary me-1"></i>Amount is calculated automatically based on your selections.</div>
                        </div>

                        <div class="mb-2">
                            <label for="withdrawalReason" class="form-label fw-semibold text-dark">Comments / Reason <span class="text-muted fw-normal">(Optional)</span></label>
                            <textarea class="form-control shadow-sm border-light-subtle" id="withdrawalReason" name="withdrawalReason" rows="2" placeholder="Enter any notes here..."><?= old('withdrawalReason') ?></textarea>
                        </div>

                    </form>

                <?php endif; ?>

            </div>
            
            <div class="modal-footer border-top bg-light rounded-bottom-4 px-4 py-3">
                <button type="button" class="btn btn-outline-secondary px-4 fw-semibold rounded-pill" data-bs-dismiss="modal">Cancel</button>
                <?php if(!empty($availableIncomes)): ?>
                    <button type="submit" form="withdrawalForm" class="btn btn-primary px-4 fw-semibold shadow-sm rounded-pill" id="submitBtn" disabled>
                        Submit Request
                    </button>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>

<script>
    function validateForm() {
        var inputField   = document.getElementById('withdrawalAmount');
        var hiddenField  = document.getElementById('amt');
        var errorMsg     = document.getElementById('error-message');
        
        var withdrawalAmount = parseFloat(inputField.value);
        var maxAmount        = parseFloat(hiddenField.value);

        errorMsg.classList.add('d-none');
        inputField.classList.remove('is-invalid');

        if (isNaN(withdrawalAmount) || withdrawalAmount === 0) {
            errorMsg.textContent = "Please enter a valid withdrawal amount.";
            errorMsg.classList.remove('d-none');
            inputField.classList.add('is-invalid');
            return false;
        } 
        else if (withdrawalAmount > maxAmount) {
            errorMsg.textContent = "The entered value must be less than or equal to the maximum allowed value : Rs."+maxAmount+"!";
            errorMsg.classList.remove('d-none');
            inputField.value = maxAmount;
            return false;
        } 
        return true; 
    }

    if(document.getElementById('withdrawalAmount')){
        document.getElementById('withdrawalAmount').addEventListener('input', function() {
            var errorMsg = document.getElementById('error-message');
            this.classList.remove('is-invalid');
            if(errorMsg) errorMsg.classList.add('d-none');
        });
    }

    function calculateTotal() {
        let total = 0;
        const checkboxes = document.querySelectorAll('#withdrawalModal input[type="checkbox"]:checked');
        
        checkboxes.forEach((checkbox) => {
            total += parseFloat(checkbox.value);
        });

        const amountInput = document.getElementById('withdrawalAmount');
        const submitBtn = document.getElementById('submitBtn');

        if(amountInput && submitBtn) {
            amountInput.value = total > 0 ? total.toFixed(2) : '';
            submitBtn.disabled = total < 500;

            let warningMsg = document.getElementById('minLimitWarning');
            if (total > 0 && total < 500) {
                if (!warningMsg) {
                    amountInput.parentElement.insertAdjacentHTML('afterend', '<div id="minLimitWarning" class="text-danger small mt-2 fw-semibold"><i class="bi bi-exclamation-triangle"></i> Minimum withdrawal amount is ₹500.</div>');
                }
            } else {
                if (warningMsg) warningMsg.remove();
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const withdrawalModalEl = document.getElementById('withdrawalModal');
        if (withdrawalModalEl) {
            withdrawalModalEl.addEventListener('show.bs.modal', function () {
                calculateTotal();
            });
        }

        <?php if(session()->getFlashdata('errors') || session()->getFlashdata('error')): ?>
            var myModal = new bootstrap.Modal(document.getElementById('withdrawalModal'));
            myModal.show();
        <?php endif; ?>
    });
</script>