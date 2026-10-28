<?= view('layouts/header'); ?>

    <link href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css')?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="<?= base_url('assets/js/config.js?v=20261026');?>"></script>

    <style>
        /* ─────────────────────────────────────────
           Page loader
        ───────────────────────────────────────── */
        #page-loader {
            position: absolute; top: 50%; left: 50%;
            transform: translate(-50%,-50%); text-align: center;
        }

        /* ─────────────────────────────────────────
           Purchase card — left column
        ───────────────────────────────────────── */
        .purchase-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 2px 16px rgba(0,0,0,.08);
            overflow: hidden;
        }
        .purchase-card .card-header {
            background: linear-gradient(135deg, #304FFE 0%, #5574ff 100%);
            border: none;
            padding: 18px 20px;
        }
        .purchase-card .card-header h5 {
            color: #fff;
            font-size: 1rem;
            font-weight: 700;
            margin: 0;
            letter-spacing: 0.02em;
        }
        .purchase-card .card-body { padding: 20px; background: #fff; }

        /* Price display */
        .unit-price-display {
            background: #f0f4ff;
            border-radius: 10px;
            padding: 14px 16px;
            margin-bottom: 16px;
        }
        .unit-price-display .label {
            font-size: 0.75rem;
            font-weight: 600;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 4px;
        }
        .unit-price-display .value {
            font-size: 1.55rem;
            font-weight: 700;
            color: #304FFE;
        }
        .unit-price-display .value sup { font-size: 0.85rem; font-weight: 600; }

        /* Quantity stepper */
        .qty-stepper { display: flex; align-items: center; gap: 0; border-radius: 10px; overflow: hidden; border: 2px solid #e0e7ff; }
        .qty-stepper button {
            background: #f0f4ff; border: none; color: #304FFE;
            font-size: 1.3rem; font-weight: 700;
            width: 44px; height: 48px; flex-shrink: 0;
            cursor: pointer; transition: background .15s;
            display: flex; align-items: center; justify-content: center;
        }
        .qty-stepper button:hover { background: #dbe4ff; }
        .qty-stepper input {
            border: none; border-left: 2px solid #e0e7ff; border-right: 2px solid #e0e7ff;
            text-align: center; font-size: 1.2rem; font-weight: 700;
            color: #1a1a2e; width: 100%; min-width: 0; height: 48px;
            background: #fff;
        }
        .qty-stepper input:focus { outline: none; }
        .avl-badge {
            font-size: 0.72rem; font-weight: 600; color: #dc3545;
            background: #fff5f5; border: 1px solid #fcc; border-radius: 6px;
            padding: 3px 8px; margin-top: 6px; display: inline-block;
        }

        /* Proceed button */
        .btn-proceed {
            background: linear-gradient(135deg, #00b09b, #26d0a0);
            color: #fff; border: none; border-radius: 10px;
            padding: 12px; font-size: 0.95rem; font-weight: 600;
            width: 100%; transition: opacity .2s; letter-spacing: 0.02em;
        }
        .btn-proceed:hover { opacity: .88; color: #fff; }
        .btn-proceed:active { opacity: .75; }

        /* ─────────────────────────────────────────
           Payment summary card — center column
        ───────────────────────────────────────── */
        .summary-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 2px 16px rgba(0,0,0,.08);
            overflow: hidden;
        }
        .summary-card .card-header {
            background: #fff;
            border-bottom: 2px solid #f0f4ff;
            padding: 16px 20px;
        }
        .summary-card .card-header h5 {
            font-size: 0.95rem; font-weight: 700; color: #1a1a2e; margin: 0;
        }
        .summary-card .card-body { padding: 20px; background: #fff; }

        /* Summary rows */
        .sum-row {
            display: flex; justify-content: space-between; align-items: flex-start;
            padding: 8px 0; border-bottom: 1px dashed #f0f0f0;
        }
        .sum-row:last-child { border-bottom: none; }
        .sum-row .sum-label { font-size: 0.82rem; color: #6c757d; }
        .sum-row .sum-label small { display: block; font-size: 0.72rem; }
        .sum-row .sum-val { font-size: 0.85rem; font-weight: 600; white-space: nowrap; }
        .sum-total {
            display: flex; justify-content: space-between; align-items: center;
            margin-top: 12px; padding: 14px 16px;
            background: linear-gradient(135deg, #e8fdf5, #d4f5ea);
            border-radius: 12px;
        }
        .sum-total .label { font-size: 0.8rem; font-weight: 700; color: #0d7a5f; text-transform: uppercase; letter-spacing: 0.04em; }
        .sum-total .val { font-size: 1.35rem; font-weight: 800; color: #198754; }

        /* Discount inputs */
        .discount-wrap {
            background: #fafafa;
            border: 1px solid #efefef;
            border-radius: 12px;
            padding: 14px 16px;
            margin-top: 14px;
        }
        .discount-wrap .section-title {
            font-size: 0.72rem; font-weight: 700; color: #aaa;
            text-transform: uppercase; letter-spacing: 0.07em; margin-bottom: 12px;
        }
        .discount-input-row { margin-bottom: 10px; }
        .discount-input-row:last-child { margin-bottom: 0; }
        .discount-input-row label {
            font-size: 0.78rem; font-weight: 600; margin-bottom: 4px; display: block;
        }
        .discount-input-row .input-group .form-control {
            font-size: 0.82rem; border-radius: 8px 0 0 8px !important; border-color: #dde;
        }
        .discount-input-row .input-group .btn {
            font-size: 0.78rem; font-weight: 600; border-radius: 0 8px 8px 0 !important;
        }
        .feedback-msg { font-size: 0.75rem; margin-top: 3px; min-height: 1.2em; }
        .text-ok  { color: #198754; }
        .text-err { color: #dc3545; }

        /* Plan info boxes */
        .plan-info-box {
            border-radius: 10px;
            padding: 12px 14px;
            margin-top: 12px;
            font-size: 0.78rem;
        }
        .plan-info-box .pi-title { font-weight: 700; font-size: 0.8rem; margin-bottom: 8px; }
        .plan-info-box .pi-cols { display: flex; gap: 8px; }
        .plan-info-box .pi-col {
            flex: 1; background: rgba(255,255,255,.8);
            border-radius: 8px; padding: 8px 6px; text-align: center;
        }
        .plan-info-box .pi-col .pi-label { color: #888; font-size: 0.68rem; margin-bottom: 2px; }
        .plan-info-box .pi-col .pi-val { font-weight: 700; font-size: 0.8rem; }

        /* ─────────────────────────────────────────
           Payment mode card — right column
        ───────────────────────────────────────── */
        .mode-card-outer {
            border: none;
            border-radius: 16px;
            box-shadow: 0 2px 16px rgba(0,0,0,.08);
            overflow: hidden;
        }
        .mode-card-outer .card-header {
            background: #fff;
            border-bottom: 2px solid #f0f4ff;
            padding: 16px 20px;
        }
        .mode-card-outer .card-header h5 {
            font-size: 0.95rem; font-weight: 700; color: #1a1a2e; margin: 0;
        }
        .mode-card-outer .card-body { padding: 20px; background: #fff; }

        /* Mode option tiles */
        .mode-tile {
            border: 2px solid #e8ecf0;
            border-radius: 10px;
            padding: 10px 4px;
            text-align: center;
            cursor: pointer;
            transition: all .18s ease;
            background: #fff;
            min-width: 0;
        }
        .mode-tile:hover { border-color: #304FFE; background: #f5f7ff; }
        .mode-tile.selected {
            border-color: #304FFE;
            background: #eef1ff;
            box-shadow: 0 0 0 3px rgba(48,79,254,.12);
        }
        .mode-tile i { font-size: 1.3rem; display: block; margin-bottom: 4px; color: #aab; transition: color .18s; }
        .mode-tile.selected i { color: #304FFE; }
        .mode-tile span { font-size: 0.7rem; font-weight: 700; color: #444; line-height: 1.2; display: block; }

        /* Continue button */
        .btn-continue {
            background: linear-gradient(135deg, #304FFE, #5574ff);
            color: #fff; border: none; border-radius: 10px;
            padding: 12px; font-size: 0.9rem; font-weight: 600;
            width: 100%; transition: opacity .2s;
        }
        .btn-continue:hover { opacity: .88; color: #fff; }

        /* ─────────────────────────────────────────
           Transaction details (inside mode card)
        ───────────────────────────────────────── */
        .txn-section { border-top: 2px solid #f0f4ff; margin-top: 16px; padding-top: 16px; }
        .txn-section .txn-title {
            font-size: 0.72rem; font-weight: 700; color: #aaa;
            text-transform: uppercase; letter-spacing: 0.07em; margin-bottom: 12px;
        }

        /* Beneficiary box */
        .bene-box {
            background: #f8f9ff; border: 1px solid #e0e7ff;
            border-radius: 10px; padding: 12px 14px;
            font-size: 0.78rem; margin-bottom: 12px;
        }
        .bene-box .bene-title { font-weight: 700; font-size: 0.8rem; margin-bottom: 8px; }
        .bene-row { display: flex; gap: 4px; margin-bottom: 2px; flex-wrap: wrap; }
        .bene-row .bene-label { color: #888; min-width: 50px; }
        .bene-row .bene-val { font-weight: 600; font-family: monospace; }

        /* UPI box */
        .upi-box {
            background: #f0faf4; border: 1px solid #b7eacf;
            border-radius: 10px; padding: 14px;
            text-align: center; margin-bottom: 12px; font-size: 0.78rem;
        }

        /* ─────────────────────────────────────────
           Payment Gateway box (NEW)
        ───────────────────────────────────────── */
        .pg-box {
            background: linear-gradient(135deg, #f0f4ff, #e8ecff);
            border: 2px solid #c7d2fe;
            border-radius: 12px;
            padding: 18px 16px;
            margin-bottom: 14px;
            text-align: center;
        }
        .pg-box .pg-logo {
            font-size: 1.6rem;
            color: #304FFE;
            margin-bottom: 8px;
        }
        .pg-box .pg-title {
            font-size: 0.9rem;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 4px;
        }
        .pg-box .pg-subtitle {
            font-size: 0.75rem;
            color: #6c757d;
            margin-bottom: 12px;
        }
        .pg-methods {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 12px;
        }
        .pg-method-badge {
            background: #fff;
            border: 1px solid #d0d7ff;
            border-radius: 6px;
            padding: 4px 10px;
            font-size: 0.7rem;
            font-weight: 600;
            color: #304FFE;
        }
        .btn-pay-gateway {
            background: linear-gradient(135deg, #304FFE, #5574ff);
            color: #fff; border: none; border-radius: 10px;
            padding: 12px 24px; font-size: 0.95rem; font-weight: 700;
            width: 100%; transition: opacity .2s; letter-spacing: 0.02em;
        }
        .btn-pay-gateway:hover { opacity: .88; color: #fff; }
        .btn-pay-gateway:active { opacity: .75; }
        .pg-secure-note {
            font-size: 0.68rem;
            color: #aaa;
            margin-top: 8px;
        }
        .pg-secure-note i { color: #198754; margin-right: 3px; }

        /* Form elements inside txn */
        .txn-section .form-label { font-size: 0.78rem; font-weight: 600; margin-bottom: 4px; }
        .txn-section .form-control,
        .txn-section .form-control-sm { font-size: 0.82rem; border-radius: 8px !important; border-color: #dde; }
        .txn-section .form-text { font-size: 0.7rem; }
        .txn-section .tc-box {
            background: #fafafa; border: 1px solid #eee; border-radius: 8px;
            padding: 10px 12px; font-size: 0.72rem; color: #888;
            max-height: 64px; overflow-y: auto; line-height: 1.5;
        }
        .txn-section .form-check-label { font-size: 0.78rem; }

        /* T&C checkbox */
        .form-check.terms-check-wrap {
            background: #f0f4ff;
            border: 2px solid #c7d2fe;
            border-radius: 8px;
            padding: 10px 12px 10px 36px;
        }
        .form-check.terms-check-wrap .form-check-input {
            width: 18px;
            height: 18px;
            margin-top: 1px;
            border: 2px solid #304FFE;
            cursor: pointer;
        }
        .form-check.terms-check-wrap .form-check-input:checked {
            background-color: #304FFE;
            border-color: #304FFE;
        }
        .form-check.terms-check-wrap .form-check-label {
            font-size: 0.82rem;
            font-weight: 600;
            color: #304FFE;
            cursor: pointer;
        }

        /* Submit button */
        .btn-submit {
            background: linear-gradient(135deg, #198754, #28a86c);
            color: #fff; border: none; border-radius: 10px;
            padding: 12px; font-size: 0.9rem; font-weight: 600;
            width: 100%; margin-top: 4px; transition: opacity .2s;
        }
        .btn-submit:hover { opacity: .88; color: #fff; }

        /* ─────────────────────────────────────────
           Sub-method tiles (Bank / UPI)
        ───────────────────────────────────────── */
        .sub-method-tile {
            border: 2px solid #e0e7ff;
            border-radius: 8px;
            padding: 8px 6px;
            text-align: center;
            cursor: pointer;
            transition: all .15s ease;
            background: #fff;
        }
        .sub-method-tile:hover { border-color: #304FFE; background: #f5f7ff; }
        .sub-method-tile.selected { border-color: #304FFE; background: #eef1ff; }
        .sub-method-tile i { font-size: 1.2rem; display: block; margin-bottom: 4px; color: #aab; }
        .sub-method-tile.selected i { color: #304FFE; }
        .sub-method-tile span { font-size: 0.72rem; font-weight: 700; color: #555; }

        /* ─────────────────────────────────────────
           Misc
        ───────────────────────────────────────── */
        @keyframes blink-red { 0%,100%{opacity:1} 50%{opacity:.4} }
        .blink-warning {
            animation: blink-red 1.5s infinite;
            color: #dc3545; font-weight: 600; font-size: 0.75rem;
            border: 1px solid #fcc; background: #fff5f5;
            border-radius: 6px; padding: 6px 10px; margin-top: 8px;
            text-align: center;
        }
        #payment-processing-overlay {
            display: none; flex-direction: column;
            align-items: center; justify-content: center;
        }
        #payment-processing-overlay.show { display: flex !important; }

        /* Sold out */
        .soldout-card {
            border-radius: 16px; border: 2px dashed #fcc;
            background: #fff5f5; padding: 28px 20px; text-align: center;
        }

        /* Broker reg card */
        .broker-reg-card {
            border-radius: 16px;
            border: 2px solid #ffc107;
            box-shadow: 0 2px 16px rgba(255,193,7,.15);
            overflow: hidden;
        }
        .broker-reg-card .card-header {
            background: linear-gradient(135deg, #ffc107, #ffda6a);
            border: none; padding: 16px 20px;
        }
        .broker-reg-card .card-header h5 { font-size: 0.95rem; font-weight: 700; color: #5a3e00; margin: 0; }
        .broker-reg-card .card-body { padding: 20px; background: #fff; }
        .reg-fee-display {
            background: #fff9e6; border-radius: 10px; padding: 14px 16px;
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 16px; border: 1px solid #ffe480;
        }
        .reg-fee-display .label { font-size: 0.78rem; font-weight: 600; color: #7a5800; }
        .reg-fee-display .amount { font-size: 1.4rem; font-weight: 800; color: #d97706; }
    </style>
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
            <div class="container-fluid">

                <?php
                    $userId            = $userId ?? esc(session()->get('user_id'));
                    $sponsor           = $sponsor ?? esc(session()->get('sponsor'));
                    $isBroker             = ($brokerinvestor === 'Broker');
                    $hasPaidInitial       = ($previousPurchase === 'YES');
                    // Part Payment tile shown only if user has set_partial_payment = 1
                    $partialPayAllowed    = !empty($isPartialPayAllowed) && $isPartialPayAllowed == 1;
                    $isFirstTimeBroker = $isBroker && !$hasPaidInitial;
                ?>

                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box">
                            <h4 class="page-title">Purchase Units</h4>
                        </div>
                    </div>
                </div>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                <?php endif; ?>

                <!-- Loader -->
                <div id="page-loader">
                    <div class="spinner-border text-primary" role="status"></div>
                    <p class="mt-2 text-muted">Fetching current availability &amp; pricing…</p>
                </div>

                <!-- Main row -->
                <div id="main-content" style="display:none;">
                <div class="row g-4 align-items-start">

                    <!-- ══════════════════════════════
                         COL 1 — Unit Selector
                    ══════════════════════════════ -->
                    <div class="col-lg-3">

                        <?php if ($isBroker && !$hasPaidInitial): ?>
                        <!-- Broker registration card -->
                        <div id="brokerRegistrationCard" class="broker-reg-card">
                            <div class="card-header">
                                <h5><i class="fas fa-id-card me-2"></i>Broker Registration</h5>
                            </div>
                            <div class="card-body">
                                <p class="text-muted small mb-3">Pay the registration fee to activate your account and start purchasing units.</p>
                                <div class="reg-fee-display">
                                    <span class="label">Registration Fee</span>
                                    <span class="amount">₹5,100</span>
                                </div>
                                <button class="btn-proceed" type="button" onclick="goPayment('registration');">
                                    <i class="fas fa-arrow-right me-2"></i>Pay &amp; Activate
                                </button>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if (!$isBroker || ($isBroker && $hasPaidInitial)): ?>
                        <!-- Unit selector card -->
                        <div id="purchaseUnitsCard" class="purchase-card card d-none">
                            <div class="card-header">
                                <h5><i class="fas fa-layer-group me-2"></i>Select Units</h5>
                            </div>
                            <div class="card-body">
                                <input type="hidden" id="current_khasra">

                                <!-- Price per unit display -->
                                <div class="unit-price-display">
                                    <div class="label">Price per Unit</div>
                                    <div class="value">
                                        <sup>₹</sup><span id="unit_cost_display">—</span>
                                        <input type="hidden" id="unit_cost">
                                    </div>
                                </div>

                                <!-- Quantity stepper -->
                                <label class="form-label fw-semibold mb-2" style="font-size:0.82rem;">Quantity</label>
                                <div class="qty-stepper mb-1">
                                    <button type="button" onclick="changeQty(-1)">−</button>
                                    <input type="number" id="proj_units" min="1" value="1" oninput="calculateTotal();">
                                    <input type="hidden" id="max_at_current_price">
                                    <button type="button" onclick="changeQty(1)">+</button>
                                </div>
                                <div><span class="avl-badge"><i class="fas fa-info-circle me-1"></i><span id="avl_text"></span></span></div>

                                <hr class="my-3" style="border-color:#f0f0f0;">

                                <!-- Locked summary (shown after Proceed to Payment) -->
                                <div id="locked-summary" style="display:none;" class="mb-3">
                                    <div style="background:#f0f4ff;border-radius:10px;padding:12px 14px;font-size:0.82rem;">
                                        <div class="d-flex justify-content-between mb-1">
                                            <span class="text-muted">Units</span>
                                            <strong id="locked_units">—</strong>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted">Amount</span>
                                            <strong class="text-success" id="locked_amount">—</strong>
                                        </div>
                                    </div>
                                    <button class="btn-proceed mt-2" type="button"
                                            style="background:linear-gradient(135deg,#6c757d,#868e96);"
                                            onclick="unlockUnits();">
                                        <i class="fas fa-pencil-alt me-2"></i>Change Units
                                    </button>
                                </div>

                                <!-- Proceed button (hidden after proceeding) -->
                                <div id="proceed-btn-wrap">
                                    <button class="btn-proceed" type="button" onclick="goPayment('investor');">
                                        <i class="fas fa-credit-card me-2"></i>Proceed to Payment
                                    </button>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Sold out state -->
                        <div id="SoldOut" class="soldout-card d-none">
                            <i class="fas fa-times-circle text-danger mb-2" style="font-size:2rem;"></i>
                            <h5 class="text-danger fw-bold mb-1">Step Sold Out</h5>
                            <p class="text-muted small mb-0">Please wait for the next price update.</p>
                        </div>

                    </div><!-- /col-lg-3 -->

                    <!-- ══════════════════════════════
                         COL 2 — Payment Summary
                    ══════════════════════════════ -->
                    <div class="col-lg-4" id="payment-panel-col" style="display:none;">

                        <!-- Form wraps both payment cols -->
                        <form id="paymentForm" method="post"
                              action="<?= site_url('payments/createpayment') ?>"
                              enctype="multipart/form-data">
                            <?= csrf_field() ?>
                            <input type="hidden" name="user_id"               id="f_user_id">
                            <input type="hidden" name="sponsor"               id="f_sponsor">
                            <input type="hidden" name="project_id"            id="f_project_id">
                            <input type="hidden" name="sold_units"            id="f_sold_units">
                            <input type="hidden" name="amount_billed"         id="f_amount_billed">
                            <input type="hidden" name="amount_paid"           id="f_amount_paid">
                            <input type="hidden" name="brokerorinvestor"      id="f_brokerorinvestor">
                            <input type="hidden" name="apinv"                 id="f_apinv">
                            <input type="hidden" name="upgradeToInvestor"     id="f_upgradeToInvestor">
                            <input type="hidden" name="is_registration"       id="f_is_registration" value="0">
                            <input type="hidden" name="is_coupon"             id="f_is_coupon" value="0">
                            <input type="hidden" name="coupon_applied_amount" id="f_coupon_amount" value="0">
                            <input type="hidden" name="paymentMethod"         id="f_payment_method">
                            <input type="hidden" name="notes"                 id="f_notes" value="">
                            <input type="hidden" name="roi_code"              id="f_roi_code" value="">
                            <input type="hidden" name="roi_discount_amount"   id="f_roi_discount" value="0">
                            <input type="hidden" name="roi_percent"           id="f_roi_percent" value="0">
                            <input type="hidden" name="transid"               id="f_transid" value="">
                            <input type="file"   name="payment_pic"           id="f_payment_pic" class="d-none" accept="image/*,.pdf">

                            <div class="summary-card card">
                                <div class="card-header d-flex align-items-center gap-2">
                                    <span style="width:28px;height:28px;border-radius:8px;background:#eef1ff;display:inline-flex;align-items:center;justify-content:center;">
                                        <i class="fas fa-receipt text-primary" style="font-size:0.8rem;"></i>
                                    </span>
                                    <h5>Payment Summary</h5>
                                </div>
                                <div class="card-body">

                                    <!-- Breakdown rows -->
                                    <div class="sum-row">
                                        <span class="sum-label">Gross Amount</span>
                                        <span class="sum-val" id="s_gross">—</span>
                                    </div>
                                    <div class="sum-row" id="s_tds_row">
                                        <span class="sum-label">
                                            TDS (1%)
                                            <small><a href="javascript:void(0);" class="text-primary">How to submit?</a></small>
                                        </span>
                                        <span class="sum-val text-danger" id="s_tds">—</span>
                                    </div>
                                    <div class="sum-row d-none" id="s_broker_credit_row">
                                        <span class="sum-label">Broker Reg. Credit</span>
                                        <span class="sum-val text-success">− ₹5,100</span>
                                    </div>
                                    <div class="sum-row d-none" id="s_roi_row">
                                        <span class="sum-label" id="s_roi_label">Discount (<span id="s_roi_pct">0</span>%)</span>
                                        <span class="sum-val" style="color:#6f42c1;" id="s_roi_amt">—</span>
                                    </div>
                                    <div class="sum-row d-none" id="s_coupon_row">
                                        <span class="sum-label">Credit Note</span>
                                        <span class="sum-val text-success" id="s_coupon_amt">—</span>
                                    </div>
                                    <div class="sum-row d-none" id="s_emi_procfee_row">
                                        <span class="sum-label">
                                            Admin Fee
                                            <small class="d-block fw-normal text-muted" id="s_emi_procfee_label">₹3,000/unit (≤4) · 2% gross (≥5)</small>
                                        </span>
                                        <span class="sum-val text-warning" id="s_emi_procfee">—</span>
                                    </div>

                                    <!-- Net payable highlight -->
                                    <div class="sum-total">
                                        <span class="label">Net Payable</span>
                                        <span class="val" id="s_net">—</span>
                                    </div>

                                    <!-- EMI plan info -->
                                    <div id="emi-plan-box" class="plan-info-box d-none" style="background:#e8f7ff;border:1px solid #b8e0f7;">
                                        <div class="pi-title text-info mb-2"><i class="fas fa-building me-1"></i>Company EMI Breakdown</div>
                                        <table class="w-100" style="font-size:0.78rem;border-collapse:collapse;">
                                            <tbody>
                                                <tr style="border-bottom:1px solid #cde8f5;">
                                                    <td style="padding:5px 6px;color:#6c757d;width:50%;">Gross Amount</td>
                                                    <td style="padding:5px 6px;font-weight:700;text-align:right;" id="emi_plan_gross">—</td>
                                                </tr>
                                                <tr style="border-bottom:1px solid #cde8f5;">
                                                    <td style="padding:5px 6px;color:#6c757d;">Down Payment</td>
                                                    <td style="padding:5px 6px;font-weight:700;text-align:right;color:#0d9ac0;" id="emi_plan_advance">—</td>
                                                </tr>
                                                <tr style="border-bottom:1px solid #cde8f5;">
                                                    <td style="padding:5px 6px;color:#6c757d;">Loan Amount</td>
                                                    <td style="padding:5px 6px;font-weight:700;text-align:right;" id="emi_plan_loan">—</td>
                                                </tr>
                                                <tr style="border-bottom:1px solid #cde8f5;">
                                                    <td style="padding:5px 6px;color:#6c757d;">Interest Rate</td>
                                                    <td style="padding:5px 6px;font-weight:700;text-align:right;color:#dc3545;">12% p.a.</td>
                                                </tr>
                                                <tr style="border-bottom:1px solid #cde8f5;">
                                                    <td style="padding:5px 6px;color:#6c757d;">Interest Amount</td>
                                                    <td style="padding:5px 6px;font-weight:700;text-align:right;color:#dc3545;" id="emi_plan_interest">—</td>
                                                </tr>
                                                <tr style="border-bottom:1px solid #cde8f5;">
                                                    <td style="padding:5px 6px;color:#6c757d;">Monthly EMI</td>
                                                    <td style="padding:5px 6px;font-weight:800;text-align:right;color:#0d9ac0;font-size:0.85rem;" id="emi_plan_monthly">—</td>
                                                </tr>
                                                <tr style="border-bottom:1px solid #cde8f5;">
                                                    <td style="padding:5px 6px;color:#6c757d;">Admin Fee</td>
                                                    <td style="padding:5px 6px;font-weight:700;text-align:right;color:#d97706;" id="emi_plan_procfee">—</td>
                                                </tr>
                                                <tr>
                                                    <td style="padding:5px 6px;color:#6c757d;">Fee Basis</td>
                                                    <td style="padding:5px 6px;font-weight:600;text-align:right;color:#6c757d;" id="emi_plan_feebasis">—</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <div class="blink-warning mt-2"><i class="fas fa-exclamation-triangle me-1"></i>EMI default = forfeiture of paid amount</div>
                                    </div>

                                    <!-- 90-day plan info -->
                                    <div id="plan90-box" class="plan-info-box d-none" style="background:#f3f0ff;border:1px solid #d4c8ff;">
                                        <div class="pi-title" style="color:#6f42c1;"><i class="fas fa-calendar-check me-1"></i>90-Day Payment Schedule</div>
                                        <div class="pi-cols">
                                            <div class="pi-col">
                                                <div class="pi-label">Now</div>
                                                <div class="pi-val" style="color:#6f42c1;">₹99,000</div>
                                            </div>
                                            <div class="pi-col">
                                                <div class="pi-label">Day 45</div>
                                                <div class="pi-val text-success" id="p90_inst2">—</div>
                                            </div>
                                            <div class="pi-col">
                                                <div class="pi-label">Day 90</div>
                                                <div class="pi-val text-success" id="p90_inst3">—</div>
                                            </div>
                                        </div>
                                        <div class="blink-warning"><i class="fas fa-exclamation-triangle me-1"></i>Missed instalments attract a penalty</div>
                                    </div>

                                    <!-- Part Payment plan info -->
                                    <div id="plan-part-box" class="plan-info-box d-none" style="background:#fff8e1;border:1px solid #ffe082;">
                                        <div class="pi-title" style="color:#d97706;"><i class="fas fa-hand-holding-usd me-1"></i>Part Payment Plan</div>
                                        <div class="row g-1 text-center" style="font-size:0.75rem;">
                                            <div class="col-4">
                                                <div style="background:rgba(255,255,255,.8);border-radius:6px;padding:6px 4px;">
                                                    <div class="pi-label">Pay Now</div>
                                                    <div class="pi-val" style="color:#d97706;">₹11,000</div>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div style="background:rgba(255,255,255,.8);border-radius:6px;padding:6px 4px;">
                                                    <div class="pi-label">Balance</div>
                                                    <div class="pi-val text-success" id="part_balance">—</div>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div style="background:rgba(255,255,255,.8);border-radius:6px;padding:6px 4px;">
                                                    <div class="pi-label">Due By</div>
                                                    <div class="pi-val" style="color:#d97706;" id="part_due_date">—</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div style="font-size:0.7rem;color:#92400e;margin-top:6px;text-align:center;">No interest · No admin fee · Balance due within 30 days</div>
                                        <div class="blink-warning mt-1"><i class="fas fa-exclamation-triangle me-1"></i>Non-payment forfeits the ₹11,000 booking amount</div>
                                    </div>

                                    <!-- Discount codes -->
                                    <div class="discount-wrap">
                                        <div class="section-title">Apply Discount</div>
                                        <div class="discount-input-row roi-field-wrap d-none">
                                            <label id="roi-label" style="color:#6f42c1;">
                                                <i class="fas fa-chart-line me-1"></i><span id="roi-label-text">Discount Code</span>
                                            </label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" id="inp_roi_code" placeholder="Enter Discount Code" autocomplete="off">
                                                <button class="btn text-white btn-sm" type="button" style="background:#6f42c1;" onclick="applyRoi()">Apply</button>
                                            </div>
                                            <div id="roi-feedback" class="feedback-msg"></div>
                                        </div>
                                        <div class="discount-input-row coupon-field-wrap d-none">
                                            <label class="text-success">
                                                <i class="fas fa-tag me-1"></i>Credit Note Code
                                            </label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" id="inp_coupon_code" placeholder="e.g. SAVE10">
                                                <button class="btn btn-outline-success btn-sm" type="button" onclick="applyCoupon()">Apply</button>
                                            </div>
                                            <div id="coupon-feedback" class="feedback-msg"></div>
                                        </div>
                                    </div>

                                </div><!-- /card-body -->
                            </div><!-- /summary-card -->

                        </form>

                    </div><!-- /col-lg-4 payment summary -->

                    <!-- ══════════════════════════════
                         COL 3 — Payment Mode + Upload
                    ══════════════════════════════ -->
                    <div class="col-lg-4" id="payment-mode-col" style="display:none;">

                        <div class="mode-card-outer card">
                            <div class="card-header d-flex align-items-center gap-2">
                                <span style="width:28px;height:28px;border-radius:8px;background:#eef1ff;display:inline-flex;align-items:center;justify-content:center;">
                                    <i class="fas fa-wallet text-primary" style="font-size:0.8rem;"></i>
                                </span>
                                <h5>Payment Mode</h5>
                            </div>
                            <div class="card-body">

                                <!-- Mode tiles -->
                                <div class="row g-2 mb-3 justify-content-center" id="mode-cards-row">
                                    <!-- injected by JS -->
                                </div>

                                <!-- Continue button -->
                                <div id="mode-continue-btn">
                                    <button class="btn-continue" type="button" onclick="goToUpload()">
                                        Continue <i class="fas fa-arrow-right ms-2"></i>
                                    </button>
                                </div>

                                <!-- Transaction details section -->
                                <div id="step-upload" style="display:none;" class="txn-section">
                                    <div class="txn-title"><i class="fas fa-file-invoice me-1"></i>Transaction Details</div>

                                    <!-- Sub-payment method selector (shown for EMI, 90-Day and Part Payment modes) -->
                                    <div id="sub-method-row" class="mb-3" style="display:none;">
                                        <label class="form-label mb-2" style="font-size:0.78rem;font-weight:700;color:#555;">Pay via</label>
                                        <div class="row g-2">
                                            <div class="col-4">
                                                <div class="sub-method-tile selected" data-sub="bank" onclick="selectSubMethod('bank')">
                                                    <i class="fas fa-university"></i>
                                                    <span>Bank</span>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="sub-method-tile" data-sub="upi" onclick="selectSubMethod('upi')">
                                                    <i class="fas fa-qrcode"></i>
                                                    <span>UPI</span>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="sub-method-tile" data-sub="pg" onclick="selectSubMethod('pg')">
                                                    <i class="fas fa-credit-card"></i>
                                                    <span>Pay Online</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Beneficiary: Bank -->
                                    <div id="bene-bank-box" class="bene-box" style="display:none;">
                                        <div class="bene-title"><i class="fas fa-university me-1 text-primary"></i>Pay via Bank Transfer</div>
                                        <div class="bene-row"><span class="bene-label">Name</span><span class="bene-val" style="font-family:inherit;">Grand Sapphire Infratech Pvt Ltd</span></div>
                                        <div class="bene-row"><span class="bene-label">Bank</span><span class="bene-val" style="font-family:inherit;">Kotak Bank · Civil Lines, Sec 15, Gurugram</span></div>
                                        <div class="bene-row"><span class="bene-label">A/C</span><span class="bene-val">1244300011</span><span class="bene-label ms-3">IFSC</span><span class="bene-val">KKBK0000299</span></div>
                                    </div>

                                    <!-- Beneficiary: UPI -->
                                    <div id="bene-upi-box" class="upi-box" style="display:none;">
                                        <div class="bene-title"><i class="fas fa-qrcode me-1 text-success"></i>Pay via UPI</div>
                                        <img src="<?= site_url('assets/images/gsiplpay.png') ?>"
                                             onerror="this.src='https://placehold.co/120x120?text=QR'"
                                             alt="QR" class="img-fluid border p-1 bg-white rounded shadow-sm mb-2"
                                             style="max-width:110px;">
                                        <div class="input-group input-group-sm justify-content-center" style="max-width:200px;margin:4px auto 0;">
                                            <input type="text" class="form-control text-center" value="gsipl1@kotakpay" readonly style="font-size:0.78rem;">
                                            <button class="btn btn-outline-secondary" type="button"
                                                    onclick="navigator.clipboard.writeText('gsipl1@kotakpay')">
                                                <i class="fas fa-copy" style="font-size:0.75rem;"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- ══════════════════════════════
                                         Payment Gateway Section (NEW)
                                    ══════════════════════════════ -->
                                    <div id="bene-pg-box" style="display:none;">
                                        <div class="pg-box">
                                            <div class="pg-logo">
                                                <i class="mdi mdi-shield-half-full"></i>
                                            </div>
                                            <div class="pg-title">Secure Online Payment</div>
                                            <div class="pg-subtitle">Pay instantly using Cards, UPI, Net Banking &amp; Wallets</div>
                                            <div class="pg-methods">
                                                <span class="pg-method-badge"><i class="fas fa-credit-card me-1"></i>Cards</span>
                                                <span class="pg-method-badge"><i class="fas fa-mobile-alt me-1"></i>UPI</span>
                                                <span class="pg-method-badge"><i class="fas fa-university me-1"></i>Net Banking</span>
                                                <span class="pg-method-badge"><i class="fas fa-wallet me-1"></i>Wallets</span>
                                            </div>
                                            <button class="btn-pay-gateway" type="button" id="btn-pay-gateway" onclick="initiateGatewayPayment()">
                                                <i class="fas fa-lock me-2"></i>Pay Now <span id="pg-amount-display"></span>
                                            </button>
                                            <div class="pg-secure-note">
                                                <i class="fas fa-lock"></i>256-bit SSL encrypted · Powered by PhiCommerce
                                            </div>
                                        </div>

                                        <!-- T&C for gateway -->
                                        <div class="mb-2">
                                            <div class="tc-box">Online payments are processed securely by PhiCommerce. TDS of 1% is deducted as per regulations. Transaction ID will be captured automatically upon successful payment. All payments are subject to bank processing times.</div>
                                            <a href="#" class="text-primary small fw-semibold mt-1 d-inline-block"
                                               data-bs-toggle="modal" data-bs-target="#termsModal">
                                                View Full Terms &amp; Conditions
                                            </a>
                                        </div>
                                        <div class="form-check terms-check-wrap mb-3">
                                            <input class="form-check-input" type="checkbox" id="terms-check-pg">
                                            <label class="form-check-label" for="terms-check-pg">I accept the Terms &amp; Conditions.</label>
                                        </div>
                                    </div>
                                    <!-- /Payment Gateway Section -->

                                    <!-- Transaction ID (hidden for gateway mode — auto-filled) -->
                                    <div class="mb-2" id="transid-wrap">
                                        <label class="form-label" id="transid-label">Transaction / Reference ID</label>
                                        <input type="text" class="form-control form-control-sm" id="inp_transid" placeholder="e.g. IMPS123456789">
                                        <div class="form-text" id="transid-hint"></div>
                                    </div>

                                    <!-- Receipt upload (hidden for gateway mode — auto-handled) -->
                                    <div class="mb-2" id="receipt-wrap">
                                        <label class="form-label">Upload Receipt / Screenshot</label>
                                        <input type="file" class="form-control form-control-sm" id="inp_receipt" accept="image/*,.pdf">
                                        <div class="form-text">JPG, PNG, PDF · Max 5 MB</div>
                                    </div>

                                    <!-- T&C (for non-gateway modes) -->
                                    <div class="mb-2" id="tc-wrap">
                                        <div class="tc-box" id="tc-text"></div>
                                        <a href="#" class="text-primary small fw-semibold mt-1 d-inline-block"
                                           data-bs-toggle="modal" data-bs-target="#termsModal">
                                            View Full Terms &amp; Conditions
                                        </a>
                                    </div>
                                    <div class="form-check terms-check-wrap mb-3" id="terms-wrap">
                                        <input class="form-check-input" type="checkbox" id="terms-check">
                                        <label class="form-check-label" for="terms-check">I accept the Terms &amp; Conditions.</label>
                                    </div>

                                    <button class="btn-submit" type="button" id="btn-submit-payment" onclick="submitPayment()">
                                        <i class="fas fa-check-circle me-2"></i>Submit Payment
                                    </button>
                                </div><!-- /step-upload -->

                            </div><!-- /card-body -->
                        </div><!-- /mode-card-outer -->

                    </div><!-- /col-lg-4 payment mode -->

                </div><!-- /row -->
                </div><!-- /main-content -->

            </div><!-- /container-fluid -->
        </div><!-- /content -->
        <?= view('layouts/footer.php') ?>
    </div><!-- /content-page -->

</div><!-- /wrapper -->

<!-- Processing overlay -->
<div id="payment-processing-overlay" class="d-none"
     style="position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.65);z-index:9999;backdrop-filter:blur(3px);">
    <div class="text-center text-white">
        <div class="spinner-border text-light mb-3" style="width:4rem;height:4rem;" role="status"></div>
        <h4 class="fw-bold mb-1" id="overlay-title">Processing Your Payment</h4>
        <p class="mb-0 text-white-50" id="overlay-subtitle">Please do not close or refresh this page…</p>
    </div>
</div>

<!-- Terms Modal -->
<div class="modal fade" id="termsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Terms and Conditions</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <ul>
                    <li><p>These Terms and Conditions constitute a binding agreement by and between GRAND SAPPHIRE INFRATECH PRIVATE LIMITED and you and relate to your use of our website and Services.</p></li>
                    <li>To access and use the Services, you agree to provide true, accurate and complete information.</li>
                    <li>Your use of our Services is solely at your own risk and discretion.</li>
                    <li>You agree to pay us the charges associated with availing the Services.</li>
                    <li>You agree not to use the Services for any unlawful or illegal purpose.</li>
                    <li>Upon initiating a transaction you are entering into a legally binding and enforceable contract with us.</li>
                    <li>These Terms shall be governed by and construed in accordance with the laws of India.</li>
                    <li>All disputes shall be subject to the exclusive jurisdiction of the courts in Gurugram City, Haryana.</li>
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<?= view('layouts/offcanvas'); ?>
<script src="<?=site_url("assets/js/vendor.min.js")?>"></script>
<script src="<?=site_url("assets/js/app.js?v=20261026")?>"></script>

<script>
"use strict";

// ── PHP-side constants ────────────────────────────────────────────────────────
const TDS_RATE             = 0.01;
const BROKER_REG_FEE       = 5100;
const USER_TYPE            = '<?= $brokerinvestor ?>';
const HAS_PAID_INITIAL     = <?= $hasPaidInitial ? 'true' : 'false' ?>;
const IS_BROKER            = <?= $isBroker ? 'true' : 'false' ?>;
const IS_FIRST_TIME_BROKER  = <?= ($isBroker && !$hasPaidInitial) ? 'true' : 'false' ?>;
const PARTIAL_PAY_ALLOWED   = <?= $partialPayAllowed ? 'true' : 'false' ?>;

// ── Mutable state ─────────────────────────────────────────────────────────────
let masterGross     = 0;
let masterSoldUnits = 0;
let paymentType     = 'investor'; // 'investor' | 'registration'
let selectedMode    = null;       // 'bank' | 'upi' | 'emi' | '90day' | 'gateway'
let roiDiscount     = 0;
let couponDiscount  = 0;

const PLAN90_INITIAL = 99000;

// EMI helpers — discount reduces the loan (gross - advance), not the advance itself
const emiAdvance  = () => 30000 * masterSoldUnits;
const emiProcFee  = () => {
    // Admin fee: ≤4 units = ₹3,000/unit; ≥5 units = 2% of gross
    if (masterSoldUnits <= 4) return 3000 * masterSoldUnits;
    return Math.round(masterGross * 0.02);
};
const emiNetGross = () => Math.max(0, masterGross - roiDiscount - couponDiscount); // discounted total
const emiLoan     = () => Math.max(0, emiNetGross() - emiAdvance());               // loan = discounted total − advance
const emiMonthly  = () => (emiLoan() * 1.12) / 12;

// ── Tiny DOM helpers ──────────────────────────────────────────────────────────
const gel   = id => document.getElementById(id);
const fmt   = n  => '₹' + n.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
const safeNum = v => parseFloat(String(v).replace(/,/g, '')) || 0;
const setV  = (id, v) => { const e = gel(id); if (e) e.value = v; };
const showEl = id => { const e = gel(id); if (e) e.classList.remove('d-none'); };
const hideEl = id => { const e = gel(id); if (e) e.classList.add('d-none'); };

// ── Load project on ready ─────────────────────────────────────────────────────
jQuery(document).ready(() => loadProject(1));

function loadProject(id) {
    jQuery.ajax({
        url: '<?= site_url("properties/getproject/") ?>' + id,
        type: 'GET', dataType: 'json',
        success(res) {
            jQuery('#page-loader').hide();
            jQuery('#main-content').fadeIn();
            if (!res || res.error) return;

            const avl = parseInt(res.price_available_units);
            if (avl <= 0) {
                document.getElementById('SoldOut').classList.remove('d-none');
                document.getElementById('purchaseUnitsCard')?.classList.add('d-none');
            } else {
                document.getElementById('SoldOut').classList.add('d-none');
                if (!IS_BROKER || (IS_BROKER && HAS_PAID_INITIAL))
                    document.getElementById('purchaseUnitsCard')?.classList.remove('d-none');
            }

            document.getElementById('current_khasra').value         = res.khasra_no || '';
            document.getElementById('unit_cost').value              = res.current_value.toString().replace(/,/g, '');
            const displayEl = document.getElementById('unit_cost_display');
            if (displayEl) displayEl.textContent = safeNum(res.current_value).toLocaleString('en-IN');
            document.getElementById('max_at_current_price').value   = avl;
            document.getElementById('avl_text').textContent         = avl + ' Left';

            const pQty = document.getElementById('proj_units');
            if (pQty) { pQty.setAttribute('max', avl); pQty.value = 1; }
            calculateTotal();
        },
        error() {
            document.getElementById('page-loader').innerHTML =
                '<div class="alert alert-danger">Error: Could not load data. Check routes.</div>';
        }
    });
}

// ── Unit selector calculation ─────────────────────────────────────────────────
function calculateTotal() {
    const pQty  = document.getElementById('proj_units');
    if (!pQty) return;

    let qty     = parseInt(pQty.value) || 1;
    const max   = parseInt(document.getElementById('max_at_current_price').value) || 0;

    if (qty > max) {
        qty = max; pQty.value = max;
        if (window.Swal) Swal.fire({ icon: 'warning', title: 'Limit Reached', text: `Only ${max} units available.` });
    }
    if (qty < 1) { qty = 1; pQty.value = 1; }
}

function changeQty(delta) {
    const pQty = document.getElementById('proj_units');
    if (!pQty) return;
    let qty = parseInt(pQty.value) || 1;
    qty += delta;
    pQty.value = qty;
    calculateTotal();
}

// ── Proceed to payment (entry point) ─────────────────────────────────────────
function goPayment(type) {
    paymentType = type;

    if (type === 'registration') {
        masterGross     = BROKER_REG_FEE;
        masterSoldUnits = 0;
    } else {
        const qty   = parseInt(document.getElementById('proj_units').value) || 1;
        const price = safeNum(document.getElementById('unit_cost').value);
        masterGross     = Math.round(qty * price);
        masterSoldUnits = qty;
    }

    // Reset discounts & inputs
    roiDiscount = couponDiscount = 0;
    document.getElementById('roi-feedback').textContent    = '';
    document.getElementById('coupon-feedback').textContent = '';
    document.getElementById('inp_roi_code').value          = '';
    document.getElementById('inp_roi_code').readOnly       = false;
    document.getElementById('inp_coupon_code').value       = '';
    setV('f_roi_code', ''); setV('f_roi_discount', '0'); setV('f_roi_percent', '0');
    setV('f_is_coupon', '0'); setV('f_coupon_amount', '0');

    // Show/hide discount field visibility
    const showRoi    = true;
    const showCoupon = (type !== 'registration');
    document.querySelectorAll('.roi-field-wrap').forEach(e => e.classList.toggle('d-none', !showRoi));
    document.querySelectorAll('.coupon-field-wrap').forEach(e => e.classList.toggle('d-none', !showCoupon));

    // Populate hidden form base fields
    setV('f_user_id',           '<?= $userId ?>');
    setV('f_sponsor',           '<?= $sponsor ?>');
    setV('f_project_id',        '1');
    setV('f_sold_units',        masterSoldUnits);
    setV('f_amount_billed',     masterGross);
    setV('f_brokerorinvestor',  USER_TYPE);
    setV('f_apinv',             (USER_TYPE === 'Investor' && HAS_PAID_INITIAL) ? '1' : '0');
    setV('f_upgradeToInvestor', (IS_BROKER && HAS_PAID_INITIAL) ? '1' : '0');
    setV('f_is_registration',   type === 'registration' ? '1' : '0');

    refreshSummary();
    lockUnits();

    document.getElementById('payment-panel-col').style.display = 'block';
    document.getElementById('payment-mode-col').style.display  = 'block';
    selectedMode = null;
    buildModeCards();

    document.getElementById('payment-panel-col').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

// Lock quantity input and show the locked summary with confirmed units + amount
function lockUnits() {
    const pQty  = document.getElementById('proj_units');
    const price = safeNum(document.getElementById('unit_cost').value);
    const qty   = parseInt(pQty?.value) || 0;

    if (pQty) pQty.disabled = true;
    document.querySelectorAll('.qty-stepper button').forEach(b => b.disabled = true);

    const gross = Math.round(qty * price);
    document.getElementById('locked_units').textContent  = qty + ' unit' + (qty !== 1 ? 's' : '');
    document.getElementById('locked_amount').textContent = fmt(gross);
    document.getElementById('locked-summary').style.display  = 'block';
    document.getElementById('proceed-btn-wrap').style.display = 'none';
}

// Unlock: re-enable the quantity input and hide both payment panel columns
function unlockUnits() {
    const pQty = document.getElementById('proj_units');
    if (pQty) pQty.disabled = false;
    document.querySelectorAll('.qty-stepper button').forEach(b => b.disabled = false);

    document.getElementById('locked-summary').style.display   = 'none';
    document.getElementById('proceed-btn-wrap').style.display = 'block';

    document.getElementById('payment-panel-col').style.display = 'none';
    document.getElementById('payment-mode-col').style.display  = 'none';

    selectedMode   = null;
    roiDiscount    = 0;
    couponDiscount = 0;
    document.getElementById('paymentForm').dataset.submitted = '';
}

// ── Net amount calculation ────────────────────────────────────────────────────
function calcNet() {
    const isReg = paymentType === 'registration';
    const gross = masterGross;

    const afterRoi    = Math.max(0, gross - roiDiscount);
    const afterCoupon = Math.max(0, afterRoi - couponDiscount);

    let tds = 0;
    if (!IS_FIRST_TIME_BROKER && !isReg) {
        tds = Math.round(afterCoupon * TDS_RATE);
    }

    let net;
    if (selectedMode === 'emi') {
        const advanceTds = IS_FIRST_TIME_BROKER ? 0 : Math.round(emiAdvance() * TDS_RATE);
        net = Math.max(0, emiAdvance() - advanceTds) + emiProcFee();
    } else if (selectedMode === 'part') {
        net = 11000;
        tds = 0;
    } else {
        net = Math.max(0, afterCoupon - tds);
        if (IS_BROKER && HAS_PAID_INITIAL) net = Math.max(0, net - BROKER_REG_FEE);
    }

    return { gross, tds, net };
}

// ── Refresh summary display ───────────────────────────────────────────────────
function refreshSummary() {
    const isReg = paymentType === 'registration';
    const { gross, tds, net } = calcNet();

    (document.getElementById('s_gross')||{}).textContent = fmt(gross);

    const displayTds = (selectedMode === 'emi')
        ? (IS_FIRST_TIME_BROKER ? 0 : Math.round(emiAdvance() * TDS_RATE))
        : tds;
    (document.getElementById('s_tds')||{}).textContent = '− ' + fmt(displayTds);
    (document.getElementById('s_net')||{}).textContent  = fmt(net);

    document.getElementById('s_tds_row').style.display = (IS_FIRST_TIME_BROKER || isReg || selectedMode === 'part') ? 'none' : '';

    const showCredit = IS_BROKER && HAS_PAID_INITIAL && selectedMode !== 'emi';
    document.getElementById('s_broker_credit_row').classList.toggle('d-none', !showCredit);

    if (roiDiscount > 0) {
        showEl('s_roi_row');
        const emiRoiLabel = selectedMode === 'emi' ? ' (on loan)' : '';
        (document.getElementById('s_roi_amt')||{}).textContent = '− ' + fmt(roiDiscount) + emiRoiLabel;
    } else { hideEl('s_roi_row'); }

    if (couponDiscount > 0) {
        showEl('s_coupon_row');
        (document.getElementById('s_coupon_amt')||{}).textContent = '− ' + fmt(couponDiscount);
    } else { hideEl('s_coupon_row'); }

    const showEmiBox = (selectedMode === 'emi');
    document.getElementById('emi-plan-box').classList.toggle('d-none', !showEmiBox);
    if (showEmiBox) {
        const interestAmt = emiLoan() * 0.12;
        const feeBasis    = masterSoldUnits <= 4
            ? `₹3,000 × ${masterSoldUnits} unit(s)`
            : `2% of ₹${(masterGross/100000).toFixed(2)}L`;
        (document.getElementById('emi_plan_gross')   ||{}).textContent = fmt(emiNetGross());
        (document.getElementById('emi_plan_advance') ||{}).textContent = fmt(emiAdvance());
        (document.getElementById('emi_plan_loan')    ||{}).textContent = fmt(emiLoan());
        (document.getElementById('emi_plan_interest')||{}).textContent = fmt(interestAmt);
        (document.getElementById('emi_plan_monthly') ||{}).textContent = fmt(emiMonthly());
        (document.getElementById('emi_plan_procfee') ||{}).textContent = fmt(emiProcFee());
        (document.getElementById('emi_plan_feebasis')||{}).textContent = feeBasis;
    }

    const showPartBox = (selectedMode === 'part');
    document.getElementById('plan-part-box').classList.toggle('d-none', !showPartBox);
    if (showPartBox) {
        const balance = Math.max(0, masterGross - 11000);
        const dueDate = new Date(); dueDate.setDate(dueDate.getDate() + 30);
        const dueFmt  = dueDate.toLocaleDateString('en-IN', { day:'2-digit', month:'short', year:'numeric' });
        (document.getElementById('part_balance') ||{}).textContent = fmt(balance);
        (document.getElementById('part_due_date')||{}).textContent = dueFmt;
    }

    const procFeeRow = document.getElementById('s_emi_procfee_row');
    if (procFeeRow) {
        procFeeRow.classList.toggle('d-none', !showEmiBox);
        if (showEmiBox) {
            (document.getElementById('s_emi_procfee')||{}).textContent = '+ ' + fmt(emiProcFee());
        }
    }

    const show90 = (selectedMode === '90day');
    document.getElementById('plan90-box').classList.toggle('d-none', !show90);
    if (show90) {
        const balance = masterGross - PLAN90_INITIAL;
        const discBal = Math.max(0, balance - roiDiscount);
        (document.getElementById('p90_inst2')||{}).textContent = fmt(discBal / 2);
        (document.getElementById('p90_inst3')||{}).textContent = fmt(discBal / 2);
    }

    setV('f_amount_paid', net);

    // Update gateway Pay Now button amount
    const pgBtn = document.getElementById('pg-amount-display');
    if (pgBtn) pgBtn.textContent = '— ' + fmt(net);
}

// ── Build mode cards ──────────────────────────────────────────────────────────
function buildModeCards() {
    const isReg   = paymentType === 'registration';
    const show90  = !isReg && masterSoldUnits >= 5;
    const showEmi = !isReg && !IS_FIRST_TIME_BROKER;

    const modes = [
        { id: 'bank',    icon: 'fas fa-university',    label: 'Bank Transfer' },
        { id: 'upi',     icon: 'fas fa-qrcode',        label: 'UPI'           },
        { id: 'gateway', icon: 'fas fa-credit-card',   label: 'Pay Online'    },  // ← NEW
    ];
    if (showEmi) modes.push({ id: 'emi',    icon: 'fas fa-building',       label: 'Company EMI'   });
    if (show90)  modes.push({ id: '90day',  icon: 'fas fa-calendar-check', label: '90 Days Plan'  });
    if (!isReg && PARTIAL_PAY_ALLOWED) modes.push({ id: 'part', icon: 'fas fa-hand-holding-usd', label: 'Part Payment' });

    const colMap = { 2: 'col-6', 3: 'col-4', 4: 'col-4', 5: 'col-4', 6: 'col-4' };
    const col = colMap[modes.length] || 'col-4';
    document.getElementById('mode-cards-row').innerHTML = modes.map(m => `
        <div class="${col}">
            <div class="mode-tile${selectedMode === m.id ? ' selected' : ''}"
                 onclick="selectMode('${m.id}')" data-mode="${m.id}">
                <i class="${m.icon}"></i>
                <span>${m.label}</span>
            </div>
        </div>`).join('');

    if (!selectedMode) selectMode(modes[0].id);
    goToUpload();
}

function selectMode(mode) {
    selectedMode = mode;

    document.querySelectorAll('.mode-tile').forEach(c =>
        c.classList.toggle('selected', c.dataset.mode === mode)
    );

    refreshSummary();
    renderTxnContent(mode);

    document.getElementById('step-upload').style.display        = 'block';
    document.getElementById('mode-continue-btn').style.display  = 'none';
}

// ── Render transaction details for the selected mode ─────────────────────────
function renderTxnContent(mode) {
    // Reset inputs
    document.getElementById('inp_transid').value    = '';
    document.getElementById('inp_transid').readOnly = false;
    document.getElementById('inp_receipt').value    = '';
    document.getElementById('inp_receipt').disabled = false;
    document.getElementById('terms-check').checked  = false;
    if (document.getElementById('terms-check-pg'))
        document.getElementById('terms-check-pg').checked = false;
    const receiptHint = document.getElementById('inp_receipt').nextElementSibling;
    if (receiptHint && receiptHint.classList.contains('form-text'))
        receiptHint.textContent = 'JPG, PNG, PDF · Max 5 MB';

    // Hide all bene boxes first
    ['bene-bank-box', 'bene-upi-box', 'bene-pg-box'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.style.display = 'none';
    });

    // Persist net payable
    let displayNet = calcNet().net;
    if (mode === '90day') {
        const tds90 = IS_FIRST_TIME_BROKER ? 0 : Math.round(PLAN90_INITIAL * TDS_RATE);
        displayNet  = PLAN90_INITIAL - tds90;
    }
    if (mode === 'part')    displayNet = 11000;
    setV('f_amount_paid', displayNet);

    // ── Gateway mode: special UI ──────────────────────────────────────────────
    if (mode === 'gateway') {
        document.getElementById('bene-pg-box').style.display  = 'block';
        document.getElementById('transid-wrap').style.display = 'none';
        document.getElementById('receipt-wrap').style.display = 'none';
        document.getElementById('tc-wrap').style.display      = 'none';
        document.getElementById('terms-wrap').style.display   = 'none';
        document.getElementById('btn-submit-payment').style.display = 'none';
        document.getElementById('sub-method-row').style.display = 'none';
        // Update Pay Now button amount
        const pgBtn = document.getElementById('pg-amount-display');
        if (pgBtn) pgBtn.textContent = '— ' + fmt(displayNet);
        setV('f_payment_method', 'Payment Gateway');
        setV('f_notes', 'Payment via Payment Gateway (PhiCommerce)');
        return;
    }

    // ── For all other modes: restore standard UI ──────────────────────────────
    document.getElementById('transid-wrap').style.display = 'block';
    document.getElementById('receipt-wrap').style.display = 'block';
    document.getElementById('tc-wrap').style.display      = 'block';
    document.getElementById('terms-wrap').style.display   = 'block';
    document.getElementById('btn-submit-payment').style.display = 'block';

    const needsSubMethod = (mode === 'emi' || mode === '90day' || mode === 'part');
    document.getElementById('sub-method-row').style.display = needsSubMethod ? 'block' : 'none';

    if (needsSubMethod) {
        selectSubMethod('bank', mode);
    } else {
        const beneId = mode === 'bank' ? 'bene-bank-box' : mode === 'upi' ? 'bene-upi-box' : null;
        if (beneId) { const el = document.getElementById(beneId); if (el) el.style.display = 'block'; }

        const transidLabels = {
            bank: { label: 'Bank Transaction ID',  hint: 'Enter your IMPS / NEFT / RTGS reference number' },
            upi:  { label: 'UPI Transaction ID',   hint: 'Enter the 12-digit UPI transaction reference'   },
        };
        const tcTexts = {
            bank: 'All bank transfers are subject to realization. TDS of 1% is deducted as per regulations. Transaction Reference ID is mandatory.',
            upi:  'UPI payments are instant and non-reversible. TDS is deducted at source. Transaction ID matching is required.',
        };
        document.getElementById('transid-label').textContent = transidLabels[mode].label;
        document.getElementById('transid-hint').textContent  = transidLabels[mode].hint;
        document.getElementById('tc-text').textContent       = tcTexts[mode];

        if (couponDiscount < masterGross) {
            setV('f_payment_method', mode === 'bank' ? 'Bank Transfer' : 'UPI');
            setV('f_notes',          mode === 'bank' ? 'Payment via Bank Transfer' : 'Payment via UPI');
        }
    }
}

// ── Sub-payment method selector (Bank / UPI / Pay Online within EMI, 90-Day, Part) ──
function selectSubMethod(sub, mode) {
    const m = mode || selectedMode;

    // Highlight selected tile
    document.querySelectorAll('.sub-method-tile').forEach(t =>
        t.classList.toggle('selected', t.dataset.sub === sub)
    );

    // Hide all bene boxes
    ['bene-bank-box', 'bene-upi-box', 'bene-pg-box'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.style.display = 'none';
    });

    // ── Pay Online sub-method ─────────────────────────────────────────────────
    if (sub === 'pg') {
        // Show gateway box
        document.getElementById('bene-pg-box').style.display = 'block';

        // Hide manual-entry fields — gateway handles everything
        document.getElementById('transid-wrap').style.display = 'none';
        document.getElementById('receipt-wrap').style.display = 'none';
        document.getElementById('tc-wrap').style.display      = 'none';
        document.getElementById('terms-wrap').style.display   = 'none';
        document.getElementById('btn-submit-payment').style.display = 'none';

        // The amount due for this mode (down payment / holding amount)
        const amountDue = (m === 'emi')  ? calcNet().net   // advance − TDS + proc fee
                        : (m === 'part') ? 11000
                        : (() => { const t90 = IS_FIRST_TIME_BROKER ? 0 : Math.round(99000 * TDS_RATE); return 99000 - t90; })();

        setV('f_amount_paid', amountDue);
        setV('f_payment_method', 'Payment Gateway');
        setV('f_notes', 'Payment via Payment Gateway (PhiCommerce) — ' +
            (m === 'emi' ? 'Company EMI down payment' : m === 'part' ? 'Part Payment holding amount' : '90 Days Plan initial payment'));

        // Update the Pay Now button label
        const pgBtn = document.getElementById('pg-amount-display');
        if (pgBtn) pgBtn.textContent = '— ' + fmt(amountDue);

        // Reset gateway T&C checkbox
        const pgTerms = document.getElementById('terms-check-pg');
        if (pgTerms) pgTerms.checked = false;

        return;  // nothing more to do for pg sub-method
    }

    // ── Bank / UPI sub-methods ────────────────────────────────────────────────

    // Restore manual-entry fields (may have been hidden if switching away from pg)
    document.getElementById('transid-wrap').style.display = 'block';
    document.getElementById('receipt-wrap').style.display = 'block';
    document.getElementById('tc-wrap').style.display      = 'block';
    document.getElementById('terms-wrap').style.display   = 'block';
    document.getElementById('btn-submit-payment').style.display = 'block';

    // Show the correct bene box
    const beneMap = { bank: 'bene-bank-box', upi: 'bene-upi-box' };
    const targetEl = document.getElementById(beneMap[sub]);
    if (targetEl) targetEl.style.display = 'block';

    // Transaction ID label & hint
    const labelMap = {
        bank: { label: 'Bank Transaction ID',  hint: 'Enter your IMPS / NEFT / RTGS reference number' },
        upi:  { label: 'UPI Transaction ID',   hint: 'Enter the 12-digit UPI transaction reference'   },
    };
    document.getElementById('transid-label').textContent = labelMap[sub].label;
    document.getElementById('transid-hint').textContent  = labelMap[sub].hint;

    // T&C text
    const baseTC = m === 'emi'
        ? 'Failure to pay EMI by due date will attract a penalty of 2%. TDS is applied on the gross property value. Down payment is non-refundable.'
        : m === 'part'
        ? 'Paying ₹11,000 holds your unit for 30 days. The balance must be paid within 30 days or the booking amount is forfeited. No interest or admin fee applies.'
        : 'Initial payment of ₹99,000 is due immediately. 50% of the remaining balance is due within 45 days. Final 50% is due within 90 days. TDS is deducted on the initial payment.';
    const extraTC = {
        bank: ' All bank transfers are subject to realization. Transaction Reference ID is mandatory.',
        upi:  ' UPI payments are instant and non-reversible. Transaction ID matching is required.',
    };
    document.getElementById('tc-text').textContent = baseTC + (extraTC[sub] || '');

    // Hidden form fields
    const cartValNow = (m === 'emi') ? emiAdvance() : m === 'part' ? 11000 : masterGross;
    if (couponDiscount < cartValNow) {
        const methodName = {
            bank: m === 'emi' ? 'EMI'          : 'Bank Transfer',
            upi:  m === 'emi' ? 'EMI'          : 'UPI',
        };
        const notesMap = {
            bank: m === 'emi'  ? 'Company EMI downpayment via Bank Transfer'   :
                  m === 'part' ? 'Part Payment holding amount via Bank Transfer' :
                                 '90 Days Plan initial payment via Bank Transfer',
            upi:  m === 'emi'  ? 'Company EMI downpayment via UPI'             :
                  m === 'part' ? 'Part Payment holding amount via UPI'          :
                                 '90 Days Plan initial payment via UPI',
        };
        const partMethod = { bank: 'Bank Transfer', upi: 'UPI' };
        setV('f_payment_method', m === 'part' ? (partMethod[sub] || 'Bank Transfer') : (methodName[sub] || 'Bank Transfer'));
        setV('f_notes',          notesMap[sub] || '');
    }

    // Reset manual input fields
    document.getElementById('inp_transid').value    = '';
    document.getElementById('inp_transid').readOnly = false;
    document.getElementById('inp_receipt').value    = '';
    document.getElementById('inp_receipt').disabled = false;
    document.getElementById('terms-check').checked  = false;
    const hint = document.getElementById('inp_receipt').nextElementSibling;
    if (hint && hint.classList.contains('form-text'))
        hint.textContent = 'JPG, PNG, PDF · Max 5 MB';
}

// ── Continue button / auto-show ───────────────────────────────────────────────
function goToUpload() {
    if (!selectedMode) { alert('Please select a payment mode to continue.'); return; }
    renderTxnContent(selectedMode);
    document.getElementById('step-upload').style.display       = 'block';
    document.getElementById('mode-continue-btn').style.display = 'none';
    document.getElementById('step-upload').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

// ════════════════════════════════════════════════════════════════════════
//  PAYMENT GATEWAY — PhiCommerce Integration (NEW)
// ════════════════════════════════════════════════════════════════════════

async function initiateGatewayPayment() {
    // Validate T&C checkbox
    const termsEl = document.getElementById('terms-check-pg');
    if (!termsEl || !termsEl.checked) {
        alert('Please accept the Terms & Conditions before proceeding.');
        return;
    }

    // Show loading overlay
    const overlay = document.getElementById('payment-processing-overlay');
    overlay.classList.remove('d-none');
    overlay.classList.add('show');
    document.getElementById('overlay-title').textContent    = 'Initiating Secure Payment…';
    document.getElementById('overlay-subtitle').textContent = 'Please wait while we connect to the payment gateway.';

    const { net } = calcNet();
    const csrf    = document.querySelector('input[name^="csrf_"]');
    const fd      = new FormData();

    fd.append('amount',         Math.round(net).toString());
    fd.append('sold_units',     masterSoldUnits);
    fd.append('project_id',     '1');
    fd.append('is_registration',paymentType === 'registration' ? '1' : '0');
    fd.append('roi_code',       document.getElementById('f_roi_code').value);
    fd.append('roi_discount',   document.getElementById('f_roi_discount').value);
    fd.append('coupon_amount',  document.getElementById('f_coupon_amount').value);
    fd.append('brokerorinvestor', USER_TYPE);
    fd.append('upgradeToInvestor', document.getElementById('f_upgradeToInvestor').value);
    fd.append('apinv',          document.getElementById('f_apinv').value);
    if (csrf) fd.append(csrf.name, csrf.value);

    try {
        const r      = await fetch('<?= site_url('payments/initiate-gateway') ?>', {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body: fd
        });
        const result = await r.json();

        // Refresh CSRF
        if (result.csrf) {
            const el = document.querySelector(`input[name="${result.csrf.csrf_token_name}"]`);
            if (el) el.value = result.csrf.csrf_hash;
        }

        if (result.success && result.redirect_url) {
            document.getElementById('overlay-title').textContent    = 'Redirecting to Payment Page…';
            document.getElementById('overlay-subtitle').textContent = 'You will be redirected to our secure payment partner shortly.';
            // Redirect to PhiCommerce payment page
            window.location.href = result.redirect_url;
        } else {
            overlay.classList.remove('show');
            overlay.classList.add('d-none');
            const msg = result.message || 'Could not initiate payment. Please try again.';
            if (window.Swal) {
                Swal.fire({ icon: 'error', title: 'Payment Error', text: msg });
            } else {
                alert('Error: ' + msg);
            }
        }
    } catch (e) {
        overlay.classList.remove('show');
        overlay.classList.add('d-none');
        alert('Network error. Please check your connection and try again.');
    }
}

// ── Discount Code ─────────────────────────────────────────────────────────────
async function applyRoi() {
    const code       = document.getElementById('inp_roi_code').value.trim().toUpperCase();
    const feedbackEl = document.getElementById('roi-feedback');
    feedbackEl.className = 'feedback-msg';
    feedbackEl.textContent = 'Validating…';

    if (!code) { feedbackEl.textContent = 'Please enter a Discount Code.'; feedbackEl.classList.add('text-err'); return; }

    const csrf = document.querySelector('input[name^="csrf_"]');
    const fd   = new FormData();
    fd.append('roi_code',   code);
    fd.append('cart_value', masterGross);
    fd.append('sold_units',      masterSoldUnits);
    fd.append('is_registration', paymentType === 'registration' ? '1' : '0');
    if (csrf) fd.append(csrf.name, csrf.value);

    try {
        const r      = await fetch('<?= site_url('payments/applyroi') ?>', {
            method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest' }, body: fd
        });
        const result = await r.json();
        refreshCsrf(result);

        if (result.success) {
            const pct     = safeNum(result.roi_percent);
            roiDiscount   = masterGross * (pct / 100);
            setV('f_roi_code',    code);
            setV('f_roi_discount', roiDiscount.toFixed(2));
            setV('f_roi_percent',  pct);
            document.getElementById('inp_roi_code').readOnly = true;
            document.getElementById('s_roi_pct').textContent = pct;
            feedbackEl.textContent = `✓ Applied! ${pct}% Discount = ${fmt(roiDiscount)}`;
            feedbackEl.classList.add('text-ok', 'fw-bold');
        } else {
            roiDiscount = 0;
            setV('f_roi_code', ''); setV('f_roi_discount', '0'); setV('f_roi_percent', '0');
            feedbackEl.textContent = (result.message || 'Invalid Discount Code.').replace(/\*\*/g, '');
            feedbackEl.classList.add('text-err');
        }
        refreshSummary();
    } catch {
        feedbackEl.textContent = 'Could not validate. Please try again.';
        feedbackEl.classList.add('text-err');
    }
}

// ── Credit Note ───────────────────────────────────────────────────────────────
async function applyCoupon() {
    const code       = document.getElementById('inp_coupon_code').value.trim().toUpperCase();
    const feedbackEl = document.getElementById('coupon-feedback');
    const cartVal    = (selectedMode === 'emi') ? emiAdvance() : masterGross;
    feedbackEl.className   = 'feedback-msg';
    feedbackEl.textContent = 'Validating…';

    if (!code) { feedbackEl.textContent = 'Please enter a Credit Note Code.'; feedbackEl.classList.add('text-err'); return; }

    const csrf = document.querySelector('input[name^="csrf_"]');
    const fd   = new FormData();
    fd.append('coupon_code', code);
    fd.append('cart_value',  cartVal);
    if (csrf) fd.append(csrf.name, csrf.value);

    try {
        const r      = await fetch('<?= site_url('payments/applydisc') ?>', {
            method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest' }, body: fd
        });
        const result = await r.json();
        refreshCsrf(result);

        if (result.success) {
            couponDiscount = safeNum(result.discount_amount);
            setV('f_is_coupon',     '1');
            setV('f_coupon_amount',  couponDiscount.toFixed(2));
            feedbackEl.textContent = `✓ Applied! ${fmt(couponDiscount)} credited.`;
            feedbackEl.classList.add('text-ok', 'fw-bold');

            if (couponDiscount >= cartVal) {
                document.getElementById('inp_transid').value    = code;
                document.getElementById('inp_transid').readOnly = true;
                setV('f_transid',        code);
                setV('f_payment_method', 'CouponCode');
                setV('f_notes',          'Full payment via Credit Note: ' + code);
            }

            try {
                const file = await makeCouponFile(code);
                const dt   = new DataTransfer(); dt.items.add(file);
                document.getElementById('f_payment_pic').files = dt.files;
                document.getElementById('inp_receipt').files   = dt.files;
                document.getElementById('inp_receipt').disabled = true;
                const hint = document.getElementById('inp_receipt').nextElementSibling;
                if (hint) hint.innerHTML =
                    '<span class="text-success fw-bold"><i class="fas fa-check-circle me-1"></i>Credit Note receipt attached.</span>';
            } catch(e) { console.error(e); }
        } else {
            couponDiscount = 0;
            setV('f_is_coupon', '0'); setV('f_coupon_amount', '0');
            feedbackEl.textContent = (result.message || 'Invalid code.').replace(/\*\*/g, '');
            feedbackEl.classList.add('text-err');
        }
        refreshSummary();
    } catch {
        feedbackEl.textContent = 'Could not validate. Please try again.';
        feedbackEl.classList.add('text-err');
    }
}

// ── Final Submit (Bank / UPI / EMI / 90-Day / Part) ──────────────────────────
function submitPayment() {
    const termsEl   = document.getElementById('terms-check');
    const transidEl = document.getElementById('inp_transid');
    const receiptEl = document.getElementById('inp_receipt');

    if (!termsEl.checked) { alert('Please accept the Terms & Conditions.'); return; }
    if (!transidEl.value.trim()) { alert('Please enter the Transaction / Reference ID.'); transidEl.focus(); return; }

    setV('f_transid', transidEl.value.trim());

    if (!receiptEl.disabled && receiptEl.files && receiptEl.files.length > 0) {
        const dt = new DataTransfer(); dt.items.add(receiptEl.files[0]);
        document.getElementById('f_payment_pic').files = dt.files;
    }

    const picEl = document.getElementById('f_payment_pic');
    if (!picEl.files || picEl.files.length === 0) {
        alert('Please upload your receipt / screenshot before submitting.');
        receiptEl.style.border = '2px solid red';
        return;
    }
    if (picEl.files[0].size > 5 * 1024 * 1024) { alert('File is too large! Maximum 5 MB allowed.'); return; }

    const total = roiDiscount + couponDiscount;
    setV('f_is_coupon',    total > 0 ? '1' : '0');
    setV('f_coupon_amount', total > 0 ? total.toFixed(2) : '0');

    const form = document.getElementById('paymentForm');
    if (form.dataset.submitted === 'true') return;
    form.dataset.submitted = 'true';

    document.getElementById('overlay-title').textContent    = 'Processing Your Payment';
    document.getElementById('overlay-subtitle').textContent = 'Please do not close or refresh this page…';
    document.getElementById('payment-processing-overlay').classList.remove('d-none');
    document.getElementById('payment-processing-overlay').classList.add('show');
    form.submit();
}

// ── Utilities ─────────────────────────────────────────────────────────────────
function refreshCsrf(result) {
    if (!result?.csrf) return;
    const el = document.querySelector(`input[name="${result.csrf.csrf_token_name}"]`);
    if (el) el.value = result.csrf.csrf_hash;
}

function makeCouponFile(code) {
    const c = document.createElement('canvas');
    c.width = 500; c.height = 120;
    const ctx = c.getContext('2d');
    ctx.fillStyle = '#e9ecef'; ctx.fillRect(0, 0, 500, 120);
    ctx.strokeStyle = '#198754'; ctx.lineWidth = 5; ctx.strokeRect(0, 0, 500, 120);
    ctx.font = 'bold 26px Arial'; ctx.fillStyle = '#198754';
    ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
    ctx.fillText(`COUPON APPLIED: ${code}`, 250, 55);
    ctx.font = '13px Arial'; ctx.fillStyle = '#6c757d';
    ctx.fillText(`Date: ${new Date().toLocaleDateString()}`, 250, 92);
    return new Promise(res => c.toBlob(b => res(new File([b], `coupon_${code}.png`, { type: 'image/png' }))));
}
</script>
</body>
</html>