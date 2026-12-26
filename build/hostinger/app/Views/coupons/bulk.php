<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Bulk Broker Credit Notes | Nivara Grand</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured System To Generate Earnings" name="description" />
    <meta content="Nivara Grand" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <?= view('layouts/_favicon') ?>

    <link href="<?= site_url('assets/css/icons.min.css') ?>" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap-icons.min.css') ?>">
    <link href="<?= site_url('assets/css/app.min.css') ?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
    <script src="<?= site_url('assets/js/config.js?v=20261026') ?>"></script>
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
                                <h4 class="page-title">Bulk Broker Credit Notes</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">ANGC Infra</a></li>
                                        <li class="breadcrumb-item"><a href="<?= base_url('coupons') ?>">Credit Notes</a></li>
                                        <li class="breadcrumb-item active">Bulk Generate</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="container mt-4">
                        <div class="card shadow-lg">
                            <div class="card-header bg-primary text-white">
                                <h3 class="mb-0"><?= esc($title) ?></h3>
                            </div>
                            <div class="card-body">

                                <?= csrf_field() ?>

                                <div class="alert alert-info">
                                    <i class="bi bi-info-circle me-1"></i>
                                    This batch is issued <strong>to the broker you select below</strong>. It appears on that
                                    broker's dashboard, and each note is redeemable <strong>by any broker in that broker's team
                                    (their entire downline)</strong>. Each discounts
                                    <strong>₹<?= number_format($bulk_value, 2) ?></strong> off the
                                    <strong>₹<?= number_format($min_purchase, 2) ?></strong> broker registration fee, so the
                                    new recruit pays only <strong>₹<?= number_format($out_of_pocket, 2) ?></strong> out of
                                    pocket. Usable once. The coupon value is derived from the current registration fee at
                                    generation time; the recruit who redeems each note is recorded automatically on payment.
                                </div>

                                <div id="bulkAlert" class="mb-3" style="display:none;"></div>

                                <div class="row mb-3">
                                    <div class="col-md-8 position-relative">
                                        <label for="brokerSearch" class="form-label">Issue to Broker <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="brokerSearch" autocomplete="off"
                                               placeholder="Search broker by name, email or referral code…">
                                        <input type="hidden" id="brokerId" value="">
                                        <div id="brokerResults" class="list-group position-absolute w-100 shadow"
                                             style="z-index:1000; display:none; max-height:260px; overflow:auto;"></div>
                                        <div id="brokerSelected" class="mt-2" style="display:none;">
                                            <span class="badge bg-success-subtle text-success p-2">
                                                <i class="bi bi-person-check me-1"></i>
                                                <span id="brokerSelectedName"></span>
                                                <span class="text-muted">(<span id="brokerSelectedRef"></span>)</span>
                                            </span>
                                            <button type="button" class="btn btn-sm btn-link text-danger p-0 ms-2" id="brokerClear">change</button>
                                        </div>
                                        <small class="text-muted">These notes are redeemable only by people who register under this broker's referral code.</small>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <label class="form-label">How many? <span class="text-danger">*</span></label>
                                        <select class="form-select" id="quantity">
                                            <option value="50">50 Coupons</option>
                                            <option value="100">100 Coupons</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Discount Value (₹)</label>
                                        <input type="text" class="form-control" value="<?= number_format($bulk_value, 2) ?>" readonly>
                                        <small class="text-muted">Registration fee − ₹<?= number_format($out_of_pocket, 2) ?> (broker's share).</small>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Min. Purchase (₹)</label>
                                        <input type="text" class="form-control" value="<?= number_format($min_purchase, 2) ?>" readonly>
                                        <small class="text-muted">From broker registration fee setting.</small>
                                    </div>
                                </div>

                                <div class="row mb-4">
                                    <div class="col-md-4">
                                        <label for="expiry" class="form-label">Expiry Date <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" id="expiry" min="<?= date('Y-m-d') ?>">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Next Code Starts At</label>
                                        <input type="text" class="form-control" value="<?= esc($next_code) ?>" readonly>
                                        <small class="text-muted">Codes are issued sequentially.</small>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between">
                                    <a href="<?= base_url('coupons') ?>" class="btn btn-secondary">
                                        <i class="bi bi-arrow-left"></i> Back to List
                                    </a>
                                    <button type="button" class="btn btn-primary" id="generateBtn">
                                        <i class="bi bi-collection"></i> Generate Coupons
                                    </button>
                                </div>

                            </div>
                        </div>
                    </div>

                </div> <!-- container -->
            </div> <!-- content -->

            <?= view('layouts/footer.php') ?>
        </div>
    </div>
    <!-- END wrapper -->

    <?= view('layouts/offcanvas'); ?>

    <script src="<?= site_url('assets/js/vendor.min.js') ?>"></script>
    <script src="<?= site_url('assets/js/app.js?v=20261026') ?>"></script>

    <script>
        "use strict";
        (function () {
            const btn       = document.getElementById('generateBtn');
            const alertBox  = document.getElementById('bulkAlert');
            // CodeIgniter CSRF field rendered by csrf_field()
            const csrfInput = document.querySelector('input[name="<?= csrf_token() ?>"]');
            let csrfHash    = csrfInput ? csrfInput.value : '';

            function showAlert(type, html) {
                alertBox.className   = 'alert alert-' + type;
                alertBox.innerHTML   = html;
                alertBox.style.display = 'block';
            }

            // ── Broker typeahead ────────────────────────────────────────────
            const brokerSearch   = document.getElementById('brokerSearch');
            const brokerId       = document.getElementById('brokerId');
            const brokerResults  = document.getElementById('brokerResults');
            const brokerSelected = document.getElementById('brokerSelected');
            const brokerSelName  = document.getElementById('brokerSelectedName');
            const brokerSelRef   = document.getElementById('brokerSelectedRef');
            const brokerClear    = document.getElementById('brokerClear');
            let searchTimer = null;

            function clearBroker() {
                brokerId.value = '';
                brokerSelected.style.display = 'none';
                brokerSearch.style.display = 'block';
                brokerSearch.value = '';
                brokerResults.style.display = 'none';
                brokerSearch.focus();
            }
            brokerClear.addEventListener('click', clearBroker);

            brokerSearch.addEventListener('input', function () {
                const q = brokerSearch.value.trim();
                clearTimeout(searchTimer);
                if (q.length < 2) { brokerResults.style.display = 'none'; return; }
                searchTimer = setTimeout(function () {
                    fetch('<?= base_url('coupons/search-broker') ?>?q=' + encodeURIComponent(q), {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    })
                    .then(function (r) { return r.json(); })
                    .then(function (data) {
                        if (data.csrf) { csrfHash = data.csrf; if (csrfInput) csrfInput.value = data.csrf; }
                        brokerResults.innerHTML = '';
                        if (data.status !== 'success' || !data.brokers.length) {
                            brokerResults.innerHTML = '<div class="list-group-item text-muted">' +
                                (data.message || 'No matching brokers.') + '</div>';
                            brokerResults.style.display = 'block';
                            return;
                        }
                        data.brokers.forEach(function (b) {
                            const item = document.createElement('button');
                            item.type = 'button';
                            item.className = 'list-group-item list-group-item-action';
                            const h = v => String(v ?? '').replace(/[&<>"']/g, c => '&#' + c.charCodeAt(0) + ';');   // member text, not HTML
                            item.innerHTML = '<strong>' + h(b.name) + '</strong> ' +
                                '<span class="text-muted small">' + h(b.email) + '</span>' +
                                '<span class="badge bg-light text-dark float-end">' + h(b.ref_code) + '</span>';
                            item.addEventListener('click', function () {
                                brokerId.value = b.id;
                                brokerSelName.textContent = b.name;
                                brokerSelRef.textContent = b.ref_code;
                                brokerSelected.style.display = 'block';
                                brokerSearch.style.display = 'none';
                                brokerResults.style.display = 'none';
                            });
                            brokerResults.appendChild(item);
                        });
                        brokerResults.style.display = 'block';
                    })
                    .catch(function () { brokerResults.style.display = 'none'; });
                }, 250);
            });

            document.addEventListener('click', function (e) {
                if (!brokerResults.contains(e.target) && e.target !== brokerSearch) {
                    brokerResults.style.display = 'none';
                }
            });

            btn.addEventListener('click', async function () {
                const quantity = parseInt(document.getElementById('quantity').value, 10);
                const expiry   = document.getElementById('expiry').value;
                const broker   = brokerId.value;

                if (!broker) {
                    showAlert('warning', 'Please select the broker these credit notes are for.');
                    return;
                }

                if (!expiry) {
                    showAlert('warning', 'Please choose an expiry date.');
                    return;
                }

                if (!await gsConfirm({
                    title:   'Issue ' + quantity + ' credit notes?',
                    message: quantity + ' credit notes worth ₹<?= number_format($bulk_value, 0) ?> each will be issued to '
                             + brokerSelName.textContent + '.',
                    tone: 'warning', okLabel: 'Issue credit notes'
                })) {
                    return;
                }

                btn.disabled  = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Generating…';

                fetch('<?= base_url('coupons/bulkstore') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfHash
                    },
                    body: JSON.stringify({ quantity: quantity, expiry: expiry, broker_id: broker })
                })
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    if (data.csrf) { csrfHash = data.csrf; if (csrfInput) csrfInput.value = data.csrf; }

                    if (data.status === 'success') {
                        showAlert('success',
                            '<i class="bi bi-check-circle me-1"></i> ' + data.message +
                            '<br><small>Codes <strong>' + data.first_code + '</strong> → <strong>' +
                            data.last_code + '</strong></small>');
                        btn.innerHTML = '<i class="bi bi-collection"></i> Generate Coupons';
                        btn.disabled  = false;
                    } else {
                        showAlert('danger', '<i class="bi bi-exclamation-triangle me-1"></i> ' + (data.message || 'Failed.'));
                        btn.innerHTML = '<i class="bi bi-collection"></i> Generate Coupons';
                        btn.disabled  = false;
                    }
                })
                .catch(function () {
                    showAlert('danger', 'A network error occurred. Please try again.');
                    btn.innerHTML = '<i class="bi bi-collection"></i> Generate Coupons';
                    btn.disabled  = false;
                });
            });
        })();
    </script>

</body>

</html>
