@extends('buyer.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <h3 class="page-title"> အဝယ်ဒိုင်စာရင်း </h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('buyer#dashboard') }}"
                            class=" text-decoration-none">ပင်မစာမျက်နှာ</a></li>
                    <li class="breadcrumb-item active" aria-current="page">အဝယ်ဒိုင်စာရင်း</li>
                </ol>
            </nav>
        </div>
        <hr>


        {{-- now  --}}

        {{-- ============================================================
    BUYING STATION LIST
============================================================ --}}

        <div class="container-fluid py-4">

            {{-- PAGE HEADER --}}
            <div class="station-list-header mb-4">
                <div>
                    <span class="station-header-badge">
                        <i class="fa-solid fa-warehouse"></i>
                        အဝယ်ဒိုင်များ
                    </span>

                    <h2 class="station-title mt-2">
                        အဝယ်ဒိုင်အချက်အလက်များ
                    </h2>

                    <p class="station-subtitle mb-0">
                        ကုမ္ပဏီနှင့်ချိတ်ဆက်ထားသော အဝယ်ဒိုင်များကို ကြည့်ရှုနိုင်ပါသည်။
                    </p>
                </div>

                <div class="station-count">
                    <div class="count-icon">
                        <i class="fa-solid fa-store"></i>
                    </div>

                    <div>
                        <span>စုစုပေါင်း</span>
                        <strong>{{ $buyer->count() }}</strong>
                    </div>
                </div>
            </div>


            {{-- ========================================================
        BUYING STATION CARDS
    ========================================================= --}}

            <div class="row g-4">

                @forelse ($buyer as $item)
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">

                        <div class="buying-station-card">

                            {{-- TOP DECORATION --}}
                            <div class="card-top-decoration"></div>


                            {{-- CARD HEADER --}}
                            <div class="station-card-header">

                                <div class="station-icon-box">
                                    <i class="fa-solid fa-warehouse"></i>
                                </div>

                                <div class="station-header-content">

                                    <span class="station-label">
                                        အဝယ်ဒိုင်
                                    </span>

                                    <h4>
                                        {{ $item->station_name }}
                                    </h4>

                                </div>

                                <div class="station-status">
                                    <span></span>
                                    Active
                                </div>

                            </div>


                            {{-- STATION INFORMATION --}}
                            <div class="station-information">

                                {{-- OWNER --}}
                                <div class="station-info-item">

                                    <div class="info-icon owner-icon">
                                        <i class="fa-solid fa-user"></i>
                                    </div>

                                    <div class="info-content">
                                        <span>တာဝန်ခံ</span>

                                        <strong>
                                            {{ $item->name ?? 'မရှိပါ' }}
                                        </strong>
                                    </div>

                                </div>


                                {{-- PHONE --}}
                                <div class="station-info-item">

                                    <div class="info-icon phone-icon">
                                        <i class="fa-solid fa-phone"></i>
                                    </div>

                                    <div class="info-content">
                                        <span>ဖုန်းနံပါတ်</span>

                                        <strong>
                                            {{ $item->phone ?? 'မရှိပါ' }}
                                        </strong>
                                    </div>

                                </div>


                                {{-- ADDRESS --}}
                                <div class="station-info-item">

                                    <div class="info-icon location-icon">
                                        <i class="fa-solid fa-location-dot"></i>
                                    </div>

                                    <div class="info-content">

                                        <span>တည်နေရာ</span>

                                        <strong class="address-text">
                                            {{ $item->address ?? 'မရှိပါ' }}
                                        </strong>

                                        <small>
                                            {{ $item->township ?? '' }},
                                            {{ $item->state_region ?? '' }}
                                        </small>

                                    </div>

                                </div>

                            </div>


                            {{-- ====================================================
                        MAP
                    ==================================================== --}}

                            @if ($item->latitude !== null && $item->longitude !== null && $item->latitude !== '' && $item->longitude !== '')
                                <div class="station-map-wrapper">

                                    <div id="stationMap{{ $item->id }}" class="station-map"
                                        data-latitude="{{ $item->latitude }}" data-longitude="{{ $item->longitude }}"
                                        data-name="{{ $item->station_name }}">
                                    </div>


                                    {{-- MAP OVERLAY --}}
                                    <div class="map-location-badge">

                                        <i class="fa-solid fa-location-dot"></i>

                                        <span>
                                            အဝယ်ဒိုင်တည်နေရာ
                                        </span>

                                    </div>

                                </div>
                            @else
                                <div class="no-map-location">

                                    <div class="no-map-icon">
                                        <i class="fa-solid fa-map-location-dot"></i>
                                    </div>

                                    <div>
                                        <strong>
                                            မြေပုံတည်နေရာ မရှိပါ
                                        </strong>

                                        <span>
                                            Latitude / Longitude ထည့်သွင်းထားခြင်းမရှိပါ။
                                        </span>
                                    </div>

                                </div>
                            @endif


                            {{-- COORDINATES --}}
                            <div class="coordinates-box">

                                <div class="coordinate-item">

                                    <i class="fa-solid fa-globe"></i>

                                    <div>
                                        <span>Latitude</span>

                                        <strong>
                                            {{ $item->latitudeMM ?? $item->latitude }}
                                        </strong>
                                    </div>

                                </div>


                                <div class="coordinate-divider"></div>


                                <div class="coordinate-item">

                                    <i class="fa-solid fa-compass"></i>

                                    <div>
                                        <span>Longitude</span>

                                        <strong>
                                            {{ $item->longitudeMM ?? $item->longitude }}
                                        </strong>
                                    </div>

                                </div>

                            </div>


                            {{-- ACTION BUTTON --}}
                            <div class="station-card-footer">

                                {{--
                            route name ကို သင့် Project ရဲ့
                            Warehouse route name နဲ့ ပြောင်းပါ။
                        --}}

                                <a href="{{ route('buyer-order#warehouseList', $item->id) }}" class="warehouse-btn">

                                    <span>
                                        <i class="fa-solid fa-warehouse"></i>
                                        ဂိုဒေါင်များကိုကြည့်ရန်
                                    </span>

                                    <i class="fa-solid fa-arrow-right btn-arrow"></i>

                                </a>

                            </div>

                        </div>

                    </div>

                @empty

                    {{-- EMPTY STATE --}}
                    <div class="col-12">

                        <div class="empty-station-card">

                            <div class="empty-icon">
                                <i class="fa-solid fa-warehouse"></i>
                            </div>

                            <h4>
                                အဝယ်ဒိုင်မရှိသေးပါ
                            </h4>

                            <p>
                                လက်ရှိတွင် ပြသရန် အဝယ်ဒိုင်အချက်အလက် မရှိသေးပါ။
                            </p>

                        </div>

                    </div>
                @endforelse

            </div>

        </div>
    </div>
    </div>
@endsection

@section('MapJS')
    <script>
        // ============================================================
        // BUYING STATION MAPS
        // Database ထဲက Latitude / Longitude ဖြင့် Map ပြခြင်း
        // ============================================================

        document.addEventListener(
            'DOMContentLoaded',
            function() {

                const stationMaps =
                    document.querySelectorAll(
                        '.station-map'
                    );


                stationMaps.forEach(
                    function(mapElement) {

                        // =================================================
                        // Get Coordinates
                        // =================================================

                        const latitude =
                            parseFloat(
                                mapElement.dataset.latitude
                            );

                        const longitude =
                            parseFloat(
                                mapElement.dataset.longitude
                            );

                        const stationName =
                            mapElement.dataset.name;


                        // =================================================
                        // Check Coordinates
                        // =================================================

                        if (
                            isNaN(latitude) ||
                            isNaN(longitude)
                        ) {

                            console.log(
                                'Invalid station location:',
                                stationName
                            );

                            return;
                        }


                        console.log(
                            'Station:',
                            stationName
                        );

                        console.log(
                            'Latitude:',
                            latitude
                        );

                        console.log(
                            'Longitude:',
                            longitude
                        );


                        // =================================================
                        // Create Map
                        // =================================================

                        const stationMap =
                            L.map(
                                mapElement.id, {
                                    zoomControl: true,

                                    attributionControl: true,

                                    dragging: true,

                                    scrollWheelZoom: true,

                                    doubleClickZoom: true,

                                    touchZoom: true
                                }
                            );


                        // =================================================
                        // OpenStreetMap
                        // =================================================

                        L.tileLayer(
                            'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                maxZoom: 19,

                                attribution: '&copy; OpenStreetMap contributors'
                            }
                        ).addTo(
                            stationMap
                        );


                        // =================================================
                        // Set Map Center
                        // =================================================

                        stationMap.setView(
                            [
                                latitude,
                                longitude
                            ],
                            16
                        );


                        // =================================================
                        // Custom Marker
                        // =================================================

                        const stationLocationIcon =
                            L.divIcon({

                                className: 'custom-station-marker',

                                html: `

                                <div class="station-marker-wrapper">

                                    <div class="station-marker">

                                        <i class="
                                            fa-solid
                                            fa-warehouse
                                        "></i>

                                    </div>

                                </div>

                            `,

                                iconSize: [
                                    50,
                                    50
                                ],

                                iconAnchor: [
                                    25,
                                    45
                                ],

                                popupAnchor: [
                                    0,
                                    -45
                                ]

                            });


                        // =================================================
                        // Create Marker
                        // =================================================

                        const stationMarker =
                            L.marker(
                                [
                                    latitude,
                                    longitude
                                ], {
                                    icon: stationLocationIcon,

                                    zIndexOffset: 1000
                                }
                            ).addTo(
                                stationMap
                            );


                        // =================================================
                        // Popup
                        // =================================================

                        stationMarker.bindPopup(`

                        <div style="
                            min-width:230px;
                            text-align:center;
                            padding:8px;
                        ">

                            <div style="
                                color:#2563eb;
                                font-size:15px;
                                font-weight:800;
                                margin-bottom:8px;
                            ">

                                <i class="
                                    fa-solid
                                    fa-warehouse
                                "></i>

                                ${stationName}

                            </div>

                            <hr style="
                                margin:8px 0;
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


                        // =================================================
                        // Open Popup
                        // =================================================

                        stationMarker.openPopup();


                        // =================================================
                        // Fix Map Size
                        // =================================================

                        setTimeout(
                            function() {

                                stationMap.invalidateSize();

                            },
                            300
                        );


                        // =================================================
                        // Window Resize
                        // =================================================

                        window.addEventListener(
                            'resize',
                            function() {

                                stationMap.invalidateSize();

                            }
                        );

                    }
                );

            }
        );
    </script>
@endsection
