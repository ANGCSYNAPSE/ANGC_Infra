<?= view('layouts/header'); ?>

    <link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
    <script src="<?= base_url('assets/js/config.js?v=20261026');?>"></script>
    <style>
        .diag-table td { padding:.45rem .75rem; vertical-align:top; }
        .diag-table td:first-child { width:11rem; color:#6c757d; font-weight:600; white-space:nowrap; }
        .diag-mono { font-family:ui-monospace,SFMono-Regular,Menlo,monospace; font-size:.86rem; }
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
                <div class="container-fluid">

                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <h4 class="page-title">Email Diagnostics</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="<?= site_url('settings/mailsettings') ?>">Email Settings</a></li>
                                        <li class="breadcrumb-item active">Diagnostics</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?= $alerts ?? '' ?>

                    <div class="row">
                        <div class="col-lg-10">

                            <!-- ── Mail guard: first, because it overrides everything below ── -->
                            <?php $g = $report['guard']; ?>
                            <div class="card border-<?= $g['effect'] === 'suppressing' ? 'danger' : ($g['effect'] === 'delivering' ? 'success' : 'warning') ?>">
                                <div class="card-body">
                                    <h5 class="card-title mb-3">
                                        Mail guard
                                        <span class="badge bg-secondary ms-2"><?= esc($g['environment']) ?></span>
                                    </h5>

                                    <?php if ($g['effect'] === 'suppressing'): ?>
                                        <div class="alert alert-danger mb-3">
                                            <strong>Mail is being discarded, and reported as sent.</strong><br>
                                            The environment is <span class="diag-mono"><?= esc($g['environment']) ?></span>, not
                                            <span class="diag-mono">production</span>, and no allow-list or redirect is
                                            configured — so <span class="diag-mono">GuardedEmail</span> drops every message
                                            and returns success. Nothing below this point matters until you change it:
                                            the configuration can be perfect and the SMTP login can succeed, because
                                            <em>nothing is ever transmitted</em>. Your provider will show no record at all.
                                            <div class="diag-mono mt-2">
                                                email.testAllowlist  = you@example.com<br>
                                                email.testRedirectTo = devinbox@example.com
                                            </div>
                                        </div>
                                    <?php elseif ($g['effect'] === 'allowlist'): ?>
                                        <div class="alert alert-warning mb-3">
                                            <strong>Only allow-listed addresses receive mail.</strong>
                                            Everything to any other recipient is discarded and reported as sent —
                                            which is the point, on a box holding real member addresses.
                                        </div>
                                    <?php elseif ($g['effect'] === 'disabled'): ?>
                                        <div class="alert alert-danger mb-3">
                                            <strong>Guard switched off — mail goes to real recipients.</strong><br>
                                            <span class="diag-mono">email.guardDisabled</span> is set, so this
                                            <span class="diag-mono"><?= esc($g['environment']) ?></span> box delivers to
                                            whatever address a message is addressed to. Fine on synthetic test data.
                                            <strong>Not fine on a restored copy of production</strong> — one registration
                                            sweep or password reset would mail real members from a test server.
                                        </div>
                                    <?php elseif ($g['effect'] === 'redirecting'): ?>
                                        <div class="alert alert-warning mb-3">
                                            <strong>All mail is redirected to a single inbox.</strong>
                                            No message reaches its real recipient; subjects are prefixed with the
                                            intended address.
                                        </div>
                                    <?php else: ?>
                                        <div class="alert alert-success mb-3">
                                            <strong>Production — the guard is inert.</strong> Mail goes to real recipients.
                                        </div>
                                    <?php endif; ?>

                                    <table class="table table-sm diag-table mb-0">
                                        <tbody>
                                            <tr>
                                                <td>guard active</td>
                                                <td class="diag-mono">
                                                    <?php if ($g['effect'] === 'delivering'): ?>
                                                        no (production)
                                                    <?php elseif ($g['disabled']): ?>
                                                        no — switched off via email.guardDisabled
                                                    <?php else: ?>
                                                        yes (non-production)
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>allow-list</td>
                                                <td class="diag-mono">
                                                    <?= $g['allowlist'] === [] ? '(empty)' : esc(implode(', ', $g['allowlist'])) ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>redirect to</td>
                                                <td class="diag-mono"><?= $g['redirect'] === '' ? '(not set)' : esc($g['redirect']) ?></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- ── Effective configuration ─────────────────── -->
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title mb-1">Configuration actually in effect</h5>
                                    <p class="text-muted mb-3" style="font-size:.85rem;">
                                        Values are resolved in layers, each overriding the one before:
                                        <span class="diag-mono">provider preset &gt; settings table &gt; .env &gt; code defaults</span>.
                                        A correct value in <span class="diag-mono">.env</span> can be overridden by a
                                        stale row in the settings table, which is what this page exists to show.
                                    </p>

                                    <?php if (!$report['protocol_ok']): ?>
                                        <div class="alert alert-danger">
                                            <strong>Protocol is “<?= esc($report['config']['protocol']) ?>”, not <span class="diag-mono">smtp</span>.</strong><br>
                                            Mail is not going through your provider at all. PHP <span class="diag-mono">mail()</span>/sendmail
                                            reports success as soon as the local queue accepts the message, so sends are
                                            recorded as sent and then dropped downstream for failing SPF/DKIM. Your
                                            provider never sees them.
                                        </div>
                                    <?php endif; ?>

                                    <table class="table table-sm diag-table mb-0">
                                        <tbody>
                                        <?php foreach ($report['config'] as $k => $v): ?>
                                            <tr>
                                                <td><?= esc($k) ?></td>
                                                <td class="diag-mono <?= $v === '(EMPTY)' ? 'text-danger fw-bold' : '' ?>"><?= esc($v) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                    <p class="text-muted mt-2 mb-0" style="font-size:.8rem;">
                                        Credentials are shown as a length, never a value — this page cannot
                                        disclose the key it is diagnosing.
                                    </p>
                                </div>
                            </div>

                            <!-- ── Settings rows ───────────────────────────── -->
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title mb-3">Settings table <span class="text-muted fw-normal" style="font-size:.85rem;">(overrides .env)</span></h5>

                                    <?php if (!$report['has_settings_rows']): ?>
                                        <div class="alert alert-success mb-0">
                                            No <span class="diag-mono">email_*</span> rows — <span class="diag-mono">.env</span>
                                            and the code defaults are in charge.
                                        </div>
                                    <?php else: ?>
                                        <table class="table table-sm diag-table">
                                            <tbody>
                                            <?php if ($report['provider'] !== null): ?>
                                                <tr>
                                                    <td>email_provider</td>
                                                    <td class="diag-mono">
                                                        <span class="badge bg-success"><?= esc($report['provider']['name']) ?></span>
                                                        <span class="text-muted">preset overrides host / user / port</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>email_api_key</td>
                                                    <td class="diag-mono">
                                                        <?php if ($report['provider']['key_len'] === 0): ?>
                                                            <span class="text-danger fw-bold">(EMPTY — preset ignored, stored SMTP used)</span>
                                                        <?php else: ?>
                                                            (<?= (int) $report['provider']['key_len'] ?> chars)
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endif; ?>

                                            <?php foreach ($report['settings'] as $row): ?>
                                                <tr>
                                                    <td><?= esc($row['key']) ?></td>
                                                    <td class="diag-mono">
                                                        <?= esc($row['value']) ?>
                                                        <?php if ($row['overridden']): ?>
                                                            <span class="text-muted">&larr; overridden by provider preset</span>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                            </tbody>
                                        </table>

                                        <div class="alert alert-warning mb-0">
                                            These rows <strong>win over <span class="diag-mono">.env</span></strong>.
                                            If <span class="diag-mono">.env</span> is correct but mail is not working, clear them:
                                            <div class="diag-mono mt-2">DELETE FROM settings WHERE `key` LIKE 'email_%';</div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- ── Logging ─────────────────────────────────── -->
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title mb-3">Logging</h5>
                                    <?php $lg = $report['logging']; ?>
                                    <table class="table table-sm diag-table">
                                        <tbody>
                                            <tr><td>threshold</td><td class="diag-mono"><?= (int) $lg['threshold'] ?> <span class="text-muted">(0 = logging off)</span></td></tr>
                                            <tr><td>path</td><td class="diag-mono"><?= esc($lg['path']) ?></td></tr>
                                            <tr><td>log files</td><td class="diag-mono"><?= (int) $lg['files'] ?></td></tr>
                                        </tbody>
                                    </table>

                                    <?php if (!$lg['exists']): ?>
                                        <div class="alert alert-danger mb-0">Directory is <strong>missing</strong> — no log file can be written.</div>
                                    <?php elseif (!$lg['writable']): ?>
                                        <div class="alert alert-danger mb-0">
                                            <strong>Not writable</strong> — this is why no log files appear, and why errors
                                            in the mail path have left no trace. Fix with
                                            <span class="diag-mono">chmod -R 775 writable</span>.
                                        </div>
                                    <?php else: ?>
                                        <div class="alert alert-success mb-0">Writable — logs are being recorded.</div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- ── Test send ───────────────────────────────── -->
                            <?php $tr = session()->getFlashdata('testResult'); ?>
                            <div class="card border-primary">
                                <div class="card-body">
                                    <h5 class="card-title mb-1">Send a test message</h5>
                                    <p class="text-muted mb-3" style="font-size:.85rem;">
                                        Sends a real message and reports what happened to it. A discarded send and a
                                        delivered one both report success — the difference shows only in the SMTP
                                        transcript, which is why it is printed in full below.
                                        <?php if ($report['guard']['effect'] === 'allowlist'): ?>
                                            <br><strong>Only these addresses will actually be delivered:</strong>
                                            <span class="diag-mono"><?= esc(implode(', ', $report['guard']['allowlist'])) ?></span>
                                        <?php endif; ?>
                                    </p>

                                    <form method="post" action="<?= site_url('settings/maildiagnose/send') ?>" class="row g-2 align-items-end">
                                        <?= csrf_field() ?>
                                        <div class="col-md-7">
                                            <label for="to" class="form-label">Send to</label>
                                            <input type="email" class="form-control" id="to" name="to" required
                                                   value="<?= esc($report['guard']['allowlist'][0] ?? '') ?>">
                                        </div>
                                        <div class="col-md-5">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="bi bi-send"></i> Send test message
                                            </button>
                                        </div>
                                    </form>

                                    <?php if ($tr !== null): ?>
                                        <hr class="my-3">
                                        <?php if ($tr['delivered']): ?>
                                            <div class="alert alert-success">
                                                <strong>Transmitted to the mail server.</strong>
                                                <?php if ($tr['queued_id'] !== null): ?>
                                                    Accepted and queued as
                                                    <span class="diag-mono"><?= esc($tr['queued_id']) ?></span> —
                                                    search that id in your provider's activity log to follow it.
                                                <?php endif; ?>
                                                If it does not arrive, the message left this server and the problem is
                                                at the provider or the receiving mailbox (check spam).
                                            </div>
                                        <?php else: ?>
                                            <div class="alert alert-danger">
                                                <strong>Nothing was transmitted.</strong>
                                                The transcript is <?= (int) $tr['bytes'] ?> bytes — no SMTP session was
                                                opened, so <span class="diag-mono">GuardedEmail</span> discarded this
                                                message and reported success. Check the mail-guard panel at the top:
                                                <span class="diag-mono"><?= esc($tr['to']) ?></span> is not being allowed
                                                through.
                                            </div>
                                        <?php endif; ?>

                                        <div class="text-muted mb-1" style="font-size:.8rem;">
                                            SMTP transcript (<?= (int) $tr['bytes'] ?> bytes) — sent to
                                            <span class="diag-mono"><?= esc($tr['to']) ?></span>
                                        </div>
                                        <pre class="diag-mono border rounded p-2 bg-light" style="max-height:16rem;overflow:auto;font-size:.78rem;"><?= esc(strip_tags(str_replace(['</pre>', '<pre>'], ["\n", ''], $tr['transcript']))) ?></pre>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- ── Connection probe ────────────────────────── -->
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title mb-1">SMTP connection test</h5>
                                    <p class="text-muted mb-3" style="font-size:.85rem;">
                                        Opens the session and authenticates, then quits — <strong>no message is sent
                                        to anybody</strong>. Each step is reported separately, because connect, TLS and
                                        auth are three different problems with three different fixes.
                                    </p>

                                    <?php if ($probe === null): ?>
                                        <a href="<?= site_url('settings/maildiagnose?connect=1') ?>" class="btn btn-primary">
                                            <i class="bi bi-plug"></i> Run connection test
                                        </a>
                                    <?php else: ?>
                                        <table class="table table-sm diag-table">
                                            <tbody>
                                            <?php foreach ($probe['steps'] as $s): ?>
                                                <tr>
                                                    <td><?= esc($s['step']) ?></td>
                                                    <td class="diag-mono <?= $s['ok'] ? 'text-success' : 'text-danger fw-bold' ?>">
                                                        <?= esc($s['detail']) ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                        <div class="alert <?= $probe['ok'] ? 'alert-success' : 'alert-danger' ?> mb-0">
                                            <?= $probe['ok']
                                                ? 'The server accepted these credentials and this sender address.'
                                                : 'The session did not complete — see the failing step above.' ?>
                                        </div>
                                        <a href="<?= site_url('settings/maildiagnose') ?>" class="btn btn-light mt-3">Back</a>
                                    <?php endif; ?>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
            <?= view('layouts/footer.php') ?>
        </div>
    </div>

    <?= view('layouts/offcanvas'); ?>
    <script src="<?= site_url('assets/js/vendor.min.js') ?>"></script>
    <script src="<?= site_url('assets/js/app.js?v=20261026') ?>"></script>
</body>
</html>
