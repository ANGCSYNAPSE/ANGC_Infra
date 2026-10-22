<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Dashboard | Nivara Grand</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured System To Generate Earnings" name="description" />
    <meta content="iMolecule" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <?= view('layouts/_favicon') ?>

    <!-- plugins -->
    <link href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css')?>" rel="stylesheet" type="text/css" />

    <!-- Icons CSS -->
    <link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />

    <!-- App CSS -->
    <link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />

    <!-- Config js -->
    <script src="<?= base_url('assets/js/config.js');?>"></script>

    <style>
        /* Global Dashboard UI Enhancements */
        .modern-card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .modern-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.06);
        }
        .icon-shape {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.75rem;
        }
        .banner-container {
            position: relative;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .banner-container img {
            object-fit: cover;
            max-height: 250px;
            width: 100%;
        }
        .banner-content {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(90deg, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.4) 50%, rgba(0,0,0,0) 100%);
            display: flex;
            align-items: center;
            padding: 2rem;
        }
        .stat-item {
            transition: background-color 0.2s ease;
            border-radius: 0.5rem;
        }
        .stat-item:hover {
            background-color: #f8f9fa;
        }
    </style>
</head>

<body class="<?= strtolower((string) session()->get('role_name')) === 'user' ? 'user-portal' : 'admin-portal' ?>">
    <!-- Begin page -->
    <div id="wrapper">

        <?= view('layouts/topbar'); ?>

        <!-- ========== Left Sidebar Start ========== -->
        <div class="left-side-menu">
            <div class="h-100" data-simplebar>
                <!--- Sidemenu -->
                <?= view('layouts/sidemenu'); ?>
                <div class="clearfix"></div>
            </div>
        </div>
        <!-- Left Sidebar End -->

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->

        <div class="content-page">
            <div class="content">

                <!-- Start Content-->
                <div class="container-fluid">

                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box pb-3 pt-4">
                                <h4 class="page-title fw-bold fs-3">Dashboard</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">angcINFRA</a></li>
                                        <li class="breadcrumb-item active">Dashboard</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->

                    <!-- User Alerts -->
                    <?php
                        $role = strtolower(esc(session()->get('role_name')));
                        $verifiedStatus = esc(session()->get('verified'));

                        if ($role === 'user') {
                            if ($verifiedStatus == '0') {
                                echo '<div class="alert alert-danger shadow-sm rounded-3 border-0" role="alert"><i data-feather="alert-circle" class="icon-sm me-2"></i><b>Action Required:</b> Kindly <a href="'.site_url('profile').'" class="text-decoration-underline fw-bold">Update Your Profile</a> from the User Menu and Submit for Verification.</div>';
                            } elseif ($verifiedStatus == '2') {
                                // Brokers register for free now — point them at the profile
                                // to verify, not at a payment. Investors still pay for units.
                                if (strtolower((string) session()->get('broker_investor')) === 'broker') {
                                    echo '<div class="alert alert-warning shadow-sm rounded-3 border-0" role="alert"><i data-feather="user-check" class="icon-sm me-2"></i><b>Verify your account:</b> Kindly <a href="'.site_url('profile').'" class="text-decoration-underline fw-bold">Complete Your Profile</a> to activate your account. There is no registration fee.</div>';
                                } else {
                                    echo '<div class="alert alert-warning shadow-sm rounded-3 border-0" role="alert"><i data-feather="credit-card" class="icon-sm me-2"></i><b>Payment Required:</b> Kindly <a href="'.site_url('properties/purchase').'" class="text-decoration-underline fw-bold">Make the Payment</a> to proceed.</div>';
                                }
                            } elseif ($verifiedStatus == '11') {
                                echo '<div class="alert alert-info shadow-sm rounded-3 border-0" role="alert"><i data-feather="clock" class="icon-sm me-2"></i><b>Verification Pending:</b> Your payment is currently under verification. Please wait until the process completes.</div>';
                            } elseif ($verifiedStatus == '1') {
                                echo '<div class="alert alert-info shadow-sm rounded-3 border-0" role="alert"><i data-feather="user-check" class="icon-sm me-2"></i><b>Profile Under Review:</b> Your profile is currently under verification.</div>';
                            } elseif ($verifiedStatus == '5') {
                                echo '<div class="alert alert-danger shadow-sm rounded-3 border-0" role="alert"><i data-feather="x-circle" class="icon-sm me-2"></i><b>Profile Rejected:</b> Reason: '.esc($user['rejection_reason']).'<br>Please correct your details and submit again.</div>';
                            }
                        }
                    ?>

                    <!-- Verify-your-profile popup: shown once per visit to any member who
                         is not yet fully verified, pointing them at the profile form.
                         (Registration is free now, so activation = completing the profile.) -->
                    <?php
                        $showVerifyPopup = ($role === 'user' && in_array((string) $verifiedStatus, ['0', '1', '2', '5'], true));
                        // INVESTORS: show it only once per login (the first dashboard visit of the
                        // session; a new login starts a new session, so it shows again then).
                        // BROKERS: unchanged — it keeps showing on every dashboard visit.
                        if ($showVerifyPopup && strtolower((string) session()->get('broker_investor')) === 'investor') {
                            if (session()->get('verify_popup_seen')) {
                                $showVerifyPopup = false;
                            } else {
                                session()->set('verify_popup_seen', 1);
                            }
                        }
                    ?>
                    <?php if ($showVerifyPopup): ?>
                    <div id="verifyProfileOverlay" style="position:fixed;inset:0;z-index:10800;background:rgba(15,23,42,.55);display:flex;align-items:center;justify-content:center;padding:20px;">
                        <div style="background:#fff;max-width:420px;width:100%;border-radius:16px;box-shadow:0 24px 60px rgba(0,0,0,.28);overflow:hidden;font-family:'DM Sans',sans-serif;">
                            <div style="background:linear-gradient(135deg,#4f5bd5,#f45d3d);padding:26px 24px;text-align:center;color:#fff;">
                                <div style="width:66px;height:66px;border-radius:50%;background:rgba(255,255,255,.18);display:inline-flex;align-items:center;justify-content:center;margin-bottom:12px;">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:32px;height:32px;"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><path d="M9 12l2 2 4-4"></path></svg>
                                </div>
                                <h4 style="margin:0;font-weight:700;color:#ffffff !important;">Verify your profile</h4>
                            </div>
                            <div style="padding:22px 24px;text-align:center;color:#475569;font-size:.92rem;line-height:1.5;">
                                Your account is not verified yet. Complete your profile details
                                to activate your account — <strong>no registration fee</strong>.
                                <div style="margin-top:20px;display:flex;gap:10px;justify-content:center;flex-wrap:wrap;">
                                    <a href="<?= site_url('profile') ?>" style="background:#4f5bd5;color:#fff;font-weight:600;padding:11px 22px;border-radius:9px;text-decoration:none;">
                                        <i class="fas fa-user-edit me-1"></i> Complete Profile
                                    </a>
                                    <button type="button" onclick="document.getElementById('verifyProfileOverlay').remove();" style="background:#eef1f6;color:#475569;font-weight:600;padding:11px 20px;border-radius:9px;border:0;cursor:pointer;">
                                        Later
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Complete-your-KYC popup: INVESTORS only, once per login, when they have a
                         verified purchase but KYC is not complete yet. Waits for the payment
                         "Congratulations" dialog (if one is open) to be closed first. -->
                    <?php
                        $kycReminder = null;
                        if ($role === 'user'
                            && strtolower((string) session()->get('broker_investor')) === 'investor'
                            && ! session()->get('kyc_popup_seen')) {
                            $kycReminder = (new \App\Services\KycReminder())->forUser((int) session()->get('user_id'));
                            if ($kycReminder !== null) {
                                session()->set('kyc_popup_seen', 1);   // cleared again at the next login
                            }
                        }
                    ?>
                    <?php if ($kycReminder !== null): ?>
                    <div id="kycReminderOverlay" role="dialog" aria-modal="true" aria-labelledby="kycReminderTitle" style="position:fixed;inset:0;z-index:10800;background:rgba(15,23,42,.55);display:none;align-items:center;justify-content:center;padding:20px;">
                        <div style="background:#fff;max-width:420px;width:100%;border-radius:16px;box-shadow:0 24px 60px rgba(0,0,0,.28);overflow:hidden;font-family:'DM Sans',sans-serif;">
                            <div style="background:linear-gradient(135deg,#4f5bd5,#f45d3d);padding:26px 24px;text-align:center;color:#fff;">
                                <div style="width:66px;height:66px;border-radius:50%;background:rgba(255,255,255,.18);display:inline-flex;align-items:center;justify-content:center;margin-bottom:12px;">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:32px;height:32px;"><rect x="3" y="5" width="18" height="14" rx="2"></rect><circle cx="9" cy="11" r="2"></circle><path d="M6.5 16c.6-1.4 1.6-2 2.5-2s1.9.6 2.5 2"></path><path d="M14 10h4M14 13h3"></path></svg>
                                </div>
                                <h4 id="kycReminderTitle" style="margin:0;font-weight:700;color:#ffffff !important;">Complete your KYC</h4>
                            </div>
                            <div style="padding:22px 24px;text-align:center;color:#475569;font-size:.92rem;line-height:1.5;">
                                Your purchase is verified &mdash; thank you! Please complete your KYC
                                (Aadhaar and PAN verification). It is <strong>required before you can withdraw income or request a refund</strong>.
                                <div style="margin-top:20px;display:flex;gap:10px;justify-content:center;flex-wrap:wrap;">
                                    <a href="<?= esc($kycReminder['url'], 'attr') ?>" style="background:#4f5bd5;color:#fff;font-weight:600;padding:11px 22px;border-radius:9px;text-decoration:none;outline:none;border:0;">
                                        <i class="fas fa-id-card me-1"></i> Complete KYC
                                    </a>
                                    <button type="button" id="kycReminderLater" style="background:#eef1f6;color:#475569;font-weight:600;padding:11px 20px;border-radius:9px;border:0;cursor:pointer;outline:none;">
                                        Later
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <script>
                    (function () {
                        var ov = document.getElementById('kycReminderOverlay');
                        if (!ov) return;
                        var q = window.gsiplCelebrations;   // shared queue: one dialog at a time
                        function close() {
                            if (ov.parentNode) ov.parentNode.removeChild(ov);
                            document.removeEventListener('keydown', onKey);
                            if (q) q.done();                // let the next waiting dialog open
                        }
                        function onKey(e) { if (e.key === 'Escape') close(); }
                        function show() {
                            if (!ov.parentNode) return;
                            ov.style.display = 'flex';
                            document.addEventListener('keydown', onKey);
                        }
                        document.getElementById('kycReminderLater').addEventListener('click', close);
                        ov.addEventListener('click', function (e) { if (e.target === ov) close(); });
                        // Celebrations (payment verified / rank upgrade) and this reminder take turns.
                        if (q) q.enqueue('kyc-reminder', show); else setTimeout(show, 600);
                    })();
                    </script>
                    <?php endif; ?>

                    <!-- Render Dashboards -->
                    <?php
                        $uarray = [3, 6, 7];
                        if (isset($staffDashboard)) {
                            echo view('dashboard/_staff_dashboard', ['staffDashboard' => $staffDashboard]);
                        } else if ($role === 'admin') {
                            echo view('layouts/dashboard');
                        } else if ($role === 'user') {
                            // Members see the full dashboard from the start, even
                            // before verification — the alert bar + verify popup
                            // prompt them to verify, and actions stay gated until
                            // they do. (Was limited to verified ∈ [3,6,7], which
                            // showed "Access Restricted" to a new member.)
                            echo view('layouts/user_dashboard');
                        } else if ($role === 'company') {
                            echo view('layouts/subadmin_dashboard');
                        } else {
                            echo '<div class="alert alert-warning border-0" role="alert"><i data-feather="alert-circle" class="icon-sm me-2"></i><strong>Access Restricted:</strong> Your role does not have access to the dashboard. Please contact an administrator.</div>';
                        }
                    ?>

                </div> <!-- container -->
            </div> <!-- content -->

            <!-- Footer -->
            <?php 
            if (strtolower(esc(session()->get('role_name'))) == 'admin') {
                echo view('layouts/adminfooter');
            } else if (strtolower(esc(session()->get('role_name'))) == 'user') { 
                echo view('layouts/footer'); 
            } ?>

        </div>
        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->
    </div>
    <!-- END wrapper -->

    <!-- Theme Settings -->
    <?= view('layouts/offcanvas'); ?>

    <!-- Vendor js -->
    <script src="assets/js/vendor.min.js"></script>

    <!-- Plugins -->
    <script src="<?= base_url('assets/libs/moment/min/moment.min.js')?>"></script>
    <script src="<?= base_url('assets/libs/apexcharts/apexcharts.min.js')?>"></script>
    <!-- Map scripts truncated for brevity in inclusion -->
    <script src="<?= base_url('assets/libs/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.min.js')?>"></script>
    <script src="<?= base_url('assets/libs/admin-resources/jquery.vectormap/maps/jquery-jvectormap-world-mill-en.js')?>"></script>
    <script src="<?= base_url('assets/libs/flatpickr/flatpickr.min.js')?>"></script>

    <!-- App js -->
    <script src="<?= base_url('assets/js/app.js')?>"></script>
    <?= view('layouts/lockscreen') ?>
</body>
</html>
