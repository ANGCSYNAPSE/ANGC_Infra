<?php
// Auto-logout: destroy the session when maintenance page is shown
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
session_unset();
session_destroy();

// If using CodeIgniter's session (preferred)
if (function_exists('service')) {
    $session = service('session');
    $session->destroy();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Under Maintenance | Nivara Grand</title>
    <meta name="description" content="Nivara Grand is currently undergoing scheduled maintenance. We'll be back shortly.">
    <?= view('layouts/_favicon') ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500&family=DM+Mono:wght@400&display=swap" rel="stylesheet">

    <style>
        :root {
            --gold:       #4A7C3F;
            --gold-light: #6AAF5E;
            --navy:       #1C3A1A;
            --navy-mid:   #2A5227;
            --ivory:      #FAFAF8;
            --white:      #FFFFFF;
            --border:     #E5E1D8;
            --text:       #1B2A4A;
            --muted:      #7A8499;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html, body {
            height: 100%;
            font-family: 'DM Sans', sans-serif;
            background: var(--ivory);
            color: var(--text);
            overflow: hidden;
        }

        /* ── Canvas background ── */
        #bg-canvas {
            position: fixed; inset: 0;
            width: 100%; height: 100%;
            z-index: 0; pointer-events: none;
        }

        /* ── Bottom fade ── */
        .fade-overlay {
            position: fixed; inset: 0; z-index: 1; pointer-events: none;
            background:
                radial-gradient(ellipse 80% 60% at 50% 110%, rgba(74,124,63,0.07) 0%, transparent 70%),
                linear-gradient(to top, rgba(250,250,248,0.95) 0%, rgba(250,250,248,0.4) 40%, transparent 100%),
                linear-gradient(to bottom, rgba(250,250,248,0.7) 0%, transparent 25%);
        }

        /* ── Layout ── */
        .page {
            position: relative; z-index: 2;
            min-height: 100vh;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            padding: 40px 24px;
            text-align: center;
        }

        /* ── Logo ── */
        .logo-wrap {
            margin-bottom: 48px;
            opacity: 0; animation: fadeUp 0.6s 0.1s ease forwards;
        }
        .logo-wrap img { height: 64px; display: block; margin: 0 auto; }

        /* ── Icon circle ── */
        .icon-circle {
            width: 72px; height: 72px; border-radius: 50%;
            background: rgba(74,124,63,0.08);
            border: 1.5px solid rgba(74,124,63,0.2);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 32px;
            opacity: 0; animation: fadeUp 0.6s 0.2s ease forwards;
        }
        .icon-circle svg { width: 30px; height: 30px; color: var(--gold); }

        /* ── Eyebrow ── */
        .eyebrow {
            font-size: 0.68rem; font-weight: 500;
            letter-spacing: 0.22em; text-transform: uppercase;
            color: var(--gold); margin-bottom: 14px;
            opacity: 0; animation: fadeUp 0.6s 0.28s ease forwards;
        }

        /* ── Headline ── */
        .headline {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2.8rem, 6vw, 4.6rem);
            font-weight: 300; line-height: 1.12;
            color: var(--navy); letter-spacing: -0.02em;
            margin-bottom: 20px;
            opacity: 0; animation: fadeUp 0.6s 0.36s ease forwards;
        }
        .headline em { font-style: italic; color: var(--gold); }

        /* ── Sub ── */
        .subtext {
            font-size: 1rem; font-weight: 300;
            color: var(--muted); line-height: 1.7;
            max-width: 420px; margin: 0 auto 40px;
            opacity: 0; animation: fadeUp 0.6s 0.44s ease forwards;
        }

        /* ── Divider ── */
        .divider {
            width: 36px; height: 2px;
            background: linear-gradient(90deg, var(--gold), var(--gold-light));
            margin: 0 auto 40px; border-radius: 2px;
            opacity: 0; animation: fadeUp 0.6s 0.5s ease forwards;
        }

        /* ── Status pill ── */
        .status-pill {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(74,124,63,0.08);
            border: 1px solid rgba(74,124,63,0.2);
            border-radius: 24px; padding: 8px 18px;
            font-size: 0.78rem; font-weight: 500;
            color: var(--navy); margin-bottom: 48px;
            opacity: 0; animation: fadeUp 0.6s 0.56s ease forwards;
        }
        .status-dot {
            width: 7px; height: 7px; border-radius: 50%;
            background: var(--gold);
            box-shadow: 0 0 0 0 rgba(74,124,63,0.4);
            animation: pulse 2s ease infinite;
        }

        /* ── Progress bar ── */
        .progress-wrap {
            width: 100%; max-width: 340px; margin: 0 auto 48px;
            opacity: 0; animation: fadeUp 0.6s 0.62s ease forwards;
        }
        .progress-label {
            display: flex; justify-content: space-between;
            font-size: 0.72rem; color: var(--muted);
            margin-bottom: 8px; font-family: 'DM Mono', monospace;
        }
        .progress-track {
            height: 3px; background: var(--border); border-radius: 2px; overflow: hidden;
        }
        .progress-fill {
            height: 100%; border-radius: 2px;
            background: linear-gradient(90deg, var(--gold), var(--gold-light));
            width: 0%;
            animation: fillBar 2.4s 1s cubic-bezier(0.4,0,0.2,1) forwards;
        }

        /* ── Footer ── */
        .footer {
            font-size: 0.78rem; color: var(--muted); font-weight: 300;
            opacity: 0; animation: fadeUp 0.6s 0.72s ease forwards;
        }
        .footer strong { color: var(--navy); font-weight: 500; }
        .footer a { color: var(--gold); text-decoration: none; }
        .footer a:hover { color: var(--navy-mid); }

        .support-box {
            margin-top: 14px; padding: 12px 16px; border: 1px solid var(--border);
            border-radius: 10px; background: rgba(255,255,255,0.75); font-size: 0.82rem;
            display: grid; gap: 8px; min-width: 260px;
        }
        .support-box[hidden] { display: none; }
        .support-row { display: flex; align-items: center; gap: 10px; color: var(--navy); text-decoration: none; }
        .support-k { color: var(--muted); width: 44px; font-size: 0.72rem; text-transform: uppercase; letter-spacing: .5px; }
        .support-v { color: var(--navy); font-weight: 500; text-decoration: none; }
        .support-copy {
            margin-left: auto; border: 1px solid var(--border); background: #fff; color: var(--navy);
            border-radius: 6px; padding: 2px 8px; font-size: 0.72rem; cursor: pointer;
        }

        /* ── Animations ── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @keyframes pulse {
            0%   { box-shadow: 0 0 0 0 rgba(74,124,63,0.45); }
            70%  { box-shadow: 0 0 0 8px rgba(74,124,63,0); }
            100% { box-shadow: 0 0 0 0 rgba(74,124,63,0); }
        }

        @keyframes fillBar {
            from { width: 0%; }
            to   { width: 73%; }
        }

        /* ── Responsive ── */
        @media (max-width: 480px) {
            .logo-wrap img { height: 48px; }
            .page { justify-content: flex-start; padding-top: 60px; }
        }
    </style>
