<!-- ============================================================ -->
<!-- User Dashboard View — ANGC Infra                                -->
<!-- ============================================================ -->
<style>
@import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&display=swap');

:root {
    --ds-font:         'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    --ds-page-bg:      #eff6ff;
    --ds-border:       #dbeafe;
    --ds-text:         #111827;
    --ds-muted:        #6b7280;
    --ds-blue:         #2563eb;
    --ds-blue-soft:    #dbeafe;
    --ds-blue-mid:     #bfdbfe;
    --ds-green:        #1d4ed8;
    --ds-green-soft:   #eff6ff;
    --ds-amber:        #60a5fa;
    --ds-amber-soft:   #dbeafe;
    --ds-red:          #dd5c7a;
    --ds-red-soft:     #fdecf0;
    --ds-indigo:       #333333;
    --ds-indigo-soft:  #dbeafe;
    --ds-teal:         #1d4ed8;
    --ds-teal-soft:    #eff6ff;
    --ds-violet:       #333333;
    --ds-violet-soft:  #f5f3ff;
    --ds-radius:       14px;
    --ds-radius-sm:    8px;
    --ds-shadow:       0 1px 3px rgba(0,0,0,0.06), 0 2px 8px rgba(0,0,0,0.04);
    --ds-shadow-hover: 0 4px 16px rgba(0,0,0,0.10), 0 2px 6px rgba(0,0,0,0.05);
}

