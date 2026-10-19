<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Income Adjustment Requests | Nivara Grand</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured System To Generate Earnings" name="description" />
    <meta content="iMolecule" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="csrf-name" content="<?= csrf_token() ?>">
    <meta name="csrf-hash" content="<?= csrf_hash() ?>">

    <?= view('layouts/_favicon') ?>
    <link href="<?= base_url('assets/css/icons.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/app.min.css') ?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

    <script src="<?= base_url('assets/js/config.js') ?>"></script>

    <style>
        :root {
            --pp-bg:#f0f2f7; --pp-surface:#fff; --pp-border:#e4e8f0;
            --pp-text-primary:#0d1b2a; --pp-text-secondary:#5a6a85; --pp-text-muted:#8fa0b8;
            --pp-accent:#3b5bdb; --pp-accent-light:#eef1fd;
            --pp-success:#0a9e6e; --pp-success-bg:#e8faf4; --pp-warning:#d48806; --pp-warning-bg:#fff8e6;
            --pp-danger:#d63031; --pp-danger-bg:#fdf0f0; --pp-info:#0984e3; --pp-info-bg:#e8f4fd;
            --pp-shadow-sm:0 1px 3px rgba(13,27,42,.06),0 1px 2px rgba(13,27,42,.04);
            --pp-shadow:0 4px 16px rgba(13,27,42,.08),0 1px 4px rgba(13,27,42,.05);
            --pp-radius:12px; --pp-radius-sm:8px; --pp-radius-xs:6px;
        }
        body, .content-page { font-family:'DM Sans',sans-serif !important; background-color:var(--pp-bg) !important; }

        .pp-page-header { display:flex; align-items:flex-start; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-bottom:24px; padding:28px 0 0; }
        .pp-page-header h1 { font-size:1.55rem; font-weight:700; color:var(--pp-text-primary); letter-spacing:-.02em; margin:0 0 4px; }
        .pp-breadcrumb { display:flex; align-items:center; gap:6px; font-size:.78rem; color:var(--pp-text-muted); }
        .pp-breadcrumb a { color:var(--pp-text-secondary); text-decoration:none; }
        .pp-breadcrumb .pp-bc-sep { opacity:.5; }
        .pp-refresh { display:inline-flex; align-items:center; gap:6px; font-size:.8rem; font-weight:600; padding:8px 14px; border-radius:var(--pp-radius-xs); border:1.5px solid var(--pp-border); background:var(--pp-surface); color:var(--pp-text-secondary); text-decoration:none; }
        .pp-refresh:hover { background:var(--pp-accent-light); border-color:var(--pp-accent); color:var(--pp-accent); }

        .pp-stats-row { display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:16px; margin-bottom:24px; }
        .pp-stat-card { background:var(--pp-surface); border-radius:var(--pp-radius); border:1px solid var(--pp-border); padding:18px 20px; display:flex; align-items:center; gap:16px; box-shadow:var(--pp-shadow-sm); }
        .pp-stat-icon { width:44px; height:44px; border-radius:var(--pp-radius-sm); display:flex; align-items:center; justify-content:center; font-size:1.2rem; flex-shrink:0; }
        .pp-stat-icon.blue { background:var(--pp-accent-light); color:var(--pp-accent); }
        .pp-stat-icon.amber { background:var(--pp-warning-bg); color:var(--pp-warning); }
        .pp-stat-icon.green { background:var(--pp-success-bg); color:var(--pp-success); }
        .pp-stat-value { font-size:1.5rem; font-weight:700; color:var(--pp-text-primary); line-height:1.1; font-variant-numeric:tabular-nums; }
        .pp-stat-label { font-size:.72rem; font-weight:500; color:var(--pp-text-muted); text-transform:uppercase; letter-spacing:.05em; margin-top:2px; }

        .pp-card { background:var(--pp-surface); border-radius:var(--pp-radius); border:1px solid var(--pp-border); box-shadow:var(--pp-shadow); overflow:hidden; }
        .pp-card-header { display:flex; align-items:center; gap:9px; padding:18px 22px; border-bottom:1px solid var(--pp-border); }
        .pp-card-title { font-size:1rem; font-weight:700; color:var(--pp-text-primary); display:flex; align-items:center; gap:9px; }
        .pp-card-title-icon { width:34px; height:34px; border-radius:var(--pp-radius-sm); background:var(--pp-success-bg); color:var(--pp-success); display:flex; align-items:center; justify-content:center; }

        .pp-table { width:100%; border-collapse:separate; border-spacing:0; font-size:.875rem; }
        .pp-table thead th { background:#f7f8fc; color:var(--pp-text-secondary); font-size:.7rem; font-weight:600; text-transform:uppercase; letter-spacing:.07em; padding:13px 16px; border-bottom:2px solid var(--pp-border); text-align:left; white-space:nowrap; }
        .pp-table tbody td { padding:13px 16px; border-bottom:1px solid var(--pp-border); color:var(--pp-text-primary); vertical-align:middle; }
        .pp-table tbody tr:last-child td { border-bottom:none; }
        .pp-table tbody tr:hover td { background:#f7f9ff; }
        .pp-uname { font-weight:600; color:var(--pp-text-primary); }
        .pp-usub { font-size:.75rem; color:var(--pp-text-muted); font-family:'DM Mono',monospace; }
        .pp-mono { font-family:'DM Mono',monospace; }
        .pp-amt { font-family:'DM Mono',monospace; font-weight:700; }
        .pp-badge { display:inline-flex; align-items:center; gap:5px; font-size:.72rem; font-weight:600; padding:4px 10px; border-radius:20px; white-space:nowrap; text-transform:capitalize; }
        .pp-badge.pending { background:var(--pp-warning-bg); color:var(--pp-warning); }
        .pp-badge.approved { background:var(--pp-success-bg); color:var(--pp-success); }
        .pp-badge.rejected { background:var(--pp-danger-bg); color:var(--pp-danger); }
        .pp-badge.cancelled { background:#f0f0f7; color:var(--pp-text-secondary); }
        .pp-badge.src { background:#f0f0f7; color:var(--pp-text-secondary); }
        .pp-btn { display:inline-flex; align-items:center; gap:5px; font-size:.78rem; font-weight:600; padding:6px 12px; border-radius:var(--pp-radius-xs); border:1.5px solid transparent; cursor:pointer; transition:all .15s; }
        .pp-btn-approve { background:var(--pp-success-bg); color:var(--pp-success); border-color:#b7f0d8; }
        .pp-btn-approve:hover { background:var(--pp-success); color:#fff; }
        .pp-btn-reject { background:#fff; color:var(--pp-text-secondary); border-color:var(--pp-border); }
        .pp-btn-reject:hover { background:var(--pp-danger); color:#fff; border-color:var(--pp-danger); }
        .pp-empty { text-align:center; color:var(--pp-text-muted); padding:40px 20px; }
        .pp-empty i { font-size:2rem; display:block; margin-bottom:10px; opacity:.6; }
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
                <?php
                    $iaTotal    = count($rows);
                    $iaPending  = 0; $iaApproved = 0;
                    foreach ($rows as $__r) {
                        if (($__r['status'] ?? '') === 'pending')  $iaPending++;
                        if (($__r['status'] ?? '') === 'approved') $iaApproved++;
                    }
                ?>

                <!-- Page Header -->
                <div class="pp-page-header">
                    <div>
                        <h1>Income Adjustment Requests</h1>
                        <div class="pp-breadcrumb">
                            <a href="<?= site_url('dashboard') ?>">angcINFRA</a>
                            <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                            <a href="javascript:void(0);">Payments</a>
                            <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                            <span>Income Adjustments</span>
                        </div>
                    </div>
                    <a href="<?= site_url('income-adjust/requests') ?>" class="pp-refresh"><i class="bi bi-arrow-clockwise"></i> Refresh</a>
                </div>

                <div id="iaAdminMsg" class="alert d-none"></div>

                <!-- Stats -->
                <div class="pp-stats-row">
                    <div class="pp-stat-card">
                        <div class="pp-stat-icon blue"><i class="bi bi-coin"></i></div>
                        <div><div class="pp-stat-value"><?= (int) $iaTotal ?></div><div class="pp-stat-label">Total Requests</div></div>
                    </div>
                    <div class="pp-stat-card">
                        <div class="pp-stat-icon amber"><i class="bi bi-hourglass-split"></i></div>
                        <div><div class="pp-stat-value"><?= (int) $iaPending ?></div><div class="pp-stat-label">Pending</div></div>
                    </div>
                    <div class="pp-stat-card">
                        <div class="pp-stat-icon green"><i class="bi bi-check-circle-fill"></i></div>
                        <div><div class="pp-stat-value"><?= (int) $iaApproved ?></div><div class="pp-stat-label">Approved</div></div>
                    </div>
                </div>

                <!-- Table -->
                <?= view('partials/_project_scope', [
                        'projectScope'     => $projectScope     ?? null,
                        'projectScopeName' => $projectScopeName ?? 'All Projects',
                        'scopeProjects'    => $scopeProjects    ?? [],
                        'scopeIsMulti'     => $scopeIsMulti     ?? false,
                ]) ?>

                <div class="pp-card">
                    <div class="pp-card-header">
                        <div class="pp-card-title">
                            <div class="pp-card-title-icon"><i class="bi bi-coin"></i></div>
                            Requests — buyers settling a pending unit payment from available commission income
                        </div>
                    </div>
                    <?php if (empty($rows)): ?>
                        <div class="pp-empty"><i class="bi bi-inbox"></i>No income-adjustment requests yet.</div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="pp-table">
                                <thead>
                                    <tr>
                                        <th>#</th><th>User</th><th>Project</th><th>Sale ID</th><th class="text-end">Amount</th>
                                        <th>Source</th><th>Requested</th><th>Status</th><th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($rows as $r):
                                    $status = $r['status'] ?? 'pending';
                                    $name   = trim(($r['first_name'] ?? '') . ' ' . ($r['last_name'] ?? '')); ?>
                                    <tr id="ia-row-<?= (int) $r['id'] ?>">
                                        <td class="pp-usub"><?= (int) $r['id'] ?></td>
                                        <td>
                                            <div class="pp-uname"><?= esc($name !== '' ? $name : '—') ?></div>
                                            <div class="pp-usub"><?= esc($r['email'] ?? '') ?> · <?= esc($r['ref_code'] ?? '') ?></div>
                                        </td>
                                        <td class="pp-usub"><?= esc($r['project_name'] ?? '—') ?></td>
                                        <td class="pp-mono"><strong><?= esc($r['sale_id']) ?></strong></td>
                                        <td class="text-end pp-amt">₹<?= number_format((float) $r['amount'], 2) ?></td>
                                        <td><span class="pp-badge src"><?= esc($r['source']) ?></span></td>
                                        <td class="pp-usub" title="<?= esc($r['requested_at'] ?? '') ?>"><?= $r['requested_at'] ? date('d M, H:i', strtotime($r['requested_at'])) : '—' ?></td>
                                        <td><span class="pp-badge <?= esc($status) ?>"><?= esc($status) ?></span></td>
                                        <td>
                                            <?php if ($status === 'pending'): ?>
                                                <button type="button" class="pp-btn pp-btn-approve" onclick="iaAdminAction('approve', <?= (int) $r['id'] ?>)"><i class="bi bi-check-lg"></i> Approve</button>
                                                <button type="button" class="pp-btn pp-btn-reject" onclick="iaAdminAction('reject', <?= (int) $r['id'] ?>)"><i class="bi bi-x-lg"></i> Reject</button>
                                            <?php elseif ($status === 'approved' && !empty($r['payment_id'])): ?>
                                                <span class="pp-usub">Payment #<?= (int) $r['payment_id'] ?></span>
                                            <?php else: ?>
                                                <span class="pp-usub">—</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>

            </div><!-- /container-fluid -->
        </div><!-- /content -->
        <?= view('layouts/footer.php') ?>
    </div><!-- /content-page -->
</div><!-- /wrapper -->

<?= view('layouts/offcanvas'); ?>

<script src="<?= base_url('assets/js/vendor.min.js') ?>"></script>
<script src="<?= base_url('assets/js/app.js') ?>"></script>
<script>
(function () {
    var csrf = { name: document.querySelector('meta[name="csrf-name"]').content, hash: document.querySelector('meta[name="csrf-hash"]').content };
    function msg(type, txt) { var m = document.getElementById('iaAdminMsg'); m.className = 'alert alert-' + type; m.textContent = txt; }
    window.iaAdminAction = async function (action, id) {
        if (action === 'reject' && !await gsConfirm({
            title: 'Reject this request?', message: 'The income is returned to the user.',
            tone: 'danger', okLabel: 'Reject request' })) return;
        if (action === 'approve' && !await gsConfirm({
            title: 'Approve this adjustment?',
            message: 'This consumes the income and settles the pending payment.',
            detail: 'Commission will be generated.', tone: 'warning', okLabel: 'Approve' })) return;
        var fd = new FormData();
        fd.append('id', id);
        fd.append(csrf.name, csrf.hash);
        fetch('<?= site_url('income-adjust') ?>/' + action, { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest' }, body: fd })
            .then(function (r) { return r.json(); })
            .then(function (d) {
                if (d.csrfName) { csrf.name = d.csrfName; csrf.hash = d.csrfHash; }
                msg(d.status === 'success' ? 'success' : 'danger', d.message || 'Done.');
                if (d.status === 'success') { setTimeout(function () { location.reload(); }, 1200); }
            })
            .catch(function () { msg('danger', 'Network error.'); });
    };
})();
</script>
</body>
</html>
