<!DOCTYPE html>
<html lang="en">
    
    <head>
        <meta charset="utf-8" />
        <title>Log In | Nivara Grand</title>
        <meta property="og:image" content="<?= base_url('assets/images/gsipl-flayer.png') ?>" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="GSIPL Group" name="description" /> 
        <meta content="Nivara Grand" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <!-- App favicon -->
        <link rel="shortcut icon" href="assets/images/favicon.ico">

		<!-- Icons CSS -->
		<link href="<?= base_url('assets/css/icons.min.css') ?>" rel="stylesheet" type="text/css" />

		<!-- App CSS -->
		<link href="<?= base_url('assets/css/app.min.css') ?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />

		<!-- Config js -->
		<script src="<?= base_url('assets/js/config.js?v=20261026') ?>"></script> 

    </head>
    <body class="authentication-bg">
        
        <div class="account-pages my-5">
            <div class="container">
                <h2>Email Verification Required</h2>
                <div class="alert alert-warning">
                    Your account is not yet verified. Please check your email inbox (and spam folder) for the verification link.
                </div>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                <?php elseif (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                <?php endif; ?>

                <h3>Resend Verification Link</h3>
                <p>If you haven't received the email or your link has expired, click the button below.</p>

                <form action="<?= url_to('VerificationController::resendLink') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" name="email" id="email" class="form-control" value="<?= esc($email) ?>" required readonly>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3">Resend Verification Link</button>
                </form>
                
                <p class="mt-4">
                    <a href="<?= url_to('AuthController::login') ?>">Go back to login</a>
                </p>
            </div>
        </div>
        <!-- end page -->

        <!-- Vendor js -->
        <script src="<?= base_url('assets/js/vendor.min.js') ?>"></script>

        <!-- App js -->
        <script src="<?= base_url('assets/js/app.js?v=20261026') ?>"></script>