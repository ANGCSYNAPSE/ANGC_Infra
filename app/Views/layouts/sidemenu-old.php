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

                    /* Ensures text and badge placement is correct in expanded mode */
                    #sidebar-menu .side-menu > li > a span:not(.badge) {
                        flex-grow: 1;
                        margin-left: 10px;
                    }

                    #sidebar-menu .side-menu > li > a .badge {
                        margin-left: auto; /* Push badge to the far right */
                        font-size: 10px;
                        padding: 3px 8px;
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

                    /* Hover States */
                    #sidebar-menu .side-menu > li > a:hover,
                    #sidebar-menu .side-menu > li > a:focus,
                    #sidebar-menu .side-menu > li > a[aria-expanded="true"] {
                        background-color: rgba(91, 106, 248, 0.08);
                        color: #5b6af8;
                    }

                    #sidebar-menu .side-menu > li > a:hover i,
                    #sidebar-menu .side-menu > li > a:hover svg,
                    #sidebar-menu .side-menu > li > a[aria-expanded="true"] i,
                    #sidebar-menu .side-menu > li > a[aria-expanded="true"] svg {
                        color: #5b6af8 !important;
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
                        color: #5b6af8;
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
                </style>

                <!--- Sidemenu -->
                <div id="sidebar-menu">

                    <ul class="side-menu">
                        
                        <li>
                            <a href="/dashboard">
                                <i data-feather="home"></i>
                                <span>Dashboard</span>
                                <span class="badge bg-success-subtle text-success rounded-pill"><?= esc(session()->get('role_name')) ?></span>
                            </a>
                        </li>
                        
                        <!-- Admin User -->
                        <?php if (strtolower(esc(session()->get('role_name'))) == 'admin'){ ?>
                            <li>
                                <a href="#projectsmgmt" data-bs-toggle="collapse">
                                    <i data-feather="columns"></i>
                                    <span>Projects</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="projectsmgmt">
                                    <ul class="nav-second-level">
                                        <li><a href="/projects/create">Add Project</a></li>
                                        <li><a href="/projects/list">All Projects</a></li>
                                    </ul>
                                </div>
                            </li>
                            
                            <li>
                                <a href="#sidebarUsers" data-bs-toggle="collapse">
                                    <i data-feather="user-check"></i>
                                    <span>Users</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarUsers">
                                    <ul class="nav-second-level">
                                        <li><a href="/users/vlist">Verified Users</a></li>
                                        <li><a href="/users/pplist">Pending Payment Users</a></li>
                                        <li><a href="/users/plist">Incomplete Profile</a></li>
                                        <li><a href="/users/rlist">Rejected Users</a></li>
                                        <li><a href="/users/clist">Company Users</a></li>
                                        <li><a href="/users/list">Edit Users</a></li>
                                    </ul>
                                </div>
                            </li>

                            <li>
                                <a href="#sidebarPayment" data-bs-toggle="collapse">
                                    <i data-feather="credit-card"></i>
                                    <span>Payment</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarPayment">
                                    <ul class="nav-second-level">
                                        <li><a href="<?= site_url('/payments/received') ?>">Received New</a></li>
                                        <li><a href="<?= site_url('/payments/receivedhistory') ?>">Received History</a></li>
                                    </ul>
                                </div>
                            </li>

                            <li>
                                <a href="#sidebarProperty" data-bs-toggle="collapse">
                                    <i data-feather="box"></i>
                                    <span>Sold Property</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarProperty">
                                    <ul class="nav-second-level">
                                        <li><a href="/properties/soldlist">Sold Properties</a></li>
                                    </ul>
                                </div>
                            </li>

                            <li>
                                <a href="#sidebarTeam" data-bs-toggle="collapse">
                                    <i data-feather="users"></i>
                                    <span>My Team</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarTeam">
                                    <ul class="nav-second-level">
                                        <li><a href="/team/direct">Direct Team</a></li>
                                        <li><a href="/team/leaderboard">Leader Board</a></li>
                                    </ul>
                                </div>
                            </li>

                            <li>
                                <a href="#sidebarIncome" data-bs-toggle="collapse">
                                    <i data-feather="pie-chart"></i>
                                    <span>Income</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarIncome">
                                    <ul class="nav-second-level">
                                        <li><a href="/income/admindirectincome">Direct Income</a></li>
                                        <li><a href="/income/adminpassupincome">Pass UP Bonus</a></li>
                                        <li><a href="/income/adminrankincome">Rank Income</a></li>
                                        <li><a href="/income/adminlti">Royalty Income</a></li>
                                    </ul>
                                </div>
                            </li>

                            <li>
                                <a href="#sidebarWithdrawal" data-bs-toggle="collapse">
                                    <i data-feather="arrow-down-circle"></i>
                                    <span>Withdrawals</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarWithdrawal">
                                    <ul class="nav-second-level">
                                        <li><a href="/withdrawals/pending">Pending Withdrawals</a></li>
                                        <li><a href="/withdrawals/approved">Approved Withdrawals</a></li>
                                        <li><a href="/withdrawals/completed">Completed Withdrawal</a></li>
                                    </ul>
                                </div>
                            </li>
                            
                            <li>
                                <a href="#sidebarRegistry" data-bs-toggle="collapse">
                                    <i data-feather="file-text"></i>
                                    <span>Registry Mgmt</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarRegistry">
                                    <ul class="nav-second-level">
                                        <li><a href="/registry/calendar">Slot Booking</a></li>
                                        <li><a href="/registry/approvedbookings">Approved Slots</a></li>
                                        <li><a href="/registry/processedbookings">Processed Reg</a></li>
                                    </ul>
                                </div>
                            </li>

                            <li>
                                <a href="#sidebarranks" data-bs-toggle="collapse">
                                    <i data-feather="award"></i>
                                    <span>Rank Management</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarranks">
                                    <ul class="nav-second-level">
                                        <li><a href="/ranks">Manage Ranks</a></li>
                                    </ul>
                                </div>
                            </li>

                            <li>
                                <a href="#sidebarsettings" data-bs-toggle="collapse">
                                    <i data-feather="settings"></i>
                                    <span>Settings</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarsettings">
                                    <ul class="nav-second-level">
                                        <li><a href="/settings/mailsettings">Email Settings</a></li>
                                        <li><a href="/settings/appsettings">App Settings</a></li>
                                        <li><a href="/admin/updateranks">Calculate Ranks & Rewards</a></li>
                                    </ul>
                                </div>
                            </li>

                            <li>
                                <a href="#sidebarcoupon" data-bs-toggle="collapse">
                                    <i data-feather="tag"></i>
                                    <span>Coupon Management</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarcoupon">
                                    <ul class="nav-second-level">
                                        <li><a href="/coupons">Manage Coupons</a></li>
                                    </ul>
                                </div>
                            </li>

                            <li>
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
                            </li>
                        <?php } ?>

                        <!-- Un-Paid Menu -->
                        <?php 
                            $uv = esc(session()->get('verified'));
                            $uarray = [2];
                            if (strtolower(esc(session()->get('role_name'))) == 'user' && (in_array($uv, $uarray))){ 
                        ?>
                            <li>
                                <a href="#propertymgmt" data-bs-toggle="collapse">
                                    <i data-feather="columns"></i>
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

                        <!-- Paid and Company Users -->
                        <?php 
                            $uv = esc(session()->get('verified'));
                            $uarray = [3,6,7];
                            if (strtolower(esc(session()->get('role_name'))) == 'user' && (in_array($uv, $uarray))){ 
                        ?>
                            <li>
                                <a href="/userbank">
                                    <i data-feather="server"></i>
                                    <span>Bank Accounts</span>
                                </a>
                            </li>    
                            <li>
                                <a href="#propertymgmt" data-bs-toggle="collapse">
                                    <i data-feather="briefcase"></i>
                                    <span>Property</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="propertymgmt">
                                    <ul class="nav-second-level">
                                        <li><a href="/properties/purchase">Purchase</a></li>
                                        <li><a href="/properties/purchasehistory">Purchase History</a></li>
                                        <?php 
                                            if (esc(session()->get('broker_investor'))=='Investor'){
                                                echo '<li><a href="/properties/registryprocess">Registry Process</a></li>';    
                                        } ?>
                                        
                                    </ul>
                                </div>
                            </li>
                            <li>
                                <a href="#sidebarUsers" data-bs-toggle="collapse">
                                    <i data-feather="users"></i>
                                    <span>My Team</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarUsers">
                                    <ul class="nav-second-level">
                                        <li><a href="/team/direct">Direct Team</a></li>
                                        <li><a href="/team/leaderboard">Leader Board</a></li>
                                        <li><a href="/team/teamtree">Tree View</a></li>
                                    </ul>
                                </div>
                            </li>
                            <li>
                                <a href="#sidebarPayment" data-bs-toggle="collapse">
                                    <i data-feather="pie-chart"></i>
                                    <span>Income</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarPayment">
                                    <ul class="nav-second-level">
                                        <li><a href="/income/directincome">Direct Income</a></li>
                                        <li><a href="/income/passupincome">Pass UP Bonus</a></li>
                                        <li><a href="/income/rankincome">Rank Income</a></li>
                                        <li><a href="/income/lifetimeincome">Royalty Income</a></li>
                                    </ul>
                                </div>
                            </li>
                            <li>
                                <a href="#sidebarWithdrawal" data-bs-toggle="collapse">
                                    <i data-feather="arrow-down-circle"></i>
                                    <span>Withdrawals</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarWithdrawal">
                                    <ul class="nav-second-level">
                                        <li><a href="/withdrawals/pending">Pending Withdrawals</a></li>
                                        <li><a href="/withdrawals/approved">Approved Withdrawals</a></li>
                                        <li><a href="/withdrawals/completed">Completed Withdrawal</a></li>
                                    </ul>
                                </div>
                            </li>
                        <?php } ?>

                        <!-- For Account A User - Approve Received Payments -->
                        <?php 
                            $uv = esc(session()->get('verified'));
                            $uarray = [8];
                            if (strtolower(esc(session()->get('role_name'))) == 'user' && (in_array($uv, $uarray))){ 
                        ?>
                            <li>
                                <a href="<?= site_url('/payments/received') ?>">
                                    <i data-feather="pocket"></i>
                                    <span>New Payments</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?= site_url('/payments/receivedhistory') ?>">
                                    <i data-feather="check-circle"></i>
                                    <span>Approved History</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?= site_url('/payments/rejecthistory') ?>">
                                    <i data-feather="crop"></i>
                                    <span>Rejected History</span>
                                </a>
                            </li>
                        <?php } ?>

                        <!-- For Account B User - Approve Withdrawals & Generate Credit Notes -->
                        <?php 
                            $uv = esc(session()->get('verified'));
                            $uarray = [9];
                            if (strtolower(esc(session()->get('role_name'))) == 'user' && (in_array($uv, $uarray))){ 
                        ?>
                            <li>
                                <a href="#userSendPayments" data-bs-toggle="collapse">
                                    <i data-feather="pocket"></i>
                                    <span>Payment</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="userSendPayments">
                                    <ul class="nav-second-level">
                                        <li><a href="<?= site_url('/payments/send') ?>">Send Payment</a></li>
                                    </ul>
                                </div>
                            </li>
                            <li>
                                <a href="<?= site_url('/payments/creditnotes') ?>">
                                    <i data-feather="clipboard"></i>
                                    <span>Credit Notes</span>
                                </a>
                            </li>
                        <?php } ?>

                        <!-- For User Verifier -->
                        <?php 
                            $uv = esc(session()->get('verified'));
                            $uarray = [10];
                            if (strtolower(esc(session()->get('role_name'))) == 'user' && (in_array($uv, $uarray))){ 
                        ?>
                            <li>
                                <a href="#sidebarUserApprover" data-bs-toggle="collapse">
                                    <i data-feather="user-check"></i>
                                    <span>Users</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarUserApprover">
                                    <ul class="nav-second-level">
                                        <li><a href="/users/vlist">Verified Users</a></li>
                                        <li><a href="/users/plist">Pending KYC</a></li>
                                        <li><a href="/users/rlist">Rejected Users</a></li>
                                        <li><a href="/users/clist">Company Users</a></li>
                                    </ul>
                                </div>
                            </li>                       
                        <?php } ?>

                        <li class="d-lg-none">
                            <a href="/">
                                <i data-feather="monitor"></i>
                                <span>Homepage</span>
                            </a>
                        </li>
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

                        if ($role === 'user') {
                            match ($verify) {
                                2          => [$br, $in] = [$brokerBtn('btn-warning d-none'), $investorBtn('btn-primary d-none')],
                                3          => [$br, $in] = [$brokerBtn(), $investorBtn()],
                                6, 7, 8, 9 => [$br, $in] = [$brokerBtn('btn-warning'), $investorBtn('btn-primary')],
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