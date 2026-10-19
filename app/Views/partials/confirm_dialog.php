<?php
/**
 * Shared confirmation dialog — replaces the browser's native confirm().
 *
 * Self-contained on purpose: plain CSS + vanilla JS, no Bootstrap JS and no
 * jQuery, so the same component works in the Bootstrap admin views and in the
 * `pp-*` plot screens without either loading extra dependencies.
 *
 * Two ways to use it:
 *
 *  1. Declarative — the usual case. Put the attributes on a link, button or
 *     form and it is intercepted automatically:
 *
 *       <a href="/delete/9"
 *          data-confirm="Delete plot A-001? This cannot be undone."
 *          data-confirm-title="Delete plot"
 *          data-confirm-tone="danger"
 *          data-confirm-ok="Delete">…</a>
 *
 *     On a <form> the submit is held until the user confirms.
 *
 *  2. Programmatic — when you need to decide in JS:
 *
 *       const ok = await gsConfirm({ title, message, detail, tone, okLabel });
 *
 * Tones: danger (destructive) · warning (caution) · primary (neutral/default).
 */

// Safe to include more than once per request (layout + individual views):
// render the markup only the first time.
if (defined('GSC_DIALOG_RENDERED')) { return; }
define('GSC_DIALOG_RENDERED', true);
?>
<style>
  .gsc-backdrop {
      position: fixed; inset: 0; z-index: 20000;
      background: rgba(15, 23, 42, .55);
      -webkit-backdrop-filter: blur(3px); backdrop-filter: blur(3px);
      display: flex; align-items: center; justify-content: center; padding: 20px;
      opacity: 0; transition: opacity .16s ease;
  }
  .gsc-backdrop.is-open { opacity: 1; }

  .gsc-dialog {
      background: #fff; border-radius: 16px; width: 100%; max-width: 440px;
      box-shadow: 0 24px 60px rgba(15, 23, 42, .28), 0 4px 12px rgba(15, 23, 42, .12);
      padding: 26px 26px 20px;
      transform: translateY(8px) scale(.985); transition: transform .16s ease;
      font-family: inherit;
  }
  .gsc-backdrop.is-open .gsc-dialog { transform: none; }

  .gsc-icon {
      width: 46px; height: 46px; border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      font-size: 1.35rem; margin-bottom: 15px; line-height: 1;
  }
  .gsc-icon.danger  { background: #fee2e2; color: #dc2626; }
  .gsc-icon.warning { background: #fef3c7; color: #b45309; }
  .gsc-icon.primary { background: #e0e7ff; color: #4f46e5; }

  .gsc-title { font-size: 1.08rem; font-weight: 700; color: #0f172a; margin: 0 0 7px; letter-spacing: -.01em; }
  .gsc-msg   { font-size: .88rem; line-height: 1.6; color: #475569; margin: 0; }
  .gsc-detail {
      margin-top: 13px; padding: 11px 13px; border-radius: 9px;
      background: #f8fafc; border: 1px solid #e8edf5;
      font-size: .8rem; line-height: 1.6; color: #64748b;
  }

  .gsc-actions { display: flex; justify-content: flex-end; gap: 9px; margin-top: 22px; flex-wrap: wrap; }
  .gsc-btn {
      border: none; border-radius: 9px; padding: 10px 18px; font-size: .87rem;
      font-weight: 700; cursor: pointer; font-family: inherit; transition: .15s;
  }
  .gsc-btn-cancel { background: #fff; color: #475569; border: 1.5px solid #d9e0ea; }
  .gsc-btn-cancel:hover { background: #f1f5f9; color: #0f172a; }
  .gsc-btn-ok { color: #fff; }
  .gsc-btn-ok.danger  { background: #dc2626; } .gsc-btn-ok.danger:hover  { background: #b91c1c; }
  .gsc-btn-ok.warning { background: #d97706; } .gsc-btn-ok.warning:hover { background: #b45309; }
  .gsc-btn-ok.primary { background: #4f46e5; } .gsc-btn-ok.primary:hover { background: #4338ca; }
  .gsc-btn:focus-visible { outline: 3px solid rgba(79,70,229,.35); outline-offset: 2px; }

  /* ── Toasts (replace native alert()) ───────────────────────────────── */
  .gst-wrap {
      position: fixed; top: 18px; right: 18px; z-index: 20050;
      display: flex; flex-direction: column; gap: 10px;
      max-width: min(380px, calc(100vw - 36px));
  }
  .gst {
      display: flex; align-items: flex-start; gap: 10px;
      background: #fff; border-radius: 12px; padding: 13px 14px;
      box-shadow: 0 12px 32px rgba(15,23,42,.18), 0 2px 6px rgba(15,23,42,.08);
      border-left: 4px solid #4f46e5;
      font-size: .86rem; line-height: 1.55; color: #1f2937;
      opacity: 0; transform: translateX(14px); transition: opacity .18s ease, transform .18s ease;
  }
  .gst.is-in { opacity: 1; transform: none; }
  .gst.danger  { border-left-color: #dc2626; }
  .gst.warning { border-left-color: #d97706; }
  .gst.success { border-left-color: #059669; }
  .gst-ico { flex: 0 0 auto; width: 20px; height: 20px; border-radius: 50%; margin-top: 1px;
             display: flex; align-items: center; justify-content: center; font-size: .74rem;
             font-weight: 700; color: #fff; background: #4f46e5; }
  .gst.danger  .gst-ico { background: #dc2626; }
  .gst.warning .gst-ico { background: #d97706; }
  .gst.success .gst-ico { background: #059669; }
  .gst-body { flex: 1; min-width: 0; word-wrap: break-word; white-space: pre-line; }
  .gst-x { border: none; background: none; color: #94a3b8; cursor: pointer; font-size: 1.05rem;
           line-height: 1; padding: 0 2px; }
  .gst-x:hover { color: #475569; }

  @media (prefers-reduced-motion: reduce) {
      .gsc-backdrop, .gsc-dialog, .gst { transition: none; }
  }
</style>

<script>
"use strict";
(function () {
    if (window.gsConfirm) { return; }          // include once, even if included twice

    var ICONS = { danger: '⚠', warning: '!', primary: '?' };

    function build(opts) {
        var tone = ['danger', 'warning', 'primary'].indexOf(opts.tone) >= 0 ? opts.tone : 'primary';

        var back = document.createElement('div');
        back.className = 'gsc-backdrop';
        back.setAttribute('role', 'dialog');
        back.setAttribute('aria-modal', 'true');

        var dlg = document.createElement('div');
        dlg.className = 'gsc-dialog';

        var icon = document.createElement('div');
        icon.className = 'gsc-icon ' + tone;
        icon.textContent = ICONS[tone];
        dlg.appendChild(icon);

        if (opts.title) {
            var h = document.createElement('h3');
            h.className = 'gsc-title';
            h.textContent = opts.title;
            dlg.appendChild(h);
        }

        var p = document.createElement('p');
        p.className = 'gsc-msg';
        p.textContent = opts.message || 'Are you sure?';
        dlg.appendChild(p);

        if (opts.detail) {
            var d = document.createElement('div');
            d.className = 'gsc-detail';
            d.textContent = opts.detail;
            dlg.appendChild(d);
        }

        var acts   = document.createElement('div'); acts.className = 'gsc-actions';
        var cancel = document.createElement('button');
        cancel.type = 'button'; cancel.className = 'gsc-btn gsc-btn-cancel';
        cancel.textContent = opts.cancelLabel || 'Cancel';
        var ok = document.createElement('button');
        ok.type = 'button'; ok.className = 'gsc-btn gsc-btn-ok ' + tone;
        ok.textContent = opts.okLabel || 'Confirm';
        // hideCancel: an acknowledge-only dialog, for telling someone something
        // rather than asking them. Without it an error modal offers a "Cancel"
        // that cancels nothing.
        if (!opts.hideCancel) { acts.appendChild(cancel); }
        acts.appendChild(ok);
        dlg.appendChild(acts);

        back.appendChild(dlg);
        return { back: back, ok: ok, cancel: cancel };
    }

    /** Promise<boolean> — resolves true only when the user confirms. */
    window.gsConfirm = function (opts) {
        opts = opts || {};
        return new Promise(function (resolve) {
            var el = build(opts);
            var prevFocus = document.activeElement;
            document.body.appendChild(el.back);
            document.body.style.overflow = 'hidden';
            requestAnimationFrame(function () { el.back.classList.add('is-open'); });
            el.ok.focus();

            function close(result) {
                el.back.classList.remove('is-open');
                document.removeEventListener('keydown', onKey, true);
                setTimeout(function () {
                    el.back.remove();
                    document.body.style.overflow = '';
                    if (prevFocus && prevFocus.focus) { prevFocus.focus(); }
                    resolve(result);
                }, 160);
            }
            function onKey(e) {
                if (e.key === 'Escape') { e.preventDefault(); close(false); }
                else if (e.key === 'Enter' && document.activeElement !== el.cancel) { e.preventDefault(); close(true); }
                else if (e.key === 'Tab') {
                    // simple focus trap between the two buttons
                    e.preventDefault();
                    var next = (document.activeElement === el.ok && el.cancel.parentNode) ? el.cancel : el.ok;
                    next.focus();
                }
            }

            el.ok.addEventListener('click', function () { close(true); });
            el.cancel.addEventListener('click', function () { close(false); });
            el.back.addEventListener('mousedown', function (e) { if (e.target === el.back) { close(false); } });
            document.addEventListener('keydown', onKey, true);
        });
    };

    // ── Toasts — a readable, non-blocking replacement for alert() ────────────
    var TICONS = { danger: '!', warning: '!', success: '✓', info: 'i' };

    function toastWrap() {
        var w = document.querySelector('.gst-wrap');
        if (!w) { w = document.createElement('div'); w.className = 'gst-wrap'; document.body.appendChild(w); }
        return w;
    }

    /**
     * gsAlert(message, tone, ms) — tone: info | success | warning | danger.
     * Returns the toast element. Errors stay longer and are dismissible.
     */
    window.gsAlert = function (message, tone, ms) {
        tone = TICONS[tone] ? tone : 'info';
        var t = document.createElement('div');
        t.className = 'gst ' + tone;
        t.setAttribute('role', tone === 'danger' ? 'alert' : 'status');

        var ico = document.createElement('span');
        ico.className = 'gst-ico'; ico.textContent = TICONS[tone];
        var body = document.createElement('div');
        body.className = 'gst-body'; body.textContent = String(message);
        var x = document.createElement('button');
        x.type = 'button'; x.className = 'gst-x'; x.setAttribute('aria-label', 'Dismiss'); x.innerHTML = '&times;';

        t.appendChild(ico); t.appendChild(body); t.appendChild(x);
        toastWrap().appendChild(t);
        requestAnimationFrame(function () { t.classList.add('is-in'); });

        var timer = null;
        function kill() {
            if (timer) { clearTimeout(timer); }
            t.classList.remove('is-in');
            setTimeout(function () { t.remove(); }, 200);
        }
        x.addEventListener('click', kill);
        var life = ms || (tone === 'danger' ? 8000 : 5000);
        timer = setTimeout(kill, life);

        return t;
    };

    // Replace the browser's alert() everywhere. alert() returns nothing, so a
    // toast is a safe drop-in — unlike confirm(), which is synchronous and
    // returns a boolean, and therefore must be converted per call site.
    window.alert = function (message) { window.gsAlert(message, 'info'); };

    // ── Declarative interception: [data-confirm] on links, buttons and forms ──
    function optsFrom(el) {
        return {
            message:     el.getAttribute('data-confirm'),
            title:       el.getAttribute('data-confirm-title') || 'Please confirm',
            detail:      el.getAttribute('data-confirm-detail') || '',
            tone:        el.getAttribute('data-confirm-tone') || 'primary',
            okLabel:     el.getAttribute('data-confirm-ok') || 'Confirm',
            cancelLabel: el.getAttribute('data-confirm-cancel') || 'Cancel'
        };
    }

    document.addEventListener('click', function (e) {
        var el = e.target.closest('[data-confirm]');
        if (!el || el.tagName === 'FORM' || el.dataset.gscGo === '1') { return; }
        e.preventDefault();
        e.stopPropagation();
        gsConfirm(optsFrom(el)).then(function (ok) {
            if (!ok) { return; }
            el.dataset.gscGo = '1';                 // let the real action through next time
            if (el.tagName === 'A') { window.location.href = el.href; }
            else { el.click(); }
            delete el.dataset.gscGo;
        });
    }, true);

    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (!form.matches('[data-confirm]') || form.dataset.gscGo === '1') { return; }
        e.preventDefault();
        gsConfirm(optsFrom(form)).then(function (ok) {
            if (!ok) { return; }
            form.dataset.gscGo = '1';
            form.submit();
        });
    }, true);
})();
</script>
