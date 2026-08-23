@extends('broker.layout.main')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
            <h3 class="mb-0">
                အ၀ယ်ဒိုင်အချက်အလက် အသေးစိတ်ကြည့်ရန်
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
                            အ၀ယ်ဒိုင်အချက်အလက် အသေးစိတ်ကြည့်ရန်
                        </span>
                    </li>
                </ol>
            </nav>
        </div>

        {{-- ============================================================
    BUYING STATION DETAIL
============================================================ --}}

        <div class="container-fluid py-4">

            {{-- ========================================================
        Main Buying Station Card
    ========================================================= --}}
            <div class="buying-station-detail-card">

                {{-- Header --}}
                <div class="buying-station-header">

                    <div class="header-icon-box">
                        <i class="fa-solid fa-warehouse"></i>
                    </div>

                    <div class="header-content">

                        <span class="header-small-title">
                            အဝယ်ဒိုင်အချက်အလက်
                        </span>

                        <h2 class=" text-white">
                            {{ $buyingStation->station_name ?? 'အဝယ်ဒိုင်' }}
                        </h2>

                        <p>
                            <i class="fa-solid fa-circle-check"></i>
                            အဝယ်ဒိုင်အသေးစိတ်အချက်အလက်
                        </p>

                    </div>

                    {{-- Edit Button --}}
                    <div class="header-action">

                        <a href="{{ route('brokerProfile#brokerEdit') }}" class="btn buying-edit-btn">

                            <i class="fa-solid fa-pen-to-square"></i>

                            အဝယ်ဒိုင်အချက်အလက်ပြင်ဆင်ရန်

                        </a>

                    </div>

                </div>


                {{-- ====================================================
            Content
        ===================================================== --}}
                <div class="row g-4 p-4">


                    {{-- ==================================================
                LEFT : INFORMATION
            =================================================== --}}
                    <div class="col-lg-5">

                        <div class="station-info-wrapper">

                            <div class="section-title">

                                <div class="section-title-icon">
                                    <i class="fa-solid fa-circle-info"></i>
                                </div>

                                <div>
                                    <h4 class=" text-white">
                                        အဝယ်ဒိုင်အချက်အလက်
                                    </h4>

                                    <span>
                                        Buying Station Information
                                    </span>
                                </div>

                            </div>


                            {{-- Station Name --}}
                            <div class="station-info-item">

                                <div class="info-icon station-icon">
                                    <i class="fa-solid fa-warehouse"></i>
                                </div>

                                <div class="info-content">

                                    <span>
                                        အဝယ်ဒိုင်အမည်
                                    </span>

                                    <strong>
                                        {{ $buyingStation->station_name ?? 'မရှိပါ' }}
                                    </strong>

                                </div>

                            </div>


                            {{-- License --}}
                            <div class="station-info-item">

                                <div class="info-icon license-icon">
                                    <i class="fa-solid fa-id-card"></i>
                                </div>

                                <div class="info-content">

                                    <span>
                                        လိုင်စင်နံပါတ်
                                    </span>

                                    <strong>
                                        {{ $buyingStation->license_no ?? 'မရှိပါ' }}
                                    </strong>

                                </div>

                            </div>


                            {{-- Address --}}
                            <div class="station-info-item">

                                <div class="info-icon address-icon">
                                    <i class="fa-solid fa-location-dot"></i>
                                </div>

                                <div class="info-content">

                                    <span>
                                        လိပ်စာ
                                    </span>

                                    <strong>
                                        {{ $buyingStation->address ?? 'မရှိပါ' }}
                                    </strong>

                                </div>

                            </div>


                            {{-- Township --}}
                            <div class="station-info-item">

                                <div class="info-icon township-icon">
                                    <i class="fa-solid fa-map-location-dot"></i>
                                </div>

                                <div class="info-content">

                                    <span>
                                        မြို့နယ်
                                    </span>

                                    <strong>
                                        {{ $buyingStation->township ?? 'မရှိပါ' }}
                                    </strong>

                                </div>

                            </div>


                            {{-- State Region --}}
                            <div class="station-info-item">

                                <div class="info-icon state-icon">
                                    <i class="fa-solid fa-map"></i>
                                </div>

                                <div class="info-content">

                                    <span>
                                        တိုင်းဒေသကြီး / ပြည်နယ်
                                    </span>

                                    <strong>
                                        {{ $buyingStation->state_region ?? 'မရှိပါ' }}
                                    </strong>

                                </div>

                            </div>


                            {{-- Coordinates --}}
                            <div class="coordinate-box">

                                <div class="coordinate-title">

                                    <i class="fa-solid fa-location-crosshairs"></i>

                                    တည်နေရာ Coordinates

                                </div>


                                <div class="row g-3">

                                    <div class="col-md-6">

                                        <div class="coordinate-item">

                                            <span>
                                                Latitude
                                            </span>

                                            <strong>
                                                {{ $latitudeMM ?? 'မရှိပါ' }}
                                            </strong>

                                        </div>

                                    </div>


                                    <div class="col-md-6">

                                        <div class="coordinate-item">

                                            <span>
                                                Longitude
                                            </span>

                                            <strong>
                                                {{ $longitudeMM ?? 'မရှိပါ' }}
                                            </strong>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- ==================================================
                RIGHT : MAP
            =================================================== --}}
                    <div class="col-lg-7">

                        <div class="station-map-wrapper">

                            <div class="map-header">

                                <div>

                                    <h4>
                                        <i class="fa-solid fa-map-location-dot"></i>

                                        အဝယ်ဒိုင်တည်နေရာ
                                    </h4>

                                    <span>
                                        Latitude နှင့် Longitude အပေါ်အခြေခံ၍ ပြသထားခြင်း
                                    </span>

                                </div>

                                <div class="map-status">

                                    <span class="status-dot"></span>

                                    Location

                                </div>

                            </div>


                            {{-- Leaflet Map --}}
                            <div id="profileLocationMap" class="buying-station-map">
                            </div>


                            {{-- Map Footer --}}
                            <div class="map-footer">

                                <div>

                                    <i class="fa-solid fa-location-dot"></i>

                                    <span>
                                        {{ $buyingStation->township ?? 'တည်နေရာမရှိပါ' }}
                                    </span>

                                </div>

                                <div>

                                    <i class="fa-solid fa-crosshairs"></i>

                                    <span>
                                        {{ $latitudeMM ?? '-' }},
                                        {{ $longitudeMM ?? '-' }}
                                    </span>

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
        // Buying Station Location
        // Database ထဲက Original Latitude / Longitude
        // ============================================================

        const profileLatitude =
            @json($buyingStation->latitude ?? null);

        const profileLongitude =
            @json($buyingStation->longitude ?? null);


        // ============================================================
        // Buying Station Information
        // ============================================================

        const stationName =
            @json($buyingStation->station_name ?? 'အဝယ်ဒိုင်');

        const stationTownship =
            @json($buyingStation->township ?? '');

        const stationAddress =
            @json($buyingStation->address ?? '');


        // ============================================================
        // Check Location
        // ============================================================

        const hasProfileLocation =
            profileLatitude !== null &&
            profileLongitude !== null &&
            profileLatitude !== '' &&
            profileLongitude !== '' &&
            !isNaN(parseFloat(profileLatitude)) &&
            !isNaN(parseFloat(profileLongitude));


        // ============================================================
        // Create Map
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
                )
                .addTo(profileMap);


            // ========================================================
            // Marker Popup
            // ========================================================

            profileMarker.bindPopup(`

            <div style="
                min-width:260px;
                text-align:center;
                padding:8px;
            ">

                <div style="
                    color:#0f766e;
                    font-size:17px;
                    font-weight:800;
                    margin-bottom:8px;
                ">

                    <i class="
                        fa-solid
                        fa-warehouse
                    "></i>

                    ${stationName}

                </div>


                <div style="
                    color:#64748b;
                    font-size:12px;
                    margin-bottom:10px;
                ">

                    <i class="
                        fa-solid
                        fa-location-dot
                    "></i>

                    ${stationTownship}

                </div>


                <hr style="
                    margin:8px 0;
                    border-color:#e2e8f0;
                ">


                <div style="
                    text-align:left;
                    font-size:13px;
                    line-height:1.9;
                    color:#475569;
                ">


                    <div>

                        <strong>
                            <i class="
                                fa-solid
                                fa-location-crosshairs
                            "></i>

                            Latitude:
                        </strong>

                        ${latitude.toFixed(7)}

                    </div>


                    <div>

                        <strong>
                            <i class="
                                fa-solid
                                fa-location-crosshairs
                            "></i>

                            Longitude:
                        </strong>

                        ${longitude.toFixed(7)}

                    </div>


                    ${
                        stationAddress
                            ?
                        `
                                            <div style="
                                                margin-top:5px;
                                            ">

                                                <strong>
                                                    <i class="
                                                        fa-solid
                                                        fa-map-pin
                                                    "></i>

                                                    လိပ်စာ:
                                                </strong>

                                                ${stationAddress}

                                            </div>
                                            `
                        :
                        ''
                    }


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

            // ========================================================
            // No Location
            // ========================================================

            document.getElementById(
                'profileLocationMap'
            ).innerHTML = `

            <div style="
                height:100%;
                display:flex;
                align-items:center;
                justify-content:center;
                flex-direction:column;
                gap:10px;
                color:#94a3b8;
                background:#f8fafc;
            ">

                <i class="
                    fa-solid
                    fa-map-location-dot
                " style="
                    font-size:42px;
                    color:#cbd5e1;
                "></i>

                <strong style="
                    color:#64748b;
                ">

                    အဝယ်ဒိုင်တည်နေရာ
                    မထည့်သွင်းရသေးပါ။

                </strong>

                <span style="
                    font-size:12px;
                ">

                    Latitude နှင့် Longitude
                    မရှိပါ။

                </span>

            </div>

        `;


            console.log(
                'Buying Station location မရှိပါ။'
            );

        }
    </script>
@endsection
