<?= view('layouts/header'); ?>

    <!-- plugins -->
    <link href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css')?>" rel="stylesheet" type="text/css" />
    <!-- Plugins css -->
    <link href="<?= base_url('assets/libs/select2/css/select2.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/libs/multiselect/css/multi-select.css') ?>" rel="stylesheet" type="text/css" />

    <!-- Icons CSS -->
    <link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />

    <!-- App CSS -->
    <link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
    
    <!-- DM Sans & DM Mono Fonts (matching list.php) -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

    <style>
        /* CSS specifically scoped for the embedded tree */
        .tree-wrapper {
            display: flex;
            align-items: flex-start; /* Fixes the top cutoff bug */
            min-width: max-content;
            min-height: max-content;
            padding: 3rem;
        }

        .tree {
            margin: 0 auto; /* Centers the tree horizontally */
        }
        
        .tree > ul {
            padding-top: 0; /* Removes extra space above root node */
        }
        
        .tree > ul::before {
            display: none; /* Removes the stray line above the root node */
        }

        .tree ul {
            padding-top: 20px;
            position: relative;
            display: flex;
            justify-content: center;
            padding-left: 0;
            margin: 0;
            transition: all 0.3s ease;
        }

        .tree li {
            text-align: center;
            list-style-type: none;
            position: relative;
            padding: 20px 10px 0 10px;
            transition: all 0.3s ease;
        }

        .tree li::before, .tree li::after {
            content: '';
            position: absolute; 
            top: 0; 
            right: 50%;
            border-top: 2px solid #cbd5e1;
            width: 50%; 
            height: 20px;
        }
        
        .tree li::after {
            right: auto; 
            left: 50%;
            border-left: 2px solid #cbd5e1;
        }

        .tree li:only-child::after, .tree li:only-child::before { display: none; }
        .tree li:only-child { padding-top: 0; }
        .tree li:first-child::before, .tree li:last-child::after { border: 0 none; }
        .tree li:last-child::before {
            border-right: 2px solid #cbd5e1;
            border-top-right-radius: 5px;
        }
        .tree li:first-child::after {
            border-top-left-radius: 5px;
        }

        .tree ul::before {
            content: '';
            position: absolute; 
            top: 0; 
            left: 50%;
            border-left: 2px solid #cbd5e1;
            width: 0; 
            height: 20px;
            transform: translateX(-50%);
        }

        .node-card {
            display: inline-block;
            position: relative;
            transition: all 0.2s;
            z-index: 10;
            cursor: pointer;
        }

        .node-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
            border-color: #f45d3d !important;
        }

        .canvas-container::-webkit-scrollbar { width: 8px; height: 8px; }
        .canvas-container::-webkit-scrollbar-track { background: #f8f9fa; border-radius: 4px; }
        .canvas-container::-webkit-scrollbar-thumb { background: #ced4da; border-radius: 4px; }
        .canvas-container::-webkit-scrollbar-thumb:hover { background: #adb5bd; }

        /* ==============================================================
           Modal UI Variables & Styles (Matched from list.php)
           ============================================================== */
        :root {
            --pp-bg: #f0f2f7;
            --pp-surface: #ffffff;
            --pp-border: #e4e8f0;
            --pp-text-primary: #0d1b2a;
            --pp-text-secondary: #5a6a85;
            --pp-text-muted: #8fa0b8;
            --pp-accent: #f45d3d;
            --pp-accent-light: #eef1fd;
            --pp-accent-hover: #2f4ac2;
            --pp-success: #43a88f;
            --pp-success-bg: #e8faf4;
            --pp-warning: #e2b84d;
            --pp-warning-bg: #fbf3dd;
            --pp-danger: #dd5c7a;
            --pp-danger-bg: #fdf0f0;
            --pp-info: #555555;
            --pp-info-bg: #e8f4fd;
            --pp-shadow-sm: 0 1px 3px rgba(13,27,42,.06), 0 1px 2px rgba(13,27,42,.04);
            --pp-shadow: 0 4px 16px rgba(13,27,42,.08), 0 1px 4px rgba(13,27,42,.05);
            --pp-shadow-lg: 0 12px 40px rgba(13,27,42,.12), 0 4px 12px rgba(13,27,42,.07);
            --pp-radius: 12px;
            --pp-radius-sm: 8px;
            --pp-radius-xs: 6px;
        }

        .pp-modal .modal-content { border: none !important; border-radius: 16px !important; overflow: hidden; box-shadow: var(--pp-shadow-lg) !important; font-family: 'DM Sans', sans-serif !important; }
        .pp-modal .modal-header { padding: 20px 24px 16px !important; border-bottom: 1px solid var(--pp-border) !important; background: #fafbfd; }
        .pp-modal .modal-title { font-size: 1rem !important; font-weight: 700 !important; color: var(--pp-text-primary) !important; display: flex; align-items: center; gap: 8px; margin: 0;}
        .pp-modal .modal-body { padding: 24px !important; }
        .pp-modal .modal-footer { padding: 14px 24px 20px !important; border-top: 1px solid var(--pp-border) !important; gap: 8px !important; background: #fafbfd; }

        .pp-user-summary { background: var(--pp-accent-light); border: 1px solid #c8d5fb; border-radius: var(--pp-radius-sm); padding: 16px 20px; margin-bottom: 4px; }
        .pp-user-summary.bg-white { background: #fff !important; border-color: var(--pp-border) !important; }
        .pp-user-summary .pp-summary-item small { font-size: .68rem; font-weight: 600; text-transform: uppercase; letter-spacing: .05em; color: var(--pp-text-muted); display: block; margin-bottom: 3px; }
        .pp-user-summary .pp-summary-item span { font-size: .875rem; font-weight: 600; color: var(--pp-text-primary); word-break: break-all; }
        .pp-user-summary .pp-summary-item span.mono { font-family: 'DM Mono', monospace; font-weight: 500; color: var(--pp-accent); }

        .pp-form-section-label { font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: var(--pp-text-muted); margin: 20px 0 12px; display: flex; align-items: center; gap: 8px; }
        .pp-form-section-label::after { content: ''; flex: 1; height: 1px; background: var(--pp-border); }

        .pp-btn { border-radius: var(--pp-radius-xs) !important; font-family: 'DM Sans', sans-serif !important; font-weight: 600 !important; font-size: .85rem !important; padding: 9px 18px !important; transition: all .15s !important; }
        .pp-btn-ghost   { background: #f0f2f7 !important; border-color: transparent !important; color: var(--pp-text-secondary) !important; }
        .pp-btn-ghost:hover { background: var(--pp-border) !important; }
        .pp-btn-primary { background: var(--pp-accent) !important; border-color: var(--pp-accent) !important; color: #fff !important; }
        .pp-btn-primary:hover { background: var(--pp-accent-hover) !important; border-color: var(--pp-accent-hover) !important; }

        #canvas-container.canvas-container { overflow:auto !important; min-width:0; min-height:0; cursor:grab; scrollbar-width:none; -ms-overflow-style:none; touch-action:pan-x pan-y; }
        #canvas-container.canvas-container::-webkit-scrollbar { display:none; width:0; height:0; }
        #canvas-container .tree-wrapper { width:max-content; min-width:100%; box-sizing:border-box; }
        #canvas-container.is-panning, #canvas-container.is-panning * { cursor:grabbing !important; user-select:none; }
    </style>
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
                                <h4 class="page-title">User Tree View</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">ANGC Infra</a></li>
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Team</a></li>
                                        <li class="breadcrumb-item active">User Tree View</li>
                                    </ol>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->
                    
                    <?php 
                        $uv = esc(session()->get('verified'));
                        $uarray = [3,4,6,7];
                    if (in_array($uv, $uarray)) { ?>
                        <!------------------------------------- Team Tree View ---------------------------------------------->
                        <!-- Embeddable Wrapper - Controls height and keeps it isolated from your main layout -->
                        <div class="tree-container-wrapper d-flex flex-column bg-light border rounded-3 overflow-hidden shadow-sm position-relative text-dark" style="height: 75vh; min-height: 600px; width: 100%;">

                            <!-- Component Header -->
                            <header class="bg-white border-bottom px-4 py-3 d-flex flex-wrap justify-content-between align-items-center shadow-sm" style="z-index: 20;">
                                <div class="mb-2 mb-sm-0">
                                    <h2 class="h5 fw-bold text-dark d-flex align-items-center gap-2 m-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="text-primary" style="width: 20px; height: 20px;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                        Team Visualizer
                                    </h2>
                                    <p class="text-muted small m-0" id="current-view-text">Loading...</p>
                                </div>
                                <div class="d-flex gap-2" id="tree-controls">
                                    <!-- Buttons dynamically populated by JS -->
                                </div>
                            </header>

                            <!-- Canvas area for the tree -->
                            <main class="flex-grow-1 overflow-auto canvas-container position-relative" id="canvas-container" tabindex="0" aria-label="Team tree. Drag or scroll to explore your team.">
                                <div class="tree-wrapper">
                                    <div class="tree" id="tree-root">
                                        <div class="d-flex flex-column align-items-center justify-content-center p-5 text-muted h-100 mt-5">
                                            <div class="spinner-border text-primary mb-3" role="status" style="width: 2.5rem; height: 2.5rem;">
                                                <span class="visually-hidden">Loading...</span>
                                            </div>
                                            <p>Loading Network Data...</p>
                                        </div>
                                    </div>
                                </div>
                            </main>
                        </div>
                        <!------------------------------------- Team Tree View Ends ---------------------------------------------->

                        <!-- User Details Modal (List.php UI Version) -->
                        <div class="modal fade pp-modal" id="userDetailsModal" tabindex="-1" aria-labelledby="userDetailsModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="userDetailsModalLabel">
                                            <div style="width:30px;height:30px;border-radius:var(--pp-radius-xs);background:var(--pp-accent-light);color:var(--pp-accent);display:flex;align-items:center;justify-content:center;font-size:.9rem;">
                                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                            </div>
                                            User Details
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body pt-3 pb-4">
                                        <div id="modal-user-content">
                                            <!-- Content populated dynamically via JS -->
                                        </div>
                                    </div>
                                    <div class="modal-footer d-flex justify-content-between">
                                        <button type="button" class="btn pp-btn pp-btn-ghost" data-bs-dismiss="modal">Close</button>
                                        <button type="button" class="btn pp-btn pp-btn-primary d-flex align-items-center gap-2" id="btn-view-team">
                                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                            Focus Team
                                        </button>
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
    
    <!-- App js -->
    <script src="<?=site_url("assets/js/app.js?v=20261026")?>"></script>
    
    <script>
        const ROOT_USER_ID = '<?= esc($userId ?? 1) ?>'; // Default to 1 if not set
        const API_URL = '<?= base_url('api/network/tree') ?>/' + ROOT_USER_ID;

        function findNode(node, id) {
            if (node.id == id) return node;
            if (node.children) {
                for (let child of node.children) {
                    let result = findNode(child, id);
                    if (result) return result;
                }
            }
            return null;
        }

        function findParent(node, targetId, parent = null) {
            if (node.id == targetId) return parent;
            if (node.children) {
                for (let child of node.children) {
                    let result = findParent(child, targetId, node);
                    if (result) return result;
                }
            }
            return null;
        }

        function getAvatarUrl(name, providedPic) {
            if (!providedPic || providedPic.includes('default-user.png') || providedPic.startsWith('public/')) {
                const encodedName = encodeURIComponent(name);
                return `https://ui-avatars.com/api/?name=${encodedName}&background=random&color=fff&size=128`;
            }
            if (providedPic.startsWith('/')) return providedPic;
            return '/' + providedPic;
        }

        function formatCurrency(amount) {
            return new Intl.NumberFormat('en-IN', {
                style: 'currency', currency: 'INR', maximumFractionDigits: 0
            }).format(amount);
        }

        function buildNodeDOM(node, currentDepth = 0, maxDepth = 1) {
            const li = document.createElement('li');
            const hasChildren = node.children && node.children.length > 0;
            const cardId = `node-${node.id}`;
            
            // Bootstrap 5 classes mappings
            const isBroker = node.broker_investor === 'Broker';
            const roleBadgeClass = isBroker ? 'bg-primary' : (node.broker_investor === 'Sub-Broker' ? 'bg-info' : 'bg-success');
            const statusBadgeClass = node.status === 'active' ? 'bg-success text-white' : 'bg-danger text-white';

            const cardHtml = `
                <div class="node-card card bg-white rounded-4 shadow-sm border p-3 d-flex flex-column align-items-center mx-auto position-relative" style="width: 260px;" onclick="focusNode('${node.id}')" title="Click to view ${node.name}'s team">
                    
                    <!-- View Details Info Button -->
                    <button class="btn btn-light shadow-sm border position-absolute top-0 start-0 mt-2 ms-2 p-0 d-flex align-items-center justify-content-center rounded-circle" style="width: 28px; height: 28px; z-index: 20;" onclick="event.stopPropagation(); openUserModal('${node.id}')" title="View User Details">
                        <svg width="16" height="16" class="text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </button>

                    <div class="position-absolute top-0 end-0 mt-2 me-2 d-flex gap-1" style="z-index: 10;">
                        <span class="badge ${statusBadgeClass} rounded-2" style="font-size: 10px; font-weight: 500;">
                            ${node.status}
                        </span>
                    </div>

                    <img src="${getAvatarUrl(node.name, node.picture)}" onerror="this.src='https://ui-avatars.com/api/?name=${encodeURIComponent(node.name)}&background=random&color=fff&size=128'" alt="${node.name}" class="rounded-circle border border-2 shadow-sm mb-3 mt-1" style="width: 64px; height: 64px; object-fit: cover;">
                    
                    <h6 class="fw-bold text-dark mb-1 text-truncate w-100 px-2" style="font-size: 14px;">${node.name}</h6>
                    <p class="text-muted font-monospace mb-2" style="font-size: 11px; margin-bottom: 0.5rem;">ID: ${node.ref_code}</p>
                    
                    <span class="badge ${roleBadgeClass} rounded-pill mb-3" style="font-size: 10px; font-weight: 600; padding: 0.35em 0.65em;">
                        ${node.broker_investor}
                    </span>

                    <div class="w-100 bg-light rounded p-2 d-flex justify-content-between align-items-center border mt-auto">
                        <div class="text-center w-50 border-end">
                            <span class="text-muted d-block" style="font-size: 10px; font-weight: 500;">Team</span>
                            <span class="fw-bold text-dark">${node.total_team_size}</span>
                        </div>
                        <div class="text-center w-50">
                            <span class="text-muted d-block" style="font-size: 10px; font-weight: 500;">Team Sales</span>
                            <span class="fw-bold text-dark">${formatCurrency(node.total_team_purchase ?? 0)}</span>
                        </div>
                    </div>
                    
                    ${hasChildren && currentDepth >= maxDepth ? `
                    <div class="position-absolute start-50 translate-middle-x badge bg-primary border border-primary rounded-pill shadow-sm text-white" style="bottom: -10px; z-index: 20; font-size: 10px; padding: 5px 12px;">
                        <svg style="width: 12px; height: 12px; display: inline; margin-top: -2px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg> View Downline
                    </div>` : ''}
                </div>
            `;
            
            li.innerHTML = cardHtml;

            if (hasChildren && currentDepth < maxDepth) {
                const ul = document.createElement('ul');
                ul.id = `children-${cardId}`;
                node.children.forEach(childNode => {
                    ul.appendChild(buildNodeDOM(childNode, currentDepth + 1, maxDepth));
                });
                li.appendChild(ul);
            }
            return li;
        }

        window.openUserModal = function(nodeId) {
            const node = findNode(window.networkData, nodeId);
            if (!node) return;

            // Fetch Sponsor Name from backend payload (fallback to tree search)
            let sponsorName = node.sponsor_name;
            if (!sponsorName || sponsorName === 'Unknown') {
                const parentNode = findParent(window.networkData, nodeId);
                sponsorName = parentNode ? parentNode.name : 'Unknown';
            }

            // Extract values, fallback gracefully to what API returns
            const name = node.name || (node.first_name ? `${node.first_name} ${node.last_name || ''}`.trim() : 'Unknown');
            const email = node.email || 'N/A';
            const mobile = node.mobile || 'N/A';
            const city = node.city || 'N/A';
            const state = node.state || 'N/A';
            const role = node.broker_investor || 'N/A';
            const status = node.status || 'N/A';
            const refCode = node.ref_code || 'N/A';
            const sponsorId = node.sponsor_id || 'N/A';
            
            const teamSize = node.total_team_size || 0;
            const teamSales = formatCurrency(node.total_team_purchase || 0);
            const selfPurchase = formatCurrency(node.total_purchase_value || 0);
            const totalIncome = formatCurrency(node.total_income || 0);
            const joinDate = node.created_at ? new Date(node.created_at).toLocaleDateString('en-IN') : 'N/A';

            const statusBadgeClass = status === 'active' ? 'bg-success' : 'bg-danger';

            const html = `
                <div class="pp-user-summary">
                    <div class="row g-3">
                        <div class="col-md-4 pp-summary-item">
                            <small>Name</small>
                            <span class="d-flex align-items-center gap-2">
                                <img src="${getAvatarUrl(name, node.picture)}" class="rounded-circle border border-white" style="width: 24px; height: 24px; object-fit: cover;">
                                ${name}
                            </span>
                        </div>
                        <div class="col-md-4 pp-summary-item">
                            <small>Email</small>
                            <span class="text-break">${email}</span>
                        </div>
                        <div class="col-md-4 pp-summary-item">
                            <small>Mobile</small>
                            <span class="mono">${mobile}</span>
                        </div>
                        <div class="col-md-4 pp-summary-item">
                            <small>Status</small>
                            <span><span class="badge ${statusBadgeClass} text-white px-2 py-1 text-uppercase" style="font-size: 0.75rem;">${status}</span></span>
                        </div>
                        <div class="col-md-4 pp-summary-item">
                            <small>Role</small>
                            <span>${role}</span>
                        </div>
                        <div class="col-md-4 pp-summary-item">
                            <small>Referral Code</small>
                            <span class="mono">${refCode}</span>
                        </div>
                    </div>
                </div>

                <div class="pp-form-section-label">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    Network & Performance
                </div>

                <div class="pp-user-summary bg-white">
                    <div class="row g-3">
                        <div class="col-md-4 pp-summary-item">
                            <small>Personal Purchase</small>
                            <span class="text-primary fs-5">${selfPurchase}</span>
                        </div>
                        <div class="col-md-4 pp-summary-item">
                            <small>Team Sales</small>
                            <span style="color: var(--pp-success);" class="fs-5">${teamSales}</span>
                        </div>
                        <div class="col-md-4 pp-summary-item">
                            <small>Team Size</small>
                            <span class="fs-5">${teamSize}</span>
                        </div>
                        <div class="col-md-4 pp-summary-item">
                            <small>Sponsor Details</small>
                            <span class="d-block text-truncate" title="${sponsorName}">${sponsorName}</span>
                            <span class="mono text-muted" style="font-size: 0.75rem;">Code: ${sponsorId}</span>
                        </div>
                        <div class="col-md-4 pp-summary-item">
                            <small>Total Earned</small>
                            <span class="mono fw-bold" style="font-size: 0.95rem;">${totalIncome}</span>
                        </div>
                        <div class="col-md-4 pp-summary-item">
                            <small>Location & Join Date</small>
                            <span class="text-break">${city !== 'N/A' ? city + ', ' + state : 'N/A'} <span class="text-muted fw-normal ms-1">(${joinDate})</span></span>
                        </div>
                    </div>
                </div>
            `;

            document.getElementById('modal-user-content').innerHTML = html;

            // Manage Focus Team button action
            const btnViewTeam = document.getElementById('btn-view-team');
            btnViewTeam.onclick = function() {
                if(window.userModalInstance) {
                    window.userModalInstance.hide();
                }
                focusNode(node.id);
            };

            // Initialize and show modal
            if (!window.userModalInstance) {
                if (typeof bootstrap !== 'undefined') {
                    window.userModalInstance = new bootstrap.Modal(document.getElementById('userDetailsModal'));
                } else if (typeof $ !== 'undefined') {
                    window.userModalInstance = {
                        show: () => $('#userDetailsModal').modal('show'),
                        hide: () => $('#userDetailsModal').modal('hide')
                    };
                }
            }
            window.userModalInstance.show();
        };

        window.focusNode = function(nodeId) {
            const nodeToRender = findNode(window.networkData, nodeId);
            if (!nodeToRender) return;

            const treeContainer = document.getElementById('tree-root');
            treeContainer.innerHTML = '';
            
            const rootUl = document.createElement('ul');
            rootUl.appendChild(buildNodeDOM(nodeToRender, 0, 1)); // 0 depth, max 1 depth
            treeContainer.appendChild(rootUl);

            updateControls(nodeId);
            document.getElementById('current-view-text').innerText = 
                nodeId == window.networkData.id ? "Visualizing Team Tree" : `Focusing on ${nodeToRender.name}'s direct team`;

            setTimeout(centerTree, 50);
        };

        function updateControls(nodeId) {
            const controls = document.getElementById('tree-controls');
            let html = '';

            if (nodeId != window.networkData.id) {
                const parent = findParent(window.networkData, nodeId);
                if (parent) {
                    html += `
                        <button onclick="focusNode('${parent.id}')" class="btn btn-light border btn-sm d-flex align-items-center gap-1 shadow-sm px-2 py-1" style="font-size: 12px;">
                            <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path></svg> 
                            Up
                        </button>`;
                }
                html += `
                    <button onclick="focusNode('${window.networkData.id}')" class="btn btn-light border btn-sm d-flex align-items-center gap-1 text-primary shadow-sm px-2 py-1" style="font-size: 12px;">
                        <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg> 
                        Reset
                    </button>`;
            }

            html += `
                <button onclick="centerTree()" class="btn btn-light border btn-sm d-flex align-items-center shadow-sm px-2 py-1" style="font-size: 12px;">
                    Center
                </button>`;

            controls.innerHTML = html;
        }

        window.centerTree = function() {
            const container = document.getElementById('canvas-container');
            const tree = document.querySelector('.tree-wrapper');
            if(container && tree) {
                // Scroll to center horizontally
                container.scrollLeft = (tree.scrollWidth - container.clientWidth) / 2;
                // Scroll back to the top so the primary node is fully visible
                container.scrollTop = 0; 
            }
        }

        // Fetch Live Data
        document.addEventListener('DOMContentLoaded', () => {
            fetch(API_URL)
                .then(response => response.json())
                .then(apiResponse => {
                    if (apiResponse.status === 'success') {
                        window.networkData = apiResponse.data;
                        focusNode(apiResponse.data.id);
                    } else {
                        document.getElementById('tree-root').innerHTML = `<div class="alert alert-danger p-2 m-3 fs-6">Error: ${apiResponse.message}</div>`;
                    }
                })
                .catch(error => {
                    console.error('API Error:', error);
                    document.getElementById('tree-root').innerHTML = `<div class="alert alert-danger p-2 m-3 fs-6">Failed to load network data. Check console.</div>`;
                });
        });
    </script>

<script src="<?= base_url('assets/js/team-tree-pan.js') ?>"></script>
</body>

</html>