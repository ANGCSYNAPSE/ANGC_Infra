<?php
/**
 * Plot booking INVOICE (Dompdf). Data from PaymentReceiptService::forInvoice().
 * Distinct from receipt_pdf.php (the proof-of-payment receipt).
 */
if (function_exists('helper')) { helper('pdf'); }
$p    = $payment;
$inr  = static fn ($n) => '&#8377;' . (function_exists('inr_number') ? inr_number((float) $n) : number_format((float) $n, 2));
$dt   = static fn ($s) => $s ? date('d M Y', strtotime((string) $s)) : '—';
$name = trim(($p['first_name'] ?? '') . ' ' . ($p['last_name'] ?? '')) ?: 'Customer';
$custAddr = array_filter([$p['address'] ?? '', $p['city'] ?? '', $p['state'] ?? '', $p['pincode'] ?? '']);
$companyName = $company['company_name'] ?? 'ANGC Infra';
$coAddr = $companyAddr ?? [];
$coLines = array_filter([
    $coAddr['address'] ?? '',
    trim(implode(', ', array_filter([$coAddr['city'] ?? '', $coAddr['state'] ?? '', $coAddr['zip_code'] ?? '']))),
]);

$projectName = ($p['project_name'] ?? '') ?: 'Plot Booking';
$location    = implode(', ', array_filter([$p['project_address'] ?? '', $p['project_city'] ?? '', $p['project_state'] ?? '']));
$plot      = $plot ?? null;
$plotNo    = $plot['plot_no'] ?? '';
// The plot's size, else the size booked on the sale's first row (this row may be a top-up with 0).
$areaYd    = (int) round((float) ($plot['size_value'] ?? 0)) ?: (int) round((float) ($saleUnits ?? 0)) ?: (int) ($p['sold_units'] ?? 0);
$lineAmt   = (float) $grossValue;                         // plot value before discounts
$rate      = $areaYd > 0 ? $lineAmt / $areaYd : $lineAmt; // per sq. yard
$invoiceDate = $p['payment_date'] ?? $p['created_at'] ?? null;
$plotLabel = trim('Plot ' . $plotNo . (($plot['block'] ?? '') !== '' ? ' · Block ' . $plot['block'] : ''));

