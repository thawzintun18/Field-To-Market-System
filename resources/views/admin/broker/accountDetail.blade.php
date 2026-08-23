@extends('admin.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">အ၀ယ်ဒိုင်အသေးစိတ်အချက်အလက်</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin#adminDashboard') }}">ပင်မစာမျက်နှာ</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('broker#accountList') }}">အ၀ယ်ဒိုင်စာရင်း</a></li>
                            <li class="breadcrumb-item" aria-current="page">အ၀ယ်ဒိုင်အသေးစိတ်အချက်အလက်</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>





        <div class="station-detail-page">

            <div class="container">

                {{-- =====================================================
             BACK BUTTON
        ====================================================== --}}
                <div class="mb-4">

                    <a href="{{ url()->previous() }}" class="station-back-btn">

                        <i class="fa-solid fa-arrow-left"></i>

                        နောက်သို့

                    </a>

                </div>


                @forelse ($accountDetail as $station)
                    <div class="station-main-card">


                        {{-- =================================================
                     HEADER
                ================================================== --}}
                        <div class="station-header">

                            <div class="station-header-content">


                                {{-- PROFILE --}}
                                <div class="station-profile-icon">

                                    @if (!empty($station->profile_image))
                                        <img src="{{ asset('FarmerProfileImg/' . $station->profile_image) }}"
                                            alt="အဝယ်ဒိုင် Profile"
                                            style="
                                        width:100%;
                                        height:100%;
                                        object-fit:cover;
                                        border-radius:20px;
                                    ">
                                    @else
                                        <i
                                            class="
                                    fa-solid
                                    fa-building-columns
                                "></i>
                                    @endif

                                </div>


                                {{-- TITLE --}}
                                <div>

                                    <div class="station-title-small">
                                        Buying Station
                                    </div>

                                    <h2 class="station-name text-white">
                                        {{ $station->station_name ?? 'အဝယ်ဒိုင်' }}
                                    </h2>

                                    <div class="station-owner">

                                        <i
                                            class="
                                    fa-solid
                                    fa-user-tie
                                    me-1
                                "></i>

                                        {{ $station->name ?? '—' }}

                                    </div>

                                </div>


                                {{-- STATUS --}}
                                @if (strtolower($station->status ?? '') === 'active')
                                    <div
                                        class="
                                station-status
                                active
                            ">

                                        <i
                                            class="
                                    fa-solid
                                    fa-circle-check
                                    me-1
                                "></i>

                                        လက်ရှိအသုံးပြုနေသည်

                                    </div>
                                @else
                                    <div
                                        class="
                                station-status
                                inactive
                            ">

                                        <i
                                            class="
                                    fa-solid
                                    fa-circle-xmark
                                    me-1
                                "></i>

                                        {{ $station->status ?? 'မသတ်မှတ်ရသေးပါ' }}

                                    </div>
                                @endif

                            </div>

                        </div>


                        <div class="station-content">


                            {{-- =================================================
                         ACCOUNT INFORMATION
                    ================================================== --}}
                            <div class="station-section-title">

                                <span
                                    class="
                            station-section-title-icon
                        ">

                                    <i
                                        class="
                                fa-solid
                                fa-id-card
                            "></i>

                                </span>

                                အကောင့်အချက်အလက်

                            </div>


                            <div class="row g-3 mb-4">


                                {{-- NAME --}}
                                <div class="col-lg-4 col-md-6">

                                    <div class="station-info-item">

                                        <div class="station-info-icon">

                                            <i
                                                class="
                                        fa-solid
                                        fa-user
                                    "></i>

                                        </div>

                                        <span class="station-info-label">
                                            ပိုင်ရှင်အမည်
                                        </span>

                                        <div class="station-info-value">
                                            {{ $station->name ?? '—' }}
                                        </div>

                                    </div>

                                </div>


                                {{-- EMAIL --}}
                                <div class="col-lg-4 col-md-6">

                                    <div class="station-info-item">

                                        <div class="station-info-icon">

                                            <i
                                                class="
                                        fa-solid
                                        fa-envelope
                                    "></i>

                                        </div>

                                        <span class="station-info-label">
                                            အီးမေးလ်
                                        </span>

                                        <div class="station-info-value">
                                            {{ $station->email ?? '—' }}
                                        </div>

                                    </div>

                                </div>


                                {{-- PHONE --}}
                                <div class="col-lg-4 col-md-6">

                                    <div class="station-info-item">

                                        <div class="station-info-icon">

                                            <i
                                                class="
                                        fa-solid
                                        fa-phone
                                    "></i>

                                        </div>

                                        <span class="station-info-label">
                                            ဖုန်းနံပါတ်
                                        </span>

                                        <div class="station-info-value">
                                            {{ $station->phone ?? '—' }}
                                        </div>

                                    </div>

                                </div>

                            </div>


                            {{-- =================================================
                         STATION INFORMATION
                    ================================================== --}}
                            <div class="station-section-title">

                                <span
                                    class="
                            station-section-title-icon
                        ">

                                    <i
                                        class="
                                fa-solid
                                fa-building
                            "></i>

                                </span>

                                အဝယ်ဒိုင်အချက်အလက်

                            </div>


                            <div class="row g-3">


                                {{-- STATION NAME --}}
                                <div class="col-lg-4 col-md-6">

                                    <div class="station-info-item">

                                        <div class="station-info-icon">

                                            <i
                                                class="
                                        fa-solid
                                        fa-store
                                    "></i>

                                        </div>

                                        <span class="station-info-label">
                                            အဝယ်ဒိုင်အမည်
                                        </span>

                                        <div class="station-info-value">
                                            {{ $station->station_name ?? '—' }}
                                        </div>

                                    </div>

                                </div>


                                {{-- LICENSE --}}
                                <div class="col-lg-4 col-md-6">

                                    <div class="station-info-item">

                                        <div class="station-info-icon">

                                            <i
                                                class="
                                        fa-solid
                                        fa-certificate
                                    "></i>

                                        </div>

                                        <span class="station-info-label">
                                            လိုင်စင်နံပါတ်
                                        </span>

                                        <div class="station-info-value">
                                            {{ $station->license_no ?? '—' }}
                                        </div>

                                    </div>

                                </div>


                                {{-- STATUS --}}
                                <div class="col-lg-4 col-md-6">

                                    <div class="station-info-item">

                                        <div class="station-info-icon">

                                            <i
                                                class="
                                        fa-solid
                                        fa-toggle-on
                                    "></i>

                                        </div>

                                        <span class="station-info-label">
                                            အခြေအနေ
                                        </span>

                                        <div class="station-info-value">
                                            {{ $station->status ?? '—' }}
                                        </div>

                                    </div>

                                </div>


                                {{-- ADDRESS --}}
                                <div class="col-lg-4 col-md-6">

                                    <div class="station-info-item">

                                        <div class="station-info-icon">

                                            <i
                                                class="
                                        fa-solid
                                        fa-house
                                    "></i>

                                        </div>

                                        <span class="station-info-label">
                                            လိပ်စာ
                                        </span>

                                        <div class="station-info-value">
                                            {{ $station->address ?? '—' }}
                                        </div>

                                    </div>

                                </div>


                                {{-- TOWNSHIP --}}
                                <div class="col-lg-4 col-md-6">

                                    <div class="station-info-item">

                                        <div class="station-info-icon">

                                            <i
                                                class="
                                        fa-solid
                                        fa-city
                                    "></i>

                                        </div>

                                        <span class="station-info-label">
                                            မြို့နယ်
                                        </span>

                                        <div class="station-info-value">
                                            {{ $station->township ?? '—' }}
                                        </div>

                                    </div>

                                </div>


                                {{-- STATE REGION --}}
                                <div class="col-lg-4 col-md-6">

                                    <div class="station-info-item">

                                        <div class="station-info-icon">

                                            <i
                                                class="
                                        fa-solid
                                        fa-map
                                    "></i>

                                        </div>

                                        <span class="station-info-label">
                                            တိုင်းဒေသကြီး / ပြည်နယ်
                                        </span>

                                        <div class="station-info-value">
                                            {{ $station->state_region ?? '—' }}
                                        </div>

                                    </div>

                                </div>

                            </div>


                            {{-- =================================================
                         LOCATION
                    ================================================== --}}
                            <div class="station-location-box">

                                <div class="station-location-header">

                                    <div class="station-location-title">

                                        <span
                                            class="
                                    station-location-title-icon
                                ">

                                            <i
                                                class="
                                        fa-solid
                                        fa-map-location-dot
                                    "></i>

                                        </span>

                                        အဝယ်ဒိုင်တည်နေရာ

                                    </div>


                                    @if (!empty($station->latitude) && !empty($station->longitude))
                                        <span
                                            class="
                                    station-location-badge
                                ">

                                            <i
                                                class="
                                        fa-solid
                                        fa-circle-check
                                        me-1
                                    "></i>

                                            Location ရှိပါသည်

                                        </span>
                                    @endif

                                </div>


                                {{-- MAP --}}
                                @if (!empty($station->latitude) && !empty($station->longitude))
                                    <div id="profileLocationMap"></div>


                                    {{-- COORDINATES --}}
                                    <div class="coordinate-container">

                                        <div class="coordinate-item">

                                            <span class="coordinate-label">
                                                Latitude
                                            </span>

                                            <div class="coordinate-value">
                                                {{ $station->latitudeMM }}
                                            </div>

                                        </div>


                                        <div class="coordinate-item">

                                            <span class="coordinate-label">
                                                Longitude
                                            </span>

                                            <div class="coordinate-value">
                                                {{ $station->longitudeMM }}
                                            </div>

                                        </div>

                                    </div>
                                @else
                                    <div class="station-no-location">

                                        <div>

                                            <i
                                                class="
                                        fa-solid
                                        fa-map-location-dot
                                    "></i>

                                            <div class="fw-bold mb-1">
                                                အဝယ်ဒိုင်တည်နေရာ မရှိပါ
                                            </div>

                                            <small>
                                                Latitude နှင့် Longitude
                                                အချက်အလက် မရှိသေးပါ။
                                            </small>

                                        </div>

                                    </div>
                                @endif

                            </div>

                        </div>

                    </div>

                @empty

                    {{-- =====================================================
                 EMPTY
            ====================================================== --}}

                    <div
                        class="
                text-center
                bg-white
                rounded-4
                p-5
                shadow-sm
            ">

                        <i
                            class="
                    fa-solid
                    fa-building-circle-xmark
                    fs-1
                    text-muted
                    mb-3
                "></i>

                        <h5 class="fw-bold">
                            အဝယ်ဒိုင်အချက်အလက် မတွေ့ပါ
                        </h5>

                        <p class="text-muted mb-0">
                            ပြသရန် အဝယ်ဒိုင်အချက်အလက် မရှိသေးပါ။
                        </p>

                    </div>
                @endforelse

            </div>

        </div>



    </div>
