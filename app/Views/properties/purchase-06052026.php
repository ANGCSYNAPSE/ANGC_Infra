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
           Plan tabs (NEW) — inside payment summary card
        ───────────────────────────────────────── */
        .plan-tabs {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
            margin-bottom: 16px;
        }
        .plan-tab {
            border: 2px solid #e8ecf0;
            border-radius: 10px;
            padding: 10px 8px;
            text-align: center;
            cursor: pointer;
            transition: all .18s ease;
            background: #fff;
            position: relative;
        }
        .plan-tab:hover {
            border-color: #304FFE;
            background: #f5f7ff;
            transform: translateY(-1px);
        }
        .plan-tab.active {
            border-color: #304FFE;
            background: linear-gradient(135deg, #eef1ff, #f5f7ff);
            box-shadow: 0 2px 8px rgba(48,79,254,.12);
        }
        .plan-tab i {
            font-size: 1.1rem;
            display: block;
            margin-bottom: 4px;
            color: #aab;
            transition: color .18s;
        }
        .plan-tab.active i { color: #304FFE; }
        .plan-tab .plan-tab-title {
            font-size: 0.74rem;
            font-weight: 700;
            color: #444;
            line-height: 1.2;
            display: block;
        }
        .plan-tab.active .plan-tab-title { color: #304FFE; }
        .plan-tab .plan-tab-sub {
            font-size: 0.62rem;
            color: #888;
            display: block;
            margin-top: 2px;
            line-height: 1.1;
        }
        .plan-tab.disabled {
            opacity: 0.45;
            cursor: not-allowed;
            background: #fafafa;
        }
        .plan-tab.disabled:hover {
            border-color: #e8ecf0;
            background: #fafafa;
            transform: none;
        }
        .plan-tab .plan-tab-badge {
            position: absolute;
            top: -6px;
            right: -4px;
            background: #198754;
            color: #fff;
            font-size: 0.58rem;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 10px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        /* Plan content panels */
        .plan-panel { display: none; }
        .plan-panel.active { display: block; }

        /* Plan terms / highlights box */
        .plan-terms-box {
            background: #f8f9ff;
            border: 1px solid #e0e7ff;
            border-radius: 10px;
            padding: 10px 12px;
            margin-top: 10px;
            font-size: 0.75rem;
            line-height: 1.5;
            color: #4a5568;
        }
        .plan-terms-box strong { color: #1a1a2e; }
        .plan-terms-box ul { margin: 6px 0 0 0; padding-left: 18px; }
        .plan-terms-box ul li { margin-bottom: 3px; }

        /* Plan KPI row */
        .plan-kpi-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 6px;
            margin: 10px 0;
        }
        .plan-kpi {
            background: rgba(255,255,255,.85);
            border-radius: 8px;
            padding: 8px 6px;
            text-align: center;
            border: 1px solid rgba(255,255,255,.5);
        }
        .plan-kpi .plan-kpi-label {
            font-size: 0.62rem;
            color: #888;
            margin-bottom: 2px;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }
        .plan-kpi .plan-kpi-val {
            font-weight: 700;
            font-size: 0.85rem;
            color: #1a1a2e;
        }

        /* Proceed-to-Payment button (Card 2) */
        .btn-proceed-payment {
            background: linear-gradient(135deg, #304FFE, #5574ff);
            color: #fff; border: none; border-radius: 10px;
            padding: 12px; font-size: 0.92rem; font-weight: 700;
            width: 100%; transition: opacity .2s; letter-spacing: 0.02em;
            margin-top: 14px;
        }
        .btn-proceed-payment:hover { opacity: .88; color: #fff; }
        .btn-proceed-payment:active { opacity: .75; }
        .btn-proceed-payment:disabled { opacity: .5; cursor: not-allowed; }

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
           Pay-mode panels (Online / Bank / UPI)
        ───────────────────────────────────────── */
        .pay-mode-panel { animation: fadeInPanel .25s ease-out; }
        @keyframes fadeInPanel {
            from { opacity: 0; transform: translateY(4px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .pay-mode-panel .form-label { font-size: 0.78rem; font-weight: 600; color: #495057; margin-bottom: 4px; }
        .pay-mode-panel .form-text  { font-size: 0.7rem; color: #6c757d; margin-top: 2px; }
        .manual-receipt:focus { border-color: #304FFE; box-shadow: 0 0 0 3px rgba(48,79,254,0.15); }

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
                                    <input type="number" id="proj_units" min="1" max="10" value="10" oninput="calculateTotal();">
                                    <input type="hidden" id="max_at_current_price">
                                    <input type="hidden" id="max_total_left">
                                    <button type="button" onclick="changeQty(1)">+</button>
                                </div>
                                <div><span class="avl-badge"><i class="fas fa-info-circle me-1"></i><span id="avl_text"></span></span></div>

                                <!-- Tier-crossing notice — appears when the chosen qty pushes past the current-price step -->
                                <div id="step-crossing-notice" class="mt-2 d-none" style="display:none;background:#fff7ed;border:1px solid #fed7aa;border-radius:8px;padding:8px 10px;font-size:0.74rem;color:#9a3412;line-height:1.4;">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Your order of <strong id="step-crossing-qty">—</strong> units extends past the current price step. <strong>All units in this order will be charged at the new (higher) tier price.</strong>
                                </div>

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
                                        <i class="fas fa-list-check text-primary" style="font-size:0.8rem;"></i>
                                    </span>
                                    <h5>Select Payment Plan</h5>
                                </div>
                                <div class="card-body">

                                    <!-- ═══════════════════════════════════
                                         Plan Tabs (NEW)
                                    ═══════════════════════════════════ -->
                                    <div class="plan-tabs" id="plan-tabs-row">
                                        <div class="plan-tab active" data-plan="full" onclick="selectPlan('full')">
                                            <span class="plan-tab-badge">Best</span>
                                            <i class="fas fa-money-bill-wave"></i>
                                            <span class="plan-tab-title">Full Payment</span>
                                            <span class="plan-tab-sub">Pay 100% now</span>
                                        </div>
                                        <div class="plan-tab" data-plan="emi" onclick="selectPlan('emi')" id="plan-tab-emi">
                                            <i class="fas fa-building"></i>
                                            <span class="plan-tab-title">Company EMI</span>
                                            <span class="plan-tab-sub">12 EMIs · 12% p.a.</span>
                                        </div>
                                        <div class="plan-tab" data-plan="90day" onclick="selectPlan('90day')" id="plan-tab-90day">
                                            <i class="fas fa-calendar-check"></i>
                                            <span class="plan-tab-title">90 Days Plan</span>
                                            <span class="plan-tab-sub">3 instalments · No interest</span>
                                        </div>
                                        <div class="plan-tab" data-plan="part" onclick="selectPlan('part')" id="plan-tab-part">
                                            <i class="fas fa-hand-holding-usd"></i>
                                            <span class="plan-tab-title">Part Payment</span>
                                            <span class="plan-tab-sub">₹11,000 booking</span>
                                        </div>
                                    </div>

                                    <!-- Common: Gross display row (always visible) -->
                                    <div class="sum-row">
                                        <span class="sum-label">Gross Amount</span>
                                        <span class="sum-val" id="s_gross">—</span>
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
                                    <div class="sum-row" id="s_tds_row">
                                        <span class="sum-label">
                                            TDS (1%)
                                            <small><a href="javascript:void(0);" class="text-primary">How to submit?</a></small>
                                        </span>
                                        <span class="sum-val text-danger" id="s_tds">—</span>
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
                                        <span class="label" id="s_net_label">Net Payable</span>
                                        <span class="val" id="s_net">—</span>
                                    </div>
                                    <div class="text-muted text-center" style="font-size:0.7rem;margin-top:6px;" id="s_net_sub"></div>

                                    <!-- ═══════════════════════════════════
                                         Plan Detail Panels
                                    ═══════════════════════════════════ -->

                                    <!-- FULL PAYMENT PANEL -->
                                    <div class="plan-panel active" id="panel-full">
                                        <div class="plan-terms-box" style="background:#e8fdf5;border-color:#b6e8d5;">
                                            <strong style="color:#0d7a5f;"><i class="fas fa-check-circle me-1"></i>Full Payment Plan</strong>
                                            <ul>
                                                <li>Pay <strong>100% of unit value upfront</strong>.</li>
                                                <li>TDS @ 1% deducted at source on the gross amount.</li>
                                                <li>Eligible for the <strong>highest commission rates</strong> &amp; rank-up benefits.</li>
                                                <li>Land registry &amp; possession process starts immediately upon clearance.</li>
                                                <li>No interest, no instalment risk — cleanest path to ownership.</li>
                                            </ul>
                                        </div>
                                    </div>

                                    <!-- COMPANY EMI PANEL -->
                                    <div class="plan-panel" id="panel-emi">
                                        <div class="plan-info-box" style="background:#e8f7ff;border:1px solid #b8e0f7;">
                                            <div class="pi-title text-info mb-2"><i class="fas fa-building me-1"></i>Company EMI Breakdown</div>
                                            <table class="w-100" style="font-size:0.78rem;border-collapse:collapse;">
                                                <tbody>
                                                    <tr style="border-bottom:1px solid #cde8f5;">
                                                        <td style="padding:5px 6px;color:#6c757d;width:50%;">Gross Amount</td>
                                                        <td style="padding:5px 6px;font-weight:700;text-align:right;" id="emi_plan_gross">—</td>
                                                    </tr>
                                                    <tr style="border-bottom:1px solid #cde8f5;display:none;" id="emi_plan_disc_row">
                                                        <td style="padding:5px 6px;color:#6c757d;">Discount Applied</td>
                                                        <td style="padding:5px 6px;font-weight:700;text-align:right;color:#6f42c1;" id="emi_plan_disc">—</td>
                                                    </tr>
                                                    <tr style="border-bottom:1px solid #cde8f5;display:none;" id="emi_plan_net_row">
                                                        <td style="padding:5px 6px;color:#6c757d;font-weight:600;">Net Investment</td>
                                                        <td style="padding:5px 6px;font-weight:800;text-align:right;color:#198754;" id="emi_plan_net">—</td>
                                                    </tr>
                                                    <tr style="border-bottom:1px solid #cde8f5;">
                                                        <td style="padding:5px 6px;color:#6c757d;">Down Payment <small class="d-block text-muted" style="font-size:0.7rem;">(₹30,000 / unit)</small></td>
                                                        <td style="padding:5px 6px;font-weight:700;text-align:right;color:#0d9ac0;" id="emi_plan_advance">—</td>
                                                    </tr>
                                                    <tr style="border-bottom:1px solid #cde8f5;">
                                                        <td style="padding:5px 6px;color:#6c757d;">Loan Amount <small class="d-block text-muted" style="font-size:0.7rem;">(Net Investment − Down Payment)</small></td>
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
                                                        <td style="padding:5px 6px;color:#6c757d;">Tenure</td>
                                                        <td style="padding:5px 6px;font-weight:700;text-align:right;">12 Months</td>
                                                    </tr>
                                                    <tr style="border-bottom:1px solid #cde8f5;">
                                                        <td style="padding:5px 6px;color:#6c757d;">Monthly EMI</td>
                                                        <td style="padding:5px 6px;font-weight:800;text-align:right;color:#0d9ac0;font-size:0.92rem;" id="emi_plan_monthly">—</td>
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
                                        </div>
                                        <div class="plan-terms-box">
                                            <strong>Terms &amp; Conditions:</strong>
                                            <ul>
                                                <li>Pay <strong>Down Payment + Admin Fee</strong> today to lock the units.</li>
                                                <li>Monthly EMIs auto-debited from registered bank / mandate.</li>
                                                <li>TDS @ 1% applies on the down payment.</li>
                                                <li>Late EMI attracts <strong>2% penalty</strong> per month.</li>
                                            </ul>
                                        </div>
                                        <div class="blink-warning mt-2"><i class="fas fa-exclamation-triangle me-1"></i>EMI default = forfeiture of paid amount</div>
                                    </div>

                                    <!-- 90 DAYS PLAN PANEL -->
                                    <div class="plan-panel" id="panel-90day">
                                        <div class="plan-info-box" style="background:#f3f0ff;border:1px solid #d4c8ff;">
                                            <div class="pi-title" style="color:#6f42c1;"><i class="fas fa-calendar-check me-1"></i>90-Day Payment Schedule</div>
                                            <div class="pi-cols">
                                                <div class="pi-col">
                                                    <div class="pi-label">Pay Now (Day 0)</div>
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
                                            <table class="w-100 mt-2" style="font-size:0.78rem;border-collapse:collapse;">
                                                <tbody>
                                                    <tr style="border-bottom:1px solid #d4c8ff;">
                                                        <td style="padding:5px 6px;color:#6c757d;width:55%;">Gross Amount</td>
                                                        <td style="padding:5px 6px;font-weight:700;text-align:right;" id="p90_gross">—</td>
                                                    </tr>
                                                    <tr style="border-bottom:1px solid #d4c8ff;display:none;" id="p90_disc_row">
                                                        <td style="padding:5px 6px;color:#6c757d;">Discount Applied</td>
                                                        <td style="padding:5px 6px;font-weight:700;text-align:right;color:#6f42c1;" id="p90_disc">—</td>
                                                    </tr>
                                                    <tr style="border-bottom:1px solid #d4c8ff;display:none;" id="p90_net_row">
                                                        <td style="padding:5px 6px;color:#6c757d;font-weight:600;">Net Investment</td>
                                                        <td style="padding:5px 6px;font-weight:800;text-align:right;color:#198754;" id="p90_net">—</td>
                                                    </tr>
                                                    <tr style="border-bottom:1px solid #d4c8ff;">
                                                        <td style="padding:5px 6px;color:#6c757d;">Initial Payment (Today)</td>
                                                        <td style="padding:5px 6px;font-weight:700;text-align:right;color:#6f42c1;">₹99,000</td>
                                                    </tr>
                                                    <tr style="border-bottom:1px solid #d4c8ff;">
                                                        <td style="padding:5px 6px;color:#6c757d;">Balance After Day 0</td>
                                                        <td style="padding:5px 6px;font-weight:700;text-align:right;" id="p90_balance">—</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="padding:5px 6px;color:#6c757d;">TDS (on initial)</td>
                                                        <td style="padding:5px 6px;font-weight:700;text-align:right;color:#dc3545;" id="p90_tds">—</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="plan-terms-box">
                                            <strong>Terms &amp; Conditions:</strong>
                                            <ul>
                                                <li>Available for purchases of <strong>5 units or more</strong>.</li>
                                                <li>Pay ₹99,000 today to confirm booking.</li>
                                                <li>50% of remaining balance due on Day 45.</li>
                                                <li>Final 50% balance due on Day 90.</li>
                                                <li>No interest charged. TDS @ 1% applies on the initial payment.</li>
                                            </ul>
                                        </div>
                                        <div class="blink-warning"><i class="fas fa-exclamation-triangle me-1"></i>Missed instalments attract a penalty</div>
                                    </div>

                                    <!-- PART PAYMENT PANEL -->
                                    <div class="plan-panel" id="panel-part">
                                        <div class="plan-info-box" style="background:#fff8e1;border:1px solid #ffe082;">
                                            <div class="pi-title" style="color:#d97706;"><i class="fas fa-hand-holding-usd me-1"></i>Part Payment Plan</div>
                                            <div class="row g-1 text-center" style="font-size:0.75rem;">
                                                <div class="col-4">
                                                    <div style="background:rgba(255,255,255,.8);border-radius:6px;padding:8px 4px;">
                                                        <div class="pi-label">Pay Now</div>
                                                        <div class="pi-val" style="color:#d97706;">₹11,000</div>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div style="background:rgba(255,255,255,.8);border-radius:6px;padding:8px 4px;">
                                                        <div class="pi-label">Balance</div>
                                                        <div class="pi-val text-success" id="part_balance">—</div>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div style="background:rgba(255,255,255,.8);border-radius:6px;padding:8px 4px;">
                                                        <div class="pi-label">Due By</div>
                                                        <div class="pi-val" style="color:#d97706;" id="part_due_date">—</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <table class="w-100 mt-2" style="font-size:0.78rem;border-collapse:collapse;">
                                                <tbody>
                                                    <tr style="border-bottom:1px solid #ffe082;">
                                                        <td style="padding:5px 6px;color:#6c757d;width:55%;">Gross Amount</td>
                                                        <td style="padding:5px 6px;font-weight:700;text-align:right;" id="part_gross">—</td>
                                                    </tr>
                                                    <tr style="border-bottom:1px solid #ffe082;display:none;" id="part_disc_row">
                                                        <td style="padding:5px 6px;color:#6c757d;">Discount Applied</td>
                                                        <td style="padding:5px 6px;font-weight:700;text-align:right;color:#6f42c1;" id="part_disc">—</td>
                                                    </tr>
                                                    <tr style="border-bottom:1px solid #ffe082;display:none;" id="part_net_row">
                                                        <td style="padding:5px 6px;color:#6c757d;font-weight:600;">Net Investment</td>
                                                        <td style="padding:5px 6px;font-weight:800;text-align:right;color:#198754;" id="part_net">—</td>
                                                    </tr>
                                                    <tr style="border-bottom:1px solid #ffe082;">
                                                        <td style="padding:5px 6px;color:#6c757d;">Booking Amount (Today)</td>
                                                        <td style="padding:5px 6px;font-weight:700;text-align:right;color:#d97706;">₹11,000</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="padding:5px 6px;color:#6c757d;">Balance Payable</td>
                                                        <td style="padding:5px 6px;font-weight:700;text-align:right;color:#198754;" id="part_balance2">—</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="plan-terms-box">
                                            <strong>Terms &amp; Conditions:</strong>
                                            <ul>
                                                <li>Pay <strong>₹11,000 today</strong> to hold your unit(s).</li>
                                                <li>Balance must be paid within <strong>30 days</strong>.</li>
                                                <li>No interest, no admin fee, no TDS on the booking amount.</li>
                                                <li>Available only for users with Part Payment privilege.</li>
                                            </ul>
                                        </div>
                                        <div style="font-size:0.7rem;color:#92400e;margin-top:6px;text-align:center;">No interest · No admin fee · Balance due within 30 days</div>
                                        <div class="blink-warning mt-1"><i class="fas fa-exclamation-triangle me-1"></i>Non-payment forfeits the ₹11,000 booking amount</div>
                                    </div>

                                    <!-- ═══════════════════════════════════
                                         Discount Codes (available for ALL plans)
                                    ═══════════════════════════════════ -->
                                    <div class="discount-wrap">
                                        <div class="section-title">Apply Discount</div>
                                        <div class="discount-input-row roi-field-wrap d-none">
                                            <label id="roi-label" style="color:#6f42c1;">
                                                <i class="fas fa-chart-line me-1"></i><span id="roi-label-text">Discount Code (RoI)</span>
                                            </label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" id="inp_roi_code" placeholder="Enter Discount Code" autocomplete="off">
                                                <button class="btn text-white btn-sm" type="button" id="btn_apply_roi" style="background:#6f42c1;" onclick="applyRoi()">Apply</button>
                                                <button class="btn btn-outline-danger btn-sm" type="button" id="btn_remove_roi" onclick="removeRoi()" style="display:none;" title="Remove Discount Code">
                                                    <i class="fas fa-times"></i> Remove
                                                </button>
                                            </div>
                                            <div id="roi-feedback" class="feedback-msg"></div>
                                        </div>
                                        <div class="discount-input-row coupon-field-wrap d-none">
                                            <label class="text-success">
                                                <i class="fas fa-tag me-1"></i>Credit Note Code
                                            </label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" id="inp_coupon_code" placeholder="e.g. SAVE10">
                                                <button class="btn btn-outline-success btn-sm" type="button" id="btn_apply_coupon" onclick="applyCoupon()">Apply</button>
                                                <button class="btn btn-outline-danger btn-sm" type="button" id="btn_remove_coupon" onclick="removeCoupon()" style="display:none;" title="Remove Credit Note">
                                                    <i class="fas fa-times"></i> Remove
                                                </button>
                                            </div>
                                            <div id="coupon-feedback" class="feedback-msg"></div>
                                        </div>
                                    </div>

                                    <!-- Proceed to Payment button -->
                                    <button class="btn-proceed-payment" type="button" id="btn-proceed-to-payment" onclick="proceedToPayment()">
                                        <i class="fas fa-arrow-right me-2"></i>Proceed to Payment
                                    </button>

                                </div><!-- /card-body -->
                            </div><!-- /summary-card -->

                        </form>

                    </div><!-- /col-lg-4 payment summary -->

                    <!-- ══════════════════════════════
                         COL 3 — Make Payment (Payment Gateway only)
                    ══════════════════════════════ -->
                    <div class="col-lg-4" id="payment-mode-col" style="display:none;">

                        <div class="mode-card-outer card">
                            <div class="card-header d-flex align-items-center gap-2">
                                <span style="width:28px;height:28px;border-radius:8px;background:#eef1ff;display:inline-flex;align-items:center;justify-content:center;">
                                    <i class="fas fa-shield-alt text-primary" style="font-size:0.8rem;"></i>
                                </span>
                                <h5>Make Payment</h5>
                            </div>
                            <div class="card-body">

                                <!-- Selected plan recap -->
                                <div id="selected-plan-recap" class="bene-box mb-3" style="background:#eef1ff;border-color:#c7d2fe;">
                                    <div class="bene-title" style="color:#304FFE;"><i class="fas fa-check-circle me-1"></i>Selected Plan: <span id="recap-plan-name">Full Payment</span></div>
                                    <div class="bene-row"><span class="bene-label">Units</span><span class="bene-val" style="font-family:inherit;" id="recap-units">—</span></div>
                                    <div class="bene-row"><span class="bene-label">Gross</span><span class="bene-val" style="font-family:inherit;" id="recap-gross">—</span></div>
                                    <div class="bene-row" id="recap-savings-row" style="display:none;"><span class="bene-label">Savings</span><span class="bene-val text-success" style="font-family:inherit;" id="recap-savings">—</span></div>
                                    <div class="bene-row"><span class="bene-label">Pay Today</span><span class="bene-val" style="font-family:inherit;color:#198754;font-weight:800;" id="recap-pay-today">—</span></div>
                                </div>

                                <!-- ═══════════════════════════════════
                                     Mode Tiles (Pay Online / Bank / UPI)
                                ═══════════════════════════════════ -->
                                <div id="pay-mode-section">
                                    <div class="section-title" style="margin-bottom:8px;">Choose how you want to pay</div>
                                    <div class="row g-2 mb-3" id="pay-mode-tiles">
                                        <div class="col-4">
                                            <div class="mode-tile selected" data-mode="gateway" onclick="selectPayMode('gateway')">
                                                <i class="fas fa-shield-alt"></i>
                                                <span>Pay Online</span>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="mode-tile" data-mode="bank" onclick="selectPayMode('bank')">
                                                <i class="fas fa-university"></i>
                                                <span>Bank Transfer</span>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="mode-tile" data-mode="upi" onclick="selectPayMode('upi')">
                                                <i class="fas fa-qrcode"></i>
                                                <span>UPI</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- ─── Panel: Online Payment (gateway) ─────────── -->
                                <div class="pay-mode-panel" id="pay-panel-gateway">
                                    <div class="pg-box">
                                        <div class="pg-logo">
                                            <i class="fas fa-shield-alt"></i>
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
                                            <i class="fas fa-lock"></i>256-bit SSL encrypted · Powered by Razorpay
                                        </div>
                                    </div>

                                    <!-- T&C for gateway -->
                                    <div class="mb-2">
                                        <div class="tc-box" id="pg-tc-text">Online payments are processed securely by Razorpay. TDS of 1% is deducted as per regulations. Transaction ID will be captured automatically upon successful payment. All payments are subject to bank processing times.</div>
                                        <a href="#" class="text-primary small fw-semibold mt-1 d-inline-block"
                                           data-bs-toggle="modal" data-bs-target="#termsModal">
                                            View Full Terms &amp; Conditions
                                        </a>
                                    </div>
                                    <div class="form-check terms-check-wrap mb-3">
                                        <input class="form-check-input" type="checkbox" id="terms-check-pg">
                                        <label class="form-check-label" for="terms-check-pg">I accept the Terms &amp; Conditions.</label>
                                    </div>
                                </div><!-- /pay-panel-gateway -->

                                <!-- ─── Panel: Bank Transfer ────────────────────── -->
                                <div class="pay-mode-panel" id="pay-panel-bank" style="display:none;">
                                    <div class="bene-box">
                                        <div class="bene-title"><i class="fas fa-university me-1 text-primary"></i>Pay via Bank Transfer</div>
                                        <div class="bene-row"><span class="bene-label">Name</span><span class="bene-val" style="font-family:inherit;">Grand Sapphire Infratech Pvt Ltd</span></div>
                                        <div class="bene-row"><span class="bene-label">Bank</span><span class="bene-val" style="font-family:inherit;">Kotak Bank · Civil Lines, Sec 15, Gurugram</span></div>
                                        <div class="bene-row"><span class="bene-label">A/C</span><span class="bene-val">1244300011</span><span class="bene-label ms-3">IFSC</span><span class="bene-val">KKBK0000299</span></div>
                                        <div style="font-size:0.7rem;color:#6c757d;margin-top:8px;font-style:italic;">After completing the transfer, fill in the details below.</div>
                                    </div>

                                    <!-- Manual Transaction ID + Receipt + T&C -->
                                    <div class="mb-2">
                                        <label class="form-label">Bank Transaction / Reference ID <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-sm manual-transid" id="inp_transid_bank" placeholder="e.g. IMPS123456789">
                                        <div class="form-text">Enter your IMPS / NEFT / RTGS reference number.</div>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label">Upload Receipt / Screenshot <span class="text-danger">*</span></label>
                                        <input type="file" class="form-control form-control-sm manual-receipt" id="inp_receipt_bank" accept="image/*,.pdf">
                                        <div class="form-text">JPG, PNG, PDF · Max 5 MB</div>
                                    </div>
                                    <div class="mb-2">
                                        <div class="tc-box">All bank transfers are subject to realisation. TDS of 1% is deducted as per regulations. Transaction Reference ID is mandatory for verification.</div>
                                        <a href="#" class="text-primary small fw-semibold mt-1 d-inline-block"
                                           data-bs-toggle="modal" data-bs-target="#termsModal">
                                            View Full Terms &amp; Conditions
                                        </a>
                                    </div>
                                    <div class="form-check terms-check-wrap mb-3">
                                        <input class="form-check-input" type="checkbox" id="terms-check-bank">
                                        <label class="form-check-label" for="terms-check-bank">I accept the Terms &amp; Conditions.</label>
                                    </div>
                                    <button class="btn-submit" type="button" onclick="submitManualPayment('bank')">
                                        <i class="fas fa-check-circle me-2"></i>Submit Payment
                                    </button>
                                </div><!-- /pay-panel-bank -->

                                <!-- ─── Panel: UPI ─────────────────────────────── -->
                                <div class="pay-mode-panel" id="pay-panel-upi" style="display:none;">
                                    <div class="upi-box">
                                        <div class="bene-title"><i class="fas fa-qrcode me-1 text-success"></i>Pay via UPI</div>
                                        <img src="<?= site_url('assets/images/gsiplpay.png') ?>"
                                             onerror="this.src='https://placehold.co/120x120?text=QR'"
                                             alt="QR" class="img-fluid border p-1 bg-white rounded shadow-sm mb-2"
                                             style="max-width:120px;">
                                        <div class="input-group input-group-sm justify-content-center" style="max-width:220px;margin:6px auto 0;">
                                            <input type="text" class="form-control text-center" value="gsipl1@kotakpay" readonly style="font-size:0.78rem;">
                                            <button class="btn btn-outline-secondary" type="button"
                                                    onclick="navigator.clipboard.writeText('gsipl1@kotakpay'); this.innerHTML='<i class=&quot;fas fa-check&quot;></i>'; setTimeout(()=>this.innerHTML='<i class=&quot;fas fa-copy&quot;></i>', 1500);">
                                                <i class="fas fa-copy" style="font-size:0.75rem;"></i>
                                            </button>
                                        </div>
                                        <div style="font-size:0.7rem;color:#6c757d;margin-top:8px;font-style:italic;text-align:center;">After paying via UPI, fill in the details below.</div>
                                    </div>

                                    <!-- Manual Transaction ID + Receipt + T&C -->
                                    <div class="mb-2">
                                        <label class="form-label">UPI Transaction ID <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-sm manual-transid" id="inp_transid_upi" placeholder="e.g. 412345678901">
                                        <div class="form-text">Enter the 12-digit UPI transaction reference.</div>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label">Upload Receipt / Screenshot <span class="text-danger">*</span></label>
                                        <input type="file" class="form-control form-control-sm manual-receipt" id="inp_receipt_upi" accept="image/*,.pdf">
                                        <div class="form-text">JPG, PNG, PDF · Max 5 MB</div>
                                    </div>
                                    <div class="mb-2">
                                        <div class="tc-box">UPI payments are instant and non-reversible. TDS of 1% is deducted as per regulations. Transaction ID matching is required for verification.</div>
                                        <a href="#" class="text-primary small fw-semibold mt-1 d-inline-block"
                                           data-bs-toggle="modal" data-bs-target="#termsModal">
                                            View Full Terms &amp; Conditions
                                        </a>
                                    </div>
                                    <div class="form-check terms-check-wrap mb-3">
                                        <input class="form-check-input" type="checkbox" id="terms-check-upi">
                                        <label class="form-check-label" for="terms-check-upi">I accept the Terms &amp; Conditions.</label>
                                    </div>
                                    <button class="btn-submit" type="button" onclick="submitManualPayment('upi')">
                                        <i class="fas fa-check-circle me-2"></i>Submit Payment
                                    </button>
                                </div><!-- /pay-panel-upi -->

                                <!-- Coupon-only full-pay alternative (kept for credit-note 100% scenario) -->
                                <div id="coupon-fullpay-box" class="bene-box" style="display:none;background:#e8fdf5;border-color:#b6e8d5;">
                                    <div class="bene-title" style="color:#0d7a5f;"><i class="fas fa-tag me-1"></i>Credit Note covers full amount</div>
                                    <div style="font-size:0.78rem;color:#0d7a5f;">Your Credit Note covers the entire payable amount. Click below to confirm and complete the purchase — no online payment is required.</div>
                                    <button class="btn-submit mt-2" type="button" onclick="submitCouponPayment()">
                                        <i class="fas fa-check-circle me-2"></i>Confirm with Credit Note
                                    </button>
                                </div>

                                <!-- Back button -->
                                <button type="button" class="btn btn-outline-secondary btn-sm w-100" onclick="backToPlans()">
                                    <i class="fas fa-arrow-left me-1"></i>Back to Plans
                                </button>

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
const MAX_UNITS_PER_TXN    = 10;     // hard ceiling per transaction

// ── Mutable state ─────────────────────────────────────────────────────────────
let masterGross     = 0;
let masterSoldUnits = 0;
let paymentType     = 'investor';   // 'investor' | 'registration'
let selectedPlan    = 'full';       // 'full' | 'emi' | '90day' | 'part'
let selectedMode    = 'gateway';    // legacy var (kept for code compat) — always 'gateway' now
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

            // ── Read the response, supporting both legacy and tier-aware shape
            // Legacy:    { current_value, price_available_units }
            // Tier-aware: also includes units_left_at_current_step, units_left_total,
            //             next_tier_price, current_tier_label, etc.
            const stepLeft  = parseInt(res.units_left_at_current_step ?? res.price_available_units) || 0;
            const totalLeft = parseInt(res.units_left_total ?? res.price_available_units) || stepLeft;
            const avl       = totalLeft;   // for the sold-out check we use the total, not the step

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
            // if (displayEl) displayEl.textContent = safeNum(res.next_tier_price).toLocaleString('en-IN');

            // The per-step cap (used by calculateTotal for the price-step warning)
            document.getElementById('max_at_current_price').value   = stepLeft;
            // The hard ceiling for this transaction is min(MAX_UNITS_PER_TXN, totalLeft).
            // We store totalLeft as a separate hidden field so calculateTotal() can
            // distinguish "step crossed" from "no inventory left".
            const totalLeftEl = document.getElementById('max_total_left');
            if (totalLeftEl) totalLeftEl.value = totalLeft;

            // Optional: display "X left in this step" hint
            if (stepLeft >= totalLeft) {
                document.getElementById('avl_text').textContent = totalLeft + ' Left';
            } else {
                // alert(stepLeft);
                if (parseInt(stepLeft) < 10) {
                    var leftUnits = 500;
                    document.getElementById('avl_text').textContent = leftUnits + ' left at current price';
                }else{
                    document.getElementById('avl_text').textContent = stepLeft + ' left at current price';
                }
                
            }

            const pQty = document.getElementById('proj_units');
            if (pQty) {
                // The browser-level cap stays at MAX_UNITS_PER_TXN; the available
                // tier stock is enforced by calculateTotal() so it can also show
                // the right warning message if the user pushes past either limit.
                pQty.setAttribute('max', Math.min(MAX_UNITS_PER_TXN, totalLeft));
                // Default to MAX_UNITS_PER_TXN (10), but never more than what's
                // actually available at the current tier price.
                pQty.value = Math.max(1, Math.min(MAX_UNITS_PER_TXN, totalLeft));
            }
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

    let qty       = parseInt(pQty.value) || 1;
    const stepMax  = parseInt(document.getElementById('max_at_current_price').value) || 0;
    const totalEl  = document.getElementById('max_total_left');
    const totalMax = parseInt(totalEl ? totalEl.value : '') || stepMax;

    // Hard cap: cannot exceed (a) the per-transaction cap OR (b) total inventory left.
    // The per-step cap (stepMax) is NOT a hard cap — crossing it is allowed but
    // triggers the new-tier price for ALL units in this transaction.
    const hardMax = Math.min(MAX_UNITS_PER_TXN, totalMax > 0 ? totalMax : MAX_UNITS_PER_TXN);

    if (qty > hardMax) {
        qty = hardMax; pQty.value = hardMax;
        if (window.Swal) {
            const reachedTxn = (hardMax === MAX_UNITS_PER_TXN) && (totalMax === 0 || totalMax >= MAX_UNITS_PER_TXN);
            const msg = reachedTxn
                ? `A maximum of ${MAX_UNITS_PER_TXN} units can be purchased per transaction. Place another order for additional units.`
                : `Only ${hardMax} unit${hardMax === 1 ? '' : 's'} available in total.`;
            Swal.fire({ icon: 'warning', title: 'Limit Reached', text: msg });
        }
    }
    if (qty < 1) { qty = 1; pQty.value = 1; }

    // Show / hide the "step crossing" notice (if the step info was provided)
    const noticeEl = document.getElementById('step-crossing-notice');
    if (noticeEl && stepMax > 0) {
        if (qty > stepMax) {
            noticeEl.style.display = '';
            const numEl = document.getElementById('step-crossing-qty');
            if (numEl) numEl.textContent = qty;
        } else {
            noticeEl.style.display = 'none';
        }
    }
}

function changeQty(delta) {
    const pQty = document.getElementById('proj_units');
    if (!pQty) return;
    // Empty input → treat as 0 so `+` lands on 1, not 2.
    const raw = pQty.value.trim();
    let qty   = raw === '' ? 0 : (parseInt(raw, 10) || 0);
    qty += delta;
    if (qty < 1) qty = 1;
    pQty.value = qty;
    calculateTotal();
}

// ── Proceed from Card 1 → Card 2 (Select Plan) ───────────────────────────────
function goPayment(type) {
    paymentType = type;

    if (type === 'registration') {
        masterGross     = BROKER_REG_FEE;
        masterSoldUnits = 0;
    } else {
        // ── Validate the quantity field ───────────────────────────────────
        const qtyEl  = document.getElementById('proj_units');
        const rawVal = qtyEl ? qtyEl.value.trim() : '';
        const qty    = parseInt(rawVal, 10);

        // Empty input
        if (rawVal === '') {
            if (window.Swal) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Quantity Required',
                    text:  'Please enter the number of units you wish to purchase.',
                });
            } else {
                alert('Please enter the number of units you wish to purchase.');
            }
            if (qtyEl) qtyEl.focus();
            return;
        }

        // Non-numeric / NaN / less than 1
        if (isNaN(qty) || qty < 1) {
            if (window.Swal) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Invalid Quantity',
                    text:  'Please enter a valid number of units (1 or more).',
                });
            } else {
                alert('Please enter a valid number of units (1 or more).');
            }
            if (qtyEl) { qtyEl.value = ''; qtyEl.focus(); }
            return;
        }

        // Above the per-transaction cap or the project tier headroom
        const tierMax = parseInt(document.getElementById('max_at_current_price').value) || 0;
        const hardMax = Math.min(MAX_UNITS_PER_TXN, tierMax > 0 ? tierMax : MAX_UNITS_PER_TXN);
        if (qty > hardMax) {
            if (window.Swal) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Quantity Too High',
                    text:  `Maximum ${hardMax} unit${hardMax === 1 ? '' : 's'} can be purchased in this transaction.`,
                });
            }
            if (qtyEl) { qtyEl.value = hardMax; qtyEl.focus(); }
            return;
        }

        const price = safeNum(document.getElementById('unit_cost').value);
        if (price <= 0) {
            if (window.Swal) {
                Swal.fire({ icon: 'error', title: 'Pricing Error', text: 'Unable to determine unit price. Please refresh the page and try again.' });
            }
            return;
        }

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
    document.getElementById('inp_coupon_code').readOnly    = false;
    setV('f_roi_code', ''); setV('f_roi_discount', '0'); setV('f_roi_percent', '0');
    setV('f_is_coupon', '0'); setV('f_coupon_amount', '0');

    // Reset Apply/Remove button visibility
    const btnApplyRoi    = document.getElementById('btn_apply_roi');
    const btnRemoveRoi   = document.getElementById('btn_remove_roi');
    const btnApplyCoup   = document.getElementById('btn_apply_coupon');
    const btnRemoveCoup  = document.getElementById('btn_remove_coupon');
    if (btnApplyRoi)   btnApplyRoi.style.display    = '';
    if (btnRemoveRoi)  btnRemoveRoi.style.display   = 'none';
    if (btnApplyCoup)  btnApplyCoup.style.display   = '';
    if (btnRemoveCoup) btnRemoveCoup.style.display  = 'none';

    // ROI Discount: only visible when purchasing 10+ units (and not in registration flow)
    // Credit Note: available for any non-registration purchase
    const showRoi    = (type !== 'registration') && (masterSoldUnits >= 10);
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

    // Decide which plan tabs are eligible
    setupPlanTabs();

    // Default plan = full
    selectedPlan = 'full';
    selectedMode = 'gateway';
    activatePlanTabUI('full');

    refreshSummary();
    lockUnits();

    // Show only Card 2 (plan selection) — Card 3 appears after Proceed to Payment
    document.getElementById('payment-panel-col').style.display = 'block';
    document.getElementById('payment-mode-col').style.display  = 'none';

    document.getElementById('payment-panel-col').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

// Decide which plan tabs are eligible based on user type / units / privileges
function setupPlanTabs() {
    const isReg   = paymentType === 'registration';
    const tabFull  = document.querySelector('[data-plan="full"]');
    const tabEmi   = document.getElementById('plan-tab-emi');
    const tab90    = document.getElementById('plan-tab-90day');
    const tabPart  = document.getElementById('plan-tab-part');

    // Full Payment is always available
    if (tabFull) tabFull.classList.remove('disabled');

    // EMI: not for registration; not for first-time broker
    const showEmi = !isReg && !IS_FIRST_TIME_BROKER;
    if (tabEmi) {
        tabEmi.classList.toggle('disabled', !showEmi);
        tabEmi.style.display = showEmi ? '' : 'none';
    }

    // 90-Days Plan: not for registration; min 5 units
    const show90  = !isReg && masterSoldUnits >= 5;
    if (tab90) {
        tab90.classList.toggle('disabled', !show90);
        tab90.style.display = show90 ? '' : 'none';
    }

    // Part Payment: not for registration; user must have privilege
    const showPart = !isReg && PARTIAL_PAY_ALLOWED;
    if (tabPart) {
        tabPart.classList.toggle('disabled', !showPart);
        tabPart.style.display = showPart ? '' : 'none';
    }

    // Adjust tabs grid layout based on visible count
    const visibleCount = document.querySelectorAll('.plan-tab:not([style*="display: none"])').length;
    const tabsRow = document.getElementById('plan-tabs-row');
    if (tabsRow) {
        // 1 col if 1, 2 cols if 2, 2 cols if 4, 3 cols if 3
        if (visibleCount === 1) tabsRow.style.gridTemplateColumns = '1fr';
        else if (visibleCount === 3) tabsRow.style.gridTemplateColumns = 'repeat(3, 1fr)';
        else tabsRow.style.gridTemplateColumns = 'repeat(2, 1fr)';
    }
}

// Switch the active plan tab (UI-only — does NOT recalculate; selectPlan() does)
function activatePlanTabUI(plan) {
    document.querySelectorAll('.plan-tab').forEach(t => t.classList.toggle('active', t.dataset.plan === plan));
    document.querySelectorAll('.plan-panel').forEach(p => p.classList.remove('active'));
    const panel = document.getElementById('panel-' + plan);
    if (panel) panel.classList.add('active');
}

// User clicked a plan tab in card 2
function selectPlan(plan) {
    const tabEl = document.querySelector(`.plan-tab[data-plan="${plan}"]`);
    if (tabEl && tabEl.classList.contains('disabled')) return;

    selectedPlan = plan;
    selectedMode = 'gateway'; // legacy compat — always gateway in new flow

    activatePlanTabUI(plan);

    // Re-validate any applied coupon against the new plan's payable
    if (couponDiscount > 0) {
        const code = document.getElementById('inp_coupon_code').value.trim().toUpperCase();
        if (code) applyCoupon();
    }

    refreshSummary();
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

    selectedPlan   = 'full';
    selectedMode   = 'gateway';
    roiDiscount    = 0;
    couponDiscount = 0;
    document.getElementById('paymentForm').dataset.submitted = '';
}

// ── Net amount calculation ────────────────────────────────────────────────────
// Returns: { gross, tds, net } where `net` is the amount payable TODAY for the chosen plan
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
    if (selectedPlan === 'emi') {
        // Pay today = (down payment − TDS on down payment) + admin fee
        const advanceTds = IS_FIRST_TIME_BROKER ? 0 : Math.round(emiAdvance() * TDS_RATE);
        net = Math.max(0, emiAdvance() - advanceTds) + emiProcFee();
        tds = advanceTds;
    } else if (selectedPlan === 'part') {
        // Pay today = ₹11,000 booking — no TDS on booking amount
        net = 11000;
        tds = 0;
    } else if (selectedPlan === '90day') {
        // Pay today = ₹99,000 − TDS on ₹99,000
        const tds90 = IS_FIRST_TIME_BROKER ? 0 : Math.round(PLAN90_INITIAL * TDS_RATE);
        net = Math.max(0, PLAN90_INITIAL - tds90);
        tds = tds90;
    } else {
        // Full Payment: net = (gross − discounts − tds) − broker reg credit (if upgrading)
        net = Math.max(0, afterCoupon - tds);
        if (IS_BROKER && HAS_PAID_INITIAL) net = Math.max(0, net - BROKER_REG_FEE);
    }

    return { gross, tds, net };
}

// ── Refresh summary display (for the active plan tab) ────────────────────────
function refreshSummary() {
    const isReg = paymentType === 'registration';
    const { gross, tds, net } = calcNet();

    (document.getElementById('s_gross')||{}).textContent = fmt(gross);
    (document.getElementById('s_tds')||{}).textContent   = '− ' + fmt(tds);
    (document.getElementById('s_net')||{}).textContent   = fmt(net);

    // Net Payable label varies by plan
    const labelMap = {
        full:  'Net Payable',
        emi:   'Pay Today (Down Payment + Admin Fee)',
        '90day':'Pay Today (Day 0 Initial)',
        part:  'Pay Today (Booking Amount)',
    };
    const subMap = {
        full:   '',
        emi:    'Plus 12 monthly EMIs as per schedule.',
        '90day': 'Plus 2 instalments on Day 45 & Day 90.',
        part:   'Balance payable within 30 days.',
    };
    const lbl = document.getElementById('s_net_label');
    const sub = document.getElementById('s_net_sub');
    if (lbl) lbl.textContent = labelMap[selectedPlan] || 'Net Payable';
    if (sub) sub.textContent = subMap[selectedPlan]   || '';

    // TDS row visibility
    const showTdsRow = !isReg && !IS_FIRST_TIME_BROKER && selectedPlan !== 'part';
    document.getElementById('s_tds_row').style.display = showTdsRow ? '' : 'none';

    // Broker reg credit row (only for full payment when upgrading from broker)
    const showCredit = IS_BROKER && HAS_PAID_INITIAL && selectedPlan === 'full';
    document.getElementById('s_broker_credit_row').classList.toggle('d-none', !showCredit);

    // ROI discount row
    if (roiDiscount > 0) {
        showEl('s_roi_row');
        (document.getElementById('s_roi_amt')||{}).textContent = '− ' + fmt(roiDiscount);
    } else { hideEl('s_roi_row'); }

    // Credit Note row
    if (couponDiscount > 0) {
        showEl('s_coupon_row');
        (document.getElementById('s_coupon_amt')||{}).textContent = '− ' + fmt(couponDiscount);
    } else { hideEl('s_coupon_row'); }

    // EMI Admin Fee row in summary
    const procFeeRow = document.getElementById('s_emi_procfee_row');
    if (procFeeRow) {
        const showProcFee = (selectedPlan === 'emi');
        procFeeRow.classList.toggle('d-none', !showProcFee);
        if (showProcFee) {
            (document.getElementById('s_emi_procfee')||{}).textContent = '+ ' + fmt(emiProcFee());
        }
    }

    // Total discount applied (ROI + Credit Note)
    const totalDisc = roiDiscount + couponDiscount;

    // EMI plan panel data
    if (selectedPlan === 'emi') {
        // Show ORIGINAL gross (not discounted) so the user sees both numbers clearly
        const interestAmt = emiLoan() * 0.12;
        const feeBasis    = masterSoldUnits <= 4
            ? `₹3,000 × ${masterSoldUnits} unit(s)`
            : `2% of ₹${(masterGross/100000).toFixed(2)}L`;
        (document.getElementById('emi_plan_gross')   ||{}).textContent = fmt(masterGross);
        (document.getElementById('emi_plan_advance') ||{}).textContent = fmt(emiAdvance());
        (document.getElementById('emi_plan_loan')    ||{}).textContent = fmt(emiLoan());
        (document.getElementById('emi_plan_interest')||{}).textContent = fmt(interestAmt);
        (document.getElementById('emi_plan_monthly') ||{}).textContent = fmt(emiMonthly());
        (document.getElementById('emi_plan_procfee') ||{}).textContent = fmt(emiProcFee());
        (document.getElementById('emi_plan_feebasis')||{}).textContent = feeBasis;

        // Discount + Net Investment rows
        const dRow = document.getElementById('emi_plan_disc_row');
        const nRow = document.getElementById('emi_plan_net_row');
        if (totalDisc > 0) {
            if (dRow) dRow.style.display = '';
            if (nRow) nRow.style.display = '';
            (document.getElementById('emi_plan_disc')||{}).textContent = '− ' + fmt(totalDisc);
            (document.getElementById('emi_plan_net') ||{}).textContent = fmt(emiNetGross());
        } else {
            if (dRow) dRow.style.display = 'none';
            if (nRow) nRow.style.display = 'none';
        }
    }

    // Part Payment plan panel data
    if (selectedPlan === 'part') {
        // Discounted total = gross − (roi + coupon); balance = discounted total − ₹11,000
        const discountedTotal = Math.max(0, masterGross - totalDisc);
        const balance         = Math.max(0, discountedTotal - 11000);
        const dueDate = new Date(); dueDate.setDate(dueDate.getDate() + 30);
        const dueFmt  = dueDate.toLocaleDateString('en-IN', { day:'2-digit', month:'short', year:'numeric' });
        (document.getElementById('part_balance')  ||{}).textContent = fmt(balance);
        (document.getElementById('part_balance2') ||{}).textContent = fmt(balance);
        (document.getElementById('part_due_date') ||{}).textContent = dueFmt;
        (document.getElementById('part_gross')    ||{}).textContent = fmt(masterGross);

        // Discount + Net Investment rows
        const dRow = document.getElementById('part_disc_row');
        const nRow = document.getElementById('part_net_row');
        if (totalDisc > 0) {
            if (dRow) dRow.style.display = '';
            if (nRow) nRow.style.display = '';
            (document.getElementById('part_disc')||{}).textContent = '− ' + fmt(totalDisc);
            (document.getElementById('part_net') ||{}).textContent = fmt(discountedTotal);
        } else {
            if (dRow) dRow.style.display = 'none';
            if (nRow) nRow.style.display = 'none';
        }
    }

    // 90-Day plan panel data
    if (selectedPlan === '90day') {
        // Discounted total = gross − discounts
        // Balance after Day 0 (₹99,000) = discounted total − ₹99,000
        // Day 45 = Day 90 = balance / 2
        const discountedTotal = Math.max(0, masterGross - totalDisc);
        const balance         = Math.max(0, discountedTotal - PLAN90_INITIAL);
        const tds90           = IS_FIRST_TIME_BROKER ? 0 : Math.round(PLAN90_INITIAL * TDS_RATE);
        (document.getElementById('p90_inst2')  ||{}).textContent = fmt(balance / 2);
        (document.getElementById('p90_inst3')  ||{}).textContent = fmt(balance / 2);
        (document.getElementById('p90_gross')  ||{}).textContent = fmt(masterGross);
        (document.getElementById('p90_balance')||{}).textContent = fmt(balance);
        (document.getElementById('p90_tds')    ||{}).textContent = '− ' + fmt(tds90);

        // Discount + Net Investment rows
        const dRow = document.getElementById('p90_disc_row');
        const nRow = document.getElementById('p90_net_row');
        if (totalDisc > 0) {
            if (dRow) dRow.style.display = '';
            if (nRow) nRow.style.display = '';
            (document.getElementById('p90_disc')||{}).textContent = '− ' + fmt(totalDisc);
            (document.getElementById('p90_net') ||{}).textContent = fmt(discountedTotal);
        } else {
            if (dRow) dRow.style.display = 'none';
            if (nRow) nRow.style.display = 'none';
        }
    }

    // Push net to the form for backend submission
    setV('f_amount_paid', net);

    // Update gateway Pay Now button amount
    const pgBtn = document.getElementById('pg-amount-display');
    if (pgBtn) pgBtn.textContent = '— ' + fmt(net);

    // Update Make Payment recap if Card 3 is visible
    updatePaymentRecap();
}

// ── Update the Make Payment card's recap section ─────────────────────────────
function updatePaymentRecap() {
    if (!document.getElementById('selected-plan-recap')) return;
    const planLabels = { full: 'Full Payment', emi: 'Company EMI', '90day': '90 Days Plan', part: 'Part Payment' };
    const { net } = calcNet();
    const totalSavings = roiDiscount + couponDiscount;

    (document.getElementById('recap-plan-name')||{}).textContent = planLabels[selectedPlan] || '—';
    (document.getElementById('recap-units')    ||{}).textContent = masterSoldUnits + ' unit' + (masterSoldUnits !== 1 ? 's' : '');
    (document.getElementById('recap-gross')    ||{}).textContent = fmt(masterGross);
    (document.getElementById('recap-pay-today')||{}).textContent = fmt(net);

    const savRow = document.getElementById('recap-savings-row');
    if (savRow) {
        if (totalSavings > 0) {
            savRow.style.display = '';
            (document.getElementById('recap-savings')||{}).textContent = '− ' + fmt(totalSavings);
        } else {
            savRow.style.display = 'none';
        }
    }
}

// ── Build mode cards ──────────────────────────────────────────────────────────
// ── Proceed to Card 3 (Make Payment) ──────────────────────────────────────────
function proceedToPayment() {
    // Sanity-check: a valid plan must be selected
    const tabEl = document.querySelector(`.plan-tab[data-plan="${selectedPlan}"]`);
    if (!tabEl || tabEl.classList.contains('disabled')) {
        if (window.Swal) {
            Swal.fire({ icon: 'warning', title: 'Select a Plan', text: 'Please select a valid payment plan to continue.' });
        } else {
            alert('Please select a valid payment plan to continue.');
        }
        return;
    }

    // Always Payment Gateway in the new flow
    selectedMode = 'gateway';

    // Map the chosen plan to a DB payment_method label
    const methodName = {
        full:    'Payment Gateway',
        emi:     'Company EMI - UPI',          // EMI online via gateway → use existing enum slot
        '90day': '90 Days Plan - UPI',         // 90-day online via gateway → existing enum slot
        part:    'Payment Gateway',            // part payment via gateway
    };
    const notesMap = {
        full:    'Full Payment via Payment Gateway (Razorpay)',
        emi:     'Company EMI down payment via Payment Gateway (Razorpay)',
        '90day': '90 Days Plan initial payment via Payment Gateway (Razorpay)',
        part:    'Part Payment booking amount via Payment Gateway (Razorpay)',
    };
    setV('f_payment_method', methodName[selectedPlan] || 'Payment Gateway');
    setV('f_notes',          notesMap[selectedPlan]   || 'Payment via Payment Gateway (Razorpay)');

    // Push current net to amount_paid
    const { net } = calcNet();
    setV('f_amount_paid', net);

    // Build PG T&C copy depending on plan
    const tcMap = {
        full:    'Full Payment via Payment Gateway. TDS @ 1% deducted at source. Transaction ID is captured automatically. Refunds (if any) only as per company refund policy.',
        emi:     'You are paying the EMI down payment + admin fee online via gateway. The 12-month EMI schedule begins from the next billing cycle. Default = forfeiture of paid amount.',
        '90day': 'You are paying the ₹99,000 initial via gateway. Day 45 (50%) and Day 90 (50%) instalments must be paid as per schedule. Missed instalments attract a penalty.',
        part:    'You are paying the ₹11,000 booking amount via gateway. The balance must be paid within 30 days. Non-payment forfeits the booking amount.',
    };
    const pgTc = document.getElementById('pg-tc-text');
    if (pgTc) pgTc.textContent = tcMap[selectedPlan] || tcMap.full;

    // Reset the gateway T&C checkbox
    const pgTerms = document.getElementById('terms-check-pg');
    if (pgTerms) pgTerms.checked = false;

    // Show the special "Confirm with Credit Note" box if coupon covers the full payable
    const cartValForPlan = (selectedPlan === 'emi')   ? emiAdvance() :
                           (selectedPlan === 'part')  ? 11000        :
                           (selectedPlan === '90day') ? PLAN90_INITIAL :
                           masterGross;
    const couponCovers = (couponDiscount >= cartValForPlan);
    const couponBox    = document.getElementById('coupon-fullpay-box');
    const modeSection  = document.getElementById('pay-mode-section');

    if (couponCovers) {
        // Hide the mode tiles and all three pay panels — only the coupon CTA shows
        if (couponBox)   couponBox.style.display   = 'block';
        if (modeSection) modeSection.style.display = 'none';
        ['gateway', 'bank', 'upi'].forEach(m => {
            const panel = document.getElementById('pay-panel-' + m);
            if (panel) panel.style.display = 'none';
        });
    } else {
        if (couponBox)   couponBox.style.display   = 'none';
        if (modeSection) modeSection.style.display = '';
        // Reset tile selection to "Pay Online" by default
        selectPayMode('gateway');
    }

    // Refresh recap section
    updatePaymentRecap();

    // Show Card 3 and scroll
    document.getElementById('payment-mode-col').style.display = 'block';
    document.getElementById('payment-mode-col').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

// ── Mode tile selector (Pay Online / Bank Transfer / UPI) ────────────────────
function selectPayMode(mode) {
    selectedMode = mode;

    // Toggle tile visual state
    document.querySelectorAll('#pay-mode-tiles .mode-tile').forEach(tile => {
        tile.classList.toggle('selected', tile.getAttribute('data-mode') === mode);
    });

    // Show only the matching panel
    ['gateway', 'bank', 'upi'].forEach(m => {
        const panel = document.getElementById('pay-panel-' + m);
        if (panel) panel.style.display = (m === mode) ? '' : 'none';
    });

    // Clear any stale state when switching modes — prevents accidentally
    // submitting a Bank txn ID with UPI selected, etc.
    if (mode !== 'bank') {
        const t = document.getElementById('inp_transid_bank');  if (t) t.value = '';
        const r = document.getElementById('inp_receipt_bank');  if (r) r.value = '';
        const c = document.getElementById('terms-check-bank');  if (c) c.checked = false;
    }
    if (mode !== 'upi') {
        const t = document.getElementById('inp_transid_upi');   if (t) t.value = '';
        const r = document.getElementById('inp_receipt_upi');   if (r) r.value = '';
        const c = document.getElementById('terms-check-upi');   if (c) c.checked = false;
    }
    if (mode !== 'gateway') {
        const c = document.getElementById('terms-check-pg');    if (c) c.checked = false;
    }
}

// ── Manual payment submit (Bank Transfer / UPI) ──────────────────────────────
function submitManualPayment(mode) {
    // Map mode → DOM ids and the value to write into f_payment_method
    const cfg = mode === 'bank'
        ? { transid: 'inp_transid_bank', receipt: 'inp_receipt_bank', terms: 'terms-check-bank',
            method:  'Bank Transfer',    notes:   'Payment via Bank Transfer',
            transidLabel: 'Bank Transaction / Reference ID' }
        : mode === 'upi'
        ? { transid: 'inp_transid_upi',  receipt: 'inp_receipt_upi',  terms: 'terms-check-upi',
            method:  'UPI',              notes:   'Payment via UPI',
            transidLabel: 'UPI Transaction ID' }
        : null;

    if (!cfg) { alert('Unknown payment mode: ' + mode); return; }

    const transidEl = document.getElementById(cfg.transid);
    const receiptEl = document.getElementById(cfg.receipt);
    const termsEl   = document.getElementById(cfg.terms);

    // ── Validation ────────────────────────────────────────────────────────────
    if (!termsEl || !termsEl.checked) {
        alert('Please accept the Terms & Conditions before submitting.');
        return;
    }
    if (!transidEl || !transidEl.value.trim()) {
        alert('Please enter the ' + cfg.transidLabel + '.');
        if (transidEl) transidEl.focus();
        return;
    }
    if (!receiptEl || !receiptEl.files || receiptEl.files.length === 0) {
        alert('Please upload your receipt / screenshot before submitting.');
        if (receiptEl) receiptEl.style.border = '2px solid red';
        return;
    }
    if (receiptEl.files[0].size > 5 * 1024 * 1024) {
        alert('File is too large! Maximum 5 MB allowed.');
        return;
    }

    // ── Wire fields into the hidden form ──────────────────────────────────────
    setV('f_transid',        transidEl.value.trim());
    setV('f_payment_method', cfg.method);
    setV('f_notes',          cfg.notes);

    // Move the file from the visible input into the hidden form's input so the
    // form POST carries it correctly.
    const dt = new DataTransfer();
    dt.items.add(receiptEl.files[0]);
    document.getElementById('f_payment_pic').files = dt.files;

    // Discount totals (ROI + Credit Note) — same pattern as the legacy submit
    const totalDisc = roiDiscount + couponDiscount;
    setV('f_is_coupon',     totalDisc > 0 ? '1' : '0');
    setV('f_coupon_amount', totalDisc > 0 ? totalDisc.toFixed(2) : '0');

    // ── Show overlay and POST the form ────────────────────────────────────────
    const form = document.getElementById('paymentForm');
    if (form.dataset.submitted === 'true') return;   // double-click guard
    form.dataset.submitted = 'true';

    const overlay = document.getElementById('payment-processing-overlay');
    if (overlay) {
        overlay.classList.remove('d-none');
        overlay.classList.add('show');
        const t = document.getElementById('overlay-title');
        const s = document.getElementById('overlay-subtitle');
        if (t) t.textContent = 'Submitting Your Payment…';
        if (s) s.textContent = 'Please wait while we record your transaction.';
    }

    form.submit();
}

// Hide Card 3 and let the user pick a different plan
function backToPlans() {
    document.getElementById('payment-mode-col').style.display = 'none';
    document.getElementById('payment-panel-col').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

// ── Submit when Credit Note covers the full payable (no online payment needed) ──
function submitCouponPayment() {
    const code = document.getElementById('inp_coupon_code').value.trim().toUpperCase();
    if (!code) { alert('Credit Note code missing. Please re-apply your code.'); return; }

    // Mark the form as a coupon-only transaction
    setV('f_is_coupon',      '1');
    setV('f_coupon_amount',   couponDiscount.toFixed(2));
    setV('f_payment_method', 'CouponCode');
    setV('f_notes',          'Full payment via Credit Note: ' + code);
    setV('f_transid',         code);

    // Net payable = 0
    setV('f_amount_paid', 0);

    const form = document.getElementById('paymentForm');
    if (form.dataset.submitted === 'true') return;
    form.dataset.submitted = 'true';

    document.getElementById('overlay-title').textContent    = 'Confirming Your Purchase';
    document.getElementById('overlay-subtitle').textContent = 'Please do not close or refresh this page…';
    document.getElementById('payment-processing-overlay').classList.remove('d-none');
    document.getElementById('payment-processing-overlay').classList.add('show');
    form.submit();
}

// ════════════════════════════════════════════════════════════════════════
//  PAYMENT GATEWAY — Razorpay Integration
// ════════════════════════════════════════════════════════════════════════

// Promise that resolves once Razorpay's checkout.js is loaded.
// We lazy-load on first click so the script isn't a blocking asset on page load.
let _rzpScriptPromise = null;
function loadRazorpayScript() {
    if (_rzpScriptPromise) return _rzpScriptPromise;
    _rzpScriptPromise = new Promise((resolve, reject) => {
        if (typeof window.Razorpay !== 'undefined') { resolve(); return; }
        const s = document.createElement('script');
        s.src = 'https://checkout.razorpay.com/v1/checkout.js';
        s.async = true;
        s.onload  = () => resolve();
        s.onerror = () => { _rzpScriptPromise = null; reject(new Error('Failed to load Razorpay')); };
        document.head.appendChild(s);
    });
    return _rzpScriptPromise;
}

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
    document.getElementById('overlay-subtitle').textContent = 'Please wait while we connect to Razorpay.';

    const { net } = calcNet();
    const csrf    = document.querySelector('input[name^="csrf_"]');
    const fd      = new FormData();

    fd.append('amount',            Math.round(net).toString());
    fd.append('sold_units',        masterSoldUnits);
    fd.append('project_id',        '1');
    fd.append('is_registration',   paymentType === 'registration' ? '1' : '0');
    fd.append('roi_code',          document.getElementById('f_roi_code').value);
    fd.append('roi_discount',      document.getElementById('f_roi_discount').value);
    fd.append('coupon_amount',     document.getElementById('f_coupon_amount').value);
    fd.append('brokerorinvestor',  USER_TYPE);
    fd.append('upgradeToInvestor', document.getElementById('f_upgradeToInvestor').value);
    fd.append('apinv',             document.getElementById('f_apinv').value);
    if (csrf) fd.append(csrf.name, csrf.value);

    let result;
    try {
        const r = await fetch('<?= site_url('payments/initiate-gateway') ?>', {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body: fd
        });
        result = await r.json();
    } catch (e) {
        overlay.classList.remove('show'); overlay.classList.add('d-none');
        alert('Network error. Please check your connection and try again.');
        return;
    }

    // Refresh CSRF
    if (result && result.csrf) {
        const el = document.querySelector(`input[name="${result.csrf.csrf_token_name}"]`);
        if (el) el.value = result.csrf.csrf_hash;
    }

    if (!result || !result.success || !result.order_id) {
        overlay.classList.remove('show'); overlay.classList.add('d-none');

        // Special-case: server detected a price change since the page loaded.
        // Offer a one-click refresh.
        if (result && result.price_changed) {
            if (window.Swal) {
                Swal.fire({
                    icon: 'info',
                    title: 'Price Updated',
                    html:  result.message + '<br><br><small class="text-muted">' +
                           (result.new_unit_price
                                ? 'New per-unit price: ₹' + Number(result.new_unit_price).toLocaleString('en-IN', {minimumFractionDigits:2, maximumFractionDigits:2})
                                : '') + '</small>',
                    confirmButtonText: 'Refresh Page',
                    showCancelButton:  true,
                    cancelButtonText:  'Cancel',
                }).then(res => {
                    if (res.isConfirmed) window.location.reload();
                });
            } else {
                if (confirm(result.message + '\n\nClick OK to refresh the page.')) {
                    window.location.reload();
                }
            }
            return;
        }

        const msg = (result && result.message) ? result.message : 'Could not initiate payment. Please try again.';

        // If the server included debug info (non-production only), show it as
        // a small footnote so the dev/admin sees the exact gateway response.
        let debugStr = '';
        if (result && result.debug) {
            debugStr = (typeof result.debug === 'string')
                ? result.debug
                : JSON.stringify(result.debug);
        }

        if (window.Swal) {
            Swal.fire({
                icon:  'error',
                title: 'Payment Error',
                text:  msg,
                footer: debugStr ? '<small class="text-muted">' + debugStr + '</small>' : undefined,
            });
        } else {
            alert('Error: ' + msg + (debugStr ? '\n\n' + debugStr : ''));
        }
        return;
    }

    // ── Load Razorpay checkout.js, then open the modal ───────────────────
    document.getElementById('overlay-title').textContent    = 'Opening Razorpay Checkout…';
    document.getElementById('overlay-subtitle').textContent = 'Please complete the payment in the popup window.';

    try {
        await loadRazorpayScript();
    } catch (e) {
        overlay.classList.remove('show'); overlay.classList.add('d-none');
        alert('Could not load Razorpay. Please check your network and try again.');
        return;
    }

    const csrfNow = document.querySelector('input[name^="csrf_"]');

    // Same-site verification helper — POSTs the Razorpay triplet back to our
    // server via fetch() (which carries the session cookie), then navigates
    // based on the JSON response. This avoids the cross-site callback_url
    // which would drop the session cookie and log the user out.
    async function verifyRazorpayPayment(rzpResp) {
        // Update the overlay so the user sees something while we verify
        document.getElementById('overlay-title').textContent    = 'Verifying Payment…';
        document.getElementById('overlay-subtitle').textContent = 'Please wait, do not close this window.';

        const csrfEl = document.querySelector('input[name^="csrf_"]');
        const vfd    = new FormData();
        vfd.append('razorpay_order_id',   rzpResp.razorpay_order_id   || '');
        vfd.append('razorpay_payment_id', rzpResp.razorpay_payment_id || '');
        vfd.append('razorpay_signature',  rzpResp.razorpay_signature  || '');
        if (csrfEl) vfd.append(csrfEl.name, csrfEl.value);

        let vRes;
        try {
            const r = await fetch('<?= site_url('payments/gateway-callback') ?>', {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
                body: vfd
            });
            vRes = await r.json();
        } catch (e) {
            overlay.classList.remove('show'); overlay.classList.add('d-none');
            alert('Could not verify payment. If money was deducted, please contact support with your payment ID: '
                + (rzpResp.razorpay_payment_id || 'N/A'));
            return;
        }

        // Refresh CSRF
        if (vRes && vRes.csrf) {
            const el = document.querySelector(`input[name="${vRes.csrf.csrf_token_name}"]`);
            if (el) el.value = vRes.csrf.csrf_hash;
        }

        if (vRes && vRes.success) {
            // Success — navigate the BROWSER same-site so flash banner appears.
            window.location.href = vRes.redirect || '<?= site_url('payments/acknowledge') ?>';
        } else {
            overlay.classList.remove('show'); overlay.classList.add('d-none');
            const msg = (vRes && vRes.message) ? vRes.message : 'Payment verification failed.';
            if (window.Swal) {
                Swal.fire({
                    icon: 'error',
                    title: 'Payment Verification Failed',
                    html:  '<p>' + msg + '</p>',
                }).then(() => {
                    if (vRes && vRes.redirect) window.location.href = vRes.redirect;
                });
            } else {
                alert(msg);
                if (vRes && vRes.redirect) window.location.href = vRes.redirect;
            }
        }
    }

    const options = {
        key:        result.key_id,
        amount:     result.amount,        // already in paise from server
        currency:   result.currency || 'INR',
        order_id:   result.order_id,
        name:       result.name        || 'Grand Sapphire Infratech',
        description:result.description || 'Investment Purchase',
        prefill: {
            name:    result.prefill_name    || '',
            email:   result.prefill_email   || '',
            contact: result.prefill_contact || '',
        },
        notes: {
            sale_id: result.sale_id || '',
        },
        theme: { color: '#304FFE' },

        // SAME-SITE verification flow: when the user pays, Razorpay calls
        // this handler in the parent page. We then POST to our server via
        // fetch() so the session cookie is sent (cross-site POSTs from
        // checkout.razorpay.com would drop the cookie and log the user out).
        handler: function (rzpResp) {
            verifyRazorpayPayment(rzpResp);
        },

        // If the user closes the modal, hide our overlay so they can retry.
        modal: {
            ondismiss: function () {
                overlay.classList.remove('show');
                overlay.classList.add('d-none');
            },
            confirm_close: true,
        },
    };

    try {
        const rzp = new Razorpay(options);
        rzp.on('payment.failed', function (resp) {
            overlay.classList.remove('show'); overlay.classList.add('d-none');
            const reason = (resp && resp.error && resp.error.description)
                ? resp.error.description
                : 'Payment was not completed.';
            if (window.Swal) {
                Swal.fire({
                    icon: 'error',
                    title: 'Payment Failed',
                    html:  '<p>' + reason + '</p><p class="small text-muted mt-2">Please try again or use a different payment method.</p>',
                });
            } else {
                alert('Payment failed: ' + reason);
            }
        });
        rzp.open();
    } catch (e) {
        overlay.classList.remove('show'); overlay.classList.add('d-none');
        alert('Could not open the payment window. Please try again.');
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

            // Swap Apply → Remove
            document.getElementById('btn_apply_roi').style.display  = 'none';
            document.getElementById('btn_remove_roi').style.display = '';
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

// Remove an applied Discount Code and recalculate
function removeRoi() {
    roiDiscount = 0;
    setV('f_roi_code', ''); setV('f_roi_discount', '0'); setV('f_roi_percent', '0');

    const inp = document.getElementById('inp_roi_code');
    inp.value = '';
    inp.readOnly = false;

    const fb = document.getElementById('roi-feedback');
    fb.textContent = '';
    fb.className = 'feedback-msg';

    document.getElementById('s_roi_pct').textContent = '0';

    // Swap Remove → Apply
    document.getElementById('btn_remove_roi').style.display = 'none';
    document.getElementById('btn_apply_roi').style.display  = '';

    refreshSummary();
}

// ── Credit Note ───────────────────────────────────────────────────────────────
async function applyCoupon() {
    const code       = document.getElementById('inp_coupon_code').value.trim().toUpperCase();
    const feedbackEl = document.getElementById('coupon-feedback');

    // The amount the coupon needs to cover — matches the actual payable for each plan
    const cartVal = selectedPlan === 'emi'   ? emiAdvance()  :
                    selectedPlan === 'part'  ? 11000         :
                    selectedPlan === '90day' ? PLAN90_INITIAL :
                    masterGross;   // full payment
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

            // Lock the input + swap Apply → Remove
            document.getElementById('inp_coupon_code').readOnly = true;
            document.getElementById('btn_apply_coupon').style.display  = 'none';
            document.getElementById('btn_remove_coupon').style.display = '';

            // If the coupon covers the full payable for this plan, prepare a coupon-only submission
            if (couponDiscount >= cartVal) {
                setV('f_transid',        code);
                setV('f_payment_method', 'CouponCode');
                setV('f_notes',          'Full payment via Credit Note: ' + code);

                try {
                    const file = await makeCouponFile(code);
                    const dt   = new DataTransfer(); dt.items.add(file);
                    document.getElementById('f_payment_pic').files = dt.files;
                } catch(e) { console.error(e); }
            }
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

// Remove an applied Credit Note and recalculate
function removeCoupon() {
    couponDiscount = 0;
    setV('f_is_coupon', '0');
    setV('f_coupon_amount', '0');

    const inp = document.getElementById('inp_coupon_code');
    inp.value = '';
    inp.readOnly = false;

    const fb = document.getElementById('coupon-feedback');
    fb.textContent = '';
    fb.className = 'feedback-msg';

    // Swap Remove → Apply
    document.getElementById('btn_remove_coupon').style.display = 'none';
    document.getElementById('btn_apply_coupon').style.display  = '';

    // Reset coupon-related form fields if they were set during full-coupon flow
    // — only clear them if no real txn ID has been entered yet.
    const transidEl = document.getElementById('f_transid');
    if (transidEl && transidEl.value && /^[A-Z]/i.test(transidEl.value)) {
        // If transid currently equals the coupon code we just removed, clear it
        // (The coupon flow set f_transid = code; manual flows set numeric txn IDs.)
        setV('f_transid', '');
    }

    // Restore default payment_method/notes for the active plan
    const methodName = {
        full:    'Payment Gateway',
        emi:     'Company EMI - UPI',
        '90day': '90 Days Plan - UPI',
        part:    'Payment Gateway',
    };
    const notesMap = {
        full:    'Full Payment via Payment Gateway (Razorpay)',
        emi:     'Company EMI down payment via Payment Gateway (Razorpay)',
        '90day': '90 Days Plan initial payment via Payment Gateway (Razorpay)',
        part:    'Part Payment booking amount via Payment Gateway (Razorpay)',
    };
    setV('f_payment_method', methodName[selectedPlan] || 'Payment Gateway');
    setV('f_notes',          notesMap[selectedPlan]   || 'Payment via Payment Gateway (Razorpay)');

    // Clear the auto-attached coupon image
    try {
        const dt = new DataTransfer();
        document.getElementById('f_payment_pic').files = dt.files;
    } catch(e) { /* ignore */ }

    // If Card 3 is currently visible, refresh it (the credit-note-fullpay box state may flip)
    const card3 = document.getElementById('payment-mode-col');
    if (card3 && card3.style.display !== 'none') {
        const couponBox = document.getElementById('coupon-fullpay-box');
        const pgBox     = document.querySelector('#payment-mode-col .pg-box');
        if (couponBox) couponBox.style.display = 'none';
        if (pgBox)     pgBox.style.display     = '';
    }

    refreshSummary();
}

// ── Final Submit ────────────────────────────────────────────────────────────
// In the new flow, all online payments go through `initiateGatewayPayment()`
// and full Credit Note coverage goes through `submitCouponPayment()`.
// `submitPayment()` is preserved as a no-op for backward compatibility only.
function submitPayment() {
    console.warn('submitPayment() is deprecated — use initiateGatewayPayment() or submitCouponPayment().');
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