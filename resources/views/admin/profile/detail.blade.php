@extends('admin.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">ကိုယ်ရေးအချက်အလက် အသေးစိတ်ကြည့်ရန်</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin#adminDashboard') }}">ပင်မစာမျက်နှာ</a></li>
                            <li class="breadcrumb-item" aria-current="page">ကိုယ်ရေးအချက်အလက် အသေးစိတ်ကြည့်ရန်</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="container-fluid">

            {{-- ========================================================= --}}
            {{-- Profile Detail --}}
            {{-- ========================================================= --}}

            <div class="profile-detail-wrapper">

                <div class="row g-4">

                    {{-- ================================================= --}}
                    {{-- LEFT : PROFILE CARD --}}
                    {{-- ================================================= --}}

                    <div class="col-xl-4 col-lg-5">

                        <div class="profile-main-card">

                            {{-- Background --}}
                            <div class="profile-cover"></div>


                            {{-- Profile Image --}}
                            <div class="profile-image-wrapper">

                                @if ($profileDetail->profile)
                                    <img src="{{ asset('AdminProfileImg/' . $profileDetail->profile) }}" alt="Profile"
                                        class="profile-detail-image">
                                @else
                                    <div class="profile-no-image">

                                        <i class="fa-solid fa-user"></i>

                                    </div>
                                @endif

                            </div>


                            {{-- Profile Name --}}
                            <div class="profile-main-info">

                                <h3>
                                    {{ $profileDetail->name }}
                                </h3>

                                <span class="profile-role-badge">

                                    <i class="fa-solid fa-user-shield"></i>

                                    အက်ဒမင်

                                </span>

                            </div>


                            {{-- Profile Details --}}
                            <div class="profile-info-list">


                                {{-- Email --}}
                                <div class="profile-info-item">

                                    <div class="profile-info-icon email-icon">

                                        <i class="fa-solid fa-envelope"></i>

                                    </div>

                                    <div class="profile-info-content">

                                        <span>
                                            အီးမေးလ်
                                        </span>

                                        <strong>
                                            {{ $profileDetail->email }}
                                        </strong>

                                    </div>

                                </div>


                                {{-- Phone --}}
                                <div class="profile-info-item">

                                    <div class="profile-info-icon phone-icon">

                                        <i class="fa-solid fa-phone"></i>

                                    </div>

                                    <div class="profile-info-content">

                                        <span>
                                            ဖုန်းနံပါတ်
                                        </span>

                                        <strong>
                                            {{ $profileDetail->phone }}
                                        </strong>

                                    </div>

                                </div>


                                {{-- Address --}}
                                <div class="profile-info-item">

                                    <div class="profile-info-icon address-icon">

                                        <i class="fa-solid fa-location-dot"></i>

                                    </div>

                                    <div class="profile-info-content">

                                        <span>
                                            လိပ်စာ
                                        </span>

                                        <strong>
                                            {{ $profileDetail->address ?: 'မရှိပါ' }}
                                        </strong>

                                    </div>

                                </div>


                                {{-- Township --}}
                                <div class="profile-info-item">

                                    <div class="profile-info-icon township-icon">

                                        <i class="fa-solid fa-city"></i>

                                    </div>

                                    <div class="profile-info-content">

                                        <span>
                                            မြို့နယ်
                                        </span>

                                        <strong>
                                            {{ $profileDetail->township ?: 'မရှိပါ' }}
                                        </strong>

                                    </div>

                                </div>


                                {{-- State Region --}}
                                <div class="profile-info-item">

                                    <div class="profile-info-icon region-icon">

                                        <i class="fa-solid fa-map"></i>

                                    </div>

                                    <div class="profile-info-content">

                                        <span>
                                            တိုင်း / ပြည်နယ်
                                        </span>

                                        <strong>
                                            {{ $profileDetail->state_region ?: 'မရှိပါ' }}
                                        </strong>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- ================================================= --}}
                    {{-- RIGHT : LOCATION --}}
                    {{-- ================================================= --}}

                    <div class="col-xl-8 col-lg-7">

                        <div class="location-detail-card">


                            {{-- Header --}}
                            <div class="location-detail-header">

                                <div class="location-title-wrapper">

                                    <div class="location-title-icon">

                                        <i class="fa-solid fa-satellite"></i>

                                    </div>

                                    <div>

                                        <h4>
                                            တည်နေရာအသေးစိတ်
                                        </h4>

                                        <p>
                                            သိမ်းဆည်းထားသော Latitude နှင့်
                                            Longitude အတိုင်း ပြသထားပါသည်။
                                        </p>

                                    </div>

                                </div>


                                <div class="satellite-badge">

                                    <i class="fa-solid fa-satellite"></i>

                                    Satellite View

                                </div>

                            </div>


                            {{-- Map --}}
                            <div class="profile-location-map-wrapper">

                                @if ($profileDetail->latitude && $profileDetail->longitude)
                                    <div id="profileLocationMap"></div>


                                    {{-- Map Overlay --}}
                                    <div class="map-location-badge">

                                        <i class="fa-solid fa-location-dot"></i>

                                        လက်ရှိတည်နေရာ

                                    </div>
                                @else
                                    <div class="no-location">

                                        <div class="no-location-icon">

                                            <i class="fa-solid fa-location-crosshairs"></i>

                                        </div>

                                        <h5>
                                            တည်နေရာ မရှိပါ
                                        </h5>

                                        <p>
                                            Latitude နှင့် Longitude
                                            မသိမ်းဆည်းရသေးပါ။
                                        </p>

                                    </div>
                                @endif

                            </div>


                            {{-- ================================================= --}}
                            {{-- Coordinates --}}
                            {{-- ================================================= --}}

                            @if ($profileDetail->latitude && $profileDetail->longitude)
                                <div class="coordinate-section">


                                    {{-- Latitude --}}
                                    <div class="coordinate-card latitude-card">

                                        <div class="coordinate-icon">

                                            <i class="fa-solid fa-location-crosshairs"></i>

                                        </div>

                                        <div class="coordinate-content">

                                            <span>
                                                Latitude
                                            </span>

                                            <strong>
                                                {{ $profileDetail->latitude }}
                                            </strong>

                                        </div>

                                    </div>


                                    {{-- Longitude --}}
                                    <div class="coordinate-card longitude-card">

                                        <div class="coordinate-icon">

                                            <i class="fa-solid fa-location-crosshairs"></i>

                                        </div>

                                        <div class="coordinate-content">

                                            <span>
                                                Longitude
                                            </span>

                                            <strong>
                                                {{ $profileDetail->longitude }}
                                            </strong>

                                        </div>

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

