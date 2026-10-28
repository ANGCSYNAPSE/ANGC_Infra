<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
    body { font-family: 'DejaVu Sans', sans-serif; color:#1f2937; font-size:11px; }
    h1 { font-size:16px; margin:0 0 2px; }
    .muted { color:#6b7280; }
    .hdr { border-bottom:2px solid #111827; padding-bottom:8px; margin-bottom:12px; }
    .summary { margin:0 0 12px; }
    .summary td { padding:4px 10px 4px 0; }
    .summary .k { color:#6b7280; text-transform:uppercase; font-size:9px; letter-spacing:.4px; }
    .summary .v { font-size:14px; font-weight:bold; }
    table.grid { width:100%; border-collapse:collapse; }
    table.grid th { background:#111827; color:#fff; text-align:left; padding:6px 8px; font-size:10px; }
    table.grid td { padding:5px 8px; border-bottom:1px solid #e5e7eb; }
    .code { font-family:'DejaVu Sans Mono', monospace; font-weight:bold; }
    .st-Available { color:#059669; font-weight:bold; }
    .st-Redeemed  { color:#2563eb; font-weight:bold; }
    .st-Expired   { color:#6b7280; }
    .st-Inactive  { color:#dc2626; }
    .foot { margin-top:14px; font-size:9px; color:#9ca3af; }
</style>
</head>
<body>
    <div class="hdr">
        <h1>My Credit Notes &mdash; ANGC Infra</h1>
        <div class="muted">
            <?= esc(trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''))) ?>
            <?php if (!empty($user['ref_code'])): ?> &nbsp;|&nbsp; Ref: <?= esc($user['ref_code']) ?><?php endif; ?>
            &nbsp;|&nbsp; Generated <?= esc($genAt) ?>
        </div>
    </div>

    <table class="summary">
        <tr>
            <td><div class="k">Total Issued</div><div class="v"><?= (int) $summary['total'] ?></div></td>
            <td><div class="k">Available</div><div class="v"><?= (int) $summary['unused'] ?></div></td>
            <td><div class="k">Redeemed</div><div class="v"><?= (int) $summary['used'] ?></div></td>
            <td><div class="k">Expired</div><div class="v"><?= (int) $summary['expired'] ?></div></td>
            <td><div class="k">Value / Note</div><div class="v">&#8377;<?= number_format((float) $summary['value_each'], 0) ?></div></td>
        </tr>
    </table>

    <table class="grid">
        <thead>
            <tr>
                <th>#</th><th>Code</th><th>Value</th><th>Status</th>
                <th>Redeemed By</th><th>Redeemer Ref</th><th>Redeemed On</th><th>Expires</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($notes)): ?>
                <tr><td colspan="8" style="text-align:center; padding:14px;" class="muted">No credit notes issued.</td></tr>
            <?php else: $i = 1; foreach ($notes as $n): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td class="code"><?= esc($n['code']) ?></td>
                    <td>&#8377;<?= number_format($n['value'], 2) ?></td>
                    <td class="st-<?= esc($n['status']) ?>"><?= esc($n['status']) ?></td>
                    <td><?= $n['redeemed'] ? esc($n['redeemer_name'] ?: '-') : '-' ?></td>
                    <td><?= $n['redeemed'] ? esc($n['redeemer_ref'] ?: '-') : '-' ?></td>
                    <td><?= $n['redeemed_at'] ? date('d M Y, H:i', strtotime($n['redeemed_at'])) : '-' ?></td>
                    <td><?= $n['expires_at'] ? date('d M Y', strtotime($n['expires_at'])) : 'N/A' ?></td>
                </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>

    <div class="foot">
        Each note covers &#8377;<?= number_format((float) $summary['value_each'], 0) ?> of the broker registration fee and
        is redeemable once, only by a broker in your team (your downline). This is a computer-generated statement.
    </div>
</body>
</html>
