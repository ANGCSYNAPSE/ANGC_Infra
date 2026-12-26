<?= view('layouts/header'); ?>
    <link href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css')?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
    <script src="<?= base_url('assets/js/config.js?v=20261026');?>"></script>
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
                <?= view('layouts/settingshead', [
                        'heroTitle'     => 'Company Settings',
                        'heroSub'       => 'Company profile, addresses, bank accounts and refund form',
                        'activeSetting' => 'company',
                ]) ?>

                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <h4 class="page-title">Multi-Branch Corporate Settings</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">ANGC Infra</a></li>
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Settings</a></li>
                                        <li class="breadcrumb-item active">Company Settings</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php if (session('success')): ?>
                        <div class="alert alert-success shadow-sm mb-3 font-weight-semibold"><?= esc(session('success')) ?></div>
                    <?php endif; ?>
                    <?php if (session('error')): ?>
                        <div class="alert alert-danger shadow-sm mb-3 font-weight-semibold"><?= esc(session('error')) ?></div>
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-xl-5">
                            <div class="card shadow-sm border-0 mb-4">
                                <div class="card-header bg-secondary text-white fw-bold py-2">Entity Core Registry</div>
                                <div class="card-body">
                                    <form action="/settings/companysettings/update" method="post">
                                        <?= csrf_field() ?>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Company Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="company_name" value="<?= esc($settings['company_name'] ?? '') ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Corporate Identification Number (CIN)</label>
                                            <input type="text" class="form-control" name="cin_no" value="<?= esc($settings['cin_no'] ?? '') ?>" placeholder="U12345DL2026PTC000000">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">GST Identification Number</label>
                                            <input type="text" class="form-control" name="gst_no" value="<?= esc($settings['gst_no'] ?? '') ?>" placeholder="07AAAAA0000A1Z5">
                                        </div>
                                        <button type="submit" class="btn btn-success btn-sm shadow-sm"><i class="uil uil-save me-1"></i> Save Base Identity</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-7">
                            <div class="card shadow-sm border-0 mb-4">
                                <div class="card-header bg-primary text-white fw-bold py-2">Add Office Branch / Address Record</div>
                                <div class="card-body">
                                    <form action="/settings/companysettings/addaddress" method="post">
                                        <?= csrf_field() ?>
                                        <div class="row g-2">
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Branch/Office Identifier <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control form-control-sm" name="branch_name" required placeholder="e.g., Gurugram Hub, HQ">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Address Type Definition <span class="text-danger">*</span></label>
                                                <select class="form-select form-select-sm" name="address_type" required>
                                                    <option value="Corporate Address">Corporate Address</option>
                                                    <option value="Registered Address">Registered Address</option>
                                                    <option value="Sales Office">Sales Office</option>
                                                </select>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label fw-semibold">Street Address Info <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control form-control-sm" name="address" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label fw-semibold">City <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control form-control-sm" name="city" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label fw-semibold">State <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control form-control-sm" name="state" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label fw-semibold">Postal Zip Code <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control form-control-sm" name="zip_code" required>
                                            </div>
                                            <div class="col-12 pt-2">
                                                <button type="submit" class="btn btn-primary btn-sm shadow-sm"><i class="uil uil-plus me-1"></i> Add Branch Office</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card shadow-sm border-0">
                                <div class="card-header bg-dark text-white fw-bold py-2">Configured Locations/Branches Array Matrix</div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Office / Branch Name</th>
                                                    <th>Location Type Category</th>
                                                    <th>Complete Address Parameters</th>
                                                    <th>Postal Zip</th>
                                                    <th class="text-center">Action Handlers</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if(!empty($addresses)): foreach($addresses as $addr): ?>
                                                <tr>
                                                    <td class="fw-bold text-dark"><?= esc($addr['branch_name']) ?></td>
                                                    <td>
                                                        <?php if($addr['address_type'] === 'Registered Address'): ?>
                                                            <span class="badge bg-success rounded-pill px-2">Registered Address</span>
                                                        <?php elseif($addr['address_type'] === 'Corporate Address'): ?>
                                                            <span class="badge bg-info rounded-pill px-2">Corporate Address</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-warning text-dark rounded-pill px-2">Sales Office</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?= esc($addr['address']) . ", " . esc($addr['city']) . ", " . esc($addr['state']) ?></td>
                                                    <td><code><?= esc($addr['zip_code']) ?></code></td>
                                                    <td class="text-center">
                                                        <button type="button" class="btn btn-sm btn-outline-primary border-0 btn-edit-address"
                                                            data-id="<?= esc($addr['id'], 'attr') ?>"
                                                            data-branch_name="<?= esc($addr['branch_name'], 'attr') ?>"
                                                            data-address_type="<?= esc($addr['address_type'], 'attr') ?>"
                                                            data-address="<?= esc($addr['address'], 'attr') ?>"
                                                            data-city="<?= esc($addr['city'], 'attr') ?>"
                                                            data-state="<?= esc($addr['state'], 'attr') ?>"
                                                            data-zip_code="<?= esc($addr['zip_code'], 'attr') ?>"
                                                            title="Edit this address">
                                                            <i class="bi bi-pencil-fill"></i>
                                                        </button>
                                                        <a href="/settings/companysettings/deleteaddress/<?= $addr['id'] ?>" class="btn btn-sm btn-outline-danger border-0" data-confirm="Remove this branch office location data record profile layer?" data-confirm-title="Delete" data-confirm-tone="danger" data-confirm-ok="Delete" title="Delete this address">
                                                            <i class="bi bi-trash-fill"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <?php endforeach; else: ?>
                                                <tr><td colspan="5" class="text-center py-3 text-muted">No specific office records localized.</td></tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Refund Form Document -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card shadow-sm border-0 mb-4">
                                <div class="card-header bg-secondary text-white fw-bold py-2">
                                    <i class="uil uil-file-download-alt me-1"></i> Refund Form Document
                                </div>
                                <div class="card-body">
                                    <p class="text-muted mb-3" style="font-size:.85rem;">
                                        This is the blank form set applicants download on the refund process page (they fill, sign, scan &amp; re-upload, then courier the physical copies). Upload a single <strong>PDF (max 10&nbsp;MB)</strong> to replace it — the download link on the refund page updates automatically.
                                    </p>

                                    <div class="mb-3">
                                        <span class="fw-semibold me-2">Current form:</span>
                                        <?php if (!empty($refundFormExists)): ?>
                                            <a href="<?= esc($refundFormUrl) ?>" target="_blank" class="btn btn-outline-success btn-sm">
                                                <i class="uil uil-download-alt me-1"></i> View / Download current PDF
                                            </a>
                                            <?php if (!empty($refundFormUploadedAt)): ?>
                                                <span class="text-muted ms-2" style="font-size:.8rem;">Last updated: <?= esc($refundFormUploadedAt) ?></span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">No form uploaded yet</span>
                                        <?php endif; ?>
                                    </div>

                                    <form action="/settings/companysettings/refundform" method="post" enctype="multipart/form-data" class="row g-2 align-items-end">
                                        <?= csrf_field() ?>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Upload new refund form (PDF, max 10 MB)</label>
                                            <input type="file" name="refund_form" accept="application/pdf" class="form-control" required>
                                        </div>
                                        <div class="col-md-3">
                                            <button type="submit" class="btn btn-success btn-sm shadow-sm">
                                                <i class="uil uil-upload me-1"></i> Upload / Replace
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xl-4">
                            <div class="card shadow-sm border-0 mb-4">
                                <div id="company-bank-accounts" class="card-header bg-primary text-white fw-bold py-2">Add Bank Profile</div>
                                <div class="card-body">
                                    <form action="/settings/companysettings/addbank" method="post">
                                        <?= csrf_field() ?>
                                        <div class="mb-2">
                                            <label class="form-label fw-semibold">Bank Name</label>
                                            <input type="text" class="form-control form-control-sm" name="bank_name" required>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label fw-semibold">Account Number</label>
                                            <input type="text" class="form-control form-control-sm" name="account_no" required>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label fw-semibold">IFSC Code</label>
                                            <input type="text" class="form-control form-control-sm" name="ifsc_code" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Branch Address</label>
                                            <input type="text" class="form-control form-control-sm" name="branch_address" required>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-sm w-100"><i class="uil uil-plus"></i> Save Bank Profile</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-8">
                            <div class="card shadow-sm border-0">
                                <div class="card-header bg-dark text-white fw-bold py-2">Configured Corporate Accounts Ledger</div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Bank</th>
                                                    <th>Account No</th>
                                                    <th>IFSC</th>
                                                    <th class="text-center">Shown to User</th>
                                                    <th class="text-center">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if(!empty($banks)): foreach($banks as $b): ?>
                                                <tr>
                                                    <td class="fw-bold text-dark"><?= esc($b['bank_name']) ?></td>
                                                    <td><code><?= esc($b['account_no']) ?></code></td>
                                                    <td><span class="badge bg-light text-dark"><?= esc($b['ifsc_code']) ?></span></td>
                                                    <td class="text-center">
                                                        <?= $b['is_active'] == 1
                                                            ? '<span class="badge bg-success rounded-pill px-2"><i class="bi bi-star-fill"></i> Default</span>'
                                                            : '<span class="badge bg-light text-dark rounded-pill px-2">Not shown</span>' ?>
                                                    </td>
                                                    <td class="text-center">
                                                        <button type="button" class="btn btn-xs btn-outline-primary rounded-pill me-1 btn-edit-bank"
                                                            data-id="<?= esc($b['id'], 'attr') ?>"
                                                            data-bank_name="<?= esc($b['bank_name'], 'attr') ?>"
                                                            data-account_no="<?= esc($b['account_no'], 'attr') ?>"
                                                            data-ifsc_code="<?= esc($b['ifsc_code'], 'attr') ?>"
                                                            data-branch_address="<?= esc($b['branch_address'] ?? '', 'attr') ?>"
                                                            title="Edit this account"><i class="bi bi-pencil-fill"></i> Edit</button>
                                                        <?php if($b['is_active'] == 0): ?>
                                                            <a href="/settings/companysettings/activatebank/<?= $b['id'] ?>" class="btn btn-xs btn-outline-success rounded-pill me-1" data-confirm="Set this account as the default shown to users? It will replace the current default." data-confirm-title="Change default" data-confirm-tone="warning" data-confirm-ok="Set default"><i class="bi bi-star me-1"></i>Set as Default</a>
                                                            <a href="/settings/companysettings/deletebank/<?= $b['id'] ?>" class="btn btn-xs btn-outline-danger border-0" data-confirm="Remove account endpoint profile layer?" data-confirm-title="Delete" data-confirm-tone="danger" data-confirm-ok="Delete"><i class="bi bi-trash-fill"></i></a>
                                                        <?php else: ?>
                                                            <span class="badge bg-secondary rounded-pill"><i class="bi bi-star-fill me-1"></i>Current Default</span>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                                <?php endforeach; else: ?>
                                                <tr><td colspan="5" class="text-center py-3 text-muted">No banking entries logged.</td></tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                <?= view('layouts/settingsfoot') ?>
            </div>
            <?= view('layouts/footer.php') ?>
        </div>
    </div>

    <!-- Edit Address Modal -->
    <div class="modal fade" id="editAddressModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form action="/settings/companysettings/updateaddress" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" id="edit_addr_id">
                    <div class="modal-header bg-primary text-white py-2">
                        <h5 class="modal-title fw-bold"><i class="uil uil-edit me-1"></i> Edit Office Branch / Address</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Branch/Office Identifier <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="branch_name" id="edit_addr_branch_name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Address Type Definition <span class="text-danger">*</span></label>
                                <select class="form-select form-select-sm" name="address_type" id="edit_addr_address_type" required>
                                    <option value="Corporate Address">Corporate Address</option>
                                    <option value="Registered Address">Registered Address</option>
                                    <option value="Sales Office">Sales Office</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Street Address Info <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="address" id="edit_addr_address" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">City <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="city" id="edit_addr_city" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">State <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="state" id="edit_addr_state" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Postal Zip Code <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="zip_code" id="edit_addr_zip_code" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer py-2">
                        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-sm btn-primary"><i class="uil uil-save me-1"></i> Update Address</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Bank Modal -->
    <div class="modal fade" id="editBankModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="/settings/companysettings/updatebank" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" id="edit_bank_id">
                    <div class="modal-header bg-primary text-white py-2">
                        <h5 class="modal-title fw-bold"><i class="uil uil-edit me-1"></i> Edit Bank Profile</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-2">
                            <label class="form-label fw-semibold">Bank Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="bank_name" id="edit_bank_name" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label fw-semibold">Account Number <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="account_no" id="edit_bank_account_no" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label fw-semibold">IFSC Code <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="ifsc_code" id="edit_bank_ifsc_code" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label fw-semibold">Branch Address <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="branch_address" id="edit_bank_branch_address" required>
                        </div>
                    </div>
                    <div class="modal-footer py-2">
                        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-sm btn-primary"><i class="uil uil-save me-1"></i> Update Bank</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="<?=site_url("assets/js/vendor.min.js")?>"></script>
    <script src="<?=site_url("assets/js/app.js?v=20261026")?>"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Populate Edit Address modal from the clicked row's data-* attributes
            document.querySelectorAll('.btn-edit-address').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    document.getElementById('edit_addr_id').value           = btn.dataset.id || '';
                    document.getElementById('edit_addr_branch_name').value   = btn.dataset.branch_name || '';
                    document.getElementById('edit_addr_address_type').value  = btn.dataset.address_type || '';
                    document.getElementById('edit_addr_address').value       = btn.dataset.address || '';
                    document.getElementById('edit_addr_city').value          = btn.dataset.city || '';
                    document.getElementById('edit_addr_state').value         = btn.dataset.state || '';
                    document.getElementById('edit_addr_zip_code').value      = btn.dataset.zip_code || '';
                    new bootstrap.Modal(document.getElementById('editAddressModal')).show();
                });
            });

            // Populate Edit Bank modal from the clicked row's data-* attributes
            document.querySelectorAll('.btn-edit-bank').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    document.getElementById('edit_bank_id').value             = btn.dataset.id || '';
                    document.getElementById('edit_bank_name').value           = btn.dataset.bank_name || '';
                    document.getElementById('edit_bank_account_no').value     = btn.dataset.account_no || '';
                    document.getElementById('edit_bank_ifsc_code').value      = btn.dataset.ifsc_code || '';
                    document.getElementById('edit_bank_branch_address').value = btn.dataset.branch_address || '';
                    new bootstrap.Modal(document.getElementById('editBankModal')).show();
                });
            });
        });
    </script>
</body>
</html>
