
<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="utf-8" />
    <title>Dashboard | Nivara Grand</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured System To Generate Earnings" name="description" />
    <meta content="Coderthemes" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <?= view('layouts/_favicon') ?>

    <!-- plugins -->
    <link href="<?= site_url('assets/libs/flatpickr/flatpickr.min.css')?>" rel="stylesheet" type="text/css" />

    <!-- Icons CSS -->
    <link href="<?= site_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />

    <!-- App CSS -->
    <link href="<?= site_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
    <style>

        /* Reseting */
        

        /* #shareBtn{
            letter-spacing: 2px;
            font-weight: 600;
            box-shadow: none;
            background-color: #eee;
            color: #7d2ae8;
            border: none;
        } */

        .share{
            top: 20%;
        }

        .btn-close{
            box-shadow: none;
            border: none;
            outline: none;
        }

        .modal-body .icons{
            margin: 15px 0px 20px 0px;
        }

        .modal-body .icons a{
            text-decoration: none;
            border: 1px solid transparent;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 20px;
            transition: all 0.3s ease-in-out;
        }

        .modal-body .icons a:nth-child(1){
            color: #1877F2;
            border-color: #B7D4FB;
        }

        .modal-body .icons a:nth-child(1):hover{
            background-color: #1877F2;
            color: #fff;
        }

        .modal-body .icons a:nth-child(2){
            color: #46C1F6;
            border-color: #b6e7fc;
        }

        .modal-body .icons a:nth-child(2):hover{
            background-color: #46C1F6;
            color: #fff;
        }

        .modal-body .icons a:nth-child(3){
            color: #e1306c;
            border-color: #f5bccf;
        }

        .modal-body .icons a:nth-child(3):hover{
            background-color: #e1306c;
            color: #fff;
        }

        .modal-body .icons a:nth-child(4){
            color: #25d366;
            border-color: #bef4d2;
        }

        .modal-body .icons a:nth-child(4):hover{
            background-color: #25d366;
            color: #fff;
        }


        .modal-body .icons a:nth-child(5){
            color: #0088cc;
            border-color: #b3e6ff;
        }

        .modal-body .icons a:nth-child(5):hover{
            background-color: #0088cc;
            color: #fff;
        }

        .modal-body .icons a:hover{
            border-color: transparent;
        }

        .modal-body .icons a span{
            transition: all 0.09s ease-in-out;
        }

        .modal-body .icons a:hover span{
            transform: scaleX(1.1);
        }

        .modal-body .field{
            margin: 15px 0px -5px 0px;
            height: 45px;
            border: 1px solid #dfdfdf;
            border-radius: 5px;
            padding: 0 5px;
        }

        .modal-body .field.active{
            border-color: #7d2ae8;
        }

        .field span{
            width: 50px;
            font-size: 1.1rem;
        }

        .field.active span{
            color: #7d2ae8;
        }

        .field input{
            border: none;
            outline: none;
            font-size: 0.89rem;
            width: 100%;
            height: 100%;
        }

        .field button{
            padding: 5px 16px;
            color: #fff;
            background: #7d2ae8;
            border: 2px solid transparent;
            border-radius: 5px;
            font-weight: 500;
        }

        .btn-circle-md {
            width: 6rem;
            height: 6rem;
            font-size: 2.5rem;
        }

        .input_hidden {
            border: 0;
            clip: rect(0 0 0 0);
            height: 1px;
            margin: -1px;
            overflow: hidden;
            padding: 0;
            position: absolute;
            width: 1px;
        }

        .my-custom-circle-btn {
            width: 120px; /* Adjust as needed */
            height: 120px; /* Adjust as needed */
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0; /* Remove default button padding */
        }
        .adpan{
            /* height: 250px; */
            width: 100%;;
        }

        .error {
            color: red;
            font-size: 0.875rem;
        }
        .success {
            color: green;
            font-size: 0.875rem;
        }

        @media (max-width: 330px) {
            .modal-body .icons a{
                margin-right: 15px;
                width: 35px;
                height: 35px;
            }
        }
    </style>

    <!-- Config js -->
    <script src="<?= site_url('assets/js/config.js?v=20261026')?>"></script>
</head>

