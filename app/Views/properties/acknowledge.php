<?= view('layouts/header'); ?>

    <!-- plugins -->
    <link href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css')?>" rel="stylesheet" type="text/css" />

    <!-- Icons CSS -->
    <link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />
    <!-- Font Awesome: this page is written with `fas fa-*` icons (the hero circle
         and every label/button), but icons.min.css ships only Bootstrap Icons +
         Unicons, so without this the icons render blank. FA6 keeps the v4/v5
         `fa-*` aliases, so all existing classes resolve. -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">

    <!-- App CSS -->
    <link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />

    <!-- Config js -->
    <script src="<?= base_url('assets/js/config.js');?>"></script>

    <style>
        /* ───── Acknowledge card styling ───── */
        .ack-wrap {
            max-width: 720px;
            margin: 0 auto;
        }
        .ack-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, .06);
            overflow: hidden;
            background: #fff;
        }

        /* ── Hero band ── */
        .ack-hero {
            padding: 36px 28px 24px;
            text-align: center;
            color: #fff;
            position: relative;
        }
        .ack-hero.is-success {
            background: linear-gradient(135deg, #0d9b6c 0%, #16c79a 100%);
        }
        .ack-hero.is-error {
            background: linear-gradient(135deg, #c0392b 0%, #e74c3c 100%);
        }
        .ack-hero.is-info {
            background: linear-gradient(135deg, #304FFE 0%, #5574ff 100%);
        }

        .ack-icon {
            width: 76px;
            height: 76px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .18);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
            position: relative;
        }
        .ack-icon i {
            font-size: 2.2rem;
            color: #fff;
        }
        /* Animated ring on success */
        .ack-icon.is-success::before {
            content: '';
            position: absolute;
            inset: -6px;
            border-radius: 50%;
            border: 3px solid rgba(255, 255, 255, .3);
            animation: ackPulse 2s ease-out infinite;
        }
        @keyframes ackPulse {
            0%   { transform: scale(1);    opacity: 1; }
            100% { transform: scale(1.35); opacity: 0; }
        }

        .ack-hero h2 {
            color: #fff;
            font-weight: 700;
            margin: 0 0 6px;
            font-size: 1.65rem;
        }
        .ack-hero p {
            margin: 0;
            opacity: 0.95;
            font-size: 0.95rem;
            line-height: 1.5;
        }

        /* ── Body ── */
        .ack-body {
            padding: 24px 28px;
        }

        /* Payment details table */
        .ack-details {
            background: #f8f9fc;
            border-radius: 12px;
            padding: 16px 18px;
            margin-bottom: 20px;
        }
        .ack-details .ack-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px dashed #e3e7ee;
            font-size: 0.88rem;
        }
        .ack-details .ack-row:last-child { border-bottom: none; }
        .ack-details .ack-label {
            color: #6c757d;
            font-weight: 500;
        }
        .ack-details .ack-value {
            color: #1a1a2e;
            font-weight: 600;
            text-align: right;
            word-break: break-all;
        }
        .ack-details .ack-value.is-amount {
            font-size: 1.05rem;
            color: #0d9b6c;
        }
        .ack-details .ack-value code {
            background: #fff;
            padding: 2px 8px;
            border-radius: 4px;
            border: 1px solid #e3e7ee;
            font-size: 0.82rem;
            color: #304FFE;
        }
        .ack-status-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .ack-status-badge.is-new {
            background: #fef3c7;
            color: #92400e;
        }
        .ack-status-badge.is-approved {
            background: #d1fae5;
            color: #065f46;
        }

        /* "What happens next" info card — shown for online/bank/upi success */
        .ack-info-card {
            background: linear-gradient(135deg, #f0f9ff, #e0f2fe);
            border: 1px solid #bae6fd;
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 20px;
        }
        .ack-info-head {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #0369a1;
            font-weight: 700;
            font-size: 0.92rem;
            margin-bottom: 10px;
        }
        .ack-info-head i {
            color: #0284c7;
            font-size: 1.05rem;
        }
        .ack-info-steps {
            margin: 0 0 10px;
            padding-left: 22px;
            color: #0c4a6e;
            font-size: 0.83rem;
            line-height: 1.55;
        }
        .ack-info-steps li {
            margin-bottom: 6px;
        }
        .ack-info-steps li:last-child { margin-bottom: 0; }
        .ack-info-steps strong {
            color: #075985;
            font-weight: 700;
        }
        .ack-info-foot {
            margin-top: 8px;
            padding-top: 10px;
            border-top: 1px dashed #bae6fd;
            font-size: 0.78rem;
            color: #0c4a6e;
        }
        .ack-info-foot a {
            color: #0369a1;
            font-weight: 700;
            text-decoration: underline;
        }
        .ack-info-foot code {
            background: #fff;
            padding: 1px 6px;
            border-radius: 4px;
            border: 1px solid #bae6fd;
            font-size: 0.74rem;
            color: #0369a1;
        }

        /* Next step banner */
        .ack-next-step {
            background: linear-gradient(135deg, #fff7ed, #ffedd5);
            border: 1px solid #fed7aa;
            border-radius: 12px;
            padding: 14px 18px;
            margin-bottom: 20px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }
        .ack-next-step i {
            color: #ea580c;
            font-size: 1.4rem;
            margin-top: 2px;
        }
        .ack-next-step h6 {
            margin: 0 0 4px;
            color: #9a3412;
            font-weight: 700;
            font-size: 0.95rem;
        }
        .ack-next-step p {
            margin: 0;
            color: #7c2d12;
            font-size: 0.82rem;
            line-height: 1.5;
        }

        /* CTAs */
        .ack-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .ack-actions .btn {
            flex: 1;
            min-width: 140px;
            padding: 11px 18px;
            font-weight: 600;
            font-size: 0.88rem;
            border-radius: 10px;
        }
        .btn-ack-primary {
            background: #304FFE;
            color: #fff;
            border: none;
        }
        .btn-ack-primary:hover { background: #1f3eea; color: #fff; }

        /* Countdown badge */
        .ack-countdown {
            display: inline-block;
            background: #fef3c7;
            color: #92400e;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 10px;
            font-size: 0.78rem;
            margin-left: 6px;
            min-width: 28px;
            text-align: center;
        }
        .ack-redirect-banner {
            background: #eef2ff;
            border: 1px dashed #c7d2fe;
            border-radius: 10px;
            padding: 10px 14px;
            text-align: center;
            font-size: 0.85rem;
            color: #3730a3;
            margin-bottom: 16px;
        }
        .ack-redirect-banner a {
            color: #304FFE;
            font-weight: 700;
            text-decoration: underline;
        }

        @media (max-width: 540px) {
            .ack-hero { padding: 28px 20px 20px; }
            .ack-hero h2 { font-size: 1.35rem; }
            .ack-body { padding: 20px 18px; }
            .ack-actions .btn { flex: 1 1 100%; }
        }
    </style>
</head>

<body>

    <!-- Begin page -->
    <div id="wrapper">

        <?= view('layouts/topbar'); ?>

        <!-- ========== Left Sidebar Start ========== -->
        <div class="left-side-menu">
            <div class="h-100" data-simplebar>
                <?= view('layouts/sidemenu'); ?>
                <div class="clearfix"></div>
            </div>
        </div>
        <!-- Left Sidebar End -->

        <div class="content-page">
            <div class="content">
                <div class="container-fluid">

                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <h4 class="page-title">Payment Acknowledgement</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">angcINFRA</a></li>
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                                        <li class="breadcrumb-item active">Payment Acknowledgement</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->

                    <?php
                        $uv             = (int) session()->get('verified');
                        $allowedStates  = [2, 3, 6, 7, 8, 9, 11];
                        $hasError       = (bool) session()->getFlashdata('error');
                        $hasSuccess     = (bool) session()->getFlashdata('success');
                        $errorMsg       = session()->getFlashdata('error');
                        $successMsg     = session()->getFlashdata('success');

                        // Decide which mode the page is in
                        $mode = $hasError ? 'error' : ($hasSuccess ? 'success' : 'info');

                        // Latest payment row (passed in by controller)
                        $p = $latestPayment ?? null;

                        // Profile completion check — passed in from controller
                        $needsProfileUpdate = !($profileComplete ?? true);
                    ?>

                    <?php if (in_array($uv, $allowedStates, true)): ?>

                        <div class="ack-wrap">
                            <div class="card ack-card">

                                <!-- ── Hero band ── -->
                                <div class="ack-hero is-<?= $mode ?>">
                                    <div class="ack-icon is-<?= $mode ?>">
                                        <?php if ($mode === 'success'): ?>
                                            <i class="fas fa-check"></i>
                                        <?php elseif ($mode === 'error'): ?>
                                            <i class="fas fa-times"></i>
                                        <?php else: ?>
                                            <i class="fas fa-info"></i>
                                        <?php endif; ?>
                                    </div>

                                    <?php if ($mode === 'success'): ?>
                                        <h2>Payment Acknowledgement!</h2>
                                        <?php
                                            $pm = $p['payment_method'] ?? '';
                                            // Detect mode for tailored messaging
                                            $isOnline = stripos($pm, 'gateway') !== false || stripos($pm, 'razorpay') !== false;
                                            $isBank   = stripos($pm, 'bank') !== false;
                                            $isUpi    = strcasecmp($pm, 'UPI') === 0;
                                        ?>
                                        <?php if ($isOnline): ?>
                                            <p>Your online payment was captured successfully and is now under verification by our accounts team.</p>
                                        <?php elseif ($isBank): ?>
                                            <p>We've received your bank transfer details. Our accounts team will reconcile the payment with your transaction reference.</p>
                                        <?php elseif ($isUpi): ?>
                                            <p>We've received your UPI payment details. Our accounts team will match the transaction ID against our bank statement.</p>
                                        <?php else: ?>
                                            <p>Thank you — your payment has been received and is now under verification by our accounts team.</p>
                                        <?php endif; ?>
                                    <?php elseif ($mode === 'error'): ?>
                                        <h2>Payment Issue</h2>
                                        <p>We hit a problem with your last payment. See the details below.</p>
                                    <?php else: ?>
                                        <h2>Payment Acknowledgement</h2>
                                        <p>Here's the latest status of your payment with us.</p>
                                    <?php endif; ?>
                                </div>

                                <!-- ── Body ── -->
                                <div class="ack-body">

                                    <!-- Flash messages (the rich ones from createPayment / gatewayCallback) -->
                                    <?php if ($hasError): ?>
                                        <div class="alert alert-danger" style="font-size:0.9rem;">
                                            <i class="fas fa-exclamation-triangle me-2"></i><?= $errorMsg ?>
                                        </div>
                                    <?php elseif ($hasSuccess): ?>
                                        <div class="alert alert-success" style="font-size:0.9rem;">
                                            <i class="fas fa-info-circle me-2"></i><?= $successMsg ?>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Payment details table — only when we have a row to show -->
                                    <?php if ($p): ?>
                                        <div class="ack-details">
                                            <?php if (!empty($p['sale_id'])): ?>
                                                <div class="ack-row">
                                                    <span class="ack-label"><i class="fas fa-receipt me-1"></i>Sale ID</span>
                                                    <span class="ack-value"><code><?= esc($p['sale_id']) ?></code></span>
                                                </div>
                                            <?php endif; ?>

                                            <?php if (!empty($p['transaction_id'])): ?>
                                                <div class="ack-row">
                                                    <span class="ack-label"><i class="fas fa-hashtag me-1"></i>Transaction ID</span>
                                                    <span class="ack-value"><code><?= esc($p['transaction_id']) ?></code></span>
                                                </div>
                                            <?php endif; ?>

                                            <?php if (isset($p['amount_paid'])): ?>
                                                <div class="ack-row">
                                                    <span class="ack-label"><i class="fas fa-rupee-sign me-1"></i>Amount Paid</span>
                                                    <span class="ack-value is-amount">₹<?= number_format((float)$p['amount_paid'], 2) ?></span>
                                                </div>
                                            <?php endif; ?>

                                            <?php if (!empty($p['payment_method'])): ?>
                                                <div class="ack-row">
                                                    <span class="ack-label"><i class="fas fa-credit-card me-1"></i>Payment Method</span>
                                                    <span class="ack-value"><?= esc($p['payment_method']) ?></span>
                                                </div>
                                            <?php endif; ?>

                                            <?php if (!empty($p['sold_units']) && (int)$p['sold_units'] > 0): ?>
                                                <div class="ack-row">
                                                    <span class="ack-label"><i class="fas fa-cubes me-1"></i>Units Purchased</span>
                                                    <span class="ack-value"><?= (int)$p['sold_units'] ?> unit<?= $p['sold_units'] == 1 ? '' : 's' ?></span>
                                                </div>
                                            <?php endif; ?>

                                            <?php if (!empty($p['payment_date'])): ?>
                                                <div class="ack-row">
                                                    <span class="ack-label"><i class="fas fa-calendar me-1"></i>Payment Date</span>
                                                    <span class="ack-value"><?= date('d M Y, h:i A', strtotime($p['payment_date'])) ?></span>
                                                </div>
                                            <?php endif; ?>

                                            <?php if (!empty($p['status'])): ?>
                                                <div class="ack-row">
                                                    <span class="ack-label"><i class="fas fa-flag me-1"></i>Status</span>
                                                    <span class="ack-value">
                                                        <?php
                                                            $s     = $p['status'];
                                                            $cls   = $s === 'Approved' ? 'is-approved' : 'is-new';
                                                            $label = $s === 'New' ? 'Under Verification' : $s;
                                                        ?>
                                                        <span class="ack-status-badge <?= $cls ?>"><?= esc($label) ?></span>
                                                    </span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>

                                    <?php
                                        // ── Payment-method-specific "What happens next" banner ─────────
                                        // Same detection vars as the hero block above
                                        $pm = $p['payment_method'] ?? '';
                                        $isOnline = stripos($pm, 'gateway') !== false || stripos($pm, 'razorpay') !== false;
                                        $isBank   = stripos($pm, 'bank') !== false;
                                        $isUpi    = strcasecmp($pm, 'UPI') === 0;
                                    ?>

                                    <?php if ($mode === 'success' && ($isOnline || $isBank || $isUpi)): ?>
                                        <div class="ack-info-card">
                                            <div class="ack-info-head">
                                                <i class="fas fa-list-check"></i>
                                                <span>What happens next</span>
                                            </div>
                                            <ol class="ack-info-steps">
                                                <?php if ($isOnline): ?>
                                                    <li><strong>Payment captured.</strong> Razorpay has confirmed your payment and we have a record of it.</li>
                                                    <li><strong>Accounts review.</strong> Our team will verify the payment internally — this is usually completed within 24 hours on business days.</li>
                                                    <li><strong>Email confirmation.</strong> You'll receive an email once your payment is marked verified and your unit allotment is finalised.</li>
                                                <?php elseif ($isBank): ?>
                                                    <li><strong>Transfer initiated.</strong> Please ensure the transfer was completed from your bank's side using the reference ID you submitted.</li>
                                                    <li><strong>Reconciliation.</strong> Our accounts team will match the reference ID against our bank statement — this can take 1–2 business days for IMPS/NEFT/RTGS to reflect.</li>
                                                    <li><strong>Email confirmation.</strong> You'll receive an email once the transfer is reconciled and your payment is marked verified.</li>
                                                <?php else: /* UPI */ ?>
                                                    <li><strong>UPI payment received.</strong> The funds usually land in our account instantly, but the transaction ID still needs verification.</li>
                                                    <li><strong>Bank statement match.</strong> Our accounts team will match your UPI transaction ID against our bank statement — typically within a few hours on business days.</li>
                                                    <li><strong>Email confirmation.</strong> You'll receive an email once your payment is marked verified.</li>
                                                <?php endif; ?>
                                            </ol>
                                            <div class="ack-info-foot">
                                                <i class="fas fa-headset me-1"></i>
                                                Questions? Email <a href="mailto:admin@nivaragrand.com">admin@nivaragrand.com</a>
                                                with your Sale ID <code><?= esc($p['sale_id'] ?? '—') ?></code>.
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <?php if ($mode === 'success' && ($needsProfileUpdate ?? false)): ?>
                                        <!-- Next-step banner — drives the user to profile -->
                                        <div class="ack-next-step">
                                            <i class="fas fa-user-edit"></i>
                                            <div>
                                                <h6>One last step: complete your profile</h6>
                                                <p>To proceed with the registry process, we need a few more details about you. We'll redirect you in <span class="ack-countdown" id="ack-countdown">8</span> seconds.</p>
                                            </div>
                                        </div>

                                        <div class="ack-redirect-banner" id="ack-redirect-banner">
                                            <i class="fas fa-clock me-1"></i>
                                            Redirecting to your profile in <strong id="ack-countdown-inline">8</strong> seconds…
                                            &nbsp;|&nbsp;
                                            <a href="<?= esc($profileUrl ?? site_url('profile')) ?>" id="ack-go-now">Go now</a>
                                            &nbsp;|&nbsp;
                                            <a href="javascript:void(0);" id="ack-cancel-redirect">Cancel</a>
                                        </div>
                                    <?php endif; ?>

                                    <!-- CTAs -->
                                    <div class="ack-actions">
                                        <?php if ($mode === 'success' && ($needsProfileUpdate ?? false)): ?>
                                            <a href="<?= esc($profileUrl ?? site_url('profile')) ?>" class="btn btn-ack-primary">
                                                <i class="fas fa-user-edit me-1"></i>Complete Profile
                                            </a>
                                            <a href="<?= site_url('payments/history') ?>" class="btn btn-outline-secondary">
                                                <i class="fas fa-history me-1"></i>Purchase History
                                            </a>
                                        <?php elseif ($mode === 'success'): ?>
                                            <a href="<?= site_url('dashboard') ?>" class="btn btn-ack-primary">
                                                <i class="fas fa-tachometer-alt me-1"></i>Go to Dashboard
                                            </a>
                                            <a href="<?= site_url('payments/history') ?>" class="btn btn-outline-secondary">
                                                <i class="fas fa-history me-1"></i>Purchase History
                                            </a>
                                        <?php elseif ($mode === 'error'): ?>
                                            <a href="<?= site_url('properties/purchase') ?>" class="btn btn-ack-primary">
                                                <i class="fas fa-redo me-1"></i>Try Again
                                            </a>
                                            <a href="<?= site_url('dashboard') ?>" class="btn btn-outline-secondary">
                                                <i class="fas fa-home me-1"></i>Back to Dashboard
                                            </a>
                                        <?php else: ?>
                                            <a href="<?= site_url('dashboard') ?>" class="btn btn-ack-primary">
                                                <i class="fas fa-home me-1"></i>Back to Dashboard
                                            </a>
                                        <?php endif; ?>
                                    </div>

                                </div><!-- /ack-body -->
                            </div><!-- /ack-card -->
                        </div><!-- /ack-wrap -->

                    <?php else: ?>

                        <!-- User not in an allowed state — show a neutral card -->
                        <div class="ack-wrap">
                            <div class="card ack-card">
                                <div class="ack-hero is-info">
                                    <div class="ack-icon is-info">
                                        <i class="fas fa-info-circle"></i>
                                    </div>
                                    <h2>Payment Acknowledgement</h2>
                                    <p>No recent payment activity to display.</p>
                                </div>
                                <div class="ack-body">
                                    <div class="ack-actions">
                                        <a href="<?= site_url('dashboard') ?>" class="btn btn-ack-primary">
                                            <i class="fas fa-home me-1"></i>Back to Dashboard
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                    <?php endif; ?>

                </div> <!-- container -->
            </div> <!-- content -->

            <!-- Footer -->
            <?= view('layouts/footer.php') ?>
        </div>

    </div>
    <!-- END wrapper -->

    <!-- Theme Settings -->
    <?= view('layouts/offcanvas'); ?>

    <!-- Vendor js -->
    <script src="<?= site_url('assets/js/vendor.min.js') ?>"></script>

    <!-- App js -->
    <script src="<?= site_url('assets/js/app.js') ?>"></script>

    <?php if (($mode ?? '') === 'success' && ($needsProfileUpdate ?? false)): ?>
    <!-- Auto-redirect unverified first-time payers to My Account -->
    <script>
    (function () {
        const COUNTDOWN_SECONDS = 8;
        const PROFILE_URL       = <?= json_encode($profileUrl ?? site_url('profile')) ?>;

        let remaining = COUNTDOWN_SECONDS;
        let timerId   = null;
        let cancelled = false;

        const elBadge   = document.getElementById('ack-countdown');
        const elInline  = document.getElementById('ack-countdown-inline');
        const elBanner  = document.getElementById('ack-redirect-banner');
        const elCancel  = document.getElementById('ack-cancel-redirect');

        function tick() {
            remaining -= 1;
            if (elBadge)  elBadge.textContent  = remaining;
            if (elInline) elInline.textContent = remaining;
            if (remaining <= 0) {
                clearInterval(timerId);
                if (!cancelled) window.location.href = PROFILE_URL;
            }
        }

        if (elCancel) {
            elCancel.addEventListener('click', function () {
                cancelled = true;
                clearInterval(timerId);
                if (elBanner) {
                    elBanner.innerHTML = '<i class="fas fa-info-circle me-1"></i>Auto-redirect cancelled. You can complete your profile any time.';
                    elBanner.style.background = '#f3f4f6';
                    elBanner.style.borderColor = '#d1d5db';
                    elBanner.style.color = '#374151';
                }
            });
        }

        // Start the countdown
        timerId = setInterval(tick, 1000);
    })();
    </script>
    <?php endif; ?>

</body>
</html>