<?php
/**
 * Submit payment details for an existing pending purchase.
 *
 * Expects:
 *   $pending  — array from PaymentModel::getUserPendingPurchase(), required
 *   $user     — user row (for prefill)
 *   $project  — project row (for display)
 *
 * Renders the manual due-payment flow. Payment gateway is intentionally
 * unavailable here: it is only used for the initial unit purchase.
 */

$plan         = $pending['plan']    ?? 'part';
$saleId       = $pending['sale_id'] ?? '';
$balance      = (float) ($pending['balance'] ?? 0);
$totalPaidSoFar = (float) ($pending['total_paid_so_far'] ?? 0);
$units        = (int) ($pending['sold_units'] ?? 0);

// Decide what amount the user is allowed to pay this time.
// - Part Pay (30-day window): user picks any amount between MIN and balance
// - 90-day Plan / Company Instl.: fixed scheduled instalment, no override
// Full Payment tops up exactly like Part Pay — the member names the amount.
// Without 'full' here the amount box renders read-only at the scheduled figure,
// which for an unrecognised plan is the whole balance.
$canOverride = in_array($plan, ['part', 'full'], true);
// Amounts are whole rupees; a balance with paise (e.g. 3,294.86) is cleared by
// paying the next whole rupee (3,295). Must match _validateTopupAmount().
$payableBalance = (int) ceil(round($balance, 2));
$minPayment  = ($canOverride && $balance > 0 && $balance < 100)
    ? $payableBalance // legacy tiny balance: it may only be cleared in full
    : 100;                  // normal floor for Part Pay / Full Payment top-ups
$minimumRemainingBalance = 105; // Do not create a balance below the next-payment floor.

// RERA section 13: before the registered agreement for sale only what is left of the 10% can be paid.
$agreementWait = !empty($pending['agreement_required']);
$agreementRoom = $agreementWait ? (int) floor((float) ($pending['agreement_room'] ?? 0)) : 0;
if ($agreementWait) {
    $canOverride = false;   // the one amount that can be paid now
}

// Derive next-scheduled amount for 90-day / EMI.
// For 90-day: 2 remaining payments of balance/2 each (Day 45 / Day 90)
// For EMI: monthly instalment. Without storing the original Total Balance we
//          approximate as balance / remaining_instalments. The first row's
//          'amount_paid' is the DP, so remaining = 12 − (rows minus 1).
$scheduledAmount = $balance;     // default (will be overridden below for non-Part plans)

if ($plan === '90day') {
    // After DP+possibly Day-45, balance/2 if both halves still pending,
    // or full balance if only Day-90 left. We can detect "how many top-up
    // rows already exist" via the rows array; if 0, two payments remain.
    $rows = $pending['rows'] ?? [];
    $topupCount = max(0, count($rows) - 1);   // exclude the original DP row
    $remainingInstalments = max(1, 2 - $topupCount);
    $scheduledAmount = round($balance / $remainingInstalments, 2);
} elseif ($plan === 'emi') {
    $rows = $pending['rows'] ?? [];
    $topupCount = max(0, count($rows) - 1);
    $remainingInstalments = max(1, 12 - $topupCount);
    $scheduledAmount = round($balance / $remainingInstalments, 2);
} elseif ($plan === 'delayed') {
    // Admin-granted delayed schedule: pay the next scheduled instalment amount.
    $scheduledAmount = (float) ($pending['next_instalment']['amount'] ?? $balance);
}

if ($agreementWait) {
    $scheduledAmount = $agreementRoom;
}

$planLabels = ['part' => 'Part Payment', 'full' => 'Full Payment', '90day' => '90-Day Plan', 'emi' => 'Company Instl.', 'delayed' => 'Delayed Payment'];
$planLabel  = $planLabels[$plan] ?? 'Pending Payment';

