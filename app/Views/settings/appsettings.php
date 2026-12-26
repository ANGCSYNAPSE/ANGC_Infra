<?= view('layouts/header'); ?>

    <link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap-icons.min.css') ?>">
    <script src="<?= base_url('assets/js/config.js?v=20261026');?>"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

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
                        'heroTitle'     => 'Application Settings',
                        'heroSub'       => 'Control system status, financials, and commission configuration',
                        'activeSetting' => 'appsettings',
                ]) ?>
                <?php
                    $uv = esc(session()->get('verified'));
                    $uarray = [4];
                    if (in_array($uv, $uarray)):
                ?>

                    <!-- Alerts -->
                    <?= $alerts ?? '' ?>
                    <?php if (session('success')): ?>
                        <div class="st-alert success"><i class="bi bi-check-circle-fill"></i><div><?= esc(session('success')) ?></div></div>
                    <?php endif; ?>
                    <?php if (session('error')): ?>
                        <div class="st-alert error"><i class="bi bi-x-circle-fill"></i><div><?= esc(session('error')) ?></div></div>
                    <?php endif; ?>

                    <div class="container-fluid">
                        <form method="post" action="<?= site_url('admin/secure-old-files') ?>" class="alert alert-light border d-flex flex-wrap align-items-center gap-2">
                            <?= csrf_field() ?>
                            <span class="me-auto small">ID cards, receipts and refund papers saved by the old software can be moved out of the public web folder. Take a backup first; safe to run again.</span>
                            <button type="submit" class="btn btn-sm btn-dark">Move old documents to private storage</button>
                        </form>
                    </div>

                    <?php
                        // ── Switch rows ───────────────────────────────────────
                        // Each toggle used to be a half-width card carrying a
                        // "Status: OFF" pill AND a "Turn ON" button — the state
                        // and the control stating opposite things. One switch
                        // now carries both.
                        $switchGroups = [
                            [
                                'title' => 'System',
                                'sub'   => 'Availability of the application itself',
                                'icon'  => 'bi-hdd-network',
                                'rows'  => [
                                    [
                                        'key'  => 'maintenance_mode',
                                        'on'   => ($settings['maintenance_mode'] ?? 'false') === 'true',
                                        'name' => 'Maintenance mode',
                                        'hint' => 'Everyone except administrators sees a maintenance page.',
                                        'warn' => true,
                                        'confirm_on' => 'on',
                                        'confirm_msg'=> 'Turn maintenance mode ON? Every member will be locked out until you turn it off.',
                                        'more' => 'Use this while deploying updates or making major changes. Administrators keep full access throughout, so you can verify the deploy before letting members back in.',
                                    ],
                                    [
                                        'key'  => 'app_status',
                                        'on'   => ($settings['app_status'] ?? 'true') === 'true',
                                        'name' => 'Application status',
                                        'hint' => 'Overall operational state — on is LIVE, off is DOWN.',
                                        'confirm_on' => 'off',
                                        'confirm_msg'=> 'Set the application to DOWN? This signals a general outage to the whole system.',
                                    ],
                                ],
                            ],
                            [
                                'title' => 'Features',
                                'sub'   => 'Switch capabilities on or off for everyone',
                                'icon'  => 'bi-toggles',
                                'rows'  => [
                                    [
                                        'key'  => 'registry_chart_enabled',
                                        'on'   => ($settings['registry_chart_enabled'] ?? 'false') === 'true',
                                        'name' => 'Registry distribution chart',
                                        'hint' => 'The “Registry Overview” chart and stage tiles on the admin dashboard.',
                                        'more' => 'Worth hiding while there is little registry data — an almost-empty chart reads as a broken one.',
                                    ],
                                    [
                                        'key'  => 'deactivation_policy_enabled',
                                        'on'   => ($settings['deactivation_policy_enabled'] ?? 'false') === 'true',
                                        'name' => 'Default deactivation policy',
                                        'hint' => 'Whether overdue notices state the T&C clause on deactivation and forfeiture.',
                                        'more' => 'The payment terms members accept say that prolonged default may lead to deactivation and forfeiture. Nothing in the system carries that out automatically, and for a long time the overdue notices announced it anyway — a warning that never arrives teaches members to discount the 1%/day penalty too, which is real. Leave this OFF unless the policy is genuinely being applied. Turning it on adds the clause back to those notices; acting on a default remains a manual decision in User Management.',
                                    ],
                                    [
                                        'key'  => 'company_broker_enabled',
                                        'on'   => ($settings['company_broker_enabled'] ?? 'false') === 'true',
                                        'name' => 'Company broker',
                                        'hint' => 'Lets brokers register or convert as a company, with GST treatment.',
                                        'more' => 'This gates the onboarding entry points only — the “Register as Company” option at signup, “Convert to Company” in the profile, and company teams. Brokers already set up as a company keep their company and GST treatment either way.',
                                    ],
                                    [
                                        'key'  => 'referral_share_enabled',
                                        'on'   => ($settings['referral_share_enabled'] ?? 'true') === 'true',
                                        'name' => 'Referral QR & share sheet',
                                        'hint' => 'QR code and one-tap share buttons on every member’s referral link.',
                                        'more' => 'Turning this off hides the QR code and the share sheet (WhatsApp, Telegram, Facebook, X, Email, SMS). The plain copy-link button keeps working regardless.',
                                    ],
                                ],
                            ],
                        ];
                    ?>

                    <?php foreach ($switchGroups as $group): ?>
                    <div class="set-panel">
                        <div class="set-panel-head">
                            <i class="bi <?= esc($group['icon']) ?>"></i>
                            <div class="set-panel-title"><?= esc($group['title']) ?><span><?= esc($group['sub']) ?></span></div>
                        </div>
                        <?php foreach ($group['rows'] as $r): ?>
                        <div class="set-row">
                            <div class="set-row-main">
                                <div class="set-row-name"><?= esc($r['name']) ?></div>
                                <div class="set-row-hint"><?= $r['hint'] ?></div>
                                <?php if (!empty($r['more'])): ?>
                                <details class="set-more"><summary>What this does</summary><p><?= $r['more'] ?></p></details>
                                <?php endif; ?>
                            </div>
                            <div class="set-row-ctrl">
                                <span class="set-switch-label" data-for="<?= esc($r['key']) ?>"><?= $r['on'] ? 'On' : 'Off' ?></span>
                                <form action="<?= url_to('SettingController::toggleSetting') ?>" method="post" class="m-0 js-switch-form"
                                      <?= !empty($r['confirm_on']) ? 'data-confirm-dir="' . esc($r['confirm_on']) . '" data-confirm-msg="' . esc($r['confirm_msg']) . '"' : '' ?>>
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="key" value="<?= esc($r['key']) ?>">
                                    <input type="hidden" name="value" value="<?= $r['on'] ? 'false' : 'true' ?>">
                                    <label class="set-switch <?= !empty($r['warn']) ? 'is-warn' : '' ?>">
                                        <input type="checkbox" <?= $r['on'] ? 'checked' : '' ?>
                                               aria-label="<?= esc($r['name']) ?>" data-key="<?= esc($r['key']) ?>">
                                        <span class="set-switch-track"></span>
                                    </label>
                                    <noscript><button type="submit" class="set-btn-sm">Apply</button></noscript>
                                </form>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endforeach; ?>

                    <!-- ── Statutory rates ─────────────────────────────────── -->
                    <div class="set-panel">
                        <div class="set-panel-head">
                            <i class="bi bi-percent"></i>
                            <div class="set-panel-title">Tax &amp; statutory rates<span>Company-wide — these belong to the entity, never to a project</span></div>
                        </div>
                        <div class="set-row">
                            <div class="set-row-main" style="width:100%;">
                                <form action="<?= url_to('SettingController::updateTaxSettings') ?>" method="post">
                                    <?= csrf_field() ?>
                                    <div class="row g-3">
                                        <div class="col-md-3">
                                            <label class="st-label" for="tds_receivable">TDS receivable</label>
                                            <div class="st-input-wrap">
                                                <input type="number" step="0.01" class="st-input" id="tds_receivable" name="tds_receivable" value="<?= esc($settings['tds_receivable'] ?? '0.00') ?>" required>
                                                <span class="st-input-affix suffix">%</span>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="st-label" for="tds_payable">TDS payable</label>
                                            <div class="st-input-wrap">
                                                <input type="number" step="0.01" class="st-input" id="tds_payable" name="tds_payable" value="<?= esc($settings['tds_payable'] ?? '0.00') ?>" required>
                                                <span class="st-input-affix suffix">%</span>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="st-label" for="gst_deductable">GST deductable</label>
                                            <div class="st-input-wrap">
                                                <input type="number" step="0.01" class="st-input" id="gst_deductable" name="gst_deductable" value="<?= esc($settings['gst_deductable'] ?? '0.00') ?>" required>
                                                <span class="st-input-affix suffix">%</span>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="st-label" for="effective_date">Effective from</label>
                                            <div class="st-input-wrap">
                                                <input type="date" class="st-input" id="effective_date" name="effective_date" value="<?= date('Y-m-d') ?>" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center gap-3 mt-3">
                                        <button type="submit" class="set-btn-sm primary"><i class="bi bi-save"></i> Save rates</button>
                                        <span class="set-row-hint">Saved with an effective date, so past calculations keep the rate that applied then.</span>
                                    </div>
                                </form>
                                <?php if (!empty($tax_history)): ?>
                                <details class="set-more">
                                    <summary>Rate history (<?= count($tax_history) ?>)</summary>
                                    <div style="overflow-x:auto; margin-top:10px;">
                                        <table class="st-table">
                                            <thead><tr><th>Effective date</th><th>TDS receivable</th><th>TDS payable</th><th>GST deductable</th></tr></thead>
                                            <tbody>
                                            <?php foreach ($tax_history as $h): ?>
                                                <tr>
                                                    <td class="st-mono"><?= esc($h['effective_date'] ?? '—') ?></td>
                                                    <td class="st-mono"><?= esc(number_format((float)($h['tds_receivable'] ?? 0), 2)) ?>%</td>
                                                    <td class="st-mono"><?= esc(number_format((float)($h['tds_payable'] ?? 0), 2)) ?>%</td>
                                                    <td class="st-mono"><?= esc(number_format((float)($h['gst_deductable'] ?? 0), 2)) ?>%</td>
                                                </tr>
                                            <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </details>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- ── Company-wide money ──────────────────────────────── -->
                    <div class="set-panel">
                        <div class="set-panel-head">
                            <i class="bi bi-bank"></i>
                            <div class="set-panel-title">Company<span>One value for the whole business — these do not vary by project</span></div>
                        </div>

                        <div class="set-row">
                            <div class="set-row-main">
                                <div class="set-row-name">Broker registration fee</div>
                                <div class="set-row-hint">One-time fee to register as a broker, credited against their first unit purchase. <b>Enter 0 for free registration</b>: brokers are then activated as soon as they complete their profile, with no payment step.</div>
                                <details class="set-more"><summary>Why this is not per project</summary>
                                    <p>Registration is project-independent — a broker registers with the company, then buys into whichever project they choose. Changing this affects all future registrations; existing ones keep the fee they paid.</p>
                                </details>
                            </div>
                            <div class="set-row-ctrl">
                                <form action="<?= site_url('settings/update-broker-fee') ?>" method="post" class="set-inline">
                                    <?= csrf_field() ?>
                                    <div class="st-input-wrap">
                                        <span class="st-input-affix">₹</span>
                                        <input type="number" class="st-input" name="broker_registration_fee" min="0" step="1"
                                               value="<?= esc($settings['broker_registration_fee'] ?? '5100') ?>" required>
                                    </div>
                                    <button type="submit" class="set-btn-sm primary"><i class="bi bi-save"></i> Save</button>
                                </form>
                            </div>
                        </div>

                        <div class="set-row">
                            <div class="set-row-main">
                                <div class="set-row-name">Company / master account</div>
                                <div class="set-row-hint">User id of the account that never earns commission. Currently <b class="st-mono">#<?= esc($settings['company_account_user_id'] ?? '1') ?></b>.</div>
                                <details class="set-more"><summary>What this account does</summary>
                                    <p>It never earns direct or pass-up commission, in the live verification flow or a rebuild, so its share rolls into the Company pool instead. Its rank is locked against stray changes. Must be an existing user id.</p>
                                </details>
                            </div>
                            <div class="set-row-ctrl">
                                <form action="<?= site_url('settings/update-company-account') ?>" method="post" class="set-inline">
                                    <?= csrf_field() ?>
                                    <div class="st-input-wrap">
                                        <span class="st-input-affix">#</span>
                                        <input type="number" class="st-input" name="company_account_user_id" min="1" step="1"
                                               value="<?= esc($settings['company_account_user_id'] ?? '1') ?>" required>
                                    </div>
                                    <button type="submit" class="set-btn-sm primary"><i class="bi bi-save"></i> Save</button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- ── Company default + per-project override, together ─── -->
                    <?php
                        $unitPrice = (float) ($selectedProject['list_unit_price'] ?? 0);
                        if ($unitPrice <= 0) { $unitPrice = (float) ($selectedProject['unit_base_price'] ?? 0); }
                        $projectType = (string) ($selectedProject['project_type'] ?? 'unit');
                        $projectName = (string) ($selectedProject['project_name'] ?? 'this project');

                        $psMeta = [
                            'refund_admin_cost_per_unit' => [
                                'name' => 'Refund admin cost per unit',
                                'hint' => 'Deducted for each unit when a refund is processed.',
                                'more' => 'A rupee amount, so it has to be set per project — the same figure means very different things across projects. ₹10,000 is 9.1% of a HYBRID FARMIN unit but 66.7% of a Nova Grid plot.',
                                'type' => 'number', 'step' => '0.01', 'min' => '0', 'affix' => '₹',
                            ],
                            'commission_refundable_cap_percent' => [
                                'name' => 'Refundable commission cap',
                                'hint' => 'Commission earned above this % of the sale is kept by the earner on a refund.',
                                'more' => 'Set deliberately below the project’s own rank ceiling — the band above it is retained, not clawed back, and is not shown on the refund distribution. It is a typed number rather than one derived from the rank ladder, so a cap can sit below the ceiling on purpose.',
                                'type' => 'number', 'step' => '0.01', 'min' => '0', 'max' => '100', 'affix' => '%',
                            ],
                            'purchase_with_pending_payment' => [
                                'name' => 'Block purchase while dues are open',
                                'hint' => 'A member owing money on this project cannot start another purchase here.',
                                'more' => 'Dues in other projects are never considered — arrears on one project do not block a purchase in another.',
                                'type' => 'toggle', 'affix' => '',
                            ],
                        ];
                    ?>
                    <div class="set-panel" id="money-rules">
                        <div class="set-panel-head">
                            <i class="bi bi-diagram-2"></i>
                            <div class="set-panel-title">Money &amp; purchase rules<span>Company default, and the override for one project, edited together</span></div>
                        </div>

                        <?php if (!empty($projects)): ?>
                        <!-- Which project is being edited, stated before any input is
                             reachable. Most admins here are not technical, and the two
                             inputs in each row look alike — a mis-aimed save changes
                             money for the wrong project, silently. -->
                        <div class="set-scope-banner" id="scope-banner">
                            <div class="set-scope-banner-main">
                                <span class="set-scope-eyebrow"><i class="bi bi-pencil-square"></i> Now editing</span>
                                <span class="set-scope-name"><?= esc($projectName) ?></span>
                                <span class="set-scope-meta">
                                    <?= esc($projectType) ?> project<?php if ($unitPrice > 0): ?>
                                    &middot; &#8377;<?= number_format($unitPrice, 0) ?> per <?= esc($projectType) ?><?php endif; ?>
                                </span>
                                <span class="set-scope-sub">
                                    Values in the <b>blue</b> boxes below change <b><?= esc($projectName) ?></b> only.
                                    The grey boxes change the company default, used by every project that has no override.
                                </span>
                            </div>
                            <div class="set-scope-picker">
                                <label for="ps_project">Project</label>
                                <!-- This select deliberately carries no inline auto-submit. It used
                                     to fire a full GET reload, which threw the admin back to the top
                                     of the page every time they switched project — they then had to
                                     scroll back down to the panel they were already reading. The
                                     script at the foot swaps this panel in place instead. The form
                                     is kept so the control still works with JavaScript off. -->
                                <form method="get" action="<?= site_url('settings/appsettings') ?>" class="m-0 js-project-switch">
                                    <select class="st-input" name="project" id="ps_project">
                                        <?php foreach ($projects as $p): ?>
                                        <option value="<?= (int) $p['id'] ?>" <?= (int) $p['id'] === (int) $projectId ? 'selected' : '' ?>>
                                            <?= esc($p['project_name']) ?> (<?= esc($p['project_type']) ?>)
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <noscript><button type="submit" class="set-btn-sm">Show</button></noscript>
                                </form>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if (empty($projects)): ?>
                        <div class="set-row"><div class="set-row-main"><div class="set-row-hint">No projects exist yet, so there is nothing to override.</div></div></div>
                        <?php else: ?>
                        <?php foreach ($psMeta as $key => $m):
                            $row       = $projectSettings[$key] ?? ['effective'=>null,'company'=>null,'override'=>null,'inherited'=>true];
                            $inherited = $row['inherited'];
                        ?>
                        <div class="set-row" style="flex-direction:column; gap:0;">
                            <div class="set-row-main" style="width:100%;">
                                <div class="set-row-name">
                                    <?= esc($m['name']) ?>
                                    <span class="set-tag <?= $inherited ? 'inherit' : 'override' ?>" style="margin-left:8px;">
                                        <?= $inherited ? 'Inherited' : 'Overridden' ?>
                                    </span>
                                </div>
                                <div class="set-row-hint"><?= $m['hint'] ?></div>
                                <details class="set-more"><summary>What this does</summary><p><?= $m['more'] ?></p></details>

                                <div class="set-scope">
                                    <div class="set-scope-col is-company">
                                        <span class="set-scope-lbl">
                                            <i class="bi bi-buildings"></i> Company default
                                            <small>Every project without its own value</small>
                                        </span>
                                        <form action="<?= site_url('settings/company-default/update') ?>" method="post" class="set-inline">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="key" value="<?= esc($key) ?>">
                                            <?php if ($m['type'] === 'toggle'): ?>
                                            <select class="st-input" name="<?= esc($key) ?>">
                                                <option value="0" <?= (string) $row['company'] === '0' ? 'selected' : '' ?>>Off</option>
                                                <option value="1" <?= (string) $row['company'] === '1' ? 'selected' : '' ?>>On</option>
                                            </select>
                                            <?php else: ?>
                                            <div class="st-input-wrap">
                                                <span class="st-input-affix"><?= esc($m['affix']) ?></span>
                                                <input type="number" class="st-input" name="<?= esc($key) ?>"
                                                       step="<?= esc($m['step']) ?>" min="<?= esc($m['min']) ?>"
                                                       <?= isset($m['max']) ? 'max="' . esc($m['max']) . '"' : '' ?>
                                                       value="<?= esc((string) $row['company']) ?>" required>
                                            </div>
                                            <?php endif; ?>
                                            <button type="submit" class="set-btn-sm"
                                                    data-confirm-save="Change the COMPANY DEFAULT for &ldquo;<?= esc($m['name']) ?>&rdquo;?&#10;&#10;This affects every project that does not have its own value.">
                                                <i class="bi bi-save"></i> Save for all projects
                                            </button>
                                        </form>
                                    </div>

                                    <div class="set-scope-col is-project">
                                        <span class="set-scope-lbl">
                                            <i class="bi bi-geo-alt-fill"></i> <?= esc($projectName) ?> only
                                            <small>Overrides the company default for this project</small>
                                        </span>
                                        <form action="<?= site_url('settings/project-setting/update') ?>" method="post" class="set-inline">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="project_id" value="<?= (int) $projectId ?>">
                                            <input type="hidden" name="key" value="<?= esc($key) ?>">
                                            <?php if ($m['type'] === 'toggle'): ?>
                                            <select class="st-input" name="<?= esc($key) ?>">
                                                <option value="0" <?= (string) $row['effective'] === '0' ? 'selected' : '' ?>>Off</option>
                                                <option value="1" <?= (string) $row['effective'] === '1' ? 'selected' : '' ?>>On</option>
                                            </select>
                                            <?php else: ?>
                                            <div class="st-input-wrap">
                                                <span class="st-input-affix"><?= esc($m['affix']) ?></span>
                                                <input type="number" class="st-input" name="<?= esc($key) ?>"
                                                       step="<?= esc($m['step']) ?>" min="<?= esc($m['min']) ?>"
                                                       <?= isset($m['max']) ? 'max="' . esc($m['max']) . '"' : '' ?>
                                                       value="<?= esc((string) $row['effective']) ?>" required>
                                            </div>
                                            <?php endif; ?>
                                            <button type="submit" class="set-btn-sm primary"
                                                    data-confirm-save="Set &ldquo;<?= esc($m['name']) ?>&rdquo; for <?= esc($projectName) ?>?&#10;&#10;Other projects are not affected.">
                                                <i class="bi bi-save"></i> Save for <?= esc($projectName) ?>
                                            </button>
                                        </form>
                                    </div>

                                    <?php if (!$inherited): ?>
                                    <div class="set-scope-col is-reset">
                                        <span class="set-scope-lbl">Remove override</span>
                                        <form action="<?= site_url('settings/project-setting/clear') ?>" method="post" class="m-0">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="project_id" value="<?= (int) $projectId ?>">
                                            <input type="hidden" name="key" value="<?= esc($key) ?>">
                                            <button type="submit" class="set-btn-sm ghost"
                                                    data-confirm-save="Remove <?= esc($projectName) ?>&rsquo;s own value for &ldquo;<?= esc($m['name']) ?>&rdquo;?&#10;&#10;It will follow the company default again.">
                                                <i class="bi bi-arrow-counterclockwise"></i> Use company default
                                            </button>
                                        </form>
                                    </div>
                                    <?php endif; ?>

                                    <?php if ($key === 'refund_admin_cost_per_unit' && $unitPrice > 0 && $row['effective'] !== null): ?>
                                    <div class="set-scope-note">
                                        <i class="bi bi-info-circle"></i>
                                        <?= esc($projectName) ?>: that is <b><?= number_format(((float) $row['effective'] / $unitPrice) * 100, 1) ?>%</b>
                                        of one <?= esc($projectType) ?> at ₹<?= number_format($unitPrice, 0) ?>.
                                    </div>
                                    <?php elseif (!$inherited): ?>
                                    <div class="set-scope-note">
                                        <i class="bi bi-info-circle"></i>
                                        <?= esc($projectName) ?> overrides this, so changing the company default will not affect it.
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <!-- ── Commissions ─────────────────────────────────────── -->
                    <div class="set-panel">
                        <div class="set-panel-head">
                            <i class="bi bi-diagram-3"></i>
                            <div class="set-panel-title">Commissions<span>Ledger maintenance</span></div>
                        </div>
                        <div class="set-row">
                            <div class="set-row-main">
                                <div class="set-row-name">Rebuild income ledger</div>
                                <div class="set-row-hint">Recomputes Direct &amp; Pass-up on current ranks, to each project’s own ceiling.</div>
                                <div class="st-warn-box" style="margin:12px 0 0;">
                                    <i class="bi bi-slash-circle-fill"></i>
                                    <div><strong>Disabled.</strong> This reprices settled commission at each sponsor’s <em>current</em>
                                    rank. Now that upgrades are routine and every income row records the rate it was actually earned at
                                    (<code>incomes.commission_percent</code>), rebuilding on today’s ranks would overwrite history with
                                    rates nobody earned. Kept for reference; it will be re-enabled if it ever reads the recorded rate.</div>
                                </div>
                                <details class="set-more"><summary>What it would do</summary>
                                    <p>Lifetime and rank/reward income set to 0 (rows kept), then Direct + Pass-up recomputed via the
                                    differential model against each project’s own top rank — not one global figure. Any share not
                                    reaching a member is booked as Company income. Member totals refresh afterwards, and if no verified
                                    member sits at a project’s top rank the admin is notified.</p>
                                </details>
                            </div>
                            <div class="set-row-ctrl">
                                <form action="<?= site_url('settings/recalculate-commissions') ?>" method="post" class="m-0">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="set-btn-sm" disabled title="Disabled — see the note.">
                                        <i class="bi bi-arrow-repeat"></i> Rebuild
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                <?php else: ?>
                    <div class="st-card">
                        <div class="st-card-body">
                            <div class="st-alert error m-0"><i class="bi bi-shield-lock"></i><div>You do not have permission to view application settings.</div></div>
                        </div>
                    </div>
                <?php endif; ?>
                <?= view('layouts/settingsfoot') ?>

            </div> <!-- content -->
            <?= view('layouts/footer.php') ?>
        </div>
    </div>
    <!-- END wrapper -->

    <?= view('layouts/offcanvas'); ?>

    <script src="<?=site_url("assets/js/vendor.min.js")?>"></script>
    <script src="<?=site_url("assets/js/app.js?v=20261026")?>"></script>

    <script>
    // Flipping a switch submits its own form. Same single click the old
    // "Turn ON" button cost, without a separate status pill to contradict it.
    //
    // The two switches that can lock members out (maintenance ON, application
    // DOWN) confirm first, and snap back if the admin cancels — so a stray
    // click cannot take the site down.
    document.querySelectorAll('.js-switch-form').forEach(function (form) {
        var box = form.querySelector('input[type=checkbox]');
        if (!box) return;

        box.addEventListener('change', function () {
            var goingOn = box.checked;
            var dir     = form.dataset.confirmDir;          // 'on' | 'off' | undefined
            var needs   = (dir === 'on' && goingOn) || (dir === 'off' && !goingOn);

            function apply() {
                // toggleSetting expects the value being moved TO.
                var hidden = form.querySelector('input[name=value]');
                if (hidden) hidden.value = goingOn ? 'true' : 'false';

                var label = document.querySelector('.set-switch-label[data-for="' + box.dataset.key + '"]');
                if (label) label.textContent = goingOn ? 'On' : 'Off';

                box.disabled = true;                        // no double submit
                form.dataset.gscGo = '1';                   // past the shared interceptor
                form.submit();
            }

            if (!needs) { apply(); return; }

            // The shared dialog from partials/confirm_dialog (loaded by the
            // topbar), not the browser's confirm(). It resolves a promise
            // rather than blocking, so the switch is reverted in the else.
            var ask = (typeof window.gsConfirm === 'function')
                ? window.gsConfirm({
                    title:   'Confirm change',
                    message: form.dataset.confirmMsg || 'Apply this change?',
                    tone:    'warning',
                    okLabel: goingOn ? 'Turn on' : 'Turn off'
                  })
                : Promise.resolve(true);

            ask.then(function (ok) {
                if (ok) { apply(); }
                else    { box.checked = !goingOn; }         // revert; nothing submitted
            });
        });
    });

    // Switching project used to submit a GET form, which reloaded the whole page
    // and dumped the admin back at the top — they then had to scroll all the way
    // down to the panel they were already looking at.
    //
    // Instead: fetch the same URL, lift just #money-rules out of the response and
    // swap it in. The scroll position never moves. We re-render from the real
    // page rather than a fragment endpoint so there is only one copy of this
    // markup to keep correct.
    // Every save in the money panel names its target before it goes through.
    // The company box and the project box look alike and sit next to each other,
    // so the cost of a mis-aimed click is a silent money change on the wrong
    // project. Delegated, so it keeps working after the panel is swapped.
    document.addEventListener('click', function (e) {
        var btn = e.target.closest && e.target.closest('[data-confirm-save]');
        if (!btn || btn.dataset.gscGo === '1') return;

        e.preventDefault();
        e.stopPropagation();

        var raw = btn.getAttribute('data-confirm-save') || '';
        // The message carries its own detail after a blank line.
        var parts   = raw.split('\n\n');
        var message = parts.shift();
        var detail  = parts.join(' ');

        var ask = (typeof window.gsConfirm === 'function')
            ? window.gsConfirm({
                title:   'Confirm change',
                message: message,
                detail:  detail,
                tone:    'warning',
                okLabel: 'Save'
              })
            : Promise.resolve(true);

        ask.then(function (ok) {
            if (!ok) return;
            btn.dataset.gscGo = '1';
            btn.click();
            delete btn.dataset.gscGo;
        });
    }, true);

    // Delegated from document, NOT from the panel: the swap replaces #money-rules
    // outright, so a listener bound to the panel would survive exactly one change.
    if (window.fetch && window.DOMParser) {
        document.addEventListener('change', function (e) {
            var select = e.target.closest && e.target.closest('.js-project-switch select');
            if (!select) return;

            var form  = select.form;
            var panel = document.getElementById('money-rules');
            if (!form || !panel) return;

            var url = form.action + '?project=' + encodeURIComponent(select.value);
            select.disabled  = true;
            panel.style.opacity = '.55';

            fetch(url, { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(function (r) {
                    if (!r.ok) throw new Error('HTTP ' + r.status);
                    return r.text();
                })
                .then(function (html) {
                    var fresh = new DOMParser()
                        .parseFromString(html, 'text/html')
                        .getElementById('money-rules');
                    if (!fresh) throw new Error('panel missing from response');

                    panel.replaceWith(fresh);
                    // Keep the URL honest so a refresh or a bookmark reopens the
                    // same project, without stacking a history entry per change.
                    history.replaceState(null, '', url);

                    // The panel swaps in place, so nothing moves on screen to say
                    // it worked. Flash the banner once — an admin who changed the
                    // project needs to see that they are now editing a different
                    // one before they touch a value.
                    var banner = fresh.querySelector('#scope-banner');
                    if (banner) {
                        banner.classList.add('is-fresh');
                        setTimeout(function () { banner.classList.remove('is-fresh'); }, 1000);
                    }
                    var picker = fresh.querySelector('.js-project-switch select');
                    if (picker) picker.focus();
                })
                .catch(function () {
                    // Anything unexpected: fall back to the ordinary submit so the
                    // admin still gets the project they asked for.
                    panel.style.opacity = '';
                    select.disabled = false;
                    form.submit();
                });
        });
    }
    </script>

</body>
</html>
