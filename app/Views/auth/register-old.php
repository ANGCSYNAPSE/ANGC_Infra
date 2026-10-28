<!-- app/Views/auth/register.php (NEW) -->
 
<!DOCTYPE html>
<html lang="en">
    
    <head>
        <meta charset="utf-8" />
        <title>Register Your Account | Nivara Grand</title>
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
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body p-0">
                                <div class="row g-0">
                                    <div class="col-lg-6 col-sm-12 p-4">
                                        <div class="mx-auto">
                                            <a href="index.html">
                                                <img src="<?= base_url('assets/images/nivara-grand.svg') ?>" alt="" height="80" />
                                            </a>
                                        </div>

                                        <h6 class="h5 mb-0 mt-3">Create your account</h6>
                                        <p class="text-muted mt-1 mb-4">Create your free account and start using GSIPL</p>
                                        
                                        <?php if (session()->getFlashdata('error')): ?>
                                            <div class="alert alert-danger">
                                                <?php foreach (session()->getFlashdata('error') as $error): ?>
                                                    <li><?= esc($error) ?></li>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                        <?php if (session()->getFlashdata('success')): ?>
                                            <div class="alert alert-success">
                                                <?= session()->getFlashdata('success') ?>
                                            </div>
                                        <?php endif; ?>
                                        <?php if (session()->has('errors')) : ?>
                                            <div class="alert alert-danger">
                                                <?= \Config\Services::validation()->listErrors() ?>
                                            </div>
                                        <?php endif ?>
                                        <?php if (isset($validation)): ?>
                                            <div class="alert alert-danger">
                                                <ul class="mb-0">
                                                    <?php foreach ($validation->getErrors() as $error): ?>
                                                        <li><?= esc($error) ?></li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </div>
                                        <?php endif; ?>
                                        <form action="/registerref" class="authentication-form" method="POST" oninput='confirm_password.setCustomValidity(confirm_password.value != password.value ? "Passwords do not match." : "")'>
                                            <?= csrf_field() ?>
                                            <div class="mb-3">
                                                <label class="form-label">First Name</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">
                                                        <i class="icon-dual" data-feather="user"></i>
                                                    </span>
                                                    <input type="text" class="form-control" id="first_name" name="first_name" placeholder="Your first name" required maxlength="50">
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Last Name</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">
                                                        <i class="icon-dual" data-feather="user"></i>
                                                    </span>
                                                    <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Your last name" required maxlength="50">
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Email Address</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">
                                                        <i class="icon-dual" data-feather="mail"></i>
                                                    </span>
                                                    <input type="email" class="form-control" id="email" name="email" placeholder="your email id" required maxlength="100">
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Mobile Number</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">
                                                        <i class="icon-dual" data-feather="phone-call"></i>
                                                    </span>
                                                    <input type="tel" class="form-control" id="mobile" name=" mobile" placeholder="your mobile number" required maxlength="10" onkeypress="return isNumberKey(event)">
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Password</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">
                                                        <i class="icon-dual" data-feather="lock"></i>
                                                    </span>
                                                    <input type="password"  class="form-control" id="password" name="password" placeholder="Enter your password" required minlength="8" onkeyup="checkPasswordStrength()" maxlength="20">
                                                    <div class="input-group-append">
                                                        <button type="button" class="btn btn-dark" id="btn_pass" onclick="pass()"><i class="uil uil-eye"></i></button>
                                                    </div>
                                                    <small>Password Must be Minimum 8 Character Long. Must Contain at-least One Number, One Capital and Small Letter and One special Character</small>
                                                    <div id="passwordStrengthIndicator"></div>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Confirm Password</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">
                                                        <i class="icon-dual" data-feather="lock"></i>
                                                    </span>
                                                    <input type="password"  class="form-control" id="confirm_password" name="confirm_password" placeholder="Re-Enter your password"  required>
                                                    <div class="input-group-append">
                                                        <button type="button" class="btn btn-dark" id="btn_vpass" onclick="vpass()"><i class="uil uil-eye"></i></button>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- <div class="mb-3">
                                                <label class="form-label">Referral Code</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">
                                                        <i class="icon-dual" data-feather="code"></i>
                                                    </span>
                                                    <input type="text" class="form-control" id="sponsor" name="sponsor" required 
                                                    <?//= (isset($sponsor)) ? 'readonly' : 'disabled';?> 
                                                    placeholder="Do you have a referral code?" maxlength="16" minlength="16" 
                                                    value="<?//= (isset($sponsor)) ? $sponsor : '';?>" 
                                                    onkeypress="return isNumberKey(event)"> 
                                                </div>
                                            </div> -->
                                            <input type="hidden" id="sponsor" name="sponsor" required value="<?= (isset($sponsor)) ? $sponsor : '';?>" >

                                            <div class="mb-3">
                                                <div class="form-check">
                                                    <input type="checkbox" class="form-check-input" id="checkbox-whatsapp" checked required>
                                                    <label class="form-check-label" for="checkbox-whatsapp">
                                                        I allow to be contacted on WhatsApp for Promotions and Transactional messages.
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <div class="form-check">
                                                    <input type="checkbox" class="form-check-input" id="checkbox-signup" checked required>
                                                    <label class="form-check-label" for="checkbox-signup">
                                                        I accept <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#myTermsModal">Terms and Conditions</a>
                                                    </label>
                                                </div>
                                            </div>

                                            <?php if(!isset($ref_error)){ ?>
                                            <div class="mb-3 text-center d-grid">
                                                <button class="btn btn-primary" type="submit">Sign Up</button>
                                            </div>
                                            <?php } ?>
                                        </form>
                                        
                                    </div>
                                    <div class="col-lg-6 d-none d-lg-inline-block">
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
                                <p class="text-muted">Already have account? <a href="/login" class="text-primary fw-bold ms-1">Login</a></p>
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
        
        <div class="modal fade" id="myTermsModal" tabindex="-1" aria-labelledby="myTermsModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="myTermsModalLabel">GSIPL Terms & Conditions</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <h3>Dummy Terms & Conditions</h3>
                        <p>Lorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos himenaeos.</p>

                        <p>Lorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos himenaeos.</p>

                        <p>Lorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos himenaeos.</p>

                        <p>Lorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos himenaeos.</p>

                        <p>Lorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos himenaeos.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Vendor js -->
        <script src="<?= base_url('assets/js/vendor.min.js') ?>"></script>

        <!-- App js -->
        <script src="<?= base_url('assets/js/app.js?v=20261026') ?>"></script>
        <script>
            function isNumberKey(evt) {
                var charCode = (evt.which) ? evt.which : evt.keyCode;
                if (charCode > 31 && (charCode < 48 || charCode > 57)) {
                    return false; // Prevent non-numeric characters
                }
                return true; // Allow numeric characters
            }

            function pass(){
                if(document.getElementById('password').type === 'text'){
                    document.getElementById('password').type = 'password';
                    document.getElementById('btn_pass').innerHTML = '<i class="uil uil-eye"></i>';
                }else{
                    document.getElementById('password').type = 'text';
                    document.getElementById('btn_pass').innerHTML = '<i class="uil uil-eye-slash"></i>';
                }
            }
            function vpass(){
                if(document.getElementById('confirm_password').type === 'text'){
                    document.getElementById('confirm_password').type = 'password';
                    document.getElementById('btn_vpass').innerHTML = '<i class="uil uil-eye"></i>';
                }else{
                    document.getElementById('confirm_password').type = 'text';
                    document.getElementById('btn_vpass').innerHTML = '<i class="uil uil-eye-slash"></i>';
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
        <script>
            // Ping the server every 5 minutes (300,000 milliseconds)
            setInterval(function() {
                fetch('/keep-alive');
            }, 300000);
        </script>
        
    </body>

</html>
