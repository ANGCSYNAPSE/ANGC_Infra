<?= view('layouts/header'); ?>

    <!-- plugins -->
    <link href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css')?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/select2/css/select2.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/multiselect/css/multi-select.css') ?>" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <link href="<?= base_url('assets/libs/quill/quill.core.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/quill/quill.snow.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />

    <!-- Config js -->
    <script src="<?= base_url('assets/js/config.js?v=20261026');?>"></script>

    <style>
        .pricing{border:2px solid #304FFE;background-color:#f2f5ff}
        .detail{font-size:22px;font-weight:500}
        .payment-button{height: 70px;font-size: 20px}
        #page-loader { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center; }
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
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <h4 class="page-title">Purchase Units</h4>
                            </div>
                        </div>
                    </div>

                    <?php
                        $userId  = $userId ?? esc(session()->get('user_id'));
                        $sponsor = $sponsor ?? esc(session()->get('sponsor'));
                        $isBroker = ($brokerinvestor === 'Broker');
                        $hasPaidInitial = ($previousPurchase === 'YES');
                    ?>

                    <div id="page-loader">
                        <div class="spinner-border text-primary" role="status"></div>
                        <p class="mt-2">Fetching current availability & pricing...</p>
                    </div>
                    
                    <div class="row" id="main-content" style="display:none;">
                        <div class="col-lg-3">
                            <?php if (session()->getFlashdata('error')): ?>
                                <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                            <?php endif; ?>

                            <form id="redirectPayForm" method="post" action="<?= site_url('payments/paynow') ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="user_id" value="<?= $userId ?>">
                                <input type="hidden" name="sponsor" value="<?= $sponsor ?>">
                                <input type="hidden" name="project_id" id="rf_project_id">
                                <input type="hidden" name="sold_units" id="rf_sold_units">
                                <input type="hidden" name="amount_billed" id="rf_amount_billed">
                                <input type="hidden" name="amount_paid" id="rf_amount_paid">
                                <input type="hidden" name="brokerorinvestor" id="rf_brokerorinvestor">
                                <input type="hidden" name="apinv" value="<?= ($brokerinvestor === 'Investor' && $hasPaidInitial) ? '1' : '0' ?>">
                                <input type="hidden" name="upgradeToInvestor" id="upgradeToInvestor" value="<?= ($isBroker && $hasPaidInitial) ? '1' : '0' ?>">
                                <input type="hidden" name="is_registration" id="is_registration" value="0">
                            </form>

                            <!-- Case 1: Broker Registration Fee (If Broker and not paid initial 5100) -->
                            <?php if ($isBroker && !$hasPaidInitial): ?>
                            <div id="brokerRegistrationCard" class="card border-warning shadow">
                                <div class="card-header bg-warning text-dark">
                                    <h4 class="card-title mb-0">Broker Registration Required</h4>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted">To start purchasing units and access the dashboard, please pay the initial registration fee.</p>
                                    <div class="mb-3">
                                        <label class="form-label">Registration Fee</label>
                                        <div class="input-group">
                                            <span class="input-group-text">&#8377;</span>
                                            <input type="text" class="form-control fw-bold" value="5100" readonly>
                                        </div>
                                    </div>
                                    <button class="btn btn-primary w-100" type="button" onclick="goPayment('registration');">Pay Fee & Activate</button>
                                </div>
                            </div>
                            <?php endif; ?>

                            <!-- Case 2: Purchase Units (If Investor OR Broker who has already paid registration) -->
                            <?php if (!$isBroker || ($isBroker && $hasPaidInitial)): ?>
                            <div id="purchaseUnits" class="card d-none shadow">
                                <div class="card-header bg-primary text-white"><h4 class="card-title text-white mb-0">Select Units</h4></div>
                                <div class="card-body">
                                    
                                    <!-- Blue Information Box -->
                                    <div class="alert alert-info border-0 shadow-sm mb-3">
                                        <div class="d-flex">
                                            <div class="me-2">
                                                <i class="ri-information-line fs-18"></i>
                                            </div>
                                            <div>
                                                <small>
                                                    1% TDS will be deducted from the total purchase amount.
                                                    <?php if ($isBroker && $hasPaidInitial): ?>
                                                        <br>As a Broker, your initial registration fee of <strong>&#8377; 5,100</strong> will be adjusted in this purchase.
                                                    <?php endif; ?>
                                                </small>
                                            </div>
                                        </div>
                                    </div>

                                    <form id="unitsForm" onsubmit="event.preventDefault();">
                                        <!-- Hidden Khasra Input -->
                                        <input type="hidden" id="current_khasra">
                                        
                                        <div class="mb-2">
                                            <label class="form-label">Price per Unit</label>
                                            <div class="input-group">
                                                <span class="input-group-text">&#8377;</span>
                                                <input type="text" class="form-control fw-bold" id="unit_cost" readonly>
                                            </div>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label">Quantity</label>
                                            <div class="input-group">
                                                <input type="number" id="proj_units" class="form-control" min="1" value="1" oninput="calculateTotal();">
                                                <input type="hidden" id="max_at_current_price">
                                                <span class="input-group-text bg-light text-danger fw-bold" id="avl_text"></span>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="mb-1 d-flex justify-content-between">
                                            <span>Subtotal (Unit Cost):</span>
                                            <strong>&#8377; <span id="display_subtotal">0</span></strong>
                                        </div>
                                        <div class="mb-1 d-flex justify-content-between text-danger">
                                            <span>TDS (1%):</span>
                                            <strong>- &#8377; <span id="display_tds">0</span></strong>
                                        </div>
                                        
                                        <!-- Broker Credit Adjustment (Only for Broker who has already paid) -->
                                        <?php if ($isBroker && $hasPaidInitial): ?>
                                        <div class="mb-2 d-flex justify-content-between text-success">
                                            <span>Broker Reg. Credit:</span>
                                            <strong>- &#8377; 5,100</strong>
                                        </div>
                                        <?php endif; ?>

                                        <div class="mb-3 d-flex justify-content-between border-top pt-2">
                                            <span class="fw-bold">Net Pay to Company:</span>
                                            <h4 class="text-success mb-0">&#8377; <span id="display_net">0</span></h4>
                                        </div>

                                        <button class="btn btn-success w-100" type="button" onclick="goPayment('investor');">Proceed to Payment</button>
                                    </form>
                                </div>
                            </div>
                            <?php endif; ?>

                            <!-- Sold Out Card -->
                            <div id="SoldOut" class="card d-none">
                                <div class="card-body text-center py-4">
                                    <h3 class="text-danger mb-0">Step Sold Out</h3>
                                    <p class="text-muted">Wait for next price update.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Project Display -->
                        <div class="col-lg-9">
                            <div id="projdet" class="card d-none shadow">
                                <div class="card-header"><h4 class="card-title">Project: <span class="text-primary" id="p_name"></span></h4></div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <ul class="list-group list-group-flush border rounded mb-3">
                                                <input type="hidden" id="p_id">
                                                <li class="list-group-item d-flex justify-content-between"><strong>Unit Size:</strong> <span><span id="p_size"></span> Sq. Mtr.</span></li>
                                                <li class="list-group-item d-flex justify-content-between"><strong>Units Available:</strong> <span class="badge bg-info fs-6" id="p_price_available"></span></li>
                                                <li class="list-group-item d-flex justify-content-between"><strong>Current Status:</strong> <span class="badge bg-success" id="p_status">Available</span></li>
                                            </ul>
                                            <h5>Project Description</h5>
                                            <div id="p_desc" class="border p-3 rounded bg-light" style="min-height: 200px;"></div>
                                        </div>
                                        <div class="col-md-6">
                                            <div id="p_map" class="ratio ratio-16x9 border rounded mb-3"></div>
                                            <p><strong>Site Address:</strong> <span id="p_addr"></span></p>
                                        </div>
                                    </div>
                                    <h5 class="mt-3">Site Gallery</h5>
                                    <div class="row mt-2 g-2" id="p_gallery"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?= view('layouts/footer.php') ?>
        </div>
    </div>

    <script src="<?=site_url("assets/js/vendor.min.js")?>"></script>
    <script src="<?=site_url("assets/js/app.js?v=20261026")?>"></script>
    
    <script>
        const TDS_RATE = 0.01;
        const BROKER_REG_FEE = 5100;
        const USER_TYPE = '<?= $brokerinvestor ?>';
        const HAS_PAID_INITIAL = <?= $hasPaidInitial ? 'true' : 'false' ?>;
        const IS_BROKER = <?= $isBroker ? 'true' : 'false' ?>;

        $(document).ready(() => {
            loadProject(1);
        });

        function loadProject(id) {
            $.ajax({
                url: '<?= site_url("properties/getproject/") ?>' + id,
                type: 'GET',
                dataType: 'json',
                success: function(res) {
                    $('#page-loader').hide();
                    $('#main-content').fadeIn();

                    if(!res || res.error) {
                        console.error("Project error:", res ? res.error : "No data received");
                        return;
                    }
                    
                    const avl = parseInt(res.price_available_units);
                    
                    // Toggle Visibility
                    if (avl <= 0) {
                        $('#SoldOut').removeClass('d-none');
                        const pUnits = document.getElementById('purchaseUnits');
                        if (pUnits) pUnits.classList.add('d-none');
                    } else {
                        $('#SoldOut').addClass('d-none');
                        if (!IS_BROKER || (IS_BROKER && HAS_PAID_INITIAL)) {
                            const pUnits = document.getElementById('purchaseUnits');
                            if (pUnits) pUnits.classList.remove('d-none');
                        }
                    }

                    // Populate Details
                    document.getElementById('p_id').value = res.id;
                    document.getElementById('p_name').textContent = res.project_name;
                    document.getElementById('p_size').textContent = (parseFloat(res.project_size) / parseInt(res.total_units)).toFixed(2);
                    document.getElementById('p_price_available').textContent = res.price_available_units;
                    document.getElementById('p_status').textContent = res.current_status;
                    document.getElementById('p_desc').innerHTML = res.description;
                    document.getElementById('p_addr').textContent = `${res.project_address}, ${res.city}, ${res.state}`;
                    document.getElementById('p_map').innerHTML = res.map;
                    document.getElementById('projdet').classList.remove('d-none');

                    // Setup Purchase Form
                    document.getElementById('current_khasra').value = res.khasra_no || '';
                    document.getElementById('unit_cost').value = res.current_value;
                    document.getElementById('max_at_current_price').value = avl;
                    document.getElementById('avl_text').textContent = avl + ' Left';
                    
                    const pQty = document.getElementById('proj_units');
                    if (pQty) {
                        pQty.setAttribute('max', avl);
                        pQty.value = 1;
                    }

                    // Gallery
                    let imgs = '';
                    if(res.project_images && Array.isArray(res.project_images)) {
                        res.project_images.forEach(s => {
                            imgs += `<div class="col-4"><img src="${s}" class="img-fluid rounded shadow-sm border" onerror="this.src='https://placehold.co/400x300?text=No+Image'"></div>`;
                        });
                    }
                    document.getElementById('p_gallery').innerHTML = imgs;

                    calculateTotal();
                },
                error: function(xhr) {
                    $('#page-loader').html(`<div class="alert alert-danger">Error: Could not load data. Check routes.</div>`);
                }
            });
        }

        function calculateTotal() {
            const pQty = document.getElementById('proj_units');
            if (!pQty) return;

            let qty = parseInt(pQty.value) || 1;
            const max = parseInt(document.getElementById('max_at_current_price').value) || 0;
            const price = parseFloat(document.getElementById('unit_cost').value) || 0;

            if (qty > max) { 
                qty = max; 
                pQty.value = max;
                if (window.Swal) {
                    Swal.fire({ icon: 'warning', title: 'Limit Reached', text: `Only ${max} units available at this price point.` });
                }
            }

            if (qty < 1) { qty = 1; pQty.value = 1; }

            const subtotal = Math.round(qty * price);
            const tds = Math.round(subtotal * TDS_RATE);  // TDS always on full unit cost
            
            let net = subtotal - tds;
            
            // Apply Broker Fee adjustment if they already paid 5100 (upgrading to Investor)
            if (IS_BROKER && HAS_PAID_INITIAL) {
                net = net - BROKER_REG_FEE;
            }

            document.getElementById('display_subtotal').textContent = subtotal.toLocaleString();
            document.getElementById('display_tds').textContent = tds.toLocaleString();
            document.getElementById('display_net').textContent = net.toLocaleString();

            // Hidden form values for gateway
            // amount_billed = full unit cost (TDS calculated on this)
            // amount_paid   = what user actually pays now (after TDS and broker credit if applicable)
            document.getElementById('rf_amount_billed').value = subtotal;
            document.getElementById('rf_amount_paid').value = net;
            document.getElementById('rf_sold_units').value = qty;
        }

        function goPayment(type) {
            document.getElementById('rf_project_id').value = document.getElementById('p_id').value || '1';
            document.getElementById('rf_brokerorinvestor').value = USER_TYPE;

            if (type === 'registration') {
                document.getElementById('rf_amount_billed').value = BROKER_REG_FEE;
                document.getElementById('rf_amount_paid').value = BROKER_REG_FEE;
                document.getElementById('rf_sold_units').value = 0;
                document.getElementById('is_registration').value = 1;
            } else {
                document.getElementById('is_registration').value = 0;
            }
            
            document.getElementById('redirectPayForm').submit();
        }
    </script>
</body>
</html>