/* Double-click guard (page side). The server refuses repeats too (App\Filters\DuplicateSubmitFilter);
   this keeps people from sending them in the first place and shows that the click registered.
   - the second click of a double-click on a button or button-styled link is ignored
   - a form submits once; its submit buttons show as busy until the next page loads
     (released again after 10 s, or when the browser returns to the page from history)
   Opt out: data-allow-dblclick on a button / container, data-allow-resubmit on a form. */
(function () {
    'use strict';
    var BTN = 'button, input[type=submit], input[type=button], a.btn, [role=button]';

    document.addEventListener('click', function (e) {
        if (e.detail < 2) return;
        var b = e.target && e.target.closest ? e.target.closest(BTN) : null;
        if (!b || b.closest('[data-allow-dblclick]')) return;
        e.preventDefault();
        e.stopImmediatePropagation();
    }, true);

    function release(form) {
        delete form.dataset.ngSubmitting;
        form.querySelectorAll('.ng-busy').forEach(function (b) {
            b.classList.remove('ng-busy');
            if (b.dataset.ngWasDisabled !== '1') b.disabled = false;
            delete b.dataset.ngWasDisabled;
        });
    }

    document.addEventListener('submit', function (e) {
        var f = e.target;
        if (!(f instanceof HTMLFormElement) || f.hasAttribute('data-allow-resubmit')) return;
        if (f.dataset.ngSubmitting === '1') {         // already on its way
            e.preventDefault();
            e.stopImmediatePropagation();
            return;
        }
        if (e.defaultPrevented) return;               // validation failed, or a script handles it itself
        f.dataset.ngSubmitting = '1';
        // after the form data is collected, so a clicked submit button's name/value is still sent
        setTimeout(function () {
            // This listener is registered early, so a page's own submit handler (often an AJAX one bound
            // later on the document) can still cancel the submit after it ran. Then nothing is leaving:
            // do not lock the form, or a validation error would leave it unusable.
            if (e.defaultPrevented) { release(f); return; }
            f.querySelectorAll('button[type=submit], button:not([type]), input[type=submit]').forEach(function (b) {
                b.dataset.ngWasDisabled = b.disabled ? '1' : '0';
                b.disabled = true;
                b.classList.add('ng-busy');
            });
        }, 0);
        setTimeout(function () { release(f); }, 10000);
    });

    window.addEventListener('pageshow', function () {
        document.querySelectorAll('form[data-ng-submitting]').forEach(release);
    });
})();
