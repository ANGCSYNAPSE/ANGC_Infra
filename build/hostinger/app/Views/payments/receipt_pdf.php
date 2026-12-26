<?php
/** Plot booking payment receipt (Dompdf). Data from PaymentReceiptService::load(). */
$p   = $payment;
$inr = static fn ($n) => '₹' . number_format((float) $n, 2);
$dt  = static fn ($s) => $s ? date('d M Y, h:i A', strtotime((string) $s)) : '—';
$name = trim(($p['first_name'] ?? '') . ' ' . ($p['last_name'] ?? ''));
$addr = implode(', ', array_filter([$p['address'] ?? '', $p['city'] ?? '', $p['state'] ?? '', $p['pincode'] ?? '']));
$method = (string) ($p['payment_method'] ?? '');
$method = $method === 'CouponCode' ? 'Credit Note' : ($method !== '' ? $method : 'Not recorded');
$companyName = $company['company_name'] ?? 'ANGC Infra';
$projectName = ($p['project_name'] ?? '') ?: 'Plot Booking';
$location    = implode(', ', array_filter([$p['project_address'] ?? '', $p['project_city'] ?? '', $p['project_state'] ?? '']));

// Plot booked by this sale. sold_units is the billable area in sq. yards.
$plot     = $plot ?? null;
$plotNo   = $plot['plot_no'] ?? '';
// The plot's size, else the size booked on the sale's first row (this row may be a top-up with 0).
$areaYd   = (int) round((float) ($plot['size_value'] ?? 0)) ?: (int) round((float) ($saleUnits ?? 0)) ?: (int) ($p['sold_units'] ?? 0);
$gross    = (float) ($grossValue ?? $billed ?? 0);
$ratePerYd = $areaYd > 0 ? $gross / $areaYd : 0;

