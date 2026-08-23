@extends('buyer.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <h3 class="page-title"> ကိုယ်ရေးအချက်အလက် အသေးစိတ်ကြည့်ရန် </h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('buyer#dashboard') }}"
                            class=" text-decoration-none">ပင်မစာမျက်နှာ</a></li>
                    <li class="breadcrumb-item active" aria-current="page">ကိုယ်ရေးအချက်အလက် အသေးစိတ်ကြည့်ရန်</li>
                </ol>
            </nav>
        </div>
        <hr>

        {{-- ============================================================
    PROFILE PAGE
============================================================ --}}

        <div class="farmer-profile-page">

            <div class="farmer-profile-container">


                {{-- ========================================================
            PAGE HEADER
        ========================================================= --}}

                <div class="profile-page-heading">

                    <div class="profile-heading-icon">

                        <i class="fa-solid fa-user"></i>

                    </div>

                    <h2>
                        ကုမ္ပဏီအသုံးပြုသူ ကိုယ်ရေးအချက်အလက်
                    </h2>

                    <p>
                        ကုမ္ပဏီအသုံးပြုသူ၏ ကိုယ်ရေးအချက်အလက်နှင့်
                        တည်နေရာအချက်အလက်များ
                    </p>

                </div>



                {{-- ========================================================
            PROFILE HERO
        ========================================================= --}}

                <div class="profile-hero">

                    <div class="profile-hero-content">


                        {{-- PROFILE IMAGE --}}

                        <div class="profile-image-wrapper">

                            @if (!empty(Auth::user()->profile))
                                <img src="{{ asset('FarmerProfileImg/' . Auth::user()->profile) }}" alt="Profile Image"
                                    class="profile-image">
                            @else
                                <img src="{{ asset('Image/default.jpg') }}" alt="Profile Image" class="profile-image">
                            @endif


                            <div class="profile-online-dot"></div>

                        </div>



                        {{-- PROFILE NAME --}}

                        <div class="profile-hero-info">

                            <h3>
                                {{ Auth::user()->name ?? 'အမည်မရှိပါ' }}
                            </h3>

                            <p>

                                <i class="fa-solid fa-envelope me-1"></i>

                                {{ Auth::user()->email ?? 'Email မရှိပါ' }}

                            </p>


                            <div class="profile-role-badge">

                                <i class="fa-solid fa-seedling"></i>

                                ကုမ္ပဏီအသုံးပြုသူ

                            </div>

                        </div>



                        {{-- EDIT BUTTON --}}

                        <a href="{{ route('BuyerProfile#edit') }}" class="profile-edit-btn">

                            <i class="fa-solid fa-user-pen"></i>

                            ကိုယ်ရေးအချက်အလက်ပြင်ဆင်ရန်

                        </a>

                    </div>

                </div>



                {{-- ========================================================
            PERSONAL INFORMATION
        ========================================================= --}}

                <div class="profile-section">

                    <div class="profile-section-title">

                        <div class="profile-section-title-icon">

                            <i class="fa-solid fa-id-card"></i>

                        </div>

                        <div>

                            <h4>
                                ကိုယ်ရေးအချက်အလက်
                            </h4>

                            <span>
                                ကုမ္ပဏီအသုံးပြုသူ၏ အခြေခံအချက်အလက်များ
                            </span>

                        </div>

                    </div>



                    <div class="row g-3">


                        {{-- NAME --}}

                        <div class="col-lg-6">

                            <div class="profile-info-card">

                                <div class="d-flex align-items-center gap-3">

                                    <div class="profile-info-icon">

                                        <i class="fa-solid fa-user"></i>

                                    </div>

                                    <div class="profile-info-content">

                                        <div class="profile-info-label">
                                            အမည်
                                        </div>

                                        <div class="profile-info-value">

                                            {{ Auth::user()->name ?? 'အချက်အလက်မရှိပါ' }}

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>



                        {{-- EMAIL --}}

                        <div class="col-lg-6">

                            <div class="profile-info-card">

                                <div class="d-flex align-items-center gap-3">

                                    <div class="profile-info-icon">

                                        <i class="fa-solid fa-envelope"></i>

                                    </div>

                                    <div class="profile-info-content">

                                        <div class="profile-info-label">
                                            အီးမေးလ်
                                        </div>

                                        <div class="profile-info-value">

                                            {{ Auth::user()->email ?? 'အချက်အလက်မရှိပါ' }}

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>



                        {{-- PHONE --}}

                        <div class="col-lg-6">

                            <div class="profile-info-card">

                                <div class="d-flex align-items-center gap-3">

                                    <div class="profile-info-icon">

                                        <i class="fa-solid fa-phone"></i>

                                    </div>

                                    <div class="profile-info-content">

                                        <div class="profile-info-label">
                                            ဖုန်းနံပါတ်
                                        </div>

                                        <div class="profile-info-value">

                                            {{ Auth::user()->phone ?? 'အချက်အလက်မရှိပါ' }}

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>



                        {{-- ADDRESS --}}

                        <div class="col-lg-6">

                            <div class="profile-info-card">

                                <div class="d-flex align-items-center gap-3">

                                    <div class="profile-info-icon">

                                        <i class="fa-solid fa-location-dot"></i>

                                    </div>

                                    <div class="profile-info-content">

                                        <div class="profile-info-label">
                                            လိပ်စာ
                                        </div>

                                        <div class="profile-info-value">

                                            {{ Auth::user()->address ?? 'အချက်အလက်မရှိပါ' }}

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>



                        {{-- TOWNSHIP --}}

                        <div class="col-lg-6">

                            <div class="profile-info-card">

                                <div class="d-flex align-items-center gap-3">

                                    <div class="profile-info-icon">

                                        <i class="fa-solid fa-city"></i>

                                    </div>

                                    <div class="profile-info-content">

                                        <div class="profile-info-label">
                                            မြို့နယ်
                                        </div>

                                        <div class="profile-info-value">

                                            {{ Auth::user()->township ?? 'အချက်အလက်မရှိပါ' }}

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>



                        {{-- STATE REGION --}}

                        <div class="col-lg-6">

                            <div class="profile-info-card">

                                <div class="d-flex align-items-center gap-3">

                                    <div class="profile-info-icon">

                                        <i class="fa-solid fa-map"></i>

                                    </div>

                                    <div class="profile-info-content">

                                        <div class="profile-info-label">
                                            တိုင်းဒေသကြီး / ပြည်နယ်
                                        </div>

                                        <div class="profile-info-value">

                                            {{ Auth::user()->state_region ?? 'အချက်အလက်မရှိပါ' }}

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>



                {{-- ========================================================
            LOCATION INFORMATION
        ========================================================= --}}

                <div class="profile-section">

                    <div class="profile-section-title">

                        <div class="profile-section-title-icon">

                            <i class="fa-solid fa-map-location-dot"></i>

                        </div>

                        <div>

                            <h4>
                                တည်နေရာအချက်အလက်
                            </h4>

                            <span>
                                ကုမ္ပဏီအသုံးပြုသူ၏ တည်နေရာနှင့် ကိုဩဒိနိတ်များ
                            </span>

                        </div>

                    </div>



                    <div class="row g-3 mb-4">


                        {{-- LATITUDE --}}

                        <div class="col-md-6">

                            <div class="coordinate-card">

                                <div class="d-flex align-items-center gap-3">

                                    <div class="profile-info-icon">

                                        <i class="fa-solid fa-location-arrow"></i>

                                    </div>

                                    <div>

                                        <div class="coordinate-label">
                                            Latitude
                                        </div>

                                        <div class="coordinate-value">

                                            {{ Auth::user()->latitude ?? 'မရှိပါ' }}

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>



                        {{-- LONGITUDE --}}

                        <div class="col-md-6">

                            <div class="coordinate-card">

                                <div class="d-flex align-items-center gap-3">

                                    <div class="profile-info-icon">

                                        <i class="fa-solid fa-location-arrow"></i>

                                    </div>

                                    <div>

                                        <div class="coordinate-label">
                                            Longitude
                                        </div>

                                        <div class="coordinate-value">

                                            {{ Auth::user()->longitude ?? 'မရှိပါ' }}

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>



                    {{-- ====================================================
                MAP
            ===================================================== --}}

                    <div class="profile-map-card">

                        <div class="profile-map-header">

                            <div class="profile-map-header-icon">

                                <i class="fa-solid fa-map-location-dot"></i>

                            </div>

                            <div>

                                <h5>
                                    ကုမ္ပဏီအသုံးပြုသူ၏ တည်နေရာ
                                </h5>

                                <span>
                                    Latitude / Longitude အပေါ်အခြေခံ၍
                                    မြေပုံပေါ်တွင် ပြသထားသည်
                                </span>

                            </div>

                        </div>



                        {{-- MAP CONTAINER --}}

                        @if (!empty(Auth::user()->latitude) && !empty(Auth::user()->longitude))
                            <div id="profileLocationMap"></div>
                        @else
                            <div class="profile-no-location">

                                <div class="profile-no-location-icon">

                                    <i class="fa-solid fa-map-location-dot"></i>

                                </div>

                                <h5>
                                    တည်နေရာအချက်အလက် မရှိပါ
                                </h5>

                                <p>
                                    ကုမ္ပဏီအသုံးပြုသူ၏ Latitude နှင့် Longitude
                                    အချက်အလက်များ မရှိသေးပါ။
                                </p>

                            </div>
                        @endif

                    </div>

                </div>



                {{-- ========================================================
            BOTTOM EDIT BUTTON
        ========================================================= --}}

                <div class="text-center mt-3">

                    <a href="{{ route('BuyerProfile#edit') }}" class="profile-edit-btn">

                        <i class="fa-solid fa-user-pen"></i>

                        ကိုယ်ရေးအချက်အလက်ပြင်ဆင်ရန်

                    </a>

                </div>


            </div>

        </div>

    </div>
@endsection

@section('MapJS')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // ============================================================
            // Profile Detail Location
            // Database ထဲက Latitude / Longitude
            // ============================================================

            const profileLatitude =
                @json(Auth::user()->latitude ?? null);

            const profileLongitude =
                @json(Auth::user()->longitude ?? null);


            // ============================================================
            // Profile Information
            // ============================================================

            const profileName =
                @json(Auth::user()->name ?? 'ကုမ္ပဏီအသုံးပြုသူ');


            const profileAddress =
                @json(Auth::user()->address ?? '');


            const profileTownship =
                @json(Auth::user()->township ?? '');


            const profileStateRegion =
                @json(Auth::user()->state_region ?? '');


            // ============================================================
            // Check Profile Location
            // ============================================================

            const hasProfileLocation =
                profileLatitude !== null &&
                profileLongitude !== null &&
                profileLatitude !== '' &&
                profileLongitude !== '' &&
                !isNaN(parseFloat(profileLatitude)) &&
                !isNaN(parseFloat(profileLongitude));


            // ============================================================
            // Create Map Only If Location Exists
            // ============================================================

            if (hasProfileLocation) {

                const latitude =
                    parseFloat(profileLatitude);

                const longitude =
                    parseFloat(profileLongitude);


                console.log(
                    'Profile Latitude:',
                    latitude
                );


                console.log(
                    'Profile Longitude:',
                    longitude
                );


                // ========================================================
                // Create Leaflet Map
                // ========================================================

                const profileMap =
                    L.map(
                        'profileLocationMap', {

                            zoomControl: true,

                            attributionControl: true,

                            dragging: true,

                            scrollWheelZoom: true,

                            doubleClickZoom: true,

                            touchZoom: true

                        }
                    );


                // ========================================================
                // OpenStreetMap
                // ========================================================

                L.tileLayer(
                    'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {

                        maxZoom: 19,

                        attribution: '&copy; OpenStreetMap contributors'

                    }
                ).addTo(profileMap);


                // ========================================================
                // Set Map Center
                // ========================================================

                profileMap.setView(
                    [
                        latitude,
                        longitude
                    ],
                    17
                );


                // ========================================================
                // Custom Profile Location Icon
                // ========================================================

                const profileLocationIcon =
                    L.divIcon({

                        className: 'custom-profile-marker',

                        html: `

                        <div class="profile-marker-wrapper">

                            <div class="profile-marker">

                                <i class="
                                    fa-solid
                                    fa-location-dot
                                "></i>

                            </div>

                        </div>

                    `,

                        iconSize: [
                            70,
                            70
                        ],

                        iconAnchor: [
                            35,
                            63
                        ],

                        popupAnchor: [
                            0,
                            -60
                        ]

                    });


                // ========================================================
                // Create Marker
                // ========================================================

                const profileMarker =
                    L.marker(
                        [
                            latitude,
                            longitude
                        ], {

                            icon: profileLocationIcon,

                            zIndexOffset: 1000

                        }
                    ).addTo(profileMap);


                // ========================================================
                // Marker Popup
                // ========================================================

                profileMarker.bindPopup(`

                <div style="
                    min-width:270px;
                    text-align:center;
                    padding:8px;
                ">

                    <div style="
                        color:#2563eb;
                        font-size:16px;
                        font-weight:800;
                        margin-bottom:10px;
                    ">

                        <i class="
                            fa-solid
                            fa-location-dot
                        "></i>

                        ကုမ္ပဏီအသုံးပြုသူတည်နေရာ

                    </div>


                    <div style="
                        color:#64748b;
                        font-size:12px;
                        margin-bottom:10px;
                    ">

                        ${profileName}

                    </div>


                    <hr style="
                        margin:8px 0 12px;
                        border-color:#e2e8f0;
                    ">


                    <div style="
                        text-align:left;
                        font-size:12px;
                        line-height:1.9;
                        color:#475569;
                    ">


                        <div>

                            <strong>
                                လိပ်စာ
                            </strong>

                            <br>

                            ${profileAddress || 'အချက်အလက်မရှိပါ'}

                        </div>


                        <div>

                            <strong>
                                မြို့နယ်
                            </strong>

                            <br>

                            ${profileTownship || 'အချက်အလက်မရှိပါ'}

                        </div>


                        <div>

                            <strong>
                                တိုင်းဒေသကြီး / ပြည်နယ်
                            </strong>

                            <br>

                            ${profileStateRegion || 'အချက်အလက်မရှိပါ'}

                        </div>


                        <div>

                            <strong>
                                Latitude
                            </strong>

                            ${latitude.toFixed(7)}

                        </div>


                        <div>

                            <strong>
                                Longitude
                            </strong>

                            ${longitude.toFixed(7)}

                        </div>

                    </div>

                </div>

            `);


                // ========================================================
                // Open Popup Automatically
                // ========================================================

                profileMarker.openPopup();


                // ========================================================
                // Fix Leaflet Map Size
                // ========================================================

                setTimeout(function() {

                    profileMap.invalidateSize();

                }, 300);


                // ========================================================
                // Window Resize
                // ========================================================

                window.addEventListener(
                    'resize',
                    function() {

                        profileMap.invalidateSize();

                    }
                );

            } else {

                console.log(
                    'Profile location မရှိပါ။'
                );

            }

        });
    </script>
@endsection
