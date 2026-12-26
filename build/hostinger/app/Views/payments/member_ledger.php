<?= view('layouts/header'); ?>
<link href="<?= base_url('assets/css/icons.min.css') ?>" rel="stylesheet" type="text/css">
<link href="<?= base_url('assets/css/app.min.css') ?>" rel="stylesheet" type="text/css">
<script src="<?= base_url('assets/js/config.js?v=20261026') ?>"></script>
<style>
    :root {
        --ml-ink: #1f2a44; --ml-muted: #7a869c; --ml-line: #e7ecf4;
        --ml-blue-bg: #f3f6fd;  --ml-blue: #f45d3d;
        --ml-green-bg: #effaf4; --ml-green: #16855a;
        --ml-amber-bg: #fbf3dd; --ml-amber: #8a6414;
        --ml-rose-bg: #fff3f4;  --ml-rose: #c2334a;
        --ml-violet-bg: #f5f3ff; --ml-violet: #222222;
    }
    .ml-muted { font-size: .78rem; color: var(--ml-muted); }
    .ml-live { font-size: .77rem; color: var(--ml-green); }

    /* Summary tiles — each one softly tinted in its own colour. */
    .ml-sum { border: 1px solid var(--ml-line); border-radius: 12px; padding: 14px 16px; height: 100%; }
    .ml-sum-lbl { font-size: .72rem; font-weight: 600; letter-spacing: .03em; text-transform: uppercase; color: var(--ml-muted); }
    .ml-sum-val { font-size: 1.3rem; font-weight: 700; margin-top: 4px; }
    .ml-tint-blue  { background: var(--ml-blue-bg); }  .ml-tint-blue  .ml-sum-val { color: var(--ml-ink); }
    .ml-tint-green { background: var(--ml-green-bg); } .ml-tint-green .ml-sum-val { color: var(--ml-green); }
    .ml-tint-amber { background: var(--ml-amber-bg); } .ml-tint-amber .ml-sum-val { color: var(--ml-amber); }
    .ml-tint-rose  { background: var(--ml-rose-bg); }  .ml-tint-rose  .ml-sum-val { color: var(--ml-rose); }

    /* One card per sale — clearly separated from the next. */
    .ml-sale { border: 1px solid var(--ml-line); border-radius: 14px; background: #fff; margin-bottom: 18px; overflow: hidden; box-shadow: 0 2px 10px #182b4d0a; }
    .ml-sale-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; padding: 14px 18px; border-bottom: 1px solid var(--ml-line); }
    .ml-sale.is-due    .ml-sale-head { background: var(--ml-rose-bg); }
    .ml-sale.is-clear  .ml-sale-head { background: var(--ml-green-bg); }
    .ml-sale.is-review .ml-sale-head { background: var(--ml-amber-bg); }
    .ml-sale-id { font-size: 1rem; font-weight: 700; color: var(--ml-ink); }
    .ml-sale-sub { font-size: .78rem; color: var(--ml-muted); }
    .ml-sale-right { display: flex; align-items: center; gap: 10px; }
    .ml-pill { display: inline-flex; align-items: center; gap: 5px; padding: 4px 11px; border-radius: 999px; font-size: .74rem; font-weight: 600; }
    .ml-pill.ok     { background: #dcf5e8; color: var(--ml-green); }
    .ml-pill.wait   { background: #fbf3dd; color: var(--ml-amber); }
    .ml-pill.bad    { background: #fde2e5; color: var(--ml-rose); }

    .ml-figs { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; padding: 14px 18px; }
    .ml-fig { border-radius: 10px; padding: 10px 12px; }
    .ml-fig-lbl { font-size: .68rem; font-weight: 600; letter-spacing: .03em; text-transform: uppercase; color: var(--ml-muted); }
    .ml-fig-val { font-size: 1rem; font-weight: 700; margin-top: 2px; }
    .ml-fig.f-blue  { background: var(--ml-blue-bg); }  .ml-fig.f-blue  .ml-fig-val { color: var(--ml-ink); }
    .ml-fig.f-green { background: var(--ml-green-bg); } .ml-fig.f-green .ml-fig-val { color: var(--ml-green); }
    .ml-fig.f-amber { background: var(--ml-amber-bg); } .ml-fig.f-amber .ml-fig-val { color: var(--ml-amber); }
    .ml-fig.f-rose  { background: var(--ml-rose-bg); }  .ml-fig.f-rose  .ml-fig-val { color: var(--ml-rose); }

    /* Payments inside a sale — a plain striped list, newest first. */
    .ml-pays { margin: 0 18px 16px; border: 1px solid var(--ml-line); border-radius: 10px; overflow: hidden; }
    .ml-pays-title { padding: 8px 14px; font-size: .72rem; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; color: var(--ml-muted); background: #fafbfd; border-bottom: 1px solid var(--ml-line); }
    /* Fixed columns so values line up row to row whether or not a row has buttons. */
    .ml-entry { display: grid; grid-template-columns: 52px minmax(130px, 1.1fr) minmax(105px, .9fr) minmax(115px, 1fr) minmax(130px, 1fr) minmax(115px, .9fr) minmax(150px, 1.2fr) 130px; gap: 12px; align-items: center; padding: 11px 14px; border-top: 1px solid var(--ml-line); background: #fff; }
    .ml-entry:first-child { border-top: 0; }
    .ml-entry:nth-child(even) { background: #fbfcfe; }
    .ml-entry-review   { background: #fffcf5 !important; }
    .ml-entry-rejected { background: #fff7f8 !important; }
    .ml-entry:target { outline: 2px solid var(--ml-blue); outline-offset: -2px; background: #fdeee9 !important; scroll-margin-top: 100px; }
    .ml-entry-label { display: none; margin-bottom: 2px; color: var(--ml-muted); font-size: .66rem; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; }
    .ml-entry-value { color: var(--ml-ink); font-size: .84rem; font-weight: 600; word-break: break-word; }
    .ml-entry-note  { color: var(--ml-muted); font-size: .8rem; }
    .ml-entry-actions { display: flex; flex-wrap: wrap; gap: 6px; justify-content: flex-end; align-items: center; }
    .ml-head-row { display: grid; grid-template-columns: 52px minmax(130px, 1.1fr) minmax(105px, .9fr) minmax(115px, 1fr) minmax(130px, 1fr) minmax(115px, .9fr) minmax(150px, 1.2fr) 130px; gap: 12px; padding: 7px 14px; font-size: .66rem; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; color: var(--ml-muted); background: #fafbfd; border-bottom: 1px solid var(--ml-line); }
    /* Icon-only "view proof": an inline SVG, so it never depends on the icon font. */
    .ml-eye { display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 30px; border: 1px solid #d5dbf7; border-radius: 6px; color: #333333; background: #fff; }
    .ml-eye:hover, .ml-eye:focus-visible { background: #333333; color: #fff; }
    .ml-btn-receipt { display: inline-flex; align-items: center; gap: 4px; padding: 5px 10px; border-radius: 6px; font-size: .76rem; font-weight: 600; color: var(--ml-green); background: var(--ml-green-bg); border: 1px solid #c9ecd9; text-decoration: none; }
    .ml-btn-receipt:hover { background: #dcf5e8; color: var(--ml-green); }
    .ml-adjusted { display: inline-block; margin-top: 4px; padding: 2px 7px; border-radius: 999px; background: var(--ml-violet-bg); color: var(--ml-violet); font-size: .66rem; font-weight: 600; }
    .ml-more-row { display: flex; justify-content: center; padding: 6px 14px; border-top: 1px solid var(--ml-line); background: #fafbfd; }
    .ml-more-btn { border: 0; background: transparent; color: var(--ml-blue); font-size: .78rem; font-weight: 600; cursor: pointer; padding: 4px 10px; border-radius: 6px; }
    .ml-more-btn:hover { background: #fdeee9; }
    .ml-older[hidden] { display: none; }
    /* Serial numbers: one for the sale, one per payment line. */
    .ml-sale-no { display: inline-flex; align-items: center; justify-content: center; min-width: 34px; height: 34px; padding: 0 8px; border-radius: 10px; background: #fff; border: 1px solid var(--ml-line); color: var(--ml-blue); font-weight: 700; font-size: .9rem; }
    .ml-sno { display: inline-flex; align-items: center; justify-content: center; width: 28px; height: 28px; border-radius: 50%; background: var(--ml-blue-bg); color: var(--ml-blue); font-weight: 700; font-size: .78rem; }
    .ml-count { margin-left: 8px; padding: 2px 9px; border-radius: 999px; background: var(--ml-blue-bg); color: var(--ml-blue); font-size: .7rem; letter-spacing: 0; text-transform: none; }
    .ml-pays-foot { display: flex; flex-wrap: wrap; gap: 8px 18px; padding: 9px 14px; border-top: 1px solid var(--ml-line); background: #fafbfd; font-size: .78rem; color: var(--ml-muted); }
    .ml-pays-foot .ok   { color: var(--ml-green); font-weight: 600; }
    .ml-pays-foot .wait { color: var(--ml-amber); font-weight: 600; }
    .ml-pays-foot .bad  { color: var(--ml-rose);  font-weight: 600; }
    .ml-empty { padding: 40px; text-align: center; color: var(--ml-muted); border: 1px dashed var(--ml-line); border-radius: 14px; background: #fff; }

    @media (max-width: 991px) {
        .ml-figs { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .ml-head-row { display: none; }
        .ml-entry { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .ml-entry-label { display: block; }
        .ml-entry-actions { justify-content: flex-start; grid-column: 1 / -1; }
    }
    /* A phone reads like a passbook: one field beneath another. */
    @media (max-width: 575px) {
        .ml-entry { grid-template-columns: 1fr; gap: 8px; }
        .ml-pays { margin: 0 10px 12px; }
        .ml-figs { padding: 12px 10px; }
        .ml-sale-head { padding: 12px; }
    }
</style>
</head>
<body>
<div id="wrapper">
    <?= view('layouts/topbar'); ?>
    <div class="left-side-menu"><div class="h-100" data-simplebar><?= view('layouts/sidemenu'); ?><div class="clearfix"></div></div></div>
    <div class="content-page"><div class="content"><div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-start mb-4">
            <div><h3 class="mb-1">Payments</h3><p class="text-muted mb-0">Your due amount, cleared payments, and verification progress.</p></div>
            <span class="ml-live"><i class="mdi mdi-circle-small"></i> Live refresh every 30 seconds</span>
        </div>
        <?php if ($message = session()->getFlashdata('success')): ?><div class="alert alert-success alert-dismissible fade show" role="alert"><?= esc($message) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
        <?php if ($message = session()->getFlashdata('error')): ?><div class="alert alert-danger alert-dismissible fade show" role="alert"><?= esc($message) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
        <?php $billed = 0; $cleared = 0; $due = 0; $review = 0; foreach ($sales as $sale) { $billed += $sale['billed']; $cleared += $sale['cleared']; $due += $sale['due']; $review += $sale['in_review']; } ?>
        <div class="row g-3 mb-4">
            <?php foreach ([['Total billed', $billed, 'ml-tint-blue'], ['Cleared by Accounts', $cleared, 'ml-tint-green'], ['Awaiting verification', $review, 'ml-tint-amber'], ['Amount left / due', $due, 'ml-tint-rose']] as $card): ?>
                <div class="col-6 col-xl-3"><div class="ml-sum <?= $card[2] ?>"><div class="ml-sum-lbl"><?= $card[0] ?></div><div class="ml-sum-val">₹<?= number_format($card[1], 2) ?></div></div></div>
            <?php endforeach; ?>
        </div>

        <div class="d-flex align-items-baseline gap-2 mb-2">
            <h5 class="mb-0" style="font-weight:700;color:var(--ml-ink)">Your sales</h5>
            <span class="ml-muted">Newest payment first in each sale; expand to see earlier ones.</span>
        </div>

                    <?php foreach ($sales as $saleIndex => $sale):
                        $status = $sale['latest_status'];
                        $label = in_array($status, ['Approved', 'Part'], true) ? 'Verified' : ($status === 'Rejected' ? 'Rejected' : 'Under verification');
                        $pillClass = in_array($status, ['Approved', 'Part'], true) ? 'ok' : ($status === 'Rejected' ? 'bad' : 'wait');
                        // Card tint: what the member most needs to know about this sale.
                        $tone = $sale['due'] > 0.009 ? 'is-due' : ($sale['in_review'] > 0.009 ? 'is-review' : 'is-clear');
                        $entryCount = count($sale['entries']);
                    ?>
                        <article class="ml-sale <?= $tone ?>" aria-label="Sale <?= esc($sale['sale_id']) ?>">
                            <div class="ml-sale-head">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="ml-sale-no" title="Sale <?= $saleIndex + 1 ?> of <?= count($sales) ?>"><?= $saleIndex + 1 ?></span>
                                    <div>
                                    <div class="ml-sale-id"><?= esc($sale['sale_id']) ?></div>
                                    <div class="ml-sale-sub"><?= esc($sale['project_name']) ?> &middot; last activity <?= esc($sale['latest_date']) ?></div>
                                    </div>
                                </div>
                                <div class="ml-sale-right">
                                    <span class="ml-pill <?= $pillClass ?>"><?= esc($label) ?></span>
                                    <?php if ($sale['due'] > 0): ?><a href="<?= site_url('payments/pay-now/') ?><?= rawurlencode($sale['sale_id']) ?>" class="btn btn-sm btn-primary">Pay ₹<?= number_format($sale['due'], 2) ?></a><?php endif; ?>
                                </div>
                            </div>

                            <div class="ml-figs">
                                <div class="ml-fig f-blue"><div class="ml-fig-lbl">Total billed</div><div class="ml-fig-val">₹<?= number_format($sale['billed'], 2) ?></div></div>
                                <div class="ml-fig f-green"><div class="ml-fig-lbl">Cleared</div><div class="ml-fig-val">₹<?= number_format($sale['cleared'], 2) ?></div></div>
                                <div class="ml-fig f-amber"><div class="ml-fig-lbl">In review</div><div class="ml-fig-val">₹<?= number_format($sale['in_review'], 2) ?></div></div>
                                <div class="ml-fig <?= $sale['due'] > 0.009 ? 'f-rose' : 'f-green' ?>"><div class="ml-fig-lbl">Amount left</div><div class="ml-fig-val"><?= $sale['due'] > 0.009 ? '₹' . number_format($sale['due'], 2) : 'Fully paid' ?></div></div>
                            </div>

                            <section class="ml-pays" aria-label="Payments for <?= esc($sale['sale_id']) ?>">
                                <div class="ml-pays-title">Payment ledger <span class="ml-count"><?= $entryCount ?> payment<?= $entryCount === 1 ? '' : 's' ?></span></div>
                                <div class="ml-head-row"><span>S.No</span><span>Date</span><span>Amount</span><span>Mode</span><span>Status</span><span>Cleared so far</span><span>Proof</span><span></span></div>
                                <?php
                                // Serial number and running "cleared so far" follow the real
                                // order of payment (oldest = 1), worked out first; the list is
                                // then shown newest first: the latest payment is visible and the
                                // earlier ones sit behind a toggle placed beneath them.
                                $ledger = []; $runCleared = 0.0; $sumOk = 0.0; $sumWait = 0.0; $sumBad = 0.0;
                                foreach ($sale['entries'] as $i => $e) {
                                    $st = (string) ($e['status'] ?? 'Pending');
                                    $amt = (float) ($e['amount_paid'] ?? 0);
                                    if (in_array($st, ['Approved', 'Part'], true)) { $runCleared += $amt; $sumOk += $amt; }
                                    elseif ($st === 'Rejected') { $sumBad += $amt; }
                                    else { $sumWait += $amt; }
                                    $ledger[] = ['entry' => $e, 'sno' => $i + 1, 'cleared' => $runCleared];
                                }
                                $ledger = array_reverse($ledger);
                                $olderCount = count($ledger) - 1;
                                foreach ($ledger as $rowIndex => $row):
                                    $entry = $row['entry']; $sno = $row['sno']; $runCleared = $row['cleared'];
                                    if ($rowIndex === 1): ?>
                                    <div class="ml-older" hidden>
                                    <?php endif;
                                    $entryStatus = (string) ($entry['status'] ?? 'Pending');
                                    $entryClass = $entryStatus === 'Rejected' ? 'rejected' : (in_array($entryStatus, ['Approved', 'Part'], true) ? 'approved' : 'review');
                                    $entryLabel = in_array($entryStatus, ['Approved', 'Part'], true) ? 'Verified' : ($entryStatus === 'Rejected' ? 'Rejected' : ($entryStatus === 'AVerified' ? 'Details verified - awaiting bank confirmation' : 'Under verification'));
                                    $adjusted = (bool) preg_match('/amount\s+(?:corrected|adjusted)/i', (string) ($entry['notes'] ?? ''));
                                    $mode = trim((string) ($entry['payment_method'] ?? ''));
                                    $reason = $entryStatus === 'Rejected' ? trim((string) ($entry['rejection_reason'] ?? $entry['notes'] ?? '')) : '';
                                    $isGatewayPlaceholder = (bool) ($entry['receipt_placeholder'] ?? false)
                                        || preg_match('#(?:^|/)pg_(?:pending|auto_confirmed)\.(?:png|jpg|jpeg)$#i', (string) ($entry['payment_pic'] ?? ''));
                                    $receiptExists = (bool) ($entry['receipt_exists'] ?? false);
                                ?>
                                    <div id="payment-<?= (int) $entry['id'] ?>" tabindex="-1" class="ml-entry ml-entry-<?= $entryClass ?>">
                                        <div><span class="ml-entry-label">S.No</span><span class="ml-sno"><?= $sno ?></span></div>
                                        <div><span class="ml-entry-label">Date</span><span class="ml-entry-value"><?= esc($entry['payment_date'] ?? $entry['created_at'] ?? '—') ?></span></div>
                                        <div><span class="ml-entry-label">Amount</span><span class="ml-entry-value">₹<?= number_format((float) ($entry['amount_paid'] ?? 0), 2) ?></span><?php if ($adjusted): ?><br><span class="ml-adjusted">Adjusted by Accounts</span><?php endif; ?></div>
                                        <div><span class="ml-entry-label">Mode</span><span class="ml-entry-value"><?= esc($mode !== '' ? $mode : 'Not recorded') ?></span></div>
                                        <div><span class="ml-entry-label">Status</span><span class="ml-pill <?= $entryStatus === 'Rejected' ? 'bad' : (in_array($entryStatus, ['Approved', 'Part'], true) ? 'ok' : 'wait') ?>"><?= esc($entryLabel) ?></span></div>
                                        <div><span class="ml-entry-label">Cleared so far</span><span class="ml-entry-value" style="color:var(--ml-green)">₹<?= number_format($runCleared, 2) ?></span></div>
                                        <div><span class="ml-entry-label"><?= $entryStatus === 'Rejected' ? 'Rejection reason' : 'Proof' ?></span><span class="<?= $reason !== '' ? 'ml-entry-value text-danger' : 'ml-entry-note' ?>"><?= $reason !== '' ? esc($reason) : ($isGatewayPlaceholder ? 'Gateway payment confirmed' : ($receiptExists ? 'Proof uploaded' : 'Proof file unavailable')) ?></span></div>
                                        <div class="ml-entry-actions">
                                            <?php if (in_array($entryStatus, ['Approved', 'Part'], true)): ?><a class="ml-btn-receipt" href="<?= site_url('secure/payment-receipt/') ?><?= (int) $entry['id'] ?>"><i class="mdi mdi-file-download-outline"></i> Receipt</a><?php endif; ?>
                                            <?php if ($receiptExists && !$isGatewayPlaceholder): ?><a target="_blank" rel="noopener" class="ml-eye" title="View proof" aria-label="View proof" href="<?= site_url('secure/receipt/') ?><?= (int) $entry['id'] ?>"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg></a><?php endif; ?>
                                            <?php if ($entryStatus === 'Rejected'): ?><a class="btn btn-sm btn-danger" href="<?= site_url('payments/reupload') ?>?payment_id=<?= (int) $entry['id'] ?>">Upload / request recheck</a><?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                                <?php if ($olderCount > 0): ?>
                                    </div>
                                    <div class="ml-more-row"><button type="button" class="ml-more-btn" data-ml-toggle aria-expanded="false"><span data-ml-label>Show <?= $olderCount ?> earlier payment<?= $olderCount === 1 ? '' : 's' ?></span> <i class="mdi mdi-chevron-down"></i></button></div>
                                <?php endif; ?>
                                <div class="ml-pays-foot">
                                    <span><strong><?= $entryCount ?></strong> payment<?= $entryCount === 1 ? '' : 's' ?></span>
                                    <span class="ok">Verified ₹<?= number_format($sumOk, 2) ?></span>
                                    <?php if ($sumWait > 0.009): ?><span class="wait">In review ₹<?= number_format($sumWait, 2) ?></span><?php endif; ?>
                                    <?php if ($sumBad > 0.009): ?><span class="bad">Rejected ₹<?= number_format($sumBad, 2) ?></span><?php endif; ?>
                                </div>
                            </section>
                        </article>
                    <?php endforeach; ?>
                    <?php if (empty($sales)): ?><div class="ml-empty">No payment records yet.</div><?php endif; ?>
    </div></div><?= view('layouts/footer.php') ?></div></div>
<?= view('layouts/offcanvas'); ?>
<script src="<?= site_url('assets/js/vendor.min.js') ?>"></script>
<script src="<?= site_url('assets/js/app.js?v=20261026') ?>"></script>
<script>setInterval(() => { if (document.visibilityState === 'visible' && !document.querySelector('.modal.show') && !document.querySelector('[data-ml-toggle][aria-expanded="true"]')) location.reload(); }, 30000);</script>
<script>
(function () {
    function focusPayment() {
        if (!/^#payment-[1-9][0-9]*$/.test(location.hash)) return;
        const entry = document.getElementById(location.hash.slice(1));
        if (entry) {
            entry.focus({preventScroll: true});
            entry.scrollIntoView({block: 'center'});
        } else if (!document.getElementById('payment-unavailable')) {
            const notice = document.createElement('div');
            notice.id = 'payment-unavailable';
            notice.className = 'alert alert-warning';
            notice.setAttribute('role', 'alert');
            notice.textContent = 'The payment referenced by this notification is no longer available in your account.';
            document.querySelector('.container-fluid').prepend(notice);
        }
    }
    document.querySelectorAll('[data-ml-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () { setOpen(btn, btn.getAttribute('aria-expanded') !== 'true'); });
    });
    function setOpen(btn, open) {
        // The hidden earlier payments sit just ABOVE the toggle row, so the
        // toggle always ends up beneath whatever is showing.
        const older = btn.parentElement.previousElementSibling;
        const n = older.querySelectorAll('.ml-entry').length;
        older.hidden = !open;
        btn.setAttribute('aria-expanded', String(open));
        btn.querySelector('[data-ml-label]').textContent = open ? 'Hide earlier payments' : 'Show ' + n + ' earlier payment' + (n === 1 ? '' : 's');
        btn.querySelector('i').className = 'mdi ' + (open ? 'mdi-chevron-up' : 'mdi-chevron-down');
    }
    function revealTarget() {
        const t = /^#payment-[1-9][0-9]*$/.test(location.hash) && document.getElementById(location.hash.slice(1));
        const older = t && t.closest('.ml-older');
        if (older && older.hidden) setOpen(older.nextElementSibling.querySelector('[data-ml-toggle]'), true);
    }
    revealTarget();
    focusPayment();
    window.addEventListener('hashchange', revealTarget);
    window.addEventListener('hashchange', focusPayment);
})();
</script>
</body></html>
