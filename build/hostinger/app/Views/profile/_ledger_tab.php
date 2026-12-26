<?php
/**
 * Account Ledger — Profile tab partial.
 *
 * Each total card is a button that opens its own ledger page:
 *   Purchases (default) · Income (Dr) · Withdrawals (Cr) · Closing Balance (full Dr/Cr T-account)
 * Every ledger uses the same banner + column-head table style as the T-account.
 */

// ── Normalise input (tolerate legacy/empty shapes) ──────────────────────────
$ledger      = is_array($ledger ?? null) ? $ledger : [];
$purchasesOnly = !empty($purchasesOnly);   // plain investors: no income / withdrawals / balance until they are sub-brokers
$debit       = $ledger['debit']  ?? [];
$credit      = $ledger['credit'] ?? [];
$purchases   = $ledger['purchases'] ?? [];
$debitTotal  = (float) ($ledger['debit_total']  ?? array_sum(array_map(fn($r) => (float)($r['amount'] ?? 0), $debit)));
$creditTotal = (float) ($ledger['credit_total'] ?? array_sum(array_map(fn($r) => (float)($r['amount'] ?? 0), $credit)));
$balance     = (float) ($ledger['balance'] ?? ($debitTotal - $creditTotal));

// Purchase totals: verified payments count; New/Pending/AVerified await review.
$purchaseVerified = 0.0;
$purchaseReview   = 0.0;
foreach ($purchases as $purchase) {
    $ps = (string) ($purchase['status'] ?? '');
    if (in_array($ps, ['Approved', 'Part'], true)) {
        $purchaseVerified += (float) ($purchase['amount_paid'] ?? 0);
    } elseif (in_array($ps, ['New', 'Pending', 'AVerified'], true)) {
        $purchaseReview += (float) ($purchase['amount_paid'] ?? 0);
    }
}

// ── Balancing figures (textbook ledger balancing) ───────────────────────────
$balCd       = abs($debitTotal - $creditTotal);
$grandTotal  = max($debitTotal, $creditTotal);
$balOnCredit = $debitTotal >= $creditTotal;   // normal case: income ≥ withdrawals
$closingDate = date('d M Y');
$rowCount    = max(count($debit), count($credit));

$fmtINR = function ($n) {
    return '₹' . number_format((float) $n, 2, '.', ',');
};
$statusClass = function ($s) {
    $s = strtolower((string) $s);
    if (in_array($s, ['completed', 'approved', 'paid', 'part'], true)) return 'ok';
    if (in_array($s, ['pending', 'processing', 'new', 'averified'], true)) return 'warn';
    return 'muted';
};
?>

