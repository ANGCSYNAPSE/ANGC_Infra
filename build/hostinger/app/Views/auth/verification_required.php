<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Verify Your Email | Nivara Grand</title>
    <meta property="og:image" content="<?= base_url('assets/images/gsipl-flayer.png') ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Nivara Grand — Plotting Project" name="description" />
    <meta content="Nivara Grand" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <?= view('layouts/_favicon') ?>
    <link href="<?= base_url('assets/css/icons.min.css') ?>" rel="stylesheet" type="text/css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=Bebas+Neue&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="<?= base_url('assets/js/config.js?v=20261026') ?>"></script>

    <style>
        :root {
            --gold:        #4A7C3F;
            --gold-light:  #6AAF5E;
            --gold-border: rgba(74,124,63,0.25);
            --navy:        #1C3A1A;
            --navy-mid:    #2A5227;
            --ivory:       #FAFAF8;
            --white:       #FFFFFF;
            --surface:     #F4F2EE;
            --text:        #1B2A4A;
            --text-muted:  #7A8499;
            --border:      #E5E1D8;
            --shadow-lg:   0 12px 48px rgba(27,42,74,0.12);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html, body {
            height: 100%;
            font-family: 'DM Sans', sans-serif;
            background: var(--white);
            color: var(--text);
            overflow: hidden;
        }

        .auth-wrapper { display: flex; height: 100vh; width: 100%; }

        /* LEFT PANEL */
        .auth-left {
            flex: 1; position: relative;
            display: none; overflow: hidden; background: #FFFFFF;
        }
        @media (min-width: 992px) {
            .auth-left { display: flex; flex-direction: column; justify-content: flex-end; }
        }
        #circleCanvas { position: absolute; inset: 0; width: 100%; height: 100%; z-index: 1; }
        .auth-left::after {
            content: ''; position: absolute;
            bottom: 0; left: 0; right: 0; height: 50%;
            background: linear-gradient(to top, rgba(255,255,255,1) 0%, rgba(255,255,255,0.75) 55%, transparent 100%);
            z-index: 2; pointer-events: none;
        }
        .auth-left-brand { position: absolute; top: 36px; left: 40px; z-index: 5; }
        .auth-left-brand img { height: 72px; display: block; }
        .auth-left-content { position: relative; z-index: 4; padding: 44px 44px 56px; }
        .auth-left-divider { width: 36px; height: 2px; background: var(--gold); margin-bottom: 16px; }
        .auth-left-tagline {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.6rem; font-weight: 300;
            line-height: 1.22; color: var(--navy); margin-bottom: 14px;
            letter-spacing: -0.01em;
        }
        .auth-left-tagline em { font-style: italic; color: var(--gold); }
        .auth-left-sub { font-size: 0.875rem; color: var(--text-muted); font-weight: 300; line-height: 1.65; }

        /* RIGHT PANEL */
        .auth-right {
            width: 100%; max-width: 460px;
            background: #EEF0F5;
            display: flex; flex-direction: column; justify-content: center;
            padding: 52px 44px;
            position: relative; overflow-y: auto;
            box-shadow: var(--shadow-lg);
        }
        @media (min-width: 992px) { .auth-right { border-left: 1px solid var(--border); } }
        .auth-right::before {
            content: ''; position: absolute;
            top: 0; left: 0; right: 0; height: 3px;
            background: linear-gradient(90deg, var(--gold) 0%, var(--gold-light) 50%, var(--gold) 100%);
        }

        .auth-mobile-logo { display: block; margin-bottom: 32px; }
        .auth-mobile-logo img { height: 46px; }
        @media (min-width: 992px) { .auth-mobile-logo { display: none; } }

        /* ICON CIRCLE */
        .auth-icon-circle {
            width: 56px; height: 56px; border-radius: 50%;
            background: rgba(74,124,63,0.1); border: 1.5px solid var(--gold-border);
            display: flex; align-items: center; justify-content: center; margin-bottom: 24px;
        }
        .auth-icon-circle svg { width: 24px; height: 24px; color: var(--gold); }

        /* HEADER */
        .auth-header { margin-bottom: 24px; }
        .auth-eyebrow {
            display: block; font-size: 0.68rem; font-weight: 500;
            letter-spacing: 0.2em; text-transform: uppercase;
            color: var(--gold); margin-bottom: 10px;
        }
        .auth-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.3rem; font-weight: 500;
            line-height: 1.1; color: var(--navy);
            letter-spacing: -0.01em; margin-bottom: 6px;
        }
        .auth-subtitle { font-size: 0.875rem; color: var(--text-muted); font-weight: 300; line-height: 1.65; }

        /* INFO BOX */
        .info-box {
            background: rgba(74,124,63,0.07);
            border: 1px solid var(--gold-border);
            border-radius: 8px;
            padding: 14px 16px;
            margin-bottom: 24px;
            font-size: 0.82rem;
            color: var(--navy);
            line-height: 1.6;
        }
        .info-box strong { font-weight: 500; }
        .info-box .email-chip {
            display: inline-block;
            background: rgba(74,124,63,0.12);
            border: 1px solid var(--gold-border);
            border-radius: 20px;
            padding: 2px 10px;
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--navy);
            margin-top: 4px;
        }

        /* ALERTS */
        .alert {
            padding: 12px 16px; border-radius: 6px;
            font-size: 0.82rem; margin-bottom: 20px; line-height: 1.5;
        }
        .alert-danger  { background: #FEF2F2; border: 1px solid #FECACA; color: #B91C1C; }
        .alert-success { background: #F0FDF4; border: 1px solid #BBF7D0; color: #15803D; }

        /* FORM */
        .form-group { margin-bottom: 18px; }
        .form-label {
            display: block; font-size: 0.72rem; font-weight: 500;
            letter-spacing: 0.09em; text-transform: uppercase;
            color: var(--text-muted); margin-bottom: 7px;
        }
        .input-wrapper { position: relative; }
        .input-icon {
            position: absolute; left: 13px; top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted); width: 15px; height: 15px;
            pointer-events: none; opacity: 0.5;
        }
        .form-control {
            width: 100%; background: var(--ivory);
            border: 1.5px solid var(--border); border-radius: 8px;
            padding: 12px 16px 12px 40px;
            font-family: 'DM Sans', sans-serif; font-size: 0.875rem;
            color: var(--text); outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            -webkit-appearance: none;
        }
        .form-control[readonly] {
            background: var(--surface);
            cursor: default; color: var(--text-muted);
        }

        /* DIVIDER */
        .section-divider {
            display: flex; align-items: center; gap: 12px;
            margin: 20px 0; color: var(--text-muted); font-size: 0.75rem;
        }
        .section-divider::before, .section-divider::after {
            content: ''; flex: 1; height: 1px; background: var(--border);
        }

        /* SUBMIT */
        .btn-submit {
            width: 100%; padding: 13px;
            background: var(--navy); border: none; border-radius: 8px;
            font-family: 'DM Sans', sans-serif; font-size: 0.875rem;
            font-weight: 500; letter-spacing: 0.08em; text-transform: uppercase;
            color: #fff; cursor: pointer;
            transition: background 0.25s, box-shadow 0.25s, transform 0.15s;
            position: relative; overflow: hidden;
        }
        .btn-submit::after {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(135deg, rgba(106,175,94,0.18) 0%, transparent 60%);
            opacity: 0; transition: opacity 0.3s;
        }
        .btn-submit:hover { background: var(--navy-mid); box-shadow: 0 4px 20px rgba(27,42,74,0.2); }
        .btn-submit:hover::after { opacity: 1; }
        .btn-submit:active { transform: translateY(1px); }
        .btn-submit:disabled { opacity: 0.6; cursor: not-allowed; }

        /* COOLDOWN TIMER */
        .resend-note {
            text-align: center; font-size: 0.78rem;
            color: var(--text-muted); margin-top: 10px; min-height: 18px;
        }
        .resend-note a { color: var(--gold); text-decoration: none; font-weight: 500; }

        /* FOOTER */
        .auth-footer {
            margin-top: 24px; padding-top: 20px;
            border-top: 1px solid var(--border);
            text-align: center; font-size: 0.8rem; color: var(--text-muted);
        }
        .auth-footer a { color: var(--gold); text-decoration: none; font-weight: 500; transition: color 0.2s; }
        .auth-footer a:hover { color: var(--gold-light); }

        /* ANIMATIONS */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .auth-icon-circle { animation: fadeUp 0.4s ease both; }
        .auth-header      { animation: fadeUp 0.45s 0.05s ease both; }
        .info-box         { animation: fadeUp 0.45s 0.1s ease both; }
        .alert            { animation: fadeUp 0.45s 0.1s ease both; }
        .form-group       { animation: fadeUp 0.45s 0.15s ease both; }
        .btn-submit       { animation: fadeUp 0.45s 0.2s ease both; }
        .auth-footer      { animation: fadeUp 0.45s 0.26s ease both; }

        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: var(--surface); }
        ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 2px; }
        /* ── ANGC Infra theme (home-page colours, light version) ─────────── */
        :root {
            --gold: #F5B800; --gold-light: #d9a300; --gold-border: rgba(245,184,0,.4);
            --navy: #080808; --navy-mid: #1f1f1f; --ivory: #FFFFFF; --white: #FFFFFF;
            --surface: #F4F4F4; --text: #080808; --text-muted: #5F5F5A; --border: #DADADA;
        }
        html, body { background: #FFFFFF; color: #080808; font-family: 'Inter', sans-serif; }
        .auth-left { background: #FFFFFF; }
        .auth-left::after { background: linear-gradient(to top, #FFFFFF 0%, rgba(255,255,255,.8) 55%, transparent 100%); }
        .auth-left-brand img { height: 56px; }
        .auth-mobile-logo img { height: 40px; }
        .auth-left-divider { width: 64px; height: 3px; background: #F5B800; }
        .auth-left-tagline { font-family: 'Bebas Neue', sans-serif; font-weight: 400; font-size: 4.2rem; line-height: .95; letter-spacing: .02em; color: #080808; }
        .auth-left-tagline em { font-style: normal; color: #F5B800; }
        .auth-left-sub { color: #3b3b38; font-size: .95rem; max-width: 520px; }
        .auth-right { background: #FFFFFF; box-shadow: none; }
        @media (min-width: 992px) { .auth-right { border-left: 1px solid #E4E4E4; } }
        .auth-right::before { background: #F5B800; height: 3px; }
        .auth-eyebrow { font-family: 'Barlow Condensed', sans-serif; font-weight: 700; font-size: .8rem; letter-spacing: .3em; color: #b88900; }
        .auth-title { font-family: 'Bebas Neue', sans-serif; font-weight: 400; font-size: 3.4rem; letter-spacing: .03em; line-height: .95; color: #080808; }
        .auth-subtitle { color: #5F5F5A; font-weight: 400; }
        .form-label { font-family: 'Barlow Condensed', sans-serif; font-weight: 600; font-size: .8rem; letter-spacing: .2em; color: #5F5F5A; }
        .form-control { background: #FFFFFF; border: 1px solid #CFCFCF; border-radius: 0; color: #080808; font-family: 'Inter', sans-serif; }
        .form-control::placeholder { color: rgba(95,95,90,.6); }
        .form-control:focus { background: #FFFFFF; border-color: #080808; box-shadow: none; }
        .form-control:-webkit-autofill { -webkit-box-shadow: 0 0 0 100px #FFFFFF inset; -webkit-text-fill-color: #080808; }
        .input-icon { color: #5F5F5A; opacity: .8; }
        .btn-toggle-pass:hover { color: #080808; }
        .checkbox-label { color: #5F5F5A; }
        .checkbox-label input[type="checkbox"] { background: #FFFFFF; border-color: #9a9a9a; border-radius: 0; }
        .checkbox-label input[type="checkbox"]:checked { background: #080808; border-color: #080808; }
        .checkbox-label input[type="checkbox"]:checked::after { border-color: #F5B800; }
        .forgot-link, .auth-footer a { color: #080808; font-weight: 600; text-decoration: underline; text-decoration-color: #F5B800; text-underline-offset: 3px; }
        .forgot-link:hover, .auth-footer a:hover { color: #b88900; }
        .btn-submit { background: #080808; color: #F5B800; border-radius: 0; font-family: 'Barlow Condensed', sans-serif; font-weight: 700; font-size: 1rem; letter-spacing: .22em; padding: 14px; }
        .btn-submit::after { display: none; }
        .btn-submit:hover { background: #F5B800; color: #080808; box-shadow: none; }
        .auth-footer { border-top: 1px solid #E4E4E4; color: #5F5F5A; }
        .alert { border-radius: 0; }
        .alert-danger  { background: #FEF2F2; border: 1px solid #FECACA; color: #B91C1C; }
        .alert-success { background: #F0FDF4; border: 1px solid #BBF7D0; color: #15803D; }
        .field-hint { color: #B91C1C; }
        .form-control.error   { border-color: #dc2626 !important; box-shadow: none !important; }
        .form-control.success { border-color: #16a34a !important; box-shadow: none !important; }
        ::-webkit-scrollbar-track { background: #f4f4f4; } ::-webkit-scrollbar-thumb { background: #cfcfcf; }
        .btn-submit:disabled { opacity: .55; }
        select.form-control { background: #FFFFFF; color: #080808; }
        .form-hint, .hint { color: #5F5F5A; }
    </style>
</head>

<body>
<div class="auth-wrapper">

    <!-- LEFT DECORATIVE PANEL -->
    <div class="auth-left">
        <canvas id="circleCanvas"></canvas>
        <div class="auth-left-brand">
            <img src="<?= base_url('assets/logo/angc-logo-dark.png') ?>" alt="Nivara Grand" />
        </div>
        <div class="auth-left-content">
            <div class="auth-left-divider"></div>
            <h2 class="auth-left-tagline">Your plot.<br><em>Your plans.</em><br>Nivara Grand.</h2>
            <p class="auth-left-sub">Explore Nivara Grand, our plotting project. Manage your profile, plot bookings and payments in one place.</p>
        </div>
    </div>

    <!-- RIGHT PANEL -->
    <div class="auth-right">

        <div class="auth-mobile-logo">
            <img src="<?= base_url('assets/logo/angc-logo-dark.png') ?>" alt="Nivara Grand" />
        </div>

        <!-- Icon -->
        <div class="auth-icon-circle">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.81 19.79 19.79 0 01.21 1.18 2 2 0 012.18 0h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/>
            </svg>
        </div>

        <div class="auth-header">
            <span class="auth-eyebrow">One step to go</span>
            <h1 class="auth-title">Verify your<br>email.</h1>
            <p class="auth-subtitle">Verify your email to activate your account. If you haven't received a link, request one below.</p>
        </div>

        <!-- Email info chip -->
        <div class="info-box">
            Email awaiting verification:<br>
            <span class="email-chip"><?= esc($email) ?></span>
        </div>

        <!-- Flash messages -->
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>

        <!-- Resend form -->
        <div class="section-divider">Didn't receive it?</div>

        <form action="<?= url_to('VerificationController::resendLink') ?>" method="post" id="resendForm">
            <?= csrf_field() ?>
            <input type="hidden" name="email" value="<?= esc($email) ?>" />

            <button class="btn-submit" type="submit" id="resendBtn">Resend Verification Link</button>
        </form>

        <div class="resend-note" id="resendNote">
            Also check your <strong>spam</strong> or <strong>junk</strong> folder.
        </div>

        <div class="auth-footer">
            <p><a href="<?= url_to('AuthController::login') ?>">Back to Sign In</a> &nbsp;·&nbsp; <a href="/">Nivara Grand</a></p>
        </div>
    </div>

</div>

<script src="<?= base_url('assets/js/vendor.min.js') ?>"></script>
<script src="<?= base_url('assets/js/app.js?v=20261026') ?>"></script>
<script>
    /* Keep the button honest: delivery is confirmed only by the server after
       the form posts. The server also enforces a 60-second resend limit. */
    document.getElementById('resendForm').addEventListener('submit', function() {
        const btn  = document.getElementById('resendBtn');
        const note = document.getElementById('resendNote');
        btn.disabled = true;
        btn.setAttribute('aria-busy', 'true');
        note.textContent = 'Sending your verification link…';
    });

    setInterval(function() { fetch('/keep-alive'); }, 300000);
</script>

<script>
(function() {
    const canvas = document.getElementById('circleCanvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    let W, H, circles, raf;

    function resize() {
        W = canvas.width  = canvas.offsetWidth;
        H = canvas.height = canvas.offsetHeight;
        init();
    }
    function init() {
        circles = [];
        for (let i = 0; i < 14; i++) circles.push(makeCircle(true));
    }
    function makeCircle(scatter) {
        const r       = 40 + Math.random() * 120;
        const speed   = 0.12 + Math.random() * 0.18;
        const opacity = 0.04 + Math.random() * 0.1;
        const strokeW = 0.8 + Math.random() * 1.6;
        const isGold  = Math.random() < 0.35;
        const color   = isGold ? `rgba(106,175,94,${opacity})` : `rgba(28,58,26,${opacity})`;
        const x = scatter ? Math.random() * W : (Math.random() < 0.5 ? -r : W + r);
        const y = scatter ? Math.random() * H : Math.random() * H;
        const dx = (Math.random() - 0.5) * speed;
        const dy = -speed * (0.4 + Math.random() * 0.6);
        return { x, y, r, dx, dy, color, strokeW };
    }
    function draw() {
        ctx.clearRect(0, 0, W, H);
        circles.forEach(c => {
            ctx.beginPath();
            ctx.arc(c.x, c.y, c.r, 0, Math.PI * 2);
            ctx.strokeStyle = c.color; ctx.lineWidth = c.strokeW; ctx.stroke();
            c.x += c.dx; c.y += c.dy;
            if (c.y + c.r < 0 || c.x + c.r < 0 || c.x - c.r > W) Object.assign(c, makeCircle(false));
        });
        raf = requestAnimationFrame(draw);
    }
    window.addEventListener('resize', () => { cancelAnimationFrame(raf); resize(); draw(); });
    resize(); draw();
})();
</script>
</body>
</html>
