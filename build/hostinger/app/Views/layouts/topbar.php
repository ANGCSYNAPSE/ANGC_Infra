<?php
// Panel theme (all roles): inlined by layouts/_theme.php. This block adds the smooth section-switching loader.
if (true): ?>
<div id="ang-loader" aria-hidden="true"><span class="ang-bar"></span><div class="ang-veil"><span class="ang-spin"></span></div></div>
<script>
// Section switching: show a loader straight away and keep the sidebar exactly where it was,
// instead of the page appearing to rebuild itself.
(function () {
    var loader = document.getElementById('ang-loader');
    var KEY = 'ang.sidebar.scroll';
    function scroller() {
        var el = document.getElementById('sidebar-menu');
        while (el && el !== document.body) {
            var st = getComputedStyle(el);
            if ((st.overflowY === 'auto' || st.overflowY === 'scroll') && el.scrollHeight > el.clientHeight) return el;
            el = el.parentElement;
        }
        return document.querySelector('.leftside-menu .simplebar-content-wrapper') || null;
    }
    var guard;
    function show() { loader.classList.add('on'); clearTimeout(guard); guard = setTimeout(hide, 15000); }   // never leave the page blocked
    function hide() { loader.classList.remove('on'); }
    function remember() { try { var s = scroller(); if (s) sessionStorage.setItem(KEY, String(s.scrollTop)); } catch (e) {} }
    function restore() { try { var v = sessionStorage.getItem(KEY), s = scroller(); if (v !== null && s) s.scrollTop = parseInt(v, 10) || 0; } catch (e) {} }

    document.addEventListener('click', function (e) {
        if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        var a = e.target.closest && e.target.closest('#sidebar-menu a[href], .navbar-custom a[href], .breadcrumb a[href]');
        if (!a || a.target === '_blank' || a.hasAttribute('download') || a.hasAttribute('data-bs-toggle')) return;
        var href = a.getAttribute('href') || '';
        if (!href || href.charAt(0) === '#' || /^(javascript|mailto|tel):/i.test(href)) return;
        var url; try { url = new URL(a.href, location.href); } catch (err) { return; }
        if (url.origin !== location.origin || (url.pathname === location.pathname && url.search === location.search)) return;
        a.classList.add('is-pending'); remember(); show();
    }, true);
    window.addEventListener('pageshow', function () { hide(); restore(); });
    window.addEventListener('beforeunload', remember);
    document.addEventListener('DOMContentLoaded', restore);
    window.addEventListener('load', restore);
})();
</script>
<?php endif; ?>
<?php
        $ar = [2,3,4,6,7,8,9,11];
        $val = '';
        // Always initialise these values. Older sessions can pre-date the
        // automatic short-code repair and therefore legitimately have no code.
        $br1val = '';
        $in1val = '';
        $verified = (int) session()->get('verified');
        if (in_array($verified, $ar, true)) {
            // The session carries the auto-generated short code when it is
            // available. Typed referral routes use /a/<code> for brokers and
            // /b/<code> for investors. The old code appended "br" / "in" to
            // the short code, which no longer matches those routes.
            $shortCode = trim((string) session()->get('tinyurl'));
            if (preg_match('/^[A-Za-z0-9_-]{1,64}$/', $shortCode)) {
                $br1val = site_url('a/' . rawurlencode($shortCode));
                $in1val = site_url('b/' . rawurlencode($shortCode));
            } else {
                // Existing sessions can pre-date short-link creation. Keep
                // their referral buttons usable immediately by falling back
                // to the full, valid registration URLs rather than hiding
                // both buttons until the user signs in again.
                $refCode = trim((string) session()->get('ref'));
                if ($refCode !== '') {
                    $br1val = site_url('register?ref=' . rawurlencode($refCode . 'br'));
                    $in1val = site_url('register?ref=' . rawurlencode($refCode . 'in'));
                }
            }
        }
        ?>
        
        <!-- Modern Topbar Custom Styles -->
        <style>
            .modern-navbar {
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(10px);
                box-shadow: 0 4px 15px rgba(0,0,0,0.03);
                border-bottom: 1px solid rgba(0,0,0,0.05);
                height: 70px !important;
                display: flex !important;
                align-items: center !important;
                padding: 0 !important;
            }
            .modern-navbar .container-fluid {
                display: flex !important;
                justify-content: space-between !important;
                align-items: center !important;
                width: 100%;
                height: 100% !important;
                padding: 0 1.5rem 0 0 !important; /* Removed padding-left to align with sidebar */
            }

            /* Fix Logo Box width and visibility logic */
            .logo-box {
                width: 240px; /* Standard expanded sidebar width */
                height: 70px;
                line-height: 70px;
                text-align: center;
                transition: all .15s ease-out;
                overflow: hidden;
                background: transparent;
            }

            /* Prevent double logos (stack them instead of flex side-by-side) */
            .logo-box .logo {
                display: none;
                height: 70px;
                line-height: 70px;
            }
            
            /* Show Dark logo by default */
            .logo-box .logo-dark {
                display: block;
            }

            /* Theme awareness: Toggle Dark/Light logo based on data attribute or body class */
            body[data-bs-theme="dark"] .logo-box .logo-dark,
            body.dark-mode .logo-box .logo-dark {
                display: none;
            }
            body[data-bs-theme="dark"] .logo-box .logo-light,
            body.dark-mode .logo-box .logo-light {
                display: block;
            }

            /* Size awareness: Toggle Small/Large logo based on sidebar state */
            .logo-box .logo-sm { display: none; }
            .logo-box .logo-lg { display: inline-block; }

            /* When sidebar is condensed */
            body[data-sidebar-size="condensed"] .logo-box {
                width: 70px;
            }
            body[data-sidebar-size="condensed"] .logo-box .logo-lg {
                display: none !important;
            }
            body[data-sidebar-size="condensed"] .logo-box .logo-sm {
                display: inline-block !important;
            }
            
            .topbar-btn {
                border-radius: 50rem !important;
                padding: 0.42rem 1rem;
                font-weight: 600;
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                border: 1px solid transparent;
                box-shadow: 0 1px 2px rgba(15,23,42,0.04);
                transition: transform 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
                text-decoration: none;
                font-size: 0.82rem;
                line-height: 1.4;
            }
            .topbar-btn:hover {
                transform: translateY(-1px);
                box-shadow: 0 5px 14px rgba(15,23,42,0.10);
            }
            /* Soft-filled pills — cohesive and calm rather than two loud solids. */
            .topbar-btn-warning {
                background-color: #fbf3dd;
                color: #8a6414;
                border-color: #f0dba3;
            }
            .topbar-btn-warning:hover { background-color: #fbf3dd; }
            .topbar-btn-primary {
                background-color: #fdeee9;
                color: #d94a2b;
                border-color: #d8ddfd;
            }
            .topbar-btn-primary:hover { background-color: #e2e7fe; }
            .topbar-badge {
                border-radius: 50rem !important;
                padding: 0.4rem 1.2rem;
                font-weight: 700;
                font-size: 0.85rem;
                display: inline-block;
                line-height: 1.5;
            }
            
            .topbar-actions, .topbar-left-actions {
                display: flex !important;
                align-items: center !important;
                height: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                list-style: none;
            }
            
            .topbar-actions > li, .topbar-left-actions > li {
                display: flex !important;
                align-items: center !important;
                height: 100% !important;
                padding: 0 !important;
            }

            /* The rule above (display:flex !important) out-specifies Bootstrap's
               .d-none, so the Broker/Investor Code buttons would otherwise show
               on every screen size. On phones/tablets these codes live in the
               sidemenu instead, so hide the topbar code buttons below the lg
               breakpoint. */
            @media (max-width: 991.98px) {
                .topbar-left-actions > li.topbar-code-item,
                .topbar-actions > li.topbar-code-item {
                    display: none !important;
                }
            }

            .modern-nav-user {
                display: flex !important;
                align-items: center !important;
                background: #f8f9fa;
                border-radius: 50rem;
                padding: 0.35rem 0.4rem 0.35rem 1.25rem !important;
                text-decoration: none !important;
                color: #333;
                font-weight: 600;
                box-shadow: 0 2px 6px rgba(0,0,0,0.05);
                height: auto !important;
                line-height: 1 !important;
            }
            .modern-nav-user img {
                border: 2px solid #fff;
                border-radius: 50%;
                margin-left: 0.5rem;
                width: 32px;
                height: 32px;
                object-fit: cover;
            }
            
            .button-menu-mobile {
                border: none;
                background: transparent;
                color: #333;
                cursor: pointer;
                padding: 0.5rem;
                display: flex;
                align-items: center;
                justify-content: center;
                height: 100%;
                min-width: 44px;
                min-height: 44px;
                border-radius: 0.375rem;
            }
            .button-menu-mobile:focus-visible {
                outline: 3px solid rgba(51, 51, 51, 0.35);
                outline-offset: -3px;
            }
            @media (min-width: 992px) {
                .button-menu-mobile { display: none !important; }
            }
            
            .icon-circle-btn {
                width: 36px;
                height: 36px;
                border-radius: 50%;
                background: #f8f9fa;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #6c757d;
                text-decoration: none;
                box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            }
            .icon-circle-btn:hover {
                background: #e9ecef;
                color: #333;
            }
            /* Phones: the 360px notification panel hung off the bell; centre it under the top bar instead. */
            @media (max-width: 575.98px) {
                #ntf-bell-trigger + .dropdown-menu {
                    position: fixed !important; inset: 84px 12px auto 12px !important; transform: none !important;
                    min-width: 0 !important; max-width: none !important; width: auto !important; margin: 0 !important;
                }
            }
        </style>

        <!-- Topbar Start -->
        <?= view('layouts/_icon_fonts') ?>
        <div class="navbar-custom modern-navbar">
            <div class="container-fluid">
                
                <?php
                    // Button configurations
                    $role   = strtolower(esc(session()->get('role_name')));
                    $verify = (int) esc(session()->get('verified'));

                    $brokerBtn   = fn() => $br1val !== ''
                        ? "<button class=\"topbar-btn topbar-btn-warning\" id=\"copyBrButton\" data-id=\"{$br1val}\"><i data-feather=\"briefcase\" class=\"icon-xs\"></i> Broker Code</button>"
                        : null;
                    $investorBtn = fn() => $in1val !== ''
                        ? "<button class=\"topbar-btn topbar-btn-primary\" id=\"copyInButton\" data-id=\"{$in1val}\"><i data-feather=\"pie-chart\" class=\"icon-xs\"></i> Investor Code</button>"
                        : null;
                    $statusBtn   = fn(string $cls, string $label) => "<span class=\"topbar-badge {$cls} shadow-sm\">{$label}</span>";

                    $br = null;
                    $in = null;
                    $pp = null;

                    // 'Investor' role only sees Investor Code; all others see both
                    helper('referral'); // for investor_broker_url_enabled()
                    $brokerInvestor = strtolower(esc(session()->get('broker_investor')));

                    $userConfig = [
                        2  => ['bg-danger-subtle text-danger',    'Un-Paid',                    false],
                        3  => ['bg-success bg-opacity-10 text-success',  'Verified &amp; Paid',        true],
                        6  => ['bg-danger-subtle text-danger',    'User - Pending KYC',         true],
                        7  => ['bg-primary-subtle text-primary',  'Company User',               true],
                        8  => ['bg-warning-subtle text-warning',  'Accounts User',              true],
                        9  => ['bg-secondary-subtle text-secondary', 'User Verifier',           true],
                        11 => ['bg-danger-subtle text-danger',    'Payment Under Verification', false],
                    ];

                    if ($role === 'admin') {
                        $pp = $statusBtn('bg-warning-subtle text-warning-emphasis', 'Admin Mode');
                    } elseif ($role === 'user') {
                        if ($verify < 3 || $verify == 4) {
                            $pp = $statusBtn('bg-danger-subtle text-danger', 'Un-Verified User');
                            $br = null;
                            $in = null;
                        } elseif (isset($userConfig[$verify])) {
                            [$ppClass, $ppLabel, $showBrIn] = $userConfig[$verify];
                            $pp = $statusBtn($ppClass, $ppLabel);
                            if ($showBrIn) {
                                // Show Broker Code for non-investors, and for investors
                                // only when an admin has granted it (broker_url_enabled).
                                $showBroker = ($brokerInvestor !== 'investor')
                                              || (function_exists('investor_broker_url_enabled') && investor_broker_url_enabled());
                                $br = $showBroker ? $brokerBtn() : null;
                                $in = $investorBtn();
                            }
                            helper('team');
                            if (is_plain_investor()) {   // plain investors cannot recruit: no referral codes
                                $br = $in = null;
                            }
                        }
                    }
                ?>

                <!-- Left Side Topbar Menu (Logo + Hamburger + Broker Code) -->
                <div class="d-flex align-items-center h-100">
                    <!-- LOGO -->
                    <div class="logo-box">
                        <a href="/" class="logo logo-dark">
                            <span class="logo-sm">
                                <img src="<?= base_url('assets/logo/angc-icon.png') ?>" alt="" height="30">
                            </span>
                            <span class="logo-lg">
                                <img src="<?= base_url('assets/logo/angc-logo-dark.png') ?>" alt="" height="38">
                            </span>
                        </a>
                        <a href="/" class="logo logo-light">
                            <span class="logo-sm">
                                <img src="<?= base_url('assets/logo/angc-icon.png') ?>" alt="" height="30">
                            </span>
                            <span class="logo-lg">
                                <img src="<?= base_url('assets/logo/angc-logo-dark.png') ?>" alt="" height="38">
                            </span>
                        </a>
                    </div>

                    <ul class="topbar-left-actions">
                        <li>
                            <button class="button-menu-mobile" type="button" aria-label="Open navigation menu" aria-controls="sidebar-menu" aria-expanded="false">
                                <i data-feather="menu"></i>
                            </button>
                        </li>
                        <li class="d-none d-lg-flex ms-2 topbar-code-item" data-live="tb-broker-code">
                            <?= $br ?>
                        </li>
                    </ul>
                </div>

                <!-- Right Side Topbar Menu (Investor + Status + Icons + Profile) -->
                <ul class="topbar-actions">
                    <li class="d-none d-lg-flex topbar-code-item" data-live="tb-investor-code">
                        <?= $in ?>
                    </li>
                    <li class="d-none d-lg-flex ms-2" data-live="tb-status">
                        <?= $pp ?>
                    </li>
                    <!-- <li class="d-none d-sm-flex ms-2">
                        <a class="icon-circle-btn" id="light-dark-mode" href="#">
                            <i data-feather="sun" class="light-mode text-warning icon-sm"></i>
                            <i data-feather="moon" class="dark-mode icon-sm"></i>
                        </a>
                    </li> -->
                    <!-- Notification Bell -->
                    <li class="dropdown notification-list">
                        <a class="nav-link dropdown-toggle nav-user arrow-none me-0" data-bs-toggle="dropdown"
                        data-bs-auto-close="outside"
                        href="#" role="button" aria-haspopup="false" aria-expanded="false"
                        id="ntf-bell-trigger" style="position:relative;">
                            <i data-feather="bell" style="width:20px;height:20px;color:#475569;"></i>
                            <span id="ntf-bell-badge" class="badge bg-danger rounded-pill"
                                style="position:absolute;top:6px;right:2px;font-size:.6rem;display:none;
                                        min-width:18px;height:18px;padding:0 5px;line-height:18px;">0</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end dropdown-lg"
                            style="min-width:360px;max-width:360px;padding:0;overflow:hidden;border-radius:14px;box-shadow:0 18px 46px rgba(15,23,42,.16);border:1px solid #eef1f6;">

                            <div style="padding:16px 18px 12px;display:flex;justify-content:space-between;align-items:center;">
                                <strong style="font-size:.95rem;color:#0f172a;">Notifications</strong>
                                <div style="display:flex;align-items:center;gap:14px;">
                                    <button type="button" id="ntf-mark-all" title="Mark all as read"
                                        style="background:none;border:none;padding:0;cursor:pointer;color:#94a3b8;display:flex;">
                                        <i data-feather="check-circle" style="width:17px;height:17px;"></i>
                                    </button>
                                    <a href="<?= site_url('notifications') ?>" style="font-size:.72rem;color:#f45d3d;text-decoration:none;font-weight:600;">View all</a>
                                </div>
                            </div>

                            <div style="padding:0 18px;display:flex;gap:22px;border-bottom:1px solid #eef1f6;">
                                <button type="button" class="ntf-tab-btn ntf-tab-active" data-tab="all"
                                    style="background:none;border:none;padding:0 0 10px;font-size:.78rem;font-weight:600;
                                           color:#0f172a;cursor:pointer;border-bottom:2px solid #f45d3d;">
                                    All <span id="ntf-tab-all-count" style="color:#94a3b8;font-weight:600;"></span>
                                </button>
                                <button type="button" class="ntf-tab-btn" data-tab="unread"
                                    style="background:none;border:none;padding:0 0 10px;font-size:.78rem;font-weight:600;
                                           color:#94a3b8;cursor:pointer;border-bottom:2px solid transparent;">
                                    Unread <span id="ntf-tab-unread-count" style="color:#94a3b8;font-weight:600;"></span>
                                </button>
                            </div>

                            <div id="ntf-bell-list" style="max-height:380px;overflow-y:auto;">
                                <div class="text-center py-4 text-muted" style="font-size:.85rem;">
                                    Loading…
                                </div>
                            </div>
                        </div>
                    </li>

                    <!-- My Account -->
                    <li class="dropdown notification-list ms-2">
                        <a class="modern-nav-user" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                            <span class="d-none d-sm-inline">
                                <?= esc(session()->get('name')) ?> <i class="uil uil-angle-down ms-1"></i>
                            </span>
                            <img src="<?= site_url(esc(session()->get('picture'))) ?>" alt="user" onerror="this.onerror=null;this.src='<?= base_url('assets/images/dummy-image-grey.jpg') ?>'">
                        </a>
                        <div class="dropdown-menu dropdown-menu-end profile-dropdown border-0 shadow-lg rounded-4 mt-2">
                            <div class="dropdown-header noti-title bg-light rounded-top-4 py-2">
                                <h6 class="text-overflow m-0 fw-bold text-primary">Welcome !</h6>
                            </div>
                            <a href="/profile" class="dropdown-item notify-item py-2">
                                <i data-feather="user" class="icon-dual icon-xs me-2"></i><span class="fw-semibold">My Account</span>
                            </a>
                            <a href="#" data-action="lock-screen" class="dropdown-item notify-item py-2">
                                <i data-feather="lock" class="icon-dual icon-xs me-2"></i><span class="fw-semibold">Lock Screen</span>
                            </a>
                            <div class="dropdown-divider my-0"></div>
                            <a href="/logout" class="dropdown-item notify-item py-2 text-danger">
                                <i data-feather="log-out" class="icon-dual icon-xs me-2 text-danger"></i><span class="fw-bold">Logout</span>
                            </a>
                        </div>
                    </li>
                </ul>

                <!-- Toast Notification -->
                <div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3 mt-3" style="z-index: 9999;">
                    <div id="myToast" class="toast text-white bg-success border-0 rounded-pill shadow-lg" role="alert" aria-live="assertive" aria-atomic="true">
                        <div class="d-flex align-items-center px-3 py-2">
                            <i data-feather="check-circle" class="me-2"></i>
                            <div class="toast-body p-0 fw-bold">
                                Code Copied Successfully.
                            </div>
                            <button type="button" class="btn-close btn-close-white ms-3" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <!-- end Topbar -->
        <?php
            // The built-in server used by `php spark serve` (PHP_SAPI ==
            // 'cli-server') processes one request at a time. A long-lived
            // EventSource connection would therefore queue every other local
            // API request. Any real web server (Apache/Nginx + PHP-FPM, which
            // is what staging and production actually run on, even a staging
            // box with CI_ENVIRONMENT=development for verbose error pages)
            // serves requests concurrently, so streaming is safe there. The
            // previous check used ENVIRONMENT !== 'development' as a proxy for
            // "not the single-threaded dev server" — but those are two
            // different things, and it silently disabled live push on every
            // staging deployment (which runs development for debug output,
            // not spark serve), leaving the bell to rely on 15s polling only.
            $notificationStreamEnabled = filter_var(
                env('notifications.streamEnabled', PHP_SAPI !== 'cli-server'),
                FILTER_VALIDATE_BOOL
            );
        ?>
<?php if (session()->get('user_id')): ?>
    <?= view('dashboard/_celebration_queue') ?>
    <?= view('dashboard/_rank_celebration') ?>
<?php endif; ?>
<?php if (strtolower((string) session()->get('role_name')) === 'user'): ?>
    <?= view('dashboard/_payment_celebration') ?>
<?php endif; ?>

        <!-- Notification Script -->
        <script>
            (function () {
                'use strict';
                var CSRF_NAME   = '<?= csrf_token() ?>';
                var CSRF_HASH   = '<?= csrf_hash() ?>';
                var FEED_URL    = '<?= site_url('notifications/feed') ?>';
                var COUNT_URL   = '<?= site_url('notifications/unreadCount') ?>';
                var MARK_URL    = '<?= site_url('notifications/markRead') ?>';
                var STREAM_URL  = '<?= site_url('notifications/stream') ?>';
                var STREAM_ENABLED = <?= $notificationStreamEnabled ? 'true' : 'false' ?>;
            
                var $bell  = document.getElementById('ntf-bell-trigger');
                var $badge = document.getElementById('ntf-bell-badge');
                var $list  = document.getElementById('ntf-bell-list');
                var $markAll = document.getElementById('ntf-mark-all');
                var $tabAllCount    = document.getElementById('ntf-tab-all-count');
                var $tabUnreadCount = document.getElementById('ntf-tab-unread-count');
                var $tabBtns = Array.prototype.slice.call(document.querySelectorAll('.ntf-tab-btn'));
                if (!$bell || !$list) return;

                var currentFeed = [];   // last feed fetched, for client-side tab filtering
                var activeTab   = 'all';
            
                // Map kind → [feather-icon-name, fg-colour, bg-colour]. Feather icons
                // are rendered via <i data-feather="name">…</i> tags which feather.replace()
                // converts to inline SVG on page load. After we inject the dropdown HTML
                // we call feather.replace() again to convert the freshly-inserted tags.
                // Same kind -> [icon, colour, background] map as the Notifications page.
                var iconForKind = <?php helper('notification'); echo json_encode(array_map(static fn ($m) => [$m[0], $m[1], $m[2]], ntf_kind_meta())); ?>;
                function esc(s) { var d = document.createElement('div'); d.textContent = s||''; return d.innerHTML; }
            
                function refreshBadge() {
                    fetch(COUNT_URL, { headers: { 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
                        .then(r => r.json())
                        .then(d => {
                            var n = parseInt(d.count || 0, 10);
                            if (n > 0) { $badge.textContent = n > 99 ? '99+' : n; $badge.style.display = ''; }
                            else       { $badge.style.display = 'none'; }
                            // The sidebar's Notifications item carries the same count.
                            var $menu = document.getElementById('ntf-menu-badge');
                            if ($menu) { $menu.textContent = n > 99 ? '99+' : n; $menu.style.display = n > 0 ? '' : 'none'; }
                            Array.prototype.forEach.call(document.getElementsByClassName('nav-badge-ntf'), function (el) {
                                el.textContent = n > 99 ? '99+' : n; el.style.display = n > 0 ? '' : 'none';
                            });
                        })
                        .catch(() => {});
                }
            
                function renderRow(n) {
                    var ico = iconForKind[n.kind] || ['bell', '#64748b', '#f1f5f9'];
                    return ''
                    + '<div class="ntf-row" data-id="' + n.id + '" data-link="' + esc(n.link || '') + '" '
                    +     'style="display:flex;gap:12px;padding:14px 18px;border-bottom:1px solid #f4f6fa;cursor:pointer;position:relative;'
                    +     (n.is_unread ? 'background:#f8fafd;' : '') + '">'
                    +   '<div style="position:relative;flex-shrink:0;">'
                    +     '<div style="width:38px;height:38px;border-radius:50%;background:' + ico[2] + ';color:' + ico[1] + ';display:flex;align-items:center;justify-content:center;">'
                    +       '<i data-feather="' + ico[0] + '" style="width:17px;height:17px;"></i></div>'
                    +     (n.is_unread ? '<span style="position:absolute;bottom:0;right:0;width:9px;height:9px;border-radius:50%;background:#43a88f;border:2px solid #fff;"></span>' : '')
                    +   '</div>'
                    +   '<div style="flex:1;min-width:0;">'
                    +     '<div style="display:flex;justify-content:space-between;align-items:flex-start;gap:8px;">'
                    +       '<div style="font-weight:600;font-size:.82rem;color:#0f172a;line-height:1.35;">' + esc(n.title) + '</div>'
                    +       '<div style="font-size:.68rem;color:#94a3b8;white-space:nowrap;flex-shrink:0;padding-top:1px;">' + esc(n.time_ago) + '</div>'
                    +     '</div>'
                    +     '<div style="font-size:.76rem;color:#64748b;line-height:1.45;margin-top:2px;max-height:38px;overflow:hidden;">' + esc(n.body) + '</div>'
                    +     (n.project_name ? '<span style="display:inline-block;margin-top:6px;font-size:.68rem;color:#f45d3d;font-weight:600;background:rgba(244,93,61,.10);border-radius:20px;padding:2px 9px;">' + esc(n.project_name) + '</span>' : '')
                    +   '</div>'
                    + '</div>';
                }

                function renderTabCounts() {
                    var unread = currentFeed.filter(function (n) { return n.is_unread; }).length;
                    if ($tabAllCount)    $tabAllCount.textContent    = currentFeed.length ? currentFeed.length : '';
                    if ($tabUnreadCount) $tabUnreadCount.textContent = unread ? unread : '';
                }

                function renderList() {
                    var rows = activeTab === 'unread' ? currentFeed.filter(function (n) { return n.is_unread; }) : currentFeed;
                    if (rows.length === 0) {
                        $list.innerHTML = '<div class="text-center py-4 text-muted" style="font-size:.85rem;">'
                            + (activeTab === 'unread' ? 'You\'re all caught up.' : 'No notifications yet.') + '</div>';
                        return;
                    }
                    $list.innerHTML = rows.map(renderRow).join('');
                    // Convert the freshly-injected <i data-feather="…"> tags into inline
                    // SVG. Feather only processes existing-DOM tags on page load;
                    // dynamically-added ones need a manual replace.
                    if (window.feather && typeof window.feather.replace === 'function') {
                        window.feather.replace({ width: 16, height: 16 });
                    }
                    bindRowClicks();
                }

                if ($tabBtns.length) {
                    $tabBtns.forEach(function (btn) {
                        btn.addEventListener('click', function () {
                            activeTab = btn.getAttribute('data-tab');
                            $tabBtns.forEach(function (b) {
                                var active = b === btn;
                                b.style.color = active ? '#0f172a' : '#94a3b8';
                                b.style.borderBottomColor = active ? '#f45d3d' : 'transparent';
                            });
                            renderList();
                        });
                    });
                }

                if ($markAll) {
                    // The Notifications page marked everything read: reflect it in the dropdown at once.
                    document.addEventListener('gsipl:all-notifications-read', function () {
                        currentFeed.forEach(function (n) { n.is_unread = false; });
                        renderTabCounts(); renderList();
                    });
                    $markAll.addEventListener('click', function () {
                        // Instant: clear the dropdown and the counters first, confirm with the server after.
                        currentFeed.forEach(function (n) { n.is_unread = false; });
                        renderTabCounts(); renderList();
                        $badge.style.display = 'none';
                        // Nothing left to read: close the dropdown.
                        if (window.bootstrap) bootstrap.Dropdown.getOrCreateInstance($bell).hide();
                        var fd = new FormData(); fd.append(CSRF_NAME, CSRF_HASH);
                        fetch('<?= site_url('notifications/markAllRead') ?>', {
                            method: 'POST', body: fd,
                            headers: { 'X-Requested-With': 'XMLHttpRequest' },
                            credentials: 'same-origin',
                        }).then(r => r.json()).then(d => {
                            if (d && d.csrf_hash) CSRF_HASH = d.csrf_hash;
                            currentFeed.forEach(function (n) { n.is_unread = false; });
                            renderTabCounts();
                            renderList();
                            refreshBadge();
                        }).catch(() => {});
                    });
                }

                function loadFeed() {
                    // Only show the spinner when there is nothing to show yet. Background
                    // refreshes keep the current rows on screen instead of flashing "Loading…".
                    if (!$list.querySelector('.ntf-row')) {
                        $list.innerHTML = '<div class="text-center py-4 text-muted" style="font-size:.85rem;">Loading…</div>';
                    }
                    fetch(FEED_URL, { headers: { 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
                        .then(r => r.json())
                        .then(d => {
                            if (!d.success) {
                                $list.innerHTML = '<div class="text-center py-4 text-muted" style="font-size:.85rem;">' + esc(d.message || 'Couldn\'t load.') + '</div>';
                                return;
                            }
                            currentFeed = d.feed || [];
                            renderTabCounts();
                            renderList();
                        })
                        .catch(() => {
                            $list.innerHTML = '<div class="text-center py-4 text-muted" style="font-size:.85rem;">Couldn\'t load.</div>';
                        });
                }
                function bindRowClicks() {
                    $list.querySelectorAll('.ntf-row').forEach(function (row) {
                        row.addEventListener('click', function () {
                            var id = row.getAttribute('data-id');
                            var link = row.getAttribute('data-link');
                            var fd = new FormData(); fd.append(CSRF_NAME, CSRF_HASH);
                            fetch(MARK_URL + '/' + id, {
                                method: 'POST', body: fd,
                                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                                credentials: 'same-origin',
                            }).then(r => r.json()).then(d => {
                                if (d && d.csrf_hash) CSRF_HASH = d.csrf_hash;
                                refreshBadge();
                                if (link) window.location.href = link;
                            }).catch(() => { if (link) window.location.href = link; });
                        });
                    });
                }

                // Toasts stack in one container so simultaneous events never overlap.
                var seenIds = {};
                var toastHost = null;
                var toastColour = { success: '#15803d', danger: '#b23a57', warning: '#8a6414', info: '#0f172a' };
                function showRealtimeNotice(n) {
                    if (n.id) { if (seenIds[n.id]) return false; seenIds[n.id] = true; }
                    if (!toastHost) {
                        toastHost = document.createElement('div');
                        toastHost.style.cssText = 'position:fixed;right:18px;top:78px;z-index:10050;display:flex;flex-direction:column;gap:10px;max-width:360px;';
                        document.body.appendChild(toastHost);
                    }
                    var toast = document.createElement('button');
                    toast.type = 'button';
                    toast.style.cssText = 'border:0;border-radius:12px;color:#fff;padding:14px 16px;text-align:left;'
                        + 'box-shadow:0 14px 36px rgba(15,23,42,.28);cursor:pointer;background:' + (toastColour[n.severity] || toastColour.info) + ';';
                    var title = document.createElement('strong'); title.textContent = n.title || 'New notification';
                    var body = document.createElement('div'); body.textContent = n.body || ''; body.style.cssText = 'font-size:.8rem;opacity:.9;margin-top:4px;line-height:1.4;';
                    toast.append(title, body);
                    toast.addEventListener('click', function () { toast.remove(); if (n.link) window.location.href = n.link; });
                    toastHost.appendChild(toast);
                    window.setTimeout(function () { toast.remove(); }, 8000);
                    return true;
                }

                // Staff sidebar queue badges (Stage A / Stage B) follow the database live.
                var NAV_URL = '<?= site_url('notifications/navCounts') ?>';
                function setNavBadge(id, n) {
                    var el = document.getElementById(id);
                    if (!el) return;
                    el.textContent = n;
                    el.style.display = n > 0 ? '' : 'none';
                }
                function setNavBadgeClass(cls, n) {
                    Array.prototype.forEach.call(document.getElementsByClassName(cls), function (el) {
                        el.textContent = n;
                        el.style.display = n > 0 ? '' : 'none';
                    });
                }
                var accessSeen = null;

                // Fetch this page again in the background and replace only the areas marked data-live
                // (side menu, code buttons, status badge, and page areas such as the profile card or team
                // table). A page the member may no longer open sends them where the server redirects; an
                // area that appeared or disappeared, which cannot be swapped in place, reloads quietly.
                function liveRefresh() {
                    fetch(window.location.href, { credentials: 'same-origin' })
                        .then(function (r) {
                            if (r.redirected && new URL(r.url).pathname !== window.location.pathname) { window.location.href = r.url; return null; }
                            return r.ok ? r.text() : null;
                        })
                        .then(function (html) {
                            if (!html) return;
                            var doc = new DOMParser().parseFromString(html, 'text/html');
                            var key = function (el) { return el.getAttribute('data-live'); };
                            var oldKeys = Array.prototype.map.call(document.querySelectorAll('[data-live]'), key).sort().join();
                            var newKeys = Array.prototype.map.call(doc.querySelectorAll('[data-live]'), key).sort().join();
                            if (oldKeys !== newKeys) { window.location.reload(); return; }
                            Array.prototype.forEach.call(doc.querySelectorAll('[data-live]'), function (fresh) {
                                var old = document.querySelector('[data-live="' + key(fresh) + '"]');
                                if (!old) return;
                                // keep what the member had open: expanded menu groups, highlighted links, the active tab panel
                                Array.prototype.forEach.call(old.querySelectorAll('.collapse.show[id], .pf-panel.active[id]'), function (o) {
                                    var n = fresh.querySelector('#' + CSS.escape(o.id));
                                    if (n) n.classList.add(o.classList.contains('pf-panel') ? 'active' : 'show');
                                });
                                Array.prototype.forEach.call(old.querySelectorAll('a.active[href]'), function (o) {
                                    var n = fresh.querySelector('a[href="' + CSS.escape(o.getAttribute('href')) + '"]');
                                    if (n) { n.classList.add('active'); n.parentElement.classList.add('active'); }
                                });
                                if (old.classList.contains('active')) fresh.classList.add('active');
                                var node = document.importNode(fresh, true);
                                old.replaceWith(node);
                                // scripts inside a swapped area run again (e.g. a table's setup)
                                Array.prototype.forEach.call(node.querySelectorAll('script'), function (s) {
                                    var run = document.createElement('script');
                                    run.textContent = s.textContent;
                                    s.replaceWith(run);
                                });
                            });
                            if (window.jQuery) {   // app.js's "one menu group open at a time", for the new menu
                                jQuery('.side-menu li .collapse').on('show.bs.collapse', function (event) {
                                    jQuery('.side-menu .collapse.show').not(event.target).not(jQuery(event.target).parents('.collapse.show')).collapse('hide');
                                });
                            }
                            document.dispatchEvent(new CustomEvent('gs:live-swapped'));
                        })
                        .catch(function () {});
                }

                function refreshNavCounts() {

                    fetch(NAV_URL, {credentials: 'same-origin', headers: {'X-Requested-With': 'XMLHttpRequest'}})
                        .then(function (r) { return r.ok ? r.json() : null; })
                        .then(function (d) {
                            if (!d || !d.success) return;
                            // Something that changes this member's screens changed (sub-broker, powers, status,
                            // their direct team): quietly swap in the affected areas. The first reply only records the state.
                            if (d.access) {
                                if (accessSeen === null) accessSeen = d.access;
                                else if (d.access !== accessSeen) { accessSeen = d.access; liveRefresh(); }
                            }
                            if ('my_payments' in d) setNavBadgeClass('nav-badge-my-payments', d.my_payments);
                            if ('my_withdrawals' in d) setNavBadgeClass('nav-badge-my-withdrawals', d.my_withdrawals);
                            if ('stage_a' in d) {
                                setNavBadge('nav-badge-stage-a', d.stage_a);
                                setNavBadge('nav-badge-stage-b', d.stage_b);
                                setNavBadge('nav-badge-payment-total', d.stage_a);
                            }
                            if ('refunds' in d) {
                                setNavBadge('nav-badge-refunds', d.refunds);
                                setNavBadge('nav-badge-refunds-total', d.refunds);
                            }
                            if ('wd_pending' in d) {
                                setNavBadge('nav-badge-wd-pending', d.wd_pending);
                                setNavBadge('nav-badge-wd-approved', d.wd_approved);
                                setNavBadge('nav-badge-wd-total', (d.wd_pending || 0) + (d.wd_approved || 0));
                            }
                        }).catch(function () {});
                }

                // Polling fallback (hosts that disable streaming): toast unread items not
                // yet seen. The first pass only records what already existed at page load.
                var pollPrimed = false;
                var useLiveStream = STREAM_ENABLED && window.EventSource;

                // Pages that have a small, safe in-place renderer can listen for
                // this event and update only their affected widget or row. The
                // shared topbar deliberately never reloads the current page.
                function announceLiveUpdate(notification) {
                    document.dispatchEvent(new CustomEvent('gsipl:live-update', {
                        detail: notification
                    }));
                }

                function pollForNew() {
                    fetch(FEED_URL + '?per_page=5', {credentials: 'same-origin', headers: {'X-Requested-With': 'XMLHttpRequest'}})
                        .then(function (r) { return r.json(); })
                        .then(function (d) {
                            if (!d || !d.success) return;
                            (d.feed || []).slice().sort(function (a, b) { return a.id - b.id; }).forEach(function (n) {
                                if (!pollPrimed) { seenIds[n.id] = true; return; }
                                if (n.is_unread && !seenIds[n.id]) {
                                    if (showRealtimeNotice(n)) {
                                        announceLiveUpdate(n);
                                        refreshBadge();
                                        refreshNavCounts();
                                    }
                                }
                            });
                            pollPrimed = true;
                        }).catch(function () {});
                }

                // EventSource provides live notification delivery for both member
                // and staff panels. It reconnects automatically when a proxy or
                // browser refreshes the short-lived stream; polling remains a
                // compatibility fallback for hosts that disable streaming.
                if (useLiveStream) {
                    var stream = new EventSource(STREAM_URL);
                    stream.addEventListener('notification', function (event) {
                        try {
                            var n = JSON.parse(event.data);
                            if (showRealtimeNotice(n)) announceLiveUpdate(n);
                            refreshBadge();
                            refreshNavCounts();
                            if ($bell.getAttribute('aria-expanded') === 'true') loadFeed();
                        } catch (e) { /* malformed event: ignore safely */ }
                    });
                }
                // Keep a small, deduplicated fallback check even when SSE is
                // available. Some shared hosts buffer SSE responses; this makes
                // a payment-verification popup reliable without a page reload.
                pollForNew();
            
                // Load when bell is opened (lazy)
                $bell.addEventListener('click', loadFeed);
                // Server-Sent Events are the instant path. The periodic
                // safety check above covers hosts that buffer an SSE response.
                refreshBadge();
                refreshNavCounts();
                function pollCycle() {
                    if (document.hidden) return;            // no background traffic from hidden tabs
                    pollForNew();
                    refreshNavCounts();                     // also carries the access fingerprint, so it runs every cycle
                    if (!useLiveStream) {
                        refreshBadge();
                        if ($bell.getAttribute('aria-expanded') === 'true') loadFeed();
                    }
                }
                setInterval(pollCycle, 10000);
                document.addEventListener('visibilitychange', function () { if (!document.hidden) pollCycle(); });
            })();
        </script>
        <!-- Notification Script Ends -->

<?= view('layouts/_referral_share') ?>

<!-- Shared confirm dialog + toasts (replaces native confirm()/alert()) -->
<?= view('partials/confirm_dialog') ?>

<?php
    // ── Server messages as toasts, on every page ─────────────────────────────
    // Controllers flash 'success' / 'error' after an action (bank account added,
    // record saved, …) but many pages never print them, so the member got no
    // confirmation at all. Shown here as a top-right toast — unless the page
    // already displays the same text itself, so nothing appears twice.
    $gsFlash = [];
    $gsPlain = static fn ($v) => trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags(str_ireplace(['<br>', '<br/>', '<br />'], ' ', (string) $v)), ENT_QUOTES)));
    $gsSkipSuccess = session()->getFlashdata('wd_submitted') !== null;   // that flow has its own dialog
    foreach (['success' => 'success', 'error' => 'danger', 'warning' => 'warning', 'info' => 'info'] as $gsKey => $gsTone) {
        if ($gsKey === 'success' && $gsSkipSuccess) { continue; }
        $gsVal = session()->getFlashdata($gsKey);
        if (is_string($gsVal) && $gsPlain($gsVal) !== '') {
            $gsFlash[] = ['t' => $gsPlain($gsVal), 'tone' => $gsTone];
        }
    }
    $gsErrs = session()->getFlashdata('errors');
    if (is_array($gsErrs)) {
        foreach ($gsErrs as $gsE) {
            if (is_string($gsE) && $gsPlain($gsE) !== '') { $gsFlash[] = ['t' => $gsPlain($gsE), 'tone' => 'danger']; }
        }
    }
?>
<?php if ($gsFlash): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.WD_FLASH || !window.gsAlert) return;   // withdrawal pages show their own toasts
    var norm = function (s) { return String(s || '').replace(/\s+/g, ' ').trim().toLowerCase(); };
    // Text of messages the page itself is already showing (visible alerts / toasts).
    var onPage = Array.prototype.slice.call(document.querySelectorAll('.alert, .gst'))
        .filter(function (el) { return el.offsetParent !== null; })
        .map(function (el) { return norm(el.textContent); }).join(' | ');
    var gsFlash = <?= json_encode($gsFlash, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>;
    (Array.isArray(gsFlash) ? gsFlash : []).forEach(function (f) {
        if (onPage.indexOf(norm(f.t).slice(0, 60)) !== -1) return;
        gsAlert(f.t, f.tone);
    });
});
</script>
<?php endif; ?>
