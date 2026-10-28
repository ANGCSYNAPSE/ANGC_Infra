<!DOCTYPE html>
<html lang="en">
    
<head>
        <meta charset="utf-8" />
        <title>Page Not Found | 404 Error Page | Nivara Grand</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="A fully featured System To Generate Earnings" name="description" />
        <meta content="Nivara Grand" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <!-- App favicon (shared: layouts/_favicon.php) -->
        <?= view('layouts/_favicon') ?>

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
                <div class="row justify-content-center">
                    <div class="col-xl-4 col-lg-5 col-8">
                        <div class="text-center">
                            
                            <div>
                                <img src="<?= base_url('assets/images/not-found.png') ?>" alt="" class="img-fluid" />
                            </div>
                        </div>

                    </div>
                </div>

                <div class="row">
                    <div class="col-12 text-center">
                        <h3 class="mt-3">We couldn’t connect the dots</h3>
                        <p class="text-muted mb-4">The Module is Not Active Yet. <br/> Will be added soon for testing.</p>
                        <!-- <p class="text-muted mb-4">This page was not found. <br/> You may have mistyped the address or the page may have moved.</p> -->

                        <a href="/dashboard" class="btn btn-lg btn-primary">Take me back to Home</a>
                    </div>
                </div>
            </div>
            <!-- end container -->
        </div>
        <!-- end account-pages -->

        <!-- Vendor js -->
        <script src="<?= base_url('assets/js/vendor.min.js') ?>"></script>

        <!-- App js -->
        <script src="<?= base_url('assets/js/app.js?v=20261026') ?>"></script>
        
    </body>

</html>