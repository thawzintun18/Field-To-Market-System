@extends('farmer.layout.main')

@section('content')
    <div class="container">
        <div class="d-md-flex justify-content-between my-5">
            <div class="">
                <div class="">
                    <h3 class=" fw-bold ">အဝယ်ဒိုင်၏ ဝယ်ယူတောင်းဆိုမှု အသေးစိတ်အချက်အလက်များ</h3>
                </div>
                <div class=" d-flex justify-content-start gap-2 mt-3">
                    <a href="{{ route('farmer_purchase_request#list') }}">အဝယ်ဒိုင်၏ ဝယ်ယူတောင်းဆိုမှုစာရင်း</a>
                    <i class="fa-solid fa-arrow-right mt-1 text-primary"></i>
                    <a href="{{ route('purchase_request#detail', $purchaseRequests[0]->id) }}">အဝယ်ဒိုင်၏ ဝယ်ယူတောင်းဆိုမှု
                        အသေးစိတ်ကြည့်ရှုရန်</a>
                </div>
            </div>
            <div class=" d-flex justify-content-end mt-1">
                <div class=""><a href="{{ route('farmer_purchase_request#list') }}"
                        class=" btn btn-success rounded-5 px-3">နောက်သို့</a></div>
            </div>
        </div>

        <div class="purchase-detail-wrapper p-3 p-md-4 mb-4">

            {{-- =====================================================
                 HEADER
            ====================================================== --}}

            <div class="purchase-header mb-4">

                <div
                    class="d-flex flex-column flex-md-row
                            align-items-start align-items-md-center
                            justify-content-between gap-3">

                    <div class="d-flex align-items-center gap-3">

                        <div class="purchase-header-icon">
                            <i class="fa-solid fa-store"></i>
                        </div>

                        <div>

                            <div class="purchase-title">
                                အဝယ်ဒိုင်၏ အော်ဒါတောင်းဆိုမှု
                            </div>

                            <div class="purchase-subtitle">
                                သင့်လယ်ယာထွက်ကုန်အတွက်
                                အဝယ်ဒိုင်မှ တောင်းဆိုထားသော အော်ဒါ
                            </div>

                        </div>

                    </div>


                    <div class="purchase-status">

                        <span class="status-dot"></span>

                        @if ($purchaseRequests[0]->status == 'PENDING')
                            စောင့်ဆိုင်းနေသည်
                        @elseif ($purchaseRequests[0]->status == 'ACCEPTED')
                            လက်ခံလိုက်သည်
                        @elseif ($purchaseRequests[0]->status == 'REJECTED')
                            ငြင်းပယ်လိုက်သည်
                        @endif

                    </div>

                </div>

            </div>


            {{-- =====================================================
                 BUYING STATION + USER
            ====================================================== --}}

            <div class="row g-4 mb-4">

                {{-- BUYING STATION --}}
                <div class="col-lg-6">

                    <div class="info-card">

                        <div class="info-card-title">

                            <div class="info-card-title-icon">
                                <i class="fa-solid fa-warehouse"></i>
                            </div>

                            အဝယ်ဒိုင်အချက်အလက်

                        </div>


                        <div class="info-row">

                            <i class="fa-solid fa-store info-row-icon"></i>

                            <div>
                                <div class="info-label">
                                    အဝယ်ဒိုင်အမည်
                                </div>

                                <div class="info-value">
                                    {{ $purchaseRequests[0]->station_name ?? 'မရှိပါ' }}
                                </div>
                            </div>

                        </div>


                        <div class="info-row">

                            <i class="fa-solid fa-id-card info-row-icon"></i>

                            <div>
                                <div class="info-label">
                                    လိုင်စင်နံပါတ်
                                </div>

                                <div class="info-value">
                                    {{ $purchaseRequests[0]->license_no ?? 'မရှိပါ' }}
                                </div>
                            </div>

                        </div>


                        <div class="info-row">

                            <i class="fa-solid fa-user info-row-icon"></i>

                            <div>
                                <div class="info-label">
                                    တာဝန်ရှိသူ
                                </div>

                                <div class="info-value">
                                    {{ $purchaseRequests[0]->name ?? 'မရှိပါ' }}
                                </div>
                            </div>

                        </div>


                        <div class="info-row">

                            <i class="fa-solid fa-phone info-row-icon"></i>

                            <div>
                                <div class="info-label">
                                    ဖုန်းနံပါတ်
                                </div>

                                <div class="info-value">
                                    {{ $purchaseRequests[0]->phone ?? 'မရှိပါ' }}
                                </div>
                            </div>

                        </div>


                        <div class="info-row">

                            <i class="fa-solid fa-location-dot info-row-icon"></i>

                            <div>
                                <div class="info-label">
                                    အဝယ်ဒိုင်လိပ်စာ
                                </div>

                                <div class="info-value">
                                    {{ $purchaseRequests[0]->buyingStationAddress ?? 'မရှိပါ' }}
                                </div>
                            </div>

                        </div>

                    </div>

                </div>


                {{-- CROP / ORDER --}}
                <div class="col-lg-6">

                    <div class="info-card">

                        <div class="info-card-title">

                            <div class="info-card-title-icon">
                                <i class="fa-solid fa-seedling"></i>
                            </div>

                            အော်ဒါအချက်အလက်

                        </div>


                        <div class="info-row">

                            <i class="fa-solid fa-leaf info-row-icon"></i>

                            <div>
                                <div class="info-label">
                                    သီးနှံအမည်
                                </div>

                                <div class="info-value">
                                    {{ $purchaseRequests[0]->crop_name ?? 'မရှိပါ' }}
                                </div>
                            </div>

                        </div>


                        <div class="info-row">

                            <i class="fa-solid fa-weight-hanging info-row-icon"></i>

                            <div>
                                <div class="info-label">
                                    တောင်းဆိုသည့်ပမာဏ
                                </div>

                                <div class="info-value">
                                    {{ $purchaseRequests[0]->requested_quantity ?? '0' }}
                                    @if ($purchaseRequests[0]->unit == 'basket')
                                        တင်း
                                    @elseif ($purchaseRequests[0]->unit == 'viss')
                                        ပိဿာ
                                    @elseif ($purchaseRequests[0]->unit == 'kg')
                                        ကီလိုဂရမ်
                                    @elseif ($purchaseRequests[0]->unit == 'ton')
                                        တန်
                                    @endif
                                </div>
                            </div>

                        </div>


                        <div class="info-row">

                            <i class="fa-solid fa-boxes-stacked info-row-icon"></i>

                            <div>
                                <div class="info-label">
                                    စုစုပေါင်းထွက်ရှိနိုင်သည့်ပမာဏ
                                </div>

                                <div class="info-value">
                                    {{ $purchaseRequests[0]->total_quantity ?? '0' }}
                                    @if ($purchaseRequests[0]->unit == 'basket')
                                        တင်း
                                    @elseif ($purchaseRequests[0]->unit == 'viss')
                                        ပိဿာ
                                    @elseif ($purchaseRequests[0]->unit == 'kg')
                                        ကီလိုဂရမ်
                                    @elseif ($purchaseRequests[0]->unit == 'ton')
                                        တန်
                                    @endif
                                </div>
                            </div>

                        </div>


                        <div class="info-row">

                            <i class="fa-solid fa-ruler-combined info-row-icon"></i>

                            <div>
                                <div class="info-label">
                                    စိုက်ပျိုးမြေအကျယ်အဝန်း
                                </div>

                                <div class="info-value">
                                    {{ $purchaseRequests[0]->farm_size_acre ?? '0' }}
                                    ဧက
                                </div>
                            </div>

                        </div>


                        {{-- PRICE --}}
                        <div class="price-card mt-3">

                            <div class="price-label">
                                <i class="fa-solid fa-money-bill-wave me-1"></i>
                                ကမ်းလှမ်းထားသောဈေးနှုန်း
                                (တစ်
                                @if ($purchaseRequests[0]->unit == 'basket')
                                    တင်း
                                @elseif ($purchaseRequests[0]->unit == 'viss')
                                    ပိဿာ
                                @elseif ($purchaseRequests[0]->unit == 'kg')
                                    ကီလိုဂရမ်
                                @elseif ($purchaseRequests[0]->unit == 'ton')
                                    တန်
                                @endif ဈေးနှုန်း
                                )
                            </div>

                            <div class="price-value">

                                {{ $purchaseRequests[0]->offered_price ?? '0' }}

                                <span style="font-size:14px;">
                                    ကျပ်
                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            {{-- =====================================================
                 STATISTICS
            ====================================================== --}}

            <div class="row g-3 mb-4">

                <div class="col-md-4">

                    <div class="stat-box">

                        <div class="stat-icon">
                            <i class="fa-solid fa-seedling"></i>
                        </div>

                        <div class="stat-label">
                            သီးနှံ
                        </div>

                        <div class="stat-value">
                            {{ $purchaseRequests[0]->crop_name ?? 'မရှိပါ' }}
                        </div>

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="stat-box">

                        <div class="stat-icon">
                            <i class="fa-solid fa-weight-hanging"></i>
                        </div>

                        <div class="stat-label">
                            တောင်းဆိုသည့်ပမာဏ
                        </div>

                        <div class="stat-value">
                            {{ $purchaseRequests[0]->requested_quantity ?? '0' }}
                            @if ($purchaseRequests[0]->unit == 'basket')
                                တင်း
                            @elseif ($purchaseRequests[0]->unit == 'viss')
                                ပိဿာ
                            @elseif ($purchaseRequests[0]->unit == 'kg')
                                ကီလိုဂရမ်
                            @elseif ($purchaseRequests[0]->unit == 'ton')
                                တန်
                            @endif
                        </div>

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="stat-box">

                        <div class="stat-icon">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>

                        <div class="stat-label">
                            အဝယ်ဒိုင်တည်နေရာ
                        </div>

                        <div class="stat-value">
                            {{ $purchaseRequests[0]->buyingStationTownship ?? 'မရှိပါ' }}
                        </div>

                    </div>

                </div>

            </div>


            {{-- =====================================================
                 MAPS
            ====================================================== --}}

            <div class="row g-4">

                {{-- USER LOCATION --}}
                <div class="col-lg-6">

                    <div class="map-card">

                        <div class="map-header">

                            <div class="map-header-icon">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>

                            <div>

                                <h5 class="map-title">
                                    အဝယ်ဒိုင်ပိုင်ရှင်၏ တည်နေရာ
                                </h5>

                                <div class="map-description">
                                    Users Table ထဲရှိ Latitude / Longitude
                                </div>

                            </div>

                        </div>

                        <div id="brokerUserLocationMap" class="location-map">
                        </div>

                    </div>

                </div>


                {{-- BUYING STATION LOCATION --}}
                <div class="col-lg-6">

                    <div class="map-card">

                        <div class="map-header">

                            <div class="map-header-icon">
                                <i class="fa-solid fa-warehouse"></i>
                            </div>

                            <div>

                                <h5 class="map-title">
                                    အဝယ်ဒိုင်၏ တည်နေရာ
                                </h5>

                                <div class="map-description">
                                    Buying Station Table ထဲရှိ Latitude / Longitude
                                </div>

                            </div>

                        </div>

                        <div id="buyingStationLocationMap" class="location-map">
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
        // DATABASE LOCATION
        // ============================================================

        const brokerLatitude =
            @json($purchaseRequests[0]->userLatitude ?? null);

        const brokerLongitude =
            @json($purchaseRequests[0]->userLongitude ?? null);


        const stationLatitude =
            @json($purchaseRequests[0]->buyingStationLatitude ?? null);

        const stationLongitude =
            @json($purchaseRequests[0]->buyingStationLongitude ?? null);


        // ============================================================
        // BUYING STATION INFORMATION
        // ============================================================

        const stationName =
            @json($purchaseRequests[0]->station_name ?? 'အဝယ်ဒိုင်');

        const stationTownship =
            @json($purchaseRequests[0]->buyingStationTownship ?? '');

        const stationAddress =
            @json($purchaseRequests[0]->buyingStationAddress ?? '');


        // ============================================================
        // BROKER INFORMATION
        // ============================================================

        const brokerName =
            @json($purchaseRequests[0]->name ?? 'အဝယ်ဒိုင်ပိုင်ရှင်');

        const brokerPhone =
            @json($purchaseRequests[0]->phone ?? '');

        const brokerAddress =
            @json($purchaseRequests[0]->userAddress ?? '');

        const brokerTownship =
            @json($purchaseRequests[0]->userTownship ?? '');


        // ============================================================
        // LOCATION VALIDATION
        // ============================================================

        function hasValidLocation(latitude, longitude) {

            return (
                latitude !== null &&
                longitude !== null &&
                latitude !== '' &&
                longitude !== '' &&
                !isNaN(parseFloat(latitude)) &&
                !isNaN(parseFloat(longitude))
            );

        }


        // ============================================================
        // CREATE MAP FUNCTION
        // ============================================================

        function createLocationMap(
            mapId,
            latitude,
            longitude,
            markerType,
            popupContent
        ) {

            const mapElement =
                document.getElementById(mapId);


            // --------------------------------------------------------
            // NO LOCATION
            // --------------------------------------------------------

            if (!hasValidLocation(latitude, longitude)) {

                mapElement.innerHTML = `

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

                        တည်နေရာ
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

                return;
            }


            // ========================================================
            // PARSE COORDINATES
            // ========================================================

            const lat =
                parseFloat(latitude);

            const lng =
                parseFloat(longitude);


            // ========================================================
            // CREATE LEAFLET MAP
            // ========================================================

            const map =
                L.map(mapId, {

                    zoomControl: true,

                    attributionControl: true,

                    dragging: true,

                    scrollWheelZoom: true,

                    doubleClickZoom: true,

                    touchZoom: true

                });


            // ========================================================
            // OPEN STREET MAP
            // ========================================================

            L.tileLayer(
                'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {

                    maxZoom: 19,

                    attribution: '&copy; OpenStreetMap contributors'

                }
            ).addTo(map);


            // ========================================================
            // SET CENTER
            // ========================================================

            map.setView(
                [
                    lat,
                    lng
                ],
                16
            );


            // ========================================================
            // MARKER ICON
            // ========================================================

            let markerIcon =
                'fa-location-dot';

            if (markerType === 'user') {

                markerIcon =
                    'fa-user';

            }

            if (markerType === 'station') {

                markerIcon =
                    'fa-warehouse';

            }


            // ========================================================
            // CUSTOM MARKER
            // ========================================================

            const locationIcon =
                L.divIcon({

                    className: 'custom-profile-marker',

                    html: `

                    <div class="profile-marker-wrapper">

                        <div class="profile-marker">

                            <i class="
                                fa-solid
                                ${markerIcon}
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
            // CREATE MARKER
            // ========================================================

            const marker =
                L.marker(
                    [
                        lat,
                        lng
                    ], {

                        icon: locationIcon,

                        zIndexOffset: 1000

                    }
                )
                .addTo(map);


            // ========================================================
            // POPUP
            // ========================================================

            marker.bindPopup(
                popupContent
            );


            // ========================================================
            // AUTO OPEN POPUP
            // ========================================================

            marker.openPopup();


            // ========================================================
            // FIX LEAFLET SIZE
            // ========================================================

            setTimeout(
                function() {

                    map.invalidateSize();

                },
                300
            );


            // ========================================================
            // WINDOW RESIZE
            // ========================================================

            window.addEventListener(
                'resize',
                function() {

                    map.invalidateSize();

                }
            );

        }


        // ============================================================
        // BROKER USER LOCATION POPUP
        // ============================================================

        const brokerPopup = `

        <div style="
            min-width:250px;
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
                    fa-user
                "></i>

                ${brokerName}

            </div>


            <div style="
                color:#64748b;
                font-size:12px;
                margin-bottom:8px;
            ">

                <i class="
                    fa-solid
                    fa-location-dot
                "></i>

                ${brokerTownship}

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

                    ${hasValidLocation(
                        brokerLatitude,
                        brokerLongitude
                    )
                        ? parseFloat(brokerLatitude).toFixed(7)
                        : '-'
                    }

                </div>


                <div>

                    <strong>
                        <i class="
                            fa-solid
                            fa-location-crosshairs
                        "></i>

                        Longitude:
                    </strong>

                    ${hasValidLocation(
                        brokerLatitude,
                        brokerLongitude
                    )
                        ? parseFloat(brokerLongitude).toFixed(7)
                        : '-'
                    }

                </div>


                ${
                    brokerPhone
                    ?
                    `
                                                                                                    <div>

                                                                                                        <strong>
                                                                                                            <i class="
                                                                                                                fa-solid
                                                                                                                fa-phone
                                                                                                            "></i>

                                                                                                            ဖုန်း:
                                                                                                        </strong>

                                                                                                        ${brokerPhone}

                                                                                                    </div>
                                                                                                `
                    :
                    ''
                }


                ${
                    brokerAddress
                    ?
                    `
                                                                                                    <div>

                                                                                                        <strong>
                                                                                                            <i class="
                                                                                                                fa-solid
                                                                                                                fa-map-pin
                                                                                                            "></i>

                                                                                                            လိပ်စာ:
                                                                                                        </strong>

                                                                                                        ${brokerAddress}

                                                                                                    </div>
                                                                                                `
                    :
                    ''
                }

            </div>

        </div>

    `;


        // ============================================================
        // BUYING STATION POPUP
        // ============================================================

        const stationPopup = `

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

                    ${
                        hasValidLocation(
                            stationLatitude,
                            stationLongitude
                        )
                        ?
                        parseFloat(
                            stationLatitude
                        ).toFixed(7)
                        :
                        '-'
                    }

                </div>


                <div>

                    <strong>
                        <i class="
                            fa-solid
                            fa-location-crosshairs
                        "></i>

                        Longitude:
                    </strong>

                    ${
                        hasValidLocation(
                            stationLatitude,
                            stationLongitude
                        )
                        ?
                        parseFloat(
                            stationLongitude
                        ).toFixed(7)
                        :
                        '-'
                    }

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

    `;


        // ============================================================
        // INITIALIZE MAP 1
        // Users Table Location
        // ============================================================

        createLocationMap(
            'brokerUserLocationMap',
            brokerLatitude,
            brokerLongitude,
            'user',
            brokerPopup
        );


        // ============================================================
        // INITIALIZE MAP 2
        // Buying Station Table Location
        // ============================================================

        createLocationMap(
            'buyingStationLocationMap',
            stationLatitude,
            stationLongitude,
            'station',
            stationPopup
        );
    </script>
@endsection
