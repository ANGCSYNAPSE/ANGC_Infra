{{-- app/Views/profile/_gst_section.php --}}
{{-- Drop this partial inside your profile/index.php view wherever the GST card should appear --}}
{{-- Usage: <?= view('profile/_gst_section', ['user' => $user, 'gstRecord' => $gstRecord]) ?> --}}

<?php
/**
 * Variables expected:
 *   $user       — current user row from users table
 *   $gstRecord  — row from user_gst table, or null if not registered
 */
$isGstRegistered = !empty($gstRecord);
$needsCompanyPan = $isGstRegistered
    && in_array($gstRecord['company_type'], ['LLC', 'Private Limited', 'Public Limited']);

// Company-Broker feature gate. Hide the whole section when the feature is OFF
// AND the user isn't already registered as a company — but an already-registered
// company still sees its details (gate the doors, not existing residents).
$companyBrokerEnabled = ((new \App\Models\SettingModel())->getSetting('company_broker_enabled') ?? 'false') === 'true';
if (!$companyBrokerEnabled && !$isGstRegistered) {
    return;
}
?>

<div class="card mt-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="card-title mb-0">GST Registration</h4>
        <?php if ($isGstRegistered): ?>
            <span class="badge bg-success">Registered</span>
        <?php else: ?>
            <span class="badge bg-secondary">Not Registered</span>
        <?php endif; ?>
    </div>

    <div class="card-body">

        <?php if (session()->getFlashdata('gst_errors')): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach (session()->getFlashdata('gst_errors') as $err): ?>
                        <li><?= esc($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($isGstRegistered): ?>
            <!-- ── VIEW MODE ── -->
            <table class="table table-bordered table-sm mb-4">
                <tr>
                    <th style="width:35%">Legal / Business Name</th>
                    <td><?= esc($gstRecord['legal_name'] ?? '—') ?></td>
                </tr>
                <tr>
                    <th>Entity Type</th>
                    <td><?= esc($gstRecord['company_type']) ?></td>
                </tr>
                <tr>
                    <th>GST Number</th>
                    <td><?= esc($gstRecord['gst_number']) ?></td>
                </tr>
                <?php if (!empty($gstRecord['cin_no'])): ?>
                    <tr><th>CIN</th><td><?= esc($gstRecord['cin_no']) ?></td></tr>
                <?php endif; ?>
                <?php if (!empty($gstRecord['registered_address'])): ?>
                    <tr><th>Registered Address</th><td><?= esc($gstRecord['registered_address']) ?></td></tr>
                <?php endif; ?>
                <?php if ($needsCompanyPan): ?>
                    <tr>
                        <th>Company PAN</th>
                        <td><?= esc($gstRecord['company_pan'] ?? '—') ?></td>
                    </tr>
                    <tr>
                        <th>Company PAN Document</th>
                        <td>
                            <?php if (!empty($gstRecord['company_pan_image'])): ?>
                                <?php $ext = strtolower(pathinfo($gstRecord['company_pan_image'], PATHINFO_EXTENSION)); ?>
                                <?php if ($ext === 'pdf'): ?>
                                    <a href="<?= base_url($gstRecord['company_pan_image']) ?>" target="_blank"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-file-earmark-pdf me-1"></i>View PDF
                                    </a>
                                <?php else: ?>
                                    <a href="<?= base_url($gstRecord['company_pan_image']) ?>" target="_blank">
                                        <img src="<?= base_url($gstRecord['company_pan_image']) ?>"
                                             alt="Company PAN" style="max-height:80px; border:1px solid #ddd; border-radius:4px;">
                                    </a>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="text-muted">Not uploaded</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endif; ?>
            </table>

            <?php if ($companyBrokerEnabled): ?>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-secondary btn-sm" onclick="toggleGstForm(true)">
                    <i class="bi bi-pencil me-1"></i>Edit GST Details
                </button>
                <form method="POST" action="<?= base_url('profile/removegst') ?>"
                      data-confirm="Remove your GST registration? This cannot be undone." data-confirm-title="Delete" data-confirm-tone="danger" data-confirm-ok="Delete">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-trash me-1"></i>Remove GST
                    </button>
                </form>
            </div>
            <?php endif; ?>
        <?php endif; ?>

        <?php if ($companyBrokerEnabled): ?>
        <!-- ── FORM (hidden when already registered and not editing) ── -->
        <form id="gstForm" method="POST" action="<?= base_url('profile/savegst') ?>"
              enctype="multipart/form-data"
              <?= ($isGstRegistered ? 'style="display:none;"' : '') ?>>
            <?= csrf_field() ?>

            <div class="row g-3 mt-1">

                <!-- Legal / Business Name -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Legal / Business Name <span class="text-danger">*</span></label>
                    <input type="text" name="legal_name" class="form-control" maxlength="255" required
                           placeholder="Registered company name"
                           value="<?= esc(old('legal_name', $gstRecord['legal_name'] ?? '')) ?>">
                </div>

                <!-- Company / Entity Type -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Entity Type <span class="text-danger">*</span></label>
                    <select name="company_type" id="companyType" class="form-select" required
                            onchange="toggleCompanyPanFields()">
                        <option value="">— Select —</option>
                        <?php
                            $types = ['Proprietorship', 'LLC', 'Private Limited', 'Public Limited'];
                            $currentType = old('company_type', $gstRecord['company_type'] ?? '');
                        ?>
                        <?php foreach ($types as $t): ?>
                            <option value="<?= $t ?>" <?= ($currentType === $t ? 'selected' : '') ?>>
                                <?= $t ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-text text-muted">
                        For <strong>Proprietorship</strong>, your personal PAN is used.
                        All other types require a separate company PAN.
                    </div>
                </div>

                <!-- GST Number -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">GST Number (GSTIN) <span class="text-danger">*</span></label>
                    <input type="text" name="gst_number" class="form-control text-uppercase"
                           maxlength="15" minlength="15" required
                           placeholder="e.g. 29ABCDE1234F1Z5"
                           value="<?= esc(old('gst_number', $gstRecord['gst_number'] ?? '')) ?>">
                    <div class="form-text text-muted">State code (first 2 digits) sets CGST+SGST vs IGST on your invoice.</div>
                </div>

                <!-- CIN (optional) -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">CIN <span class="text-muted">(optional)</span></label>
                    <input type="text" name="company_cin" class="form-control" maxlength="30"
                           placeholder="Company CIN (LLP / Pvt / Public)"
                           value="<?= esc(old('company_cin', $gstRecord['cin_no'] ?? '')) ?>">
                </div>

                <!-- Registered Address (optional) -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Registered Address <span class="text-muted">(optional)</span></label>
                    <input type="text" name="company_address" class="form-control"
                           placeholder="Registered office address"
                           value="<?= esc(old('company_address', $gstRecord['registered_address'] ?? '')) ?>">
                </div>

                <!-- Company PAN (shown only for non-Proprietorship) -->
                <div class="col-md-6" id="companyPanField" style="display:none;">
                    <label class="form-label fw-semibold">
                        Company PAN <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="company_pan" class="form-control text-uppercase"
                           maxlength="10" minlength="10"
                           placeholder="e.g. AABCC1234D"
                           value="<?= esc(old('company_pan', $gstRecord['company_pan'] ?? '')) ?>">
                </div>

                <!-- Company PAN Upload (shown only for non-Proprietorship) -->
                <div class="col-md-6" id="companyPanImageField" style="display:none;">
                    <label class="form-label fw-semibold">Company PAN Document <span class="text-danger">*</span></label>
                    <input type="file" name="company_pan_image" id="companyPanImage"
                           class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                    <div class="form-text text-muted">JPG, PNG, or PDF — max 2 MB</div>
                    <?php if (!empty($gstRecord['company_pan_image'])): ?>
                        <div class="mt-1">
                            <small class="text-success">
                                <i class="bi bi-check-circle me-1"></i>Document already uploaded.
                                Upload a new file only if you want to replace it.
                            </small>
                        </div>
                    <?php endif; ?>
                </div>

            </div><!-- /.row -->

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-dark fw-semibold px-4">
                    <i class="bi bi-save me-1"></i>Save GST Details
                </button>
                <?php if ($isGstRegistered): ?>
                    <button type="button" class="btn btn-outline-secondary"
                            onclick="toggleGstForm(false)">Cancel</button>
                <?php endif; ?>
            </div>

        </form><!-- /#gstForm -->

        <?php if (!$isGstRegistered): ?>
            <p class="text-muted mt-3 mb-0" style="font-size:12px;">
                Fill in the form above only if your commission payouts are made to a
                GST-registered entity. Leaving this blank means no GST details will appear on your invoices.
            </p>
        <?php endif; ?>
        <?php endif; /* companyBrokerEnabled */ ?>

    </div><!-- /.card-body -->
</div><!-- /.card -->

<script>
    function toggleGstForm(show) {
        document.getElementById('gstForm').style.display = show ? 'block' : 'none';
    }

    function toggleCompanyPanFields() {
        var type = document.getElementById('companyType').value;
        var needsPan = ['LLC', 'Private Limited', 'Public Limited'].includes(type);
        document.getElementById('companyPanField').style.display      = needsPan ? 'block' : 'none';
        document.getElementById('companyPanImageField').style.display = needsPan ? 'block' : 'none';

        // Toggle required attribute
        var panInput = document.querySelector('[name="company_pan"]');
        var panFile  = document.getElementById('companyPanImage');
        if (panInput)  panInput.required = needsPan;
        if (panFile)   panFile.required  = needsPan;
    }

    // Run on page load in case old() values are pre-filled
    document.addEventListener('DOMContentLoaded', toggleCompanyPanFields);
</script>