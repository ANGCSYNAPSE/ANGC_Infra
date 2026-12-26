<?php /** Page hero. Expects $heroEyebrow, $heroTitle, optional $heroLead, $heroImage. */ ?>
<section class="ng-hero" <?= !empty($heroImage) ? 'style="--hero-img:url(\'' . esc(base_url($heroImage), 'attr') . '\')"' : '' ?>>
    <div class="ng-wrap">
        <div class="ng-crumbs"><a href="<?= site_url('/') ?>">Home</a> &nbsp;/&nbsp; <?= esc($heroEyebrow ?? '') ?></div>
        <p class="ng-eyebrow"><?= esc($heroEyebrow ?? '') ?></p>
        <h1 class="ng-display"><?= esc($heroTitle ?? '') ?></h1>
        <?php if (!empty($heroLead)): ?><p class="lead"><?= esc($heroLead) ?></p><?php endif ?>
        <hr class="ng-rule">
    </div>
</section>
