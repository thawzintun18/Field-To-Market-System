<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Field To Market System</title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    <!-- Favicons -->
    <link href=" {{ asset('farmer/assets/img/favicon.png') }} " rel="icon">
    <link href=" {{ asset('farmer/assets/img/apple-touch-icon.png') }} " rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />



    <!-- Vendor CSS Files -->
    {{-- <link href=" {{ asset('farmer/assets/vendor/bootstrap/css/bootstrap.min.css') }} " rel="stylesheet"> --}}
    <link href=" {{ asset('farmer/assets/vendor/bootstrap-icons/bootstrap-icons.css') }} " rel="stylesheet">
    <link href=" {{ asset('farmer/assets/vendor/aos/aos.css') }} " rel="stylesheet">
    <link href=" {{ asset('farmer/assets/vendor/glightbox/css/glightbox.min.css') }} " rel="stylesheet">
    <link href=" {{ asset('farmer/assets/vendor/swiper/swiper-bundle.min.css') }} " rel="stylesheet">

    <!-- Main CSS File -->
    <link href=" {{ asset('farmer/assets/css/main.css') }} " rel="stylesheet">

    <link href=" {{ asset('farmer/assets/css/table.css') }} " rel="stylesheet">

    <link href=" {{ asset('farmer/assets/css/voucher.css') }} " rel="stylesheet">

    <link href=" {{ asset('farmer/assets/css/dashboard.css') }} " rel="stylesheet">

    <link href=" {{ asset('farmer/assets/css/broker.css') }} " rel="stylesheet">

    <link href=" {{ asset('farmer/assets/css/crop.css') }} " rel="stylesheet">

    <link href=" {{ asset('farmer/assets/css/purchaserequest.css') }} " rel="stylesheet">

    <link href=" {{ asset('farmer/assets/css/paymentAcc.css') }} " rel="stylesheet">

    <link href=" {{ asset('farmer/assets/css/profile.css') }} " rel="stylesheet">

    <link href=" {{ asset('farmer/assets/css/buyer.css') }} " rel="stylesheet">


    {{-- map --}}
    {{-- <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" /> --}}

    <link rel="stylesheet" href="https://unpkg.com/leaflet-draw@1.0.4/dist/leaflet.draw.css" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    {{-- <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" /> --}}

    <!-- =======================================================
  * Template Name: CoreBiz
  * Template URL: https://bootstrapmade.com/corebiz-bootstrap-business-template/
  * Updated: Aug 30 2025 with Bootstrap v5.3.8
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->

    {{-- map link  --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    {{-- slide crop button carousel  --}}
    <style>
        .slider {
            overflow: hidden;
            white-space: nowrap;
            width: 100%;
            padding: 20px 0;
        }

        .slide-track:hover {
            animation-play-state: paused;
        }

        .slide-track {
            display: inline-flex;
            animation: scroll 15s linear infinite;
        }

        .slide-track button {
            margin-right: 25px;
            border-radius: 30px;
        }

        @keyframes scroll {
            from {
                transform: translateX(100%);
            }

            to {
                transform: translateX(-100%);
            }
        }


        /* for select box in farmer crop list page */
        .form-select:focus {
            box-shadow: none;
        }

        .form-select {
            background-color: transparent;
            font-size: 15px;
            color: #444;
        }

        .bg-white.shadow-sm {
            transition: .3s;
        }

        .bg-white.shadow-sm:hover {
            box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15) !important;
            transform: translateY(-2px);
        }

    </style>
</head>

<body class="index-page">

    <header id="header" class="header sticky-top">

        <div class="topbar d-flex align-items-center dark-background">
            <div class="container d-flex justify-content-center justify-content-md-between">
                <div class="contact-info d-flex align-items-center">
                    <i class="bi bi-envelope d-flex align-items-center"><a href="{{ route('farmer#dashboard') }}">
                            {{ Auth::user()->name }} </a></i>
                    <i class="bi bi-phone d-flex align-items-center ms-4"><span>{{ Auth::user()->phone }}</span></i>
                </div>
            </div>
        </div><!-- End Top Bar -->

        <div class="branding d-flex align-items-cente">

            <div class="container position-relative d-flex align-items-center justify-content-between">
                <a href="index.html" class="logo d-flex align-items-center">
                    <!-- Uncomment the line below if you also wish to use an image logo -->
                    <!-- <img src="assets/img/logo.webp" alt=""> -->
                    <h1 class="sitename">FieldToMarket</h1>
                </a>

                <nav id="navmenu" class="navmenu">

    <ul>

        <li>
            <a href="{{ route('farmer#dashboard') }}"
                class="{{ request()->routeIs('farmer#dashboard') ? 'active' : '' }}">
                ပင်မစာမျက်နှာ
            </a>
        </li>

        <li>
            <a href="{{ route('farmer#list') }}"
                class="{{ request()->routeIs('farmer#list') ? 'active' : '' }}">
                စိုက်ပျိုးမြေများ
            </a>
        </li>

        <li>
            <a href="{{ route('farmer-crop#list') }}"
                class="{{ request()->routeIs('farmer-crop#list') ? 'active' : '' }}">
                သီးနှံစိုက်ပျိုးမှု
            </a>
        </li>

        <li>
            <a href="{{ route('farmer_purchase_request#list') }}"
                class="{{ request()->routeIs('farmer_purchase_request#list') ? 'active' : '' }}">
                အဝယ်ဒိုင်တောင်းဆိုချက်များ
            </a>
        </li>

        <li>
            <a href="{{ route('farmer_purchase#list') }}"
                class="{{ request()->routeIs('farmer_purchase#list') ? 'active' : '' }}">
                ရောင်းချမှုမှတ်တမ်းများ
            </a>
        </li>


        {{-- ================================
             FARMER PROFILE DROPDOWN
        ================================= --}}
        <li class="profile-dropdown">

            <a href="#"
                class="profile-dropdown-toggle">

                <img src="{{ Auth::user()->profile
                    ? asset('FarmerProfileImg/' . Auth::user()->profile)
                    : asset('Image/default.jpg') }}"
                    width="40"
                    height="40"
                    class="rounded-circle">

                <span>
                    {{ Auth::user()->name ?? 'လယ်သမား' }}
                </span>

                <i class="bi bi-chevron-down"></i>

            </a>


            <ul class="profile-dropdown-menu">

                <li>
                    <a href="{{ route('farmerProfile#detail') }}"
                        class="profile-dropdown-item">
                        <span>ကိုယ်ရေးအချက်အလက်</span>
                        <i class="bi bi-person-circle"></i>
                    </a>
                </li>


                <li>
                    <a href="{{ route('farmerProfile#passwordDirect') }}"
                        class="profile-dropdown-item">
                        <span>စကားဝှက်ပြောင်းမည်</span>
                        <i class="bi bi-key"></i>
                    </a>
                </li>


                <li>
                    <a href="{{ route('farmer#paymentList') }}"
                        class="profile-dropdown-item">
                        <span>ငွေလက်ခံအကောင့်များ</span>
                        <i class="bi bi-wallet2"></i>
                    </a>
                </li>


                <li class="profile-logout">

                    <form action="{{ route('logout') }}"
                        method="POST">

                        @csrf

                        <button type="submit">

                            <i class="bi bi-box-arrow-right"></i>

                            ထွက်မည်

                        </button>

                    </form>

                </li>

            </ul>

        </li>

    </ul>


    {{-- Mobile Toggle --}}
    <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>

</nav>

            </div>

        </div>

    </header>

    <div class="main">

        @yield('content')

        @include('sweetalert::alert')


    </div>

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Preloader -->
    <div id="preloader">
        <div></div>
        <div></div>
        <div></div>
        <div></div>
    </div>

    <!-- Vendor JS Files -->
    {{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> --}}
    {{-- <script src=" {{ asset('farmer/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }} "></script> --}}
    <script src=" {{ asset('farmer/assets/vendor/php-email-form/validate.js') }} "></script>
    <script src=" {{ asset('farmer/assets/vendor/aos/aos.js') }} "></script>
    <script src=" {{ asset('farmer/assets/vendor/glightbox/js/glightbox.min.js') }} "></script>
    <script src=" {{ asset('farmer/assets/vendor/purecounter/purecounter_vanilla.js') }} "></script>
    <script src=" {{ asset('farmer/assets/vendor/waypoints/noframework.waypoints.js') }} "></script>
    <script src=" {{ asset('farmer/assets/vendor/swiper/swiper-bundle.min.js') }} "></script>
    <script src=" {{ asset('farmer/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js') }} "></script>
    <script src=" {{ asset('farmer/assets/vendor/isotope-layout/isotope.pkgd.min.js') }} "></script>

    <!-- Main JS File -->
    <script src=" {{ asset('farmer/assets/js/main.js') }} "></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="{{ asset('js/sweetalert2.all.min.js') }}"></script>

    {{-- map  --}}


    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script src="https://unpkg.com/leaflet-draw@1.0.4/dist/leaflet.draw.js"></script>
    <script src="https://unpkg.com/esri-leaflet@3.0.16/dist/esri-leaflet.js"></script>
    <script src="https://unpkg.com/esri-leaflet-vector@4.2.8/dist/esri-leaflet-vector.js"></script>

    <script>
        function loadFile(event) {
            var output = document.getElementById('output');

            var reader = new FileReader()

            reader.onload = function() {
                output.src = reader.result;
                output.style.display = "block";
            }

            reader.readAsDataURL(event.target.files[0])
        }

    </script>

    @yield('DeleteData')
    @yield('JS-content')
    @yield('MapJs')
</body>

</html>
