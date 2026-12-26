<?php
/**
 * Cookie consent — DPDP Act, 2023 compliant.
 * Self-contained (own CSS/JS, namespaced .gsipl-cc-*), safe to include on both
 * the marketing site (frontend/footer.php) and the web app (layouts/footer.php).
 *
 * Two surfaces:
 *   1. First-visit banner (Accept all / Reject / Manage preferences)
 *   2. Preferences modal with per-category toggles — opened by gsiplCookiePrefs()
 *      (the footer "Cookie Preferences" links call this).
 *
 * Granular consent is stored as JSON in the `gsipl_cookie_consent` cookie for 12
 * months. Other scripts can read the cookie or listen for the `gsipl:cookieconsent`
 * event before loading non-essential tags.
 */
?>
<!-- Banner (compact corner card) -->
<div id="gsiplCookie" class="gsipl-cc" role="dialog" aria-live="polite" aria-label="Cookie consent" hidden>
  <div class="gsipl-cc-card">
    <div class="gsipl-cc-head">
      <span class="gsipl-cc-ico" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
          <path d="M12 2a10 10 0 1 0 10 10 4 4 0 0 1-5-5 4 4 0 0 1-5-5z"/>
          <circle cx="9" cy="10" r="1" fill="currentColor" stroke="none"/>
          <circle cx="14" cy="15" r="1" fill="currentColor" stroke="none"/>
          <circle cx="16" cy="10" r="1" fill="currentColor" stroke="none"/>
        </svg>
      </span>
      <h4 class="gsipl-cc-title">Your privacy matters</h4>
    </div>
    <p class="gsipl-cc-text">
      In line with the DPDP Act, 2023, we use essential cookies to run the site and&mdash;with your consent&mdash;cookies
      to improve your experience and analyse traffic. See our <a href="<?= site_url('privacy') ?>">Privacy Policy</a>
      &amp; <a href="<?= site_url('cookie-policy') ?>">Cookie Policy</a>.
    </p>
    <div class="gsipl-cc-actions">
      <button type="button" class="gsipl-cc-btn gsipl-cc-accept" data-cc-accept-all>Accept All</button>
      <button type="button" class="gsipl-cc-btn gsipl-cc-close" data-cc-reject>Reject</button>
    </div>
    <button type="button" class="gsipl-cc-manage" data-cc-manage>Manage preferences</button>
  </div>
</div>

<!-- Preferences modal -->
<div id="gsiplCookieModal" class="gsipl-cm" role="dialog" aria-modal="true" aria-labelledby="gsiplCmTitle" hidden>
  <div class="gsipl-cm-overlay" data-cc-dismiss></div>
  <div class="gsipl-cm-card" role="document">
    <button type="button" class="gsipl-cm-x" aria-label="Close" data-cc-dismiss>&times;</button>
    <h3 id="gsiplCmTitle" class="gsipl-cm-title">Cookie Preferences</h3>
    <p class="gsipl-cm-intro">
      Choose which cookies you allow. Strictly necessary cookies are always on because the site cannot work without
      them. See our <a href="<?= site_url('cookie-policy') ?>">Cookie Policy</a> for details.
    </p>

    <div class="gsipl-cm-list">
      <div class="gsipl-cm-row">
        <label class="gsipl-cm-switch">
          <input type="checkbox" checked disabled data-cat="necessary">
          <span class="gsipl-cm-slider"></span>
        </label>
        <div>
          <div class="gsipl-cm-h">Strictly necessary <span class="gsipl-cm-always">Always on</span></div>
          <p class="gsipl-cm-d">Required for secure log-in, account access, forms and payments.</p>
        </div>
      </div>
      <div class="gsipl-cm-row">
        <label class="gsipl-cm-switch">
          <input type="checkbox" data-cat="functional">
          <span class="gsipl-cm-slider"></span>
        </label>
        <div>
          <div class="gsipl-cm-h">Functional</div>
          <p class="gsipl-cm-d">Remember your choices (such as language or region) for a more personalised experience.</p>
        </div>
      </div>
      <div class="gsipl-cm-row">
        <label class="gsipl-cm-switch">
          <input type="checkbox" data-cat="analytics">
          <span class="gsipl-cm-slider"></span>
        </label>
        <div>
          <div class="gsipl-cm-h">Analytics &amp; performance</div>
          <p class="gsipl-cm-d">Help us understand how the site is used so we can improve it.</p>
        </div>
      </div>
      <div class="gsipl-cm-row">
        <label class="gsipl-cm-switch">
          <input type="checkbox" data-cat="advertising">
          <span class="gsipl-cm-slider"></span>
        </label>
        <div>
          <div class="gsipl-cm-h">Advertising</div>
          <p class="gsipl-cm-d">Make ads more relevant and measure campaigns. May involve partners such as Google.</p>
        </div>
      </div>
    </div>

    <div class="gsipl-cm-actions">
      <button type="button" class="gsipl-cc-btn gsipl-cc-close" data-cc-reject>Reject All</button>
      <button type="button" class="gsipl-cc-btn gsipl-cc-save" data-cc-save>Save Preferences</button>
      <button type="button" class="gsipl-cc-btn gsipl-cc-accept" data-cc-accept-all>Accept All</button>
    </div>
  </div>
