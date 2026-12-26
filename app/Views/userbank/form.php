
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Dashboard | Nivara Grand</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured System To Generate Earnings" name="description" />
    <meta content="iMolecule" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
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
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                                            <li class="breadcrumb-item active">Bank Accounts</li>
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
                                            <h4 class="mb-0 text-white"><?= esc($title) ?> Form</h4>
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

                                            <form action="<?= isset($bankAccount) ? '/userbank/update/' . esc($bankAccount['id_bank']) : '/userbank/store' ?>" method="post">
                                                <?= csrf_field() ?>
                                                <?php if (isset($bankAccount)): ?>
                                                    <input type="hidden" name="_method" value="PUT"> <!-- For PUT request -->
                                                     
                                                <?php endif; ?>

                                                <?php
                                                    $bankList = $banks ?? [];
                                                    $curBank  = old('bankname', $bankAccount['bankname'] ?? '');
                                                    $bankInList = ($curBank !== '' && in_array($curBank, $bankList, true));
                                                    $useOther = ($curBank !== '' && ! $bankInList);
                                                ?>
                                                <div class="mb-3">
                                                    <label for="bankname" class="form-label">Bank Name</label>
                                                    <select class="form-control" id="bankname" name="bankname" required onchange="toggleOtherBank(this.value)">
                                                        <option value="" <?= $curBank === '' ? 'selected' : '' ?> disabled>— Select your bank —</option>
                                                        <?php foreach ($bankList as $b): ?>
                                                            <option value="<?= esc($b) ?>" <?= (! $useOther && $curBank === $b) ? 'selected' : '' ?>><?= esc($b) ?></option>
                                                        <?php endforeach; ?>
                                                        <option value="__other__" <?= $useOther ? 'selected' : '' ?>>Other (my bank is not listed)…</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3" id="otherBankWrap" style="<?= $useOther ? '' : 'display:none;' ?>">
                                                    <label for="bankname_other" class="form-label">Enter Bank Name</label>
                                                    <input type="text" class="form-control" id="bankname_other" name="bankname_other" maxlength="150" value="<?= $useOther ? esc($curBank) : '' ?>" placeholder="Type your bank's full name" <?= $useOther ? 'required' : '' ?>>
                                                    <small class="text-primary">Not in the list? Enter it here — we'll add it for everyone.</small>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="bankbranch" class="form-label">Bank Branch</label>
                                                    <input type="text" class="form-control" id="bankbranch" name="bankbranch" value="<?= esc(old('bankbranch', $bankAccount['bankbranch'] ?? '', false)) ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="bankifsc" class="form-label">Bank IFSC</label>
                                                    <input type="text" class="form-control" id="bankifsc" name="bankifsc" value="<?= esc(old('bankifsc', $bankAccount['bankifsc'] ?? '', false)) ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="accountname" class="form-label">Account Name</label>
                                                    <input type="text" class="form-control" id="accountname" name="accountname" value="<?= esc(session()->get('name'))?>" readonly required>
                                                    <small id="nw" class="text-primary">Account Name must be same as in your Aadhar Card & PAN Card</small>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="accountnumber" class="form-label">Account Number</label>
                                                    <input type="text" class="form-control" id="accountnumber" name="accountnumber" value="<?= esc(old('accountnumber', $bankAccount['accountnumber'] ?? '', false)) ?>"  onfocusout="checkName()" required>
                                                    <small id="nw" class="text-primary">Double Check Your Account No</small>
                                                </div>
                                                
                                                <div class="mb-3 form-check">
                                                    <input type="hidden" name="default" value="1" />
                                                    <input type="checkbox" class="form-check-input" id="default" name="default" value="0"  <?= old('default', $bankAccount['default'] ?? 1) == 0 ? 'checked' : '' ?>>
                                                    <label class="form-check-label" for="default">Set as Default Bank Account</label>
                                                    <small class="form-text text-muted d-block">If checked, this will be your primary bank account. Any other default accounts will be unset.</small>
                                                </div>

                                                <div class="d-flex justify-content-between">
                                                    <button type="submit" class="btn btn-primary"><?= isset($bankAccount) ? 'Update Account' : 'Add Account' ?></button>
                                                    <a href="/userbank" class="btn btn-secondary">Cancel</a>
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
        // Reveal the free-text bank field only when "Other" is chosen.
        function toggleOtherBank(value) {
            var wrap  = document.getElementById('otherBankWrap');
            var other = document.getElementById('bankname_other');
            var isOther = (value === '__other__');
            if (wrap)  { wrap.style.display = isOther ? '' : 'none'; }
            if (other) { other.required = isOther; if (!isOther) { other.value = ''; } }
        }
        </script>

        

        
    </body>

</html>