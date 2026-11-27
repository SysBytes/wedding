<header id="page-header">
    <!-- Header Content -->
    <div class="content-header">
        <!-- Left Section -->
        <div class="content-header-section">
            <!-- Logo -->
            <div class="content-header-item mr-5">
                <a class="link-effect text-pulse-light font-w700" href="{{ route('backoffice.dashboard') }}">
                    <i class="si si-heart"></i>
                    <span class="font-size-xl text-earth">Yeya</span>&amp;<span class="font-size-xl text-earth">Memo</span>
                </a>
            </div>
            <!-- END Logo -->
        </div>
        <!-- END Left Section -->

        <!-- Right Section -->
        <div class="content-header-section">
            <!-- Header Navigation -->
            <!--
            Desktop Navigation, mobile navigation can be found in #sidebar

            If you would like to use the same navigation in both mobiles and desktops, you can use exactly the same markup inside sidebar and header navigation ul lists
            If your sidebar menu includes headings, they won't be visible in your header navigation by default
            If your sidebar menu includes icons and you would like to hide them, you can add the class 'nav-main-header-no-icons'
            -->
            <ul class="nav-main-header d-none">
                <li>
                    <a class="nav-submenu" data-toggle="nav-submenu" href="#">
                        <i class="si si-layers"></i> Menu
                    </a>
                    <ul>
                        <li>
                            <a href=""><i class="si si-cup"></i>Dashboard</a>
                        </li>
                        <li>
                            <a href=""><i class="si si-rocket"></i>Features</a>
                        </li>
                        <li>
                            <a href=""><i class="si si-wallet"></i>Pricing</a>
                        </li>
                        <li>
                            <a href=""><i class="si si-grid"></i>Plan</a>
                        </li>
                        <li>
                            <a href=""><i class="si si-user"></i>Account</a>
                        </li>
                        <li>
                            <a href=""><i class="si si-logout"></i>Logout</a>
                        </li>
                    </ul>
                </li>
            </ul>
            <!-- END Header Navigation -->

            <!-- Toggle Sidebar -->
            <!-- Layout API, functionality initialized in Template._uiApiLayout() -->
            <button type="button" class="btn d-none btn-dual-secondary d-lg-none" data-toggle="layout" data-action="sidebar_toggle">
                Menu <i class="fa fa-navicon ml-5"></i>
            </button>
            <!-- END Toggle Sidebar -->
        </div>
        <!-- END Right Section -->
    </div>
    <!-- END Header Content -->

    <!-- Header Loader -->
    <div id="page-header-loader" class="overlay-header bg-primary">
        <div class="content-header content-header-fullrow text-center">
            <div class="content-header-item">
                <i class="fa fa-sun-o fa-spin text-white"></i>
            </div>
        </div>
    </div>
    <!-- END Header Loader -->
</header>