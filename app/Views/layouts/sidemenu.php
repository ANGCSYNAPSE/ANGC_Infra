<!-- Modern Sidemenu Custom Styles -->
                <style>
                    /* 1. Base Expanded Sidebar Styles */
                    #sidebar-menu .side-menu > li > a {
                        border-radius: 0.5rem;
                        margin: 0.25rem 1rem;
                        padding: 10px 15px;
                        transition: all 0.2s ease;
                        font-weight: 500;
                        display: flex;
                        align-items: center;
                        color: #6e768e;
                        text-decoration: none;
                    }

                    /* Ensures text label grows to fill space (excludes badge and arrow) */
                    #sidebar-menu .side-menu > li > a span:not(.badge):not(.menu-arrow) {
                        flex-grow: 1;
                        margin-left: 10px;
                        /* Let the flex label shrink within the 240px sidebar instead of
                           pushing the arrow/badge rightward; ellipsize if ever too long. */
                        min-width: 0;
                        white-space: nowrap;
                        overflow: hidden;
                        text-overflow: ellipsis;
                    }

                    #sidebar-menu .side-menu > li > a .badge {
                        margin-left: auto; /* Push badge to the far right */
                        font-size: 10px;
                        padding: 3px 8px;
                    }

                    /* Notification count badge — sits before menu-arrow, no auto margin */
                    #sidebar-menu .side-menu > li > a .badge-notify {
                        margin-left: auto;
                        margin-right: 4px;
                        flex-shrink: 0;
                        font-size: 10px;
                        padding: 3px 7px;
                    }

                    /* Ensure menu-arrow never overlaps the badge — override absolute positioning from app.min.css */
                    #sidebar-menu .side-menu > li > a .menu-arrow {
                        position: static !important;
                        flex-shrink: 0;
                        margin-left: 0;
                        right: auto !important;
                    }

                    /* When there's no badge, push arrow to the far right */
                    #sidebar-menu .side-menu > li > a span:not(.badge):not(.menu-arrow) {
                        flex-grow: 1;
                    }

                    /* 2. Icon & Feather SVG Defaults */
                    #sidebar-menu .side-menu > li > a i,
                    #sidebar-menu .side-menu > li > a svg {
                        color: #6e768e !important;
                        fill: none;
                        stroke-width: 2;
                        transition: color 0.2s ease, transform 0.2s ease;
                        min-width: 18px;
                        width: 18px;
                        height: 18px;
                        display: inline-block !important;
                        opacity: 1 !important;
                        visibility: visible !important;
                    }

                    /* Feather has no Indian-rupee glyph. Keep the currency
                       mark aligned with the other 18px navigation icons. */
                    #sidebar-menu .side-menu > li > a .sidebar-rupee-icon {
                        color: #6e768e;
                        min-width: 18px;
                        width: 18px;
                        height: 18px;
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        font-size: 20px;
                        font-weight: 600;
                        line-height: 1;
                    }

                    #sidebar-menu .side-menu > li > a:hover .sidebar-rupee-icon,
                    #sidebar-menu .side-menu > li > a[aria-expanded="true"] .sidebar-rupee-icon {
                        color: #f45d3d;
                    }

                    /* Hover States */
                    #sidebar-menu .side-menu > li > a:hover,
                    #sidebar-menu .side-menu > li > a:focus,
                    #sidebar-menu .side-menu > li > a[aria-expanded="true"] {
                        background-color: rgba(91, 106, 248, 0.08);
                        color: #f45d3d;
                    }

                    #sidebar-menu .side-menu > li > a:hover i,
                    #sidebar-menu .side-menu > li > a:hover svg,
                    #sidebar-menu .side-menu > li > a[aria-expanded="true"] i,
                    #sidebar-menu .side-menu > li > a[aria-expanded="true"] svg {
                        color: #f45d3d !important;
                    }

                    /* 3. Submenu (Second Level) Styles - FIXED Background Coverage */
                    .nav-second-level {
                        padding: 0;
                        list-style: none;
                    }
                    
                    .nav-second-level > li > a {
                        border-radius: 0.4rem;
                        /* Use same side margins as top-level for consistent background width */
                        margin: 0.15rem 1rem; 
                        /* Use padding-left for indentation instead of margin-left */
                        padding: 8px 15px 8px 45px; 
                        display: block;
                        color: #6e768e;
                        transition: all 0.2s;
                        text-decoration: none;
                        font-size: 0.85rem;
                    }

                    .nav-second-level > li > a:hover {
                        background-color: rgba(91, 106, 248, 0.05);
                        color: #f45d3d;
                        padding-left: 48px; /* Subtle indent slide on hover */
                    }

                    /* 4. CONDENSED SIDEBAR FIXES (CRITICAL) */
                    
                    /* Add significant top gap to the whole menu list when condensed to clear topbar */
                    body[data-sidebar-size="condensed"] #sidebar-menu .side-menu {
                        padding-top: 40px !important; 
                    }

                    body[data-sidebar-size="condensed"] #sidebar-menu .side-menu > li > a {
                        margin: 10px 0 !important; 
                        padding: 0 !important; 
                        height: 44px !important; 
                        justify-content: center !important; 
                        align-items: center !important; 
                        border-radius: 0 !important;
                        width: 100% !important;
                        background-color: transparent !important;
                        display: flex !important;
                    }

                    body[data-sidebar-size="condensed"] #sidebar-menu .side-menu > li > a i,
                    body[data-sidebar-size="condensed"] #sidebar-menu .side-menu > li > a svg {
                        margin: 0 !important;
                        padding: 0 !important;
                        min-width: unset !important;
                        width: 22px !important; 
                        height: 22px !important;
                        display: block !important;
                        position: relative !important; 
                        left: 0 !important;
                        right: 0 !important;
                        opacity: 1 !important;
                        visibility: visible !important;
                    }

                    /* Hide labels and badges completely in condensed mode */
                    body[data-sidebar-size="condensed"] #sidebar-menu .side-menu > li > a span {
                        display: none !important;
                    }

                    /* Sidebar Codes/Action Section */
                    .sidebar-codes-section {
                        border-top: 1px solid rgba(0,0,0,0.08);
                        background: rgba(91, 106, 248, 0.05);
                        border-radius: 0.75rem;
                        margin: 1rem;
                    }
                
                    /* ── Member menu: light coloured icon tiles + app-style corner badges ── */
                    #sidebar-menu .side-menu > li > a span.gs-tile { flex: 0 0 auto !important; margin-left: 0 !important; overflow: visible !important; }
                    #sidebar-menu.gs-member .side-menu > li > a { align-items: center; }
                    #sidebar-menu.gs-member .side-menu > li > a span.gs-tile {
                        position: relative; display: inline-flex !important; align-items: center; justify-content: center;
                        width: 34px; height: 34px; border-radius: 11px; flex: 0 0 34px !important;
                        background: var(--gs-bg, #f1f5f9); box-shadow: inset 0 0 0 1px rgba(15,23,42,.04);
                        transition: transform .15s ease;
                    }
                    #sidebar-menu.gs-member .side-menu > li > a:hover span.gs-tile { transform: translateY(-1px); }
                    #sidebar-menu.gs-member .side-menu > li > a span.gs-tile svg,
                    #sidebar-menu.gs-member .side-menu > li > a span.gs-tile i {
                        width: 17px !important; height: 17px !important; margin: 0 !important;
                        color: var(--gs-fg, #64748b) !important; stroke: var(--gs-fg, #64748b) !important;
                    }
                    #sidebar-menu.gs-member .side-menu > li > a span.gs-tile + span { margin-left: 12px !important; }
                    /* iOS-style count bubble on the tile's top-right corner */
                    #sidebar-menu.gs-member .side-menu > li > a span.gs-tile .gs-corner {
                        position: absolute; top: -7px; right: -9px; margin: 0 !important; float: none !important;
                        min-width: 19px; height: 19px; padding: 0 5px !important; border-radius: 10px;
                        font-size: 10px !important; font-weight: 700; line-height: 15px; text-align: center;
                        color: #fff; background: #ff3b30 !important; border: 2px solid #fff;
                        box-shadow: 0 2px 6px rgba(255,59,48,.35);
                    }
                    #sidebar-menu:not(.gs-member) .side-menu > li > a span.gs-tile .gs-corner { margin-left: 6px; }
                    /* Light palette, one colour family per area */
                    #sidebar-menu.gs-member .gs-t-home              { --gs-bg:#e8f0ff; --gs-fg:#3b6ff6; }
                    #sidebar-menu.gs-member .gs-t-columns,
                    #sidebar-menu.gs-member .gs-t-box               { --gs-bg:#f1ebff; --gs-fg:#333333; }
                    #sidebar-menu.gs-member .gs-t-credit-card       { --gs-bg:#e5f8ee; --gs-fg:#43a88f; }
                    #sidebar-menu.gs-member .gs-t-users,
                    #sidebar-menu.gs-member .gs-t-user-check        { --gs-bg:#fbf3dd; --gs-fg:#e2b84d; }
                    #sidebar-menu.gs-member .gs-t-pie-chart         { --gs-bg:#e2f7f5; --gs-fg:#43a88f; }
                    #sidebar-menu.gs-member .gs-t-arrow-down-circle { --gs-bg:#ffeaee; --gs-fg:#e11d48; }
                    #sidebar-menu.gs-member .gs-t-bell              { --gs-bg:#fbf3dd; --gs-fg:#e2b84d; }
                    #sidebar-menu.gs-member .gs-t-file-text         { --gs-bg:#e3f3fd; --gs-fg:#333333; }
                    #sidebar-menu.gs-member .gs-t-clipboard         { --gs-bg:#e8eefc; --gs-fg:#f45d3d; }
                    #sidebar-menu.gs-member .gs-t-gift              { --gs-bg:#fdebf4; --gs-fg:#db2777; }
                    #sidebar-menu.gs-member .gs-t-award             { --gs-bg:#fef7d6; --gs-fg:#8a6414; }
                    #sidebar-menu.gs-member .gs-t-briefcase         { --gs-bg:#ecefff; --gs-fg:#333333; }
                    #sidebar-menu.gs-member .gs-t-pocket,
                    #sidebar-menu.gs-member .gs-t-server            { --gs-bg:#e0f7fb; --gs-fg:#0891b2; }
                    #sidebar-menu.gs-member .gs-t-check-circle      { --gs-bg:#e5f8ee; --gs-fg:#43a88f; }
                    #sidebar-menu.gs-member .gs-t-calendar,
                    #sidebar-menu.gs-member .gs-t-crop              { --gs-bg:#f3ebff; --gs-fg:#333333; }
                    #sidebar-menu.gs-member .gs-t-book-open,
                    #sidebar-menu.gs-member .gs-t-monitor,
                    #sidebar-menu.gs-member .gs-t-image             { --gs-bg:#eef2f7; --gs-fg:#475569; }
                    #sidebar-menu.gs-member .gs-t-log-out           { --gs-bg:#ffeaea; --gs-fg:#dd5c7a; }
                    /* Condensed sidebar: keep just the tile, centred */
                    body[data-sidebar-size="condensed"] #sidebar-menu.gs-member .side-menu > li > a span.gs-tile + span { display: none; }
                </style>

                <!--- Sidemenu -->
                <?php
                    // Members get the app-style menu (coloured icon tiles, corner
                    // badges). Admin and staff menus are left exactly as they were.
                    $gsMember = strtolower((string) session()->get('role_name')) === 'user';
                    // A broker's dashboard entry is already clear from the
                    // broker-only navigation; do not add the generic "User"
                    // badge beside it.
                    $gsBroker = strtolower((string) session()->get('broker_investor')) === 'broker';
                ?>
                <div id="sidebar-menu" class="<?= $gsMember ? 'gs-member' : '' ?>" data-live="sidebar">

                    <?php
                        // Helper function to determine if current URL matches a given URL
                        $isActive = function($url) {
                            // both as paths: current_url() is the full address, so comparing it to a path never matched
                            // the route path from the request itself: http/https, www, host or a sub-folder can't make it mismatch
                            $currentUri = trim(service('request')->getUri()->getRoutePath(), '/');
                            $checkUrl = trim($url, '/');

                            // The page itself or a page under it (projectplots -> projectplots/inventory)
                            if ($currentUri === $checkUrl || str_starts_with($currentUri, $checkUrl . '/')) {
                                return true;
                            }

                            // A one-word item is active on any page of that section
                            return !str_contains($checkUrl, '/') && explode('/', $currentUri)[0] === $checkUrl;
                        };

                        // Helper to check if a collapse parent should be open
                        $hasActiveChild = function($childUrls) {
                            $currentUri = trim(service('request')->getUri()->getRoutePath(), '/');
                            foreach ($childUrls as $url) {
                                $checkUrl = trim($url, '/');
                                $currentSegments = explode('/', $currentUri);
                                $checkSegments = explode('/', $checkUrl);
                                if (!empty($currentSegments[0]) && !empty($checkSegments[0])) {
                                    if ($currentSegments[0] === $checkSegments[0]) {
                                        return true;
                                    }
                                }
                            }
                            return false;
                        };
                    ?>

                    <ul class="side-menu">

                        <li <?php echo $isActive('dashboard') ? 'class="active"' : ''; ?>>
                            <a href="/dashboard" <?php echo $isActive('dashboard') ? 'style="background-color: rgba(91, 106, 248, 0.08); color: #f45d3d;"' : ''; ?>>
                                <span class="gs-tile gs-t-home"><i data-feather="home"></i></span>
                                <span>Dashboard</span>
                            </a>
                        </li>
                        
                        <!-- Company sub-admin: show exactly the modules assigned to its
                             role in Settings -> Role Permissions. The filter protects the
                             same routes, so hiding a menu item is not the only safeguard. -->
                        <?php
                            $sidebarRole = strtolower(trim((string) session()->get('role_name')));
                            $companyModules = ['project-access' => false, 'user-lists' => false];
                            if ($sidebarRole === 'company') {
                                try {
                                    $permissionModel = new \App\Models\RolePermissionModel();
                                    $companyRoleId = (int) session()->get('role_id');
                                    foreach (array_keys($companyModules) as $companyModule) {
                                        $companyModules[$companyModule] = $permissionModel->hasPermission($companyRoleId, $companyModule, 'can_view');
                                    }
                                } catch (\Throwable $e) {
                                    log_message('error', '[Sidebar] Could not resolve Company role permissions: ' . $e->getMessage());
                                }
                            }
                        ?>
                        <?php if (false && $sidebarRole === 'company' && $companyModules['project-access']): // Project Access: hidden for now ?>
                            <li <?php echo $isActive('projects/access') ? 'class="active"' : ''; ?>>
                                <a href="<?= site_url('projects/access') ?>" <?php echo $isActive('projects/access') ? 'style="background-color: rgba(91, 106, 248, 0.08); color: #f45d3d;"' : ''; ?>>
                                    <i data-feather="user-check"></i>
                                    <span>Project Access</span>
                                </a>
                            </li>
                        <?php endif; ?>
                        <?php if ($sidebarRole === 'company' && $companyModules['user-lists']): ?>
                            <li <?php echo $isActive('userlists') ? 'class="active"' : ''; ?>>
                                <a href="<?= site_url('userlists') ?>" <?php echo $isActive('userlists') ? 'style="background-color: rgba(91, 106, 248, 0.08); color: #f45d3d;"' : ''; ?>>
                                    <i data-feather="list"></i>
                                    <span>Member Lists</span>
                                </a>
                            </li>
                        <?php endif; ?>

                        <!-- Admin User -->
                        <?php if (strtolower(esc(session()->get('role_name'))) == 'admin'){ ?>
                            <?php
                                $currentPath = service('request')->getUri()->getRoutePath();
                                $currentPath = trim($currentPath, '/');
                                $projectsActive = ($currentPath === 'projects' || strpos($currentPath, 'projects/') === 0) || ($currentPath === 'projectplots' || strpos($currentPath, 'projectplots/') === 0) || $isActive('settings/paymentplans');
                            ?>
                            <li <?php echo $projectsActive ? 'class="active"' : ''; ?>>
                                <a href="#projectsmgmt" data-bs-toggle="collapse" <?php echo $projectsActive ? 'style="background-color: rgba(91, 106, 248, 0.08); color: #f45d3d;" aria-expanded="true"' : ''; ?>>
                                    <i data-feather="columns"></i>
                                    <span>Projects</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse <?php echo $projectsActive ? 'show' : ''; ?>" id="projectsmgmt">
                                    <ul class="nav-second-level">
                                        <li <?php echo $isActive('projects/create') ? 'class="active"' : ''; ?>><a href="/projects/create" <?php echo $isActive('projects/create') ? 'style="color: #f45d3d; font-weight: 600;"' : ''; ?>>Add Project</a></li>
                                        <?php
                                            // Highlight "All Projects" if viewing project list or a specific project detail
                                            $allProjectsHighlight = $isActive('projects/list') || $isActive('projects/show') || $isActive('projects/update') || $isActive('projects/view');
                                        ?>
                                        <li <?php echo $allProjectsHighlight ? 'class="active"' : ''; ?>><a href="/projects/list" <?php echo $allProjectsHighlight ? 'style="color: #f45d3d; font-weight: 600;"' : ''; ?>>All Projects</a></li>
                                        <?php /* Project Access: hidden for now
                                        <li <?php echo $isActive('projects/access') ? 'class="active"' : ''; ?>><a href="/projects/access" <?php echo $isActive('projects/access') ? 'style="color: #f45d3d; font-weight: 600;"' : ''; ?>>Project Access</a></li>
                                        */ ?>
                                        <li <?php echo $isActive('projectplots') ? 'class="active"' : ''; ?>><a href="/projectplots" <?php echo $isActive('projectplots') ? 'style="color: #f45d3d; font-weight: 600;"' : ''; ?>>Inventory</a></li>
                                        <li <?php echo $isActive('settings/paymentplans') ? 'class="active"' : ''; ?>><a href="/settings/paymentplans" <?php echo $isActive('settings/paymentplans') ? 'style="color: #f45d3d; font-weight: 600;"' : ''; ?>>Payment Plans</a></li>
                                    </ul>
                                </div>
                            </li>
                            
                            <?php
                                $currentPath = service('request')->getUri()->getRoutePath();
                                $currentPath = trim($currentPath, '/');
                                $usersActive = ($currentPath === 'users' || strpos($currentPath, 'users/') === 0) || ($currentPath === 'userlists' || strpos($currentPath, 'userlists/') === 0);
                            ?>
                            <li <?php echo $usersActive ? 'class="active"' : ''; ?>>
                                <a href="#sidebarUsers" data-bs-toggle="collapse" <?php echo $usersActive ? 'style="background-color: rgba(91, 106, 248, 0.08); color: #f45d3d;" aria-expanded="true"' : ''; ?>>
                                    <i data-feather="user-check"></i>
                                    <span>Users</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse <?php echo $usersActive ? 'show' : ''; ?>" id="sidebarUsers">
                                    <ul class="nav-second-level">
                                        <li <?php echo $isActive('users/rera-agents') ? 'class="active"' : ''; ?>><a href="/users/rera-agents">RERA Agent Numbers</a></li>
                                        <li <?php echo $isActive('users/vlist') ? 'class="active"' : ''; ?>><a href="/users/vlist" <?php echo $isActive('users/vlist') ? 'style="color: #f45d3d; font-weight: 600;"' : ''; ?>>Verified Users</a></li>
                                        <li <?php echo $isActive('users/vlist/investor') ? 'class="active"' : ''; ?>><a href="/users/vlist/investor" style="padding-left:2.4rem;" <?php echo $isActive('users/vlist/investor') ? 'style="padding-left:2.4rem; color: #f45d3d; font-weight: 600;"' : ''; ?>>&#8627; Verified Investors</a></li>
                                        <li <?php echo $isActive('users/vlist/broker') ? 'class="active"' : ''; ?>><a href="/users/vlist/broker" style="padding-left:2.4rem;" <?php echo $isActive('users/vlist/broker') ? 'style="padding-left:2.4rem; color: #f45d3d; font-weight: 600;"' : ''; ?>>&#8627; Verified Brokers</a></li>
                                        <li <?php echo $isActive('users/vlist/subbroker') ? 'class="active"' : ''; ?>><a href="/users/vlist/subbroker" style="padding-left:2.4rem;" <?php echo $isActive('users/vlist/subbroker') ? 'style="padding-left:2.4rem; color: #f45d3d; font-weight: 600;"' : ''; ?>>&#8627; Verified Sub-Brokers</a></li>
                                        <li <?php echo $isActive('users/list') ? 'class="active"' : ''; ?>><a href="/users/list" <?php echo $isActive('users/list') ? 'style="color: #f45d3d; font-weight: 600;"' : ''; ?>>Unverified Users</a></li>
                                        <li <?php echo $isActive('users/list-all') ? 'class="active"' : ''; ?>><a href="/users/list-all" <?php echo $isActive('users/list-all') ? 'style="color: #f45d3d; font-weight: 600;"' : ''; ?>>All Users</a></li>
                                        <li <?php echo $isActive('users/deleted') ? 'class="active"' : ''; ?>><a href="/users/deleted" <?php echo $isActive('users/deleted') ? 'style="color: #f45d3d; font-weight: 600;"' : ''; ?>>Deleted Users</a></li>
                                        <li <?php echo $isActive('users/pplist') ? 'class="active"' : ''; ?>><a href="/users/pplist" <?php echo $isActive('users/pplist') ? 'style="color: #f45d3d; font-weight: 600;"' : ''; ?>>Pending Payment Users</a></li>
                                        <li <?php echo $isActive('users/plist') ? 'class="active"' : ''; ?>><a href="/users/plist" <?php echo $isActive('users/plist') ? 'style="color: #f45d3d; font-weight: 600;"' : ''; ?>>Incomplete KYC</a></li>
                                        <li <?php echo $isActive('users/rlist') ? 'class="active"' : ''; ?>><a href="/users/rlist" <?php echo $isActive('users/rlist') ? 'style="color: #f45d3d; font-weight: 600;"' : ''; ?>>Rejected Users</a></li>
                                        <li <?php echo $isActive('users/clist') ? 'class="active"' : ''; ?>><a href="/users/clist" <?php echo $isActive('users/clist') ? 'style="color: #f45d3d; font-weight: 600;"' : ''; ?>>Company Users</a></li>
                                        <li <?php echo $isActive('userlists') ? 'class="active"' : ''; ?>><a href="/userlists" <?php echo $isActive('userlists') ? 'style="color: #f45d3d; font-weight: 600;"' : ''; ?>>Member Lists</a></li>
                                    </ul>
                                </div>
                            </li>

                            <?php
                                // Count pending 'New' (Stage A) and 'AVerified' (Stage B) payments — admin only
                                $newPaymentCount = 0;
                                $bankConfirmCount = 0;
                                if (session()->get('isAdmin')) {
                                    $db = \Config\Database::connect();
                                    $newPaymentCount = (int) $db->table('payments')
                                        ->where('status', 'New')
                                        ->countAllResults();
                                    $bankConfirmCount = (int) $db->table('payments')
                                        ->where('status', 'AVerified')
                                        ->countAllResults();
                                }
                            ?>
                            <?php
                                $currentPath = service('request')->getUri()->getRoutePath();
                                $currentPath = trim($currentPath, '/');
                                $paymentsActive = ($currentPath === 'payments' || strpos($currentPath, 'payments/') === 0);
                            ?>
                            <li <?php echo $paymentsActive ? 'class="active"' : ''; ?>>
                                <a href="#sidebarPayment" data-bs-toggle="collapse" <?php echo $paymentsActive ? 'style="background-color: rgba(91, 106, 248, 0.08); color: #f45d3d;" aria-expanded="true"' : ''; ?>>
                                    <i data-feather="credit-card"></i>
                                    <span>Payment</span>
                                    <?php if (session()->get('isAdmin')): ?>
                                        <span class="badge badge-notify bg-danger rounded-pill" id="nav-badge-payment-total" <?= $newPaymentCount > 0 ? '' : 'style="display:none"' ?>><?= $newPaymentCount ?></span>
                                    <?php endif; ?>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse <?php echo $paymentsActive ? 'show' : ''; ?>" id="sidebarPayment">
                                    <ul class="nav-second-level">
                                        <li>
                                            <a href="<?= site_url('/payments/received') ?>">
                                                Verify Details (Stage A)
                                                <?php if (session()->get('isAdmin')): ?>
                                                    <span class="badge bg-danger rounded-pill float-end" id="nav-badge-stage-a" <?= $newPaymentCount > 0 ? '' : 'style="display:none"' ?>><?= $newPaymentCount ?></span>
                                                <?php endif; ?>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="<?= site_url('/payments/bankconfirm') ?>">
                                                Bank Confirm (Stage B)
                                                <?php if (session()->get('isAdmin')): ?>
                                                    <span class="badge bg-warning rounded-pill float-end" id="nav-badge-stage-b" <?= $bankConfirmCount > 0 ? '' : 'style="display:none"' ?>><?= $bankConfirmCount ?></span>
                                                <?php endif; ?>
                                            </a>
                                        </li>
                                        <li><a href="<?= site_url('/payments/receivedhistory') ?>">Received History</a></li>
                                        <li><a href="<?= site_url('/payments/rejecthistory') ?>">Rejected / Abandoned</a></li>
                                        <li><a href="<?= site_url('/payments/salesledger') ?>">All Sales</a></li>
                                        <li><a href="<?= site_url('/payments/upcoming') ?>">Upcoming Payments</a></li>
                                        <?php
                                            // Pending income-adjustment requests (buyers settling a
                                            // pending payment from their income) — admin only.
                                            $iaPendingCount = 0;
                                            if (session()->get('isAdmin')) {
                                                try {
                                                    $iaPendingCount = (int) \Config\Database::connect()
                                                        ->table('income_adjustments')->where('status', 'pending')->countAllResults();
                                                } catch (\Throwable $e) { $iaPendingCount = 0; }
                                            }
                                        ?>
                                        <li>
                                            <a href="<?= site_url('/income-adjust/requests') ?>">
                                                Income Adjustments
                                                <?php if ($iaPendingCount > 0): ?>
                                                    <span class="badge bg-success rounded-pill float-end"><?= $iaPendingCount ?></span>
                                                <?php endif; ?>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            <?php
                                // Count pending refund requests — admin only
                                $refundRequestCount = 0;
                                if (session()->get('isAdmin')) {
                                    // Pending (new) and processing (started, not finished)
                                    // both still need an admin, so both are counted.
                                    $refundRequestCount = (int) \Config\Database::connect()
                                        ->table('refunds')
                                        ->whereIn('status', ['pending', 'processing'])
                                        ->countAllResults();
                                }
                            ?>
                            <?php
                                $currentPath = service('request')->getUri()->getRoutePath();
                                $currentPath = trim($currentPath, '/');
                                $propertiesActive = ($currentPath === 'properties' || strpos($currentPath, 'properties/') === 0);
                            ?>
                            <li <?php echo $propertiesActive ? 'class="active"' : ''; ?>>
                                <a href="#sidebarProperty" data-bs-toggle="collapse" <?php echo $propertiesActive ? 'style="background-color: rgba(91, 106, 248, 0.08); color: #f45d3d;" aria-expanded="true"' : ''; ?>>
                                    <i data-feather="box"></i>
                                    <span>Sold Property</span>
                                    <?php if (session()->get('isAdmin')): ?>
                                        <span class="badge badge-notify bg-danger rounded-pill" id="nav-badge-refunds-total" <?= $refundRequestCount > 0 ? '' : 'style="display:none"' ?>><?= $refundRequestCount ?></span>
                                    <?php endif; ?>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse <?php echo $propertiesActive ? 'show' : ''; ?>" id="sidebarProperty">
                                    <ul class="nav-second-level">
                                        <li <?php echo $isActive('properties/soldlist') ? 'class="active"' : ''; ?>><a href="/properties/soldlist" <?php echo $isActive('properties/soldlist') ? 'style="color: #f45d3d; font-weight: 600;"' : ''; ?>>Sold Properties</a></li>
                                        <li <?php echo $isActive('properties/refunds') ? 'class="active"' : ''; ?>>
                                            <a href="<?= site_url('properties/refunds') ?>" <?php echo $isActive('properties/refunds') ? 'style="color: #f45d3d; font-weight: 600;"' : ''; ?>>
                                                Refunds
                                                <?php if (session()->get('isAdmin')): ?>
                                                    <span class="badge bg-danger rounded-pill float-end" id="nav-badge-refunds" <?= $refundRequestCount > 0 ? '' : 'style="display:none"' ?>><?= $refundRequestCount ?></span>
                                                <?php endif; ?>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            <?php
                                $currentPath = service('request')->getUri()->getRoutePath();
                                $currentPath = trim($currentPath, '/');
                                $teamActive = ($currentPath === 'team' || strpos($currentPath, 'team/') === 0);
                            ?>
                            <li <?php echo $teamActive ? 'class="active"' : ''; ?>>
                                <a href="#sidebarTeam" data-bs-toggle="collapse" <?php echo $teamActive ? 'style="background-color: rgba(91, 106, 248, 0.08); color: #f45d3d;" aria-expanded="true"' : ''; ?>>
                                    <i data-feather="users"></i>
                                    <span>My Team</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse <?php echo $teamActive ? 'show' : ''; ?>" id="sidebarTeam">
                                    <ul class="nav-second-level">
                                        <li <?php echo $isActive('team/direct') ? 'class="active"' : ''; ?>><a href="/team/direct" <?php echo $isActive('team/direct') ? 'style="color: #f45d3d; font-weight: 600;"' : ''; ?>>Direct Team</a></li>
                                        <!-- <li><a href="/team/leaderboard">Leader Board</a></li> -->
                                    </ul>
                                </div>
                            </li>

                            <?php
                                $currentPath = service('request')->getUri()->getRoutePath();
                                $currentPath = trim($currentPath, '/');
                                $incomeActive = ($currentPath === 'income' || strpos($currentPath, 'income/') === 0);
                            ?>
                            <li <?php echo $incomeActive ? 'class="active"' : ''; ?>>
                                <a href="#sidebarIncome" data-bs-toggle="collapse" <?php echo $incomeActive ? 'style="background-color: rgba(91, 106, 248, 0.08); color: #f45d3d;" aria-expanded="true"' : ''; ?>>
                                    <i data-feather="pie-chart"></i>
                                    <span>Income</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse <?php echo $incomeActive ? 'show' : ''; ?>" id="sidebarIncome">
                                    <ul class="nav-second-level">
                                        <li <?php echo $isActive('income/admindirectincome') ? 'class="active"' : ''; ?>><a href="/income/admindirectincome" <?php echo $isActive('income/admindirectincome') ? 'style="color: #f45d3d; font-weight: 600;"' : ''; ?>>Direct Income</a></li>
                                        <li <?php echo $isActive('income/adminpassupincome') ? 'class="active"' : ''; ?>><a href="/income/adminpassupincome" <?php echo $isActive('income/adminpassupincome') ? 'style="color: #f45d3d; font-weight: 600;"' : ''; ?>>Passive Income</a></li>
                                        <li <?php echo $isActive('income/adminrankincome') ? 'class="active"' : ''; ?>><a href="/income/adminrankincome" <?php echo $isActive('income/adminrankincome') ? 'style="color: #f45d3d; font-weight: 600;"' : ''; ?>>Rank Upgrade</a></li>
                                        <?php /* Royalty Income hidden & disabled (route also disabled in Routes.php).
                                        <li><a href="/income/adminlti">Royalty Income</a></li>
                                        */ ?>
                                    </ul>
                                </div>
                            </li>

                            <?php
                                $currentPath = service('request')->getUri()->getRoutePath();
                                $currentPath = trim($currentPath, '/');
                                $withdrawalsActive = ($currentPath === 'withdrawals' || strpos($currentPath, 'withdrawals/') === 0);
                            ?>
<?php
    // Queue sizes, needed for the parent item's badge as well as the sub-items.
    $wdPending = 0; $wdApproved = 0;
    try {
        $wdDb = \Config\Database::connect();
        $wdPending  = (int) $wdDb->table('withdrawals')->where('status', 'pending')->countAllResults();
        $wdApproved = (int) $wdDb->table('withdrawals')->where('status', 'processing')->countAllResults();
    } catch (\Throwable $e) {}
    $wdTotal = $wdPending + $wdApproved;
?>
                            <li <?php echo $withdrawalsActive ? 'class="active"' : ''; ?>>
                                <a href="#sidebarWithdrawal" data-bs-toggle="collapse" <?php echo $withdrawalsActive ? 'style="background-color: rgba(91, 106, 248, 0.08); color: #f45d3d;" aria-expanded="true"' : ''; ?>>
                                    <i data-feather="arrow-down-circle"></i>
                                    <span>Withdrawals</span>
                                    <span class="badge badge-notify bg-danger rounded-pill" id="nav-badge-wd-total" <?= $wdTotal > 0 ? '' : 'style="display:none"' ?>><?= $wdTotal ?></span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse <?php echo $withdrawalsActive ? 'show' : ''; ?>" id="sidebarWithdrawal">
                                    <ul class="nav-second-level">
                                        
                                        <li <?php echo $isActive('withdrawals/pending') ? 'class="active"' : ''; ?>><a href="/withdrawals/pending" <?php echo $isActive('withdrawals/pending') ? 'style="color: #f45d3d; font-weight: 600;"' : ''; ?>>Pending Withdrawals <span class="badge bg-danger rounded-pill float-end" id="nav-badge-wd-pending" <?= $wdPending > 0 ? '' : 'style="display:none"' ?>><?= $wdPending ?></span></a></li>
                                        <li <?php echo $isActive('withdrawals/approved') ? 'class="active"' : ''; ?>><a href="/withdrawals/approved" <?php echo $isActive('withdrawals/approved') ? 'style="color: #f45d3d; font-weight: 600;"' : ''; ?>>Approved Withdrawals <span class="badge bg-warning rounded-pill float-end" id="nav-badge-wd-approved" <?= $wdApproved > 0 ? '' : 'style="display:none"' ?>><?= $wdApproved ?></span></a></li>
                                        <li <?php echo $isActive('withdrawals/completed') ? 'class="active"' : ''; ?>><a href="/withdrawals/completed" <?php echo $isActive('withdrawals/completed') ? 'style="color: #f45d3d; font-weight: 600;"' : ''; ?>>Completed Withdrawal</a></li>
                                        <li <?php echo $isActive('withdrawals/rejected') ? 'class="active"' : ''; ?>><a href="/withdrawals/rejected" <?php echo $isActive('withdrawals/rejected') ? 'style="color: #f45d3d; font-weight: 600;"' : ''; ?>>Rejected Withdrawals</a></li>
                                    </ul>
                                </div>
                            </li>

                            <?php
                                $currentPath = service('request')->getUri()->getRoutePath();
                                $currentPath = trim($currentPath, '/');
                                $registryActive = ($currentPath === 'registry' || strpos($currentPath, 'registry/') === 0);
                            ?>
                            <li <?php echo $registryActive ? 'class="active"' : ''; ?>>
                                <a href="#sidebarRegistry" data-bs-toggle="collapse" <?php echo $registryActive ? 'style="background-color: rgba(91, 106, 248, 0.08); color: #f45d3d;" aria-expanded="true"' : ''; ?>>
                                    <i data-feather="file-text"></i>
                                    <span>Registry Mgmt</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse <?php echo $registryActive ? 'show' : ''; ?>" id="sidebarRegistry">
                                    <ul class="nav-second-level">
                                        <li <?php echo $isActive('registry/calendar') ? 'class="active"' : ''; ?>><a href="/registry/calendar" <?php echo $isActive('registry/calendar') ? 'style="color: #f45d3d; font-weight: 600;"' : ''; ?>>Slot Booking</a></li>
                                        <li <?php echo $isActive('registry/approvedbookings') ? 'class="active"' : ''; ?>><a href="/registry/approvedbookings" <?php echo $isActive('registry/approvedbookings') ? 'style="color: #f45d3d; font-weight: 600;"' : ''; ?>>Approved Slots</a></li>
                                        <li <?php echo $isActive('registry/processedbookings') ? 'class="active"' : ''; ?>><a href="/registry/processedbookings" <?php echo $isActive('registry/processedbookings') ? 'style="color: #f45d3d; font-weight: 600;"' : ''; ?>>Processed Reg</a></li>
                                        <li <?php echo $isActive('registry/missedbookings') ? 'class="active"' : ''; ?>><a href="/registry/missedbookings" <?php echo $isActive('registry/missedbookings') ? 'style="color: #f45d3d; font-weight: 600;"' : ''; ?>>Missed / Overdue</a></li>
                                        <?php /* Registry Document hidden from sidebar (route left active). <li><a href="/registry/registrydoc">Registry Document</a></li> */ ?>
                                    </ul>
                                </div>
                            </li>

                            <!-- <li>
                                <a href="#sidebarranks" data-bs-toggle="collapse">
                                    <i data-feather="award"></i>
                                    <span>Rank Management</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarranks">
                                    <ul class="nav-second-level">
                                        <li><a href="/ranks">Ranks Mgmt</a></li>
                                    </ul>
                                </div>
                            </li>-->
                            <li <?php echo $isActive('ranks') ? 'class="active"' : ''; ?>>
                                <a href="/ranks" <?php echo $isActive('ranks') ? 'style="background-color: rgba(91, 106, 248, 0.08); color: #f45d3d;"' : ''; ?>>
                                    <i data-feather="award"></i>
                                    <span>Ranks Mgmt</span>
                                </a>
                            </li>

                            <!-- Settings opens the unified settings screen; its own
                                 secondary menu covers App/Email/Company/Company Users. -->
                            <?php
                                $currentPath = service('request')->getUri()->getRoutePath();
                                $currentPath = trim($currentPath, '/');
                                $isSettingsActive = ($currentPath === 'settings' || strpos($currentPath, 'settings/') === 0)
                                    && strpos($currentPath, 'settings/paymentplans') !== 0;   // Payment Plans sits under Projects
                            ?>
                            <li <?php echo $isSettingsActive ? 'class="active"' : ''; ?>>
                                <a href="/settings/appsettings" <?php echo $isSettingsActive ? 'style="background-color: rgba(91, 106, 248, 0.08); color: #f45d3d;"' : ''; ?>>
                                    <i data-feather="settings"></i>
                                    <span>Settings</span>
                                </a>
                            </li>
                            <li <?php echo $isActive('admin/enquiries') ? 'class="active"' : ''; ?>>
                                <a href="/admin/enquiries" <?php echo $isActive('admin/enquiries') ? 'style="background-color: rgba(91, 106, 248, 0.08); color: #f45d3d;"' : ''; ?>>
                                    <i data-feather="inbox"></i>
                                    <span>Website Enquiries</span>
                                </a>
                            </li>
                            <li <?php echo $isActive('admin/notifications') ? 'class="active"' : ''; ?>>
                                <a href="/admin/notifications" <?php echo $isActive('admin/notifications') ? 'style="background-color: rgba(91, 106, 248, 0.08); color: #f45d3d;"' : ''; ?>>
                                    <i data-feather="bell"></i>
                                    <span>Notifications Mgmt</span>
                                </a>
                            </li>

                            <?php
                                $currentPath = service('request')->getUri()->getRoutePath();
                                $currentPath = trim($currentPath, '/');
                                $couponsActive = ($currentPath === 'coupons' || strpos($currentPath, 'coupons/') === 0);
                            ?>
                            <li <?php echo $couponsActive ? 'class="active"' : ''; ?>>
                                <a href="#sidebarcoupon" data-bs-toggle="collapse" <?php echo $couponsActive ? 'style="background-color: rgba(91, 106, 248, 0.08); color: #f45d3d;" aria-expanded="true"' : ''; ?>>
                                    <i data-feather="tag"></i>
                                    <span>Credit Notes</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse <?php echo $couponsActive ? 'show' : ''; ?>" id="sidebarcoupon">
                                    <ul class="nav-second-level">
                                        <li <?php echo $isActive('coupons') ? 'class="active"' : ''; ?>><a href="/coupons" <?php echo $isActive('coupons') ? 'style="color: #f45d3d; font-weight: 600;"' : ''; ?>>Manage Credit Notes</a></li>
                                    </ul>
                                </div>
                            </li>

                            <?php
                                $currentPath = service('request')->getUri()->getRoutePath();
                                $currentPath = trim($currentPath, '/');
                                $roiActive = ($currentPath === 'payments/roi' || strpos($currentPath, 'payments/roi/') === 0);
                            ?>
                            <li <?php echo $roiActive ? 'class="active"' : ''; ?>>
                                <a href="#sidebarroi" data-bs-toggle="collapse" <?php echo $roiActive ? 'style="background-color: rgba(91, 106, 248, 0.08); color: #f45d3d;" aria-expanded="true"' : ''; ?>>
                                    <i data-feather="tag"></i>
                                    <span>Discount Codes</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse <?php echo $roiActive ? 'show' : ''; ?>" id="sidebarroi">
                                    <ul class="nav-second-level">
                                        <li <?php echo $isActive('payments/roi-codes') ? 'class="active"' : ''; ?>><a href="/payments/roi-codes" <?php echo $isActive('payments/roi-codes') ? 'style="color: #f45d3d; font-weight: 600;"' : ''; ?>>Manage Discount Codes</a></li>
                                    </ul>
                                </div>
                            </li>

                            <!-- <li>
                                <a href="#sidebarbanner" data-bs-toggle="collapse">
                                    <i data-feather="image"></i>
                                    <span>Banner Management</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarbanner">
                                    <ul class="nav-second-level">
                                        <li><a href="/banners">Manage Banners</a></li>
                                    </ul>
                                </div>
                            </li> -->
                            <li <?php echo $isActive('banners') ? 'class="active"' : ''; ?>>
                                <a href="/banners" <?php echo $isActive('banners') ? 'style="background-color: rgba(91, 106, 248, 0.08); color: #f45d3d;"' : ''; ?>>
                                    <i data-feather="image"></i>
                                    <span>Banners Mgmt</span>
                                </a>
                            </li>
                        <?php } ?>

                        <!-- Un-Paid Menu — retired: the member navigation block below
                             now renders for every member (verified or not), so this
                             partial Property-only menu is no longer needed and would
                             duplicate it. -->
                        <?php
                            $uv = esc(session()->get('verified'));
                            $uarray = [];   // never (handled by the member nav block below)
                            if (strtolower(esc(session()->get('role_name'))) == 'user' && (in_array($uv, $uarray))){
                        ?>
                            <li>
                                <a href="#propertymgmt" data-bs-toggle="collapse">
                                    <span class="gs-tile gs-t-columns"><i data-feather="columns"></i></span>
                                    <span>Property</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="propertymgmt">
                                    <ul class="nav-second-level">
                                        <li><a href="/properties/purchase">Purchase</a></li>
                                    </ul>
                                </div>
                            </li>
                        <?php } ?>

                        <!-- A payment awaiting verification is not an account lock.
                             Keep the member's payment ledger available so they can
                             see progress, a rejection reason, or re-upload a receipt. -->
                        <?php if (strtolower(esc(session()->get('role_name'))) === 'user' && (int) $uv === 11): ?>
                            <?php /* Payments menu item commented out per request.
                            <li>
                                <a href="<?= site_url('payments/my') ?>">
                                    <?php $myPayUnread = (new \App\Models\NotificationModel())->unreadCountByKind((int) session()->get('user_id'), 'payment'); ?>
                                    <span class="gs-tile gs-t-credit-card"><i data-feather="credit-card"></i><span class="badge bg-danger rounded-pill gs-corner nav-badge-my-payments" <?= $myPayUnread > 0 ? '' : 'style="display:none"' ?>><?= (int) $myPayUnread ?></span></span>
                                    <span>Payments</span>
                                </a>
                            </li>
                            */ ?>
                            <?php /* Notifications menu item removed from this block: the member navigation
                               below (which also covers status 11) already shows it, so members with a
                               payment under verification saw it twice.
                            <li>
                                <a href="<?= site_url('notifications') ?>">
                                    <?php $ntfUnreadPending = (new \App\Models\NotificationModel())->unreadCount((int) session()->get('user_id')); ?>
                                    <span class="gs-tile gs-t-bell"><i data-feather="bell"></i><span class="badge bg-danger rounded-pill gs-corner nav-badge-ntf" <?= $ntfUnreadPending > 0 ? '' : 'style="display:none"' ?>><?= $ntfUnreadPending > 99 ? '99+' : (int) $ntfUnreadPending ?></span></span>
                                    <span>Notifications</span>
                                </a>
                            </li>
                            */ ?>
                        <?php endif; ?>

                        <!-- Member navigation — shown to every member from the start
                             (verified or not). Unverified members can SEE every
                             section; the actions inside stay gated until they
                             verify (purchase needs verification, Team/Income/
                             Withdrawals stay behind the downline gate, etc.). -->
                        <?php
                            $uv = esc(session()->get('verified'));
                            $uarray = [0,1,2,3,5,6,7,11];
                            if (strtolower(esc(session()->get('role_name'))) == 'user' && (in_array($uv, $uarray))){
                        ?>
                            <li>
                                <a href="/userbank">
                                    <span class="gs-tile gs-t-server"><i data-feather="server"></i></span>
                                    <span>Bank Accounts</span>
                                </a>
                            </li>    
                            <li>
                                <a href="#propertymgmt" data-bs-toggle="collapse">
                                    <span class="gs-tile gs-t-briefcase"><i data-feather="briefcase"></i></span>
                                    <span>Property</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="propertymgmt">
                                    <ul class="nav-second-level">
                                        <li><a href="/properties/purchase">Purchase</a></li>
                                        <?php if (esc(session()->get('broker_investor')) === 'Broker'): ?>
                                        <li><a href="/properties/held">Hold Properties</a></li>
                                        <li><a href="/properties/inventory">Inventory</a></li>
                                        <?php endif; ?>
                                        <li><a href="/properties/purchasehistory">Purchase History</a></li>
                                    </ul>
                                </div>
                            </li>
                            <?php if (esc(session()->get('broker_investor')) == 'Investor'): // Registry is for investors' units ?>
                            <li <?php echo $isActive('properties/registryprocess') ? 'class="active"' : ''; ?>>
                                <a href="/properties/registryprocess" <?php echo $isActive('properties/registryprocess') ? 'style="background-color: rgba(91, 106, 248, 0.08); color: #f45d3d;"' : ''; ?>>
                                    <span class="gs-tile gs-t-clipboard"><i data-feather="clipboard"></i></span>
                                    <span>Registry Process</span>
                                </a>
                            </li>
                            <?php endif; ?>
                            <?php /* Payments menu item commented out per request.
                            <li>
                                <a href="<?= site_url('payments/my') ?>">
                                    <?php $myPayUnread = (new \App\Models\NotificationModel())->unreadCountByKind((int) session()->get('user_id'), 'payment'); ?>
                                    <span class="gs-tile gs-t-credit-card"><i data-feather="credit-card"></i><span class="badge bg-danger rounded-pill gs-corner nav-badge-my-payments" <?= $myPayUnread > 0 ? '' : 'style="display:none"' ?>><?= (int) $myPayUnread ?></span></span>
                                    <span>Payments</span>
                                </a>
                            </li>
                            */ ?>
                            <?php
                                // Company Teams (Phase 5): a company OWNER manages its team;
                                // an AGENT sees their referral link + sourced customers.
                                try {
                                    $db2  = \Config\Database::connect();
                                    $cbOn = (($db2->table('settings')->select('value')->where('key', 'company_broker_enabled')->get()->getRowArray()['value'] ?? 'false') === 'true');
                                    $meRow = $db2->table('users')->select('entity_type, parent_company_id')->where('id', session()->get('user_id'))->get()->getRowArray() ?: [];
                                } catch (\Throwable $e) { $cbOn = false; $meRow = []; }
                                $isCoOwner = $cbOn && (($meRow['entity_type'] ?? '') === 'Company') && empty($meRow['parent_company_id']);
                                $isCoAgent = !empty($meRow['parent_company_id']);
                            ?>
                            <?php if ($isCoOwner): ?>
                            <li>
                                <a href="<?= site_url('company-team') ?>"><span class="gs-tile gs-t-briefcase"><i data-feather="briefcase"></i></span><span>Company Team</span></a>
                            </li>
                            <?php elseif ($isCoAgent): ?>
                            <li>
                                <a href="<?= site_url('company-team/my-referrals') ?>"><span class="gs-tile gs-t-user-check"><i data-feather="user-check"></i></span><span>My Referrals</span></a>
                            </li>
                            <?php endif; ?>

                            <?php
                                // Team / Income / Withdrawals are hidden until this member
                                // has someone below them in the network. With no downline
                                // there is no team volume, no network income and nothing to
                                // withdraw, so these sections only appear once they have
                                // added their first member. (Same gate on the dashboard.)
                                helper('team');
                                if (member_shows_network()):   // brokers always; investors once they have a downline
                            ?>
                            <li>
                                <a href="#sidebarUsers" data-bs-toggle="collapse">
                                    <span class="gs-tile gs-t-users"><i data-feather="users"></i></span>
                                    <span>My Team</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarUsers">
                                    <ul class="nav-second-level">
                                        <li><a href="/team/direct">Direct Team</a></li>
                                        
                                        <?php 
                                            // Fetch is_partial_pay_allowed directly from the database
                                            $db = \Config\Database::connect();
                                            $currentUserId = session()->get('user_id');
                                            $isPartialPayAllowed = 0;
                                            
                                            if ($currentUserId) {
                                                $userRow = $db->table('users')
                                                              ->select('is_partial_pay_allowed')
                                                              ->where('id', $currentUserId)
                                                              ->get()
                                                              ->getRow();
                                                if ($userRow) {
                                                    $isPartialPayAllowed = $userRow->is_partial_pay_allowed;
                                                }
                                            }

                                            if ($isPartialPayAllowed == 1): 
                                        ?>
                                            <li><a href="/team/unpaid">UnPaid Users</a></li>
                                        <?php endif; ?>

                                        <!-- <li><a href="/team/leaderboard">Leader Board</a></li> -->
                                        <li><a href="/team/teamtree">Tree View</a></li>
                                    </ul>
                                </div>
                            </li>
                            <li>
                                <a href="#sidebarPayment" data-bs-toggle="collapse">
                                    <span class="gs-tile gs-t-pie-chart"><i data-feather="pie-chart"></i></span>
                                    <span>Income</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarPayment">
                                    <ul class="nav-second-level">
                                        <li><a href="/income/directincome">Direct Income</a></li>
                                        <li><a href="/income/passupincome">Passive Income</a></li>
                                        <li><a href="/income/rankupgrade">Rank Upgrade</a></li>
                                        <?php /* Royalty Income hidden & disabled. <li><a href="/income/lifetimeincome">Royalty Income</a></li> */ ?>
                                    </ul>
                                </div>
                            </li>
                            <li>
                                <a href="#sidebarWithdrawal" data-bs-toggle="collapse">
                                    <?php $myWdUnread = (new \App\Models\NotificationModel())->unreadCountByKind((int) session()->get('user_id'), 'withdrawal'); ?>
                                    <span class="gs-tile gs-t-arrow-down-circle"><i data-feather="arrow-down-circle"></i><span class="badge bg-danger rounded-pill gs-corner nav-badge-my-withdrawals" <?= $myWdUnread > 0 ? '' : 'style="display:none"' ?>><?= (int) $myWdUnread ?></span></span>
                                    <span>Withdrawals</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarWithdrawal">
                                    <ul class="nav-second-level">
                                        <li><a href="/withdrawals/pending">Pending Withdrawals</a></li>
                                        <li><a href="/withdrawals/approved">Approved Withdrawals</a></li>
                                        <li><a href="/withdrawals/completed">Completed Withdrawal</a></li>
                                        <li><a href="/withdrawals/rejected">Rejected Withdrawals</a></li>
                                        <li><a href="/withdrawals/history">Withdrawal History</a></li>
                                    </ul>
                                </div>
                            </li>
                            <?php endif; // member_has_downline ?>

                            <?php
                                // Notifications, as a menu item beside the bell. The bell shows
                                // the newest few; this is the full, paged list.
                                $ntfUnread = 0;
                                if (session()->get('user_id')) {
                                    try { $ntfUnread = (new \App\Models\NotificationModel())->unreadCount((int) session()->get('user_id')); }
                                    catch (\Throwable $e) { $ntfUnread = 0; }
                                }
                            ?>
                            <li>
                                <a href="<?= site_url('notifications') ?>">
                                    <span class="gs-tile gs-t-bell"><i data-feather="bell"></i><span class="badge bg-danger rounded-pill gs-corner nav-badge-ntf" id="ntf-menu-badge" <?= $ntfUnread > 0 ? '' : 'style="display:none"' ?>><?= $ntfUnread > 99 ? '99+' : (int) $ntfUnread ?></span></span>
                                    <span>Notifications</span>
                                </a>
                            </li>

                            <?php
                                // Credit Note issuance — visible only when an admin has granted
                                // this verified user the can_create_creditnote permission.
                                $canCreateCn    = 0;
                                $canUpgradeRank = 0;
                                $cnUserId       = session()->get('user_id');
                                if ($cnUserId) {
                                    $cnRow = \Config\Database::connect()->table('users')
                                                ->select('can_create_creditnote, can_upgrade_rank')
                                                ->where('id', $cnUserId)
                                                ->get()
                                                ->getRow();
                                    if ($cnRow) {
                                        $canCreateCn    = (int) $cnRow->can_create_creditnote;
                                        $canUpgradeRank = (int) $cnRow->can_upgrade_rank;
                                    }
                                }
                                if ($canCreateCn === 1):
                            ?>
                            <li>
                                <a href="#sidebarUserCreditNotes" data-bs-toggle="collapse">
                                    <span class="gs-tile gs-t-file-text"><i data-feather="file-text"></i></span>
                                    <span>Credit Notes</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarUserCreditNotes">
                                    <ul class="nav-second-level">
                                        <li><a href="/usercreditnotes/new">Create Credit Note</a></li>
                                        <li><a href="/usercreditnotes">My Credit Notes</a></li>
                                    </ul>
                                </div>
                            </li>
                            <?php endif; ?>

                            <?php
                                // Broker-assigned Credit Notes — visible only to a broker who
                                // has at least one bulk note issued to them (assigned_broker_id).
                                $assignedCnCount = 0;
                                if (!empty($cnUserId) && strtolower((string) session()->get('broker_investor')) === 'broker') {
                                    $assignedCnCount = (int) \Config\Database::connect()->table('coupons')
                                                ->where('assigned_broker_id', (int) $cnUserId)
                                                ->countAllResults();
                                }
                                if ($assignedCnCount > 0):
                            ?>
                            <li>
                                <a href="/brokercreditnotes">
                                    <span class="gs-tile gs-t-gift"><i data-feather="gift"></i></span>
                                    <span>My Credit Notes</span>
                                    <span class="badge bg-success rounded-pill float-end"><?= $assignedCnCount ?></span>
                                </a>
                            </li>
                            <?php endif; ?>

                            <?php
                                // Downline Rank Upgrades — visible only when an admin has granted
                                // this user the can_upgrade_rank capability.
                                if ($canUpgradeRank === 1):
                            ?>
                            <li>
                                <a href="/brokerrank">
                                    <span class="gs-tile gs-t-award"><i data-feather="award"></i></span>
                                    <span>Rank Upgrades</span>
                                </a>
                            </li>
                            <?php endif; ?>
                        <?php } ?>

                        <!-- Accounts staff — two-stage payment verification.
                             Both AccountsA and AccountsB carry verified=8; the
                             role_id (5=AccountsA, 6=AccountsB) decides which stage
                             queue they see. Legacy accounts users (role_id 3)
                             fall through to Stage A. -->
                        <?php
                            $uv  = (int) session()->get('verified');
                            $rid = (int) session()->get('role_id');
                            if ($uv === 8) {
                        ?>
                            <?php if ($rid === 6): // AccountsB — bank receipt confirmation (Stage B) ?>
                            <li>
                                <a href="<?= site_url('/payments/bankconfirm') ?>">
                                    <span class="gs-tile gs-t-pocket"><i data-feather="pocket"></i></span>
                                    <span>Bank Confirm (Stage B)</span>
                                </a>
                            </li>
                            <?php else: // AccountsA (or legacy) — payment details verification (Stage A) ?>
                            <li>
                                <a href="<?= site_url('/payments/received') ?>">
                                    <span class="gs-tile gs-t-pocket"><i data-feather="pocket"></i></span>
                                    <span>Verify Details (Stage A)</span>
                                </a>
                            </li>
                            <?php endif; ?>
                            <li>
                                <a href="<?= site_url('/payments/receivedhistory') ?>">
                                    <span class="gs-tile gs-t-check-circle"><i data-feather="check-circle"></i></span>
                                    <span>Approved History</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?= site_url('/payments/rejecthistory') ?>">
                                    <span class="gs-tile gs-t-crop"><i data-feather="crop"></i></span>
                                    <span>Rejected / Abandoned</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?= site_url('/payments/upcoming') ?>">
                                    <span class="gs-tile gs-t-calendar"><i data-feather="calendar"></i></span>
                                    <span>Upcoming Payments</span>
                                </a>
                            </li>
                        <?php } ?>

                        <!-- User Verifier (verified 9) — KYC verification of registered members.
                             Gated on verified==9 alone: markVerifier() sets verified=9, and
                             newly-created verifiers carry role_id 7 (role_name 'Verification'),
                             so the old role_name=='user' check would have hidden this menu. -->
                        <?php
                            if ((int) session()->get('verified') === 9) {
                        ?>
                            <li>
                                <a href="#sidebarUserApprover" data-bs-toggle="collapse">
                                    <span class="gs-tile gs-t-user-check"><i data-feather="user-check"></i></span>
                                    <span>KYC Verification</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarUserApprover">
                                    <ul class="nav-second-level">
                                        <li><a href="/users/plist">Pending KYC</a></li>
                                        <li><a href="/users/vlist">Verified Users</a></li>
                                        <li><a href="/users/vlist/investor" style="padding-left:2.4rem;">&#8627; Verified Investors</a></li>
                                        <li><a href="/users/vlist/broker" style="padding-left:2.4rem;">&#8627; Verified Brokers</a></li>
                                        <li><a href="/users/rlist">Rejected Users</a></li>
                                    </ul>
                                </div>
                            </li>
                        <?php } ?>

                        <!-- NOTE: verified==10 is unused (never assigned). The former
                             "Account B / withdrawals / credit-notes" and duplicate
                             "User Verifier" menus that keyed off verified 9/10 were
                             removed — verified 9 is now the KYC verifier (above).
                             Withdrawal approval is delegated to the roles below. -->

                        <!-- Company staff by role_id (unique per type; avoids the
                             overloaded `verified` codes). Created via Settings →
                             Create Company User. -->
                        <?php $rid = (int) session()->get('role_id'); ?>

                        <?php if ($rid === 8 || $rid === 9): // Withdrawal Verification (1st / 2nd) ?>
                            <?php
    // Queue sizes, needed for the parent item's badge as well as the sub-items.
    $wdPending = 0; $wdApproved = 0;
    try {
        $wdDb = \Config\Database::connect();
        $wdPending  = (int) $wdDb->table('withdrawals')->where('status', 'pending')->countAllResults();
        $wdApproved = (int) $wdDb->table('withdrawals')->where('status', 'processing')->countAllResults();
    } catch (\Throwable $e) {}
    $wdTotal = $wdPending + $wdApproved;
