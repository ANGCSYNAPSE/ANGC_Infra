/* Dashboard charts drawn from real data.
   .ng-line-data  : data-values = 12 monthly amounts (Jan..Dec) -> a smooth running-total line that only climbs,
                    ending at the current month with a marker, month letters underneath, exact amounts on hover.
   The bar strip (.ng-bars) is rendered by the server from real figures; nothing here invents data. */
(function () {
  'use strict';
  var NS = 'http://www.w3.org/2000/svg';
  var H = 64, PAD_TOP = 14, PAD_BOTTOM = 8;
  var ACCENT = (getComputedStyle(document.documentElement).getPropertyValue('--ng-accent') || '#F45D3D').trim() || '#F45D3D';
  var LINE = (getComputedStyle(document.documentElement).getPropertyValue('--ng-line') || '').trim() || ACCENT;
  var MONTHS = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

  function el(name, attrs) {
    var n = document.createElementNS(NS, name);
    for (var k in attrs) n.setAttribute(k, attrs[k]);
    return n;
  }
  function inr(v) { return '₹' + Number(v).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }

  // Monotone cubic (Fritsch-Carlson): a smooth curve that never overshoots, so a running total never dips.
  function smooth(pts) {
    var n = pts.length, dx = [], dy = [], m = [], t = [], i;
    if (n < 2) return 'M' + pts[0][0] + ',' + pts[0][1];
    for (i = 0; i < n - 1; i++) { dx[i] = pts[i + 1][0] - pts[i][0]; dy[i] = pts[i + 1][1] - pts[i][1]; m[i] = dy[i] / dx[i]; }
    t[0] = m[0]; t[n - 1] = m[n - 2];
    for (i = 1; i < n - 1; i++) { t[i] = (m[i - 1] * m[i] <= 0) ? 0 : (m[i - 1] + m[i]) / 2; }
    for (i = 0; i < n - 1; i++) {
      if (m[i] === 0) { t[i] = 0; t[i + 1] = 0; continue; }
      var a1 = t[i] / m[i], b1 = t[i + 1] / m[i], h = Math.hypot(a1, b1);
      if (h > 3) { t[i] = 3 * a1 / h * m[i]; t[i + 1] = 3 * b1 / h * m[i]; }
    }
    var d = 'M' + pts[0][0].toFixed(1) + ',' + pts[0][1].toFixed(1);
    for (i = 0; i < n - 1; i++) {
      var x1 = pts[i][0] + dx[i] / 3, x2 = pts[i + 1][0] - dx[i] / 3;
      d += ' C' + x1.toFixed(1) + ',' + (pts[i][1] + t[i] * dx[i] / 3).toFixed(1) + ' ' + x2.toFixed(1) + ',' + (pts[i + 1][1] - t[i + 1] * dx[i] / 3).toFixed(1) + ' ' + pts[i + 1][0].toFixed(1) + ',' + pts[i + 1][1].toFixed(1);
    }
    return d;
  }

  function cumulative(vals, now) {
    var out = [], run = 0;
    for (var i = 0; i < now; i++) { run += vals[i] || 0; out.push(run); }
    return out;
  }

  function drawLine(box) {
    if (box.dataset.ng) return;
    var W = box.clientWidth;
    if (!W) return;
    var vals, vals2;
    try { vals = JSON.parse(box.getAttribute('data-values') || '[]'); } catch (e) { vals = []; }
    try { vals2 = JSON.parse(box.getAttribute('data-values2') || '[]'); } catch (e) { vals2 = []; }
    if (vals.length !== 12) return;
    if (vals2.length !== 12) vals2 = vals;
    box.dataset.ng = '1';
    var year = box.getAttribute('data-year') || '';
    var now = parseInt(box.getAttribute('data-now'), 10);
    if (!(now >= 1 && now <= 12)) now = (String(new Date().getFullYear()) === year) ? new Date().getMonth() + 1 : 12;

    // Two running totals that only ever climb: money already paid, and everything requested (paid + on its way).
    var paid = cumulative(vals, now), asked = cumulative(vals2, now);
    for (var k = 0; k < now; k++) { if (asked[k] < paid[k]) asked[k] = paid[k]; }
    var scaleMax = Math.max(paid[now - 1], asked[now - 1]), usable = H - PAD_TOP - PAD_BOTTOM, cell = W / 12;
    var yOf = function (c) { return scaleMax > 0 ? PAD_TOP + (1 - c / scaleMax) * usable : H - PAD_BOTTOM; };
    var ptsPaid = paid.map(function (c, i) { return [cell * (i + 0.5), yOf(c)]; });
    var ptsAsked = asked.map(function (c, i) { return [cell * (i + 0.5), yOf(c)]; });
    var hasAsked = asked[now - 1] > paid[now - 1];

    var id = 'ng-g' + Math.random().toString(36).slice(2, 8);
    var svg = el('svg', { viewBox: '0 0 ' + W + ' ' + H, width: '100%', height: H, class: 'ng-line' });
    var defs = el('defs', {});
    defs.innerHTML = '<linearGradient id="' + id + '" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="' + ACCENT + '" stop-opacity=".26"/><stop offset="1" stop-color="' + ACCENT + '" stop-opacity="0"/></linearGradient>';
    svg.appendChild(defs);

    var lastP = ptsAsked[now - 1], stroke = null;
    if (now > 1) {
      var d = smooth(ptsAsked);
      svg.appendChild(el('path', { d: d + ' L' + lastP[0] + ',' + H + ' L' + ptsAsked[0][0] + ',' + H + ' Z', fill: 'url(#' + id + ')', class: 'ng-line-area' }));
      stroke = el('path', { d: d, fill: 'none', stroke: LINE, 'stroke-width': 2.6, 'stroke-linecap': 'round', 'stroke-linejoin': 'round', class: 'ng-line-stroke' });
      svg.appendChild(stroke);
    }
    if (now < 12) svg.appendChild(el('line', { x1: lastP[0], x2: W - cell * 0.5, y1: lastP[1], y2: lastP[1], stroke: LINE, 'stroke-opacity': .22, 'stroke-dasharray': '2 5', 'stroke-linecap': 'round' }));
    svg.appendChild(el('line', { x1: lastP[0], x2: lastP[0], y1: lastP[1], y2: H, stroke: ACCENT, 'stroke-opacity': .3, 'stroke-dasharray': '3 3' }));
    svg.appendChild(el('circle', { cx: lastP[0], cy: lastP[1], r: 8, fill: ACCENT, 'fill-opacity': .18, class: 'ng-line-halo' }));
    svg.appendChild(el('circle', { cx: lastP[0], cy: lastP[1], r: 4.5, fill: '#fff', stroke: ACCENT, 'stroke-width': 3, class: 'ng-line-dot' }));

    for (var m = 0; m < 12; m++) {                              // hover: exact figures for each month
      var r = el('rect', { x: cell * m, y: 0, width: cell, height: H, fill: 'transparent' });
      var t = el('title', {});
      t.textContent = MONTHS[m] + ' ' + year + (m < now
        ? ': withdrawn ' + inr(vals2[m]) + ' · total so far ' + inr(asked[m]) + (asked[m] > paid[m] ? ' (' + inr(paid[m]) + ' paid, rest in process)' : '')
        : ': no data yet');
      r.appendChild(t); svg.appendChild(r);
    }
    box.classList.add('ng-spark');
    box.appendChild(svg);

    if (stroke) {                                               // draw-in
      var len = stroke.getTotalLength();
      stroke.style.strokeDasharray = len; stroke.style.strokeDashoffset = len;
      stroke.getBoundingClientRect();
      stroke.style.transition = 'stroke-dashoffset 1.1s cubic-bezier(.22,.8,.24,1)';
      stroke.style.strokeDashoffset = 0;
    }
  }

  function run() { document.querySelectorAll('.ng-line-data').forEach(drawLine); }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', run); else run();
  window.addEventListener('load', run);
  setTimeout(run, 1200);
})();
