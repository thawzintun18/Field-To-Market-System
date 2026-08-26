@extends('buyer.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <h3 class="page-title"> ဂိုဒေါင်စာရင်း </h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('buyer#dashboard') }}"
                            class=" text-decoration-none">ပင်မစာမျက်နှာ</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('buyer-order#brokerList') }}"
                            class=" text-decoration-none">အဝယ်ဒိုင်စာရင်း</a></li>
                    <li class="breadcrumb-item active" aria-current="page">ဂိုဒေါင်စာရင်း</li>
                </ol>
            </nav>
        </div>
        <hr>

        {{-- <div class="row">

            @if ($warehouse->count() > 0)
                @foreach ($warehouse as $item)
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-5">
                                        <p>ဂိုဒေါင်အမည်</p>
                                    </div>
                                    <div class="col-7">
                                        <p> {{ $item->name }} </p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-5">
                                        <p>ဂိုဒေါင်တည်ရှိသည့်မြို့</p>
                                    </div>
                                    <div class="col-7">
                                        <p> {{ $item->city }} </p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-5">
                                        <p>ဂိုဒေါင်တည်နေရာ</p>
                                    </div>
                                    <div class="col-7">
                                        <p> {{ $item->location }} </p>
                                    </div>
                                </div>

                                <a href="{{ route('buyer-order#batchList', $item->id) }}"
                                    class="btn btn-gradient-info btn-rounded w-100 mt-2 py-3">Batch
                                    များကိုကြည့်ရန်</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="d-flex justify-content-center mt-3">
                    <p class=" text-primary">ဂိုဒေါင်များ မရှိသေးပါ</p>
                </div>
            @endif


        </div> --}}

        {{-- ============================================================ COMPANY SIDE BUYING STATION WAREHOUSE DETAIL 1 ROW = 2 COLUMNS ============================================================ --}} <div class="container-fluid warehouse-page py-4"> {{-- ======================================================== PAGE HEADER ========================================================= --}} <div
                class="warehouse-page-header mb-4">
                <div class="header-icon"> <i class="fa-solid fa-warehouse"></i> </div>
                <div> <span class="header-label"> BUYING STATION WAREHOUSE </span>
                    <h2> အဝယ်ဒိုင်၏ ဂိုဒေါင်များ </h2>
                    <p> အဝယ်ဒိုင်မှ သိုလှောင်ထားသော ဂိုဒေါင်များ၏ အသေးစိတ်အချက်အလက်များ </p>
                </div>
            </div> {{-- ======================================================== WAREHOUSE LIST 1 ROW = 2 COLUMNS ========================================================= --}} <div class="row g-4">
                @forelse($warehouse as $item)
                    {{-- ================================================= COLUMN ================================================== --}} <div class="col-xl-6 col-lg-6 col-md-12">
                        <div class="warehouse-detail-card"> {{-- TOP GRADIENT --}} <div class="warehouse-top-line"></div>
                            {{-- ================================================= CARD HEADER ================================================== --}} <div class="warehouse-card-header">
                                <div class="warehouse-icon-box"> <i class="fa-solid fa-warehouse"></i> </div>
                                <div class="warehouse-heading"> <span> WAREHOUSE </span>
                                    <h4> {{ $item->name ?? 'ဂိုဒေါင်အမည် မရှိပါ' }} </h4>
                                </div>
                                <div class="warehouse-badge"> <span></span> Available </div>
                            </div> {{-- ================================================= BROKER INFORMATION ================================================== --}}
                            <div class="broker-information">
                                <div class="broker-icon"> <i class="fa-solid fa-user-tie"></i> </div>
                                <div> <small> အဝယ်ဒိုင် </small> <strong> {{ $item->broker_name ?? '-' }} </strong> </div>
                            </div> {{-- ================================================= INFORMATION ================================================== --}}
                            <div class="warehouse-information"> {{-- LOCATION --}}
                                <div class="information-box location-box">

                                    <div class="information-icon">
                                        <i class="fa-solid fa-location-dot"></i>
                                    </div>

                                    <div class="information-content">
                                        <small>တည်နေရာ</small>

                                        <div class="location-scroll">
                                            <strong>
                                                {{ $item->location ?? '-' }}
                                            </strong>
                                        </div>
                                    </div>

                                </div>
                                {{-- CITY --}} <div class="information-box city-box">
                                    <div class="information-icon"> <i class="fa-solid fa-city"></i> </div>
                                    <div> <small> မြို့ </small> <strong> {{ $item->city ?? '-' }} </strong> </div>
                                </div> {{-- CAPACITY --}} <div class="information-box capacity-box">
                                    <div class="information-icon"> <i class="fa-solid fa-boxes-stacked"></i> </div>
                                    <div> <small> သိုလှောင်နိုင်မှု </small> <strong> {{ $item->capacity ?? '-' }} </strong>
                                    </div>
                                </div> {{-- COORDINATES --}} <div class="information-box coordinate-box">
                                    <div class="information-icon"> <i class="fa-solid fa-crosshairs"></i> </div>
                                    <div> <small> Coordinates </small> <strong> {{ $item->latitudeMM ?? '-' }} ,
                                            {{ $item->longitudeMM ?? '-' }} </strong> </div>
                                </div>
                            </div> {{-- ================================================= MAP ================================================== --}} <div class="warehouse-map-section">
                                <div class="map-header">
                                    <div> <i class=" fa-solid fa-map-location-dot "></i> <span> ဂိုဒေါင်တည်နေရာ </span>
                                    </div> <span class="map-status"> <i class=" fa-solid fa-location-dot "></i> LOCATION
                                    </span>
                                </div>
                                <div id="warehouseMap-{{ $item->id }}" class="warehouse-map"
                                    data-lat="{{ $item->latitude }}" data-lng="{{ $item->longitude }}"
                                    data-name="{{ $item->name }}"> </div>
                            </div> {{-- ================================================= FOOTER / BUTTON ================================================== --}} <div class="warehouse-card-footer">
                                <div class="batch-description"> <i class=" fa-solid fa-layer-group "></i> <span>
                                        ဂိုဒေါင်အတွင်းရှိ Batch များကို ကြည့်ရှုနိုင်ပါသည်။ </span> </div> <a
                                    href="{{ route('buyer-order#batchList', $item->id) }}" class="batch-view-btn"> <span>
                                        Batch များကိုကြည့်ရန် </span> <i class=" fa-solid fa-arrow-right "></i> </a>
                            </div>
                        </div>
                </div> @empty {{-- ================================================= EMPTY STATE ================================================== --}} <div class="col-12">
                        <div class="warehouse-empty">
                            <div class="empty-icon"> <i class=" fa-solid fa-warehouse "></i> </div>
                            <h4> ဂိုဒေါင်အချက်အလက် မရှိပါ </h4>
                            <p> အဝယ်ဒိုင်တွင် ဂိုဒေါင်အချက်အလက် ထည့်သွင်းထားခြင်းမရှိသေးပါ။ </p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection

