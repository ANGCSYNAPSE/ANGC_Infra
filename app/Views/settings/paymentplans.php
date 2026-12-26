<?= view('layouts/header'); ?>

    <link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap-icons.min.css') ?>">
    <script src="<?= base_url('assets/js/config.js?v=20261026');?>"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

<style>
.pp-card      { background:#fff; border:1px solid #e6e9ef; border-radius:12px; margin-bottom:18px; }
.pp-head      { display:flex; align-items:center; gap:12px; padding:14px 18px; border-bottom:1px solid #eef1f5; }
.pp-head h5   { margin:0; font-size:.98rem; font-weight:700; font-family:var(--font,inherit); }
.pp-code      { font-family:'DM Mono',monospace; font-size:.72rem; color:#6c757d; background:#f4f6fa;
                padding:2px 8px; border-radius:20px; }
.pp-ver       { font-size:.7rem; color:#6c757d; }
/* disabled plan: its name and fields fade; Enable / Delete and the badge stay clear */
.pp-off .pp-body > :not(.pp-pcard-foot), .pp-off .pp-pcard-foot > :not(.pp-enable):not(.pp-delete), .pp-off .pp-head h5, .pp-off .pp-code, .pp-off .pp-ver, .pp-off .pp-hist { opacity:.55; }
.pp-off .pp-enable { color:#fff; background:#15803d; border-color:#15803d; font-weight:700; }
.pp-off .pp-enable:hover, .pp-off .pp-enable:focus-visible { color:#fff; background:#166534; border-color:#166534; }
.pp-off .pp-delete { color:#fff; background:#dc2626; border-color:#dc2626; font-weight:700; }
.pp-off .pp-delete:hover, .pp-off .pp-delete:focus-visible { color:#fff; background:#b91c1c; border-color:#b91c1c; }
.pp-off .pp-head .badge { background:#6c757d !important; color:#fff; }
.pp-body      { padding:16px 18px; }
.pp-grid      { display:grid; grid-template-columns:repeat(auto-fit,minmax(190px,1fr)); gap:14px; }
.pp-f label   { display:block; font-size:.72rem; font-weight:600; color:#5a6472; margin-bottom:4px; }
.pp-f input, .pp-f select {
    width:100%; padding:7px 10px; border:1px solid #d8dee7; border-radius:7px; font-size:.84rem; }
.pp-sub       { font-size:.7rem; color:#8a93a0; margin-top:3px; }
.pp-band      { display:flex; gap:8px; align-items:center; margin-bottom:6px; }
.pp-band input{ flex:1; }
.pp-sect      { margin-top:16px; padding-top:14px; border-top:1px dashed #e6e9ef; }
.pp-sect h6   { font-size:.78rem; font-weight:700; color:#3d4552; margin:0 0 10px; text-transform:uppercase;
                letter-spacing:.4px; }
.pp-preview   { background:#f8fafc; border:1px solid #e6e9ef; border-radius:9px; padding:12px 14px; font-size:.8rem; }
.pp-preview table { width:100%; }
.pp-preview td    { padding:3px 0; }
.pp-preview td:last-child { text-align:right; font-weight:700; font-family:'DM Mono',monospace; }
.pp-warn      { background:#fbf3dd; border:1px solid #f0dba3; color:#6b4a0f; border-radius:8px;
                padding:9px 12px; font-size:.78rem; margin-top:10px; }
.pp-hist      { font-size:.74rem; color:#6c757d; padding:8px 18px 14px; }
.pp-hist code { font-family:'DM Mono',monospace; }
.pp-actions   { display:flex; gap:8px; align-items:center; margin-top:16px; }
.pp-toolbar   { padding:16px 20px 0; }
.pp-toolbar-project { max-width:360px; margin:0 0 6px; }
/* Plots / Houses as section tabs (light, underlined), not buttons */
.pp-toolbar-kind { display:flex; gap:4px; margin:10px -20px 0; padding:0 20px; border-top:1px solid #eef0f3; }
.pp-toolbar-kind a { padding:12px 16px; font-size:14px; font-weight:600; color:#667085; text-decoration:none; border-bottom:3px solid transparent; margin-bottom:-1px; }
.pp-toolbar-kind a:hover { color:#101828; }
.pp-toolbar-kind a.active { color:#f45d3d; border-bottom-color:#f45d3d; }
.pp-quick     { display:flex; flex-wrap:wrap; align-items:flex-end; gap:14px; }
.pp-quick .pp-f { flex:1 1 220px; max-width:320px; }
.pp-quick .pp-f-offered { flex:0 0 140px; }
.pp-quick-actions { margin-left:auto; }
.pp-more      { margin-top:14px; border-top:1px dashed #e6e9ef; padding-top:10px; }
.pp-more > summary { cursor:pointer; font-size:.8rem; font-weight:700; color:#3d4552; list-style:none; }
.pp-more > summary::-webkit-details-marker { display:none; }
.pp-more > summary::before { content:'\25B8'; display:inline-block; margin-right:6px; transition:transform .15s; }
.pp-more[open] > summary::before { transform:rotate(90deg); }
.pp-more > .pp-grid { margin-top:12px; }
.pp-note      { background:#eef4ff; border:1px solid #cfe0ff; color:#234; border-radius:9px;
                padding:11px 14px; font-size:.8rem; margin-bottom:18px; }
/* Disable / Delete: confirm popup */
.ppc-back { position:fixed; inset:0; z-index:2000; background:rgba(17,24,39,.45); display:none; align-items:center; justify-content:center; padding:16px; }
.ppc-back.open { display:flex; }
.ppc-box { background:#fff; border-radius:16px; max-width:420px; width:100%; padding:26px 24px 20px; text-align:center; box-shadow:0 20px 50px rgba(0,0,0,.2); }
.ppc-icon { width:54px; height:54px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-size:22px; margin-bottom:12px; }
.ppc-icon.delete { background:#fdecea; color:#dc3545; }
.ppc-icon.disable { background:#f1f3f5; color:#495057; }
.ppc-box h5 { font-weight:700; margin-bottom:6px; }
.ppc-box p { color:#6b7280; font-size:.9rem; margin-bottom:20px; }
.ppc-actions { display:flex; gap:10px; justify-content:center; }
.ppc-actions .btn { min-width:130px; border-radius:10px; font-weight:600; }
/* stage rows: drag the handle to reorder (mouse and touch) */
.pp-drag      { width:26px; cursor:grab; color:#9aa3af; font-size:1rem; text-align:center; user-select:none; touch-action:none; }
.pp-drag:active { cursor:grabbing; }
tr.pp-dragging { background:#fff7ed; box-shadow:0 2px 10px rgba(0,0,0,.08); }
tr.pp-dragging td { background:transparent; }
/* Add a plan: a slim card on the page, the form in a popup */
.pp-add-cta   { display:flex; align-items:center; gap:14px; padding:14px 18px;
                background:linear-gradient(135deg,#fff7f3 0%,#fff 60%); border:1px dashed #f6b8a6; }
.pp-add-cta h5 { margin:0; font-size:.95rem; font-weight:700; }
.pp-add-ico, .pp-modal-ico { width:40px; height:40px; border-radius:12px; display:flex; align-items:center; justify-content:center;
                background:linear-gradient(135deg,#f45d3d,#ff8a65); color:#fff; font-size:1rem; flex:0 0 auto;
                box-shadow:0 6px 14px rgba(244,93,61,.28); }
.pp-modal     { position:fixed; inset:0; z-index:1990; background:rgba(17,24,39,.5); backdrop-filter:blur(3px);
                display:flex; align-items:flex-start; justify-content:center; padding:4vh 14px; overflow-y:auto; }
.pp-modal[hidden] { display:none; }
.pp-modal-box { background:#fff; border-radius:18px; width:100%; max-width:940px; box-shadow:0 24px 60px rgba(0,0,0,.25);
                display:flex; flex-direction:column; max-height:92vh; animation:ppIn .18s ease-out; }
@keyframes ppIn { from { opacity:0; transform:translateY(12px) scale(.985); } to { opacity:1; transform:none; } }
.pp-modal-head { display:flex; align-items:center; gap:14px; padding:18px 22px; border-bottom:1px solid #f0f2f5;
                 background:linear-gradient(135deg,#fff4ef,#fff); border-radius:18px 18px 0 0; }
.pp-modal-head h5 { margin:0; font-size:1.05rem; font-weight:800; }
.pp-modal-head p { margin:2px 0 0; font-size:.76rem; color:#6b7280; }
.pp-modal-x   { margin-left:auto; width:34px; height:34px; border-radius:50%; border:0; background:#f1f3f5; color:#4b5563;
                font-size:1.3rem; line-height:1; display:flex; align-items:center; justify-content:center; }
.pp-modal-x:hover { background:#e5e7eb; }
.pp-modal-body { padding:16px 22px; overflow-y:auto; display:flex; flex-direction:column; gap:12px; background:#fafbfc; }
.pp-modal-foot { display:flex; align-items:center; gap:8px; padding:12px 22px; border-top:1px solid #f0f2f5; background:#fff;
                 border-radius:0 0 18px 18px; }
.pp-msect     { background:#fff; border:1px solid #eceff3; border-radius:14px; padding:12px 14px; }
.pp-msect h6  { display:flex; align-items:center; gap:8px; font-size:.74rem; font-weight:800; color:#374151; margin:0 0 10px;
                text-transform:uppercase; letter-spacing:.4px; }
.pp-step      { width:20px; height:20px; border-radius:50%; background:#fdeee9; color:#f45d3d; font-size:.7rem;
                display:inline-flex; align-items:center; justify-content:center; }
.pp-mrow      { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
@media (max-width: 760px) { .pp-mrow { grid-template-columns:1fr; } .pp-add-cta { flex-wrap:wrap; } }
#pp-new .pp-grid { grid-template-columns:repeat(auto-fill, minmax(150px, 1fr)); gap:10px 12px; }
#pp-new .pp-f input, #pp-new .pp-f select { padding:6px 9px; font-size:.82rem; border-radius:8px; }
#pp-new .pp-f input:focus, #pp-new .pp-f select:focus { outline:0; border-color:#f45d3d; box-shadow:0 0 0 3px rgba(244,93,61,.12); }
/* Plan cards: three to a row, compact — the four everyday figures, then More settings (popup) and Save */
.pp-plan-grid { display:grid; grid-template-columns:repeat(3, minmax(0, 1fr)); gap:16px; align-items:start; }
.pp-plan-grid > .pp-wide { grid-column:1 / -1; }
.pp-plan-grid > .pp-card { margin-bottom:0; }
@media (max-width: 1280px) { .pp-plan-grid { grid-template-columns:repeat(2, minmax(0, 1fr)); } }
@media (max-width: 760px)  { .pp-plan-grid { grid-template-columns:1fr; } }
.pp-pcard     { position:relative; overflow:hidden; border-radius:16px; border:1px solid #eceff3;
                box-shadow:0 2px 10px rgba(16,24,40,.04); transition:box-shadow .18s, transform .18s; }
.pp-pcard::before { content:''; position:absolute; inset:0 0 auto 0; height:4px; background:linear-gradient(90deg,#f45d3d,#ff9f7a,#ffd1c2); }
.pp-pcard.pp-off::before { background:#d1d5db; }
.pp-pcard:hover { box-shadow:0 10px 26px rgba(16,24,40,.09); transform:translateY(-2px); }
.pp-pcard .pp-head { align-items:flex-start; padding:16px 16px 10px; border-bottom:0;
                     background:linear-gradient(180deg,#fff8f5,#fff); }
.pp-pcard-title { min-width:0; }
.pp-pcard-title h5 { font-size:1rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.pp-pcard-meta { display:flex; flex-wrap:wrap; align-items:center; gap:6px; margin-top:5px; }
.pp-state     { font-size:.64rem; font-weight:700; padding:2px 8px; border-radius:20px; background:#f1f3f5; color:#6b7280; }
.pp-state.on  { background:#e6f4ef; color:#15803d; }
.pp-off-pill  { margin-left:auto; flex:0 0 auto; font-size:.66rem; font-weight:800; color:#fff; padding:4px 9px; border-radius:20px;
                background:linear-gradient(135deg,#16a34a,#15803d); box-shadow:0 3px 8px rgba(21,128,61,.3); }
.pp-pcard .pp-body { padding:6px 16px 14px; }
.pp-pcard .pp-quick { display:grid; grid-template-columns:1fr 1fr; gap:10px; }
.pp-pcard .pp-quick .pp-f { max-width:none; flex:none; }
.pp-pcard .pp-f input, .pp-pcard .pp-f select { padding:6px 9px; font-size:.82rem; border-radius:8px; }
.pp-pcard-foot { display:flex; flex-wrap:wrap; align-items:center; gap:6px; margin-top:12px; padding-top:12px; border-top:1px dashed #eceff3; }
.pp-pcard-foot .btn { font-size:.74rem; padding:4px 10px; border-radius:8px; }
.pp-pcard-foot .btn.ms-auto ~ .btn, .pp-pcard-foot .btn.ms-2 { margin-left:0 !important; }
.pp-pcard .pp-hist { padding:0 16px 12px; font-size:.68rem; }
/* More settings popup (native dialog, so it sits above everything while its fields stay in the card's form) */
dialog.pp-dialog { padding:0; border:0; border-radius:18px; width:min(940px, 96vw); max-height:92vh; overflow:hidden;
                   box-shadow:0 24px 60px rgba(0,0,0,.25); }
dialog.pp-dialog[open] { display:flex; flex-direction:column; animation:ppIn .18s ease-out; }
dialog.pp-dialog > form { display:flex; flex-direction:column; min-height:0; max-height:92vh; }
dialog.pp-dialog::backdrop { background:rgba(17,24,39,.5); backdrop-filter:blur(3px); }
dialog.pp-dialog .pp-msect { margin:0; border-top:1px solid #eceff3; padding-top:12px; }
dialog.pp-dialog .pp-grid { grid-template-columns:repeat(auto-fill, minmax(160px, 1fr)); gap:10px 12px; }
dialog.pp-dialog .pp-f input, dialog.pp-dialog .pp-f select { padding:6px 9px; font-size:.82rem; border-radius:8px; }
.pp-inst-stages { margin-top:10px; }
.pp-inst-stages .table td, .pp-inst-stages .table th { padding:4px 6px; }
.pp-inst-stages th { font-size:.68rem; font-weight:700; color:#5a6472; text-transform:uppercase; letter-spacing:.3px; }
</style>
<?php
// Repayment in stages (the "In stages" option): one row per stage — name, its share of the balance in %, days after
// purchase, and when it is due in words (shown to members), as in the Staged Plan table. Stored as running (cumulative) shares, as the schedule engines expect (PaymentPlanController::termsFromPost).
$stageEditor = static function (array $items): string {
    $rows = '';
    $prev = 0.0;
    foreach ($items as $it) {
        $cum   = (float) ($it['share'] ?? 0);
        $pct   = round(($cum - $prev) * 100, 2);
        $prev  = $cum;
        $rows .= '<tr><td class="pp-drag" title="Drag to reorder">&#10303;</td>'
            . '<td><input class="form-control form-control-sm" name="inst_label[]" maxlength="80" placeholder="e.g. Payment at 30 days" value="' . esc((string) ($it['label'] ?? ''), 'attr') . '"></td>'
            . '<td><input class="form-control form-control-sm pp-stage-pct" type="number" step="0.01" min="0" max="100" name="inst_pct[]" value="' . $pct . '"></td>'
            . '<td><input class="form-control form-control-sm" type="number" min="0" name="inst_offset[]" value="' . (int) ($it['offset_days'] ?? 0) . '"></td>'
            . '<td><input class="form-control form-control-sm" name="inst_when[]" maxlength="60" placeholder="e.g. Within 30 days" value="' . esc((string) ($it['timeline_label'] ?? ''), 'attr') . '"></td>'
            . '<td><button type="button" class="btn btn-sm btn-outline-danger pp-stage-del" aria-label="Remove stage">&times;</button></td></tr>';
    }
    return '<table class="table table-sm align-middle mb-2 pp-stage-table"><thead><tr><th></th><th>Stage</th>'
        . '<th style="width:110px">Share %</th><th style="width:120px">Due after (days)</th><th>When (shown to members)</th><th style="width:44px"></th></tr></thead>'
        . '<tbody>' . $rows . '</tbody></table>'
        . '<div class="d-flex align-items-center gap-2 flex-wrap">'
        . '<button type="button" class="btn btn-sm btn-outline-secondary pp-stage-add">+ Add stage</button>'
        . '<span class="pp-sub">Total: <strong class="pp-stage-total">0</strong>% of what is left after today &middot; must be 100%.</span></div>';
};
?>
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

                <?= view('layouts/settingshead', [
                        'heroTitle'     => 'Payment Plans',
                        'heroSub'       => 'What each plan charges today, what it finances, and when the rest is due',
                        'activeSetting' => 'paymentplans',
                        // Reached from Projects > Payment Plans: no Settings side menu here.
                        'hideNav'       => true,
                        'plainHero'     => true,
                        'crumbLabel'    => 'Projects',
                        'crumbUrl'      => 'projects/list',
                ]) ?>

                <div class="container-fluid">

                    <?php if (session('success')): ?>
                        <div class="alert alert-success"><?= esc(session('success')) ?></div>
                    <?php endif; ?>
                    <?php if (session('error')): ?>
                        <div class="alert alert-danger"><?= esc(session('error')) ?></div>
                    <?php endif; ?>

                    <?php
                        $kind       = $kind ?? 'plot';
                        $isHouseTab = in_array($kind, ['housing', 'rental'], true);   // Houses and Rental: Full Payment + Milestone
                    ?>
                    <!-- Project and Plots / Houses in one bar: plans are per project and per kind. -->
                    <div class="pp-card pp-toolbar">
                        <form method="get" action="<?= site_url('settings/paymentplans') ?>" class="pp-f pp-toolbar-project">
                            <label>Project</label>
                            <?php if ($kind !== 'plot'): ?><input type="hidden" name="kind" value="<?= esc($kind, 'attr') ?>"><?php endif; ?>
                            <select name="project" onchange="this.form.submit()">
                                <?php foreach ($projects as $pr): ?>
                                    <option value="<?= (int) $pr['id'] ?>" <?= (int) $pr['id'] === (int) $projectId ? 'selected' : '' ?>>
                                        <?= esc($pr['project_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                        <div class="pp-toolbar-kind">
                            <?php foreach (['plot' => 'Plots', 'housing' => 'Houses', 'shop' => 'Shops'] as $tk => $tl): ?>
                            <a href="<?= site_url('settings/paymentplans?project=' . (int) $projectId . ($tk !== 'plot' ? '&kind=' . $tk : '')) ?>" class="<?= $kind === $tk ? 'active' : '' ?>" <?= $kind === $tk ? 'aria-current="page"' : '' ?>><?= $tl ?></a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php if ($kind === 'shop'): ?>
                    <div class="pp-note"><i class="fas fa-store me-1"></i> Plans for <strong>shop plots</strong> (commercial land). Until you add one here, shop plots use the Plots plans.</div>
                    <?php endif; ?>

                    <?php
                        // Quantities on this site are plot sizes in sq. yd; the price example is a 100 sq. yd plot
                        // at this project's base rate.
                        $sampleSize = 100;
                        $sampleRate = 15950;
                        foreach ($projects as $pr) {
                            if ((int) $pr['id'] === (int) $projectId && (float) ($pr['unit_base_price'] ?? 0) > 0) {
                                $sampleRate = (float) $pr['unit_base_price'];
                            }
                        }
                    ?>


                    <?php if ($kind === 'plot'):   // the Staged Plan is the plots' own (shop plots share it from here)
                        $stagedOn = $plotStages !== [];
                        $pStages  = $stagedOn ? $plotStages : \App\Services\MilestonePlanService::PLOT_DEFAULTS;
                    ?>
                    <!-- Plot Staged Plan's stages: a popup opened from its card ("View detailed plan"). Stage 1 is paid at checkout. -->
                    <dialog class="pp-dialog" id="pp-stages-plot" aria-label="Staged Plan stages">
                    <form method="post" action="<?= site_url('settings/paymentplans/stages') ?>" class="pp-stage-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="project_id" value="<?= (int) $projectId ?>">
                        <input type="hidden" name="kind" value="plot">
                        <input type="hidden" name="staged_on" value="1"><?php /* on / off is the card's Disable / Delete now */ ?>
                        <div class="pp-modal-head"><div class="pp-modal-ico"><i class="fas fa-list-ol"></i></div>
                            <div><h5>Staged Plan · stages</h5><p>A share of the basic cost at each stage. Shares must add up to 100%. Stage 1 is paid at checkout. Saving offers the plan.</p></div>
                            <button type="button" class="pp-modal-x" data-dlg-close aria-label="Close">&times;</button></div>
                        <div class="pp-modal-body">
                            <div class="pp-stage-body">
                                <div class="table-responsive">
                                    <table class="table table-sm align-middle mb-2 pp-stage-table">
                                        <thead><tr><th></th><th>Stage</th><th style="width:110px">Share %</th><th style="width:120px">Due after (days)</th><th>When (shown to members)</th><th></th></tr></thead>
                                        <tbody>
                                        <?php foreach ($pStages as $st): ?>
                                            <tr>
                                                <td class="pp-drag" title="Drag to reorder">&#10303;</td><td><input class="form-control form-control-sm" name="stage_label[]" value="<?= esc($st['label']) ?>" maxlength="160"></td>
                                                <td><input class="form-control form-control-sm pp-stage-pct" type="number" step="0.01" min="0" max="100" name="stage_percent[]" value="<?= esc((string) $st['percent']) ?>"></td>
                                                <td><input class="form-control form-control-sm" type="number" min="0" name="stage_days[]" value="<?= (int) $st['due_days'] ?>"></td>
                                                <td><input class="form-control form-control-sm" name="stage_timeline[]" value="<?= esc((string) ($st['timeline_label'] ?? '')) ?>" maxlength="60"></td>
                                                <td><button type="button" class="btn btn-sm btn-outline-danger pp-stage-del" aria-label="Remove stage">&times;</button></td>
                                            </tr>
                                        <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <button type="button" class="btn btn-sm btn-outline-secondary pp-stage-add">+ Add stage</button>
                                <span class="pp-sub pp-stage-sum">Total: <strong class="pp-stage-total">0</strong>%</span>
                            </div>
                        </div>
                        <div class="pp-modal-foot"><span class="pp-sub">Drag ⠿ to reorder.</span>
                            <button type="button" class="btn btn-light btn-sm ms-auto" data-dlg-close>Close</button>
                            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-check me-1"></i> Save stages</button></div>
                    </form>
                    </dialog>
                    <?php endif; ?>

                    <?php if (!empty($reusable)): ?>
                    <!-- A custom plan another project has: copied in, then edited here like the others. -->
                    <form method="post" action="<?= site_url('settings/paymentplans/reuse') ?>" class="pp-card">
                        <?= csrf_field() ?>
                        <input type="hidden" name="project_id" value="<?= (int) $projectId ?>">
                        <input type="hidden" name="kind" value="<?= esc($kind, 'attr') ?>">
                        <div class="pp-body d-flex align-items-end gap-3 flex-wrap">
                            <div class="pp-f" style="min-width:260px;flex:1;">
                                <label>Reuse a plan from another project</label>
                                <select name="code">
                                    <?php foreach ($reusable as $rp): ?>
                                        <option value="<?= esc($rp['code']) ?>"><?= esc($rp['label']) ?><?= !empty($rp['subtitle']) ? ' — ' . esc($rp['subtitle']) : '' ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-outline-primary btn-sm">Add to this project</button>
                        </div>
                    </form>
                    <?php endif; ?>

                    <?php if (empty($plans)): ?>
                        <div class="alert alert-warning">
                            This project has no plans yet. Until it does, the purchase page falls back to the
                            built-in defaults, so members can still buy — but nothing here will change what
                            they are offered. Run <code>plan_catalogue_seed.sql</code> to create them.
                        </div>
                    <?php endif; ?>

                    <!-- ── Add a plan ─────────────────────────────────────────
                         Same field names as the edit forms above, so the live
                         preview and the save gate behave identically here. -->
                    <?php $restorable = $restorable ?? []; ?>
                    <?php $rt = static fn (string $plot, string $rent): string => $kind === 'rental' ? $rent : $plot;   // Rental tab: rent wording ?>
                    <?php if (($planCount ?? 0) >= \App\Models\PaymentPlanModel::MAX_PLANS): ?>
                    <div class="pp-card"><div class="pp-head"><h5>Add a plan</h5>
                        <span class="pp-sub ms-auto">This tab has <?= \App\Models\PaymentPlanModel::MAX_PLANS ?> plans, the most allowed. Delete one to add another.</span></div></div>
                    <?php else: ?>
                    <!-- Add a plan: a slim card here; the form opens in a popup -->
                    <div class="pp-card pp-add-cta">
                        <div class="pp-add-ico"><i class="fas fa-layer-group"></i></div>
                        <div>
                            <h5>Add a payment plan</h5>
                            <div class="pp-sub">Up to <?= \App\Models\PaymentPlanModel::MAX_PLANS ?> plans; <?= (int) ($planCount ?? 0) ?> in use.<?= $kind === 'rental' ? ' Rent plans for commercial units: an advance today, then rent on the dates you set.' : '' ?></div>
                        </div>
                        <button type="button" class="btn btn-primary btn-sm ms-auto" id="pp-new-open"><i class="fas fa-plus me-1"></i> Add a plan</button>
                    </div>

                    <div class="pp-modal" id="pp-new-modal" role="dialog" aria-modal="true" aria-labelledby="pp-new-title" hidden>
                    <form method="post" action="<?= site_url('settings/paymentplans/create') ?>"
                          class="pp-modal-box" data-plan="new" id="pp-new">
                        <?= csrf_field() ?>
                        <input type="hidden" name="project_id" value="<?= (int) $projectId ?>">
                        <input type="hidden" name="kind" value="<?= esc($kind, 'attr') ?>">

                        <div class="pp-modal-head">
                            <div class="pp-modal-ico"><i class="fas fa-file-invoice-dollar"></i></div>
                            <div>
                                <h5 id="pp-new-title">New payment plan</h5>
                                <p>What members pay today, how the rest is paid, and any charges.</p>
                            </div>
                            <button type="button" class="pp-modal-x" data-pp-close aria-label="Close">&times;</button>
                        </div>

                        <div class="pp-modal-body">
                            <?= view('settings/_payment_plan_sections', ['sectionKind' => $kind]) ?>
                            <section class="pp-msect">
                                <h6><span class="pp-step">1</span> Basics</h6>
                                <div class="pp-grid">
                                    <div class="pp-f">
                                        <label>Plan</label>
                                        <select name="plan_type" id="pp-new-type">
                                            <?php foreach ($restorable as $rc => $rl): ?>
                                                <option value="<?= esc($rc, 'attr') ?>"><?= esc($rl) ?> (standard)</option>
                                            <?php endforeach; ?>
                                            <option value="custom">New plan</option>
                                        </select>
                                    </div>
                                    <div class="pp-f" id="pp-new-code" style="<?= $restorable === [] ? '' : 'display:none' ?>">
                                        <label>Code</label>
                                        <input type="text" name="new_code" placeholder="<?= $rt('e.g. sixmonth', 'e.g. lease11') ?>" maxlength="16">
                                        <div class="pp-sub">Lowercase, no spaces. Permanent.</div>
                                    </div>
                                    <div class="pp-f">
                                        <label>Name shown to members</label>
                                        <input type="text" name="label" placeholder="<?= $rt('e.g. 6-Month Plan', 'e.g. 11-Month Lease') ?>">
                                    </div>
                                    <div class="pp-f">
                                        <label>Tab caption</label>
                                        <input type="text" name="subtitle" placeholder="<?= $rt('e.g. 6 instalments', 'e.g. Monthly rent') ?>">
                                    </div>
                                    <div class="pp-f">
                                        <label>Offered in this section?</label>
                                        <select name="is_active">
                                            <option value="1">Yes</option>
                                            <option value="0" selected>Not yet</option>
                                        </select>
                                    </div>
                                    <div class="pp-f">
                                        <label>% off (whole price)</label>
                                        <input type="number" name="percent_off" step="0.01" min="0" max="100" placeholder="0">
                                    </div>
                                </div>
                            </section>

                            <div class="pp-mrow">
                                <section class="pp-msect">
                                    <h6><span class="pp-step">2</span> <?= $rt('Paid today', 'Advance (paid today)') ?></h6>
                                    <div class="pp-grid">
                                        <div class="pp-f">
                                            <label>How it is decided</label>
                                            <select name="dp_type" class="dp-type">
                                                <option value="fixed">A fixed amount</option>
                                                <option value="member_choice">The member chooses</option>
                                            </select>
                                        </div>
                                        <div class="pp-f dp-fixed">
                                            <label>Amount (₹)</label>
                                            <input type="number" name="dp_amount" value="21000">
                                        </div>
                                        <div class="pp-f dp-choice" style="display:none;">
                                            <label><?= $rt('Least they may pay (₹)', 'Least advance (₹)') ?></label>
                                            <input type="number" name="dp_min" value="91000">
                                        </div>
                                        <div class="pp-f">
                                            <label>Rest due within (days)</label>
                                            <input type="number" name="overdue_window_days" min="0" value="30">
                                        </div>
                                    </div>
                                </section>

                                <section class="pp-msect">
                                    <h6><span class="pp-step">3</span> <?= $rt('The rest', 'Rent') ?></h6>
                                    <div class="pp-grid">
                                        <div class="pp-f">
                                            <label><?= $rt('How it is repaid', 'How rent is paid') ?></label>
                                            <select name="inst_type" class="inst-type">
                                                <option value="series"><?= $rt('Equal instalments', 'Equal rent payments') ?></option>
                                                <option value="explicit">In stages</option>
                                                <option value="none"><?= $rt('Nothing left to pay', 'No rent after the advance') ?></option>
                                            </select>
                                        </div>
                                        <div class="pp-f inst-series">
                                            <label><?= $rt('How many', 'Number of rent payments') ?></label>
                                            <input type="number" name="series_count" value="6">
                                        </div>
                                        <div class="pp-f inst-series">
                                            <label>How often</label>
                                            <select name="series_every">
                                                <option value="month" selected>Monthly</option>
                                                <option value="week">Weekly</option>
                                                <option value="year">Yearly</option>
                                            </select>
                                        </div>
                                        <div class="pp-f inst-series">
                                            <label><?= $rt('First one, days out', 'First rent due (days)') ?></label>
                                            <input type="number" name="series_first_offset" value="30">
                                        </div>
                                    </div>
                                </section>
                            </div>

                            <div class="inst-explicit pp-inst-stages pp-msect" style="display:none;">
                                <?= $stageEditor([['offset_days' => 30, 'share' => 0.5, 'label' => 'Payment at 30 days'], ['offset_days' => 60, 'share' => 1, 'label' => 'Payment at 60 days']]) ?>
                            </div>

                            <section class="pp-msect">
                                <h6><span class="pp-step">4</span> Charges &amp; rules</h6>
                                <div class="pp-grid">
                                    <div class="pp-f">
                                        <label>Interest</label>
                                        <select name="interest_type" class="int-type">
                                            <option value="none" selected>None</option>
                                            <option value="flat_annual">Flat, per year</option>
                                        </select>
                                    </div>
                                    <div class="pp-f int-rate" style="display:none;">
                                        <label>Rate (0.12 = 12%)</label>
                                        <input type="number" name="interest_rate" step="0.0001" value="0.12">
                                    </div>
                                    <div class="pp-f">
                                        <label>Admin fee</label>
                                        <select name="fee_type" class="fee-type">
                                            <option value="none" selected>None</option>
                                            <option value="flat">A fixed amount</option>
                                            <option value="percent">A percentage</option>
                                            <option value="bracket_or_percent">Per sq. yd, then a percentage</option>
                                        </select>
                                    </div>
                                    <div class="pp-f fee-flat" style="display:none;">
                                        <label>Fee amount (₹)</label>
                                        <input type="number" name="fee_amount" value="0">
                                    </div>
                                    <div class="pp-f fee-pct" style="display:none;">
                                        <label>Fee rate</label>
                                        <input type="number" name="fee_rate" step="0.0001" value="0.02">
                                    </div>
                                    <div class="pp-f fee-mix" style="display:none;">
                                        <label>Per sq. yd up to</label>
                                        <input type="number" name="fee_upto_qty" value="3">
                                    </div>
                                    <div class="pp-f fee-mix" style="display:none;">
                                        <label>Per sq. yd (₹)</label>
                                        <input type="number" name="fee_per_unit" value="3000">
                                    </div>
                                    <div class="pp-f fee-mix" style="display:none;">
                                        <label>Above that</label>
                                        <input type="number" name="fee_percent_above" step="0.0001" value="0.02">
                                    </div>
                                    <div class="pp-f">
                                        <label><?= $rt('Smallest plot (sq. yd)', 'Smallest unit (sq. yd)') ?></label>
                                        <input type="number" name="min_qty" value="1">
                                    </div>
                                    <div class="pp-f">
                                        <label><?= $rt('Largest plot (sq. yd)', 'Largest unit (sq. yd)') ?></label>
                                        <input type="number" name="max_qty" placeholder="no limit">
                                    </div>
                                    <div class="pp-f">
                                        <label>Discounts apply to</label>
                                        <select name="discount_rule">
                                            <option value="on_balance" selected>The balance</option>
                                            <option value="on_today">Today's payment</option>
                                        </select>
                                    </div>
                                    <div class="pp-f">
                                        <label>ROI multiplier</label>
                                        <input type="number" name="roi_multiplier" step="0.0001" placeholder="blank if none">
                                    </div>
                                </div>
                            </section>
                        </div>

                        <div class="pp-modal-foot">
                            <span class="pp-sub">You can change any of this later on the plan's card.</span>
                            <button type="button" class="btn btn-light btn-sm ms-auto" data-pp-close>Cancel</button>
                            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-check me-1"></i> Create the plan</button>
                        </div>
                    </form>
                    </div>
                    <?php endif; /* add a plan */ ?>

                    <div class="pp-plan-grid">
                    <?php
                    // Submits the card's own form to the delete action (forms cannot nest), after the confirm popup (data-pp-confirm).
                    $deleteBtn = static fn (array $p): string => '<button type="submit" formaction="' . site_url('settings/paymentplans/delete') . '" formnovalidate'
                        . ' class="btn btn-sm btn-outline-danger ms-2 pp-delete" data-pp-confirm="delete" data-pp-title="' . esc('Delete ' . $p['label'] . '?', 'attr') . '"'
                        . ' data-pp-text="Members will no longer be offered it. Purchases already made under it are not changed. You can add it back later with Add a plan.">'
                        . '<i class="fas fa-trash-alt"></i> Delete</button>';
                    // Compact card head: name, code, version, status and the plan's own % off.
                    $cardHead = static function (array $p, array $t) use ($kind): string {
                        $off = (float) ($t['percent_off'] ?? 0);
                        return '<div class="pp-head"><div class="pp-pcard-title"><h5>' . esc($p['label']) . '</h5>'
                            . '<div class="pp-pcard-meta"><span class="pp-code">' . esc($p['code']) . '</span><span class="pp-ver">v' . (int) $p['version'] . '</span>'
                            . ((int) $p['is_active'] === 1 ? '<span class="pp-state on">Offered</span>' : '<span class="pp-state">Hidden</span>') . '</div></div>'
                            . '<div style="display:flex;flex-direction:column;align-items:flex-end;gap:8px;margin-left:auto;">' . view('settings/_payment_plan_sections', ['sectionPlan' => $p, 'sectionKind' => $kind])
                            . ($off > 0 ? '<span class="pp-off-pill">' . (+round($off, 2)) . '% OFF</span>' : '') . '</div></div>';
                    };
                    // More settings popup: header and footer (the popup holds the rest of the card's own form).
                    $dialogHead = static fn (array $p): string => '<div class="pp-modal-head"><div class="pp-modal-ico"><i class="fas fa-sliders-h"></i></div>'
                        . '<div><h5>' . esc($p['label']) . '</h5><p>All settings for this plan. Saving makes a new version; past purchases keep theirs.</p></div>'
                        . '<button type="button" class="pp-modal-x" data-dlg-close aria-label="Close">&times;</button></div>';
                    $dialogFoot = '<div class="pp-modal-foot"><span class="pp-sub">Changes apply after Save.</span>'
                        . '<button type="button" class="btn btn-light btn-sm ms-auto" data-dlg-close>Close</button>'
                        . '<button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-check me-1"></i> Save</button></div>';
                    // Disable / Enable: a disabled plan stays here but members are not shown it (toggle action).
                    $toggleBtn = static fn (array $p): string => ((int) $p['is_active'] === 1
                        ? '<button type="submit" formaction="' . site_url('settings/paymentplans/toggle') . '" formnovalidate class="btn btn-sm btn-outline-secondary ms-auto"'
                            . ' data-pp-confirm="disable" data-pp-title="' . esc('Disable ' . $p['label'] . '?', 'attr') . '"'
                            . ' data-pp-text="Members will not see this plan in this section until you enable it again. Other sections are unchanged."><i class="fas fa-eye-slash"></i> Disable</button>'
                        : '<button type="submit" formaction="' . site_url('settings/paymentplans/toggle') . '" formnovalidate class="btn btn-sm btn-outline-success ms-auto pp-enable"><i class="fas fa-eye"></i> Enable</button>');
                    foreach ($plans as $plan):
                        $plan['is_active'] = \App\Models\PaymentPlanModel::offeredInSection($plan, $kind) ? 1 : 0;
                        $t  = json_decode((string) $plan['terms'], true) ?: [];
                        $el = json_decode((string) $plan['eligibility'], true) ?: [];
                        $dp = $t['down_payment'] ?? ['type' => 'none'];
                        if (($dp['type'] ?? '') === 'bracket') {
                            $bands    = array_values((array) ($dp['brackets'] ?? []));
                            $lastBand = $bands !== [] ? $bands[count($bands) - 1] : [null, 0];
                            $dp = ['type' => 'fixed', 'amount' => (float) ($lastBand[1] ?? 0)];
                        }
                        $in = $t['instalments']  ?? ['type' => 'none'];
                        $ir = $t['interest']     ?? ['type' => 'none'];
                        $fe = $t['admin_fee']    ?? ['type' => 'none'];
                        $id = (int) $plan['id'];
                    ?>
                    <?php if ($plan['code'] === 'milestone'):
                        $booking = (float) ($dp['amount'] ?? 0);
                    ?>
                    <!-- House Milestone / plot Staged plan: a booking amount paid online today, the rest over the stages. -->
                    <form method="post" action="<?= site_url('settings/paymentplans/save') ?>"
                          class="pp-card pp-pcard <?= ((int) $plan['is_active']) === 1 ? '' : 'pp-off' ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="plan_id" value="<?= $id ?>">
                        <input type="hidden" name="code" value="milestone">
                        <input type="hidden" name="dp_type" value="fixed">
                        <input type="hidden" name="inst_type" value="none">
                        <input type="hidden" name="interest_type" value="none">
                        <input type="hidden" name="fee_type" value="none">
                        <input type="hidden" name="discount_rule" value="<?= esc($t['discount_rule'] ?? 'on_balance') ?>">
                        <input type="hidden" name="overdue_window_days" value="<?= (int) ($t['overdue_window_days'] ?? 30) ?>">
                        <input type="hidden" name="roi_multiplier" value="<?= isset($t['roi_multiplier']) ? esc((string) $t['roi_multiplier']) : '' ?>">
                        <input type="hidden" name="min_qty" value="<?= (int) ($el['min_qty'] ?? 1) ?>">
                        <input type="hidden" name="max_qty" value="<?= isset($el['max_qty']) ? (int) $el['max_qty'] : '' ?>">

                        <?= $cardHead($plan, $t) ?>
                        <div class="pp-body">
                            <div class="pp-quick">
                                <div class="pp-f">
                                    <label>Booking today (₹)</label>
                                    <input type="number" name="dp_amount" min="0" step="1" value="<?= $booking > 0 ? (int) round($booking) : 0 ?>">
                                </div>
                                <div class="pp-f">
                                    <label>% off (whole price)</label>
                                    <input type="number" name="percent_off" step="0.01" min="0" max="100" value="<?= (float) ($t['percent_off'] ?? 0) ?: '' ?>" placeholder="0">
                                </div>
                                <?php if ($isHouseTab): ?>
                                <div class="pp-f">
                                    <label>Offered in this section?</label>
                                    <select name="is_active">
                                        <option value="1" <?= ((int) $plan['is_active']) === 1 ? 'selected' : '' ?>>Yes</option>
                                        <option value="0" <?= ((int) $plan['is_active']) === 0 ? 'selected' : '' ?>>No</option>
                                    </select>
                                </div>
                                <?php else: /* plots: the Staged Plan is switched on / off with its stages above */ ?>
                                <input type="hidden" name="is_active" value="<?= (int) $plan['is_active'] ?>">
                                <?php endif; ?>
                            </div>
                            <div class="pp-pcard-foot">
                                <?php if (in_array($kind, ['plot', 'housing'], true)): ?>
                                <button type="button" class="btn btn-sm btn-light" data-open-dialog="<?= $kind === 'plot' ? 'pp-stages-plot' : 'pp-stages-house' ?>"><i class="fas fa-list-ol me-1"></i> View detailed plan</button>
                                <?php endif; ?>
                                <button type="button" class="btn btn-sm btn-light pp-open-more"><i class="fas fa-sliders-h me-1"></i> More settings</button>
                                <?= $toggleBtn($plan) ?><?= $deleteBtn($plan) ?>
                                <button type="submit" class="btn btn-primary btn-sm">Save</button>
                            </div>
                        </div>
                        <dialog class="pp-dialog" aria-label="<?= esc($plan['label'], 'attr') ?> settings">
                            <?= $dialogHead($plan) ?>
                            <div class="pp-modal-body">
                                <section class="pp-msect">
                                    <h6><span class="pp-step">1</span> Basics</h6>
                                    <div class="pp-grid">
                                        <div class="pp-f"><label>Name shown to members</label><input type="text" name="label" value="<?= esc($plan['label']) ?>"></div>
                                        <div class="pp-f"><label>Tab caption</label><input type="text" name="subtitle" value="<?= esc($plan['subtitle'] ?? '') ?>"></div>
                                        <div class="pp-f"><label>Order</label><input type="number" name="display_order" value="<?= (int) $plan['display_order'] ?>"></div>
                                    </div>
                                </section>
                                <section class="pp-msect">
                                    <h6><span class="pp-step">2</span> Booking paid today</h6>
                                    <div class="pp-sub" style="margin:0;">0 = stage 1's own share of the price. Otherwise this amount is paid today (never more than the price) and the later stages split the rest in their usual proportions, on their usual dates. The gateway takes at most ₹<?= number_format(rzp_max_order_amount()) ?> per payment, so set this when stage 1 would be larger.</div>
                                </section>
                            </div>
                            <?= $dialogFoot ?>
                        </dialog>
                        <?php if (!empty($history[$plan['code']])): ?>
                            <div class="pp-hist"><strong>Earlier versions:</strong>
                                <?php foreach ($history[$plan['code']] as $h): ?><code>v<?= (int) $h['version'] ?></code> <?php endforeach; ?>
                                — kept because purchases were made under them.</div>
                        <?php endif; ?>
                    </form>

                    <?php if ($kind === 'rental'): ?>
                    <div class="pp-card pp-wide"><div class="pp-body pp-sub">Rental units are paid over the same construction stages as houses (<a href="<?= site_url('settings/paymentplans?project=' . (int) $projectId . '&kind=housing#pp-stages') ?>">Houses &rsaquo; Milestone stages</a>); the booking amount above is the rental units' own.</div></div>
                    <?php endif; ?>
                    <?php if ($kind !== 'housing') { continue; } ?>
                    <!-- House construction stages (same as the project form), a popup opened from the Milestone card. -->
                    <dialog class="pp-dialog" id="pp-stages-house" aria-label="Milestone stages">
                    <form method="post" action="<?= site_url('settings/paymentplans/stages') ?>" class="pp-stage-form" id="pp-stages">
                        <?= csrf_field() ?>
                        <input type="hidden" name="project_id" value="<?= (int) $projectId ?>">
                        <div class="pp-modal-head"><div class="pp-modal-ico"><i class="fas fa-list-ol"></i></div>
                            <div><h5>Milestone stages</h5><p>Shares must add up to 100%. Stage 1 is paid at checkout (the booking amount on the card).</p></div>
                            <button type="button" class="pp-modal-x" data-dlg-close aria-label="Close">&times;</button></div>
                        <div class="pp-modal-body">
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-2 pp-stage-table">
                                    <thead><tr><th></th><th>Stage</th><th style="width:110px">Share %</th><th style="width:120px">Due after (days)</th><th>When (shown to members)</th><th></th></tr></thead>
                                    <tbody>
                                    <?php foreach (($houseStages ?: [['label' => '', 'percent' => '', 'due_days' => 0, 'timeline_label' => '']]) as $st): ?>
                                        <tr>
                                            <td class="pp-drag" title="Drag to reorder">&#10303;</td><td><input class="form-control form-control-sm" name="stage_label[]" value="<?= esc($st['label']) ?>" maxlength="160"></td>
                                            <td><input class="form-control form-control-sm pp-stage-pct" type="number" step="0.01" min="0" max="100" name="stage_percent[]" value="<?= esc((string) $st['percent']) ?>"></td>
                                            <td><input class="form-control form-control-sm" type="number" min="0" name="stage_days[]" value="<?= (int) $st['due_days'] ?>"></td>
                                            <td><input class="form-control form-control-sm" name="stage_timeline[]" value="<?= esc((string) ($st['timeline_label'] ?? '')) ?>" maxlength="60"></td>
                                            <td><button type="button" class="btn btn-sm btn-outline-danger pp-stage-del" aria-label="Remove stage">&times;</button></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <button type="button" class="btn btn-sm btn-outline-secondary pp-stage-add">+ Add stage</button>
                                <span class="pp-sub">Total: <strong class="pp-stage-total">0</strong>%</span>
                            </div>
                        </div>
                        <div class="pp-modal-foot"><span class="pp-sub">Drag ⠿ to reorder.</span>
                            <button type="button" class="btn btn-light btn-sm ms-auto" data-dlg-close>Close</button>
                            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-check me-1"></i> Save stages</button></div>
                    </form>
                    </dialog>
                    <?php continue; endif; /* house milestone */ ?>
                    <form method="post" action="<?= site_url('settings/paymentplans/save') ?>"
                          class="pp-card pp-pcard <?= ((int) $plan['is_active']) === 1 ? '' : 'pp-off' ?>" data-plan="<?= $id ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="plan_id" value="<?= $id ?>">
                        <input type="hidden" name="code"    value="<?= esc($plan['code']) ?>">

                        <?= $cardHead($plan, $t) ?>

                        <div class="pp-body">
                            <!-- Always open: what is paid today, whether the plan is offered, Save. -->
                            <div class="pp-quick">
                                <div class="pp-f dp-fixed" style="<?= ($dp['type'] ?? '') === 'fixed' ? '' : 'display:none' ?>">
                                    <label>Amount (₹)</label>
                                    <input type="number" name="dp_amount" step="1" value="<?= (float) ($dp['amount'] ?? 0) ?>">
                                </div>

                                <div class="pp-f dp-choice" style="<?= ($dp['type'] ?? '') === 'member_choice' ? '' : 'display:none' ?>">
                                    <label>Least they may pay (₹)</label>
                                    <input type="number" name="dp_min" step="1" value="<?= (float) ($dp['min'] ?? 0) ?>">
                                </div>

                                <div class="pp-f dp-setting" style="<?= ($dp['type'] ?? '') === 'setting' ? '' : 'display:none' ?>">
                                    <label>Setting key</label>
                                    <input type="text" name="dp_setting_key" value="<?= esc($dp['key'] ?? '') ?>">
                                </div>
                                <div class="pp-f pp-f-offered">
                                    <label>Offered in this section?</label>
                                    <select name="is_active">
                                        <option value="1" <?= ((int) $plan['is_active']) === 1 ? 'selected' : '' ?>>Yes</option>
                                        <option value="0" <?= ((int) $plan['is_active']) === 0 ? 'selected' : '' ?>>No</option>
                                    </select>
                                </div>
                                <div class="pp-f">
                                    <label>% off (whole price)</label>
                                    <input type="number" name="percent_off" step="0.01" min="0" max="100" value="<?= (float) ($t['percent_off'] ?? 0) ?: '' ?>" placeholder="0">
                                </div>
                                <div class="pp-f">
                                    <label>Rest due within (days)</label>
                                    <input type="number" name="overdue_window_days" min="0" value="<?= (int) ($t['overdue_window_days'] ?? 30) ?>">
                                </div>
                            </div>
                            <div class="pp-pcard-foot">
                                <button type="button" class="btn btn-sm btn-light pp-open-more"><i class="fas fa-sliders-h me-1"></i> More settings</button>
                                <?= $toggleBtn($plan) ?><?= $deleteBtn($plan) ?>
                                <button type="submit" class="btn btn-primary btn-sm">Save</button>
                            </div>
                        </div>

                        <dialog class="pp-dialog" aria-label="<?= esc($plan['label'], 'attr') ?> settings">
                            <?= $dialogHead($plan) ?>
                            <div class="pp-modal-body">
                            <div class="pp-msect">
                            <h6><span class="pp-step">1</span> Basics</h6>
                            <div class="pp-grid">
                                <div class="pp-f">
                                    <label>Name shown to members</label>
                                    <input type="text" name="label" value="<?= esc($plan['label']) ?>">
                                </div>
                                <div class="pp-f">
                                    <label>Tab caption</label>
                                    <input type="text" name="subtitle" value="<?= esc($plan['subtitle'] ?? '') ?>">
                                    <div class="pp-sub">Small text under the plan's name</div>
                                </div>
                                <div class="pp-f">
                                    <label>Order</label>
                                    <input type="number" name="display_order" value="<?= (int) $plan['display_order'] ?>">
                                </div>
                            </div>

                            </div>
                            <div class="pp-sect pp-msect">
                                <h6><span class="pp-step">2</span> Paid today</h6>
                                <div class="pp-grid">
                                    <div class="pp-f">
                                        <label>How it is decided</label>
                                        <select name="dp_type" class="dp-type">
                                            <option value="fixed"         <?= ($dp['type'] ?? '') === 'fixed' ? 'selected' : '' ?>>A fixed amount</option>
                                            <option value="member_choice" <?= ($dp['type'] ?? '') === 'member_choice' ? 'selected' : '' ?>>The member chooses</option>
                                            <option value="setting"       <?= ($dp['type'] ?? '') === 'setting' ? 'selected' : '' ?>>From a system setting</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- ── The rest ──────────────────────────────── -->
                            <div class="pp-sect pp-msect">
                                <h6><span class="pp-step">3</span> The rest</h6>
                                <div class="pp-grid">
                                    <div class="pp-f">
                                        <label>How it is repaid</label>
                                        <select name="inst_type" class="inst-type">
                                            <option value="none"     <?= ($in['type'] ?? '') === 'none' ? 'selected' : '' ?>>Nothing left to pay</option>
                                            <option value="explicit" <?= ($in['type'] ?? '') === 'explicit' ? 'selected' : '' ?>>In stages</option>
                                            <option value="series"   <?= ($in['type'] ?? '') === 'series' ? 'selected' : '' ?>>Equal instalments</option>
                                        </select>
                                    </div>
                                    <div class="pp-f inst-series" style="<?= ($in['type'] ?? '') === 'series' ? '' : 'display:none' ?>">
                                        <label>How many</label>
                                        <input type="number" name="series_count" value="<?= (int) ($in['count'] ?? 12) ?>">
                                    </div>
                                    <div class="pp-f inst-series" style="<?= ($in['type'] ?? '') === 'series' ? '' : 'display:none' ?>">
                                        <label>How often</label>
                                        <select name="series_every">
                                            <?php foreach (['week' => 'Weekly', 'month' => 'Monthly', 'year' => 'Yearly'] as $k => $v): ?>
                                                <option value="<?= $k ?>" <?= ($in['every'] ?? 'month') === $k ? 'selected' : '' ?>><?= $v ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="pp-f inst-series" style="<?= ($in['type'] ?? '') === 'series' ? '' : 'display:none' ?>">
                                        <label>First one, days out</label>
                                        <input type="number" name="series_first_offset" value="<?= (int) ($in['first_offset_days'] ?? 30) ?>">
                                    </div>
                                </div>

                                <div class="inst-explicit pp-inst-stages" style="<?= ($in['type'] ?? '') === 'explicit' ? '' : 'display:none' ?>;">
                                    <?= $stageEditor(($in['type'] ?? '') === 'explicit' && !empty($in['items']) ? $in['items'] : [['offset_days' => 30, 'share' => 1]]) ?>
                                </div>
                            </div>

                            <!-- ── Charges ───────────────────────────────── -->
                            <div class="pp-sect pp-msect">
                                <h6><span class="pp-step">4</span> Charges</h6>
                                <div class="pp-grid">
                                    <div class="pp-f">
                                        <label>Interest</label>
                                        <select name="interest_type" class="int-type">
                                            <option value="none"        <?= ($ir['type'] ?? '') === 'none' ? 'selected' : '' ?>>None</option>
                                            <option value="flat_annual" <?= ($ir['type'] ?? '') === 'flat_annual' ? 'selected' : '' ?>>Flat, per year</option>
                                        </select>
                                    </div>
                                    <div class="pp-f int-rate" style="<?= ($ir['type'] ?? '') === 'flat_annual' ? '' : 'display:none' ?>">
                                        <label>Rate</label>
                                        <input type="number" name="interest_rate" step="0.0001" value="<?= (float) ($ir['rate'] ?? 0) ?>">
                                        <div class="pp-sub">0.12 means 12%</div>
                                    </div>
                                    <div class="pp-f">
                                        <label>Admin fee</label>
                                        <select name="fee_type" class="fee-type">
                                            <option value="none"               <?= ($fe['type'] ?? '') === 'none' ? 'selected' : '' ?>>None</option>
                                            <option value="flat"               <?= ($fe['type'] ?? '') === 'flat' ? 'selected' : '' ?>>A fixed amount</option>
                                            <option value="percent"            <?= ($fe['type'] ?? '') === 'percent' ? 'selected' : '' ?>>A percentage</option>
                                            <option value="bracket_or_percent" <?= ($fe['type'] ?? '') === 'bracket_or_percent' ? 'selected' : '' ?>>Per sq. yd, then a percentage</option>
                                        </select>
                                    </div>
                                    <div class="pp-f fee-flat" style="<?= ($fe['type'] ?? '') === 'flat' ? '' : 'display:none' ?>">
                                        <label>Amount (₹)</label>
                                        <input type="number" name="fee_amount" value="<?= (float) ($fe['amount'] ?? 0) ?>">
                                    </div>
                                    <div class="pp-f fee-pct" style="<?= ($fe['type'] ?? '') === 'percent' ? '' : 'display:none' ?>">
                                        <label>Rate</label>
                                        <input type="number" name="fee_rate" step="0.0001" value="<?= (float) ($fe['rate'] ?? 0) ?>">
                                    </div>
                                    <div class="pp-f fee-mix" style="<?= ($fe['type'] ?? '') === 'bracket_or_percent' ? '' : 'display:none' ?>">
                                        <label>Per sq. yd up to</label>
                                        <input type="number" name="fee_upto_qty" value="<?= (int) ($fe['per_unit_upto']['qty'] ?? 3) ?>">
                                    </div>
                                    <div class="pp-f fee-mix" style="<?= ($fe['type'] ?? '') === 'bracket_or_percent' ? '' : 'display:none' ?>">
                                        <label>Per sq. yd (₹)</label>
                                        <input type="number" name="fee_per_unit" value="<?= (float) ($fe['per_unit_upto']['amount'] ?? 0) ?>">
                                    </div>
                                    <div class="pp-f fee-mix" style="<?= ($fe['type'] ?? '') === 'bracket_or_percent' ? '' : 'display:none' ?>">
                                        <label>Above that</label>
                                        <input type="number" name="fee_percent_above" step="0.0001" value="<?= (float) ($fe['percent_above'] ?? 0) ?>">
                                    </div>
                                </div>
                            </div>

                            <!-- ── Rules ─────────────────────────────────── -->
                            <div class="pp-sect pp-msect">
                                <h6><span class="pp-step">5</span> Rules</h6>
                                <div class="pp-grid">
                                    <div class="pp-f">
                                        <label>Smallest plot (sq. yd)</label>
                                        <input type="number" name="min_qty" value="<?= (int) ($el['min_qty'] ?? 1) ?>">
                                    </div>
                                    <div class="pp-f">
                                        <label>Largest plot (sq. yd)</label>
                                        <input type="number" name="max_qty" value="<?= $el['max_qty'] === null || !isset($el['max_qty']) ? '' : (int) $el['max_qty'] ?>">
                                        <div class="pp-sub">Blank means no limit</div>
                                    </div>
                                    <div class="pp-f">
                                        <label>Discounts apply to</label>
                                        <select name="discount_rule">
                                            <option value="on_balance" <?= ($t['discount_rule'] ?? '') === 'on_balance' ? 'selected' : '' ?>>The balance</option>
                                            <option value="on_today"   <?= ($t['discount_rule'] ?? '') === 'on_today' ? 'selected' : '' ?>>Today's payment</option>
                                        </select>
                                        <div class="pp-sub">A credit note always comes off today</div>
                                    </div>
                                    <div class="pp-f">
                                        <label>ROI multiplier</label>
                                        <input type="number" name="roi_multiplier" step="0.0001"
                                               value="<?= $t['roi_multiplier'] === null || !isset($t['roi_multiplier']) ? '' : (float) $t['roi_multiplier'] ?>">
                                        <div class="pp-sub">Blank if Discount codes do not apply</div>
                                    </div>
                                </div>
                            </div>

                            </div>
                            <?= $dialogFoot ?>
                        </dialog>

                        <?php if (!empty($history[$plan['code']])): ?>
                            <div class="pp-hist">
                                <strong>Earlier versions:</strong>
                                <?php foreach ($history[$plan['code']] as $h): ?>
                                    <code>v<?= (int) $h['version'] ?></code>
                                <?php endforeach; ?>
                                — kept because purchases were made under them.
                            </div>
                        <?php endif; ?>
                    </form>
                    <?php endforeach; ?>
                    </div><!-- /pp-plan-grid -->

                    <?= view('layouts/settingsfoot') ?>

                </div>
            </div> <!-- content -->
            <?= view('layouts/footer.php') ?>
        </div>
    </div>
    <!-- END wrapper -->

    <?= view('layouts/offcanvas'); ?>

    <!-- vendor.min.js and app.js drive the side menu. Without them the page
         renders but every left-menu link stops responding. -->
    <script src="<?= site_url('assets/js/vendor.min.js') ?>"></script>
    <script src="<?= site_url('assets/js/app.js?v=20261026') ?>"></script>

<script>
// Show only the fields that belong to the chosen shape.
function ppSync(form) {
    const show = (sel, on) => form.querySelectorAll(sel).forEach(el => el.style.display = on ? '' : 'none');
    const dp = form.querySelector('.dp-type').value;
    show('.dp-fixed',   dp === 'fixed');
    show('.dp-choice',  dp === 'member_choice');
    show('.dp-setting', dp === 'setting');
    show('.dp-bracket', dp === 'bracket');

    const inst = form.querySelector('.inst-type').value;
    show('.inst-series',   inst === 'series');
    show('.inst-explicit', inst === 'explicit');

    show('.int-rate', form.querySelector('.int-type').value === 'flat_annual');

    const fee = form.querySelector('.fee-type').value;
    show('.fee-flat', fee === 'flat');
    show('.fee-pct',  fee === 'percent');
    show('.fee-mix',  fee === 'bracket_or_percent');
}

const money = n => '₹' + Number(n || 0).toLocaleString('en-IN', {maximumFractionDigits: 2});

// CodeIgniter rotates the CSRF hash on every POST it accepts (regenerate =
// true), and every form on this page -- render-mode, add-a-plan, each plan's
// save -- shares that one token. 'Price it' fires its own POST; without
// copying the rotated hash back into every hidden field here, that request
// (or the very next one) carries a dead token and fails with "The action you
// requested is not allowed", including on Save. Mirrors purchase.php's
// refreshCsrf/refreshCsrfFromServer.
function refreshCsrf(result) {
    if (!result?.csrf) return;
    document.querySelectorAll(`input[name="${result.csrf.csrf_token_name}"]`)
        .forEach(el => { el.value = result.csrf.csrf_hash; });
}

async function refreshCsrfFromServer() {
    try {
        const r = await fetch('<?= site_url('payments/csrf-token') ?>', {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
            cache: 'no-store',
        });
        refreshCsrf(await r.json());
    } catch { /* nothing more to try; the next real submit will surface it */ }
}

// Price the plan as it stands in the form. The same check gates saving, so
// what is shown here is what decides whether the plan can be saved.
function ppPreview(form) {
    const box = form.querySelector('.preview-box');
    if (!box) return;   // the Add a plan popup has no preview
    const fd  = new FormData(form);
    fd.append('sample_qty',   form.querySelector('.sample-qty').value);
    fd.append('sample_gross', form.querySelector('.sample-gross').value);

    box.innerHTML = '<em style="color:#8a93a0;">Pricing…</em>';

    fetch('<?= site_url('settings/paymentplans/preview') ?>', { method: 'POST', body: fd, credentials: 'same-origin' })
        .then(r => r.json())
        .then(res => {
            refreshCsrf(res);
            if (!res.ok) {
                box.innerHTML = '<div class="pp-warn"><strong>Cannot be saved.</strong> ' + res.error + '</div>';
                return;
            }
            const q = res.quote;
            let rows = ''
              + '<tr><td>Paid today</td><td>'      + money(q.payable_today) + '</td></tr>'
              + '<tr><td>Balance</td><td>'         + money(q.balance)       + '</td></tr>';
            if (q.interest)  rows += '<tr><td>Interest</td><td>'   + money(q.interest)  + '</td></tr>';
            if (q.admin_fee) rows += '<tr><td>Admin fee</td><td>'  + money(q.admin_fee) + '</td></tr>';
            rows += '<tr><td><strong>Total still owed</strong></td><td>' + money(q.total_balance) + '</td></tr>';
            rows += '<tr><td>TDS (paid separately)</td><td>' + money(q.tds_amount) + '</td></tr>';

            let sched = '';
            if (q.instalments && q.instalments.length) {
                sched = '<div style="margin-top:10px;font-size:.74rem;color:#5a6472;">'
                      + q.instalments.length + ' instalment(s): '
                      + q.instalments.slice(0, 3).map(i => i.due_date + ' — ' + money(i.amount)).join(' · ')
                      + (q.instalments.length > 3 ? ' · …' : '')
                      + '</div>';
            }

            box.innerHTML = '<table>' + rows + '</table>' + sched
                + (res.problem ? '<div class="pp-warn"><strong>Cannot be saved.</strong> ' + res.problem + '</div>' : '');

            const hint = form.querySelector('.save-hint');
            if (hint) hint.textContent = res.problem ? '' : 'Priced — safe to save.';
        })
        .catch(() => {
            box.innerHTML = '<div class="pp-warn">Could not reach the server to price this.</div>';
            // Most likely cause is a dead CSRF token (a redirect came back
            // instead of JSON), so fetch a live one rather than leaving every
            // later action on this page broken too.
            refreshCsrfFromServer();
        });
}

document.querySelectorAll('form[data-plan]').forEach(form => {
    ppSync(form);
    // Debounced: editing a bracket table fires 'change' once per field as the
    // admin tabs through it, and each preview POST rotates the CSRF token.
    // Firing them back-to-back raced an in-flight rotation against the next
    // request's already-sent (now stale) token. Collapsing a burst into one
    // call, after input settles, removes the race instead of just recovering
    // from it after the fact.
    let ppTimer = null;
    const ppPreviewDebounced = () => { clearTimeout(ppTimer); ppTimer = setTimeout(() => ppPreview(form), 350); };
    form.addEventListener('change', e => {
        if (e.target.matches('.dp-type, .inst-type, .int-type, .fee-type')) ppSync(form);
        ppPreviewDebounced();
    });
    const pv = form.querySelector('.btn-preview');
    if (pv) pv.addEventListener('click', () => { clearTimeout(ppTimer); ppPreview(form); });
});

// Disable / Delete ask in a popup first; "Yes" submits the card's form to that button's action.
(function () {
    const pop = document.createElement('div');
    pop.className = 'ppc-back';
    pop.setAttribute('role', 'dialog');
    pop.setAttribute('aria-modal', 'true');
    pop.setAttribute('aria-labelledby', 'ppcTitle');
    pop.innerHTML = '<div class="ppc-box"><div class="ppc-icon"></div><h5 id="ppcTitle"></h5><p></p>'
        + '<div class="ppc-actions"><button type="button" class="btn btn-light" data-ppc="no">Cancel</button>'
        + '<button type="button" class="btn" data-ppc="yes"></button></div></div>';
    document.body.appendChild(pop);
    let pending = null;
    const close = () => { pop.classList.remove('open'); if (pending) pending.focus(); pending = null; };
    document.addEventListener('click', e => {
        const btn = e.target.closest('[data-pp-confirm]');
        if (!btn || btn.dataset.ppConfirmed) return;
        e.preventDefault();
        pending = btn;
        const del = btn.dataset.ppConfirm === 'delete';
        const icon = pop.querySelector('.ppc-icon');
        icon.className = 'ppc-icon ' + (del ? 'delete' : 'disable');
        // inline SVG: an icon-font <i> added after load is not always picked up on this page
        icon.innerHTML = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
            + (del ? '<polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>'
                   : '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>')
            + '</svg>';
        pop.querySelector('h5').textContent = btn.dataset.ppTitle || '';
        pop.querySelector('p').textContent = btn.dataset.ppText || '';
        const yes = pop.querySelector('[data-ppc="yes"]');
        yes.className = 'btn ' + (del ? 'btn-danger' : 'btn-dark');
        yes.textContent = del ? 'Yes, delete' : 'Yes, disable';
        pop.classList.add('open');
        pop.querySelector('[data-ppc="no"]').focus();
    });
    pop.addEventListener('click', e => {
        const act = e.target.closest('[data-ppc]')?.dataset.ppc;
        if (e.target === pop || act === 'no') return close();
        if (act !== 'yes' || !pending) return;
        const btn = pending;
        btn.dataset.ppConfirmed = '1';   // let this click through
        pop.classList.remove('open');
        btn.click();                     // submits with the button's formaction
    });
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && pop.classList.contains('open')) close(); });
})();

// "Add a plan" opens in a popup — the form is long, and most visits are to change a plan that already exists.
(function () {
    const openBtn = document.getElementById('pp-new-open');
    const modal   = document.getElementById('pp-new-modal');
    if (!openBtn || !modal) return;
    document.body.appendChild(modal);   // out of the content column, so it covers the side menu and top bar too
    const close = () => { modal.hidden = true; document.body.style.overflow = ''; openBtn.focus(); };
    openBtn.addEventListener('click', function () {
        modal.hidden = false;
        document.body.style.overflow = 'hidden';
        modal.querySelector('select, input:not([type=hidden])')?.focus();
    });
    modal.addEventListener('click', e => { if (e.target === modal || e.target.closest('[data-pp-close]')) close(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && !modal.hidden) close(); });
    // The code box is only for a new plan; an added-back plan keeps its own code.
    const type = document.getElementById('pp-new-type');
    const code = document.getElementById('pp-new-code');
    if (type && code) type.addEventListener('change', () => { code.style.display = type.value === 'custom' ? '' : 'none'; });
})();

// More settings: the card's popup. Close with ×, Close, Esc (native) or a click on the dimmed backdrop.
document.addEventListener('click', function (e) {
    const open = e.target.closest('.pp-open-more');
    if (open) { open.closest('form').querySelector('dialog.pp-dialog')?.showModal(); return; }
    const named = e.target.closest('[data-open-dialog]');   // "View detailed plan": the Staged / Milestone stages
    if (named) { document.getElementById(named.dataset.openDialog)?.showModal(); return; }
    const dlg = e.target.closest('dialog.pp-dialog');
    if (dlg && (e.target === dlg || e.target.closest('[data-dlg-close]'))) dlg.close();
});

// Stage tables (house Milestone, plot Staged Plan, a plan paid "In stages"): add / remove rows, live total (must be 100%).
document.querySelectorAll('.pp-stage-form, .pp-inst-stages').forEach(function (form) {
    const body = form.querySelector('.pp-stage-table tbody');
    if (!body) return;
    const total = () => {
        const t = Array.from(body.querySelectorAll('.pp-stage-pct')).reduce((a, i) => a + (parseFloat(i.value) || 0), 0);
        const el = form.querySelector('.pp-stage-total');
        el.textContent = Math.round(t * 100) / 100;
        el.style.color = Math.abs(t - 100) < 0.001 ? '#15803d' : '#b91c1c';
    };
    form.querySelector('.pp-stage-add').addEventListener('click', function () {
        const row = body.rows[body.rows.length - 1].cloneNode(true);
        row.querySelectorAll('input').forEach(i => { i.value = (i.name === 'stage_days[]' || i.name === 'inst_offset[]') ? '0' : ''; });
        body.appendChild(row);
        total();
    });
    body.addEventListener('click', function (e) {
        if (!e.target.closest('.pp-stage-del') || body.rows.length <= 1) return;
        e.target.closest('tr').remove();
        total();
    });
    body.addEventListener('input', total);
    // plot Staged Plan: the stages show while "Offer this plan" is on
    const on = form.querySelector('.pp-staged-on');
    if (on) on.addEventListener('change', function () {
        form.querySelectorAll('.pp-stage-body, .pp-stage-add, .pp-stage-sum').forEach(el => { el.hidden = !on.checked; });
    });
    total();
});

// Drag a stage row by its handle (⠿) to change the order; rows are saved in the order shown. Pointer events, so it
// works with a mouse and on touch screens.
document.addEventListener('pointerdown', function (e) {
    const handle = e.target.closest('.pp-drag');
    if (!handle || e.button > 0) return;
    const row = handle.closest('tr'), body = row.parentNode;
    e.preventDefault();
    row.classList.add('pp-dragging');
    const move = ev => {
        const over = document.elementFromPoint(ev.clientX, ev.clientY)?.closest('tr');
        if (!over || over === row || over.parentNode !== body) return;
        const r = over.getBoundingClientRect();
        body.insertBefore(row, ev.clientY < r.top + r.height / 2 ? over : over.nextSibling);
    };
    const up = () => {
        row.classList.remove('pp-dragging');
        document.removeEventListener('pointermove', move);
        document.removeEventListener('pointerup', up);
        document.removeEventListener('pointercancel', up);
    };
    document.addEventListener('pointermove', move);
    document.addEventListener('pointerup', up);
    document.addEventListener('pointercancel', up);
});
</script>

</body>
</html>
