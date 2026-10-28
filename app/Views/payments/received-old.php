<?= view('layouts/header'); ?>

    <!-- plugins -->
    <link href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css')?>" rel="stylesheet" type="text/css" />
    <!-- Plugins css -->
    <link href="<?= base_url('assets/libs/select2/css/select2.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/multiselect/css/multi-select.css') ?>" rel="stylesheet" type="text/css" />

    <!-- third party css -->
    <link href="<?= base_url('assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/datatables.net-select-bs4/css/select.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />

    <!-- Icons CSS -->
    <link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />

    <!-- App CSS -->
    <link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />

    <!-- Config js -->
    <script src="<?= base_url('assets/js/config.js?v=20261026');?>"></script>
    <style>
        .pricing{border:2px solid #304FFE;background-color:#f2f5ff}
        .business{font-size:20px;font-weight:500}
        .plan{color:#aba4a4}
        .dollar{font-size:26px;color:#6b6b6f}
        .amount{font-size:30px;font-weight:500}
        .year{font-size:20px;color:#6b6b6f;margin-top: 19px}
        .detail{font-size:22px;font-weight:500}
        .cvv{height: 44px;width: 73px;border: 2px solid #eee}
        .cvv:focus{box-shadow: none;border: 2px solid #304FFE}
        .email-text{height: 55px;border: 2px solid #eee}
        .email-text:focus{box-shadow: none;border: 2px solid #304FFE}
        .payment-button{height: 70px;font-size: 20px}
        
        #rejectionModal {
            z-index: 1062 !important; 
        }

        /* ── Payment Verify Modal ── */
        .modal-verify .modal-content {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0,0,0,0.18);
        }
        .modal-verify .modal-header {
            background: linear-gradient(135deg, #1a1f3c 0%, #2d3561 100%);
            border: none;
            padding: 1.25rem 1.75rem;
        }
        .modal-verify .modal-header .modal-title { color: #fff; font-size: 1.1rem; font-weight: 600; letter-spacing: 0.02em; }
        .modal-verify .modal-header .btn-close { filter: invert(1) brightness(2); opacity: 0.7; }
        .modal-verify .modal-body { background: #f4f6fb; padding: 1.5rem; }

        /* Upgrade banner */
        .upgrade-banner {
            background: linear-gradient(135deg, #fff8e1, #fff3cd);
            border-left: 4px solid #f59e0b;
            border-radius: 10px;
            padding: 1rem 1.25rem;
            margin-bottom: 1.25rem;
        }
        .upgrade-banner .banner-title { font-weight: 700; color: #92400e; font-size: 0.95rem; margin-bottom: 0.5rem; }
        .upgrade-banner .breakdown-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.4rem 1.5rem;
            font-size: 0.85rem;
        }
        .upgrade-banner .breakdown-grid .row-label { color: #6b7280; }
        .upgrade-banner .breakdown-grid .row-value { font-weight: 600; text-align: right; }
        .upgrade-banner .breakdown-grid .total-row .row-label,
        .upgrade-banner .breakdown-grid .total-row .row-value { color: #065f46; font-weight: 700; font-size: 0.9rem; }

        /* Summary hero card */
        .pay-summary-card {
            background: #fff;
            border-radius: 12px;
            padding: 1.25rem 1.5rem;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }
        .pay-summary-card .plan-label { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.08em; color: #9ca3af; margin-bottom: 0.2rem; }
        .pay-summary-card .plan-name { font-size: 1.1rem; font-weight: 700; color: #1a1f3c; }
        .pay-summary-card .amount-block { text-align: right; }
        .pay-summary-card .amount-block .label { font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.06em; color: #9ca3af; }
        .pay-summary-card .amount-block .amount { font-size: 2rem; font-weight: 800; color: #059669; line-height: 1; }
        .pay-summary-card .amount-block .currency { font-size: 1rem; font-weight: 600; vertical-align: super; color: #059669; }

        /* Details grid */
        .details-card {
            background: #fff;
            border-radius: 12px;
            padding: 1.25rem 1.5rem;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            height: 100%;
        }
        .details-card .section-title {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: #9ca3af;
            font-weight: 700;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid #f3f4f6;
        }
        .detail-row { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.75rem; gap: 1rem; }
        .detail-row:last-child { margin-bottom: 0; }
        .detail-row .d-key { font-size: 0.8rem; color: #6b7280; white-space: nowrap; }
        .detail-row .d-val { font-size: 0.85rem; font-weight: 600; color: #111827; text-align: right; word-break: break-all; }

        /* Receipt card */
        .receipt-card {
            background: #fff;
            border-radius: 12px;
            padding: 1.25rem;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            height: 100%;
        }
        .receipt-card .section-title {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: #9ca3af;
            font-weight: 700;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid #f3f4f6;
        }
        #paymentSlipContainer img { width: 100%; border-radius: 8px; border: 1px solid #e5e7eb; }
        #paymentSlipContainer iframe { width: 100%; height: 420px; border-radius: 8px; border: 1px solid #e5e7eb; }

        /* Action bar */
        .action-bar {
            background: #fff;
            border-radius: 12px;
            padding: 1rem 1.5rem;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            margin-top: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }
        .action-bar .warning-note {
            flex: 1;
            font-size: 0.8rem;
            color: #dc2626;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }
        .btn-verify { background: linear-gradient(135deg, #059669, #047857); color: #fff; border: none; border-radius: 8px; padding: 0.6rem 1.4rem; font-weight: 600; font-size: 0.9rem; transition: all 0.2s; }
        .btn-verify:hover { transform: translateY(-1px); box-shadow: 0 4px 14px rgba(5,150,105,0.4); color: #fff; }
        .btn-reject { background: #fff; color: #dc2626; border: 2px solid #dc2626; border-radius: 8px; padding: 0.6rem 1.4rem; font-weight: 600; font-size: 0.9rem; transition: all 0.2s; }
        .btn-reject:hover { background: #dc2626; color: #fff; transform: translateY(-1px); }

        /* ── Rejection Modal ── */
        .modal-reject .modal-content {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0,0,0,0.2);
        }
        .modal-reject .modal-header {
            background: linear-gradient(135deg, #7f1d1d 0%, #b91c1c 100%);
            border: none;
            padding: 1.25rem 1.75rem;
        }
        .modal-reject .modal-header .modal-title { color: #fff; font-size: 1.1rem; font-weight: 600; letter-spacing: 0.02em; }
        .modal-reject .modal-header .btn-close { filter: invert(1) brightness(2); opacity: 0.7; }
        .modal-reject .modal-body { background: #fef2f2; padding: 1.5rem; }
        .modal-reject .modal-footer { background: #fef2f2; border-top: 1px solid #fecaca; padding: 1rem 1.5rem; }

        .reject-context-card {
            background: #fff;
            border-radius: 10px;
            border-left: 4px solid #dc2626;
            padding: 1rem 1.25rem;
            margin-bottom: 1.25rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .reject-context-card .rc-label {
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: #9ca3af;
            margin-bottom: 0.6rem;
            font-weight: 700;
        }
        .reject-context-card .rc-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.5rem 1.5rem;
        }
        .reject-context-card .rc-item { display: flex; flex-direction: column; }
        .reject-context-card .rc-item .rc-key { font-size: 0.72rem; color: #9ca3af; }
        .reject-context-card .rc-item .rc-val { font-size: 0.88rem; font-weight: 600; color: #111827; }

        .reject-reason-label {
            font-size: 0.8rem;
            font-weight: 700;
            color: #7f1d1d;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }
        .reject-textarea {
            border: 2px solid #fca5a5;
            border-radius: 10px;
            background: #fff;
            font-size: 0.9rem;
            padding: 0.85rem 1rem;
            resize: vertical;
            transition: border-color 0.2s;
            width: 100%;
        }
        .reject-textarea:focus { outline: none; border-color: #dc2626; box-shadow: 0 0 0 3px rgba(220,38,38,0.1); }
        .reject-textarea::placeholder { color: #d1d5db; }

        .btn-submit-reject {
            background: linear-gradient(135deg, #b91c1c, #dc2626);
            color: #fff; border: none; border-radius: 8px;
            padding: 0.6rem 1.4rem; font-weight: 600; font-size: 0.9rem;
            transition: all 0.2s;
        }
        .btn-submit-reject:hover { transform: translateY(-1px); box-shadow: 0 4px 14px rgba(185,28,28,0.4); color: #fff; }
        .btn-cancel-reject {
            background: #fff; color: #6b7280; border: 2px solid #e5e7eb;
            border-radius: 8px; padding: 0.6rem 1.4rem; font-weight: 600;
            font-size: 0.9rem; transition: all 0.2s;
        }
        .btn-cancel-reject:hover { border-color: #9ca3af; color: #374151; }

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

                <!-- Start Content-->
                <div class="container-fluid">

                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <h4 class="page-title">User New Received Payment Details</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">GSIPL</a></li>
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                                        <li class="breadcrumb-item active">New Payments Received From User</li>
                                    </ol>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->
                    
                    <?php 
                        $uv = esc(session()->get('verified'));
                        // printf($uv);
                        $uarray = [4,8];
                    if (in_array($uv, $uarray)) { ?>

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">View All New Received Payments</h4>
                                    </div>
                                    <div class="card-body">
                                        <!-- Hidden input field to hold the CSRF token -->
                                        <?= csrf_field() ?>
                                        <table id="receivedTable" class="table table-responsive" style="width:100%">
                                            <thead>
                                                <tr class="bg-gray-200">
                                                    <th class="px-4 py-2 border text-left">Sale ID</th>
                                                    <th class="px-4 py-2 border text-left">Options</th>
                                                    <th class="px-4 py-2 border text-left">Status</th>
                                                    <th class="px-4 py-2 border text-left">Broker - Investor</th>
                                                    <th class="px-4 py-2 border text-left">Name</th>
                                                    <th class="px-4 py-2 border text-left">Units Sold</th>
                                                    <th class="px-4 py-2 border text-left">Date</th>
                                                    <th class="px-4 py-2 border text-left">Amount Billed</th>
                                                    <th class="px-4 py-2 border text-left">TDS (1%)</th>
                                                    <th class="px-4 py-2 border text-left">Paid</th>
                                                    <th class="px-4 py-2 border text-left">Balance</th>
                                                    <th class="px-4 py-2 border text-left">Method</th>
                                                    <th class="px-4 py-2 border text-left">Trans Id</th>
                                                    <th class="px-4 py-2 border text-left">Sponsor ID</th>
                                                    
                                                    <!--th class="px-4 py-2 border text-left">Notes</th-->
                                                    
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach($payments as $payment){
                                                    $option = '<button class="btn btn-success" disabled>Verified</button>';
                                                    if ($payment['status'] == 'New'){
                                                        // $option = '<button class="btn btn-warning" data-id="'.$payment['sale_id'].'">Verify Payment</button>';
                                                        $option = '<button class="btn btn-warning action-button" type="button" data-id="'.$payment['sale_id'].'" data-bi="'.$payment['broker_investor'].'" data-upgrade="'.($payment['broker_investor'] === 'Broker' && $payment['sold_units'] > 0 ? '1' : '0').'" onclick="showPayment()" >Verify Payment</button>';
                                                    }
                                                    echo '<tr class="bg-gray-200">
                                                                <td class="px-4 py-2 border text-left">'.$payment['sale_id'].'</td>
                                                                <td class="px-4 py-2 border text-left">'.$option.'</td>
                                                                <td class="px-4 py-2 border text-left">'.$payment['status'].'</td>
                                                                <td class="px-4 py-2 border text-left">
                                                                    '.$payment['broker_investor'].'
                                                                    '.($payment['broker_investor'] === 'Broker' && $payment['sold_units'] > 0
                                                                        ? '<br><span class="badge bg-warning text-dark mt-1" title="Broker paying for unit purchase — reg fee of ₹8,100 adjusted in balance">⬆ Upgrade to Investor</span>'
                                                                        : '').'
                                                                </td>
                                                                <td class="px-4 py-2 border text-left">'.$payment['first_name'].' '.$payment['last_name'].'</tdh>
                                                                <td class="px-4 py-2 border text-left">'.$payment['sold_units'].'</td>
                                                                <td class="px-4 py-2 border text-left">'.$payment['payment_date'].'</td>
                                                                <td class="px-4 py-2 border text-left">'.$payment['amount_billed'].'</tdh>
                                                                <td class="px-4 py-2 border text-left text-danger">'.($payment['broker_investor'] === 'Broker' && (int)$payment['sold_units'] === 0 ? '—' : '- ₹'.number_format((float)$payment['amount_billed'] * 0.01, 2)).'</td>
                                                                <td class="px-4 py-2 border text-left">'.$payment['amount_paid'].'</td>
                                                                <td class="px-4 py-2 border text-left">
                                                                    '.$payment['balance'].'
                                                                    '.($payment['broker_investor'] === 'Broker' && $payment['sold_units'] > 0
                                                                        ? '<br><small class="text-warning fw-bold">Incl. ₹8,100 reg. credit</small>'
                                                                        : '').'
                                                                </td>
                                                                <td class="px-4 py-2 border text-left">'.$payment['payment_method'].'</td>
                                                                <td class="px-4 py-2 border text-left">'.$payment['transaction_id'].'</td>
                                                                <td class="px-4 py-2 border text-left">'.$payment['sponsor_id'].'</td>
                                                                
                                                                <!--td class="px-4 py-2 border text-left">'.$payment['notes'].'</td-->
                                                                
                                                            </tr>';

                                                }?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Verify Payment Modal -->
                        <div class="modal share fade modal-verify" id="paymentModel" tabindex="-1" aria-labelledby="paymentModelLabel" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
                            <div class="modal-dialog modal-xl modal-dialog-scrollable">
                                <div class="modal-content">

                                    <div class="modal-header">
                                        <div class="d-flex align-items-center gap-3">
                                            <div>
                                                <div style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.1em;color:rgba(255,255,255,0.5);margin-bottom:2px;">Payment Review</div>
                                                <h5 class="modal-title mb-0" id="paymentModelLabel">Verify Payment</h5>
                                            </div>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>

                                    <div class="modal-body">

                                        <!-- Broker Upgrade Banner -->
                                        <div id="brokerUpgradeAlert" class="upgrade-banner d-none">
                                            <div class="banner-title"><i class="fas fa-arrow-circle-up me-2"></i>Broker → Investor Upgrade Payment</div>
                                            <p style="font-size:0.82rem;color:#78350f;margin-bottom:0.75rem;">The initial registration fee of <strong>₹8,100</strong> has been adjusted. The balance shown in the table is <strong>expected and correct</strong>.</p>
                                            <div class="breakdown-grid">
                                                <span class="row-label">Unit Cost (Billed)</span>    <span class="row-value" id="alert-billed"></span>
                                                <span class="row-label">TDS Deducted (1%)</span>     <span class="row-value text-danger" id="alert-tds"></span>
                                                <span class="row-label">Broker Reg. Credit</span>    <span class="row-value text-success">− ₹8,100</span>
                                                <span class="row-label total-row">Net Paid by User</span> <span class="row-value total-row" id="alert-paid"></span>
                                                <span class="row-label">Balance on Record</span>     <span class="row-value text-warning" id="alert-balance"></span>
                                            </div>
                                        </div>

                                        <!-- Payment Summary Hero -->
                                        <div class="pay-summary-card">
                                            <div>
                                                <div class="plan-label">Payment Plan</div>
                                                <div class="plan-name" id="splan"></div>
                                                <div style="font-size:0.78rem;color:#6b7280;margin-top:0.25rem;">User: <strong id="username"></strong></div>
                                            </div>
                                            <div class="amount-block">
                                                <div class="label">Amount Paid</div>
                                                <div class="amount"><span class="currency">₹</span><span id="samt"></span></div>
                                            </div>
                                        </div>

                                        <!-- Details + Receipt -->
                                        <div class="row g-3">
                                            <div class="col-lg-4">
                                                <div class="details-card">
                                                    <div class="section-title">Transaction Details</div>
                                                    <div class="detail-row">
                                                        <span class="d-key"><i class="fas fa-project-diagram me-1 text-primary opacity-50"></i>Project</span>
                                                        <span class="d-val" id="project"></span>
                                                    </div>
                                                    <div class="detail-row">
                                                        <span class="d-key"><i class="fas fa-calendar me-1 text-primary opacity-50"></i>Payment Date</span>
                                                        <span class="d-val" id="paydate"></span>
                                                    </div>
                                                    <div class="detail-row">
                                                        <span class="d-key"><i class="fas fa-credit-card me-1 text-primary opacity-50"></i>Payment Mode</span>
                                                        <span class="d-val" id="paymode"></span>
                                                    </div>
                                                    <div class="detail-row">
                                                        <span class="d-key"><i class="fas fa-hashtag me-1 text-primary opacity-50"></i>Transaction ID</span>
                                                        <span class="d-val" id="transid"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-8">
                                                <div class="receipt-card">
                                                    <div class="section-title">Payment Receipt / Slip</div>
                                                    <div id="paymentSlipContainer"></div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Action Bar -->
                                        <div class="action-bar">
                                            <div class="warning-note">
                                                <i class="fas fa-exclamation-triangle"></i>
                                                Double-check all details before verifying. This action cannot be undone.
                                            </div>

                                            <!-- Hidden forms for submission -->
                                            <form method="post" id="payform" action="<?=site_url("payments/markverified")?>" enctype="multipart/form-data" class="d-inline">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="id" id="id" value="">
                                                <input type="hidden" name="sale_id" id="sale_id" value="">
                                                <input type="hidden" name="prid" id="prid" value="">
                                                <input type="hidden" name="units" id="units" value="">
                                                <button type="submit" class="btn-verify">
                                                    <i class="fas fa-check-circle me-2"></i>Confirm & Verify
                                                </button>
                                            </form>

                                            <form method="post" id="partpayform" action="<?=site_url("payments/markpartpayment")?>" enctype="multipart/form-data" class="d-inline">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="pid" id="pid" value="">
                                                <input type="hidden" name="amount" id="amount" value="">
                                                <input type="hidden" name="unit" id="unit" value="">
                                                <input type="hidden" name="proid" id="proid" value="">
                                                <input type="hidden" name="partpic" id="partpic" value="">
                                            </form>

                                            <input type="hidden" name="pypic" id="pypic" value="">
                                            <button type="button" class="btn-reject" id="openRejectionModal">
                                                <i class="fas fa-times-circle me-2"></i>Reject Payment
                                            </button>
                                        </div>

                                    </div><!-- /modal-body -->
                                </div>
                            </div>
                        </div>
                        
                    <?php }?> 

                </div> <!-- container -->

            </div> <!-- content -->

            <!-- Footer -->
            <?= view('layouts/adminfooter.php') ?>

        </div>

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->
        <!-- Rejection Modal -->
        <div class="modal fade modal-reject" id="rejectionModal" tabindex="-1" aria-labelledby="rejectionModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form id="rejection-form" action="<?= base_url('payments/markbogus') ?>" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="pyid" id="pyid" value="">
                        <input type="hidden" name="pypic" id="pypic" value="">

                        <div class="modal-header">
                            <div>
                                <div style="font-size:0.7rem;text-transform:uppercase;letter-spacing:0.1em;color:rgba(255,255,255,0.5);margin-bottom:2px;">Payment Action</div>
                                <h5 class="modal-title mb-0" id="rejectionModalLabel">
                                    <i class="fas fa-times-circle me-2 opacity-75"></i>Reject Payment
                                </h5>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body">

                            <!-- Payment Context Summary -->
                            <div class="reject-context-card">
                                <div class="rc-label"><i class="fas fa-receipt me-1"></i>Payment Being Rejected</div>
                                <div class="rc-grid">
                                    <div class="rc-item">
                                        <span class="rc-key">User</span>
                                        <span class="rc-val" id="rej-username">—</span>
                                    </div>
                                    <div class="rc-item">
                                        <span class="rc-key">Amount Paid</span>
                                        <span class="rc-val text-danger" id="rej-amount">—</span>
                                    </div>
                                    <div class="rc-item">
                                        <span class="rc-key">Payment Mode</span>
                                        <span class="rc-val" id="rej-mode">—</span>
                                    </div>
                                    <div class="rc-item">
                                        <span class="rc-key">Transaction ID</span>
                                        <span class="rc-val" id="rej-transid">—</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Reason Input -->
                            <div class="reject-reason-label">
                                <i class="fas fa-pen"></i> Reason for Rejection
                            </div>
                            <textarea
                                required
                                class="reject-textarea"
                                id="rejection_reason"
                                name="rejection_reason"
                                placeholder="Describe why this payment is being rejected (e.g. incorrect amount, fake receipt, wrong transaction ID...)"
                                rows="4"
                            ></textarea>
                            <div style="font-size:0.75rem;color:#9ca3af;margin-top:0.4rem;">
                                <i class="fas fa-info-circle me-1"></i>This reason will be recorded and may be communicated to the user.
                            </div>

                        </div>

                        <div class="modal-footer justify-content-between">
                            <button type="button" class="btn-cancel-reject" data-bs-dismiss="modal">
                                <i class="fas fa-arrow-left me-2"></i>Go Back
                            </button>
                            <button type="submit" class="btn-submit-reject">
                                <i class="fas fa-times-circle me-2"></i>Confirm Rejection
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>

    </div>
    <!-- END wrapper -->

    <!-- Theme Settings -->
    <?= view('layouts/offcanvas'); ?>

    <!-- Vendor js -->

    <script src="<?=site_url("assets/js/vendor.min.js")?>"></script>
    <!-- <script src="assets/js/vendor.min.js"></script> -->

    <!-- third party js -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="<?= base_url('assets/libs/datatables.net/js/jquery.dataTables.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-buttons/js/buttons.html5.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-buttons/js/buttons.flash.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-buttons/js/buttons.print.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-keytable/js/dataTables.keyTable.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-select/js/dataTables.select.min.js') ?>"></script>
    <!-- third party js ends -->
    
    <script src="<?=site_url('assets/libs/select2/js/select2.min.js') ?>"></script>
    <script src="<?=site_url('assets/libs/multiselect/js/jquery.multi-select.js') ?>"></script>


    <!-- App js -->
        <script src="<?=site_url("assets/js/app.js?v=20261026")?>"></script>
    <!-- <script src="assets/js/app.js"></script> -->
    
    <script>
        "use strict";
        document.addEventListener('DOMContentLoaded', function() {
            var firstModal = new bootstrap.Modal(document.getElementById('paymentModel'));
            var secondModal = new bootstrap.Modal(document.getElementById('rejectionModal'));

            document.getElementById('openRejectionModal').addEventListener('click', function() {
                secondModal.show();
            });
        });



        // //initializing Custom Select
        // Components.prototype.initCustomSelect = function() {
        //     $('[data-plugin="customselect"]').select2();
        // }
        var table = $('#receivedTable').DataTable({
            "lengthMenu": [ [25, 50, 100, -1], [25, 50, 100, "All"] ],
            "pageLength": 25, // Sets the default to 25 rows per page
            "processing": true,  // Show a "processing" indicator
            "responsive":true,
        });

        function showPayment(){
            const clickedButton = event.target.closest('.action-button');

            // Check if the clicked element (or its closest parent) is a button we care about
            if (clickedButton) {
                // Read the data-id attribute directly from the button
                const dataId = clickedButton.getAttribute('data-id');
                const dataBi = clickedButton.getAttribute('data-bi');
                const dataUpgrade = clickedButton.getAttribute('data-upgrade') === '1';
                console.log(dataId);
                console.log(dataBi);
                const apiUrl = '<?= site_url('payments/getpaydetails') ?>' + '/' + dataId;
                $.ajax({
                    url: apiUrl,
                    method: 'GET', // Using GET to fetch data.
                    dataType: 'json', // Expecting a JSON response from the server.
                    success: function(response) {
                        // $("#projdet").removeClass("d-none");    //Show Project Details
                        console.log(response);
                        if (response.bi.bi == "Investor"){
                            document.getElementById('username').innerHTML = response.response.payments.first_name +' '+response.response.payments.last_name;
                            document.getElementById('project').innerHTML = response.response.payments.project_name;

                        } else {
                            document.getElementById('username').innerHTML = response.response.payments.first_name +' '+response.response.payments.last_name;
                            document.getElementById('project').innerHTML = "Broker "+response.response.payments.project_name ;                    //Project Name

                        }
                        document.getElementById('id').value = response.response.payments.id; 
                            document.getElementById('pid').value = response.response.payments.id;
                            document.getElementById('pyid').value = response.response.payments.id;
                            document.getElementById('units').value = response.response.payments.sold_units;
                            document.getElementById('unit').value = response.response.payments.sold_units;
                            document.getElementById('prid').value = response.response.payments.project_id;
                            document.getElementById('sale_id').value = response.response.payments.sale_id;
                            document.getElementById('paydate').innerHTML = response.response.payments.payment_date;
                            document.getElementById('paymode').innerHTML = response.response.payments.payment_method;
                            document.getElementById('transid').innerHTML = response.response.payments.transaction_id;
                            document.getElementById('splan').innerHTML = response.response.payments.broinv;
                            document.getElementById('samt').innerHTML = response.response.payments.amount_paid;

                            // Populate rejection modal context card
                            document.getElementById('rej-username').textContent  = response.response.payments.first_name + ' ' + response.response.payments.last_name;
                            document.getElementById('rej-amount').textContent    = '₹' + parseFloat(response.response.payments.amount_paid).toLocaleString('en-IN', {minimumFractionDigits: 2});
                            document.getElementById('rej-mode').textContent      = response.response.payments.payment_method;
                            document.getElementById('rej-transid').textContent   = response.response.payments.transaction_id;
                            const picUrl = '<?= site_url() ?>' + response.response.payments.payment_pic;
                            document.getElementById('pypic').value = picUrl;

                            // Render image or PDF based on file extension
                            const ext = picUrl.split('.').pop().toLowerCase();
                            const slipContainer = document.getElementById('paymentSlipContainer');
                            if (ext === 'pdf') {
                                slipContainer.innerHTML = `
                                    <iframe src="${picUrl}" width="600" height="500" style="border:1px solid #ddd; border-radius:4px;"></iframe>
                                    <div class="mt-2">
                                        <a href="${picUrl}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-external-link-alt me-1"></i> Open PDF in New Tab
                                        </a>
                                    </div>`;
                            } else {
                                slipContainer.innerHTML = `<img src="${picUrl}" alt="Payment-receipt" width="600" class="img-fluid rounded border">`;
                            }

                        // Show or hide broker upgrade alert
                        const upgradeAlert = document.getElementById('brokerUpgradeAlert');
                        if (dataUpgrade) {
                            const billed = parseFloat(response.response.payments.amount_billed) || 0;
                            const paid   = parseFloat(response.response.payments.amount_paid)   || 0;
                            const tds    = Math.round(billed * 0.01);
                            const balance = billed - paid;

                            document.getElementById('alert-billed').textContent  = '₹' + billed.toLocaleString('en-IN', {minimumFractionDigits: 2});
                            document.getElementById('alert-tds').textContent     = '- ₹' + tds.toLocaleString('en-IN', {minimumFractionDigits: 2});
                            document.getElementById('alert-paid').textContent    = '₹' + paid.toLocaleString('en-IN', {minimumFractionDigits: 2});
                            document.getElementById('alert-balance').textContent = '₹' + balance.toLocaleString('en-IN', {minimumFractionDigits: 2}) + ' (Reg. fee credit)';
                            upgradeAlert.classList.remove('d-none');
                        } else {
                            upgradeAlert.classList.add('d-none');
                        }

                        // Create a new Bootstrap Modal instance
                        const modal = new bootstrap.Modal(paymentModel, {
                        backdrop: 'static', // This is the key setting
                            keyboard: false     // This also prevents closing with the ESC key
                        });

                        // Show the modal
                        modal.show();

                    },
                    error: function(xhr, status, error) {
                        // Handle errors
                        console.error(error);
                        alert('Payment Data Error. Try Again Later!')
                    }
                });
            }

            
        }
    </script>

</body>


</html>