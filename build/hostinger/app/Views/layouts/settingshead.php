<?php
/**
 * Shared settings shell HEAD — gives every settings page one identical UI:
 * dark hero + secondary group menu (col 2) + content column (col 3), plus the
 * `st-*` design system AND a compatibility layer that restyles plain Bootstrap
 * cards/forms so pages built either way look the same.
 *
 * Usage (inside a page's `.content` div):
 *   <?= view('layouts/settingshead', [
 *         'heroTitle' => 'Email',
 *         'heroSub'   => 'SMTP / provider configuration',
 *         'activeSetting' => 'email',
 *   ]) ?>
 *        ... page content (cards/forms) ...
 *   <?= view('layouts/settingsfoot') ?>
 */
$heroTitle     = $heroTitle ?? ($title ?? 'Settings');
$heroSub       = $heroSub ?? '';
$activeSetting = $activeSetting ?? '';
?>
<link rel="preload" href="<?= base_url('assets/fonts/bootstrap-icons-1.11.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap-icons.min.css') ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
    :root {
        --st-bg:#f0f2f8; --st-card:#fff; --st-border:#e4e8f0; --st-text:#1a1f36; --st-muted:#6b7280;
        --st-accent:#333333; --st-accent-soft:#fdeee9; --st-green:#43a88f; --st-green-soft:#e7f6f1;
        --st-amber:#e2b84d; --st-amber-soft:#fbf3dd; --st-red:#dd5c7a; --st-red-soft:#fdecf0;
        --st-blue:#f45d3d; --st-blue-soft:#fbd5cb; --st-shadow-sm:0 1px 3px rgba(0,0,0,.06);
        --st-shadow:0 4px 16px rgba(0,0,0,.08); --st-shadow-lg:0 12px 40px rgba(0,0,0,.12);
        --st-radius:14px; --st-radius-sm:9px;
    }
    /* Scope the settings design system to the settings CONTENT only — do NOT
       restyle body/sidebar/topbar (that changed the whole app's font). */
    .content-page { background:var(--st-bg) !important; }
    .content-page .content { padding:0 !important; overflow-x:clip; }
    .st-hero, .st-body, .st-body .settings-content, .settings-subnav { font-family:'DM Sans',sans-serif; }

    /* Hero */
    .st-hero { background:linear-gradient(135deg,#d94a2b 0%,#f45d3d 100%); padding:30px 32px 78px; position:relative; overflow:hidden; }
    .st-hero::before { content:''; position:absolute; inset:0; background:url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/svg%3E"); }
    .st-hero-content { position:relative; z-index:1; }
    .st-breadcrumb { display:flex; align-items:center; gap:6px; font-size:12px; color:rgba(255,255,255,.8); margin-bottom:12px; }
    .st-breadcrumb a { color:rgba(255,255,255,.9); text-decoration:none; }
    .st-hero-title { font-size:26px; font-weight:700; color:#fff; margin:0 0 4px; letter-spacing:-.4px; }
    .st-hero-sub { font-size:13px; color:rgba(255,255,255,.85); margin:0; }

    .st-body { padding:0 32px 48px; margin-top:-52px; position:relative; z-index:10; }
    @media (max-width:768px){ .st-hero{padding:24px 16px 72px;} .st-body{padding:0 16px 40px;} }
    .st-hero.plain { background:none; padding:24px 32px 12px; }
    .st-hero.plain::before { display:none; }
    .st-hero.plain .st-breadcrumb, .st-hero.plain .st-breadcrumb a { color:#667085; }
    .st-hero.plain .st-hero-title { color:#101828; }
    .st-hero.plain .st-hero-sub { color:#667085; }
    .st-hero.plain + .st-body { margin-top:0; }
    @media (max-width:768px){ .st-hero.plain{padding:20px 16px 8px;} }

    /* 3-column shell */
    .settings-shell { display:flex; gap:22px; align-items:flex-start; }
    .settings-subnav { flex:0 0 240px; width:240px; background:#fff; border:1px solid var(--st-border); border-radius:var(--st-radius); padding:10px; position:sticky; top:80px; box-shadow:var(--st-shadow-sm); }
    .settings-subnav .set-group-title { font-size:11px; font-weight:700; letter-spacing:.05em; text-transform:uppercase; color:#98a2b3; padding:12px 12px 6px; }
    .settings-subnav .set-item { display:flex; align-items:center; gap:10px; padding:9px 12px; margin:2px 0; border-radius:8px; color:#475467; font-size:14px; font-weight:500; text-decoration:none; transition:background .12s,color .12s; }
    .settings-subnav .set-item i { font-size:16px; opacity:.85; }
    .settings-subnav .set-item:hover { background:#f5f7fa; color:var(--st-text); }
    .settings-subnav .set-item.active { background:var(--st-accent-soft); color:var(--st-accent); font-weight:600; border-left:3px solid #333333; padding-left:9px; }
    .settings-content { flex:1; min-width:0; max-width:100%; }
    /* Prevent sideways scroll: clip (not hidden, so the sticky subnav still works)
       and neutralise any nested Bootstrap .container that would force a min width. */
    .st-body { overflow-x:clip; }
    .settings-content .container { max-width:100% !important; width:100% !important; padding-left:0 !important; padding-right:0 !important; margin-left:0; margin-right:0; }
    .settings-content .row { --bs-gutter-x:1.25rem; }
    @media (max-width:991px){ .settings-shell{flex-direction:column;} .settings-subnav{position:static;width:100%;flex-basis:auto;display:flex;flex-wrap:wrap;gap:6px;} .settings-subnav .set-group-title{width:100%;padding:6px 8px 2px;} .settings-subnav .set-item.active{border-left:none;padding-left:12px;} }

    /* st-cards (used by Application page) */
    .st-card { background:var(--st-card); border:1px solid var(--st-border); border-radius:var(--st-radius); box-shadow:var(--st-shadow); overflow:hidden; height:100%; }
    .st-card-head { display:flex; align-items:center; gap:11px; padding:16px 20px; border-bottom:1px solid var(--st-border); }
    .st-card-ico { width:36px; height:36px; border-radius:var(--st-radius-sm); display:flex; align-items:center; justify-content:center; font-size:1.05rem; flex-shrink:0; }
    .st-card-ico.indigo{ background:var(--st-accent-soft); color:var(--st-accent); }
    .st-card-ico.green { background:var(--st-green-soft);  color:var(--st-green); }
    .st-card-ico.amber { background:var(--st-amber-soft);  color:#8a6414; }
    .st-card-ico.blue  { background:var(--st-blue-soft);   color:#d94a2b; }
    .st-card-ico.red   { background:var(--st-red-soft);    color:#b23a57; }
    .st-card-title { font-size:14.5px; font-weight:700; color:var(--st-text); margin:0; line-height:1.2; }
    .st-card-title small { display:block; font-size:11.5px; font-weight:500; color:var(--st-muted); margin-top:2px; }
    .st-card-body { padding:20px; }
    .st-desc { font-size:12.5px; color:var(--st-muted); line-height:1.6; margin-bottom:16px; }
    .st-section { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.08em; color:var(--st-muted); margin:26px 4px 14px; display:flex; align-items:center; gap:8px; }
    .st-section:first-child { margin-top:4px; }
    .st-pill { display:inline-flex; align-items:center; gap:6px; font-size:12px; font-weight:700; padding:6px 13px; border-radius:20px; }
    .st-pill::before { content:''; width:7px; height:7px; border-radius:50%; }
    .st-pill.green { background:var(--st-green-soft); color:#1f7a64; } .st-pill.green::before{ background:var(--st-green); }
    .st-pill.amber { background:var(--st-amber-soft); color:#8a6414; } .st-pill.amber::before{ background:var(--st-amber); }
    .st-pill.red   { background:var(--st-red-soft);   color:#b23a57; } .st-pill.red::before{ background:var(--st-red); }
    /* Neutral state — "inheriting the company default" is not a warning, so it
       must not borrow amber. Deliberately quieter than the coloured variants. */
    .st-pill.grey  { background:#f1f3f7;              color:#4b5563; } .st-pill.grey::before { background:#9ca3af; }
    .st-toggle-row { display:flex; align-items:center; justify-content:space-between; gap:14px; }
    .st-label { font-size:11.5px; font-weight:600; color:var(--st-muted); text-transform:uppercase; letter-spacing:.04em; margin-bottom:6px; display:block; }
    .st-input-wrap { display:flex; align-items:stretch; border:1.5px solid var(--st-border); border-radius:var(--st-radius-sm); overflow:hidden; transition:border-color .15s,box-shadow .15s; background:#fff; }
    .st-input-wrap:focus-within { border-color:var(--st-accent); box-shadow:0 0 0 3px rgba(51,51,51,.12); }
    .st-input-affix { display:flex; align-items:center; padding:0 12px; background:#f8f9fc; color:var(--st-muted); font-size:13px; font-weight:600; border-right:1.5px solid var(--st-border); }
    .st-input-affix.suffix { border-right:none; border-left:1.5px solid var(--st-border); }
    .st-input { border:none; outline:none; padding:10px 12px; font-size:13.5px; font-family:'DM Sans',sans-serif; color:var(--st-text); width:100%; background:transparent; }
    .st-hint { font-size:11.5px; color:var(--st-muted); margin-top:6px; }
    .st-hint b { color:var(--st-text); font-family:'DM Mono',monospace; }
    .st-btn { display:inline-flex; align-items:center; gap:7px; font-size:13px; font-weight:600; padding:10px 18px; border-radius:var(--st-radius-sm); border:1.5px solid transparent; cursor:pointer; transition:all .15s; text-decoration:none; }
    .st-btn-primary { background:var(--st-accent); color:#fff; } .st-btn-primary:hover{ background:#d94a2b; color:#fff; }
    .st-btn-outline { background:#fff; border-color:var(--st-border); color:var(--st-text); } .st-btn-outline:hover{ border-color:var(--st-accent); color:var(--st-accent); }
    .st-btn-warn { background:var(--st-amber); color:#fff; } .st-btn-warn:hover{ background:#e2b84d; color:#fff; }
    .st-btn-on  { background:var(--st-green-soft); color:#1f7a64; border-color:#6ee7b7; } .st-btn-on:hover{ background:var(--st-green); color:#fff; }
    .st-btn-off { background:var(--st-amber-soft); color:#8a6414; border-color:#f0dba3; } .st-btn-off:hover{ background:var(--st-amber); color:#fff; }
    .st-card.danger { border-color:#f6c3cf; }
    .st-warn-box { background:var(--st-amber-soft); border:1px solid #f0dba3; border-radius:var(--st-radius-sm); padding:12px 14px; font-size:12px; color:#8a6414; display:flex; gap:9px; align-items:flex-start; line-height:1.55; margin-bottom:16px; }
    .st-warn-box code { background:rgba(0,0,0,.06); padding:1px 5px; border-radius:4px; font-size:11px; }
    .st-check { display:flex; align-items:flex-start; gap:9px; margin-bottom:16px; }
    .st-check input { margin-top:2px; width:16px; height:16px; }
    .st-check label { font-size:12.5px; color:var(--st-text); line-height:1.5; }
    .st-alert { display:flex; align-items:center; gap:10px; padding:13px 16px; border-radius:var(--st-radius-sm); font-size:13px; margin-bottom:18px; }
    .st-alert i { font-size:18px; }
    .st-alert.success { background:var(--st-green-soft); color:#1f7a64; }
    .st-alert.error   { background:var(--st-red-soft);   color:#b23a57; }
    .st-table { width:100%; border-collapse:separate; border-spacing:0; font-size:13px; }
    .st-table thead th { background:#f8f9fc; color:var(--st-muted); font-size:10.5px; font-weight:700; text-transform:uppercase; letter-spacing:.05em; padding:11px 16px; border-bottom:1.5px solid var(--st-border); text-align:left; white-space:nowrap; }
    .st-table tbody td { padding:11px 16px; border-bottom:1px solid var(--st-border); color:var(--st-text); }
    .st-table tbody tr:last-child td { border-bottom:none; }
    .st-mono { font-family:'DM Mono',monospace; }

    /* ══ Settings rows ═════════════════════════════════════════════════════════
       The page used to be a ragged two-column grid of equal-weight cards, each
       with a colour chip, a heading and a 3–4 line paragraph — twelve settings
       filling 6,400px. Worse, every toggle stated itself twice: a "Status: OFF"
       pill next to a "Turn ON" button, so the control and the state read as
       contradicting each other.

       These are the replacement: one panel per group, one row per setting.
       Name and a single line of hint on the left, the control on the right,
       state carried by the control itself. Anything longer goes in a <details>
       so the page stays scannable without losing the explanation.          */
    .set-panel { background:var(--st-card); border:1px solid var(--st-border); border-radius:var(--st-radius); box-shadow:var(--st-shadow-sm); margin-bottom:20px; overflow:hidden; }
    .set-panel-head { display:flex; align-items:center; gap:12px; padding:15px 20px; border-bottom:1px solid var(--st-border); background:#fcfcfd; }
    .set-panel-head .bi { font-size:15px; color:var(--st-accent); }
    .set-panel-title { font-size:14px; font-weight:700; color:var(--st-text); }
    .set-panel-title span { display:block; font-size:11.5px; font-weight:500; color:var(--st-muted); margin-top:1px; }
    .set-panel-head .set-panel-aside { margin-left:auto; }

    .set-row { display:flex; align-items:flex-start; gap:20px; padding:15px 20px; border-bottom:1px solid var(--st-border); }
    .set-row:last-child { border-bottom:none; }
    .set-row:hover { background:#fcfcfe; }
    .set-row-main { flex:1; min-width:0; }
    .set-row-name { font-size:13.5px; font-weight:600; color:var(--st-text); line-height:1.35; }
    .set-row-hint { font-size:12px; color:var(--st-muted); line-height:1.5; margin-top:3px; }
    .set-row-ctrl { flex-shrink:0; display:flex; align-items:center; gap:10px; }

    /* The switch IS the state — no companion pill restating it. */
    .set-switch { position:relative; display:inline-block; width:46px; height:26px; flex-shrink:0; }
    .set-switch input { position:absolute; opacity:0; width:100%; height:100%; margin:0; cursor:pointer; z-index:2; }
    .set-switch-track { position:absolute; inset:0; background:#cbd2e0; border-radius:26px; transition:background .18s; pointer-events:none; }
    .set-switch-track::after { content:''; position:absolute; top:3px; left:3px; width:20px; height:20px; background:#fff; border-radius:50%; box-shadow:0 1px 3px rgba(0,0,0,.25); transition:transform .18s; }
    .set-switch input:checked + .set-switch-track { background:var(--st-green); }
    .set-switch input:checked + .set-switch-track::after { transform:translateX(20px); }
    .set-switch input:focus-visible + .set-switch-track { box-shadow:0 0 0 3px rgba(51,51,51,.28); }
    .set-switch.is-warn input:checked + .set-switch-track { background:var(--st-amber); }
    .set-switch-label { font-size:12px; font-weight:600; color:var(--st-muted); min-width:30px; }

    /* Inline value editor — input and its Save button share one line. */
    .set-inline { display:flex; align-items:center; gap:8px; }
    .set-inline .st-input-wrap { background:#fff; }
    .set-inline input[type=number], .set-inline input[type=text] { width:110px; }
    .set-inline select.st-input { border:1.5px solid var(--st-border); border-radius:var(--st-radius-sm); padding:9px 11px; width:auto; min-width:92px; background:#fff; }
    .set-btn-sm { display:inline-flex; align-items:center; gap:6px; font-size:12.5px; font-weight:600; padding:8px 13px; border-radius:var(--st-radius-sm); border:1.5px solid var(--st-border); background:#fff; color:var(--st-text); cursor:pointer; transition:all .14s; white-space:nowrap; }
    .set-btn-sm:hover { border-color:var(--st-accent); color:var(--st-accent); }
    .set-btn-sm.primary { background:var(--st-accent); border-color:var(--st-accent); color:#fff; }
    .set-btn-sm.primary:hover { background:#d94a2b; color:#fff; }
    .set-btn-sm.ghost { border-style:dashed; color:var(--st-muted); }

    /* Long-form explanation, collapsed by default. */
    .set-more { margin-top:7px; }
    .set-more > summary { font-size:11.5px; color:var(--st-accent); cursor:pointer; list-style:none; display:inline-flex; align-items:center; gap:5px; font-weight:600; }
    .set-more > summary::-webkit-details-marker { display:none; }
    .set-more > summary::before { content:'\F282'; font-family:'bootstrap-icons'; font-size:10px; transition:transform .15s; }
    .set-more[open] > summary::before { transform:rotate(90deg); }
    .set-more p { font-size:12px; color:var(--st-muted); line-height:1.6; margin:8px 0 0; max-width:70ch; }

    /* ── Which project am I editing? ───────────────────────────────────────────
       Two near-identical inputs sit side by side in every row — one writes the
       company default, one writes this project. Most admins here are not
       technical, and a mis-aimed save silently changes money for the wrong
       project. So the target is stated three times over: a banner naming the
       project, a tinted column that carries its name, and the name inside the
       button they actually press.                                            */
    .set-scope-banner { display:flex; align-items:center; gap:16px; flex-wrap:wrap; padding:14px 20px; background:linear-gradient(90deg,#fdeee9 0%,#f6f8ff 62%,#fbfcff 100%); border-bottom:1px solid var(--st-border); border-left:4px solid var(--st-accent); }
    .set-scope-banner-main { display:flex; align-items:baseline; gap:11px; flex-wrap:wrap; min-width:0; }
    .set-scope-eyebrow { font-size:10.5px; font-weight:700; letter-spacing:.1em; text-transform:uppercase; color:#5b53c9; }
    .set-scope-name { font-size:19px; font-weight:700; color:#1e1b4b; letter-spacing:-.2px; line-height:1.15; }
    .set-scope-meta { font-size:12px; color:#5a5f7a; }
    .set-scope-sub { flex-basis:100%; font-size:12px; color:#4a4f6d; margin-top:-2px; }
    .set-scope-picker { margin-left:auto; display:flex; align-items:center; gap:9px; }
    .set-scope-picker label { font-size:10.5px; font-weight:700; letter-spacing:.06em; text-transform:uppercase; color:#5b53c9; }
    .set-scope-picker select { border:1.5px solid #c7ccf5 !important; background:#fff !important; font-weight:700 !important; font-size:13.5px !important; padding:9px 13px !important; border-radius:9px !important; color:#1e1b4b; min-width:200px; }
    .set-scope-picker select:focus { border-color:var(--st-accent) !important; box-shadow:0 0 0 3px rgba(51,51,51,.15); outline:none; }
    /* Confirms the panel really did change when the picker is used. */
    @keyframes setScopeFlash { from { background-color:#dfe4ff; } to { background-color:transparent; } }
    .set-scope-banner.is-fresh { animation:setScopeFlash .9s ease-out; }
    @media (prefers-reduced-motion:reduce){ .set-scope-banner.is-fresh { animation:none; } }

    /* Per-project block: company default and the project override, together. */
    .set-scope { display:flex; flex-wrap:wrap; gap:12px 18px; margin-top:12px; }
    .set-scope-col { display:flex; flex-direction:column; gap:8px; min-width:240px; flex:1; padding:12px 14px; border-radius:var(--st-radius-sm); border:1px solid var(--st-border); }
    .set-scope-col.is-company { background:#f7f8fa; }
    .set-scope-col.is-project { background:#f4f6ff; border-color:#c9d0f7; box-shadow:inset 3px 0 0 var(--st-accent); }
    .set-scope-col.is-reset   { background:transparent; border:1px dashed var(--st-border); justify-content:center; min-width:auto; flex:0; }
    .set-scope-lbl { font-size:10.5px; font-weight:700; letter-spacing:.05em; text-transform:uppercase; color:var(--st-muted); display:flex; align-items:center; gap:7px; }
    .set-scope-col.is-project .set-scope-lbl { color:#d94a2b; }
    .set-scope-lbl small { display:block; font-weight:500; letter-spacing:0; text-transform:none; font-size:11px; color:var(--st-muted); margin-top:3px; }
    .set-scope-note { font-size:11.5px; color:var(--st-muted); flex-basis:100%; display:flex; gap:6px; align-items:flex-start; }
    .set-tag { display:inline-flex; align-items:center; gap:5px; font-size:10px; font-weight:700; letter-spacing:.04em; text-transform:uppercase; padding:2px 7px; border-radius:5px; }
    .set-tag.inherit { background:#eef0f5; color:#586274; }
    .set-tag.override { background:var(--st-green-soft); color:#1f7a64; }

    @media (max-width:720px){
        .set-row { flex-direction:column; gap:12px; }
        .set-row-ctrl { width:100%; }
        .set-scope-col { min-width:100%; }
    }

    /* ── Compatibility layer: make plain Bootstrap cards/forms match st-cards ── */
    .settings-content .page-title-box { display:none; }         /* hero replaces breadcrumb title */
    .settings-content .card { background:var(--st-card); border:1px solid var(--st-border) !important; border-radius:var(--st-radius) !important; box-shadow:var(--st-shadow) !important; overflow:hidden; margin-bottom:24px; }
    .settings-content .card-header { background:#fff !important; color:var(--st-text) !important; border-bottom:1px solid var(--st-border) !important; font-size:14.5px; font-weight:700 !important; padding:16px 20px !important; }
    .settings-content .card-header .badge { font-weight:600; }
    .settings-content .card-body { padding:20px; }
    .settings-content .form-label { font-size:12px; font-weight:600; color:var(--st-muted); }
    .settings-content .form-control, .settings-content .form-select { border:1.5px solid var(--st-border); border-radius:var(--st-radius-sm); font-size:13.5px; padding:9px 12px; }
    .settings-content .form-control:focus, .settings-content .form-select:focus { border-color:var(--st-accent); box-shadow:0 0 0 3px rgba(51,51,51,.12); }
    .settings-content .btn { border-radius:var(--st-radius-sm); font-weight:600; }
    .settings-content .alert { border-radius:var(--st-radius-sm); }
    .settings-content table thead th { background:#f8f9fc !important; color:var(--st-muted) !important; text-transform:uppercase; font-size:10.5px !important; letter-spacing:.05em; }
    .settings-content .breadcrumb { display:none; }
</style>

<!-- HERO -->
<div class="st-hero<?= !empty($plainHero) ? ' plain' : '' ?>">
    <div class="st-hero-content">
        <div class="st-breadcrumb">
            <a href="<?= site_url('dashboard') ?>">ANGC Infra</a><span>/</span>
            <?php /* A page can sit under another section (Payment Plans lives under Projects). */ ?>
            <a href="<?= site_url($crumbUrl ?? 'settings/appsettings') ?>"><?= esc($crumbLabel ?? 'Settings') ?></a><span>/</span>
            <span><?= esc($heroTitle) ?></span>
        </div>
        <h1 class="st-hero-title"><?= esc($heroTitle) ?></h1>
        <?php if ($heroSub !== ''): ?><p class="st-hero-sub"><?= esc($heroSub) ?></p><?php endif; ?>
    </div>
</div>

<div class="st-body">
  <div class="settings-shell">
    <?php if (empty($hideNav)): ?>
    <?= view('layouts/settingsnav', ['activeSetting' => $activeSetting]) ?>
    <?php endif; ?>
    <div class="settings-content">
