<?php
/**
 * Edit Project › Price List: House builder. The settings a buyer's house is priced from (HouseBuilderService) — the
 * build rate, floors, construction items (+ to add one in a popup), the GST rows, the option groups the buyer picks from,
 * the extras they can add and the rooms whose fittings they choose. Kept in one hidden JSON field (house_builder_json)
 * saved with the project.
 *
 * @var array|null $project
 */
use App\Services\HouseBuilderService as HB;

$hb = HB::settings($project ?? null);
?>
<style>
#houseBuilderCard .hb-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(200px, 1fr)); gap:14px; align-items:start; }
#houseBuilderCard label, dialog.hb-dialog label.hb-l { font-size:.72rem; font-weight:700; color:#5a6472; margin-bottom:4px; display:block; }
#houseBuilderCard .hb-sub { font-size:.68rem; color:#8a93a0; margin-top:3px; line-height:1.3; }
#houseBuilderCard .hb-sect { margin-top:18px; padding-top:16px; border-top:1px dashed #e2e8f0; }
#houseBuilderCard .hb-sect h6 { font-size:.76rem; font-weight:800; text-transform:uppercase; letter-spacing:.4px; color:#334155; margin:0 0 12px;
                                 display:flex; align-items:center; gap:8px; min-height:31px; }
