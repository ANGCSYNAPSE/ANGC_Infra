<?php /* What a member sees about someone in their own team: contact and rank only. No ID documents, bank or income. */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Team Member | Nivara Grand</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?= view('layouts/_favicon') ?>
    <link href="<?= site_url('assets/css/icons.min.css') ?>" rel="stylesheet" type="text/css">
    <link href="<?= site_url('assets/css/app.min.css') ?>" rel="stylesheet" type="text/css">
    <script src="<?= site_url('assets/js/config.js?v=20261026') ?>"></script>
</head>
<body>
<div id="wrapper">
    <?= view('layouts/topbar') ?>
    <div class="left-side-menu">
        <div class="h-100" data-simplebar>
            <?= view('layouts/sidemenu') ?>
            <div class="clearfix"></div>
        </div>
    </div>
    <div class="content-page">
        <div class="content">
            <div class="container-fluid">
                <div class="card mt-3" style="max-width:640px">
                    <div class="card-body">
                        <h4 class="mb-3"><?= esc(trim($member['first_name'] . ' ' . $member['last_name'])) ?></h4>
                        <dl class="row mb-0">
                            <dt class="col-sm-4">Email</dt><dd class="col-sm-8"><?= esc($member['email']) ?></dd>
                            <dt class="col-sm-4">Mobile</dt><dd class="col-sm-8"><?= esc($member['mobile']) ?></dd>
                            <dt class="col-sm-4">Type</dt><dd class="col-sm-8"><?= esc($member['broker_investor']) ?></dd>
                            <dt class="col-sm-4">Rank</dt><dd class="col-sm-8"><?= esc($rankName) ?></dd>
                            <dt class="col-sm-4">City</dt><dd class="col-sm-8"><?= esc($member['city'] ?: '-') ?></dd>
                            <dt class="col-sm-4">Joined</dt><dd class="col-sm-8"><?= esc($member['created_at'] ? date('d M Y', strtotime($member['created_at'])) : '-') ?></dd>
                        </dl>
                        <a class="btn btn-primary mt-3" href="<?= site_url('team/usertreview/' . (int) $member['id']) ?>">View their team tree</a>
                        <a class="btn btn-light mt-3" href="<?= site_url('team/direct') ?>">Back to My Team</a>
                    </div>
                </div>
            </div>
        </div>
        <?= view('layouts/footer.php') ?>
    </div>
</div>
<script src="<?= site_url('assets/js/vendor.min.js') ?>"></script>
<script src="<?= site_url('assets/js/app.js?v=20261026') ?>"></script>
</body>
</html>
