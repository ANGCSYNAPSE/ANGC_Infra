<?= view('layouts/header'); ?>
    <link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="<?= base_url('assets/js/config.js');?>"></script>
    <style>
        .up-status { font-size: .7rem; font-weight: 700; padding: 3px 10px; border-radius: 20px; white-space: nowrap; }
        .up-status.overdue   { background: #fdf0f0; color: #d63031; }
        .up-status.due_today { background: #fff8e6; color: #d48806; }
        .up-status.upcoming  { background: #e8f4fd; color: #0984e3; }
        .up-days { font-variant-numeric: tabular-nums; }
        tr.up-overdue td { background: #fffafa; }
        .up-filter .form-select, .up-filter .form-control { min-width: 140px; }
    </style>
</head>
<body>
<div id="wrapper">
    <?= view('layouts/topbar'); ?>
    <div class="left-side-menu">
        <div class="h-100" data-simplebar><?= view('layouts/sidemenu'); ?><div class="clearfix"></div></div>
    </div>

    <div class="content-page">
        <div class="content">
            <div class="container-fluid">

                <div class="row"><div class="col-12">
                    <div class="page-title-box">
                        <h4 class="page-title">Upcoming payments</h4>
                        <p class="text-muted mb-0">
                            The next payment every open sale is waiting for &mdash; instalments on the 90-Day and
                            Company plans, admin-granted schedules, the Part Pay and Full Payment windows, and TDS
                            residuals. Overdue slots are always listed, whatever the window.
                        </p>
                    </div>
                </div></div>

                <?php if (session('success')): ?>
                    <div class="alert alert-success"><?= esc(session('success')) ?></div>
                <?php endif; ?>
                <?php if (session('error')): ?>
                    <div class="alert alert-danger"><?= esc(session('error')) ?></div>
                <?php endif; ?>

                <?php
                    $fmt = function ($n) {
                        $d = (string) (int) round(abs((float) $n)); $l = substr($d, -3); $r = substr($d, 0, -3);
                        return '&#8377;' . ($r === '' ? $l : preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $r) . ',' . $l);
                    };
                    $st  = $summary['by_status'] ?? [];
                    $q   = fn (array $over) => site_url('payments/upcoming') . '?' . http_build_query(array_filter($over + $filters, fn ($v) => $v !== '' && $v !== null));
                ?>

                <!-- Summary over the window. The three status cards are links that narrow the table. -->
                <div class="row">
                    <div class="col-md-3"><a class="text-reset text-decoration-none" href="<?= $q(['status' => 'overdue']) ?>"><div class="card <?= $filters['status'] === 'overdue' ? 'border-danger' : '' ?>"><div class="card-body">
                        <h5 class="text-muted fw-normal mt-0">Overdue</h5>
                        <h3 class="mt-2 mb-0 text-danger"><?= (int) ($st['overdue'] ?? 0) ?></h3>
                    </div></div></a></div>
                    <div class="col-md-3"><a class="text-reset text-decoration-none" href="<?= $q(['status' => 'due_today']) ?>"><div class="card <?= $filters['status'] === 'due_today' ? 'border-warning' : '' ?>"><div class="card-body">
                        <h5 class="text-muted fw-normal mt-0">Due today</h5>
                        <h3 class="mt-2 mb-0 text-warning"><?= (int) ($st['due_today'] ?? 0) ?></h3>
                    </div></div></a></div>
                    <div class="col-md-3"><a class="text-reset text-decoration-none" href="<?= $q(['status' => 'upcoming']) ?>"><div class="card <?= $filters['status'] === 'upcoming' ? 'border-info' : '' ?>"><div class="card-body">
                        <h5 class="text-muted fw-normal mt-0">Upcoming (<?= (int) $filters['days'] ?> days)</h5>
                        <h3 class="mt-2 mb-0 text-info"><?= (int) ($st['upcoming'] ?? 0) ?></h3>
                    </div></div></a></div>
                    <div class="col-md-3"><div class="card"><div class="card-body">
                        <h5 class="text-muted fw-normal mt-0">Amount due &middot; <?= (int) ($summary['members'] ?? 0) ?> member<?= (int) ($summary['members'] ?? 0) === 1 ? '' : 's' ?></h5>
                        <h3 class="mt-2 mb-0"><?= $fmt($summary['amount_due'] ?? 0) ?></h3>
                    </div></div></div>
                </div>

                <div class="card"><div class="card-body">
                    <form method="get" class="row g-2 align-items-end up-filter mb-3">
                        <div class="col-auto">
                            <label class="form-label small text-muted mb-1">Window</label>
                            <select name="days" class="form-select form-select-sm" onchange="this.form.submit()">
                                <?php foreach ([7, 15, 30, 60, 90, 180, 365] as $d): ?>
                                    <option value="<?= $d ?>" <?= $filters['days'] === $d ? 'selected' : '' ?>>Next <?= $d ?> days</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-auto">
                            <label class="form-label small text-muted mb-1">Member type</label>
                            <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">All</option>
                                <option value="investor" <?= $filters['type'] === 'investor' ? 'selected' : '' ?>>Investors</option>
                                <option value="broker"   <?= $filters['type'] === 'broker'   ? 'selected' : '' ?>>Brokers</option>
                            </select>
                        </div>
                        <div class="col-auto">
                            <label class="form-label small text-muted mb-1">Plan</label>
                            <select name="plan" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">All plans</option>
                                <?php foreach (['90day' => '90-Day Plan', 'emi' => 'Company Instl.', 'delayed' => 'Admin schedule', 'part' => 'Part Payment', 'full' => 'Full Payment'] as $k => $l): ?>
                                    <option value="<?= $k ?>" <?= $filters['plan'] === $k ? 'selected' : '' ?>><?= $l ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-auto">
                            <label class="form-label small text-muted mb-1">Status</label>
                            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">All</option>
                                <option value="overdue"   <?= $filters['status'] === 'overdue'   ? 'selected' : '' ?>>Overdue</option>
                                <option value="due_today" <?= $filters['status'] === 'due_today' ? 'selected' : '' ?>>Due today</option>
                                <option value="upcoming"  <?= $filters['status'] === 'upcoming'  ? 'selected' : '' ?>>Upcoming</option>
                            </select>
                        </div>
                        <?php if ($filters['type'] !== '' || $filters['plan'] !== '' || $filters['status'] !== ''): ?>
                        <div class="col-auto">
                            <a class="btn btn-sm btn-light" href="<?= site_url('payments/upcoming?days=' . (int) $filters['days']) ?>">Clear filters</a>
                        </div>
                        <?php endif; ?>
                        <div class="col-auto ms-auto text-muted small">
                            <?= count($rows) ?> slot<?= count($rows) === 1 ? '' : 's' ?>
                        </div>
                    </form>

                <?php if (empty($rows)): ?>
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-calendar2-check" style="font-size:2rem;"></i>
                        <p class="mt-2 mb-0">Nothing is due in this window<?= $filters['type'] || $filters['plan'] || $filters['status'] ? ' with these filters' : '' ?>.</p>
                    </div>
                <?php else: ?>
                    <?= csrf_field() ?>
                    <div class="table-responsive">
                    <table class="table table-hover table-sm align-middle mb-0" id="upcoming-table">
                        <thead class="table-light">
                            <tr>
                                <th>Status</th>
                                <th>Due</th>
                                <th>Member</th>
                                <th>Sale</th>
                                <th>Project</th>
                                <th>Plan</th>
                                <th>Slot</th>
                                <th class="text-end">Amount due</th>
                                <th class="text-end">Balance</th>
                                <th class="text-end"></th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($rows as $r): $d = (int) $r['days_until_due']; ?>
                            <tr class="<?= $r['status'] === 'overdue' ? 'up-overdue' : '' ?>">
                                <td>
                                    <span class="up-status <?= esc($r['status']) ?>">
                                        <?= $r['status'] === 'overdue' ? 'Overdue' : ($r['status'] === 'due_today' ? 'Due today' : 'Upcoming') ?>
                                    </span>
                                </td>
                                <td class="up-days">
                                    <?= date('d M Y', strtotime($r['due_date'])) ?>
                                    <div class="small <?= $d < 0 ? 'text-danger' : 'text-muted' ?>">
                                        <?= $d < 0 ? abs($d) . ' day' . (abs($d) === 1 ? '' : 's') . ' overdue' : ($d === 0 ? 'today' : 'in ' . $d . ' day' . ($d === 1 ? '' : 's')) ?>
                                    </div>
                                </td>
                                <td>
                                    <a href="<?= site_url('profile/viewuser/' . (int) $r['user_id']) ?>" class="text-reset fw-semibold"><?= esc($r['user_name']) ?></a>
                                    <div class="text-muted small">
                                        <?= esc($r['broker_investor'] ?: '—') ?>
                                        <?= $r['ref_code'] ? '&middot; ' . esc($r['ref_code']) : '' ?>
                                        <?= $r['user_mobile'] ? '&middot; ' . esc($r['user_mobile']) : '' ?>
                                    </div>
                                </td>
                                <td><code><?= esc($r['sale_id']) ?></code></td>
                                <td><?= esc($r['project_name'] ?: '—') ?></td>
                                <td>
                                    <span class="badge bg-light text-dark"><?= esc($r['plan_label']) ?></span>
                                    <?php if ($r['is_admin_schedule']): ?><div class="text-muted small">granted by admin</div><?php endif; ?>
                                </td>
                                <td>
                                    <?= esc($r['sequence_label']) ?>
                                    <?php if ($r['is_tds_residual']): ?><div class="text-muted small">not a purchase instalment</div><?php endif; ?>
                                </td>
                                <td class="text-end fw-bold"><?= $fmt($r['amount_due']) ?></td>
                                <td class="text-end text-muted"><?= $fmt($r['balance']) ?></td>
                                <td class="text-end text-nowrap">
                                    <a href="<?= esc($r['pay_now_url']) ?>" class="btn btn-sm btn-light" title="Open Pay Now for this sale" target="_blank">
                                        <i class="bi bi-box-arrow-up-right"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-primary up-remind"
                                            data-sale="<?= esc($r['sale_id']) ?>" data-user="<?= (int) $r['user_id'] ?>"
                                            title="Send this member an in-app reminder now">
                                        <i class="bi bi-bell"></i> Remind
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                    </div>
                <?php endif; ?>
                </div></div>

            </div>
        </div>
        <?= view('layouts/footer.php') ?>
    </div>
</div>

<script src="<?=site_url("assets/js/vendor.min.js")?>"></script>
<script src="<?=site_url("assets/js/app.js")?>"></script>
<script>
(function () {
    var REMIND_URL = '<?= site_url('payments/upcoming/remind') ?>';

    function csrf() {
        var el = document.querySelector('input[name^="csrf_"]');
        return el ? { name: el.name, value: el.value } : null;
    }
    function setCsrf(j) {
        if (!j || !j.csrf) return;
        var el = document.querySelector('input[name="' + j.csrf.csrf_token_name + '"]');
        if (el) el.value = j.csrf.csrf_hash;
    }

    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.up-remind');
        if (!btn) return;

        var fd = new FormData();
        fd.append('sale_id', btn.dataset.sale);
        fd.append('user_id', btn.dataset.user);
        var c = csrf(); if (c) fd.append(c.name, c.value);

        var label = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

        fetch(REMIND_URL, { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin', body: fd })
            .then(function (r) { return r.json(); })
            .then(function (j) {
                setCsrf(j);
                btn.disabled = false;
                btn.title = j.message || '';
                if (j.success && j.notified && j.emailed) {
                    btn.className = 'btn btn-sm btn-success up-remind';
                    btn.innerHTML = '<i class="bi bi-check2"></i> Sent + emailed';
                } else if (j.success && j.notified) {
                    // The bell got it; the inbox did not. Amber, not green, and
                    // the reason is in the tooltip — a green tick here would be
                    // a lie about the email.
                    btn.className = 'btn btn-sm btn-warning up-remind';
                    btn.innerHTML = '<i class="bi bi-bell"></i> In-app only';
                } else {
                    btn.className = 'btn btn-sm btn-outline-secondary up-remind';
                    btn.innerHTML = '<i class="bi bi-bell-slash"></i> ' + (j.success ? 'Sent today' : 'Failed');
                }
                // The app's shared toast (partials/confirm_dialog, loaded by the
                // topbar). The button already shows the outcome; this carries
                // the reason, e.g. why the email did not go.
                if (j.message && typeof window.gsAlert === 'function') {
                    window.gsAlert(j.message, (j.notified && j.emailed) ? 'success' : 'warning', 7000);
                }
            })
            .catch(function () {
                btn.disabled = false;
                btn.innerHTML = label;
                alert('Could not send the reminder. Please try again.');
            });
    });
}());
</script>
</body>
</html>
