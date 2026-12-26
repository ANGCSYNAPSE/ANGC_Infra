
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Dashboard - Add Properties | Nivara Grand</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured System To Generate Earnings" name="description" />
    <meta content="iMolecule" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <!-- <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests"> -->
    <?= view('layouts/_favicon') ?>

    <!-- plugins -->
     <link href="<?=site_url("assets/libs/flatpickr/flatpickr.min.css")?>" rel="stylesheet" type="text/css">
    <!-- <link href="assets/libs/flatpickr/flatpickr.min.css" rel="stylesheet" type="text/css" /> -->

    <!-- Icons CSS -->
     <link href="<?=site_url("assets/css/icons.min.css")?>" rel="stylesheet" type="text/css">
    <!-- <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css" /> -->

    <!-- App CSS -->
     <link href="<?=site_url("assets/css/app.min.css")?>" rel="stylesheet" type="text/css">
    <!-- <link href="assets/css/app.min.css" rel="stylesheet" type="text/css" id="app-default-stylesheet" /> -->

    <!-- Config js -->
     <!-- <link href="<?=site_url("assets/css/app.min.css")?>" rel="stylesheet" type="text/css"> -->
    <script src="<?=site_url("assets/js/config.js?v=20261026")?>"></script>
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
                                    <h4 class="page-title">User Banks</h4>
                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">ANGC Infra</a></li>
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Property</a></li>
                                            <li class="breadcrumb-item active">Add Property</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>     
                        <!-- end page title -->  
                        <!-- Start Bank Data -->

                            <div class="row justify-content-center">
                                <div class="col-lg-8">
                                    <div class="card">
                                        <div class="card-header bg-primary text-white">
                                            <h4 class="mb-0 text-white">Add Property Form</h4>
                                        </div>
                                        <div class="card-body">
                                            <?php if (session()->has('errors')) : ?>
                                                <div class="alert alert-danger">
                                                    <?= \Config\Services::validation()->listErrors() ?>
                                                </div>
                                            <?php endif ?>
                                            <?php if (isset($validation)): ?>
                                                <?php if (isset($create) && ($create == '1')): ?>
                                                    <div class="alert alert-danger">
                                                        <ul class="mb-0">
                                                            <?php foreach ($validation->getErrors() as $error): ?>
                                                                <li><?= esc($error) ?></li>
                                                            <?php endforeach; ?>
                                                        </ul>
                                                    </div>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                            <!-- Display success or error messages -->
                                            <?php if (session()->getFlashdata('success')): ?>
                                                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                                                    <?= session()->getFlashdata('success') ?>
                                                </div>
                                            <?php endif; ?>
                                            <?php if (session()->getFlashdata('error')): ?>
                                                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                                                    <?= session()->getFlashdata('error') ?>
                                                </div>
                                            <?php endif; ?>

                                            <form action="<?= isset($property) ? '/properties/update/' . esc($property['id_bank']) : '/properties/store' ?>" method="post">
                                                <?= csrf_field() ?>
                                                <?php if (isset($property)): ?>
                                                    <input type="hidden" name="_method" value="PUT"> <!-- For PUT request -->
                                                <?php endif; ?>

                                                <div class="mb-3">
                                                    <label for="name" class="form-label">Property Name</label>
                                                    <input type="text" class="form-control" id="name" name="name" value="<?= esc(old('bankname', $property['name'] ?? '', false)) ?>" required maxlength="10">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="location" class="form-label">Location</label>
                                                    <input type="text" class="form-control" id="location" name="location" value="<?= esc(old('bankbranch', $property['blocationnkbranch'] ?? '', false)) ?>" required maxlength="20">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="area_sq_ft" class="form-label">Area in Sq Ft</label>
                                                    <input type="text" class="form-control" id="area_sq_ft" name="area_sq_ft" value="<?= esc(old('bankifsc', $property['area_sq_ft'] ?? '', false)) ?>" required maxlength="5" onkeypress="return isNumberKey(event)">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="base_price_per_sq_ft" class="form-label">Base Price</label>
                                                    <input type="text" class="form-control" id="base_price_per_sq_ft" name="base_price_per_sq_ft" value="<?= esc(old('base_price_per_sq_ft', $property['base_price_per_sq_ft'] ?? '', false)) ?>" required maxlength="11" onkeypress="return isNumberKey(event)">
                                                </div>
                                                <input  type="hidden" class="form-control" id="status" name="status" value="available" >
                                                <!-- <div class="mb-3">
                                                    <label for="status" class="form-label">Status</label>
                                                    
                                                </div> -->
                                                

                                                <div class="d-flex justify-content-between">
                                                    <button type="submit" class="btn btn-primary"><?= isset($property) ? 'Update Property' : 'Add Property' ?></button>
                                                    <a href="/properties/list" class="btn btn-secondary">Cancel</a>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        <!-- End Bank Data -->
                        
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

        <script src="<?=site_url("assets/js/vendor.min.js")?>"></script>
        <!-- <script src="assets/js/vendor.min.js"></script> -->

        <!-- App js -->
         <script src="<?=site_url("assets/js/app.js?v=20261026")?>"></script>
        <!-- <script src="assets/js/app.js"></script> -->
         <script>
            function isNumberKey(evt) {
                var charCode = (evt.which) ? evt.which : evt.keyCode;
                if (charCode > 31 && (charCode < 48 || charCode > 57)) {
                    return false; // Prevent non-numeric characters
                }
                return true; // Allow numeric characters
            }
         </script>
        
    </body>

</html>