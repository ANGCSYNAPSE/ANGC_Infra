<?= view('layouts/header'); ?>
<link href="<?= base_url('assets/css/icons.min.css') ?>" rel="stylesheet" type="text/css">
<link href="<?= base_url('assets/css/app.min.css') ?>" rel="stylesheet" type="text/css">
<script src="<?= base_url('assets/js/config.js?v=20261026') ?>"></script>
<style>
    .recheck-card { max-width: 860px; margin: 0 auto; border: 0; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 30px rgba(44, 62, 120, .12); }
    .recheck-banner { padding: 24px; color: #fff; background: linear-gradient(135deg, #ef476f, #c92856); }
    .recheck-label { color: #72809a; font-size: .73rem; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; }
    .recheck-value { color: #26324a; font-weight: 600; }
</style>
</head>
<body>
<div id="wrapper">
    <?= view('layouts/topbar'); ?>
    <div class="left-side-menu"><div class="h-100" data-simplebar><?= view('layouts/sidemenu'); ?><div class="clearfix"></div></div></div>
    <div class="content-page"><div class="content"><div class="container-fluid py-4">
        <div class="page-title-box"><h4 class="page-title">Re-upload receipt / request recheck</h4><div class="page-title-right"><ol class="breadcrumb m-0"><li class="breadcrumb-item">Payments</li><li class="breadcrumb-item active">Recheck</li></ol></div></div>
        <?php
            $reason = trim((string) ($payment['rejection_reason'] ?? $payment['notes'] ?? ''));
            $paymentDate = !empty($payment['payment_date']) ? date('Y-m-d', strtotime($payment['payment_date'])) : '';
        ?>
        <div class="card recheck-card">
            <div class="recheck-banner"><div class="d-flex align-items-center"><i class="mdi mdi-file-document-edit-outline fs-2 me-3"></i><div><h4 class="mb-1 text-white">Accounts needs an updated receipt</h4><p class="mb-0 text-white-50">Send the corrected payment details and document. This payment will return to Stage A for review.</p></div></div></div>
            <div class="card-body p-4 p-md-5">
                <div class="alert alert-warning border-0 mb-4"><strong>Admin’s reason:</strong> <?= esc($reason !== '' ? $reason : 'Please provide a clear payment receipt and the correct transaction details.') ?></div>
                <div class="row g-3 mb-4 p-3 rounded-3" style="background:#f7f9fd">
                    <div class="col-md-4"><span class="recheck-label">Sale</span><div class="recheck-value"><?= esc($payment['sale_id'] ?? '—') ?></div></div>
                    <div class="col-md-4"><span class="recheck-label">Amount submitted</span><div class="recheck-value">₹<?= number_format((float) ($payment['amount_paid'] ?? 0), 2) ?></div></div>
                    <div class="col-md-4"><span class="recheck-label">Payment ID</span><div class="recheck-value">#<?= esc($payment['id'] ?? '') ?></div></div>
                </div>

                <?php if ($errors = session()->getFlashdata('errors')): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
                <form action="<?= site_url('payments/processReupload') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="payment_id" value="<?= esc($payment['id'] ?? '') ?>">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Payment method <span class="text-danger">*</span></label><select class="form-select" name="payment_method" required><option value="UPI" <?= ($payment['payment_method'] ?? '') === 'UPI' ? 'selected' : '' ?>>UPI</option><option value="Bank Transfer" <?= ($payment['payment_method'] ?? '') === 'Bank Transfer' ? 'selected' : '' ?>>Bank transfer</option></select></div>
                        <div class="col-md-6"><label class="form-label">Transaction ID / UTR <span class="text-danger">*</span></label><input class="form-control" name="transaction_id" required value="<?= esc(old('transaction_id', $payment['transaction_id'] ?? '')) ?>"></div>
                        <div class="col-md-6"><label class="form-label">Payment date <span class="text-danger">*</span></label><input type="date" class="form-control" name="payment_date" required value="<?= esc(old('payment_date', $paymentDate)) ?>"></div>
                        <div class="col-md-6"><label class="form-label">Replacement receipt <span class="text-danger">*</span></label><input type="file" class="form-control" name="payment_pic" accept="image/jpeg,image/png,application/pdf" required><div class="form-text">JPG, PNG, or PDF — maximum 2 MB.</div></div>
                        <div class="col-12"><label class="form-label">Message to Accounts <span class="text-muted">(optional)</span></label><textarea class="form-control" name="resubmission_note" rows="3" maxlength="1000" placeholder="For example: I have uploaded the bank transfer receipt again. Please verify UTR …"><?= esc(old('resubmission_note')) ?></textarea><div class="form-text">Accounts will see this message with your newly uploaded document.</div></div>
                    </div>
                    <div class="d-flex flex-wrap gap-2 justify-content-end mt-4 pt-3 border-top"><a class="btn btn-light" href="<?= site_url('payments/my') ?>">Cancel</a><button type="submit" class="btn btn-primary"><i class="mdi mdi-send-outline me-1"></i> Send to Accounts for recheck</button></div>
                </form>
            </div>
        </div>
    </div></div><?= view('layouts/footer.php') ?></div></div>
<?= view('layouts/offcanvas'); ?>
<script src="<?= site_url('assets/js/vendor.min.js') ?>"></script>
<script src="<?= site_url('assets/js/app.js?v=20261026') ?>"></script>
</body></html>
