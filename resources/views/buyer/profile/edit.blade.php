@extends('buyer.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <h3 class="page-title"> ကိုယ်ရေးအချက်အလက်ပြင်ဆင်ရန် </h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('buyer#dashboard') }}"
                            class=" text-decoration-none">ပင်မစာမျက်နှာ</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('BuyerProfile#detail') }}"
                            class=" text-decoration-none">ကိုယ်ရေးအချက်အလက် အသေးစိတ်ကြည့်ရန်</a></li>
                    <li class="breadcrumb-item active" aria-current="page">ကိုယ်ရေးအချက်အလက်ပြင်ဆင်ရန်</li>
                </ol>
            </nav>
        </div>
        <hr>

        <div class="company-profile-edit-page">

            <div class="company-profile-container">


                {{-- ========================================================
            PAGE HEADING
        ========================================================= --}}

                <div class="company-edit-heading">

                    <div class="company-edit-heading-icon">

                        <i class="fa-solid fa-user-gear"></i>

                    </div>

                    <h2>
                        ကိုယ်ရေးအချက်အလက်ပြင်ဆင်ရန်
                    </h2>

                    <p>
                        ကုမ္ပဏီအသုံးပြုသူ၏ ကိုယ်ရေးအချက်အလက်များကို
                        ပြင်ဆင်နိုင်ပါသည်
                    </p>

                </div>



                {{-- ========================================================
            FORM
        ========================================================= --}}

                <form action="{{ route('BuyerProfile#update') }}" method="POST" enctype="multipart/form-data"
                    id="companyProfileForm">

                    @csrf


                    <div class="company-edit-wrapper">

                        <div class="company-edit-content">


                            {{-- ====================================================
                        BASIC INFORMATION
                    ===================================================== --}}

                            <div class="company-edit-section">

                                <div class="company-section-header">

                                    <div class="company-section-icon">

                                        <i class="fa-solid fa-user"></i>

                                    </div>

                                    <div>

                                        <h4>
                                            ကိုယ်ရေးအချက်အလက်
                                        </h4>

                                        <span>
                                            အခြေခံအချက်အလက်များကို ပြင်ဆင်ပါ
                                        </span>

                                    </div>

                                </div>


                                <div class="row">


                                    {{-- NAME --}}

                                    <div class="col-lg-6">

                                        <div class="company-form-group">

                                            <label class="company-form-label">

                                                <i class="fa-solid fa-user"></i>

                                                အမည်

                                                <span class="required-star">
                                                    *
                                                </span>

                                            </label>


                                            <input type="text" name="name"
                                                value="{{ old('name', Auth::user()->name) }}" placeholder="အမည်ထည့်ရန်"
                                                class="company-form-control
                                        @error('name')
                                            company-invalid
                                        @enderror">


                                            @error('name')
                                                <span class="company-error">
                                                    {{ $message }}
                                                </span>
                                            @enderror

                                        </div>

                                    </div>



                                    {{-- EMAIL --}}

                                    <div class="col-lg-6">

                                        <div class="company-form-group">

                                            <label class="company-form-label">

                                                <i class="fa-solid fa-envelope"></i>

                                                အီးမေးလ်

                                                <span class="required-star">
                                                    *
                                                </span>

                                            </label>


                                            <input type="email" name="email"
                                                value="{{ old('email', Auth::user()->email) }}"
                                                placeholder="အီးမေးလ်ထည့်ရန်"
                                                class="company-form-control
                                        @error('email')
                                            company-invalid
                                        @enderror">


                                            @error('email')
                                                <span class="company-error">
                                                    {{ $message }}
                                                </span>
                                            @enderror

                                        </div>

                                    </div>



                                    {{-- PHONE --}}

                                    <div class="col-lg-6">

                                        <div class="company-form-group">

                                            <label class="company-form-label">

                                                <i class="fa-solid fa-phone"></i>

                                                ဖုန်းနံပါတ်

                                                <span class="required-star">
                                                    *
                                                </span>

                                            </label>


                                            <input type="text" name="phone"
                                                value="{{ old('phone', Auth::user()->phone) }}"
                                                placeholder="ဖုန်းနံပါတ်ထည့်ရန်"
                                                class="company-form-control
                                        @error('phone')
                                            company-invalid
                                        @enderror">


                                            @error('phone')
                                                <span class="company-error">
                                                    {{ $message }}
                                                </span>
                                            @enderror

                                        </div>

                                    </div>


                                </div>

                            </div>



                            {{-- ====================================================
                        PROFILE IMAGE
                    ===================================================== --}}

                            <div class="company-edit-section">

                                <div class="company-section-header">

                                    <div class="company-section-icon">

                                        <i class="fa-solid fa-image"></i>

                                    </div>

                                    <div>

                                        <h4>
                                            ပရိုဖိုင်ဓာတ်ပုံ
                                        </h4>

                                        <span>
                                            ပရိုဖိုင်ဓာတ်ပုံကို ပြောင်းလဲနိုင်ပါသည်
                                        </span>

                                    </div>

                                </div>


                                <div class="company-profile-upload">


                                    <div class="company-profile-preview-wrapper">

                                        @if (Auth::user()->profile)
                                            <img id="profilePreview"
                                                src="{{ asset('FarmerProfileImg/' . Auth::user()->profile) }}"
                                                alt="Profile" class="company-profile-preview">
                                        @else
                                            <img id="profilePreview" src="{{ asset('Image/default.jpg') }}" alt="Profile"
                                                class="company-profile-preview">
                                        @endif

                                    </div>


                                    <div class="profile-upload-content">

                                        <h5>
                                            ပရိုဖိုင်ဓာတ်ပုံ ရွေးချယ်ရန်
                                        </h5>

                                        <p>
                                            JPG, JPEG, PNG ဖိုင်များသာ အသုံးပြုပါ။
                                            အများဆုံး 2MB
                                        </p>


                                        <input type="file" name="profile" id="profile_image" accept=".jpg,.jpeg,.png"
                                            class="company-file-input
                                    @error('profile')
                                        company-invalid
                                    @enderror">


                                        @error('profile')
                                            <span class="company-error">
                                                {{ $message }}
                                            </span>
                                        @enderror

                                    </div>

                                </div>

                            </div>



                            {{-- ====================================================
                        ADDRESS
                    ===================================================== --}}

                            <div class="company-edit-section">

                                <div class="company-section-header">

                                    <div class="company-section-icon">

                                        <i class="fa-solid fa-location-dot"></i>

                                    </div>

                                    <div>

                                        <h4>
                                            လိပ်စာအချက်အလက်
                                        </h4>

                                        <span>
                                            မြေပုံမှ တည်နေရာရွေးချယ်ပြီး
                                            အချက်အလက်များကို Auto ဖြည့်နိုင်ပါသည်
                                        </span>

                                    </div>

                                </div>


                                <div class="row">


                                    {{-- ADDRESS --}}

                                    <div class="col-12">

                                        <div class="company-form-group">

                                            <label class="company-form-label">

                                                <i class="fa-solid fa-map-location-dot"></i>

                                                လိပ်စာ

                                                <span class="auto-fill-badge">

                                                    <i class="fa-solid fa-wand-magic-sparkles"></i>

                                                    မြေပုံမှ Auto ဖြည့်မည်

                                                </span>

                                            </label>


                                            <textarea name="address" rows="4" readonly placeholder="မြေပုံပေါ်တွင် တည်နေရာရွေးချယ်ပါ"
                                                class="company-form-control
                                        company-textarea
                                        company-readonly
                                        @error('address')
                                            company-invalid
                                        @enderror">{{ old('address', Auth::user()->address) }}</textarea>


                                            @error('address')
                                                <span class="company-error">
                                                    {{ $message }}
                                                </span>
                                            @enderror

                                        </div>

                                    </div>



                                    {{-- TOWNSHIP --}}

                                    <div class="col-md-6">

                                        <div class="company-form-group">

                                            <label class="company-form-label">

                                                <i class="fa-solid fa-city"></i>

                                                မြို့နယ်

                                                <span class="auto-fill-badge">

                                                    Auto

                                                </span>

                                            </label>


                                            <input type="text" name="township"
                                                value="{{ old('township', Auth::user()->township) }}" readonly
                                                placeholder="မြေပုံမှ Auto ဖြည့်မည်"
                                                class="company-form-control
                                        company-readonly
                                        @error('township')
                                            company-invalid
                                        @enderror">


                                            @error('township')
                                                <span class="company-error">
                                                    {{ $message }}
                                                </span>
                                            @enderror

                                        </div>

                                    </div>



                                    {{-- STATE REGION --}}

                                    <div class="col-md-6">

                                        <div class="company-form-group">

                                            <label class="company-form-label">

                                                <i class="fa-solid fa-map"></i>

                                                တိုင်းဒေသကြီး / ပြည်နယ်

                                                <span class="auto-fill-badge">

                                                    Auto

                                                </span>

                                            </label>


                                            <input type="text" name="state_region"
                                                value="{{ old('state_region', Auth::user()->state_region) }}" readonly
                                                placeholder="မြေပုံမှ Auto ဖြည့်မည်"
                                                class="company-form-control
                                        company-readonly
                                        @error('state_region')
                                            company-invalid
                                        @enderror">


                                            @error('state_region')
                                                <span class="company-error">
                                                    {{ $message }}
                                                </span>
                                            @enderror

                                        </div>

                                    </div>


                                </div>

                            </div>



                            {{-- ====================================================
                        MAP SECTION
                    ===================================================== --}}

                            <div class="company-edit-section">

                                <div class="company-section-header">

                                    <div class="company-section-icon">

                                        <i class="fa-solid fa-map-location-dot"></i>

                                    </div>

                                    <div>

                                        <h4>
                                            တည်နေရာရွေးချယ်ရန်
                                        </h4>

                                        <span>
                                            မြေပုံပေါ်တွင် ကုမ္ပဏီအသုံးပြုသူ၏
                                            တည်နေရာကို နှိပ်၍ ရွေးချယ်ပါ
                                        </span>

                                    </div>

                                </div>


                                <div class="company-map-card">


                                    {{-- MAP HEADER --}}

                                    <div class="company-map-header">

                                        <div class="company-map-icon">

                                            <i class="fa-solid fa-location-dot"></i>

                                        </div>

                                        <div>

                                            <h5>
                                                တည်နေရာမြေပုံ
                                            </h5>

                                            <p>
                                                မြေပုံပေါ်တွင် တည်နေရာကို နှိပ်ပါ
                                            </p>

                                        </div>

                                    </div>


                                    {{-- MAP --}}

                                    <div id="map"></div>


                                    {{-- STATUS --}}

                                    <div id="mapStatus" class="company-map-status">

                                        <i class="fa-solid fa-circle-info"></i>

                                        တည်နေရာ မရွေးချယ်ရသေးပါ

                                    </div>

                                </div>


                                <div class="company-map-instruction">

                                    <i class="fa-solid fa-lightbulb"></i>

                                    <span>
                                        မြေပုံပေါ်တွင် သတ်မှတ်လိုသော
                                        တည်နေရာကို တစ်ချက်နှိပ်ပါ။
                                        လိပ်စာ၊ မြို့နယ်၊ တိုင်းဒေသကြီး / ပြည်နယ်နှင့်
                                        Latitude / Longitude တို့ကို အလိုအလျောက် ဖြည့်ပေးပါမည်။
                                    </span>

                                </div>

                            </div>



                            {{-- ====================================================
                        COORDINATES
                    ===================================================== --}}

                            <div class="company-edit-section">

                                <div class="company-section-header">

                                    <div class="company-section-icon">

                                        <i class="fa-solid fa-compass"></i>

                                    </div>

                                    <div>

                                        <h4>
                                            တည်နေရာကိုဩဒိနိတ်
                                        </h4>

                                        <span>
                                            မြေပုံမှ အလိုအလျောက် ဖြည့်ပေးမည်
                                        </span>

                                    </div>

                                </div>


                                <div class="row">


                                    {{-- LATITUDE --}}

                                    <div class="col-md-6">

                                        <div class="company-form-group">

                                            <label class="company-form-label">

                                                <i class="fa-solid fa-location-arrow"></i>

                                                Latitude

                                                <span class="auto-fill-badge">
                                                    Auto
                                                </span>

                                            </label>


                                            <input type="text" name="latitude"
                                                value="{{ old('latitude', Auth::user()->latitude) }}" readonly
                                                placeholder="မြေပုံမှ Auto ဖြည့်မည်"
                                                class="company-form-control company-readonly
                                        @error('latitude')
                                            company-invalid
                                        @enderror">

                                        </div>

                                    </div>



                                    {{-- LONGITUDE --}}

                                    <div class="col-md-6">

                                        <div class="company-form-group">

                                            <label class="company-form-label">

                                                <i class="fa-solid fa-location-arrow"></i>

                                                Longitude

                                                <span class="auto-fill-badge">
                                                    Auto
                                                </span>

                                            </label>


                                            <input type="text" name="longitude"
                                                value="{{ old('longitude', Auth::user()->longitude) }}" readonly
                                                placeholder="မြေပုံမှ Auto ဖြည့်မည်"
                                                class="company-form-control company-readonly
                                        @error('longitude')
                                            company-invalid
                                        @enderror">

                                        </div>

                                    </div>


                                </div>

                            </div>



                            {{-- ====================================================
                        BUTTON
                    ===================================================== --}}

                            <div class="d-flex justify-content-center align-items-center gap-3 flex-wrap mt-4">

                                <a href="{{ url()->previous() }}" class="company-cancel-btn">

                                    <i class="fa-solid fa-arrow-left me-1"></i>

                                    ပြန်သွားရန်

                                </a>


                                <button type="submit" class="company-submit-btn">

                                    <i class="fa-solid fa-floppy-disk me-2"></i>

                                    ကိုယ်ရေးအချက်အလက်သိမ်းဆည်းမည်

                                </button>

                            </div>


                        </div>

                    </div>

                </form>

            </div>

        </div>

    </div>
