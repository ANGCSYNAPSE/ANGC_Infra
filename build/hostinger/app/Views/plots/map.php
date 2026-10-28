<?php
/**
 * PLOT-MAP — interactive layout plan, seat-map style.
 *
 * Geometry is traced from the architect's PDF; each plot is drawn at its real
 * shape and position. Colours: available = grey, selected = green, sold = red,
 * held/booked = amber.
 *
 * @var array $project
 * @var array $map     project_maps row (viewBox + ft_per_unit)
 * @var array $plots   plotsForMap()
 * @var array $stats
 */
$projectId = (int) $project['id'];
$unit      = $project['project_size_unit'] ?? 'sq.yd';
$vb = sprintf('%s %s %s %s', $map['view_x'], $map['view_y'], $map['view_w'], $map['view_h']);

$provisional = 0;
foreach ($plots as $p) { if ((int) $p['size_is_provisional'] === 1) { $provisional++; } }
?>
<?= view('plots/_head', ['title' => $title ?? 'Layout Map']) ?>
<style>
    .map-wrap { position: relative; background: #fbfcfe; border-radius: var(--pp-radius); overflow: hidden; }
    .map-stage { width: 100%; height: min(76vh, 900px); cursor: grab; touch-action: none; display: block; }
    .map-stage.grabbing { cursor: grabbing; }
    .map-stage .basemap { opacity: .55; }

    .plot { stroke: #ffffff; stroke-width: .6; vector-effect: non-scaling-stroke; cursor: pointer; transition: fill .12s; }
    .plot.available { fill: #b6bfcc; }
    .plot.held      { fill: #e2b84d; }
    .plot.booked    { fill: #e2b84d; }
    .plot.sold      { fill: #e0453e; }
    .plot.selected  { fill: #1f9d55; }
    .plot.shop.available { fill: #cbd3de; }
    .plot:hover     { fill: #6b7a90; }
    .plot.sold:hover{ fill: #c0332d; }
    .plot.selected:hover { fill: #17864a; }
    .plot-label { font-family: 'DM Mono', monospace; fill: #1f2937; pointer-events: none;
                  text-anchor: middle; dominant-baseline: central; opacity: 0; transition: opacity .15s; }
    .plot-label.show { opacity: .85; }
    .plot-label.on-dark { fill: #ffffff; }

    .map-toolbar { position: absolute; top: 12px; left: 12px; display: flex; gap: 6px; flex-wrap: wrap; z-index: 5; }
    .map-toolbar button, .map-search input {
        background: #fff; border: 1.5px solid var(--pp-border); border-radius: var(--pp-radius-xs);
        padding: 7px 11px; font-size: .82rem; font-family: 'DM Sans', sans-serif; color: var(--pp-text-secondary);
        cursor: pointer; box-shadow: var(--pp-shadow-sm); }
    .map-toolbar button:hover { border-color: var(--pp-accent); color: var(--pp-accent); }
    .map-search { position: absolute; top: 12px; right: 12px; z-index: 5; display: flex; gap: 6px; }
    .map-search input { cursor: text; min-width: 190px; }

    .legend { display: flex; gap: 16px; flex-wrap: wrap; align-items: center; padding: 14px 20px;
              border-top: 1px solid var(--pp-border); background: #fafbfd; }
    .legend .k { display: flex; align-items: center; gap: 7px; font-size: .8rem; color: var(--pp-text-secondary); }
    .legend .sw { width: 15px; height: 15px; border-radius: 4px; border: 1px solid rgba(0,0,0,.12); }

    .plot-card { position: absolute; right: 12px; bottom: 12px; width: 260px; background: #fff;
        border: 1px solid var(--pp-border); border-radius: var(--pp-radius); box-shadow: var(--pp-shadow-lg);
        padding: 16px 18px; z-index: 6; display: none; }
    .plot-card.show { display: block; }
    .plot-card h4 { font-size: 1.05rem; font-weight: 700; margin: 0 0 2px; color: var(--pp-text-primary); }
    .plot-card .row { display: flex; justify-content: space-between; gap: 10px; font-size: .83rem;
                      padding: 5px 0; border-bottom: 1px dashed var(--pp-border); }
    .plot-card .row:last-of-type { border-bottom: none; }
    .plot-card .row span:first-child { color: var(--pp-text-muted); }
    .plot-card .row span:last-child { font-family: 'DM Mono', monospace; color: var(--pp-text-primary); }
    .plot-card .close { position: absolute; top: 10px; right: 12px; border: none; background: none;
                        font-size: 1.1rem; color: var(--pp-text-muted); cursor: pointer; }
    .prov-note { background: var(--pp-warning-bg); border: 1px solid #f0dba3; color: #6b4a0f;
                 border-radius: var(--pp-radius-sm); padding: 12px 14px; font-size: .82rem; line-height: 1.55; margin-bottom: 18px; }
</style>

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
                <div class="container-fluid">

                    <div class="pp-page-header">
                        <div class="pp-title-group">
                            <h1><?= esc($project['project_name']) ?> — Layout Map</h1>
                            <div class="pp-breadcrumb">
                                <a href="javascript:void(0);">ANGC Infra</a>
                                <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                                <a href="<?= base_url('projectplots') ?>">Plot Inventory</a>
                                <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                                <a href="<?= base_url('projectplots/inventory?project_id=' . $projectId) ?>">Inventory</a>
                                <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                                <span><?= esc($project['project_name']) ?></span>
                            </div>
                        </div>
                        <div class="pp-header-actions">
                            <a href="<?= base_url('projectplots/inventory?project_id=' . $projectId) ?>" class="pp-btn pp-btn-ghost">
                                <i class="bi bi-list-ul"></i> Inventory List
                            </a>
                        </div>
                    </div>

                    <?php if ($provisional > 0): ?>
                        <div class="prov-note">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i>
                            <strong>Sizes are provisional.</strong>
                            <?= number_format($provisional) ?> of <?= number_format(count($plots)) ?> units have an area
                            measured off the layout drawing (accurate to about &plusmn;0.2% against the drawing's own
                            dimensions) rather than taken from an official plot schedule. Import the schedule from
                            <a href="<?= base_url('projectplots/bulk?project_id=' . $projectId) ?>">Bulk Add / Import</a>
                            before selling — price is area &times; rate, so these must be confirmed.
                        </div>
                    <?php endif; ?>

                    <div class="pp-stat-grid">
                        <?php
                        $tiles = ['available' => ['Available', 'bi-unlock'], 'held' => ['Held', 'bi-hourglass-split'],
                                  'booked' => ['Booked', 'bi-bookmark-check'], 'sold' => ['Sold', 'bi-patch-check']];
                        foreach ($tiles as $k => [$label, $icon]):
                            $s = $stats['by_status'][$k] ?? ['plots' => 0, 'area' => 0]; ?>
                            <div class="pp-stat <?= $k ?>">
                                <div class="pp-stat-label"><i class="bi <?= $icon ?>"></i> <?= $label ?></div>
                                <div class="pp-stat-value"><?= number_format($s['plots']) ?></div>
                                <div class="pp-stat-sub"><?= number_format($s['area'], 2) ?> <?= esc($unit) ?></div>
                            </div>
                        <?php endforeach; ?>
                        <div class="pp-stat">
                            <div class="pp-stat-label"><i class="bi bi-map"></i> Total on Plan</div>
                            <div class="pp-stat-value"><?= number_format($stats['total_plots']) ?></div>
                            <div class="pp-stat-sub"><?= number_format($stats['total_area'], 2) ?> <?= esc($unit) ?></div>
                        </div>
                    </div>

                    <div class="pp-card">
                        <div class="pp-card-header">
                            <div class="pp-card-title">
                                <div class="pp-card-title-icon"><i class="bi bi-map-fill"></i></div>
                                <?= esc($project['project_name']) ?> — Layout Plan
                            </div>
                            <span class="pp-sub"><?= esc($map['source_note'] ?? '') ?></span>
                        </div>

                        <div class="map-wrap">
                            <div class="map-toolbar">
                                <button type="button" id="zin"  title="Zoom in"><i class="bi bi-zoom-in"></i></button>
                                <button type="button" id="zout" title="Zoom out"><i class="bi bi-zoom-out"></i></button>
                                <button type="button" id="zfit" title="Fit to screen"><i class="bi bi-arrows-fullscreen"></i> Fit</button>
                                <button type="button" id="tlabels" title="Toggle plot numbers"><i class="bi bi-123"></i> Numbers</button>
                            </div>
                            <div class="map-search">
                                <input type="text" id="findPlot" placeholder="Find plot no (e.g. 214 or 113-A)" autocomplete="off">
                            </div>

                            <svg class="map-stage" id="stage" viewBox="<?= esc($vb, 'attr') ?>" preserveAspectRatio="xMidYMid meet">
                                <g id="viewport">
                                    <image class="basemap" href="<?= base_url('projectplots/basemap/' . $projectId) ?>"
                                           x="<?= esc($map['view_x'], 'attr') ?>" y="<?= esc($map['view_y'], 'attr') ?>"
                                           width="<?= esc($map['view_w'], 'attr') ?>" height="<?= esc($map['view_h'], 'attr') ?>" />
                                    <g id="plots">
                                        <?php foreach ($plots as $p): ?>
                                            <polygon class="plot <?= esc($p['status'], 'attr') ?> <?= esc($p['plot_kind'], 'attr') ?>"
                                                     id="pl<?= (int) $p['id'] ?>"
                                                     points="<?= esc($p['map_poly'], 'attr') ?>"
                                                     data-no="<?= esc($p['plot_no'], 'attr') ?>"
                                                     data-status="<?= esc($p['status'], 'attr') ?>"
                                                     data-size="<?= esc($p['size_value'], 'attr') ?>"
                                                     data-kind="<?= esc($p['plot_kind'], 'attr') ?>"
                                                     data-facing="<?= esc((string) $p['facing'], 'attr') ?>"
                                                     data-corner="<?= (int) $p['is_corner'] ?>"
                                                     data-sides="<?= esc(json_encode(\App\Models\ProjectPlotModel::describeSides($p)), 'attr') ?>"><title><?= esc($p['plot_no']) ?> · <?= rtrim(rtrim(number_format((float) $p['size_value'], 2), '0'), '.') ?> <?= esc($unit) ?> · <?= esc(ucfirst($p['status'])) ?></title></polygon>
                                        <?php endforeach; ?>
                                    </g>
                                    <g id="labels">
                                        <?php foreach ($plots as $p): if ($p['map_label_x'] === null) { continue; } ?>
                                            <text class="plot-label" x="<?= esc($p['map_label_x'], 'attr') ?>"
                                                  y="<?= esc($p['map_label_y'], 'attr') ?>" font-size="9"><?= esc($p['plot_no']) ?></text>
                                        <?php endforeach; ?>
                                    </g>
                                </g>
                            </svg>

                            <div class="plot-card" id="pcard">
                                <button class="close" type="button" id="pclose">&times;</button>
                                <h4 id="pc_no">—</h4>
                                <div class="pp-sub mb-2" id="pc_kind">Plot</div>
                                <div class="row"><span>Area</span><span id="pc_size">—</span></div>
                                <div class="row"><span>Status</span><span id="pc_status">—</span></div>
                                <div class="row"><span>Facing</span><span id="pc_facing">—</span></div>
                                <div class="row"><span>Corner</span><span id="pc_corner">—</span></div>
                                <div id="pc_sides" style="margin-top:10px;"></div>
                                <a href="#" id="pc_edit" class="pp-btn pp-btn-ghost mt-3" style="width:100%; justify-content:center;">
                                    <i class="bi bi-pencil"></i> Open in inventory
                                </a>
                            </div>
                        </div>

                        <div class="legend">
                            <div class="k"><span class="sw" style="background:#b6bfcc"></span> Available</div>
                            <div class="k"><span class="sw" style="background:#1f9d55"></span> Selected</div>
                            <div class="k"><span class="sw" style="background:#e2b84d"></span> Held / Booked</div>
                            <div class="k"><span class="sw" style="background:#e0453e"></span> Sold</div>
                            <div class="k" style="margin-left:auto; color:var(--pp-text-muted)">
                                Scroll or pinch to zoom · drag to pan · click a plot for details
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <?= view('layouts/footer.php') ?>
        </div>
    </div>
    <?= view('layouts/offcanvas.php') ?>

    <script src="<?= site_url('assets/js/vendor.min.js') ?>"></script>
    <script src="<?= site_url('assets/js/app.js?v=20261026') ?>"></script>
    <script>
    "use strict";
    (function () {
        var stage = document.getElementById('stage');
        var vp    = document.getElementById('viewport');
        if (!stage || !vp) { return; }

        var VB   = { x: <?= (float) $map['view_x'] ?>, y: <?= (float) $map['view_y'] ?>,
                     w: <?= (float) $map['view_w'] ?>, h: <?= (float) $map['view_h'] ?> };
        var view = { x: VB.x, y: VB.y, w: VB.w, h: VB.h };

        function apply() {
            stage.setAttribute('viewBox', view.x + ' ' + view.y + ' ' + view.w + ' ' + view.h);
            // show plot numbers only when zoomed in enough to read them
            var zoom = VB.w / view.w;
            document.getElementById('labels').classList.toggle('zoomed', zoom > 3);
            if (labelsForced || zoom > 3) { showLabels(true); } else if (!labelsForced) { showLabels(false); }
        }
        var labelsForced = false;
        function showLabels(on) {
            var g = document.getElementById('labels');
            g.querySelectorAll('.plot-label').forEach(function (t) { t.classList.toggle('show', on); });
        }

        // ── zoom (wheel, buttons) ────────────────────────────────────────────
        function zoomAt(cx, cy, factor) {
            var nw = Math.min(VB.w, Math.max(VB.w / 60, view.w * factor));
            var nh = nw * (VB.h / VB.w);
            view.x = cx - (cx - view.x) * (nw / view.w);
            view.y = cy - (cy - view.y) * (nh / view.h);
            view.w = nw; view.h = nh;
            apply();
        }
        function svgPoint(evt) {
            var r = stage.getBoundingClientRect();
            return { x: view.x + (evt.clientX - r.left) / r.width  * view.w,
                     y: view.y + (evt.clientY - r.top)  / r.height * view.h };
        }
        stage.addEventListener('wheel', function (e) {
            e.preventDefault();
            var p = svgPoint(e);
            zoomAt(p.x, p.y, e.deltaY > 0 ? 1.18 : 1 / 1.18);
        }, { passive: false });

        document.getElementById('zin').onclick  = function () { zoomAt(view.x + view.w / 2, view.y + view.h / 2, 1 / 1.4); };
        document.getElementById('zout').onclick = function () { zoomAt(view.x + view.w / 2, view.y + view.h / 2, 1.4); };
        document.getElementById('zfit').onclick = function () { view = { x: VB.x, y: VB.y, w: VB.w, h: VB.h }; apply(); };
        document.getElementById('tlabels').onclick = function () {
            labelsForced = !labelsForced; showLabels(labelsForced || (VB.w / view.w) > 3);
        };

        // ── pan ─────────────────────────────────────────────────────────────
        // Pan. Pointer capture is deliberately deferred until the pointer has
        // MOVED: capturing on pointerdown re-targets the following `click` to the
        // <svg>, so it never reaches a polygon and nothing is selectable.
        var dragging = false, last = null, moved = 0, captured = false;
        var DRAG_SLOP = 4;

        stage.addEventListener('pointerdown', function (e) {
            dragging = true; moved = 0; captured = false;
            last = { x: e.clientX, y: e.clientY };
        });
        stage.addEventListener('pointermove', function (e) {
            if (!dragging) { return; }
            moved += Math.abs(e.clientX - last.x) + Math.abs(e.clientY - last.y);
            if (!captured) {
                if (moved < DRAG_SLOP) { last = { x: e.clientX, y: e.clientY }; return; }
                try { stage.setPointerCapture(e.pointerId); } catch (err) { /* not fatal */ }
                captured = true;
                stage.classList.add('grabbing');
            }
            var r = stage.getBoundingClientRect();
            var dx = (e.clientX - last.x) / r.width  * view.w;
            var dy = (e.clientY - last.y) / r.height * view.h;
            view.x -= dx; view.y -= dy; last = { x: e.clientX, y: e.clientY };
            apply();
        });
        function endDrag(e) {
            if (captured) {
                try { stage.releasePointerCapture(e.pointerId); } catch (err) { /* ignore */ }
            }
            dragging = false; captured = false; stage.classList.remove('grabbing');
        }
        stage.addEventListener('pointerup', endDrag);
        stage.addEventListener('pointercancel', endDrag);

        // ── selection + details ─────────────────────────────────────────────
        var card = document.getElementById('pcard');
        var selected = null;
        var UNIT = <?= json_encode($unit) ?>;

        function fmt(n) { return (Math.round(parseFloat(n) * 100) / 100).toLocaleString('en-IN'); }

        function select(el) {
            if (selected && selected !== el) { selected.classList.remove('selected'); }
            // Sold/held plots are not selectable — they're shown for context only.
            if (el.dataset.status !== 'available') {
                selected = null;
            } else {
                el.classList.add('selected');
                selected = el;
            }
            document.getElementById('pc_no').textContent     = el.dataset.no;
            document.getElementById('pc_kind').textContent   = el.dataset.kind === 'shop' ? 'Shop unit' : 'Residential plot';
            document.getElementById('pc_size').textContent   = fmt(el.dataset.size) + ' ' + UNIT;
            document.getElementById('pc_status').textContent = el.dataset.status.charAt(0).toUpperCase() + el.dataset.status.slice(1);
            document.getElementById('pc_facing').textContent = el.dataset.facing || '—';
            document.getElementById('pc_corner').textContent = el.dataset.corner === '1' ? 'Yes' : 'No';

            // What each side abuts, when it has been described.
            var sides = {};
            try { sides = JSON.parse(el.dataset.sides || '{}'); } catch (e) { sides = {}; }
            var names = { front: 'Front', rear: 'Rear', left: 'Left', right: 'Right' };
            var html = '';
            Object.keys(names).forEach(function (k) {
                if (!sides[k]) { return; }
                html += '<div class="row"><span>' + names[k] + '</span><span>' + sides[k] + '</span></div>';
            });
            document.getElementById('pc_sides').innerHTML = html
                ? '<div class="pp-sub" style="margin-bottom:4px;">Sides &amp; frontage</div>' + html
                : '';
            document.getElementById('pc_edit').href = '<?= base_url('projectplots/edit/') ?>' + el.id.replace('pl', '');
            card.classList.add('show');
        }

        document.getElementById('plots').addEventListener('click', function (e) {
            if (moved > 6) { return; }                 // it was a drag, not a click
            var el = e.target.closest('.plot');
            if (el) { select(el); }
        });
        document.getElementById('pclose').onclick = function () {
            card.classList.remove('show');
            if (selected) { selected.classList.remove('selected'); selected = null; }
        };

        // ── find a plot by number ───────────────────────────────────────────
        document.getElementById('findPlot').addEventListener('keydown', function (e) {
            if (e.key !== 'Enter') { return; }
            var q = this.value.trim().toUpperCase();
            if (!q) { return; }
            var el = Array.prototype.find.call(
                document.querySelectorAll('.plot'),
                function (n) { return n.dataset.no.toUpperCase() === q; });
            if (!el) { this.style.borderColor = '#dd5c7a'; return; }
            this.style.borderColor = '';
            var bb = el.getBBox();
            view.w = Math.max(VB.w / 40, bb.width * 14);
            view.h = view.w * (VB.h / VB.w);
            view.x = bb.x + bb.width / 2 - view.w / 2;
            view.y = bb.y + bb.height / 2 - view.h / 2;
            apply();
            select(el);
        });

        apply();
    })();
    </script>

<?= view('partials/confirm_dialog') ?>
</body>
</html>
