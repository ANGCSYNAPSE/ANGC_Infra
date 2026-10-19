<?php
        $ar = [2,3,4,6,7,8,9,11];
        $val = '';
        $verified = esc(session()->get('verified'));
        if (in_array($verified, $ar)){
            $turl = esc(session()->get('tinyurl'));
            $c1 = explode("=", $turl);
            $code1 = $c1[0];
            $br1val = $code1.'br';
            $br1val = site_url($br1val);
            $in1val = $code1.'in';
            $in1val = site_url($in1val);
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
                padding: 0.4rem 1.2rem;
                font-weight: 700;
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                border: none;
                box-shadow: 0 2px 6px rgba(0,0,0,0.08);
                transition: transform 0.2s ease;
                text-decoration: none;
                font-size: 0.85rem;
                line-height: 1.5;
            }
            .topbar-btn:hover {
                transform: translateY(-1px);
            }
            .topbar-btn-warning {
                background-color: #ffbe0b;
                color: #000;
            }
            .topbar-btn-primary {
                background-color: #5b6af8;
                color: #fff;
            }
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
        </style>

        <!-- Topbar Start -->
        <div class="navbar-custom modern-navbar">
            <div class="container-fluid">
                
                <?php
                    // Button configurations
                    $role   = strtolower(esc(session()->get('role_name')));
                    $verify = (int) esc(session()->get('verified'));

                    $brokerBtn   = fn() => "<button class=\"topbar-btn topbar-btn-warning\" id=\"copyBrButton\" data-id=\"{$br1val}\"><i data-feather=\"briefcase\" class=\"icon-xs\"></i> Broker Code</button>";
                    $investorBtn = fn() => "<button class=\"topbar-btn topbar-btn-primary\" id=\"copyInButton\" data-id=\"{$in1val}\"><i data-feather=\"pie-chart\" class=\"icon-xs\"></i> Investor Code</button>";
                    $statusBtn   = fn(string $cls, string $label) => "<span class=\"topbar-badge {$cls} shadow-sm\">{$label}</span>";

                    $br = null;
                    $in = null;
                    $pp = null;

                    // 'Investor' role only sees Investor Code; all others see both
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
                                // Show Broker Code only when user is NOT an investor
                                $br = ($brokerInvestor !== 'investor') ? $brokerBtn() : null;
                                $in = $investorBtn();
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
                                <img src="<?= base_url('assets/images/nivara-grand-mark.svg') ?>" alt="" height="30">
                            </span>
                            <span class="logo-lg">
                                <img src="<?= base_url('assets/images/nivara-grand.svg') ?>" alt="" height="38">
                            </span>
                        </a>
                        <a href="/" class="logo logo-light">
                            <span class="logo-sm">
                                <img src="<?= base_url('assets/images/nivara-grand-mark.svg') ?>" alt="" height="30">
                            </span>
                            <span class="logo-lg">
                                <img src="<?= base_url('assets/images/nivara-grand.svg') ?>" alt="" height="38">
                            </span>
                        </a>
                    </div>

                    <ul class="topbar-left-actions">
                        <li>
                            <button class="button-menu-mobile">
                                <i data-feather="menu"></i>
                            </button>
                        </li>
                        <li class="d-none d-lg-flex ms-2">
                            <?= $br ?>
                        </li>
                    </ul>
                </div>

                <!-- Right Side Topbar Menu (Investor + Status + Icons + Profile) -->
                <ul class="topbar-actions">
                    <li class="d-none d-lg-flex">
                        <?= $in ?>
                    </li>
                    <li class="d-none d-lg-flex ms-2">
                        <?= $pp ?>
                    </li>
                    <!-- <li class="d-none d-sm-flex ms-2">
                        <a class="icon-circle-btn" id="light-dark-mode" href="#">
                            <i data-feather="sun" class="light-mode text-warning icon-sm"></i>
                            <i data-feather="moon" class="dark-mode icon-sm"></i>
                        </a>
                    </li> -->
                    <li class="dropdown d-none d-lg-flex ms-1">
                        <a class="icon-circle-btn" data-toggle="fullscreen" href="#">
                            <i data-feather="maximize" class="icon-sm"></i>
                        </a>
                    </li>

                    <!-- My Account -->
                    <li class="dropdown notification-list ms-2">
                        <a class="modern-nav-user" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                            <span class="d-none d-sm-inline">
                                <?= esc(session()->get('name')) ?> <i class="uil uil-angle-down ms-1"></i>
                            </span>
                            <img src="<?= site_url(esc(session()->get('picture'))) ?>" alt="user">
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