</div>

<style>
.gsipl-cc,.gsipl-cm{font-family:system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;box-sizing:border-box}
.gsipl-cc *,.gsipl-cc *::before,.gsipl-cc *::after,.gsipl-cm *,.gsipl-cm *::before,.gsipl-cm *::after{box-sizing:border-box}
.gsipl-cc[hidden],.gsipl-cm[hidden]{display:none}

/* Banner — compact corner card */
.gsipl-cc{position:fixed;left:22px;bottom:22px;z-index:99998;width:min(400px,calc(100vw - 32px))}
.gsipl-cc-card{background:#fff;color:#1f2b38;border:1px solid #e6ebf1;border-radius:16px;
  box-shadow:0 22px 60px rgba(15,44,71,.3);padding:22px 22px 18px}
.gsipl-cc-head{display:flex;align-items:center;gap:11px;margin-bottom:11px}
.gsipl-cc-ico{flex:0 0 auto;width:38px;height:38px;border-radius:11px;background:rgba(226, 184, 77,.18);
  color:#173e62;display:flex;align-items:center;justify-content:center}
.gsipl-cc-title{margin:0;font-size:1.08rem;font-weight:700;color:#080808;line-height:1.2}
.gsipl-cc-text{margin:0 0 16px;font-size:.85rem;line-height:1.6;color:#475569}
.gsipl-cc a,.gsipl-cm a{color:#6b4a0f;font-weight:600;text-decoration:none}
.gsipl-cc a:hover,.gsipl-cm a:hover{text-decoration:underline}
.gsipl-cc-actions{display:flex;gap:10px}
.gsipl-cc-btn{font:inherit;font-size:.82rem;font-weight:700;letter-spacing:.02em;cursor:pointer;
  padding:12px 18px;border-radius:9px;border:1px solid transparent;transition:.2s;white-space:nowrap}
.gsipl-cc-actions .gsipl-cc-btn{flex:1;text-align:center}
.gsipl-cc-accept{background:#e2b84d;color:#080808;border-color:#e2b84d}
.gsipl-cc-accept:hover{background:#8a6414}
.gsipl-cc-close{background:#eef2f6;color:#334155;border-color:#e2e8f0}
.gsipl-cc-close:hover{background:#e2e8f0}
.gsipl-cc-save{background:#2f7d32;color:#fff;border-color:#2f7d32}
.gsipl-cc-save:hover{background:#276627}
.gsipl-cc-manage{display:block;width:100%;text-align:center;margin-top:12px;background:none;border:none;
  color:#64748b;font:inherit;font-size:.8rem;font-weight:600;cursor:pointer;text-decoration:underline;padding:5px}
.gsipl-cc-manage:hover{color:#173e62}
.gsipl-cc-btn:focus-visible,.gsipl-cc-manage:focus-visible{outline:2px solid #b6df00;outline-offset:2px}

/* Modal */
.gsipl-cm{position:fixed;inset:0;z-index:99999;display:flex;align-items:center;justify-content:center;padding:16px}
.gsipl-cm-overlay{position:absolute;inset:0;background:rgba(10,20,30,.55)}
.gsipl-cm-card{position:relative;background:#fff;color:#1f2b38;width:min(560px,100%);max-height:90vh;overflow:auto;
  border-radius:16px;box-shadow:0 30px 80px rgba(10,20,30,.5);padding:28px 26px}
.gsipl-cm-x{position:absolute;top:12px;right:16px;background:none;border:none;font-size:1.7rem;line-height:1;
  color:#94a3b8;cursor:pointer;padding:4px 8px}
.gsipl-cm-x:hover{color:#334155}
.gsipl-cm-title{margin:0 0 6px;font-size:1.35rem;font-weight:700;color:#080808}
.gsipl-cm-intro{margin:0 0 18px;font-size:.88rem;line-height:1.6;color:#475569}
.gsipl-cm-list{display:flex;flex-direction:column;gap:2px}
.gsipl-cm-row{display:flex;gap:16px;align-items:flex-start;padding:16px 0;border-top:1px solid #eef2f6}
.gsipl-cm-h{font-size:.98rem;font-weight:700;color:#1f2b38;display:flex;align-items:center;gap:8px}
.gsipl-cm-always{font-size:.66rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:#2f7d32;
  background:rgba(47,125,50,.1);padding:2px 8px;border-radius:100px}
.gsipl-cm-d{margin:4px 0 0;font-size:.83rem;line-height:1.55;color:#64748b}
.gsipl-cm-switch{position:relative;flex:0 0 auto;width:44px;height:24px;margin-top:2px}
.gsipl-cm-switch input{position:absolute;opacity:0;width:100%;height:100%;margin:0;cursor:pointer}
.gsipl-cm-slider{position:absolute;inset:0;background:#cbd5e1;border-radius:100px;transition:.2s}
.gsipl-cm-slider::before{content:"";position:absolute;height:18px;width:18px;left:3px;top:3px;background:#fff;
  border-radius:50%;transition:.2s;box-shadow:0 1px 3px rgba(0,0,0,.3)}
.gsipl-cm-switch input:checked+.gsipl-cm-slider{background:#e2b84d}
.gsipl-cm-switch input:checked+.gsipl-cm-slider::before{transform:translateX(20px)}
.gsipl-cm-switch input:disabled+.gsipl-cm-slider{background:#9db5c9;cursor:not-allowed}
.gsipl-cm-switch input:focus-visible+.gsipl-cm-slider{outline:2px solid #b6df00;outline-offset:2px}
.gsipl-cm-actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:22px;padding-top:18px;border-top:1px solid #eef2f6}
.gsipl-cm-actions .gsipl-cc-btn{flex:1;text-align:center;padding:12px 14px}

@media (max-width:520px){
  .gsipl-cc{left:12px;right:12px;bottom:12px;width:auto}
}
@media (max-width:760px){
  .gsipl-cm-actions{flex-direction:column}
}
@media (prefers-reduced-motion:reduce){.gsipl-cc-btn,.gsipl-cm-slider,.gsipl-cm-slider::before{transition:none}}
</style>

<script>
(function(){
  var NAME='gsipl_cookie_consent', DAYS=365;
  var banner=document.getElementById('gsiplCookie'), modal=document.getElementById('gsiplCookieModal');
  if(!banner||!modal) return;
  var CATS=['functional','analytics','advertising'];
  var toggles=modal.querySelectorAll('input[data-cat]');

  function getCookie(n){return document.cookie.split('; ').reduce(function(a,c){var p=c.split('=');return p[0]===n?decodeURIComponent(p[1]):a;},'');}
  function setCookie(n,v,d){var e=new Date();e.setTime(e.getTime()+d*864e5);
    document.cookie=n+'='+encodeURIComponent(v)+';expires='+e.toUTCString()+';path=/;SameSite=Lax';}
  function readPrefs(){
    try{var p=JSON.parse(getCookie(NAME)); if(p&&typeof p==='object') return p;}catch(e){}
    return null;
  }
  function save(prefs){
    prefs.necessary=true; prefs.v=1; prefs.t=Math.floor(Date.now()/1000);
    setCookie(NAME,JSON.stringify(prefs),DAYS);
    try{document.dispatchEvent(new CustomEvent('gsipl:cookieconsent',{detail:prefs}));}catch(e){}
  }
  function showBanner(){banner.hidden=false;}
  function hideBanner(){banner.hidden=true;}
  function openModal(){
    var p=readPrefs()||{};
    toggles.forEach(function(t){var c=t.getAttribute('data-cat'); if(c!=='necessary') t.checked=!!p[c];});
    modal.hidden=false; document.documentElement.style.overflow='hidden';
    var first=modal.querySelector('input:not([disabled])'); if(first) first.focus();
  }
  function closeModal(){modal.hidden=true; document.documentElement.style.overflow='';}

  function acceptAll(){var p={}; CATS.forEach(function(c){p[c]=true;}); save(p); hideBanner(); closeModal();}
  function rejectAll(){var p={}; CATS.forEach(function(c){p[c]=false;}); save(p); hideBanner(); closeModal();}
  function saveChoices(){
    var p={}; toggles.forEach(function(t){var c=t.getAttribute('data-cat'); if(c!=='necessary') p[c]=t.checked;});
    save(p); hideBanner(); closeModal();
  }

  // Public: footer "Cookie Preferences" links call this to open the settings modal.
  window.gsiplCookiePrefs=function(){openModal();return false;};

  banner.querySelectorAll('[data-cc-accept-all]').forEach(function(b){b.addEventListener('click',acceptAll);});
  banner.querySelector('[data-cc-reject]').addEventListener('click',rejectAll);
  banner.querySelector('[data-cc-manage]').addEventListener('click',openModal);
  modal.querySelectorAll('[data-cc-accept-all]').forEach(function(b){b.addEventListener('click',acceptAll);});
  modal.querySelectorAll('[data-cc-reject]').forEach(function(b){b.addEventListener('click',rejectAll);});
  modal.querySelector('[data-cc-save]').addEventListener('click',saveChoices);
  modal.querySelectorAll('[data-cc-dismiss]').forEach(function(b){b.addEventListener('click',closeModal);});
  document.addEventListener('keydown',function(e){if(e.key==='Escape'&&!modal.hidden)closeModal();});

  // First visit (no stored choice) → show the banner.
  if(!readPrefs()) showBanner();
})();
</script>
