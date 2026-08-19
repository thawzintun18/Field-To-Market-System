@extends('farmer.layout.main')

@section('content')
    <div class="container">
        <div class="d-md-flex justify-content-between my-5">
            <div class="">
                <div class="">
                    <h3 class=" fw-bold ">ယာဉ်မောင်းသူအဖြစ် မှတ်ပုံတင်နိုင်ပါသည်</h3>
                </div>
                <div class=" d-flex justify-content-start gap-2 mt-3">
                    <a href="{{ route('farmer#dashboard') }}">ပင်မစာမျက်နှာ</a>
                    <i class="fa-solid fa-arrow-right mt-1 text-primary"></i>
                    <a href="{{ route('driver#directPage') }}">ယာဉ်မောင်းသူ မှတ်ပုံတင်ခြင်း</a>
                </div>
            </div>
            <div class=" d-flex justify-content-end mt-1">
                <div class=""><a href="{{ route('farmer#dashboard') }}"
                        class=" btn btn-success rounded-5 px-3">နောက်သို့</a></div>
            </div>
        </div>

        <div class="row my-3">
            <div class="col-md-6 offset-md-3">
                <div class="card ">
                    <div class="card-body">
                        <form action="{{ route('driver#create') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <!-- Personal Information -->
                            <h5 class="text-success mb-3">ကိုယ်ရေးအချက်အလက်</h5>

                            <div class="row">

                                {{-- Phone Number --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">ဖုန်းနံပါတ်</label>

                                    <input type="text" name="phone" value="{{ old('phone') }}"
                                        class="form-control @error('phone') is-invalid @enderror"
                                        placeholder="ဖုန်းနံပါတ် ထည့်သွင်းပါ">

                                    @error('phone')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>


                                {{-- Date of Birth --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">မွေးသက္ကရာဇ်</label>

                                    <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}"
                                        class="form-control @error('date_of_birth') is-invalid @enderror">

                                    @error('date_of_birth')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>


                                {{-- Gender --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">လိင်</label>

                                    <select name="gender" class="form-select @error('gender') is-invalid @enderror">

                                        <option value="">လိင် ရွေးချယ်ပါ</option>

                                        <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>
                                            အမျိုးသား
                                        </option>

                                        <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>
                                            အမျိုးသမီး
                                        </option>

                                    </select>

                                    @error('gender')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>


                                {{-- NRC --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">မှတ်ပုံတင်အမှတ်</label>

                                    <input type="text" name="nrc" value="{{ old('nrc') }}"
                                        class="form-control @error('nrc') is-invalid @enderror"
                                        placeholder="မှတ်ပုံတင်အမှတ် ထည့်သွင်းပါ">

                                    @error('nrc')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>


                                {{-- Address --}}
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">လိပ်စာ</label>

                                    <textarea name="address" rows="3" class="form-control @error('address') is-invalid @enderror"
                                        placeholder="လိပ်စာ ထည့်သွင်းပါ">{{ old('address') }}</textarea>

                                    @error('address')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                {{-- Township --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">မြို့နယ်</label>

                                    <input type="text" name="township" value="{{ old('township') }}"
                                        class="form-control @error('township') is-invalid @enderror"
                                        placeholder="မြို့နယ် ထည့်သွင်းပါ">

                                    @error('township')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                {{-- State / Region --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">ပြည်နယ် / တိုင်းဒေသကြီး</label>

                                    <input type="text" name="state_region" value="{{ old('state_region') }}"
                                        class="form-control @error('state_region') is-invalid @enderror"
                                        placeholder="ပြည်နယ် / တိုင်းဒေသကြီး ထည့်သွင်းပါ">

                                    @error('state_region')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                {{-- Latitude --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">လတ္တီတွဒ် (Latitude)</label>

                                    <input type="text" name="latitude" id="latitude" value="{{ old('latitude') }}"
                                        class="form-control @error('latitude') is-invalid @enderror"
                                        placeholder="မြေပုံပေါ်မှ နေရာရွေးချယ်ပါ" readonly>

                                    @error('latitude')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                {{-- Longitude --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">လောင်ဂျီတွဒ် (Longitude)</label>

                                    <input type="text" name="longitude" id="longitude" value="{{ old('longitude') }}"
                                        class="form-control @error('longitude') is-invalid @enderror"
                                        placeholder="မြေပုံပေါ်မှ နေရာရွေးချယ်ပါ" readonly>

                                    @error('longitude')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="col-md-12 mb-3">

                                    <label class="form-label">
                                        တည်နေရာရွေးချယ်ရန်
                                    </label>

                                    <div id="map"
                                        style="
                                                width: 100%;
                                                height: 400px;
                                                border-radius: 10px;
                                                border: 1px solid #ddd;
                                            ">
                                    </div>

                                    <small class="text-muted">
                                        မြေပုံပေါ်တွင် သက်ဆိုင်ရာနေရာကို နှိပ်ပြီး တည်နေရာရွေးချယ်ပါ။
                                    </small>

                                </div>

                            </div>

                            <hr>


                            <!-- Driver Information -->
                            <h5 class="text-success mb-3">ယာဉ်မောင်းအချက်အလက်</h5>

                            <div class="row">

                                {{-- Driving License Number --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">ယာဉ်မောင်းလိုင်စင်အမှတ်</label>

                                    <input type="text" name="license_number" value="{{ old('license_number') }}"
                                        class="form-control @error('license_number') is-invalid @enderror"
                                        placeholder="ယာဉ်မောင်းလိုင်စင်အမှတ် ထည့်သွင်းပါ">

                                    @error('license_number')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>


                                {{-- License Expiry Date --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">လိုင်စင်သက်တမ်းကုန်ဆုံးရက်</label>

                                    <input type="date" name="license_expiry" value="{{ old('license_expiry') }}"
                                        class="form-control @error('license_expiry') is-invalid @enderror">

                                    @error('license_expiry')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>


                                {{-- Driving Experience --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">ယာဉ်မောင်းအတွေ့အကြုံ (နှစ်)</label>

                                    <input type="number" name="experience" value="{{ old('experience') }}"
                                        class="form-control @error('experience') is-invalid @enderror"
                                        placeholder="ယာဉ်မောင်းအတွေ့အကြုံ နှစ်အရေအတွက် ထည့်သွင်းပါ" min="0">

                                    @error('experience')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                            </div>

                            <hr>


                            <div class="d-flex justify-content-center my-3">
                                <img src="" id="output" class="rounded" style="display: none;"
                                    width="230px" height="200px" alt="">
                            </div>


                            <!-- Vehicle Information -->
                            <h5 class="text-success mb-3">ယာဉ်အချက်အလက်</h5>

                            <div class="row">

                                {{-- Vehicle Photo --}}
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">ယာဉ်ဓာတ်ပုံ</label>

                                    <input type="file" name="vehicle_image" accept="image/*"
                                        class="form-control @error('vehicle_image') is-invalid @enderror"
                                        onchange="loadFile(event)">

                                    @error('vehicle_image')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>


                                {{-- Vehicle Type --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">ယာဉ်အမျိုးအစား</label>

                                    <select name="vehicle_type"
                                        class="form-select @error('vehicle_type') is-invalid @enderror">

                                        <option value="">ယာဉ်အမျိုးအစား ရွေးချယ်ပါ</option>

                                        <option value="Pickup" {{ old('vehicle_type') == 'Pickup' ? 'selected' : '' }}>
                                            Pickup
                                        </option>

                                        <option value="Truck (6 Wheels)"
                                            {{ old('vehicle_type') == 'Truck (6 Wheels)' ? 'selected' : '' }}>
                                            Truck (၆ ဘီး)
                                        </option>

                                        <option value="Truck (10 Wheels)"
                                            {{ old('vehicle_type') == 'Truck (10 Wheels)' ? 'selected' : '' }}>
                                            Truck (၁၀ ဘီး)
                                        </option>

                                        <option value="Truck (12 Wheels)"
                                            {{ old('vehicle_type') == 'Truck (12 Wheels)' ? 'selected' : '' }}>
                                            Truck (၁၂ ဘီး)
                                        </option>

                                        <option value="Tractor" {{ old('vehicle_type') == 'Tractor' ? 'selected' : '' }}>
                                            Tractor
                                        </option>

                                    </select>

                                    @error('vehicle_type')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>


                                {{-- Vehicle Number --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">ယာဉ်နံပါတ်</label>

                                    <input type="text" name="vehicle_number" value="{{ old('vehicle_number') }}"
                                        class="form-control @error('vehicle_number') is-invalid @enderror"
                                        placeholder="ယာဉ်နံပါတ် ထည့်သွင်းပါ">

                                    @error('vehicle_number')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>


                                {{-- Vehicle Brand --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">ယာဉ်အမှတ်တံဆိပ်</label>

                                    <input type="text" name="vehicle_brand" value="{{ old('vehicle_brand') }}"
                                        class="form-control @error('vehicle_brand') is-invalid @enderror"
                                        placeholder="ယာဉ်အမှတ်တံဆိပ် ထည့်သွင်းပါ">

                                    @error('vehicle_brand')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>


                                {{-- Vehicle Model --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">ယာဉ်မော်ဒယ်</label>

                                    <input type="text" name="vehicle_model" value="{{ old('vehicle_model') }}"
                                        class="form-control @error('vehicle_model') is-invalid @enderror"
                                        placeholder="ယာဉ်မော်ဒယ် ထည့်သွင်းပါ">

                                    @error('vehicle_model')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>


                                {{-- Load Capacity --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">အများဆုံး သယ်ဆောင်နိုင်သော ဝန်ပမာဏ (တန်)</label>

                                    <input type="number" name="capacity" value="{{ old('capacity') }}"
                                        class="form-control @error('capacity') is-invalid @enderror"
                                        placeholder="သယ်ဆောင်နိုင်သော ဝန်ပမာဏ ထည့်သွင်းပါ" min="1" step="0.01">

                                    @error('capacity')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>


                                {{-- Fuel Type --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">လောင်စာဆီအမျိုးအစား</label>

                                    <select name="fuelType" class="form-select @error('fuelType') is-invalid @enderror">

                                        <option value="">လောင်စာဆီအမျိုးအစား ရွေးချယ်ပါ</option>

                                        <option value="Diesel" {{ old('fuelType') == 'Diesel' ? 'selected' : '' }}>
                                            Diesel
                                        </option>

                                        <option value="Petrol" {{ old('fuelType') == 'Petrol' ? 'selected' : '' }}>
                                            Petrol
                                        </option>

                                    </select>

                                    @error('fuelType')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>


                                {{-- Fuel Consumption --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">
                                        လောင်စာဆီသုံးစွဲမှု (ကီလိုမီတာ / လီတာ)
                                    </label>

                                    <input type="text" name="fuelConsumption" value="{{ old('fuelConsumption') }}"
                                        class="form-control @error('fuelConsumption') is-invalid @enderror"
                                        placeholder="လောင်စာဆီသုံးစွဲမှု ထည့်သွင်းပါ">

                                    @error('fuelConsumption')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                            </div>


                            <div class="card-footer text-end">
                                <button class="btn btn-success px-5">
                                    စာရင်းသွင်းမည်
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('JS-content')
    <script>
        // ============================================================
        // Default Location - Mandalay
        // ============================================================

        const defaultLatitude = 21.9588;
        const defaultLongitude = 96.0891;


        // ============================================================
        // Old Latitude / Longitude
        // ============================================================

        const oldLatitude = "{{ old('latitude') }}";
        const oldLongitude = "{{ old('longitude') }}";


        const latitude = oldLatitude ?
            parseFloat(oldLatitude) :
            defaultLatitude;

        const longitude = oldLongitude ?
            parseFloat(oldLongitude) :
            defaultLongitude;


        // ============================================================
        // Create Map
        // ============================================================

        const map = L.map('map').setView(
            [latitude, longitude],
            13
        );


        // ============================================================
        // OpenStreetMap Tile Layer
        // ============================================================

        L.tileLayer(
            'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }
        ).addTo(map);


        // ============================================================
        // Marker
        // ============================================================

        let marker = null;


        // ============================================================
        // If Old Location Exists
        // ============================================================

        if (
            oldLatitude &&
            oldLongitude &&
            !isNaN(latitude) &&
            !isNaN(longitude)
        ) {

            marker = L.marker([
                latitude,
                longitude
            ]).addTo(map);

        }


        // ============================================================
        // Map Click
        // ============================================================

        map.on('click', function(e) {

            const lat = e.latlng.lat;
            const lng = e.latlng.lng;


            // --------------------------------------------------------
            // Remove Old Marker
            // --------------------------------------------------------

            if (marker) {

                map.removeLayer(marker);

            }


            // --------------------------------------------------------
            // Create New Marker
            // --------------------------------------------------------

            marker = L.marker([
                lat,
                lng
            ]).addTo(map);


            // --------------------------------------------------------
            // Set Latitude
            // --------------------------------------------------------

            document.getElementById('latitude').value =
                lat.toFixed(7);


            // --------------------------------------------------------
            // Set Longitude
            // --------------------------------------------------------

            document.getElementById('longitude').value =
                lng.toFixed(7);


            // --------------------------------------------------------
            // Reverse Geocoding
            // --------------------------------------------------------

            getAddress(lat, lng);

        });


        // ============================================================
        // Reverse Geocoding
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

                        // Myanmar Language
                        'Accept-Language': 'my'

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

                    console.log('Nominatim:', data);


                    const address =
                        data.address || {};


                    // ====================================================
                    // Full Address
                    // ====================================================

                    const displayAddress =
                        data.display_name || '';


                    document.querySelector(
                        '[name="address"]'
                    ).value = displayAddress;


                    // ====================================================
                    // Township
                    // ====================================================

                    const township =
                        address.city_district ||
                        address.town ||
                        address.municipality ||
                        address.suburb ||
                        address.village ||
                        '';


                    document.querySelector(
                        '[name="township"]'
                    ).value = township;


                    // ====================================================
                    // State / Region
                    // ====================================================

                    const stateRegion =
                        address.state ||
                        address.region ||
                        address.province ||
                        '';


                    document.querySelector(
                        '[name="state_region"]'
                    ).value = stateRegion;


                    // ====================================================
                    // Marker Popup
                    // ====================================================

                    marker
                        .bindPopup(`
                    <div>
                        <strong>ဂိုဒေါင်တည်နေရာ</strong>
                        <hr class="my-2">

                        <div>
                            <strong>မြို့နယ်:</strong>
                            ${township || '-'}
                        </div>

                        <div>
                            <strong>တိုင်း / ပြည်နယ်:</strong>
                            ${stateRegion || '-'}
                        </div>

                        <div class="mt-2">
                            <strong>Latitude:</strong>
                            ${lat.toFixed(7)}
                        </div>

                        <div>
                            <strong>Longitude:</strong>
                            ${lng.toFixed(7)}
                        </div>
                    </div>
                `)
                        .openPopup();


                })

                .catch(error => {

                    console.error(
                        'Location error:',
                        error
                    );

                });

        }
    </script>
@endsection
