<?= view('layouts/header'); ?>

    <!-- plugins -->
    <link href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css')?>" rel="stylesheet" type="text/css" />
    <!-- Icons CSS -->
    <link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />

    <!-- App CSS -->
    <link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />

    <!-- Config js -->
    <script src="<?= base_url('assets/js/config.js?v=20261026');?>"></script>
    <style>
        .pricing{border:2px solid #f45d3d;background-color:#f2f5ff}.business{font-size:20px;font-weight:500}.plan{color:#aba4a4}.dollar{font-size:26px;color:#6b6b6f}.amount{font-size:30px;font-weight:500}.year{font-size:20px;color:#6b6b6f;margin-top: 19px}.detail{font-size:22px;font-weight:500}.cvv{height: 44px;width: 73px;border: 2px solid #eee}.cvv:focus{box-shadow: none;border: 2px solid #f45d3d}.email-text{height: 55px;border: 2px solid #eee}.email-text:focus{box-shadow: none;border: 2px solid #f45d3d}.payment-button{height: 70px;font-size: 20px}
    </style>
</head>

<body>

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
            <!-- Sidebar -left --> 

        </div>
        <!-- Left Sidebar End -->

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->

        <div class="content-page">
            <div class="content">

                <?= view('layouts/settingshead', [
                        'heroTitle'     => 'Email Settings',
                        'heroSub'       => 'Provider selection and SMTP / API configuration',
                        'activeSetting' => 'email',
                ]) ?>

                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <h4 class="page-title">Email Settings</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">ANGC Infra</a></li>
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                                        <li class="breadcrumb-item active">Email Settings</li>
                                    </ol>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->
                    
                    <?php 
                        $uv = esc(session()->get('verified'));
                        $uarray = [4];
                    if (in_array($uv, $uarray)) { ?>

                        <!-- All Payment History fopr Selectd User -->
                        <div class="row">
                            <div class="col-lg-12">
                                <!-- Requires Bootstrap 5 for UI and icons -->

                                <div class="py-2">

                                    <!-- Alerts for success/error messages -->
                                    <?= $alerts ?? '' ?>
                                    <?php if (session('success')): ?>
                                        <div class="alert alert-success d-flex align-items-center" role="alert">
                                            <i class="bi bi-check-circle-fill me-2"></i>
                                            <div><?= esc(session('success')) ?></div>
                                        </div>
                                    <?php endif; ?>
                                    <?php if (session('error')): ?>
                                        <div class="alert alert-danger d-flex align-items-center" role="alert">
                                            <i class="bi bi-x-circle-fill me-2"></i>
                                            <div><?= esc(session('error')) ?></div>
                                        </div>
                                    <?php endif; ?>
                                    <?php if (session('errors')): ?>
                                        <div class="alert alert-danger">
                                            <ul class="mb-0">
                                                <?php foreach (session('errors') as $error): ?>
                                                    <li><?= esc($error) ?></li>
                                                <?php endforeach ?>
                                            </ul>
                                        </div>
                                    <?php endif; ?>

                                    <div class="card shadow border-0">
                                        <div class="card-header bg-secondary text-white fw-bold">
                                            Email Configuration
                                        </div>
                                        <div class="card-body">
                                            
                                            <form action="<?= url_to('SettingController::updateEmailSettings') ?>" method="post">
                                                <?= csrf_field() ?>

                                                <div class="row g-3">

                                                    <!-- Email Provider -->
                                                    <div class="col-md-6">
                                                        <label for="email_provider" class="form-label">Email Provider <span class="text-danger">*</span></label>
                                                        <?php $provider = set_value('email_provider', $settings['email_provider'] ?? 'smtp'); ?>
                                                        <select class="form-select" id="email_provider" name="email_provider" required>
                                                            <option value="smtp"      <?= $provider === 'smtp' ? 'selected' : '' ?>>SMTP (generic)</option>
                                                            <option value="sendgrid"  <?= $provider === 'sendgrid' ? 'selected' : '' ?>>SendGrid</option>
                                                            <option value="zeptomail" <?= $provider === 'zeptomail' ? 'selected' : '' ?>>Zeptomail</option>
                                                        </select>
                                                        <div class="form-text">Switch providers anytime — each provider's saved config is kept.</div>
                                                    </div>
                                                    <div class="col-md-6"></div>

                                                    <!-- ================= SMTP fields ================= -->
                                                    <div class="col-12" id="smtp-fields">
                                                    <div class="row g-3">

                                                    <!-- Protocol -->
                                                    <div class="col-md-6">
                                                        <label for="email_protocol" class="form-label">Email Protocol <span class="text-danger">*</span></label>
                                                        <select class="form-select" id="email_protocol" name="email_protocol" required>
                                                            <?php $protocol = set_value('email_protocol', $settings['email_protocol'] ?? 'smtp'); ?>
                                                            <option value="smtp" <?= $protocol === 'smtp' ? 'selected' : '' ?>>SMTP</option>
                                                            <option value="mail" disabled>PHP Mail (Discouraged)</option>
                                                            <option value="sendmail" disabled>Sendmail (Discouraged)</option>
                                                        </select>
                                                    </div>

                                                    <!-- SMTP Crypto -->
                                                    <div class="col-md-6">
                                                        <label for="email_smtp_crypto" class="form-label">Encryption <span class="text-danger">*</span></label>
                                                        <select class="form-select" id="email_smtp_crypto" name="email_smtp_crypto" required>
                                                            <?php $crypto = set_value('email_smtp_crypto', $settings['email_smtp_crypto'] ?? 'tls'); ?>
                                                            <option value="tls" <?= $crypto === 'tls' ? 'selected' : '' ?>>TLS (Recommended for Port 587)</option>
                                                            <option value="ssl" <?= $crypto === 'ssl' ? 'selected' : '' ?>>SSL (Port 465)</option>
                                                        </select>
                                                    </div>

                                                    <!-- SMTP Host -->
                                                    <div class="col-md-6">
                                                        <label for="email_smtp_host" class="form-label">SMTP Hostname <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" id="email_smtp_host" name="email_smtp_host" 
                                                            value="<?= set_value('email_smtp_host', $settings['email_smtp_host'] ?? '') ?>" required placeholder="smtp.example.com">
                                                    </div>

                                                    <!-- SMTP Port -->
                                                    <div class="col-md-6">
                                                        <label for="email_smtp_port" class="form-label">SMTP Port <span class="text-danger">*</span></label>
                                                        <input type="number" class="form-control" id="email_smtp_port" name="email_smtp_port" 
                                                            value="<?= set_value('email_smtp_port', $settings['email_smtp_port'] ?? '587') ?>" required placeholder="587">
                                                    </div>

                                                    <!-- SMTP Username -->
                                                    <div class="col-md-6">
                                                        <label for="email_smtp_user" class="form-label">SMTP Username (Full Email) <span class="text-danger">*</span></label>
                                                        <input type="email" class="form-control" id="email_smtp_user" name="email_smtp_user" 
                                                            value="<?= set_value('email_smtp_user', $settings['email_smtp_user'] ?? '') ?>" required placeholder="user@example.com">
                                                    </div>

                                                    <!-- SMTP Password / API Key -->
                                                    <div class="col-md-6">
                                                        <label for="email_smtp_pass" class="form-label">SMTP Password / API Key <span class="text-danger">*</span></label>
                                                        <input type="password" class="form-control" id="email_smtp_pass" name="email_smtp_pass" 
                                                            value="<?= set_value('email_smtp_pass', $settings['email_smtp_pass'] ?? '') ?>" required>
                                                        <div class="form-text">Your SMTP password. For SMTP relays this may be an API key.</div>
                                                    </div>

                                                    </div><!-- /.row (smtp inner) -->
                                                    </div><!-- /#smtp-fields -->

                                                    <!-- ================= API fields (SendGrid / Zeptomail) ================= -->
                                                    <div class="col-12" id="api-fields">
                                                    <div class="row g-3">
                                                        <div class="col-md-6">
                                                            <label for="email_api_key" class="form-label">API Key / Token <span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control" id="email_api_key" name="email_api_key"
                                                                value="<?= set_value('email_api_key', $settings['email_api_key'] ?? '') ?>">
                                                            <div class="form-text" id="api-key-hint"></div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label for="email_api_url" class="form-label">Data centre / server <span class="text-muted">(optional)</span></label>
                                                            <input type="text" class="form-control" id="email_api_url" name="email_api_url"
                                                                value="<?= set_value('email_api_url', $settings['email_api_url'] ?? '') ?>">
                                                            <div class="form-text" id="api-url-hint">Leave blank to use the provider default.</div>
                                                        </div>
                                                    </div>
                                                    </div><!-- /#api-fields -->

                                                    <hr class="my-4">
                                                    
                                                    <h5 class="fw-bold">Sender Identity</h5>

                                                    <!-- From Name -->
                                                    <div class="col-md-6">
                                                        <label for="email_from_name" class="form-label">From Name <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" id="email_from_name" name="email_from_name" 
                                                            value="<?= set_value('email_from_name', $settings['email_from_name'] ?? '') ?>" required placeholder="Your Application Name">
                                                    </div>

                                                    <!-- From Address -->
                                                    <div class="col-md-6">
                                                        <label for="email_from_address" class="form-label">From Email Address <span class="text-danger">*</span></label>
                                                        <input type="email" class="form-control" id="email_from_address" name="email_from_address" 
                                                            value="<?= set_value('email_from_address', $settings['email_from_address'] ?? '') ?>" required placeholder="no-reply@yourapp.com">
                                                    </div>

                                                    <!-- Submit Button -->
                                                    <div class="col-12 pt-3">
                                                        <button type="submit" class="btn btn-success me-2 shadow-sm">
                                                            <i class="bi bi-save me-2"></i> Save Email Settings
                                                        </button>
                                                        <a href="<?= site_url('settings/maildiagnose') ?>" class="btn btn-outline-primary me-2">
                                                            <i class="bi bi-clipboard-pulse me-2"></i> Run Diagnostics
                                                        </a>
                                                        <a href="<?= url_to('SettingController::index') ?>" class="btn btn-outline-secondary">
                                                            <i class="bi bi-arrow-left me-2"></i> Back to General Settings
                                                        </a>
                                                        <div class="form-text mt-2">
                                                            Diagnostics shows which configuration is <em>actually</em> in effect —
                                                            settings rows override <code>.env</code>, and nothing else on this page
                                                            reveals that. It can also test the SMTP login without sending mail.
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <script>
                        (function () {
                            var sel  = document.getElementById('email_provider');
                            if (!sel) return;
                            var smtp = document.getElementById('smtp-fields');
                            var api  = document.getElementById('api-fields');

                            // Both providers are delivered over SMTP, where the
                            // username is a fixed literal and the API key is the
                            // PASSWORD — so only the key is asked for here; host,
                            // username, port and encryption come from the preset
                            // in Config\Email.
                            var HINTS = {
                                sendgrid: {
                                    key: 'Your SendGrid API key (starts with "SG."). Sent as the SMTP password; the username is always "apikey".',
                                    url: 'Leave blank — SendGrid has a single host (smtp.sendgrid.net).'
                                },
                                zeptomail:{
                                    key: 'Zeptomail → Mail Agents → your agent → SMTP: copy the PASSWORD shown there. That is not the same string as the API "Send Mail token" — the API token will not authenticate over SMTP.',
                                    url: 'Blank = smtp.zeptomail.in (India). Set smtp.zeptomail.com, .eu, .com.au or .jp to match your Zeptomail data centre — a token from one region is rejected by another.'
                                }
                            };

                            function setDisabled(container, disabled) {
                                if (!container) return;
                                container.style.display = disabled ? 'none' : '';
                                container.querySelectorAll('input, select').forEach(function (el) { el.disabled = disabled; });
                            }

                            function apply() {
                                var isSmtp = sel.value === 'smtp';
                                setDisabled(smtp, !isSmtp);   // disabled fields are not submitted or validated
                                setDisabled(api, isSmtp);
                                if (!isSmtp) {
                                    var h = HINTS[sel.value] || { key: 'Your provider API key / token.', url: '' };
                                    document.getElementById('api-key-hint').textContent = h.key;
                                    document.getElementById('api-url-hint').textContent = h.url || 'Leave blank to use the provider default endpoint.';
                                }
                            }
                            sel.addEventListener('change', apply);
                            apply();
                        })();
                        </script>

                    <?php }?>

                <?= view('layouts/settingsfoot') ?>

            </div> <!-- content -->

            <!-- Footer -->
            <?= view('layouts/footer.php') ?>

        </div>

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->


    </div>
    <!-- END wrapper -->

    <!-- Theme Settings -->
    <?= view('layouts/offcanvas'); ?>

    <!-- Vendor js -->

    <script src="<?=site_url("assets/js/vendor.min.js")?>"></script>

    <!-- App js -->
        <script src="<?=site_url("assets/js/app.js?v=20261026")?>"></script>
    <!-- <script src="assets/js/app.js"></script> -->
    
    

</body>


</html>