@endsection

@section('MapJS')
    <script>
        // ============================================================
        // Buying Station Location
        // ============================================================

        const profileLatitude =
            @json(isset($accountDetail[0]) ? $accountDetail[0]->latitude : null);

        const profileLongitude =
            @json(isset($accountDetail[0]) ? $accountDetail[0]->longitude : null);


        // ============================================================
        // Check Buying Station Location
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
                'Buying Station Latitude:',
                latitude
            );

            console.log(
                'Buying Station Longitude:',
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
            // Custom Buying Station Location Icon
            // ========================================================

            const profileLocationIcon =
                L.divIcon({

                    className: 'custom-profile-marker',

                    html: `

                    <div class="
                        profile-marker-wrapper
                    ">

                        <div class="
                            profile-marker
                        ">

                            <i class="
                                fa-solid
                                fa-building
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
                        fa-building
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
                            အဝယ်ဒိုင်
                        </strong>

                        <br>

                        {{ $accountDetail[0]->station_name ?? '—' }}

                    </div>


                    <div>

                        <strong>
                            လတ္တီကျု
                        </strong>

                        <br>

                        ${latitude.toFixed(7)}

                    </div>


                    <div>

                        <strong>
                            လောင်ဂျီကျု
                        </strong>

                        <br>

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

            setTimeout(
                function() {

                    profileMap.invalidateSize();

                },
                300
            );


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
                'အဝယ်ဒိုင်၏ တည်နေရာ မရှိပါ။'
            );

        }
    </script>
@endsection
