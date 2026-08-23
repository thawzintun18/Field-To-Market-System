@extends('farmer.layout.main')

@section('content')
    <div class="container">
        <div class="d-md-flex justify-content-between my-5">
            <div class="">
                <div class="">
                    <h3 class=" fw-bold ">ကိုယ်ရေးအချက်အလက်ပြင်ဆင်ရန်</h3>
                </div>
                <div class=" d-flex justify-content-start gap-2 mt-3">
                    <a href="{{ route('farmerProfile#detail') }}">ကိုယ်ရေးအချက်အလက် အသေးစိတ်ကြည့်ရန်</a>
                    <i class="fa-solid fa-arrow-right mt-1 text-primary"></i>
                    <a href="{{ route('farmerProfile#edit') }}">ကိုယ်ရေးအချက်အလက်ပြင်ဆင်ရန်</a>
                </div>
            </div>
            <div class=" d-flex justify-content-end mt-1">
                <div class=""><a href="{{ route('farmerProfile#detail') }}"
                        class=" btn btn-success rounded-5 px-3">နောက်သို့</a></div>
            </div>
        </div>

        <div class="farmer-edit-page">

            <div class="container py-4 py-lg-5">

                {{-- =====================================================
            PAGE HEADER
        ====================================================== --}}
                <div class="edit-page-header mb-4">

                    <div class="header-badge">
                        <i class="fa-solid fa-user-pen"></i>
                        ကိုယ်ရေးအချက်အလက်
                    </div>

                    <h2>
                        ကိုယ်ရေးအချက်အလက်ပြင်ဆင်ရန်
                    </h2>

                    <p>
                        သင့်၏ ကိုယ်ရေးအချက်အလက်များကို ပြင်ဆင်ပြီး
                        တည်နေရာကို မြေပုံပေါ်တွင် ရွေးချယ်နိုင်ပါသည်။
                    </p>

                </div>


                {{-- =====================================================
            FORM
        ====================================================== --}}
                <form action="{{ route('farmerProfile#update') }}" method="POST" enctype="multipart/form-data">

                    @csrf


                    <div class="row g-4">


                        {{-- =================================================
                    LEFT SIDE - PERSONAL INFORMATION
                ================================================== --}}
                        <div class="col-lg-7">

                            <div class="edit-information-card">

                                {{-- CARD HEADER --}}
                                <div class="edit-card-header">

                                    <div class="edit-card-icon">
                                        <i class="fa-solid fa-id-card"></i>
                                    </div>

                                    <div>
                                        <h4>
                                            ကိုယ်ရေးအချက်အလက်
                                        </h4>

                                        <p>
                                            အကောင့်အချက်အလက်များကို
                                            ပြင်ဆင်နိုင်ပါသည်။
                                        </p>
                                    </div>

                                </div>


                                <div class="edit-form-body">

                                    <div class="row g-4">


                                        {{-- =================================
                                    NAME
                                ================================== --}}
                                        <div class="col-md-6">

                                            <div class="modern-input-group">

                                                <label for="name" class="modern-label">
                                                    <i class="fa-solid fa-user"></i>
                                                    အမည်
                                                </label>

                                                <div class="input-wrapper">

                                                    <i class="fa-solid fa-user input-icon"></i>

                                                    <input type="text" name="name" id="name" class="modern-input"
                                                        value="{{ old('name', Auth::user()->name) }}"
                                                        placeholder="အမည်ထည့်ပါ" required>

                                                </div>

                                                @error('name')
                                                    <small class="text-danger">
                                                        {{ $message }}
                                                    </small>
                                                @enderror

                                            </div>

                                        </div>


                                        {{-- =================================
                                    EMAIL
                                ================================== --}}
                                        <div class="col-md-6">

                                            <div class="modern-input-group">

                                                <label for="email" class="modern-label">
                                                    <i class="fa-solid fa-envelope"></i>
                                                    အီးမေးလ်
                                                </label>

                                                <div class="input-wrapper">

                                                    <i class="fa-solid fa-envelope input-icon"></i>

                                                    <input type="email" name="email" id="email" class="modern-input"
                                                        value="{{ old('email', Auth::user()->email) }}"
                                                        placeholder="အီးမေးလ်ထည့်ပါ" required>

                                                </div>

                                                @error('email')
                                                    <small class="text-danger">
                                                        {{ $message }}
                                                    </small>
                                                @enderror

                                            </div>

                                        </div>


                                        {{-- =================================
                                    PHONE
                                ================================== --}}
                                        <div class="col-md-6">

                                            <div class="modern-input-group">

                                                <label for="phone" class="modern-label">
                                                    <i class="fa-solid fa-phone"></i>
                                                    ဖုန်းနံပါတ်
                                                </label>

                                                <div class="input-wrapper">

                                                    <i class="fa-solid fa-phone input-icon"></i>

                                                    <input type="text" name="phone" id="phone" class="modern-input"
                                                        value="{{ old('phone', Auth::user()->phone) }}"
                                                        placeholder="ဖုန်းနံပါတ်ထည့်ပါ" required>

                                                </div>

                                                @error('phone')
                                                    <small class="text-danger">
                                                        {{ $message }}
                                                    </small>
                                                @enderror

                                            </div>

                                        </div>


                                        {{-- =================================
                                    PROFILE IMAGE
                                ================================== --}}
                                        <div class="col-md-6">

                                            <div class="modern-input-group">

                                                <label for="profile_image" class="modern-label">
                                                    <i class="fa-solid fa-image"></i>
                                                    ကိုယ်ရေးပုံ
                                                </label>


                                                <div class="profile-upload-box">

                                                    <div class="profile-preview" id="profilePlaceholder">

                                                        @if (!empty(Auth::user()->profile))
                                                            <img src="{{ asset('FarmerProfileImg/' . Auth::user()->profile) }}"
                                                                id="profilePreview" alt="Profile">
                                                        @else
                                                            <i class="fa-solid fa-user"></i>
                                                        @endif

                                                    </div>


                                                    <div class="profile-upload-content">

                                                        <strong>
                                                            ကိုယ်ရေးပုံရွေးချယ်ရန်
                                                        </strong>

                                                        <small>
                                                            JPG, JPEG, PNG · 2MB အောက်
                                                        </small>

                                                        <label for="profile_image" class="choose-image-btn">
                                                            <i class="fa-solid fa-upload"></i>
                                                            ပုံရွေးရန်
                                                        </label>

                                                        <input type="file" name="profile" id="profile_image"
                                                            accept=".jpg,.jpeg,.png" hidden>

                                                    </div>

                                                </div>


                                                @error('profile')
                                                    <small class="text-danger">
                                                        {{ $message }}
                                                    </small>
                                                @enderror

                                            </div>

                                        </div>


                                        {{-- =================================
                                    ADDRESS
                                    AUTO FILL
                                ================================== --}}
                                        <div class="col-12">

                                            <div class="modern-input-group">

                                                <div class="label-with-auto">

                                                    <label for="address" class="modern-label">
                                                        <i class="fa-solid fa-location-dot"></i>
                                                        လိပ်စာ
                                                    </label>

                                                    <span class="auto-badge">
                                                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                                                        မြေပုံမှ Auto ဖြည့်မည်
                                                    </span>

                                                </div>


                                                <div class="input-wrapper textarea-wrapper">

                                                    <i class="fa-solid fa-location-dot input-icon textarea-icon"></i>

                                                    <textarea name="address" id="address" class="modern-input modern-textarea" rows="3"
                                                        placeholder="မြေပုံပေါ်တွင် တည်နေရာရွေးချယ်ပါ..." required readonly>{{ old('address', Auth::user()->address) }}</textarea>

                                                </div>

                                                @error('address')
                                                    <small class="text-danger">
                                                        {{ $message }}
                                                    </small>
                                                @enderror

                                            </div>

                                        </div>


                                        {{-- =================================
                                    TOWNSHIP
                                    AUTO FILL
                                ================================== --}}
                                        <div class="col-md-6">

                                            <div class="modern-input-group">

                                                <div class="label-with-auto">

                                                    <label for="township" class="modern-label">
                                                        <i class="fa-solid fa-city"></i>
                                                        မြို့နယ်
                                                    </label>

                                                    <span class="auto-badge">
                                                        Auto
                                                    </span>

                                                </div>


                                                <div class="input-wrapper">

                                                    <i class="fa-solid fa-city input-icon"></i>

                                                    <input type="text" name="township" id="township"
                                                        class="modern-input auto-input"
                                                        value="{{ old('township', Auth::user()->township) }}"
                                                        placeholder="မြေပုံမှ အလိုအလျောက်ဖြည့်မည်" readonly>

                                                </div>

                                                @error('township')
                                                    <small class="text-danger">
                                                        {{ $message }}
                                                    </small>
                                                @enderror

                                            </div>

                                        </div>


                                        {{-- =================================
                                    STATE / REGION
                                    AUTO FILL
                                ================================== --}}
                                        <div class="col-md-6">

                                            <div class="modern-input-group">

                                                <div class="label-with-auto">

                                                    <label for="state_region" class="modern-label">
                                                        <i class="fa-solid fa-map"></i>
                                                        တိုင်းဒေသကြီး / ပြည်နယ်
                                                    </label>

                                                    <span class="auto-badge">
                                                        Auto
                                                    </span>

                                                </div>


                                                <div class="input-wrapper">

                                                    <i class="fa-solid fa-map input-icon"></i>

                                                    <input type="text" name="state_region" id="state_region"
                                                        class="modern-input auto-input"
                                                        value="{{ old('state_region', Auth::user()->state_region) }}"
                                                        placeholder="မြေပုံမှ အလိုအလျောက်ဖြည့်မည်" readonly>

                                                </div>

                                                @error('state_region')
                                                    <small class="text-danger">
                                                        {{ $message }}
                                                    </small>
                                                @enderror

                                            </div>

                                        </div>


                                        {{-- =================================
                                    LATITUDE
                                    READ ONLY
                                ================================== --}}
                                        <div class="col-md-6">

                                            <div class="modern-input-group">

                                                <div class="label-with-auto">

                                                    <label for="latitude" class="modern-label">
                                                        <i class="fa-solid fa-arrows-up-down"></i>
                                                        Latitude
                                                    </label>

                                                    <span class="readonly-badge">
                                                        <i class="fa-solid fa-lock"></i>
                                                        Read Only
                                                    </span>

                                                </div>


                                                <div class="input-wrapper readonly-wrapper">

                                                    <i class="fa-solid fa-location-crosshairs input-icon"></i>

                                                    <input type="text" name="latitude" id="latitude"
                                                        class="modern-input auto-input"
                                                        value="{{ old('latitude', Auth::user()->latitude) }}"
                                                        placeholder="မြေပုံပေါ်တွင် ရွေးချယ်ပါ" readonly>

                                                </div>

                                            </div>

                                        </div>


                                        {{-- =================================
                                    LONGITUDE
                                    READ ONLY
                                ================================== --}}
                                        <div class="col-md-6">

                                            <div class="modern-input-group">

                                                <div class="label-with-auto">

                                                    <label for="longitude" class="modern-label">
                                                        <i class="fa-solid fa-arrows-left-right"></i>
                                                        Longitude
                                                    </label>

                                                    <span class="readonly-badge">
                                                        <i class="fa-solid fa-lock"></i>
                                                        Read Only
                                                    </span>

                                                </div>


                                                <div class="input-wrapper readonly-wrapper">

                                                    <i class="fa-solid fa-location-crosshairs input-icon"></i>

                                                    <input type="text" name="longitude" id="longitude"
                                                        class="modern-input auto-input"
                                                        value="{{ old('longitude', Auth::user()->longitude) }}"
                                                        placeholder="မြေပုံပေါ်တွင် ရွေးချယ်ပါ" readonly>

                                                </div>

                                            </div>

                                        </div>


                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- =================================================
                    RIGHT SIDE - MAP
                ================================================== --}}
                        <div class="col-lg-5">

                            <div class="map-edit-card">

                                {{-- MAP HEADER --}}
                                <div class="map-edit-header">

                                    <div class="map-header-icon">

                                        <i class="fa-solid fa-map-location-dot"></i>

                                    </div>

                                    <div>

                                        <h4>
                                            တည်နေရာရွေးချယ်ရန်
                                        </h4>

                                        <p>
                                            မြေပုံပေါ်တွင် တည်နေရာကို
                                            နှိပ်ရွေးချယ်ပါ
                                        </p>

                                    </div>

                                </div>


                                {{-- MAP STATUS --}}
                                <div id="mapStatus" class="map-status">

                                    <i class="fa-solid fa-circle-info"></i>

                                    တည်နေရာ မရွေးချယ်ရသေးပါ

                                </div>


                                {{-- MAP --}}
                                <div id="map" class="farmer-profile-map"></div>


                                {{-- MAP INSTRUCTION --}}
                                <div class="map-instruction">

                                    <div class="instruction-icon">

                                        <i class="fa-solid fa-hand-pointer"></i>

                                    </div>

                                    <div>

                                        <strong>
                                            အသုံးပြုပုံ
                                        </strong>

                                        <p>
                                            မြေပုံပေါ်ရှိ မိမိ၏
                                            လယ်ယာတည်နေရာကို နှိပ်ပါ။
                                            လိပ်စာ၊ မြို့နယ်၊ တိုင်းဒေသကြီး/ပြည်နယ်၊
                                            Latitude နှင့် Longitude တို့ကို
                                            အလိုအလျောက် ဖြည့်ပေးပါမည်။
                                        </p>

                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- =================================================
                    SUBMIT SECTION
                ================================================== --}}
                        <div class="col-12">

                            <div class="submit-card">

                                <div class="submit-info">

                                    <div class="submit-check-icon">

                                        <i class="fa-solid fa-shield-halved"></i>

                                    </div>

                                    <div>

                                        <strong>
                                            အချက်အလက်များကို သိမ်းဆည်းရန်
                                        </strong>

                                        <span>
                                            ပြင်ဆင်ပြီးပါက အောက်ပါခလုတ်ကို နှိပ်ပါ။
                                        </span>

                                    </div>

                                </div>


                                <button type="submit" class="save-profile-btn">

                                    <span>
                                        <i class="fa-solid fa-floppy-disk"></i>
                                        ကိုယ်ရေးအချက်အလက်သိမ်းဆည်းရန်
                                    </span>

                                    <i class="fa-solid fa-arrow-right save-arrow"></i>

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
        // ============================================================
        // DEFAULT LOCATION - MANDALAY
        // ============================================================

        const defaultLatitude = 21.9588;
        const defaultLongitude = 96.0891;


        // ============================================================
        // SAVED LOCATION FROM DATABASE
        // ============================================================

        const savedLatitude =
            @json(old('latitude', Auth::user()->latitude ?? ''));

        const savedLongitude =
            @json(old('longitude', Auth::user()->longitude ?? ''));


        // ============================================================
        // CHECK SAVED LOCATION
        // ============================================================

        const hasSavedLocation =
            savedLatitude !== null &&
            savedLongitude !== null &&
            savedLatitude !== '' &&
            savedLongitude !== '' &&
            !isNaN(parseFloat(savedLatitude)) &&
            !isNaN(parseFloat(savedLongitude));


        // ============================================================
        // FINAL LOCATION
        // ============================================================

        const latitude = hasSavedLocation ?
            parseFloat(savedLatitude) :
            defaultLatitude;

        const longitude = hasSavedLocation ?
            parseFloat(savedLongitude) :
            defaultLongitude;


        // ============================================================
        // CREATE MAP
        // ============================================================

        const map = L.map('map').setView(
            [
                latitude,
                longitude
            ],
            hasSavedLocation ? 17 : 13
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
        // MARKER
        // ============================================================

        let marker = null;


        // ============================================================
        // CUSTOM LOCATION ICON
        // ============================================================

        const blueLocationIcon = L.divIcon({

            className: 'custom-blue-marker',

            html: `

            <div class="blue-marker-pulse">

                <div class="blue-marker">

                    <i class="fa-solid fa-location-dot"></i>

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
        // INPUT VALUE HELPER
        // ============================================================

        function setInputValue(
            name,
            value
        ) {

            const input =
                document.querySelector(
                    `[name="${name}"]`
                );

            if (input) {

                input.value =
                    value || '';

            }

        }


        // ============================================================
        // SET COORDINATES
        // ============================================================

        function setCoordinates(
            lat,
            lng
        ) {

            setInputValue(
                'latitude',
                Number(lat).toFixed(7)
            );


            setInputValue(
                'longitude',
                Number(lng).toFixed(7)
            );

        }


        // ============================================================
        // SAVED LOCATION
        // ============================================================

        if (hasSavedLocation) {

            marker =
                L.marker(
                    [
                        latitude,
                        longitude
                    ], {
                        icon: blueLocationIcon,

                        zIndexOffset: 1000
                    }
                ).addTo(map);


            marker.bindPopup(`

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
                        fa-location-dot
                    "></i>

                    လက်ရှိတည်နေရာ

                </div>


                <hr>


                <div style="
                    text-align:left;
                    font-size:13px;
                    line-height:1.8;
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


            setCoordinates(
                latitude,
                longitude
            );


            updateMapStatus(true);

        } else {

            updateMapStatus(false);

        }


        // ============================================================
        // MAP CLICK
        // ============================================================

        map.on(
            'click',
            function(e) {

                const lat =
                    e.latlng.lat;

                const lng =
                    e.latlng.lng;


                // ----------------------------------------------------
                // REMOVE OLD MARKER
                // ----------------------------------------------------

                if (marker) {

                    map.removeLayer(
                        marker
                    );

                }


                // ----------------------------------------------------
                // CREATE NEW MARKER
                // ----------------------------------------------------

                marker =
                    L.marker(
                        [
                            lat,
                            lng
                        ], {
                            icon: blueLocationIcon,

                            zIndexOffset: 1000
                        }
                    ).addTo(map);


                // ----------------------------------------------------
                // AUTO LATITUDE / LONGITUDE
                // ----------------------------------------------------

                setCoordinates(
                    lat,
                    lng
                );


                // ----------------------------------------------------
                // LOADING
                // ----------------------------------------------------

                updateMapStatus(
                    'loading'
                );


                // ----------------------------------------------------
                // REVERSE GEOCODING
                // ----------------------------------------------------

                getAddress(
                    lat,
                    lng
                );

            }
        );


        // ============================================================
        // MAP STATUS
        // ============================================================

        function updateMapStatus(
            status
        ) {

            const statusElement =
                document.getElementById(
                    'mapStatus'
                );


            if (!statusElement) {

                return;

            }


            // --------------------------------------------------------
            // LOADING
            // --------------------------------------------------------

            if (
                status === 'loading'
            ) {

                statusElement.classList.remove(
                    'active'
                );


                statusElement.innerHTML = `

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

            if (
                status === true
            ) {

                statusElement.classList.add(
                    'active'
                );


                statusElement.innerHTML = `

                <i class="
                    fa-solid
                    fa-circle-check
                "></i>

                တည်နေရာ ရွေးချယ်ပြီးပါပြီ

            `;

                return;

            }


            // --------------------------------------------------------
            // DEFAULT
            // --------------------------------------------------------

            statusElement.classList.remove(
                'active'
            );


            statusElement.innerHTML = `

            <i class="
                fa-solid
                fa-circle-info
            "></i>

            တည်နေရာ မရွေးချယ်ရသေးပါ

        `;

        }


        // ============================================================
        // MYANMAR LOCATION NAME CONVERTER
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

                // ----------------------------------------------------
                // STATES / REGIONS
                // ----------------------------------------------------

                'Mandalay Region': 'မန္တလေးတိုင်းဒေသကြီး',

                'Mandalay': 'မန္တလေး',

                'Yangon Region': 'ရန်ကုန်တိုင်းဒေသကြီး',

                'Yangon': 'ရန်ကုန်',

                'Naypyidaw Union Territory': 'နေပြည်တော် ပြည်ထောင်စုနယ်မြေ',

                'Nay Pyi Taw': 'နေပြည်တော်',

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


                // ----------------------------------------------------
                // MANDALAY TOWNSHIPS
                // ----------------------------------------------------

                'Chanayethazan Township': 'ချမ်းအေးသာဇံမြို့နယ်',

                'Chanmyathazi Township': 'ချမ်းမြသာစည်မြို့နယ်',

                'Amarapura Township': 'အမရပူရမြို့နယ်',

                'Aungmyaythazan Township': 'အောင်မြေသာဇံမြို့နယ်',

                'Pyigyidagun Township': 'ပြည်ကြီးတံခွန်မြို့နယ်',

                'Mahaaungmyay Township': 'မဟာအောင်မြေမြို့နယ်',


                // ----------------------------------------------------
                // COMMON WORDS
                // ----------------------------------------------------

                'Township': 'မြို့နယ်',

                'District': 'ခရိုင်',

                'Village': 'ကျေးရွာ',

                'Ward': 'ရပ်ကွက်',

                'Street': 'လမ်း'

            };


            if (
                replacements[text]
            ) {

                return replacements[text];

            }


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
                                'Nominatim request failed'
                            );

                        }

                        return response.json();

                    }
                )

                .then(
                    data => {

                        console.log(
                            'Nominatim Response:',
                            data
                        );


                        const address =
                            data.address || {};


                        // =================================================
                        // FULL ADDRESS
                        // =================================================

                        let displayAddress =
                            data.display_name || '';


                        displayAddress =
                            convertMyanmarLocation(
                                displayAddress
                            );


                        setInputValue(
                            'address',
                            displayAddress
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
                            lat,
                            lng
                        );


                        // =================================================
                        // POPUP
                        // =================================================

                        if (marker) {

                            marker
                                .bindPopup(`

                            <div style="
                                min-width:260px;
                                padding:8px;
                            ">

                                <div style="
                                    color:#2563eb;
                                    font-weight:800;
                                    font-size:15px;
                                    margin-bottom:10px;
                                ">

                                    <i class="
                                        fa-solid
                                        fa-location-dot
                                    "></i>

                                    ရွေးချယ်ထားသော
                                    တည်နေရာ

                                </div>


                                <hr>


                                <div style="
                                    font-size:12px;
                                    line-height:1.8;
                                    color:#475569;
                                ">

                                    <div>

                                        <strong>
                                            လိပ်စာ
                                        </strong>

                                        <br>

                                        ${displayAddress || '-'}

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
                                            တိုင်း / ပြည်နယ်
                                        </strong>

                                        <br>

                                        ${stateRegion || '-'}

                                    </div>


                                    <div>

                                        <strong>
                                            Latitude
                                        </strong>

                                        <br>

                                        ${Number(lat).toFixed(7)}

                                    </div>


                                    <div>

                                        <strong>
                                            Longitude
                                        </strong>

                                        <br>

                                        ${Number(lng).toFixed(7)}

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
                            true
                        );

                    }
                )

                .catch(
                    error => {

                        console.error(
                            'Location error:',
                            error
                        );


                        updateMapStatus(
                            false
                        );


                        // ------------------------------------------------
                        // Coordinates မပျောက်စေရန်
                        // ------------------------------------------------

                        setCoordinates(
                            lat,
                            lng
                        );

                    }
                );

        }


        // ============================================================
        // PROFILE IMAGE PREVIEW
        // ============================================================

        document
            .getElementById('profile_image')
            ?.addEventListener(
                'change',
                function(e) {

                    const file =
                        e.target.files[0];


                    if (!file) {

                        return;

                    }


                    // =================================================
                    // FILE TYPE
                    // =================================================

                    const allowedTypes = [

                        'image/jpeg',

                        'image/jpg',

                        'image/png'

                    ];


                    if (
                        !allowedTypes.includes(
                            file.type
                        )
                    ) {

                        alert(
                            'JPG, JPEG, PNG ပုံဖိုင်များသာ ရွေးချယ်ပါ။'
                        );


                        e.target.value = '';

                        return;

                    }


                    // =================================================
                    // FILE SIZE - 2MB
                    // =================================================

                    if (
                        file.size >
                        2 * 1024 * 1024
                    ) {

                        alert(
                            'Profile ပုံသည် 2MB ထက် မကျော်ရပါ။'
                        );


                        e.target.value = '';

                        return;

                    }


                    // =================================================
                    // PREVIEW
                    // =================================================

                    const reader =
                        new FileReader();


                    reader.onload =
                        function(event) {

                            const preview =
                                document.getElementById(
                                    'profilePreview'
                                );


                            const placeholder =
                                document.getElementById(
                                    'profilePlaceholder'
                                );


                            if (preview) {

                                preview.src =
                                    event.target.result;

                            } else if (placeholder) {

                                placeholder.innerHTML = `

                                <img
                                    src="${event.target.result}"
                                    id="profilePreview"
                                    alt="Profile Preview"
                                >

                            `;

                            }

                        };


                    reader.readAsDataURL(
                        file
                    );

                }
            );


        // ============================================================
        // MAP RESIZE FIX
        // ============================================================

        setTimeout(
            () => {

                map.invalidateSize();

            },
            500
        );
    </script>
@endsection
