@extends('farmer.layout.main')

@section('content')
    <div class="container">
        <div class="d-md-flex justify-content-between my-5">
            <div class="">
                <div class="">
                    <h3 class=" fw-bold ">စိုက်ပျိုးမြေများ ထပ်ထည့်နိုင်ပါသည်</h3>
                </div>
                <div class=" d-flex justify-content-start gap-2 mt-3">
                    <a href="{{ route('farmer#list') }}">စိုက်ပျိုးမြေစာရင်း</a>
                    <i class="fa-solid fa-arrow-right mt-1 text-primary"></i>
                    <a href="{{ route('farmer#directPage') }}">စိုက်ပျိုးမြေအသစ်ထည့်ခြင်း</a>
                </div>
            </div>
            <div class=" d-flex justify-content-end mt-1">
                <div class=""><a href="{{ route('farmer#list') }}"
                        class=" btn btn-success rounded-5 px-3">နောက်သို့</a></div>
            </div>
        </div>

        {{-- <div class="row my-3">
            <div class="col-md-8 offset-md-2">
                <div class="card ">
                    <div class="card-body">
                        <div class="d-flex justify-content-center my-3">
                            <img src="" id="output" class=" rounded" style="display: none;" width="230px"
                                height="200px" alt="">
                        </div>
                        <form action="{{ route('farmer#create') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row ">
                                <div class="col-md-6 my-3">
                                    <label for="" class=" mb-2">စိုက်ပျိုးမြေ၏ပုံ</label>
                                    <input type="file" name="image" value="{{ old('image') }}" accept="image/*"
                                        placeholder="စိုက်ပျိုးမြေပုံထည့်ရန်"
                                        class="form-control @error('image')
                                    is-invalid
                                @enderror"
                                        onchange="loadFile(event)">
                                    @error('image')
                                        <div class="invalid-feedback"> {{ $message }} </div>
                                    @enderror
                                </div>
                                <div class="col-md-6 my-3">
                                    <label for="" class=" mb-2">စိုက်ပျိုးမြေဧက</label>
                                    <input type="text" name="acre" value="{{ old('acre') }}"
                                        placeholder="စိုက်ပျိုးမြေဧကထည့်ရန်"
                                        class="form-control @error('acre')
                                    is-invalid
                                @enderror">
                                    @error('acre')
                                        <div class="invalid-feedback"> {{ $message }} </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row ">
                                <div class="col-md-6 my-3">
                                    <label for="" class=" mb-2">လတ္တီကျု</label>
                                    <input type="text" name="lat" value="{{ old('lat') }}"
                                        placeholder="လတ္တီကျုထည့်ရန်"
                                        class="form-control @error('lat')
                                    is-invalid
                                @enderror">
                                    @error('lat')
                                        <div class="invalid-feedback"> {{ $message }} </div>
                                    @enderror
                                </div>
                                <div class="col-md-6 my-3" class=" mb-2">
                                    <label for="" class=" mb-2">လောင်ဂျီကျု</label>
                                    <input type="text" name="long" value="{{ old('long') }}" placeholder="လောင်ဂျီကျုထည့်ရန်"
                                        class="form-control @error('long')
                                    is-invalid
                                @enderror">
                                    @error('long')
                                        <div class="invalid-feedback"> {{ $message }} </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row ">
                                <div class="col-md-6 my-3">
                                    <label for="" class=" mb-2">စိုက်ပျိုးမြေ၏နေရာ</label>
                                    <textarea name="address"
                                        class=" form-control w-100 @error('address')
                                    is-invalid
                                @enderror"
                                        rows="5" placeholder="စိုက်ပျိုးမြေ၏နေရာထည့်ရန်">{{ old('address') }}</textarea>
                                    @error('address')
                                        <div class="invalid-feedback"> {{ $message }} </div>
                                    @enderror
                                </div>
                                <div class="col-md-6 my-3">
                                    <label for="" class=" mb-2">တိုင်းဒေသကြီး</label>
                                    <input type="text" name="region" value="{{ old('region') }}"
                                        placeholder="တိုင်းဒေသကြီးထည့်ရန်"
                                        class="form-control @error('region')
                                    is-invalid
                                @enderror">
                                    @error('region')
                                        <div class="invalid-feedback"> {{ $message }} </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="d-flex justify-content-center">
                                <button class=" btn btn-info rounded-5 px-3">စိုက်ပျိုးမြေ ထည့်သွင်းမည်</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div> --}}

        <div class="container-fluid py-4">

            <div class="row justify-content-center">

                <div class="col-xl-10 col-lg-11 col-md-12">

                    <div class="farm-location-box">

                        {{-- =====================================================
                    HEADER
                ====================================================== --}}

                        <div class="farm-location-header">

                            <div class="header-icon">
                                <i class="fa-solid fa-wheat-awn"></i>
                            </div>

                            <div>
                                <h4>စိုက်ပျိုးမြေ အချက်အလက်</h4>

                                <p>
                                    မြေပုံပေါ်တွင် လယ်မြေ၏ Boundary ကို ဆွဲပေးပါ
                                </p>
                            </div>

                        </div>


                        <form action="{{ route('farmer#create') }}" method="POST" enctype="multipart/form-data">

                            @csrf


                            {{-- =================================================
                        FARM IMAGE
                    ================================================== --}}

                            <div class="farm-image-section">

                                <div class="image-preview-box">

                                    <img src="" id="output" style="display:none;" alt="Farm Image">

                                    <div id="imagePlaceholder" class="image-placeholder">

                                        <i class="fa-solid fa-image"></i>

                                        <span>
                                            စိုက်ပျိုးမြေ ပုံ
                                        </span>

                                    </div>

                                </div>


                                <div class="image-upload-content">

                                    <h5>
                                        စိုက်ပျိုးမြေ၏ ပုံ
                                    </h5>

                                    <p>
                                        JPG, JPEG, PNG ဖိုင်များသာ အသုံးပြုပါ။
                                    </p>

                                    <label for="farmImage" class="upload-btn">

                                        <i class="fa-solid fa-cloud-arrow-up"></i>

                                        ပုံရွေးချယ်ရန်

                                    </label>

                                    <input type="file" name="image" id="farmImage" hidden>

                                    @error('image')
                                        <div class="text-danger mt-2">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>


                            {{-- =================================================
                        MAP
                    ================================================== --}}

                            <div class="map-section">

                                <div class="map-title">

                                    <div>

                                        <i class="fa-solid fa-map-location-dot"></i>

                                        <span>
                                            စိုက်ပျိုးမြေ တည်နေရာနှင့် Boundary
                                        </span>

                                    </div>

                                    <span class="map-required">
                                        * Map ပေါ်တွင် Boundary ဆွဲပါ
                                    </span>

                                </div>


                                <div id="farmMap" class="farm-map"></div>


                                {{-- MAP STATUS --}}

                                <div id="mapStatus" class="map-status">

                                    <i class="fa-solid fa-circle-info"></i>

                                    လယ်မြေ Boundary မဆွဲရသေးပါ

                                </div>


                                {{-- AREA RESULT --}}

                                <div id="areaResult" class="area-result" style="display:none;">

                                    <div class="area-icon">

                                        <i class="fa-solid fa-ruler-combined"></i>

                                    </div>

                                    <div>

                                        <small>
                                            စိုက်ပျိုးမြေဧရိယာ
                                        </small>

                                        <h4>

                                            <span id="areaAcre">
                                                ၀
                                            </span>

                                            ဧက

                                        </h4>

                                        <span id="areaSquareMeter">
                                            ၀ စတုရန်းမီတာ
                                        </span>

                                    </div>

                                </div>

                            </div>


                            {{-- =================================================
                        LOCATION INFORMATION
                    ================================================== --}}

                            <div class="location-info">

                                <div class="section-title">

                                    <i class="fa-solid fa-location-dot"></i>

                                    တည်နေရာအချက်အလက်

                                </div>


                                <div class="row">


                                    {{-- ADDRESS --}}

                                    <div class="col-md-6 mb-4">

                                        <label class="farm-label">

                                            <i class="fa-solid fa-road"></i>

                                            စိုက်ပျိုးမြေ၏ နေရာ

                                        </label>

                                        <div class="farm-input-wrapper">

                                            <i class="fa-solid fa-location-dot"></i>

                                            <textarea name="address" id="address" rows="4" readonly
                                                class="form-control farm-input @error('address') is-invalid @enderror" placeholder="Map ပေါ်တွင် Boundary ဆွဲပါ">{{ old('address') }}</textarea>

                                        </div>

                                        @error('address')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>


                                    {{-- TOWNSHIP --}}

                                    <div class="col-md-6 mb-4">

                                        <label class="farm-label">

                                            <i class="fa-solid fa-city"></i>

                                            မြို့နယ်

                                        </label>

                                        <div class="farm-input-wrapper">

                                            <i class="fa-solid fa-city"></i>

                                            <input type="text" name="township" id="township"
                                                value="{{ old('township') }}" readonly
                                                class="form-control farm-input @error('township') is-invalid @enderror"
                                                placeholder="Map မှ Auto ဖြည့်ပေးမည်">

                                        </div>

                                        @error('township')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>


                                    {{-- STATE REGION --}}

                                    <div class="col-md-6 mb-4">

                                        <label class="farm-label">

                                            <i class="fa-solid fa-map"></i>

                                            တိုင်းဒေသကြီး / ပြည်နယ်

                                        </label>

                                        <div class="farm-input-wrapper">

                                            <i class="fa-solid fa-map"></i>

                                            <input type="text" name="region" id="region" value="{{ old('region') }}"
                                                readonly
                                                class="form-control farm-input @error('region') is-invalid @enderror"
                                                placeholder="Map မှ Auto ဖြည့်ပေးမည်">

                                        </div>

                                        @error('region')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>


                                    {{-- ACRE --}}

                                    <div class="col-md-6 mb-4">

                                        <label class="farm-label">

                                            <i class="fa-solid fa-wheat-awn"></i>

                                            စိုက်ပျိုးမြေဧက

                                        </label>

                                        <div class="farm-input-wrapper">

                                            <i class="fa-solid fa-ruler-combined"></i>

                                            <input type="text" name="acre" id="acre"
                                                value="{{ old('acre') }}" readonly class="form-control farm-input"
                                                placeholder="Boundary ဆွဲပြီး Auto တွက်ပေးမည်">

                                        </div>

                                    </div>


                                    {{-- LATITUDE --}}

                                    <div class="col-md-6 mb-4">

                                        <label class="farm-label">

                                            <i class="fa-solid fa-compass"></i>

                                            လတ္တီကျု (Latitude)

                                        </label>

                                        <div class="farm-input-wrapper">

                                            <i class="fa-solid fa-location-arrow"></i>

                                            <input type="text" name="lat" id="latitude"
                                                value="{{ old('lat') }}" readonly class="form-control farm-input"
                                                placeholder="Map မှ Auto ဖြည့်ပေးမည်">

                                        </div>

                                    </div>


                                    {{-- LONGITUDE --}}

                                    <div class="col-md-6 mb-4">

                                        <label class="farm-label">

                                            <i class="fa-solid fa-globe"></i>

                                            လောင်ဂျီကျု (Longitude)

                                        </label>

                                        <div class="farm-input-wrapper">

                                            <i class="fa-solid fa-location-arrow"></i>

                                            <input type="text" name="long" id="longitude"
                                                value="{{ old('long') }}" readonly class="form-control farm-input"
                                                placeholder="Map မှ Auto ဖြည့်ပေးမည်">

                                        </div>

                                    </div>

                                </div>

                            </div>


                            {{-- =================================================
                        SUBMIT
                    ================================================== --}}

                            <div class="form-submit-area">

                                <button type="submit" class="farm-submit-btn">

                                    <i class="fa-solid fa-plus"></i>

                                    စိုက်ပျိုးမြေ ထည့်သွင်းမည်

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection

