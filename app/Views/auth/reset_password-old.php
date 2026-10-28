<!DOCTYPE html>
<html lang="en">
    
<head>
        <meta charset="utf-8" />
        <title>Password Recovery | Nivara Grand</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="GSIPL Group" name="description" /> 
        <meta content="Nivara Grand" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <!-- App favicon -->
        <link rel="shortcut icon" href="<?= base_url('assets/images/favicon.ico') ?>">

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
                                                <img src="<?= base_url('assets/images/nivara-grand.svg') ?>" alt="" height="50" />
                                            </a>
                                        </div>

                                        <h6 class="h5 mb-3 mt-3">Reset Password</h6>
                                        <?php if (session()->getFlashdata('error') !== null): ?>
                                            <div class="alert alert-danger" role="alert">
                                                
                                                <?php 
                                                // Get the flashdata (which is the array of errors)
                                                $errors = session()->getFlashdata('error'); 
                                                
                                                // Check if $errors is indeed an array (it should be)
                                                if (is_array($errors)): ?>
                                                    <ul>
                                                        <?php foreach ($errors as $error): ?>
                                                            <li><?= esc($error) ?></li> 
                                                        <?php endforeach; ?>
                                                    </ul>
                                                <?php else: ?>
                                                    <?= esc($errors) ?>
                                                <?php endif; ?>
                                                
                                            </div>
                                        <?php endif; ?>

                                        <?php if (session()->getFlashdata('success')): ?>
                                            <div class="alert alert-success" role="alert">
                                                <?= session()->getFlashdata('success') ?>
                                            </div>
                                        <?php endif; ?>
                                        <form action="/update-password" class="authentication-form" method="post">
                                            <?= csrf_field() ?> 
                                            <div class="mb-3">
                                                <label class="form-label">New Password</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">
                                                        <i class="icon-dual" data-feather="lock"></i>
                                                    </span>
                                                    <input type="password" class="form-control" id="password" name="password" placeholder="Enter New password" required minlength="8" onkeyup="checkPasswordStrength()" maxlength="20">
                                                    <div class="input-group-append">
                                                        <button type="button" class="btn btn-dark" id="btn_pass" onclick="pass()"><i class="uil uil-eye"></i></button>
                                                    </div>
                                                    <small>Password Must be Minimum 8 Character Long. Must Contain at-least One Number, One Capital and Small Letter and One special Character</small>
                                                    <div id="passwordStrengthIndicator"></div>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Confirm New Password</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">
                                                        <i class="icon-dual" data-feather="lock"></i>
                                                    </span>
                                                    <input type="password" class="form-control" id="password_confirm" name="password_confirm" required placeholder="Confirm New password">
                                                    <div class="input-group-append">
                                                        <button type="button" class="btn btn-dark" id="btn_cpass" onclick="cpass()"><i class="uil uil-eye"></i></button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mb-0 text-center">
                                                <button class="btn btn-primary w-100" type="submit"> Submit</button>
                                            </div>
                                            <input type="hidden" name="token" value="<?= $token ?>">
                                        </form>
                                        
                                    </div>
                                    <div class="col-lg-6 d-none d-lg-inline-block">
                                        <div class="auth-page-sidebar">
                                            <div class="overlay"></div>
                                            <div class="auth-user-testimonial">
                                                <p class="fs-24 fw-bold text-white mb-1">GSIPL!</p>
                                                <p class="lead">"An elegent way to have a happening life!"</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                            </div> <!-- end card-body -->
                        </div>
                        <!-- end card -->

                        <div class="row mt-3">
                            <div class="col-12 text-center">
                                <p class="text-muted">Back to <a href="/login" class="text-primary fw-bold ms-1">Login</a></p>
                            </div> <!-- end col -->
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
            function cpass(){
                if(document.getElementById('password_confirm').type === 'text'){
                    document.getElementById('passwpassword_confirmord').type = 'password';
                    document.getElementById('btn_cpass').innerHTML = '<i class="uil uil-eye"></i>';
                }else{
                    document.getElementById('password_confirm').type = 'text';
                    document.getElementById('btn_cpass').innerHTML = '<i class="uil uil-eye-slash"></i>';
                }
            }
            function checkPasswordStrength() {
                const password = document.getElementById('password').value;
                const strengthIndicator = document.getElementById('passwordStrengthIndicator');
                let strength = 0;
                let feedback = '';

                // Criteria 1: Length
                if (password.length >= 8) {
                    strength += 1;
                    feedback += 'Length: OK. ';
                } else {
                    feedback += 'Length: Must be at least 8 characters. ';
                }

                // Criteria 2: Uppercase letters
                if (password.match(/[A-Z]/)) {
                    strength += 1;
                    feedback += 'Uppercase: OK. ';
                } else {
                    feedback += 'Uppercase: Missing. ';
                }

                // Criteria 3: Lowercase letters
                if (password.match(/[a-z]/)) {
                    strength += 1;
                    feedback += 'Lowercase: OK. ';
                } else {
                    feedback += 'Lowercase: Missing. ';
                }

                // Criteria 4: Numbers
                if (password.match(/[0-9]/)) {
                    strength += 1;
                    feedback += 'Numbers: OK. ';
                } else {
                    feedback += 'Numbers: Missing. ';
                }

                // Criteria 5: Special characters
                if (password.match(/[^A-Za-z0-9]/)) {
                    strength += 1;
                    feedback += 'Special Characters: OK. ';
                } else {
                    feedback += 'Special Characters: Missing. ';
                }

                // Update indicator based on strength score
                if (strength === 0) {
                    strengthIndicator.textContent = 'Very Weak';
                    strengthIndicator.style.color = 'red';
                } else if (strength <= 2) {
                    strengthIndicator.textContent = 'Weak';
                    strengthIndicator.style.color = 'orange';
                } else if (strength <= 4) {
                    strengthIndicator.textContent = 'Medium';
                    strengthIndicator.style.color = 'yellowgreen';
                } else {
                    strengthIndicator.textContent = 'Strong';
                    strengthIndicator.style.color = 'green';
                }

                strengthIndicator.textContent += ` (${feedback.trim()})`;
            }
        </script>
        
    </body>

</html>