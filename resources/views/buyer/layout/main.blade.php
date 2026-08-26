<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Field To Market</title>

    {{-- Leaflet CSS --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <!-- plugins:css -->
    <link rel="stylesheet" href=" {{ asset('buyer/assets/vendors/mdi/css/materialdesignicons.min.css') }} ">
    <link rel="stylesheet" href=" {{ asset('buyer/assets/vendors/ti-icons/css/themify-icons.css') }} ">
    <link rel="stylesheet" href=" {{ asset('buyer/assets/vendors/css/vendor.bundle.base.css') }} ">
    <link rel="stylesheet" href=" {{ asset('buyer/assets/vendors/font-awesome/css/font-awesome.min.css') }} ">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/css/all.min.css"
        integrity="sha512-ApSLB1Pd3/bZN8fWB/RG9YhN/7bd9Hkf3AGaE2mPfebjrxagjuBtx2GcgdqIlJkUzwylBo61r9Xa9NmgBI0swA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">

    {{-- map link  --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <!-- endinject -->
    <!-- Plugin css for this page -->
    <link rel="stylesheet" href=" {{ asset('buyer/assets/vendors/font-awesome/css/font-awesome.min.css') }} " />
    <link rel="stylesheet"
        href=" {{ asset('buyer/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css') }} ">
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <!-- endinject -->
    <!-- Layout styles -->
    <link rel="stylesheet" href=" {{ asset('buyer/assets/css/style.css') }} ">
    <link rel="stylesheet" href=" {{ asset('buyer/assets/css/table.css') }} ">
    <link rel="stylesheet" href=" {{ asset('buyer/assets/css/invoice.css') }} ">
    <link rel="stylesheet" href=" {{ asset('buyer/assets/css/dashboard.css') }} ">
    <link rel="stylesheet" href=" {{ asset('buyer/assets/css/profile.css') }} ">
    <link rel="stylesheet" href=" {{ asset('buyer/assets/css/broker.css') }} ">
    <link rel="stylesheet" href=" {{ asset('buyer/assets/css/batch.css') }} ">
    <link rel="stylesheet" href=" {{ asset('buyer/assets/css/warehouse.css') }} ">

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <!-- End layout styles -->
</head>
@yield('css')

<body>
    <div class="container-scroller">
        <!-- partial:partials/_navbar.html -->
        <nav class="navbar default-layout-navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
            <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-start my-3">
                <a class="navbar-brand brand-logo" href="">
                    <img src="{{ asset('Image/logo.jpg') }}" />
                </a>
                <a class="navbar-brand brand-logo-mini" href="index.html"><img src="{{ asset('Image/logo.jpg') }}"
                        alt="logo" /></a>
            </div>
            <div class="navbar-menu-wrapper d-flex align-items-stretch">
                <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
                    <span class="mdi mdi-menu"></span>
                </button>
                <div class="search-field d-none d-md-block">
                    <form class="d-flex align-items-center h-100" action="#">
                        <div class="input-group">
                            <div class="input-group-prepend bg-transparent">
                                <i class="input-group-text border-0 mdi mdi-magnify"></i>
                            </div>
                            <input type="text" class="form-control bg-transparent border-0"
                                placeholder="Search projects">
                        </div>
                    </form>
                </div>
                <ul class="navbar-nav navbar-nav-right me-5">
                    <li class="nav-item nav-profile dropdown">
                        <a class="nav-link dropdown-toggle" id="profileDropdown" href="#"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="nav-profile-img">
                                <img src=" {{ Auth::user()->profile ? asset('FarmerProfileImg/' . Auth::user()->profile) : asset('Image/default.jpg') }}"
                                    class="profile" alt="image">
                                <span class="availability-status online"></span>
                            </div>
                            <div class="nav-profile-text">
                                <p class="mb-1 text-black">{{ Auth::user()->name }}</p>
                            </div>
                        </a>
                        <div class="dropdown-menu navbar-dropdown" aria-labelledby="profileDropdown">
                            <a class="dropdown-item" href="{{ route('BuyerProfile#detail') }}">
                                <i class="mdi mdi-account-details me-2 text-success"></i> ကိုယ်ရေးအချက်အလက်ကြည့်ရန် </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="{{ route('BuyerProfile#buyerDetail') }}">
                                <i class="mdi mdi-office-building-outline me-2 text-primary"></i>
                                ကုမ္ပဏီအချက်အလက်ကြည့်ရန် </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="{{ route('BuyerProfile#passwordDirect') }}">
                                <i class="mdi mdi-lock-reset me-2 text-success"></i> စကားဝှက် ပြောင်းလဲရန် </a>
                            <div class="dropdown-divider"></div>

                            <a class="dropdown-item" href="#">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class=" btn btn-info"><i class="mdi mdi-logout me-2 text-primary"></i>
                                        Signout</button>
                                </form>
                            </a>
                        </div>
                    </li>
                </ul>
            </div>
        </nav>
        <!-- partial -->
        <div class="container-fluid page-body-wrapper mt-3">
            <!-- partial:partials/_sidebar.html -->
            <nav class="sidebar sidebar-offcanvas" id="sidebar">
                <ul class="nav">
                    <li class="nav-item nav-profile">
                        <a href="#" class="nav-link">
                            <div class="nav-profile-image">
                                <img src="{{ Auth::user()->profile ? asset('FarmerProfileImg/' . Auth::user()->profile) : asset('Image/default.jpg') }}"
                                    width="50px" height="50px" class=" rounded-circle" alt="profile" />
                                <span class="login-status online"></span>
                                <!--change to offline or busy as needed-->
                            </div>
                            <div class="nav-profile-text d-flex flex-column">
                                <span class="font-weight-bold mb-2">{{ Auth::user()->name }}</span>
                                {{-- <span class="text-secondary text-small">Project Manager</span> --}}
                            </div>
                            <i class="mdi mdi-bookmark-check text-success nav-profile-badge"></i>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('buyer#dashboard') ? 'text-primary' : '' }}"
                            href="{{ route('buyer#dashboard') }}">
                            <span class="menu-title">ပင်မစာမျက်နှာ</span>
                            <i class="mdi mdi-home menu-icon"></i>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('buyer-order#brokerList') ? 'active' : '' }}"
                            href="{{ route('buyer-order#brokerList') }}">
                            <span class="menu-title">အဝယ်ဒိုင်စာရင်း</span>
                            <i class="fa-solid fa-store menu-icon"></i>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('buyer-order#list') ? 'active' : '' }}"
                            href="{{ route('buyer-order#list') }}">
                            <span class="menu-title">ဝယ်ယူအော်ဒါများ</span>
                            <i class="fa-solid fa-clipboard-list menu-icon"></i>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('brokerPayment#paymentlist') ? 'active' : '' }}"
                            href="{{ route('brokerPayment#paymentlist') }}">
                            <span class="menu-title">ငွေပေးချေမှုမှတ်တမ်း</span>
                            <i class="fa-solid fa-money-bill-transfer menu-icon"></i>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('shipments.list') ? 'text-primary' : '' }}"
                            href="{{ route('shipments.list') }}">
                            <span class="menu-title">ပို့ဆောင်မှုအချက်အလက်</span>
                            <i class="fa-solid fa-truck-fast menu-icon"></i>
                        </a>
                    </li>
                </ul>
            </nav>
            <!-- partial -->
            <div class="main-panel">
                <div class="content-wrapper">

                    @yield('content')

                    @include('sweetalert::alert')

                </div>

                <!-- content-wrapper ends -->
            </div>
            <!-- main-panel ends -->
        </div>
        <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->
    <!-- plugins:js -->
    <script src=" {{ asset('buyer/assets/vendors/js/vendor.bundle.base.js') }} "></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <script src=" {{ asset('buyer/assets/vendors/chart.js/chart.umd.js') }} "></script>
    <script src=" {{ asset('buyer/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.js') }} "></script>
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src=" {{ asset('buyer/assets/js/off-canvas.js') }} "></script>
    <script src=" {{ asset('buyer/assets/js/misc.js') }} "></script>
    <script src=" {{ asset('buyer/assets/js/settings.js') }} "></script>
    <script src=" {{ asset('buyer/assets/js/todolist.js') }} "></script>
    <script src=" {{ asset('buyer/assets/js/jquery.cookie.js') }} "></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="{{ asset('js/sweetalert2.all.min.js') }}"></script>
    <!-- endinject -->
    <!-- Custom js for this page -->
    <script src=" {{ asset('buyer/assets/js/dashboard.js') }} "></script>
    <!-- End custom js for this page -->

    <script src="{{ asset('js/sweetalert2.all.min.js') }}"></script>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    @yield('DeleteData')

    @yield('JS-content')

    @yield('MapJS')
</body>

</html>
