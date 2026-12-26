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
            background: #2563eb;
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
            background: #dbeafe;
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
            color: #2563eb;
        }
        .unit-price-display .value sup { font-size: 0.85rem; font-weight: 600; }

        /* Quantity stepper */
        .qty-stepper { display: flex; align-items: center; gap: 0; border-radius: 10px; overflow: hidden; border: 2px solid #dbeafe; }
        .qty-stepper button {
            background: #dbeafe; border: none; color: #2563eb;
            font-size: 1.3rem; font-weight: 700;
            width: 44px; height: 48px; flex-shrink: 0;
            cursor: pointer; transition: background .15s;
            display: flex; align-items: center; justify-content: center;
        }
        .qty-stepper button:hover { background: #dbeafe; }
        .qty-stepper input {
            border: none; border-left: 2px solid #dbeafe; border-right: 2px solid #dbeafe;
            text-align: center; font-size: 1.2rem; font-weight: 700;
            color: #1a1a2e; width: 100%; min-width: 0; height: 48px;
            background: #fff;
        }
        .qty-stepper input:focus { outline: none; }
        .avl-badge {
            font-size: 0.72rem; font-weight: 600; color: #dd5c7a;
            background: #fdecf0; border: 1px solid #fcc; border-radius: 6px;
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
        /* broker hold (48 hours) */
        .btn-hold { margin-top: 10px; width: 100%; padding: 11px; border-radius: 10px; font-weight: 600; font-size: .92rem;
                    background: #fff; color: #b45309; border: 1.5px solid #f59e0b; transition: background .2s; }
        .btn-hold:hover { background: #fffbeb; }
        .btn-hold:disabled { opacity: .6; cursor: wait; }
        .hold-note { margin-top: 10px; padding: 9px 12px; border-radius: 10px; background: #fffbeb; border: 1px solid #fde68a; color: #92400e; font-size: .82rem; }
        .hold-note { display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; }
        .hold-note .hn-text { flex: 1 1 160px; }
        .hold-note .hn-btn { display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border-radius: 9px; background: #f59e0b; color: #fff;
                             font-weight: 700; font-size: .8rem; text-decoration: none; white-space: nowrap; transition: background .2s; }
        .hold-note .hn-btn:hover { background: #d97706; color: #fff; }
        /* hold popup (question / result) */
        .hp-back { position: fixed; inset: 0; z-index: 2147483100; background: rgba(15,23,42,.5); display: flex; align-items: center; justify-content: center; padding: 16px; }
        .hp-box { background: #fff; border-radius: 18px; max-width: 420px; width: 100%; padding: 26px 24px 20px; text-align: center; box-shadow: 0 24px 60px rgba(0,0,0,.25); animation: hpIn .18s ease; }
        .hp-ico { width: 56px; height: 56px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 12px; }
        .hp-ico.ask { background: #fef3c7; color: #b45309; } .hp-ico.ok { background: #dcfce7; color: #15803d; } .hp-ico.err { background: #fee2e2; color: #dc2626; }
        .hp-box h5 { font-weight: 700; margin: 0 0 6px; color: #0f172a; }
        .hp-box p { color: #64748b; font-size: .9rem; margin: 0 0 20px; line-height: 1.5; }
        .hp-acts { display: flex; gap: 10px; justify-content: center; }
        .hp-acts button { min-width: 130px; border-radius: 10px; font-weight: 600; padding: 10px 16px; border: 1px solid transparent; }
        .hp-no { background: #f1f5f9; color: #334155; border-color: #e2e8f0 !important; }
        .hp-yes { background: #f59e0b; color: #fff; } .hp-yes:hover { background: #d97706; }
        @keyframes hpIn { from { opacity: 0; transform: scale(.96); } to { opacity: 1; transform: none; } }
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
            border-bottom: 2px solid #dbeafe;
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
        .text-ok  { color: #1d4ed8; }
        .text-err { color: #dd5c7a; }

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
            border-color: #2563eb;
            background: #dbeafe;
            transform: translateY(-1px);
        }
        /* a plan with its own % off: highlighted badge on its tab */
        /* House builder panel */
        .hb-panel { margin-top:12px; border:1px solid #dbeafe; border-radius:14px; background:#f8fbff; padding:12px 14px; }
        .hb-panel h6 { font-size:.82rem; font-weight:800; color:#1e3a8a; margin:0 0 10px; display:flex; align-items:center; gap:6px; }
        .hb-panel label { font-size:.7rem; font-weight:700; color:#475569; margin:8px 0 3px; display:block; }
        .hb-panel select, .hb-panel input[type=file] { width:100%; font-size:.82rem; }
        .hb-qty { display:inline-flex; align-items:center; gap:6px; flex:none; }
        .hb-qty button { width:26px; height:26px; border-radius:7px; border:1px solid #cbd5e1; background:#fff; line-height:1; }
        .hb-bd { margin-top:10px; background:#fff; border:1px solid #e2e8f0; border-radius:10px; padding:8px 10px; font-size:.78rem; }
        .hb-bd .r { display:flex; justify-content:space-between; gap:8px; padding:2px 0; }
        .hb-bd .r.sub { color:#64748b; font-size:.72rem; padding-left:10px; }
        .hb-bd .r.tot { font-weight:800; font-size:.92rem; border-top:1px solid #e2e8f0; margin-top:4px; padding-top:6px; }
        .hb-i { display:inline-flex; align-items:center; justify-content:center; width:15px; height:15px; border:1.5px solid #334155; border-radius:50%;
                font:700 .6rem/1 Georgia, serif; color:#334155; cursor:pointer; margin-left:4px; background:none; padding:0; }
        .hb-tax-detail { display:none; font-size:.7rem; color:#475569; background:#f1f5f9; border-radius:6px; padding:4px 8px; margin:2px 0 2px 10px; }
        .hb-tax-detail.open { display:block; }
        .hb-gst-line { border:1px solid #bfdbfe; background:#f5f9ff; border-radius:10px; padding:8px 12px; margin-bottom:10px; font-size:.8rem; }
        .hb-gst-line .r { display:flex; justify-content:space-between; gap:8px; font-weight:700; color:#1e3a8a; }
        .hb-gst-line small { display:block; color:#64748b; font-size:.7rem; margin-top:2px; }
        dialog.hb-design { padding:0; border:0; border-radius:18px; width:min(780px, 96vw); max-height:92vh; box-shadow:0 24px 60px rgba(0,0,0,.3); color:#0f172a; }
        dialog.hb-design[open] { display:flex; flex-direction:column; }
        dialog.hb-design::backdrop { background:rgba(15,23,42,.55); backdrop-filter:blur(3px); }
        .hb-d-head { display:flex; align-items:center; padding:14px 18px; background:linear-gradient(135deg,#eff6ff,#fff); border-bottom:1px solid #e2e8f0; }
        .hb-d-head h5 { margin:0; font-size:1.02rem; font-weight:800; color:#1e3a8a; }
        .hb-d-steps { display:flex; flex-wrap:wrap; gap:6px; padding:10px 18px; border-bottom:1px solid #eef2f7; }
        .hb-d-steps button { border:0; background:#f1f5f9; color:#475569; border-radius:999px; padding:4px 12px 4px 4px; font-size:.76rem; font-weight:700; display:inline-flex; align-items:center; gap:6px; }
        .hb-d-steps button span { width:20px; height:20px; border-radius:50%; background:#fff; display:inline-flex; align-items:center; justify-content:center; font-size:.68rem; }
        .hb-d-steps button.on { background:#1d4ed8; color:#fff; }
        .hb-d-steps button.on span { color:#1d4ed8; }
        .hb-d-steps button.done { background:#dbeafe; color:#1e3a8a; }
        .hb-d-body { padding:14px 18px; overflow:auto; flex:1; min-height:240px; font-size:.84rem; }
        .hb-d-body > label { font-size:.74rem; font-weight:700; color:#475569; margin:12px 0 4px; display:block; }
        .hb-d-body > label:first-child { margin-top:0; }
        dialog.hb-design select { -webkit-appearance:auto !important; appearance:auto !important; background-image:none !important; padding-right:6px; }
        .hb-d-lead { font-size:.86rem; color:#334155; margin:0 0 12px; }
        .hb-d-foot { display:flex; align-items:center; gap:8px; padding:12px 18px; border-top:1px solid #e2e8f0; background:#f8fafc; }
        .hb-d-total small { display:block; font-size:.66rem; color:#64748b; font-weight:700; text-transform:uppercase; letter-spacing:.3px; }
        .hb-d-total strong { font-size:1.08rem; color:#1e3a8a; }
        /* Phones: total on its own row, buttons below it, so the price and the labels never squeeze each other */
        @media (max-width:575.98px) {
            .hb-d-foot { flex-wrap:wrap; padding:10px 14px; }
            .hb-d-total { flex:0 0 100%; display:flex; align-items:center; justify-content:space-between; }
            .hb-d-foot .btn { flex:1 1 0; margin:0 !important; white-space:nowrap; display:inline-flex; align-items:center; justify-content:center; }
            .hb-d-foot #hbDNext { flex-grow:2; }
        }
        .hb-plans { display:grid; grid-template-columns:repeat(auto-fit, minmax(150px, 1fr)); gap:10px; }
        .hb-plan { border:1.5px solid #e2e8f0; background:#fff; border-radius:14px; padding:12px; text-align:left; display:flex; flex-direction:column; gap:2px; }
        .hb-plan:hover { border-color:#93c5fd; }
        .hb-plan.on { border-color:#1d4ed8; background:#eff6ff; box-shadow:0 0 0 2px rgba(29,78,216,.15); }
        .hb-plan strong { font-size:.84rem; }
        .hb-plan small { color:#64748b; font-size:.72rem; }
        .hb-plan em { font-style:normal; font-weight:800; color:#1e3a8a; font-size:.86rem; min-height:1.2em; }
        .hb-plus-gst { font-size:.7rem; font-weight:500; color:#94a3b8; }
        .hb-plan-art { display:flex; flex-direction:column-reverse; gap:2px; height:54px; justify-content:flex-start; margin-bottom:6px; }
        .hb-plan-art i { display:block; width:46px; height:11px; border-radius:2px; background:#93c5fd; }
        .hb-plan.on .hb-plan-art i { background:#1d4ed8; }
        .hb-room { border:1px solid #e2e8f0; border-radius:12px; padding:10px 12px; margin-bottom:10px; }
        .hb-room h6 { font-size:.8rem; font-weight:800; color:#1e3a8a; margin:0 0 6px; }
        .hb-sec { font-size:.78rem; font-weight:800; color:#1e3a8a; margin:14px 0 8px; }
        .hb-sec:first-child { margin-top:0; }
        .hb-sec small, .hb-room h6 small { font-weight:500; color:#64748b; font-size:.72rem; margin-left:4px; }
        .hb-cards { display:grid; grid-template-columns:repeat(3, minmax(0, 1fr)); gap:10px; }
        @media (max-width:640px) { .hb-cards { grid-template-columns:repeat(2, minmax(0, 1fr)); } }
        @media (max-width:420px) { .hb-cards { grid-template-columns:minmax(0, 1fr); } }
        .hb-good { display:block; width:100%; text-align:left; border:1.5px solid #e2e8f0; border-radius:10px; background:#fff; padding:8px 10px; min-width:0; transition:border-color .12s, background .12s; }
        .hb-good:hover, .hb-good.on { border-color:#1d4ed8; background:#eff6ff; }
        .hb-good strong { display:block; font-size:.78rem; font-weight:700; overflow-wrap:anywhere; }
        .hb-good em { display:block; font-style:normal; font-size:.76rem; font-weight:700; color:#1e3a8a; }
        .hb-good small { display:block; font-size:.68rem; color:#64748b; overflow-wrap:anywhere; }
        .hb-card { display:flex; align-items:center; justify-content:space-between; gap:10px; border:1px solid #e2e8f0; border-radius:12px; background:#fff; padding:10px 12px; min-height:58px; }
        dialog.hb-floor-add-dialog { width:min(520px,94vw); }
        .hb-floor-tabs { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:8px; margin-top:16px; }
        .hb-floor-tab { display:flex; align-items:center; justify-content:center; gap:8px; padding:13px 8px; border:1px solid #dbe5f3; border-radius:12px; color:#475569; background:#fff; font-size:.82rem; font-weight:700; cursor:pointer; }
        .hb-floor-tab.on { color:#1d4ed8; border-color:#2563eb; background:#eff6ff; box-shadow:0 2px 6px #1d4ed814; }
        .hb-floor-details { margin-top:12px; padding:14px; border:1px solid #dbe5f3; border-radius:14px; background:#f8fbff; }
        .hb-floor-details > h6 { display:flex; align-items:center; gap:10px; margin:0 0 12px; color:#1e40af; font-size:.88rem; }
        .hb-materials { min-width:0; }
        .hb-materials > .hb-sec { margin:0 0 8px; }
        .hb-materials select { width:100%; min-width:0; min-height:38px; border:1px solid #cbd5e1; border-radius:9px; background-color:#fff; font-size:.8rem; }
        .hb-materials .hb-cards { display:grid; grid-template-columns:repeat(auto-fit,minmax(140px,1fr)); gap:10px; }
        .hb-materials .hb-card { min-width:0; padding:10px; gap:8px; }
        .hb-floor-rooms { display:grid; gap:8px; margin-top:12px; }
        .hb-floor-rooms:empty { display:none; }
        @media (min-width:992px) { .hb-floor-rooms { grid-template-columns:repeat(2,minmax(0,1fr)); } }
        .hb-card-col { flex-direction:column; align-items:stretch; gap:4px; }
        .hb-card-col label { font-size:.8rem; font-weight:700; color:#0f172a; margin:0; }
        .hb-card-text { min-width:0; }
        .hb-card-text strong { display:block; font-size:.82rem; font-weight:700; }
        .hb-card-text small { display:block; font-size:.72rem; color:#64748b; }
        .hb-brand-card { display:flex; align-items:center; gap:8px; padding-right:12px; border:1.5px solid #e2e8f0; border-radius:12px; background:#fff; min-width:0; overflow:hidden; transition:border-color .12s, background .12s; }
        .hb-brand-card:hover, .hb-brand-card.on { border-color:#1d4ed8; background:#eff6ff; }
        .hb-bc-main { flex:1; min-width:0; align-self:stretch; border:0; background:none; text-align:left; padding:12px 0 12px 14px; display:flex; flex-direction:column; justify-content:center; gap:2px; }
        .hb-bc-main strong { font-size:.88rem; overflow-wrap:anywhere; }
        .hb-bc-main small { font-size:.72rem; color:#64748b; }
        .hb-brand-card.on .hb-bc-main small { color:#1d4ed8; font-weight:700; }
        .hb-bc-view { flex:none; width:34px; height:34px; display:inline-flex; align-items:center; justify-content:center; padding:0; border:1px solid #e2e8f0; border-radius:50%; background:#fff; color:#1d4ed8; transition:background .12s, border-color .12s; }
        .hb-bc-view:hover, .hb-bc-view:focus-visible { background:#dbeafe; border-color:#1d4ed8; }
        .hb-d-body > label.hb-drop { position:relative; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:10px; border:2px dashed #93c5fd; border-radius:14px; background:#f8fbff; padding:30px 16px; margin:0; cursor:pointer; text-align:center; transition:border-color .15s, background .15s; }
        .hb-drop:hover { border-color:#1d4ed8; background:#eff6ff; }
        .hb-drop input { position:absolute; inset:0; opacity:0; cursor:pointer; }
        .hb-drop i { font-size:1.6rem; color:#1d4ed8; }
        .hb-drop strong { font-size:.9rem; }
        .hb-drop small { font-size:.72rem; color:#64748b; }
        .hb-plan-note { margin-top:10px; font-size:.76rem; color:#92400e; background:#fffbeb; border:1px solid #fde68a; border-radius:8px; padding:6px 10px; }
        .hb-scan { position:relative; max-width:300px; min-height:120px; margin:0 auto; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden; background:#f8fafc; }
        .hb-scan img { display:block; width:100%; max-height:300px; object-fit:contain; }
        .hb-scan-bar { position:absolute; left:0; right:0; top:0; height:40px; background:linear-gradient(to bottom, rgba(29,78,216,0), rgba(29,78,216,.35)); border-bottom:2px solid #1d4ed8; animation:hbScan 1.8s ease-in-out infinite alternate; }
        @keyframes hbScan { from { top:-40px; } to { top:100%; } }
        .hb-found { display:grid; grid-template-columns:minmax(0, 1fr) minmax(0, 1.15fr); gap:16px; align-items:start; }
        @media (max-width:640px) { .hb-found { grid-template-columns:minmax(0, 1fr); } }
        .hb-cards-2 { grid-template-columns:repeat(2, minmax(0, 1fr)) !important; }
        .hb-found-scene { align-self:center; width:100%; }
        .hb3d { height:300px; display:flex; align-items:center; justify-content:center; padding:14px; border-radius:14px; background:linear-gradient(to bottom, #eff6ff, #f8fafc 70%, #e2e8f0); overflow:hidden; }
        .hb3d svg { width:100%; height:100%; }
        .hb3d.build .hb-rise { animation:hbRise .55s cubic-bezier(.2,.8,.3,1) both; animation-delay:calc(var(--f) * .3s); }
        @keyframes hbRise { from { opacity:0; transform:translateY(-40px); } to { opacity:1; transform:translateY(0); } }
        @media (prefers-reduced-motion: reduce) { .hb-scan-bar, .hb3d.build .hb-rise { animation:none; } }
        dialog.hb-goods { width:min(720px, 94vw); }
                .plan-tab .plan-off-badge {
            position: absolute; top: -9px; right: 8px; z-index: 1;
            background: linear-gradient(135deg, #16a34a, #15803d); color: #fff;
            font-size: .62rem; font-weight: 800; letter-spacing: .3px; line-height: 1;
            padding: 4px 8px; border-radius: 99px; box-shadow: 0 2px 6px rgba(21,128,61,.35);
            white-space: nowrap;
        }
        .plan-tab.active {
            border-color: #2563eb;
            background: #dbeafe;
            box-shadow: 0 2px 8px rgba(59,130,246,.12);
        }
        .plan-tab i {
            font-size: 1.1rem;
            display: block;
            margin-bottom: 4px;
            color: #aab;
            transition: color .18s;
        }
        .plan-tab.active i { color: #2563eb; }
        .plan-tab .plan-tab-title {
            font-size: 0.74rem;
            font-weight: 700;
            color: #444;
            line-height: 1.2;
            display: block;
        }
        .plan-tab.active .plan-tab-title { color: #2563eb; }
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
            background: #1d4ed8;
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
            background: #f5f9ff;
            border: 1px solid #dbeafe;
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
            background: linear-gradient(135deg, #00b09b, #26d0a0);
            color: #fff; border: none; border-radius: 10px;
            padding: 12px; font-size: 0.92rem; font-weight: 700;
            width: 100%; transition: opacity .2s; letter-spacing: 0.02em;
            margin-top: 14px;
        }
        .btn-proceed-payment:hover { opacity: .88; color: #fff; }
        /* BSP label */
        .unit-price-display .bsp-full { text-transform: none; font-weight: 500; opacity: .85; }
        /* Plot Size / house plan picker */
        .sz-native { position: absolute !important; width: 1px !important; height: 1px !important; opacity: 0 !important; pointer-events: none !important; }
        .sz-picker { position: relative; margin-bottom: .5rem; }
        .sz-btn { width: 100%; display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 11px 14px; border: 1.5px solid #cbd5e1;
                  border-radius: 12px; background: #fff; color: #0f172a; font-weight: 600; font-size: .95rem; text-align: left; transition: border-color .15s, box-shadow .15s; }
        .sz-btn:hover, .sz-picker.open .sz-btn { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,.12); }
        .sz-btn svg { flex: 0 0 auto; color: #64748b; transition: transform .2s; }
        .sz-picker.is-empty .sz-val { color: #64748b; font-weight: 500; }
        .sz-wait { display: none !important; }
        .sz-picker.open .sz-btn svg { transform: rotate(180deg); }
        .sz-panel { position: fixed; z-index: 2147483000; background: #fff; border: 1px solid #e2e8f0; border-radius: 16px;
                    box-shadow: 0 18px 48px rgba(15,23,42,.22); padding: 14px; overflow-y: auto; animation: szIn .14s ease; }
        @keyframes szIn { from { opacity: 0; transform: translateY(4px); } to { opacity: 1; transform: none; } }
        .sz-head { font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: #64748b; margin-bottom: 10px; }
        .sz-list { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 8px; }
        .sz-item { height: 54px; display: flex; flex-direction: column; align-items: center; justify-content: center; border: 1px solid #e2e8f0; background: #f8fafc;
                   border-radius: 10px; padding: 0 4px; line-height: 1.1; text-align: center; transition: background .12s, border-color .12s; }
        .sz-item strong { display: block; font-size: 1rem; color: #0f172a; }
        .sz-item small { font-size: .66rem; color: #64748b; }
        .sz-item:hover { background: #eff6ff; border-color: #93c5fd; }
        .sz-item.on { background: #2563eb; border-color: #2563eb; } .sz-item.on strong, .sz-item.on small { color: #fff; }
        .sz-panel.is-house .sz-list { grid-template-columns: 1fr; }
        .sz-panel.is-house .sz-item { height: auto; align-items: flex-start; text-align: left; padding: 10px 12px; }
        .sz-panel.is-house .sz-item small { font-size: .78rem; }
        .sz-picker { margin-bottom: 12px; }
        #housePicker > .btn { margin-bottom: 12px !important; }
        /* payment plan card in steps */
        .ps-track { display: flex; align-items: center; gap: 6px; margin-bottom: 14px; font-size: .74rem; color: #94a3b8; font-weight: 600; }
        .ps-track i { flex: 1; height: 2px; background: #e2e8f0; border-radius: 2px; }
        .ps-dot { display: inline-flex; align-items: center; gap: 6px; white-space: nowrap; }
        .ps-dot b { width: 22px; height: 22px; border-radius: 50%; background: #e2e8f0; color: #64748b; display: inline-flex; align-items: center; justify-content: center; font-size: .72rem; }
        .plan-steps[data-step="1"] .ps-dot[data-n="1"], .plan-steps[data-step="2"] .ps-dot[data-n="2"], .plan-steps[data-step="3"] .ps-dot[data-n="3"] { color: #0f172a; }
        .plan-steps[data-step="1"] .ps-dot[data-n="1"] b, .plan-steps[data-step="2"] .ps-dot[data-n="2"] b, .plan-steps[data-step="3"] .ps-dot[data-n="3"] b { background: #00b09b; color: #fff; }
        .plan-steps[data-step="2"] .ps-dot[data-n="1"] b, .plan-steps[data-step="3"] .ps-dot[data-n="1"] b, .plan-steps[data-step="3"] .ps-dot[data-n="2"] b { background: #ccfbf1; color: #0f766e; }
        .ps-nav { display: flex; gap: 10px; align-items: stretch; }
        .ps-nav .btn-proceed-payment { flex: 1; }
        .ps-back { margin-top: 14px; border: 1px solid #cbd5e1; background: #fff; color: #334155; border-radius: 10px; padding: 0 16px; font-weight: 600; font-size: .88rem; }
        .ps-back:hover { background: #f8fafc; }
        .ps-chosen { display: none; align-items: center; gap: 14px; padding: 12px 14px; border-radius: 12px; background: #f0fdfa; border: 1px solid #99f6e4; margin-bottom: 14px; }
        .ps-chosen > div { flex: 1; } .ps-chosen-lbl { display: block; font-size: .68rem; text-transform: uppercase; letter-spacing: .05em; color: #64748b; font-weight: 600; }
        .ps-chosen strong { font-size: 1rem; color: #0f172a; }
        .ps-change { border: 1px solid #5eead4; background: #fff; color: #0f766e; border-radius: 99px; padding: 5px 14px; font-size: .78rem; font-weight: 700; }
        /* step 1: plan tabs + what is paid today; step 2: the chosen plan's details, registry charges, discounts */
        /* 1 plan tabs + today · 2 the plan's details + registry charges · 3 discount codes, then Proceed to Payment */
        .plan-steps[data-step="1"] .plan-panel, .plan-steps[data-step="1"] #registry-charges, .plan-steps[data-step="1"] .discount-wrap,
        .plan-steps[data-step="1"] .ps-to-discount, .plan-steps[data-step="1"] .ps-to-pay, .plan-steps[data-step="1"] #generic-plan-panel { display: none !important; }
        .plan-steps:not([data-step="1"]) #plan-tabs-row, .plan-steps:not([data-step="1"]) #generic-plan-tabs, .plan-steps:not([data-step="1"]) .sum-row,
        .plan-steps:not([data-step="1"]) .sum-total, .plan-steps:not([data-step="1"]) #s_net_sub, .plan-steps:not([data-step="1"]) .ps-next { display: none !important; }
        .plan-steps:not([data-step="1"]) .ps-chosen { display: flex; }
        .plan-steps[data-step="2"] .discount-wrap, .plan-steps[data-step="2"] .ps-to-pay { display: none !important; }
        .plan-steps[data-step="3"] .plan-panel, .plan-steps[data-step="3"] #generic-plan-panel, .plan-steps[data-step="3"] #registry-charges,
        .plan-steps[data-step="3"] .ps-to-discount { display: none !important; }
        .plan-steps[data-step="3"] .discount-wrap { margin-top: 0; }
        /* Details on wide screens: the plan column widens into one box of two parts — the plan's figures on the left;
           its terms, the penalty note and the additional charges on the right — so nothing needs scrolling */
        @media (min-width: 1400px) {
            #payment-panel-col.ps-wide { flex: 0 0 66.666%; max-width: 66.666%; }
            .plan-steps.ps-wide[data-step="2"] { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); grid-auto-flow: row dense; column-gap: 20px; align-items: start; }
            .plan-steps.ps-wide[data-step="2"] > * { grid-column: 1 / -1; }
            .plan-steps.ps-wide[data-step="2"] > .plan-panel.active:not([style*="none"]) { display: contents !important; }
            .plan-steps.ps-wide[data-step="2"] .plan-panel.active > .plan-info-box { grid-column: 1; grid-row: span 3; margin-top: 0; }
            .plan-steps.ps-wide[data-step="2"] .plan-panel.active > :not(.plan-info-box),
            .plan-steps.ps-wide[data-step="2"] > #registry-charges { grid-column: 2; }
            .plan-steps.ps-wide[data-step="2"] .plan-panel.active > .plan-terms-box { margin-top: 0; }
            .plan-steps.ps-wide[data-step="2"] > #registry-charges { margin-top: 10px !important; }
        }
        /* a copy of the plan column's Proceed button, pinned to the bottom while the real one is scrolled out of view */
        #floatProceed { position: fixed; bottom: 16px; z-index: 1040; display: none; margin-top: 0; box-shadow: 0 10px 28px rgba(0,176,155,.35); }
        #floatProceed.show { display: block; }
        #selection-preview-col .p3d-stage { height: 300px; }
        #selection-preview-col .sp-plan { border: 1px solid #e2e8f0; border-radius: 12px; background: #f8fafc; padding: 8px; text-align: center; }
        #selection-preview-col .sp-plan img { max-width: 100%; max-height: 380px; object-fit: contain; border-radius: 8px; }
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
            border-bottom: 2px solid #dbeafe;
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
        .mode-tile:hover { border-color: #2563eb; background: #dbeafe; }
        .mode-tile.selected {
            border-color: #2563eb;
            background: #dbeafe;
            box-shadow: 0 0 0 3px rgba(59,130,246,.12);
        }
        .mode-tile i { font-size: 1.3rem; display: block; margin-bottom: 4px; color: #aab; transition: color .18s; }
        .mode-tile.selected i { color: #2563eb; }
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
            color: #b23a57;
            background: #fdecf0;
            border: 1px solid #f6c3cf;
        }
        .fee-free {
            color: #1e40af;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
        }
        .mode-tile.selected .fee-charge { background: #fdecf0; }
        .mode-tile.selected .fee-free   { background: #eff6ff; }

        /* Continue button */
        .btn-continue {
            background: #2563eb;
            color: #fff; border: none; border-radius: 10px;
            padding: 12px; font-size: 0.9rem; font-weight: 600;
            width: 100%; transition: opacity .2s;
        }
        .btn-continue:hover { opacity: .88; color: #fff; }

        /* ─────────────────────────────────────────
           Transaction details (inside mode card)
        ───────────────────────────────────────── */
        .txn-section { border-top: 2px solid #dbeafe; margin-top: 16px; padding-top: 16px; }
        .txn-section .txn-title {
            font-size: 0.72rem; font-weight: 700; color: #aaa;
            text-transform: uppercase; letter-spacing: 0.07em; margin-bottom: 12px;
        }

        /* Beneficiary box */
        .bene-box {
            background: #f5f9ff; border: 1px solid #dbeafe;
            border-radius: 10px; padding: 12px 14px;
            font-size: 0.78rem; margin-bottom: 12px;
        }
        .bene-box .bene-title { font-weight: 700; font-size: 0.8rem; margin-bottom: 8px; }
        .bene-row { display: flex; gap: 4px; margin-bottom: 2px; flex-wrap: wrap; }
        .bene-row .bene-label { color: #888; min-width: 50px; }
        .bene-row .bene-val { font-weight: 600; font-family: monospace; }

        /* UPI box */
        .upi-box {
            background: #eff6ff; border: 1px solid #bfdbfe;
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
        .manual-receipt:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(59,130,246,0.15); }

        /* ─────────────────────────────────────────
           Payment Gateway box (NEW)
        ───────────────────────────────────────── */
        .pg-box {
            background: #dbeafe;
            border: 2px solid #bfdbfe;
            border-radius: 12px;
            padding: 18px 16px;
            margin-bottom: 14px;
            text-align: center;
        }
        .pg-box .pg-logo {
            font-size: 1.6rem;
            color: #2563eb;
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
            border: 1px solid #bfdbfe;
            border-radius: 6px;
            padding: 4px 10px;
            font-size: 0.7rem;
            font-weight: 600;
            color: #2563eb;
        }
        .btn-pay-gateway {
            background: #2563eb;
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
        .pg-secure-note i { color: #1d4ed8; margin-right: 3px; }
        /* Make Payment, compact: one way to pay (online), so its tile and note are not shown; tighter gaps; Pay Now
           right under the heading of the payment box */
        #pay-mode-section { display: none !important; }
        #payment-mode-col .mode-card-outer .card-body { padding: 14px 16px; }
        #payment-mode-col #selected-plan-recap { margin-bottom: 10px !important; padding: 10px 12px; }
        #payment-mode-col .tc-shared-wrap { margin-bottom: 10px !important; }
        #payment-mode-col #tc-scroll { max-height: 120px !important; }
        /* "scroll to read the terms" bubble, pointing down at the terms box; hidden once they are read to the end */
        .tc-scroll-hint { display: flex; align-items: center; gap: 8px; margin: 2px 0 8px; }
        .tc-hint-i { flex: 0 0 auto; width: 18px; height: 18px; border: 2px solid #1f2937; border-radius: 50%;
                     display: inline-flex; align-items: center; justify-content: center;
                     font: 700 .68rem/1 Georgia, 'Times New Roman', serif; color: #1f2937; }
        .tc-hint-text { background: #5f6368; color: #fff; font-size: .72rem; font-weight: 500; padding: 4px 10px; border-radius: 4px; }
        .tc-scroll-hint.is-read { display: none; }
        #payment-mode-col #tc-hint { margin-bottom: 4px !important; }
        #payment-mode-col .form-check.terms-check-wrap { padding-top: 7px; padding-bottom: 7px; margin-bottom: 6px !important; }
        #payment-mode-col .pg-box { display: flex; flex-direction: column; padding: 12px 14px; margin-bottom: 8px; }
        #payment-mode-col .pg-box .pg-logo { display: none; }
        #payment-mode-col .pg-box .pg-title { order: 1; }
        #payment-mode-col .pg-box .pg-subtitle { order: 2; margin-bottom: 10px; }
        #payment-mode-col .pg-box .btn-pay-gateway { order: 3; }
        #payment-mode-col .pg-box .pg-secure-note { order: 4; margin-top: 6px; }
        #payment-mode-col .pg-box .pg-methods { order: 5; margin: 10px 0 0; }
        #payment-mode-col .pg-box .blink-warning { order: 6; margin: 8px 0 0; }
        /* Phones: every line of the card stays on one line; the type scales with the screen width to fit */
        @media (max-width: 575.98px) {
            #payment-mode-col .pg-box { padding: 12px 10px; }
            #payment-mode-col .pg-box .pg-subtitle,
            #payment-mode-col .pg-box .pg-secure-note,
            #payment-mode-col .pg-box .blink-warning { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-size: min(2.7vw, .75rem); }
            #payment-mode-col .pg-box .blink-warning { flex-wrap: nowrap; padding-left: 6px; padding-right: 6px; font-size: min(3.2vw, .75rem); }
            #payment-mode-col .pg-box .btn-pay-gateway { white-space: nowrap; padding: 12px 10px; }
            #payment-mode-col .pg-box .pg-methods { flex-wrap: nowrap; gap: 4px; }
            #payment-mode-col .pg-box .pg-method-badge { flex: 1 1 auto; min-width: 0; white-space: nowrap; padding: 4px; font-size: min(2.8vw, .7rem); }
            #payment-mode-col .pg-box .pg-method-badge i { margin-right: 3px !important; }
        }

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
            background-color: #304FFE !important;
            border-color: #304FFE !important;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3e%3cpath fill='none' stroke='%23fff' stroke-linecap='round' stroke-linejoin='round' stroke-width='3' d='m6 10 3 3 6-6'/%3e%3c/svg%3e") !important;
        }
        .form-check.terms-check-wrap .form-check-label {
            font-size: 0.82rem;
            font-weight: 600;
            color: #304FFE;
            cursor: pointer;
        }

        /* Submit button */
        .btn-submit {
            background: linear-gradient(135deg, #1d4ed8, #1d4ed8);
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
            border-color: #333333;
            background: #fafbff;
            box-shadow: 0 0 0 3px rgba(51, 51, 51, .12);
        }
        .mp-field-label {
            display: flex; align-items: center;
            font-size: .68rem; font-weight: 700;
            letter-spacing: .06em; text-transform: uppercase;
            color: #64748b; margin-bottom: 6px;
        }
        .mp-field-label .mp-req { color: #dd5c7a; margin-left: 2px; }
        .mp-field-label .mp-ico { color: #333333; margin-right: 7px; font-size: .82rem; }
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
            font-size: .72rem; color: #dd5c7a; margin-top: 6px;
            font-weight: 600; display: none;
        }
        .mp-err.is-shown { display: block; }
        .mp-field.has-error { border-color: #dd5c7a; background: #fdecf0; }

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
            border-color: #333333;
            background: #dbeafe;
        }
        .mp-file.is-filled {
            border-color: #1d4ed8;
            border-style: solid;
            background: #eff6ff;
        }
        .mp-file input[type=file] {
            position: absolute; inset: 0; opacity: 0; cursor: pointer;
        }
        .mp-file-inner {
            display: flex; align-items: center; gap: 12px;
        }
        .mp-file-icon {
            width: 38px; height: 38px; border-radius: 10px;
            background: #dbeafe; color: #333333;
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem; flex-shrink: 0;
        }
        .mp-file.is-filled .mp-file-icon {
            background: #eff6ff; color: #1d4ed8;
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
            color: #333333; text-transform: uppercase; letter-spacing: .04em;
            padding: 6px 10px; border: 1px solid #bfdbfe; border-radius: 6px;
            background: #fff; flex-shrink: 0;
        }
        .mp-file:not(.is-filled) .mp-file-change { display: none; }
        .mp-file.is-filled .mp-file-cta { display: none; }
        .mp-file-cta {
            font-size: .72rem; color: #333333; font-weight: 600;
        }

        /* ─────────────────────────────────────────
           Sub-method tiles (Bank / UPI)
        ───────────────────────────────────────── */
        .sub-method-tile {
            border: 2px solid #dbeafe;
            border-radius: 8px;
            padding: 8px 6px;
            text-align: center;
            cursor: pointer;
            transition: all .15s ease;
            background: #fff;
        }
        .sub-method-tile:hover { border-color: #2563eb; background: #dbeafe; }
        .sub-method-tile.selected { border-color: #2563eb; background: #dbeafe; }
        .sub-method-tile i { font-size: 1.2rem; display: block; margin-bottom: 4px; color: #aab; }
        .sub-method-tile.selected i { color: #2563eb; }
        .sub-method-tile span { font-size: 0.72rem; font-weight: 700; color: #555; }

        /* ─────────────────────────────────────────
           Misc
        ───────────────────────────────────────── */
        @keyframes blink-red { 0%,100%{opacity:1} 50%{opacity:.4} }
        .blink-warning {
            animation: blink-red 1.5s infinite;
            color: #dd5c7a; font-weight: 600; font-size: 0.75rem;
            border: 1px solid #fcc; background: #fdecf0;
            border-radius: 6px; padding: 6px 10px; margin-top: 8px;
            text-align: center;
            margin-bottom: 10px;
            display: flex; align-items: center; justify-content: center; gap: 4px; flex-wrap: wrap;
        }
        #payment-processing-overlay {
            display: none; flex-direction: column;
            align-items: center; justify-content: center;
        }
        #payment-processing-overlay.show { display: flex !important; }

        /* Sold out */
        .soldout-card {
            border-radius: 16px; border: 2px dashed #fcc;
            background: #fdecf0; padding: 28px 20px; text-align: center;
        }

        /* Broker reg card */
        .broker-reg-card {
            border-radius: 16px;
            border: 2px solid #60a5fa;
            box-shadow: 0 2px 16px rgba(255,193,7,.15);
            overflow: hidden;
        }
        .broker-reg-card .card-header {
            background: linear-gradient(135deg, #60a5fa, #60a5fa);
            border: none; padding: 16px 20px;
        }
        .broker-reg-card .card-header h5 { font-size: 0.95rem; font-weight: 700; color: #1e40af; margin: 0; }
        .broker-reg-card .card-body { padding: 20px; background: #fff; }
        .reg-fee-display {
            background: #dbeafe; border-radius: 10px; padding: 14px 16px;
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 16px; border: 1px solid #60a5fa;
        }
        .reg-fee-display .label { font-size: 0.78rem; font-weight: 600; color: #1e40af; }
        .reg-fee-display .amount { font-size: 1.4rem; font-weight: 800; color: #60a5fa; }
    </style>
    <style>
        .mp-step-back { border: 1px solid #cbd5e1; background: #fff; color: #334155; border-radius: 99px; padding: 4px 12px; font-size: .78rem; font-weight: 600; }
        .terms-check-wrap .form-check-label { font-size: .72rem !important; line-height: 1.35; }
        @media (min-width: 1400px) { .mp-step-back { display: none; } .mp-step-pick { flex: 0 0 max(320px, 25%); max-width: max(320px, 25%); } }
        /* Up to 1399px (phones, tablets, iPad landscape, small laptops: the sidebar takes 260px) the three columns are too narrow side by side:
           each step takes the full width and only the current one shows. */
        @media (max-width: 1399.98px) {
            .mp-step-pick, #payment-panel-col, #payment-mode-col { flex: 0 0 100%; max-width: 100%; }
            body.mp-step-plan .mp-step-pick, body.mp-step-pay .mp-step-pick, body.mp-step-plan #projectDetailPanel, body.mp-step-pay #projectDetailPanel, body.mp-step-pay #payment-panel-col { display: none !important; }
        }
        /* Phones: each schedule row becomes a small card (when + amount on top, stage + % below), so nothing scrolls sideways. */
        @media (max-width: 767.98px) {
            table.ng-stack thead { display: none; }
            table.ng-stack, table.ng-stack tbody { display: block; width: 100%; }
            table.ng-stack tr { display: grid; grid-template-columns: 1fr auto; column-gap: 12px; row-gap: 2px; padding: 8px 2px; border-top: 1px solid #dbeafe !important; }
            table.ng-stack td { padding: 0 4px !important; border: 0 !important; white-space: normal !important; }
            table.ng-stack td:empty { display: none; }
            table.ng-stack td:first-child { grid-column: 1; grid-row: 1; font-weight: 600; }
            table.ng-stack td:last-child { grid-column: 2; grid-row: 1; text-align: right; font-weight: 700; white-space: nowrap !important; }
            table.ng-stack td:not(:first-child):not(:last-child) { color: #64748b; font-size: .72rem; }
            table.ng-stack td:nth-child(3):not(:last-child) { text-align: right; }
        }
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
                            <h4 class="page-title" id="purchasePageTitle">Purchase</h4>
                        </div>
                    </div>
                </div>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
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
                    /* project card: picture, light body, type chips, Select (same family as the category cards) */
                    .mp-proj-card{display:flex;flex-direction:column;border:1px solid #fde0d5;border-radius:18px;cursor:pointer;
                        background:#fffaf7;transition:transform .18s,box-shadow .18s,border-color .18s;height:100%;overflow:hidden}
                    .mp-proj-card:not(.is-soldout):hover,.mp-proj-card:not(.is-soldout):focus-visible{transform:translateY(-3px);box-shadow:0 14px 32px rgba(15,23,42,.12);border-color:#f2643c;outline:none}
                    .mp-proj-card.is-soldout{cursor:not-allowed;opacity:.55}
                    .mp-proj-img{display:block;width:100%;height:170px;object-fit:cover;background:#f1f5f9;transition:transform .4s}
                    .mp-proj-card:not(.is-soldout):hover .mp-proj-img{transform:scale(1.04)}
                    .mp-proj-body{padding:16px 18px 18px;display:flex;flex-direction:column;flex:1}
                    .mp-proj-name{font-weight:700;color:#0f172a;font-size:1.12rem}
                    .mp-proj-city{font-size:.82rem;color:#64748b;margin-top:4px;display:flex;align-items:center;gap:6px}
                    .mp-proj-chips{display:flex;flex-wrap:wrap;gap:6px;margin-top:12px}
                    .mp-proj-chip{font-size:.68rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;padding:4px 10px;border-radius:99px;display:inline-flex;align-items:center;gap:5px}
                    .mp-proj-chip.plot{color:#166534;background:#dcfce7}.mp-proj-chip.housing{color:#1d4ed8;background:#dbeafe}.mp-proj-chip.shop{color:#b45309;background:#fef3c7}
                    .mp-proj-foot{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-top:auto;padding-top:14px}
                    .mp-proj-badge{font-size:.66rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;
                        padding:3px 10px;border-radius:100px}
                    .mp-proj-badge.open{color:#1e40af;background:rgba(67,168,143,.12)}
                    .mp-proj-badge.soldout{color:#b23a57;background:rgba(221,92,122,.1)}
                    .mp-proj-cta{font-size:.8rem;font-weight:700;color:#fff;background:#f2643c;padding:7px 16px;border-radius:99px;margin-left:auto}
                    /* What would you like to buy? — one card per category: picture, light tint, Select */
                    .cat-card{--tint:#f0fdf4;--edge:#bbf7d0;--ink:#166534;height:100%;display:flex;flex-direction:column;border:1px solid var(--edge);border-radius:18px;
                              background:var(--tint);overflow:hidden;cursor:pointer;transition:transform .18s,box-shadow .18s,border-color .18s}
                    .cat-card:hover,.cat-card:focus-visible{transform:translateY(-3px);box-shadow:0 14px 32px rgba(15,23,42,.12);border-color:var(--ink);outline:none}
                    .cat-housing{--tint:#eff6ff;--edge:#bfdbfe;--ink:#1d4ed8}
                    .cat-shop{--tint:#fffbeb;--edge:#fde68a;--ink:#b45309}
                    .cat-img{height:150px;overflow:hidden;background:#e2e8f0}
                    .cat-img img{width:100%;height:100%;object-fit:cover;transition:transform .4s}
                    .cat-card:hover .cat-img img{transform:scale(1.05)}
                    .cat-body{padding:16px 18px 18px;display:flex;flex-direction:column;gap:6px;flex:1}
                    .cat-title{display:flex;align-items:center;gap:10px;font-weight:700;font-size:1.08rem;color:#0f172a}
                    .cat-ico{width:34px;height:34px;border-radius:10px;background:#fff;color:var(--ink);display:inline-flex;align-items:center;justify-content:center;box-shadow:0 2px 6px rgba(15,23,42,.08)}
                    .cat-text{font-size:.84rem;color:#475569;line-height:1.45;flex:1}
                    .ic-store{width:1.3em;height:1.3em;vertical-align:-.25em;flex-shrink:0}
                    .cat-ico .ic-store{width:20px;height:20px}
                    .cat-cta{align-self:flex-end;margin-top:6px;padding:7px 16px;border-radius:99px;background:var(--ink);color:#fff;font-size:.8rem;font-weight:700}
                    .mp-proj-head{display:flex;align-items:baseline;justify-content:space-between;gap:10px}
                    .mp-proj-loc{display:inline-flex;align-items:center;gap:5px;flex-shrink:0;font-size:.76rem;font-weight:600;color:#e8552f;text-decoration:none;background:#fff;border:1px solid #fde0d5;padding:4px 10px;border-radius:99px}
                    .mp-proj-loc:hover{text-decoration:underline;color:#e8552f}
                    .mp-proj-header{display:flex;align-items:center;justify-content:space-between;gap:1rem;
                        background:#f7f9fb;border:1px solid #e2e8f0;border-left:4px solid #bfe0fb;border-radius:10px;
                        padding:12px 16px;margin-bottom:1.25rem}
                    .mp-proj-header-label{font-size:.64rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#64748b;display:block}
                    .mp-proj-header-name{font-weight:700;color:#173e62;font-size:1.05rem}
                    .mp-proj-change{background:none;border:none;color:#2f7db8;font-weight:600;font-size:.82rem;text-decoration:underline;cursor:pointer}
                    .mp-project-detail{background:linear-gradient(135deg,#0f2942,#1e5a83);color:#fff;border-radius:14px;padding:20px 22px;margin:-.25rem 0 1.25rem;box-shadow:0 10px 28px rgba(15,41,66,.16)}
                    .mp-project-detail h5{font-size:1.05rem;margin:0;color:#fff;font-weight:700}.mp-project-detail p{font-size:.83rem;line-height:1.55;color:rgba(255,255,255,.82);margin:8px 0 0;white-space:pre-wrap}
                    .mp-project-detail-grid{display:grid;grid-template-columns:minmax(0,1fr);gap:10px;margin-top:16px}.mp-project-detail-item{border:1px solid rgba(255,255,255,.16);background:rgba(255,255,255,.08);border-radius:9px;padding:9px 10px}.mp-project-detail-label{display:block;font-size:.63rem;text-transform:uppercase;letter-spacing:.07em;color:rgba(255,255,255,.65)}.mp-project-detail-value{display:block;font-weight:700;font-size:.82rem;margin-top:3px;overflow-wrap:anywhere}
                </style>
                <?php
                    // Step 1: pick a project. Step 2 (only when the project sells both plots and
                    // houses): pick Plot or Housing. Then the purchase screen opens.
                    $catTypes = static function (array $p): array {
                        $pt     = $p['project_type'] ?? 'unit';
                        $canPlot = in_array($pt, ['plot', 'both'], true);
                        $canHouse = in_array($pt, ['housing', 'both'], true);
                        $kinds  = array_filter(explode(',', (string) ($p['property_types'] ?? '')));
                        if ($kinds !== []) {
                            // Project Type ticks on the project form decide what is offered:
                            // Residential Plot -> Plot, Residential House / Commercial Building -> Housing,
                            // Commercial Plot -> Shop (only while shop plots are on sale).
                            $t = [];
                            if ($canPlot && in_array('res_plot', $kinds, true)) { $t[] = 'plot'; }
                            if ($canHouse && array_intersect(['res_house', 'com_building'], $kinds)) { $t[] = 'housing'; }
                            if (! empty($p['has_shops']) && in_array('com_plot', $kinds, true)) { $t[] = 'shop'; }

                            return $t;
                        }
                        // older projects saved before the Project Type ticks: plot / housing / both
                        $t = array_merge($canPlot ? ['plot'] : [], $canHouse ? ['housing'] : []);
                        if (! empty($p['has_shops'])) { $t[] = 'shop'; }   // shop plots (commercial land) on sale

                        return $t;
                    };
                    $catMeta = [
                        'plot'    => ['Plot', 'Open plots in the project layout &mdash; pick your plot on the map or by size.', 'fa-map-location-dot'],
                        'housing' => ['Housing', 'Ready-built houses with floor plans &mdash; priced as plot cost + building cost.', 'fa-house'],
                        'shop'    => ['Shop', 'Commercial land for shops &mdash; pick your shop plot by size.', 'fa-store'],
                    ];
                    // the shop icon is drawn here: the two icon fonts on this page disagree on it, and it showed blank
                    $storeSvg = '<svg class="ic-store" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l1.6-5h14.8L21 9"/><path d="M3 9h18v1.2a3 3 0 0 1-6 0 3 3 0 0 1-6 0 3 3 0 0 1-6 0z"/><path d="M5 12.5V20h14v-7.5"/><path d="M10 20v-5h4v5"/></svg>';
                ?>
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
                                helper('project');
                                $prCity = esc(project_address($pr));   // full address, not just city and state
                                $prLeft = (int) ($pr['total_units'] ?? 0) - (int) ($pr['units_sold'] ?? 0);
                                $prSold = $prLeft <= 0;
                                if (array_key_exists('inventory_groups', $pr)) {
                                    $prSold = array_sum(array_column($pr['inventory_groups'], 'available')) === 0;
                                }
                                $prTypes = $catTypes($pr);
                                $prImgs  = is_string($pr['project_images'] ?? null) ? json_decode($pr['project_images'], true) : ($pr['project_images'] ?? null);
                                $prCover = \App\Models\ProjectModel::imageUrls($prImgs ?? [])[0] ?? '';   // same cover as the admin's project card, as a full URL (a bare "uploads/..." path broke under /properties/)
                                $prMap   = trim((string) ($pr['location'] ?? ''));   // the Google Maps link from the project form
                                if (! preg_match('~^https?://~i', $prMap)) { $prMap = ''; }
                            ?>
                            <div class="col-lg-6 col-xxl-4">
                                <div class="mp-proj-card <?= $prSold ? 'is-soldout' : '' ?>"
                                     data-types="<?= esc(implode(',', $prTypes)) ?>"
                                     data-project-id="<?= $prId ?>" data-project-name="<?= $prName ?>"
                                     <?= $prSold ? '' : 'role="button" tabindex="0" onclick="selectProject(' . $prId . ')" onkeydown="if (event.target === this && (event.key === &quot;Enter&quot; || event.key === &quot; &quot;)) { event.preventDefault(); selectProject(' . $prId . '); }"' ?>>
                                    <?php if ($prCover !== ''): ?>
                                        <img class="mp-proj-img" src="<?= esc($prCover, 'attr') ?>" alt="<?= $prName ?>" loading="lazy" onerror="this.remove()">
                                    <?php endif; ?>
                                    <div class="mp-proj-body">
                                    <div class="mp-proj-head">
                                        <div class="mp-proj-name"><?= $prName ?></div>
                                        <?php if ($prMap !== ''): ?>
                                            <a class="mp-proj-loc" href="<?= esc($prMap, 'attr') ?>" target="_blank" rel="noopener" onclick="event.stopPropagation()">
                                                <i class="fas fa-map-marker-alt"></i> View location
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($prCity): ?><div class="mp-proj-city"><i class="fas fa-location-dot"></i><?= $prCity ?></div><?php endif; ?>
                                    <?php if (! $prSold && $prTypes): $chipIcon = ['plot' => 'fa-map-location-dot', 'housing' => 'fa-house', 'shop' => 'fa-store']; ?>
                                        <div class="mp-proj-chips">
                                            <?php foreach ($prTypes as $t): ?><span class="mp-proj-chip <?= esc($t, 'attr') ?>"><?= $t === 'shop' ? $storeSvg : '<i class="fas ' . ($chipIcon[$t] ?? 'fa-circle') . '"></i>' ?><?= esc(ucfirst($t)) ?></span><?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                    <div class="mp-proj-foot">
                                        <?php if ($prSold): ?>
                                            <span class="mp-proj-badge soldout">Currently unavailable</span>
                                        <?php else: ?>
                                            <span class="mp-proj-cta">Select <i class="fas fa-arrow-right ms-1"></i></span>
                                        <?php endif; ?>
                                    </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div id="typeChooser" class="mp-chooser d-none">
                    <div class="mp-chooser-head">
                        <?php if (count($projects) > 1): ?>
                            <button type="button" class="mp-proj-change mb-1" onclick="changeProject()">&larr; Change project</button>
                        <?php endif; ?>
                        <h5><i class="fas fa-layer-group me-2"></i>What would you like to buy?</h5>
                        <p class="text-muted small mb-0" id="typeChooserSub">Choose a category to continue.</p>
                    </div>
                    <div class="row g-3 mt-1">
                        <?php $catImg = ['plot' => 'nivara-aerial-drone.webp', 'housing' => 'construction-workers.webp', 'shop' => 'shop-fronts.svg']; ?>
                        <?php foreach ($catMeta as $catKey => [$catName, $catText, $catIcon]): ?>
                            <div class="col-lg-6 col-xxl-4">
                                <div class="cat-card cat-<?= $catKey ?>" data-cat="<?= $catKey ?>" role="button" tabindex="0"
                                     onclick="selectCategory(this.dataset.cat)" onkeydown="if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); selectCategory(this.dataset.cat); }">
                                    <div class="cat-img"><img src="<?= base_url('assets/images/' . $catImg[$catKey]) ?>" alt="" loading="lazy"></div>
                                    <div class="cat-body">
                                        <div class="cat-title"><span class="cat-ico"><?= $catIcon === 'fa-store' ? $storeSvg : '<i class="fas ' . $catIcon . '"></i>' ?></span><?= $catName ?></div>
                                        <div class="cat-text"><?= $catText ?></div>
                                        <span class="cat-cta">Select <i class="fas fa-arrow-right ms-1"></i></span>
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
                    <div>
                        <button type="button" class="mp-proj-change d-none me-3" id="changeCategoryBtn" onclick="changeCategory()">Change category</button>
                        <?php if (count($projects) > 1): ?>
                            <button type="button" class="mp-proj-change" onclick="changeProject()">Change project</button>
                        <?php endif; ?>
                    </div>
                </div>
                <section id="projectDetailPanel" class="mp-project-detail d-none" aria-live="polite">
                    <h5 id="projectDetailTitle">Project details</h5>
                    <p id="projectDetailDescription"></p>
                    <div class="mp-project-detail-grid">
                        <div class="mp-project-detail-item"><span class="mp-project-detail-label">Location</span><span class="mp-project-detail-value" id="projectDetailLocation">—</span></div>
                        <div class="mp-project-detail-item d-none" id="projectDetailReraItem">
                            <span class="mp-project-detail-label">RERA registration</span>
                            <span class="mp-project-detail-value" id="projectDetailRera"></span>
                            <a class="mp-project-detail-value d-none" id="projectDetailReraSite" href="https://rera.rajasthan.gov.in/" target="_blank" rel="noopener">rera.rajasthan.gov.in</a>
                        </div>
                    </div>
                </section>
                <?php endif; ?>

                <div class="row g-4 align-items-start">

                    <!-- ══════════════════════════════
                         COL 1 — Unit Selector
                    ══════════════════════════════ -->
                    <div class="col-lg-3 mp-step-pick">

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
                                    .plot-off{font-size:.78rem;color:#1e40af;font-weight:600;margin-top:2px}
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
                                        <div class="label">BSP <span class="bsp-full">(Basic Selling Price)</span> per sq. yd</div>
                                        <div class="value">
                                            <span id="plot_list_price" class="plot-list"></span><span class="text-nowrap"><sup>₹</sup><span id="plot_eff_price">—</span></span>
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
                                             style="background:#dbeafe;border:1px solid #bfdbfe;border-radius:10px;padding:11px 13px;">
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
                                        <select id="plot_size_sel" class="form-select mb-2" onchange="onPlotSizeChange(event)"></select>
                                        <label class="form-label fw-semibold mb-2" style="font-size:0.82rem;">Plot Number</label>
                                        <select id="plot_no_sel" class="form-select mb-1" onchange="onPlotChange()"></select>
                                        <div id="housePicker" class="d-none">
                                            <button type="button" class="btn btn-outline-primary w-100 mb-2" onclick="openPlotPopup()">
                                                <i class="fas fa-border-all me-2"></i><span id="housePickerLabel">View floor plan &amp; choose your house</span>
                                            </button>
                                            <div id="housePickedCard" class="d-none"></div>
                                        </div>
                                    </div>

                                    <div class="plot-total" id="plot_total_line"></div>
                                    <!-- House builder: the buyer designs the house on the chosen plot (floors, options, extras, their floor plan) -->
                                    <div id="hbPanel" class="hb-panel d-none"></div>
                                </div>

                                <hr class="my-3" style="border-color:#f0f0f0;">

                                <!-- Recap (shown after Proceed to Payment). Quantity is still changed
                                     directly on the stepper above -- lockUnits() no longer hides or
                                     disables it -- so this is a live read-out, not a locked/editable
                                     toggle, and needs no "Change Units" button any more. -->
                                <div id="locked-summary" style="display:none;" class="mb-3">
                                    <div style="background:#dbeafe;border-radius:10px;padding:12px 14px;font-size:0.82rem;">
                                        <!-- P1-3: restate WHICH project (and plot) before payment -->
                                        <div class="d-flex justify-content-between mb-1 pb-1" style="border-bottom:1px dashed #bfdbfe;">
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
                                        <div class="d-flex justify-content-between align-items-baseline pt-2" style="border-top:1px dashed #bfdbfe;">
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
                                    <?php if ($isBroker): /* brokers: keep the chosen plot for a client for 48 hours */ ?>
                                        <button class="btn-hold d-none" type="button" id="btnBrokerHold" onclick="brokerHold()">
                                            <i class="fas fa-hand-paper me-2"></i>Hold for <?= \App\Models\ProjectPlotModel::BROKER_HOLD_HOURS ?> hours
                                        </button>
                                        <div class="hold-note d-none" id="brokerHoldNote"></div>
                                    <?php endif; ?>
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

                    <!-- Your selection: the chosen plot in 3D (or the house's floor plan), beside the picker until
                         "Proceed to Payment" opens the plan column in its place. Wide screens only. -->
                    <div class="col-lg-5" id="selection-preview-col" style="display:none;">
                        <div class="summary-card card">
                            <div class="card-header"><h5><i class="fas fa-cube me-2"></i>Your selection</h5></div>
                            <div class="card-body" id="selPreviewBody"></div>
                        </div>
                    </div>

                    <!-- ══════════════════════════════
                         COL 2 — Payment Summary
                    ══════════════════════════════ -->
                    <div class="col-lg-4" id="payment-panel-col" style="display:none;">
                        <?php if (! \App\Services\RazorpayService::onlineEnabled()): ?>
                        <!-- Online payment paused: the panel shows blurred behind a notice; the server refuses new orders. -->
                        <style>
                            #payment-panel-col { position: relative; }
                            #payment-panel-col > :not(.pay-paused):not(style) { filter: blur(5px); pointer-events: none; user-select: none; }
                            .pay-paused { position: absolute; inset: 0; z-index: 20; display: flex; align-items: flex-start; justify-content: center; padding: 56px 16px 16px; }
                            .pay-paused > div { max-width: 340px; text-align: center; background: #fff; border: 1px solid #e5e7eb; border-radius: 14px; box-shadow: 0 10px 30px rgba(15, 23, 42, .18); padding: 22px 20px; }
                        </style>
                        <div class="pay-paused" role="status">
                            <div>
                                <h5 class="fw-bold mb-2">Online payment is coming soon</h5>
                                <p class="mb-3 text-muted">We are setting up our Razorpay payment. You cannot pay online yet, and no money will be taken. Please check back soon.</p>
                                <a class="btn btn-outline-primary btn-sm" href="<?= site_url('dashboard') ?>">Back to Dashboard</a>
                            </div>
                        </div>
                        <script>
                            // keyboard users must not reach the blurred controls either
                            document.addEventListener('DOMContentLoaded', function () {
                                document.querySelectorAll('#payment-panel-col > :not(.pay-paused):not(style):not(script)').forEach(function (el) { el.inert = true; });
                            });
                        </script>
                        <?php endif; ?>

                        <div class="alert alert-info py-2 px-3 mb-3" style="font-size:.82rem;" id="agreementNote">
                            <strong>Booking is up to <?= (int) \App\Services\SaleAgreementService::CAP_PERCENT ?>% of the price.</strong>
                            The rest is paid after your agreement for sale is signed and registered (RERA section 13).
                            Payment deadlines start from that day.
                            <a href="<?= site_url('refund') ?>" target="_blank" rel="noopener">Refund policy</a>
                        </div>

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
                            <input type="hidden" name="house_type_id"         id="f_house_type_id">
                            <input type="hidden" name="house_config"          id="f_house_config">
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
                                    <button type="button" class="mp-step-back ms-auto" onclick="backToPick();"><i class="fas fa-arrow-left me-1"></i>Back</button>
                                </div>
                                <div class="card-body plan-steps" id="planStepsBody" data-step="1">
                                    <div class="ps-track" aria-hidden="true">
                                        <span class="ps-dot" data-n="1"><b>1</b> Plan</span><i></i>
                                        <span class="ps-dot" data-n="2"><b>2</b> Details</span><i></i>
                                        <span class="ps-dot" data-n="3"><b>3</b> Discount</span>
                                    </div>
                                    <!-- step 2: what was chosen, with a way back -->
                                    <div class="ps-chosen">
                                        <div><span class="ps-chosen-lbl">Your plan</span><strong id="psPlanName">—</strong></div>
                                        <div class="text-end"><span class="ps-chosen-lbl">Earnest payment</span><strong id="psPayToday">—</strong></div>
                                        <button type="button" class="ps-change" onclick="planStep(1)">Change</button>
                                    </div>

<?= view('partials/plan_engine_js') ?>
<?= view('partials/plan_panel_generic') ?>

                                    <!-- ═══════════════════════════════════
                                         Plan Tabs (NEW)
                                    ═══════════════════════════════════ -->
                                    <div class="plan-tabs" id="plan-tabs-row">
                                        <div class="plan-tab" data-plan="full" onclick="selectPlan('full')" id="plan-tab-full">
                                            <i class="fas fa-money-bill-wave"></i>
                                            <span class="plan-tab-title">Full Payment</span>
                                            <span class="plan-tab-sub" id="plan-tab-full-sub">Book now &middot; clear after agreement</span>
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
                                        <div class="plan-tab" data-plan="milestone" onclick="selectPlan('milestone')" id="plan-tab-milestone" style="display:none">
                                            <i class="fas fa-list-check"></i>
                                            <span class="plan-tab-title" id="plan-tab-milestone-title">Milestone Plan</span>
                                            <span class="plan-tab-sub" id="plan-tab-milestone-sub">Pay in stages</span>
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
                                    <div class="sum-row d-none" id="s_plan_off_row">
                                        <span class="sum-label">Plan discount (<span id="s_plan_off_pct">0</span>%)</span>
                                        <span class="sum-val" style="color:#15803d;" id="s_plan_off_amt">—</span>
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
                                        <span class="label" id="s_net_label">Earnest payment</span>
                                        <span class="val" id="s_net">—</span>
                                    </div>
                                    <div class="text-muted text-center" style="font-size:0.7rem;margin-top:6px;" id="s_net_sub"></div>

                                    <!-- House builder: the GST inside the price, for every plan -->
                                    <div id="hbGstLine" class="hb-gst-line" style="display:none;"></div>

                                    <!-- ═══════════════════════════════════
                                         Plan Detail Panels
                                    ═══════════════════════════════════ -->

                                    <!-- MILESTONE PANEL (built houses) -->
                                    <div class="plan-panel" id="panel-milestone">
                                        <div class="plan-info-box" style="background:#eff6ff;border:1px solid #bfdbfe;">
                                            <div class="pi-title" style="color:#1d4ed8;"><i class="fas fa-list-check me-1"></i><span id="ms_title">Milestone Payment Plan</span></div>
                                            <div class="pi-cols">
                                                <div class="pi-col"><div class="pi-label" id="ms_total_label">Total cost</div><div class="pi-val" style="color:#1d4ed8;" id="ms_total">&mdash;</div></div>
                                                <div class="pi-col"><div class="pi-label">Pay today (stage 1)</div><div class="pi-val" style="color:#1d4ed8;" id="ms_today">&mdash;</div></div>
                                            </div>
                                            <div id="ms_sched" class="mt-2" style="background:#fff;border:1px solid #dbeafe;border-radius:10px;padding:8px 10px;">
                                            <div style="font-size:.8rem;font-weight:700;color:#1d4ed8;"><span id="ms_sched_sum">Payment schedule</span></div>
                                            <table class="w-100 mt-2 ng-stack" style="border-collapse:collapse;font-size:0.78rem;">
                                                <thead><tr style="color:#64748b;text-align:left;">
                                                    <th style="padding:4px 6px;">When</th><th style="padding:4px 6px;">Stage</th>
                                                    <th style="padding:4px 6px;text-align:right;">%</th><th style="padding:4px 6px;text-align:right;">Amount</th>
                                                </tr></thead>
                                                <tbody id="ms_rows"></tbody>
                                            </table>
                                            </div>
                                            <div class="mt-2" id="ms_house_info"></div>
                                            <div class="text-muted mt-2" style="font-size:.72rem;">Stage 1 is paid online now. Each later stage appears on your dashboard with its due date. Construction and rental figures are approximate.</div>
                                        </div>
                                    </div>

                                    <!-- PART PAYMENT PANEL — default active -->
                                    <div class="plan-panel active" id="panel-part">
                                        <div class="plan-info-box" style="background:#fff8e1;border:1px solid #ffe082;">
                                            <div class="pi-title" style="color:#d97706;"><i class="fas fa-hand-holding-usd me-1"></i>Part Payment Plan</div>
                                            <div class="pi-cols">
                                                <div class="pi-col">
                                                    <div class="pi-label">Earnest payment</div>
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
                                            <div id="part-amount-slot" class="mt-3" style="display:none;"></div>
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
                                                        <td style="padding:5px 6px;color:#6c757d;">Interest @ 12% per annum</td>
                                                        <td style="padding:5px 6px;font-weight:700;text-align:right;color:#dc3545;" id="emi_plan_roi">—</td>
                                                    </tr>
                                                    <tr style="border-bottom:1px solid #cde8f5;">
                                                        <td style="padding:5px 6px;color:#6c757d;">Admin Charges <small class="d-block text-muted" style="font-size:0.7rem;" id="emi_plan_feebasis">—</small></td>
                                                        <td style="padding:5px 6px;font-weight:700;text-align:right;color:#d97706;" id="emi_plan_procfee">—</td>
                                                    </tr>
                                                    <tr style="border-bottom:2px solid #0d9ac0;background:#e0f2fe;">
                                                        <td style="padding:7px 6px;color:#0c4a6e;font-weight:700;">Total Balance <small class="d-block text-muted" style="font-size:0.7rem;font-weight:400;">Balance + Interest + Admin</small></td>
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
                                                <li>Balance Amount = Net Investment − Down Payment. Interest = Balance × 12%.</li> -->
                                                <li>Total Balance = Balance + Interest + Admin Charges. Repaid in <strong>12 equal monthly instalments</strong>.</li>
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
                                                            onclick="fullPayEverything()">Pay maximum</button>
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
                                                        <td style="padding:5px 6px;color:#6c757d;">Code Discount</td>
                                                        <td style="padding:5px 6px;font-weight:700;text-align:right;color:#6f42c1;" id="full_roi">&mdash;</td>
                                                    </tr>
                                                    <tr style="border-bottom:1px solid #a5d6a7;display:none;" id="full_plan_off_row">
                                                        <td style="padding:5px 6px;color:#6c757d;">Plan Discount</td>
                                                        <td style="padding:5px 6px;font-weight:700;text-align:right;color:#15803d;" id="full_plan_off">&mdash;</td>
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
                                                <li>The balance must be cleared within <strong><span class="full-days-txt">7</span> days</strong> of your agreement for sale being recorded.</li>
                                                <li>TDS is paid separately by you as a self-assessment &mdash; it is never added to or deducted from these payments.</li>
                                            </ul>
                                        </div>
                                        <div class="blink-warning mt-2"><i class="fas fa-exclamation-triangle me-1"></i>Beyond <span class="full-days-txt">7</span> days after the agreement a penalty of 1% per day accrues on the unpaid balance</div>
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

                                    <!-- Charges paid at registry: below the plan's own schedule -->
                                    <div id="registry-charges" class="mt-2" style="display:none;"></div>

                                    <!-- ═══════════════════════════════════
                                         Discount Codes (available for ALL plans)
                                    ═══════════════════════════════════ -->
                                    <div class="discount-wrap">
                                        <div class="section-title">Apply Discount</div>
                                        <div class="discount-input-row roi-field-wrap d-none">
                                            <label id="roi-label" style="color:#6f42c1;">
                                                <i class="fas fa-chart-line me-1"></i><span id="roi-label-text">Discount Code</span>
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

                                    <!-- step 1: on to the chosen plan's details -->
                                    <button class="btn-proceed-payment ps-next" type="button" id="btnPlanNext" onclick="planStep(2)">
                                        Continue <span id="psNextPlan"></span> <i class="fas fa-arrow-right ms-2"></i>
                                    </button>

                                    <!-- step 2: on to discounts -->
                                    <div class="ps-nav ps-to-discount">
                                        <button type="button" class="ps-back" onclick="planStep(1)"><i class="fas fa-arrow-left me-1"></i>Back</button>
                                        <button class="btn-proceed-payment" type="button" onclick="planStep(3)">Continue to discount <i class="fas fa-arrow-right ms-2"></i></button>
                                    </div>

                                    <!-- Proceed to Payment button (step 3) -->
                                    <div class="ps-nav ps-to-pay">
                                        <button type="button" class="ps-back" onclick="planStep(2)"><i class="fas fa-arrow-left me-1"></i>Back</button>
                                        <button class="btn-proceed-payment" type="button" id="btn-proceed-to-payment" onclick="proceedToPayment()">
                                            <i class="fas fa-arrow-right me-2"></i>Proceed to Payment
                                        </button>
                                    </div>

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
                                    <i class="mdi mdi-shield-half-full text-primary" style="font-size:0.8rem;"></i>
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
                                                <i class="mdi mdi-shield-half-full"></i>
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
                                    <div class="tc-scroll-hint" id="tc-scroll-hint" role="note"><span class="tc-hint-i" aria-hidden="true">i</span><span class="tc-hint-text">Please scroll down this box to read the Terms &amp; Conditions</span></div>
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
                                            View Terms &amp; Conditions
                                        </a>
                                    </div>
                                    <div id="tc-hint" class="text-muted small mb-1" style="font-size:0.72rem;">
                                        <i class="fas fa-arrow-down me-1"></i>Please scroll to the bottom of the terms above to enable acceptance.
                                    </div>
                                    <div class="form-check terms-check-wrap mb-2">
                                        <input class="form-check-input" type="checkbox" id="terms-check" disabled>
                                        <label class="form-check-label" for="terms-check">I accept the Terms &amp; Conditions.</label>
                                    </div>
                                    <!-- P1-3: explicit project confirmation before payment -->
                                    <div class="form-check terms-check-wrap mb-3" id="confirm-project-wrap">
                                        <input class="form-check-input" type="checkbox" id="confirm-project"
                                               onchange="syncActionButtonsToTcState();">
                                        <label class="form-check-label" for="confirm-project">
                                            Buying in <strong id="confirm-project-name">this project</strong>.
                                        </label>
                                    </div>
                                </div>

                                <!-- ─── Panel: Online Payment (gateway) ─────────── -->
                                <div class="pay-mode-panel" id="pay-panel-gateway">
                                    <div class="pg-box">
                                        <div class="pg-logo">
                                            <i class="mdi mdi-shield-half-full"></i>
                                        </div>
                                        <div class="pg-title">Secure Online Payment</div>
                                        <div class="pg-subtitle">Pay instantly using Cards, UPI, Net Banking &amp; Wallets</div>
                                        <div class="blink-warning mt-2"><i class="fas fa-exclamation-triangle me-1"></i><span>Credit Card EMI also available<span class="d-none d-sm-inline"> on Payment Gateway</span></span></div>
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
                <!-- This purchase's terms, copied from the box on the Make Payment card when the popup opens -->
                <div id="termsModalPurchase" style="font-size:.86rem;line-height:1.6;"></div>
                <h6 class="fw-bold mt-3 mb-2">General terms</h6>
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

<script>
// "View Terms & Conditions": the popup shows the whole of this purchase's terms (plan summary + every clause in the
// box), not just the general list, so nothing has to be read through the small scrolling box.
document.getElementById('termsModal')?.addEventListener('show.bs.modal', function () {
    const src  = document.getElementById('tc-scroll');
    const dest = document.getElementById('termsModalPurchase');
    if (!src || !dest) return;
    dest.innerHTML = src.innerHTML.replace(/\s*Please scroll to the bottom of the terms below to enable acceptance\./, '');
});
</script>
<?= view('layouts/offcanvas'); ?>
<script src="<?=site_url("assets/js/vendor.min.js")?>"></script>
<script src="<?=site_url("assets/js/app.js?v=20261026")?>"></script>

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

// ── Broker hold: keep the chosen plot for 48 hours (Property › Hold Properties lists them) ──
function brokerHoldWhen(s) {
    const d = new Date(String(s).replace(' ', 'T'));
    return isNaN(d) ? s : d.toLocaleString('en-IN', { day: '2-digit', month: 'short', hour: '2-digit', minute: '2-digit' });
}
// The hold popup: a question (resolves true on "Yes") or, with ackOnly, a message with one OK button.
function holdPopup({ kind = 'ask', title = '', html = '', yes = 'OK', no = 'Cancel', ackOnly = false }) {
    const svg = {
        ask: '<path d="M18 11V6a2 2 0 0 0-4 0M14 10V4a2 2 0 0 0-4 0v2M10 10.5V6a2 2 0 0 0-4 0v8"/><path d="M18 8a2 2 0 1 1 4 0v6a8 8 0 0 1-8 8h-2c-2.8 0-4.5-.86-5.99-2.34l-3.6-3.6a2 2 0 0 1 2.83-2.82L7 15"/>',
        ok:  '<polyline points="20 6 9 17 4 12"/>',
        err: '<circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>'
    }[kind];
    return new Promise(resolve => {
        const back = document.createElement('div');
        back.className = 'hp-back';
        back.setAttribute('role', 'dialog');
        back.setAttribute('aria-modal', 'true');
        back.innerHTML = '<div class="hp-box"><div class="hp-ico ' + kind + '"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + svg + '</svg></div>'
            + '<h5></h5><p></p><div class="hp-acts">' + (ackOnly ? '' : '<button type="button" class="hp-no"></button>') + '<button type="button" class="hp-yes"></button></div></div>';
        back.querySelector('h5').textContent = title;
        back.querySelector('p').innerHTML = html;
        back.querySelector('.hp-yes').textContent = yes;
        if (!ackOnly) back.querySelector('.hp-no').textContent = no;
        const done = v => { back.remove(); document.removeEventListener('keydown', key); resolve(v); };
        const key = e => { if (e.key === 'Escape') done(false); };
        back.addEventListener('click', e => {
            if (e.target === back || e.target.classList.contains('hp-no')) done(false);
            else if (e.target.classList.contains('hp-yes')) done(true);
        });
        document.addEventListener('keydown', key);
        document.body.appendChild(back);
        back.querySelector(ackOnly ? '.hp-yes' : '.hp-no').focus();
    });
}
function syncBrokerHold() {
    const btn = document.getElementById('btnBrokerHold');
    if (!btn) return;
    const opt  = document.getElementById('plot_no_sel')?.selectedOptions?.[0];
    const id   = opt ? opt.value : '';
    const held = opt ? (opt.getAttribute('data-held') || '') : '';
    const note = document.getElementById('brokerHoldNote');
    btn.classList.toggle('d-none', !id || !!held);
    note.classList.toggle('d-none', !held);
    if (held) note.innerHTML = '<span class="hn-text"><i class="fas fa-hand-paper me-1"></i>On hold for you until <strong>' + brokerHoldWhen(held) + '</strong></span>'
        + '<a class="hn-btn" href="<?= site_url('properties/held') ?>">Hold Properties <span aria-hidden="true">›</span></a>';
}
async function brokerHold() {
    const btn = document.getElementById('btnBrokerHold');
    const opt = document.getElementById('plot_no_sel')?.selectedOptions?.[0];
    if (!btn || !opt || !opt.value) return;
    const what = (window.IS_HOUSING ? 'house ' : 'plot ') + (opt.getAttribute('data-no') || '');
    const esc = t => String(t).replace(/[&<>"]/g, c => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;'}[c]));
    const sure = await holdPopup({
        kind: 'ask', title: 'Put ' + what + ' on hold?',
        html: 'It is kept for you for <strong><?= \App\Models\ProjectPlotModel::BROKER_HOLD_HOURS ?> hours</strong> and nobody else can buy it. '
            + 'You can hold up to <?= \App\Models\ProjectPlotModel::BROKER_HOLD_MAX ?> at a time and release it any time.',
        yes: 'Yes, hold it', no: 'No'
    });
    if (!sure) return;
    const csrf = document.querySelector('input[name^="csrf_"]');
    const fd = new FormData();
    fd.append('project_id', window.SELECTED_PROJECT_ID || '');
    fd.append('plot_id', opt.value);
    if (csrf) fd.append(csrf.name, csrf.value);
    btn.disabled = true;
    try {
        const r = await (await fetch('<?= site_url('properties/hold') ?>', { method: 'POST', body: fd, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } })).json();
        if (r.csrf && csrf) document.querySelectorAll('input[name="' + r.csrf.name + '"]').forEach(i => i.value = r.csrf.hash);
        if (r.ok) {
            opt.setAttribute('data-held', r.held_until);
            if (!/on hold for you/.test(opt.textContent)) opt.textContent += ' · on hold for you';
            syncBrokerHold();
        }
        await holdPopup({
            kind: r.ok ? 'ok' : 'err', ackOnly: true, yes: 'OK',
            title: r.ok ? 'On hold for you' : 'Could not put this on hold',
            html: esc(r.message || '') + (r.ok ? '<br>See it under <a href="<?= site_url('properties/held') ?>">Hold Properties</a>.' : '')
        });
    } catch (e) {
        await holdPopup({ kind: 'err', ackOnly: true, yes: 'OK', title: 'Network error', html: 'Please try again.' });
    } finally {
        btn.disabled = false;
    }
}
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
window.PLOT_EFFECTIVE  = 0;   // effective ₹/sq.yd (list - inaugural discount)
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
// The chosen plan's own % off the total (Payment Plans › "% off"), on top of any Discount code / credit note.
// The server adds the same figure itself (PlanCatalogueService::purchasePercentOff); this only keeps the page in step.
function planPctOff(code) {
    const set = typeof planRuleSet === 'function' ? planRuleSet() : null;
    return Number(((set && set.percent_off) || {})[code || selectedPlan] || 0);
}
function planOff() {
    return paymentType === 'registration' ? 0 : Math.round(masterGross * planPctOff() / 100 * 100) / 100;
}
// "2% OFF" on every plan tab whose plan has its own % off (built-in and the admin's own tabs).
function markPlanOffBadges() {
    document.querySelectorAll('.plan-tab[id^="plan-tab-"]').forEach(tab => {
        tab.querySelector('.plan-off-badge')?.remove();
        const pct = planPctOff(tab.id.slice('plan-tab-'.length));
        if (pct > 0) tab.insertAdjacentHTML('afterbegin', '<span class="plan-off-badge">' + (+pct.toFixed(2)) + '% OFF</span>');
    });
}
let couponDiscount  = 0;

// Cached Discount code data after a successful applyRoi(). Holds the headline %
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
// Houses: their own Full Payment + Milestone plans (Settings > Payment Plans > Houses), read when a house is bought.
window.PLAN_RULES_HOUSING = <?= json_encode($planRulesHousing ?? [], JSON_UNESCAPED_SLASHES) ?>;
window.PLAN_RULES_RENTAL  = <?= json_encode($planRulesRental ?? [], JSON_UNESCAPED_SLASHES) ?>;
window.PLAN_RULES_SHOP    = <?= json_encode($planRulesShop ?? [], JSON_UNESCAPED_SLASHES) ?>;
// A shop plot (land) takes the project's Shop plans when it has any, as the server decides (PurchaseGuard::planKind);
// every other plot the plot plans.
function plotRuleSet(projectId) {
    const shop = (window.PLAN_RULES_SHOP || {})[projectId];
    const opt  = document.getElementById('plot_no_sel')?.selectedOptions?.[0];
    const isShop = window.SELECTED_CATEGORY === 'shop' || (opt && opt.getAttribute('data-kind') === 'shop');
    if (isShop && shop && shop.plans && (shop.configured || Object.keys(shop.plans).length)) return shop;
    return (window.PLAN_RULES || {})[projectId];
}
// A house sold as a Commercial Building (plot kind 'shop') takes the project's Rental plans when it has any,
// as the server decides (PurchaseGuard::planKind); every other house the House plans.
function houseRuleSet(projectId) {
    const opt = document.getElementById('plot_no_sel')?.selectedOptions?.[0];
    const rental = (window.PLAN_RULES_RENTAL || {})[projectId];
    if (opt && opt.getAttribute('data-kind') === 'shop' && rental && rental.plans && (rental.configured || Object.keys(rental.plans).length)) return rental;   // as PurchaseGuard::planKind
    return (window.PLAN_RULES_HOUSING || {})[projectId];
}
// The plan set this purchase uses (plots, houses or rental), and the admin's own plans in it (not the built-in five).
const BUILTIN_PLANS = ['full', 'part', 'emi', '90day', 'milestone'];
function planRuleSet() {
    const pid = window.SELECTED_PROJECT_ID;
    return window.IS_HOUSING ? houseRuleSet(pid) : plotRuleSet(pid);
}
function customPlanRule(code) {
    code = code || (typeof selectedPlan !== 'undefined' ? selectedPlan : '');
    if (!code || BUILTIN_PLANS.includes(code)) return null;
    const set = planRuleSet();
    return (set && set.plans && set.plans[code]) || null;
}
window.planRuleSet = planRuleSet;
window.customPlanRule = customPlanRule;
// Today's figure for the admin's own plan, from its terms (the server quotes the same: PaymentController).
function customPlanQuote(rule) {
    const dp = rule.down_payment || {};
    const quoted = window.PlanEngine.quote(rule, {
        gross: masterGross, qty: masterSoldUnits, roi_discount: roiDiscount + planOff(), coupon_discount: couponDiscount,
        member_amount: (typeof fullAmount !== 'undefined' && fullAmount > 0) ? fullAmount : (dp.type === 'member_choice' ? (dp.min || 0) : 0),
        tds_exempt: true
    });
    if (window.BOOKING_NOW) quoted.payable_today = Math.max(0, window.BOOKING_NOW - couponDiscount);
    return quoted;
}
// Projects booked at a share of the plot price (project setting booking_percent), keyed by project.
window.BOOKING_PCT = <?= json_encode((object) ($bookingPercents ?? []), JSON_UNESCAPED_SLASHES) ?>;
window.BOOKING_NOW = null;
// That figure replaces the plans' own first amounts for a residential plot; the server charges the same.
function applyBooking(projectId) {
    window.BOOKING_NOW = null;
    const pct  = Number((window.BOOKING_PCT || {})[projectId]) || 0;
    const rate = safeNum(document.getElementById('unit_cost')?.value);
    if (!pct || window.IS_HOUSING || window.SELECTED_CATEGORY === 'shop' || !(masterSoldUnits > 0) || !(rate > 0)) return;
    const b = Math.round(masterSoldUnits * rate * pct / 100);
    window.BOOKING_NOW = window.MS_BOOKING = PLAN90_INITIAL = FULL_MIN_FIRST = b;
    partBrackets = [[null, b]];
    emiBrackets  = [[null, b]];
    FULL_FIXED_FIRST = null;
    if (PART_MIN > 0) PART_MIN = b;
}
window.MS_BOOKING = null;   // house Milestone / plot Staged plan: admin-set booking amount paid online (null = stage 1's own share)
window.PLOT_STAGED_BOOKING = <?= json_encode((object) ($plotStagedBooking ?? []), JSON_UNESCAPED_SLASHES) ?>;

// PHASE 3b: per project, whether plans are rendered from terms or from the four
// hand-written panels. Set when a project is chosen, since the answer differs
// per project while both paths exist.
window.PLAN_GENERIC_RENDER_MAP = <?= json_encode($planGenericRender ?? [], JSON_UNESCAPED_SLASHES) ?>;
window.PLAN_GENERIC_RENDER     = false;

// Show whichever of the two plan UIs this project uses. Only one is ever in the
// document, so nothing downstream sees both sets of ids.
function applyPlanRenderMode(projectId) {
    // Houses always use the Full Payment / Milestone panels; the term-built panels know only the plot plans.
    window.PLAN_GENERIC_RENDER = !window.IS_HOUSING && !!(window.PLAN_GENERIC_RENDER_MAP || {})[projectId];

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
let FULL_FIXED_FIRST = null;   // 'full' with "A fixed amount": exactly this is paid online today (rest later)
let FULL_DAYS       = 7;       // days to clear what is left after today's payment (plan's overdue window)

// Brackets are [upper bound inclusive, amount]; a null bound means "and above".
function bracketAmount(brackets, qty) {
    for (const pair of (brackets || [])) {
        const upto = pair[0], amount = pair[1];
        if (upto === null || qty <= upto) return amount;
    }
    return 0;
}

const partInitialPayment = (qty) => bracketAmount(partBrackets, qty);
// Part Payment set to "the member chooses": at least PART_MIN, as much more as they like (up to the total).
let PART_MIN = 0;   // 0 = the fixed amount / quantity bands above
const partChoice  = () => PART_MIN > 0;
const partCap     = () => Math.max(0, Math.round(masterGross - roiDiscount - planOff()));   // the credit note comes off today separately
const partInitial = () => partChoice()
    ? Math.min(Math.max(fullAmount > 0 ? fullAmount : PART_MIN, Math.min(PART_MIN, partCap())), partCap(), RZP_MAX_TXN)
    : partInitialPayment(masterSoldUnits);

// Read the chosen project's rules into the values above. Called on project
// selection; a project with no catalogue rows keeps the defaults.
function applyPlanRules(projectId) {
    // A house reads the house plans; everything else the plot plans. Called again once the category is known.
    const houseSet = houseRuleSet(projectId);
    const useHouse = !!window.IS_HOUSING && houseSet && houseSet.plans && Object.keys(houseSet.plans).length;
    const set = useHouse ? houseSet : plotRuleSet(projectId);
    const msDp = useHouse && houseSet.plans.milestone ? houseSet.plans.milestone.down_payment : null;
    window.MS_BOOKING = useHouse
        ? ((msDp && msDp.type === 'fixed' && Number(msDp.amount) > 0) ? Number(msDp.amount) : null)
        : (Number((window.PLOT_STAGED_BOOKING || {})[projectId]) > 0 ? Number(window.PLOT_STAGED_BOOKING[projectId]) : null);
    if (!set || !set.plans) return;
    FULL_MIN_FIRST = 91000;   // the default, so a house's minimum never carries over to a plot (overridden below)
    PLAN90_INITIAL = 91000;   // likewise: a booking figure from another plot never carries over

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
    PART_MIN = (p.part && p.part.down_payment && p.part.down_payment.type === 'member_choice') ? (Number(p.part.down_payment.min) || 0) : 0;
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
    FULL_FIXED_FIRST = null; FULL_DAYS = 7;
    if (p.full && p.full.down_payment && typeof p.full.down_payment.min === 'number') {
        FULL_MIN_FIRST = p.full.down_payment.min;
    }
    // "A fixed amount": the admin's figure is today's online payment (e.g. ₹91,000), the rest is paid later.
    if (p.full && p.full.down_payment && p.full.down_payment.type === 'fixed' && Number(p.full.down_payment.amount) > 0) {
        FULL_FIXED_FIRST = Number(p.full.down_payment.amount);
        FULL_MIN_FIRST   = FULL_FIXED_FIRST;
    }
    // The admin's "Rest due within (days)" for the plan; penalties use the same figure, saved with the sale
    // (PenaltyService::windowDaysForSale), so what the member is told and what is charged agree.
    if (p.full && Number(p.full.overdue_window_days) > 0) FULL_DAYS = Number(p.full.overdue_window_days);

    // The plans' own names and captions on the built-in tabs (e.g. "DPA" instead of "Full Payment").
    Object.keys(p).forEach(function (code) {
        const title = document.querySelector('#plan-tab-' + code + ' .plan-tab-title');
        if (title && p[code].label) title.textContent = p[code].label;
    });

    // Every plan the project offers, not a fixed four. This loop named the
    // four codes the site launched with, so a plan added since had no entry in
    // planMinQty -- and planEligible() refuses a plan it has no minimum for.
    // The plan existed, priced correctly and was returned by the catalogue; it
    // simply never appeared, at any quantity.
    // Only the plans this set offers: a plan the admin disabled or deleted must not keep a default minimum
    // (that left its tab on screen).
    planMinQty = {};
    planMaxQty = {};
    Object.keys(p).forEach(function (code) {
        planMinQty[code] = (p[code].min_qty === null || p[code].min_qty === undefined) ? 1 : p[code].min_qty;
        planMaxQty[code] = (p[code].max_qty === undefined) ? null : p[code].max_qty;
    });

    applyBooking(projectId);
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
    if (fullTabSub) fullTabSub.textContent = 'Book now · rest after agreement';   // the amount depends on discounts: shown below
    document.querySelectorAll('.full-days-txt').forEach(el => { el.textContent = FULL_DAYS; });
    // a caption the admin set wins over the derived one
    const rs = typeof planRuleSet === 'function' ? planRuleSet() : null;
    Object.entries((rs && rs.plans) || {}).forEach(function ([code, pl]) {
        const subEl = document.querySelector('#plan-tab-' + code + ' .plan-tab-sub');
        if (subEl && pl.subtitle) subEl.textContent = pl.subtitle;
    });

    const msTabSub = document.getElementById('plan-tab-milestone-sub');
    if (msTabSub) msTabSub.textContent = (window.MS_BOOKING > 0) ? money(window.MS_BOOKING) + ' booking · rest in stages' : 'Pay in stages';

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

const fullTotalPayable = () => Math.max(0, Math.round(masterGross - roiDiscount - planOff() - couponDiscount));
// RERA section 13: a booking takes at most 10% of the price; the rest opens with the registered agreement.
// The server applies the same limit (SaleAgreementService::cap).
const agreementCap     = () => Math.floor(Math.round(fullTotalPayable() * <?= (int) \App\Services\SaleAgreementService::CAP_PERCENT ?>) / 100);
const fullMinFirst     = () => Math.min(FULL_MIN_FIRST, fullTotalPayable(), agreementCap());
// Most the member may pay online today: the admin's fixed amount, or (member's choice) the total —
// never above the gateway's per-transaction limit; the rest is cleared later from Pay Now (NEFT / UPI).
const fullMaxFirst     = () => FULL_FIXED_FIRST
    ? fullMinFirst()
    : Math.max(fullMinFirst(), Math.min(fullTotalPayable(), agreementCap(), RZP_MAX_TXN));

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
//   Total Balance   = Balance + Interest + Admin   ← repaid via 12 EMIs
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

const emiNetGross   = () => Math.max(0, masterGross - roiDiscount - planOff() - couponDiscount);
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
// Discounts (Code Discount + Credit Note) reduce Net Investment → reduce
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
    const card = document.querySelector('.mp-proj-card[data-project-id="' + id + '"]');
    const types = ((card && card.getAttribute('data-types')) || '').split(',').filter(Boolean);
    if (types.length > 1) {                    // a project that sells more than one kind: ask which first
        window.PENDING_PROJECT_ID = id;
        // only the kinds this project sells (its Project Type ticks)
        document.querySelectorAll('#typeChooser .cat-card').forEach(c => {
            (c.parentElement || c).classList.toggle('d-none', types.indexOf(c.getAttribute('data-cat')) === -1);
        });
        const sub = document.getElementById('typeChooserSub');
        if (sub) sub.textContent = (card.getAttribute('data-project-name') || 'This project') + ' offers ' + (types.length === 2 ? 'both' : 'these') + '. Choose what you would like to buy.';
        document.getElementById('projectChooser')?.classList.add('d-none');
        document.getElementById('typeChooser')?.classList.remove('d-none');
        return;
    }
    openProject(id, types[0] || '');
}

// Category chosen for the project picked above.
function selectCategory(cat) {
    const id = window.PENDING_PROJECT_ID || 0;
    document.getElementById('typeChooser')?.classList.add('d-none');
    if (id) openProject(id, cat);
}

// Lock in project + category, then load pricing / availability.
window.SELECTED_CATEGORY = '';
function openProject(id, cat) {
    window.SELECTED_CATEGORY = cat || '';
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
    const both = card && (card.getAttribute('data-types') || '').indexOf(',') !== -1;
    if (hn) hn.textContent = name + (both && cat ? ' · ' + ({ housing: 'Housing', shop: 'Shop' }[cat] || 'Plot') : '');
    document.getElementById('changeCategoryBtn')?.classList.toggle('d-none', !both);
    setPurchaseTitle(cat);

    document.getElementById('projectChooser')?.classList.add('d-none');
    document.getElementById('projectHeader')?.classList.remove('d-none');

    loadProject(id);   // fetches this project's live price/availability
}

// Page heading follows what is being bought: "Purchase" until a category is chosen.
function setPurchaseTitle(cat) {
    const label = cat === 'housing' ? 'Purchase Housing' : (cat === 'plot' ? 'Purchase Plot' : (cat === 'shop' ? 'Purchase Shop' : 'Purchase'));
    const h = document.getElementById('purchasePageTitle');
    if (h) h.textContent = label;
    document.title = document.title.replace(/^(Purchase( Plot| Housing)?)(?= \||$)/, label);
    document.querySelectorAll('.ng-top-title').forEach(function (n) { n.textContent = label; });
}

// Back to the Plot / Housing choice of the project currently open.
function changeCategory() {
    const id = window.SELECTED_PROJECT_ID;
    changeProject();
    if (id) selectProject(id);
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
    setV('f_plot_id', ''); setV('f_plot_no', ''); setV('f_house_type_id', '');

    // Clear both confirmation gates so nothing carries over.
    const _pc = document.getElementById('confirm-project'); if (_pc) _pc.checked = false;
    const _tc = document.getElementById('terms-check');     if (_tc) _tc.checked = false;
    if (typeof syncActionButtonsToTcState === 'function') syncActionButtonsToTcState();

    document.getElementById('projectHeader')?.classList.add('d-none');
    document.getElementById('projectDetailPanel')?.classList.add('d-none');   // the project's location card belongs to the open project only
    document.getElementById('purchaseUnitsCard')?.classList.add('d-none');
    document.getElementById('SoldOut')?.classList.add('d-none');
    window.SELECTED_CATEGORY = '';
    window.PENDING_PROJECT_ID = 0;
    setPurchaseTitle('');
    document.getElementById('typeChooser')?.classList.add('d-none');
    document.getElementById('projectChooser')?.classList.remove('d-none');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// On load: reveal the shell, then auto-select (1 project) / preselect (?project=)
// / show the chooser (multiple projects).
function deepLoaderDone() { document.getElementById('deepLoader')?.remove(); }
function initProjectSelection() {
    jQuery('#page-loader').hide();
    jQuery('#main-content').fadeIn();

    const openCards = Array.from(document.querySelectorAll('#projectChooser .mp-proj-card:not(.is-soldout)'));
    if (openCards.length === 0) return;   // e.g. broker registration-first page (no chooser)

    const qs  = new URLSearchParams(window.location.search);
    const pre = parseInt(qs.get('project')) || 0;
    // From Hold Properties: this plot, at the payment plan (?cat=plot|housing&size=<sq.yd or house type>&plot=<id>).
    const deepPlot = parseInt(qs.get('plot')) || 0;
    if (deepPlot) window.__deepPlot = { size: qs.get('size') || '', plot: deepPlot, pick: qs.get('pick') === '1' };   // pick=1 (broker Inventory): open the plot dialog with it chosen
    if (deepPlot && pre && qs.get('pick') === '1') {
        // the layout loads alongside the project and plot calls, not after them; a loader covers the wait
        window.PLOT_GRID_P = { [pre]: fetch('<?= site_url("properties/plotgrid/") ?>' + pre, { credentials: 'same-origin' }).then(r => r.json()).then(j => j.plots || []).catch(() => []) };
        const ld = document.createElement('div');
        ld.id = 'deepLoader';
        ld.innerHTML = '<div style="background:#fff;border-radius:14px;padding:18px 26px;display:flex;align-items:center;gap:12px;box-shadow:0 20px 60px rgba(15,23,42,.3);font-weight:600"><span class="spinner-border spinner-border-sm text-primary"></span>Opening plot…</div>';
        ld.style.cssText = 'position:fixed;inset:0;z-index:2147482999;background:rgba(15,23,42,.45);display:flex;align-items:center;justify-content:center';
        document.body.appendChild(ld);
        setTimeout(deepLoaderDone, 20000);   // never leave it up if a step fails quietly
    }
    // The project cards show even when only one project is open, so the buyer always sees what they are buying into.
    if (pre &&document.querySelector('#projectChooser .mp-proj-card[data-project-id="' + pre + '"]:not(.is-soldout)')) {
        const cat = qs.get('cat');
        if (deepPlot && ['plot', 'housing', 'shop'].includes(cat)) openProject(pre, cat); else selectProject(pre);
    } else {
        document.getElementById('projectChooser')?.classList.remove('d-none');
    }
}

// ── PLOT-2: plot picker (for project_type = 'plot', e.g. Nova Grid) ───────────
function renderPlotMode(res) {
    window.IS_PLOT_PROJECT = true;
    window.IS_HOUSING  = window.SELECTED_CATEGORY ? (window.SELECTED_CATEGORY === 'housing') : (res.project_type === 'housing');
    // House builder: the buyer picks a plot like any plot, then designs the house on it (hbPanel)
    window.HB = (window.IS_HOUSING && res.house_builder && res.house_builder.enabled) ? res.house_builder : null;
    hbReset();
    // Now that plot vs house is known: the matching plan set and panels.
    applyPlanRules(window.SELECTED_PROJECT_ID);
    applyPlanRenderMode(window.SELECTED_PROJECT_ID);
    window.HOUSE_TYPES = window.IS_HOUSING ? (Array.isArray(res.house_types) ? res.house_types : []) : [];
    window.MILESTONES  = window.IS_HOUSING ? (Array.isArray(res.milestones) ? res.milestones : []) : (Array.isArray(res.plot_stages) ? res.plot_stages : []);
    window.PROJECT_CHARGES = { edc: safeNum(res.edc_per_sqyd), maint: safeNum(res.maintenance_amount), maintSq: safeNum(res.maintenance_per_sqyd), maintLabel: res.maintenance_label || '',
                               plcS: safeNum(res.plc_single_percent), plcD: safeNum(res.plc_double_percent), plcT: safeNum(res.plc_triple_percent),
                               extra: (() => { try { return JSON.parse(res.extra_charges || '[]') || []; } catch (e) { return []; } })(),
                               chargesFor: res.charges_for === undefined || res.charges_for === null ? null : String(res.charges_for).split(',').filter(Boolean) };
    const _mt = document.getElementById('plan-tab-milestone-title'); if (_mt) _mt.textContent = window.IS_HOUSING ? 'Milestone Plan' : 'Staged Plan';
    const _mp = document.getElementById('ms_title'); if (_mp) _mp.textContent = window.IS_HOUSING ? 'Milestone Payment Plan' : 'Staged Payment Plan (shares of the basic cost)';
    const _ml = document.getElementById('ms_total_label'); if (_ml) _ml.textContent = window.IS_HOUSING ? 'Total cost' : 'Basic cost';
    window.SHOP_RATE = safeNum(res.shop_rate_per_sqyd);   // shop plots (commercial land); 0 = the same BSP
    const shopRate = window.SELECTED_CATEGORY === 'shop' && window.SHOP_RATE > 0;   // Shop: the shop rate is the BSP shown
    const eff  = shopRate ? Math.round(window.SHOP_RATE) : safeNum(res.current_value_raw ?? res.unit_base_price);
    const list = shopRate ? eff : safeNum(res.list_unit_price ?? eff);
    const off  = shopRate ? 0 : safeNum(res.launch_discount_per_unit ?? Math.max(0, list - eff));
    window.PLOT_EFFECTIVE = eff; window.PLOT_LIST = list;

    const title = document.getElementById('unitsCardTitle');
    if (title) title.innerHTML = window.HB ? '<i class="fas fa-house me-2"></i>Choose a Plot for Your House' : window.IS_HOUSING
        ? '<i class="fas fa-house me-2"></i>Select Your House'
        : (window.SELECTED_CATEGORY === 'shop' ? '<svg class="ic-store me-2" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l1.6-5h14.8L21 9"/><path d="M3 9h18v1.2a3 3 0 0 1-6 0 3 3 0 0 1-6 0 3 3 0 0 1-6 0z"/><path d="M5 12.5V20h14v-7.5"/><path d="M10 20v-5h4v5"/></svg>Select Your Shop' : '<i class="fas fa-map-location-dot me-2"></i>Select Your Plot');
    document.querySelectorAll('#plotListPicker label').forEach(function (l, i) {
        l.textContent = HT() ? (i === 0 ? 'Choose a House Plan' : 'House Number') : (i === 0 ? 'Plot Size' : 'Plot Number');
        if (i === 1) l.classList.add('d-none');      // the plot / house is picked in a popup
    });
    document.getElementById('plot_no_sel')?.classList.add('d-none');
    document.getElementById('housePicker')?.classList.remove('d-none');
    const hpl = document.getElementById('housePickerLabel');
    if (hpl) hpl.textContent = HT() ? 'View floor plan & choose your house' : 'Choose your plot on the layout';
    document.getElementById('housePickedCard')?.classList.add('d-none');
    document.querySelector('#plotModeBlock > .unit-price-display')?.classList.toggle('d-none', HT());
    document.getElementById('unitModeBlock')?.classList.add('d-none');
    document.getElementById('plotModeBlock')?.classList.remove('d-none');

    const listEl = document.getElementById('plot_list_price');
    if (listEl) listEl.textContent = (list > eff) ? ('₹' + list.toLocaleString('en-IN')) : '';
    document.getElementById('plot_eff_price').textContent = eff.toLocaleString('en-IN');
    document.getElementById('plot_off_line').textContent = (off > 0)
        ? ('Inaugural discount ₹' + off.toLocaleString('en-IN') + '/sq.yd applied') : '';

    // unit_cost drives calculateTotal + masterGross (qty × unit_cost).
    document.getElementById('unit_cost').value = eff;

    const sizes = HT() ? window.HOUSE_TYPES : (Array.isArray(res.plot_sizes) ? res.plot_sizes : []);
    const sizeSel = document.getElementById('plot_size_sel');
    if (!sizes.length) {
        const so = document.getElementById('SoldOut');
        if (so) {
            const h = so.querySelector('h5'); const t = so.querySelector('p');
            if (h) h.textContent = HT() ? 'Houses are not open yet' : 'No plots available';
            if (t) t.textContent = HT() ? 'This project is not offering houses right now. Please check back soon.' : 'There are no plots on sale in this project right now. Please check back soon.';
        }
        document.getElementById('SoldOut')?.classList.remove('d-none');
        document.getElementById('purchaseUnitsCard')?.classList.add('d-none');
        return;
    }
    document.getElementById('SoldOut')?.classList.add('d-none');
    // Units card visible to all members (incl. unverified brokers); the
    // purchase action is gated on verification in proceedToPayment().
    document.getElementById('purchaseUnitsCard')?.classList.remove('d-none');

    // nothing chosen until the buyer picks: a prompt first (Choose your Plot / House / Shop)
    const choosePrompt = 'Choose your ' + (HT() ? 'House' : (window.SELECTED_CATEGORY === 'shop' ? 'Shop' : 'Plot'));
    sizeSel.innerHTML = `<option value="" selected>${choosePrompt}</option>` + (HT()
        ? sizes.map(h => `<option value="${h.id}" data-size="${h.size}" data-rate="${h.rate}" data-total="${safeNum(h.total)}">${h.name} · ${h.size} sq. yd · ₹${safeNum(h.total).toLocaleString('en-IN')}</option>`).join('')
        : sizes.map(s => {
            const sz = Math.round(safeNum(s.size_value));
            return `<option value="${sz}">${sz} sq. yd</option>`;
        }).join(''));
    buildSizePicker();
    const deep = window.__deepPlot;
    if (deep) {   // opened from Hold Properties: that size, then that plot (preselected like a map pick), then the plan
        window.__deepPlot = null;
        if (!(deep.size && Array.from(sizeSel.options).some(o => o.value === String(deep.size)))) deepLoaderDone();
        if (deep.size && Array.from(sizeSel.options).some(o => o.value === String(deep.size))) {
            sizeSel.value = String(deep.size);
            if (deep.pick) { window.__gridPick = deep.plot; window.__gridOpen = true; }
            else { window.__mapPickPlotId = deep.plot; window.__deepProceed = deep.plot; }
        }
    }
    onPlotSizeChange();

    // Offer the layout map only when this project actually has one loaded.
    const mapWrap = document.getElementById('plotMapPrimary');
    const listWrap = document.getElementById('plotListPicker');
    if (HT()) {   // ready-made houses are shown by floor plan, never on a layout map
        if (mapWrap) mapWrap.classList.add('d-none');
        if (listWrap) listWrap.classList.remove('d-none');
    } else if (mapWrap) {
        mapWrap.classList.add('d-none');                  // map-first block replaced by the popup
        if (listWrap) { listWrap.classList.remove('d-none'); }
        jQuery.ajax({
            url: '<?= site_url("properties/plotmap/") ?>' + window.SELECTED_PROJECT_ID,
            type: 'GET', dataType: 'json',
            success(m) {
                if (!m || !m.plots || !m.plots.length) { return; }
                window.PLOT_MAP = m;       // the popup draws the real map when there is one
            },
            error() { /* no map for this project — the list picker stands alone */ }
        });
    }
}

/* Billing rule, mirroring App\Models\ProjectPlotModel::billableUnits():
   a fractional plot area bills as whole sq.yd, rounded to nearest. The server
   re-applies the same rule when the plot is held, so the two cannot diverge. */
function billableUnits(area) { return Math.round(safeNum(area)); }

function openPlotPopup() {
    if (HT()) { openHouseModal(); return; }
    const size = parseInt(document.getElementById('plot_size_sel')?.value) || 0;
    window.__pmSize = size;                                  // the map highlights plots of this size
    if (window.PLOT_MAP && document.getElementById('openPlotMapBtn')) { document.getElementById('openPlotMapBtn').click(); return; }
    openPlotGridModal(size);
}

function renderPlotPicked(opt) {
    const card = document.getElementById('housePickedCard');
    if (!card) return;
    if (!opt) { card.classList.add('d-none'); card.innerHTML = ''; return; }
    const f = n => '₹' + safeNum(n).toLocaleString('en-IN');
    const no = opt.getAttribute('data-no'), blk = opt.getAttribute('data-block'), kh = opt.getAttribute('data-khasra');
    const size = parseInt(opt.getAttribute('data-size')) || 0, area = safeNum(opt.getAttribute('data-area'));
    const rate = safeNum(window.PLOT_EFFECTIVE);
    card.classList.remove('d-none');
    card.innerHTML =
        '<div style="border:1px solid #bfdbfe;background:#dbeafe;border-radius:10px;padding:12px;font-size:.85rem;">' +
        '<div class="d-flex justify-content-between align-items-start mb-1"><div><strong style="font-size:1rem;">Plot ' + no + '</strong>' +
        '<div class="text-muted small">' + size + ' sq.yd' + (Math.abs(area - size) > 0.004 ? ' (area ' + area.toFixed(2) + ')' : '') + (blk ? ' · Block ' + blk : '') + (kh ? ' · Khasra ' + kh : '') + '</div></div>' +
        '<button type="button" class="btn btn-sm btn-link p-0" onclick="openPlotPopup()">Change</button></div>' +
        '<div class="d-flex justify-content-between"><span>' + size + ' sq.yd × ' + f(rate) + '</span><strong>' + f(size * rate) + '</strong></div>' +
        '</div>';
}

// The chosen plot as a small 3D scene (seen from its road) plus its land details, for the plot picker.
// p: a plot from properties/plotgrid (width / length in ft, facing, sides = {front, back, left, right: [type, text]}).
function plotDetailHtml(p, rate) {
    const esc = t => String(t == null ? '' : t).replace(/[&<>"]/g, c => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;'}[c]));
    const num = n => Number(n).toLocaleString('en-IN', {maximumFractionDigits: 2});
    const f = n => '₹' + safeNum(n).toLocaleString('en-IN');
    const area = safeNum(p.area) || safeNum(p.size);
    // frontage (width) along the road, depth (length) away from it; no sizes on file: a square of the same area
    let w = safeNum(p.width), l = safeNum(p.length);
    const known = w > 0 && l > 0;
    if (!known) { w = l = Math.sqrt(area * 9); }
    const k = 150 / Math.max(w, l), W = Math.max(46, Math.round(w * k)), L = Math.max(46, Math.round(l * k));
    const sides = p.sides || {};
    const side = s => (sides[s] || ['', '']);
    const facing = String(p.facing || '');
    // which edges are north / south: an East-facing plot has north on its right, a West-facing one on its left
    const nameOf = {front: 'Front', back: 'Back',
        left: facing === 'East' ? 'South side' : facing === 'West' ? 'North side' : 'Left side',
        right: facing === 'East' ? 'North side' : facing === 'West' ? 'South side' : 'Right side'};
    const northDeg = {East: 90, West: 270, North: 180, South: 0}[facing];
    const needle = northDeg === undefined ? 0 : (() => {   // where north lies on screen in this angled view
        const a = (northDeg - 30) * Math.PI / 180;
        return Math.round(Math.atan2(Math.sin(a), Math.cos(a) * Math.cos(55 * Math.PI / 180)) * 180 / Math.PI);
    })();
    const edge = (s, pos) => {
        const [type, text] = side(s);
        if (type === 'road') return '<div class="p3d-road p3d-' + pos + '"><span>' + esc(text || 'Road') + '</span></div>';
        if (type === 'boundary_wall') return '<div class="p3d-wall p3d-' + pos + '"></div>';
        if (type === 'park' || type === 'open_space') return '<div class="p3d-green p3d-' + pos + '"><span>' + esc(text) + '</span></div>';
        if (type) return '<div class="p3d-next p3d-' + pos + '"><span>' + esc(text) + '</span></div>';
        return '';
    };
    const row = (label, value) => value ? '<div class="p3d-kv"><span>' + label + '</span><strong>' + value + '</strong></div>' : '';
    const sideRows = ['front', 'right', 'left', 'back'].map(s => side(s)[1] ? row(nameOf[s], esc(side(s)[1])) : '').join('');

    return '<div class="p3d-card">' +
        '<div class="d-flex justify-content-between align-items-start mb-2"><div>' +
        '<div class="fw-bold" style="font-size:1.15rem">Plot ' + esc(p.no) + '</div>' +
        '<div class="p3d-chips">' + (p.block ? '<span>Block ' + esc(p.block) + '</span>' : '') + (facing ? '<span>' + esc(facing) + ' facing</span>' : '') +
        '<span class="ok">Available</span></div></div></div>' +
        '<div class="p3d-stage" aria-hidden="true">' +
            (northDeg !== undefined ? '<div class="p3d-compass" title="The red arrow points north"><i style="transform:rotate(' + needle + 'deg)"></i><b>N</b></div>' : '') +
            '<div class="p3d-world"><div class="p3d-ground" style="width:' + (W + 120) + 'px;height:' + (L + 120) + 'px">' +
                '<div class="p3d-lot" style="width:' + W + 'px;height:' + L + 'px">' +
                    edge('front', 'front') + edge('back', 'back') + edge('left', 'left') + edge('right', 'right') +
                    '<div class="p3d-plot"><div class="p3d-pegs"><i></i><i></i><i></i><i></i></div>' +
                    '<span class="p3d-dim p3d-dim-w">' + (known ? num(p.width) + ' ft' : '') + '</span>' +
                    '<span class="p3d-dim p3d-dim-l">' + (known ? num(p.length) + ' ft' : '') + '</span>' +
                    '<span class="p3d-no">' + esc(p.no) + '</span></div>' +
                '</div></div></div>' +
        '</div>' +
        '<div class="p3d-grid">' +
            row('Width (front)', known ? num(p.width) + ' ft' : '') + row('Length (depth)', known ? num(p.length) + ' ft' : '') +
            row('Area', num(area) + ' sq.yd') + row('Area', num(area * 0.83612736) + ' sq.m') +
        '</div>' +
        (sideRows ? '<div class="p3d-sub">Surroundings</div><div class="p3d-grid">' + sideRows + '</div>' : '') +
        '<div class="p3d-price"><span>' + safeNum(p.size) + ' sq.yd × ' + f(rate) + '</span><strong>' + f(safeNum(p.size) * rate) + '</strong></div>' +
        '</div>';
}
const PLOT3D_CSS =
    '#houseModal .p3d-card{animation:p3dFade .35s ease}' +
    '#houseModal .p3d-chips{display:flex;flex-wrap:wrap;gap:6px;margin-top:4px}' +
    '#houseModal .p3d-chips span{font-size:.7rem;padding:2px 8px;border-radius:999px;background:#eef2f7;color:#475569;font-weight:600}' +
    '#houseModal .p3d-chips .ok{background:#dcfce7;color:#166534}' +
    '#houseModal .p3d-stage{position:relative;height:230px;margin:6px 0 12px;border-radius:14px;overflow:hidden;perspective:900px;display:flex;align-items:center;justify-content:center;' +
        'background:radial-gradient(120% 90% at 50% 15%,#e0f2fe 0%,#f1f5f9 55%,#e2e8f0 100%)}' +
    '#houseModal .p3d-world{transform-style:preserve-3d;transform:rotateX(55deg) rotateZ(-30deg);animation:p3dSpin .9s cubic-bezier(.2,.8,.2,1)}' +
    '#houseModal .p3d-stage:hover .p3d-world{transform:rotateX(48deg) rotateZ(-18deg);transition:transform .6s ease}' +
    '#houseModal .p3d-ground{position:relative;display:flex;align-items:center;justify-content:center;border-radius:18px;transform-style:preserve-3d;' +
        'background:repeating-linear-gradient(0deg,#d9e4d3 0 2px,#e4ecdf 2px 14px);box-shadow:0 30px 40px rgba(15,23,42,.18)}' +
    '#houseModal .p3d-lot{position:relative;transform-style:preserve-3d}' +
    '#houseModal .p3d-plot{position:absolute;inset:0;border-radius:4px;transform:translateZ(10px);animation:p3dRise .8s .15s cubic-bezier(.2,.9,.25,1.2) both;' +
        'background:repeating-linear-gradient(45deg,rgba(255,255,255,.12) 0 6px,transparent 6px 12px),linear-gradient(135deg,#4ade80,#16a34a);' +
        'border:2px solid #f8fafc;box-shadow:0 0 0 2px #15803d,4px 6px 0 #166534,8px 12px 18px rgba(21,128,61,.35)}' +
    '#houseModal .p3d-pegs i{position:absolute;width:7px;height:7px;border-radius:50%;background:#fff;box-shadow:0 0 0 2px #f97316}' +
    '#houseModal .p3d-pegs i:nth-child(1){left:-4px;top:-4px}#houseModal .p3d-pegs i:nth-child(2){right:-4px;top:-4px}' +
    '#houseModal .p3d-pegs i:nth-child(3){left:-4px;bottom:-4px}#houseModal .p3d-pegs i:nth-child(4){right:-4px;bottom:-4px}' +
    '#houseModal .p3d-no{position:absolute;inset:0;display:flex;align-items:flex-start;justify-content:center;padding-top:18%;color:#fff;font-weight:800;font-size:1.1rem;text-shadow:0 1px 2px rgba(0,0,0,.35)}' +
    '#houseModal .p3d-dim{position:absolute;font-size:.62rem;font-weight:700;color:#14532d;background:rgba(255,255,255,.9);padding:0 5px;border-radius:6px;white-space:nowrap}' +
    '#houseModal .p3d-dim-w{left:50%;bottom:4px;transform:translateX(-50%)}' +
    '#houseModal .p3d-dim-l{right:4px;top:50%;transform:translateY(-50%) rotate(90deg);transform-origin:center}' +
    '#houseModal .p3d-front,#houseModal .p3d-back{position:absolute;left:-30px;right:-30px}' +
    '#houseModal .p3d-left,#houseModal .p3d-right{position:absolute;top:0;bottom:0}' +
    '#houseModal .p3d-front{top:calc(100% + 6px)}#houseModal .p3d-back{bottom:calc(100% + 6px)}' +
    '#houseModal .p3d-left{right:calc(100% + 6px)}#houseModal .p3d-right{left:calc(100% + 6px)}' +
    '#houseModal .p3d-road{background:#475569;display:flex;align-items:center;justify-content:center;border-radius:3px;' +
        'background-image:linear-gradient(90deg,#f8fafc 50%,transparent 50%);background-size:14px 2px;background-repeat:repeat-x;background-position:center;background-color:#475569}' +
    '#houseModal .p3d-front.p3d-road,#houseModal .p3d-back.p3d-road{height:26px}' +
    '#houseModal .p3d-left.p3d-road,#houseModal .p3d-right.p3d-road{width:26px;background-image:linear-gradient(0deg,#f8fafc 50%,transparent 50%);background-size:2px 14px;background-repeat:repeat-y}' +
    '#houseModal .p3d-road span{font-size:.58rem;font-weight:700;color:#fff;background:#334155;padding:0 5px;border-radius:4px;white-space:nowrap}' +
    '#houseModal .p3d-wall{background:linear-gradient(#a16207,#78350f);border-radius:2px;box-shadow:0 3px 0 #451a03}' +
    '#houseModal .p3d-front.p3d-wall,#houseModal .p3d-back.p3d-wall{height:7px;left:-6px;right:-6px}' +
    '#houseModal .p3d-left.p3d-wall,#houseModal .p3d-right.p3d-wall{width:7px;top:-6px;bottom:-6px}' +
    '#houseModal .p3d-next,#houseModal .p3d-green{display:flex;align-items:center;justify-content:center;border-radius:4px;border:1px dashed #94a3b8;background:rgba(255,255,255,.55)}' +
    '#houseModal .p3d-green{background:#bbf7d0;border-color:#4ade80}' +
    '#houseModal .p3d-front.p3d-next,#houseModal .p3d-back.p3d-next,#houseModal .p3d-front.p3d-green,#houseModal .p3d-back.p3d-green{height:34px;left:0;right:0}' +
    '#houseModal .p3d-left.p3d-next,#houseModal .p3d-right.p3d-next,#houseModal .p3d-left.p3d-green,#houseModal .p3d-right.p3d-green{width:38px}' +
    '#houseModal .p3d-next span,#houseModal .p3d-green span{font-size:.6rem;font-weight:700;color:#64748b;white-space:nowrap}' +
    '#houseModal .p3d-compass{position:absolute;right:10px;top:10px;width:38px;height:38px;border-radius:50%;background:#fff;box-shadow:0 2px 8px rgba(15,23,42,.15);z-index:2}' +
    '#houseModal .p3d-compass i{position:absolute;left:50%;top:5px;width:0;height:0;margin-left:-5px;border:5px solid transparent;border-bottom:14px solid #ef4444;transform-origin:5px 14px}' +
    '#houseModal .p3d-compass b{position:absolute;left:0;right:0;bottom:3px;text-align:center;font-size:.55rem;color:#334155}' +
    '#houseModal .p3d-grid{display:grid;grid-template-columns:1fr 1fr;gap:6px 12px}' +
    '#houseModal .p3d-kv{display:flex;flex-direction:column;padding:7px 10px;border-radius:10px;background:#fff;border:1px solid #e2e8f0}' +
    '#houseModal .p3d-kv span{font-size:.66rem;text-transform:uppercase;letter-spacing:.04em;color:#64748b;font-weight:600}' +
    '#houseModal .p3d-kv strong{font-size:.86rem;color:#0f172a}' +
    '#houseModal .p3d-sub{margin:12px 0 6px;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#475569}' +
    '#houseModal .p3d-price{display:flex;justify-content:space-between;align-items:center;margin-top:12px;padding:10px 12px;border-radius:12px;background:#0f172a;color:#e2e8f0;font-size:.85rem}' +
    '#houseModal .p3d-price strong{color:#fff;font-size:1.05rem}' +
    '@keyframes p3dSpin{from{transform:rotateX(70deg) rotateZ(-110deg) scale(.55);opacity:0}to{transform:rotateX(55deg) rotateZ(-30deg) scale(1);opacity:1}}' +
    '@keyframes p3dRise{from{transform:translateZ(70px);opacity:0}to{transform:translateZ(10px);opacity:1}}' +
    '@keyframes p3dFade{from{opacity:0;transform:translateY(6px)}to{opacity:1;transform:none}}' +
    '@media (prefers-reduced-motion:reduce){#houseModal .p3d-world,#houseModal .p3d-plot,#houseModal .p3d-card{animation:none}}';

// Layout popup for projects without a traced map: every plot grouped by block, the
// plots of the chosen size highlighted and selectable, everything else dimmed.
async function openPlotGridModal(size) {
    const pid = window.SELECTED_PROJECT_ID;
    const noSel = document.getElementById('plot_no_sel');
    if (!pid || !noSel) return;
    closeHouseModal();
    window.PLOT_GRID = window.PLOT_GRID || {};
    if (!window.PLOT_GRID[pid]) {
        const early = window.PLOT_GRID_P && window.PLOT_GRID_P[pid];   // already on its way (broker Inventory link)
        try { window.PLOT_GRID[pid] = early ? await early : ((await (await fetch('<?= site_url("properties/plotgrid/") ?>' + pid, {credentials: 'same-origin'})).json()).plots || []); }
        catch (e) { window.PLOT_GRID[pid] = []; }
    }
    const plots = window.PLOT_GRID[pid].filter(p => p.size === size);   // only the chosen size (100 sq.yd shows 100 sq.yd plots only)
    const available = new Set(Array.from(noSel.options).map(o => o.value));   // sellable plots of this size, fresh from the server
    const esc = t => String(t == null ? '' : t).replace(/[&<>"]/g, c => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;'}[c]));
    const f = n => '₹' + safeNum(n).toLocaleString('en-IN');
    const rate = safeNum(window.PLOT_EFFECTIVE);
    const blocks = {};
    plots.forEach(p => { (blocks[p.block || 'Plots'] = blocks[p.block || 'Plots'] || []).push(p); });
    let matchCount = 0;
    const groups = Object.keys(blocks).map(b => {
        const tiles = blocks[b].map(p => {
            let cls = 'pg-other', title = p.size + ' sq.yd', dis = ' disabled';
            if (p.status === 'sold') { cls = 'pg-sold'; title = 'Sold'; }
            else if ((p.status === 'held' || p.status === 'booked') && !available.has(String(p.id))) { cls = 'pg-held'; title = 'On hold'; }
            else if (!p.sellable && !available.has(String(p.id))) { cls = 'pg-na'; title = 'Not released yet'; }
            else if (p.size === size && available.has(String(p.id))) { cls = 'pg-match'; dis = ''; matchCount++; title = 'Available · ' + p.size + ' sq.yd'; }
            return '<button type="button" class="pg-tile ' + cls + '"' + dis + ' title="' + esc(title) + '" data-id="' + p.id + '" data-size="' + p.size + '"' +
                   ' data-no="' + esc(p.no) + '" data-block="' + esc(p.block) + '" data-khasra="' + esc(p.khasra) + '"><strong>' + esc(p.no) + '</strong><small>' + p.size + '</small></button>';
        }).join('');
        return '<div class="mb-3"><div class="fw-semibold small mb-1">' + (b === 'Plots' ? 'All plots' : 'Block ' + esc(b)) + '</div><div class="pg-tiles">' + tiles + '</div></div>';
    }).join('');

    const wrap = document.createElement('div');
    wrap.id = 'houseModal';
    wrap.innerHTML =
        '<style>' +
        '#houseModal{position:fixed;inset:0;z-index:2147483000;background:rgba(15,23,42,.55);display:flex;align-items:center;justify-content:center;padding:14px}' +
        // compact until a plot is tapped; then it widens and the details panel appears beside the tiles
        '#houseModal .hm-card{background:#fff;border-radius:16px;width:100%;max-width:560px;max-height:92vh;display:flex;flex-direction:column;overflow:hidden;box-shadow:0 24px 70px rgba(15,23,42,.35);transition:max-width .2s ease}' +
        '#houseModal .hm-card.has-pick{max-width:980px}' +
        '#houseModal .hm-head{display:flex;justify-content:space-between;align-items:center;padding:14px 18px;border-bottom:1px solid #e2e8f0}' +
        '#houseModal .hm-body{display:grid;grid-template-columns:1fr;gap:18px;padding:18px;overflow:auto}' +
        '#houseModal .has-pick .hm-body{grid-template-columns:1.45fr 1fr}' +
        '#houseModal #pgDetail{display:none}#houseModal .has-pick #pgDetail{display:block}' +
        '#houseModal .has-pick .pg-hint{display:none}' +
        PLOT3D_CSS +
        '#houseModal .pg-tiles{display:grid;grid-template-columns:repeat(auto-fill,minmax(66px,1fr));gap:6px}' +
        '#houseModal .pg-tile{border:1px solid #cbd5e1;border-radius:8px;padding:6px 2px;text-align:center;line-height:1.15;background:#fff;font-size:.78rem}' +
        '#houseModal .pg-tile small{display:block;font-size:.62rem;opacity:.8}' +
        '#houseModal .pg-match{background:#dbeafe;border-color:#93c5fd;color:#1e40af;cursor:pointer;font-weight:600}' +
        '#houseModal .pg-match:hover{background:#bfdbfe}' +
        '#houseModal .pg-match.on{background:#bbf7d0;border-color:#4ade80;color:#166534;box-shadow:0 0 0 3px #4ade8055}' +
        '#houseModal .pg-other{background:#f1f5f9;color:#94a3b8;border-color:#e2e8f0}' +
        '#houseModal .pg-sold{background:#e5e7eb;color:#6b7280;border-color:#d1d5db}' +
        '#houseModal .pg-held{background:#fef3c7;color:#92400e;border-color:#fde68a}' +
        '#houseModal .pg-na{background:#f8fafc;color:#cbd5e1;border:1px dashed #d5dbe5}' +
        '#houseModal .hm-foot{display:flex;justify-content:flex-end;gap:10px;padding:12px 18px;border-top:1px solid #e2e8f0}' +
        '#houseModal .lg{display:inline-flex;align-items:center;gap:5px;font-size:.72rem;margin-right:12px;color:#475569}' +
        '#houseModal .lg i{width:12px;height:12px;border-radius:3px;display:inline-block}' +
        '@media(max-width:760px){#houseModal .hm-body{grid-template-columns:1fr}}' +
        '#houseModal #hmClose{position:relative;width:36px!important;height:36px!important;min-width:36px;padding:0!important;flex:0 0 36px;border-radius:50%!important;border:1px solid #e2e8f0!important;background:#f1f5f9!important;font-size:0!important;line-height:0!important;color:#334155}' +
        '#houseModal #hmClose::before,#houseModal #hmClose::after{content:"";position:absolute;left:50%;top:50%;width:14px;height:2px;margin:-1px 0 0 -7px;border-radius:2px;background:currentColor;pointer-events:none}' +
        '#houseModal #hmClose::before{transform:rotate(45deg)}#houseModal #hmClose::after{transform:rotate(-45deg)}#houseModal #hmClose:hover{background:#e2e8f0!important;color:#0f172a}' +
        '</style>' +
        '<div class="hm-card" role="dialog" aria-modal="true">' +
        '<div class="hm-head"><div><strong style="font-size:1.05rem">Choose your plot</strong>' +
        '<div class="text-muted small">Showing <strong>' + size + ' sq.yd</strong> plots only · ' + matchCount + ' available · ' + f(rate) + ' per sq.yd</div></div>' +
        '<button type="button" class="btn btn-sm btn-light" id="hmClose" aria-label="Close">&times;</button></div>' +
        '<div class="hm-body"><div>' +
        '<div class="mb-3"><span class="lg"><i style="background:#dbeafe;border:1px solid #93c5fd"></i>Available</span>' +
        '<span class="lg"><i style="background:#e5e7eb;border:1px solid #d1d5db"></i>Sold</span><span class="lg"><i style="background:#fde68a"></i>Hold</span><span class="lg"><i style="background:#bbf7d0;border:1px solid #4ade80"></i>Selected</span></div>' +
        (groups || '<div class="text-muted">No plots found.</div>') +
        (matchCount ? '<div class="pg-hint text-muted small">Tap a <strong>light-blue</strong> plot to see it and its details.</div>' : '') + '</div>' +
        '<div id="pgDetail" class="border rounded-3 p-3" style="align-self:start;background:#f8fafc;position:sticky;top:0"></div></div>' +
        '<div class="hm-foot"><button type="button" class="btn btn-light" id="hmCancel">Cancel</button>' +
        '<button type="button" class="btn btn-primary" id="hmOk" disabled>Select this plot</button></div></div>';
    document.body.appendChild(wrap);
    document.body.style.overflow = 'hidden';
    document.addEventListener('keydown', houseModalKey);
    deepLoaderDone();
    // Cancel with no plot chosen on the page: back to the default (no size, nothing picked, no Buy link in the address)
    const resetIfNone = () => {
        if (noSel.value) return;
        const u = new URL(location.href);
        ['plot', 'size', 'pick'].forEach(k => u.searchParams.delete(k));
        history.replaceState(history.state, '', u);
        const ss = document.getElementById('plot_size_sel');
        if (ss && ss.value) { ss.value = ''; onPlotSizeChange(); }
    };
    window.__onModalCancel = resetIfNone;

    let pick = '';
    const choose = tile => {
        pick = tile.getAttribute('data-id');
        wrap.querySelectorAll('.pg-match').forEach(t => t.classList.toggle('on', t === tile));
        const plot = plots.find(p => String(p.id) === pick);
        if (plot) wrap.querySelector('#pgDetail').innerHTML = plotDetailHtml(plot, rate);
        wrap.querySelector('.hm-card').classList.add('has-pick');
        wrap.querySelector('#hmOk').disabled = false;
    };
    if (window.__gridPick) {   // from the broker Inventory: that plot already chosen
        const t = wrap.querySelector('.pg-match[data-id="' + window.__gridPick + '"]');
        window.__gridPick = null;
        if (t) { choose(t); t.scrollIntoView({ block: 'nearest' }); }
    }
    wrap.addEventListener('click', function (e) {
        if (e.target === wrap || e.target.id === 'hmClose' || e.target.id === 'hmCancel') { closeHouseModal(); resetIfNone(); return; }
        const tile = e.target.closest('.pg-match');
        if (tile) { choose(tile); return; }
        if (e.target.id === 'hmOk' && pick) {
            noSel.value = pick;
            closeHouseModal();
            onPlotChange();
        }
    });
}

function currentHouseType() {
    const v = document.getElementById('plot_size_sel')?.value;
    return (window.HOUSE_TYPES || []).find(x => String(x.id) === String(v)) || null;
}

function renderHousePicked(opt) {
    const card = document.getElementById('housePickedCard');
    if (!card) return;
    const h = currentHouseType();
    if (!opt || !h) { card.classList.add('d-none'); card.innerHTML = ''; return; }
    const f = n => '₹' + safeNum(n).toLocaleString('en-IN');
    const no = opt.getAttribute('data-no'), blk = opt.getAttribute('data-block'), kh = opt.getAttribute('data-khasra');
    card.classList.remove('d-none');
    card.innerHTML =
        '<div style="border:1px solid #bfdbfe;background:#dbeafe;border-radius:10px;padding:12px;font-size:.85rem;">' +
        '<div class="d-flex justify-content-between align-items-start mb-1"><div><strong style="font-size:1rem;">House ' + no + '</strong>' +
        '<div class="text-muted small">' + h.name + ' · ' + h.size + ' sq.yd' + (blk ? ' · Block ' + blk : '') + (kh ? ' · Khasra ' + kh : '') + '</div></div>' +
        '<button type="button" class="btn btn-sm btn-link p-0" onclick="openHouseModal()">Change</button></div>' +
        '<div class="d-flex justify-content-between"><span>Plot cost</span><strong>' + f(h.plot_cost) + '</strong></div>' +
        '<div class="d-flex justify-content-between"><span>Building cost</span><strong>' + f(h.building_cost) + '</strong></div>' +
        '<div class="d-flex justify-content-between border-top mt-1 pt-1"><span>Total</span><strong>' + f(h.total) + '</strong></div>' +
        '</div>';
}

function closeHouseModal() {
    window.__onModalCancel = null;
    document.getElementById('houseModal')?.remove();
    document.body.style.overflow = '';
    document.removeEventListener('keydown', houseModalKey);
}
function houseModalKey(e) { if (e.key === 'Escape') { const c = window.__onModalCancel; closeHouseModal(); if (c) c(); } }

// Popup: the floor plan in full + every available house of the chosen plan to pick from.
function openHouseModal() {
    const h = currentHouseType();
    const noSel = document.getElementById('plot_no_sel');
    if (!h || !noSel) return;
    closeHouseModal();
    const f = n => '₹' + safeNum(n).toLocaleString('en-IN');
    const esc = t => String(t == null ? '' : t).replace(/[&<>"]/g, c => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;'}[c]));
    const opts = Array.from(noSel.options).filter(o => o.value && o.getAttribute('data-no'));
    const chosen = noSel.value;
    const tiles = opts.length ? opts.map(o => {
        const on = o.value === chosen;
        const blk = o.getAttribute('data-block'), kh = o.getAttribute('data-khasra');
        return '<button type="button" class="hm-tile' + (on ? ' on' : '') + '" data-id="' + esc(o.value) + '">' +
               '<strong>' + esc(o.getAttribute('data-no')) + '</strong>' +
               '<small>' + (blk ? 'Block ' + esc(blk) : '') + (kh ? (blk ? ' · ' : '') + 'Khasra ' + esc(kh) : '') + '</small></button>';
    }).join('') : '<div class="text-muted">No houses of this plan are available right now.</div>';

    const wrap = document.createElement('div');
    wrap.id = 'houseModal';
    wrap.innerHTML =
        '<style>' +
        '#houseModal{position:fixed;inset:0;z-index:2147483000;background:rgba(15,23,42,.55);display:flex;align-items:center;justify-content:center;padding:14px}' +
        '#houseModal .hm-card{background:#fff;border-radius:16px;width:100%;max-width:980px;max-height:92vh;display:flex;flex-direction:column;overflow:hidden;box-shadow:0 24px 70px rgba(15,23,42,.35)}' +
        '#houseModal .hm-head{display:flex;justify-content:space-between;align-items:center;padding:14px 18px;border-bottom:1px solid #e2e8f0}' +
        '#houseModal .hm-body{display:grid;grid-template-columns:1.3fr 1fr;gap:18px;padding:18px;overflow:auto}' +
        '#houseModal .hm-plan{border:1px solid #e2e8f0;border-radius:12px;background:#f8fafc;padding:8px;text-align:center}' +
        '#houseModal .hm-plan img{max-width:100%;max-height:62vh;object-fit:contain;border-radius:8px}' +
        '#houseModal .hm-tiles{display:grid;grid-template-columns:repeat(auto-fill,minmax(104px,1fr));gap:8px;max-height:46vh;overflow:auto;padding:2px}' +
        '#houseModal .hm-tile{border:1px solid #cbd5e1;background:#fff;border-radius:10px;padding:8px 6px;text-align:center;cursor:pointer;line-height:1.25}' +
        '#houseModal .hm-tile strong{display:block;color:#0f172a;font-size:.9rem;font-weight:700}' +
        '#houseModal .hm-tile.on strong{color:#1d4ed8}' +
        '#houseModal .hm-tile small{display:block;color:#64748b;font-size:.68rem}' +
        '#houseModal .hm-tile:hover{border-color:#2563eb}' +
        '#houseModal .hm-tile.on{border-color:#2563eb;background:#dbeafe;box-shadow:0 0 0 2px #2563eb33}' +
        '#houseModal .hm-foot{display:flex;justify-content:flex-end;gap:10px;padding:12px 18px;border-top:1px solid #e2e8f0}' +
        '@media(max-width:760px){#houseModal .hm-body{grid-template-columns:1fr}}' +
        '#houseModal #hmClose{position:relative;width:36px!important;height:36px!important;min-width:36px;padding:0!important;flex:0 0 36px;border-radius:50%!important;border:1px solid #e2e8f0!important;background:#f1f5f9!important;font-size:0!important;line-height:0!important;color:#334155}' +
        '#houseModal #hmClose::before,#houseModal #hmClose::after{content:"";position:absolute;left:50%;top:50%;width:14px;height:2px;margin:-1px 0 0 -7px;border-radius:2px;background:currentColor;pointer-events:none}' +
        '#houseModal #hmClose::before{transform:rotate(45deg)}#houseModal #hmClose::after{transform:rotate(-45deg)}#houseModal #hmClose:hover{background:#e2e8f0!important;color:#0f172a}' +
        '</style>' +
        '<div class="hm-card" role="dialog" aria-modal="true">' +
        '<div class="hm-head"><div><strong style="font-size:1.05rem">' + esc(h.name) + '</strong>' +
        '<div class="text-muted small">' + h.size + ' sq.yd · plot ' + f(h.plot_cost) + ' + building ' + f(h.building_cost) + ' = <strong>' + f(h.total) + '</strong></div></div>' +
        '<button type="button" class="btn btn-sm btn-light" id="hmClose" aria-label="Close">&times;</button></div>' +
        '<div class="hm-body">' +
        '<div class="hm-plan">' + (h.floor_plan
            ? '<a href="' + esc(h.floor_plan) + '" target="_blank" rel="noopener"><img src="' + esc(h.floor_plan) + '" alt="Floor plan"></a><div class="small text-muted mt-1">Floor plan · tap to open full size</div>'
            : '<div class="text-muted py-5">No floor plan uploaded for this plan.</div>') + '<div class="text-start mt-2">' + houseFacts(h) + '</div></div>' +
        '<div><div class="fw-semibold mb-2">Choose your house <span class="text-muted fw-normal">(' + opts.length + ' available)</span></div><div class="hm-tiles">' + tiles + '</div></div>' +
        '</div>' +
        '<div class="hm-foot"><button type="button" class="btn btn-light" id="hmCancel">Cancel</button>' +
        '<button type="button" class="btn btn-primary" id="hmOk"' + (chosen && opts.some(o => o.value === chosen) ? '' : ' disabled') + '>Select this house</button></div>' +
        '</div>';
    document.body.appendChild(wrap);
    document.body.style.overflow = 'hidden';
    document.addEventListener('keydown', houseModalKey);

    let pick = opts.some(o => o.value === chosen) ? chosen : '';
    wrap.addEventListener('click', function (e) {
        if (e.target === wrap || e.target.id === 'hmClose' || e.target.id === 'hmCancel') { closeHouseModal(); return; }
        const tile = e.target.closest('.hm-tile');
        if (tile) {
            pick = tile.getAttribute('data-id');
            wrap.querySelectorAll('.hm-tile').forEach(t => t.classList.toggle('on', t === tile));
            wrap.querySelector('#hmOk').disabled = false;
            return;
        }
        if (e.target.id === 'hmOk' && pick) {
            noSel.value = pick;
            closeHouseModal();
            onPlotChange();
        }
    });
}

function showHousePlan(h) {
    let box = document.getElementById('housePlanBox');
    if (box) box.innerHTML = '';
    return;   // the floor plan is shown in the popup (openHouseModal), not inline
    // eslint-disable-next-line no-unreachable
    if (!box) {
        box = document.createElement('div');
        box.id = 'housePlanBox'; box.className = 'mt-2 mb-2';
        document.getElementById('plot_size_sel').insertAdjacentElement('afterend', box);
    }
    if (!window.IS_HOUSING || !h) { box.innerHTML = ''; return; }
    const f = n => '₹' + safeNum(n).toLocaleString('en-IN');
    box.innerHTML =
        '<div style="border:1px solid #e2e8f0;border-radius:10px;padding:12px;background:#f8fafc;font-size:.85rem;">' +
        '<div class="d-flex justify-content-between"><span>Plot cost (' + h.size + ' sq.yd)</span><strong>' + f(h.plot_cost) + '</strong></div>' +
        '<div class="d-flex justify-content-between"><span>Building cost</span><strong>' + f(h.building_cost) + '</strong></div>' +
        '<div class="d-flex justify-content-between border-top mt-1 pt-1"><span>Total</span><strong>' + f(h.total) + '</strong></div>' +
        (h.floor_plan ? '<a href="' + h.floor_plan + '" target="_blank" rel="noopener"><img src="' + h.floor_plan + '" alt="Floor plan" style="width:100%;max-height:260px;object-fit:contain;margin-top:10px;border-radius:8px;background:#fff;"></a>' +
                        '<div class="text-center small text-muted">Floor plan &middot; tap to enlarge</div>' : '') +
        '</div>';
}

// Plot Size / house plan: a picker in the page's own style over the native <select> (which stays the value holder).
function buildSizePicker() {
    const sel = document.getElementById('plot_size_sel');
    if (!sel) return;
    let pk = document.getElementById('sizePicker');
    if (!pk) {
        pk = document.createElement('div');
        pk.id = 'sizePicker';
        pk.className = 'sz-picker';
        pk.innerHTML = '<button type="button" class="sz-btn" aria-haspopup="listbox" aria-expanded="false"><span class="sz-val"></span>'
            + '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg></button>'
            + '<div class="sz-panel" role="listbox" hidden><div class="sz-head"></div><div class="sz-list"></div></div>';
        sel.after(pk);
        sel.classList.add('sz-native');
        const btn = pk.querySelector('.sz-btn'), panel = pk.querySelector('.sz-panel');
        document.body.appendChild(panel);   // over the page: the card clips anything that leaves its box
        // above the field when it fits (else below, else the side with more room, scrolling only then)
        const place = () => {
            if (panel.hidden) return;
            const r = btn.getBoundingClientRect(), vw = window.innerWidth, vh = window.innerHeight;
            const w = Math.min(Math.max(r.width, 360), vw - 16);
            panel.style.width = w + 'px';
            panel.style.left = Math.max(8, Math.min(r.left, vw - w - 8)) + 'px';
            panel.style.maxHeight = '';
            const h = panel.offsetHeight, above = r.top - 8, below = vh - r.bottom - 8;
            const up = h + 6 <= above || (h + 6 > below && above > below);
            panel.style.maxHeight = (up ? above : below) - 6 + 'px';
            panel.style.top = (up ? Math.max(8, r.top - 6 - Math.min(h, above - 6)) : r.bottom + 6) + 'px';
        };
        const open = o => { panel.hidden = !o; btn.setAttribute('aria-expanded', o ? 'true' : 'false'); pk.classList.toggle('open', o); place(); };
        btn.addEventListener('click', () => open(panel.hidden));
        document.addEventListener('click', e => { if (!pk.contains(e.target) && !panel.contains(e.target)) open(false); });
        document.addEventListener('keydown', e => { if (e.key === 'Escape') open(false); });
        window.addEventListener('scroll', place, { passive: true });
        window.addEventListener('resize', place);
        panel.addEventListener('click', e => {
            const it = e.target.closest('.sz-item');
            if (!it) return;
            open(false);
            if (sel.value === it.dataset.v) return;
            sel.value = it.dataset.v;
            syncSizePicker();
            onPlotSizeChange({ isTrusted: true });   // a real choice: opens the plot / house popup as before
        });
    }
    const house = HT();
    const panel = document.querySelector('.sz-panel');
    panel.classList.toggle('is-house', house);
    panel.querySelector('.sz-head').textContent = house ? 'Choose a house plan' : 'Choose a plot size (sq. yd)';
    panel.querySelector('.sz-list').innerHTML = Array.from(sel.options).filter(o => o.value !== '').map(o => {
        const t = o.textContent.split(' · ');
        return '<button type="button" role="option" class="sz-item" data-v="' + o.value + '">'
            + (house ? '<strong>' + t[0] + '</strong><small>' + t.slice(1).join(' · ') + '</small>'
                     : '<strong>' + (parseInt(o.value) || o.textContent) + '</strong><small>sq. yd</small>') + '</button>';
    }).join('');
    syncSizePicker();
}
function syncSizePicker() {
    const sel = document.getElementById('plot_size_sel'), pk = document.getElementById('sizePicker');
    if (!sel || !pk) return;
    const o = sel.options[sel.selectedIndex];
    pk.querySelector('.sz-val').textContent = o ? o.textContent : 'Choose';
    pk.classList.toggle('is-empty', !sel.value);   // the prompt, not a choice
    // the layout / floor-plan button only once a size, house plan or shop size is chosen
    document.getElementById('housePicker')?.classList.toggle('sz-wait', !sel.value);
    document.querySelectorAll('.sz-panel .sz-item').forEach(i => { const on = i.dataset.v === sel.value; i.classList.toggle('on', on); i.setAttribute('aria-selected', on ? 'true' : 'false'); });
}

function onPlotSizeChange(ev) {
    syncSizePicker();
    window.__housePopup = !!(ev && ev.isTrusted);   // only a real choice opens the popup
    const sizeSelEl = document.getElementById('plot_size_sel');
    let size = parseInt(sizeSelEl.value) || 0;
    let typeQs = '';
    if (HT()) {
        const opt = sizeSelEl.options[sizeSelEl.selectedIndex];
        const h = (window.HOUSE_TYPES || []).find(x => String(x.id) === String(sizeSelEl.value));
        size = opt ? (parseInt(opt.getAttribute('data-size')) || 0) : 0;
        typeQs = '?house_type=' + encodeURIComponent(sizeSelEl.value);
        // The house's own price drives the engine: units x rate = plot + building cost.
        window.PLOT_EFFECTIVE = h ? safeNum(h.rate) : 0;
        const uc = document.getElementById('unit_cost'); if (uc) uc.value = window.PLOT_EFFECTIVE;
        showHousePlan(h);
    }
    const pid  = window.SELECTED_PROJECT_ID;
    const noSel = document.getElementById('plot_no_sel');
    if (!pid || !size) { noSel.innerHTML = ''; onPlotChange(); return; }   // nothing chosen yet (the prompt)
    noSel.innerHTML = '<option>Loading…</option>';
    if (!HT() && window.SELECTED_CATEGORY) typeQs = '?category=' + encodeURIComponent(window.SELECTED_CATEGORY);   // Shop vs Plot (a designed house: residential plots)
    jQuery.ajax({
        url: '<?= site_url("properties/getplots/") ?>' + pid + '/' + size + typeQs,
        type: 'GET', dataType: 'json',
        success(r) {
            const plots = (r && r.plots) ? r.plots : [];
            if (!HT() && r && r.rate > 0 && !(window.SELECTED_CATEGORY === 'shop' && window.SHOP_RATE > 0)) {   // rate for this size (price steps by area sold); shops keep the shop rate
                window.PLOT_EFFECTIVE = safeNum(r.rate);
                const uc = document.getElementById('unit_cost'); if (uc) uc.value = window.PLOT_EFFECTIVE;
            }
            if (!plots.length) { noSel.innerHTML = '<option value="">No plots available</option>'; onPlotChange(); window.__gridOpen = false; deepLoaderDone(); return; }
            noSel.innerHTML = plots.map(p =>
                `<option value="${p.id}" data-no="${p.plot_no}" data-block="${p.block || ''}" data-plc="${p.plc_type || 'none'}" data-facing="${p.facing || ''}" data-kind="${p.plot_kind || 'plot'}" data-khasra="${p.khasra_no || ''}" data-area="${safeNum(p.size_value)}" data-size="${billableUnits(p.size_value)}" data-held="${Number(p.held_by_me) ? (p.held_until || '') : ''}">${p.plot_no}${Number(p.held_by_me) ? ' · on hold for you' : ''}${p.block ? ' · Block ' + p.block : ''}${p.khasra_no ? ' · Khasra ' + p.khasra_no : ''}</option>`).join('');
            // A plot chosen on the map preselects itself here, so the map and the
            // dropdown stay one and the same selection.
            if (window.__mapPickPlotId) {
                noSel.value = String(window.__mapPickPlotId);
                window.__mapPickPlotId = null;
                window.__keepPick = true;
            }
            if (!window.__keepPick) { noSel.selectedIndex = -1; }   // nothing is chosen until the buyer picks it
            window.__keepPick = false;
            onPlotChange();
            if (window.__deepProceed) {   // from Hold Properties: straight to the payment plan for the held plot
                const want = String(window.__deepProceed);
                window.__deepProceed = null;
                if (noSel.value === want) goPayment('investor');
                else holdPopup({ kind: 'err', ackOnly: true, yes: 'OK', title: 'Hold ended', html: 'Your hold on this plot has ended. Please choose a plot.' });
                return;
            }
            if (window.__gridOpen) { window.__gridOpen = false; openPlotGridModal(parseInt(document.getElementById('plot_size_sel')?.value) || 0); return; }
            if (window.__housePopup) { window.__housePopup = false; openPlotPopup(); }
        },
        error() { noSel.innerHTML = '<option value="">Error loading plots</option>'; window.__gridOpen = false; deepLoaderDone(); }
    });
}

// Plot / house projects: "Proceed to Payment" stays disabled until a plot or house is actually chosen.
function syncProceedLock(plotId) {
    const btn = document.querySelector('#proceed-btn-wrap button');
    if (!btn) return;
    const locked = !!window.IS_PLOT_PROJECT && (!plotId || (!!window.HB && !(window.HB_QUOTE && window.HB_DONE)));
    btn.disabled = locked;
    btn.style.opacity = locked ? '.5' : '';
    btn.style.cursor = locked ? 'not-allowed' : '';
    btn.title = locked ? (window.HB && plotId ? 'Finish designing your house first' : (window.IS_HOUSING ? 'Choose your house first' : 'Choose your plot first')) : '';
}

// The selection preview (beside the picker): the plot's 3D scene, or the house's floor plan and facts.
let selPreviewSeq = 0;
async function renderSelectionPreview() {
    const col = document.getElementById('selection-preview-col');
    if (!col) return;
    const noSel = document.getElementById('plot_no_sel');
    const id    = noSel ? noSel.value : '';
    const ppc   = document.getElementById('payment-panel-col');
    const seq   = ++selPreviewSeq;
    const hide  = () => { if (seq === selPreviewSeq) col.style.display = 'none'; };
    const wide  = id && !(ppc && ppc.style.display === 'block') && window.innerWidth >= 1400;
    const body = document.getElementById('selPreviewBody');
    // The house design needs room: it takes this column on wide screens and sits under the picker otherwise.
    const hbPanel = document.getElementById('hbPanel');
    if (hbPanel && !(window.HB && wide)) document.getElementById('plot_total_line')?.after(hbPanel);
    if (!wide) return hide();
    if (window.HB) { body.replaceChildren(hbPanel); col.style.display = 'block'; return; }
    const esc = t => String(t == null ? '' : t).replace(/[&<>"]/g, c => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;'}[c]));
    const f = n => '₹' + safeNum(n).toLocaleString('en-IN');
    if (HT()) {
        const h = currentHouseType(), opt = noSel.selectedOptions[0];
        if (!h || !opt) return hide();
        const blk = opt.getAttribute('data-block');
        body.innerHTML = '<div class="d-flex justify-content-between align-items-baseline mb-2"><strong style="font-size:1.05rem">House ' + esc(opt.getAttribute('data-no')) + '</strong>' +
            '<span class="text-muted small">' + esc(h.name) + ' · ' + h.size + ' sq.yd' + (blk ? ' · Block ' + esc(blk) : '') + '</span></div>' +
            '<div class="sp-plan">' + (h.floor_plan
                ? '<a href="' + esc(h.floor_plan) + '" target="_blank" rel="noopener"><img src="' + esc(h.floor_plan) + '" alt="Floor plan"></a><div class="small text-muted mt-1">Floor plan · tap to open full size</div>'
                : '<div class="text-muted py-5">No floor plan uploaded for this house.</div>') + '</div>' +
            '<div class="mt-2">' + houseFacts(h) + '</div>' +
            '<div class="d-flex justify-content-between mt-2 p-2 rounded-3" style="background:#0f172a;color:#e2e8f0"><span>Plot ' + f(h.plot_cost) + ' + building ' + f(h.building_cost) + '</span><strong style="color:#fff">' + f(h.total) + '</strong></div>';
    } else {
        const pid = window.SELECTED_PROJECT_ID;
        window.PLOT_GRID = window.PLOT_GRID || {};
        if (!window.PLOT_GRID[pid]) {
            try { window.PLOT_GRID[pid] = (await (await fetch('<?= site_url("properties/plotgrid/") ?>' + pid, {credentials: 'same-origin'})).json()).plots || []; }
            catch (e) { window.PLOT_GRID[pid] = []; }
        }
        if (seq !== selPreviewSeq) return;   // a newer selection is already being drawn
        const plot = window.PLOT_GRID[pid].find(p => String(p.id) === String(id));
        if (!plot) return hide();
        body.innerHTML = plotDetailHtml(plot, safeNum(document.getElementById('unit_cost')?.value) || safeNum(window.PLOT_EFFECTIVE));
    }
    if (!document.getElementById('selPreviewCss')) {   // the 3D scene's styles, written for the picker popup
        const st = document.createElement('style');
        st.id = 'selPreviewCss';
        st.textContent = PLOT3D_CSS.split('#houseModal').join('#selection-preview-col');
        document.head.appendChild(st);
    }
    col.style.display = 'block';
}
function hideSelectionPreview() {
    selPreviewSeq++;
    const col = document.getElementById('selection-preview-col');
    if (col) col.style.display = 'none';
}

// Proceed to Payment (plan column): a pinned copy shows while the real button is off screen, so the member
// does not have to scroll past the whole plan to reach it.
function syncFloatProceed() {
    const real = document.getElementById('btn-proceed-to-payment');
    const ppc  = document.getElementById('payment-panel-col');
    let fl = document.getElementById('floatProceed');
    if (!real || !ppc) return;
    if (!fl) {
        fl = document.createElement('button');
        fl.type = 'button';
        fl.id = 'floatProceed';
        fl.className = 'btn-proceed-payment';
        fl.innerHTML = real.innerHTML;
        fl.addEventListener('click', () => real.click());
        document.body.appendChild(fl);
    }
    const panelOn = ppc.style.display === 'block' && ppc.offsetParent !== null;
    const pr = ppc.getBoundingClientRect(), rr = real.getBoundingClientRect();
    if (real.offsetParent === null) { fl.classList.remove('show'); return; }   // not on this step (plan card step 1)
    const realHidden = rr.top > window.innerHeight - 8;
    const payOn = document.getElementById('payment-mode-col')?.style.display === 'block';   // already on the payment step
    const show = panelOn && !payOn && !real.disabled && realHidden && pr.top < window.innerHeight - 80;
    fl.classList.toggle('show', show);
    if (show) {
        const card = real.parentElement.getBoundingClientRect();   // line it up with the plan card's body
        fl.style.left  = card.left + 'px';
        fl.style.width = card.width + 'px';
        fl.disabled = real.disabled;
    }
}
window.addEventListener('scroll', syncFloatProceed, { passive: true });
window.addEventListener('resize', () => { syncFloatProceed(); renderSelectionPreview(); });
document.addEventListener('click', () => setTimeout(syncFloatProceed, 0));

function onPlotChange() {
    const noSel  = document.getElementById('plot_no_sel');
    const opt    = noSel.options[noSel.selectedIndex];
    const plotId = opt ? opt.value : '';
    const plotNo = opt ? (opt.getAttribute('data-no') || '') : '';
    const size   = opt ? (parseInt(opt.getAttribute('data-size')) || (parseInt(document.getElementById('plot_size_sel').value) || 0)) : 0;

    setV('f_plot_id', plotId);
    setV('f_plot_no', plotNo);
    if (window.IS_HOUSING && window.SELECTED_PROJECT_ID) applyPlanRules(window.SELECTED_PROJECT_ID);   // a building may take the Rental plans
    syncProceedLock(plotId);
    setV('f_house_type_id', (HT() && plotId) ? (document.getElementById('plot_size_sel')?.value || '') : '');
    if (HT()) renderHousePicked(opt && plotId ? opt : null); else renderPlotPicked(opt && plotId ? opt : null);

    // Feed the existing engine: proj_units = plot size (unit_cost = effective).
    const projUnits = document.getElementById('proj_units');
    if (projUnits) projUnits.value = size;

    const area  = opt ? safeNum(opt.getAttribute('data-area')) : 0;
    // a shop plot sells at the project's shop rate (as the server prices it: ProjectPlotModel::applyShopPricing)
    const isShop = !window.IS_HOUSING && opt && plotId && opt.getAttribute('data-kind') === 'shop' && safeNum(window.SHOP_RATE) > 0;
    const eff   = isShop ? Math.round(safeNum(window.SHOP_RATE)) : window.PLOT_EFFECTIVE;
    if (!HT()) { const uc = document.getElementById('unit_cost'); if (uc) uc.value = eff; }
    const total = size * eff;

    // Plot areas are fractional; billing is per whole sq.yd. Say so plainly
    // rather than quietly charging for a different number than we display.
    const areaTxt = (area > 0 && Math.abs(area - size) > 0.004)
        ? `${area.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})} sq.yd · billed as ${size}`
        : `${size} sq.yd`;

    document.getElementById('plot_total_line').innerHTML =
        (size > 0 && plotId)
          ? `${window.IS_HOUSING ? 'House total (plot + building)' : 'Plot total'}: ₹${total.toLocaleString('en-IN')}<small>${plotNo} · ${areaTxt} × ₹${eff.toLocaleString('en-IN')}</small>`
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
    renderSelectionPreview();
    syncBrokerHold();
    if (window.HB) hbShow(plotId);   // design the house on this plot (its price replaces the plot total)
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
        url: '<?= site_url("properties/getproject/") ?>' + id + '?category=' + encodeURIComponent(window.SELECTED_CATEGORY || ''),
        type: 'GET', dataType: 'json',
        success(res) {
            jQuery('#page-loader').hide();
            jQuery('#main-content').fadeIn();
            if (!res || res.error) return;

            renderProjectDetails(res);

            // ── PLOT-2: plot-type projects use a plot picker, not a quantity stepper ──
            if (['plot', 'housing', 'both'].indexOf(res.project_type || 'unit') !== -1) { return renderPlotMode(res); }

            // Unit mode (farming): ensure the stepper is shown (e.g. after a
            // "Change project" from a plot project) and the plot cap is off.
            window.IS_PLOT_PROJECT = false;
            syncProceedLock('');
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
    if (!panel || !window.SELECTED_PROJECT_ID) return;   // the buyer went back before this project finished loading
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
    // RERA section 11(2): the registration number and the Authority's website, wherever the project is offered
    const rera = String(res.rera_numbers || '').trim();
    set('projectDetailRera', rera);
    document.getElementById('projectDetailReraItem')?.classList.toggle('d-none', !rera);
    document.getElementById('projectDetailReraSite')?.classList.toggle('d-none', !/rajasthan/i.test(res.state || location));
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
    // per keystroke, and this re-validates a coupon/Discount code against the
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
    applyPlanRules(window.SELECTED_PROJECT_ID);   // the booking amount depends on the quantity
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
          '<div style="background:linear-gradient(135deg,#4f5bd5,#2563eb);padding:26px 24px;text-align:center;color:#fff;">' +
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

    // Plot / housing projects: a plot or house must be chosen (in the popup) first.
    if (window.IS_PLOT_PROJECT && !document.getElementById('f_plot_id')?.value) {
        const _m = window.IS_HOUSING ? 'Please choose your house first.' : 'Please choose your plot first.';
        if (window.Swal) { Swal.fire({ icon: 'info', title: 'Choose your ' + (window.IS_HOUSING ? 'house' : 'plot'), text: _m }); } else { alert(_m); }
        if (typeof openPlotPopup === 'function') openPlotPopup();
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
        applyPlanRules(window.SELECTED_PROJECT_ID);   // the booking amount depends on the plot chosen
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

    // Code Discount: only visible when purchasing 4+ units (and not in registration flow)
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
    hideSelectionPreview();
    const psBody = document.getElementById('planStepsBody');
    if (psBody) psBody.dataset.step = '1';
    syncPlanWide();
    syncPlanStep();
    document.getElementById('payment-panel-col').style.display = 'block';
    document.getElementById('payment-mode-col').style.display  = 'none';
    setPurchaseStep('plan');

    document.getElementById('payment-panel-col').scrollIntoView({ behavior: 'smooth', block: 'start' });
    setTimeout(syncFloatProceed, 400);
}

// The plan card's own steps: 1 choose a plan (tabs + what is paid today), 2 that plan's details and registry charges,
// 3 discount codes (Proceed to Payment), then the Make Payment card.
function planStepName() {
    const scope = window.PLAN_GENERIC_RENDER ? document.getElementById('generic-plan-tabs') : document.getElementById('plan-tabs-row');
    const t = (scope || document).querySelector('.plan-tab.active .plan-tab-title');
    return t ? t.textContent.trim() : '';
}
function syncPlanStep() {
    const name = planStepName();
    const n = document.getElementById('psNextPlan'); if (n) n.textContent = name ? 'with ' + name : '';
    const p = document.getElementById('psPlanName'); if (p) p.textContent = name || '—';
    const t = document.getElementById('psPayToday'); if (t) t.textContent = (document.getElementById('s_net')?.textContent || '—').trim();
}
// Details (step 2) on a wide screen: the plan column widens into the two-part box (see .ps-wide).
function syncPlanWide() {
    const body = document.getElementById('planStepsBody'), col = document.getElementById('payment-panel-col');
    if (!body || !col) return;
    const wide = window.innerWidth >= 1400 && body.dataset.step === '2' && document.getElementById('payment-mode-col')?.style.display !== 'block';
    body.classList.toggle('ps-wide', wide);
    col.classList.toggle('ps-wide', wide);
}
window.addEventListener('resize', syncPlanWide);

function planStep(n) {
    const body = document.getElementById('planStepsBody');
    if (!body) return;
    body.dataset.step = String(n);
    setTimeout(syncPlanWide, 0);
    syncPlanStep();
    if (n < 3) document.getElementById('payment-mode-col').style.display = 'none';   // going back closes the payment card
    document.getElementById('payment-panel-col')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    setTimeout(syncFloatProceed, 300);
}
document.addEventListener('DOMContentLoaded', () => {
    const net = document.getElementById('s_net');
    if (net) new MutationObserver(syncPlanStep).observe(net, { childList: true, characterData: true, subtree: true });
    document.addEventListener('click', e => { if (e.target.closest('.plan-tab')) setTimeout(syncPlanStep, 0); });
});

// Below 1400px one step shows at a time (pick -> plan -> pay); wide desktops keep the three columns side by side.
function setPurchaseStep(step) {
    document.body.classList.toggle('mp-step-plan', step === 'plan');
    document.body.classList.toggle('mp-step-pay',  step === 'pay');
    // each step opens at the top of the page (after the callers' scrollIntoView, which would tuck the card under the top bar)
    if (window.innerWidth < 1400) setTimeout(() => window.scrollTo({ top: 0, behavior: 'smooth' }), 0);
}

// Back from the plan step to the house / plot picker; the chosen project, category and plot stay selected.
function backToPick() {
    unlockUnits();
    document.getElementById('purchaseUnitsCard')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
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
    // Built houses are bought on the milestone plan (or paid in full); the plot plans are for plots.
    const isHouse  = !!window.IS_HOUSING;
    const showPart = !isReg && planEligible('part',  qty);
    const showEmi  = !isReg && planEligible('emi',   qty) && !IS_FIRST_TIME_BROKER;
    const show90   = !isReg && planEligible('90day', qty);
    // Houses offer what Settings > Payment Plans > Houses switches on (no house catalogue yet: both, as before).
    const houseSet    = isHouse ? ((houseRuleSet(window.SELECTED_PROJECT_ID) || {}).plans || null) : null;
    const houseOffers = code => !houseSet || !!houseSet[code];
    const showMs   = !isReg && (window.MILESTONES || []).length > 1 && (isHouse ? houseOffers('milestone') : plotRuleSet(window.SELECTED_PROJECT_ID)?.milestone_offered !== false);   // houses: unless switched off; plots when the admin offers the staged plan
    const showFull = isHouse ? houseOffers('full') : (isReg || planEligible('full', qty));   // plots: unless disabled
    const tabMs    = document.getElementById('plan-tab-milestone');
    if (tabMs) { tabMs.classList.toggle('disabled', !showMs); tabMs.style.display = showMs ? '' : 'none'; }
    const tabFull  = document.getElementById('plan-tab-full');
    if (tabFull) { tabFull.classList.toggle('disabled', !showFull); tabFull.style.display = showFull ? '' : 'none'; }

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

    // Houses / rental: the admin's own plans as extra tabs (plots show them through the generic panel's own tabs).
    const tabsRowEl = document.getElementById('plan-tabs-row');
    if (tabsRowEl) tabsRowEl.querySelectorAll('.plan-tab-custom').forEach(t => t.remove());
    const customs = (isHouse && !isReg && houseSet)
        ? Object.values(houseSet).filter(p => !BUILTIN_PLANS.includes(p.code) && planEligible(p.code, qty)
            && !(p.instalments && p.instalments.type !== 'none' && IS_FIRST_TIME_BROKER))
            .sort((a, b) => (a.order || 0) - (b.order || 0))
        : [];
    const escT = t => String(t == null ? '' : t).replace(/[&<>"]/g, c => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;'}[c]));
    customs.forEach(p => {
        const t = document.createElement('div');
        t.className = 'plan-tab plan-tab-custom' + (p.code === selectedPlan ? ' active' : '');
        t.dataset.plan = p.code;
        t.id = 'plan-tab-' + p.code;
        t.onclick = () => selectPlan(p.code);
        const inst = p.instalments || {};
        const sub = p.subtitle || (inst.type === 'series' ? inst.count + ' instalments' : inst.type === 'explicit' ? (inst.items || []).length + ' instalments' : 'Settle in one payment');
        t.innerHTML = '<span class="plan-tab-title">' + escT(p.label) + '</span><span class="plan-tab-sub">' + escT(sub) + '</span>';
        if (tabsRowEl) tabsRowEl.appendChild(t);
    });

    // If the currently-selected plan isn't eligible for this qty, switch to
    // the first available eligible one. Order of preference: part, emi, 90day.
    const eligibleNow = { full: showFull, part: showPart, emi: showEmi, '90day': show90, milestone: showMs };
    customs.forEach(p => { eligibleNow[p.code] = true; });
    if (!eligibleNow[selectedPlan]) {
        const firstAvail = (isHouse ? ['milestone', 'full', 'part', 'emi', '90day'].concat(customs.map(p => p.code)) : ['part', 'emi', '90day', 'milestone', 'full']).find(p => eligibleNow[p]);
        if (firstAvail) {
            selectedPlan = firstAvail;
            activatePlanTabUI(firstAvail);
            // The auto-switch changes the plan, so any applied Discount code needs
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

    // Houses / rental: an admin's own plan is shown by the generic panel (its own tab row stays hidden).
    const gw = document.getElementById('generic-plan-wrap');
    if (gw && window.IS_HOUSING) {
        const custom = !!customPlanRule(plan);
        gw.style.display = custom ? '' : 'none';
        const gt = document.getElementById('generic-plan-tabs');
        if (gt) gt.style.display = 'none';
        if (custom) document.getElementById('generic-plan-panel')?.classList.add('active');
    }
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
        if (fa) { fa.value = ''; delete fa.dataset.touched; }
        const fe = document.getElementById('full_amount_err');
        if (fe) fe.style.display = 'none';
    }
    selectedPlan = plan;
    const planName = document.getElementById('f_plan_name');
    planName.value = plan;
    console.log(planName.value);
    selectedMode = 'gateway'; // legacy compat — always gateway in new flow

    activatePlanTabUI(plan);

    // Re-derive the Code discount for the new plan. The same code can give a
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
    setPurchaseStep('pick');

    selectedPlan   = 'part';
    selectedMode   = 'gateway';
    roiDiscount    = 0;
    couponDiscount = 0;
    document.getElementById('paymentForm').dataset.submitted = '';
    syncFloatProceed();
    renderSelectionPreview();
}

// ── Charges paid at registry (plots): EDC, maintenance, PLC — the company's plot payment sheet ──────────────
window.PROJECT_CHARGES = { edc: 0, maint: 0, maintSq: 0, maintLabel: '', plcS: 0, plcD: 0, plcT: 0 };
const money2 = n => '₹' + (Math.round(safeNum(n) * 100) / 100).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

// Charges for the plot chosen right now, or null when this is not a plot purchase / nothing applies.
// "2" -> "for 2 years"; anything else is shown as typed.
function maintPeriod(lbl) {
    const s = String(lbl || '').trim();
    if (/^\d+(\.\d+)?$/.test(s)) return 'for ' + s + (parseFloat(s) === 1 ? ' year' : ' years');
    return s || 'fixed charge';
}

// Charges for the plot / house chosen right now (plots and houses alike), or null when nothing applies.
// EDC = plot size x the per-sq.yd rate; maintenance is fixed; PLC is a % of the plot's basic cost
// (for a house, its plot land cost — the building is not a location charge).
function registryCharges() {
    if (!window.IS_PLOT_PROJECT) return null;
    const c = window.PROJECT_CHARGES || {};
    // the purchase: plot, house or shop (project form › Additional charges switches)
    const kind = window.IS_HOUSING ? 'house' : (window.SELECTED_CATEGORY === 'shop' ? 'shop' : 'plot');
    if (!(c.chargesFor || ['plot', 'house', 'shop']).includes(kind)) return null;
    const size = parseInt(document.getElementById('proj_units')?.value) || 0;
    const noSel = document.getElementById('plot_no_sel');
    const opt = noSel && noSel.selectedIndex >= 0 ? noSel.options[noSel.selectedIndex] : null;
    if (!opt || !opt.value || size < 1) return null;
    const plc = opt.getAttribute('data-plc') || 'none';
    const price = masterGross > 0 ? masterGross : Math.round(size * safeNum(document.getElementById('unit_cost')?.value));
    const house = window.IS_HOUSING ? currentHouseType() : null;
    const hbq = window.HB ? window.HB_QUOTE : null;
    const basic = house ? safeNum(house.plot_cost) : (hbq ? safeNum(hbq.plot_cost) : price);   // what PLC is worked out on
    const pct = safeNum({ single: c.plcS, double: c.plcD, triple: c.plcT }[plc]);
    const of = house || hbq ? 'the plot land cost ' + money2(basic) : 'the basic cost';
    const r2 = n => Math.round(n * 100) / 100;
    const rows = [];
    if (safeNum(c.edc) > 0)   rows.push({ label: 'EDC (External Development Charges)', basis: money2(c.edc) + ' × ' + size + ' sq.yd', amount: r2(size * safeNum(c.edc)) });
    const maint = r2(safeNum(c.maint) + size * safeNum(c.maintSq));   // fixed + per sq.yd
    if (maint > 0)            rows.push({ label: 'Maintenance charge', basis: [safeNum(c.maint) > 0 ? money2(c.maint) : '', safeNum(c.maintSq) > 0 ? money2(c.maintSq) + ' × ' + size + ' sq.yd' : ''].filter(Boolean).join(' + ') + (c.maintLabel ? ' · ' + maintPeriod(c.maintLabel) : ''), amount: maint });
    if (pct > 0)              rows.push({ label: plc.charAt(0).toUpperCase() + plc.slice(1) + ' PLC (Preferential Location Charges)', basis: pct + '% of ' + of, amount: r2(basic * pct / 100) });
    (c.extra || []).forEach(x => {   // the admin's own charges (project form › Additional charges › Add charge)
        const a = safeNum(x.amount);
        if (a <= 0 || !(x.for || ['plot', 'house', 'shop']).includes(kind)) return;
        if (x.basis === 'per_sqyd')     rows.push({ label: x.name, basis: money2(a) + ' × ' + size + ' sq.yd', amount: r2(size * a) });
        else if (x.basis === 'percent') rows.push({ label: x.name, basis: a + '% of ' + of, amount: r2(basic * a / 100) });
        else                            rows.push({ label: x.name, basis: 'Fixed', amount: r2(a) });
    });
    if (!rows.length) return null;
    const total = r2(rows.reduce((s, r) => s + r.amount, 0));
    return { rows, total, basic, price, grand: r2(price + total), isHouse: !!house || !!window.HB };
}

function renderRegistryCharges() {
    const box = document.getElementById('registry-charges');
    if (!box) return;
    const rc = registryCharges();
    if (!rc) { box.innerHTML = ''; box.style.display = 'none'; return; }
    const esc = t => String(t == null ? '' : t).replace(/[&<>"]/g, c => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;'}[c]));
    box.style.display = '';
    box.innerHTML =
        '<details id="reg_details"' + (window.__regOpen !== false ? ' open' : '') + ' style="border:1px solid #bfdbfe;border-radius:10px;background:#f5f9ff;padding:10px 12px;font-size:.78rem;">' +
        '<summary style="cursor:pointer;font-weight:700;color:#1d4ed8;">Additional charges ' + money2(rc.total) +
        ' <span class="text-muted fw-normal">· at the time of registry · ' + (rc.isHouse ? 'total house cost ' : 'total plot cost ') + money2(rc.grand) + ' — tap to view</span></summary><div class="mt-2">' +
        rc.rows.map(r => '<div class="d-flex justify-content-between gap-2 py-1" style="border-bottom:1px dashed #dbeafe;"><span>' + esc(r.label) + '<small class="d-block text-muted">' + esc(r.basis) + '</small></span><strong class="text-nowrap">' + money2(r.amount) + '</strong></div>').join('') +
        '<div class="d-flex justify-content-between pt-1"><span>Additional charges (at the time of registry)</span><strong>' + money2(rc.total) + '</strong></div>' +
        '<div class="d-flex justify-content-between pt-1" style="color:#1d4ed8;"><span class="fw-bold">' + (rc.isHouse ? 'Total house cost (price + charges)' : 'Total plot cost (basic + charges)') + '</span><strong>' + money2(rc.grand) + '</strong></div>' +
        '</div></details>';
    const dd = document.getElementById('reg_details');
    if (dd) dd.addEventListener('toggle', () => { window.__regOpen = dd.open; });
}

// ── Milestone plan (built houses, and plots when the admin offers a staged plan) ─────────────────────────
window.MILESTONES = [];
// Whole-rupee stage amounts, the last stage absorbing the rounding — the same rule as the server's MilestonePlanService.
function msQuote(net) {
    const st = window.MILESTONES || [], n = st.length;
    // Booking amount set (house Milestone / plot Staged plan): it is stage 1; the later stages split the rest in proportion to their
    // percentages — the same rule as MilestonePlanService::quote() on the server.
    const bk = (window.MS_BOOKING > 0 && n > 1) ? Math.min(Math.round(window.MS_BOOKING), net) : null;
    const restPct  = bk !== null ? (st.slice(1).reduce((a, s) => a + safeNum(s.percent), 0) || 1) : 100;
    const restBase = bk !== null ? net - bk : net;
    let run = 0;
    return st.map((s, i) => {
        const amt = (i === 0 && bk !== null) ? bk
            : (i === n - 1) ? Math.round((net - run) * 100) / 100
            : Math.round(restBase * safeNum(s.percent) / restPct);   // whole rupees, the last stage takes the remainder (as the server)
        run += amt;
        return Object.assign({}, s, { amount: amt, share: net > 0 ? Math.round(amt / net * 10000) / 100 : 0 });
    });
}
function msNet()   { return Math.max(0, masterGross - roiDiscount - planOff() - couponDiscount); }
function msFirst() { const q = msQuote(msNet()); return q.length ? Math.round(q[0].amount) : 0; }

// What a house is sold on: configuration, built-up area, plot size and the rental return.
// ── House builder ─────────────────────────────────────────────────────────────
// Ready-made house types (the old house flow) vs a house the buyer designs (window.HB, from the project's settings).
function HT() { return !!window.IS_HOUSING && !window.HB; }
// Each option group starts on its Standard option (any spelling starting "stand"), and is priced like any other choice.
function hbEmptySel() {
    const options = {};
    (window.HB?.groups || []).forEach(g => {
        const std = (g.options || []).find(o => /^\s*stand/i.test(o.label));
        if (std) options[g.id] = std.id;
    });
    return { floors: 0, options, extras: {}, rooms: {}, floor_plan: '' };
}
window.HB_SEL = hbEmptySel();
window.HB_QUOTE = null;
window.HB_DONE = false;   // the buyer pressed "Use this design"; checkout waits for it
let hbTimer = null, hbSeq = 0, hbStep = 0, hbPlot = '', hbPlanName = '', hbPlanNote = '', hbPlanUrl = '', hbPlanRead = false, hbReading = false, hbReadSeq = 0;
const HB_FLOOR_NAMES = ['Ground', 'First', 'Second', 'Third', 'Fourth', 'Fifth', 'Sixth', 'Seventh', 'Eighth', 'Ninth', 'Tenth'];
const hbEsc = t => String(t == null ? '' : t).replace(/[&<>"]/g, c => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;'}[c]));
const hbInr = n => '₹' + Math.round(safeNum(n)).toLocaleString('en-IN');
const hbPlanLabel = n => n === 0 ? 'Ground floor only' : 'Ground + ' + n + ' floor' + (n > 1 ? 's' : '');
const hbRoomSets = () => (window.HB?.rooms || []);
const hbRoomBrands = r => (r.brands || []).filter(b => (b.goods || []).length);
let hbPickedBrand = {};   // room kind id → the brand picked for it
const hbNewRoomGoods = r => (hbRoomBrands(r).find(b => b.id === hbPickedBrand[r.id])?.goods || []).map(g => g.id);

function hbReset() {
    hbActiveFloor = -1;
    window.HB_SEL = hbEmptySel();
    window.HB_QUOTE = null;
    window.HB_DONE = false;
    hbPlot = ''; hbPlanName = ''; hbPlanNote = ''; hbPlanRead = false; hbReading = false; hbReadSeq++; hbStep = 0; hbPickedBrand = {};
    const p = document.getElementById('hbPanel'); if (p) { p.classList.add('d-none'); p.innerHTML = ''; }
    const gd = document.getElementById('hbGoodsDialog'); if (gd && gd.open) gd.close();
    const d = document.getElementById('hbDesignDialog'); if (d && d.open) d.close();
    hbRenderGst();
    setV('f_house_config', '');
}

// A plot was chosen: the design popup opens for it. The same plot again only re-prices (the plot code resets unit_cost).
function hbShow(plotId) {
    const p = document.getElementById('hbPanel');
    if (!p || !window.HB) return;
    if (!plotId) {
        p.classList.add('d-none');
        window.HB_QUOTE = null; window.HB_DONE = false; hbPlot = '';
        syncProceedLock('');
        return;
    }
    p.classList.remove('d-none');
    if (hbPlot === plotId) { hbRenderPanel(); hbQuote(); return; }
    hbPlot = plotId;
    hbStep = 0;
    hbQueue();
    hbRenderPanel();
    setTimeout(() => { if (hbPlot === plotId) hbOpen(); }, 300);   // lets the plot map popup finish closing
}
function hbQueue() {
    clearTimeout(hbTimer);
    window.HB_QUOTE = null; window.HB_DONE = false;
    syncProceedLock(document.getElementById('f_plot_id')?.value || '');
    hbRenderTotals();
    hbTimer = setTimeout(hbQuote, 250);
}

// ── The design popup: building plan → add-ons → fittings → the price ──
function hbSteps() {
    const s = [['upload', 'Floor plan']];
    if (!hbPlanRead) s.push(['plan', 'Building plan'], ['addons', 'Add-ons']);
    if (hbRoomSets().some(r => hbRoomBrands(r).length && hbRoomInstances(r).length)) s.push(['fittings', 'Fittings']);
    s.push(['price', 'Your price']);
    return s;
}
function hbOpen() {
    let d = document.getElementById('hbDesignDialog');
    if (!d) {
        d = document.createElement('dialog');
        d.id = 'hbDesignDialog';
        d.className = 'hb-design';
        d.innerHTML = '<div class="hb-d-head"><h5><i class="fas fa-house me-2"></i>Build your house</h5><button type="button" class="btn-close ms-auto" data-hb-x aria-label="Close"></button></div>'
            + '<div class="hb-d-steps" id="hbDSteps"></div><div class="hb-d-body" id="hbDBody"></div>'
            + '<div class="hb-d-foot"><div class="hb-d-total"><small>Plot + build</small><strong id="hbDTotal"></strong></div>'
            + '<button type="button" class="btn btn-sm btn-light ms-auto" id="hbDBack"><i class="fas fa-arrow-left me-1"></i> Back</button><button type="button" class="btn btn-sm btn-primary" id="hbDNext"></button></div>';
        document.body.appendChild(d);
        d.addEventListener('click', hbDialogClick);
        d.addEventListener('change', hbDialogChange);
        d.addEventListener('close', hbRenderPanel);
    }
    if (!d.open) d.showModal();
    hbRender();
}
function hbRenderSteps() {
    const steps = hbSteps();
    hbStep = Math.min(hbStep, steps.length - 1);
    document.getElementById('hbDSteps').innerHTML = steps.map((s, i) => '<button type="button" data-hb-go="' + i + '" class="' + (i === hbStep ? 'on' : (i < hbStep ? 'done' : '')) + '"><span>' + (i + 1) + '</span>' + s[1] + '</button>').join('');
    return steps;
}
function hbRender() {
    const steps = hbRenderSteps();
    const body = document.getElementById('hbDBody');
    const kind = steps[hbStep][0];
    body.innerHTML = kind === 'upload' ? hbUploadHtml() : kind === 'plan' ? hbPlanHtml() : kind === 'addons' ? hbAddonsHtml() : kind === 'fittings' ? hbFittingsHtml()
        : '<div class="hb-bd hb-bd-live mt-0"></div>';
    body.scrollTop = 0;
    document.getElementById('hbDBack').style.visibility = hbStep ? '' : 'hidden';
    hbRenderTotals();
}
function hbPlanHtml() {
    const plans = window.HB_QUOTE?.plans || [], max = window.HB.max_upper_floors || 0;
    const plusGst = (window.HB.taxes || []).some(t => safeNum(t.rate) > 0) ? ' <span class="hb-plus-gst">+ GST</span>' : '';
    let h = '<p class="hb-d-lead">How many floors do you want to build on this plot?</p><div class="hb-plans">';
    for (let n = 0; n <= max; n++) {
        const p = plans[n];
        h += '<button type="button" class="hb-plan' + (n === window.HB_SEL.floors ? ' on' : '') + '" data-hb-plan="' + n + '">'
            + '<span class="hb-plan-art">' + '<i></i>'.repeat(n + 1) + '</span><strong>' + hbPlanLabel(n) + '</strong>'
            + '<small>' + (p ? p.built_up_sqft.toLocaleString('en-IN') + ' sq. ft built' : '&nbsp;') + '</small>'
            + '<em>' + (p ? hbInr(p.amount) + plusGst : '') + '</em></button>';
    }
    return h + '</div><div class="small text-muted mt-2">Building cost before add-ons and GST.</div>';
}
function hbQtyHtml(attrs, q) {
    return '<span class="hb-qty" ' + attrs + '><button type="button" data-d="-1" aria-label="Less">−</button><strong>' + q + '</strong><button type="button" data-d="1" aria-label="More">+</button></span>';
}
// This floor's rooms of a set, one list of chosen goods per room. Starts at the included number; the buyer can go down to none.
function hbAvailableOnFloor(item, floor, matchRoom = false) {
    if ((window.HB_SEL.floor_additions?.[floor] || []).includes(item.name.trim().toLowerCase())) return true;
    if (Array.isArray(item.floors) && !item.floors.includes(floor)) return false;
    return !matchRoom || hbRoomSets().filter(r => r.name.trim().toLowerCase() === item.name.trim().toLowerCase()).every(r => hbAvailableOnFloor(r, floor));
}
function hbRoomList(r, f) {
    if (!hbAvailableOnFloor(r, Number(f))) return [];
    const all = window.HB_SEL.rooms[r.id] = window.HB_SEL.rooms[r.id] || {};
    if (!all[f]) {
        all[f] = [];
        while (all[f].length < (r.included || 0)) all[f].push(hbNewRoomGoods(r));
    }
    return all[f];
}
function hbHiddenFloorItems(floor) {
    const hidden = new Map();
    const add = (item, matchRoom) => {
        if (!hbAvailableOnFloor(item, floor, matchRoom)) hidden.set(item.name.trim().toLowerCase(), item.name.trim());
    };
    hbRoomSets().forEach(r => add(r, false));
    (window.HB.groups || []).forEach(g => add(g, true));
    return Array.from(hidden, ([key, name]) => ({key, name}));
}
function hbAddHiddenFloorItem(floor, key) {
    if (!hbHiddenFloorItems(floor).some(item => item.key === key)) return;
    const sel = window.HB_SEL;
    sel.floor_additions = sel.floor_additions || {};
    sel.floor_additions[floor] = [...new Set([...(sel.floor_additions[floor] || []), key])];
    hbRoomSets().filter(r => r.name.trim().toLowerCase() === key).forEach(r => {
        const list = hbRoomList(r, floor);
        if (!list.length) {
            while (list.length < Math.min(r.max, Math.max(1, r.included || 0))) list.push(hbNewRoomGoods(r));
        }
    });
}
function hbOpenFloorAdditions() {
    const floor = hbActiveFloor;
    if (floor < 0) return;
    let dialog = document.getElementById('hbFloorAddDialog');
    if (!dialog) {
        dialog = document.createElement('dialog');
        dialog.id = 'hbFloorAddDialog';
        dialog.className = 'hb-design hb-floor-add-dialog';
        document.body.appendChild(dialog);
        dialog.addEventListener('click', e => {
            if (e.target === dialog || e.target.closest('[data-add-close]')) return dialog.close();
            const button = e.target.closest('[data-add-hidden]');
            if (!button) return;
            hbAddHiddenFloorItem(Number(dialog.dataset.floor), button.dataset.addHidden);
            dialog.close();
            document.getElementById('hbFloorEditor').outerHTML = hbFloorDetailsHtml();
            hbRenderSteps();
            hbQueue();
            document.querySelector('[data-hb-add-hidden]')?.focus();
        });
    }
    dialog.dataset.floor = floor;
    dialog.innerHTML = '<div class="hb-d-head"><h5>Add to ' + HB_FLOOR_NAMES[floor] + ' floor</h5><button type="button" class="btn-close ms-auto" data-add-close aria-label="Close"></button></div><div class="hb-d-body"><p class="hb-d-lead">Add a room or material to this floor. Matching room and material controls are added together.</p><div class="hb-floor-rooms">'
        + hbHiddenFloorItems(floor).map(item => '<div class="hb-card"><div class="hb-card-text"><strong>' + hbEsc(item.name) + '</strong></div><button type="button" class="btn btn-sm btn-outline-primary" data-add-hidden="' + hbEsc(item.key) + '">+ Add</button></div>').join('') + '</div></div>';
    dialog.showModal();
}
let hbActiveFloor = -1;
function hbFloorOptions() {
    const sel = window.HB_SEL;
    sel.floor_options = sel.floor_options || {};
    for (let f = 0; f <= sel.floors; f++) {
        if (!sel.floor_options[f]) sel.floor_options[f] = { ...sel.options };
    }
    return sel.floor_options;
}
function hbFloorDetailsHtml() {
    if (hbActiveFloor > window.HB_SEL.floors) hbActiveFloor = -1;
    hbFloorOptions();
    let h = '<div class="hb-floor-tabs" role="tablist" aria-label="Choose a floor">';
    for (let f = 0; f <= window.HB_SEL.floors; f++) {
        h += '<button type="button" role="tab" id="hbFloorTab' + f + '" aria-controls="hbFloorDetails" aria-selected="' + (f === hbActiveFloor) + '" data-hb-floor="' + f + '" class="hb-floor-tab' + (f === hbActiveFloor ? ' on' : '') + '"><i class="fas fa-layer-group" aria-hidden="true"></i>' + HB_FLOOR_NAMES[f] + ' floor</button>';
    }
    if (hbActiveFloor < 0) return '<div id="hbFloorEditor">' + h + '</div><section id="hbFloorDetails" hidden></section></div>';
    h += '</div><section id="hbFloorDetails" class="hb-floor-details" role="tabpanel" aria-labelledby="hbFloorTab' + hbActiveFloor + '"><h6>' + HB_FLOOR_NAMES[hbActiveFloor] + ' floor <button type="button" class="btn btn-sm btn-outline-primary ms-auto" data-hb-add-hidden' + (hbHiddenFloorItems(hbActiveFloor).length ? '' : ' disabled') + '>+ Add</button></h6>' + hbMaterialsHtml(hbActiveFloor);
    h += '<div class="hb-floor-rooms">' + hbRoomSets().filter(r => hbAvailableOnFloor(r, hbActiveFloor)).map(r => '<div class="hb-card"><div class="hb-card-text"><strong>' + hbEsc(r.name) + '</strong><small>' + r.included + ' included' + (r.max > r.included ? ' · ' + hbInr(r.extra_price) + ' each additional' : '') + '</small></div>'
        + hbQtyHtml('data-room="' + hbEsc(r.id) + '" data-floor="' + hbActiveFloor + '" data-min="0" data-max="' + r.max + '"', hbRoomList(r, hbActiveFloor).length) + '</div>').join('') + '</div></section>';
    return '<div id="hbFloorEditor">' + h + '</div>';
}
function hbMaterialsHtml(floor) {
    const hb = window.HB, choices = hbFloorOptions()[floor];
    const groups = (hb.groups || []).filter(g => hbAvailableOnFloor(g, floor, true));
    if (!groups.length) return '';
    return '<section class="hb-materials"><div class="hb-sec">Choose Material</div><div class="hb-cards">' + groups.map(g => '<div class="hb-card hb-card-col"><label for="hbGrp' + hbEsc(g.id) + '">' + hbEsc(g.name) + '</label>'
        + '<select class="form-select form-select-sm" id="hbGrp' + hbEsc(g.id) + '" data-hb-group="' + hbEsc(g.id) + '" data-material-floor="' + floor + '"><option value="">Not needed</option>'
        + (g.options || []).map(o => '<option value="' + hbEsc(o.id) + '"' + (choices[g.id] === o.id ? ' selected' : '') + '>' + hbEsc(o.label) + (safeNum(o.price) > 0 ? ' · +' + hbInr(o.price) : '') + '</option>').join('')
        + '</select></div>').join('') + '</div></section>';
}
function hbAddonsHtml() {
    const hb = window.HB, sel = window.HB_SEL;
    const card = (title, sub, control) => '<div class="hb-card"><div class="hb-card-text"><strong>' + title + '</strong>' + (sub ? '<small>' + sub + '</small>' : '') + '</div>' + control + '</div>';
    let h = '';
    h += hbFloorDetailsHtml();
    return h;
}
// Every room of this kind on the chosen floors: {floor, no, chosen goods}.
function hbRoomInstances(r) {
    const out = [];
    for (let f = 0; f <= window.HB_SEL.floors; f++) hbRoomList(r, f).forEach((chosen, no) => out.push({ f, no, chosen }));
    return out;
}
function hbFittingsHtml() {
    let h = '<p class="hb-d-lead">Choose a brand you want to use. Leave a room empty if you do not need any.</p>';
    hbRoomSets().filter(r => hbRoomBrands(r).length && hbRoomInstances(r).length).forEach(r => {
        const rooms = hbRoomInstances(r);
        h += '<div class="hb-room"><h6>' + hbEsc(r.name) + (rooms.length > 1 ? ' <small>' + rooms.length + ' rooms</small>' : '') + '</h6><div class="hb-cards">';
        h += hbRoomBrands(r).map(b => {
            const amount = rooms.reduce((sum, x) => sum + b.goods.filter(g => x.chosen.includes(g.id)).reduce((a, g) => a + safeNum(g.price), 0), 0);
            const picked = rooms.some(x => b.goods.some(g => x.chosen.includes(g.id)));
            return '<div class="hb-brand-card' + (picked ? ' on' : '') + '"><button type="button" class="hb-bc-main" aria-pressed="' + picked + '" data-hb-pick="' + hbEsc(b.id) + '" data-hb-room="' + hbEsc(r.id) + '"><strong>' + hbEsc(b.name) + '</strong>'
                + '<small>' + (picked ? 'Selected · ' + hbInr(amount) : b.goods.length + (b.goods.length === 1 ? ' item' : ' items')) + '</small></button>'
                + '<button type="button" class="hb-bc-view" data-hb-view="' + hbEsc(b.id) + '" data-hb-room="' + hbEsc(r.id) + '" title="View items" aria-label="View ' + hbEsc(b.name) + ' items"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></button></div>';
        }).join('');
        h += '</div></div>';
    });
    return h;
}
function hbOpenGoods(roomId, brandId) {
    const r = hbRoomSets().find(x => x.id === roomId), b = r && hbRoomBrands(r).find(x => x.id === brandId);
    if (!b) return;
    let d = document.getElementById('hbGoodsDialog');
    if (!d) {
        d = document.createElement('dialog');
        d.id = 'hbGoodsDialog';
        d.className = 'hb-design hb-goods';
        d.innerHTML = '<div class="hb-d-head"><h5 id="hbGTitle"></h5><button type="button" class="btn-close ms-auto" data-hb-x aria-label="Close"></button></div>'
            + '<div class="hb-d-body" id="hbGBody"></div>'
            + '<div class="hb-d-foot"><div class="hb-d-total"><small>Plot + build</small><strong id="hbGTotal"></strong></div><button type="button" class="btn btn-sm btn-primary ms-auto" data-hb-x>Done</button></div>';
        document.body.appendChild(d);
        d.addEventListener('click', e => {
            if (e.target === d || e.target.closest('[data-hb-x]')) return d.close();
            const good = e.target.closest('.hb-good');
            if (!good) return;
            const chosen = window.HB_SEL.rooms[good.dataset.fit][good.dataset.floor][+good.dataset.no], at = chosen.indexOf(good.dataset.g);
            if (at < 0) chosen.push(good.dataset.g); else chosen.splice(at, 1);
            good.classList.toggle('on', at < 0);
            good.setAttribute('aria-pressed', at < 0);
            hbQueue();
        });
        // back on the brand cards: their counts follow what was ticked
        d.addEventListener('close', () => { const body = document.getElementById('hbDBody'); if (body && hbSteps()[hbStep][0] === 'fittings') { const top = body.scrollTop; body.innerHTML = hbFittingsHtml(); body.scrollTop = top; } });
    }
    document.getElementById('hbGTitle').textContent = r.name + ' · ' + b.name;
    document.getElementById('hbGBody').innerHTML = hbRoomInstances(r).map(x => '<div class="hb-room"><h6>' + HB_FLOOR_NAMES[x.f] + ' floor · ' + hbEsc(r.name) + ' ' + (x.no + 1) + '</h6>'
        + '<div class="hb-cards">' + b.goods.map(g => '<button type="button" class="hb-good' + (x.chosen.includes(g.id) ? ' on' : '') + '" aria-pressed="' + x.chosen.includes(g.id) + '" data-fit="' + hbEsc(r.id) + '" data-floor="' + x.f + '" data-no="' + x.no + '" data-g="' + hbEsc(g.id) + '">'
            + '<strong>' + hbEsc(g.name) + '</strong><em>' + hbInr(g.price) + '</em>' + (g.remarks ? '<small>' + hbEsc(g.remarks) + '</small>' : '') + '</button>').join('')
        + '</div></div>').join('');
    hbRenderTotals();
    d.showModal();
}
function hbDialogClick(e) {
    const d = e.currentTarget, sel = window.HB_SEL;
    if (e.target.closest('[data-hb-add-hidden]')) return hbOpenFloorAdditions();
    const floorTab = e.target.closest('[data-hb-floor]');
    if (floorTab) {
        hbActiveFloor = +floorTab.dataset.hbFloor;
        document.getElementById('hbFloorEditor').outerHTML = hbFloorDetailsHtml();
        document.getElementById('hbFloorTab' + hbActiveFloor).focus();
        return;
    }

    if (e.target === d || e.target.closest('[data-hb-x]')) return d.close();
    const info = e.target.closest('.hb-i');
    if (info) { info.closest('.hb-bd')?.querySelector('.hb-tax-detail')?.classList.toggle('open'); return; }
    const go = e.target.closest('[data-hb-go]');
    if (go) { hbStep = +go.dataset.hbGo; return hbRender(); }
    if (e.target.closest('#hbDBack')) { hbStep = Math.max(0, hbStep - 1); return hbRender(); }
    if (e.target.closest('#hbDNext')) {
        if (hbReading) return;
        if (hbStep < hbSteps().length - 1) { hbStep++; return hbRender(); }
        if (!window.HB_QUOTE) return;
        window.HB_DONE = true;
        syncProceedLock(document.getElementById('f_plot_id')?.value || '');
        return d.close();
    }
    if (e.target.closest('#hbSkipPlan')) { hbStep = 1; return hbRender(); }
    if (e.target.closest('#hbPlanRedo')) { hbPlanReset(); hbRender(); return hbQueue(); }
    if (e.target.closest('#hbPlanManual')) { hbPlanRead = false; hbPlanNote = ''; hbManualRooms(); hbStep = 1; hbRender(); return hbQueue(); }
    const view = e.target.closest('[data-hb-view]');
    if (view) return hbOpenGoods(view.dataset.hbRoom, view.dataset.hbView);
    const pick = e.target.closest('[data-hb-pick]');
    if (pick) {
        // One brand per kind of room: picking it selects all its goods in every room; picking it again clears them.
        const r = hbRoomSets().find(x => x.id === pick.dataset.hbRoom), brand = hbRoomBrands(r).find(b => b.id === pick.dataset.hbPick);
        const rooms = hbRoomInstances(r), wasOn = rooms.some(x => brand.goods.some(g => x.chosen.includes(g.id)));
        hbPickedBrand[r.id] = wasOn ? '' : brand.id;
        rooms.forEach(x => { x.chosen.length = 0; if (!wasOn) x.chosen.push(...brand.goods.map(g => g.id)); });
        const body = document.getElementById('hbDBody'), top = body.scrollTop;
        body.innerHTML = hbFittingsHtml();
        body.scrollTop = top;
        return hbQueue();
    }
    const plan = e.target.closest('[data-hb-plan]');
    if (plan) {
        sel.floors = +plan.dataset.hbPlan;
        hbRoomSets().forEach(hbRoomInstances);   // new floors' rooms are priced straight away
        d.querySelectorAll('.hb-plan').forEach(b => b.classList.toggle('on', b === plan));
        return hbQueue();
    }
    const b = e.target.closest('.hb-qty button');
    if (!b) return;
    const box = b.closest('.hb-qty'), delta = parseInt(b.dataset.d), max = parseInt(box.dataset.max) || 0;
    let q;
    if (box.dataset.floors) {
        sel.floors = Math.min(max, Math.max(0, sel.floors + delta));
        hbRoomSets().forEach(hbRoomInstances);
        document.getElementById('hbDBody').innerHTML = hbFoundHtml(false);
        return hbQueue();
    }
    if (box.dataset.room) {
        const list = hbRoomList(hbRoomSets().find(r => r.id === box.dataset.room), box.dataset.floor);
        q = Math.min(max, Math.max(parseInt(box.dataset.min) || 0, list.length + delta));
        while (list.length < q) list.push(hbNewRoomGoods(hbRoomSets().find(r => r.id === box.dataset.room)));
        list.length = q;
    } else {
        q = Math.min(max, Math.max(0, (sel.extras[box.dataset.e] || 0) + delta));
        if (q > 0) sel.extras[box.dataset.e] = q; else delete sel.extras[box.dataset.e];
    }
    box.querySelector('strong').textContent = q;
    hbRenderSteps();   // Fittings goes away when no room is left to fit
    const scene = document.getElementById('hbScene'); if (scene) scene.innerHTML = hbSceneHtml(false);
    hbQueue();
}
function hbDialogChange(e) {
    const t = e.target, sel = window.HB_SEL;
    if (t.id === 'hbPlanFile') return hbPlanChosen(t.files && t.files[0]);
    if (t.dataset.hbGroup) {
        sel.options[t.dataset.hbGroup] = t.value;
        Object.values(hbFloorOptions()).forEach(choices => { choices[t.dataset.hbGroup] = t.value; });
        hbQueue();
    }
}

// ── The price: from the server, the figure checkout charges ──
function hbBreakdownHtml(q) {
    const r = (a, b, c) => '<div class="r' + (c ? ' ' + c : '') + '"><span>' + a + '</span><span>' + b + '</span></div>';
    let h = r('Plot · ' + q.units + ' sq. yd × ' + hbInr(q.plot_rate), hbInr(q.plot_cost));
    h += r('Build · ' + q.built_up_sqft.toLocaleString('en-IN') + ' sq. ft × ' + hbInr(q.build_rate), hbInr(q.construction));
    q.floors.forEach(f => { h += r(hbEsc(f.name) + (f.adds || []).map(a => ' + ' + hbEsc(a)).join(''), f.sqft.toLocaleString('en-IN') + ' sq. ft', 'sub'); });
    (q.charges || []).forEach(c => { h += r(hbEsc(c.name), hbInr(c.amount)); });
    const lines = new Map();
    const addLine = (key, label, price, qty = 1) => {
        const line = lines.get(key) || {label, total:0, qty:0};
        line.total += price; line.qty += qty; lines.set(key, line);
    };
    q.options.forEach(o => addLine(JSON.stringify(['material', o.group_id, o.option_id, o.price]), o.group + ': ' + o.label, o.price));
    (q.rooms || []).forEach(l => {
        if (l.added > 0) addLine('room:' + l.room_id, 'Additional ' + l.room, l.added_total, l.added);
        l.chosen.forEach(g => addLine(JSON.stringify(['goods', l.room_id, g.brand, g.name, g.price]), l.room + ': ' + g.brand + ' ' + g.name, g.price));
    });
    lines.forEach(line => { h += r(hbEsc(line.label) + (line.qty > 1 ? ' <small>(+' + (line.qty - 1) + ')</small>' : ''), hbInr(line.total)); });
    if (q.taxes.length) {
        h += r('GST on construction <button type="button" class="hb-i" aria-label="GST details" title="GST details">i</button>', hbInr(q.tax_total));
        h += '<div class="hb-tax-detail">' + q.taxes.map(t => hbEsc(t.name) + ' ' + t.percent + '% of ' + hbInr(q.construction_total) + ' = ' + hbInr(t.amount)).join('<br>')
           + '<br>Applied to the construction total (building, add-ons and fittings), not the plot.</div>';
    }
    return h + r('Plot + build total', hbInr(q.total), 'tot');
}
function hbRenderTotals() {
    const q = window.HB_QUOTE, wait = '<span class="text-muted">Working out the price…</span>';
    document.querySelectorAll('.hb-bd-live').forEach(b => { if (q) b.innerHTML = hbBreakdownHtml(q); else if (!b.innerHTML.trim()) b.innerHTML = wait; });
    ['hbDTotal', 'hbGTotal'].forEach(id => { const t = document.getElementById(id); if (t) t.textContent = q ? hbInr(q.total) : '…'; });
    const n = document.getElementById('hbDNext');
    if (n) {
        const last = hbStep >= hbSteps().length - 1;
        n.innerHTML = last ? '<i class="fas fa-check me-1"></i> Use this design' : 'Next <i class="fas fa-arrow-right ms-1"></i>';
        n.disabled = hbReading || (last && !q);
    }
    const plans = document.querySelector('#hbDBody .hb-plans');
    if (plans && q && !plans.querySelector('.hb-plan em')?.textContent) document.getElementById('hbDBody').innerHTML = hbPlanHtml();
}
// The panel beside the picker: the finished design, or the way back into the popup.
function hbRenderPanel() {
    const p = document.getElementById('hbPanel');
    if (!p || !window.HB || !hbPlot) return;
    const done = window.HB_DONE;
    p.innerHTML = '<h6><i class="fas fa-house"></i> ' + (done ? hbPlanLabel(window.HB_SEL.floors) : 'Design your house')
        + '<button type="button" class="btn btn-sm btn-outline-primary ms-auto" id="hbOpenDesign">' + (done ? 'Change design' : 'Continue') + '</button></h6>'
        + (done ? '' : '<div class="small text-muted mb-2">Finish the design and press <strong>Use this design</strong> to continue to payment.</div>')
        + '<div class="hb-bd hb-bd-live"></div>';
    p.querySelector('#hbOpenDesign').addEventListener('click', hbOpen);
    p.querySelector('.hb-bd').addEventListener('click', e => { if (e.target.closest('.hb-i')) p.querySelector('.hb-tax-detail')?.classList.toggle('open'); });
    hbRenderTotals();
}
function hbRenderGst() {
    const box = document.getElementById('hbGstLine'), q = window.HB ? window.HB_QUOTE : null;
    if (!box) return;
    if (!q || !q.taxes.length) { box.style.display = 'none'; return; }
    box.style.display = '';
    box.innerHTML = '<div class="r"><span>GST on construction (included in the price)</span><span class="text-nowrap">' + money2(q.tax_total) + '</span></div>'
        + '<small>' + q.taxes.map(t => hbEsc(t.name) + ' ' + t.percent + '% of ' + money2(q.construction_total) + ' = ' + money2(t.amount)).join(' · ') + '</small>';
}
function hbQuote() {
    const plotId = document.getElementById('f_plot_id')?.value || '';
    if (!window.HB || !plotId) return;
    hbFloorOptions();
    const seq = ++hbSeq, cfg = JSON.stringify(window.HB_SEL);
    fetch('<?= site_url('properties/house-quote/') ?>' + window.SELECTED_PROJECT_ID + '?plot_id=' + encodeURIComponent(plotId) + '&house_config=' + encodeURIComponent(cfg),
          { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(r => r.json().then(d => ({ ok: r.ok, d })))
        .then(({ ok, d }) => {
            if (seq !== hbSeq) return;   // a newer change is on its way
            if (!ok || !d.quote) { document.querySelectorAll('.hb-bd-live').forEach(b => { b.innerHTML = '<span class="text-danger">' + hbEsc(d.error || 'This house could not be priced.') + '</span>'; }); return; }
            const q = d.quote;
            window.HB_QUOTE = q;
            setV('f_house_config', cfg);
            const uc = document.getElementById('unit_cost'); if (uc) uc.value = d.unit_cost;   // total ÷ sq. yd: the engine's units × rate = this total
            hbRenderTotals();
            hbRenderGst();
            const tl = document.getElementById('plot_total_line');
            if (tl) tl.innerHTML = 'Plot + build total: ₹' + Math.round(q.total).toLocaleString('en-IN') + '<small>' + q.units + ' sq. yd plot · ' + q.built_up_sqft.toLocaleString('en-IN') + ' sq. ft built</small>';
            calculateTotal();
            refreshLockedPlot();
            syncProceedLock(plotId);
        })
        .catch(() => { document.querySelectorAll('.hb-bd-live').forEach(b => { b.innerHTML = '<span class="text-danger">Could not reach the server. Please try again.</span>'; }); });
}

// ── First step: the buyer's own floor plan. An image is read in the browser for its floors and rooms; the buyer checks
// what was found and goes straight to Fittings. No plan, a PDF or an unreadable plan goes through the manual steps. ──
function hbUploadHtml() {
    if (hbReading) {
        return '<div class="hb-scan">' + (hbPlanUrl ? '<img src="' + hbPlanUrl + '" alt="Your floor plan"><i class="hb-scan-bar"></i>' : '') + '</div>'
            + '<p class="hb-d-lead text-center mt-2 mb-0">Reading your floor plan… <strong id="hbReadPct"></strong></p>';
    }
    if (hbPlanRead) return hbFoundHtml(true);
    return '<p class="hb-d-lead">Have a floor plan? Upload it and we will set up your floors and rooms from it.</p>'
        + '<label class="hb-drop"><input type="file" id="hbPlanFile" aria-label="Upload your floor plan" accept=".pdf,.jpg,.jpeg,.png,.webp"><i class="fas fa-cloud-upload-alt"></i><strong>Upload your floor plan</strong><small>Image or PDF, up to 10 MB</small></label>'
        + (hbPlanNote ? '<div class="hb-plan-note">' + hbEsc(hbPlanNote) + '</div>' : '')
        + (hbPlanName && window.HB_SEL.floor_plan ? '<div class="small text-muted mt-2">✓ ' + hbEsc(hbPlanName) + ' attached</div>' : '')
        + '<button type="button" class="btn btn-sm btn-light w-100 mt-3" id="hbSkipPlan">I don\'t have a plan, choose my floors</button>';
}
function hbFoundHtml(animate) {
    const sel = window.HB_SEL, max = window.HB.max_upper_floors || 0;
    let h = '<div class="hb-found"><div class="hb-found-scene" id="hbScene">' + hbSceneHtml(animate) + '</div><div class="hb-found-list">'
        + '<div class="hb-sec">We found this in ' + hbEsc(hbPlanName) + ' <small>change anything that is wrong</small></div>'
        + '<div class="hb-card"><div class="hb-card-text"><strong>' + hbPlanLabel(sel.floors) + '</strong></div>' + hbQtyHtml('data-floors="1" data-max="' + max + '"', sel.floors) + '</div>';
    h += hbFloorDetailsHtml();
    return h + (hbPlanNote ? '<div class="hb-plan-note">' + hbEsc(hbPlanNote) + '</div>' : '')
        + '<div class="d-flex gap-2 mt-3"><button type="button" class="btn btn-sm btn-light flex-fill" id="hbPlanRedo">Upload another plan</button>'
        + '<button type="button" class="btn btn-sm btn-light flex-fill" id="hbPlanManual">Set it up manually</button></div></div></div>';
}
// The house, floor on floor, drawn at an angle: it builds itself up when a plan has just been read.
function hbSceneHtml(animate) {
    const sel = window.HB_SEL, W = 136, D = 90, H = 34;
    const pt = (x, y, z) => ((x - y) * .866).toFixed(1) + ',' + ((x + y) * .5 - z).toFixed(1);
    const poly = (fill, pts) => '<polygon fill="' + fill + '" stroke="#1d4ed8" stroke-width=".8" points="' + pts.join(' ') + '"/>';
    // a window on the right-hand wall, at a spot along it
    const win = (z, a) => poly('#eff6ff', [pt(W, D * a, z + 10), pt(W, D * (a + .16), z + 10), pt(W, D * (a + .16), z + 24), pt(W, D * a, z + 24)]);
    let h = '';
    for (let f = 0; f <= sel.floors; f++) {
        const z = f * H;
        h += '<g class="hb-rise" style="--f:' + f + '">'
            + poly('#93c5fd', [pt(0, D, z), pt(W, D, z), pt(W, D, z + H), pt(0, D, z + H)])
            + poly('#60a5fa', [pt(W, 0, z), pt(W, D, z), pt(W, D, z + H), pt(W, 0, z + H)])
            + win(z, .14) + win(z, .68)
            + (f === sel.floors ? poly('#dbeafe', [pt(0, 0, z + H), pt(W, 0, z + H), pt(W, D, z + H), pt(0, D, z + H)]) : '')
            + '<text x="' + ((W * .5 - D) * .866).toFixed(1) + '" y="' + ((W * .5 + D) * .5 - z - 13).toFixed(1) + '" text-anchor="middle" font-size="8" font-weight="700" fill="#1e3a8a" transform="skewY(30)" style="transform-box:fill-box;transform-origin:center">'
            + HB_FLOOR_NAMES[f] + ' floor</text>'
            + (f > 0 ? '<g data-balcony>'
                + poly('#dbeafe', [pt(W, 0, z + 3), pt(W + 16, 0, z + 3), pt(W + 16, D, z + 3), pt(W, D, z + 3)])
                + poly('#60a5fa', [pt(W + 16, 0, z), pt(W + 16, D, z), pt(W + 16, D, z + 3), pt(W + 16, 0, z + 3)])
                + poly('#bfdbfe', [pt(W + 16, 0, z + 3), pt(W + 16, D, z + 3), pt(W + 16, D, z + 14), pt(W + 16, 0, z + 14)])
                + poly('#93c5fd', [pt(W, D, z), pt(W + 16, D, z), pt(W + 16, D, z + 14), pt(W, D, z + 14)]) + '</g>' : '') + '</g>';
    }
    const roof = (sel.floors + 1) * H;
    h += '<g data-mumty>'
        + poly('#93c5fd', [pt(18, 42, roof), pt(52, 42, roof), pt(52, 42, roof + 25), pt(18, 42, roof + 25)])
        + poly('#60a5fa', [pt(52, 12, roof), pt(52, 42, roof), pt(52, 42, roof + 25), pt(52, 12, roof + 25)])
        + poly('#dbeafe', [pt(18, 12, roof + 25), pt(52, 12, roof + 25), pt(52, 42, roof + 25), pt(18, 42, roof + 25)]) + '</g>';
    const top = -roof - 18, bottom = (W + D) * .5 + 8, left = -D * .866 - 8, width = (W + D + (sel.floors > 0 ? 16 : 0)) * .866 + 16;
    return '<div class="hb3d' + (animate ? ' build' : '') + '" aria-hidden="true"><svg preserveAspectRatio="xMidYMid meet" viewBox="' + left.toFixed(1) + ' ' + top.toFixed(1) + ' ' + width.toFixed(1) + ' ' + (bottom - top).toFixed(1) + '">' + h + '</svg></div>';
}

let hbOcrReady = null;
function hbLoadOcr() {
    hbOcrReady = hbOcrReady || new Promise((ok, no) => {
        const sc = document.createElement('script');
        sc.src = 'https://cdn.jsdelivr.net/npm/tesseract.js@5.1.1/dist/tesseract.min.js';
        sc.onload = ok;
        sc.onerror = () => { hbOcrReady = null; no(new Error('reader')); };
        document.head.appendChild(sc);
    });
    return hbOcrReady;
}
// The words a room goes by on a plan; a room the admin named differently is matched on its own name.
function hbRoomPattern(name) {
    const n = String(name).toLowerCase();
    const known = [[/wash|bath|toilet/, 'bath\\s?room|bath|wash\\s?room|toilet|w\\.?c\\.?|lavatory|powder\\s?room'], [/kitchen/, 'kitchen|kit\\.'], [/bed/, 'bed\\s?room|master\\s?bed|m\\.?b\\.?r\\.?'],
                   [/living|drawing|lounge/, 'living|lounge|drawing'], [/dining/, 'dining|dinner'], [/pooja|puja/, 'pooja|puja|mandir|prayer'], [/balcony/, 'balcony|sit\\s?out'], [/stair/, 'stair\\w*']];
    const hit = known.find(k => k[0].test(n));
    return new RegExp('\\b(' + (hit ? hit[1] : n.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')) + ')(?![a-z])', 'gi');
}
const HB_FLOOR_WORDS = [/\bground\s*(floor|flr)\b/i, /\b(first|1st)\s*(floor|flr)\b/i, /\b(second|2nd)\s*(floor|flr)\b/i, /\b(third|3rd)\s*(floor|flr)\b/i, /\b(fourth|4th)\s*(floor|flr)\b/i, /\b(fifth|5th)\s*(floor|flr)\b/i];
// One reading of the plan: floor headings and room labels with where they sit (in the upright image's coordinates).
function hbParseLines(lines, map) {
    const heads = [], labels = [];
    let gPlus = -1;
    lines.forEach(l => {
        const t = l.text || '', b = l.bbox || {}, at = map((b.x0 + b.x1) / 2, (b.y0 + b.y1) / 2);
        const gp = t.match(/\bg\s*\+\s*(\d)\b/i);
        if (gp) gPlus = Math.max(gPlus, +gp[1]);
        HB_FLOOR_WORDS.forEach((re, f) => { if (re.test(t)) heads.push({ f, x: at.x, y: at.y }); });
        hbRoomSets().forEach(r => { (t.match(hbRoomPattern(r.name)) || []).forEach(() => labels.push({ id: r.id, x: at.x, y: at.y })); });
    });
    return { heads, labels, gPlus };
}
// Floors and rooms from the readings: each label belongs to the nearest floor heading; a reading can only add what another missed.
function hbFoundFrom(reads) {
    const heads = reads.flatMap(r => r.heads);
    const floors = Math.max(0, ...reads.map(r => r.gPlus), ...heads.map(h => h.f));
    const rooms = {};
    reads.forEach(read => {
        const counts = {};
        read.labels.forEach(l => {
            const near = heads.length ? heads.reduce((a, h) => Math.hypot(h.x - l.x, h.y - l.y) < Math.hypot(a.x - l.x, a.y - l.y) ? h : a).f : 0;
            const key = l.id + '|' + near;
            counts[key] = (counts[key] || 0) + 1;
        });
        Object.keys(counts).forEach(k => { rooms[k] = Math.max(rooms[k] || 0, counts[k]); });
    });
    return { floors, rooms, any: floors > 0 || Object.keys(rooms).length > 0 };
}
async function hbReadPlan(file) {
    await hbLoadOcr();
    const bmp = await createImageBitmap(file), W = bmp.width, H = bmp.height, big = Math.max(W, H);
    // Plans are mostly drawing with a few words, and labels are often sideways: no one reading finds them all,
    // so read sparse text at more than one size and turned both ways. hbFoundFrom keeps the most any reading found.
    const readings = [[0, 1], [0, 3], [270, 3], [90, 3]].map(([rot, size]) => [rot, Math.min(size, 3000 / big)]);
    let done = 0;
    const worker = await Tesseract.createWorker('eng', 1, { logger: m => {
        const el = document.getElementById('hbReadPct');
        if (el && m.status === 'recognizing text') el.textContent = Math.round((done + m.progress) / readings.length * 100) + '%';
    } });
    try {
        await worker.setParameters({ tessedit_pageseg_mode: '11' });
        const reads = [];
        for (const [rot, sc] of readings) {
            const w = W * sc, h = H * sc, c = document.createElement('canvas');
            c.width = rot % 180 ? h : w;
            c.height = rot % 180 ? w : h;
            const x = c.getContext('2d');
            x.fillStyle = '#fff';
            x.fillRect(0, 0, c.width, c.height);
            x.translate(c.width / 2, c.height / 2);
            x.rotate(rot * Math.PI / 180);
            x.drawImage(bmp, -w / 2, -h / 2, w, h);
            const r = await worker.recognize(c);
            // back to where the words sit on the upright plan, so they can be matched to floor headings
            const map = rot === 90 ? (a, b) => ({ x: b / sc, y: H - a / sc }) : rot === 270 ? (a, b) => ({ x: W - b / sc, y: a / sc }) : (a, b) => ({ x: a / sc, y: b / sc });
            reads.push(hbParseLines(r.data.lines || [], map));
            done++;
        }
        return hbFoundFrom(reads);
    } finally {
        worker.terminate();
    }
}
function hbApplyFound(found) {
    const sel = window.HB_SEL, max = window.HB.max_upper_floors || 0;
    sel.floors = Math.min(found.floors, max);
    sel.rooms = {};
    hbPickedBrand = {};
    hbRoomSets().forEach(r => {
        sel.rooms[r.id] = {};
        for (let f = 0; f <= sel.floors; f++) sel.rooms[r.id][f] = Array.from({ length: Math.min(r.max, found.rooms[r.id + '|' + f] || 0) }, () => []);
    });
    hbPlanRead = true;
    hbPlanNote = found.floors > max ? 'This plan shows more floors than this project allows, so it is set to ' + hbPlanLabel(max) + '.' : '';
}
// The file is kept privately for this design; an image is then read. Whatever cannot be read carries on by hand.
async function hbPlanChosen(file) {
    if (!file) return;
    hbPlanName = file.name; hbPlanNote = ''; hbPlanRead = false;
    const isImage = /^image\//.test(file.type);
    if (hbPlanUrl) URL.revokeObjectURL(hbPlanUrl);
    hbPlanUrl = isImage ? URL.createObjectURL(file) : '';
    hbReading = true;
    hbRender();
    const seq = ++hbReadSeq;
    const [saved, found] = await Promise.all([hbUploadPlan(file), isImage ? hbReadPlan(file).catch(() => null) : Promise.resolve(null)]);
    if (seq !== hbReadSeq) return;
    hbReading = false;
    if (!saved) {
        hbPlanName = '';
    } else if (found && found.any) {
        hbApplyFound(found);
    } else {
        hbPlanNote = isImage ? 'We could not read this plan automatically. It is attached; please choose your floors and rooms.'
                             : 'A PDF cannot be read automatically. It is attached; please choose your floors and rooms.';
    }
    hbRender();
    hbQueue();
}
function hbPlanReset() {
    hbActiveFloor = -1;
    hbReadSeq++;
    hbReading = false; hbPlanRead = false; hbPlanName = ''; hbPlanNote = '';
    window.HB_SEL.floor_plan = '';
    hbManualRooms();
}
// Back to the numbers a buyer starts from by hand.
function hbManualRooms() {
    window.HB_SEL.floors = 0;
    window.HB_SEL.rooms = {};
    hbPickedBrand = {};
}

// The buyer's own floor plan: uploaded privately; the design carries its token. Resolves to whether it was saved.
function hbUploadPlan(file) {
    const fd = new FormData(), csrf = document.querySelector('input[name^="csrf_"]');
    fd.append('floor_plan', file);
    if (csrf) fd.append(csrf.name, csrf.value);
    return fetch('<?= site_url('properties/house-floorplan') ?>', { method: 'POST', body: fd, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(r => r.json().then(d => ({ ok: r.ok, d })))
        .then(({ ok, d }) => {
            if (d.csrf && csrf) document.querySelectorAll('input[name="' + csrf.name + '"]').forEach(i => i.value = d.csrf);
            if (!ok || !d.token) { hbPlanNote = d.error || 'Upload failed. Please try again.'; return false; }
            window.HB_SEL.floor_plan = d.token;
            hbPlanName = d.name || hbPlanName;
            return true;
        })
        .catch(() => { hbPlanNote = 'Upload failed. Please try again.'; return false; });
}

function houseFacts(h) {
    if (!h) return '';
    const esc = t => String(t == null ? '' : t).replace(/[&<>"]/g, c => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;'}[c]));
    const f = n => '₹' + Math.round(safeNum(n)).toLocaleString('en-IN');
    const rows = [];
    if (h.unit_config)        rows.push(['Units', h.unit_config]);
    if (h.construction_area)  rows.push(['Construction area', h.construction_area]);
    rows.push(['Plot', h.size + ' sq.yd' + (h.plot_dimensions ? ' (' + h.plot_dimensions + ')' : '')]);
    const u = safeNum(h.rental_units), lo = safeNum(h.rent_min), hi = safeNum(h.rent_max);
    if (u > 0 && (lo > 0 || hi > 0)) {
        const mLo = u * lo, mHi = u * (hi || lo), tot = safeNum(h.total);
        rows.push(['Est. rent per unit', f(lo) + (hi && hi !== lo ? ' to ' + f(hi) : '') + ' / month']);
        rows.push(['Monthly rent (' + u + ' units)', f(mLo) + (mHi !== mLo ? ' to ' + f(mHi) : '')]);
        rows.push(['Annual rent', f(mLo * 12) + (mHi !== mLo ? ' to ' + f(mHi * 12) : '')]);
        if (tot > 0) rows.push(['Approx. yearly rent as % of price', (mLo * 12 / tot * 100).toFixed(2) + '%' + (mHi !== mLo ? ' to ' + (mHi * 12 / tot * 100).toFixed(2) + '%' : '')]);
    }
    // Plot & construction summary, as on the company's payment sheet.
    const fmt0 = n => money2(n);
    const byRate = h.plot_cost_mode === 'rate' && safeNum(h.plot_rate) > 0;
    const bySqft = h.building_cost_mode === 'per_sqft' && safeNum(h.construction_rate) > 0 && safeNum(h.construction_sqft) > 0;
    const gstPct = safeNum(h.construction_gst_percent);
    const consBase = bySqft ? Math.round(safeNum(h.construction_rate) * safeNum(h.construction_sqft)) : safeNum(h.building_cost);
    const gstOn = bySqft && gstPct > 0;
    const td = 'style="padding:4px 6px;border-top:1px solid #eef2f7;"', tr_ = 'style="padding:4px 6px;text-align:right;border-top:1px solid #eef2f7;"';
    const summary =
        '<table class="w-100 mb-2 ng-stack" style="border-collapse:collapse;font-size:.74rem;"><thead><tr style="color:#64748b;text-align:left;">' +
        '<th style="padding:4px 6px;">Description</th><th style="padding:4px 6px;">Area</th><th style="padding:4px 6px;text-align:right;">Rate</th><th style="padding:4px 6px;text-align:right;">Amount</th></tr></thead><tbody>' +
        '<tr><td ' + td + '>Plot land cost</td><td ' + td + '>' + h.size + ' sq.yd</td><td ' + tr_ + '>' + (byRate ? fmt0(h.plot_rate) : 'Fixed') + '</td><td ' + tr_ + '>' + fmt0(h.plot_cost) + '</td></tr>' +
        '<tr><td ' + td + '>Construction cost</td><td ' + td + '>' + (bySqft ? safeNum(h.construction_sqft).toLocaleString('en-IN') + ' sq.ft' : 'House') + '</td><td ' + tr_ + '>' + (bySqft ? fmt0(h.construction_rate) : 'Fixed') + '</td><td ' + tr_ + '>' + fmt0(gstOn ? consBase : h.building_cost) + '</td></tr>' +
        (gstOn ? '<tr><td ' + td + '>GST on construction (' + safeNum(h.construction_gst_percent) + '%)</td><td ' + td + '></td><td ' + tr_ + '></td><td ' + tr_ + '>' + fmt0(safeNum(h.building_cost) - consBase) + '</td></tr>' : '') +
        '<tr style="font-weight:700;"><td ' + td + '>Price (plot + house)</td><td ' + td + ' colspan="2">' + h.size + ' sq.yd plot + house</td><td ' + tr_ + '>' + fmt0(h.total) + '</td></tr>' +
        (function () {   // charges paid at registry belong in the total house cost
            const rc = (typeof registryCharges === 'function') ? registryCharges() : null;
            if (!rc) return '';
            return rc.rows.map(r => '<tr><td ' + td + '>' + esc(r.label) + '</td><td ' + td + ' colspan="2">' + esc(r.basis || 'at registry') + '</td><td ' + tr_ + '>' + fmt0(r.amount) + '</td></tr>').join('') +
                '<tr style="font-weight:800;color:#1d4ed8;"><td ' + td + '>Total house cost</td><td ' + td + ' colspan="2">price + charges at registry</td><td ' + tr_ + '>' + fmt0(safeNum(h.total) + rc.total) + '</td></tr>';
        })() +
        '</tbody></table>' +
        (h.cost_note ? '<div class="text-muted mb-2" style="font-size:.7rem;">' + esc(h.cost_note) + '</div>' : '');
    return '<div style="border:1px solid #e2e8f0;border-radius:10px;padding:8px 10px;background:#fff;font-size:.78rem;">' + summary +
        rows.map(r => '<div class="d-flex justify-content-between gap-3 py-1" style="border-bottom:1px dashed #eef2f7"><span class="text-muted">' + esc(r[0]) + '</span><strong class="text-end">' + esc(r[1]) + '</strong></div>').join('') +
        (h.roi_note ? '<div class="text-muted mt-1" style="font-size:.72rem;">' + esc(h.roi_note) + '</div>' : '') + '</div>';
}

function renderMilestonePanel(net) {
    const tb = document.getElementById('ms_rows');
    if (!tb) return;
    const q = msQuote(net), start = Date.now();
    const f = n => money2(n);
    const esc = t => String(t == null ? '' : t).replace(/[&<>"]/g, c => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;'}[c]));
    tb.innerHTML = q.map((s, i) => {
        // today, then each stage's due date
        const when = i === 0 ? 'Today' : new Date(start + s.due_days * 86400000).toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' });
        return '<tr style="border-top:1px solid #dbeafe;"><td style="padding:5px 6px;white-space:nowrap;">' + esc(when) + '</td>' +
            '<td style="padding:5px 6px;">' + esc(s.label) + '</td>' +
            '<td style="padding:5px 6px;text-align:right;">' + (window.MS_BOOKING > 0 ? s.share : safeNum(s.percent)) + '%</td>' +
            '<td style="padding:5px 6px;text-align:right;font-weight:700;">' + f(s.amount) + '</td></tr>';
    }).join('');
    const hbq = window.HB ? window.HB_QUOTE : null;
    if (hbq && hbq.taxes.length) {
        tb.innerHTML += '<tr style="border-top:1px solid #dbeafe;color:#475569;"><td style="padding:5px 6px;white-space:nowrap;">Included above</td>' +
            '<td style="padding:5px 6px;">GST on construction (' + esc(hbq.taxes.map(t => t.name + ' ' + t.percent + '%').join(' + ')) + ')</td>' +
            '<td style="padding:5px 6px;text-align:right;">&mdash;</td>' +
            '<td style="padding:5px 6px;text-align:right;font-weight:700;">' + f(hbq.tax_total) + '</td></tr>';
    }
    const rc = registryCharges();
    if (rc) {
        tb.innerHTML +=
            '<tr style="border-top:1px solid #dbeafe;"><td style="padding:5px 6px;white-space:nowrap;">At the time of registry</td>' +
            '<td style="padding:5px 6px;">' + esc(rc.rows.map(r => r.label.replace(/ \(.*\)$/, '')).join(' + ')) + '</td>' +
            '<td style="padding:5px 6px;text-align:right;">&mdash;</td>' +
            '<td style="padding:5px 6px;text-align:right;font-weight:700;">' + f(rc.total) + '</td></tr>' +
            '<tr style="border-top:2px solid #bfdbfe;"><td colspan="3" style="padding:6px;font-weight:700;">' + (rc.isHouse ? 'Total house cost' : 'Total plot cost') + '</td>' +
            '<td style="padding:6px;text-align:right;font-weight:800;color:#1d4ed8;">' + f(net + rc.total) + '</td></tr>';
    }
    const ss = document.getElementById('ms_sched_sum');
    if (ss) ss.textContent = 'Payment schedule · ' + q.length + ' stages' + (rc ? ' + registry' : '') + ' · Total ' + f(net + (rc ? rc.total : 0));
    // The total includes the charges paid at registry (EDC, maintenance, PLC); the stages above share the price only.
    const t = document.getElementById('ms_total');  if (t) t.textContent = f(net + (rc ? rc.total : 0));
    const tl = document.getElementById('ms_total_label');
    if (tl) tl.textContent = (window.IS_HOUSING ? 'Total house cost' : 'Total plot cost') + (rc ? ' (incl. registry charges)' : '');
    const d = document.getElementById('ms_today');  if (d) d.textContent = q.length ? f(q[0].amount) : '—';
    const info = document.getElementById('ms_house_info');
    if (info) info.innerHTML = window.IS_HOUSING ? houseFacts(currentHouseType()) : '';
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
    } else if (selectedPlan === 'milestone') {
        // Built house: today is stage 1 of the plan, a fixed share of the Net Investment.
        net = msFirst();
        tds = 0;
    } else if (selectedPlan === 'full') {
        // Full Payment: today's payment is the admin's first payment (fixed), or what the member entered
        // clamped to [minimum, total / gateway limit]. Unset (0) defaults to the minimum: one online
        // payment now, the rest cleared later from Pay Now.
        const floor = fullMinFirst();
        net = fullAmount > 0 ? Math.min(Math.max(fullAmount, floor), fullMaxFirst()) : floor;
        tds = 0;
    } else if (customPlanRule() && window.PlanEngine) {
        // The admin's own plan: today's payment from its terms, already net of the credit note.
        net = customPlanQuote(customPlanRule()).payable_today;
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
//   • Discount code     → a discount on the TOTAL; it does NOT change Pay Today, it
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
    return Math.min(planToday(), agreementCap());
}

function planToday() {
    const { net } = calcNet();
    if (selectedPlan === 'milestone') {
        return Math.max(0, net);   // stage 1 is already a share of the net after RoI and credit note
    }
    if (selectedPlan === 'full' || customPlanRule()) {
        // Already net of BOTH discounts — fullTotalPayable() subtracts the RoI
        // and the credit note before the member's amount is clamped to it
        // (the admin's own plans: the engine quote is net of the note).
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
    if (selectedPlan === 'milestone') return false;
    if (customPlanRule()) return couponDiscount > 0 && net <= 0;
    if (selectedPlan === 'full') {
        // net is already post-credit-note, so "the note covers it" means the
        // remaining payable has been reduced to nothing.
        return net <= 0 && fullTotalPayable() <= 0 && (roiDiscount + planOff() + couponDiscount) > 0;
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

    el.dataset.touched = '1';   // from now on the box holds what the member typed (refreshes do not refill it)
    const partMode = selectedPlan === 'part' && partChoice();   // the box is serving Part Payment's earnest payment
    const cap   = partMode ? partCap() : fullTotalPayable();
    const floor = partMode ? Math.min(PART_MIN, cap, agreementCap() + couponDiscount) : fullMinFirst();
    const max   = partMode ? Math.min(cap, RZP_MAX_TXN) : fullMaxFirst();
    const legal = agreementCap() + (partMode ? couponDiscount : 0);
    const raw   = parseInt(el.value, 10);

    fullAmount = isNaN(raw) ? 0 : raw;

    let msg = '';
    if (fullAmount > 0) {
        if (fullAmount < floor)     msg = 'The first payment must be at least ' + fmt(floor) + '.';
        else if (fullAmount > cap)  msg = 'That is more than the total payable of ' + fmt(cap) + '.';
        else if (fullAmount > legal) msg = 'Until your agreement for sale is registered, you can pay up to ' + fmt(legal) + ' (10% of the price).';
        else if (fullAmount > max)  msg = 'Online payments are limited to ' + fmt(max) + ' per transaction. Pay that now and the rest later from Pay Now.';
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
        box.style.borderColor = msg ? '#dd5c7a' : '#60a5fa';
    }

    // Keep the action buttons in step with what was just typed.
    if (typeof syncActionButtonsToTcState === 'function') {
        syncActionButtonsToTcState();
    }
    refreshSummary();
}

function fullPayEverything() {
    const el = document.getElementById('full_amount');
    fullAmount = (selectedPlan === 'part' && partChoice()) ? Math.min(partCap(), agreementCap() + couponDiscount, RZP_MAX_TXN) : fullMaxFirst();   // as much as can be paid now
    if (el) el.value = fullAmount;
    onFullAmountInput();
}

// Blocks submission while the typed amount is out of bounds. Called by the
// gateway and manual submit paths alongside the existing T&C check.
function fullAmountIsValid() {
    if (selectedPlan === 'part' && partChoice()) {
        const cap = partCap(), legal = agreementCap() + couponDiscount, floor = Math.min(PART_MIN, cap, legal), amt = fullAmount > 0 ? fullAmount : floor;
        return cap <= 0 || (amt >= floor && amt <= Math.min(cap, legal, RZP_MAX_TXN));
    }
    if (selectedPlan !== 'full') return true;
    const cap   = fullTotalPayable();
    const floor = fullMinFirst();
    const amt   = fullAmount > 0 ? fullAmount : floor;
    if (cap <= 0) return true;                      // fully covered by discounts
    return amt >= floor && amt <= fullMaxFirst();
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
    markPlanOffBadges();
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
    const totalDiscForTds = roiDiscount + planOff() + couponDiscount;
    const netInvestmentForTds = Math.max(0, masterGross - totalDiscForTds);
    const summaryTds = (isReg || IS_FIRST_TIME_BROKER) ? 0 : Math.round(netInvestmentForTds * TDS_RATE);
    (document.getElementById('s_tds')||{}).textContent = fmt(summaryTds);
    document.getElementById('s_tds_row').style.display = (isReg || summaryTds <= 0) ? 'none' : '';

    // Net Payable label varies by plan
    const labelMap = {
        emi:    'Earnest payment',
        '90day':'Earnest payment',
        part:   'Earnest payment',
        milestone: 'Earnest payment',
    };
    const subMap = {
        milestone: 'The remaining stages follow on the dates shown.',
        emi:    'Plus 12 monthly instalments as per schedule.',
        '90day': 'Plus 2 instalments on Day 45 & Day 90.',
        part:   'Balance payable within 30 days.',
    };
    const lbl = document.getElementById('s_net_label');
    const sub = document.getElementById('s_net_sub');
    if (lbl) lbl.textContent = labelMap[selectedPlan] || 'Earnest payment';
    if (sub) sub.textContent = subMap[selectedPlan]   || '';

    // Broker reg credit row — currently no longer used (Full Payment removed),
    // but kept hidden for layout safety.
    const brokerRow = document.getElementById('s_broker_credit_row');
    if (brokerRow) brokerRow.classList.add('d-none');

    // Code discount row
    if (roiDiscount > 0) {
        showEl('s_roi_row');
        (document.getElementById('s_roi_amt')||{}).textContent = '− ' + fmt(roiDiscount);
    } else { hideEl('s_roi_row'); }

    // Plan discount row (the plan's own % off)
    if (planOff() > 0) {
        showEl('s_plan_off_row');
        (document.getElementById('s_plan_off_pct')||{}).textContent = planPctOff();
        (document.getElementById('s_plan_off_amt')||{}).textContent = '− ' + fmt(planOff());
    } else { hideEl('s_plan_off_row'); }

    // Credit Note row
    if (couponDiscount > 0) {
        showEl('s_coupon_row');
        (document.getElementById('s_coupon_amt')||{}).textContent = '− ' + fmt(couponDiscount);
    } else { hideEl('s_coupon_row'); }

    // EMI Admin Fee row in summary — no admin fee in the new EMI plan
    const procFeeRow = document.getElementById('s_emi_procfee_row');
    if (procFeeRow) procFeeRow.classList.add('d-none');

    // Total discount applied (ROI + Credit Note)
    const totalDisc       = roiDiscount + planOff() + couponDiscount;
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
            amtEl.max = fullMaxFirst();
            // A fixed first payment is the admin's figure — shown, not editable.
            amtEl.readOnly = !!FULL_FIXED_FIRST;
            if (FULL_FIXED_FIRST) fullAmount = 0;
            // Seed with the first payment (the admin's minimum / fixed amount) until the member types; after that the
            // box is theirs — clearing it to type a new amount is not undone (empty = the minimum).
            amtEl.placeholder = floor > 0 ? String(floor) : '';
            if (!amtEl.dataset.touched || FULL_FIXED_FIRST) amtEl.value = floor > 0 ? floor : '';
        }
        const payAllBtn = document.querySelector('[onclick="fullPayEverything()"]');
        if (payAllBtn) payAllBtn.style.display = FULL_FIXED_FIRST ? 'none' : '';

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
        const planOffRow = document.getElementById('full_plan_off_row');
        if (planOffRow) planOffRow.style.display = planOff() > 0 ? '' : 'none';
        (document.getElementById('full_plan_off')||{}).textContent = '− ' + fmt(planOff());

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
                    : (FULL_FIXED_FIRST
                        ? 'First payment ' + fmt(floor) + ' online today. The remaining ' + fmt(Math.max(0, cap - floor)) + ' is paid from Pay Now after your agreement for sale is registered, within ' + FULL_DAYS + ' days of it.'
                        : 'Minimum first payment ' + fmt(floor) + ' (up to ' + fmt(fullMaxFirst()) + ' online today). The rest is paid from Pay Now after your agreement for sale is registered, within ' + FULL_DAYS + ' days of it.'));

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
    // The amount box lives in Full Payment's panel; it moves into Part Payment's while that plan lets the member choose.
    if (!window.PLAN_GENERIC_RENDER) {
        const blk = document.getElementById('full-amount-block'), slot = document.getElementById('part-amount-slot');
        if (blk && slot) {
            if (!window.__fabHome) window.__fabHome = { parent: blk.parentNode, next: blk.nextSibling };
            if (selectedPlan === 'part' && partChoice()) {
                if (blk.parentNode !== slot) slot.appendChild(blk);
                const help = document.getElementById('full_amount_help');
                if (help) help.textContent = 'Earnest payment of at least ' + fmt(Math.min(PART_MIN, partCap())) + ' — pay more if you like. The balance is due within ' + PART_DAYS + ' days.';
                const el = document.getElementById('full_amount');
                if (el) {
                    const min = Math.min(PART_MIN, partCap());
                    el.readOnly = false;
                    el.min = min; el.max = Math.min(partCap(), RZP_MAX_TXN);
                    el.placeholder = String(min);
                    if (!el.dataset.touched) el.value = min;   // the admin's minimum, until the member types
                }
            } else if (blk.parentNode === slot) {
                window.__fabHome.parent.insertBefore(blk, window.__fabHome.next);
            }
            slot.style.display = (selectedPlan === 'part' && partChoice()) ? '' : 'none';
        }
    }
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

    renderRegistryCharges();

    // ── Milestone plan panel data ─────────────────────────────────────────
    if (selectedPlan === 'milestone') {
        renderMilestonePanel(discountedTotal);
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
        const discount  = roiDiscount + planOff() + couponDiscount;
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
        doc.text('ANGC Infra', M, 28);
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
            ['Interest @ 12% per annum',             fmtR(roi),      null],
            ['Admin Charges',                   fmtR(adminFee), null],
            ['Total Balance (Balance + Interest + Admin)', fmtR(totalBal), 'total'],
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
    const bubble = document.getElementById('tc-scroll-hint');   // "Please scroll down this box…" above the terms
    if (bubble) bubble.classList.remove('is-read');

    const update = () => {
        // ~5px tolerance for sub-pixel scrolling
        const reachedBottom = (box.scrollTop + box.clientHeight) >= (box.scrollHeight - 5);
        // If the content is short enough not to need scrolling at all, still
        // require the user to "see" it for at least one tick — but enable.
        if (reachedBottom) {
            cb.disabled = false;
            if (hint) hint.style.display = 'none';
            if (bubble) bubble.classList.add('is-read');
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
    const totalSavings = roiDiscount + planOff() + couponDiscount;
    const payToday     = payableToday();   // down payment less any applied discount

    (document.getElementById('recap-plan-name')||{}).textContent = planStepName() || planLabels[selectedPlan] || '—';   // the tab's name, as the admin set it (Staged / Milestone / own plans too)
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
            setPurchaseStep('pay');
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
    const netInv   = Math.max(0, masterGross - roiDiscount - planOff() - couponDiscount);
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
        full:    `You are paying ${inr(payNow)} today${cnText} towards your Full Payment of ${inr(fullTotalPayable())}.` + (balLeft > 0 ? ` The remaining ${inr(balLeft)} must be cleared within ${FULL_DAYS} days.` : ' This settles the purchase in full.') + tdsText + scrollTxt,
    };
    const tcTextEl = document.getElementById('tc-text');
    if (tcTextEl) tcTextEl.textContent = tcMap[selectedPlan] || 'Please scroll to the bottom of the terms below to enable acceptance.';

    // Reset the shared T&C checkbox
    const sharedTerms = document.getElementById('terms-check');
    if (sharedTerms) sharedTerms.checked = false;

    // Show the special "Confirm with Credit Note" box if coupon covers the full payable
    const cartValForPlan = (selectedPlan === 'milestone') ? msFirst() :
                           (selectedPlan === 'emi')   ? emiDP() :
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
    setPurchaseStep('pay');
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
            fileWrap.style.borderColor = '#dd5c7a';
            fileWrap.style.background  = '#fdecf0';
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
    setPurchaseStep('plan');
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
    fd.append('house_type_id',     document.getElementById('f_house_type_id')?.value || '');
    if (window.HB) fd.append('house_config', JSON.stringify(window.HB_SEL));   // House builder: the server prices it again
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
        theme: { color: '#2563eb' },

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
    // Discount codes are project-specific — the server rejects a code that does not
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

// Recompute roiDiscount from the cached Discount code data for the *current* plan.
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
        const planName = planStepName() || ({ part: 'Part Payment', '90day': '90-Day Plan', emi: 'Company Instl.', full: 'Full Payment' }[selectedPlan]) || selectedPlan;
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
                    selectedPlan === 'milestone' ? msFirst()  :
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
    ctx.strokeStyle = '#1d4ed8'; ctx.lineWidth = 5; ctx.strokeRect(0, 0, 500, 120);
    ctx.font = 'bold 26px Arial'; ctx.fillStyle = '#1d4ed8';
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
  .pm-price { background: #dbeafe; border: 1px solid #dbe3fe; border-radius: 12px; padding: 14px 16px; margin: 16px 0 14px; }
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
            <span><i class="sw" style="background:#1d4ed8"></i>Selected</span>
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
                 : (p.status === 'held' || p.status === 'booked') ? '#60a5fa'
                 : '#eef1f6';                       // not released
        }
        if (window.__pmSize) {                      // a size was chosen: highlight it, dim the rest
            return billableUnits(p.size) === window.__pmSize ? '#4f7df3' : '#e3e8ef';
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
                   '" data-khasra="' + (p.khasra || '').replace(/"/g, '') + '" data-facing="' + (p.facing || '') + '" data-corner="' + (p.corner ? '1' : '0') +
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
            if (window.__pmSize && billableUnits(t.dataset.size) !== window.__pmSize) { return; }   // other sizes are not selectable
            selectPlot(t);
        });

        function selectPlot(t) {
            if (picked) {
                picked.setAttribute('fill', window.__pmSize ? '#4f7df3' : '#b6bfcc');
                var pl = labelsG.querySelector('[data-for="' + picked.dataset.id + '"]');
                if (pl) { pl.classList.remove('on-sel'); }
            }
            picked = t;
            t.setAttribute('fill', '#1d4ed8');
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
            if (t.dataset.khasra) { rows += '<div><dt>Khasra No.</dt><dd>' + t.dataset.khasra.replace(/</g, '&lt;') + '</dd></div>'; }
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

<script>
/* ── Browser / phone Back steps through this page's sections ─────────────────
   Projects → category → plot / house picker → plan steps 1-3 → payment all live on
   one URL, so Back used to leave the page. Each change of section now adds a history
   entry, and Back reopens the previous section with the page's own back functions.
   Before the buyer's first click, entries are only replaced, so a deep link (e.g. from
   Hold Properties) still goes back to where it came from. */
(function () {
    const vis = id => { const e = document.getElementById(id); return !!e && !e.classList.contains('d-none') && e.style.display !== 'none'; };
    function screen() {
        if (vis('projectChooser')) return { s: 'projects' };
        if (vis('typeChooser'))    return { s: 'category', id: window.PENDING_PROJECT_ID || 0 };
        const id = window.SELECTED_PROJECT_ID || 0, cat = window.SELECTED_CATEGORY || '';
        if (!id) return { s: 'projects' };
        if (document.getElementById('payment-mode-col')?.style.display === 'block')  return { s: 'pay', id, cat };
        if (document.getElementById('payment-panel-col')?.style.display === 'block') return { s: 'plan', n: +(document.getElementById('planStepsBody')?.dataset.step || 1), id, cat };
        return { s: 'pick', id, cat };
    }
    const key = st => JSON.stringify(st || {});

    let acted = false, restoring = false, queued = false;
    ['pointerdown', 'keydown'].forEach(ev => document.addEventListener(ev, () => { acted = true; }, true));

    // Record the section after the current call chain settles (nested calls add one entry, not several).
    function sync() {
        if (queued) return;
        queued = true;
        setTimeout(() => {
            queued = false;
            const st = screen(), wasRestoring = restoring;
            restoring = false;
            if (key(history.state && history.state.mp) === key(st)) return;
            if (acted && !wasRestoring) history.pushState({ mp: st }, '');
            else history.replaceState({ mp: st }, '');
        }, 0);
    }
    ['selectProject', 'selectCategory', 'openProject', 'changeProject', 'changeCategory', 'planStep', 'setPurchaseStep', 'backToPick', 'backToPlans']
        .forEach(name => {
            const fn = window[name];
            if (typeof fn !== 'function') return;
            window[name] = function () { const r = fn.apply(this, arguments); sync(); return r; };
        });

    window.addEventListener('popstate', e => {
        const to = e.state && e.state.mp;
        if (!to) return;
        const now = screen();
        restoring = true;
        if (to.s === 'projects') {
            changeProject();
        } else if (to.s === 'category') {
            changeProject();
            selectProject(to.id);
        } else if (to.s === 'pick') {
            if (now.id === to.id && now.cat === to.cat && (now.s === 'plan' || now.s === 'pay')) backToPick();
            else if (now.id !== to.id || now.cat !== to.cat || now.s !== 'pick') { changeProject(); openProject(to.id, to.cat); }
        } else if (to.s === 'plan' && (now.s === 'plan' || now.s === 'pay')) {
            if (now.s === 'pay') backToPlans();
            planStep(to.n);
        }
        // A step that cannot be reopened going Forward (e.g. payment) leaves the page where it is; sync() records that.
        sync();
    });

    sync();
})();
</script>

</body>
</html>
