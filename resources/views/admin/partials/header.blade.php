<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
</head>

<div class="app-brand demo">
    <a href="#" class="app-brand-link">

  <span class="app-brand-text text-uppercase demo menu-text fw-bolder ms-2">

        <img src="{{asset('assets/img/in.png')}}" alt="LOGO" class="img-fluid" style="max-height: 100px;">
</span>

    </a>

    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
        <i class="bx bx-chevron-left bx-sm align-middle"></i>
    </a>
</div>

<div class="menu-inner-shadow"></div>
<ul class="menu-inner py-1">
    <!-- Dashboard -->
    <li class="menu-item active">
        <a href="#" class="menu-link">
            <i class="menu-icon tf-icons bx bx-home-circle"></i>
            <div data-i18n="Analytics">BINA.AZ</div>
        </a>
    </li>


    <li class="menu-header small text-uppercase">
        <span class="menu-header-text">Pages</span>
    </li>

    {{--USERS--}}
    <li class="menu-item">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
            <i class="fa-solid fa-user"></i>
            <div data-i18n="Account Settings">User</div>
        </a>
        <ul class="menu-sub">

            <li class="menu-item">
                <a href="{{route('admin.users.index')}}" class="menu-link">
                    <div data-i18n="Account">Show Users</div>
                </a>
            </li>
        </ul>
    </li>

    {{--AGENCY--}}
    <li class="menu-item">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
            <i class="fa-solid fa-building"></i>
            <div data-i18n="Account Settings">Agency</div>
        </a>
        <ul class="menu-sub">

            <li class="menu-item">
                <a href="{{route('admin.agencies.index')}}" class="menu-link">
                    <div data-i18n="Account">Show Agencies</div>
                </a>
            </li>
        </ul>
    </li>

    {{--COMPLEX--}}
    <li class="menu-item">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
            <i class="fa-solid fa-building"></i>
            <div data-i18n="Account Settings">Complex</div>
        </a>
        <ul class="menu-sub">

            <li class="menu-item">
                <a href="{{route('admin.complex.index')}}" class="menu-link">
                    <div data-i18n="Account">Show Complex</div>
                </a>
            </li>
        </ul>
    </li>

    {{--CATEGORY--}}
    <li class="menu-item">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
            <i class="fa-solid fa-gear"></i>
            <div data-i18n="Account Settings">Category</div>
        </a>
        <ul class="menu-sub">
            <li class="menu-item">
                <a href="{{route('admin.categories.create')}}" class="menu-link">
                    <div data-i18n="Account">Add Category</div>
                </a>
            </li>

            <li class="menu-item">
                <a href="{{route('admin.categories.index')}}" class="menu-link">
                    <div data-i18n="Account">Show Categories</div>
                </a>
            </li>
        </ul>
    </li>

    {{--PROPERTY LISTING--}}
    <li class="menu-item">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
            <i class="fa-solid fa-bullhorn"></i>
            <div data-i18n="Account Settings">Property</div>
        </a>
        <ul class="menu-sub">
            <li class="menu-item">
                <a href="{{route('admin.listings.index')}}" class="menu-link">
                    <div data-i18n="Account">Show Property</div>
                </a>
            </li>
        </ul>
    </li>

    {{--METRO--}}
    <li class="menu-item">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
            <i class="fa-solid fa-train-subway"></i>
            <div data-i18n="Account Settings">Metro</div>
        </a>
        <ul class="menu-sub">
            <li class="menu-item">
                <a href="{{route('admin.metros.create')}}" class="menu-link">
                    <div data-i18n="Account">Add Metro</div>
                </a>
            </li>

            <li class="menu-item">
                <a href="{{route('admin.metros.index')}}" class="menu-link">
                    <div data-i18n="Account">Show Metros</div>
                </a>
            </li>
        </ul>
    </li>

</ul>
</aside>
<!-- / Menu -->

<!-- Layout container -->
<div class="layout-page">
    <!-- Navbar -->
    <nav
        class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
        id="layout-navbar"
    >
        <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
            <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                <i class="bx bx-menu bx-sm"></i>
            </a>
        </div>

        <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
            <!-- Search -->

            <!-- /Search -->

            <ul class="navbar-nav flex-row align-items-center ms-auto">
                <!-- Place this tag where you want the button to render. -->


                <!-- User -->
                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                        <div class="avatar avatar-online">
                            <img src="{{asset('admin/assets/img/avatars/1.png')}}" alt
                                 class="w-px-40 h-auto rounded-circle"/>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="#">
                                <div class="d-flex">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar avatar-online">
                                            <img src="{{asset('admin/assets/img/avatars/1.png')}}" alt
                                                 class="w-px-40 h-auto rounded-circle"/>
                                        </div>
                                    </div>

                                    <div class="flex-grow-1">
                                        <span class="fw-semibold d-block">Admin</span>

                                    </div>

                                </div>
                            </a>
                        </li>
                        <li>
                            <a style="margin-left: 25px; color: #471396" href="">Settings</a>
                        </li>
                        <li>
                            <form action="" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="bx bx-power-off me-2"></i>
                                    <span class="align-middle">Logout</span>
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
                <!--/ User -->
            </ul>
        </div>
    </nav>


    <!-- / Navbar -->
