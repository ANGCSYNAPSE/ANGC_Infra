<?= view('layouts/header'); ?>

    <!-- plugins -->
    <link href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css')?>" rel="stylesheet" type="text/css" />

    <!-- Icons CSS -->
    <link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />

    <!-- App CSS -->
    <link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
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
    <style>
        .hover-scale {
            transition: transform 0.3s ease;
        }
        .hover-scale:hover {
            transform: scale(1.05);
        }
        .modal-body {
            display: flex;
            width: 100%;
            justify-content: center;
            align-items: center;
            padding: 0;
        }
        .modal-body img {
            max-width: 100%;
            max-height: 80vh; /* Limits the image height to prevent overflow */
            object-fit: contain;
        }
    </style>

    <!-- Config js -->
    <script src="<?= base_url('assets/js/config.js?v=20261026')?>"></script>
</head>

<body>

    <!-- Begin page -->
    <div id="wrapper">

        <?= view('layouts/topbar'); ?>

        <!-- ========== Left Sidebar Start ========== -->
        <div class="left-side-menu">

            <div class="h-100" data-simplebar>

                
                <!--- Sidemenu -->
                <?= view('layouts/sidemenu'); ?>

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
                                            <!-- <img src="<?= substr(strtolower($user['picture']??''), 0, 4) == "http" ? $user['picture']??'' : base_url($user['picture']??'')?>" alt="" class="avatar-lg rounded-circle" /> -->
                                            <img 
                                                    id="thumbnail"
                                                    src="<?= substr(strtolower($user['picture']??''), 0, 4) == "http" ? $user['picture']??'' : base_url($user['picture']??'')?>" 
                                                    data-full-src="<?= substr(strtolower($user['picture']??''), 0, 4) == "http" ? $user['picture']??'' : base_url($user['picture']??'')?>"
                                                    alt="Avatar Image" 
                                                    class="img-fluid thumbnail-image avatar-lg rounded-circle"
                                                    onerror="this.src='https://placehold.co/600x400/94a3b8/0f172a?text=Image+Not+Found'; this.onerror=null;"
                                                />
                                            <h4 class="mt-2 mb-3"><?= esc($user['first_name'].' '.$user['last_name']) ?></h4>
                                            
                                        </div>
                                        <div class="text-center mt-2">
                                            <?php
                                            $ut = '<button class="btn btn-soft-secondary" style="font-weight:bold;"><?= $ut ?></button>';
                                                if (esc($user['verified']) == "0"){
                                                    $ut = '<button class="btn btn-soft-secondary mt-2" style="font-weight:bold;">New User - Pending Profile Completion</button>';
                                                }else if (esc($user['verified']) == "1"){
                                                    $ut = '<button class="btn btn-soft-info mt-2" style="font-weight:bold;">UnVerified User</button>';
                                                }else if (esc($user['verified']) == "2"){
                                                    $ut = '<button class="btn btn-soft-success mt-2" style="font-weight:bold;">Verified UnPaid</button>';
                                                }else if (esc($user['verified']) == "3"){
                                                    $ut = '<button class="btn btn-soft-success mt-2" style="font-weight:bold;">Verified Paid</button>';
                                                }else if (esc($user['verified']) == "5"){
                                                    $ut = '<button class="btn btn-soft-danger mt-2" style="font-weight:bold;">Rejected User</button>';
                                                }else if (esc($user['verified']) == "6"){
                                                    $ut = '<button class="btn btn-soft-warning mt-2" style="font-weight:bold;">Pending KYC User</button>';
                                                }else if (esc($user['verified']) == "7"){
                                                    $ut = '<button class="btn btn-soft-dark mt-2" style="font-weight:bold;">Company User</button>';
                                                }
                                                echo $ut;
                                            ?>
                                               
                                        </div>
                                        
                                        <div class="mt-3 pt-2 border-top">
                                            <div class="table-responsive">
                                                <table class="table table-borderless mb-0 text-muted">
                                                    <tbody>
                                                        <tr>
                                                            <?php
                                                                $chunkedString = '';
                                                                if (isset($user['verified']) && ($user['verified'] == '3' || $user['verified'] == '7')){
                                                                    
                                                                    if(isset($user['ref_code'])){
                                                                        $refc = $user['ref_code'];
                                                                    }
                                                                    $chunkedString = chunk_split($refc, 4, ' ');
                                                                }
                                                             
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
                                                <!-- <img src="<?= substr(strtolower($user['aadharfimage']??''), 0, 4) == "http" ? $user['aadharfimage']??'' : secure_doc_url($user['aadharfimage'] ?? null, (int) $user['id'], 'aadhar-front')?>" class="adpan"> -->
                                                <img 
                                                    id="thumbnail"
                                                    src="<?= substr(strtolower($user['aadharfimage']??''), 0, 4) == "http" ? $user['aadharfimage']??'' : secure_doc_url($user['aadharfimage'] ?? null, (int) $user['id'], 'aadhar-front')?>" 
                                                    data-full-src="<?= substr(strtolower($user['aadharfimage']??''), 0, 4) == "http" ? $user['aadharfimage']??'' : secure_doc_url($user['aadharfimage'] ?? null, (int) $user['id'], 'aadhar-front')?>"
                                                    alt="Placeholder Image" 
                                                    class="img-fluid adpan thumbnail-image"
                                                    onerror="this.src='https://placehold.co/600x400/94a3b8/0f172a?text=Image+Not+Found'; this.onerror=null;"
                                                />
                                            </div>
                                            <div class="col-lg-12 text-center mt-3" >
                                                <span>Aadhar No : <b><?= esc($user['aadhar'] ?? '') ?></b></span>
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
                                                <!-- <img src="<?= substr(strtolower($user['aadharbimage']??''), 0, 4) == "http" ? $user['aadharbimage']??'' : secure_doc_url($user['aadharbimage'] ?? null, (int) $user['id'], 'aadhar-back')?>" class="adpan"> -->
                                                <img 
                                                    id="thumbnail"
                                                    src="<?= substr(strtolower($user['aadharbimage']??''), 0, 4) == "http" ? $user['aadharbimage']??'' : secure_doc_url($user['aadharbimage'] ?? null, (int) $user['id'], 'aadhar-back')?>" 
                                                    data-full-src="<?= substr(strtolower($user['aadharbimage']??''), 0, 4) == "http" ? $user['aadharbimage']??'' : secure_doc_url($user['aadharbimage'] ?? null, (int) $user['id'], 'aadhar-back')?>"
                                                    alt="Placeholder Image" 
                                                    class="img-fluid adpan thumbnail-image"
                                                    onerror="this.src='https://placehold.co/600x400/94a3b8/0f172a?text=Image+Not+Found'; this.onerror=null;"
                                                />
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
                                                <!-- <img src="<?= substr(strtolower($user['panimage']??''), 0, 4) == "http" ? $user['panimage']??'' : secure_doc_url($user['panimage'] ?? null, (int) $user['id'], 'pan')?>" class="adpan"> -->
                                                <img 
                                                    id="thumbnail"
                                                    src="<?= substr(strtolower($user['panimage']??''), 0, 4) == "http" ? $user['panimage']??'' : secure_doc_url($user['panimage'] ?? null, (int) $user['id'], 'pan')?>" 
                                                    data-full-src="<?= substr(strtolower($user['panimage']??''), 0, 4) == "http" ? $user['panimage']??'' : secure_doc_url($user['panimage'] ?? null, (int) $user['id'], 'pan')?>"
                                                    alt="Placeholder Image" 
                                                    class="img-fluid adpan thumbnail-image"
                                                    onerror="this.src='https://placehold.co/600x400/94a3b8/0f172a?text=Image+Not+Found'; this.onerror=null;"
                                                />
                                            </div>
                                            <div class="col-lg-12 text-center mt-3" >
                                                <span>PAN Card No : <b><?= esc($user['pancard'] ?? '') ?></b></span>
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
                                        <?php if (session()->getFlashdata('error')): ?>
                                            <div class="alert alert-danger">
                                                <?= session()->getFlashdata('error') ?>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <!-- <form class="form" action="<?=base_url("profile/userVerified")?>" method="post">   -->
                                        <form>
                                            <?= csrf_field() ?>
                                            <div class="form-body">
                                                
                                                <div class="row">
                                                    <div class="col-lg-12 mb-3">
                                                        <label class="text-primary">User's Personal Details</label>
                                                        <small class="text-danger"> (As per AADHAR Card)</small>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-group mb-3">
                                                            <label class="text-dark">First Name</label>
                                                            <input disabled readonly type="text" id="first_name" name="first_name" class="form-control" placeholder="First Name" value="<?= (isset($user)) ? esc($user['first_name']) : set_value('first_name');?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-group mb-3">
                                                            <label class="text-dark">Last Name</label>
                                                            <input disabled readonly type="text" id="last_name" name="last_name" class="form-control" placeholder="Last Name" value="<?= (isset($user)) ? esc($user['last_name']) : set_value('last_name');?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-group mb-3">
                                                            <label class="text-dark">Date of Birth</label>
                                                            <input disabled  type="date" class="form-control" placeholder="Date of Birth" id="date_birth" name="date_birth" value="<?= (isset($user)) ? esc($user['date_birth']) : set_value('date_birth');?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group mb-3">
                                                            <label class="text-dark">Email</label>
                                                            <input disabled readonly type="text" id="email" name="email" class="form-control" placeholder="Email" value="<?= (isset($user)) ? esc($user['email']) : set_value('email');?>" >
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-group mb-3">
                                                            <label for="mobile" class="text-dark">Mobile Number</label>
                                                            <input disabled readonly type="tel" id="mobile" name="mobile" class="form-control" value="<?= (isset($user)) ? esc($user['mobile']) : set_value('mobile');?>" onkeypress="return isNumberKey(event)">
                                                            
                                                        </div>
                                                    </div>
                                                    
                                                </div>
                                                
                                                <div class="row">
                                                    <!-- <div class="col-lg-12 mb-3">
                                                        <label class="text-primary">Broker OR Investor</label>
                                                    </div> -->
                                                    <div class="col-lg-4">
                                                        <div class="form-group mb-3">
                                                            <label for="broker_investor" class="form-label">Investor OR Broker Mode</label>
                                                            <select class="form-select" id="broker_investor" name="broker_investor" disabled>
                                                                <option value="NA" <?= (isset($user)&& $user['broker_investor'] == 'NA') ?'selected' : '';?>>Select Investor OR Broker Mode</option>
                                                                <option value="Investor" <?= (isset($user)&& $user['broker_investor'] == 'Investor') ?'selected' : '';?>>Investor</option>
                                                                <option value="Broker" <?= (isset($user)&& $user['broker_investor'] == 'Broker') ?'selected' : '';?>>Broker</option>
                                                                
                                                            </select>
                                                        </div>
                                                    </div>
                                                    
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-lg-12 mb-3">
                                                        <label class="text-primary">User's KYC Details</label>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-group mb-3">
                                                            <label for="aadhar" class="text-dark">Aadhar Number</label>
                                                            <input disabled type="text" id="aadhar" name="aadhar" class="form-control" placeholder="Type Your Aadhar Number" value="<?= (isset($user)) ? esc($user['aadhar']) : set_value('aadhar');?>" onkeypress="return isNumberKey(event)" maxlength="12">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-group mb-3">
                                                            <label for="pancard" class="text-dark">Pan Card Number</label>
                                                            <input disabled type="text" id="pancard" name="pancard" class="form-control" placeholder="Type Your Pan Card Number" value="<?= (isset($user)) ? esc($user['pancard']) : set_value('pancard');?>" maxlength="10">
                                                        </div>
                                                    </div>
                                                    
                                                    
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-lg-12 mb-3">
                                                        <label class="text-primary">User's Address Details</label>
                                                        <small class="text-danger"> (As per AADHAR Card)</small>
                                                    </div>
                                                    <div class="col-lg-8">
                                                        <div class="form-group mb-3">
                                                            <label class="text-dark">Address</label>
                                                            <input disabled readonly type="text" id="address" name="address" class="form-control" placeholder="Your Address" value="<?= (isset($user)) ? esc($user['address']) : set_value('address');?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-group mb-3">
                                                            <label for="city" class="text-dark">City</label>
                                                            <input disabled readonly type="text" id="city" name="city" class="form-control" placeholder="Your City" value="<?= (isset($user)) ? esc($user['city']) : set_value('city');?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-group mb-3">
                                                            <label for="state" class="text-dark">State</label>
                                                            <input disabled readonly type="text" id="state" name="state" class="form-control" placeholder="Your State" value="<?= (isset($user)) ? esc($user['state']) : set_value('state');?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-group mb-3">
                                                            <label for="Pincode" class="text-dark">Pin Code</label>
                                                            <input disabled readonly type="text" id="pincode" name="pincode" class="form-control" placeholder="Your Pin Code" value="<?= (isset($user)) ? esc($user['pincode']) : set_value('pincode');?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-group mb-3">
                                                            <label for="country" class="text-dark">Country</label>
                                                            <input disabled readonly type="text" id="country" name="country" class="form-control" placeholder="Your Country" value="<?= (isset($user)) ? esc($user['country']) : set_value('country');?>">
                                                        </div>
                                                    </div>
                                                    
                                                    
                                                </div>
                                            </div>
                                        </form>
                                        <!-- <form class="form" name="markverified_form" action="<?=base_url("profile/userVerified")?>" method="post">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="selectedId" value="<?= (isset($user)) ? esc($user['id']) : set_value('id');?>">
                                            <div class="form-actions">
                                                
                                                <button class="btn btn-primary" type="submit" formaction="<?=base_url("profile/userVerified")?>">Mark as Verified User</button>
                                                <button class="btn btn-danger mx-3" type="submit" formaction="<?=base_url("profile/userRejected")?>">Reject User</button>
                                            </div>
                                        </form> -->
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <form class="form" name="markverified_form" action="<?=base_url("profile/userVerified")?>" method="post">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="selectedId" value="<?= (isset($user)) ? esc($user['id']) : set_value('id');?>">
                                                    <div class="form-actions">
                                                        
                                                        <button class="btn btn-primary" type="submit">Mark Authorised For Payment</button>
                                                    </div>
                                                </form>

                                            </div>
                                            <div class="col-lg-3">
                                                <?php if ($user['verified'] != 5 && $user['verified'] != 2): ?>
                                                    <button type="button" class="btn btn-danger reject-btn" data-bs-toggle="modal" data-bs-target="#rejectionModal" data-user-id="<?= esc($user['id']) ?>">Reject User</button>
                                                <?php endif; ?>
                                                <!-- <button type="button" class="btn btn-danger reject-btn" data-bs-toggle="modal" data-bs-target="#rejectionModal" data-user-id="<?= esc($user['id']) ?>">Reject User</button> -->
                                            </div>
                                           
                                        </div>  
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
            <!-- NEW: Rejection Modal -->
            <div class="modal fade" id="rejectionModal" tabindex="-1" aria-labelledby="rejectionModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form id="rejection-form" action="<?= base_url('users/rejectuser') ?>" method="post">
                            <?= csrf_field() ?>
                            <div class="modal-header">
                                <h5 class="modal-title" id="rejectionModalLabel">Reject User</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body" style="display: block; width: 90%; justify-content: flex-start; align-items: center; padding: 15px; flex-direction: row;">
                                <input type="hidden" name="user_id" id="modal-user-id">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group mb-3">
                                            <label class="text-dark">Reason for Rejection</label>
                                            <textarea required  class="form-control" id="rejection_reason" name="rejection_reason" placeholder="Type The Reason For Rejection"  rows="3" ></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <div class="form-actions">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-danger">Submit Rejection</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

    </div>
    <!-- END wrapper -->

        

        <!-- Vendor js -->
        <script src="<?= base_url('assets/js/vendor.min.js')?>"></script>

        <!-- App js -->
        <script src="<?= base_url('assets/js/app.js?v=20261026')?>"></script>

        <script>
            $(document).ready( function () {
                // $('#userTable').DataTable({
                //     responsive: true
                // });

                // Handle the click event for the reject button using Bootstrap's modal events
                const rejectionModal = document.getElementById('rejectionModal');
                rejectionModal.addEventListener('show.bs.modal', function (event) {
                    // Button that triggered the modal
                    const button = event.relatedTarget;
                    // Extract info from data-bs-* attributes
                    const userId = button.getAttribute('data-user-id');
                    // Get the modal's hidden input field
                    const modalUserIdInput = document.getElementById('modal-user-id');

                    // Check if the user ID exists before setting it
                    if (userId) {
                        modalUserIdInput.value = userId;
                    } else {
                        console.error('User ID not found on the reject button.');
                    }
                });
            });
        </script>
        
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
        
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                // Select all images with the class 'thumbnail-image'
                const thumbnails = document.querySelectorAll('.thumbnail-image');
                
                let hoverTimeout;

                // Iterate over each thumbnail image and add event listeners
                thumbnails.forEach(thumbnail => {
                    // Function to create and show the modal
                    const showEnlargedImage = () => {
                        const fullImageUrl = thumbnail.getAttribute('data-full-src');

                        // Create a new modal element
                        const modalDiv = document.createElement('div');
                        modalDiv.className = 'modal fade';
                        modalDiv.id = 'enlargedImageModal';
                        modalDiv.setAttribute('tabindex', '-1');
                        modalDiv.setAttribute('aria-labelledby', 'enlargedImageModalLabel');
                        modalDiv.setAttribute('aria-hidden', 'true');

                        // The HTML structure with the final, high-contrast close button
                        modalDiv.innerHTML = `
                            <div class="modal-dialog modal-xl modal-dialog-centered">
                                <div class="modal-content bg-transparent border-0">
                                    <div class="modal-body p-0 d-flex justify-content-center">
                                        <!-- The wrapper for the image and the button -->
                                        <div class="position-relative">
                                            <img src="${fullImageUrl}" class="img-fluid rounded-3" alt="Enlarged Image" onerror="this.src='https://placehold.co/1200x800/94a3b8/0f172a?text=Image+Not+Found'; this.onerror=null;">
                                            <!-- The close button now has a white background, a black border, and a dark icon. -->
                                            <button type="button" class="btn-close position-absolute top-0 end-0 m-3 bg-white rounded-circle p-3 shadow-lg border border-2 border-black" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;

                        // Append the modal to the body
                        document.body.appendChild(modalDiv);

                        // Create and show the Bootstrap modal instance
                        const modal = new bootstrap.Modal(modalDiv);
                        modal.show();

                        // Add an event listener to remove the modal from the DOM when it's hidden
                        modalDiv.addEventListener('hidden.bs.modal', () => {
                            modalDiv.remove();
                        });
                    };

                    // Listen for mouseenter event with a short delay
                    thumbnail.addEventListener('mouseenter', () => {
                        // Clear any existing timeout to prevent multiple modals
                        if (hoverTimeout) {
                            clearTimeout(hoverTimeout);
                        }
                        // Show the modal after a short delay
                        hoverTimeout = setTimeout(showEnlargedImage, 300);
                    });

                    // Listen for mouseleave event to clear the timeout
                    thumbnail.addEventListener('mouseleave', () => {
                        if (hoverTimeout) {
                            clearTimeout(hoverTimeout);
                        }
                    });
                });
            });
        </script>
        <script>
            // function submitTheForm() {
            //     const formElement = document.getElementById("markrejected_form");

            //     formElement.submit(); // Submits the form
            // }

            function confirmSubmission() {
                var confirmation = confirm("Are you sure you want to REJECT this user?");

                // If the user confirms (clicks "OK"), allow the form to submit.
                // If the user cancels (clicks "Cancel"), prevent the form from submitting.
                return confirmation;
            }
        </script>
        
        
</body>

</html>