<?= view('layouts/header'); ?>
    <!-- the app's stylesheets: each page loads them itself after layouts/header -->
    <link href="<?= base_url('assets/css/icons.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/app.min.css') ?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
    <script src="<?= base_url('assets/js/config.js?v=20261026') ?>"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .hp-wrap { max-width: 980px; margin: 0 auto; padding: 24px 0 40px; }
        .hp-head h4 { font-weight: 700; margin: 0; }
        .hp-head p { color: #6b7280; margin: 4px 0 18px; font-size: .9rem; }
        .hp-card { background: #fff; border: 1px solid #eef0f3; border-radius: 16px; padding: 18px 20px; margin-bottom: 14px; display: flex; align-items: center; gap: 18px; flex-wrap: wrap; box-shadow: 0 2px 12px rgba(0,0,0,.04); }
        .hp-main { flex: 1 1 260px; min-width: 0; }
        .hp-title { font-size: 1.05rem; font-weight: 700; color: #0f172a; }
        .hp-meta { font-size: .82rem; color: #64748b; margin-top: 2px; }
        .hp-time { flex: 0 0 auto; text-align: right; }
        .hp-time .lbl { font-size: .7rem; text-transform: uppercase; letter-spacing: .05em; color: #64748b; font-weight: 600; }
        .hp-time .val { font-weight: 700; font-size: 1rem; color: #0f172a; }
        .hp-time .val.soon { color: #dc2626; }
        .hp-time .until { font-size: .75rem; color: #94a3b8; }
        .hp-actions { display: flex; gap: 8px; flex: 0 0 auto; }
        .hp-actions .btn { border-radius: 10px; font-weight: 600; font-size: .85rem; }
        .hp-empty { text-align: center; padding: 50px 20px; color: #64748b; background: #fff; border: 1px dashed #d5dbe5; border-radius: 16px; }
        .hp-note { font-size: .8rem; color: #64748b; margin-top: 6px; }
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
                    <div class="hp-wrap">
                        <div class="hp-head">
                            <h4>Hold Properties</h4>
                            <p>Plots you are holding for <?= \App\Models\ProjectPlotModel::BROKER_HOLD_HOURS ?> hours (up to <?= \App\Models\ProjectPlotModel::BROKER_HOLD_MAX ?> at a time).
                               Purchase one before its hold ends, or release it for others. You are reminded <?= \App\Models\ProjectPlotModel::BROKER_HOLD_HOURS - \App\Models\ProjectPlotModel::BROKER_HOLD_REMIND ?> hours before.</p>
                        </div>

                        <?= view('layouts/_alerts') ?>

                        <?php if ($holds === []): ?>
                            <div class="hp-empty">
                                <div class="fw-semibold mb-1">You are not holding any property.</div>
                                Choose a plot on <a href="<?= site_url('properties/purchase') ?>">Purchase</a> and use <strong>Hold for <?= \App\Models\ProjectPlotModel::BROKER_HOLD_HOURS ?> hours</strong>.
                            </div>
                        <?php endif; ?>

                        <?php foreach ($holds as $h):
                            $left  = max(0, strtotime($h['held_until']) - time());
                            $hrs   = intdiv($left, 3600);
                            $mins  = intdiv($left % 3600, 60);
                            $size  = rtrim(rtrim(number_format((float) $h['size_value'], 2), '0'), '.');
                        ?>
                            <div class="hp-card">
                                <div class="hp-main">
                                    <div class="hp-title">Plot <?= esc($h['plot_no']) ?></div>
                                    <div class="hp-meta"><?= esc($h['project_name'] ?? 'Project') ?> · <?= $size ?> sq.yd<?= $h['block'] ? ' · Block ' . esc($h['block']) : '' ?><?= $h['facing'] ? ' · ' . esc($h['facing']) . ' facing' : '' ?></div>
                                </div>
                                <div class="hp-time" data-until="<?= strtotime($h['held_until']) ?>">
                                    <div class="lbl">Time left</div>
                                    <div class="val <?= $left <= 3 * 3600 ? 'soon' : '' ?>"><?= $hrs ?>h <?= $mins ?>m</div>
                                    <div class="until">until <?= date('d M, h:i A', strtotime($h['held_until'])) ?></div>
                                </div>
                                <div class="hp-actions">
                                    <?php $cat = ((int) ($h['house_type_id'] ?? 0) > 0 || ($h['project_type'] ?? '') === 'housing') ? 'housing' : (($h['plot_kind'] ?? '') === 'shop' ? 'shop' : 'plot'); ?>
                                    <a class="btn btn-success" href="<?= site_url('properties/purchase?' . http_build_query([
                                        'project' => (int) $h['project_id'], 'cat' => $cat, 'plot' => (int) $h['id'],
                                        'size'    => $cat === 'housing' ? (int) $h['house_type_id'] : \App\Models\ProjectPlotModel::billableUnits((float) $h['size_value']),
                                    ])) ?>">Purchase</a>
                                    <form method="post" action="<?= site_url('properties/hold/release') ?>" class="m-0"
                                          data-confirm="Release plot <?= esc($h['plot_no'], 'attr') ?>? It becomes available to everyone straight away."
                                          data-confirm-title="Release this hold?" data-confirm-tone="danger" data-confirm-ok="Yes, release">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="plot_id" value="<?= (int) $h['id'] ?>">
                                        <button type="submit" class="btn btn-outline-danger">Release</button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        <?php if ($holds !== []): ?>
                            <div class="hp-note"><strong>Purchase</strong> opens that plot straight at the payment plan.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?= view('layouts/footer.php') ?>
        </div>
    </div>
    <?= view('layouts/offcanvas'); ?>

    <script src="<?= site_url('assets/js/vendor.min.js') ?>"></script>
    <script src="<?= site_url('assets/js/app.js?v=20261026') ?>"></script>
    <script>
        // Release sends once: after "Yes, release" the buttons lock until the next page arrives.
        document.querySelectorAll('form[action$="properties/hold/release"]').forEach(function (f) {
            const lock = function () { f.querySelectorAll('button').forEach(function (b) { b.disabled = true; b.textContent = 'Releasing…'; }); };
            const send = f.submit.bind(f);
            f.submit = function () { if (f.dataset.sent) return; f.dataset.sent = '1'; lock(); send(); };
        });
        // The time left counts down (Release asks first: partials/confirm_dialog).
        setInterval(function () {
            document.querySelectorAll('.hp-time[data-until]').forEach(function (t) {
                const left = Math.max(0, Number(t.dataset.until) - Math.floor(Date.now() / 1000));
                const v = t.querySelector('.val');
                v.textContent = Math.floor(left / 3600) + 'h ' + Math.floor((left % 3600) / 60) + 'm';
                v.classList.toggle('soon', left <= 3 * 3600);
                if (left === 0) location.reload();
            });
        }, 30000);
    </script>
<?= view('partials/confirm_dialog') ?>
</body>
</html>