@endsection

@section('MapJS')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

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
            // SAVED ADDRESS
            // ============================================================

            const savedAddress =
                @json(old('address', Auth::user()->address ?? ''));

            const savedTownship =
                @json(old('township', Auth::user()->township ?? ''));

            const savedStateRegion =
                @json(old('state_region', Auth::user()->state_region ?? ''));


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

            const latitude =
                hasSavedLocation ?
                parseFloat(savedLatitude) :
                defaultLatitude;


            const longitude =
                hasSavedLocation ?
                parseFloat(savedLongitude) :
                defaultLongitude;


            // ============================================================
            // CREATE MAP
            // ============================================================

            const map =
                L.map('map').setView(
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

            const blueLocationIcon =
                L.divIcon({

                    className: 'custom-blue-marker',

                    html: `
                <div class="blue-marker-pulse">

                    <div class="blue-marker">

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
            // SET INPUT VALUE
            // ============================================================

            function setInputValue(name, value) {

                const input =
                    document.querySelector(
                        `[name="${name}"]`
                    );

                if (!input) return;

                input.value =
                    value || '';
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
            // MAP STATUS
            // ============================================================

            function updateMapStatus(status) {

                const statusElement =
                    document.getElementById('mapStatus');


                if (!statusElement) return;


                // ========================================================
                // LOADING
                // ========================================================

                if (status === 'loading') {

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


                // ========================================================
                // SUCCESS
                // ========================================================

                if (status === true) {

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


                // ========================================================
                // DEFAULT
                // ========================================================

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
            // MYANMAR LOCATION CONVERTER
            // ============================================================

            function convertMyanmarLocation(value) {

                if (!value) return '';

                let text =
                    value.trim();


                const replacements = {

                    // ====================================================
                    // REGIONS
                    // ====================================================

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


                    // ====================================================
                    // STATES
                    // ====================================================

                    'Mon State': 'မွန်ပြည်နယ်',

                    'Shan State': 'ရှမ်းပြည်နယ်',

                    'Kachin State': 'ကချင်ပြည်နယ်',

                    'Kayah State': 'ကယားပြည်နယ်',

                    'Kayin State': 'ကရင်ပြည်နယ်',

                    'Rakhine State': 'ရခိုင်ပြည်နယ်',

                    'Chin State': 'ချင်းပြည်နယ်',


                    // ====================================================
                    // MANDALAY TOWNSHIPS
                    // ====================================================

                    'Chanayethazan Township': 'ချမ်းအေးသာဇံမြို့နယ်',

                    'Chanmyathazi Township': 'ချမ်းမြသာစည်မြို့နယ်',

                    'Amarapura Township': 'အမရပူရမြို့နယ်',

                    'Aungmyaythazan Township': 'အောင်မြေသာဇံမြို့နယ်',

                    'Pyigyidagun Township': 'ပြည်ကြီးတံခွန်မြို့နယ်',

                    'Mahaaungmyay Township': 'မဟာအောင်မြေမြို့နယ်',

                    'Patheingyi Township': 'ပုသိမ်ကြီးမြို့နယ်',

                    'Madaya Township': 'မတ္တရာမြို့နယ်',

                    'Singu Township': 'စဉ့်ကူးမြို့နယ်',

                    'Mogoke Township': 'မိုးကုတ်မြို့နယ်',


                    // ====================================================
                    // COMMON
                    // ====================================================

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

            async function getAddress(lat, lng) {

                try {

                    const url =
                        `https://nominatim.openstreetmap.org/reverse` +
                        `?format=json` +
                        `&lat=${lat}` +
                        `&lon=${lng}` +
                        `&zoom=18` +
                        `&addressdetails=1`;


                    const response =
                        await fetch(
                            url, {
                                headers: {

                                    'Accept-Language': 'my,en'

                                }
                            }
                        );


                    if (!response.ok) {

                        throw new Error(
                            'Nominatim request failed'
                        );

                    }


                    const data =
                        await response.json();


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


                    // ====================================================
                    // SET INPUTS
                    // ====================================================

                    setInputValue(
                        'address',
                        displayAddress
                    );


                    setInputValue(
                        'township',
                        township
                    );


                    setInputValue(
                        'state_region',
                        stateRegion
                    );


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
                        min-width:270px;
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
                            ကုမ္ပဏီတည်နေရာ

                        </div>


                        <hr>


                        <div style="
                            font-size:12px;
                            line-height:1.9;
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


                } catch (error) {

                    console.error(
                        'Location error:',
                        error
                    );


                    // ====================================================
                    // KEEP COORDINATES
                    // ====================================================

                    setCoordinates(
                        lat,
                        lng
                    );


                    updateMapStatus(true);


                    setInputValue(
                        'address',
                        'တည်နေရာလိပ်စာ ရှာမတွေ့ပါ'
                    );


                    setInputValue(
                        'township',
                        'မြို့နယ် မတွေ့ပါ'
                    );


                    setInputValue(
                        'state_region',
                        'တိုင်းဒေသကြီး / ပြည်နယ် မတွေ့ပါ'
                    );

                }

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


                setCoordinates(
                    latitude,
                    longitude
                );


                // Existing saved values
                setInputValue(
                    'address',
                    savedAddress
                );


                setInputValue(
                    'township',
                    savedTownship
                );


                setInputValue(
                    'state_region',
                    savedStateRegion
                );


                marker.bindPopup(`

            <div style="
                min-width:250px;
                text-align:center;
                padding:8px;
            ">

                <div style="
                    color:#2563eb;
                    font-size:15px;
                    font-weight:800;
                    margin-bottom:10px;
                ">

                    <i class="
                        fa-solid
                        fa-location-dot
                    "></i>

                    လက်ရှိကုမ္ပဏီတည်နေရာ

                </div>


                <hr>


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


                updateMapStatus(true);

            } else {

                // Map မနှိပ်ရသေးလို့
                // Auto fields ကို blank ထားမယ်

                setInputValue(
                    'address',
                    ''
                );

                setInputValue(
                    'township',
                    ''
                );

                setInputValue(
                    'state_region',
                    ''
                );

                setInputValue(
                    'latitude',
                    ''
                );

                setInputValue(
                    'longitude',
                    ''
                );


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


                    // ====================================================
                    // REMOVE OLD MARKER
                    // ====================================================

                    if (marker) {

                        map.removeLayer(
                            marker
                        );

                    }


                    // ====================================================
                    // CREATE NEW MARKER
                    // ====================================================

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


                    // ====================================================
                    // SET COORDINATES IMMEDIATELY
                    // ====================================================

                    setCoordinates(
                        lat,
                        lng
                    );


                    // ====================================================
                    // LOADING
                    // ====================================================

                    updateMapStatus(
                        'loading'
                    );


                    // ====================================================
                    // REVERSE GEOCODING
                    // ====================================================

                    getAddress(
                        lat,
                        lng
                    );

                }
            );


            // ============================================================
            // PROFILE IMAGE PREVIEW
            // ============================================================

            document
                .getElementById(
                    'profile_image'
                )
                ?.addEventListener(
                    'change',
                    function(e) {

                        const file =
                            e.target.files[0];


                        if (!file) return;


                        // ====================================================
                        // FILE TYPE
                        // ====================================================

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


                        // ====================================================
                        // FILE SIZE - 2MB
                        // ====================================================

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


                        // ====================================================
                        // IMAGE PREVIEW
                        // ====================================================

                        const reader =
                            new FileReader();


                        reader.onload =
                            function(event) {

                                const preview =
                                    document.getElementById(
                                        'profilePreview'
                                    );


                                if (preview) {

                                    preview.src =
                                        event.target.result;

                                }

                            };


                        reader.readAsDataURL(
                            file
                        );

                    }
                );


            // ============================================================
            // FORM VALIDATION
            // ============================================================

            document
                .getElementById(
                    'companyProfileForm'
                )
                ?.addEventListener(
                    'submit',
                    function(e) {

                        const latitude =
                            document.querySelector(
                                '[name="latitude"]'
                            )?.value.trim();


                        const longitude =
                            document.querySelector(
                                '[name="longitude"]'
                            )?.value.trim();


                        const address =
                            document.querySelector(
                                '[name="address"]'
                            )?.value.trim();


                        const township =
                            document.querySelector(
                                '[name="township"]'
                            )?.value.trim();


                        const stateRegion =
                            document.querySelector(
                                '[name="state_region"]'
                            )?.value.trim();


                        // ====================================================
                        // LOCATION REQUIRED
                        // ====================================================

                        if (
                            !latitude ||
                            !longitude ||
                            !address ||
                            !township ||
                            !stateRegion
                        ) {

                            e.preventDefault();


                            updateMapStatus(false);


                            alert(
                                'ကျေးဇူးပြု၍ မြေပုံပေါ်တွင် ကုမ္ပဏီအသုံးပြုသူ၏ တည်နေရာကို ရွေးချယ်ပေးပါ။'
                            );


                            return false;

                        }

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
