<?php
/**
 * Nivara Grand — Lock Screen (Combined Single File)
 * ================================================
 * Place this file at:  app/Views/layouts/lockscreen.php
 *
 * Include once in your main layout, just before </body>:
 *   <?= view('layouts/lockscreen') ?>
 *
 * Add to your main layout <head>:
 *   <meta name="csrf-token-name"  content="<?= csrf_token() ?>">
 *   <meta name="csrf-token-value" content="<?= csrf_hash() ?>">
 *
 * Add to app/Config/Routes.php:
 *   $routes->post('lock/verify', 'LockController::verify');
 *
 * Trigger from anywhere in your UI:
 *   <button data-action="lock-screen">Lock Screen</button>
 *   or JS:  window.LockScreen.lock()
 */

$ls_name     = session()->get('name')  ?? 'User';
$ls_email    = session()->get('email') ?? '';
$ls_parts    = explode(' ', trim($ls_name));
$ls_initials = strtoupper(
    substr($ls_parts[0], 0, 1) .
    (isset($ls_parts[1]) ? substr($ls_parts[1], 0, 1) : '')
);
?>

<!-- ═══════════════════════════════════════════════════════════
     LOCK SCREEN — STYLES
     ═══════════════════════════════════════════════════════════ -->
<style>
/* ── Blur page content when locked ── */
body.is-locked #wrapper {
    filter: blur(6px) brightness(0.92);
    pointer-events: none;
    user-select: none;
    transition: filter 0.35s ease;
}

/* ── Overlay backdrop ── */
#lockscreen-overlay {
    position: fixed;
    inset: 0;
    z-index: 99999;
    display: none;
    align-items: center;
    justify-content: center;
    background: rgba(28, 58, 26, 0.45);
    backdrop-filter: blur(2px);
    -webkit-backdrop-filter: blur(2px);
    animation: ls-fade-in 0.3s ease;
}
#lockscreen-overlay.active { display: flex; }

@keyframes ls-fade-in {
    from { opacity: 0; }
    to   { opacity: 1; }
}

/* ── Card ── */
.ls-card {
    background: #EEF0F5;
    border-radius: 16px;
    box-shadow: 0 24px 64px rgba(27,42,74,0.22), 0 4px 16px rgba(27,42,74,0.1);
    width: 100%;
    max-width: 400px;
    margin: 16px;
    padding: 44px 40px 36px;
    position: relative;
    animation: ls-slide-up 0.35s cubic-bezier(0.34,1.3,0.64,1);
    border-top: 3px solid #4A7C3F;
}

@keyframes ls-slide-up {
    from { opacity: 0; transform: translateY(28px) scale(0.97); }
    to   { opacity: 1; transform: translateY(0)    scale(1); }
}

/* ── Avatar ── */
.ls-avatar {
    width: 72px; height: 72px; border-radius: 50%;
    background: rgba(74,124,63,0.1);
    border: 2px solid rgba(74,124,63,0.25);
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 20px;
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.9rem; font-weight: 500;
    color: #1C3A1A; letter-spacing: -0.02em;
}

