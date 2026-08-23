@extends('farmer.layout.main')

@section('content')
    <div class="container">
        <div class="d-md-flex justify-content-between my-5">
            <div class="">
                <div class="">
                    <h3 class=" fw-bold ">စိုက်ပျိုးမြေ အချက်အလက်များ ပြင်နိုင်ပါသည်</h3>
                </div>
                <div class=" d-flex justify-content-start gap-2 mt-3">
                    <a href="{{ route('farmer#list') }}">စိုက်ပျိုးမြေစာရင်း</a>
                    <i class="fa-solid fa-arrow-right mt-1 text-primary"></i>
                    <a href="{{ route('farmer#edit', $farmer->id) }}">အချက်အလက်ပြင်ဆင်ရန်</a>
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
                            <img src="{{ asset('FarmerImages/' . $farmer->image) }}" id="output" class=" rounded" width="230px"
                                height="200px" alt="">
                        </div>
                        <form action="{{ route('farmer#update' , $farmer->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row ">
                                <div class="col-md-6 my-3">
                                    <label for="" class=" mb-2">စိုက်ပျိုးမြေ၏ပုံ</label>
                                    <input type="file" name="image" value="{{ old('image' , $farmer->image) }}" accept="image/*"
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
                                    <input type="number" name="acre" value="{{ old('acre' , $farmer->farm_size_acre) }}"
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
                                    <input type="number" name="lat" value="{{ old('lat' , $farmer->latitude) }}" placeholder="လတ္တီကျုထည့်ရန်"
                                        class="form-control @error('lat')
                                    is-invalid
                                @enderror">
                                    @error('lat')
                                        <div class="invalid-feedback"> {{ $message }} </div>
                                    @enderror
                                </div>
                                <div class="col-md-6 my-3" class=" mb-2">
                                    <label for="">လောင်ဂျီကျု</label>
                                    <input type="number" name="long" value="{{ old('long' , $farmer->longitude) }}" placeholder="လောင်ဂျီကျုထည့်ရန်"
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
                                        rows="5" placeholder="စိုက်ပျိုးမြေ၏နေရာထည့်ရန်">{{ old('address' , $farmer->address) }}</textarea>
                                    @error('address')
                                        <div class="invalid-feedback"> {{ $message }} </div>
                                    @enderror
                                </div>
                                <div class="col-md-6 my-3">
                                    <label for="" class=" mb-2">တိုင်းဒေသကြီး</label>
                                    <input type="text" name="region" value="{{ old('region' , $farmer->region) }}" placeholder="တိုင်းဒေသကြီးထည့်ရန်"
                                        class="form-control @error('region')
                                    is-invalid
                                @enderror">
                                    @error('region')
                                        <div class="invalid-feedback"> {{ $message }} </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="d-flex justify-content-center">
                                <button class=" btn btn-info rounded-5 px-3">အချက်အလက် ပြောင်းလဲမည်</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div> --}}

        <div class="farm-edit-page">

            <div class="container-fluid px-lg-5">

                {{-- =========================================================
            PAGE HEADER
        ========================================================== --}}

                <div class="edit-page-header">

                    <div>


                        <h2>
                            လယ်မြေအချက်အလက် ပြင်ဆင်ရန်
                        </h2>

                        <p>
                            သင့်လယ်မြေ၏ အချက်အလက်များကို
                            ပြန်လည်ပြင်ဆင်နိုင်ပါသည်။
                        </p>

                    </div>


                    <div class="edit-page-icon">

                        <i class="fa-solid fa-pen-to-square"></i>

                    </div>

                </div>



                {{-- =========================================================
            FORM
        ========================================================== --}}

                <form action="{{ route('farmer#update', $farmer->id) }}" method="post" enctype="multipart/form-data"
                    id="farmEditForm">

                    @csrf

                    <div class="row g-4">


                        {{-- =================================================
                    LEFT SIDE
                ================================================== --}}

                        <div class="col-xl-4 col-lg-5">


                            {{-- =================================================
                        IMAGE CARD
                    ================================================== --}}

                            <div class="edit-image-card">

                                <div class="card-top">

                                    <div class="card-top-icon">

                                        <i class="fa-solid fa-image"></i>

                                    </div>

                                    <div>

                                        <h5>
                                            လယ်မြေပုံ
                                        </h5>

                                        <small>
                                            လယ်မြေ၏ ပုံကို ပြင်ဆင်နိုင်ပါသည်
                                        </small>

                                    </div>

                                </div>


                                {{-- IMAGE PREVIEW --}}

                                <div class="edit-image-preview">

                                    @if ($farmer->image)
                                        <img src="{{ asset('FarmerImages/' . $farmer->image) }}" id="output"
                                            alt="လယ်မြေပုံ">

                                        <div class="image-placeholder" id="imagePlaceholder" style="display:none;">

                                            <i class="fa-solid fa-seedling"></i>

                                            <span>
                                                လယ်မြေပုံ
                                            </span>

                                        </div>
                                    @else
                                        <img src="" id="output" alt="လယ်မြေပုံ" style="display:none;">

                                        <div class="image-placeholder" id="imagePlaceholder">

                                            <i class="fa-solid fa-seedling"></i>

                                            <span>
                                                လယ်မြေပုံ ထည့်သွင်းရန်
                                            </span>

                                            <small>
                                                JPG / JPEG / PNG
                                            </small>

                                        </div>
                                    @endif

                                </div>


                                {{-- IMAGE BUTTON --}}

                                <label for="farmImage" class="change-image-btn">

                                    <i class="fa-solid fa-camera"></i>

                                    လယ်မြေပုံ ပြောင်းရန်

                                </label>


                                <input type="file" name="image" id="farmImage" accept=".jpg,.jpeg,.png">


                                <div class="image-help">

                                    <i class="fa-solid fa-circle-info"></i>

                                    JPG, JPEG, PNG

                                </div>

                            </div>



                            {{-- =================================================
                        CURRENT AREA
                    ================================================== --}}

                            <div class="current-area-card">

                                <div class="current-area-icon">

                                    <i class="fa-solid fa-wheat-awn"></i>

                                </div>

                                <div>

                                    <small>
                                        လက်ရှိ လယ်မြေအကျယ်
                                    </small>

                                    <h3>

                                        <span id="sideArea">
                                            {{ $farmer->farm_size_acreMM ?? '၀' }}
                                        </span>

                                        <span>
                                            ဧက
                                        </span>

                                    </h3>

                                </div>

                            </div>



                            {{-- =================================================
                        HELP
                    ================================================== --}}

                            <div class="edit-help-card">

                                <div class="help-icon">

                                    <i class="fa-solid fa-lightbulb"></i>

                                </div>

                                <div>

                                    <strong>
                                        ပြင်ဆင်နည်း
                                    </strong>

                                    <p>

                                        မြေပုံပေါ်ရှိ Polygon Boundary ကို
                                        ဆွဲခြင်း သို့မဟုတ် ပြင်ခြင်းဖြင့်
                                        လယ်မြေအကျယ်ကို အလိုအလျောက်
                                        တွက်ချက်ပေးပါမည်။

                                    </p>

                                </div>

                            </div>

                        </div>



                        {{-- =================================================
                    RIGHT SIDE
                ================================================== --}}

                        <div class="col-xl-8 col-lg-7">


                            {{-- =================================================
                        INFORMATION CARD
                    ================================================== --}}

                            <div class="edit-info-card">

                                <div class="section-heading">

                                    <div class="section-heading-icon">

                                        <i class="fa-solid fa-file-pen"></i>

                                    </div>

                                    <div>

                                        <h5>
                                            လယ်မြေအချက်အလက်
                                        </h5>

                                        <p>
                                            မြေပုံမှ ရရှိသော အချက်အလက်များ
                                        </p>

                                    </div>

                                </div>


                                <div class="row g-3">


                                    {{-- =================================================
                                ACRE
                            ================================================== --}}

                                    <div class="col-md-6">

                                        <div class="modern-field">

                                            <label>

                                                <i class="fa-solid fa-wheat-awn"></i>

                                                လယ်မြေအကျယ်

                                            </label>

                                            <div class="field-box">

                                                <i class="fa-solid fa-ruler-combined"></i>

                                                <input type="text" id="acre" name="farm_size_acre"
                                                    value="{{ old('farm_size_acre', $farmer->farm_size_acre) }}" readonly
                                                    placeholder="Map မှ Auto ဖြည့်ပါမည်">

                                                <span>
                                                    ဧက
                                                </span>

                                            </div>

                                            <small>
                                                Boundary မှ အလိုအလျောက်တွက်ချက်ပါမည်
                                            </small>

                                        </div>

                                    </div>



                                    {{-- =================================================
                                LATITUDE
                            ================================================== --}}

                                    <div class="col-md-6">

                                        <div class="modern-field">

                                            <label>

                                                <i class="fa-solid fa-location-crosshairs"></i>

                                                လတ္တီကျု

                                            </label>

                                            <div class="field-box">

                                                <i class="fa-solid fa-compass"></i>

                                                <input type="text" id="latitude" name="latitude"
                                                    value="{{ old('latitude', $farmer->latitude) }}" readonly
                                                    placeholder="Map မှ Auto ဖြည့်ပါမည်">

                                            </div>

                                        </div>

                                    </div>



                                    {{-- =================================================
                                LONGITUDE
                            ================================================== --}}

                                    <div class="col-md-6">

                                        <div class="modern-field">

                                            <label>

                                                <i class="fa-solid fa-earth-asia"></i>

                                                လောင်ဂျီကျု

                                            </label>

                                            <div class="field-box">

                                                <i class="fa-solid fa-location-dot"></i>

                                                <input type="text" id="longitude" name="longitude"
                                                    value="{{ old('longitude', $farmer->longitude) }}" readonly
                                                    placeholder="Map မှ Auto ဖြည့်ပါမည်">

                                            </div>

                                        </div>

                                    </div>



                                    {{-- =================================================
                                TOWNSHIP
                            ================================================== --}}

                                    <div class="col-md-6">

                                        <div class="modern-field">

                                            <label>

                                                <i class="fa-solid fa-city"></i>

                                                မြို့နယ်

                                            </label>

                                            <div class="field-box">

                                                <i class="fa-solid fa-building"></i>

                                                <input type="text" id="township" name="township"
                                                    value="{{ old('township', $farmer->township) }}" readonly
                                                    placeholder="Map မှ Auto ဖြည့်ပါမည်">

                                            </div>

                                        </div>

                                    </div>



                                    {{-- =================================================
                                REGION
                            ================================================== --}}

                                    <div class="col-md-6">

                                        <div class="modern-field">

                                            <label>

                                                <i class="fa-solid fa-map"></i>

                                                တိုင်းဒေသကြီး / ပြည်နယ်

                                            </label>

                                            <div class="field-box">

                                                <i class="fa-solid fa-map-location-dot"></i>

                                                <input type="text" id="region" name="state_region"
                                                    value="{{ old('state_region', $farmer->state_region) }}" readonly
                                                    placeholder="Map မှ Auto ဖြည့်ပါမည်">

                                            </div>

                                        </div>

                                    </div>



                                    {{-- =================================================
                                ADDRESS
                            ================================================== --}}

                                    <div class="col-12">

                                        <div class="modern-field">

                                            <label>

                                                <i class="fa-solid fa-location-dot"></i>

                                                လိပ်စာ

                                            </label>

                                            <div class="field-box textarea-box">

                                                <i class="fa-solid fa-house"></i>

                                                <textarea id="address" name="address" rows="3" readonly placeholder="Map မှ Auto ဖြည့်ပါမည်">{{ old('address', $farmer->address) }}</textarea>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>



                            {{-- =================================================
                        MAP CARD
                    ================================================== --}}

                            <div class="edit-map-card">

                                <div class="map-card-header">

                                    <div>

                                        <div class="map-card-title">

                                            <span>

                                                <i class="fa-solid fa-draw-polygon"></i>

                                            </span>

                                            <div>

                                                <h5>
                                                    လယ်မြေ Boundary
                                                </h5>

                                                <small>
                                                    Map ပေါ်တွင် Boundary ကို
                                                    ပြန်ဆွဲပါ / ပြင်ပါ
                                                </small>

                                            </div>

                                        </div>

                                    </div>


                                    <div class="map-edit-badge">

                                        <i class="fa-solid fa-pen"></i>

                                        ပြင်ဆင်နိုင်သည်

                                    </div>

                                </div>


                                {{-- MAP --}}

                                <div id="farmMap" class="farm-map"></div>


                                {{-- STATUS --}}

                                <div id="mapStatus" class="map-status">

                                    <i class="fa-solid fa-circle-info"></i>

                                    Boundary ကို ပြင်ဆင်နိုင်ပါသည်

                                </div>


                                {{-- AREA RESULT --}}

                                <div id="areaResult" class="area-result" style="display:none;">

                                    <div class="result-item">

                                        <div class="result-icon">

                                            <i class="fa-solid fa-wheat-awn"></i>

                                        </div>

                                        <div>

                                            <small>
                                                လယ်မြေအကျယ်
                                            </small>

                                            <strong id="areaAcre">
                                                ၀
                                            </strong>

                                            <span>
                                                ဧက
                                            </span>

                                        </div>

                                    </div>


                                    <div class="result-line"></div>


                                    <div class="result-item">

                                        <div class="result-icon">

                                            <i class="fa-solid fa-vector-square"></i>

                                        </div>

                                        <div>

                                            <small>
                                                စတုရန်းဧရိယာ
                                            </small>

                                            <strong id="areaSquareMeter">
                                                ၀
                                            </strong>

                                        </div>

                                    </div>

                                </div>

                            </div>



                            {{-- =================================================
                        BUTTONS
                    ================================================== --}}

                            <div class="edit-actions">

                                <a href="{{ url()->previous() }}" class="cancel-btn">

                                    <i class="fa-solid fa-arrow-left"></i>

                                    ပြန်သွားမည်

                                </a>


                                <button type="submit" class="save-btn">

                                    <span class="save-icon">

                                        <i class="fa-solid fa-floppy-disk"></i>

                                    </span>

                                    လယ်မြေအချက်အလက် သိမ်းမည်

                                </button>

                            </div>

                        </div>

                    </div>

                </form>

            </div>

        </div>
    </div>
