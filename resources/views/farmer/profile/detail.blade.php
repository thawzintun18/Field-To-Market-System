@extends('farmer.layout.main')

@section('content')
    <div class="container">
        <div class="d-md-flex justify-content-start my-5">
            <div class="d-flex justify-content-start">
                <h3 class=" fw-bold">ကိုယ်ရေးအချက်အလက် အသေးစိတ်ကြည့်ရန်</h3>
            </div>
        </div>

        {{-- ============================================================
    FARMER PROFILE DETAIL
============================================================ --}}

        <div class="farmer-profile-page">

            <div class="container py-4 py-lg-5">

                {{-- ====================================================
            PAGE HEADER
        ===================================================== --}}
                <div class="profile-page-header mb-4">

                    <div>
                        <span class="profile-small-title">
                            <i class="fa-solid fa-user-circle"></i>
                            လယ်သမားကိုယ်ရေးအချက်အလက်
                        </span>

                        <h2 class="profile-main-title">
                            ကိုယ်ရေးအချက်အလက်အသေးစိတ်
                        </h2>

                        <p class="profile-subtitle">
                            သင့်၏ ကိုယ်ရေးအချက်အလက်များနှင့် တည်နေရာကို
                            အသေးစိတ်ကြည့်ရှုနိုင်ပါသည်။
                        </p>
                    </div>

                </div>


                {{-- ====================================================
            PROFILE HERO
        ===================================================== --}}
                <div class="profile-hero-card mb-4">

                    <div class="profile-hero-overlay"></div>

                    <div class="profile-hero-content">

                        {{-- PROFILE IMAGE --}}
                        <div class="profile-image-box">

                            @if (!empty(Auth::user()->profile))
                                <img src="{{ asset(Auth::user()->profile == null ? 'default/profile.jpg' : 'FarmerProfileImg/' . Auth::user()->profile) }}"
                                    alt="Profile" class="farmer-profile-image">
                            @else
                                <div class="default-profile-icon">

                                    <i class="fa-solid fa-user"></i>

                                </div>
                            @endif

                            <div class="profile-online-dot"></div>

                        </div>


                        {{-- PROFILE NAME --}}
                        <div class="profile-hero-info">

                            <span class="profile-role">
                                <i class="fa-solid fa-seedling"></i>
                                လယ်သမား
                            </span>

                            <h3>
                                {{ Auth::user()->name }}
                            </h3>

                            <p>
                                <i class="fa-solid fa-envelope"></i>
                                {{ Auth::user()->email }}
                            </p>

                        </div>


                        {{-- EDIT BUTTON --}}
                        <div class="profile-edit-wrapper">

                            <a href="{{ route('farmerProfile#edit') }}" class="profile-edit-btn">

                                <i class="fa-solid fa-user-pen"></i>

                                <span>
                                    ကိုယ်ရေးအချက်အလက်ပြင်ဆင်ရန်
                                </span>

                                <i class="fa-solid fa-arrow-right edit-arrow"></i>

                            </a>

                        </div>

                    </div>

                </div>


                {{-- ====================================================
            INFORMATION SECTION
        ===================================================== --}}
                <div class="row g-4">


                    {{-- =================================================
                PERSONAL INFORMATION
            ================================================== --}}
                    <div class="col-lg-7">

                        <div class="information-card">

                            <div class="information-card-header">

                                <div class="header-icon">

                                    <i class="fa-solid fa-id-card"></i>

                                </div>

                                <div>

                                    <h4>
                                        ကိုယ်ရေးအချက်အလက်
                                    </h4>

                                    <p>
                                        သင့်အကောင့်တွင် သိမ်းဆည်းထားသော
                                        ကိုယ်ရေးအချက်အလက်များ
                                    </p>

                                </div>

                            </div>


                            <div class="information-list">


                                {{-- NAME --}}
                                <div class="profile-info-item">

                                    <div class="info-icon name-icon">
                                        <i class="fa-solid fa-user"></i>
                                    </div>

                                    <div class="info-content">

                                        <span>
                                            အမည်
                                        </span>

                                        <strong>
                                            {{ Auth::user()->name ?: 'မရှိပါ' }}
                                        </strong>

                                    </div>

                                    <i class="fa-solid fa-angle-right info-arrow"></i>

                                </div>


                                {{-- EMAIL --}}
                                <div class="profile-info-item">

                                    <div class="info-icon email-icon">
                                        <i class="fa-solid fa-envelope"></i>
                                    </div>

                                    <div class="info-content">

                                        <span>
                                            အီးမေးလ်
                                        </span>

                                        <strong>
                                            {{ Auth::user()->email ?: 'မရှိပါ' }}
                                        </strong>

                                    </div>

                                    <i class="fa-solid fa-angle-right info-arrow"></i>

                                </div>


                                {{-- PHONE --}}
                                <div class="profile-info-item">

                                    <div class="info-icon phone-icon">
                                        <i class="fa-solid fa-phone"></i>
                                    </div>

                                    <div class="info-content">

                                        <span>
                                            ဖုန်းနံပါတ်
                                        </span>

                                        <strong>
                                            {{ Auth::user()->phone ?: 'မရှိပါ' }}
                                        </strong>

                                    </div>

                                    <i class="fa-solid fa-angle-right info-arrow"></i>

                                </div>


                                {{-- ADDRESS --}}
                                <div class="profile-info-item">

                                    <div class="info-icon address-icon">
                                        <i class="fa-solid fa-house"></i>
                                    </div>

                                    <div class="info-content">

                                        <span>
                                            လိပ်စာ
                                        </span>

                                        <strong>
                                            {{ Auth::user()->address ?: 'မရှိပါ' }}
                                        </strong>

                                    </div>

                                    <i class="fa-solid fa-angle-right info-arrow"></i>

                                </div>


                                {{-- TOWNSHIP --}}
                                <div class="profile-info-item">

                                    <div class="info-icon township-icon">
                                        <i class="fa-solid fa-map-location-dot"></i>
                                    </div>

                                    <div class="info-content">

                                        <span>
                                            မြို့နယ်
                                        </span>

                                        <strong>
                                            {{ Auth::user()->township ?: 'မရှိပါ' }}
                                        </strong>

                                    </div>

                                    <i class="fa-solid fa-angle-right info-arrow"></i>

                                </div>


                                {{-- STATE / REGION --}}
                                <div class="profile-info-item">

                                    <div class="info-icon region-icon">
                                        <i class="fa-solid fa-map"></i>
                                    </div>

                                    <div class="info-content">

                                        <span>
                                            တိုင်းဒေသကြီး / ပြည်နယ်
                                        </span>

                                        <strong>
                                            {{ Auth::user()->state_region ?: 'မရှိပါ' }}
                                        </strong>

                                    </div>

                                    <i class="fa-solid fa-angle-right info-arrow"></i>

                                </div>


                            </div>

                        </div>

                    </div>


                    {{-- =================================================
                PROFILE SUMMARY
            ================================================== --}}
                    <div class="col-lg-5">

                        <div class="summary-card">

                            <div class="summary-decoration decoration-one"></div>
                            <div class="summary-decoration decoration-two"></div>


                            <div class="summary-content">

                                <div class="summary-icon">

                                    <i class="fa-solid fa-seedling"></i>

                                </div>

                                <span class="summary-label">
                                    လယ်သမားအကောင့်
                                </span>

                                <h4>
                                    {{ Auth::user()->name }}
                                </h4>

                                <p>
                                    သင့်၏ ကိုယ်ရေးအချက်အလက်များကို
                                    စနစ်အတွင်း လုံခြုံစွာ သိမ်းဆည်းထားပါသည်။
                                </p>


                                <div class="summary-divider"></div>


                                <div class="summary-status">

                                    <span class="status-dot"></span>

                                    <span>
                                        အကောင့်အသုံးပြုနေသည်
                                    </span>

                                </div>

                            </div>

                        </div>


                        {{-- QUICK LOCATION INFO --}}
                        <div class="location-mini-card mt-4">

                            <div class="location-mini-icon">

                                <i class="fa-solid fa-location-dot"></i>

                            </div>

                            <div>

                                <span>
                                    တည်နေရာ
                                </span>

                                <strong>
                                    {{ Auth::user()->township ?: 'တည်နေရာမရှိပါ' }}
                                </strong>

                            </div>

                        </div>

                    </div>


                    {{-- =================================================
                MAP SECTION
            ================================================== --}}
                    <div class="col-12">

                        <div class="map-card">

                            <div class="map-card-header">

                                <div class="map-title-wrapper">

                                    <div class="map-title-icon">

                                        <i class="fa-solid fa-map-location-dot"></i>

                                    </div>

                                    <div>

                                        <h4>
                                            လယ်သမားတည်နေရာ
                                        </h4>

                                        <p>
                                            Latitude နှင့် Longitude အပေါ်အခြေခံ၍
                                            မြေပုံပေါ်တွင် တည်နေရာပြသထားပါသည်။
                                        </p>

                                    </div>

                                </div>


                                @if (!empty($profileDetail->latitude) && !empty($profileDetail->longitude))
                                    <div class="coordinate-badge">

                                        <i class="fa-solid fa-location-crosshairs"></i>

                                        တည်နေရာရရှိထားသည်

                                    </div>
                                @endif

                            </div>


                            {{-- MAP --}}
                            <div id="profileLocationMap" class="profile-location-map"></div>


                            {{-- NO LOCATION --}}
                            @if (empty(Auth::user()->latitude) || empty(Auth::user()->longitude))
                                <div class="no-location-overlay">

                                    <div class="no-location-icon">

                                        <i class="fa-solid fa-map-location-dot"></i>

                                    </div>

                                    <h5>
                                        တည်နေရာမရှိသေးပါ
                                    </h5>

                                    <p>
                                        ကိုယ်ရေးအချက်အလက်ပြင်ဆင်ရန်မှတစ်ဆင့်
                                        တည်နေရာကို ထည့်သွင်းနိုင်ပါသည်။
                                    </p>

                                    <a href="{{ route('farmerProfile#edit') }}" class="location-edit-btn">

                                        <i class="fa-solid fa-location-dot"></i>

                                        တည်နေရာထည့်ရန်

                                    </a>

                                </div>
                            @endif


                            {{-- COORDINATES --}}
                            @if (!empty(Auth::user()->latitude) && !empty(Auth::user()->longitude))
                                <div class="coordinates-footer">

                                    <div class="coordinate-item">

                                        <span>
                                            <i class="fa-solid fa-arrows-up-down"></i>
                                            Latitude
                                        </span>

                                        <strong>
                                            {{ number_format((float) Auth::user()->latitude, 7) }}
                                        </strong>

                                    </div>


                                    <div class="coordinate-item">

                                        <span>
                                            <i class="fa-solid fa-arrows-left-right"></i>
                                            Longitude
                                        </span>

                                        <strong>
                                            {{ number_format((float) Auth::user()->longitude, 7) }}
                                        </strong>

                                    </div>

                                </div>
                            @endif

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>
@endsection

@section('MapJs')
    <script>
        // ============================================================
        // Profile Detail Location
        // Database ထဲက Latitude / Longitude
        // ============================================================

        const profileLatitude =
            @json(Auth::user()->latitude ?? null);

        const profileLongitude =
            @json(Auth::user()->longitude ?? null);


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
                min-width:240px;
                text-align:center;
                padding:8px;
            ">

                <div style="
                    color:#16a34a;
                    font-size:16px;
                    font-weight:700;
                    margin-bottom:10px;
                ">

                    <i class="
                        fa-solid
                        fa-location-dot
                    "></i>

                    လယ်သမားတည်နေရာ

                </div>


                <hr style="
                    margin:8px 0;
                    border-color:#e5e7eb;
                ">


                <div style="
                    text-align:left;
                    font-size:13px;
                    line-height:1.9;
                    color:#555;
                ">

                    <div>

                        <strong>
                            အမည် :
                        </strong>

                        {{ Auth::user()->name }}

                    </div>


                    <div>

                        <strong>
                            Latitude :
                        </strong>

                        ${latitude.toFixed(7)}

                    </div>


                    <div>

                        <strong>
                            Longitude :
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
    </script>
@endsection
