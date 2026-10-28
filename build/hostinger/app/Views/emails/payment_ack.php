<?= view('emails/_brand_top', ['title' => 'Payment acknowledgement']) ?>
    <p style="margin:0 0 14px;">Dear <strong><?= esc($name) ?></strong>,</p>
    <p style="margin:0 0 14px;">Thank you for choosing Nivara Grand.</p>
    <p style="margin:0 0 14px;">This is an acknowledgement of the payment of <strong>&#8377;<?= esc($amount) ?></strong> you made towards your plot booking in <strong><?= esc($projectName) ?></strong>.</p>
    <p style="margin:0 0 14px;">You will receive another email once your payment has been verified against our bank records.</p>

    <?php if (!empty($bank)): ?>
        <?= $this->include('emails/_bank_details') ?>
    <?php endif; ?>
<?= view('emails/_brand_bottom') ?>
