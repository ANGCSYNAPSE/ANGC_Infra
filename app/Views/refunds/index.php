<?= view('layouts/header'); ?>

    <link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="<?= base_url('assets/js/config.js');?>"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

    <style>
        :root {
            --rf-bg:#f0f2f8; --rf-card:#fff; --rf-border:#e4e8f0; --rf-text:#1a1f36; --rf-muted:#6b7280;
            --rf-accent:#4f46e5; --rf-accent-soft:#eef2ff; --rf-green:#10b981; --rf-green-soft:#d1fae5;
            --rf-amber:#f59e0b; --rf-amber-soft:#fef3c7; --rf-red:#ef4444; --rf-red-soft:#fee2e2;
            --rf-blue:#3b82f6; --rf-blue-soft:#dbeafe; --rf-shadow:0 4px 16px rgba(0,0,0,.08);
            --rf-shadow-lg:0 12px 40px rgba(0,0,0,.12); --rf-radius:14px; --rf-radius-sm:9px;
        }
        body,.content-page{ font-family:'DM Sans',sans-serif !important; background:var(--rf-bg) !important; }
        .content{ padding:0 !important; }
        .rf-hero{ background:linear-gradient(135deg,#1e1b4b 0%,#312e81 55%,#4338ca 100%); padding:30px 32px 78px; }
        .rf-breadcrumb{ display:flex; gap:6px; font-size:12px; color:rgba(255,255,255,.55); margin-bottom:12px; }
        .rf-breadcrumb a{ color:rgba(255,255,255,.7); text-decoration:none; }
        .rf-hero-title{ font-size:26px; font-weight:700; color:#fff; margin:0 0 4px; letter-spacing:-.4px; }
        .rf-hero-sub{ font-size:13px; color:rgba(255,255,255,.6); margin:0; }
        .rf-body{ padding:0 32px 48px; margin-top:-52px; }
        @media (max-width:768px){ .rf-hero{padding:24px 16px 72px;} .rf-body{padding:0 16px 40px;} }

        .rf-stats{ display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:22px; }
        @media (max-width:1000px){ .rf-stats{grid-template-columns:repeat(2,1fr);} }
        @media (max-width:560px){ .rf-stats{grid-template-columns:1fr;} }
        .rf-stat{ background:var(--rf-card); border-radius:var(--rf-radius); padding:18px 20px; box-shadow:var(--rf-shadow); display:flex; align-items:center; gap:14px; }
        .rf-stat-ico{ width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0; }
        .rf-stat-ico.indigo{background:var(--rf-accent-soft);color:var(--rf-accent);} .rf-stat-ico.green{background:var(--rf-green-soft);color:var(--rf-green);}
        .rf-stat-ico.amber{background:var(--rf-amber-soft);color:#b45309;} .rf-stat-ico.red{background:var(--rf-red-soft);color:#b91c1c;}
        .rf-stat-val{ font-size:1.4rem; font-weight:700; color:var(--rf-text); font-variant-numeric:tabular-nums; line-height:1.1; }
        .rf-stat-lbl{ font-size:.72rem; font-weight:600; color:var(--rf-muted); text-transform:uppercase; letter-spacing:.05em; margin-top:2px; }

        .rf-card{ background:var(--rf-card); border-radius:var(--rf-radius); box-shadow:var(--rf-shadow); overflow:hidden; margin-bottom:22px; }
        .rf-card-head{ padding:16px 22px; border-bottom:1px solid var(--rf-border); display:flex; align-items:center; gap:9px; }
        .rf-card-title{ font-size:15px; font-weight:700; color:var(--rf-text); margin:0; display:flex; align-items:center; gap:8px; }
        .rf-card-title i{ color:var(--rf-accent); }

        .rf-table{ width:100%; border-collapse:separate; border-spacing:0; font-size:13px; }
        .rf-table thead th{ background:#f8f9fc; color:var(--rf-muted); font-size:10.5px; font-weight:700; text-transform:uppercase; letter-spacing:.05em; padding:11px 14px; border-bottom:1.5px solid var(--rf-border); text-align:left; white-space:nowrap; }
        .rf-table tbody td{ padding:12px 14px; border-bottom:1px solid var(--rf-border); color:var(--rf-text); vertical-align:middle; }
        .rf-table tbody tr:last-child td{ border-bottom:none; }
        .rf-table tbody tr:hover td{ background:#f8f9ff; }
        .mono{ font-family:'DM Mono',monospace; } .right{ text-align:right; } .num{ font-family:'DM Mono',monospace; font-variant-numeric:tabular-nums; }
        .code-chip{ font-family:'DM Mono',monospace; font-size:11.5px; font-weight:600; background:var(--rf-accent-soft); color:var(--rf-accent); padding:3px 9px; border-radius:20px; white-space:nowrap; }
        .ref-muted{ font-size:11px; color:var(--rf-muted); font-family:'DM Mono',monospace; }

        .st-badge{ display:inline-flex; align-items:center; gap:5px; font-size:11px; font-weight:600; padding:4px 10px; border-radius:20px; white-space:nowrap; text-transform:capitalize; }
        .st-badge.pending{ background:var(--rf-amber-soft); color:#92400e; }
        .st-badge.processing{ background:var(--rf-blue-soft); color:#1d4ed8; }
        .st-badge.completed{ background:var(--rf-green-soft); color:#065f46; }
        .st-badge.rejected,.st-badge.cancelled{ background:var(--rf-red-soft); color:#991b1b; }
        .src-badge{ font-size:10.5px; font-weight:700; padding:2px 8px; border-radius:20px; text-transform:capitalize; }
        .src-badge.refund{ background:var(--rf-accent-soft); color:#4338ca; }
        .src-badge.cancellation{ background:var(--rf-amber-soft); color:#92400e; }

        .rf-btn{ display:inline-flex; align-items:center; gap:5px; font-size:11.5px; font-weight:600; padding:6px 11px; border-radius:7px; border:1.5px solid transparent; cursor:pointer; transition:all .15s; }
        .rf-btn-pay{ background:var(--rf-green-soft); color:#065f46; border-color:#6ee7b7; } .rf-btn-pay:hover{ background:var(--rf-green); color:#fff; }
        .rf-btn-view{ background:var(--rf-accent-soft); color:var(--rf-accent); border-color:#c7d2fe; } .rf-btn-view:hover{ background:var(--rf-accent); color:#fff; }
        .rf-btn-init{ background:var(--rf-blue-soft); color:#1d4ed8; border-color:#93c5fd; } .rf-btn-init:hover:not(:disabled){ background:var(--rf-blue); color:#fff; }
        .rf-btn:disabled{ opacity:.5; cursor:not-allowed; }

        .held-pill{ display:inline-flex; align-items:center; gap:5px; font-size:11px; font-weight:600; padding:3px 9px; border-radius:20px; background:var(--rf-amber-soft); color:#92400e; }
        .empty{ text-align:center; color:var(--rf-muted); padding:26px; }

        .modal-content{ border:none; border-radius:16px; overflow:hidden; box-shadow:var(--rf-shadow-lg); font-family:'DM Sans',sans-serif; }
        .modal-header{ background:linear-gradient(135deg,#1e1b4b,#4338ca); border:none; padding:16px 22px; }
        .modal-title{ color:#fff; font-weight:700; font-size:15px; }
        .rf-form-label{ font-size:11.5px; font-weight:600; color:var(--rf-muted); text-transform:uppercase; letter-spacing:.04em; margin-bottom:5px; display:block; }
        .rf-input{ width:100%; border:1.5px solid var(--rf-border); border-radius:var(--rf-radius-sm); padding:10px 12px; font-size:13.5px; font-family:'DM Sans',sans-serif; outline:none; }
        .rf-input:focus{ border-color:var(--rf-accent); box-shadow:0 0 0 3px rgba(79,70,229,.12); }
    </style>
</head>

<body>
    <div id="wrapper">
        <?= view('layouts/topbar'); ?>
        <div class="left-side-menu"><div class="h-100" data-simplebar><?= view('layouts/sidemenu'); ?><div class="clearfix"></div></div></div>

        <div class="content-page">
            <div class="content">

                <div class="rf-hero">
                    <div class="rf-breadcrumb"><a href="<?= site_url('dashboard') ?>">angcINFRA</a><span>/</span><a href="<?= site_url('properties/soldlist') ?>">Properties</a><span>/</span><span>Refunds</span></div>
                    <h1 class="rf-hero-title">Refunds</h1>
                    <p class="rf-hero-sub">Track refund records, record payments, and monitor open commission liens</p>
                </div>

                <div class="rf-body">
                <?php
                    $uv = (int) session()->get('verified');
                    $isAdmin = in_array($uv, [4,8,9,10], true);
                ?>
                <?php if (session('error')): ?><div class="alert alert-danger"><?= esc(session('error')) ?></div><?php endif; ?>

                    <!-- STATS -->
                    <div class="rf-stats">
                        <div class="rf-stat"><div class="rf-stat-ico indigo"><i class="bi bi-receipt"></i></div><div><div class="rf-stat-val"><?= number_format($stats['count']) ?></div><div class="rf-stat-lbl">Total Refunds</div></div></div>
                        <div class="rf-stat"><div class="rf-stat-ico green"><i class="bi bi-cash-coin"></i></div><div><div class="rf-stat-val">₹<?= number_format($stats['refunded'],0) ?></div><div class="rf-stat-lbl">Refunded</div></div></div>
                        <div class="rf-stat"><div class="rf-stat-ico amber"><i class="bi bi-hourglass-split"></i></div><div><div class="rf-stat-val"><?= number_format($stats['pending']) ?></div><div class="rf-stat-lbl">Pending / Processing</div></div></div>
                        <div class="rf-stat"><div class="rf-stat-ico red"><i class="bi bi-lock"></i></div><div><div class="rf-stat-val">₹<?= number_format($stats['held'],0) ?></div><div class="rf-stat-lbl">Held (Locked + Liens)</div></div></div>
                    </div>

                    <?= view('partials/_project_scope', [
                            'projectScope'     => $projectScope     ?? null,
                            'projectScopeName' => $projectScopeName ?? 'All Projects',
                            'scopeProjects'    => $scopeProjects    ?? [],
                            'scopeIsMulti'     => $scopeIsMulti     ?? false,
                    ]) ?>

                    <!-- REFUNDS -->
                    <div class="rf-card">
                        <div class="rf-card-head"><h5 class="rf-card-title"><i class="bi bi-receipt-cutoff"></i> Refund Records</h5></div>
                        <div style="overflow-x:auto;">
                            <table class="rf-table">
                                <thead>
                                    <tr>
                                        <th>Refund</th><th>Sale</th><th>Owner</th><th>Project</th><th>Source</th><th class="right">Units</th>
                                        <th class="right">Paid</th><th class="right">Admin</th><th class="right">Comm. Recovered</th>
                                        <th class="right">Refundable</th><th class="right">Refunded</th><th class="right">Held</th>
                                        <th>Status</th><th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($refunds)): ?>
                                        <tr><td colspan="14" class="empty">No refund records yet.</td></tr>
                                    <?php else: foreach ($refunds as $r):
                                        $netDue   = max(0, (float)$r['amount_paid'] - (float)$r['admin_charges']);
                                        $payable  = max(0, (float)$r['amount_refundable'] - (float)$r['amount_refunded']);
                                        $held     = (float)$r['company_dues'];
                                        $canPay   = $isAdmin && !in_array($r['status'], ['completed','rejected','cancelled'], true) && $payable > 0.01;
                                    ?>
                                        <tr>
                                            <td><span class="code-chip"><?= esc($r['refund_code']) ?></span></td>
                                            <td class="mono"><?= esc($r['sale_id']) ?></td>
                                            <td><div style="font-weight:600;"><?= esc($r['owner_name'] ?: '—') ?></div><div class="ref-muted"><?= esc($r['owner_ref'] ?? '') ?></div></td>
                                            <td><?= esc($r['project_name'] ?? '—') ?></td>
                                            <td><span class="src-badge <?= esc($r['source']) ?>"><?= esc($r['source']) ?></span></td>
                                            <td class="right num"><?= (int)$r['units'] ?></td>
                                            <td class="right num">₹<?= number_format((float)$r['amount_paid'],2) ?></td>
                                            <td class="right num">₹<?= number_format((float)$r['admin_charges'],2) ?></td>
                                            <td class="right num">₹<?= number_format((float)$r['commission_recovered'],2) ?></td>
                                            <td class="right num">
                                                <?php if (($r['status'] ?? '') === 'pending'): ?>
                                                    ₹<?= number_format((float)($r['proposed_refundable'] ?? 0),2) ?>
                                                    <div style="font-size:9px;color:var(--rf-muted);font-weight:700;text-transform:uppercase;letter-spacing:.04em;">Proposed</div>
                                                <?php else: ?>
                                                    ₹<?= number_format((float)$r['amount_refundable'],2) ?>
                                                <?php endif; ?>
                                            </td>
                                            <td class="right num">₹<?= number_format((float)$r['amount_refunded'],2) ?></td>
                                            <td class="right"><?= $held > 0.01 ? '<span class="held-pill"><i class="bi bi-lock"></i> ₹'.number_format($held,2).'</span>' : '<span class="ref-muted">—</span>' ?></td>
                                            <td><span class="st-badge <?= esc($r['status']) ?>"><?= esc($r['status']) ?></span></td>
                                            <td>
                                                <?php $hasDoc = !empty($r['request_document']); ?>
                                                <div style="display:flex; gap:6px; flex-wrap:wrap;">
                                                    <button class="rf-btn rf-btn-view" type="button"
                                                            onclick="rfViewDetails(<?= (int)$r['id'] ?>)"><i class="bi bi-eye"></i> View</button>
                                                    <?php if ($isAdmin && $r['status'] === 'pending'): ?>
                                                    <button class="rf-btn rf-btn-init" type="button"
                                                            <?= $hasDoc ? '' : 'disabled title="Waiting for the customer to upload their signed documents"' ?>
                                                            onclick="rfInitiate('<?= esc($r['sale_id']) ?>', '<?= esc($r['refund_code']) ?>')">
                                                        <i class="bi bi-play-circle"></i> Initiate Refund
                                                    </button>
                                                    <?php endif; ?>
                                                    <?php if ($canPay): ?>
                                                    <button class="rf-btn rf-btn-pay" type="button"
                                                            onclick="rfOpenPay(<?= (int)$r['id'] ?>, '<?= esc($r['refund_code']) ?>', <?= number_format($payable,2,'.','') ?>)">
                                                        <i class="bi bi-cash-stack"></i> Record Payment
                                                    </button>
                                                    <?php endif; ?>
                                                    <?php if ($isAdmin && $r['status'] === 'pending'): ?>
                                                    <button class="rf-btn" type="button"
                                                            style="background:var(--rf-red-soft);color:#b91c1c;border-color:#fca5a5;"
                                                            onclick="rfReject(<?= (int)$r['id'] ?>, '<?= esc($r['refund_code']) ?>')">
                                                        <i class="bi bi-x-circle"></i> Reject
                                                    </button>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- OPEN LIENS -->
                    <div class="rf-card">
                        <div class="rf-card-head"><h5 class="rf-card-title"><i class="bi bi-lock"></i> Commission Liens &amp; Locks</h5>
                            <span style="margin-left:auto; font-size:12px; color:var(--rf-muted);">Locked = held while a request is under review · Recovering = taken from future commission</span>
                        </div>
                        <div style="overflow-x:auto;">
                            <table class="rf-table">
                                <thead>
                                    <tr><th>Member</th><th>Refund</th><th>Sale</th><th>State</th><th class="right">Lien</th><th class="right">Recovered</th><th class="right">Balance</th><th>Placed</th></tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($liens)): ?>
                                        <tr><td colspan="8" class="empty">No active liens. 🎉</td></tr>
                                    <?php else: foreach ($liens as $l):
                                        $bal = (float)$l['lien_amount'] - (float)$l['recovered_amount'];
                                        $isLocked = ($l['status'] === 'locked');
                                    ?>
                                        <tr>
                                            <td><div style="font-weight:600;"><?= esc($l['member_name'] ?: '—') ?></div><div class="ref-muted"><?= esc($l['ref_code'] ?? '') ?></div></td>
                                            <td><span class="code-chip"><?= esc($l['refund_code'] ?? '—') ?></span></td>
                                            <td class="mono"><?= esc($l['sale_id'] ?? '—') ?></td>
                                            <td>
                                                <?php if ($isLocked): ?>
                                                    <span class="st-badge processing"><i class="bi bi-lock-fill"></i> Locked (review)</span>
                                                <?php else: ?>
                                                    <span class="st-badge pending"><i class="bi bi-hourglass-split"></i> Recovering</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="right num">₹<?= number_format((float)$l['lien_amount'],2) ?></td>
                                            <td class="right num">₹<?= number_format((float)$l['recovered_amount'],2) ?></td>
                                            <td class="right num" style="font-weight:700;color:#b45309;">₹<?= number_format($bal,2) ?></td>
                                            <td class="ref-muted"><?= esc($l['placed_date'] ?? '') ?></td>
                                        </tr>
                                    <?php endforeach; endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div><!-- /.rf-body -->
            </div>
            <?= view('layouts/footer.php') ?>
        </div>
    </div>

    <!-- Mark Paid Modal -->
    <div class="modal fade" id="payModal" tabindex="-1" data-bs-backdrop="static" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title"><i class="bi bi-cash me-2"></i>Record Refund Payment</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
                <div class="modal-body" style="padding:22px;">
                    <div style="font-size:13px;color:var(--rf-muted);margin-bottom:14px;">Refund <strong id="pay_code" style="color:var(--rf-text);"></strong> · Releasable now: <strong id="pay_max_lbl" style="color:var(--rf-green);"></strong></div>
                    <input type="hidden" id="pay_refund_id">
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="rf-form-label">Amount (₹)</label>
                            <input type="number" step="0.01" min="0" class="rf-input" id="pay_amount">
                        </div>
                        <div class="col-6">
                            <label class="rf-form-label">Payment Channel</label>
                            <select class="rf-input" id="pay_method" onchange="rfPayMethodChange()">
                                <option value="" selected disabled>— Select —</option>
                                <option value="Cheque">Cheque</option>
                                <option value="NEFT">NEFT</option>
                                <option value="RTGS">RTGS</option>
                                <option value="IMPS">IMPS</option>
                                <option value="UPI">UPI</option>
                                <option value="Bank Transfer">Bank Transfer</option>
                            </select>
                            <div style="font-size:10.5px;color:var(--rf-muted);margin-top:4px;">Cash refunds are not permitted.</div>
                        </div>
                    </div>
                    <!-- Cheque-specific fields -->
                    <div id="pay_cheque_fields" class="row g-3" style="display:none;margin-top:2px;">
                        <div class="col-4">
                            <label class="rf-form-label">Cheque No.</label>
                            <input type="text" class="rf-input" id="pay_cheque_no" placeholder="Cheque number">
                        </div>
                        <div class="col-4">
                            <label class="rf-form-label">Bank</label>
                            <input type="text" class="rf-input" id="pay_bank" placeholder="Drawee bank">
                        </div>
                        <div class="col-4">
                            <label class="rf-form-label">Cheque Date</label>
                            <input type="date" class="rf-input" id="pay_inst_date">
                        </div>
                    </div>
                    <!-- Online-transfer field -->
                    <div id="pay_online_fields" style="display:none;margin-top:14px;">
                        <label class="rf-form-label">Transaction / UTR Reference</label>
                        <input type="text" class="rf-input" id="pay_ref" placeholder="UTR / transaction id">
                    </div>
                    <div style="margin-top:14px;">
                        <label class="rf-form-label">Note (optional)</label>
                        <input type="text" class="rf-input" id="pay_note" placeholder="e.g. first instalment">
                    </div>
                    <div id="pay_err" style="display:none;color:#b91c1c;font-size:12.5px;margin-top:12px;"></div>
                </div>
                <div class="modal-footer" style="border-top:1px solid var(--rf-border);background:#f8f9fc;padding:14px 20px;">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success btn-sm" id="pay_submit" onclick="rfSubmitPay()"><i class="bi bi-check2 me-1"></i>Record Payment</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Reject Refund Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1" data-bs-backdrop="static" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header" style="background:linear-gradient(135deg,#991b1b,#dc2626);">
                    <h5 class="modal-title"><i class="bi bi-exclamation-octagon me-2"></i>Reject Refund Request</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="padding:22px;">
                    <input type="hidden" id="reject_refund_id">
                    <div style="display:flex;gap:10px;align-items:flex-start;background:var(--rf-red-soft);border:1px solid #fecaca;border-radius:10px;padding:12px 14px;margin-bottom:18px;color:#991b1b;font-size:12.5px;line-height:1.55;">
                        <i class="bi bi-info-circle-fill" style="font-size:16px;margin-top:1px;"></i>
                        <div><strong>Important:</strong> Rejecting <strong id="reject_code">this refund</strong> releases the commission currently locked for review back to the uplines. This action cannot be undone.</div>
                    </div>
                    <label class="rf-form-label" for="reject_notes">Instructions for the member <span style="color:#dc2626;">*</span></label>
                    <textarea class="rf-input" id="reject_notes" rows="5" maxlength="2000"
                              placeholder="Explain why the refund cannot be processed and what the member should do next."></textarea>
                    <div style="display:flex;justify-content:space-between;gap:12px;margin-top:6px;font-size:11.5px;color:var(--rf-muted);">
                        <span>This message is saved on the refund record and sent to the member.</span>
                        <span id="reject_count">0 / 2000</span>
                    </div>
                    <div id="reject_err" style="display:none;color:#b91c1c;font-size:12.5px;margin-top:12px;"></div>
                </div>
                <div class="modal-footer" style="border-top:1px solid var(--rf-border);background:#f8f9fc;padding:14px 20px;">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Keep Refund</button>
                    <button type="button" class="btn btn-danger btn-sm" id="reject_submit" onclick="rfSubmitReject()"><i class="bi bi-x-circle me-1"></i>Reject &amp; Notify Member</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Details Modal -->
    <div class="modal fade" id="detModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title"><i class="bi bi-list-columns-reverse me-2"></i>Refund Detail — <span id="det_code"></span></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
                <div class="modal-body" style="padding:22px;background:var(--rf-bg);">
                    <div id="det_loading" class="empty"><div class="spinner-border text-primary"></div></div>
                    <div id="det_body" style="display:none;">
                        <!-- The request itself. Without this the modal was three
                             tables that are all empty until a refund is executed,
                             so a pending request showed nothing at all. -->
                        <div id="det_summary" style="margin-bottom:18px;"></div>
                        <div id="det_docinfo" style="margin-bottom:16px;"></div>
                        <h6 style="font-weight:700;margin:0 0 10px;">Refund Payments</h6>
                        <div class="rf-card" style="margin-bottom:18px;"><div style="overflow-x:auto;">
                            <table class="rf-table"><thead><tr><th>Date</th><th>Channel</th><th class="right">Amount</th><th>Reference</th><th>Recorded By</th></tr></thead>
                            <tbody id="det_pay"></tbody></table>
                        </div></div>
                        <h6 style="font-weight:700;margin:0 0 10px;">Commission Reversals</h6>
                        <div class="rf-card" style="margin-bottom:18px;"><div style="overflow-x:auto;">
                            <table class="rf-table"><thead><tr><th>Member</th><th>Type</th><th class="right">Original</th><th class="right">Recovered</th><th class="right">Lien</th><th>Status</th></tr></thead>
                            <tbody id="det_rev"></tbody></table>
                        </div></div>
                        <h6 style="font-weight:700;margin:0 0 10px;">Liens</h6>
                        <div class="rf-card"><div style="overflow-x:auto;">
                            <table class="rf-table"><thead><tr><th>Member</th><th>Type</th><th class="right">Lien</th><th class="right">Recovered</th><th class="right">Balance</th><th>Status</th></tr></thead>
                            <tbody id="det_lien"></tbody></table>
                        </div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?= view('layouts/offcanvas'); ?>
    <script src="<?= site_url('assets/js/vendor.min.js') ?>"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="<?= site_url('assets/js/app.js') ?>"></script>
    <script>
        "use strict";
        const RF_DETAILS = '<?= site_url('properties/refunds/details') ?>';
        const RF_MARKPAID = '<?= site_url('properties/refunds/mark-paid') ?>';
        const RF_REJECT = '<?= site_url('properties/refunds/reject') ?>';
        const RF_EXEC = '<?= site_url('properties/execute-refund') ?>';
        let RF_CSRF_NAME = '<?= csrf_token() ?>';
        let RF_CSRF_HASH = '<?= csrf_hash() ?>';
        // A toast shown just before location.reload() vanished with the page.
        // Keep it across the reload and show it once the list is back.
        function rfToastAfterReload(msg, tone){
            try { sessionStorage.setItem('rfToast', JSON.stringify({m: msg, t: tone || 'success'})); } catch (e) {}
            location.reload();
        }
        document.addEventListener('DOMContentLoaded', function () {
            try {
                const raw = sessionStorage.getItem('rfToast');
                if (raw) { sessionStorage.removeItem('rfToast'); const t = JSON.parse(raw); if (window.gsAlert) gsAlert(t.m, t.t, 9000); }
            } catch (e) {}
        });
        function rfINR(n){ const v=parseFloat(n); return isNaN(v)?'0.00':v.toLocaleString('en-IN',{minimumFractionDigits:2,maximumFractionDigits:2}); }

        // Initiate (execute) a refund: releases request-holds, claws back the
        // commission from the network, and moves the refund to "processing".
        async function rfInitiate(sale, code){
            if (!await gsConfirm({
                title:   'Initiate refund ' + code + '?',
                message: 'Refund ' + code + ' will be initiated for sale ' + sale + '.',
                detail:  "Confirm you have VERIFIED the customer's submitted documents. This recovers the distributed commission from the network and releases the refundable amount for payment.",
                tone: 'danger', okLabel: 'Initiate refund' })) return;
            const data = { sale_id: sale, source: 'refund' };
            data[RF_CSRF_NAME] = RF_CSRF_HASH;
            const busy = gsAlert('Initiating refund ' + code + '…', 'info', 60000);
            $.ajax({ url: RF_EXEC, method:'POST', data:data, dataType:'json',
                complete:function(){ if (busy && busy.remove) busy.remove(); },
                success:function(res){
                    if(res && res.csrfHash){ RF_CSRF_NAME=res.csrfName; RF_CSRF_HASH=res.csrfHash; }
                    if(res && res.status==='success'){ rfToastAfterReload('Refund ' + code + ' initiated — status is now Processing. ' + res.message + ' The member has been notified.', 'success'); }
                    else { gsAlert((res&&res.message)?res.message:'Could not initiate the refund.', 'danger'); }
                },
                error:function(){ gsAlert('Request failed. Try again.', 'danger'); }
            });
        }

        function rfPayMethodChange(){
            const m = $('#pay_method').val();
            const isCheque = (m === 'Cheque');
            $('#pay_cheque_fields').toggle(isCheque);
            $('#pay_online_fields').toggle(!!m && !isCheque);
        }

        function rfOpenPay(id, code, payable){
            $('#pay_refund_id').val(id);
            $('#pay_code').text(code);
            $('#pay_max_lbl').text('₹'+rfINR(payable));
            $('#pay_amount').val(payable.toFixed(2)).attr('max', payable);
            $('#pay_method').val('');
            $('#pay_cheque_no,#pay_bank,#pay_inst_date,#pay_ref,#pay_note').val('');
            $('#pay_cheque_fields,#pay_online_fields').hide();
            $('#pay_err').hide().text('');
            new bootstrap.Modal(document.getElementById('payModal')).show();
        }
        function rfSubmitPay(){
            const method = $('#pay_method').val();
            const reference = (method === 'Cheque') ? $('#pay_cheque_no').val() : $('#pay_ref').val();
            const data = {
                refund_id: $('#pay_refund_id').val(),
                amount: $('#pay_amount').val(),
                payment_method: method,
                reference: reference,
                bank_name: $('#pay_bank').val(),
                instrument_date: $('#pay_inst_date').val(),
                pay_notes: $('#pay_note').val()
            };
            data[RF_CSRF_NAME] = RF_CSRF_HASH;
            const $b = $('#pay_submit'); const orig = $b.html();
            $b.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');
            $.ajax({ url: RF_MARKPAID, method:'POST', data:data, dataType:'json',
                success:function(res){
                    if(res && res.csrfHash){ RF_CSRF_NAME=res.csrfName; RF_CSRF_HASH=res.csrfHash; }
                    if(res && res.status==='success'){ rfToastAfterReload(res.message + ' The member has been notified.', 'success'); }
                    else { $('#pay_err').show().text((res&&res.message)?res.message:'Could not record payment.'); $b.prop('disabled',false).html(orig); }
                },
                error:function(){ $('#pay_err').show().text('Request failed. Try again.'); $b.prop('disabled',false).html(orig); }
            });
        }

        function rfReject(id, code){
            $('#reject_refund_id').val(id);
            $('#reject_code').text(code);
            $('#reject_notes').val('');
            $('#reject_count').text('0 / 2000');
            $('#reject_err').hide().text('');
            $('#reject_submit').prop('disabled', false).html('<i class="bi bi-x-circle me-1"></i>Reject &amp; Notify Member');
            new bootstrap.Modal(document.getElementById('rejectModal')).show();
            window.setTimeout(function(){ $('#reject_notes').trigger('focus'); }, 250);
        }

        $('#reject_notes').on('input', function(){
            $('#reject_count').text(this.value.length + ' / 2000');
        });

        function rfSubmitReject(){
            const notes = $('#reject_notes').val().trim();
            if (!notes) {
                $('#reject_err').show().text('Please add clear instructions for the member before rejecting this refund.');
                $('#reject_notes').trigger('focus');
                return;
            }
            const data = { refund_id: $('#reject_refund_id').val(), notes: notes };
            data[RF_CSRF_NAME] = RF_CSRF_HASH;
            const $b = $('#reject_submit');
            const original = $b.html();
            $b.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Rejecting…');
            $.ajax({ url: RF_REJECT, method:'POST', data:data, dataType:'json',
                success:function(res){
                    if(res && res.csrfHash){ RF_CSRF_NAME=res.csrfName; RF_CSRF_HASH=res.csrfHash; }
                    if(res && res.status==='success'){ rfToastAfterReload(res.message + ' The member has been notified.', 'danger'); }
                    else { $('#reject_err').show().text((res&&res.message)?res.message:'Could not reject the refund.'); $b.prop('disabled',false).html(original); }
                },
                error:function(){ $('#reject_err').show().text('Request failed. Please try again.'); $b.prop('disabled',false).html(original); }
            });
        }

        function rfViewDetails(id){
            $('#det_loading').show(); $('#det_body').hide();
            $('#det_rev,#det_lien').empty(); $('#det_code').text('#'+id);
            new bootstrap.Modal(document.getElementById('detModal')).show();
            $.getJSON(RF_DETAILS + '/' + id, function(res){
                $('#det_loading').hide();
                if(!res || res.status!=='success'){ $('#det_body').show().html('<div class="empty">Could not load details.</div>'); return; }
                $('#det_code').text(res.refund.refund_code);

                // ── The request itself ────────────────────────────────────
                const r  = res.refund;
                const rs = (v) => (v === null || v === undefined || v === '') ? '—' : v;
                const money = (v) => '₹' + Number(v || 0).toLocaleString('en-IN', {minimumFractionDigits: 2});
                const cell = (label, value) =>
                    '<div><div style="font-size:11px;text-transform:uppercase;letter-spacing:.4px;color:#6b7280;">'
                    + label + '</div><div style="font-weight:700;color:#111827;margin-top:2px;">' + value + '</div></div>';

                const badge = {
                    pending:   '<span class="st-badge pending">Awaiting review</span>',
                    approved:  '<span class="st-badge completed">Approved</span>',
                    completed: '<span class="st-badge completed">Completed</span>',
                    rejected:  '<span class="st-badge rejected">Rejected</span>',
                    cancelled: '<span class="st-badge rejected">Cancelled</span>'
                }[String(r.status || '').toLowerCase()] || rs(r.status);

                $('#det_summary').html(
                    '<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:14px 18px;'
                  + 'background:#f8fafc;border:1px solid #e5e7eb;border-radius:10px;padding:14px 16px;">'
                  + cell('Member',    rs(r.member_name) + (r.member_ref ? ' <span style="font-weight:400;color:#6b7280;">(' + r.member_ref + ')</span>' : ''))
                  + cell('Project',   rs(r.project_name))
                  + cell('Sale',      rs(r.sale_id))
                  + cell('Units',     rs(r.units))
                  + cell('Paid',      money(r.amount_paid))
                  + cell('Owed by member', money(r.user_dues))
                  + cell('Requested', String(r.requested_at || '').substring(0, 16) || '—')
                  + cell('Status',    badge)
                  + '</div>'
                  // Until a refund is executed these figures are not yet worked
                  // out, and a row of zeros reads as "nothing to refund" rather
                  // than "not calculated yet".
                  + (String(r.status).toLowerCase() === 'pending'
                      ? '<div style="font-size:12px;color:#6b7280;margin-top:8px;">'
                        + 'The refundable amount, commission recovery and admin charges are worked out when the '
                        + 'refund is approved and executed — they are not calculated at request time.</div>'
                      : '')
                );
                // Supporting document + courier acknowledgement
                let di = '';
                if (res.docUrl) {
                    di += '<a href="'+res.docUrl+'" target="_blank" class="rf-btn rf-btn-view" style="text-decoration:none;"><i class="bi bi-file-earmark-pdf"></i> View Submitted Documents (PDF)</a>';
                } else {
                    di += '<span class="ref-muted">No document uploaded.</span>';
                }
                di += ' &nbsp; ' + (parseInt(res.refund.courier_acknowledged) === 1
                    ? '<span class="st-badge completed"><i class="bi bi-truck"></i> Courier acknowledged</span>'
                    : '<span class="st-badge pending">Courier not acknowledged</span>');
                $('#det_docinfo').html(di);

                // Payment ledger
                let pv='';
                (res.payments||[]).forEach(function(p){
                    const dt = (p.created_at||'').substring(0,10);
                    const detail = (p.method==='Cheque')
                        ? ('Cheque '+(p.reference||'—')+(p.bank_name?(' · '+p.bank_name):'')+(p.instrument_date?(' · '+p.instrument_date):''))
                        : ((p.reference?('Ref '+p.reference):'—'));
                    pv += '<tr><td class="ref-muted">'+dt+'</td>'
                       + '<td><span class="src-badge refund">'+(p.method||'')+'</span></td>'
                       + '<td class="right num">₹'+rfINR(p.amount)+'</td>'
                       + '<td>'+detail+'</td>'
                       + '<td class="ref-muted">'+(p.by_name||'')+'</td></tr>';
                });
                $('#det_pay').html(pv || ('<tr><td colspan="5" class="empty">'
                    + (String(r.status).toLowerCase() === 'pending'
                        ? 'No payment yet — this request has not been approved.'
                        : 'No payments recorded yet.') + '</td></tr>'));
                let rv='';
                (res.reversals||[]).forEach(function(c){
                    rv += '<tr><td>'+(c.member_name||'—')+' <span class="ref-muted">'+(c.ref_code||'')+'</span></td>'
                       + '<td style="text-transform:capitalize;">'+(c.income_type||'')+'</td>'
                       + '<td class="right num">₹'+rfINR(c.original_amount)+'</td>'
                       + '<td class="right num">₹'+rfINR(c.recovered_amount)+'</td>'
                       + '<td class="right num">₹'+rfINR(c.lien_amount)+'</td>'
                       + '<td><span class="st-badge '+(c.status==='reversed'?'completed':(c.status==='lien'?'pending':'processing'))+'">'+c.status+'</span></td></tr>';
                });
                $('#det_rev').html(rv || ('<tr><td colspan="6" class="empty">'
                    + (String(r.status).toLowerCase() === 'pending'
                        ? 'Commission is reversed when the refund is executed.'
                        : 'No reversals.') + '</td></tr>'));
                let lv='';
                (res.liens||[]).forEach(function(l){
                    const bal=(parseFloat(l.lien_amount)-parseFloat(l.recovered_amount));
                    lv += '<tr><td>'+(l.member_name||'—')+' <span class="ref-muted">'+(l.ref_code||'')+'</span></td>'
                       + '<td style="text-transform:capitalize;">'+(l.income_type||'')+'</td>'
                       + '<td class="right num">₹'+rfINR(l.lien_amount)+'</td>'
                       + '<td class="right num">₹'+rfINR(l.recovered_amount)+'</td>'
                       + '<td class="right num">₹'+rfINR(bal)+'</td>'
                       + '<td><span class="st-badge '+(l.status==='cleared'?'completed':'pending')+'">'+l.status+'</span></td></tr>';
                });
                $('#det_lien').html(lv || ('<tr><td colspan="6" class="empty">'
                    + (String(r.status).toLowerCase() === 'pending'
                        ? 'Liens are placed when the refund is executed.'
                        : 'No liens.') + '</td></tr>'));
                $('#det_body').show();
            }).fail(function(){ $('#det_loading').hide(); $('#det_body').show().html('<div class="empty">Request failed.</div>'); });
        }
    </script>
</body>
</html>