/* ── Lock badge on avatar ── */
.ls-lock-badge {
    position: absolute; top: -1px; right: -1px;
    width: 22px; height: 22px;
    background: #4A7C3F; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    border: 2px solid #EEF0F5;
}
.ls-lock-badge svg { width: 10px; height: 10px; color: #fff; }

/* ── Typography ── */
.ls-eyebrow {
    font-size: 0.65rem; font-weight: 500;
    letter-spacing: 0.2em; text-transform: uppercase;
    color: #4A7C3F; text-align: center;
    margin-bottom: 6px; display: block;
}
.ls-name {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.7rem; font-weight: 500;
    color: #1C3A1A; text-align: center;
    letter-spacing: -0.01em; margin-bottom: 4px;
}
.ls-hint {
    font-size: 0.8rem; color: #7A8499;
    font-weight: 300; text-align: center; margin-bottom: 28px;
}

/* ── Divider ── */
.ls-divider {
    width: 32px; height: 2px;
    background: linear-gradient(90deg, #4A7C3F, #6AAF5E);
    border-radius: 2px; margin: 0 auto 28px;
}

/* ── Alert box ── */
.ls-alert {
    padding: 10px 14px; border-radius: 7px;
    font-size: 0.8rem; margin-bottom: 16px;
    display: none; line-height: 1.5;
}
.ls-alert.danger  { background: #FEF2F2; border: 1px solid #FECACA; color: #B91C1C; }
.ls-alert.success { background: #F0FDF4; border: 1px solid #BBF7D0; color: #15803D; }
.ls-alert.visible { display: block; }

/* ── Label ── */
.ls-label {
    display: block; font-size: 0.7rem; font-weight: 500;
    letter-spacing: 0.09em; text-transform: uppercase;
    color: #7A8499; margin-bottom: 7px;
}

/* ── Input ── */
.ls-input-wrap { position: relative; margin-bottom: 6px; }
.ls-input-icon {
    position: absolute; left: 13px; top: 50%;
    transform: translateY(-50%);
    color: #7A8499; width: 14px; height: 14px;
    pointer-events: none; opacity: 0.5;
}
.ls-input {
    width: 100%; background: #FAFAF8;
    border: 1.5px solid #E5E1D8; border-radius: 8px;
    padding: 12px 44px 12px 38px;
    font-family: 'DM Sans', sans-serif; font-size: 0.875rem;
    color: #1B2A4A; outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
    -webkit-appearance: none;
}
.ls-input::placeholder { color: rgba(122,132,153,0.4); }
.ls-input:focus {
    border-color: #4A7C3F; background: #fff;
    box-shadow: 0 0 0 3px rgba(74,124,63,0.1);
}
.ls-input.error   { border-color: #E53E3E !important; box-shadow: 0 0 0 3px rgba(229,62,62,0.1)  !important; }
.ls-input.success { border-color: #38A169 !important; box-shadow: 0 0 0 3px rgba(56,161,105,0.1) !important; }

/* ── Eye toggle ── */
.ls-eye-btn {
    position: absolute; right: 12px; top: 50%;
    transform: translateY(-50%);
    background: none; border: none;
    color: #7A8499; cursor: pointer;
    padding: 4px; display: flex; align-items: center;
    transition: color 0.2s;
}
.ls-eye-btn:hover { color: #4A7C3F; }
.ls-eye-btn svg { width: 14px; height: 14px; }

/* ── Field hint ── */
.ls-field-hint {
    font-size: 0.68rem; color: #E53E3E;
    min-height: 16px; padding: 2px 0 8px; display: none;
}
.ls-field-hint.visible { display: block; }

/* ── Submit button ── */
.ls-btn {
    width: 100%; padding: 13px;
    background: #1C3A1A; border: none; border-radius: 8px;
    font-family: 'DM Sans', sans-serif; font-size: 0.875rem;
    font-weight: 500; letter-spacing: 0.08em; text-transform: uppercase;
    color: #fff; cursor: pointer;
    transition: background 0.25s, box-shadow 0.25s, transform 0.15s;
    position: relative; overflow: hidden; margin-top: 4px;
    display: flex; align-items: center; justify-content: center; gap: 8px;
}
.ls-btn::after {
    content: ''; position: absolute; inset: 0;
    background: linear-gradient(135deg, rgba(106,175,94,0.18) 0%, transparent 60%);
    opacity: 0; transition: opacity 0.3s;
}
.ls-btn:hover        { background: #2A5227; box-shadow: 0 4px 20px rgba(27,42,74,0.2); }
.ls-btn:hover::after { opacity: 1; }
.ls-btn:active       { transform: translateY(1px); }
.ls-btn:disabled     { opacity: 0.6; cursor: not-allowed; }
.ls-btn .ls-spinner {
    width: 14px; height: 14px;
    border: 2px solid rgba(255,255,255,0.3);
    border-top-color: #fff; border-radius: 50%;
    animation: ls-spin 0.7s linear infinite; display: none;
}
.ls-btn.loading .ls-spinner  { display: block; }
.ls-btn.loading .ls-btn-text { opacity: 0.7; }

@keyframes ls-spin { to { transform: rotate(360deg); } }

/* ── Footer ── */
.ls-footer {
    margin-top: 22px; padding-top: 18px;
    border-top: 1px solid #E5E1D8;
    text-align: center; font-size: 0.78rem; color: #7A8499;
}
.ls-footer a { color: #4A7C3F; text-decoration: none; font-weight: 500; transition: color 0.2s; }
.ls-footer a:hover { color: #2A5227; }

/* ── Shake on wrong password ── */
@keyframes ls-shake {
    0%,100% { transform: translateX(0); }
    20%     { transform: translateX(-8px); }
    40%     { transform: translateX(8px); }
    60%     { transform: translateX(-5px); }
    80%     { transform: translateX(5px); }
}
.ls-card.shake { animation: ls-shake 0.45s ease; }

/* ── Lock trigger button (use anywhere in your UI) ── */
.ls-trigger-btn {
    display: inline-flex; align-items: center; gap: 6px;
    background: none; border: none; cursor: pointer;
    font-family: 'DM Sans', sans-serif; font-size: 0.82rem;
    color: inherit; padding: 6px 10px; border-radius: 6px;
    transition: background 0.15s, color 0.15s;
}
.ls-trigger-btn:hover { background: rgba(74,124,63,0.08); color: #1C3A1A; }
.ls-trigger-btn svg { width: 14px; height: 14px; }
</style>


<!-- ═══════════════════════════════════════════════════════════
     LOCK SCREEN — HTML OVERLAY
     ═══════════════════════════════════════════════════════════ -->
<div id="lockscreen-overlay" role="dialog" aria-modal="true" aria-label="Screen Locked">
    <div class="ls-card" id="ls-card">

        <!-- Avatar + lock badge -->
        <div style="position:relative; width:72px; margin:0 auto 20px;">
            <div class="ls-avatar"><?= esc($ls_initials) ?></div>
            <div class="ls-lock-badge">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                    <rect x="3" y="11" width="18" height="11" rx="2"/>
                    <path d="M7 11V7a5 5 0 0110 0v4"/>
                </svg>
            </div>
        </div>

        <span class="ls-eyebrow">Screen Locked</span>
        <h2 class="ls-name"><?= esc($ls_name) ?></h2>
        <p class="ls-hint"><?= esc($ls_email) ?></p>
        <div class="ls-divider"></div>

        <!-- Alert -->
        <div class="ls-alert danger" id="ls-alert"></div>

        <!-- Unlock form -->
        <form id="ls-form" novalidate autocomplete="off">
            <?= csrf_field() ?>

            <label class="ls-label" for="ls-password">Enter your password to unlock</label>

            <div class="ls-input-wrap">
                <svg class="ls-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <rect x="3" y="11" width="18" height="11" rx="2"/>
                    <path d="M7 11V7a5 5 0 0110 0v4"/>
                </svg>
                <input
                    type="password"
                    class="ls-input"
                    id="ls-password"
                    name="ls_password"
                    placeholder="Your password"
                    autocomplete="current-password"
                />
                <button type="button" class="ls-eye-btn" id="ls-eye-btn" aria-label="Toggle password visibility">
                    <svg id="ls-eye-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </button>
            </div>
            <div class="ls-field-hint" id="ls-hint"></div>

            <button type="submit" class="ls-btn" id="ls-submit-btn">
                <span class="ls-spinner"></span>
                <span class="ls-btn-text">Unlock</span>
            </button>
        </form>

        <div class="ls-footer">
            Not you? &nbsp;<a href="<?= base_url('logout') ?>">Sign out &amp; switch account</a>
        </div>

    </div>
</div>


<!-- ═══════════════════════════════════════════════════════════
     LOCK SCREEN — JAVASCRIPT
     ═══════════════════════════════════════════════════════════ -->
<script>
(function ($) {
    'use strict';

    /* ── Config ── */
    var LS = {
        // verifyUrl:    BASE_URL + 'lock/verify',
        verifyUrl:    <?= '\''.esc(base_url()).'\'' ?> + 'lock/verify',
        // Locking remains available from the account menu. Do not interrupt an
        // active dashboard session with an unexplained automatic overlay.
        autoLockMins: 0,            // 0 = disabled
        storageKey:   'df_locked',
    };

    /* ── State ── */
    var autoLockTimer = null;
    var isLocked      = false;

    /* ── Element refs ── */
    var $overlay = $('#lockscreen-overlay');
    var $card    = $('#ls-card');
    var $input   = $('#ls-password');
    var $hint    = $('#ls-hint');
    var $alert   = $('#ls-alert');
    var $btn     = $('#ls-submit-btn');
    var $eyeBtn  = $('#ls-eye-btn');
    var $eyeIcon = $('#ls-eye-icon');

    /* ── Lock ── */
    function lock() {
        if (isLocked) return;
        isLocked = true;
        sessionStorage.setItem(LS.storageKey, '1');
        $('body').addClass('is-locked');
        $overlay.addClass('active');
        clearAutoLockTimer();
        setTimeout(function () { $input.focus(); }, 380);
    }

    /* ── Unlock ── */
    function unlock() {
        isLocked = false;
        sessionStorage.removeItem(LS.storageKey);
        $overlay.removeClass('active');
        $('body').removeClass('is-locked');
        $input.val('').removeClass('error success');
        $hint.text('').removeClass('visible');
        $alert.text('').removeClass('visible danger success');
        $btn.removeClass('loading').prop('disabled', false);
        $btn.find('.ls-btn-text').text('Unlock');
        startAutoLockTimer();
    }

    /* ── Shake card ── */
    function shakeCard() {
        $card.addClass('shake');
        setTimeout(function () { $card.removeClass('shake'); }, 500);
    }

    /* ── Field error helpers ── */
    function showFieldError(msg) {
        $input.addClass('error').removeClass('success');
        $hint.text('✗ ' + msg).addClass('visible');
    }
    function clearFieldError() {
        $input.removeClass('error success');
        $hint.text('').removeClass('visible');
    }

    /* ── Alert helpers ── */
    function showAlert(msg, type) {
        $alert.text(msg).removeClass('danger success').addClass(type || 'danger').addClass('visible');
    }
    function clearAlert() {
        $alert.text('').removeClass('visible danger success');
    }

    /* ── Password eye toggle ── */
    $eyeBtn.on('click', function () {
        var isText = $input.attr('type') === 'text';
        $input.attr('type', isText ? 'password' : 'text');
        $eyeIcon.html(isText
            ? '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>'
            : '<path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24M1 1l22 22"/>'
        );
    });

    /* ── Clear errors on typing ── */
    $input.on('input', function () {
        if ($(this).hasClass('error')) clearFieldError();
        clearAlert();
    });

    /* ── Form submit → AJAX verify ── */
    $('#ls-form').on('submit', function (e) {
        e.preventDefault();

        var pwd = $.trim($input.val());
        clearAlert();

        if (!pwd) {
            showFieldError('Please enter your password');
            $input.focus();
            return;
        }

        $btn.addClass('loading').prop('disabled', true);
        $btn.find('.ls-btn-text').text('Verifying…');

        var csrfField = $('#ls-form input[type="hidden"]');
        var csrfData  = {};
        csrfData[csrfField.attr('name')] = csrfField.val();

        $.ajax({
            url:      LS.verifyUrl,
            type:     'POST',
            data:     $.extend({ password: pwd }, csrfData),
            dataType: 'json',
            success: function (res) {
                if (res.csrf_name && res.csrf_token) {
                    csrfField.attr('name', res.csrf_name).val(res.csrf_token);
                }
                if (res.success) {
                    $input.addClass('success');
                    $btn.find('.ls-btn-text').text('Unlocked ✓');
                    setTimeout(unlock, 400);
                } else {
                    $btn.removeClass('loading').prop('disabled', false);
                    $btn.find('.ls-btn-text').text('Unlock');
                    showFieldError(res.message || 'Incorrect password. Please try again.');
                    showAlert(res.message   || 'Incorrect password. Please try again.', 'danger');
                    shakeCard();
                    $input.val('').focus();
                }
            },
            error: function (xhr) {
                $btn.removeClass('loading').prop('disabled', false);
                $btn.find('.ls-btn-text').text('Unlock');
                var msg = 'Something went wrong. Please try again.';
                try { var j = JSON.parse(xhr.responseText); if (j.message) msg = j.message; } catch (ex) {}
                showAlert(msg, 'danger');
                shakeCard();
                $input.focus();
            }
        });
    });

    /* ── Auto-lock timer ── */
    function startAutoLockTimer() {
        clearAutoLockTimer();
        if (!LS.autoLockMins) return;
        autoLockTimer = setTimeout(lock, LS.autoLockMins * 60 * 1000);
    }
    function clearAutoLockTimer() {
        if (autoLockTimer) { clearTimeout(autoLockTimer); autoLockTimer = null; }
    }

    // Reset timer on any user activity
    $(document).on('mousemove keydown click touchstart', function () {
        if (!isLocked) startAutoLockTimer();
    });

    /* ── Manual trigger: data-action="lock-screen" ── */
    $(document).on('click', '[data-action="lock-screen"]', function (e) {
        e.preventDefault();
        lock();
    });

    /* ── Block ESC while locked ── */
    $(document).on('keydown', function (e) {
        if (isLocked && (e.key === 'Escape' || e.keyCode === 27)) {
            e.preventDefault();
            $input.focus();
        }
    });

    /* ── Restore lock state on page refresh ── */
    if (sessionStorage.getItem(LS.storageKey) === '1') {
        setTimeout(lock, 100);
    } else {
        startAutoLockTimer();
    }

    /* ── Public API ── */
    window.LockScreen = { lock: lock, unlock: unlock };

})(jQuery);
</script>