#houseBuilderCard .hb-off { display:flex; align-items:center; gap:8px; font-size:.78rem; color:#92400e; background:#fffbeb; border:1px solid #fde68a; border-radius:10px; padding:8px 12px; margin-bottom:14px; }
.hb-item-head { display:flex; align-items:center; gap:2px; min-height:22px; margin-bottom:4px; }
.hb-item-head label { margin:0 !important; flex:1; min-width:0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.hb-ico { border:0; background:none; padding:2px 4px; line-height:1; color:#64748b; border-radius:6px; font-size:.78rem; }
.hb-ico:hover { background:#f1f5f9; color:#0f172a; }
.hb-ico.del { color:#dc2626; }
.hb-ico.del:hover { background:#fee2e2; color:#b91c1c; }
.hb-add-tile { align-self:stretch; min-height:60px; border:1.5px dashed #94a3b8; border-radius:12px; background:#f8fafc; color:#334155; font-size:.78rem; font-weight:700;
               display:flex; align-items:center; justify-content:center; gap:6px; }
.hb-add-tile:hover { border-color:#059669; color:#047857; background:#ecfdf5; }
.hb-tax-row { display:flex; align-items:flex-end; gap:14px; margin-bottom:10px; max-width:480px; }
.hb-tax-row > div { flex:1; min-width:0; }
.hb-floor-picker { border:1px solid #cbd5e1; border-radius:9px; padding:8px 12px; background:#fff; }
.hb-floor-picker summary { cursor:pointer; font-size:.82rem; }
.hb-floor-picker label { display:flex; align-items:center; gap:8px; padding:5px 0; font-size:.8rem; }
.hb-groups { display:grid; grid-template-columns:repeat(auto-fill, minmax(240px, 1fr)); gap:10px; }
.hb-group { border:1px solid #e2e8f0; border-radius:12px; padding:10px 12px; background:#fff; }
.hb-group strong { font-size:.86rem; }
.hb-group .hb-opts { font-size:.72rem; color:#64748b; margin:4px 0 8px; min-height:1.2em; }
dialog.hb-dialog { padding:0; border:0; border-radius:16px; width:min(620px, 94vw); box-shadow:0 24px 60px rgba(0,0,0,.25); }
dialog.hb-dialog.wide { width:min(760px, 94vw); }
dialog.hb-dialog::backdrop { background:rgba(17,24,39,.5); backdrop-filter:blur(3px); }
.hb-dlg-head { padding:14px 18px; border-bottom:1px solid #eef1f5; display:flex; align-items:center; gap:10px; background:linear-gradient(135deg,#ecfdf5,#fff); }
.hb-dlg-head h5 { margin:0; font-size:1rem; font-weight:800; }
.hb-dlg-body { padding:14px 18px; max-height:64vh; overflow:auto; }
.hb-dlg-foot { padding:12px 18px; border-top:1px solid #eef1f5; display:flex; gap:8px; justify-content:flex-end; }
.hb-fs { border:1px solid #eef1f5; border-radius:12px; padding:12px 14px; margin-bottom:12px; }
.hb-fs > h6 { font-size:.74rem; font-weight:800; text-transform:uppercase; letter-spacing:.4px; color:#047857; margin:0 0 10px; }
/* the browser's own dropdown, with its arrow */
#houseBuilderCard select, dialog.hb-dialog select { -webkit-appearance:auto !important; appearance:auto !important; background-image:none !important; padding-right:6px; width:100%; min-height:31px; }
.hb-brand-pick { flex:1; min-width:0; display:flex; gap:8px; }
.hb-brand-pick > * { flex:1; min-width:0; }
.hb-g-pick { display:flex; flex-direction:column; gap:6px; }
.hb-brand { border:1px solid #d1fae5; border-radius:12px; margin-bottom:12px; overflow:hidden; }
.hb-brand-head { display:flex; align-items:center; gap:10px; padding:8px 12px; background:#ecfdf5; }
.hb-brand-head label { margin:0 !important; white-space:nowrap; }
.hb-brand-body { padding:8px 12px 12px; }
.hb-choices { display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:8px; }
.hb-choice { display:flex; align-items:center; gap:8px; border:1px solid #e2e8f0; border-radius:10px; padding:8px 10px; font-size:.8rem; cursor:pointer; margin:0; }
.hb-choice:has(input:checked) { border-color:#059669; background:#ecfdf5; font-weight:600; }
.hb-choice input { accent-color:#059669; flex:none; }
</style>

<div class="card mb-4 border-success-subtle" id="houseBuilderCard" hidden>
    <div class="card-header d-flex flex-wrap align-items-center gap-2 bg-transparent border-0 pt-3">
        <h6 class="mb-0 text-success-emphasis fw-bold"><i class="fas fa-house me-2"></i>HOUSE BUILDER</h6>
        <span class="small text-muted">Buyers choose a plot, then a building plan, add-ons and fittings; the price follows their choices.</span>
        <div class="form-check form-switch ms-auto mb-0">
            <input class="form-check-input" type="checkbox" id="hbEnabled" <?= $hb['enabled'] ? 'checked' : '' ?>>
            <label class="form-check-label small fw-semibold mb-0" for="hbEnabled" style="display:inline;">Offer houses</label>
        </div>
    </div>
    <div class="card-body pt-2">
        <input type="hidden" name="house_builder_json" id="houseBuilderJson" value="<?= esc(json_encode($hb), 'attr') ?>">
        <div class="hb-off" id="hbOffNote"><i class="fas fa-exclamation-triangle"></i><span>Buyers see no houses to buy until <strong>Offer houses</strong> is on, a build rate is set and the project is saved.</span></div>

        <div class="hb-grid" id="hbBuildGrid">
            <div><label>Build rate (₹ / sq. ft)</label><input type="number" class="form-control form-control-sm" id="hbRate" min="0" step="0.01" value="<?= $hb['build_rate'] ?: '' ?>" placeholder="e.g. 2100"><div class="hb-sub">Needed to price a house</div></div>
            <div><label>Sq. ft per sq. yd of plot</label><input type="number" class="form-control form-control-sm" id="hbSqft" min="1" step="0.01" value="<?= $hb['sqft_per_sqyd'] ?>"><div class="hb-sub">9: a 100 sq. yd plot gives 900 sq. ft a floor</div></div>
            <div><label>Most upper floors</label><input type="number" class="form-control form-control-sm" id="hbFloors" min="0" max="10" value="<?= $hb['max_upper_floors'] ?>"><div class="hb-sub">3 = ground + 3 upper floors</div></div>
            <button type="button" class="hb-add-tile" id="hbAddItem" title="Add a construction item"><i class="fas fa-plus"></i> Add item</button>
        </div>

        <div class="hb-sect">
            <h6><i class="fas fa-receipt"></i> GST on the construction <button type="button" class="btn btn-sm btn-success ms-auto" id="hbAddTax"><i class="fas fa-plus me-1"></i> Add GST</button></h6>
            <div id="hbTaxes"></div>
            <div class="hb-sub" id="hbTaxesEmpty">No GST is charged on this project.</div>
        </div>

        <div class="hb-sect">
            <h6><i class="fas fa-layer-group"></i> Material buyer picks from <button type="button" class="btn btn-sm btn-success ms-auto" id="hbAddGroup"><i class="fas fa-plus me-1"></i> Add option group</button></h6>
            <div class="hb-groups" id="hbGroups"></div>
            <div class="hb-sub" id="hbGroupsEmpty">e.g. Flooring: Vitrified ₹0, Marble ₹90,000. The buyer picks one option of each group.</div>
        </div>

        <div class="hb-sect">
            <h6><i class="fas fa-sliders-h"></i> Rooms and their fittings <button type="button" class="btn btn-sm btn-success ms-auto" id="hbAddRoom"><i class="fas fa-plus me-1"></i> Add room</button></h6>
            <div class="hb-groups" id="hbRooms"></div>
            <div class="hb-sub" id="hbRoomsEmpty">e.g. Washroom: 1 included on each floor, ₹85,000 each additional, with brands such as Jaquar and their goods. The buyer picks a brand, then its goods, for every room.</div>
        </div>
    </div>
</div>

<dialog class="hb-dialog" id="hbItemDialog">
    <div class="hb-dlg-head"><i class="fas fa-plus text-success"></i><h5 id="hbItemTitle">Add construction item</h5>
        <button type="button" class="btn-close ms-auto" data-hb-close aria-label="Close"></button></div>
    <div class="hb-dlg-body">
        <div class="hb-fs"><h6>1. What is it</h6>
            <div class="row g-2">
                <div class="col-sm-7"><label class="hb-l" for="hbItName">Name</label><input type="text" class="form-control form-control-sm" id="hbItName" maxlength="80" placeholder="e.g. Staircase, Parking, Boundary wall"></div>
                <div class="col-sm-5"><label class="hb-l" for="hbItCat">Category</label>
                    <select class="form-select form-select-sm" id="hbItCat"><?php foreach (HB::CATEGORIES as $c): ?><option><?= esc($c) ?></option><?php endforeach; ?></select></div>
                <div class="col-12"><label class="hb-l" for="hbItNote">Note for the buyer <span class="fw-normal">(optional)</span></label><input type="text" class="form-control form-control-sm" id="hbItNote" maxlength="200" placeholder="e.g. 20 × 4 = 80"></div>
            </div>
        </div>
        <div class="hb-fs"><h6>2. How it is charged</h6>
            <div class="hb-choices mb-2" id="hbItCharge">
                <?php foreach (HB::CHARGES as $k => $c): ?>
                    <label class="hb-choice"><input type="radio" name="hbItChargeR" value="<?= $k ?>" data-unit="<?= esc($c['unit'], 'attr') ?>"> <?= esc($c['label']) ?></label>
                <?php endforeach; ?>
            </div>
            <label class="hb-l" for="hbItValue">Value (<span id="hbItUnit">sq. ft</span>)</label>
            <input type="number" class="form-control form-control-sm" id="hbItValue" min="0" step="0.01" style="max-width:200px;">
        </div>
        <div class="hb-fs mb-0" id="hbItFloorsBox"><h6>3. Which floors</h6>
            <div class="hb-choices">
                <?php foreach (HB::ITEM_FLOORS as $k => $l): ?>
                    <label class="hb-choice"><input type="radio" name="hbItFloorsR" value="<?= $k ?>"> <?= esc($l) ?></label>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <div class="hb-dlg-foot">
        <button type="button" class="btn btn-sm btn-light" data-hb-close>Cancel</button>
        <button type="button" class="btn btn-sm btn-success" id="hbItSave"><i class="fas fa-check me-1"></i> Save item</button>
    </div>
</dialog>

<dialog class="hb-dialog" id="hbGroupDialog">
    <div class="hb-dlg-head"><i class="fas fa-layer-group text-success"></i><h5 id="hbDlgTitle">Option group</h5>
        <button type="button" class="btn-close ms-auto" data-hb-close aria-label="Close"></button></div>
    <div class="hb-dlg-body">
        <label class="small fw-bold text-muted" for="hbMaterialSelect">Group name</label>
        <select class="form-select form-select-sm mb-2" id="hbMaterialSelect"></select>
        <input type="text" class="form-control form-control-sm mb-2" id="hbDlgName" maxlength="80" placeholder="Enter custom material name" aria-label="Custom material name" hidden>
        <div class="hb-sub mb-3">Select a material and its options, or choose Other / Custom to enter your own.</div>
        <div id="hbGroupFloors" class="mb-3"></div>
        <table class="table table-sm align-middle mb-2">
            <thead><tr><th>Option</th><th style="width:160px">Price (₹)</th><th style="width:44px"></th></tr></thead>
            <tbody id="hbDlgOpts"></tbody>
        </table>
        <button type="button" class="btn btn-sm btn-outline-success" id="hbDlgAddOpt"><i class="fas fa-plus me-1"></i> Add option</button>
    </div>
    <div class="hb-dlg-foot">
        <button type="button" class="btn btn-sm btn-light" data-hb-close>Cancel</button>
        <button type="button" class="btn btn-sm btn-success" id="hbDlgSave"><i class="fas fa-check me-1"></i> Save group</button>
    </div>
</dialog>

<dialog class="hb-dialog wide" id="hbRoomDialog">
    <div class="hb-dlg-head"><i class="fas fa-sliders-h text-success"></i><h5 id="hbRmTitle">Add room</h5>
        <button type="button" class="btn-close ms-auto" data-hb-close aria-label="Close"></button></div>
    <div class="hb-dlg-body">
        <div class="hb-fs"><h6>1. The room</h6>
            <div class="row g-2">
                <div class="col-sm-6"><label class="hb-l" for="hbRmPick">Room name</label><select class="form-select form-select-sm" id="hbRmPick"></select>
                    <input type="text" class="form-control form-control-sm mt-2" id="hbRmName" maxlength="80" placeholder="Type the room name" aria-label="Room name" hidden></div>
                <div class="col-sm-2"><label class="hb-l" for="hbRmIncl">Included</label><input type="number" class="form-control form-control-sm" id="hbRmIncl" min="0" max="20" title="Rooms on each floor at no extra charge"></div>
                <div class="col-sm-2"><label class="hb-l" for="hbRmMax">Most</label><input type="number" class="form-control form-control-sm" id="hbRmMax" min="0" max="20" title="Most rooms on one floor"></div>
                <div class="col-sm-2"><label class="hb-l" for="hbRmExtra">Each extra (₹)</label><input type="number" class="form-control form-control-sm" id="hbRmExtra" min="0" step="0.01"></div>
                <div class="col-12 small text-muted">Included and Most are per floor. The buyer picks a brand for every room, then its goods, even when they add no extra room.</div>
            </div>
        </div>
        <div id="hbRoomFloors" class="mb-3"></div>
        <div class="hb-fs mb-0" id="hbRmBrandsCard" hidden><h6>2. Brands and their goods</h6>
            <div id="hbRmBrands"></div>
            <button type="button" class="btn btn-sm btn-success" id="hbRmAddBrand"><i class="fas fa-plus me-1"></i> Add brand</button>
        </div>
    </div>
    <div class="hb-dlg-foot">
        <button type="button" class="btn btn-sm btn-light" data-hb-close>Cancel</button>
        <button type="button" class="btn btn-sm btn-success" id="hbRmSave"><i class="fas fa-check me-1"></i> Save room</button>
    </div>
</dialog>

<script>
(function () {
    const card = document.getElementById('houseBuilderCard');
    if (!card) return;
    const out  = document.getElementById('houseBuilderJson');
    let state;
    try { state = JSON.parse(out.value) || {}; } catch (e) { state = {}; }
    state.taxes = state.taxes || []; state.items = state.items || []; state.groups = state.groups || []; state.extras = state.extras || []; state.rooms = state.rooms || [];
    const $id = id => document.getElementById(id);
    const esc = t => String(t == null ? '' : t).replace(/[&<>"]/g, c => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;'}[c]));
    const inr = n => '₹' + Number(n || 0).toLocaleString('en-IN');
    const newId = p => p + Math.random().toString(16).slice(2, 10);
    const TAX = <?= json_encode(HB::TAX_TYPES) ?>, UNITS = <?= json_encode(array_map(static fn ($c) => $c['unit'], HB::CHARGES), JSON_UNESCAPED_UNICODE) ?>, FLOORS = <?= json_encode(HB::ITEM_FLOORS) ?>;

    // everything on the card → the hidden JSON field the project form posts
    function sync() {
        state.enabled = $id('hbEnabled').checked;
        state.build_rate = $id('hbRate').value;
        state.sqft_per_sqyd = $id('hbSqft').value;
        state.max_upper_floors = $id('hbFloors').value;
        state.extras = [];
        $id('hbOffNote').style.display = (state.enabled && Number(state.build_rate) > 0) ? 'none' : '';
        out.value = JSON.stringify(state);
    }

    // GST rows: each type once, so a row's dropdown offers its own type and those not yet added
    function renderTaxes() {
        const used = state.taxes.map(t => t.type);
        $id('hbTaxes').innerHTML = state.taxes.map((t, i) => '<div class="hb-tax-row">'
            + '<div><label for="hbTaxType' + i + '">GST type</label><select class="form-select form-select-sm" id="hbTaxType' + i + '" data-tax-type="' + i + '">'
            + Object.keys(TAX).filter(k => k === t.type || !used.includes(k)).map(k => '<option value="' + k + '"' + (k === t.type ? ' selected' : '') + '>' + TAX[k] + '</option>').join('') + '</select></div>'
            + '<div><label for="hbTaxRate' + i + '">Rate (%)</label><input type="number" class="form-control form-control-sm" id="hbTaxRate' + i + '" data-tax-rate="' + i + '" min="0" max="100" step="0.01" placeholder="0" value="' + esc(t.rate || '') + '"></div>'
            + '<button type="button" class="btn btn-sm btn-outline-danger" data-tax-del="' + i + '" aria-label="Delete ' + TAX[t.type] + '" title="Delete"><i class="fas fa-trash-alt"></i></button></div>').join('');
        $id('hbAddTax').style.display = used.length < Object.keys(TAX).length ? '' : 'none';
        $id('hbTaxesEmpty').style.display = used.length ? 'none' : '';
        sync();
    }
    $id('hbAddTax').addEventListener('click', () => {
        const type = Object.keys(TAX).find(k => !state.taxes.some(t => t.type === k));
        if (type) { state.taxes.push({ type, rate: '' }); renderTaxes(); $id('hbTaxRate' + (state.taxes.length - 1)).focus(); }
    });
    $id('hbTaxes').addEventListener('input', e => { const i = e.target.dataset.taxRate; if (i !== undefined) state.taxes[+i].rate = e.target.value; });
    $id('hbTaxes').addEventListener('change', e => { const i = e.target.dataset.taxType; if (i !== undefined) { state.taxes[+i].type = e.target.value; renderTaxes(); } });
    $id('hbTaxes').addEventListener('click', e => { const d = e.target.closest('[data-tax-del]'); if (d) { state.taxes.splice(+d.dataset.taxDel, 1); renderTaxes(); } });

    // construction items: a box after the fixed inputs, its value editable in place; the + tile stays last
    function renderItems() {
        const grid = $id('hbBuildGrid'), add = $id('hbAddItem');
        grid.querySelectorAll('.hb-item').forEach(n => n.remove());
        state.items.forEach((it, i) => {
            const d = document.createElement('div');
            d.className = 'hb-item';
            d.innerHTML = '<div class="hb-item-head"><label title="' + esc(it.name) + '">' + esc(it.name) + ' (' + esc(UNITS[it.charge]) + ')</label>'
                + '<button type="button" class="hb-ico" data-it-edit="' + i + '" aria-label="Edit ' + esc(it.name) + '" title="Edit"><i class="fas fa-pencil-alt"></i></button>'
                + '<button type="button" class="hb-ico del" data-it-del="' + i + '" aria-label="Delete ' + esc(it.name) + '" title="Delete"><i class="fas fa-trash-alt"></i></button></div>'
                + '<input type="number" class="form-control form-control-sm" data-it-val="' + i + '" min="0" step="0.01" value="' + esc(it.value) + '">'
                + '<div class="hb-sub">' + (it.charge === 'fixed' ? 'Once for the house' : esc(FLOORS[it.floors])) + (it.note ? ' · ' + esc(it.note) : '') + '</div>';
            grid.insertBefore(d, add);
        });
        sync();
    }
    $id('hbBuildGrid').addEventListener('input', e => { const v = e.target.dataset.itVal; if (v !== undefined) state.items[+v].value = e.target.value; });
    $id('hbBuildGrid').addEventListener('click', e => {
        const ed = e.target.closest('[data-it-edit]'), del = e.target.closest('[data-it-del]');
        if (ed) openItem(+ed.dataset.itEdit);
        if (del) { state.items.splice(+del.dataset.itDel, 1); renderItems(); }
    });

    // construction item popup
    const itDlg = $id('hbItemDialog');
    let itEditing = -1;
    const chargeR = () => itDlg.querySelector('[name=hbItChargeR]:checked');
    function itCharge() {
        const r = chargeR();
        $id('hbItUnit').textContent = r.dataset.unit;
        $id('hbItFloorsBox').style.display = r.value === 'fixed' ? 'none' : '';
    }
    function openItem(i) {
        itEditing = i;
        const it = i >= 0 ? state.items[i] : { name: '', category: 'Structure', charge: 'area', value: '', floors: 'all', note: '' };
        $id('hbItemTitle').textContent = i >= 0 ? 'Edit ' + it.name : 'Add construction item';
        $id('hbItName').value = it.name; $id('hbItCat').value = it.category; $id('hbItNote').value = it.note || ''; $id('hbItValue').value = it.value;
        itDlg.querySelector('[name=hbItChargeR][value="' + it.charge + '"]').checked = true;
        itDlg.querySelector('[name=hbItFloorsR][value="' + it.floors + '"]').checked = true;
        itCharge();
        itDlg.showModal();
    }
    $id('hbAddItem').addEventListener('click', () => openItem(-1));
    $id('hbItCharge').addEventListener('change', itCharge);
    $id('hbItSave').addEventListener('click', () => {
        const name = $id('hbItName').value.trim();
        if (!name) { $id('hbItName').focus(); return; }
        const charge = chargeR().value;
        const it = { id: itEditing >= 0 ? state.items[itEditing].id : newId('i'), name, category: $id('hbItCat').value, charge, value: $id('hbItValue').value || 0,
                     floors: charge === 'fixed' ? 'all' : itDlg.querySelector('[name=hbItFloorsR]:checked').value, note: $id('hbItNote').value.trim() };
        if (itEditing >= 0) state.items[itEditing] = it; else state.items.push(it);
        itDlg.close();
        renderItems();
    });

    function renderGroups() {
        $id('hbGroups').innerHTML = state.groups.map((g, i) => '<div class="hb-group"><strong>' + esc(g.name) + '</strong>'
            + '<div class="hb-opts">' + (g.options || []).map(o => esc(o.label) + ' ' + inr(o.price)).join(' · ') + '</div>'
            + '<button type="button" class="btn btn-sm btn-light me-1" data-hb-edit="' + i + '"><i class="fas fa-pencil-alt me-1"></i> Edit</button>'
            + '<button type="button" class="btn btn-sm btn-outline-danger" data-hb-del="' + i + '" aria-label="Delete"><i class="fas fa-trash-alt"></i></button></div>').join('');
        $id('hbGroupsEmpty').style.display = state.groups.length ? 'none' : '';
        sync();
    }

    function updateFloorSummary(id) {
        const box = $id(id);
        const selected = Array.from(box.querySelectorAll('[data-floor]:checked'));
        box.querySelector('summary').textContent = box.querySelector('[data-floor-all]').checked
            ? 'All floors' : selected.map(input => input.parentElement.textContent.trim()).join(', ') || 'Select floors';
    }
    function renderFloorPicker(id, floors) {
        const max = Number($id('hbFloors').value) || 0;
        const names = ['Ground', 'First', 'Second', 'Third', 'Fourth', 'Fifth', 'Sixth', 'Seventh', 'Eighth', 'Ninth', 'Tenth'];
        const all = floors == null;
        $id(id).innerHTML = '<label class="hb-l">Available on floors</label><details class="hb-floor-picker"><summary>Select floors</summary><label><input type="checkbox" data-floor-all' + (all ? ' checked' : '') + '> Select all (including future floors)</label>'
            + Array.from({length:max + 1}, (_, f) => '<label><input type="checkbox" data-floor="' + f + '"' + (all || floors.includes(f) ? ' checked' : '') + '> ' + names[f] + ' floor</label>').join('') + '</details>';
        updateFloorSummary(id);
    }
    function readFloors(id) {
        const box = $id(id);
        return box.querySelector('[data-floor-all]').checked ? null : Array.from(box.querySelectorAll('[data-floor]:checked')).map(x => Number(x.dataset.floor));
    }
    ['hbGroupFloors', 'hbRoomFloors'].forEach(id => $id(id).addEventListener('change', e => {
        const all = $id(id).querySelector('[data-floor-all]');
        if (e.target === all) $id(id).querySelectorAll('[data-floor]').forEach(x => { x.checked = all.checked; });
        else all.checked = false;
        updateFloorSummary(id);
    }));
    // option group popup
    const dlg = $id('hbGroupDialog');
    const materialSuggestions = {
        'Flooring': ['Standard', 'Vitrified tiles', 'Ceramic tiles', 'Marble', 'Granite', 'Wooden flooring', 'Kajaria', 'Somany', 'Johnson', 'Orientbell'],
        'Wiring': ['Standard', 'Polycab', 'Havells', 'Finolex', 'KEI', 'RR Kabel', 'V-Guard'],
        'Switches': ['Standard', 'Anchor by Panasonic', 'Havells', 'Legrand', 'Schneider Electric', 'GM'],
        'Plumbing': ['Standard', 'Astral', 'Ashirvad', 'Supreme', 'Finolex', 'Prince'],
        'Sanitaryware': ['Standard', 'Jaquar', 'Cera', 'Hindware', 'Parryware', 'Kohler'],
        'Bathroom fittings': ['Standard', 'Jaquar', 'Cera', 'Hindware', 'Kohler', 'Grohe'],
        'Paint': ['Standard', 'Asian Paints', 'Berger', 'Nerolac', 'Dulux', 'Indigo Paints'],
        'Cement': ['Standard', 'UltraTech', 'ACC', 'Ambuja', 'Shree Cement', 'Dalmia Cement', 'JK Cement'],
        'Steel': ['Standard', 'Tata Tiscon', 'JSW Neosteel', 'SAIL', 'Jindal Panther'],
        'Bricks and blocks': ['Standard', 'Red clay bricks', 'Fly ash bricks', 'AAC blocks', 'Concrete blocks'],
        'Doors': ['Standard', 'Flush doors', 'Solid wood', 'Laminated doors', 'uPVC', 'Aluminium'],
        'Windows': ['Standard', 'uPVC', 'Aluminium', 'Wood', 'Fenesta', 'AIS Windows'],
        'Kitchen': ['Standard', 'Modular kitchen', 'Granite countertop', 'Quartz countertop', 'Stainless steel sink'],
        'Waterproofing': ['Standard', 'Dr. Fixit', 'Sika', 'Fosroc', 'Asian Paints SmartCare'],
        'Roofing': ['Standard', 'RCC slab', 'Clay tiles', 'Metal sheets'],
    };
    const materialKey = name => {
        const key = name.trim().toLowerCase();
        return ({ wireing: 'wiring', electrical: 'wiring', 'electrical wiring': 'wiring', tiles: 'flooring', painting: 'paint' })[key] || key;
    };
    function materialNames() {
        return [...new Set([...Object.keys(materialSuggestions), ...state.groups.map(g => g.name)])];
    }
    function materialOptions() {
        const key = materialKey($id('hbDlgName').value);
        const preset = Object.entries(materialSuggestions).find(([name]) => materialKey(name) === key)?.[1] || [];
        const saved = state.groups.filter(g => materialKey(g.name) === key).flatMap(g => (g.options || []).map(o => o.label));
        return [...new Set([...preset, ...saved])];
    }
    function dropdownOptions(names, value, placeholder) {
        return '<option value="">' + placeholder + '</option>'
            + names.map(name => '<option value="' + esc(name) + '"' + (name === value ? ' selected' : '') + '>' + esc(name) + '</option>').join('')
            + '<option value="__custom__"' + (value && !names.includes(value) ? ' selected' : '') + '>Other / Custom</option>';
    }
    function refreshOptionDropdowns() {
        $id('hbDlgOpts').querySelectorAll('tr').forEach(tr => {
            const input = tr.querySelector('.hb-o-label');
            const select = tr.querySelector('.hb-o-select');
            const names = materialOptions();
            select.innerHTML = dropdownOptions(names, input.value, 'Select option / brand');
            input.hidden = !input.value || names.includes(input.value);
        });
    }
    $id('hbMaterialSelect').addEventListener('change', e => {
        const custom = e.target.value === '__custom__';
        $id('hbDlgName').hidden = !custom;
        $id('hbDlgName').value = custom ? '' : e.target.value;
        if (custom) $id('hbDlgName').focus();
        refreshOptionDropdowns();
    });
    $id('hbDlgName').addEventListener('input', refreshOptionDropdowns);
    $id('hbDlgOpts').addEventListener('change', e => {
        if (!e.target.classList.contains('hb-o-select')) return;
        const input = e.target.closest('tr').querySelector('.hb-o-label');
        input.hidden = e.target.value !== '__custom__';
        input.value = input.hidden ? e.target.value : '';
        if (!input.hidden) input.focus();
    });
    let editing = -1;
    function optRow(o) {
        const tr = document.createElement('tr');
        tr.dataset.id = o.id || newId('o');
        const names = materialOptions(), value = o.label || '';
        tr.innerHTML = '<td><select class="form-select form-select-sm hb-o-select" aria-label="Material option or brand">' + dropdownOptions(names, value, 'Select option / brand') + '</select>'
            + '<input class="form-control form-control-sm hb-o-label mt-2" aria-label="Custom option or brand" maxlength="100" placeholder="Enter custom option / brand"' + (!value || names.includes(value) ? ' hidden' : '') + ' value="' + esc(value) + '"></td>'
            + '<td><input type="number" min="0" step="0.01" class="form-control form-control-sm hb-o-price" value="' + esc(o.price ?? '') + '"></td>'
            + '<td><button type="button" class="btn btn-sm btn-outline-danger hb-o-del" aria-label="Remove"><i class="fas fa-times"></i></button></td>';
        $id('hbDlgOpts').appendChild(tr);
    }
    function openGroup(i) {
        editing = i;
        const g = i >= 0 ? state.groups[i] : { name: '', floors: [], options: [{ label: 'Standard', price: 0 }] };
        $id('hbDlgTitle').textContent = i >= 0 ? 'Edit ' + g.name : 'New option group';
        $id('hbDlgName').value = g.name;
        renderFloorPicker('hbGroupFloors', g.floors);
        const names = materialNames();
        $id('hbMaterialSelect').innerHTML = dropdownOptions(names, g.name, 'Select material');
        $id('hbDlgName').hidden = !g.name || names.includes(g.name);
        $id('hbDlgOpts').innerHTML = '';
        (g.options || []).forEach(optRow);
        dlg.showModal();
    }
    $id('hbAddGroup').addEventListener('click', () => openGroup(-1));
    $id('hbDlgAddOpt').addEventListener('click', () => optRow({}));
    $id('hbDlgOpts').addEventListener('click', e => { if (e.target.closest('.hb-o-del')) e.target.closest('tr').remove(); });
    $id('hbDlgSave').addEventListener('click', () => {
        const name = $id('hbDlgName').value.trim();
        if (!name) { ($id('hbDlgName').hidden ? $id('hbMaterialSelect') : $id('hbDlgName')).focus(); return; }
        const options = Array.from(document.querySelectorAll('#hbDlgOpts tr')).map(tr => ({
            id: tr.dataset.id, label: tr.querySelector('.hb-o-label').value.trim(), price: tr.querySelector('.hb-o-price').value || 0,
        })).filter(o => o.label !== '');
        const g = { id: editing >= 0 ? state.groups[editing].id : newId('g'), name, options, floors: readFloors('hbGroupFloors') };
        if (editing >= 0) state.groups[editing] = g; else state.groups.push(g);
        dlg.close();
        renderGroups();
    });
    $id('hbGroups').addEventListener('click', e => {
        const ed = e.target.closest('[data-hb-edit]'), del = e.target.closest('[data-hb-del]');
        if (ed) openGroup(+ed.dataset.hbEdit);
        if (del) { state.groups.splice(+del.dataset.hbDel, 1); renderGroups(); }
    });

    // rooms and their goods
    function renderRooms() {
        $id('hbRooms').innerHTML = state.rooms.map((r, i) => '<div class="hb-group"><strong>' + esc(r.name) + '</strong>'
            + '<div class="hb-opts">' + r.included + ' included, most ' + r.max + ' a floor · ' + inr(r.extra_price) + ' each extra<br>'
            + ((r.brands || []).map(b => esc(b.name) + ' (' + (b.goods || []).length + ')').join(' · ') || 'No brands yet') + '</div>'
            + '<button type="button" class="btn btn-sm btn-light me-1" data-rm-edit="' + i + '"><i class="fas fa-pencil-alt me-1"></i> Edit</button>'
            + '<button type="button" class="btn btn-sm btn-outline-danger" data-rm-del="' + i + '" aria-label="Delete"><i class="fas fa-trash-alt"></i></button></div>').join('');
        $id('hbRoomsEmpty').style.display = state.rooms.length ? 'none' : '';
        sync();
    }
    const rmDlg = $id('hbRoomDialog');
    let rmEditing = -1;
    // Room → brand → goods dropdowns. "Other" opens a box for a name not on the list; a saved name not on the list shows there too.
    const CATALOGUE = <?= json_encode(HB::ROOM_CATALOGUE, JSON_UNESCAPED_UNICODE) ?>, OTHER = '__other';
    function pickOptions(list, current, prompt) {
        const known = list.includes(current);
        return '<option value="">' + prompt + '</option>' + list.map(n => '<option' + (n === current ? ' selected' : '') + '>' + esc(n) + '</option>').join('')
            + '<option value="' + OTHER + '"' + (current && !known ? ' selected' : '') + '>Other (type it)</option>';
    }
    const pickedName = (sel, input) => (sel.value === OTHER ? input.value.trim() : sel.value);
    const roomName = () => pickedName($id('hbRmPick'), $id('hbRmName'));
    const brandName = box => pickedName(box.querySelector('.hb-b-sel'), box.querySelector('.hb-b-name'));
    const goodsName = tr => pickedName(tr.querySelector('.hb-g-sel'), tr.querySelector('.hb-g-name'));
    // The goods on offer: the brand's list, or everything the room has when the brand was typed in.
    function goodsList(brand) {
        const room = CATALOGUE[roomName()] || {};
        return room[brand] || [...new Set(Object.values(room).flat())];
    }
    function setPick(sel, input, list, current, prompt) {
        sel.innerHTML = pickOptions(list, current, prompt);
        input.value = list.includes(current) ? '' : (current || '');
        input.hidden = sel.value !== OTHER;
    }
    function brandBox(b) {
        const box = document.createElement('div');
        box.className = 'hb-brand';
        box.dataset.id = b.id || newId('b');
        box.innerHTML = '<div class="hb-brand-head"><label class="hb-l">Brand</label><div class="hb-brand-pick"><select class="form-select form-select-sm hb-b-sel" aria-label="Brand"></select>'
            + '<input class="form-control form-control-sm hb-b-name" maxlength="80" placeholder="Type the brand name" aria-label="Brand name"></div>'
            + '<button type="button" class="btn btn-sm btn-outline-danger hb-b-del" aria-label="Delete brand" title="Delete brand"><i class="fas fa-trash-alt"></i></button></div>'
            + '<div class="hb-brand-body"><table class="table table-sm align-middle mb-2"><thead><tr><th>Goods name</th><th style="width:130px">Price (₹)</th><th>Remarks</th><th style="width:44px"></th></tr></thead><tbody class="hb-b-goods"></tbody></table>'
            + '<button type="button" class="btn btn-sm btn-outline-success hb-b-add"><i class="fas fa-plus me-1"></i> Add goods</button></div>';
        $id('hbRmBrands').appendChild(box);
        setPick(box.querySelector('.hb-b-sel'), box.querySelector('.hb-b-name'), Object.keys(CATALOGUE[roomName()] || {}), b.name, 'Choose brand');
        (b.goods && b.goods.length ? b.goods : [{}]).forEach(g => goodsRow(g, box));
        syncBrand(box);
        return box;
    }
    // Goods appear once the brand is known.
    function syncBrand(box) {
        box.querySelector('.hb-brand-body').hidden = !brandName(box);
    }
    function goodsRow(g, box) {
        const tr = document.createElement('tr');
        tr.dataset.id = g.id || newId('f');
        tr.innerHTML = '<td><div class="hb-g-pick"><select class="form-select form-select-sm hb-g-sel" aria-label="Goods"></select>'
            + '<input class="form-control form-control-sm hb-g-name" maxlength="120" placeholder="Type the goods name" aria-label="Goods name"></div></td>'
            + '<td><input type="number" min="0" step="0.01" class="form-control form-control-sm hb-g-price" value="' + esc(g.price ?? '') + '"></td>'
            + '<td><input class="form-control form-control-sm hb-g-rem" maxlength="200" placeholder="e.g. Chrome finish" value="' + esc(g.remarks) + '"></td>'
            + '<td><button type="button" class="btn btn-sm btn-outline-danger hb-g-del" aria-label="Remove"><i class="fas fa-times"></i></button></td>';
        box.querySelector('.hb-b-goods').appendChild(tr);
        setPick(tr.querySelector('.hb-g-sel'), tr.querySelector('.hb-g-name'), goodsList(brandName(box)), g.name, 'Choose goods');
    }
    // What the brand section holds now, so changing the room redraws it without losing typed prices.
    const readBrands = () => Array.from(document.querySelectorAll('#hbRmBrands .hb-brand')).map(box => ({
        id: box.dataset.id, name: brandName(box),
        goods: Array.from(box.querySelectorAll('.hb-b-goods tr')).map(tr => ({
            id: tr.dataset.id, name: goodsName(tr), price: tr.querySelector('.hb-g-price').value || 0, remarks: tr.querySelector('.hb-g-rem').value.trim(),
        })).filter(g => g.name !== ''),
    }));
    function drawBrands(brands) {
        $id('hbRmBrands').innerHTML = '';
        brands.forEach(brandBox);
        $id('hbRmBrandsCard').hidden = !roomName();
    }
    function openRoom(i) {
        rmEditing = i;
        const r = i >= 0 ? state.rooms[i] : { name: '', floors: [], included: 1, max: 3, extra_price: '', brands: [{}] };
        renderFloorPicker('hbRoomFloors', r.floors);
        $id('hbRmTitle').textContent = i >= 0 ? 'Edit ' + r.name : 'Add room';
        $id('hbRmIncl').value = r.included; $id('hbRmMax').value = r.max; $id('hbRmExtra').value = r.extra_price;
        setPick($id('hbRmPick'), $id('hbRmName'), Object.keys(CATALOGUE), r.name, 'Choose room');
        drawBrands(r.brands && r.brands.length ? r.brands : [{}]);
        if (!rmDlg.open) rmDlg.showModal();
    }
    $id('hbAddRoom').addEventListener('click', () => openRoom(-1));
    $id('hbRmAddBrand').addEventListener('click', () => brandBox({}).querySelector('.hb-b-sel').focus());
    function roomChanged() {
        // each room once: a room already on this project opens for editing instead of being added twice
        const name = roomName().toLowerCase();
        const added = name ? state.rooms.findIndex((x, n) => n !== rmEditing && x.name.toLowerCase() === name) : -1;
        if (added >= 0) { openRoom(added); return; }
        const brands = readBrands();
        $id('hbRmName').hidden = $id('hbRmPick').value !== OTHER;
        drawBrands(brands.length ? brands : [{}]);
    }
    $id('hbRmPick').addEventListener('change', () => { roomChanged(); if ($id('hbRmPick').value === OTHER) $id('hbRmName').focus(); });
    $id('hbRmName').addEventListener('change', roomChanged);
    $id('hbRmBrands').addEventListener('click', e => {
        const box = e.target.closest('.hb-brand');
        if (e.target.closest('.hb-b-add')) goodsRow({}, box);
        if (e.target.closest('.hb-g-del')) e.target.closest('tr').remove();
        if (e.target.closest('.hb-b-del')) box.remove();
    });
    $id('hbRmBrands').addEventListener('change', e => {
        const t = e.target, box = t.closest('.hb-brand');
        if (t.matches('.hb-g-sel')) {
            const input = t.closest('tr').querySelector('.hb-g-name');
            input.hidden = t.value !== OTHER;
            if (t.value === OTHER) input.focus();
        }
        if (t.matches('.hb-b-sel, .hb-b-name')) {
            box.querySelector('.hb-b-name').hidden = box.querySelector('.hb-b-sel').value !== OTHER;
            if (t.matches('.hb-b-sel') && t.value === OTHER) box.querySelector('.hb-b-name').focus();
            box.querySelectorAll('.hb-b-goods tr').forEach(tr => {
                const name = goodsName(tr);
                setPick(tr.querySelector('.hb-g-sel'), tr.querySelector('.hb-g-name'), goodsList(brandName(box)), name, 'Choose goods');
            });
            syncBrand(box);
        }
    });
    $id('hbRmSave').addEventListener('click', () => {
        const name = roomName();
        if (!name) { ($id('hbRmPick').value === OTHER ? $id('hbRmName') : $id('hbRmPick')).focus(); return; }
        // goods need a brand head, and one head per brand: stop here rather than lose them on save
        const boxes = Array.from(document.querySelectorAll('#hbRmBrands .hb-brand'));
        const seen = [];
        const wrong = boxes.find(b => {
            const bn = brandName(b).toLowerCase();
            if (!bn) return Array.from(b.querySelectorAll('.hb-b-goods tr')).some(tr => goodsName(tr));
            if (seen.includes(bn)) return true;
            seen.push(bn);
            return false;
        });
        if (wrong) { const sel = wrong.querySelector('.hb-b-sel'); (sel.value === OTHER ? wrong.querySelector('.hb-b-name') : sel).focus(); return; }
        const included = Math.max(0, parseInt($id('hbRmIncl').value) || 0);
        const r = { id: rmEditing >= 0 ? state.rooms[rmEditing].id : newId('r'), name, included, floors: readFloors('hbRoomFloors'),
                    max: Math.max(included, parseInt($id('hbRmMax').value) || 0), extra_price: $id('hbRmExtra').value || 0,
                    brands: readBrands().filter(b => b.name !== '') };
        if (rmEditing >= 0) state.rooms[rmEditing] = r; else state.rooms.push(r);
        rmDlg.close();
        renderRooms();
    });
    $id('hbRooms').addEventListener('click', e => {
        const ed = e.target.closest('[data-rm-edit]'), del = e.target.closest('[data-rm-del]');
        if (ed) openRoom(+ed.dataset.rmEdit);
        if (del) { state.rooms.splice(+del.dataset.rmDel, 1); renderRooms(); }
    });

    // the popups sit inside the project form: Enter must not submit the project, and the backdrop or × closes them
    [itDlg, dlg, rmDlg].forEach(d => {
        d.addEventListener('click', e => { if (e.target === d || e.target.closest('[data-hb-close]')) d.close(); });
        d.addEventListener('keydown', e => { if (e.key === 'Enter' && e.target.tagName === 'INPUT') e.preventDefault(); });
    });

    // the first build rate on a project turns the builder on; the admin can still switch it off
    const hadRate = Number($id('hbRate').value) > 0;
    $id('hbRate').addEventListener('input', () => { if (!hadRate && Number($id('hbRate').value) > 0) $id('hbEnabled').checked = true; });
    card.addEventListener('input', sync);
    card.addEventListener('change', sync);
    card.closest('form')?.addEventListener('submit', sync, true);

    renderTaxes();
    renderItems();
    renderGroups();
    renderRooms();
})();
</script>