@section('MapJS')
    <script>
        document.addEventListener(
            'DOMContentLoaded',
            function() {

                // ========================================================
                // Default Myanmar Location
                // ========================================================

                const defaultLat = 21.9588;

                const defaultLng = 96.0891;


                // ========================================================
                // Find All Warehouse Maps
                // ========================================================

                const warehouseMaps =
                    document.querySelectorAll(
                        '.warehouse-map'
                    );


                // ========================================================
                // Create Map For Each Warehouse
                // ========================================================

                warehouseMaps.forEach(
                    function(mapElement) {

                        // ==================================================
                        // Get Database Latitude
                        // ==================================================

                        const latitude =
                            parseFloat(
                                mapElement.dataset.lat
                            );


                        // ==================================================
                        // Get Database Longitude
                        // ==================================================

                        const longitude =
                            parseFloat(
                                mapElement.dataset.lng
                            );


                        // ==================================================
                        // Get Warehouse Name
                        // ==================================================

                        const warehouseName =
                            mapElement.dataset.name ||
                            'ဂိုဒေါင်';


                        console.log(
                            'Warehouse:',
                            warehouseName
                        );

                        console.log(
                            'Database Latitude:',
                            latitude
                        );

                        console.log(
                            'Database Longitude:',
                            longitude
                        );


                        // ==================================================
                        // Create Map
                        // ==================================================

                        const map =
                            L.map(
                                mapElement
                            ).setView(
                                [
                                    defaultLat,
                                    defaultLng
                                ],
                                6
                            );


                        // ==================================================
                        // OpenStreetMap
                        // ==================================================

                        L.tileLayer(
                            'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                maxZoom: 19,

                                attribution: '&copy; OpenStreetMap contributors'
                            }
                        ).addTo(map);


                        // ==================================================
                        // Custom Warehouse Icon
                        // ==================================================

                        const warehouseIcon =
                            L.divIcon({

                                className: 'warehouse-map-marker',

                                html: `

                            <div class="
                                warehouse-marker-wrapper
                            ">

                                <div class="
                                    warehouse-marker-pin
                                ">

                                    <i class="
                                        fa-solid
                                        fa-warehouse
                                    "></i>

                                </div>

                            </div>

                        `,

                                iconSize: [
                                    60,
                                    60
                                ],

                                iconAnchor: [
                                    30,
                                    55
                                ],

                                popupAnchor: [
                                    0,
                                    -50
                                ]

                            });


                        // ==================================================
                        // Check Database Location
                        // ==================================================

                        if (
                            !isNaN(latitude) &&
                            !isNaN(longitude)
                        ) {


                            // ==============================================
                            // Create Marker
                            // ==============================================

                            const marker =
                                L.marker(
                                    [
                                        latitude,
                                        longitude
                                    ], {
                                        icon: warehouseIcon
                                    }
                                )
                                .addTo(map);


                            // ==============================================
                            // Popup
                            // ==============================================

                            marker.bindPopup(`

                        <div style="
                            min-width:230px;
                            text-align:center;
                            padding:8px;
                        ">

                            <div style="
                                color:#0891b2;
                                font-size:15px;
                                font-weight:800;
                                margin-bottom:8px;
                            ">

                                <i class="
                                    fa-solid
                                    fa-warehouse
                                "></i>

                                ${warehouseName}

                            </div>


                            <hr style="
                                margin:8px 0;
                            ">


                            <div style="
                                text-align:left;
                                font-size:12px;
                                line-height:1.9;
                                color:#475569;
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


                            // ==============================================
                            // Automatically Open Popup
                            // ==============================================

                            marker.openPopup();


                            // ==============================================
                            // Zoom To Database Location
                            // ==============================================

                            map.setView(
                                [
                                    latitude,
                                    longitude
                                ],
                                15
                            );

                        } else {

                            // ==============================================
                            // Location မရှိရင်
                            // ==============================================

                            console.log(
                                'Warehouse location မရှိပါ:',
                                warehouseName
                            );

                        }


                        // ==================================================
                        // Fix Leaflet Map Size
                        // ==================================================

                        setTimeout(
                            function() {

                                map.invalidateSize();

                            },
                            300
                        );


                        // ==================================================
                        // Window Resize
                        // ==================================================

                        window.addEventListener(
                            'resize',
                            function() {

                                map.invalidateSize();

                            }
                        );

                    }
                );

            }
        );
    </script>
@endsection
