<?php
// secure_doc_url() lives in app/Helpers/upload_helper.php. Loaded here
// rather than relying on BaseController::$helpers: a view that calls a
// helper must not depend on which controller happened to render it.
helper('upload');
// Plain investors cannot recruit: no rank, no referral / short URLs (blank $ref hides that tab).
helper('team');
$plainInvestor = is_plain_investor($user);
if ($plainInvestor) { $ref = ''; }
$typeTag = (int) ($user['is_sub_broker'] ?? 0) === 1 && ($user['broker_investor'] ?? '') === 'Investor' ? 'Sub-Broker' : ($user['broker_investor'] ?? '');
// RERA agent number: only members who earn commission need it — brokers, sub-brokers,
// anyone already paid (same rule as the admin RERA list).
$reraNo   = trim((string) ($user['rera_agent_no'] ?? ''));
$showRera = strtolower((string) ($user['broker_investor'] ?? '')) === 'broker'
    || (int) ($user['is_sub_broker'] ?? 0) === 1
    || (float) ($total_income ?? 0) > 0
    || $reraNo !== '';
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
   ANGC Infra USER PROFILE  ·  Modern Clean Redesign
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

/* ──────────────────────────────────────────────────────────
   HERO HEADER  (avatar + name all inside the banner)
────────────────────────────────────────────────────────── */
.pf-hero {
    background: linear-gradient(135deg, #1e1b4b 0%, #312e81 40%, #d94a2b 70%, #333333 100%);
    position: relative;
    overflow: hidden;
    padding: 36px 32px 28px;
}
/* subtle texture layers */
.pf-hero::before {
    content: '';
    position: absolute; inset: 0; pointer-events: none;
    background:
        radial-gradient(ellipse 55% 120% at 5% 60%, rgba(51,51,51,.30) 0%, transparent 65%),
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
    background: #e2b84d;
    border-radius: 50%; border: 2px solid #fff;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; color: #fff; font-size: 11px;
    transition: transform .2s, background .2s;
}
.pf-avatar-cam:hover { background: #e2b84d; transform: scale(1.12); }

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

/* ──────────────────────────────────────────────────────────
   USER INFO — CREDIT CARD
────────────────────────────────────────────────────────── */
.pf-cc {
    position: relative;
    width: 100%;
    max-width: 500px;
    border-radius: 16px;
    padding: 20px 22px 18px;
    color: #fff;
    /* same card as the member theme (angc-member.css), so admin and staff profiles match */
    background:
        radial-gradient(circle at 88% -10%, rgba(191, 224, 251, .42), transparent 52%),
        radial-gradient(circle at -8% 112%, rgba(207, 190, 238, .34), transparent 50%),
        linear-gradient(135deg, #2c2d32 0%, #1b1c1f 48%, #0e0e10 100%);
    border: 1px solid rgba(255, 255, 255, .14);
    box-shadow: 0 18px 40px rgba(28, 28, 30, .28);
    overflow: hidden;
}
.pf-cc-sheen {
    position: absolute; top: -60%; left: -25%;
    width: 55%; height: 220%;
    background: linear-gradient(110deg, transparent 20%, rgba(255, 255, 255, .12), transparent 60%);
    transform: rotate(18deg); pointer-events: none;
}
.pf-cc-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; margin-bottom: 16px; position: relative; z-index: 1; }
.pf-cc-chip {
    width: 44px; height: 32px; border-radius: 7px; flex-shrink: 0;
    background: #EAD58A;
    box-shadow: inset 0 0 0 1px rgba(0,0,0,.15);
    position: relative;
}
.pf-cc-chip::before, .pf-cc-chip::after {
    content:''; position:absolute; left:6px; right:6px; height:1px; background: rgba(0,0,0,.22);
}
.pf-cc-chip::before { top: 11px; }
.pf-cc-chip::after  { top: 20px; }
.pf-cc-badges { display: flex; gap: 6px; flex-wrap: wrap; justify-content: flex-end; }
.pf-cc-badge {
    font-size: .64rem; font-weight: 800; letter-spacing: .4px; text-transform: uppercase;
    padding: 4px 10px; border-radius: 20px; display: inline-flex; align-items: center; gap: 4px;
    backdrop-filter: blur(3px); white-space: nowrap;
}
.pf-cc-badge.is-verified { background: rgba(67,168,143,.28); color:#bfe6da; border:1px solid rgba(167,243,208,.4); }
.pf-cc-badge.is-pending  { background: rgba(226, 184, 77,.28); color:#f0dba3; border:1px solid rgba(252,211,77,.4); }
.pf-cc-badge.is-rejected { background: rgba(221,92,122,.28);  color:#f6c3cf; border:1px solid rgba(252,165,165,.4); }
.pf-cc-badge.is-default  { background: rgba(255,255,255,.16); color:#fff;   border:1px solid rgba(255,255,255,.3); }
.pf-cc-number {
    position: relative; z-index: 1;
    font-family: 'DM Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
    font-size: 1.5rem; font-weight: 500; letter-spacing: 3px;
    text-shadow: 0 1px 2px rgba(0,0,0,.35); line-height: 1.1; word-break: break-word;
}
.pf-cc-numlabel {
    position: relative; z-index: 1;
    font-size: .6rem; text-transform: uppercase; letter-spacing: 1.5px;
    color: rgba(255,255,255,.6); margin: 4px 0 14px;
}
.pf-cc-bottom { position: relative; z-index: 1; display: flex; align-items: center; justify-content: space-between; gap: 16px; }
.pf-cc-holder { min-width: 0; display: flex; align-items: center; gap: 14px; flex: 1; }
.pf-cc-holder-text { min-width: 0; }
.pf-cc-cap { font-size: .58rem; text-transform: uppercase; letter-spacing: 1.2px; color: rgba(255,255,255,.55); margin-bottom: 3px; }
.pf-cc-name { font-size: 1.02rem; font-weight: 700; line-height: 1.15; }

/* On-card avatar */
.pf-cc-avatar-shell { position: relative; flex-shrink: 0; }
.pf-cc-avatar {
    width: 58px; height: 58px; border-radius: 50%;
    border: 2px solid rgba(255,255,255,.85); object-fit: cover; display: block;
    background: rgba(255,255,255,.2); box-shadow: 0 4px 14px rgba(0,0,0,.35);
}
.pf-cc-avatar-cam {
    position: absolute; bottom: -2px; right: -2px;
    width: 22px; height: 22px; background: #e2b84d; border-radius: 50%;
    border: 2px solid #fff; display: flex; align-items: center; justify-content: center;
    cursor: pointer; color: #fff; font-size: 10px; transition: transform .2s, background .2s;
}
.pf-cc-avatar-cam:hover { background: #e2b84d; transform: scale(1.12); }
.pf-cc-avatar-cam::after { content: ''; position: absolute; inset: -10px; } /* a bigger area to tap than the 22px dot */
/* iPhones turn long numbers into blue phone links; on this card they stay the card's own colour */
.pf-cc-number a, .pf-cc-contact a, .pf-cc a[x-apple-data-detectors] { color: inherit !important; text-decoration: none !important; }

.pf-cc-meta { text-align: right; flex-shrink: 0; }
.pf-cc-rank { font-size: .82rem; font-weight: 700; line-height: 1.2; }
.pf-cc-pct { display: inline-block; font-size: .72rem; font-weight: 700; color: #EAD58A; margin-left: 2px; }

/* Contact — full-width, each item kept to a single line */
.pf-cc-contact { position: relative; z-index: 1; margin-top: 14px; display: flex; flex-wrap: wrap; gap: 6px 24px; font-size: .76rem; color: rgba(255,255,255,.85); }
.pf-cc-contact > span { display: inline-flex; align-items: center; gap: 7px; min-width: 0; max-width: 100%; }
.pf-cc-contact > span > .t { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.pf-cc-contact i { flex-shrink: 0; opacity: .85; font-size: .85rem; }

/* Type badge (brand) shown at the card top with the status */
.pf-cc-badge.is-type { background: rgba(255,255,255,.2); color: #fff; border: 1px solid rgba(255,255,255,.4); font-style: italic; letter-spacing: .6px; }
@media (max-width: 560px) {
    .pf-cc-number { font-size: 1.2rem; letter-spacing: 2px; }
    .pf-cc-contact { font-size: .68rem; }
}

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
    overflow-y: hidden;          /* the active tab's -2px margin made a stray vertical scrollbar */
}
/* no visible bar (like the rest of the site); the strip still swipes sideways */
.pf-tabs { scrollbar-width: none; }
.pf-tabs::-webkit-scrollbar { display: none; }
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
@media (max-width: 1199.98px) {
    /* tablets (and iPad landscape beside the menu): status card above the details, stats in an even grid */
    .pf-grid { grid-template-columns: 1fr; }
    .pf-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); padding: 0 16px; }
    .pf-stat { margin-right: 0; padding: 14px 12px; border-right: 0; }
}
/* Phones and tablets: a plain card on a plain background, pen button for edit, Submit for Verification full width */
.pf-cc-edit { width: 30px; height: 30px; border-radius: 50%; border: 0; display: inline-flex; align-items: center; justify-content: center; background: rgba(255,255,255,.16); color: #fff; font-size: .95rem; padding: 0; cursor: pointer; }
.pf-cc-edit:hover { background: rgba(255,255,255,.28); }
@media (max-width: 991.98px) {
    html body:not(.ng-none) .pf-hero { background: #fff !important; padding: 12px 10px 6px !important; border-radius: 0 !important; margin-bottom: 4px !important; }
    html body:not(.ng-none) .pf-hero::before, html body:not(.ng-none) .pf-hero::after, html body:not(.ng-none) .pf-cc-sheen { display: none !important; }
    html body:not(.ng-none) .pf-hero-inner { flex-direction: column; align-items: stretch; gap: 12px; }
    html body:not(.ng-none) .pf-identity, html body:not(.ng-none) .pf-cc { width: 100% !important; max-width: none !important; }
    html body:not(.ng-none) .pf-cc { background: #1d1d1f !important; box-shadow: none !important; border: 0 !important; border-radius: 20px !important; padding: 18px 18px 16px !important; }
    html body:not(.ng-none) .pf-cc-top { margin-bottom: 18px !important; align-items: center; }
    html body:not(.ng-none) .pf-cc-badges { align-items: center; }
    html body:not(.ng-none) .pf-cc-number { font-size: 1.12rem !important; letter-spacing: 2px !important; margin: 0 0 16px !important; }
    html body:not(.ng-none) .pf-cc-avatar { width: 48px !important; height: 48px !important; }
    html body:not(.ng-none) .pf-cc-holder { gap: 12px !important; }
    html body:not(.ng-none) .pf-cc-name { font-size: .98rem !important; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    /* email and phone on one line; a long email shortens with … */
    html body:not(.ng-none) .pf-cc-contact { flex-direction: row; flex-wrap: nowrap !important; gap: 14px !important; margin-top: 16px !important; padding-top: 14px; }
    html body:not(.ng-none) .pf-cc-contact > span:first-child { flex: 1 1 auto; min-width: 0; }
    html body:not(.ng-none) .pf-cc-contact > span:last-child { flex: 0 0 auto; }
    html body:not(.ng-none) .pf-header-actions { margin-left: 0; width: 100%; }
    html body:not(.ng-none) .pf-header-actions:empty { display: none; }
    html body:not(.ng-none) .pf-header-actions .submitVerify { width: 100%; justify-content: center; }
}
@media (max-width: 575.98px) {
    .pf-body { padding: 14px 10px !important; }
    .pf-card-body { padding: 14px !important; }
}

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
    background: linear-gradient(135deg, #1e1b4b, #d94a2b);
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
.al-warn    { background: var(--amber-lt); border: 1px solid #f0dba3; color: #8a6414; }
.al-danger  { background: var(--red-lt);   border: 1px solid #f6c3cf; color: #b23a57; }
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
.db-ok  { background: var(--green-lt); color: #1f7a64; }
.db-mis { background: var(--red-lt);   color: #b23a57; }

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
    border-color: #43a88f; background: #e7f6f1;
    color: #15803d; box-shadow: 0 0 0 3px rgba(67,168,143,.1);
}
.gst-toggle-opt.active-no {
    border-color: #9ca3af; background: #f3f4f6;
    color: #374151;
}
.gst-toggle-icon { font-size: 1rem; line-height: 1; }
.gst-toggle-icon.yes { color: #43a88f; }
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
    box-shadow: 0 6px 16px rgba(51,51,51,.3);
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
.btn-soft-danger:hover { background: #f6c3cf; }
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
    box-shadow: 0 0 0 3px rgba(221,92,122,.12) !important;
}
.fi-success {
    border-color: var(--green) !important;
    box-shadow: 0 0 0 3px rgba(67,168,143,.10) !important;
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
.upload-circle:hover { background: #fbd5cb; transform: scale(1.06); }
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
                    <!-- User info — Credit Card format -->
                    <div class="pf-identity" data-live="pf-card">
                        <div class="pf-cc">
                            <div class="pf-cc-sheen"></div>

                            <!-- Chip + type & status badges -->
                            <div class="pf-cc-top">
                                <div class="pf-cc-chip"></div>
                                <div class="pf-cc-badges">
                                    <?php if (!empty($user['broker_investor']) && $user['broker_investor'] != 'NA'): ?>
                                        <span class="pf-cc-badge is-type"><?= esc($typeTag) ?></span>
                                    <?php endif; ?>
                                    <?php if ($isVerified): ?>
                                        <span class="pf-cc-badge is-verified"><i class="uil uil-check-circle"></i> Verified</span>
                                    <?php elseif ($v == '1'): ?>
                                        <span class="pf-cc-badge is-pending"><i class="uil uil-clock"></i> Under Review</span>
                                    <?php elseif ($v == '5'): ?>
                                        <span class="pf-cc-badge is-rejected"><i class="uil uil-times-circle"></i> Rejected</span>
                                    <?php else: ?>
                                        <span class="pf-cc-badge is-default">Unverified</span>
                                    <?php endif; ?>
                                    <?php if ($disabledForm == 'disabled'): ?>
                                        <button type="button" class="pf-cc-edit edit-user-btn d-lg-none" data-id="<?= $user['id'] ?>" aria-label="Edit profile" title="Edit profile"><i class="uil uil-pen"></i></button>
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
                                    <div class="pf-cc-avatar-shell">
                                        <img class="pf-cc-avatar"
                                             src="<?= esc($user['picture'] ?? '') ?>"
                                             alt="<?= esc($user['first_name']) ?>"
                                             onerror="this.src='<?= base_url('assets/images/dummy-image-grey.jpg') ?>'">
                                        <?php /* Deliberately NOT gated on $disabledForm. Verification locks
                                                 the identity fields an admin approved; a photo is not one of
                                                 them, and gating it left verified members with no way to ever
                                                 update an out-of-date picture. */ ?>
                                        <div class="pf-cc-avatar-cam"
                                             data-bs-toggle="modal" data-bs-target="#picModalCenter"
                                             data-bs-backdrop="static" data-bs-keyboard="false"
                                             title="Change photo">
                                            <i class="uil uil-camera"></i>
                                        </div>
                                    </div>
                                    <div class="pf-cc-holder-text">
                                        <div class="pf-cc-cap">Card Holder</div>
                                        <div class="pf-cc-name"><?= esc($user['first_name']) ?> <?= esc($user['last_name']) ?></div>
                                    </div>
                                </div>
                                <?php if (!$plainInvestor): ?>
                                <div class="pf-cc-meta">
                                    <div class="pf-cc-cap">Rank</div>
                                    <div class="pf-cc-rank">
                                        <?= esc($rankname ?? 'User') ?>
                                        <?php if (!is_null($rank_value ?? null)): ?>
                                            <span class="pf-cc-pct"><?= number_format((float)$rank_value, 2) ?>%</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>

                            <!-- Contact — each on its own single row -->
                            <div class="pf-cc-contact">
                                <span><i class="uil uil-envelope"></i><span class="t"><?= esc($user['email']) ?></span></span>
                                <span><i class="uil uil-phone"></i><span class="t"><?= esc($user['mobile']) ?></span></span>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="pf-header-actions">
                        <?php if ($disabledForm == 'disabled'): ?>
                            <button class="btn-ghost-custom edit-user-btn d-none d-lg-inline-flex" data-id="<?= $user['id'] ?>" style="border-color:rgba(255,255,255,.35);color:#fff;">
                                <i class="uil uil-edit"></i> Edit User
                            </button>
                        <?php endif; ?>
                        <?php if ($profileComplete && $v == '0'): ?>
                            <button class="btn-primary-custom submitVerify" style="background:#e2b84d;box-shadow:0 4px 14px rgba(226, 184, 77,.4);">
                                <i class="uil uil-check-circle"></i> Submit for Verification
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- ════════════════════════ STATS STRIP ════════════════════════ -->
            <div class="pf-stats" data-live="pf-stats">
                <?php if (!$plainInvestor): ?>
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
                <?php endif; ?>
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
                <?php if ($showRera): ?>
                <a class="pf-stat" href="#rera-agent" onclick="pfTab('personal', document.querySelector('.pf-tab'))" style="text-decoration:none;color:inherit;">
                    <div class="pf-stat-icon"><i class="uil uil-award"></i></div>
                    <div>
                        <?php if ($reraNo !== ''): ?>
                            <div class="pf-stat-val" style="font-size:1rem;word-break:break-all;"><?= esc($reraNo) ?></div>
                        <?php else: ?>
                            <div class="pf-stat-val" style="font-size:1rem;color:#b23a57;">Not added</div>
                        <?php endif; ?>
                        <div class="pf-stat-lbl">RERA Agent No.</div>
                    </div>
                </a>
                <?php endif; ?>
            </div>

            <?php if (session('success') || session('error')): ?>
                <!-- Upload outcomes. Every document upload used to redirect here in
                     silence, so the page simply reloaded and the member could not
                     tell whether it had worked. -->
                <div style="max-width:1180px;margin:0 auto 4px;padding:0 16px;">
                    <?php if (session('error')): ?>
                        <div class="pf-alert al-danger" style="margin-bottom:16px;" role="alert">
                            <span class="pf-alert-icon">⚠️</span>
                            <div><?= esc(session('error')) ?></div>
                        </div>
                    <?php endif; ?>
                    <?php if (session('success')): ?>
                        <div class="pf-alert al-info" style="margin-bottom:16px;" role="status">
                            <span class="pf-alert-icon">✅</span>
                            <div><?= esc(session('success')) ?></div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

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
                    <?php if (!empty($ref ?? '')): ?>
                    <button class="pf-tab" onclick="pfTab('shorturl',this)" id="tab-shorturl">
                        <i class="uil uil-link"></i> My Short URLs
                        <?php $cusCount = is_array($myCustomShortUrls ?? null) ? count($myCustomShortUrls) : 0; ?>
                        <?php if ($cusCount > 0): ?>
                            <span style="background:var(--blue);color:#fff;font-size:.62rem;font-weight:800;padding:2px 7px;border-radius:20px;min-width:18px;text-align:center;"><?= $cusCount ?></span>
                        <?php endif; ?>
                    </button>
                    <?php endif; ?>
                    <button class="pf-tab" onclick="pfTab('ledger',this)" id="tab-ledger">
                        <i class="uil uil-book-open"></i> Account Ledger
                        <?php
                            // Optional count badge — total of payments + withdrawals
                            $ledgerCount = ($plainInvestor ? 0 : count($ledger['debit'] ?? []) + count($ledger['credit'] ?? [])) + count($ledger['purchases'] ?? []);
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
                    <?php if ($showRera && $reraNo === ''): ?>
                        <div class="pf-alert al-warn" id="rera-reminder" role="status">
                            <span class="pf-alert-icon">📋</span>
                            <div><strong>Add your RERA agent number</strong>The law asks anyone who earns commission on a plot sale to be a RERA registered agent. <a href="#rera-agent" style="font-weight:700;color:inherit;text-decoration:underline;">Add it now</a></div>
                        </div>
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
                                    <?php if ($v == '2' && strtolower((string) ($user['broker_investor'] ?? '')) === 'broker'): ?>
                                        <!-- Broker registration is free — no payment, just verify the profile. -->
                                        <div class="pf-alert al-warn" style="margin-bottom:14px;">
                                            <span class="pf-alert-icon">📝</span>
                                            <div><strong>Verify your account</strong><br>Complete your profile to activate. There is no registration fee.</div>
                                        </div>
                                    <?php elseif ($v == '2'): ?>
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
                                    <?php if (!$plainInvestor): ?>
                                    <div class="info-row">
                                        <div class="info-icon"><i class="uil uil-award"></i></div>
                                        <div><div class="info-lbl">Rank</div><div class="info-val"><?= esc($rankname ?? 'User') ?><?php if (!is_null($rank_value ?? null)): ?> <span style="color:var(--faint);font-size:.8em;"><?= number_format((float)$rank_value, 2) ?>%</span><?php endif; ?></div></div>
                                    </div>
                                    <?php endif; ?>
                                    <div class="info-row">
                                        <div class="info-icon"><i class="uil uil-map-pin-alt"></i></div>
                                        <div><div class="info-lbl">Location</div><div class="info-val"><?= esc($user['city'] ?? '—') ?><?= !empty($user['state']) ? ', '.esc($user['state']) : '' ?></div></div>
                                    </div>
                                </div>
                            </div>


                        </div><!-- /sidebar -->

                        <!-- ── MAIN FORM ── -->
                        <div>
                            <?php if ($showRera): ?>
                            <!-- Its own form: the profile form below is locked once the account is verified. -->
                            <div class="pf-card" id="rera-agent">
                                <div class="pf-card-head">
                                    <h4 class="pf-card-title"><span class="ct-icon"><i class="uil uil-award"></i></span> RERA Agent Number</h4>
                                </div>
                                <div class="pf-card-body">
                                    <form action="<?= site_url('profile/rera') ?>" method="post">
                                        <?= csrf_field() ?>
                                        <label class="fl" for="rera_agent_no">Registration number</label>
                                        <div class="row g-2">
                                            <div class="col-md-8">
                                                <input class="fi" type="text" id="rera_agent_no" name="rera_agent_no" maxlength="60" value="<?= esc($user['rera_agent_no'] ?? '') ?>" placeholder="As printed on your certificate">
                                            </div>
                                            <div class="col-md-4"><button type="submit" class="btn btn-dark w-100 h-100">Save number</button></div>
                                        </div>
                                        <small class="text-muted d-block mt-2">The law asks anyone who earns commission on a plot sale to be a RERA registered agent.</small>
                                    </form>
                                </div>
                            </div>
                            <?php endif; ?>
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

                                    <!-- KYC numbers: entered once, in the Online KYC panel below; these carry them into the profile save. -->
                                    <input type="hidden" id="aadhar" name="aadhar" value="<?= esc($user['aadhar'] ?? '') ?>" <?= $disable ?>>
                                    <input type="hidden" id="pancard" name="pancard" value="<?= esc($user['pancard'] ?? '') ?>" <?= $disable ?>>

                                    <!-- Online KYC Verification (Aadhaar OTP + PAN; bank auto-verifies on add) -->
                                    <!-- id: the withdrawal modal deep-links here (#online-kyc) when a
                                         verified bank account is missing. -->
                                    <div class="pf-card" id="online-kyc">
                                        <div class="pf-card-body">
                                            <?= view('kyc/_panel', [
                                                'kycMode'      => 'self',
                                                'kycId'        => (int) ($user['id'] ?? 0),
                                                'kycEntity'    => $user,
                                                'kycIsCompany' => (($user['entity_type'] ?? 'Individual') === 'Company'),
                                            ]) ?>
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
                    <?php
                        // A verified profile locks its details, which is right: they
                        // were approved. But it also locked KYC document uploads --
                        // and a refund REQUIRES those documents. A verified member
                        // whose documents were never uploaded could therefore never
                        // upload them, and never request a refund. A deadlock with no
                        // way out from inside the account.
                        //
                        // Supplying a MISSING document is not changing an approved
                        // one, so it stays open. Replacing a document that is already
                        // there remains locked, which is what the rule was protecting.
                        $kycLocked = ($disabledForm == 'disabled');
                        $canUpload = [
                            'aadharf' => ! $kycLocked || empty($user['aadharfimage']),
                            'aadharb' => ! $kycLocked || empty($user['aadharbimage']),
                            'pan'     => ! $kycLocked || empty($user['panimage']),
                        ];
                        $anyMissing = in_array(true, [
                            empty($user['aadharfimage']),
                            empty($user['aadharbimage']),
                            empty($user['panimage']),
                        ], true);
                    ?>
                    <?php
                        // Two different things on this page are called KYC, and the
                        // refund refusal points at the other one. A member sent to
                        // "complete your KYC" lands here, uploads documents, and is
                        // refused again -- because a refund checks the Online KYC
                        // flags, which these images do not set. Say so here, where
                        // they are actually looking.
                        $onlineKycDone = ((int) ($user['aadhaar_verified'] ?? 0) === 1)
                                      && ((int) ($user['pan_verified'] ?? 0) === 1)
                                      && ((int) ($user['bank_verified'] ?? 0) === 1);
                    ?>
                    <?php if (! $onlineKycDone): ?>
                        <div class="pf-alert al-warn" style="margin-bottom:20px;">
                            <span class="pf-alert-icon">⚠️</span>
                            <div>
                                <strong>These uploads are not the same as Online KYC.</strong>
                                Refunds and withdrawals need Aadhaar, PAN and bank verification, which are
                                done under
                                <a href="#" onclick="document.querySelector('.pf-tab')?.click();window.scrollTo({top:0,behavior:'smooth'});return false;"><strong>Personal Info → Online KYC Verification</strong></a>.
                                Uploading the documents below does not complete it.
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($kycLocked): ?>
                        <div class="pf-alert al-neutral" style="margin-bottom:20px;">
                            <span class="pf-alert-icon">🔒</span>
                            <div>
                                <?php if ($anyMissing): ?>
                                    Your profile is verified, so documents already on file cannot be replaced.
                                    Anything still missing can be uploaded — a refund request needs all three.
                                <?php else: ?>
                                    Your profile is verified, so these documents cannot be replaced.
                                    Contact support if one needs correcting.
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php
                        // A document may now be a PDF, which cannot go in an <img>.
                        // Tell the tiles which they are looking at, from what is
                        // stored rather than by fetching it.
                        $isPdf = static function (?string $stored): bool {
                            return $stored !== null
                                && strtolower(pathinfo(parse_url($stored, PHP_URL_PATH) ?: $stored, PATHINFO_EXTENSION)) === 'pdf';
                        };
                    ?>
                    <div class="doc-grid">

                        <!-- Aadhaar Front -->
                        <?php
                            $afImg = secure_doc_url($user['aadharfimage'] ?? null, (int) $user['id'], 'aadhar-front');
                        ?>
                        <div class="doc-tile">
                            <div class="doc-img-wrap" <?= $afImg
                                    ? ($isPdf($user['aadharfimage'] ?? null)
                                        /* A PDF cannot go in the lightbox, and the secure URL carries
                                           no extension for the viewer to infer from, so the tile that
                                           knows what it holds decides. */
                                        ? 'onclick="window.open(\''.esc($afImg).'\',\'_blank\',\'noopener\')"'
                                        : 'onclick="openDocLightbox(\''.esc($afImg).'\',\'Aadhaar Front\')"')
                                    : '' ?>>
                                <?php if ($afImg && $isPdf($user['aadharfimage'] ?? null)): ?>
                                    <div class="doc-missing-placeholder" style="color:#b23a57;">
                                        <i class="uil uil-file-alt"></i><span>PDF document</span>
                                    </div>
                                    <div class="doc-view-overlay"><span><i class="uil uil-external-link-alt"></i> Open PDF</span></div>
                                <?php elseif ($afImg): ?>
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
                                        <button class="doc-btn-view" onclick="<?= $isPdf($user['aadharfimage'] ?? null)
                                                ? 'window.open(\''.esc($afImg).'\',\'_blank\',\'noopener\')'
                                                : 'openDocLightbox(\''.esc($afImg).'\',\'Aadhaar Front\')' ?>">
                                            <i class="uil uil-eye"></i> View
                                        </button>
                                    <?php endif; ?>
                                    <?php if ($canUpload['aadharf']): ?>
                                        <button class="doc-btn" data-bs-toggle="modal" data-bs-target="#aadharfModalCenter" data-bs-backdrop="static" data-bs-keyboard="false">
                                            <i class="uil uil-upload"></i> <?= $afImg ? 'Re-upload' : 'Upload' ?>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Aadhaar Back -->
                        <?php
                            $abImg = secure_doc_url($user['aadharbimage'] ?? null, (int) $user['id'], 'aadhar-back');
                        ?>
                        <div class="doc-tile">
                            <div class="doc-img-wrap" <?= $abImg
                                    ? ($isPdf($user['aadharbimage'] ?? null)
                                        /* A PDF cannot go in the lightbox, and the secure URL carries
                                           no extension for the viewer to infer from, so the tile that
                                           knows what it holds decides. */
                                        ? 'onclick="window.open(\''.esc($abImg).'\',\'_blank\',\'noopener\')"'
                                        : 'onclick="openDocLightbox(\''.esc($abImg).'\',\'Aadhaar Back\')"')
                                    : '' ?>>
                                <?php if ($abImg && $isPdf($user['aadharbimage'] ?? null)): ?>
                                    <div class="doc-missing-placeholder" style="color:#b23a57;">
                                        <i class="uil uil-file-alt"></i><span>PDF document</span>
                                    </div>
                                    <div class="doc-view-overlay"><span><i class="uil uil-external-link-alt"></i> Open PDF</span></div>
                                <?php elseif ($abImg): ?>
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
                                        <button class="doc-btn-view" onclick="<?= $isPdf($user['aadharbimage'] ?? null)
                                                ? 'window.open(\''.esc($abImg).'\',\'_blank\',\'noopener\')'
                                                : 'openDocLightbox(\''.esc($abImg).'\',\'Aadhaar Back\')' ?>">
                                            <i class="uil uil-eye"></i> View
                                        </button>
                                    <?php endif; ?>
                                    <?php if ($canUpload['aadharb']): ?>
                                        <button class="doc-btn" data-bs-toggle="modal" data-bs-target="#aadharbModalCenter" data-bs-backdrop="static" data-bs-keyboard="false">
                                            <i class="uil uil-upload"></i> <?= $abImg ? 'Re-upload' : 'Upload' ?>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- PAN Card -->
                        <?php
                            $panImg = secure_doc_url($user['panimage'] ?? null, (int) $user['id'], 'pan');
                        ?>
                        <div class="doc-tile">
                            <div class="doc-img-wrap" <?= $panImg
                                    ? ($isPdf($user['panimage'] ?? null)
                                        /* A PDF cannot go in the lightbox, and the secure URL carries
                                           no extension for the viewer to infer from, so the tile that
                                           knows what it holds decides. */
                                        ? 'onclick="window.open(\''.esc($panImg).'\',\'_blank\',\'noopener\')"'
                                        : 'onclick="openDocLightbox(\''.esc($panImg).'\',\'PAN Card\')"')
                                    : '' ?>>
                                <?php if ($panImg && $isPdf($user['panimage'] ?? null)): ?>
                                    <div class="doc-missing-placeholder" style="color:#b23a57;">
                                        <i class="uil uil-file-alt"></i><span>PDF document</span>
                                    </div>
                                    <div class="doc-view-overlay"><span><i class="uil uil-external-link-alt"></i> Open PDF</span></div>
                                <?php elseif ($panImg): ?>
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
                                        <button class="doc-btn-view" onclick="<?= $isPdf($user['panimage'] ?? null)
                                                ? 'window.open(\''.esc($panImg).'\',\'_blank\',\'noopener\')'
                                                : 'openDocLightbox(\''.esc($panImg).'\',\'PAN Card\')' ?>">
                                            <i class="uil uil-eye"></i> View
                                        </button>
                                    <?php endif; ?>
                                    <?php if ($canUpload['pan']): ?>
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
                                            <div class="gst-field-lbl">Legal / Business Name</div>
                                            <div class="gst-field-val"><?= esc($gstRecord['legal_name'] ?? '—') ?></div>
                                        </div>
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
                                    <?php if ($disabledForm != 'disabled'): ?>
                                        <div class="d-flex gap-2 pt-3" style="border-top:1px solid var(--border);">
                                            <button class="btn-outline-custom" onclick="toggleGstForm(true)">
                                                <i class="uil uil-edit"></i> Edit
                                            </button>
                                            <form method="POST" action="<?= base_url('profile/removegst') ?>"
                                                  data-confirm="Remove your GST registration? This cannot be undone." data-confirm-title="Delete" data-confirm-tone="danger" data-confirm-ok="Delete">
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

                        <?php $companyBrokerEnabled = ((new \App\Models\SettingModel())->getSetting('company_broker_enabled') ?? 'false') === 'true'; ?>
                        <?php if ($companyBrokerEnabled): ?>
                        <!-- GST Form (feature-flagged) -->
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
                                            <label class="fl">Legal / Business Name *</label>
                                            <input class="fi" type="text" name="legal_name" maxlength="255" required
                                                   placeholder="Registered company name"
                                                   value="<?= esc(old('legal_name', $gstRecord['legal_name'] ?? '')) ?>">
                                        </div>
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
                                            <p style="font-size:.71rem;color:var(--faint);margin-top:5px;margin-bottom:0;">The state code (first 2 digits) sets CGST+SGST vs IGST on your commission invoice.</p>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="fl">CIN <span style="color:var(--faint);font-weight:400;">(optional)</span></label>
                                            <input class="fi" type="text" name="company_cin" maxlength="30"
                                                   placeholder="Company CIN (LLP / Pvt / Public)"
                                                   value="<?= esc(old('company_cin', $gstRecord['cin_no'] ?? '')) ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="fl">Registered Address <span style="color:var(--faint);font-weight:400;">(optional)</span></label>
                                            <input class="fi" type="text" name="company_address"
                                                   placeholder="Registered office address"
                                                   value="<?= esc(old('company_address', $gstRecord['registered_address'] ?? '')) ?>">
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
                        <?php elseif (!$isGstReg): ?>
                            <p style="font-size:.83rem;color:var(--faint);">Company / GST registration is not currently available.</p>
                        <?php endif; /* companyBrokerEnabled */ ?>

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
                                       cursor:pointer;font-family:var(--font);box-shadow:0 2px 8px rgba(51,51,51,.3);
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
                 PANEL — CUSTOM SHORT URLs (referral link only)
            ════════════════════════════════════════════════════════ -->
            <?php if (!empty($ref ?? '')): ?>
            <?php
                // ── Local helpers for this panel ───────────────────────
                // The profile owner's type ('Broker' | 'Investor' | 'NA').
                $cusOwnerType = strtolower((string) ($myBrokerInvestor ?? 'NA'));
                // Show Broker URLs for Broker users, and for Investor users
                // only when an admin has granted it (broker_url_enabled).
                $cusShowBroker   = ($cusOwnerType === 'broker')
                                   || ($cusOwnerType === 'investor' && !empty($myBrokerUrlEnabled));
                // Investor URLs are always shown (Broker and Investor users
                // can both share investor-type links).
                $cusShowInvestor = in_array($cusOwnerType, ['broker', 'investor'], true);

                $cusPrefBr = (string) ($shortUrlPrefixBroker   ?? 'a'); // /a/<slug>
                $cusPrefIn = (string) ($shortUrlPrefixInvestor ?? 'b'); // /b/<slug>

                // Default referral URLs built from the auto-generated short code.
                $cusDefBroker   = !empty($myShortCode) ? site_url($cusPrefBr . '/' . $myShortCode) : '';
                $cusDefInvestor = !empty($myShortCode) ? site_url($cusPrefIn . '/' . $myShortCode) : '';

                // Where each short link actually lands (ProfileController::
                // redirectTyped() appends br / in). Shown so the member can see
                // the link carries their code AND the right type.
                $cusLongBroker   = site_url('register?ref=' . $ref . 'br');
                $cusLongInvestor = site_url('register?ref=' . $ref . 'in');
            ?>
            <div id="panel-shorturl" class="pf-panel" data-live="pf-shorturl">
                <div class="pf-body">

                    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:16px;">
                        <div>
                            <h3 style="font-size:1rem;font-weight:700;color:var(--ink);margin:0 0 2px;">My Referral &amp; Custom Short URLs</h3>
                            <p style="font-size:.78rem;color:var(--muted);margin:0;">Share these links to refer new users. Custom names must be unique across the system.</p>
                        </div>
                    </div>

                    <?php if (!$isVerified): ?>
                    <!-- Referral links are visible but inactive until the owner verifies. -->
                    <div style="background:#fbf3dd;border:1px solid #f0dba3;color:#8a6414;border-radius:10px;padding:10px 14px;margin-bottom:14px;font-size:.82rem;display:flex;align-items:center;gap:8px;">
                        <i class="uil uil-info-circle" style="font-size:1.1rem;"></i>
                        <span><strong>Verify your profile to activate these links.</strong> You can see your referral codes now, but they will only start onboarding brokers/investors once your account is verified.</span>
                    </div>
                    <?php endif; ?>

                    <!-- Default referral links (one card per available type) -->
                    <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(280px, 1fr));gap:12px;margin-bottom:18px;<?= !$isVerified ? 'opacity:.6;pointer-events:none;' : '' ?>">
                        <?php if ($cusShowBroker && $cusDefBroker !== ''): ?>
                        <div class="ref-box" style="background:linear-gradient(135deg, #8a6414, #e2b84d);text-align:left;">
                            <div class="ref-box-lbl"><i class="uil uil-briefcase"></i> &nbsp;Default Broker Referral URL</div>
                            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-top:6px;">
                                <div class="ref-box-url" style="font-size:.85rem;opacity:.95;flex:1;min-width:0;word-break:break-all;font-weight:600;"><?= esc($cusDefBroker) ?></div>
                                <button type="button" class="btn-ghost-custom"
                                        style="padding:6px 12px;font-size:.74rem;border-color:rgba(255,255,255,.4);color:#fff;background:rgba(255,255,255,.12);"
                                        onclick="cusCopy('<?= esc($cusDefBroker, 'js') ?>', this)">
                                    <i class="uil uil-copy"></i> Copy
                                </button>
                            </div>
                            <div style="font-size:.72rem;opacity:.8;margin-top:6px;word-break:break-all;">Opens: <?= esc($cusLongBroker) ?> &nbsp;·&nbsp; <strong>br</strong> = Broker</div>
                        </div>
                        <?php endif; ?>

                        <?php if ($cusShowInvestor && $cusDefInvestor !== ''): ?>
                        <div class="ref-box" style="text-align:left;">
                            <div class="ref-box-lbl"><i class="uil uil-chart-pie"></i> &nbsp;Default Investor Referral URL</div>
                            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-top:6px;">
                                <div class="ref-box-url" style="font-size:.85rem;opacity:.95;flex:1;min-width:0;word-break:break-all;font-weight:600;"><?= esc($cusDefInvestor) ?></div>
                                <button type="button" class="btn-ghost-custom"
                                        style="padding:6px 12px;font-size:.74rem;border-color:rgba(255,255,255,.4);color:#fff;background:rgba(255,255,255,.12);"
                                        onclick="cusCopy('<?= esc($cusDefInvestor, 'js') ?>', this)">
                                    <i class="uil uil-copy"></i> Copy
                                </button>
                            </div>
                            <div style="font-size:.72rem;opacity:.8;margin-top:6px;word-break:break-all;">Opens: <?= esc($cusLongInvestor) ?> &nbsp;·&nbsp; <strong>in</strong> = Investor</div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Create form -->
                    <div class="pf-card" style="margin-bottom:18px;">
                        <div class="pf-card-head">
                            <h4 class="pf-card-title"><span class="ct-icon"><i class="uil uil-plus-circle"></i></span> Create a new custom short URL</h4>
                        </div>
                        <div class="pf-card-body">
                            <div class="row g-2 align-items-end">
                                <div class="col-12 col-md-8">
                                    <label for="cusCustomName" style="font-size:.74rem;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:4px;">Custom Name</label>
                                    <div style="display:flex;align-items:stretch;border:1px solid var(--line);border-radius:var(--r-sm);overflow:hidden;background:#fff;">
                                        <span style="background:#f1f5f9;color:var(--muted);padding:9px 12px;font-size:.82rem;display:flex;align-items:center;border-right:1px solid var(--line);white-space:nowrap;"><?= esc(rtrim(site_url(''), '/')) ?>/…/</span>
                                        <input type="text"
                                               id="cusCustomName"
                                               class="form-control"
                                               placeholder="your-name"
                                               maxlength="32"
                                               autocomplete="off"
                                               style="border:none;box-shadow:none;font-size:.88rem;padding:9px 12px;flex:1;outline:none;">
                                    </div>
                                    <div id="cusHint" style="font-size:.72rem;color:var(--muted);margin-top:6px;">
                                        <i class="uil uil-info-circle"></i> 4–32 chars · letters, numbers, hyphen or underscore · must not end in "br" or "in".
                                    </div>
                                </div>
                                <div class="col-12 col-md-4 d-grid">
                                    <button type="button"
                                            id="cusCreateBtn"
                                            class="btn-primary-custom"
                                            onclick="cusCreate()"
                                            style="padding:10px 16px;">
                                        <i class="uil uil-link-add"></i> Generate
                                    </button>
                                </div>
                            </div>
                            <?php if ($cusShowBroker && $cusShowInvestor): ?>
                                <div style="margin-top:10px;padding:8px 12px;background:#f8fafc;border:1px solid var(--line);border-radius:var(--r-sm);font-size:.74rem;color:var(--muted);">
                                    <i class="uil uil-info-circle"></i> One custom name will generate <strong>both</strong> a Broker referral URL and an Investor referral URL.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Existing custom short URLs list -->
                    <h4 style="font-size:.85rem;font-weight:700;color:var(--ink);margin:0 0 10px;">Your custom links</h4>
                    <div id="cusList">
                        <?php if (empty($myCustomShortUrls)): ?>
                            <div id="cusEmpty" style="text-align:center;padding:30px 16px;border:1px dashed var(--line);border-radius:var(--r-sm);color:var(--muted);font-size:.82rem;">
                                <i class="uil uil-link-broken" style="font-size:1.4rem;display:block;margin-bottom:6px;opacity:.6;"></i>
                                You haven't created any custom short URLs yet.
                            </div>
                        <?php else: ?>
                            <?php foreach ($myCustomShortUrls as $row): ?>
                                <?php
                                    $rowObj   = is_object($row) ? $row : (object) $row;
                                    $rowCode  = $rowObj->short_code ?? '';
                                    $rowHits  = (int) ($rowObj->hits ?? 0);
                                    $rowCre   = $rowObj->created_at ?? '';
                                    $rowBrUrl = site_url($cusPrefBr . '/' . $rowCode);
                                    $rowInUrl = site_url($cusPrefIn . '/' . $rowCode);
                                ?>
                                <div class="cus-item" style="padding:12px 14px;border:1px solid var(--line);border-radius:var(--r-sm);margin-bottom:8px;background:#fff;">
                                    <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-bottom:8px;">
                                        <div style="font-size:.92rem;font-weight:700;color:var(--ink);">
                                            <i class="uil uil-link" style="opacity:.6;"></i> <?= esc($rowCode) ?>
                                        </div>
                                        <div style="font-size:.72rem;color:var(--muted);">
                                            <i class="uil uil-eye"></i> <?= $rowHits ?> hits
                                            <?php if ($rowCre): ?>
                                                · <i class="uil uil-calendar-alt"></i> <?= esc(date('d M Y', strtotime($rowCre))) ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <?php if ($cusShowBroker): ?>
                                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;padding:6px 8px;background:#fbf3dd;border-radius:6px;margin-bottom:5px;">
                                        <span style="font-size:.68rem;font-weight:700;color:#8a6414;background:#f0dba3;padding:2px 8px;border-radius:20px;letter-spacing:.4px;text-transform:uppercase;">Broker</span>
                                        <div style="flex:1;min-width:160px;font-size:.82rem;color:var(--ink);word-break:break-all;"><?= esc($rowBrUrl) ?></div>
                                        <button type="button" class="btn-outline-custom"
                                                style="padding:4px 10px;font-size:.7rem;"
                                                onclick="cusCopy('<?= esc($rowBrUrl, 'js') ?>', this)">
                                            <i class="uil uil-copy"></i> Copy
                                        </button>
                                    </div>
                                    <?php endif; ?>

                                    <?php if ($cusShowInvestor): ?>
                                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;padding:6px 8px;background:#fdeee9;border-radius:6px;">
                                        <span style="font-size:.68rem;font-weight:700;color:#d94a2b;background:#fbd5cb;padding:2px 8px;border-radius:20px;letter-spacing:.4px;text-transform:uppercase;">Investor</span>
                                        <div style="flex:1;min-width:160px;font-size:.82rem;color:var(--ink);word-break:break-all;"><?= esc($rowInUrl) ?></div>
                                        <button type="button" class="btn-outline-custom"
                                                style="padding:4px 10px;font-size:.7rem;"
                                                onclick="cusCopy('<?= esc($rowInUrl, 'js') ?>', this)">
                                            <i class="uil uil-copy"></i> Copy
                                        </button>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <!-- Hidden config for JS (so the JS doesn't need to inline PHP) -->
                    <script>
                        window.CUS_CONFIG = {
                            showBroker: <?= $cusShowBroker ? 'true' : 'false' ?>,
                            showInvestor: <?= $cusShowInvestor ? 'true' : 'false' ?>
                        };
                    </script>

                </div>
            </div><!-- /panel-shorturl -->
            <?php endif; // !empty($ref) ?>

            <!-- ════════════════════════════════════════════════════════
                 PANEL — PAYMENT & WITHDRAWAL LEDGER
            ════════════════════════════════════════════════════════ -->
            <div id="panel-ledger" class="pf-panel" data-live="pf-ledger">
                <div class="pf-body">
                    <?= view('profile/_ledger_tab', ['ledger' => $ledger ?? [], 'purchasesOnly' => $plainInvestor]) ?>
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
                    <input type="file" name="picfile" id="picfile" class="input_hidden" onchange="ngUploadPhoto(this)" accept="image/*">
                    <div class="upload-circle" onclick="document.getElementById('picfile').click()">
                        <i class="uil uil-image-upload"></i>
                    </div>
                    <p class="text-muted" id="picUploadHint" style="font-size:.84rem;margin:0;">Click to select a photo</p>
                </form>
                <script>
                // A phone photo is several MB and the server takes 512 KB: shrink it here first, so any photo just works.
                function ngUploadPhoto(input) {
                    const file = input.files[0];
                    if (!file) return;
                    document.getElementById('picUploadHint').textContent = 'Uploading your photo…';
                    const send = () => input.form.submit();
                    if (file.size <= 500 * 1024) return send();
                    const img = new Image();
                    img.onerror = send;   // not readable here (a PDF, say): the server says what is wrong with it
                    img.onload = () => {
                        const scale = Math.min(1, 800 / Math.max(img.width, img.height));
                        const canvas = document.createElement('canvas');
                        canvas.width = Math.round(img.width * scale);
                        canvas.height = Math.round(img.height * scale);
                        canvas.getContext('2d').drawImage(img, 0, 0, canvas.width, canvas.height);
                        canvas.toBlob(blob => {
                            try {
                                const picked = new DataTransfer();
                                picked.items.add(new File([blob], 'photo.jpg', { type: 'image/jpeg' }));
                                input.files = picked.files;
                            } catch (e) { /* older phone: send the original, the server explains if it is too big */ }
                            send();
                        }, 'image/jpeg', 0.85);
                    };
                    img.src = URL.createObjectURL(file);
                }
                </script>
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
                    <input type="file" name="aadharffile" id="aadharffile" class="input_hidden" onchange="form_aadharf_upload.submit()" accept="<?= \App\Services\KycService::docAccept() ?>">
                    <div class="upload-circle" onclick="document.getElementById('aadharffile').click()">
                        <i class="uil uil-image-upload"></i>
                    </div>
                    <p class="text-muted" style="font-size:.84rem;margin:0;">Click to select your Aadhaar front</p>
                        <p class="text-muted" style="font-size:.72rem;margin:6px 0 0;">Image or PDF, up to <?= \App\Services\KycService::docMaxLabel() ?></p>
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
                    <input type="file" name="aadharbfile" id="aadharbfile" class="input_hidden" onchange="form_aadharb_upload.submit()" accept="<?= \App\Services\KycService::docAccept() ?>">
                    <div class="upload-circle" onclick="document.getElementById('aadharbfile').click()">
                        <i class="uil uil-image-upload"></i>
                    </div>
                    <p class="text-muted" style="font-size:.84rem;margin:0;">Click to select your Aadhaar back</p>
                        <p class="text-muted" style="font-size:.72rem;margin:6px 0 0;">Image or PDF, up to <?= \App\Services\KycService::docMaxLabel() ?></p>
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
                    <input type="file" name="panfile" id="panfile" class="input_hidden" onchange="form_pan_upload.submit()" accept="<?= \App\Services\KycService::docAccept() ?>">
                    <div class="upload-circle" onclick="document.getElementById('panfile').click()">
                        <i class="uil uil-image-upload"></i>
                    </div>
                    <p class="text-muted" style="font-size:.84rem;margin:0;">Click to select your PAN card</p>
                        <p class="text-muted" style="font-size:.72rem;margin:6px 0 0;">Image or PDF, up to <?= \App\Services\KycService::docMaxLabel() ?></p>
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
                    <i class="uil uil-user-check me-2"></i><?= $isAdmin ? 'Admin — Edit User' : 'Edit Profile' ?>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editUserForm" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="user_id" id="modal_user_id">
                    <?php if ($isAdmin): /* a member's own edit never carries KYC numbers, GST or account status */ ?>
                    <input type="hidden" name="aadhar"  id="modal_aadhar">
                    <input type="hidden" name="pancard" id="modal_pancard">
                    <?php endif; ?>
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
                        <?php if ($isAdmin): ?>
                        <div class="col-md-6"><label class="form-label">Status</label>
                            <select class="form-select" name="status" id="modal_status"><option value="active">Active</option><option value="inactive">Inactive</option></select></div>
                        <?php endif; ?>
                        <div class="<?= $isAdmin ? 'col-md-6' : 'col-12' ?>"><label class="form-label">Date of Birth</label><input type="date" class="form-control" name="date_birth" id="modal_date_birth"></div>
                        <div class="col-12"><label class="form-label">Address</label><input type="text" class="form-control" name="address" id="modal_address"></div>
                        <div class="col-md-6"><label class="form-label">City</label><input type="text" class="form-control" name="city" id="modal_city"></div>
                        <div class="col-md-6"><label class="form-label">State</label><input type="text" class="form-control" name="state" id="modal_state"></div>
                        <div class="col-md-6"><label class="form-label">Pincode</label><input type="number" class="form-control" name="pincode" id="modal_pincode"></div>
                        <div class="col-md-6"><label class="form-label">Country</label><input type="text" class="form-control" name="country" id="modal_country" value="IN"></div>
                        <?php if ($isAdmin): ?>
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
                        <?php endif; ?>
                        <div class="col-12"><p class="text-muted mb-2" style="font-size:.78rem;text-transform:uppercase;letter-spacing:.5px;font-weight:700;"><?= $isAdmin ? 'Documents' : 'Profile picture' ?> — leave blank to keep existing</p></div>
                        <div class="col-md-6"><label class="form-label">Profile Picture</label><input type="file" class="form-control" name="picture" accept="image/*"><img id="preview_picture" class="current-img-preview d-none" alt=""></div>
                        <?php if ($isAdmin): ?>
                        <div class="col-md-6"><label class="form-label">PAN Card Image</label><input type="file" class="form-control" name="panimage" accept="<?= \App\Services\KycService::docAccept() ?>"><img id="preview_panimage" class="current-img-preview d-none" alt=""></div>
                        <div class="col-md-6"><label class="form-label">Aadhaar Front</label><input type="file" class="form-control" name="aadharfimage" accept="<?= \App\Services\KycService::docAccept() ?>"><img id="preview_aadharfimage" class="current-img-preview d-none" alt=""></div>
                        <div class="col-md-6"><label class="form-label">Aadhaar Back</label><input type="file" class="form-control" name="aadharbimage" accept="<?= \App\Services\KycService::docAccept() ?>"><img id="preview_aadharbimage" class="current-img-preview d-none" alt=""></div>
                        <?php endif; ?>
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
<?= view('users/upload_limits') ?>
<script>
"use strict";

/* ── Tabs ── */
function pfTab(name, btn) {
    document.querySelectorAll('.pf-panel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.pf-tab').forEach(b => b.classList.remove('active'));
    document.getElementById('panel-' + name).classList.add('active');
    btn.classList.add('active');
    btn.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'nearest' });   // a half-hidden tab slides fully into view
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

/* The tab strip has no visible scrollbar, so a mouse moves it with the wheel or by dragging (touch already swipes). */
(function () {
    const strip = document.querySelector('.pf-tabs');
    if (!strip) return;
    strip.addEventListener('wheel', function (e) {
        if (strip.scrollWidth <= strip.clientWidth || Math.abs(e.deltaX) > Math.abs(e.deltaY)) return;
        const before = strip.scrollLeft;
        strip.scrollLeft += e.deltaY;
        if (strip.scrollLeft !== before) e.preventDefault();   // at either end the page scrolls as usual
    }, { passive: false });
    let downX = 0, startLeft = 0, dragged = false, down = false;
    strip.addEventListener('pointerdown', function (e) {
        if (e.pointerType !== 'mouse' || e.button !== 0) return;
        down = true; dragged = false; downX = e.clientX; startLeft = strip.scrollLeft;
    });
    window.addEventListener('pointermove', function (e) {
        if (!down) return;
        const dx = e.clientX - downX;
        if (Math.abs(dx) > 4) dragged = true;
        if (dragged) strip.scrollLeft = startLeft - dx;
    });
    window.addEventListener('pointerup', function () { down = false; });
    // a drag must not also switch tabs
    strip.addEventListener('click', function (e) { if (dragged) { e.preventDefault(); e.stopPropagation(); dragged = false; } }, true);
})();

/**
 * Come back to the tab the upload was made from.
 *
 * A document upload redirects here, and the page always opened on Personal
 * Info -- so a member uploading from KYC Documents was returned to a different
 * tab with their result out of sight, which is most of why it looked like
 * nothing had happened. The upload endpoints now redirect to /profile#kyc.
 */
(function () {
    const name = (location.hash || '').replace('#', '');
    if (!name) return;

    // #online-kyc: the Online KYC card lives on Personal Info. Open that tab
    // and bring the card into view, so a member sent here from "verify your
    // bank account" lands on the thing to do rather than the top of the page.
    if (name === 'online-kyc') {
        const card = document.getElementById('online-kyc');
        if (card) {
            setTimeout(() => card.scrollIntoView({ behavior: 'smooth', block: 'start' }), 150);
            card.style.boxShadow = '0 0 0 3px rgba(244,93,61,.25)';
            setTimeout(() => { card.style.boxShadow = ''; }, 4000);
        }
        return;   // Personal Info is already the active tab
    }

    const panel = document.getElementById('panel-' + name);
    if (!panel) return;

    const btn = Array.from(document.querySelectorAll('.pf-tab'))
        .find(b => (b.getAttribute('onclick') || '').includes("'" + name + "'"));
    if (btn) pfTab(name, btn);
})();

/* ── Aadhaar / PAN: typed once in the Online KYC panel, saved with the profile through the hidden fields ── */
[['.kyc-aadhaar', 'aadhar'], ['.kyc-pan', 'pancard']].forEach(([src, dst]) => {
    const from = document.querySelector('#online-kyc ' + src), to = document.getElementById(dst);
    if (!from || !to) return;
    if (!from.value && to.value) from.value = to.value;   // show what the profile already has
    from.addEventListener('input', () => { to.value = dst === 'pancard' ? from.value.trim().toUpperCase() : from.value.trim(); });
});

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
    // the boxes the member types in (Online KYC panel); the hidden fields only carry them
    const aadharEl  = document.querySelector('#online-kyc .kyc-aadhaar');
    const pancardEl = document.querySelector('#online-kyc .kyc-pan');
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
            hint.style.cssText = 'font-size:.72rem;color:#43a88f;padding:0 10px;align-self:center;font-weight:600;white-space:nowrap;';
            hint.textContent = '✓ Save profile to unlock GST tab';
            if (tabs) tabs.appendChild(hint);
        }
    } else if (hint) {
        hint.remove();
    }
}

/* ── GST Modal Toggle ── */
function modalSelectGst(val) {
    if (!document.getElementById('modalGstNo')) return;   // not in a member's own dialog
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

    $('#saveUserBtn').on('click', async function() {
        const miss = [];
        if ($('[name="picture"]').get(0).files.length===0 && $('#preview_picture').hasClass('d-none')) miss.push('Profile Picture');
        // KYC images are only in the admin's dialog
        [['panimage', 'PAN Card Image'], ['aadharfimage', 'Aadhaar Front'], ['aadharbimage', 'Aadhaar Back']].forEach(([n, label]) => {
            const f = $('[name="' + n + '"]').get(0);
            if (f && f.files.length === 0 && $('#preview_' + n).hasClass('d-none')) miss.push(label);
        });
        if (miss.length) {
            Swal.fire({ icon:'warning', title:'Missing Documents', html:'Please upload:<br><b>'+miss.join('<br>')+'</b>' });
            return;
        }
        const btn = $(this), orig = btn.html();
        btn.html('<span class="spinner-border spinner-border-sm"></span> Saving…').prop('disabled', true);
        let data;
        try {
            data = await AdminUserUpload.prepare(document.getElementById('editUserForm'), window.adminUserUploadLimits);
        } catch (error) {
            btn.html(orig).prop('disabled', false);
            Swal.fire('Upload Error', error.message, 'error');
            return;
        }
        $.ajax({
            url: "<?= site_url('users/updateUser') ?>", type: 'POST',
            data: data,
            processData: false, contentType: false, dataType: 'json',
            success(r) {
                AdminUserUpload.refresh(r);
                btn.html(orig).prop('disabled', false);
                if (r.status === 'success') {
                    editModal.hide();
                    Swal.fire('Saved!', r.message, 'success').then(() => location.reload());
                } else { Swal.fire('Error', r.message, 'error'); }
            },
            error(xhr) { btn.html(orig).prop('disabled', false); Swal.fire('Error', AdminUserUpload.error(xhr), 'error'); }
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
            '0': { label:'Pending Review', style:'background:#fbf3dd;color:#8a6414;border:1px solid #f0dba3;' },
            '1': { label:'Approved',       style:'background:#e7f6f1;color:#1f7a64;border:1px solid #6ee7b7;' },
            '5': { label:'Rejected',       style:'background:#fdecf0;color:#b23a57;border:1px solid #f6c3cf;' },
        };

        let html = `<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(min(300px,100%),1fr));gap:16px;">`;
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
            '0': { label:'Pending Review', cls:'background:#fbf3dd;color:#8a6414;border:1px solid #f0dba3;' },
            '1': { label:'Approved',       cls:'background:#e7f6f1;color:#1f7a64;border:1px solid #6ee7b7;' },
            '5': { label:'Rejected',       cls:'background:#fdecf0;color:#b23a57;border:1px solid #f6c3cf;' },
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
                <div style="width:28px;height:28px;border-radius:6px;background:#fdeee9;color:#333333;display:flex;align-items:center;justify-content:center;font-size:.8rem;flex-shrink:0;">
                    <i class="uil uil-${icon}"></i>
                </div>
                <div style="flex:1;min-width:0;">
                    <div style="font-size:.63rem;text-transform:uppercase;letter-spacing:.4px;color:#94a3b8;">${label}</div>
                    <div style="font-size:.84rem;font-weight:600;color:#0f172a;">${adEsc(val || '—')}</div>
                </div>
            </div>`;

        body.innerHTML = `
        <div style="display:flex;align-items:center;gap:16px;padding:20px 20px 16px;border-bottom:1px solid #e2e8f0;background:linear-gradient(135deg,#1e1b4b,#d94a2b);border-radius:8px 8px 0 0;margin:-16px -16px 20px;">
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
            <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#333333;margin-bottom:10px;display:flex;align-items:center;gap:8px;">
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
        <div style="margin-top:16px;background:#fdecf0;border:1px solid #f6c3cf;border-radius:8px;padding:12px 16px;">
            <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.4px;color:#b23a57;margin-bottom:4px;">Rejection Reason</div>
            <div style="font-size:.84rem;color:#b23a57;">${adEsc(a.rejection_reason)}</div>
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
    const colors = { success:'#43a88f', error:'#dd5c7a', info:'#333333' };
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

/* ══════════════════════════════════════════════════════
   CUSTOM SHORT URL — Profile tab "My Short URLs"
══════════════════════════════════════════════════════ */
function cusEsc(s) {
    return String(s ?? '').replace(/[&<>"']/g, m => ({
        '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'
    }[m]));
}

function cusCopy(text, btn) {
    if (!text) return;
    const done = () => {
        if (!btn) return;
        const orig = btn.innerHTML;
        btn.innerHTML = '<i class="uil uil-check"></i> Copied';
        btn.disabled = true;
        setTimeout(() => { btn.innerHTML = orig; btn.disabled = false; }, 1400);
    };
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(done).catch(() => {
            cusFallbackCopy(text); done();
        });
    } else {
        cusFallbackCopy(text); done();
    }
}

function cusFallbackCopy(text) {
    const ta = document.createElement('textarea');
    ta.value = text;
    ta.style.position = 'fixed';
    ta.style.opacity = '0';
    document.body.appendChild(ta);
    ta.select();
    try { document.execCommand('copy'); } catch (e) {}
    ta.remove();
}

function cusValidateLocal(name) {
    if (!name) return 'Please enter a custom name.';
    if (name.length < 4 || name.length > 32) return 'Length must be between 4 and 32 characters.';
    if (!/^[A-Za-z0-9_-]+$/.test(name)) return 'Only letters, numbers, hyphen and underscore are allowed.';
    const last2 = name.slice(-2).toLowerCase();
    if (last2 === 'br' || last2 === 'in') return 'Custom name cannot end with "br" or "in".';
    return null;
}

function cusCreate() {
    const input  = document.getElementById('cusCustomName');
    const btn    = document.getElementById('cusCreateBtn');
    const hint   = document.getElementById('cusHint');
    if (!input || !btn) return;

    const name = (input.value || '').trim();
    const localErr = cusValidateLocal(name);
    if (localErr) {
        hint.innerHTML = '<i class="uil uil-exclamation-circle" style="color:#dd5c7a;"></i> <span style="color:#dd5c7a;">' + cusEsc(localErr) + '</span>';
        input.focus();
        return;
    }

    const origHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" style="width:.9rem;height:.9rem;"></span> Generating…';

    const fd = new FormData();
    fd.append('custom_name', name);

    // CSRF — CodeIgniter 4 protection. Read the current token from any
    // existing CSRF input on the page (your other forms render one via
    // csrf_field()). This matches the pattern used by .submitVerify above.
    const csrfInput = document.querySelector('input[name^="csrf_"]');
    if (csrfInput && csrfInput.name && csrfInput.value) {
        fd.append(csrfInput.name, csrfInput.value);
    }

    fetch('<?= site_url('profile/shorturl/createCustom') ?>', {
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
        btn.disabled = false;
        btn.innerHTML = origHtml;

        // If CI4 regenerated the CSRF token, update every CSRF input on
        // the page so the NEXT request still works (otherwise a second
        // create attempt would fail with "action not allowed").
        if (res.payload && res.payload.csrf_name && res.payload.csrf_hash) {
            document.querySelectorAll('input[name^="csrf_"]').forEach(el => {
                el.name  = res.payload.csrf_name;
                el.value = res.payload.csrf_hash;
            });
        }

        if (res.ok && res.payload && res.payload.ok) {
            hint.innerHTML = '<i class="uil uil-check-circle" style="color:#43a88f;"></i> <span style="color:#43a88f;">Created successfully.</span>';
            input.value = '';
            cusPrependNewRow(res.payload);
            cusBumpBadge(+1);
            if (typeof addonShowToast === 'function') {
                const toastUrl = res.payload.investor_url || res.payload.broker_url || res.payload.short_code || '';
                addonShowToast('success', 'Short URL created', toastUrl);
            }
        } else {
            const msg = (res.payload && res.payload.message)
                || (res.status === 403 ? 'Security token expired. Please refresh the page and try again.' : 'Could not create the custom short URL.');
            hint.innerHTML = '<i class="uil uil-exclamation-circle" style="color:#dd5c7a;"></i> <span style="color:#dd5c7a;">' + cusEsc(msg) + '</span>';
            if (typeof addonShowToast === 'function') {
                addonShowToast('error', 'Could not create', msg);
            }
        }
    })
    .catch(err => {
        btn.disabled = false;
        btn.innerHTML = origHtml;
        hint.innerHTML = '<i class="uil uil-exclamation-circle" style="color:#dd5c7a;"></i> <span style="color:#dd5c7a;">Network error. Please try again.</span>';
    });
}

function cusPrependNewRow(payload) {
    const list = document.getElementById('cusList');
    if (!list) return;
    // Remove "empty" placeholder if present
    const empty = document.getElementById('cusEmpty');
    if (empty) empty.remove();

    const code    = payload.short_code   || '';
    const brUrl   = payload.broker_url   || '';
    const inUrl   = payload.investor_url || '';
    const cfg     = window.CUS_CONFIG || { showBroker: false, showInvestor: true };
    const now     = new Date();
    const dateStr = now.toLocaleDateString('en-IN', { day:'2-digit', month:'short', year:'numeric' });

    let html =
        '<div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-bottom:8px;">' +
            '<div style="font-size:.92rem;font-weight:700;color:var(--ink);">' +
                '<i class="uil uil-link" style="opacity:.6;"></i> ' + cusEsc(code) +
            '</div>' +
            '<div style="font-size:.72rem;color:var(--muted);">' +
                '<i class="uil uil-eye"></i> 0 hits · <i class="uil uil-calendar-alt"></i> ' + cusEsc(dateStr) +
            '</div>' +
        '</div>';

    if (cfg.showBroker && brUrl) {
        html +=
            '<div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;padding:6px 8px;background:#fbf3dd;border-radius:6px;margin-bottom:5px;">' +
                '<span style="font-size:.68rem;font-weight:700;color:#8a6414;background:#f0dba3;padding:2px 8px;border-radius:20px;letter-spacing:.4px;text-transform:uppercase;">Broker</span>' +
                '<div style="flex:1;min-width:160px;font-size:.82rem;color:var(--ink);word-break:break-all;">' + cusEsc(brUrl) + '</div>' +
                '<button type="button" class="btn-outline-custom cus-copy-btn" data-url="' + cusEsc(brUrl) + '" style="padding:4px 10px;font-size:.7rem;">' +
                    '<i class="uil uil-copy"></i> Copy' +
                '</button>' +
            '</div>';
    }
    if (cfg.showInvestor && inUrl) {
        html +=
            '<div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;padding:6px 8px;background:#fdeee9;border-radius:6px;">' +
                '<span style="font-size:.68rem;font-weight:700;color:#d94a2b;background:#fbd5cb;padding:2px 8px;border-radius:20px;letter-spacing:.4px;text-transform:uppercase;">Investor</span>' +
                '<div style="flex:1;min-width:160px;font-size:.82rem;color:var(--ink);word-break:break-all;">' + cusEsc(inUrl) + '</div>' +
                '<button type="button" class="btn-outline-custom cus-copy-btn" data-url="' + cusEsc(inUrl) + '" style="padding:4px 10px;font-size:.7rem;">' +
                    '<i class="uil uil-copy"></i> Copy' +
                '</button>' +
            '</div>';
    }

    const div = document.createElement('div');
    div.className = 'cus-item';
    div.style.cssText = 'padding:12px 14px;border:1px solid var(--line);border-radius:var(--r-sm);margin-bottom:8px;background:#fff;';
    div.innerHTML = html;

    // Wire copy buttons
    div.querySelectorAll('.cus-copy-btn').forEach(btn => {
        btn.addEventListener('click', () => cusCopy(btn.getAttribute('data-url') || '', btn));
    });

    list.insertBefore(div, list.firstChild);
}

function cusBumpBadge(delta) {
    const tabBtn = document.getElementById('tab-shorturl');
    if (!tabBtn) return;
    let badge = tabBtn.querySelector('span');
    if (!badge) {
        badge = document.createElement('span');
        badge.style.cssText = 'background:var(--blue);color:#fff;font-size:.62rem;font-weight:800;padding:2px 7px;border-radius:20px;min-width:18px;text-align:center;';
        badge.textContent = '0';
        tabBtn.appendChild(badge);
    }
    badge.textContent = String((parseInt(badge.textContent || '0', 10) || 0) + delta);
}

// Live-validate on input + debounced server availability check.
//
// Flow:
//   1. Local validator runs immediately on every keystroke (cheap; format/length/suffix).
//      If it fails, show red error and don't hit the server.
//   2. If local validator passes, schedule an availability check 350ms after
//      the last keystroke (debounced). Shows a "Checking…" hint in the gap.
//   3. Server returns {available: bool, reason?}. UI shows green available
//      or red "already taken" message. The Generate button is disabled
//      whenever the name is not confirmed-available.
(function cusBind() {
    const input = document.getElementById('cusCustomName');
    const hint  = document.getElementById('cusHint');
    const btn   = document.getElementById('cusCreateBtn');
    if (!input || !hint) return;

    const CHECK_URL    = '<?= site_url('profile/shorturl/checkName') ?>';
    const defaultHint  = '<i class="uil uil-info-circle"></i> 4–32 chars · letters, numbers, hyphen or underscore · must not end in "br" or "in".';
    const okHtml = (msg)  => '<i class="uil uil-check-circle" style="color:#43a88f;"></i> <span style="color:#43a88f;">' + cusEsc(msg) + '</span>';
    const errHtml = (msg) => '<i class="uil uil-exclamation-circle" style="color:#dd5c7a;"></i> <span style="color:#dd5c7a;">' + cusEsc(msg) + '</span>';
    const busyHtml = (msg)=> '<i class="uil uil-spinner-alt" style="color:#475569;animation:cusSpin 1s linear infinite;display:inline-block;"></i> <span style="color:#475569;">' + cusEsc(msg) + '</span>';

    // Setter for the Generate button — only enabled when the name is
    // confirmed-available by the server.
    const setBtnReady = (ready) => {
        if (!btn) return;
        btn.disabled = !ready;
        btn.style.opacity = ready ? '1' : '0.6';
        btn.style.cursor  = ready ? 'pointer' : 'not-allowed';
    };
    // Start with the button disabled until a name is entered and confirmed.
    setBtnReady(false);

    let debounceId = 0;
    let inflightController = null;   // AbortController for in-flight fetch
    let lastQueried   = '';           // Track the name we last asked the server about

    const runCheck = async (name) => {
        // Abort any in-flight request — we only care about the latest input
        if (inflightController) inflightController.abort();
        inflightController = new AbortController();
        lastQueried = name;

        hint.innerHTML = busyHtml('Checking availability…');
        setBtnReady(false);

        try {
            const r = await fetch(CHECK_URL + '?name=' + encodeURIComponent(name), {
                method: 'GET',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                credentials: 'same-origin',
                signal: inflightController.signal,
            });
            // If user has typed more since this request fired, ignore the response
            if (lastQueried !== name) return;

            const data = await r.json().catch(() => ({ available: false, reason: 'Could not validate. Try again.' }));
            if (data.available) {
                hint.innerHTML = okHtml('Available — click Generate to claim it.');
                setBtnReady(true);
            } else {
                hint.innerHTML = errHtml(data.reason || 'This name is not available.');
                setBtnReady(false);
            }
        } catch (err) {
            // AbortError just means a newer request superseded this one
            if (err && err.name === 'AbortError') return;
            hint.innerHTML = errHtml('Network error — please try again.');
            setBtnReady(false);
        }
    };

    input.addEventListener('input', () => {
        const v = input.value.trim();

        // Empty → reset to default hint, disable button, cancel any pending check
        if (!v) {
            clearTimeout(debounceId);
            if (inflightController) inflightController.abort();
            hint.innerHTML = defaultHint;
            setBtnReady(false);
            return;
        }

        // Local validator first — fail fast for format errors without
        // bothering the server.
        const err = cusValidateLocal(v);
        if (err) {
            clearTimeout(debounceId);
            if (inflightController) inflightController.abort();
            hint.innerHTML = errHtml(err);
            setBtnReady(false);
            return;
        }

        // Format OK — debounce a server check so we don't fire on every keystroke
        hint.innerHTML = busyHtml('Checking availability…');
        setBtnReady(false);
        clearTimeout(debounceId);
        debounceId = setTimeout(() => runCheck(v), 350);
    });

    input.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') { e.preventDefault(); if (btn && !btn.disabled) cusCreate(); }
    });
})();

// Spinner keyframes for the "Checking availability…" indicator
(function injectCusSpin() {
    if (document.getElementById('cusSpinStyle')) return;
    const style = document.createElement('style');
    style.id = 'cusSpinStyle';
    style.textContent = '@keyframes cusSpin { to { transform: rotate(360deg); } }';
    document.head.appendChild(style);
})();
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
            <div id="addonAddErrors" style="display:none;background:#fdecf0;border-bottom:1px solid #f6c3cf;padding:10px 22px;font-size:.82rem;color:#b23a57;"></div>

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
                        <i class="uil uil-postcard"></i> KYC Details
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
                            ['aadharfimage', 'Aadhaar Front *', 'uil-postcard', true],
                            ['aadharbimage', 'Aadhaar Back *',  'uil-postcard', true],
                            ['panimage',     'PAN Card *',      'uil-card-atm', true],
                            ['picture',      'Profile Photo',   'uil-user-circle', false],
                        ];
                        foreach ($docFields as [$fname, $flabel, $ficon, $freq]):
                        ?>
                        <div class="col-md-6 col-xl-3">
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
                    <i class="uil uil-user-circle" style="color:#333333;font-size:1.1rem;"></i> Family Member Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="addonModalBody" style="padding:16px 20px 20px;">
                <!-- Filled dynamically -->
            </div>
        </div>
    </div>
</div>

<?php if ($showRera && $reraNo === ''): ?>
<script>
// Reminder on every profile visit until the RERA agent number is saved.
// DOMContentLoaded, not load: a slow image must not hold the reminder back.
document.addEventListener('DOMContentLoaded', function () {
    var card = document.getElementById('rera-agent');
    if (!card || typeof Swal === 'undefined' || Swal.isVisible()) return;
    Swal.fire({
        icon: 'info',
        title: 'Add your RERA agent number',
        text: 'You have not added your RERA agent number yet. The law asks anyone who earns commission on a plot sale to be a RERA registered agent.',
        showCancelButton: true,
        confirmButtonText: 'Add now',
        cancelButtonText: 'Later',
        confirmButtonColor: '#f45d3d'
    }).then(function (r) {
        if (!r.isConfirmed) return;
        card.scrollIntoView({ behavior: 'smooth', block: 'center' });
        var input = document.getElementById('rera_agent_no');
        if (input) setTimeout(function () { input.focus(); }, 400);
    });
});
</script>
<?php endif; ?>

</body>
</html>
