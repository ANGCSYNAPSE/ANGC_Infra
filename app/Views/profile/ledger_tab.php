<?php
// Safe defaults so partial works even if controller skips ledger for profile_upd == 0
$ledger_incomes     = $ledger_incomes     ?? [];
$ledger_withdrawals = $ledger_withdrawals ?? [];
$ledger_withdrawn   = $ledger_withdrawn   ?? 0;
$ledger_pending     = $ledger_pending     ?? 0;
$total_income       = $total_income       ?? 0;

$balance_available  = $total_income - $ledger_withdrawn - $ledger_pending;

// Income type meta
$incomeTypeMeta = [
    'direct'   => ['label' => 'Direct Income',   'cls' => 'ldg-type-direct',   'icon' => 'uil uil-user-plus'],
    'passup'   => ['label' => 'Pass-Up Income',   'cls' => 'ldg-type-passup',   'icon' => 'uil uil-arrow-growth'],
    'lifetime' => ['label' => 'Lifetime Income',  'cls' => 'ldg-type-lifetime', 'icon' => 'uil uil-repeat'],
    'reward'   => ['label' => 'Reward',            'cls' => 'ldg-type-reward',   'icon' => 'uil uil-trophy'],
];

// Withdrawal status meta
$wStatusMeta = [
    'pending'    => ['label' => 'Pending',    'cls' => 'ldg-ws-pending',    'icon' => 'uil uil-hourglass'],
    'processing' => ['label' => 'Processing', 'cls' => 'ldg-ws-processing', 'icon' => 'uil uil-redo'],
    'completed'  => ['label' => 'Completed',  'cls' => 'ldg-ws-completed',  'icon' => 'uil uil-check-circle'],
    'rejected'   => ['label' => 'Rejected',   'cls' => 'ldg-ws-rejected',   'icon' => 'uil uil-times-circle'],
];

// Income status meta
$iStatusMeta = [
    'available'   => ['label' => 'Available',   'cls' => 'ldg-is-available'],
    'onhold'      => ['label' => 'On Hold',      'cls' => 'ldg-is-onhold'],
    'withdrawn'   => ['label' => 'Withdrawn',    'cls' => 'ldg-is-withdrawn'],
    'part_payment'=> ['label' => 'Part Paid',    'cls' => 'ldg-is-part'],
    // 'duplicate' status filtered out at query level — not shown
];

function ldg_inr(float $v): string {
    return '₹ ' . number_format($v, 2);
}
?>

<style>
/* ══════════════════════════════════════════
   Ledger Tab Styles
   ══════════════════════════════════════════ */
.ldg-root { font-family: var(--font); padding: 4px 0 24px; }

