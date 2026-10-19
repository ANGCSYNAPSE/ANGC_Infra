<?= view('layouts/header'); ?>

    <link href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css')?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="<?= base_url('assets/js/config.js');?>"></script>

    <style>
        /* ─────────────────────────────────────────
           Page Layout & Steps
        ───────────────────────────────────────── */
        #page-loader { position: absolute; top: 50%; left: 50%; transform: translate(-50%,-50%); text-align: center; }

        .step-card {
            border: none; border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,.08);
            overflow: hidden; background: #fff;
            transition: opacity 0.3s ease;
        }
        .step-header {
            background: #304FFE; /* Solid blue header as per screenshot */
            padding: 18px 20px; display: flex; align-items: center; gap: 12px;
        }
        .step-header h5 { font-size: 1rem; font-weight: 700; color: #fff; margin: 0; }
        .step-icon { color: #fff; font-size: 1.1rem; }

        /* Unit Price Display */
        .unit-price-display { background: #f0f4ff; border-radius: 12px; padding: 14px 16px; margin-bottom: 16px; }
        .unit-price-display .label { font-size: 0.75rem; font-weight: 600; color: #6c757d; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 4px; }
        .unit-price-display .value { font-size: 1.6rem; font-weight: 700; color: #304FFE; }
        
        /* Stepper */
        .qty-stepper { display: flex; align-items: center; border: 1px solid #e0e7ff; border-radius: 10px; overflow: hidden; background: #fff; }
        .qty-stepper button { 
            width: 48px; height: 48px; border: none; background: #f0f4ff; color: #304FFE; font-weight: bold; font-size: 1.2rem; cursor: pointer;
        }
        .qty-stepper input { flex: 1; border: none; text-align: center; font-weight: 700; font-size: 1.1rem; height: 48px; outline: none; }

        /* Plan Tiles */
        .plan-tile {
            border: 2px solid #eef1ff; border-radius: 12px; padding: 12px 6px;
            cursor: pointer; transition: all 0.2s; text-align: center; position: relative; height: 100%;
        }
        .plan-tile:hover { border-color: #304FFE; background: #f8faff; }
        .plan-tile.selected { border-color: #304FFE; background: #f0f4ff; box-shadow: 0 4px 12px rgba(48,79,254,0.1); }
        .plan-tile i { font-size: 1rem; color: #aab; margin-bottom: 4px; display: block; }
        .plan-tile.selected i { color: #304FFE; }
        .plan-tile .plan-name { font-size: 0.72rem; font-weight: 700; color: #444; line-height: 1.2; }
        .plan-tile.selected .plan-name { color: #304FFE; }

        /* Detailed Plan Boxes */
        .plan-info-box { border-radius: 10px; padding: 12px 14px; margin-top: 12px; font-size: 0.78rem; }
        .plan-info-box .pi-title { font-weight: 700; font-size: 0.8rem; margin-bottom: 8px; }
        .plan-info-box .pi-cols { display: flex; gap: 8px; }
        .plan-info-box .pi-col { flex: 1; background: rgba(255,255,255,.8); border-radius: 8px; padding: 8px 6px; text-align: center; }
        .plan-info-box .pi-col .pi-label { color: #888; font-size: 0.68rem; margin-bottom: 2px; }
        .plan-info-box .pi-col .pi-val { font-weight: 700; font-size: 0.8rem; }

        /* Payment Summary Details */
        .sum-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px dashed #f0f0f0; }
        .sum-row:last-child { border-bottom: none; }
        .sum-label { font-size: 0.82rem; color: #6c757d; }
        .sum-val { font-size: 0.85rem; font-weight: 600; }
        .sum-total { 
            background: #f0fdf9; border-radius: 12px; 
            padding: 16px; margin-top: 12px; display: flex; justify-content: space-between; align-items: center;
        }
        .sum-total .label { font-weight: 700; color: #0d7a5f; font-size: 0.82rem; text-transform: uppercase; }
        .sum-total .val { font-size: 1.4rem; font-weight: 800; color: #198754; }

        /* Apply Discount Section (Restored to Screenshot 120021) */
        .discount-wrap {
            background: #fafafa;
            border: 1px solid #efefef;
            border-radius: 12px;
            padding: 16px;
            margin-top: 16px;
        }
        .discount-wrap .section-title {
            font-size: 0.72rem; font-weight: 700; color: #aaa;
            text-transform: uppercase; letter-spacing: 0.07em; margin-bottom: 12px;
        }
        .discount-input-row { margin-bottom: 12px; }
        .discount-input-row:last-child { margin-bottom: 0; }
        .discount-input-row label {
            font-size: 0.8rem; font-weight: 600; margin-bottom: 6px; display: block;
        }
        .discount-input-row .input-group .form-control {
            font-size: 0.85rem; border-radius: 8px 0 0 8px !important; border-color: #dde; padding: 8px 12px;
        }
        .discount-input-row .input-group .btn {
            font-size: 0.8rem; font-weight: 600; border-radius: 0 8px 8px 0 !important; padding: 0 16px;
        }

        /* Locked Summary Box (Screenshot 115822) */
        .locked-summary-box { background: #f0f4ff; border-radius: 12px; padding: 14px 16px; margin-bottom: 12px; }
        .locked-summary-box .locked-row { display: flex; justify-content: space-between; font-size: 0.85rem; margin-bottom: 6px; }
        .locked-summary-box .locked-row:last-child { margin-bottom: 0; }
        .locked-summary-box .locked-label { color: #6c757d; }
        .locked-summary-box .locked-val { font-weight: 700; }
        .btn-change-units {
            background: #848d99; color: #fff; border: none; border-radius: 10px; padding: 12px;
            width: 100%; font-weight: 700; font-size: 0.95rem; display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-change-units:hover { background: #717b88; color: #fff; }

        /* Mode Tiles */
        .mode-tile {
            border: 2px solid #eef1ff; border-radius: 12px; padding: 15px 5px;
            text-align: center; cursor: pointer; transition: all 0.2s; background: #fff;
        }
        .mode-tile:hover { border-color: #304FFE; }
        .mode-tile.selected { border-color: #304FFE; background: #f0f4ff; }
        .mode-tile i { font-size: 1.4rem; color: #aab; margin-bottom: 6px; display: block; }
        .mode-tile.selected i { color: #304FFE; }
        .mode-tile span { font-size: 0.72rem; font-weight: 700; color: #444; }

        /* ─────────────────────────────────────────
           Transaction Details Styling (Restored)
        ───────────────────────────────────────── */
        .txn-section-title {
            font-size: 0.75rem; font-weight: 700; color: #aaa;
            text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 14px;
            display: flex; align-items: center; gap: 8px;
        }

        /* Bank detail box (Screenshot 120923) */
        .bene-bank-card {
            background: #f0f7ff; border: 1px solid #d0e5ff; border-radius: 12px; padding: 16px; margin-bottom: 16px;
        }
        .bene-header { display: flex; align-items: center; gap: 8px; font-weight: 700; color: #304FFE; font-size: 0.85rem; margin-bottom: 12px; }
        .bene-grid { display: grid; grid-template-columns: 60px 1fr; row-gap: 4px; font-size: 0.82rem; }
        .bene-label { color: #888; }
        .bene-val { font-weight: 700; color: #333; }

        /* UPI detail box (Screenshot 120933) */
        .bene-upi-card {
            background: #f0faf4; border: 1px solid #c9eada; border-radius: 12px; padding: 16px; margin-bottom: 16px; text-align: center;
        }
        .upi-header { display: flex; align-items: center; justify-content: center; gap: 8px; font-weight: 700; color: #198754; font-size: 0.85rem; margin-bottom: 12px; }
        .upi-qr-img { width: 120px; border: 1px solid #eee; border-radius: 8px; background: #fff; padding: 4px; margin-bottom: 12px; }
        .upi-copy-wrap { display: flex; max-width: 240px; margin: 0 auto; gap: 4px; }
        .upi-copy-wrap .form-control { border-radius: 8px !important; text-align: center; font-weight: 600; font-size: 0.8rem; }

        /* Buttons */
        .btn-action {
            background: linear-gradient(135deg, #304FFE, #5574ff);
            color: #fff; border: none; border-radius: 10px; padding: 12px;
            width: 100%; font-weight: 600; font-size: 0.9rem; transition: opacity 0.2s;
        }
        .btn-action:hover { opacity: 0.9; color: #fff; }
        .btn-submit-payment {
            background: linear-gradient(135deg, #198754, #28a86c);
            color: #fff; border: none; border-radius: 10px; padding: 13px;
            width: 100%; font-weight: 700; font-size: 0.95rem; margin-top: 8px;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }

        /* Overlays */
        #payment-processing-overlay {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,.75); z-index: 9999; flex-direction: column;
            align-items: center; justify-content: center; color: #fff; text-align: center;
        }
        #payment-processing-overlay.show { display: flex; }

        .blink-warning {
            animation: blinker 1.5s linear infinite; background: #fff5f5; border: 1px solid #fcc;
            padding: 8px; border-radius: 8px; font-size: 0.7rem; color: #dc3545; margin-top: 10px;
        }
        @keyframes blinker { 50% { opacity: 0.5; } }

        .feedback-msg { font-size: 0.75rem; margin-top: 4px; min-height: 1.2em; }
        .text-ok { color: #198754; font-weight: 600; }
        .text-err { color: #dc3545; font-weight: 600; }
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
                    $isBroker          = ($brokerinvestor === 'Broker');
                    $hasPaidInitial    = ($previousPurchase === 'YES');
                    $partialPayAllowed = !empty($isPartialPayAllowed) && $isPartialPayAllowed == 1;
                    $isFirstTimeBroker = $isBroker && !$hasPaidInitial;
                ?>

                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box">
                            <h4 class="page-title">Unit Purchase Dashboard</h4>
                        </div>
                    </div>
                </div>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                <?php endif; ?>

                <!-- Page Loader -->
                <div id="page-loader">
                    <div class="spinner-border text-primary" role="status"></div>
                    <p class="mt-2 text-muted">Synchronizing current inventory & pricing...</p>
                </div>

                <!-- Redesigned Step-by-Step Flow -->
                <div id="main-content" style="display:none;">
                    <div class="row g-4 align-items-start">

                        <!-- STEP 1: UNIT SELECTION -->
                        <div class="col-lg-3">
                            <div class="step-card card">
                                <div class="step-header">
                                    <div class="step-icon"><i class="fas fa-cubes"></i></div>
                                    <h5>Select Units</h5>
                                </div>
                                <div class="card-body">
                                    <?php if ($isFirstTimeBroker): ?>
                                        <div class="alert alert-warning p-2 small mb-3">
                                            <strong>Broker Activation Required</strong><br>
                                            Please pay the registration fee (₹5,100) to activate your account.
                                        </div>
                                        <div class="unit-price-display">
                                            <div class="label">Registration Fee</div>
                                            <div class="value">₹5,100.00</div>
                                        </div>
                                        <button class="btn-action" onclick="goRegistration()">Proceed to Activation</button>
                                    <?php else: ?>
                                        <div id="step1-active">
                                            <div class="unit-price-display">
                                                <div class="label">Price Per Unit</div>
                                                <div class="value">₹<span id="unit_cost_display">0.00</span></div>
                                                <input type="hidden" id="unit_cost">
                                                <input type="hidden" id="max_at_current_price">
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label small fw-bold text-muted">Quantity</label>
                                                <div class="qty-stepper">
                                                    <button type="button" onclick="changeQty(-1)">−</button>
                                                    <input type="number" id="proj_units" min="1" value="1" oninput="calculateTotal()">
                                                    <button type="button" onclick="changeQty(1)">+</button>
                                                </div>
                                                <div class="mt-2"><span class="badge bg-soft-danger text-danger p-1 px-2" id="avl_text"><i class="fas fa-info-circle me-1"></i> 0 Left</span></div>
                                            </div>

                                            <button class="btn-action" onclick="lockUnits()">Confirm Units <i class="fas fa-chevron-right ms-1"></i></button>
                                        </div>

                                        <div id="step1-locked" style="display:none;">
                                            <div class="locked-summary-box">
                                                <div class="locked-row">
                                                    <span class="locked-label">Units</span>
                                                    <span class="locked-val" id="locked_qty_label">0 units</span>
                                                </div>
                                                <div class="locked-row">
                                                    <span class="locked-label">Amount</span>
                                                    <span class="locked-val text-success" id="locked_amount_label">₹0.00</span>
                                                </div>
                                            </div>
                                            <button class="btn-change-units" onclick="unlockUnits()">
                                                <i class="fas fa-pencil-alt"></i> Change Units
                                            </button>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- STEP 2: PAYMENT PLAN & SUMMARY -->
                        <div class="col-lg-5" id="step2-container" style="display:none;">
                            <div class="step-card card">
                                <div class="step-header">
                                    <div class="step-icon"><i class="fas fa-receipt"></i></div>
                                    <h5>Choose a Plan</h5>
                                </div>
                                <div class="card-body">
                                    <label class="form-label small fw-bold text-muted mb-2">CHOOSE A PLAN</label>
                                    <div class="row g-2 mb-4" id="plan-grid">
                                        <!-- Plans injected by JS -->
                                    </div>

                                    <div class="payment-breakdown p-3 bg-white rounded-3 border">
                                        <div class="sum-row">
                                            <span class="sum-label">Gross Amount</span>
                                            <span class="sum-val" id="s_gross">₹0.00</span>
                                        </div>
                                        <div class="sum-row d-none" id="s_roi_row">
                                            <span class="sum-label" style="color:#6f42c1;">ROI Discount (<span id="s_roi_pct">0</span>%)</span>
                                            <span class="sum-val" style="color:#6f42c1;" id="s_roi_amt">- ₹0.00</span>
                                        </div>
                                        <div class="sum-row d-none" id="s_coupon_row">
                                            <span class="sum-label text-success">Credit Note</span>
                                            <span class="sum-val text-success" id="s_coupon_amt">- ₹0.00</span>
                                        </div>
                                        <div class="sum-row" id="s_tds_row">
                                            <span class="sum-label">TDS (1%)</span>
                                            <span class="sum-val text-danger" id="s_tds">- ₹0.00</span>
                                        </div>
                                        <div class="sum-row d-none" id="s_emi_fee_row">
                                            <span class="sum-label">Admin Fee</span>
                                            <span class="sum-val text-warning" id="s_emi_fee">+ ₹0.00</span>
                                        </div>

                                        <div class="sum-total">
                                            <span class="label" id="net-label">Amount Payable Now</span>
                                            <span class="val" id="s_net">₹0.00</span>
                                        </div>
                                    </div>

                                    <!-- Plan Detail Information -->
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
                                            </tbody>
                                        </table>
                                        <div class="blink-warning mt-2"><i class="fas fa-exclamation-triangle me-1"></i>EMI default = forfeiture of paid amount</div>
                                    </div>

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
                                    </div>

                                    <div id="plan-part-box" class="plan-info-box d-none" style="background:#fff8e1;border:1px solid #ffe082;">
                                        <div class="pi-title" style="color:#d97706;"><i class="fas fa-hand-holding-usd me-1"></i>Part Payment Plan</div>
                                        <div class="pi-cols">
                                            <div class="pi-col">
                                                <div class="pi-label">Pay Now</div>
                                                <div class="pi-val" style="color:#d97706;">₹11,000</div>
                                            </div>
                                            <div class="pi-col">
                                                <div class="pi-label">Balance</div>
                                                <div class="pi-val text-success" id="part_balance">—</div>
                                            </div>
                                            <div class="pi-col">
                                                <div class="pi-label">Due By</div>
                                                <div class="pi-val" style="color:#d97706;" id="part_due_date">—</div>
                                            </div>
                                        </div>
                                        <div class="blink-warning mt-2"><i class="fas fa-exclamation-triangle me-1"></i>Non-payment forfeits booking amount</div>
                                    </div>

                                    <!-- Apply Discount -->
                                    <div class="discount-wrap">
                                        <div class="section-title">Apply Discount</div>
                                        <div class="discount-input-row roi-field-wrap">
                                            <label style="color:#6f42c1;"><i class="fas fa-chart-line me-1"></i> Discount Code</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" id="inp_roi_code" placeholder="Enter Discount Code">
                                                <button class="btn text-white" type="button" style="background:#6f42c1;" onclick="applyRoi()">Apply</button>
                                            </div>
                                            <div id="roi-feedback" class="feedback-msg"></div>
                                        </div>
                                        <div class="discount-input-row coupon-field-wrap">
                                            <label class="text-success"><i class="fas fa-tag me-1"></i> Credit Note Code</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" id="inp_coupon_code" placeholder="e.g. SAVE10">
                                                <button class="btn btn-outline-success" type="button" onclick="applyCoupon()">Apply</button>
                                            </div>
                                            <div id="coupon-feedback" class="feedback-msg"></div>
                                        </div>
                                    </div>

                                    <div id="proceed-to-payment-wrap" class="mt-3" style="display:none;">
                                        <button class="btn-action" onclick="showPaymentModes()">Proceed to Payment <i class="fas fa-credit-card ms-1"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- STEP 3: PAYMENT MODE & UPLOAD -->
                        <div class="col-lg-4" id="step3-container" style="display:none;">
                            <div class="step-card card">
                                <div class="step-header">
                                    <div class="step-icon"><i class="fas fa-wallet"></i></div>
                                    <h5>Payment Mode</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row g-2 mb-4">
                                        <div class="col-4">
                                            <div class="mode-tile" onclick="selectMode('upi')" data-mode="upi">
                                                <i class="fas fa-qrcode"></i><span>UPI</span>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="mode-tile" onclick="selectMode('bank')" data-mode="bank">
                                                <i class="fas fa-university"></i><span>Bank</span>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="mode-tile" onclick="selectMode('gateway')" data-mode="gateway">
                                                <i class="fas fa-credit-card"></i><span>Online</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="mode-manual-input" style="display:none;">
                                        <div class="txn-section-title"><i class="fas fa-file-invoice me-1"></i>Transaction Details</div>
                                        
                                        <!-- Bank detail card (Screenshot 120923) -->
                                        <div id="bene-bank-box" class="bene-bank-card d-none">
                                            <div class="bene-header"><i class="fas fa-university"></i> Pay via Bank Transfer</div>
                                            <div class="bene-grid">
                                                <div class="bene-label">Name</div>
                                                <div class="bene-val">Grand Sapphire Infratech Pvt Ltd</div>
                                                <div class="bene-label">Bank</div>
                                                <div class="bene-val">Kotak Bank · Civil Lines, Sec 15, Gurugram</div>
                                                <div class="bene-label">A/C</div>
                                                <div class="bene-val">1244300011</div>
                                                <div class="bene-label">IFSC</div>
                                                <div class="bene-val">KKBK0000299</div>
                                            </div>
                                        </div>

                                        <!-- UPI detail card (Screenshot 120933) -->
                                        <div id="bene-upi-box" class="bene-upi-card d-none">
                                            <div class="upi-header"><i class="fas fa-qrcode"></i> Pay via UPI</div>
                                            <img src="<?= site_url('assets/images/gsiplpay.png') ?>" class="upi-qr-img" alt="UPI QR">
                                            <div class="upi-copy-wrap">
                                                <input type="text" class="form-control" value="gsipl1@kotakpay" readonly>
                                                <button class="btn btn-light border" type="button" onclick="navigator.clipboard.writeText('gsipl1@kotakpay')"><i class="fas fa-copy"></i></button>
                                            </div>
                                        </div>

                                        <div class="mb-2">
                                            <label class="form-label small fw-bold" id="transid-label">Transaction / Reference ID</label>
                                            <input type="text" id="inp_transid_manual" class="form-control form-control-sm" placeholder="e.g. IMPS123456789">
                                            <div class="form-text small" id="transid-hint">Enter the transaction reference number</div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">Upload Receipt / Screenshot</label>
                                            <input type="file" id="inp_receipt_manual" class="form-control form-control-sm" accept="image/*,application/pdf">
                                            <div class="form-text small">JPG, PNG, PDF · Max 5 MB</div>
                                        </div>

                                        <div class="alert alert-light border p-2 small text-muted mb-3" id="tc-text">
                                            All transfers are subject to realization. TDS is deducted as per regulations.
                                        </div>

                                        <div class="form-check terms-check-wrap mb-3" style="background:#f0f4ff; border:1px solid #c7d2fe; border-radius:8px; padding:10px 12px 10px 36px;">
                                            <input class="form-check-input" type="checkbox" id="terms-check">
                                            <label class="form-check-label fw-bold text-primary" for="terms-check">I accept the Terms & Conditions.</label>
                                        </div>
                                        <button class="btn-submit-payment" onclick="submitPayment()">
                                            <i class="fas fa-check-circle"></i> Submit Payment
                                        </button>
                                    </div>

                                    <div id="mode-gateway-input" style="display:none;">
                                        <div class="text-center p-4 border rounded-3 bg-light">
                                            <i class="fas fa-lock fa-3x text-primary mb-3"></i>
                                            <h6 class="fw-bold">Secure Online Payment</h6>
                                            <p class="small text-muted">Redirecting to our payment partner for Card/UPI/Wallet processing.</p>
                                            <button class="btn-action" onclick="initiateGatewayPayment()">
                                                Pay <span id="pg_val"></span> Now
                                            </button>
                                        </div>
                                        <div class="form-check small mt-3">
                                            <input class="form-check-input" type="checkbox" id="terms-check-pg">
                                            <label class="form-check-label" for="terms-check-pg">I accept the Terms & Conditions</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Hidden Master Form -->
                <form id="paymentForm" method="post" action="<?= site_url('payments/createpayment') ?>" enctype="multipart/form-data" class="d-none">
                    <?= csrf_field() ?>
                    <input type="hidden" name="user_id" value="<?= $userId ?>">
                    <input type="hidden" name="sponsor" value="<?= $sponsor ?>">
                    <input type="hidden" name="project_id" value="1">
                    <input type="hidden" name="sold_units" id="f_sold_units">
                    <input type="hidden" name="amount_billed" id="f_amount_billed">
                    <input type="hidden" name="amount_paid" id="f_amount_paid">
                    <input type="hidden" name="brokerorinvestor" value="<?= $brokerinvestor ?>">
                    <input type="hidden" name="paymentMethod" id="f_payment_method">
                    <input type="hidden" name="transid" id="f_transid">
                    <input type="hidden" name="roi_code" id="f_roi_code">
                    <input type="hidden" name="roi_percent" id="f_roi_percent">
                    <input type="hidden" name="roi_discount_amount" id="f_roi_discount">
                    <input type="hidden" name="is_coupon" id="f_is_coupon" value="0">
                    <input type="hidden" name="coupon_applied_amount" id="f_coupon_amount" value="0">
                    <input type="hidden" name="notes" id="f_notes">
                    <input type="file" name="payment_pic" id="f_payment_pic">
                </form>

            </div>
        </div>
        <?= view('layouts/footer.php') ?>
    </div>
</div>

<div id="payment-processing-overlay">
    <div class="spinner-border text-light mb-3" style="width: 3rem; height: 3rem;"></div>
    <h4 id="overlay-title">Processing...</h4>
    <p id="overlay-subtitle">Please wait while we secure your transaction.</p>
</div>

<script src="<?=site_url("assets/js/vendor.min.js")?>"></script>
<script src="<?=site_url("assets/js/app.js")?>"></script>

<script>
"use strict";

let masterUnits = 1;
let masterGross = 0;
let unitPrice = 0;
let selectedPlan = 'full';
let selectedMode = null;
let roiDiscount = 0;
let couponDiscount = 0;
let isRegistrationFlow = <?= $isFirstTimeBroker ? 'true' : 'false' ?>;

jQuery(document).ready(() => {
    if (isRegistrationFlow) {
        masterGross = 5100;
        masterUnits = 0;
        jQuery('#page-loader').hide();
        jQuery('#main-content').show();
        goRegistration();
    } else {
        loadProject(1);
    }
});

function loadProject(id) {
    jQuery.ajax({
        url: '<?= site_url("properties/getproject/") ?>' + id,
        type: 'GET', dataType: 'json',
        success(res) {
            jQuery('#page-loader').hide();
            jQuery('#main-content').fadeIn();
            unitPrice = parseFloat(String(res.current_value).replace(/,/g, ''));
            document.getElementById('unit_cost').value = unitPrice;
            document.getElementById('unit_cost_display').textContent = unitPrice.toLocaleString('en-IN');
            document.getElementById('max_at_current_price').value = res.price_available_units;
            document.getElementById('avl_text').innerHTML = '<i class="fas fa-info-circle me-1"></i> ' + res.price_available_units + ' Left';
            calculateTotal();
        }
    });
}

function calculateTotal() {
    masterUnits = parseInt(document.getElementById('proj_units').value) || 1;
    const max = parseInt(document.getElementById('max_at_current_price').value) || 0;
    if (masterUnits > max) { masterUnits = max; document.getElementById('proj_units').value = max; }
    if (masterUnits < 1) { masterUnits = 1; document.getElementById('proj_units').value = 1; }
    masterGross = masterUnits * unitPrice;
}

function changeQty(d) {
    document.getElementById('proj_units').value = masterUnits + d;
    calculateTotal();
}

function lockUnits() {
    calculateTotal();
    document.getElementById('step1-active').style.display = 'none';
    document.getElementById('step1-locked').style.display = 'block';
    document.getElementById('locked_qty_label').textContent = masterUnits + ' units';
    document.getElementById('locked_amount_label').textContent = '₹' + masterGross.toLocaleString('en-IN', {minimumFractionDigits:2});
    document.getElementById('proj_units').disabled = true;
    
    document.getElementById('step2-container').style.display = 'block';
    buildPlanGrid();
    refreshSummary();
}

function unlockUnits() {
    document.getElementById('step1-active').style.display = 'block';
    document.getElementById('step1-locked').style.display = 'none';
    document.getElementById('proj_units').disabled = false;
    document.getElementById('step2-container').style.display = 'none';
    document.getElementById('step3-container').style.display = 'none';
}

function goRegistration() {
    selectedPlan = 'registration';
    document.getElementById('step2-container').style.display = 'block';
    refreshSummary();
}

function buildPlanGrid() {
    const plans = [
        { id: 'full', name: 'Full Payment', icon: 'fas fa-money-bill-wave' },
        { id: 'emi',  name: 'Company EMI',  icon: 'fas fa-calendar-alt' }
    ];
    if (masterUnits >= 5) plans.push({ id: '90day', name: '90-Day Plan', icon: 'fas fa-clock' });
    <?php if ($partialPayAllowed): ?> plans.push({ id: 'part', name: 'Part Payment', icon: 'fas fa-hand-holding-usd' }); <?php endif; ?>

    const colClass = "col-4"; 
    document.getElementById('plan-grid').innerHTML = plans.map(p => `
        <div class="${colClass}">
            <div class="plan-tile ${selectedPlan === p.id ? 'selected' : ''}" onclick="selectPlan('${p.id}')">
                <i class="${p.icon}"></i>
                <div class="plan-name">${p.name}</div>
            </div>
        </div>
    `).join('');
}

function selectPlan(id) {
    selectedPlan = id;
    document.querySelectorAll('.plan-tile').forEach(t => t.classList.remove('selected'));
    buildPlanGrid();
    refreshSummary();
    
    document.getElementById('proceed-to-payment-wrap').style.display = 'block';
    document.getElementById('step3-container').style.display = 'none';
}

function showPaymentModes() {
    document.getElementById('step3-container').style.display = 'block';
    document.getElementById('step3-container').scrollIntoView({ behavior: 'smooth' });
    
    // Default select UPI tab when payment modes card is displayed
    selectMode('upi');
}

function refreshSummary() {
    let tds = 0; let net = 0; let fee = 0;
    const afterDisc = masterGross - roiDiscount - couponDiscount;

    document.getElementById('emi-plan-box').classList.add('d-none');
    document.getElementById('plan90-box').classList.add('d-none');
    document.getElementById('plan-part-box').classList.add('d-none');
    document.getElementById('s_tds_row').classList.remove('d-none');

    if (selectedPlan === 'registration') {
        net = 5100; tds = 0;
        document.getElementById('s_tds_row').classList.add('d-none');
    } else if (selectedPlan === 'full') {
        tds = afterDisc * 0.01; net = afterDisc - tds;
    } else if (selectedPlan === 'emi') {
        const adv = 30000 * masterUnits;
        fee = (masterUnits <= 4) ? (3000 * masterUnits) : (masterGross * 0.02);
        tds = adv * 0.01; net = adv - tds + fee;
        
        document.getElementById('emi-plan-box').classList.remove('d-none');
        document.getElementById('emi_plan_gross').textContent = '₹' + afterDisc.toLocaleString('en-IN');
        document.getElementById('emi_plan_advance').textContent = '₹' + adv.toLocaleString('en-IN');
        const loan = Math.max(0, afterDisc - adv);
        document.getElementById('emi_plan_loan').textContent = '₹' + loan.toLocaleString('en-IN');
        const interest = loan * 0.12;
        document.getElementById('emi_plan_interest').textContent = '₹' + interest.toLocaleString('en-IN');
        const monthly = (loan + interest) / 12;
        document.getElementById('emi_plan_monthly').textContent = '₹' + monthly.toLocaleString('en-IN', {maximumFractionDigits:0});
        document.getElementById('emi_plan_procfee').textContent = '₹' + fee.toLocaleString('en-IN');

    } else if (selectedPlan === '90day') {
        tds = 99000 * 0.01; net = 99000 - tds;
        document.getElementById('plan90-box').classList.remove('d-none');
        const balance = Math.max(0, afterDisc - 99000);
        document.getElementById('p90_inst2').textContent = '₹' + (balance / 2).toLocaleString('en-IN');
        document.getElementById('p90_inst3').textContent = '₹' + (balance / 2).toLocaleString('en-IN');

    } else if (selectedPlan === 'part') {
        net = 11000; tds = 0;
        document.getElementById('plan-part-box').classList.remove('d-none');
        const balance = Math.max(0, masterGross - 11000);
        const dueDate = new Date(); dueDate.setDate(dueDate.getDate() + 30);
        document.getElementById('part_balance').textContent = '₹' + balance.toLocaleString('en-IN');
        document.getElementById('part_due_date').textContent = dueDate.toLocaleDateString('en-IN', { day:'2-digit', month:'short', year:'numeric' });
    }

    document.getElementById('s_gross').textContent = '₹' + masterGross.toLocaleString('en-IN', {minimumFractionDigits:2});
    document.getElementById('s_tds').textContent = '- ₹' + tds.toLocaleString('en-IN', {minimumFractionDigits:2});
    document.getElementById('s_net').textContent = '₹' + net.toLocaleString('en-IN', {minimumFractionDigits:2});
    document.getElementById('pg_val').textContent = '₹' + net.toLocaleString('en-IN', {minimumFractionDigits:2});

    const roiRow = document.getElementById('s_roi_row');
    if (roiDiscount > 0) {
        roiRow.classList.remove('d-none');
        document.getElementById('s_roi_amt').textContent = '- ₹' + roiDiscount.toLocaleString('en-IN', {minimumFractionDigits:2});
    } else { roiRow.classList.add('d-none'); }

    const cpRow = document.getElementById('s_coupon_row');
    if (couponDiscount > 0) {
        cpRow.classList.remove('d-none');
        document.getElementById('s_coupon_amt').textContent = '- ₹' + couponDiscount.toLocaleString('en-IN', {minimumFractionDigits:2});
    } else { cpRow.classList.add('d-none'); }

    const feeRow = document.getElementById('s_emi_fee_row');
    if (fee > 0) {
        feeRow.classList.remove('d-none');
        document.getElementById('s_emi_fee').textContent = '+ ₹' + fee.toLocaleString('en-IN', {minimumFractionDigits:2});
    } else { feeRow.classList.add('d-none'); }
}

function selectMode(m) {
    selectedMode = m;
    document.querySelectorAll('.mode-tile').forEach(t => t.classList.toggle('selected', t.dataset.mode === m));
    
    if (m === 'gateway') {
        document.getElementById('mode-manual-input').style.display = 'none';
        document.getElementById('mode-gateway-input').style.display = 'block';
    } else {
        document.getElementById('mode-manual-input').style.display = 'block';
        document.getElementById('mode-gateway-input').style.display = 'none';
        
        // Show correct detail card based on mode
        document.getElementById('bene-bank-box').classList.toggle('d-none', m !== 'bank');
        document.getElementById('bene-upi-box').classList.toggle('d-none', m !== 'upi');

        // Update labels/hints
        const transLabel = document.getElementById('transid-label');
        const transHint = document.getElementById('transid-hint');
        const tcText = document.getElementById('tc-text');

        if(m === 'bank') {
            transLabel.textContent = 'Bank Transaction ID';
            transHint.textContent = 'Enter your IMPS / NEFT / RTGS reference number';
            tcText.textContent = 'All bank transfers are subject to realization. TDS of 1% is deducted as per regulations. Transaction Reference ID is mandatory.';
        } else if(m === 'upi') {
            transLabel.textContent = 'UPI Transaction ID';
            transHint.textContent = 'Enter the 12-digit UPI transaction reference';
            tcText.textContent = 'UPI payments are instant and non-reversible. TDS is deducted at source. Transaction ID matching is required.';
        }
    }
}

async function applyRoi() {
    const code = document.getElementById('inp_roi_code').value.trim().toUpperCase();
    const feedback = document.getElementById('roi-feedback');
    if(!code) { feedback.textContent = "Please enter code."; feedback.className = "feedback-msg text-err"; return; }
    
    const csrf = document.querySelector('input[name^="csrf_"]');
    const fd = new FormData();
    fd.append('roi_code', code);
    fd.append('cart_value', masterGross);
    fd.append('sold_units', masterUnits);
    if (csrf) fd.append(csrf.name, csrf.value);

    try {
        const r = await fetch('<?= site_url('payments/applyroi') ?>', { 
            method:'POST', 
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body:fd 
        });
        const res = await r.json();
        refreshCsrf(res);
        if(res.success) {
            roiDiscount = (masterGross * res.roi_percent) / 100;
            document.getElementById('s_roi_pct').textContent = res.roi_percent;
            document.getElementById('f_roi_code').value = code;
            document.getElementById('f_roi_percent').value = res.roi_percent;
            document.getElementById('f_roi_discount').value = roiDiscount;
            feedback.textContent = "✓ Applied!";
            feedback.className = "feedback-msg text-ok";
            refreshSummary();
        } else {
            feedback.textContent = res.message;
            feedback.className = "feedback-msg text-err";
        }
    } catch(e) { console.error(e); }
}

async function applyCoupon() {
    const code = document.getElementById('inp_coupon_code').value.trim().toUpperCase();
    const feedback = document.getElementById('coupon-feedback');
    if(!code) { feedback.textContent = "Please enter code."; feedback.className = "feedback-msg text-err"; return; }

    const csrf = document.querySelector('input[name^="csrf_"]');
    const fd = new FormData();
    fd.append('coupon_code', code);
    fd.append('cart_value', masterGross);
    if (csrf) fd.append(csrf.name, csrf.value);

    try {
        const r = await fetch('<?= site_url('payments/applydisc') ?>', { 
            method:'POST', 
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body:fd 
        });
        const res = await r.json();
        refreshCsrf(res);
        if(res.success) {
            couponDiscount = parseFloat(res.discount_amount);
            document.getElementById('f_is_coupon').value = '1';
            document.getElementById('f_coupon_amount').value = couponDiscount;
            feedback.textContent = "✓ Applied!";
            feedback.className = "feedback-msg text-ok";
            refreshSummary();
        } else {
            feedback.textContent = res.message;
            feedback.className = "feedback-msg text-err";
        }
    } catch(e) { console.error(e); }
}

function submitPayment() {
    if(!document.getElementById('terms-check').checked) { alert('Please accept Terms & Conditions'); return; }
    const tid = document.getElementById('inp_transid_manual').value;
    if(!tid) { alert('Please enter Transaction ID'); return; }
    
    document.getElementById('f_sold_units').value = masterUnits;
    document.getElementById('f_amount_billed').value = masterGross;
    document.getElementById('f_amount_paid').value = parseFloat(document.getElementById('s_net').textContent.replace(/[₹,]/g,''));
    document.getElementById('f_payment_method').value = selectedPlan.toUpperCase() + ' - ' + selectedMode.toUpperCase();
    document.getElementById('f_transid').value = tid;

    const fileInp = document.getElementById('inp_receipt_manual');
    if(!fileInp.files[0]) { alert('Please upload payment receipt'); return; }
    
    const dt = new DataTransfer();
    dt.items.add(fileInp.files[0]);
    document.getElementById('f_payment_pic').files = dt.files;

    document.getElementById('payment-processing-overlay').classList.add('show');
    document.getElementById('paymentForm').submit();
}

async function initiateGatewayPayment() {
    if(!document.getElementById('terms-check-pg').checked) { alert('Please accept Terms & Conditions'); return; }
    document.getElementById('payment-processing-overlay').classList.add('show');
    
    const csrf = document.querySelector('input[name^="csrf_"]');
    const fd = new FormData();
    fd.append('amount', parseFloat(document.getElementById('s_net').textContent.replace(/[₹,]/g,'')));
    fd.append('sold_units', masterUnits);
    fd.append('project_id', 1);
    fd.append('roi_code', document.getElementById('f_roi_code').value);
    if (csrf) fd.append(csrf.name, csrf.value);

    try {
        const r = await fetch('<?= site_url('payments/initiate-gateway') ?>', { 
            method:'POST', 
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body:fd 
        });
        const res = await r.json();
        refreshCsrf(res);
        if(res.success && res.redirect_url) window.location.href = res.redirect_url;
        else { alert(res.message); document.getElementById('payment-processing-overlay').classList.remove('show'); }
    } catch(e) { console.error(e); }
}

function refreshCsrf(result) {
    if (!result?.csrf) return;
    const el = document.querySelector(`input[name="${result.csrf.csrf_token_name}"]`);
    if (el) el.value = result.csrf.csrf_hash;
}
</script>
</body>
</html>