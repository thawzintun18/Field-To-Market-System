@extends('buyer.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <h3 class="page-title"> ဝယ်ယူအော်ဒါတင်ရန် </h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('buyer#dashboard') }}"
                            class=" text-decoration-none">ပင်မစာမျက်နှာ</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('buyer-order#brokerList') }}"
                            class=" text-decoration-none">အဝယ်ဒိုင်စာရင်း</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('buyer-order#warehouseList', $warehouse_id) }}"
                            class=" text-decoration-none">ဂိုဒေါင်စာရင်း</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('buyer-order#batchList', $warehouse_id) }}"
                            class=" text-decoration-none">Batch စာရင်း</a></li>
                    <li class="breadcrumb-item active" aria-current="page">ဝယ်ယူအော်ဒါတင်ရန်</li>
                </ol>
            </nav>
        </div>
        <hr>




        <div class="buyer-order-wrapper">

            <div class="row">

                <div class="col-md-6 offset-md-3">

                    <div class="card buyer-order-card">

                        {{-- ==========================================
                     HEADER
                =========================================== --}}

                        <div class="buyer-order-header">

                            <div class="buyer-order-header-icon">

                                <i class="fa-solid fa-cart-shopping"></i>

                            </div>

                            <h3>
                                ဝယ်ယူအော်ဒါတင်ရန်
                            </h3>

                            <p>
                                လိုအပ်သော သီးနှံနှင့် ပို့ဆောင်မည့်အချက်အလက်များ ဖြည့်သွင်းပါ
                            </p>

                        </div>


                        <div class="card-body buyer-order-body">

                            <form action="{{ route('buyer-order#create') }}" method="POST">

                                @csrf


                                <input type="hidden" name="broker_id" value="{{ $broker_id }}">

                                <input type="hidden" name="batch_id" value="{{ $batch_id }}">


                                @if (Auth::user()->phone == null &&
                                        Auth::user()->address == null &&
                                        Auth::user()->township == null &&
                                        Auth::user()->state_region == null)
                                    <div class="profile-complete-alert">

                                        <div class="profile-alert-icon">
                                            <i class="mdi mdi-account-edit-outline"></i>
                                        </div>

                                        <div class="profile-alert-content">

                                            <span class="profile-alert-badge">
                                                <i class="mdi mdi-information-outline"></i>
                                                ကိုယ်ရေးအချက်အလက်
                                            </span>

                                            <h5>
                                                ကိုယ်ရေးအချက်အလက်များကို ပြည့်စုံအောင် ဖြည့်ပေးပါ
                                            </h5>

                                            <p>
                                                အော်ဒါတင်ခြင်းနှင့် စနစ်၏ဝန်ဆောင်မှုများကို
                                                အပြည့်အဝအသုံးပြုနိုင်ရန် ကိုယ်ရေးအချက်အလက်များကို
                                                ဦးစွာဖြည့်သွင်းပေးပါ။
                                            </p>

                                            <a href="{{ route('BuyerProfile#edit') }}" class="profile-complete-btn">

                                                <i class="mdi mdi-account-edit"></i>

                                                <span>
                                                    ကိုယ်ရေးအချက်အလက် ဖြည့်ရန်
                                                </span>

                                                <i class="mdi mdi-arrow-right"></i>

                                            </a>

                                        </div>

                                        <div class="profile-alert-decoration decoration-one"></div>
                                        <div class="profile-alert-decoration decoration-two"></div>

                                    </div>
                                @endif

                                {{-- ==========================================
                             CROP
                        =========================================== --}}

                                <div class="form-group buyer-order-field">

                                    <label for="exampleInputUsername1" class="buyer-order-label">

                                        <i class="fa-solid fa-seedling"></i>

                                        သီးနှံအမျိုးအစား

                                    </label>

                                    <select name="crop_id"
                                        class="form-select buyer-order-select @error('crop_id') is-invalid @enderror"
                                        id=""
                                        @if (Auth::user()->phone == null &&
                                                Auth::user()->address == null &&
                                                Auth::user()->township == null &&
                                                Auth::user()->state_region == null) @disabled(true) @endif>

                                        <option value="">
                                            သီးနှံအမျိုးအစားရွေးချယ်ပါ
                                        </option>

                                        @foreach ($crop_name as $item)
                                            <option value="{{ $item->crop_id }}"
                                                {{ old('crop_id') == $item->crop_id ? 'selected' : '' }}>

                                                {{ $item->crop_name }}

                                            </option>
                                        @endforeach

                                    </select>

                                    @error('crop_id')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                {{-- ==========================================
                             QUANTITY
                        =========================================== --}}

                                <div class="form-group buyer-order-field">

                                    <label for="exampleInputUsername1" class="buyer-order-label">

                                        <i class="fa-solid fa-boxes-stacked"></i>

                                        လိုအပ်သော အရေအတွက်

                                    </label>

                                    <input type="text" name="quantity_required" value="{{ old('quantity_required') }}"
                                        class="form-control buyer-order-input @error('quantity_required') is-invalid @enderror"
                                        id="exampleInputUsername1" placeholder="လိုအပ်သော အရေအတွက်ထည့်ရန်"
                                        @if (Auth::user()->phone == null &&
                                                Auth::user()->address == null &&
                                                Auth::user()->township == null &&
                                                Auth::user()->state_region == null) @disabled(true) @endif>

                                    @error('quantity_required')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                {{-- ==========================================
                             EXPECTED PRICE
                        =========================================== --}}

                                <div class="form-group buyer-order-field">

                                    <label for="exampleInputUsername1" class="buyer-order-label">

                                        <i class="fa-solid fa-money-bill-wave"></i>

                                        မျှော်မှန်းဈေးနှုန်း(တစ်ယူနစ်ဈေးနှုန်း)

                                    </label>

                                    <input type="text" name="expected_price_range"
                                        value="{{ old('expected_price_range') }}"
                                        class="form-control buyer-order-input @error('expected_price_range') is-invalid @enderror"
                                        id="exampleInputUsername1" placeholder="မျှော်မှန်းဈေးနှုန်းထည့်ရန်"
                                        @if (Auth::user()->phone == null &&
                                                Auth::user()->address == null &&
                                                Auth::user()->township == null &&
                                                Auth::user()->state_region == null) @disabled(true) @endif>

                                    @error('expected_price_range')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                {{-- ==========================================
                             UNIT
                        =========================================== --}}

                                <div class="form-group buyer-order-field">

                                    <label for="exampleInputUsername1" class="buyer-order-label">

                                        <i class="fa-solid fa-scale-balanced"></i>

                                        အလေးချိန်ယူနစ်

                                    </label>

                                    <select name="unit"
                                        class="form-select buyer-order-select @error('unit') is-invalid @enderror"
                                        id=""
                                        @if (Auth::user()->phone == null &&
                                                Auth::user()->address == null &&
                                                Auth::user()->township == null &&
                                                Auth::user()->state_region == null) @disabled(true) @endif>

                                        <option value="">
                                            ယူနစ် ရွေးချယ်ပါ
                                        </option>

                                        <option value="basket" {{ old('unit') == 'basket' ? 'selected' : '' }}>
                                            တင်း
                                        </option>

                                        <option value="viss" {{ old('unit') == 'viss' ? 'selected' : '' }}>
                                            ပိဿာ
                                        </option>

                                        <option value="kg" {{ old('unit') == 'kg' ? 'selected' : '' }}>
                                            ကီလိုဂရမ်
                                        </option>

                                        <option value="ton" {{ old('unit') == 'ton' ? 'selected' : '' }}>
                                            တန်
                                        </option>

                                    </select>

                                    @error('unit')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                {{-- ==========================================
                             QUALITY
                        =========================================== --}}

                                <div class="form-group buyer-order-field">

                                    <label for="quality_requirement" class="buyer-order-label">

                                        <i class="fa-solid fa-ranking-star"></i>

                                        လိုအပ်သော အရည်အသွေးသတ်မှတ်ချက်

                                    </label>

                                    <select name="quality_requirement" id="quality_requirement"
                                        class="form-select form-control buyer-order-select @error('quality_requirement') is-invalid @enderror"
                                        id="floatingSelect7" aria-label="Floating label select example"
                                        @if (Auth::user()->phone == null &&
                                                Auth::user()->address == null &&
                                                Auth::user()->township == null &&
                                                Auth::user()->state_region == null) @disabled(true) @endif>

                                        <option value="">
                                            အရည်အသွေးအဆင့်ရွေးချယ်ပါ
                                        </option>

                                        <option value="A" {{ old('quality_requirement') == 'A' ? 'selected' : '' }}>
                                            Grade A
                                        </option>

                                        <option value="B" {{ old('quality_requirement') == 'B' ? 'selected' : '' }}>
                                            Grade B
                                        </option>

                                        <option value="C" {{ old('quality_requirement') == 'C' ? 'selected' : '' }}>
                                            Grade C
                                        </option>

                                    </select>

                                    @error('quality_requirement')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                {{-- ==========================================
                             ADDRESS
                        =========================================== --}}

                                <div class="form-group buyer-order-field">

                                    <label class="buyer-order-label">

                                        <i class="fa-solid fa-location-dot"></i>

                                        လိပ်စာ

                                    </label>

                                    <textarea name="address" id="address"
                                        class="form-control buyer-order-textarea @error('address') is-invalid @enderror" rows="3" readonly
                                        placeholder="Map ပေါ်မှာ နေရာရွေးပါ">{{ old('address') }}</textarea>

                                    @error('address')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                {{-- ==========================================
                             TOWNSHIP
                        =========================================== --}}

                                <div class="form-group buyer-order-field">

                                    <label class="buyer-order-label">

                                        <i class="fa-solid fa-city"></i>

                                        မြို့နယ်

                                    </label>

                                    <input type="text" name="township" id="township"
                                        class="form-control buyer-order-input @error('township') is-invalid @enderror"
                                        value="{{ old('township') }}" readonly
                                        placeholder="Map မှ အလိုအလျောက် ဖြည့်ပေးပါမည်">

                                    @error('township')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                {{-- ==========================================
                             STATE / REGION
                        =========================================== --}}

                                <div class="form-group buyer-order-field">

                                    <label class="buyer-order-label">

                                        <i class="fa-solid fa-map"></i>

                                        ပြည်နယ် / တိုင်းဒေသကြီး

                                    </label>

                                    <input type="text" name="state_region" id="state_region"
                                        class="form-control buyer-order-input @error('state_region') is-invalid @enderror"
                                        value="{{ old('state_region') }}" readonly
                                        placeholder="Map မှ အလိုအလျောက် ဖြည့်ပေးပါမည်">

                                    @error('state_region')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                {{-- ==========================================
                             MAP
                        =========================================== --}}

                                <div class="buyer-map-section mb-4">

                                    <div class="buyer-map-title">

                                        <i class="fa-solid fa-map-location-dot"></i>

                                        <span>
                                            Map မှ ပို့ဆောင်မည့်နေရာရွေးပါ
                                        </span>

                                    </div>

                                    <div id="map"></div>


                                    {{-- Coordinates --}}

                                    <div class="row g-3 buyer-coordinate-box">

                                        <div class="col-md-6">

                                            <label class="buyer-coordinate-label">

                                                <i class="fa-solid fa-location-crosshairs"></i>

                                                Latitude

                                            </label>

                                            <input type="text" name="latitude" id="latitude"
                                                class="form-control buyer-order-input" readonly>

                                        </div>


                                        <div class="col-md-6">

                                            <label class="buyer-coordinate-label">

                                                <i class="fa-solid fa-location-crosshairs"></i>

                                                Longitude

                                            </label>

                                            <input type="text" name="longitude" id="longitude"
                                                class="form-control buyer-order-input" readonly>

                                        </div>

                                    </div>

                                </div>


                                {{-- ==========================================
                             NEEDED DATE
                        =========================================== --}}

                                <div class="form-group buyer-order-field">

                                    <label for="exampleInputUsername1" class="buyer-order-label">

                                        <i class="fa-solid fa-calendar-days"></i>

                                        လိုအပ်သည့် နေ့ရက်

                                    </label>

                                    <div class="buyer-date-wrapper">

                                        <input type="date" name="needed_by_date" value="needed_by_date"
                                            class="form-control buyer-order-input @error('needed_by_date') is-invalid @enderror"
                                            id="exampleInputUsername1" placeholder="လိုအပ်သည့် နေ့ရက်ထည့်ရန်">

                                    </div>

                                    @error('needed_by_date')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                {{-- ==========================================
                             SUBMIT
                        =========================================== --}}

                                <div class="buyer-submit-wrapper">

                                    <button class="btn buyer-submit-btn" type="submit">

                                        <i class="fa-solid fa-cart-plus me-2"></i>

                                        ဝယ်ယူအော်ဒါတင်မည်

                                    </button>

                                </div>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>
