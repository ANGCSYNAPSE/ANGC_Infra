<?php
/* ─────────────────────────────────────────────────────────
   State Setup — admin view of another user's profile
───────────────────────────────────────────────────────── */
$v               = $user['verified'] ?? '0';
$profileComplete = ($user['profile_upd'] ?? '0') == '1';
$isGstReg        = !empty($gstRecord);
$needsCompanyPan = $isGstReg && in_array($gstRecord['company_type'] ?? '', ['LLC','Private Limited','Public Limited']);
$isVerified      = in_array($v, ['3','4','6','7','8','9','10','11']);
$userIsGstReg    = (int)($user['is_gst_registered'] ?? 0);

$hideAdminTab      = service('request')->getGet('from') === 'pp';
$backUrl           = service('request')->getServer('HTTP_REFERER') ?: site_url('users/list');
// Only verified=4 (Admin), 8 (Accounts), 9 (Verifier), 10 (Accounts B) can see Admin Actions + Account Ledger
$sessionVerified   = (string)(session()->get('verified') ?? '0');
$canSeeAdminTabs   = in_array($sessionVerified, ['4', '8', '9', '10']);

$verifiedLabel = match((string)$v) {
    '0'  => ['Unverified',   'chip-default'],
    '1'  => ['Under Review', 'chip-pending'],
    '2'  => ['Awaiting Payment','chip-pending'],
    '3'  => ['Verified',     'chip-verified'],
    '4'  => ['Admin',        'chip-verified'],
    '5'  => ['Rejected',     'chip-rejected'],
    '6'  => ['Pending KYC',  'chip-pending'],
    '7'  => ['Company User', 'chip-verified'],
    '8'  => ['Accounts',     'chip-verified'],
    '9'  => ['Verifier',     'chip-verified'],
    '10' => ['Accounts B',   'chip-verified'],
    '11' => ['Active',       'chip-verified'],
    default => ['Unknown',   'chip-default'],
};
?>
<?= view('layouts/header'); ?>
<link href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css') ?>" rel="stylesheet"/>
<link href="<?= base_url('assets/css/icons.min.css') ?>" rel="stylesheet"/>
<link href="<?= base_url('assets/libs/select2/css/select2.min.css') ?>" rel="stylesheet"/>
<link href="<?= base_url('assets/css/app.min.css') ?>" rel="stylesheet" id="app-default-stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Lora:wght@500;600&display=swap" rel="stylesheet"/>

