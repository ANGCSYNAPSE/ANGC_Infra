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
                                    <h4 class="page-title">View User Profile</h4>
                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">GSIPL</a></li>
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                                            <li class="breadcrumb-item active">User Profile</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>     
                        <!-- end page title --> 
                        
                        <div class="row">
                            <div class="col-lg-3">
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
                                            $ut = '<button class="btn btn-soft-secondary mt-2" style="font-weight:bold;"></button>';
                                            $r = (isset($rankname)? $rankname : '');
                                            $rank = '<button class="btn btn-soft-secondary mt-2" style="font-weight:bold;">Rank : '.$r.'</button>'; 
                                            // $bi = '<span class="badge bg-warning" style="font-size:20px;">'.$rankname.'</span>';
                                            $bi = '<button class="btn btn-soft-warning mt-2" style="font-weight:bold;">'.$user['broker_investor'].'</button>';
                                            $reason = null;
                                                if (esc($user['verified']) == "0"){
                                                    $ut = '<button class="btn btn-soft-secondary mt-2" style="font-weight:bold;">New User - Pending Profile Completion</button>';
                                                } else if (esc($user['verified']) == "1"){
                                                    $ut = '<button class="btn btn-soft-info mt-2" style="font-weight:bold;">UnVerified User</button>';
                                                }else if (esc($user['verified']) == "2"){
                                                    $ut = '<button class="btn btn-soft-success mt-2" style="font-weight:bold;">Verified UnPaid</button>';
                                                }else if (esc($user['verified']) == "3"){
                                                    $ut = '<button class="btn btn-soft-success mt-2" style="font-weight:bold;">Verified Paid</button>';
                                                }else if (esc($user['verified']) == "5"){
                                                    $ut = '<button class="btn btn-soft-danger mt-2" style="font-weight:bold;">Rejected User</button>';
                                                    $reason = esc($user['rejection_reason']);
                                                }else if (esc($user['verified']) == "6"){
                                                    $ut = '<button class="btn btn-soft-warning mt-2" style="font-weight:bold;">Pending KYC User</button>';
                                                }else if (esc($user['verified']) == "7"){
                                                    $ut = '<button class="btn btn-soft-info mt-2" style="font-weight:bold;">Company User</button>';
                                                }
                                                echo $bi.' '.$ut.' '.$rank;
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
                                                        <?php if (isset($reason)) { ?>
                                                            <tr>
                                                                <th>Rejection Reason</th>
                                                                <td><b style="font-size:16px; color:crimson;"><?= $reason ?></b></td>
                                                            </tr>
                                                        <?php } ?>
                                                        
                                                        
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
                                                <!-- <img src="<?= substr(strtolower($user['aadharfimage']??''), 0, 4) == "http" ? $user['aadharfimage']??'' : base_url($user['aadharfimage']??'')?>" class="adpan"> -->
                                                <img 
                                                    id="thumbnail"
                                                    src="<?= substr(strtolower($user['aadharfimage']??''), 0, 4) == "http" ? $user['aadharfimage']??'' : base_url($user['aadharfimage']??'')?>" 
                                                    data-full-src="<?= substr(strtolower($user['aadharfimage']??''), 0, 4) == "http" ? $user['aadharfimage']??'' : base_url($user['aadharfimage']??'')?>"
                                                    alt="Placeholder Image" 
                                                    class="img-fluid adpan thumbnail-image"
                                                    onerror="this.src='https://placehold.co/600x400/94a3b8/0f172a?text=Image+Not+Found'; this.onerror=null;"
                                                />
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
                                                <!-- <img src="<?= substr(strtolower($user['aadharbimage']??''), 0, 4) == "http" ? $user['aadharbimage']??'' : base_url($user['aadharbimage']??'')?>" class="adpan"> -->
                                                <img 
                                                    id="thumbnail"
                                                    src="<?= substr(strtolower($user['aadharbimage']??''), 0, 4) == "http" ? $user['aadharbimage']??'' : base_url($user['aadharbimage']??'')?>" 
                                                    data-full-src="<?= substr(strtolower($user['aadharbimage']??''), 0, 4) == "http" ? $user['aadharbimage']??'' : base_url($user['aadharbimage']??'')?>"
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
                                                <!-- <img src="<?= substr(strtolower($user['panimage']??''), 0, 4) == "http" ? $user['panimage']??'' : base_url($user['panimage']??'')?>" class="adpan"> -->
                                                <img 
                                                    id="thumbnail"
                                                    src="<?= substr(strtolower($user['panimage']??''), 0, 4) == "http" ? $user['panimage']??'' : base_url($user['panimage']??'')?>" 
                                                    data-full-src="<?= substr(strtolower($user['panimage']??''), 0, 4) == "http" ? $user['panimage']??'' : base_url($user['panimage']??'')?>"
                                                    alt="Placeholder Image" 
                                                    class="img-fluid adpan thumbnail-image"
                                                    onerror="this.src='https://placehold.co/600x400/94a3b8/0f172a?text=Image+Not+Found'; this.onerror=null;"
                                                />
                                            </div>
                                            <div class="col-lg-12 text-center mt-3" >
                                                <span>PAN Card No : <b><?= $user['pancard']??''?></b></span>
                                            </div>
                                            
                                        </div>
                                    </div>
                                </div>

                                
    
                            </div>
    
                            <div class="col-lg-9">
                                
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">View User Details</h4>
                                    </div>
                                    <div class="card-body">
                                        <?php if (session()->has('errors')) : ?>
                                            <div class="alert alert-danger">
                                                <?= \Config\Services::validation()->listErrors() ?>
                                            </div>
                                        <?php endif ?>
                                        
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
                                                            <input disabled readonly type="text" id="first_name" name="first_name" class="form-control" placeholder="First Name" value="<?= (isset($user)) ? $user['first_name'] : set_value('first_name');?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-group mb-3">
                                                            <label class="text-dark">Last Name</label>
                                                            <input disabled readonly type="text" id="last_name" name="last_name" class="form-control" placeholder="Last Name" value="<?= (isset($user)) ? $user['last_name'] : set_value('last_name');?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-group mb-3">
                                                            <label class="text-dark">Date of Birth</label>
                                                            <input disabled  type="date" class="form-control" placeholder="Date of Birth" id="date_birth" name="date_birth" value="<?= (isset($user)) ? $user['date_birth'] : set_value('date_birth');?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group mb-3">
                                                            <label class="text-dark">Email</label>
                                                            <input disabled readonly type="text" id="email" name="email" class="form-control" placeholder="Email" value="<?= (isset($user)) ? $user['email'] : set_value('email');?>" >
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-group mb-3">
                                                            <label for="mobile" class="text-dark">Mobile Number</label>
                                                            <input disabled readonly type="tel" id="mobile" name="mobile" class="form-control" value="<?= (isset($user)) ? $user['mobile'] : set_value('mobile');?>" onkeypress="return isNumberKey(event)">
                                                            
                                                        </div>
                                                    </div>
                                                    
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-lg-12 mb-3">
                                                        <label class="text-primary">Broker OR Investor</label>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-group mb-3">
                                                            <label for="broker_investor" class="form-label">Investor OR Broker Mode</label>
                                                            <select disabled class="form-select" id="broker_investor" name="broker_investor" readonly>
                                                                <option value="NA" <?= (isset($user)&& $user['broker_investor'] == 'NA') ?'selected' : '';?>>No Mode Selected Yet</option>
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
                                                            <input disabled type="text" id="aadhar" name="aadhar" class="form-control" placeholder="Type Your Aadhar Number" value="<?= (isset($user)) ? $user['aadhar'] : set_value('aadhar');?>" onkeypress="return isNumberKey(event)" maxlength="12">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-group mb-3">
                                                            <label for="pancard" class="text-dark">Pan Card Number</label>
                                                            <input disabled type="text" id="pancard" name="pancard" class="form-control" placeholder="Type Your Pan Card Number" value="<?= (isset($user)) ? $user['pancard'] : set_value('pancard');?>" maxlength="10">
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
                                                            <input disabled readonly type="text" id="address" name="address" class="form-control" placeholder="Your Address" value="<?= (isset($user)) ? $user['address'] : set_value('address');?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-group mb-3">
                                                            <label for="city" class="text-dark">City</label>
                                                            <input disabled readonly type="text" id="city" name="city" class="form-control" placeholder="Your City" value="<?= (isset($user)) ? $user['city'] : set_value('city');?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-group mb-3">
                                                            <label for="state" class="text-dark">State</label>
                                                            <input disabled readonly type="text" id="state" name="state" class="form-control" placeholder="Your State" value="<?= (isset($user)) ? $user['state'] : set_value('state');?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-group mb-3">
                                                            <label for="Pincode" class="text-dark">Pin Code</label>
                                                            <input disabled readonly type="text" id="pincode" name="pincode" class="form-control" placeholder="Your Pin Code" value="<?= (isset($user)) ? $user['pincode'] : set_value('pincode');?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-group mb-3">
                                                            <label for="country" class="text-dark">Country</label>
                                                            <input disabled readonly type="text" id="country" name="country" class="form-control" placeholder="Your Country" value="<?= (isset($user)) ? $user['country'] : set_value('country');?>">
                                                        </div>
                                                    </div>
                                                    
                                                    
                                                </div>
                                            </div>
                                        </form>
                                        
                                    </div>
                                    <?php
                                    $arr = [5,7,8,9]; $uv = $user['verified'];
                                    if ((esc(session('role_name')) == 'Admin') && ($user['verified'] >= 2) && (!in_array($uv, $arr))){
                                        $url = site_url('profile/markcompany');
                                        $vurl = site_url('profile/markverifier');
                                        $aurl = site_url('profile/markaccounts');
                                        $bklurl = site_url('profile/bkluser');
                                        $updurl = site_url('users/updusrrank');
                                        $rankoptions = '';//'<option value="0">Select Rank </option>';
                                        foreach ($allranks as $rk){
                                            $rankoptions .= '<option value="'.$rk->rank_id.'">'.$rk->rank_name.' - '.$rk->rank_value.'%</option>';
                                        }
                                        echo '<div class="card-body">
                                                <div class="row">
                                                    <div class="col-lg-2">
                                                        <form class="form" name="markcompany_form" action="'.$url.'" method="post" onsubmit="return confirm(\'Are You Sure To Assign Company Role to The User?\');">';?>
                                                            <?= csrf_field() ?>
                                                            <?php 
                                                            echo '<input type="hidden" name="selectedId" value="'.$user['id'].'">
                                                            <div class="form-actions">
                                                                <button class="btn btn-warning" type="submit">Make Company User</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#updUserModel" id="shareBtn" data-bs-placement="top" title="Click Me!">
                                                            <b>Upgrade User Rank</b>
                                                        </button>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <form class="form" name="markaccounts_form" action="'.$aurl.'" method="post" onsubmit="return confirm(\'Are You Sure To Assign Accounts Role to The User?\');">';?>
                                                            <?= csrf_field() ?>
                                                            <?php 
                                                            echo '<input type="hidden" name="accId" value="'.$user['id'].'">
                                                            <div class="form-actions">
                                                                <button class="btn btn-primary" type="submit">Make Accounts User</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <form class="form" name="markverifier_form" action="'.$vurl.'" method="post" onsubmit="return confirm(\'Are You Sure To Assign User Verifier Role to The User?\');">';?>
                                                            <?= csrf_field() ?>
                                                            <?php 
                                                            echo '<input type="hidden" name="veriId" value="'.$user['id'].'"> 
                                                            <div class="form-actions">
                                                                <button class="btn btn-secondary" type="submit">Make User Verifier</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <form class="form" name="blacklist_form" action="'.$bklurl.'" method="post" onsubmit="return confirm(\'Are You Sure To Blacklist The User?\');">';?>
                                                            <?= csrf_field() ?>
                                                            <?php 
                                                            echo '<input type="hidden" name="bklistId" value="'.$user['id'].'">
                                                            <div class="form-actions">
                                                                <button class="btn btn-danger" type="submit">Blacklist User</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                    
                                                </div>  
                                            </div>
                                            <!-- Share Referral Code Modal -->
                                                <div class="modal share fade" id="updUserModel" tabindex="-1" aria-labelledby="updUserModelLabel" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="updUserModelLabel">Upgrade User Rank</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body mx-3">
                                                                
                                                                <div class="d-flex px-3">                
                                                                    <form class="form" name="updusr_form" action="'.$updurl.'" method="post" onsubmit="return confirm(\'Are You Sure To Upgrade The User Rank?\');">
                                                                        '.csrf_field().'
                                                                        <div class="mb-3 mt-3 mt-sm-2">
                                                                            <span class="mb-2"> Current Rank : '.$rank.'</span><br><br>
                                                                            <input type="hidden" name="updId" value="'.$user['id'].'">
                                                                            <label class="form-label mt-2">Select Rank to Upgrade</label>
                                                                            <select data-plugin="customselect" class="form-select" id="updrank" name="updrank">
                                                                                '.$rankoptions.'
                                                                            </select>
                                                                        </div>
                                                                        
                                                                        <div class="">
                                                                            <div class="form-actions px-3 mb-3">
                                                                                <button class="btn btn-danger" type="submit">Upgrade User Rank</button>
                                                                            </div>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                                
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>';
                                    }?>
                                    
                                    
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
        <script src="<?= base_url('assets/js/vendor.min.js')?>"></script>

        <!-- App js -->
        <script src="<?= base_url('assets/js/app.js?v=20261026')?>"></script>
        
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