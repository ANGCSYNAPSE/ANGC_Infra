<?= view('layouts/header'); ?>
    <link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="<?= base_url('assets/js/config.js');?>"></script>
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
                        <h4 class="page-title">Late-payment penalties</h4>
                        <p class="text-muted mb-0">
                            1% per day on overdue principal, once a plan&rsquo;s window has passed.
                            TDS is excluded &mdash; it is owed to the government, not to the company,
                            and accrues nothing.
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
                    $totalOutstanding = 0.0; $totalWaived = 0.0; $totalCharged = 0.0;
                    foreach ($rows as $r) {
                        $totalOutstanding += (float) $r['outstanding'];
                        $totalWaived      += (float) $r['waived'];
                        $totalCharged     += (float) $r['charged'];
                    }
                    $isFullAdmin = (int) session()->get('role_id') === 1;
                ?>

                <div class="row">
                    <div class="col-md-4"><div class="card"><div class="card-body">
                        <h5 class="text-muted fw-normal mt-0">Outstanding</h5>
                        <h3 class="mt-2 mb-0 text-danger">&#8377;<?= number_format($totalOutstanding, 2) ?></h3>
                    </div></div></div>
                    <div class="col-md-4"><div class="card"><div class="card-body">
                        <h5 class="text-muted fw-normal mt-0">Waived</h5>
                        <h3 class="mt-2 mb-0 text-success">&#8377;<?= number_format($totalWaived, 2) ?></h3>
                    </div></div></div>
                    <div class="col-md-4"><div class="card"><div class="card-body">
                        <h5 class="text-muted fw-normal mt-0">Charged to date</h5>
                        <h3 class="mt-2 mb-0">&#8377;<?= number_format($totalCharged, 2) ?></h3>
                    </div></div></div>
                </div>

                <div class="card"><div class="card-body">
                <?php if (empty($rows)): ?>
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-check2-circle" style="font-size:2rem;"></i>
                        <p class="mt-2 mb-0">No penalties have accrued. Nothing is overdue beyond its plan window.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                    <table class="table table-hover table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Sale</th><th>Member</th><th>Project</th><th>Plan</th>
                                <th class="text-end">Base</th>
                                <th class="text-center">Days</th>
                                <th class="text-end">Charged</th>
                                <th class="text-end">Waived</th>
                                <th class="text-end">Outstanding</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($rows as $r): $out = (float) $r['outstanding']; ?>
                            <tr>
                                <td><code><?= esc($r['sale_id']) ?></code></td>
                                <td>
                                    <?= esc($r['member'] ?: '—') ?>
                                    <?php if (!empty($r['ref_code'])): ?>
                                        <div class="text-muted small"><?= esc($r['ref_code']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td><?= esc($r['project_name'] ?: '—') ?></td>
                                <td><span class="badge bg-light text-dark"><?= esc($r['plan'] ?: '—') ?></span></td>
                                <td class="text-end">&#8377;<?= number_format((float) $r['base_amount'], 0) ?></td>
                                <td class="text-center">
                                    <?= (int) $r['days_charged'] ?>
                                    <div class="text-muted small"><?= (int) $r['days_overdue'] ?> overdue</div>
                                </td>
                                <td class="text-end">&#8377;<?= number_format((float) $r['charged'], 2) ?></td>
                                <td class="text-end text-success">
                                    <?= (float) $r['waived'] > 0 ? '&#8377;' . number_format((float) $r['waived'], 2) : '—' ?>
                                </td>
                                <td class="text-end fw-bold <?= $out > 0 ? 'text-danger' : 'text-muted' ?>">
                                    &#8377;<?= number_format($out, 2) ?>
                                </td>
                                <td class="text-end">
                                    <?php if ($out > 0 && $isFullAdmin): ?>
                                    <button type="button" class="btn btn-sm btn-outline-primary"
                                            data-bs-toggle="modal" data-bs-target="#waiveModal"
                                            data-sale="<?= esc($r['sale_id']) ?>"
                                            data-outstanding="<?= number_format($out, 2, '.', '') ?>"
                                            data-member="<?= esc($r['member']) ?>">
                                        Waive
                                    </button>
                                    <?php elseif ($out > 0): ?>
                                        <span class="text-muted small">Admin only</span>
                                    <?php endif; ?>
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

<!-- Waiver. Full admin only — accounts staff can read this page but writing off
     money owed is not theirs to do, and the controller enforces that too. -->
<div class="modal fade" id="waiveModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" method="post" action="<?= site_url('payments/penalties/waive') ?>">
      <?= csrf_field() ?>
      <div class="modal-header">
        <h5 class="modal-title">Waive penalty</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="sale_id" id="wv_sale">
        <p class="mb-3">
          Sale <code id="wv_sale_label"></code> &middot; <span id="wv_member"></span><br>
          Outstanding penalty: <strong>&#8377;<span id="wv_out"></span></strong>
        </p>

        <div class="mb-3">
          <label class="form-label d-block">How much?</label>
          <div class="form-check">
            <input class="form-check-input" type="radio" name="mode" value="full" id="wv_full" checked>
            <label class="form-check-label" for="wv_full">Waive all of it</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="radio" name="mode" value="partial" id="wv_partial">
            <label class="form-check-label" for="wv_partial">Waive part of it</label>
          </div>
        </div>

        <div class="mb-3 d-none" id="wv_amount_wrap">
          <label class="form-label" for="wv_amount">Amount to waive</label>
          <div class="input-group">
            <span class="input-group-text">&#8377;</span>
            <input type="number" step="0.01" min="0.01" class="form-control" name="amount" id="wv_amount">
          </div>
          <div class="form-text">Applied to the oldest charges first.</div>
        </div>

        <div class="mb-1">
          <label class="form-label" for="wv_reason">Reason <span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="reason" id="wv_reason" maxlength="255" required
                 placeholder="e.g. settled in full on 4 Aug, goodwill">
          <div class="form-text">Recorded against every day forgiven. A write-off with no reason is not auditable.</div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Waive penalty</button>
      </div>
    </form>
  </div>
</div>

<?= view('layouts/offcanvas'); ?>
<script src="<?=site_url("assets/js/vendor.min.js")?>"></script>
<script src="<?=site_url("assets/js/app.js")?>"></script>
<script>
(function () {
    var modal = document.getElementById('waiveModal');
    if (!modal) return;

    modal.addEventListener('show.bs.modal', function (e) {
        var btn = e.relatedTarget;
        if (!btn) return;
        var out = btn.getAttribute('data-outstanding');
        document.getElementById('wv_sale').value       = btn.getAttribute('data-sale');
        document.getElementById('wv_sale_label').textContent = btn.getAttribute('data-sale');
        document.getElementById('wv_member').textContent     = btn.getAttribute('data-member') || '';
        document.getElementById('wv_out').textContent        = out;
        // Cap the partial amount at what is actually owed, so the server's
        // rejection is the backstop rather than the first thing the admin hits.
        var amt = document.getElementById('wv_amount');
        amt.max = out;
        amt.value = '';
    });

    modal.addEventListener('change', function (e) {
        if (e.target.name !== 'mode') return;
        var partial = document.getElementById('wv_partial').checked;
        document.getElementById('wv_amount_wrap').classList.toggle('d-none', !partial);
        document.getElementById('wv_amount').required = partial;
    });
}());
</script>
</body>
</html>