.user-portal, .user-portal .content-page { background: #eff6ff !important; }
.uds-wrap * { font-family: var(--ds-font); box-sizing: border-box; }
.uds-wrap { background: var(--ds-page-bg); padding: 2px 0 8px; }

/* ── Cards ──────────────────────────────────────────────── */
.uds-card {
    background: #fff;
    border: 1px solid var(--ds-border);
    border-radius: var(--ds-radius);
    box-shadow: var(--ds-shadow);
    transition: box-shadow .2s ease, transform .18s ease;
    overflow: hidden;
}
.uds-card-link { text-decoration: none; display: block; }

/* ── Section panels ─────────────────────────────────────── */
.uds-card-panel {
    background: #fff;
    border: 1px solid var(--ds-border);
    border-radius: var(--ds-radius);
    box-shadow: var(--ds-shadow);
    overflow: hidden;
}

/* ── Welcome hero ───────────────────────────────────────── */
.uds-hero {
    background: #ffffff;
    border: 1px solid #dbeafe;
    border-top: 4px solid #1d4ed8;
    border-radius: var(--ds-radius);
    padding: 28px 28px 0 28px;
    position: relative;
    overflow: hidden;
    min-height: 180px;
    box-shadow: 0 4px 14px rgba(31, 69, 48, .07);
}
.uds-hero::before {
    content: '';
    position: absolute;
    top: -40px; right: -40px;
    width: 200px; height: 200px;
    border-radius: 50%;
    background: #eff6ff;
}
.uds-hero::after {
    content: '';
    position: absolute;
    bottom: -20px; left: 40%;
    width: 260px; height: 260px;
    border-radius: 50%;
    background: #eff6ff;
}
.uds-hero-tag {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    color: #1e40af;
    font-size: .7rem;
    font-weight: 600;
    letter-spacing: .04em;
    padding: 4px 12px;
    border-radius: 20px;
    margin-bottom: 12px;
}
.uds-hero-name {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1e40af;
    line-height: 1.2;
    margin-bottom: 4px;
}
.uds-hero-vol {
    font-size: .9rem;
    font-weight: 400;
    color: #6d7d72;
    margin-bottom: 18px;
}
.uds-hero-vol span {
    font-size: 1.4rem;
    font-weight: 700;
    color: #1e40af;
    font-variant-numeric: tabular-nums;
}
.uds-hero-trend {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #eff6ff;
    border: 1px solid #dbeafe;
    border-radius: 20px;
    padding: 5px 12px;
    font-size: .75rem;
    font-weight: 500;
    color: #1d4ed8;
    margin-bottom: 20px;
}
.uds-hero-trophy {
    position: absolute;
    bottom: 0; right: 16px;
    height: 120px;
    filter: none;
    opacity: .18;
    z-index: 1;
}

/* ── KPI cards ──────────────────────────────────────────── */
.uds-kpi {
    padding: 20px 20px 0 20px;
    position: relative;
    display: flex;
    flex-direction: column;
    min-height: 158px;
}
.uds-kpi-top  { flex: 1; }
.uds-kpi-bottom { margin-top: auto; line-height: 0; }
.uds-kpi-label {
    font-size: .7rem;
    font-weight: 500;
    letter-spacing: .03em;
    text-transform: uppercase;
    color: var(--ds-muted);
    margin-bottom: 8px;
    padding-right: 46px;
}
.uds-kpi-value {
    font-size: 1.6rem;
    font-weight: 700;
    color: var(--ds-text);
    line-height: 1;
    font-variant-numeric: tabular-nums;
    letter-spacing: -.02em;
}
.uds-kpi-value.sm { font-size: 1.2rem; }
.uds-kpi-sub {
    font-size: .72rem;
    font-weight: 600;
    margin-top: 9px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 9px;
    border-radius: 6px;
}
.uds-kpi-icon {
    position: absolute;
    top: 18px; right: 16px;
    width: 38px; height: 38px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
}
.uds-kpi-icon svg { width: 17px; height: 17px; }

/* ── Section headers — left accent + subtle tint ────────── */
.uds-section-head {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 16px 22px;
    border-bottom: 1px solid var(--ds-border);
    background: #fafbfd;
    border-left: 4px solid transparent;
}
.uds-section-icon {
    width: 32px; height: 32px;
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.uds-section-icon svg { width: 15px; height: 15px; }
.uds-section-title {
    font-size: .92rem;
    font-weight: 700;
    color: var(--ds-text);
    margin: 0;
}

/* ── Metric rows — Image 1 spacing ─────────────────────── */
.uds-metric-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 16px 22px;
    border-bottom: 1px solid var(--ds-border);
    transition: background .12s;
    gap: 12px;
}
.uds-metric-row:last-child { border-bottom: none; }
.uds-metric-row:hover { background: #f9fafb; }
.uds-metric-left { flex: 1; min-width: 0; }
.uds-metric-label {
    font-size: .7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .06em;
    color: var(--ds-muted);
    margin-bottom: 5px;
}
.uds-metric-val {
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--ds-text);
    font-variant-numeric: tabular-nums;
    letter-spacing: -.02em;
    line-height: 1.15;
}

/* ── Status tags — pill-shaped, sentence case ───────────── */
.uds-tag {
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
.uds-btn {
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
.uds-btn:hover {
    filter: brightness(1.06);
    transform: translateY(-1px);
    box-shadow: 0 3px 10px rgba(0,0,0,0.14);
    text-decoration: none;
}
.uds-btn:active { transform: translateY(0); filter: brightness(.97); }
.uds-btn-primary { background: var(--ds-blue); color: #fff; }
.uds-btn-success { background: var(--ds-green); color: #fff; }
.uds-btn-warning { background: var(--ds-amber); color: #fff; }
.uds-btn-danger  { background: var(--ds-red); color: #fff; }
.uds-btn-outline-primary {
    background: #fff;
    color: var(--ds-blue);
    border: 1.5px solid var(--ds-blue);
    box-shadow: none;
}
.uds-btn-outline-primary:hover { background: var(--ds-blue); color: #fff; }
.uds-btn-outline-warning {
    background: #fff;
    color: var(--ds-amber);
    border: 1.5px solid var(--ds-amber);
    box-shadow: none;
}
.uds-btn-outline-warning:hover { background: var(--ds-amber); color: #fff; }

/* Team cards */
.uds-team-card {
    border-radius: var(--ds-radius);
    padding: 20px;
    border: 1px solid var(--ds-border);
    box-shadow: var(--ds-shadow);
    transition: box-shadow .2s, transform .2s;
    background: #fff;
}
.uds-team-badge { font-size:.68rem; font-weight:600; letter-spacing:.04em; text-transform:uppercase; padding:3px 10px; border-radius:20px; display:inline-block; margin-bottom:10px; }
.uds-team-val { font-size:1.45rem; font-weight:700; color:var(--ds-text); font-variant-numeric:tabular-nums; margin-bottom:8px; }
.uds-team-meta { font-size:.78rem; color:var(--ds-muted); font-weight:500; display:flex; align-items:center; gap:5px; margin-top:4px; }
.uds-team-meta strong { color:var(--ds-text); font-weight:600; }

/* App promo */
.uds-app-promo {
    background: linear-gradient(135deg, #eff6ff, #eff6ff);
    border: 1px solid #bfdbfe;
    border-radius: var(--ds-radius);
    padding: 14px 18px;
    display: flex;
    align-items: center;
    gap: 14px;
    box-shadow: var(--ds-shadow);
}
.uds-app-qr { border-radius: 10px; overflow: hidden; flex-shrink: 0; box-shadow: 0 2px 8px rgba(0,0,0,.1); }
.uds-app-qr img { display: block; border-radius: 8px; }

/* Banner */
.uds-banner { border-radius:var(--ds-radius); overflow:hidden; position:relative; min-height:150px; box-shadow:var(--ds-shadow); }
.uds-banner img { width:100%; max-height:210px; object-fit:cover; display:block; }
.uds-banner-overlay { position:absolute; inset:0; background:linear-gradient(100deg,rgba(10,14,30,.85) 0%,rgba(10,14,30,.45) 55%,transparent 100%); display:flex; align-items:center; padding:28px 36px; }
.uds-banner-tag { font-size:.65rem; font-weight:600; letter-spacing:.08em; text-transform:uppercase; color:rgba(255,255,255,.55); margin-bottom:7px; }
.uds-banner-title { font-size:1.4rem; font-weight:700; color:#fff; line-height:1.2; margin-bottom:7px; }
.uds-banner-desc { font-size:.82rem; color:rgba(255,255,255,.6); max-width:480px; margin-bottom:16px; }
.uds-banner-btn { display:inline-flex; align-items:center; gap:6px; background:#fff; color:var(--ds-text); font-size:.78rem; font-weight:600; padding:8px 18px; border-radius:40px; text-decoration:none; box-shadow:0 2px 8px rgba(0,0,0,.2); transition:transform .15s,box-shadow .15s; }
.uds-banner-btn:hover { transform:translateY(-1px); box-shadow:0 4px 16px rgba(0,0,0,.25); color:var(--ds-text); text-decoration:none; }

/* Section label */
.uds-section-label { font-size:.7rem; font-weight:600; letter-spacing:.05em; text-transform:uppercase; color:var(--ds-muted); margin-bottom:12px; display:flex; align-items:center; gap:7px; }
.uds-section-label::after { content:''; flex:1; height:1px; background:var(--ds-border); }

/* Animations */
@keyframes uds-fade-up { from{opacity:0;transform:translateY(12px)} to{opacity:1;transform:translateY(0)} }
.uds-animate { animation:uds-fade-up .35s ease both; }
.uds-d1{animation-delay:.04s} .uds-d2{animation-delay:.08s} .uds-d3{animation-delay:.12s}
.uds-d4{animation-delay:.16s} .uds-d5{animation-delay:.20s} .uds-d6{animation-delay:.24s}
.uds-d7{animation-delay:.28s}

/* Modal overrides */
.uds-modal .modal-content { border-radius:14px !important; border:none; overflow:hidden; font-family:var(--ds-font); }
.uds-modal .modal-header { border-bottom:none !important; }
.income-list-item { cursor:pointer; transition:all .2s ease; border-left:3px solid transparent !important; }
.income-list-item:hover { background:#f8fafc !important; border-left-color:var(--ds-border) !important; }
.income-list-item:has(input:checked) { background:var(--ds-blue-soft) !important; border-left-color:var(--ds-blue) !important; }
.custom-checkbox { width:1.4rem; height:1.4rem; border:2px solid #d1d5db !important; cursor:pointer; border-radius:.3rem; }
.custom-checkbox:checked { background-color:var(--ds-blue); border-color:var(--ds-blue) !important; }
/* Legacy pill alias */
.uds-pill { font-size:.7rem; font-weight:600; padding:3px 9px; border-radius:6px; white-space:nowrap; flex-shrink:0; letter-spacing:.01em; display:inline-block; }

/* ──────────────────────────────────────────────────────────
   Pending Payment widget
   ────────────────────────────────────────────────────────── */
/* Header for the due-payments list (shown above the stacked payment rows) */
.upp-list-head {
    display: flex;
    flex-direction: column;
    gap: 2px;
    margin-bottom: 6px;
}
.upp-list-title {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0;
    font-weight: 800;
    color: var(--ds-text, #111827);
}
.upp-list-count {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 22px;
    height: 22px;
    padding: 0 7px;
    font-size: 0.72rem;
    font-weight: 800;
    color: #fff;
    background: #d97706;
    border-radius: 999px;
}
.upp-list-sub {
    font-size: 0.82rem;
    color: var(--ds-muted, #6b7280);
}
.upp-list-head { flex-direction: row; align-items: center; justify-content: space-between; gap: 12px; }
.upp-list-headtext { display: flex; flex-direction: column; gap: 2px; min-width: 0; }
.upp-viewall {
    flex: 0 0 auto;
    border: 1px solid #fde68a;
    background: #fffbeb;
    color: #b45309;
    font-size: 0.8rem;
    font-weight: 700;
    padding: 6px 14px;
    border-radius: 999px;
    cursor: pointer;
}
.upp-viewall:hover { background: #fef3c7; }
/* On the page: 1 card on phones, 2 from md up. Inside the popup every card shows. */
.upp-item.upp-more { display: none; }
@media (max-width: 767.98px) { .upp-item.upp-more-sm { display: none; } }
#upp-all-body { display: flex; flex-direction: column; gap: 16px; }
#upp-all-body .upp-item { display: flex !important; margin: 0 !important; }
#upp-all-body .upp-item.upp-off-page { display: none !important; }
.upp-pager { justify-content: space-between; align-items: center; gap: 10px; flex-wrap: nowrap; }
.upp-pager-info { font-size: .8rem; color: var(--ds-muted, #6b7280); white-space: nowrap; }
.upp-pager-btns { display: flex; align-items: center; gap: 6px; }
.upp-pager-btns button {
    min-width: 34px; height: 34px; padding: 0 10px; border-radius: 999px;
    border: 1px solid #fde68a; background: #fffbeb; color: #b45309;
    font-size: .82rem; font-weight: 700; line-height: 1; cursor: pointer;
}
.upp-pager-btns button.is-active { background: #d97706; border-color: #d97706; color: #fff; }
.upp-pager-btns button:disabled { opacity: .4; cursor: default; }
@media (max-width: 575.98px) { .upp-pager-btns .upp-pg-num { display: none; } }
.uds-pending-payment {
    display: flex;
    align-items: stretch;
    gap: 18px;
    padding: 18px 22px;
    background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
    border: 1px solid #fde68a;
    border-left: 5px solid #d97706;
    border-radius: var(--ds-radius);
    box-shadow: var(--ds-shadow);
}
.uds-pending-payment.is-urgent {
    background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
    border-color: #fecaca;
    border-left-color: #dc2626;
}
.uds-pending-payment.is-overdue {
    background: linear-gradient(135deg, #fef2f2 0%, #fecaca 100%);
    border-color: #fca5a5;
    border-left-color: #b91c1c;
    animation: upp-pulse 2s ease-in-out infinite;
}
/* TDS-residual variant — informational, not urgent. Teal/cyan palette. */
.uds-pending-payment.is-tds {
    background: linear-gradient(135deg, #ecfeff 0%, #cffafe 100%);
    border-color: #67e8f9;
    border-left-color: #0891b2;
    animation: none;
}
.is-tds .upp-icon  { background: rgba(8, 145, 178, 0.12); color: #0891b2; }
.is-tds .upp-title { color: #155e75; }
.is-tds .upp-plan-pill.upp-plan-pill-tds {
    background: rgba(8, 145, 178, 0.12); color: #0e7490; border-color: #67e8f9;
}
.is-tds .upp-amt-label { color: #0e7490; }
.is-tds .upp-amt-value { color: #155e75; }
.is-tds .upp-amt-sub   { color: #0e7490; }
.is-tds .upp-mono { color: #155e75; }
.is-tds .upp-btn.upp-btn-tds {
    background: #0891b2; color: white;
}
.is-tds .upp-btn.upp-btn-tds:hover {
    background: #0e7490;
}
@keyframes upp-pulse {
    0%, 100% { box-shadow: var(--ds-shadow); }
    50% { box-shadow: 0 0 0 4px rgba(220, 38, 38, 0.15); }
}
.upp-icon {
    flex-shrink: 0;
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    background: rgba(217, 119, 6, 0.12);
    color: #d97706;
}
.is-urgent .upp-icon  { background: rgba(220, 38, 38, 0.12); color: #dc2626; }
.is-overdue .upp-icon { background: rgba(185, 28, 28, 0.15); color: #b91c1c; }
.upp-content { flex: 1; min-width: 0; }
.upp-title {
    font-size: 0.88rem;
    font-weight: 800;
    color: #78350f;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.is-urgent .upp-title, .is-overdue .upp-title { color: #991b1b; }
.upp-plan-pill {
    font-size: 0.7rem;
    font-weight: 700;
    padding: 3px 9px;
    border-radius: 6px;
    background: rgba(255,255,255,0.7);
    color: #92400e;
    border: 1px solid #fcd34d;
}
.is-urgent .upp-plan-pill, .is-overdue .upp-plan-pill {
    color: #991b1b;
    border-color: #fecaca;
}
.upp-amount-row {
    display: flex;
    align-items: flex-start;
    gap: 24px;
    flex-wrap: wrap;
}
.upp-amount-block {
    flex-shrink: 0;
    min-width: 140px;
}
.upp-amt-label {
    font-size: 0.7rem;
    font-weight: 700;
    color: #92400e;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 2px;
}
.is-urgent .upp-amt-label, .is-overdue .upp-amt-label { color: #991b1b; }
.upp-amt-value {
    font-size: 1.5rem;
    font-weight: 800;
    color: #78350f;
    line-height: 1.1;
}
.is-urgent .upp-amt-value, .is-overdue .upp-amt-value { color: #991b1b; }
.upp-amt-sub {
    font-size: 0.74rem;
    color: #78350f;
    margin-top: 4px;
    line-height: 1.4;
}
.is-urgent .upp-amt-sub, .is-overdue .upp-amt-sub { color: #991b1b; }
.upp-schedule-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #141416 !important;
    font-weight: 700;
    font-size: 0.78rem;
    text-decoration: none !important;
}
.upp-schedule-link:hover { color: #000 !important; opacity: .75; }

/* Schedule modal styling */
.upp-schedule-summary {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    gap: 12px;
}
.upp-schedule-stat {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 10px 12px;
}
.upp-schedule-stat-label {
    font-size: 0.7rem;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 4px;
    font-weight: 600;
}
.upp-schedule-stat-val {
    font-size: 1.1rem;
    font-weight: 700;
    color: #0f172a;
}
.upp-schedule-table thead th {
    background: #f1f5f9;
    color: #475569;
    font-weight: 600;
    font-size: 0.72rem;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    padding: 10px 8px;
}
.upp-schedule-table tbody td { padding: 10px 8px; font-size: 0.85rem; }
.upp-meta-block {
    flex: 1;
    min-width: 220px;
    font-size: 0.78rem;
    color: #475569;
    line-height: 1.6;
}
.upp-meta-line { margin-bottom: 2px; }
.upp-mono { font-family: monospace; font-size: 0.76rem; }
.upp-time-line { margin-top: 4px; color: #92400e; font-weight: 600; }
.is-urgent .upp-time-line, .is-overdue .upp-time-line { color: #b91c1c; }
.upp-plan-note { color: #6b7280; font-size: 0.74rem; margin-top: 6px; }

/* Late-payment penalty. Deliberately the loudest thing in the card — the whole
   point is that "please pay immediately" previously carried no stated cost, so
   a member could read the widget and see no reason not to keep waiting. */
.upp-penalty {
    margin-top: 10px; padding: 10px 12px;
    background: #fff1f2; border: 1px solid #fecdd3; border-left: 4px solid #e11d48;
    border-radius: 8px;
}
.upp-penalty-head {
    font-size: 0.84rem; font-weight: 800; color: #9f1239; letter-spacing: -.1px;
    display: flex; align-items: center; gap: 2px;
}
.upp-penalty-body { font-size: 0.75rem; color: #7f1d1d; line-height: 1.55; margin-top: 4px; }
.upp-penalty-body strong { color: #9f1239; }
.upp-penalty-warn {
    margin-top: 7px; padding-top: 7px; border-top: 1px dashed #fecdd3;
    font-weight: 600; color: #9f1239;
}
.upp-action {
    flex-shrink: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}
.upp-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 11px 20px;
    background: #d97706;
    color: #fff;
    border: none;
    border-radius: 11px;
    font-weight: 600;
    font-size: 0.86rem;
    text-decoration: none;
    box-shadow: 0 3px 10px rgba(217, 119, 6, 0.26);
    transition: transform 0.15s ease, box-shadow 0.15s ease, background 0.15s ease, color 0.15s ease, border-color 0.15s ease;
    white-space: nowrap;
    cursor: pointer;
}
.upp-btn-icon {
    width: 16px;
    height: 16px;
    flex: 0 0 16px;
    display: block;
}
.upp-btn:hover {
    background: #b45309;
    color: #fff;
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(217, 119, 6, 0.32);
}
.is-urgent .upp-btn  { background: #dc2626; box-shadow: 0 3px 10px rgba(220, 38, 38, 0.28); }
.is-urgent .upp-btn:hover  { background: #b91c1c; box-shadow: 0 6px 16px rgba(220, 38, 38, 0.34); }
.is-overdue .upp-btn { background: #dc2626; box-shadow: 0 3px 10px rgba(220, 38, 38, 0.28); }
.is-overdue .upp-btn:hover { background: #b91c1c; box-shadow: 0 6px 16px rgba(220, 38, 38, 0.34); }
/* Secondary action — white with a teal accent: clearly subordinate to Pay Now
   and cohesive on any banner colour (no solid red/teal clash). */
.upp-btn-income {
    background: #ffffff !important;
    color: #0f766e !important;
    border: 1.5px solid #5eead4 !important;
    box-shadow: 0 2px 6px rgba(15, 23, 42, 0.06) !important;
}
.upp-btn-income:hover {
    background: #0f766e !important;
    color: #ffffff !important;
    border-color: #0f766e !important;
    box-shadow: 0 6px 16px rgba(15, 118, 110, 0.28) !important;
}
@media (max-width: 640px) {
    .uds-pending-payment {
        flex-direction: column;
        gap: 14px;
    }
    .upp-action { width: 100%; }
    .upp-btn { width: 100%; justify-content: center; }
    /* phones: just the essentials (balance, sale, paid, time left, pay button) */
    .uds-pending-payment { gap: 10px; padding: 16px !important; }
    .uds-pending-payment .upp-icon,
    .uds-pending-payment .upp-outstanding,
    .uds-pending-payment .upp-plan-note { display: none !important; }
    .uds-pending-payment .upp-amt-value { font-size: 1.35rem !important; }
    .uds-pending-payment .upp-meta-line { font-size: .74rem; margin-bottom: 2px; }
    .uds-pending-payment .upp-amount-row { gap: 8px !important; }
}

/* One-time toast shown when user is redirected from blocked purchase */
.upp-toast {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 18px;
    background: #fef2f2;
    border: 1px solid #fecaca;
    border-left: 4px solid #dc2626;
    border-radius: 10px;
    color: #7f1d1d;
    font-size: 0.85rem;
}
.upp-toast-icon {
    flex-shrink: 0;
    font-size: 1.1rem;
    color: #dc2626;
}
.upp-toast-text { flex: 1; line-height: 1.5; }
.upp-toast-text strong { color: #991b1b; }
.upp-toast-close {
    flex-shrink: 0;
    background: transparent;
    border: none;
    color: #b91c1c;
    font-size: 1.4rem;
    line-height: 1;
    cursor: pointer;
    padding: 4px 8px;
    border-radius: 6px;
}
.upp-toast-close:hover { background: rgba(220, 38, 38, 0.1); color: #7f1d1d; }

/* Flash highlight on widget when scrolled into view from redirect */
.uds-pending-payment.upp-flash {
    animation: upp-flash-pulse 0.6s ease-in-out 3;
}
@keyframes upp-flash-pulse {
    0%, 100% { box-shadow: var(--ds-shadow); }
    50% { box-shadow: 0 0 0 6px rgba(217, 119, 6, 0.35), 0 0 20px rgba(217, 119, 6, 0.25); }
}
.is-urgent.upp-flash, .is-overdue.upp-flash {
    animation: upp-flash-pulse-red 0.6s ease-in-out 3;
}
@keyframes upp-flash-pulse-red {
    0%, 100% { box-shadow: var(--ds-shadow); }
    50% { box-shadow: 0 0 0 6px rgba(220, 38, 38, 0.4), 0 0 20px rgba(220, 38, 38, 0.3); }
}
/* Phones: two KPI cards a row, sized down so the figures fit */
@media (max-width: 767.98px) {
    .uds-kpi-row { --bs-gutter-x: 10px; --bs-gutter-y: 10px; }
    .uds-kpi-row .uds-kpi { height: 100%; padding: 14px 12px 0; min-height: 132px; }
    .uds-kpi-row .uds-kpi-icon { top: 10px; right: 10px; width: 30px; height: 30px; }
    .uds-kpi-row .uds-kpi-icon svg { width: 14px; height: 14px; }
    html body.user-portal .uds-kpi-row .uds-kpi-label { font-size: .72rem; padding-right: 34px; min-height: 2.5em; margin-bottom: 6px; }
    html body.user-portal .uds-kpi-row .uds-kpi-value { font-size: clamp(.95rem, 4.6vw, 1.25rem); }
    .uds-kpi-row .uds-kpi-sub { font-size: .66rem; padding: 2px 7px; }
    .uds-kpi-row .uds-kpi-bottom > span { font-size: .64rem !important; padding: 3px 7px !important; }
    .uds-kpi-row .uds-kpi-bottom > div[style*="flex-wrap"] { gap: 4px !important; }
    .uds-kpi-row .uds-kpi-bottom > div[style*="flex-wrap"] > div { width: 7px !important; height: 7px !important; }
}
</style>


<div class="uds-wrap">

<?php
// Project switcher — same control the admin dashboard uses, but the list is
// restricted to the projects THIS member holds something in (see
// ProjectScopeService::projectsForUser). A member with holdings in one project
// sees nothing, because there is nothing to switch between.
?>
<?= view('partials/_project_scope', [
        'projectScope'     => $projectScope     ?? null,
        'projectScopeName' => $projectScopeName ?? 'All Projects',
        'scopeProjects'    => $scopeProjects    ?? [],
        'scopeIsMulti'     => $scopeIsMulti     ?? false,
]) ?>

<?php if (!empty($activeBanners)): $banner = $activeBanners[0]; ?>
<!-- BANNER -->
<div class="row mb-4 uds-animate uds-d1">
    <div class="col-12">
        <div class="uds-banner">
            <img src="<?= isset($banner['image_path']) ? base_url($banner['image_path']) : '' ?>" alt="Banner">
            <div class="uds-banner-overlay">
                <div>
                    <div class="uds-banner-tag">Featured Project</div>
                    <div class="uds-banner-title"><?= esc($banner['heading'] ?? '') ?></div>
                    <div class="uds-banner-desc d-none d-md-block"><?= esc($banner['content'] ?? '') ?></div>
                    <?php if (!empty($banner['link_url'])): ?>
                    <a href="<?= esc($banner['link_url']) ?>" class="uds-banner-btn">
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

<?php if (isset($appstatus) && $appstatus !== 'false'): ?>
<!-- APP PROMO -->
<div class="row mb-4 uds-animate uds-d1">
    <div class="col-12 col-md-6 col-lg-4">
        <div class="uds-app-promo">
            <div class="uds-app-qr">
                <img src="https://i.imgur.com/8t34Fvj.jpg" width="52" height="52" alt="App QR">
            </div>
            <div>
                <div style="font-size:.78rem;font-weight:800;color:var(--ds-green);margin-bottom:2px;">📱 Download the App</div>
                <div style="font-size:.75rem;color:var(--ds-muted);line-height:1.4;">Scan the QR code to get the app on your mobile device instantly.</div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php
/* ───────────────────────────────────────────────────────────────────────
   Broker Credit Notes tile — shown only to a broker who has bulk credit
   notes issued to them (coupons.assigned_broker_id = self). Summarises the
   batch and links to the full list + usage. Computed inline so the shared
   DashboardController stays untouched.
   ─────────────────────────────────────────────────────────────────────── */
$bcnSummary = null;
$__uid = (int) session()->get('user_id');
if ($__uid > 0 && strtolower((string) session()->get('broker_investor')) === 'broker') {
    $__rows = \Config\Database::connect()->table('coupons')
        ->select("COUNT(*) AS total,
                  SUM(CASE WHEN times_used > 0 THEN 1 ELSE 0 END) AS used,
                  SUM(CASE WHEN times_used = 0 AND is_active = 1
                            AND (expires_at IS NULL OR expires_at >= NOW()) THEN 1 ELSE 0 END) AS available,
                  MAX(value) AS value_each")
        ->where('assigned_broker_id', $__uid)
        ->get()->getRowArray();
    if (!empty($__rows) && (int) $__rows['total'] > 0) {
        $bcnSummary = $__rows;
    }
}
?>
<?php if ($bcnSummary): ?>
<div class="row mb-4 uds-animate uds-d1">
    <div class="col-12">
        <a href="<?= site_url('brokercreditnotes') ?>" class="uds-card-link">
            <div class="uds-card-panel" style="border-left:4px solid var(--ds-green);">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <div style="font-size:.82rem;font-weight:800;color:var(--ds-green);margin-bottom:2px;">
                            <i class="fas fa-gift me-1"></i> Your Credit Notes
                        </div>
                        <div style="font-size:.75rem;color:var(--ds-muted);">
                            Credit notes issued to you &mdash; share them with any broker in your team (your downline).
                        </div>
                    </div>
                    <div class="d-flex gap-4 text-center">
                        <div><div style="font-size:1.3rem;font-weight:800;"><?= (int) $bcnSummary['total'] ?></div><div style="font-size:.64rem;text-transform:uppercase;letter-spacing:.4px;color:var(--ds-muted);">Total</div></div>
                        <div><div style="font-size:1.3rem;font-weight:800;color:#1d4ed8;"><?= (int) $bcnSummary['available'] ?></div><div style="font-size:.64rem;text-transform:uppercase;letter-spacing:.4px;color:var(--ds-muted);">Available</div></div>
                        <div><div style="font-size:1.3rem;font-weight:800;color:#2563eb;"><?= (int) $bcnSummary['used'] ?></div><div style="font-size:.64rem;text-transform:uppercase;letter-spacing:.4px;color:var(--ds-muted);">Redeemed</div></div>
                        <div class="align-self-center"><span class="badge bg-success">View &amp; Download <i class="fas fa-arrow-right ms-1"></i></span></div>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>
<?php endif; ?>

<?php
/* ───────────────────────────────────────────────────────────────────────
   Pending Payment widget — shown only when the user has an open balance.
   Data shape (set in DashboardController):
     $pendingPurchase = [
        'sale_id', 'sold_units', 'plan',           // 'part'|'90day'|'emi'
        'amount_billed', 'total_paid_so_far',
        'balance',                                   // remaining due
        'first_payment_date', 'days_since_first',
        'due_within_days', 'days_remaining',
     ]
   ─────────────────────────────────────────────────────────────────────── */
?>
<?php
    // Normalise to a LIST of pending purchases. `pendingPurchases` (plural) is
    // the canonical source; fall back to the singular `pendingPurchase` for
    // backward-compatibility. Keep only entries with a live outstanding balance.
    $pendingList = $pendingPurchases ?? (!empty($pendingPurchase) ? [$pendingPurchase] : []);
    $pendingList = array_values(array_filter($pendingList, fn($p) => !empty($p) && (float)($p['balance'] ?? 0) > 0));
    $pendingCount = count($pendingList);
?>
<?php if (! in_array((int) session()->get('verified'), [4, 8, 9, 10], true)): ?>
    <div class="row mb-3 uds-animate uds-d1">
        <div class="col-12">
            <a href="<?= site_url('properties/purchase') ?>" class="btn btn-warning fw-bold px-4 py-2"><i class="fas fa-map-marked-alt me-2"></i>Buy a plot</a>
        </div>
    </div>
<?php endif; ?>
<?php if ($pendingCount > 0): ?>
    <div class="row mb-2 uds-animate uds-d1" id="upp-anchor">
        <div class="col-12">
            <div class="upp-list-head">
                <div class="upp-list-headtext">
                    <h5 class="upp-list-title">
                        <?= $pendingCount > 1 ? 'Your Due Payments' : 'Pending Payment' ?>
                        <?php if ($pendingCount > 1): ?><span class="upp-list-count"><?= $pendingCount ?></span><?php endif; ?>
                    </h5>
                    <?php if ($pendingCount > 1): ?>
                        <div class="upp-list-sub d-none d-md-block">You have <?= $pendingCount ?> purchases with an outstanding balance — pay each one separately below.</div>
                    <?php endif; ?>
                </div>
                <?php if ($pendingCount > 1): ?>
                    <?php /* phones show 1 card, md and up show 2; the rest open in the popup */ ?>
                    <button type="button" class="upp-viewall<?= $pendingCount === 2 ? ' d-md-none' : '' ?>" data-bs-toggle="modal" data-bs-target="#upp-all-modal">
                        View all (<?= $pendingCount ?>)
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php foreach ($pendingList as $idx => $pendingPurchase): ?>
    <?php
        $planLabels   = ['part' => 'Part Payment Plan', '90day' => '90-Day Plan', 'emi' => 'Company Instl. Plan', 'delayed' => 'Delayed Payment Plan'];
        $planSubcopy  = [
            'part'    => 'Pay any amount, anytime within the 30-day window.',
            '90day'   => 'Pay the next scheduled instalment on or before its due date.',
            'emi'     => 'Pay the next monthly instalment on or before its due date.',
            'delayed' => 'Pay each instalment of your schedule on or before its due date.',
        ];
        $planLabel    = $planLabels[$pendingPurchase['plan']]  ?? 'Pending Plan';
        $planNote     = $planSubcopy[$pendingPurchase['plan']] ?? '';
        $balance      = (float) $pendingPurchase['balance'];
        $daysRemain   = (int)   ($pendingPurchase['days_remaining'] ?? 0);
        $isPart       = $pendingPurchase['plan'] === 'part';
        // ── TDS-residual detection (set server-side in PaymentModel) ─────
        $isTdsResidual = !empty($pendingPurchase['is_tds_residual']);
        $isDelayed    = ($pendingPurchase['plan'] ?? '') === 'delayed';
        $isOverdue    = !$isTdsResidual && (($isPart && $daysRemain <= 0) || ($isDelayed && !empty($pendingPurchase['is_overdue'])));
        $isUrgent     = !$isTdsResidual && $daysRemain > 0 && $daysRemain <= 7;
        $fmt          = fn($n) => '₹' . number_format((int)round($n), 0, '.', ',');
        // Under the unified amount convention, `amount_billed` IS the Net
        // Investment (Gross − ROI − Coupon was applied at insert time).
        $netInvestment = (float)$pendingPurchase['amount_billed'];

        // Plan-aware "amount label" — what number do we feature in the big block?
        // For Part Pay: the outstanding balance (user pays any amount).
        // For 90-Day / EMI: the next instalment amount (a specific scheduled value).
        $nextInst    = $pendingPurchase['next_instalment'] ?? null;
        $featureAmt  = $isPart ? $balance : ((float)($nextInst['amount'] ?? $balance));
        $featureLbl  = $isPart ? 'Balance Due' : 'Next Instalment';
        $nextDueDate = $nextInst ? date('d M Y', strtotime($nextInst['due_date'])) : '';
        $nextLabel   = $nextInst['label'] ?? '';
        // RERA section 13: nothing beyond 10% is due until the registered agreement for sale is recorded.
        $agreementWait = !empty($pendingPurchase['agreement_required']);
        $canPayNow     = !$agreementWait || (float) ($pendingPurchase['agreement_room'] ?? 0) >= 1;
        if ($agreementWait) {
            $isOverdue = $isUrgent = false;
            $nextDueDate = '';
            $planNote = 'Only 10% of the price can be paid until your agreement for sale is signed and registered (RERA section 13). Payment deadlines start from that day.';
        }
    ?>

    <?php if ($isTdsResidual): ?>
        <!-- ───────────────────────────────────────────────────────────────
             TDS-residual variant: the user has paid the full Net Investment,
             but a residual balance of ≈1% remains — that's the TDS amount
             they were supposed to submit separately. Different colour, copy,
             and CTA (no Pay Now top-up).
        ─────────────────────────────────────────────────────────────────── -->
        <div class="row mb-4 uds-animate uds-d1 upp-item<?= $idx >= 1 ? ' upp-more-sm' : '' ?><?= $idx >= 2 ? ' upp-more' : '' ?>">
            <div class="col-12">
                <div class="uds-pending-payment is-tds" id="upp-widget-<?= $idx ?>">
                    <div class="upp-icon">
                        <!-- Receipt / document icon for TDS context -->
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="28" height="28">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <polyline points="14 2 14 8 20 8"/>
                            <line x1="9" y1="13" x2="15" y2="13"/>
                            <line x1="9" y1="17" x2="13" y2="17"/>
                        </svg>
                    </div>
                    <div class="upp-content">
                        <div class="upp-title">
                            TDS Submission Pending
                            <span class="upp-plan-pill upp-plan-pill-tds">For Information</span>
                        </div>
                        <div class="upp-amount-row">
                            <div class="upp-amount-block">
                                <div class="upp-amt-label">TDS Amount</div>
                                <div class="upp-amt-value"><?= $fmt($balance) ?></div>
                                <div class="upp-amt-sub">
                                    Approximately 1% of your total payment
                                </div>
                            </div>
                            <div class="upp-meta-block">
                                <div class="upp-meta-line">
                                    <strong>Sale ID:</strong> <span class="upp-mono"><?= esc($pendingPurchase['sale_id']) ?></span>
                                    · <strong>Plot size:</strong> <?= (int) $pendingPurchase['sold_units'] ?> Sq. Yd
                                </div>
                                <div class="upp-meta-line">
                                    <strong>Total paid:</strong> <?= $fmt($pendingPurchase['total_paid_so_far']) ?>
                                    of <?= $fmt($netInvestment) ?>
                                    <span class="text-success fw-bold">(Net Investment fully paid ✓)</span>
                                </div>
                                <div class="upp-meta-line upp-plan-note" style="background:#ecfeff;border-color:#67e8f9;color:#155e75;">
                                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="vertical-align:-2px;margin-right:4px;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                                    <strong>This is not a pending payment.</strong>
                                    The residual balance of <?= $fmt($balance) ?> is the TDS amount that you (the deductor)
                                    need to submit to the tax authority as a 1% self-assessment on your total payment.
                                    It is not collected by us — please submit your TDS challan and notify us via your profile.
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="upp-action">
                        <a href="<?= site_url('profile#tds-submit') ?>" class="upp-btn upp-btn-tds">
                            <i class="fas fa-file-upload me-1"></i>Submit TDS Details
                        </a>
                    </div>
                </div>
            </div>
        </div>

    <?php else: ?>
    <div class="row mb-4 uds-animate uds-d1 upp-item<?= $idx >= 1 ? ' upp-more-sm' : '' ?><?= $idx >= 2 ? ' upp-more' : '' ?>">
        <div class="col-12">
            <div class="uds-pending-payment <?= $isOverdue ? 'is-overdue' : ($isUrgent ? 'is-urgent' : '') ?>" id="upp-widget-<?= $idx ?>">
                <div class="upp-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="28" height="28">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                </div>
                <div class="upp-content">
                    <div class="upp-title">
                        <?= $isOverdue ? 'Payment Overdue' : 'Pending Payment' ?>
                        <span class="upp-plan-pill"><?= esc($planLabel) ?></span>
                    </div>
                    <div class="upp-amount-row">
                        <div class="upp-amount-block">
                            <div class="upp-amt-label"><?= esc($featureLbl) ?></div>
                            <div class="upp-amt-value"><?= $fmt($featureAmt) ?></div>
                            <?php if (!$isPart && $nextDueDate): ?>
                                <div class="upp-amt-sub">
                                    <strong>Due:</strong> <?= esc($nextDueDate) ?>
                                </div>
                                <?php if ($nextLabel): ?>
                                    <div class="upp-amt-sub text-muted" style="font-size:0.7rem;"><?= esc($nextLabel) ?></div>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                        <div class="upp-meta-block">
                            <div class="upp-meta-line">
                                <strong>Sale ID:</strong> <span class="upp-mono"><?= esc($pendingPurchase['sale_id']) ?></span>
                                · <strong>Plot size:</strong> <?= (int) $pendingPurchase['sold_units'] ?> Sq. Yd
                            </div>
                            <div class="upp-meta-line">
                                <strong>Paid so far:</strong> <?= $fmt($pendingPurchase['total_paid_so_far']) ?>
                                of <?= $fmt($netInvestment) ?>
                                <span class="text-muted upp-outstanding">(Outstanding: <?= $fmt($balance) ?>)</span>
                            </div>
                            <?php if (!$isPart): ?>
                                <div class="upp-meta-line">
                                    <strong>Instalments paid:</strong>
                                    <?= (int)($pendingPurchase['topup_count'] ?? 0) ?> of
                                    <?= $pendingPurchase['plan'] === 'emi' ? 12 : ($isDelayed ? count($pendingPurchase['schedule'] ?? []) : 2) ?>
                                </div>
                            <?php endif; ?>
                            <div class="upp-meta-line upp-time-line">
                                <?php if ($agreementWait): ?>
                                    <strong>Waiting for your agreement for sale.</strong>
                                <?php elseif ($isOverdue): ?>
                                    <span class="text-danger fw-bold"><i class="fas fa-exclamation-circle me-1"></i><?= $isDelayed ? 'An instalment is past its due date — please pay now.' : 'Past the 30-day window — please pay immediately.' ?></span>
                                <?php elseif ($isPart && $daysRemain > 0): ?>
                                    <strong><?= $daysRemain ?></strong> day<?= $daysRemain == 1 ? '' : 's' ?> remaining in the 30-day window.
                                <?php elseif ($nextDueDate): ?>
                                    Next due on <strong><?= esc($nextDueDate) ?></strong>.
                                <?php else: ?>
                                    Plan progress: Day <?= (int)($pendingPurchase['days_since_first'] ?? 0) ?> of <?= (int)($pendingPurchase['due_within_days'] ?? 0) ?>.
                                <?php endif; ?>
                            </div>
                            <?php if ($planNote && !$isOverdue): ?>
                                <?php /* Suppressed once overdue: "pay any amount, anytime within the
                                        30-day window" sat directly under "please pay immediately",
                                        which read as permission to keep waiting. */ ?>
                                <div class="upp-meta-line upp-plan-note" style="display:flex;align-items:flex-start;gap:6px;"><svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex:0 0 14px;margin-top:1px;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg><span><?= esc($planNote) ?></span></div>
                            <?php endif; ?>

                            <?php
                                // ── What lateness is costing ──────────────────────────
                                // The overdue notification has always promised a penalty
                                // and account deactivation. The dashboard — where the
                                // member actually acts — said nothing about either, so
                                // "please pay immediately" carried no consequence.
                                $pen = ($penaltyBySale ?? [])[$pendingPurchase['sale_id']] ?? null;
                            ?>
                            <?php if ($pen && $pen['outstanding'] > 0): ?>
                                <div class="upp-penalty">
                                    <div class="upp-penalty-head">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        Late payment penalty &mdash; <?= $fmt($pen['outstanding']) ?>
                                    </div>
                                    <div class="upp-penalty-body">
                                        Accrued over <strong><?= (int) $pen['days'] ?></strong>
                                        day<?= $pen['days'] === 1 ? '' : 's' ?> at
                                        <strong><?= rtrim(rtrim(number_format($pen['rate'], 2), '0'), '.') ?>% per day</strong>
                                        of the unpaid amount.
                                        <?php if ($pen['waived'] > 0): ?>
                                            <span class="text-success">(<?= $fmt($pen['waived']) ?> already waived.)</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="upp-penalty-body">
                                        Every further day adds about
                                        <strong><?= $fmt($pen['per_day']) ?></strong>.
                                        This is charged separately from your balance and is not part of your unit cost.
                                    </div>
                                    <div class="upp-penalty-body upp-penalty-warn">
                                        <i class="fas fa-user-slash me-1"></i>
                                        <?php /* Past 15 days, "the account is deactivated at 15 days"
                                                alongside "you are on day 31" refutes itself — and the
                                                member learns the warning is empty. State the exposure
                                                instead, which stays true either side of the line. */ ?>
                                        <?php if ((int) $pen['days_overdue'] >= 15): ?>
                                            You are <strong><?= (int) $pen['days_overdue'] ?> days overdue</strong>.
                                            The account is liable to deactivation, with amounts already paid forfeited.
                                            Please settle this immediately.
                                        <?php else: ?>
                                            At <strong>15 days overdue</strong> the account is deactivated and amounts already paid are forfeited.
                                            You are on day <strong><?= (int) $pen['days_overdue'] ?></strong> &mdash;
                                            <strong><?= 15 - (int) $pen['days_overdue'] ?></strong>
                                            day<?= (15 - (int) $pen['days_overdue']) === 1 ? '' : 's' ?> left.
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php elseif ($isOverdue): ?>
                                <?php /* Overdue but nothing accrued yet — say what is coming
                                        rather than leaving the threat implicit. */ ?>
                                <div class="upp-penalty">
                                    <div class="upp-penalty-head">
                                        <i class="fas fa-exclamation-triangle me-1"></i>Penalty starts accruing
                                    </div>
                                    <div class="upp-penalty-body">
                                        A penalty of <strong>1% per day</strong> of the unpaid amount applies past the window,
                                        and at <strong>15 days overdue</strong> the account is deactivated with amounts paid forfeited.
                                    </div>
                                </div>
                            <?php endif; ?>
                            <?php if (!$isPart && !empty($pendingPurchase['schedule'])): ?>
                                <div class="upp-meta-line" style="margin-top:6px;">
                                    <a href="javascript:void(0);" onclick="uppShowSchedule('upp-schedule-modal-<?= $idx ?>');" class="upp-schedule-link">
                                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>View full payment schedule
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="upp-action">
                    <?php if ($canPayNow): ?>
                    <a href="<?= site_url('payments/pay-now/' . urlencode($pendingPurchase['sale_id'])) ?>" class="upp-btn">
                        <svg class="upp-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <path d="m8 15 2.5 2.5L16 12"></path>
                        </svg>
                        Submit Payment Details
                    </a>
                    <?php else: ?>
                    <a href="<?= site_url('contact') ?>" class="upp-btn upp-btn-tds">Ask about your agreement</a>
                    <?php endif; ?>
                    <?php if ($canPayNow && (float) ($availableIncomeForOffset ?? 0) > 0): ?>
                        <button type="button" class="upp-btn upp-btn-income" data-pwi-btn="1"<?= empty($canPayWithIncome) ? ' style="display:none"' : '' ?>
                                onclick="iaOpen('<?= esc($pendingPurchase['sale_id'], 'js') ?>', <?= (float) $balance ?>)">
                            <i class="fas fa-coins me-1"></i>Pay with Income
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php if (!$isPart && !empty($pendingPurchase['schedule'])): ?>
    <!-- Schedule modal (90-day / EMI only) -->
    <div class="modal fade" id="upp-schedule-modal-<?= $idx ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header" style="background:linear-gradient(135deg,#d97706,#f59e0b);color:white;">
                    <div>
                        <h5 class="modal-title fw-bold mb-0"><i class="fas fa-calendar-alt me-2"></i>Payment Schedule</h5>
                        <div style="font-size:0.78rem;opacity:0.9;margin-top:2px;"><?= esc($planLabel) ?> · <?= esc($pendingPurchase['sale_id']) ?></div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="upp-schedule-summary mb-3">
                        <div class="upp-schedule-stat">
                            <div class="upp-schedule-stat-label">Total Net Investment</div>
                            <div class="upp-schedule-stat-val"><?= $fmt($netInvestment) ?></div>
                        </div>
                        <div class="upp-schedule-stat">
                            <div class="upp-schedule-stat-label">Paid So Far</div>
                            <div class="upp-schedule-stat-val text-success"><?= $fmt($pendingPurchase['total_paid_so_far']) ?></div>
                        </div>
                        <div class="upp-schedule-stat">
                            <div class="upp-schedule-stat-label">Outstanding</div>
                            <div class="upp-schedule-stat-val" style="color:#d97706;"><?= $fmt($balance) ?></div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-sm align-middle upp-schedule-table">
                            <thead>
                                <tr>
                                    <th style="width:42%;">Instalment</th>
                                    <th>Due Date</th>
                                    <th class="text-end">Amount</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($pendingPurchase['schedule'] as $row): ?>
                                <?php
                                    $statusBadge = match($row['status'] ?? '') {
                                        'paid' => '<span class="badge bg-success">Paid</span>',
                                        'due'  => '<span class="badge bg-warning text-dark">Due</span>',
                                        default => '<span class="badge bg-secondary">—</span>',
                                    };
                                    $rowDue = $row['due_date'] ? date('d M Y', strtotime($row['due_date'])) : '—';
                                    $isNextDue = $nextInst && ($row['label'] === ($nextInst['label'] ?? ''));
                                ?>
                                <tr<?= $isNextDue ? ' style="background:#fef3c7;"' : '' ?>>
                                    <td><?= esc($row['label']) ?><?php if ($isNextDue): ?> <span class="badge bg-danger ms-1" style="font-size:0.62rem;">NEXT</span><?php endif; ?></td>
                                    <td><?= esc($rowDue) ?></td>
                                    <td class="text-end fw-bold"><?= $fmt($row['amount']) ?></td>
                                    <td class="text-center"><?= $statusBadge ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <p class="text-muted small mt-2 mb-0">
                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="vertical-align:-2px;margin-right:4px;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                        TDS @ 1% of the Net Investment is paid separately by you as a self-assessment — it is not deducted from any instalment and not added to any payment.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <a href="<?= site_url('payments/pay-now/' . urlencode($pendingPurchase['sale_id'])) ?>" class="btn btn-warning fw-bold">
                        <i class="fas fa-credit-card me-1"></i>Pay Next Instalment
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    <?php endif; /* end !isTdsResidual branch */ ?>
    <?php endforeach; /* end pending-purchase loop */ ?>

    <?php if ($pendingCount > 1): ?>
    <div class="modal fade uds-modal" id="upp-all-modal" tabindex="-1" aria-labelledby="upp-all-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="upp-all-title">Your Due Payments (<?= $pendingCount ?>)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="upp-all-body"></div>
                <?php if ($pendingCount > 5): ?>
                    <div class="modal-footer upp-pager" id="upp-all-pager">
                        <span class="upp-pager-info" aria-live="polite"></span>
                        <div class="upp-pager-btns"></div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <?php
        // Tiny inline banner that appears only when redirected here from a
        // blocked purchase attempt (?pending=1). One-time, dismissible —
        // separate from the always-on list above it. Rendered once for the
        // whole list (outside the per-purchase loop).
        $cameFromBlockedPurchase = ($_GET['pending'] ?? '') === '1';
    ?>
    <?php if ($cameFromBlockedPurchase): ?>
        <div class="row mb-3 uds-animate uds-d1" id="upp-redirect-toast">
            <div class="col-12">
                <div class="upp-toast" role="alert">
                    <div class="upp-toast-icon"><i class="fas fa-exclamation-triangle"></i></div>
                    <div class="upp-toast-text">
                        <strong>You were redirected here.</strong>
                        New purchases are paused until you clear the pending payment(s) shown above.
                    </div>
                    <button type="button" class="upp-toast-close" onclick="this.parentElement.parentElement.parentElement.style.display='none';" aria-label="Dismiss">×</button>
                </div>
            </div>
        </div>

        <script>
            // On redirect from a blocked purchase attempt, scroll the pending
            // list into view and pulse-highlight every open payment so the user
            // knows exactly why they're back on the dashboard.
            (function () {
                const el = document.getElementById('upp-anchor');
                if (!el) return;
                setTimeout(function () {
                    el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    document.querySelectorAll('.uds-pending-payment').forEach(function (widget) {
                        widget.classList.add('upp-flash');
                        setTimeout(function () { widget.classList.remove('upp-flash'); }, 2400);
                    });
                }, 150);
            })();
        </script>
    <?php endif; ?>

    <!-- ── Pay-with-Income modal (raises an admin-approval request) ── -->
    <div class="modal fade" id="iaModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header" style="background:linear-gradient(135deg,#1e40af,#1d4ed8);color:#fff;">
                    <div>
                        <h5 class="modal-title fw-bold mb-0"><i class="fas fa-coins me-2"></i>Pay with Income</h5>
                        <div style="font-size:.78rem;opacity:.9;margin-top:2px;" id="iaSaleLabel"></div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="iaMsg" class="alert d-none"></div>
                    <div class="d-flex justify-content-between mb-2">
                        <div>Balance due: <strong id="iaBalance">₹0</strong></div>
                        <div>Selected: <strong id="iaSelected">₹0</strong></div>
                    </div>
                    <p class="text-muted small mb-2">Select income entries to apply (total must not exceed the balance due). This raises a request for admin approval; your income is reserved until it is actioned.</p>
                    <div id="iaLienNote" class="text-danger small mb-2 d-none"></div>
                    <div id="iaRows" class="table-responsive"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success fw-bold" id="iaSubmit" disabled onclick="iaSubmitRequest()"><i class="fas fa-paper-plane me-1"></i>Submit Request</button>
                </div>
            </div>
        </div>
    </div>
    <script>
    (function () {
        window.iaState = { sale: '', balance: 0, csrfName: '', csrfHash: '' };
        function iaNum(n) { return (Math.round((n || 0) * 100) / 100).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }
        function iaFmt(n) { return '₹' + iaNum(n); }
        function iaEsc(s) { return String(s ?? '').replace(/[&<>"']/g, c => '&#' + c.charCodeAt(0) + ';'); }
        function iaShowMsg(type, txt) { var m = document.getElementById('iaMsg'); if (!txt) { m.className = 'alert d-none'; m.textContent = ''; return; } m.className = 'alert alert-' + type; m.textContent = txt; }

        // Admin can switch "Pay with Income" on/off while the member has the
        // dashboard open: poll, and show/hide the button without a reload.
        (function () {
            var btns = document.querySelectorAll('[data-pwi-btn]');
            if (!btns.length) return;
            var busy = false;
            function check() {
                if (busy || document.hidden) return;
                busy = true;
                fetch('<?= site_url('income-adjust/status') ?>', { credentials: 'same-origin', cache: 'no-store', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(function (r) { return r.ok ? r.json() : null; })
                    .then(function (d) {
                        if (!d || d.status !== 'success') return;
                        btns.forEach(function (b) { b.style.display = d.enabled ? '' : 'none'; });
                    })
                    .catch(function () {})
                    .then(function () { busy = false; });
            }
            setInterval(check, 2000);   // near-instant: the lookup is a single indexed row
            document.addEventListener('visibilitychange', function () { if (!document.hidden) check(); });
            window.addEventListener('focus', check);
        })();

        window.iaOpen = function (saleId, balance) {
            iaState.sale = saleId; iaState.balance = balance;
            document.getElementById('iaSaleLabel').textContent = 'Sale ' + saleId;
            document.getElementById('iaBalance').textContent = iaFmt(balance);
            document.getElementById('iaSelected').textContent = iaFmt(0);
            document.getElementById('iaRows').innerHTML = '<div class="text-center text-muted py-3">Loading…</div>';
            document.getElementById('iaLienNote').classList.add('d-none');
            document.getElementById('iaSubmit').disabled = true;
            iaShowMsg('', '');
            bootstrap.Modal.getOrCreateInstance(document.getElementById('iaModal')).show();

            fetch('<?= site_url('income-adjust/available') ?>/' + encodeURIComponent(saleId), { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(function (r) { return r.json(); })
                .then(function (d) {
                    if (d.status !== 'success') { document.getElementById('iaRows').innerHTML = ''; iaShowMsg('danger', d.message || 'Unable to load income.'); return; }
                    iaState.csrfName = d.csrfName; iaState.csrfHash = d.csrfHash; iaState.balance = d.balance;
                    document.getElementById('iaBalance').textContent = iaFmt(d.balance);
                    if (d.lien > 0) { var ln = document.getElementById('iaLienNote'); ln.classList.remove('d-none'); ln.textContent = '₹' + iaNum(d.lien) + ' of your commission is locked against a refund and cannot be used.'; }
                    if (!d.incomes || !d.incomes.length) { document.getElementById('iaRows').innerHTML = '<div class="text-muted py-3">No available income to apply.</div>'; return; }
                    var h = '<table class="table table-sm align-middle"><thead><tr><th></th><th>Type</th><th>Date</th><th class="text-end">Amount</th></tr></thead><tbody>';
                    d.incomes.forEach(function (it) {
                        h += '<tr><td><input type="checkbox" class="ia-chk" value="' + it.id + '" data-amt="' + it.amount + '" onchange="iaRecalc()"></td>'
                           + '<td>' + iaEsc(it.type) + '</td><td>' + iaEsc((it.date || '').substring(0, 10)) + '</td>'
                           + '<td class="text-end">' + iaFmt(it.amount) + '</td></tr>';
                    });
                    h += '</tbody></table>';
                    document.getElementById('iaRows').innerHTML = h;
                })
                .catch(function () { document.getElementById('iaRows').innerHTML = ''; iaShowMsg('danger', 'Network error loading income.'); });
        };

        window.iaRecalc = function () {
            var sum = 0, ids = [];
            document.querySelectorAll('.ia-chk:checked').forEach(function (c) { sum += parseFloat(c.getAttribute('data-amt')) || 0; ids.push(c.value); });
            document.getElementById('iaSelected').textContent = iaFmt(sum);
            var over = (sum - iaState.balance) > 0.01;
            document.getElementById('iaSelected').style.color = over ? '#dd5c7a' : '';
            document.getElementById('iaSubmit').disabled = (ids.length === 0 || over);
            iaShowMsg(over ? 'warning' : '', over ? 'Selected income exceeds the balance due. Deselect some entries.' : '');
        };

        window.iaSubmitRequest = function () {
            var ids = [];
            document.querySelectorAll('.ia-chk:checked').forEach(function (c) { ids.push(c.value); });
            if (!ids.length) return;
            var btn = document.getElementById('iaSubmit'); btn.disabled = true; btn.innerHTML = 'Submitting…';
            var fd = new FormData();
            fd.append('sale_id', iaState.sale);
            ids.forEach(function (id) { fd.append('income_ids[]', id); });
            fd.append(iaState.csrfName, iaState.csrfHash);
            fetch('<?= site_url('income-adjust/request') ?>', { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest' }, body: fd })
                .then(function (r) { return r.json(); })
                .then(function (d) {
                    if (d.csrfName) { iaState.csrfName = d.csrfName; iaState.csrfHash = d.csrfHash; }
                    if (d.status === 'success') { iaShowMsg('success', d.message); setTimeout(function () { location.reload(); }, 1400); }
                    else { iaShowMsg('danger', d.message || 'Request failed.'); btn.disabled = false; btn.innerHTML = '<i class="fas fa-paper-plane me-1"></i>Submit Request'; }
                })
                .catch(function () { iaShowMsg('danger', 'Network error.'); btn.disabled = false; btn.innerHTML = '<i class="fas fa-paper-plane me-1"></i>Submit Request'; });
        };
    })();
    </script>
<?php endif; ?>

<script>
    // Open a specific instalment-schedule modal (90-Day / EMI plans). Defined
    // once for the whole list; each pending row passes its own modal id.
    function uppShowSchedule(modalId) {
        const m = document.getElementById(modalId);
        if (m && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            new bootstrap.Modal(m).show();
        }
    }
</script>

<!-- HERO + KPI ROW -->
<div class="row g-3 mb-4 uds-kpi-row">

    <!-- Welcome Hero -->
    <div class="col-xl-4 col-md-8 uds-animate uds-d1">
        <div class="uds-hero h-100">
            <div style="position:relative;z-index:1">
                <div class="uds-hero-tag">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width:10px;height:10px"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    Welcome Back 🎉
                </div>
                <div class="uds-hero-name"><?= esc(session()->get('name')) ?></div>
                <?php helper('team'); if (member_shows_network()): // no team volume for plain investors ?>
                <div class="uds-hero-vol">
                    Team Volume &nbsp;<span><?= $totalTeamVolume ?></span>
                </div>
                <div class="uds-hero-trend">
                    <?php if($totalTeamVolumeRaw > 0): ?>
                        <svg viewBox="0 0 24 24" fill="none" stroke="#60a5fa" stroke-width="2.5" style="width:13px;height:13px"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
                        Great increase! 🚀
                    <?php else: ?>
                        <svg viewBox="0 0 24 24" fill="none" stroke="#60a5fa" stroke-width="2.5" style="width:13px;height:13px"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        Push for growth! 🚀
                    <?php endif; ?>
                </div>
                <?php endif; // member_shows_network ?>
            </div>
            <img src="<?= base_url('assets/images/trophy.png') ?>" class="uds-hero-trophy" alt="Trophy">
        </div>
    </div>

    <?php
        // Network-only cards (Total Income, Withdrawn, Members, and the whole
        // Volume/Income/Wallet row below). BROKERS always see them; INVESTORS
        // only once they have someone below them (otherwise zero-value clutter).
        // Same gate as the sidebar (member_shows_network).
        helper('team');
        $hasDownline = member_shows_network();
    ?>
    <?php if ($hasDownline): ?>
    <!-- Total Income -->
    <div class="col-6 col-xl-2 col-md-4 uds-animate uds-d2" data-live="dash-network">
        <div class="uds-card h-100" style="border-top:3px solid var(--ds-blue)">
            <div class="uds-kpi">
                <div class="uds-kpi-icon" style="background:var(--ds-blue-soft)">
                    <!-- <svg viewBox="0 0 24 24" fill="none" stroke="var(--ds-blue)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg> -->
                     <span style="font-size:15px;font-weight:800;color:var(--ds-amber)">₹</span>
                </div>
                <div class="uds-kpi-top">
                    <div class="uds-kpi-label">Total Income</div>
                    <div class="uds-kpi-value sm"><?= $totalIncome ?></div>
                    <div class="uds-kpi-sub" style="background:var(--ds-green-soft);color:var(--ds-green)">Earned</div>
                </div>
                <div class="uds-kpi-bottom">
                    <?php
                        // Real income per calendar month (Jan..Dec) for this member.
                        $mi      = array_map('floatval', (array) ($incomeMonthly ?? array_fill(0, 12, 0)));
                        $miMax   = max($mi) > 0 ? max($mi) : 0.0;
                        $miPeak  = $miMax > 0 ? array_search($miMax, $mi, true) : -1;
                        $miNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
                    ?>
                    <div class="ng-bars" data-real="1" style="height:44px;">
                        <?php foreach ($mi as $i => $v): ?>
                        <div class="ng-bar<?= $i === $miPeak ? ' is-peak' : '' ?>"
                             style="height:<?= $miMax > 0 ? max(5, (int) round($v / $miMax * 44)) : 5 ?>px;"
                             title="<?= $miNames[$i] ?> <?= date('Y') ?>: ₹<?= number_format($v, 2) ?>"></div>
                        <?php endforeach; ?>
                    </div>
                    <?php // Month letters J..D under the bars; the current month is emphasised. ?>
                    <div class="ng-months" style="display:flex;gap:6px;margin-top:5px;">
                        <?php foreach ($miNames as $i => $mn): ?>
                        <span style="flex:1;min-width:4px;text-align:center;font-size:.6rem;line-height:1;<?= $i + 1 === (int) date('n') ? 'font-weight:800;color:#141416;' : 'font-weight:600;color:#8e8e93;' ?>"
                              title="<?= $mn ?>"><?= $mn[0] ?></span>
                        <?php endforeach; ?>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Withdrawn -->
    <div class="col-6 col-xl-2 col-md-4 uds-animate uds-d3">
        <div class="uds-card h-100" style="border-top:3px solid var(--ds-red)">
            <div class="uds-kpi">
                <div class="uds-kpi-icon" style="background:var(--ds-red-soft)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="var(--ds-red)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M19 12l-7 7-7-7"/></svg>
                </div>
                <div class="uds-kpi-top">
                    <div class="uds-kpi-label">Withdrawn</div>
                    <div class="uds-kpi-value sm"><?= $withdrawalDone ?></div>
                    <div class="uds-kpi-sub" style="background:var(--ds-red-soft);color:var(--ds-red)">Done</div>
                </div>
                <div class="uds-kpi-bottom">
                    <?php // Real payouts per calendar month (Jan..Dec); drawn by assets/js/angc-charts.js ?>
                    <div class="ng-line-data" data-year="<?= date('Y') ?>" data-now="<?= (int) date('n') ?>"
                         data-values='<?= json_encode(array_map('floatval', (array) ($withdrawnMonthly ?? array_fill(0, 12, 0))), JSON_NUMERIC_CHECK) ?>'></div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; // $hasDownline — Total Income + Withdrawn ?>

    <!-- Purchased Units — Self (Investor) or Team (Broker) -->
    <?php
        $isBrokerUser  = isset($brokerInvestor) && strtolower((string) $brokerInvestor) === 'broker';
        $unitsLabel    = $isBrokerUser ? "Team's Purchased Area" : 'Self Purchased Area';
        $unitsRaw      = $isBrokerUser ? ($totalTeamSold ?? 0) : ($totalSoldSelf ?? 0);
        $unitsCaption  = $isBrokerUser ? 'Sq. Yards across your team' : 'Sq. Yards you have purchased';

        // Units are per project and NOT comparable between them — HYBRID FARMIN
        // sells units, Nova Grid sells plots. When the member holds both, the
        // controller returns NULL rather than a total that adds the two, and the
        // tile shows the split instead.
        $unitsMixed    = ($unitsRaw === null);
        $unitsBreakdown = [];
        if ($unitsMixed) {
            foreach (($memberUnits['rows'] ?? []) as $r) {
                $unitsBreakdown[] = [
                    'name'  => $r['project_name'] ?? ('Project #' . $r['project_id']),
                    'count' => (int) ($isBrokerUser ? $r['team_units'] : $r['sold_units']),
                    'noun'  => in_array($r['project_type'] ?? 'unit', ['plot', 'housing', 'both'], true) ? 'plots' : 'units',
                ];
            }
        }
        $unitsValue = $unitsMixed ? 0 : (int) $unitsRaw;
    ?>
    <div class="<?= $hasDownline ? 'col-6' : 'col-12' ?> col-xl-2 col-md-4 uds-animate uds-d4">
        <div class="uds-card h-100" style="border-top:3px solid var(--ds-teal)">
            <div class="uds-kpi">
                <div class="uds-kpi-icon" style="background:var(--ds-teal-soft)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="var(--ds-teal)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                </div>
                <div class="uds-kpi-top">
                    <div class="uds-kpi-label"><?= esc($unitsLabel) ?></div>
                    <?php if ($unitsMixed): ?>
                        <div class="uds-kpi-value" style="font-size:1.05rem;line-height:1.35;">
                            <?php foreach ($unitsBreakdown as $i => $b): ?>
                                <?= $i > 0 ? '<span style="opacity:.4"> · </span>' : '' ?><?= number_format($b['count']) ?><span style="font-size:.62rem;font-weight:600;opacity:.65"> <?= esc($b['noun']) ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="uds-kpi-value"><?= number_format($unitsValue) ?></div>
                    <?php endif; ?>
                </div>
                <div class="uds-kpi-bottom" style="padding: 14px 0 16px;">
                    <span style="font-size:.7rem;font-weight:600;line-height:1.35;color:var(--ds-teal);background:var(--ds-teal-soft);padding:4px 10px;border-radius:6px;display:inline-flex;align-items:flex-start;gap:5px;max-width:100%;white-space:normal;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="width:11px;height:11px;flex:0 0 11px;margin-top:2px;"><polyline points="20 6 9 17 4 12"/></svg>
                        <?= $unitsMixed
                            ? esc(implode(' · ', array_map(static fn($b) => $b['name'], $unitsBreakdown)))
                            : esc($unitsCaption) ?>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <?php if ($hasDownline): ?>
    <!-- Verified Members -->
    <div class="col-6 col-xl-2 col-md-4 uds-animate uds-d5">
        <div class="uds-card h-100" style="border-top:3px solid var(--ds-green)">
            <div class="uds-kpi">
                <div class="uds-kpi-icon" style="background:var(--ds-green-soft)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="var(--ds-green)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <div class="uds-kpi-top">
                    <div class="uds-kpi-label">Members</div>
                    <div class="uds-kpi-value"><?= $totTeamusers ?></div>
                </div>
                <div class="uds-kpi-bottom" style="padding: 14px 0 16px;">
                    <div style="display:flex;flex-wrap:wrap;gap:5px;">
                        <?php $filled = min(20, (int)$totTeamusers); for($i=0;$i<20;$i++): ?>
                        <div style="width:9px;height:9px;border-radius:50%;background:<?= $i < $filled ? 'var(--ds-green)' : 'rgba(67,168,143,0.13)' ?>;"></div>
                        <?php endfor; ?>
                        <?php if($totTeamusers > 20): ?>
                        <span style="font-size:.62rem;font-weight:800;color:var(--ds-green);align-self:center;margin-left:2px;">+<?= $totTeamusers-20 ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; // $hasDownline — Members card ?>

</div>

<!-- VOLUME / INCOME / WALLET -->
<?php if ($hasDownline): ?>
<div class="row g-3 mb-4">

    <!-- My Volume -->
    <div class="col-xl-4 uds-animate uds-d2">
        <div class="uds-card-panel h-100" style="display:flex;flex-direction:column;">
            <div class="uds-section-head" style="border-left:4px solid var(--ds-amber)">
                <div class="uds-section-icon" style="background:var(--ds-amber-soft)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="var(--ds-amber)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                </div>
                <h6 class="uds-section-title">My Volume</h6>
            </div>
            <div class="uds-metric-row">
                <div class="uds-metric-left"><div class="uds-metric-label">Total Team Volume</div><div class="uds-metric-val"><?= $totalTeamVolume ?></div></div>
                <span class="uds-tag" style="background:var(--ds-blue-soft);color:var(--ds-blue)">All Time</span>
            </div>
            <div class="uds-metric-row">
                <div class="uds-metric-left"><div class="uds-metric-label">Team Volume Today</div><div class="uds-metric-val"><?= $todaysTeamVolume ?></div></div>
                <span class="uds-tag" style="background:var(--ds-green-soft);color:var(--ds-green)">Today</span>
            </div>
            <div class="uds-metric-row" style="background:#fdecf0">
                <div class="uds-metric-left"><div class="uds-metric-label" style="color:var(--ds-red)">Unverified Revenue</div><div class="uds-metric-val" style="color:var(--ds-red)"><?= $totalUnverifiedRevenue ?></div></div>
                <span class="uds-tag" style="background:var(--ds-red-soft);color:var(--ds-red)">Pending</span>
            </div>
            <div class="uds-metric-row" style="border-bottom:1px solid var(--ds-border);">
                <div class="uds-metric-left"><div class="uds-metric-label">Self Purchase</div><div class="uds-metric-val"><?= $selfPurchase ?></div></div>
                <span class="uds-tag" style="background:var(--ds-indigo-soft);color:var(--ds-indigo)">Personal</span>
            </div>

            <!-- Volume Activity Visual -->
            <div style="padding:16px 22px 20px;flex:1;display:flex;flex-direction:column;justify-content:center;">
                <div style="font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--ds-muted);margin-bottom:12px;display:flex;align-items:center;gap:6px;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:11px;height:11px"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                    Volume Activity
                </div>
                <?php
                    // Total Team Volume already includes Self Purchase,
                    // so split = Self Purchase vs rest-of-team (others only)
                    $rawTeamVol  = (float)($totalTeamVolumeRaw ?? 0);
                    $rawSelfPur  = (float)($user['total_purchase_value'] ?? 0);
                    $rawOthers   = max(0, $rawTeamVol - $rawSelfPur);
                    $volSum      = $rawTeamVol; // denominator is total, not sum of both
                    $pctSelf     = $volSum > 0 ? round(($rawSelfPur  / $volSum) * 100) : 0;
                    $pctTeam     = $volSum > 0 ? (100 - $pctSelf) : 0; // "Others" share
                    $volBothZero = ($volSum == 0);
                ?>
                <?php if ($volBothZero): ?>
                <div style="display:flex;flex-direction:column;gap:10px;">
                    <div>
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:5px;">
                            <span style="font-size:.72rem;font-weight:600;color:var(--ds-amber);display:flex;align-items:center;gap:5px;">
                                <span style="width:8px;height:8px;border-radius:50%;background:var(--ds-amber);display:inline-block;"></span>
                                Team Volume
                            </span>
                            <span style="font-size:.72rem;font-weight:700;color:var(--ds-muted);">–</span>
                        </div>
                        <div style="height:8px;border-radius:4px;background:var(--ds-border);"></div>
                    </div>
                    <div>
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:5px;">
                            <span style="font-size:.72rem;font-weight:600;color:var(--ds-indigo);display:flex;align-items:center;gap:5px;">
                                <span style="width:8px;height:8px;border-radius:50%;background:var(--ds-indigo);display:inline-block;"></span>
                                Self Purchase
                            </span>
                            <span style="font-size:.72rem;font-weight:700;color:var(--ds-muted);">–</span>
                        </div>
                        <div style="height:8px;border-radius:4px;background:var(--ds-border);"></div>
                    </div>
                    <div style="text-align:center;padding:10px 0 4px;">
                        <span style="font-size:.72rem;color:var(--ds-muted);font-style:italic;">Volume data will appear once active</span>
                    </div>
                </div>
                <?php else: ?>
                <!-- Stacked bar -->
                <div style="margin-bottom:14px;">
                    <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
                        <span style="font-size:.65rem;font-weight:600;color:var(--ds-muted);text-transform:uppercase;letter-spacing:.04em;">Others</span>
                        <span style="font-size:.65rem;font-weight:600;color:var(--ds-muted);text-transform:uppercase;letter-spacing:.04em;">Self</span>
                    </div>
                    <div style="height:10px;border-radius:6px;overflow:hidden;display:flex;gap:2px;background:var(--ds-border);">
                        <div style="height:100%;width:<?= $pctTeam ?>%;background:linear-gradient(90deg,#60a5fa,#60a5fa);border-radius:6px 0 0 6px;min-width:<?= ($pctTeam > 0 ? '4px' : '0') ?>;"></div>
                        <div style="height:100%;width:<?= $pctSelf ?>%;background:linear-gradient(90deg,#333333,#818cf8);border-radius:0 6px 6px 0;min-width:<?= ($pctSelf > 0 ? '4px' : '0') ?>;"></div>
                    </div>
                </div>
                <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:14px;">
                    <div style="display:flex;align-items:center;justify-content:space-between;">
                        <span style="font-size:.72rem;font-weight:600;color:var(--ds-text);display:flex;align-items:center;gap:6px;">
                            <span style="width:9px;height:9px;border-radius:50%;background:var(--ds-amber);flex-shrink:0;display:inline-block;"></span>
                            Others' Volume
                        </span>
                        <span style="font-size:.72rem;font-weight:800;color:var(--ds-amber);"><?= $pctTeam ?>%</span>
                    </div>
                    <div style="display:flex;align-items:center;justify-content:space-between;">
                        <span style="font-size:.72rem;font-weight:600;color:var(--ds-text);display:flex;align-items:center;gap:6px;">
                            <span style="width:9px;height:9px;border-radius:50%;background:var(--ds-indigo);flex-shrink:0;display:inline-block;"></span>
                            Self Purchase
                        </span>
                        <span style="font-size:.72rem;font-weight:800;color:var(--ds-indigo);"><?= $pctSelf ?>%</span>
                    </div>
                </div>
                <!-- Sparkline -->
                <div style="padding-top:12px;border-top:1px dashed var(--ds-border);">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                        <span style="font-size:.65rem;font-weight:600;color:var(--ds-muted);text-transform:uppercase;letter-spacing:.05em;">Volume Split</span>
                        <span style="font-size:.78rem;font-weight:800;color:var(--ds-text);"><?= $totalTeamVolume ?> <span style="color:var(--ds-border);font-weight:400;">total</span></span>
                    </div>
                    <svg viewBox="0 0 240 40" style="width:100%;height:40px;display:block;" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="volGradT" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="rgba(169, 201, 242,0.25)"/>
                                <stop offset="100%" stop-color="rgba(169, 201, 242,0)"/>
                            </linearGradient>
                            <linearGradient id="volGradS" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="rgba(51,51,51,0.18)"/>
                                <stop offset="100%" stop-color="rgba(51,51,51,0)"/>
                            </linearGradient>
                        </defs>
                        <path d="M0,30 C25,22 50,34 75,18 C100,8 125,26 150,14 C175,4 205,20 240,10 L240,40 L0,40 Z" fill="url(#volGradT)"/>
                        <path d="M0,30 C25,22 50,34 75,18 C100,8 125,26 150,14 C175,4 205,20 240,10" fill="none" stroke="#60a5fa" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M0,34 C30,28 60,36 95,26 C130,18 160,32 195,24 C215,18 230,26 240,20 L240,40 L0,40 Z" fill="url(#volGradS)"/>
                        <path d="M0,34 C30,28 60,36 95,26 C130,18 160,32 195,24 C215,18 230,26 240,20" fill="none" stroke="#333333" stroke-width="1.5" stroke-dasharray="4 3" stroke-linecap="round"/>
                        <circle cx="240" cy="10" r="3" fill="#60a5fa"/>
                        <circle cx="240" cy="20" r="2.5" fill="#333333"/>
                    </svg>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Income Portfolio -->
    <div class="col-xl-4 uds-animate uds-d3">
        <div class="uds-card-panel h-100" style="display:flex;flex-direction:column;">
            <div class="uds-section-head" style="border-left:4px solid var(--ds-green)">
                <div class="uds-section-icon" style="background:var(--ds-green-soft)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="var(--ds-green)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.21 15.89A10 10 0 1 1 8 2.83"/><path d="M22 12A10 10 0 0 0 12 2v10z"/></svg>
                </div>
                <h6 class="uds-section-title">Income Portfolio</h6>
            </div>
            <div class="uds-metric-row">
                <div class="uds-metric-left"><div class="uds-metric-label">Direct Income</div><div class="uds-metric-val"><?= $directIncome ?></div></div>
                <span class="uds-tag" style="background:var(--ds-green-soft);color:var(--ds-green)">Till Date</span>
            </div>
            <div class="uds-metric-row" style="border-bottom:1px solid var(--ds-border);">
                <div class="uds-metric-left"><div class="uds-metric-label">Passive Income</div><div class="uds-metric-val"><?= $passUpIncome ?></div></div>
                <span class="uds-tag" style="background:var(--ds-teal-soft);color:var(--ds-teal)">Network</span>
            </div>

            <!-- Income Breakdown Visual -->
            <div style="padding:16px 22px 20px;flex:1;display:flex;flex-direction:column;justify-content:center;">
                <div style="font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--ds-muted);margin-bottom:12px;display:flex;align-items:center;gap:6px;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:11px;height:11px"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                    Income Breakdown
                </div>

                <?php
                    // Raw numeric values passed directly from controller
                    $rawDirect = (float)($rawDirectIncome ?? 0);
                    $rawPassup = (float)($rawPassUpIncome ?? 0);
                    $rawTotal  = $rawDirect + $rawPassup;
                    $pctDirect = $rawTotal > 0 ? round(($rawDirect / $rawTotal) * 100) : 0;
                    $pctPassup = $rawTotal > 0 ? (100 - $pctDirect) : 0; // ensures exact 100% sum
                    $bothZero  = ($rawTotal == 0);
                ?>

                <?php if ($bothZero): ?>
                <!-- Empty state: animated placeholder bars -->
                <div style="display:flex;flex-direction:column;gap:10px;">
                    <div>
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:5px;">
                            <span style="font-size:.72rem;font-weight:600;color:var(--ds-green);display:flex;align-items:center;gap:5px;">
                                <span style="width:8px;height:8px;border-radius:50%;background:var(--ds-green);display:inline-block;"></span>
                                Direct Income
                            </span>
                            <span style="font-size:.72rem;font-weight:700;color:var(--ds-muted);">–</span>
                        </div>
                        <div style="height:8px;border-radius:4px;background:var(--ds-border);overflow:hidden;">
                            <div style="height:100%;width:0%;background:var(--ds-green);border-radius:4px;"></div>
                        </div>
                    </div>
                    <div>
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:5px;">
                            <span style="font-size:.72rem;font-weight:600;color:var(--ds-teal);display:flex;align-items:center;gap:5px;">
                                <span style="width:8px;height:8px;border-radius:50%;background:var(--ds-teal);display:inline-block;"></span>
                                Passive Income
                            </span>
                            <span style="font-size:.72rem;font-weight:700;color:var(--ds-muted);">–</span>
                        </div>
                        <div style="height:8px;border-radius:4px;background:var(--ds-border);overflow:hidden;">
                            <div style="height:100%;width:0%;background:var(--ds-teal);border-radius:4px;"></div>
                        </div>
                    </div>
                    <div style="text-align:center;padding:10px 0 4px;">
                        <span style="font-size:.72rem;color:var(--ds-muted);font-style:italic;">Income data will appear once earned</span>
                    </div>
                </div>
                <?php else: ?>
                <!-- Stacked horizontal bar -->
                <div style="margin-bottom:14px;">
                    <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
                        <span style="font-size:.65rem;font-weight:600;color:var(--ds-muted);text-transform:uppercase;letter-spacing:.04em;">Direct</span>
                        <span style="font-size:.65rem;font-weight:600;color:var(--ds-muted);text-transform:uppercase;letter-spacing:.04em;">Passup</span>
                    </div>
                    <div style="height:10px;border-radius:6px;overflow:hidden;display:flex;gap:2px;background:var(--ds-border);">
                        <div style="height:100%;width:<?= $pctDirect ?>%;background:linear-gradient(90deg,#1d4ed8,#3b82f6);border-radius:6px 0 0 6px;transition:width .6s ease;min-width:<?= ($pctDirect > 0 ? '4px' : '0') ?>;"></div>
                        <div style="height:100%;width:<?= $pctPassup ?>%;background:linear-gradient(90deg,#1d4ed8,#3b82f6);border-radius:0 6px 6px 0;transition:width .6s ease;min-width:<?= ($pctPassup > 0 ? '4px' : '0') ?>;"></div>
                    </div>
                </div>
                <!-- Legend rows with amounts -->
                <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:14px;">
                    <div style="display:flex;align-items:center;justify-content:space-between;">
                        <span style="font-size:.72rem;font-weight:600;color:var(--ds-text);display:flex;align-items:center;gap:6px;">
                            <span style="width:9px;height:9px;border-radius:50%;background:var(--ds-green);flex-shrink:0;display:inline-block;"></span>
                            Direct Income
                        </span>
                        <span style="font-size:.72rem;font-weight:800;color:var(--ds-green);"><?= $pctDirect ?>%</span>
                    </div>
                    <div style="display:flex;align-items:center;justify-content:space-between;">
                        <span style="font-size:.72rem;font-weight:600;color:var(--ds-text);display:flex;align-items:center;gap:6px;">
                            <span style="width:9px;height:9px;border-radius:50%;background:var(--ds-teal);flex-shrink:0;display:inline-block;"></span>
                            Passive Income
                        </span>
                        <span style="font-size:.72rem;font-weight:800;color:var(--ds-teal);"><?= $pctPassup ?>%</span>
                    </div>
                </div>
                <!-- Sparkline trend + total -->
                <div style="padding-top:12px;border-top:1px dashed var(--ds-border);">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                        <span style="font-size:.65rem;font-weight:600;color:var(--ds-muted);text-transform:uppercase;letter-spacing:.05em;">Total Earned</span>
                        <span style="font-size:.78rem;font-weight:800;color:var(--ds-text);"><?= $directIncome ?> <span style="color:var(--ds-border);font-weight:400;">+</span> <span style="color:var(--ds-teal);"><?= $passUpIncome ?></span></span>
                    </div>
                    <svg viewBox="0 0 240 40" style="width:100%;height:40px;display:block;" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="incGradD" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="rgba(67,168,143,0.25)"/>
                                <stop offset="100%" stop-color="rgba(67,168,143,0)"/>
                            </linearGradient>
                            <linearGradient id="incGradP" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="rgba(13,148,136,0.18)"/>
                                <stop offset="100%" stop-color="rgba(13,148,136,0)"/>
                            </linearGradient>
                        </defs>
                        <!-- Direct income area -->
                        <path d="M0,32 C20,24 40,34 60,20 C80,10 100,28 120,16 C140,6 160,26 180,14 C200,4 220,18 240,10 L240,40 L0,40 Z" fill="url(#incGradD)"/>
                        <path d="M0,32 C20,24 40,34 60,20 C80,10 100,28 120,16 C140,6 160,26 180,14 C200,4 220,18 240,10" fill="none" stroke="#1d4ed8" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        <!-- Passive income area (offset below) -->
                        <path d="M0,36 C30,30 60,36 90,28 C120,20 150,34 180,26 C210,18 228,28 240,22 L240,40 L0,40 Z" fill="url(#incGradP)"/>
                        <path d="M0,36 C30,30 60,36 90,28 C120,20 150,34 180,26 C210,18 228,28 240,22" fill="none" stroke="#1d4ed8" stroke-width="1.5" stroke-dasharray="4 3" stroke-linecap="round"/>
                        <circle cx="240" cy="10" r="3" fill="#1d4ed8"/>
                        <circle cx="240" cy="22" r="2.5" fill="#1d4ed8"/>
                    </svg>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Wallet & Withdrawals -->
    <div class="col-xl-4 uds-animate uds-d4">
        <div class="uds-card-panel h-100" style="display:flex;flex-direction:column;">
            <div class="uds-section-head" style="border-left:4px solid var(--ds-violet)">
                <div class="uds-section-icon" style="background:var(--ds-violet-soft)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="var(--ds-violet)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                </div>
                <h6 class="uds-section-title">Wallet & Withdrawals</h6>
            </div>
            <div class="uds-metric-row">
                <div class="uds-metric-left"><div class="uds-metric-label">Total Withdrawal Amount</div><div class="uds-metric-val"><?= $totalWithdrawal ?></div></div>  
            </div>
            <div class="uds-metric-row">
                <div class="uds-metric-left">
                    <div class="uds-metric-label">Pending / Processing</div>
                    <div class="uds-metric-val" style="color:var(--ds-red)">
                        <?= $newUserWithdrawalRequestCount ?>
                        <span style="font-size:.82rem;font-weight:500;color:var(--ds-muted);margin-left:4px">(<?= $newUserWithdrawalRequest ?>)</span>
                    </div>
                </div>
                <span class="uds-tag" style="background:var(--ds-red-soft);color:var(--ds-red)">Queued</span>
            </div>
            <?php if (!empty($onHoldAmount) && (float) $onHoldAmount > 0): ?>
            <div class="uds-metric-row">
                <div class="uds-metric-left">
                    <div class="uds-metric-label">On Hold</div>
                    <div class="uds-metric-val" style="color:var(--ds-amber)" title="Earned but not available to withdraw — held against a refund or under review."><?= $onHoldFormatted ?></div>
                </div>
                <span class="uds-tag" style="background:var(--ds-amber-soft);color:var(--ds-amber)">Locked</span>
            </div>
            <?php endif; ?>
            <?php if (!empty($incomeUsedForDues) && (float) $incomeUsedForDues > 0): ?>
            <div class="uds-metric-row">
                <div class="uds-metric-left">
                    <div class="uds-metric-label">Used to Pay Dues</div>
                    <div class="uds-metric-val" style="color:var(--ds-muted)" title="Income applied to your own pending unit payments (Pay with Income), approved by admin."><?= $incomeUsedForDuesFormatted ?></div>
                </div>
                <span class="uds-tag" style="background:var(--ds-green-soft);color:var(--ds-green)">Adjusted</span>
            </div>
            <?php endif; ?>
            <div class="uds-metric-row">
                <div class="uds-metric-left"><div class="uds-metric-label">Available to Withdraw</div><div class="uds-metric-val" style="color:var(--ds-blue)"><?= $withdrawalBalance ?></div></div>
                <?php
                    // Withdraw button gating logic. Four states are possible
                    // (most → least restrictive):
                    //   1. Monthly cap reached  → disabled button + tooltip
                    //   2. Balance > ₹500, no bank → "Add Bank" prompt
                    //   3. Balance > ₹500, has bank, under cap → active "Withdraw"
                    //   4. Balance ≤ ₹500 → "Ready" tag
                    //
                    // The monthly cap is enforced server-side too; this UI
                    // gate is just a UX courtesy.
                    $usedMo  = (int)  ($withdrawalsUsedThisMonth ?? 0);
                    $limitMo = (int)  ($withdrawalLimitPerMonth  ?? 2);
                    $capHit  = ($usedMo >= $limitMo);
                    $nextWindow = date('d M Y', strtotime('first day of next month'));
                ?>
                <?php if ($rawWithdrawalBalance > 500): ?>
                    <?php if ($capHit): ?>
                        <button class="uds-btn"
                                style="background:#e2e8f0;color:#94a3b8;cursor:not-allowed;border:none;"
                                disabled
                                title="Monthly limit reached. Next window: <?= esc($nextWindow) ?>">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width:11px;height:11px"><path d="M18 8h-1V6a5 5 0 0 0-10 0v2H6a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V10a2 2 0 0 0-2-2zM9 6a3 3 0 1 1 6 0v2H9V6z"/></svg>
                            Withdraw
                        </button>
                    <?php elseif ($bankCount >= 1): ?>
                        <button class="uds-btn uds-btn-primary" data-bs-toggle="modal" data-bs-target="#withdrawalModal">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width:11px;height:11px"><path d="M12 5v14M19 12l-7 7-7-7"/></svg>
                            Withdraw
                        </button>
                    <?php else: ?>
                        <button class="uds-btn uds-btn-outline-warning" data-bs-toggle="modal" data-bs-target="#addBankModal">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width:11px;height:11px"><path d="M12 5v14M5 12h14"/></svg>
                            Add Bank
                        </button>
                    <?php endif; ?>
                <?php else: ?>
                    <span class="uds-tag" style="background:var(--ds-blue-soft);color:var(--ds-blue)">Ready</span>
                <?php endif; ?>
            </div>

            <!-- Monthly withdrawal-usage chip — visible whenever the user has
                 ≥ 1 request this month so they understand the running quota.
                 Goes red when cap is hit.
                 The button above gates on the same data; this chip just
                 explains WHY when the button is disabled. -->
            <?php if ($usedMo > 0 || $capHit): ?>
            <div class="uds-metric-row" style="padding:8px 16px;background:<?= $capHit ? '#fdecf0' : '#f8fafc' ?>;border-bottom:1px solid var(--ds-border);">
                <div style="font-size:.72rem;color:<?= $capHit ? '#b23a57' : 'var(--ds-muted)' ?>;display:flex;align-items:center;gap:8px;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:14px;height:14px;flex-shrink:0">
                        <?php if ($capHit): ?>
                            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                        <?php else: ?>
                            <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                        <?php endif; ?>
                    </svg>
                    <span>
                        <?php if ($capHit): ?>
                            <strong>Monthly withdrawal limit reached.</strong>
                            You've made all <?= $limitMo ?> allowed requests in <?= esc(date('F Y')) ?>.
                            Next window opens <strong><?= esc($nextWindow) ?></strong>.
                        <?php else: ?>
                            <strong><?= $usedMo ?> of <?= $limitMo ?></strong> withdrawals used this month
                            (<?= esc(date('F Y')) ?>) ·
                            <?= ($limitMo - $usedMo) ?> remaining
                        <?php endif; ?>
                    </span>
                </div>
            </div>
            <?php endif; ?>
            <div class="uds-metric-row" style="background:#eff6ff;border-bottom:1px solid var(--ds-border);">
                <div class="uds-metric-left"><div class="uds-metric-label" style="color:var(--ds-green)">Withdrawal Done</div><div class="uds-metric-val" style="color:var(--ds-green)"><?= $withdrawalDone ?></div></div>
                <span class="uds-tag" style="background:var(--ds-green-soft);color:var(--ds-green)">Cleared</span>
            </div>

            <!-- Wallet Breakdown Visual -->
            <div style="padding:16px 22px 20px;flex:1;display:flex;flex-direction:column;justify-content:center;">
                <div style="font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--ds-muted);margin-bottom:12px;display:flex;align-items:center;gap:6px;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:11px;height:11px"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                    Wallet Breakdown
                </div>
                <?php
                    $wAvailable = max(0, (float)($rawWithdrawalBalance ?? 0));
                    $wDone      = (float)($rawWithdrawalDone ?? 0);
                    $wPending   = (float)($rawWithdrawalPending ?? 0);
                    $wTotal     = $wAvailable + $wDone + $wPending;
                    $wBothZero  = ($wTotal == 0);
                    $pctAvail   = $wTotal > 0 ? round(($wAvailable / $wTotal) * 100) : 0;
                    $pctDone    = $wTotal > 0 ? round(($wDone    / $wTotal) * 100) : 0;
                    $pctPend    = $wTotal > 0 ? (100 - $pctAvail - $pctDone) : 0;
                ?>
                <?php if ($wBothZero): ?>
                <div style="display:flex;flex-direction:column;gap:10px;">
                    <?php foreach([['var(--ds-blue)','Available'],['var(--ds-green)','Cleared'],['var(--ds-red)','Pending']] as [$c,$l]): ?>
                    <div>
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:5px;">
                            <span style="font-size:.72rem;font-weight:600;color:<?= $c ?>;display:flex;align-items:center;gap:5px;">
                                <span style="width:8px;height:8px;border-radius:50%;background:<?= $c ?>;display:inline-block;"></span>
                                <?= $l ?>
                            </span>
                            <span style="font-size:.72rem;font-weight:700;color:var(--ds-muted);">–</span>
                        </div>
                        <div style="height:7px;border-radius:4px;background:var(--ds-border);"></div>
                    </div>
                    <?php endforeach; ?>
                    <div style="text-align:center;padding:8px 0 2px;">
                        <span style="font-size:.72rem;color:var(--ds-muted);font-style:italic;">Wallet activity will appear here</span>
                    </div>
                </div>
                <?php else: ?>
                <!-- 3-segment stacked bar -->
                <div style="margin-bottom:14px;">
                    <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
                        <span style="font-size:.65rem;font-weight:600;color:var(--ds-muted);text-transform:uppercase;letter-spacing:.04em;">Available</span>
                        <span style="font-size:.65rem;font-weight:600;color:var(--ds-muted);text-transform:uppercase;letter-spacing:.04em;">Cleared + Pending</span>
                    </div>
                    <div style="height:10px;border-radius:6px;overflow:hidden;display:flex;gap:2px;background:var(--ds-border);">
                        <div style="height:100%;width:<?= $pctAvail ?>%;background:linear-gradient(90deg,#2563eb,#60a5fa);border-radius:6px 0 0 6px;min-width:<?= ($pctAvail > 0 ? '4px' : '0') ?>;"></div>
                        <div style="height:100%;width:<?= $pctDone ?>%;background:linear-gradient(90deg,#1d4ed8,#3b82f6);min-width:<?= ($pctDone > 0 ? '4px' : '0') ?>;"></div>
                        <div style="height:100%;width:<?= $pctPend ?>%;background:linear-gradient(90deg,#dd5c7a,#f87171);border-radius:0 6px 6px 0;min-width:<?= ($pctPend > 0 ? '4px' : '0') ?>;"></div>
                    </div>
                </div>
                <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:14px;">
                    <div style="display:flex;align-items:center;justify-content:space-between;">
                        <span style="font-size:.72rem;font-weight:600;color:var(--ds-text);display:flex;align-items:center;gap:6px;"><span style="width:9px;height:9px;border-radius:50%;background:var(--ds-blue);flex-shrink:0;display:inline-block;"></span>Available</span>
                        <span style="font-size:.72rem;font-weight:800;color:var(--ds-blue);"><?= $pctAvail ?>%</span>
                    </div>
                    <div style="display:flex;align-items:center;justify-content:space-between;">
                        <span style="font-size:.72rem;font-weight:600;color:var(--ds-text);display:flex;align-items:center;gap:6px;"><span style="width:9px;height:9px;border-radius:50%;background:var(--ds-green);flex-shrink:0;display:inline-block;"></span>Cleared</span>
                        <span style="font-size:.72rem;font-weight:800;color:var(--ds-green);"><?= $pctDone ?>%</span>
                    </div>
                    <?php if ($pctPend > 0): ?>
                    <div style="display:flex;align-items:center;justify-content:space-between;">
                        <span style="font-size:.72rem;font-weight:600;color:var(--ds-text);display:flex;align-items:center;gap:6px;"><span style="width:9px;height:9px;border-radius:50%;background:var(--ds-red);flex-shrink:0;display:inline-block;"></span>Pending</span>
                        <span style="font-size:.72rem;font-weight:800;color:var(--ds-red);"><?= $pctPend ?>%</span>
                    </div>
                    <?php endif; ?>
                </div>
                <!-- Sparkline -->
                <div style="padding-top:12px;border-top:1px dashed var(--ds-border);">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                        <span style="font-size:.65rem;font-weight:600;color:var(--ds-muted);text-transform:uppercase;letter-spacing:.05em;">Total Wallet</span>
                        <span style="font-size:.78rem;font-weight:800;color:var(--ds-text);"><?= $withdrawalBalance ?> <span style="color:var(--ds-border);font-weight:400;">avail</span></span>
                    </div>
                    <svg viewBox="0 0 240 40" style="width:100%;height:40px;display:block;" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="walGradA" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="rgba(59,130,246,0.22)"/>
                                <stop offset="100%" stop-color="rgba(59,130,246,0)"/>
                            </linearGradient>
                            <linearGradient id="walGradD" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="rgba(67,168,143,0.18)"/>
                                <stop offset="100%" stop-color="rgba(67,168,143,0)"/>
                            </linearGradient>
                        </defs>
                        <path d="M0,28 C20,20 45,32 70,18 C95,8 120,24 150,12 C175,4 210,18 240,10 L240,40 L0,40 Z" fill="url(#walGradA)"/>
                        <path d="M0,28 C20,20 45,32 70,18 C95,8 120,24 150,12 C175,4 210,18 240,10" fill="none" stroke="#2563eb" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M0,34 C35,28 70,36 105,28 C140,20 175,32 210,26 C225,22 235,28 240,24 L240,40 L0,40 Z" fill="url(#walGradD)"/>
                        <path d="M0,34 C35,28 70,36 105,28 C140,20 175,32 210,26 C225,22 235,28 240,24" fill="none" stroke="#1d4ed8" stroke-width="1.5" stroke-dasharray="4 3" stroke-linecap="round"/>
                        <circle cx="240" cy="10" r="3" fill="#2563eb"/>
                        <circle cx="240" cy="24" r="2.5" fill="#1d4ed8"/>
                    </svg>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>
<?php endif; // $hasDownline — Volume / Income / Wallet row ?>

<!-- TEAM BREAKDOWN -->
<?php if(esc(session()->get('role_name')) == 'User'): ?>
<div class="mb-4 uds-animate uds-d5 d-none">
    <div class="uds-section-label">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:13px;height:13px"><line x1="6" y1="3" x2="6" y2="15"/><circle cx="18" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><path d="M18 9a9 9 0 0 1-9 9"/></svg>
        Teams & Volumes Breakdown
    </div>
    <div class="row g-3">

        <!-- Power Leg -->
        <div class="col-md-6 col-xl-4">
            <a href="<?= (($unVerifiedUsers > 0) && (esc(session()->get('role_name')) == 'User')) ? site_url('users/Team70percent') : 'javascript:void(0);' ?>" class="text-decoration-none">
                <div class="uds-team-card" style="background:linear-gradient(135deg,#dbeafe,#dbeafe);border-color:#bfdbfe;">
                    <div class="uds-team-badge" style="background:var(--ds-blue);color:#fff;">
                        ⚡ Power Leg (70%)
                    </div>
                    <div class="uds-team-val"><?= $powerLeg ?></div>
                    <div class="uds-team-meta">
                        <svg viewBox="0 0 24 24" fill="none" stroke="var(--ds-blue)" stroke-width="2" style="width:12px;height:12px"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                        100% Vol: <strong><?= $powerLegFull ?></strong>
                    </div>
                    <div class="uds-team-meta">
                        <svg viewBox="0 0 24 24" fill="none" stroke="var(--ds-blue)" stroke-width="2" style="width:12px;height:12px"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        User: <strong><?= $powerLegName ?></strong>
                    </div>
                </div>
            </a>
        </div>

        <!-- Other Members -->
        <div class="col-md-6 col-xl-4">
            <a href="<?= (($unVerifiedUsers > 0) && (esc(session()->get('role_name')) == 'User')) ? site_url('users/Team100percent') : 'javascript:void(0);' ?>" class="text-decoration-none">
                <div class="uds-team-card" style="background:linear-gradient(135deg,#eff6ff,#dbeafe);border-color:#60a5fa;">
                    <div class="uds-team-badge" style="background:var(--ds-teal);color:#fff;">
                        👥 Other Members
                    </div>
                    <div class="uds-team-val"><?= $weakLegs ?></div>
                    <div class="uds-team-meta">
                        <svg viewBox="0 0 24 24" fill="none" stroke="var(--ds-teal)" stroke-width="2" style="width:12px;height:12px"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        All Other Teams Combined
                    </div>
                </div>
            </a>
        </div>

    </div>
</div>
<?php endif; ?>

</div><!-- /.uds-wrap -->

<!-- ============================================================ -->
<!-- ADD BANK MODAL                                               -->
<!-- ============================================================ -->
<div class="modal fade uds-modal" id="addBankModal" tabindex="-1" aria-labelledby="addBankModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header px-4 pt-4 pb-3" style="background:#f8fafc;border-bottom:1px solid var(--ds-border);">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:38px;height:38px;border-radius:10px;background:var(--ds-blue-soft);display:flex;align-items:center;justify-content:center;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="var(--ds-blue)" stroke-width="2" style="width:17px;height:17px"><line x1="3" y1="22" x2="21" y2="22"/><line x1="6" y1="18" x2="6" y2="11"/><line x1="10" y1="18" x2="10" y2="11"/><line x1="14" y1="18" x2="14" y2="11"/><line x1="18" y1="18" x2="18" y2="11"/><polygon points="12 2 20 7 4 7"/></svg>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="addBankModalLabel" style="font-size:.95rem;">Add Bank Account</h5>
                        <small style="color:var(--ds-muted);font-size:.75rem;">Required before requesting a withdrawal</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('userbank/storeFromModal') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-body p-4">
                    <div class="alert border-0 rounded-3 mb-4" style="background:var(--ds-amber-soft);color:var(--ds-amber);font-size:.83rem;">
                        <strong>⚠ Action Required:</strong> You must add a receiving bank account before you can request a withdrawal.
                    </div>
                    <div class="mb-3">
                        <label for="accountname" class="form-label fw-semibold" style="font-size:.82rem;">Account Holder Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="accountname" name="accountname" value="<?= esc($user['first_name'] . ' ' . $user['last_name']) ?>" readonly required style="font-size:.85rem;border-color:var(--ds-border);">
                        <div class="form-text" style="font-size:.75rem;">Must match your registered profile name.</div>
                    </div>
                    <?php helper('bank'); $ubBankOptions = bank_names(); ?>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="bankname" class="form-label fw-semibold" style="font-size:.82rem;">Bank Name <span class="text-danger">*</span></label>
                            <select class="form-control" id="bankname" name="bankname" required onchange="uddToggleOtherBank(this.value)" style="font-size:.85rem;border-color:var(--ds-border);">
                                <option value="" selected disabled>— Select your bank —</option>
                                <?php foreach ($ubBankOptions as $b): ?>
                                    <option value="<?= esc($b) ?>"><?= esc($b) ?></option>
                                <?php endforeach; ?>
                                <option value="__other__">Other (my bank is not listed)…</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="bankifsc" class="form-label fw-semibold" style="font-size:.82rem;">IFSC Code <span class="text-danger">*</span></label>
                            <input type="text" class="form-control text-uppercase" id="bankifsc" name="bankifsc" required placeholder="e.g. HDFC0001234" style="font-size:.85rem;border-color:var(--ds-border);">
                        </div>
                    </div>
                    <div class="mb-3" id="uddOtherBankWrap" style="display:none;">
                        <label for="bankname_other" class="form-label fw-semibold" style="font-size:.82rem;">Enter Bank Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="bankname_other" name="bankname_other" maxlength="150" placeholder="Type your bank's full name" style="font-size:.85rem;border-color:var(--ds-border);">
                        <div class="form-text" style="font-size:.75rem;">Not in the list? Enter it here — we'll add it for everyone.</div>
                    </div>
                    <div class="mb-3">
                        <label for="accountnumber" class="form-label fw-semibold" style="font-size:.82rem;">Account Number <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="accountnumber" name="accountnumber" required placeholder="Enter Account Number" style="font-size:.85rem;border-color:var(--ds-border);">
                    </div>
                    <div class="mb-1">
                        <label for="bankbranch" class="form-label fw-semibold" style="font-size:.82rem;">Branch Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="bankbranch" name="bankbranch" required placeholder="e.g. New Delhi Main Branch" style="font-size:.85rem;border-color:var(--ds-border);">
                    </div>
                </div>
                <div class="modal-footer px-4 py-3" style="background:#f8fafc;border-top:1px solid var(--ds-border);">
                    <button type="button" class="btn btn-sm rounded-pill px-4 fw-semibold" style="background:#e2e8f0;color:var(--ds-text);border:none;" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm rounded-pill px-4 fw-semibold" style="background:var(--ds-blue);color:#fff;border:none;">Save Bank Account</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Add Bank modal: reveal the free-text bank field only when "Other" is chosen.
function uddToggleOtherBank(value) {
    var wrap  = document.getElementById('uddOtherBankWrap');
    var other = document.getElementById('bankname_other');
    var isOther = (value === '__other__');
    if (wrap)  { wrap.style.display = isOther ? '' : 'none'; }
    if (other) { other.required = isOther; if (!isOther) { other.value = ''; } }
}
</script>

<!-- ============================================================ -->
<!-- WITHDRAWAL MODAL                                             -->
<!-- ============================================================ -->
<div class="modal fade uds-modal" id="withdrawalModal" tabindex="-1" aria-labelledby="withdrawalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header px-4 pt-4 pb-3" style="background:linear-gradient(135deg,#1e3a8a,#2563eb);">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:38px;height:38px;border-radius:10px;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" style="width:17px;height:17px"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-white mb-0" id="withdrawalModalLabel" style="font-size:.95rem;">Request Withdrawal</h5>
                        <small style="color:rgba(255,255,255,.6);font-size:.75rem;">Select incomes to cash out</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body p-4" style="background:#fff;">

                <!-- Flash Messages -->
                <?php if(session()->getFlashdata('success')): ?>
                    <div class="alert border-0 rounded-3 mb-4" style="background:var(--ds-green-soft);color:var(--ds-green);font-size:.83rem;">
                        ✅ <?= session()->getFlashdata('success') ?>
                    </div>
                <?php endif; ?>
                <?php
                    // Verified accounts to pay into (default first), and the gate
                    // that decides whether a request can be made at all.
                    $wdBanks    = $withdrawalBanks ?? [];                  // ALL accounts, default first
                    $wdVerified = array_values(array_filter($wdBanks, static fn ($b) => (int) ($b['is_verified'] ?? 0) === 1));
                    $wdBankOk   = ((int) ($bankVerifiedFlag ?? 0) === 1) && !empty($wdVerified);
                    $wdHasAny   = !empty($wdBanks);
                    // Preselect the default if it can be paid into, else the first
                    // verified account. The default is the safety net for a member
                    // in a hurry; the choice stays theirs.
                    $wdPreselect = 0;
                    foreach ($wdVerified as $b) {
                        if ((string) ($b['default'] ?? '') === '0') { $wdPreselect = (int) $b['id_bank']; break; }
                    }
                    if ($wdPreselect === 0 && $wdVerified) { $wdPreselect = (int) $wdVerified[0]['id_bank']; }
                    $wdMask     = static fn (string $acc) => strlen($acc) > 4
                        ? str_repeat('•', max(0, min(8, strlen($acc) - 4))) . substr($acc, -4)
                        : $acc;
                ?>
                <?php if(session()->getFlashdata('error')): ?>
                    <div class="alert border-0 rounded-3 mb-4" style="background:var(--ds-red-soft);color:var(--ds-red);font-size:.83rem;">
                        ⚠ <?= session()->getFlashdata('error') ?>
                        <?php if (session()->getFlashdata('error') === \App\Services\KycService::GATE_BANK_MESSAGE): ?>
                            <div class="mt-2">
                                <a href="<?= site_url('userbank') ?>" class="btn btn-sm rounded-pill px-3 fw-semibold" style="background:var(--ds-red);color:#fff;border:none;">
                                    View bank verification status &rsaquo;
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if (!$wdBankOk && !empty($availableIncomes)): ?>
                    <!-- No verified account yet: say so up front, with the way to
                         fix it, rather than after a submit that was always going
                         to be refused. -->
                    <div class="alert border-0 rounded-3 mb-4 d-flex align-items-start gap-3" style="background:var(--ds-amber-soft);border:1px solid #bfdbfe!important;color:#1e40af;font-size:.83rem;">
                        <div style="font-size:1.1rem;line-height:1;">🏦</div>
                        <div class="flex-grow-1">
                            <div class="fw-bold mb-1">A verified bank account is needed for payout.</div>
                            <div><?= !$wdHasAny ? 'You have not added a bank account yet.' : 'Your bank account is under verification. You can request a withdrawal once it is verified.' ?>
                                <?= !$wdHasAny ? 'Add an account to begin verification.' : '' ?></div>
                            <a href="<?= site_url('userbank') ?>" class="btn btn-sm rounded-pill px-3 fw-semibold mt-2" style="background:#60a5fa;color:#fff;border:none;">
                                <?= !$wdHasAny ? 'Add a bank account' : 'View verification status' ?> &rsaquo;
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if(session()->getFlashdata('errors')): ?>
                    <div class="alert border-0 rounded-3 mb-4" style="background:var(--ds-red-soft);color:var(--ds-red);font-size:.83rem;">
                        <ul class="mb-0 ps-3">
                            <?php foreach(session()->getFlashdata('errors') as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <!-- Limits -->
                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background:#f8fafc;border:1px solid var(--ds-border);">
                            <div class="uds-metric-label">Minimum Limit</div>
                            <div style="font-size:1.4rem;font-weight:800;color:var(--ds-text);font-variant-numeric:tabular-nums;">₹500<span style="font-size:.9rem;color:var(--ds-muted);font-weight:500;">.00</span></div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background:var(--ds-blue-soft);border:1px solid #bfdbfe;">
                            <div class="uds-metric-label" style="color:var(--ds-blue)">Available to Withdraw</div>
                            <div style="font-size:1.4rem;font-weight:800;color:var(--ds-blue);font-variant-numeric:tabular-nums;">₹<?= number_format($withdrawableNow ?? ($maxAmount ?? 0), 2) ?></div>
                        </div>
                    </div>
                </div>
                <?php if (!empty($refundHold) && (float) $refundHold > 0): ?>
                    <div class="p-2 px-3 mb-3 rounded-3" style="background:var(--ds-amber-soft);border:1px solid #bfdbfe;color:#1e40af;font-size:.8rem;">
                        <strong>₹<?= number_format((float) $refundHold, 2) ?> is on hold</strong> against a refund and is not available for withdrawal. Your total selected amount cannot exceed the available balance above.
                    </div>
                <?php endif; ?>

                <?php if(empty($availableIncomes)): ?>
                    <div class="text-center py-5 rounded-3" style="background:#f8fafc;border:1px dashed var(--ds-border);">
                        <div style="font-size:2rem;margin-bottom:8px;">📭</div>
                        <div style="font-weight:700;color:var(--ds-text);margin-bottom:4px;">No available funds to withdraw.</div>
                        <div style="font-size:.82rem;color:var(--ds-muted);">Your approved incomes will appear here.</div>
                    </div>
                <?php else: ?>

                    <form action="<?= base_url('withdrawals/newWithdrawalRequest') ?>" method="POST" id="withdrawalForm">
                        <?= csrf_field() ?>

                        <div class="mb-4">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Select Incomes to Withdraw</label>
                            <p style="font-size:.78rem;color:var(--ds-muted);margin-bottom:10px;">Select the exact income records you wish to cash out.</p>
                            <div class="rounded-3" style="border:1px solid var(--ds-border);max-height:280px;overflow-y:auto;">
                                <ul class="list-group list-group-flush">
                                    <?php foreach($availableIncomes as $incomeObj): ?>
                                        <?php $income = (array) $incomeObj; ?>
                                        <label class="list-group-item income-list-item d-flex justify-content-between align-items-center p-3" style="border-color:var(--ds-border)!important;">
                                            <div class="d-flex align-items-center gap-3">
                                                <input class="form-check-input custom-checkbox" type="checkbox" name="selected_incomes[]" value="<?= esc($income['income_amount']) ?>" onchange="calculateTotal()">
                                                <div>
                                                    <span class="uds-tag" style="background:var(--ds-indigo-soft);color:var(--ds-indigo);display:inline-block;margin-bottom:3px;"><?= esc(ucfirst($income['income_type'])) ?> Income</span><br>
                                                    <small style="font-size:.73rem;color:var(--ds-muted);">Earned: <?= date('M d, Y', strtotime($income['created_at'])) ?></small>
                                                </div>
                                            </div>
                                            <div style="font-weight:800;font-size:.95rem;color:var(--ds-green);">+₹<?= number_format($income['income_amount'], 2) ?></div>
                                        </label>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>

                        <div class="mb-4 p-3 rounded-3" style="background:#f8fafc;border:1px solid var(--ds-border);" id="calculationWrapper">
                            <label for="withdrawalAmount" class="form-label fw-semibold" style="font-size:.85rem;">Calculated Amount</label>
                            <div class="input-group rounded-3 overflow-hidden" style="border:1px solid var(--ds-border);">
                                <span class="input-group-text bg-white border-0" style="color:var(--ds-muted);font-size:.9rem;">₹</span>
                                <input type="number" step="0.01" class="form-control border-0 bg-white fw-bold" style="font-size:1.2rem;color:var(--ds-green);" id="withdrawalAmount" name="withdrawalAmount" value="<?= old('withdrawalAmount') ?>" readonly required placeholder="0.00">
                            </div>
                            <div id="error-message" class="d-none mt-2" style="font-size:.78rem;color:var(--ds-red);font-weight:600;"></div>
                            <div class="mt-2" style="font-size:.75rem;color:var(--ds-muted);">ℹ Amount is calculated automatically based on your selections.</div>
                            <input type="hidden" id="amt" value="<?= $maxAmount ?? 0 ?>">
                        </div>

                        <?php if ($wdHasAny): ?>
                        <!-- Pay-to account. EVERY account is listed so the member can
                             see what is on file and choose; only verified ones can be
                             selected, because only those can be paid into. The default
                             is preselected when it is verified — the safety net for a
                             member who does not check — but the choice is theirs. The
                             pick is recorded on the request, so payout goes where they
                             asked even if their default changes later. -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Pay into</label>
                            <p style="font-size:.78rem;color:var(--ds-muted);margin-bottom:10px;">
                                Choose the account this withdrawal should be sent to.
                                <a href="<?= site_url('userbank') ?>" style="color:var(--ds-blue);">Manage accounts &rsaquo;</a>
                            </p>
                            <div class="rounded-3" style="border:1px solid var(--ds-border);">
                                <ul class="list-group list-group-flush">
                                    <?php foreach ($wdBanks as $bk):
                                        $isDefault  = ((string) ($bk['default'] ?? '') === '0');
                                        $isVerified = (int) ($bk['is_verified'] ?? 0) === 1;
                                        $isChecked  = (int) $bk['id_bank'] === $wdPreselect;
                                    ?>
                                        <label class="list-group-item d-flex justify-content-between align-items-center p-3"
                                               style="border-color:var(--ds-border)!important;cursor:<?= $isVerified ? 'pointer' : 'not-allowed' ?>;<?= $isVerified ? '' : 'opacity:.6;' ?>">
                                            <div class="d-flex align-items-center gap-3">
                                                <input class="form-check-input" type="radio" name="bank_id" value="<?= (int) $bk['id_bank'] ?>"
                                                       <?= $isChecked ? 'checked' : '' ?> <?= $isVerified ? 'required' : 'disabled' ?>>
                                                <div>
                                                    <div style="font-weight:700;font-size:.88rem;color:var(--ds-text);">
                                                        <?= esc($bk['bankname']) ?>
                                                        <?php if ($isDefault): ?><span class="uds-tag ms-1" style="background:var(--ds-green-soft);color:var(--ds-green);">Default</span><?php endif; ?>
                                                    </div>
                                                    <small style="font-size:.75rem;color:var(--ds-muted);font-variant-numeric:tabular-nums;">
                                                        A/c <?= esc($wdMask((string) $bk['accountnumber'])) ?>
                                                        <?= !empty($bk['bankifsc']) ? '&middot; IFSC ' . esc($bk['bankifsc']) : '' ?>
                                                        <?= !empty($bk['accountname']) ? '&middot; ' . esc($bk['accountname']) : '' ?>
                                                    </small>
                                                </div>
                                            </div>
                                            <?php if ($isVerified): ?>
                                                <span class="uds-tag" style="background:var(--ds-green-soft);color:var(--ds-green);">✓ Verified</span>
                                            <?php else: ?>
                                                <a href="<?= site_url('userbank') ?>" class="uds-tag" style="background:var(--ds-amber-soft);color:#1e40af;text-decoration:none;">Under verification &middot; View status &rsaquo;</a>
                                            <?php endif; ?>
                                        </label>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                        <?php endif; ?>

                        <div class="mb-2">
                            <label for="withdrawalReason" class="form-label fw-semibold" style="font-size:.85rem;">Comments / Reason <span style="color:var(--ds-muted);font-weight:400;">(Optional)</span></label>
                            <textarea class="form-control" id="withdrawalReason" name="withdrawalReason" rows="2" placeholder="Enter any notes here..." style="font-size:.85rem;border-color:var(--ds-border);resize:none;"><?= old('withdrawalReason') ?></textarea>
                        </div>

                    </form>

                <?php endif; ?>

            </div>

            <div class="modal-footer px-4 py-3" style="background:#f8fafc;border-top:1px solid var(--ds-border);">
                <button type="button" class="btn btn-sm rounded-pill px-4 fw-semibold" style="background:#e2e8f0;color:var(--ds-text);border:none;" data-bs-dismiss="modal">Cancel</button>
                <?php if(!empty($availableIncomes)): ?>
                    <?php if ($wdBankOk): ?>
                    <button type="submit" form="withdrawalForm" class="btn btn-sm rounded-pill px-4 fw-semibold" id="submitBtn" disabled
                        style="background:var(--ds-blue);color:#fff;border:none;">Submit Request</button>
                    <?php else: ?>
                    <a href="<?= site_url('userbank') ?>" class="btn btn-sm rounded-pill px-4 fw-semibold" style="background:var(--ds-blue);color:#fff;border:none;">
                        <?= !$wdHasAny ? 'Add bank account' : 'View verification status' ?> &rsaquo;
                    </a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>

<script>
function validateForm() {
    var inputField  = document.getElementById('withdrawalAmount');
    var hiddenField = document.getElementById('amt');
    var errorMsg    = document.getElementById('error-message');
    var amt = parseFloat(inputField.value), max = parseFloat(hiddenField.value);
    errorMsg.classList.add('d-none');
    inputField.classList.remove('is-invalid');
    if (isNaN(amt) || amt === 0) {
        errorMsg.textContent = 'Please enter a valid withdrawal amount.';
        errorMsg.classList.remove('d-none'); inputField.classList.add('is-invalid'); return false;
    } else if (amt > max) {
        errorMsg.textContent = 'The entered value must be ≤ maximum allowed: ₹' + max;
        errorMsg.classList.remove('d-none'); inputField.value = max; return false;
    }
    return true;
}

if (document.getElementById('withdrawalAmount')) {
    document.getElementById('withdrawalAmount').addEventListener('input', function() {
        var e = document.getElementById('error-message');
        this.classList.remove('is-invalid');
        if (e) e.classList.add('d-none');
    });
}

function calculateTotal() {
    var total = 0;
    document.querySelectorAll('#withdrawalModal input[type="checkbox"]:checked').forEach(function(cb) {
        total += parseFloat(cb.value);
    });
    var amtInput = document.getElementById('withdrawalAmount');
    var submitBtn = document.getElementById('submitBtn');
    // The amount is shown whether or not a Submit button exists — when the
    // member has no verified bank account the button is replaced by a link to
    // fix that, and the total must still respond to their selections.
    if (amtInput) {
        amtInput.value = total > 0 ? total.toFixed(2) : '';
        if (submitBtn) submitBtn.disabled = total < 500;
        var warn = document.getElementById('minLimitWarning');
        if (total > 0 && total < 500) {
            if (!warn) amtInput.parentElement.insertAdjacentHTML('afterend',
                '<div id="minLimitWarning" style="font-size:.78rem;color:var(--ds-red);font-weight:700;margin-top:6px;">⚠ Minimum withdrawal amount is ₹500.</div>');
        } else {
            if (warn) warn.remove();
        }
    }
}

document.addEventListener('DOMContentLoaded', function() {
    var wModal = document.getElementById('withdrawalModal');
    if (wModal) {
        wModal.addEventListener('show.bs.modal', function() { calculateTotal(); });
        // Cancel / close starts the next request from a clean slate: nothing ticked, no amount, no note.
        wModal.addEventListener('hidden.bs.modal', function() {
            wModal.querySelectorAll('input[type="checkbox"]').forEach(function (cb) { cb.checked = false; });
            var reason = document.getElementById('withdrawalReason');
            if (reason) reason.value = '';
            var err = document.getElementById('error-message');
            if (err) err.classList.add('d-none');
            calculateTotal();
        });
    }
    // The dedicated Payments ledger links here with ?withdrawal=1. Reuse the
    // established, validated dashboard modal instead of routing to a separate
    // form page that may not be installed on this deployment.
    if (new URLSearchParams(window.location.search).get('withdrawal') === '1' && wModal) {
        new bootstrap.Modal(wModal).show();
    }
    <?php if(session()->getFlashdata('errors') || session()->getFlashdata('error')): ?>
        new bootstrap.Modal(document.getElementById('withdrawalModal')).show();
    <?php endif; ?>

    // Loader on Submit Request, and no double submit.
    const wForm = document.getElementById('withdrawalForm');
    if (wForm) {
        wForm.addEventListener('submit', function () {
            const btn = document.getElementById('submitBtn');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Submitting…';
            }
        });
    }

    <?php $wdDone = session()->getFlashdata('wd_submitted'); if (is_array($wdDone)): ?>
    // Confirmation after a successful request (the redirect lands here with the
    // withdrawal modal closed, so its inline success message was never seen).
    (function () {
        const amt = <?= json_encode('₹' . number_format((float) ($wdDone['amount'] ?? 0), 2)) ?>;
        const box = document.createElement('div');
        box.className = 'modal fade';
        box.tabIndex = -1;
        box.innerHTML =
            '<div class="modal-dialog modal-dialog-centered" style="max-width:420px;"><div class="modal-content border-0 rounded-4 text-center p-4">' +
            '<div style="width:64px;height:64px;border-radius:50%;background:#eff6ff;color:#1e40af;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;font-size:30px;">&#10003;</div>' +
            '<h5 class="fw-bold mb-2">Withdrawal request submitted</h5>' +
            '<p class="text-muted mb-1" style="font-size:.9rem;">Your request for <strong></strong> has been received.</p>' +
            '<p class="text-muted mb-3" style="font-size:.82rem;">Our team will review it shortly. You will be notified here at every step, and you can follow it under Withdrawals &rsaquo; Pending.</p>' +
            '<div class="d-flex gap-2 justify-content-center">' +
            '<a href="<?= site_url('withdrawals/pending') ?>" class="btn btn-sm rounded-pill px-3" style="background:#e2e8f0;">View request</a>' +
            '<button type="button" class="btn btn-sm btn-primary rounded-pill px-4" data-bs-dismiss="modal">OK</button>' +
            '</div></div></div>';
        box.querySelector('strong').textContent = amt;
        document.body.appendChild(box);
        new bootstrap.Modal(box).show();
    })();
    <?php endif; ?>
});
</script>

<script>
// "View all" popup: the cards themselves move into it while it is open (so their
// buttons keep working) and go back to their place on the page when it closes.
(function () {
    var modal = document.getElementById('upp-all-modal');
    if (!modal) return;
    var body = document.getElementById('upp-all-body');
    var items = [], marker = null, pending = null;
    // 5 cards per page; the pager only exists when there are more than 5.
    var PER = 5, pager = document.getElementById('upp-all-pager');
    function showPage(n) {
        if (!pager) return;
        var pages = Math.ceil(items.length / PER);
        n = Math.max(1, Math.min(n, pages));
        items.forEach(function (el, i) { el.classList.toggle('upp-off-page', Math.floor(i / PER) + 1 !== n); });
        var from = (n - 1) * PER + 1, to = Math.min(n * PER, items.length);
        pager.querySelector('.upp-pager-info').textContent = 'Showing ' + from + '–' + to + ' of ' + items.length;
        var html = '<button type="button" data-pg="' + (n - 1) + '"' + (n === 1 ? ' disabled' : '') + ' aria-label="Previous page">&lsaquo;</button>';
        for (var p = 1; p <= pages; p++) {
            html += '<button type="button" class="upp-pg-num' + (p === n ? ' is-active' : '') + '" data-pg="' + p + '"' + (p === n ? ' aria-current="page"' : '') + '>' + p + '</button>';
        }
        html += '<button type="button" data-pg="' + (n + 1) + '"' + (n === pages ? ' disabled' : '') + ' aria-label="Next page">&rsaquo;</button>';
        pager.querySelector('.upp-pager-btns').innerHTML = html;
        body.scrollTop = 0;
    }
    if (pager) pager.addEventListener('click', function (e) {
        var b = e.target.closest('button[data-pg]');
        if (b && !b.disabled) showPage(parseInt(b.getAttribute('data-pg'), 10));
    });
    modal.addEventListener('show.bs.modal', function () {
        items = Array.prototype.slice.call(document.querySelectorAll('.upp-item'));
        if (!items.length) return;
        marker = document.createComment('upp-items');
        items[0].parentNode.insertBefore(marker, items[0]);
        items.forEach(function (el) { body.appendChild(el); });
        showPage(1);
    });
    modal.addEventListener('hidden.bs.modal', function () {
        if (marker) {
            items.forEach(function (el) { el.classList.remove('upp-off-page'); marker.parentNode.insertBefore(el, marker); });
            marker.remove(); marker = null;
        }
        // A card button that opens its own popup (schedule, Pay with Income) runs after this one closes.
        if (pending) { var el = pending; pending = null; el.onclick.call(el); }
    });
    body.addEventListener('click', function (e) {
        var el = e.target.closest('[onclick]');
        if (!el || !body.contains(el)) return;
        e.preventDefault(); e.stopPropagation();
        pending = el;
        bootstrap.Modal.getInstance(modal).hide();
    }, true);
})();
</script>

<script>
// Keep the "Your Due Payments" cards honest: when an admin approves a payment
// (possibly in another window) the balance changes server-side, so poll a small
// fingerprint and reload once it differs from what this page was rendered with.
(function () {
    var current = <?= json_encode(\App\Controllers\DashboardController::liveSignature((int) session()->get('user_id'), $pendingPurchases ?? [])) ?>;
    var url = '<?= site_url('dashboard/duestate') ?>';
    var busy = false;
    function check() {
        if (busy || document.hidden) return;
        busy = true;
        fetch(url, { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } })
            .then(function (r) { return r.ok ? r.json() : null; })
            .then(function (j) { if (j && typeof j.sig === 'string' && j.sig !== current) { location.reload(); } })
            .catch(function () {})
            .finally(function () { busy = false; });
    }
    setInterval(check, 15000);
    document.addEventListener('visibilitychange', function () { if (!document.hidden) check(); });
    window.addEventListener('focus', check);
})();
</script>
