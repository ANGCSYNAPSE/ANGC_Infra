<?php
/* ─────────────────────────────────────────────────────────
   State Setup — preserved exactly from original
───────────────────────────────────────────────────────── */
// var_dump($user);exit();
$disabledForm = '';
$readonly     = '';
if (isset($user['verified']) && ($user['verified'] >= '1') && ($user['profile_upd'] >= '1')) {
    $disabledForm = 'disabled';
    $readonly     = 'readonly';
}
if (isset($user['verified']) && (($user['verified'] == '5') || ($user['profile_upd'] == '0'))) {
    $disabledForm = '';
    $readonly     = '';
}

$v               = $user['verified'] ?? '0';
$profileComplete = ($user['profile_upd'] ?? '0') == '1';
$isAdmin         = strtolower(esc(session()->get('role_name'))) == 'admin';
$isGstReg        = !empty($gstRecord);
$needsCompanyPan = $isGstReg && in_array($gstRecord['company_type'] ?? '', ['LLC','Private Limited','Public Limited']);
$isVerified      = in_array($v, ['3','4','6','7','8','9','10','11']);
$userIsGstReg    = (int)($user['is_gst_registered'] ?? 0); // 1 = user declared GST registered

$disable = ''; $require = 'required';
if ($isAdmin) { $disable = 'disabled'; $require = ''; }
?>
<?= view('layouts/header'); ?>
<link href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css') ?>" rel="stylesheet"/>
<link href="<?= base_url('assets/css/icons.min.css') ?>" rel="stylesheet"/>
<link href="<?= base_url('assets/libs/select2/css/select2.min.css') ?>" rel="stylesheet"/>
<link href="<?= base_url('assets/css/app.min.css') ?>" rel="stylesheet" id="app-default-stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Lora:wght@500;600&display=swap" rel="stylesheet"/>

