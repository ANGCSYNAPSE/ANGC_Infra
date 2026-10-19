<?= view('layouts/header'); ?>

    <link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="<?= base_url('assets/js/config.js');?>"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

<style>
.pp-card      { background:#fff; border:1px solid #e6e9ef; border-radius:12px; margin-bottom:18px; }
.pp-head      { display:flex; align-items:center; gap:12px; padding:14px 18px; border-bottom:1px solid #eef1f5; }
.pp-head h5   { margin:0; font-size:.98rem; font-weight:700; font-family:var(--font,inherit); }
.pp-code      { font-family:'DM Mono',monospace; font-size:.72rem; color:#6c757d; background:#f4f6fa;
                padding:2px 8px; border-radius:20px; }
.pp-ver       { font-size:.7rem; color:#6c757d; }
.pp-off       { opacity:.55; }
.pp-body      { padding:16px 18px; }
.pp-grid      { display:grid; grid-template-columns:repeat(auto-fit,minmax(190px,1fr)); gap:14px; }
.pp-f label   { display:block; font-size:.72rem; font-weight:600; color:#5a6472; margin-bottom:4px; }
.pp-f input, .pp-f select {
    width:100%; padding:7px 10px; border:1px solid #d8dee7; border-radius:7px; font-size:.84rem; }
.pp-sub       { font-size:.7rem; color:#8a93a0; margin-top:3px; }
.pp-band      { display:flex; gap:8px; align-items:center; margin-bottom:6px; }
.pp-band input{ flex:1; }
.pp-sect      { margin-top:16px; padding-top:14px; border-top:1px dashed #e6e9ef; }
.pp-sect h6   { font-size:.78rem; font-weight:700; color:#3d4552; margin:0 0 10px; text-transform:uppercase;
                letter-spacing:.4px; }
.pp-preview   { background:#f8fafc; border:1px solid #e6e9ef; border-radius:9px; padding:12px 14px; font-size:.8rem; }
.pp-preview table { width:100%; }
.pp-preview td    { padding:3px 0; }
.pp-preview td:last-child { text-align:right; font-weight:700; font-family:'DM Mono',monospace; }
.pp-warn      { background:#fff4e5; border:1px solid #ffd9a0; color:#8a5a00; border-radius:8px;
                padding:9px 12px; font-size:.78rem; margin-top:10px; }
.pp-hist      { font-size:.74rem; color:#6c757d; padding:8px 18px 14px; }
.pp-hist code { font-family:'DM Mono',monospace; }
.pp-actions   { display:flex; gap:8px; align-items:center; margin-top:16px; }
.pp-note      { background:#eef4ff; border:1px solid #cfe0ff; color:#234; border-radius:9px;
                padding:11px 14px; font-size:.8rem; margin-bottom:18px; }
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

                <?= view('layouts/settingshead', [
                        'heroTitle'     => 'Payment Plans',
                        'heroSub'       => 'What each plan charges today, what it finances, and when the rest is due',
                        'activeSetting' => 'paymentplans',
                ]) ?>

                <div class="container-fluid" style="max-width:1180px;">

                    <?php if (session('success')): ?>
                        <div class="alert alert-success"><?= esc(session('success')) ?></div>
                    <?php endif; ?>
                    <?php if (session('error')): ?>
                        <div class="alert alert-danger"><?= esc(session('error')) ?></div>
                    <?php endif; ?>

                    <div class="pp-note">
                        <strong>Changing money creates a new version.</strong> The old one is kept and stays
                        readable, because purchases were made under it — and those purchases keep their own
                        copy of the terms regardless, so nothing you do here can alter what a member was
                        already charged. Renaming a plan or reordering the tabs edits in place.
                    </div>

                    <!-- Project chooser: plans are per project. -->
                    <form method="get" action="<?= site_url('settings/paymentplans') ?>" class="mb-3">
                        <div class="pp-f" style="max-width:320px;">
                            <label>Project</label>
                            <select name="project" onchange="this.form.submit()">
                                <?php foreach ($projects as $pr): ?>
                                    <option value="<?= (int) $pr['id'] ?>" <?= (int) $pr['id'] === (int) $projectId ? 'selected' : '' ?>>
                                        <?= esc($pr['project_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </form>

                    <!-- How this project's plan panels are drawn on the purchase page.
                         Per project so the new renderer can be compared against the
                         old panels before those are removed. -->
                    <form method="post" action="<?= site_url('settings/paymentplans/render-mode') ?>"
                          class="pp-card" style="margin-bottom:18px;">
                        <?= csrf_field() ?>
                        <input type="hidden" name="project_id" value="<?= (int) $projectId ?>">
                        <div class="pp-body" style="display:flex;align-items:center;gap:16px;flex-wrap:wrap;">
                            <div style="flex:1;min-width:280px;">
                                <div style="font-weight:700;font-size:.88rem;">How the purchase page draws these plans</div>
                                <div class="pp-sub" style="margin-top:4px;">
                                    <?= $genericRender
                                        ? 'Built from the plan terms — a plan you add here appears on the purchase page with no code change, and the wording follows what you set above.'
                                        : 'The original hand-written panels. They show the four plans this site launched with, and their wording is fixed in the page rather than taken from the terms above.' ?>
                                </div>
                            </div>
                            <div class="pp-f" style="min-width:190px;">
                                <label>Panels</label>
                                <select name="generic" onchange="this.form.submit()">
                                    <option value="0" <?= $genericRender ? '' : 'selected' ?>>Original panels</option>
                                    <option value="1" <?= $genericRender ? 'selected' : '' ?>>Built from plan terms</option>
                                </select>
                            </div>
                        </div>
                        <?php if ($genericRender): ?>
                            <div class="pp-hist">
                                Worth comparing against another project still on the original panels —
                                both compute from the same figures, so any difference is a fault worth reporting.
                            </div>
                        <?php endif; ?>
                    </form>

                    <?php if (empty($plans)): ?>
                        <div class="alert alert-warning">
                            This project has no plans yet. Until it does, the purchase page falls back to the
                            built-in defaults, so members can still buy — but nothing here will change what
                            they are offered. Run <code>plan_catalogue_seed.sql</code> to create them.
                        </div>
                    <?php endif; ?>

                    <!-- ── Add a plan ─────────────────────────────────────────
                         Same field names as the edit forms above, so the live
                         preview and the save gate behave identically here. -->
                    <form method="post" action="<?= site_url('settings/paymentplans/create') ?>"
                          class="pp-card" data-plan="new" id="pp-new">
                        <?= csrf_field() ?>
                        <input type="hidden" name="project_id" value="<?= (int) $projectId ?>">

                        <div class="pp-head">
                            <h5>Add a plan</h5>
                            <button type="button" class="btn btn-sm btn-outline-primary ms-auto" id="pp-new-toggle">Open</button>
                        </div>

                        <div class="pp-body" id="pp-new-body" style="display:none;">
                            <?php if (! $genericRender): ?>
                                <div class="pp-warn">
                                    This project still uses the original hand-written panels, which exist only for
                                    the four plans it launched with. A plan under a new code would be created but
                                    never shown to members. Switch the setting at the top of this page to
                                    <strong>Built from plan terms</strong> first.
                                </div>
                            <?php endif; ?>

                            <div class="pp-grid">
                                <div class="pp-f">
                                    <label>Code</label>
                                    <input type="text" name="new_code" placeholder="e.g. sixmonth" maxlength="16">
                                    <div class="pp-sub">Lowercase, no spaces. Permanent — it identifies the plan.</div>
                                </div>
                                <div class="pp-f">
                                    <label>Name shown to members</label>
                                    <input type="text" name="label" placeholder="e.g. 6-Month Plan">
                                </div>
                                <div class="pp-f">
                                    <label>Tab caption</label>
                                    <input type="text" name="subtitle" placeholder="e.g. 6 instalments">
                                </div>
                                <div class="pp-f">
                                    <label>Offered?</label>
                                    <select name="is_active">
                                        <option value="1">Yes</option>
                                        <option value="0" selected>Not yet</option>
                                    </select>
                                    <div class="pp-sub">Leave off until you have priced it below</div>
                                </div>
                            </div>

                            <div class="pp-sect">
                                <h6>Paid today</h6>
                                <div class="pp-grid">
                                    <div class="pp-f">
                                        <label>How it is decided</label>
                                        <select name="dp_type" class="dp-type">
                                            <option value="fixed">A fixed amount</option>
                                            <option value="bracket">By quantity band</option>
                                            <option value="member_choice">The member chooses</option>
                                        </select>
                                    </div>
                                    <div class="pp-f dp-fixed">
                                        <label>Amount (₹)</label>
                                        <input type="number" name="dp_amount" value="21000">
                                    </div>
                                    <div class="pp-f dp-choice" style="display:none;">
                                        <label>Least they may pay (₹)</label>
                                        <input type="number" name="dp_min" value="91000">
                                    </div>
                                </div>
                                <div class="dp-bracket" style="display:none;margin-top:12px;">
                                    <label style="font-size:.72rem;font-weight:600;color:#5a6472;">Bands — up to N units, pay ₹X</label>
                                    <div class="pp-band">
                                        <input type="number" name="band_upto[]" value="3">
                                        <span style="font-size:.75rem;color:#8a93a0;">units →</span>
                                        <input type="number" name="band_amount[]" value="21000">
                                    </div>
                                    <div class="pp-band">
                                        <input type="number" name="band_upto[]" placeholder="no limit">
                                        <span style="font-size:.75rem;color:#8a93a0;">units →</span>
                                        <input type="number" name="band_amount[]" value="91000">
                                    </div>
                                    <div class="pp-sub">Leave the last band's limit blank — it catches every larger purchase.</div>
                                </div>
                            </div>

                            <div class="pp-sect">
                                <h6>The rest</h6>
                                <div class="pp-grid">
                                    <div class="pp-f">
                                        <label>How it is repaid</label>
                                        <select name="inst_type" class="inst-type">
                                            <option value="series">Equal instalments</option>
                                            <option value="explicit">Named due dates</option>
                                            <option value="none">Nothing left to pay</option>
                                        </select>
                                    </div>
                                    <div class="pp-f inst-series">
                                        <label>How many</label>
                                        <input type="number" name="series_count" value="6">
                                    </div>
                                    <div class="pp-f inst-series">
                                        <label>How often</label>
                                        <select name="series_every">
                                            <option value="month" selected>Monthly</option>
                                            <option value="week">Weekly</option>
                                            <option value="year">Yearly</option>
                                        </select>
                                    </div>
                                    <div class="pp-f inst-series">
                                        <label>First one, days out</label>
                                        <input type="number" name="series_first_offset" value="30">
                                    </div>
                                </div>
                                <div class="inst-explicit" style="display:none;margin-top:12px;">
                                    <label style="font-size:.72rem;font-weight:600;color:#5a6472;">Due dates — by day N, this much of the balance is paid</label>
                                    <div class="pp-band">
                                        <input type="number" name="inst_offset[]" value="45">
                                        <span style="font-size:.75rem;color:#8a93a0;">days →</span>
                                        <input type="number" name="inst_share[]" step="0.01" value="0.5">
                                    </div>
                                    <div class="pp-band">
                                        <input type="number" name="inst_offset[]" value="90">
                                        <span style="font-size:.75rem;color:#8a93a0;">days →</span>
                                        <input type="number" name="inst_share[]" step="0.01" value="1">
                                    </div>
                                    <div class="pp-sub">Cumulative. The last must be 1.0.</div>
                                </div>
                            </div>

                            <div class="pp-sect">
                                <h6>Charges</h6>
                                <div class="pp-grid">
                                    <div class="pp-f">
                                        <label>Interest</label>
                                        <select name="interest_type" class="int-type">
                                            <option value="none" selected>None</option>
                                            <option value="flat_annual">Flat, per year</option>
                                        </select>
                                    </div>
                                    <div class="pp-f int-rate" style="display:none;">
                                        <label>Rate</label>
                                        <input type="number" name="interest_rate" step="0.0001" value="0.12">
                                        <div class="pp-sub">0.12 means 12%</div>
                                    </div>
                                    <div class="pp-f">
                                        <label>Admin fee</label>
                                        <select name="fee_type" class="fee-type">
                                            <option value="none" selected>None</option>
                                            <option value="flat">A fixed amount</option>
                                            <option value="percent">A percentage</option>
                                            <option value="bracket_or_percent">Per unit, then a percentage</option>
                                        </select>
                                    </div>
                                    <div class="pp-f fee-flat" style="display:none;">
                                        <label>Amount (₹)</label>
                                        <input type="number" name="fee_amount" value="0">
                                    </div>
                                    <div class="pp-f fee-pct" style="display:none;">
                                        <label>Rate</label>
                                        <input type="number" name="fee_rate" step="0.0001" value="0.02">
                                    </div>
                                    <div class="pp-f fee-mix" style="display:none;">
                                        <label>Per unit up to</label>
                                        <input type="number" name="fee_upto_qty" value="3">
                                    </div>
                                    <div class="pp-f fee-mix" style="display:none;">
                                        <label>Per unit (₹)</label>
                                        <input type="number" name="fee_per_unit" value="3000">
                                    </div>
                                    <div class="pp-f fee-mix" style="display:none;">
                                        <label>Above that</label>
                                        <input type="number" name="fee_percent_above" step="0.0001" value="0.02">
                                    </div>
                                </div>
                            </div>

                            <div class="pp-sect">
                                <h6>Rules</h6>
                                <div class="pp-grid">
                                    <div class="pp-f">
                                        <label>Least units</label>
                                        <input type="number" name="min_qty" value="1">
                                    </div>
                                    <div class="pp-f">
                                        <label>Most units</label>
                                        <input type="number" name="max_qty" placeholder="no limit">
                                    </div>
                                    <div class="pp-f">
                                        <label>Discounts apply to</label>
                                        <select name="discount_rule">
                                            <option value="on_balance" selected>The balance</option>
                                            <option value="on_today">Today's payment</option>
                                        </select>
                                    </div>
                                    <div class="pp-f">
                                        <label>Overdue after (days)</label>
                                        <input type="number" name="overdue_window_days" value="30">
                                    </div>
                                    <div class="pp-f">
                                        <label>ROI multiplier</label>
                                        <input type="number" name="roi_multiplier" step="0.0001" placeholder="blank if none">
                                    </div>
                                </div>
                            </div>

                            <div class="pp-sect">
                                <h6>What a member would pay</h6>
                                <div class="pp-grid" style="max-width:420px;">
                                    <div class="pp-f">
                                        <label>Units</label>
                                        <input type="number" class="sample-qty" value="5" min="1">
                                    </div>
                                    <div class="pp-f">
                                        <label>Total price (₹)</label>
                                        <input type="number" class="sample-gross" value="550000">
                                    </div>
                                </div>
                                <div class="pp-preview mt-2 preview-box">
                                    <em style="color:#8a93a0;">Fill the fields above to price it.</em>
                                </div>
                            </div>

                            <div class="pp-actions">
                                <button type="submit" class="btn btn-primary btn-sm">Create the plan</button>
                                <button type="button" class="btn btn-outline-secondary btn-sm btn-preview">Price it</button>
                            </div>
                        </div>
                    </form>

                    <?php foreach ($plans as $plan):
                        $t  = json_decode((string) $plan['terms'], true) ?: [];
                        $el = json_decode((string) $plan['eligibility'], true) ?: [];
                        $dp = $t['down_payment'] ?? ['type' => 'none'];
                        $in = $t['instalments']  ?? ['type' => 'none'];
                        $ir = $t['interest']     ?? ['type' => 'none'];
                        $fe = $t['admin_fee']    ?? ['type' => 'none'];
                        $id = (int) $plan['id'];
                    ?>
                    <form method="post" action="<?= site_url('settings/paymentplans/save') ?>"
                          class="pp-card <?= ((int) $plan['is_active']) === 1 ? '' : 'pp-off' ?>" data-plan="<?= $id ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="plan_id" value="<?= $id ?>">
                        <input type="hidden" name="code"    value="<?= esc($plan['code']) ?>">

                        <div class="pp-head">
                            <h5><?= esc($plan['label']) ?></h5>
                            <span class="pp-code"><?= esc($plan['code']) ?></span>
                            <span class="pp-ver">version <?= (int) $plan['version'] ?></span>
                            <?php if (((int) $plan['is_active']) !== 1): ?>
                                <span class="badge bg-secondary">not offered</span>
                            <?php endif; ?>
                        </div>

                        <div class="pp-body">
                            <div class="pp-grid">
                                <div class="pp-f">
                                    <label>Name shown to members</label>
                                    <input type="text" name="label" value="<?= esc($plan['label']) ?>">
                                </div>
                                <div class="pp-f">
                                    <label>Tab caption</label>
                                    <input type="text" name="subtitle" value="<?= esc($plan['subtitle'] ?? '') ?>">
                                    <div class="pp-sub">Small text under the plan's name</div>
                                </div>
                                <div class="pp-f">
                                    <label>Order</label>
                                    <input type="number" name="display_order" value="<?= (int) $plan['display_order'] ?>">
                                </div>
                                <div class="pp-f">
                                    <label>Offered?</label>
                                    <select name="is_active">
                                        <option value="1" <?= ((int) $plan['is_active']) === 1 ? 'selected' : '' ?>>Yes</option>
                                        <option value="0" <?= ((int) $plan['is_active']) === 0 ? 'selected' : '' ?>>No</option>
                                    </select>
                                </div>
                            </div>

                            <!-- ── Paid today ─────────────────────────────── -->
                            <div class="pp-sect">
                                <h6>Paid today</h6>
                                <div class="pp-grid">
                                    <div class="pp-f">
                                        <label>How it is decided</label>
                                        <select name="dp_type" class="dp-type">
                                            <option value="fixed"         <?= ($dp['type'] ?? '') === 'fixed' ? 'selected' : '' ?>>A fixed amount</option>
                                            <option value="bracket"       <?= ($dp['type'] ?? '') === 'bracket' ? 'selected' : '' ?>>By quantity band</option>
                                            <option value="member_choice" <?= ($dp['type'] ?? '') === 'member_choice' ? 'selected' : '' ?>>The member chooses</option>
                                            <option value="setting"       <?= ($dp['type'] ?? '') === 'setting' ? 'selected' : '' ?>>From a system setting</option>
                                        </select>
                                    </div>

                                    <div class="pp-f dp-fixed" style="<?= ($dp['type'] ?? '') === 'fixed' ? '' : 'display:none' ?>">
                                        <label>Amount (₹)</label>
                                        <input type="number" name="dp_amount" step="1" value="<?= (float) ($dp['amount'] ?? 0) ?>">
                                    </div>

                                    <div class="pp-f dp-choice" style="<?= ($dp['type'] ?? '') === 'member_choice' ? '' : 'display:none' ?>">
                                        <label>Least they may pay (₹)</label>
                                        <input type="number" name="dp_min" step="1" value="<?= (float) ($dp['min'] ?? 0) ?>">
                                        <div class="pp-sub">Capped at the total, so a small purchase stays payable</div>
                                    </div>

                                    <div class="pp-f dp-setting" style="<?= ($dp['type'] ?? '') === 'setting' ? '' : 'display:none' ?>">
                                        <label>Setting key</label>
                                        <input type="text" name="dp_setting_key" value="<?= esc($dp['key'] ?? '') ?>">
                                    </div>
                                </div>

                                <div class="dp-bracket" style="<?= ($dp['type'] ?? '') === 'bracket' ? '' : 'display:none' ?>; margin-top:12px;">
                                    <label style="font-size:.72rem;font-weight:600;color:#5a6472;">Bands — up to N units, pay ₹X</label>
                                    <?php foreach (($dp['brackets'] ?? [[null, 0]]) as $band): ?>
                                        <div class="pp-band">
                                            <input type="number" name="band_upto[]" placeholder="no limit"
                                                   value="<?= $band[0] === null ? '' : (int) $band[0] ?>">
                                            <span style="font-size:.75rem;color:#8a93a0;">units →</span>
                                            <input type="number" name="band_amount[]" value="<?= (float) $band[1] ?>">
                                        </div>
                                    <?php endforeach; ?>
                                    <div class="pp-sub">Leave the last band's limit blank — it catches every larger purchase.</div>
                                </div>
                            </div>

                            <!-- ── The rest ──────────────────────────────── -->
                            <div class="pp-sect">
                                <h6>The rest</h6>
                                <div class="pp-grid">
                                    <div class="pp-f">
                                        <label>How it is repaid</label>
                                        <select name="inst_type" class="inst-type">
                                            <option value="none"     <?= ($in['type'] ?? '') === 'none' ? 'selected' : '' ?>>Nothing left to pay</option>
                                            <option value="explicit" <?= ($in['type'] ?? '') === 'explicit' ? 'selected' : '' ?>>Named due dates</option>
                                            <option value="series"   <?= ($in['type'] ?? '') === 'series' ? 'selected' : '' ?>>Equal instalments</option>
                                        </select>
                                    </div>
                                    <div class="pp-f inst-series" style="<?= ($in['type'] ?? '') === 'series' ? '' : 'display:none' ?>">
                                        <label>How many</label>
                                        <input type="number" name="series_count" value="<?= (int) ($in['count'] ?? 12) ?>">
                                    </div>
                                    <div class="pp-f inst-series" style="<?= ($in['type'] ?? '') === 'series' ? '' : 'display:none' ?>">
                                        <label>How often</label>
                                        <select name="series_every">
                                            <?php foreach (['week' => 'Weekly', 'month' => 'Monthly', 'year' => 'Yearly'] as $k => $v): ?>
                                                <option value="<?= $k ?>" <?= ($in['every'] ?? 'month') === $k ? 'selected' : '' ?>><?= $v ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="pp-f inst-series" style="<?= ($in['type'] ?? '') === 'series' ? '' : 'display:none' ?>">
                                        <label>First one, days out</label>
                                        <input type="number" name="series_first_offset" value="<?= (int) ($in['first_offset_days'] ?? 30) ?>">
                                    </div>
                                </div>

                                <div class="inst-explicit" style="<?= ($in['type'] ?? '') === 'explicit' ? '' : 'display:none' ?>; margin-top:12px;">
                                    <label style="font-size:.72rem;font-weight:600;color:#5a6472;">Due dates — by day N, this much of the balance is paid</label>
                                    <?php foreach (($in['items'] ?? [['offset_days' => 30, 'share' => 1]]) as $item): ?>
                                        <div class="pp-band">
                                            <input type="number" name="inst_offset[]" value="<?= (int) $item['offset_days'] ?>">
                                            <span style="font-size:.75rem;color:#8a93a0;">days →</span>
                                            <input type="number" name="inst_share[]" step="0.01" min="0" max="1" value="<?= (float) $item['share'] ?>">
                                            <span style="font-size:.75rem;color:#8a93a0;">of it</span>
                                        </div>
                                    <?php endforeach; ?>
                                    <div class="pp-sub">Cumulative: 0.5 then 1.0 means half by the first date, the rest by the second. The last must be 1.0.</div>
                                </div>
                            </div>

                            <!-- ── Charges ───────────────────────────────── -->
                            <div class="pp-sect">
                                <h6>Charges</h6>
                                <div class="pp-grid">
                                    <div class="pp-f">
                                        <label>Interest</label>
                                        <select name="interest_type" class="int-type">
                                            <option value="none"        <?= ($ir['type'] ?? '') === 'none' ? 'selected' : '' ?>>None</option>
                                            <option value="flat_annual" <?= ($ir['type'] ?? '') === 'flat_annual' ? 'selected' : '' ?>>Flat, per year</option>
                                        </select>
                                    </div>
                                    <div class="pp-f int-rate" style="<?= ($ir['type'] ?? '') === 'flat_annual' ? '' : 'display:none' ?>">
                                        <label>Rate</label>
                                        <input type="number" name="interest_rate" step="0.0001" value="<?= (float) ($ir['rate'] ?? 0) ?>">
                                        <div class="pp-sub">0.12 means 12%</div>
                                    </div>
                                    <div class="pp-f">
                                        <label>Admin fee</label>
                                        <select name="fee_type" class="fee-type">
                                            <option value="none"               <?= ($fe['type'] ?? '') === 'none' ? 'selected' : '' ?>>None</option>
                                            <option value="flat"               <?= ($fe['type'] ?? '') === 'flat' ? 'selected' : '' ?>>A fixed amount</option>
                                            <option value="percent"            <?= ($fe['type'] ?? '') === 'percent' ? 'selected' : '' ?>>A percentage</option>
                                            <option value="bracket_or_percent" <?= ($fe['type'] ?? '') === 'bracket_or_percent' ? 'selected' : '' ?>>Per unit, then a percentage</option>
                                        </select>
                                    </div>
                                    <div class="pp-f fee-flat" style="<?= ($fe['type'] ?? '') === 'flat' ? '' : 'display:none' ?>">
                                        <label>Amount (₹)</label>
                                        <input type="number" name="fee_amount" value="<?= (float) ($fe['amount'] ?? 0) ?>">
                                    </div>
                                    <div class="pp-f fee-pct" style="<?= ($fe['type'] ?? '') === 'percent' ? '' : 'display:none' ?>">
                                        <label>Rate</label>
                                        <input type="number" name="fee_rate" step="0.0001" value="<?= (float) ($fe['rate'] ?? 0) ?>">
                                    </div>
                                    <div class="pp-f fee-mix" style="<?= ($fe['type'] ?? '') === 'bracket_or_percent' ? '' : 'display:none' ?>">
                                        <label>Per unit up to</label>
                                        <input type="number" name="fee_upto_qty" value="<?= (int) ($fe['per_unit_upto']['qty'] ?? 3) ?>">
                                    </div>
                                    <div class="pp-f fee-mix" style="<?= ($fe['type'] ?? '') === 'bracket_or_percent' ? '' : 'display:none' ?>">
                                        <label>Per unit (₹)</label>
                                        <input type="number" name="fee_per_unit" value="<?= (float) ($fe['per_unit_upto']['amount'] ?? 0) ?>">
                                    </div>
                                    <div class="pp-f fee-mix" style="<?= ($fe['type'] ?? '') === 'bracket_or_percent' ? '' : 'display:none' ?>">
                                        <label>Above that</label>
                                        <input type="number" name="fee_percent_above" step="0.0001" value="<?= (float) ($fe['percent_above'] ?? 0) ?>">
                                    </div>
                                </div>
                            </div>

                            <!-- ── Rules ─────────────────────────────────── -->
                            <div class="pp-sect">
                                <h6>Rules</h6>
                                <div class="pp-grid">
                                    <div class="pp-f">
                                        <label>Least units</label>
                                        <input type="number" name="min_qty" value="<?= (int) ($el['min_qty'] ?? 1) ?>">
                                    </div>
                                    <div class="pp-f">
                                        <label>Most units</label>
                                        <input type="number" name="max_qty" value="<?= $el['max_qty'] === null || !isset($el['max_qty']) ? '' : (int) $el['max_qty'] ?>">
                                        <div class="pp-sub">Blank means no limit</div>
                                    </div>
                                    <div class="pp-f">
                                        <label>Discounts apply to</label>
                                        <select name="discount_rule">
                                            <option value="on_balance" <?= ($t['discount_rule'] ?? '') === 'on_balance' ? 'selected' : '' ?>>The balance</option>
                                            <option value="on_today"   <?= ($t['discount_rule'] ?? '') === 'on_today' ? 'selected' : '' ?>>Today's payment</option>
                                        </select>
                                        <div class="pp-sub">A credit note always comes off today</div>
                                    </div>
                                    <div class="pp-f">
                                        <label>Overdue after (days)</label>
                                        <input type="number" name="overdue_window_days" value="<?= (int) ($t['overdue_window_days'] ?? 30) ?>">
                                        <div class="pp-sub">When penalties start</div>
                                    </div>
                                    <div class="pp-f">
                                        <label>ROI multiplier</label>
                                        <input type="number" name="roi_multiplier" step="0.0001"
                                               value="<?= $t['roi_multiplier'] === null || !isset($t['roi_multiplier']) ? '' : (float) $t['roi_multiplier'] ?>">
                                        <div class="pp-sub">Blank if ROI codes do not apply</div>
                                    </div>
                                </div>
                            </div>

                            <!-- ── Preview ───────────────────────────────── -->
                            <div class="pp-sect">
                                <h6>What a member would pay</h6>
                                <div class="pp-grid" style="max-width:420px;">
                                    <div class="pp-f">
                                        <label>Units</label>
                                        <input type="number" class="sample-qty" value="5" min="1">
                                    </div>
                                    <div class="pp-f">
                                        <label>Total price (₹)</label>
                                        <input type="number" class="sample-gross" value="550000">
                                    </div>
                                </div>
                                <div class="pp-preview mt-2 preview-box">
                                    <em style="color:#8a93a0;">Change anything above to price it.</em>
                                </div>
                            </div>

                            <div class="pp-actions">
                                <button type="submit" class="btn btn-primary btn-sm">Save</button>
                                <button type="button" class="btn btn-outline-secondary btn-sm btn-preview">Price it</button>
                                <span class="save-hint" style="font-size:.75rem;color:#8a93a0;"></span>
                            </div>
                        </div>

                        <?php if (!empty($history[$plan['code']])): ?>
                            <div class="pp-hist">
                                <strong>Earlier versions:</strong>
                                <?php foreach ($history[$plan['code']] as $h): ?>
                                    <code>v<?= (int) $h['version'] ?></code>
                                <?php endforeach; ?>
                                — kept because purchases were made under them.
                            </div>
                        <?php endif; ?>
                    </form>
                    <?php endforeach; ?>

                    <?= view('layouts/settingsfoot') ?>

                </div>
            </div> <!-- content -->
            <?= view('layouts/footer.php') ?>
        </div>
    </div>
    <!-- END wrapper -->

    <?= view('layouts/offcanvas'); ?>

    <!-- vendor.min.js and app.js drive the side menu. Without them the page
         renders but every left-menu link stops responding. -->
    <script src="<?= site_url('assets/js/vendor.min.js') ?>"></script>
    <script src="<?= site_url('assets/js/app.js') ?>"></script>

<script>
// Show only the fields that belong to the chosen shape.
function ppSync(form) {
    const show = (sel, on) => form.querySelectorAll(sel).forEach(el => el.style.display = on ? '' : 'none');
    const dp = form.querySelector('.dp-type').value;
    show('.dp-fixed',   dp === 'fixed');
    show('.dp-choice',  dp === 'member_choice');
    show('.dp-setting', dp === 'setting');
    show('.dp-bracket', dp === 'bracket');

    const inst = form.querySelector('.inst-type').value;
    show('.inst-series',   inst === 'series');
    show('.inst-explicit', inst === 'explicit');

    show('.int-rate', form.querySelector('.int-type').value === 'flat_annual');

    const fee = form.querySelector('.fee-type').value;
    show('.fee-flat', fee === 'flat');
    show('.fee-pct',  fee === 'percent');
    show('.fee-mix',  fee === 'bracket_or_percent');
}

const money = n => '₹' + Number(n || 0).toLocaleString('en-IN', {maximumFractionDigits: 2});

// CodeIgniter rotates the CSRF hash on every POST it accepts (regenerate =
// true), and every form on this page -- render-mode, add-a-plan, each plan's
// save -- shares that one token. 'Price it' fires its own POST; without
// copying the rotated hash back into every hidden field here, that request
// (or the very next one) carries a dead token and fails with "The action you
// requested is not allowed", including on Save. Mirrors purchase.php's
// refreshCsrf/refreshCsrfFromServer.
function refreshCsrf(result) {
    if (!result?.csrf) return;
    document.querySelectorAll(`input[name="${result.csrf.csrf_token_name}"]`)
        .forEach(el => { el.value = result.csrf.csrf_hash; });
}

async function refreshCsrfFromServer() {
    try {
        const r = await fetch('<?= site_url('payments/csrf-token') ?>', {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
            cache: 'no-store',
        });
        refreshCsrf(await r.json());
    } catch { /* nothing more to try; the next real submit will surface it */ }
}

// Price the plan as it stands in the form. The same check gates saving, so
// what is shown here is what decides whether the plan can be saved.
function ppPreview(form) {
    const box = form.querySelector('.preview-box');
    const fd  = new FormData(form);
    fd.append('sample_qty',   form.querySelector('.sample-qty').value);
    fd.append('sample_gross', form.querySelector('.sample-gross').value);

    box.innerHTML = '<em style="color:#8a93a0;">Pricing…</em>';

    fetch('<?= site_url('settings/paymentplans/preview') ?>', { method: 'POST', body: fd, credentials: 'same-origin' })
        .then(r => r.json())
        .then(res => {
            refreshCsrf(res);
            if (!res.ok) {
                box.innerHTML = '<div class="pp-warn"><strong>Cannot be saved.</strong> ' + res.error + '</div>';
                return;
            }
            const q = res.quote;
            let rows = ''
              + '<tr><td>Paid today</td><td>'      + money(q.payable_today) + '</td></tr>'
              + '<tr><td>Balance</td><td>'         + money(q.balance)       + '</td></tr>';
            if (q.interest)  rows += '<tr><td>Interest</td><td>'   + money(q.interest)  + '</td></tr>';
            if (q.admin_fee) rows += '<tr><td>Admin fee</td><td>'  + money(q.admin_fee) + '</td></tr>';
            rows += '<tr><td><strong>Total still owed</strong></td><td>' + money(q.total_balance) + '</td></tr>';
            rows += '<tr><td>TDS (paid separately)</td><td>' + money(q.tds_amount) + '</td></tr>';

            let sched = '';
            if (q.instalments && q.instalments.length) {
                sched = '<div style="margin-top:10px;font-size:.74rem;color:#5a6472;">'
                      + q.instalments.length + ' instalment(s): '
                      + q.instalments.slice(0, 3).map(i => i.due_date + ' — ' + money(i.amount)).join(' · ')
                      + (q.instalments.length > 3 ? ' · …' : '')
                      + '</div>';
            }

            box.innerHTML = '<table>' + rows + '</table>' + sched
                + (res.problem ? '<div class="pp-warn"><strong>Cannot be saved.</strong> ' + res.problem + '</div>' : '');

            const hint = form.querySelector('.save-hint');
            if (hint) hint.textContent = res.problem ? '' : 'Priced — safe to save.';
        })
        .catch(() => {
            box.innerHTML = '<div class="pp-warn">Could not reach the server to price this.</div>';
            // Most likely cause is a dead CSRF token (a redirect came back
            // instead of JSON), so fetch a live one rather than leaving every
            // later action on this page broken too.
            refreshCsrfFromServer();
        });
}

document.querySelectorAll('form[data-plan]').forEach(form => {
    ppSync(form);
    // Debounced: editing a bracket table fires 'change' once per field as the
    // admin tabs through it, and each preview POST rotates the CSRF token.
    // Firing them back-to-back raced an in-flight rotation against the next
    // request's already-sent (now stale) token. Collapsing a burst into one
    // call, after input settles, removes the race instead of just recovering
    // from it after the fact.
    let ppTimer = null;
    const ppPreviewDebounced = () => { clearTimeout(ppTimer); ppTimer = setTimeout(() => ppPreview(form), 350); };
    form.addEventListener('change', e => {
        if (e.target.matches('.dp-type, .inst-type, .int-type, .fee-type')) ppSync(form);
        ppPreviewDebounced();
    });
    const pv = form.querySelector('.btn-preview');
    if (pv) pv.addEventListener('click', () => { clearTimeout(ppTimer); ppPreview(form); });
});

// The "Add a plan" form starts collapsed — it is long, and most visits are to
// change a figure on a plan that already exists.
(function () {
    const btn  = document.getElementById('pp-new-toggle');
    const body = document.getElementById('pp-new-body');
    if (!btn || !body) return;
    btn.addEventListener('click', function () {
        const open = body.style.display !== 'none';
        body.style.display = open ? 'none' : '';
        btn.textContent = open ? 'Open' : 'Close';
    });
})();
</script>

</body>
</html>
