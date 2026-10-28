<?= view('layouts/header'); ?>

    <!-- plugins -->
    <link href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css')?>" rel="stylesheet" type="text/css" />
    <!-- Plugins css -->
    <link href="<?= base_url('assets/libs/select2/css/select2.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/multiselect/css/multi-select.css') ?>" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

    <link href="<?= base_url('assets/libs/quill/quill.core.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/quill/quill.bubble.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/quill/quill.snow.css') ?>" rel="stylesheet" type="text/css" />

    <!-- Icons CSS -->
    <link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />

    <!-- App CSS -->
    <link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />

    <!-- Config js -->
    <script src="<?= base_url('assets/js/config.js?v=20261026');?>"></script>
    <style>
        .pricing{border:2px solid #f45d3d;background-color:#f2f5ff}.business{font-size:20px;font-weight:500}.plan{color:#aba4a4}.dollar{font-size:26px;color:#6b6b6f}.amount{font-size:30px;font-weight:500}.year{font-size:20px;color:#6b6b6f;margin-top: 19px}.detail{font-size:22px;font-weight:500}.cvv{height: 44px;width: 73px;border: 2px solid #eee}.cvv:focus{box-shadow: none;border: 2px solid #f45d3d}.email-text{height: 55px;border: 2px solid #eee}.email-text:focus{box-shadow: none;border: 2px solid #f45d3d}.payment-button{height: 70px;font-size: 20px}
    </style>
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
                                <h4 class="page-title">Purchase Units</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">ANGC Infra</a></li>
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                                        <li class="breadcrumb-item active">Purchase Units</li>
                                    </ol>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->
                    
                    <?php 
                        $uv = esc(session()->get('verified'));
                        $uarray = [2,3,6,7,8,9];
                    if (in_array($uv, $uarray)) { ?>
                        <div class="row">
                            <div class="col-lg-3">
                                
                                <?php if (session()->getFlashdata('error')): ?>
                                    <div class="alert alert-danger"  role="alert">
                                        <?= session()->getFlashdata('error') ?>
                                    </div>
                                <?php endif; ?>
                                <?php if (session()->getFlashdata('success')): ?>
                                    <div class="alert alert-success"  role="alert">
                                        <?= session()->getFlashdata('success') ?>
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
                                <div class="card <?= ($brokerinvestor == 'Investor')?'d-none': '' ?> <?= ($previousPurchase == 'NO')?'d-none':'' ?>">
                                    <div class="card-header">
                                        <h4 class="card-title">Broker / Investor</h4> 
                                    </div>
                                    <div class="card-body">
                                        <div class="col-md-12">
                                            
                                            <?php if ($brokerinvestor == 'NA') {
                                                    $opt = '<option value="select">Select Broker OR Investor</option> 
                                                    <option value="Investor">Investor</option>
                                                    <option value="Broker">Broker</option>';
                                                    $lbl = 'Do You Want To Be A Broker OR Investor?';
                                                } else if (($brokerinvestor == 'Broker') && ($previousPurchase == 'YES')){
                                                    $opt = '<option value="select">Stay Broker OR Upgrade To Investor</option>
                                                    <option value="Investor">Upgrade To Investor</option>';
                                                    //<option value="Broker" selected>Broker</option>
                                                    $lbl = 'Already A Broker, Upgrade to Investor?';
                                                } else if (($brokerinvestor == 'Broker') && ($previousPurchase == 'NO')){
                                                    $opt = '<option value="Broker" selected>Broker</option>';
                                                    $lbl = 'Make Payment To Complete Your Broker Registration?';
                                                }else {
                                                    $opt = '<option value="Investor" selected>Investor</option>';
                                                    $lbl = 'Already An Investor, Want To Purchase More Units?';
                                                }
                                            ?>
                                            <label class="form-label"><?= $lbl ?></label>
                                            <select data-plugin="customselect" class="form-select" id="brokerinvestor" name="brokerinvestor">
                                                <?= $opt ?>        
                                            </select>
                                            <!-- <button class="btn btn-success mt-3" type="button" onclick="showPropertyForm();">Proceed To Next Step</button> -->
                                        </div>
                                    </div>
                                </div>
                                <div class="card <?= (($brokerinvestor == 'Broker')||($brokerinvestor == 'NA'))?'d-none':''?>" id="selectProj">
                                    <div class="card-header">
                                        <h4 class="card-title">Select Project</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="col-md-12">
                                            <label class="form-label">Select Project to Purchase Property</label>
                                            <select data-plugin="customselect" class="form-select form-select-lg" id="selectedProject" name="selectedProject">
                                                <option value="NA">Select Project</option>
                                                <?php 
                                                $opt = '';
                                                foreach($projects as $proj){
                                                    $opt .= '<option value="'.$proj['id'].'">'.$proj['project_name'].'</option>';
                                                }
                                                echo $opt;
                                                ?>
                                                
                                            </select>
                                            <button class="btn btn-success mt-3" type="button" onclick="showPurchaseForm();">Add Units To Purchase</button>
                                        </div>
                                    </div>
                                </div>
                                
                                <div id="purchaseUnits" class="card d-none">
                                    <div class="card-header">
                                        <h4 class="card-title">Purchase Units</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3 mt-3 mt-sm-0">
                                            
                                            <form id="purchseunits" method="post" action="/purchase/buy" >
                                                <div class="col-md-12 mb-2">
                                                    <label class="form-label">Unit Cost (Auto Populated)</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text">
                                                            &#8377;  
                                                        </span>
                                                        <input type="text" class="form-control" id="unit_cost" name="unit_cost"  readonly>
                                                    </div>
                                                </div>
                                                <h6 class="form-label">How Many Units You Want To Purchase?</h6>
                                                <div class="col-md-12 mb-2">
                                                    <input type="hidden" name="user_id" id="user_id" value="<?= esc(session()->get('user_id')) ?>">
                                                    <label for="proj_units" class="form-label">No of Units To Purchase</label>
                                                    <div class="input-group">
                                                        <input type="number" name="proj_units" id="proj_units" class="form-control" maxlength="3" min="1" value="1" max="500" onchange="calculateTotal('<?= $brokerinvestor ?>');" required onkeypress="return isNumberKeyLimited(event)">
                                                        <input type="hidden" id="current_units_available" name="current_units_available">
                                                        <span class="input-group-text" id="avun">
                                                            
                                                              
                                                        </span>
                                                        
                                                    </div>
                                                </div>
                                                <?= csrf_field() ?>
                                                
                                                <div class="col-md-12 mb-2">
                                                    <label class="form-label">Total Cost (Auto Populated)</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text">
                                                            &#8377;  
                                                        </span>
                                                        <input type="text" class="form-control" id="tot_cost" name="tot_cost"  readonly>
                                                    </div>
                                                    <small id="tot_cost_comment"></small>
                                                </div>
                                                <div class="col-md-12 mb-2">
                                                    <label class="form-label">TDS @1% Depositable by User</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text">
                                                            &#8377;  
                                                        </span>
                                                        <input type="text" class="form-control" id="tds_cost" name="tds_cost"  readonly>
                                                    </div>
                                                    <small id="tot_cost_comment"></small>
                                                </div>
                                                <button class="btn btn-success mt-3" id="investorPayButton" type="button" onclick="showPayment('investor');"  >Make Payment</button>
                                            </form>
                                            
                                        </div>
                                    </div>
                                </div>
                                <div id="brokerPayment" class="card <?= (($brokerinvestor == 'Broker') &&($previousPurchase == 'NO'))?'':'d-none'?>">
                                    <div class="card-header">
                                        <h4 class="card-title">Broker Payment</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3 mt-3 mt-sm-0">
                                            <form id="purchseunits" method="post" action="/purchase/brokerbuy" >
                                                <div class="col-md-12">
                                                    <input type="hidden" name="userid" id="userid" value="<?= esc(session()->get('user_id')) ?>">
                                                    <label for="brokerpay" class="form-label">Broker Amount</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text">
                                                            &#8377;  
                                                        </span>
                                                        <input type="text" class="form-control" id="brokerpay" name="brokerpay" value="8100" readonly>  <!-- Make it Dynamic later -->
                                                    </div>
                                                    <!-- <input type="text" name="brokerpay" id="brokerpay" class="form-control" maxlength="2" value="8100">  -->
                                                </div>
                                                <!-- <button class="btn btn-success mt-3" type="button" data-bs-toggle="modal" data-bs-target="#paymentModel"  >Make Payment</button> -->
                                                <button class="btn btn-success mt-3" type="button" onclick="showPayment('broker')" >Make Payment</button>
                                            </form>   
                                        </div>
                                    </div>
                                </div>
                                <div id="SoldOut" class="card d-none">
                                    <div class="card-header">
                                        <h4 class="card-title">Project Status</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3 mt-3 mt-sm-0">
                                            <form id="purchseunits" method="post" action="/purchase/brokerbuy" >
                                                <div class="col-md-12">
                                                    <h2 class="text-Danger"><b>Project Sold Out</b></h2>    
                                                    
                                                </div>
                                                
                                            </form>   
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-9">
                                <div id="projdet" class="card d-none">
                                    <div class="card-header">
                                        <h4 class="card-title">Purchase Units in Project : <span class="text-bold text-primary" id="projname"></span></h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="card-body p-4">
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <ul class="list-group list-group-flush border rounded">
                                                        <!-- <li class="list-group-item"> -->
                                                            <!-- <input type="hidden" value="" name="projid" id="projid"> -->
                                                        <!-- </li> -->
                                                        <!-- <li class="list-group-item">
                                                            <strong>Khasra List:</strong> <span id="khasra_list_text"></span>
                                                        </li>
                                                        
                                                        <li class="list-group-item">
                                                            
                                                            <strong>Project Size:</strong> <span id="psize"> <span id="psizeunit">
                                                        </li>
                                                        <li class="list-group-item text-primary">
                                                            <strong>Total Units:</strong> <span id="ptotunits"></span>
                                                        </li> -->
                                                        <input type="hidden" value="" name="projid" id="projid">
                                                        <li class="list-group-item">
                                                            <strong>Per Units Size:</strong> <span id="punitsize"></span>
                                                        </li>
                                                        <li class="list-group-item text-danger">
                                                            <strong>Units available:</strong> <span class="badge bg-danger" style="font-size:20px;" id="pavailunits"></span>
                                                        </li>
                                                        <!-- <li class="list-group-item text-success">
                                                            <strong>Units Sold:</strong> <span id="punitsold"></span>
                                                        </li> -->
                                                        
                                                        <li class="list-group-item">
                                                            <strong>Current Price:</strong> &#8377;  <span class="badge bg-success" style="font-size:20px;" id="punitprice"></span>
                                                        </li>
                                                        <li class="list-group-item">
                                                            <!-- <strong>Description:</strong> <span id="pdescription"></span> -->
                                                            <h4 class="header-title mt-0 mb-1">Project Description</h4>
                                                            <input type="hidden" name="pdescription" id="pdescription">
                                                            <div id="proj-description" style="height: 300px;">
                                                                <h6><span class="ql-size-large">Add Project Description Here!</span></h6>
    
                                                            </div> <!-- end Snow-editor-->
                                                        </li>
                                                        <li class="list-group-item">
                                                            <strong>Address:</strong> <span id="paddress"></span>, <span id="pcity"></span>, <span id="pstate"></span>, <span id="ppincode"></span>
                                                        </li>
                                                        <!-- <li class="list-group-item">
                                                            <strong>Location:</strong>
                                                            <a href="#" id="plocation" target="_blank" class="text-decoration-none">View on Google Maps</a>
                                                        </li> -->
                                                        
                                                    </ul>
                                                </div>
                                                <div class="col-md-6">
                                                    <ul class="list-group list-group-flush border rounded">
                                                        <!-- <li class="list-group-item">
                                                            <strong>Address:</strong> <span id="paddress"></span>, <span id="pcity"></span>, <span id="pstate"></span>, <span id="ppincode"></span>
                                                        </li>-->
                                                        <li class="list-group-item">
                                                            <strong>Location:</strong>
                                                            <a href="#" id="plocation" target="_blank" class="text-decoration-none">View on Google Maps</a>
                                                        </li> 
                                                        
                                                        <li class="list-group-item">
                                                            <strong>Map:</strong>
                                                            <div><span id="pmap"></span>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <h5 class="mt-4">Project Images</h5>
                                                <div class="row g-4 mt-2" id="image-gallery">
                                                    
                                                </div>

                                            

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Modal -->
                        <div class="modal share fade" id="paymentModel" tabindex="-1" aria-labelledby="paymentModelLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="paymentModelLabel">Make Payment</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="card p-2"> 
                                            <div> 
                                                <h4 class="heading">Payment details</h4> 
                                                <p class="text">Please make the payment to start enjoying all the features of our plan as soon as possible</p> 
                                            </div> 
                                            <div class="pricing p-3 rounded mt-2 d-flex justify-content-between"> 
                                                <div class="d-flex flex-row align-items-center"> 
                                                    <div class="d-flex flex-column ml-4"> 
                                                        <span class="business" id="splan"></span> 
                                                    </div> 
                                                </div> 
                                                <!--pricing table--> 
                                                <div class="d-flex flex-row align-items-center"> 
                                                    <sup class="dollar font-weight-bold">&#8377</sup> 
                                                    <span class="amount ml-1 mr-1" id="samt"></span>  
                                                </div> 
                                                <!-- /pricing table--> 
                                            </div> 
                                            <div class="pricing p-3 rounded mt-2 "> 
                                                
                                                <div class="col-md-12 mx-auto">
                                                    <h5 class="mb-3">Apply Coupon</h5>

                                                    <form id="couponForm" action="<?=site_url("payments/applydisc")?>" method="POST">
                                                        <?= csrf_field() ?> 
                                                        <div class="input-group input-group-lg shadow-sm">
                                                            
                                                            <input 
                                                                type="text" 
                                                                class="form-control" 
                                                                placeholder="Enter Code Here" 
                                                                aria-label="Coupon Code Input"
                                                                name="coupon_code"
                                                                id="coupon_code"
                                                                maxlength="12"
                                                                required
                                                            >
                                                            <input type="hidden" id="cart_value" name="cart_value">
                                                            
                                                            <button class="btn btn-dark" type="submit" id="button-apply-coupon">
                                                                <i class="bi bi-tag-fill me-1"></i> Apply
                                                            </button>
                                                        </div>
                                                        <div id="couponResult" class="mt-3">
                                                            <div class="alert alert-info small" role="alert">
                                                                Enter your code and click 'Apply' to see your savings!
                                                            </div>
                                                        </div>
                                                        
                                                        
                                                    </form>
                                                </div> 
                                                     
                                            </div>
                                            <span class="detail mt-2">Bank Account details</span> 
                                            
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <table class="table table-bordered">
                                                        <tr>
                                                            <td><strong>UPI Details</strong></td>
                                                        
                                                        </tr>
                                                        <tr>
                                                            <td><img src="<?= site_url('assets/images/kotak_bank_qr.jpg') ?>" alt="UPI-image" class="img-fluid w-100"></td>
                                                        </tr>
                                                        
                                                    </table> 
                                                </div>
                                                <div class="col-lg-6">
                                                    <table class="table table-bordered">
                                                        <tr>
                                                            <td><strong>Company Name</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <td><span class="business">Grand Sapphire Infratech Pvt Ltd</span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Account Number</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <td>1244300011</td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>IFSC</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <td>KKBK0000299</td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Branch</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Kotak Mahindra Bank, Civil Lines,<br>Sector 15, Gurugram, Haryana</td>
                                                        </tr>
                                                    </table> 
                                                </div>
                                                
                                            </div>
                                            
                                            <h6 class="detail mt-2 text-primary">Provide Payment Transaction ID</h6>
                                            <div class="pricing p-3" style="background-color: #cfd2db;">
                                                <form method="post" id="payform" class="form" action="<?=site_url("payments/createpayment")?>" enctype="multipart/form-data">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="user_id" id="user_id" value="<?= esc(session()->get('user_id'))?>">
                                                    <input type="hidden" name="sponsor" id="sponsor" value="<?= esc(session()->get('sponsor'))?>">
                                                    <input type="hidden" name="project_id" id="project_id" value="">
                                                    <input type="hidden" name="sold_units" id="sold_units" value="0">
                                                    <input type="hidden" name="amount_billed" id="amount_billed">
                                                    <input type="hidden" name="amount_paid" id="amount_paid">
                                                    <input type="hidden" name="brokerorinvestor" id="brokerorinvestor">
                                                    <input type="hidden" name="upgradeToInvestor" id="upgradeToInvestor">
                                                    <input type="hidden" name="is_coupon" id="is_coupon" value="0">
                                                    <input type="hidden" name="coupon_applied_amount" id="coupon_applied_amount" value="0">
                                                    <div class="col-md-12 mt-2">
                                                        <label class="form-label">Select Payment Method</label>
                                                        <select  class="form-select" id="paymentMethod" name="paymentMethod">
                                                            <option value="UPI">UPI</option>
                                                            <option value="Bank Transfer">Bank Transfer</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-12"> 
                                                        <label for="transid" class="form-label">Payment Transaction ID</label>
                                                        <input type="text" id="transid" name="transid" class="form-control" placeholder="Payment Transaction ID" maxlength="30" minlength="12" required> 
                                                    </div> 
                                                    <div class="col-md-12 mt-2">
                                                        <label for="payment_pic" class="form-label">Upload Payment Receipt</label>
                                                        <input type="file" class="form-control" id="payment_pic" name="payment_pic" required readonly>
                                                    </div>
                                                    <div class="col-md-12 mt-2">
                                                        
                                                        <h4 class="header-title mt-0 mb-1">Terms & Conditions</h4>
                                                        <p class="sub-header">Read carefully before making the payment</p>
                                                        <div id="bubble-editor" style="height: 200px; background-color:white;">
                                                            <!-- <h3><span class="ql-size-large">Hello World!</span></h3> -->
                                                            
                                                            <ul>
                                                                <li>
                                                                    <p>These Terms and Conditions, along with privacy policy or other terms (“Terms”) constitute a binding agreement by and between GRAND SAPPHIRE INFRATECH PRIVATE LIMITED, ( “Website Owner” or “we” or “us” or “our”) and you (“you” or “your”) and relate to your use of our website, goods (as applicable) or services (as applicable) (collectively, “Services”).</p>

                                                                    <p class="mt-3 mb-3"> By using our website and availing the Services, you agree that you have read and accepted these Terms (including the Privacy Policy). We reserve the right to modify these Terms at any time and without assigning any reason. It is your responsibility to periodically review these Terms to stay informed of updates.<p>

                                                                    <p class="mt-3 mb-3">The use of this website or availing of our Services is subject to the following terms of use:</p><br>
                                                                </li>
                                                                
                                                                <li>To access and use the Services, you agree to provide true, accurate and complete information to us during and after registration, and you shall be responsible for all acts done through the use of your registered account.</li>

                                                                <li>Neither we nor any third parties provide any warranty or guarantee as to the accuracy, timeliness, performance, completeness or suitability of the information and materials offered on this website or through the Services, for any specific purpose. You acknowledge that such information and materials may contain inaccuracies or errors and we expressly exclude liability for any such inaccuracies or errors to the fullest extent permitted by law.</li>

                                                                <li>Your use of our Services and the websiteis solely at your own risk and discretion.. You are required to independently assess and ensure that the Services meet your requirements.</li>

                                                                <li>The contents of the Website and the Services are proprietary to Us and you will not have any authority to claim any intellectual property rights, title, or interest in its contents.</li>

                                                                <li>You acknowledge that unauthorized use of the Website or the Services may lead to action against you as per these Terms or applicable laws.</li>

                                                                <li>You agree to pay us the charges associated with availing the Services.</li>

                                                                <li>You agree not to use the website and/ or Services for any purpose that is unlawful, illegal or forbidden by these Terms, or Indian or local laws that might apply to you.</li>

                                                                <li>You agree and acknowledge that website and the Services may contain links to other third party websites. On accessing these links, you will be governed by the terms of use, privacy policy and such other policies of such third party websites.</li>

                                                                <li>You understand that upon initiating a transaction for availing the Services you are entering into a legally binding and enforceable contract with the us for the Services.</li>

                                                                <li>You shall be entitled to claim a refund of the payment made by you in case we are not able to provide the Service. The timelines for such return and refund will be according to the specific Service you have availed or within the time period provided in our policies (as applicable). In case you do not raise a refund claim within the stipulated time, than this would make you ineligible for a refund.</li>

                                                                <li>Notwithstanding anything contained in these Terms, the parties shall not be liable for any failure to perform an obligation under these Terms if performance is prevented or delayed by a force majeure event.</li>

                                                                <li>These Terms and any dispute or claim relating to it, or its enforceability, shall be governed by and construed in accordance with the laws of India.</li>

                                                                <li>All disputes arising out of or in connection with these Terms shall be subject to the exclusive jurisdiction of the courts in Gurugram City, Haryana</li>

                                                                <li>All concerns or communications relating to these Terms must be communicated to us using the contact information provided on this website.</li>
                                                            </ul>
                                                            <div class="gt-service-details-content">
                                                            <h3>Refund Policy</h3>
                                                            <p>We do not provide refund. We offer proper land registration in the name of person purchasing the units, once the full payment is done.</p><br>
                                                        </div>
                                                            </ul>
                                                            <p><br></p>
                                                            <p>
                                                                <b>End of Terms & Conditions </b>
                                                            </p>
                                                        </div>
                                                    </div>
                                                    <div class="mt-2 mb-3">
                                                        <div class="form-check">
                                                            <input type="checkbox" class="form-check-input" id="checkbox-signup" required>
                                                            <label class="form-check-label" for="checkbox-signup">
                                                                <!-- I accept <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#myTermsModal"> Terms and Conditions</a> -->
                                                                I accept  Terms and Conditions</a>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="mt-3"> 
                                                        <button class="btn btn-primary btn-block payment-button" type="submit">Confirm Your Payment <i class="fa fa-long-arrow-right"></i></button> 
                                                    </div> 
                                                </form>
                                                <script>
                                                    document.getElementById('payform').addEventListener('submit', function(event) {
                                                        const fileInput = document.getElementById('payment_pic');

                                                        // fileInput.files is a FileList object. If length is 0, no file was selected.
                                                        if (fileInput.files.length === 0) {
                                                            // Prevent the form from submitting
                                                            event.preventDefault(); 
                                                            alert('Please select a payment file before submitting.');
                                                            
                                                            // OPTIONAL: Add more detailed custom styling/messages here
                                                            fileInput.style.border = '2px solid red';
                                                        } else if (fileInput.files[0].size > 5000000) { // Check if file is > 5MB  
                                                            event.preventDefault(); 
                                                            alert('File is too large! Max 5MB allowed.');
                                                        } 
                                                        
                                                    });
                                                </script>
                                                

                                            </div>
                                            
                                        </div> 
                                    </div>
                                </div>
                            </div>
                        </div>
                
                        
                    <?php }?> 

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

    <!-- Theme Settings -->
    <?= view('layouts/offcanvas'); ?>

    <!-- Vendor js -->

    <script src="<?=site_url("assets/js/vendor.min.js")?>"></script>
    <!-- <script src="assets/js/vendor.min.js"></script> -->
    
    <script src="<?=site_url('assets/libs/select2/js/select2.min.js') ?>"></script>
    <script src="<?=site_url('assets/libs/multiselect/js/jquery.multi-select.js') ?>"></script>
    <script src="<?=site_url('assets/libs/quill/quill.min.js') ?>"></script>
    <!-- Init js -->
    <!-- <script src="<?=site_url('assets/js/pages/form-editor.init.js') ?>"></script> -->
    <!-- App js -->
        <script src="<?=site_url("assets/js/app.js?v=20261026")?>"></script>
    <!-- <script src="assets/js/app.js"></script> -->
    
    <script>
        "use strict";

        var Components = function() {};

        $('#selectedProject').select2({
            theme: "bootstrap-5"
        });
        $('#brokerinvestor').select2({
            theme: "bootstrap-5"
        });

        // Bubble theme
        var quill = new Quill('#bubble-editor', {
            theme: 'bubble',
            readOnly: true
        });

         $('#brokerinvestor').on('change', function(e) {
                // // Get the new value of the select element
                const selectedValue = $(this).val();
                document.getElementById('brokerorinvestor').value = selectedValue;
                document.getElementById('brokerorinvestor').value = selectedValue;
                var data = $('#brokerinvestor').select2('data');
                // If it's a single select:
                var selectedText = data[0].text;
                console.log(selectedText);

                // // Get the text of the selected option
                // const selectedText = $(this).find("option:selected").text();

                if (selectedValue == 'Investor'){
                    document.getElementById('upgradeToInvestor').value = '0';
                    const selectProj = document.getElementById('selectProj');
                    selectProj.classList.remove('d-none');
                    brokerPayment.classList.add('d-none');
                }else if(selectedValue == 'Broker'){
                    document.getElementById('upgradeToInvestor').value = '1';
                    const brokerPayment = document.getElementById('brokerPayment');
                    brokerPayment.classList.remove('d-none');
                    selectProj.classList.add('d-none');
                    projdet.classList.add('d-none');
                    purchaseUnits.classList.add('d-none');
                }else {
                    const projdet = document.getElementById('projdet');
                    const purchaseUnits = document.getElementById('purchaseUnits');
                    brokerPayment.classList.add('d-none');
                    selectProj.classList.add('d-none');
                    projdet.classList.add('d-none');
                    purchaseUnits.classList.add('d-none');
                }

            });

        function showPayment( type ){
            console.log(type);
            if (type == 'investor'){
                 const unitsRequired = document.getElementById('proj_units');
                 const unitsAvailable = document.getElementById('current_units_available');

                 console.log('req Unit : '+ unitsRequired.value);
                 console.log('Units Av : '+ unitsAvailable.value);

                 if (parseInt(unitsRequired.value) > parseInt(unitsAvailable.value)){
                    alert('Maximum Units Available for Purchase : '+Math.round(unitsAvailable.value));
                    unitsRequired.value = '1';
                    const totCost = document.getElementById('tot_cost');
                    const unitCost = document.getElementById('unit_cost').value.replace(/,/g, "");
                    var u = parseFloat(unitCost);
                    totCost.value = u;
                    return;
                 }
                const investorPayment = document.getElementById('tot_cost').value;
                document.getElementById('splan').innerHTML = "Investor Plan";
                document.getElementById('samt').innerHTML = investorPayment;
                document.getElementById('cart_value').value = investorPayment;
                document.getElementById('amount_billed').value = investorPayment;
                document.getElementById('amount_paid').value = investorPayment;
                document.getElementById('sold_units').value = document.getElementById('proj_units').value;
                const selValue = document.getElementById('brokerinvestor').value;
                document.getElementById('brokerorinvestor').value = selValue;
                
            }else{
                const brokerPayment = '8100';
                document.getElementById('samt').innerHTML = "8,100";
                document.getElementById('cart_value').value = "8100";
                document.getElementById('amount_billed').value = "8,100";
                document.getElementById('amount_paid').value = "8,100";
                document.getElementById('sold_units').value = "0";
                document.getElementById('splan').innerHTML = "Broker Plan";
                const selValue = document.getElementById('brokerinvestor').value;
                document.getElementById('brokerorinvestor').value = selValue;
                const project = $('#selectedProject').val();
                var projectName = $('#selectedProject').select2('data');
                // document.getElementById('project_id').value = project;
                document.getElementById('project_id').value = "1";   //Default to Project 1 in case of Broker
                
            }
            // Get the modal element by its ID
            const myModal = document.getElementById('paymentModel');

            // Create a new Bootstrap Modal instance
            const modal = new bootstrap.Modal(myModal, {
                backdrop: 'static', // This is the key setting
                keyboard: false     // This also prevents closing with the ESC key
            });

            // Show the modal
            modal.show();

            // $('#paymentMethod').select2({
            //     dropdownParent: $('#paymentModel  .modal-content') 
            // });
        }

        function calculateTotal(utype){
            let units = $('#proj_units').val();
            let avlunits = $('#current_units_available').val();
            if ( parseInt(units) > parseInt(avlunits)){
                $('#proj_units').val(avlunits);
                alert("Only "+avlunits+" units available on the current cost");
                units = avlunits;
            }
            console.log(units);
            const cost = $('#unit_cost').val();
            console.log(cost);
            let ucost = cost.replace(/,/g, "");
            let fcost = 0;
            let tc = 0.00;
            let tds = 0.00;
            let cmt = 'Investore cost';
            console.log(utype);
            if (utype == 'Broker'){
                fcost = (parseFloat(ucost) - 8100);
                console.log('fcost :' + fcost);
                
                cmt = 'Upgrade Cost From BROKER to INVESTOR';
                tc = (parseInt(units - 1) * parseInt(ucost)) + parseInt(fcost);
                tds = ((parseInt(units) * parseInt(ucost)) *1)/100;
                console.log('tds :' + tds);
                document.getElementById('tot_cost').value = parseInt(tc); //fcost is the difference between current cost - 8100 broker fees already paid
                document.getElementById('tds_cost').value = parseInt(tds); //fcost is the difference between current cost - 8100 broker fees already paid
            } else{
                tc = (parseFloat(units) * parseFloat(ucost)) + parseFloat(fcost);
                tds = ((parseInt(units) * parseInt(ucost)) *1)/100;
                console.log('tds :' + tds);
                document.getElementById('tot_cost').value = parseInt(tc); //fcost is the difference between current cost - 8100 broker fees already paid
                document.getElementById('tds_cost').value = parseInt(tds); //fcost is the difference between current cost - 8100 broker fees already paid
            }
            document.getElementById('tot_cost_comment').innerHTML = cmt;
            
        }

        function showPurchaseForm(){
            const project = $('#selectedProject').val();
            if (project == 'NA'){
                const projDetailsContainer = document.getElementById('SoldOut');
                projDetailsContainer.classList.add('d-none');
                // document.getElementById('project_id').value = project;
                document.getElementById('project_id').value = "1";      //Default to Project 1 in case of Broker
            }else {
                var projectName = $('#selectedProject').select2('data');
                document.getElementById('project_id').value = project;
                // console.log(project);
                document.getElementById('projname').innerHTML = projectName[0].text;
                const apiUrl = '<?= site_url('projects/getproject/') ?>' + project;
                $.ajax({
                    url: apiUrl,
                    method: 'GET', // Using GET to fetch data.
                    dataType: 'json', // Expecting a JSON response from the server.
                    success: function(response) {
                        // $("#projdet").removeClass("d-none");    //Show Project Details
                        console.log(response);
                        // const selectedValue = $('#brokerinvestor').val();
                        const selectedValue = '<?= $brokerinvestor?>';
                        populateProjectDetails(response, selectedValue);

                    },
                    error: function(xhr, status, error) {
                        // Handle errors
                        console.error(error);
                    }
                });
            }
            
        }

        function isNumberKeyLimited(evt) {
            var charCode = (evt.which) ? evt.which : evt.keyCode;
            if (charCode > 31 && (charCode < 40 || charCode > 57)) {    // ZERO & More than 5 is not allowed. to Allow ZERO change to 48 and more than 5 change to 57
                return false; // Prevent non-numeric characters
            }
            return true; // Allow numeric characters
        }


        /**
         * Populates the HTML form with the details of the selected project.
         * @param {object} projectData - An object containing the project's details.
         */
        function populateProjectDetails(projectData, selectedValue) {
            // Check if the provided data is a valid object and has an 'id' property.
            // This is the new validation to handle the direct JSON response.
            if (!projectData || typeof projectData !== 'object' || !projectData.id) {
                console.error('Invalid data provided to populateProjectDetails.');
                // Display a user-friendly message
                document.getElementById('projdet').innerHTML = '<div class="alert alert-danger">Error: Could not load project details.</div>';
                return;
            }

            console.log('current_status : ',projectData.current_status )
            console.log('Populating details for:', projectData.project_name);

            if (projectData.current_status == 'Available'){
                // Get the element where we'll display the details.
                const detailsContainer = document.getElementById('projdet');
                detailsContainer.classList.remove('d-none');
                const unitsContainer = document.getElementById('purchaseUnits');
                unitsContainer.classList.remove('d-none');
                
                // Update the form fields with the project data.
                // We can now access the properties directly from the `projectData` object.
                // document.getElementById('psize').innerHTML = `${projectData.project_size} ${projectData.project_size_unit}`;
                // document.getElementById('ptotunits').innerHTML = projectData.total_units;
                // document.getElementById('punitsold').innerHTML = projectData.units_sold;
                document.getElementById('punitsize').innerHTML = (parseFloat(projectData.project_size) / parseFloat(projectData.total_units).toFixed(3));
                const myInputField = document.getElementById('proj_units');
                myInputField.setAttribute('max', Math.round(projectData.available_units) );
                myInputField.max = Math.round(projectData.available_units);
                document.getElementById('avun').innerHTML = Math.round(projectData.available_units) + ' Units Available';

                document.getElementById('current_units_available').value = Math.round(projectData.available_units);
                console.log('CL : '+ document.getElementById('current_units_available').value);
                document.getElementById('pavailunits').innerHTML = Math.round(projectData.available_units);
                // document.getElementById('unit_base_price_val').innerHTML = projectData.unit_base_price;
                document.getElementById('punitprice').innerHTML = projectData.current_value;
                document.getElementById('unit_cost').value = projectData.current_value;
                console.log('selectedValue :' + selectedValue);
                let ucost = projectData.current_value.replace(/,/g, "");
                let tds = 0.00;
                if (selectedValue == 'Broker'){
                    
                    tds = ((parseFloat(ucost)) * 1) /100;
                    document.getElementById('tot_cost').value = (parseFloat(ucost) - 8100) - tds;
                    document.getElementById('tds_cost').value = parseFloat(tds);
                    document.getElementById('tot_cost_comment').innerHTML = 'Upgrade Cost From BROKER to INVESTOR';
                }else {
                    
                    tds = (parseFloat(ucost) * 1) /100;
                    document.getElementById('tot_cost').value = parseFloat(ucost) - tds;
                    document.getElementById('tds_cost').value = parseFloat(tds);
                }
                
                document.getElementById('pdescription').innerHTML = projectData.description;
                document.getElementById('proj-description').innerHTML = projectData.description;
                document.getElementById('paddress').innerHTML = projectData.project_address;
                document.getElementById('pcity').innerHTML = projectData.city;
                document.getElementById('pstate').innerHTML = projectData.state;
                document.getElementById('ppincode').innerHTML = projectData.pin_code;
                document.getElementById('plocation').href = projectData.location;
                document.getElementById('pmap').innerHTML = projectData.map;

                const projidInput = document.getElementById('projid');
                if (projidInput) {
                    projidInput.value = projectData.id;
                }
                const khasraText = document.getElementById('khasra_list_text'); // Or this one
        
                // Check if the project data has khasra numbers and if it's an array.
                if (projectData.khasra_number && Array.isArray(projectData.khasra_number) && khasraText) {
                    // Join the array elements into a single string, separated by ", ".
                    khasraText.textContent = projectData.khasra_number.join(', ');
                } else if (khasraText) {
                    // If there are no khasra numbers, display a default message. 
                    khasraText.textContent = 'N/A';
                }

                // Handle project images.
                const imageContainer = document.getElementById('image-gallery');
                imageContainer.innerHTML = ''; // Clear existing images.
                
                if (projectData.project_images && Array.isArray(projectData.project_images) && projectData.project_images.length > 0) {
                    // Use flexbox to create a responsive row layout.
                    // 'flex-wrap' allows the images to wrap to the next line.
                    // 'justify-center' centers the images if there is an odd number.
                    imageContainer.className = 'flex flex-wrap justify-center -m-2'; // -m-2 counteracts the padding on the children.

                    projectData.project_images.forEach(imageUrl => {
                        // Create a container for each image with a width of 1/2 on medium screens and up.
                        // On smaller screens, it will take up the full width by default.
                        // p-2 adds padding around each image.
                        const imageWrapper = document.createElement('div');
                        imageWrapper.className = 'w-full md:w-1/2 p-2';

                        const img = document.createElement('img');
                        img.src = imageUrl;
                        img.alt = `Image of ${projectData.project_name}`;
                        img.className = 'w-full h-auto object-cover rounded-lg shadow-lg'; // Make the image fill its container, add rounded corners and shadow.
                        img.onerror = () => {
                            // Display a placeholder if the image fails to load.
                            img.src = "https://placehold.co/600x400/CCCCCC/333333?text=Image+Not+Found";
                        };

                        imageWrapper.appendChild(img);
                        imageContainer.appendChild(imageWrapper);
                    });
                } else {
                    imageContainer.innerHTML = '<p class="text-center text-gray-500">No project images available.</p>';
                }

            } else {
                const projDetailsContainer = document.getElementById('SoldOut');
                projDetailsContainer.classList.remove('d-none');
            }

            
        }

        
    </script>

    <script>
        // Get references to the modal elements.
        // const firstModalEl = document.getElementById('paymentModel');
        // // const secondModalEl = document.getElementById('myTermsModal');

        // // Create Bootstrap modal instances once.
        // const firstModal = new bootstrap.Modal(firstModalEl);
        // // const secondModal = new bootstrap.Modal(secondModalEl);

        // // A flag to track if the second modal is being opened from the first.
        // let isOpeningSecondModal = false;

        // // This function is called when the user clicks the "View Terms" button.
        // function openSecondModal() {
        //     // Set the flag and start the process of hiding the first modal.
        //     isOpeningSecondModal = true;
        //     firstModal.hide();
        // }

        // // Listen for the 'hidden.bs.modal' event on the first modal.
        // // This event fires AFTER the modal has finished its transition and is completely hidden.
        // firstModalEl.addEventListener('hidden.bs.modal', function () {
        //     // Only show the second modal if the flag is set.
        //     if (isOpeningSecondModal) {
        //         secondModal.show();
        //         // Reset the flag.
        //         isOpeningSecondModal = false;
        //     }
        // });

        // // Add a listener to the second modal.
        // // The 'hidden.bs.modal' event is fired when the modal has finished its hide animation.
        // secondModalEl.addEventListener('hidden.bs.modal', function () {
        //     // When the second modal closes, we programmatically open the first one again.
        //     firstModal.show();
        // });
    </script>

    <!-- Ensure jQuery is loaded before this script, e.g.: -->
    <!-- <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script> -->

    <script>
        $(document).ready(function() {
            $('#couponForm').on('submit', function(e) {
                e.preventDefault(); // Stop the standard form submission (page reload)

                const form = $(this);
                const url = form.attr('action');
                const data = form.serialize(); // Collect all form data (including CSRF token)
                const resultDiv = $('#couponResult');

                // Show loading state
                resultDiv.html('<div class="alert alert-warning small">Processing... Please wait.</div>');

                $.ajax({
                    type: 'POST',
                    url: url,
                    data: data,
                    dataType: 'json', // Expect a JSON response from the server
                    
                    success: function(response) {
                        // ----------------------------------------------------------------------
                        // ⚠️ CRITICAL: TOKEN UPDATE MUST BE FIRST AND UNCONDITIONAL 
                        // ----------------------------------------------------------------------
                        if (response.csrf) {
                            const tokenName = response.csrf.csrf_token_name;
                            const tokenHash = response.csrf.csrf_hash;
                            
                            // Target all forms that might be submitted next
                            const formsToUpdate = [
                                $('#couponForm'),      // For retrying the coupon
                                $('#payform')  // For submitting the payment
                            ];

                            // Apply the new token hash to all forms
                            formsToUpdate.forEach(form => {
                                // Find the hidden CSRF input field and update its value
                                form.find('input[name*="csrf"]').attr('name', tokenName).val(tokenHash);
                            });
                        }
                        // Handle a successful response (HTTP 200 OK)
                        if (response.success) {
                            resultDiv.html(
                                `<div class="alert alert-success small">
                                    <strong>✅ Success!</strong> ${response.message}
                                    <br>New Total: <strong>₹${response.new_total}</strong> (Saved: ₹${response.discount_amount})
                                </div>`
                            );
                            // 1. Get a reference to the file input element
                            const fileInput = document.getElementById('payment_pic');
                            if (fileInput) {
                                // 2. Get a reference to the parent element (in this case, the form)
                                const parentElement = fileInput.parentNode;
                                // 3. Use the parent to remove the child element
                                parentElement.removeChild(fileInput);
                                console.log('File input field removed using .removeChild()');
                            } else {
                                console.log('File input element not found.');
                            }
                            document.getElementById('samt').innerHTML = response.new_total;
                            document.getElementById('is_coupon').value = '1';   //Coupon Applied
                            document.getElementById('coupon_applied_amount').value = response.discount_amount.replace(/,/g, '');   //Coupon Value Applied
                            // document.getElementById('amount_billed').value = response.new_total;
                            // document.getElementById('amount_paid').value = response.new_total;
                            const cop = document.getElementById('coupon_code').value;
                            document.getElementById('transid').value = cop.toLowerCase();
                            document.getElementById('transid').readOnly = true;
                            document.getElementById('transid').classList.add('bg-light', 'text-muted');
                            const selectElement = document.getElementById('paymentMethod');
                            document.getElementById('paymentMethod').readOnly = true;
                            document.getElementById('paymentMethod').classList.add('bg-light', 'text-muted');
                            // 1. Add the new option to the <select>
                            const newOption = new Option('Coupon Applied', 'Coupon'); // Text and Value
                            selectElement.add(newOption);
                            
                            // 2. Set the 'percent' option as the default selection
                            selectElement.value = 'Coupon'; 

                            

                        } else {
                            // Handle server-side validation or business logic errors
                            resultDiv.html(
                                `<div class="alert alert-danger small">
                                    <strong>❌ Error:</strong> ${response.message}
                                </div>`
                            );
                            
                        }
                    },
                    error: function(xhr, status, error) {
                        // Handle network errors or server-side exceptions (e.g., HTTP 500)
                        let errorMsg = 'An unexpected error occurred. Please try again.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            // Catch CI4 errors returned as JSON (e.g., CSRF failure)
                            errorMsg = xhr.responseJSON.message;
                        }
                        resultDiv.html(
                            `<div class="alert alert-danger small">
                                <strong>⚠️ AJAX Failed:</strong> ${errorMsg}
                            </div>`
                        );
                        
                    }
                });
            });
        });
    </script>

</body>


</html>