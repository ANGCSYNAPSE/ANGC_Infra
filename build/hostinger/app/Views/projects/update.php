<?= view('layouts/header'); ?>

    <!-- plugins -->
    <link href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css')?>" rel="stylesheet" type="text/css" />
    <!-- Plugins css -->
    <link href="<?= base_url('assets/libs/select2/css/select2.min.css') ?>" rel="stylesheet" type="text/css" />
        <link href="<?= base_url('assets/libs/multiselect/css/multi-select.css') ?>" rel="stylesheet" type="text/css" />

    <link href="<?= base_url('assets/libs/quill/quill.core.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/quill/quill.bubble.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/quill/quill.snow.css') ?>" rel="stylesheet" type="text/css" />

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

                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <h4 class="page-title">Projects</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">ANGC Infra</a></li>
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                                        <li class="breadcrumb-item active">Update Project</li>
                                    </ol>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->
                    
                    <?php 
                        $uv = esc(session()->get('verified'));
                        
                    if (strtolower(esc(session()->get('role_name'))) == 'admin') {
                        // Pass the extracted variables to the sub-view
                        echo view('projects/createform', [
                            'project' => $project,
                            'khasras' => $khasras,
                            'houseTypes' => $houseTypes ?? [],
                            'priceSlabs' => $priceSlabs ?? [],
                            'tiers'   => $tiers
                        ]);
                    }else if ((strtolower(esc(session()->get('role_name'))) == 'user')){ 
                        echo view('layouts/dashboard'); 
                    } ?> 

                </div> <!-- container -->

            </div> <!-- content -->

            <!-- Footer -->
            <?= view('layouts/adminfooter.php') ?>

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


        //initializing Custom Select
        Components.prototype.initCustomSelect = function() {
            $('[data-plugin="customselect"]').select2();
        }

                /** * 2. Initialize Quill Editor for Project Description
         * We initialize '#proj-description' directly as it is the primary container 
         * in your theme logic.
         */
        var editorElement = document.getElementById('proj-description');
        if (editorElement) {
            var quill = new Quill('#proj-description', {
                theme: 'snow',
                placeholder: editorElement.dataset.placeholder || '',
                modules: {
                    'toolbar': [
                        [{ 'font': [] }, { 'size': [] }], 
                        ['bold', 'italic', 'underline', 'strike'], 
                        [{ 'color': [] }, { 'background': [] }], 
                        [{ 'script': 'super' }, { 'script': 'sub' }], 
                        [{ 'header': [false, 1, 2, 3, 4, 5, 6] }, 'blockquote', 'code-block'], 
                        [{ 'list': 'ordered' }, { 'list': 'bullet' }, { 'indent': '-1' }, { 'indent': '+1' }], 
                        ['direction', { 'align': [] }],  
                        ['clean']
                    ]
                }
            });

            // 3. Handle Form Submission: Sync Quill HTML content to the hidden input
            var projectForm = document.getElementById('projectForm');
            var hiddenDescription = document.getElementById('description');

            if (projectForm && hiddenDescription) {
                projectForm.addEventListener('submit', function(event) {
                    // Transfer data from Quill to the hidden input
                    // An untouched editor reports "<p><br></p>"; save empty as empty.
                    hiddenDescription.value = quill.getText().trim() === '' ? '' : quill.root.innerHTML;
                });
            }
        }
    </script>

</body>


</html>