?>
                            <li>
                                <a href="#sidebarStaffWithdrawal" data-bs-toggle="collapse">
                                    <span class="sidebar-rupee-icon" aria-hidden="true">₹</span>
                                    <span><?= $rid === 9 ? 'Withdrawals (2nd Verify)' : 'Withdrawals (Verify)' ?></span>
                                    <span class="badge badge-notify bg-danger rounded-pill" id="nav-badge-wd-total" <?= $wdTotal > 0 ? '' : 'style="display:none"' ?>><?= $wdTotal ?></span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarStaffWithdrawal">
                                    <ul class="nav-second-level">

                                        <li><a href="/withdrawals/pending">Pending Withdrawals <span class="badge bg-danger rounded-pill float-end" id="nav-badge-wd-pending" <?= $wdPending > 0 ? '' : 'style="display:none"' ?>><?= $wdPending ?></span></a></li>
                                        <li><a href="/withdrawals/approved">Approved Withdrawals <span class="badge bg-warning rounded-pill float-end" id="nav-badge-wd-approved" <?= $wdApproved > 0 ? '' : 'style="display:none"' ?>><?= $wdApproved ?></span></a></li>
                                        <li><a href="/withdrawals/completed">Completed Withdrawals</a></li>
                                        <li><a href="/withdrawals/rejected">Rejected Withdrawals</a></li>
                                    </ul>
                                </div>
                            </li>
                        <?php endif; ?>

                        <?php if ($rid === 10): // Registry Management ?>
                            <li>
                                <a href="#sidebarStaffRegistry" data-bs-toggle="collapse">
                                    <span class="gs-tile gs-t-book-open"><i data-feather="book-open"></i></span>
                                    <span>Registry Mgmt</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarStaffRegistry">
                                    <ul class="nav-second-level">
                                        <li><a href="/registry/calendar">Slot Booking</a></li>
                                        <li><a href="/registry/approvedbookings">Approved Slots</a></li>
                                        <li><a href="/registry/processedbookings">Processed Reg</a></li>
                                        <li><a href="/registry/missedbookings">Missed / Overdue</a></li>
                                        <?php /* Registry Document hidden from sidebar (route left active). <li><a href="/registry/registrydoc">Registry Document</a></li> */ ?>
                                    </ul>
                                </div>
                            </li>
                        <?php endif; ?>


                        <li>
                            <a href="/logout" class="text-danger">
                                <i data-feather="log-out" class="text-danger"></i>
                                <span>Logout</span>
                            </a>
                        </li>
                    </ul>

                    <!-- Action Links (Broker/Investor Codes) -->
                    <?php
                        $turl   = esc(session()->get('tinyurl'));
                        $code   = explode('=', $turl)[0];
                        $brval  = site_url($code . 'br');
                        $inval  = site_url($code . 'in');
                        $role   = strtolower(esc(session()->get('role_name')));
                        $verify = (int) esc(session()->get('verified'));

                        $btnStyle    = 'style="font-weight:600; width:100%;"';
                        $brokerBtn   = fn($cls = 'btn-warning') => "<button class=\"btn {$cls} mb-2 shadow-sm rounded-pill\" id=\"copyBr2Button\" {$btnStyle} data-id=\"{$brval}\"><i data-feather=\"briefcase\" class=\"icon-xs me-1\"></i> Broker Code</button>";
                        $investorBtn = fn($cls = 'btn-primary') => "<button class=\"btn {$cls} shadow-sm rounded-pill\" id=\"copyIn2Button\" {$btnStyle} data-id=\"{$inval}\"><i data-feather=\"pie-chart\" class=\"icon-xs me-1\"></i> Investor Code</button>";

                        $br = null;
                        $in = null;
                        $pp = null;

                        // 'Investor' role only sees Investor Code; all others see both.
                        // Investors additionally see the Broker Code when an admin
                        // has granted it (broker_url_enabled).
                        helper('referral'); // for investor_broker_url_enabled()
                        $brokerInvestor = strtolower(esc(session()->get('broker_investor')));
                        $showBroker = ($brokerInvestor !== 'investor')
                                      || (function_exists('investor_broker_url_enabled') && investor_broker_url_enabled());

                        if ($role === 'user') {
                            match ($verify) {
                                2          => [$br, $in] = [null, null],
                                3          => [
                                    $br = $showBroker ? $brokerBtn() : null,
                                    $in = $investorBtn(),
                                ],
                                6, 7, 8, 9 => [
                                    $br = $showBroker ? $brokerBtn('btn-warning') : null,
                                    $in = $investorBtn('btn-primary'),
                                ],
                                11         => [$br, $in] = [null, null],
                                default    => ($verify <= 1) ? $pp = '<div class="alert alert-danger p-2 text-center rounded-3 fw-bold fs-6 mb-0">Un-Verified User</div>' : null,
                            };
                        }
                    ?>

                    <?php if($br || $in || $pp): ?>
                    <div class="sidebar-codes-section p-3 d-lg-none">
                        <h6 class="text-muted text-uppercase fs-12 fw-bold mb-3 text-center">Share Links</h6>
                        <?= $pp;?>
                        <?= $br;?>
                        <?= $in;?>
                    </div>
                    <?php endif; ?>
                    
                </div>
                <!-- End Sidebar -->
