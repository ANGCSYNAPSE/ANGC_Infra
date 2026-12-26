<!-- ============================================================ -->
<!-- Admin Dashboard View — ANGC Infra                               -->
<!-- ============================================================ -->
<style>
@import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&display=swap');

:root {
    --ds-font:         'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    --ds-page-bg:      #f1f3f8;
    --ds-border:       #e4e7ef;
    --ds-text:         #111827;
    --ds-muted:        #6b7280;
    --ds-blue:         #f45d3d;
    --ds-blue-soft:    #fdeee9;
    --ds-blue-mid:     #fbd5cb;
    --ds-green:        #43a88f;
    --ds-green-soft:   #e7f6f1;
    --ds-amber:        #e2b84d;
    --ds-amber-soft:   #fbf3dd;
    --ds-red:          #dd5c7a;
    --ds-red-soft:     #fdecf0;
    --ds-indigo:       #333333;
    --ds-indigo-soft:  #fdeee9;
    --ds-teal:         #43a88f;
    --ds-teal-soft:    #e7f6f1;
    --ds-radius:       14px;
    --ds-radius-sm:    8px;
    --ds-shadow:       0 1px 3px rgba(0,0,0,0.06), 0 2px 8px rgba(0,0,0,0.04);
    --ds-shadow-hover: 0 4px 16px rgba(0,0,0,0.10), 0 2px 6px rgba(0,0,0,0.05);
}

.ds-wrap * { font-family: var(--ds-font); box-sizing: border-box; }
.ds-wrap { background: var(--ds-page-bg); padding: 2px 0 8px; }

/* ── Cards ──────────────────────────────────────────────── */
.ds-card {
    background: #fff;
    border: 1px solid var(--ds-border);
    border-radius: var(--ds-radius);
    box-shadow: var(--ds-shadow);
    transition: box-shadow .2s ease, transform .18s ease;
    overflow: hidden;
}

/* ── Section panels ─────────────────────────────────────── */
.ds-card-panel {
    background: #fff;
    border: 1px solid var(--ds-border);
    border-radius: var(--ds-radius);
    box-shadow: var(--ds-shadow);
    overflow: hidden;
}

/* ── KPI cards ──────────────────────────────────────────── */
.ds-kpi {
    padding: 20px 20px 0 20px;
    position: relative;
    display: flex;
    flex-direction: column;
    min-height: 158px;
}
.ds-kpi-top  { flex: 1; }
.ds-kpi-bottom { margin-top: auto; line-height: 0; }
.ds-kpi-label {
    font-size: .7rem;
    font-weight: 500;
    letter-spacing: .03em;
    text-transform: uppercase;
    color: var(--ds-muted);
    margin-bottom: 8px;
    padding-right: 46px;
}
.ds-kpi-value {
    font-size: 1.6rem;
    font-weight: 700;
    color: var(--ds-text);
    line-height: 1;
    font-variant-numeric: tabular-nums;
    letter-spacing: -.02em;
}
.ds-kpi-value.sm { font-size: 1.2rem; }
.ds-kpi-sub {
    font-size: .72rem;
    font-weight: 600;
    margin-top: 9px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 9px;
    border-radius: 6px;
}
.ds-kpi-icon {
    position: absolute;
    top: 18px; right: 16px;
    width: 38px; height: 38px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
}
.ds-kpi-icon svg { width: 17px; height: 17px; }

/* ── Section headers — left accent + subtle tint ────────── */
.ds-section-head {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 16px 22px;
    border-bottom: 1px solid var(--ds-border);
    background: #fafbfd;
    border-left: 4px solid transparent;
}
.ds-section-icon {
    width: 32px; height: 32px;
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.ds-section-icon svg { width: 15px; height: 15px; }
.ds-section-title {
    font-size: .92rem;
    font-weight: 700;
    color: var(--ds-text);
    margin: 0;
}

/* ── Metric rows — Image 1 spacing ─────────────────────── */
.ds-metric-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 16px 22px;
    border-bottom: 1px solid var(--ds-border);
    transition: background .12s;
    gap: 12px;
}
.ds-metric-row:last-child { border-bottom: none; }
.ds-metric-row:hover { background: #f9fafb; }
.ds-metric-left { flex: 1; min-width: 0; }
.ds-metric-label {
    font-size: .7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .06em;
    color: var(--ds-muted);
    margin-bottom: 5px;
}
.ds-metric-val {
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--ds-text);
    font-variant-numeric: tabular-nums;
    letter-spacing: -.02em;
    line-height: 1.15;
}

/* ── Status tags — pill-shaped, sentence case ───────────── */
.ds-tag {
    font-size: .72rem;
    font-weight: 700;
    padding: 4px 12px;
    border-radius: 20px;
    white-space: nowrap;
    flex-shrink: 0;
    letter-spacing: .02em;
    display: inline-block;
}

