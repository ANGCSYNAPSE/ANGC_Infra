<!DOCTYPE html>
<html lang="en">
    
<head>
    <meta charset="utf-8" />
    <title><?= isset($rank) ? 'Edit Rank' : 'Create New Rank' ?> | Nivara Grand</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured System To Generate Earnings" name="description" />
    <meta content="Nivara Grand" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    
    <?= view('layouts/_favicon') ?>

    <link href="<?= base_url('assets/libs/select2/css/select2.min.css') ?>" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

    <link href="<?= base_url('assets/css/icons.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/app.min.css') ?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

    <script src="<?= base_url('assets/js/config.js') ?>"></script>

    <style>
        :root {
            --pp-bg: #f0f2f7;
            --pp-surface: #ffffff;
            --pp-border: #e4e8f0;
            --pp-text-primary: #0d1b2a;
            --pp-text-secondary: #5a6a85;
            --pp-text-muted: #8fa0b8;
            --pp-accent: #3b5bdb;
            --pp-accent-light: #eef1fd;
            --pp-accent-hover: #2f4ac2;
            --pp-success: #0a9e6e;
            --pp-success-bg: #e8faf4;
            --pp-warning: #d48806;
            --pp-warning-bg: #fff8e6;
            --pp-danger: #d63031;
            --pp-danger-bg: #fdf0f0;
            --pp-info: #0984e3;
            --pp-info-bg: #e8f4fd;
            --pp-shadow-sm: 0 1px 3px rgba(13,27,42,.06), 0 1px 2px rgba(13,27,42,.04);
            --pp-shadow: 0 4px 16px rgba(13,27,42,.08), 0 1px 4px rgba(13,27,42,.05);
            --pp-shadow-lg: 0 12px 40px rgba(13,27,42,.12), 0 4px 12px rgba(13,27,42,.07);
            --pp-radius: 12px;
            --pp-radius-sm: 8px;
            --pp-radius-xs: 6px;
        }
        body, .content-page { font-family: 'DM Sans', sans-serif !important; background-color: var(--pp-bg) !important; }

        .pp-page-header { display: flex; align-items: flex-start; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-bottom: 28px; padding: 28px 0 0; }
        .pp-page-header .pp-title-group h1 { font-size: 1.55rem; font-weight: 700; color: var(--pp-text-primary); letter-spacing: -0.02em; margin: 0 0 4px; line-height: 1.2; }
        .pp-breadcrumb { display: flex; align-items: center; gap: 6px; font-size: .78rem; color: var(--pp-text-muted); }
        .pp-breadcrumb a { color: var(--pp-text-secondary); text-decoration: none; }
        .pp-breadcrumb a:hover { color: var(--pp-accent); }
        .pp-breadcrumb .pp-bc-sep { opacity: .5; }

        .pp-card { background: var(--pp-surface); border-radius: var(--pp-radius); border: 1px solid var(--pp-border); box-shadow: var(--pp-shadow); overflow: hidden; }
        .pp-card-header { display: flex; align-items: center; justify-content: space-between; padding: 20px 24px 16px; border-bottom: 1px solid var(--pp-border); gap: 12px; flex-wrap: wrap; background: #fafbfd; }
        .pp-card-title { font-size: 1.05rem; font-weight: 700; color: var(--pp-text-primary); display: flex; align-items: center; gap: 10px; letter-spacing: -.01em; }
        .pp-card-title .pp-card-title-icon { width: 36px; height: 36px; border-radius: var(--pp-radius-sm); background: var(--pp-accent-light); color: var(--pp-accent); display: flex; align-items: center; justify-content: center; font-size: 1.1rem; }
        .pp-card-body { padding: 28px 32px; }
        .pp-card-footer { padding: 18px 32px; border-top: 1px solid var(--pp-border); background: #fafbfd; display: flex; justify-content: flex-end; gap: 12px; }

        /* Form Overrides */
        .form-label { font-size: .75rem !important; font-weight: 700 !important; color: var(--pp-text-secondary) !important; text-transform: uppercase !important; letter-spacing: .05em !important; margin-bottom: 6px !important; }
        .form-control, .form-select { border: 1.5px solid var(--pp-border) !important; border-radius: var(--pp-radius-xs) !important; font-size: .875rem !important; font-family: 'DM Sans', sans-serif !important; color: var(--pp-text-primary) !important; padding: 10px 14px !important; transition: border-color .2s, box-shadow .2s !important; background-color: var(--pp-surface) !important; }
        .form-control:focus, .form-select:focus { border-color: var(--pp-accent) !important; box-shadow: 0 0 0 3px rgba(59,91,219,.12) !important; outline: none !important; }
        .form-control::placeholder { color: #aab7c9; font-weight: 400; }

        /* Select2 Overrides */
        .select2-container--bootstrap-5 .select2-selection { border: 1.5px solid var(--pp-border) !important; border-radius: var(--pp-radius-xs) !important; font-size: .875rem !important; padding: 6px 8px !important; min-height: 44px !important; box-shadow: none !important; }
        .select2-container--bootstrap-5.select2-container--focus .select2-selection { border-color: var(--pp-accent) !important; box-shadow: 0 0 0 3px rgba(59,91,219,.12) !important; }
        .select2-container--bootstrap-5 .select2-selection__rendered { color: var(--pp-text-primary) !important; font-weight: 500; }

        /* Buttons */
        .pp-btn { border-radius: var(--pp-radius-xs) !important; font-family: 'DM Sans', sans-serif !important; font-weight: 600 !important; font-size: .875rem !important; padding: 10px 20px !important; transition: all .15s !important; display: inline-flex; align-items: center; justify-content: center; gap: 8px; border: 1px solid transparent; text-decoration: none; cursor: pointer; }
        .pp-btn-primary { background: var(--pp-accent) !important; border-color: var(--pp-accent) !important; color: #fff !important; }
        .pp-btn-primary:hover { background: var(--pp-accent-hover) !important; border-color: var(--pp-accent-hover) !important; box-shadow: 0 4px 10px rgba(59,91,219,.2); }
        .pp-btn-ghost { background: #f0f2f7 !important; border-color: transparent !important; color: var(--pp-text-secondary) !important; }
        .pp-btn-ghost:hover { background: var(--pp-border) !important; color: var(--pp-text-primary) !important; }

        /* Image Preview Box */
        .pp-current-img-box { background: #f7f8fc; border: 1.5px solid var(--pp-border); border-radius: var(--pp-radius-xs); padding: 8px; display: inline-block; margin-top: 8px; }
        .pp-current-img-box img { max-height: 80px; width: auto; border-radius: 4px; }
    </style>
</head>

<body>
    <div id="wrapper">

        <?= view('layouts/topbar'); ?>
        
        <div class="left-side-menu">
            <div class="h-100" data-simplebar>
                <?= view('layouts/sidemenu'); ?>
                <div class="clearfix"></div>
            </div>
        </div>

        <div class="content-page">
            <div class="content">

                <div class="container-fluid">
                    
                    <?php $is_edit = isset($rank); ?>

                    <div class="pp-page-header">
                        <div class="pp-title-group">
                            <h1><?= $is_edit ? 'Edit Rank' : 'Create New Rank' ?></h1>
                            <div class="pp-breadcrumb">
                                <a href="javascript:void(0);">angcINFRA</a>
                                <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                                <a href="<?= base_url('ranks') ?>">Project Ranks</a>
                                <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                                <span><?= $is_edit ? 'Edit Rank' : 'New Rank' ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xl-8 col-lg-10">
                            
                            <div class="pp-card">
                                <div class="pp-card-header">
                                    <div class="pp-card-title">
                                        <div class="pp-card-title-icon"><i class="bi bi-star-fill"></i></div>
                                        Rank Details
                                    </div>
                                </div>
                                
                                <form action="<?= base_url($is_edit ? 'ranks/update/'.$rank->rank_id : 'ranks/store') ?>" method="post" enctype="multipart/form-data">
                                    <?= csrf_field() ?>

                                    <?php if($is_edit): ?>
                                        <input type="hidden" name="_method" value="PUT">
                                    <?php endif; ?>

                                    <div class="pp-card-body">
                                        <div class="row g-4">
                                            
                                            <?php if($projects): ?>
                                            <div class="col-md-12">
                                                <label class="form-label" for="project_id">Select Project</label>
                                                <select class="form-select" id="project_id" name="project_id">
                                                    <?php foreach ($projects as $project): ?>
                                                        <option <?= (($is_edit) && ($project['id'] == $rank->project_id)) ? 'selected' : '' ?> value="<?= $project['id']?>">
                                                            <?= esc($project['project_name']) ?>
                                                        </option>
                                                    <?php endforeach ?>
                                                </select>
                                            </div>
                                            <?php endif; ?>

                                            <div class="col-md-6">
                                                <label for="rank_name" class="form-label">Rank Name</label>
                                                <div class="input-group">
                                                    <span class="input-group-text" style="background:#f7f8fc; border:1.5px solid var(--pp-border); border-right:none;"><i class="bi bi-tag-fill text-muted"></i></span>
                                                    <input type="text" class="form-control" id="rank_name" name="rank_name" placeholder="e.g., General Manager" value="<?= $is_edit ? esc($rank->rank_name) : '' ?>" required>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <label for="rank_value" class="form-label">Rank Value (%)</label>
                                                <div class="input-group">
                                                    <input type="number" class="form-control" id="rank_value" name="rank_value" step="0.01" placeholder="e.g., 10.50" value="<?= $is_edit ? esc($rank->rank_value) : '' ?>" required>
                                                    <span class="input-group-text" style="background:#f7f8fc; border:1.5px solid var(--pp-border); border-left:none;"><i class="bi bi-percent text-muted"></i></span>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <label for="rank_inr_value" class="form-label">Rank Value (INR)</label>
                                                <div class="input-group">
                                                    <span class="input-group-text" style="background:#f7f8fc; border:1.5px solid var(--pp-border); border-right:none; font-family:'DM Mono';">₹</span>
                                                    <input type="text" class="form-control" id="rank_inr_value" name="rank_inr_value" placeholder="e.g., 270000" value="<?= $is_edit ? esc($rank->rank_inr_value) : '' ?>" required onkeypress="return isNumberKey(event)">
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <label for="weekleg_min_value" class="form-label">30% Min Value (INR)</label>
                                                <div class="input-group">
                                                    <span class="input-group-text" style="background:#f7f8fc; border:1.5px solid var(--pp-border); border-right:none; font-family:'DM Mono';">₹</span>
                                                    <input type="text" class="form-control" id="weekleg_min_value" name="weekleg_min_value" placeholder="e.g., 81000" value="<?= $is_edit ? esc($rank->weekleg_min_value) : '' ?>" required onkeypress="return isNumberKey(event)">
                                                </div>
                                            </div>

                                            <div class="col-md-7">
                                                <label for="rewards" class="form-label">Reward Description</label>
                                                <input type="text" class="form-control" id="rewards" name="rewards" placeholder="e.g., Dubai Trip, Apple MacBook Pro" value="<?= $is_edit ? esc($rank->rewards) : '' ?>" required>
                                            </div>

                                            <div class="col-md-5">
                                                <label for="award_in_inr" class="form-label">Award Value (INR)</label>
                                                <div class="input-group">
                                                    <span class="input-group-text" style="background:#f7f8fc; border:1.5px solid var(--pp-border); border-right:none; font-family:'DM Mono';">₹</span>
                                                    <input type="text" class="form-control" id="award_in_inr" name="award_in_inr" placeholder="e.g., 150000" value="<?= $is_edit ? esc($rank->award_in_inr) : '' ?>" required onkeypress="return isNumberKey(event)">
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <label for="reward_pic" class="form-label">Reward Image</label>
                                                <input type="file" class="form-control" id="reward_pic" name="reward_pic" accept="image/*">
                                                
                                                <?php if($is_edit && !empty($rank->reward_pic)): ?>
                                                    <div class="mt-2">
                                                        <div style="font-size:.7rem; color:var(--pp-text-muted); text-transform:uppercase; letter-spacing:.05em; margin-bottom:4px;">Current Image</div>
                                                        <div class="pp-current-img-box">
                                                            <img src="<?= htmlspecialchars($rank->reward_pic) ?>" alt="Current Reward Image">
                                                        </div>
                                                    </div>
                                                <?php endif; ?>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="pp-card-footer">
                                        <a href="<?= base_url('ranks') ?>" class="pp-btn pp-btn-ghost">Cancel</a>
                                        <button type="submit" class="pp-btn pp-btn-primary">
                                            <i class="bi bi-floppy-fill"></i> <?= $is_edit ? 'Update Rank' : 'Save New Rank' ?>
                                        </button>
                                    </div>
                                </form>
                            </div>
                         </div>
                    </div>
                    
                </div> </div> <?= view('layouts/footer.php') ?>

        </div>
    </div>
    <?= view('layouts/offcanvas.php') ?>

    <script src="<?= site_url('assets/js/vendor.min.js') ?>"></script>
    <script src="<?= site_url('assets/libs/select2/js/select2.min.js') ?>"></script>

    <script src="<?= site_url('assets/js/app.js') ?>"></script>
    <script>
        "use strict";
        $(document).ready(function() {
            // Initialize Select2
            $('#project_id').select2({
                theme: "bootstrap-5",
                width: '100%'
            });
        });

        // Restrict input to numbers only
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