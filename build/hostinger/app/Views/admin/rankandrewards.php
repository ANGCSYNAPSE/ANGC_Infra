<?= view('layouts/header'); ?>

    <!-- plugins -->
    <link href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css')?>" rel="stylesheet" type="text/css" />
    <!-- Plugins css -->

    <!-- Icons CSS -->
    <link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />

    <!-- App CSS -->
    <link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />

    <!-- Config js -->
    <script src="<?= base_url('assets/js/config.js?v=20261026');?>"></script>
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
                                <h4 class="page-title">Rank & Rewards</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">ANGC Infra</a></li>
                                        <li class="breadcrumb-item active">Rank & Rewards Calculations</li>
                                    </ol>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->
                    
                    <?php 
                        $uv = esc(session()->get('verified'));
                        $uarray = [2,4,6,7];
                    if (in_array($uv, $uarray)) { ?>
                        <div class="row">
                            <div class="col-lg-4">
                                <?php if (session()->getFlashdata('success')): ?>
                                    <div class="alert alert-success">
                                        <?= session()->getFlashdata('success') ?>
                                    </div>
                                <?php endif; ?>

                                <?php if (session()->getFlashdata('warning')): ?>
                                    <div class="alert alert-warning">
                                        <?= session()->getFlashdata('warning') ?>
                                    </div>
                                <?php endif; ?>
                                <div class="card">
                                    <div class="card-header bg-primary text-white">
                                        <h4 class="mb-0 fs-5"><i class="bi bi-wallet2"></i> Generate Team Total</h4>
                                    </div>
                                    
                                    <div class="card-body p-4">
                                        <p class="text-muted mb-4">
                                            Click the button below to calculate Team's Total.
                                        </p>

                                        <input type="hidden" class="csrf" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />

                                        <div class="d-grid gap-2">
                                            <a href="<?= base_url('admin/generateteamtotal') ?>" class="btn btn-warning mx-5">Generate Team Total</a>
                                        </div>

                                        <div id="response-area" class="mt-4"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="card">
                                    <div class="card-header bg-primary text-white">
                                        <h4 class="mb-0 fs-5"><i class="bi bi-wallet2"></i> Run Rank Update</h4>
                                    </div>
                                    
                                    <div class="card-body p-4">
                                        <p class="text-muted mb-4">
                                            Click the button below to calculate & Run <strong>Rank Upgrade</strong> based on team's performace.
                                        </p>

                                        <input type="hidden" class="csrf" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />

                                        <div class="d-grid gap-2">
                                            <a href="<?= base_url('ranks/ranksupdate') ?>" class="btn btn-primary mx-5">Run Rank Update</a>
                                        </div>

                                        <div id="response-area" class="mt-4"></div>
                                    </div>
                                </div>
                            </div>
<?php if (false): /* Lifetime Income distribution DISABLED — generation stopped. */ ?>
                            <div class="col-lg-4">
                                <div class="card">
                                    <div class="card-header bg-primary text-white">
                                        <h4 class="mb-0 fs-5"><i class="bi bi-wallet2"></i> Lifetime Income Distribution</h4>
                                    </div>

                                    <div class="card-body p-4">
                                        <p class="text-muted mb-4">
                                            Click the button below to calculate <strong>1%</strong> of total payments from the last 24 hours and distribute it equally among all eligible users (Verified Level 11).
                                        </p>

                                        <input type="hidden" class="csrf" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />

                                        <div class="d-grid gap-2">
                                            <button id="btn-distribute" class="btn btn-primary btn-lg">
                                                <span id="btn-text">Run Distribution Process</span>
                                                <span id="btn-spinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                                            </button>
                                        </div>

                                        <div id="response-area" class="mt-4"></div>
                                    </div>
                                </div>
                            </div>
<?php endif; ?>
                        </div>
                
                        
                    <?php }?> 

                </div> <!-- container -->

            </div> <!-- content -->

            <!-- Footer -->
            <?//= view('layouts/footer.php') ?>
            <?= view('layouts/adminfooter.php') ?>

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
    <!-- <script src="assets/js/vendor.min.js"></script> -->
    

    <!-- App js -->
        <script src="<?=site_url("assets/js/app.js?v=20261026")?>"></script>
    <!-- <script src="assets/js/app.js"></script> -->
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        
        const btn = document.getElementById('btn-distribute');
        const btnText = document.getElementById('btn-text');
        const btnSpinner = document.getElementById('btn-spinner');
        const responseArea = document.getElementById('response-area');
        
        if (btn) btn.addEventListener('click', function() {
            // 1. Get CSRF Data
            const csrfInput = document.querySelector('.csrf');
            const csrfName = csrfInput.getAttribute('name');
            const csrfHash = csrfInput.value;

            // 2. UI Updates: Show Loading State
            btn.disabled = true;
            btnText.textContent = 'Processing...';
            btnSpinner.classList.remove('d-none');
            responseArea.innerHTML = ''; // Clear previous results

            // 3. Prepare Data
            let formData = new FormData();
            formData.append(csrfName, csrfHash);

            // 4. Send Request
            fetch('<?= base_url('admin/genlti') ?>', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                // Update CSRF for next request if returned
                if(data.token) {
                    csrfInput.value = data.token;
                }

                // 5. Render Response
                let html = '';
                
                if (data.status === 'success') {
                    html += `
                        <div class="alert alert-success shadow-sm" role="alert">
                            <h5 class="alert-heading fw-bold">Success!</h5>
                            <p class="mb-0">${data.message}</p>
                        </div>
                    `;
                    
                    if (data.data) {
                        html += `
                            <div class="card bg-light border-0 mt-3">
                                <div class="card-body">
                                    <h6 class="card-title text-secondary border-bottom pb-2">Summary Statistics</h6>
                                    <table class="table table-borderless table-sm mb-0">
                                        <tr>
                                            <td class="text-muted">Total Sales (24h):</td>
                                            <td class="text-end fw-bold">${data.data.total_collected}</td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Pool Amount (1%):</td>
                                            <td class="text-end fw-bold">${data.data.distributed_pool}</td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Eligible Users:</td>
                                            <td class="text-end fw-bold">${data.data.users_count}</td>
                                        </tr>
                                        <tr class="table-primary rounded">
                                            <td class="ps-2 fw-bold text-primary">Income Per User:</td>
                                            <td class="pe-2 text-end fw-bold text-primary fs-5">${data.data.amount_each}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        `;
                    }
                } else {
                    html += `
                        <div class="alert alert-danger shadow-sm" role="alert">
                            <h5 class="alert-heading fw-bold">Error</h5>
                            <p class="mb-0">${data.message}</p>
                        </div>
                    `;
                }

                responseArea.innerHTML = html;
            })
            .catch(error => {
                console.error('Error:', error);
                responseArea.innerHTML = `
                    <div class="alert alert-danger shadow-sm" role="alert">
                        <strong>System Error:</strong> The request failed. Check the console for details.
                    </div>
                `;
            })
            .finally(() => {
                // 6. Reset Button State
                btn.disabled = false;
                btnText.textContent = 'Run Distribution Process';
                btnSpinner.classList.add('d-none');
            });
        });
    });
</script>

</body>


</html>