/* ── Summary cards ── */
.ldg-summary { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 14px; margin-bottom: 28px; }
.ldg-sum-card { background: #fff; border: 1px solid var(--border); border-radius: 12px; padding: 16px 18px; display: flex; align-items: center; gap: 14px; box-shadow: 0 1px 4px rgba(13,27,42,.05); }
.ldg-sum-icon { width: 42px; height: 42px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; flex-shrink: 0; }
.ldg-sum-icon.earned   { background: var(--green-lt); color: var(--green); }
.ldg-sum-icon.withdrawn{ background: var(--blue-lt); color: var(--blue); }
.ldg-sum-icon.pending  { background: var(--amber-lt); color: var(--amber); }
.ldg-sum-icon.balance  { background: #f3e8ff; color: #333333; }
.ldg-sum-value { font-size: 1.2rem; font-weight: 700; color: var(--ink); line-height: 1.1; }
.ldg-sum-label { font-size: .7rem; font-weight: 500; text-transform: uppercase; letter-spacing: .06em; color: var(--faint); margin-top: 3px; }

/* ── Section header ── */
.ldg-section-hd { display: flex; align-items: center; gap: 10px; margin: 0 0 14px; }
.ldg-section-hd h6 { font-size: .9rem; font-weight: 700; color: var(--ink); margin: 0; }
.ldg-section-hd .ldg-count { font-size: .7rem; font-weight: 600; background: #f0f2f7; color: var(--muted); padding: 2px 8px; border-radius: 20px; }

/* ── Tables ── */
.ldg-table-wrap { background: #fff; border: 1px solid var(--border); border-radius: 12px; overflow: hidden; margin-bottom: 32px; box-shadow: 0 1px 4px rgba(13,27,42,.05); }
.ldg-table { width: 100%; border-collapse: collapse; font-size: .82rem; }
.ldg-table thead th { background: #f8fafc; color: var(--muted); font-size: .68rem; font-weight: 600; text-transform: uppercase; letter-spacing: .07em; padding: 11px 14px; border-bottom: 2px solid var(--border); white-space: nowrap; }
.ldg-table tbody td { padding: 11px 14px; border-bottom: 1px solid #f0f2f7; color: var(--ink); vertical-align: middle; }
.ldg-table tbody tr:last-child td { border-bottom: none; }
.ldg-table tbody tr:hover td { background: #fafbff; }
.ldg-table .ldg-amount-cr { font-weight: 700; color: var(--green); font-variant-numeric: tabular-nums; }
.ldg-table .ldg-amount-dr { font-weight: 700; color: var(--red); font-variant-numeric: tabular-nums; }
.ldg-table .ldg-amount-pp { font-weight: 700; color: var(--amber); font-variant-numeric: tabular-nums; }
.ldg-table .ldg-mono { font-family: 'Courier New', monospace; font-size: .75rem; color: var(--muted); }
.ldg-table .ldg-date { font-size: .75rem; color: var(--faint); white-space: nowrap; }

/* ── Type badges ── */
.ldg-type-badge { display: inline-flex; align-items: center; gap: 5px; font-size: .7rem; font-weight: 600; padding: 3px 9px; border-radius: 20px; white-space: nowrap; }
.ldg-type-direct   { background: var(--green-lt); color: var(--green); }
.ldg-type-passup   { background: var(--blue-lt); color: var(--blue); }
.ldg-type-lifetime { background: #f3e8ff; color: #333333; }
.ldg-type-reward   { background: var(--amber-lt); color: var(--amber); }

/* ── Income status pills ── */
.ldg-status-pill { display: inline-flex; align-items: center; font-size: .68rem; font-weight: 600; padding: 2px 8px; border-radius: 20px; }
.ldg-is-available  { background: var(--green-lt); color: var(--green); }
.ldg-is-onhold     { background: var(--amber-lt); color: var(--amber); }
.ldg-is-withdrawn  { background: #f0f0f7; color: var(--muted); }
.ldg-is-part       { background: #fbf3dd; color: #8a6414; }
/* ldg-is-duplicate removed — filtered at DB level */

/* ── Withdrawal status badges ── */
.ldg-ws-pending    { background: var(--amber-lt); color: var(--amber); }
.ldg-ws-processing { background: var(--blue-lt); color: var(--blue); }
.ldg-ws-completed  { background: var(--green-lt); color: var(--green); }
.ldg-ws-rejected   { background: var(--red-lt); color: var(--red); }

/* ── Empty state ── */
.ldg-empty { text-align: center; padding: 40px 20px; color: var(--faint); }
.ldg-empty i { font-size: 2rem; display: block; margin-bottom: 10px; opacity: .4; }
.ldg-empty p { font-size: .82rem; margin: 0; }

/* ── Part-payment progress bar ── */
.ldg-pp-bar { background: #f0f2f7; border-radius: 4px; height: 5px; margin-top: 5px; overflow: hidden; }
.ldg-pp-bar-fill { background: var(--amber); height: 100%; border-radius: 4px; transition: width .3s; }

/* ── Withdrawal details pill ── */
.ldg-wid { font-size: .72rem; color: var(--muted); }

@media (max-width: 768px) {
    .ldg-summary { grid-template-columns: 1fr 1fr; }
    .ldg-table thead th:nth-child(n+5) { display: none; }
    .ldg-table tbody td:nth-child(n+5) { display: none; }
}
</style>

<div class="ldg-root">

    <!-- ══ Summary Strip ══ -->
    <div class="ldg-summary">
        <div class="ldg-sum-card">
            <div class="ldg-sum-icon earned"><i class="uil uil-rupee-sign"></i></div>
            <div>
                <div class="ldg-sum-value"><?= ldg_inr((float)$total_income) ?></div>
                <div class="ldg-sum-label">Total Earned</div>
            </div>
        </div>
        <div class="ldg-sum-card">
            <div class="ldg-sum-icon withdrawn"><i class="uil uil-building"></i></div>
            <div>
                <div class="ldg-sum-value"><?= ldg_inr((float)$ledger_withdrawn) ?></div>
                <div class="ldg-sum-label">Released / Withdrawn</div>
            </div>
        </div>
        <div class="ldg-sum-card">
            <div class="ldg-sum-icon pending"><i class="uil uil-hourglass"></i></div>
            <div>
                <div class="ldg-sum-value"><?= ldg_inr((float)$ledger_pending) ?></div>
                <div class="ldg-sum-label">Pending Requests</div>
            </div>
        </div>
        <div class="ldg-sum-card">
            <div class="ldg-sum-icon balance"><i class="uil uil-wallet"></i></div>
            <div>
                <div class="ldg-sum-value"><?= ldg_inr(max(0, (float)$balance_available)) ?></div>
                <div class="ldg-sum-label">Available Balance</div>
            </div>
        </div>
    </div>

    <!-- ══ Income Ledger ══ -->
    <div class="ldg-section-hd">
        <i class="uil uil-arrow-circle-down" style="color:#43a88f;font-size:1.1rem;"></i>
        <h6>Income Ledger</h6>
        <span class="ldg-count"><?= count($ledger_incomes) ?> entries</span>
    </div>

    <div class="ldg-table-wrap">
        <?php if (empty($ledger_incomes)): ?>
            <div class="ldg-empty">
                <i class="uil uil-inbox"></i>
                <p>No income records found for this user.</p>
            </div>
        <?php else: ?>
        <table class="ldg-table" id="ldg-income-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Date</th>
                    <th>Type</th>
                    <th>From User</th>
                    <th>Pmt #</th>
                    <th>Differential</th>
                    <th style="text-align:right;">Amount (₹)</th>
                    <th style="text-align:right;">Withdrawn (₹)</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ledger_incomes as $inc):
                    $meta  = $incomeTypeMeta[$inc['income_type']] ?? ['label' => ucfirst($inc['income_type']), 'cls' => '', 'icon' => 'uil uil-circle'];
                    $iStat = $iStatusMeta[$inc['status']]         ?? ['label' => ucfirst($inc['status']), 'cls' => ''];

                    $isPartPay = ($inc['status'] === 'part_payment');
                    $partPct   = $isPartPay && (float)$inc['income_amount'] > 0
                                 ? min(100, round(((float)$inc['amount_withdrawn'] / (float)$inc['income_amount']) * 100))
                                 : 0;

                    // Pre-parsed columns from controller
                    $srcName  = $inc['_source_user_name'] ?? null;
                    $saleId   = $inc['_sale_id']          ?? null;
                    $rankDiff = $inc['_rank_diff']         ?? null;
                ?>
                <tr>
                    <td class="ldg-mono"><?= $inc['id'] ?></td>
                    <td class="ldg-date">
                        <?= date('d M Y', strtotime($inc['created_at'])) ?><br>
                        <span style="font-size:.68rem;color:var(--faint);"><?= date('H:i', strtotime($inc['created_at'])) ?></span>
                    </td>
                    <td>
                        <span class="ldg-type-badge <?= $meta['cls'] ?>">
                            <i class="uil <?= $meta['icon'] ?>"></i> <?= $meta['label'] ?>
                        </span>
                    </td>
                    <td style="font-size:.8rem;">
                        <?php if ($srcName): ?>
                            <span style="font-weight:600;color:var(--ink);"><?= esc($srcName) ?></span>
                        <?php else: ?>
                            <span class="ldg-mono">—</span>
                        <?php endif ?>
                    </td>
                    <td style="font-size:.75rem;">
                        <?php if (in_array($inc['income_type'], ['reward', 'lifetime'])): ?>
                            <span style="font-size:.68rem;font-weight:600;color:var(--muted);font-style:italic;">Auto-Calculated</span>
                        <?php elseif ($saleId): ?>
                            <span class="ldg-mono"><?= esc($saleId) ?></span>
                        <?php else: ?>
                            <span class="ldg-mono">—</span>
                        <?php endif ?>
                    </td>
                    <td style="font-size:.8rem;">
                        <?php if ($rankDiff): ?>
                            <span style="font-weight:700;color:var(--blue);"><?= esc($rankDiff) ?></span>
                        <?php else: ?>
                            <span class="ldg-mono">—</span>
                        <?php endif ?>
                    </td>
                    <td style="text-align:right;" class="ldg-amount-cr">
                        <?= ldg_inr((float)$inc['income_amount']) ?>
                    </td>
                    <td style="text-align:right;">
                        <?php if ((float)$inc['amount_withdrawn'] > 0): ?>
                            <span class="ldg-amount-dr"><?= ldg_inr((float)$inc['amount_withdrawn']) ?></span>
                            <?php if ($isPartPay): ?>
                                <div class="ldg-pp-bar"><div class="ldg-pp-bar-fill" style="width:<?= $partPct ?>%;"></div></div>
                                <div style="font-size:.68rem;color:var(--amber);margin-top:2px;"><?= $partPct ?>% paid</div>
                            <?php endif ?>
                        <?php else: ?>
                            <span class="ldg-mono">—</span>
                        <?php endif ?>
                    </td>
                    <td><span class="ldg-status-pill <?= $iStat['cls'] ?>"><?= $iStat['label'] ?></span></td>
                </tr>
                <?php endforeach ?>
            </tbody>
            <tfoot>
                <tr style="background:#f8fafc;">
                    <td colspan="6" style="padding:10px 14px;font-size:.78rem;font-weight:700;color:var(--ink);">Total</td>
                    <td style="text-align:right;padding:10px 14px;font-weight:700;color:var(--green);font-size:.85rem;">
                        <?= ldg_inr(array_sum(array_column($ledger_incomes, 'income_amount'))) ?>
                    </td>
                    <td style="text-align:right;padding:10px 14px;font-weight:700;color:var(--red);font-size:.85rem;">
                        <?= ldg_inr(array_sum(array_column($ledger_incomes, 'amount_withdrawn'))) ?>
                    </td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
        <?php endif ?>
    </div>

    <!-- ══ Withdrawal Ledger ══ -->
    <div class="ldg-section-hd">
        <i class="uil uil-arrow-circle-up" style="color:#f45d3d;font-size:1.1rem;"></i>
        <h6>Withdrawal History</h6>
        <span class="ldg-count"><?= count($ledger_withdrawals) ?> requests</span>
    </div>

    <div class="ldg-table-wrap">
        <?php if (empty($ledger_withdrawals)): ?>
            <div class="ldg-empty">
                <i class="uil uil-inbox"></i>
                <p>No withdrawal requests found for this user.</p>
            </div>
        <?php else: ?>
        <table class="ldg-table" id="ldg-withdrawal-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Requested</th>
                    <th>Method</th>
                    <th>Requested (₹)</th>
                    <th>Released (₹)</th>
                    <th>CN Adjusted (₹)</th>
                    <th>Status</th>
                    <th>Notes</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ledger_withdrawals as $wd):
                    $wMeta = $wStatusMeta[$wd['status']] ?? ['label' => ucfirst($wd['status']), 'cls' => '', 'icon' => 'uil uil-circle'];
                    $incomeCount = 0;
                    if (!empty($wd['income_ids'])) {
                        $iids = json_decode($wd['income_ids'], true);
                        $incomeCount = is_array($iids) ? count($iids) : 0;
                    }
                    $netPayable = (float)$wd['amount_requested'] - (float)($wd['adjusted_against_creditnote'] ?? 0);
                    $servicedAt = !empty($wd['serviced_at']) ? date('d M Y', strtotime($wd['serviced_at'])) : '—';
                ?>
                <tr>
                    <td class="ldg-mono"><?= $wd['id'] ?></td>
                    <td class="ldg-date">
                        <?= date('d M Y', strtotime($wd['requested_at'])) ?><br>
                        <span style="font-size:.68rem;color:#b0bec5;"><?= date('H:i', strtotime($wd['requested_at'])) ?></span>
                    </td>
                    <td style="font-size:.78rem;color:#5a6a85;"><?= esc($wd['payment_method']) ?></td>
                    <td class="ldg-amount-cr"><?= ldg_inr((float)$wd['amount_requested']) ?></td>
                    <td>
                        <?php if ((float)$wd['amount_released'] > 0): ?>
                            <span class="ldg-amount-dr"><?= ldg_inr((float)$wd['amount_released']) ?></span>
                            <?php if ((float)$wd['amount_released'] < (float)$wd['amount_requested']): ?>
                                <div style="font-size:.68rem;color:#e2b84d;margin-top:2px;">
                                    Part: <?= ldg_inr((float)$wd['amount_requested'] - (float)$wd['amount_released']) ?> pending
                                </div>
                            <?php endif ?>
                            <?php if (!empty($wd['serviced_at'])): ?>
                                <div style="font-size:.68rem;color:#8fa0b8;margin-top:2px;">on <?= $servicedAt ?></div>
                            <?php endif ?>
                        <?php else: ?>
                            <span class="ldg-mono">—</span>
                        <?php endif ?>
                    </td>
                    <td style="font-size:.78rem;">
                        <?php if ((float)($wd['adjusted_against_creditnote'] ?? 0) > 0): ?>
                            <span style="color:#8a6414;font-weight:600;"><?= ldg_inr((float)$wd['adjusted_against_creditnote']) ?></span>
                        <?php else: ?>
                            <span class="ldg-mono">—</span>
                        <?php endif ?>
                    </td>
                    <td>
                        <span class="ldg-status-pill <?= $wMeta['cls'] ?>">
                            <i class="uil <?= $wMeta['icon'] ?> me-1"></i><?= $wMeta['label'] ?>
                        </span>
                    </td>
                    <td style="max-width:200px;font-size:.73rem;color:#5a6a85;line-height:1.4;">
                        <?php if (!empty($wd['comments'])): ?>
                            <?= esc(mb_strimwidth($wd['comments'], 0, 100, '…')) ?>
                        <?php elseif ($incomeCount > 0): ?>
                            <span class="ldg-mono"><?= $incomeCount ?> income line<?= $incomeCount > 1 ? 's' : '' ?></span>
                        <?php else: ?>
                            —
                        <?php endif ?>
                    </td>
                </tr>
                <?php endforeach ?>
            </tbody>
            <tfoot>
                <tr style="background:#f7f8fc;">
                    <td colspan="3" style="padding:10px 14px;font-size:.78rem;font-weight:700;color:#0d1b2a;">Total</td>
                    <td style="padding:10px 14px;font-weight:700;color:#43a88f;font-size:.85rem;">
                        <?= ldg_inr(array_sum(array_column($ledger_withdrawals, 'amount_requested'))) ?>
                    </td>
                    <td style="padding:10px 14px;font-weight:700;color:#dd5c7a;font-size:.85rem;">
                        <?= ldg_inr(array_sum(array_column($ledger_withdrawals, 'amount_released'))) ?>
                    </td>
                    <td style="padding:10px 14px;font-weight:700;color:#8a6414;font-size:.85rem;">
                        <?= ldg_inr(array_sum(array_column($ledger_withdrawals, 'adjusted_against_creditnote'))) ?>
                    </td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
        </table>
        <?php endif ?>
    </div>

</div><!-- /.ldg-root -->