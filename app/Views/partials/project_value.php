<?php
/**
 * "Approx. project value" popup, shared by Inventory (plots/list) and Projects (projects/list).
 *
 * Any element with data-project-value="<project id>" (and optional data-project-name) opens it. The figures come
 * from projects/value/<id> (ProjectController::value → ProjectPlotModel::valueForProject), read live: once when
 * the popup opens, then every 15 seconds while it stays open. A native <dialog>, so it sits above the page.
 */
if (defined('PROJECT_VALUE_DIALOG')) { return; }
define('PROJECT_VALUE_DIALOG', true);
?>
<style>
.pv-btn { display:inline-flex; align-items:center; gap:6px; border:1px solid #f6c3b5; background:linear-gradient(135deg,#fff4ef,#fff);
          color:#c2410c; font-weight:700; font-size:.8rem; border-radius:10px; padding:7px 12px; cursor:pointer; }
@media (hover:hover) { .pv-btn:hover { background:#f45d3d; border-color:#f45d3d; color:#fff; } }
dialog.pv-dialog { padding:0; border:0; border-radius:18px; width:min(520px, 94vw); box-shadow:0 24px 60px rgba(0,0,0,.25); }
dialog.pv-dialog::backdrop { background:rgba(17,24,39,.5); backdrop-filter:blur(3px); }
.pv-head { padding:18px 20px 14px; background:linear-gradient(135deg,#1f2937,#111827); color:#fff; position:relative; }
.pv-head small { color:#cbd5e1; font-size:.72rem; text-transform:uppercase; letter-spacing:.5px; font-weight:700; }
.pv-total { font-size:1.9rem; font-weight:800; letter-spacing:-.02em; margin-top:2px; }
.pv-total-sub { font-size:.74rem; color:#cbd5e1; }
.pv-x { position:absolute; top:12px; right:12px; width:32px; height:32px; border-radius:50%; border:0; background:rgba(255,255,255,.12);
        color:#fff; font-size:1.2rem; line-height:1; }
.pv-live { display:inline-flex; align-items:center; gap:5px; font-size:.68rem; color:#a7f3d0; margin-top:6px; }
.pv-live::before { content:''; width:7px; height:7px; border-radius:50%; background:#34d399; box-shadow:0 0 0 3px rgba(52,211,153,.25); }
.pv-body { padding:14px 20px 18px; }
.pv-row { display:grid; grid-template-columns:110px 1fr auto; align-items:center; gap:10px; padding:9px 0; border-bottom:1px dashed #eceff3; }
.pv-row:last-child { border-bottom:0; }
.pv-name { font-weight:700; font-size:.84rem; display:flex; align-items:center; gap:7px; }
.pv-dot { width:9px; height:9px; border-radius:50%; flex:0 0 auto; }
.pv-meta { font-size:.7rem; color:#6b7280; }
.pv-bar { height:6px; border-radius:6px; background:#f1f3f5; overflow:hidden; margin-top:4px; }
.pv-bar > span { display:block; height:100%; border-radius:6px; }
.pv-val { font-weight:800; font-size:.92rem; text-align:right; white-space:nowrap; }
.pv-received { margin-top:12px; display:flex; justify-content:space-between; align-items:center; background:#ecfdf5; border:1px solid #bbf7d0;
               color:#166534; border-radius:10px; padding:9px 12px; font-size:.8rem; font-weight:600; }
.pv-note { margin-top:10px; font-size:.7rem; color:#8a93a0; line-height:1.5; }
</style>

<dialog class="pv-dialog" id="pvDialog" aria-labelledby="pvTitle">
    <div class="pv-head">
        <small id="pvTitle">Approx. project value</small>
        <div class="pv-total" id="pvTotal">—</div>
        <div class="pv-total-sub" id="pvTotalSub"></div>
        <div class="pv-live" id="pvLive">Live</div>
        <button type="button" class="pv-x" data-pv-close aria-label="Close">&times;</button>
    </div>
    <div class="pv-body">
        <div id="pvRows"></div>
        <div class="pv-received"><span>Received so far</span><span id="pvReceived">—</span></div>
        <div class="pv-note" id="pvNote"></div>
    </div>
</dialog>

<script>
(function () {
    const dlg = document.getElementById('pvDialog');
    if (!dlg) return;
    const BASE = <?= json_encode(rtrim(site_url('projects/value'), '/') . '/') ?>;
    const PARTS = [
        ['available', 'Available', '#10b981'],
        ['held',      'On hold',   '#f59e0b'],
        ['booked',    'Booked',    '#334155'],
        ['sold',      'Sold',      '#ef4444'],
    ];
    const inr = n => '₹' + Math.round(n || 0).toLocaleString('en-IN');
    const short = n => n >= 1e7 ? '₹' + (n / 1e7).toFixed(2) + ' Cr' : n >= 1e5 ? '₹' + (n / 1e5).toFixed(2) + ' L' : inr(n);
    const area = n => Number(n || 0).toLocaleString('en-IN', { maximumFractionDigits: 2 });
    let timer = null, current = 0;

    function render(d) {
        const total = d.total.value || 0;
        document.getElementById('pvTotal').textContent = short(total);
        document.getElementById('pvTotal').title = inr(total);
        document.getElementById('pvTotalSub').textContent = d.total.plots.toLocaleString('en-IN') + ' plots · ' + area(d.total.area) + ' sq. yd · approx. inventory value';
        document.getElementById('pvRows').innerHTML = PARTS.map(([k, label, colour]) => {
            const p = d[k] || { plots: 0, area: 0, value: 0 };
            const pct = total > 0 ? Math.max(0, Math.min(100, p.value / total * 100)) : 0;
            return '<div class="pv-row"><div class="pv-name"><span class="pv-dot" style="background:' + colour + '"></span>' + label + '</div>'
                + '<div><div class="pv-meta">' + p.plots.toLocaleString('en-IN') + ' plots · ' + area(p.area) + ' sq. yd · ' + pct.toFixed(1) + '%</div>'
                + '<div class="pv-bar"><span style="width:' + pct + '%;background:' + colour + '"></span></div></div>'
                + '<div class="pv-val" title="' + inr(p.value) + '">' + short(p.value) + '</div></div>';
        }).join('');
        document.getElementById('pvReceived').textContent = inr(d.received);
        const est = (d.booked.estimated || 0) + (d.sold.estimated || 0);
        document.getElementById('pvNote').textContent = 'Available and on-hold plots at today\'s rate (₹' + Math.round(d.rate).toLocaleString('en-IN')
            + ' / sq. yd; shop plots at the shop rate). Booked and sold plots at what they were sold for'
            + (est > 0 ? '; ' + est + ' marked taken on the plot sheet without a sale in the app are at today\'s rate.' : '.');
        document.getElementById('pvLive').textContent = 'Live · updated ' + new Date().toLocaleTimeString('en-IN');
    }

    function load() {
        if (!current || !dlg.open) return;
        fetch(BASE + current, { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(r => r.ok ? r.json() : null)
            .then(d => { if (d && d.total) render(d); })
            .catch(() => {});
    }

    document.addEventListener('click', function (e) {
        const btn = e.target.closest('[data-project-value]');
        if (btn) {
            e.preventDefault();
            current = parseInt(btn.getAttribute('data-project-value'), 10) || 0;
            document.getElementById('pvTitle').textContent = 'Approx. project value' + (btn.dataset.projectName ? ' · ' + btn.dataset.projectName : '');
            document.getElementById('pvTotal').textContent = '…';
            document.getElementById('pvRows').innerHTML = '';
            dlg.showModal();
            load();
            clearInterval(timer);
            timer = setInterval(load, 15000);   // real-time while open
            return;
        }
        if (e.target === dlg || e.target.closest('[data-pv-close]')) dlg.close();
    });
    dlg.addEventListener('close', () => { clearInterval(timer); timer = null; });
})();
</script>
