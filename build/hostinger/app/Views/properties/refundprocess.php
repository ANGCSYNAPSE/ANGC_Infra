<?= view('layouts/header'); ?>

    <link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
    <script src="<?= base_url('assets/js/config.js?v=20261026');?>"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

    <style>
        :root {
            --rf-bg:#f0f2f8; --rf-card:#fff; --rf-border:#e4e8f0; --rf-text:#1a1f36; --rf-muted:#6b7280;
            --rf-accent:#333333; --rf-accent-soft:#fdeee9; --rf-green:#43a88f; --rf-green-soft:#e7f6f1;
            --rf-amber:#e2b84d; --rf-amber-soft:#fbf3dd; --rf-red:#dd5c7a; --rf-red-soft:#fdecf0;
            --rf-blue:#f45d3d; --rf-blue-soft:#fbd5cb; --rf-indigo:#333333; --rf-indigo-soft:#fdeee9;
            --rf-shadow:0 4px 16px rgba(0,0,0,.08); --rf-shadow-lg:0 12px 40px rgba(0,0,0,.12); --rf-radius:14px;
        }
        .content-page { background: var(--rf-bg) !important; }
        .content { padding: 0 !important; }

        .rf-hero { background: linear-gradient(135deg,#b23a57 0%,#b23a57 55%,#b23a57 100%); padding: 32px 32px 80px; position: relative; overflow: hidden; }
        .rf-hero-content { position: relative; z-index: 1; }
        .rf-breadcrumb { display:flex;align-items:center;gap:6px;font-size:12px;color:rgba(255,255,255,.55);margin-bottom:12px;font-family:'DM Sans',sans-serif; }
        .rf-breadcrumb a { color:rgba(255,255,255,.7);text-decoration:none; }
        .rf-hero-title { font-family:'DM Sans',sans-serif;font-size:26px;font-weight:700;color:#fff;margin:0 0 4px;letter-spacing:-.4px; }
        .rf-hero-sub { font-family:'DM Sans',sans-serif;font-size:13px;color:rgba(255,255,255,.6);margin:0; }

        .rf-body { padding: 0 32px 48px; margin-top:-52px; position:relative; z-index:10; }
        .rf-card { background: var(--rf-card); border-radius: var(--rf-radius); box-shadow: var(--rf-shadow); overflow: hidden; font-family:'DM Sans',sans-serif; margin-bottom: 22px; }
        .rf-card-header { padding: 18px 24px; border-bottom: 1px solid var(--rf-border); display:flex;align-items:center;gap:8px; }
        .rf-card-title { font-size:15px;font-weight:700;color:var(--rf-text);margin:0;display:flex;align-items:center;gap:8px; }
        .rf-card-title i { color: var(--rf-accent); }
        .rf-card-body { padding: 22px 24px; }

        /* Purchase detail grid */
        .rf-detail-grid { display:grid; grid-template-columns: repeat(4,1fr); gap: 18px 24px; }
        @media (max-width: 900px){ .rf-detail-grid { grid-template-columns: repeat(2,1fr); } }
        @media (max-width: 520px){ .rf-detail-grid { grid-template-columns: 1fr; } }
        .rf-detail-label { font-size:10.5px;font-weight:700;color:var(--rf-muted);text-transform:uppercase;letter-spacing:.05em;margin-bottom:5px; }
        .rf-detail-value { font-size:15px;font-weight:600;color:var(--rf-text);line-height:1.4; }
        .rf-detail-value.mono { font-family:'DM Mono',monospace; }
        .rf-detail-value .sym { font-size:12px;color:var(--rf-muted);margin-right:1px; }

        .role-pill { display:inline-flex;align-items:center;gap:5px;font-size:11.5px;font-weight:600;padding:4px 10px;border-radius:20px; }
        .role-pill.broker { background:#f1f5f9;color:#475569; }
        .role-pill.investor { background:var(--rf-blue-soft);color:#d94a2b; }

        /* Commission table */
        .rf-table { width:100%; border-collapse:separate; border-spacing:0; font-family:'DM Sans',sans-serif; font-size:13px; }
        .rf-table thead th { background:#f8f9fc;color:var(--rf-muted);font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;padding:11px 16px;border-bottom:1.5px solid var(--rf-border);text-align:left;white-space:nowrap; }
        .rf-table tbody td { padding:12px 16px;border-bottom:1px solid var(--rf-border);vertical-align:middle;color:var(--rf-text); }
        .rf-table tbody tr:last-child td { border-bottom:none; }
        .rf-table tfoot td { padding:13px 16px;border-top:1.5px solid var(--rf-border);font-weight:700;background:#fafbff; }
        .amt { font-family:'DM Mono',monospace;font-weight:500; }
        .amt .sym { font-size:11px;color:var(--rf-muted);margin-right:1px; }
        .type-badge { display:inline-block;font-size:10.5px;font-weight:700;padding:3px 9px;border-radius:20px;text-transform:capitalize; }
        .type-badge.direct { background:var(--rf-accent-soft);color:#d94a2b; }
        .type-badge.passup { background:var(--rf-indigo-soft);color:#d94a2b; }
        .type-badge.lifetime { background:var(--rf-blue-soft);color:#d94a2b; }
        .type-badge.reward { background:var(--rf-amber-soft);color:#8a6414; }
        .pct-chip { font-family:'DM Mono',monospace;font-size:12px;font-weight:600;color:var(--rf-text); }
        .refcode { font-family:'DM Mono',monospace;font-size:11.5px;color:var(--rf-muted); }

        /* Settlement summary */
        .rf-settle { display:grid; grid-template-columns: 1.3fr 1fr; gap:22px; }
        @media (max-width: 860px){ .rf-settle { grid-template-columns:1fr; } }
        .rf-settle-row { display:flex;justify-content:space-between;align-items:center;padding:13px 0;border-bottom:1px solid var(--rf-border);gap:12px; }
        .rf-settle-row:last-child { border-bottom:none; }
        .rf-settle-label { font-size:13px;color:var(--rf-muted);font-weight:500; }
        .rf-settle-label small { display:block;font-size:11px;color:#9ca3af;font-weight:400;margin-top:2px; }
        .rf-settle-val { font-family:'DM Mono',monospace;font-size:14.5px;font-weight:600;color:var(--rf-text); }
        .rf-settle-val.minus { color: var(--rf-red); }

        .rf-final-card { background:linear-gradient(135deg,#064e3b,#43a88f);border-radius:var(--rf-radius);padding:26px;color:#fff;display:flex;flex-direction:column;justify-content:center; }
        .rf-final-label { font-size:11.5px;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:rgba(255,255,255,.8);margin-bottom:8px; }
        .rf-final-amount { font-family:'DM Mono',monospace;font-size:34px;font-weight:600;line-height:1; }
        .rf-final-amount .sym { font-size:20px;opacity:.85;margin-right:3px; }
        .rf-final-note { font-size:11.5px;color:rgba(255,255,255,.78);margin-top:14px;line-height:1.5; }

        .rf-alert { background:var(--rf-amber-soft);border:1px solid #f0dba3;border-radius:10px;padding:12px 16px;font-size:12.5px;color:#8a6414;display:flex;gap:9px;align-items:flex-start;margin-top:18px; }
        .rf-alert i { font-size:17px;line-height:1.2; }
        /* Flash messages. Three of the four ways this form can be refused send
           the member back to this page, and until now none of them said so:
           the page simply reappeared unchanged. */
        .rf-flash { border-radius:10px;padding:13px 17px;font-size:13px;display:flex;gap:10px;
                    align-items:flex-start;margin-bottom:18px;font-family:'DM Sans',sans-serif; }
        .rf-flash i { font-size:18px;line-height:1.2;flex-shrink:0; }
        .rf-flash.err { background:#fdecf0;border:1px solid #f6c3cf;color:#b23a57; }
        .rf-flash.ok  { background:#e7f6f1;border:1px solid #bfe6da;color:#1f7a64; }

        .rf-actions { display:flex;justify-content:flex-end;gap:12px;flex-wrap:wrap; }
        .rf-btn { display:inline-flex;align-items:center;gap:6px;font-size:13px;font-weight:600;padding:11px 22px;border-radius:9px;cursor:pointer;border:1.5px solid transparent;text-decoration:none;transition:all .18s; }
        .rf-btn-cancel { border-color:var(--rf-border);background:#fff;color:var(--rf-muted); }
        .rf-btn-cancel:hover { background:#f3f4f6;color:var(--rf-text); }

        @media (max-width: 768px){ .rf-hero { padding:24px 16px 72px; } .rf-body { padding:0 16px 40px; } }
    </style>
</head>

<body>
    <div id="wrapper">
        <?= view('layouts/topbar'); ?>
        <div class="left-side-menu">
            <div class="h-100" data-simplebar>
                <?= view('layouts/sidemenu'); ?>
                <div class="clearfix"></div>
            </div>
        </div>

        <div class="content-page">
            <div class="content">

                <!-- HERO -->
                <div class="rf-hero">
                    <div class="rf-hero-content">
                        <div class="rf-breadcrumb">
                            <a href="<?= site_url('dashboard') ?>">ANGC Infra</a><span>/</span>
                            <a href="<?= site_url('properties/purchasehistory') ?>">Purchase History</a><span>/</span>
                            <span>Refund</span>
                        </div>
                        <h1 class="rf-hero-title">Refund Process</h1>
                        <p class="rf-hero-sub">Review the purchase, commission recovery and estimated refundable amount</p>
                    </div>
                </div>

                <div class="rf-body">

                    <?php if (session('error')): ?>
                        <div class="rf-flash err" role="alert">
                            <i class="mdi mdi-alert-circle-outline"></i>
                            <div><?= esc(session('error')) ?></div>
                        </div>
                    <?php endif; ?>
                    <?php if (session('success')): ?>
                        <div class="rf-flash ok" role="status">
                            <i class="mdi mdi-check-circle-outline"></i>
                            <div><?= esc(session('success')) ?></div>
                        </div>
                    <?php endif; ?>
                    <?php if (session('validation')): ?>
                        <div class="rf-flash err" role="alert">
                            <i class="mdi mdi-alert-circle-outline"></i>
                            <div><?= esc(implode(' ', (array) session('validation')->getErrors())) ?></div>
                        </div>
                    <?php endif; ?>

                    <!-- ============ PURCHASE DETAILS ============ -->
                    <div class="rf-card">
                        <div class="rf-card-header">
                            <h5 class="rf-card-title"><i class="mdi mdi-home-city-outline"></i> Purchase Details</h5>
                        </div>
                        <div class="rf-card-body">
                            <div class="rf-detail-grid">
                                <div>
                                    <div class="rf-detail-label">Sale ID</div>
                                    <div class="rf-detail-value mono"><?= esc($saleId) ?></div>
                                </div>
                                <div>
                                    <div class="rf-detail-label">Project</div>
                                    <div class="rf-detail-value"><?= esc($projectName ?: 'N/A') ?></div>
                                </div>
                                <div>
                                    <div class="rf-detail-label">Role</div>
                                    <div class="rf-detail-value">
                                        <?= strtolower($brokerInvestor) === 'investor'
                                            ? '<span class="role-pill investor"><i class="mdi mdi-trending-up"></i>Investor</span>'
                                            : '<span class="role-pill broker"><i class="mdi mdi-account-tie"></i>Broker</span>' ?>
                                    </div>
                                </div>
                                <div>
                                    <div class="rf-detail-label">Units</div>
                                    <div class="rf-detail-value mono"><?= (int) $units ?></div>
                                </div>
                                <div>
                                    <div class="rf-detail-label">Total Billed</div>
                                    <div class="rf-detail-value mono"><span class="sym">&#8377;</span><?= number_format((float) $billed, 2) ?></div>
                                </div>
                                <div>
                                    <div class="rf-detail-label">Verified Amount Paid</div>
                                    <div class="rf-detail-value mono"><span class="sym">&#8377;</span><?= number_format((float) $paid, 2) ?></div>
                                </div>
                                <div>
                                    <div class="rf-detail-label">TDS Deducted</div>
                                    <div class="rf-detail-value mono"><span class="sym">&#8377;</span><?= number_format((float) $tdsTotal, 2) ?></div>
                                </div>
                                <div>
                                    <div class="rf-detail-label">Purchase Date</div>
                                    <div class="rf-detail-value" style="font-size:13px;">
                                        <?= esc($firstDate ?: '—') ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ============ PAYMENTS FOR THIS SALE ============ -->
                    <div class="rf-card">
                        <div class="rf-card-header">
                            <h5 class="rf-card-title"><i class="mdi mdi-receipt-text-outline"></i> Payments for this Sale</h5>
                            <span style="margin-left:auto;font-size:12px;color:var(--rf-muted);">
                                <?= count($payments) ?> payment(s) &middot; commission is distributed on each <strong>verified</strong> payment
                            </span>
                        </div>
                        <div style="overflow-x:auto;">
                            <table class="rf-table">
                                <thead>
                                    <tr>
                                        <th>Payment&nbsp;#</th>
                                        <th>Date</th>
                                        <th>Mode</th>
                                        <th>Status</th>
                                        <th style="text-align:right;">Billed</th>
                                        <th style="text-align:right;">Paid</th>
                                        <th style="text-align:right;">TDS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($payments as $p):
                                        $st  = $p['status'];
                                        $stCls = in_array($st, ['Approved','Part'], true) ? 'direct'
                                               : ($st === 'Rejected' ? 'reward' : 'lifetime');
                                    ?>
                                        <tr>
                                            <td style="font-weight:700;color:var(--rf-accent);">#<?= (int) $p['serial'] ?></td>
                                            <td style="font-size:12.5px;color:var(--rf-muted);"><?= esc($p['date']) ?></td>
                                            <td style="font-size:12.5px;"><?= esc($p['payment_method'] ?: '—') ?></td>
                                            <td><span class="type-badge <?= $stCls ?>"><?= esc($st) ?></span></td>
                                            <td style="text-align:right;"><span class="amt"><span class="sym">&#8377;</span><?= number_format((float) $p['amount_billed'], 2) ?></span></td>
                                            <td style="text-align:right;"><span class="amt"><span class="sym">&#8377;</span><?= number_format((float) $p['amount_paid'], 2) ?></span></td>
                                            <td style="text-align:right;"><span class="amt"><span class="sym">&#8377;</span><?= number_format((float) $p['tds_amount'], 2) ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- ============ COMMISSION DISTRIBUTION ============ -->
                    <div class="rf-card">
                        <div class="rf-card-header">
                            <h5 class="rf-card-title"><i class="mdi mdi-account-cash-outline"></i> Commission Distributed (to be recovered)</h5>
                        </div>
                        <div style="overflow-x:auto;">
                            <table class="rf-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>From Payment</th>
                                        <th>Member</th>
                                        <th>Reference Code</th>
                                        <th>Income Type</th>
                                        <th>%</th>
                                        <th style="text-align:right;">Amount</th>
                                        <th style="text-align:center;">Recovery</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($commissions)): ?>
                                        <tr>
                                            <td colspan="8" style="text-align:center;color:var(--rf-muted);padding:24px;">
                                                No commission has been distributed for this sale.
                                            </td>
                                        </tr>
                                    <?php else: foreach ($commissions as $n => $c): ?>
                                        <tr>
                                            <td style="color:var(--rf-muted);"><?= $n + 1 ?></td>
                                            <td><?= $c['pay_serial'] ? '<span class="pct-chip" style="color:var(--rf-accent);">Payment #' . (int) $c['pay_serial'] . '</span>' : '<span class="refcode">—</span>' ?></td>
                                            <td style="font-weight:600;"><?= esc($c['name']) ?></td>
                                            <td><span class="refcode"><?= esc($c['ref_code'] ?: '—') ?></span></td>
                                            <td><span class="type-badge <?= esc(strtolower($c['income_type'])) ?>"><?= esc($c['income_type']) ?></span></td>
                                            <td><span class="pct-chip"><?= $c['percent'] !== '' ? esc($c['percent']) : '—' ?></span></td>
                                            <td style="text-align:right;"><span class="amt"><span class="sym">&#8377;</span><?= number_format((float) $c['amount'], 2) ?></span></td>
                                            <td style="text-align:center;">
                                                <?php if (!empty($c['recoverable'])): ?>
                                                    <span style="display:inline-block;padding:3px 9px;border-radius:999px;background:#e7f6f1;color:#15803d;font-size:12px;font-weight:600;">Available for lien</span>
                                                <?php else: ?>
                                                    <span style="display:inline-block;padding:3px 9px;border-radius:999px;background:#fdecf0;color:#b23a57;font-size:12px;font-weight:600;" title="<?= esc(ucfirst($c['status'] ?? '')) ?> — cannot be recovered directly, will be placed under lien">Not available (<?= esc(ucfirst($c['status'] ?? 'n/a')) ?>)</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; endif; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="6" style="text-align:right;">Total Commission Distributed</td>
                                        <td style="text-align:right;"><span class="amt"><span class="sym">&#8377;</span><?= number_format((float) $totalCommission, 2) ?></span></td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <!-- ============ REFUND SETTLEMENT ============ -->
                    <div class="rf-card">
                        <div class="rf-card-header">
                            <h5 class="rf-card-title"><i class="mdi mdi-calculator-variant-outline"></i> Refund Settlement Estimate</h5>
                        </div>
                        <div class="rf-card-body">
                            <div class="rf-settle">
                                <div>
                                    <?php if ((int) $requestedUnits < (int) $units): ?>
                                    <div class="rf-settle-row">
                                        <span class="rf-settle-label">Units Being Refunded<small>of <?= (int) $units ?> total on this sale — the rest stays yours</small></span>
                                        <span class="rf-settle-val"><?= (int) $requestedUnits ?></span>
                                    </div>
                                    <?php endif; ?>
                                    <div class="rf-settle-row">
                                        <span class="rf-settle-label">Verified Amount Paid<?php if ((int) $requestedUnits < (int) $units): ?><small>for the <?= (int) $requestedUnits ?> unit(s) selected — scaled from the sale's own paid ÷ units ratio, so any RoI/discount already applied carries through evenly</small><?php endif; ?></span>
                                        <span class="rf-settle-val"><span class="sym">&#8377;</span><?= number_format((float) $paidForUnits, 2) ?></span>
                                    </div>
                                    <div class="rf-settle-row">
                                        <span class="rf-settle-label">
                                            Refund Admin Charges
                                            <small><?= (int) $requestedUnits ?> unit(s) &times; &#8377;<?= number_format((float) $perUnitAdmin, 2) ?> per unit</small>
                                        </span>
                                        <span class="rf-settle-val minus">&minus; <span class="sym">&#8377;</span><?= number_format((float) $adminCharge, 2) ?></span>
                                    </div>
                                    <div class="rf-settle-row">
                                        <span class="rf-settle-label">
                                            Commission to be Recovered from Network
                                            <small>Auto-recovered from the members who received it (see note below)</small>
                                        </span>
                                        <span class="rf-settle-val"><span class="sym">&#8377;</span><?= number_format((float) $totalCommission, 2) ?></span>
                                    </div>
                                    <?php if (($commissionLien ?? 0) > 0.001): ?>
                                    <div class="rf-settle-row">
                                        <span class="rf-settle-label" style="color:#b23a57;font-weight:700;">
                                            Commission Not Recoverable
                                            <small style="color:#b23a57;">Already withdrawn &amp; unrecoverable — adjusted against your refund</small>
                                        </span>
                                        <span class="rf-settle-val minus">&minus; <span class="sym">&#8377;</span><?= number_format((float) $commissionLien, 2) ?></span>
                                    </div>
                                    <?php endif; ?>

                                    <!-- Commission-recovery explanation (in red for emphasis) -->
                                    <div style="margin-top:14px;padding:12px 14px;border:1px solid #f6c3cf;background:#fdecf0;border-radius:10px;color:#b23a57;font-size:13px;line-height:1.55;">
                                        <i class="mdi mdi-alert-circle-outline"></i>
                                        <strong>How the commission is settled:</strong> When you press <strong>Submit Refund Request</strong>, the system automatically places a <strong>lien on every member who received commission</strong> from this sale to recover the <span class="sym">&#8377;</span><?= number_format((float) $totalCommission, 2) ?>.
                                        <?php if (($commissionLien ?? 0) > 0.001): ?>
                                            Only <strong><span class="sym">&#8377;</span><?= number_format((float) ($commissionRecoverable ?? 0), 2) ?></strong> is recoverable from their balances; the remaining <strong><span class="sym">&#8377;</span><?= number_format((float) $commissionLien, 2) ?> could not be recovered and has been adjusted against your refundable amount.</strong>
                                        <?php else: ?>
                                            This amount is <strong>fully recoverable</strong> from their balances, so it does <strong>not</strong> reduce your refundable amount.
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="rf-final-card">
                                    <div class="rf-final-label">Approx. Final Refundable Amount</div>
                                    <div class="rf-final-amount"><span class="sym">&#8377;</span><?= number_format((float) $finalRefund, 2) ?></div>
                                    <div class="rf-final-note">
                                        Verified paid &minus; admin charges<?php if (($commissionLien ?? 0) > 0.001): ?> &minus; <span class="sym">&#8377;</span><?= number_format((float) $commissionLien, 2) ?> un-recoverable commission<?php endif; ?>.
                                        The final figure is subject to verification and company approval.
                                    </div>
                                </div>
                            </div>

                            <div class="rf-alert">
                                <i class="mdi mdi-information-outline"></i>
                                <span>This is an estimate only. The refund has <strong>not</strong> been submitted yet — the actual refund request and approval workflow will follow.</span>
                            </div>
                        </div>
                    </div>

                    <?php if (!empty($refundStatus)): ?>
                        <!-- Already requested -->
                        <?php if ($refundStatus === 'pending' && empty($refundHasDocument)): ?>
                            <!-- Submitted, commission held, awaiting signed documents -->
                            <div class="rf-card">
                                <div class="rf-card-header" style="background:var(--rf-amber-soft);">
                                    <h5 class="rf-card-title" style="color:#8a6414;"><i class="mdi mdi-timer-sand" style="color:#8a6414;"></i> Refund initiated — upload your signed documents</h5>
                                </div>
                                <div class="rf-card-body">
                                    <div style="font-size:13px;color:var(--rf-text);line-height:1.6;margin-bottom:6px;">
                                        Your refund request <strong><?= esc($refundCode) ?></strong> has been submitted and the related
                                        <strong>commission is now on hold</strong>. Download the forms above (if you haven't already),
                                        print on the required stamp paper, complete &amp; sign every page, then upload the single scanned PDF here.
                                    </div>
                                    <div class="rf-alert" style="margin-top:8px;background:var(--rf-amber-soft);border-color:#f0dba3;color:#8a6414;">
                                        <i class="mdi mdi-calendar-alert"></i>
                                        <span><strong>Deadline: <?= esc($refundDeadline) ?></strong>
                                        <?php if ($refundDaysLeft !== null): ?>(<?= (int) $refundDaysLeft ?> day<?= $refundDaysLeft == 1 ? '' : 's' ?> left)<?php endif; ?>.
                                        If the signed documents are not uploaded within <?= (int) $uploadDays ?> days of submission,
                                        the request will <strong>expire</strong> and the commission hold will be released. You can then start a new request.</span>
                                    </div>

                                    <form action="<?= site_url('properties/refund-document') ?>" method="post" enctype="multipart/form-data" onsubmit="return rfValidateUpload(this);" style="margin-top:16px;">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="sale_id" value="<?= esc($saleId) ?>">
                                        <label class="rf-detail-label" for="refund_document_late" style="margin:0 0 6px;">Signed &amp; scanned forms (single PDF) <span style="color:var(--rf-red);">*</span></label>
                                        <input type="file" id="refund_document_late" name="refund_document" accept="application/pdf"
                                               style="display:block;width:100%;max-width:520px;border:1.5px solid var(--rf-border);border-radius:9px;padding:10px 12px;font-size:13px;background:#fff;" required>
                                        <label style="display:flex;align-items:flex-start;gap:9px;margin-top:14px;font-size:13px;color:var(--rf-text);cursor:pointer;">
                                            <input type="checkbox" id="courier_ack_late" name="courier_ack" value="1" style="margin-top:3px;width:16px;height:16px;" required>
                                            <span>I confirm the uploaded PDF contains all required documents, and I will courier the physical copies to the Head Office, ANGC Infra.</span>
                                        </label>
                                        <div class="rf-actions" style="margin-top:16px;">
                                            <a href="<?= site_url('properties/purchasehistory') ?>" class="rf-btn rf-btn-cancel"><i class="mdi mdi-arrow-left"></i> Back to Purchase History</a>
                                            <button type="submit" class="rf-btn" style="background:var(--rf-accent);color:#fff;border-color:var(--rf-accent);"><i class="mdi mdi-file-upload-outline"></i> Upload Documents</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="rf-card">
                                <div class="rf-card-body" style="display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;">
                                    <div style="display:flex;align-items:center;gap:10px;">
                                        <i class="mdi mdi-clock-check-outline" style="font-size:22px;color:var(--rf-green);"></i>
                                        <div>
                                            <div style="font-weight:700;color:var(--rf-text);"><?= $refundStatus === 'pending' ? 'Documents received — refund request under review' : 'Refund request already submitted' ?></div>
                                            <div style="font-size:12.5px;color:var(--rf-muted);">Status: <strong style="text-transform:capitalize;"><?= esc($refundStatus) ?></strong><?= !empty($refundCode) ? ' &middot; ' . esc($refundCode) : '' ?></div>
                                        </div>
                                    </div>
                                    <a href="<?= site_url('properties/purchasehistory') ?>" class="rf-btn rf-btn-cancel"><i class="mdi mdi-arrow-left"></i> Back to Purchase History</a>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <!-- ============ DOCUMENTS + SUBMIT ============ -->
                        <form action="<?= site_url('properties/refund-request') ?>" method="post" enctype="multipart/form-data"
                              onsubmit="return rfValidateSubmit(this);">
                            <?= csrf_field() ?>
                            <input type="hidden" name="sale_id" value="<?= esc($saleId) ?>">
                            <input type="hidden" name="units" value="<?= (int) $requestedUnits ?>">

                            <?php $refundFormUrl = site_url('properties/refund-forms/' . rawurlencode($saleId)); ?>
                            <div class="rf-card">
                                <div class="rf-card-header">
                                    <h5 class="rf-card-title"><i class="mdi mdi-file-document-multiple-outline"></i> How the Refund Works</h5>
                                </div>
                                <div class="rf-card-body">
                                    <!-- Step 1 — Download the forms -->
                                    <div class="rf-alert" style="margin-top:0;background:#fdeee9;border-color:#fbd5cb;color:#d94a2b;">
                                        <i class="mdi mdi-file-download-outline"></i>
                                        <span><strong>Step 1 — Download your pre-filled refund form set.</strong> Your
                                        registration, payment details and refundable amount are already filled in. Print on the
                                        required stamp paper, <strong>complete the remaining fields &amp; sign every page</strong>, then
                                        <strong>scan everything into a single PDF</strong>. Downloading does <strong>not</strong> start the refund.</span>
                                    </div>
                                    <div style="margin:4px 0 18px;">
                                        <a href="<?= esc($refundFormUrl) ?>" class="rf-btn" style="background:#f45d3d;color:#fff;border-color:#f45d3d;display:inline-flex;">
                                            <i class="mdi mdi-download"></i> Download Pre-filled Refund Forms (PDF)
                                        </a>
                                    </div>

                                    <!-- Step 2 — Submit the request (this is the commitment) -->
                                    <div class="rf-alert" style="margin-top:0;background:var(--rf-blue-soft);border-color:#93c5fd;color:#d94a2b;">
                                        <i class="mdi mdi-cash-lock"></i>
                                        <span><strong>Step 2 — Submit your refund request.</strong> This is the step that <strong>starts your refund and places the commission on hold</strong>. You may attach the signed, scanned PDF now, or <strong>upload it later within <?= (int) $uploadDays ?> days</strong>.</span>
                                    </div>

                                    <label class="rf-detail-label" for="refund_document" style="margin:14px 0 6px;">Upload the filled &amp; signed forms (single scanned PDF) — <span style="color:var(--rf-muted);font-weight:600;">optional now, can be done later</span></label>
                                    <input type="file" id="refund_document" name="refund_document" accept="application/pdf"
                                           style="display:block;width:100%;max-width:520px;border:1.5px solid var(--rf-border);border-radius:9px;padding:10px 12px;font-size:13px;background:#fff;">

                                    <!-- Refund Terms & Conditions -->
                                    <div style="margin-top:18px;padding:14px 16px;border:1px solid var(--rf-border);background:#fafbff;border-radius:10px;">
                                        <div style="font-weight:700;color:var(--rf-text);font-size:13px;margin-bottom:8px;"><i class="mdi mdi-gavel" style="color:var(--rf-accent);"></i> Refund Terms &amp; Conditions</div>
                                        <ul style="margin:0;padding-left:18px;font-size:12.5px;color:var(--rf-muted);line-height:1.7;">
                                            <li>Submitting this request <strong>places a hold on the commission</strong> paid to your network for this sale; the affected members cannot withdraw that amount while the request is active.</li>
                                            <li>You must upload the <strong>signed &amp; scanned documents within <?= (int) $uploadDays ?> days</strong> of submitting. If you don't, the request <strong>automatically expires</strong> and the commission hold is released — you may then start again.</li>
                                            <li>You must also <strong>courier the signed physical copies</strong> to the Head Office, ANGC Infra. The refund is processed only after the couriered documents are received and verified.</li>
                                            <li>The refundable amount shown is an <strong>estimate</strong>, subject to verification and company approval. Admin charges and non-recoverable commission are deducted as shown above.</li>
                                        </ul>
                                    </div>

                                    <label style="display:flex;align-items:flex-start;gap:9px;margin-top:14px;font-size:13px;color:var(--rf-text);cursor:pointer;">
                                        <input type="checkbox" id="terms_ack" name="terms_ack" value="1" style="margin-top:3px;width:16px;height:16px;" required>
                                        <span>I have read and accept the Refund Terms &amp; Conditions above, including the <?= (int) $uploadDays ?>-day document-upload deadline and the requirement to courier the physical copies.</span>
                                    </label>
                                </div>
                            </div>

                            <div class="rf-actions">
                                <a href="<?= site_url('properties/purchasehistory') ?>" class="rf-btn rf-btn-cancel">
                                    <i class="mdi mdi-arrow-left"></i> Back to Purchase History
                                </a>
                                <button type="submit" class="rf-btn" style="background:var(--rf-red);color:#fff;border-color:var(--rf-red);">
                                    <i class="mdi mdi-cash-refund"></i> Submit Refund Request
                                </button>
                            </div>
                        </form>
                    <?php endif; ?>

                </div><!-- /.rf-body -->

            </div><!-- /.content -->
            <?= view('layouts/footer.php') ?>
        </div><!-- /.content-page -->
    </div><!-- /#wrapper -->

    <?= view('layouts/offcanvas'); ?>

    <script src="<?= site_url('assets/js/vendor.min.js') ?>"></script>
    <script src="<?= site_url('assets/js/app.js?v=20261026') ?>"></script>
    <script>
        function rfCheckPdf(f) {
            if (!f || !f.files.length) return true; // optional
            var nm = (f.files[0].name || '').toLowerCase();
            if (!nm.endsWith('.pdf')) { alert('Only a PDF file is allowed. Please combine all documents into one PDF.'); return false; }
            if (f.files[0].size > 10 * 1024 * 1024) { alert('The PDF must be 10 MB or smaller.'); return false; }
            return true;
        }
        // NOTE: always returns false. The confirmation dialog is asynchronous, so the
        // form is never submitted inline — it is submitted programmatically only
        // after the user confirms (form.submit() skips onsubmit, so no loop).
        function rfValidateSubmit(form) {
            var f = document.getElementById('refund_document');
            if (!rfCheckPdf(f)) return false;                       // document is optional here
            if (!document.getElementById('terms_ack').checked) {
                gsAlert('Please read and accept the Refund Terms & Conditions to proceed.', 'warning');
                return false;
            }
            var hasDoc = f && f.files.length;
            gsConfirm({
                title:   'Submit refund request?',
                message: hasDoc
                    ? 'Your refund request will be submitted with the documents you attached.'
                    : 'Your refund request will be submitted now.',
                detail:  hasDoc
                    ? 'This places a hold on the related commission.'
                    : 'This places a hold on the related commission. You can upload your signed documents later, within the allowed period.',
                tone: 'warning', okLabel: 'Submit request'
            }).then(function (ok) { if (ok) { rfSubmitting(form); form.submit(); } });
            return false;
        }

        /**
         * Show that the form is on its way.
         *
         * Submitting posts a PDF, so there is a real pause before the next page
         * arrives. Without this the button stays live and nothing changes, so a
         * member cannot tell whether their click registered -- and may click
         * again, sending a second request.
         */
        /**
         * Put a refusal in front of the member, not beside it.
         *
         * The inline banner is easy to scroll past — the page looks the same
         * either way, and the one line that says why is the one line nobody
         * reads. A refusal that stops the thing they were trying to do should
         * interrupt them. The banner stays as the record; this is the notice.
         */
        (function () {
            // Prefer the structured refusal, which the dialog can lay out; fall
            // back to the flat sentence for refusals that do not carry one.
            var parts = <?= json_encode(session('error_parts') ?: null, JSON_UNESCAPED_UNICODE) ?>;
            var msg   = <?= json_encode((string) (session('error') ?? ''), JSON_UNESCAPED_UNICODE) ?>;
            if (!parts && !msg) return;

            function show() {
                if (!window.gsConfirm) { return; }
                window.gsConfirm({
                    title:      parts ? parts.title   : 'Refund request not submitted',
                    message:    parts ? parts.message : msg,
                    detail:     parts ? parts.detail  : '',
                    tone:       'danger',
                    okLabel:    'Got it',
                    hideCancel: true
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', show);
            } else {
                show();
            }
        })();

        function rfSubmitting(form) {
            var btn = form.querySelector('button[type="submit"]');
            if (!btn) return;
            btn.disabled = true;
            btn.style.opacity = '0.65';
            btn.style.cursor = 'not-allowed';
            btn.innerHTML = '<i class="mdi mdi-loading mdi-spin"></i> Submitting…';
        }

        // Same pattern as rfValidateSubmit: always false, submit after confirming.
        function rfValidateUpload(form) {
            var f = document.getElementById('refund_document_late');
            if (!f || !f.files.length) { gsAlert('Please choose your signed, scanned PDF to upload.', 'warning'); return false; }
            if (!rfCheckPdf(f)) return false;
            if (!document.getElementById('courier_ack_late').checked) {
                gsAlert('Please confirm the courier acknowledgement to proceed.', 'warning');
                return false;
            }
            gsConfirm({
                title:   'Upload these documents?',
                message: 'The selected documents will be attached to your refund request.',
                tone: 'primary', okLabel: 'Upload documents'
            }).then(function (ok) { if (ok) { rfSubmitting(form); form.submit(); } });
            return false;
        }
    </script>
</body>
</html>