<style>
/* ═══════════════════════════════════════════════════════════
   GSIPL USER PROFILE  ·  Modern Clean Redesign
   Design system: warm slate + vivid indigo accent
═══════════════════════════════════════════════════════════ */
:root {
    --ink:         #0f172a;
    --body:        #334155;
    --muted:       #64748b;
    --faint:       #94a3b8;
    --border:      #e2e8f0;
    --bg:          #f1f5f9;
    --surface:     #ffffff;

    --blue:        #4f46e5;
    --blue-lt:     #eef2ff;
    --blue-dk:     #3730a3;
    --blue-mid:    #6366f1;

    --green:       #059669;
    --green-lt:    #d1fae5;
    --amber:       #d97706;
    --amber-lt:    #fef3c7;
    --red:         #dc2626;
    --red-lt:      #fee2e2;
    --sky:         #0284c7;
    --sky-lt:      #e0f2fe;

    --r:           12px;
    --r-sm:        8px;
    --r-xs:        6px;
    --shadow:      0 1px 2px rgba(15,23,42,.05), 0 4px 12px rgba(15,23,42,.06);
    --shadow-md:   0 4px 6px rgba(15,23,42,.05), 0 10px 28px rgba(15,23,42,.09);
    --shadow-lg:   0 10px 40px rgba(15,23,42,.14);

    --font:        'Plus Jakarta Sans', sans-serif;
    --font-serif:  'Lora', serif;
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body { background: var(--bg) !important; font-family: var(--font) !important; color: var(--body); }

/* ──────────────────────────────────────────────────────────
   HERO HEADER  (avatar + name all inside the banner)
────────────────────────────────────────────────────────── */
.pf-hero {
    background: linear-gradient(135deg, #1e1b4b 0%, #312e81 40%, #4338ca 70%, #6366f1 100%);
    position: relative;
    overflow: hidden;
    padding: 36px 32px 28px;
}
/* subtle texture layers */
.pf-hero::before {
    content: '';
    position: absolute; inset: 0; pointer-events: none;
    background:
        radial-gradient(ellipse 55% 120% at 5% 60%, rgba(99,102,241,.30) 0%, transparent 65%),
        radial-gradient(ellipse 40% 70% at 90% 10%, rgba(165,180,252,.20) 0%, transparent 55%);
}
.pf-hero::after {
    content: '';
    position: absolute; inset: 0; pointer-events: none;
    background-image: repeating-linear-gradient(
        -45deg, transparent, transparent 30px,
        rgba(255,255,255,.012) 30px, rgba(255,255,255,.012) 60px
    );
}
/* inner row — sits above pseudo layers */
.pf-hero-inner {
    position: relative; z-index: 1;
    display: flex; align-items: center; gap: 22px;
    flex-wrap: wrap;
}
.pf-avatar-shell { position: relative; flex-shrink: 0; }
.pf-avatar {
    width: 90px; height: 90px;
    border-radius: 50%;
    border: 3px solid rgba(255,255,255,.85);
    object-fit: cover;
    display: block;
    background: rgba(255,255,255,.15);
    box-shadow: 0 4px 20px rgba(0,0,0,.35);
}
.pf-avatar-cam {
    position: absolute; bottom: 2px; right: 0;
    width: 26px; height: 26px;
    background: #f59e0b;
    border-radius: 50%; border: 2px solid #fff;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; color: #fff; font-size: 11px;
    transition: transform .2s, background .2s;
}
.pf-avatar-cam:hover { background: #d97706; transform: scale(1.12); }

.pf-identity { flex: 1; min-width: 0; }
.pf-name {
    font-family: var(--font-serif);
    font-size: 1.5rem; font-weight: 600;
    color: #fff; line-height: 1.2; margin: 0 0 4px;
}
.pf-sub { font-size: .82rem; color: rgba(255,255,255,.72); margin: 0 0 10px; }
.pf-chips { display: flex; flex-wrap: wrap; gap: 6px; }
.pf-chip {
    font-size: .68rem; font-weight: 700;
    letter-spacing: .3px; text-transform: uppercase;
    padding: 4px 12px; border-radius: 20px;
    display: inline-flex; align-items: center; gap: 4px;
    backdrop-filter: blur(4px);
}
.chip-verified { background: rgba(16,185,129,.25); color: #6ee7b7; border: 1px solid rgba(110,231,183,.3); }
.chip-pending  { background: rgba(245,158,11,.25);  color: #fcd34d; border: 1px solid rgba(252,211,77,.3); }
.chip-rejected { background: rgba(239,68,68,.25);   color: #fca5a5; border: 1px solid rgba(252,165,165,.3); }
.chip-default  { background: rgba(255,255,255,.12);  color: rgba(255,255,255,.85); border: 1px solid rgba(255,255,255,.2); }
.chip-gst      { background: rgba(56,189,248,.2);   color: #7dd3fc; border: 1px solid rgba(125,211,252,.3); }
.chip-broker   { background: rgba(192,132,252,.2);   color: #e9d5ff; border: 1px solid rgba(233,213,255,.3); }

.pf-header-actions { display: flex; align-items: center; gap: 10px; flex-shrink: 0; margin-left: auto; }

/* ──────────────────────────────────────────────────────────
   STATS STRIP
────────────────────────────────────────────────────────── */
.pf-stats {
    background: var(--surface);
    border-bottom: 1px solid var(--border);
    box-shadow: var(--shadow);
    display: flex;
    padding: 0 32px;
    gap: 0;
    flex-wrap: wrap;
}
.pf-stat {
    padding: 16px 36px 16px 0;
    display: flex; align-items: center; gap: 12px;
    border-right: 1px solid var(--border);
    margin-right: 36px;
}
.pf-stat:last-child { border-right: none; margin-right: 0; }
.pf-stat-icon {
    width: 36px; height: 36px;
    border-radius: var(--r-sm);
    background: var(--blue-lt);
    display: flex; align-items: center; justify-content: center;
    color: var(--blue); font-size: .9rem; flex-shrink: 0;
}
.pf-stat-val { font-size: 1rem; font-weight: 700; color: var(--ink); line-height: 1; }
.pf-stat-lbl { font-size: .63rem; color: var(--faint); text-transform: uppercase; letter-spacing: .5px; margin-top: 2px; }

/* ──────────────────────────────────────────────────────────
   TAB NAV
────────────────────────────────────────────────────────── */
.pf-tabs-wrap {
    background: var(--surface);
    border-bottom: 2px solid var(--border);
    position: sticky; top: 60px; z-index: 90;
    box-shadow: 0 2px 8px rgba(15,23,42,.05);
}
.pf-tabs {
    display: flex;
    padding: 0 28px;
    gap: 0;
    overflow-x: auto;
}
.pf-tab {
    padding: 14px 22px;
    font-size: .83rem; font-weight: 600;
    color: var(--muted);
    background: none; border: none; outline: none;
    border-bottom: 3px solid transparent;
    margin-bottom: -2px;
    cursor: pointer;
    display: flex; align-items: center; gap: 8px;
    white-space: nowrap;
    transition: color .15s, border-color .15s;
    font-family: var(--font);
}
.pf-tab:hover { color: var(--blue); }
.pf-tab.active { color: var(--blue); border-bottom-color: var(--blue); }
.pf-tab-badge {
    width: 7px; height: 7px;
    border-radius: 50%; background: var(--green);
    display: inline-block;
}

/* ──────────────────────────────────────────────────────────
   TAB PANELS
────────────────────────────────────────────────────────── */
.pf-panel { display: none; }
.pf-panel.active { display: block; animation: slideUp .25s ease both; }
@keyframes slideUp { from { opacity:0; transform:translateY(10px); } to { opacity:1; transform:none; } }
@keyframes ppSlideIn { from { opacity:0; transform:translateX(40px); } to { opacity:1; transform:translateX(0); } }
@keyframes ppFadeOut { to { opacity:0; transform:translateX(40px); } }

.pf-body {
    max-width: 1400px;
    margin: 0 auto;
    padding: 28px 28px 80px;
}

/* ──────────────────────────────────────────────────────────
   LAYOUT: sidebar + main
────────────────────────────────────────────────────────── */
.pf-grid { display: grid; grid-template-columns: 260px 1fr; gap: 20px; }
@media (max-width: 992px) { .pf-grid { grid-template-columns: 1fr; } }

/* ──────────────────────────────────────────────────────────
   CARDS
────────────────────────────────────────────────────────── */
.pf-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--r);
    box-shadow: var(--shadow);
    margin-bottom: 16px;
    overflow: hidden;
}
.pf-card-head {
    padding: 15px 18px 14px;
    border-bottom: 1px solid var(--border);
    display: flex; align-items: center; justify-content: space-between;
}
.pf-card-title {
    font-size: .75rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: .7px;
    color: var(--ink); margin: 0;
    display: flex; align-items: center; gap: 8px;
}
.pf-card-title .ct-icon {
    width: 24px; height: 24px;
    background: var(--blue-lt); color: var(--blue);
    border-radius: var(--r-xs);
    display: flex; align-items: center; justify-content: center;
    font-size: .8rem;
}
.pf-card-body { padding: 18px; }

/* ──────────────────────────────────────────────────────────
   INFO ROWS (sidebar)
────────────────────────────────────────────────────────── */
.info-row {
    display: flex; align-items: center; gap: 11px;
    padding: 9px 0;
    border-bottom: 1px solid var(--border);
}
.info-row:last-child { border-bottom: none; padding-bottom: 0; }
.info-icon {
    width: 30px; height: 30px; border-radius: var(--r-xs);
    background: var(--blue-lt); color: var(--blue);
    display: flex; align-items: center; justify-content: center;
    font-size: .8rem; flex-shrink: 0;
}
.info-lbl { font-size: .65rem; text-transform: uppercase; letter-spacing: .4px; color: var(--faint); }
.info-val { font-size: .84rem; font-weight: 600; color: var(--ink); word-break: break-all; }

/* ──────────────────────────────────────────────────────────
   JOURNEY STEPS
────────────────────────────────────────────────────────── */
.journey { display: flex; align-items: flex-start; gap: 0; }
.j-step { flex: 1; position: relative; text-align: center; }
.j-line {
    position: absolute; top: 13px; left: 50%; right: -50%;
    height: 2px; background: var(--border); z-index: 0;
}
.j-step:last-child .j-line { display: none; }
.j-dot {
    width: 26px; height: 26px; border-radius: 50%;
    background: var(--border); color: var(--faint);
    display: flex; align-items: center; justify-content: center;
    font-size: .68rem; font-weight: 700;
    margin: 0 auto 6px; position: relative; z-index: 1;
}
.j-step.done   .j-dot { background: var(--green); color: #fff; }
.j-step.done   .j-line { background: var(--green); }
.j-step.active .j-dot { background: var(--amber); color: #fff; box-shadow: 0 0 0 4px var(--amber-lt); }
.j-lbl { font-size: .62rem; font-weight: 600; color: var(--faint); text-transform: uppercase; letter-spacing: .4px; }
.j-step.done   .j-lbl { color: var(--green); }
.j-step.active .j-lbl { color: var(--amber); }

/* ──────────────────────────────────────────────────────────
   REFERRAL BOX
────────────────────────────────────────────────────────── */
.ref-box {
    background: linear-gradient(135deg, #1e1b4b, #4338ca);
    border-radius: var(--r-sm); padding: 14px 16px; color: #fff; text-align: center;
}
.ref-box-lbl  { font-size: .62rem; opacity: .7; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px; }
.ref-box-code { font-size: 1.25rem; font-weight: 800; letter-spacing: 6px; font-family: 'Courier New', monospace; }
.ref-box-url  { font-size: .65rem; opacity: .6; margin-top: 5px; word-break: break-all; }

/* ──────────────────────────────────────────────────────────
   ALERT BANNERS
────────────────────────────────────────────────────────── */
.pf-alert {
    border-radius: var(--r-sm); padding: 12px 16px;
    display: flex; gap: 11px; align-items: flex-start;
    font-size: .82rem; margin-bottom: 16px;
    line-height: 1.5;
}
.pf-alert-icon { font-size: 1rem; flex-shrink: 0; margin-top: 2px; }
.pf-alert strong { display: block; margin-bottom: 2px; }
.al-warn    { background: var(--amber-lt); border: 1px solid #fcd34d; color: #78350f; }
.al-danger  { background: var(--red-lt);   border: 1px solid #fca5a5; color: #7f1d1d; }
.al-info    { background: var(--green-lt); border: 1px solid #6ee7b7; color: #064e3b; }
.al-neutral { background: #f8fafc;         border: 1px solid var(--border); color: var(--body); }

/* ──────────────────────────────────────────────────────────
   SECTION LABEL (form dividers)
────────────────────────────────────────────────────────── */
.form-divider {
    font-size: .7rem; font-weight: 700; text-transform: uppercase;
    letter-spacing: .8px; color: var(--blue);
    display: flex; align-items: center; gap: 10px;
    margin-bottom: 14px; margin-top: 6px;
}
.form-divider::after { content: ''; flex: 1; height: 1px; background: var(--blue-lt); }

/* ──────────────────────────────────────────────────────────
   FORM FIELDS
────────────────────────────────────────────────────────── */
.fl { display: block; font-size: .7rem; font-weight: 600; color: var(--muted);
      text-transform: uppercase; letter-spacing: .4px; margin-bottom: 5px; }
.fi {
    width: 100%; padding: 9px 12px;
    border: 1.5px solid var(--border); border-radius: var(--r-sm);
    font-family: var(--font); font-size: .87rem; color: var(--ink);
    background: var(--surface); outline: none;
    transition: border-color .15s, box-shadow .15s;
}
.fi:focus        { border-color: var(--blue); box-shadow: 0 0 0 3px var(--blue-lt); }
.fi:disabled,
.fi[readonly]    { background: #f8fafc; color: var(--muted); cursor: default; }
.fi-select       { appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' viewBox='0 0 10 10'%3E%3Cpath fill='%2364748b' d='M5 7L0 2h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat; background-position: right 12px center; padding-right: 30px; }

/* ──────────────────────────────────────────────────────────
   DOCUMENT TILES (KYC tab)
────────────────────────────────────────────────────────── */
.doc-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 20px; }
@media(max-width:768px) { .doc-grid { grid-template-columns: 1fr 1fr; } }
@media(max-width:480px) { .doc-grid { grid-template-columns: 1fr; } }

.doc-tile {
    border: 1.5px solid var(--border); border-radius: var(--r);
    overflow: hidden; background: var(--surface);
    transition: border-color .2s, box-shadow .2s;
    display: flex; flex-direction: column;
}
.doc-tile:hover { border-color: var(--blue); box-shadow: var(--shadow-md); }

.doc-img-wrap {
    position: relative; cursor: pointer;
    background: #f1f5f9; overflow: hidden;
    height: 200px;
}
.doc-img-wrap:hover .doc-view-overlay { opacity: 1; }

.doc-img {
    width: 100%; height: 100%;
    object-fit: cover; display: block;
    transition: transform .3s;
}
.doc-img-wrap:hover .doc-img { transform: scale(1.04); }

.doc-view-overlay {
    position: absolute; inset: 0;
    background: rgba(15,23,42,.45);
    display: flex; align-items: center; justify-content: center;
    opacity: 0; transition: opacity .2s;
    pointer-events: none;
}
.doc-view-overlay span {
    background: rgba(255,255,255,.92); color: var(--blue);
    font-size: .72rem; font-weight: 800; letter-spacing: .4px;
    padding: 6px 16px; border-radius: 20px;
    display: flex; align-items: center; gap: 5px;
}

.doc-badge {
    position: absolute; top: 8px; right: 8px;
    font-size: .63rem; font-weight: 800; text-transform: uppercase;
    padding: 3px 8px; border-radius: 20px; letter-spacing: .3px;
    pointer-events: none;
}
.db-ok  { background: var(--green-lt); color: #065f46; }
.db-mis { background: var(--red-lt);   color: #991b1b; }

.doc-info { padding: 14px 14px 12px; flex: 1; display: flex; flex-direction: column; }
.doc-name { font-size: .73rem; font-weight: 700; text-transform: uppercase; letter-spacing: .4px; color: var(--ink); margin-bottom: 3px; }
.doc-num  { font-size: .75rem; color: var(--faint); font-family: 'Courier New', monospace; margin-bottom: 12px; min-height: 16px; flex: 1; }
.doc-actions { display: flex; gap: 7px; }
.doc-btn {
    flex: 1; padding: 7px 10px;
    background: var(--blue); color: #fff; border: none;
    border-radius: var(--r-xs); font-size: .72rem; font-weight: 700;
    cursor: pointer; font-family: var(--font);
    transition: background .2s, transform .1s;
    display: flex; align-items: center; justify-content: center; gap: 5px;
}
.doc-btn:hover { background: var(--blue-dk); transform: translateY(-1px); }
.doc-btn-view {
    flex: 1; padding: 7px 10px;
    background: var(--surface); color: var(--blue);
    border: 1.5px solid var(--blue);
    border-radius: var(--r-xs); font-size: .72rem; font-weight: 700;
    cursor: pointer; font-family: var(--font);
    transition: background .2s, color .2s, transform .1s;
    display: flex; align-items: center; justify-content: center; gap: 5px;
}
.doc-btn-view:hover { background: var(--blue-lt); transform: translateY(-1px); }
.doc-missing-placeholder {
    width: 100%; height: 100%;
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    color: var(--faint); gap: 8px;
}
.doc-missing-placeholder i { font-size: 2.2rem; opacity: .4; }
.doc-missing-placeholder span { font-size: .7rem; font-weight: 600; letter-spacing: .3px; text-transform: uppercase; opacity: .5; }

/* ── Lightbox ── */
.doc-lightbox {
    display: none;
    position: fixed; inset: 0; z-index: 9999;
    background: rgba(10,14,26,.88);
    align-items: center; justify-content: center;
    backdrop-filter: blur(4px);
}
.doc-lightbox.open { display: flex; }
.doc-lightbox-inner {
    position: relative; max-width: 90vw; max-height: 90vh;
    display: flex; flex-direction: column; align-items: center;
}
.doc-lightbox-inner img {
    max-width: 90vw; max-height: 82vh;
    object-fit: contain; border-radius: 8px;
    box-shadow: 0 20px 60px rgba(0,0,0,.6);
}
.doc-lightbox-label {
    margin-top: 14px; color: rgba(255,255,255,.75);
    font-size: .8rem; font-weight: 600; letter-spacing: .4px; text-transform: uppercase;
}
.doc-lightbox-close {
    position: absolute; top: -14px; right: -14px;
    width: 36px; height: 36px; border-radius: 50%;
    background: rgba(255,255,255,.15); border: 1.5px solid rgba(255,255,255,.3);
    color: #fff; font-size: 1rem; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    transition: background .2s, transform .2s;
}
.doc-lightbox-close:hover { background: rgba(255,255,255,.3); transform: scale(1.1); }

/* ──────────────────────────────────────────────────────────
   GST REGISTRATION TOGGLE
────────────────────────────────────────────────────────── */
.gst-toggle-group {
    display: flex; gap: 12px;
}
.gst-toggle-opt {
    display: flex; align-items: center; gap: 8px;
    padding: 10px 24px; border-radius: var(--r);
    border: 1.5px solid var(--border);
    cursor: pointer; font-size: .88rem; font-weight: 600;
    color: var(--muted); background: var(--surface);
    transition: border-color .15s, background .15s, color .15s, box-shadow .15s;
    user-select: none; position: relative;
}
.gst-toggle-opt input[type="radio"] {
    position: absolute; opacity: 0; width: 0; height: 0; pointer-events: none;
}
.gst-toggle-opt:hover { border-color: var(--blue); color: var(--blue); background: var(--blue-lt); }
.gst-toggle-opt.active-yes {
    border-color: #16a34a; background: #f0fdf4;
    color: #15803d; box-shadow: 0 0 0 3px rgba(22,163,74,.1);
}
.gst-toggle-opt.active-no {
    border-color: #9ca3af; background: #f3f4f6;
    color: #374151;
}
.gst-toggle-icon { font-size: 1rem; line-height: 1; }
.gst-toggle-icon.yes { color: #16a34a; }
.gst-toggle-icon.no  { color: #9ca3af; }
.gst-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 16px; }
.gst-field-lbl { font-size: .65rem; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; color: var(--faint); margin-bottom: 3px; }
.gst-field-val { font-size: .9rem; font-weight: 600; color: var(--ink); }
.gst-entity-pill {
    display: inline-flex; align-items: center; gap: 5px;
    background: var(--blue-lt); color: var(--blue-dk);
    border-radius: 20px; padding: 4px 12px;
    font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .3px;
}

/* ──────────────────────────────────────────────────────────
   BUTTONS
────────────────────────────────────────────────────────── */
.btn-primary-custom {
    background: var(--blue); color: #fff; border: none;
    border-radius: var(--r-sm); padding: 10px 22px;
    font-size: .84rem; font-weight: 700; cursor: pointer;
    font-family: var(--font); letter-spacing: .2px;
    display: inline-flex; align-items: center; gap: 7px;
    transition: background .2s, transform .15s, box-shadow .2s;
}
.btn-primary-custom:hover {
    background: var(--blue-dk);
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(79,70,229,.3);
}
.btn-outline-custom {
    background: transparent; color: var(--blue);
    border: 1.5px solid var(--blue); border-radius: var(--r-sm);
    padding: 9px 20px; font-size: .84rem; font-weight: 700;
    cursor: pointer; font-family: var(--font);
    display: inline-flex; align-items: center; gap: 7px;
    transition: all .2s;
}
.btn-outline-custom:hover { background: var(--blue); color: #fff; }
.btn-soft-danger {
    background: var(--red-lt); color: var(--red); border: none;
    border-radius: var(--r-sm); padding: 9px 18px;
    font-size: .84rem; font-weight: 700; cursor: pointer;
    font-family: var(--font);
    display: inline-flex; align-items: center; gap: 6px;
    transition: background .2s;
}
.btn-soft-danger:hover { background: #fca5a5; }
.btn-ghost-custom {
    background: transparent; color: var(--muted);
    border: 1.5px solid var(--border); border-radius: var(--r-sm);
    padding: 9px 18px; font-size: .84rem; font-weight: 600;
    cursor: pointer; font-family: var(--font);
    display: inline-flex; align-items: center; gap: 6px;
    transition: all .2s;
}
.btn-ghost-custom:hover { border-color: var(--muted); color: var(--ink); }

/* ──────────────────────────────────────────────────────────
   MODAL
────────────────────────────────────────────────────────── */
.modal-content { border-radius: var(--r) !important; overflow: hidden; border: none !important; box-shadow: var(--shadow-lg) !important; }
.modal-header-blue { background: linear-gradient(135deg, #1e1b4b, var(--blue)) !important; color: #fff !important; }

/* ──────────────────────────────────────────────────────────
   MISC UTILS
────────────────────────────────────────────────────────── */
/* ── KYC Field Validation Styles ── */
.fi-error {
    border-color: var(--red) !important;
    background: var(--red-lt) !important;
    box-shadow: 0 0 0 3px rgba(220,38,38,.12) !important;
}
.fi-success {
    border-color: var(--green) !important;
    box-shadow: 0 0 0 3px rgba(5,150,105,.10) !important;
}
.kyc-hint {
    font-size: .68rem;
    margin-top: 4px;
    display: flex;
    align-items: center;
    gap: 4px;
    min-height: 16px;
    transition: color .2s;
}
.kyc-hint.hint-error  { color: var(--red); }
.kyc-hint.hint-ok     { color: var(--green); }
.kyc-hint.hint-info   { color: var(--faint); }

.input_hidden { border:0;clip:rect(0 0 0 0);height:1px;margin:-1px;overflow:hidden;padding:0;position:absolute;width:1px; }
.current-img-preview { width:100%; height:110px; object-fit:contain; background:#f8fafc; border:1px solid var(--border); border-radius:var(--r-sm); padding:.2rem; margin-top:6px; }
.upload-circle {
    width: 88px; height: 88px; border-radius: 50%;
    background: var(--blue-lt); display: flex;
    align-items: center; justify-content: center;
    margin: 0 auto 12px; cursor: pointer;
    transition: background .2s, transform .2s;
}
.upload-circle:hover { background: #c7d2fe; transform: scale(1.06); }
.upload-circle i { font-size: 2rem; color: var(--blue); }
</style>

<script src="<?= base_url('assets/js/config.js?v=20261026') ?>"></script>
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

    <div class="content-page" style="padding: 0 !important;">
        <div class="content" style="padding: 0 !important; margin: 0 !important;">

            <!-- ════════════════════════ HERO HEADER ════════════════════════ -->
            <div class="pf-hero">
                <div class="pf-hero-inner">
                    <!-- Avatar -->
                    <div class="pf-avatar-shell">
                        <img class="pf-avatar"
                             src="<?= esc($user['picture'] ?? '') ?>"
                             alt="<?= esc($user['first_name']) ?>"
                             onerror="this.src='<?= base_url('assets/images/dummy-image-grey.jpg') ?>'">
                        <?php if ($disabledForm != 'disabled'): ?>
                        <div class="pf-avatar-cam"
                             data-bs-toggle="modal" data-bs-target="#picModalCenter"
                             data-bs-backdrop="static" data-bs-keyboard="false"
                             title="Change photo">
                            <i class="uil uil-camera"></i>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Name + chips -->
                    <div class="pf-identity">
                        <h1 class="pf-name"><?= esc($user['first_name']) ?> <?= esc($user['last_name']) ?></h1>
                        <div class="pf-sub"><?= esc($user['email']) ?> &nbsp;·&nbsp; <?= esc($user['mobile']) ?></div>
                        <div class="pf-chips">
                            <?php if ($isVerified): ?>
                                <span class="pf-chip chip-verified">✓ Verified</span>
                            <?php elseif ($v == '1'): ?>
                                <span class="pf-chip chip-pending">⏳ Under Review</span>
                            <?php elseif ($v == '5'): ?>
                                <span class="pf-chip chip-rejected">✗ Rejected</span>
                            <?php else: ?>
                                <span class="pf-chip chip-default">Unverified</span>
                            <?php endif; ?>
                            <span class="pf-chip chip-default">
                                <?= esc($rankname ?? 'User') ?>
                                <?php if (!is_null($rank_value ?? null)): ?>
                                    <span style="opacity:.7;margin-left:3px;"><?= number_format((float)$rank_value, 2) ?>%</span>
                                <?php endif; ?>
                            </span>
                            <?php if (!empty($user['broker_investor']) && $user['broker_investor'] != 'NA'): ?>
                                <span class="pf-chip chip-broker"><?= esc($user['broker_investor']) ?></span>
                            <?php endif; ?>
                            <?php if ($isGstReg): ?>
                                <span class="pf-chip chip-gst">GST Registered</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="pf-header-actions d-none d-lg-flex">
                        <?php if ($disabledForm == 'disabled'): ?>
                            <button class="btn-ghost-custom edit-user-btn" data-id="<?= $user['id'] ?>" style="border-color:rgba(255,255,255,.35);color:#fff;">
                                <i class="uil uil-user-edit"></i> Edit User
                            </button>
                        <?php endif; ?>
                        <?php if ($profileComplete && $v == '0'): ?>
                            <button class="btn-primary-custom submitVerify" style="background:#f59e0b;box-shadow:0 4px 14px rgba(245,158,11,.4);">
                                <i class="uil uil-check-circle"></i> Submit for Verification
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- ════════════════════════ STATS STRIP ════════════════════════ -->
            <div class="pf-stats">
                <div class="pf-stat">
                    <div class="pf-stat-icon"><i class="uil uil-rupee-sign"></i></div>
                    <div>
                        <div class="pf-stat-val">₹ <?= number_format($total_income ?? 0, 0) ?></div>
                        <div class="pf-stat-lbl">Total Income</div>
                    </div>
                </div>
                <div class="pf-stat">
                    <div class="pf-stat-icon"><i class="uil uil-users-alt"></i></div>
                    <div>
                        <div class="pf-stat-val"><?= number_format($user['total_team_size'] ?? 0) ?></div>
                        <div class="pf-stat-lbl">Team Members</div>
                    </div>
                </div>
                <div class="pf-stat">
                    <div class="pf-stat-icon"><i class="uil uil-home-alt"></i></div>
                    <div>
                        <div class="pf-stat-val"><?= number_format($user['sold_units'] ?? 0) ?></div>
                        <div class="pf-stat-lbl">Units Sold</div>
                    </div>
                </div>
                <div class="pf-stat">
                    <div class="pf-stat-icon"><i class="uil uil-calendar-alt"></i></div>
                    <div>
                        <div class="pf-stat-val"><?= date('M Y', strtotime($user['created_at'])) ?></div>
                        <div class="pf-stat-lbl">Member Since</div>
                    </div>
                </div>
            </div>

            <!-- ════════════════════════ TAB NAV ════════════════════════ -->
            <div class="pf-tabs-wrap">
                <div class="pf-tabs">
                    <button class="pf-tab active" onclick="pfTab('personal',this)">
                        <i class="uil uil-user-circle"></i> Personal Info
                    </button>
                    <button class="pf-tab" onclick="pfTab('kyc',this)">
                        <i class="uil uil-folder-upload"></i> KYC Documents
                    </button>
                    <?php if ($userIsGstReg): ?>
                    <button class="pf-tab" onclick="pfTab('gst',this)">
                        <i class="uil uil-receipt"></i> GST Registration
                        <?php if ($isGstReg): ?><span class="pf-tab-badge"></span><?php endif; ?>
                    </button>
                    <?php endif; ?>
                    <?php if ($isVerified): ?>
                    <?php
                    $addonCount = (new \App\Models\AddonUserModel())->where('main_user_id', $user['id'])->countAllResults();
                    ?>
                    <button class="pf-tab" onclick="pfTab('addon',this)" id="tab-addon">
                        <i class="uil uil-users-alt"></i> Add-on Members
                        <?php if ($addonCount > 0): ?>
                            <span style="background:var(--blue);color:#fff;font-size:.62rem;font-weight:800;padding:2px 7px;border-radius:20px;min-width:18px;text-align:center;"><?= $addonCount ?></span>
                        <?php endif; ?>
                    </button>
                    <?php endif; ?>
                    <button class="pf-tab" onclick="pfTab('ledger',this)" id="tab-ledger">
                        <i class="uil uil-book-open"></i> Payment &amp; Withdrawal Ledger
                        <?php
                            // Optional count badge — total of payments + withdrawals
                            $ledgerCount = is_array($ledger ?? null) ? count($ledger) : 0;
                            if ($ledgerCount > 0): ?>
                            <span style="background:var(--blue);color:#fff;font-size:.62rem;font-weight:800;padding:2px 7px;border-radius:20px;min-width:18px;text-align:center;"><?= $ledgerCount ?></span>
                        <?php endif; ?>
                    </button>
                </div>
            </div>

            <!-- ════════════════════════════════════════════════════════
                 PANEL 1 — PERSONAL INFO
            ════════════════════════════════════════════════════════ -->
            <div id="panel-personal" class="pf-panel active">
                <div class="pf-body">

                    <!-- Flash messages -->
                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="pf-alert al-info"><span class="pf-alert-icon">✅</span><div><?= session()->getFlashdata('success') ?></div></div>
                    <?php endif; ?>
                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="pf-alert al-danger"><span class="pf-alert-icon">❌</span><div><?= session()->getFlashdata('error') ?></div></div>
                    <?php endif; ?>
                    <?php if (session()->has('errors')): ?>
                        <div class="pf-alert al-danger"><span class="pf-alert-icon">⚠️</span><div><?= \Config\Services::validation()->listErrors() ?></div></div>
                    <?php endif; ?>

                    <?php if ($v == '1'): ?>
                        <div class="pf-alert al-neutral mb-0" style="margin-bottom:20px!important;">
                            <span class="pf-alert-icon">🔒</span>
                            <div><strong>Profile locked for review.</strong> Fields cannot be edited during verification.</div>
                        </div>
                    <?php elseif ($v == '5'): ?>
                        <div class="pf-alert al-danger" style="margin-bottom:20px!important;">
                            <span class="pf-alert-icon">⚠️</span>
                            <div><strong>Rejected:</strong> <?= esc($user['rejection_reason']) ?><br>Fix the highlighted issues and resubmit.</div>
                        </div>
                    <?php endif; ?>

                    <div class="pf-grid">

                        <!-- ── SIDEBAR ── -->
                        <div>

                            <!-- Status card -->
                            <div class="pf-card">
                                <div class="pf-card-head">
                                    <h4 class="pf-card-title"><span class="ct-icon"><i class="uil uil-shield-check"></i></span> Account Status</h4>
                                </div>
                                <div class="pf-card-body">
                                    <?php if ($v == '2'): ?>
                                        <div class="pf-alert al-warn" style="margin-bottom:14px;">
                                            <span class="pf-alert-icon">💳</span>
                                            <div><strong>First Payment Required</strong><br>
                                                <a href="<?= site_url('properties/purchase') ?>" style="color:var(--blue);font-weight:700;">Pay Now →</a>
                                            </div>
                                        </div>
                                    <?php elseif ($v == '5'): ?>
                                        <div class="pf-alert al-danger" style="margin-bottom:14px;">
                                            <span class="pf-alert-icon">❌</span>
                                            <div><strong>Profile Rejected</strong><br><?= esc($user['rejection_reason']) ?></div>
                                        </div>
                                    <?php elseif ($v == '1'): ?>
                                        <div class="pf-alert al-neutral" style="margin-bottom:14px;">
                                            <span class="pf-alert-icon">🔍</span>
                                            <div><strong>Under Verification</strong><br>Our team will review shortly.</div>
                                        </div>
                                    <?php elseif ($isVerified): ?>
                                        <div class="pf-alert al-info" style="margin-bottom:14px;">
                                            <span class="pf-alert-icon">✅</span>
                                            <div><strong>Verified &amp; Active</strong><br>Your account is fully active.</div>
                                        </div>
                                    <?php else: ?>
                                        <div class="pf-alert al-neutral" style="margin-bottom:14px;">
                                            <span class="pf-alert-icon">📋</span>
                                            <div><strong>Complete your profile</strong> to begin verification.</div>
                                        </div>
                                    <?php endif; ?>

                                    <div class="journey">
                                        <div class="j-step <?= $profileComplete ? 'done' : 'active' ?>">
                                            <div class="j-line"></div>
                                            <div class="j-dot"><?= $profileComplete ? '✓' : '1' ?></div>
                                            <div class="j-lbl">Profile</div>
                                        </div>
                                        <div class="j-step <?= $isVerified ? 'done' : ($profileComplete ? 'active' : '') ?>">
                                            <div class="j-line"></div>
                                            <div class="j-dot"><?= $isVerified ? '✓' : '2' ?></div>
                                            <div class="j-lbl">Verify</div>
                                        </div>
                                        <div class="j-step <?= $isVerified ? 'done' : '' ?>">
                                            <div class="j-line"></div>
                                            <div class="j-dot"><?= $isVerified ? '✓' : '3' ?></div>
                                            <div class="j-lbl">Active</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Quick Info -->
                            <div class="pf-card">
                                <div class="pf-card-head">
                                    <h4 class="pf-card-title"><span class="ct-icon"><i class="uil uil-info-circle"></i></span> Quick Info</h4>
                                </div>
                                <div class="pf-card-body" style="padding-top:8px; padding-bottom:8px;">
                                    <div class="info-row">
                                        <div class="info-icon"><i class="uil uil-envelope"></i></div>
                                        <div><div class="info-lbl">Email</div><div class="info-val" style="font-size:.78rem;"><?= esc($user['email']) ?></div></div>
                                    </div>
                                    <div class="info-row">
                                        <div class="info-icon"><i class="uil uil-phone"></i></div>
                                        <div><div class="info-lbl">Mobile</div><div class="info-val"><?= esc($user['mobile']) ?></div></div>
                                    </div>
                                    <div class="info-row">
                                        <div class="info-icon"><i class="uil uil-award"></i></div>
                                        <div><div class="info-lbl">Rank</div><div class="info-val"><?= esc($rankname ?? 'User') ?><?php if (!is_null($rank_value ?? null)): ?> <span style="color:var(--faint);font-size:.8em;"><?= number_format((float)$rank_value, 2) ?>%</span><?php endif; ?></div></div>
                                    </div>
                                    <div class="info-row">
                                        <div class="info-icon"><i class="uil uil-map-pin-alt"></i></div>
                                        <div><div class="info-lbl">Location</div><div class="info-val"><?= esc($user['city'] ?? '—') ?><?= !empty($user['state']) ? ', '.esc($user['state']) : '' ?></div></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Mobile actions -->
                            <div class="d-flex d-lg-none flex-wrap gap-2 mb-2">
                                <?php if ($disabledForm == 'disabled'): ?>
                                    <button class="btn-ghost-custom edit-user-btn" data-id="<?= $user['id'] ?>">
                                        <i class="uil uil-user-edit"></i> Edit User
                                    </button>
                                <?php endif; ?>
                                <?php if ($profileComplete && $v == '0'): ?>
                                    <button class="btn-primary-custom submitVerify">
                                        <i class="uil uil-check-circle"></i> Submit for Verification
                                    </button>
                                <?php endif; ?>
                            </div>

                        </div><!-- /sidebar -->

                        <!-- ── MAIN FORM ── -->
                        <div>
                            <form action="<?= site_url('profile/update') ?>" method="post" onsubmit="return validateProfileForm(event)">
                                <?= csrf_field() ?>
                                <input type="hidden" name="broker_investor" value="<?= esc($user['broker_investor'] ?? 'NA') ?>">
                                <fieldset style="border:none;padding:0;margin:0;" <?= $disabledForm ?>>

                                    <!-- Personal Details -->
                                    <div class="pf-card">
                                        <div class="pf-card-head">
                                            <h4 class="pf-card-title"><span class="ct-icon"><i class="uil uil-user"></i></span> Personal Details <span style="font-weight:400;text-transform:none;letter-spacing:0;color:var(--faint);font-size:.68rem;margin-left:4px;">(As per Aadhaar)</span></h4>
                                        </div>
                                        <div class="pf-card-body">
                                            <div class="row g-3">
                                                <div class="col-md-4">
                                                    <label class="fl">First Name *</label>
                                                    <input class="fi" type="text" name="first_name" required <?= $disable ?> <?= $readonly ?> placeholder="First Name" value="<?= esc($user['first_name'] ?? '') ?>">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="fl">Last Name *</label>
                                                    <input class="fi" type="text" name="last_name" required <?= $disable ?> <?= $readonly ?> placeholder="Last Name" value="<?= esc($user['last_name'] ?? '') ?>">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="fl">Date of Birth<?= $require ? ' *' : '' ?></label>
                                                    <input class="fi" type="date" id="date_birth" name="date_birth" <?= $require ?> <?= $disable ?> <?= $readonly ?> value="<?= esc($user['date_birth'] ?? '') ?>">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="fl">Email</label>
                                                    <input class="fi" type="email" name="email" readonly value="<?= esc($user['email'] ?? '') ?>">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="fl">Mobile</label>
                                                    <input class="fi" type="tel" name="mobile" readonly value="<?= esc($user['mobile'] ?? '') ?>" onkeypress="return isNumberKey(event)">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- KYC Numbers -->
                                    <div class="pf-card">
                                        <div class="pf-card-head">
                                            <h4 class="pf-card-title"><span class="ct-icon"><i class="uil uil-id-card"></i></span> KYC Details</h4>
                                        </div>
                                        <div class="pf-card-body">
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="fl">Aadhaar Number<?= $require ? ' *' : '' ?></label>
                                                    <input class="fi" type="text" id="aadhar" name="aadhar" <?= $require ?> <?= $disable ?>
                                                           <?= (isset($user['aadhar']) && $v != '5') ? 'readonly' : '' ?>
                                                           placeholder="12-digit Aadhaar" onkeypress="return isNumberKey(event)" maxlength="12"
                                                           value="<?= esc($user['aadhar'] ?? '') ?>"
                                                           oninput="validateAadhar(this,'aadharHint')"
                                                           onblur="validateAadhar(this,'aadharHint')">
                                                    <div id="aadharHint" class="kyc-hint hint-info"><i class="uil uil-info-circle"></i> Must be exactly 12 digits</div>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="fl">PAN Card Number<?= $require ? ' *' : '' ?></label>
                                                    <input class="fi" type="text" id="pancard" name="pancard" <?= $require ?> <?= $disable ?>
                                                           <?= (isset($user['pancard']) && $v != '5') ? 'readonly' : '' ?>
                                                           placeholder="e.g. ABCDE1234F" maxlength="10" style="text-transform:uppercase;"
                                                           value="<?= esc($user['pancard'] ?? '') ?>"
                                                           oninput="validatePan(this,'pancardHint')"
                                                           onblur="validatePan(this,'pancardHint')">
                                                    <div id="pancardHint" class="kyc-hint hint-info"><i class="uil uil-info-circle"></i> Format: AAAAA9999A (5 letters · 4 digits · 1 letter)</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Address -->
                                    <div class="pf-card">
                                        <div class="pf-card-head">
                                            <h4 class="pf-card-title"><span class="ct-icon"><i class="uil uil-map-pin-alt"></i></span> Address <span style="font-weight:400;text-transform:none;letter-spacing:0;color:var(--faint);font-size:.68rem;margin-left:4px;">(As per Aadhaar)</span></h4>
                                        </div>
                                        <div class="pf-card-body">
                                            <div class="row g-3">
                                                <div class="col-12">
                                                    <label class="fl">Street Address<?= $require ? ' *' : '' ?></label>
                                                    <input class="fi" type="text" name="address" <?= $require ?> <?= $disable ?> <?= $readonly ?> placeholder="Full address" value="<?= esc($user['address'] ?? '') ?>">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="fl">City<?= $require ? ' *' : '' ?></label>
                                                    <input class="fi" type="text" name="city" <?= $require ?> <?= $disable ?> <?= $readonly ?> placeholder="City" value="<?= esc($user['city'] ?? '') ?>">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="fl">State<?= $require ? ' *' : '' ?></label>
                                                    <select class="fi fi-select" name="state" <?= $require ?> <?= $disable ?>>
                                                        <option value="" disabled>Choose state…</option>
                                                        <?php
                                                        $states=['AP'=>'Andhra Pradesh','AR'=>'Arunachal Pradesh','AS'=>'Assam','BR'=>'Bihar','CT'=>'Chhattisgarh','GA'=>'Goa','GJ'=>'Gujarat','HR'=>'Haryana','HP'=>'Himachal Pradesh','JK'=>'Jammu & Kashmir','JH'=>'Jharkhand','KA'=>'Karnataka','KL'=>'Kerala','MP'=>'Madhya Pradesh','MH'=>'Maharashtra','MN'=>'Manipur','ML'=>'Meghalaya','MZ'=>'Mizoram','NL'=>'Nagaland','OR'=>'Odisha','PB'=>'Punjab','RJ'=>'Rajasthan','SK'=>'Sikkim','TN'=>'Tamil Nadu','TS'=>'Telangana','TR'=>'Tripura','UK'=>'Uttarakhand','UP'=>'Uttar Pradesh','WB'=>'West Bengal','AN'=>'Andaman & Nicobar','CH'=>'Chandigarh','DD'=>'Dadra & NH and D&D','DL'=>'Delhi','LD'=>'Lakshadweep','PY'=>'Puducherry','LA'=>'Ladakh'];
                                                        foreach ($states as $c => $n): ?>
                                                            <option value="<?=$c?>" <?=($user['state']??'')==$c?'selected':''?>><?=$n?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="fl">Pincode<?= $require ? ' *' : '' ?></label>
                                                    <input class="fi" type="text" name="pincode" <?= $require ?> <?= $disable ?> <?= $readonly ?> placeholder="6-digit" minlength="6" maxlength="6" value="<?= esc($user['pincode'] ?? '') ?>">
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="fl">Country</label>
                                                    <input class="fi" type="text" name="country" <?= $disable ?> <?= $readonly ?> value="<?= esc($user['country'] ?? 'IN') ?>">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </fieldset>

                                <!-- GST Registration Toggle -->
                                <div class="pf-card" style="margin-bottom:20px;">
                                    <div class="pf-card-head">
                                        <h4 class="pf-card-title"><span class="ct-icon"><i class="uil uil-receipt"></i></span> GST Registration</h4>
                                    </div>
                                    <div class="pf-card-body">
                                        <p style="font-size:.82rem;color:var(--faint);margin-bottom:14px;">
                                            <?php if ($disabledForm == 'disabled'): ?>
                                                GST registration status. Use <strong>Edit User</strong> to change.
                                            <?php else: ?>
                                                Are you registered under GST? Selecting <strong>Yes</strong> will unlock the <em>GST Registration</em> tab where you can add your GSTIN details.
                                            <?php endif; ?>
                                        </p>
                                        <div class="gst-toggle-group" <?= $disabledForm == 'disabled' ? 'style="pointer-events:none;opacity:.6;"' : '' ?>>
                                            <label class="gst-toggle-opt <?= $userIsGstReg == 0 ? 'active-no' : '' ?>" id="gstOptNo" <?= $disabledForm != 'disabled' ? 'onclick="selectGst(0)"' : '' ?>>
                                                <input type="radio" name="is_gst_registered" value="0" id="gstNo"
                                                    <?= $userIsGstReg == 0 ? 'checked' : '' ?>
                                                    <?= $disabledForm == 'disabled' ? 'disabled' : '' ?>>
                                                <span class="gst-toggle-icon no">✕</span>
                                                <span>No</span>
                                            </label>
                                            <label class="gst-toggle-opt <?= $userIsGstReg == 1 ? 'active-yes' : '' ?>" id="gstOptYes" <?= $disabledForm != 'disabled' ? 'onclick="selectGst(1)"' : '' ?>>
                                                <input type="radio" name="is_gst_registered" value="1" id="gstYes"
                                                    <?= $userIsGstReg == 1 ? 'checked' : '' ?>
                                                    <?= $disabledForm == 'disabled' ? 'disabled' : '' ?>>
                                                <span class="gst-toggle-icon yes">✓</span>
                                                <span>Yes</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <?php if ($disabledForm != 'disabled'): ?>
                                    <div class="d-flex flex-wrap gap-2">
                                        <button class="btn-primary-custom" type="submit">
                                            <i class="uil uil-save"></i> Save Profile
                                        </button>
                                    </div>
                                <?php endif; ?>
                            </form>
                        </div><!-- /main form -->

                    </div><!-- /pf-grid -->
                </div><!-- /pf-body -->
            </div><!-- /panel-personal -->


            <!-- ════════════════════════════════════════════════════════
                 PANEL 2 — KYC DOCUMENTS
            ════════════════════════════════════════════════════════ -->
            <div id="panel-kyc" class="pf-panel">
                <div class="pf-body">
                    <?php if ($disabledForm == 'disabled'): ?>
                        <div class="pf-alert al-neutral" style="margin-bottom:20px;">
                            <span class="pf-alert-icon">🔒</span>
                            <div>Document uploads are locked while your profile is verified or under review.</div>
                        </div>
                    <?php endif; ?>

                    <div class="doc-grid">

                        <!-- Aadhaar Front -->
                        <?php
                            $afImg = !empty($user['aadharfimage']) ? (substr(strtolower($user['aadharfimage']),0,4)=='http' ? $user['aadharfimage'] : base_url($user['aadharfimage'])) : '';
                        ?>
                        <div class="doc-tile">
                            <div class="doc-img-wrap" <?= $afImg ? 'onclick="openDocLightbox(\''.esc($afImg).'\',\'Aadhaar Front\')"' : '' ?>>
                                <?php if ($afImg): ?>
                                    <img class="doc-img" src="<?= esc($afImg) ?>" onerror="this.parentElement.innerHTML='<div class=\'doc-missing-placeholder\'><i class=\'uil uil-image-slash\'></i><span>Preview unavailable</span></div>'" alt="Aadhaar Front">
                                    <div class="doc-view-overlay"><span><i class="uil uil-expand-arrows-alt"></i> View Full</span></div>
                                <?php else: ?>
                                    <div class="doc-missing-placeholder"><i class="uil uil-file-times"></i><span>Not Uploaded</span></div>
                                <?php endif; ?>
                                <span class="doc-badge <?= $afImg ? 'db-ok' : 'db-mis' ?>">
                                    <?= $afImg ? '✓ Uploaded' : 'Missing' ?>
                                </span>
                            </div>
                            <div class="doc-info">
                                <div class="doc-name">Aadhaar Front</div>
                                <div class="doc-num"><?= esc($user['aadhar'] ?? '—') ?></div>
                                <div class="doc-actions">
                                    <?php if ($afImg): ?>
                                        <button class="doc-btn-view" onclick="openDocLightbox('<?= esc($afImg) ?>','Aadhaar Front')">
                                            <i class="uil uil-eye"></i> View
                                        </button>
                                    <?php endif; ?>
                                    <?php if ($disabledForm != 'disabled'): ?>
                                        <button class="doc-btn" data-bs-toggle="modal" data-bs-target="#aadharfModalCenter" data-bs-backdrop="static" data-bs-keyboard="false">
                                            <i class="uil uil-upload"></i> <?= $afImg ? 'Re-upload' : 'Upload' ?>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Aadhaar Back -->
                        <?php
                            $abImg = !empty($user['aadharbimage']) ? (substr(strtolower($user['aadharbimage']),0,4)=='http' ? $user['aadharbimage'] : base_url($user['aadharbimage'])) : '';
                        ?>
                        <div class="doc-tile">
                            <div class="doc-img-wrap" <?= $abImg ? 'onclick="openDocLightbox(\''.esc($abImg).'\',\'Aadhaar Back\')"' : '' ?>>
                                <?php if ($abImg): ?>
                                    <img class="doc-img" src="<?= esc($abImg) ?>" onerror="this.parentElement.innerHTML='<div class=\'doc-missing-placeholder\'><i class=\'uil uil-image-slash\'></i><span>Preview unavailable</span></div>'" alt="Aadhaar Back">
                                    <div class="doc-view-overlay"><span><i class="uil uil-expand-arrows-alt"></i> View Full</span></div>
                                <?php else: ?>
                                    <div class="doc-missing-placeholder"><i class="uil uil-file-times"></i><span>Not Uploaded</span></div>
                                <?php endif; ?>
                                <span class="doc-badge <?= $abImg ? 'db-ok' : 'db-mis' ?>">
                                    <?= $abImg ? '✓ Uploaded' : 'Missing' ?>
                                </span>
                            </div>
                            <div class="doc-info">
                                <div class="doc-name">Aadhaar Back</div>
                                <div class="doc-num">&nbsp;</div>
                                <div class="doc-actions">
                                    <?php if ($abImg): ?>
                                        <button class="doc-btn-view" onclick="openDocLightbox('<?= esc($abImg) ?>','Aadhaar Back')">
                                            <i class="uil uil-eye"></i> View
                                        </button>
                                    <?php endif; ?>
                                    <?php if ($disabledForm != 'disabled'): ?>
                                        <button class="doc-btn" data-bs-toggle="modal" data-bs-target="#aadharbModalCenter" data-bs-backdrop="static" data-bs-keyboard="false">
                                            <i class="uil uil-upload"></i> <?= $abImg ? 'Re-upload' : 'Upload' ?>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- PAN Card -->
                        <?php
                            $panImg = !empty($user['panimage']) ? (substr(strtolower($user['panimage']),0,4)=='http' ? $user['panimage'] : base_url($user['panimage'])) : '';
                        ?>
                        <div class="doc-tile">
                            <div class="doc-img-wrap" <?= $panImg ? 'onclick="openDocLightbox(\''.esc($panImg).'\',\'PAN Card\')"' : '' ?>>
                                <?php if ($panImg): ?>
                                    <img class="doc-img" src="<?= esc($panImg) ?>" onerror="this.parentElement.innerHTML='<div class=\'doc-missing-placeholder\'><i class=\'uil uil-image-slash\'></i><span>Preview unavailable</span></div>'" alt="PAN Card">
                                    <div class="doc-view-overlay"><span><i class="uil uil-expand-arrows-alt"></i> View Full</span></div>
                                <?php else: ?>
                                    <div class="doc-missing-placeholder"><i class="uil uil-file-times"></i><span>Not Uploaded</span></div>
                                <?php endif; ?>
                                <span class="doc-badge <?= $panImg ? 'db-ok' : 'db-mis' ?>">
                                    <?= $panImg ? '✓ Uploaded' : 'Missing' ?>
                                </span>
                            </div>
                            <div class="doc-info">
                                <div class="doc-name">PAN Card</div>
                                <div class="doc-num"><?= esc($user['pancard'] ?? '—') ?></div>
                                <div class="doc-actions">
                                    <?php if ($panImg): ?>
                                        <button class="doc-btn-view" onclick="openDocLightbox('<?= esc($panImg) ?>','PAN Card')">
                                            <i class="uil uil-eye"></i> View
                                        </button>
                                    <?php endif; ?>
                                    <?php if ($disabledForm != 'disabled'): ?>
                                        <button class="doc-btn" data-bs-toggle="modal" data-bs-target="#panModalCenter" data-bs-backdrop="static" data-bs-keyboard="false">
                                            <i class="uil uil-upload"></i> <?= $panImg ? 'Re-upload' : 'Upload' ?>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div><!-- /panel-kyc -->

            <!-- ── Document Lightbox ── -->
            <div class="doc-lightbox" id="docLightbox" onclick="closeDocLightbox(event)">
                <div class="doc-lightbox-inner">
                    <button class="doc-lightbox-close" onclick="closeDocLightbox(null)" title="Close">✕</button>
                    <img id="docLightboxImg" src="" alt="">
                    <div class="doc-lightbox-label" id="docLightboxLabel"></div>
                </div>
            </div>


            <!-- ════════════════════════════════════════════════════════
                 PANEL 3 — GST REGISTRATION
            ════════════════════════════════════════════════════════ -->
            <div id="panel-gst" class="pf-panel">
                <div class="pf-body">
                    <div style="max-width: 640px;">

                        <?php if (session()->getFlashdata('gst_errors')): ?>
                            <div class="pf-alert al-danger">
                                <span class="pf-alert-icon">⚠️</span>
                                <ul class="mb-0 ps-3">
                                    <?php foreach (session()->getFlashdata('gst_errors') as $err): ?>
                                        <li><?= esc($err) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <?php if ($isGstReg): ?>
                            <!-- View mode -->
                            <div class="pf-card">
                                <div class="pf-card-head">
                                    <h4 class="pf-card-title"><span class="ct-icon"><i class="uil uil-building"></i></span> Registered Entity</h4>
                                    <span class="pf-chip chip-verified" style="font-size:.65rem;">✓ Active</span>
                                </div>
                                <div class="pf-card-body">
                                    <div class="gst-grid">
                                        <div>
                                            <div class="gst-field-lbl">Entity Type</div>
                                            <span class="gst-entity-pill"><?= esc($gstRecord['company_type']) ?></span>
                                        </div>
                                        <div>
                                            <div class="gst-field-lbl">GSTIN</div>
                                            <div class="gst-field-val" style="font-family:'Courier New',monospace;letter-spacing:1px;"><?= esc($gstRecord['gst_number']) ?></div>
                                        </div>
                                        <?php if ($needsCompanyPan): ?>
                                            <div>
                                                <div class="gst-field-lbl">Company PAN</div>
                                                <div class="gst-field-val" style="font-family:'Courier New',monospace;"><?= esc($gstRecord['company_pan'] ?? '—') ?></div>
                                            </div>
                                            <div>
                                                <div class="gst-field-lbl">PAN Document</div>
                                                <?php if (!empty($gstRecord['company_pan_image'])): ?>
                                                    <?php $ext = strtolower(pathinfo($gstRecord['company_pan_image'], PATHINFO_EXTENSION)); ?>
                                                    <?php if ($ext === 'pdf'): ?>
                                                        <a href="<?= base_url($gstRecord['company_pan_image']) ?>" target="_blank" class="btn-outline-custom" style="padding:5px 12px;font-size:.75rem;">
                                                            <i class="uil uil-file-alt"></i> View PDF
                                                        </a>
                                                    <?php else: ?>
                                                        <a href="<?= base_url($gstRecord['company_pan_image']) ?>" target="_blank">
                                                            <img src="<?= base_url($gstRecord['company_pan_image']) ?>" style="height:50px;border-radius:6px;border:1px solid var(--border);" alt="">
                                                        </a>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <span style="font-size:.83rem;color:var(--faint);">Not uploaded</span>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($disabledForm != 'disabled'): ?>
                                        <div class="d-flex gap-2 pt-3" style="border-top:1px solid var(--border);">
                                            <button class="btn-outline-custom" onclick="toggleGstForm(true)">
                                                <i class="uil uil-edit"></i> Edit
                                            </button>
                                            <form method="POST" action="<?= base_url('profile/removegst') ?>"
                                                  onsubmit="return confirm('Remove your GST registration? This cannot be undone.')">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn-soft-danger">
                                                    <i class="uil uil-trash-alt"></i> Remove
                                                </button>
                                            </form>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- GST Form -->
                        <form id="gstForm" method="POST" action="<?= base_url('profile/savegst') ?>"
                              enctype="multipart/form-data" <?= $isGstReg ? 'style="display:none;"' : '' ?>>
                            <?= csrf_field() ?>
                            <div class="pf-card">
                                <div class="pf-card-head">
                                    <h4 class="pf-card-title"><span class="ct-icon"><i class="uil uil-invoice"></i></span> <?= $isGstReg ? 'Edit GST Details' : 'Add GST Registration' ?></h4>
                                </div>
                                <div class="pf-card-body">
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <label class="fl">Entity / Company Type *</label>
                                            <select name="company_type" id="gstCompanyType" class="fi fi-select" required onchange="toggleGstCompanyPanFields()">
                                                <option value="">— Select —</option>
                                                <?php foreach (['Proprietorship','LLC','Private Limited','Public Limited'] as $t): ?>
                                                    <option value="<?=$t?>" <?= old('company_type', $gstRecord['company_type'] ?? '') === $t ? 'selected' : '' ?>><?=$t?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <p style="font-size:.71rem;color:var(--faint);margin-top:5px;margin-bottom:0;">Proprietorship uses your personal PAN. LLC / Pvt Ltd / Public Ltd require a separate company PAN.</p>
                                        </div>
                                        <div class="col-12">
                                            <label class="fl">GSTIN (15 characters) *</label>
                                            <input class="fi" type="text" name="gst_number" maxlength="15" minlength="15" required
                                                   placeholder="e.g. 29ABCDE1234F1Z5" style="text-transform:uppercase;letter-spacing:1px;"
                                                   value="<?= esc(old('gst_number', $gstRecord['gst_number'] ?? '')) ?>">
                                        </div>
                                        <div id="gstCompanyPanField" style="display:none;" class="col-12">
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="fl">Company PAN *</label>
                                                    <input class="fi" type="text" name="company_pan" maxlength="10" minlength="10"
                                                           placeholder="e.g. AABCC1234D" style="text-transform:uppercase;"
                                                           value="<?= esc(old('company_pan', $gstRecord['company_pan'] ?? '')) ?>">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="fl">Company PAN Document *</label>
                                                    <input class="fi" type="file" name="company_pan_image" id="gstCompanyPanImage" accept=".jpg,.jpeg,.png,.pdf">
                                                    <p style="font-size:.68rem;color:var(--faint);margin-top:4px;margin-bottom:0;">JPG, PNG or PDF — max 2 MB</p>
                                                    <?php if (!empty($gstRecord['company_pan_image'])): ?>
                                                        <p style="font-size:.68rem;color:var(--green);margin-top:2px;margin-bottom:0;">✓ Document on file. Upload only to replace.</p>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-2 mt-4">
                                        <button type="submit" class="btn-primary-custom">
                                            <i class="uil uil-save"></i> Save GST Details
                                        </button>
                                        <?php if ($isGstReg): ?>
                                            <button type="button" class="btn-ghost-custom" onclick="toggleGstForm(false)">Cancel</button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </form>

                        <?php if (!$isGstReg): ?>
                            <p style="font-size:.77rem;color:var(--faint);margin-top:4px;">Only fill this if your commission payouts go to a GST-registered entity.</p>
                        <?php endif; ?>

                    </div>
                </div>
            </div><!-- /panel-gst -->

            <!-- ════════════════════════════════════════════════════════
                 PANEL 4 — ADDON / FAMILY MEMBERS (verified users only)
            ════════════════════════════════════════════════════════ -->
            <?php if ($isVerified): ?>
            <div id="panel-addon" class="pf-panel">
                <div class="pf-body">

                    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:20px;">
                        <div>
                            <h3 style="font-size:1rem;font-weight:700;color:var(--ink);margin:0 0 2px;">Add-on Members &amp; Associates</h3>
                            <p style="font-size:.78rem;color:var(--muted);margin:0;">People linked to your account. Each shares the same sponsor as you.</p>
                        </div>
                        <button onclick="openAddonAddModal()"
                                style="display:inline-flex;align-items:center;gap:7px;padding:9px 18px;
                                       background:linear-gradient(135deg,var(--blue),var(--blue-mid));color:#fff;
                                       border:none;border-radius:var(--r-sm);font-size:.82rem;font-weight:700;
                                       cursor:pointer;font-family:var(--font);box-shadow:0 2px 8px rgba(79,70,229,.3);
                                       transition:opacity .15s,transform .15s;"
                                onmouseenter="this.style.opacity='.88';this.style.transform='translateY(-1px)'"
                                onmouseleave="this.style.opacity='1';this.style.transform=''">
                            <i class="uil uil-user-plus" style="font-size:1rem;"></i> Add Family Member
                        </button>
                    </div>

                    <div id="addonListUser">
                        <!-- Loaded via JS -->
                        <div style="text-align:center;padding:50px 20px;">
                            <div class="spinner-border text-primary" style="width:1.8rem;height:1.8rem;" role="status"></div>
                            <p style="margin-top:10px;font-size:.82rem;color:var(--muted);">Loading…</p>
                        </div>
                    </div>

                </div>
            </div><!-- /panel-addon -->
            <?php endif; // $isVerified ?>

            <!-- ════════════════════════════════════════════════════════
                 PANEL — PAYMENT & WITHDRAWAL LEDGER
            ════════════════════════════════════════════════════════ -->
            <div id="panel-ledger" class="pf-panel">
                <div class="pf-body">
                    <?= view('profile/_ledger_tab', ['ledger' => $ledger ?? []]) ?>
                </div>
            </div><!-- /panel-ledger -->

        </div><!-- /content -->
        <?= view('layouts/footer.php') ?>
    </div><!-- /content-page -->
</div><!-- /#wrapper -->


<!-- ══════════════════════════════ MODALS ══════════════════════════════ -->

<!-- Profile Picture -->
<div class="modal fade" id="picModalCenter">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header modal-header-blue">
                <h5 class="modal-title text-white" style="font-family:var(--font);font-size:.95rem;font-weight:700;">
                    <i class="uil uil-camera me-2"></i>Change Profile Photo
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-5">
                <form name="form_pic_upload" action="<?= site_url('profile/picupload') ?>" enctype="multipart/form-data" method="post">
                    <?= csrf_field() ?>
                    <input type="file" name="picfile" id="picfile" class="input_hidden" onchange="form_pic_upload.submit()" accept="image/*">
                    <div class="upload-circle" onclick="document.getElementById('picfile').click()">
                        <i class="uil uil-image-upload"></i>
                    </div>
                    <p class="text-muted" style="font-size:.84rem;margin:0;">Click to select a photo</p>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Aadhaar Front -->
<div class="modal fade" id="aadharfModalCenter">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header modal-header-blue">
                <h5 class="modal-title text-white" style="font-family:var(--font);font-size:.95rem;font-weight:700;">
                    <i class="uil uil-image-upload me-2"></i>Upload Aadhaar Front
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-5">
                <form name="form_aadharf_upload" action="<?= site_url('profile/aadharfupload') ?>" enctype="multipart/form-data" method="post">
                    <?= csrf_field() ?>
                    <input type="file" name="aadharffile" id="aadharffile" class="input_hidden" onchange="form_aadharf_upload.submit()" accept="image/*">
                    <div class="upload-circle" onclick="document.getElementById('aadharffile').click()">
                        <i class="uil uil-image-upload"></i>
                    </div>
                    <p class="text-muted" style="font-size:.84rem;margin:0;">Click to select Aadhaar front image</p>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Aadhaar Back -->
<div class="modal fade" id="aadharbModalCenter">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header modal-header-blue">
                <h5 class="modal-title text-white" style="font-family:var(--font);font-size:.95rem;font-weight:700;">
                    <i class="uil uil-image-upload me-2"></i>Upload Aadhaar Back
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-5">
                <form name="form_aadharb_upload" action="<?= site_url('profile/aadharbupload') ?>" enctype="multipart/form-data" method="post">
                    <?= csrf_field() ?>
                    <input type="file" name="aadharbfile" id="aadharbfile" class="input_hidden" onchange="form_aadharb_upload.submit()" accept="image/*">
                    <div class="upload-circle" onclick="document.getElementById('aadharbfile').click()">
                        <i class="uil uil-image-upload"></i>
                    </div>
                    <p class="text-muted" style="font-size:.84rem;margin:0;">Click to select Aadhaar back image</p>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- PAN Card -->
<div class="modal fade" id="panModalCenter">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header modal-header-blue">
                <h5 class="modal-title text-white" style="font-family:var(--font);font-size:.95rem;font-weight:700;">
                    <i class="uil uil-image-upload me-2"></i>Upload PAN Card
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-5">
                <form name="form_pan_upload" action="<?= site_url('profile/panupload') ?>" enctype="multipart/form-data" method="post">
                    <?= csrf_field() ?>
                    <input type="file" name="panfile" id="panfile" class="input_hidden" onchange="form_pan_upload.submit()" accept="image/*">
                    <div class="upload-circle" onclick="document.getElementById('panfile').click()">
                        <i class="uil uil-image-upload"></i>
                    </div>
                    <p class="text-muted" style="font-size:.84rem;margin:0;">Click to select PAN card image</p>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Admin Edit Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header modal-header-blue">
                <h5 class="modal-title text-white" style="font-family:var(--font);font-size:.95rem;font-weight:700;">
                    <i class="uil uil-user-check me-2"></i>Admin — Edit User
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editUserForm" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="user_id" id="modal_user_id">
                    <input type="hidden" name="aadhar"  id="modal_aadhar">
                    <input type="hidden" name="pancard" id="modal_pancard">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="p-3 rounded" style="background:#f8fafc; border:1px solid var(--border);">
                                <div class="row g-2">
                                    <div class="col-md-4"><small class="text-muted d-block">Name</small><b id="text_name"></b></div>
                                    <div class="col-md-4"><small class="text-muted d-block">Email</small><b id="text_email" class="text-break"></b></div>
                                    <div class="col-md-4"><small class="text-muted d-block">Mobile</small><b id="text_mobile"></b></div>
                                    <div class="col-md-4"><small class="text-muted d-block">Aadhaar</small><b id="text_aadhar"></b></div>
                                    <div class="col-md-4"><small class="text-muted d-block">PAN</small><b id="text_pancard"></b></div>
                                    <div class="col-md-4"><small class="text-muted d-block">Ref Code</small><b id="text_ref_code"></b></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6"><label class="form-label">Status</label>
                            <select class="form-select" name="status" id="modal_status"><option value="active">Active</option><option value="inactive">Inactive</option></select></div>
                        <div class="col-md-6"><label class="form-label">Date of Birth</label><input type="date" class="form-control" name="date_birth" id="modal_date_birth"></div>
                        <div class="col-12"><label class="form-label">Address</label><input type="text" class="form-control" name="address" id="modal_address"></div>
                        <div class="col-md-6"><label class="form-label">City</label><input type="text" class="form-control" name="city" id="modal_city"></div>
                        <div class="col-md-6"><label class="form-label">State</label><input type="text" class="form-control" name="state" id="modal_state"></div>
                        <div class="col-md-6"><label class="form-label">Pincode</label><input type="number" class="form-control" name="pincode" id="modal_pincode"></div>
                        <div class="col-md-6"><label class="form-label">Country</label><input type="text" class="form-control" name="country" id="modal_country" value="IN"></div>
                        <div class="col-12">
                            <label class="form-label fw-bold">GST Registered?</label>
                            <div class="d-flex gap-3 mt-1">
                                <label class="gst-toggle-opt" id="modalGstOptNo" onclick="modalSelectGst(0)" style="padding:8px 20px;">
                                    <input type="radio" name="is_gst_registered" value="0" id="modalGstNo">
                                    <span class="gst-toggle-icon no">✕</span>
                                    <span>No</span>
                                </label>
                                <label class="gst-toggle-opt" id="modalGstOptYes" onclick="modalSelectGst(1)" style="padding:8px 20px;">
                                    <input type="radio" name="is_gst_registered" value="1" id="modalGstYes">
                                    <span class="gst-toggle-icon yes">✓</span>
                                    <span>Yes</span>
                                </label>
                            </div>
                        </div>
                        <div class="col-12"><p class="text-muted mb-2" style="font-size:.78rem;text-transform:uppercase;letter-spacing:.5px;font-weight:700;">Documents — leave blank to keep existing</p></div>
                        <div class="col-md-6"><label class="form-label">Profile Picture</label><input type="file" class="form-control" name="picture" accept="image/*"><img id="preview_picture" class="current-img-preview d-none" alt=""></div>
                        <div class="col-md-6"><label class="form-label">PAN Card Image</label><input type="file" class="form-control" name="panimage" accept="image/*"><img id="preview_panimage" class="current-img-preview d-none" alt=""></div>
                        <div class="col-md-6"><label class="form-label">Aadhaar Front</label><input type="file" class="form-control" name="aadharfimage" accept="image/*"><img id="preview_aadharfimage" class="current-img-preview d-none" alt=""></div>
                        <div class="col-md-6"><label class="form-label">Aadhaar Back</label><input type="file" class="form-control" name="aadharbimage" accept="image/*"><img id="preview_aadharbimage" class="current-img-preview d-none" alt=""></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn-primary-custom" id="saveUserBtn"><i class="uil uil-save"></i> Save Changes</button>
            </div>
        </div>
    </div>
</div>


<!-- ══════════════════════════════ SCRIPTS ══════════════════════════════ -->
<script src="<?= base_url('assets/js/vendor.min.js') ?>"></script>
<script src="<?= site_url('assets/libs/select2/js/select2.min.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= base_url('assets/js/app.js?v=20261026') ?>"></script>
<script>
"use strict";

/* ── Tabs ── */
function pfTab(name, btn) {
    document.querySelectorAll('.pf-panel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.pf-tab').forEach(b => b.classList.remove('active'));
    document.getElementById('panel-' + name).classList.add('active');
    btn.classList.add('active');
}

/* ── PAN uppercase + live validation ── */
const _pan = document.getElementById('pancard');
if (_pan) _pan.addEventListener('input', () => { _pan.value = _pan.value.toUpperCase(); validatePan(_pan, 'pancardHint'); });

/* ── Number only ── */
function isNumberKey(e) { const c = e.which || e.keyCode; return !(c > 31 && (c < 48 || c > 57)); }

/* ══════════════════════════════════════════════════════
   KYC FIELD VALIDATION — Aadhaar & PAN
══════════════════════════════════════════════════════ */

/**
 * Indian PAN Card format: AAAAA9999A
 *  [0-4]  5 uppercase letters
 *  [5]    4th letter encodes entity type (A-Z)
 *  [5-8]  4 digits
 *  [9]    1 uppercase letter (check character)
 * Regex: /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/
 */
function isValidPan(value) {
    return /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/.test(value.trim().toUpperCase());
}

/**
 * Aadhaar: exactly 12 digits, first digit non-zero (per UIDAI)
 */
function isValidAadhar(value) {
    return /^[2-9]{1}[0-9]{11}$/.test(value.trim());
}

function setHint(hintId, type, msg) {
    const el = document.getElementById(hintId);
    if (!el) return;
    el.className = 'kyc-hint hint-' + type;
    const icons = { ok: 'uil-check-circle', error: 'uil-times-circle', info: 'uil-info-circle' };
    el.innerHTML = `<i class="uil ${icons[type] || 'uil-info-circle'}"></i> ${msg}`;
}

function validateAadhar(input, hintId) {
    const val = input.value.trim();
    input.classList.remove('fi-error', 'fi-success');
    if (val === '') {
        setHint(hintId, 'info', 'Must be exactly 12 digits');
        return true; // let HTML5 required handle empty
    }
    if (!/^\d+$/.test(val)) {
        input.classList.add('fi-error');
        setHint(hintId, 'error', 'Only numeric digits are allowed');
        return false;
    }
    if (val.length < 12) {
        input.classList.add('fi-error');
        setHint(hintId, 'error', `${12 - val.length} more digit${12 - val.length > 1 ? 's' : ''} needed`);
        return false;
    }
    if (!isValidAadhar(val)) {
        input.classList.add('fi-error');
        setHint(hintId, 'error', 'Invalid Aadhaar — first digit cannot be 0 or 1');
        return false;
    }
    input.classList.add('fi-success');
    setHint(hintId, 'ok', 'Valid Aadhaar number');
    return true;
}

function validatePan(input, hintId) {
    const raw = input.value.trim();
    const val = raw.toUpperCase();
    input.value = val; // force uppercase
    input.classList.remove('fi-error', 'fi-success');
    if (val === '') {
        setHint(hintId, 'info', 'Format: AAAAA9999A (5 letters · 4 digits · 1 letter)');
        return true;
    }
    if (val.length < 10) {
        input.classList.add('fi-error');
        setHint(hintId, 'error', `${10 - val.length} more character${10 - val.length > 1 ? 's' : ''} needed`);
        return false;
    }
    if (!isValidPan(val)) {
        input.classList.add('fi-error');
        // Give a specific hint about which part is wrong
        if (!/^[A-Z]{5}/.test(val))        setHint(hintId, 'error', 'First 5 characters must be letters (A–Z)');
        else if (!/^[A-Z]{5}[0-9]{4}/.test(val)) setHint(hintId, 'error', 'Characters 6–9 must be digits (0–9)');
        else                                setHint(hintId, 'error', 'Last character must be a letter (A–Z)');
        return false;
    }
    input.classList.add('fi-success');
    setHint(hintId, 'ok', 'Valid PAN card number');
    return true;
}

/* ── Main profile form submit guard ── */
function validateProfileForm(e) {
    const aadharEl  = document.getElementById('aadhar');
    const pancardEl = document.getElementById('pancard');
    let valid = true;

    // Only validate if the fields are editable (not readonly/disabled)
    if (aadharEl && !aadharEl.readOnly && !aadharEl.disabled && aadharEl.value.trim() !== '') {
        if (!validateAadhar(aadharEl, 'aadharHint')) { valid = false; aadharEl.focus(); }
    }
    if (pancardEl && !pancardEl.readOnly && !pancardEl.disabled && pancardEl.value.trim() !== '') {
        if (!validatePan(pancardEl, 'pancardHint') && valid) { valid = false; pancardEl.focus(); }
    }

    if (!valid) {
        e.preventDefault();
        // Scroll to the first error field
        const firstErr = document.querySelector('.fi-error');
        if (firstErr) firstErr.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
    return valid;
} 

/* ── DOB max (18 yrs ago) ── */
document.addEventListener('DOMContentLoaded', () => {
    const dob = document.getElementById('date_birth');
    if (dob) {
        const d = new Date(); d.setFullYear(d.getFullYear() - 18);
        dob.max = d.toISOString().split('T')[0];
        dob.min = '1920-01-01';
    }
    toggleGstCompanyPanFields();
});

/* ── GST Registration Toggle ── */
function selectGst(val) {
    // Explicitly check the right radio (onclick fires before browser toggles it)
    document.getElementById('gstNo').checked  = (val === 0);
    document.getElementById('gstYes').checked = (val === 1);

    // Update visual state
    const optNo  = document.getElementById('gstOptNo');
    const optYes = document.getElementById('gstOptYes');
    optNo.classList.remove('active-no', 'active-yes');
    optYes.classList.remove('active-no', 'active-yes');
    if (val === 0) optNo.classList.add('active-no');
    else           optYes.classList.add('active-yes');

    // Show hint when Yes selected but GST tab not yet visible
    const gstTab = document.querySelector('.pf-tab[onclick*="gst"]');
    const tabs   = document.querySelector('.pf-tabs');
    let hint = document.getElementById('gst-tab-hint');
    if (val === 1 && !gstTab) {
        if (!hint) {
            hint = document.createElement('span');
            hint.id = 'gst-tab-hint';
            hint.style.cssText = 'font-size:.72rem;color:#16a34a;padding:0 10px;align-self:center;font-weight:600;white-space:nowrap;';
            hint.textContent = '✓ Save profile to unlock GST tab';
            if (tabs) tabs.appendChild(hint);
        }
    } else if (hint) {
        hint.remove();
    }
}

/* ── GST Modal Toggle ── */
function modalSelectGst(val) {
    document.getElementById('modalGstNo').checked  = (val === 0);
    document.getElementById('modalGstYes').checked = (val === 1);
    const optNo  = document.getElementById('modalGstOptNo');
    const optYes = document.getElementById('modalGstOptYes');
    if (!optNo || !optYes) return;
    optNo.classList.remove('active-no', 'active-yes');
    optYes.classList.remove('active-no', 'active-yes');
    if (val === 0) optNo.classList.add('active-no');
    else           optYes.classList.add('active-yes');
}

/* ── GST helpers ── */
function toggleGstForm(show) {
    document.getElementById('gstForm').style.display = show ? 'block' : 'none';
}
function toggleGstCompanyPanFields() {
    const el = document.getElementById('gstCompanyType'); if (!el) return;
    const need = ['LLC','Private Limited','Public Limited'].includes(el.value);
    const blk  = document.getElementById('gstCompanyPanField');
    if (blk)  blk.style.display = need ? 'block' : 'none';
    const pi = document.querySelector('[name="company_pan"]');
    const pf = document.getElementById('gstCompanyPanImage');
    if (pi) pi.required = need;
    if (pf) pf.required = need;
}

/* ── Submit Verification ── */
$(document).on('click', '.submitVerify', function() {
    const csrf = $('input[name^="csrf_"]').first();
    const data = { verified: '2' };
    if (csrf.length) data[csrf.attr('name')] = csrf.val();
    $.ajax({
        url: "<?= site_url('profile/userSubmitVerify') ?>", method: 'POST', data, dataType: 'json',
        success: () => Swal.fire({ icon:'success', title:'Submitted!', text:'Profile submitted for verification.', timer:2200, showConfirmButton:false }).then(() => location.reload()),
        error:   () => Swal.fire('Error', 'Could not submit. Please try again.', 'error')
    });
});

/* ── Admin Edit Modal ── */
$(document).ready(function() {
    const editModal = new bootstrap.Modal(document.getElementById('editUserModal'));

    $('#editUserForm input[type="file"]').on('change', function() {
        const f = this.files[0]; if (!f) return;
        const r = new FileReader(); const name = $(this).attr('name');
        r.onload = e => $('#preview_' + name).attr('src', e.target.result).removeClass('d-none');
        r.readAsDataURL(f);
    });

    $('.edit-user-btn').on('click', function() {
        const uid = $(this).data('id');
        Swal.fire({ title: 'Loading…', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
        $.ajax({
            url: "<?= site_url('users/getUser/') ?>" + uid, type: 'GET', dataType: 'json',
            success(res) {
                Swal.close();
                if (res.status === 'success') {
                    const u = res.data;
                    $('#modal_user_id').val(u.id);
                    $('#text_name').text((u.first_name||'')+' '+(u.last_name||''));
                    $('#text_email').text(u.email||'N/A');
                    $('#text_mobile').text(u.mobile||'N/A');
                    $('#text_aadhar').text(u.aadhar||'N/A');
                    $('#text_pancard').text(u.pancard||'N/A');
                    $('#text_ref_code').text(u.ref_code||'N/A');
                    $('#modal_aadhar').val(u.aadhar);
                    $('#modal_pancard').val(u.pancard);
                    $('#modal_status').val(u.status);
                    $('#modal_date_birth').val(u.date_birth);
                    $('#modal_address').val(u.address);
                    $('#modal_city').val(u.city);
                    $('#modal_state').val(u.state);
                    $('#modal_pincode').val(u.pincode);
                    $('#modal_country').val(u.country);
                    modalSelectGst(parseInt(u.is_gst_registered) === 1 ? 1 : 0);
                    const base = "<?= base_url() ?>";
                    ['picture','panimage','aadharfimage','aadharbimage'].forEach(f => {
                        if (u[f]) {
                            const src = u[f].startsWith('http') ? u[f] : base + u[f];
                            $('#preview_'+f).attr('src', src).removeClass('d-none');
                        } else { $('#preview_'+f).addClass('d-none'); }
                    });
                    $('#editUserForm input[type="file"]').val('');
                    editModal.show();
                } else { Swal.fire('Error', res.message, 'error'); }
            },
            error() { Swal.close(); Swal.fire('Error', 'Failed to load user data.', 'error'); }
        });
    });

    $('#saveUserBtn').on('click', function() {
        const miss = [];
        if ($('[name="picture"]').get(0).files.length===0 && $('#preview_picture').hasClass('d-none')) miss.push('Profile Picture');
        if ($('[name="panimage"]').get(0).files.length===0 && $('#preview_panimage').hasClass('d-none')) miss.push('PAN Card Image');
        if ($('[name="aadharfimage"]').get(0).files.length===0 && $('#preview_aadharfimage').hasClass('d-none')) miss.push('Aadhaar Front');
        if ($('[name="aadharbimage"]').get(0).files.length===0 && $('#preview_aadharbimage').hasClass('d-none')) miss.push('Aadhaar Back');
        if (miss.length) {
            Swal.fire({ icon:'warning', title:'Missing Documents', html:'Please upload:<br><b>'+miss.join('<br>')+'</b>' });
            return;
        }
        const btn = $(this), orig = btn.html();
        btn.html('<span class="spinner-border spinner-border-sm"></span> Saving…').prop('disabled', true);
        $.ajax({
            url: "<?= site_url('users/updateUser') ?>", type: 'POST',
            data: new FormData(document.getElementById('editUserForm')),
            processData: false, contentType: false, dataType: 'json',
            success(r) {
                btn.html(orig).prop('disabled', false);
                if (r.status === 'success') {
                    editModal.hide();
                    Swal.fire('Saved!', r.message, 'success').then(() => location.reload());
                } else { Swal.fire('Error', r.message, 'error'); }
            },
            error() { btn.html(orig).prop('disabled', false); Swal.fire('Error', 'Save failed.', 'error'); }
        });
    });
});

/* ── Document Lightbox ── */
function openDocLightbox(src, label) {
    const lb = document.getElementById('docLightbox');
    document.getElementById('docLightboxImg').src = src;
    document.getElementById('docLightboxLabel').textContent = label;
    lb.classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeDocLightbox(e) {
    if (e && e.target !== document.getElementById('docLightbox')) return;
    document.getElementById('docLightbox').classList.remove('open');
    document.getElementById('docLightboxImg').src = '';
    document.body.style.overflow = '';
}
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeDocLightbox(null);
});

/* ══════════════════════════════════════════════════════
   ADDON USERS — user-facing panel (profile/index.php)
══════════════════════════════════════════════════════ */
let addonUserLoaded = false;

function loadAddonUsersForProfile() {
    if (addonUserLoaded) return;
    addonUserLoaded = true;

    fetch('<?= site_url('profile/addon/foruser/' . $user['id']) ?>')
    .then(r => r.json())
    .then(res => {
        const wrap = document.getElementById('addonListUser');
        if (!res.data || res.data.length === 0) {
            wrap.innerHTML = `
                <div style="text-align:center;padding:60px 20px;background:#fff;border:1.5px dashed var(--border);border-radius:var(--r);">
                    <i class="uil uil-users-alt" style="font-size:3rem;color:var(--faint);opacity:.4;display:block;margin-bottom:12px;"></i>
                    <p style="font-size:.9rem;font-weight:700;color:var(--muted);margin-bottom:4px;">No family members added yet.</p>
                    <p style="font-size:.78rem;color:var(--faint);margin:0;">Contact your admin to add a family member or associate to your account.</p>
                </div>`;
            return;
        }

        const statusMap = {
            '0': { label:'Pending Review', style:'background:#fef3c7;color:#92400e;border:1px solid #fcd34d;' },
            '1': { label:'Approved',       style:'background:#d1fae5;color:#065f46;border:1px solid #6ee7b7;' },
            '5': { label:'Rejected',       style:'background:#fee2e2;color:#991b1b;border:1px solid #fca5a5;' },
        };

        let html = `<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px;">`;
        res.data.forEach(a => {
            const st  = statusMap[String(a.verified)] || statusMap['0'];
            const pic = a.picture ? '<?= base_url() ?>' + a.picture : '<?= base_url('assets/images/dummy-image-grey.jpg') ?>';
            html += `
            <div style="background:#fff;border:1px solid var(--border);border-radius:var(--r);overflow:hidden;box-shadow:var(--shadow);cursor:pointer;transition:box-shadow .2s,transform .15s;"
                 onmouseenter="this.style.boxShadow='var(--shadow-md)';this.style.transform='translateY(-2px)'"
                 onmouseleave="this.style.boxShadow='var(--shadow)';this.style.transform=''"
                 onclick="openAddonModal(${a.id})">
                <div style="display:flex;align-items:center;gap:14px;padding:16px 16px 14px;">
                    <img src="${adEsc(pic)}"
                         onerror="this.src='<?= base_url('assets/images/dummy-image-grey.jpg') ?>'"
                         style="width:54px;height:54px;border-radius:50%;object-fit:cover;border:2px solid var(--border);flex-shrink:0;">
                    <div style="flex:1;min-width:0;">
                        <div style="font-weight:700;font-size:.92rem;color:var(--ink);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                            ${adEsc(a.first_name + ' ' + a.last_name)}
                        </div>
                        <div style="font-size:.74rem;color:var(--muted);margin-top:2px;">${adEsc(a.email || '—')}</div>
                        <div style="font-size:.74rem;color:var(--muted);">${adEsc(a.mobile || '—')}</div>
                    </div>
                    <span style="font-size:.67rem;font-weight:700;padding:4px 10px;border-radius:20px;white-space:nowrap;${st.style}">${st.label}</span>
                </div>
                <div style="background:#f8fafc;border-top:1px solid var(--border);padding:10px 16px;display:flex;align-items:center;justify-content:space-between;">
                    <span style="font-size:.75rem;color:var(--muted);">
                        <i class="uil uil-link-alt" style="color:var(--blue);"></i>
                        <strong style="color:var(--ink);">${adEsc(a.relation)}</strong>
                        &nbsp;·&nbsp; ${adFormatDate(a.created_at)}
                    </span>
                    <span style="font-size:.73rem;color:var(--blue);font-weight:700;">View Details →</span>
                </div>
            </div>`;
        });
        html += '</div>';
        wrap.innerHTML = html;
    })
    .catch(() => {
        document.getElementById('addonListUser').innerHTML =
            '<div class="pf-alert al-danger"><span>❌</span><div>Failed to load. Please refresh the page.</div></div>';
    });
}

function adEsc(str) {
    if (!str) return '';
    return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}
function adFormatDate(dt) {
    if (!dt) return '—';
    return new Date(dt).toLocaleDateString('en-IN', { day:'2-digit', month:'short', year:'numeric' });
}

/* ── Open Addon Detail Modal ── */
function openAddonModal(id) {
    const modal = new bootstrap.Modal(document.getElementById('addonDetailModal'));
    const body  = document.getElementById('addonModalBody');
    body.innerHTML = `
        <div style="text-align:center;padding:40px 20px;">
            <div class="spinner-border text-primary" style="width:1.8rem;height:1.8rem;" role="status"></div>
            <p style="margin-top:10px;font-size:.82rem;color:#64748b;">Loading details…</p>
        </div>`;
    modal.show();

    fetch('<?= site_url('profile/addon/view/') ?>' + id + '?json=1')
    .then(r => r.json())
    .then(d => {
        if (!d || d.status === 'error') { body.innerHTML = '<div class="pf-alert al-danger"><span>❌</span><div>Could not load details.</div></div>'; return; }
        const a   = d.data;
        const pic = a.picture ? '<?= base_url() ?>' + a.picture : '<?= base_url('assets/images/dummy-image-grey.jpg') ?>';
        const statusMap = {
            '0': { label:'Pending Review', cls:'background:#fef3c7;color:#92400e;border:1px solid #fcd34d;' },
            '1': { label:'Approved',       cls:'background:#d1fae5;color:#065f46;border:1px solid #6ee7b7;' },
            '5': { label:'Rejected',       cls:'background:#fee2e2;color:#991b1b;border:1px solid #fca5a5;' },
        };
        const st = statusMap[String(a.verified)] || statusMap['0'];

        const docRow = (label, path) => {
            if (!path) return `<div style="padding:10px 0;border-bottom:1px solid #f1f5f9;">
                <span style="font-size:.68rem;text-transform:uppercase;letter-spacing:.4px;color:#94a3b8;">${label}</span>
                <div style="font-size:.82rem;color:#94a3b8;margin-top:3px;">Not uploaded</div></div>`;
            const base = '<?= base_url() ?>';
            const src  = path.startsWith('http') ? path : base + path;
            return `<div style="padding:10px 0;border-bottom:1px solid #f1f5f9;">
                <span style="font-size:.68rem;text-transform:uppercase;letter-spacing:.4px;color:#94a3b8;">${label}</span>
                <div style="margin-top:6px;">
                    <img src="${adEsc(src)}" onclick="this.requestFullscreen?this.requestFullscreen():window.open('${adEsc(src)}','_blank')"
                         style="height:72px;border-radius:6px;border:1px solid #e2e8f0;cursor:pointer;object-fit:cover;"
                         onerror="this.style.display='none'" title="Click to enlarge">
                </div></div>`;
        };

        const infoRow = (icon, label, val) =>
            `<div style="display:flex;align-items:center;gap:10px;padding:9px 0;border-bottom:1px solid #f1f5f9;">
                <div style="width:28px;height:28px;border-radius:6px;background:#eef2ff;color:#4f46e5;display:flex;align-items:center;justify-content:center;font-size:.8rem;flex-shrink:0;">
                    <i class="uil uil-${icon}"></i>
                </div>
                <div style="flex:1;min-width:0;">
                    <div style="font-size:.63rem;text-transform:uppercase;letter-spacing:.4px;color:#94a3b8;">${label}</div>
                    <div style="font-size:.84rem;font-weight:600;color:#0f172a;">${adEsc(val || '—')}</div>
                </div>
            </div>`;

        body.innerHTML = `
        <div style="display:flex;align-items:center;gap:16px;padding:20px 20px 16px;border-bottom:1px solid #e2e8f0;background:linear-gradient(135deg,#1e1b4b,#4338ca);border-radius:8px 8px 0 0;margin:-16px -16px 20px;">
            <img src="${adEsc(pic)}" onerror="this.src='<?= base_url('assets/images/dummy-image-grey.jpg') ?>'"
                 style="width:64px;height:64px;border-radius:50%;object-fit:cover;border:3px solid rgba(255,255,255,.7);flex-shrink:0;">
            <div style="flex:1;min-width:0;">
                <div style="font-size:1.05rem;font-weight:700;color:#fff;">${adEsc(a.first_name + ' ' + a.last_name)}</div>
                <div style="font-size:.78rem;color:rgba(255,255,255,.7);margin-top:3px;">${adEsc(a.relation)} &nbsp;·&nbsp; ${adEsc(a.email || '—')}</div>
            </div>
            <span style="font-size:.68rem;font-weight:700;padding:5px 12px;border-radius:20px;${st.cls};flex-shrink:0;">${st.label}</span>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0 24px;">
            <div>
                ${infoRow('phone','Mobile', a.mobile)}
                ${infoRow('calendar-alt','Date of Birth', adFormatDate(a.date_birth))}
                ${infoRow('mars','Gender', a.gender)}
                ${infoRow('envelope','Email', a.email)}
            </div>
            <div>
                ${infoRow('credit-card','Aadhaar', a.aadhar ? '••••' + a.aadhar.slice(-4) : '—')}
                ${infoRow('card-atm','PAN Card', a.pancard)}
                ${infoRow('map-pin-alt','City', (a.city || '') + (a.state ? ', ' + a.state : ''))}
                ${infoRow('map-marker','Pincode', a.pincode)}
            </div>
        </div>

        ${a.address ? `<div style="padding:9px 0;border-bottom:1px solid #f1f5f9;">
            <div style="font-size:.63rem;text-transform:uppercase;letter-spacing:.4px;color:#94a3b8;margin-bottom:4px;">Address</div>
            <div style="font-size:.84rem;color:#0f172a;">${adEsc(a.address)}</div>
        </div>` : ''}

        <div style="margin-top:16px;">
            <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#4f46e5;margin-bottom:10px;display:flex;align-items:center;gap:8px;">
                <i class="uil uil-file-alt"></i> KYC Documents
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:0 24px;">
                <div>
                    ${docRow('Profile Photo', a.picture)}
                    ${docRow('Aadhaar Front', a.aadharfimage)}
                </div>
                <div>
                    ${docRow('PAN Card', a.panimage)}
                    ${docRow('Aadhaar Back', a.aadharbimage)}
                </div>
            </div>
        </div>

        ${(a.verified == '5' && a.rejection_reason) ? `
        <div style="margin-top:16px;background:#fee2e2;border:1px solid #fca5a5;border-radius:8px;padding:12px 16px;">
            <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.4px;color:#991b1b;margin-bottom:4px;">Rejection Reason</div>
            <div style="font-size:.84rem;color:#7f1d1d;">${adEsc(a.rejection_reason)}</div>
        </div>` : ''}

        ${a.notes ? `<div style="margin-top:12px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:12px 16px;">
            <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.4px;color:#64748b;margin-bottom:4px;">Notes</div>
            <div style="font-size:.84rem;color:#334155;">${adEsc(a.notes)}</div>
        </div>` : ''}`;
    })
    .catch(() => {
        body.innerHTML = '<div class="pf-alert al-danger"><span>❌</span><div>Failed to load details. Please try again.</div></div>';
    });
}

// Hook pfTab to trigger lazy-load when addon tab is clicked
const _pfTabOrig = pfTab;
pfTab = function(name, btn) {
    _pfTabOrig(name, btn);
    if (name === 'addon') loadAddonUsersForProfile();
};

/* ══════════════════════════════════════════════════════
   ADDON ADD MODAL — JS
══════════════════════════════════════════════════════ */
function openAddonAddModal() {
    addonAddReset();
    const d = new Date(); d.setFullYear(d.getFullYear() - 18);
    const dobEl = document.getElementById('addonDob');
    if (dobEl) { dobEl.max = d.toISOString().split('T')[0]; dobEl.min = '1920-01-01'; }
    new bootstrap.Modal(document.getElementById('addonAddModal')).show();
}

function addonAddReset() {
    const form = document.getElementById('addonAddForm');
    if (!form) return;
    form.reset();
    // Clear relation pills
    form.querySelectorAll('.rel-pill').forEach(p => p.classList.remove('rel-active'));
    // Clear previews
    ['aadharfimage','aadharbimage','panimage','picture'].forEach(f => {
        const prev = document.getElementById('addonPrev_' + f);
        const inner = document.getElementById('addonZoneInner_' + f);
        if (prev)  { prev.style.display = 'none'; prev.src = ''; }
        if (inner) inner.style.display = 'flex';
    });
    // Hide errors
    const errDiv = document.getElementById('addonAddErrors');
    if (errDiv) { errDiv.style.display = 'none'; errDiv.innerHTML = ''; }
    document.getElementById('addonRelationErr').style.display = 'none';
}

function addonPreview(input, fieldName) {
    const file = input.files[0];
    if (!file) return;
    const prev  = document.getElementById('addonPrev_'      + fieldName);
    const inner = document.getElementById('addonZoneInner_' + fieldName);
    const reader = new FileReader();
    reader.onload = e => {
        prev.src           = e.target.result;
        prev.style.display = 'block';
        inner.style.display = 'none';
    };
    reader.readAsDataURL(file);
}

// PAN uppercase + live validation for addon form
document.addEventListener('DOMContentLoaded', function() {
    const p = document.getElementById('addonPancard');
    if (p) p.addEventListener('input', () => { p.value = p.value.toUpperCase(); validatePan(p, 'addonPancardHint'); });
    const a = document.getElementById('addonAadhar');
    if (a) a.addEventListener('input', () => validateAadhar(a, 'addonAadharHint'));
});

// Relation pill active style
(function() {
    const style = document.createElement('style');
    style.textContent = '.rel-pill.rel-active{background:var(--blue)!important;color:#fff!important;border-color:var(--blue)!important;}';
    document.head.appendChild(style);
})();

function addonAddSubmit() {
    const form    = document.getElementById('addonAddForm');
    const errDiv  = document.getElementById('addonAddErrors');
    const btn     = document.getElementById('addonAddSubmitBtn');
    const relErr  = document.getElementById('addonRelationErr');

    // Client-side: relation check
    const rel = form.querySelector('input[name="relation"]:checked');
    if (!rel) {
        relErr.style.display = 'block';
        form.querySelector('#addonRelationGrid').scrollIntoView({ behavior:'smooth', block:'nearest' });
        return;
    }
    relErr.style.display = 'none';

    // HTML5 validity
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }

    // KYC field validation
    const addonAadharEl  = document.getElementById('addonAadhar');
    const addonPancardEl = document.getElementById('addonPancard');
    const aadharOk  = addonAadharEl  ? validateAadhar(addonAadharEl,  'addonAadharHint')  : true;
    const pancardOk = addonPancardEl ? validatePan(addonPancardEl, 'addonPancardHint') : true;
    if (!aadharOk || !pancardOk) {
        const firstErr = form.querySelector('.fi-error');
        if (firstErr) firstErr.scrollIntoView({ behavior: 'smooth', block: 'center' });
        return;
    }

    // Submit via fetch (multipart)
    const origHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm" style="width:.9rem;height:.9rem;"></span> Submitting…';
    errDiv.style.display = 'none';

    const fd = new FormData(form);

    fetch('<?= site_url('profile/addon/store') ?>', { method: 'POST', body: fd })
    .then(r => {
        // Controller does a redirect on success — check final URL
        if (r.redirected && r.url) {
            // Success — hide modal, reload list, show toast
            bootstrap.Modal.getInstance(document.getElementById('addonAddModal'))?.hide();
            addonAddReset();
            // Force reload of the addon list
            addonUserLoaded = false;
            document.getElementById('addonListUser').innerHTML =
                '<div style="text-align:center;padding:40px 20px;"><div class="spinner-border text-primary" style="width:1.6rem;height:1.6rem;" role="status"></div><p style="margin-top:10px;font-size:.82rem;color:var(--muted);">Refreshing…</p></div>';
            loadAddonUsersForProfile();
            // Update count badge
            const tabBtn = document.getElementById('tab-addon');
            if (tabBtn) {
                let badge = tabBtn.querySelector('span[data-addon-badge]');
                if (!badge) {
                    badge = document.createElement('span');
                    badge.setAttribute('data-addon-badge', '1');
                    badge.style.cssText = 'background:var(--blue);color:#fff;font-size:.62rem;font-weight:800;padding:2px 7px;border-radius:20px;min-width:18px;text-align:center;';
                    tabBtn.appendChild(badge);
                }
                badge.textContent = (parseInt(badge.textContent || '0') + 1);
            }
            addonShowToast('success', 'Submitted!', 'Family member submitted for review.');
            return;
        }
        // Parse response text to check for validation errors
        return r.text();
    })
    .then(html => {
        if (!html) return;
        // Extract errors from response (CI4 flashes errors into the page)
        const parser  = new DOMParser();
        const doc     = parser.parseFromString(html, 'text/html');
        // Look for .pf-alert.al-danger or <li> items
        const alerts  = doc.querySelectorAll('.pf-alert.al-danger li, .pf-alert.al-danger div');
        const msgs    = [];
        alerts.forEach(el => { const t = el.textContent.trim(); if (t) msgs.push(t); });
        if (msgs.length) {
            errDiv.innerHTML = '<strong>Please fix the following:</strong><ul style="margin:6px 0 0 16px;padding:0;">' +
                msgs.map(m => `<li>${adEsc(m)}</li>`).join('') + '</ul>';
        } else {
            errDiv.innerHTML = 'Submission failed. Please check all fields and try again.';
        }
        errDiv.style.display = 'block';
        errDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    })
    .catch(() => {
        errDiv.innerHTML = 'Network error. Please check your connection and try again.';
        errDiv.style.display = 'block';
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = origHtml;
    });
}

function addonShowToast(type, title, message) {
    const icons = { success:'✅', error:'❌', info:'ℹ️' };
    const colors = { success:'#059669', error:'#dc2626', info:'#4f46e5' };
    const wrap = document.createElement('div');
    wrap.style.cssText = `position:fixed;top:20px;right:20px;z-index:9999;
        background:#fff;border-radius:10px;padding:14px 16px;min-width:280px;max-width:380px;
        box-shadow:0 8px 30px rgba(0,0,0,.15);display:flex;align-items:flex-start;gap:10px;
        border-left:4px solid ${colors[type]||colors.info};animation:ppSlideIn .25s ease;`;
    wrap.innerHTML = `<span style="font-size:1.1rem;flex-shrink:0;">${icons[type]||icons.info}</span>
        <div style="flex:1;"><div style="font-weight:700;font-size:.84rem;color:#0f172a;margin-bottom:2px;">${adEsc(title)}</div>
        <div style="font-size:.8rem;color:#475569;">${adEsc(message)}</div></div>
        <button onclick="this.parentElement.remove()" style="background:none;border:none;cursor:pointer;color:#94a3b8;font-size:1rem;padding:0;line-height:1;">✕</button>`;
    document.body.appendChild(wrap);
    setTimeout(() => { wrap.style.animation = 'ppFadeOut .3s ease forwards'; setTimeout(() => wrap.remove(), 300); }, 4500);
}
</script>
<!-- ══════ ADD FAMILY MEMBER MODAL ══════ -->
<div class="modal fade" id="addonAddModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable" style="max-width:780px;">
        <div class="modal-content" style="border-radius:14px;overflow:hidden;border:none;box-shadow:0 24px 60px rgba(10,14,26,.25);">

            <!-- Header -->
            <div class="modal-header modal-header-blue" style="padding:16px 22px;">
                <div style="display:flex;align-items:center;gap:10px;">
                    <div style="width:36px;height:36px;border-radius:50%;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="uil uil-user-plus" style="color:#fff;font-size:1.1rem;"></i>
                    </div>
                    <div>
                        <div style="font-size:.95rem;font-weight:700;color:#fff;line-height:1.2;">Add Family Member</div>
                        <div style="font-size:.72rem;color:rgba(255,255,255,.7);">Associate · Shares your sponsor</div>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal" onclick="addonAddReset()"></button>
            </div>

            <!-- Error Banner -->
            <div id="addonAddErrors" style="display:none;background:#fee2e2;border-bottom:1px solid #fca5a5;padding:10px 22px;font-size:.82rem;color:#991b1b;"></div>

            <!-- Body -->
            <div class="modal-body" style="padding:22px 22px 10px;">
                <form id="addonAddForm" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="main_user_id" value="<?= $user['id'] ?>">
                    <input type="hidden" name="from" value="profile">

                    <!-- ── RELATION ── -->
                    <div style="margin-bottom:22px;">
                        <div style="font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:var(--blue);display:flex;align-items:center;gap:8px;margin-bottom:12px;">
                            <i class="uil uil-link-alt"></i> Relationship *
                            <span style="flex:1;height:1px;background:var(--blue-lt);"></span>
                        </div>
                        <div id="addonRelationGrid" style="display:flex;flex-wrap:wrap;gap:8px;">
                            <?php
                            $relations = ['Spouse','Son','Daughter','Father','Mother','Brother','Sister','Grand Father','Grand Mother','Uncle','Aunt','Other'];
                            foreach ($relations as $rel):
                            ?>
                            <label style="cursor:pointer;">
                                <input type="radio" name="relation" value="<?= esc($rel) ?>" style="position:absolute;opacity:0;width:0;height:0;"
                                       onchange="this.closest('#addonRelationGrid').querySelectorAll('.rel-pill').forEach(p=>p.classList.remove('rel-active'));this.nextElementSibling.classList.add('rel-active')">
                                <span class="rel-pill" style="display:inline-block;padding:6px 14px;border-radius:20px;font-size:.78rem;font-weight:600;border:1.5px solid var(--border);color:var(--muted);background:#fff;transition:all .15s;user-select:none;"><?= esc($rel) ?></span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                        <div id="addonRelationErr" style="display:none;font-size:.72rem;color:var(--red);margin-top:6px;">Please select a relation.</div>
                    </div>

                    <!-- ── PERSONAL DETAILS ── -->
                    <div style="font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:var(--blue);display:flex;align-items:center;gap:8px;margin-bottom:12px;">
                        <i class="uil uil-user"></i> Personal Details
                        <span style="flex:1;height:1px;background:var(--blue-lt);"></span>
                    </div>
                    <div class="row g-3" style="margin-bottom:18px;">
                        <div class="col-md-4">
                            <label class="fl">First Name *</label>
                            <input class="fi" type="text" name="first_name" placeholder="First Name" required>
                        </div>
                        <div class="col-md-4">
                            <label class="fl">Last Name *</label>
                            <input class="fi" type="text" name="last_name" placeholder="Last Name" required>
                        </div>
                        <div class="col-md-4">
                            <label class="fl">Date of Birth</label>
                            <input class="fi" type="date" name="date_birth" id="addonDob">
                        </div>
                        <div class="col-md-4">
                            <label class="fl">Gender</label>
                            <select class="fi fi-select" name="gender">
                                <option value="">— Select —</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="fl">Email *</label>
                            <input class="fi" type="email" name="email" placeholder="email@example.com" required>
                        </div>
                        <div class="col-md-4">
                            <label class="fl">Mobile *</label>
                            <input class="fi" type="tel" name="mobile" placeholder="10-digit mobile" maxlength="15" onkeypress="return isNumberKey(event)" required>
                        </div>
                    </div>

                    <!-- ── KYC DETAILS ── -->
                    <div style="font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:var(--blue);display:flex;align-items:center;gap:8px;margin-bottom:12px;">
                        <i class="uil uil-id-card"></i> KYC Details
                        <span style="flex:1;height:1px;background:var(--blue-lt);"></span>
                    </div>
                    <div class="row g-3" style="margin-bottom:18px;">
                        <div class="col-md-6">
                            <label class="fl">Aadhaar Number *</label>
                            <input class="fi" type="text" name="aadhar" id="addonAadhar" placeholder="12-digit Aadhaar" maxlength="12" onkeypress="return isNumberKey(event)"
                                   oninput="validateAadhar(this,'addonAadharHint')"
                                   onblur="validateAadhar(this,'addonAadharHint')" required>
                            <div id="addonAadharHint" class="kyc-hint hint-info"><i class="uil uil-info-circle"></i> Must be exactly 12 digits</div>
                        </div>
                        <div class="col-md-6">
                            <label class="fl">PAN Card Number *</label>
                            <input class="fi" type="text" name="pancard" id="addonPancard" placeholder="e.g. ABCDE1234F" maxlength="10" style="text-transform:uppercase;"
                                   oninput="validatePan(this,'addonPancardHint')"
                                   onblur="validatePan(this,'addonPancardHint')" required>
                            <div id="addonPancardHint" class="kyc-hint hint-info"><i class="uil uil-info-circle"></i> Format: AAAAA9999A (5 letters · 4 digits · 1 letter)</div>
                        </div>
                    </div>

                    <!-- ── ADDRESS ── -->
                    <div style="font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:var(--blue);display:flex;align-items:center;gap:8px;margin-bottom:12px;">
                        <i class="uil uil-map-pin-alt"></i> Address
                        <span style="flex:1;height:1px;background:var(--blue-lt);"></span>
                    </div>
                    <div class="row g-3" style="margin-bottom:18px;">
                        <div class="col-12">
                            <label class="fl">Street Address *</label>
                            <input class="fi" type="text" name="address" placeholder="House / Flat, Street, Area" required>
                        </div>
                        <div class="col-md-4">
                            <label class="fl">City *</label>
                            <input class="fi" type="text" name="city" placeholder="City" required>
                        </div>
                        <div class="col-md-4">
                            <label class="fl">State *</label>
                            <select class="fi fi-select" name="state" required>
                                <option value="">— Select State —</option>
                                <?php foreach (['AN','AP','AR','AS','BR','CG','CH','DD','DL','DN','GA','GJ','HP','HR','JH','JK','KA','KL','LA','LD','MH','ML','MN','MP','MZ','NL','OD','PB','PY','RJ','SK','TG','TN','TR','UK','UP','WB'] as $sc): ?>
                                <option value="<?= $sc ?>"><?= $sc ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="fl">Pincode *</label>
                            <input class="fi" type="text" name="pincode" placeholder="6-digit pincode" maxlength="6" onkeypress="return isNumberKey(event)" required>
                        </div>
                        <input type="hidden" name="country" value="IN">
                    </div>

                    <!-- ── DOCUMENTS ── -->
                    <div style="font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:var(--blue);display:flex;align-items:center;gap:8px;margin-bottom:12px;">
                        <i class="uil uil-folder-upload"></i> KYC Documents <span style="font-weight:400;text-transform:none;letter-spacing:0;color:var(--faint);font-size:.68rem;">(JPG / PNG / WEBP, max 2 MB each)</span>
                        <span style="flex:1;height:1px;background:var(--blue-lt);"></span>
                    </div>
                    <div class="row g-3" style="margin-bottom:18px;">
                        <?php
                        $docFields = [
                            ['aadharfimage', 'Aadhaar Front *', 'uil-id-card', true],
                            ['aadharbimage', 'Aadhaar Back *',  'uil-id-card', true],
                            ['panimage',     'PAN Card *',      'uil-card-atm', true],
                            ['picture',      'Profile Photo',   'uil-user-circle', false],
                        ];
                        foreach ($docFields as [$fname, $flabel, $ficon, $freq]):
                        ?>
                        <div class="col-md-6 col-lg-3">
                            <label class="fl"><?= $flabel ?></label>
                            <label for="addon_<?= $fname ?>" id="addonZone_<?= $fname ?>"
                                   style="display:flex;flex-direction:column;align-items:center;justify-content:center;
                                          gap:6px;height:110px;border:1.5px dashed var(--border);border-radius:var(--r-sm);
                                          background:#f8fafc;cursor:pointer;transition:border-color .15s,background .15s;overflow:hidden;position:relative;"
                                   onmouseenter="this.style.borderColor='var(--blue)';this.style.background='var(--blue-lt)'"
                                   onmouseleave="this.style.borderColor='var(--border)';this.style.background='#f8fafc'">
                                <img id="addonPrev_<?= $fname ?>" src="" alt=""
                                     style="display:none;position:absolute;inset:0;width:100%;height:100%;object-fit:cover;border-radius:calc(var(--r-sm) - 1px);">
                                <div id="addonZoneInner_<?= $fname ?>" style="display:flex;flex-direction:column;align-items:center;gap:5px;pointer-events:none;">
                                    <i class="uil <?= $ficon ?>" style="font-size:1.6rem;color:var(--faint);"></i>
                                    <span style="font-size:.7rem;color:var(--faint);font-weight:600;">Click to upload</span>
                                </div>
                            </label>
                            <input type="file" id="addon_<?= $fname ?>" name="<?= $fname ?>"
                                   accept="image/jpeg,image/png,image/webp" style="display:none;"
                                   <?= $freq ? 'required' : '' ?>
                                   onchange="addonPreview(this,'<?= $fname ?>')">
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- ── NOTES ── -->
                    <div class="row g-3" style="margin-bottom:6px;">
                        <div class="col-12">
                            <label class="fl">Notes <span style="font-weight:400;text-transform:none;letter-spacing:0;color:var(--faint);">(optional)</span></label>
                            <textarea class="fi" name="notes" rows="2" placeholder="Any additional notes…" style="resize:vertical;"></textarea>
                        </div>
                    </div>

                </form>
            </div>

            <!-- Footer -->
            <div class="modal-footer" style="border-top:1px solid var(--border);padding:14px 22px;gap:10px;">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" onclick="addonAddReset()">Cancel</button>
                <button type="button" id="addonAddSubmitBtn" onclick="addonAddSubmit()"
                        style="padding:8px 22px;background:linear-gradient(135deg,var(--blue),var(--blue-mid));color:#fff;
                               border:none;border-radius:var(--r-sm);font-size:.83rem;font-weight:700;cursor:pointer;
                               font-family:var(--font);display:inline-flex;align-items:center;gap:7px;">
                    <i class="uil uil-check-circle"></i> Submit for Review
                </button>
            </div>

        </div>
    </div>
</div>

<!-- Addon User Detail Modal -->
<div class="modal fade" id="addonDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" style="max-width:680px;">
        <div class="modal-content" style="border-radius:12px;overflow:hidden;border:none;box-shadow:0 24px 60px rgba(10,14,26,.25);">
            <div class="modal-header" style="border-bottom:1px solid #e2e8f0;padding:14px 20px;">
                <h5 class="modal-title" style="font-size:.9rem;font-weight:700;color:#0f172a;display:flex;align-items:center;gap:8px;">
                    <i class="uil uil-user-circle" style="color:#4f46e5;font-size:1.1rem;"></i> Family Member Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="addonModalBody" style="padding:16px 20px 20px;">
                <!-- Filled dynamically -->
            </div>
        </div>
    </div>
</div>

</body>
</html>