<body>

    <!-- Begin page -->
    <div id="wrapper">

        <!-- Topbar Start -->
        <?= view('layouts/topbar'); ?>
        <!-- end Topbar -->

        <!-- ========== Left Sidebar Start ========== -->
        <div class="left-side-menu">

            <div class="h-100" data-simplebar>

                

                <!--- Sidemenu -->
                <div id="sidebar-menu">

                    <ul class="side-menu">
                        
                        
                        <li>
                                <a href="/dashboard">
                                    <span class="badge bg-success float-end"><?= esc(session()->get('role_name')) ?></span>
                                    <i data-feather="home"></i>
                                    <span> Dashboard </span>
                                </a>
                        </li>
                        <?php if (strtolower(esc(session()->get('role_name'))) == 'admin'){ ?>
                        <li>
                            <a href="/projects">
                                <span class="badge bg-success float-end"><?= esc(session()->get('role_name')) ?></span>
                                <i data-feather="briefcase"></i>
                                <span> Projects </span>
                            </a>
                            <a href="#sidebarUsers" data-bs-toggle="collapse">
                                <i data-feather="user-check"></i>
                                <span> Users </span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="sidebarUsers">
                                <ul class="nav-second-level">
                                    <li><a href="/users/list">List All Users</a></li>
                                    <li><a href="/users/verifyuser">Verify Users</a></li>
                                </ul>
                            </div>
                            
                        </li>
                        <?php } ?>
                        <?php if (esc(session()->get('role_name')) == 'User'){ ?>
                            <li>
                                <a href="/userbank">
                                    <i data-feather="file-plus"></i>
                                    <span> Bank Accounts </span>
                                </a>
                            </li>    
                        <?php } ?>

                        
                    </ul>

                </div>
                <!-- End Sidebar -->

                <div class="clearfix"></div>

            </div>
            <!-- Sidebar -left -->

        </div>
        <!-- Left Sidebar End -->
            <!-- ============================================================== -->
            <!-- Start Page Content here -->
            <!-- ============================================================== -->

            <div class="content-page">
                <div class="content">

                    <!-- Start Content-->
                    <div class="container-fluid">
                        
                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box">
                                    <h4 class="page-title">Profile</h4>
                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">ANGC Infra</a></li>
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                                            <li class="breadcrumb-item active">Profile</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>     
                        <!-- end page title --> 
                        
                        <div class="row">
                            <div class="col-xl-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="text-center mt-2">
                                            <img src="<?= esc($user['picture']) ?>" alt="" class="avatar-lg rounded-circle" />
                                            <h4 class="mt-2 mb-3"><?= esc(session()->get('name')) ?></h4>
                                            <!-- <h6 class="text-muted fw-normal mt-2 mb-0">User Experience Specialist</h6>
                                            <h6 class="text-muted fw-normal mt-1 mb-3">San Francisco, CA</h6> -->
                                            <?php
                                                $disable = ''; $require = 'required';
                                                $pp = '100%';
                                                    if (strtolower(esc(session()->get('role_name'))) == 'admin'){
                                                        $disable = "disabled";
                                                        $require = '';
                                                    }else{
                                                        $p = esc(session()->get('profile_upd'));
                                                        if ($p == 0){
                                                            $pp = '50%';
                                                        }
                                                    }
                                                // echo $disable; exit();    
                                                    
                                            ?>
                                            <div class="progress mb-3" style="height: 14px;">
                                                <div class="progress-bar bg-success" role="progressbar" style="width: <?php echo $pp; ?>;" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100">
                                                    <span class="fs-12 fw-bold">Your Profile is 
                                                    <span class="fs-11"><?php echo $pp; ?></span> completed</span>
                                                </div>
                                            </div>
    
                                        </div>
    
                                        
                                        <div class="mt-3 pt-2 border-top">
                                            <!-- <h4 class="mb-2 fs-15">Contact Information</h4> -->
                                            <div class="table-responsive">
                                                <table class="table table-borderless mb-0 text-muted">
                                                    <tbody>
                                                        <tr>
                                                            <?php
                                                             $refc = esc(session()->get('ref'));
                                                             $chunkedString = chunk_split($refc, 4, ' ');
                                                             ?>
                                                            <th scope="row">Referral Code</th>
                                                            <td><b style="font-size:16px; color:crimson;"><?= $chunkedString ?></b></td>
                                                        </tr>
                                                       
                                                        
                                                    </tbody>
                                                </table>
                                                
                                            </div>
                                        </div>
                                        

                                        
                                    </div>
                                </div>
                                <!-- end card -->
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">Upload Aadhar Front</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="text-center mt-2">
                                            <div class="col-lg-12 justify-content-center d-flex" >
                                                <img src="<?= substr(strtolower($user['aadharfimage']??''), 0, 4) == "http" ? $user['aadharfimage']??'' : site_url($user['aadharfimage']??'')?>" class="adpan">
                                            </div>
                                            <div class="col-lg-12 text-center mt-3" >
                                                <span>Aadhar No : <b><?= $user['aadhar']??''?></b></span>
                                            </div>
                                            
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">Upload Aadhar Back</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="text-center mt-2">
                                            <div class="col-lg-12 justify-content-center d-flex" >
                                                <img src="<?= substr(strtolower($user['aadharbimage']??''), 0, 4) == "http" ? $user['aadharbimage']??'' : site_url($user['aadharbimage']??'')?>" class="adpan">
                                            </div>
                                            
                                        </div>
                                    </div>
                                    </div>
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">Upload PAN Card</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="text-center mt-2">
                                            <div class="col-lg-12 justify-content-center d-flex" >
                                                <img src="<?= substr(strtolower($user['panimage']??''), 0, 4) == "http" ? $user['panimage']??'' : site_url($user['panimage']??'')?>" class="adpan">
                                            </div>
                                            <div class="col-lg-12 text-center mt-3" >
                                                <span>PAN Card No : <b><?= $user['pancard']??''?></b></span>
                                            </div>
                                            
                                        </div>
                                    </div>
                                </div>

                               
    
                            </div>
    
                            <div class="col-xl-9">
                                
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">Update Profile</h4>
                                    </div>
                                    <div class="card-body">
                                        <?php if (session()->has('errors')) : ?>
                                            <div class="alert alert-danger">
                                                <?= \Config\Services::validation()->listErrors() ?>
                                            </div>
                                        <?php endif ?>
                                        
                                        <form class="form" action="<?=site_url("profile/update")?>" method="post"> 
                                            <?= csrf_field() ?>
                                            <div class="form-body">
                                                
                                                <div class="row">
                                                    <div class="col-lg-12 mb-3">
                                                        <label class="text-primary">Update Your Personal Details</label>
                                                        <small class="text-danger"> (As per AADHAR Card)</small>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-group mb-3">
                                                            <label class="text-dark">First Name</label>
                                                            <input disable readonly type="text" id="first_name" name="first_name" class="form-control" placeholder="First Name" value="<?= (isset($user)) ? $user['first_name'] : set_value('first_name');?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-group mb-3">
                                                            <label class="text-dark">Last Name</label>
                                                            <input disable readonly type="text" id="last_name" name="last_name" class="form-control" placeholder="Last Name" value="<?= (isset($user)) ? $user['last_name'] : set_value('last_name');?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-group mb-3">
                                                            <label class="text-dark">Date of Birth</label>
                                                            <input disable  type="date" class="form-control" placeholder="Date of Birth" id="date_birth" name="date_birth" value="<?= (isset($user)) ? $user['date_birth'] : set_value('date_birth');?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group mb-3">
                                                            <label class="text-dark">Email</label>
                                                            <input disable readonly type="text" id="email" name="email" class="form-control" placeholder="Email" value="<?= (isset($user)) ? $user['email'] : set_value('email');?>" >
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-group mb-3">
                                                            <label for="mobile" class="text-dark">Mobile Number</label>
                                                            <input disable readonly type="tel" id="mobile" name="mobile" class="form-control" value="<?= (isset($user)) ? $user['mobile'] : set_value('mobile');?>" onkeypress="return isNumberKey(event)">
                                                            
                                                        </div>
                                                    </div>
                                                    
                                                </div>
                                                
                                                <!-- <div class="row">
                                                    <div class="col-lg-12 mb-3">
                                                        <label class="text-primary">Security Details</label>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-group mb-3">
                                                            <label for="password" class="text-dark">New Password</label>
                                                            <input type="password" id="password" name="password" class="form-control" placeholder="New Password">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-group mb-3">
                                                            <label for="confirm_password" class="text-dark">Confirm New Password</label>
                                                            <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Confirm New Password">
                                                        </div>
                                                    </div>
                                                </div> -->

                                                
                                                
                                                <div class="row">
                                                    <div class="col-lg-12 mb-3">
                                                        <label class="text-primary">KYC Details</label>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-group mb-3">
                                                            <label for="aadhar" class="text-dark">Aadhar Number</label>
                                                            <input disable type="text" id="aadhar" name="aadhar" class="form-control" placeholder="Type Your Aadhar Number" value="<?= (isset($user)) ? $user['aadhar'] : set_value('aadhar');?>" onkeypress="return isNumberKey(event)" maxlength="12">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-group mb-3">
                                                            <label for="pancard" class="text-dark">Pan Card Number</label>
                                                            <input disable type="text" id="pancard" name="pancard" class="form-control" placeholder="Type Your Pan Card Number" value="<?= (isset($user)) ? $user['pancard'] : set_value('pancard');?>" maxlength="10">
                                                        </div>
                                                    </div>
                                                    
                                                    
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-lg-12 mb-3">
                                                        <label class="text-primary">Address Details</label>
                                                        <small class="text-danger"> (As per AADHAR Card)</small>
                                                    </div>
                                                    <div class="col-lg-8">
                                                        <div class="form-group mb-3">
                                                            <label class="text-dark">Address</label>
                                                            <input disable type="text" id="address" name="address" class="form-control" placeholder="Your Address" value="<?= (isset($user)) ? $user['address'] : set_value('address');?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-group mb-3">
                                                            <label for="city" class="text-dark">City</label>
                                                            <input disable type="text" id="city" name="city" class="form-control" placeholder="Your City" value="<?= (isset($user)) ? $user['city'] : set_value('city');?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-group mb-3">
                                                            <label for="state" class="text-dark">State</label>
                                                            <input disable type="text" id="state" name="state" class="form-control" placeholder="Your State" value="<?= (isset($user)) ? $user['state'] : set_value('state');?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-group mb-3">
                                                            <label for="Pincode" class="text-dark">Pin Code</label>
                                                            <input disable type="text" id="pincode" name="pincode" class="form-control" placeholder="Your Pin Code" value="<?= (isset($user)) ? $user['pincode'] : set_value('pincode');?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-group mb-3">
                                                            <label for="country" class="text-dark">Country</label>
                                                            <input disable type="text" id="country" name="country" class="form-control" placeholder="Your Country" value="<?= (isset($user)) ? $user['country'] : set_value('country');?>">
                                                        </div>
                                                    </div>
                                                    
                                                    
                                                </div>
                                            </div>
                                            <div class="form-actions">
                                                <button class="btn btn-primary" type="submit">Update Your Profile</button>
                                            </div>
                                        </form>
                                        
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        <!-- end row -->
                        
                    </div> <!-- container -->

                </div> <!-- content -->

                <!-- Footer -->
                <?= view('layouts/footer.php') ?>

            </div>

            <!-- ============================================================== -->
            <!-- End Page content -->
            <!-- ============================================================== -->


    </div>
    <!-- END wrapper -->

        

        <!-- Vendor js -->
        <script src="<?= site_url('assets/js/vendor.min.js')?>"></script>

        <!-- App js -->
        <script src="<?= site_url('assets/js/app.js?v=20261026')?>"></script>
        <script>
            "use strict";
            document.getElementById('pancard').onkeyup = function() {
                this.value = this.value.toUpperCase();
            };
            function isNumberKey(evt) {
                var charCode = (evt.which) ? evt.which : evt.keyCode;
                if (charCode > 31 && (charCode < 48 || charCode > 57)) {
                    return false; // Prevent non-numeric characters
                }
                return true; // Allow numeric characters
            }
        </script>
        <script>
            "use strict";
            document.addEventListener('DOMContentLoaded',function(e){
                let field = document.querySelector('.field');
                let input = document.querySelector('input');
                let copyBtn = document.querySelector('.field button');

                copyBtn.onclick = () =>{
                    input.select();
                    if(document.execCommand("copy")){
                        field.classList.add('active');
                        copyBtn.innerText = 'Copied';
                        setTimeout(()=>{
                            field.classList.remove('active');
                            copyBtn.innerText = 'Copy';
                        },3500)
                    }
                }
            });
        </script>
        
        
</body>

</html>