/* ── Action buttons ─────────────────────────────────────── */
.ds-btn {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: .76rem;
    font-weight: 700;
    padding: 6px 14px;
    border-radius: 20px;
    border: none;
    cursor: pointer;
    white-space: nowrap;
    flex-shrink: 0;
    letter-spacing: .01em;
    text-decoration: none;
    font-family: var(--ds-font);
    transition: filter .15s ease, transform .1s ease, box-shadow .15s ease;
    box-shadow: 0 1px 4px rgba(0,0,0,0.10);
}
.ds-btn:hover {
    filter: brightness(1.06);
    transform: translateY(-1px);
    box-shadow: 0 3px 10px rgba(0,0,0,0.14);
    text-decoration: none;
}
.ds-btn:active { transform: translateY(0); filter: brightness(.97); }
.ds-btn-primary { background: var(--ds-blue); color: #fff; }
.ds-btn-success { background: var(--ds-green); color: #fff; }
.ds-btn-warning { background: var(--ds-amber); color: #fff; }
.ds-btn-danger  { background: var(--ds-red); color: #fff; }
.ds-btn-outline-primary {
    background: #fff;
    color: var(--ds-blue);
    border: 1.5px solid var(--ds-blue);
    box-shadow: none;
}
.ds-btn-outline-primary:hover { background: var(--ds-blue); color: #fff; }

/* ── Registry ───────────────────────────────────────────── */
.ds-reg-col { padding: 20px 24px; border-right: 1px solid var(--ds-border); }
.ds-reg-col:last-child { border-right: none; }
.ds-reg-item { margin-bottom: 18px; }
.ds-reg-item:last-child { margin-bottom: 0; }
.ds-reg-label { font-size: .68rem; font-weight: 500; text-transform: uppercase; letter-spacing: .05em; color: var(--ds-muted); margin-bottom: 3px; }
.ds-reg-val { font-size: 1.35rem; font-weight: 700; color: var(--ds-text); font-variant-numeric: tabular-nums; letter-spacing: -.02em; }

/* ── Banner ─────────────────────────────────────────────── */
.ds-banner { border-radius: var(--ds-radius); overflow: hidden; position: relative; min-height: 150px; box-shadow: var(--ds-shadow); }
.ds-banner img { width: 100%; max-height: 210px; object-fit: cover; display: block; }
.ds-banner-overlay { position: absolute; inset: 0; background: linear-gradient(100deg,rgba(10,14,30,.85) 0%,rgba(10,14,30,.45) 55%,transparent 100%); display: flex; align-items: center; padding: 28px 36px; }
.ds-banner-tag { font-size: .65rem; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; color: rgba(255,255,255,.55); margin-bottom: 7px; }
.ds-banner-title { font-size: 1.4rem; font-weight: 700; color: #fff; line-height: 1.2; margin-bottom: 7px; }
.ds-banner-desc { font-size: .82rem; color: rgba(255,255,255,.6); max-width: 480px; margin-bottom: 16px; }
.ds-banner-btn { display: inline-flex; align-items: center; gap: 6px; background: #fff; color: var(--ds-text); font-size: .78rem; font-weight: 600; padding: 8px 18px; border-radius: 40px; text-decoration: none; box-shadow: 0 2px 8px rgba(0,0,0,.2); transition: transform .15s, box-shadow .15s; }
.ds-banner-btn:hover { transform: translateY(-1px); box-shadow: 0 4px 16px rgba(0,0,0,.25); color: var(--ds-text); text-decoration: none; }

/* ── Compact form, above the project threshold ─────────────── */
.ds-bar-select { flex: 1 1 auto; min-width: 0; display: flex; align-items: center; gap: 10px; }
.ds-bar-select select { flex: 0 1 460px; min-width: 0; font-family: inherit; font-size: .82rem; font-weight: 600; color: var(--ds-text); background: #f7f8fc; border: 1.5px solid var(--ds-border); border-radius: 10px; padding: 10px 14px; cursor: pointer; transition: border-color .15s, background .15s; }
.ds-bar-select select:hover { border-color: var(--ds-blue); background: #fff; }
.ds-bar-select select:focus-visible { outline: 2px solid var(--ds-blue); outline-offset: 1px; }
/* The dropdown hides the selection inside a control, so the chosen project is
   restated beside it — otherwise past six projects you lose the "where am I"
   signal the segments gave for free. */
.ds-bar-current { display: flex; align-items: center; gap: 8px; font-variant-numeric: tabular-nums; white-space: nowrap; overflow: hidden; padding: 6px 12px; border-radius: 10px; background: rgba(244,93,61,.08); border-left: 4px solid var(--ds-blue); }
.ds-bar-current .who { font-size: .78rem; font-weight: 800; color: var(--ds-blue); }
.ds-bar-current .n { font-size: 1.05rem; font-weight: 800; color: var(--ds-text); letter-spacing: -.02em; }
.ds-bar-current .m { font-size: .68rem; font-weight: 600; color: var(--ds-muted); }

/* ── Combined bar: selector AND per-project figures in one control ── */
.ds-bar { display: flex; align-items: stretch; flex-wrap: wrap; gap: 8px; padding: 10px; background: #fff; border: 1px solid var(--ds-border); border-radius: var(--ds-radius); box-shadow: var(--ds-shadow); margin-bottom: 20px; }
.ds-bar-label { display: flex; align-items: center; padding: 0 10px 0 6px; font-size: .62rem; font-weight: 700; text-transform: uppercase; letter-spacing: .07em; color: var(--ds-muted); white-space: nowrap; }
/* Unselected segments deliberately recede: flat, muted, no accent. The
   selected one is the only thing on the bar carrying colour, so "which project
   am I looking at" is answerable at a glance rather than by hunting a border. */
.ds-bar-seg { position: relative; flex: 1 1 190px; min-width: 0; display: block; padding: 10px 14px; border-radius: 10px; border: 1.5px solid transparent; background: #f4f5f9; text-decoration: none; color: inherit; transition: border-color .15s, background .15s, transform .15s, box-shadow .15s; }
.ds-bar-seg .ds-bar-name { color: var(--ds-muted); }
.ds-bar-seg .ds-bar-units,
.ds-bar-seg .ds-bar-rev { color: #6b7280; }
.ds-bar-seg .ds-bar-track { background: rgba(17,24,39,.08); }
.ds-bar-seg .ds-bar-track span { background: #9ca3af; }
.ds-bar-seg:hover { border-color: rgba(244,93,61,.45); background: #fff; text-decoration: none; color: inherit; transform: translateY(-1px); }

/* Tinted fill, not white. The bar's own surface is white and the unselected
   segments are grey, so a white selected segment sat between the two rather
   than standing apart from both. An accent wash makes it read as filled while
   keeping the figures on a light ground — a solid blue would force the numbers
   to reverse out and lose the tabular clarity they need. */
.ds-bar-seg.is-active { background: linear-gradient(180deg, #fdeee9 0%, #fdeee9 100%); border-color: var(--ds-blue); box-shadow: 0 0 0 3px rgba(244,93,61,.14), 0 4px 14px -6px rgba(244,93,61,.45); transform: translateY(-1px); padding-left: 18px; }
.ds-bar-seg.is-active:hover { background: linear-gradient(180deg, #fdeee9 0%, #dbe7ff 100%); }
/* Accent rail down the left edge — the strongest cheap signal at a glance. */
.ds-bar-seg.is-active::before { content: ''; position: absolute; left: 0; top: 8px; bottom: 8px; width: 4px; border-radius: 0 3px 3px 0; background: var(--ds-blue); }
/* Deeper blue than the accent on the tinted ground: --ds-blue (#f45d3d) gives
   only 4.36:1 there, under AA for text this size. #d94a2b reaches 5.65:1 while
   still reading as the same accent. */
.ds-bar-seg.is-active .ds-bar-name { color: #d94a2b; font-weight: 800; }
.ds-bar-seg.is-active .ds-bar-of,
.ds-bar-seg.is-active .ds-bar-current .m { color: #4b5563; }
.ds-bar-seg.is-active .ds-bar-units { color: var(--ds-text); }
.ds-bar-seg.is-active .ds-bar-rev { color: var(--ds-text); }
.ds-bar-seg.is-active .ds-bar-track { background: rgba(244,93,61,.22); }
.ds-bar-seg.is-active .ds-bar-track span { background: var(--ds-blue); }

/* Explicit word, not only colour — colour alone fails for anyone who cannot
   distinguish it, and "blue border" is not self-describing. */
.ds-bar-viewing { display: inline-flex; align-items: center; gap: 4px; font-size: .55rem; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; color: #fff; background: var(--ds-blue); border-radius: 20px; padding: 2px 7px; white-space: nowrap; }
.ds-bar-seg.all { flex: 0 1 168px; }
.ds-bar-top { display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 5px; }
.ds-bar-name { font-size: .8rem; font-weight: 700; color: var(--ds-text); letter-spacing: -.01em; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.ds-bar-seg.is-active .ds-bar-name { color: var(--ds-blue); }
.ds-bar-dot { width: 7px; height: 7px; border-radius: 50%; flex-shrink: 0; }
.ds-bar-dot.active { background: var(--ds-green); }
.ds-bar-dot.sold_out { background: var(--ds-amber); }
.ds-bar-dot.disabled, .ds-bar-dot.completed { background: #9ca3af; }
.ds-bar-figs { display: flex; align-items: baseline; gap: 6px; font-variant-numeric: tabular-nums; }
.ds-bar-units { font-size: .95rem; font-weight: 800; color: var(--ds-text); letter-spacing: -.02em; }
.ds-bar-of { font-size: .64rem; font-weight: 600; color: var(--ds-muted); }
.ds-bar-rev { margin-left: auto; font-size: .7rem; font-weight: 700; color: var(--ds-text); }
.ds-bar-track { height: 4px; border-radius: 3px; background: rgba(244,93,61,.14); overflow: hidden; margin-top: 7px; }
.ds-bar-track span { display: block; height: 100%; background: var(--ds-blue); border-radius: 3px; }
.ds-bar-note { display: flex; align-items: center; align-self: center; padding: 5px 10px; margin-left: auto; font-size: .66rem; color: #8a6d1d; background: #fef6d8; border: 1px solid #f6e3a1; border-radius: 8px; white-space: nowrap; }   /* light-yellow note; pale yellow text alone is unreadable on white */
@media (max-width: 700px) { .ds-bar-seg, .ds-bar-seg.all { flex: 1 1 100%; } .ds-bar-note { margin-left: 0; padding-top: 4px; } }

/* ── Animations ─────────────────────────────────────────── */
@keyframes ds-fade-up { from{opacity:0;transform:translateY(12px)} to{opacity:1;transform:translateY(0)} }
.ds-animate { animation: ds-fade-up .35s ease both; }
.ds-d1{animation-delay:.04s} .ds-d2{animation-delay:.08s} .ds-d3{animation-delay:.12s}
.ds-d4{animation-delay:.16s} .ds-d5{animation-delay:.20s} .ds-d6{animation-delay:.24s}
/* Phones: two KPI cards a row, sized down so the figures fit, every card in a row the same height */
@media (max-width: 767.98px) {
    .ds-kpi-row { --bs-gutter-x: 10px; --bs-gutter-y: 10px; }
    .ds-kpi-row .ds-card, .ds-kpi-row .ds-kpi { height: 100%; }
    .ds-kpi-row .ds-kpi { padding: 14px 12px 0; min-height: 128px; }
    .ds-kpi-row .ds-kpi-icon { top: 10px; right: 10px; width: 30px; height: 30px; }
    .ds-kpi-row .ds-kpi-icon svg { width: 14px; height: 14px; }
    .ds-kpi-row .ds-kpi-label { font-size: .62rem; padding-right: 34px; min-height: 2.4em; margin-bottom: 6px; }
    .ds-kpi-row .ds-kpi-value { font-size: 1.3rem; }
    .ds-kpi-row .ds-kpi-value.sm { font-size: 1rem; }
    .ds-kpi-row .ds-kpi-sub { font-size: .64rem; padding: 2px 7px; }
}
</style>


<div class="ds-wrap">

<?php if (!empty($portfolio) && count($portfolio) > 1): ?>
<?php
// ── COMBINED BAR (candidate) ─────────────────────────────────────────────
// One control doing both jobs: it selects the project scope AND shows each
// project's own figures, so the estate reads at a glance without a separate
// strip above the switcher.
//
// The "All Projects" segment deliberately shows revenue and a project count,
// NOT a unit total — HYBRID FARMIN sells units and Nova Grid sells plots, and
// adding them gives a number that answers nothing. Money is additive; units
// are not.
$barTotalRevenue = 0.0;
foreach ($portfolio as $pc) { $barTotalRevenue += (float) $pc['revenue']; }
?>
<div class="ds-bar ds-animate ds-d1">
    <span class="ds-bar-label">Showing</span>

<?php if (!empty($portfolioCompact)): ?>
    <?php
        // Above PORTFOLIO_BAR_MAX projects, segments would wrap onto extra rows
        // and push the KPIs down the page. One dropdown instead — constant
        // height at any count, with each project's figures in its label so the
        // information is not lost, only relocated.
        //
        // Grouped by status because most projects in a large estate are
        // finished: a completed 2019 project should not sit between two live
        // launches competing for attention.
        $barActive = $barDone = [];
        foreach ($portfolio as $pc) {
            if (($pc['status'] ?? 'active') === 'active') {
                $barActive[] = $pc;
            } else {
                $barDone[] = $pc;
            }
        }
        $barCurrent = null;
        foreach ($portfolio as $pc) {
            if (($projectScope ?? null) === (int) $pc['id']) { $barCurrent = $pc; break; }
        }
        $barOpt = static fn(array $pc): string => sprintf(
            '%s  ·  %s / %s %s  ·  ₹%s',
            $pc['name'],
            number_format($pc['sold']),
            number_format($pc['total']),
            $pc['unit_label'],
            number_format((float) $pc['revenue'], 0)
        );
    ?>
    <div class="ds-bar-select">
        <select onchange="if(this.value)window.location.href=this.value;" aria-label="Select project scope">
            <option value="<?= site_url('dashboard') ?>?project=all"<?= ($projectScope ?? null) === null ? ' selected' : '' ?>>
                All Projects  ·  <?= count($portfolio) ?> projects  ·  &#8377;<?= number_format($barTotalRevenue, 0) ?>
            </option>
            <?php if ($barActive): ?>
                <optgroup label="Active">
                    <?php foreach ($barActive as $pc): ?>
                        <option value="<?= site_url('dashboard') ?>?project=<?= (int) $pc['id'] ?>"<?= ($projectScope ?? null) === (int) $pc['id'] ? ' selected' : '' ?>><?= esc($barOpt($pc)) ?></option>
                    <?php endforeach; ?>
                </optgroup>
            <?php endif; ?>
            <?php if ($barDone): ?>
                <optgroup label="Sold out / completed (<?= count($barDone) ?>)">
                    <?php foreach ($barDone as $pc): ?>
                        <option value="<?= site_url('dashboard') ?>?project=<?= (int) $pc['id'] ?>"<?= ($projectScope ?? null) === (int) $pc['id'] ? ' selected' : '' ?>><?= esc($barOpt($pc)) ?></option>
                    <?php endforeach; ?>
                </optgroup>
            <?php endif; ?>
        </select>

        <?php if ($barCurrent): ?>
            <span class="ds-bar-current">
                <span class="who"><?= esc($barCurrent['name']) ?></span>
                <span class="n"><?= number_format($barCurrent['sold']) ?></span>
                <span class="m">/ <?= number_format($barCurrent['total']) ?> <?= esc($barCurrent['unit_label']) ?></span>
                <span class="n">&#8377;<?= number_format((float) $barCurrent['revenue'], 0) ?></span>
                <span class="m"><?= number_format((float) $barCurrent['pct'], 2) ?>% sold</span>
            </span>
        <?php else: ?>
            <span class="ds-bar-current">
                <span class="who">All Projects</span>
                <span class="n">&#8377;<?= number_format($barTotalRevenue, 0) ?></span>
                <span class="m">across <?= count($portfolio) ?> projects</span>
            </span>
        <?php endif; ?>
    </div>
<?php else: ?>

    <a class="ds-bar-seg all<?= ($projectScope ?? null) === null ? ' is-active' : '' ?>"
       href="<?= site_url('dashboard') ?>?project=all"
       <?= ($projectScope ?? null) === null ? 'aria-current="true"' : '' ?>>
        <div class="ds-bar-top">
            <span class="ds-bar-name">All Projects</span>
            <?php if (($projectScope ?? null) === null): ?>
                <span class="ds-bar-viewing">Viewing</span>
            <?php endif; ?>
        </div>
        <div class="ds-bar-figs">
            <span class="ds-bar-units">&#8377;<?= number_format($barTotalRevenue, 0) ?></span>
            <span class="ds-bar-of"><?= count($portfolio) ?> projects</span>
        </div>
    </a>

    <?php foreach ($portfolio as $pc): ?>
        <a class="ds-bar-seg<?= ($projectScope ?? null) === (int) $pc['id'] ? ' is-active' : '' ?>"
           href="<?= site_url('dashboard') ?>?project=<?= (int) $pc['id'] ?>"
           <?= ($projectScope ?? null) === (int) $pc['id'] ? 'aria-current="true"' : '' ?>
           title="<?= esc($pc['name']) ?> — <?= esc(str_replace('_', ' ', $pc['status'])) ?>">
            <div class="ds-bar-top">
                <span class="ds-bar-name"><?= esc($pc['name']) ?></span>
                <?php if (($projectScope ?? null) === (int) $pc['id']): ?>
                    <span class="ds-bar-viewing">Viewing</span>
                <?php else: ?>
                    <span class="ds-bar-dot <?= esc($pc['status']) ?>"></span>
                <?php endif; ?>
            </div>
            <div class="ds-bar-figs">
                <span class="ds-bar-units"><?= number_format($pc['sold']) ?></span>
                <span class="ds-bar-of">/ <?= number_format($pc['total']) ?> <?= esc($pc['unit_label']) ?></span>
                <span class="ds-bar-rev">&#8377;<?= number_format((float) $pc['revenue'], 0) ?></span>
            </div>
            <div class="ds-bar-track"><span style="width:<?= max(0.6, (float) $pc['pct']) ?>%"></span></div>
        </a>
    <?php endforeach; ?>
<?php endif; ?>

    <span class="ds-bar-note">Withdrawals remain company-wide; all sale, income, member and registry figures follow this project</span>
</div>

<?php endif; ?>

<?php if (!empty($activeBanners)): $banner = $activeBanners[0]; ?>
<!-- BANNER -->
<div class="row mb-4 ds-animate ds-d1">
    <div class="col-12">
        <div class="ds-banner">
            <img src="<?= isset($banner['image_path']) ? base_url($banner['image_path']) : '' ?>" alt="Banner">
            <div class="ds-banner-overlay">
                <div>
                    <div class="ds-banner-tag">Featured Project</div>
                    <div class="ds-banner-title"><?= esc($banner['heading'] ?? '') ?></div>
                    <div class="ds-banner-desc d-none d-md-block"><?= esc($banner['content'] ?? '') ?></div>
                    <?php if (!empty($banner['link_url'])): ?>
                    <a href="<?= esc($banner['link_url']) ?>" class="ds-banner-btn">
                        Explore Now
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="width:12px;height:12px"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- KPI CARDS -->
<div class="row g-3 mb-4 ds-kpi-row">

    <!-- Plots Available -->
    <div class="col-6 col-xl-2 col-lg-4 col-md-6 ds-animate ds-d1">
        <div class="ds-card" style="border-top:3px solid var(--ds-blue)">
            <div class="ds-kpi">
                <div class="ds-kpi-icon" style="background:var(--ds-blue-soft)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="var(--ds-blue)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                </div>
                <div class="ds-kpi-top">
                    <div class="ds-kpi-label">Plots Available</div>
                    <div class="ds-kpi-value"><?= $balanceunits ?></div>
                </div>
                <?php
                    $uaPct = $totalProperties > 0 ? min(100, round(($balanceunits/$totalProperties)*100)) : 0;
                    // Numerator and denominator now come from the same scope.
                    // Say how many projects that is, so a portfolio total is
                    // never mistaken for a single project's inventory.
                    $scopeCount = (int) ($inventoryScope['projects'] ?? 1);
                    $scopeSuffix = ($projectScope === null && $scopeCount > 1)
                        ? ' · ' . $scopeCount . ' projects' : '';
                ?>
                <div class="ds-kpi-bottom" style="padding:0 0 16px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;padding-top:14px;">
                        <span style="font-size:.62rem;font-weight:700;color:var(--ds-muted);text-transform:uppercase;letter-spacing:.05em;">of <?= number_format((int)$totalProperties) . $scopeSuffix ?></span>
                        <span style="font-size:.68rem;font-weight:800;color:var(--ds-blue)"><?= $uaPct ?>%</span>
                    </div>
                    <div style="height:6px;border-radius:4px;background:var(--ds-blue-mid);overflow:hidden;">
                        <div style="height:100%;width:<?= $uaPct ?>%;background:var(--ds-blue);border-radius:4px;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Plots Sold -->
    <div class="col-6 col-xl-2 col-lg-4 col-md-6 ds-animate ds-d2">
        <div class="ds-card" style="border-top:3px solid var(--ds-green)">
            <div class="ds-kpi">
                <div class="ds-kpi-icon" style="background:var(--ds-green-soft)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="var(--ds-green)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                </div>
                <div class="ds-kpi-top">
                    <div class="ds-kpi-label">Plots Sold</div>
                    <div class="ds-kpi-value"><?= $totalSold ?></div>
                    <div class="ds-kpi-sub" style="background:var(--ds-green-soft);color:var(--ds-green)">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width:9px;height:9px"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
                        Today: <?= $todaysSold ?>
                    </div>
                </div>
                <?php $usPct = $totalProperties > 0 ? min(100, round(($totalSold/$totalProperties)*100)) : 0; ?>
                <div class="ds-kpi-bottom" style="padding:0 0 16px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;padding-top:14px;">
                        <span style="font-size:.62rem;font-weight:700;color:var(--ds-muted);text-transform:uppercase;letter-spacing:.05em;">of <?= number_format((int)$totalProperties) . ($scopeSuffix ?? '') ?></span>
                        <span style="font-size:.68rem;font-weight:800;color:var(--ds-green)"><?= $usPct ?>%</span>
                    </div>
                    <div style="height:6px;border-radius:4px;background:rgba(67,168,143,.15);overflow:hidden;">
                        <div style="height:100%;width:<?= $usPct ?>%;background:var(--ds-green);border-radius:4px;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Commission -->
    <div class="col-6 col-xl-2 col-lg-4 col-md-6 ds-animate ds-d3">
        <div class="ds-card" style="border-top:3px solid var(--ds-amber)">
            <div class="ds-kpi">
                <div class="ds-kpi-icon" style="background:var(--ds-amber-soft)">
                    <span style="font-size:15px;font-weight:800;color:var(--ds-amber)">₹</span>
                </div>
                <div class="ds-kpi-top">
                    <div class="ds-kpi-label">Commission</div>
                    <div class="ds-kpi-value sm"><?= $totalCommission ?></div>
                    <div class="ds-kpi-sub" style="background:var(--ds-green-soft);color:var(--ds-green)">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width:9px;height:9px"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
                        Earned
                    </div>
                </div>
                <div class="ds-kpi-bottom" style="padding-bottom:8px;">
                    <?php
                        // Real commission per calendar month (Jan..Dec) this year; a month's bar grows as commission is earned in it.
                        $cm      = array_map('floatval', (array) ($commissionMonthly ?? array_fill(0, 12, 0)));
                        $cmMax   = max($cm) > 0 ? max($cm) : 0.0;
                        $cmPeak  = $cmMax > 0 ? array_search($cmMax, $cm, true) : -1;
                        $cmNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
                    ?>
                    <div class="ng-bars" data-real="1" style="height:44px;margin-bottom:4px;">
                        <?php foreach ($cm as $i => $v): ?>
                        <div class="ng-bar<?= $i === $cmPeak ? ' is-peak' : '' ?>"
                             style="height:<?= $cmMax > 0 ? max(5, (int) round($v / $cmMax * 44)) : 5 ?>px;"
                             title="<?= $cmNames[$i] ?> <?= date('Y') ?>: ₹<?= number_format($v, 2) ?>"></div>
                        <?php endforeach; ?>
                    </div>
                    <div class="ng-months" style="display:flex;gap:6px;margin-top:5px;">
                        <?php foreach ($cmNames as $i => $mn): ?>
                        <span style="flex:1;min-width:4px;text-align:center;font-size:.6rem;line-height:1;<?= $i + 1 === (int) date('n') ? 'font-weight:800;color:#141416;' : 'font-weight:600;color:#8e8e93;' ?>"
                              title="<?= $mn ?>"><?= $mn[0] ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Withdrawals -->
    <div class="col-6 col-xl-2 col-lg-4 col-md-6 ds-animate ds-d4">
        <div class="ds-card" style="border-top:3px solid var(--ds-red)">
            <div class="ds-kpi">
                <div class="ds-kpi-icon" style="background:var(--ds-red-soft)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="var(--ds-red)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M19 12l-7 7-7-7"/></svg>
                </div>
                <div class="ds-kpi-top">
                    <div class="ds-kpi-label">Withdrawals</div>
                    <div class="ds-kpi-value sm"><?= $withdrawalDone ?></div>
                    <div class="ds-kpi-sub" style="background:var(--ds-red-soft);color:var(--ds-red)">Done</div>
                </div>
                <div class="ds-kpi-bottom">
                    <svg viewBox="0 0 120 32" style="width:100%;height:32px;display:block;" preserveAspectRatio="none">
                        <path d="M0,22 C15,12 25,26 40,18 C55,10 65,26 80,18 C95,10 108,20 120,14 L120,32 L0,32 Z" fill="rgba(221,92,122,0.08)"/>
                        <path d="M0,22 C15,12 25,26 40,18 C55,10 65,26 80,18 C95,10 108,20 120,14" fill="none" stroke="rgba(221,92,122,0.35)" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Team Volume -->
    <div class="col-6 col-xl-2 col-lg-4 col-md-6 ds-animate ds-d5">
        <div class="ds-card" style="border-top:3px solid var(--ds-teal)">
            <div class="ds-kpi">
                <div class="ds-kpi-icon" style="background:var(--ds-teal-soft)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="var(--ds-teal)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                </div>
                <div class="ds-kpi-top">
                    <div class="ds-kpi-label">Team Volume</div>
                    <div class="ds-kpi-value sm"><?= $totalTeamVolume ?></div>
                </div>
                <div class="ds-kpi-bottom">
                    <svg viewBox="0 0 120 36" style="width:100%;height:36px;display:block;" preserveAspectRatio="none">
                        <path d="M0,26 C8,18 16,30 26,22 C36,14 44,26 56,18 C68,10 76,28 88,20 C100,12 110,22 120,16 L120,36 L0,36 Z" fill="rgba(13,148,136,0.1)"/>
                        <path d="M0,26 C8,18 16,30 26,22 C36,14 44,26 56,18 C68,10 76,28 88,20 C100,12 110,22 120,16" fill="none" stroke="var(--ds-teal)" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Members -->
    <div class="col-6 col-xl-2 col-lg-4 col-md-6 ds-animate ds-d6">
        <div class="ds-card" style="border-top:3px solid var(--ds-indigo)">
            <div class="ds-kpi">
                <div class="ds-kpi-icon" style="background:var(--ds-indigo-soft)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="var(--ds-indigo)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <div class="ds-kpi-top">
                    <div class="ds-kpi-label"><?= ($projectScope ?? null) === null ? 'APPROVED Members' : 'Project Members' ?></div>
                    <div class="ds-kpi-value"><?= $totusers ?></div>
                </div>
                <div class="ds-kpi-bottom" style="padding:14px 0 16px;">
                    <div style="display:flex;flex-wrap:wrap;gap:5px;">
                        <?php $filled = min(20, (int)$totusers); for($i=0;$i<20;$i++): ?>
                        <div style="width:9px;height:9px;border-radius:50%;background:<?= $i < $filled ? 'var(--ds-indigo)' : 'rgba(51,51,51,0.13)' ?>;transition:background .3s;"></div>
                        <?php endfor; ?>
                        <?php if($totusers > 20): ?>
                        <span style="font-size:.62rem;font-weight:800;color:var(--ds-indigo);align-self:center;margin-left:2px;">+<?= $totusers-20 ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- VOLUME / INCOME / WITHDRAWAL -->
<div class="row g-3 mb-4">

    <div class="col-xl-4 ds-animate ds-d2">
        <div class="ds-card-panel h-100">
            <div class="ds-section-head" style="border-left:4px solid var(--ds-amber)">
                <div class="ds-section-icon" style="background:var(--ds-amber-soft)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="var(--ds-amber)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                </div>
                <h6 class="ds-section-title">Volume Analytics</h6>
            </div>
            <div class="ds-metric-row">
                <div class="ds-metric-left"><div class="ds-metric-label">Total Team Volume</div><div class="ds-metric-val"><?= $totalTeamVolume ?></div></div>
                <span class="ds-tag" style="background:var(--ds-blue-soft);color:var(--ds-blue)">All Time</span>
            </div>
            <div class="ds-metric-row">
                <div class="ds-metric-left"><div class="ds-metric-label">Team Volume Today</div><div class="ds-metric-val"><?= $todaysTeamVolume ?></div></div>
                <span class="ds-tag" style="background:var(--ds-green-soft);color:var(--ds-green)">Today</span>
            </div>
            <div class="ds-metric-row" style="background:#fdecf0">
                <div class="ds-metric-left"><div class="ds-metric-label" style="color:var(--ds-red)">Unverified Revenue</div><div class="ds-metric-val" style="color:var(--ds-red)"><?= $totalUnverifiedRevenue ?></div></div>
                <span class="ds-tag" style="background:var(--ds-red-soft);color:var(--ds-red)">Pending</span>
            </div>
            <div class="ds-metric-row">
                <div class="ds-metric-left"><div class="ds-metric-label">Credit Note Volume</div><div class="ds-metric-val"><?= $creditNoteVolume ?></div></div>
                <button type="button" class="ds-btn ds-btn-outline-primary"
                    data-bs-toggle="modal" data-bs-target="#creditNotesModal">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:11px;height:11px"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
                    Details
                </button>
            </div>
        </div>
    </div>

    <div class="col-xl-4 ds-animate ds-d3">
        <div class="ds-card-panel h-100">
            <div class="ds-section-head" style="border-left:4px solid var(--ds-green)">
                <div class="ds-section-icon" style="background:var(--ds-green-soft)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="var(--ds-green)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.21 15.89A10 10 0 1 1 8 2.83"/><path d="M22 12A10 10 0 0 0 12 2v10z"/></svg>
                </div>
                <h6 class="ds-section-title">Income Distribution</h6>
            </div>
            <div class="ds-metric-row">
                <div class="ds-metric-left"><div class="ds-metric-label">Direct Income</div><div class="ds-metric-val"><?= $directIncome ?></div></div>
                <span class="ds-tag" style="background:var(--ds-green-soft);color:var(--ds-green)">Till Date</span>
            </div>
            <div class="ds-metric-row">
                <div class="ds-metric-left"><div class="ds-metric-label">Passup Income</div><div class="ds-metric-val"><?= $passUpIncome ?></div></div>
            </div>
            <?php /* Rank Income / Rewards and Total Royalty Income intentionally hidden. */ ?>
        </div>
    </div>

    <div class="col-xl-4 ds-animate ds-d4">
        <div class="ds-card-panel h-100">
            <div class="ds-section-head" style="border-left:4px solid var(--ds-red)">
                <div class="ds-section-icon" style="background:var(--ds-red-soft)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="var(--ds-red)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                </div>
                <h6 class="ds-section-title">Withdrawal Status</h6>
            </div>
            <div class="ds-metric-row">
                <div class="ds-metric-left"><div class="ds-metric-label">Combined Amount</div><div class="ds-metric-val"><?= $totalWithdrawal ?></div></div> 
            </div>
            <div class="ds-metric-row">
                <div class="ds-metric-left">
                    <div class="ds-metric-label">Pending / Processing</div>
                    <div class="ds-metric-val" style="color:var(--ds-red)">
                        <?= $newUserWithdrawalRequestCount ?>
                        <span style="font-size:.82rem;font-weight:500;color:var(--ds-muted);margin-left:4px">(<?= $newUserWithdrawalRequest ?>)</span>
                    </div>
                </div>
                <span class="ds-tag" style="background:var(--ds-red-soft);color:var(--ds-red)">Queued</span>
            </div>
            <div class="ds-metric-row">
                <div class="ds-metric-left"><div class="ds-metric-label">Available Balance</div><div class="ds-metric-val" style="color:var(--ds-blue)"><?= $withdrawalBalance ?></div></div> 
                <span class="ds-tag" style="background:var(--ds-blue-soft);color:var(--ds-blue)">Ready</span>
            </div>
            <div class="ds-metric-row" style="background:#e7f6f1">
                <div class="ds-metric-left"><div class="ds-metric-label" style="color:var(--ds-green)">Withdrawal Done</div><div class="ds-metric-val" style="color:var(--ds-green)"><?= $withdrawalDone ?></div></div>
                <span class="ds-tag" style="background:var(--ds-green-soft);color:var(--ds-green)">Cleared</span>
            </div>
            
            
        </div>
    </div>

</div>

<!-- REGISTRY DISTRIBUTION CHART (admin-toggleable via settings: registry_chart_enabled) -->
<?php if (!empty($showRegistryChart)): ?>
<?php
    // Funnel counts + monthly chart series computed in DashboardController::index().
    $rd     = $registryDistribution ?? [];
    $rdT    = $rd['tiles'] ?? [];
    $rdC    = $rd['chart'] ?? ['categories' => [], 'request' => [], 'received' => [], 'uploaded' => []];
    $rdVal  = static fn(string $k): int => (int) ($rdT[$k] ?? 0);
?>
<div class="row mb-4 ds-animate ds-d5">
    <div class="col-12">
        <div class="ds-card">
            <div class="ds-section-head">
                <div class="ds-section-icon" style="background:var(--ds-teal-soft)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="var(--ds-teal)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                </div>
                <h6 class="ds-section-title">Registry Overview — Distribution</h6>
            </div>
            <div class="row g-0 align-items-center">
                <div class="col-md-3 d-flex flex-column align-items-center justify-content-center py-4" style="border-right:1px solid var(--ds-border)">
                    <div id="registry-dist-chart" class="apex-charts" style="width:100%;min-height:180px"></div>
                    <p style="font-size:.7rem;font-weight:700;color:var(--ds-muted);margin-top:4px;text-transform:uppercase;letter-spacing:.06em">Monthly Throughput</p>
                </div>
                <div class="col-md-3 py-3 px-4" style="border-right:1px solid var(--ds-border)">
                    <div class="ds-reg-item"><div class="ds-reg-label">Request in Process</div><div class="ds-reg-val"><?= $rdVal('request_in_process') ?></div></div>
                    <div class="ds-reg-item"><div class="ds-reg-label">Process Done</div><div class="ds-reg-val"><?= $rdVal('process_done') ?></div></div>
                    <div class="ds-reg-item"><div class="ds-reg-label">Process Pending</div><div class="ds-reg-val" style="color:var(--ds-amber)"><?= $rdVal('process_pending') ?></div></div>
                    <?php $rdMissed = $rdVal('process_missed'); ?>
                    <a href="<?= site_url('registry/missedbookings') ?>" class="ds-reg-item" style="text-decoration:none;display:flex;align-items:center;justify-content:space-between;<?= $rdMissed > 0 ? 'background:var(--ds-red-soft);border-radius:8px;padding:6px 8px;margin:2px -8px 0;' : '' ?>" title="Registry requests whose booked date has passed without action — assign a new date">
                        <div class="ds-reg-label" style="<?= $rdMissed > 0 ? 'color:var(--ds-red);font-weight:700;' : '' ?>">Missed / Overdue <?php if ($rdMissed > 0): ?><i class="mdi mdi-calendar-alert"></i><?php endif; ?></div>
                        <div class="ds-reg-val" style="color:var(--ds-red)"><?= $rdMissed ?><?php if ($rdMissed > 0): ?> <i class="mdi mdi-chevron-right" style="font-size:.9rem;"></i><?php endif; ?></div>
                    </a>
                </div>
                <div class="col-md-3 py-3 px-4" style="border-right:1px solid var(--ds-border)">
                    <div class="ds-reg-item"><div class="ds-reg-label">Registry Done</div><div class="ds-reg-val"><?= $rdVal('registry_done') ?></div></div>
                    <div class="ds-reg-item"><div class="ds-reg-label">Registry Received</div><div class="ds-reg-val"><?= $rdVal('registry_received') ?></div></div>
                    <div class="ds-reg-item"><div class="ds-reg-label">Registry Scanned</div><div class="ds-reg-val"><?= $rdVal('registry_scanned') ?></div></div>
                </div>
                <div class="col-md-3 py-3 px-4">
                    <div class="ds-reg-item"><div class="ds-reg-label">Registry Uploaded</div><div class="ds-reg-val"><?= $rdVal('registry_uploaded') ?></div></div>
                    <div class="ds-reg-item"><div class="ds-reg-label">Registry Delivered</div><div class="ds-reg-val" style="color:var(--ds-green)"><?= $rdVal('registry_delivered') ?></div></div>
                    <div class="ds-reg-item"><div class="ds-reg-label">Delivery Pending</div><div class="ds-reg-val" style="color:var(--ds-red)"><?= $rdVal('delivery_pending') ?></div></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Self-contained ApexCharts init for the registry chart (no jQuery / theme-init
     dependency, so it renders reliably on local and prod). -->
<script>
(function () {
    var render = function () {
        var el = document.getElementById('registry-dist-chart');
        if (!el || typeof ApexCharts === 'undefined') return;
        var opts = {
            chart: { type: 'bar', height: 190, stacked: true, toolbar: { show: false }, sparkline: { enabled: false } },
            plotOptions: { bar: { horizontal: false, columnWidth: '38%', borderRadius: 7, borderRadiusApplication: 'end' } },
            dataLabels: { enabled: false },
            legend: { show: true, position: 'bottom', fontSize: '10px', markers: { width: 8, height: 8 }, itemMargin: { horizontal: 5 } },
            colors: ['#f45d3d', '#222222', '#fbc6b9'],
            series: [
                { name: 'Request',  data: <?= json_encode(array_map('intval', $rdC['request']  ?? [])) ?> },
                { name: 'Received', data: <?= json_encode(array_map('intval', $rdC['received'] ?? [])) ?> },
                { name: 'Uploaded', data: <?= json_encode(array_map('intval', $rdC['uploaded'] ?? [])) ?> }
            ],
            xaxis: { categories: <?= json_encode(array_values($rdC['categories'] ?? [])) ?>, labels: { style: { fontSize: '9px' } } },
            yaxis: { labels: { style: { fontSize: '9px' }, formatter: function (v) { return Math.round(v); } } },
            grid: { padding: { left: 0, right: 0 }, borderColor: '#ececec', strokeDashArray: 4 }
        };
        try { new ApexCharts(el, opts).render(); } catch (e) { if (window.console) console.error('registry chart', e); }
    };
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', render);
    } else {
        render();
    }
})();
</script>
<?php endif; /* showRegistryChart */ ?>

<!-- REGISTRY DETAILS -->
<!-- <div class="row mb-4 ds-animate ds-d6">
    <div class="col-12">
        <div class="ds-card">
            <div class="ds-section-head">
                <div class="ds-section-icon" style="background:var(--ds-indigo-soft)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="var(--ds-indigo)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                </div>
                <h6 class="ds-section-title">Registry Details Overview</h6>
            </div>
            <div class="row g-0">
                <div class="col-md-4 ds-reg-col">
                    <div class="mb-3"><span class="ds-tag" style="background:var(--ds-blue-soft);color:var(--ds-blue)">Verification</span></div>
                    <div class="ds-reg-item"><div class="ds-reg-label">Total Registry</div><div class="ds-reg-val"><?= $registryStats['total'] ?? 0 ?></div></div>
                    <div class="ds-reg-item"><div class="ds-reg-label">Verified</div><div class="ds-reg-val" style="color:var(--ds-green)"><?= $registryStats['verified'] ?? 0 ?></div></div>
                    <div class="ds-reg-item"><div class="ds-reg-label">Pending Verification</div><div class="ds-reg-val" style="color:var(--ds-amber)"><?= $registryStats['pending_verif'] ?? 0 ?></div></div>
                </div>
                <div class="col-md-4 ds-reg-col">
                    <div class="mb-3"><span class="ds-tag" style="background:var(--ds-amber-soft);color:var(--ds-amber)">Scheduling</span></div>
                    <div class="ds-reg-item"><div class="ds-reg-label">Scheduled</div><div class="ds-reg-val"><?= $registryStats['scheduled'] ?? 0 ?></div></div>
                    <div class="ds-reg-item"><div class="ds-reg-label">Rescheduled</div><div class="ds-reg-val" style="color:var(--ds-amber)"><?= $registryStats['rescheduled'] ?? 0 ?></div></div>
                    <div class="ds-reg-item"><div class="ds-reg-label">Cancelled</div><div class="ds-reg-val" style="color:var(--ds-red)"><?= $registryStats['cancelled'] ?? 0 ?></div></div>
                </div>
                <div class="col-md-4 ds-reg-col">
                    <div class="mb-3"><span class="ds-tag" style="background:var(--ds-teal-soft);color:var(--ds-teal)">Delivery</span></div>
                    <div class="ds-reg-item"><div class="ds-reg-label">Registry Received</div><div class="ds-reg-val"><?= $registryStats['received'] ?? 0 ?></div></div>
                    <div class="ds-reg-item"><div class="ds-reg-label">Registry Delivered</div><div class="ds-reg-val" style="color:var(--ds-green)"><?= $registryStats['delivered'] ?? 0 ?></div></div>
                    <div class="ds-reg-item"><div class="ds-reg-label">Delivery Pending</div><div class="ds-reg-val" style="color:var(--ds-red)"><?= $registryStats['delivery_pending'] ?? 0 ?></div></div>
                </div>
            </div>
        </div>
    </div>
</div> -->

<!-- ============================================================ -->
<!-- UPCOMING PAYMENTS GRID — admin sees who's due to pay         -->
<!-- ============================================================ -->
<?php if (!empty($upcomingPayments)): ?>
<?php
    $upTotPart  = (float)($upcomingPayments['totals']['part']  ?? 0);
    $upTot90    = (float)($upcomingPayments['totals']['90day'] ?? 0);
    $upTotEmi   = (float)($upcomingPayments['totals']['emi']   ?? 0);
    $upTotAll   = (float)($upcomingPayments['totals']['all']   ?? 0);
    $upCount    = (int)  ($upcomingPayments['count']           ?? 0);
    $upFmt      = fn($n) => '₹' . number_format((int)round($n), 0, '.', ',');
?>
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="ds-card-panel">
            <!-- Section header — matches other panels (icon + title + accent bar) -->
            <div class="ds-section-head" style="border-left:4px solid var(--ds-blue);justify-content:space-between;flex-wrap:wrap;gap:10px;">
                <div class="d-flex align-items-center gap-3">
                    <div class="ds-section-icon" style="background:var(--ds-blue-soft)">
                        <svg viewBox="0 0 24 24" fill="none" stroke="var(--ds-blue)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    </div>
                    <div>
                        <h6 class="ds-section-title mb-1">Upcoming Payments &mdash; Next 30 Days</h6>
                        <div style="color:var(--ds-muted);font-size:.74rem;font-weight:500;">All instalments due (or overdue) across all users in the upcoming window.</div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <select id="up-window-days" class="form-select form-select-sm" style="width:140px;font-size:.82rem;">
                        <option value="7">Next 7 days</option>
                        <option value="15">Next 15 days</option>
                        <option value="30" selected>Next 30 days</option>
                        <option value="60">Next 60 days</option>
                        <option value="90">Next 90 days</option>
                    </select>
                    <button type="button" id="up-refresh-btn" class="btn btn-sm" style="background:var(--ds-blue-soft);color:var(--ds-blue);border:none;font-weight:600;font-size:.78rem;border-radius:8px;padding:6px 12px;">
                        <i class="fas fa-sync-alt me-1"></i>Refresh
                    </button>
                </div>
            </div>

            <!-- Padded body — gives the rest of the panel its breathing room -->
            <div class="up-body" style="padding:18px 22px 22px;">

                <!-- Stat tiles: per-plan + grand total -->
                <div class="row g-2 mb-3">
                    <div class="col-6 col-md-3">
                        <div class="up-stat-tile" data-filter="part" style="border-color:var(--ds-amber);background:var(--ds-amber-soft);">
                            <div class="up-stat-label" style="color:var(--ds-amber);">Part Payment</div>
                            <div class="up-stat-value" id="up-total-part" style="color:#8a6414;"><?= $upFmt($upTotPart) ?></div>
                            <div class="up-stat-sub">Click to filter</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="up-stat-tile" data-filter="90day" style="border-color:var(--ds-teal);background:var(--ds-teal-soft);">
                            <div class="up-stat-label" style="color:var(--ds-teal);">90-Day Plan</div>
                            <div class="up-stat-value" id="up-total-90day" style="color:#134e4a;"><?= $upFmt($upTot90) ?></div>
                            <div class="up-stat-sub">Click to filter</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="up-stat-tile" data-filter="emi" style="border-color:var(--ds-indigo);background:var(--ds-indigo-soft);">
                            <div class="up-stat-label" style="color:var(--ds-indigo);">Company Instl.</div>
                            <div class="up-stat-value" id="up-total-emi" style="color:#312e81;"><?= $upFmt($upTotEmi) ?></div>
                            <div class="up-stat-sub">Click to filter</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="up-stat-tile up-stat-all" data-filter="all" style="border-color:var(--ds-blue);background:var(--ds-blue-soft);">
                            <div class="up-stat-label" style="color:var(--ds-blue);">All Plans</div>
                            <div class="up-stat-value" id="up-total-all" style="color:#1e3a8a;"><?= $upFmt($upTotAll) ?></div>
                            <div class="up-stat-sub"><span id="up-count-all"><?= $upCount ?></span> payment<?= $upCount === 1 ? '' : 's' ?></div>
                        </div>
                    </div>
                </div>

                <!-- Search + active filter pill -->
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <div class="input-group" style="max-width:280px;">
                        <span class="input-group-text bg-white border-end-0" style="border-color:#e8eaf0">
                            <svg viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2" style="width:13px;height:13px"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        </span>
                        <input type="text" id="up-search" class="form-control border-start-0 ps-0" placeholder="Search user, email, sale ID…" style="font-size:.82rem;border-color:#e8eaf0">
                    </div>
                    <span id="up-filter-pill" class="ds-tag d-none" style="background:#fff;border:1px solid var(--ds-border);font-size:.74rem;padding:5px 10px;cursor:pointer;color:var(--ds-text);">
                        <span id="up-filter-label"></span>
                        <span class="ms-1" style="font-weight:800;">×</span>
                    </span>
                    <div class="ms-auto" style="color:var(--ds-muted);font-size:.78rem;">
                        Showing <strong id="up-shown-count">0</strong> of <strong id="up-row-count"><?= $upCount ?></strong>
                    </div>
                </div>

                <!-- Grid states -->
                <div id="up-loading" class="d-none text-center py-4">
                    <div class="spinner-border" role="status" style="color:var(--ds-blue);width:2rem;height:2rem;"></div>
                    <p class="mb-0 mt-2" style="color:var(--ds-muted);font-size:.85rem;">Loading…</p>
                </div>
                <div id="up-empty" class="d-none text-center py-5" style="background:#f8fafc;border-radius:10px;border:1px dashed var(--ds-border);">
                    <div style="background:#f1f5f9;border-radius:12px;display:inline-flex;padding:14px;margin-bottom:10px;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" style="width:24px;height:24px"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    </div>
                    <p style="color:var(--ds-muted);font-weight:600;margin:0;">No upcoming payments in this window</p>
                </div>
                <div id="up-table-wrap" class="table-responsive" style="border:1px solid var(--ds-border);border-radius:10px;overflow:hidden;">
                    <table class="table table-hover align-middle mb-0" style="font-size:.84rem;">
                        <thead style="background:#f8fafc;border-bottom:2px solid var(--ds-border);">
                            <tr>
                                <th class="ps-3 py-3" style="color:var(--ds-muted);font-size:.68rem;text-transform:uppercase;letter-spacing:.06em;font-weight:700;width:44px">#</th>
                                <th class="py-3" style="color:var(--ds-muted);font-size:.68rem;text-transform:uppercase;letter-spacing:.06em;font-weight:700;">User</th>
                                <th class="py-3" style="color:var(--ds-muted);font-size:.68rem;text-transform:uppercase;letter-spacing:.06em;font-weight:700;">Sale ID</th>
                                <th class="py-3" style="color:var(--ds-muted);font-size:.68rem;text-transform:uppercase;letter-spacing:.06em;font-weight:700;">Plan</th>
                                <th class="py-3" style="color:var(--ds-muted);font-size:.68rem;text-transform:uppercase;letter-spacing:.06em;font-weight:700;">Instalment</th>
                                <th class="py-3 text-end" style="color:var(--ds-muted);font-size:.68rem;text-transform:uppercase;letter-spacing:.06em;font-weight:700;">Amount</th>
                                <th class="py-3" style="color:var(--ds-muted);font-size:.68rem;text-transform:uppercase;letter-spacing:.06em;font-weight:700;">Due</th>
                                <th class="py-3 pe-3 text-center" style="color:var(--ds-muted);font-size:.68rem;text-transform:uppercase;letter-spacing:.06em;font-weight:700;width:220px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="up-tbody"><!-- rows injected by JS --></tbody>
                    </table>
                </div>

            </div><!-- /.up-body -->
        </div>
    </div>
</div>

<style>
.up-stat-tile {
    border: 1px solid var(--ds-border);
    border-left: 4px solid var(--ds-border);
    border-radius: 10px;
    padding: 14px 16px;
    cursor: pointer;
    transition: transform .15s, box-shadow .15s;
}
.up-stat-tile:hover { transform: translateY(-2px); box-shadow: var(--ds-shadow); }
.up-stat-tile.is-active { box-shadow: 0 0 0 2px rgba(244,93,61,.25), var(--ds-shadow); }
.up-stat-label  { font-size: .7rem; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; }
.up-stat-value  { font-size: 1.25rem; font-weight: 800; line-height: 1.2; margin: 4px 0; }
.up-stat-sub    { color: var(--ds-muted); font-size: .68rem; font-weight: 600; }

.up-plan-badge { font-size: .68rem; padding: 3px 9px; border-radius: 20px; font-weight: 700; display: inline-block; }
.up-plan-badge.is-part  { background: var(--ds-amber-soft); color: #8a6414; }
.up-plan-badge.is-90day { background: var(--ds-teal-soft);  color: #115e59; }
.up-plan-badge.is-emi   { background: var(--ds-indigo-soft);color: #d94a2b; }
.up-plan-badge.is-tds   { background: #ecfeff; color: #0e7490; border: 1px solid #67e8f9; }

.up-due-pill  { font-size: .7rem; font-weight: 700; padding: 3px 8px; border-radius: 6px; display: inline-block; }
.up-due-pill.is-overdue { background: var(--ds-red-soft);   color: var(--ds-red); }
.up-due-pill.is-soon    { background: var(--ds-amber-soft); color: var(--ds-amber); }
.up-due-pill.is-ok      { background: var(--ds-green-soft); color: var(--ds-green); }

.up-action-btn {
    border: none; border-radius: 6px; padding: 5px 9px;
    font-size: .72rem; font-weight: 700; cursor: pointer;
    transition: all .15s;
}
.up-action-btn:hover { transform: translateY(-1px); box-shadow: 0 2px 6px rgba(0,0,0,.08); }
.up-action-btn:disabled { opacity: 0.6; cursor: not-allowed; transform: none; box-shadow: none; }
.up-action-btn.is-remind     { background: var(--ds-blue-soft);  color: var(--ds-blue); }
.up-action-btn.is-remind-tds { background: #ecfeff;              color: #0891b2; }
.up-action-btn.is-link       { background: var(--ds-green-soft); color: var(--ds-green); }
.up-action-btn.is-copy       { background: #f1f5f9; color: var(--ds-text); }
</style>

<script>
(function () {
    'use strict';

    var ENDPOINT_LIST    = '<?= site_url('dashboard/getUpcomingPayments') ?>';
    var ENDPOINT_REMIND  = '<?= site_url('dashboard/sendPaymentReminder') ?>';
    var PAYNOW_BASE      = '<?= site_url('payments/pay-now') ?>';

    // CSRF token — name/hash pulled from PHP. The hash rotates on every POST,
    // so after each successful reminder we read the fresh hash from the JSON
    // response (CodeIgniter returns it as `csrf_hash`) and store it here so
    // the next click doesn't fail with 403.
    var CSRF_NAME = '<?= csrf_token() ?>';
    var CSRF_HASH = '<?= csrf_hash() ?>';

    var allRows = [], filtered = [], activeFilter = 'all', windowDays = 30;
    var $tbody       = document.getElementById('up-tbody');
    var $loading     = document.getElementById('up-loading');
    var $empty       = document.getElementById('up-empty');
    var $tableWrap   = document.getElementById('up-table-wrap');
    var $search      = document.getElementById('up-search');
    var $window      = document.getElementById('up-window-days');
    var $refreshBtn  = document.getElementById('up-refresh-btn');
    var $filterPill  = document.getElementById('up-filter-pill');
    var $filterLabel = document.getElementById('up-filter-label');
    var $rowCount    = document.getElementById('up-row-count');
    var $shownCount  = document.getElementById('up-shown-count');
    var $tiles       = document.querySelectorAll('.up-stat-tile');

    function escHtml(s) { return String(s ?? '').replace(/[&<>"']/g, c => '&#' + c.charCodeAt(0) + ';'); }
    function initials(n) { if (!n) return '?'; return n.trim().split(/\s+/).map(function(w){ return w[0]; }).slice(0,2).join('').toUpperCase(); }
    function fmtINR(n) {
        if (n == null || isNaN(n)) return '—';
        return '₹' + Math.round(Number(n)).toLocaleString('en-IN');
    }
    function fmtDate(ymd) {
        if (!ymd) return '—';
        try { return new Date(ymd).toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' }); }
        catch (e) { return ymd; }
    }
    function planLabel(p) {
        return { part: 'Part Payment', '90day': '90-Day Plan', emi: 'Company Instl.' }[p] || p;
    }
    function setState(s) {
        $loading.classList.add('d-none');
        $empty.classList.add('d-none');
        $tableWrap.classList.add('d-none');
        if (s === 'loading') $loading.classList.remove('d-none');
        else if (s === 'empty') $empty.classList.remove('d-none');
        else if (s === 'table') $tableWrap.classList.remove('d-none');
    }

    function fetchData() {
        setState('loading');
        fetch(ENDPOINT_LIST + '?days=' + encodeURIComponent(windowDays), {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        })
            .then(function (r) { return r.ok ? r.json() : Promise.reject(r.statusText); })
            .then(function (data) {
                if (!data.success) throw new Error(data.message || 'Server error');
                allRows = data.rows || [];

                // Update stat tiles from server-computed totals
                document.getElementById('up-total-part').textContent  = (data.totals_fmt && data.totals_fmt.part)  || fmtINR(data.totals.part);
                document.getElementById('up-total-90day').textContent = (data.totals_fmt && data.totals_fmt['90day']) || fmtINR(data.totals['90day']);
                document.getElementById('up-total-emi').textContent   = (data.totals_fmt && data.totals_fmt.emi)   || fmtINR(data.totals.emi);
                document.getElementById('up-total-all').textContent   = (data.totals_fmt && data.totals_fmt.all)   || fmtINR(data.totals.all);
                document.getElementById('up-count-all').textContent   = data.count || 0;
                $rowCount.textContent = data.count || 0;

                applyFiltersAndRender();
            })
            .catch(function (err) {
                console.error('upcoming fetch error', err);
                allRows = [];
                applyFiltersAndRender();
            });
    }

    function applyFiltersAndRender() {
        var q = ($search.value || '').trim().toLowerCase();
        filtered = allRows.filter(function (r) {
            if (activeFilter !== 'all' && r.plan !== activeFilter) return false;
            if (q) {
                var hay = (r.user_name + ' ' + r.user_email + ' ' + r.sale_id).toLowerCase();
                if (hay.indexOf(q) === -1) return false;
            }
            return true;
        });
        render();
    }

    function render() {
        $shownCount.textContent = filtered.length;
        if (!filtered.length) { setState('empty'); return; }
        setState('table');

        $tbody.innerHTML = filtered.map(function (r, idx) {
            var dueClass = r.days_until_due < 0 ? 'is-overdue'
                         : r.days_until_due <= 7 ? 'is-soon'
                         : 'is-ok';
            var dueText  = r.days_until_due < 0 ? Math.abs(r.days_until_due) + 'd overdue'
                         : r.days_until_due === 0 ? 'Due today'
                         : 'In ' + r.days_until_due + 'd';

            // TDS-residual rows get a distinct teal styling + a different
            // action set (no Pay Now link — TDS is submitted to tax authority,
            // not paid to the company). The row is shaded teal to make it
            // visually distinct from regular instalment rows at a glance.
            var isTds = !!r.is_tds_residual;
            var rowStyle = isTds ? ' style="background:#ecfeff;"' : '';

            var planBadge = isTds
                ? '<span class="up-plan-badge is-tds" title="Outstanding TDS — to be submitted by user as self-assessment"><i class="fas fa-info-circle me-1"></i>TDS Pending</span>'
                : '<span class="up-plan-badge is-' + r.plan + '">' + escHtml(planLabel(r.plan)) + '</span>';

            var actionsHtml;
            if (isTds) {
                // For TDS rows: a single "Remind TDS" button. No Pay Now link,
                // no Copy Link — those would route to the top-up flow which
                // is the wrong action for a TDS self-assessment.
                actionsHtml = ''
                    + '<button type="button" class="up-action-btn is-remind-tds" data-act="remind-tds" data-user="' + r.user_id + '" data-sale="' + escHtml(r.sale_id) + '" title="Remind user to submit TDS challan"><i class="fas fa-bell me-1"></i>Remind TDS</button>';
            } else {
                actionsHtml = ''
                    + '<button type="button" class="up-action-btn is-remind" data-act="remind" data-user="' + r.user_id + '" data-sale="' + escHtml(r.sale_id) + '" title="Send reminder via email"><i class="fas fa-bell me-1"></i>Remind</button>'
                    + '<button type="button" class="up-action-btn is-copy" data-act="copy" data-url="' + PAYNOW_BASE + '/' + encodeURIComponent(r.sale_id) + '" title="Copy Pay Now link"><i class="fas fa-link me-1"></i>Copy Link</button>'
                    + '<a class="up-action-btn is-link" target="_blank" rel="noopener" href="' + PAYNOW_BASE + '/' + encodeURIComponent(r.sale_id) + '" title="Open Pay Now page (as admin preview)"><i class="fas fa-external-link-alt me-1"></i>Open</a>';
            }

            return ''
                + '<tr' + rowStyle + '>'
                + '<td class="ps-3" style="color:#9ca3af;font-size:.78rem">' + (idx + 1) + '</td>'
                + '<td>'
                +   '<div style="display:flex;align-items:center;gap:8px;">'
                +     '<div style="width:30px;height:30px;border-radius:8px;background:#fdeee9;color:#f45d3d;display:flex;align-items:center;justify-content:center;font-size:.62rem;font-weight:800;flex-shrink:0;">'
                +       escHtml(initials(r.user_name))
                +     '</div>'
                +     '<div style="line-height:1.3;">'
                +       '<div style="font-weight:600;">' + escHtml(r.user_name) + '</div>'
                +       '<div style="color:#6b7280;font-size:.74rem;">' + escHtml(r.user_email || '—') + '</div>'
                +     '</div>'
                +   '</div>'
                + '</td>'
                + '<td style="font-family:monospace;font-size:.78rem;font-weight:600;color:#f45d3d;">' + escHtml(r.sale_id) + '<div style="color:#6b7280;font-size:.7rem;font-family:var(--ds-font);font-weight:500;">' + escHtml(r.sold_units) + ' unit' + (r.sold_units === 1 ? '' : 's') + '</div></td>'
                + '<td>' + planBadge + '</td>'
                + '<td><div style="font-weight:600;">' + escHtml(r.sequence_label || '—') + '</div><div style="color:#6b7280;font-size:.72rem;">' + (isTds ? '1% of total paid · self-assessment' : ('Bal: ' + fmtINR(r.balance))) + '</div></td>'
                + '<td class="text-end" style="font-weight:800;font-size:.92rem;color:' + (isTds ? '#0e7490' : '#0f172a') + ';">' + fmtINR(r.amount_due) + '</td>'
                + '<td><div>' + escHtml(fmtDate(r.due_date)) + '</div><span class="up-due-pill ' + dueClass + '">' + escHtml(dueText) + '</span></td>'
                + '<td class="pe-3 text-center">'
                +   '<div class="d-flex gap-1 justify-content-center flex-wrap">'
                +     actionsHtml
                +   '</div>'
                + '</td>'
                + '</tr>';
        }).join('');
    }

    // ── Wire up filter tiles ──────────────────────────────────────────────
    $tiles.forEach(function (tile) {
        tile.addEventListener('click', function () {
            var f = tile.getAttribute('data-filter') || 'all';
            activeFilter = (activeFilter === f && f !== 'all') ? 'all' : f;
            $tiles.forEach(function (t) {
                t.classList.toggle('is-active', t.getAttribute('data-filter') === activeFilter);
            });
            if (activeFilter === 'all') {
                $filterPill.classList.add('d-none');
            } else {
                $filterLabel.textContent = 'Filter: ' + planLabel(activeFilter);
                $filterPill.classList.remove('d-none');
            }
            applyFiltersAndRender();
        });
    });

    // Click the pill itself to clear the filter
    $filterPill.addEventListener('click', function () {
        activeFilter = 'all';
        $tiles.forEach(function (t) { t.classList.remove('is-active'); });
        $filterPill.classList.add('d-none');
        applyFiltersAndRender();
    });

    // Window-days select
    $window.addEventListener('change', function () {
        windowDays = parseInt(this.value, 10) || 30;
        fetchData();
    });

    // Refresh button
    $refreshBtn.addEventListener('click', fetchData);

    // Search (debounced)
    var st;
    $search.addEventListener('input', function () {
        clearTimeout(st);
        st = setTimeout(applyFiltersAndRender, 200);
    });

    // ── Row actions: Remind + Copy + (Open is a plain anchor) ─────────────
    $tbody.addEventListener('click', function (e) {
        var btn = e.target.closest('button.up-action-btn');
        if (!btn) return;
        var act = btn.getAttribute('data-act');

        if (act === 'remind' || act === 'remind-tds') {
            var userId = btn.getAttribute('data-user');
            var sale   = btn.getAttribute('data-sale');
            var fd = new FormData();
            fd.append('user_id', userId);
            fd.append('sale_id', sale);
            fd.append('method',  'email');
            // 'kind' lets the server pick a TDS-specific message body
            // instead of the generic "pay your instalment" copy.
            fd.append('kind', act === 'remind-tds' ? 'tds' : 'instalment');
            // CSRF token — required by CodeIgniter's CSRF filter for any POST
            fd.append(CSRF_NAME, CSRF_HASH);

            var origHTML = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Sending…';

            // The CSRF hash rotates on every POST anywhere on the page (notifications,
            // other widgets), so a hash captured at page load can be stale by now.
            // Ask the server for the current one right before sending, and retry once
            // on a 403 in case it rotated in between.
            function sendReminder(retry) {
                return fetch('<?= site_url('register-csrf') ?>', { credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
                    .then(function (r) { return r.json(); })
                    .then(function (t) {
                        if (t && t.csrf) { CSRF_NAME = t.csrf.csrf_token_name || CSRF_NAME; CSRF_HASH = t.csrf.csrf_hash || CSRF_HASH; }
                        fd.set(CSRF_NAME, CSRF_HASH);
                        return fetch(ENDPOINT_REMIND, {
                            method: 'POST',
                            body: fd,
                            credentials: 'same-origin',
                            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                        });
                    })
                    .then(function (r) {
                        if (r.status === 403 && retry) { return sendReminder(false); }
                        return r.json();
                    });
            }
            sendReminder(true)
                .then(function (data) {
                    // CodeIgniter rotates the CSRF hash on every successful
                    // POST. Pick up the new hash so the next click works.
                    if (data && data.csrf_hash) {
                        CSRF_HASH = data.csrf_hash;
                    }
                    if (data.success) {
                        btn.innerHTML = '<i class="fas fa-check me-1"></i>Sent';
                        btn.style.background = 'var(--ds-green-soft)';
                        btn.style.color = 'var(--ds-green)';
                        setTimeout(function () {
                            btn.innerHTML = origHTML;
                            btn.style.background = '';
                            btn.style.color = '';
                            btn.disabled = false;
                        }, 2400);
                    } else {
                        btn.innerHTML = '<i class="fas fa-times me-1"></i>Failed';
                        btn.style.background = 'var(--ds-red-soft)';
                        btn.style.color = 'var(--ds-red)';
                        setTimeout(function () {
                            btn.innerHTML = origHTML;
                            btn.style.background = '';
                            btn.style.color = '';
                            btn.disabled = false;
                        }, 2400);
                        alert(data.message || 'Failed to send reminder.');
                    }
                })
                .catch(function (err) {
                    btn.innerHTML = origHTML;
                    btn.disabled = false;
                    alert('Network error: ' + err);
                });
        }

        if (act === 'copy') {
            var url = btn.getAttribute('data-url');
            var done = function () {
                var orig = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check me-1"></i>Copied';
                setTimeout(function () { btn.innerHTML = orig; }, 1600);
            };
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(url).then(done, function () { window.prompt('Copy this Pay Now link:', url); });
            } else {
                window.prompt('Copy this Pay Now link:', url);
            }
        }
    });

    // ── Initial load ───────────────────────────────────────────────────────
    document.addEventListener('DOMContentLoaded', fetchData);
})();
</script>
<?php endif; ?>

</div><!-- /.ds-wrap -->

<!-- CREDIT NOTES MODAL -->
<div class="modal fade" id="creditNotesModal" tabindex="-1" aria-labelledby="creditNotesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg" style="border-radius:16px;overflow:hidden;font-family:var(--ds-font);">
            <div class="modal-header border-0 px-4 py-3" style="background:linear-gradient(135deg,#d94a2b,#f45d3d)">
                <div class="d-flex align-items-center gap-3">
                    <div style="background:rgba(255,255,255,.15);border-radius:10px;padding:8px;display:flex;align-items:center;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" style="width:17px;height:17px"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><line x1="9" y1="15" x2="15" y2="15"/></svg>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-white mb-0" id="creditNotesModalLabel">Used Credit Notes</h5>
                        <small style="color:rgba(255,255,255,.55);font-size:.74rem;">All credit notes applied against payments</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="px-4 py-3 border-bottom d-flex flex-wrap gap-3 align-items-center justify-content-between" style="background:#f8fafc;">
                <div class="d-flex gap-2">
                    <span class="ds-tag" style="background:var(--ds-blue-soft);color:var(--ds-blue);font-size:.75rem;padding:5px 12px;"><span id="cn-total-count">—</span> Notes</span>
                    <span class="ds-tag" style="background:var(--ds-green-soft);color:var(--ds-green);font-size:.75rem;padding:5px 12px;">Total: <strong id="cn-total-volume" class="ms-1">—</strong></span>
                </div>
                <div class="input-group" style="max-width:255px;">
                    <span class="input-group-text bg-white border-end-0" style="border-color:#e8eaf0">
                        <svg viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2" style="width:13px;height:13px"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    </span>
                    <input type="text" id="cn-search" class="form-control border-start-0 ps-0" placeholder="Search user, note #…" style="font-size:.82rem;border-color:#e8eaf0">
                </div>
            </div>
            <div class="modal-body p-0">
                <div id="cn-loading" class="d-flex flex-column align-items-center justify-content-center py-5">
                    <div class="spinner-border mb-3" style="color:var(--ds-blue);width:2.2rem;height:2.2rem;" role="status"></div>
                    <p style="color:var(--ds-muted);font-size:.85rem;font-weight:600;margin:0">Loading…</p>
                </div>
                <div id="cn-error" class="d-none text-center px-4 py-5">
                    <div style="background:var(--ds-red-soft);border-radius:12px;display:inline-flex;padding:12px;margin-bottom:12px">
                        <svg viewBox="0 0 24 24" fill="none" stroke="var(--ds-red)" stroke-width="2" style="width:22px;height:22px"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    </div>
                    <p style="color:var(--ds-red);font-weight:600;margin-bottom:4px">Failed to load credit notes</p>
                    <small id="cn-error-msg" style="color:var(--ds-muted)"></small>
                    <div class="mt-3"><button id="cn-retry-btn" class="btn btn-sm rounded-pill px-4" style="background:var(--ds-red-soft);color:var(--ds-red);border:none;font-weight:600;font-size:.78rem">Retry</button></div>
                </div>
                <div id="cn-empty" class="d-none text-center px-4 py-5">
                    <div style="background:#f1f5f9;border-radius:12px;display:inline-flex;padding:12px;margin-bottom:12px">
                        <svg viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" style="width:22px;height:22px"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                    </div>
                    <p style="color:var(--ds-muted);font-weight:600;margin:0">No credit notes found</p>
                </div>
                <div id="cn-table-wrap" class="d-none">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size:.84rem">
                            <thead style="background:#f8fafc;border-bottom:2px solid var(--ds-border)">
                                <tr>
                                    <th class="ps-4 py-3" style="color:var(--ds-muted);font-size:.7rem;text-transform:uppercase;letter-spacing:.06em;font-weight:700;width:44px">#</th>
                                    <th class="py-3" style="color:var(--ds-muted);font-size:.7rem;text-transform:uppercase;letter-spacing:.06em;font-weight:700">Credit Note #</th>
                                    <th class="py-3" style="color:var(--ds-muted);font-size:.7rem;text-transform:uppercase;letter-spacing:.06em;font-weight:700">User</th>
                                    <th class="py-3" style="color:var(--ds-muted);font-size:.7rem;text-transform:uppercase;letter-spacing:.06em;font-weight:700">Email</th>
                                    <th class="py-3" style="color:var(--ds-muted);font-size:.7rem;text-transform:uppercase;letter-spacing:.06em;font-weight:700">Amount</th>
                                    <th class="py-3" style="color:var(--ds-muted);font-size:.7rem;text-transform:uppercase;letter-spacing:.06em;font-weight:700">Applied On</th>
                                    <th class="py-3 pe-4" style="color:var(--ds-muted);font-size:.7rem;text-transform:uppercase;letter-spacing:.06em;font-weight:700">Status</th>
                                </tr>
                            </thead>
                            <tbody id="cn-tbody"></tbody>
                        </table>
                    </div>
                    <div class="d-flex align-items-center justify-content-between px-4 py-3 border-top" style="background:#f8fafc">
                        <small id="cn-page-info" style="color:var(--ds-muted);font-size:.78rem"></small>
                        <ul class="pagination pagination-sm mb-0 gap-1" id="cn-pagination"></ul>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 px-4 py-3" style="background:#f8fafc">
                <small style="color:var(--ds-muted);font-size:.74rem;margin-right:auto">Showing all credit notes applied against confirmed payments.</small>
                <button type="button" class="btn btn-sm rounded-pill px-4" style="background:#e2e8f0;color:var(--ds-text);border:none;font-size:.8rem;font-weight:600" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
(function(){
    'use strict';
    var ENDPOINT='<?= site_url('dashboard/getCreditNotes') ?>';
    var PER_PAGE=15, allRows=[], filtered=[], currentPage=1;
    var $loading=document.getElementById('cn-loading'),
        $error=document.getElementById('cn-error'),
        $errorMsg=document.getElementById('cn-error-msg'),
        $empty=document.getElementById('cn-empty'),
        $tableWrap=document.getElementById('cn-table-wrap'),
        $tbody=document.getElementById('cn-tbody'),
        $search=document.getElementById('cn-search'),
        $pageInfo=document.getElementById('cn-page-info'),
        $paginatn=document.getElementById('cn-pagination'),
        $count=document.getElementById('cn-total-count'),
        $volume=document.getElementById('cn-total-volume'),
        $retryBtn=document.getElementById('cn-retry-btn');

    function show(el){el.classList.remove('d-none');}
    function hide(el){el.classList.add('d-none');}
    function setState(s){hide($loading);hide($error);hide($empty);hide($tableWrap);
        if(s==='loading')show($loading); else if(s==='error')show($error);
        else if(s==='empty')show($empty); else if(s==='table')show($tableWrap);}

    function fetchCreditNotes(){
        setState('loading');
        fetch(ENDPOINT,{headers:{'X-Requested-With':'XMLHttpRequest','Accept':'application/json'}})
            .then(function(r){return r.ok?r.json():Promise.reject(r.statusText);})
            .then(function(data){
                if(!data.success) throw new Error(data.message||'Server error');
                allRows=data.notes||[]; filtered=allRows.slice();
                $count.textContent=data.total_count??allRows.length;
                $volume.textContent=data.total_volume??'—';
                currentPage=1; render();
            })
            .catch(function(err){$errorMsg.textContent=err; setState('error');});
    }

    function render(){
        if(!filtered.length){setState('empty');return;}
        setState('table');
        var total=Math.ceil(filtered.length/PER_PAGE), start=(currentPage-1)*PER_PAGE;
        var pageRows=filtered.slice(start,start+PER_PAGE);
        $tbody.innerHTML=pageRows.map(function(row,idx){
            var isUsed=String(row.status||'').toLowerCase()==='used';
            var st=isUsed?'background:#e7f6f1;color:#43a88f':'background:#fdeee9;color:#f45d3d';
            return '<tr>'
                +'<td class="ps-4" style="color:#9ca3af;font-size:.78rem">'+(start+idx+1)+'</td>'
                +'<td style="font-family:monospace;font-size:.8rem;font-weight:600;color:#f45d3d">'+esc(row.credit_note_number||'—')+'</td>'
                +'<td><div style="display:flex;align-items:center;gap:8px">'
                +'<div style="width:30px;height:30px;border-radius:8px;background:#fdeee9;color:#f45d3d;display:flex;align-items:center;justify-content:center;font-size:.65rem;font-weight:800;flex-shrink:0">'+initials(row.user_name)+'</div>'
                +'<span style="font-weight:600">'+esc(row.user_name||'—')+'</span></div></td>'
                +'<td style="color:#6b7280;font-size:.82rem">'+esc(row.email||'—')+'</td>'
                +'<td style="font-weight:700">'+esc(row.amount||'—')+'</td>'
                +'<td style="color:#6b7280;font-size:.82rem">'+formatDate(row.applied_at)+'</td>'
                +'<td class="pe-4"><span style="font-size:.7rem;font-weight:700;padding:3px 10px;border-radius:20px;'+st+'">'+esc(row.status||'—')+'</span></td>'
                +'</tr>';
        }).join('');
        renderPagination(total);
        $pageInfo.textContent='Showing '+(start+1)+'–'+Math.min(start+PER_PAGE,filtered.length)+' of '+filtered.length;
    }

    function renderPagination(total){
        if(total<=1){$paginatn.innerHTML='';return;}
        var h='<li class="page-item '+(currentPage===1?'disabled':'')+'"><a class="page-link rounded-3" href="#" data-page="'+(currentPage-1)+'">‹</a></li>';
        var s=Math.max(1,currentPage-2),e=Math.min(total,currentPage+2);
        if(s>1) h+='<li class="page-item disabled"><span class="page-link">…</span></li>';
        for(var p=s;p<=e;p++) h+='<li class="page-item '+(p===currentPage?'active':'')+'"><a class="page-link rounded-3" href="#" data-page="'+p+'">'+p+'</a></li>';
        if(e<total) h+='<li class="page-item disabled"><span class="page-link">…</span></li>';
        h+='<li class="page-item '+(currentPage===total?'disabled':'')+'"><a class="page-link rounded-3" href="#" data-page="'+(currentPage+1)+'">›</a></li>';
        $paginatn.innerHTML=h;
    }

    function esc(s) { return String(s ?? '').replace(/[&<>"']/g, c => '&#' + c.charCodeAt(0) + ';'); }
    function initials(n){if(!n)return'?';return n.trim().split(/\s+/).map(function(w){return w[0];}).slice(0,2).join('').toUpperCase();}
    function formatDate(d){if(!d)return'—';try{return new Date(d).toLocaleDateString('en-IN',{day:'2-digit',month:'short',year:'numeric'});}catch(e){return d;}}

    var modal=document.getElementById('creditNotesModal'), fetched=false;
    modal.addEventListener('show.bs.modal',function(){if(!fetched){fetched=true;fetchCreditNotes();}});
    $retryBtn.addEventListener('click',function(){fetched=false;fetchCreditNotes();fetched=true;});
    $paginatn.addEventListener('click',function(e){
        e.preventDefault();
        var a=e.target.closest('a[data-page]');if(!a)return;
        var p=parseInt(a.dataset.page),tot=Math.ceil(filtered.length/PER_PAGE);
        if(p<1||p>tot)return;
        currentPage=p;render();
        modal.querySelector('.modal-body').scrollTop=0;
    });
    var st2;
    $search.addEventListener('input',function(){
        clearTimeout(st2);
        var q=this.value.trim().toLowerCase();
        st2=setTimeout(function(){
            filtered=q?allRows.filter(function(r){
                return(r.user_name||'').toLowerCase().includes(q)||
                       (r.email||'').toLowerCase().includes(q)||
                       (r.credit_note_number||'').toLowerCase().includes(q);
            }):allRows.slice();
            currentPage=1;render();
        },280);
    });
})();
</script>
