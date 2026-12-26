<?php if (!empty($groups)): ?>
<div class="small my-2">
    <strong><?= array_sum(array_column($groups, 'total')) ?> properties · <?= array_sum(array_column($groups, 'available')) ?> available</strong>
    <div class="mt-1" style="max-height:180px;overflow:auto">
    <?php foreach ($groups as $group): ?>
        <?php
        $type = !empty($group['house_type_id'])
            ? (($group['plot_kind'] === 'shop' ? 'Building: ' : 'House: ') . ($group['house_name'] ?? 'House'))
            : ($group['plot_kind'] === 'shop' ? 'Commercial plot' : 'Residential plot');
        $size = rtrim(rtrim(number_format((float) $group['size_value'], 2, '.', ''), '0'), '.');
        ?>
        <div class="border-top py-1">
            <?= esc($group['block'] ? 'Block ' . $group['block'] : 'No block') ?> · <?= esc($type) ?> · <?= esc($size) ?> sq. yd
            <div class="text-muted"><?= (int) $group['available'] ?> available / <?= (int) $group['total'] ?> total</div>
        </div>
    <?php endforeach; ?>
    </div>
</div>
<?php else: ?>
<p class="small text-muted my-2">No inventory added yet.</p>
<?php endif; ?>
