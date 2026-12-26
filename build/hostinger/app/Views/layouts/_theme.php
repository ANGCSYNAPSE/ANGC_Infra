<?php
/*
 * "Mist" panel theme — one include that styles every signed-in panel (admin, staff, investor, broker):
 *   • assets/css/angc-theme.css   colours, cards, buttons, forms, tables, navigation, motion
 *   • Material Icons Round        self-hosted font (assets/fonts/material-icons-round.woff2)
 *   • assets/js/angc-icons.js     swaps every other icon set for the matching Material icon
 * Included from layouts/_icon_fonts.php, which every panel layout already loads, so a page is styled
 * once however it was built. Fonts and page markup are not changed.
 */
if (defined('ANGC_THEME_LOADED')) { return; }
define('ANGC_THEME_LOADED', true);
?>
<link rel="preload" as="font" type="font/woff2" crossorigin href="<?= base_url('assets/fonts/material-icons-round.woff2') ?>">
<style>@font-face{font-family:'Material Icons Round';font-style:normal;font-weight:400;font-display:block;src:url(<?= base_url('assets/fonts/material-icons-round.woff2') ?>) format('woff2');}</style>
<?php // Never flash the raw icon names (receipt_long, info...) while the icon font is still downloading. ?>
<style>html:not(.ng-mi-ready) .mi{visibility:hidden;width:1.25em;overflow:hidden}</style>
<script>(function(){var d=document.documentElement,tries=0,ok=function(){d.classList.add('ng-mi-ready')};
function load(){try{document.fonts.load('1em "Material Icons Round"').then(function(r){if(r&&r.length||document.fonts.check('1em "Material Icons Round"')){ok()}else if(++tries<6){setTimeout(load,800*tries)}},function(){if(++tries<6){setTimeout(load,800*tries)}})}catch(e){ok()}}
load();})();</script>
<?php
// Investors and brokers get the "Slate" member theme; admin and staff keep the coral theme.
$ngMember = strtolower((string) session()->get('role_name')) === 'user';
$ngCss    = (string) @file_get_contents(FCPATH . 'assets/css/' . ($ngMember ? 'angc-member.css' : 'angc-theme.css'));
?>
<?php if ($ngMember): ?><link rel="preload" as="font" type="font/woff2" crossorigin href="<?= base_url('assets/fonts/plus-jakarta-latin.woff2') ?>"><?php endif; ?>
<?php if ($ngMember): ?><script>document.body && document.body.classList.add('user-portal');</script><?php endif; ?>
<script>(function(d){d.classList.add('ng-loading');var done=function(){setTimeout(function(){d.classList.remove('ng-loading');},900);};if(d.readyState==='complete')done();else window.addEventListener('load',done);setTimeout(function(){d.classList.remove('ng-loading');},3500);})(document.documentElement);</script>
<style id="angc-theme"><?= str_replace('__BASE__', base_url(), $ngCss) ?></style>
<script src="<?= base_url('assets/js/angc-icons.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/angc-icons.js') ?>"></script>
<script src="<?= base_url('assets/js/angc-dt-mobile.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/angc-dt-mobile.js') ?>"></script>
<script src="<?= base_url('assets/js/angc-charts.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/angc-charts.js') ?>" defer></script>
<?php // Card motion (GSAP, self-hosted). The fade-up CSS below stands down while GSAP is animating. ?>
<script>(function(){var d=document.documentElement;if(window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches)return;d.classList.add('gsap-on');setTimeout(function(){d.classList.add('gsap-ready')},2500);})();</script>
<style>html.gsap-on .uds-animate,html.gsap-on .content-page .content>.container-fluid,html.gsap-on .content-page .content>.container{animation:none!important}
html.gsap-on:not(.gsap-ready) :is(.uds-card,.ds-card,.uds-hero,.uds-team-card,.uds-card-panel,.ds-card-panel,.uds-pending-payment,.content-page .card,.pp-card,.mp-proj-card,.mp-project-detail){opacity:0}</style>
<script src="<?= base_url('assets/js/vendor/gsap.min.js') ?>" defer></script>
<script src="<?= base_url('assets/js/angc-motion.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/angc-motion.js') ?>" defer></script>
<?php // Double-click guard: a button acts once, a form submits once (the server also refuses repeats). ?>
<script src="<?= base_url('assets/js/angc-once.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/angc-once.js') ?>"></script>
<style>.ng-busy{opacity:.65!important;cursor:progress!important;pointer-events:none}</style>
<?php /* Warm up the sidebar pages while the pointer rests on a link, so switching section is near-instant (Chrome / Edge; ignored elsewhere). Only plain list pages: nothing that logs out, locks, exports or changes data. */ ?>
<script type="speculationrules">{"prerender":[{"where":{"and":[{"selector_matches":"#sidebar-menu a[href^='/']"},{"not":{"href_matches":["/logout*","/lock*","*export*","*download*","*delete*","*approve*","*reject*","*cancel*","*remove*","*toggle*","*reclaim*","/api/*"]}}]},"eagerness":"moderate"}]}</script>
<?php if ($ngMember): ?>
<script>
/* Member panel: give each page banner its own pastel, chosen from the page's title. */
(function () {
  var TONES = [['pending', 'lilac'], ['approved', 'mint'], ['complet', 'blue'], ['history', 'cream'], ['reject', 'rose'], ['refund', 'cream'], ['purchase', 'blue'], ['acknowledg', 'mint'], ['payment', 'mint'], ['setting', 'lilac']];
  function tone() {
    document.querySelectorAll('.wd-hero, .ph-hero, .ack-hero, .rf-hero, .st-hero').forEach(function (h) {
      if (h.getAttribute('data-tone')) return;
      var t = ((h.querySelector('[class*="title"], h1, h2') || {}).textContent || document.title).toLowerCase(), pick = 'lilac';
      for (var i = 0; i < TONES.length; i++) { if (t.indexOf(TONES[i][0]) !== -1) { pick = TONES[i][1]; break; } }
      h.setAttribute('data-tone', pick);
    });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', tone); else tone();
  window.addEventListener('load', tone);
})();
</script>
<?php endif; ?>
<script>
/* A dialog that lives inside the page can end up underneath Bootstrap's backdrop (any ancestor with a transform,
   animation or filter traps it). Move it to <body> the moment it opens, so it is always above and clickable. */
document.addEventListener('show.bs.modal', function (e) {
  var m = e.target;
  if (m && m.classList && m.classList.contains('modal') && m.parentNode !== document.body) { document.body.appendChild(m); }
}, true);
</script>
