@extends('farmer.layout.main')

@section('content')
    <!-- Featured Services Section -->
    <section id="featured-services" class="featured-services section light-background">

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            @php
                $colors = ['primary', 'success', 'danger', 'warning', 'info', 'dark'];
            @endphp

            <div class="d-md-flex justify-content-center">
                <h3 class="fw-bold">ပိုင်ဆိုင်ထားသောသီးနှံများ</h3>

                <div class="slider">
                    <div class="slide-track">

                        @if ($crops->count() > 0)
                            @foreach ($crops as $crop)
                                <form action="{{ route('farmer#editCrop', $crop->id) }}" method="GET"
                                    style="display:inline;">

                                    <button class="btn btn-outline-{{ $colors[array_rand($colors)] }}">
                                        {{ $crop->name }}
                                    </button>

                                </form>
                            @endforeach
                        @else
                            <div class="d-flex justify-content-center">
                                <h5 class=" text-primary">သီးနှံများမရှိသေးပါ</h5>
                            </div>
                        @endif

                    </div>
                </div>
            </div>

            <div class="d-md-flex justify-content-between my-5">
                <div class="d-flex justify-content-start">
                    <h3 class=" fw-bold">စိုက်ပျိုးမြေစာရင်း</h3>
                </div>
                <div class="d-flex justify-content-end">
                    <div class="d-md-flex justify-content-end mt-1">
                        <div class=" me-2">
                            <a href="{{ route('farmer#directPage') }}" class=" add-btn"><i
                                    class=" me-2 fa-solid fa-plus"></i>စိုက်ပျိုးမြေများထပ်ထည့်ရန်</a>
                        </div>
                        <div class=" mt-md-0 mt-4">
                            <a href="{{ route('farmer#addCrop') }}" class=" add-btn"><i
                                    class=" me-2 fa-solid fa-plus"></i>သီးနှံအသစ်ထပ်ထည့်ရန်</a>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            {{-- <div class="row g-5">

                @if ($farmer->count() > 0)
                    @foreach ($farmer as $item)
                        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                            <div class="service-item">
                                <div class="">
                                    <img src=" {{ asset('FarmerImages/' . $item->image) }} " class=" rounded-3"
                                        width="100%" height="150px" alt="">
                                </div>
                                <p class=" mt-3">စိုက်ပျိုးမြေ၏ အချက်အလက်များ</p>
                                <div class="d-flex justify-content-between">
                                    <p>လတ္တီကျု</p>
                                    <p class="fs-5 fw-100">{{ $item->latitude }} ° N</p>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <p>လောင်ဂျီကျု</p>
                                    <p class="fs-5 fw-100">{{ $item->longitude }} ° E</p>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <p>စိုက်ပျိုးမြေဧက</p>
                                    <p class="fs-5 fw-100">{{ $item->farm_size_acre }} ဧက</p>
                                </div>
                                <div class=" d-flex justify-content-center my-2">
                                    <a href="{{ route('farmer#detail', $item->id) }}"
                                        class=" mx-1 btn btn-outline-primary"><i
                                            class="fa-solid fa-eye fs-md-5 fs-4"></i></a>
                                    <a href="{{ route('farmer#edit', $item->id) }}"
                                        class="mx-1 btn btn-outline-secondary"><i
                                            class="fa-solid fa-pen-to-square fs-md-5 fs-4"></i></a>
                                    <button class="mx-1 btn btn-outline-danger"
                                        onclick="DeleteData({{ $item->id }})"><i
                                            class="fa-solid fa-trash fs-md-5 fs-5"></i></button>
                                </div>
                                <a href="{{ route('farmer-crop#directPage' , ["farmer_id" => $item->id]) }}" class="service-link">
                                    <span>သီးနှံများစိုက်ပျိုးရန်</span>
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div><!-- End Service Item -->
                    @endforeach
                @else
                    <div class="d-flex justify-content-center">
                        <h5 class=" text-primary">စိုက်ပျိုးမြေများမရှိသေးပါ</h5>
                    </div>
                @endif

            </div> --}}

            <div class="row g-4">

                @forelse ($farmer as $farm)
                    <div class="col-lg-6 col-md-6">

                        <div class="farm-card">

                            {{-- IMAGE --}}
                            <div class="farm-image-wrapper">

                                <img src="{{ asset('FarmerImages/' . $farm->image) }}" class="farm-image"
                                    alt="စိုက်ပျိုးမြေ">

                                <div class="farm-image-overlay">

                                    <span>
                                        <i class="fa-solid fa-seedling"></i>
                                        စိုက်ပျိုးမြေ
                                    </span>

                                </div>

                            </div>


                            <div class="farm-content">

                                {{-- TITLE --}}
                                <div class="farm-title">

                                    <div class="farm-icon">
                                        <i class="fa-solid fa-location-dot"></i>
                                    </div>

                                    <div>
                                        <h5>လယ်မြေတည်နေရာ</h5>

                                        <small>
                                            {{ $farm->township ?: 'မြို့နယ် မရှိပါ' }}
                                        </small>
                                    </div>

                                </div>


                                {{-- ADDRESS --}}
                                <div class="farm-info-item">

                                    <i class="fa-solid fa-map-location-dot"></i>

                                    <div>
                                        <span>လိပ်စာ</span>

                                        <strong>
                                            {{ $farm->address ?: 'မရှိပါ' }}
                                        </strong>
                                    </div>

                                </div>


                                {{-- TOWNSHIP --}}
                                <div class="farm-info-item">

                                    <i class="fa-solid fa-city"></i>

                                    <div>
                                        <span>မြို့နယ်</span>

                                        <strong>
                                            {{ $farm->township ?: 'မရှိပါ' }}
                                        </strong>
                                    </div>

                                </div>


                                {{-- REGION --}}
                                <div class="farm-info-item">

                                    <i class="fa-solid fa-map"></i>

                                    <div>
                                        <span>တိုင်းဒေသကြီး / ပြည်နယ်</span>

                                        <strong>
                                            {{ $farm->state_region ?: 'မရှိပါ' }}
                                        </strong>
                                    </div>

                                </div>


                                {{-- FARM SIZE --}}
                                <div class="farm-info-item">

                                    <i class="fa-solid fa-ruler-combined"></i>

                                    <div>
                                        <span>လယ်မြေအကျယ်အဝန်း</span>

                                        <strong>
                                            {{ $farm->farm_size_acreMM }} ဧက
                                        </strong>
                                    </div>

                                </div>


                                {{-- COORDINATES --}}
                                <div class="coordinate-box">

                                    <div>
                                        <span>လတ္တီကျု</span>

                                        <strong>
                                            {{ $farm->latitudeMM }}
                                        </strong>
                                    </div>

                                    <div>
                                        <span>လောင်ဂျီကျု</span>

                                        <strong>
                                            {{ $farm->longitudeMM }}
                                        </strong>
                                    </div>

                                </div>


                                {{-- MAP --}}
                                <div class="farm-map" id="farm-map-{{ $farm->id }}" data-lat="{{ $farm->latitude }}"
                                    data-lng="{{ $farm->longitude }}">
                                </div>

                                <div class="coordinate-box d-flex justify-content-center">

                                    <div class=" d-flex justify-content-center my-2">
                                        <a href="{{ route('farmer#edit', $farm->id) }}"
                                            class="mx-1 btn btn-outline-secondary"><i
                                                class="fa-solid fa-pen-to-square fs-md-5 fs-4"></i></a>
                                        <button class="mx-1 btn btn-outline-danger"
                                            onclick="DeleteData({{ $farm->id }})"><i
                                                class="fa-solid fa-trash fs-md-5 fs-5"></i></button>
                                    </div>

                                </div>

                                {{-- <div class="coordinate-box d-flex justify-content-center"> --}}

                                <a href="{{ route('farmer-crop#directPage', ['farmer_id' => $farm->id]) }}"
                                    class="service-link">
                                    <span>သီးနှံများစိုက်ပျိုးရန်</span>
                                    <i class="bi bi-arrow-right"></i>
                                </a>

                                {{-- </div> --}}

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-12">

                        <div class="empty-farm">

                            <i class="fa-solid fa-tractor"></i>

                            <h5>လယ်မြေကွက် မရှိသေးပါ</h5>

                            <p>
                                သင်၏ လယ်မြေကွက်ကို ထည့်သွင်းနိုင်ပါသည်။
                            </p>

                        </div>

                    </div>
                @endforelse

            </div>

        </div>

    </section><!-- /Featured Services Section -->