@endsection

@section('MapJs')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            /* ============================================================
               DEFAULT LOCATION
            ============================================================ */

            const defaultLatitude = 21.9588;

            const defaultLongitude = 96.0891;


            /* ============================================================
               EXISTING FARM LOCATION
            ============================================================ */

            const savedLatitude =
                "{{ old('latitude', $farmer->latitude ?? '') }}";

            const savedLongitude =
                "{{ old('longitude', $farmer->longitude ?? '') }}";


            const hasSavedLocation =
                savedLatitude !== '' &&
                savedLongitude !== '' &&
                !isNaN(parseFloat(savedLatitude)) &&
                !isNaN(parseFloat(savedLongitude));


            const startLatitude =
                hasSavedLocation ?
                parseFloat(savedLatitude) :
                defaultLatitude;


            const startLongitude =
                hasSavedLocation ?
                parseFloat(savedLongitude) :
                defaultLongitude;


            /* ============================================================
               MAP
            ============================================================ */

            const map =
                L.map('farmMap', {

                    zoomControl: true,

                    attributionControl: true

                }).setView(
                    [
                        startLatitude,
                        startLongitude
                    ],
                    hasSavedLocation ? 17 : 13
                );


            /* ============================================================
               SATELLITE
            ============================================================ */

            L.esri.basemapLayer(
                'Imagery'
            ).addTo(map);


            L.esri.basemapLayer(
                'ImageryLabels'
            ).addTo(map);


            /* ============================================================
               DRAW LAYER
            ============================================================ */

            const drawnItems =
                new L.FeatureGroup();


            map.addLayer(
                drawnItems
            );


            /* ============================================================
               DRAW CONTROL
            ============================================================ */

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

                                fillOpacity: .30,

                                weight: 3

                            }

                        }

                    },

                    edit: {

                        featureGroup: drawnItems,

                        remove: true

                    }

                });


            map.addControl(
                drawControl
            );


            /* ============================================================
               NUMBER TO MYANMAR
            ============================================================ */

            function toMyanmarNumber(value) {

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
                        digit =>
                        numbers[digit]
                    );

            }


            /* ============================================================
               DEGREE TO RADIAN
            ============================================================ */

            function degreesToRadians(
                degrees
            ) {

                return degrees *
                    Math.PI /
                    180;

            }


            /* ============================================================
               POLYGON AREA
            ============================================================ */

            function calculatePolygonArea(
                layer
            ) {

                const latLngs =
                    layer.getLatLngs();


                if (
                    !latLngs ||
                    !latLngs.length
                ) {

                    return 0;

                }


                const points =
                    latLngs[0];


                if (
                    !points ||
                    points.length < 3
                ) {

                    return 0;

                }


                let area = 0;

                const earthRadius =
                    6378137;


                for (
                    let i = 0; i < points.length; i++
                ) {

                    const p1 =
                        points[i];


                    const p2 =
                        points[
                            (i + 1) %
                            points.length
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


                return Math.abs(
                    area / 2
                );

            }


            /* ============================================================
               SQM -> ACRE
            ============================================================ */

            function squareMeterToAcre(
                squareMeter
            ) {

                return squareMeter /
                    4046.8564224;

            }


            /* ============================================================
               UPDATE AREA
            ============================================================ */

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


                /* INPUT */

                const acreInput =
                    document.getElementById(
                        'acre'
                    );


                if (acreInput) {

                    acreInput.value =
                        acre.toFixed(4);

                }


                /* SIDE AREA */

                const sideArea =
                    document.getElementById(
                        'sideArea'
                    );


                if (sideArea) {

                    sideArea.innerText =
                        toMyanmarNumber(
                            acre.toFixed(2)
                        );

                }


                /* RESULT */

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


            /* ============================================================
               POLYGON CENTER
            ============================================================ */

            function getPolygonCenter(
                layer
            ) {

                return layer
                    .getBounds()
                    .getCenter();

            }


            /* ============================================================
               SET COORDINATES
            ============================================================ */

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
                        Number(lat)
                        .toFixed(7);

                }


                if (longitude) {

                    longitude.value =
                        Number(lng)
                        .toFixed(7);

                }

            }


            /* ============================================================
               MAP STATUS
            ============================================================ */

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


                status.innerHTML =
                    active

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


            /* ============================================================
               CLEAR
            ============================================================ */

            function clearLocationFields() {

                [
                    'acre',
                    'latitude',
                    'longitude',
                    'address',
                    'township',
                    'region'
                ].forEach(
                    id => {

                        const element =
                            document.getElementById(
                                id
                            );


                        if (element) {

                            element.value = '';

                        }

                    }
                );


                const sideArea =
                    document.getElementById(
                        'sideArea'
                    );


                if (sideArea) {

                    sideArea.innerText =
                        '၀';

                }


                const areaResult =
                    document.getElementById(
                        'areaResult'
                    );


                if (areaResult) {

                    areaResult.style.display =
                        'none';

                }

            }


            /* ============================================================
               MYANMAR LOCATION
            ============================================================ */

            function convertMyanmarLocation(
                value
            ) {

                if (!value) return '';


                let text =
                    value.trim();


                const replacements = {

                    'Mandalay Region': 'မန္တလေးတိုင်းဒေသကြီး',

                    'Mandalay': 'မန္တလေး',

                    'Yangon Region': 'ရန်ကုန်တိုင်းဒေသကြီး',

                    'Yangon': 'ရန်ကုန်',

                    'Sagaing Region': 'စစ်ကိုင်းတိုင်းဒေသကြီး',

                    'Sagaing': 'စစ်ကိုင်း',

                    'Magway Region': 'မကွေးတိုင်းဒေသကြီး',

                    'Magway': 'မကွေး',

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

                    'Chanayethazan Township': 'ချမ်းအေးသာဇံမြို့နယ်',

                    'Chanmyathazi Township': 'ချမ်းမြသာစည်မြို့နယ်',

                    'Amarapura Township': 'အမရပူရမြို့နယ်',

                    'Aungmyaythazan Township': 'အောင်မြေသာဇံမြို့နယ်',

                    'Pyigyidagun Township': 'ပြည်ကြီးတံခွန်မြို့နယ်',

                    'Mahaaungmyay Township': 'မဟာအောင်မြေမြို့နယ်',

                    'Patheingyi Township': 'ပုသိမ်ကြီးမြို့နယ်',

                    'Township': 'မြို့နယ်',

                    'District': 'ခရိုင်',

                    'Village': 'ကျေးရွာ',

                    'Ward': 'ရပ်ကွက်',

                    'Street': 'လမ်း'

                };


                if (replacements[text]) {

                    return replacements[text];

                }


                Object.keys(
                    replacements
                ).forEach(
                    key => {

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


            /* ============================================================
               REVERSE GEOCODING
            ============================================================ */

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


                            let fullAddress =
                                convertMyanmarLocation(
                                    data.display_name || ''
                                );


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


                            let region =
                                address.state ||
                                address.region ||
                                address.province ||
                                '';


                            region =
                                convertMyanmarLocation(
                                    region
                                );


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
                                'လယ်မြေ Boundary နှင့် တည်နေရာကို ပြင်ဆင်ပြီးပါပြီ',
                                true
                            );

                        }
                    )

                    .catch(
                        error => {

                            console.error(error);


                            setCoordinates(
                                lat,
                                lng
                            );


                            updateMapStatus(
                                'Boundary ပြင်ဆင်ပြီးပါပြီ။ တည်နေရာအမည် ရယူ၍မရပါ။',
                                true
                            );

                        }
                    );

            }


            /* ============================================================
               POLYGON CREATED
            ============================================================ */

            map.on(
                L.Draw.Event.CREATED,
                function(event) {

                    const layer =
                        event.layer;


                    drawnItems.clearLayers();


                    drawnItems.addLayer(
                        layer
                    );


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


            /* ============================================================
               POLYGON EDITED
            ============================================================ */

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


            /* ============================================================
               POLYGON DELETED
            ============================================================ */

            map.on(
                L.Draw.Event.DELETED,
                function() {

                    clearLocationFields();


                    updateMapStatus(
                        'လယ်မြေ Boundary ဖျက်ပြီးပါပြီ။ Boundary အသစ် ပြန်ဆွဲပါ။',
                        false
                    );

                }
            );


            /* ============================================================
               IMAGE PREVIEW
            ============================================================ */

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


                                if (placeholder) {

                                    placeholder.style.display =
                                        'none';

                                }

                            };


                        reader.readAsDataURL(
                            file
                        );

                    }
                );


            /* ============================================================
               FORM VALIDATION
            ============================================================ */

            document
                .getElementById('farmEditForm')
                ?.addEventListener(
                    'submit',
                    function(event) {

                        const acre =
                            document.getElementById(
                                'acre'
                            ).value;


                        const latitude =
                            document.getElementById(
                                'latitude'
                            ).value;


                        const longitude =
                            document.getElementById(
                                'longitude'
                            ).value;


                        if (
                            !acre ||
                            !latitude ||
                            !longitude
                        ) {

                            event.preventDefault();


                            alert(
                                'ကျေးဇူးပြု၍ မြေပုံပေါ်တွင် လယ်မြေ Boundary ကို ဆွဲပေးပါ။'
                            );


                            document
                                .getElementById(
                                    'farmMap'
                                )
                                .scrollIntoView({
                                    behavior: 'smooth',
                                    block: 'center'
                                });


                            return false;

                        }

                    }
                );


            /* ============================================================
               MAP RESIZE
            ============================================================ */

            setTimeout(
                function() {

                    map.invalidateSize();

                },
                500
            );

        });
    </script>
@endsection
