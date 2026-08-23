@extends('broker.layout.main')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
            <h3 class="mb-0">
                ကိုယ်ရေးအချက်အလက် အသေးစိတ်ကြည့်ရန်
            </h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb align-items-center mb-0 lh-1">
                    <li class="breadcrumb-item">
                        <a class="d-flex align-items-center text-decoration-none"
                            href="{{ route('broker#brokerDashboard') }}">
                            <i class="ri-home-8-line fs-15 text-primary me-1">
                            </i>
                            <span class="text-body fs-14 hover">
                                ပင်မစာမျက်နှာ
                            </span>
                        </a>
                    </li>
                    <li aria-current="page" class="breadcrumb-item active">
                        <span class="text-secondary">
                            ကိုယ်ရေးအချက်အလက် အသေးစိတ်ကြည့်ရန်
                        </span>
                    </li>
                </ol>
            </nav>
        </div>

        {{-- ============================================================
    Procurement Staff Profile Detail
============================================================ --}}

        <div class="container-fluid py-4">

            {{-- ========================================================
        Profile Main Card
    ========================================================= --}}
            <div class="procurement-profile-card">

                {{-- ====================================================
            Gradient Header
        ===================================================== --}}
                <div class="profile-header">

                    <div class="profile-header-overlay"></div>

                    <div class="profile-header-content">

                        <div class="profile-avatar-wrapper">

                            @if ($profileDetail->profile)
                                <img src="{{ asset('FarmerProfileImg/' . $profileDetail->profile) }}" alt="Profile"
                                    class="profile-avatar">
                            @else
                                <div class="profile-avatar profile-avatar-default">

                                    <i class="fa-solid fa-user-tie"></i>

                                </div>
                            @endif

                            <span class="profile-online-dot"></span>

                        </div>


                        <div class="profile-title-area">

                            <span class="profile-role-badge">

                                <i class="fa-solid fa-briefcase"></i>

                                အဝယ်ဒိုင်

                            </span>

                            <h2>
                                {{ $profileDetail->name ?? 'အမည်မရှိပါ' }}
                            </h2>

                            <p>
                                <i class="fa-solid fa-id-card"></i>
                                Procurement Staff Profile
                            </p>

                        </div>


                        {{-- Edit Button --}}

                        <div class="profile-edit-area">

                            <a href="{{ route('brokerProfile#edit') }}" class="profile-edit-btn">

                                <span class="edit-btn-icon">

                                    <i class="fa-solid fa-user-pen"></i>

                                </span>

                                <span>
                                    ကိုယ်ရေးအချက်အလက်ပြင်ဆင်ရန်
                                </span>

                                <i class="fa-solid fa-arrow-right edit-arrow"></i>

                            </a>

                        </div>

                    </div>

                </div>


                {{-- ====================================================
            Profile Body
        ===================================================== --}}
                <div class="profile-body">

                    <div class="row g-4">

                        {{-- =================================================
                    Left Information
                ================================================== --}}
                        <div class="col-lg-5">

                            <div class="information-section">

                                <div class="section-heading">

                                    <div class="section-icon">

                                        <i class="fa-solid fa-address-card"></i>

                                    </div>

                                    <div>

                                        <h5>
                                            ကိုယ်ရေးအချက်အလက်
                                        </h5>

                                        <span>
                                            Profile Information
                                        </span>

                                    </div>

                                </div>


                                {{-- Name --}}

                                <div class="profile-info-item">

                                    <div class="info-icon name-icon">

                                        <i class="fa-solid fa-user"></i>

                                    </div>

                                    <div class="info-content">

                                        <span class="info-label">
                                            အမည်
                                        </span>

                                        <strong>
                                            {{ $profileDetail->name ?? 'မဖော်ပြထားပါ' }}
                                        </strong>

                                    </div>

                                </div>


                                {{-- Email --}}

                                <div class="profile-info-item">

                                    <div class="info-icon email-icon">

                                        <i class="fa-solid fa-envelope"></i>

                                    </div>

                                    <div class="info-content">

                                        <span class="info-label">
                                            အီးမေးလ်
                                        </span>

                                        <strong>
                                            {{ $profileDetail->email ?? 'မဖော်ပြထားပါ' }}
                                        </strong>

                                    </div>

                                </div>


                                {{-- Phone --}}

                                <div class="profile-info-item">

                                    <div class="info-icon phone-icon">

                                        <i class="fa-solid fa-phone"></i>

                                    </div>

                                    <div class="info-content">

                                        <span class="info-label">
                                            ဖုန်းနံပါတ်
                                        </span>

                                        <strong>
                                            {{ $profileDetail->phone ?? 'မဖော်ပြထားပါ' }}
                                        </strong>

                                    </div>

                                </div>


                                {{-- Address --}}

                                <div class="profile-info-item">

                                    <div class="info-icon address-icon">

                                        <i class="fa-solid fa-location-dot"></i>

                                    </div>

                                    <div class="info-content">

                                        <span class="info-label">
                                            လိပ်စာ
                                        </span>

                                        <strong>
                                            {{ $profileDetail->address ?? 'မဖော်ပြထားပါ' }}
                                        </strong>

                                    </div>

                                </div>


                                {{-- Township --}}

                                <div class="profile-info-item">

                                    <div class="info-icon township-icon">

                                        <i class="fa-solid fa-map-location-dot"></i>

                                    </div>

                                    <div class="info-content">

                                        <span class="info-label">
                                            မြို့နယ်
                                        </span>

                                        <strong>
                                            {{ $profileDetail->township ?? 'မဖော်ပြထားပါ' }}
                                        </strong>

                                    </div>

                                </div>


                                {{-- State / Region --}}

                                <div class="profile-info-item">

                                    <div class="info-icon state-icon">

                                        <i class="fa-solid fa-map"></i>

                                    </div>

                                    <div class="info-content">

                                        <span class="info-label">
                                            တိုင်းဒေသကြီး / ပြည်နယ်
                                        </span>

                                        <strong>
                                            {{ $profileDetail->state_region ?? 'မဖော်ပြထားပါ' }}
                                        </strong>

                                    </div>

                                </div>


                                {{-- =================================================
                            Coordinates
                        ================================================== --}}

                                <div class="coordinate-box">

                                    <div class="coordinate-title">

                                        <i class="fa-solid fa-location-crosshairs"></i>

                                        တည်နေရာ Coordinates

                                    </div>


                                    <div class="row g-3">

                                        <div class="col-6">

                                            <div class="coordinate-item">

                                                <span>
                                                    Latitude
                                                </span>

                                                <strong>
                                                    {{ $profileDetail->latitude ? number_format((float) $profileDetail->latitude, 7) : 'မရှိပါ' }}
                                                </strong>

                                            </div>

                                        </div>


                                        <div class="col-6">

                                            <div class="coordinate-item">

                                                <span>
                                                    Longitude
                                                </span>

                                                <strong>
                                                    {{ $profileDetail->longitude ? number_format((float) $profileDetail->longitude, 7) : 'မရှိပါ' }}
                                                </strong>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- =================================================
                    Right Map
                ================================================== --}}
                        <div class="col-lg-7">

                            <div class="location-card">

                                <div class="location-card-header">

                                    <div class="location-heading">

                                        <div class="location-icon">

                                            <i class="fa-solid fa-map-location-dot"></i>

                                        </div>

                                        <div>

                                            <h5>
                                                လုပ်ငန်းတည်နေရာ
                                            </h5>

                                            <span>
                                                Procurement Staff Location
                                            </span>

                                        </div>

                                    </div>


                                    <div class="map-status">

                                        <span class="status-dot"></span>

                                        Location

                                    </div>

                                </div>


                                {{-- Map --}}

                                <div id="profileLocationMap" class="profile-location-map"></div>


                                {{-- No Location Message --}}

                                @if (empty($profileDetail->latitude) || empty($profileDetail->longitude))
                                    <div class="no-location-overlay">

                                        <div class="no-location-icon">

                                            <i class="fa-solid fa-location-dot"></i>

                                        </div>

                                        <h5>
                                            တည်နေရာ မသတ်မှတ်ရသေးပါ
                                        </h5>

                                        <p>
                                            ကိုယ်ရေးအချက်အလက်ပြင်ဆင်ခြင်းမှ
                                            တည်နေရာကို ထည့်သွင်းနိုင်ပါသည်။
                                        </p>

                                        <a href="{{ route('brokerProfile#edit') }}" class="location-edit-btn">

                                            <i class="fa-solid fa-location-dot"></i>

                                            တည်နေရာထည့်ရန်

                                        </a>

                                    </div>
                                @endif


                                {{-- Map Footer --}}

                                <div class="map-footer">

                                    <div>

                                        <i class="fa-solid fa-circle-info"></i>

                                        OpenStreetMap ဖြင့် တည်နေရာပြသထားပါသည်။

                                    </div>

                                    <div class="map-coordinates">

                                        <i class="fa-solid fa-crosshairs"></i>

                                        {{ $profileDetail->latitude ?? '--' }},
                                        {{ $profileDetail->longitude ?? '--' }}

                                    </div>

                                </div>

                            </div>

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
            @json($profileDetail->latitude ?? null);

        const profileLongitude =
            @json($profileDetail->longitude ?? null);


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
                    color:#2563eb;
                    font-size:16px;
                    font-weight:700;
                    margin-bottom:10px;
                ">

                    <i class="
                        fa-solid
                        fa-location-dot
                    "></i>

                    အဝယ်ဒိုင်တည်နေရာ

                </div>


                <hr style="
                    margin:8px 0;
                ">


                <div style="
                    text-align:left;
                    font-size:13px;
                    line-height:1.8;
                    color:#555;
                ">

                    <div>

                        <strong>
                            Latitude:
                        </strong>

                        ${latitude.toFixed(7)}

                    </div>


                    <div>

                        <strong>
                            Longitude:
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