@section('MapJs')
    <script>
        document.addEventListener('DOMContentLoaded', function() {


            // ============================================================
            // DEFAULT LOCATION - MANDALAY
            // ============================================================

            const defaultLatitude = 21.9588;
            const defaultLongitude = 96.0891;


            // ============================================================
            // OLD VALUES
            // ============================================================

            const oldLatitude =
                "{{ old('lat', '') }}";

            const oldLongitude =
                "{{ old('long', '') }}";


            const hasOldLocation =
                oldLatitude !== '' &&
                oldLongitude !== '' &&
                !isNaN(parseFloat(oldLatitude)) &&
                !isNaN(parseFloat(oldLongitude));


            const startLatitude =
                hasOldLocation ?
                parseFloat(oldLatitude) :
                defaultLatitude;


            const startLongitude =
                hasOldLocation ?
                parseFloat(oldLongitude) :
                defaultLongitude;


            // ============================================================
            // CREATE MAP
            // ============================================================

            const map = L.map('farmMap', {

                zoomControl: true,

                attributionControl: true

            }).setView(
                [
                    startLatitude,
                    startLongitude
                ],
                hasOldLocation ? 17 : 13
            );


            // ============================================================
            // ESRI SATELLITE
            // ============================================================

            L.esri.basemapLayer(
                'Imagery'
            ).addTo(map);


            // ============================================================
            // ESRI LABELS
            // ============================================================

            L.esri.basemapLayer(
                'ImageryLabels'
            ).addTo(map);


            // ============================================================
            // DRAW LAYER
            // ============================================================

            const drawnItems =
                new L.FeatureGroup();

            map.addLayer(drawnItems);


            // ============================================================
            // DRAW CONTROL
            // ============================================================

            const drawControl =
                new L.Control.Draw({

                    position: 'topright',

                    draw: {

                        polyline: false,

                        rectangle: false,

                        circle: false,

                        circlemarker: false,

                        marker: false,

                        polygon: {

                            allowIntersection: false,

                            showArea: true,

                            showLength: true,

                            shapeOptions: {

                                color: '#16a34a',

                                fillColor: '#22c55e',

                                fillOpacity: 0.30,

                                weight: 3

                            }

                        }

                    },

                    edit: {

                        featureGroup: drawnItems,

                        remove: true

                    }

                });


            map.addControl(drawControl);


            // ============================================================
            // AREA CALCULATION
            // ============================================================

            function calculatePolygonArea(layer) {

                const latLngs =
                    layer.getLatLngs();


                if (!latLngs.length) {

                    return 0;

                }


                // Polygon first ring

                const points =
                    latLngs[0];


                if (points.length < 3) {

                    return 0;

                }


                let area = 0;


                const earthRadius = 6378137;


                for (
                    let i = 0; i < points.length; i++
                ) {

                    const p1 =
                        points[i];


                    const p2 =
                        points[
                            (i + 1) % points.length
                        ];


                    const x1 =
                        earthRadius *
                        degreesToRadians(
                            p1.lng
                        ) *
                        Math.cos(
                            degreesToRadians(
                                p1.lat
                            )
                        );


                    const y1 =
                        earthRadius *
                        degreesToRadians(
                            p1.lat
                        );


                    const x2 =
                        earthRadius *
                        degreesToRadians(
                            p2.lng
                        ) *
                        Math.cos(
                            degreesToRadians(
                                p2.lat
                            )
                        );


                    const y2 =
                        earthRadius *
                        degreesToRadians(
                            p2.lat
                        );


                    area +=
                        x1 * y2 -
                        x2 * y1;

                }


                return Math.abs(area / 2);

            }


            // ============================================================
            // DEGREE TO RADIAN
            // ============================================================

            function degreesToRadians(
                degrees
            ) {

                return degrees *
                    Math.PI /
                    180;

            }


            // ============================================================
            // SQUARE METER -> ACRE
            //
            // 1 Acre = 4046.8564224 m²
            // ============================================================

            function squareMeterToAcre(
                squareMeter
            ) {

                return squareMeter /
                    4046.8564224;

            }


            // ============================================================
            // NUMBER -> MYANMAR NUMBER
            // ============================================================

            function toMyanmarNumber(
                value
            ) {

                const numbers = {

                    '0': '၀',
                    '1': '၁',
                    '2': '၂',
                    '3': '၃',
                    '4': '၄',
                    '5': '၅',
                    '6': '၆',
                    '7': '၇',
                    '8': '၈',
                    '9': '၉'

                };


                return String(value)
                    .replace(
                        /[0-9]/g,
                        function(digit) {

                            return numbers[digit];

                        }
                    );

            }


            // ============================================================
            // SET AREA
            // ============================================================

            function updateArea(
                layer
            ) {

                const squareMeter =
                    calculatePolygonArea(
                        layer
                    );


                const acre =
                    squareMeterToAcre(
                        squareMeter
                    );


                // --------------------------------------------------------
                // ACRE INPUT
                // --------------------------------------------------------

                const acreInput =
                    document.getElementById(
                        'acre'
                    );


                if (acreInput) {

                    acreInput.value =
                        acre.toFixed(4);

                }


                // --------------------------------------------------------
                // AREA RESULT
                // --------------------------------------------------------

                const areaResult =
                    document.getElementById(
                        'areaResult'
                    );


                const areaAcre =
                    document.getElementById(
                        'areaAcre'
                    );


                const areaSquareMeter =
                    document.getElementById(
                        'areaSquareMeter'
                    );


                if (areaResult) {

                    areaResult.style.display =
                        'flex';

                }


                if (areaAcre) {

                    areaAcre.innerText =
                        toMyanmarNumber(
                            acre.toFixed(4)
                        );

                }


                if (areaSquareMeter) {

                    areaSquareMeter.innerText =
                        toMyanmarNumber(
                            squareMeter.toFixed(2)
                        ) +
                        ' စတုရန်းမီတာ';

                }

            }


            // ============================================================
            // GET POLYGON CENTER
            // ============================================================

            function getPolygonCenter(
                layer
            ) {

                const center =
                    layer.getBounds()
                    .getCenter();


                return center;

            }


            // ============================================================
            // MAP STATUS
            // ============================================================

            function updateMapStatus(
                message,
                active = false
            ) {

                const status =
                    document.getElementById(
                        'mapStatus'
                    );


                if (!status) return;


                status.classList.toggle(
                    'active',
                    active
                );


                status.innerHTML = active

                    ?
                    `
                <i class="fa-solid fa-circle-check"></i>
                ${message}
              `

                    :
                    `
                <i class="fa-solid fa-circle-info"></i>
                ${message}
              `;

            }


            // ============================================================
            // POLYGON CREATED
            // ============================================================

            map.on(
                L.Draw.Event.CREATED,
                function(event) {

                    const layer =
                        event.layer;


                    // ----------------------------------------------------
                    // ONLY ONE FARM BOUNDARY
                    // ----------------------------------------------------

                    drawnItems.clearLayers();


                    drawnItems.addLayer(
                        layer
                    );


                    // ----------------------------------------------------
                    // AREA
                    // ----------------------------------------------------

                    updateArea(
                        layer
                    );


                    // ----------------------------------------------------
                    // CENTER
                    // ----------------------------------------------------

                    const center =
                        getPolygonCenter(
                            layer
                        );


                    setCoordinates(
                        center.lat,
                        center.lng
                    );


                    // ----------------------------------------------------
                    // REVERSE GEOCODING
                    // ----------------------------------------------------

                    updateMapStatus(
                        'တည်နေရာအချက်အလက် ရှာဖွေနေသည်...',
                        false
                    );


                    getAddress(
                        center.lat,
                        center.lng
                    );

                }
            );


            // ============================================================
            // POLYGON EDITED
            // ============================================================

            map.on(
                L.Draw.Event.EDITED,
                function(event) {

                    event.layers.eachLayer(
                        function(layer) {

                            updateArea(
                                layer
                            );


                            const center =
                                getPolygonCenter(
                                    layer
                                );


                            setCoordinates(
                                center.lat,
                                center.lng
                            );


                            getAddress(
                                center.lat,
                                center.lng
                            );

                        }
                    );

                }
            );


            // ============================================================
            // POLYGON DELETED
            // ============================================================

            map.on(
                L.Draw.Event.DELETED,
                function() {

                    clearLocationFields();

                    updateMapStatus(
                        'လယ်မြေ Boundary မဆွဲရသေးပါ',
                        false
                    );

                }
            );


            // ============================================================
            // COORDINATES
            // ============================================================

            function setCoordinates(
                lat,
                lng
            ) {

                const latitude =
                    document.getElementById(
                        'latitude'
                    );


                const longitude =
                    document.getElementById(
                        'longitude'
                    );


                if (latitude) {

                    latitude.value =
                        Number(lat).toFixed(7);

                }


                if (longitude) {

                    longitude.value =
                        Number(lng).toFixed(7);

                }

            }


            // ============================================================
            // CLEAR LOCATION
            // ============================================================

            function clearLocationFields() {

                document.getElementById(
                    'acre'
                ).value = '';


                document.getElementById(
                    'latitude'
                ).value = '';


                document.getElementById(
                    'longitude'
                ).value = '';


                document.getElementById(
                    'address'
                ).value = '';


                document.getElementById(
                    'township'
                ).value = '';


                document.getElementById(
                    'region'
                ).value = '';


                const areaResult =
                    document.getElementById(
                        'areaResult'
                    );


                if (areaResult) {

                    areaResult.style.display =
                        'none';

                }

            }


            // ============================================================
            // MYANMAR LOCATION CONVERTER
            // ============================================================

            function convertMyanmarLocation(
                value
            ) {

                if (!value) return '';


                let text =
                    value.trim();


                const replacements = {

                    // Regions

                    'Mandalay Region': 'မန္တလေးတိုင်းဒေသကြီး',

                    'Mandalay': 'မန္တလေး',

                    'Yangon Region': 'ရန်ကုန်တိုင်းဒေသကြီး',

                    'Yangon': 'ရန်ကုန်',

                    'Sagaing Region': 'စစ်ကိုင်းတိုင်းဒေသကြီး',

                    'Magway Region': 'မကွေးတိုင်းဒေသကြီး',

                    'Bago Region': 'ပဲခူးတိုင်းဒေသကြီး',

                    'Ayeyarwady Region': 'ဧရာဝတီတိုင်းဒေသကြီး',

                    'Tanintharyi Region': 'တနင်္သာရီတိုင်းဒေသကြီး',

                    'Mon State': 'မွန်ပြည်နယ်',

                    'Shan State': 'ရှမ်းပြည်နယ်',

                    'Kachin State': 'ကချင်ပြည်နယ်',

                    'Kayah State': 'ကယားပြည်နယ်',

                    'Kayin State': 'ကရင်ပြည်နယ်',

                    'Rakhine State': 'ရခိုင်ပြည်နယ်',

                    'Chin State': 'ချင်းပြည်နယ်',

                    'Nay Pyi Taw': 'နေပြည်တော်',

                    'Naypyidaw Union Territory': 'နေပြည်တော် ပြည်ထောင်စုနယ်မြေ',


                    // Townships

                    'Chanayethazan Township': 'ချမ်းအေးသာဇံမြို့နယ်',

                    'Chanmyathazi Township': 'ချမ်းမြသာစည်မြို့နယ်',

                    'Amarapura Township': 'အမရပူရမြို့နယ်',

                    'Aungmyaythazan Township': 'အောင်မြေသာဇံမြို့နယ်',

                    'Pyigyidagun Township': 'ပြည်ကြီးတံခွန်မြို့နယ်',

                    'Mahaaungmyay Township': 'မဟာအောင်မြေမြို့နယ်',


                    // Common

                    'Township': 'မြို့နယ်',

                    'District': 'ခရိုင်',

                    'Village': 'ကျေးရွာ',

                    'Ward': 'ရပ်ကွက်',

                    'Street': 'လမ်း'

                };


                // Exact match

                if (
                    replacements[text]
                ) {

                    return replacements[text];

                }


                // Partial replacement

                Object.keys(
                    replacements
                ).forEach(
                    function(key) {

                        text =
                            text.replace(
                                new RegExp(
                                    key,
                                    'gi'
                                ),
                                replacements[key]
                            );

                    }
                );


                return text;

            }


            // ============================================================
            // REVERSE GEOCODING
            // ============================================================

            function getAddress(
                lat,
                lng
            ) {

                const url =
                    `https://nominatim.openstreetmap.org/reverse` +
                    `?format=json` +
                    `&lat=${lat}` +
                    `&lon=${lng}` +
                    `&zoom=18` +
                    `&addressdetails=1`;


                fetch(
                        url, {
                            headers: {

                                'Accept-Language': 'my,en'

                            }

                        }
                    )

                    .then(
                        response => {

                            if (!response.ok) {

                                throw new Error(
                                    'Reverse geocoding failed'
                                );

                            }

                            return response.json();

                        }
                    )

                    .then(
                        data => {

                            const address =
                                data.address || {};


                            // ------------------------------------------------
                            // ADDRESS
                            // ------------------------------------------------

                            let fullAddress =
                                data.display_name || '';


                            fullAddress =
                                convertMyanmarLocation(
                                    fullAddress
                                );


                            // ------------------------------------------------
                            // TOWNSHIP
                            // ------------------------------------------------

                            let township =
                                address.city_district ||
                                address.town ||
                                address.municipality ||
                                address.suburb ||
                                address.village ||
                                address.city ||
                                '';


                            township =
                                convertMyanmarLocation(
                                    township
                                );


                            // ------------------------------------------------
                            // REGION
                            // ------------------------------------------------

                            let region =
                                address.state ||
                                address.region ||
                                address.province ||
                                '';


                            region =
                                convertMyanmarLocation(
                                    region
                                );


                            // ------------------------------------------------
                            // SET INPUT
                            // ------------------------------------------------

                            document.getElementById(
                                    'address'
                                ).value =
                                fullAddress;


                            document.getElementById(
                                    'township'
                                ).value =
                                township;


                            document.getElementById(
                                    'region'
                                ).value =
                                region;


                            setCoordinates(
                                lat,
                                lng
                            );


                            updateMapStatus(
                                'လယ်မြေ Boundary နှင့် တည်နေရာကို ရွေးချယ်ပြီးပါပြီ',
                                true
                            );

                        }
                    )

                    .catch(
                        error => {

                            console.error(
                                error
                            );


                            setCoordinates(
                                lat,
                                lng
                            );


                            updateMapStatus(
                                'Boundary ရွေးချယ်ပြီးပါပြီ။ တည်နေရာအမည် ရယူ၍မရပါ။',
                                true
                            );

                        }
                    );

            }


            // ============================================================
            // IMAGE PREVIEW
            // ============================================================

            document
                .getElementById('farmImage')
                ?.addEventListener(
                    'change',
                    function(event) {

                        const file =
                            event.target.files[0];


                        if (!file) return;


                        const allowed = [
                            'image/jpeg',
                            'image/jpg',
                            'image/png'
                        ];


                        if (
                            !allowed.includes(
                                file.type
                            )
                        ) {

                            alert(
                                'JPG, JPEG, PNG ပုံဖိုင်များသာ ရွေးချယ်ပါ။'
                            );


                            event.target.value =
                                '';


                            return;

                        }


                        if (
                            file.size >
                            2 * 1024 * 1024
                        ) {

                            alert(
                                'ပုံဖိုင်သည် 2MB ထက် မကျော်ရပါ။'
                            );


                            event.target.value =
                                '';


                            return;

                        }


                        const reader =
                            new FileReader();


                        reader.onload =
                            function(e) {

                                const output =
                                    document.getElementById(
                                        'output'
                                    );


                                const placeholder =
                                    document.getElementById(
                                        'imagePlaceholder'
                                    );


                                output.src =
                                    e.target.result;


                                output.style.display =
                                    'block';


                                placeholder.style.display =
                                    'none';

                            };


                        reader.readAsDataURL(
                            file
                        );

                    }
                );


            // ============================================================
            // MAP RESIZE
            // ============================================================

            setTimeout(
                function() {

                    map.invalidateSize();

                },
                500
            );


        });
    </script>
@endsection
