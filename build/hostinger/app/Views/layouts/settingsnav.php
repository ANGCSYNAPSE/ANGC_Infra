<?php
/**
 * Settings shell — Column 2 (secondary "settings groups" menu).
 * Rendered by layouts/settingshead.php, which also provides the styling.
 * Pass $activeSetting to highlight the current item.
 */
$activeSetting = $activeSetting ?? '';
$groups = [
    'App Settings' => [
        ['key' => 'appsettings',  'label' => 'Application',   'icon' => 'bi-sliders',  'url' => site_url('settings/appsettings')],
        ['key' => 'email',        'label' => 'Email',         'icon' => 'bi-envelope',  'url' => site_url('settings/mailsettings')],
        ['key' => 'integrations', 'label' => 'Integrations',  'icon' => 'bi-plug',      'url' => site_url('settings/integrations')],
    ],
    'Company' => [
        ['key' => 'company',      'label' => 'Company Profile', 'icon' => 'bi-building', 'url' => site_url('settings/companysettings')],
    ],
    'Users & Access' => [
        ['key' => 'companyusers', 'label' => 'Company Users', 'icon' => 'bi-people',    'url' => site_url('settings/company-users/new')],
    ],
];
?>
<aside class="settings-subnav">
    <?php foreach ($groups as $groupTitle => $items): ?>
        <div class="set-group-title"><?= esc($groupTitle) ?></div>
        <?php foreach ($items as $it): ?>
            <a href="<?= esc($it['url']) ?>" class="set-item <?= $activeSetting === $it['key'] ? 'active' : '' ?>">
                <i class="bi <?= esc($it['icon']) ?>"></i> <?= esc($it['label']) ?>
            </a>
        <?php endforeach; ?>
    <?php endforeach; ?>
</aside>
