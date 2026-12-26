<?php // Shared Nivara Grand project icon. ?>
<link rel="icon" type="image/png" href="<?= base_url('assets/logo/angc-icon.png') ?>?v=1">
<?php
// Every signed-in panel (admin, staff, investor, broker): hold the first paint until the whole page has been received, so a section
// switch never shows a half-built page (missing sidebar / empty tables). The old page stays
// on screen, with the loader, until the new one is complete. The matching end-of-page marker
// is added by App\Filters\InlineIcons. Browsers without support just paint as they always did.
if (session()->get('isLoggedIn')): ?>
<link rel="expect" href="#ang-page-end" blocking="render">
<?php endif; ?>
