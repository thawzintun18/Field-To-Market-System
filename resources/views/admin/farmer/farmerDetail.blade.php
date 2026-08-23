@extends('admin.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">တောင်သူအသေးစိတ်အချက်အလက်</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin#adminDashboard') }}">ပင်မစာမျက်နှာ</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('farmer#accountList') }}">တောင်သူစာရင်း</a></li>
                            <li class="breadcrumb-item" aria-current="page">တောင်သူအသေးစိတ်အချက်အလက်</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>





        <div class="farmer-detail-section">

            <div class="container">


                <div class="farmer-detail-card">

                    {{-- =====================================================
                 HEADER
            ====================================================== --}}
                    <div class="farmer-header">

                        <div class="farmer-header-content">

                            <div class="farmer-title-icon">
                                <i class="fa-solid fa-wheat-awn"></i>
                            </div>

                            <h3 class=" text-white">
                                လယ်သမားအသေးစိတ်အချက်အလက်
                            </h3>

                            <p>
                                လယ်သမား၏ ကိုယ်ရေးအချက်အလက်နှင့် တည်နေရာကို
                                အသေးစိတ်ကြည့်ရှုနိုင်ပါသည်။
                            </p>

                        </div>

                    </div>


                    <div class="farmer-profile-area">

                        {{-- =================================================
                     PROFILE
                ================================================== --}}
                        <div class="farmer-profile-box">

                            <div class="farmer-image-wrapper">

                                @if (!empty($farmerDetail->profile))
                                    <img src="{{ asset('FarmerProfileImg/' . $farmerDetail->profile) }}"
                                        class="farmer-image" alt="လယ်သမားပရိုဖိုင်">
                                @else
                                    <div class="farmer-image-default">
                                        <i class="fa-solid fa-user"></i>
                                    </div>
                                @endif

                                <span class="farmer-online-dot"></span>

                            </div>


                            <div>

                                <div class="farmer-profile-name">
                                    {{ $farmerDetail->name ?? 'အမည်မရှိပါ' }}
                                </div>

                                <div class="farmer-profile-role">

                                    <i class="fa-solid fa-tractor"></i>

                                    လယ်သမား

                                </div>

                            </div>

                        </div>


                        {{-- =================================================
                     PERSONAL INFORMATION
                ================================================== --}}
                        <div class="section-title">

                            <span class="section-title-icon">
                                <i class="fa-solid fa-user"></i>
                            </span>

                            ကိုယ်ရေးအချက်အလက်

                        </div>


                        <div class="row g-3">

                            {{-- NAME --}}
                            <div class="col-lg-4 col-md-6">

                                <div class="info-item">

                                    <div class="info-icon">
                                        <i class="fa-solid fa-user"></i>
                                    </div>

                                    <span class="info-label">
                                        အမည်
                                    </span>

                                    <div class="info-value">
                                        {{ $farmerDetail->name ?? '—' }}
                                    </div>

                                </div>

                            </div>


                            {{-- EMAIL --}}
                            <div class="col-lg-4 col-md-6">

                                <div class="info-item">

                                    <div class="info-icon">
                                        <i class="fa-solid fa-envelope"></i>
                                    </div>

                                    <span class="info-label">
                                        အီးမေးလ်
                                    </span>

                                    <div class="info-value">
                                        {{ $farmerDetail->email ?? '—' }}
                                    </div>

                                </div>

                            </div>


                            {{-- PHONE --}}
                            <div class="col-lg-4 col-md-6">

                                <div class="info-item">

                                    <div class="info-icon">
                                        <i class="fa-solid fa-phone"></i>
                                    </div>

                                    <span class="info-label">
                                        ဖုန်းနံပါတ်
                                    </span>

                                    <div class="info-value">
                                        {{ $farmerDetail->phone ?? '—' }}
                                    </div>

                                </div>

                            </div>


                            {{-- ADDRESS --}}
                            <div class="col-lg-4 col-md-6">

                                <div class="info-item">

                                    <div class="info-icon">
                                        <i class="fa-solid fa-house"></i>
                                    </div>

                                    <span class="info-label">
                                        လိပ်စာ
                                    </span>

                                    <div class="info-value">
                                        {{ $farmerDetail->address ?? '—' }}
                                    </div>

                                </div>

                            </div>


                            {{-- TOWNSHIP --}}
                            <div class="col-lg-4 col-md-6">

                                <div class="info-item">

                                    <div class="info-icon">
                                        <i class="fa-solid fa-city"></i>
                                    </div>

                                    <span class="info-label">
                                        မြို့နယ်
                                    </span>

                                    <div class="info-value">
                                        {{ $farmerDetail->township ?? '—' }}
                                    </div>

                                </div>

                            </div>


                            {{-- STATE REGION --}}
                            <div class="col-lg-4 col-md-6">

                                <div class="info-item">

                                    <div class="info-icon">
                                        <i class="fa-solid fa-map"></i>
                                    </div>

                                    <span class="info-label">
                                        တိုင်းဒေသကြီး / ပြည်နယ်
                                    </span>

                                    <div class="info-value">
                                        {{ $farmerDetail->state_region ?? '—' }}
                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- =================================================
                     LOCATION INFORMATION
                ================================================== --}}
                        <div class="section-title">

                            <span class="section-title-icon">
                                <i class="fa-solid fa-location-dot"></i>
                            </span>

                            တည်နေရာအချက်အလက်

                        </div>


                        <div class="row g-3">

                            {{-- LATITUDE --}}
                            <div class="col-md-6">

                                <div class="info-item">

                                    <div class="info-icon">
                                        <i class="fa-solid fa-location-arrow"></i>
                                    </div>

                                    <span class="info-label">
                                        Latitude
                                    </span>

                                    <div class="info-value">
                                        {{ $farmerDetail->latitudeMM ?? '—' }}
                                    </div>

                                </div>

                            </div>


                            {{-- LONGITUDE --}}
                            <div class="col-md-6">

                                <div class="info-item">

                                    <div class="info-icon">
                                        <i class="fa-solid fa-location-crosshairs"></i>
                                    </div>

                                    <span class="info-label">
                                        Longitude
                                    </span>

                                    <div class="info-value">
                                        {{ $farmerDetail->longitudeMM ?? '—' }}
                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- =================================================
                     MAP
                ================================================== --}}
                        <div class="location-card">

                            <div class="location-header">

                                <div class="location-title">

                                    <i class="fa-solid fa-map-location-dot"></i>

                                    လယ်သမား၏ တည်နေရာ

                                </div>

                                @if (!empty($farmerDetail->latitude) && !empty($farmerDetail->longitude))
                                    <span class="location-badge">
                                        <i class="fa-solid fa-circle-check me-1"></i>
                                        တည်နေရာရှိပါသည်
                                    </span>
                                @endif

                            </div>


                            @if (!empty($farmerDetail->latitude) && !empty($farmerDetail->longitude))
                                <div id="profileLocationMap"></div>
                            @else
                                <div class="no-location">

                                    <i class="fa-solid fa-map-location-dot d-block"></i>

                                    <div class="fw-bold">
                                        တည်နေရာအချက်အလက် မရှိသေးပါ
                                    </div>

                                    <small>
                                        လယ်သမား၏ Latitude နှင့် Longitude
                                        အချက်အလက်များ မတွေ့ရှိပါ။
                                    </small>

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
    <script>
        // ============================================================
        // Farmer Profile Location
        // ============================================================

        const profileLatitude =
            @json($farmerDetail->latitude ?? null);

        const profileLongitude =
            @json($farmerDetail->longitude ?? null);


        // ============================================================
        // Check Farmer Location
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
                'Farmer Latitude:',
                latitude
            );

            console.log(
                'Farmer Longitude:',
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
            // Custom Farmer Location Icon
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

                    လယ်သမားတည်နေရာ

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
                'လယ်သမား၏ တည်နေရာ မရှိပါ။'
            );

        }
    </script>
@endsection
