<div class="mean__menu-wrapper">
                            <div class="main-menu">
                                <nav id="mobile-menu">
                                    <ul>
                                        <li class="active menu-thumb">
                                            <a href="/">Home</a>
                                        </li>
                                        <li><a href="/about">About Us</a></li>

                                        <!-- <li>
                                            <a href="service-details.html">
                                                Services
                                            </a>
                                        </li> -->
                                        <li>
                                            <a href="/projects">
                                                Projects
                                            </a>
                                        </li>
                                        <li>
                                            <a href="/contact">Contact Us</a>
                                        </li>
                                        <li class="mobile-only"><a href="/login"><?= $loginButton ?></a></li>
                                        
                                        <?php if ($logoutButton != 'NULL'){
                                            echo '<li class="mobile-only"><a href="/logout" class="gt-theme-btn">
                                                <span class="gt-text-btn">
                                                    <span class="gt-text-2">'.$logoutButton.'</span>
                                                </span>
                                            </a></li>';
                                        }?>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                        <div class="header-right d-flex justify-content-end align-items-center">
                            <!-- <div class="header-right-icon">
                                <a href="#" class="main-header__search search-toggler">
                                    <i class="fa-regular fa-magnifying-glass"></i>
                                </a>
                            </div> -->
                            <div class="header__hamburger my-auto">
                                <div class="sidebar__toggle">
                                    <div class="header-bar">
                                        <img src="assets/frontend/img/home-1/dot.svg" alt="img">
                                    </div>
                                </div>
                            </div>
                            <a href="/login" class="gt-theme-btn">
                                <span class="gt-text-btn">
                                    <span class="gt-text-2"><?= $loginButton ?></span>
                                </span>
                            </a>
                            <?php if ($logoutButton != 'NULL'){
                                echo '<a href="/logout" class="gt-theme-btn">
                                    <span class="gt-text-btn">
                                        <span class="gt-text-2">'.$logoutButton.'</span>
                                    </span>
                                </a>';
                            }?>
                            
                        </div>