// Indian digit grouping (Rs.5,00,000, not Rs.500,000) so the server-rendered
// figures on this page match the ones its own JS prints with
// toLocaleString('en-IN') a few lines further down.
$fmt = function ($n) {
    $digits    = (string) (int) round(abs($n));
    $lastThree = substr($digits, -3);
    $rest      = substr($digits, 0, -3);
    if ($rest === '') {
        return '₹' . $lastThree;
    }

    return '₹' . preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest) . ',' . $lastThree;
};
$user = $user ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Submit Payment Details | Nivara Grand</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?= view('layouts/_favicon') ?>

    <link href="<?= base_url('assets/css/icons.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/app.min.css') ?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <script src="<?= base_url('assets/js/config.js?v=20261026') ?>"></script>

    <style>
        body { background: #f1f3f8; }
        .pn-wrap { max-width: 720px; margin: 30px auto; padding: 0 16px; }
        .pn-card { background: white; border-radius: 14px; box-shadow: 0 2px 12px rgba(0,0,0,0.05); overflow: hidden; margin-bottom: 18px; }
        .pn-card-head {
            padding: 18px 22px; background: linear-gradient(135deg, #304FFE, #5e72e4); color: white;
            display: flex; align-items: center; gap: 14px;
        }
        .pn-card-head .pn-icon { width: 42px; height: 42px; border-radius: 10px; background: rgba(255,255,255,0.15); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }
        .pn-card-head h5 { margin: 0; font-weight: 700; font-size: 1.05rem; }
        .pn-card-head .pn-sub { font-size: 0.78rem; opacity: 0.9; margin-top: 2px; }
        .pn-card-body { padding: 22px; }
        .pn-recap-table { width: 100%; font-size: 0.85rem; border-collapse: collapse; }
        .pn-recap-table td { padding: 8px 4px; border-bottom: 1px solid #f1f5f9; }
        .pn-recap-table td:first-child { color: #64748b; }
        .pn-recap-table td:last-child  { text-align: right; font-weight: 700; color: #0f172a; }
        .pn-recap-table tr.highlight td { background: #f0f9ff; color: #0c4a6e; }
        .pn-recap-table tr.highlight td:last-child { color: #0c4a6e; font-size: 1.05rem; }

        .pn-amount-input-wrap {
            display: flex; align-items: center; gap: 8px;
            border: 2px solid #e2e8f0; border-radius: 10px; padding: 8px 14px;
            background: #f8fafc; transition: border-color 0.2s;
        }
        .pn-amount-input-wrap:focus-within { border-color: #304FFE; background: white; }
        .pn-amount-input-wrap .pn-rupee { font-size: 1.2rem; font-weight: 700; color: #475569; }
        .pn-amount-input-wrap input {
            border: none; background: transparent; flex: 1; font-size: 1.2rem; font-weight: 700;
            color: #0f172a; outline: none;
        }
        .pn-amount-input-wrap input:read-only { color: #64748b; cursor: not-allowed; }
        .pn-amount-help { font-size: 0.72rem; color: #64748b; margin-top: 6px; }
        .pn-amount-error { font-size: 0.74rem; color: #dc2626; margin-top: 6px; display: none; font-weight: 600; }
        .pn-toast { position: fixed; z-index: 1080; right: 20px; top: 20px; max-width: 380px; padding: 13px 16px; border-radius: 10px; color: #78350f; background: #fffbeb; border: 1px solid #fbbf24; box-shadow: 0 12px 28px rgba(15,23,42,.18); font-size: .82rem; font-weight: 600; opacity: 0; transform: translateY(-10px); pointer-events: none; transition: opacity .2s, transform .2s; }
        .pn-toast.is-visible { opacity: 1; transform: translateY(0); }

        .pn-quick-amounts { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 8px; }
        .pn-quick { font-size: 0.72rem; padding: 4px 10px; border: 1px solid #cbd5e1; border-radius: 6px; background: white; cursor: pointer; color: #475569; }
        .pn-quick:hover { border-color: #304FFE; color: #304FFE; }

        .mode-tile {
            border: 2px solid #e2e8f0; border-radius: 10px; padding: 14px 8px; text-align: center;
            cursor: pointer; transition: all .18s; background: white; height: 100%;
            display: flex; flex-direction: column; align-items: center; gap: 4px;
        }
        .mode-tile:hover { border-color: #304FFE; background: #f5f7ff; }
        .mode-tile.selected { border-color: #304FFE; background: #f5f7ff; box-shadow: 0 0 0 3px rgba(48, 79, 254, 0.1); }
        .mode-tile i { font-size: 1.3rem; color: #aab; transition: color .18s; }
        .mode-tile.selected i { color: #304FFE; }
        .mode-tile span { font-size: 0.74rem; font-weight: 700; color: #444; }
        .mode-fee {
            display: inline-block; margin-top: 4px; padding: 2px 7px;
            font-size: 0.62rem; font-style: normal; font-weight: 700;
            border-radius: 6px; line-height: 1.4;
        }
        .fee-charge { color: #b91c1c; background: #fee2e2; border: 1px solid #fecaca; }
        .fee-free   { color: #15803d; background: #dcfce7; border: 1px solid #bbf7d0; }

        .pn-mode-panel { display: none; padding: 18px; background: #f8fafc; border-radius: 10px; margin-top: 14px; }
        .pn-mode-panel.active { display: block; }

        .tc-scroll-wrap {
            max-height: 200px; overflow-y: auto; border: 2px solid #fbbf24; border-radius: 8px;
            padding: 14px 16px; background: #fffbeb; font-size: 0.78rem; line-height: 1.6; color: #334155;
            position: relative;
        }
        .tc-scroll-wrap::-webkit-scrollbar { width: 10px; }
        .tc-scroll-wrap::-webkit-scrollbar-thumb { background: #d97706; border-radius: 5px; }
        .tc-scroll-wrap::-webkit-scrollbar-track { background: #fef3c7; }

        /* Instruction banner above the T&C box */
        .pn-tc-instruction {
            display: flex; align-items: flex-start; gap: 10px;
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            border: 1.5px solid #f59e0b;
            border-left: 5px solid #d97706;
            border-radius: 8px;
            padding: 12px 14px;
            margin-bottom: 8px;
            animation: pn-instr-pulse 2.4s ease-in-out infinite;
        }
        @keyframes pn-instr-pulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(217, 119, 6, 0.15); }
            50%      { box-shadow: 0 0 0 6px rgba(217, 119, 6, 0.0); }
        }
        .pn-tc-instruction.is-done {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            border-color: #10b981;
            border-left-color: #047857;
            animation: none;
        }
        .pn-tc-instruction.is-done .pn-tc-instruction-icon i:before { content: "\f00c"; /* fa-check */ }
        .pn-tc-instruction-icon { font-size: 1.2rem; color: #d97706; flex-shrink: 0; line-height: 1.3; }
        .pn-tc-instruction.is-done .pn-tc-instruction-icon { color: #047857; }
        .pn-tc-instruction-text { font-size: 0.82rem; color: #78350f; line-height: 1.5; }
        .pn-tc-instruction.is-done .pn-tc-instruction-text { color: #065f46; }

        /* Progress bar showing % read */
        .pn-tc-progress-wrap {
            position: relative;
            height: 4px;
            background: #e2e8f0;
            border-radius: 4px;
            margin-bottom: 6px;
            overflow: hidden;
        }
        .pn-tc-progress-bar {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #d97706, #f59e0b);
            border-radius: 4px;
            transition: width 0.2s ease;
        }
        .pn-tc-progress-bar.is-full { background: linear-gradient(90deg, #10b981, #34d399); }
        .pn-tc-progress-label {
            position: absolute;
            right: 0;
            top: 6px;
            font-size: 0.66rem;
            color: #94a3b8;
            font-weight: 600;
        }

        /* Bottom marker at end of T&C content */
        .pn-tc-bottom-marker {
            margin-top: 14px;
            padding: 10px 12px;
            background: #ecfdf5;
            border: 1px dashed #34d399;
            border-radius: 6px;
            color: #047857;
            font-size: 0.78rem;
            font-weight: 600;
            text-align: center;
        }

        /* Accept row — large, visually distinct, locked → unlocked states */
        .pn-tc-accept-row {
            margin-top: 12px;
            margin-bottom: 14px;
            padding: 12px 14px;
            border-radius: 8px;
            border: 2px solid transparent;
            transition: all 0.2s ease;
        }
        .pn-tc-accept-row.pn-tc-locked {
            background: #fef3c7;
            border-color: #fcd34d;
            cursor: not-allowed;
        }
        .pn-tc-accept-row.pn-tc-unlocked {
            background: #ecfdf5;
            border-color: #10b981;
            cursor: pointer;
        }
        .pn-tc-accept-label {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
            cursor: inherit;
            font-size: 0.92rem;
            font-weight: 600;
            user-select: none;
        }
        .pn-tc-locked .pn-tc-accept-label   { color: #92400e; }
        .pn-tc-unlocked .pn-tc-accept-label { color: #065f46; }
        .pn-tc-checkbox {
            width: 22px;
            height: 22px;
            flex-shrink: 0;
            cursor: inherit;
            border: 2px solid #92400e !important;
            background-color: #fffbeb !important;
            border-radius: 4px;
            appearance: none;
            -webkit-appearance: none;
            position: relative;
            transition: background-color 0.15s, border-color 0.15s;
        }
        .pn-tc-locked .pn-tc-checkbox {
            border-color: #92400e !important;
            background-color: #fffbeb !important;
        }
        .pn-tc-unlocked .pn-tc-checkbox {
            border-color: #047857 !important;
            background-color: white !important;
        }
        .pn-tc-checkbox:checked {
            background-color: #047857 !important;
            border-color: #047857 !important;
        }
        .pn-tc-checkbox:checked::after {
            content: "";
            position: absolute;
            left: 5px;
            top: 1px;
            width: 7px;
            height: 12px;
            border: solid white;
            border-width: 0 2.5px 2.5px 0;
            transform: rotate(45deg);
        }
        .pn-tc-state-icon { margin-right: 4px; }
        .pn-tc-unlocked .pn-tc-state-icon { color: #047857; }
        .pn-tc-accept-text { display: inline-flex; align-items: center; gap: 6px; }
        .pn-tc-state-msg { font-size: 0.92rem; font-weight: 600; }
        .pn-tc-locked .pn-tc-state-msg   { color: #92400e; }
        .pn-tc-unlocked .pn-tc-state-msg { color: #065f46; }

        .pn-pay-btn {
            width: 100%; padding: 14px; border-radius: 10px; border: none;
            background: linear-gradient(135deg, #304FFE, #5e72e4); color: white;
            font-weight: 700; font-size: 0.95rem; cursor: pointer; transition: all .18s;
        }
        .pn-pay-btn:disabled { background: #cbd5e1; cursor: not-allowed; }
        .pn-pay-btn:not(:disabled):hover { box-shadow: 0 4px 12px rgba(48, 79, 254, 0.3); transform: translateY(-1px); }

        /* Hint shown under a disabled pay button explaining what's missing */
        .pn-gate-hint {
            margin-top: 10px;
            padding: 10px 14px;
            border-radius: 8px;
            background: #fef3c7;
            border: 1px solid #fcd34d;
            color: #78350f;
            font-size: 0.82rem;
            font-weight: 600;
            line-height: 1.4;
            display: none;
        }
        .pn-gate-hint.is-shown { display: block; }
        .pn-gate-hint i { margin-right: 6px; color: #d97706; }

        .pn-bank-detail { background: white; border-radius: 8px; padding: 12px; margin-bottom: 12px; font-size: 0.82rem; }
        .pn-bank-detail strong { color: #0f172a; }
        .pn-qr-wrap { text-align: center; margin: 16px 0; }
        .pn-qr-wrap img { max-width: 200px; border: 2px solid #e2e8f0; border-radius: 8px; padding: 8px; background: white; }
    </style>
</head>
<body>

<div class="pn-wrap">

    <!-- Back link -->
    <div class="mb-3">
        <a href="<?= site_url('dashboard') ?>" class="text-decoration-none text-secondary" style="font-size: 0.85rem;">
            <i class="fas fa-arrow-left me-1"></i>Back to Dashboard
        </a>
    </div>

    <?php if ($agreementWait): ?>
    <div class="alert alert-info" style="font-size:.85rem;">
        <strong>Your agreement for sale is not recorded yet.</strong>
        Only 10% of the price can be paid until it is signed and registered (RERA section 13).
        <?php if ($agreementRoom >= 1): ?>
            You can pay <?= $fmt($agreementRoom) ?> now.
        <?php else: ?>
            That amount is already received or waiting for verification.
            <a href="<?= site_url('contact') ?>">Ask about your agreement</a>.
            <?php /* nothing can be paid: only the summary card is shown */ ?>
            <style>.pn-card ~ .pn-card { display: none !important; }</style>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <!-- Recap card -->
    <div class="pn-card">
        <div class="pn-card-head">
            <div class="pn-icon"><i class="fas fa-credit-card"></i></div>
            <div>
                <h5>Submit Payment Details</h5>
                <div class="pn-sub"><?= esc($planLabel) ?> · Sale ID <span style="font-family:monospace;"><?= esc($saleId) ?></span></div>
            </div>
        </div>
        <div class="pn-card-body">
            <table class="pn-recap-table">
                <tbody>
                    <tr>
                        <td>Plan</td>
                        <td><?= esc($planLabel) ?></td>
                    </tr>
                    <?php
                        // A plot, or a house on a plot: never "units".
                        $item     = $item ?? ['kind' => 'plot', 'plot_no' => '', 'block' => '', 'size' => $units, 'house' => null];
                        $isHouse  = ($item['kind'] ?? 'plot') === 'housing';
                        $plotText = $item['plot_no'] !== ''
                            ? 'Plot ' . $item['plot_no'] . ($item['block'] !== '' ? ' · Block ' . $item['block'] : '')
                            : '';
                    ?>
                    <tr>
                        <td><?= $isHouse ? 'House' : 'Plot' ?></td>
                        <td><?= esc(implode(' · ', array_filter([$isHouse ? ($item['house'] ?: 'House') : '', $plotText]))) ?: '—' ?></td>
                    </tr>
                    <tr>
                        <td>Plot Size</td>
                        <td><?= (float) $item['size'] > 0 ? number_format((float) $item['size'], (float) $item['size'] == (int) $item['size'] ? 0 : 2) . ' Sq. Yd' : '—' ?></td>
                    </tr>
                    <tr>
                        <td>Paid So Far</td>
                        <td><?= $fmt($totalPaidSoFar) ?></td>
                    </tr>
                    <tr class="highlight">
                        <td><strong>Balance Due</strong></td>
                        <td><?= $fmt($balance) ?></td>
                    </tr>
                    <?php if (!$canOverride): ?>
                        <tr>
                            <td><?= $agreementWait ? 'Payable now' : 'Next Scheduled Instalment' ?></td>
                            <td style="color:#0d9ac0;"><?= $fmt($scheduledAmount) ?></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Amount input card -->
    <div class="pn-card">
        <div class="pn-card-body">
            <label class="form-label fw-bold mb-2" style="font-size:0.85rem;">Payment Amount</label>
            <div class="pn-amount-input-wrap">
                <span class="pn-rupee">₹</span>
                <input type="number"
                       id="pn-amount"
                       value="<?= $canOverride ? '' : (int) round($scheduledAmount) ?>"
                       <?= $canOverride ? '' : 'readonly' ?>
                       min="<?= $minPayment ?>"
                       max="<?= $payableBalance ?>"
                       step="1"
                       placeholder="<?= $canOverride ? 'Enter amount' : '' ?>">
            </div>
            <?php if ($canOverride): ?>
                <div class="pn-quick-amounts">
                    <span class="text-muted small me-1" style="font-size:0.72rem;align-self:center;">Quick:</span>
                    <?php
                        // Suggest a few sensible amounts. Show only those <= balance.
                        $suggestions = [25000, 50000, 100000, (int) round($balance / 2), $payableBalance];
                        $suggestions = array_unique(array_filter($suggestions, fn($v) =>
                            $v >= $minPayment && $v <= $payableBalance
                            && ($v >= $payableBalance || ($payableBalance - $v) >= $minimumRemainingBalance)
                        ));
                        sort($suggestions);
                    ?>
                    <?php foreach ($suggestions as $s): ?>
                        <button type="button" class="pn-quick" onclick="document.getElementById('pn-amount').value = <?= $s ?>; pnValidate(); pnSyncPayButtons();"><?= $fmt($s) ?></button>
                    <?php endforeach; ?>
                </div>
                <div class="pn-amount-help">
                    Enter the amount you have paid, between <?= $fmt($minPayment) ?> and <?= $fmt($payableBalance) ?>.
                    Multiple payment-detail submissions are allowed within the 30-day window. A partial payment must leave at least
                    <?= $fmt($minimumRemainingBalance) ?> outstanding; otherwise, submit the balance in full.
                    <?php if ($balance > 0 && $balance < 100): ?>
                        <br><strong>Legacy balance:</strong> this small balance can only be settled in full.
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="pn-amount-help">
                    <?= $agreementWait ? 'This is what is left of the 10% payable before your agreement.'
                        : 'This is the next scheduled instalment under your ' . esc($planLabel) . '. The amount cannot be changed.' ?>
                </div>
            <?php endif; ?>
            <div class="pn-amount-error" id="pn-amount-error"></div>
        </div>
    </div>

    <!-- Mode picker card -->
    <div class="pn-card">
        <div class="pn-card-body">
            <h6 class="mb-1 fw-bold">Payment Channel</h6>
            <p class="text-muted small mb-3">Due payments are submitted for Accounts verification. Online payment gateway is available only when buying units initially.</p>
            <div class="mb-3">
                <label class="form-label small fw-bold" for="pn-payment-channel">Select payment channel</label>
                <select class="form-select form-select-sm" id="pn-payment-channel" required>
                    <option value="" selected disabled>— Select —</option>
                    <option value="Cheque">Cheque</option>
                    <option value="NEFT">NEFT</option>
                    <option value="RTGS">RTGS</option>
                    <option value="IMPS">IMPS</option>
                    <option value="UPI">UPI</option>
                    <option value="Bank Transfer">Bank Transfer</option>
                </select>
            </div>

            <!-- ── Master Terms & Conditions ─────────────────────────────────
                 Applies to every due-payment channel. The user must scroll
                 through the full T&C, then tick the accept box below.
            ──────────────────────────────────────────────────────────────── -->

            <!-- Loud instruction banner -->
            <div class="pn-tc-instruction" id="pn-tc-instruction">
                <div class="pn-tc-instruction-icon">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <div class="pn-tc-instruction-text">
                    <strong>Action required:</strong> Please read the Terms &amp; Conditions below.
                    You must <strong>scroll all the way to the bottom</strong> before you can accept and submit your payment details.
                </div>
            </div>

            <!-- Scroll progress bar -->
            <div class="pn-tc-progress-wrap">
                <div class="pn-tc-progress-bar" id="pn-tc-progress"></div>
                <div class="pn-tc-progress-label" id="pn-tc-progress-label">0% read</div>
            </div>

            <div class="tc-scroll-wrap" id="pn-tc-scroll">
                <ol style="padding-left:18px;margin-bottom:0;">
                    <li class="mb-1">The amount entered above is the amount you have paid through the selected payment channel.</li>
                    <li class="mb-1">Your pending balance is updated after our Accounts team verifies the submitted payment details. Once the balance reaches zero, the purchase is marked as fully paid.</li>
                    <li class="mb-1"><strong>Payment proof:</strong> choose the channel used, upload the payment receipt, and provide the UTR, cheque, or transaction reference. Our accounts team will verify and credit your balance within 1–2 working days.</li>
                    <li class="mb-1"><strong>TDS:</strong> TDS @ 1% of the total payable across the plan is paid separately by you as a self-assessment — it is NOT deducted from this payment.</li>
                    <li class="mb-1"><strong>Late payment:</strong> Penalties under your chosen plan continue to apply if the total balance is not cleared within the plan window.</li>
                    <li class="mb-0">Refunds, if applicable, follow company refund policy.</li>
                </ol>
                <div class="pn-tc-bottom-marker">
                    <i class="fas fa-check-circle me-1"></i>You've reached the end of the Terms &amp; Conditions.
                </div>
            </div>

            <!-- Master accept checkbox -->
            <div class="pn-tc-accept-row pn-tc-locked" id="pn-tc-accept-row">
                <label class="pn-tc-accept-label" for="pn-tc-check">
                    <input class="form-check-input pn-tc-checkbox" type="checkbox" id="pn-tc-check" disabled>
                    <span class="pn-tc-accept-text">
                        <i class="fas fa-lock pn-tc-state-icon"></i>
                        <span class="pn-tc-state-msg">Scroll the Terms above to unlock</span>
                    </span>
                </label>
            </div>

            <div class="pn-mode-panel active" id="pn-panel-manual">
                <div class="pn-bank-detail">
                    <div class="mb-1"><strong>Bank:</strong> Kotak Mahindra Bank</div>
                    <div class="mb-1"><strong>A/C Name:</strong> Grand Sapphire Infratech Pvt Ltd</div>
                    <div class="mb-1"><strong>A/C No.:</strong> 1244300011</div>
                    <div class="mb-1"><strong>IFSC:</strong> KKBK0000299</div>
                    <div class="mb-0"><strong>Branch:</strong> Jaipur</div>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-bold">UTR / Cheque / Transaction Reference</label>
                    <input type="text" class="form-control form-control-sm" id="pn-manual-txn" placeholder="Enter your payment reference">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Upload Payment Receipt</label>
                    <input type="file" class="form-control form-control-sm" id="pn-manual-receipt" accept="image/*,.pdf">
                    <div class="form-text small">JPG / PNG / PDF · max 5 MB</div>
                </div>
                <button type="button" class="pn-pay-btn" id="pn-pay-manual" onclick="pnSubmitManual();" disabled>
                    <i class="fas fa-upload me-1"></i>Submit Payment Details
                </button>
                <div class="pn-gate-hint" id="pn-gate-hint-manual"></div>
            </div>
        </div>
    </div>
</div>

<script>
"use strict";

const PN_SALE_ID  = <?= json_encode($saleId) ?>;
const PN_BALANCE  = <?= $payableBalance ?>;
const PN_MIN_AMT  = <?= (int) $minPayment ?>;
const PN_MIN_REMAINING = <?= (int) $minimumRemainingBalance ?>;
const PN_CAN_OVERRIDE = <?= $canOverride ? 'true' : 'false' ?>;
const PN_FIXED_AMOUNT = <?= (int) round($scheduledAmount) ?>;
const PN_CSRF_NAME  = '<?= csrf_token() ?>';
// `let`, not `const` — this value is reassigned each time CodeIgniter
// rotates the CSRF token after a POST (every topup-initiate and
// topup-callback response includes a fresh csrf_hash). Declaring this
// as `const` would silently/loudly throw on reassignment, leaving the
// stale token in place — which is exactly what was causing the
// "Payment verification failed (HTTP 403)" error after a successful
// gateway payment.
let   PN_CSRF_HASH  = '<?= csrf_hash() ?>';
const PN_USER_NAME  = <?= json_encode(trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''))) ?>;
const PN_USER_EMAIL = <?= json_encode($user['email'] ?? '') ?>;
const PN_USER_PHONE = <?= json_encode($user['mobile'] ?? '') ?>;

// One-time idempotency key for this instalment attempt. payments.request_token
// is UNIQUE, so a resubmit — refresh, back-button, second tab, double-click —
// cannot record the same instalment twice (and cannot earn a second commission
// set on approval). Rotated after each answered attempt, so a deliberate retry
// after an abandoned checkout still works.
let PN_REQUEST_TOKEN = <?= json_encode(bin2hex(random_bytes(16))) ?>;

function pnNewRequestToken() {
    if (window.crypto && window.crypto.randomUUID) {
        return window.crypto.randomUUID().replace(/-/g, '');
    }
    if (window.crypto && window.crypto.getRandomValues) {
        const b = new Uint8Array(16);
        window.crypto.getRandomValues(b);
        return Array.from(b, x => x.toString(16).padStart(2, '0')).join('');
    }
    return 'f' + Date.now().toString(16) + Math.random().toString(16).slice(2, 14);
}

// A 'duplicate' verdict means the token was consumed by the request that won.
// Rotating on that would let the next click open a second parallel instalment.
function pnRotateToken(result) {
    if (result && result.result === 'duplicate') return;
    PN_REQUEST_TOKEN = pnNewRequestToken();
}

// Ask the server for a currently-valid CSRF token.
//
// CodeIgniter rotates the hash on every accepted POST, so a reply we never
// managed to read leaves this page holding a spent one — and every later
// click dies with "The action you requested is not allowed" until reload.
async function pnRefreshCsrfFromServer() {
    try {
        const r = await fetch('<?= site_url('payments/csrf-token') ?>', {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
            cache: 'no-store',
        });
        const j = await r.json();
        if (j && j.csrf_hash) { PN_CSRF_HASH = j.csrf_hash; return true; }
    } catch { /* fall through */ }
    return false;
}

// Read a JSON reply, keeping the CSRF token in step, and turn a rejected
// token into a message the member can act on rather than a parse error shown
// as "Could not start payment: Unexpected token <".
async function pnReadJson(r) {
    let body = null;
    try { body = await r.json(); } catch { /* not JSON — handled below */ }

    if (body) {
        if (body.csrf_hash) PN_CSRF_HASH = body.csrf_hash;
        else if (body.csrf && body.csrf.csrf_hash) PN_CSRF_HASH = body.csrf.csrf_hash;
        return body;
    }

    await pnRefreshCsrfFromServer();
    return {
        success: false,
        result:  (r.status === 403 || r.status === 419) ? 'csrf_expired' : 'bad_response',
        message: (r.status === 403 || r.status === 419)
            ? 'Your session security token had expired. It has been refreshed — please try again.'
            : 'The server returned an unexpected response. Please try again.',
    };
}

let pnTcScrolled   = false;
let pnLastSmallRemainderToast = null;

function pnShowToast(message) {
    let toast = document.getElementById('pn-toast');
    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'pn-toast';
        toast.className = 'pn-toast';
        toast.setAttribute('role', 'alert');
        document.body.appendChild(toast);
    }
    toast.textContent = message;
    toast.classList.add('is-visible');
    clearTimeout(pnShowToast.timer);
    pnShowToast.timer = setTimeout(() => toast.classList.remove('is-visible'), 6000);
}

// Module-level flag set when T&C has been scrolled to the bottom.
let pnTcUnlocked   = false;

// Recompute the due-payment submit state and surface a clear explanation
// when the Terms or amount are not ready.
function pnSyncPayButtons() {
    const cb      = document.getElementById('pn-tc-check');
    const btn     = document.getElementById('pn-pay-manual');
    const channel = document.getElementById('pn-payment-channel');
    if (!cb) return;

    const tcOk      = cb.checked;
    const amountOk  = pnValidate();
    const channelOk = !!(channel && channel.value);
    const ok        = tcOk && amountOk && channelOk;

    if (btn) btn.disabled = !ok;

    // Hint priority: T&C scroll > T&C tick > amount
    let hintMsg = '';
    if (!pnTcUnlocked) {
        hintMsg = '<i class="fas fa-arrow-up"></i>Scroll the Terms &amp; Conditions above to the bottom first.';
    } else if (!tcOk) {
        hintMsg = '<i class="fas fa-arrow-up"></i>Tick the "I accept the Terms &amp; Conditions" checkbox above.';
    } else if (!channelOk) {
        hintMsg = '<i class="fas fa-arrow-up"></i>Select the payment channel used for this due payment.';
    } else if (!amountOk) {
        if (PN_CAN_OVERRIDE) {
            hintMsg = '<i class="fas fa-arrow-up"></i>Enter the payment amount you are submitting above (between &#8377;'
                + PN_MIN_AMT.toLocaleString('en-IN') + ' and &#8377;'
                + PN_BALANCE.toLocaleString('en-IN') + ').';
        } else {
            hintMsg = '<i class="fas fa-exclamation-circle"></i>The scheduled instalment amount is required.';
        }
    }

    const el = document.getElementById('pn-gate-hint-manual');
    if (el) {
        el.classList.remove('is-shown');
        el.innerHTML = '';
    }
    if (hintMsg) {
        if (el) { el.innerHTML = hintMsg; el.classList.add('is-shown'); }
    }
}

function pnValidate() {
    const inp = document.getElementById('pn-amount');
    const err = document.getElementById('pn-amount-error');
    const v   = parseInt(inp.value, 10);

    if (!PN_CAN_OVERRIDE) {
        // Fixed amount — already populated and read-only. Always valid.
        err.style.display = 'none';
        return true;
    }
    if (!v || isNaN(v) || v < PN_MIN_AMT) {
        err.textContent = 'Minimum payment is ₹' + PN_MIN_AMT.toLocaleString('en-IN') + '.';
        err.style.display = 'block';
        return false;
    }
    if (v > PN_BALANCE) {
        err.textContent = 'Cannot exceed balance of ₹' + PN_BALANCE.toLocaleString('en-IN') + '.';
        err.style.display = 'block';
        return false;
    }
    const remaining = PN_BALANCE - v;
    if (remaining > 0 && remaining < PN_MIN_REMAINING) {
        const maxPartial = PN_BALANCE - PN_MIN_REMAINING;
        err.textContent = 'This amount would leave ₹' + remaining.toLocaleString('en-IN')
            + '. Pay the full balance' + (maxPartial >= PN_MIN_AMT
                ? ', or enter ₹' + maxPartial.toLocaleString('en-IN') + ' or less.'
                : '.');
        err.style.display = 'block';
        return false;
    }
    err.style.display = 'none';
    return true;
}

// Wire master T&C scroll-to-bottom + checkbox. The single T&C above the
// mode panels gates ALL three pay buttons (gateway / bank / upi).
function pnWireScrollTc() {
    const box       = document.getElementById('pn-tc-scroll');
    const cb        = document.getElementById('pn-tc-check');
    const instr     = document.getElementById('pn-tc-instruction');
    const progBar   = document.getElementById('pn-tc-progress');
    const progLabel = document.getElementById('pn-tc-progress-label');
    const acceptRow = document.getElementById('pn-tc-accept-row');
    const stateMsg  = document.querySelector('#pn-tc-accept-row .pn-tc-state-msg');
    const stateIcon = document.querySelector('#pn-tc-accept-row .pn-tc-state-icon');
    if (!box || !cb) return;

    const update = () => {
        // Compute scroll percentage (0–100). Short-content edge case is
        // treated as already fully read.
        let pct;
        if (box.scrollHeight <= box.clientHeight + 2) {
            pct = 100;
        } else {
            const reached = box.scrollTop + box.clientHeight;
            pct = Math.min(100, Math.round((reached / box.scrollHeight) * 100));
        }

        if (progBar)   progBar.style.width = pct + '%';
        if (progLabel) progLabel.textContent = pct + '% read';

        const reachedBottom = pct >= 99;
        if (reachedBottom && !pnTcUnlocked) {
            pnTcUnlocked = true;
            cb.disabled = false;

            if (instr) {
                instr.classList.add('is-done');
                const text = instr.querySelector('.pn-tc-instruction-text');
                if (text) {
                    text.innerHTML = '<strong>Great — you\'ve read the Terms &amp; Conditions.</strong> Now tick the box below to enable your chosen payment method.';
                }
            }

            if (acceptRow) {
                acceptRow.classList.remove('pn-tc-locked');
                acceptRow.classList.add('pn-tc-unlocked');
            }
            if (stateMsg)  stateMsg.textContent = 'I accept the Terms & Conditions';
            if (stateIcon) {
                stateIcon.classList.remove('fa-lock');
                stateIcon.classList.add('fa-unlock-alt');
            }
            if (progBar) progBar.classList.add('is-full');

            // Update the hint message to now say "tick the box"
            pnSyncPayButtons();
        }
    };

    box.addEventListener('scroll', update);

    // Listen to BOTH change and click on the checkbox — some browsers
    // (especially mobile, and with appearance:none styling) can fire one
    // but not the other depending on click target inside the label.
    cb.addEventListener('change', pnSyncPayButtons);
    cb.addEventListener('click',  pnSyncPayButtons);

    // Wire the amount input — listen to a wide net of events so any
    // change (typed, pasted, quick-button clicked, autofilled) triggers
    // a button re-sync. The `input` event covers most cases, but we add
    // change/keyup/blur as belt-and-braces because some browsers don't
    // fire 'input' on programmatic value changes.
    const amountInp = document.getElementById('pn-amount');
    if (amountInp) {
        ['input', 'change', 'keyup', 'blur', 'paste'].forEach(evt => {
            amountInp.addEventListener(evt, () => {
                pnValidate();
                const entered = parseInt(amountInp.value, 10);
                const remaining = PN_BALANCE - entered;
                if (PN_CAN_OVERRIDE && remaining > 0 && remaining < PN_MIN_REMAINING) {
                    if (pnLastSmallRemainderToast !== entered) {
                        const maxPartial = PN_BALANCE - PN_MIN_REMAINING;
                        pnShowToast('This would leave ₹' + remaining.toLocaleString('en-IN')
                            + ' outstanding. Pay the full balance' + (maxPartial >= PN_MIN_AMT
                                ? ', or enter ₹' + maxPartial.toLocaleString('en-IN') + ' or less.'
                                : '.'));
                        pnLastSmallRemainderToast = entered;
                    }
                } else {
                    pnLastSmallRemainderToast = null;
                }
                pnSyncPayButtons();
            });
        });
    }

    const channel = document.getElementById('pn-payment-channel');
    if (channel) channel.addEventListener('change', pnSyncPayButtons);

    // Belt-and-braces safety net: a single watchdog that polls BOTH the
    // checkbox state and the amount input value every 250 ms. If either
    // has changed since the last poll, re-run pnSyncPayButtons. This
    // catches any pathological case where an event listener silently
    // failed to fire (browser extensions, accessibility tools, programmatic
    // changes that didn't dispatch events, etc.).
    let lastChecked = cb.checked;
    let lastAmount  = amountInp ? amountInp.value : '';
    const pollId = setInterval(() => {
        const nowChecked = cb.checked;
        const nowAmount  = amountInp ? amountInp.value : '';
        if (nowChecked !== lastChecked || nowAmount !== lastAmount) {
            lastChecked = nowChecked;
            lastAmount  = nowAmount;
            pnSyncPayButtons();
        }
    }, 250);
    // Polling stays alive for the session — cheap (one timer, one
    // comparison per tick). Stopping it earlier risks missing edge cases.

    // Initial paint — also seeds the hint message
    setTimeout(() => { update(); pnSyncPayButtons(); }, 100);
}

async function pnPayGateway() {
    if (!pnValidate()) return;
    const amount = PN_CAN_OVERRIDE ? parseInt(document.getElementById('pn-amount').value, 10) : PN_FIXED_AMOUNT;

    // ── Per-transaction ceiling, checked before we send the member to the
    // gateway. Razorpay refuses one order above the cap; unchecked, that came
    // back as a rejection with nothing the member could do about it. The two
    // cases need different advice: an amount they chose can be lowered, a
    // fixed scheduled instalment cannot and has to go via bank/UPI.
    if (amount > PN_MAX_ONLINE) {
        const cap = '₹' + PN_MAX_ONLINE.toLocaleString('en-IN');
        alert(PN_CAN_OVERRIDE
            ? 'Online payments are limited to ' + cap + ' per transaction.\n\n'
              + 'Please enter ' + cap + ' or less and pay the rest in a further instalment, '
              + 'or use Bank Transfer to clear it in one go.'
            : 'This instalment is ₹' + amount.toLocaleString('en-IN') + ', which is above the '
              + cap + ' limit for a single online payment.\n\n'
              + 'Please use the Bank Transfer or UPI option for it.');
        if (PN_CAN_OVERRIDE) {
            const inp = document.getElementById('pn-amount');
            if (inp) { inp.value = Math.min(PN_MAX_ONLINE, PN_BALANCE); inp.focus(); pnValidate(); pnSyncPayButtons(); }
        }
        return;
    }

    const btn = document.getElementById('pn-pay-gateway');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Preparing payment…';

    const fd = new FormData();
    fd.append('sale_id', PN_SALE_ID);
    fd.append('amount',  amount);
    fd.append('request_token', PN_REQUEST_TOKEN);
    fd.append(PN_CSRF_NAME, PN_CSRF_HASH);

    try {
        //const r = await fetch('<?= site_url('payments/topup-initiate') ?>', { method: 'POST', body: fd });
        const r = await fetch('<?= site_url('payments/topup-initiate') ?>', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: fd
        });
        // Reads the reply and rotates the CSRF token from it EARLY, so any
        // follow-up POST (the topup-callback below) sends a fresh hash.
        // CodeIgniter rotates the token after every POST; missing the new hash
        // here got the callback a 403 and left the row Pending forever — the
        // bug behind the stuck rows. pnReadJson also handles the reply that is
        // not JSON at all, which used to surface as a raw parse error.
        const j = await pnReadJson(r);
        pnRotateToken(j);
        if (!j.success) {
            alert(j.message || 'Failed to initiate payment');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-lock me-1"></i>Pay Now via Razorpay';
            return;
        }

        const options = {
            key:         j.key_id,
            amount:      j.amount,          // in paise
            currency:    'INR',
            name:        'Nivara Grand',
            description: 'Top-up payment for Sale ' + PN_SALE_ID,
            order_id:    j.order_id,
            prefill: {
                name:    PN_USER_NAME,
                email:   PN_USER_EMAIL,
                contact: PN_USER_PHONE,
            },
            theme: { color: '#304FFE' },
            handler: async function (response) {
                // Send back to server for HMAC verification
                const vfd = new FormData();
                vfd.append('razorpay_order_id',   response.razorpay_order_id);
                vfd.append('razorpay_payment_id', response.razorpay_payment_id);
                vfd.append('razorpay_signature',  response.razorpay_signature);
                vfd.append('sale_id', PN_SALE_ID);
                vfd.append(PN_CSRF_NAME, PN_CSRF_HASH);

                try {
                    const vr = await fetch('<?= site_url('payments/topup-callback') ?>', {
                        method: 'POST',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        credentials: 'same-origin',
                        body: vfd,
                    });

                    // Distinguish HTTP status before trying to parse JSON.
                    // A 403 (CSRF / auth) or 500 returns an HTML error page,
                    // which .json() would silently throw on — making it look
                    // like the payment "succeeded" while the row stayed
                    // Pending. Surface the real status so we can diagnose.
                    if (!vr.ok) {
                        console.error('[topup-callback] HTTP', vr.status, await vr.text());
                        alert('Payment verification failed (HTTP ' + vr.status + '). Your payment may have succeeded — please contact support with payment ID: ' + response.razorpay_payment_id);
                        btn.disabled = false;
                        btn.innerHTML = '<i class="fas fa-lock me-1"></i>Pay Now via Razorpay';
                        return;
                    }

                    let vj;
                    try { vj = await vr.json(); }
                    catch (jsonErr) {
                        console.error('[topup-callback] JSON parse failed:', jsonErr);
                        alert('Payment verification returned an unexpected response. Your payment may have succeeded — please contact support with payment ID: ' + response.razorpay_payment_id);
                        btn.disabled = false;
                        btn.innerHTML = '<i class="fas fa-lock me-1"></i>Pay Now via Razorpay';
                        return;
                    }

                    // Rotate CSRF in case the user clicks Pay again
                    if (vj && vj.csrf_hash) PN_CSRF_HASH = vj.csrf_hash;

                    if (vj.success && vj.redirect) {
                        window.location.href = vj.redirect;
                    } else {
                        alert(vj.message || 'Payment verification failed.');
                        btn.disabled = false;
                        btn.innerHTML = '<i class="fas fa-lock me-1"></i>Pay Now via Razorpay';
                    }
                } catch (netErr) {
                    console.error('[topup-callback] network error:', netErr);
                    alert('Could not reach the server to verify payment. Your payment may have succeeded — please contact support with payment ID: ' + response.razorpay_payment_id);
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-lock me-1"></i>Pay Now via Razorpay';
                }
            },
            modal: {
                ondismiss: function () {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-lock me-1"></i>Pay Now via Razorpay';
                }
            }
        };

        const rzp = new Razorpay(options);
        rzp.open();
    } catch (e) {
        alert('Could not start payment: ' + (e.message || e));
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-lock me-1"></i>Pay Now via Razorpay';
    }
}

async function pnSubmitManual() {
    if (!pnValidate()) return;
    const amount = PN_CAN_OVERRIDE ? parseInt(document.getElementById('pn-amount').value, 10) : PN_FIXED_AMOUNT;
    const method   = document.getElementById('pn-payment-channel').value;
    const txn      = document.getElementById('pn-manual-txn').value.trim();
    const fileEl   = document.getElementById('pn-manual-receipt');
    const btn      = document.getElementById('pn-pay-manual');

    if (!method) { alert('Please select the payment channel.'); return; }
    if (!txn) { alert('Please enter the payment reference.'); return; }
    if (!fileEl.files.length) { alert('Please upload the payment receipt.'); return; }

    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Submitting…';

    const fd = new FormData();
    fd.append('sale_id',        PN_SALE_ID);
    fd.append('amount',         amount);
    fd.append('payment_method', method);
    fd.append('transaction_id', txn);
    fd.append('payment_pic',    fileEl.files[0]);
    fd.append('request_token',  PN_REQUEST_TOKEN);
    fd.append(PN_CSRF_NAME, PN_CSRF_HASH);

    try {
        const r = await fetch('<?= site_url('payments/topup-manual') ?>', {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
            body: fd
        });
        // Reads the reply, keeps the CSRF token in step, and turns a rejected
        // token into "please try again" with a WORKING token behind it —
        // previously this threw, and every retry threw again because the dead
        // token was never replaced.
        const j = await pnReadJson(r);
        pnRotateToken(j);
        if (j.success && j.redirect) {
            window.location.href = j.redirect;
        } else {
            alert(j.message || 'Submission failed.');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-upload me-1"></i>Submit Payment Details';
        }
    } catch (e) {
        alert('Submission failed: ' + (e.message || e));
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-upload me-1"></i>Submit Payment Details';
    }
}

document.addEventListener('DOMContentLoaded', () => {
    pnWireScrollTc();
    pnValidate();
});
</script>
</body>
</html>
