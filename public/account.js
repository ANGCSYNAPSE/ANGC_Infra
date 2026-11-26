// Connects the static website to the member app: Login / Dashboard and "Buy a plot" buttons.
// Nothing is shown unless the app answers /auth-status, so a website-only upload never links to missing pages.
// After replacing the website with a new build, add <script src="/account.js" defer></script> to its pages again.
(function () {
  fetch('/auth-status', { credentials: 'same-origin', cache: 'no-store' })
    .then(function (r) { return r.ok ? r.json() : null; })
    .then(function (status) {
      if (!status || typeof status.loggedIn !== 'boolean') return;
      var hi = document.documentElement.lang.indexOf('hi') === 0;
      var account = status.loggedIn
        ? { href: '/dashboard', text: hi ? 'डैशबोर्ड' : 'Dashboard' }
        : { href: '/login', text: hi ? 'लॉगिन' : 'Login' };
      // "buy" is the app's signup-and-purchase page; an app without it does not send the field.
      var buy = status.buy ? { href: status.buy, text: hi ? 'प्लॉट खरीदें' : 'Buy a plot' } : null;

      function link(item, className) {
        var a = document.createElement('a');
        a.href = item.href;
        a.textContent = item.text;
        a.className = className;
        return a;
      }

      var bar = document.querySelector('.hdr__end');
      if (bar) {
        var menuButton = bar.querySelector('[data-menu-btn]');
        var before = bar.querySelector('.hdr__cta') || menuButton;
        // The account button stays visible on phones; "Buy a plot" moves into the menu there (as the site's own CTA does).
        bar.insertBefore(link(account, 'btn btn--sm btn--ghost app-account'), before);
        if (buy) bar.insertBefore(link(buy, 'btn btn--sm btn--ghost hdr__cta'), before);
      }
      var menu = document.querySelector('[data-menu]');
      if (menu) {
        var cta = menu.querySelector('.btn');
        if (buy) menu.insertBefore(link(buy, 'btn btn--ghost'), cta);
      }
      // A buy button beside the first call to action on the project that is on sale.
      var actions = /\/(projects\/nivara-grand|plots)\/?$/.test(location.pathname) && document.querySelector('main .actions');
      if (buy && actions) actions.appendChild(link(buy, 'btn btn--ghost'));
    })
    .catch(function () {});
})();
