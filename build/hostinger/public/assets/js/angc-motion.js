/* Card motion with GSAP (assets/js/vendor/gsap.min.js, self-hosted).
   - cards rise in with a short stagger when a page opens
   - money / count figures on the dashboards count up to their real value (the text is restored exactly at the end)
   - the income bars grow from the baseline
   Nothing runs for people who ask for reduced motion, and every tween ends on the element's normal state. */
(function () {
    'use strict';
    var root = document.documentElement;
    var reveal = function () { root.classList.add('gsap-ready'); };   // cards are hidden only until this runs (2.5s fallback in _theme.php)
    if (!window.gsap) { reveal(); return; }
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduce) { reveal(); return; }
    var gsap = window.gsap;
    root.classList.add('gsap-on');   // the CSS fade-ups stand down while GSAP animates

    var CARDS = [
        '.uds-card', '.ds-card', '.uds-hero', '.uds-team-card', '.uds-card-panel', '.ds-card-panel', '.uds-pending-payment',
        '.content-page .card', '.pp-card', '.mp-proj-card', '.mp-project-detail'
    ].join(',');

    function visibleCards() {
        var seen = [];
        document.querySelectorAll(CARDS).forEach(function (el) {
            if (el.closest('.modal, .dropdown-menu, [hidden], .d-none')) return;
            if (seen.some(function (p) { return p.contains(el); })) return;   // animate the outer card only
            if (el.offsetParent === null) return;
            seen.push(el);
        });
        return seen.slice(0, 40);
    }

    // ₹97,43,000.00 / 1,26,630 / 300 -> counts up, then the original text is put back untouched.
    function countUp(el) {
        if (el.dataset.ngCounted) return;
        var txt = (el.textContent || '').trim();
        var m = txt.match(/^([^\d-]*)(-?[\d,]+(?:\.\d+)?)(.*)$/);
        if (!m) return;
        var target = parseFloat(m[2].replace(/,/g, ''));
        if (!isFinite(target) || target === 0) return;
        var decimals = (m[2].split('.')[1] || '').length;
        var indian = /\d,\d\d,\d/.test(m[2]) || target >= 100000;
        el.dataset.ngCounted = '1';
        var o = { v: 0 };
        gsap.to(o, {
            v: target, duration: 1.2, ease: 'power2.out', delay: 0.15,
            onUpdate: function () {
                el.textContent = m[1] + o.v.toLocaleString(indian ? 'en-IN' : 'en-US', {
                    minimumFractionDigits: decimals, maximumFractionDigits: decimals
                }) + m[3];
            },
            onComplete: function () { el.textContent = txt; }
        });
    }

    function run() {
        var cards = visibleCards();
        if (cards.length) {
            gsap.fromTo(cards,
                { autoAlpha: 0, y: 26, scale: 0.985 },
                { autoAlpha: 1, y: 0, scale: 1, duration: 0.65, ease: 'power3.out', stagger: 0.06, clearProps: 'transform,opacity,visibility' });
        }
        reveal();   // GSAP now holds every card at its start state, so the CSS hide can go

        document.querySelectorAll('.uds-kpi-value, .ds-kpi-value, .uds-metric-val, .ds-metric-val, .uds-hero-vol > span').forEach(countUp);

        var bars = document.querySelectorAll('.ng-bars .ng-bar');
        if (bars.length) {
            gsap.from(bars, { scaleY: 0, transformOrigin: '50% 100%', duration: 0.7, ease: 'back.out(1.6)', stagger: 0.04, delay: 0.3, clearProps: 'transform' });
        }
        var months = document.querySelectorAll('.ng-months > span');
        if (months.length) {
            gsap.from(months, { autoAlpha: 0, y: 4, duration: 0.4, stagger: 0.03, delay: 0.5, clearProps: 'opacity,visibility,transform' });
        }
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', run); else run();
})();
