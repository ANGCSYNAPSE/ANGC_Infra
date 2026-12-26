<?= view('layouts/header'); ?>

    <!-- Icons CSS -->
    <link href="<?= base_url('assets/css/icons.min.css') ?>" rel="stylesheet" type="text/css" />
    <!-- App CSS -->
    <link href="<?= base_url('assets/css/app.min.css') ?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Config js -->
    <script src="<?= base_url('assets/js/config.js?v=20261026'); ?>"></script>

    <style>
        .badge-roi {
            font-size: 1rem;
            padding: 0.45em 0.8em;
            border-radius: 6px;
            font-weight: 700;
            letter-spacing: 0.03em;
        }
        .status-dot {
            width: 10px; height: 10px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 5px;
        }
        .tbl-action-btn {
            width: 32px; height: 32px;
            display: inline-flex; align-items: center; justify-content: center;
            border-radius: 6px;
            border: none;
            font-size: 0.85rem;
            transition: all 0.15s ease;
        }
        .tbl-action-btn:hover { filter: brightness(115%); transform: translateY(-1px); }
        .stat-card {
            border-radius: 10px;
            padding: 1.2rem 1.5rem;
            color: #fff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .stat-card .stat-number { font-size: 2rem; font-weight: 700; line-height: 1; }
        .stat-card .stat-label  { font-size: 0.82rem; opacity: 0.85; margin-top: 4px; }
    </style>
</head>
<body>
<div id="wrapper">

    <?= view('layouts/topbar'); ?>

    <div class="left-side-menu">
        <div class="h-100" data-simplebar>
            <?= view('layouts/sidemenu'); ?>
            <div class="clearfix"></div>
        </div>
    </div>

    <div class="content-page">
        <div class="content">
            <div class="container-fluid">

                <!-- Page Title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box">
                            <h4 class="page-title"><i class="fas fa-chart-line me-2" style="color:#333333;"></i>Discount Codes Management</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">ANGC Infra</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Payments</a></li>
                                    <li class="breadcrumb-item active">Discount Codes</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Flash Messages -->
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-times-circle me-2"></i><?= session()->getFlashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Summary Stats -->
                <div class="row g-3 mb-4">
                    <div class="col-6 col-md-3">
                        <div class="stat-card" style="background: linear-gradient(135deg,#333333,#8c63d4);">
                            <div class="stat-number"><?= $stats['total'] ?></div>
                            <div class="stat-label"><i class="fas fa-hashtag me-1"></i>Total Codes</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-card" style="background: linear-gradient(135deg,#43a88f,#25a869);">
                            <div class="stat-number"><?= $stats['active'] ?></div>
                            <div class="stat-label"><i class="fas fa-check-circle me-1"></i>Active</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-card" style="background: linear-gradient(135deg,#0dcaf0,#26d4f8);">
                            <div class="stat-number"><?= $stats['total_uses'] ?></div>
                            <div class="stat-label"><i class="fas fa-users me-1"></i>Total Uses</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-card" style="background: linear-gradient(135deg,#dd5c7a,#e8505f);">
                            <div class="stat-number"><?= $stats['expired'] ?></div>
                            <div class="stat-label"><i class="fas fa-clock me-1"></i>Expired / Inactive</div>
                        </div>
                    </div>
                </div>

                <!-- Table Card -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex align-items-center justify-content-between py-3">
                                <h5 class="mb-0 text-dark"><i class="fas fa-list me-2" style="color:#333333;"></i>All Discount Codes</h5>
                                <a href="<?= site_url('payments/roi-codes/new') ?>" class="btn btn-sm text-white" style="background:#333333;">
                                    <i class="fas fa-plus me-1"></i> New Discount Code
                                </a>
                            </div>
                            <div class="card-body p-0">

                                <!-- Search / Filter bar -->
                                <div class="px-3 pt-3 pb-2 border-bottom bg-light d-flex flex-wrap gap-2 align-items-center">
                                    <input type="text" id="tbl-search" class="form-control form-control-sm" style="max-width:220px;" placeholder="Search code or description…">
                                    <select id="filter-status" class="form-select form-select-sm" style="max-width:140px;">
                                        <option value="">All Status</option>
                                        <option value="active">Active</option>
                                        <option value="inactive">Inactive</option>
                                        <option value="expired">Expired</option>
                                    </select>
                                    <select id="filter-percent" class="form-select form-select-sm" style="max-width:150px;">
                                        <option value="">All discount %</option>
                                        <?php foreach ($uniquePercents as $pct): ?>
                                            <option value="<?= $pct ?>"><?= $pct ?>%</option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button class="btn btn-sm btn-outline-secondary" onclick="clearFilters()"><i class="fas fa-times me-1"></i>Clear</button>
                                    <span class="ms-auto text-muted small" id="row-count"></span>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-hover table-sm mb-0 align-middle" id="roi-table">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="px-3" style="width:50px;">#</th>
                                                <th>Code</th>
                                                <th class="text-center">Discount %</th>
                                                <th class="text-center">Per-Plan Effective %</th>
                                                <th class="text-center">Status</th>
                                                <th class="text-center">Min. Units</th>
                                                <th class="text-center">Uses</th>
                                                <th class="text-center">Limit</th>
                                                <th>Expires At</th>
                                                <th>Description</th>
                                                <th class="text-center" style="width:110px;">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="roi-tbody">
                                        <?php if (empty($roiCodes)): ?>
                                            <tr>
                                                <td colspan="11" class="text-center text-muted py-5">
                                                    <i class="fas fa-inbox fa-2x mb-2 d-block opacity-50"></i>
                                                    No Discount Codes found. <a href="<?= site_url('payments/roi-codes/new') ?>">Create one now.</a>
                                                </td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($roiCodes as $i => $roi): ?>
                                            <?php
                                                $isExpired  = !empty($roi['expires_at']) && strtotime($roi['expires_at']) < time();
                                                $statusLabel = $isExpired ? 'expired' : ($roi['is_active'] ? 'active' : 'inactive');
                                                $statusBadge = match($statusLabel) {
                                                    'active'   => ['bg-success-subtle text-success', 'Active'],
                                                    'inactive' => ['bg-secondary-subtle text-secondary', 'Inactive'],
                                                    'expired'  => ['bg-danger-subtle text-danger', 'Expired'],
                                                };
                                                $usagePct   = ($roi['usage_limit'] > 0) ? round(($roi['times_used'] / $roi['usage_limit']) * 100) : null;
                                            ?>
                                            <tr data-status="<?= $statusLabel ?>" data-percent="<?= $roi['roi_percent'] ?>">
                                                <td class="px-3 text-muted small"><?= $i + 1 ?></td>
                                                <td>
                                                    <span class="badge badge-roi" style="background:#f3f0ff;color:#333333;border:1px solid #d0bfff;">
                                                        <?= esc($roi['code']) ?>
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="fw-bold fs-5" style="color:#333333;"><?= number_format($roi['roi_percent'], 2) ?>%</span>
                                                </td>
                                                <td class="text-center">
                                                    <?php
                                                        // Per-plan effective % = headline % × multiplier.
                                                        // Blank/NULL multipliers fall back to defaults
                                                        // (Part 1.0 / 90-day 1.0 / Instl. 0.6667) — same
                                                        // logic as RoiCodeModel::normaliseMultiplier().
                                                        $base = (float)$roi['roi_percent'];
                                                        $mP = isset($roi['multiplier_part'])  && $roi['multiplier_part']  !== null && $roi['multiplier_part']  !== '' ? (float)$roi['multiplier_part']  : 1.0000;
                                                        $m9 = isset($roi['multiplier_90day']) && $roi['multiplier_90day'] !== null && $roi['multiplier_90day'] !== '' ? (float)$roi['multiplier_90day'] : 1.0000;
                                                        $mE = isset($roi['multiplier_emi'])   && $roi['multiplier_emi']   !== null && $roi['multiplier_emi']   !== '' ? (float)$roi['multiplier_emi']   : 0.6667;
                                                        $trimPct = function ($n) {
                                                            // 12.00 → "12", 12.50 → "12.5"
                                                            return rtrim(rtrim(number_format($n, 2, '.', ''), '0'), '.');
                                                        };
                                                    ?>
                                                    <div class="d-flex flex-column gap-1" style="font-size:0.74rem;line-height:1.2;">
                                                        <span><span class="text-muted">Part:</span> <strong class="text-success"><?= $trimPct($base * $mP) ?>%</strong></span>
                                                        <span><span class="text-muted">90-Day:</span> <strong class="text-success"><?= $trimPct($base * $m9) ?>%</strong></span>
                                                        <span><span class="text-muted">Instl.:</span> <strong style="color:#0d9ac0;"><?= $trimPct($base * $mE) ?>%</strong></span>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge <?= $statusBadge[0] ?> px-2 py-1">
                                                        <span class="status-dot" style="background:<?= $statusLabel === 'active' ? '#43a88f' : ($statusLabel === 'expired' ? '#dd5c7a' : '#6c757d') ?>;"></span>
                                                        <?= $statusBadge[1] ?>
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-info-subtle text-info"><?= (int)$roi['min_units'] ?>+ units</span>
                                                </td>
                                                <td class="text-center fw-bold"><?= (int)$roi['times_used'] ?></td>
                                                <td class="text-center">
                                                    <?php if ($roi['usage_limit'] == 0): ?>
                                                        <span class="text-muted small">Unlimited</span>
                                                    <?php else: ?>
                                                        <span class="small"><?= (int)$roi['times_used'] ?> / <?= (int)$roi['usage_limit'] ?></span>
                                                        <div class="progress mt-1" style="height:4px;width:60px;margin:0 auto;">
                                                            <div class="progress-bar <?= $usagePct >= 90 ? 'bg-danger' : 'bg-success' ?>" style="width:<?= min(100, $usagePct) ?>%"></div>
                                                        </div>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if (empty($roi['expires_at'])): ?>
                                                        <span class="text-muted small">No expiry</span>
                                                    <?php else: ?>
                                                        <span class="small <?= $isExpired ? 'text-danger fw-bold' : '' ?>">
                                                            <?= date('d M Y', strtotime($roi['expires_at'])) ?>
                                                        </span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <span class="text-muted small"><?= esc($roi['description'] ?? '—') ?></span>
                                                </td>
                                                <td class="text-center">
                                                    <!-- Edit -->
                                                    <a href="<?= site_url('payments/roi-codes/edit/' . $roi['id']) ?>"
                                                       class="tbl-action-btn bg-warning-subtle text-warning me-1"
                                                       title="Edit">
                                                        <i class="fas fa-pencil-alt"></i>
                                                    </a>
                                                    <!-- Toggle Active -->
                                                    <button type="button"
                                                            class="tbl-action-btn <?= $roi['is_active'] ? 'bg-secondary-subtle text-secondary' : 'bg-success-subtle text-success' ?> me-1"
                                                            title="<?= $roi['is_active'] ? 'Deactivate' : 'Activate' ?>"
                                                            onclick="toggleStatus(<?= $roi['id'] ?>, <?= $roi['is_active'] ? 0 : 1 ?>, this)">
                                                        <i class="fas fa-<?= $roi['is_active'] ? 'ban' : 'check' ?>"></i>
                                                    </button>
                                                    <!-- Delete -->
                                                    <button type="button"
                                                            class="tbl-action-btn bg-danger-subtle text-danger"
                                                            title="Delete"
                                                            onclick="confirmDelete(<?= $roi['id'] ?>, '<?= esc($roi['code']) ?>')">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div><!-- /table-responsive -->

                            </div><!-- /card-body -->
                        </div><!-- /card -->
                    </div>
                </div>

            </div><!-- /container-fluid -->
        </div><!-- /content -->

        <?= view('layouts/footer.php') ?>
    </div><!-- /content-page -->

</div><!-- /wrapper -->

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title text-danger"><i class="fas fa-exclamation-triangle me-2"></i>Delete Code</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center pt-2">
                <p class="mb-1">Are you sure you want to delete</p>
                <p class="fw-bold fs-5" id="delete-code-label" style="color:#333333;"></p>
                <p class="text-muted small mb-0">This cannot be undone.</p>
            </div>
            <div class="modal-footer border-0 pt-0 justify-content-center gap-2">
                <button type="button" class="btn btn-secondary btn-sm px-4" data-bs-dismiss="modal">Cancel</button>
                <form id="delete-form" method="post" action="" class="d-inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="btn btn-danger btn-sm px-4">Yes, Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?= view('layouts/offcanvas'); ?>
<script src="<?= site_url('assets/js/vendor.min.js') ?>"></script>
<script src="<?= site_url('assets/js/app.js?v=20261026') ?>"></script>

<script>
"use strict";

// ── Live search + filter ──────────────────────────────────────────────────
const tbody      = document.getElementById('roi-tbody');
const rows       = () => tbody.querySelectorAll('tr[data-status]');
const rowCountEl = document.getElementById('row-count');

function applyFilters() {
    const q       = document.getElementById('tbl-search').value.toLowerCase().trim();
    const status  = document.getElementById('filter-status').value;
    const percent = document.getElementById('filter-percent').value;
    let   visible = 0;

    rows().forEach(row => {
        const text    = row.textContent.toLowerCase();
        const rowStat = row.dataset.status;
        const rowPct  = row.dataset.percent;

        const matchQ   = !q       || text.includes(q);
        const matchSt  = !status  || rowStat === status;
        const matchPct = !percent || parseFloat(rowPct) === parseFloat(percent);

        const show = matchQ && matchSt && matchPct;
        row.style.display = show ? '' : 'none';
        if (show) visible++;
    });
    rowCountEl.textContent = visible + ' result' + (visible !== 1 ? 's' : '');
}

function clearFilters() {
    document.getElementById('tbl-search').value    = '';
    document.getElementById('filter-status').value  = '';
    document.getElementById('filter-percent').value = '';
    applyFilters();
}

document.getElementById('tbl-search').addEventListener('input',   applyFilters);
document.getElementById('filter-status').addEventListener('change', applyFilters);
document.getElementById('filter-percent').addEventListener('change', applyFilters);

// Run once on load to populate count
document.addEventListener('DOMContentLoaded', applyFilters);

// ── Delete modal ──────────────────────────────────────────────────────────
function confirmDelete(id, code) {
    document.getElementById('delete-code-label').textContent = code;
    document.getElementById('delete-form').action = '<?= site_url('payments/roi-codes/delete/') ?>' + id;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

// ── Toggle active/inactive via AJAX ──────────────────────────────────────
async function toggleStatus(id, newStatus, btn) {
    const csrfName  = document.querySelector('input[name^="csrf_"]')?.name;
    const csrfValue = document.querySelector('input[name^="csrf_"]')?.value;

    const fd = new FormData();
    fd.append('id',        id);
    fd.append('is_active', newStatus);
    if (csrfName) fd.append(csrfName, csrfValue);

    try {
        const res  = await fetch('<?= site_url('payments/roi-codes/toggle') ?>', {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body: fd
        });
        const data = await res.json();

        if (data.success) {
            // Refresh CSRF
            if (data.csrf) {
                const csrfInput = document.querySelector(`input[name="${data.csrf.csrf_token_name}"]`);
                if (csrfInput) csrfInput.value = data.csrf.csrf_hash;
            }
            // Flip the button and update the row status badge without page reload
            const row = btn.closest('tr');
            if (newStatus === 0) {
                btn.className   = btn.className.replace('bg-secondary-subtle text-secondary', 'bg-success-subtle text-success');
                btn.querySelector('i').className = 'fas fa-check';
                btn.title = 'Activate';
                row.dataset.status = 'inactive';
                row.querySelector('.badge[class*="-subtle"]').className = 'badge bg-secondary-subtle text-secondary px-2 py-1';
                row.querySelector('.badge[class*="-subtle"]').innerHTML = '<span class="status-dot" style="background:#6c757d;"></span>Inactive';
            } else {
                btn.className   = btn.className.replace('bg-success-subtle text-success', 'bg-secondary-subtle text-secondary');
                btn.querySelector('i').className = 'fas fa-ban';
                btn.title = 'Deactivate';
                row.dataset.status = 'active';
                row.querySelector('.badge[class*="-subtle"]').className = 'badge bg-success-subtle text-success px-2 py-1';
                row.querySelector('.badge[class*="-subtle"]').innerHTML = '<span class="status-dot" style="background:#43a88f;"></span>Active';
            }
            applyFilters();
        } else {
            alert(data.message || 'Could not update status. Please try again.');
        }
    } catch (e) {
        console.error(e);
        alert('Network error. Please try again.');
    }
}
</script>
</body>
</html>