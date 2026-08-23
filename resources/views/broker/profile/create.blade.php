@extends('broker.layout.main')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
            <h3 class="mb-0">
                ကိုယ်ရေးအချက်အလက်ပြင်ဆင်ရန်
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
                            href="{{ route('brokerProfile#detail') }}">
                            <span class="text-body fs-14 hover">
                                ကိုယ်ရေးအချက်အလက် အသေးစိတ်ကြည့်ရန်
                            </span>
                        </a>
                    </li>
                    <li aria-current="page" class="breadcrumb-item active">
                        <span class="text-secondary">
                            ကိုယ်ရေးအချက်အလက်ပြင်ဆင်ရန်
                        </span>
                    </li>
                </ol>
            </nav>
        </div>

        {{-- =========================================================
    PROFILE CREATE PAGE
========================================================= --}}

        <div class="profile-create-page">

            <div class="container py-5">

                {{-- =====================================================
            PAGE HEADER
        ====================================================== --}}
                <div class="profile-page-header mb-4">

                    <div>
                        <span class="profile-header-badge">
                            <i class="fa-solid fa-id-card"></i>
                            ကိုယ်ရေးအချက်အလက်
                        </span>

                        <h2 class="profile-page-title">
                            Profile ဖန်တီးခြင်း
                        </h2>

                        <p class="profile-page-subtitle">
                            သင့်ကိုယ်ရေးအချက်အလက်များကို ဖြည့်သွင်းပြီး
                            တည်နေရာကို မြေပုံမှ ရွေးချယ်ပေးပါ။
                        </p>
                    </div>

                    <div class="profile-header-icon">
                        <i class="fa-solid fa-user-pen"></i>
                    </div>

                </div>


                {{-- =====================================================
            LOCATION INFORMATION NOTICE
        ====================================================== --}}
                <div class="location-notice mb-4">

                    <div class="notice-icon">
                        <i class="fa-solid fa-location-crosshairs"></i>
                    </div>

                    <div class="notice-content">

                        <h6>
                            တည်နေရာ အချက်အလက်
                        </h6>

                        <p>
                            မြေပုံပေါ်ရှိ သင့်တည်နေရာကို
                            <strong>နှိပ်ရွေးချယ်ပါ</strong>။
                            လိပ်စာ၊ မြို့နယ်၊ တိုင်းဒေသကြီး / ပြည်နယ်၊
                            Latitude နှင့် Longitude တို့ကို
                            အလိုအလျောက် ဖြည့်ပေးပါမည်။
                        </p>

                    </div>

                </div>


                <form action="{{ route('brokerProfile#update') }}" method="POST" enctype="multipart/form-data">

                    @csrf


                    <div class="row g-4">


                        {{-- =================================================
                    LEFT SIDE
                ================================================== --}}
                        <div class="col-lg-7">

                            <div class="profile-form-panel">

                                <div class="form-panel-header">

                                    <div class="form-panel-icon">
                                        <i class="fa-solid fa-user"></i>
                                    </div>

                                    <div>
                                        <h5>ကိုယ်ရေးအချက်အလက်</h5>
                                        <span>
                                            အခြေခံအချက်အလက်များ ဖြည့်သွင်းပါ
                                        </span>
                                    </div>

                                </div>


                                <div class="row">


                                    {{-- ================================
                                NAME
                            ================================= --}}
                                    <div class="col-md-6 mb-4">

                                        <label class="profile-input-label">
                                            <i class="fa-solid fa-user"></i>
                                            အမည်
                                            <span>*</span>
                                        </label>

                                        <div class="profile-input-wrapper">

                                            <i class="fa-solid fa-user input-icon"></i>

                                            <input type="text" name="name"
                                                value="{{ old('name', Auth::user()->name ?? '') }}"
                                                class="form-control profile-input @error('name') is-invalid @enderror"
                                                placeholder="အမည် ထည့်သွင်းပါ" autocomplete="name">

                                        </div>

                                        @error('name')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>


                                    {{-- ================================
                                EMAIL
                            ================================= --}}
                                    <div class="col-md-6 mb-4">

                                        <label class="profile-input-label">
                                            <i class="fa-solid fa-envelope"></i>
                                            Email
                                            <span>*</span>
                                        </label>

                                        <div class="profile-input-wrapper">

                                            <i class="fa-solid fa-envelope input-icon"></i>

                                            <input type="email" name="email"
                                                value="{{ old('email', Auth::user()->email ?? '') }}"
                                                class="form-control profile-input @error('email') is-invalid @enderror"
                                                placeholder="Email ထည့်သွင်းပါ" autocomplete="email">

                                        </div>

                                        @error('email')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>


                                    {{-- ================================
                                PHONE
                            ================================= --}}
                                    <div class="col-md-6 mb-4">

                                        <label class="profile-input-label">
                                            <i class="fa-solid fa-phone"></i>
                                            ဖုန်းနံပါတ်
                                            <span>*</span>
                                        </label>

                                        <div class="profile-input-wrapper">

                                            <i class="fa-solid fa-phone input-icon"></i>

                                            <input type="text" name="phone"
                                                value="{{ old('phone', Auth::user()->phone ?? '') }}"
                                                class="form-control profile-input @error('phone') is-invalid @enderror"
                                                placeholder="ဖုန်းနံပါတ် ထည့်သွင်းပါ" autocomplete="tel">

                                        </div>

                                        @error('phone')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>


                                    {{-- ================================
                                TOWNSHIP
                            ================================= --}}
                                    <div class="col-md-6 mb-4">

                                        <label class="profile-input-label">
                                            <i class="fa-solid fa-city"></i>
                                            မြို့နယ်
                                        </label>

                                        <div class="profile-input-wrapper readonly-wrapper">

                                            <i class="fa-solid fa-city input-icon"></i>

                                            <input type="text" id="township" name="township"
                                                value="{{ old('township', Auth::user()->township ?? '') }}"
                                                class="form-control profile-input readonly-input @error('township') is-invalid @enderror"
                                                placeholder="မြေပုံမှ အလိုအလျောက် ဖြည့်ပေးပါမည်" readonly>

                                            <span class="auto-badge">
                                                <i class="fa-solid fa-wand-magic-sparkles"></i>
                                                Auto
                                            </span>

                                        </div>

                                        @error('township')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>


                                    {{-- ================================
                                ADDRESS
                            ================================= --}}
                                    <div class="col-12 mb-4">

                                        <label class="profile-input-label">
                                            <i class="fa-solid fa-location-dot"></i>
                                            လိပ်စာ
                                        </label>

                                        <div class="profile-textarea-wrapper readonly-wrapper">

                                            <i class="fa-solid fa-map-location-dot textarea-icon"></i>

                                            <textarea name="address" id="address" rows="3"
                                                class="form-control profile-textarea readonly-input @error('address') is-invalid @enderror"
                                                placeholder="မြေပုံမှ အလိုအလျောက် ဖြည့်ပေးပါမည်" readonly>{{ old('address', Auth::user()->address ?? '') }}</textarea>

                                            <span class="auto-badge">
                                                <i class="fa-solid fa-wand-magic-sparkles"></i>
                                                Auto
                                            </span>

                                        </div>

                                        @error('address')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>


                                    {{-- ================================
                                STATE / REGION
                            ================================= --}}
                                    <div class="col-md-6 mb-4">

                                        <label class="profile-input-label">
                                            <i class="fa-solid fa-map"></i>
                                            တိုင်းဒေသကြီး / ပြည်နယ်
                                        </label>

                                        <div class="profile-input-wrapper readonly-wrapper">

                                            <i class="fa-solid fa-map input-icon"></i>

                                            <input type="text" id="state_region" name="state_region"
                                                value="{{ old('state_region', Auth::user()->state_region ?? '') }}"
                                                class="form-control profile-input readonly-input @error('state_region') is-invalid @enderror"
                                                placeholder="မြေပုံမှ အလိုအလျောက် ဖြည့်ပေးပါမည်" readonly>

                                            <span class="auto-badge">
                                                <i class="fa-solid fa-wand-magic-sparkles"></i>
                                                Auto
                                            </span>

                                        </div>

                                        @error('state_region')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>


                                    {{-- ================================
                                LATITUDE
                            ================================= --}}
                                    <div class="col-md-3 mb-4">

                                        <label class="profile-input-label">
                                            <i class="fa-solid fa-location-arrow"></i>
                                            Latitude
                                        </label>

                                        <div class="profile-input-wrapper readonly-wrapper">

                                            <i class="fa-solid fa-arrows-up-down input-icon"></i>

                                            <input type="text" id="latitude" name="latitude"
                                                value="{{ old('latitude', Auth::user()->latitude ?? '') }}"
                                                class="form-control profile-input coordinate-input" placeholder="Latitude"
                                                readonly>

                                        </div>

                                    </div>


                                    {{-- ================================
                                LONGITUDE
                            ================================= --}}
                                    <div class="col-md-3 mb-4">

                                        <label class="profile-input-label">
                                            <i class="fa-solid fa-location-arrow"></i>
                                            Longitude
                                        </label>

                                        <div class="profile-input-wrapper readonly-wrapper">

                                            <i class="fa-solid fa-arrows-left-right input-icon"></i>

                                            <input type="text" id="longitude" name="longitude"
                                                value="{{ old('longitude', Auth::user()->longitude ?? '') }}"
                                                class="form-control profile-input coordinate-input"
                                                placeholder="Longitude" readonly>

                                        </div>

                                    </div>


                                    {{-- =================================================
                                PROFILE IMAGE
                            ================================================== --}}
                                    <div class="col-12 mb-4">

                                        <label class="profile-input-label">
                                            <i class="fa-solid fa-image"></i>
                                            Profile ပုံ
                                        </label>

                                        <div class="profile-upload-area">

                                            {{-- =====================================================
        PROFILE PREVIEW
    ====================================================== --}}
                                            <div class="profile-preview-container">

                                                @if (Auth::user()->profile)
                                                    {{-- ရှိပြီးသား Profile Image --}}
                                                    <img id="profilePreview"
                                                        src="{{ asset('FarmerProfileImg/' . Auth::user()->profile) }}"
                                                        alt="Profile Preview" class="profile-preview"
                                                        style="display: block;">

                                                    {{-- ပုံရှိပြီးသားဆို Placeholder မပြ --}}
                                                    <div id="profilePlaceholder" class="profile-placeholder"
                                                        style="display: none;">

                                                        <i class="fa-solid fa-user"></i>

                                                        <span>
                                                            Profile ပုံ
                                                        </span>

                                                    </div>
                                                @else
                                                    {{-- Profile Image မရှိသေးရင် --}}
                                                    <img id="profilePreview" src="" alt="Profile Preview"
                                                        class="profile-preview" style="display: none;">

                                                    <div id="profilePlaceholder" class="profile-placeholder"
                                                        style="display: flex;">

                                                        <i class="fa-solid fa-user"></i>

                                                        <span>
                                                            Profile ပုံ
                                                        </span>

                                                    </div>
                                                @endif

                                            </div>


                                            {{-- =====================================================
        UPLOAD CONTENT
    ====================================================== --}}
                                            <div class="profile-upload-content">

                                                <h6>
                                                    Profile ပုံ ရွေးချယ်ပါ
                                                </h6>

                                                <p>
                                                    JPG, JPEG, PNG ဖိုင်များသာ
                                                    အသုံးပြုပါ။
                                                </p>

                                                <label for="profile_image" class="choose-image-btn">

                                                    <i class="fa-solid fa-cloud-arrow-up"></i>

                                                    @if (Auth::user()->profile)
                                                        ပုံပြောင်းရန်
                                                    @else
                                                        ပုံရွေးချယ်ရန်
                                                    @endif

                                                </label>

                                                <input type="file" id="profile_image" name="profile"
                                                    accept="image/png,image/jpeg,image/jpg" hidden>

                                            </div>

                                        </div>

                                        @error('profile')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>


                                    {{-- =================================================
                                SUBMIT
                            ================================================== --}}
                                    <div class="col-12">

                                        <div class="form-submit-area">

                                            <button type="submit" class="create-profile-btn">

                                                <span class="button-icon">
                                                    <i class="fa-solid fa-user-plus"></i>
                                                </span>

                                                <span>
                                                    Profile ဖန်တီးရန်
                                                </span>

                                                <i class="fa-solid fa-arrow-right button-arrow"></i>

                                            </button>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- =================================================
                    RIGHT SIDE - MAP
                ================================================== --}}
                        <div class="col-lg-5">

                            <div class="map-panel">

                                <div class="map-panel-header">

                                    <div class="map-title-icon">
                                        <i class="fa-solid fa-map-location-dot"></i>
                                    </div>

                                    <div>

                                        <h5>
                                            တည်နေရာ ရွေးချယ်ရန်
                                        </h5>

                                        <span>
                                            မြေပုံပေါ်တွင် သင့်တည်နေရာကို နှိပ်ပါ
                                        </span>

                                    </div>

                                </div>


                                {{-- MAP --}}
                                <div class="map-container">

                                    <div id="map"></div>

                                    <div class="map-floating-help">

                                        <i class="fa-solid fa-hand-pointer"></i>

                                        <span>
                                            မြေပုံကိုနှိပ်ပြီး
                                            တည်နေရာရွေးပါ
                                        </span>

                                    </div>

                                </div>


                                {{-- MAP STATUS --}}
                                <div id="mapStatus" class="map-status">

                                    <i class="fa-solid fa-circle-info"></i>

                                    တည်နေရာ မရွေးချယ်ရသေးပါ

                                </div>


                                {{-- AUTO FILL INFORMATION --}}
                                <div class="auto-fill-card">

                                    <div class="auto-fill-title">

                                        <i class="fa-solid fa-wand-magic-sparkles"></i>

                                        အလိုအလျောက် ဖြည့်ပေးမည့်အချက်များ

                                    </div>


                                    <div class="auto-fill-list">

                                        <div class="auto-fill-item">
                                            <span>
                                                <i class="fa-solid fa-location-dot"></i>
                                                လိပ်စာ
                                            </span>
                                            <i class="fa-solid fa-check"></i>
                                        </div>

                                        <div class="auto-fill-item">
                                            <span>
                                                <i class="fa-solid fa-city"></i>
                                                မြို့နယ်
                                            </span>
                                            <i class="fa-solid fa-check"></i>
                                        </div>

                                        <div class="auto-fill-item">
                                            <span>
                                                <i class="fa-solid fa-map"></i>
                                                တိုင်းဒေသကြီး / ပြည်နယ်
                                            </span>
                                            <i class="fa-solid fa-check"></i>
                                        </div>

                                        <div class="auto-fill-item">
                                            <span>
                                                <i class="fa-solid fa-arrows-up-down"></i>
                                                Latitude
                                            </span>
                                            <i class="fa-solid fa-check"></i>
                                        </div>

                                        <div class="auto-fill-item">
                                            <span>
                                                <i class="fa-solid fa-arrows-left-right"></i>
                                                Longitude
                                            </span>
                                            <i class="fa-solid fa-check"></i>
                                        </div>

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
        // DEFAULT LOCATION - MANDALAY
        // ============================================================

        const defaultLatitude = 21.9588;
        const defaultLongitude = 96.0891;


        // ============================================================
        // SAVED LOCATION FROM DATABASE
        // ============================================================

        const savedLatitude =
            "{{ old('latitude', Auth::user()->latitude ?? '') }}";

        const savedLongitude =
            "{{ old('longitude', Auth::user()->longitude ?? '') }}";


        // ============================================================
        // CHECK SAVED LOCATION
        // ============================================================

        const hasSavedLocation =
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
            [latitude, longitude],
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

            iconSize: [70, 70],

            iconAnchor: [35, 62],

            popupAnchor: [0, -60]

        });


        // ============================================================
        // SET INPUT VALUE HELPER
        // ============================================================

        function setInputValue(name, value) {

            const input =
                document.querySelector(`[name="${name}"]`);

            if (input) {

                input.value = value || '';

            }

        }


        // ============================================================
        // SET COORDINATES
        // ============================================================

        function setCoordinates(lat, lng) {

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

            marker = L.marker(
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

                    <i class="fa-solid fa-location-dot"></i>

                    လက်ရှိတည်နေရာ

                </div>

                <hr>

                <div style="
                    text-align:left;
                    font-size:13px;
                    line-height:1.8;
                ">

                    <div>
                        <strong>Latitude:</strong>
                        ${latitude.toFixed(7)}
                    </div>

                    <div>
                        <strong>Longitude:</strong>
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

        map.on('click', function(e) {

            const lat =
                e.latlng.lat;

            const lng =
                e.latlng.lng;


            // --------------------------------------------------------
            // REMOVE OLD MARKER
            // --------------------------------------------------------

            if (marker) {

                map.removeLayer(marker);

            }


            // --------------------------------------------------------
            // CREATE NEW MARKER
            // --------------------------------------------------------

            marker = L.marker(
                [
                    lat,
                    lng
                ], {
                    icon: blueLocationIcon,

                    zIndexOffset: 1000
                }
            ).addTo(map);


            // --------------------------------------------------------
            // SET LATITUDE / LONGITUDE
            // --------------------------------------------------------

            setCoordinates(
                lat,
                lng
            );


            // --------------------------------------------------------
            // SHOW LOADING
            // --------------------------------------------------------

            updateMapStatus('loading');


            // --------------------------------------------------------
            // REVERSE GEOCODING
            // --------------------------------------------------------

            getAddress(
                lat,
                lng
            );

        });


        // ============================================================
        // MAP STATUS
        // ============================================================

        function updateMapStatus(status) {

            const statusElement =
                document.getElementById('mapStatus');


            if (!statusElement) return;


            // --------------------------------------------------------
            // LOADING
            // --------------------------------------------------------

            if (status === 'loading') {

                statusElement.classList.remove('active');

                statusElement.innerHTML = `
                <i class="fa-solid fa-spinner fa-spin"></i>

                တည်နေရာအချက်အလက်
                ရှာဖွေနေသည်...
            `;

                return;
            }


            // --------------------------------------------------------
            // SUCCESS
            // --------------------------------------------------------

            if (status === true) {

                statusElement.classList.add('active');

                statusElement.innerHTML = `
                <i class="fa-solid fa-circle-check"></i>

                တည်နေရာ ရွေးချယ်ပြီးပါပြီ
            `;

                return;
            }


            // --------------------------------------------------------
            // DEFAULT
            // --------------------------------------------------------

            statusElement.classList.remove('active');

            statusElement.innerHTML = `
            <i class="fa-solid fa-circle-info"></i>

            တည်နေရာ မရွေးချယ်ရသေးပါ
        `;

        }


        // ============================================================
        // MYANMAR LOCATION NAME CONVERTER
        // ============================================================

        function convertMyanmarLocation(value) {

            if (!value) return '';

            let text = value.trim();


            const replacements = {

                // ----------------------------------------------------
                // States / Regions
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
                // Common Township
                // ----------------------------------------------------

                'Chanayethazan Township': 'ချမ်းအေးသာဇံမြို့နယ်',
                'Chanmyathazi Township': 'ချမ်းမြသာစည်မြို့နယ်',
                'Amarapura Township': 'အမရပူရမြို့နယ်',
                'Aungmyaythazan Township': 'အောင်မြေသာဇံမြို့နယ်',
                'Pyigyidagun Township': 'ပြည်ကြီးတံခွန်မြို့နယ်',
                'Mahaaungmyay Township': 'မဟာအောင်မြေမြို့နယ်',

                // ----------------------------------------------------
                // Common words
                // ----------------------------------------------------

                'Township': 'မြို့နယ်',
                'District': 'ခရိုင်',
                'Village': 'ကျေးရွာ',
                'Ward': 'ရပ်ကွက်',
                'Street': 'လမ်း'

            };


            if (replacements[text]) {

                return replacements[text];

            }


            return text;
        }


        // ============================================================
        // REVERSE GEOCODING
        // ============================================================

        function getAddress(lat, lng) {

            const url =
                `https://nominatim.openstreetmap.org/reverse` +
                `?format=json` +
                `&lat=${lat}` +
                `&lon=${lng}` +
                `&zoom=18` +
                `&addressdetails=1`;


            fetch(url, {

                    headers: {

                        'Accept-Language': 'my,en'

                    }

                })

                .then(response => {

                    if (!response.ok) {

                        throw new Error(
                            'Nominatim request failed'
                        );

                    }

                    return response.json();

                })

                .then(data => {

                    console.log(
                        'Nominatim Response:',
                        data
                    );


                    const address =
                        data.address || {};


                    // ====================================================
                    // FULL ADDRESS
                    // ====================================================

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


                    // ====================================================
                    // TOWNSHIP
                    // ====================================================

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


                    // ====================================================
                    // STATE / REGION
                    // ====================================================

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


                    // ====================================================
                    // LATITUDE / LONGITUDE
                    // ====================================================

                    setCoordinates(
                        lat,
                        lng
                    );


                    // ====================================================
                    // POPUP
                    // ====================================================

                    if (marker) {

                        marker.bindPopup(`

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

                            <i class="fa-solid fa-location-dot"></i>

                            ရွေးချယ်ထားသော တည်နေရာ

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

                                ${township || '-'}

                            </div>

                            <div>

                                <strong>
                                    တိုင်း / ပြည်နယ်
                                </strong>

                                ${stateRegion || '-'}

                            </div>

                            <div>

                                <strong>
                                    Latitude
                                </strong>

                                ${Number(lat).toFixed(7)}

                            </div>

                            <div>

                                <strong>
                                    Longitude
                                </strong>

                                ${Number(lng).toFixed(7)}

                            </div>

                        </div>

                    </div>

                `).openPopup();

                    }


                    // ====================================================
                    // SUCCESS
                    // ====================================================

                    updateMapStatus(true);

                })

                .catch(error => {

                    console.error(
                        'Location error:',
                        error
                    );


                    updateMapStatus(false);


                    // Keep coordinates even if address lookup fails
                    setCoordinates(
                        lat,
                        lng
                    );

                });

        }


        // ============================================================
        // PROFILE IMAGE PREVIEW
        // ============================================================

        // document
        //     .getElementById('profile_image')
        //     ?.addEventListener(
        //         'change',
        //         function(e) {

        //             const file =
        //                 e.target.files[0];


        //             if (!file) return;


        //             // ------------------------------------------------
        //             // File Type Check
        //             // ------------------------------------------------

        //             const allowedTypes = [
        //                 'image/jpeg',
        //                 'image/jpg',
        //                 'image/png'
        //             ];


        //             if (!allowedTypes.includes(file.type)) {

        //                 alert(
        //                     'JPG, JPEG, PNG ပုံဖိုင်များသာ ရွေးချယ်ပါ။'
        //                 );

        //                 e.target.value = '';

        //                 return;
        //             }


        //             // ------------------------------------------------
        //             // File Size Check - 2MB
        //             // ------------------------------------------------

        //             if (file.size > 2 * 1024 * 1024) {

        //                 alert(
        //                     'Profile ပုံသည် 2MB ထက် မကျော်ရပါ။'
        //                 );

        //                 e.target.value = '';

        //                 return;
        //             }


        //             // ------------------------------------------------
        //             // Preview
        //             // ------------------------------------------------

        //             const reader =
        //                 new FileReader();


        //             reader.onload =
        //                 function(event) {

        //                     const preview =
        //                         document.getElementById(
        //                             'profilePreview'
        //                         );


        //                     const placeholder =
        //                         document.getElementById(
        //                             'profilePlaceholder'
        //                         );


        //                     if (preview) {

        //                         preview.src =
        //                             event.target.result;

        //                         preview.style.display =
        //                             'block';

        //                     }


        //                     if (placeholder) {

        //                         placeholder.style.display =
        //                             'none';

        //                     }

        //                 };


        //             reader.readAsDataURL(file);

        //         }
        //     );

        document
            .getElementById('profile_image')
            ?.addEventListener('change', function(e) {

                const file = e.target.files[0];

                if (!file) return;


                // ========================================================
                // File Type
                // ========================================================

                const allowedTypes = [
                    'image/jpeg',
                    'image/jpg',
                    'image/png'
                ];

                if (!allowedTypes.includes(file.type)) {

                    alert(
                        'JPG, JPEG, PNG ပုံဖိုင်များသာ ရွေးချယ်ပါ။'
                    );

                    e.target.value = '';

                    return;
                }


                // ========================================================
                // File Size - 2MB
                // ========================================================

                if (file.size > 2 * 1024 * 1024) {

                    alert(
                        'Profile ပုံသည် 2MB ထက် မကျော်ရပါ။'
                    );

                    e.target.value = '';

                    return;
                }


                // ========================================================
                // Preview
                // ========================================================

                const reader = new FileReader();

                reader.onload = function(event) {

                    const preview =
                        document.getElementById('profilePreview');

                    const placeholder =
                        document.getElementById('profilePlaceholder');


                    if (preview) {

                        preview.src =
                            event.target.result;

                        preview.style.display =
                            'block';

                    }


                    if (placeholder) {

                        placeholder.style.display =
                            'none';

                    }

                };

                reader.readAsDataURL(file);

            });


        // ============================================================
        // MAP RESIZE FIX
        // ============================================================

        setTimeout(() => {

            map.invalidateSize();

        }, 500);
    </script>
@endsection
