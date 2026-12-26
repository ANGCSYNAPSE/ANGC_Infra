<!-- app/Views/auth/register.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Join Nivara Grand | Register</title>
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
            --gold-border: rgba(74,124,63,0.22);
            --navy:        #1C3A1A;
            --navy-mid:    #2A5227;
            --ivory:       #FAFAF8;
            --white:       #FFFFFF;
            --surface:     #F4F2EE;
            --text:        #1B2A4A;
            --text-muted:  #7A8499;
            --border:      #E5E1D8;
            --shadow-lg:   0 12px 48px rgba(27,42,74,0.1);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--surface);
            color: var(--text);
            min-height: 100vh;
            display: flex;
        }

        .auth-wrapper { display: flex; width: 100%; min-height: 100vh; }

        /* LEFT STICKY PANEL — white background with animated circles */
        .auth-left {
            display: none;
            width: 360px; flex-shrink: 0;
            background: #FFFFFF;
            position: sticky; top: 0; height: 100vh; overflow: hidden;
        }
        @media (min-width: 1100px) {
            .auth-left { display: flex; flex-direction: column; justify-content: flex-end; }
        }

        #circleCanvas {
            position: absolute; inset: 0;
            width: 100%; height: 100%; z-index: 1;
        }

        .auth-left::after {
            content: ''; position: absolute;
            bottom: 0; left: 0; right: 0; height: 55%;
            background: linear-gradient(to top, rgba(255,255,255,1) 0%, rgba(255,255,255,0.75) 55%, transparent 100%);
            z-index: 2; pointer-events: none;
        }

        .auth-left-brand { position: absolute; top: 36px; left: 36px; z-index: 5; }
        .auth-left-brand img { height: 72px; display: block; }

        .auth-left-content { position: relative; z-index: 4; padding: 40px 36px 52px; }
        .auth-left-divider {
            width: 34px; height: 2px;
            background: var(--gold); margin-bottom: 14px;
        }
        .auth-left-tagline {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.2rem; font-weight: 300;
            line-height: 1.25; color: var(--navy); margin-bottom: 12px;
        }
        .auth-left-tagline em { font-style: italic; color: var(--gold); }
        .auth-left-sub {
            font-size: 0.82rem; color: var(--text-muted);
            font-weight: 300; line-height: 1.65;
        }

        /* Step indicators */
        .auth-steps { margin-top: 32px; display: flex; flex-direction: column; gap: 13px; }
        .auth-step {
            display: flex; align-items: center; gap: 12px;
            font-size: 0.775rem; color: rgba(27,42,74,0.35);
        }
        .auth-step.active { color: var(--navy); font-weight: 500; }
        .auth-step-dot {
            width: 7px; height: 7px; border-radius: 50%;
            background: rgba(27,42,74,0.15); flex-shrink: 0;
        }
        .auth-step.active .auth-step-dot {
            background: var(--gold);
            box-shadow: 0 0 6px rgba(184,146,42,0.5);
        }

        /* RIGHT CONTENT */
        .auth-right {
            flex: 1; display: flex; flex-direction: column;
            align-items: center; padding: 60px 24px; overflow-y: auto;
            background: #EEF0F5;
        }

        .auth-right-inner { width: 100%; max-width: 580px; }

        .auth-mobile-logo { display: block; margin-bottom: 32px; }
        .auth-mobile-logo img { height: 44px; }
        @media (min-width: 1100px) { .auth-mobile-logo { display: none; } }

        /* HEADER */
        .auth-header { margin-bottom: 32px; }
        .auth-eyebrow {
            display: block; font-size: 0.68rem; font-weight: 500;
            letter-spacing: 0.22em; text-transform: uppercase;
            color: var(--gold); margin-bottom: 10px;
        }
        .auth-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.4rem; font-weight: 500;
            line-height: 1.1; color: var(--navy);
            letter-spacing: -0.01em; margin-bottom: 6px;
        }
        .auth-subtitle { font-size: 0.875rem; color: var(--text-muted); font-weight: 300; }

        /* Referral badge */
        .ref-badge {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(184,146,42,0.07);
            border: 1px solid var(--gold-border);
            border-radius: 6px; padding: 9px 14px;
            font-size: 0.78rem; color: var(--gold); margin-bottom: 24px;
        }
        .ref-badge svg { width: 13px; height: 13px; opacity: 0.65; }
        .ref-badge strong { color: var(--navy); }

        /* ALERTS */
        .alert {
            padding: 12px 16px; border-radius: 7px;
            font-size: 0.82rem; margin-bottom: 22px; line-height: 1.5;
        }
        .alert-danger  { background: #FEF2F2; border: 1px solid #FECACA; color: #B91C1C; }
        .alert-success { background: #F0FDF4; border: 1px solid #BBF7D0; color: #15803D; }
        .alert ul { padding-left: 16px; margin: 0; }

        /* FORM CARD */
        .form-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 32px;
            box-shadow: 0 2px 12px rgba(27,42,74,0.06);
            margin-bottom: 16px;
        }

        /* SECTION LABELS */
        .form-section-label {
            font-size: 0.67rem; font-weight: 500;
            letter-spacing: 0.18em; text-transform: uppercase;
            color: var(--gold); margin-bottom: 16px; margin-top: 8px;
            display: flex; align-items: center; gap: 10px;
        }
        .form-section-label:first-child { margin-top: 0; }
        .form-section-label::after {
            content: ''; flex: 1; height: 1px; background: var(--border);
        }

        /* FORM GRID */
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        @media (max-width: 560px) { .form-row { grid-template-columns: 1fr; } }

        .form-group { margin-bottom: 16px; }
        .form-group:last-child { margin-bottom: 0; }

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
            pointer-events: none; opacity: 0.45;
        }
        .form-control {
            width: 100%; background: var(--ivory);
            border: 1.5px solid var(--border); border-radius: 8px;
            padding: 11px 16px 11px 40px;
            font-family: 'DM Sans', sans-serif; font-size: 0.875rem;
            color: var(--text); outline: none;
            transition: border-color 0.2s, background 0.2s, box-shadow 0.2s;
            -webkit-appearance: none;
        }
        .form-control::placeholder { color: rgba(122,132,153,0.42); }
        .form-control:focus {
            border-color: var(--gold); background: var(--white);
            box-shadow: 0 0 0 3px rgba(184,146,42,0.1);
        }
        .input-password { padding-right: 48px; }

        .btn-toggle-pass {
            position: absolute; right: 11px; top: 50%;
            transform: translateY(-50%);
            background: none; border: none;
            color: var(--text-muted); cursor: pointer;
            padding: 4px; display: flex; align-items: center; transition: color 0.2s;
        }
        .btn-toggle-pass:hover { color: var(--gold); }
        .btn-toggle-pass svg { width: 15px; height: 15px; }

        /* Password strength */
        .password-strength { margin-top: 8px; }
        .strength-bar { display: flex; gap: 3px; margin-bottom: 5px; }
        .strength-segment {
            flex: 1; height: 3px; border-radius: 2px;
            background: var(--border); transition: background 0.3s;
        }
        .strength-label {
            font-size: 0.7rem; color: var(--text-muted);
            letter-spacing: 0.03em; min-height: 14px;
        }

        /* TERMS */
        .terms-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 12px; padding: 20px 24px;
            box-shadow: 0 2px 12px rgba(27,42,74,0.05);
            margin-bottom: 16px;
        }
        .checkbox-label {
            display: flex; align-items: flex-start; gap: 10px;
            cursor: pointer; font-size: 0.82rem;
            color: var(--text-muted); user-select: none; line-height: 1.6;
        }
        .checkbox-label input[type="checkbox"] {
            appearance: none; width: 16px; height: 16px; min-width: 16px;
            border: 1.5px solid var(--border); border-radius: 4px;
            background: var(--white); cursor: pointer;
            position: relative; margin-top: 2px; transition: all 0.2s;
        }
        .checkbox-label input[type="checkbox"]:checked {
            background: var(--navy); border-color: var(--navy);
        }
        .checkbox-label input[type="checkbox"]:checked::after {
            content: ''; position: absolute;
            left: 4px; top: 1px; width: 6px; height: 10px;
            border: 2px solid #fff; border-top: none; border-left: none;
            transform: rotate(45deg);
        }
        .terms-link {
            color: var(--gold); text-decoration: none; font-weight: 500; transition: color 0.2s;
        }
        .terms-link:hover { color: var(--gold-light); text-decoration: underline; }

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
            background: linear-gradient(135deg, rgba(184,146,42,0.2) 0%, transparent 60%);
            opacity: 0; transition: opacity 0.3s;
        }
        .btn-submit:hover { background: var(--navy-mid); box-shadow: 0 4px 20px rgba(27,42,74,0.18); }
        .btn-submit:hover::after { opacity: 1; }
        .btn-submit:active { transform: translateY(1px); }

        /* FOOTER */
        .auth-footer {
            text-align: center; font-size: 0.8rem; color: var(--text-muted);
            margin-top: 20px;
        }
        .auth-footer a {
            color: var(--gold); text-decoration: none;
            font-weight: 500; transition: color 0.2s;
        }
        .auth-footer a:hover { color: var(--gold-light); }

        /* MODAL */
        .modal-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(27,42,74,0.35); z-index: 1000;
            align-items: center; justify-content: center; padding: 24px;
            backdrop-filter: blur(2px);
        }
        .modal-overlay.open { display: flex; }
        .modal-box {
            background: var(--white); border: 1px solid var(--border);
            border-radius: 12px; max-width: 540px; width: 100%;
            max-height: 75vh; overflow: hidden;
            display: flex; flex-direction: column;
            box-shadow: 0 20px 60px rgba(27,42,74,0.18);
        }
        .modal-header {
            padding: 20px 24px; border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
        }
        .modal-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.4rem; font-weight: 500; color: var(--navy);
        }
        .modal-close {
            background: none; border: none;
            color: var(--text-muted); cursor: pointer;
            padding: 4px; display: flex; transition: color 0.2s;
        }
        .modal-close:hover { color: var(--navy); }
        .modal-close svg { width: 18px; height: 18px; }
        .modal-body {
            padding: 24px; overflow-y: auto;
            font-size: 0.83rem; color: var(--text-muted); line-height: 1.75;
        }
        .modal-body p { margin-bottom: 12px; }
        .modal-body p:last-child { margin-bottom: 0; }
        .modal-footer-bar {
            padding: 14px 24px; border-top: 1px solid var(--border);
            display: flex; justify-content: flex-end;
        }
        .btn-secondary {
            padding: 9px 20px;
            background: var(--surface); border: 1.5px solid var(--border);
            border-radius: 7px; font-family: 'DM Sans', sans-serif;
            font-size: 0.8rem; color: var(--text-muted); cursor: pointer;
            transition: all 0.2s;
        }
        .btn-secondary:hover { border-color: var(--navy); color: var(--navy); }

        /* Animations */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .auth-header { animation: fadeUp 0.45s ease both; }
        .form-card   { animation: fadeUp 0.45s 0.08s ease both; }
        .terms-card  { animation: fadeUp 0.45s 0.14s ease both; }
        .btn-submit  { animation: fadeUp 0.45s 0.20s ease both; }
        .auth-footer { animation: fadeUp 0.45s 0.26s ease both; }

        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: var(--surface); }
        ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 2px; }
        /* ── Toast ──
           Self-contained on purpose: this page loads no SweetAlert, and the
           fallback would otherwise be a blocking alert() box. */
        .rg-toast-wrap {
            position: fixed; top: 18px; right: 18px; z-index: 9999;
            display: flex; flex-direction: column; gap: 10px;
            max-width: min(380px, calc(100vw - 36px));
            pointer-events: none;
        }
        .rg-toast {
            pointer-events: auto;
            display: flex; align-items: flex-start; gap: 10px;
            padding: 12px 14px; border-radius: 10px;
            background: #fff; color: #1a202c;
            font-size: 0.82rem; line-height: 1.45; font-weight: 500;
            box-shadow: 0 8px 30px rgba(16, 24, 40, 0.16);
            border-left: 4px solid #E53E3E;
            animation: rgToastIn 0.22s ease both;
        }
        .rg-toast.is-success { border-left-color: #38A169; }
        .rg-toast.is-leaving { animation: rgToastOut 0.2s ease both; }
        .rg-toast-ico { flex: 0 0 auto; font-weight: 700; color: #E53E3E; }
        .rg-toast.is-success .rg-toast-ico { color: #38A169; }
        .rg-toast-close {
            flex: 0 0 auto; background: none; border: 0; cursor: pointer;
            color: #94a3b8; font-size: 1rem; line-height: 1; padding: 0 2px;
        }
        @keyframes rgToastIn  { from { opacity: 0; transform: translateX(16px); } to { opacity: 1; transform: none; } }
        @keyframes rgToastOut { from { opacity: 1; } to { opacity: 0; transform: translateX(16px); } }

        @media (prefers-reduced-motion: reduce) {
            .rg-toast, .rg-toast.is-leaving { animation: none; }
        }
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
        .auth-footer { border-top: 1px solid #E4E4E4; color: #5F5F5A; margin-top: 28px; padding-top: 18px; }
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

    <!-- LEFT STICKY PANEL -->
    <div class="auth-left">
        <canvas id="circleCanvas"></canvas>

        <div class="auth-left-brand">
            <img src="<?= base_url('assets/logo/angc-logo-dark.png') ?>" alt="Nivara Grand" />
        </div>

        <div class="auth-left-content">
            <div class="auth-left-divider"></div>
            <h2 class="auth-left-tagline">Your plot.<br><em>Your plans.</em><br>Nivara Grand.</h2>
            <p class="auth-left-sub">Explore Nivara Grand, our plotting project. Manage your profile, plot bookings and payments in one place.</p>

            <div class="auth-steps">
                <div class="auth-step active">
                    <div class="auth-step-dot"></div>
                    <span>Create your account</span>
                </div>
                <div class="auth-step">
                    <div class="auth-step-dot"></div>
                    <span>Verify your email</span>
                </div>
                <div class="auth-step">
                    <div class="auth-step-dot"></div>
                    <span>Choose your land parcel</span>
                </div>
                <div class="auth-step">
                    <div class="auth-step-dot"></div>
                    <span>Start growing</span>
                </div>
            </div>
        </div>
    </div>

    <!-- RIGHT FORM PANEL -->
    <div class="auth-right">
        <div class="auth-right-inner">

            <div class="auth-mobile-logo">
                <img src="<?= base_url('assets/logo/angc-logo-dark.png') ?>" alt="Nivara Grand" />
            </div>

            <div class="auth-header">
                <span class="auth-eyebrow">Join Nivara Grand</span>
                <h1 class="auth-title">Create your account.</h1>
                <p class="auth-subtitle">Create your Nivara Grand account to manage your plot booking</p>
            </div>

            <?php if (!empty($ref_name)): ?>
            <div class="ref-badge">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                </svg>
                Referred by <strong><?= esc($ref_name) ?></strong>
            </div>
            <?php endif; ?>

            <?php
                // Collect all server-side errors into one array
                $allErrors = [];
                if (isset($validation)) {
                    foreach ($validation->getErrors() as $e) $allErrors[] = $e;
                }
                if (session()->getFlashdata('error')) {
                    $fe = session()->getFlashdata('error');
                    if (is_array($fe)) foreach ($fe as $e) $allErrors[] = $e;
                    else $allErrors[] = $fe;
                }
                // A validation error can be retained both in the validation bag
                // and flash data after a redirect. Show it once, not twice.
                $allErrors = array_values(array_unique(array_filter($allErrors, static fn($e) => trim((string) $e) !== '')));
            ?>
            <?php if (!empty($allErrors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($allErrors as $e): ?>
                            <li><?= esc($e) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>

            <?php if (isset($ref_error)): ?>
                <div class="alert alert-info" role="status">
                    <p class="mb-2"><strong><?= esc($ref_error) ?></strong>
                        Ask the person who told you about us for their link, or leave us your number and we will help you.</p>
                    <p class="mb-0"><a href="<?= site_url('contact/') ?>">Contact us</a> &nbsp;·&nbsp; <a href="<?= site_url('plots/') ?>">See plots and prices</a></p>
                </div>
            <?php endif; ?>

            <form action="/registerref" method="POST" id="registerForm" novalidate <?= isset($ref_error) ? 'hidden' : '' ?>>
                <?= csrf_field() ?>

                <!-- Personal Info -->
                <div class="form-card">
                    <div class="form-section-label">Personal Information</div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="first_name">First Name</label>
                            <div class="input-wrapper">
                                <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                                    <circle cx="12" cy="7" r="4"/>
                                </svg>
                                <input type="text" class="form-control" id="first_name" name="first_name"
                                       placeholder="First name" required maxlength="50" value="<?= old('first_name', service('request')->getPost('first_name') ?? '') ?>" />
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="last_name">Last Name</label>
                            <div class="input-wrapper">
                                <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                                    <circle cx="12" cy="7" r="4"/>
                                </svg>
                                <input type="text" class="form-control" id="last_name" name="last_name"
                                       placeholder="Last name" required maxlength="50" value="<?= old('last_name', service('request')->getPost('last_name') ?? '') ?>" />
                            </div>
                        </div>
                    </div>

                    <div class="form-section-label">Contact Details</div>

                    <div class="form-group">
                        <label class="form-label" for="email">Email Address</label>
                        <div class="input-wrapper">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <input type="email" class="form-control" id="email" name="email"
                                   placeholder="you@example.com" required maxlength="100"
                                   value="<?= old('email', service('request')->getPost('email') ?? '') ?>" autocomplete="email" />
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="mobile">Mobile Number</label>
                        <div class="input-wrapper">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.8 19.79 19.79 0 01.12 1.18 2 2 0 012.11 0h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L6.13 7.91A16 16 0 0016.1 17.88l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/>
                            </svg>
                            <input type="tel" class="form-control" id="mobile" name="mobile"
                                   placeholder="10-digit mobile number" required maxlength="10"
                                   value="<?= old('mobile', service('request')->getPost('mobile') ?? '') ?>"
                                   onkeypress="return /[0-9]/.test(String.fromCharCode(event.charCode))" />
                        </div>
                    </div>

                    <?php if (isset($sponsor) && substr((string) $sponsor, -2) === 'br'): ?>
                    <!-- Broker code links only. Optional: it can be added later from the profile. -->
                    <div class="form-group">
                        <label class="form-label" for="rera_agent_no">RERA Agent Number <span style="font-weight:400;text-transform:none;opacity:.7;">(optional)</span></label>
                        <div class="input-wrapper">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M9 12l2 2 4-4M7.8 4.7a3.4 3.4 0 001.9-.8 3.4 3.4 0 014.6 0 3.4 3.4 0 001.9.8 3.4 3.4 0 013.1 3.1c.1.7.3 1.4.8 1.9a3.4 3.4 0 010 4.6 3.4 3.4 0 00-.8 1.9 3.4 3.4 0 01-3.1 3.1 3.4 3.4 0 00-1.9.8 3.4 3.4 0 01-4.6 0 3.4 3.4 0 00-1.9-.8 3.4 3.4 0 01-3.1-3.1 3.4 3.4 0 00-.8-1.9 3.4 3.4 0 010-4.6 3.4 3.4 0 00.8-1.9 3.4 3.4 0 013.1-3.1z"/>
                            </svg>
                            <input type="text" class="form-control" id="rera_agent_no" name="rera_agent_no"
                                   placeholder="As printed on your certificate" maxlength="60"
                                   value="<?= esc(old('rera_agent_no', service('request')->getPost('rera_agent_no') ?? '')) ?>" autocomplete="off" />
                        </div>
                        <div class="strength-label" style="margin-top:6px;">Needed to earn commission on plot sales. You can also add it later from your profile.</div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Security -->
                <div class="form-card">
                    <div class="form-section-label">Security</div>

                    <div class="form-group">
                        <label class="form-label" for="password">Password</label>
                        <div class="input-wrapper">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <rect x="3" y="11" width="18" height="11" rx="2"/>
                                <path d="M7 11V7a5 5 0 0110 0v4"/>
                            </svg>
                            <input type="password" class="form-control input-password" id="password" name="password"
                                   placeholder="Min. 10 chars, 1 special character" required minlength="10" maxlength="30"
                                   onkeyup="checkPasswordStrength(this.value)" autocomplete="new-password" />
                            <button type="button" class="btn-toggle-pass" onclick="togglePass('password', this)" aria-label="Toggle">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                        <div class="password-strength" id="strengthContainer" style="display:none;">
                            <div class="strength-bar">
                                <div class="strength-segment" id="seg1"></div>
                                <div class="strength-segment" id="seg2"></div>
                                <div class="strength-segment" id="seg3"></div>
                                <div class="strength-segment" id="seg4"></div>
                                <div class="strength-segment" id="seg5"></div>
                            </div>
                            <div class="strength-label" id="strengthLabel"></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="confirm_password">Confirm Password</label>
                        <div class="input-wrapper">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <input type="password" class="form-control input-password" id="confirm_password" name="confirm_password"
                                   placeholder="Re-enter your password" required autocomplete="new-password" />
                            <button type="button" class="btn-toggle-pass" onclick="togglePass('confirm_password', this)" aria-label="Toggle">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                        <div class="strength-label" id="matchLabel" style="margin-top:6px;"></div>
                    </div>
                </div>

                <?php $companyBrokerEnabled = ((new \App\Models\SettingModel())->getSetting('company_broker_enabled') ?? 'false') === 'true'; ?>
                <?php if ($companyBrokerEnabled): ?>
                <!-- Company Broker registration (optional; feature-flagged) -->
                <div class="form-card">
                    <div class="form-section-label">Business / Company</div>
                    <label class="checkbox-label" style="margin-bottom:12px;">
                        <input type="checkbox" id="register_as_company" name="register_as_company" value="1" onchange="toggleCompanyFields(this.checked)" <?= old('register_as_company') ? 'checked' : '' ?> />
                        <span>Register as a <strong>Company</strong> (business entity) instead of an individual.</span>
                    </label>
                    <div id="companyFields" style="display:none;">
                        <div class="form-group">
                            <label class="form-label" for="legal_name">Legal / Business Name</label>
                            <input type="text" class="form-control" id="legal_name" name="legal_name" placeholder="Registered company name" maxlength="255" value="<?= old('legal_name') ?>" />
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="company_type">Company Type</label>
                            <select class="form-control" id="company_type" name="company_type">
                                <option value="">— Select —</option>
                                <?php foreach (['Proprietorship', 'LLC', 'Private Limited', 'Public Limited'] as $ct): ?>
                                    <option value="<?= $ct ?>" <?= old('company_type') === $ct ? 'selected' : '' ?>><?= $ct ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="company_state">GST State Code (2 digits)</label>
                            <input type="text" class="form-control" id="company_state" name="company_state" placeholder="e.g. 06 (Haryana)" maxlength="2" value="<?= old('company_state') ?>" />
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="company_cin">CIN (optional)</label>
                            <input type="text" class="form-control" id="company_cin" name="company_cin" placeholder="Company CIN" maxlength="30" value="<?= old('company_cin') ?>" />
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="company_address">Registered Address (optional)</label>
                            <input type="text" class="form-control" id="company_address" name="company_address" placeholder="Registered office address" value="<?= old('company_address') ?>" />
                        </div>
                        <label class="checkbox-label" style="margin:8px 0 12px;">
                            <input type="checkbox" id="company_is_gst" name="company_is_gst" value="1" onchange="toggleGstFields(this.checked)" <?= old('company_is_gst') ? 'checked' : '' ?> />
                            <span>This company is <strong>GST registered</strong>.</span>
                        </label>
                        <div id="gstFields" style="display:none;">
                            <div class="form-group">
                                <label class="form-label" for="gst_number">GSTIN (15 characters)</label>
                                <input type="text" class="form-control" id="gst_number" name="gst_number" placeholder="e.g. 06ABCDE1234F1Z5" maxlength="15" style="text-transform:uppercase" value="<?= old('gst_number') ?>" />
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="company_pan">Company PAN (for LLC / Pvt / Public Ltd)</label>
                                <input type="text" class="form-control" id="company_pan" name="company_pan" placeholder="Company PAN" maxlength="10" style="text-transform:uppercase" value="<?= old('company_pan') ?>" />
                            </div>
                        </div>
                    </div>
                </div>
                <script>
                    function toggleCompanyFields(on){ document.getElementById('companyFields').style.display = on ? '' : 'none'; }
                    function toggleGstFields(on){ document.getElementById('gstFields').style.display = on ? '' : 'none'; }
                    document.addEventListener('DOMContentLoaded', function(){
                        var rc = document.getElementById('register_as_company'); if (rc && rc.checked) toggleCompanyFields(true);
                        var gc = document.getElementById('company_is_gst'); if (gc && gc.checked) toggleGstFields(true);
                    });
                </script>
                <?php endif; ?>

                <?php if (!empty($ref)): ?>
                    <input type="hidden" name="ref" value="<?= esc($ref) ?>">
                <?php endif; ?>

                <!-- Hidden sponsor field — populated from URL via controller -->
                <input type="hidden" id="sponsor" name="sponsor" value="<?= isset($sponsor) ? esc($sponsor) : '' ?>" />
                <?php if (!empty($source_member)): ?>
                    <!-- Team-agent attribution tag (company teams) -->
                    <input type="hidden" name="source_member" value="<?= (int) $source_member ?>" />
                <?php endif; ?>

                <!-- Terms & Consent -->
                <div class="terms-card">
                    <label class="checkbox-label" style="margin-bottom: 14px;">
                        <input type="checkbox" id="agree_whatsapp" name="agree_whatsapp" required checked />
                        <span>I allow ANGC Infra to contact me on WhatsApp for promotions and transactional messages.</span>
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" id="agree_terms" name="agree_terms" required />
                        <span>I agree to the <a href="#" class="terms-link" onclick="openModal(event)">Terms &amp; Conditions</a> and confirm I am 18 years of age or older.</span>
                    </label>
                </div>

                <button type="submit" class="btn-submit">Create Account</button>
            </form>

            <div class="auth-footer">
                <p>Already registered? <a href="/login">Sign in</a> &nbsp;·&nbsp; <a href="/">Back to ANGC Infra</a></p>
            </div>

        </div>
    </div>
</div>

<!-- Terms Modal -->
<div class="modal-overlay" id="termsModal">
    <div class="modal-box">
        <div class="modal-header">
            <h2 class="modal-title">Nivara Grand — Terms &amp; Conditions</h2>
            <button class="modal-close" onclick="closeModal()" aria-label="Close">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M18 6L6 18M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <div class="modal-body">
            <p>By registering on the Nivara Grand platform, you agree to the following terms and conditions governing your participation in the Nivara Grand plotting project. Please read them carefully before creating your account.</p>
            <p>Nivara Grand reserves the right to verify all submitted information. Any false or misleading information may result in account suspension or termination without prior notice.</p>
            <p>All investment decisions made through the ANGC Infra platform are subject to applicable laws and regulations. Users are responsible for understanding the risks involved in any investment activity.</p>
            <p>Your personal data is handled in accordance with our Privacy Policy. We do not sell or share your information with third parties without your explicit consent.</p>
            <p>Nivara Grand reserves the right to update these terms at any time. Continued use of the platform constitutes acceptance of the revised terms.</p>
        </div>
        <div class="modal-footer-bar">
            <button class="btn-secondary" onclick="closeModal()">Close</button>
        </div>
    </div>
</div>

<script src="<?= base_url('assets/js/vendor.min.js') ?>"></script>
<script src="<?= base_url('assets/js/app.js?v=20261026') ?>"></script>
<script>
    /* ── Password toggle ── */
    function togglePass(fieldId, btn) {
        const input = document.getElementById(fieldId);
        const isText = input.type === 'text';
        input.type = isText ? 'password' : 'text';
        const eyeOpen  = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
        const eyeClosed = '<path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24M1 1l22 22"/>';
        btn.querySelector('svg').innerHTML = isText ? eyeOpen : eyeClosed;
    }

    /* ── Password rules ── */
    // Keep the browser guidance aligned with the server-side password rule.
    function getPasswordErrors(pwd) {
        const errors = [];
        if (pwd.length < 10)                                        errors.push('At least 10 characters');
        if (!/[A-Z]/.test(pwd))                                     errors.push('At least one uppercase letter');
        if (!/[a-z]/.test(pwd))                                     errors.push('At least one lowercase letter');
        if (!/[0-9]/.test(pwd))                                     errors.push('At least one number');
        const specials = (pwd.match(/[^A-Za-z0-9]/g) || []).length;
        if (specials < 1)                                           errors.push('At least 1 special character (!@#$%^&* etc.)');
        return errors;
    }

    function checkPasswordStrength(pwd) {
        const c = document.getElementById('strengthContainer');
        if (!pwd) { c.style.display = 'none'; return; }
        c.style.display = 'block';

        const errs = getPasswordErrors(pwd);
        const passed = 5 - errs.length; // 0-5 criteria met

        const colors = ['#E53E3E','#E53E3E','#DD6B20','#D69E2E','#38A169','#276749'];
        const labels = ['','Very Weak','Weak','Fair','Good','Strong'];
        const col = colors[passed];

        for (let i = 1; i <= 5; i++) {
            document.getElementById('seg'+i).style.background = i <= passed ? col : '#DDE8DC';
        }
        const lbl = document.getElementById('strengthLabel');
        if (errs.length === 0) {
            lbl.textContent = '✓ Strong password';
            lbl.style.color = '#276749';
        } else {
            lbl.textContent = '✗ ' + errs[0]; // show the first unmet rule
            lbl.style.color = col;
        }

        // also recheck confirm field
        const cpwd = document.getElementById('confirm_password').value;
        if (cpwd) updateMatchLabel(cpwd, pwd);
    }

    /* ── Confirm password match ── */
    function updateMatchLabel(cpwd, pwd) {
        const lbl   = document.getElementById('matchLabel');
        const input = document.getElementById('confirm_password');
        // clear old hint to avoid duplication with setFieldError
        const hint = document.getElementById('hint_confirm_password');
        if (hint) hint.textContent = '';
        if (!cpwd) {
            lbl.textContent = '';
            input.style.borderColor = '';
            input.style.boxShadow   = '';
            return;
        }
        const match = cpwd === pwd;
        lbl.textContent = match ? '\u2713 Passwords match' : '\u2717 Passwords do not match';
        lbl.style.color  = match ? '#38A169' : '#E53E3E';
        input.style.borderColor = match ? '#38A169' : '#E53E3E';
        input.style.boxShadow   = match
            ? '0 0 0 3px rgba(56,161,105,0.12)'
            : '0 0 0 3px rgba(229,62,62,0.12)';
    }

    document.getElementById('confirm_password').addEventListener('input', function() {
        updateMatchLabel(this.value, document.getElementById('password').value);
    });

    // Re-check confirm whenever password itself changes
    document.getElementById('password').addEventListener('input', function() {
        const cpwd = document.getElementById('confirm_password').value;
        if (cpwd) updateMatchLabel(cpwd, this.value);
    });

    /* ── Inline field error helper ── */
    function setFieldError(fieldId, message) {
        const input = document.getElementById(fieldId);
        input.style.borderColor = '#E53E3E';
        input.style.boxShadow   = '0 0 0 3px rgba(229,62,62,0.12)';
        let hint = document.getElementById('hint_' + fieldId);
        if (!hint) {
            hint = document.createElement('div');
            hint.id = 'hint_' + fieldId;
            hint.style.cssText = 'font-size:0.7rem;color:#E53E3E;margin-top:5px;';
            input.closest('.input-wrapper').after(hint);
        }
        hint.textContent = '✗ ' + message;
    }

    function clearFieldError(fieldId) {
        const input = document.getElementById(fieldId);
        input.style.borderColor = '';
        input.style.boxShadow   = '';
        const hint = document.getElementById('hint_' + fieldId);
        if (hint) hint.textContent = '';
    }

    /* ── Live field validation on blur ── */
    document.getElementById('first_name').addEventListener('blur', function() {
        this.value.trim() ? clearFieldError('first_name') : setFieldError('first_name', 'First name is required');
    });
    document.getElementById('last_name').addEventListener('blur', function() {
        this.value.trim() ? clearFieldError('last_name') : setFieldError('last_name', 'Last name is required');
    });
    document.getElementById('email').addEventListener('blur', function() {
        /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.value) ? clearFieldError('email') : setFieldError('email', 'Enter a valid email address');
    });
    document.getElementById('mobile').addEventListener('blur', function() {
        /^[0-9]{10}$/.test(this.value) ? clearFieldError('mobile') : setFieldError('mobile', 'Enter a valid 10-digit mobile number');
    });
    document.getElementById('password').addEventListener('blur', function() {
        const errs = getPasswordErrors(this.value);
        errs.length ? setFieldError('password', errs[0]) : clearFieldError('password');
    });
    document.getElementById('confirm_password').addEventListener('blur', function() {
        this.value === document.getElementById('password').value
            ? clearFieldError('confirm_password')
            : setFieldError('confirm_password', 'Passwords do not match');
    });

    /* ── Form submit — full client-side guard ── */
    document.getElementById('registerForm').addEventListener('submit', function(e) {
        let valid = true;
        const fields = [
            { id: 'first_name',       check: v => v.trim().length > 0,                         msg: 'First name is required' },
            { id: 'last_name',        check: v => v.trim().length > 0,                         msg: 'Last name is required' },
            { id: 'email',            check: v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v),        msg: 'Enter a valid email address' },
            { id: 'mobile',           check: v => /^[0-9]{10}$/.test(v),                       msg: 'Enter a valid 10-digit mobile number' },
        ];

        fields.forEach(f => {
            const val = document.getElementById(f.id).value;
            if (!f.check(val)) { setFieldError(f.id, f.msg); valid = false; }
            else clearFieldError(f.id);
        });

        // Password strength
        const pwd = document.getElementById('password').value;
        const pwdErrs = getPasswordErrors(pwd);
        if (pwdErrs.length > 0) {
            setFieldError('password', pwdErrs[0]);
            valid = false;
        } else clearFieldError('password');

        // Confirm password — must not be empty AND must match
        const cpwd = document.getElementById('confirm_password').value;
        if (!cpwd) {
            setFieldError('confirm_password', 'Please confirm your password');
            updateMatchLabel('', pwd);
            valid = false;
        } else if (cpwd !== pwd) {
            setFieldError('confirm_password', 'Passwords do not match');
            updateMatchLabel(cpwd, pwd);
            valid = false;
        } else {
            clearFieldError('confirm_password');
            updateMatchLabel(cpwd, pwd);
        }

        // Terms checkbox
        if (!document.getElementById('agree_terms').checked) {
            document.getElementById('agree_terms').style.outline = '2px solid #E53E3E';
            valid = false;
        } else {
            document.getElementById('agree_terms').style.outline = '';
        }

        // Never a native submit. A full-page POST answers a rejection by
        // re-rendering the page, and this form loses more than most when that
        // happens: the sponsor code lives in a hidden field fed by ?ref= on the
        // GET, and the POST goes to /registerref with no query string — so the
        // code came back EMPTY, the page complained "Sponsor Code is required"
        // about a form that had been filled in correctly, and there was no way
        // to submit under that referral again without going back to the
        // original link. The sponsor's commission went with it.
        e.preventDefault();

        if (!valid) {
            scrollToFirstError();
            showToast('Please correct the highlighted fields.', 'error');
            return;
        }

        submitRegistration(this);
    });

    /* ── Toast ──
       A rejected registration is answered beside the field that caused it; the
       toast is the summary that catches the eye. Neither costs the applicant
       what they have already typed. */
    function showToast(message, tone) {
        const text = String(message || '').replace(/<[^>]+>/g, '').trim();
        if (!text) return;

        let wrap = document.getElementById('rg-toasts');
        if (!wrap) {
            wrap = document.createElement('div');
            wrap.id = 'rg-toasts';
            wrap.className = 'rg-toast-wrap';
            // Announced to screen readers, since a toast is easy to miss.
            wrap.setAttribute('role', 'status');
            wrap.setAttribute('aria-live', 'polite');
            document.body.appendChild(wrap);
        }

        const isSuccess = tone === 'success';
        const el = document.createElement('div');
        el.className = 'rg-toast' + (isSuccess ? ' is-success' : '');

        const ico = document.createElement('span');
        ico.className = 'rg-toast-ico';
        ico.textContent = isSuccess ? '✓' : '⚠';

        const body = document.createElement('span');
        body.style.flex = '1';
        body.textContent = text;          // textContent: server text is not markup

        const close = document.createElement('button');
        close.type = 'button';
        close.className = 'rg-toast-close';
        close.setAttribute('aria-label', 'Dismiss');
        close.textContent = '×';

        const dismiss = () => {
            if (!el.isConnected) return;
            el.classList.add('is-leaving');
            setTimeout(() => el.remove(), 200);
        };
        close.addEventListener('click', dismiss);

        el.append(ico, body, close);
        wrap.appendChild(el);

        // Errors linger: they usually need acting on, not just noticing.
        setTimeout(dismiss, isSuccess ? 3500 : 8000);
    }

    function scrollToFirstError() {
        const firstErr = document.querySelector('[style*="border-color: rgb(229"]');
        if (firstErr) firstErr.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    /* ── Server-side errors, placed on the fields they belong to ── */
    // The server answers with errors keyed by field name, so "that email is
    // already taken" can be shown against the email box. '_general' is the
    // catch-all for anything not attributable to one input.
    function applyServerErrors(errors) {
        if (!errors || typeof errors !== 'object') {
            showToast('Registration could not be completed. Please try again.', 'error');
            return;
        }

        const KNOWN = ['first_name', 'last_name', 'email', 'mobile', 'rera_agent_no', 'password', 'confirm_password'];
        const unplaceable = [];

        Object.keys(errors).forEach(field => {
            const msg = errors[field];
            if (KNOWN.includes(field) && document.getElementById(field)) {
                setFieldError(field, msg);
            } else {
                // sponsor, company fields, _general — nothing on screen to mark.
                unplaceable.push(msg);
            }
        });

        scrollToFirstError();

        // One toast, not one per field: six stacked toasts is worse than none.
        const first = errors.email || errors.mobile || Object.values(errors)[0];
        showToast(unplaceable.length ? unplaceable.join(' ') : first, 'error');
    }

    async function submitRegistration(form) {
        const btn = form.querySelector('.btn-submit');
        const label = btn ? btn.textContent : '';
        if (btn) { btn.disabled = true; btn.textContent = 'Creating your account…'; }

        const release = () => { if (btn) { btn.disabled = false; btn.textContent = label; } };

        let result;
        try {
            const r = await fetch(form.action, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
                body: new FormData(form),
            });

            try {
                result = await r.json();
            } catch (parseErr) {
                // Not JSON — most likely a rejected CSRF token, which CodeIgniter
                // answers with an HTML error page. Saying "check your connection"
                // there would be a lie, and reloading would empty the form.
                release();
                showToast(r.status === 403
                    ? 'Your session security token expired. Please press Create Account again.'
                    : 'The server returned an unexpected response. Please try again.', 'error');
                await refreshRegisterCsrf();
                return;
            }
        } catch (netErr) {
            release();
            showToast('Network error — your details were not submitted. Please check your connection and try again.', 'error');
            return;
        }

        // Keep the token in step: CodeIgniter rotates it on every accepted POST,
        // so without this the SECOND attempt fails on CSRF rather than on
        // anything the applicant did.
        if (result && result.csrf) {
            const el = form.querySelector('input[name="' + result.csrf.csrf_token_name + '"]');
            if (el) el.value = result.csrf.csrf_hash;
        }

        if (result && result.success && result.redirect) {
            window.location.href = result.redirect;
            return;
        }

        release();
        applyServerErrors(result && result.errors);
    }

    // Recovery for a POST whose reply we could not read: the token is spent
    // either way, so ask for the current one instead of leaving the form dead.
    async function refreshRegisterCsrf() {
        try {
            const r = await fetch('<?= site_url('register-csrf') ?>', {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
                cache: 'no-store',
            });
            const j = await r.json();
            if (j && j.csrf) {
                const el = document.querySelector('input[name="' + j.csrf.csrf_token_name + '"]');
                if (el) el.value = j.csrf.csrf_hash;
            }
        } catch { /* nothing more we can do from here */ }
    }

    /* ── Modal ── */
    function openModal(e) { e && e.preventDefault(); document.getElementById('termsModal').classList.add('open'); }
    function closeModal() { document.getElementById('termsModal').classList.remove('open'); }
    document.getElementById('termsModal').addEventListener('click', function(e) { if (e.target === this) closeModal(); });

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
        for (let i = 0; i < 16; i++) circles.push(makeCircle(true));
    }

    function makeCircle(scatter) {
        const r = 40 + Math.random() * 130;
        const speed = 0.12 + Math.random() * 0.18;
        const opacity = 0.04 + Math.random() * 0.1;
        const strokeW = 0.8 + Math.random() * 1.6;
        const isGold = Math.random() < 0.35;
        const color = isGold ? `rgba(106,175,94,${opacity})` : `rgba(28,58,26,${opacity})`;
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
            ctx.strokeStyle = c.color;
            ctx.lineWidth = c.strokeW;
            ctx.stroke();
            c.x += c.dx;
            c.y += c.dy;
            if (c.y + c.r < 0 || c.x + c.r < 0 || c.x - c.r > W) {
                Object.assign(c, makeCircle(false));
            }
        });
        raf = requestAnimationFrame(draw);
    }

    window.addEventListener('resize', () => { cancelAnimationFrame(raf); resize(); draw(); });
    resize();
    draw();
})();
</script>
</body>
</html>
