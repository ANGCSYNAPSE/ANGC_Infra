<!-- ============================================================ -->
<!-- Admin Dashboard View — GSIPL                               -->
<!-- ============================================================ -->
<style>
@import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&display=swap');

:root {
    --ds-font:         'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    --ds-page-bg:      #f1f3f8;
    --ds-border:       #e4e7ef;
    --ds-text:         #111827;
    --ds-muted:        #6b7280;
    --ds-blue:         #2563eb;
    --ds-blue-soft:    #eff4ff;
    --ds-blue-mid:     #dbeafe;
    --ds-green:        #059669;
    --ds-green-soft:   #ecfdf5;
    --ds-amber:        #d97706;
    --ds-amber-soft:   #fffbeb;
    --ds-red:          #dc2626;
    --ds-red-soft:     #fef2f2;
    --ds-indigo:       #4f46e5;
    --ds-indigo-soft:  #eef2ff;
    --ds-teal:         #0d9488;
    --ds-teal-soft:    #f0fdfa;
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
.ds-card:hover { box-shadow: var(--ds-shadow-hover); transform: translateY(-2px); }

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

/* ── Animations ─────────────────────────────────────────── */
@keyframes ds-fade-up { from{opacity:0;transform:translateY(12px)} to{opacity:1;transform:translateY(0)} }
.ds-animate { animation: ds-fade-up .35s ease both; }
.ds-d1{animation-delay:.04s} .ds-d2{animation-delay:.08s} .ds-d3{animation-delay:.12s}
.ds-d4{animation-delay:.16s} .ds-d5{animation-delay:.20s} .ds-d6{animation-delay:.24s}
</style>


<div class="ds-wrap">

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
<div class="row g-3 mb-4">

    <!-- Units Available -->
    <div class="col-xl-2 col-lg-4 col-md-6 ds-animate ds-d1">
        <div class="ds-card" style="border-top:3px solid var(--ds-blue)">
            <div class="ds-kpi">
                <div class="ds-kpi-icon" style="background:var(--ds-blue-soft)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="var(--ds-blue)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                </div>
                <div class="ds-kpi-top">
                    <div class="ds-kpi-label">Units Available</div>
                    <div class="ds-kpi-value"><?= $balanceunits ?></div>
                </div>
                <?php $uaPct = min(100, round(($balanceunits/75000)*100)); ?>
                <div class="ds-kpi-bottom" style="padding:0 0 16px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;padding-top:14px;">
                        <span style="font-size:.62rem;font-weight:700;color:var(--ds-muted);text-transform:uppercase;letter-spacing:.05em;">of 75,000</span>
                        <span style="font-size:.68rem;font-weight:800;color:var(--ds-blue)"><?= $uaPct ?>%</span>
                    </div>
                    <div style="height:6px;border-radius:4px;background:var(--ds-blue-mid);overflow:hidden;">
                        <div style="height:100%;width:<?= $uaPct ?>%;background:var(--ds-blue);border-radius:4px;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Units Sold -->
    <div class="col-xl-2 col-lg-4 col-md-6 ds-animate ds-d2">
        <div class="ds-card" style="border-top:3px solid var(--ds-green)">
            <div class="ds-kpi">
                <div class="ds-kpi-icon" style="background:var(--ds-green-soft)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="var(--ds-green)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                </div>
                <div class="ds-kpi-top">
                    <div class="ds-kpi-label">Units Sold</div>
                    <div class="ds-kpi-value"><?= $totalSold ?></div>
                    <div class="ds-kpi-sub" style="background:var(--ds-green-soft);color:var(--ds-green)">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width:9px;height:9px"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
                        Today: <?= $todaysSold ?>
                    </div>
                </div>
                <?php $usPct = min(100, round(($totalSold/75000)*100)); ?>
                <div class="ds-kpi-bottom" style="padding:0 0 16px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;padding-top:14px;">
                        <span style="font-size:.62rem;font-weight:700;color:var(--ds-muted);text-transform:uppercase;letter-spacing:.05em;">of 75,000</span>
                        <span style="font-size:.68rem;font-weight:800;color:var(--ds-green)"><?= $usPct ?>%</span>
                    </div>
                    <div style="height:6px;border-radius:4px;background:rgba(5,150,105,.15);overflow:hidden;">
                        <div style="height:100%;width:<?= $usPct ?>%;background:var(--ds-green);border-radius:4px;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Commission -->
    <div class="col-xl-2 col-lg-4 col-md-6 ds-animate ds-d3">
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
                <div class="ds-kpi-bottom">
                    <div style="display:flex;gap:3px;align-items:flex-end;height:32px;">
                        <?php foreach([3,5,4,7,5,8,6,9,7,10,8,11] as $h): ?>
                        <div style="flex:1;height:<?= $h*2.8 ?>px;background:rgba(217,119,6,<?= round(0.15+($h/11)*0.55,2) ?>);border-radius:2px 2px 0 0;"></div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Withdrawals -->
    <div class="col-xl-2 col-lg-4 col-md-6 ds-animate ds-d4">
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
                        <path d="M0,22 C15,12 25,26 40,18 C55,10 65,26 80,18 C95,10 108,20 120,14 L120,32 L0,32 Z" fill="rgba(220,38,38,0.08)"/>
                        <path d="M0,22 C15,12 25,26 40,18 C55,10 65,26 80,18 C95,10 108,20 120,14" fill="none" stroke="rgba(220,38,38,0.35)" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Team Volume -->
    <div class="col-xl-2 col-lg-4 col-md-6 ds-animate ds-d5">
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
    <div class="col-xl-2 col-lg-4 col-md-6 ds-animate ds-d6">
        <div class="ds-card" style="border-top:3px solid var(--ds-indigo)">
            <div class="ds-kpi">
                <div class="ds-kpi-icon" style="background:var(--ds-indigo-soft)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="var(--ds-indigo)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <div class="ds-kpi-top">
                    <div class="ds-kpi-label">Members</div>
                    <div class="ds-kpi-value"><?= $totusers ?></div>
                </div>
                <div class="ds-kpi-bottom" style="padding:14px 0 16px;">
                    <div style="display:flex;flex-wrap:wrap;gap:5px;">
                        <?php $filled = min(20, (int)$totusers); for($i=0;$i<20;$i++): ?>
                        <div style="width:9px;height:9px;border-radius:50%;background:<?= $i < $filled ? 'var(--ds-indigo)' : 'rgba(79,70,229,0.13)' ?>;transition:background .3s;"></div>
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
            <div class="ds-metric-row" style="background:#fff5f5">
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
            <div class="ds-metric-row">
                <div class="ds-metric-left"><div class="ds-metric-label">Rank Income / Rewards</div><div class="ds-metric-val"><?= $rankIncome ?></div></div>
                <span class="ds-tag" style="background:var(--ds-amber-soft);color:var(--ds-amber)">Rank</span>
            </div>
            <div class="ds-metric-row">
                <div class="ds-metric-left"><div class="ds-metric-label">Total Royalty Income</div><div class="ds-metric-val"><?= $lifeTimeIncome ?></div></div>
                <span class="ds-tag" style="background:var(--ds-indigo-soft);color:var(--ds-indigo)">Lifetime</span>
            </div>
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
            <div class="ds-metric-row" style="background:#f0fdf4">
                <div class="ds-metric-left"><div class="ds-metric-label" style="color:var(--ds-green)">Withdrawal Done</div><div class="ds-metric-val" style="color:var(--ds-green)"><?= $withdrawalDone ?></div></div>
                <span class="ds-tag" style="background:var(--ds-green-soft);color:var(--ds-green)">Cleared</span>
            </div>
            
            
        </div>
    </div>

</div>

<!-- REGISTRY DISTRIBUTION CHART -->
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
                    <div id="session-os" class="apex-charts" data-colors="#2563eb,#059669,#e8eaf0" style="width:100%"></div>
                    <p style="font-size:.7rem;font-weight:700;color:var(--ds-muted);margin-top:4px;text-transform:uppercase;letter-spacing:.06em">Distribution</p>
                </div>
                <div class="col-md-3 py-3 px-4" style="border-right:1px solid var(--ds-border)">
                    <div class="ds-reg-item"><div class="ds-reg-label">Request in Process</div><div class="ds-reg-val">0</div></div>
                    <div class="ds-reg-item"><div class="ds-reg-label">Process Done</div><div class="ds-reg-val">0</div></div>
                    <div class="ds-reg-item"><div class="ds-reg-label">Process Pending</div><div class="ds-reg-val">0</div></div>
                </div>
                <div class="col-md-3 py-3 px-4" style="border-right:1px solid var(--ds-border)">
                    <div class="ds-reg-item"><div class="ds-reg-label">Registry Done</div><div class="ds-reg-val">0</div></div>
                    <div class="ds-reg-item"><div class="ds-reg-label">Registry Received</div><div class="ds-reg-val">0</div></div>
                    <div class="ds-reg-item"><div class="ds-reg-label">Registry Scanned</div><div class="ds-reg-val">0</div></div>
                </div>
                <div class="col-md-3 py-3 px-4">
                    <div class="ds-reg-item"><div class="ds-reg-label">Registry Uploaded</div><div class="ds-reg-val">0</div></div>
                    <div class="ds-reg-item"><div class="ds-reg-label">Registry Delivered</div><div class="ds-reg-val">0</div></div>
                    <div class="ds-reg-item"><div class="ds-reg-label">Delivery Pending</div><div class="ds-reg-val">0</div></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- REGISTRY DETAILS -->
<div class="row mb-4 ds-animate ds-d6">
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
</div>

</div><!-- /.ds-wrap -->

<!-- CREDIT NOTES MODAL -->
<div class="modal fade" id="creditNotesModal" tabindex="-1" aria-labelledby="creditNotesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg" style="border-radius:16px;overflow:hidden;font-family:var(--ds-font);">
            <div class="modal-header border-0 px-4 py-3" style="background:linear-gradient(135deg,#1e40af,#2563eb)">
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
            var st=isUsed?'background:#ecfdf5;color:#059669':'background:#eff4ff;color:#2563eb';
            return '<tr>'
                +'<td class="ps-4" style="color:#9ca3af;font-size:.78rem">'+(start+idx+1)+'</td>'
                +'<td style="font-family:monospace;font-size:.8rem;font-weight:600;color:#2563eb">'+esc(row.credit_note_number||'—')+'</td>'
                +'<td><div style="display:flex;align-items:center;gap:8px">'
                +'<div style="width:30px;height:30px;border-radius:8px;background:#eff4ff;color:#2563eb;display:flex;align-items:center;justify-content:center;font-size:.65rem;font-weight:800;flex-shrink:0">'+initials(row.user_name)+'</div>'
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

    function esc(s){var d=document.createElement('div');d.textContent=s;return d.innerHTML;}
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