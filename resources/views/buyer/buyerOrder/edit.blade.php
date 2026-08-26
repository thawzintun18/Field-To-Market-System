@extends('buyer.layout.main')

@section('content')
    <div class="container">

        <div class="page-header">

            <h3 class="page-title">
                ဝယ်ယူအော်ဒါ ပြင်ဆင်ခြင်း
            </h3>

            <nav aria-label="breadcrumb">

                <ol class="breadcrumb">

                    <li class="breadcrumb-item">
                        <a href="{{ route('buyer#dashboard') }}" class="text-decoration-none">
                            ပင်မစာမျက်နှာ
                        </a>
                    </li>

                    <li class="breadcrumb-item">
                        <a href="{{ route('buyer-order#list') }}" class="text-decoration-none">
                            ဝယ်ယူအော်ဒါစာရင်း
                        </a>
                    </li>

                    <li class="breadcrumb-item active" aria-current="page">

                        ဝယ်ယူအော်ဒါ ပြင်ဆင်ခြင်း

                    </li>

                </ol>

            </nav>

        </div>

        <hr>


        <div class="buyer-order-edit-wrapper">

            <div class="row justify-content-center">

                <div class="col-xl-8 col-lg-9 col-md-11">

                    <div class="order-edit-card">

                        {{-- Card Header --}}
                        <div class="order-card-header">

                            <div class="header-icon">
                                <i class="mdi mdi-map-marker-radius"></i>
                            </div>

                            <div>
                                <h4 class="mb-1">
                                    ဝယ်ယူအော်ဒါ ပြင်ဆင်ခြင်း
                                </h4>

                                <p class="mb-0">
                                    အော်ဒါအချက်အလက်နှင့် ပို့ဆောင်မည့်နေရာကို ပြင်ဆင်နိုင်ပါသည်
                                </p>
                            </div>

                        </div>


                        <div class="order-card-body">

                            <form action="{{ route('buyer-order#update', $buyerOrders->id) }}" method="POST">

                                @csrf


                                {{-- Batch --}}
                                <input type="hidden" name="batch_id" value="{{ old('batch_id', $buyerOrders->batch_id) }}">


                                {{-- Crop --}}
                                <div class="modern-form-group">

                                    <label class="modern-label">
                                        <i class="mdi mdi-sprout"></i>
                                        သီးနှံအမျိုးအစား
                                    </label>

                                    <div class="input-icon-wrapper">

                                        {{-- <i class="mdi mdi-leaf input-icon "></i> --}}

                                        <select name="crop_id"
                                            class="form-select modern-input @error('crop_id') is-invalid @enderror"
                                            @if ($is_needed_date_expired) disabled @endif>

                                            <option value="">
                                                သီးနှံအမျိုးအစားရွေးချယ်ပါ
                                            </option>

                                            @foreach ($crop_name as $item)
                                                <option value="{{ $item->crop_id }}"
                                                    {{ old('crop_id', $buyerOrders->crop_id) == $item->crop_id ? 'selected' : '' }}>

                                                    {{ $item->crop_name }}

                                                </option>
                                            @endforeach

                                        </select>

                                    </div>

                                    @error('crop_id')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                {{-- Quantity --}}
                                <div class="modern-form-group">

                                    <label class="modern-label">
                                        <i class="mdi mdi-scale"></i>
                                        လိုအပ်သော အရေအတွက်
                                    </label>

                                    <div class="input-icon-wrapper">

                                        <i class="mdi mdi-counter input-icon"></i>

                                        <input type="text" name="quantity_required"
                                            value="{{ old('quantity_required', $buyerOrders->quantity_required) }}"
                                            class="form-control modern-input @error('quantity_required') is-invalid @enderror"
                                            placeholder="လိုအပ်သော အရေအတွက်ထည့်ရန်"
                                            @if ($is_needed_date_expired) disabled @endif>

                                    </div>

                                    @error('quantity_required')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                {{-- Expected Price --}}
                                <div class="modern-form-group">

                                    <label class="modern-label">
                                        <i class="mdi mdi-cash-multiple"></i>
                                        မျှော်မှန်းဈေးနှုန်း
                                    </label>

                                    <div class="input-icon-wrapper">

                                        <i class="mdi mdi-cash input-icon"></i>

                                        <input type="text" name="expected_price_range"
                                            value="{{ old('expected_price_range', $buyerOrders->expected_price_range) }}"
                                            class="form-control modern-input @error('expected_price_range') is-invalid @enderror"
                                            placeholder="တစ်ယူနစ်ဈေးနှုန်းထည့်ရန်"
                                            @if ($is_needed_date_expired) disabled @endif>

                                    </div>

                                    @error('expected_price_range')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                {{-- Unit --}}
                                <div class="modern-form-group">

                                    <label class="modern-label">
                                        <i class="mdi mdi-weight-kilogram"></i>
                                        အလေးချိန်ယူနစ်
                                    </label>

                                    <div class="input-icon-wrapper">

                                        {{-- <i class="mdi mdi-scale-balance input-icon"></i> --}}

                                        <select name="unit"
                                            class="form-select modern-input @error('unit') is-invalid @enderror"
                                            @if ($is_needed_date_expired) disabled @endif>

                                            <option value="">
                                                ယူနစ် ရွေးချယ်ပါ
                                            </option>

                                            <option value="basket"
                                                {{ old('unit', $buyerOrders->unit) == 'basket' ? 'selected' : '' }}>
                                                တင်း
                                            </option>

                                            <option value="viss"
                                                {{ old('unit', $buyerOrders->unit) == 'viss' ? 'selected' : '' }}>
                                                ပိဿာ
                                            </option>

                                            <option value="kg"
                                                {{ old('unit', $buyerOrders->unit) == 'kg' ? 'selected' : '' }}>
                                                ကီလိုဂရမ်
                                            </option>

                                            <option value="ton"
                                                {{ old('unit', $buyerOrders->unit) == 'ton' ? 'selected' : '' }}>
                                                တန်
                                            </option>

                                        </select>

                                    </div>

                                    @error('unit')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                {{-- Grade --}}
                                <div class="modern-form-group">

                                    <label class="modern-label">
                                        <i class="mdi mdi-star-circle"></i>
                                        လိုအပ်သော အရည်အသွေးသတ်မှတ်ချက်
                                    </label>

                                    <div class="input-icon-wrapper">

                                        {{-- <i class="mdi mdi-star-outline input-icon"></i> --}}

                                        <select name="quality_requirement"
                                            class="form-select modern-input @error('quality_requirement') is-invalid @enderror"
                                            @if ($is_needed_date_expired) disabled @endif>

                                            <option value="">
                                                အရည်အသွေးအဆင့်ရွေးချယ်ပါ
                                            </option>

                                            <option value="A"
                                                {{ old('quality_requirement', $buyerOrders->quality_requirement) == 'A' ? 'selected' : '' }}>
                                                Grade A
                                            </option>

                                            <option value="B"
                                                {{ old('quality_requirement', $buyerOrders->quality_requirement) == 'B' ? 'selected' : '' }}>
                                                Grade B
                                            </option>

                                            <option value="C"
                                                {{ old('quality_requirement', $buyerOrders->quality_requirement) == 'C' ? 'selected' : '' }}>
                                                Grade C
                                            </option>

                                        </select>

                                    </div>

                                    @error('quality_requirement')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                {{-- Location Section --}}
                                <div class="location-section">

                                    <div class="location-section-header">

                                        <div class="location-title-icon">
                                            <i class="mdi mdi-map-marker"></i>
                                        </div>

                                        <div>
                                            <h5>
                                                ပို့ဆောင်မည့်နေရာ
                                            </h5>

                                            <small>
                                                Map ပေါ်တွင် နေရာရွေးချယ်ပါ
                                            </small>
                                        </div>

                                    </div>


                                    {{-- Address --}}
                                    <div class="modern-form-group">

                                        <label class="modern-label">
                                            <i class="mdi mdi-home-map-marker"></i>
                                            လိပ်စာ
                                        </label>

                                        <div class="input-icon-wrapper textarea-wrapper">

                                            <i class="mdi mdi-map-marker-path input-icon"></i>

                                            <textarea name="address" id="address"
                                                class="form-control modern-input modern-textarea @error('address') is-invalid @enderror" rows="3" readonly
                                                placeholder="Map ပေါ်မှာ နေရာရွေးပါ" @if ($is_needed_date_expired) disabled @endif>{{ old('address', $buyerOrders->address) }}</textarea>

                                        </div>

                                        @error('address')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>


                                    {{-- Township --}}
                                    <div class="modern-form-group">

                                        <label class="modern-label">
                                            <i class="mdi mdi-city"></i>
                                            မြို့နယ်
                                        </label>

                                        <div class="input-icon-wrapper">

                                            <i class="mdi mdi-city-variant-outline input-icon"></i>

                                            <input type="text" name="township" id="township"
                                                value="{{ old('township', $buyerOrders->township) }}"
                                                class="form-control modern-input @error('township') is-invalid @enderror"
                                                readonly placeholder="Map မှ အလိုအလျောက် ဖြည့်ပေးပါမည်"
                                                @if ($is_needed_date_expired) disabled @endif>

                                        </div>

                                        @error('township')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>


                                    {{-- State / Region --}}
                                    <div class="modern-form-group">

                                        <label class="modern-label">
                                            <i class="mdi mdi-map"></i>
                                            ပြည်နယ် / တိုင်းဒေသကြီး
                                        </label>

                                        <div class="input-icon-wrapper">

                                            <i class="mdi mdi-map-outline input-icon"></i>

                                            <input type="text" name="state_region" id="state_region"
                                                value="{{ old('state_region', $buyerOrders->state_region) }}"
                                                class="form-control modern-input @error('state_region') is-invalid @enderror"
                                                readonly placeholder="Map မှ အလိုအလျောက် ဖြည့်ပေးပါမည်"
                                                @if ($is_needed_date_expired) disabled @endif>

                                        </div>

                                        @error('state_region')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>


                                    {{-- Map --}}
                                    @if (!$is_needed_date_expired)
                                        <div class="map-wrapper">

                                            <div class="map-header">

                                                <div>
                                                    <i class="mdi mdi-map-search"></i>

                                                    <span>
                                                        Map မှ ပို့ဆောင်မည့်နေရာရွေးပါ
                                                    </span>
                                                </div>

                                                <span class="map-badge">
                                                    <i class="mdi mdi-cursor-pointer"></i>
                                                    Click / Drag
                                                </span>

                                            </div>


                                            <div id="map"></div>


                                            <div id="map-status" class="map-status">

                                                <i class="mdi mdi-loading mdi-spin"></i>

                                                <span>
                                                    Location ပြင်ဆင်နေပါသည်...
                                                </span>

                                            </div>

                                        </div>
                                    @endif



                                    {{-- Coordinates --}}
                                    <div class="coordinate-row">

                                        <div class="coordinate-card">

                                            <div class="coordinate-icon">
                                                <i class="mdi mdi-latitude"></i>
                                            </div>

                                            <div class="coordinate-content">

                                                <label>
                                                    Latitude
                                                </label>

                                                <input type="text" name="latitude" id="latitude"
                                                    value="{{ old('latitude', $buyerOrders->latitude) }}"
                                                    class="form-control coordinate-input" readonly
                                                    @if ($is_needed_date_expired) disabled @endif>

                                            </div>

                                        </div>


                                        <div class="coordinate-card">

                                            <div class="coordinate-icon">
                                                <i class="mdi mdi-longitude"></i>
                                            </div>

                                            <div class="coordinate-content">

                                                <label>
                                                    Longitude
                                                </label>

                                                <input type="text" name="longitude" id="longitude"
                                                    value="{{ old('longitude', $buyerOrders->longitude) }}"
                                                    class="form-control coordinate-input" readonly
                                                    @if ($is_needed_date_expired) disabled @endif>

                                            </div>

                                        </div>

                                    </div>

                                </div>


                                {{-- Needed Date --}}
                                <div class="modern-form-group mt-4">

                                    <label class="modern-label">
                                        <i class="mdi mdi-calendar-clock"></i>
                                        လိုအပ်သည့် နေ့ရက်
                                    </label>

                                    <div class="input-icon-wrapper">

                                        <i class="mdi mdi-calendar input-icon"></i>

                                        <input type="date" name="needed_by_date"
                                            value="{{ old('needed_by_date', $buyerOrders->needed_by_date) }}"
                                            class="form-control modern-input @error('needed_by_date') is-invalid @enderror">

                                    </div>

                                    @error('needed_by_date')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                {{-- Submit --}}
                                <button type="submit" class="update-order-btn">

                                    <span>
                                        <i class="mdi mdi-content-save-edit"></i>
                                    </span>

                                    <strong>
                                        ဝယ်ယူအော်ဒါ ပြင်ဆင်မည်
                                    </strong>

                                    <i class="mdi mdi-arrow-right"></i>

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection
@section('JS-content')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    {{-- <script>
        document.addEventListener('DOMContentLoaded', function() {

            // Existing coordinate
            let lat = @json($buyerOrders->latitude);
            let lng = @json($buyerOrders->longitude);


            // Database မှာ coordinate မရှိသေးရင် default location
            lat = lat ? parseFloat(lat) : 20.7892;
            lng = lng ? parseFloat(lng) : 97.0370;


            console.log('Latitude:', lat);
            console.log('Longitude:', lng);


            // Map
            const map = L.map('map').setView(
                [lat, lng],
                13
            );


            // OpenStreetMap
            L.tileLayer(
                'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors'
                }
            ).addTo(map);


            // Existing marker
            let marker = L.marker(
                [lat, lng], {
                    draggable: true
                }
            ).addTo(map);


            // Map click
            map.on('click', function(e) {

                const newLat =
                    e.latlng.lat;

                const newLng =
                    e.latlng.lng;


                marker.setLatLng([
                    newLat,
                    newLng
                ]);


                updateLocation(
                    newLat,
                    newLng
                );

            });


            // Marker drag
            marker.on('dragend', function() {

                const position =
                    marker.getLatLng();


                updateLocation(
                    position.lat,
                    position.lng
                );

            });


            function updateLocation(lat, lng) {

                document.getElementById(
                        'latitude'
                    ).value =
                    lat.toFixed(8);


                document.getElementById(
                        'longitude'
                    ).value =
                    lng.toFixed(8);


                getAddress(
                    lat,
                    lng
                );

            }


            function getAddress(lat, lng) {

                const location =
                    document.getElementById(
                        'delivery_location'
                    );


                location.value =
                    'Address ရှာနေပါသည်...';


                fetch(
                        'https://nominatim.openstreetmap.org/reverse' +
                        '?format=json' +
                        '&lat=' + lat +
                        '&lon=' + lng +
                        '&zoom=18' +
                        '&addressdetails=1'
                    )
                    .then(response => {

                        if (!response.ok) {

                            throw new Error(
                                'Address request failed'
                            );

                        }

                        return response.json();

                    })
                    .then(data => {

                        if (data.display_name) {

                            location.value =
                                data.display_name;

                        } else {

                            location.value =
                                'Address မတွေ့ပါ';

                        }

                    })
                    .catch(error => {

                        console.error(error);

                        location.value =
                            'Address ရယူ၍မရပါ';

                    });

            }


            // Map size ပြန်တွက်
            setTimeout(function() {

                map.invalidateSize();

            }, 300);

        });
    </script> --}}

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            /* =========================================================
               Existing Database Location
               ========================================================= */

            let lat = @json($buyerOrders->latitude);
            let lng = @json($buyerOrders->longitude);


            /*
             * Database မှာ coordinate ရှိရင် အဲဒီ location ကိုသုံးမယ်
             * မရှိရင် default location သုံးမယ်
             */

            lat = (
                    lat !== null &&
                    lat !== '' &&
                    lat !== undefined
                ) ?
                parseFloat(lat) :
                20.7892;


            lng = (
                    lng !== null &&
                    lng !== '' &&
                    lng !== undefined
                ) ?
                parseFloat(lng) :
                97.0370;


            console.log('Initial Latitude:', lat);
            console.log('Initial Longitude:', lng);


            /* =========================================================
               Elements
               ========================================================= */

            const latitudeInput =
                document.getElementById('latitude');

            const longitudeInput =
                document.getElementById('longitude');

            const addressInput =
                document.getElementById('address');

            const townshipInput =
                document.getElementById('township');

            const stateRegionInput =
                document.getElementById('state_region');

            const mapStatus =
                document.getElementById('map-status');


            /* =========================================================
               Map
               ========================================================= */

            const map =
                L.map('map').setView(
                    [lat, lng],
                    16
                );


            /* =========================================================
               OpenStreetMap
               ========================================================= */

            L.tileLayer(
                'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors',

                    maxZoom: 19
                }
            ).addTo(map);


            /* =========================================================
               Existing Marker
               ========================================================= */

            let marker =
                L.marker(
                    [lat, lng], {
                        draggable: true
                    }
                ).addTo(map);


            /* =========================================================
               Initial Location
               IMPORTANT
               Database location ရှိပြီးသားဖြစ်လို့
               Page load မှာ Reverse Geocoding ခေါ်မယ်
               ========================================================= */

            updateLocation(
                lat,
                lng,
                true
            );


            /* =========================================================
               Map Click
               ========================================================= */

            map.on('click', function(e) {

                const newLat =
                    e.latlng.lat;

                const newLng =
                    e.latlng.lng;


                marker.setLatLng([
                    newLat,
                    newLng
                ]);


                updateLocation(
                    newLat,
                    newLng,
                    false
                );

            });


            /* =========================================================
               Marker Drag
               ========================================================= */

            marker.on(
                'dragend',
                function() {

                    const position =
                        marker.getLatLng();


                    updateLocation(
                        position.lat,
                        position.lng,
                        false
                    );

                }
            );


            /* =========================================================
               Update Location
               ========================================================= */

            function updateLocation(
                lat,
                lng,
                isInitial = false
            ) {

                /* -----------------------------------------
                   Coordinate
                   ----------------------------------------- */

                latitudeInput.value =
                    lat.toFixed(8);


                longitudeInput.value =
                    lng.toFixed(8);


                console.log(
                    'Selected Latitude:',
                    lat
                );


                console.log(
                    'Selected Longitude:',
                    lng
                );


                /* -----------------------------------------
                   Loading Status
                   ----------------------------------------- */

                showMapStatus(
                    'loading',
                    'Address / မြို့နယ် / တိုင်းဒေသကြီး ရှာနေပါသည်...'
                );


                /* -----------------------------------------
                   Reverse Geocoding
                   ----------------------------------------- */

                getAddress(
                    lat,
                    lng
                );

            }


            /* =========================================================
               Reverse Geocoding
               ========================================================= */

            function getAddress(lat, lng) {

                const url =
                    'https://nominatim.openstreetmap.org/reverse' +
                    '?format=json' +
                    '&lat=' + encodeURIComponent(lat) +
                    '&lon=' + encodeURIComponent(lng) +
                    '&zoom=18' +
                    '&addressdetails=1';


                fetch(
                        url, {
                            method: 'GET',

                            headers: {
                                'Accept-Language': 'my,en',
                                'Accept': 'application/json'
                            }
                        }
                    )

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
                            'Nominatim Response:',
                            data
                        );


                        /* =================================================
                           Address Object
                           ================================================= */

                        const address =
                            data.address || {};


                        /* =================================================
                           Full Address
                           ================================================= */

                        let fullAddress =
                            data.display_name || '';


                        /* =================================================
                           Township
                           =================================================

                           Nominatim မှာ မြို့နယ်ကို
                           township / town / city_district
                           စသဖြင့် ပြန်လာနိုင်တာကြောင့်
                           fallback အနေနဲ့ စစ်ထားပါတယ်။
                        */

                        let township =
                            address.township ||
                            address.city_district ||
                            address.suburb ||
                            address.town ||
                            address.city ||
                            '';


                        /* =================================================
                           State / Region
                           ================================================= */

                        let stateRegion =
                            address.state ||
                            address.region ||
                            '';


                        /* =================================================
                           Myanmar Location Translation
                           ================================================= */

                        fullAddress =
                            convertMyanmarLocation(
                                fullAddress
                            );


                        township =
                            convertMyanmarLocation(
                                township
                            );


                        stateRegion =
                            convertMyanmarLocation(
                                stateRegion
                            );


                        /* =================================================
                           Set Form Values
                           ================================================= */

                        addressInput.value =
                            fullAddress ||
                            'လိပ်စာ မတွေ့ပါ';


                        townshipInput.value =
                            township ||
                            'မြို့နယ် မတွေ့ပါ';


                        stateRegionInput.value =
                            stateRegion ||
                            'တိုင်းဒေသကြီး / ပြည်နယ် မတွေ့ပါ';


                        /* =================================================
                           Success
                           ================================================= */

                        showMapStatus(
                            'success',
                            'Location အချက်အလက်များ အောင်မြင်စွာ ဖြည့်ပြီးပါပြီ'
                        );


                        console.log(
                            'Address:',
                            fullAddress
                        );


                        console.log(
                            'Township:',
                            township
                        );


                        console.log(
                            'State / Region:',
                            stateRegion
                        );

                    })

                    .catch(error => {

                        console.error(
                            'Reverse Geocoding Error:',
                            error
                        );


                        addressInput.value =
                            'Address ရယူ၍မရပါ';


                        townshipInput.value =
                            'မြို့နယ် ရယူ၍မရပါ';


                        stateRegionInput.value =
                            'တိုင်းဒေသကြီး / ပြည်နယ် ရယူ၍မရပါ';


                        showMapStatus(
                            'error',
                            'Location အချက်အလက် ရယူ၍မရပါ'
                        );

                    });

            }


            /* =========================================================
               Myanmar Location Conversion
               ========================================================= */

            function convertMyanmarLocation(value) {

                if (!value) {
                    return '';
                }


                const locations = {

                    'Mandalay Region': 'မန္တလေးတိုင်းဒေသကြီး',

                    'Yangon Region': 'ရန်ကုန်တိုင်းဒေသကြီး',

                    'Sagaing Region': 'စစ်ကိုင်းတိုင်းဒေသကြီး',

                    'Magway Region': 'မကွေးတိုင်းဒေသကြီး',

                    'Bago Region': 'ပဲခူးတိုင်းဒေသကြီး',

                    'Ayeyarwady Region': 'ဧရာဝတီတိုင်းဒေသကြီး',

                    'Tanintharyi Region': 'တနင်္သာရီတိုင်းဒေသကြီး',

                    'Shan State': 'ရှမ်းပြည်နယ်',

                    'Kachin State': 'ကချင်ပြည်နယ်',

                    'Kayah State': 'ကယားပြည်နယ်',

                    'Kayin State': 'ကရင်ပြည်နယ်',

                    'Chin State': 'ချင်းပြည်နယ်',

                    'Mon State': 'မွန်ပြည်နယ်',

                    'Rakhine State': 'ရခိုင်ပြည်နယ်',

                    'Naypyidaw Union Territory': 'နေပြည်တော်',

                    'Naypyidaw': 'နေပြည်တော်',

                    'Mandalay': 'မန္တလေး',

                    'Yangon': 'ရန်ကုန်',

                    'Sagaing': 'စစ်ကိုင်း',

                    'Magway': 'မကွေး',

                    'Bago': 'ပဲခူး'

                };


                let result = value;


                Object.keys(locations).forEach(
                    function(english) {

                        result =
                            result.replaceAll(
                                english,
                                locations[english]
                            );

                    }
                );


                return result;

            }


            /* =========================================================
               Map Status
               ========================================================= */

            function showMapStatus(
                type,
                message
            ) {

                if (!mapStatus) {
                    return;
                }


                mapStatus.classList.remove(
                    'success',
                    'error'
                );


                const icon =
                    mapStatus.querySelector('i');


                const text =
                    mapStatus.querySelector('span');


                if (type === 'loading') {

                    if (icon) {

                        icon.className =
                            'mdi mdi-loading mdi-spin';

                    }

                }


                if (type === 'success') {

                    mapStatus.classList.add(
                        'success'
                    );


                    if (icon) {

                        icon.className =
                            'mdi mdi-check-circle';

                    }

                }


                if (type === 'error') {

                    mapStatus.classList.add(
                        'error'
                    );


                    if (icon) {

                        icon.className =
                            'mdi mdi-alert-circle';

                    }

                }


                if (text) {

                    text.textContent =
                        message;

                }

            }


            /* =========================================================
               Map Size
               ========================================================= */

            setTimeout(
                function() {

                    map.invalidateSize();

                },
                500
            );

        });
    </script>
@endsection
