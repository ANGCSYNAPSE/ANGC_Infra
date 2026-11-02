<?php
/**
 * Admin > Projects > View details: one plot / house project at a glance — its price, stock (the plot sheet's
 * remarks count as sold / booked, as on Plot Inventory), price list, payment plans, location and pictures.
 *
 * @var array $project
 * @var array $details  stats, blocks, slabs, houseTypes, plans (ProjectController::getPropertyCost)
 */
$details = $details ?? [];
$stats   = $details['stats'] ?? ['by_status' => [], 'total_plots' => 0, 'total_area' => 0];
$by      = static fn (string $s, string $k = 'plots') => $stats['by_status'][$s][$k] ?? 0;
$inr     = static fn ($n) => '₹' . number_format((float) $n);
$sq      = static fn ($n) => rtrim(rtrim(number_format((float) $n, 2), '0'), '.');
$offered = (float) ($project['unit_base_price'] ?? 0);
$bsp     = (float) ($project['list_unit_price'] ?? 0);
$disc    = (float) ($project['launch_discount_per_unit'] ?? 0);
$types   = array_filter(explode(',', (string) ($project['property_types'] ?? '')));
$status  = strtolower((string) ($project['status'] ?? 'active'));
$desc    = trim((string) ($project['description'] ?? ''));
$imgs    = is_string($project['project_images'] ?? null) ? (json_decode($project['project_images'], true) ?: []) : ($project['project_images'] ?? []);
$soldPct = $stats['total_plots'] > 0 ? round(($by('sold') + $by('booked')) / $stats['total_plots'] * 100) : 0;
?>
<style>
    .pv-card { background: #fff; border: 1px solid #eceef2; border-radius: 16px; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .pv-head { padding: 20px 24px; }
    .pv-chip { display: inline-flex; align-items: center; font-size: .72rem; font-weight: 600; padding: 3px 10px; border-radius: 999px; background: #f1f5f9; color: #475569; }
    .pv-chip.ok { background: #dcfce7; color: #166534; } .pv-chip.off { background: #fee2e2; color: #991b1b; }
    .pv-stat { padding: 18px 20px; height: 100%; }
    .pv-stat .lbl { font-size: .72rem; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; color: #64748b; }
    .pv-stat .val { font-size: 1.45rem; font-weight: 700; color: #0f172a; margin-top: 4px; line-height: 1.2; }
    .pv-stat .sub { font-size: .78rem; color: #64748b; margin-top: 2px; }
    .pv-title { font-size: .95rem; font-weight: 700; color: #0f172a; margin: 0; }
    .pv-sec { padding: 18px 22px; }
    .pv-sec + .pv-sec { border-top: 1px solid #f1f3f6; }
    .pv-table { width: 100%; font-size: .86rem; }
    .pv-table th { font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: #64748b; padding: 8px 10px; border-bottom: 1px solid #eceef2; white-space: nowrap; }
    .pv-table td { padding: 9px 10px; border-bottom: 1px solid #f4f5f7; color: #1e293b; }
    .pv-table tr:last-child td { border-bottom: 0; }
    .pv-kv { display: flex; justify-content: space-between; gap: 12px; padding: 7px 0; font-size: .88rem; color: #475569; }
    .pv-kv strong { color: #0f172a; text-align: right; }
    .pv-bar { height: 8px; border-radius: 999px; background: #eef2f6; overflow: hidden; display: flex; }
    .pv-bar i { display: block; height: 100%; }
    .pv-gallery { display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 10px; }
    .pv-gallery img { width: 100%; aspect-ratio: 4 / 3; object-fit: cover; border-radius: 10px; border: 1px solid #eceef2; }
    .pv-pages .page-link { min-width: 32px; text-align: center; border-radius: 8px !important; margin: 0 2px; color: #374151; }
    .pv-pages .page-item.active .page-link { background: #f45d3d; border-color: #f45d3d; color: #fff; }
    .pv-map iframe { width: 100% !important; height: 220px !important; border: 0; display: block; }
</style>

<!-- Header -->
<div class="pv-card pv-head d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4 mt-3">
    <div>
        <h3 class="fw-bold text-dark mb-1"><?= esc($project['project_name']) ?></h3>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="text-muted small"><i class="uil uil-location-pin-alt text-primary"></i> <?= esc(trim(($project['city'] ?? '') . ', ' . ($project['state'] ?? ''), ', ')) ?: 'Location not set' ?></span>
            <span class="pv-chip <?= $status === 'active' ? 'ok' : 'off' ?>"><?= esc(explode(' — ', \App\Models\ProjectModel::STATUSES[$status] ?? ucfirst($status))[0]) ?></span>
            <?php foreach ($types as $t): ?><span class="pv-chip"><?= esc(\App\Models\ProjectModel::PROPERTY_TYPES[$t] ?? $t) ?></span><?php endforeach; ?>
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= site_url('projectplots/inventory?project_id=' . (int) $project['id']) ?>" class="btn btn-light border rounded-pill px-3"><i class="uil uil-th me-1"></i> Inventory</a>
        <a href="<?= site_url('projects/update/' . (int) $project['id']) ?>" class="btn btn-warning rounded-pill px-4 fw-bold"><i class="uil uil-edit me-1"></i> Edit Project</a>
        <a href="<?= site_url('projects/list') ?>" class="btn btn-light border rounded-pill px-4">Back</a>
    </div>
</div>

<!-- Key numbers -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3"><div class="pv-card pv-stat">
        <div class="lbl">Offered price</div>
        <div class="val"><?= $inr($offered) ?><small class="fs-6 text-muted fw-normal"> / sq. yd</small></div>
        <div class="sub"><?= $bsp > 0 ? 'BSP <s>' . $inr($bsp) . '</s> · Inaugural discount ' . $inr($disc) : 'Base price per sq. yd' ?></div>
    </div></div>
    <div class="col-sm-6 col-xl-3"><div class="pv-card pv-stat">
        <div class="lbl">Total layout</div>
        <div class="val"><?= $sq($stats['total_area']) ?><small class="fs-6 text-muted fw-normal"> sq. yd</small></div>
        <div class="sub"><?= number_format($stats['total_plots']) ?> plots / houses</div>
    </div></div>
    <div class="col-sm-6 col-xl-3"><div class="pv-card pv-stat">
        <div class="lbl">Available</div>
        <div class="val text-success"><?= number_format($by('available')) ?></div>
        <div class="sub"><?= $sq($by('available', 'area')) ?> sq. yd<?= $by('held') ? ' · ' . $by('held') . ' on hold' : '' ?></div>
    </div></div>
    <div class="col-sm-6 col-xl-3"><div class="pv-card pv-stat">
        <div class="lbl">Sold / Booked</div>
        <div class="val"><?= number_format($by('sold')) ?> <span class="text-muted fw-normal">/</span> <?= number_format($by('booked')) ?></div>
        <div class="sub"><?= $soldPct ?>% of plots taken</div>
    </div></div>
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <?php if ($desc !== ''): ?>
        <div class="pv-card mb-4"><div class="pv-sec">
            <h6 class="pv-title mb-2">About the project</h6>
            <div class="text-secondary lh-lg"><?= $desc !== strip_tags($desc) ? $desc : nl2br(esc($desc)) ?></div>
        </div></div>
        <?php endif; ?>

        <!-- Stock by block -->
        <div class="pv-card mb-4">
            <div class="pv-sec d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h6 class="pv-title">Inventory by block</h6>
                <?php if ($stats['total_plots'] > 0): $tp = $stats['total_plots']; ?>
                <div class="d-flex align-items-center gap-2 small text-muted" style="min-width:220px;">
                    <div class="pv-bar flex-grow-1" title="Available / held / booked / sold">
                        <i style="width:<?= $by('available') / $tp * 100 ?>%;background:#22c55e"></i><i style="width:<?= $by('held') / $tp * 100 ?>%;background:#facc15"></i>
                        <i style="width:<?= $by('booked') / $tp * 100 ?>%;background:#60a5fa"></i><i style="width:<?= $by('sold') / $tp * 100 ?>%;background:#f87171"></i>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <div class="pv-sec pt-0">
                <?php if (empty($details['blocks'])): ?>
                    <p class="text-muted small mb-0">No plots yet. Add them on Edit Project &rsaquo; Inventory.</p>
                <?php else: ?>
                <div class="table-responsive"><table class="pv-table" id="pvBlocks">
                    <thead><tr><th>Block</th><th class="text-end">Plots</th><th class="text-end">Area (sq. yd)</th><th class="text-end">Available</th><th class="text-end">Booked</th><th class="text-end">Sold</th></tr></thead>
                    <tbody>
                    <?php foreach ($details['blocks'] as $b): ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($b['block']) ?></td>
                            <td class="text-end"><?= (int) $b['plots'] ?></td>
                            <td class="text-end"><?= $sq($b['area']) ?></td>
                            <td class="text-end text-success fw-semibold"><?= (int) $b['available'] ?></td>
                            <td class="text-end"><?= (int) $b['booked'] ?></td>
                            <td class="text-end"><?= (int) $b['sold'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table></div>
                <div class="d-flex align-items-center justify-content-between gap-2 mt-3" id="pvBlocksPager" hidden>
                    <span class="small text-muted" id="pvBlocksInfo"></span>
                    <nav aria-label="Pages of the block list"><ul class="pagination pagination-sm mb-0 pv-pages"></ul></nav>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Price list -->
        <div class="pv-card mb-4">
            <div class="pv-sec"><h6 class="pv-title">Price list</h6></div>
            <div class="pv-sec pt-0">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="pv-kv"><span>Basic selling price (BSP)</span><strong><?= $bsp > 0 ? $inr($bsp) : '—' ?></strong></div>
                        <div class="pv-kv"><span>Inaugural discount</span><strong><?= $disc > 0 ? '− ' . $inr($disc) : '—' ?></strong></div>
                        <div class="pv-kv border-top mt-1 pt-2"><span>Offered price / sq. yd</span><strong><?= $inr($offered) ?></strong></div>
                    </div>
                    <div class="col-md-6">
                        <div class="pv-kv"><span>EDC / sq. yd</span><strong><?= $inr($project['edc_per_sqyd'] ?? 0) ?></strong></div>
                        <div class="pv-kv"><span>Maintenance</span><strong><?= $inr($project['maintenance_amount'] ?? 0) ?><?= (float) ($project['maintenance_per_sqyd'] ?? 0) > 0 ? ' + ' . $inr($project['maintenance_per_sqyd']) . ' / sq. yd' : '' ?><?= !empty($project['maintenance_label']) ? ' · ' . esc($project['maintenance_label']) . ' yr' : '' ?></strong></div>
                        <div class="pv-kv"><span>PLC single / double / triple</span><strong><?= $sq($project['plc_single_percent'] ?? 0) ?>% / <?= $sq($project['plc_double_percent'] ?? 0) ?>% / <?= $sq($project['plc_triple_percent'] ?? 0) ?>%</strong></div>

                    </div>
                </div>
            </div>
            <?php if (!empty($details['slabs'])): $rate = $offered; ?>
            <div class="pv-sec">
                <div class="small fw-bold text-muted text-uppercase mb-2">Price steps by area sold</div>
                <table class="pv-table"><thead><tr><th>After sold (sq. yd)</th><th class="text-end">Change</th><th class="text-end">New price / sq. yd</th></tr></thead><tbody>
                <?php foreach ($details['slabs'] as $s): $rate += (float) $s['change_per_sqyd']; ?>
                    <tr><td><?= $sq($s['after_sqyd']) ?></td><td class="text-end"><?= (float) $s['change_per_sqyd'] >= 0 ? '+' : '−' ?><?= $inr(abs((float) $s['change_per_sqyd'])) ?></td><td class="text-end fw-semibold"><?= $inr($rate) ?></td></tr>
                <?php endforeach; ?>
                </tbody></table>
            </div>
            <?php endif; ?>
            <?php if (!empty($details['houseTypes'])): ?>
            <div class="pv-sec">
                <div class="small fw-bold text-muted text-uppercase mb-2">House types</div>
                <table class="pv-table"><thead><tr><th>Name</th><th class="text-end">Size (sq. yd)</th><th class="text-end">Plot</th><th class="text-end">Building</th><th class="text-end">Total</th></tr></thead><tbody>
                <?php foreach ($details['houseTypes'] as $h): ?>
                    <tr><td class="fw-semibold"><?= esc($h['name']) ?></td><td class="text-end"><?= $sq($h['size_value']) ?></td><td class="text-end"><?= $inr($h['plot_cost']) ?></td><td class="text-end"><?= $inr($h['building_cost']) ?></td><td class="text-end fw-semibold"><?= $inr($h['total_cost']) ?></td></tr>
                <?php endforeach; ?>
                </tbody></table>
            </div>
            <?php endif; ?>
        </div>

        <?php if (!empty($details['plans'])): ?>
        <div class="pv-card mb-4">
            <div class="pv-sec d-flex justify-content-between align-items-center">
                <h6 class="pv-title">Payment plans</h6>
                <a href="<?= site_url('settings/paymentplans?project_id=' . (int) $project['id']) ?>" class="small">Manage</a>
            </div>
            <div class="pv-sec pt-0 d-flex flex-wrap gap-2">
                <?php foreach ($details['plans'] as $pl): ?>
                    <span class="pv-chip"><?= esc($pl['label']) ?><?= ($pl['kind'] ?? '') === 'housing' ? ' · Houses' : '' ?></span>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <div class="col-xl-4">
        <div class="pv-card mb-4 overflow-hidden">
            <div class="pv-sec">
                <h6 class="pv-title mb-2"><i class="uil uil-location-point text-primary me-1"></i>Location</h6>
                <?php if (!empty($project['project_address'])): ?>
                    <div class="fw-semibold text-dark"><?= esc($project['project_address']) ?></div>
                <?php endif; ?>
                <div class="text-muted small"><?= esc(trim(($project['city'] ?? '') . ', ' . ($project['state'] ?? '') . (!empty($project['pin_code']) ? ' - ' . $project['pin_code'] : ''), ', ')) ?></div>
                <?php if (!empty($project['location'])): ?>
                    <a href="<?= esc($project['location'], 'attr') ?>" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm w-100 rounded-pill fw-bold mt-3"><i class="uil uil-external-link-alt me-1"></i> Open in Google Maps</a>
                <?php endif; ?>
            </div>
            <?php if (!empty($project['map'])): ?><div class="pv-map border-top"><?= $project['map'] ?></div><?php endif; ?>
        </div>

        <div class="pv-card mb-4"><div class="pv-sec">
            <h6 class="pv-title mb-2">Commission &amp; payouts</h6>
            <div class="pv-kv"><span>Shared % (project base)</span><strong><?= $sq($project['project_base_percent'] ?? 0) ?>%</strong></div>
            <div class="pv-kv"><span>Minimum withdrawal</span><strong><?= $inr($project['min_withdrawal_value'] ?? 0) ?></strong></div>
            <div class="pv-kv"><span>Access</span><strong><?= ($project['access_mode'] ?? 'all') === 'selected' ? 'Selected members' : 'All members' ?></strong></div>
        </div></div>

        <div class="pv-card mb-4"><div class="pv-sec">
            <h6 class="pv-title mb-2">Pictures</h6>
            <?php if (!empty($imgs) && is_array($imgs)): ?>
                <div class="pv-gallery">
                    <?php foreach ($imgs as $img): ?><a href="<?= esc($img, 'attr') ?>" target="_blank" rel="noopener"><img src="<?= esc($img, 'attr') ?>" alt="<?= esc($project['project_name'], 'attr') ?>" loading="lazy"></a><?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-muted small mb-0">No pictures yet. Add them on Edit Project.</p>
            <?php endif; ?>
        </div></div>
    </div>
</div>

<script>
// Inventory by block: 7 blocks a page
(function () {
    var rows = Array.prototype.slice.call(document.querySelectorAll('#pvBlocks tbody tr'));
    var pager = document.getElementById('pvBlocksPager');
    var PER = 7, pages = Math.ceil(rows.length / PER), page = 0;
    if (!pager || pages <= 1) return;
    pager.hidden = false;
    var list = pager.querySelector('ul'), info = document.getElementById('pvBlocksInfo');
    function show() {
        rows.forEach(function (r, i) { r.hidden = Math.floor(i / PER) !== page; });
        info.textContent = 'Blocks ' + (page * PER + 1) + '–' + Math.min(rows.length, (page + 1) * PER) + ' of ' + rows.length;
        var html = '<li class="page-item' + (page === 0 ? ' disabled' : '') + '"><button type="button" class="page-link" data-p="' + (page - 1) + '" aria-label="Previous page">&lsaquo;</button></li>';
        for (var p = 0; p < pages; p++) {
            if (p === 0 || p === pages - 1 || Math.abs(p - page) <= 1) {
                html += '<li class="page-item' + (p === page ? ' active' : '') + '"><button type="button" class="page-link" data-p="' + p + '"' + (p === page ? ' aria-current="page"' : '') + '>' + (p + 1) + '</button></li>';
            } else if (Math.abs(p - page) === 2) {
                html += '<li class="page-item disabled"><span class="page-link">&hellip;</span></li>';
            }
        }
        html += '<li class="page-item' + (page === pages - 1 ? ' disabled' : '') + '"><button type="button" class="page-link" data-p="' + (page + 1) + '" aria-label="Next page">&rsaquo;</button></li>';
        list.innerHTML = html;
    }
    list.addEventListener('click', function (e) {
        var b = e.target.closest('[data-p]');
        if (b && !b.closest('.disabled')) { page = Number(b.getAttribute('data-p')); show(); }
    });
    show();
})();
</script>
