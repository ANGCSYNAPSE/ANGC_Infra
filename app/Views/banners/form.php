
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
                                <h4 class="page-title">Project Banners</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">ANGC Infra</a></li>
                                        <li class="breadcrumb-item active">Manage Project Banners</li>
                                    </ol>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">

                            <div class="container py-4">
                                <div class="card shadow-lg border-0">
                                    <div class="card-header bg-primary text-white">
                                        <h3 class="card-title mb-0 bg-primary"><?= esc($title) ?></h3>
                                    </div>
                                    <div class="card-body">
                                        
                                        <!-- Alerts for validation errors -->
                                        <?= $alerts ?? '' ?>
                                        <?php if (session('errors')): ?>
                                            <div class="alert alert-danger">
                                                <ul class="mb-0">
                                                    <?php foreach (session('errors') as $error): ?>
                                                        <li><?= esc($error) ?></li>
                                                    <?php endforeach ?>
                                                </ul>
                                            </div>
                                        <?php endif; ?>

                                        <?php 
                                        $isEdit = !empty($banner['id']);
                                        $formAction = url_to('BannerController::store');
                                        ?>

                                        <form action="<?= $formAction ?>" method="post" enctype="multipart/form-data">
                                            <?= csrf_field() ?>
                                            
                                            <?php if ($isEdit): ?>
                                                <input type="hidden" name="id" value="<?= esc($banner['id']) ?>">
                                            <?php endif; ?>

                                            <div class="row g-4">
                                                
                                                <!-- Title -->
                                                <div class="col-md-6">
                                                    <label for="title" class="form-label">Title (Internal Use) <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" id="title" name="title" 
                                                        value="<?= set_value('title', $banner['title'] ?? '') ?>" required>
                                                </div>

                                                <!-- Display Order -->
                                                <div class="col-md-6">
                                                    <label for="display_order" class="form-label">Display Order <span class="text-danger">*</span></label>
                                                    <input type="number" class="form-control" id="display_order" name="display_order" 
                                                        value="<?= set_value('display_order', $banner['display_order'] ?? 0) ?>" required>
                                                    <div class="form-text">Banners with lower numbers display first.</div>
                                                </div>
                                                
                                                <!-- Heading (Content Over Banner) -->
                                                <div class="col-12">
                                                    <label for="heading" class="form-label">Heading (Displayed on Banner)</label>
                                                    <input type="text" class="form-control" id="heading" name="heading" 
                                                        value="<?= set_value('heading', $banner['heading'] ?? '') ?>" maxlength="50">
                                                    <div class="form-text">Maximum 50 characters, typically a short headline.</div>
                                                </div>

                                                <!-- Content (Displayed over Banner) -->
                                                <div class="col-12">
                                                    <label for="content" class="form-label">Content/Body Text</label>
                                                    <textarea class="form-control" id="content" name="content" rows="3" maxlength="150"><?= set_value('content', $banner['content'] ?? '') ?></textarea>
                                                    <div class="form-text">Maximum 150 characters, suitable for a brief description.</div>
                                                </div>

                                                <!-- Link URL -->
                                                <div class="col-md-6">
                                                    <label for="link_url" class="form-label">Link URL (Optional)</label>
                                                    <input type="url" class="form-control" id="link_url" name="link_url" 
                                                        value="<?= set_value('link_url', $banner['link_url'] ?? '') ?>" placeholder="https://example.com/page">
                                                </div>
                                                
                                                <!-- Is Active -->
                                                <div class="col-md-6">
                                                    <label for="is_active" class="form-label">Status <span class="text-danger">*</span></label>
                                                    <?php $isActive = set_value('is_active', $banner['is_active'] ?? 0); ?>
                                                    <select class="form-select" id="is_active" name="is_active" required>
                                                        <option value="1" <?= $isActive == 1 ? 'selected' : '' ?>>Active</option>
                                                        <option value="0" <?= $isActive == 0 ? 'selected' : '' ?>>Inactive</option>
                                                    </select>
                                                </div>

                                                <!-- Banner Image Upload -->
                                                <div class="col-12">
                                                    <label for="image_file" class="form-label">Banner Image (Max 2MB, JPG/PNG)</label>
                                                    <?php if ($isEdit && !empty($banner['image_path'])): ?>
                                                        <div class="alert alert-success d-flex align-items-center p-2 mb-2" role="alert">
                                                            <i class="bi bi-check-circle-fill me-2"></i> Current Image: 
                                                            <a href="<?= base_url($banner['image_path']) ?>" target="_blank" class="ms-1 text-decoration-underline">View</a>.
                                                            Upload a new file to replace it.
                                                        </div>
                                                    <?php endif; ?>
                                                    <input type="file" class="form-control" id="image_file" name="image_file" accept="image/jpeg,image/png" <?= $isEdit && !empty($banner['image_path']) ? '' : 'required' ?>>
                                                </div>
                                                
                                                <!-- Submit Button -->
                                                <div class="col-12 pt-3">
                                                    <button type="submit" class="btn btn-success me-2 shadow-sm">
                                                        <i class="bi bi-save me-2"></i> <?= $isEdit ? 'Update Banner' : 'Create Banner' ?>
                                                    </button>
                                                    <a href="<?= url_to('BannerController::index') ?>" class="btn btn-outline-secondary">
                                                        <i class="bi bi-arrow-left me-2"></i> Cancel
                                                    </a>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->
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