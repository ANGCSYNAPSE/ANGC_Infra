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
        .roi-accent   { color: #333333; }
        .form-section {
            background: #fff;
            border-radius: 10px;
            border: 1px solid #e9ecef;
            padding: 1.75rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }
        .form-section-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: #333333;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 1.25rem;
            padding-bottom: 0.6rem;
            border-bottom: 2px solid #f3f0ff;
        }
        .form-section-title i { margin-right: 6px; }

        /* Preview badge */
        .code-preview {
            display: inline-block;
            background: #f3f0ff;
            color: #333333;
            border: 1px solid #d0bfff;
            border-radius: 6px;
            font-size: 1.1rem;
            font-weight: 700;
            padding: 0.35em 0.9em;
            letter-spacing: 0.04em;
            min-width: 100px;
            text-align: center;
            transition: all 0.15s ease;
        }
        .roi-percent-display {
            font-size: 2.4rem;
            font-weight: 800;
            color: #333333;
            line-height: 1;
        }

        /* Toggle switch */
        .form-switch .form-check-input { width: 3em; height: 1.5em; cursor: pointer; }
        .form-switch .form-check-input:checked { background-color: #333333; border-color: #333333; }

        /* Flat pill number input */
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button { opacity: 1; }

        /* Validation highlights */
        .is-invalid ~ .invalid-feedback { display: block; }

        .btn-roi-primary {
            background: #333333;
            color: #fff;
            border: none;
        }
        .btn-roi-primary:hover { background: #5a32a3; color: #fff; }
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
                            <h4 class="page-title">
                                <i class="fas fa-chart-line me-2 roi-accent"></i>
                                <?= isset($roi) ? 'Edit Discount Code' : 'New Discount Code' ?>
                            </h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">ANGC Infra</a></li>
                                    <li class="breadcrumb-item"><a href="<?= site_url('payments/roi-codes') ?>">Discount Codes</a></li>
                                    <li class="breadcrumb-item active"><?= isset($roi) ? 'Edit' : 'New' ?></li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Flash / Validation Errors -->
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-times-circle me-2"></i><?= session()->getFlashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <strong><i class="fas fa-exclamation-triangle me-2"></i>Please fix the following errors:</strong>
                        <ul class="mb-0 mt-1">
                            <?php foreach ($errors as $err): ?>
                                <li><?= esc($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="row">

                    <!-- ── LEFT: Form ───────────────────────────────────────── -->
                    <div class="col-lg-8">

                        <form id="roi-form" method="post"
                              action="<?= isset($roi) ? site_url('payments/roi-codes/update/' . $roi['id']) : site_url('payments/roi-codes/store') ?>">
                            <?= csrf_field() ?>

                            <!-- Section 1: Identity -->
                            <div class="form-section">
                                <div class="form-section-title"><i class="fas fa-fingerprint"></i>Code Identity</div>
                                <div class="row g-3">

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Project <span class="text-danger">*</span></label>
                                        <select name="project_id"
                                                class="form-select <?= isset($errors['project_id']) ? 'is-invalid' : '' ?>"
                                                required>
                                            <option value="">Select a project…</option>
                                            <?php foreach (($projects ?? []) as $prj): ?>
                                                <option value="<?= (int) $prj['id'] ?>"
                                                    <?= (string) old('project_id', (string) ($roi['project_id'] ?? $selectedProjectId ?? '')) === (string) $prj['id'] ? 'selected' : '' ?>>
                                                    <?= esc($prj['project_name']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <?php if (isset($errors['project_id'])): ?>
                                            <div class="invalid-feedback"><?= $errors['project_id'] ?></div>
                                        <?php else: ?>
                                            <div class="form-text">
                                                Discount codes are project-specific — this code can only be applied to a purchase in this project.
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Discount Code <span class="text-danger">*</span></label>
                                        <input type="text"
                                               class="form-control text-uppercase fw-bold <?= isset($errors['code']) ? 'is-invalid' : '' ?>"
                                               name="code"
                                               id="code-input"
                                               value="<?= esc(old('code', $roi['code'] ?? '')) ?>"
                                               placeholder="e.g. ROI18"
                                               maxlength="30"
                                               oninput="updatePreview()"
                                               <?= isset($roi) ? 'readonly' : '' ?>>
                                        <?php if (isset($errors['code'])): ?>
                                            <div class="invalid-feedback"><?= $errors['code'] ?></div>
                                        <?php else: ?>
                                            <div class="form-text">
                                                <?= isset($roi) ? 'Code cannot be changed after creation.' : 'Alphanumeric + hyphens only. Will be stored in UPPERCASE.' ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Discount Percentage (%) <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="number"
                                                   class="form-control fw-bold <?= isset($errors['roi_percent']) ? 'is-invalid' : '' ?>"
                                                   name="roi_percent"
                                                   id="percent-input"
                                                   value="<?= esc(old('roi_percent', $roi['roi_percent'] ?? '')) ?>"
                                                   placeholder="e.g. 18"
                                                   step="0.01"
                                                   min="0.01"
                                                   max="100"
                                                   oninput="updatePreview()">
                                            <span class="input-group-text fw-bold">%</span>
                                            <?php if (isset($errors['roi_percent'])): ?>
                                                <div class="invalid-feedback"><?= $errors['roi_percent'] ?></div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="form-text">Discount % applied to gross purchase amount.</div>
                                    </div>

                                    <div class="col-md-12">
                                        <label class="form-label fw-semibold">Description</label>
                                        <input type="text"
                                               class="form-control"
                                               name="description"
                                               value="<?= esc(old('description', $roi['description'] ?? '')) ?>"
                                               placeholder="e.g. Premium investor tier — 24% off"
                                               maxlength="255">
                                        <div class="form-text">Optional admin note visible only in this panel.</div>
                                    </div>

                                </div>
                            </div>

                            <!-- Section 1b: Per-Plan Discount Multipliers -->
                            <div class="form-section">
                                <div class="form-section-title"><i class="fas fa-layer-group"></i>Per-Plan Discount</div>
                                <p class="text-muted small mb-3" style="margin-top:-4px;">
                                    The headline RoI % above can be scaled differently for each payment plan.
                                    A multiplier of <strong>1.0</strong> gives the full headline %;
                                    <strong>0.6667</strong> gives roughly two-thirds; <strong>0</strong> disables the discount for that plan.
                                    Leave blank to use the sensible default.
                                </p>
                                <div class="row g-3">

                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Part Payment</label>
                                        <div class="input-group">
                                            <span class="input-group-text">×</span>
                                            <input type="number"
                                                   class="form-control <?= isset($errors['multiplier_part']) ? 'is-invalid' : '' ?>"
                                                   name="multiplier_part"
                                                   id="mult-part"
                                                   value="<?= esc(old('multiplier_part', isset($roi['multiplier_part']) ? rtrim(rtrim(number_format((float)$roi['multiplier_part'], 4, '.', ''), '0'), '.') : '1')) ?>"
                                                   placeholder="1.0"
                                                   step="0.0001"
                                                   min="0"
                                                   max="1"
                                                   oninput="updatePreview()">
                                            <?php if (isset($errors['multiplier_part'])): ?>
                                                <div class="invalid-feedback"><?= $errors['multiplier_part'] ?></div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="form-text">Effective: <strong id="eff-part" class="text-success">—</strong></div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">90-Day Plan</label>
                                        <div class="input-group">
                                            <span class="input-group-text">×</span>
                                            <input type="number"
                                                   class="form-control <?= isset($errors['multiplier_90day']) ? 'is-invalid' : '' ?>"
                                                   name="multiplier_90day"
                                                   id="mult-90day"
                                                   value="<?= esc(old('multiplier_90day', isset($roi['multiplier_90day']) ? rtrim(rtrim(number_format((float)$roi['multiplier_90day'], 4, '.', ''), '0'), '.') : '1')) ?>"
                                                   placeholder="1.0"
                                                   step="0.0001"
                                                   min="0"
                                                   max="1"
                                                   oninput="updatePreview()">
                                            <?php if (isset($errors['multiplier_90day'])): ?>
                                                <div class="invalid-feedback"><?= $errors['multiplier_90day'] ?></div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="form-text">Effective: <strong id="eff-90day" class="text-success">—</strong></div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Company Instl.</label>
                                        <div class="input-group">
                                            <span class="input-group-text">×</span>
                                            <input type="number"
                                                   class="form-control <?= isset($errors['multiplier_emi']) ? 'is-invalid' : '' ?>"
                                                   name="multiplier_emi"
                                                   id="mult-emi"
                                                   value="<?= esc(old('multiplier_emi', isset($roi['multiplier_emi']) ? rtrim(rtrim(number_format((float)$roi['multiplier_emi'], 4, '.', ''), '0'), '.') : '0.6667')) ?>"
                                                   placeholder="0.6667"
                                                   step="0.0001"
                                                   min="0"
                                                   max="1"
                                                   oninput="updatePreview()">
                                            <?php if (isset($errors['multiplier_emi'])): ?>
                                                <div class="invalid-feedback"><?= $errors['multiplier_emi'] ?></div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="form-text">Effective: <strong id="eff-emi" class="text-success">—</strong></div>
                                    </div>

                                </div>
                            </div>

                            <!-- Section 2: Rules & Limits -->
                            <div class="form-section">
                                <div class="form-section-title"><i class="fas fa-sliders-h"></i>Rules & Limits</div>
                                <div class="row g-3">

                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Minimum Units <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="number"
                                                   class="form-control <?= isset($errors['min_units']) ? 'is-invalid' : '' ?>"
                                                   name="min_units"
                                                   value="<?= esc(old('min_units', $roi['min_units'] ?? 5)) ?>"
                                                   min="1"
                                                   max="999">
                                            <span class="input-group-text">units</span>
                                            <?php if (isset($errors['min_units'])): ?>
                                                <div class="invalid-feedback"><?= $errors['min_units'] ?></div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="form-text">Buyer must purchase at least this many units.</div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Usage Limit</label>
                                        <div class="input-group">
                                            <input type="number"
                                                   class="form-control <?= isset($errors['usage_limit']) ? 'is-invalid' : '' ?>"
                                                   name="usage_limit"
                                                   id="usage-limit-input"
                                                   value="<?= esc(old('usage_limit', $roi['usage_limit'] ?? 0)) ?>"
                                                   min="0">
                                            <span class="input-group-text">uses</span>
                                            <?php if (isset($errors['usage_limit'])): ?>
                                                <div class="invalid-feedback"><?= $errors['usage_limit'] ?></div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="form-text">Set to <strong>0</strong> for unlimited uses.</div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Expires At</label>
                                        <input type="datetime-local"
                                               class="form-control <?= isset($errors['expires_at']) ? 'is-invalid' : '' ?>"
                                               name="expires_at"
                                               value="<?= esc(old('expires_at', isset($roi['expires_at']) && $roi['expires_at'] ? date('Y-m-d\TH:i', strtotime($roi['expires_at'])) : '')) ?>">
                                        <?php if (isset($errors['expires_at'])): ?>
                                            <div class="invalid-feedback"><?= $errors['expires_at'] ?></div>
                                        <?php else: ?>
                                            <div class="form-text">Leave blank for no expiry.</div>
                                        <?php endif; ?>
                                    </div>

                                </div>
                            </div>

                            <!-- Section 3: Status -->
                            <div class="form-section">
                                <div class="form-section-title"><i class="fas fa-toggle-on"></i>Status</div>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="form-check form-switch mb-0">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               role="switch"
                                               name="is_active"
                                               id="is-active-toggle"
                                               value="1"
                                               <?= old('is_active', $roi['is_active'] ?? 1) ? 'checked' : '' ?>
                                               onchange="updateStatusLabel()">
                                        <label class="form-check-label fw-semibold ms-1" for="is-active-toggle" id="status-label">
                                            Active
                                        </label>
                                    </div>
                                    <span class="text-muted small" id="status-hint">
                                        This code can be used by qualifying buyers.
                                    </span>
                                </div>
                            </div>

                            <!-- Form Buttons -->
                            <div class="d-flex gap-2 mb-4">
                                <button type="submit" class="btn btn-roi-primary px-4 py-2" id="submit-btn">
                                    <i class="fas fa-save me-2"></i><?= isset($roi) ? 'Save Changes' : 'Create Discount Code' ?>
                                </button>
                                <a href="<?= site_url('payments/roi-codes') ?>" class="btn btn-outline-secondary px-4 py-2">
                                    <i class="fas fa-arrow-left me-2"></i>Back to List
                                </a>
                                <?php if (isset($roi)): ?>
                                <!-- <button type="button" class="btn btn-outline-danger px-4 py-2 ms-auto"
                                        onclick="confirmDelete(<?= $roi['id'] ?>, '<?= esc($roi['code']) ?>')">
                                    <i class="fas fa-trash-alt me-2"></i>Delete
                                </button> -->
                                <?php endif; ?>
                            </div>

                        </form>

                    </div><!-- /col-lg-8 -->

                    <!-- ── RIGHT: Live Preview ────────────────────────────── -->
                    <div class="col-lg-4">
                        <div class="form-section" style="position:sticky;top:80px;">
                            <div class="form-section-title"><i class="fas fa-eye"></i>Live Preview</div>

                            <!-- Code badge preview -->
                            <div class="text-center mb-3">
                                <div class="mb-2 text-muted small">How it appears to buyers</div>
                                <span class="code-preview" id="preview-code">ROI??</span>
                            </div>

                            <!-- Percent display -->
                            <div class="text-center mb-3">
                                <div class="roi-percent-display" id="preview-percent">—</div>
                                <div class="text-muted small mt-1">p.a. discount on gross amount</div>
                            </div>

                            <hr>

                            <!-- Sample calculation -->
                            <div class="mb-2 text-muted small fw-bold text-uppercase">Sample: 5-unit purchase (₹5,50,000)</div>
                            <table class="table table-sm table-borderless mb-0 small">
                                <tr>
                                    <td class="text-muted">Gross Amount</td>
                                    <td class="text-end fw-bold">₹5,50,000.00</td>
                                </tr>
                                <tr>
                                    <td class="text-muted roi-accent">Code Discount (<span id="calc-pct">0</span>%)</td>
                                    <td class="text-end fw-bold roi-accent" id="calc-discount">— ₹0.00</td>
                                </tr>
                                <tr>
                                    <td class="text-muted text-danger">TDS 1% (on discounted)</td>
                                    <td class="text-end fw-bold text-danger" id="calc-tds">— ₹0.00</td>
                                </tr>
                                <tr class="border-top">
                                    <td class="fw-bold">Net Payable</td>
                                    <td class="text-end fw-bold text-success" id="calc-net">₹5,50,000.00</td>
                                </tr>
                            </table>

                            <hr>

                            <!-- Limit preview -->
                            <div class="small text-muted">
                                <div class="d-flex justify-content-between mb-1">
                                    <span>Min. Units</span>
                                    <span class="fw-bold" id="preview-units">5</span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span>Usage Limit</span>
                                    <span class="fw-bold" id="preview-limit">Unlimited</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>Expires</span>
                                    <span class="fw-bold" id="preview-expiry">Never</span>
                                </div>
                            </div>

                            <?php if (isset($roi) && $roi['times_used'] > 0): ?>
                            <hr>
                            <div class="text-center">
                                <div class="text-muted small mb-1">Already used by</div>
                                <div class="fs-4 fw-bold roi-accent"><?= $roi['times_used'] ?> <span class="fs-6 fw-normal">customers</span></div>
                            </div>
                            <?php endif; ?>

                        </div>
                    </div><!-- /col-lg-4 -->

                </div><!-- /row -->

            </div><!-- /container-fluid -->
        </div><!-- /content -->

        <?= view('layouts/footer.php') ?>
    </div><!-- /content-page -->

</div><!-- /wrapper -->

<?php if (isset($roi)): ?>
<!-- Delete Confirmation Modal (edit page only) -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title text-danger"><i class="fas fa-exclamation-triangle me-2"></i>Delete Code</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center pt-2">
                <p class="mb-1">Are you sure you want to delete</p>
                <p class="fw-bold fs-5 roi-accent"><?= esc($roi['code']) ?></p>
                <p class="text-muted small mb-0">This cannot be undone.</p>
            </div>
            <div class="modal-footer border-0 pt-0 justify-content-center gap-2">
                <button type="button" class="btn btn-secondary btn-sm px-4" data-bs-dismiss="modal">Cancel</button>
                <form method="post" action="<?= site_url('payments/roi-codes/delete/' . $roi['id']) ?>" class="d-inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger btn-sm px-4">Yes, Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?= view('layouts/offcanvas'); ?>
<script src="<?= site_url('assets/js/vendor.min.js') ?>"></script>
<script src="<?= site_url('assets/js/app.js?v=20261026') ?>"></script>

<script>
"use strict";

const SAMPLE_GROSS = 550000;

function fmt(n) {
    return '₹' + n.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

// ── Live preview updater ─────────────────────────────────────────────────
function updatePreview() {
    const code    = (document.getElementById('code-input').value.trim().toUpperCase() || 'ROI??');
    const pct     = parseFloat(document.getElementById('percent-input').value) || 0;
    const units   = document.getElementById('roi-form').querySelector('[name="min_units"]').value || 5;
    const limit   = document.getElementById('usage-limit-input').value;
    const expiry  = document.getElementById('roi-form').querySelector('[name="expires_at"]').value;

    // Badge
    document.getElementById('preview-code').textContent = code;

    // Percent
    document.getElementById('preview-percent').textContent = pct > 0 ? pct + '%' : '—';
    document.getElementById('calc-pct').textContent        = pct;

    // Sample calc
    const discount = SAMPLE_GROSS * (pct / 100);
    const tds      = (SAMPLE_GROSS - discount) * 0.01;
    const net      = SAMPLE_GROSS - discount - tds;

    document.getElementById('calc-discount').textContent = pct > 0 ? '— ' + fmt(discount) : '— ₹0.00';
    document.getElementById('calc-tds').textContent      = pct > 0 ? '— ' + fmt(tds)      : '— ₹0.00';
    document.getElementById('calc-net').textContent      = pct > 0 ? fmt(net)              : fmt(SAMPLE_GROSS);

    // Meta
    document.getElementById('preview-units').textContent  = units + '+ units';
    document.getElementById('preview-limit').textContent  = (!limit || limit == 0) ? 'Unlimited' : limit + ' uses';
    document.getElementById('preview-expiry').textContent = expiry ? new Date(expiry).toLocaleDateString('en-IN', { day:'numeric', month:'short', year:'numeric' }) : 'Never';

    // Per-plan effective percentages.
    // Blank multiplier inputs fall back to the plan default (1.0 / 1.0 / 0.6667)
    // — mirroring the server-side RoiCodeModel::normaliseMultiplier() behaviour.
    const readMult = (id, dflt) => {
        const raw = document.getElementById(id).value.trim();
        if (raw === '') return dflt;
        let v = parseFloat(raw);
        if (isNaN(v)) return dflt;
        if (v < 0) v = 0;
        if (v > 1) v = 1;
        return v;
    };
    const mPart  = readMult('mult-part',  1.0);
    const m90day = readMult('mult-90day', 1.0);
    const mEmi   = readMult('mult-emi',   0.6667);

    const fmtPct = (n) => {
        // trim trailing zeros: 12.00 → "12", 12.50 → "12.5"
        return (Math.round(n * 100) / 100).toString();
    };
    document.getElementById('eff-part').textContent  = pct > 0 ? fmtPct(pct * mPart)  + '%' : '—';
    document.getElementById('eff-90day').textContent = pct > 0 ? fmtPct(pct * m90day) + '%' : '—';
    document.getElementById('eff-emi').textContent   = pct > 0 ? fmtPct(pct * mEmi)   + '%' : '—';
}

// ── Status label updater ─────────────────────────────────────────────────
function updateStatusLabel() {
    const active = document.getElementById('is-active-toggle').checked;
    document.getElementById('status-label').textContent = active ? 'Active' : 'Inactive';
    document.getElementById('status-hint').textContent  = active
        ? 'This code can be used by qualifying buyers.'
        : 'This code is disabled and cannot be applied.';
}

// ── Code input: force uppercase ──────────────────────────────────────────
document.getElementById('code-input').addEventListener('input', function () {
    const pos = this.selectionStart;
    this.value = this.value.toUpperCase();
    this.setSelectionRange(pos, pos);
});

// ── Submit spinner ───────────────────────────────────────────────────────
document.getElementById('roi-form').addEventListener('submit', function () {
    const btn = document.getElementById('submit-btn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Saving…';
});

// ── Wire all preview-triggering inputs ───────────────────────────────────
['min_units', 'usage_limit', 'expires_at'].forEach(name => {
    const el = document.querySelector(`[name="${name}"]`);
    if (el) el.addEventListener('input', updatePreview);
});

// ── Delete modal (edit page) ─────────────────────────────────────────────
function confirmDelete(id, code) {
    <?php if (isset($roi)): ?>
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
    <?php endif; ?>
}

// ── Run on load ──────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function () {
    updatePreview();
    updateStatusLabel();
});
</script>
</body>
</html>