<style>
    .lg-wrap { padding: 4px 2px 8px; }
    .lg-head-row { margin-bottom:14px; }
    .lg-title { font-size:1.05rem; font-weight:700; color:#0f172a; margin:0; display:flex; align-items:center; gap:8px; }
    .lg-title i { color:#333333; }
    .lg-sub { font-size:.78rem; color:#64748b; margin:2px 0 0; }

    /* Total buttons */
    .lg-summary { display:grid; grid-template-columns:repeat(auto-fit,minmax(190px,1fr)); gap:12px; margin-bottom:18px; }
    .lg-sum-card {
        display:block; width:100%; text-align:left; font:inherit; color:inherit; cursor:pointer;
        border:1px solid #e2e8f0; border-radius:10px; padding:12px 14px; background:#f8fafc;
        transition:background .15s, box-shadow .15s, transform .15s;
    }
    .lg-sum-card:hover { background:#fff; box-shadow:0 4px 14px rgba(15,23,42,.08); transform:translateY(-1px); }
    .lg-sum-card:focus-visible { outline:3px solid #333333; outline-offset:2px; }
    .lg-sum-card .lbl { display:block; font-size:.7rem; text-transform:uppercase; letter-spacing:.04em; color:#64748b; margin-bottom:4px; }
    .lg-sum-card .val { display:block; font-size:1.2rem; font-weight:700; color:#0f172a; font-variant-numeric:tabular-nums; }
    .lg-sum-card .hint { display:flex; justify-content:space-between; align-items:center; font-size:.72rem; color:#64748b; margin-top:4px; }
    .lg-sum-card .hint i { opacity:.5; transition:transform .15s, opacity .15s; }
    .lg-sum-card[aria-pressed="true"] .hint i { opacity:1; transform:translateX(3px); }
    .lg-sum-card.is-purchase { border-left:4px solid #d94a2b; --lg-accent:#d94a2b; }
    .lg-sum-card.is-debit    { border-left:4px solid #1f7a64; --lg-accent:#1f7a64; }
    .lg-sum-card.is-credit   { border-left:4px solid #b23a57; --lg-accent:#b23a57; }
    .lg-sum-card.is-bal      { border-left:4px solid #d94a2b; --lg-accent:#d94a2b; }
    .lg-sum-card[aria-pressed="true"] { background:#fff; border-color:var(--lg-accent); box-shadow:0 0 0 2px var(--lg-accent); }
    .lg-sum-card[aria-pressed="true"] .lbl { color:var(--lg-accent); font-weight:700; }

    /* Ledger tables (shared style for every ledger) */
    .lg-tacc { width:100%; border-collapse:collapse; font-size:.82rem; border:1.5px solid #cbd5e1; background:#fff; }
    .lg-tacc col.lg-amt-col { width:130px; }
    .lg-tacc .lg-side-head th {
        background:#1e293b; color:#fff; font-weight:700; font-size:.85rem; text-align:center;
        padding:10px; letter-spacing:.03em;
    }
    .lg-tacc .lg-side-head th.lg-dr  { background:#1f7a64; }
    .lg-tacc .lg-side-head th.lg-cr  { background:#b23a57; }
    .lg-tacc .lg-side-head th.lg-pur { background:#d94a2b; }
    .lg-tacc .lg-side-head th.lg-bal { background:#d94a2b; }
    .lg-tacc .lg-side-head .badge { font-size:.65rem; margin-left:6px; vertical-align:middle; background:rgba(255,255,255,.22); }
    .lg-tacc thead.lg-col-head th {
        background:#f1f5f9; color:#475569; font-size:.68rem; font-weight:700; text-transform:uppercase;
        letter-spacing:.04em; padding:8px 10px; border-bottom:1px solid #cbd5e1; text-align:left;
    }
    .lg-tacc thead.lg-col-head th.lg-amt { text-align:right; }
    .lg-tacc td { padding:8px 10px; border-bottom:1px solid #eef2f7; vertical-align:top; color:#1f2937; }
    .lg-tacc td.lg-divider, .lg-tacc th.lg-divider { border-left:2px solid #cbd5e1; }
    .lg-tacc td.lg-date { white-space:nowrap; color:#475569; font-size:.76rem; }
    .lg-tacc td.lg-ref  { font-family:monospace; font-size:.74rem; color:#64748b; white-space:nowrap; }
    .lg-tacc td.lg-amt  { text-align:right; font-variant-numeric:tabular-nums; font-weight:700; white-space:nowrap; }
    .lg-tacc tbody tr:hover td { background:#fafbff; }
    .lg-tacc .lg-note { display:block; font-size:.72rem; color:#64748b; margin-top:2px; }

    .lg-status { display:inline-block; font-size:.64rem; font-weight:700; padding:1px 7px; border-radius:10px; margin-left:6px; vertical-align:middle; }
    .lg-status.ok    { background:#e7f6f1; color:#1f7a64; }
    .lg-status.warn  { background:#fbf3dd; color:#8a6414; }
    .lg-status.muted { background:#e2e8f0; color:#475569; }
    .lg-receipt { display:inline-block; margin-left:6px; font-size:.68rem; font-weight:700; color:#d94a2b; text-decoration:none; white-space:nowrap; }
    .lg-receipt:hover { text-decoration:underline; }

    .lg-tacc tr.lg-balrow td { background:#fdeee9; font-style:italic; color:#1e3a8a; border-top:1px dashed #93c5fd; }
    .lg-tacc tr.lg-totalrow td {
        background:#f8fafc; font-weight:800; color:#0f172a; border-top:2px solid #334155;
        border-bottom:3px double #334155; font-size:.86rem;
    }
    .lg-tacc tr.lg-subrow td { background:#fbf3dd; color:#8a6414; font-weight:600; }
    .lg-tacc tr.lg-bdrow td { background:#fdeee9; font-weight:700; color:#1e3a8a; }
    .lg-tacc td.lg-empty-cell { text-align:center; padding:40px 16px; color:#94a3b8; }
    .lg-tacc td.lg-empty-cell i { font-size:2rem; opacity:.4; display:block; margin-bottom:8px; }

    [data-ledger-panel][hidden] { display:none !important; }
    [data-ledger-panel] { animation:lgFade .18s ease-out; }
    @keyframes lgFade { from { opacity:0; transform:translateY(4px); } to { opacity:1; transform:none; } }

    @media (max-width: 720px) {
        .lg-tacc { font-size:.74rem; }
        .lg-tacc .lg-hide-sm { display:none; }
    }
</style>

<div class="lg-wrap" data-account-ledger>

    <div class="lg-head-row">
        <h5 class="lg-title"><i class="fas fa-book"></i>Account Ledger</h5>
        <p class="lg-sub"><?= $purchasesOnly ? 'Your purchase payments and instalments.' : 'Click a total to open its ledger. Purchases are shown by default.' ?></p>
    </div>

    <!-- Total buttons: each opens its own ledger -->
    <div class="lg-summary" role="group" aria-label="Choose a ledger">
        <?php foreach (array_slice([
            ['purchases',   'Purchases',              $purchaseVerified, 'Verified payments',          'is-purchase'],
            ['income',      'Total Income (Dr)',      $debitTotal,       count($debit) . ' entries',   'is-debit'],
            ['withdrawals', 'Total Withdrawals (Cr)', $creditTotal,      count($credit) . ' entries',  'is-credit'],
            ['balance',     'Closing Balance',        $balance,          'Full Dr / Cr ledger',        'is-bal'],
        ], 0, $purchasesOnly ? 1 : 4) as [$key, $label, $total, $hint, $color]): ?>
            <button type="button" class="lg-sum-card <?= $color ?>" data-ledger-select="<?= $key ?>"
                    aria-controls="lg-panel-<?= $key ?>" aria-pressed="<?= $key === 'purchases' ? 'true' : 'false' ?>">
                <span class="lbl"><?= $label ?></span>
                <span class="val"><?= $fmtINR($total) ?></span>
                <span class="hint"><span><?= esc($hint) ?></span><i class="fas fa-arrow-right"></i></span>
            </button>
        <?php endforeach; ?>
    </div>

    <!-- ── Purchases (default) ─────────────────────────────────────────── -->
    <section id="lg-panel-purchases" data-ledger-panel="purchases" aria-label="Purchase ledger">
        <div class="table-responsive">
            <table class="lg-tacc">
                <colgroup><col><col><col><col class="lg-hide-sm"><col><col class="lg-amt-col"></colgroup>
                <thead>
                    <tr class="lg-side-head"><th class="lg-pur" colspan="6">Purchases — Payments &amp; Instalments <span class="badge"><?= count($purchases) ?></span></th></tr>
                </thead>
                <thead class="lg-col-head">
                    <tr><th>Date</th><th>Particulars / Project</th><th>Sale / Payment Ref</th><th class="lg-hide-sm">Payment Method</th><th>Status</th><th class="lg-amt">Amount Paid</th></tr>
                </thead>
                <tbody>
                <?php if (!$purchases): ?>
                    <tr><td colspan="6" class="lg-empty-cell"><i class="fas fa-receipt"></i>No purchase payments yet.</td></tr>
                <?php endif; ?>
                <?php foreach ($purchases as $purchase):
                    $ps = (string) ($purchase['status'] ?? '');
                ?>
                    <tr>
                        <td class="lg-date"><?= esc($purchase['date_human'] ?? '') ?></td>
                        <td>
                            <?= esc(($purchase['project_name'] ?? '') ?: 'Broker Registration') ?>
                            <?php if ((int) ($purchase['sold_units'] ?? 0) > 0): ?>
                                <span class="lg-note"><?= (int) $purchase['sold_units'] ?> units<?= !empty($purchase['plan']) ? ' · ' . esc($purchase['plan']) : '' ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="lg-ref">
                            <?= esc(($purchase['sale_id'] ?? '') ?: '—') ?>
                            <span class="lg-note">PAY-<?= (int) ($purchase['id'] ?? 0) ?><?php if (!empty($purchase['transaction_id'])): ?> · <?= esc($purchase['transaction_id']) ?><?php endif; ?></span>
                        </td>
                        <td class="lg-hide-sm"><?= esc(($purchase['payment_method'] ?? '') ?: 'Not recorded') ?></td>
                        <td>
                            <span class="lg-status <?= $statusClass($ps) ?>" style="margin-left:0"><?= esc($purchase['status_label'] ?? $ps) ?></span>
                            <?php if (in_array($ps, ['Approved', 'Part'], true)): ?>
                                <a class="lg-receipt" href="<?= site_url('secure/payment-receipt/') ?><?= (int) ($purchase['id'] ?? 0) ?>"><i class="fas fa-file-download"></i> Receipt</a>
                            <?php endif; ?>
                            <?php if ($ps === 'Rejected' && !empty($purchase['rejection_reason'])): ?>
                                <span class="lg-note"><?= esc($purchase['rejection_reason']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="lg-amt"><?= $fmtINR($purchase['amount_paid'] ?? 0) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if ($purchases): ?>
                    <?php if ($purchaseReview > 0.0049): ?>
                        <tr class="lg-subrow"><td colspan="5" style="text-align:right;">Awaiting verification</td><td class="lg-amt"><?= $fmtINR($purchaseReview) ?></td></tr>
                    <?php endif; ?>
                    <tr class="lg-totalrow"><td colspan="5" style="text-align:right;">Total verified purchase payments</td><td class="lg-amt"><?= $fmtINR($purchaseVerified) ?></td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
        <p class="lg-sub" style="margin-top:10px;"><i class="fas fa-info-circle me-1"></i>Purchase payments are separate from your income balance.</p>
    </section>

    <?php if (!$purchasesOnly): ?>
    <!-- ── Income (Dr) / Withdrawals (Cr) ─────────────────────────────── -->
    <?php foreach ([
        ['income',      'lg-dr', 'Dr. — Income (Earnings)',     $debit,  $debitTotal,  'fa-coins',          'No income entries yet.'],
        ['withdrawals', 'lg-cr', 'Cr. — Withdrawals (Payouts)', $credit, $creditTotal, 'fa-money-bill-wave', 'No withdrawal entries yet.'],
    ] as [$key, $sideClass, $title, $entries, $total, $icon, $emptyMessage]): ?>
        <section id="lg-panel-<?= $key ?>" data-ledger-panel="<?= $key ?>" aria-label="<?= esc($title) ?>" hidden>
            <div class="table-responsive">
                <table class="lg-tacc">
                    <colgroup><col><col><col class="lg-hide-sm"><col class="lg-amt-col"></colgroup>
                    <thead>
                        <tr class="lg-side-head"><th class="<?= $sideClass ?>" colspan="4"><?= $title ?> <span class="badge"><?= count($entries) ?></span></th></tr>
                    </thead>
                    <thead class="lg-col-head">
                        <tr><th>Date</th><th>Particulars</th><th class="lg-hide-sm">Folio / Ref</th><th class="lg-amt">Amount</th></tr>
                    </thead>
                    <tbody>
                    <?php if (!$entries): ?>
                        <tr><td colspan="4" class="lg-empty-cell"><i class="fas <?= $icon ?>"></i><?= $emptyMessage ?></td></tr>
                    <?php endif; ?>
                    <?php foreach ($entries as $entry):
                        $es = (string) ($entry['status'] ?? '');
                    ?>
                        <tr>
                            <td class="lg-date"><?= esc($entry['date_human'] ?? '') ?></td>
                            <td>
                                <?= esc($entry['particulars'] ?? '') ?>
                                <?php if ($key === 'withdrawals' && $es !== ''): ?>
                                    <span class="lg-status <?= $statusClass($es) ?>"><?= esc($entry['status_label'] ?? ucfirst($es)) ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="lg-ref lg-hide-sm"><?= esc($entry['reference'] ?? '') ?></td>
                            <td class="lg-amt"><?= $fmtINR($entry['amount'] ?? 0) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if ($entries): ?>
                        <tr class="lg-totalrow"><td colspan="3" style="text-align:right;">Total</td><td class="lg-amt"><?= $fmtINR($total) ?></td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <?php if ($key === 'withdrawals'): ?>
                <p class="lg-sub" style="margin-top:10px;"><i class="fas fa-info-circle me-1"></i>Includes income applied to purchases and commission reversals. Rejected withdrawal requests are excluded.</p>
            <?php endif; ?>
        </section>
    <?php endforeach; ?>

    <!-- ── Closing Balance: full Dr / Cr T-account ─────────────────────── -->
    <section id="lg-panel-balance" data-ledger-panel="balance" aria-label="Income and withdrawals ledger" hidden>
        <div class="table-responsive">
            <table class="lg-tacc">
                <colgroup>
                    <col><col><col class="lg-hide-sm"><col class="lg-amt-col">
                    <col><col><col class="lg-hide-sm"><col class="lg-amt-col">
                </colgroup>
                <thead>
                    <tr class="lg-side-head">
                        <th class="lg-dr" colspan="4">Dr. — Income (Earnings)</th>
                        <th class="lg-cr lg-divider" colspan="4">Cr. — Withdrawals (Payouts)</th>
                    </tr>
                </thead>
                <thead class="lg-col-head">
                    <tr>
                        <th>Date</th><th>Particulars</th><th class="lg-hide-sm">Folio / Ref</th><th class="lg-amt">Amount</th>
                        <th class="lg-divider">Date</th><th>Particulars</th><th class="lg-hide-sm">Folio / Ref</th><th class="lg-amt">Amount</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($rowCount === 0): ?>
                    <tr><td colspan="8" class="lg-empty-cell"><i class="fas fa-book-open"></i>No ledger entries yet.</td></tr>
                <?php else: ?>
                    <?php for ($i = 0; $i < $rowCount; $i++): ?>
                        <?php $d = $debit[$i] ?? null; $c = $credit[$i] ?? null; ?>
                        <tr>
                            <td class="lg-date"><?= $d ? esc($d['date_human'] ?? '') : '' ?></td>
                            <td><?= $d ? esc($d['particulars'] ?? '') : '' ?></td>
                            <td class="lg-ref lg-hide-sm"><?= $d ? esc($d['reference'] ?? '') : '' ?></td>
                            <td class="lg-amt"><?= $d ? $fmtINR($d['amount'] ?? 0) : '' ?></td>
                            <td class="lg-date lg-divider"><?= $c ? esc($c['date_human'] ?? '') : '' ?></td>
                            <td>
                                <?php if ($c): $cs = (string) ($c['status'] ?? ''); ?>
                                    <?= esc($c['particulars'] ?? '') ?>
                                    <?php if ($cs !== ''): ?><span class="lg-status <?= $statusClass($cs) ?>"><?= esc($c['status_label'] ?? ucfirst($cs)) ?></span><?php endif; ?>
                                <?php endif; ?>
                            </td>
                            <td class="lg-ref lg-hide-sm"><?= $c ? esc($c['reference'] ?? '') : '' ?></td>
                            <td class="lg-amt"><?= $c ? $fmtINR($c['amount'] ?? 0) : '' ?></td>
                        </tr>
                    <?php endfor; ?>

                    <?php if ($balCd > 0.0049): ?>
                        <tr class="lg-balrow">
                            <?php if ($balOnCredit): ?>
                                <td></td><td></td><td class="lg-hide-sm"></td><td></td>
                                <td class="lg-date lg-divider"><?= esc($closingDate) ?></td><td>By Balance c/d</td><td class="lg-hide-sm"></td><td class="lg-amt"><?= $fmtINR($balCd) ?></td>
                            <?php else: ?>
                                <td class="lg-date"><?= esc($closingDate) ?></td><td>To Balance c/d</td><td class="lg-hide-sm"></td><td class="lg-amt"><?= $fmtINR($balCd) ?></td>
                                <td class="lg-divider"></td><td></td><td class="lg-hide-sm"></td><td></td>
                            <?php endif; ?>
                        </tr>
                    <?php endif; ?>

                    <tr class="lg-totalrow">
                        <td colspan="2" style="text-align:right;">Total</td><td class="lg-hide-sm"></td><td class="lg-amt"><?= $fmtINR($grandTotal) ?></td>
                        <td colspan="2" class="lg-divider" style="text-align:right;">Total</td><td class="lg-hide-sm"></td><td class="lg-amt"><?= $fmtINR($grandTotal) ?></td>
                    </tr>

                    <?php if ($balCd > 0.0049): ?>
                        <tr class="lg-bdrow">
                            <?php if ($balOnCredit): ?>
                                <td class="lg-date"><?= esc($closingDate) ?></td><td>To Balance b/d</td><td class="lg-hide-sm"></td><td class="lg-amt"><?= $fmtINR($balCd) ?></td>
                                <td class="lg-divider"></td><td></td><td class="lg-hide-sm"></td><td></td>
                            <?php else: ?>
                                <td></td><td></td><td class="lg-hide-sm"></td><td></td>
                                <td class="lg-date lg-divider"><?= esc($closingDate) ?></td><td>By Balance b/d</td><td class="lg-hide-sm"></td><td class="lg-amt"><?= $fmtINR($balCd) ?></td>
                            <?php endif; ?>
                        </tr>
                    <?php endif; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if ($rowCount > 0): ?>
            <p class="lg-sub" style="margin-top:10px;">
                <i class="fas fa-info-circle me-1"></i>
                Closing <strong><?= $balOnCredit ? 'debit' : 'credit' ?> balance</strong> of <?= $fmtINR($balCd) ?>
                <?= $balOnCredit ? 'represents income still available in your account.' : 'indicates withdrawals exceed posted income.' ?>
                Rejected withdrawal requests and duplicate income postings are excluded.
            </p>
        <?php endif; ?>
    </section>
    <?php endif; // !$purchasesOnly ?>
</div>

<script>
(function () {
    const root = document.querySelector('[data-account-ledger]');
    if (!root) return;
    const buttons = Array.from(root.querySelectorAll('[data-ledger-select]'));
    const panels  = Array.from(root.querySelectorAll('[data-ledger-panel]'));
    buttons.forEach(function (button) {
        button.addEventListener('click', function () {
            const selected = button.getAttribute('data-ledger-select');
            buttons.forEach(b => b.setAttribute('aria-pressed', String(b === button)));
            panels.forEach(p => { p.hidden = p.getAttribute('data-ledger-panel') !== selected; });
        });
    });
})();
</script>