</head>
<body>

<canvas id="bg-canvas"></canvas>
<div class="fade-overlay"></div>

<div class="page">

    <!-- Logo -->
    <div class="logo-wrap">
        <img src="assets/logo/angc-logo-dark.png" alt="Nivara Grand" />
    </div>

    <!-- Wrench icon -->
    <div class="icon-circle">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
        </svg>
    </div>

    <p class="eyebrow">Scheduled Maintenance</p>

    <h1 class="headline">
        Back to growing<br><em>very soon.</em>
    </h1>

    <p class="subtext">
        We're tending to our platform so your farm parcels can flourish better.
        Nivara Grand will be back online shortly — no action needed on your end.
    </p>

    <div class="divider"></div>

    <div class="status-pill">
        <span class="status-dot"></span>
        Maintenance in progress
    </div>

    <!-- Progress bar -->
    <div class="progress-wrap">
        <div class="progress-label">
            <span>Restoration progress</span>
            <span id="pct">0%</span>
        </div>
        <div class="progress-track">
            <div class="progress-fill" id="progress-fill"></div>
        </div>
    </div>

    <p class="footer">
        An <strong>ANGC Infra</strong> initiative &nbsp;·&nbsp;
        Need urgent help? <a href="#" id="support-toggle">Contact Support</a>
    </p>

    <!-- A bare mailto: does nothing on a device with no mail app, so the
         details are shown directly — callable and copyable either way. -->
    <div id="support-box" class="support-box" hidden>
        <a class="support-row" href="tel:+9101244300011">
            <span class="support-k">Call</span><span class="support-v">+91-0124-4300011</span>
        </a>
        <div class="support-row">
            <span class="support-k">Email</span>
            <a class="support-v" href="mailto:admin@nivaragrand.com">admin@nivaragrand.com</a>
            <button type="button" class="support-copy" data-copy="admin@nivaragrand.com">Copy</button>
        </div>
    </div>

