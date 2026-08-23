@extends('admin.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">စိုက်ခင်းမြေစာရင်း</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin#adminDashboard') }}">ပင်မစာမျက်နှာ</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('farmer#accountList') }}">တောင်သူစာရင်း</a></li>
                            <li class="breadcrumb-item" aria-current="page">စိုက်ခင်းမြေစာရင်း</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>





        <div class="farm-list-section">

            <div class="container-fluid">

                <div class="row g-4">

                    @forelse ($farmList as $farm)
                        {{-- =================================================
                     1 ROW = 2 COLUMNS
                ================================================== --}}
                        <div class="col-xl-6 col-lg-6 col-md-6">

                            <div class="farm-detail-card">

                                {{-- TOP COLOR BAR --}}
                                <div class="farm-top-bar"></div>


                                {{-- =================================================
                             MAP
                        ================================================== --}}
                                <div class="farm-map-wrapper">

                                    <div class="farm-map-badge">

                                        <i class="fa-solid fa-satellite-dish"></i>

                                        စိုက်ပျိုးမြေ တည်နေရာ

                                    </div>


                                    @if (!empty($farm->latitude) && !empty($farm->longitude))
                                        <div class="farm-map" data-lat="{{ $farm->latitude }}"
                                            data-lng="{{ $farm->longitude }}">
                                        </div>
                                    @else
                                        <div class="farm-no-location">

                                            <div>

                                                <i
                                                    class="
                                            fa-solid
                                            fa-location-crosshairs
                                        "></i>

                                                <div class="fw-bold">
                                                    စိုက်ခင်းတည်နေရာ မရှိပါ
                                                </div>

                                                <small>
                                                    Latitude / Longitude
                                                    အချက်အလက် မရှိသေးပါ။
                                                </small>

                                            </div>

                                        </div>
                                    @endif

                                </div>


                                {{-- =================================================
                             CARD BODY
                        ================================================== --}}
                                <div class="farm-card-body">


                                    {{-- =================================================
                                 FARMER
                            ================================================== --}}
                                    <div class="farmer-mini-profile">

                                        <div class="farmer-avatar">

                                            <i
                                                class="
                                        fa-solid
                                        fa-user
                                    "></i>

                                        </div>


                                        <div>

                                            <div class="farmer-label">
                                                လယ်သမား
                                            </div>

                                            <div class="farmer-name">
                                                {{ $farm->name ?? 'အမည်မရှိပါ' }}
                                            </div>

                                        </div>


                                        <div class="farm-id-badge">

                                            <i
                                                class="
                                        fa-solid
                                        fa-seedling
                                        me-1
                                    "></i>

                                            Farm #{{ $farm->id }}

                                        </div>

                                    </div>


                                    {{-- =================================================
                                 FARM INFORMATION
                            ================================================== --}}
                                    <div class="farm-info-grid">


                                        {{-- FARM SIZE --}}
                                        <div class="farm-info-box">

                                            <div class="farm-info-icon">

                                                <i
                                                    class="
                                            fa-solid
                                            fa-ruler-combined
                                        "></i>

                                            </div>

                                            <span class="farm-info-label">
                                                စိုက်ပျိုးမြေအကျယ်
                                            </span>

                                            <div class="farm-info-value px-2">

                                                {{ $farm->farm_size_acre ?? '—' }}ဧက

                                                {{-- <span class="text-muted">
                                                    ဧက
                                                </span> --}}

                                            </div>

                                        </div>


                                        {{-- ADDRESS --}}
                                        <div class="farm-info-box">

                                            <div class="farm-info-icon">

                                                <i
                                                    class="
                                            fa-solid
                                            fa-house
                                        "></i>

                                            </div>

                                            <span class="farm-info-label">
                                                လိပ်စာ
                                            </span>

                                            <div class="farm-info-value px-2">
                                                {{ $farm->address ?? '—' }}
                                            </div>

                                        </div>


                                        {{-- TOWNSHIP --}}
                                        <div class="farm-info-box">

                                            <div class="farm-info-icon">

                                                <i
                                                    class="
                                            fa-solid
                                            fa-city
                                        "></i>

                                            </div>

                                            <span class="farm-info-label">
                                                မြို့နယ်
                                            </span>

                                            <div class="farm-info-value px-2">
                                                {{ $farm->township ?? '—' }}
                                            </div>

                                        </div>


                                        {{-- STATE REGION --}}
                                        <div class="farm-info-box">

                                            <div class="farm-info-icon">

                                                <i
                                                    class="
                                            fa-solid
                                            fa-map
                                        "></i>

                                            </div>

                                            <span class="farm-info-label">
                                                တိုင်းဒေသကြီး / ပြည်နယ်
                                            </span>

                                            <div class="farm-info-value px-2">
                                                {{ $farm->state_region ?? '—' }}
                                            </div>

                                        </div>


                                    </div>


                                    {{-- =================================================
                                 COORDINATES
                            ================================================== --}}
                                    <div class="coordinate-row">

                                        <div class="coordinate-box">

                                            <span class="coordinate-label">
                                                လတ္တီကျု (Latitude)
                                            </span>

                                            <div class="coordinate-value">

                                                {{ $farm->latitudeMM ?? '—' }}

                                            </div>

                                        </div>


                                        <div class="coordinate-box">

                                            <span class="coordinate-label">
                                                လောင်ဂျီကျု (Longitude)
                                            </span>

                                            <div class="coordinate-value">

                                                {{ $farm->longitudeMM ?? '—' }}

                                            </div>

                                        </div>

                                    </div>


                                    {{-- =================================================
                                 BUTTONS
                            ================================================== --}}
                                    <div class="farm-action-buttons">


                                        {{-- CROPS --}}
                                        <a href="{{ route('farmer#farmerCropList', [$farm->id, $farm->user_id]) }}"
                                            class="farm-btn crop-btn">

                                            <i
                                                class="
                                        ti
                                        ti-plant
                                        me-1
                                    "></i>

                                            <span>
                                                သီးနှံများ
                                            </span>

                                            <i
                                                class="
                                        ti
                                        ti-arrow-right
                                        btn-arrow
                                    "></i>

                                        </a>


                                        {{-- PAYMENT --}}
                                        <a href="{{ route('farmer#paymentMethod', $farm->user_id) }}"
                                            class="
                                        farm-btn
                                        payment-method-btn
                                    ">

                                            <i
                                                class="
                                        ti
                                        ti-wallet
                                        me-1
                                    "></i>

                                            <span>
                                                ငွေလက်ခံအကောင့်
                                            </span>

                                            <i
                                                class="
                                        ti
                                        ti-arrow-right
                                        btn-arrow
                                    "></i>

                                        </a>


                                    </div>


                                </div>

                            </div>

                        </div>

                    @empty

                        {{-- =================================================
                     EMPTY STATE
                ================================================== --}}
                        <div class="col-12">

                            <div
                                class="
                        text-center
                        py-5
                        bg-white
                        rounded-4
                        shadow-sm
                    ">

                                <i
                                    class="
                            fa-solid
                            fa-seedling
                            fs-1
                            text-success
                            mb-3
                        "></i>

                                <h5 class="fw-bold">
                                    စိုက်ပျိုးမြေ မရှိသေးပါ
                                </h5>

                                <p class="text-muted mb-0">
                                    လယ်သမား၏ စိုက်ပျိုးမြေအချက်အလက်
                                    မတွေ့ရှိပါ။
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
        document.addEventListener(
            'DOMContentLoaded',
            function() {

                // =====================================================
                // ALL FARM MAPS
                // =====================================================

                const mapElements =
                    document.querySelectorAll(
                        '.farm-map'
                    );


                mapElements.forEach(
                    function(
                        mapElement,
                        index
                    ) {

                        // =================================================
                        // GET LATITUDE
                        // =================================================

                        const lat =
                            parseFloat(
                                mapElement.getAttribute(
                                    'data-lat'
                                )
                            );


                        // =================================================
                        // GET LONGITUDE
                        // =================================================

                        const lng =
                            parseFloat(
                                mapElement.getAttribute(
                                    'data-lng'
                                )
                            );


                        console.log(
                            'Farm Map:',
                            index + 1,
                            'Latitude:',
                            lat,
                            'Longitude:',
                            lng
                        );


                        // =================================================
                        // CHECK LOCATION
                        // =================================================

                        if (
                            isNaN(lat) ||
                            isNaN(lng)
                        ) {

                            mapElement.innerHTML = `

                            <div class="
                                d-flex
                                align-items-center
                                justify-content-center
                                h-100
                            ">

                                <div class="
                                    text-center
                                    text-muted
                                ">

                                    <i class="
                                        fa-solid
                                        fa-location-crosshairs
                                        fs-2
                                        mb-2
                                    "></i>

                                    <div>
                                        စိုက်ခင်းတည်နေရာ မရှိပါ
                                    </div>

                                </div>

                            </div>

                        `;

                            return;
                        }


                        // =================================================
                        // CREATE MAP
                        // =================================================

                        const farmMap =
                            L.map(
                                mapElement, {
                                    zoomControl: true,

                                    attributionControl: true,

                                    dragging: true,

                                    scrollWheelZoom: true,

                                    doubleClickZoom: true,

                                    touchZoom: true
                                }
                            );


                        // =================================================
                        // SET VIEW
                        // =================================================

                        farmMap.setView(
                            [
                                lat,
                                lng
                            ],
                            16
                        );


                        // =================================================
                        // ESRI SATELLITE
                        // =================================================

                        L.tileLayer(

                            'https://server.arcgisonline.com/' +
                            'ArcGIS/rest/services/' +
                            'World_Imagery/MapServer/tile/{z}/{y}/{x}',

                            {

                                maxZoom: 19,

                                attribution: 'Tiles © Esri'

                            }

                        ).addTo(
                            farmMap
                        );


                        // =================================================
                        // FARM ICON
                        // =================================================

                        const farmIcon =
                            L.divIcon({

                                className: 'farm-location-marker',

                                html: `

                                <div class="
                                    farm-marker-pulse
                                ">

                                    <div class="
                                        farm-marker
                                    ">

                                        <i class="
                                            fa-solid
                                            fa-seedling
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
                                ]

                            });


                        // =================================================
                        // CREATE MARKER
                        // =================================================

                        const marker =
                            L.marker(

                                [
                                    lat,
                                    lng
                                ],

                                {
                                    icon: farmIcon,

                                    zIndexOffset: 1000
                                }

                            ).addTo(
                                farmMap
                            );


                        // =================================================
                        // POPUP
                        // =================================================

                        marker.bindPopup(`

                        <div style="
                            min-width:220px;
                            text-align:center;
                            padding:8px;
                        ">

                            <div style="
                                font-size:16px;
                                font-weight:700;
                                color:#16a34a;
                                margin-bottom:10px;
                            ">

                                <i class="
                                    fa-solid
                                    fa-seedling
                                "></i>

                                စိုက်ခင်းတည်နေရာ

                            </div>


                            <hr>


                            <div style="
                                text-align:left;
                                font-size:13px;
                                line-height:1.8;
                            ">

                                <div>

                                    <strong>
                                        လတ္တီကျု
                                    </strong>

                                    <br>

                                    ${lat.toFixed(7)}

                                </div>


                                <div>

                                    <strong>
                                        လောင်ဂျီကျု
                                    </strong>

                                    <br>

                                    ${lng.toFixed(7)}

                                </div>

                            </div>

                        </div>

                    `);


                        // =================================================
                        // OPEN POPUP
                        // =================================================

                        marker.openPopup();


                        // =================================================
                        // INVALIDATE SIZE
                        // =================================================

                        setTimeout(
                            function() {

                                farmMap.invalidateSize(
                                    true
                                );

                            },
                            300
                        );


                        setTimeout(
                            function() {

                                farmMap.invalidateSize(
                                    true
                                );

                            },
                            1000
                        );


                        // =================================================
                        // WINDOW RESIZE
                        // =================================================

                        window.addEventListener(
                            'resize',
                            function() {

                                farmMap.invalidateSize(
                                    true
                                );

                            }
                        );

                    }
                );

            }
        );
    </script>
@endsection
