<?php
// secure_doc_url() lives in app/Helpers/upload_helper.php. Loaded here
// rather than relying on BaseController::$helpers: a view that calls a
// helper must not depend on which controller happened to render it.
helper('upload');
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
   ANGC Infra VIEW USER  ·  Matches profile/index.php design
═══════════════════════════════════════════════════════════ */
:root {
    --ink:         #0f172a;
    --body:        #334155;
    --muted:       #64748b;
    --faint:       #94a3b8;
    --border:      #e2e8f0;
    --bg:          #f1f5f9;
    --surface:     #ffffff;

    --blue:        #333333;
    --blue-lt:     #fdeee9;
    --blue-dk:     #d94a2b;
    --blue-mid:    #333333;

    --green:       #43a88f;
    --green-lt:    #e7f6f1;
    --amber:       #e2b84d;
    --amber-lt:    #fbf3dd;
    --red:         #dd5c7a;
    --red-lt:      #fdecf0;
    --sky:         #333333;
    --sky-lt:      #f0f0f0;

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
    background: linear-gradient(135deg, #1e1b4b 0%, #312e81 40%, #d94a2b 70%, #333333 100%);
    position: relative; overflow: hidden;
    padding: 36px 32px 28px;
}
.pf-hero::before {
    content: ''; position: absolute; inset: 0; pointer-events: none;
    background:
        radial-gradient(ellipse 55% 120% at 5% 60%, rgba(51,51,51,.30) 0%, transparent 65%),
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
.chip-verified { background: rgba(67,168,143,.25); color: #6ee7b7; border: 1px solid rgba(110,231,183,.3); }
.chip-pending  { background: rgba(226, 184, 77,.25);  color: #f0dba3; border: 1px solid rgba(252,211,77,.3); }
.chip-rejected { background: rgba(221,92,122,.25);   color: #f6c3cf; border: 1px solid rgba(252,165,165,.3); }
.chip-default  { background: rgba(255,255,255,.12);  color: rgba(255,255,255,.85); border: 1px solid rgba(255,255,255,.2); }
.chip-gst      { background: rgba(56,189,248,.2);   color: #7dd3fc; border: 1px solid rgba(125,211,252,.3); }
.chip-broker   { background: rgba(192,132,252,.2);   color: #e9d5ff; border: 1px solid rgba(233,213,255,.3); }
.pf-header-actions { display: flex; align-items: center; gap: 10px; flex-shrink: 0; margin-left: auto; }

/* ── USER INFO — CREDIT CARD ── */
.pf-cc {
    position: relative; width: 100%; max-width: 500px;
    border-radius: 16px; padding: 20px 22px 18px; color: #fff;
    /* same card the member sees on his own profile (angc-member.css), for every member type */
    background:
        radial-gradient(circle at 88% -10%, rgba(191, 224, 251, .42), transparent 52%),
        radial-gradient(circle at -8% 112%, rgba(207, 190, 238, .34), transparent 50%),
        linear-gradient(135deg, #2c2d32 0%, #1b1c1f 48%, #0e0e10 100%);
    border: 1px solid rgba(255, 255, 255, .14);
    box-shadow: 0 18px 40px rgba(28, 28, 30, .28);
    overflow: hidden;
}
.pf-cc-sheen { position: absolute; top: -60%; left: -25%; width: 55%; height: 220%; background: linear-gradient(110deg, transparent 20%, rgba(255, 255, 255, .12), transparent 60%); transform: rotate(18deg); pointer-events: none; }
.pf-cc-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; margin-bottom: 16px; position: relative; z-index: 1; }
.pf-cc-chip { width: 44px; height: 32px; border-radius: 7px; flex-shrink: 0; background: #EAD58A; box-shadow: inset 0 0 0 1px rgba(0,0,0,.15); position: relative; }
.pf-cc-chip::before, .pf-cc-chip::after { content:''; position:absolute; left:6px; right:6px; height:1px; background: rgba(0,0,0,.22); }
.pf-cc-chip::before { top: 11px; } .pf-cc-chip::after { top: 20px; }
.pf-cc-badges { display: flex; gap: 6px; flex-wrap: wrap; justify-content: flex-end; }
.pf-cc-badge { font-size: .64rem; font-weight: 800; letter-spacing: .4px; text-transform: uppercase; padding: 4px 10px; border-radius: 20px; display: inline-flex; align-items: center; gap: 4px; backdrop-filter: blur(3px); white-space: nowrap; }
.pf-cc-badge.is-verified { background: rgba(67,168,143,.28); color:#bfe6da; border:1px solid rgba(167,243,208,.4); }
.pf-cc-badge.is-pending  { background: rgba(226, 184, 77,.28); color:#f0dba3; border:1px solid rgba(252,211,77,.4); }
.pf-cc-badge.is-rejected { background: rgba(221,92,122,.28);  color:#f6c3cf; border:1px solid rgba(252,165,165,.4); }
.pf-cc-badge.is-default  { background: rgba(255,255,255,.16); color:#fff;   border:1px solid rgba(255,255,255,.3); }
.pf-cc-badge.is-type { background: rgba(255,255,255,.2); color: #fff; border: 1px solid rgba(255,255,255,.4); font-style: italic; letter-spacing: .6px; }
.pf-cc-number { position: relative; z-index: 1; font-family: 'DM Mono', ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 1.5rem; font-weight: 500; letter-spacing: 3px; text-shadow: 0 1px 2px rgba(0,0,0,.35); line-height: 1.1; word-break: break-word; }
.pf-cc-bottom { position: relative; z-index: 1; display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-top: 14px; }
.pf-cc-holder { min-width: 0; display: flex; align-items: center; gap: 14px; flex: 1; }
.pf-cc-holder-text { min-width: 0; }
.pf-cc-cap { font-size: .58rem; text-transform: uppercase; letter-spacing: 1.2px; color: rgba(255,255,255,.55); margin-bottom: 3px; }
.pf-cc-name { font-size: 1.02rem; font-weight: 700; line-height: 1.15; }
.pf-cc-avatar { width: 58px; height: 58px; border-radius: 50%; border: 2px solid rgba(255,255,255,.85); object-fit: cover; display: block; background: rgba(255,255,255,.2); box-shadow: 0 4px 14px rgba(0,0,0,.35); flex-shrink: 0; }
.pf-cc-meta { text-align: right; flex-shrink: 0; }
.pf-cc-rank { font-size: .82rem; font-weight: 700; line-height: 1.2; }
.pf-cc-pct { display: inline-block; font-size: .72rem; font-weight: 700; color: #EAD58A; margin-left: 2px; }
.pf-cc-contact { position: relative; z-index: 1; margin-top: 14px; display: flex; flex-wrap: wrap; gap: 6px 24px; font-size: .76rem; color: rgba(255,255,255,.85); }
.pf-cc-contact > span { display: inline-flex; align-items: center; gap: 7px; min-width: 0; max-width: 100%; }
.pf-cc-contact > span > .t { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.pf-cc-contact i { flex-shrink: 0; opacity: .85; font-size: .85rem; }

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

/* Phones: stats as a 2-up grid without the desktop dividers, tighter padding. */
@media (max-width: 767.98px) {
    .pf-hero { padding: 20px 16px; }
    .pf-cc { padding: 16px 16px 14px; }
    .pf-cc-number { font-size: 1.2rem; letter-spacing: 2px; }
    .pf-stats { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; padding: 14px 16px; }
    .pf-stat { padding: 10px; margin: 0; border: 1px solid var(--border); border-radius: var(--r-sm); min-width: 0; }
    .pf-stat:last-child { border-right: 1px solid var(--border); }
    .pf-stat > div:last-child { min-width: 0; }
    .pf-stat-val { overflow-wrap: anywhere; }
    .pf-tabs { padding: 0 8px; }
    .pf-tab { padding: 12px 14px; }
    .pf-body { padding: 16px 12px 60px; }
}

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
.ref-box { background: linear-gradient(135deg, #1e1b4b, #d94a2b); border-radius: var(--r-sm); padding: 14px 16px; color: #fff; text-align: center; }
.ref-box-lbl  { font-size: .62rem; opacity: .7; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px; }
.ref-box-code { font-size: 1.25rem; font-weight: 800; letter-spacing: 6px; font-family: 'Courier New', monospace; }
.ref-box-url  { font-size: .65rem; opacity: .6; margin-top: 5px; word-break: break-all; }

/* ── ADMIN TOGGLE SWITCH (broker URL for investors) ── */
.vu-switch { position: relative; display: inline-block; width: 42px; height: 24px; flex-shrink: 0; }
.vu-switch input { opacity: 0; width: 0; height: 0; position: absolute; }
.vu-switch-track { position: absolute; inset: 0; background: #cbd5e1; border-radius: 24px; transition: background .2s; }
.vu-switch-thumb { position: absolute; top: 3px; left: 3px; width: 18px; height: 18px; background: #fff; border-radius: 50%; transition: transform .2s; box-shadow: 0 1px 3px rgba(15,23,42,.3); }
.vu-switch input:checked ~ .vu-switch-track { background: var(--blue); }
.vu-switch input:checked ~ .vu-switch-thumb { transform: translateX(18px); }
.vu-switch input:disabled ~ .vu-switch-track { opacity: .6; }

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
.db-ok  { background: rgba(67,168,143,.85); color: #fff; }
.db-mis { background: rgba(221,92,122,.75); color: #fff; }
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
.btn-primary-custom:hover { background: var(--blue-dk); transform: translateY(-1px); box-shadow: 0 6px 16px rgba(51,51,51,.3); color: #fff; }
.btn-outline-custom { background: transparent; color: var(--blue); border: 1.5px solid var(--blue); border-radius: var(--r-sm); padding: 9px 20px; font-size: .84rem; font-weight: 700; cursor: pointer; font-family: var(--font); display: inline-flex; align-items: center; gap: 7px; transition: all .2s; text-decoration: none; }
.btn-outline-custom:hover { background: var(--blue); color: #fff; }
.btn-soft-danger { background: var(--red-lt); color: var(--red); border: none; border-radius: var(--r-sm); padding: 9px 18px; font-size: .84rem; font-weight: 700; cursor: pointer; font-family: var(--font); display: inline-flex; align-items: center; gap: 6px; transition: background .2s; text-decoration: none; }
.btn-soft-danger:hover { background: #f6c3cf; color: var(--red); }
.btn-ghost-custom { background: transparent; color: var(--muted); border: 1.5px solid var(--border); border-radius: var(--r-sm); padding: 9px 18px; font-size: .84rem; font-weight: 600; cursor: pointer; font-family: var(--font); display: inline-flex; align-items: center; gap: 6px; transition: all .2s; text-decoration: none; }
.btn-ghost-custom:hover { border-color: var(--muted); color: var(--ink); }
.btn-amber-custom { background: #e2b84d; color: #fff; border: none; border-radius: var(--r-sm); padding: 10px 22px; font-size: .84rem; font-weight: 700; cursor: pointer; font-family: var(--font); display: inline-flex; align-items: center; gap: 7px; transition: background .2s, transform .15s; text-decoration: none; }
.btn-amber-custom:hover { background: #e2b84d; transform: translateY(-1px); color: #fff; }

/* ── MODAL ── */
.modal-content { border-radius: var(--r) !important; overflow: hidden; border: none !important; box-shadow: var(--shadow-lg) !important; }
.modal-header-blue { background: linear-gradient(135deg, #1e1b4b, var(--blue)) !important; color: #fff !important; }

/* ── RANK SELECT ── */
.rank-select-wrap select { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' viewBox='0 0 10 10'%3E%3Cpath fill='%2364748b' d='M5 7L0 2h10z'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 10px center; background-size: 10px; padding-right: 28px; }
.rank-upgrade-select option:disabled { color: #cbd5e1; background: #f8fafc; font-style: italic; }
.rank-downgrade-warn {
    display: none; margin-top: 10px;
    background: #fdecf0; border: 1px solid #f6c3cf; border-left: 4px solid #dd5c7a;
    border-radius: var(--r-sm); padding: 10px 14px;
    color: #b23a57; font-size: .8rem; font-weight: 600;
    align-items: center; gap: 8px;
}
.rank-downgrade-warn.show { display: flex; }
.rank-downgrade-warn i { font-size: 1rem; color: #dd5c7a; flex-shrink: 0; }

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
.cf-warn   .pf-cficon { background: #fbf3dd; color: #e2b84d; box-shadow: 0 0 0 8px #fbf3dd; }
.cf-danger .pf-cficon { background: #fdecf0; color: #dd5c7a; box-shadow: 0 0 0 8px #fdecf0; }
.cf-green  .pf-cficon { background: #e7f6f1; color: #43a88f; box-shadow: 0 0 0 8px #e7f6f1; }
.cf-blue   .pf-cficon { background: #fdeee9; color: #333333; box-shadow: 0 0 0 8px #f5f3ff; }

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
.cf-warn   .pf-cfbadge { background: #fbf3dd; color: #8a6414; }
.cf-danger .pf-cfbadge { background: #fdecf0; color: #b23a57; }
.cf-green  .pf-cfbadge { background: #e7f6f1; color: #1f7a64; }
.cf-blue   .pf-cfbadge { background: #fdeee9; color: #d94a2b; }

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
.cf-warn   .pf-cfbtn-ok { background: #e2b84d; color: #fff; box-shadow: 0 4px 14px rgba(226, 184, 77,.35); }
.cf-warn   .pf-cfbtn-ok:hover { background: #8a6414; }
.cf-danger .pf-cfbtn-ok { background: #dd5c7a; color: #fff; box-shadow: 0 4px 14px rgba(221,92,122,.35); }
.cf-danger .pf-cfbtn-ok:hover { background: #b23a57; }
.cf-green  .pf-cfbtn-ok { background: #43a88f; color: #fff; box-shadow: 0 4px 14px rgba(67,168,143,.35); }
.cf-green  .pf-cfbtn-ok:hover { background: #1f7a64; }
.cf-blue   .pf-cfbtn-ok { background: #333333; color: #fff; box-shadow: 0 4px 14px rgba(51,51,51,.35); }
.cf-blue   .pf-cfbtn-ok:hover { background: #d94a2b; }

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
.al-warn   { background: #fbf3dd; border-color: #f0dba3; color: #8a6414; border-left: 4px solid #e2b84d; }
.al-warn   .pf-alert-iw { background: #fbf3dd; color: #e2b84d; }
.al-danger { background: #fdecf0; border-color: #f6c3cf; color: #b23a57; border-left: 4px solid #dd5c7a; }
.al-danger .pf-alert-iw { background: #fdecf0; color: #dd5c7a; }
.al-info   { background: #e7f6f1; border-color: #bfe6da; color: #064e3b; border-left: 4px solid #43a88f; }
.al-info   .pf-alert-iw { background: #e7f6f1; color: #43a88f; }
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
                    <!-- User info — Credit Card format -->
                    <div class="pf-identity">
                        <div class="pf-cc">
                            <div class="pf-cc-sheen"></div>

                            <!-- Chip + type & status badges -->
                            <div class="pf-cc-top">
                                <div class="pf-cc-chip"></div>
                                <div class="pf-cc-badges">
                                    <?php if (!empty($user['broker_investor']) && $user['broker_investor'] != 'NA'): ?>
                                        <span class="pf-cc-badge is-type"><?= esc($user['broker_investor'] === 'Investor' && (int) ($user['is_sub_broker'] ?? 0) === 1 ? 'Sub-Broker' : $user['broker_investor']) ?></span>
                                    <?php endif; ?>
                                    <span class="pf-cc-badge <?= in_array($v, ['3','4','6','7','8','9','10','11']) ? 'is-verified' : ($v == '5' ? 'is-rejected' : 'is-pending') ?>">
                                        <?= in_array($v, ['3','4','6','7','8','9','10','11']) ? '✓' : ($v == '5' ? '✗' : '⏳') ?> <?= esc($verifiedLabel[0]) ?>
                                    </span>
                                    <?php if (!empty($user['status']) && $user['status'] == 'inactive'): ?>
                                        <span class="pf-cc-badge is-rejected">Blacklisted</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- 16-digit Reference Code as the card number -->
                            <div class="pf-cc-number">
                                <?php
                                    $rc = preg_replace('/\s+/', '', (string) ($user['ref_code'] ?? ''));
                                    echo $rc !== '' ? esc(trim(chunk_split($rc, 4, ' '))) : '—— —— —— ——';
                                ?>
                            </div>

                            <!-- Photo + holder + rank -->
                            <div class="pf-cc-bottom">
                                <div class="pf-cc-holder">
                                    <img class="pf-cc-avatar"
                                         src="<?= esc($user['picture'] ?? '') ?>"
                                         alt="<?= esc($user['first_name']) ?>"
                                         onerror="this.src='<?= base_url('assets/images/dummy-image-grey.jpg') ?>'">
                                    <div class="pf-cc-holder-text">
                                        <div class="pf-cc-cap">Card Holder</div>
                                        <div class="pf-cc-name"><?= esc($user['first_name']) ?> <?= esc($user['last_name']) ?></div>
                                    </div>
                                </div>
                                <div class="pf-cc-meta">
                                    <div class="pf-cc-cap">Rank</div>
                                    <div class="pf-cc-rank">
                                        <?= esc($rankname ?? 'User') ?>
                                        <?php if (!is_null($rank_value ?? null)): ?>
                                            <span class="pf-cc-pct"><?= number_format((float)$rank_value, 2) ?>%</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Contact — each on its own single row -->
                            <div class="pf-cc-contact">
                                <span><i class="uil uil-envelope"></i><span class="t"><?= esc($user['email']) ?></span></span>
                                <span><i class="uil uil-phone"></i><span class="t"><?= esc($user['mobile']) ?></span></span>
                            </div>
                        </div>
                    </div>

                    <!-- Admin Actions (desktop) -->
                    <div class="pf-header-actions d-none d-lg-flex flex-wrap">
                        <?php if ($v == '1'): ?>
                            <!-- Verify / Reject buttons -->
                            <form method="POST" action="<?= site_url('profile/userVerified') ?>" class="d-inline" id="form-approve-hero" data-cf="approve">
                                <?= csrf_field() ?>
                                <input type="hidden" name="selectedId" value="<?= $user['id'] ?>">
                                <button type="submit" class="btn-primary-custom" style="background:#43a88f;box-shadow:0 4px 14px rgba(67,168,143,.4);">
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
                <?php
                    // Same rule as the member's own profile and the admin RERA list.
                    $reraNo   = trim((string) ($user['rera_agent_no'] ?? ''));
                    $showRera = strtolower((string) ($user['broker_investor'] ?? '')) === 'broker'
                        || (int) ($user['is_sub_broker'] ?? 0) === 1
                        || (float) ($total_income ?? 0) > 0
                        || $reraNo !== '';
                ?>
                <?php if ($showRera): ?>
                <div class="pf-stat">
                    <div class="pf-stat-icon"><i class="uil uil-award"></i></div>
                    <div>
                        <?php if ($reraNo !== ''): ?>
                            <div class="pf-stat-val" style="font-size:1rem;word-break:break-all;"><?= esc($reraNo) ?></div>
                        <?php else: ?>
                            <div class="pf-stat-val" style="font-size:1rem;color:#b23a57;">Not added</div>
                        <?php endif; ?>
                        <div class="pf-stat-lbl">RERA Agent No.</div>
                    </div>
                </div>
                <?php endif; ?>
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
                    <?php endif; ?>
                    <?php if ($canSeeAdminTabs):
                        $ledgerCount = count($ledger['debit'] ?? []) + count($ledger['credit'] ?? []) + count($ledger['purchases'] ?? []);
                    ?>
                    <button class="pf-tab" onclick="pfTab('ledger',this)" id="tab-ledger">
                        <i class="uil uil-book-open"></i> Account Ledger
                        <?php if ($ledgerCount > 0): ?>
                            <span style="background:var(--blue);color:#fff;border-radius:20px;padding:1px 7px;font-size:.62rem;font-weight:800;margin-left:2px;"><?= $ledgerCount ?></span>
                        <?php endif; ?>
                    </button>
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
                            <?php
                                // ── Broker vs Investor referral URLs ─────────────
                                // Visibility rules:
                                //   Broker   → Broker URL + Investor URL (always)
                                //   Investor → Investor URL always; Broker URL only
                                //              when an admin has enabled it via the
                                //              toggle below (broker_url_enabled).
                                $vuOwnerType    = strtolower((string) ($myBrokerInvestor ?? 'NA'));
                                $vuIsInvestor   = ($vuOwnerType === 'investor');
                                $vuBrokerOn     = (int) ($user['broker_url_enabled'] ?? 0) === 1;
                                $vuShowBroker   = ($vuOwnerType === 'broker') || ($vuIsInvestor && $vuBrokerOn);
                                $vuShowInvestor = in_array($vuOwnerType, ['broker', 'investor'], true);

                                $vuPrefBr = (string) ($shortUrlPrefixBroker   ?? 'a'); // /a/<slug>
                                $vuPrefIn = (string) ($shortUrlPrefixInvestor ?? 'b'); // /b/<slug>

                                $vuShort     = (string) ($myShortCode ?? '');
                                $vuBrokerUrl   = $vuShort !== '' ? site_url($vuPrefBr . '/' . $vuShort) : '';
                                $vuInvestorUrl = $vuShort !== '' ? site_url($vuPrefIn . '/' . $vuShort) : '';

                                // Admin (Admin/Accounts/Verifier/Accounts B) may toggle the
                                // Broker URL for Investor users.
                                $vuCanToggle = ($canSeeAdminTabs ?? false) && $vuIsInvestor;
                                // Render the Broker row whenever it should be visible OR an
                                // admin can toggle it — so the AJAX toggle can reveal/hide it
                                // without a full page reload.
                                $vuRenderBrokerRow = $vuBrokerUrl !== '' && ($vuShowBroker || $vuCanToggle);
                            ?>
                            <div class="pf-card">
                                <div class="pf-card-body" style="padding:14px;">
                                    <div class="ref-box">
                                        <div class="ref-box-lbl">Referral Code</div>
                                        <div class="ref-box-code"><?= chunk_split(esc($user['ref_code']), 4, ' ') ?></div>
                                        <?php if (!empty($ref)): ?>
                                            <div class="ref-box-url"><?= esc($ref) ?></div>
                                        <?php endif; ?>
                                    </div>

                                    <?php if ($vuRenderBrokerRow || ($vuShowInvestor && $vuInvestorUrl !== '')): ?>
                                    <!-- Broker / Investor referral links -->
                                    <div style="margin-top:12px;display:flex;flex-direction:column;gap:8px;">
                                        <?php if ($vuRenderBrokerRow): ?>
                                        <div id="vuBrokerUrlRow" style="<?= $vuShowBroker ? 'display:flex' : 'display:none' ?>;align-items:center;gap:8px;flex-wrap:wrap;padding:8px 10px;background:#fbf3dd;border:1px solid #f0dba3;border-radius:var(--r-sm);">
                                            <span style="font-size:.62rem;font-weight:700;color:#8a6414;background:#f0dba3;padding:2px 8px;border-radius:20px;letter-spacing:.4px;text-transform:uppercase;"><i class="uil uil-briefcase"></i> Broker</span>
                                            <div style="flex:1;min-width:140px;font-size:.78rem;color:var(--ink);word-break:break-all;font-weight:600;"><?= esc($vuBrokerUrl) ?></div>
                                            <button type="button" class="btn-outline-custom" style="padding:4px 10px;font-size:.7rem;" onclick="vuCopyRef('<?= esc($vuBrokerUrl, 'js') ?>', this)">
                                                <i class="uil uil-copy"></i> Copy
                                            </button>
                                        </div>
                                        <?php endif; ?>

                                        <?php if ($vuShowInvestor && $vuInvestorUrl !== ''): ?>
                                        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;padding:8px 10px;background:#fdeee9;border:1px solid #fbd5cb;border-radius:var(--r-sm);">
                                            <span style="font-size:.62rem;font-weight:700;color:#d94a2b;background:#fbd5cb;padding:2px 8px;border-radius:20px;letter-spacing:.4px;text-transform:uppercase;"><i class="uil uil-chart-pie"></i> Investor</span>
                                            <div style="flex:1;min-width:140px;font-size:.78rem;color:var(--ink);word-break:break-all;font-weight:600;"><?= esc($vuInvestorUrl) ?></div>
                                            <button type="button" class="btn-outline-custom" style="padding:4px 10px;font-size:.7rem;" onclick="vuCopyRef('<?= esc($vuInvestorUrl, 'js') ?>', this)">
                                                <i class="uil uil-copy"></i> Copy
                                            </button>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php endif; ?>

                                    <?php if ($vuCanToggle): ?>
                                    <!-- Admin toggle: grant/revoke Broker URL for this investor -->
                                    <div style="margin-top:12px;padding:10px 12px;background:#f8fafc;border:1px dashed var(--border);border-radius:var(--r-sm);">
                                        <label style="display:flex;align-items:center;gap:10px;cursor:pointer;margin:0;">
                                            <span class="vu-switch">
                                                <input type="checkbox" id="vuBrokerToggle" <?= $vuBrokerOn ? 'checked' : '' ?>
                                                       data-user-id="<?= (int) $user['id'] ?>"
                                                       onchange="vuToggleBrokerUrl(this)">
                                                <span class="vu-switch-track"></span>
                                                <span class="vu-switch-thumb"></span>
                                            </span>
                                            <span style="font-size:.74rem;font-weight:600;color:var(--ink);">
                                                Show <strong>Broker</strong> referral URL to this investor
                                            </span>
                                        </label>
                                        <div id="vuBrokerToggleHint" style="font-size:.66rem;color:var(--faint);margin-top:6px;padding-left:52px;line-height:1.5;">
                                            When on, this investor can also see &amp; share the Broker referral link on their own profile.
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endif; ?>

                            <!-- Mobile actions -->
                            <div class="d-flex d-lg-none flex-wrap gap-2 mb-2">
                                <?php if ($v == '1'): ?>
                                    <form method="POST" action="<?= site_url('profile/userVerified') ?>" class="d-inline" id="form-approve-mobile" data-cf="approve">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="selectedId" value="<?= $user['id'] ?>">
                                        <button type="submit" class="btn-primary-custom" style="background:#43a88f;">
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
                                        <?php if ($showRera): ?>
                                        <div class="col-md-6">
                                            <label class="fl">RERA Agent Number</label>
                                            <div class="fi-val"><?= $reraNo !== '' ? esc($reraNo) : '<span style="color:#b23a57;">Not added</span>' ?></div>
                                        </div>
                                        <?php endif; ?>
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
                                    <h4 class="pf-card-title"><span class="ct-icon"><i class="uil uil-postcard"></i></span> KYC Details</h4>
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
                        <?php $afImg = secure_doc_url($user['aadharfimage'] ?? null, (int) $user['id'], 'aadhar-front'); ?>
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
                        <?php $abImg = secure_doc_url($user['aadharbimage'] ?? null, (int) $user['id'], 'aadhar-back'); ?>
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
                        <?php $panImg = secure_doc_url($user['panimage'] ?? null, (int) $user['id'], 'pan'); ?>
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
                                                    <?php $panUrl = str_starts_with($gstRecord['company_pan_image'], 'secure:') ? site_url('secure/gst-pan/' . (int) $gstRecord['id']) : esc(base_url($gstRecord['company_pan_image'])); ?>
                                                    <?php if ($ext === 'pdf'): ?>
                                                        <a href="<?= $panUrl ?>" target="_blank" class="btn-outline-custom" style="padding:5px 12px;font-size:.75rem;">
                                                            <i class="uil uil-file-alt"></i> View PDF
                                                        </a>
                                                    <?php else: ?>
                                                        <a href="<?= $panUrl ?>" target="_blank">
                                                            <img src="<?= $panUrl ?>" style="height:50px;border-radius:6px;border:1px solid var(--border);" alt="">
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
                                        <div class="info-icon"><i class="uil uil-sitemap"></i></div>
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

                            <!-- Pay with Income — allow this verified user to settle pending purchases from their income (kept at the top of Admin Actions) -->
                            <?php if ($isVerified):
                                $pwiOn = (int) ($user['can_pay_with_income'] ?? 0) === 1;
                            ?>
                            <div class="pf-card">
                                <div class="pf-card-head">
                                    <h4 class="pf-card-title"><span class="ct-icon"><i class="uil uil-coins"></i></span> Pay with Income</h4>
                                </div>
                                <div class="pf-card-body">
                                    <p style="font-size:.83rem;color:var(--muted);margin-bottom:14px;">
                                        Allow this user to settle a <strong>pending purchase payment</strong> from their available income.
                                        Each request still needs admin approval.
                                    </p>
                                    <div style="padding:10px 12px;background:#f8fafc;border:1px dashed var(--border);border-radius:var(--r-sm);">
                                        <label style="display:flex;align-items:center;gap:10px;cursor:pointer;margin:0;">
                                            <span class="vu-switch">
                                                <input type="checkbox" id="vuPayIncomeToggle" <?= $pwiOn ? 'checked' : '' ?>
                                                       data-user-id="<?= (int) $user['id'] ?>"
                                                       onchange="vuTogglePayIncome(this)">
                                                <span class="vu-switch-track"></span>
                                                <span class="vu-switch-thumb"></span>
                                            </span>
                                            <span style="font-size:.74rem;font-weight:600;color:var(--ink);">
                                                Allow this user to <strong>pay with income</strong>
                                            </span>
                                        </label>
                                        <div id="vuPayIncomeToggleHint" style="font-size:.66rem;color:var(--faint);margin-top:6px;padding-left:52px;line-height:1.5;">
                                            When on, a “Pay with Income” button appears on this user’s pending payment.
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endif; // end: pay with income ?>

                            <!-- Sub-broker: a broker may promote his direct investors (power off by default); an investor can be made / unmade a sub-broker -->
                            <?php
                                $sbType  = (string) ($user['broker_investor'] ?? '');
                                $sbField = $sbType === 'Broker' ? 'can_promote_sub_broker' : ($sbType === 'Investor' ? 'is_sub_broker' : '');
                            ?>
                            <?php if ($sbField !== ''):
                                $sbOn = (int) ($user[$sbField] ?? 0) === 1;
                                // a sub-broker with members below him cannot go back to investor (enforced in ProfileController::toggleSubBroker)
                                $sbLocked = $sbField === 'is_sub_broker' && $sbOn && !empty($user['ref_code'])
                                    && \Config\Database::connect()->table('users')->where('sponsor_id', $user['ref_code'])->countAllResults() > 0;
                            ?>
                            <div class="pf-card">
                                <div class="pf-card-head">
                                    <h4 class="pf-card-title"><span class="ct-icon"><i class="uil uil-sitemap"></i></span> Sub-Broker</h4>
                                </div>
                                <div class="pf-card-body">
                                    <p style="font-size:.83rem;color:var(--muted);margin-bottom:14px;">
                                        <?= $sbField === 'can_promote_sub_broker'
                                            ? 'Allow this broker to turn the investors he invited into <strong>sub-brokers</strong>, who can then add investors below them.'
                                            : 'A sub-broker gets rank, My Team, Income, Withdrawals and referral codes, so he can add investors below him.' ?>
                                    </p>
                                    <div style="padding:10px 12px;background:#f8fafc;border:1px dashed var(--border);border-radius:var(--r-sm);">
                                        <label style="display:flex;align-items:center;gap:10px;cursor:pointer;margin:0;">
                                            <span class="vu-switch">
                                                <input type="checkbox" id="vuSubBrokerToggle" <?= $sbOn ? 'checked' : '' ?> <?= $sbLocked ? 'disabled' : '' ?>
                                                       data-user-id="<?= (int) $user['id'] ?>" data-field="<?= $sbField ?>"
                                                       onchange="vuToggleSubBroker(this)">
                                                <span class="vu-switch-track"></span>
                                                <span class="vu-switch-thumb"></span>
                                            </span>
                                            <span style="font-size:.74rem;font-weight:600;color:var(--ink);">
                                                <?= $sbField === 'can_promote_sub_broker' ? 'Can make <strong>sub-brokers</strong>' : 'This investor is a <strong>sub-broker</strong>' ?>
                                            </span>
                                        </label>
                                        <div id="vuSubBrokerToggleHint" style="font-size:.66rem;color:var(--faint);margin-top:6px;padding-left:52px;line-height:1.5;"><?= $sbLocked ? 'Has members below him, so he stays a sub-broker.' : '' ?></div>
                                    </div>
                                </div>
                            </div>
                            <?php endif; // end: sub-broker ?>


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
                                                <button type="submit" class="btn-primary-custom" style="background:#43a88f;box-shadow:0 4px 14px rgba(67,168,143,.3);">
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
                            <div class="pf-card" style="border-color:#f6c3cf;">
                                <div class="pf-card-head" style="background:#fdecf0;border-bottom-color:#f6c3cf;">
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
                                        <button type="submit" class="btn-primary-custom" style="background:#43a88f;box-shadow:0 4px 14px rgba(67,168,143,.3);">
                                            <i class="uil uil-check-circle"></i> Approve &amp; Re-activate Profile
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <?php endif; ?>

                            <!-- Online KYC — admin can run PAN + bank, and assist Aadhaar (user relays OTP) -->
                            <div class="pf-card">
                                <div class="pf-card-body">
                                    <?= view('kyc/_panel', [
                                        'kycMode'      => 'admin',
                                        'kycId'        => (int) ($user['id'] ?? 0),
                                        'kycEntity'    => $user,
                                        'kycIsCompany' => (($user['entity_type'] ?? 'Individual') === 'Company'),
                                        'kycGstin'     => $gstRecord['gst_number'] ?? '',
                                        'kycBankAccounts' => $kycBankAccounts ?? [],
                                        'kycBankDriver'   => $kycBankDriver ?? '',
                                    ]) ?>
                                </div>
                            </div>

                            <?php if (strtolower((string) session()->get('role_name')) === 'admin'): ?>
                                <?= view('kyc/_manual', ['user' => $user, 'bankAccounts' => $kycBankAccounts ?? []]) ?>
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

                            <!-- Account Management — type correction + password reset (project-independent) -->
                            <?php
                                $accType   = (string) ($user['broker_investor'] ?? '');
                                $hasType   = in_array($accType, ['Broker', 'Investor'], true);
                                $hasPaid   = !empty($userHasPayments);
                                $canSwitchToBroker = $accType === 'Investor' && !$hasPaid;
                            ?>
                            <div class="pf-card">
                                <div class="pf-card-head">
                                    <h4 class="pf-card-title"><span class="ct-icon"><i class="uil uil-user-arrows"></i></span> Account Management</h4>
                                </div>
                                <div class="pf-card-body">

                                    <!-- Account type: Broker accounts are permanent; only an unpaid
                                         Investor can be corrected to Broker. -->
                                    <div style="margin-bottom:20px;">
                                        <p style="font-size:.83rem;color:var(--muted);margin-bottom:10px;">
                                            Account type:
                                            <strong><?= $hasType ? esc($accType) : 'Not set' ?></strong>
                                        </p>
                                        <?php if ($canSwitchToBroker): ?>
                                            <form method="POST" action="<?= site_url('users/switchtype') ?>"
                                                  data-confirm="This account will change from Investor to Broker."
                                                  data-confirm-title="Change account type?"
                                                  data-confirm-detail="This correction is only possible before the first payment."
                                                  data-confirm-tone="warning"
                                                  data-confirm-ok="Change to Broker">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="user_id" value="<?= (int) $user['id'] ?>">
                                                <button type="submit" class="btn-outline-custom">
                                                    <i class="uil uil-exchange"></i> Change to Broker
                                                </button>
                                                <div style="font-size:.76rem;color:var(--muted);margin-top:7px;">
                                                    Use this only if the wrong registration link was used.
                                                </div>
                                            </form>
                                        <?php elseif ($accType === 'Broker'): ?>
                                            <div style="font-size:.78rem;color:var(--muted);">
                                                <i class="uil uil-lock"></i>
                                                Broker accounts remain Brokers after every purchase and cannot be changed to Investor.
                                            </div>
                                        <?php elseif ($hasType && $hasPaid): ?>
                                            <div style="font-size:.78rem;color:var(--muted);">
                                                <i class="uil uil-lock"></i>
                                                A payment already exists on this account, so the type can no longer be changed.
                                            </div>
                                        <?php else: ?>
                                            <div style="font-size:.78rem;color:var(--muted);">No Broker/Investor type is set on this account.</div>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Reset password: auto-generate + email to the member -->
                                    <div style="border-top:1px solid var(--border);padding-top:16px;">
                                        <p style="font-size:.83rem;color:var(--muted);margin-bottom:10px;">
                                            Reset the member's password. A new password is generated automatically and
                                            emailed to <strong><?= esc($user['email'] ?? '—') ?></strong>.
                                        </p>
                                        <form method="POST" action="<?= site_url('users/resetpwd') ?>"
                                              data-confirm="A new password will be generated and emailed to <?= esc($user['email'] ?? '', 'attr') ?>."
                                              data-confirm-title="Reset this member's password?"
                                              data-confirm-detail="Their current password stops working immediately."
                                              data-confirm-tone="danger"
                                              data-confirm-ok="Reset & email">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="user_id" value="<?= (int) $user['id'] ?>">
                                            <button type="submit" class="btn-amber-custom"
                                                    <?= empty($user['email']) ? 'disabled title="No email on file"' : '' ?>>
                                                <i class="uil uil-key-skeleton"></i> Reset &amp; Email Password
                                            </button>
                                        </form>
                                    </div>

                                </div>
                            </div>

                            <!-- Credit Note Issuance — allow this verified user to issue credit notes to team members -->
                            <?php if ($isVerified):
                                $cnOn      = (int) ($user['can_create_creditnote'] ?? 0) === 1;
                                $cnBalance = (float) ($cn_available_balance ?? 0);
                            ?>
                            <div class="pf-card">
                                <div class="pf-card-head">
                                    <h4 class="pf-card-title"><span class="ct-icon"><i class="uil uil-receipt-alt"></i></span> Credit Note Issuance</h4>
                                </div>
                                <div class="pf-card-body">
                                    <p style="font-size:.83rem;color:var(--muted);margin-bottom:14px;">
                                        Allow this user to issue credit notes to their own team members, capped at their
                                        available withdrawal balance. They cannot create bulk credit notes.
                                    </p>
                                    <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:12px;padding:10px 12px;background:#e7f6f1;border:1px solid #bfe6da;border-radius:var(--r-sm);">
                                        <span style="font-size:.62rem;font-weight:700;color:#1f7a64;background:#bfe6da;padding:2px 8px;border-radius:20px;letter-spacing:.4px;text-transform:uppercase;"><i class="uil uil-wallet"></i> Available to issue</span>
                                        <span style="font-size:1rem;font-weight:800;color:var(--green);">₹ <?= number_format($cnBalance, 2) ?></span>
                                    </div>
                                    <div style="padding:10px 12px;background:#f8fafc;border:1px dashed var(--border);border-radius:var(--r-sm);">
                                        <label style="display:flex;align-items:center;gap:10px;cursor:pointer;margin:0;">
                                            <span class="vu-switch">
                                                <input type="checkbox" id="vuCreditNoteToggle" <?= $cnOn ? 'checked' : '' ?>
                                                       data-user-id="<?= (int) $user['id'] ?>"
                                                       onchange="vuToggleCreditNote(this)">
                                                <span class="vu-switch-track"></span>
                                                <span class="vu-switch-thumb"></span>
                                            </span>
                                            <span style="font-size:.74rem;font-weight:600;color:var(--ink);">
                                                Allow this user to <strong>create credit notes</strong> for team members
                                            </span>
                                        </label>
                                        <div id="vuCreditNoteToggleHint" style="font-size:.66rem;color:var(--faint);margin-top:6px;padding-left:52px;line-height:1.5;">
                                            When on, a “Create Credit Note” option appears in this user’s own sidebar.
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endif; // end: credit note issuance ?>

                            <!-- Rank Upgrades — allow this verified user to upgrade the rank of their downline members -->
                            <?php if ($isVerified):
                                $ruOn = (int) ($user['can_upgrade_rank'] ?? 0) === 1;
                            ?>
                            <div class="pf-card">
                                <div class="pf-card-head">
                                    <h4 class="pf-card-title"><span class="ct-icon"><i class="uil uil-award"></i></span> Downline Rank Upgrades</h4>
                                </div>
                                <div class="pf-card-body">
                                    <p style="font-size:.83rem;color:var(--muted);margin-bottom:14px;">
                                        Allow this user to upgrade the rank of members in their <strong>own downline</strong>
                                        (brokers and investors) — upward only, and capped at <strong>one rank below their own</strong>.
                                    </p>
                                    <div style="padding:10px 12px;background:#f8fafc;border:1px dashed var(--border);border-radius:var(--r-sm);">
                                        <label style="display:flex;align-items:center;gap:10px;cursor:pointer;margin:0;">
                                            <span class="vu-switch">
                                                <input type="checkbox" id="vuRankUpgradeToggle" <?= $ruOn ? 'checked' : '' ?>
                                                       data-user-id="<?= (int) $user['id'] ?>"
                                                       onchange="vuToggleRankUpgrade(this)">
                                                <span class="vu-switch-track"></span>
                                                <span class="vu-switch-thumb"></span>
                                            </span>
                                            <span style="font-size:.74rem;font-weight:600;color:var(--ink);">
                                                Allow this user to <strong>upgrade downline ranks</strong>
                                            </span>
                                        </label>
                                        <div id="vuRankUpgradeToggleHint" style="font-size:.66rem;color:var(--faint);margin-top:6px;padding-left:52px;line-height:1.5;">
                                            When on, a “Rank Upgrades” option appears in this user’s own sidebar.
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endif; // end: rank upgrades ?>


                            <!-- Request Refund — allow this verified user to request refunds from their Purchase History -->
                            <?php if ($isVerified):
                                $rrOn = (int) ($user['refund_request_enabled'] ?? 0) === 1;
                            ?>
                            <div class="pf-card">
                                <div class="pf-card-head">
                                    <h4 class="pf-card-title"><span class="ct-icon"><i class="uil uil-redo"></i></span> Request Refund</h4>
                                </div>
                                <div class="pf-card-body">
                                    <p style="font-size:.83rem;color:var(--muted);margin-bottom:14px;">
                                        Allow this user to request a refund for their purchases. When active, a
                                        <strong>“Request Refund”</strong> action button appears on the user’s own
                                        Purchase History page.
                                    </p>
                                    <div style="padding:10px 12px;background:#f8fafc;border:1px dashed var(--border);border-radius:var(--r-sm);">
                                        <label style="display:flex;align-items:center;gap:10px;cursor:pointer;margin:0;">
                                            <span class="vu-switch">
                                                <input type="checkbox" id="vuRefundRequestToggle" <?= $rrOn ? 'checked' : '' ?>
                                                       data-user-id="<?= (int) $user['id'] ?>"
                                                       onchange="vuToggleRefundRequest(this)">
                                                <span class="vu-switch-track"></span>
                                                <span class="vu-switch-thumb"></span>
                                            </span>
                                            <span style="font-size:.74rem;font-weight:600;color:var(--ink);">
                                                Allow this user to <strong>request refunds</strong>
                                            </span>
                                        </label>
                                        <div id="vuRefundRequestToggleHint" style="font-size:.66rem;color:var(--faint);margin-top:6px;padding-left:52px;line-height:1.5;">
                                            When on, a “Request Refund” button appears on this user’s Purchase History page.
                                        </div>
                                    </div>
                                    <?php
                                        $rcSvc      = new \App\Services\RefundService();
                                        $rcOverride = $rcSvc->memberChargeOverride((int) $user['id']);
                                        $rcStandard = (new \App\Services\ProjectSettingService())->getFloat('refund_admin_cost_per_unit', null, \App\Services\RefundService::DEFAULT_ADMIN_CHARGE_PER_UNIT);
                                    ?>
                                    <div style="margin-top:12px;padding:10px 12px;background:#f8fafc;border:1px dashed var(--border);border-radius:var(--r-sm);">
                                        <label for="vuRefundCharge" style="font-size:.74rem;font-weight:600;color:var(--ink);display:block;margin-bottom:6px;">
                                            Refund admin charge per unit (₹)
                                        </label>
                                        <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                                            <input type="number" min="0" step="1" id="vuRefundCharge" class="form-control form-control-sm" style="max-width:180px;"
                                                   value="<?= $rcOverride !== null ? esc((string) $rcOverride) : '' ?>"
                                                   placeholder="<?= esc(number_format($rcStandard, 0, '.', '')) ?> (standard)">
                                            <button type="button" class="btn btn-sm btn-primary" data-user-id="<?= (int) $user['id'] ?>" onclick="vuSaveRefundCharge(this)">Save</button>
                                        </div>
                                        <div id="vuRefundChargeHint" style="font-size:.66rem;color:var(--faint);margin-top:6px;line-height:1.5;">
                                            Deducted per refunded unit (5 units × ₹10,000 = ₹50,000). Leave blank to use the standard charge
                                            of ₹<?= number_format($rcStandard, 2) ?> (set in App Settings, per project if needed).
                                            <?= $rcOverride !== null ? '<br><strong>This member currently pays ₹' . number_format($rcOverride, 2) . ' per unit.</strong>' : '' ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endif; // end: request refund ?>

                            <!-- How this user's KYC is checked for a refund. Online KYC
                                 clears most members, but not all — a name that does not
                                 match, an Aadhaar with no linked mobile, a PAN the API
                                 will not resolve. Those members could otherwise never
                                 request a refund. -->
                            <?php if ($isVerified):
                                $okOn    = (int) ($user['online_kyc_enabled'] ?? 1) === 1;
                                $okPend  = \App\Services\KycService::pendingChecks($user);
                            ?>
                            <div class="pf-card">
                                <div class="pf-card-head">
                                    <h4 class="pf-card-title"><span class="ct-icon"><i class="uil uil-shield-check"></i></span> KYC for Refunds</h4>
                                </div>
                                <div class="pf-card-body">
                                    <p style="font-size:.83rem;color:var(--muted);margin-bottom:14px;">
                                        How this user proves their identity before a refund. Turn this off for
                                        someone Online KYC cannot clear — the same four things are still
                                        required, but you check the documents yourself instead of an API.
                                    </p>
                                    <div style="padding:10px 12px;background:#f8fafc;border:1px dashed var(--border);border-radius:var(--r-sm);">
                                        <label style="display:flex;align-items:center;gap:10px;cursor:pointer;margin:0;">
                                            <span class="vu-switch">
                                                <input type="checkbox" id="vuOnlineKycToggle" <?= $okOn ? 'checked' : '' ?>
                                                       data-user-id="<?= (int) $user['id'] ?>"
                                                       onchange="vuToggleOnlineKyc(this)">
                                                <span class="vu-switch-track"></span>
                                                <span class="vu-switch-thumb"></span>
                                            </span>
                                            <span style="font-size:.74rem;font-weight:600;color:var(--ink);">
                                                Require <strong>Online KYC</strong> (Aadhaar OTP, PAN, bank)
                                            </span>
                                        </label>
                                        <div id="vuOnlineKycToggleHint" style="font-size:.66rem;color:var(--faint);margin-top:6px;padding-left:52px;line-height:1.5;">
                                            <?php if ($okOn): ?>
                                                On — this user must complete Online KYC before a refund.
                                            <?php else: ?>
                                                Off — documents accepted instead: PAN card, Aadhaar front,
                                                Aadhaar back, and at least one bank account.
                                            <?php endif; ?>
                                            <?php if ($okPend): ?>
                                                <br><strong>Still outstanding:</strong> <?= esc(implode(', ', $okPend)) ?>.
                                            <?php else: ?>
                                                <br><strong>Nothing outstanding</strong> — this user can request a refund.
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endif; // end: kyc for refunds ?>

                            <!-- Adjust Income → Pending Payment (admin-initiated: settle a pending unit payment from the user's income) -->
                            <?php if ($isVerified): ?>
                            <div class="pf-card">
                                <div class="pf-card-head">
                                    <h4 class="pf-card-title"><span class="ct-icon"><i class="uil uil-money-withdraw"></i></span> Adjust Income → Pending Payment</h4>
                                </div>
                                <div class="pf-card-body">
                                    <p style="font-size:.83rem;color:var(--muted);margin-bottom:14px;">
                                        Apply this user's available commission income to settle one of their pending unit
                                        payments. This consumes the selected income and records a verified payment
                                        (upline commission is generated as usual).
                                    </p>
                                    <button type="button" class="btn-outline-custom" style="font-size:.8rem;padding:8px 16px;"
                                            onclick="vuIaOpen(<?= (int) $user['id'] ?>)">
                                        <i class="uil uil-money-withdraw"></i> Adjust Income Against Payment
                                    </button>
                                </div>
                            </div>

                            <!-- Delayed Payment Schedule — grant an instalment plan to clear an outstanding balance -->
                            <?php if ($isVerified):
                                $ppList   = $pendingPurchases ?? [];
                                $schedMap = $paymentSchedules ?? [];
                            ?>
                            <div class="pf-card">
                                <div class="pf-card-head">
                                    <h4 class="pf-card-title"><span class="ct-icon"><i class="uil uil-calendar-alt"></i></span> Delayed Payment Schedule</h4>
                                </div>
                                <div class="pf-card-body">
                                    <p style="font-size:.83rem;color:var(--muted);margin-bottom:14px;">
                                        Let this user clear an <strong>outstanding balance</strong> over time. Pick a purchase, set the number of instalments, how often they fall due and the first due date — the balance is split into equal instalments (the last absorbs any rounding) and the schedule appears on the user's dashboard.
                                    </p>
                                    <?php if (empty($ppList)): ?>
                                        <div style="padding:10px 12px;background:#f8fafc;border:1px dashed var(--border);border-radius:var(--r-sm);font-size:.78rem;color:var(--faint);">
                                            This user has no purchase with an outstanding balance.
                                        </div>
                                    <?php else: ?>
                                        <div id="vuDpsMsg" style="display:none;padding:8px 12px;border-radius:6px;margin-bottom:10px;font-size:.82rem;"></div>
                                        <label style="font-size:.74rem;font-weight:700;color:var(--ink);">Outstanding purchase</label>
                                        <select id="vuDpsSale" style="width:100%;padding:8px;margin:6px 0 12px;border:1px solid #ccc;border-radius:6px;" onchange="vuDpsSelect()">
                                            <?php foreach ($ppList as $pp): ?>
                                                <option value="<?= esc($pp['sale_id']) ?>" data-balance="<?= (float) $pp['balance'] ?>">
                                                    <?= esc($pp['sale_id']) ?> — Outstanding ₹<?= number_format((float) $pp['balance'], 0) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <div id="vuDpsExisting" style="display:none;margin-bottom:12px;"></div>
                                        <div id="vuDpsForm">
                                            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                                                <div style="flex:1;min-width:100px;">
                                                    <label style="font-size:.7rem;font-weight:700;">Instalments</label>
                                                    <input type="number" id="vuDpsCount" min="2" max="60" value="3" oninput="vuDpsPreview()" style="width:100%;padding:7px;border:1px solid #ccc;border-radius:6px;">
                                                </div>
                                                <div style="flex:1;min-width:120px;">
                                                    <label style="font-size:.7rem;font-weight:700;">Frequency</label>
                                                    <select id="vuDpsFreq" onchange="vuDpsPreview()" style="width:100%;padding:7px;border:1px solid #ccc;border-radius:6px;">
                                                        <option value="monthly">Monthly</option>
                                                        <option value="fortnightly">Fortnightly</option>
                                                        <option value="weekly">Weekly</option>
                                                    </select>
                                                </div>
                                                <div style="flex:1;min-width:130px;">
                                                    <label style="font-size:.7rem;font-weight:700;">First due date</label>
                                                    <input type="date" id="vuDpsStart" onchange="vuDpsPreview()" style="width:100%;padding:7px;border:1px solid #ccc;border-radius:6px;">
                                                </div>
                                            </div>
                                            <div id="vuDpsPreview" style="font-size:.72rem;color:var(--faint);margin-top:8px;"></div>
                                            <button type="button" id="vuDpsGrantBtn" class="btn-outline-custom" style="font-size:.8rem;padding:8px 16px;margin-top:10px;background:#333333;color:#fff;border-color:#333333;" onclick="vuDpsGrant()">
                                                <i class="uil uil-calendar-alt"></i> Grant Schedule
                                            </button>
                                        </div>
                                        <script>
                                            const vuDpsUserId = <?= (int) $user['id'] ?>;
                                            let   vuDpsData   = <?= json_encode($schedMap ?: new \stdClass()) ?>;
                                            const vuDpsFmt    = n => '₹' + Math.round(n).toLocaleString('en-IN');
                                            function vuDpsCsrf(fd){ const c=document.querySelector('input[name^="csrf_"]'); if(c&&c.name&&c.value) fd.append(c.name,c.value); }
                                            function vuDpsRefreshCsrf(p){ if(p&&p.csrf_name&&p.csrf_hash) document.querySelectorAll('input[name^="csrf_"]').forEach(i=>{i.name=p.csrf_name;i.value=p.csrf_hash;}); }
                                            function vuDpsMsg(txt,ok){ const m=document.getElementById('vuDpsMsg'); m.style.display='block'; m.style.background=ok?'#e7f6f1':'#fdecf0'; m.style.color=ok?'#43a88f':'#dd5c7a'; m.textContent=txt; }
                                            function vuDpsSelectedBalance(){ const o=document.getElementById('vuDpsSale').selectedOptions[0]; return o?parseFloat(o.getAttribute('data-balance'))||0:0; }
                                            function vuDpsPreview(){
                                                const bal=vuDpsSelectedBalance(); const n=Math.max(2,parseInt(document.getElementById('vuDpsCount').value||'0'));
                                                if(!bal||!n){ document.getElementById('vuDpsPreview').textContent=''; return; }
                                                const base=Math.floor((bal/n)*100)/100; const last=Math.round((bal-base*(n-1))*100)/100;
                                                const freq={monthly:'monthly',fortnightly:'every 2 weeks',weekly:'weekly'}[document.getElementById('vuDpsFreq').value];
                                                document.getElementById('vuDpsPreview').innerHTML='Splits '+vuDpsFmt(bal)+' into <strong>'+n+'</strong> '+freq+' instalments of <strong>'+vuDpsFmt(base)+'</strong>'+(Math.abs(last-base)>=0.01?(' (last '+vuDpsFmt(last)+')'):'')+'.';
                                            }
                                            function vuDpsRenderExisting(){
                                                const sale=document.getElementById('vuDpsSale').value; const rows=(vuDpsData&&vuDpsData[sale])||[]; const box=document.getElementById('vuDpsExisting');
                                                if(!rows.length){ box.style.display='none'; box.innerHTML=''; return; }
                                                let h='<div style="border:1px solid #e5e7eb;border-radius:6px;overflow:hidden;"><div style="background:#f5f3ff;color:#222222;font-size:.72rem;font-weight:700;padding:6px 10px;">Active schedule ('+rows.length+' instalments)</div><table style="width:100%;font-size:.72rem;border-collapse:collapse;">';
                                                rows.forEach(r=>{ h+='<tr><td style="padding:4px 10px;border-top:1px solid #f1f1f1;">#'+r.instalment_no+'</td><td style="padding:4px 10px;border-top:1px solid #f1f1f1;">'+new Date(r.due_date).toLocaleDateString('en-IN',{day:'2-digit',month:'short',year:'numeric'})+'</td><td style="padding:4px 10px;border-top:1px solid #f1f1f1;text-align:right;font-weight:600;">'+vuDpsFmt(parseFloat(r.amount))+'</td></tr>'; });
                                                h+='</table><div style="padding:8px 10px;text-align:right;"><button type="button" class="btn-outline-custom" style="font-size:.72rem;padding:5px 12px;color:#dd5c7a;border-color:#dd5c7a;" onclick="vuDpsRevoke()">Revoke schedule</button></div></div>';
                                                box.innerHTML=h; box.style.display='block';
                                            }
                                            function vuDpsSelect(){ const s=document.getElementById('vuDpsStart'); if(!s.value){ const t=new Date(); t.setDate(t.getDate()+7); s.value=t.toISOString().slice(0,10); } vuDpsRenderExisting(); vuDpsPreview(); }
                                            function vuDpsGrant(){
                                                const btn=document.getElementById('vuDpsGrantBtn'); btn.disabled=true;
                                                const fd=new FormData();
                                                fd.append('selectedId',vuDpsUserId); fd.append('sale_id',document.getElementById('vuDpsSale').value);
                                                fd.append('instalments',document.getElementById('vuDpsCount').value); fd.append('frequency',document.getElementById('vuDpsFreq').value);
                                                fd.append('start_date',document.getElementById('vuDpsStart').value); vuDpsCsrf(fd);
                                                fetch('<?= site_url('profile/grantPaymentSchedule') ?>',{method:'POST',body:fd,headers:{'X-Requested-With':'XMLHttpRequest'},credentials:'same-origin'})
                                                    .then(async r=>({ok:r.ok,p:await r.json().catch(()=>null)}))
                                                    .then(res=>{ btn.disabled=false; vuDpsRefreshCsrf(res.p);
                                                        if(res.ok&&res.p&&res.p.ok){ vuDpsData=vuDpsData||{}; vuDpsData[res.p.sale_id]=res.p.schedule; vuDpsRenderExisting(); vuDpsMsg(res.p.message,true); }
                                                        else { vuDpsMsg((res.p&&res.p.message)||'Could not grant the schedule.',false); } })
                                                    .catch(()=>{ btn.disabled=false; vuDpsMsg('Network error. Please try again.',false); });
                                            }
                                            async function vuDpsRevoke(){
                                                if (!await gsConfirm({ title: 'Remove payment schedule?',
                                                                    message: 'The delayed payment schedule for this sale will be removed.',
                                                                    tone: 'warning', okLabel: 'Remove schedule' })) return;
                                                const fd=new FormData(); fd.append('selectedId',vuDpsUserId); fd.append('sale_id',document.getElementById('vuDpsSale').value); vuDpsCsrf(fd);
                                                fetch('<?= site_url('profile/revokePaymentSchedule') ?>',{method:'POST',body:fd,headers:{'X-Requested-With':'XMLHttpRequest'},credentials:'same-origin'})
                                                    .then(async r=>({ok:r.ok,p:await r.json().catch(()=>null)}))
                                                    .then(res=>{ vuDpsRefreshCsrf(res.p); if(res.ok&&res.p&&res.p.ok){ if(vuDpsData) delete vuDpsData[document.getElementById('vuDpsSale').value]; vuDpsRenderExisting(); vuDpsMsg(res.p.message,true); } else { vuDpsMsg((res.p&&res.p.message)||'Could not revoke.',false); } })
                                                    .catch(()=>vuDpsMsg('Network error. Please try again.',false));
                                            }
                                            document.addEventListener('DOMContentLoaded', vuDpsSelect);
                                        </script>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endif; // end: delayed payment schedule ?>

                            <!-- Admin income-adjustment modal (self-contained overlay) -->
                            <div id="vuIaOverlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9999;align-items:center;justify-content:center;">
                                <div style="background:#fff;border-radius:10px;max-width:640px;width:92%;max-height:88vh;overflow:auto;box-shadow:0 20px 60px rgba(0,0,0,.3);">
                                    <div style="padding:14px 18px;background:linear-gradient(135deg,#1f7a64,#14b8a6);color:#fff;display:flex;justify-content:space-between;align-items:center;border-radius:10px 10px 0 0;">
                                        <strong><i class="uil uil-money-withdraw"></i> Adjust Income Against Pending Payment</strong>
                                        <span style="cursor:pointer;font-size:1.4rem;line-height:1;" onclick="vuIaClose()">&times;</span>
                                    </div>
                                    <div style="padding:16px 18px;">
                                        <div id="vuIaMsg" style="display:none;padding:8px 12px;border-radius:6px;margin-bottom:10px;font-size:.82rem;"></div>
                                        <label style="font-size:.78rem;font-weight:700;">Pending payment</label>
                                        <select id="vuIaSale" style="width:100%;padding:8px;margin:6px 0 12px;border:1px solid #ccc;border-radius:6px;" onchange="vuIaRecalc()"></select>
                                        <div style="display:flex;justify-content:space-between;font-size:.85rem;margin-bottom:8px;">
                                            <div>Balance: <strong id="vuIaBal">₹0</strong></div>
                                            <div>Selected: <strong id="vuIaSel">₹0</strong></div>
                                        </div>
                                        <div id="vuIaLien" style="display:none;color:#dd5c7a;font-size:.76rem;margin-bottom:8px;"></div>
                                        <div id="vuIaRows" style="max-height:34vh;overflow:auto;border:1px solid #eee;border-radius:6px;"></div>
                                    </div>
                                    <div style="padding:12px 18px;border-top:1px solid #eee;display:flex;justify-content:flex-end;gap:8px;">
                                        <button class="btn-outline-custom" style="font-size:.8rem;padding:8px 14px;" onclick="vuIaClose()">Cancel</button>
                                        <button id="vuIaSubmit" class="btn-outline-custom" style="font-size:.8rem;padding:8px 14px;background:#1f7a64;color:#fff;border-color:#1f7a64;" disabled onclick="vuIaSubmit()">Apply Adjustment</button>
                                    </div>
                                </div>
                            </div>
                            <script>
                            (function () {
                                var st = { uid: 0, sales: {}, incomes: [], csrfName: '<?= csrf_token() ?>', csrfHash: '<?= csrf_hash() ?>' };
                                function num(n) { return (Math.round((n || 0) * 100) / 100).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }
                                function fmt(n) { return '₹' + num(n); }
                                function esc(s) { return String(s ?? '').replace(/[&<>"']/g, c => '&#' + c.charCodeAt(0) + ';'); }
                                function msg(t, c) { var m = document.getElementById('vuIaMsg'); if (!t) { m.style.display = 'none'; return; } m.style.display = 'block'; m.textContent = t; m.style.background = c === 'ok' ? '#e7f6f1' : (c === 'warn' ? '#fef9c3' : '#fdecf0'); m.style.color = c === 'ok' ? '#1f7a64' : (c === 'warn' ? '#8a6414' : '#b23a57'); }
                                window.vuIaClose = function () { document.getElementById('vuIaOverlay').style.display = 'none'; };
                                window.vuIaOpen = function (uid) {
                                    st.uid = uid; msg('', '');
                                    document.getElementById('vuIaOverlay').style.display = 'flex';
                                    document.getElementById('vuIaRows').innerHTML = '<div style="padding:14px;text-align:center;color:#888;">Loading…</div>';
                                    document.getElementById('vuIaSale').innerHTML = '';
                                    document.getElementById('vuIaLien').style.display = 'none';
                                    document.getElementById('vuIaSubmit').disabled = true;
                                    fetch('<?= site_url('income-adjust/user-data') ?>/' + uid, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                                        .then(function (r) { return r.json(); })
                                        .then(function (d) {
                                            if (d.status !== 'success') { msg(d.message || 'Failed to load.', 'err'); document.getElementById('vuIaRows').innerHTML = ''; return; }
                                            st.csrfName = d.csrfName; st.csrfHash = d.csrfHash; st.incomes = d.incomes || []; st.sales = {};
                                            var sel = document.getElementById('vuIaSale');
                                            if (!d.pendings || !d.pendings.length) { sel.innerHTML = '<option value="">No pending payments</option>'; document.getElementById('vuIaRows').innerHTML = '<div style="padding:14px;color:#888;">This user has no pending payments.</div>'; return; }
                                            var opt = ''; d.pendings.forEach(function (p) { st.sales[p.sale_id] = p.balance; opt += '<option value="' + esc(p.sale_id) + '">' + esc(p.sale_id) + ' — balance ' + fmt(p.balance) + '</option>'; });
                                            sel.innerHTML = opt;
                                            if (d.lien > 0) { var l = document.getElementById('vuIaLien'); l.style.display = 'block'; l.textContent = '₹' + num(d.lien) + ' locked against a refund and unavailable.'; }
                                            if (!st.incomes.length) { document.getElementById('vuIaRows').innerHTML = '<div style="padding:14px;color:#888;">No available income.</div>'; return; }
                                            var h = '<table style="width:100%;font-size:.8rem;border-collapse:collapse;">';
                                            st.incomes.forEach(function (it) { h += '<tr style="border-bottom:1px solid #f0f0f0;"><td style="padding:6px 8px;"><input type="checkbox" class="vuia-chk" value="' + it.id + '" data-amt="' + it.amount + '" onchange="vuIaRecalc()"></td><td style="padding:6px 8px;">' + esc(it.type) + '</td><td style="padding:6px 8px;color:#888;">' + esc((it.date || '').substring(0, 10)) + '</td><td style="padding:6px 8px;text-align:right;font-weight:600;">' + fmt(it.amount) + '</td></tr>'; });
                                            h += '</table>'; document.getElementById('vuIaRows').innerHTML = h; vuIaRecalc();
                                        })
                                        .catch(function () { msg('Network error.', 'err'); });
                                };
                                window.vuIaRecalc = function () {
                                    var sale = document.getElementById('vuIaSale').value; var bal = st.sales[sale] || 0;
                                    document.getElementById('vuIaBal').textContent = fmt(bal);
                                    var sum = 0, ids = [];
                                    document.querySelectorAll('.vuia-chk:checked').forEach(function (c) { sum += parseFloat(c.getAttribute('data-amt')) || 0; ids.push(c.value); });
                                    document.getElementById('vuIaSel').textContent = fmt(sum);
                                    var over = (sum - bal) > 0.01;
                                    document.getElementById('vuIaSubmit').disabled = (ids.length === 0 || over || !sale);
                                    msg(over ? 'Selected income exceeds the balance.' : '', over ? 'warn' : '');
                                };
                                window.vuIaSubmit = function () {
                                    var sale = document.getElementById('vuIaSale').value; var ids = [];
                                    document.querySelectorAll('.vuia-chk:checked').forEach(function (c) { ids.push(c.value); });
                                    if (!sale || !ids.length) return;
                                    var b = document.getElementById('vuIaSubmit'); b.disabled = true; b.textContent = 'Applying…';
                                    var fd = new FormData(); fd.append('user_id', st.uid); fd.append('sale_id', sale);
                                    ids.forEach(function (id) { fd.append('income_ids[]', id); }); fd.append(st.csrfName, st.csrfHash);
                                    fetch('<?= site_url('income-adjust/admin-create') ?>', { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest' }, body: fd })
                                        .then(function (r) { return r.json(); })
                                        .then(function (d) {
                                            if (d.csrfName) { st.csrfName = d.csrfName; st.csrfHash = d.csrfHash; }
                                            if (d.status === 'success') { msg(d.message, 'ok'); setTimeout(function () { location.reload(); }, 1400); }
                                            else { msg(d.message || 'Failed.', 'err'); b.disabled = false; b.textContent = 'Apply Adjustment'; }
                                        })
                                        .catch(function () { msg('Network error.', 'err'); b.disabled = false; b.textContent = 'Apply Adjustment'; });
                                };
                            })();
                            </script>
                            <?php endif; // end: adjust income ?>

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
                                    <h4 class="pf-card-title"><span class="ct-icon"><i class="uil uil-cog"></i></span> Role Actions</h4>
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
                                        <form method="POST" action="<?= site_url('profile/markaccounts') ?>" id="form-markaccounts" data-cf="accounts" style="display:flex;gap:6px;align-items:center;flex-wrap:wrap;">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="accId" value="<?= $user['id'] ?>">
                                            <select name="accounts_role" class="form-select" style="width:auto;font-size:.8rem;" required>
                                                <option value="A">Accounts A — Verify Details</option>
                                                <option value="B">Accounts B — Confirm Bank Receipt</option>
                                            </select>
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
                            <div class="pf-card" style="border-color:#f6c3cf;">
                                <div class="pf-card-head" style="background:#fdecf0;border-bottom-color:#f6c3cf;">
                                    <h4 class="pf-card-title" style="color:var(--red);"><span class="ct-icon" style="background:var(--red-lt);color:var(--red);"><i class="uil uil-exclamation-triangle"></i></span> Danger Zone</h4>
                                </div>
                                <div class="pf-card-body">
                                    <p style="font-size:.83rem;color:var(--muted);margin-bottom:16px;">These actions are irreversible. Proceed with caution.</p>
                                    <div class="d-flex flex-wrap gap-2">
                                        <form method="POST" action="<?= site_url('profile/bkluser') ?>" id="form-blacklist" data-cf="blacklist">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="bklistId" value="<?= $user['id'] ?>">
                                            <button type="submit" class="btn-soft-danger">
                                                <i class="uil uil-ban"></i> Blacklist User
                                            </button>
                                        </form>
                                        <?php if ((int)($user['rank_id'] ?? 0) > 1): ?>
                                        <button type="button" class="btn-soft-danger" data-bs-toggle="modal" data-bs-target="#downgradeRankModal">
                                            <i class="uil uil-arrow-down"></i> Downgrade Rank
                                        </button>
                                        <?php endif; ?>
                                    </div>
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
                    <?= view('profile/_ledger_tab', ['ledger' => $ledger ?? []]) ?>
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

<!-- ══════════════════════════ RANK DOWNGRADE MODAL ══════════════════════════ -->
<div class="modal fade" id="downgradeRankModal" tabindex="-1" aria-labelledby="downgradeRankModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background:linear-gradient(135deg,#b23a57,#dd5c7a);color:#fff;">
                <h5 class="modal-title text-white" id="downgradeRankModalLabel" style="font-family:var(--font);font-size:.95rem;font-weight:700;">
                    <i class="uil uil-arrow-down me-2"></i>Downgrade User Rank
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?= site_url('users/downgradeusrrank') ?>" id="form-downgrade-modal" data-cf="downgrade">
                <?= csrf_field() ?>
                <input type="hidden" name="updId" value="<?= $user['id'] ?>">
                <div class="modal-body" style="padding:20px;">
                    <div class="pf-alert al-danger" style="margin-bottom:16px;">
                        <div class="pf-alert-iw"><i class="uil uil-exclamation-triangle"></i></div>
                        <div class="pf-alert-body">
                            <strong>This removes earned rewards</strong>
                            <p style="margin-top:2px;">Reward records for ranks above the selected rank will be permanently removed and the downgrade will be recorded.</p>
                        </div>
                    </div>
                    <p style="font-size:.83rem;color:var(--muted);margin-bottom:16px;">
                        Current rank: <strong><?= esc($rankname ?? '—') ?></strong>
                    </p>

                    <label class="fl" style="margin-bottom:8px;">Select Rank to Downgrade To *</label>
                    <?php
                    // "Lower" is by rank_value (%), NOT rank_id — the starter rank
                    // has the highest rank_id but the lowest value.
                    $hasLowerRank = false;
                    foreach (($allranks ?? []) as $r) {
                        if ((float)($r->rank_value ?? 0) < ($currentRankVal ?? 0)) { $hasLowerRank = true; break; }
                    }
                    ?>
                    <?php if ($hasLowerRank): ?>
                    <select name="downrank" class="fi rank-downgrade-select" required style="background:#fff;margin-bottom:16px;">
                        <option value="">— Select Lower Rank —</option>
                        <?php foreach (($allranks ?? []) as $r): ?>
                            <?php if ((float)($r->rank_value ?? 0) >= ($currentRankVal ?? 0)) continue; // lower BY VALUE only ?>
                            <option value="<?= esc($r->rank_id) ?>">
                                <?= esc($r->rank_name) ?><?= !empty($r->rank_value) ? ' — '.$r->rank_value.'%' : '' ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label class="fl" style="margin-bottom:8px;">Reason for Downgrade *</label>
                    <textarea name="downgrade_reason" class="fi rank-downgrade-reason" rows="4" required
                              placeholder="Explain why this user's rank is being downgraded…"
                              style="resize:vertical;background:#fff;"></textarea>
                    <div class="rank-downgrade-warn" id="downgrade-warn" style="margin-top:10px;">
                        <i class="uil uil-exclamation-triangle"></i>
                        Please select a lower rank and provide a reason before downgrading.
                    </div>
                    <?php else: ?>
                    <p style="font-size:.83rem;color:var(--muted);margin:0;">This user is already at the lowest rank and cannot be downgraded further.</p>
                    <?php endif; ?>
                </div>
                <div class="modal-footer" style="border-top:1px solid var(--border);padding:14px 20px;gap:8px;">
                    <button type="button" class="btn-ghost-custom" data-bs-dismiss="modal">Cancel</button>
                    <?php if ($hasLowerRank): ?>
                    <button type="submit" class="btn-soft-danger"><i class="uil uil-arrow-down"></i> Downgrade Rank</button>
                    <?php endif; ?>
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
                                   background:#dd5c7a;color:#fff;border:none;border-radius:8px;cursor:pointer;
                                   display:inline-flex;align-items:center;gap:6px;">
                        <i class="uil uil-times-circle"></i> Confirm Reject
                    </button>
                </div>

                <button id="vam-btn-delete" type="button"
                        style="padding:7px 16px;font-size:.8rem;font-weight:700;background:#fff;
                               color:#dd5c7a;border:1px solid #f6c3cf;border-radius:8px;cursor:pointer;
                               display:inline-flex;align-items:center;gap:6px;margin-right:auto;">
                    <i class="uil uil-trash-alt"></i> Delete
                </button>

                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>

                <button id="vam-btn-reject" type="button"
                        style="padding:7px 16px;font-size:.8rem;font-weight:700;background:#fff;
                               color:#8a6414;border:1px solid #f0dba3;border-radius:8px;cursor:pointer;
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

/* Each tab click adds a history entry (#tab), so browser / phone Back returns to the previous tab. */
(function () {
    const tabs = Array.from(document.querySelectorAll('.pf-tab'));
    const nameOf = b => ((b.getAttribute('onclick') || '').match(/pfTab\('([^']+)'/) || [])[1];
    tabs.forEach(b => b.addEventListener('click', () => {
        const n = nameOf(b);
        if (n && location.hash !== '#' + n) history.pushState(null, '', '#' + n);
    }));
    window.addEventListener('popstate', () => {
        const n = location.hash.slice(1);
        const b = tabs.find(t => nameOf(t) === n && document.getElementById('panel-' + n)) || tabs[0];
        if (b) pfTab(nameOf(b), b);
    });
})();

/* ── Copy referral URL to clipboard ── */
function vuCopyRef(text, btn) {
    const done = () => {
        if (!btn) return;
        const html = btn.innerHTML;
        btn.innerHTML = '<i class="uil uil-check"></i> Copied';
        setTimeout(() => { btn.innerHTML = html; }, 1500);
    };
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(done).catch(() => fallbackCopyRef(text, done));
    } else {
        fallbackCopyRef(text, done);
    }
}
function fallbackCopyRef(text, cb) {
    const ta = document.createElement('textarea');
    ta.value = text;
    ta.style.position = 'fixed';
    ta.style.opacity = '0';
    document.body.appendChild(ta);
    ta.select();
    try { document.execCommand('copy'); } catch (e) {}
    document.body.removeChild(ta);
    if (cb) cb();
}

/* ── Admin toggle: show/hide Broker referral URL for an investor ── */
const VU_BROKER_HINT_DEFAULT = 'When on, this investor can also see & share the Broker referral link on their own profile.';
function vuToggleBrokerUrl(el) {
    const enabled = el.checked ? 1 : 0;
    const userId  = el.getAttribute('data-user-id');
    const hint    = document.getElementById('vuBrokerToggleHint');
    el.disabled = true;

    const fd = new FormData();
    fd.append('selectedId', userId);
    fd.append('enabled', enabled);
    const csrfInput = document.querySelector('input[name^="csrf_"]');
    if (csrfInput && csrfInput.name && csrfInput.value) {
        fd.append(csrfInput.name, csrfInput.value);
    }

    fetch('<?= site_url('profile/toggleBrokerUrl') ?>', {
        method: 'POST',
        body: fd,
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        credentials: 'same-origin'
    })
    .then(async r => {
        let payload = null;
        try { payload = await r.json(); } catch (e) {}
        return { ok: r.ok, status: r.status, payload };
    })
    .then(res => {
        el.disabled = false;

        // Refresh CSRF token for the next request.
        if (res.payload && res.payload.csrf_name && res.payload.csrf_hash) {
            document.querySelectorAll('input[name^="csrf_"]').forEach(i => {
                i.name  = res.payload.csrf_name;
                i.value = res.payload.csrf_hash;
            });
        }

        if (res.ok && res.payload && res.payload.ok) {
            const row = document.getElementById('vuBrokerUrlRow');
            if (row) row.style.display = res.payload.enabled ? 'flex' : 'none';
            if (hint) {
                hint.style.color = '#43a88f';
                hint.textContent = res.payload.message;
                setTimeout(() => { hint.style.color = ''; hint.textContent = VU_BROKER_HINT_DEFAULT; }, 2500);
            }
        } else {
            // Revert the checkbox on failure.
            el.checked = !el.checked;
            const msg = (res.payload && res.payload.message) ? res.payload.message : 'Could not save the change.';
            if (hint) { hint.style.color = '#dd5c7a'; hint.textContent = msg; }
        }
    })
    .catch(() => {
        el.disabled = false;
        el.checked = !el.checked;
        if (hint) { hint.style.color = '#dd5c7a'; hint.textContent = 'Network error. Please try again.'; }
    });
}

/* ── Admin toggle: allow this user to create credit notes for team members ── */
const VU_CN_HINT_DEFAULT = 'When on, a “Create Credit Note” option appears in this user’s own sidebar.';
function vuToggleCreditNote(el) {
    const enabled = el.checked ? 1 : 0;
    const userId  = el.getAttribute('data-user-id');
    const hint    = document.getElementById('vuCreditNoteToggleHint');
    el.disabled = true;

    const fd = new FormData();
    fd.append('selectedId', userId);
    fd.append('enabled', enabled);
    const csrfInput = document.querySelector('input[name^="csrf_"]');
    if (csrfInput && csrfInput.name && csrfInput.value) {
        fd.append(csrfInput.name, csrfInput.value);
    }

    fetch('<?= site_url('profile/toggleCreditNotePermission') ?>', {
        method: 'POST',
        body: fd,
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        credentials: 'same-origin'
    })
    .then(async r => {
        let payload = null;
        try { payload = await r.json(); } catch (e) {}
        return { ok: r.ok, status: r.status, payload };
    })
    .then(res => {
        el.disabled = false;

        // Refresh CSRF token for the next request.
        if (res.payload && res.payload.csrf_name && res.payload.csrf_hash) {
            document.querySelectorAll('input[name^="csrf_"]').forEach(i => {
                i.name  = res.payload.csrf_name;
                i.value = res.payload.csrf_hash;
            });
        }

        if (res.ok && res.payload && res.payload.ok) {
            if (hint) {
                hint.style.color = '#43a88f';
                hint.textContent = res.payload.message;
                setTimeout(() => { hint.style.color = ''; hint.textContent = VU_CN_HINT_DEFAULT; }, 2500);
            }
        } else {
            // Revert the checkbox on failure.
            el.checked = !el.checked;
            const msg = (res.payload && res.payload.message) ? res.payload.message : 'Could not save the change.';
            if (hint) { hint.style.color = '#dd5c7a'; hint.textContent = msg; }
        }
    })
    .catch(() => {
        el.disabled = false;
        el.checked = !el.checked;
        if (hint) { hint.style.color = '#dd5c7a'; hint.textContent = 'Network error. Please try again.'; }
    });
}

/* ── Admin toggle: allow this user to upgrade downline ranks ── */
const VU_RU_HINT_DEFAULT = 'When on, a “Rank Upgrades” option appears in this user’s own sidebar.';
function vuToggleRankUpgrade(el) {
    const enabled = el.checked ? 1 : 0;
    const userId  = el.getAttribute('data-user-id');
    const hint    = document.getElementById('vuRankUpgradeToggleHint');
    el.disabled = true;

    const fd = new FormData();
    fd.append('selectedId', userId);
    fd.append('enabled', enabled);
    const csrfInput = document.querySelector('input[name^="csrf_"]');
    if (csrfInput && csrfInput.name && csrfInput.value) {
        fd.append(csrfInput.name, csrfInput.value);
    }

    fetch('<?= site_url('profile/toggleRankUpgradePermission') ?>', {
        method: 'POST',
        body: fd,
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        credentials: 'same-origin'
    })
    .then(async r => {
        let payload = null;
        try { payload = await r.json(); } catch (e) {}
        return { ok: r.ok, status: r.status, payload };
    })
    .then(res => {
        el.disabled = false;
        if (res.payload && res.payload.csrf_name && res.payload.csrf_hash) {
            document.querySelectorAll('input[name^="csrf_"]').forEach(i => {
                i.name  = res.payload.csrf_name;
                i.value = res.payload.csrf_hash;
            });
        }
        if (res.ok && res.payload && res.payload.ok) {
            if (hint) {
                hint.style.color = '#43a88f';
                hint.textContent = res.payload.message;
                setTimeout(() => { hint.style.color = ''; hint.textContent = VU_RU_HINT_DEFAULT; }, 2500);
            }
        } else {
            el.checked = !el.checked;
            const msg = (res.payload && res.payload.message) ? res.payload.message : 'Could not save the change.';
            if (hint) { hint.style.color = '#dd5c7a'; hint.textContent = msg; }
        }
    })
    .catch(() => {
        el.disabled = false;
        el.checked = !el.checked;
        if (hint) { hint.style.color = '#dd5c7a'; hint.textContent = 'Network error. Please try again.'; }
    });
}

/* ── Admin toggle: sub-broker (investor) / power to make sub-brokers (broker) ── */
function vuToggleSubBroker(el) {
    const hint = document.getElementById('vuSubBrokerToggleHint');
    const fd = new FormData();
    fd.append('selectedId', el.getAttribute('data-user-id'));
    fd.append('field', el.getAttribute('data-field'));
    fd.append('enabled', el.checked ? 1 : 0);
    const csrfInput = document.querySelector('input[name^="csrf_"]');
    if (csrfInput && csrfInput.name && csrfInput.value) fd.append(csrfInput.name, csrfInput.value);
    el.disabled = true;
    fetch('<?= site_url('profile/toggleSubBroker') ?>', { method: 'POST', body: fd, headers: { 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
    .then(async r => ({ ok: r.ok, payload: await r.json().catch(() => null) }))
    .then(res => {
        el.disabled = false;
        if (res.payload && res.payload.csrf_name && res.payload.csrf_hash) {
            document.querySelectorAll('input[name^="csrf_"]').forEach(i => { i.name = res.payload.csrf_name; i.value = res.payload.csrf_hash; });
        }
        const ok = res.ok && res.payload && res.payload.ok;
        if (!ok) el.checked = !el.checked;
        if (hint) { hint.style.color = ok ? '#43a88f' : '#dd5c7a'; hint.textContent = (res.payload && res.payload.message) || 'Could not save the change.'; }
    })
    .catch(() => {
        el.disabled = false;
        el.checked = !el.checked;
        if (hint) { hint.style.color = '#dd5c7a'; hint.textContent = 'Network error. Please try again.'; }
    });
}

/* ── Admin toggle: allow this user to pay pending purchases with income ── */
const VU_PWI_HINT_DEFAULT = 'When on, a “Pay with Income” button appears on this user’s pending payment.';
function vuTogglePayIncome(el) {
    const enabled = el.checked ? 1 : 0;
    const userId  = el.getAttribute('data-user-id');
    const hint    = document.getElementById('vuPayIncomeToggleHint');
    el.disabled = true;

    const fd = new FormData();
    fd.append('selectedId', userId);
    fd.append('enabled', enabled);
    const csrfInput = document.querySelector('input[name^="csrf_"]');
    if (csrfInput && csrfInput.name && csrfInput.value) {
        fd.append(csrfInput.name, csrfInput.value);
    }

    fetch('<?= site_url('profile/togglePayWithIncomePermission') ?>', {
        method: 'POST',
        body: fd,
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        credentials: 'same-origin'
    })
    .then(async r => {
        let payload = null;
        try { payload = await r.json(); } catch (e) {}
        return { ok: r.ok, status: r.status, payload };
    })
    .then(res => {
        el.disabled = false;
        if (res.payload && res.payload.csrf_name && res.payload.csrf_hash) {
            document.querySelectorAll('input[name^="csrf_"]').forEach(i => {
                i.name  = res.payload.csrf_name;
                i.value = res.payload.csrf_hash;
            });
        }
        if (res.ok && res.payload && res.payload.ok) {
            if (hint) {
                hint.style.color = '#43a88f';
                hint.textContent = res.payload.message;
                setTimeout(() => { hint.style.color = ''; hint.textContent = VU_PWI_HINT_DEFAULT; }, 2500);
            }
        } else {
            el.checked = !el.checked;
            const msg = (res.payload && res.payload.message) ? res.payload.message : 'Could not save the change.';
            if (hint) { hint.style.color = '#dd5c7a'; hint.textContent = msg; }
        }
    })
    .catch(() => {
        el.disabled = false;
        el.checked = !el.checked;
        if (hint) { hint.style.color = '#dd5c7a'; hint.textContent = 'Network error. Please try again.'; }
    });
}

function vuSaveRefundCharge(btn) {
    const hint = document.getElementById('vuRefundChargeHint');
    const fd = new FormData();
    fd.append('selectedId', btn.getAttribute('data-user-id'));
    fd.append('amount', document.getElementById('vuRefundCharge').value.trim());
    const csrfInput = document.querySelector('input[name^="csrf_"]');
    if (csrfInput && csrfInput.name && csrfInput.value) fd.append(csrfInput.name, csrfInput.value);
    btn.disabled = true;
    const orig = btn.innerHTML;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
    fetch('<?= site_url('profile/saveRefundAdminCharge') ?>', { method: 'POST', body: fd, headers: { 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
        .then(async r => { let p = null; try { p = await r.json(); } catch (e) {} return { ok: r.ok, p }; })
        .then(res => {
            if (res.p && res.p.csrf_name && res.p.csrf_hash) {
                document.querySelectorAll('input[name^="csrf_"]').forEach(i => { i.name = res.p.csrf_name; i.value = res.p.csrf_hash; });
            }
            const good = res.ok && res.p && res.p.ok;
            const msg  = (res.p && res.p.message) ? res.p.message : 'Could not save the change.';
            if (hint) { hint.style.color = good ? '#43a88f' : '#dd5c7a'; hint.textContent = msg; }
            if (window.gsAlert) gsAlert(msg, good ? 'success' : 'danger');
        })
        .catch(() => { if (window.gsAlert) gsAlert('Network error. Please try again.', 'danger'); })
        .finally(() => { btn.disabled = false; btn.innerHTML = orig; });
}

const VU_RR_HINT_DEFAULT = 'When on, a “Request Refund” button appears on this user’s Purchase History page.';
function vuToggleRefundRequest(el) {
    const enabled = el.checked ? 1 : 0;
    const userId  = el.getAttribute('data-user-id');
    const hint    = document.getElementById('vuRefundRequestToggleHint');
    el.disabled = true;

    const fd = new FormData();
    fd.append('selectedId', userId);
    fd.append('enabled', enabled);
    const csrfInput = document.querySelector('input[name^="csrf_"]');
    if (csrfInput && csrfInput.name && csrfInput.value) {
        fd.append(csrfInput.name, csrfInput.value);
    }

    fetch('<?= site_url('profile/toggleRefundRequest') ?>', {
        method: 'POST',
        body: fd,
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        credentials: 'same-origin'
    })
    .then(async r => {
        let payload = null;
        try { payload = await r.json(); } catch (e) {}
        return { ok: r.ok, status: r.status, payload };
    })
    .then(res => {
        el.disabled = false;
        if (res.payload && res.payload.csrf_name && res.payload.csrf_hash) {
            document.querySelectorAll('input[name^="csrf_"]').forEach(i => {
                i.name  = res.payload.csrf_name;
                i.value = res.payload.csrf_hash;
            });
        }
        if (res.ok && res.payload && res.payload.ok) {
            if (hint) {
                hint.style.color = '#43a88f';
                hint.textContent = res.payload.message;
                setTimeout(() => { hint.style.color = ''; hint.textContent = VU_RR_HINT_DEFAULT; }, 2500);
            }
        } else {
            el.checked = !el.checked;
            const msg = (res.payload && res.payload.message) ? res.payload.message : 'Could not save the change.';
            if (hint) { hint.style.color = '#dd5c7a'; hint.textContent = msg; }
        }
    })
    .catch(() => {
        el.disabled = false;
        el.checked = !el.checked;
        if (hint) { hint.style.color = '#dd5c7a'; hint.textContent = 'Network error. Please try again.'; }
    });
}

/**
 * Switch this user between Online KYC and documents for the refund gate.
 *
 * The reply carries what is still outstanding under whichever route is now in
 * force, so the admin sees the consequence of the switch immediately rather
 * than having to reload and work it out.
 */
function vuToggleOnlineKyc(el) {
    const enabled = el.checked ? 1 : 0;
    const userId  = el.getAttribute('data-user-id');
    const hint    = document.getElementById('vuOnlineKycToggleHint');
    el.disabled = true;

    const body = new URLSearchParams();
    body.append('selectedId', userId);
    body.append('enabled', enabled);
    body.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

    fetch('<?= site_url('profile/toggleOnlineKyc') ?>', {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body: body
    })
    .then(r => r.json())
    .then(res => {
        el.disabled = false;
        if (!res.ok) {
            el.checked = !el.checked;
            if (hint) { hint.style.color = '#dd5c7a'; hint.textContent = res.message || 'Could not save.'; }
            return;
        }
        if (hint) {
            hint.style.color = '';
            hint.innerHTML = (enabled
                ? 'On — this user must complete Online KYC before a refund.'
                : 'Off — documents accepted instead: PAN card, Aadhaar front, Aadhaar back, and at least one bank account.')
                + (res.pending && res.pending.length
                    ? '<br><strong>Still outstanding:</strong> ' + res.pending.join(', ') + '.'
                    : '<br><strong>Nothing outstanding</strong> — this user can request a refund.');
        }
    })
    .catch(() => {
        el.disabled = false;
        el.checked = !el.checked;
        if (hint) { hint.style.color = '#dd5c7a'; hint.textContent = 'Network error. Please try again.'; }
    });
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
    downgrade: {
        type:    'cf-danger',
        icon:    '<i class="uil uil-arrow-down"></i>',
        title:   'Downgrade User Rank?',
        msg:     'Reward records for ranks above the selected rank will be permanently removed and the downgrade will be recorded.',
        badge:   '<i class="uil uil-exclamation-triangle"></i> Removes Earned Rewards',
        okIcon:  '<i class="uil uil-arrow-down"></i>',
        okLabel: 'Yes, Downgrade',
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
    if (cfKey === 'downgrade') {
        // Require both a lower rank selection and a non-empty reason.
        const sel    = formEl.querySelector('.rank-downgrade-select');
        const reason = formEl.querySelector('.rank-downgrade-reason');
        const warn   = formEl.querySelector('#downgrade-warn');
        const hasRank   = sel && sel.value !== '';
        const hasReason = reason && reason.value.trim() !== '';
        if (!hasRank || !hasReason) {
            if (warn) warn.classList.add('show');
            if (!hasRank && sel) { sel.focus(); }
            else if (!hasReason && reason) { reason.focus(); }
            return; // block
        }
        if (warn) warn.classList.remove('show');
    }
    _origPfConfirm(cfKey, formEl);
};

/* ══════════════════════════════════════════════════════
   ADDON USERS PANEL — admin view, modal on card click
══════════════════════════════════════════════════════ */
const _VBASE  = '<?= base_url() ?>';
const _VDUMMY = '<?= base_url('assets/images/dummy-image-grey.jpg') ?>';
const _VSTMAP = {
    '0': { label:'Pending',  bg:'#fbf3dd', color:'#8a6414', border:'#f0dba3', icon:'⏳' },
    '1': { label:'Approved', bg:'#e7f6f1', color:'#1f7a64', border:'#6ee7b7', icon:'✓'  },
    '5': { label:'Rejected', bg:'#fdecf0', color:'#b23a57', border:'#f6c3cf', icon:'✗'  },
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

        let html = `<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(min(300px,100%),1fr));gap:16px;">`;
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
                ${a.verified == 5 ? `<div style="background:#fdecf0;padding:6px 16px;font-size:.73rem;color:#b23a57;border-top:1px solid #f6c3cf;">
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

        ${sectionHead('uil-postcard','KYC Details')}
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
        <div style="background:#fdecf0;border:1px solid #f6c3cf;border-radius:8px;padding:12px 16px;font-size:.82rem;color:#b23a57;margin-top:4px;">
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
document.getElementById('vam-btn-delete').addEventListener('click', async function() {
    const id = _vaCurrentId; if (!id) return;
    if (!await gsConfirm({ title: 'Delete addon user?',
        message: 'This addon user will be permanently deleted.',
        detail: 'This cannot be undone.', tone: 'danger', okLabel: 'Delete user' })) return;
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




<?= view('partials/confirm_dialog') ?>
</body>
</html>
