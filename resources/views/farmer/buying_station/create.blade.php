@extends('farmer.layout.main')

@section('content')
    <div class="container">
        <div class="d-md-flex justify-content-between my-5">
            <div class="">
                <div class="">
                    <h3 class=" fw-bold ">အဝယ်ဒိုင်အဖြစ် မှတ်ပုံတင်နိုင်ပါသည်</h3>
                </div>
                <div class=" d-flex justify-content-start gap-2 mt-3">
                    <a href="{{ route('farmer#dashboard') }}">ပင်မစာမျက်နှာ</a>
                    <i class="fa-solid fa-arrow-right mt-1 text-primary"></i>
                    <a href="{{ route('buying_station#directPage') }}">အဝယ်ဒိုင် မှတ်ပုံတင်ခြင်း</a>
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
                        <form action="{{ route('buying_station#create') }}" method="POST">
                            @csrf

                            <div class=" my-3">
                                <label for="" class=" mb-2">အဝယ်ဒိုင်အမည်</label>
                                <input type="text" name="station_name" value="{{ old('station_name') }}"
                                    placeholder="အဝယ်ဒိုင်အမည်ထည့်ရန်"
                                    class="form-control @error('station_name')
                                    is-invalid
                                @enderror">
                                @error('station_name')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>

                            <div class=" my-3">
                                <label for="" class=" mb-2">လိုင်စင်အမှတ်</label>
                                <input type="text" name="license_no" value="{{ old('license_no') }}"
                                    placeholder="လိုင်စင်အမှတ်ထည့်ရန်"
                                    class="form-control @error('license_no')
                                    is-invalid
                                @enderror">
                                @error('license_no')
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
                                <button class=" btn btn-info rounded-5 px-3">အဝယ်ဒိုင်အဖြစ် မှတ်ပုံတင်မည်</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div> --}}

        <div class="buying-station-page">

            <div class="container-fluid py-4">

                <form action="{{ route('buying_station#create') }}" method="POST" id="buyingStationForm">

                    @csrf

                    <div class="row g-4">

                        {{-- =====================================================
                    LEFT SIDE - BASIC INFORMATION
                ====================================================== --}}
                        <div class="col-lg-5">

                            <div class="station-form-card">

                                {{-- Header --}}
                                <div class="station-form-header">

                                    <div class="station-header-icon">
                                        <i class="fa-solid fa-store"></i>
                                    </div>

                                    <div>

                                        <span class="station-small-title">
                                            <i class="fa-solid fa-user-plus"></i>
                                            အဝယ်ဒိုင်မှတ်ပုံတင်ခြင်း
                                        </span>

                                        <h4>
                                            အဝယ်ဒိုင် အချက်အလက်
                                        </h4>

                                        <p>
                                            အဝယ်ဒိုင်၏ အခြေခံအချက်အလက်များကို
                                            ဖြည့်သွင်းပေးပါ။
                                        </p>

                                    </div>

                                </div>


                                {{-- =================================================
                            STATION NAME
                        ================================================== --}}
                                <div class="station-field">

                                    <label class="station-label">

                                        <span class="station-label-icon purple">
                                            <i class="fa-solid fa-store"></i>
                                        </span>

                                        အဝယ်ဒိုင်အမည်

                                        <span class="required-star">*</span>

                                    </label>

                                    <div class="station-input-wrapper">

                                        <i class="fa-solid fa-store station-input-icon"></i>

                                        <input type="text" name="station_name" value="{{ old('station_name') }}"
                                            class="form-control station-input @error('station_name') is-invalid @enderror"
                                            placeholder="အဝယ်ဒိုင်အမည် ထည့်သွင်းပါ">

                                    </div>

                                    @error('station_name')
                                        <div class="station-error">
                                            <i class="fa-solid fa-circle-exclamation"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                {{-- =================================================
                            LICENSE NO
                        ================================================== --}}
                                <div class="station-field">

                                    <label class="station-label">

                                        <span class="station-label-icon orange">
                                            <i class="fa-solid fa-id-card"></i>
                                        </span>

                                        လိုင်စင်အမှတ်

                                        <span class="required-star">*</span>

                                    </label>

                                    <div class="station-input-wrapper">

                                        <i class="fa-solid fa-id-card station-input-icon"></i>

                                        <input type="text" name="license_no" value="{{ old('license_no') }}"
                                            class="form-control station-input @error('license_no') is-invalid @enderror"
                                            placeholder="လိုင်စင်အမှတ် ထည့်သွင်းပါ">

                                    </div>

                                    @error('license_no')
                                        <div class="station-error">
                                            <i class="fa-solid fa-circle-exclamation"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                {{-- =================================================
                            ADDRESS
                        ================================================== --}}
                                <div class="station-field">

                                    <label class="station-label">

                                        <span class="station-label-icon blue">
                                            <i class="fa-solid fa-location-dot"></i>
                                        </span>

                                        လိပ်စာ

                                        <span class="required-star">*</span>

                                        <span class="auto-badge">
                                            <i class="fa-solid fa-wand-magic-sparkles"></i>
                                            မြေပုံမှ အလိုအလျောက်
                                        </span>

                                    </label>

                                    <div class="station-input-wrapper textarea-wrapper">

                                        <i class="fa-solid fa-location-dot station-textarea-icon"></i>

                                        <textarea name="address" rows="4" readonly
                                            class="form-control station-textarea @error('address') is-invalid @enderror"
                                            placeholder="မြေပုံပေါ်တွင် တည်နေရာရွေးချယ်ပါ">{{ old('address') }}</textarea>

                                    </div>

                                    @error('address')
                                        <div class="station-error">
                                            <i class="fa-solid fa-circle-exclamation"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                {{-- =================================================
                            TOWNSHIP
                        ================================================== --}}
                                <div class="station-field">

                                    <label class="station-label">

                                        <span class="station-label-icon green">
                                            <i class="fa-solid fa-map-location-dot"></i>
                                        </span>

                                        မြို့နယ်

                                        <span class="required-star">*</span>

                                        <span class="auto-badge">
                                            Auto
                                        </span>

                                    </label>

                                    <div class="station-input-wrapper">

                                        <i class="fa-solid fa-map-location-dot station-input-icon"></i>

                                        <input type="text" name="township" value="{{ old('township') }}" readonly
                                            class="form-control station-input auto-input @error('township') is-invalid @enderror"
                                            placeholder="မြေပုံမှ အလိုအလျောက် ဖြည့်ပေးပါမည်">

                                    </div>

                                    @error('township')
                                        <div class="station-error">
                                            <i class="fa-solid fa-circle-exclamation"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                {{-- =================================================
                            STATE REGION
                        ================================================== --}}
                                <div class="station-field">

                                    <label class="station-label">

                                        <span class="station-label-icon cyan">
                                            <i class="fa-solid fa-map"></i>
                                        </span>

                                        တိုင်းဒေသကြီး / ပြည်နယ်

                                        <span class="required-star">*</span>

                                        <span class="auto-badge">
                                            Auto
                                        </span>

                                    </label>

                                    <div class="station-input-wrapper">

                                        <i class="fa-solid fa-map station-input-icon"></i>

                                        <input type="text" name="state_region" value="{{ old('state_region') }}"
                                            readonly
                                            class="form-control station-input auto-input @error('state_region') is-invalid @enderror"
                                            placeholder="မြေပုံမှ အလိုအလျောက် ဖြည့်ပေးပါမည်">

                                    </div>

                                    @error('state_region')
                                        <div class="station-error">
                                            <i class="fa-solid fa-circle-exclamation"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                {{-- =================================================
                            LATITUDE / LONGITUDE
                        ================================================== --}}
                                <div class="row g-3">

                                    <div class="col-md-6">

                                        <div class="station-field">

                                            <label class="station-label">

                                                <span class="station-label-icon red">
                                                    <i class="fa-solid fa-compass"></i>
                                                </span>

                                                Latitude

                                            </label>

                                            <div class="station-input-wrapper">

                                                <i class="fa-solid fa-location-arrow station-input-icon"></i>

                                                <input type="text" name="latitude" value="{{ old('latitude') }}"
                                                    readonly class="form-control station-input coordinate-input"
                                                    placeholder="မရွေးချယ်ရသေးပါ">

                                            </div>

                                        </div>

                                    </div>


                                    <div class="col-md-6">

                                        <div class="station-field">

                                            <label class="station-label">

                                                <span class="station-label-icon red">
                                                    <i class="fa-solid fa-compass"></i>
                                                </span>

                                                Longitude

                                            </label>

                                            <div class="station-input-wrapper">

                                                <i class="fa-solid fa-location-arrow station-input-icon"></i>

                                                <input type="text" name="longitude" value="{{ old('longitude') }}"
                                                    readonly class="form-control station-input coordinate-input"
                                                    placeholder="မရွေးချယ်ရသေးပါ">

                                            </div>

                                        </div>

                                    </div>

                                </div>


                                {{-- =================================================
                            LOCATION NOTICE
                        ================================================== --}}
                                <div class="location-required-box">

                                    <div class="location-required-icon">

                                        <i class="fa-solid fa-hand-pointer"></i>

                                    </div>

                                    <div>

                                        <strong>
                                            တည်နေရာရွေးချယ်ရန် လိုအပ်ပါသည်
                                        </strong>

                                        <p>
                                            ညာဘက်ရှိ မြေပုံပေါ်တွင်
                                            အဝယ်ဒိုင်တည်နေရာကို နှိပ်ရွေးချယ်ပါ။
                                        </p>

                                    </div>

                                </div>


                                {{-- =================================================
                            SUBMIT BUTTON
                        ================================================== --}}
                                <button type="submit" class="station-submit-btn">

                                    <span class="station-submit-icon">
                                        <i class="fa-solid fa-store"></i>
                                    </span>

                                    <span>
                                        အဝယ်ဒိုင်အဖြစ် မှတ်ပုံတင်မည်
                                    </span>

                                    <i class="fa-solid fa-arrow-right station-arrow"></i>

                                </button>

                            </div>

                        </div>


                        {{-- =====================================================
                    RIGHT SIDE - MAP
                ====================================================== --}}
                        <div class="col-lg-7">

                            <div class="station-map-card">

                                {{-- Map Header --}}
                                <div class="station-map-header">

                                    <div class="station-map-title">

                                        <div class="map-title-icon">

                                            <i class="fa-solid fa-map-location-dot"></i>

                                        </div>

                                        <div>

                                            <span>
                                                တည်နေရာရွေးချယ်ခြင်း
                                            </span>

                                            <h5>
                                                အဝယ်ဒိုင် တည်နေရာ
                                            </h5>

                                        </div>

                                    </div>


                                    <div id="mapStatus" class="map-status">

                                        <i class="fa-solid fa-circle-info"></i>

                                        တည်နေရာ မရွေးချယ်ရသေးပါ

                                    </div>

                                </div>


                                {{-- Map Instruction --}}
                                <div class="map-instruction">

                                    <div class="instruction-icon">
                                        <i class="fa-solid fa-location-dot"></i>
                                    </div>

                                    <div>

                                        <strong>
                                            မြေပုံပေါ်တွင် နှိပ်ပြီး တည်နေရာရွေးချယ်ပါ
                                        </strong>

                                        <span>
                                            တည်နေရာရွေးချယ်ပြီးပါက
                                            လိပ်စာ၊ မြို့နယ်၊ တိုင်းဒေသကြီး / ပြည်နယ်နှင့်
                                            Coordinates များကို အလိုအလျောက် ဖြည့်ပေးပါမည်။
                                        </span>

                                    </div>

                                </div>


                                {{-- Map --}}
                                <div class="map-wrapper">

                                    <div id="map"></div>

                                    <div class="map-center-hint">

                                        <i class="fa-solid fa-crosshairs"></i>

                                        <span>
                                            နှိပ်ပြီး တည်နေရာရွေးချယ်ပါ
                                        </span>

                                    </div>

                                </div>


                                {{-- Map Footer --}}
                                <div class="map-footer">

                                    <div class="map-footer-item">

                                        <i class="fa-solid fa-earth-asia"></i>

                                        <span>
                                            OpenStreetMap
                                        </span>

                                    </div>

                                    <div class="map-footer-item">

                                        <i class="fa-solid fa-location-crosshairs"></i>

                                        <span>
                                            တည်နေရာကို အလိုအလျောက် သိရှိနိုင်သည်
                                        </span>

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
        document.addEventListener('DOMContentLoaded', function() {

            // ============================================================
            // DEFAULT LOCATION - MANDALAY
            // ============================================================

            const defaultLatitude = 21.9588;
            const defaultLongitude = 96.0891;


            // ============================================================
            // OLD INPUT VALUES
            // ============================================================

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


            // ============================================================
            // CHECK OLD LOCATION
            // ============================================================

            const hasOldLocation =
                oldLatitude !== '' &&
                oldLongitude !== '' &&
                !isNaN(parseFloat(oldLatitude)) &&
                !isNaN(parseFloat(oldLongitude));


            // ============================================================
            // INITIAL MAP LOCATION
            // ============================================================

            const latitude =
                hasOldLocation ?
                parseFloat(oldLatitude) :
                defaultLatitude;

            const longitude =
                hasOldLocation ?
                parseFloat(oldLongitude) :
                defaultLongitude;


            // ============================================================
            // CREATE MAP
            // ============================================================

            const map = L.map('map').setView(
                [latitude, longitude],
                hasOldLocation ? 17 : 13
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
            // SET INPUT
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
            // CLEAR LOCATION DATA
            // ============================================================

            function clearLocationInputs() {

                setInputValue('address', '');
                setInputValue('township', '');
                setInputValue('state_region', '');
                setInputValue('latitude', '');
                setInputValue('longitude', '');

            }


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
            // MYANMAR LOCATION CONVERTER
            // ============================================================

            function convertMyanmarLocation(value) {

                if (!value) return '';

                let text = value.trim();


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


                    // ====================================================
                    // SUCCESS
                    // ====================================================

                    updateMapStatus(true);


                } catch (error) {

                    console.error(
                        'Location error:',
                        error
                    );


                    // Coordinates ကိုတော့ မပျောက်စေဘူး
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
                // CREATE MARKER
                // --------------------------------------------------------

                marker =
                    L.marker(
                        [lat, lng], {
                            icon: blueLocationIcon,

                            zIndexOffset: 1000
                        }
                    ).addTo(map);


                // --------------------------------------------------------
                // SET COORDINATES IMMEDIATELY
                // --------------------------------------------------------

                setCoordinates(
                    lat,
                    lng
                );


                // --------------------------------------------------------
                // LOADING
                // --------------------------------------------------------

                updateMapStatus(
                    'loading'
                );


                // --------------------------------------------------------
                // REVERSE GEOCODING
                // --------------------------------------------------------

                getAddress(
                    lat,
                    lng
                );

            });


            // ============================================================
            // OLD VALIDATION LOCATION
            // ============================================================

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

                // Map မနှိပ်ရသေးရင် input တွေကို empty ထား
                clearLocationInputs();

                updateMapStatus(false);

            }


            // ============================================================
            // FORM VALIDATION
            // ============================================================

            document
                .getElementById('buyingStationForm')
                ?.addEventListener('submit', function(e) {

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


                    // ====================================================
                    // LOCATION REQUIRED
                    // ====================================================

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
                            'ကျေးဇူးပြု၍ မြေပုံပေါ်တွင် အဝယ်ဒိုင်တည်နေရာကို ရွေးချယ်ပေးပါ။'
                        );


                        return false;
                    }

                });


            // ============================================================
            // MAP RESIZE
            // ============================================================

            setTimeout(function() {

                map.invalidateSize();

            }, 500);

        });
    </script>
@endsection
