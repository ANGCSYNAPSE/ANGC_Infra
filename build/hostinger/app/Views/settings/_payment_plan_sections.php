<?php
$selectedSections = \App\Models\PaymentPlanModel::sectionsOf($sectionPlan ?? ['kind' => $sectionKind ?? 'plot']);
$allSections = count(array_intersect(array_keys(\App\Models\PaymentPlanModel::SECTIONS), $selectedSections)) === count(\App\Models\PaymentPlanModel::SECTIONS);
?>
<div class="pp-share-toggle" style="display:flex;justify-content:flex-end;align-items:center;gap:8px;">
    <input type="hidden" name="share_all_present" value="1">
    <input type="hidden" name="view_kind" value="<?= esc($sectionKind ?? 'plot', 'attr') ?>">
    <label class="form-check form-switch" style="display:flex;align-items:center;gap:8px;padding:0;margin:0;white-space:nowrap;font-size:.75rem;font-weight:600;cursor:pointer;" title="Share this plan across all sections. Disable it separately in any section.">
        <input type="checkbox" class="form-check-input" role="switch" name="share_all" value="1" style="float:none;margin:0;width:2em;cursor:pointer;" <?= $allSections ? 'checked' : '' ?>> All sections
    </label>
</div>
