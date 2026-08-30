@extends('broker.layout.main')

@section('content')
    <div class="container">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center my-4">

            <div>
                <h3 class="fw-bold mb-1">
                    ဂိုဒေါင်စာရင်း
                </h3>

                <p class="text-muted mb-0">
                    ဂိုဒေါင်များကို စီမံခန့်ခွဲနိုင်ပါသည်။
                </p>
            </div>

            <a href="{{ route('broker#brokerDashboard') }}" class="btn btn-light border">

                <i class="fa-solid fa-house me-1"></i>
                ပင်မစာမျက်နှာ

            </a>

        </div>


        {{-- Breadcrumb --}}
        <div class="mb-4">

            <nav aria-label="breadcrumb">

                <ol class="breadcrumb">

                    <li class="breadcrumb-item">
                        <a href="{{ route('broker#brokerDashboard') }}">
                            ပင်မစာမျက်နှာ
                        </a>
                    </li>

                    <li class="breadcrumb-item active">
                        <span class="text-secondary">
                            ဂိုဒေါင်စာရင်း
                        </span>
                    </li>

                </ol>

            </nav>

        </div>





        <div class="warehouse-main-card p-3 p-md-4 mb-4">

            <div class="row g-4 mt-1">

                {{-- ================================= --}}
                {{-- CREATE --}}
                {{-- ================================= --}}

                <div class="col-md-5">

                    <div class="warehouse-create-card">

                        {{-- Header --}}
                        <div class="warehouse-title">

                            <div class="warehouse-title-icon">
                                <i class="fa-solid fa-warehouse"></i>
                            </div>

                            <div>
                                <h5>
                                    ဂိုဒေါင်အသစ်ထည့်ရန်
                                </h5>

                                <p>
                                    ဂိုဒေါင်အချက်အလက်များကို ဖြည့်သွင်းပါ
                                </p>
                            </div>

                        </div>


                        <form action="{{ route('warehouse#create') }}" method="POST">

                            @csrf


                            {{-- Name --}}
                            <div class="warehouse-form-group">

                                <label class="warehouse-form-label">
                                    <i class="fa-solid fa-signature"></i>
                                    ဂိုဒေါင်အမည်
                                </label>

                                <input type="text" name="name" value="{{ old('name') }}"
                                    class="form-control warehouse-input @error('name') is-invalid @enderror"
                                    placeholder="ဂိုဒေါင်အမည်ထည့်ရန်">

                                @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- Capacity --}}
                            <div class="warehouse-form-group">

                                <label class="warehouse-form-label">
                                    <i class="fa-solid fa-weight-hanging"></i>
                                    ဂိုဒေါင်သိုလှောင်နိုင်စွမ်း (MT)
                                </label>

                                <input type="number" name="capacity" value="{{ old('capacity') }}" step="0.01"
                                    min="0"
                                    class="form-control warehouse-input @error('capacity') is-invalid @enderror"
                                    placeholder="သိုလှောင်နိုင်စွမ်းထည့်ရန်">

                                @error('capacity')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- City --}}
                            <div class="warehouse-form-group">

                                <label class="warehouse-form-label">
                                    <i class="fa-solid fa-city"></i>
                                    ဂိုဒေါင်တည်ရှိသည့်မြို့
                                </label>

                                <input type="text" name="city" id="city" value="{{ old('city') }}"
                                    class="form-control warehouse-input @error('city') is-invalid @enderror"
                                    placeholder="Map မှရွေးချယ်ပါ" readonly>

                                @error('city')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- Location --}}
                            <div class="warehouse-form-group">

                                <label class="warehouse-form-label">
                                    <i class="fa-solid fa-location-dot"></i>
                                    ဂိုဒေါင်တည်နေရာ
                                </label>

                                <input type="text" name="location" value="{{ old('location') }}" id="location"
                                    class="form-control warehouse-input @error('location') is-invalid @enderror"
                                    placeholder="Map မှရွေးချယ်ပါ" readonly>

                                @error('location')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- Latitude / Longitude --}}
                            <div class="row">

                                <div class="col-md-6 warehouse-form-group">

                                    <label class="warehouse-form-label">
                                        <i class="fa-solid fa-globe"></i>
                                        Latitude
                                    </label>

                                    <input type="text" name="latitude" id="latitude" value="{{ old('latitude') }}"
                                        class="form-control warehouse-input @error('latitude') is-invalid @enderror"
                                        readonly>

                                    @error('latitude')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                <div class="col-md-6 warehouse-form-group">

                                    <label class="warehouse-form-label">
                                        <i class="fa-solid fa-globe"></i>
                                        Longitude
                                    </label>

                                    <input type="text" name="longitude" id="longitude" value="{{ old('longitude') }}"
                                        class="form-control warehouse-input @error('longitude') is-invalid @enderror"
                                        readonly>

                                    @error('longitude')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>


                            {{-- Map --}}
                            <div class="warehouse-form-group">

                                <label class="warehouse-form-label">
                                    <i class="fa-solid fa-map-location-dot"></i>
                                    Map ပေါ်မှ ဂိုဒေါင်တည်နေရာရွေးပါ
                                </label>

                                <div id="warehouseMap"></div>

                                <small class="warehouse-map-help">
                                    <i class="fa-solid fa-circle-info me-1 text-primary"></i>

                                    Map ပေါ်တွင် ဂိုဒေါင်တည်နေရာကို
                                    နှိပ်၍ ရွေးချယ်ပါ။
                                </small>

                            </div>


                            {{-- Submit --}}
                            <div class="d-flex justify-content-center mt-4">

                                <button type="submit" class="btn warehouse-submit-btn text-white">

                                    <i class="fa-solid fa-warehouse me-2"></i>

                                    ဂိုဒေါင်ထည့်သွင်းမည်

                                </button>

                            </div>

                        </form>

                    </div>

                </div>


                {{-- ================================= --}}
                {{-- LIST --}}
                {{-- ================================= --}}

                <div class="col-md-7">

                    <div class="warehouse-list-card">

                        {{-- Table Header --}}
                        <div class="warehouse-table-header">

                            <div class="warehouse-table-title">

                                <i class="fa-solid fa-warehouse"></i>

                                <span>
                                    ဂိုဒေါင်စာရင်း
                                </span>

                            </div>

                        </div>


                        <div class="table-responsive">

                            <table class="table warehouse-table align-middle w-100">

                                <thead>

                                    <tr>

                                        <th>
                                            <i class="fa-solid fa-warehouse me-1"></i>
                                            ဂိုဒေါင်အမည်
                                        </th>

                                        <th>
                                            <i class="fa-solid fa-weight-hanging me-1"></i>
                                            သိုလှောင်နိုင်စွမ်း
                                        </th>

                                        <th>
                                            <i class="fa-solid fa-city me-1"></i>
                                            မြို့
                                        </th>

                                        <th>
                                            <i class="fa-solid fa-gear me-1"></i>
                                            လုပ်ဆောင်ချက်
                                        </th>

                                    </tr>

                                </thead>

                                <tbody>

                                    @forelse ($warehouse as $item)
                                        <tr>

                                            <td>

                                                <span class="warehouse-name">
                                                    {{ $item->name }}
                                                </span>

                                            </td>


                                            <td>

                                                <span class="warehouse-capacity">

                                                    <i class="fa-solid fa-boxes-stacked"></i>

                                                    {{ $item->capacity }} MT

                                                </span>

                                            </td>


                                            <td>

                                                <span class="warehouse-city">

                                                    <i class="fa-solid fa-location-dot"></i>

                                                    {{ $item->city }}

                                                </span>

                                            </td>


                                            <td>

                                                {{-- View --}}
                                                <a href="{{ route('warehouse#detail', $item->id) }}"
                                                    class="warehouse-action warehouse-action-view"
                                                    title="အသေးစိတ်ကြည့်ရန်">

                                                    <i class="fa-solid fa-eye"></i>

                                                </a>


                                                {{-- Edit --}}
                                                <a href="{{ route('warehouse#edit', $item->id) }}"
                                                    class="warehouse-action warehouse-action-edit" title="ပြင်ဆင်ရန်">

                                                    <i class="fa-solid fa-pen-to-square"></i>

                                                </a>


                                                {{-- Delete --}}
                                                <button type="button" class="warehouse-action warehouse-action-delete"
                                                    onclick="DeleteData({{ $item->id }})" title="ဖျက်ရန်">

                                                    <i class="fa-solid fa-trash-can"></i>

                                                </button>

                                            </td>

                                        </tr>

                                    @empty

                                        <tr>

                                            <td colspan="4" class="warehouse-empty">

                                                <i class="fa-solid fa-warehouse"></i>

                                                ဂိုဒေါင်မရှိသေးပါ

                                            </td>

                                        </tr>
                                    @endforelse

                                </tbody>

                            </table>

                        </div>

                    </div>


                    {{-- Pagination --}}
                    <div class="d-flex justify-content-end mt-3">

                        {{ $warehouse->links() }}

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection


