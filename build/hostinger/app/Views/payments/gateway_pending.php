<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-0"><i class="fas fa-clock text-warning me-2"></i>Pending Razorpay Payments</h4>
            <small class="text-muted">In-flight gateway rows that haven't been reconciled yet</small>
        </div>
        <div class="d-flex gap-2 align-items-center">
            <label for="minutesFilter" class="form-label mb-0 small fw-bold">Older than</label>
            <select id="minutesFilter" class="form-select form-select-sm" style="width:auto;"
                    onchange="window.location.href='<?= site_url('payments/gateway-pending') ?>?minutes='+this.value">
                <?php foreach ([15, 30, 60, 120, 360, 1440, 10080] as $m): ?>
                    <option value="<?= $m ?>" <?= $minutes_old == $m ? 'selected' : '' ?>>
                        <?= $m < 60 ? $m . ' min' : ($m < 1440 ? round($m/60, 1) . ' hr' : round($m/1440, 1) . ' day') ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <a href="<?= site_url('payments/gateway-pending') ?>?minutes=<?= $minutes_old ?>"
               class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-sync"></i> Refresh
            </a>
        </div>
    </div>

    <?= view('partials/_project_scope', [
            'projectScope'     => $projectScope     ?? null,
            'projectScopeName' => $projectScopeName ?? 'All Projects',
            'scopeProjects'    => $scopeProjects    ?? [],
            'scopeIsMulti'     => $scopeIsMulti     ?? false,
    ]) ?>

    <?php if (empty($rows)): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle me-2"></i>
            No stale Pending payments found older than <?= $minutes_old ?> minutes. All clean!
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            <?= count($rows) ?> row(s) stuck in Pending. Click <strong>Reconcile</strong> to query Razorpay
            for the real status, or <strong>Mark Abandoned</strong> if you're certain the user never paid.
        </div>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Sale ID</th>
                                <th>User</th>
                                <th>Project</th>
                                <th>Order ID (Razorpay)</th>
                                <th class="text-end">Amount</th>
                                <th>Created</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rows as $r): ?>
                                <tr id="row-<?= $r['id'] ?>">
                                    <td><strong><?= esc($r['sale_id']) ?></strong></td>
                                    <td>
                                        <div><?= esc(($r['first_name'] ?? '') . ' ' . ($r['last_name'] ?? '')) ?></div>
                                        <small class="text-muted"><?= esc($r['email'] ?? '') ?> · <?= esc($r['mobile'] ?? '') ?></small>
                                    </td>
                                    <td><?= esc($r['project_name'] ?? '—') ?></td>
                                    <td><code style="font-size:0.78rem;"><?= esc($r['transaction_id']) ?></code></td>
                                    <td class="text-end">₹<?= number_format($r['amount_billed'], 2) ?></td>
                                    <td>
                                        <span title="<?= esc($r['created_at']) ?>">
                                            <?= date('d M, H:i', strtotime($r['created_at'])) ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-primary"
                                                onclick="reconcile(<?= $r['id'] ?>)">
                                            <i class="fas fa-search-dollar"></i> Reconcile
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                                onclick="markAbandoned(<?= $r['id'] ?>)">
                                            <i class="fas fa-times"></i> Abandoned
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>

</div>
<?= $this->endSection() ?>


<?= $this->section('scripts') ?>
<script>
function getCsrfPair() {
    const el = document.querySelector('input[name^="csrf_"]') || document.querySelector('meta[name="csrf-token"]');
    if (!el) return null;
    return { name: el.name || 'csrf_token_name', value: el.value || el.content };
}
function refreshCsrfFromResp(resp) {
    if (!resp || !resp.csrf) return;
    const el = document.querySelector(`input[name="${resp.csrf.csrf_token_name}"]`);
    if (el) el.value = resp.csrf.csrf_hash;
}

async function reconcile(paymentId) {
    if (!await gsConfirm({ title: 'Reconcile with Razorpay?',
        message: "Query Razorpay for this order's real status and update it here.",
        tone: 'primary', okLabel: 'Reconcile' })) return;

    const fd = new FormData();
    fd.append('payment_id', paymentId);
    const csrf = getCsrfPair();
    if (csrf) fd.append(csrf.name, csrf.value);

    try {
        const r = await fetch('<?= site_url('payments/gateway-reconcile') ?>', {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
            body: fd
        });
        const data = await r.json();
        refreshCsrfFromResp(data);
        alert(data.message || (data.success ? 'Done.' : 'Failed.'));
        if (data.success && data.action !== 'still_pending') {
            const row = document.getElementById('row-' + paymentId);
            if (row) row.remove();
        }
    } catch (e) {
        alert('Network error. Please try again.');
    }
}

async function markAbandoned(paymentId) {
    const reason = prompt('Reason for marking abandoned:', 'User abandoned checkout');
    if (reason === null) return;

    const fd = new FormData();
    fd.append('payment_id', paymentId);
    fd.append('reason', reason);
    const csrf = getCsrfPair();
    if (csrf) fd.append(csrf.name, csrf.value);

    try {
        const r = await fetch('<?= site_url('payments/gateway-mark-abandoned') ?>', {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
            body: fd
        });
        const data = await r.json();
        refreshCsrfFromResp(data);
        alert(data.message || (data.success ? 'Done.' : 'Failed.'));
        if (data.success) {
            const row = document.getElementById('row-' + paymentId);
            if (row) row.remove();
        }
    } catch (e) {
        alert('Network error. Please try again.');
    }
}
</script>
<?= $this->endSection() ?>