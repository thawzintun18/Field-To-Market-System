@extends('farmer.layout.main')

@section('content')
    <div class="container">
        <div class="d-md-flex justify-content-between my-5">
            <div class="">
                <div class="">
                    <h3 class=" fw-bold ">ကုမ္ပဏီအဖြစ် မှတ်ပုံတင်နိုင်ပါသည်</h3>
                </div>
                <div class=" d-flex justify-content-start gap-2 mt-3">
                    <a href="{{ route('farmer#dashboard') }}">ပင်မစာမျက်နှာ</a>
                    <i class="fa-solid fa-arrow-right mt-1 text-primary"></i>
                    <a href="{{ route('buyer#directPage') }}">ကုမ္ပဏီ မှတ်ပုံတင်ခြင်း</a>
                </div>
            </div>
            <div class=" d-flex justify-content-end mt-1">
                <div class=""><a href="{{ route('farmer#dashboard') }}"
                        class=" btn btn-success rounded-5 px-3">နောက်သို့</a></div>
            </div>
        </div>

        {{-- <div class="row my-3">
            <div class="col-md-6 offset-md-3">
                <div class="card ">
                    <div class="card-body">
                        <form action="{{ route('buyer#create') }}" method="POST">
                            @csrf

                            <div class=" my-3">
                                <label for="" class=" mb-2">လုပ်ငန်းအမည်</label>
                                <input type="text" name="business_name" value="{{ old('business_name') }}"
                                    placeholder="လုပ်ငန်းအမည်ထည့်ရန်"
                                    class="form-control @error('business_name')
                                    is-invalid
                                @enderror">
                                @error('business_name')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>

                            <div class=" my-3">
                                <label for="" class=" mb-2">လုပ်ငန်းလိုင်စင်အမှတ်</label>
                                <input type="text" name="license_no" value="{{ old('license_no') }}"
                                    placeholder="လုပ်ငန်းလိုင်စင်အမှတ်ထည့်ရန်"
                                    class="form-control @error('license_no')
                                    is-invalid
                                @enderror">
                                @error('license_no')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>

                            <div class=" my-3">
                                <label for="" class=" mb-2">ဆက်သွယ်ရန်ဖုန်းနံပါတ်</label>
                                <input type="text" name="phone" value="{{ old('phone') }}"
                                    placeholder="ဆက်သွယ်ရန်ဖုန်းနံပါတ်ထည့်ရန်"
                                    class="form-control @error('phone')
                                    is-invalid
                                @enderror">
                                @error('phone')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>

                            <div class=" my-3">
                                <label for="" class=" mb-2">လိပ်စာ</label>
                                <textarea name="address"
                                    class=" form-control w-100 @error('address')
                                    is-invalid
                                @enderror"
                                    rows="5" placeholder="လိပ်စာထည့်ရန်">{{ old('address') }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>

                            <div class=" my-3">
                                <label for="" class=" mb-2">နေထိုင်သည့်မြို့</label>
                                <input type="text" name="city" value="{{ old('city') }}"
                                    placeholder="နေထိုင်သည့်မြို့ထည့်ရန်"
                                    class="form-control @error('city')
                                    is-invalid
                                @enderror">
                                @error('city')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>

                            <div class=" my-3">
                                <label for="" class=" mb-2">မြို့နယ်</label>
                                <input type="text" name="township" value="{{ old('township') }}"
                                    placeholder="မြို့နယ်ထည့်ရန်"
                                    class="form-control @error('township')
                                    is-invalid
                                @enderror">
                                @error('township')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-center">
                                <button class=" btn btn-info rounded-5 px-3">ဝယ်ယူသူအဖြစ် မှတ်ပုံတင်မည်</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div> --}}

        <div class="company-register-wrapper">

            <div class="company-register-container">

                {{-- ========================================================
            HEADER
        ========================================================= --}}

                <div class="company-register-header">

                    <div class="company-register-icon">

                        <i class="fa-solid fa-building"></i>

                    </div>

                    <h2>
                        ကုမ္ပဏီအဖြစ် မှတ်ပုံတင်ခြင်း
                    </h2>

                    <p>
                        လုပ်ငန်းအချက်အလက်နှင့် တည်နေရာအချက်အလက်များကို
                        ဖြည့်သွင်းပြီး မှတ်ပုံတင်ပါ
                    </p>

                </div>


                {{-- ========================================================
            FORM CARD
        ========================================================= --}}

                <div class="company-form-card">

                    <form action="{{ route('buyer#create') }}" method="POST" id="companyRegistrationForm">

                        @csrf


                        {{-- ==================================================
                    BUSINESS INFORMATION
                ================================================== --}}

                        <div class="form-section-title">

                            <div class="section-icon">

                                <i class="fa-solid fa-building"></i>

                            </div>

                            <div>

                                <h4>
                                    လုပ်ငန်းအချက်အလက်
                                </h4>

                                <span>
                                    ကိုယ်တိုင် ဖြည့်သွင်းရန်
                                </span>

                            </div>

                        </div>


                        <div class="row">

                            {{-- BUSINESS NAME --}}
                            <div class="col-lg-6">

                                <div class="company-form-group">

                                    <label class="company-form-label">

                                        <i class="fa-solid fa-building"></i>

                                        လုပ်ငန်းအမည်

                                        <span class="required-star">*</span>

                                    </label>

                                    <input type="text" name="business_name" value="{{ old('business_name') }}"
                                        placeholder="လုပ်ငန်းအမည်ထည့်ရန်"
                                        class="company-input @error('business_name') is-invalid @enderror">

                                    @error('business_name')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>


                            {{-- LICENSE --}}
                            <div class="col-lg-6">

                                <div class="company-form-group">

                                    <label class="company-form-label">

                                        <i class="fa-solid fa-id-card"></i>

                                        လုပ်ငန်းလိုင်စင်အမှတ်

                                        <span class="required-star">*</span>

                                    </label>

                                    <input type="text" name="license_no" value="{{ old('license_no') }}"
                                        placeholder="လုပ်ငန်းလိုင်စင်အမှတ်ထည့်ရန်"
                                        class="company-input @error('license_no') is-invalid @enderror">

                                    @error('license_no')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>


                            {{-- PHONE --}}
                            <div class="col-lg-6">

                                <div class="company-form-group">

                                    <label class="company-form-label">

                                        <i class="fa-solid fa-phone"></i>

                                        ဆက်သွယ်ရန်ဖုန်းနံပါတ်

                                        <span class="required-star">*</span>

                                    </label>

                                    <input type="text" name="phone" value="{{ old('phone') }}"
                                        placeholder="ဆက်သွယ်ရန်ဖုန်းနံပါတ်ထည့်ရန်"
                                        class="company-input @error('phone') is-invalid @enderror">

                                    @error('phone')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>

                        </div>


                        {{-- ==================================================
                    LOCATION INFORMATION
                ================================================== --}}

                        <div class="form-section-title mt-4">

                            <div class="section-icon">

                                <i class="fa-solid fa-location-dot"></i>

                            </div>

                            <div>

                                <h4>
                                    လုပ်ငန်းတည်နေရာ
                                </h4>

                                <span>
                                    မြေပုံပေါ်တွင် တည်နေရာရွေးချယ်ပါ
                                </span>

                            </div>

                        </div>


                        {{-- ==================================================
                    MAP
                ================================================== --}}

                        <div class="map-wrapper mb-4">

                            <div class="map-header">

                                <div class="map-header-left">

                                    <div class="map-header-icon">

                                        <i class="fa-solid fa-map-location-dot"></i>

                                    </div>

                                    <div>

                                        <div class="map-header-title">

                                            လုပ်ငန်းတည်နေရာ ရွေးချယ်ရန်

                                        </div>

                                        <div class="map-header-description">

                                            မြေပုံပေါ်ရှိ လုပ်ငန်းတည်နေရာကို
                                            နှိပ်ရွေးချယ်ပါ

                                        </div>

                                    </div>

                                </div>


                                <div id="mapStatus" class="map-status">

                                    <i class="fa-solid fa-circle-info"></i>

                                    တည်နေရာ မရွေးချယ်ရသေးပါ

                                </div>

                            </div>


                            <div style="position: relative;">

                                <div id="map"></div>

                                <div class="map-instruction">

                                    <i class="fa-solid fa-hand-pointer me-1"></i>

                                    မြေပုံပေါ်တွင် နှိပ်၍ လုပ်ငန်းတည်နေရာရွေးပါ

                                </div>

                            </div>

                        </div>


                        {{-- ==================================================
                    AUTO LOCATION INFORMATION
                ================================================== --}}

                        <div class="row">

                            {{-- ADDRESS --}}
                            <div class="col-lg-12">

                                <div class="company-form-group">

                                    <label class="company-form-label">

                                        <i class="fa-solid fa-location-dot"></i>

                                        လိပ်စာ

                                    </label>

                                    <textarea name="address" rows="4" readonly
                                        placeholder="မြေပုံပေါ်တွင် တည်နေရာရွေးချယ်ပြီးနောက် အလိုအလျောက် ဖြည့်ပေးမည်"
                                        class="company-textarea location-readonly @error('address') is-invalid @enderror">{{ old('address') }}</textarea>

                                    @error('address')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>


                            {{-- TOWNSHIP --}}
                            <div class="col-lg-6">

                                <div class="company-form-group">

                                    <label class="company-form-label">

                                        <i class="fa-solid fa-city"></i>

                                        မြို့နယ်

                                    </label>

                                    <input type="text" name="township" value="{{ old('township') }}" readonly
                                        placeholder="မြေပုံမှ အလိုအလျောက် ဖြည့်ပေးမည်"
                                        class="company-input location-readonly @error('township') is-invalid @enderror">

                                    @error('township')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>


                            {{-- STATE REGION --}}
                            <div class="col-lg-6">

                                <div class="company-form-group">

                                    <label class="company-form-label">

                                        <i class="fa-solid fa-map"></i>

                                        တိုင်းဒေသကြီး / ပြည်နယ်

                                    </label>

                                    <input type="text" name="state_region" value="{{ old('state_region') }}" readonly
                                        placeholder="မြေပုံမှ အလိုအလျောက် ဖြည့်ပေးမည်"
                                        class="company-input location-readonly @error('state_region') is-invalid @enderror">

                                    @error('state_region')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>

                        </div>


                        {{-- ==================================================
                    COORDINATES
                ================================================== --}}

                        <div class="coordinate-box">

                            <div class="row">

                                {{-- LATITUDE --}}
                                <div class="col-md-6">

                                    <div class="company-form-group mb-md-0">

                                        <label class="company-form-label">

                                            <i class="fa-solid fa-location-arrow"></i>

                                            Latitude

                                        </label>

                                        <input type="text" name="latitude" value="{{ old('latitude') }}" readonly
                                            placeholder="မြေပုံမှ အလိုအလျောက် ဖြည့်ပေးမည်"
                                            class="company-input location-readonly @error('latitude') is-invalid @enderror">

                                        @error('latitude')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>

                                </div>


                                {{-- LONGITUDE --}}
                                <div class="col-md-6">

                                    <div class="company-form-group mb-0">

                                        <label class="company-form-label">

                                            <i class="fa-solid fa-location-arrow"></i>

                                            Longitude

                                        </label>

                                        <input type="text" name="longitude" value="{{ old('longitude') }}" readonly
                                            placeholder="မြေပုံမှ အလိုအလျောက် ဖြည့်ပေးမည်"
                                            class="company-input location-readonly @error('longitude') is-invalid @enderror">

                                        @error('longitude')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- ==================================================
                    SUBMIT
                ================================================== --}}

                        <div class="mt-4 pt-2">

                            <button type="submit" class="company-submit-btn">

                                <i class="fa-solid fa-building-circle-check me-2"></i>

                                ကုမ္ပဏီအဖြစ် မှတ်ပုံတင်မည်

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>
    </div>
