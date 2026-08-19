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

        <div class="row">
            <div class="col-md-6 offset-md-3 ">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('buyer-order#create') }}" method="POST">
                            @csrf

                            <input type="hidden" name="broker_id" value="{{ $broker_id }}">
                            <input type="hidden" name="batch_id" value="{{ $batch_id }}">
                            <div class="form-group">
                                <label for="exampleInputUsername1">သီးနှံအမျိုးအစား</label>
                                <select name="crop_id"
                                    class=" form-select @error('crop_id')
                                    is-invalid
                                @enderror"
                                    id="">
                                    <option value="">သီးနှံအမျိုးအစားရွေးချယ်ပါ</option>
                                    @foreach ($crop_name as $item)
                                        <option value="{{ $item->crop_id }}"
                                            {{ old('crop_id') == $item->crop_id ? 'selected' : '' }}>{{ $item->crop_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('crop_id')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="exampleInputUsername1">လိုအပ်သော အရေအတွက်</label>
                                <input type="text" name="quantity_required" value="{{ old('quantity_required') }}"
                                    class="form-control @error('quantity_required')
                                    is-invalid
                                @enderror"
                                    id="exampleInputUsername1" placeholder="လိုအပ်သော အရေအတွက်ထည့်ရန်">
                                @error('quantity_required')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="exampleInputUsername1">မျှော်မှန်းဈေးနှုန်း(တစ်ယူနစ်ဈေးနှုန်း)</label>
                                <input type="text" name="expected_price_range" value="{{ old('expected_price_range') }}"
                                    class="form-control @error('expected_price_range')
                                    is-invalid
                                @enderror"
                                    id="exampleInputUsername1" placeholder="မျှော်မှန်းဈေးနှုန်းထည့်ရန်">
                                @error('expected_price_range')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="exampleInputUsername1">အလေးချိန်ယူနစ်</label>
                                <select name="unit"
                                    class=" form-select @error('unit')
                                        is-invalid
                                    @enderror"
                                    id="">
                                    <option value="">ယူနစ် ရွေးချယ်ပါ</option>
                                    <option value="basket" {{ old('unit') == 'basket' ? 'selected' : '' }}>တင်း</option>
                                    <option value="viss" {{ old('unit') == 'viss' ? 'selected' : '' }}>ပိဿာ</option>
                                    <option value="kg" {{ old('unit') == 'kg' ? 'selected' : '' }}>ကီလိုဂရမ်</option>
                                    <option value="ton" {{ old('unit') == 'ton' ? 'selected' : '' }}>တန်</option>
                                </select>
                                @error('unit')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="exampleInputUsername1">လိုအပ်သော အရည်အသွေးသတ်မှတ်ချက်</label>
                                <select name="quality_requirement" id="quality_requirement"
                                    class="form-select form-control @error('quality_requirement')
                                    is-invalid
                                @enderror"
                                    id="floatingSelect7" aria-label="Floating label select example">
                                    <option value="">အရည်အသွေးအဆင့်ရွေးချယ်ပါ</option>
                                    <option value="A" {{ old('quality_requirement') == 'A' ? 'selected' : '' }}>Grade
                                        A
                                    </option>
                                    <option value="B" {{ old('quality_requirement') == 'B' ? 'selected' : '' }}>Grade
                                        B
                                    </option>
                                    <option value="C" {{ old('quality_requirement') == 'C' ? 'selected' : '' }}>Grade
                                        C
                                    </option>
                                </select>
                                @error('quality_requirement')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>

                            {{-- Address --}}
                            <div class="form-group mb-3">

                                <label class="form-label fw-semibold">
                                    လိပ်စာ
                                </label>

                                <textarea name="address" id="address" class="form-control @error('address') is-invalid @enderror" rows="3"
                                    readonly placeholder="Map ပေါ်မှာ နေရာရွေးပါ">{{ old('address') }}</textarea>

                                @error('address')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>
                            {{-- Township --}}
                            <div class="form-group mb-3">

                                <label class="form-label fw-semibold">
                                    မြို့နယ်
                                </label>

                                <input type="text" name="township" id="township"
                                    class="form-control @error('township') is-invalid @enderror"
                                    value="{{ old('township') }}" readonly placeholder="Map မှ အလိုအလျောက် ဖြည့်ပေးပါမည်">

                                @error('township')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>
                            {{-- State / Region --}}
                            <div class="form-group mb-3">

                                <label class="form-label fw-semibold">
                                    ပြည်နယ် / တိုင်းဒေသကြီး
                                </label>

                                <input type="text" name="state_region" id="state_region"
                                    class="form-control @error('state_region') is-invalid @enderror"
                                    value="{{ old('state_region') }}" readonly
                                    placeholder="Map မှ အလိုအလျောက် ဖြည့်ပေးပါမည်">

                                @error('state_region')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Map မှ ပို့ဆောင်မည့်နေရာရွေးပါ
                                </label>
                                <div id="map" style="height:400px; width:100%; border-radius:10px;">
                                </div>
                            </div>

                            <div class="row">

                                <div class="col-md-6">
                                    <label class="form-label">
                                        Latitude
                                    </label>

                                    <input type="text" name="latitude" id="latitude" class="form-control" readonly>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        Longitude
                                    </label>

                                    <input type="text" name="longitude" id="longitude" class="form-control" readonly>
                                </div>

                            </div>



                            <div class="form-group">
                                <label for="exampleInputUsername1">လိုအပ်သည့် နေ့ရက်</label>
                                <input type="date" name="needed_by_date" value="needed_by_date"
                                    class="form-control @error('needed_by_date')
                                    is-invalid
                                @enderror"
                                    id="exampleInputUsername1" placeholder="လိုအပ်သည့် နေ့ရက်ထည့်ရန်">
                                @error('needed_by_date')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>

                            <button class="btn btn-gradient-primary btn-rounded w-100 py-3">ဝယ်ယူအော်ဒါတင်မည်</button>

                        </form>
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
