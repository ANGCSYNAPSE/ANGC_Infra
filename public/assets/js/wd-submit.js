/**
 * Withdrawal modals: submit over fetch with a loader, then close the modal,
 * confirm with a toast and refresh. A plain form POST left the modal open
 * whenever the response was a file download (the page never navigated).
 */
(function () {
    function toast(message, type) {
        var host = document.getElementById('wd-toast-host');
        if (!host) {
            host = document.createElement('div');
            host.id = 'wd-toast-host';
            host.style.cssText = 'position:fixed;top:18px;right:18px;z-index:11000;display:flex;flex-direction:column;gap:10px;max-width:380px;';
            document.body.appendChild(host);
        }
        var t = document.createElement('div');
        var colour = {success: '#15803d', danger: '#b91c1c', warning: '#b45309'}[type] || '#0f172a';
        t.style.cssText = 'color:#fff;border-radius:12px;padding:14px 16px;font:600 13px/1.4 "DM Sans",sans-serif;box-shadow:0 14px 36px rgba(15,23,42,.28);background:' + colour;
        t.textContent = message;
        host.appendChild(t);
        setTimeout(function () { t.remove(); }, 6000);
    }

    function setBusy(form, busy) {
        var btn = form.querySelector('button[type="submit"]');
        if (!btn) return;
        if (busy) {
            btn.dataset.html = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Processing…';
        } else {
            btn.disabled = false;
            if (btn.dataset.html) btn.innerHTML = btn.dataset.html;
        }
        form.querySelectorAll('button[data-bs-dismiss]').forEach(function (b) { b.disabled = busy; });
    }

    function saveBlob(blob, name) {
        var url = URL.createObjectURL(blob);
        var a = document.createElement('a');
        a.href = url; a.download = name || 'receipt.pdf';
        document.body.appendChild(a); a.click(); a.remove();
        setTimeout(function () { URL.revokeObjectURL(url); }, 4000);
    }

    window.wdAjaxForm = function (formId, modalId, successText) {
        var form = document.getElementById(formId);
        if (!form) return;
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (!form.checkValidity()) { form.reportValidity(); return; }
            if (form.dataset.busy === '1') return;
            form.dataset.busy = '1';
            setBusy(form, true);
            // "manual": the server's redirect carries its flash message to the
            // next page load (our reload) instead of being eaten by this fetch.
            // getAttribute, not form.action: the pending form has a field named
            // "action" (the Approve / Reject select), which shadows the property,
            // so form.action was that element and the POST went to
            // "/[object HTMLSelectElement]" — answered 400 by the router.
            var url = form.getAttribute('action') || location.href;
            fetch(url, {method: 'POST', body: new FormData(form), credentials: 'same-origin', redirect: 'manual',
                                headers: {'X-Requested-With': 'XMLHttpRequest'}})
                .then(function (res) {
                    var disp = res.headers.get('Content-Disposition') || '';
                    if (res.type !== 'opaqueredirect' && !res.ok) throw new Error('Server error (' + res.status + ')');
                    if (/attachment/i.test(disp)) {
                        var m = /filename="?([^";]+)"?/i.exec(disp);
                        return res.blob().then(function (b) { saveBlob(b, m && m[1]); });
                    }
                })
                .then(function () {
                    // successText may be a function(form) -> {text, type} so the
                    // toast can match the action taken (a rejection is red).
                    var t = typeof successText === 'function' ? successText(form) : {text: successText, type: 'success'};
                    try { sessionStorage.setItem('wdToast', JSON.stringify(t)); } catch (e) {}
                    var el = document.getElementById(modalId);
                    var inst = el && window.bootstrap && bootstrap.Modal.getInstance(el);
                    if (inst) inst.hide();
                    setTimeout(function () { location.reload(); }, 450);
                })
                .catch(function (err) {
                    form.dataset.busy = '0';
                    setBusy(form, false);
                    toast('Could not submit: ' + err.message + '. Please try again.', 'danger');
                });
        });
    };

    document.addEventListener('DOMContentLoaded', function () {
        var shown = false;
        try {
            var raw = sessionStorage.getItem('wdToast');
            if (raw) {
                sessionStorage.removeItem('wdToast');
                var t;
                try { t = JSON.parse(raw); } catch (e) { t = {text: raw, type: 'success'}; }
                if (t && t.text) { toast(t.text, t.type || 'success'); shown = true; }
            }
        } catch (e) {}
        var flash = window.WD_FLASH || {};
        if (flash.error) toast(flash.error, 'danger');
        else if (flash.success && !shown) toast(flash.success, 'success');   // one toast per action, not two
        (flash.errors || []).forEach(function (m) { toast(m, 'danger'); });
    });
})();