@endsection


@section('MapJs')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            /* ============================================================
               DEFAULT LOCATION - MANDALAY
            ============================================================ */

            const defaultLatitude = 21.9588;
            const defaultLongitude = 96.0891;


            /* ============================================================
               OLD INPUT VALUES
            ============================================================ */

            const oldLatitude =
                @json(old('latitude', ''));

            const oldLongitude =
                @json(old('longitude', ''));

            const oldAddress =
                @json(old('address', ''));

            const oldTownship =
                @json(old('township', ''));

            const oldStateRegion =
                @json(old('state_region', ''));


            /* ============================================================
               CHECK OLD LOCATION
            ============================================================ */

            const hasOldLocation =
                oldLatitude !== '' &&
                oldLongitude !== '' &&
                !isNaN(parseFloat(oldLatitude)) &&
                !isNaN(parseFloat(oldLongitude));


            /* ============================================================
               INITIAL LOCATION
            ============================================================ */

            const latitude =
                hasOldLocation ?
                parseFloat(oldLatitude) :
                defaultLatitude;

            const longitude =
                hasOldLocation ?
                parseFloat(oldLongitude) :
                defaultLongitude;


            /* ============================================================
               CREATE MAP
            ============================================================ */

            const map = L.map('map').setView(
                [latitude, longitude],
                hasOldLocation ? 17 : 13
            );


            /* ============================================================
               OPEN STREET MAP
            ============================================================ */

            L.tileLayer(
                'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,

                    attribution: '&copy; OpenStreetMap contributors'
                }
            ).addTo(map);


            /* ============================================================
               MARKER
            ============================================================ */

            let marker = null;


            /* ============================================================
               CUSTOM LOCATION ICON
            ============================================================ */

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


            /* ============================================================
               SET INPUT VALUE
            ============================================================ */

            function setInputValue(name, value) {

                const input =
                    document.querySelector(
                        `[name="${name}"]`
                    );

                if (!input) return;

                input.value =
                    value || '';
            }


            /* ============================================================
               SET COORDINATES
            ============================================================ */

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


            /* ============================================================
               CLEAR LOCATION
            ============================================================ */

            function clearLocationInputs() {

                setInputValue('address', '');

                setInputValue('township', '');

                setInputValue('state_region', '');

                setInputValue('latitude', '');

                setInputValue('longitude', '');

            }


            /* ============================================================
               MAP STATUS
            ============================================================ */

            function updateMapStatus(status) {

                const statusElement =
                    document.getElementById('mapStatus');

                if (!statusElement) return;


                /* --------------------------------------------------------
                   LOADING
                -------------------------------------------------------- */

                if (status === 'loading') {

                    statusElement.classList.remove('active');

                    statusElement.innerHTML = `

                <i class="fa-solid fa-spinner fa-spin"></i>

                တည်နေရာအချက်အလက်
                ရှာဖွေနေသည်...

            `;

                    return;
                }


                /* --------------------------------------------------------
                   SUCCESS
                -------------------------------------------------------- */

                if (status === true) {

                    statusElement.classList.add('active');

                    statusElement.innerHTML = `

                <i class="fa-solid fa-circle-check"></i>

                တည်နေရာ ရွေးချယ်ပြီးပါပြီ

            `;

                    return;
                }


                /* --------------------------------------------------------
                   DEFAULT
                -------------------------------------------------------- */

                statusElement.classList.remove('active');

                statusElement.innerHTML = `

            <i class="fa-solid fa-circle-info"></i>

            တည်နေရာ မရွေးချယ်ရသေးပါ

        `;
            }


            /* ============================================================
               MYANMAR LOCATION CONVERTER
            ============================================================ */

            function convertMyanmarLocation(value) {

                if (!value) return '';

                let text = value.trim();


                const replacements = {

                    /* ====================================================
                       REGIONS
                    ==================================================== */

                    'Mandalay Region': 'မန္တလေးတိုင်းဒေသကြီး',

                    'Mandalay': 'မန္တလေး',

                    'Yangon Region': 'ရန်ကုန်တိုင်းဒေသကြီး',

                    'Yangon': 'ရန်ကုန်',

                    'Naypyidaw Union Territory': 'နေပြည်တော် ပြည်ထောင်စုနယ်မြေ',

                    'Nay Pyi Taw': 'နေပြည်တော်',

                    'Naypyitaw': 'နေပြည်တော်',

                    'Sagaing Region': 'စစ်ကိုင်းတိုင်းဒေသကြီး',

                    'Magway Region': 'မကွေးတိုင်းဒေသကြီး',

                    'Bago Region': 'ပဲခူးတိုင်းဒေသကြီး',

                    'Ayeyarwady Region': 'ဧရာဝတီတိုင်းဒေသကြီး',

                    'Tanintharyi Region': 'တနင်္သာရီတိုင်းဒေသကြီး',


                    /* ====================================================
                       STATES
                    ==================================================== */

                    'Mon State': 'မွန်ပြည်နယ်',

                    'Shan State': 'ရှမ်းပြည်နယ်',

                    'Kachin State': 'ကချင်ပြည်နယ်',

                    'Kayah State': 'ကယားပြည်နယ်',

                    'Kayin State': 'ကရင်ပြည်နယ်',

                    'Rakhine State': 'ရခိုင်ပြည်နယ်',

                    'Chin State': 'ချင်းပြည်နယ်',


                    /* ====================================================
                       MANDALAY TOWNSHIPS
                    ==================================================== */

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


                    /* ====================================================
                       OTHER COMMON TERMS
                    ==================================================== */

                    'Township': 'မြို့နယ်',

                    'District': 'ခရိုင်',

                    'Village': 'ကျေးရွာ',

                    'Ward': 'ရပ်ကွက်',

                    'Street': 'လမ်း',

                    'Road': 'လမ်း'

                };


                /* --------------------------------------------------------
                   EXACT MATCH
                -------------------------------------------------------- */

                if (replacements[text]) {

                    return replacements[text];

                }


                /* --------------------------------------------------------
                   PARTIAL REPLACEMENT
                -------------------------------------------------------- */

                Object.keys(replacements).forEach(function(english) {

                    text = text.replaceAll(
                        english,
                        replacements[english]
                    );

                });


                return text;
            }


            /* ============================================================
               REVERSE GEOCODING
            ============================================================ */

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
                        await fetch(url, {

                            headers: {

                                'Accept-Language': 'my,en'

                            }

                        });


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


                    /* ====================================================
                       FULL ADDRESS
                    ==================================================== */

                    let displayAddress =
                        data.display_name || '';


                    displayAddress =
                        convertMyanmarLocation(
                            displayAddress
                        );


                    /* ====================================================
                       TOWNSHIP
                    ==================================================== */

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


                    /* ====================================================
                       STATE / REGION
                    ==================================================== */

                    let stateRegion =
                        address.state ||
                        address.region ||
                        address.province ||
                        '';


                    stateRegion =
                        convertMyanmarLocation(
                            stateRegion
                        );


                    /* ====================================================
                       SET AUTO INPUTS
                    ==================================================== */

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


                    /* ====================================================
                       POPUP
                    ==================================================== */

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

                            <i class="fa-solid fa-location-dot"></i>

                            ရွေးချယ်ထားသော
                            လုပ်ငန်းတည်နေရာ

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
                                    တိုင်းဒေသကြီး / ပြည်နယ်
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


                    /* ====================================================
                       SUCCESS
                    ==================================================== */

                    updateMapStatus(true);


                } catch (error) {

                    console.error(
                        'Location error:',
                        error
                    );


                    /* ----------------------------------------------------
                       Coordinates မပျောက်စေရန်
                    ---------------------------------------------------- */

                    setCoordinates(
                        lat,
                        lng
                    );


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


                    updateMapStatus(true);

                }

            }


            /* ============================================================
               MAP CLICK
            ============================================================ */

            map.on('click', function(e) {

                const lat =
                    e.latlng.lat;

                const lng =
                    e.latlng.lng;


                /* --------------------------------------------------------
                   REMOVE OLD MARKER
                -------------------------------------------------------- */

                if (marker) {

                    map.removeLayer(marker);

                }


                /* --------------------------------------------------------
                   CREATE NEW MARKER
                -------------------------------------------------------- */

                marker =
                    L.marker(
                        [lat, lng], {
                            icon: blueLocationIcon,

                            zIndexOffset: 1000
                        }
                    ).addTo(map);


                /* --------------------------------------------------------
                   SET COORDINATES IMMEDIATELY
                -------------------------------------------------------- */

                setCoordinates(
                    lat,
                    lng
                );


                /* --------------------------------------------------------
                   LOADING
                -------------------------------------------------------- */

                updateMapStatus(
                    'loading'
                );


                /* --------------------------------------------------------
                   REVERSE GEOCODING
                -------------------------------------------------------- */

                getAddress(
                    lat,
                    lng
                );

            });


            /* ============================================================
               OLD VALIDATION LOCATION
            ============================================================ */

            if (hasOldLocation) {

                marker =
                    L.marker(
                        [
                            parseFloat(oldLatitude),
                            parseFloat(oldLongitude)
                        ], {
                            icon: blueLocationIcon,

                            zIndexOffset: 1000
                        }
                    ).addTo(map);


                setCoordinates(
                    parseFloat(oldLatitude),
                    parseFloat(oldLongitude)
                );


                if (oldAddress) {

                    setInputValue(
                        'address',
                        oldAddress
                    );

                }


                if (oldTownship) {

                    setInputValue(
                        'township',
                        oldTownship
                    );

                }


                if (oldStateRegion) {

                    setInputValue(
                        'state_region',
                        oldStateRegion
                    );

                }


                updateMapStatus(true);

            } else {

                /* --------------------------------------------------------
                   Map မနှိပ်ရသေးပါက Empty
                -------------------------------------------------------- */

                clearLocationInputs();

                updateMapStatus(false);

            }


            /* ============================================================
               FORM VALIDATION
            ============================================================ */

            document
                .getElementById('companyRegistrationForm')
                ?.addEventListener(
                    'submit',
                    function(e) {

                        const businessName =
                            document.querySelector(
                                '[name="business_name"]'
                            )?.value.trim();

                        const licenseNo =
                            document.querySelector(
                                '[name="license_no"]'
                            )?.value.trim();

                        const phone =
                            document.querySelector(
                                '[name="phone"]'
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

                        const lat =
                            document.querySelector(
                                '[name="latitude"]'
                            )?.value.trim();

                        const lng =
                            document.querySelector(
                                '[name="longitude"]'
                            )?.value.trim();


                        /* =================================================
                           BASIC REQUIRED VALIDATION
                        ================================================= */

                        if (
                            !businessName ||
                            !licenseNo ||
                            !phone
                        ) {

                            e.preventDefault();

                            alert(
                                'ကျေးဇူးပြု၍ လုပ်ငန်းအချက်အလက်များကို ပြည့်စုံစွာ ဖြည့်သွင်းပေးပါ။'
                            );

                            return false;
                        }


                        /* =================================================
                           LOCATION REQUIRED
                        ================================================= */

                        if (
                            !address ||
                            !township ||
                            !stateRegion ||
                            !lat ||
                            !lng
                        ) {

                            e.preventDefault();

                            updateMapStatus(false);

                            alert(
                                'ကျေးဇူးပြု၍ မြေပုံပေါ်တွင် ကုမ္ပဏီတည်နေရာကို ရွေးချယ်ပေးပါ။'
                            );

                            return false;
                        }

                    }
                );


            /* ============================================================
               MAP RESIZE
            ============================================================ */

            setTimeout(function() {

                map.invalidateSize();

            }, 500);

        });
    </script>
@endsection
