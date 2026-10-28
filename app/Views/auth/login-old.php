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
                <div class="row justify-content-center">
                    <div class="col-xl-10">
                        <div class="card">
                            <div class="card-body p-0">
                                <div class="row g-0">
                                    <div class="col-lg-6 p-4">
                                        <div class="mx-auto">
                                            <a href="index.html">
                                                <img src="<?= base_url('assets/images/nivara-grand.svg') ?>" alt="" height="80" />
                                            </a>
                                        </div>

                                        <h6 class="h5 mb-0 mt-3">Welcome back!</h6>
                                        <p class="text-muted mt-1 mb-4">
                                            Enter your email address and password to access GSIPL Control Panel.
                                        </p>
                                        
                                        <?php if (session()->getFlashdata('error')): ?>
                                            <div class="alert alert-danger">
                                                <?= session()->getFlashdata('error') ?>
                                            </div>
                                        <?php endif; ?>
                                        <?php if (session()->getFlashdata('success')): ?>
                                            <div class="alert alert-success">
                                                <?= session()->getFlashdata('success') ?>
                                            </div>
                                        <?php endif; ?>
                                        <?php if (isset($validation)): ?>
                                            <div class="alert alert-danger">
                                                <?= $validation->listErrors() ?>
                                            </div>
                                        <?php endif; ?>
                                        <?php if (isset($validation)): ?>
                                            <div class="alert alert-danger">
                                                <ul class="mb-0">
                                                    <?php foreach ($validation->getErrors() as $error): ?>
                                                        <li><?= esc($error) ?></li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </div>
                                        <?php endif; ?>
                                        <form action="/login" class="authentication-form" method="post">
                                            <?= csrf_field() ?>
                                            <div class="mb-3">
                                                <label class="form-label">Email Address</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">
                                                        <i class="icon-dual" data-feather="mail"></i>
                                                    </span>
                                                    <input type="email" class="form-control" id="email" name="email" placeholder="type your email id here">
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Password</label>
                                                <a href="/forgot-password" class="float-end text-muted text-unline-dashed ms-1">Forgot your password?</a>
                                                <div class="input-group">
                                                    <span class="input-group-text">
                                                        <i class="icon-dual" data-feather="lock"></i>
                                                    </span>
                                                    <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password">
                                                    <div class="input-group-append">
                                                        <button type="button" class="btn btn-dark" id="btn_pass" onclick="pass()"><i class="uil uil-eye"></i></button>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <div class="form-check">
                                                    <input type="checkbox" class="form-check-input" id="checkbox-signin" checked>
                                                    <label class="form-check-label" for="checkbox-signin">Remember me</label>
                                                </div>
                                            </div>

                                            <div class="mb-3 text-center d-grid">
                                                <button class="btn btn-primary" type="submit">Log In</button>
                                            </div>
                                        </form>
                                        <!-- <div class="py-3 text-center"><span class="fs-16 fw-bold">OR</span></div>
                                        <div class="row">
                                            <div class="col-12 text-center">
                                                <a href="#" class="btn btn-white mb-2 mb-sm-0"><i class='uil uil-google icon-google me-2'></i>With Google</a>
                                                <a href="#" class="btn btn-white mb-2 mb-sm-0"><i class='uil uil-facebook me-2 icon-fb'></i>With Facebook</a>
                                            </div>
                                        </div> -->
                                    </div>
                                    <div class="col-lg-6 d-none d-md-inline-block">
                                        <div class="auth-page-sidebar">
                                            <div class="overlay"></div>
                                            <div class="auth-user-testimonial">
                                                <p class="fs-24 fw-bold text-white mb-1">GSIPL!</p>
                                                <p class="lead">"An elegent way to have a happening life!"</p>
                                                <!-- <p>- Admin User</p> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                            </div> <!-- end card-body -->
                        </div>
                        <!-- end card -->

                        <div class="row mt-3">
                            <div class="col-12 text-center">
                                <p class="text-muted">Wan't to know more about us? <a href="/" class="text-primary fw-bold ms-1">Go To GSIPL Home</a></p>
                            </div> 
                        </div>
                        <!-- end row -->

                    </div> <!-- end col -->
                </div>
                <!-- end row -->
            </div>
            <!-- end container -->
        </div>
        <!-- end page -->

        <!-- Vendor js -->
        <script src="<?= base_url('assets/js/vendor.min.js') ?>"></script>

        <!-- App js -->
        <script src="<?= base_url('assets/js/app.js?v=20261026') ?>"></script>

        <script>
            function pass(){
                if(document.getElementById('password').type === 'text'){
                    document.getElementById('password').type = 'password';
                    document.getElementById('btn_pass').innerHTML = '<i class="uil uil-eye"></i>';
                }else{
                    document.getElementById('password').type = 'text';
                    document.getElementById('btn_pass').innerHTML = '<i class="uil uil-eye-slash"></i>';
                }
            }
        </script>
        <script>
            // Ping the server every 5 minutes (300,000 milliseconds)
            setInterval(function() {
                fetch('/keep-alive');
            }, 300000);
        </script>

        
    </body>

</html>
