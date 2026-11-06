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
    <style>
        /* CSS specifically scoped for the embedded tree */
        .tree-wrapper {
            display: flex;
            /* margin: auto and justify-content removed to prevent left-side cutoff on large trees */
            min-width: max-content;
            padding: 3rem;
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
                                <h4 class="page-title">My Team Tree View</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">ANGC Infra</a></li>
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Team</a></li>
                                        <li class="breadcrumb-item active">Tree View</li>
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
                                <!-- Removed items-center to fix top-cutoff and downward scroll bug -->
                                <div class="tree-wrapper min-vh-100">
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
    
    <!-- <script src="<?=site_url('assets/libs/select2/js/select2.min.js') ?>"></script>
    <script src="<?=site_url('assets/libs/multiselect/js/jquery.multi-select.js') ?>"></script> -->


    <!-- App js -->
        <script src="<?=site_url("assets/js/app.js?v=20261026")?>"></script>
    <!-- <script src="assets/js/app.js"></script> -->
    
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
                <div class="node-card card bg-white rounded-4 shadow-sm border p-3 d-flex flex-column align-items-center mx-auto position-relative" style="width: 260px;" onclick="focusNode('${node.id}')" title="Click to view only ${node.name}'s team">
                    
                    <div class="position-absolute top-0 end-0 mt-2 me-2 d-flex gap-1">
                        <span class="badge ${statusBadgeClass} rounded-2" style="font-size: 10px; font-weight: 500;">
                            ${node.status}
                        </span>
                    </div>

                    <img src="${getAvatarUrl(node.name, node.picture)}" onerror="this.src='https://ui-avatars.com/api/?name=${encodeURIComponent(node.name)}&background=random&color=fff&size=128'" alt="${node.name}" class="rounded-circle border border-2 shadow-sm mb-3" style="width: 64px; height: 64px; object-fit: cover;">
                    
                    <h6 class="fw-bold text-dark mb-1 text-truncate w-100 px-2" style="font-size: 14px;">${node.name}</h6>
                    <p class="text-muted font-monospace mb-2" style="font-size: 11px; margin-bottom: 0.5rem;">ID: ${node.ref_code}</p>
                    
                    <span class="badge ${roleBadgeClass} rounded-pill mb-3" style="font-size: 10px; font-weight: 600; padding: 0.35em 0.65em;">
                        ${node.broker_investor}
                    </span>

                    <div class="w-100 bg-light rounded p-2 d-flex justify-content-between align-items-center border mt-auto">
                        <div class="text-center w-25 border-end">
                            <span class="text-muted d-block" style="font-size: 10px; font-weight: 500;">Team</span>
                            <span class="fw-bold text-dark">${node.total_team_size}</span>
                        </div>
                        <div class="text-center w-75">
                            <span class="text-muted d-block" style="font-size: 10px; font-weight: 500;">Sales</span>
                            <span class="fw-bold text-dark">${formatCurrency(node.total_purchase_value)}</span>
                        </div>
                    </div>
                    
                    ${hasChildren && currentDepth >= maxDepth ? `
                    <div class="position-absolute start-50 translate-middle-x badge bg-primary border border-primary rounded-pill shadow-sm" style="bottom: -10px; z-index: 20; font-size: 9px; padding: 4px 8px;">
                        Click to View Downline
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