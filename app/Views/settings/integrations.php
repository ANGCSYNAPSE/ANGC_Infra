<?= view('layouts/header'); ?>
    <link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
    <script src="<?= base_url('assets/js/config.js?v=20261026');?>"></script>
</head>
<body>
    <div id="wrapper">
        <?= view('layouts/topbar'); ?>
        <div class="left-side-menu">
            <div class="h-100" data-simplebar>
                <?= view('layouts/sidemenu'); ?>
                <div class="clearfix"></div>
            </div>
        </div>

        <div class="content-page">
            <div class="content">
                <?= view('layouts/settingshead', [
                        'heroTitle'     => 'Integrations',
                        'heroSub'       => 'WhatsApp, SMS and payment-gateway credentials',
                        'activeSetting' => 'integrations',
                ]) ?>

                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <h4 class="page-title">Integrations</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">ANGC Infra</a></li>
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Settings</a></li>
                                        <li class="breadcrumb-item active">Integrations</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php if (session('success')): ?>
                        <div class="alert alert-success shadow-sm mb-3 font-weight-semibold"><?= esc(session('success')) ?></div>
                    <?php endif; ?>
                    <?php if (session('error')): ?>
                        <div class="alert alert-danger shadow-sm mb-3 font-weight-semibold"><?= esc(session('error')) ?></div>
                    <?php endif; ?>

                    <div class="alert alert-info shadow-sm" style="font-size:.85rem;">
                        <i class="uil uil-info-circle me-1"></i> These credentials are stored for use by upcoming WhatsApp / SMS notification features. Saving them here does not send anything yet.
                    </div>

                    <div class="row">
                        <!-- ── WhatsApp API ── -->
                        <div class="col-xl-6">
                            <div class="card shadow-sm border-0 mb-4">
                                <div class="card-header bg-success text-white fw-bold py-2 d-flex align-items-center justify-content-between">
                                    <span><i class="uil uil-whatsapp me-1"></i> WhatsApp API</span>
                                    <span class="badge bg-light text-dark"><?= ($integration['whatsapp_enabled'] ?? '0') === '1' ? 'Enabled' : 'Disabled' ?></span>
                                </div>
                                <div class="card-body">
                                    <form action="<?= site_url('settings/integrations/whatsapp') ?>" method="post" autocomplete="off">
                                        <?= csrf_field() ?>

                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" role="switch" id="whatsapp_enabled" name="whatsapp_enabled" value="1" <?= ($integration['whatsapp_enabled'] ?? '0') === '1' ? 'checked' : '' ?>>
                                            <label class="form-check-label fw-semibold" for="whatsapp_enabled">Enable WhatsApp integration</label>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Provider</label>
                                            <?php $wp = $integration['whatsapp_provider'] ?? ''; ?>
                                            <select name="whatsapp_provider" class="form-select">
                                                <?php foreach (['', 'Meta Cloud API', 'Twilio', 'Gupshup', 'WATI', 'Other'] as $opt): ?>
                                                    <option value="<?= esc($opt) ?>" <?= $wp === $opt ? 'selected' : '' ?>><?= $opt === '' ? '— Select provider —' : esc($opt) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">API Base URL / Endpoint</label>
                                            <input type="text" name="whatsapp_api_url" class="form-control" value="<?= esc($integration['whatsapp_api_url'] ?? '') ?>" placeholder="https://graph.facebook.com/v19.0">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">API Token / Access Token</label>
                                            <?= view('settings/_secret', ['name' => 'whatsapp_api_token', 'saved' => $integration['whatsapp_api_token_saved'] ?? false, 'hint' => 'Bearer / permanent access token']) ?>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold">Phone Number ID / Sender</label>
                                                <input type="text" name="whatsapp_phone_number_id" class="form-control" value="<?= esc($integration['whatsapp_phone_number_id'] ?? '') ?>">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold">Business Account ID</label>
                                                <input type="text" name="whatsapp_business_account_id" class="form-control" value="<?= esc($integration['whatsapp_business_account_id'] ?? '') ?>">
                                            </div>
                                        </div>

                                        <button type="submit" class="btn btn-success btn-sm shadow-sm"><i class="uil uil-save me-1"></i> Save WhatsApp Settings</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- ── SMS Provider ── -->
                        <div class="col-xl-6">
                            <div class="card shadow-sm border-0 mb-4">
                                <div class="card-header bg-primary text-white fw-bold py-2 d-flex align-items-center justify-content-between">
                                    <span><i class="uil uil-comment-alt-message me-1"></i> SMS Provider</span>
                                    <span class="badge bg-light text-dark"><?= ($integration['sms_enabled'] ?? '0') === '1' ? 'Enabled' : 'Disabled' ?></span>
                                </div>
                                <div class="card-body">
                                    <form action="<?= site_url('settings/integrations/sms') ?>" method="post" autocomplete="off">
                                        <?= csrf_field() ?>

                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" role="switch" id="sms_enabled" name="sms_enabled" value="1" <?= ($integration['sms_enabled'] ?? '0') === '1' ? 'checked' : '' ?>>
                                            <label class="form-check-label fw-semibold" for="sms_enabled">Enable SMS integration</label>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Provider</label>
                                            <?php $sp = $integration['sms_provider'] ?? ''; ?>
                                            <select name="sms_provider" class="form-select">
                                                <?php foreach (['', 'MSG91', 'Twilio', 'TextLocal', 'Kaleyra', 'Other'] as $opt): ?>
                                                    <option value="<?= esc($opt) ?>" <?= $sp === $opt ? 'selected' : '' ?>><?= $opt === '' ? '— Select provider —' : esc($opt) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">API Base URL / Endpoint</label>
                                            <input type="text" name="sms_api_url" class="form-control" value="<?= esc($integration['sms_api_url'] ?? '') ?>" placeholder="https://api.provider.com/send">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">API Key / Auth Token</label>
                                            <?= view('settings/_secret', ['name' => 'sms_api_key', 'saved' => $integration['sms_api_key_saved'] ?? false, 'hint' => '']) ?>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold">Sender ID</label>
                                                <input type="text" name="sms_sender_id" class="form-control" value="<?= esc($integration['sms_sender_id'] ?? '') ?>" maxlength="16" placeholder="e.g. GSIPLX">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold">Route / Template ID</label>
                                                <input type="text" name="sms_route" class="form-control" value="<?= esc($integration['sms_route'] ?? '') ?>" placeholder="transactional route / DLT template id">
                                            </div>
                                        </div>

                                        <button type="submit" class="btn btn-primary btn-sm shadow-sm"><i class="uil uil-save me-1"></i> Save SMS Settings</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- ── Razorpay (Payment Gateway) ── -->
                        <div class="col-12">
                            <div class="card shadow-sm border-0 mb-4">
                                <div class="card-header bg-dark text-white fw-bold py-2 d-flex align-items-center justify-content-between">
                                    <span><i class="uil uil-transaction me-1"></i> Razorpay (Payment Gateway)</span>
                                    <?php
                                        $rzpSrc  = $integration['razorpay_effective_source'] ?? 'env';
                                        $rzpMode = $integration['razorpay_mode'] ?? 'unknown';
                                    ?>
                                    <span>
                                        <span class="badge <?= $rzpMode === 'live' ? 'bg-danger' : ($rzpMode === 'test' ? 'bg-warning text-dark' : 'bg-secondary') ?>"
                                              title="Razorpay key ids are self-describing: rzp_test_… moves no money, rzp_live_… does.">
                                            <i class="uil <?= $rzpMode === 'live' ? 'uil-exclamation-triangle' : 'uil-flask' ?> me-1"></i>
                                            <?= $rzpMode === 'live' ? 'LIVE — real money' : ($rzpMode === 'test' ? 'TEST mode' : 'Mode unknown') ?>
                                        </span>
                                        <span class="badge <?= $rzpSrc === 'db' ? 'bg-success' : 'bg-light text-dark' ?>">
                                            Key source: <?= $rzpSrc === 'db' ? 'Database' : '.env' ?>
                                        </span>
                                    </span>
                                </div>
                                <div class="card-body">
                                    <?php if (!empty($integration['razorpay_mode_warning'])): ?>
                                        <div class="alert alert-danger d-flex align-items-start" style="font-size:.85rem;">
                                            <i class="uil uil-exclamation-octagon me-2 mt-1"></i>
                                            <div>
                                                <strong>Gateway mode does not match this environment.</strong><br>
                                                <?= esc($integration['razorpay_mode_warning']) ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    <p class="text-muted mb-3" style="font-size:.85rem;">
                                        Staging and production should differ here: run staging on <code>rzp_test_…</code>
                                        credentials so a purchase can be taken end to end without moving money, and keep
                                        <code>rzp_live_…</code> for production only.
                                    </p>
                                    <p class="text-muted mb-3" style="font-size:.85rem;">
                                        These drive live payments. <strong>Precedence: Database &gt; .env.</strong> Enter <strong>both</strong> Key ID and Key Secret to switch payments to these DB credentials; leave <strong>both blank</strong> to keep using the <code>.env</code> keys. (Mixing a DB key with an .env secret would break checkout, so the pair is enforced together.)
                                    </p>
                                    <form action="<?= site_url('settings/integrations/razorpay') ?>" method="post" autocomplete="off">
                                        <?= csrf_field() ?>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold">Key ID</label>
                                                <input type="text" name="razorpay_key_id" class="form-control" value="<?= esc($integration['razorpay_key_id'] ?? '') ?>" placeholder="rzp_live_xxxxxxxx / rzp_test_xxxxxxxx">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold">Key Secret</label>
                                                <?= view('settings/_secret', ['name' => 'razorpay_key_secret', 'saved' => $integration['razorpay_key_secret_saved'] ?? false, 'hint' => 'leave blank to use .env', 'removable' => false]) ?>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold">API Base URL</label>
                                                <input type="text" name="razorpay_api_base" class="form-control" value="<?= esc($integration['razorpay_api_base'] ?? '') ?>" placeholder="https://api.razorpay.com/v1">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold">Webhook Secret</label>
                                                <?= view('settings/_secret', ['name' => 'razorpay_webhook_secret', 'saved' => $integration['razorpay_webhook_secret_saved'] ?? false, 'hint' => '']) ?>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-dark btn-sm shadow-sm"><i class="uil uil-save me-1"></i> Save Razorpay Settings</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                <?= view('layouts/settingsfoot') ?>
            </div>
            <?= view('layouts/footer.php') ?>
        </div>
    </div>

    <script src="<?=site_url("assets/js/vendor.min.js")?>"></script>
    <script src="<?=site_url("assets/js/app.js?v=20261026")?>"></script>
</body>
</html>
