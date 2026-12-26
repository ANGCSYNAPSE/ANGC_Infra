<?= view('layouts/header'); ?>

<!-- plugins -->
<link href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css')?>" rel="stylesheet" type="text/css" />
<!-- Plugins css -->

<!-- Icons CSS -->
<link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />

<!-- App CSS -->
<link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />

<!-- Config js -->
<script src="<?= base_url('assets/js/config.js?v=20261026');?>"></script>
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
                    <?php 
                        $uv = esc(session()->get('verified'));
                        $uarray = [4,9];
                    if (in_array($uv, $uarray)) { ?>
                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <h4 class="page-title">Registry Management</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">ANGC Infra</a></li>
                                        <li class="breadcrumb-item active">Upload Registry Documents</li>
                                    </ol>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3">
                            <div class="row">
                                <div class="col-lg-12">
                                    <?php if (session()->getFlashdata('success')): ?>
                                    <div class="alert alert-success">
                                        <?= session()->getFlashdata('success') ?>
                                    </div>
                                    <?php endif; ?>

                                    <?php if (session()->getFlashdata('warning')): ?>
                                    <div class="alert alert-warning">
                                        <?= session()->getFlashdata('warning') ?>
                                    </div>
                                    <?php endif; ?>
                                    <div class="card">
                                        <div class="card-header">
                                            <h4 class="card-title">Upload Registry Documents</h4>
                                        </div>
                                        <div class="card-body">

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-8">
                            <div class="row">
                                <div class="col-lg-12">
                                    <?php if (session()->getFlashdata('success')): ?>
                                    <div class="alert alert-success">
                                        <?= session()->getFlashdata('success') ?>
                                    </div>
                                    <?php endif; ?>

                                    <?php if (session()->getFlashdata('warning')): ?>
                                    <div class="alert alert-warning">
                                        <?= session()->getFlashdata('warning') ?>
                                    </div>
                                    <?php endif; ?>
                                    <div class="card" style="background-color:#f4f5f9">
                                        <div class="card-header">
                                            <h4 class="card-title">Manage Credit Notes</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="containerx">
                                            <div class="row m-0">
                                                <div class="col-md-6 col-12">
                                                    <div class="row">
                                                        <div class="col-12 mb-4">
                                                            <div class="row box-right">
                                                                <div class="col-md-8 ps-0 ">
                                                                    <p class="ps-3 textmuted fw-bold h6 mb-0">TOTAL
                                                                        RECIEVED</p>
                                                                    <p class="h1 fw-bold d-flex"> <span
                                                                            class=" fas fa-dollar-sign textmuted pe-1 h6 align-text-top mt-1"></span>84,254
                                                                        <span class="textmuted">.58</span> </p>
                                                                    <p class="ms-3 px-2 bg-green">+10% since last month
                                                                    </p>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <p class="p-blue"> <span
                                                                            class="fas fa-circle pe-2"></span>Pending
                                                                    </p>
                                                                    <p class="fw-bold mb-3"><span
                                                                            class="fas fa-dollar-sign pe-1"></span>1254
                                                                        <span class="textmuted">.50</span> </p>
                                                                    <p class="p-org"><span
                                                                            class="fas fa-circle pe-2"></span>On drafts
                                                                    </p>
                                                                    <p class="fw-bold"><span
                                                                            class="fas fa-dollar-sign pe-1"></span>00<span
                                                                            class="textmuted">.00</span></p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 px-0 mb-4">
                                                            <div class="box-right">
                                                                <div class="d-flex pb-2">
                                                                    <p class="fw-bold h7"><span
                                                                            class="textmuted">quickpay.to/</span>Publicnote
                                                                    </p>
                                                                    <p class="ms-auto p-blue"><span
                                                                            class=" bg btn btn-primary fas fa-pencil-alt me-3"></span>
                                                                        <span
                                                                            class=" bg btn btn-primary far fa-clone"></span>
                                                                    </p>
                                                                </div>
                                                                <div class="bg-blue p-2">
                                                                    <P class="h8 textmuted">Lorem ipsum dolor sit amet
                                                                        consectetur adipisicing elit. Laborum recusandae
                                                                        dolorem voluptas nemo, modi eos minus nesciunt.
                                                                    <p class="p-blue bg btn btn-primary h8">LEARN MORE
                                                                    </p>
                                                                    </P>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 px-0">
                                                            <div class="box-right">
                                                                <div class="d-flex mb-2">
                                                                    <p class="fw-bold">Create new invoice</p>
                                                                    <p class="ms-auto textmuted"><span
                                                                            class="fas fa-times"></span></p>
                                                                </div>
                                                                <div class="d-flex mb-2">
                                                                    <p class="h7">#AL2545</p>
                                                                    <p class="ms-auto bg btn btn-primary p-blue h8">
                                                                        <span class="far fa-clone pe-2"></span>COPY
                                                                        PAYMENT LINK </p>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-12 mb-2">
                                                                        <p class="textmuted h8">Project / Description
                                                                        </p> <input class="form-control" type="text"
                                                                            placeholder="Legal Consulting">
                                                                    </div>
                                                                    <div class="col-6">
                                                                        <p class="textmuted h8">Issused on</p> <input
                                                                            class="form-control" type="text"
                                                                            placeholder="Oct 25, 2020">
                                                                    </div>
                                                                    <div class="col-6">
                                                                        <p class="textmuted h8">Due on</p> <input
                                                                            class="form-control" type="text"
                                                                            placeholder="Oct 25, 2020">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-12 ps-md-5 p-0 ">
                                                    <div class="box-left">
                                                        <p class="textmuted h8">Invoice</p>
                                                        <p class="fw-bold h7">Alex Parkinson</p>
                                                        <p class="textmuted h8">3897 Hickroy St, salt Lake city</p>
                                                        <p class="textmuted h8 mb-2">Utah, United States 84104</p>
                                                        <div class="h8">
                                                            <div class="row m-0 border mb-3">
                                                                <div class="col-6 h8 pe-0 ps-2">
                                                                    <p class="textmuted py-2">Items</p> <span
                                                                        class="d-block py-2 border-bottom">Legal
                                                                        Advising</span> <span
                                                                        class="d-block py-2">Expert Consulting</span>
                                                                </div>
                                                                <div class="col-2 text-center p-0">
                                                                    <p class="textmuted p-2">Qty</p> <span
                                                                        class="d-block p-2 border-bottom">2</span> <span
                                                                        class="d-block p-2">1</span>
                                                                </div>
                                                                <div class="col-2 p-0 text-center h8 border-end">
                                                                    <p class="textmuted p-2">Price</p> <span
                                                                        class="d-block border-bottom py-2"><span
                                                                            class="fas fa-dollar-sign"></span>500</span>
                                                                    <span class="d-block py-2 "><span
                                                                            class="fas fa-dollar-sign"></span>400</span>
                                                                </div>
                                                                <div class="col-2 p-0 text-center">
                                                                    <p class="textmuted p-2">Total</p> <span
                                                                        class="d-block py-2 border-bottom"><span
                                                                            class="fas fa-dollar-sign"></span>1000</span>
                                                                    <span class="d-block py-2"><span
                                                                            class="fas fa-dollar-sign"></span>400</span>
                                                                </div>
                                                            </div>
                                                            <div class="d-flex h7 mb-2">
                                                                <p class="">Total Amount</p>
                                                                <p class="ms-auto"><span
                                                                        class="fas fa-dollar-sign"></span>1400</p>
                                                            </div>
                                                            <div class="h8 mb-5">
                                                                <p class="textmuted">Lorem ipsum dolor sit amet elit.
                                                                    Adipisci ea harum sed quaerat tenetur </p>
                                                            </div>
                                                        </div>
                                                        <div class="">
                                                            <p class="h7 fw-bold mb-1">Pay this Invoice</p>
                                                            <p class="textmuted h8 mb-2">Make payment for this invoice
                                                                by filling in the details</p>
                                                            <div class="form">
                                                                <div class="row">
                                                                    <div class="col-12">
                                                                        <div class="card border-0"> <input
                                                                                class="form-control ps-5" type="text"
                                                                                placeholder="Card number"> <span
                                                                                class="far fa-credit-card"></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-6"> <input class="form-control my-3"
                                                                            type="text" placeholder="MM/YY"> </div>
                                                                    <div class="col-6"> <input class="form-control my-3"
                                                                            type="text" placeholder="cvv"> </div>
                                                                    <p class="p-blue h8 fw-bold mb-3">MORE PAYMENT
                                                                        METHODS</p>
                                                                </div>
                                                                <div class="btn btn-primary d-block h8">PAY <span
                                                                        class="fas fa-dollar-sign ms-2"></span>1400<span
                                                                        class="ms-3 fas fa-arrow-right"></span></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                    </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->

                    <!-- <?php 
                    //     $uv = esc(session()->get('verified'));
                    //     $uarray = [4,9];
                    // if (in_array($uv, $uarray)) { ?> -->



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


    <!-- App js -->
    <script src="<?=site_url("assets/js/app.js?v=20261026")?>"></script>
    <!-- <script src="assets/js/app.js"></script> -->

    <script>
    "use strict";
    </script>

</body>


</html>