@endsection

@section('JS-content')
    {{-- Leaflet JS --}}
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            /*
            |--------------------------------------------------------------------------
            | Default Map Location - Mandalay
            |--------------------------------------------------------------------------
            */

            const defaultLatitude = 21.9588;
            const defaultLongitude = 96.0891;


            /*
            |--------------------------------------------------------------------------
            | Create Map
            |--------------------------------------------------------------------------
            */

            const map = L.map('map').setView(
                [defaultLatitude, defaultLongitude],
                13
            );


            /*
            |--------------------------------------------------------------------------
            | OpenStreetMap Tile
            |--------------------------------------------------------------------------
            */

            L.tileLayer(
                'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors'
                }
            ).addTo(map);


            /*
            |--------------------------------------------------------------------------
            | Marker
            |--------------------------------------------------------------------------
            */

            let marker = null;


            /*
            |--------------------------------------------------------------------------
            | Map Click
            |--------------------------------------------------------------------------
            */

            map.on('click', function(e) {

                const lat = e.latlng.lat;
                const lng = e.latlng.lng;


                /*
                |--------------------------------------------------------------------------
                | Create Marker
                |--------------------------------------------------------------------------
                */

                if (marker === null) {

                    marker = L.marker(
                        [lat, lng], {
                            draggable: true
                        }
                    ).addTo(map);


                    /*
                    |--------------------------------------------------------------------------
                    | Marker Drag
                    |--------------------------------------------------------------------------
                    */

                    marker.on(
                        'dragend',
                        function() {

                            const position =
                                marker.getLatLng();


                            updateLocation(
                                position.lat,
                                position.lng
                            );

                        }
                    );

                } else {

                    /*
                    |--------------------------------------------------------------------------
                    | Move Existing Marker
                    |--------------------------------------------------------------------------
                    */

                    marker.setLatLng([
                        lat,
                        lng
                    ]);

                }


                /*
                |--------------------------------------------------------------------------
                | Update Location
                |--------------------------------------------------------------------------
                */

                updateLocation(
                    lat,
                    lng
                );

            });


            /*
            |--------------------------------------------------------------------------
            | Update Location
            |--------------------------------------------------------------------------
            */

            function updateLocation(lat, lng) {

                /*
                |--------------------------------------------------------------------------
                | Latitude
                |--------------------------------------------------------------------------
                */

                document.getElementById(
                    'latitude'
                ).value = lat.toFixed(8);


                /*
                |--------------------------------------------------------------------------
                | Longitude
                |--------------------------------------------------------------------------
                */

                document.getElementById(
                    'longitude'
                ).value = lng.toFixed(8);


                /*
                |--------------------------------------------------------------------------
                | Reverse Geocoding
                |--------------------------------------------------------------------------
                */

                getAddress(
                    lat,
                    lng
                );

            }


            /*
            |--------------------------------------------------------------------------
            | Reverse Geocoding
            |--------------------------------------------------------------------------
            */

            function getAddress(lat, lng) {

                const addressInput =
                    document.getElementById('address');

                const townshipInput =
                    document.getElementById('township');

                const stateRegionInput =
                    document.getElementById('state_region');


                /*
                |--------------------------------------------------------------------------
                | Loading Text
                |--------------------------------------------------------------------------
                */

                addressInput.value =
                    'လိပ်စာ ရှာနေပါသည်...';

                townshipInput.value =
                    'မြို့နယ် ရှာနေပါသည်...';

                stateRegionInput.value =
                    'ပြည်နယ် / တိုင်းဒေသကြီး ရှာနေပါသည်...';


                /*
                |--------------------------------------------------------------------------
                | Nominatim API
                |--------------------------------------------------------------------------
                */

                const url =
                    'https://nominatim.openstreetmap.org/reverse' +
                    '?format=json' +
                    '&lat=' + lat +
                    '&lon=' + lng +
                    '&zoom=18' +
                    '&addressdetails=1' +
                    '&accept-language=my';


                fetch(url, {
                        headers: {
                            'Accept': 'application/json'
                        }
                    })

                    .then(response => {

                        if (!response.ok) {

                            throw new Error(
                                'Address request failed'
                            );

                        }

                        return response.json();

                    })

                    .then(data => {

                        console.log(
                            'Nominatim Result:',
                            data
                        );


                        /*
                        |--------------------------------------------------------------------------
                        | Address Data
                        |--------------------------------------------------------------------------
                        */

                        const addressData =
                            data.address || {};


                        /*
                        |--------------------------------------------------------------------------
                        | Full Address
                        |--------------------------------------------------------------------------
                        */

                        let fullAddress =
                            data.display_name || '';


                        /*
                        |--------------------------------------------------------------------------
                        | Local Address
                        |--------------------------------------------------------------------------
                        |
                        | house_number
                        | road
                        | village
                        | neighbourhood
                        |
                        */

                        const houseNumber =
                            addressData.house_number || '';

                        const road =
                            addressData.road || '';

                        const village =
                            addressData.village || '';

                        const neighbourhood =
                            addressData.neighbourhood || '';

                        const suburb =
                            addressData.suburb || '';


                        let localAddress = '';


                        /*
                        |--------------------------------------------------------------------------
                        | House Number
                        |--------------------------------------------------------------------------
                        */

                        if (houseNumber) {

                            localAddress +=
                                houseNumber + ' ';

                        }


                        /*
                        |--------------------------------------------------------------------------
                        | Road
                        |--------------------------------------------------------------------------
                        */

                        if (road) {

                            localAddress += road;

                        }

                        /*
                        |--------------------------------------------------------------------------
                        | Village
                        |--------------------------------------------------------------------------
                        */
                        else if (village) {

                            localAddress += village;

                        }

                        /*
                        |--------------------------------------------------------------------------
                        | Neighbourhood
                        |--------------------------------------------------------------------------
                        */
                        else if (neighbourhood) {

                            localAddress +=
                                neighbourhood;

                        }

                        /*
                        |--------------------------------------------------------------------------
                        | Suburb
                        |--------------------------------------------------------------------------
                        */
                        else if (suburb) {

                            localAddress += suburb;

                        }


                        /*
                        |--------------------------------------------------------------------------
                        | Fallback
                        |--------------------------------------------------------------------------
                        */

                        if (!localAddress) {

                            localAddress =
                                fullAddress;

                        }


                        /*
                        |--------------------------------------------------------------------------
                        | Set Address
                        |--------------------------------------------------------------------------
                        */

                        addressInput.value =
                            localAddress;


                        /*
                        |--------------------------------------------------------------------------
                        | Township
                        |--------------------------------------------------------------------------
                        |
                        | OSM data မှာ field name မတူနိုင်တဲ့အတွက်
                        | fallback အဆင့်ဆင့်ထားထားတယ်
                        |
                        */

                        const township =
                            addressData.township ||
                            addressData.town ||
                            addressData.city_district ||
                            addressData.suburb ||
                            '';


                        townshipInput.value =
                            township;


                        /*
                        |--------------------------------------------------------------------------
                        | State / Region
                        |--------------------------------------------------------------------------
                        */

                        const stateRegion =
                            addressData.state ||
                            addressData.region ||
                            addressData.province ||
                            '';


                        stateRegionInput.value =
                            stateRegion;


                        /*
                        |--------------------------------------------------------------------------
                        | If Nothing Found
                        |--------------------------------------------------------------------------
                        */

                        if (!fullAddress) {

                            addressInput.value =
                                'လိပ်စာ မတွေ့ပါ';

                        }

                    })

                    .catch(error => {

                        console.error(
                            'Reverse Geocoding Error:',
                            error
                        );


                        addressInput.value =
                            'လိပ်စာ ရယူ၍မရပါ';

                        townshipInput.value = '';

                        stateRegionInput.value = '';

                    });

            }

        });
    </script>
@endsection
