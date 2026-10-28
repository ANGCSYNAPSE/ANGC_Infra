<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Admin Sign In | Nivara Grand Control Centre</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <?= view('layouts/_favicon') ?>
    <link href="<?= base_url('assets/css/icons.min.css') ?>" rel="stylesheet" type="text/css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=Bebas+Neue&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="<?= base_url('assets/js/config.js?v=20261026') ?>"></script>

    <style>
        :root {
            /* Indigo accent to visually distinguish the admin portal */
            --gold:        #4F46E5;
            --gold-light:  #6366F1;
            --gold-border: rgba(79,70,229,0.25);
            --navy:        #1E1B4B;
            --navy-mid:    #312E81;
            --ivory:       #FAFAFB;
            --white:       #FFFFFF;
            --surface:     #F1F2F7;
            --text:        #1B2A4A;
            --text-muted:  #7A8499;
            --border:      #E3E5EE;
            --shadow-lg:   0 12px 48px rgba(27,42,74,0.14);
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html, body { height: 100%; font-family: 'DM Sans', sans-serif; background: var(--white); color: var(--text); overflow: hidden; }
        .auth-wrapper { display: flex; height: 100vh; width: 100%; }
        .auth-left { flex: 1; position: relative; display: none; overflow: hidden; background: #FFFFFF; }
        @media (min-width: 992px) { .auth-left { display: flex; flex-direction: column; justify-content: flex-end; } }
        #circleCanvas { position: absolute; inset: 0; width: 100%; height: 100%; z-index: 1; }
        .auth-left::after { content: ''; position: absolute; bottom: 0; left: 0; right: 0; height: 50%;
            background: linear-gradient(to top, rgba(255,255,255,1) 0%, rgba(255,255,255,0.75) 55%, transparent 100%); z-index: 2; pointer-events: none; }
        .auth-left-brand { position: absolute; top: 36px; left: 40px; z-index: 5; }
        .auth-left-brand img { height: 64px; display: block; }
        .auth-left-content { position: relative; z-index: 4; padding: 44px 44px 56px; }
        .auth-left-divider { width: 36px; height: 2px; background: var(--gold); margin-bottom: 16px; }
        .auth-left-tagline { font-family: 'Cormorant Garamond', serif; font-size: 2.6rem; font-weight: 300; line-height: 1.22; color: var(--navy); margin-bottom: 14px; letter-spacing: -0.01em; }
        .auth-left-tagline em { font-style: italic; color: var(--gold); }
        .auth-left-sub { font-size: 0.875rem; color: var(--text-muted); font-weight: 300; line-height: 1.65; }
        .auth-right { width: 100%; max-width: 460px; background: #EEF0F5; display: flex; flex-direction: column; justify-content: center; padding: 52px 44px; position: relative; overflow-y: auto; box-shadow: var(--shadow-lg); }
        @media (min-width: 992px) { .auth-right { border-left: 1px solid var(--border); } }
        .auth-right::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; background: linear-gradient(90deg, var(--gold) 0%, var(--gold-light) 50%, var(--gold) 100%); }
        .auth-header { margin-bottom: 32px; }
        .auth-eyebrow { display: block; font-size: 0.68rem; font-weight: 500; letter-spacing: 0.2em; text-transform: uppercase; color: var(--gold); margin-bottom: 10px; }
        .auth-title { font-family: 'Cormorant Garamond', serif; font-size: 2.3rem; font-weight: 500; line-height: 1.1; color: var(--navy); letter-spacing: -0.01em; margin-bottom: 6px; }
        .auth-subtitle { font-size: 0.875rem; color: var(--text-muted); font-weight: 300; }
        .auth-badge { display: inline-flex; align-items: center; gap: 6px; margin-bottom: 18px; padding: 5px 11px; border-radius: 20px; background: rgba(79,70,229,0.08); color: var(--gold); font-size: 0.7rem; font-weight: 500; letter-spacing: 0.06em; text-transform: uppercase; }
        .alert { padding: 12px 16px; border-radius: 6px; font-size: 0.82rem; margin-bottom: 20px; line-height: 1.5; }
        .alert-danger  { background: #FEF2F2; border: 1px solid #FECACA; color: #B91C1C; }
        .alert-success { background: #F0FDF4; border: 1px solid #BBF7D0; color: #15803D; }
        .form-group { margin-bottom: 18px; }
        .form-label { display: block; font-size: 0.72rem; font-weight: 500; letter-spacing: 0.09em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 7px; }
        .input-wrapper { position: relative; }
        .input-icon { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: var(--text-muted); width: 15px; height: 15px; pointer-events: none; opacity: 0.5; }
        .form-control { width: 100%; background: var(--ivory); border: 1.5px solid var(--border); border-radius: 8px; padding: 12px 16px 12px 40px; font-family: 'DM Sans', sans-serif; font-size: 0.875rem; color: var(--text); outline: none; transition: border-color 0.2s, background 0.2s, box-shadow 0.2s; -webkit-appearance: none; }
        .form-control:focus { border-color: var(--gold); background: var(--white); box-shadow: 0 0 0 3px rgba(79,70,229,0.12); }
        .input-password { padding-right: 48px; }
        .btn-toggle-pass { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--text-muted); cursor: pointer; padding: 4px; display: flex; align-items: center; transition: color 0.2s; }
        .btn-toggle-pass:hover { color: var(--gold); }
        .btn-toggle-pass svg { width: 15px; height: 15px; }
        .form-options { display: flex; align-items: center; justify-content: flex-end; margin-bottom: 24px; }
        .forgot-link { font-size: 0.8rem; color: var(--gold); text-decoration: none; font-weight: 500; transition: color 0.2s; }
        .forgot-link:hover { color: var(--gold-light); }
        .btn-submit { width: 100%; padding: 13px; background: var(--navy); border: none; border-radius: 8px; font-family: 'DM Sans', sans-serif; font-size: 0.875rem; font-weight: 500; letter-spacing: 0.08em; text-transform: uppercase; color: #fff; cursor: pointer; transition: background 0.25s, box-shadow 0.25s, transform 0.15s; }
        .btn-submit:hover { background: var(--navy-mid); box-shadow: 0 4px 20px rgba(27,42,74,0.2); }
        .btn-submit:active { transform: translateY(1px); }
        .auth-footer { margin-top: 28px; padding-top: 22px; border-top: 1px solid var(--border); text-align: center; font-size: 0.8rem; color: var(--text-muted); }
        .auth-footer a { color: var(--gold); text-decoration: none; font-weight: 500; }
        .field-hint { font-size: 0.7rem; color: #E53E3E; margin-top: 5px; min-height: 14px; display: none; }
        .field-hint.visible { display: block; }
        .form-control.error { border-color: #E53E3E !important; box-shadow: 0 0 0 3px rgba(229,62,62,0.1) !important; }
        ::-webkit-scrollbar { width: 4px; }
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
        .auth-badge { background: #080808; color: #F5B800; border: 0; border-radius: 0; font-family: 'Barlow Condensed', sans-serif; font-weight: 700; letter-spacing: .2em; }
    </style>
</head>

<body>
<div class="auth-wrapper">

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

    <div class="auth-right">
        <div class="auth-header">
            <span class="auth-badge"><i class="bi bi-shield-lock"></i> Restricted Area</span>
            <span class="auth-eyebrow">Administrator Portal</span>
            <h1 class="auth-title">Admin Sign In</h1>
            <p class="auth-subtitle">Sign in with your administrator credentials</p>
        </div>

        <?php
            $loginErrors = [];
            if (isset($validation)) {
                foreach ($validation->getErrors() as $e) $loginErrors[] = $e;
            }
            if (session()->getFlashdata('error')) {
                $fe = session()->getFlashdata('error');
                if (is_array($fe)) foreach ($fe as $e) $loginErrors[] = $e;
                else $loginErrors[] = $fe;
            }
        ?>
        <?php if (!empty($loginErrors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0" style="padding-left:16px;margin:0;">
                    <?php foreach ($loginErrors as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        <div class="alert alert-danger" id="clientAlert" style="display:none;"></div>

        <form action="<?= site_url('admin/login') ?>" method="post" id="loginForm" novalidate>
            <?= csrf_field() ?>

            <div class="form-group">
                <label class="form-label" for="email">Admin Email</label>
                <div class="input-wrapper">
                    <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <input type="email" class="form-control" id="email" name="email"
                           placeholder="admin@nivaragrand.com" value="<?= old('email') ?>" autocomplete="email" />
                </div>
                <div class="field-hint" id="hint-email"></div>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <div class="input-wrapper">
                    <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <rect x="3" y="11" width="18" height="11" rx="2"/>
                        <path d="M7 11V7a5 5 0 0110 0v4"/>
                    </svg>
                    <input type="password" class="form-control input-password" id="password" name="password"
                           placeholder="Enter your password" autocomplete="current-password" />
                    <button type="button" class="btn-toggle-pass" onclick="togglePass()" aria-label="Toggle password">
                        <svg id="eye-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
                <div class="field-hint" id="hint-password"></div>
            </div>

            <div class="form-options">
                <a href="<?= site_url('forgot-password') ?>" class="forgot-link">Forgot password?</a>
            </div>

            <button class="btn-submit" type="submit">Sign In to Admin</button>
        </form>

        <div class="auth-footer">
            <p>Not an administrator? &nbsp;<a href="<?= site_url('login') ?>">Member login</a></p>
        </div>
    </div>
</div>

<script src="<?= base_url('assets/js/vendor.min.js') ?>"></script>
<script>
    function togglePass() {
        const input = document.getElementById('password');
        const isText = input.type === 'text';
        input.type = isText ? 'password' : 'text';
    }
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        const email = document.getElementById('email').value.trim();
        const pwd   = document.getElementById('password').value;
        const ca = document.getElementById('clientAlert');
        ca.style.display = 'none';
        if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email) || !pwd) {
            e.preventDefault();
            ca.textContent = 'Please enter a valid email and password.';
            ca.style.display = 'block';
        }
    });
    setInterval(function() { fetch('<?= site_url('keep-alive') ?>'); }, 300000);
</script>
<script>
(function() {
    const canvas = document.getElementById('circleCanvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    let W, H, shapes, raf, tick = 0;
    const PALETTE = [[245,184,0],[217,163,0],[8,8,8],[95,95,90],[133,133,133]];
    function rand(min, max) { return min + Math.random() * (max - min); }
    function pick(arr) { return arr[Math.floor(Math.random() * arr.length)]; }
    function resize() { W = canvas.width = canvas.offsetWidth; H = canvas.height = canvas.offsetHeight; init(); }
    function makeShape(scatter) {
        const r = rand(28, 150), speed = rand(0.08, 0.22), opacity = rand(0.035, 0.13), strokeW = rand(0.6, 2.2);
        const [cr, cg, cb] = pick(PALETTE), color = `rgba(${cr},${cg},${cb},${opacity})`;
        const x = scatter ? rand(-r, W + r) : (Math.random() < 0.5 ? -r - 10 : W + r + 10);
        const y = scatter ? rand(-r, H + r) : rand(0, H);
        return { x, y, r, dx: rand(-0.5, 0.5) * speed, dy: -speed * rand(0.3, 0.9), color, strokeW };
    }
    function init() { shapes = []; for (let i = 0; i < 20; i++) shapes.push(makeShape(true)); }
    function draw() {
        ctx.clearRect(0, 0, W, H); tick++;
        shapes.forEach(s => {
            ctx.beginPath(); ctx.arc(s.x, s.y, s.r, 0, Math.PI * 2);
            ctx.strokeStyle = s.color; ctx.lineWidth = s.strokeW; ctx.stroke();
            s.x += s.dx; s.y += s.dy;
            if (s.y + s.r < -20 || s.x + s.r < -20 || s.x - s.r > W + 20) Object.assign(s, makeShape(false));
        });
        raf = requestAnimationFrame(draw);
    }
    window.addEventListener('resize', () => { cancelAnimationFrame(raf); resize(); draw(); });
    resize(); draw();
})();
</script>
</body>
</html>
