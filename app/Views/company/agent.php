<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $link = site_url('register') . '?ref=' . esc($company['ref_code'] ?? '', 'url') . 'br&t=' . (int) $agent['id']; ?>
<div class="container-fluid py-3" id="cbContent">

    <div class="mb-3">
        <h4 class="mb-0"><i class="fas fa-user-tag text-primary me-2"></i>My Dashboard</h4>
        <small class="text-muted">You onboard customers for <strong><?= esc(trim(($company['first_name'] ?? '') . ' ' . ($company['last_name'] ?? ''))) ?></strong>. Sign-ups through your link are credited to the company; you are recorded as the sourcing member.</small>
    </div>

    <?php
        $total = count($customers);
        $cm = date('Y-m'); $thisMonth = 0;
        foreach ($customers as $c) {
            if (!empty($c['created_at']) && substr((string) $c['created_at'], 0, 7) === $cm) $thisMonth++;
        }
    ?>
    <?php $st = $stats ?? ['sales' => 0, 'value' => 0, 'commission' => 0]; ?>
    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm"><div class="card-body py-3">
                <div class="text-muted small"><i class="fas fa-users me-1"></i>Total Sourced</div>
                <div class="h4 mb-0 fw-bold text-primary"><?= $total ?></div>
            </div></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm"><div class="card-body py-3">
                <div class="text-muted small"><i class="fas fa-calendar-day me-1"></i>This Month</div>
                <div class="h4 mb-0 fw-bold text-success"><?= $thisMonth ?></div>
            </div></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm"><div class="card-body py-3">
                <div class="text-muted small"><i class="fas fa-file-invoice-dollar me-1"></i>Verified Sales</div>
                <div class="h4 mb-0 fw-bold text-info"><?= (int) $st['sales'] ?></div>
            </div></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm"><div class="card-body py-3">
                <div class="text-muted small"><i class="fas fa-indian-rupee-sign me-1"></i>Sales Value</div>
                <div class="h5 mb-0 fw-bold">₹<?= number_format((float) $st['value'], 0) ?></div>
            </div></div>
        </div>
        <div class="col-12 col-md-6">
            <div class="card border-0 shadow-sm"><div class="card-body py-3">
                <div class="text-muted small"><i class="fas fa-hand-holding-dollar me-1"></i>Commission Generated for Company</div>
                <div class="h5 mb-0 fw-bold text-success">₹<?= number_format((float) $st['commission'], 2) ?></div>
            </div></div>
        </div>
        <div class="col-12 col-md-6">
            <div class="card border-0 shadow-sm"><div class="card-body py-3">
                <div class="text-muted small"><i class="fas fa-building me-1"></i>Working Under</div>
                <div class="h6 mb-0 fw-bold"><?= esc(trim(($company['first_name'] ?? '') . ' ' . ($company['last_name'] ?? ''))) ?></div>
            </div></div>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-3">
        <div class="card-header bg-primary text-white fw-bold"><i class="fas fa-link me-1"></i> Your Referral Link</div>
        <div class="card-body">
            <div class="input-group">
                <input type="text" class="form-control" value="<?= $link ?>" readonly onclick="this.select()">
                <button class="btn btn-outline-primary" type="button" onclick="navigator.clipboard && navigator.clipboard.writeText('<?= $link ?>'); this.innerHTML='<i class=\'fas fa-check\'></i> Copied';"><i class="fas fa-copy me-1"></i>Copy</button>
            </div>
            <div class="form-text">Share this link with prospective customers. Do not change the link — the tag at the end records that you sourced the sign-up.</div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-light fw-bold d-flex justify-content-between">
            <span>Customers You Sourced</span>
            <span class="badge bg-secondary"><?= count($customers) ?></span>
        </div>
        <div class="card-body p-0">
            <?php if (empty($customers)): ?>
                <div class="p-4 text-muted text-center">No sign-ups yet. Share your referral link to get started.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0 align-middle">
                        <thead class="table-light"><tr><th>#</th><th>Name</th><th>Email</th><th>Mobile</th><th>Joined</th></tr></thead>
                        <tbody>
                        <?php foreach ($customers as $i => $c): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td class="fw-semibold"><?= esc(trim($c['first_name'] . ' ' . $c['last_name'])) ?></td>
                                <td><?= esc($c['email']) ?></td>
                                <td><?= esc($c['mobile'] ?? '') ?></td>
                                <td><?= !empty($c['created_at']) ? date('d M Y', strtotime($c['created_at'])) : '—' ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
