@extends('broker.layout.main')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
            <h3 class="mb-0">
                အ၀ယ်ဒိုင်အချက်အလက်ပြင်ဆင်ရန်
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
                    <li class="breadcrumb-item">
                        <a class="d-flex align-items-center text-decoration-none"
                            href="{{ route('brokerProfile#brokerDetail') }}">
                            <span class="text-body fs-14 hover">
                                အ၀ယ်ဒိုင်အချက်အလက် အသေးစိတ်ကြည့်ရန်
                            </span>
                        </a>
                    </li>
                    <li aria-current="page" class="breadcrumb-item active">
                        <span class="text-secondary">
                            အ၀ယ်ဒိုင်အချက်အလက်ပြင်ဆင်ရန်
                        </span>
                    </li>
                </ol>
            </nav>
        </div>

        <div class="container-fluid py-4">

            <div class="buying-station-edit-card">

                {{-- =====================================================
            HEADER
        ====================================================== --}}
                <div class="station-edit-header">

                    <div class="station-header-icon">
                        <i class="fa-solid fa-store"></i>
                    </div>

                    <div class="station-header-content">

                        <span class="station-small-title">
                            အဝယ်ဒိုင် စီမံခန့်ခွဲမှု
                        </span>

                        <h2 class=" text-white">
                            အဝယ်ဒိုင်အချက်အလက်ပြင်ဆင်ခြင်း
                        </h2>

                        <p>
                            အဝယ်ဒိုင်၏ အချက်အလက်များကို ပြင်ဆင်ပြီး
                            မြေပုံမှ တည်နေရာကို ရွေးချယ်နိုင်ပါသည်။
                        </p>

                    </div>

                </div>


                {{-- =====================================================
            FORM
        ====================================================== --}}
                <form action="{{ route('brokerProfile#brokerUpdate', $buyingStation->id) }}" method="POST"
                    id="buyingStationForm">

                    @csrf


                    <div class="row g-0">


                        {{-- =================================================
                    LEFT FORM
                ================================================== --}}
                        <div class="col-lg-5">

                            <div class="station-form-area">


                                {{-- =================================================
                            BASIC INFORMATION
                        ================================================== --}}
                                <div class="station-section-title">

                                    <div class="section-icon purple">
                                        <i class="fa-solid fa-circle-info"></i>
                                    </div>

                                    <div>

                                        <h4>
                                            အဝယ်ဒိုင်အချက်အလက်
                                        </h4>

                                        <span>
                                            အခြေခံအချက်အလက်များ
                                        </span>

                                    </div>

                                </div>


                                {{-- =================================================
                            STATION NAME
                        ================================================== --}}
                                <div class="station-input-group">

                                    <label for="station_name">

                                        <i class="fa-solid fa-building"></i>

                                        အဝယ်ဒိုင်အမည်

                                        <span class="required-badge">
                                            လိုအပ်သည်
                                        </span>

                                    </label>


                                    <div class="station-input-wrapper">

                                        <i
                                            class="
                                    fa-solid
                                    fa-store
                                    station-input-icon
                                "></i>


                                        <input type="text" name="station_name" id="station_name"
                                            class="form-control station-input"
                                            value="{{ old('station_name', $buyingStation->station_name ?? '') }}"
                                            placeholder="အဝယ်ဒိုင်အမည် ထည့်ပါ" required>

                                    </div>

                                </div>


                                {{-- =================================================
                            LICENSE NO
                        ================================================== --}}
                                <div class="station-input-group">

                                    <label for="license_no">

                                        <i class="fa-solid fa-id-card"></i>

                                        လိုင်စင်နံပါတ်

                                        <span class="required-badge">
                                            လိုအပ်သည်
                                        </span>

                                    </label>


                                    <div class="station-input-wrapper">

                                        <i
                                            class="
                                    fa-solid
                                    fa-id-card
                                    station-input-icon
                                "></i>


                                        <input type="text" name="license_no" id="license_no"
                                            class="form-control station-input"
                                            value="{{ old('license_no', $buyingStation->license_no ?? '') }}"
                                            placeholder="လိုင်စင်နံပါတ် ထည့်ပါ" required>

                                    </div>

                                </div>


                                {{-- =================================================
                            LOCATION TITLE
                        ================================================== --}}
                                <div class="station-section-title location-title">

                                    <div class="section-icon green">
                                        <i class="fa-solid fa-location-dot"></i>
                                    </div>

                                    <div>

                                        <h4>
                                            တည်နေရာအချက်အလက်
                                        </h4>

                                        <span>
                                            မြေပုံမှ အလိုအလျောက်ဖြည့်သွင်းပါမည်
                                        </span>

                                    </div>

                                </div>


                                {{-- =================================================
                            ADDRESS
                        ================================================== --}}
                                <div class="station-input-group">

                                    <label for="address">

                                        <i class="fa-solid fa-road"></i>

                                        လိပ်စာ

                                        <span class="auto-badge">
                                            AUTO
                                        </span>

                                    </label>


                                    <div class="station-input-wrapper">

                                        <i
                                            class="
                                    fa-solid
                                    fa-location-dot
                                    station-input-icon
                                "></i>


                                        <input type="text" name="address" id="address"
                                            class="
                                        form-control
                                        station-input
                                        readonly-location-input
                                    "
                                            value="{{ old('address', $buyingStation->address ?? '') }}"
                                            placeholder="မြေပုံပေါ်တွင် တည်နေရာရွေးပါ" readonly>


                                        <i
                                            class="
                                    fa-solid
                                    fa-lock
                                    station-lock-icon
                                "></i>

                                    </div>


                                    <small class="location-help">

                                        <i class="fa-solid fa-circle-info"></i>

                                        မြေပုံပေါ်တွင် Click လုပ်ပါက
                                        လိပ်စာကို အလိုအလျောက်ဖြည့်ပေးပါမည်။

                                    </small>

                                </div>


                                {{-- =================================================
                            TOWNSHIP
                        ================================================== --}}
                                <div class="station-input-group">

                                    <label for="township">

                                        <i class="fa-solid fa-city"></i>

                                        မြို့နယ်

                                        <span class="auto-badge">
                                            AUTO
                                        </span>

                                    </label>


                                    <div class="station-input-wrapper">

                                        <i
                                            class="
                                    fa-solid
                                    fa-city
                                    station-input-icon
                                "></i>


                                        <input type="text" name="township" id="township"
                                            class="
                                        form-control
                                        station-input
                                        readonly-location-input
                                    "
                                            value="{{ old('township', $buyingStation->township ?? '') }}"
                                            placeholder="မြို့နယ်" readonly>


                                        <i
                                            class="
                                    fa-solid
                                    fa-lock
                                    station-lock-icon
                                "></i>

                                    </div>

                                </div>


                                {{-- =================================================
                            STATE REGION
                        ================================================== --}}
                                <div class="station-input-group">

                                    <label for="state_region">

                                        <i class="fa-solid fa-map"></i>

                                        တိုင်းဒေသကြီး / ပြည်နယ်

                                        <span class="auto-badge">
                                            AUTO
                                        </span>

                                    </label>


                                    <div class="station-input-wrapper">

                                        <i
                                            class="
                                    fa-solid
                                    fa-map
                                    station-input-icon
                                "></i>


                                        <input type="text" name="state_region" id="state_region"
                                            class="
                                        form-control
                                        station-input
                                        readonly-location-input
                                    "
                                            value="{{ old('state_region', $buyingStation->state_region ?? '') }}"
                                            placeholder="တိုင်းဒေသကြီး / ပြည်နယ်" readonly>


                                        <i
                                            class="
                                    fa-solid
                                    fa-lock
                                    station-lock-icon
                                "></i>

                                    </div>

                                </div>


                                {{-- =================================================
                            COORDINATES
                        ================================================== --}}
                                <div class="row g-3">

                                    <div class="col-md-6">

                                        <div class="station-input-group">

                                            <label for="latitude">

                                                <i class="fa-solid fa-compass"></i>

                                                Latitude

                                                <span class="auto-badge">
                                                    AUTO
                                                </span>

                                            </label>


                                            <div class="station-input-wrapper">

                                                <i
                                                    class="
                                            fa-solid
                                            fa-location-crosshairs
                                            station-input-icon
                                        "></i>


                                                <input type="text" name="latitude" id="latitude"
                                                    class="
                                                form-control
                                                station-input
                                                coordinate-input
                                                readonly-location-input
                                            "
                                                    value="{{ old('latitude', $buyingStation->latitude ?? '') }}"
                                                    placeholder="Latitude" readonly>


                                                <i
                                                    class="
                                            fa-solid
                                            fa-lock
                                            station-lock-icon
                                        "></i>

                                            </div>

                                        </div>

                                    </div>


                                    <div class="col-md-6">

                                        <div class="station-input-group">

                                            <label for="longitude">

                                                <i class="fa-solid fa-compass"></i>

                                                Longitude

                                                <span class="auto-badge">
                                                    AUTO
                                                </span>

                                            </label>


                                            <div class="station-input-wrapper">

                                                <i
                                                    class="
                                            fa-solid
                                            fa-location-crosshairs
                                            station-input-icon
                                        "></i>


                                                <input type="text" name="longitude" id="longitude"
                                                    class="
                                                form-control
                                                station-input
                                                coordinate-input
                                                readonly-location-input
                                            "
                                                    value="{{ old('longitude', $buyingStation->longitude ?? '') }}"
                                                    placeholder="Longitude" readonly>


                                                <i
                                                    class="
                                            fa-solid
                                            fa-lock
                                            station-lock-icon
                                        "></i>

                                            </div>

                                        </div>

                                    </div>

                                </div>


                                {{-- =================================================
                            MAP STATUS
                        ================================================== --}}
                                <div class="station-map-status" id="mapStatus">

                                    <i
                                        class="
                                fa-solid
                                fa-circle-info
                            "></i>

                                    မြေပုံပေါ်တွင် အဝယ်ဒိုင်တည်နေရာကို
                                    ရွေးချယ်ပါ။

                                </div>


                                {{-- =================================================
                            SUBMIT BUTTON
                        ================================================== --}}
                                <button type="submit" class="station-submit-btn" id="submitBuyingBtn">

                                    <span class="station-btn-content">

                                        <i
                                            class="
                                    fa-solid
                                    fa-floppy-disk
                                "></i>

                                        အဝယ်ဒိုင်အချက်အလက်ပြင်ဆင်မည်

                                    </span>


                                    <span class="station-btn-loading">

                                        <i
                                            class="
                                    fa-solid
                                    fa-spinner
                                    fa-spin
                                "></i>

                                        ပြင်ဆင်နေသည်...

                                    </span>

                                </button>

                            </div>

                        </div>


                        {{-- =================================================
                    RIGHT MAP
                ================================================== --}}
                        <div class="col-lg-7">

                            <div class="station-map-area">


                                {{-- MAP HEADER --}}
                                <div class="station-map-header">

                                    <div>

                                        <div class="map-header-title">

                                            <i
                                                class="
                                        fa-solid
                                        fa-map-location-dot
                                    "></i>

                                            အဝယ်ဒိုင်တည်နေရာ

                                        </div>

                                        <div class="map-header-description">

                                            မြေပုံပေါ်တွင်
                                            အဝယ်ဒိုင်တည်ရှိရာနေရာကို
                                            Click လုပ်ပါ။

                                        </div>

                                    </div>


                                    <div class="map-click-badge">

                                        <i
                                            class="
                                    fa-solid
                                    fa-hand-pointer
                                "></i>

                                        Map ကို Click လုပ်ပါ

                                    </div>

                                </div>


                                {{-- MAP --}}
                                <div id="map" class="station-location-map"></div>


                                {{-- MAP INFORMATION --}}
                                <div class="station-map-footer">

                                    <div class="map-footer-icon">

                                        <i
                                            class="
                                    fa-solid
                                    fa-lightbulb
                                "></i>

                                    </div>


                                    <div>

                                        <strong>
                                            တည်နေရာအချက်အလက် Auto ဖြည့်ရန်
                                        </strong>

                                        <p>

                                            မြေပုံပေါ်တွင် Click တစ်ချက်နှိပ်ပါ။
                                            လိပ်စာ၊ မြို့နယ်၊ တိုင်းဒေသကြီး/ပြည်နယ်၊
                                            Latitude နှင့် Longitude တို့ကို
                                            အလိုအလျောက် ဖြည့်ပေးပါမည်။

                                        </p>

                                    </div>

                                </div>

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
        // ============================================================
        // DEFAULT LOCATION
        // ============================================================

        const defaultLatitude = 21.9588;
        const defaultLongitude = 96.0891;


        // ============================================================
        // SAVED BUYING STATION LOCATION
        // ============================================================

        const savedLatitude =
            @json(old('latitude', $buyingStation->latitude ?? ''));

        const savedLongitude =
            @json(old('longitude', $buyingStation->longitude ?? ''));


        // ============================================================
        // CHECK SAVED LOCATION
        // ============================================================

        const hasSavedLocation =
            savedLatitude !== null &&
            savedLatitude !== '' &&
            savedLongitude !== null &&
            savedLongitude !== '' &&
            !isNaN(parseFloat(savedLatitude)) &&
            !isNaN(parseFloat(savedLongitude));


        // ============================================================
        // INITIAL LOCATION
        // ============================================================

        const initialLatitude =
            hasSavedLocation ?
            parseFloat(savedLatitude) :
            defaultLatitude;


        const initialLongitude =
            hasSavedLocation ?
            parseFloat(savedLongitude) :
            defaultLongitude;


        // ============================================================
        // CREATE MAP
        // ============================================================

        const map =
            L.map(
                'map', {

                    zoomControl: true,

                    attributionControl: true,

                    dragging: true,

                    scrollWheelZoom: true,

                    doubleClickZoom: true,

                    touchZoom: true

                }
            );


        // ============================================================
        // OPEN STREET MAP
        // ============================================================

        L.tileLayer(
            'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {

                maxZoom: 19,

                attribution: '&copy; OpenStreetMap contributors'

            }
        ).addTo(map);


        // ============================================================
        // SET INITIAL VIEW
        // ============================================================

        map.setView(
            [
                initialLatitude,
                initialLongitude
            ],
            hasSavedLocation ?
            17 :
            13
        );


        // ============================================================
        // CUSTOM MARKER
        // ============================================================

        const stationLocationIcon =
            L.divIcon({

                className: 'custom-station-marker',

                html: `

                <div class="station-marker-wrapper">

                    <div class="station-marker">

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
                    62
                ],

                popupAnchor: [
                    0,
                    -60
                ]

            });


        // ============================================================
        // MARKER VARIABLE
        // ============================================================

        let stationMarker = null;


        // ============================================================
        // SET INPUT VALUE
        // ============================================================

        function setInputValue(
            id,
            value
        ) {

            const input =
                document.getElementById(id);


            if (input) {

                input.value =
                    value ?? '';

            }

        }


        // ============================================================
        // SET COORDINATES
        // ============================================================

        function setCoordinates(
            latitude,
            longitude
        ) {

            setInputValue(
                'latitude',
                Number(latitude).toFixed(7)
            );


            setInputValue(
                'longitude',
                Number(longitude).toFixed(7)
            );

        }


        // ============================================================
        // MAP STATUS
        // ============================================================

        function updateMapStatus(
            type
        ) {

            const status =
                document.getElementById(
                    'mapStatus'
                );


            if (!status) return;


            status.classList.remove(
                'active',
                'loading'
            );


            // --------------------------------------------------------
            // LOADING
            // --------------------------------------------------------

            if (type === 'loading') {

                status.classList.add(
                    'loading'
                );


                status.innerHTML = `

                <i class="
                    fa-solid
                    fa-spinner
                    fa-spin
                "></i>

                တည်နေရာအချက်အလက်
                ရှာဖွေနေသည်...

            `;

                return;

            }


            // --------------------------------------------------------
            // SUCCESS
            // --------------------------------------------------------

            if (type === 'success') {

                status.classList.add(
                    'active'
                );


                status.innerHTML = `

                <i class="
                    fa-solid
                    fa-circle-check
                "></i>

                တည်နေရာအချက်အလက်
                အလိုအလျောက်ဖြည့်ပြီးပါပြီ

            `;

                return;

            }


            // --------------------------------------------------------
            // DEFAULT
            // --------------------------------------------------------

            status.innerHTML = `

            <i class="
                fa-solid
                fa-circle-info
            "></i>

            မြေပုံပေါ်တွင် အဝယ်ဒိုင်တည်နေရာကို
            ရွေးချယ်ပါ။

        `;

        }


        // ============================================================
        // MYANMAR LOCATION CONVERTER
        // ============================================================

        function convertMyanmarLocation(
            value
        ) {

            if (!value) {

                return '';

            }


            let text =
                value.trim();


            const replacements = {

                // ====================================================
                // REGION
                // ====================================================

                'Mandalay Region': 'မန္တလေးတိုင်းဒေသကြီး',

                'Mandalay': 'မန္တလေး',

                'Yangon Region': 'ရန်ကုန်တိုင်းဒေသကြီး',

                'Yangon': 'ရန်ကုန်',

                'Sagaing Region': 'စစ်ကိုင်းတိုင်းဒေသကြီး',

                'Magway Region': 'မကွေးတိုင်းဒေသကြီး',

                'Bago Region': 'ပဲခူးတိုင်းဒေသကြီး',

                'Ayeyarwady Region': 'ဧရာဝတီတိုင်းဒေသကြီး',

                'Tanintharyi Region': 'တနင်္သာရီတိုင်းဒေသကြီး',

                'Kachin State': 'ကချင်ပြည်နယ်',

                'Kayah State': 'ကယားပြည်နယ်',

                'Kayin State': 'ကရင်ပြည်နယ်',

                'Chin State': 'ချင်းပြည်နယ်',

                'Mon State': 'မွန်ပြည်နယ်',

                'Rakhine State': 'ရခိုင်ပြည်နယ်',

                'Shan State': 'ရှမ်းပြည်နယ်',

                'Naypyidaw Union Territory': 'နေပြည်တော် ပြည်ထောင်စုနယ်မြေ',

                'Nay Pyi Taw': 'နေပြည်တော်',


                // ====================================================
                // MANDALAY TOWNSHIPS
                // ====================================================

                'Chanayethazan Township': 'ချမ်းအေးသာဇံမြို့နယ်',

                'Chanmyathazi Township': 'ချမ်းမြသာစည်မြို့နယ်',

                'Amarapura Township': 'အမရပူရမြို့နယ်',

                'Aungmyaythazan Township': 'အောင်မြေသာဇံမြို့နယ်',

                'Pyigyidagun Township': 'ပြည်ကြီးတံခွန်မြို့နယ်',

                'Mahaaungmyay Township': 'မဟာအောင်မြေမြို့နယ်',


                // ====================================================
                // COMMON
                // ====================================================

                'Township': 'မြို့နယ်',

                'District': 'ခရိုင်',

                'Village': 'ကျေးရွာ',

                'Ward': 'ရပ်ကွက်',

                'Street': 'လမ်း'

            };


            // ========================================================
            // REPLACE
            // ========================================================

            Object.keys(
                replacements
            ).forEach(
                function(key) {

                    text =
                        text.replaceAll(
                            key,
                            replacements[key]
                        );

                }
            );


            return text;

        }


        // ============================================================
        // CREATE EXISTING MARKER
        // ============================================================

        if (hasSavedLocation) {

            stationMarker =
                L.marker(
                    [
                        initialLatitude,
                        initialLongitude
                    ], {

                        icon: stationLocationIcon,

                        zIndexOffset: 1000

                    }
                )
                .addTo(map);


            setCoordinates(
                initialLatitude,
                initialLongitude
            );


            updateMapStatus(
                'success'
            );

        }


        // ============================================================
        // MAP CLICK
        // ============================================================

        map.on(
            'click',
            function(event) {


                const latitude =
                    event.latlng.lat;


                const longitude =
                    event.latlng.lng;


                // ====================================================
                // REMOVE OLD MARKER
                // ====================================================

                if (stationMarker) {

                    map.removeLayer(
                        stationMarker
                    );

                }


                // ====================================================
                // CREATE NEW MARKER
                // ====================================================

                stationMarker =
                    L.marker(
                        [
                            latitude,
                            longitude
                        ], {

                            icon: stationLocationIcon,

                            zIndexOffset: 1000

                        }
                    )
                    .addTo(map);


                // ====================================================
                // AUTO LAT / LONG
                // ====================================================

                setCoordinates(
                    latitude,
                    longitude
                );


                // ====================================================
                // SHOW LOADING
                // ====================================================

                updateMapStatus(
                    'loading'
                );


                // ====================================================
                // REVERSE GEOCODING
                // ====================================================

                getAddress(
                    latitude,
                    longitude
                );

            }
        );


        // ============================================================
        // REVERSE GEOCODING
        // ============================================================

        function getAddress(
            latitude,
            longitude
        ) {


            const url =
                `https://nominatim.openstreetmap.org/reverse` +
                `?format=json` +
                `&lat=${latitude}` +
                `&lon=${longitude}` +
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


                        console.log(
                            'Location Data:',
                            data
                        );


                        const address =
                            data.address || {};


                        // =================================================
                        // ADDRESS
                        // =================================================

                        let fullAddress =
                            data.display_name || '';


                        fullAddress =
                            convertMyanmarLocation(
                                fullAddress
                            );


                        setInputValue(
                            'address',
                            fullAddress
                        );


                        // =================================================
                        // TOWNSHIP
                        // =================================================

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


                        setInputValue(
                            'township',
                            township
                        );


                        // =================================================
                        // STATE / REGION
                        // =================================================

                        let stateRegion =

                            address.state ||

                            address.region ||

                            address.province ||

                            '';


                        stateRegion =
                            convertMyanmarLocation(
                                stateRegion
                            );


                        setInputValue(
                            'state_region',
                            stateRegion
                        );


                        // =================================================
                        // LATITUDE / LONGITUDE
                        // =================================================

                        setCoordinates(
                            latitude,
                            longitude
                        );


                        // =================================================
                        // POPUP
                        // =================================================

                        if (stationMarker) {

                            stationMarker
                                .bindPopup(`

                            <div style="
                                min-width:260px;
                                padding:8px;
                            ">

                                <div style="
                                    color:#4f46e5;
                                    font-size:15px;
                                    font-weight:800;
                                    margin-bottom:10px;
                                ">

                                    <i class="
                                        fa-solid
                                        fa-location-dot
                                    "></i>

                                    အဝယ်ဒိုင်တည်နေရာ

                                </div>


                                <hr>


                                <div style="
                                    color:#475569;
                                    font-size:12px;
                                    line-height:1.9;
                                ">

                                    <div>

                                        <strong>
                                            လိပ်စာ
                                        </strong>

                                        <br>

                                        ${fullAddress || '-'}

                                    </div>


                                    <div>

                                        <strong>
                                            မြို့နယ်
                                        </strong>

                                        <br>

                                        ${township || '-'}

                                    </div>


                                    <div>

                                        <strong>
                                            တိုင်းဒေသကြီး / ပြည်နယ်
                                        </strong>

                                        <br>

                                        ${stateRegion || '-'}

                                    </div>


                                    <div>

                                        <strong>
                                            Latitude
                                        </strong>

                                        <br>

                                        ${Number(latitude).toFixed(7)}

                                    </div>


                                    <div>

                                        <strong>
                                            Longitude
                                        </strong>

                                        <br>

                                        ${Number(longitude).toFixed(7)}

                                    </div>

                                </div>

                            </div>

                        `)
                                .openPopup();

                        }


                        // =================================================
                        // SUCCESS
                        // =================================================

                        updateMapStatus(
                            'success'
                        );

                    }
                )


                .catch(
                    error => {


                        console.error(
                            'Location Error:',
                            error
                        );


                        // =================================================
                        // Coordinates Still Available
                        // =================================================

                        setCoordinates(
                            latitude,
                            longitude
                        );


                        // =================================================
                        // Address fallback
                        // =================================================

                        setInputValue(
                            'address',
                            'တည်နေရာလိပ်စာ ရှာမတွေ့ပါ'
                        );


                        setInputValue(
                            'township',
                            ''
                        );


                        setInputValue(
                            'state_region',
                            ''
                        );


                        updateMapStatus(
                            'default'
                        );

                    }
                );

        }


        // ============================================================
        // SUBMIT LOADING
        // ============================================================

        document
            .getElementById(
                'buyingStationForm'
            )
            ?.addEventListener(
                'submit',
                function() {


                    const button =
                        document.getElementById(
                            'submitBuyingBtn'
                        );


                    if (button) {

                        button.classList.add(
                            'loading'
                        );


                        button.disabled =
                            true;

                    }

                }
            );


        // ============================================================
        // MAP SIZE FIX
        // ============================================================

        setTimeout(
            function() {

                map.invalidateSize();

            },
            500
        );


        window.addEventListener(
            'resize',
            function() {

                map.invalidateSize();

            }
        );
    </script>
@endsection
