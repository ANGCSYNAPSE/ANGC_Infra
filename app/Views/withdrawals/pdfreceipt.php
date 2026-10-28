<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #222; padding: 18px 22px; line-height: 1.4; }
        .invoice-wrap { border: 2px solid #1a3a6b; }
        /* ── Header ── */
        .header-top { display: table; width: 100%; border-bottom: 1px solid #1a3a6b; }
        .header-left { display: table-cell; width: 62%; padding: 10px 12px; vertical-align: top; border-right: 1px solid #1a3a6b; }
        .header-right { display: table-cell; width: 38%; padding: 10px 12px; vertical-align: top; text-align: right; }
        .raised-lbl { font-size: 8px; font-weight: bold; color: #888; text-transform: uppercase; letter-spacing: 0.8px; margin-bottom: 3px; }
        .user-name-big { font-size: 15px; font-weight: bold; color: #1a3a6b; margin-bottom: 3px; }
        .hd { font-size: 9.5px; margin-top: 3px; color: #333; }
        .hd strong { color: #111; }
        /* ── Invoice title ── */
        .invoice-title { text-align: center; padding: 5px; font-size: 14px; font-weight: bold; letter-spacing: 3px; border-bottom: 1px solid #1a3a6b; background: #eef2f8; color: #1a3a6b; }
        /* ── Meta / Billed To ── */
        .meta-table { width: 100%; border-collapse: collapse; }
        .meta-table td { border: 1px solid #1a3a6b; padding: 5px 8px; font-size: 10px; vertical-align: top; }
        .meta-lbl { font-weight: bold; background: #eef2f8; color: #1a3a6b; white-space: nowrap; }
        /* ── Main income table ── */
        .section-hdr { font-size: 9px; font-weight: bold; color: #fff; background: #1a3a6b; padding: 3px 7px; border: 1px solid #1a3a6b; border-bottom: none; text-transform: uppercase; letter-spacing: 0.5px; }
        .main-table { width: 100%; border-collapse: collapse; }
        .main-table th { background: #1a3a6b; color: #fff; border: 1px solid #aab; padding: 5px 4px; font-size: 9px; text-align: center; font-weight: bold; line-height: 1.3; }
        .main-table td { border: 1px solid #aab; padding: 4px 5px; font-size: 9.5px; vertical-align: middle; }
        .main-table tr:nth-child(even) td { background: #f5f7fc; }
        .tc { text-align: center; }
        .tr { text-align: right; }
        /* ── Totals ── */
        .totals-table { width: 50%; border-collapse: collapse; margin-left: auto; }
        .totals-table td { border: 1px solid #aab; padding: 4px 8px; font-size: 10px; }
        .totals-table td.lbl { font-weight: bold; background: #eef2f8; color: #1a3a6b; width: 65%; }
        .totals-table td.amt { text-align: right; }
        .totals-table tr.grand td { font-size: 11px; font-weight: bold; background: #1a3a6b; color: #fff; }
        /* ── Bank details ── */
        .bank-table { width: 100%; border-collapse: collapse; }
        .bank-table td { border: 1px solid #aab; padding: 4px 8px; font-size: 9.5px; }
        .bank-lbl { font-weight: bold; background: #eef2f8; color: #1a3a6b; width: 18%; white-space: nowrap; }
        /* ── Footer ── */
        .footer-table { width: 100%; border-collapse: collapse; }
        .footer-table td { padding: 8px 12px; font-size: 9px; vertical-align: top; border-top: 1px solid #aab; }
        .footer-left  { width: 62%; border-right: 1px solid #aab; }
        .footer-right { width: 38%; text-align: center; }
        .sig-block { font-weight: bold; font-size: 10px; margin-top: 30px; color: #1a3a6b; }
    </style>
</head>
<body>
<?php
    $invoiceNo   = $invoiceNumber ?? ('WTH-' . str_pad($withdrawal['id'], 6, '0', STR_PAD_LEFT));
    $invoiceDate = date('d.m.Y', strtotime($withdrawal['serviced_at'] ?? $withdrawal['requested_at']));
    $userName    = esc($withdrawal['first_name'] . ' ' . $withdrawal['last_name']);
    $userEmail   = esc($withdrawal['email']);

    // Use aliased columns (user_mobile, user_pancard, etc.) to avoid collision with withdrawals.*
    $userMobile  = esc($withdrawal['user_mobile']  ?? $withdrawal['mobile']  ?? 'N/A');
    $userPan     = esc($withdrawal['user_pancard'] ?? $withdrawal['pancard'] ?? 'N/A');
    $userRefCode = esc($withdrawal['ref_code'] ?? '');
    $addrParts   = array_filter([
        esc($withdrawal['user_address'] ?? $withdrawal['address'] ?? ''),
        esc($withdrawal['user_city']    ?? $withdrawal['city']    ?? ''),
        esc($withdrawal['user_state']   ?? $withdrawal['state']   ?? ''),
        !empty($withdrawal['user_pincode'] ?? $withdrawal['pincode'] ?? '')
            ? 'PIN: ' . ($withdrawal['user_pincode'] ?? $withdrawal['pincode'])
            : ''
    ]);
    $userAddr = implode(', ', $addrParts);

    // Financials — from CommissionTaxService (GST-inclusive back-calc for
    // GST-registered companies; TDS from the settings-menu tds_payable for all).
    $grossAmt  = (float)($withdrawal['amount_requested'] ?? 0);
    $creditAdj = (float)($withdrawal['adjusted_against_creditnote'] ?? 0);
    $tax       = $tax ?? [];
    $isGstInv  = !empty($tax['is_company_gst']);
    $taxable   = (float)($tax['taxable']     ?? ($grossAmt - $creditAdj));
    $tdsAmt    = (float)($tax['tds_amount']  ?? 0);
    $netAmt    = (float)($tax['net_payable'] ?? ($grossAmt - $creditAdj));
    $tdsRate   = (float)($tax['tds_rate']    ?? 0);
    $tdsSection= (string)($tax['tds_section'] ?? '194H');
    $gstRate   = (float)($tax['gst_rate']    ?? 0);
    $gstLegal  = $tax['legal_name'] ?? null;
    $gstin     = $tax['gstin'] ?? null;
    $halfGst   = $gstRate / 2;
?>

<?php if (function_exists('gs_pdf_watermark_html')) { echo gs_pdf_watermark_html(0.06); } ?>

<div class="invoice-wrap">

<!-- ══════════════════════════════════════ HEADER ══ -->
<div class="header-top">
    <div class="header-left">
        <div class="raised-lbl">Invoice Raised By</div>
        <div class="user-name-big"><?= ($isGstInv && $gstLegal) ? esc($gstLegal) : $userName ?></div>
        <?php if($isGstInv && $gstLegal): ?><div class="hd" style="color:#555;">Authorised Signatory: <?= $userName ?></div><?php endif; ?>
        <?php if($userAddr): ?><div class="hd"><?= $userAddr ?></div><?php endif; ?>
        <div class="hd"><strong>Mobile:</strong> <?= $userMobile ?> &nbsp;&nbsp; <strong>Email:</strong> <?= $userEmail ?></div>
        <div class="hd"><strong>PAN No.:</strong> <?= $userPan ?> &nbsp;&nbsp; <strong>User ID:</strong> <?= $userRefCode ?></div>
        <?php if($isGstInv && $gstin): ?><div class="hd"><strong>GSTIN:</strong> <?= esc($gstin) ?></div><?php endif; ?>
    </div>
    <div class="header-right">
        <div style="font-size:9px; color:#888; margin-bottom:6px;">Invoice Details</div>
        <div class="hd"><strong>Invoice No:</strong> <?= esc($invoiceNo) ?></div>
        <div class="hd"><strong>Status:</strong> <span style="color:#198754; font-weight:bold;"><?= strtoupper(esc($withdrawal['status'])) ?></span></div>
    </div>
</div>

<!-- ════════════════════════════════ INVOICE TITLE ══ -->
<div class="invoice-title">INVOICE</div>

<!-- ════════════════════════════════ BILLED TO ══ -->
<table class="meta-table">
    <tr>
        <td class="meta-lbl" style="width:11%;">Billed To</td>
        <td style="width:52%;"><strong>ANGC Infra</strong></td>
        <td class="meta-lbl" style="width:10%; text-align:center;">Bill No.</td>
        <td style="width:27%;"><strong><?= esc($invoiceNo) ?></strong></td>
    </tr>
    <tr>
        <td class="meta-lbl">Address</td>
        <td style="font-size:9px; line-height:1.6;">
            Plot No. 70, 1st Floor, Udyog Vihar Phase - 6, Sector &ndash; 37,<br>
            Near Hero Honda Chowk, Gurugram &ndash; 122004, Haryana, India
        </td>
        <td class="meta-lbl" style="text-align:center;">Date</td>
        <td><strong><?= $invoiceDate ?></strong></td>
    </tr>
</table>

<!-- ════ SEPARATOR LINE ════ -->
<div style="border-top: 3px solid #1a3a6b; margin: 0;"></div>

<!-- ════════════════════════════ INCOME RECORDS ══ -->
<div class="section-hdr">Commission / Income Records</div>
<table class="main-table">
    <thead>
        <tr>
            <th style="width:4%;">Sr.<br>No.</th>
            <th style="width:10%;">Sale<br>Date</th>
            <th style="width:24%;">Name (Buyer)<br><span style="font-weight:normal; font-size:8px;">User ID / Ref Code</span></th>
            <th style="width:11%;">Sale ID</th>
            <th style="width:9%;">Plan<br><span style="font-weight:normal; font-size:8px;">(&#8377;/unit)</span></th>
            <th style="width:6%;">Units<br>Sold</th>
            <th style="width:13%; text-align:right;">Amount<br>Billed (&#8377;)</th>
            <th style="width:7%;">Com.<br>%</th>
            <th style="width:16%; text-align:right;">Commission<br>Receivable (&#8377;)</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($incomes)): $i = 1; ?>
            <?php foreach ($incomes as $inc):
                $soldUnits = (int)($inc['sold_units'] ?? 0);
                $amtBilled = (float)($inc['amount_billed'] ?? 0);
                $incomeAmt = (float)($inc['income_amount'] ?? 0);
                $planLabel = ($soldUnits > 0) ? inr_number($amtBilled / $soldUnits, 0) : 'Broker Reg.';
                $unitLabel = ($soldUnits > 0) ? $soldUnits : '&mdash;';
                $commPct   = ($amtBilled > 0) ? round(($incomeAmt / $amtBilled) * 100, 2) : 0;
            ?>
            <tr>
                <td class="tc"><?= $i++ ?></td>
                <td class="tc"><?= date('d-M-y', strtotime($inc['created_at'])) ?></td>
                <td>
                    <?php if (!empty($inc['gen_first_name'])): ?>
                        <strong><?= esc($inc['gen_first_name'] . ' ' . $inc['gen_last_name']) ?></strong>
                        <?php if (!empty($inc['gen_ref_code'])): ?>
                            <br><span style="font-size:8px; color:#666;"><?= esc($inc['gen_ref_code']) ?></span>
                        <?php endif; ?>
                    <?php else: ?>
                        &mdash;
                    <?php endif; ?>
                </td>
                <td class="tc" style="font-size:8.5px;"><?= !empty($inc['payment_id']) ? esc($inc['payment_id']) : '&mdash;' ?></td>
                <td class="tc"><?= $planLabel ?></td>
                <td class="tc"><?= $unitLabel ?></td>
                <td class="tr"><?= ($amtBilled > 0) ? inr_number($amtBilled) : '&mdash;' ?></td>
                <td class="tc"><?= ($commPct > 0) ? $commPct . '%' : '&mdash;' ?></td>
                <td class="tr"><strong>&#8377; <?= inr_number($incomeAmt) ?></strong></td>
            </tr>
            <?php endforeach; ?>
            <?php for ($r = $i; $r <= max($i, 4); $r++): ?>
            <tr><td>&nbsp;</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
            <?php endfor; ?>
        <?php else: ?>
            <?php for ($r = 1; $r <= 4; $r++): ?>
            <tr><td class="tc"><?= $r ?></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
            <?php endfor; ?>
        <?php endif; ?>
    </tbody>
</table>

<!-- ════════════════════════════════════ TOTALS ══ -->
<table class="totals-table">
    <tr>
        <td class="lbl">Total Commission Receivable</td>
        <td class="amt">&#8377; <?= inr_number($grossAmt) ?></td>
    </tr>
    <?php if ($creditAdj > 0): ?>
    <tr>
        <td class="lbl">Less: Credit Note Adjustment</td>
        <td class="amt" style="color:#dc3545;">- &#8377; <?= inr_number($creditAdj) ?></td>
    </tr>
    <?php endif; ?>
    <?php if ($isGstInv): ?>
        <tr>
            <td class="lbl">Taxable Value (excl. GST)</td>
            <td class="amt">&#8377; <?= inr_number($taxable) ?></td>
        </tr>
        <?php if (($tax['place_of_supply'] ?? 'intra') === 'intra'): ?>
            <tr>
                <td class="lbl">Add: CGST @ <?= rtrim(rtrim(number_format($halfGst, 2), '0'), '.') ?>%</td>
                <td class="amt">&#8377; <?= inr_number((float)($tax['cgst'] ?? 0)) ?></td>
            </tr>
            <tr>
                <td class="lbl">Add: SGST @ <?= rtrim(rtrim(number_format($halfGst, 2), '0'), '.') ?>%</td>
                <td class="amt">&#8377; <?= inr_number((float)($tax['sgst'] ?? 0)) ?></td>
            </tr>
        <?php else: ?>
            <tr>
                <td class="lbl">Add: IGST @ <?= rtrim(rtrim(number_format($gstRate, 2), '0'), '.') ?>%</td>
                <td class="amt">&#8377; <?= inr_number((float)($tax['igst'] ?? 0)) ?></td>
            </tr>
        <?php endif; ?>
    <?php endif; ?>
    <tr>
        <td class="lbl">Less: TDS @ <?= rtrim(rtrim(number_format($tdsRate, 2), '0'), '.') ?>% <span style="color:#888;">(u/s <?= esc($tdsSection) ?><?= $isGstInv ? ', on taxable value' : '' ?>)</span></td>
        <td class="amt" style="color:#dc3545;">- &#8377; <?= inr_number($tdsAmt) ?></td>
    </tr>
    <tr class="grand">
        <td class="lbl">Net Amount Receivable</td>
        <td class="amt">&#8377; <?= inr_number($netAmt) ?></td>
    </tr>
</table>
<?php if ($isGstInv): ?>
    <div style="font-size:8.5px; color:#666; margin-top:4px;">
        Commission is GST-inclusive; GST shown separately for input-tax-credit. Place of supply:
        <?= ($tax['place_of_supply'] ?? 'intra') === 'intra' ? 'intra-state (CGST + SGST)' : 'inter-state (IGST)' ?>.
    </div>
<?php endif; ?>

<!-- ════════════════════════════ BANK / PAYMENT DETAILS ══ -->
<table class="bank-table">
    <tr>
        <td class="bank-lbl">Payment Method</td>
        <td style="width:32%;"><?= esc($withdrawal['payment_method'] ?? 'N/A') ?></td>
        <td class="bank-lbl" style="width:18%;">Transaction ID / UTR</td>
        <td style="width:32%;"><strong><?= esc($withdrawal['transaction_id'] ?? 'N/A') ?></strong></td>
    </tr>
    <tr>
        <td class="bank-lbl">Bank Name</td>
        <td><?= esc($withdrawal['bankname'] ?? ($bankName ?? 'N/A')) ?></td>
        <td class="bank-lbl">Account No.</td>
        <td><?= esc($withdrawal['bankaccount'] ?? ($accountNumber ?? 'N/A')) ?></td>
    </tr>
    <?php
        $ifscVal   = $withdrawal['bankifsc']        ?? ($bankIfsc        ?? null);
        $holderVal = $withdrawal['bankaccount_name'] ?? ($accountHolderName ?? $userName);
    ?>
    <?php if (!empty($ifscVal)): ?>
    <tr>
        <td class="bank-lbl">IFSC Code</td>
        <td><?= esc($ifscVal) ?></td>
        <td class="bank-lbl">A/c Holder Name</td>
        <td><?= esc($holderVal) ?></td>
    </tr>
    <?php endif; ?>
</table>

<!-- ════════════════════════════════════ FOOTER ══ -->
<table class="footer-table">
    <tr>
        <td class="footer-left">
            <strong>Cheque / Transfer In Favour of: <?= $userName ?></strong><br><br>
            <span style="color:#444; line-height:1.8;">
                1. This is a computer-generated invoice raised by the user. No physical signature required.<br>
                2. TDS deducted @ <?= rtrim(rtrim(number_format($tdsRate, 2), '0'), '.') ?>% (u/s <?= esc($tdsSection) ?>) as per applicable Income Tax provisions.<br>
                3. The net amount transferred is final and includes all applicable adjustments.<br>
                4. All disputes are subject to company jurisdiction.
                <?php if (!empty($withdrawal['comments'])): ?>
                    <br><strong>Notes:</strong> <?= nl2br(esc($withdrawal['comments'])) ?>
                <?php endif; ?>
            </span>
        </td>
        <td class="footer-right">
            <div style="font-size:8.5px; color:#888; text-transform:uppercase; letter-spacing:0.5px;">For</div>
            <div class="sig-block">
                <?= $userName ?><br>
                <span style="font-weight:normal; font-size:9px; color:#555;">Authorised Signatory</span>
            </div>
        </td>
    </tr>
</table>

</div>
</body>
</html>