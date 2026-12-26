<!DOCTYPE html>
<html lang="en">
<head>
    <?= view('layouts/_favicon') ?>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MLM Network Tree</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* CSS to generate the connecting lines for the tree */
        /* .tree-wrapper {
            display: flex;
            justify-content: center;
            min-width: max-content;
            padding: 2rem;
        } */
        .tree-wrapper {
            display: flex;
            margin: auto; /* This automatically centers it but respects boundaries */
            min-width: max-content;
            padding: 2rem;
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
            border-radius: 0 5px 0 0;
        }
        .tree li:first-child::after {
            border-radius: 5px 0 0 0;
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
        }

        .node-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            border-color: #818cf8;
        }

        .hidden-children { display: none !important; }

        .canvas-container::-webkit-scrollbar { width: 8px; height: 8px; }
        .canvas-container::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 4px; }
        .canvas-container::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        .canvas-container::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 font-sans h-screen flex flex-col overflow-hidden">

    <header class="bg-white border-b border-slate-200 px-6 py-4 flex justify-between items-center shadow-sm z-20 relative">
        <div>
            <h1 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                Network Team Viewer
            </h1>
            <p class="text-sm text-slate-500" id="current-view-text">Loading...</p>
        </div>
        <div class="flex gap-2" id="tree-controls">
            <!-- Buttons dynamically populated by JS -->
        </div>
    </header>

    <main class="flex-1 overflow-auto canvas-container relative" id="canvas-container">
        <div class="tree-wrapper min-h-full min-w-full items-center">
            <div class="tree" id="tree-root">
                <div class="flex flex-col items-center justify-center p-12 text-slate-400">
                    <svg class="animate-spin h-8 w-8 mb-4 text-indigo-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <p>Loading Network Data...</p>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Use PHP to inject the User ID from the controller into our JS
        const ROOT_USER_ID = '<?= esc($userId) ?>';
        // Build the API URL natively using CodeIgniter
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

        // UPDATE 1: Added currentDepth and maxDepth parameters
        function buildNodeDOM(node, currentDepth = 0, maxDepth = 1) {
            const li = document.createElement('li');
            const hasChildren = node.children && node.children.length > 0;
            const cardId = `node-${node.id}`;
            const isBroker = node.broker_investor === 'Broker';
            const roleBadgeClass = isBroker ? 'bg-indigo-100 text-indigo-700' : (node.broker_investor === 'Sub-Broker' ? 'bg-sky-100 text-sky-700' : 'bg-emerald-100 text-emerald-700');

            // Archived (soft-deleted) members stay in the tree, on purpose —
            // they still stand in for what their downline used to report up
            // to, so removing the card entirely would leave an unexplained
            // gap. A light red tint marks the card as archived, and the
            // commission-reassignment choice made at archive time (main
            // account or a specific upline member) is shown directly on it
            // so an admin can trace where that member's commission now goes
            // without leaving the tree.
            const isArchived = !!node.is_archived;
            const cardClasses = isArchived
                ? 'bg-red-50/60 border-red-200'
                : 'bg-white border-slate-200';

            const cardHtml = `
                <div class="node-card ${cardClasses} rounded-xl shadow-md border p-4 w-[240px] flex flex-col items-center cursor-pointer mx-auto relative group" onclick="focusNode('${node.id}')" title="Click to view only ${node.name}'s team">

                    <div class="absolute top-2 right-2 flex gap-1">
                        ${isArchived ? `
                        <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset ring-red-200 bg-red-100 text-red-700">
                            Archived
                        </span>` : `
                        <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset ring-slate-200 ${node.status === 'active' ? 'bg-green-50 text-green-700 ring-green-600/20' : 'bg-red-50 text-red-700 ring-red-600/20'}">
                            ${node.status}
                        </span>`}
                    </div>

                    <img src="${getAvatarUrl(node.name, node.picture)}" onerror="this.src='https://ui-avatars.com/api/?name=${encodeURIComponent(node.name)}&background=random&color=fff&size=128'" alt="${node.name}" class="w-16 h-16 rounded-full object-cover border-4 border-slate-50 shadow-sm mb-3 ${isArchived ? 'grayscale opacity-70' : ''}">

                    <h3 class="font-bold text-slate-800 text-[15px] leading-tight mb-1 truncate w-full px-2 ${isArchived ? 'opacity-70' : ''}">${node.name}</h3>
                    <p class="text-xs text-slate-500 font-mono mb-2">ID: ${node.ref_code}</p>

                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ${roleBadgeClass} mb-3">
                        ${node.broker_investor}
                    </span>

                    <div class="w-full bg-slate-50 rounded-lg p-2 flex justify-between items-center text-xs border border-slate-100 mt-auto">
                        <div class="text-center w-1/2 border-r border-slate-200">
                            <p class="text-slate-400 font-medium">Team</p>
                            <p class="font-bold text-slate-700">${node.total_team_size}</p>
                        </div>
                        <div class="text-center w-1/2">
                            <p class="text-slate-400 font-medium">Sales</p>
                            <p class="font-bold text-slate-700">${formatCurrency(node.total_purchase_value)}</p>
                        </div>
                    </div>

                    ${isArchived && node.commission_reassign_to_name ? `
                    <div class="w-full mt-2 rounded-lg px-2 py-1.5 text-[11px] text-red-700 bg-red-100 border border-red-200 text-center">
                        Commission → <strong>${node.commission_reassign_to_name}</strong>
                    </div>` : ''}

                    ${hasChildren && currentDepth >= maxDepth ? `
                    <div class="absolute -bottom-3 bg-indigo-100 border border-indigo-200 rounded-full px-2 py-0.5 flex items-center justify-center text-[10px] font-bold text-indigo-700 z-20 shadow-sm">
                        View Downline
                    </div>` : ''}
                </div>
            `;
            
            li.innerHTML = cardHtml;

            // UPDATE 2: Only append children if current depth is less than max depth
            if (hasChildren && currentDepth < maxDepth) {
                const ul = document.createElement('ul');
                ul.id = `children-${cardId}`;
                node.children.forEach(childNode => {
                    // Increment the depth for the next level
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
            
            // UPDATE 3: Start rendering at depth 0, limit to depth 1
            rootUl.appendChild(buildNodeDOM(nodeToRender, 0, 1));
            treeContainer.appendChild(rootUl);

            updateControls(nodeId);
            document.getElementById('current-view-text').innerText = 
                nodeId == window.networkData.id ? "Visualizing direct team" : `Focusing on ${nodeToRender.name}'s direct team`;

            setTimeout(centerTree, 50);
        };

        function updateControls(nodeId) {
            const controls = document.getElementById('tree-controls');
            let html = '';

            if (nodeId != window.networkData.id) {
                const parent = findParent(window.networkData, nodeId);
                if (parent) {
                    html += `
                        <button onclick="focusNode('${parent.id}')" class="px-3 py-2 bg-white border border-slate-300 rounded-lg text-sm font-medium hover:bg-slate-50 transition-colors flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path></svg> 
                            Go Up 1 Level
                        </button>`;
                }
                html += `
                    <button onclick="focusNode('${window.networkData.id}')" class="px-3 py-2 bg-white border border-slate-300 rounded-lg text-sm font-medium hover:bg-slate-50 transition-colors flex items-center gap-1 text-indigo-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg> 
                        Reset to Root
                    </button>`;
            }

            html += `
                <button onclick="centerTree()" class="px-3 py-2 bg-white border border-slate-300 rounded-lg text-sm font-medium hover:bg-slate-50 transition-colors">
                    Center View
                </button>`;

            controls.innerHTML = html;
        }

        window.centerTree = function() {
            const container = document.getElementById('canvas-container');
            const tree = document.querySelector('.tree-wrapper');
            if(container && tree) {
                container.scrollLeft = (tree.scrollWidth - container.clientWidth) / 2;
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
                        document.getElementById('tree-root').innerHTML = `<div class="p-4 bg-red-50 text-red-700 rounded-lg">Error: ${apiResponse.message}</div>`;
                    }
                })
                .catch(error => {
                    console.error('API Error:', error);
                    document.getElementById('tree-root').innerHTML = `<div class="p-4 bg-red-50 text-red-700 rounded-lg">Failed to load network data. Check console for details.</div>`;
                });
        });
    </script>
</body>
</html>