<?= view('layouts/header'); ?>

    <link href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css')?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="<?= base_url('assets/js/config.js');?>"></script>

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
        /* Inline field error, shown next to the field it is about rather than
           as a banner at the top of a page the member has been thrown back to. */
        .mp-err {
            font-size: .72rem; color: #dc2626; margin-top: 6px;
            font-weight: 600; display: none;
        }
        .mp-err.is-shown { display: block; }
        .mp-field.has-error { border-color: #dc2626; background: #fef2f2; }

        /* Custom file uploader — replaces the native input[type=file] which
           renders inconsistently across browsers and breaks the visual flow. */
        .mp-file {
            position: relative;
            /* A <label> is display:inline by default, so it grows to fit its
               content instead of clipping it. With the placeholder text that
               looked fine; with a long filename the box stretched past the card
               and pushed the Change button off the edge — and the ellipsis on
               .mp-file-title never engaged, because the label had already given
               it all the room it asked for. Making it a block that fills the
               column is what lets min-width:0 + ellipsis below do their job. */
            display: block;
            width: 100%;
            box-sizing: border-box;
            overflow: hidden;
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
                    $hasPaidInitial       = ($previousPurchase === 'YES'); // approved registration
                    // A VERIFIED broker has completed registration — it is free now, so there is no
                    // registration payment to wait for. Without this a broker stayed a "first-time
                    // broker" for ever: Full Payment only, instalment plans hidden, TDS shown as 0.
                    // Verified brokers get every plan the project offers (by quantity) and normal TDS,
                    // exactly like investors. Unverified brokers are unchanged (they cannot buy yet).
                    if ($isBroker && !in_array((string) session()->get('verified'), ['0', '1', '2', '5'], true)) {
                        $hasPaidInitial = true;
                    }
                    // Broker paid registration but it is still awaiting approval.
                    $regPending           = !empty($brokerRegPending) && !$hasPaidInitial;
                    // Part Payment tile shown only if user has set_partial_payment = 1
                    $partialPayAllowed    = !empty($isPartialPayAllowed) && $isPartialPayAllowed == 1;
                    // First-time broker = no approved AND no pending registration.
                    $isFirstTimeBroker = $isBroker && !$hasPaidInitial && !$regPending;
                ?>

                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box">
                            <h4 class="page-title">Purchase Plot</h4>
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

                <?php /* Units section is visible to everyone, including unverified
                         brokers, so they can browse projects and prices. The
                         purchase ACTION is gated on verification (IS_ACTIVATED)
                         in proceedToPayment()/goPayment(). */ ?>
                <?php if (!$isBroker || ($isBroker && $hasPaidInitial) || $isBroker): ?>
                <!-- ══ Project chooser (multi-project) — P1-1/P1-2 ══ -->
                <style>
                    .mp-chooser{margin-bottom:1.25rem}
                    .mp-chooser-head h5{font-weight:700;color:#173e62;margin:0 0 .15rem}
                    .mp-proj-card{border:1px solid #e2e8f0;border-radius:12px;padding:16px 18px;cursor:pointer;
                        background:#fff;transition:.18s;height:100%}
                    .mp-proj-card:hover{border-color:#173e62;box-shadow:0 8px 24px rgba(15,44,71,.1);transform:translateY(-2px)}
                    .mp-proj-card.is-soldout{cursor:not-allowed;opacity:.55}
                    .mp-proj-card.is-soldout:hover{border-color:#e2e8f0;box-shadow:none;transform:none}
                    .mp-proj-name{font-weight:700;color:#0f172a;font-size:1.02rem}
                    .mp-proj-city{font-size:.82rem;color:#64748b;margin-top:2px}
                    .mp-proj-foot{display:flex;align-items:center;justify-content:space-between;margin-top:12px}
                    .mp-proj-badge{font-size:.66rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;
                        padding:3px 10px;border-radius:100px}
                    .mp-proj-badge.open{color:#166534;background:rgba(34,197,94,.12)}
                    .mp-proj-badge.soldout{color:#991b1b;background:rgba(239,68,68,.1)}
                    .mp-proj-cta{font-size:.8rem;font-weight:700;color:#173e62}
                    .mp-proj-header{display:flex;align-items:center;justify-content:space-between;gap:1rem;
                        background:#f7f9fb;border:1px solid #e2e8f0;border-left:4px solid #b6df00;border-radius:10px;
                        padding:12px 16px;margin-bottom:1.25rem}
                    .mp-proj-header-label{font-size:.64rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#64748b;display:block}
                    .mp-proj-header-name{font-weight:700;color:#173e62;font-size:1.05rem}
                    .mp-proj-change{background:none;border:none;color:#2f7db8;font-weight:600;font-size:.82rem;text-decoration:underline;cursor:pointer}
                    .mp-project-detail{background:linear-gradient(135deg,#0f2942,#1e5a83);color:#fff;border-radius:14px;padding:20px 22px;margin:-.25rem 0 1.25rem;box-shadow:0 10px 28px rgba(15,41,66,.16)}
                    .mp-project-detail h5{font-size:1.05rem;margin:0;color:#fff;font-weight:700}.mp-project-detail p{font-size:.83rem;line-height:1.55;color:rgba(255,255,255,.82);margin:8px 0 0;white-space:pre-wrap}
                    .mp-project-detail-grid{display:grid;grid-template-columns:minmax(0,1fr);gap:10px;margin-top:16px}.mp-project-detail-item{border:1px solid rgba(255,255,255,.16);background:rgba(255,255,255,.08);border-radius:9px;padding:9px 10px}.mp-project-detail-label{display:block;font-size:.63rem;text-transform:uppercase;letter-spacing:.07em;color:rgba(255,255,255,.65)}.mp-project-detail-value{display:block;font-weight:700;font-size:.82rem;margin-top:3px;overflow-wrap:anywhere}
                </style>
                <div id="projectChooser" class="mp-chooser d-none">
                    <div class="mp-chooser-head">
                        <h5><i class="fas fa-diagram-project me-2"></i>Select a project to invest in</h5>
                        <p class="text-muted small mb-0">Pricing, plans and discounts apply to the project you choose.</p>
                    </div>
                    <div class="row g-3 mt-1">
                        <?php foreach ($projects as $pr): ?>
                            <?php
                                $prId   = (int) $pr['id'];
                                $prName = esc($pr['project_name'] ?? ('Project ' . $prId));
                                $prCity = esc(trim(($pr['city'] ?? '') . (!empty($pr['state']) ? ', ' . $pr['state'] : '')));
                                $prLeft = (int) ($pr['total_units'] ?? 0) - (int) ($pr['units_sold'] ?? 0);
                                $prSold = $prLeft <= 0;
                            ?>
                            <div class="col-md-6 col-xl-4">
                                <div class="mp-proj-card <?= $prSold ? 'is-soldout' : '' ?>"
                                     data-project-id="<?= $prId ?>" data-project-name="<?= $prName ?>"
                                     <?= $prSold ? '' : 'onclick="selectProject(' . $prId . ')"' ?>>
                                    <div class="mp-proj-name"><?= $prName ?></div>
                                    <?php if ($prCity): ?><div class="mp-proj-city"><?= $prCity ?></div><?php endif; ?>
                                    <div class="mp-proj-foot">
                                        <?php if ($prSold): ?>
                                            <span class="mp-proj-badge soldout">Sold Out</span>
                                        <?php else: ?>
                                            <span class="mp-proj-badge open">Available</span>
                                            <span class="mp-proj-cta">Select →</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div id="projectHeader" class="mp-proj-header d-none">
                    <div>
                        <span class="mp-proj-header-label">Investing in</span>
                        <span class="mp-proj-header-name" id="projectHeaderName">—</span>
                    </div>
                    <?php if (count($projects) > 1): ?>
                        <button type="button" class="mp-proj-change" onclick="changeProject()">Change project</button>
                    <?php endif; ?>
                </div>
                <section id="projectDetailPanel" class="mp-project-detail d-none" aria-live="polite">
                    <h5 id="projectDetailTitle">Project details</h5>
                    <p id="projectDetailDescription"></p>
                    <div class="mp-project-detail-grid">
                        <div class="mp-project-detail-item"><span class="mp-project-detail-label">Location</span><span class="mp-project-detail-value" id="projectDetailLocation">—</span></div>
                    </div>
                </section>
                <?php endif; ?>

                <div class="row g-4 align-items-start">

                    <!-- ══════════════════════════════
                         COL 1 — Unit Selector
                    ══════════════════════════════ -->
                    <div class="col-lg-3">

                        <?php /* Broker Registration card removed: registration is free and
                                 handled by completing the profile. An unverified broker now
                                 browses the units directly and is shown the "Verify your
                                 profile" popup when they try to purchase. */ ?>

                        <?php if ($isBroker && $regPending): ?>
                        <!-- Broker registration under review: paid, awaiting approval -->
                        <div class="broker-reg-card" id="brokerRegPendingCard">
                            <div class="card-header">
                                <h5><i class="fas fa-hourglass-half me-2"></i>Registration Under Review</h5>
                            </div>
                            <div class="card-body">
                                <p class="text-muted small mb-0">
                                    Your broker registration payment has been received and is awaiting approval.
                                    Once it is approved, you'll be able to purchase a unit (Upgrade to Investor) here.
                                    Please check back shortly.
                                </p>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php /* Always render the unit selector for every member (incl.
                                 unverified brokers). JS shows/hides it by inventory, and the
                                 actual purchase is gated by the verify-profile popup. */ ?>
                        <!-- Unit selector card -->
                        <div id="purchaseUnitsCard" class="purchase-card card d-none">
                            <div class="card-header">
                                <h5 id="unitsCardTitle"><i class="fas fa-layer-group me-2"></i>Select Plot</h5>
                            </div>
                            <div class="card-body">
                                <input type="hidden" id="current_khasra">
                                <input type="hidden" id="unit_cost">
                                <input type="hidden" id="max_at_current_price">
                                <input type="hidden" id="max_total_left">
                                <style>
                                    #plot_size_sel,#plot_no_sel{font-size:.95rem}
                                    .plot-list{color:#94a3b8;text-decoration:line-through;font-size:1.1rem;margin-right:.5rem}
                                    .plot-off{font-size:.78rem;color:#166534;font-weight:600;margin-top:2px}
                                    .plot-total{margin-top:.6rem;font-size:.95rem;font-weight:700;color:#173e62}
                                    .plot-total small{display:block;font-weight:500;color:#64748b;font-size:.72rem}
                                </style>

                                <!-- ── UNIT MODE (farming: quantity of units) ── -->
                                <div id="unitModeBlock">
                                    <div class="unit-price-display">
                                        <div class="label">Price per Unit</div>
                                        <div class="value"><sup>₹</sup><span id="unit_cost_display">—</span></div>
                                    </div>
                                    <label class="form-label fw-semibold mb-2" style="font-size:0.82rem;">Quantity</label>
                                    <div class="qty-stepper mb-1">
                                        <button type="button" onclick="changeQty(-1)">−</button>
                                        <input type="number" id="proj_units" min="1" max="10" value="10" oninput="calculateTotal();">
                                        <button type="button" onclick="changeQty(1)">+</button>
                                    </div>
                                    <div><span class="avl-badge"><i class="fas fa-info-circle me-1"></i><span id="avl_text"></span></span></div>
                                </div>

                                <!-- ── PLOT MODE (development: pick a plot) ── -->
                                <div id="plotModeBlock" class="d-none">
                                    <div class="unit-price-display">
                                        <div class="label">Price per Sq. Yard</div>
                                        <div class="value">
                                            <span id="plot_list_price" class="plot-list"></span><sup>₹</sup><span id="plot_eff_price">—</span>
                                        </div>
                                        <div class="plot-off" id="plot_off_line"></div>
                                    </div>
                                    <!-- ── MAP-FIRST: on a project with a layout plan, the map IS the picker.
                                         Every plot is a different size here, so a size dropdown is the wrong
                                         way in — you pick the plot you want and the size follows. ── -->
                                    <div id="plotMapPrimary" class="d-none">
                                        <button type="button" id="openPlotMapBtn" class="btn btn-primary w-100"
                                                style="border-radius:10px;font-size:0.88rem;font-weight:600;padding:11px;">
                                            <i class="fas fa-map-location-dot me-1"></i>
                                            <span id="openPlotMapLabel">Choose your plot on the layout map</span>
                                        </button>

                                        <div id="plotPickedCard" class="d-none mt-2"
                                             style="background:#f0f4ff;border:1px solid #c7d2fe;border-radius:10px;padding:11px 13px;">
                                            <div class="d-flex justify-content-between align-items-start" style="gap:10px;">
                                                <div>
                                                    <div style="font-size:0.95rem;font-weight:700;color:#0f172a;" id="pk_no">—</div>
                                                    <div style="font-size:0.76rem;color:#475569;" id="pk_meta"></div>
                                                </div>
                                                <button type="button" id="clearPlotPick" class="btn btn-sm btn-link p-0"
                                                        style="font-size:0.76rem;text-decoration:none;">Change</button>
                                            </div>
                                        </div>

                                        <div class="text-center mt-2">
                                            <a href="javascript:void(0)" id="showListPicker"
                                               style="font-size:0.76rem;color:#64748b;text-decoration:underline;">
                                               Prefer a list? Choose by size instead</a>
                                        </div>
                                    </div>

                                    <!-- List picker — the only way in when a project has no map -->
                                    <div id="plotListPicker">
                                        <label class="form-label fw-semibold mb-2" style="font-size:0.82rem;">Plot Size</label>
                                        <select id="plot_size_sel" class="form-select mb-2" onchange="onPlotSizeChange()"></select>
                                        <label class="form-label fw-semibold mb-2" style="font-size:0.82rem;">Plot Number</label>
                                        <select id="plot_no_sel" class="form-select mb-1" onchange="onPlotChange()"></select>
                                    </div>

                                    <div class="plot-total" id="plot_total_line"></div>
                                </div>

                                <hr class="my-3" style="border-color:#f0f0f0;">

                                <!-- Recap (shown after Proceed to Payment). Quantity is still changed
                                     directly on the stepper above -- lockUnits() no longer hides or
                                     disables it -- so this is a live read-out, not a locked/editable
                                     toggle, and needs no "Change Units" button any more. -->
                                <div id="locked-summary" style="display:none;" class="mb-3">
                                    <div style="background:#f0f4ff;border-radius:10px;padding:12px 14px;font-size:0.82rem;">
                                        <!-- P1-3: restate WHICH project (and plot) before payment -->
                                        <div class="d-flex justify-content-between mb-1 pb-1" style="border-bottom:1px dashed #c7d2fe;">
                                            <span class="text-muted">Project</span>
                                            <strong id="locked_project" style="color:#173e62;">—</strong>
                                        </div>
                                        <div class="d-flex justify-content-between mb-1 d-none" id="locked_plot_row">
                                            <span class="text-muted">Plot</span>
                                            <strong id="locked_plot">—</strong>
                                        </div>
                                        <div class="d-flex justify-content-between mb-1">
                                            <span class="text-muted" id="locked_units_label">Units</span>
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
                                    <!-- Plot mode only: picking a different plot is a bigger action than
                                         nudging a quantity, so it keeps the old locked + "Change" pattern.
                                         Quantity projects change the number directly on the stepper above. -->
                                    <button class="btn-proceed mt-2 d-none" type="button" id="changePlotBtn"
                                            style="background:linear-gradient(135deg,#6c757d,#868e96);"
                                            onclick="unlockUnits();">
                                        <i class="fas fa-pencil-alt me-2"></i>Change Plot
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
                            <!--
                              One-time idempotency key for this purchase attempt.
                              payments.request_token is UNIQUE, so a refresh-resubmit,
                              back-button re-POST, second tab, or double-click cannot
                              record the same purchase twice. Minted fresh on every
                              page render; the gateway path rotates it after each
                              initiate so a deliberate retry still works.
                            -->
                            <input type="hidden" name="request_token"          id="f_request_token"
                                   value="<?= esc(bin2hex(random_bytes(16))) ?>">
                            <input type="hidden" name="user_id"               id="f_user_id">
                            <input type="hidden" name="sponsor"               id="f_sponsor">
                            <input type="hidden" name="project_id"            id="f_project_id">
                            <input type="hidden" name="plot_id"               id="f_plot_id">
                            <input type="hidden" name="plot_no"               id="f_plot_no">
                            <input type="hidden" name="sold_units"            id="f_sold_units">
                            <input type="hidden" name="amount_billed"         id="f_amount_billed">
                            <input type="hidden" name="amount_paid"           id="f_amount_paid">
                            <input type="hidden" name="brokerorinvestor"      id="f_brokerorinvestor">
                            <input type="hidden" name="apinv"                 id="f_apinv">
                            <input type="hidden" name="upgradeToInvestor"     id="f_upgradeToInvestor">
                            <input type="hidden" name="is_registration"       id="f_is_registration" value="0">
                            <input type="hidden" name="is_coupon"             id="f_is_coupon" value="0">
                            <input type="hidden" name="coupon_applied_amount" id="f_coupon_amount" value="0">
                            <input type="hidden" name="coupon_code"           id="f_coupon_code" value="">
                            <input type="hidden" name="paymentMethod"         id="f_payment_method">
                            <input type="hidden" name="notes"                 id="f_notes" value="">
                            <input type="hidden" name="roi_code"              id="f_roi_code" value="">
                            <input type="hidden" name="roi_discount_amount"   id="f_roi_discount" value="0">
                            <input type="hidden" name="roi_percent"           id="f_roi_percent" value="0">
                            <input type="hidden" name="transid"               id="f_transid" value="">
                            <input type="hidden" name="plan_name"               id="f_plan_name" value="">
                            <!-- The plan code (part / emi / 90day / full / broker). Several
                                 handlers already setV('f_plan', …) but the field did not
                                 exist, so the server never received it. -->
                            <input type="hidden" name="plan"                    id="f_plan" value="">
                            <input type="file"   name="payment_pic"           id="f_payment_pic" class="d-none" accept="image/*,.pdf">

                            <div class="summary-card card">
                                <div class="card-header d-flex align-items-center gap-2">
                                    <span style="width:28px;height:28px;border-radius:8px;background:#eef1ff;display:inline-flex;align-items:center;justify-content:center;">
                                        <i class="fas fa-list-check text-primary" style="font-size:0.8rem;"></i>
                                    </span>
                                    <h5>Select Payment Plan</h5>
                                </div>
                                <div class="card-body">

<?= view('partials/plan_engine_js') ?>
<?= view('partials/plan_panel_generic') ?>

                                    <!-- ═══════════════════════════════════
                                         Plan Tabs (NEW)
                                    ═══════════════════════════════════ -->
                                    <div class="plan-tabs" id="plan-tabs-row">
                                        <div class="plan-tab" data-plan="full" onclick="selectPlan('full')" id="plan-tab-full">
                                            <i class="fas fa-money-bill-wave"></i>
                                            <span class="plan-tab-title">Full Payment</span>
                                            <span class="plan-tab-sub" id="plan-tab-full-sub">&#8377;91,000 min &middot; clear in 7 days</span>
                                        </div>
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
                                            <span class="plan-tab-sub" id="plan-tab-90day-sub">₹91,000 today · 45+45</span>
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
                                        <div class="blink-warning mt-1"><i class="fas fa-exclamation-triangle me-1"></i>Non-payment of balance forfeits the initial amount</div>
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

                                    <!-- FULL PAYMENT PANEL -->
                                    <!-- The only plan where the member chooses today's amount. Every other
                                         plan computes a fixed initial, so calcNet() returns a constant for
                                         them; here it returns whatever is typed, bounded by the floor and
                                         the total. -->
                                    <div class="plan-panel" id="panel-full">
                                        <div class="plan-info-box" style="background:#e8f5e9;border:1px solid #a5d6a7;">
                                            <div class="pi-title" style="color:#2e7d32;"><i class="fas fa-money-bill-wave me-1"></i>Full Payment</div>
                                            <div class="pi-cols">
                                                <div class="pi-col">
                                                    <div class="pi-label">Total Payable</div>
                                                    <div class="pi-val" style="color:#2e7d32;" id="full_total">&mdash;</div>
                                                </div>
                                                <div class="pi-col">
                                                    <div class="pi-label">Paying Today</div>
                                                    <div class="pi-val" style="color:#2e7d32;" id="full_today">&mdash;</div>
                                                </div>
                                                <div class="pi-col">
                                                    <div class="pi-label">Balance After</div>
                                                    <div class="pi-val text-success" id="full_balance">&mdash;</div>
                                                </div>
                                            </div>

                                            <div class="mt-3" id="full-amount-block">
                                                <label for="full_amount" style="font-size:0.78rem;font-weight:700;color:#2e7d32;">Amount to pay now</label>
                                                <div style="display:flex;align-items:center;gap:8px;border:2px solid #a5d6a7;border-radius:10px;padding:8px 14px;background:#fff;margin-top:5px;">
                                                    <span style="font-size:1.15rem;font-weight:700;color:#2e7d32;">&#8377;</span>
                                                    <input type="number" id="full_amount" step="1" min="0"
                                                           inputmode="numeric"
                                                           style="border:none;background:transparent;flex:1;font-size:1.15rem;font-weight:700;color:#0f172a;outline:none;"
                                                           oninput="onFullAmountInput()">
                                                    <button type="button" class="btn btn-sm btn-outline-success" style="font-size:0.72rem;white-space:nowrap;"
                                                            onclick="fullPayEverything()">Pay full amount</button>
                                                </div>
                                                <div id="full_amount_help" style="font-size:0.72rem;color:#6c757d;margin-top:6px;"></div>
                                                <div id="full_amount_err" style="font-size:0.74rem;color:#dc2626;margin-top:6px;display:none;font-weight:600;"></div>
                                            </div>

                                            <table class="w-100 mt-3" style="font-size:0.78rem;border-collapse:collapse;">
                                                <tbody>
                                                    <tr style="border-bottom:1px solid #a5d6a7;">
                                                        <td style="padding:5px 6px;color:#6c757d;width:55%;">Gross Amount</td>
                                                        <td style="padding:5px 6px;font-weight:700;text-align:right;" id="full_gross">&mdash;</td>
                                                    </tr>
                                                    <tr style="border-bottom:1px solid #a5d6a7;display:none;" id="full_roi_row">
                                                        <td style="padding:5px 6px;color:#6c757d;">RoI Discount</td>
                                                        <td style="padding:5px 6px;font-weight:700;text-align:right;color:#6f42c1;" id="full_roi">&mdash;</td>
                                                    </tr>
                                                    <tr style="border-bottom:1px solid #a5d6a7;display:none;" id="full_cn_row">
                                                        <td style="padding:5px 6px;color:#6c757d;">Credit Note</td>
                                                        <td style="padding:5px 6px;font-weight:700;text-align:right;color:#6f42c1;" id="full_cn">&mdash;</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="padding:5px 6px;color:#6c757d;font-weight:600;">Net Investment</td>
                                                        <td style="padding:5px 6px;font-weight:800;text-align:right;color:#198754;" id="full_net">&mdash;</td>
                                                    </tr>
                                                </tbody>
                                            </table>

                                            <ul style="font-size:0.74rem;color:#5a5f6a;margin:10px 0 0;padding-left:18px;">
                                                <li>Pay the whole amount in one go, or in as many instalments as you like.</li>
                                                <li>The first payment must be at least <strong id="full_min_first_txt">&#8377;91,000</strong> (or the full amount, if it is lower).</li>
                                                <li>The balance must be cleared within <strong>7 days</strong> of the first payment.</li>
                                                <li>TDS is paid separately by you as a self-assessment &mdash; it is never added to or deducted from these payments.</li>
                                            </ul>
                                        </div>
                                        <div class="blink-warning mt-2"><i class="fas fa-exclamation-triangle me-1"></i>Beyond 7 days a penalty of 1% per day accrues on the unpaid balance</div>
                                    </div>

                                    <!-- 90 DAYS PLAN PANEL -->
                                    <div class="plan-panel" id="panel-90day">
                                        <div class="plan-info-box" style="background:#f3f0ff;border:1px solid #d4c8ff;">
                                            <div class="pi-title" style="color:#6f42c1;"><i class="fas fa-calendar-check me-1"></i>90-Day Payment Schedule</div>
                                            <div class="pi-cols">
                                                <div class="pi-col">
                                                    <div class="pi-label">Pay Now (Day 0)</div>
                                                    <div class="pi-val" style="color:#6f42c1;" id="p90_inst1">₹91,000</div>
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
                                                        <td style="padding:5px 6px;font-weight:700;text-align:right;color:#6f42c1;" id="p90_initial">₹91,000</td>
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
                                                <li>Pay <span id="p90_min_first_txt">₹91,000</span> today to confirm booking.</li>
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
                                    <div class="bene-row"><span class="bene-label">Plot Size</span><span class="bene-val" style="font-family:inherit;" id="recap-units">—</span></div>
                                    <div class="bene-row"><span class="bene-label">Gross</span><span class="bene-val" style="font-family:inherit;" id="recap-gross">—</span></div>
                                    <div class="bene-row" id="recap-savings-row" style="display:none;"><span class="bene-label">Savings</span><span class="bene-val text-success" style="font-family:inherit;" id="recap-savings">—</span></div>
                                    <div class="bene-row"><span class="bene-label">Pay Today</span><span class="bene-val" style="font-family:inherit;color:#198754;font-weight:800;" id="recap-pay-today">—</span></div>
                                </div>

                                <!-- ═══════════════════════════════════
                                     Mode Tiles (Pay Online / Bank / UPI)
                                ═══════════════════════════════════ -->
                                <div id="pay-mode-section">
                                    <div class="section-title" style="margin-bottom:8px;">How you pay</div>
                                    <?php /* The first payment on a unit purchase is made ONLINE only. The Bank Transfer and UPI
                                       tiles are switched off (their panels below are never shown, and PaymentController::createPayment
                                       refuses a manual unit purchase). The remaining balance is paid later from Pay Now. */ ?>
                                    <div class="row g-2 mb-2" id="pay-mode-tiles">
                                        <div class="col-12">
                                            <div class="mode-tile selected" data-mode="gateway" onclick="selectPayMode('gateway')">
                                                <i class="fas fa-shield-alt"></i>
                                                <span>Pay Online</span>
                                                <em class="mode-fee fee-charge">Charges Apply</em>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-muted mb-3" style="font-size:.76rem;line-height:1.45;">
                                        <i class="fas fa-info-circle me-1"></i>Your first payment is made online (cards, UPI, net banking, wallets).
                                        Any remaining balance is paid later from <strong>Pay Now</strong>.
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
                                                <?php /* Bank Transfer / UPI term removed: the first payment on a unit purchase is made online only.
                                                <li class="mb-1"><strong>Bank Transfer / UPI:</strong> Bank transfers are subject to realisation. UPI payments are instant and non-reversible. Transaction Reference ID and a clear receipt screenshot are mandatory for verification.</li>
                                                */ ?>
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
                                    <div class="form-check terms-check-wrap mb-2">
                                        <input class="form-check-input" type="checkbox" id="terms-check" disabled>
                                        <label class="form-check-label" for="terms-check">I have read and accept the Terms &amp; Conditions.</label>
                                    </div>
                                    <!-- P1-3: explicit project confirmation before payment -->
                                    <div class="form-check terms-check-wrap mb-3" id="confirm-project-wrap">
                                        <input class="form-check-input" type="checkbox" id="confirm-project"
                                               onchange="syncActionButtonsToTcState();">
                                        <label class="form-check-label" for="confirm-project">
                                            I confirm this purchase is for <strong id="confirm-project-name">this project</strong>.
                                        </label>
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
                                        <input type="text" class="mp-input manual-transid" id="inp_transid_bank"
                                               minlength="12" maxlength="30"
                                               oninput="validateTransid('bank')" onblur="validateTransid('bank')"
                                               placeholder="e.g. IMPS123456789">
                                        <div class="mp-hint">Enter your IMPS / NEFT / RTGS reference number (12&ndash;30 characters).</div>
                                        <div class="mp-err" id="err_transid_bank"></div>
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
                                        <input type="text" class="mp-input manual-transid" id="inp_transid_upi"
                                               minlength="12" maxlength="30"
                                               oninput="validateTransid('upi')" onblur="validateTransid('upi')"
                                               placeholder="e.g. 412345678901">
                                        <div class="mp-hint">Enter the 12-digit UPI transaction reference.</div>
                                        <div class="mp-err" id="err_transid_upi"></div>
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
<script src="<?=site_url("assets/js/app.js")?>"></script>

<script>
"use strict";

// ── PHP-side constants ────────────────────────────────────────────────────────
const TDS_RATE             = 0.01;
const BROKER_REG_FEE       = <?= (int) ($brokerRegFee ?? 5100) ?>;
const BROKER_REG_MAX_COUPON = 5000;   // Max coupon discount on broker reg fee — user always pays at least ₹100
const USER_TYPE            = '<?= $brokerinvestor ?>';
const HAS_PAID_INITIAL     = <?= $hasPaidInitial ? 'true' : 'false' ?>;
const IS_BROKER            = <?= $isBroker ? 'true' : 'false' ?>;
const IS_FIRST_TIME_BROKER  = <?= ($isBroker && !$hasPaidInitial) ? 'true' : 'false' ?>;
// "Activated" = the member has verified their profile. Unverified BROKERS
// (verified 0/1/2/5) can BROWSE projects but cannot purchase yet. INVESTORS are
// always allowed to purchase, verified or not (and never see the verify popup here).
const IS_ACTIVATED         = <?= (strtolower((string) session()->get('broker_investor')) === 'investor'
                                   || !in_array((string) session()->get('verified'), ['0','1','2','5'], true)) ? 'true' : 'false' ?>;
const PROFILE_URL          = '<?= site_url('profile') ?>';
const PARTIAL_PAY_ALLOWED   = <?= $partialPayAllowed ? 'true' : 'false' ?>;
const MAX_UNITS_PER_TXN    = 10;     // hard ceiling per transaction (unit projects only)

// Largest amount Razorpay will take in ONE order, in rupees. Read from the
// server (Settings → Integrations, else .env, else ₹5,00,000) so raising the
// account's limit does not need a code change.
//
// It matters here because Full Payment charges the whole total by default, and
// a basket above the cap was rejected BY THE GATEWAY every time — after the
// member had already committed to paying, with the raw gateway error on
// screen. Checking it here turns that into advice given before they commit.
const RZP_MAX_TXN = <?= (int) rzp_max_order_amount() ?>;

// PLOT-2: plot-type projects (e.g. Nova Grid) sell whole plots, so the per-txn
// UNIT cap does not apply — the plot size (95-185 sq.yд) is the quantity.
window.IS_PLOT_PROJECT = false;
window.PLOT_EFFECTIVE  = 0;   // effective ₹/sq.yд (list - launch discount)
window.PLOT_LIST       = 0;   // list ₹/sq.yд
function txnHardMax(stepMax){
    if (window.IS_PLOT_PROJECT) return Number.MAX_SAFE_INTEGER; // plot size governs
    return Math.min(MAX_UNITS_PER_TXN, stepMax > 0 ? stepMax : MAX_UNITS_PER_TXN);
}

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

// ── Plan rules — PHASE 3a of PAYMENT_PLANS_DESIGN.md ──────────────────────────
//
// These numbers used to be literals here. They now come from the payment_plans
// catalogue, per project, so an admin can change an amount, a tenure or an
// eligibility threshold without a code change.
//
// They stay `let` with their original names, reassigned by applyPlanRules()
// when a project is chosen. Every existing call site therefore keeps working
// untouched -- converting ~40 references to getters would have been a far
// larger change to a page that takes money, for no gain.
//
// PLAN_RULES falls back to the same values that used to be hardcoded when the
// catalogue is unseeded, so the page behaves identically either way.
window.PLAN_RULES = <?= json_encode($planRules ?? [], JSON_UNESCAPED_SLASHES) ?>;

// PHASE 3b: per project, whether plans are rendered from terms or from the four
// hand-written panels. Set when a project is chosen, since the answer differs
// per project while both paths exist.
window.PLAN_GENERIC_RENDER_MAP = <?= json_encode($planGenericRender ?? [], JSON_UNESCAPED_SLASHES) ?>;
window.PLAN_GENERIC_RENDER     = false;

// Show whichever of the two plan UIs this project uses. Only one is ever in the
// document, so nothing downstream sees both sets of ids.
function applyPlanRenderMode(projectId) {
    window.PLAN_GENERIC_RENDER = !!(window.PLAN_GENERIC_RENDER_MAP || {})[projectId];

    const generic = document.getElementById('generic-plan-wrap');
    const legacyTabs   = document.getElementById('plan-tabs-row');
    const legacyPanels = document.querySelectorAll('.plan-panel[id^="panel-"]');

    if (generic) generic.style.display = window.PLAN_GENERIC_RENDER ? '' : 'none';
    if (legacyTabs) legacyTabs.style.display = window.PLAN_GENERIC_RENDER ? 'none' : '';
    legacyPanels.forEach(el => { el.style.display = window.PLAN_GENERIC_RENDER ? 'none' : ''; });
}

let partBrackets  = [[3, 21000], [6, 31000], [null, 91000]];
let emiBrackets   = [[3, 21000], [6, 31000], [null, 91000]];
let emiAdminRule  = { type: 'bracket_or_percent', per_unit_upto: { qty: 3, amount: 3000 }, percent_above: 0.02 };
let planMinQty    = { full: 1, part: 1, emi: 1, '90day': 10 };
let planMaxQty    = { full: null, part: null, emi: null, '90day': null };

let PART_DAYS       = 30;      // balance within 30 days
let PLAN90_INITIAL  = 91000;   // 90-day Plan: pay today
let PLAN90_DAYS_45  = 45;      // 50% of balance at day 45
let PLAN90_DAYS_90  = 90;      // remaining at day 90
let EMI_TENURE      = 12;      // months
let EMI_RATE_FLAT   = 0.12;    // flat per annum
let FULL_MIN_FIRST  = 91000;   // 'full' floor; read as a plain number below

// Brackets are [upper bound inclusive, amount]; a null bound means "and above".
function bracketAmount(brackets, qty) {
    for (const pair of (brackets || [])) {
        const upto = pair[0], amount = pair[1];
        if (upto === null || qty <= upto) return amount;
    }
    return 0;
}

const partInitialPayment = (qty) => bracketAmount(partBrackets, qty);
const partInitial        = () => partInitialPayment(masterSoldUnits);

// Read the chosen project's rules into the values above. Called on project
// selection; a project with no catalogue rows keeps the defaults.
function applyPlanRules(projectId) {
    const set = (window.PLAN_RULES || {})[projectId];
    if (!set || !set.plans) return;

    const p = set.plans;

    // A plan's amount paid today is either quantity bands or one fixed amount.
    // A fixed amount is treated as a single open-ended band, so an admin who
    // switches a plan to "A fixed amount" is actually obeyed here — only the
    // bands used to be read, and the page kept showing the old default.
    const bandsOf = (plan, current) => {
        const dp = plan && plan.down_payment;
        if (!dp) return current;
        if (dp.type === 'bracket' && dp.brackets) return dp.brackets;
        if (dp.type === 'fixed' && typeof dp.amount === 'number') return [[null, dp.amount]];
        return current;
    };
    partBrackets = bandsOf(p.part, partBrackets);
    emiBrackets  = bandsOf(p.emi,  emiBrackets);
    if (p.emi && p.emi.admin_fee)  emiAdminRule = p.emi.admin_fee;
    if (p.emi && p.emi.interest && typeof p.emi.interest.rate === 'number') {
        EMI_RATE_FLAT = p.emi.interest.rate;
    }
    if (p.emi && p.emi.instalments && p.emi.instalments.count) {
        EMI_TENURE = p.emi.instalments.count;
    }
    if (p['90day'] && p['90day'].down_payment && typeof p['90day'].down_payment.amount === 'number') {
        PLAN90_INITIAL = p['90day'].down_payment.amount;
    }
    if (p['90day'] && p['90day'].instalments && p['90day'].instalments.items) {
        const items = p['90day'].instalments.items;
        if (items[0] && typeof items[0].offset_days === 'number') PLAN90_DAYS_45 = items[0].offset_days;
        if (items[1] && typeof items[1].offset_days === 'number') PLAN90_DAYS_90 = items[1].offset_days;
    }
    if (p.part && p.part.instalments && p.part.instalments.items && p.part.instalments.items[0]) {
        const d = p.part.instalments.items[0].offset_days;
        if (typeof d === 'number') PART_DAYS = d;
    }
    if (p.full && p.full.down_payment && typeof p.full.down_payment.min === 'number') {
        FULL_MIN_FIRST = p.full.down_payment.min;
    }

    // Every plan the project offers, not a fixed four. This loop named the
    // four codes the site launched with, so a plan added since had no entry in
    // planMinQty -- and planEligible() refuses a plan it has no minimum for.
    // The plan existed, priced correctly and was returned by the catalogue; it
    // simply never appeared, at any quantity.
    Object.keys(p).forEach(function (code) {
        planMinQty[code] = (p[code].min_qty === null || p[code].min_qty === undefined) ? 1 : p[code].min_qty;
        planMaxQty[code] = (p[code].max_qty === undefined) ? null : p[code].max_qty;
    });

    refreshPlanStaticText();
}

// The figures above (FULL_MIN_FIRST, PLAN90_INITIAL) drive every CALCULATION
// already, but a few spots print that same figure into plain text at page
// load and never touch it again -- the tab subtitles, the 90-Day schedule's
// "Pay Now (Day 0)" / "Initial Payment (Today)" cells, and both plans' terms
// bullets. Those were still reading the hardcoded default even after an admin
// changed the catalogue, because nothing re-rendered them. Called once per
// applyPlanRules(), so a project switch keeps these in step too.
function refreshPlanStaticText() {
    const money = n => '₹' + Number(n || 0).toLocaleString('en-IN');

    const fullTabSub = document.getElementById('plan-tab-full-sub');
    if (fullTabSub) fullTabSub.textContent = money(FULL_MIN_FIRST) + ' min · clear in 7 days';

    const fullMinTxt = document.getElementById('full_min_first_txt');
    if (fullMinTxt) fullMinTxt.textContent = money(FULL_MIN_FIRST);

    const p90TabSub = document.getElementById('plan-tab-90day-sub');
    if (p90TabSub) p90TabSub.textContent = money(PLAN90_INITIAL) + ' today · ' + PLAN90_DAYS_45 + '+' + (PLAN90_DAYS_90 - PLAN90_DAYS_45);

    const p90Inst1 = document.getElementById('p90_inst1');
    if (p90Inst1) p90Inst1.textContent = money(PLAN90_INITIAL);

    const p90Initial = document.getElementById('p90_initial');
    if (p90Initial) p90Initial.textContent = money(PLAN90_INITIAL);

    const p90MinTxt = document.getElementById('p90_min_first_txt');
    if (p90MinTxt) p90MinTxt.textContent = money(PLAN90_INITIAL);
}

// Plan eligibility (by qty). Read from the catalogue's eligibility rules.
const planEligible = (plan, qty) => {
    if (qty < 1) return false;
    const min = planMinQty[plan];
    const max = planMaxQty[plan];
    if (min === undefined) return false;          // unknown plan
    if (qty < min) return false;
    if (max !== null && max !== undefined && qty > max) return false;
    return true;
};

// The generic renderer lives in its own partial and cannot see a top-level
// const declared in this script block. It read window.planEligible, found
// undefined, and fell back to treating every plan as eligible -- which put the
// 90-day plan in front of a single-unit buyer.
window.planEligible = planEligible;

// ── Full Payment ──────────────────────────────────────────────────────────────
// The one plan where the member names today's amount. Two bounds:
//
//   floor  ₹91,000, or the whole total when that is less than ₹91,000 (a small
//          single-unit purchase must not become unpayable).
//   cap    the total payable — Gross − RoI − Credit Note. Both discounts come
//          off here, unlike every other plan: their "pay today" is a fixed
//          initial and the RoI reduces the later balance instead. When today's
//          payment can BE the total, the RoI has to be inside it or the member
//          is asked for more than they owe.
// FULL_MIN_FIRST is declared with the other catalogue-driven values above.
let   fullAmount     = 0;        // what the member has typed; 0 = not yet set

const fullTotalPayable = () => Math.max(0, Math.round(masterGross - roiDiscount - couponDiscount));
const fullMinFirst     = () => Math.min(FULL_MIN_FIRST, fullTotalPayable());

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
// Catalogue-driven — see applyPlanRules(). Same brackets as Part Pay; the
// middle band read 33,000 until 2026-08-24, which was a typo.
const emiDownPayment = (qty) => bracketAmount(emiBrackets, qty);

const emiAdminFee = (qty, netInvestment) => {
    const r = emiAdminRule || {};
    if (r.type === 'flat')    return r.amount || 0;
    if (r.type === 'percent') return Math.round(netInvestment * (r.rate || 0));
    if (r.type === 'bracket_or_percent') {
        const upto = (r.per_unit_upto && r.per_unit_upto.qty) || 0;
        if (qty > 0 && qty <= upto) return ((r.per_unit_upto && r.per_unit_upto.amount) || 0) * qty;
        return Math.round(netInvestment * (r.percent_above || 0));
    }
    return 0;
};

const emiNetGross   = () => Math.max(0, masterGross - roiDiscount - couponDiscount);
const emiDP         = () => emiDownPayment(masterSoldUnits);
const emiAdmin      = () => emiAdminFee(masterSoldUnits, emiNetGross());
// Financed balance = Net Investment − amount actually paid today. Because the
// credit note reduces BOTH Net Investment and the down payment paid today, it
// cancels out of the financed balance: (Gross−RoI−CN) − (DP−CN) = Gross−RoI−DP.
// So the credit note reduces only today's payment and never inflates interest;
// the RoI still reduces the financed balance (future instalments), as intended.
const emiBalance    = () => Math.max(0, emiNetGross() - payableToday());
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
// TDS base = what the buyer actually pays out of pocket = amount paid today
// (down payment less any credit note) + the 12 instalments.
const emiTds        = () => Math.round((payableToday() + emiTotalBal()) * TDS_RATE);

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
// Whole rupees, for round figures like a payment limit where trailing
// ".00" is noise rather than precision.
const fmt0  = n  => '₹' + Math.round(n).toLocaleString('en-IN');
const safeNum = v => parseFloat(String(v).replace(/,/g, '')) || 0;
const setV  = (id, v) => { const e = gel(id); if (e) e.value = v; };
const showEl = id => { const e = gel(id); if (e) e.classList.remove('d-none'); };
const hideEl = id => { const e = gel(id); if (e) e.classList.add('d-none'); };

// ── Load project on ready ─────────────────────────────────────────────────────
jQuery(document).ready(() => {
    initProjectSelection();   // P1-1/P1-2: choose/preselect the project (was loadProject(1))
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
            // The name is ellipsised to fit; keep the whole thing reachable on
            // hover so a member can still confirm they picked the right file.
            title.title       = f.name;
            sub.textContent   = f.type.toUpperCase().replace('IMAGE/', '') + ' · ' + fmtSize(f.size);
        } else {
            wrap.classList.remove('is-filled');
            title.innerHTML   = origTitle;
            title.removeAttribute('title');
            sub.textContent   = origSub;
        }
    });
}

// ── Multi-project selection (P1-1/P1-2) ───────────────────────────────────────
window.SELECTED_PROJECT_ID = null;
window.PROJECT_COUNT       = <?= count($projects) ?>;

// Lock in a project: bind the hidden field, show the locked header, load pricing.
function selectProject(id) {
    id = parseInt(id) || 0;
    if (!id) return;
    window.SELECTED_PROJECT_ID = id;
    setV('f_project_id', String(id));

    // Load this project's plan rules before any figure is computed — plans are
    // per project, and a switch must not leave the previous project's amounts
    // in place. PHASE 3a of PAYMENT_PLANS_DESIGN.md.
    applyPlanRules(id);
    applyPlanRenderMode(id);

    const card = document.querySelector('.mp-proj-card[data-project-id="' + id + '"]');
    const name = card ? card.getAttribute('data-project-name') : ('Project ' + id);
    const hn = document.getElementById('projectHeaderName');
    if (hn) hn.textContent = name;

    document.getElementById('projectChooser')?.classList.add('d-none');
    document.getElementById('projectHeader')?.classList.remove('d-none');

    loadProject(id);   // fetches this project's live price/availability
}

// Return to the chooser: clears the selection + dependent UI so nothing from the
// previous project rides along.
function changeProject() {
    // Tear down any payment stage already open for the PREVIOUS project — the
    // plan card, the Make Payment card, the locked summary and any applied
    // discounts. Without this, switching project left a live payment screen for
    // the old project on screen (and payable) beneath the chooser.
    if (typeof unlockUnits === 'function') unlockUnits();

    window.SELECTED_PROJECT_ID = null;
    window.IS_PLOT_PROJECT = false;
    setV('f_project_id', '');
    setV('f_plot_id', ''); setV('f_plot_no', '');

    // Clear both confirmation gates so nothing carries over.
    const _pc = document.getElementById('confirm-project'); if (_pc) _pc.checked = false;
    const _tc = document.getElementById('terms-check');     if (_tc) _tc.checked = false;
    if (typeof syncActionButtonsToTcState === 'function') syncActionButtonsToTcState();

    document.getElementById('projectHeader')?.classList.add('d-none');
    document.getElementById('purchaseUnitsCard')?.classList.add('d-none');
    document.getElementById('SoldOut')?.classList.add('d-none');
    document.getElementById('projectChooser')?.classList.remove('d-none');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// On load: reveal the shell, then auto-select (1 project) / preselect (?project=)
// / show the chooser (multiple projects).
function initProjectSelection() {
    jQuery('#page-loader').hide();
    jQuery('#main-content').fadeIn();

    const openCards = Array.from(document.querySelectorAll('.mp-proj-card:not(.is-soldout)'));
    if (openCards.length === 0) return;   // e.g. broker registration-first page (no chooser)

    const pre = parseInt(new URLSearchParams(window.location.search).get('project')) || 0;
    if (openCards.length === 1) {
        selectProject(parseInt(openCards[0].getAttribute('data-project-id')));
    } else if (pre && document.querySelector('.mp-proj-card[data-project-id="' + pre + '"]:not(.is-soldout)')) {
        selectProject(pre);
    } else {
        document.getElementById('projectChooser')?.classList.remove('d-none');
    }
}

// ── PLOT-2: plot picker (for project_type = 'plot', e.g. Nova Grid) ───────────
function renderPlotMode(res) {
    window.IS_PLOT_PROJECT = true;
    const eff  = safeNum(res.current_value_raw ?? res.unit_base_price);
    const list = safeNum(res.list_unit_price ?? eff);
    const off  = safeNum(res.launch_discount_per_unit ?? Math.max(0, list - eff));
    window.PLOT_EFFECTIVE = eff; window.PLOT_LIST = list;

    const title = document.getElementById('unitsCardTitle');
    if (title) title.innerHTML = '<i class="fas fa-map-location-dot me-2"></i>Select Your Plot';
    document.getElementById('unitModeBlock')?.classList.add('d-none');
    document.getElementById('plotModeBlock')?.classList.remove('d-none');

    const listEl = document.getElementById('plot_list_price');
    if (listEl) listEl.textContent = (list > eff) ? ('₹' + list.toLocaleString('en-IN')) : '';
    document.getElementById('plot_eff_price').textContent = eff.toLocaleString('en-IN');
    document.getElementById('plot_off_line').textContent = (off > 0)
        ? ('Launch discount ₹' + off.toLocaleString('en-IN') + '/sq.yd applied') : '';

    // unit_cost drives calculateTotal + masterGross (qty × unit_cost).
    document.getElementById('unit_cost').value = eff;

    const sizes = Array.isArray(res.plot_sizes) ? res.plot_sizes : [];
    const sizeSel = document.getElementById('plot_size_sel');
    if (!sizes.length) {
        const so = document.getElementById('SoldOut');
        if (so) {
            const h = so.querySelector('h5'); const t = so.querySelector('p');
            if (h) h.textContent = 'No plots available';
            if (t) t.textContent = 'There are no plots on sale in this project right now. Please check back soon.';
        }
        document.getElementById('SoldOut')?.classList.remove('d-none');
        document.getElementById('purchaseUnitsCard')?.classList.add('d-none');
        return;
    }
    document.getElementById('SoldOut')?.classList.add('d-none');
    // Units card visible to all members (incl. unverified brokers); the
    // purchase action is gated on verification in proceedToPayment().
    document.getElementById('purchaseUnitsCard')?.classList.remove('d-none');

    sizeSel.innerHTML = sizes.map(s => {
        const sz = Math.round(safeNum(s.size_value));
        return `<option value="${sz}">${sz} Sq. Yards · ${s.available} available</option>`;
    }).join('');
    onPlotSizeChange();

    // Offer the layout map only when this project actually has one loaded.
    const mapWrap = document.getElementById('plotMapPrimary');
    const listWrap = document.getElementById('plotListPicker');
    if (mapWrap) {
        mapWrap.classList.add('d-none');
        if (listWrap) { listWrap.classList.remove('d-none'); }
        jQuery.ajax({
            url: '<?= site_url("properties/plotmap/") ?>' + window.SELECTED_PROJECT_ID,
            type: 'GET', dataType: 'json',
            success(m) {
                if (!m || !m.plots || !m.plots.length) { return; }
                window.PLOT_MAP = m;
                // Map-enabled project: lead with the map, keep the list as a
                // fallback behind a link.
                mapWrap.classList.remove('d-none');
                if (listWrap) { listWrap.classList.add('d-none'); }
            },
            error() { /* no map for this project — the list picker stands alone */ }
        });
    }
}

/* Billing rule, mirroring App\Models\ProjectPlotModel::billableUnits():
   a fractional plot area bills as whole sq.yd, rounded to nearest. The server
   re-applies the same rule when the plot is held, so the two cannot diverge. */
function billableUnits(area) { return Math.round(safeNum(area)); }

function onPlotSizeChange() {
    const size = parseInt(document.getElementById('plot_size_sel').value) || 0;
    const pid  = window.SELECTED_PROJECT_ID;
    const noSel = document.getElementById('plot_no_sel');
    noSel.innerHTML = '<option>Loading…</option>';
    if (!pid || !size) return;
    jQuery.ajax({
        url: '<?= site_url("properties/getplots/") ?>' + pid + '/' + size,
        type: 'GET', dataType: 'json',
        success(r) {
            const plots = (r && r.plots) ? r.plots : [];
            if (!plots.length) { noSel.innerHTML = '<option value="">No plots available</option>'; onPlotChange(); return; }
            noSel.innerHTML = plots.map(p =>
                `<option value="${p.id}" data-no="${p.plot_no}" data-area="${safeNum(p.size_value)}" data-size="${billableUnits(p.size_value)}">${p.plot_no}${p.block ? ' · Block ' + p.block : ''}</option>`).join('');
            // A plot chosen on the map preselects itself here, so the map and the
            // dropdown stay one and the same selection.
            if (window.__mapPickPlotId) {
                noSel.value = String(window.__mapPickPlotId);
                window.__mapPickPlotId = null;
            }
            onPlotChange();
        },
        error() { noSel.innerHTML = '<option value="">Error loading plots</option>'; }
    });
}

function onPlotChange() {
    const noSel  = document.getElementById('plot_no_sel');
    const opt    = noSel.options[noSel.selectedIndex];
    const plotId = opt ? opt.value : '';
    const plotNo = opt ? (opt.getAttribute('data-no') || '') : '';
    const size   = opt ? (parseInt(opt.getAttribute('data-size')) || (parseInt(document.getElementById('plot_size_sel').value) || 0)) : 0;

    setV('f_plot_id', plotId);
    setV('f_plot_no', plotNo);

    // Feed the existing engine: proj_units = plot size (unit_cost = effective).
    const projUnits = document.getElementById('proj_units');
    if (projUnits) projUnits.value = size;

    const area  = opt ? safeNum(opt.getAttribute('data-area')) : 0;
    const eff   = window.PLOT_EFFECTIVE;
    const total = size * eff;

    // Plot areas are fractional; billing is per whole sq.yd. Say so plainly
    // rather than quietly charging for a different number than we display.
    const areaTxt = (area > 0 && Math.abs(area - size) > 0.004)
        ? `${area.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})} sq.yd · billed as ${size}`
        : `${size} sq.yd`;

    document.getElementById('plot_total_line').innerHTML =
        (size > 0 && plotId)
          ? `Plot total: ₹${total.toLocaleString('en-IN')}<small>${plotNo} · ${areaTxt} × ₹${eff.toLocaleString('en-IN')}</small>`
          : '';

    // Keep the map-first summary card in step with the selection.
    const card = document.getElementById('plotPickedCard');
    if (card) {
        if (plotId) {
            card.classList.remove('d-none');
            document.getElementById('pk_no').textContent = 'Plot ' + plotNo;
            document.getElementById('pk_meta').textContent =
                areaTxt + ' × ₹' + eff.toLocaleString('en-IN') + '  =  ₹' + total.toLocaleString('en-IN');
            const lbl = document.getElementById('openPlotMapLabel');
            if (lbl) { lbl.textContent = 'Change plot on the map'; }
        } else {
            card.classList.add('d-none');
        }
    }
    calculateTotal();
    refreshLockedPlot();
}

// The review/payment panel is already open and the buyer picked a different plot size or
// number: re-price everything in place instead of sending them back to the start.
function refreshLockedPlot() {
    const locked = document.getElementById('locked-summary');
    if (!window.IS_PLOT_PROJECT || !locked || locked.style.display !== 'block') return;

    const size   = parseInt(document.getElementById('proj_units')?.value) || 0;
    const plotNo = document.getElementById('f_plot_no')?.value || '';
    const plotId = document.getElementById('f_plot_id')?.value || '';
    if (!plotId || size < 1) { unlockUnits(); return; }   // nothing valid chosen -> back to the picker

    const price  = safeNum(document.getElementById('unit_cost').value);
    const fmtINR = (n) => Math.round(n).toLocaleString('en-IN');
    const lp  = document.getElementById('locked_plot');      if (lp)  lp.textContent  = plotNo + ' · ' + size + ' sq.yd';
    const lu  = document.getElementById('locked_units');     if (lu)  lu.textContent  = size + ' sq.yd';
    const luc = document.getElementById('locked_unit_cost'); if (luc) luc.textContent = '₹' + fmtINR(price);
    const lc  = document.getElementById('locked_calc');      if (lc)  lc.textContent  = size + ' × ₹' + fmtINR(price);
    const la  = document.getElementById('locked_amount');    if (la)  la.textContent  = '₹' + fmtINR(size * price);

    const pc = document.getElementById('confirm-project'); if (pc) pc.checked = false;   // re-confirm the new plot
    if (typeof syncActionButtonsToTcState === 'function') syncActionButtonsToTcState();
    requantify();   // re-runs plan eligibility, discounts and the payment summary
}

function loadProject(id) {
    jQuery.ajax({
        url: '<?= site_url("properties/getproject/") ?>' + id,
        type: 'GET', dataType: 'json',
        success(res) {
            jQuery('#page-loader').hide();
            jQuery('#main-content').fadeIn();
            if (!res || res.error) return;

            renderProjectDetails(res);

            // ── PLOT-2: plot-type projects use a plot picker, not a quantity stepper ──
            if ((res.project_type || 'unit') === 'plot') { return renderPlotMode(res); }

            // Unit mode (farming): ensure the stepper is shown (e.g. after a
            // "Change project" from a plot project) and the plot cap is off.
            window.IS_PLOT_PROJECT = false;
            document.getElementById('unitModeBlock')?.classList.remove('d-none');
            document.getElementById('plotModeBlock')?.classList.add('d-none');
            {
                const _t = document.getElementById('unitsCardTitle');
                if (_t) _t.innerHTML = '<i class="fas fa-layer-group me-2"></i>Select Plot';
            }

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
                // Visible to all members; purchase gated on verification.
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
            // The buyer's "Left" is the project's REAL remaining inventory
            // (total − everything already committed: Approved, Part, and the
            // in-verification New/AVerified rows), so it drops by exactly the
            // quantity bought on the next load and never looks like a fixed
            // lot number. It used to show the internal pricing-step residual
            // (490/500/990…), which barely moved and read as hardcoded.
            document.getElementById('avl_text').textContent =
                totalLeft.toLocaleString('en-IN') + (totalLeft === 1 ? ' unit left' : ' units left');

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

function renderProjectDetails(res) {
    const panel = document.getElementById('projectDetailPanel');
    if (!panel) return;
    const set = (id, value) => { const el = document.getElementById(id); if (el) el.textContent = value || '—'; };
    // Project descriptions are entered through the admin rich-text editor.
    // This compact purchase card is plain text, so remove editor markup
    // instead of displaying tags such as "<h6>" to the member (or injecting
    // untrusted HTML into the page).
    const descriptionText = (value) => {
        let text = String(value || '');
        for (let pass = 0; pass < 2; pass++) {
            const parsed = new DOMParser().parseFromString(text, 'text/html').body.textContent.trim();
            if (parsed === text) break;
            text = parsed;
        }
        return text.replace(/\s+/g, ' ').trim();
    };
    const location = [res.project_address || res.location, res.city, res.state, res.pin_code].filter(Boolean).join(', ');
    set('projectDetailTitle', res.project_name || 'Project details');
    set('projectDetailDescription', descriptionText(res.description)
        || 'Review the project location before choosing your payment plan.');
    set('projectDetailLocation', location);
    panel.classList.remove('d-none');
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
    const hardMax = txnHardMax(stepMax);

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

    // The stepper stays live after "Proceed to Payment" (lockUnits() no
    // longer hides it for quantity projects), so a change here has to flow
    // through to the plan panel exactly as it did at the original Proceed
    // click — otherwise the number on screen and what actually gets charged
    // drift apart. Debounced: typing a 2-digit quantity fires 'input' once
    // per keystroke, and this re-validates a coupon/RoI code against the
    // server on every call.
    if (!window.IS_PLOT_PROJECT && document.getElementById('payment-panel-col')?.style.display === 'block') {
        clearTimeout(window._requantifyTimer);
        window._requantifyTimer = setTimeout(requantify, 300);
    }
}

// Re-run the same pricing pipeline goPayment() runs at Proceed, for a
// quantity change made AFTER proceeding (stepper is left live for exactly
// this). Keeps masterGross/masterSoldUnits, plan eligibility, RoI/coupon and
// every figure on screen in step with the new quantity.
function requantify() {
    const pQty  = document.getElementById('proj_units');
    const price = safeNum(document.getElementById('unit_cost').value);
    const qty   = parseInt(pQty?.value) || 0;
    if (qty < 1 || price <= 0) return;

    masterGross     = Math.round(qty * price);
    masterSoldUnits = qty;
    setV('f_sold_units',    masterSoldUnits);
    setV('f_amount_billed', masterGross);

    const fmtINR = (n) => Math.round(n).toLocaleString('en-IN');
    const lu = document.getElementById('locked_units');
    if (lu) lu.textContent = qty + ' unit' + (qty !== 1 ? 's' : '');
    const luc = document.getElementById('locked_unit_cost');
    if (luc) luc.textContent = '₹' + fmtINR(price);
    const lc = document.getElementById('locked_calc');
    if (lc) lc.textContent = qty + ' × ₹' + fmtINR(price);
    const la = document.getElementById('locked_amount');
    if (la) la.textContent = '₹' + fmtINR(masterGross);

    // A plan can become in/eligible at the new quantity (e.g. 90-Day needs
    // 10+ units) — setupPlanTabs() auto-selects an eligible plan if the
    // current one no longer qualifies, same as it does at Proceed.
    setupPlanTabs();
    activatePlanTabUI(selectedPlan);

    if (roiCodeData) recomputeRoiForPlan();
    if (couponDiscount > 0) {
        const code = document.getElementById('inp_coupon_code').value.trim().toUpperCase();
        if (code) applyCoupon();
    }

    refreshSummary();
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
    const hardMax = txnHardMax(stepMax);
    if (qty > hardMax) qty = hardMax;
    if (qty < 1) qty = 1;
    pQty.value = qty;
    calculateTotal();
}

// ── Proceed from Card 1 → Card 2 (Select Plan) ───────────────────────────────
// "Verify your profile" popup — same look as the dashboard one. Shown when an
// unverified member tries to purchase (they may browse, but not buy, until
// their profile is verified; registration itself is free).
function showVerifyProfilePopup() {
    if (document.getElementById('verifyProfileOverlay')) return;
    const ov = document.createElement('div');
    ov.id = 'verifyProfileOverlay';
    ov.style.cssText = 'position:fixed;inset:0;z-index:10800;background:rgba(15,23,42,.55);display:flex;align-items:center;justify-content:center;padding:20px;';
    ov.innerHTML =
        '<div style="background:#fff;max-width:420px;width:100%;border-radius:16px;box-shadow:0 24px 60px rgba(0,0,0,.28);overflow:hidden;font-family:inherit;">' +
          '<div style="background:linear-gradient(135deg,#4f5bd5,#5b6af8);padding:26px 24px;text-align:center;color:#fff;">' +
            '<div style="width:66px;height:66px;border-radius:50%;background:rgba(255,255,255,.18);display:inline-flex;align-items:center;justify-content:center;margin-bottom:12px;">' +
              '<svg viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:32px;height:32px;"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><path d="M9 12l2 2 4-4"></path></svg>' +
            '</div>' +
            '<h4 style="margin:0;font-weight:700;color:#fff !important;">Verify your profile</h4>' +
          '</div>' +
          '<div style="padding:22px 24px;text-align:center;color:#475569;font-size:.92rem;line-height:1.5;">' +
            'Your account is not verified yet. Complete your profile details to activate your account and start purchasing — <strong>no registration fee</strong>.' +
            '<div style="margin-top:20px;display:flex;gap:10px;justify-content:center;flex-wrap:wrap;">' +
              '<a href="' + PROFILE_URL + '" style="background:#4f5bd5;color:#fff;font-weight:600;padding:11px 22px;border-radius:9px;text-decoration:none;">Complete Profile</a>' +
              '<button type="button" onclick="document.getElementById(\'verifyProfileOverlay\').remove();" style="background:#eef1f6;color:#475569;font-weight:600;padding:11px 20px;border-radius:9px;border:0;cursor:pointer;">Later</button>' +
            '</div>' +
          '</div>' +
        '</div>';
    document.body.appendChild(ov);
}

function goPayment(type) {
    paymentType = type;

    // Unverified members may browse but not purchase (registration is free and
    // handled via profile completion, so it is exempt from this gate).
    if (!IS_ACTIVATED && type !== 'registration') {
        showVerifyProfilePopup();
        return;
    }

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
        setV('f_project_id',        '0');   // P1-5: registration is project-independent
        // P1-3: registration has no project to confirm — hide that gate.
        document.getElementById('confirm-project-wrap')?.classList.add('d-none');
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
        const hardMax = txnHardMax(stepMax);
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
    // P1-1: a unit purchase carries the SELECTED project (registration stays
    // project 1 for now; P1-5 makes registration project-independent).
    setV('f_project_id',        (type === 'registration') ? '0' : (window.SELECTED_PROJECT_ID ? String(window.SELECTED_PROJECT_ID) : ''));
    setV('f_sold_units',        masterSoldUnits);
    setV('f_amount_billed',     masterGross);
    setV('f_brokerorinvestor',  USER_TYPE);
    setV('f_apinv',             (USER_TYPE === 'Investor' && HAS_PAID_INITIAL) ? '1' : '0');
    // Investing never changes a broker into an investor. Classification is
    // maintained on the server and can only be changed by an authorised admin.
    setV('f_upgradeToInvestor', '0');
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

    // PHASE 3b: in generic mode there is one panel serving every plan, so it
    // must stay active. Clearing .active across all .plan-panel elements and
    // then looking for panel-<code> -- which does not exist there -- would hide
    // the only panel on the page.
    if (window.PLAN_GENERIC_RENDER) {
        const gp = document.getElementById('generic-plan-panel');
        if (gp) gp.classList.add('active');
        return;
    }

    document.querySelectorAll('.plan-panel').forEach(p => p.classList.remove('active'));
    const panel = document.getElementById('panel-' + plan);
    if (panel) panel.classList.add('active');
}

// User clicked a plan tab in card 2
function selectPlan(plan) {
    // Both tab rows exist in the document while the flag is per project, so
    // read the one actually on screen -- otherwise a hidden legacy tab decides
    // whether a visible generic tab is clickable.
    const scope = window.PLAN_GENERIC_RENDER
        ? document.getElementById('generic-plan-tabs')
        : document.getElementById('plan-tabs-row');
    const tabEl = (scope || document).querySelector(`.plan-tab[data-plan="${plan}"]`);
    if (tabEl && tabEl.classList.contains('disabled')) return;

    if (plan !== selectedPlan) {
        // Drop any amount typed for the previous plan.
        fullAmount = 0;
        const fa = document.getElementById('full_amount');
        if (fa) fa.value = '';
        const fe = document.getElementById('full_amount_err');
        if (fe) fe.style.display = 'none';
    }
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

    // Quantity projects: the stepper stays live after Proceed — changing it
    // re-quantifies in place (see requantify()) instead of forcing a
    // lock/"Change Units"/re-Proceed round trip. Plot mode is different:
    // picking another plot is a bigger action, so that picker still locks
    // and falls back to the "Change Plot" button.
    // Plot mode now behaves like the quantity stepper: the size / plot-number pickers
    // stay on screen after Proceed, and choosing another plot re-prices the review in
    // place (see refreshLockedPlot()) - no "Change Plot" round trip.
    const _isPlot = !!window.IS_PLOT_PROJECT;
    if (_isPlot) {
        document.getElementById('unitModeBlock')?.classList.add('d-none');
    }
    document.getElementById('changePlotBtn')?.classList.add('d-none');

    const gross = Math.round(qty * price);
    const fmtINR = (n) => Math.round(n).toLocaleString('en-IN');

    // ── P1-3: restate the project (and plot) in the review, and require an
    // explicit confirmation before any payment button becomes active. ──
    const _projName = document.getElementById('projectHeaderName')?.textContent?.trim() || 'this project';
    const _lp = document.getElementById('locked_project');       if (_lp) _lp.textContent = _projName;
    const _cn = document.getElementById('confirm-project-name'); if (_cn) _cn.textContent = _projName;
    const _pc = document.getElementById('confirm-project');      if (_pc) _pc.checked = false;   // re-confirm every time
    document.getElementById('confirm-project-wrap')?.classList.remove('d-none');   // unit/plot purchase: confirmation required

    const _plotRow = document.getElementById('locked_plot_row');
    const _plotNo  = document.getElementById('f_plot_no')?.value || '';
    if (_plotRow) {
        if (_isPlot && _plotNo) {
            _plotRow.classList.remove('d-none');
            document.getElementById('locked_plot').textContent = _plotNo + ' · ' + qty + ' sq.yd';
        } else {
            _plotRow.classList.add('d-none');
        }
    }
    const _ul = document.getElementById('locked_units_label');
    if (_ul) _ul.textContent = _isPlot ? 'Plot Size' : 'Units';

    document.getElementById('locked_units').textContent     = _isPlot
        ? (qty + ' sq.yd')
        : (qty + ' unit' + (qty !== 1 ? 's' : ''));
    document.getElementById('locked_unit_cost').textContent = '₹' + fmtINR(price);
    document.getElementById('locked_calc').textContent      = qty + ' × ₹' + fmtINR(price);
    document.getElementById('locked_amount').textContent    = '₹' + fmtINR(gross);
    syncActionButtonsToTcState();
    document.getElementById('locked-summary').style.display  = 'block';
    document.getElementById('proceed-btn-wrap').style.display = 'none';
}

// Unlock: re-enable the quantity input and hide both payment panel columns
function unlockUnits() {
    const pQty = document.getElementById('proj_units');
    if (pQty) pQty.disabled = false;
    document.querySelectorAll('.qty-stepper button').forEach(b => b.disabled = false);

    // Restore whichever picker this project actually uses — the other one
    // stays hidden, same split lockUnits() and the rest of the page use.
    if (window.IS_PLOT_PROJECT) {
        document.getElementById('plotModeBlock')?.classList.remove('d-none');
    } else {
        document.getElementById('unitModeBlock')?.classList.remove('d-none');
    }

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
    } else if (selectedPlan === 'full') {
        // Full Payment: today's payment is whatever the member entered, clamped
        // to [floor, total]. Unset (0) defaults to the whole total — the common
        // case is paying it all at once.
        const cap   = fullTotalPayable();
        const floor = fullMinFirst();
        net = fullAmount > 0 ? Math.min(Math.max(fullAmount, floor), cap) : cap;
        tds = 0;
    } else {
        // Unknown plan — charge nothing rather than guess an amount.
        net = 0;
        tds = 0;
    }

    return { gross, tds, net };
}

// ── Amount actually payable TODAY ─────────────────────────────────────────────
// The plan's initial down payment (calcNet().net) reduced ONLY by an applied
// CREDIT NOTE, floored at zero. This drives the "Pay Today" recap, the gateway
// "Pay Now" amount and the charged `amount_paid`.
//
// Business rule (confirmed):
//   • Credit Note  → money off TODAY's payment.
//   • RoI code     → a discount on the TOTAL; it does NOT change Pay Today, it
//                    reduces the future balance/instalments per the plan (already
//                    handled via discountedTotal / emiNetGross). So RoI is NOT
//                    subtracted here.
//
// The backend derives balance from Net Billed − amount_paid, so the total still
// comes out to Gross − RoI − Credit Note, with the credit note landing on today
// and the RoI on the balance.
function payableToday() {
    if (paymentType === 'registration') {
        // Registration is a flat fee discounted by a capped credit note.
        return Math.max(0, BROKER_REG_FEE - Math.min(couponDiscount, BROKER_REG_MAX_COUPON));
    }
    const { net } = calcNet();
    if (selectedPlan === 'full') {
        // Already net of BOTH discounts — fullTotalPayable() subtracts the RoI
        // and the credit note before the member's amount is clamped to it.
        // Subtracting the credit note again here would deduct it twice.
        return Math.max(0, net);
    }
    return Math.max(0, net - couponDiscount);   // credit note only; RoI does not touch today
}

// True when the CREDIT NOTE alone covers the whole of today's payment, so no
// online payment is needed — the credit-note confirm path is used instead.
// (RoI cannot cover today's payment; it only reduces the future balance.)
function discountCoversToday() {
    if (paymentType === 'registration') {
        return Math.min(couponDiscount, BROKER_REG_MAX_COUPON) >= BROKER_REG_FEE;
    }
    const { net } = calcNet();
    if (selectedPlan === 'full') {
        // net is already post-credit-note, so "the note covers it" means the
        // remaining payable has been reduced to nothing.
        return net <= 0 && fullTotalPayable() <= 0 && (roiDiscount + couponDiscount) > 0;
    }
    return couponDiscount >= net && net > 0;
}

// ── Full Payment: the member's amount ────────────────────────────────────────
// Validated on every keystroke rather than only at submit, because the two
// bounds (the ₹91,000 floor and the total) are not obvious from the field
// alone, and the people using this are not going to read an error at the end.
function onFullAmountInput() {
    const el  = document.getElementById('full_amount');
    const err = document.getElementById('full_amount_err');
    if (!el) return;

    const cap   = fullTotalPayable();
    const floor = fullMinFirst();
    const raw   = parseInt(el.value, 10);

    fullAmount = isNaN(raw) ? 0 : raw;

    let msg = '';
    if (fullAmount > 0) {
        if (fullAmount < floor)     msg = 'The first payment must be at least ' + fmt(floor) + '.';
        else if (fullAmount > cap)  msg = 'That is more than the total payable of ' + fmt(cap) + '.';
    }
    if (err) {
        err.textContent   = msg;
        err.style.display = msg ? 'block' : 'none';
    }

    // Colour the box itself. `min` is set on the input, but type=number only
    // marks a field invalid — it cannot stop typing, and these buttons are
    // type=button with JS handlers, so native form validation never runs.
    const box = el.parentElement;
    if (box) {
        box.style.borderColor = msg ? '#dc2626' : '#a5d6a7';
    }

    // Keep the action buttons in step with what was just typed.
    if (typeof syncActionButtonsToTcState === 'function') {
        syncActionButtonsToTcState();
    }
    refreshSummary();
}

function fullPayEverything() {
    const el = document.getElementById('full_amount');
    fullAmount = fullTotalPayable();
    if (el) el.value = fullAmount;
    onFullAmountInput();
}

// Blocks submission while the typed amount is out of bounds. Called by the
// gateway and manual submit paths alongside the existing T&C check.
function fullAmountIsValid() {
    if (selectedPlan !== 'full') return true;
    const cap   = fullTotalPayable();
    const floor = fullMinFirst();
    const amt   = fullAmount > 0 ? fullAmount : cap;
    if (cap <= 0) return true;                      // fully covered by discounts
    return amt >= floor && amt <= cap;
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
    // Pay Today is what is actually charged today: the plan's initial LESS any
    // credit note. It printed the bare plan initial (e.g. ₹91,000), ignoring the
    // note, while the Pay Now button showed the correct figure.
    (document.getElementById('s_net')||{}).textContent   = fmt(payableToday());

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
    const discountedTotal = Math.max(0, masterGross - totalDisc);   // Net Investment (Gross − RoI − CN)
    // Amount charged today (down payment less the CREDIT NOTE only). The balance
    // is Net Investment − this, exactly as the backend stores it — so the credit
    // note lands on today and the RoI on the balance, never double-counted.
    const payTodayNow     = payableToday();

    // ── Full Payment panel data ───────────────────────────────────────────
    if (selectedPlan === 'full') {
        const cap   = fullTotalPayable();
        const floor = fullMinFirst();
        const today = payTodayNow;

        const amtEl = document.getElementById('full_amount');
        if (amtEl) {
            amtEl.min = floor;
            amtEl.max = cap;
            // Only seed the box when the member has not typed anything, so a
            // re-render (qty change, code applied) never overwrites their entry.
            if (!fullAmount) amtEl.value = cap > 0 ? cap : '';
        }

        (document.getElementById('full_total')  ||{}).textContent = fmt(cap);
        (document.getElementById('full_today')  ||{}).textContent = fmt(today);
        (document.getElementById('full_balance')||{}).textContent = fmt(Math.max(0, cap - today));
        (document.getElementById('full_gross')  ||{}).textContent = fmt(masterGross);
        (document.getElementById('full_net')    ||{}).textContent = fmt(cap);

        const roiRow = document.getElementById('full_roi_row');
        if (roiDiscount > 0) {
            if (roiRow) roiRow.style.display = '';
            (document.getElementById('full_roi')||{}).textContent = '− ' + fmt(roiDiscount);
        } else if (roiRow) { roiRow.style.display = 'none'; }

        const cnRow = document.getElementById('full_cn_row');
        if (couponDiscount > 0) {
            if (cnRow) cnRow.style.display = '';
            (document.getElementById('full_cn')||{}).textContent = '− ' + fmt(couponDiscount);
        } else if (cnRow) { cnRow.style.display = 'none'; }

        const help = document.getElementById('full_amount_help');
        if (help) {
            let helpMsg = cap <= 0
                ? 'Nothing left to pay.'
                : (floor >= cap
                    ? 'Pay the full ' + fmt(cap) + ' — the total is below the ' + fmt(FULL_MIN_FIRST) + ' minimum, so it must be settled in one payment.'
                    : 'Minimum first payment ' + fmt(floor) + '. Anything you leave unpaid must be cleared within 7 days.');

            // Say the online ceiling up front when this basket is over it,
            // rather than letting the member fill the box with the whole total
            // (which is what the field seeds itself to) and discover at Pay Now
            // that no online payment of that size can be made. Bank Transfer
            // has no such limit, so it is offered in the same breath.
            if (today > RZP_MAX_TXN) {
                helpMsg += ' Online payments are capped at ' + fmt0(RZP_MAX_TXN)
                        +  ' per transaction — enter ' + fmt0(RZP_MAX_TXN)
                        +  ' or less now and pay the remaining balance later from Pay Now.';
            }

            help.textContent = helpMsg;
        }
    }

    // ── EMI plan panel data ───────────────────────────────────────────────
    if (selectedPlan === 'emi') {
        const dp        = payTodayNow;   // down payment actually charged today (less any credit note)
        const adminFee  = emiAdmin();
        const balance   = emiBalance();
        const roi       = emiInterest();
        const totalBal  = emiTotalBal();
        const monthly   = emiMonthly();
        const tds       = emiTds();

        const feeBasis = masterSoldUnits <= 3
            ? `₹3,000 × ${masterSoldUnits} sq. yd`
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
        const balance = Math.max(0, discountedTotal - payTodayNow);   // = Net Investment − amount paid today
        const dueDate = new Date(); dueDate.setDate(dueDate.getDate() + PART_DAYS);
        const dueFmt  = dueDate.toLocaleDateString('en-IN', { day:'2-digit', month:'short', year:'numeric' });
        // TDS = 1% of Net Investment (discountedTotal). Informational only —
        // NOT deducted from the initial, NOT added to the balance. The user
        // pays this separately to the tax authority at the end of the plan.
        const tdsPart = IS_FIRST_TIME_BROKER ? 0 : Math.round(discountedTotal * TDS_RATE);

        // "Pay Today" is the initial less any credit note, not the bare bracket.
        (document.getElementById('part_initial')   ||{}).textContent = fmt(payTodayNow);
        (document.getElementById('part_initial2')  ||{}).textContent = fmt(payTodayNow);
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
        const balance       = Math.max(0, discountedTotal - payTodayNow);   // = Net Investment − amount paid today
        const day45Pay      = balance / 2;
        const day90Pay      = balance / 2;
        const tds90Final    = IS_FIRST_TIME_BROKER ? 0 : Math.round(discountedTotal * TDS_RATE);

        // Day 0 is today's charge (plan initial less any credit note). The static
        // text written at project load ignored the note.
        (document.getElementById('p90_inst1')  ||{}).textContent = fmt(payTodayNow);
        (document.getElementById('p90_initial')||{}).textContent = fmt(payTodayNow);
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

    // PHASE 3b: repaint the generic panel from the plan's terms. It reads the
    // same masterGross / discounts as the blocks above, so both paths compute
    // from identical inputs -- which is what makes the two comparable while the
    // flag is off for most projects. Only one of them is visible.
    if (window.genericRendererEnabled && window.genericRendererEnabled()) {
        try {
            window.renderGenericPlanPanel();
        } catch (e) {
            // Never let a rendering fault block a purchase: fall back to the
            // hand-written panels, which have been computing all along.
            console.error('generic plan panel failed, falling back', e);
            window.PLAN_GENERIC_RENDER = false;
            applyPlanRenderMode(window.SELECTED_PROJECT_ID);
        }
    }

    // Push the DISCOUNTED amount payable today to the form (this is what the
    // gateway charges and the backend records as amount_paid). Balance is then
    // derived server-side from Net Billed − amount_paid, so the total is correct.
    const payToday = payableToday();
    setV('f_amount_paid', payToday);

    // Update gateway Pay Now button amount
    const pgBtn = document.getElementById('pg-amount-display');
    if (pgBtn) pgBtn.textContent = '— ' + fmt(payToday);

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
        doc.text('angcINFRA', M, 28);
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
    // P1-3: payment requires BOTH the T&C acceptance AND an explicit
    // confirmation of which project this purchase is for. Broker registration is
    // project-independent, so its wrap is hidden and the check is not required.
    const pc   = document.getElementById('confirm-project');
    const wrap = document.getElementById('confirm-project-wrap');
    const confirmRequired = wrap ? !wrap.classList.contains('d-none') : false;
    const projectConfirmed = confirmRequired ? (pc ? !!pc.checked : false) : true;

    // A Full Payment names its own first amount, so it can be below the plan's
    // minimum or above the total. Gating the buttons here — rather than only
    // alerting on click — means an out-of-range figure is visibly unusable
    // BEFORE the member goes to their bank. Someone who transfers money and is
    // then refused at submit has a reconciliation problem, not a form error.
    const amountOk = (typeof fullAmountIsValid === 'function') ? fullAmountIsValid() : true;

    const enabled = !!cb.checked && projectConfirmed && amountOk;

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

    const planLabels = { emi: 'Company Instl.', '90day': '90 Days Plan', part: 'Part Payment', full: 'Full Payment' };
    const totalSavings = roiDiscount + couponDiscount;
    const payToday     = payableToday();   // down payment less any applied discount

    (document.getElementById('recap-plan-name')||{}).textContent = planLabels[selectedPlan] || '—';
    (document.getElementById('recap-units')    ||{}).textContent = masterSoldUnits + ' Sq. Yd';
    (document.getElementById('recap-gross')    ||{}).textContent = fmt(masterGross);
    (document.getElementById('recap-pay-today')||{}).textContent = fmt(payToday);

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
    // Unverified members can browse but not purchase — show the verify popup.
    if (!IS_ACTIVATED) {
        showVerifyProfilePopup();
        return;
    }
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

    // Push the discounted amount payable today to amount_paid (matches the recap
    // and the gateway button, both driven by payableToday()).
    setV('f_amount_paid', payableToday());

    // Build the shared T&C heading copy depending on plan. The heading
    // changes per plan (Part / 90-Day / EMI) but the list of terms beneath
    // it is the same canonical list for all modes.
    // Every figure here comes from the same functions as the summary and the
    // Pay Now button, so the terms can never quote a different amount (it used
    // to print the bare plan initial, e.g. ₹91,000, while ₹41,000 was charged).
    const inr      = n => '₹' + Math.round(Math.max(0, n || 0)).toLocaleString('en-IN');
    const payNow   = payableToday();
    const netInv   = Math.max(0, masterGross - roiDiscount - couponDiscount);
    const balLeft  = Math.max(0, netInv - payNow);
    const tdsTotal = IS_FIRST_TIME_BROKER ? 0 : Math.round(netInv * TDS_RATE);
    const planInit = calcNet().net;
    const cnText   = (couponDiscount > 0 && selectedPlan !== 'full')
        ? ` (plan initial ${inr(planInit)} less your ${inr(couponDiscount)} credit note)`
        : (couponDiscount > 0 ? ` (after your ${inr(couponDiscount)} credit note)` : '');
    const tdsText  = tdsTotal > 0
        ? ` TDS of ${inr(tdsTotal)} (1% of your net investment of ${inr(netInv)}) is paid separately by you as a self-assessment — it is not deducted from or added to any payment.`
        : '';
    const scrollTxt = ' Please scroll to the bottom of the terms below to enable acceptance.';
    const tcMap = {
        emi:     `You are paying ${inr(payNow)} today${cnText} as the Company Instl. down payment. The remaining ${inr(emiTotalBal())} (balance + ${Math.round(EMI_RATE_FLAT * 100)}% p.a. interest + admin fee) is paid in ${EMI_TENURE} monthly instalments of about ${inr(emiMonthly())}, starting next month. TDS of ${inr(emiTds())} (1% of the total you pay) is paid separately by you. Default = forfeiture of paid amount.` + scrollTxt,
        '90day': `You are paying ${inr(payNow)} today${cnText} as the 90 Days Plan initial. The balance of ${inr(balLeft)} is due in two parts: ${inr(balLeft / 2)} on Day ${PLAN90_DAYS_45} and ${inr(balLeft / 2)} on Day ${PLAN90_DAYS_90}. Missed instalments attract a penalty.` + tdsText + scrollTxt,
        part:    `You are paying ${inr(payNow)} today${cnText} as the Part Payment initial. The balance of ${inr(balLeft)} must be paid within ${PART_DAYS} days. Non-payment forfeits the initial amount.` + tdsText + scrollTxt,
        full:    `You are paying ${inr(payNow)} today${cnText} towards your Full Payment of ${inr(fullTotalPayable())}.` + (balLeft > 0 ? ` The remaining ${inr(balLeft)} must be cleared within 7 days.` : ' This settles the purchase in full.') + tdsText + scrollTxt,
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
    // Combined credit note + RoI covering today's payment → no online payment.
    const couponCovers = discountCoversToday();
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
// ── Toast ────────────────────────────────────────────────────────────────────
// Errors from a submit belong beside the work, not as a banner at the top of a
// page the member has been thrown back to. alert() is the fallback where Swal
// has not loaded; it is blocking and ugly, but it is never silent.
function showToast(message, tone) {
    const text = String(message || '').replace(/<br\s*\/?>/gi, '\n').replace(/<[^>]+>/g, '');

    if (window.Swal) {
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: tone === 'success' ? 'success' : 'error',
            title: text,
            showConfirmButton: false,
            timer: tone === 'success' ? 3000 : 7000,   // an error needs longer to read
            timerProgressBar: true,
            customClass: { title: 'small' },
        });
        return;
    }
    alert(text);
}

// ── Transaction id ───────────────────────────────────────────────────────────
// The server requires 12–30 characters. The page did not check it at all, so a
// short id was accepted here, POSTed, rejected there, and answered with a
// redirect that reset the whole purchase — losing the units, the plan, the id
// and the receipt for the sake of one character.
//
// Kept deliberately identical to the server rule (transid: min_length[12],
// max_length[30]). The server is still the authority; this only means the
// member is told before they lose anything.
const TRANSID_MIN = 12;
const TRANSID_MAX = 30;

function transidError(value) {
    const v = String(value || '').trim();
    if (v === '')              return 'Please enter the transaction / reference ID.';
    if (v.length < TRANSID_MIN) return 'The transaction ID must be at least ' + TRANSID_MIN
                                     + ' characters — you have entered ' + v.length + '.';
    if (v.length > TRANSID_MAX) return 'The transaction ID must be at most ' + TRANSID_MAX + ' characters.';
    return '';
}

// Live feedback as they type. Silent while the field is still too short AND
// untouched-looking (empty), so it does not scold someone mid-entry.
function validateTransid(mode) {
    const inp = document.getElementById('inp_transid_' + mode);
    const err = document.getElementById('err_transid_' + mode);
    if (!inp || !err) return true;

    const v   = inp.value.trim();
    const msg = v === '' ? '' : transidError(v);

    err.textContent = msg;
    err.classList.toggle('is-shown', msg !== '');
    const field = inp.closest('.mp-field');
    if (field) field.classList.toggle('has-error', msg !== '');

    return msg === '';
}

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
    // Length as well as presence, matching the server's rule. Checking only
    // that it was non-empty is what let a short id through to a rejection that
    // reset the whole page.
    const transidMsg = transidEl ? transidError(transidEl.value) : 'Please enter the ' + cfg.transidLabel + '.';
    if (transidMsg !== '') {
        showToast(transidMsg, 'error');
        validateTransid(mode);
        if (transidEl) { transidEl.focus(); transidEl.scrollIntoView({ behavior: 'smooth', block: 'center' }); }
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
    // The server re-validates the note by CODE and counts the use; without the
    // code a note combined with a bank / UPI payment was never marked used.
    setV('f_coupon_code',   couponDiscount > 0 ? (document.getElementById('inp_coupon_code')?.value || '').trim().toUpperCase() : '');

    // Same amount bound as the gateway path — enforced here too, or a member
    // paying by bank transfer could submit any figure they liked.
    if (!fullAmountIsValid()) {
        alert('Please enter an amount between ' + fmt(fullMinFirst()) + ' and ' + fmt(fullTotalPayable()) + '.');
        return;
    }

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

    postManualPayment(form, overlay);
}

// Submit the purchase without leaving the page.
//
// This used to be form.submit(), and every server-side refusal came back as a
// redirect to a FRESH purchase page: project, quantity, plan, transaction id
// and the attached receipt all gone, with the reason shown as a banner at the
// top of step one. The receipt was the worst of it — withInput() cannot carry
// a file, so the member had to go and find it again over a rule they could not
// have seen.
//
// Posting the same form over fetch keeps every one of those fields exactly
// where the member left them. The server is unchanged and still decides
// everything; only a success navigates. The form's own action, method and
// enctype are reused, so the request on the wire is the one it always was.
async function postManualPayment(form, overlay) {
    const hideOverlay = () => {
        if (overlay) { overlay.classList.remove('show'); overlay.classList.add('d-none'); }
    };
    // Let them correct whatever was wrong and submit again.
    const release = () => { form.dataset.submitted = ''; hideOverlay(); };

    let result;
    try {
        const r = await fetch(form.action, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
            body: new FormData(form),
        });
        result = await readJsonResponse(r);
    } catch (e) {
        release();
        await refreshCsrfFromServer();
        showToast('Network error — your payment was not submitted. Please check your connection and try again.', 'error');
        return;
    }

    if (result && result.success && result.redirect) {
        // Genuine success: the acknowledgement page renders the flash message.
        window.location.href = result.redirect;
        return;
    }

    release();
    showToast((result && result.message) || 'Could not submit your payment. Please try again.', 'error');
}

// Hide Card 3 and let the user pick a different plan
function backToPlans() {
    document.getElementById('payment-mode-col').style.display = 'none';
    document.getElementById('payment-panel-col').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

// ── Submit when Credit Note covers the full payable (no online payment needed) ──
function submitCouponPayment() {
    const code = document.getElementById('inp_coupon_code').value.trim().toUpperCase();
    if (!code) { showToast('Credit Note code missing. Please re-apply your code.', 'error'); return; }

    // The code travels in the `transid` field, so it meets the SAME 12–30
    // character rule the server applies to a bank or UPI reference. Without
    // this check a short code was refused server-side and answered with a
    // redirect that reset the purchase — for a code the member had just been
    // told was valid when they applied it.
    const codeMsg = transidError(code);
    if (codeMsg !== '') {
        showToast('This Credit Note code cannot be used to complete a purchase on its own: '
                  + codeMsg.replace('transaction / reference ID', 'code').replace('transaction ID', 'code')
                  + ' Please contact support.', 'error');
        return;
    }

    // Mark the form as a coupon-only transaction
    setV('f_is_coupon',      '1');
    setV('f_coupon_amount',   couponDiscount.toFixed(2));
    setV('f_coupon_code',     code);
    setV('f_payment_method', 'CouponCode');
    setV('f_notes',          'Full payment via Credit Note: ' + code);
    setV('f_transid',         code);

    // Net payable = 0
    setV('f_amount_paid', 0);

    const form = document.getElementById('paymentForm');
    if (form.dataset.submitted === 'true') return;
    form.dataset.submitted = 'true';

    const overlay = document.getElementById('payment-processing-overlay');
    document.getElementById('overlay-title').textContent    = 'Confirming Your Purchase';
    document.getElementById('overlay-subtitle').textContent = 'Please do not close or refresh this page…';
    overlay.classList.remove('d-none');
    overlay.classList.add('show');

    // Same AJAX submit as the bank/UPI path — a refusal here used to reset the
    // page too, losing the applied Credit Note along with everything else.
    postManualPayment(form, overlay);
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

// Re-entry flag for the gateway path. The Pay button was never disabled while
// the initiate request was in flight, so a second click fired a second POST —
// one of the ways a single purchase ended up as two payment rows.
//
// This only saves a pointless round-trip. The real guard is the server-side
// request_token, UNIQUE in the database, which also covers the cases no client
// flag can reach: a refresh-resubmit, a back-button re-POST, or two tabs.
let gatewayInFlight = false;

// Fresh idempotency key. randomUUID needs a secure context, and getRandomValues
// is absent on very old browsers — falling back to a weaker source is correct
// here: the token only has to be unique per attempt, never unguessable, and the
// server rejects a collision outright rather than merging two purchases.
function newRequestToken() {
    if (window.crypto && window.crypto.randomUUID) {
        return window.crypto.randomUUID().replace(/-/g, '');
    }
    if (window.crypto && window.crypto.getRandomValues) {
        const b = new Uint8Array(16);
        window.crypto.getRandomValues(b);
        return Array.from(b, x => x.toString(16).padStart(2, '0')).join('');
    }
    return 'f' + Date.now().toString(16) + Math.random().toString(16).slice(2, 14);
}

async function initiateGatewayPayment() {
    if (gatewayInFlight) return;

    gatewayInFlight = true;
    const payBtn = document.getElementById('btn-pay-gateway');
    if (payBtn) payBtn.disabled = true;

    // finally{} rather than releasing at each return: this body has seven exit
    // points, and one missed path would leave the button dead for the session.
    try {
        await initiateGatewayPaymentBody();
    } finally {
        gatewayInFlight = false;
        if (payBtn) payBtn.disabled = false;
    }
}

async function initiateGatewayPaymentBody() {
    // Validate the shared T&C checkbox (one checkbox for all modes)
    const termsEl = document.getElementById('terms-check');
    if (!termsEl || !termsEl.checked) {
        alert('Please accept the Terms & Conditions before proceeding.');
        return;
    }

    // Full Payment names its own amount, so it can be out of bounds at submit
    // in a way the fixed-initial plans cannot.
    if (!fullAmountIsValid()) {
        alert('Please enter an amount between ' + fmt(fullMinFirst()) + ' and ' + fmt(fullTotalPayable()) + '.');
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
        netAmount = payableToday();   // plan initial less any credit note — what is really charged today
    }

    // ── Per-transaction ceiling, checked BEFORE we commit the member ──────
    // Razorpay refuses a single order above the account's cap. Left to the
    // gateway, that arrived as a raw rejection at the end of the flow; here it
    // is one sentence and, on Full Payment, a button that fixes it — because
    // Full Payment is the only plan whose "pay today" the member controls, so
    // it is the only one that can be lowered rather than re-routed to the bank.
    if (Math.round(netAmount) > RZP_MAX_TXN) {
        overlay.classList.remove('show'); overlay.classList.add('d-none');

        const canLower = (paymentType !== 'registration') && (selectedPlan === 'full');
        const body = 'Online payments are limited to <strong>' + fmt0(RZP_MAX_TXN) + '</strong> per transaction '
                   + 'by our payment gateway, and this payment is ' + fmt0(netAmount) + '.'
                   + (canLower
                        ? '<br><br>Pay ' + fmt0(RZP_MAX_TXN) + ' or less now and clear the balance later from <strong>Pay Now</strong>.'
                        : '<br><br>Please contact our support team to arrange this payment.');

        if (window.Swal) {
            Swal.fire({
                icon:  'info',
                title: 'Amount too large for online payment',
                html:  body,
                showCancelButton:  canLower,
                confirmButtonText: canLower ? 'Pay ' + fmt0(RZP_MAX_TXN) + ' now' : 'OK',
                cancelButtonText:  'Cancel',
            }).then(res => {
                if (canLower && res.isConfirmed) {
                    // Lower the figure AND carry on, because that is what the
                    // button says. Leaving the member to press Pay Now a second
                    // time reads like the click did nothing.
                    const el = document.getElementById('full_amount');
                    if (el) { el.value = RZP_MAX_TXN; }
                    fullAmount = RZP_MAX_TXN;
                    onFullAmountInput();
                    // initiateGatewayPayment() has already released its in-flight
                    // guard by now (finally{} ran when this body returned), so the
                    // re-entry is clean.
                    initiateGatewayPayment();
                }
            });
        } else {
            alert(body.replace(/<[^>]+>/g, ''));
        }
        return;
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
    // P1-1 (gateway path): send the SELECTED project, not a hardcoded 1
    // (registration stays 1 until P1-5). PLOT-2: carry the chosen plot.
    fd.append('project_id',        (paymentType === 'registration') ? '0' : (window.SELECTED_PROJECT_ID ? String(window.SELECTED_PROJECT_ID) : ''));
    fd.append('plot_id',           document.getElementById('f_plot_id')?.value || '');
    fd.append('plot_no',           document.getElementById('f_plot_no')?.value || '');
    fd.append('is_registration',   paymentType === 'registration' ? '1' : '0');
    fd.append('roi_code',          document.getElementById('f_roi_code').value);
    fd.append('roi_discount',      document.getElementById('f_roi_discount').value);
    fd.append('coupon_amount',     document.getElementById('f_coupon_amount').value);
    // Send the coupon CODE too — the server ignores coupon_amount and
    // re-validates the code authoritatively (gates + discount) at submit.
    fd.append('coupon_code',       (document.getElementById('inp_coupon_code')?.value || '').trim().toUpperCase());
    fd.append('brokerorinvestor',  USER_TYPE);
    fd.append('upgradeToInvestor', document.getElementById('f_upgradeToInvestor').value);
    fd.append('apinv',             document.getElementById('f_apinv').value);
    // Forward the human-readable notes (broker registration carries discount info
    // here; unit purchases get a plan-default note that the server overwrites
    // anyway, but sending it is harmless).
    fd.append('notes',             document.getElementById('f_notes').value);
    // One-time idempotency key — the server refuses a second payment row
    // carrying a token it has already recorded. Rotated after the response
    // below, so a genuine retry after an abandoned checkout still works.
    fd.append('request_token',     document.getElementById('f_request_token').value);
    if (csrf) fd.append(csrf.name, csrf.value);

    let result;
    try {
        const r = await fetch('<?= site_url('payments/initiate-gateway') ?>', {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
            body: fd
        });
        // Reads the reply, refreshes the CSRF token from it, and turns an
        // expired-token 403 into a retryable message instead of a bogus
        // "check your connection".
        result = await readJsonResponse(r);
    } catch (e) {
        overlay.classList.remove('show'); overlay.classList.add('d-none');
        // A genuine transport failure. The token may or may not have been
        // spent, so refresh it before inviting a retry.
        await refreshCsrfFromServer();
        alert('Network error. Please check your connection and try again.');
        return;
    }

    // Rotate the idempotency key now that this attempt has been answered.
    // Concurrent clicks all read the OLD token before any response lands, so
    // the server collapses them to one row; a later, deliberate retry carries
    // a fresh token and is correctly treated as a new attempt.
    //
    // Skipped on a 'duplicate' verdict — that response means the token was
    // already consumed by the request that won, and rotating here would let
    // the very next click open a second parallel purchase.
    if (!(result && result.result === 'duplicate')) {
        const tokEl = document.getElementById('f_request_token');
        if (tokEl) tokEl.value = newRequestToken();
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
                gsConfirm({
                    title:   'Refresh the page?',
                    message: result.message,
                    tone: 'primary', okLabel: 'Refresh page'
                }).then(function (ok) { if (ok) { window.location.reload(); } });
            }
            return;
        }

        const msg = (result && result.message) ? result.message : 'Could not initiate payment. Please try again.';

        // The message is the whole of it. There used to be a `debug` footnote
        // here carrying the gateway's raw reply — http code, error code, the
        // JSON body, and on one path the first characters of the API key — and
        // it was rendered to every member, not just to a developer. The server
        // no longer sends any of that (it goes to razorpay-debug.log instead),
        // and nothing here would render it if it did.
        if (window.Swal) {
            Swal.fire({
                icon:  'error',
                title: 'Payment Error',
                text:  msg,
            });
        } else {
            alert('Error: ' + msg);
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

    // Tracks whether the user actually completed a payment attempt in this
    // modal session. Set true inside the Razorpay `handler` callback. The
    // `ondismiss` handler reads it to decide whether to mark the pending
    // row abandoned (dismissed WITHOUT paying) or leave it for the
    // verification flow (dismissed AFTER paying).
    let paymentAttempted = false;

    const options = {
        key:        result.key_id,
        amount:     result.amount,        // already in paise from server
        currency:   result.currency || 'INR',
        order_id:   result.order_id,
        name:       result.name        || 'Nivara Grand',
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
            // Mark that a payment attempt actually completed, so the
            // ondismiss handler below does NOT mark the row abandoned.
            paymentAttempted = true;
            verifyRazorpayPayment(rzpResp);
        },

        // If the user closes the modal, hide our overlay so they can retry.
        // If they closed it WITHOUT paying (handler never fired), tell the
        // server to mark this gateway-pending row as Abandoned so it doesn't
        // linger as a live "Pending" payment forever.
        modal: {
            ondismiss: function () {
                overlay.classList.remove('show');
                overlay.classList.add('d-none');

                if (!paymentAttempted) {
                    // Mark the pending row abandoned.
                    //
                    // NOT fire-and-forget any more. CodeIgniter rotates the CSRF
                    // token on every POST it accepts, so this request invalidates
                    // the hash still sitting in the form. Throwing the response
                    // away left the page holding a dead token, and the member's
                    // very next action — pressing Pay Now again, or submitting the
                    // Bank Transfer form — failed with "The action you requested is
                    // not allowed". Closing the Razorpay window without paying is
                    // completely ordinary, so that was a dead end reached by simply
                    // changing one's mind.
                    const csrfEl = document.querySelector('input[name^="csrf_"]');
                    const afd = new FormData();
                    afd.append('order_id', result.order_id || '');
                    afd.append('sale_id',  result.sale_id  || '');
                    if (csrfEl) afd.append(csrfEl.name, csrfEl.value);
                    fetch('<?= site_url('payments/gateway-abandon') ?>', {
                        method: 'POST',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        credentials: 'same-origin',
                        body: afd,
                        keepalive: true,   // allow the request to finish even if page unloads
                    })
                    .then(r => r.json().catch(() => null))
                    .then(j => { refreshCsrf(j); })
                    // The token is stale either way once the POST has been made, so
                    // a failure here still has to be repaired — from the server, so
                    // the page is left usable rather than silently broken.
                    .catch(() => { refreshCsrfFromServer(); });
                }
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
    // RoI codes are project-specific — the server rejects a code that does not
    // belong to the project being purchased, so it has to know which one.
    fd.append('project_id', (window.SELECTED_PROJECT_ID
        || (document.getElementById('f_project_id') || {}).value
        || ''));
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
        const planName = { part: 'Part Payment', '90day': '90-Day Plan', emi: 'Company Instl.', full: 'Full Payment' }[selectedPlan] || selectedPlan;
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

// Ask the server for a currently-valid token.
//
// Recovery path for a POST whose reply we never saw: the token is spent either
// way, so without this the page keeps a dead one and every later submit dies
// with "The action you requested is not allowed".
async function refreshCsrfFromServer() {
    try {
        const r = await fetch('<?= site_url('payments/csrf-token') ?>', {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
            cache: 'no-store',
        });
        refreshCsrf(await r.json());
        return true;
    } catch { return false; }
}

// Read a JSON reply without turning a 403 into "network error".
//
// A rejected CSRF token is answered with a 403 whose body is not JSON, so
// `await r.json()` threw and landed in the network-error branch — telling the
// member to check their connection when the connection was fine and the real
// fix was a token refresh they could not perform. This distinguishes the two,
// and repairs the token so the retry it suggests actually works.
async function readJsonResponse(r) {
    let body = null;
    try { body = await r.json(); } catch { /* not JSON — handled below */ }

    if (body) { refreshCsrf(body); return body; }

    if (r.status === 403 || r.status === 419) {
        await refreshCsrfFromServer();
        return {
            success: false,
            result:  'csrf_expired',
            message: 'Your session security token had expired. It has been refreshed — please press Pay Now again.',
        };
    }

    await refreshCsrfFromServer();
    return {
        success: false,
        message: 'We could not read the response from the server. Please try again.',
    };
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

<!-- ── MAP step 2: buyer plot picker ───────────────────────────────────────── -->
<style>
  .pm-body { display: flex; align-items: stretch; min-height: 420px; }
  .pm-mapwrap { position: relative; flex: 1 1 auto; background: #fbfcfe; min-width: 0; }
  .pm-stage { width: 100%; height: min(72vh, 700px); display: block; cursor: grab; touch-action: none; }
  .pm-stage.grabbing { cursor: grabbing; }
  .pm-toolbar { position: absolute; top: 12px; left: 12px; display: flex; gap: 6px; z-index: 3; align-items: center; }
  .pm-toolbar .btn.active { background: #1e3a8a; color: #fff; }
  .pm-hint { background: rgba(255,255,255,.92); border-radius: 7px; padding: 5px 9px;
             font-size: .72rem; color: #64748b; white-space: nowrap; }
  .pm-legend { position: absolute; left: 12px; bottom: 10px; display: flex; gap: 13px; flex-wrap: wrap;
               background: rgba(255,255,255,.92); border-radius: 8px; padding: 6px 10px;
               font-size: .74rem; color: #64748b; z-index: 3; }
  .pm-legend .sw { display: inline-block; width: 12px; height: 12px; border-radius: 3px; vertical-align: -2px; margin-right: 5px; }
  .pm-plot-label { pointer-events: none; text-anchor: middle; dominant-baseline: central;
                   font-family: 'DM Mono', ui-monospace, monospace; fill: #475569; }
  .pm-plot-label.on-sold, .pm-plot-label.on-sel { fill: #fff; }
  .pm-plot-label.on-locked { fill: #b6bfcc; }
  #pm_labels.hidden { display: none; }

  /* details of the chosen plot — a real panel, not a footnote */
  .pm-panel { flex: 0 0 330px; border-left: 1px solid #eef1f6; background: #fff;
              display: flex; flex-direction: column; overflow-y: auto; }
  .pm-empty { margin: auto; text-align: center; color: #94a3b8; padding: 30px 26px; }
  .pm-empty i { font-size: 1.7rem; opacity: .5; display: block; margin-bottom: 12px; }
  .pm-empty p { font-size: .86rem; line-height: 1.6; margin: 0; }
  .pm-detail { padding: 22px 24px; display: flex; flex-direction: column; height: 100%; }
  .pm-plotno { font-size: 1.6rem; font-weight: 800; color: #0f172a; letter-spacing: -.02em; line-height: 1.1; }
  .pm-kind { font-size: .78rem; color: #94a3b8; text-transform: uppercase; letter-spacing: .07em; margin-top: 2px; }
  .pm-price { background: #f0f4ff; border: 1px solid #dbe3fe; border-radius: 12px; padding: 14px 16px; margin: 16px 0 14px; }
  .pm-price-amt { font-size: 1.5rem; font-weight: 800; color: #1e3a8a; line-height: 1.15; }
  .pm-price-sub { font-size: .76rem; color: #64748b; margin-top: 3px; }
  .pm-area { font-size: .86rem; }
  .pm-area > div { display: flex; justify-content: space-between; padding: 7px 0; border-bottom: 1px dashed #e8edf5; }
  .pm-area span { color: #64748b; }
  .pm-area strong { color: #0f172a; font-weight: 600; }
  .pm-sides { margin-top: 16px; }
  .pm-sides-h { font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .08em;
                color: #94a3b8; margin-bottom: 7px; }
  .pm-sides dl { margin: 0; }
  .pm-sides dl > div { display: flex; justify-content: space-between; gap: 12px; padding: 7px 0;
                       border-bottom: 1px dashed #e8edf5; font-size: .84rem; }
  .pm-sides dt { color: #64748b; font-weight: 500; margin: 0; }
  .pm-sides dd { margin: 0; color: #0f172a; text-align: right; font-weight: 600; }
  .pm-use { margin-top: auto; border-radius: 10px; font-weight: 700; padding: 12px; font-size: .95rem; }

  @media (max-width: 991.98px) {
    .pm-body { flex-direction: column; }
    .pm-panel { flex: 1 1 auto; width: 100%; border-left: none; border-top: 1px solid #eef1f6; }
    .pm-stage { height: 46vh; }
    .pm-detail { height: auto; }
    .pm-use { margin-top: 16px; }
  }
</style>

<div class="modal fade" id="plotMapModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content" style="border:none;border-radius:14px;overflow:hidden;">
      <div class="modal-header" style="border-bottom:1px solid #eef1f6;">
        <h5 class="modal-title" style="font-size:1rem;font-weight:700;">
          <i class="fas fa-map-location-dot me-2"></i>Choose your plot
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body p-0 pm-body">
        <div class="pm-mapwrap">
          <div id="pm_loading" style="padding:60px;text-align:center;color:#64748b;font-size:.88rem;">
            Loading the layout plan…
          </div>
          <svg id="pm_stage" class="pm-stage" style="display:none;">
            <g id="pm_vp">
              <image id="pm_base" style="opacity:.5"/>
              <g id="pm_plots"></g>
              <g id="pm_labels"></g>
            </g>
          </svg>
          <div id="pm_toolbar" class="pm-toolbar" style="display:none;">
            <button type="button" class="btn btn-sm btn-light shadow-sm" id="pm_zin" title="Zoom in"><i class="fas fa-plus"></i></button>
            <button type="button" class="btn btn-sm btn-light shadow-sm" id="pm_zout" title="Zoom out"><i class="fas fa-minus"></i></button>
            <button type="button" class="btn btn-sm btn-light shadow-sm" id="pm_fit">Fit</button>
            <button type="button" class="btn btn-sm btn-light shadow-sm" id="pm_labeltoggle" title="Show / hide plot numbers"><i class="fas fa-hashtag"></i></button>
            <span id="pm_labelhint" class="pm-hint" style="display:none;">Zoom in for plot numbers</span>
          </div>
          <div class="pm-legend">
            <span><i class="sw" style="background:#b6bfcc"></i>Available</span>
            <span><i class="sw" style="background:#1f9d55"></i>Selected</span>
            <span><i class="sw" style="background:#e0453e"></i>Sold</span>
            <span><i class="sw" style="background:#eef1f6;border:1px dashed #c7cedb"></i>Not released</span>
          </div>
        </div>

        <aside class="pm-panel">
          <div id="pm_empty" class="pm-empty">
            <i class="fas fa-hand-pointer"></i>
            <p>Tap any <strong>grey</strong> plot on the plan to see its size, price and surroundings.</p>
          </div>

          <div id="pm_detail" class="pm-detail" style="display:none;">
            <div class="pm-plotno">Plot <span id="pm_no">—</span></div>
            <div class="pm-kind" id="pm_kind">Residential plot</div>

            <div class="pm-price">
              <div class="pm-price-amt" id="pm_total">—</div>
              <div class="pm-price-sub" id="pm_calc"></div>
            </div>

            <div class="pm-area">
              <div><span>Plot area</span><strong id="pm_area">—</strong></div>
              <div id="pm_billrow"><span>Billed as</span><strong id="pm_billed">—</strong></div>
            </div>

            <div class="pm-sides">
              <div class="pm-sides-h">Surroundings</div>
              <dl id="pm_sidelist"></dl>
            </div>

            <button type="button" class="btn btn-primary w-100 pm-use" id="pm_confirm" disabled>Use this plot</button>
          </div>
        </aside>
      </div>
    </div>
  </div>
</div>


<script>
/* ── MAP step 2 · buyer plot picker ────────────────────────────────────────
   Renders the traced layout plan. Only plots the server reports as `sellable`
   (released in an open phase, area confirmed, still available) can be picked;
   sold and withheld plots are drawn for context but ignore clicks. The choice
   is pushed back through the existing size/plot dropdowns so pricing, the
   review gate and the hidden form fields all behave exactly as before — and
   the server re-checks sellability again when the plot is held. */
(function () {
    "use strict";
    var VB = null, view = null, picked = null;
    var stage, vp, plotsG, labelsG, modalEl, modal;
    var labelsForced = null;          // null = automatic, true/false = user choice

    function el(id) { return document.getElementById(id); }

    function fillColour(p) {
        if (!p.sellable) {
            return p.status === 'sold' ? '#e0453e'
                 : (p.status === 'held' || p.status === 'booked') ? '#f0b429'
                 : '#eef1f6';                       // not released
        }
        return '#b6bfcc';                           // available to buy
    }

    function draw(m) {
        VB = m.view.slice();
        view = m.view.slice();
        stage.setAttribute('viewBox', view.join(' '));
        var base = el('pm_base');
        base.setAttribute('href', m.basemap);
        base.setAttribute('x', VB[0]); base.setAttribute('y', VB[1]);
        base.setAttribute('width', VB[2]); base.setAttribute('height', VB[3]);

        plotsG.innerHTML = m.plots.map(function (p) {
            return '<polygon data-id="' + p.id + '" data-no="' + p.no + '" data-size="' + p.size +
                   '" data-facing="' + (p.facing || '') + '" data-corner="' + (p.corner ? '1' : '0') +
                   '" data-sides="' + encodeURIComponent(JSON.stringify(p.sides || {})) +
                   '" data-sellable="' + (p.sellable ? '1' : '0') + '" points="' + p.poly +
                   '" fill="' + fillColour(p) + '" stroke="#fff" stroke-width=".6" ' +
                   'vector-effect="non-scaling-stroke" style="cursor:' + (p.sellable ? 'pointer' : 'not-allowed') + '">' +
                   '<title>' + p.no + ' · ' + p.size + ' sq.yd · ' +
                   (p.sellable ? 'Available' : (p.status === 'available' ? 'Not released' : p.status)) + '</title></polygon>';
        }).join('');

        // Plot numbers, sized to fit each plot so they stay readable as you zoom.
        labelsG.innerHTML = m.plots.map(function (p) {
            if (p.lx === null || p.lx === undefined) { return ''; }
            var pts = p.poly.split(' ').map(function (q) { return q.split(',').map(Number); });
            var xs = pts.map(function (q) { return q[0]; }), ys = pts.map(function (q) { return q[1]; });
            var w = Math.max.apply(null, xs) - Math.min.apply(null, xs);
            var h = Math.max.apply(null, ys) - Math.min.apply(null, ys);
            var len = String(p.no).length;
            // fit within the plot box, both across and down
            var fs = Math.min(h * 0.42, w / (0.63 * len));
            fs = Math.max(3.2, Math.min(13, fs));
            var cls = !p.sellable
                ? (p.status === 'sold' ? 'on-sold' : (p.status === 'available' ? 'on-locked' : 'on-sold'))
                : '';
            return '<text class="pm-plot-label ' + cls + '" data-for="' + p.id + '" x="' + p.lx +
                   '" y="' + p.ly + '" font-size="' + fs.toFixed(1) + '">' + p.no + '</text>';
        }).join('');
        syncLabels();
    }

    /* Numbers become mush when the whole estate is on screen, so they appear once
       they would actually RENDER big enough to read — measured in real pixels,
       not an arbitrary zoom number. The # button overrides either way, and a
       hint tells the buyer why they are not showing yet. */
    function syncLabels() {
        if (!VB || !labelsG || !stage) { return; }
        var pxPerUnit = (stage.clientWidth || 800) / view[2];
        var typicalPx = pxPerUnit * 9;               // a 9-unit label is typical
        var readable  = typicalPx >= 6.5;
        var show = (labelsForced === null) ? readable : labelsForced;
        labelsG.classList.toggle('hidden', !show);

        var hint = el('pm_labelhint');
        if (hint) { hint.style.display = (!show && labelsForced === null) ? 'block' : 'none'; }
        var btn = el('pm_labeltoggle');
        if (btn) { btn.classList.toggle('active', show); }
    }

    function apply() { stage.setAttribute('viewBox', view.join(' ')); syncLabels(); }
    function zoom(f) {
        var cx = view[0] + view[2] / 2, cy = view[1] + view[3] / 2;
        var nw = Math.min(VB[2], Math.max(VB[2] / 60, view[2] * f));
        var nh = nw * (VB[3] / VB[2]);
        view[0] = cx - nw / 2; view[1] = cy - nh / 2; view[2] = nw; view[3] = nh;
        apply();
    }

    function boot() {
        stage = el('pm_stage'); vp = el('pm_vp'); plotsG = el('pm_plots'); labelsG = el('pm_labels');
        modalEl = el('plotMapModal');
        var openButton = el('openPlotMapBtn');
        if (!stage || !modalEl || !openButton || !plotsG || !labelsG) { return; }

        openButton.addEventListener('click', function () {
            if (!window.PLOT_MAP) { return; }
            modal = modal || new bootstrap.Modal(modalEl);
            picked = null;
            el('pm_empty').style.display  = '';
            el('pm_detail').style.display = 'none';
            el('pm_confirm').disabled = true;
            modal.show();
            // draw after the modal has size, so the SVG lays out correctly
            setTimeout(function () {
                el('pm_loading').style.display = 'none';
                stage.style.display = 'block';
                el('pm_toolbar').style.display = 'flex';
                draw(window.PLOT_MAP);
            }, 120);
        });

        plotsG.addEventListener('click', function (e) {
            if (stage.__movedPx && stage.__movedPx() > 6) { return; }   // that was a pan
            var t = e.target.closest('polygon');
            if (!t || t.dataset.sellable !== '1') { return; }
            selectPlot(t);
        });

        function selectPlot(t) {
            if (picked) {
                picked.setAttribute('fill', '#b6bfcc');
                var pl = labelsG.querySelector('[data-for="' + picked.dataset.id + '"]');
                if (pl) { pl.classList.remove('on-sel'); }
            }
            picked = t;
            t.setAttribute('fill', '#1f9d55');
            var lbl = labelsG.querySelector('[data-for="' + t.dataset.id + '"]');
            if (lbl) { lbl.classList.add('on-sel'); }

            var area  = parseFloat(t.dataset.size);
            var units = Math.round(area);
            var rate  = window.PLOT_EFFECTIVE || 0;
            var total = units * rate;
            var frac  = Math.abs(area - units) > 0.004;

            el('pm_no').textContent   = t.dataset.no;
            el('pm_kind').textContent = t.dataset.kind === 'shop' ? 'Shop unit' : 'Residential plot';
            el('pm_total').textContent = '₹' + total.toLocaleString('en-IN');
            el('pm_calc').textContent  = units.toLocaleString('en-IN') + ' sq.yd × ₹' + rate.toLocaleString('en-IN') + ' per sq.yd';
            el('pm_area').textContent  = area.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' sq.yd';
            el('pm_billed').textContent = units.toLocaleString('en-IN') + ' sq.yd';
            // Only worth a row of its own when the two actually differ.
            el('pm_billrow').style.display = frac ? 'flex' : 'none';

            var sides = {};
            try { sides = JSON.parse(decodeURIComponent(t.dataset.sides || '%7B%7D')); } catch (err) { sides = {}; }
            var names = { front: 'Front', rear: 'Rear', left: 'Left', right: 'Right' };
            var rows = '';
            if (t.dataset.facing) { rows += '<div><dt>Facing</dt><dd>' + t.dataset.facing + '</dd></div>'; }
            if (t.dataset.corner === '1') { rows += '<div><dt>Position</dt><dd>Corner plot</dd></div>'; }
            Object.keys(names).forEach(function (k) {
                if (sides[k]) { rows += '<div><dt>' + names[k] + '</dt><dd>' + sides[k] + '</dd></div>'; }
            });
            el('pm_sidelist').innerHTML = rows || '<div><dt>Not recorded yet</dt><dd>—</dd></div>';

            el('pm_empty').style.display  = 'none';
            el('pm_detail').style.display = 'flex';
            el('pm_confirm').disabled = false;
        }

        // Hand the chosen plot to the purchase form. Routed through the existing
        // size/plot dropdowns so pricing, the review gate and the hidden fields
        // behave exactly as they do for a dropdown selection.
        el('pm_confirm').addEventListener('click', function () {
            if (!picked) { return; }
            var size = billableUnits(picked.dataset.size);
            var sizeSel = el('plot_size_sel');
            if (sizeSel && sizeSel.value !== String(size)) {
                sizeSel.value = String(size);
            }
            window.__mapPickPlotId = picked.dataset.id;
            onPlotSizeChange();
            if (modal) { modal.hide(); }
        });

        // "Prefer a list?" — reveal the dropdown fallback alongside the map.
        var showList = el('showListPicker');
        if (showList) {
            showList.addEventListener('click', function () {
                var lw = el('plotListPicker');
                if (!lw) { return; }
                var hidden = lw.classList.contains('d-none');
                lw.classList.toggle('d-none', !hidden);
                showList.textContent = hidden ? 'Hide the size list'
                                              : 'Prefer a list? Choose by size instead';
            });
        }

        // "Change" on the summary card reopens the map.
        var clearPick = el('clearPlotPick');
        if (clearPick) {
            clearPick.addEventListener('click', function () { el('openPlotMapBtn').click(); });
        }

        el('pm_labeltoggle').onclick = function () {
            var zoom = VB[2] / view[2];
            var showing = labelsForced === true || (labelsForced === null && zoom >= 1.5);
            labelsForced = !showing;
            syncLabels();
        };
        el('pm_zin').onclick  = function () { zoom(1 / 1.4); };
        el('pm_zout').onclick = function () { zoom(1.4); };
        el('pm_fit').onclick  = function () { view = VB.slice(); apply(); };

        stage.addEventListener('wheel', function (e) {
            e.preventDefault();
            var r = stage.getBoundingClientRect();
            var mx = view[0] + (e.clientX - r.left) / r.width * view[2];
            var my = view[1] + (e.clientY - r.top) / r.height * view[3];
            var f  = e.deltaY > 0 ? 1.18 : 1 / 1.18;
            var nw = Math.min(VB[2], Math.max(VB[2] / 60, view[2] * f));
            var nh = nw * (VB[3] / VB[2]);
            view[0] = mx - (mx - view[0]) * (nw / view[2]);
            view[1] = my - (my - view[1]) * (nh / view[3]);
            view[2] = nw; view[3] = nh;
            apply();
        }, { passive: false });

        // Pan. NOTE: pointer capture is taken only once the pointer has actually
        // MOVED. Capturing on pointerdown re-targets the following `click` to the
        // <svg> itself, so it never reaches the polygons and no plot can be
        // selected — verified in-browser. Capturing lazily keeps a plain click
        // landing on the plot while still giving a smooth drag.
        var drag = false, last = null, moved = 0, captured = false;
        var DRAG_SLOP = 4;                     // px of movement before it is a drag

        stage.addEventListener('pointerdown', function (e) {
            drag = true; moved = 0; captured = false;
            last = { x: e.clientX, y: e.clientY };
        });
        stage.addEventListener('pointermove', function (e) {
            if (!drag) { return; }
            moved += Math.abs(e.clientX - last.x) + Math.abs(e.clientY - last.y);
            if (!captured) {
                if (moved < DRAG_SLOP) { last = { x: e.clientX, y: e.clientY }; return; }
                try { stage.setPointerCapture(e.pointerId); } catch (err) { /* not fatal */ }
                captured = true;
                stage.style.cursor = 'grabbing';
            }
            var r = stage.getBoundingClientRect();
            view[0] -= (e.clientX - last.x) / r.width  * view[2];
            view[1] -= (e.clientY - last.y) / r.height * view[3];
            last = { x: e.clientX, y: e.clientY };
            apply();
        });
        ['pointerup', 'pointercancel'].forEach(function (ev) {
            stage.addEventListener(ev, function (e) {
                if (captured) {
                    try { stage.releasePointerCapture(e.pointerId); } catch (err) { /* ignore */ }
                }
                drag = false; captured = false; stage.style.cursor = 'grab';
            });
        });
        // Expose how far the pointer travelled so the click handler can ignore drags.
        stage.__movedPx = function () { return moved; };
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else { boot(); }
})();
</script>

</body>
</html>
