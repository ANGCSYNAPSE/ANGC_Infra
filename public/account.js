// Connects the static website to the member app: a Login button, or Dashboard once signed in.
// Buying happens inside the member area, so the website itself has no buy button.
// Nothing is shown unless the app answers /auth-status, so a website-only upload never links to missing pages.
// After replacing the website with a new build, add <script src="/account.js" defer></script> to its pages again.
(function () {
  fetch('/auth-status', { credentials: 'same-origin', cache: 'no-store' })
    .then(function (r) { return r.ok ? r.json() : null; })
    .then(function (status) {
      if (!status || typeof status.loggedIn !== 'boolean') return;
      var hi = document.documentElement.lang.indexOf('hi') === 0;
      var bar = document.querySelector('.hdr__end');
      if (!bar) return;
      var a = document.createElement('a');
      a.href = status.loggedIn ? '/dashboard' : '/login';
      a.textContent = status.loggedIn ? (hi ? 'डैशबोर्ड' : 'Dashboard') : (hi ? 'लॉगिन' : 'Login');
      a.className = 'btn btn--sm btn--ghost app-account';
      // Before the site's own call to action; it stays visible on phones.
      bar.insertBefore(a, bar.querySelector('.hdr__cta') || bar.querySelector('[data-menu-btn]'));
    })
    .catch(function () {});
})();