@section('DeleteData')
    <script>
        function DeleteData(id) {
            Swal.fire({

                title: "သေချာပါသလား?",

                text: "ဖျက်ပြီးပါက ပြန်လည်ရယူ၍ မရနိုင်ပါ။",

                icon: "warning",

                showCancelButton: true,

                confirmButtonColor: "#3085d6",

                cancelButtonColor: "#d33",

                confirmButtonText: "ဖျက်မည်",

                cancelButtonText: "မဖျက်တော့ပါ"

            }).then((result) => {

                if (result.isConfirmed) {

                    location.href =
                        '/broker/warehouse/delete/' + id;

                }

            });
        }
    </script>
@endsection

@section('JS-content')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const defaultLatitude = 20.1496;
        const defaultLongitude = 94.9120;

            const map = L.map('warehouseMap')
                .setView(
                    [defaultLat, defaultLng],
                    6
                );


            L.tileLayer(
                'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors'
                }
            ).addTo(map);


            let marker = null;


            const latitude =
                document.getElementById('latitude');

            const longitude =
                document.getElementById('longitude');

            const city =
                document.getElementById('city');

            const locationInput =
                document.getElementById('location');


            /*
            |--------------------------------------------------------------------------
            | Old Location
            |--------------------------------------------------------------------------
            */

            const oldLat =
                parseFloat(latitude.value);

            const oldLng =
                parseFloat(longitude.value);


            if (!isNaN(oldLat) && !isNaN(oldLng)) {

                marker = L.marker([
                    oldLat,
                    oldLng
                ]).addTo(map);

                map.setView([
                    oldLat,
                    oldLng
                ], 15);

            }


            /*
            |--------------------------------------------------------------------------
            | Map Click
            |--------------------------------------------------------------------------
            */

            map.on('click', function(e) {

                const lat =
                    e.latlng.lat.toFixed(7);

                const lng =
                    e.latlng.lng.toFixed(7);


                latitude.value = lat;

                longitude.value = lng;

                fetch(
                        `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`, {
                            headers: {
                                'Accept-Language': 'my'
                            }
                        }
                    )
                    .then(response => response.json())
                    .then(data => {

                        const address = data.address || {};

                        const selectedCity =
                            address.city ||
                            address.town ||
                            address.municipality ||
                            address.village ||
                            address.county ||
                            '';

                        city.value = selectedCity;

                        locationInput.value =
                            data.display_name || '';

                    })
                    .catch(error => {

                        console.error('Location error:', error);

                    });


                if (marker) {

                    marker.setLatLng([
                        lat,
                        lng
                    ]);

                } else {

                    marker = L.marker([
                        lat,
                        lng
                    ]).addTo(map);

                }


                marker
                    .bindPopup(
                        `
                <strong>ဂိုဒေါင်တည်နေရာ</strong>
                <br>
                Latitude: ${lat}
                <br>
                Longitude: ${lng}
                `
                    )
                    .openPopup();

            });

        });
    </script>

@section('DeleteData')
    <script>
        function DeleteData(id) {
            Swal.fire({

                title: "သေချာပါသလား?",

                text: "ဖျက်ပြီးပါက ပြန်လည်ရယူ၍ မရနိုင်ပါ။",

                icon: "warning",

                showCancelButton: true,

                confirmButtonColor: "#3085d6",

                cancelButtonColor: "#d33",

                confirmButtonText: "ဖျက်မည်",

                cancelButtonText: "မဖျက်တော့ပါ"

            }).then((result) => {

                if (result.isConfirmed) {

                    location.href =
                        '/broker/warehouse/delete/' + id;

                }

            });
        }
    </script>
@endsection
@endsection
