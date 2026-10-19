<?php
// Function for Indian Currency Formatting
function moneyFormatIndia($num) {
    $explrestunits = "" ;
    if(strlen((string)$num) > 3) {
        $lastthree = substr((string)$num, strlen((string)$num)-3, strlen((string)$num));
        $restunits = substr((string)$num, 0, strlen((string)$num)-3); // extracts the last three digits
        $restunits = (strlen($restunits)%2 == 1)?"0".$restunits:$restunits; // explodes the remaining digits in 2's formats, adds a zero in the beginning to maintain the 2's grouping.
        $expunit = str_split($restunits, 2);
        for($i=0; $i<sizeof($expunit); $i++) {
            // creates each of the 2's group and adds a comma to the end
            if($i==0) {
                $explrestunits .= (int)$expunit[$i].","; // if is first value , convert into integer
            } else {
                $explrestunits .= $expunit[$i].",";
            }
        }
        $thecash = $explrestunits.$lastthree;
    } else {
        $thecash = $num;
    }
    return $thecash; // writes the final format where $currency is the currency symbol.
}
?>

<?= view('layouts/header'); ?>

    <link href="<?= base_url('assets/libs/select2/css/select2.min.css') ?>" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    
    <link href="<?= base_url('assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/datatables.net-select-bs4/css/select.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    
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
        
        .pp-header-actions { display: flex; align-items: center; gap: 10px; }

        .pp-card { background: var(--pp-surface); border-radius: var(--pp-radius); border: 1px solid var(--pp-border); box-shadow: var(--pp-shadow); overflow: hidden; }
        .pp-card-header { display: flex; align-items: center; justify-content: space-between; padding: 20px 24px 16px; border-bottom: 1px solid var(--pp-border); gap: 12px; flex-wrap: wrap; }
        .pp-card-title { font-size: 1rem; font-weight: 700; color: var(--pp-text-primary); display: flex; align-items: center; gap: 9px; letter-spacing: -.01em; }
        .pp-card-title .pp-card-title-icon { width: 34px; height: 34px; border-radius: var(--pp-radius-sm); background: var(--pp-accent-light); color: var(--pp-accent); display: flex; align-items: center; justify-content: center; font-size: 1rem; }
        .pp-card-body { padding: 0; }

        #rankTable { width: 100% !important; border-collapse: separate !important; border-spacing: 0 !important; font-size: .875rem; }
        #rankTable thead tr th { background: #f7f8fc !important; color: var(--pp-text-secondary) !important; font-size: .7rem !important; font-weight: 600 !important; text-transform: uppercase !important; letter-spacing: .07em !important; padding: 13px 16px !important; border: none !important; border-bottom: 2px solid var(--pp-border) !important; white-space: nowrap; }
        #rankTable tbody tr { transition: background .15s; }
        #rankTable tbody tr:hover td { background: #f7f9ff !important; }
        #rankTable tbody tr td { padding: 13px 16px !important; border: none !important; border-bottom: 1px solid var(--pp-border) !important; color: var(--pp-text-primary); vertical-align: middle; }
        #rankTable tbody tr:last-child td { border-bottom: none !important; }

        .pp-user-name { font-weight: 600; color: var(--pp-text-primary); font-size: .875rem; }
        .pp-mobile-mono { font-size: .82rem; color: var(--pp-text-primary); font-family: 'DM Mono', monospace; font-weight: 500; }
        
        .pp-status-badge { display: inline-flex; align-items: center; gap: 5px; font-size: .72rem; font-weight: 600; padding: 5px 12px; border-radius: 20px; white-space: nowrap; }
        .pp-status-badge.primary  { background: var(--pp-accent-light); color: var(--pp-accent); }

        /* Project segmented control — sits in the card header, one ladder per segment */
        .pp-seg { display: inline-flex; align-items: center; gap: 2px; background: var(--pp-bg); border: 1px solid var(--pp-border); border-radius: var(--pp-radius-sm); padding: 3px; flex-wrap: wrap; }
        .pp-seg-btn { display: inline-flex; align-items: center; gap: 7px; font-family: 'DM Sans', sans-serif; font-size: .78rem; font-weight: 600; line-height: 1; color: var(--pp-text-secondary); background: transparent; border: 0; border-radius: var(--pp-radius-xs); padding: 8px 13px; cursor: pointer; transition: color .15s, background .15s, box-shadow .15s; white-space: nowrap; }
        .pp-seg-btn:hover { color: var(--pp-text-primary); }
        .pp-seg-btn.is-active { background: var(--pp-surface); color: var(--pp-accent); box-shadow: var(--pp-shadow-sm); }
        .pp-seg-count { font-family: 'DM Mono', monospace; font-size: .68rem; font-weight: 500; color: var(--pp-text-muted); }
        .pp-seg-btn.is-active .pp-seg-count { color: var(--pp-accent); opacity: .75; }
        .pp-seg-btn:focus-visible { outline: 2px solid var(--pp-accent); outline-offset: 1px; }
        @media (max-width: 575.98px) { .pp-seg { width: 100%; } .pp-seg-btn { flex: 1; justify-content: center; } }

        .pp-reward-img { height: 44px; width: auto; max-width: 120px; border-radius: var(--pp-radius-xs); border: 1px solid var(--pp-border); background: #fff; padding: 2px; object-fit: contain; }

        .pp-actions { display: flex; align-items: center; gap: 6px; }
        .pp-btn-action { width: 34px; height: 34px; border-radius: var(--pp-radius-xs); border: 1px solid transparent; display: inline-flex; align-items: center; justify-content: center; font-size: .9rem; cursor: pointer; transition: all .15s; text-decoration: none; background: none; }
        .pp-btn-action:hover { transform: translateY(-1px); box-shadow: 0 4px 10px rgba(0,0,0,.12); }
        .pp-btn-action.edit { background: var(--pp-accent-light); color: var(--pp-accent); border-color: #c8d5fb; }
        .pp-btn-action.edit:hover { background: var(--pp-accent); color: #fff; }

        .pp-btn { border-radius: var(--pp-radius-xs) !important; font-family: 'DM Sans', sans-serif !important; font-weight: 600 !important; font-size: .85rem !important; padding: 9px 18px !important; transition: all .15s !important; display: inline-flex; align-items: center; gap: 6px; border: 1px solid transparent; text-decoration: none;}
        .pp-btn-primary { background: var(--pp-accent) !important; border-color: var(--pp-accent) !important; color: #fff !important; }
        .pp-btn-primary:hover { background: var(--pp-accent-hover) !important; border-color: var(--pp-accent-hover) !important; color: #fff !important; }

        /* DataTables overrides */
        .dataTables_wrapper .dataTables_filter input { border: 1.5px solid var(--pp-border) !important; border-radius: var(--pp-radius-xs) !important; padding: 6px 12px 6px 34px !important; font-size: .825rem !important; font-family: 'DM Sans', sans-serif !important; outline: none !important; background: #f7f8fc url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%238fa0b8' stroke-width='2.5'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cpath d='m21 21-4.35-4.35'/%3E%3C/svg%3E") no-repeat 10px center !important; transition: border-color .2s, box-shadow .2s !important; }
        .dataTables_wrapper .dataTables_filter input:focus { border-color: var(--pp-accent) !important; box-shadow: 0 0 0 3px rgba(59,91,219,.12) !important; }
        .dataTables_wrapper .dataTables_filter label { font-size: .825rem; color: var(--pp-text-secondary); }
        .dataTables_wrapper .dataTables_length select { border: 1.5px solid var(--pp-border) !important; border-radius: var(--pp-radius-xs) !important; padding: 5px 28px 5px 10px !important; font-size: .825rem !important; font-family: 'DM Sans', sans-serif !important; }
        .dataTables_wrapper .dataTables_length label { font-size: .825rem; color: var(--pp-text-secondary); }
        .dataTables_wrapper .dataTables_info { font-size: .8rem; color: var(--pp-text-muted); }
        .dataTables_wrapper .dataTables_paginate .paginate_button { border-radius: var(--pp-radius-xs) !important; font-size: .8rem !important; font-family: 'DM Sans', sans-serif !important; color: var(--pp-text-secondary) !important; padding: 4px 10px !important; }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover { background: var(--pp-accent) !important; border-color: var(--pp-accent) !important; color: #fff !important; }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover:not(.current) { background: var(--pp-accent-light) !important; border-color: transparent !important; color: var(--pp-accent) !important; }
        div.dt-buttons { margin-bottom: 0; }
        .dt-buttons .dt-button { background: var(--pp-surface) !important; border: 1.5px solid var(--pp-border) !important; border-radius: var(--pp-radius-xs) !important; color: var(--pp-text-secondary) !important; font-size: .8rem !important; font-family: 'DM Sans', sans-serif !important; padding: 6px 14px !important; box-shadow: none !important; transition: all .15s !important; }
        .dt-buttons .dt-button:hover { background: var(--pp-accent-light) !important; border-color: var(--pp-accent) !important; color: var(--pp-accent) !important; }

        #rankTable_wrapper { border-radius: 0 0 var(--pp-radius) var(--pp-radius); }
        #pp-dt-toolbar { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; padding: 14px 20px; border-bottom: 1px solid var(--pp-border); background: #fafbfd; }
        #pp-dt-toolbar-left  { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        #pp-dt-toolbar-right { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
        #pp-dt-toolbar .dataTables_length { margin: 0; }
        #pp-dt-toolbar .dataTables_length label { display: flex; align-items: center; gap: 6px; font-size: .8rem; color: var(--pp-text-secondary); margin: 0; white-space: nowrap; }
        #pp-dt-toolbar .dataTables_filter { margin: 0; }
        #pp-dt-toolbar .dataTables_filter label { display: flex; align-items: center; gap: 6px; font-size: .8rem; color: var(--pp-text-secondary); margin: 0; }
        #pp-dt-footer { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; padding: 12px 20px; border-top: 1px solid var(--pp-border); background: #fafbfd; border-radius: 0 0 var(--pp-radius) var(--pp-radius); }
        #pp-dt-footer .dataTables_info { font-size: .8rem; color: var(--pp-text-muted); margin: 0; }
        #pp-dt-footer .dataTables_paginate { margin: 0; }
        .dataTables_wrapper > .row { display: none !important; }
        #pp-dt-toolbar, #pp-dt-footer { display: flex !important; }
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
                    
                    <div class="pp-page-header">
                        <div class="pp-title-group">
                            <h1>Ranks Management</h1>
                            <div class="pp-breadcrumb">
                                <a href="javascript:void(0);">angcINFRA</a>
                                <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                                <a href="javascript:void(0);">Pages</a>
                                <span class="pp-bc-sep"><i class="bi bi-chevron-right" style="font-size:.65rem;"></i></span>
                                <span>Project Ranks</span>
                            </div>
                        </div>
                        <div class="pp-header-actions">
                            <a href="<?= base_url('ranks/create') ?>" class="pp-btn pp-btn-primary">
                                <i class="bi bi-plus-lg"></i> Add New Rank
                            </a>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            
                            <?php if(session()->getFlashdata('success')):?>
                                <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius:var(--pp-radius-sm); border:none; background:var(--pp-success-bg); color:var(--pp-success);">
                                    <i class="bi bi-check-circle-fill me-2"></i><?= session()->getFlashdata('success') ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php endif;?>
                            <?php if(session()->getFlashdata('error')):?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius:var(--pp-radius-sm); border:none; background:var(--pp-danger-bg); color:var(--pp-danger);">
                                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= session()->getFlashdata('error') ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php endif;?>

                            <div class="pp-card">
                                <div class="pp-card-header">
                                    <div class="pp-card-title">
                                        <div class="pp-card-title-icon"><i class="bi bi-star-fill"></i></div>
                                        View All Ranks
                                    </div>
                                </div>
                                <div class="pp-card-body">
                                    <table id="rankTable" class="table" width="100%">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Rank Name</th>
                                                <th>Rank Value (%)</th>
                                                <th>Rank INR Value</th>
                                                <!-- <th>30% Min Value</th>
                                                <th>Rank Rewards</th>
                                                <th>Reward Value</th>
                                                <th>Rewards Pic</th> -->
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if ($ranks): ?>
                                                <?php $i = 1; foreach ($ranks as $rank): ?>
                                                    <?php 
                                                        $amount = moneyFormatIndia( $rank->rank_inr_value );
                                                        $thirty = moneyFormatIndia( $rank->weekleg_min_value );
                                                    ?>
                                                    <tr>
                                                        <td><span style="font-size:.75rem;color:var(--pp-text-muted);font-family:'DM Mono',monospace;"><?= $i ?></span></td>
                                                        <td><span class="pp-status-badge primary"><?= esc($rank->rank_name) ?></span></td>
                                                        
                                                        <td data-order="<?= esc($rank->rank_value) ?>"><span class="pp-mobile-mono"><?= esc($rank->rank_value) ?>%</span></td>
                                                        
                                                        <td data-order="<?= esc($rank->rank_inr_value) ?>"><span class="pp-mobile-mono">₹<?= $amount ?></span></td>
                                                        <!-- <td data-order="<?= esc($rank->weekleg_min_value) ?>"><span class="pp-mobile-mono">₹<?= $thirty ?></span></td>
                                                        
                                                        <td><span style="font-size:.85rem; color:var(--pp-text-secondary);"><?= esc($rank->rewards) ?></span></td>
                                                        
                                                        <td data-order="<?= esc($rank->award_in_inr) ?>"><span class="pp-mobile-mono">₹<?= moneyFormatIndia( $rank->award_in_inr ) ?></span></td>
                                                        
                                                        <td><img src="<?= htmlspecialchars($rank->reward_pic) ?>" alt="Image" class="pp-reward-img"></td> -->
                                                        <td>
                                                            <div class="pp-actions">
                                                                <a href="<?= base_url('ranks/edit/'.$rank->rank_id) ?>" class="pp-btn-action edit" title="Edit Rank">
                                                                    <i class="bi bi-pencil-fill"></i>
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <?php $i++; ?>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>
                    
                </div> </div> <?= view('layouts/footer.php') ?>

        </div>

    </div>
    <?= view('layouts/offcanvas.php') ?>

    <script src="<?= site_url('assets/js/vendor.min.js') ?>"></script>
    <script src="<?= site_url('assets/libs/select2/js/select2.min.js') ?>"></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="<?= base_url('assets/libs/datatables.net/js/jquery.dataTables.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js') ?>"></script>
    <!-- Required by the Excel button: buttons.html5 silently drops `excelHtml5`
         when JSZip is missing, so the button never renders and logs nothing.
         Same CDN the other export screens use (income/*, payments/*). -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="<?= base_url('assets/libs/datatables.net-buttons/js/buttons.html5.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-buttons/js/buttons.flash.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-buttons/js/buttons.print.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-keytable/js/dataTables.keyTable.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-select/js/dataTables.select.min.js') ?>"></script>

    <script src="<?= site_url('assets/js/app.js') ?>"></script>

    <script>
        "use strict";

        $(document).ready(function() {
            var rankTable = $('#rankTable').DataTable({
                lengthMenu: [[25, 50, 100, -1], [25, 50, 100, "All"]],
                pageLength: 25,
                responsive: true,
                order: [[2, 'asc']],
                dom:
                    '<"#pp-dt-toolbar"' +
                        '<"#pp-dt-toolbar-left"Bl>' +
                        '<"#pp-dt-toolbar-right"f>' +
                    '>' +
                    'rt' +
                    '<"#pp-dt-footer"' +
                        '<"#pp-dt-footer-info"i>' +
                        '<"#pp-dt-footer-paging"p>' +
                    '>',
                buttons: [
                    { extend: 'excel', text: '<i class="bi bi-file-earmark-spreadsheet me-1"></i> Excel', className: 'dt-button' },
                    { extend: 'print', text: '<i class="bi bi-printer me-1"></i> Print',                  className: 'dt-button' }
                ],
                columnDefs: [
                    { "orderable": false, "targets": [4] }  // Disable sorting for Actions
                ],
                language: {
                    emptyTable: "No ranks found.",
                    zeroRecords: "No matching records found."
                }
            });

            // Renumber the "#" column to follow the displayed (sorted/paged) order
            rankTable.on('order.dt search.dt draw.dt', function () {
                rankTable.column(0, { search: 'applied', order: 'applied' }).nodes().each(function (cell, i) {
                    var span = cell.querySelector('span');
                    if (span) { span.textContent = i + 1; }
                });
            }).draw();
        });
    </script>

</body>
</html>