@endsection

@section('DeleteData')
    <script>
        function DeleteData(id) {
            Swal.fire({
                title: "သေချာပါသလား?",
                text: "ဖျက်ပြီးပါက ပြန်လည်ရယူ၍ မရနိုင်ပါ။",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "ဖျက်မည်",
                cancelButtonText: "မဖျက်တော့ပါ"
            }).then((result) => {

                if (result.isConfirmed) {

                    Swal.fire({
                        title: "ဖျက်ပြီးပါပြီ!",
                        text: "စိုက်ပျိုးမြေ အချက်အလက်ကို အောင်မြင်စွာ ဖျက်ပြီးပါပြီ။",
                        icon: "success"
                    }).then(() => {
                        location.href = '/farmer/field/delete/' + id;
                    });

                }

            });
        }
    </script>
@endsection

@section('MapJs')
    {{-- <script>
        document.addEventListener(
            'DOMContentLoaded',
            function() {


                // =========================================================
                // ESRI SATELLITE
                // =========================================================

                const esriSatellite =
                    L.tileLayer(
                        'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                            maxZoom: 19,

                            attribution: '&copy; Esri'
                        }
                    );


                // =========================================================
                // ESRI PLACE LABELS
                // =========================================================

                const esriLabels =
                    L.tileLayer(
                        'https://services.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', {
                            maxZoom: 19,

                            attribution: '&copy; Esri'
                        }
                    );


                // =========================================================
                // CUSTOM FARM MARKER
                // =========================================================

                const farmIcon =
                    L.divIcon({

                        className: 'farm-custom-marker',

                        html: `

                        <div class="farm-marker-wrapper">

                            <div class="farm-marker-pulse"></div>

                            <div class="farm-marker">

                                <i class="fa-solid fa-location-dot"></i>

                            </div>

                        </div>

                    `,

                        iconSize: [
                            52,
                            52
                        ],

                        iconAnchor: [
                            26,
                            50
                        ],

                        popupAnchor: [
                            0,
                            -48
                        ]

                    });


                // =========================================================
                // FIND ALL FARM MAPS
                // =========================================================

                const maps =
                    document.querySelectorAll(
                        '.farm-map'
                    );


                maps.forEach(
                    function(mapElement) {


                        // =================================================
                        // DATA
                        // =================================================

                        const lat =
                            parseFloat(
                                mapElement.dataset.lat
                            );


                        const lng =
                            parseFloat(
                                mapElement.dataset.lng
                            );


                        const address =
                            mapElement.dataset.address ||
                            'မရှိပါ';


                        const township =
                            mapElement.dataset.township ||
                            'မရှိပါ';


                        const region =
                            mapElement.dataset.region ||
                            'မရှိပါ';


                        const acre =
                            mapElement.dataset.acre ||
                            '၀';


                        // =================================================
                        // INVALID COORDINATE
                        // =================================================

                        if (
                            isNaN(lat) ||
                            isNaN(lng)
                        ) {

                            mapElement.innerHTML = `

                            <div style="
                                height:100%;
                                min-height:350px;
                                display:flex;
                                align-items:center;
                                justify-content:center;
                                text-align:center;
                                background:#f8fafc;
                                color:#64748b;
                            ">

                                <div>

                                    <i
                                        class="fa-solid fa-location-crosshairs"
                                        style="
                                            font-size:40px;
                                            margin-bottom:12px;
                                        "
                                    ></i>

                                    <div>
                                        တည်နေရာအချက်အလက်
                                        မရှိပါ
                                    </div>

                                </div>

                            </div>

                        `;

                            return;

                        }


                        // =================================================
                        // CREATE MAP
                        // =================================================

                        const map =
                            L.map(
                                mapElement, {
                                    zoomControl: true
                                }
                            ).setView(
                                [
                                    lat,
                                    lng
                                ],
                                16
                            );


                        // =================================================
                        // SATELLITE
                        // =================================================

                        esriSatellite
                            .addTo(map);


                        // =================================================
                        // LABELS
                        // =================================================

                        esriLabels
                            .addTo(map);


                        // =================================================
                        // MARKER
                        // =================================================

                        const marker =
                            L.marker(
                                [
                                    lat,
                                    lng
                                ], {
                                    icon: farmIcon,

                                    zIndexOffset: 1000
                                }
                            )
                            .addTo(map);


                        // =================================================
                        // POPUP
                        // =================================================

                        marker.bindPopup(`

                        <div style="
                            width:250px;
                            padding:8px;
                        ">

                            <div style="
                                text-align:center;
                                color:#15803d;
                                font-size:16px;
                                font-weight:800;
                                margin-bottom:10px;
                            ">

                                <i class="
                                    fa-solid
                                    fa-wheat-awn
                                "></i>

                                စိုက်ပျိုးမြေကွက်

                            </div>

                            <hr>

                            <div style="
                                font-size:13px;
                                line-height:1.9;
                                color:#334155;
                            ">

                                <div>

                                    <strong>
                                        <i class="
                                            fa-solid
                                            fa-location-dot
                                        "></i>

                                        တည်နေရာ
                                    </strong>

                                    <br>

                                    ${address}

                                </div>


                                <div>

                                    <strong>
                                        မြို့နယ် -
                                    </strong>

                                    ${township}

                                </div>


                                <div>

                                    <strong>
                                        တိုင်း / ပြည်နယ် -
                                    </strong>

                                    ${region}

                                </div>


                                <div>

                                    <strong>
                                        အကျယ် -
                                    </strong>

                                    ${acre}
                                    ဧက

                                </div>


                                <hr>


                                <div>

                                    <strong>
                                        လတ္တီကျု -
                                    </strong>

                                    ${lat.toFixed(7)}

                                </div>


                                <div>

                                    <strong>
                                        လောင်ဂျီကျု -
                                    </strong>

                                    ${lng.toFixed(7)}

                                </div>

                            </div>

                        </div>

                    `);


                        // =================================================
                        // OPEN POPUP
                        // =================================================

                        marker.on(
                            'click',
                            function() {

                                marker.openPopup();

                            }
                        );


                        // =================================================
                        // MAP RESIZE
                        // =================================================

                        setTimeout(
                            function() {

                                map.invalidateSize();

                            },
                            400
                        );

                    }
                );

            }

        );
    </script> --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const mapElements =
                document.querySelectorAll('.farm-map');


            mapElements.forEach(function(mapElement, index) {

                // =====================================================
                // GET LOCATION
                // =====================================================

                const lat =
                    parseFloat(
                        mapElement.getAttribute('data-lat')
                    );

                const lng =
                    parseFloat(
                        mapElement.getAttribute('data-lng')
                    );


                console.log(
                    'Farm Map:',
                    index + 1,
                    'Lat:',
                    lat,
                    'Lng:',
                    lng
                );


                // =====================================================
                // CHECK LAT / LNG
                // =====================================================

                if (
                    isNaN(lat) ||
                    isNaN(lng)
                ) {

                    mapElement.innerHTML = `
                <div class="d-flex
                            align-items-center
                            justify-content-center
                            h-100">

                    <div class="text-center text-muted">

                        <i class="fa-solid
                                  fa-location-crosshairs
                                  fs-2
                                  mb-2">
                        </i>

                        <div>
                            တည်နေရာ မရှိပါ
                        </div>

                    </div>

                </div>
            `;

                    return;
                }


                // =====================================================
                // CREATE MAP
                // =====================================================

                const farmMap =
                    L.map(
                        mapElement, {
                            zoomControl: true
                        }
                    );


                // =====================================================
                // SET VIEW
                // =====================================================

                farmMap.setView(
                    [lat, lng],
                    16
                );


                // =====================================================
                // ESRI SATELLITE
                // =====================================================

                L.tileLayer(

                    'https://server.arcgisonline.com/' +
                    'ArcGIS/rest/services/' +
                    'World_Imagery/MapServer/tile/{z}/{y}/{x}',

                    {
                        maxZoom: 19,

                        attribution: 'Tiles © Esri'
                    }

                ).addTo(farmMap);


                // =====================================================
                // MARKER ICON
                // =====================================================

                const farmIcon =
                    L.divIcon({

                        className: 'farm-location-marker',

                        html: `

                    <div class="farm-marker-pulse">

                        <div class="farm-marker">

                            <i class="
                                fa-solid
                                fa-location-dot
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


                // =====================================================
                // MARKER
                // =====================================================

                const marker =
                    L.marker(
                        [lat, lng], {
                            icon: farmIcon
                        }
                    ).addTo(farmMap);


                // =====================================================
                // POPUP
                // =====================================================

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

                    လယ်မြေတည်နေရာ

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


                // =====================================================
                // INVALIDATE SIZE
                // =====================================================

                setTimeout(function() {

                    farmMap.invalidateSize(true);

                }, 300);


                // =====================================================
                // SECOND RESIZE
                // =====================================================

                setTimeout(function() {

                    farmMap.invalidateSize(true);

                }, 1000);


                // =====================================================
                // WINDOW RESIZE
                // =====================================================

                window.addEventListener(
                    'resize',
                    function() {

                        farmMap.invalidateSize(true);

                    }
                );

            });

        });
    </script>
@endsection