@section('MapJS')
    {{-- <script>
        // ============================================================
        // Profile Location
        // ============================================================

        const profileLatitude =
            {{ $profileDetail->latitude ?? 'null' }};

        const profileLongitude =
            {{ $profileDetail->longitude ?? 'null' }};


        // ============================================================
        // Create Map
        // ============================================================

        if (
            profileLatitude !== null &&
            profileLongitude !== null &&
            !isNaN(profileLatitude) &&
            !isNaN(profileLongitude)
        ) {

            const profileMap = L.map(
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
            // Satellite View - Esri World Imagery
            // ========================================================

            L.tileLayer(
                'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {

                    maxZoom: 20,

                    attribution: 'Tiles &copy; Esri'

                }
            ).addTo(profileMap);


            // ========================================================
            // Set Location
            // ========================================================

            profileMap.setView(
                [
                    profileLatitude,
                    profileLongitude
                ],
                18
            );


            // ========================================================
            // Custom Marker
            // ========================================================

            const locationIcon = L.divIcon({

                className: 'custom-location-marker',

                html: `
                <div class="location-marker-pulse">

                    <div class="location-marker-dot">

                        <i class="fa-solid fa-location-dot"></i>

                    </div>

                </div>
            `,

                iconSize: [50, 50],

                iconAnchor: [25, 45]

            });


            // ========================================================
            // Add Marker
            // ========================================================

            L.marker(
                    [
                        profileLatitude,
                        profileLongitude
                    ], {
                        icon: locationIcon
                    }
                )
                .addTo(profileMap)
                .bindPopup(`

            <div style="
                min-width:220px;
                text-align:center;
                padding:5px;
            ">

                <div style="
                    font-weight:700;
                    font-size:14px;
                    margin-bottom:8px;
                ">

                    <i
                        class="fa-solid fa-location-dot"
                        style="color:#ef4444;"
                    ></i>

                    လက်ရှိတည်နေရာ

                </div>

                <hr class="my-2">

                <div style="
                    font-size:12px;
                    margin-bottom:5px;
                ">

                    <strong>Latitude</strong><br>

                    ${profileLatitude.toFixed(7)}

                </div>

                <div style="
                    font-size:12px;
                ">

                    <strong>Longitude</strong><br>

                    ${profileLongitude.toFixed(7)}

                </div>

            </div>

        `)
                .openPopup();


            // ========================================================
            // Fix Map Size
            // ========================================================

            setTimeout(function() {

                profileMap.invalidateSize();

            }, 300);

        }
    </script> --}}

    {{-- <script>
        // ============================================================
        // Profile Location
        // ============================================================

        const profileLatitude =
            {{ $profileDetail->latitude ?? 'null' }};

        const profileLongitude =
            {{ $profileDetail->longitude ?? 'null' }};


        // ============================================================
        // Create Map
        // ============================================================

        if (
            profileLatitude !== null &&
            profileLongitude !== null &&
            !isNaN(profileLatitude) &&
            !isNaN(profileLongitude)
        ) {

            const profileMap = L.map(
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
            // Satellite View - Esri World Imagery
            // ========================================================

            L.tileLayer(
                'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                    maxZoom: 20,

                    attribution: 'Tiles &copy; Esri'
                }
            ).addTo(profileMap);

            L.tileLayer(
                'https://services.arcgisonline.com/ArcGIS/rest/services/Reference/World_Transportation/MapServer/tile/{z}/{y}/{x}', {
                    maxZoom: 20,
                    opacity: 1,
                    attribution: 'Labels &copy; Esri'
                }
            ).addTo(profileMap);


            // ========================================================
            // Set Location
            // ========================================================

            profileMap.setView(
                [
                    profileLatitude,
                    profileLongitude
                ],
                18
            );


            // ========================================================
            // Custom Marker
            // ========================================================

            const locationIcon = L.divIcon({

                className: 'custom-location-marker',

                html: `
        <div class="location-marker-pulse">

            <div class="location-marker-dot">

                <i class="fa-solid fa-location-dot"></i>

            </div>

        </div>
        `,

                iconSize: [70, 70],

                iconAnchor: [35, 63]

            });


            // ========================================================
            // Add Marker
            // ========================================================

            L.marker(
                [
                    profileLatitude,
                    profileLongitude
                ], {
                    icon: locationIcon
                }
            ).addTo(profileMap);


            // ========================================================
            // Fix Map Size
            // ========================================================

            setTimeout(function() {

                profileMap.invalidateSize();

            }, 300);

        }
    </script> --}}

    {{-- <script>
        // ============================================================
        // Profile Location From Database
        // ============================================================

        const profileLatitude =
            @json($profileDetail->latitude ?? null);

        const profileLongitude =
            @json($profileDetail->longitude ?? null);


        // ============================================================
        // Validate Coordinates
        // ============================================================

        const hasProfileLocation =
            profileLatitude !== null &&
            profileLongitude !== null &&
            profileLatitude !== '' &&
            profileLongitude !== '' &&
            !isNaN(parseFloat(profileLatitude)) &&
            !isNaN(parseFloat(profileLongitude));


        // ============================================================
        // Create Profile Map
        // ============================================================

        if (hasProfileLocation) {

            const lat =
                parseFloat(profileLatitude);

            const lng =
                parseFloat(profileLongitude);


            // ========================================================
            // Create Map
            // ========================================================

            const profileMap = L.map(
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
            // Satellite Layer
            // ========================================================

            L.tileLayer(
                'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                    maxZoom: 20,

                    attribution: 'Tiles &copy; Esri'
                }
            ).addTo(profileMap);


            // ========================================================
            // Transportation / Road Labels
            // ========================================================

            L.tileLayer(
                'https://services.arcgisonline.com/ArcGIS/rest/services/Reference/World_Transportation/MapServer/tile/{z}/{y}/{x}', {
                    maxZoom: 20,

                    opacity: 1,

                    attribution: 'Labels &copy; Esri'
                }
            ).addTo(profileMap);


            // ========================================================
            // Set Database Location
            // ========================================================

            profileMap.setView(
                [
                    lat,
                    lng
                ],
                18
            );


            // ========================================================
            // Large Blue Marker
            // ========================================================

            const locationIcon =
                L.divIcon({

                    className: 'custom-location-marker',

                    html: `
                    <div class="location-marker-pulse">

                        <div class="location-marker-dot">

                            <i class="fa-solid fa-location-dot"></i>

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
            // Add Database Location Marker
            // ========================================================

            const profileMarker =
                L.marker(
                    [
                        lat,
                        lng
                    ], {
                        icon: locationIcon,

                        zIndexOffset: 1000
                    }
                ).addTo(profileMap);


            // ========================================================
            // Popup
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

                    <i class="fa-solid fa-location-dot"></i>

                    Admin တည်နေရာ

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

                        ${lat.toFixed(7)}
                    </div>

                    <div>
                        <strong>
                            Longitude:
                        </strong>

                        ${lng.toFixed(7)}
                    </div>

                </div>

            </div>

        `);


            // ========================================================
            // Automatically Open Popup
            // ========================================================

            profileMarker.openPopup();


            // ========================================================
            // Fix Map Size
            // ========================================================

            setTimeout(function() {

                profileMap.invalidateSize();

            }, 300);


            // ========================================================
            // Debug
            // ========================================================

            console.log(
                'Profile Latitude:',
                lat
            );

            console.log(
                'Profile Longitude:',
                lng
            );

        }
    </script> --}}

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

            // ========================================================
            // Convert Coordinates To Number
            // ========================================================

            const latitude =
                parseFloat(profileLatitude);

            const longitude =
                parseFloat(profileLongitude);


            // ========================================================
            // Console Debug
            // ========================================================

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
            // Database Latitude / Longitude အတိုင်း
            // ========================================================

            profileMap.setView(
                [
                    latitude,
                    longitude
                ],
                17
            );


            // ========================================================
            // Large Blue Location Marker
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

                    လက်ရှိတည်နေရာ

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
            // Optional:
            // Window Resize ဖြစ်ရင် Map Size ပြန်တွက်မယ်
            // ========================================================

            window.addEventListener(
                'resize',
                function() {

                    profileMap.invalidateSize();

                }
            );

        } else {

            // ========================================================
            // No Location
            // ========================================================

            console.log(
                'Profile location မရှိပါ။'
            );

        }
    </script>
@endsection
