<?php /* A secret setting: the saved value is never printed. $name, $saved, $hint, $removable (default true) */ ?>
<input type="password" name="<?= esc($name, 'attr') ?>" class="form-control" value="" autocomplete="new-password"
       placeholder="<?= esc($saved ? 'Saved. Leave blank to keep it' : $hint, 'attr') ?>">
<?php if ($saved && ($removable ?? true)): ?>
    <label class="form-check-label small text-muted mt-1">
        <input type="checkbox" class="form-check-input me-1" name="clear_<?= esc($name, 'attr') ?>" value="1">Remove the saved value
    </label>
<?php endif; ?>