<style>
/* ═══════════════════════════════════════════════════════════
   GSIPL VIEW USER  ·  Matches profile/index.php design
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

/* ── HERO ── */
.pf-hero {
    background: linear-gradient(135deg, #1e1b4b 0%, #312e81 40%, #4338ca 70%, #6366f1 100%);
    position: relative; overflow: hidden;
    padding: 36px 32px 28px;
}
.pf-hero::before {
    content: ''; position: absolute; inset: 0; pointer-events: none;
    background:
        radial-gradient(ellipse 55% 120% at 5% 60%, rgba(99,102,241,.30) 0%, transparent 65%),
        radial-gradient(ellipse 40% 70% at 90% 10%, rgba(165,180,252,.20) 0%, transparent 55%);
}
.pf-hero::after {
    content: ''; position: absolute; inset: 0; pointer-events: none;
    background-image: repeating-linear-gradient(
        -45deg, transparent, transparent 30px,
        rgba(255,255,255,.012) 30px, rgba(255,255,255,.012) 60px
    );
}
.pf-hero-inner {
    position: relative; z-index: 1;
    display: flex; align-items: center; gap: 22px; flex-wrap: wrap;
}
.pf-avatar-shell { position: relative; flex-shrink: 0; }
.pf-avatar {
    width: 90px; height: 90px; border-radius: 50%;
    border: 3px solid rgba(255,255,255,.85);
    object-fit: cover; display: block;
    background: rgba(255,255,255,.15);
    box-shadow: 0 4px 20px rgba(0,0,0,.35);
}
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

/* ── STATS STRIP ── */
.pf-stats {
    background: var(--surface);
    border-bottom: 1px solid var(--border);
    box-shadow: var(--shadow);
    display: flex; padding: 0 32px; gap: 0; flex-wrap: wrap;
}
.pf-stat {
    padding: 16px 36px 16px 0;
    display: flex; align-items: center; gap: 12px;
    border-right: 1px solid var(--border); margin-right: 36px;
}
.pf-stat:last-child { border-right: none; margin-right: 0; }
.pf-stat-icon {
    width: 36px; height: 36px; border-radius: var(--r-sm);
    background: var(--blue-lt);
    display: flex; align-items: center; justify-content: center;
    color: var(--blue); font-size: .9rem; flex-shrink: 0;
}
.pf-stat-val { font-size: 1rem; font-weight: 700; color: var(--ink); line-height: 1; }
.pf-stat-lbl { font-size: .63rem; color: var(--faint); text-transform: uppercase; letter-spacing: .5px; margin-top: 2px; }

/* ── TAB NAV ── */
.pf-tabs-wrap {
    background: var(--surface);
    border-bottom: 2px solid var(--border);
    position: sticky; top: 60px; z-index: 90;
    box-shadow: 0 2px 8px rgba(15,23,42,.05);
}
.pf-tabs { display: flex; padding: 0 28px; gap: 0; overflow-x: auto; }
.pf-tab {
    padding: 14px 22px;
    font-size: .83rem; font-weight: 600; color: var(--muted);
    background: none; border: none; outline: none;
    border-bottom: 3px solid transparent; margin-bottom: -2px;
    cursor: pointer; display: flex; align-items: center; gap: 8px;
    white-space: nowrap; transition: color .15s, border-color .15s; font-family: var(--font);
}
.pf-tab:hover { color: var(--blue); }
.pf-tab.active { color: var(--blue); border-bottom-color: var(--blue); }
.pf-tab-badge { width: 7px; height: 7px; border-radius: 50%; background: var(--green); display: inline-block; }

/* ── PANELS ── */
.pf-panel { display: none; }
.pf-panel.active { display: block; animation: slideUp .25s ease both; }
@keyframes slideUp { from { opacity:0; transform:translateY(10px); } to { opacity:1; transform:none; } }
.pf-body { max-width: 1400px; margin: 0 auto; padding: 28px 28px 80px; }

/* ── LAYOUT ── */
.pf-grid { display: grid; grid-template-columns: 260px 1fr; gap: 20px; }
@media (max-width: 992px) { .pf-grid { grid-template-columns: 1fr; } }

/* ── CARDS ── */
.pf-card {
    background: var(--surface); border: 1px solid var(--border);
    border-radius: var(--r); box-shadow: var(--shadow);
    margin-bottom: 16px; overflow: hidden;
}
.pf-card-head {
    padding: 15px 18px 14px; border-bottom: 1px solid var(--border);
    display: flex; align-items: center; justify-content: space-between;
}
.pf-card-title {
    font-size: .75rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: .7px;
    color: var(--ink); margin: 0;
    display: flex; align-items: center; gap: 8px;
}
.pf-card-title .ct-icon {
    width: 24px; height: 24px; background: var(--blue-lt); color: var(--blue);
    border-radius: var(--r-xs);
    display: flex; align-items: center; justify-content: center; font-size: .8rem;
}
.pf-card-body { padding: 18px; }

/* ── INFO ROWS ── */
.info-row { display: flex; align-items: center; gap: 11px; padding: 9px 0; border-bottom: 1px solid var(--border); }
.info-row:last-child { border-bottom: none; padding-bottom: 0; }
.info-icon { width: 30px; height: 30px; border-radius: var(--r-xs); background: var(--blue-lt); color: var(--blue); display: flex; align-items: center; justify-content: center; font-size: .8rem; flex-shrink: 0; }
.info-lbl { font-size: .65rem; text-transform: uppercase; letter-spacing: .4px; color: var(--faint); }
.info-val { font-size: .84rem; font-weight: 600; color: var(--ink); word-break: break-all; }

/* ── JOURNEY ── */
.journey { display: flex; align-items: flex-start; gap: 0; }
.j-step { flex: 1; position: relative; text-align: center; }
.j-line { position: absolute; top: 13px; left: 50%; right: -50%; height: 2px; background: var(--border); z-index: 0; }
.j-step:last-child .j-line { display: none; }
.j-dot { width: 26px; height: 26px; border-radius: 50%; background: var(--border); color: var(--faint); display: flex; align-items: center; justify-content: center; font-size: .68rem; font-weight: 700; margin: 0 auto 6px; position: relative; z-index: 1; }
.j-step.done   .j-dot { background: var(--green); color: #fff; }
.j-step.done   .j-line { background: var(--green); }
.j-step.active .j-dot { background: var(--amber); color: #fff; box-shadow: 0 0 0 4px var(--amber-lt); }
.j-lbl { font-size: .62rem; font-weight: 600; color: var(--faint); text-transform: uppercase; letter-spacing: .4px; }
.j-step.done   .j-lbl { color: var(--green); }
.j-step.active .j-lbl { color: var(--amber); }

/* ── REFERRAL BOX ── */
.ref-box { background: linear-gradient(135deg, #1e1b4b, #4338ca); border-radius: var(--r-sm); padding: 14px 16px; color: #fff; text-align: center; }
.ref-box-lbl  { font-size: .62rem; opacity: .7; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px; }
.ref-box-code { font-size: 1.25rem; font-weight: 800; letter-spacing: 6px; font-family: 'Courier New', monospace; }
.ref-box-url  { font-size: .65rem; opacity: .6; margin-top: 5px; word-break: break-all; }

/* ── ALERTS ── */
/* .pf-alert base styles defined later in IMPROVED ALERT BANNERS section */

/* ── FORM DIVIDERS ── */
.form-divider {
    font-size: .7rem; font-weight: 700; text-transform: uppercase;
    letter-spacing: .8px; color: var(--blue);
    display: flex; align-items: center; gap: 10px;
    margin-bottom: 14px; margin-top: 6px;
}
.form-divider::after { content: ''; flex: 1; height: 1px; background: var(--blue-lt); }

/* ── READ-ONLY FIELDS ── */
.fl { display: block; font-size: .7rem; font-weight: 600; color: var(--muted); text-transform: uppercase; letter-spacing: .4px; margin-bottom: 5px; }
.fi {
    width: 100%; padding: 9px 12px;
    border: 1.5px solid var(--border); border-radius: var(--r-sm);
    font-family: var(--font); font-size: .87rem; color: var(--ink);
    background: #f8fafc; outline: none;
}
.fi-val { padding: 9px 12px; font-size: .87rem; font-weight: 600; color: var(--ink); background: #f8fafc; border: 1.5px solid var(--border); border-radius: var(--r-sm); width: 100%; display: block; min-height: 40px; word-break: break-all; }

/* ── DOC GRID ── */
.doc-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 16px; }
.doc-tile { background: var(--surface); border: 1px solid var(--border); border-radius: var(--r); overflow: hidden; box-shadow: var(--shadow); display: flex; flex-direction: column; }
.doc-img-wrap { position: relative; height: 170px; background: #f8fafc; overflow: hidden; cursor: pointer; }
.doc-img { width: 100%; height: 100%; object-fit: cover; transition: transform .25s; display: block; }
.doc-img-wrap:hover .doc-img { transform: scale(1.04); }
.doc-view-overlay { position: absolute; inset: 0; background: rgba(15,23,42,.45); display: flex; align-items: center; justify-content: center; opacity: 0; transition: opacity .2s; color: #fff; font-size: .8rem; font-weight: 700; letter-spacing: .3px; }
.doc-img-wrap:hover .doc-view-overlay { opacity: 1; }
.doc-badge { position: absolute; top: 8px; right: 8px; font-size: .62rem; font-weight: 700; padding: 3px 8px; border-radius: 20px; letter-spacing: .3px; }
.db-ok  { background: rgba(5,150,105,.85); color: #fff; }
.db-mis { background: rgba(220,38,38,.75); color: #fff; }
.doc-info { padding: 12px 14px; flex: 1; display: flex; flex-direction: column; }
.doc-name { font-size: .73rem; font-weight: 700; text-transform: uppercase; letter-spacing: .4px; color: var(--ink); margin-bottom: 3px; }
.doc-num  { font-size: .75rem; color: var(--faint); font-family: 'Courier New', monospace; margin-bottom: 12px; min-height: 16px; flex: 1; }
.doc-actions { display: flex; gap: 7px; }
.doc-btn-view {
    flex: 1; padding: 7px 10px;
    background: var(--surface); color: var(--blue); border: 1.5px solid var(--blue);
    border-radius: var(--r-xs); font-size: .72rem; font-weight: 700;
    cursor: pointer; font-family: var(--font);
    transition: background .2s, color .2s, transform .1s;
    display: flex; align-items: center; justify-content: center; gap: 5px;
}
.doc-btn-view:hover { background: var(--blue-lt); transform: translateY(-1px); }
.doc-missing-placeholder { width: 100%; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; color: var(--faint); gap: 8px; }
.doc-missing-placeholder i { font-size: 2.2rem; opacity: .4; }
.doc-missing-placeholder span { font-size: .7rem; font-weight: 600; letter-spacing: .3px; text-transform: uppercase; opacity: .5; }

/* ── LIGHTBOX ── */
.doc-lightbox { display: none; position: fixed; inset: 0; z-index: 9999; background: rgba(10,14,26,.88); align-items: center; justify-content: center; backdrop-filter: blur(4px); }
.doc-lightbox.open { display: flex; }
.doc-lightbox-inner { position: relative; max-width: 90vw; max-height: 90vh; display: flex; flex-direction: column; align-items: center; }
.doc-lightbox-inner img { max-width: 90vw; max-height: 82vh; object-fit: contain; border-radius: 8px; box-shadow: 0 20px 60px rgba(0,0,0,.6); }
.doc-lightbox-label { margin-top: 14px; color: rgba(255,255,255,.75); font-size: .8rem; font-weight: 600; letter-spacing: .4px; text-transform: uppercase; }
.doc-lightbox-close { position: absolute; top: -14px; right: -14px; width: 36px; height: 36px; border-radius: 50%; background: rgba(255,255,255,.15); border: 1.5px solid rgba(255,255,255,.3); color: #fff; font-size: 1rem; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: background .2s, transform .2s; }
.doc-lightbox-close:hover { background: rgba(255,255,255,.3); transform: scale(1.1); }

/* ── GST ── */
.gst-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 16px; }
.gst-field-lbl { font-size: .65rem; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; color: var(--faint); margin-bottom: 3px; }
.gst-field-val { font-size: .9rem; font-weight: 600; color: var(--ink); }
.gst-entity-pill { display: inline-flex; align-items: center; gap: 5px; background: var(--blue-lt); color: var(--blue-dk); border-radius: 20px; padding: 4px 12px; font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .3px; }

/* ── BUTTONS ── */
.btn-primary-custom { background: var(--blue); color: #fff; border: none; border-radius: var(--r-sm); padding: 10px 22px; font-size: .84rem; font-weight: 700; cursor: pointer; font-family: var(--font); letter-spacing: .2px; display: inline-flex; align-items: center; gap: 7px; transition: background .2s, transform .15s, box-shadow .2s; text-decoration: none; }
.btn-primary-custom:hover { background: var(--blue-dk); transform: translateY(-1px); box-shadow: 0 6px 16px rgba(79,70,229,.3); color: #fff; }
.btn-outline-custom { background: transparent; color: var(--blue); border: 1.5px solid var(--blue); border-radius: var(--r-sm); padding: 9px 20px; font-size: .84rem; font-weight: 700; cursor: pointer; font-family: var(--font); display: inline-flex; align-items: center; gap: 7px; transition: all .2s; text-decoration: none; }
.btn-outline-custom:hover { background: var(--blue); color: #fff; }
.btn-soft-danger { background: var(--red-lt); color: var(--red); border: none; border-radius: var(--r-sm); padding: 9px 18px; font-size: .84rem; font-weight: 700; cursor: pointer; font-family: var(--font); display: inline-flex; align-items: center; gap: 6px; transition: background .2s; text-decoration: none; }
.btn-soft-danger:hover { background: #fca5a5; color: var(--red); }
.btn-ghost-custom { background: transparent; color: var(--muted); border: 1.5px solid var(--border); border-radius: var(--r-sm); padding: 9px 18px; font-size: .84rem; font-weight: 600; cursor: pointer; font-family: var(--font); display: inline-flex; align-items: center; gap: 6px; transition: all .2s; text-decoration: none; }
.btn-ghost-custom:hover { border-color: var(--muted); color: var(--ink); }
.btn-amber-custom { background: #f59e0b; color: #fff; border: none; border-radius: var(--r-sm); padding: 10px 22px; font-size: .84rem; font-weight: 700; cursor: pointer; font-family: var(--font); display: inline-flex; align-items: center; gap: 7px; transition: background .2s, transform .15s; text-decoration: none; }
.btn-amber-custom:hover { background: #d97706; transform: translateY(-1px); color: #fff; }

/* ── MODAL ── */
.modal-content { border-radius: var(--r) !important; overflow: hidden; border: none !important; box-shadow: var(--shadow-lg) !important; }
.modal-header-blue { background: linear-gradient(135deg, #1e1b4b, var(--blue)) !important; color: #fff !important; }

/* ── RANK SELECT ── */
.rank-select-wrap select { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' viewBox='0 0 10 10'%3E%3Cpath fill='%2364748b' d='M5 7L0 2h10z'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 10px center; background-size: 10px; padding-right: 28px; }
.rank-upgrade-select option:disabled { color: #cbd5e1; background: #f8fafc; font-style: italic; }
.rank-downgrade-warn {
    display: none; margin-top: 10px;
    background: #fff5f5; border: 1px solid #fecaca; border-left: 4px solid #dc2626;
    border-radius: var(--r-sm); padding: 10px 14px;
    color: #7f1d1d; font-size: .8rem; font-weight: 600;
    align-items: center; gap: 8px;
}
.rank-downgrade-warn.show { display: flex; }
.rank-downgrade-warn i { font-size: 1rem; color: #dc2626; flex-shrink: 0; }

/* ═══════════════════════════════════════════════════════
   CUSTOM CONFIRM DIALOG
═══════════════════════════════════════════════════════ */
.pf-backdrop {
    display: none; position: fixed; inset: 0; z-index: 99999;
    background: rgba(10,14,26,.6); backdrop-filter: blur(4px);
    align-items: center; justify-content: center;
}
.pf-backdrop.open { display: flex; animation: cfBgIn .18s ease both; }
@keyframes cfBgIn { from { opacity:0; } to { opacity:1; } }

.pf-cfdialog {
    background: var(--surface); border-radius: 16px;
    box-shadow: 0 32px 80px rgba(10,14,26,.3), 0 0 0 1px rgba(15,23,42,.06);
    width: 100%; max-width: 400px; margin: 20px;
    overflow: hidden;
    animation: cfIn .24s cubic-bezier(.34,1.46,.64,1) both;
}
@keyframes cfIn { from { opacity:0; transform:scale(.85) translateY(20px); } to { opacity:1; transform:none; } }

.pf-cfdialog-top {
    padding: 28px 24px 16px;
    display: flex; flex-direction: column; align-items: center; text-align: center;
}
.pf-cficon {
    width: 64px; height: 64px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.6rem; margin-bottom: 16px; flex-shrink: 0;
}
.cf-warn   .pf-cficon { background: #fef3c7; color: #d97706; box-shadow: 0 0 0 8px #fffbeb; }
.cf-danger .pf-cficon { background: #fee2e2; color: #dc2626; box-shadow: 0 0 0 8px #fff5f5; }
.cf-green  .pf-cficon { background: #d1fae5; color: #059669; box-shadow: 0 0 0 8px #f0fdf4; }
.cf-blue   .pf-cficon { background: #eef2ff; color: #4f46e5; box-shadow: 0 0 0 8px #f5f3ff; }

.pf-cftitle {
    font-size: 1.05rem; font-weight: 700; color: var(--ink);
    margin: 0 0 6px; line-height: 1.3; font-family: var(--font);
}
.pf-cfmsg {
    font-size: .84rem; color: var(--muted); line-height: 1.6;
    margin: 0 0 4px;
}
.pf-cfbadge {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: .75rem; font-weight: 700; padding: 4px 12px;
    border-radius: 20px; margin-top: 8px;
}
.cf-warn   .pf-cfbadge { background: #fef3c7; color: #92400e; }
.cf-danger .pf-cfbadge { background: #fee2e2; color: #991b1b; }
.cf-green  .pf-cfbadge { background: #d1fae5; color: #065f46; }
.cf-blue   .pf-cfbadge { background: #eef2ff; color: #3730a3; }

.pf-cfactions {
    display: flex; gap: 10px; padding: 14px 20px 20px;
}
.pf-cfbtn {
    flex: 1; padding: 11px 18px; font-size: .87rem; font-weight: 700;
    border-radius: 10px; cursor: pointer; font-family: var(--font);
    display: flex; align-items: center; justify-content: center; gap: 7px;
    transition: all .15s; border: none;
}
.pf-cfbtn-cancel {
    background: #f1f5f9; color: var(--muted); border: 1.5px solid var(--border) !important;
}
.pf-cfbtn-cancel:hover { background: var(--border); color: var(--ink); }
.cf-warn   .pf-cfbtn-ok { background: #d97706; color: #fff; box-shadow: 0 4px 14px rgba(217,119,6,.35); }
.cf-warn   .pf-cfbtn-ok:hover { background: #b45309; }
.cf-danger .pf-cfbtn-ok { background: #dc2626; color: #fff; box-shadow: 0 4px 14px rgba(220,38,38,.35); }
.cf-danger .pf-cfbtn-ok:hover { background: #b91c1c; }
.cf-green  .pf-cfbtn-ok { background: #059669; color: #fff; box-shadow: 0 4px 14px rgba(5,150,105,.35); }
.cf-green  .pf-cfbtn-ok:hover { background: #047857; }
.cf-blue   .pf-cfbtn-ok { background: #4f46e5; color: #fff; box-shadow: 0 4px 14px rgba(79,70,229,.35); }
.cf-blue   .pf-cfbtn-ok:hover { background: #3730a3; }

/* ═══════════════════════════════════════════════════════
   IMPROVED ALERT BANNERS
═══════════════════════════════════════════════════════ */
.pf-alert {
    border-radius: var(--r-sm); padding: 14px 16px;
    display: flex; gap: 14px; align-items: flex-start;
    font-size: .84rem; margin-bottom: 16px; line-height: 1.55;
    border: 1px solid transparent; position: relative;
}
.pf-alert-iw {
    width: 38px; height: 38px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem; flex-shrink: 0;
}
.pf-alert-body { flex: 1; min-width: 0; }
.pf-alert-body strong { display: block; font-weight: 700; margin-bottom: 3px; font-size: .86rem; }
.pf-alert-body p { margin: 0; }
.al-warn   { background: #fffbeb; border-color: #fde68a; color: #78350f; border-left: 4px solid #d97706; }
.al-warn   .pf-alert-iw { background: #fef3c7; color: #d97706; }
.al-danger { background: #fff5f5; border-color: #fecaca; color: #7f1d1d; border-left: 4px solid #dc2626; }
.al-danger .pf-alert-iw { background: #fee2e2; color: #dc2626; }
.al-info   { background: #f0fdf4; border-color: #bbf7d0; color: #064e3b; border-left: 4px solid #059669; }
.al-info   .pf-alert-iw { background: #d1fae5; color: #059669; }
.al-neutral { background: #f8fafc; border-color: var(--border); color: var(--body); border-left: 4px solid var(--faint); }
.al-neutral .pf-alert-iw { background: #e2e8f0; color: var(--muted); }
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
                    </div>

                    <!-- Name + chips -->
                    <div class="pf-identity">
                        <h1 class="pf-name"><?= esc($user['first_name']) ?> <?= esc($user['last_name']) ?></h1>
                        <div class="pf-sub"><?= esc($user['email']) ?> &nbsp;·&nbsp; <?= esc($user['mobile']) ?></div>
                        <div class="pf-chips">
                            <span class="pf-chip <?= $verifiedLabel[1] ?>">
                                <?= in_array($v, ['3','4','6','7','8','9','10','11']) ? '✓' : ($v == '5' ? '✗' : '⏳') ?> <?= $verifiedLabel[0] ?>
                            </span>
                            <span class="pf-chip chip-default">
                                <?= esc($rankname ?? 'User') ?>
                            </span>
                            <?php if (!empty($user['broker_investor']) && $user['broker_investor'] != 'NA'): ?>
                                <span class="pf-chip chip-broker"><?= esc($user['broker_investor']) ?></span>
                            <?php endif; ?>
                            <?php if ($isGstReg): ?>
                                <span class="pf-chip chip-gst">GST Registered</span>
                            <?php endif; ?>
                            <?php if (!empty($user['status']) && $user['status'] == 'inactive'): ?>
                                <span class="pf-chip chip-rejected">Blacklisted</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Admin Actions (desktop) -->
                    <div class="pf-header-actions d-none d-lg-flex flex-wrap">
                        <?php if ($v == '1'): ?>
                            <!-- Verify / Reject buttons -->
                            <form method="POST" action="<?= site_url('profile/userVerified') ?>" class="d-inline" id="form-approve-hero" data-cf="approve">
                                <?= csrf_field() ?>
                                <input type="hidden" name="selectedId" value="<?= $user['id'] ?>">
                                <button type="submit" class="btn-primary-custom" style="background:#059669;box-shadow:0 4px 14px rgba(5,150,105,.4);">
                                    <i class="uil uil-check-circle"></i> Approve
                                </button>
                            </form>
                            <button class="btn-soft-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">
                                <i class="uil uil-times-circle"></i> Reject
                            </button>
                        <?php endif; ?>
                        <?php if (!$hideAdminTab): ?>
                            <a href="<?= site_url('team/usertreview/'.$user['id']) ?>" class="btn-ghost-custom" style="border-color:rgba(255,255,255,.35);color:#fff;">
                                <i class="uil uil-sitemap"></i> Team Tree
                            </a>
                        <?php endif; ?>
                        <a href="<?= $backUrl ?>" class="btn-ghost-custom" style="border-color:rgba(255,255,255,.35);color:#fff;">
                            <i class="uil uil-arrow-left"></i> Back
                        </a>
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
                    <div class="pf-stat-icon"><i class="uil uil-wallet"></i></div>
                    <div>
                        <div class="pf-stat-val">₹ <?= number_format($user['total_purchase_value'] ?? 0, 0) ?></div>
                        <div class="pf-stat-lbl">Total Purchase</div>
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
                    <?php if (!$hideAdminTab && $canSeeAdminTabs): ?>
                    <button class="pf-tab" onclick="pfTab('admin',this)">
                        <i class="uil uil-shield-check"></i> Admin Actions
                    </button>
                    <?php if ($isVerified):
                    $addonCount = (new \App\Models\AddonUserModel())->where('main_user_id', $user['id'])->countAllResults();
                    ?>
                    <button class="pf-tab" onclick="pfTab('addon',this)" id="tab-addon">
                        <i class="uil uil-users-alt"></i> Addon Users
                        <?php if ($addonCount > 0): ?>
                            <span style="background:var(--blue);color:#fff;border-radius:20px;padding:1px 7px;font-size:.62rem;font-weight:800;margin-left:2px;"><?= $addonCount ?></span>
                        <?php endif; ?>
                    </button>
                    <?php endif; ?>
                    <?php if ($canSeeAdminTabs): ?>
                    <button class="pf-tab" onclick="pfTab('ledger',this)" id="tab-ledger">
                        <i class="uil uil-journal-alt"></i> Account Ledger
                    </button>
                    <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>


            <!-- ════════════════════════════════════════════════════════
                 PANEL 1 — PERSONAL INFO (read-only)
            ════════════════════════════════════════════════════════ -->
            <div id="panel-personal" class="pf-panel active">
                <div class="pf-body">

                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="pf-alert al-info">
                            <div class="pf-alert-iw"><i class="uil uil-check-circle"></i></div>
                            <div class="pf-alert-body"><strong>Success</strong><p><?= session()->getFlashdata('success') ?></p></div>
                        </div>
                    <?php endif; ?>
                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="pf-alert al-danger">
                            <div class="pf-alert-iw"><i class="uil uil-times-circle"></i></div>
                            <div class="pf-alert-body"><strong>Error</strong><p><?= session()->getFlashdata('error') ?></p></div>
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
                                            <div class="pf-alert-iw"><i class="uil uil-credit-card"></i></div>
                                            <div class="pf-alert-body"><strong>Awaiting First Payment</strong><p>User is verified but has not made the first payment yet.</p></div>
                                        </div>
                                    <?php elseif ($v == '5'): ?>
                                        <div class="pf-alert al-danger" style="margin-bottom:14px;">
                                            <div class="pf-alert-iw"><i class="uil uil-times-circle"></i></div>
                                            <div class="pf-alert-body"><strong>Profile Rejected</strong><p><?= esc($user['rejection_reason'] ?? '—') ?></p></div>
                                        </div>
                                    <?php elseif ($v == '1'): ?>
                                        <div class="pf-alert al-neutral" style="margin-bottom:14px;">
                                            <div class="pf-alert-iw"><i class="uil uil-search"></i></div>
                                            <div class="pf-alert-body"><strong>Pending Verification</strong><p>Awaiting admin review.</p></div>
                                        </div>
                                    <?php elseif ($isVerified): ?>
                                        <div class="pf-alert al-info" style="margin-bottom:14px;">
                                            <div class="pf-alert-iw"><i class="uil uil-check-circle"></i></div>
                                            <div class="pf-alert-body"><strong>Verified &amp; Active</strong><p>Account is fully active.</p></div>
                                        </div>
                                    <?php else: ?>
                                        <div class="pf-alert al-neutral" style="margin-bottom:14px;">
                                            <div class="pf-alert-iw"><i class="uil uil-file-alt"></i></div>
                                            <div class="pf-alert-body"><strong>Profile Incomplete</strong><p>User has not yet submitted for verification.</p></div>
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
                                        <div><div class="info-lbl">Rank</div><div class="info-val"><?= esc($rankname ?? 'User') ?></div></div>
                                    </div>
                                    <div class="info-row">
                                        <div class="info-icon"><i class="uil uil-map-pin-alt"></i></div>
                                        <div><div class="info-lbl">Location</div><div class="info-val"><?= esc($user['city'] ?? '—') ?><?= !empty($user['state']) ? ', '.esc($user['state']) : '' ?></div></div>
                                    </div>
                                    <div class="info-row">
                                        <div class="info-icon"><i class="uil uil-user-check"></i></div>
                                        <div><div class="info-lbl">Sponsor</div><div class="info-val" style="font-size:.78rem;"><?= esc($user['sponsor_id'] ?? '—') ?></div></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Referral Code -->
                            <?php if (!empty($user['ref_code'])): ?>
                            <div class="pf-card">
                                <div class="pf-card-body" style="padding:14px;">
                                    <div class="ref-box">
                                        <div class="ref-box-lbl">Referral Code</div>
                                        <div class="ref-box-code"><?= chunk_split(esc($user['ref_code']), 4, ' ') ?></div>
                                        <?php if (!empty($ref)): ?>
                                            <div class="ref-box-url"><?= esc($ref) ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>

                            <!-- Mobile actions -->
                            <div class="d-flex d-lg-none flex-wrap gap-2 mb-2">
                                <?php if ($v == '1'): ?>
                                    <form method="POST" action="<?= site_url('profile/userVerified') ?>" class="d-inline" id="form-approve-mobile" data-cf="approve">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="selectedId" value="<?= $user['id'] ?>">
                                        <button type="submit" class="btn-primary-custom" style="background:#059669;">
                                            <i class="uil uil-check-circle"></i> Approve
                                        </button>
                                    </form>
                                    <button class="btn-soft-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">
                                        <i class="uil uil-times-circle"></i> Reject
                                    </button>
                                <?php endif; ?>
                                <?php if (!$hideAdminTab): ?>
                                    <a href="<?= site_url('team/usertreview/'.$user['id']) ?>" class="btn-ghost-custom">
                                        <i class="uil uil-sitemap"></i> Team Tree
                                    </a>
                                <?php endif; ?>
                                <a href="<?= $backUrl ?>" class="btn-ghost-custom">
                                    <i class="uil uil-arrow-left"></i> Back
                                </a>
                            </div>

                        </div><!-- /sidebar -->

                        <!-- ── MAIN (read-only fields) ── -->
                        <div>

                            <!-- Personal Details -->
                            <div class="pf-card">
                                <div class="pf-card-head">
                                    <h4 class="pf-card-title"><span class="ct-icon"><i class="uil uil-user"></i></span> Personal Details <span style="font-weight:400;text-transform:none;letter-spacing:0;color:var(--faint);font-size:.68rem;margin-left:4px;">(As per Aadhaar)</span></h4>
                                </div>
                                <div class="pf-card-body">
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label class="fl">First Name</label>
                                            <div class="fi-val"><?= esc($user['first_name'] ?? '—') ?></div>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="fl">Last Name</label>
                                            <div class="fi-val"><?= esc($user['last_name'] ?? '—') ?></div>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="fl">Date of Birth</label>
                                            <div class="fi-val"><?= !empty($user['date_birth']) ? date('d M Y', strtotime($user['date_birth'])) : '—' ?></div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="fl">Email</label>
                                            <div class="fi-val"><?= esc($user['email'] ?? '—') ?></div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="fl">Mobile</label>
                                            <div class="fi-val"><?= esc($user['mobile'] ?? '—') ?></div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="fl">Broker / Investor</label>
                                            <div class="fi-val"><?= esc($user['broker_investor'] ?? 'NA') ?></div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="fl">GST Registered</label>
                                            <div class="fi-val"><?= $userIsGstReg ? '✓ Yes' : 'No' ?></div>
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
                                            <label class="fl">Aadhaar Number</label>
                                            <div class="fi-val" style="font-family:'Courier New',monospace;letter-spacing:1px;"><?= esc($user['aadhar'] ?? '—') ?></div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="fl">PAN Card Number</label>
                                            <div class="fi-val" style="font-family:'Courier New',monospace;letter-spacing:1px;text-transform:uppercase;"><?= esc($user['pancard'] ?? '—') ?></div>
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
                                            <label class="fl">Street Address</label>
                                            <div class="fi-val"><?= esc($user['address'] ?? '—') ?></div>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="fl">City</label>
                                            <div class="fi-val"><?= esc($user['city'] ?? '—') ?></div>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="fl">State</label>
                                            <div class="fi-val"><?= esc($user['state'] ?? '—') ?></div>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="fl">Pincode</label>
                                            <div class="fi-val"><?= esc($user['pincode'] ?? '—') ?></div>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="fl">Country</label>
                                            <div class="fi-val"><?= esc($user['country'] ?? 'IN') ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div><!-- /main -->
                    </div><!-- /pf-grid -->
                </div><!-- /pf-body -->
            </div><!-- /panel-personal -->


            <!-- ════════════════════════════════════════════════════════
                 PANEL 2 — KYC DOCUMENTS (view + lightbox only)
            ════════════════════════════════════════════════════════ -->
            <div id="panel-kyc" class="pf-panel">
                <div class="pf-body">

                    <div class="doc-grid">

                        <!-- Aadhaar Front -->
                        <?php $afImg = !empty($user['aadharfimage']) ? (substr(strtolower($user['aadharfimage']),0,4)=='http' ? $user['aadharfimage'] : base_url($user['aadharfimage'])) : ''; ?>
                        <div class="doc-tile">
                            <div class="doc-img-wrap" <?= $afImg ? 'onclick="openDocLightbox(\''.esc($afImg).'\',\'Aadhaar Front\')"' : '' ?>>
                                <?php if ($afImg): ?>
                                    <img class="doc-img thumbnail-image" src="<?= esc($afImg) ?>" data-full-src="<?= esc($afImg) ?>" onerror="this.parentElement.innerHTML='<div class=\'doc-missing-placeholder\'><i class=\'uil uil-image-slash\'></i><span>Preview unavailable</span></div>'" alt="Aadhaar Front">
                                    <div class="doc-view-overlay"><span><i class="uil uil-expand-arrows-alt"></i> View Full</span></div>
                                <?php else: ?>
                                    <div class="doc-missing-placeholder"><i class="uil uil-file-times"></i><span>Not Uploaded</span></div>
                                <?php endif; ?>
                                <span class="doc-badge <?= $afImg ? 'db-ok' : 'db-mis' ?>"><?= $afImg ? '✓ Uploaded' : 'Missing' ?></span>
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
                                </div>
                            </div>
                        </div>

                        <!-- Aadhaar Back -->
                        <?php $abImg = !empty($user['aadharbimage']) ? (substr(strtolower($user['aadharbimage']),0,4)=='http' ? $user['aadharbimage'] : base_url($user['aadharbimage'])) : ''; ?>
                        <div class="doc-tile">
                            <div class="doc-img-wrap" <?= $abImg ? 'onclick="openDocLightbox(\''.esc($abImg).'\',\'Aadhaar Back\')"' : '' ?>>
                                <?php if ($abImg): ?>
                                    <img class="doc-img thumbnail-image" src="<?= esc($abImg) ?>" data-full-src="<?= esc($abImg) ?>" onerror="this.parentElement.innerHTML='<div class=\'doc-missing-placeholder\'><i class=\'uil uil-image-slash\'></i><span>Preview unavailable</span></div>'" alt="Aadhaar Back">
                                    <div class="doc-view-overlay"><span><i class="uil uil-expand-arrows-alt"></i> View Full</span></div>
                                <?php else: ?>
                                    <div class="doc-missing-placeholder"><i class="uil uil-file-times"></i><span>Not Uploaded</span></div>
                                <?php endif; ?>
                                <span class="doc-badge <?= $abImg ? 'db-ok' : 'db-mis' ?>"><?= $abImg ? '✓ Uploaded' : 'Missing' ?></span>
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
                                </div>
                            </div>
                        </div>

                        <!-- PAN Card -->
                        <?php $panImg = !empty($user['panimage']) ? (substr(strtolower($user['panimage']),0,4)=='http' ? $user['panimage'] : base_url($user['panimage'])) : ''; ?>
                        <div class="doc-tile">
                            <div class="doc-img-wrap" <?= $panImg ? 'onclick="openDocLightbox(\''.esc($panImg).'\',\'PAN Card\')"' : '' ?>>
                                <?php if ($panImg): ?>
                                    <img class="doc-img thumbnail-image" src="<?= esc($panImg) ?>" data-full-src="<?= esc($panImg) ?>" onerror="this.parentElement.innerHTML='<div class=\'doc-missing-placeholder\'><i class=\'uil uil-image-slash\'></i><span>Preview unavailable</span></div>'" alt="PAN Card">
                                    <div class="doc-view-overlay"><span><i class="uil uil-expand-arrows-alt"></i> View Full</span></div>
                                <?php else: ?>
                                    <div class="doc-missing-placeholder"><i class="uil uil-file-times"></i><span>Not Uploaded</span></div>
                                <?php endif; ?>
                                <span class="doc-badge <?= $panImg ? 'db-ok' : 'db-mis' ?>"><?= $panImg ? '✓ Uploaded' : 'Missing' ?></span>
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
                                </div>
                            </div>
                        </div>

                    </div><!-- /doc-grid -->
                </div>
            </div><!-- /panel-kyc -->

            <!-- Lightbox -->
            <div class="doc-lightbox" id="docLightbox" onclick="closeDocLightbox(event)">
                <div class="doc-lightbox-inner">
                    <button class="doc-lightbox-close" onclick="closeDocLightbox(null)" title="Close">✕</button>
                    <img id="docLightboxImg" src="" alt="">
                    <div class="doc-lightbox-label" id="docLightboxLabel"></div>
                </div>
            </div>


            <!-- ════════════════════════════════════════════════════════
                 PANEL 3 — GST REGISTRATION (view only)
            ════════════════════════════════════════════════════════ -->
            <?php if ($userIsGstReg): ?>
            <div id="panel-gst" class="pf-panel">
                <div class="pf-body">
                    <div style="max-width: 640px;">

                        <?php if ($isGstReg): ?>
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
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="pf-alert al-neutral">
                                <div class="pf-alert-iw"><i class="uil uil-info-circle"></i></div>
                                <div class="pf-alert-body"><strong>No GST Details Yet</strong><p>User has indicated they are GST registered but has not yet submitted GST details.</p></div>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>
            </div><!-- /panel-gst -->
            <?php endif; ?>


            <!-- ════════════════════════════════════════════════════════
                 PANEL 4 — ADMIN ACTIONS
            ════════════════════════════════════════════════════════ -->
            <?php if (!$hideAdminTab && $canSeeAdminTabs): ?>
            <div id="panel-admin" class="pf-panel">
                <div class="pf-body">
                    <div class="pf-grid">

                        <!-- ── Sidebar: summary ── -->
                        <div>
                            <div class="pf-card">
                                <div class="pf-card-head">
                                    <h4 class="pf-card-title"><span class="ct-icon"><i class="uil uil-info-circle"></i></span> User Summary</h4>
                                </div>
                                <div class="pf-card-body" style="padding-top:8px;padding-bottom:8px;">
                                    <div class="info-row">
                                        <div class="info-icon"><i class="uil uil-key-skeleton-alt"></i></div>
                                        <div><div class="info-lbl">User ID</div><div class="info-val"><?= esc($user['id']) ?></div></div>
                                    </div>
                                    <div class="info-row">
                                        <div class="info-icon"><i class="uil uil-shield-check"></i></div>
                                        <div><div class="info-lbl">Verified Status</div><div class="info-val"><?= $verifiedLabel[0] ?> (<?= $v ?>)</div></div>
                                    </div>
                                    <div class="info-row">
                                        <div class="info-icon"><i class="uil uil-toggle-on"></i></div>
                                        <div><div class="info-lbl">Account Status</div><div class="info-val"><?= ucfirst(esc($user['status'] ?? 'active')) ?></div></div>
                                    </div>
                                    <div class="info-row">
                                        <div class="info-icon"><i class="uil uil-award"></i></div>
                                        <div><div class="info-lbl">Current Rank</div><div class="info-val"><?= esc($rankname ?? '—') ?></div></div>
                                    </div>
                                    <div class="info-row">
                                        <div class="info-icon"><i class="uil uil-network-chart"></i></div>
                                        <div><div class="info-lbl">Broker / Investor</div><div class="info-val"><?= esc($user['broker_investor'] ?? 'NA') ?></div></div>
                                    </div>
                                    <div class="info-row">
                                        <div class="info-icon"><i class="uil uil-clock-nine"></i></div>
                                        <div><div class="info-lbl">Last IP</div><div class="info-val" style="font-size:.78rem;"><?= esc($user['last_ip'] ?? '—') ?></div></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ── Main: action cards ── -->
                        <div>

                            <!-- Verification Actions -->
                            <?php if (in_array($v, ['0','1','2','5'])): ?>
                            <div class="pf-card">
                                <div class="pf-card-head">
                                    <h4 class="pf-card-title"><span class="ct-icon"><i class="uil uil-check-circle"></i></span> Verification</h4>
                                </div>
                                <div class="pf-card-body">
                                    <?php if ($v == '1'): ?>
                                        <p style="font-size:.83rem;color:var(--muted);margin-bottom:16px;">This user has submitted their profile for review. Approve or reject below.</p>
                                        <div class="d-flex flex-wrap gap-2">
                                            <form method="POST" action="<?= site_url('profile/userVerified') ?>" id="form-approve-admin" data-cf="approve">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="selectedId" value="<?= $user['id'] ?>">
                                                <button type="submit" class="btn-primary-custom" style="background:#059669;box-shadow:0 4px 14px rgba(5,150,105,.3);">
                                                    <i class="uil uil-check-circle"></i> Approve User
                                                </button>
                                            </form>
                                            <button class="btn-soft-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">
                                                <i class="uil uil-times-circle"></i> Reject User
                                            </button>
                                        </div>
                                    <?php elseif ($v == '2'): ?>
                                        <div class="pf-alert al-warn" style="margin-bottom:0;">
                                            <div class="pf-alert-iw"><i class="uil uil-credit-card"></i></div>
                                            <div class="pf-alert-body"><strong>Awaiting First Payment</strong><p>User is verified but has not yet made the first payment to activate the account.</p></div>
                                        </div>
                                    <?php elseif ($v == '5'): ?>
                                        <div class="pf-alert al-danger" style="margin-bottom:0;">
                                            <div class="pf-alert-iw"><i class="uil uil-times-circle"></i></div>
                                            <div class="pf-alert-body"><strong>Profile Rejected</strong><p><?= esc($user['rejection_reason'] ?? '—') ?></p></div>
                                        </div>
                                    <?php else: ?>
                                        <div class="pf-alert al-neutral" style="margin-bottom:0;">
                                            <div class="pf-alert-iw"><i class="uil uil-file-alt"></i></div>
                                            <div class="pf-alert-body"><strong>Not Yet Submitted</strong><p>User has not yet submitted their profile for verification.</p></div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endif; ?>

                            <!-- Rejected User Actions — only for verified == 5 -->
                            <?php if ($v == '5'): ?>
                            <div class="pf-card" style="border-color:#fca5a5;">
                                <div class="pf-card-head" style="background:#fff5f5;border-bottom-color:#fca5a5;">
                                    <h4 class="pf-card-title" style="color:var(--red);"><span class="ct-icon" style="background:var(--red-lt);color:var(--red);"><i class="uil uil-times-circle"></i></span> Rejected User Actions</h4>
                                </div>
                                <div class="pf-card-body">
                                    <div class="pf-alert al-danger" style="margin-bottom:16px;">
                                        <div class="pf-alert-iw"><i class="uil uil-exclamation-triangle"></i></div>
                                        <div class="pf-alert-body">
                                            <strong>Profile Rejected</strong>
                                            <p style="margin-top:4px;"><?= esc($user['rejection_reason'] ?? 'No reason recorded.') ?></p>
                                        </div>
                                    </div>
                                    <p style="font-size:.83rem;color:var(--muted);margin-bottom:14px;">
                                        Rank upgrades, role changes, and other admin actions are disabled for rejected users.
                                        If the user has resolved the issues, you may approve their profile below.
                                    </p>
                                    <form method="POST" action="<?= site_url('profile/userVerified') ?>" id="form-approve-rejected" data-cf="approve">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="selectedId" value="<?= $user['id'] ?>">
                                        <button type="submit" class="btn-primary-custom" style="background:#059669;box-shadow:0 4px 14px rgba(5,150,105,.3);">
                                            <i class="uil uil-check-circle"></i> Approve &amp; Re-activate Profile
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <?php endif; ?>

                            <!-- Rank Management — hidden for rejected users -->
                            <?php if ($v != '5'): ?>
                            <div class="pf-card">
                                <div class="pf-card-head">
                                    <h4 class="pf-card-title"><span class="ct-icon"><i class="uil uil-award"></i></span> Rank Management</h4>
                                </div>
                                <div class="pf-card-body">
                                    <p style="font-size:.83rem;color:var(--muted);margin-bottom:16px;">
                                        Current rank: <strong><?= esc($rankname ?? '—') ?></strong>. Select a new rank below.
                                    </p>
                                    <form method="POST" action="<?= site_url('users/updusrrank') ?>" class="d-flex flex-wrap gap-2 align-items-end" id="form-updrank" data-cf="rank">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="updId" value="<?= $user['id'] ?>">
                                        <?php
                                        $currentRankVal = 0;
                                        foreach (($allranks ?? []) as $rr) {
                                            if ($rr->rank_id == $user['rank_id']) {
                                                $currentRankVal = (float)($rr->rank_value ?? 0);
                                                break;
                                            }
                                        }
                                        ?>
                                        <div class="rank-select-wrap">
                                            <label class="fl">New Rank</label>
                                            <select name="updrank" class="fi rank-upgrade-select" data-current-val="<?= $currentRankVal ?>" style="width:auto;min-width:180px;" required>
                                                <option value="">— Select Rank —</option>
                                                <?php foreach (($allranks ?? []) as $r): ?>
                                                    <?php $rval = (float)($r->rank_value ?? 0); $isLower = $rval < $currentRankVal; ?>
                                                    <option value="<?= esc($r->rank_id) ?>"
                                                            data-rval="<?= $rval ?>"
                                                            <?= ($user['rank_id'] == $r->rank_id) ? 'selected' : '' ?>
                                                            <?= $isLower ? 'disabled class="rank-opt-disabled"' : '' ?>>
                                                        <?= esc($r->rank_name) ?><?= !empty($r->rank_value) ? ' ('.$r->rank_value.'%)' : '' ?><?= $isLower ? ' ↓ (cannot downgrade)' : '' ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="rank-downgrade-warn" id="rank-warn-inline">
                                            <i class="uil uil-exclamation-triangle"></i>
                                            Rank cannot be downgraded. Please select a rank equal to or higher than the current rank.
                                        </div>
                                        <button type="submit" class="btn-primary-custom">
                                            <i class="uil uil-save"></i> Update Rank
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <?php endif; // end: hide rank management for rejected users ?>

                            <!-- Role Actions — only shown when admin AND verified >= 2 AND not [5,7,8,9] -->
                            <?php
                            $uv  = (int)($user['verified'] ?? 0);
                            $showAdminActions = (strtolower(esc(session('role_name'))) == 'admin')
                                             && ($uv >= 2)
                                             && (!in_array($uv, [5, 7, 8, 9]));
                            if ($showAdminActions):
                            ?>
                            <div class="pf-card">
                                <div class="pf-card-head">
                                    <h4 class="pf-card-title"><span class="ct-icon"><i class="uil uil-user-cog"></i></span> Role Actions</h4>
                                </div>
                                <div class="pf-card-body">
                                    <p style="font-size:.83rem;color:var(--muted);margin-bottom:16px;">Assign special roles to this user.</p>
                                    <div class="d-flex flex-wrap gap-2">
                                        <form method="POST" action="<?= site_url('profile/markcompany') ?>" id="form-markcompany" data-cf="company">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="selectedId" value="<?= $user['id'] ?>">
                                            <button type="submit" class="btn-outline-custom" style="font-size:.8rem;padding:8px 16px;">
                                                <i class="uil uil-building"></i> Make Company User
                                            </button>
                                        </form>
                                        <form method="POST" action="<?= site_url('profile/markaccounts') ?>" id="form-markaccounts" data-cf="accounts">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="accId" value="<?= $user['id'] ?>">
                                            <button type="submit" class="btn-outline-custom" style="font-size:.8rem;padding:8px 16px;">
                                                <i class="uil uil-calculator-alt"></i> Make Accounts User
                                            </button>
                                        </form>
                                        <form method="POST" action="<?= site_url('profile/markverifier') ?>" id="form-markverifier" data-cf="verifier">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="veriId" value="<?= $user['id'] ?>">
                                            <button type="submit" class="btn-outline-custom" style="font-size:.8rem;padding:8px 16px;">
                                                <i class="uil uil-user-check"></i> Make User Verifier
                                            </button>
                                        </form>
                                        <!-- Rank Upgrade triggers modal -->
                                        <button type="button" class="btn-primary-custom" data-bs-toggle="modal" data-bs-target="#updUserModel" style="font-size:.8rem;padding:8px 16px;">
                                            <i class="uil uil-arrow-growth"></i> Upgrade User Rank
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Danger Zone -->
                            <div class="pf-card" style="border-color:#fca5a5;">
                                <div class="pf-card-head" style="background:#fff5f5;border-bottom-color:#fca5a5;">
                                    <h4 class="pf-card-title" style="color:var(--red);"><span class="ct-icon" style="background:var(--red-lt);color:var(--red);"><i class="uil uil-exclamation-triangle"></i></span> Danger Zone</h4>
                                </div>
                                <div class="pf-card-body">
                                    <p style="font-size:.83rem;color:var(--muted);margin-bottom:16px;">These actions are irreversible. Proceed with caution.</p>
                                    <form method="POST" action="<?= site_url('profile/bkluser') ?>" id="form-blacklist" data-cf="blacklist">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="bklistId" value="<?= $user['id'] ?>">
                                        <button type="submit" class="btn-soft-danger">
                                            <i class="uil uil-ban"></i> Blacklist User
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <?php endif; ?>

                        </div><!-- /main admin -->
                    </div><!-- /pf-grid -->
                </div>
            </div><!-- /panel-admin -->
            <?php endif; ?>

            <!-- ════════════════════════════════════════════════════════
                 PANEL — ADDON USERS (Associates / Family Members)
            ════════════════════════════════════════════════════════ -->
            <?php if (!$hideAdminTab && $isVerified): ?>
            <div id="panel-addon" class="pf-panel">
                <div class="pf-body">

                    <!-- Header row -->
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
                        <div>
                            <h3 style="font-size:1rem;font-weight:700;color:var(--ink);margin:0;">
                                <i class="uil uil-users-alt" style="color:var(--blue);margin-right:6px;"></i>
                                Addon Users <span style="font-weight:400;color:var(--muted);">(Associates / Family Members)</span>
                            </h3>
                            <p style="font-size:.8rem;color:var(--muted);margin:4px 0 0;">
                                Members linked to this account · Share the same sponsor
                            </p>
                        </div>
                        <a href="<?= site_url('profile/addon/add/' . $user['id']) ?>"
                           class="btn-primary-custom" style="font-size:.82rem;padding:8px 18px;">
                            <i class="uil uil-user-plus"></i> Add Addon User
                        </a>
                    </div>

                    <!-- Addon users list — loaded via AJAX on tab click -->
                    <div id="addonList">
                        <div style="text-align:center;padding:40px;color:var(--faint);">
                            <i class="uil uil-spinner-alt" style="font-size:1.5rem;"></i>
                            <p style="margin-top:8px;font-size:.82rem;">Loading…</p>
                        </div>
                    </div>

                </div>
            </div><!-- /panel-addon -->
            <?php endif; ?>

            <!-- ════════════════════════════════════════════════════════
                 PANEL — ACCOUNT LEDGER (Income & Withdrawal history)
            ════════════════════════════════════════════════════════ -->
            <?php if ($canSeeAdminTabs): ?>
            <div id="panel-ledger" class="pf-panel">
                <div class="pf-body">
                    <?= view('profile/ledger_tab', [
                        'total_income'       => $total_income       ?? 0,
                        'ledger_incomes'     => $ledger_incomes     ?? [],
                        'ledger_withdrawals' => $ledger_withdrawals ?? [],
                        'ledger_withdrawn'   => $ledger_withdrawn   ?? 0,
                        'ledger_pending'     => $ledger_pending     ?? 0,
                    ]) ?>
                </div>
            </div><!-- /panel-ledger -->
            <?php endif; ?>

        </div><!-- /content -->
        <?= view('layouts/footer.php') ?>
    </div><!-- /content-page -->
</div><!-- /#wrapper -->


<!-- ══════════════════════════ REJECT MODAL ══════════════════════════ -->
<div class="modal fade" id="rejectModal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header modal-header-blue">
                <h5 class="modal-title text-white" style="font-family:var(--font);font-size:.95rem;font-weight:700;">
                    <i class="uil uil-times-circle me-2"></i>Reject User Profile
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?= site_url('profile/userRejected') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="selectedId" value="<?= $user['id'] ?>">
                <div class="modal-body" style="padding:20px;">
                    <label class="fl" style="margin-bottom:8px;">Rejection Reason *</label>
                    <textarea name="rejection_reason" class="fi" rows="4" required
                              placeholder="Explain why this profile is being rejected…"
                              style="resize:vertical;background:#fff;"><?= esc($user['rejection_reason'] ?? '') ?></textarea>
                </div>
                <div class="modal-footer" style="border-top:1px solid var(--border);padding:14px 20px;gap:8px;">
                    <button type="button" class="btn-ghost-custom" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-soft-danger"><i class="uil uil-times-circle"></i> Confirm Reject</button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- ══════════════════════════ RANK UPGRADE MODAL ══════════════════════════ -->
<div class="modal fade" id="updUserModel" tabindex="-1" aria-labelledby="updUserModelLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header modal-header-blue">
                <h5 class="modal-title text-white" id="updUserModelLabel" style="font-family:var(--font);font-size:.95rem;font-weight:700;">
                    <i class="uil uil-arrow-growth me-2"></i>Upgrade User Rank
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?= site_url('users/updusrrank') ?>" id="form-updrank-modal" data-cf="rank">
                <?= csrf_field() ?>
                <input type="hidden" name="updId" value="<?= $user['id'] ?>">
                <div class="modal-body" style="padding:20px;">
                    <p style="font-size:.83rem;color:var(--muted);margin-bottom:16px;">
                        Current rank: <strong><?= esc($rankname ?? '—') ?></strong>
                    </p>
                    <label class="fl" style="margin-bottom:8px;">Select Rank to Upgrade *</label>
                    <select name="updrank" class="fi rank-upgrade-select" data-current-val="<?= $currentRankVal ?? 0 ?>" required style="background:#fff;">
                        <option value="">— Select Rank —</option>
                        <?php foreach (($allranks ?? []) as $r): ?>
                            <?php $rval = (float)($r->rank_value ?? 0); $isLower = $rval < ($currentRankVal ?? 0); ?>
                            <option value="<?= esc($r->rank_id) ?>"
                                    data-rval="<?= $rval ?>"
                                    <?= ($user['rank_id'] == $r->rank_id) ? 'selected' : '' ?>
                                    <?= $isLower ? 'disabled' : '' ?>>
                                <?= esc($r->rank_name) ?><?= !empty($r->rank_value) ? ' — '.$r->rank_value.'%' : '' ?><?= $isLower ? ' ↓ (cannot downgrade)' : '' ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="rank-downgrade-warn" id="rank-warn-modal">
                        <i class="uil uil-exclamation-triangle"></i>
                        Rank cannot be downgraded. Please select a higher rank.
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid var(--border);padding:14px 20px;gap:8px;">
                    <button type="button" class="btn-ghost-custom" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-primary-custom"><i class="uil uil-save"></i> Upgrade Rank</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ══════════════════════════ ADDON USER ADMIN MODAL ══════════════════════════ -->
<div class="modal fade" id="addonAdminModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content" style="border-radius:14px;overflow:hidden;border:none;box-shadow:0 20px 60px rgba(15,23,42,.2);">

            <!-- Header -->
            <div class="modal-header modal-header-blue" style="padding:16px 20px;">
                <div style="display:flex;align-items:center;gap:12px;flex:1;min-width:0;">
                    <img id="vam-pic" src="" alt=""
                         style="width:44px;height:44px;border-radius:50%;border:2px solid rgba(255,255,255,.4);object-fit:cover;flex-shrink:0;background:rgba(255,255,255,.1);"
                         onerror="this.src='<?= base_url('assets/images/dummy-image-grey.jpg') ?>'">
                    <div style="min-width:0;">
                        <div id="vam-name" style="font-weight:700;font-size:.95rem;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"></div>
                        <div id="vam-sub"  style="font-size:.72rem;color:rgba(255,255,255,.7);margin-top:1px;"></div>
                    </div>
                    <span id="vam-status" style="margin-left:auto;margin-right:10px;flex-shrink:0;"></span>
                </div>
                <button type="button" class="btn-close btn-close-white ms-2" data-bs-dismiss="modal"></button>
            </div>

            <!-- Body -->
            <div class="modal-body" id="vam-body" style="padding:22px;">
                <!-- filled by JS -->
            </div>

            <!-- Footer — admin action buttons -->
            <div class="modal-footer" style="border-top:1px solid var(--border);padding:14px 20px;gap:8px;flex-wrap:wrap;">

                <!-- Reject textarea (hidden until Reject clicked) -->
                <div id="vam-reject-row" style="display:none;width:100%;margin-bottom:4px;">
                    <textarea id="vam-reject-reason" rows="2"
                              placeholder="Enter rejection reason…"
                              style="width:100%;padding:9px 12px;border:1px solid var(--border);border-radius:8px;
                                     font-size:.82rem;font-family:var(--font);resize:vertical;background:#fff;"></textarea>
                    <button id="vam-btn-do-reject" type="button"
                            style="margin-top:6px;padding:7px 18px;font-size:.8rem;font-weight:700;
                                   background:#dc2626;color:#fff;border:none;border-radius:8px;cursor:pointer;
                                   display:inline-flex;align-items:center;gap:6px;">
                        <i class="uil uil-times-circle"></i> Confirm Reject
                    </button>
                </div>

                <button id="vam-btn-delete" type="button"
                        style="padding:7px 16px;font-size:.8rem;font-weight:700;background:#fff;
                               color:#dc2626;border:1px solid #fca5a5;border-radius:8px;cursor:pointer;
                               display:inline-flex;align-items:center;gap:6px;margin-right:auto;">
                    <i class="uil uil-trash-alt"></i> Delete
                </button>

                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>

                <button id="vam-btn-reject" type="button"
                        style="padding:7px 16px;font-size:.8rem;font-weight:700;background:#fff;
                               color:#92400e;border:1px solid #fcd34d;border-radius:8px;cursor:pointer;
                               display:inline-flex;align-items:center;gap:6px;">
                    <i class="uil uil-times-circle"></i> Reject
                </button>

                <button id="vam-btn-approve" type="button"
                        style="padding:7px 18px;font-size:.8rem;font-weight:700;
                               background:var(--green);color:#fff;border:none;border-radius:8px;cursor:pointer;
                               display:inline-flex;align-items:center;gap:6px;">
                    <i class="uil uil-check-circle"></i> Approve
                </button>

            </div>
        </div>
    </div>
</div>

<!-- ══════════════════════════ CUSTOM CONFIRM DIALOG ══════════════════════════ -->
<div class="pf-backdrop" id="pfConfirmBackdrop">
    <div class="pf-cfdialog" id="pfConfirmDialog">
        <div class="pf-cfdialog-top">
            <div class="pf-cficon" id="pfCfIcon"></div>
            <div class="pf-cftitle" id="pfCfTitle"></div>
            <div class="pf-cfmsg"  id="pfCfMsg"></div>
            <div class="pf-cfbadge" id="pfCfBadge"></div>
        </div>
        <div class="pf-cfactions">
            <button class="pf-cfbtn pf-cfbtn-cancel" id="pfCfCancel">
                <i class="uil uil-times"></i> Cancel
            </button>
            <button class="pf-cfbtn pf-cfbtn-ok" id="pfCfOk"></button>
        </div>
    </div>
</div>


<!-- JS -->
<!-- <script src="<?= base_url('assets/libs/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/libs/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>  -->

<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
<script src="<?= base_url('assets/js/vendor.min.js') ?>"></script>
<script src="<?= base_url('assets/js/app.js?v=20261026') ?>"></script>

<script>
/* ── Tab Switcher ── */
function pfTab(name, btn) {
    document.querySelectorAll('.pf-panel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.pf-tab').forEach(t => t.classList.remove('active'));
    const panel = document.getElementById('panel-' + name);
    if (panel) panel.classList.add('active');
    if (btn)   btn.classList.add('active');
}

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

/* ── PAN uppercase ── */
function isNumberKey(evt) {
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    return !(charCode > 31 && (charCode < 48 || charCode > 57));
}

/* ══════════════════════════════════════════════════════
   CUSTOM CONFIRM DIALOG ENGINE
══════════════════════════════════════════════════════ */
const CF_CONFIGS = {
    approve: {
        type:    'cf-green',
        icon:    '<i class="uil uil-check-circle"></i>',
        title:   'Approve this User?',
        msg:     'This will mark the user as verified and activate their account.',
        badge:   '<i class="uil uil-user-check"></i> Approve User',
        okIcon:  '<i class="uil uil-check-circle"></i>',
        okLabel: 'Yes, Approve',
    },
    rank: {
        type:    'cf-blue',
        icon:    '<i class="uil uil-arrow-growth"></i>',
        title:   'Upgrade User Rank?',
        msg:     'The selected rank will be assigned to this user immediately.',
        badge:   '<i class="uil uil-award"></i> Rank Upgrade',
        okIcon:  '<i class="uil uil-save"></i>',
        okLabel: 'Yes, Upgrade',
    },
    company: {
        type:    'cf-warn',
        icon:    '<i class="uil uil-building"></i>',
        title:   'Assign Company Role?',
        msg:     "This will grant the user a Company User role. This changes their account type.",
        badge:   '<i class="uil uil-building"></i> Company User',
        okIcon:  '<i class="uil uil-check"></i>',
        okLabel: 'Yes, Assign',
    },
    accounts: {
        type:    'cf-warn',
        icon:    '<i class="uil uil-calculator-alt"></i>',
        title:   'Assign Accounts Role?',
        msg:     'This will grant the user access to the Accounts module.',
        badge:   '<i class="uil uil-calculator-alt"></i> Accounts User',
        okIcon:  '<i class="uil uil-check"></i>',
        okLabel: 'Yes, Assign',
    },
    verifier: {
        type:    'cf-warn',
        icon:    '<i class="uil uil-user-check"></i>',
        title:   'Assign Verifier Role?',
        msg:     'This user will be able to verify other user profiles.',
        badge:   '<i class="uil uil-user-check"></i> User Verifier',
        okIcon:  '<i class="uil uil-check"></i>',
        okLabel: 'Yes, Assign',
    },
    blacklist: {
        type:    'cf-danger',
        icon:    '<i class="uil uil-ban"></i>',
        title:   'Blacklist this User?',
        msg:     'This will deactivate the account. The user will not be able to log in until reinstated.',
        badge:   '<i class="uil uil-exclamation-triangle"></i> Irreversible Action',
        okIcon:  '<i class="uil uil-ban"></i>',
        okLabel: 'Yes, Blacklist',
    },
};

let _pendingForm = null;

function pfConfirm(cfKey, formEl) {
    const cfg = CF_CONFIGS[cfKey];
    if (!cfg) { formEl.submit(); return; }

    const backdrop = document.getElementById('pfConfirmBackdrop');
    const dialog   = document.getElementById('pfConfirmDialog');

    // Reset type classes
    dialog.className = 'pf-cfdialog ' + cfg.type;
    document.getElementById('pfCfIcon').innerHTML  = cfg.icon;
    document.getElementById('pfCfTitle').textContent = cfg.title;
    document.getElementById('pfCfMsg').textContent   = cfg.msg;
    document.getElementById('pfCfBadge').innerHTML   = cfg.badge;
    document.getElementById('pfCfOk').innerHTML      = cfg.okIcon + ' ' + cfg.okLabel;

    _pendingForm = formEl;
    backdrop.classList.add('open');
    document.body.style.overflow = 'hidden';
}

document.getElementById('pfCfOk').addEventListener('click', () => {
    if (_pendingForm) {
        document.getElementById('pfConfirmBackdrop').classList.remove('open');
        document.body.style.overflow = '';
        _pendingForm.submit();
        _pendingForm = null;
    }
});

function closePfConfirm() {
    document.getElementById('pfConfirmBackdrop').classList.remove('open');
    document.body.style.overflow = '';
    _pendingForm = null;
}

document.getElementById('pfCfCancel').addEventListener('click', closePfConfirm);
document.getElementById('pfConfirmBackdrop').addEventListener('click', function(e) {
    if (e.target === this) closePfConfirm();
});
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closePfConfirm();
});

// Wire up all forms with data-cf attribute
document.querySelectorAll('form[data-cf]').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        pfConfirm(this.dataset.cf, this);
    });
});

/* ══════════════════════════════════════════════════════
   RANK DOWNGRADE GUARD
══════════════════════════════════════════════════════ */
function initRankGuard(selectEl, warnEl, submitBtnEl) {
    if (!selectEl) return;
    const currentVal = parseFloat(selectEl.dataset.currentVal ?? 0);

    function check() {
        const chosen = selectEl.options[selectEl.selectedIndex];
        const chosenVal = chosen ? parseFloat(chosen.dataset.rval ?? 0) : NaN;
        const isDowngrade = !isNaN(chosenVal) && chosenVal < currentVal && chosenVal !== 0;

        if (warnEl)    warnEl.classList.toggle('show', isDowngrade);
        if (submitBtnEl) submitBtnEl.disabled = isDowngrade;

        // Also re-enforce disabled on the option itself (some browsers allow selecting disabled options)
        if (isDowngrade) {
            selectEl.value = '';   // reset selection
            if (warnEl) warnEl.classList.add('show');
        }
    }

    selectEl.addEventListener('change', check);
}

// Inline form guard
initRankGuard(
    document.querySelector('#form-updrank .rank-upgrade-select'),
    document.getElementById('rank-warn-inline'),
    document.querySelector('#form-updrank button[type="submit"]')
);

// Modal form guard
initRankGuard(
    document.querySelector('#form-updrank-modal .rank-upgrade-select'),
    document.getElementById('rank-warn-modal'),
    document.querySelector('#form-updrank-modal button[type="submit"]')
);

// Also block the pfConfirm from firing for rank forms if somehow a lower rank is selected
const _origPfConfirm = pfConfirm;
window.pfConfirm = function(cfKey, formEl) {
    if (cfKey === 'rank') {
        const sel = formEl.querySelector('.rank-upgrade-select');
        if (sel) {
            const currentVal = parseFloat(sel.dataset.currentVal ?? 0);
            const chosen = sel.options[sel.selectedIndex];
            const chosenVal = chosen ? parseFloat(chosen.dataset.rval ?? 0) : NaN;
            if (!isNaN(chosenVal) && chosenVal < currentVal) {
                const w = formEl.querySelector('.rank-downgrade-warn') || document.getElementById('rank-warn-modal');
                if (w) w.classList.add('show');
                return; // block
            }
        }
    }
    _origPfConfirm(cfKey, formEl);
};

/* ══════════════════════════════════════════════════════
   ADDON USERS PANEL — admin view, modal on card click
══════════════════════════════════════════════════════ */
const _VBASE  = '<?= base_url() ?>';
const _VDUMMY = '<?= base_url('assets/images/dummy-image-grey.jpg') ?>';
const _VSTMAP = {
    '0': { label:'Pending',  bg:'#fef3c7', color:'#92400e', border:'#fcd34d', icon:'⏳' },
    '1': { label:'Approved', bg:'#d1fae5', color:'#065f46', border:'#6ee7b7', icon:'✓'  },
    '5': { label:'Rejected', bg:'#fee2e2', color:'#991b1b', border:'#fca5a5', icon:'✗'  },
};

let _vAddonLoaded = false;
let _vAddonCache  = {};

function _vaEsc(s) {
    if (!s) return '';
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}
function _vaDate(dt) {
    if (!dt) return '—';
    return new Date(dt).toLocaleDateString('en-IN',{day:'2-digit',month:'short',year:'numeric'});
}
function _vaImg(p) { return p ? _VBASE + p : _VDUMMY; }

function loadAddonUsers() {
    if (_vAddonLoaded) return;
    _vAddonLoaded = true;

    fetch('<?= site_url('profile/addon/foruser/' . $user['id']) ?>')
    .then(r => r.json())
    .then(res => {
        const wrap = document.getElementById('addonList');
        if (!res.data || !res.data.length) {
            wrap.innerHTML = `
                <div style="text-align:center;padding:60px 20px;background:#fff;border:1px solid var(--border);border-radius:var(--r);">
                    <i class="uil uil-users-alt" style="font-size:3rem;color:var(--faint);opacity:.35;"></i>
                    <p style="margin-top:12px;font-size:.88rem;color:var(--muted);font-weight:600;">No addon users yet.</p>
                    <p style="font-size:.78rem;color:var(--faint);">Click "Add Addon User" to associate a family member or colleague.</p>
                </div>`;
            return;
        }
        res.data.forEach(a => { _vAddonCache[a.id] = a; });

        let html = `<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px;">`;
        res.data.forEach(a => {
            const st  = _VSTMAP[String(a.verified)] || _VSTMAP['0'];
            const pic = _vaImg(a.picture);
            html += `
            <div onclick="openAddonAdminModal(${a.id})"
                 style="background:#fff;border:1px solid var(--border);border-radius:var(--r);overflow:hidden;
                        box-shadow:var(--shadow);cursor:pointer;transition:box-shadow .18s,transform .15s;"
                 onmouseenter="this.style.boxShadow='var(--shadow-md)';this.style.transform='translateY(-2px)'"
                 onmouseleave="this.style.boxShadow='var(--shadow)';this.style.transform=''">
                <div style="display:flex;align-items:center;gap:14px;padding:16px;">
                    <img src="${pic}" onerror="this.src='${_VDUMMY}'"
                         style="width:52px;height:52px;border-radius:50%;object-fit:cover;border:2px solid var(--border);flex-shrink:0;">
                    <div style="flex:1;min-width:0;">
                        <div style="font-weight:700;font-size:.9rem;color:var(--ink);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                            ${_vaEsc(a.first_name+' '+a.last_name)}</div>
                        <div style="font-size:.75rem;color:var(--muted);margin-top:1px;">${_vaEsc(a.email)}</div>
                        <div style="font-size:.75rem;color:var(--muted);">${_vaEsc(a.mobile)}</div>
                    </div>
                    <span style="font-size:.68rem;font-weight:700;padding:4px 10px;border-radius:20px;
                                 background:${st.bg};color:${st.color};border:1px solid ${st.border};white-space:nowrap;flex-shrink:0;">
                        ${st.icon} ${st.label}
                    </span>
                </div>
                <div style="background:#f8fafc;border-top:1px solid var(--border);padding:10px 16px;
                            display:flex;align-items:center;justify-content:space-between;">
                    <span style="font-size:.75rem;color:var(--muted);">
                        <strong style="color:var(--ink);">${_vaEsc(a.relation)}</strong>
                        &nbsp;·&nbsp; ${_vaDate(a.created_at)}
                    </span>
                    <span style="font-size:.75rem;font-weight:700;color:var(--blue);">
                        View &amp; Manage <i class="uil uil-angle-right"></i>
                    </span>
                </div>
                ${a.verified == 5 ? `<div style="background:#fee2e2;padding:6px 16px;font-size:.73rem;color:#991b1b;border-top:1px solid #fca5a5;">
                    ✗ ${_vaEsc(a.rejection_reason||'Rejected')}</div>` : ''}
            </div>`;
        });
        html += '</div>';
        wrap.innerHTML = html;
    })
    .catch(() => {
        document.getElementById('addonList').innerHTML =
            '<div class="pf-alert al-danger"><span>❌</span><div>Failed to load addon users. Please refresh.</div></div>';
    });
}

/* ── Open admin modal for an addon user ── */
let _vaCurrentId = null;

function openAddonAdminModal(id) {
    const a = _vAddonCache[id];
    if (!a) return;
    _vaCurrentId = id;
    const st = _VSTMAP[String(a.verified)] || _VSTMAP['0'];

    // Header
    document.getElementById('vam-pic').src = _vaImg(a.picture);
    document.getElementById('vam-name').textContent = a.first_name + ' ' + a.last_name;
    document.getElementById('vam-sub').textContent  = a.relation + ' · ' + (a.email || '');
    document.getElementById('vam-status').innerHTML =
        `<span style="font-size:.68rem;font-weight:700;padding:3px 10px;border-radius:20px;
                      background:${st.bg};color:${st.color};border:1px solid ${st.border};">${st.icon} ${st.label}</span>`;

    // Show/hide action buttons based on status
    const isApproved = String(a.verified) === '1';
    const isPending  = String(a.verified) === '0';
    const isRejected = String(a.verified) === '5';
    document.getElementById('vam-btn-approve').style.display = (isPending || isRejected) ? 'inline-flex' : 'none';
    document.getElementById('vam-btn-reject').style.display  = (isPending || isApproved) ? 'inline-flex' : 'none';
    document.getElementById('vam-reject-row').style.display  = 'none';

    // Helpers
    const row = (label, val) => `
        <div class="col-6 col-md-4" style="margin-bottom:14px;">
            <div style="font-size:.62rem;text-transform:uppercase;letter-spacing:.5px;color:var(--faint);margin-bottom:2px;">${label}</div>
            <div style="font-size:.85rem;font-weight:600;color:var(--ink);">${_vaEsc(val||'—')}</div>
        </div>`;

    const docThumb = (src, lbl) => !src ? '' : `
        <div class="col-6 col-sm-3" style="margin-bottom:12px;">
            <div style="font-size:.62rem;text-transform:uppercase;letter-spacing:.4px;color:var(--faint);margin-bottom:5px;">${lbl}</div>
            <img src="${_VBASE+src}" onclick="openDocLightbox('${_VBASE+src}','${lbl}')"
                 style="width:100%;height:85px;object-fit:contain;background:#f8fafc;
                        border:1px solid var(--border);border-radius:8px;cursor:zoom-in;"
                 onerror="this.parentElement.innerHTML='<div style=\'height:85px;display:flex;align-items:center;justify-content:center;background:#f8fafc;border:1px solid var(--border);border-radius:8px;font-size:.72rem;color:var(--faint);\'>Not available</div>'">
        </div>`;

    const sectionHead = (icon, title) => `
        <div style="font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.7px;
                    color:var(--blue);display:flex;align-items:center;gap:8px;margin:0 0 14px;">
            <i class="uil ${icon}"></i> ${title}
            <span style="flex:1;height:1px;background:var(--blue-lt);"></span>
        </div>`;

    const aadharFmt = a.aadhar ? a.aadhar.replace(/(\d{4})(\d{4})(\d{4})/,'$1 $2 $3') : '';
    const dobFmt    = a.date_birth ? new Date(a.date_birth).toLocaleDateString('en-IN',{day:'2-digit',month:'short',year:'numeric'}) : '';

    document.getElementById('vam-body').innerHTML = `
        ${sectionHead('uil-user','Personal Details')}
        <div class="row g-0 mb-3">
            ${row('First Name', a.first_name)}
            ${row('Last Name',  a.last_name)}
            ${row('Date of Birth', dobFmt)}
            ${row('Gender',    a.gender)}
            ${row('Email',     a.email)}
            ${row('Mobile',    a.mobile)}
        </div>

        ${sectionHead('uil-id-card','KYC Details')}
        <div class="row g-0 mb-3">
            ${row('Aadhaar', aadharFmt)}
            ${row('PAN Card', a.pancard)}
        </div>

        ${sectionHead('uil-map-pin-alt','Address')}
        <div class="row g-0 mb-3">
            ${row('Street',  a.address)}
            ${row('City',    a.city)}
            ${row('State',   a.state)}
            ${row('Pincode', a.pincode)}
            ${row('Country', a.country||'IN')}
        </div>

        ${(a.aadharfimage||a.aadharbimage||a.panimage||a.picture) ? `
        ${sectionHead('uil-folder-open','Documents — click to enlarge')}
        <div class="row g-0 mb-2">
            ${docThumb(a.picture,      'Profile Photo')}
            ${docThumb(a.aadharfimage, 'Aadhaar Front')}
            ${docThumb(a.aadharbimage, 'Aadhaar Back')}
            ${docThumb(a.panimage,     'PAN Card')}
        </div>` : ''}

        ${a.verified == 5 && a.rejection_reason ? `
        <div style="background:#fee2e2;border:1px solid #fca5a5;border-radius:8px;padding:12px 16px;font-size:.82rem;color:#991b1b;margin-top:4px;">
            <strong>Rejection Reason:</strong> ${_vaEsc(a.rejection_reason)}
        </div>` : ''}
        ${a.notes ? `
        <div style="background:#f8fafc;border:1px solid var(--border);border-radius:8px;padding:12px 16px;font-size:.82rem;color:var(--body);margin-top:8px;">
            <strong>Notes:</strong> ${_vaEsc(a.notes)}
        </div>` : ''}
    `;

    new bootstrap.Modal(document.getElementById('addonAdminModal')).show();
}

/* ── Reject textarea toggle ── */
document.getElementById('vam-btn-reject').addEventListener('click', function() {
    const row = document.getElementById('vam-reject-row');
    row.style.display = row.style.display === 'none' ? 'block' : 'none';
    if (row.style.display === 'block') document.getElementById('vam-reject-reason').focus();
});

/* ── CSRF helper ── */
function _vaGetCsrf() {
    const el = document.querySelector('input[name^="csrf_"]');
    return el ? { name: el.name, value: el.value } : null;
}

/* ── Approve ── */
document.getElementById('vam-btn-approve').addEventListener('click', function() {
    const id = _vaCurrentId; if (!id) return;
    const csrf = _vaGetCsrf();
    if (!csrf) { alert('CSRF token missing. Please refresh.'); return; }
    const btn = this;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Approving…';
    const data = new FormData();
    data.append('id', id);
    data.append(csrf.name, csrf.value);
    fetch('<?= site_url('profile/addon/approve') ?>', { method:'POST', body:data })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            // update local cache + badge
            _vAddonCache[id].verified = 1;
            // refresh CSRF
            if (res.csrf_hash && csrf.name) document.querySelector(`input[name="${csrf.name}"]`).value = res.csrf_hash;
            bootstrap.Modal.getInstance(document.getElementById('addonAdminModal'))?.hide();
            // reload panel
            _vAddonLoaded = false;
            document.getElementById('addonList').innerHTML = '<div style="text-align:center;padding:30px;color:var(--faint);"><i class="uil uil-spinner-alt"></i></div>';
            loadAddonUsers();
            // update count badge
            _vaUpdateCountBadge(-1, 1);
        } else { alert(res.message || 'Approve failed.'); btn.disabled = false; btn.innerHTML = '<i class="uil uil-check-circle"></i> Approve'; }
    })
    .catch(() => { alert('Request failed.'); btn.disabled = false; btn.innerHTML = '<i class="uil uil-check-circle"></i> Approve'; });
});

/* ── Reject ── */
document.getElementById('vam-btn-do-reject').addEventListener('click', function() {
    const id = _vaCurrentId; if (!id) return;
    const reason = document.getElementById('vam-reject-reason').value.trim();
    if (!reason) { document.getElementById('vam-reject-reason').focus(); return; }
    const csrf = _vaGetCsrf();
    if (!csrf) { alert('CSRF token missing.'); return; }
    const btn = this;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Rejecting…';
    const data = new FormData();
    data.append('id', id); data.append('rejection_reason', reason); data.append(csrf.name, csrf.value);
    fetch('<?= site_url('profile/addon/reject') ?>', { method:'POST', body:data })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            _vAddonCache[id].verified = 5;
            _vAddonCache[id].rejection_reason = reason;
            if (res.csrf_hash) document.querySelector(`input[name="${csrf.name}"]`).value = res.csrf_hash;
            bootstrap.Modal.getInstance(document.getElementById('addonAdminModal'))?.hide();
            _vAddonLoaded = false;
            document.getElementById('addonList').innerHTML = '<div style="text-align:center;padding:30px;color:var(--faint);"><i class="uil uil-spinner-alt"></i></div>';
            loadAddonUsers();
        } else { alert(res.message || 'Reject failed.'); btn.disabled = false; btn.innerHTML = '<i class="uil uil-times-circle"></i> Confirm Reject'; }
    })
    .catch(() => { alert('Request failed.'); btn.disabled = false; btn.innerHTML = '<i class="uil uil-times-circle"></i> Confirm Reject'; });
});

/* ── Delete ── */
document.getElementById('vam-btn-delete').addEventListener('click', function() {
    const id = _vaCurrentId; if (!id) return;
    if (!confirm('Permanently delete this addon user? This cannot be undone.')) return;
    const csrf = _vaGetCsrf();
    if (!csrf) { alert('CSRF token missing.'); return; }
    const btn = this;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Deleting…';
    const data = new FormData();
    data.append('id', id); data.append(csrf.name, csrf.value);
    fetch('<?= site_url('profile/addon/delete') ?>', { method:'POST', body:data })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            delete _vAddonCache[id];
            if (res.csrf_hash) document.querySelector(`input[name="${csrf.name}"]`).value = res.csrf_hash;
            bootstrap.Modal.getInstance(document.getElementById('addonAdminModal'))?.hide();
            _vAddonLoaded = false;
            document.getElementById('addonList').innerHTML = '<div style="text-align:center;padding:30px;color:var(--faint);"><i class="uil uil-spinner-alt"></i></div>';
            loadAddonUsers();
            _vaUpdateCountBadge(-1, 0);
        } else { alert(res.message || 'Delete failed.'); btn.disabled = false; btn.innerHTML = '<i class="uil uil-trash-alt"></i> Delete'; }
    })
    .catch(() => { alert('Request failed.'); btn.disabled = false; btn.innerHTML = '<i class="uil uil-trash-alt"></i> Delete'; });
});

/* ── Update addon count badge on tab button ── */
function _vaUpdateCountBadge(delta, forceCount) {
    const tabBtn = document.getElementById('tab-addon');
    if (!tabBtn) return;
    let badge = tabBtn.querySelector('span[data-addon-count]');
    const current = Object.keys(_vAddonCache).length;
    const newCount = typeof forceCount !== 'undefined' ? current : Math.max(0, current + delta);
    if (newCount > 0) {
        if (!badge) {
            badge = document.createElement('span');
            badge.setAttribute('data-addon-count','1');
            badge.style.cssText = 'background:var(--blue);color:#fff;border-radius:20px;padding:1px 7px;font-size:.62rem;font-weight:800;margin-left:2px;';
            tabBtn.appendChild(badge);
        }
        badge.textContent = Object.keys(_vAddonCache).length;
    } else if (badge) { badge.remove(); }
}

// Hook pfTab to trigger lazy-load when addon tab is clicked
const _origPfTabBase = pfTab;
pfTab = function(name, btn) {
    _origPfTabBase(name, btn);
    if (name === 'addon') loadAddonUsers();
};

// Auto-activate addon tab if ?tab=addon in URL
document.addEventListener('DOMContentLoaded', function() {
    const params = new URLSearchParams(window.location.search);
    if (params.get('tab') === 'addon') {
        const tabBtn = document.getElementById('tab-addon');
        if (tabBtn) tabBtn.click();
    }
});

/* ── Hover-to-enlarge doc images ── */
document.addEventListener('DOMContentLoaded', () => {
    const thumbnails = document.querySelectorAll('.thumbnail-image');
    let hoverTimeout;

    thumbnails.forEach(thumbnail => {
        const showEnlargedImage = () => {
            const fullImageUrl = thumbnail.getAttribute('data-full-src');
            if (!fullImageUrl) return;

            const modalDiv = document.createElement('div');
            modalDiv.className = 'modal fade';
            modalDiv.id = 'enlargedImageModal';
            modalDiv.setAttribute('tabindex', '-1');
            modalDiv.setAttribute('aria-hidden', 'true');
            modalDiv.innerHTML = `
                <div class="modal-dialog modal-xl modal-dialog-centered">
                    <div class="modal-content bg-transparent border-0">
                        <div class="modal-body p-0 d-flex justify-content-center">
                            <div class="position-relative">
                                <img src="${fullImageUrl}" class="img-fluid rounded-3"
                                     onerror="this.src='https://placehold.co/1200x800/94a3b8/0f172a?text=Image+Not+Found';this.onerror=null;">
                                <button type="button" class="btn-close position-absolute top-0 end-0 m-3 bg-white rounded-circle p-3 shadow-lg border border-2 border-black"
                                        data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                        </div>
                    </div>
                </div>`;
            document.body.appendChild(modalDiv);
            const modal = new bootstrap.Modal(modalDiv);
            modal.show();
            modalDiv.addEventListener('hidden.bs.modal', () => modalDiv.remove());
        };

        thumbnail.addEventListener('mouseenter', () => {
            if (hoverTimeout) clearTimeout(hoverTimeout);
            hoverTimeout = setTimeout(showEnlargedImage, 300);
        });
        thumbnail.addEventListener('mouseleave', () => {
            if (hoverTimeout) clearTimeout(hoverTimeout);
        });
    });
});
</script>



</body>
</html>