$green = '#1f4d3a';
$gold  = '#b8923a';
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Booking Receipt <?= esc($receiptNo) ?></title>
<style>
    @page { margin: 0; }
    body { font-family: 'DejaVu Sans', sans-serif; color: #1f2937; font-size: 11.5px; line-height: 1.5; margin: 0; }
    table { width: 100%; border-collapse: collapse; }
    .band { background: <?= $green ?>; color: #fff; padding: 22px 36px 18px; border-bottom: 4px solid <?= $gold ?>; }
    .band td { border: 0; padding: 0; vertical-align: top; }
    .brand { font-size: 22px; font-weight: bold; letter-spacing: 1.5px; color: #fff; }
    .brand-sub { font-size: 9px; letter-spacing: 3px; color: <?= $gold ?>; margin-top: 2px; }
    .co-sub { font-size: 9px; color: #cfe3d8; margin-top: 6px; }
    .title { text-align: right; font-size: 17px; font-weight: bold; letter-spacing: 2px; color: <?= $gold ?>; }
    .meta { text-align: right; font-size: 10px; color: #e6f0ea; }
    .stamp { display: inline-block; margin-top: 6px; padding: 2px 11px; border: 1.5px solid <?= $gold ?>; color: <?= $gold ?>; font-weight: bold; font-size: 9.5px; border-radius: 10px; }
    .body { padding: 8px 36px 24px; }
    .sec { color: <?= $green ?>; font-weight: bold; font-size: 11px; letter-spacing: 1.5px; text-transform: uppercase; margin: 16px 0 6px; padding-bottom: 4px; border-bottom: 1.5px solid <?= $gold ?>; }
    .kv td { padding: 5px 4px; font-size: 11px; border-bottom: 1px solid #eef1ee; vertical-align: top; }
    .kv td.k { color: #5f6b64; width: 34%; }
    .kv td.v { font-weight: bold; color: #1f2937; }
    .plotbox { background: #f5f8f4; border: 1px solid #d8e4da; border-left: 5px solid <?= $green ?>; padding: 10px 14px; margin-top: 6px; }
    .plotbox td { border: 0; padding: 3px 6px; vertical-align: top; }
    .plotbox .lbl { font-size: 8.5px; letter-spacing: 1px; color: #6b7b72; text-transform: uppercase; }
    .plotbox .val { font-size: 15px; font-weight: bold; color: <?= $green ?>; }
    .plotbox .val.sm { font-size: 12px; }
    .amt td { padding: 7px 8px; font-size: 11.5px; border-bottom: 1px solid #eef1ee; }
    .amt td.r { text-align: right; }
    .amt .big td { background: <?= $green ?>; color: #fff; font-size: 14px; font-weight: bold; border: 0; }
    .amt .big td.r { color: <?= $gold ?>; }
    .amt .due td { font-weight: bold; color: <?= $green ?>; }
    .foot { margin: 0 36px; font-size: 9.5px; color: #6b7b72; border-top: 1px dashed #c6d3ca; padding-top: 9px; }
</style>
</head>
<body>

<table class="band">
    <tr>
        <td>
            <div class="brand">NIVARA GRAND</div>
            <div class="brand-sub">PLOTTING PROJECT</div>
            <div class="co-sub"><?= esc($companyName) ?>
                <?php if (!empty($company['gst_no'])): ?> &middot; GSTIN: <?= esc($company['gst_no']) ?><?php endif; ?>
                <?php if (!empty($company['cin_no'])): ?> &middot; CIN: <?= esc($company['cin_no']) ?><?php endif; ?></div>
        </td>
        <td>
            <div class="title">BOOKING RECEIPT</div>
            <div class="meta">Receipt No: <strong><?= esc($receiptNo) ?></strong></div>
            <div class="meta">Verified on: <?= esc($dt($verifiedAt)) ?></div>
            <div class="meta"><span class="stamp"><?= ($p['status'] ?? '') === 'Part' ? 'VERIFIED — PART PAYMENT' : 'PAYMENT VERIFIED' ?></span></div>
        </td>
    </tr>
</table>

<div class="body">

<div class="sec">Received From</div>
<table class="kv">
    <tr><td class="k">Name</td><td class="v"><?= esc($name !== '' ? $name : 'Member #' . (int) $p['id_user']) ?></td></tr>
    <?php if (!empty($p['ref_code'])): ?><tr><td class="k">Member ID</td><td class="v"><?= esc($p['ref_code']) ?></td></tr><?php endif; ?>
    <?php if (!empty($p['email'])): ?><tr><td class="k">Email</td><td class="v"><?= esc($p['email']) ?></td></tr><?php endif; ?>
    <?php if (!empty($p['mobile'])): ?><tr><td class="k">Mobile</td><td class="v"><?= esc($p['mobile']) ?></td></tr><?php endif; ?>
    <?php if ($addr !== ''): ?><tr><td class="k">Address</td><td class="v"><?= esc($addr) ?></td></tr><?php endif; ?>
</table>

<div class="sec">Plot Booked</div>
<?php if ($plotNo !== '' || $areaYd > 0): ?>
<div class="plotbox">
    <table>
        <tr>
            <td style="width:26%;"><div class="lbl">Plot No.</div><div class="val"><?= esc($plotNo !== '' ? $plotNo : '—') ?></div></td>
            <td style="width:20%;"><div class="lbl">Block</div><div class="val"><?= esc(($plot['block'] ?? '') !== '' ? $plot['block'] : '—') ?></div></td>
            <td style="width:26%;"><div class="lbl">Plot Size</div><div class="val"><?= $areaYd > 0 ? number_format($areaYd) . ' Sq. Yd' : '—' ?></div></td>
            <td style="width:28%;"><div class="lbl">Rate / Sq. Yd</div><div class="val"><?= $ratePerYd > 0 ? $inr($ratePerYd) : '—' ?></div></td>
        </tr>
    </table>
</div>
<?php endif; ?>
<table class="kv" style="margin-top:6px;">
    <tr><td class="k">Project</td><td class="v"><?= esc($projectName) ?></td></tr>
    <?php if ($location !== ''): ?><tr><td class="k">Location</td><td class="v"><?= esc($location) ?></td></tr><?php endif; ?>
    <?php if (!empty($plot['facing'])): ?><tr><td class="k">Facing</td><td class="v"><?= esc($plot['facing']) ?><?= !empty($plot['is_corner']) ? ' (Corner plot)' : '' ?></td></tr><?php endif; ?>
    <tr><td class="k">Booking Ref (Sale ID)</td><td class="v"><?= esc($p['sale_id'] ?? '—') ?></td></tr>
</table>

<div class="sec">Payment Details</div>
<table class="kv">
    <tr><td class="k">Payment Ref</td><td class="v">PAY-<?= (int) $p['id'] ?></td></tr>
    <tr><td class="k">Payment Date</td><td class="v"><?= esc($dt($p['payment_date'] ?? $p['created_at'] ?? '')) ?></td></tr>
    <tr><td class="k">Payment Mode</td><td class="v"><?= esc($method) ?></td></tr>
    <?php if (!empty($p['transaction_id'])): ?><tr><td class="k">Transaction ID / UTR</td><td class="v"><?= esc($p['transaction_id']) ?></td></tr><?php endif; ?>
    <?php if (!empty($p['recv_bank_name'])): ?><tr><td class="k">Received In</td><td class="v"><?= esc($p['recv_bank_name']) ?><?= !empty($p['recv_account_no']) ? ' — A/C ****' . esc(substr((string) $p['recv_account_no'], -4)) : '' ?></td></tr><?php endif; ?>
</table>

<div class="sec">Plot Payment Summary</div>
<table class="amt">
    <tr class="big"><td>Amount Received (this payment)</td><td class="r"><?= $inr($p['amount_paid'] ?? 0) ?></td></tr>
    <?php
        $creditNote  = (float) ($creditNote ?? 0);
        $roiDiscount = (float) ($roiDiscount ?? 0);
        $thisCn      = (float) ($p['coupon_applied_amount'] ?? 0);
    ?>
    <?php if ($thisCn > 0): ?>
        <tr><td>Credit Note Adjusted (this payment)</td><td class="r">− <?= $inr($thisCn) ?></td></tr>
    <?php endif; ?>
    <?php if ($billed > 0): ?>
        <?php if ($creditNote > 0 || $roiDiscount > 0): ?>
            <tr><td>Plot Value<?= $areaYd > 0 ? ' (' . number_format($areaYd) . ' Sq. Yd)' : '' ?></td><td class="r"><?= $inr($grossValue ?? $billed) ?></td></tr>
            <?php if ($roiDiscount > 0): ?><tr><td>Less: Launch / Code Discount</td><td class="r">− <?= $inr($roiDiscount) ?></td></tr><?php endif; ?>
            <?php if ($creditNote > 0): ?><tr><td>Less: Credit Note</td><td class="r">− <?= $inr($creditNote) ?></td></tr><?php endif; ?>
        <?php endif; ?>
        <tr><td><?= ($creditNote > 0 || $roiDiscount > 0) ? 'Net Plot Value' : 'Total Plot Value' ?></td><td class="r"><?= $inr($billed) ?></td></tr>
        <tr><td>Total Paid to Date</td><td class="r"><?= $inr($paidToDate) ?></td></tr>
        <tr class="due"><td>Balance Payable</td><td class="r"><?= $inr($balanceDue) ?></td></tr>
    <?php endif; ?>
</table>

</div>

<div class="foot">
    This is a computer-generated receipt and does not require a signature. It confirms that the above payment towards
    your plot booking has been verified by our accounts team. Plot allotment and registry are subject to the booking
    terms and completion of the agreed payment plan. Generated on <?= date('d M Y, h:i A') ?>.
</div>

</body>
</html>
