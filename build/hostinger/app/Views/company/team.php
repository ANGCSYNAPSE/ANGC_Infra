<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-3" id="cbContent">

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h4 class="mb-0"><i class="fas fa-people-group text-primary me-2"></i>My Team</h4>
            <small class="text-muted">Agents who onboard customers under <strong><?= esc($owner['first_name'] . ' ' . $owner['last_name']) ?></strong>. Sales &amp; commission accrue to your company account.</small>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle me-1"></i><?= esc(session()->getFlashdata('success')) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show"><i class="fas fa-exclamation-triangle me-1"></i><?= esc(session()->getFlashdata('error')) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>

    <div class="row g-3">
        <!-- Add member -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white fw-bold"><i class="fas fa-user-plus me-1"></i> Add Team Member</div>
                <div class="card-body">
                    <form action="<?= site_url('company-team/add') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">First Name *</label>
                            <input type="text" name="first_name" class="form-control form-control-sm" required value="<?= esc(old('first_name')) ?>">
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Last Name</label>
                            <input type="text" name="last_name" class="form-control form-control-sm" value="<?= esc(old('last_name')) ?>">
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Email *</label>
                            <input type="email" name="email" class="form-control form-control-sm" required value="<?= esc(old('email')) ?>">
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Mobile *</label>
                            <input type="text" name="mobile" class="form-control form-control-sm" required value="<?= esc(old('mobile')) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Password *</label>
                            <input type="text" name="password" class="form-control form-control-sm" required minlength="8" placeholder="min 8 characters">
                            <div class="form-text">Share these login details with your team member.</div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm w-100"><i class="fas fa-plus me-1"></i>Add Member</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Member list -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light fw-bold d-flex justify-content-between">
                    <span>Team Members</span>
                    <span class="badge bg-secondary"><?= count($members) ?></span>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($members)): ?>
                        <div class="p-4 text-muted text-center">No team members yet. Add your first agent on the left.</div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-sm table-hover mb-0 align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Member</th>
                                        <th class="text-center">Sourced</th>
                                        <th class="text-center">Sales</th>
                                        <th class="text-end">Value</th>
                                        <th class="text-end">Commission</th>
                                        <th class="text-center">Status</th>
                                        <th>Referral Link</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($members as $m): ?>
                                    <?php $link = site_url('register') . '?ref=' . esc($ownerRef, 'url') . 'br&t=' . (int) $m['id']; ?>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold"><?= esc(trim($m['first_name'] . ' ' . $m['last_name'])) ?></div>
                                            <small class="text-muted"><?= esc($m['email']) ?> · <?= esc($m['mobile']) ?></small>
                                        </td>
                                        <td class="text-center"><span class="badge bg-info"><?= (int) ($counts[$m['id']] ?? 0) ?></span></td>
                                        <td class="text-center"><?= (int) ($stats[$m['id']]['sales'] ?? 0) ?></td>
                                        <td class="text-end">₹<?= number_format((float) ($stats[$m['id']]['value'] ?? 0), 0) ?></td>
                                        <td class="text-end">₹<?= number_format((float) ($stats[$m['id']]['commission'] ?? 0), 0) ?></td>
                                        <td class="text-center">
                                            <span class="badge bg-<?= ($m['status'] ?? '') === 'active' ? 'success' : 'secondary' ?>"><?= esc($m['status'] ?? '') ?></span>
                                        </td>
                                        <td style="max-width:220px;">
                                            <div class="input-group input-group-sm">
                                                <input type="text" class="form-control form-control-sm" value="<?= $link ?>" readonly onclick="this.select()" style="font-size:.72rem;">
                                                <button class="btn btn-outline-secondary" type="button" onclick="navigator.clipboard && navigator.clipboard.writeText('<?= $link ?>'); this.innerHTML='<i class=\'fas fa-check\'></i>';" title="Copy"><i class="fas fa-copy"></i></button>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <form action="<?= site_url('company-team/toggle') ?>" method="post" class="d-inline" data-confirm="<?= ($m['status'] ?? '') === 'active' ? 'Deactivate' : 'Activate' ?> this member?" data-confirm-title="Change member status" data-confirm-tone="warning" data-confirm-ok="Continue">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
                                                <button class="btn btn-sm btn-outline-<?= ($m['status'] ?? '') === 'active' ? 'danger' : 'success' ?>">
                                                    <?= ($m['status'] ?? '') === 'active' ? 'Deactivate' : 'Activate' ?>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <p class="text-muted small mt-2 mb-0"><i class="fas fa-info-circle me-1"></i>When someone signs up through a member's referral link, they are sponsored by your company (so all commission is yours), and the member is recorded as having sourced them.</p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