$green = '#1f4d3a';
$gold  = '#b8923a';
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Invoice <?= esc($invoiceNo) ?></title>
<style>
    @page { margin: 0; }
    body { font-family: 'DejaVu Sans', sans-serif; color: #2b2f38; font-size: 11px; line-height: 1.45; margin: 0; }
    table { width: 100%; border-collapse: collapse; }
    .band { background: <?= $green ?>; padding: 22px 36px 18px; border-bottom: 4px solid <?= $gold ?>; }
    .band td { border: 0; padding: 0; vertical-align: top; }
    .brand { font-size: 22px; font-weight: bold; letter-spacing: 1.5px; color: #fff; }
    .brand-sub { font-size: 9px; letter-spacing: 3px; color: <?= $gold ?>; margin-top: 2px; }
    .co-sub { font-size: 9px; color: #cfe3d8; margin-top: 2px; }
    .title { text-align: right; font-size: 30px; font-weight: bold; color: <?= $gold ?>; letter-spacing: 3px; }
    .body { padding: 6px 36px 20px; }

    .meta td { border-bottom: 1px solid #e3e9e4; padding: 5px 4px; font-size: 10px; }
    .meta td.l { color: #5f6b64; width: 22%; }
    .meta td.v { font-weight: bold; width: 28%; }

    .party { margin-top: 14px; }
    .party td { border: 1px solid #d8e4da; padding: 0; vertical-align: top; width: 50%; }
    .party .hd { background: #f0f5f1; color: <?= $green ?>; font-weight: bold; font-size: 9.5px; letter-spacing: 1.2px; padding: 5px 10px; border-bottom: 1px solid #d8e4da; }
    .party .bd { padding: 8px 10px; font-size: 10.5px; }
    .party .bd .nm { font-weight: bold; font-size: 12px; color: #1f2733; }

    .items { margin-top: 16px; }
    .items th { background: <?= $green ?>; color: #fff; font-size: 9.5px; font-weight: bold; padding: 7px 8px; text-align: left; }
    .items th.r, .items td.r { text-align: right; }
    .items th.c, .items td.c { text-align: center; }
    .items td { border-bottom: 1px solid #e3e9e4; padding: 9px 8px; font-size: 10.5px; vertical-align: top; }
    .items .desc-sub { color: #7b867f; font-size: 9px; }

    .tot { margin-top: 8px; }
    .tot td { padding: 5px 9px; font-size: 10.5px; }
    .tot td.l { text-align: right; color: #5f6b64; }
    .tot td.v { text-align: right; width: 24%; }
    .tot .box td { background: #e8f0ea; font-weight: bold; color: #1f2733; }
    .tot .box td.grand { font-size: 13px; color: <?= $green ?>; }

    .foot { margin-top: 22px; font-size: 9.5px; color: #6b7b72; }
    .foot .tc-h { font-weight: bold; color: <?= $green ?>; margin-bottom: 2px; }
    .stamp { display:inline-block; padding: 2px 10px; border:1.5px solid <?= $green ?>; color:<?= $green ?>; font-weight:bold; font-size:9px; border-radius:10px; }
</style>
</head>
<body>

<table class="band">
    <tr>
        <td style="width:60%;">
            <div class="brand">NIVARA GRAND</div>
            <div class="brand-sub">PLOTTING PROJECT</div>
            <div class="co-sub"><?= esc($companyName) ?></div>
            <?php foreach ($coLines as $l): ?><div class="co-sub"><?= esc($l) ?></div><?php endforeach; ?>
            <?php if (!empty($company['gst_no'])): ?><div class="co-sub">GSTIN: <?= esc($company['gst_no']) ?></div><?php endif; ?>
            <?php if (!empty($company['cin_no'])): ?><div class="co-sub">CIN: <?= esc($company['cin_no']) ?></div><?php endif; ?>
        </td>
        <td class="title">INVOICE</td>
    </tr>
</table>

<div class="body">

<table class="meta" style="margin-top:12px;">
    <tr><td class="l">Invoice No.</td><td class="v"><?= esc($invoiceNo) ?></td><td class="l">Booking Ref</td><td class="v"><?= esc($p['sale_id'] ?? '—') ?></td></tr>
    <tr><td class="l">Invoice Date</td><td class="v"><?= esc($dt($invoiceDate)) ?></td><td class="l">Plot</td><td class="v"><?= esc($plotNo !== '' ? $plotNo : '—') ?></td></tr>
    <tr><td class="l">Payment Terms</td><td class="v">As per payment plan</td><td class="l">Plot Size</td><td class="v"><?= $areaYd > 0 ? number_format($areaYd) . ' Sq. Yd' : '—' ?></td></tr>
</table>

<table class="party">
    <tr>
        <td style="border-right:0;">
            <div class="hd">BILLED TO</div>
            <div class="bd">
                <div class="nm"><?= esc($name) ?></div>
                <?php foreach ($custAddr as $l): ?><div><?= esc($l) ?></div><?php endforeach; ?>
                <?php if (!empty($p['mobile'])): ?><div>Mobile: <?= esc($p['mobile']) ?></div><?php endif; ?>
                <?php if (!empty($p['ref_code'])): ?><div>Member ID: <?= esc($p['ref_code']) ?></div><?php endif; ?>
            </div>
        </td>
        <td>
            <div class="hd">PLOT &amp; PAYMENT</div>
            <div class="bd">
                <div class="nm"><?= esc($projectName) ?></div>
                <?php if ($location !== ''): ?><div><?= esc($location) ?></div><?php endif; ?>
                <div>Payment Mode: <?= esc(($p['payment_method'] ?? '') === 'CouponCode' ? 'Credit Note' : (($p['payment_method'] ?? '') ?: '—')) ?></div>
                <?php if (!empty($p['transaction_id'])): ?><div>Ref (UTR/TXN): <?= esc($p['transaction_id']) ?></div><?php endif; ?>
                <div style="margin-top:4px;"><span class="stamp"><?= esc(strtoupper((string) ($p['status'] ?? ''))) ?></span></div>
            </div>
        </td>
    </tr>
</table>

<table class="items">
    <thead>
        <tr>
            <th class="c" style="width:5%;">#</th>
            <th style="width:47%;">Plot Description</th>
            <th class="c" style="width:16%;">Area</th>
            <th class="r" style="width:16%;">Rate / Sq. Yd</th>
            <th class="r" style="width:16%;">Amount</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="c">1</td>
            <td>
                <strong><?= esc($plotNo !== '' ? $plotLabel : $projectName) ?></strong>
                <div class="desc-sub"><?= esc($projectName) ?> &mdash; residential plot<?= !empty($plot['facing']) ? ', ' . esc($plot['facing']) . ' facing' : '' ?><?= !empty($plot['is_corner']) ? ', corner' : '' ?></div>
            </td>
            <td class="c"><?= $areaYd > 0 ? number_format($areaYd) . ' Sq. Yd' : '1' ?></td>
            <td class="r"><?= $inr($rate) ?></td>
            <td class="r"><?= $inr($lineAmt) ?></td>
        </tr>
        <?php $sr = 2; ?>
        <?php if ((float) $creditNote > 0): ?>
        <tr>
            <td class="c"><?= $sr++ ?></td>
            <td><strong>Credit Note Adjustment</strong><div class="desc-sub">Discount applied to this booking</div></td>
            <td class="c">&mdash;</td>
            <td class="r">&mdash;</td>
            <td class="r">- <?= $inr($creditNote) ?></td>
        </tr>
        <?php endif; ?>
        <?php if ((float) $roiDiscount > 0): ?>
        <tr>
            <td class="c"><?= $sr++ ?></td>
            <td><strong>Inaugural Discount</strong><div class="desc-sub">Discount on the plot rate</div></td>
            <td class="c">&mdash;</td>
            <td class="r">&mdash;</td>
            <td class="r">- <?= $inr($roiDiscount) ?></td>
        </tr>
        <?php endif; ?>
    </tbody>
</table>

<table class="tot">
    <tr><td style="border:0;"></td><td class="l">Plot Value</td><td class="v"><?= $inr($grossValue) ?></td></tr>
    <?php if ((float) $creditNote > 0): ?>
    <tr><td style="border:0;"></td><td class="l">Less: Credit Note</td><td class="v">- <?= $inr($creditNote) ?></td></tr>
    <?php endif; ?>
    <?php if ((float) $roiDiscount > 0): ?>
    <tr><td style="border:0;"></td><td class="l">Less: Inaugural Discount</td><td class="v">- <?= $inr($roiDiscount) ?></td></tr>
    <?php endif; ?>
    <tr class="box"><td style="border:0;"></td><td class="l grand">Net Plot Value</td><td class="v grand"><?= $inr($billed) ?></td></tr>
    <?php if ((float) ($paidBefore ?? 0) > 0): ?>
    <tr class="box"><td style="border:0;"></td><td class="l">Paid Earlier</td><td class="v"><?= $inr($paidBefore) ?></td></tr>
    <?php endif; ?>
    <tr class="box"><td style="border:0;"></td><td class="l">This Payment (<?= esc($dt($invoiceDate)) ?>)</td><td class="v"><?= $inr($thisPayment ?? $paidToDate) ?></td></tr>
    <tr class="box"><td style="border:0;"></td><td class="l">Total Paid</td><td class="v"><?= $inr($paidToDate) ?></td></tr>
    <tr class="box"><td style="border:0;"></td><td class="l grand">Balance Payable</td><td class="v grand"><?= $inr($balanceDue) ?></td></tr>
</table>

<table class="foot">
    <tr>
        <td style="border:0; width:62%; vertical-align:top;">
            <div style="margin-bottom:10px;">Thank you for choosing <?= esc($projectName) ?>.</div>
            <div class="tc-h">Terms &amp; Conditions</div>
            <div>The balance shown is payable as per the agreed payment plan for this plot. Plot allotment and registry
                 are subject to receipt of the full plot value. This is a computer-generated invoice.</div>
        </td>
        <td style="border:0; width:38%; text-align:right; vertical-align:bottom; color:#8a948d;">
            <?= esc($companyName) ?>
        </td>
    </tr>
</table>

</div>
</body>
</html>
