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

        /* Fee/Free badge under each mode tile */
        .mode-fee {
            display: inline-block;
            margin-top: 4px;
            padding: 2px 7px;
            font-size: 0.62rem;
            font-style: normal;
            font-weight: 700;
            letter-spacing: 0.02em;
            border-radius: 6px;
            line-height: 1.4;
        }
        .fee-charge {
            color: #b91c1c;
            background: #fee2e2;
            border: 1px solid #fecaca;
        }
        .fee-free {
            color: #15803d;
            background: #dcfce7;
            border: 1px solid #bbf7d0;
        }
        .mode-tile.selected .fee-charge { background: #fef2f2; }
        .mode-tile.selected .fee-free   { background: #f0fdf4; }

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
           Manual-payment input fields (txn ID + receipt)
           Used in both Bank Transfer and UPI panels.
        ───────────────────────────────────────── */
        .mp-field {
            background: #ffffff;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            padding: 12px 14px 10px;
            margin-bottom: 12px;
            transition: border-color .15s, box-shadow .15s, background .15s;
        }
        .mp-field:focus-within {
            border-color: #4f46e5;
            background: #fafbff;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, .12);
        }
        .mp-field-label {
            display: flex; align-items: center;
            font-size: .68rem; font-weight: 700;
            letter-spacing: .06em; text-transform: uppercase;
            color: #64748b; margin-bottom: 6px;
        }
        .mp-field-label .mp-req { color: #dc2626; margin-left: 2px; }
        .mp-field-label .mp-ico { color: #4f46e5; margin-right: 7px; font-size: .82rem; }
        .mp-input {
            width: 100%; border: none; outline: none; background: transparent;
            padding: 2px 0; font-size: .95rem; font-weight: 600; color: #0f172a;
            font-family: 'Inter', 'Segoe UI', sans-serif;
        }
        .mp-input::placeholder { color: #94a3b8; font-weight: 400; }
        .mp-hint {
            font-size: .7rem; color: #64748b; margin-top: 6px;
        }

        /* Custom file uploader — replaces the native input[type=file] which
           renders inconsistently across browsers and breaks the visual flow. */
        .mp-file {
            position: relative;
            border: 1.5px dashed #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            padding: 16px 14px;
            margin-bottom: 12px;
            cursor: pointer;
            transition: border-color .15s, background .15s;
        }
        .mp-file:hover {
            border-color: #4f46e5;
            background: #eef2ff;
        }
        .mp-file.is-filled {
            border-color: #16a34a;
            border-style: solid;
            background: #f0fdf4;
        }
        .mp-file input[type=file] {
            position: absolute; inset: 0; opacity: 0; cursor: pointer;
        }
        .mp-file-inner {
            display: flex; align-items: center; gap: 12px;
        }
        .mp-file-icon {
            width: 38px; height: 38px; border-radius: 10px;
            background: #eef2ff; color: #4f46e5;
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem; flex-shrink: 0;
        }
        .mp-file.is-filled .mp-file-icon {
            background: #dcfce7; color: #16a34a;
        }
        .mp-file-text { flex: 1; min-width: 0; }
        .mp-file-title {
            font-size: .82rem; font-weight: 700; color: #0f172a;
            margin-bottom: 2px;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .mp-file-sub {
            font-size: .7rem; color: #64748b;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .mp-file-change {
            font-size: .68rem; font-weight: 700;
            color: #4f46e5; text-transform: uppercase; letter-spacing: .04em;
            padding: 6px 10px; border: 1px solid #c7d2fe; border-radius: 6px;
            background: #fff; flex-shrink: 0;
        }
        .mp-file:not(.is-filled) .mp-file-change { display: none; }
        .mp-file.is-filled .mp-file-cta { display: none; }
        .mp-file-cta {
            font-size: .72rem; color: #4f46e5; font-weight: 600;
        }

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
            margin-bottom: 10px;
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

                                <hr class="my-3" style="border-color:#f0f0f0;">

                                <!-- Locked summary (shown after Proceed to Payment) -->
                                <div id="locked-summary" style="display:none;" class="mb-3">
                                    <div style="background:#f0f4ff;border-radius:10px;padding:12px 14px;font-size:0.82rem;">
                                        <div class="d-flex justify-content-between mb-1">
                                            <span class="text-muted">Units</span>
                                            <strong id="locked_units">—</strong>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="text-muted">Per Unit</span>
                                            <strong id="locked_unit_cost">—</strong>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-baseline pt-2" style="border-top:1px dashed #c7d2fe;">
                                            <span class="text-muted">
                                                Total
                                                <small class="d-block text-muted" style="font-size:0.7rem;line-height:1;" id="locked_calc">—</small>
                                            </span>
                                            <strong class="text-success" id="locked_amount" style="font-size:0.95rem;">—</strong>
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
                            <input type="hidden" name="plan_name"               id="f_plan_name" value="">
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
                                        <div class="plan-tab active" data-plan="part" onclick="selectPlan('part')" id="plan-tab-part">
                                            <i class="fas fa-hand-holding-usd"></i>
                                            <span class="plan-tab-title">Part Payment</span>
                                            <span class="plan-tab-sub">Initial + 30 days</span>
                                        </div>
                                        <div class="plan-tab" data-plan="emi" onclick="selectPlan('emi')" id="plan-tab-emi">
                                            <i class="fas fa-building"></i>
                                            <span class="plan-tab-title">Company Instl.</span>
                                            <span class="plan-tab-sub">12 Instl. · 12% flat</span>
                                        </div>
                                        <div class="plan-tab" data-plan="90day" onclick="selectPlan('90day')" id="plan-tab-90day">
                                            <i class="fas fa-calendar-check"></i>
                                            <span class="plan-tab-title">90 Days Plan</span>
                                            <span class="plan-tab-sub">₹91,000 today · 45+45</span>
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
                                            TDS (1% of Net Investment)
                                            <small class="d-block fw-normal text-muted" style="font-size:0.68rem;">Paid separately by you · not deducted</small>
                                        </span>
                                        <span class="sum-val" id="s_tds" style="color:#0d9ac0;">—</span>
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

                                    <!-- PART PAYMENT PANEL — default active -->
                                    <div class="plan-panel active" id="panel-part">
                                        <div class="plan-info-box" style="background:#fff8e1;border:1px solid #ffe082;">
                                            <div class="pi-title" style="color:#d97706;"><i class="fas fa-hand-holding-usd me-1"></i>Part Payment Plan</div>
                                            <div class="pi-cols">
                                                <div class="pi-col">
                                                    <div class="pi-label">Pay Today</div>
                                                    <div class="pi-val" style="color:#d97706;" id="part_initial">—</div>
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
                                                        <td style="padding:5px 6px;color:#6c757d;">Initial Payment (Today)</td>
                                                        <td style="padding:5px 6px;font-weight:700;text-align:right;color:#d97706;" id="part_initial2">—</td>
                                                    </tr>
                                                    <tr style="border-bottom:1px solid #ffe082;">
                                                        <td style="padding:5px 6px;color:#6c757d;">Balance Payable</td>
                                                        <td style="padding:5px 6px;font-weight:700;text-align:right;color:#198754;" id="part_balance2">—</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="padding:5px 6px;color:#6c757d;">TDS Amount <small class="d-block text-muted" style="font-size:0.7rem;">1% of Net Investment · paid separately by user</small></td>
                                                        <td style="padding:5px 6px;font-weight:700;text-align:right;color:#0d9ac0;" id="part_tds">—</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="plan-terms-box">
                                            <strong>Terms &amp; Conditions:</strong>
                                            <ul>
                                                <!-- <li>Initial Payment by qty: <strong>1–3u: ₹21,000 · 4–6u: ₹31,000 · 7+ units: ₹91,000</strong>.</li> -->
                                                <li>Pay the initial amount today to hold your unit(s).</li>
                                                <li>Balance must be paid within <strong>30 days</strong>.</li>
                                                <li><strong>TDS Amount</strong> is calculated at <strong>1% of the Net Investment</strong> (Gross − Discount). <strong>TDS is paid separately by the user as a self-assessment</strong> — it is NOT deducted from any payment and NOT added to any payment. The user submits TDS to the tax authority directly and notifies the company via the dashboard.</li>
                                            </ul>
                                        </div>
                                        <div class="blink-warning mt-1"><i class="fas fa-exclamation-triangle me-1"></i>Missed instalments attract a penalty</div>
                                    </div>

                                    <!-- COMPANY INSTALMENT PANEL -->
                                    <div class="plan-panel" id="panel-emi">
                                        <div class="plan-info-box" style="background:#e8f7ff;border:1px solid #b8e0f7;">
                                            <div class="pi-title text-info mb-2"><i class="fas fa-building me-1"></i>Company Instl. Breakdown</div>
                                            <table class="w-100" style="font-size:0.78rem;border-collapse:collapse;">
                                                <tbody>
                                                    <tr style="border-bottom:1px solid #cde8f5;">
                                                        <td style="padding:5px 6px;color:#6c757d;width:55%;">Gross Payment</td>
                                                        <td style="padding:5px 6px;font-weight:700;text-align:right;" id="emi_plan_gross">—</td>
                                                    </tr>
                                                    <tr style="border-bottom:1px solid #cde8f5;display:none;" id="emi_plan_disc_row">
                                                        <td style="padding:5px 6px;color:#6c757d;">Discount Applied</td>
                                                        <td style="padding:5px 6px;font-weight:700;text-align:right;color:#6f42c1;" id="emi_plan_disc">—</td>
                                                    </tr>
                                                    <tr style="border-bottom:1px solid #cde8f5;">
                                                        <td style="padding:5px 6px;color:#6c757d;">Initial Payment / Down Payment <small class="d-block text-muted" style="font-size:0.7rem;">payable today via gateway</small></td>
                                                        <td style="padding:5px 6px;font-weight:800;text-align:right;color:#0d9ac0;font-size:0.92rem;" id="emi_plan_dp">—</td>
                                                    </tr>
                                                    <tr style="border-bottom:1px solid #cde8f5;">
                                                        <td style="padding:5px 6px;color:#6c757d;">Balance Amount</td>
                                                        <td style="padding:5px 6px;font-weight:700;text-align:right;" id="emi_plan_balance">—</td>
                                                    </tr>
                                                    <tr style="border-bottom:1px solid #cde8f5;">
                                                        <td style="padding:5px 6px;color:#6c757d;">RoI @ 12% per annum</td>
                                                        <td style="padding:5px 6px;font-weight:700;text-align:right;color:#dc3545;" id="emi_plan_roi">—</td>
                                                    </tr>
                                                    <tr style="border-bottom:1px solid #cde8f5;">
                                                        <td style="padding:5px 6px;color:#6c757d;">Admin Charges <small class="d-block text-muted" style="font-size:0.7rem;" id="emi_plan_feebasis">—</small></td>
                                                        <td style="padding:5px 6px;font-weight:700;text-align:right;color:#d97706;" id="emi_plan_procfee">—</td>
                                                    </tr>
                                                    <tr style="border-bottom:2px solid #0d9ac0;background:#e0f2fe;">
                                                        <td style="padding:7px 6px;color:#0c4a6e;font-weight:700;">Total Balance <small class="d-block text-muted" style="font-size:0.7rem;font-weight:400;">Balance + RoI + Admin</small></td>
                                                        <td style="padding:7px 6px;font-weight:800;text-align:right;color:#0c4a6e;font-size:0.95rem;" id="emi_plan_totalbal">—</td>
                                                    </tr>
                                                    <tr style="border-bottom:1px solid #cde8f5;background:#f0f9ff;">
                                                        <td style="padding:7px 6px;color:#0d9ac0;font-weight:700;">Instl. Amount <small class="d-block text-muted" style="font-size:0.7rem;font-weight:400;">12 equal monthly instalments</small></td>
                                                        <td style="padding:7px 6px;font-weight:800;text-align:right;color:#0d9ac0;font-size:1rem;" id="emi_plan_monthly">—</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="padding:5px 6px;color:#6c757d;">TDS Amount <small class="d-block text-muted" style="font-size:0.7rem;" id="emi_plan_tds_basis">1% of total paid · paid separately by user</small></td>
                                                        <td style="padding:5px 6px;font-weight:700;text-align:right;color:#dc3545;" id="emi_plan_tds">—</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                        <!-- Instalment schedule preview (first 3 rows; full list in PDF/modal) -->
                                        <div class="emi-schedule-box mt-2">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <strong style="font-size:0.82rem;color:#0c4a6e;"><i class="fas fa-calendar-alt me-1"></i>Instl. Schedule</strong>
                                                <button type="button" class="btn btn-sm btn-link p-0 text-decoration-none"
                                                        style="font-size:0.74rem;" onclick="toggleEmiSchedulePreview();" id="emi_sched_toggle">
                                                    Show all 12 →
                                                </button>
                                            </div>
                                            <div id="emi_sched_preview"
                                                 style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;font-size:0.74rem;max-height:200px;overflow-y:auto;">
                                                <table class="w-100 mb-0" style="border-collapse:collapse;" id="emi_sched_table">
                                                    <thead style="background:#f1f5f9;position:sticky;top:0;">
                                                        <tr>
                                                            <th style="padding:6px;text-align:left;color:#64748b;font-weight:600;width:24%;">#</th>
                                                            <th style="padding:6px;text-align:left;color:#64748b;font-weight:600;">Due Date</th>
                                                            <th style="padding:6px;text-align:right;color:#64748b;font-weight:600;">Amount</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="emi_sched_body">
                                                        <!-- populated by JS -->
                                                    </tbody>
                                                </table>
                                            </div>
                                            <button type="button" class="btn btn-sm btn-outline-primary w-100 mt-2"
                                                    style="font-size:0.78rem;" onclick="downloadEmiSchedule();" id="btn_download_emi_pdf">
                                                <i class="fas fa-file-pdf me-1"></i>Download Full Schedule (PDF)
                                            </button>
                                        </div>

                                        <div class="plan-terms-box mt-2">
                                            <strong>Terms &amp; Conditions:</strong>
                                            <ul>
                                                <!-- <li>Down Payment by qty: <strong>1–3u: ₹21,000 · 4–6u: ₹33,000 · 7+ units: ₹91,000</strong>.</li>
                                                <li>Admin Charges (already included in DP): <strong>₹3,000/unit (1–3u) · 2% of net (4+ units)</strong>.</li>
                                                <li>Balance Amount = Net Investment − Down Payment. RoI = Balance × 12%.</li> -->
                                                <li>Total Balance = Balance + RoI + Admin Charges. Repaid in <strong>12 equal monthly instalments</strong>.</li>
                                                <li>Instl. Amount = Total Balance ÷ 12.</li>
                                                <li><strong>TDS Amount</strong> is calculated at <strong>1% of the total amount paid</strong> by the user across the plan (Down Payment + all 12 Instl.). <strong>TDS is paid separately by the user as a self-assessment</strong> — it is NOT deducted from any Instl. and NOT added to the last Instl. Discounts automatically reduce the TDS base since they reduce the total paid.</li>
                                                <li><strong>Late payment penalty:</strong> 1% per day on the late Instl., for up to 15 days. After 15 days, the user account is <strong>deactivated and barred from re-entering the system</strong>; all paid amounts are forfeited.</li>
                                                <li><strong>Pricing validity:</strong> The unit cost shown applies only to a payment made today. If you return later, the per-unit cost may change as more units are sold across the project.</li>
                                            </ul>
                                        </div>
                                        <div class="blink-warning mt-2"><i class="fas fa-exclamation-triangle me-1"></i>Instl. default beyond 15 days = account deactivation + forfeiture</div>
                                    </div>

                                    <!-- 90 DAYS PLAN PANEL -->
                                    <div class="plan-panel" id="panel-90day">
                                        <div class="plan-info-box" style="background:#f3f0ff;border:1px solid #d4c8ff;">
                                            <div class="pi-title" style="color:#6f42c1;"><i class="fas fa-calendar-check me-1"></i>90-Day Payment Schedule</div>
                                            <div class="pi-cols">
                                                <div class="pi-col">
                                                    <div class="pi-label">Pay Now (Day 0)</div>
                                                    <div class="pi-val" style="color:#6f42c1;">₹91,000</div>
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
                                                        <td style="padding:5px 6px;font-weight:700;text-align:right;color:#6f42c1;">₹91,000</td>
                                                    </tr>
                                                    <tr style="border-bottom:1px solid #d4c8ff;">
                                                        <td style="padding:5px 6px;color:#6c757d;">Balance After Day 0</td>
                                                        <td style="padding:5px 6px;font-weight:700;text-align:right;" id="p90_balance">—</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="padding:5px 6px;color:#6c757d;">TDS Amount <small class="d-block text-muted" style="font-size:0.7rem;">1% of total paid · paid separately by user</small></td>
                                                        <td style="padding:5px 6px;font-weight:700;text-align:right;color:#dc3545;" id="p90_tds">—</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="plan-terms-box">
                                            <strong>Terms &amp; Conditions:</strong>
                                            <ul>
                                                <li>Available for purchases of <strong>10 units or more</strong>.</li>
                                                <li>Pay ₹91,000 today to confirm booking.</li>
                                                <li>50% of remaining balance due on Day 45.</li>
                                                <li>Final 50% balance due on Day 90.</li>
                                                <li>No interest charged. <strong>TDS Amount</strong> is calculated at <strong>1% of the total amount paid</strong> by the user across all 3 instalments. <strong>TDS is paid separately by the user as a self-assessment</strong> — it is NOT deducted from any instalment and NOT added to Day 90. Discounts automatically reduce the TDS base since they reduce the total paid.</li>
                                            </ul>
                                        </div>
                                        <div class="blink-warning"><i class="fas fa-exclamation-triangle me-1"></i>Missed instalments attract a penalty</div>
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
                                    <div class="bene-title" style="color:#304FFE;"><i class="fas fa-check-circle me-1"></i>Selected Plan: <span id="recap-plan-name">Part Payment</span></div>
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
                                                <em class="mode-fee fee-charge">Charges Apply</em>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="mode-tile" data-mode="bank" onclick="selectPayMode('bank')">
                                                <i class="fas fa-university"></i>
                                                <span>Bank Transfer</span>
                                                <em class="mode-fee fee-free">Free</em>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="mode-tile" data-mode="upi" onclick="selectPayMode('upi')">
                                                <i class="fas fa-qrcode"></i>
                                                <span>UPI</span>
                                                <em class="mode-fee fee-free">Free</em>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- ───────────────────────────────────────────────────────── -->
                                <!-- Shared Terms & Conditions — applies to ALL payment modes.  -->
                                <!-- Positioned BEFORE the active pay panel so users read and  -->
                                <!-- accept terms before they ever see the Pay Now / Submit    -->
                                <!-- button below. Scroll-gated: checkbox enables only after   -->
                                <!-- the user scrolls to the bottom of the terms. One checkbox -->
                                <!-- covers all modes since the legal terms are identical.     -->
                                <!-- Both manual-submit handlers (Bank / UPI) and the Razorpay -->
                                <!-- button read this single checkbox.                         -->
                                <!-- ───────────────────────────────────────────────────────── -->
                                <div class="tc-shared-wrap mb-3">
                                    <div class="mb-2">
                                        <div class="tc-scroll-wrap" id="tc-scroll" style="max-height:170px;overflow-y:auto;border:1px solid #cbd5e1;border-radius:8px;padding:10px 12px;background:#f8fafc;font-size:0.74rem;line-height:1.55;color:#334155;">
                                            <div id="tc-text" style="font-weight:600;color:#0f172a;margin-bottom:6px;">Please read all terms before proceeding. The acceptance checkbox below activates only after you have scrolled to the bottom.</div>
                                            <ol style="padding-left:18px;margin-bottom:0;">
                                                <li class="mb-1"><strong>Pricing validity:</strong> Per-unit cost shown on this page applies to a payment completed today. As more units sell across the project, the price may change. If you abandon this payment and return later, refresh the purchase page to see the current price.</li>
                                                <li class="mb-1"><strong>Payment processor (Online):</strong> Online payments are processed by Razorpay. We never store your card or bank credentials on our servers.</li>
                                                <li class="mb-1"><strong>Bank Transfer / UPI:</strong> Bank transfers are subject to realisation. UPI payments are instant and non-reversible. Transaction Reference ID and a clear receipt screenshot are mandatory for verification.</li>
                                                <li class="mb-1"><strong>TDS:</strong> Tax Deducted at Source @ 1% applies on the Net Investment (Gross − Discount) across all plans (Part Pay, 90-Day, and Company Instl.). <strong>TDS is paid separately by you as a self-assessment</strong> — it is not deducted from any payment and not added to any payment. You submit TDS to the tax authority directly and notify the company via the dashboard.</li>
                                                <li class="mb-1"><strong>Payment plan obligations:</strong> Once the down payment is recorded, the remaining balance must be paid as per the plan schedule (Part Pay: 30 days · 90-Day Plan: Day 45 + Day 90 · Company Instl.: 12 monthly instalments).</li>
                                                <li class="mb-1"><strong>Late instalment penalty:</strong> Late payment of any instalment attracts a penalty of 1% per day on the late instalment, applicable for up to 15 days.</li>
                                                <li class="mb-1"><strong>Account deactivation on default:</strong> If an instalment remains unpaid beyond 15 days, your user account will be deactivated and barred from re-entering the system. All amounts paid up to that point are forfeited.</li>
                                                <li class="mb-1"><strong>Land registry:</strong> Registry and possession formalities begin only after the entire plan amount has been cleared.</li>
                                                <li class="mb-1"><strong>Refunds:</strong> Refunds, if applicable, are processed only as per company refund policy and timelines.</li>
                                                <li class="mb-1"><strong>Transaction record:</strong> Your transaction reference (Razorpay payment ID for online, IMPS/NEFT/RTGS/UPI ID for manual) is captured. Keep your registered email and mobile up-to-date to receive payment confirmations.</li>
                                                <li class="mb-0"><strong>I understand:</strong> By accepting these terms I confirm I have reviewed the breakdown shown on the previous card and the payment plan I selected.</li>
                                            </ol>
                                        </div>
                                        <a href="#" class="text-primary small fw-semibold mt-1 d-inline-block"
                                           data-bs-toggle="modal" data-bs-target="#termsModal">
                                            View Full Terms &amp; Conditions
                                        </a>
                                    </div>
                                    <div id="tc-hint" class="text-muted small mb-1" style="font-size:0.72rem;">
                                        <i class="fas fa-arrow-down me-1"></i>Please scroll to the bottom of the terms above to enable acceptance.
                                    </div>
                                    <div class="form-check terms-check-wrap mb-3">
                                        <input class="form-check-input" type="checkbox" id="terms-check" disabled>
                                        <label class="form-check-label" for="terms-check">I have read and accept the Terms &amp; Conditions.</label>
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
                                        <div class="blink-warning mt-2"><i class="fas fa-exclamation-triangle me-1"></i>Credit Card EMI also available on Payment Gateway</div>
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

                                    <!-- Manual Transaction ID + Receipt -->
                                    <label class="mp-field" for="inp_transid_bank">
                                        <span class="mp-field-label">
                                            <i class="fas fa-hashtag mp-ico"></i>Bank Transaction / Reference ID
                                            <span class="mp-req">*</span>
                                        </span>
                                        <input type="text" class="mp-input manual-transid" id="inp_transid_bank" placeholder="e.g. IMPS123456789">
                                        <div class="mp-hint">Enter your IMPS / NEFT / RTGS reference number.</div>
                                    </label>

                                    <label class="mp-file" id="mp_file_bank" for="inp_receipt_bank">
                                        <input type="file" class="manual-receipt" id="inp_receipt_bank" accept="image/*,.pdf">
                                        <div class="mp-file-inner">
                                            <div class="mp-file-icon"><i class="fas fa-cloud-upload-alt"></i></div>
                                            <div class="mp-file-text">
                                                <div class="mp-file-title" id="mp_file_bank_title">Upload Receipt / Screenshot <span class="mp-req">*</span></div>
                                                <div class="mp-file-sub" id="mp_file_bank_sub">Click to choose · JPG, PNG, PDF · Max 5 MB</div>
                                            </div>
                                            <div class="mp-file-cta">Browse</div>
                                            <div class="mp-file-change">Change</div>
                                        </div>
                                    </label>

                                    <div class="form-text mb-3" style="font-size:0.74rem;color:#64748b;">
                                        <i class="fas fa-info-circle me-1"></i>Bank transfers are subject to realisation; Transaction Reference ID is mandatory for verification.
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

                                    <!-- Manual Transaction ID + Receipt -->
                                    <label class="mp-field" for="inp_transid_upi">
                                        <span class="mp-field-label">
                                            <i class="fas fa-hashtag mp-ico"></i>UPI Transaction ID
                                            <span class="mp-req">*</span>
                                        </span>
                                        <input type="text" class="mp-input manual-transid" id="inp_transid_upi" placeholder="e.g. 412345678901">
                                        <div class="mp-hint">Enter the 12-digit UPI transaction reference.</div>
                                    </label>

                                    <label class="mp-file" id="mp_file_upi" for="inp_receipt_upi">
                                        <input type="file" class="manual-receipt" id="inp_receipt_upi" accept="image/*,.pdf">
                                        <div class="mp-file-inner">
                                            <div class="mp-file-icon"><i class="fas fa-cloud-upload-alt"></i></div>
                                            <div class="mp-file-text">
                                                <div class="mp-file-title" id="mp_file_upi_title">Upload Receipt / Screenshot <span class="mp-req">*</span></div>
                                                <div class="mp-file-sub" id="mp_file_upi_sub">Click to choose · JPG, PNG, PDF · Max 5 MB</div>
                                            </div>
                                            <div class="mp-file-cta">Browse</div>
                                            <div class="mp-file-change">Change</div>
                                        </div>
                                    </label>

                                    <div class="form-text mb-3" style="font-size:0.74rem;color:#64748b;">
                                        <i class="fas fa-info-circle me-1"></i>UPI payments are instant and non-reversible; the 12-digit Transaction ID must match for verification.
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
const BROKER_REG_MAX_COUPON = 5000;   // Max coupon discount on broker reg fee — user always pays at least ₹100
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
let selectedPlan    = 'part';       // 'part' (1–3 units) | 'emi' (1–3 units) | '90day' (4+ units)
let selectedMode    = 'gateway';    // legacy var (kept for code compat) — always 'gateway' now
let roiDiscount     = 0;
let couponDiscount  = 0;

// Cached ROI code data after a successful applyRoi(). Holds the headline %
// and the three per-plan multipliers so the discount can be recomputed
// instantly when the user switches plan tabs (no extra server round-trip).
// Shape: { code, headlinePercent, multipliers: {part, '90day', emi} }
let roiCodeData     = null;

// ── Plan rules ────────────────────────────────────────────────────────────────
// Part Pay initial (pay today) is bracketed by qty, same shape as EMI's DP:
//   1–3 units → ₹21,000
//   4–6 units → ₹31,000
//   7+  units → ₹91,000
const partInitialPayment = (qty) => {
    if (qty <= 3) return 21000;
    if (qty <= 6) return 31000;
    return 91000;          // 7+ units
};
const partInitial     = () => partInitialPayment(masterSoldUnits);
const PART_DAYS       = 30;      // balance within 30 days
const PLAN90_INITIAL  = 91000;   // 90-day Plan (4+ units): pay today
const PLAN90_DAYS_45  = 45;      // 50% of balance at day 45
const PLAN90_DAYS_90  = 90;      // remaining at day 90
const EMI_TENURE      = 12;      // months
const EMI_RATE_FLAT   = 0.12;    // 12% flat per annum (one-shot since tenure = 1 yr)

// Plan eligibility (by qty). Source of truth — used to enable/disable tabs.
//   - Part Pay: any qty 1–10 (initial payment bracketed by qty)
//   - Company EMI: any qty 1–10
//   - 90-Day Plan: 4+ units
const planEligible = (plan, qty) => {
    if (qty < 1) return false;
    if (plan === 'part')  return qty >= 1;
    if (plan === 'emi')   return qty >= 1;
    if (plan === '90day') return qty >= 10;
    return false;
};

// ── Company EMI maths (any 1–10 units) ────────────────────────────────────────
//
// Per new spec, the EMI breakdown is:
//   Gross           = qty × unit_cost
//   Discount        = ROI + Credit Note
//   Net Investment  = Gross − Discount
//   DP              = bracketed qty (₹21k / ₹33k / ₹99k) — paid today via gateway
//                     (DP physically includes the admin fee, but for display
//                      we show admin as a separate line item per business rule)
//   Balance Amount  = Net Investment − DP
//   RoI Amount      = Balance × 12% (1-year flat rate, no compounding)
//   Admin Charges   = ₹3,000 × qty (1–3u) OR 2% × Net Investment (4+ units)
//   Total Balance   = Balance + RoI + Admin   ← repaid via 12 EMIs
//   EMI Amount      = Total Balance ÷ 12
//   TDS Amount      = 1% × (Gross + Admin + other charges)
//                     applied AFTER the last EMI is paid (separate settlement)
//                     [final formula confirmed by user — see emiTds() below]
//
// Late penalty: 1% per day on the late EMI for up to 15 days.
// After 15 days → account deactivated, all paid amounts forfeited.
const emiDownPayment = (qty) => {
    if (qty <= 3) return 21000;
    if (qty <= 6) return 33000;
    return 91000;       // 7+ units
};
const emiAdminFee = (qty, netInvestment) => {
    if (qty <= 3) return 3000 * qty;
    return Math.round(netInvestment * 0.02);
};

const emiNetGross   = () => Math.max(0, masterGross - roiDiscount - couponDiscount);
const emiDP         = () => emiDownPayment(masterSoldUnits);
const emiAdmin      = () => emiAdminFee(masterSoldUnits, emiNetGross());
const emiBalance    = () => Math.max(0, emiNetGross() - emiDP());
const emiInterest   = () => Math.round(emiBalance() * EMI_RATE_FLAT);
const emiTotalBal   = () => emiBalance() + emiInterest() + emiAdmin();
const emiMonthly    = () => emiTotalBal() / EMI_TENURE;

// TDS = 1% × (everything the user actually pays out of pocket)
//     = 1% × (DP + sum of 12 EMIs)
//     = 1% × (DP + Total Balance)
//     = 1% × (Net Investment + RoI + Admin)
// Discounts (ROI Discount + Credit Note) reduce Net Investment → reduce
// Balance → reduce RoI → reduce TDS automatically. Settled as a final
// settlement after the last EMI is paid (not on individual instalments).
const emiTds        = () => Math.round((emiDP() + emiTotalBal()) * TDS_RATE);

// Build the 12-EMI schedule as an array of { idx, dueDate (Date), label, amount }.
// First EMI is one calendar month after today, then monthly thereafter,
// with no skipping for holidays/fiscal breaks.
function emiBuildSchedule() {
    const total   = emiTotalBal();
    const monthly = emiMonthly();
    const today   = new Date();
    const rows    = [];
    // 12 equal EMIs; last EMI absorbs any rounding remainder so the sum
    // exactly equals Total Balance.
    let cumulative = 0;
    for (let i = 1; i <= EMI_TENURE; i++) {
        const due = new Date(today);
        due.setMonth(today.getMonth() + i);
        let amount = (i === EMI_TENURE)
            ? Math.round(total - cumulative)
            : Math.round(monthly);
        cumulative += amount;
        rows.push({
            idx:   i,
            dueDate: due,
            label: 'Instl. ' + i,
            amount,
        });
    }
    return rows;
}

const emiFmtDate = (d) => d.toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' });

// ── Tiny DOM helpers ──────────────────────────────────────────────────────────
const gel   = id => document.getElementById(id);
const fmt   = n  => '₹' + n.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
const safeNum = v => parseFloat(String(v).replace(/,/g, '')) || 0;
const setV  = (id, v) => { const e = gel(id); if (e) e.value = v; };
const showEl = id => { const e = gel(id); if (e) e.classList.remove('d-none'); };
const hideEl = id => { const e = gel(id); if (e) e.classList.add('d-none'); };

// ── Load project on ready ─────────────────────────────────────────────────────
jQuery(document).ready(() => {
    loadProject(1);
    // Wire scroll-to-bottom-then-enable for the SHARED T&C checkbox.
    // Single checkbox covers all three payment modes (Pay Online, Bank
    // Transfer, UPI) since the legal terms are identical across them.
    wireScrollGatedTcBox('tc-scroll', 'terms-check', 'tc-hint');

    // Wire the custom file uploaders (Bank Transfer + UPI receipt screenshots).
    // The native input[type=file] is invisible inside .mp-file; we mirror its
    // state into the visible label so the user sees filename + change CTA.
    wireMpFileUploader('inp_receipt_bank', 'mp_file_bank', 'mp_file_bank_title', 'mp_file_bank_sub');
    wireMpFileUploader('inp_receipt_upi',  'mp_file_upi',  'mp_file_upi_title',  'mp_file_upi_sub');
});

// Mirrors the selected file's name + size into the visible label of a
// custom file-uploader (.mp-file). Adds the .is-filled state so the box
// turns green and the "Browse" CTA flips to "Change".
function wireMpFileUploader(inputId, wrapId, titleId, subId) {
    const input = document.getElementById(inputId);
    const wrap  = document.getElementById(wrapId);
    const title = document.getElementById(titleId);
    const sub   = document.getElementById(subId);
    if (!input || !wrap || !title || !sub) return;

    const origTitle = title.innerHTML;
    const origSub   = sub.textContent;

    const fmtSize = (bytes) => {
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / 1024 / 1024).toFixed(2) + ' MB';
    };

    input.addEventListener('change', () => {
        const f = input.files && input.files[0];
        if (f) {
            wrap.classList.add('is-filled');
            title.textContent = f.name;
            sub.textContent   = f.type.toUpperCase().replace('IMAGE/', '') + ' · ' + fmtSize(f.size);
        } else {
            wrap.classList.remove('is-filled');
            title.innerHTML   = origTitle;
            sub.textContent   = origSub;
        }
    });
}

function loadProject(id) {
    jQuery.ajax({
        url: '<?= site_url("properties/getproject/") ?>' + id,
        type: 'GET', dataType: 'json',
        success(res) {
            jQuery('#page-loader').hide();
            jQuery('#main-content').fadeIn();
            if (!res || res.error) return;

            // ── Read the response (tier-aware) ────────────────────────────────
            // Returned fields:
            //   current_value, current_value_raw      — per-unit price (display + raw)
            //   units_left_at_current_step            — how many units at this price
            //   units_left_total                      — total inventory left
            //   price_promoted (bool)                 — true if price was promoted past
            //                                            an exhausted step (less than
            //                                            MAX_UNITS_PER_TXN units left)
            //   next_tier_price                       — only when price_promoted=true
            //   current_tier_label                    — diagnostic label for the active tier
            //   price_available_units                 — legacy alias for step-left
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

            // The cap value reported by the server is already the post-promotion
            // value: when the residual at the current price is < MAX_UNITS_PER_TXN,
            // the server promotes the price to the next step and reports MAX_UNITS_PER_TXN
            // (or total project headroom, whichever is lower) as the available lot.
            document.getElementById('max_at_current_price').value   = stepLeft;
            const totalLeftEl = document.getElementById('max_total_left');
            if (totalLeftEl) totalLeftEl.value = totalLeft;

            // ── "X Left" badge ────────────────────────────────────────────
            // Shows the lot the user can transact at the displayed price.
            // - Normal case: "494 Left" (units remaining in current 500-unit lot)
            // - Promoted case: "10 Left" at the next-tier price (residual + balance)
            document.getElementById('avl_text').textContent =
                stepLeft + (stepLeft === 1 ? ' Left' : ' Left');

            const pQty = document.getElementById('proj_units');
            if (pQty) {
                // Cap at min(MAX_UNITS_PER_TXN, server-reported stepLeft).
                // - Promoted: server reports MAX_UNITS_PER_TXN → cap = 10.
                // - Normal:   server reports residual in lot   → cap = residual.
                // - Near sold-out (< 10 total): server reports total headroom.
                const lotCap = Math.min(MAX_UNITS_PER_TXN, stepLeft);
                pQty.setAttribute('max', lotCap);
                // Default = full lot. User can decrease via − or typing,
                // cannot increase past lotCap (enforced by calculateTotal).
                pQty.value = Math.max(1, lotCap);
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
    const stepEl  = document.getElementById('max_at_current_price');
    const stepMax = parseInt(stepEl ? stepEl.value : '') || 0;

    // Hard cap = lower of (per-transaction cap, units-left-in-current-lot).
    // The user can only buy within the current 500-unit lot at this price.
    // Once the lot fills, the next request to the server returns the next
    // lot's price (per project_pricing_tiers) and a fresh 500-unit count.
    const hardMax = Math.min(MAX_UNITS_PER_TXN, stepMax > 0 ? stepMax : MAX_UNITS_PER_TXN);

    if (qty > hardMax) {
        qty = hardMax; pQty.value = hardMax;
        if (window.Swal) {
            const reachedTxn = (hardMax === MAX_UNITS_PER_TXN);
            const msg = reachedTxn
                ? `A maximum of ${MAX_UNITS_PER_TXN} units can be purchased per transaction. Place another order for additional units.`
                : `Only ${hardMax} unit${hardMax === 1 ? '' : 's'} left at the current price. Once this lot is sold, the next ${MAX_UNITS_PER_TXN}-unit lot will be priced at the next tier.`;
            Swal.fire({ icon: 'warning', title: 'Limit Reached', text: msg });
        }
    }
    if (qty < 1) { qty = 1; pQty.value = 1; }
}

function changeQty(delta) {
    const pQty = document.getElementById('proj_units');
    if (!pQty) return;
    // Empty input → treat as 0 so `+` lands on 1, not 2.
    const raw = pQty.value.trim();
    let qty   = raw === '' ? 0 : (parseInt(raw, 10) || 0);
    qty += delta;
    // Clamp BEFORE writing to the input so the +/− buttons silently respect
    // the per-transaction cap (no warning Swal on every increment past 10).
    const stepMax = parseInt(document.getElementById('max_at_current_price').value) || 0;
    const hardMax = Math.min(MAX_UNITS_PER_TXN, stepMax > 0 ? stepMax : MAX_UNITS_PER_TXN);
    if (qty > hardMax) qty = hardMax;
    if (qty < 1) qty = 1;
    pQty.value = qty;
    calculateTotal();
}

// ── Proceed from Card 1 → Card 2 (Select Plan) ───────────────────────────────
function goPayment(type) {
    paymentType = type;

    if (type === 'registration') {
        // ── Broker Registration flow ──────────────────────────────────────
        // Completely separate from unit-purchase: no plans, no units, no TDS,
        // no commissions. Fixed ₹5,100 fee, optional coupon (max ₹5,000 off).
        // We skip lockUnits()/setupPlanTabs() and route to dedicated handlers
        // because those functions read DOM elements (unit_cost, locked_units,
        // proj_units, plan tabs) that don't exist on the broker page.
        masterGross     = BROKER_REG_FEE;
        masterSoldUnits = 0;
        selectedPlan    = 'broker';     // sent to server as plan='broker'
        selectedMode    = 'gateway';
        roiDiscount     = 0;            // no ROI on registration
        couponDiscount  = 0;            // user may apply via the coupon UI

        // Populate hidden form base fields with registration-specific values
        setV('f_user_id',           '<?= $userId ?>');
        setV('f_sponsor',           '<?= $sponsor ?>');
        setV('f_project_id',        '1');
        setV('f_sold_units',        '0');
        setV('f_amount_billed',     BROKER_REG_FEE);
        setV('f_brokerorinvestor',  'Broker');
        setV('f_apinv',             '0');
        setV('f_upgradeToInvestor', '0');
        setV('f_is_registration',   '1');
        setV('f_plan',              'broker');
        setV('f_payment_method',    'Payment Gateway');
        setV('f_notes',             'Broker Registration');
        setV('f_amount_paid',       BROKER_REG_FEE);
        setV('f_roi_code',          '');
        setV('f_roi_discount',      '0');
        setV('f_roi_percent',       '0');
        setV('f_is_coupon',         '0');
        setV('f_coupon_amount',     '0');

        // Reset the coupon UI (ROI is hidden for registration)
        const inpCoup = document.getElementById('inp_coupon_code');
        const fbCoup  = document.getElementById('coupon-feedback');
        if (inpCoup) { inpCoup.value = ''; inpCoup.readOnly = false; }
        if (fbCoup)  fbCoup.textContent = '';
        const btnApplyCoup  = document.getElementById('btn_apply_coupon');
        const btnRemoveCoup = document.getElementById('btn_remove_coupon');
        if (btnApplyCoup)  btnApplyCoup.style.display  = '';
        if (btnRemoveCoup) btnRemoveCoup.style.display = 'none';

        // ROI is never applicable to registration — hide it. Coupon stays
        // visible (user can apply a registration discount up to ₹5,000).
        document.querySelectorAll('.roi-field-wrap').forEach(e => e.classList.add('d-none'));
        document.querySelectorAll('.coupon-field-wrap').forEach(e => e.classList.remove('d-none'));

        // Render the registration-specific summary card (skips plan tabs)
        renderRegistrationSummary();

        // Show the payment panel (Card 2). The user can apply a coupon here
        // and then click "Proceed to Payment" to surface Card 3 (gateway).
        const ppc = document.getElementById('payment-panel-col');
        if (ppc) ppc.style.display = 'block';
        const pmc = document.getElementById('payment-mode-col');
        if (pmc) pmc.style.display = 'none';   // gateway card surfaces on Proceed
        return;
    }

    // ── Unit-purchase flow (original code path) ───────────────────────────
    if (true) {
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

        // Hard cap = lower of (per-transaction cap, units left in current 500-unit lot).
        // Once the lot is exhausted, the next request to /properties/getproject
        // returns the next lot's price (per project_pricing_tiers).
        const stepMax = parseInt(document.getElementById('max_at_current_price').value) || 0;
        const hardMax = Math.min(MAX_UNITS_PER_TXN, stepMax > 0 ? stepMax : MAX_UNITS_PER_TXN);
        if (qty > hardMax) {
            if (window.Swal) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Quantity Too High',
                    text:  `Only ${hardMax} unit${hardMax === 1 ? '' : 's'} left at the current price. Once this lot is sold, the next ${MAX_UNITS_PER_TXN}-unit lot will be priced at the next tier.`,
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

    // ROI Discount: only visible when purchasing 4+ units (and not in registration flow)
    // Credit Note: available for any non-registration purchase (1+ units)
    //const showRoi    = (type !== 'registration') && (masterSoldUnits >= 4);
    const showRoi    = (type !== 'registration');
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

    // Decide which plan tabs are eligible. setupPlanTabs() also auto-selects
    // the first eligible plan (Part for 1–3 units, 90-day for 4+).
    setupPlanTabs();
    // Force the active tab/panel to reflect the resolved selectedPlan, in
    // case the user returned to Card 1 with stale UI state.
    activatePlanTabUI(selectedPlan);
    selectedMode = 'gateway';

    refreshSummary();
    lockUnits();

    // Show only Card 2 (plan selection) — Card 3 appears after Proceed to Payment
    document.getElementById('payment-panel-col').style.display = 'block';
    document.getElementById('payment-mode-col').style.display  = 'none';

    document.getElementById('payment-panel-col').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

// Decide which plan tabs are eligible based on user type / units / privileges
function setupPlanTabs() {
    const isReg  = paymentType === 'registration';
    const qty    = masterSoldUnits || 0;

    const tabEmi   = document.getElementById('plan-tab-emi');
    const tab90    = document.getElementById('plan-tab-90day');
    const tabPart  = document.getElementById('plan-tab-part');

    // Eligibility rules (updated):
    //   - Part Pay (1–3 units): always available within 1–3
    //   - Company EMI (1–3 units): always available within 1–3, except first-time broker
    //   - 90-Day Plan (10+ units): available for qty 10 and above
    //   - Registration flow (broker reg): no plans — flat ₹5,100 fee
    const showPart = !isReg && planEligible('part',  qty);
    const showEmi  = !isReg && planEligible('emi',   qty) && !IS_FIRST_TIME_BROKER;
    const show90   = !isReg && planEligible('90day', qty);

    if (tabPart) {
        tabPart.classList.toggle('disabled', !showPart);
        tabPart.style.display = showPart ? '' : 'none';
    }
    if (tabEmi) {
        tabEmi.classList.toggle('disabled', !showEmi);
        tabEmi.style.display = showEmi ? '' : 'none';
    }
    if (tab90) {
        tab90.classList.toggle('disabled', !show90);
        tab90.style.display = show90 ? '' : 'none';
    }

    // If the currently-selected plan isn't eligible for this qty, switch to
    // the first available eligible one. Order of preference: part, emi, 90day.
    const eligibleNow = { part: showPart, emi: showEmi, '90day': show90 };
    if (!eligibleNow[selectedPlan]) {
        const firstAvail = ['part', 'emi', '90day'].find(p => eligibleNow[p]);
        if (firstAvail) {
            selectedPlan = firstAvail;
            activatePlanTabUI(firstAvail);
            // The auto-switch changes the plan, so any applied ROI code needs
            // its discount re-derived for the new plan's multiplier.
            if (roiCodeData) recomputeRoiForPlan();
        }
    }

    // Adjust tabs grid layout based on visible count
    const visibleCount = document.querySelectorAll('.plan-tab:not([style*="display: none"])').length;
    const tabsRow = document.getElementById('plan-tabs-row');
    if (tabsRow) {
        if (visibleCount === 1) tabsRow.style.gridTemplateColumns = '1fr';
        else if (visibleCount === 2) tabsRow.style.gridTemplateColumns = 'repeat(2, 1fr)';
        else tabsRow.style.gridTemplateColumns = 'repeat(3, 1fr)';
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
    const planName = document.getElementById('f_plan_name');
    planName.value = plan;
    console.log(planName.value);
    selectedMode = 'gateway'; // legacy compat — always gateway in new flow

    activatePlanTabUI(plan);

    // Re-derive the ROI discount for the new plan. The same code can give a
    // different effective % per plan (e.g. ROI18 → 18% on Part/90-day but
    // 12% on Company Instl.). recomputeRoiForPlan() reads the cached
    // multipliers and calls refreshSummary() itself.
    if (roiCodeData) {
        recomputeRoiForPlan();
    }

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
    const fmtINR = (n) => Math.round(n).toLocaleString('en-IN');

    document.getElementById('locked_units').textContent     = qty + ' unit' + (qty !== 1 ? 's' : '');
    document.getElementById('locked_unit_cost').textContent = '₹' + fmtINR(price);
    document.getElementById('locked_calc').textContent      = qty + ' × ₹' + fmtINR(price);
    document.getElementById('locked_amount').textContent    = '₹' + fmtINR(gross);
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

    selectedPlan   = 'part';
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

    // For registration (broker reg fee = ₹5,100 flat) — handled below.
    // For all unit-purchase plans, today's payment is the plan's initial:
    //   - Part Pay   : bracketed by qty (₹21,000 / ₹31,000 / ₹91,000)
    //   - Company EMI: bracketed by qty (₹21,000 / ₹33,000 / ₹91,000)
    //   - 90-day Plan: ₹91,000
    // TDS is calculated on the TOTAL Net Investment (Gross − Discount) and
    // is paid SEPARATELY by the user as a self-assessment at the end of the
    // plan — never deducted from any payment, never added to any payment.
    // Applies uniformly across Part Pay, 90-Day Plan, and Company Instl.

    let net;
    let tds = 0;

    if (isReg) {
        // Broker registration: fixed ₹5,100, no TDS, no plan
        net = BROKER_REG_FEE;
        tds = 0;
    } else if (selectedPlan === 'part') {
        // Part Pay: today payment = full bracketed initial (no TDS deduction).
        // TDS is shown separately, never subtracted from today's payment.
        net = partInitial();
        tds = 0;
    } else if (selectedPlan === 'emi') {
        // EMI: today payment = DP (no TDS deduction today; TDS is a separate
        // settlement at the end of the EMI schedule, not on individual EMIs
        // and not on the DP).
        net = emiDP();
        tds = 0;
    } else if (selectedPlan === '90day') {
        // 90-day: today payment = full ₹91,000 (no TDS deduction today).
        // TDS is calculated on the total Net Investment and paid separately.
        net = PLAN90_INITIAL;
        tds = 0;
    } else {
        // Defensive fallback — shouldn't reach here since 'full' is removed
        net = 0;
        tds = 0;
    }

    return { gross, tds, net };
}

// ── Refresh summary display (for the active plan tab) ────────────────────────
/**
 * Registration-specific summary card render.
 *
 * Broker registration is fundamentally different from a unit purchase: no
 * plans, no units, no TDS, no commission. Flat ₹5,100 fee, optional coupon
 * (capped at ₹5,000). This function paints the summary card with only the
 * rows that make sense for that flow, and hides everything plan-specific.
 *
 * Called from `goPayment('registration')` and after any coupon apply/remove
 * in the registration flow.
 */
function renderRegistrationSummary() {
    const fee  = BROKER_REG_FEE;
    const disc = Math.min(couponDiscount, BROKER_REG_MAX_COUPON);
    const net  = Math.max(0, fee - disc);

    // Header rows
    (document.getElementById('s_gross')||{}).textContent = fmt(fee);
    (document.getElementById('s_net')  ||{}).textContent = fmt(net);

    // Hide all unit-purchase summary rows
    ['s_tds_row', 's_roi_row', 's_broker_credit_row', 's_emi_procfee_row']
        .forEach(id => { const el = document.getElementById(id); if (el) el.style.display = 'none'; });

    // Show coupon row only if a coupon was applied
    const couponRow = document.getElementById('s_coupon_row');
    const couponAmt = document.getElementById('s_coupon_amt');
    if (disc > 0) {
        if (couponRow) couponRow.classList.remove('d-none');
        if (couponAmt) couponAmt.textContent = '− ' + fmt(disc);
    } else {
        if (couponRow) couponRow.classList.add('d-none');
    }

    // Relabel "Net Payable" + subtitle
    const netLabel = document.getElementById('s_net_label');
    const netSub   = document.getElementById('s_net_sub');
    if (netLabel) netLabel.textContent = 'Registration Fee';
    if (netSub)   netSub.textContent   = 'One-time payment to activate your broker account.';

    // Hide plan-specific result panels (Part / 90day / EMI cards) and the
    // tabs row above them — registration has no plan choice.
    ['panel-part', 'panel-90day', 'panel-emi', 'plan-tabs-row']
        .forEach(id => { const el = document.getElementById(id); if (el) el.style.display = 'none'; });

    // Sync the hidden form fields to current discount state
    setV('f_amount_billed', fee);
    setV('f_amount_paid',   net);
    setV('f_coupon_amount', disc.toFixed(2));
    setV('f_is_coupon',     disc > 0 ? '1' : '0');
    // Notes carry the applied discount for back-office reporting
    setV('f_notes', disc > 0
        ? `Broker Registration with Applied discount of Rs. ${Math.round(disc)}`
        : 'Broker Registration');
    setV('f_plan',  'broker');
}

function refreshSummary() {
    const isReg = paymentType === 'registration';
    const { gross, tds, net } = calcNet();

    (document.getElementById('s_gross')||{}).textContent = fmt(gross);
    (document.getElementById('s_net')||{}).textContent   = fmt(net);

    // ── TDS row ──────────────────────────────────────────────────────────
    // TDS = 1% of Net Investment (Gross − Discount). Informational ONLY —
    // NOT deducted from any payment. The user pays this separately to the
    // tax authority and notifies us via the dashboard. Same rule across
    // Part Pay, 90-Day Plan, and Company Instl.
    // Hidden for broker registration (no TDS applies there).
    const totalDiscForTds = roiDiscount + couponDiscount;
    const netInvestmentForTds = Math.max(0, masterGross - totalDiscForTds);
    const summaryTds = (isReg || IS_FIRST_TIME_BROKER) ? 0 : Math.round(netInvestmentForTds * TDS_RATE);
    (document.getElementById('s_tds')||{}).textContent = fmt(summaryTds);
    document.getElementById('s_tds_row').style.display = (isReg || summaryTds <= 0) ? 'none' : '';

    // Net Payable label varies by plan
    const labelMap = {
        emi:    'Pay Today (Initial)',
        '90day':'Pay Today (Day 0 Initial)',
        part:   'Pay Today (Initial)',
    };
    const subMap = {
        emi:    'Plus 12 monthly instalments as per schedule.',
        '90day': 'Plus 2 instalments on Day 45 & Day 90.',
        part:   'Balance payable within 30 days.',
    };
    const lbl = document.getElementById('s_net_label');
    const sub = document.getElementById('s_net_sub');
    if (lbl) lbl.textContent = labelMap[selectedPlan] || 'Net Payable';
    if (sub) sub.textContent = subMap[selectedPlan]   || '';

    // Broker reg credit row — currently no longer used (Full Payment removed),
    // but kept hidden for layout safety.
    const brokerRow = document.getElementById('s_broker_credit_row');
    if (brokerRow) brokerRow.classList.add('d-none');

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

    // EMI Admin Fee row in summary — no admin fee in the new EMI plan
    const procFeeRow = document.getElementById('s_emi_procfee_row');
    if (procFeeRow) procFeeRow.classList.add('d-none');

    // Total discount applied (ROI + Credit Note)
    const totalDisc       = roiDiscount + couponDiscount;
    const discountedTotal = Math.max(0, masterGross - totalDisc);

    // ── EMI plan panel data ───────────────────────────────────────────────
    if (selectedPlan === 'emi') {
        const dp        = emiDP();
        const adminFee  = emiAdmin();
        const balance   = emiBalance();
        const roi       = emiInterest();
        const totalBal  = emiTotalBal();
        const monthly   = emiMonthly();
        const tds       = emiTds();

        const feeBasis = masterSoldUnits <= 3
            ? `₹3,000 × ${masterSoldUnits} unit${masterSoldUnits === 1 ? '' : 's'}`
            : `2% of ₹${(emiNetGross()/100000).toFixed(2)}L net`;

        (document.getElementById('emi_plan_gross')   ||{}).textContent = fmt(masterGross);
        (document.getElementById('emi_plan_dp')      ||{}).textContent = fmt(dp);
        (document.getElementById('emi_plan_balance') ||{}).textContent = fmt(balance);
        (document.getElementById('emi_plan_roi')     ||{}).textContent = fmt(roi);
        (document.getElementById('emi_plan_procfee') ||{}).textContent = fmt(adminFee);
        (document.getElementById('emi_plan_feebasis')||{}).textContent = feeBasis;
        (document.getElementById('emi_plan_totalbal')||{}).textContent = fmt(totalBal);
        (document.getElementById('emi_plan_monthly') ||{}).textContent = fmt(monthly);
        (document.getElementById('emi_plan_tds')     ||{}).textContent = fmt(tds);

        const dRow = document.getElementById('emi_plan_disc_row');
        if (totalDisc > 0) {
            if (dRow) dRow.style.display = '';
            (document.getElementById('emi_plan_disc')||{}).textContent = '− ' + fmt(totalDisc);
        } else {
            if (dRow) dRow.style.display = 'none';
        }

        // Render the schedule preview (3 rows initially, "Show all 12" toggles)
        renderEmiSchedule();
    }

    // ── Part Payment plan panel data ──────────────────────────────────────
    if (selectedPlan === 'part') {
        const partInit = partInitial();
        const balance = Math.max(0, discountedTotal - partInit);
        const dueDate = new Date(); dueDate.setDate(dueDate.getDate() + PART_DAYS);
        const dueFmt  = dueDate.toLocaleDateString('en-IN', { day:'2-digit', month:'short', year:'numeric' });
        // TDS = 1% of Net Investment (discountedTotal). Informational only —
        // NOT deducted from the initial, NOT added to the balance. The user
        // pays this separately to the tax authority at the end of the plan.
        const tdsPart = IS_FIRST_TIME_BROKER ? 0 : Math.round(discountedTotal * TDS_RATE);

        (document.getElementById('part_initial')   ||{}).textContent = fmt(partInit);
        (document.getElementById('part_initial2')  ||{}).textContent = fmt(partInit);
        (document.getElementById('part_balance')   ||{}).textContent = fmt(balance);
        (document.getElementById('part_balance2')  ||{}).textContent = fmt(balance);
        (document.getElementById('part_due_date')  ||{}).textContent = dueFmt;
        (document.getElementById('part_gross')     ||{}).textContent = fmt(masterGross);
        (document.getElementById('part_tds')       ||{}).textContent = fmt(tdsPart);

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

    // ── 90-Day plan panel data ────────────────────────────────────────────
    if (selectedPlan === '90day') {
        // Day 0  = ₹91,000 (today via gateway)
        // Day 45 = (Net − ₹91,000) ÷ 2
        // Day 90 = (Net − ₹91,000) ÷ 2
        // TDS    = 1% × Net Investment, paid separately by the user as a
        //          self-assessment (NOT added to any instalment, NOT deducted).
        const balance       = Math.max(0, discountedTotal - PLAN90_INITIAL);
        const day45Pay      = balance / 2;
        const day90Pay      = balance / 2;
        const tds90Final    = IS_FIRST_TIME_BROKER ? 0 : Math.round(discountedTotal * TDS_RATE);

        (document.getElementById('p90_inst2')  ||{}).textContent = fmt(day45Pay);
        (document.getElementById('p90_inst3')  ||{}).textContent = fmt(day90Pay);
        (document.getElementById('p90_gross')  ||{}).textContent = fmt(masterGross);
        (document.getElementById('p90_balance')||{}).textContent = fmt(balance);
        (document.getElementById('p90_tds')    ||{}).textContent = fmt(tds90Final);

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

// ── EMI Schedule rendering ───────────────────────────────────────────────────
let emiScheduleExpanded = false;
function renderEmiSchedule() {
    const tbody = document.getElementById('emi_sched_body');
    if (!tbody) return;
    const rows = emiBuildSchedule();
    const visibleRows = emiScheduleExpanded ? rows : rows.slice(0, 3);
    const html = visibleRows.map(r => `
        <tr style="border-top:1px solid #e2e8f0;">
            <td style="padding:6px;color:#0f172a;font-weight:600;">${r.label}</td>
            <td style="padding:6px;color:#475569;">${emiFmtDate(r.dueDate)}</td>
            <td style="padding:6px;text-align:right;font-weight:700;color:#0d9ac0;">${fmt(r.amount)}</td>
        </tr>
    `).join('');
    tbody.innerHTML = html;

    // Toggle button label
    const tBtn = document.getElementById('emi_sched_toggle');
    if (tBtn) tBtn.textContent = emiScheduleExpanded ? '↑ Show less' : 'Show all 12 →';
}

function toggleEmiSchedulePreview() {
    emiScheduleExpanded = !emiScheduleExpanded;
    renderEmiSchedule();
}

// ── EMI Schedule PDF Download ────────────────────────────────────────────────
let _emiPdfLoadPromise = null;
function _ensureJsPdf() {
    if (_emiPdfLoadPromise) return _emiPdfLoadPromise;
    _emiPdfLoadPromise = new Promise((resolve, reject) => {
        if (window.jspdf && window.jspdf.jsPDF) { resolve(); return; }
        const s = document.createElement('script');
        s.src = 'https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js';
        s.onload  = () => resolve();
        s.onerror = () => { _emiPdfLoadPromise = null; reject(new Error('jsPDF load failed')); };
        document.head.appendChild(s);
    });
    return _emiPdfLoadPromise;
}

async function downloadEmiSchedule() {
    if (selectedPlan !== 'emi') {
        if (window.Swal) Swal.fire({ icon: 'info', title: 'Instl. Plan Required', text: 'Switch to the Company Instl. plan to download its schedule.' });
        return;
    }
    const btn = document.getElementById('btn_download_emi_pdf');
    if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Preparing PDF…'; }

    try {
        await _ensureJsPdf();
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF({ unit: 'pt', format: 'a4' });

        // Capture all values at build-time so the PDF is a snapshot
        const now      = new Date();
        const genStamp = now.toLocaleString('en-IN', {
            day:'2-digit', month:'short', year:'numeric',
            hour:'2-digit', minute:'2-digit'
        });
        const qty       = masterSoldUnits;
        const unitCost  = safeNum(document.getElementById('unit_cost').value);
        const gross     = masterGross;
        const discount  = roiDiscount + couponDiscount;
        const dp        = emiDP();
        const balance   = emiBalance();
        const roi       = emiInterest();
        const adminFee  = emiAdmin();
        const totalBal  = emiTotalBal();
        const monthly   = emiMonthly();
        const tds       = emiTds();
        const schedule  = emiBuildSchedule();
        // Standard 14 PDF fonts (Helvetica, Times, Courier) only support
        // WinAnsi (Latin-1) — they cannot render ₹ (U+20B9). jsPDF silently
        // substitutes ¹ (codepoint 0xB9) which looks like garbage and may
        // even desynchronise text positioning in adjacent runs. We use
        // "Rs. " plus an ASCII-only thousands formatter (no narrow no-break
        // spaces, only commas) to avoid both problems.
        const fmtINR = (n) => {
            const x = Math.round(Number(n) || 0);
            const sign = x < 0 ? '-' : '';
            const s = String(Math.abs(x));
            // Indian grouping: last 3 digits, then groups of 2.
            // e.g. 1158680 → "11,58,680"
            const len = s.length;
            if (len <= 3) return sign + s;
            const last3   = s.slice(-3);
            const rest    = s.slice(0, -3);
            // Group `rest` into chunks of 2 from the right
            const restGrp = rest.replace(/\B(?=(\d{2})+(?!\d))/g, ',');
            return sign + restGrp + ',' + last3;
        };
        const fmtR = (n) => 'Rs. ' + fmtINR(n);

        // ── Page layout constants ──
        const W = doc.internal.pageSize.getWidth();
        const H = doc.internal.pageSize.getHeight();
        const M = 36;     // margin
        let   y = M;

        // Header band
        doc.setFillColor(13, 154, 192);
        doc.rect(0, 0, W, 60, 'F');
        doc.setTextColor(255, 255, 255);
        doc.setFontSize(16);
        doc.setFont('helvetica', 'bold');
        doc.text('Grand Sapphire Infratech Pvt Ltd', M, 28);
        doc.setFontSize(11);
        doc.setFont('helvetica', 'normal');
        doc.text('Company Instl. — Payment Schedule', M, 46);

        y = 82;

        // Generation timestamp + validity warning band
        doc.setFillColor(255, 247, 237);
        doc.setDrawColor(254, 215, 170);
        doc.rect(M, y, W - 2*M, 44, 'FD');
        doc.setTextColor(154, 52, 18);
        doc.setFontSize(8.5);
        doc.setFont('helvetica', 'bold');
        doc.text('IMPORTANT — Quote Validity', M + 8, y + 14);
        doc.setFont('helvetica', 'normal');
        const warnLines = doc.splitTextToSize(
            'This document was generated on ' + genStamp + '. The per-unit cost reflects the price at that moment. If you do not complete the down payment today, the unit cost may change as more units sell across the project — re-load the purchase page before paying to verify the latest price.',
            W - 2*M - 16
        );
        doc.text(warnLines, M + 8, y + 26);
        y += 56;

        // Order Details
        doc.setTextColor(15, 23, 42);
        doc.setFontSize(11);
        doc.setFont('helvetica', 'bold');
        doc.text('Order Details', M, y);
        y += 8;
        doc.setDrawColor(226, 232, 240);
        doc.line(M, y, W - M, y);
        y += 14;

        const orderRows = [
            ['Project',          'NIVARA GRAND'],
            ['Quantity',         qty + ' unit' + (qty !== 1 ? 's' : '')],
            ['Per-Unit Cost',    fmtR(unitCost) + '  (as of ' + genStamp + ')'],
            ['Gross Payment',    fmtR(gross)],
        ];
        if (discount > 0) orderRows.push(['Discount Applied', '− ' + fmtR(discount)]);
        doc.setFontSize(9.5);
        for (const [k, v] of orderRows) {
            doc.setFont('helvetica', 'normal'); doc.setTextColor(100,116,139);
            doc.text(k, M, y);
            doc.setFont('helvetica', 'bold'); doc.setTextColor(15,23,42);
            doc.text(v, W - M, y, { align: 'right' });
            y += 14;
        }
        y += 6;

        // EMI Breakdown
        doc.setFontSize(11);
        doc.setFont('helvetica', 'bold');
        doc.setTextColor(15,23,42);
        doc.text('Instl. Breakdown', M, y);
        y += 8;
        doc.line(M, y, W - M, y);
        y += 14;

        const breakdownRows = [
            ['Initial Payment / Down Payment',  fmtR(dp),       'highlight'],
            ['Balance Amount',                  fmtR(balance),  null],
            ['RoI @ 12% per annum',             fmtR(roi),      null],
            ['Admin Charges',                   fmtR(adminFee), null],
            ['Total Balance (Balance + RoI + Admin)', fmtR(totalBal), 'total'],
            ['Instl. Amount \u00D7 12 instalments',     fmtR(monthly),  'highlight'],
            ['TDS Amount (paid separately by user)', fmtR(tds),  null],
        ];
        doc.setFontSize(9.5);
        for (const [k, v, kind] of breakdownRows) {
            if (kind === 'total') {
                doc.setFillColor(224, 242, 254);
                doc.rect(M, y - 11, W - 2*M, 16, 'F');
            }
            doc.setFont('helvetica', kind === 'total' || kind === 'highlight' ? 'bold' : 'normal');
            doc.setTextColor(kind === 'total' ? 12 : (kind === 'highlight' ? 13 : 100),
                             kind === 'total' ? 74 : (kind === 'highlight' ? 154 : 116),
                             kind === 'total' ? 110 : (kind === 'highlight' ? 192 : 139));
            doc.text(k, M + (kind === 'total' ? 4 : 0), y);
            doc.setTextColor(kind === 'total' ? 12 : 15,
                             kind === 'total' ? 74 : 23,
                             kind === 'total' ? 110 : 42);
            doc.text(v, W - M - (kind === 'total' ? 4 : 0), y, { align: 'right' });
            y += 16;
        }
        y += 6;

        // Schedule table
        doc.setFontSize(11);
        doc.setFont('helvetica', 'bold');
        doc.setTextColor(15,23,42);
        doc.text('Payment Schedule (12 Monthly Instalments)', M, y);
        y += 8;
        doc.line(M, y, W - M, y);
        y += 14;

        // Header
        doc.setFontSize(9);
        doc.setFillColor(241, 245, 249);
        doc.rect(M, y - 11, W - 2*M, 16, 'F');
        doc.setFont('helvetica', 'bold');
        doc.setTextColor(71, 85, 105);
        doc.text('#',         M + 6, y);
        doc.text('Due Date',  M + 90, y);
        doc.text('Amount',    W - M - 6, y, { align: 'right' });
        y += 18;

        // DP row first
        doc.setFont('helvetica', 'bold');
        doc.setTextColor(13, 154, 192);
        doc.text('DP',        M + 6, y);
        doc.text('Today (' + emiFmtDate(now) + ')', M + 90, y);
        doc.text(fmtR(dp),    W - M - 6, y, { align: 'right' });
        y += 14;

        // 12 EMI rows
        doc.setFont('helvetica', 'normal');
        doc.setTextColor(15,23,42);
        for (const r of schedule) {
            // page break if needed
            if (y > H - 120) {
                doc.addPage();
                y = M;
            }
            doc.text('Instl. ' + r.idx, M + 6,  y);
            doc.text(emiFmtDate(r.dueDate), M + 90, y);
            doc.text(fmtR(r.amount), W - M - 6, y, { align: 'right' });
            y += 14;
        }

        // TDS note row — TDS is a separate self-assessment by the user,
        // NOT part of any EMI and NOT added to any instalment.
        y += 4;
        doc.setFont('helvetica', 'italic');
        doc.setTextColor(220, 38, 38);
        const lastEmiDate = schedule[schedule.length - 1].dueDate;
        doc.text('TDS of ' + fmtR(tds) + ' to be paid separately by the user (not added to any instalment).',
                 M + 6, y);
        y += 18;

        // Footer T&C
        if (y > H - 140) { doc.addPage(); y = M; }
        doc.setFont('helvetica', 'bold');
        doc.setFontSize(10);
        doc.setTextColor(15, 23, 42);
        doc.text('Key Terms & Conditions', M, y);
        y += 14;
        doc.setFont('helvetica', 'normal');
        doc.setFontSize(8.5);
        doc.setTextColor(71, 85, 105);
        const tcLines = [
            '1. The unit cost shown is valid only for a payment made today (' + genStamp + '). If the down payment is not completed today, the per-unit cost may have changed by the time you return.',
            '2. Down Payment of ' + fmtR(dp) + ' includes the Admin Fee of ' + fmtR(adminFee) + ' (shown separately above for transparency).',
            '3. Interest of 12% per annum on Balance Amount is included in the instalments (no extra interest at end).',
            '4. TDS of 1% applies on the total amount paid by you (Down Payment + all 12 instalments). TDS is paid separately by you as a self-assessment, NOT deducted from any instalment and NOT added to the last instalment.',
            '5. Late payment of any instalment attracts a penalty of 1% per day on the late instalment for up to 15 days.',
            '6. After 15 days of non-payment, the user account is deactivated and barred from re-entering the system; all paid amounts are forfeited.',
            '7. Land registry and possession process initiates only after the instalment schedule is fully cleared.',
        ];
        for (const t of tcLines) {
            const wrapped = doc.splitTextToSize(t, W - 2*M);
            for (const line of wrapped) {
                if (y > H - 30) { doc.addPage(); y = M; }
                doc.text(line, M, y);
                y += 11;
            }
            y += 2;
        }

        // Sign-off
        if (y > H - 50) { doc.addPage(); y = M; }
        y += 8;
        doc.setFontSize(8);
        doc.setTextColor(148, 163, 184);
        doc.text('Generated on ' + genStamp + '  ·  This is a system-generated quote.', W / 2, y, { align: 'center' });

        const fname = `Instl_Schedule_${qty}u_${now.toISOString().slice(0,10).replace(/-/g,'')}.pdf`;
        doc.save(fname);
    } catch (e) {
        if (window.Swal) Swal.fire({ icon: 'error', title: 'PDF Generation Failed', text: e.message || 'Could not generate the schedule. Please try again.' });
        else alert('Failed to generate PDF: ' + (e.message || e));
    } finally {
        if (btn) { btn.disabled = false; btn.innerHTML = '<i class="fas fa-file-pdf me-1"></i>Download Full Schedule (PDF)'; }
    }
}

// ── Scroll-to-bottom-then-enable T&C checkbox ────────────────────────────────
// Wires up a tc-box element so its companion checkbox is disabled until the
// user has scrolled to the bottom. Call once on page load.
function wireScrollGatedTcBox(boxId, checkboxId, hintId) {
    const box  = document.getElementById(boxId);
    const cb   = document.getElementById(checkboxId);
    const hint = document.getElementById(hintId);
    if (!box || !cb) return;

    cb.disabled = true;
    if (hint) hint.style.display = '';

    const update = () => {
        // ~5px tolerance for sub-pixel scrolling
        const reachedBottom = (box.scrollTop + box.clientHeight) >= (box.scrollHeight - 5);
        // If the content is short enough not to need scrolling at all, still
        // require the user to "see" it for at least one tick — but enable.
        if (reachedBottom) {
            cb.disabled = false;
            if (hint) hint.style.display = 'none';
            box.removeEventListener('scroll', update);
        }
    };
    box.addEventListener('scroll', update);
    // Run once in case the content is already at-bottom (no scrollbar)
    setTimeout(update, 100);

    // Watch the checkbox itself so action buttons (Pay Now / Submit Payment)
    // gate on T&C acceptance — the T&C now sits ABOVE the buttons so the
    // visual contract is "read terms, accept, button activates".
    cb.addEventListener('change', syncActionButtonsToTcState);
    // Run once on wire-up too, in case the page re-rendered with the box
    // checked already (e.g. after backToPlans → re-enter Card 3).
    setTimeout(syncActionButtonsToTcState, 120);
}

// Enable/disable all payment action buttons based on the shared T&C checkbox.
// Covers: Razorpay Pay Now button + Bank/UPI Submit Payment buttons (which
// share the .btn-submit class inside their respective pay-mode panels).
function syncActionButtonsToTcState() {
    const cb = document.getElementById('terms-check');
    if (!cb) return;
    const enabled = !!cb.checked;

    // Razorpay Pay Now
    const rzpBtn = document.getElementById('btn-pay-gateway');
    if (rzpBtn) {
        rzpBtn.disabled       = !enabled;
        rzpBtn.style.opacity  = enabled ? '' : '0.55';
        rzpBtn.style.cursor   = enabled ? '' : 'not-allowed';
    }
    // Bank / UPI Submit buttons — scoped to inside the mode panels so the
    // unrelated "Confirm with Credit Note" button (also .btn-submit) is left
    // alone (that flow has its own coupon-only contract and doesn't gate on
    // the payment T&C in the same way).
    document.querySelectorAll('#pay-panel-bank .btn-submit, #pay-panel-upi .btn-submit')
        .forEach(btn => {
            btn.disabled      = !enabled;
            btn.style.opacity = enabled ? '' : '0.55';
            btn.style.cursor  = enabled ? '' : 'not-allowed';
        });
}

// ── Update the Make Payment card's recap section ─────────────────────────────
function updatePaymentRecap() {
    if (!document.getElementById('selected-plan-recap')) return;

    // Broker registration: skip the plan-specific calcNet() and use the
    // bracketed registration fee minus capped coupon.
    if (paymentType === 'registration') {
        const disc = Math.min(couponDiscount, BROKER_REG_MAX_COUPON);
        const net  = Math.max(0, BROKER_REG_FEE - disc);
        (document.getElementById('recap-plan-name')||{}).textContent = 'Broker Registration';
        (document.getElementById('recap-units')    ||{}).textContent = 'One-time fee';
        (document.getElementById('recap-gross')    ||{}).textContent = fmt(BROKER_REG_FEE);
        (document.getElementById('recap-pay-today')||{}).textContent = fmt(net);

        const savRow = document.getElementById('recap-savings-row');
        if (savRow) {
            if (disc > 0) {
                savRow.style.display = '';
                (document.getElementById('recap-savings')||{}).textContent = '− ' + fmt(disc);
            } else {
                savRow.style.display = 'none';
            }
        }
        return;
    }

    const planLabels = { emi: 'Company Instl.', '90day': '90 Days Plan', part: 'Part Payment' };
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
    // ── Broker registration short-circuit ─────────────────────────────────
    // Registration has no plan tabs (the plan-tab[data-plan="broker"] selector
    // would return null and trigger the "Select a Plan" guard below). Route
    // it through a minimal flow: set payment fields, build broker T&C copy,
    // skip the plan-specific cartVal/coupon-fullpay logic, then surface
    // Card 3 directly.
    if (paymentType === 'registration') {
        selectedMode = 'gateway';

        // Hidden form fields — note text already set by renderRegistrationSummary
        setV('f_payment_method', 'Payment Gateway');
        // f_notes is already populated with the discount-aware string
        // (e.g. "Broker Registration with Applied discount of Rs. 5000")
        // by renderRegistrationSummary(); don't overwrite it.

        // Push the net (₹5,100 − coupon) to amount_paid
        const regNet = Math.max(0, BROKER_REG_FEE - Math.min(couponDiscount, BROKER_REG_MAX_COUPON));
        setV('f_amount_paid', regNet);

        // Build a broker-registration T&C heading line on the shared T&C box
        const tcTextEl = document.getElementById('tc-text');
        if (tcTextEl) {
            tcTextEl.textContent =
                `You are paying the ₹${regNet.toLocaleString('en-IN')} broker registration fee` +
                (couponDiscount > 0
                    ? ` (after a ₹${Math.min(couponDiscount, BROKER_REG_MAX_COUPON).toLocaleString('en-IN')} discount on the ₹5,100 fee)`
                    : '') +
                `. This is a one-time payment to activate your broker account. No TDS applies on the registration fee. Refunds, if applicable, follow company refund policy. Please scroll to the bottom of the terms below to enable acceptance.`;
        }

        // Reset shared T&C checkbox
        const sharedTerms = document.getElementById('terms-check');
        if (sharedTerms) sharedTerms.checked = false;

        // Coupon-full-payment edge case: if the coupon covers the entire
        // ₹5,100 fee (only possible if BROKER_REG_MAX_COUPON is raised to
        // ≥₹5,100), surface the credit-note-only confirm box; otherwise show
        // the regular mode tiles + all three payment panels (Pay Online /
        // Bank Transfer / UPI).
        const couponCovers = (couponDiscount >= BROKER_REG_FEE);
        const couponBox    = document.getElementById('coupon-fullpay-box');
        const modeSection  = document.getElementById('pay-mode-section');
        if (couponCovers) {
            if (couponBox)   couponBox.style.display   = 'block';
            if (modeSection) modeSection.style.display = 'none';
            ['gateway', 'bank', 'upi'].forEach(m => {
                const panel = document.getElementById('pay-panel-' + m);
                if (panel) panel.style.display = 'none';
            });
        } else {
            if (couponBox)   couponBox.style.display   = 'none';
            if (modeSection) modeSection.style.display = '';
            // Make sure all three mode tiles are visible — older registration
            // sessions may have hidden Bank/UPI; explicitly re-show them.
            ['gateway', 'bank', 'upi'].forEach(m => {
                const tile = document.querySelector(`#pay-mode-tiles .mode-tile[data-mode="${m}"]`);
                if (tile) tile.style.display = '';
            });
            // Default to Pay Online; user can switch to Bank/UPI from the tiles
            selectPayMode('gateway');
        }

        // Refresh recap (handles registration internally — uses BROKER_REG_FEE)
        updatePaymentRecap();

        // Show Card 3 and scroll into view
        const card3 = document.getElementById('payment-mode-col');
        if (card3) {
            card3.style.display = 'block';
            card3.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        // Re-wire scroll-gated T&C (shared block applies to all modes)
        setTimeout(() => wireScrollGatedTcBox('tc-scroll', 'terms-check', 'tc-hint'), 200);
        return;
    }

    // Sanity-check: a valid plan must be selected (unit-purchase flow)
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
        emi:     'Company EMI - UPI',          // EMI online via gateway → use existing enum slot
        '90day': '90 Days Plan - UPI',         // 90-day online via gateway → existing enum slot
        part:    'Payment Gateway',            // part payment via gateway
    };
    const notesMap = {
        emi:     'Company EMI initial payment via Payment Gateway (Razorpay)',
        '90day': '90 Days Plan initial payment via Payment Gateway (Razorpay)',
        part:    'Part Payment initial via Payment Gateway (Razorpay)',
    };
    setV('f_payment_method', methodName[selectedPlan] || 'Payment Gateway');
    setV('f_notes',          notesMap[selectedPlan]   || 'Payment via Payment Gateway (Razorpay)');

    // Push current net to amount_paid
    const { net } = calcNet();
    setV('f_amount_paid', net);

    // Build the shared T&C heading copy depending on plan. The heading
    // changes per plan (Part / 90-Day / EMI) but the list of terms beneath
    // it is the same canonical list for all modes.
    const tcMap = {
        emi:     `You are paying the ₹${emiDP().toLocaleString('en-IN')} Instl. Down Payment (includes admin fee). The 12-month instalment schedule begins next month at 12% per annum on the balance. TDS = 1% of the total paid (DP + 12 Instl.), paid separately by you as a self-assessment. Default = forfeiture of paid amount. Please scroll to the bottom of the terms below to enable acceptance.`,
        '90day': 'You are paying the ₹91,000 initial. 50% of the remaining balance is due on Day 45 and the final 50% on Day 90. TDS = 1% of the total paid across all 3 instalments, paid separately by you (not added to any instalment). Missed instalments attract a penalty. Please scroll to the bottom of the terms below to enable acceptance.',
        part:    `You are paying the ₹${partInitial().toLocaleString('en-IN')} Part Payment initial. The balance must be paid within 30 days. Non-payment forfeits the initial amount. TDS @ 1% on initial, paid separately. Please scroll to the bottom of the terms below to enable acceptance.`,
    };
    const tcTextEl = document.getElementById('tc-text');
    if (tcTextEl) tcTextEl.textContent = tcMap[selectedPlan] || 'Please scroll to the bottom of the terms below to enable acceptance.';

    // Reset the shared T&C checkbox
    const sharedTerms = document.getElementById('terms-check');
    if (sharedTerms) sharedTerms.checked = false;

    // Show the special "Confirm with Credit Note" box if coupon covers the full payable
    const cartValForPlan = (selectedPlan === 'emi')   ? emiDP() :
                           (selectedPlan === 'part')  ? partInitial() :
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

    // Re-wire the scroll-gated T&C in case the box was hidden when first
    // wired and dimensions weren't yet known (so the "already at bottom"
    // initial check didn't fire as expected).
    setTimeout(() => wireScrollGatedTcBox('tc-scroll', 'terms-check', 'tc-hint'), 200);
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

    // Clear stale per-mode input state when switching modes — prevents
    // accidentally submitting a Bank txn ID with UPI selected, etc.
    // Note: the SHARED T&C checkbox (terms-check) is NOT touched here —
    // legal acceptance carries across mode switches since the terms are
    // identical for all modes. Receipt inputs fire a synthetic 'change'
    // event so the mp-file visual label resets to the empty state.
    if (mode !== 'bank') {
        const t = document.getElementById('inp_transid_bank');  if (t) t.value = '';
        const r = document.getElementById('inp_receipt_bank');
        if (r) { r.value = ''; r.dispatchEvent(new Event('change')); }
    }
    if (mode !== 'upi') {
        const t = document.getElementById('inp_transid_upi');   if (t) t.value = '';
        const r = document.getElementById('inp_receipt_upi');
        if (r) { r.value = ''; r.dispatchEvent(new Event('change')); }
    }

    // The newly-visible mode panel's action button starts disabled until
    // the shared T&C checkbox is checked. Re-sync after every mode swap so
    // the freshly-shown panel reflects the current T&C state.
    if (typeof syncActionButtonsToTcState === 'function') {
        syncActionButtonsToTcState();
    }
}

// ── Manual payment submit (Bank Transfer / UPI) ──────────────────────────────
function submitManualPayment(mode) {
    // Map mode → DOM ids and the value to write into f_payment_method.
    // All three modes share a single T&C checkbox ('terms-check') — no
    // per-mode terms ID anymore.
    const cfg = mode === 'bank'
        ? { transid: 'inp_transid_bank', receipt: 'inp_receipt_bank',
            method:  'Bank Transfer',    notes:   'Payment via Bank Transfer',
            transidLabel: 'Bank Transaction / Reference ID' }
        : mode === 'upi'
        ? { transid: 'inp_transid_upi',  receipt: 'inp_receipt_upi',
            method:  'UPI',              notes:   'Payment via UPI',
            transidLabel: 'UPI Transaction ID' }
        : null;

    if (!cfg) { alert('Unknown payment mode: ' + mode); return; }

    const transidEl = document.getElementById(cfg.transid);
    const receiptEl = document.getElementById(cfg.receipt);
    // Shared T&C checkbox covers all modes — read it directly.
    const termsEl   = document.getElementById('terms-check');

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
        // The native input is invisible inside .mp-file — apply the red
        // error outline to the visible wrapper instead.
        const fileWrap = receiptEl ? receiptEl.closest('.mp-file') : null;
        if (fileWrap) {
            fileWrap.style.borderColor = '#dc2626';
            fileWrap.style.background  = '#fef2f2';
            // Clear the error style as soon as the user picks a file
            const clear = () => {
                fileWrap.style.borderColor = '';
                fileWrap.style.background  = '';
                receiptEl.removeEventListener('change', clear);
            };
            receiptEl.addEventListener('change', clear);
        }
        return;
    }
    if (receiptEl.files[0].size > 5 * 1024 * 1024) {
        alert('File is too large! Maximum 5 MB allowed.');
        return;
    }

    // ── Wire fields into the hidden form ──────────────────────────────────────
    setV('f_transid',        transidEl.value.trim());
    setV('f_payment_method', cfg.method);

    // Preserve broker-registration's discount-aware notes ("Broker Registration
    // with Applied discount of Rs. X") and plan key. The cfg.notes templates
    // ("Payment via Bank Transfer" / "Payment via UPI") are for unit purchases.
    if (paymentType === 'registration') {
        // f_plan and f_notes were already populated by renderRegistrationSummary
        // — leave them alone. (f_plan = 'broker', f_notes carries discount info.)
    } else {
        setV('f_notes', cfg.notes);
        // Ensure plan key is current for unit purchases — the server reads
        // $post['plan'] to populate payments.plan, defaulting to 'part' if missing.
        setV('f_plan',  selectedPlan);
    }

    // Move the file from the visible input into the hidden form's input so the
    // form POST carries it correctly.
    const dt = new DataTransfer();
    dt.items.add(receiptEl.files[0]);
    document.getElementById('f_payment_pic').files = dt.files;

    // Discount totals — ROI is sent via f_roi_discount; coupon (Credit
    // Note) is sent via f_coupon_amount. NEVER combine them here — the
    // server subtracts each from the balance separately, so adding ROI
    // into the coupon field causes a double-deduction.
    setV('f_is_coupon',     couponDiscount > 0 ? '1' : '0');
    setV('f_coupon_amount', couponDiscount > 0 ? couponDiscount.toFixed(2) : '0');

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
    // Validate the shared T&C checkbox (one checkbox for all modes)
    const termsEl = document.getElementById('terms-check');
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

    // Compute the net amount to charge. Broker registration uses BROKER_REG_FEE
    // minus the capped coupon; unit purchases use calcNet() which knows the plan.
    let netAmount;
    if (paymentType === 'registration') {
        const disc = Math.min(couponDiscount, BROKER_REG_MAX_COUPON);
        netAmount = Math.max(0, BROKER_REG_FEE - disc);
    } else {
        netAmount = calcNet().net;
    }

    const csrf    = document.querySelector('input[name^="csrf_"]');
    const fd      = new FormData();

    fd.append('amount',            Math.round(netAmount).toString());
    // unit_cost only exists on the unit-purchase page; broker registration
    // doesn't have a unit selector. Send '0' if the element is missing.
    const unitCostEl = document.getElementById('unit_cost');
    fd.append('unit_cost',         unitCostEl ? unitCostEl.value : '0');
    fd.append('plan',              paymentType === 'registration' ? 'broker' : (selectedPlan || 'part'));
    fd.append('sold_units',        masterSoldUnits);
    fd.append('project_id',        '1');
    fd.append('is_registration',   paymentType === 'registration' ? '1' : '0');
    fd.append('roi_code',          document.getElementById('f_roi_code').value);
    fd.append('roi_discount',      document.getElementById('f_roi_discount').value);
    fd.append('coupon_amount',     document.getElementById('f_coupon_amount').value);
    fd.append('brokerorinvestor',  USER_TYPE);
    fd.append('upgradeToInvestor', document.getElementById('f_upgradeToInvestor').value);
    fd.append('apinv',             document.getElementById('f_apinv').value);
    // Forward the human-readable notes (broker registration carries discount info
    // here; unit purchases get a plan-default note that the server overwrites
    // anyway, but sending it is harmless).
    fd.append('notes',             document.getElementById('f_notes').value);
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
    // Send the currently-selected plan so the server can return the
    // plan-specific effective % straight away.
    fd.append('plan', selectedPlan);
    if (csrf) fd.append(csrf.name, csrf.value);

    try {
        const r      = await fetch('<?= site_url('payments/applyroi') ?>', {
            method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest' }, body: fd
        });
        const result = await r.json();
        refreshCsrf(result);

        if (result.success) {
            // Cache the headline % and per-plan multipliers so the discount
            // can be re-derived whenever the user switches plan tabs.
            // console.log(result);
            // roiCodeData = {
            //     code:            code,
            //     headlinePercent: safeNum(result.headline_percent),
            //     multipliers: {
            //         part:    safeNum(result.multiplier_part)  || 1,
            //         '90day': safeNum(result.multiplier_90day) || 1,
            //         emi:     safeNum(result.multiplier_emi)   || 0.6667,
            //     },
            // };
            roiCodeData = {
                code:            code,
                headlinePercent: safeNum(result.headline_percent),
                multipliers: {
                    // ?? will allow 0 to pass through, but will use the fallback if null/undefined
                    part:    result.multiplier_part  != null ? safeNum(result.multiplier_part)  : 1,
                    '90day': result.multiplier_90day != null ? safeNum(result.multiplier_90day) : 1,
                    emi:     result.multiplier_emi   != null ? safeNum(result.multiplier_emi)   : 0.6667,
                },
            };
            // console.log(roiCodeData);

            setV('f_roi_code', code);
            document.getElementById('inp_roi_code').readOnly = true;

            // Compute the discount for the currently-selected plan.
            recomputeRoiForPlan();

            // Swap Apply → Remove
            document.getElementById('btn_apply_roi').style.display  = 'none';
            document.getElementById('btn_remove_roi').style.display = '';
        } else {
            roiCodeData = null;
            roiDiscount = 0;
            setV('f_roi_code', ''); setV('f_roi_discount', '0'); setV('f_roi_percent', '0');
            feedbackEl.textContent = (result.message || 'Invalid Discount Code.').replace(/\*\*/g, '');
            feedbackEl.classList.add('text-err');
            refreshSummary();
        }
    } catch {
        feedbackEl.textContent = 'Could not validate. Please try again.';
        feedbackEl.classList.add('text-err');
    }
}

// Recompute roiDiscount from the cached ROI code data for the *current* plan.
// Called by applyRoi() and again every time the user switches plan tabs.
function recomputeRoiForPlan() {
    const feedbackEl = document.getElementById('roi-feedback');
    if (!roiCodeData) {
        roiDiscount = 0;
        setV('f_roi_discount', '0');
        setV('f_roi_percent', '0');
        refreshSummary();
        return;
    }

    const mult = roiCodeData.multipliers[selectedPlan] ?? 1;
    const effectivePct = roiCodeData.headlinePercent * mult;
    roiDiscount = masterGross * (effectivePct / 100);

    // Trim trailing zeros for display: 12.00 → "12", 12.50 → "12.5"
    const pctLabel = (Math.round(effectivePct * 100) / 100).toString();

    setV('f_roi_discount', roiDiscount.toFixed(2));
    setV('f_roi_percent',  effectivePct.toFixed(2));
    const pctEl = document.getElementById('s_roi_pct');
    if (pctEl) pctEl.textContent = pctLabel;

    if (feedbackEl) {
        const planName = { part: 'Part Payment', '90day': '90-Day Plan', emi: 'Company Instl.' }[selectedPlan] || selectedPlan;
        // If the headline differs from the effective, make that visible.
        const headline = roiCodeData.headlinePercent;
        let msg = `✓ Applied! ${pctLabel}% on ${planName} = ${fmt(roiDiscount)}`;
        if (Math.abs(headline - effectivePct) > 0.001) {
            msg += ` (headline ${(Math.round(headline * 100) / 100)}%)`;
        }
        feedbackEl.textContent = msg;
        feedbackEl.className = 'feedback-msg text-ok fw-bold';
    }

    refreshSummary();
}

// Remove an applied Discount Code and recalculate
function removeRoi() {
    roiDiscount = 0;
    roiCodeData = null;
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
    const isReg      = paymentType === 'registration';

    // The amount the coupon needs to cover — matches the actual payable for each plan.
    // For broker registration: flat ₹5,100 fee.
    const cartVal = isReg                    ? BROKER_REG_FEE :
                    selectedPlan === 'emi'   ? emiDP()        :
                    selectedPlan === 'part'  ? partInitial()  :
                    selectedPlan === '90day' ? PLAN90_INITIAL :
                    masterGross;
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
            let appliedDiscount = safeNum(result.discount_amount);

            // For broker registration, cap the coupon at ₹5,000 (max allowed
            // discount on the ₹5,100 fee — user always pays at least ₹100).
            if (isReg && appliedDiscount > BROKER_REG_MAX_COUPON) {
                appliedDiscount = BROKER_REG_MAX_COUPON;
                feedbackEl.textContent = `✓ Applied! ${fmt(appliedDiscount)} credited (capped at ${fmt(BROKER_REG_MAX_COUPON)} for broker registration).`;
            } else {
                feedbackEl.textContent = `✓ Applied! ${fmt(appliedDiscount)} credited.`;
            }
            couponDiscount = appliedDiscount;
            setV('f_is_coupon',     '1');
            setV('f_coupon_amount',  couponDiscount.toFixed(2));
            feedbackEl.classList.add('text-ok', 'fw-bold');

            // Lock the input + swap Apply → Remove
            document.getElementById('inp_coupon_code').readOnly = true;
            document.getElementById('btn_apply_coupon').style.display  = 'none';
            document.getElementById('btn_remove_coupon').style.display = '';

            // If the coupon covers the full payable for this plan, prepare a coupon-only submission.
            // (For registration this only happens if the user has a code with
            // ≥ ₹5,100 face value, capped at ₹5,000 above — so this branch
            // will only fire for unit purchases.)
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

        // Re-render summary — registration branch handled separately
        if (isReg) renderRegistrationSummary();
        else        refreshSummary();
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
        emi:     'Company EMI - UPI',
        '90day': '90 Days Plan - UPI',
        part:    'Payment Gateway',
    };
    const notesMap = {
        emi:     'Company EMI initial payment via Payment Gateway (Razorpay)',
        '90day': '90 Days Plan initial payment via Payment Gateway (Razorpay)',
        part:    'Part Payment initial via Payment Gateway (Razorpay)',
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

    // Re-render the summary — registration takes its own path so it skips
    // the unit-purchase plan-tab cascade that refreshSummary() runs.
    if (paymentType === 'registration') {
        renderRegistrationSummary();
    } else {
        refreshSummary();
    }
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