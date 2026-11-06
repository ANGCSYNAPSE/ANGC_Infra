<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="utf-8" />
    <title>ANGC Infra | Your Path to Wealth Begins Here!</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="format-detection" content="telephone=no">
    <meta content="Turn Land into Legacy - Invest, Rent, and Reap the Rewards of Tomorrow, Your Path to Wealth Begins Here!" name="description" />
    <meta content="Nivara Grand" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="csrf-token-name"  content="<?= csrf_token() ?>">
    <meta name="csrf-token-value" content="<?= csrf_hash() ?>">
    <?= view('layouts/_favicon') ?>
    <style>
        /* Global guard: the fixed left sidebar adds margin-left to .content-page
           but the theme never caps its width, so an expanded sidebar can push
           content past the viewport (page-level horizontal scroll). Clip it at
           the wrapper — `clip` (not `hidden`) so position:sticky keeps working;
           wide tables in .table-responsive still scroll inside their own box. */
        #wrapper { overflow-x: clip; }
        .content-page { min-width: 0; }
    </style>
    <script>
        var BASE_URL = "<?= base_url() ?>";
    </script>
