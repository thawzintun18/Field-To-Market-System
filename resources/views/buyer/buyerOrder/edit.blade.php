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


        <div class="row">

            <div class="col-md-6 offset-md-3">

                <div class="card">

                    <div class="card-body">

                        <form action="{{ route('buyer-order#update', $buyerOrders->id) }}" method="POST">

                            @csrf


                            {{-- Batch --}}
                            <input type="hidden" name="batch_ id" value="{{ old('batch_id', $buyerOrders->batch_id) }}">


                            {{-- Crop --}}
                            <div class="form-group">

                                <label class="form-label">
                                    သီးနှံအမျိုးအစား
                                </label>

                                <select name="crop_id" class="form-select @error('crop_id') is-invalid @enderror">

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

                                @error('crop_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- Quantity --}}
                            <div class="form-group">

                                <label class="form-label">
                                    လိုအပ်သော အရေအတွက်
                                </label>

                                <input type="text" name="quantity_required"
                                    value="{{ old('quantity_required', $buyerOrders->quantity_required) }}"
                                    class="form-control @error('quantity_required') is-invalid @enderror"
                                    placeholder="လိုအပ်သော အရေအတွက်ထည့်ရန်">

                                @error('quantity_required')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- Expected Price --}}
                            <div class="form-group">

                                <label class="form-label">
                                    မျှော်မှန်းဈေးနှုန်း(တစ်ယူနစ်ဈေးနှုန်း)
                                </label>

                                <input type="text" name="expected_price_range"
                                    value="{{ old('expected_price_range', $buyerOrders->expected_price_range) }}"
                                    class="form-control @error('expected_price_range') is-invalid @enderror"
                                    placeholder="မျှော်မှန်းဈေးနှုန်းထည့်ရန်">

                                @error('expected_price_range')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- Unit --}}
                            <div class="form-group">

                                <label class="form-label">
                                    အလေးချိန်ယူနစ်
                                </label>

                                <select name="unit" class="form-select @error('unit') is-invalid @enderror">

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

                                    <option value="kg" {{ old('unit', $buyerOrders->unit) == 'kg' ? 'selected' : '' }}>

                                        ကီလိုဂရမ်

                                    </option>

                                    <option value="ton"
                                        {{ old('unit', $buyerOrders->unit) == 'ton' ? 'selected' : '' }}>

                                        တန်

                                    </option>

                                </select>

                                @error('unit')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- Grade --}}
                            <div class="form-group">

                                <label class="form-label">
                                    လိုအပ်သော အရည်အသွေးသတ်မှတ်ချက်
                                </label>

                                <select name="grade_name" class="form-select @error('grade_name') is-invalid @enderror">

                                    <option value="">
                                        အရည်အသွေးအဆင့်ရွေးချယ်ပါ
                                    </option>

                                    <option value="A"
                                        {{ old('grade_name', $buyerOrders->quality_requirement) == 'A' ? 'selected' : '' }}>

                                        Grade A

                                    </option>

                                    <option value="B"
                                        {{ old('grade_name', $buyerOrders->quality_requirement) == 'B' ? 'selected' : '' }}>

                                        Grade B

                                    </option>

                                    <option value="C"
                                        {{ old('grade_name', $buyerOrders->quality_requirement) == 'C' ? 'selected' : '' }}>

                                        Grade C

                                    </option>

                                </select>

                                @error('grade_name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- Address --}}
                            <div class="form-group mb-3">

                                <label class="form-label fw-semibold">
                                    လိပ်စာ
                                </label>

                                <textarea name="address" id="address" class="form-control @error('address') is-invalid @enderror" rows="3"
                                    readonly placeholder="Map ပေါ်မှာ နေရာရွေးပါ">{{ old('address', $buyerOrder->address) }}</textarea>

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
                                    value="{{ old('township', $buyerOrder->township) }}" readonly
                                    placeholder="Map မှ အလိုအလျောက် ဖြည့်ပေးပါမည်">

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
                                    value="{{ old('state_region', $buyerOrder->state_region) }}" readonly
                                    placeholder="Map မှ အလိုအလျောက် ဖြည့်ပေးပါမည်">

                                @error('state_region')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- Map --}}
                            <div class="mb-3">

                                <label class="form-label fw-semibold">
                                    Map မှ ပို့ဆောင်မည့်နေရာရွေးပါ
                                </label>

                                <div id="map" style="height:400px; width:100%; border-radius:10px;">
                                </div>

                            </div>


                            {{-- Latitude / Longitude --}}
                            <div class="row">

                                <div class="col-md-6">

                                    <label class="form-label">
                                        Latitude
                                    </label>

                                    <input type="text" name="latitude" id="latitude"
                                        value="{{ old('latitude', $buyerOrders->latitude) }}" class="form-control"
                                        readonly>

                                </div>


                                <div class="col-md-6">

                                    <label class="form-label">
                                        Longitude
                                    </label>

                                    <input type="text" name="longitude" id="longitude"
                                        value="{{ old('longitude', $buyerOrders->longitude) }}" class="form-control"
                                        readonly>

                                </div>

                            </div>


                            {{-- Needed Date --}}
                            <div class="form-group mt-3">

                                <label class="form-label">
                                    လိုအပ်သည့် နေ့ရက်
                                </label>

                                <input type="date" name="needed_by_date"
                                    value="{{ old('needed_by_date', $buyerOrders->needed_by_date) }}"
                                    class="form-control @error('needed_by_date') is-invalid @enderror">

                                @error('needed_by_date')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <button type="submit" class="btn btn-gradient-primary btn-rounded w-100 py-3">

                                ဝယ်ယူအော်ဒါ ပြင်ဆင်မည်

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection
@section('JS-content')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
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
    </script>
@endsection
