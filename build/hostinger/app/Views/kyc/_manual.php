<?php /* Admin approves KYC after checking the documents by hand. $user, $bankAccounts */ ?>
<?php
$identityOk = ($user['kyc_status'] ?? '') === 'verified';
$docUrl     = static fn (string $kind): string => site_url('secure/doc/' . (int) $user['id'] . '/' . $kind);
?>
<div class="pf-card">
    <div class="pf-card-body">
        <h5 class="mb-1">Manual KYC approval</h5>
        <p class="text-muted small mb-3">Use this after you have checked the documents yourself. Every approval is logged with your name.</p>

        <div class="mb-2 small">
            PAN: <strong><?= esc($user['pancard'] ?: 'not entered') ?></strong>
            <?php if (!empty($user['panimage'])): ?> · <a href="<?= esc($docUrl('pan'), 'attr') ?>" target="_blank">PAN card</a><?php endif; ?><br>
            Aadhaar: <strong><?= esc($user['aadhar'] ?: 'not entered') ?></strong>
            <?php if (!empty($user['aadharfimage'])): ?> · <a href="<?= esc($docUrl('aadhar-front'), 'attr') ?>" target="_blank">Front</a><?php endif; ?>
            <?php if (!empty($user['aadharbimage'])): ?> · <a href="<?= esc($docUrl('aadhar-back'), 'attr') ?>" target="_blank">Back</a><?php endif; ?><br>
            Identity: <strong><?= $identityOk ? 'Verified' : 'Not verified' ?></strong>
        </div>
        <form method="post" action="<?= site_url('kyc/admin/manual-identity') ?>" class="d-flex flex-wrap gap-2 mb-3">
            <?= csrf_field() ?>
            <input type="hidden" name="user_id" value="<?= (int) $user['id'] ?>">
            <input type="text" name="note" class="form-control form-control-sm" style="max-width:260px" placeholder="Note (what you checked)" maxlength="200">
            <?php if ($identityOk): ?>
                <button class="btn btn-sm btn-outline-danger" name="decision" value="revoke">Remove identity approval</button>
            <?php else: ?>
                <button class="btn btn-sm btn-success" name="decision" value="approve">Approve identity</button>
            <?php endif; ?>
        </form>

        <?php if (empty($bankAccounts)): ?>
            <div class="small text-muted">No bank account added yet.</div>
        <?php endif; ?>
        <?php foreach ($bankAccounts as $bank): ?>
            <form method="post" action="<?= site_url('kyc/admin/manual-bank') ?>" class="d-flex flex-wrap align-items-center gap-2 border-top py-2">
                <?= csrf_field() ?>
                <input type="hidden" name="user_id" value="<?= (int) $user['id'] ?>">
                <input type="hidden" name="bank_id" value="<?= (int) $bank['id_bank'] ?>">
                <span class="small me-auto"><?= esc($bank['bankname']) ?> · <?= esc($bank['accountnumber']) ?> · <?= esc($bank['bankifsc']) ?> · <?= esc($bank['accountname']) ?></span>
                <?php if (!empty($bank['is_disabled'])): ?>
                    <span class="badge bg-secondary">Disabled</span>
                <?php elseif (!empty($bank['is_verified'])): ?>
                    <span class="badge bg-success">Verified</span>
                    <button class="btn btn-sm btn-outline-danger" name="decision" value="revoke">Remove approval</button>
                <?php else: ?>
                    <button class="btn btn-sm btn-success" name="decision" value="approve">Approve account</button>
                <?php endif; ?>
            </form>
        <?php endforeach; ?>
    </div>
</div>