</div>

<script>
(function () {
    /* ── Animated floating circles (same as auth pages) ── */
    const canvas = document.getElementById('bg-canvas');
    const ctx    = canvas.getContext('2d');
    let W, H, circles, raf;

    function resize() {
        W = canvas.width  = window.innerWidth;
        H = canvas.height = window.innerHeight;
        init();
    }

    function init() {
        circles = [];
        for (let i = 0; i < 18; i++) circles.push(makeCircle(true));
    }

    function makeCircle(scatter) {
        const r       = 50 + Math.random() * 140;
        const speed   = 0.08 + Math.random() * 0.14;
        const opacity = 0.03 + Math.random() * 0.08;
        const strokeW = 0.6 + Math.random() * 1.4;
        const isGreen = Math.random() < 0.5;
        const color   = isGreen
            ? `rgba(106,175,94,${opacity})`
            : `rgba(28,58,26,${opacity})`;
        const x  = scatter ? Math.random() * W : (Math.random() < 0.5 ? -r : W + r);
        const y  = scatter ? Math.random() * H : Math.random() * H;
        const dx = (Math.random() - 0.5) * speed;
        const dy = -speed * (0.3 + Math.random() * 0.5);
        return { x, y, r, dx, dy, color, strokeW };
    }

    function draw() {
        ctx.clearRect(0, 0, W, H);
        circles.forEach(c => {
            ctx.beginPath();
            ctx.arc(c.x, c.y, c.r, 0, Math.PI * 2);
            ctx.strokeStyle = c.color;
            ctx.lineWidth   = c.strokeW;
            ctx.stroke();
            c.x += c.dx; c.y += c.dy;
            if (c.y + c.r < 0 || c.x + c.r < 0 || c.x - c.r > W) {
                Object.assign(c, makeCircle(false));
            }
        });
        raf = requestAnimationFrame(draw);
    }

    window.addEventListener('resize', () => { cancelAnimationFrame(raf); resize(); draw(); });
    resize(); draw();

    /* ── Animated percentage counter synced to CSS bar ── */
    const target = 73;
    const duration = 2400; // matches CSS animation duration
    const delay    = 1000; // matches CSS animation delay
    const pctEl    = document.getElementById('pct');
    let start = null;

    setTimeout(function () {
        function step(ts) {
            if (!start) start = ts;
            const progress = Math.min((ts - start) / duration, 1);
            // ease out cubic
            const eased = 1 - Math.pow(1 - progress, 3);
            pctEl.textContent = Math.round(eased * target) + '%';
            if (progress < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
    }, delay);

    /* ── Contact Support: show details instead of relying on a mail app ── */
    const toggle = document.getElementById('support-toggle');
    const box    = document.getElementById('support-box');
    toggle.addEventListener('click', function (e) { e.preventDefault(); box.hidden = !box.hidden; });
    box.querySelectorAll('.support-copy').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const text = btn.dataset.copy;
            const done = function () { btn.textContent = 'Copied'; setTimeout(function () { btn.textContent = 'Copy'; }, 1500); };
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text).then(done, function () {});
            } else {
                const t = document.createElement('textarea'); t.value = text; document.body.appendChild(t);
                t.select(); try { document.execCommand('copy'); done(); } catch (e) {} t.remove();
            }
        });
    });

    /* ── Leave on our own once maintenance is switched off ── */
    const statusUrl = <?= json_encode(site_url('maintenance/status')) ?>;
    const loginUrl  = <?= json_encode(site_url('login')) ?>;
    function checkStatus() {
        fetch(statusUrl, { cache: 'no-store', credentials: 'same-origin' })
            .then(function (r) { return r.json(); })
            .then(function (d) { if (d && d.maintenance === false) window.location.replace(loginUrl); })
            .catch(function () {});
    }
    setInterval(checkStatus, 15000);
    document.addEventListener('visibilitychange', function () { if (!document.hidden) checkStatus(); });
})();
</script>

</body>
</html>